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

/**
 * Class LoginController
 *
 * @package App\Http\Controllers\Auth\LoginController
 * @author  Ashish.Jain
 */
class LoginController extends Controller
{

    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
   // protected $redirectTo = RouteServiceProvider::HOME;

    protected function redirectTo()
    {
        return url()->intended('/home'); // fallback if no intended URL
    }

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    /**
     * New login system
     *
     * @param LoginControllerRequest $request
     * @return \Illuminate\Http\RedirectResponse
     * @throws \Illuminate\Validation\ValidationException
     */
    public function login(LoginControllerRequest $request)
    {

        Artisan::call('config:clear');
        $input = $request->all();
        $organizations = DB::connection('master')->table('organizations')->where('organization_key', $input['organization_key'])->get()->first();
        $organization_id = @$organizations->id;




        if($organization_id == "")
        {
            return redirect()->route('login')->with('error','Please enter correct organization key');

        }
        else{

            $dbname = $organization_id."_tojero";
            // $dbname = "dealer_circle_new";
            $config = \Config::get('database.connections.mysql');
            $config[ 'database' ] = $dbname;
            config()->set('database.connections.mysql', $config);
           // DB::purge('mysql');
           // DB::reconnect('mysql'); // Reconnect with new database
            Session::put('database_name', $dbname);
            Session::put('tier_id', $organizations->tier_id);
            Session::put('organization_key', $organizations->organization_key);

        }

        $allow = $this->CheckBannedUser($input[ 'email' ]);

        $checkip = $this->CheckBannedIp($this->getIp());


        if ($checkip < 30 and $checkip > 0) {
            return redirect()->route('login')->with('error',
                'Your Account is Blocked Please Wait : ' . $checkip . ' Minutes');

        }
        if ($checkip < 60 and $checkip > 0) {
            return redirect()->route('login')->with('error',
                'Your Account is Blocked Please Wait : ' . $checkip . ' Minutes');

        }

        if ($checkip == 100) {
            return redirect()->route('login')->with('error', 'Please Contact System Admin Your Account is Blocked');

        }

        /*  DB::purge('mysql');
          Artisan::call('config:cache');
          Config::set('database.connections.mysql.database', 'dealer_circle_new');
          Config::set('database.connections.mysql.username', env('DB_USERNAME'));
          Config::set('database.connections.mysql.password', env('DB_PASSWORD'));
          DB::reconnect('mysql');*/

        $this->validate($request, [
            'email'                => 'required|email',
            'password'             => 'required',
            'g-recaptcha-response' => function ($attribute, $value, $fail) {
                $secreteKey = config('services.recaptcha.secret');
                $response = $value;
                $userIP = $_SERVER[ 'REMOTE_ADDR' ];
                $url = "https://www.google.com/recaptcha/api/siteverify?secret=$secreteKey&response=$response&remoteip=$userIP";
                $response = \file_get_contents($url);
                $response = json_decode($response);

                if ( !$response->success) {
                    Session::flash('g-recaptcha-response', 'Please check the reCaptcha');
                    Session::flash('alert-class', 'alert-danger');
                    $fail($attribute . 'google reCatpacha  failed');
                }
            },
        ]);


        if (auth()->attempt(['email' => $input[ 'email' ], 'password' => $input[ 'password' ]])) {
            $user = Auth::user();
            //$admin = strtolower('Admin');
          //  print_r($user); die;


            if ($user[ 'delete_status' ] == 1) {

                Auth::logout();
                Session::flush();
                abort(403, 'Please Contact System Admin');

            }


            if ($allow == 1) {
                Auth::logout();
                Session::flush();

                return redirect()->route('login')->with('error', 'Please Contact System Admin Your Account is Blocked');

            }


            \LogActivity::addToLog($user[ 'name' ] . ' Logged In', 'user');

            if ($user->hasRole('Pre-Dealer')) {
                // Set a session variable to show popup on next page load
                session(['show_pre_dealer_popup' => true]);
            }
            $redirectUrl = session('url.intended', '/home');

            Session::forget('url.intended');

            return redirect()->to($redirectUrl);



        }

        else {


            if ($allow == 1) {
                return redirect()->route('login')->with('error', 'Please Contact System Admin Your Account is Blocked');
            }

            $loginAttempt = new FailedLoginAttempt();

            $loginAttempt->ip_address = $this->getIp();
            $loginAttempt->email_address = $input[ 'email' ];
            $loginAttempt->save();
            $checkattept = 3;
            $checkattept = DB::table('failed_login_attempts')
                             ->select('ip_address')
                             ->whereDate('created_at', now()->today())
                             ->where('ip_address', $this->getIp())
                             ->get()
                             ->count();

            if ($checkattept == 3) {


                $is_banned = $this->CheckBannedUser($input[ 'email' ]);

                if ($is_banned == 0) {
                    $data = [

                        'ip_address' => $this->getIp(),
                        'blocktime'  => 30,
                        'created_at' => date('Y-m-d H:i:s'),
                        'updated_at' => date('Y-m-d H:i:s'),
                    ];
                    DB::table('banned_ip')->insertGetId($data);

                    return redirect()->route('login')->with('error', 'Your Account is Blocked for 30 Minutes');

                } else {

                    $edit_preferences = DB::table('email_preferences_admin')->select('email')
                                          ->where(['type' => 'warranty',])->get()->toArray();
                    $email = [];
                    foreach ($edit_preferences as $value) {
                        $email[] = trim($value->email);
                    }

                    $uemail = $input[ 'email' ];
                    $send = [
                        'email'   => $email,
                        'name'    => env('APP_NAME'),
                        'subject' => env('APP_NAME')." - User Blocked - $uemail",
                        'message' => '<div>Hey Team,</div><br>
                                <div>
                               ' . $uemail . ' has exceeded failed attempt limit and is now blocked.
</div>

                                <div>Please log in to ' . env('APP_URL') . ' for more details. </div>
                                <br><div>Regards,</div>
                                <div>Tojero Team</div>
                                ',
                    ];
                    Mail::send([], [], function ($message) use ($send) {
                        $message->to($send[ 'email' ])
                                ->subject($send[ 'subject' ])->addPart($send[ 'message' ], 'text/html');
                    });

                    return redirect()->route('login')->with('error',
                        'Please Contact System Admin Your Account is Blocked');
                }


            }
            if ($checkattept == 6) {

                $data = [

                    'ip_address'       => $this->getIp(),
                    'blocktime'      => 60,
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s'),
                ];
                DB::table('banned_ip')->insertGetId($data);

                return redirect()->route('login')->with('error', 'Your Account is Blocked for 60 Minutes');
            }

            if ($checkattept == 9) {

                DB::update('update users set check_banned=?,updated_at=? where email = ?',
                    [
                        1,
                        Carbon::now(),
                        $input[ 'email' ]
                    ]);
                $data = [

                    'ip_address'       => $this->getIp(),
                    'blocktime'      => 100,
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s'),
                ];
                DB::table('banned_ip')->insertGetId($data);

                return redirect()->route('login')->with('error', 'Please Contact System Admin Your Account is Blocked');
            }


            $att = 3;
            if($checkattept  > 3 and $checkattept < 6)
            {
                $att = 6;
            }
            if($checkattept > 6 and $checkattept < 9)
            {
                $att = 9;
            }
            \LogActivity::addToLog($input[ 'email' ] . ' Invalid Email Address or Password', 'user');

            $attemt = $att - $checkattept;

            return redirect()->route('login')->with('error',
                "Invalid Email Address or Password  <br>" . $attemt . " Attempt Left");
        }

    }


