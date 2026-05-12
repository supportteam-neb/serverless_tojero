<?php namespace App\Http\Controllers\Auth;

use App\Models\FailedLoginAttempt;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\LoginControllerRequest;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Session;
use Carbon\Carbon;
use Illuminate\Support\Facades\URL;

class LoginController extends Controller
{
    use AuthenticatesUsers;

    protected function redirectTo()
    {
        return url()->intended('/home');
    }

    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    public function login(LoginControllerRequest $request)
    {

        Artisan::call('config:clear');

        $input = $request->all();

        $organizations = DB::connection('master')
            ->table('organizations')
            ->where('organization_key', $input['organization_key'])
            ->first();

        $organization_id = @$organizations->id;

        if ($organization_id == "") {
            return redirect()->route('login')
                ->with('error', 'Please enter correct organization key');
        }

        $dbname = $organization_id . "_tojero";

        $config = \Config::get('database.connections.mysql');
        $config['database'] = $dbname;
        config()->set('database.connections.mysql', $config);

        Session::put('database_name', $dbname);
        Session::put('tier_id', $organizations->tier_id);
        Session::put('organization_key', $organizations->organization_key);

        $allow = $this->CheckBannedUser($input['email']);
        $checkip = $this->CheckBannedIp($this->getIp());

        if ($checkip < 30 and $checkip > 0) {
            return redirect()->route('login')
                ->with('error', 'Your Account is Blocked Please Wait : ' . $checkip . ' Minutes');
        }

        if ($checkip < 60 and $checkip > 0) {
            return redirect()->route('login')
                ->with('error', 'Your Account is Blocked Please Wait : ' . $checkip . ' Minutes');
        }

        if ($checkip == 100) {
            return redirect()->route('login')
                ->with('error', 'Please Contact System Admin Your Account is Blocked');
        }

        /*
        |------------------------------------------------------------
        | ✅ CAPTCHA DISABLED HERE (SAFE)
        |------------------------------------------------------------
        */
        $this->validate($request, [
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if (auth()->attempt([
            'email' => $input['email'],
            'password' => $input['password']
        ])) {

            $user = Auth::user();

            if ($user['delete_status'] == 1) {
                Auth::logout();
                Session::flush();
                abort(403, 'Please Contact System Admin');
            }

            if ($allow == 1) {
                Auth::logout();
                Session::flush();

                return redirect()->route('login')
                    ->with('error', 'Please Contact System Admin Your Account is Blocked');
            }

            \LogActivity::addToLog($user['name'] . ' Logged In', 'user');

            if ($user->hasRole('Pre-Dealer')) {
                session(['show_pre_dealer_popup' => true]);
            }

            $redirectUrl = session('url.intended', '/home');
            Session::forget('url.intended');

            return redirect()->to($redirectUrl);

        } else {

            if ($allow == 1) {
                return redirect()->route('login')
                    ->with('error', 'Please Contact System Admin Your Account is Blocked');
            }

            $loginAttempt = new FailedLoginAttempt();
            $loginAttempt->ip_address = $this->getIp();
            $loginAttempt->email_address = $input['email'];
            $loginAttempt->save();

            $checkattept = DB::table('failed_login_attempts')
                ->whereDate('created_at', now()->today())
                ->where('ip_address', $this->getIp())
                ->count();

            return redirect()->route('login')
                ->with('error', "Invalid Email Address or Password");
        }
    }

    /* باقي الملف 그대로 unchanged ... */
}