    public function loginroot(LoginControllerRequest $request)
    {
        $input = $request->all();


        /*  DB::purge('mysql');
          Artisan::call('config:cache');
          Config::set('database.connections.mysql.database', 'dealer_circle_new');
          Config::set('database.connections.mysql.username', env('DB_USERNAME'));
          Config::set('database.connections.mysql.password', env('DB_PASSWORD'));
          DB::reconnect('mysql');*/

        $config = \Config::get('database.connections.mysql');
        $config[ 'database' ] = "master_details";
        config()->set('database.connections.mysql', $config);
        \DB::purge('mysql');
       // Session::put('database_name', 'master_details');
        $this->validate($request, [
            'email'                => 'required|email',
            'password'             => 'required',
            'g-recaptcha-response' => function ($attribute, $value, $fail) {
                $secreteKey = config('services.recaptcha.secret');
                $response = $value;
                $userIP = $_SERVER[ 'REMOTE_ADDR' ];
                $url = "https://www.google.com/recaptcha/api/siteverify?secret=$secreteKey&response=$response&remoteip=$userIP";
                $response = \file_get_contents($url);
                $response = json_decode($response);

                if ( !$response->success) {
                    Session::flash('g-recaptcha-response', 'Please check the reCaptcha');
                    Session::flash('alert-class', 'alert-danger');
                    $fail($attribute . 'google reCatpacha  failed');
                }
            },
        ]);

      /*  $config = \Config::get('database.connections.mysql');
        $config[ 'database' ] = "master_details";
        config()->set('database.connections.mysql', $config);
        \DB::purge('mysql');*/






        if (auth()->attempt(['email' => $input[ 'email' ], 'password' => $input[ 'password' ]])) {
            $user = Auth::user();
            //$admin = strtolower('Admin');

            if ($user[ 'delete_status' ] == 1) {

                Auth::logout();
                Session::flush();

                return redirect('loginroot')->with('error',
                    'Please Contact System Admin Your Account is Blocked');
                abort(403, 'Please Contact System Admin');

            }


           // return Redirect::to(Session::get('url.intended'));
            return redirect('/homeroot');

        } else {


            return redirect('/loginroot')->with('error', "Invalid Email Address or Password");
        }

    }

    public function showLoginForm(Request $request)
    {


        return view('auth.login');
    }

    public function showAdminLoginForm()
    {
        Session::put('url.intended', URL::previous());
        return view('auth.loginroot');
    }

    public
    function logout(
        Request $request
    ) {

        $dbname = \Illuminate\Support\Facades\Session::get('database_name');
        if ($dbname != "") {


            Artisan::call('config:clear');
            $config = \Config::get('database.connections.mysql');
            $config[ 'database' ] = $dbname;
            config()->set('database.connections.mysql', $config);
            \DB::purge('mysql');
        } else {
            $dbname = "master_details";
            Artisan::call('config:clear');
            $config = \Config::get('database.connections.mysql');
            $config[ 'database' ] = $dbname;
            config()->set('database.connections.mysql', $config);
            \DB::purge('mysql');
        }

        $user = Auth::user();

        if(!$user)
        {
            redirect('/home');
            return view('auth.login');

        }
        \LogActivity::addToLog($user[ 'name' ] . ' Logged Out', 'user');
        $this->guard()->logout();

        $request->session()->invalidate();
        Session::forget('url.intended');
        Session::forget('beforeurl');
        if($dbname != "") {
            return $this->loggedOut($request) ?: redirect('/login');
        }else{

            return $this->loggedOut($request) ?: redirect('/loginroot');
        }
    }

    public function getIp()
    {
        foreach (array(
                     'HTTP_CLIENT_IP',
                     'HTTP_X_FORWARDED_FOR',
                     'HTTP_X_FORWARDED',
                     'HTTP_X_CLUSTER_CLIENT_IP',
                     'HTTP_FORWARDED_FOR',
                     'HTTP_FORWARDED',
                     'REMOTE_ADDR'
                 ) as $key) {
            if (array_key_exists($key, $_SERVER) === true) {
                foreach (explode(',', $_SERVER[ $key ]) as $ip) {
                    $ip = trim($ip); // just to be safe
                    if (filter_var($ip, FILTER_VALIDATE_IP,
                            FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) !== false) {
                        return $ip;
                    }
                }
            }
        }

        return request()->ip(); // it will return the server IP if the client IP is not found using this method.
    }

    public function CheckBannedUser($email = '')
    {
        $checkbanned = DB::table('users')->where('email', $email)->pluck('check_banned');

        $allow = @$checkbanned[ 0 ];

        return $allow;
    }

    public function CheckBannedIp($ip = '')
    {
        $checkbanned = DB::table('banned_ip')->where('ip_address', $ip)->orderBy('id','DESC')->get()->first();


        if($checkbanned) {

            if(@$checkbanned->blocktime == 100)
            {
                return 100;
            }
            $timenow = strtotime(date('Y-m-d H:i:s'));
            $bannedtime = strtotime(@$checkbanned->created_at);

            $checktime = $timenow - $bannedtime;
            $minutes = $checktime / 60;

            $time = @$checkbanned->blocktime - $minutes;

            return (int)$time;
        }
        else
        {
            return false;
        }
    }
}

