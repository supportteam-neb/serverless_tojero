<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class OtpLoginController extends Controller
{

    /*
    |--------------------------------------------------------------------------
    | Login Page
    |--------------------------------------------------------------------------
    */

    public function loginForm()
    {
        return view('auth.otp-login');
    }


    /*
    |--------------------------------------------------------------------------
    | Send OTP
    |--------------------------------------------------------------------------
    */

    public function sendOtp(Request $request)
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


        /*
        |--------------------------------------------------------------------------
        | Validate Credentials
        |--------------------------------------------------------------------------
        */

        $credentials = $request->only('email','password');

        if (!Auth::validate($credentials)) {

            return back()->with('error','Invalid email or password');

        }


        /*
        |--------------------------------------------------------------------------
        | Generate OTP
        |--------------------------------------------------------------------------
        */

        $otp = rand(100000,999999);

        DB::table('login_otps')->updateOrInsert(
            ['email'=>$request->email],
            [
                'otp'=>$otp,
                'expires_at'=>now()->addMinutes(5)
            ]
        );

        /*
|--------------------------------------------------------------------------
| Get Email Template
|--------------------------------------------------------------------------
*/

        $template = DB::table('email_templates')
                      ->where('template_type','login_otp_email')
                      ->where('default',1)
                      ->first();


        /*
|--------------------------------------------------------------------------
| Get User Name
|--------------------------------------------------------------------------
*/

        $user = DB::table('users')
                  ->where('email',$request->email)
                  ->first();

        $userName = $user ? $user->name : 'User';


        /*
|--------------------------------------------------------------------------
| Replace Template Variables
|--------------------------------------------------------------------------
*/

        $body = str_replace(
            ['{USER_NAME}','{LOGIN_CODE}'],
            [$userName,$otp],
            $template->body
        );


        /*
    |--------------------------------------------------------------------------
    | Send Email
    |--------------------------------------------------------------------------
    */

        Mail::send([], [], function ($message) use ($request, $template, $body) {

            $message->to($request->email)
                    ->subject($template->subject)
                ->setBody($body,'text/html');

        });


        /*
        |--------------------------------------------------------------------------
        | Store Login Info In Session
        |--------------------------------------------------------------------------
        */

        session([
            'otp_email'=>$request->email,
            'otp_password'=>$request->password
        ]);


        return redirect()->route('otp.form');

    }


    /*
    |--------------------------------------------------------------------------
    | OTP Form
    |--------------------------------------------------------------------------
    */

    public function otpForm()
    {
        return view('auth.verify-otp');
    }


    /*
    |--------------------------------------------------------------------------
    | Verify OTP
    |--------------------------------------------------------------------------
    */

    public function verifyOtp(Request $request)
    {

        /*
        |--------------------------------------------------------------------------
        | Reconnect Tenant Database
        |--------------------------------------------------------------------------
        */

        $dbname = Session::get('database_name');

        $config = config('database.connections.mysql');
        $config['database'] = $dbname;

        config()->set('database.connections.mysql', $config);

        DB::purge('mysql');
        DB::reconnect('mysql');


        /*
        |--------------------------------------------------------------------------
        | Check OTP
        |--------------------------------------------------------------------------
        */

        $record = DB::table('login_otps')
                    ->where('email',session('otp_email'))
                    ->where('otp',$request->otp)
                    ->where('expires_at','>',now())
                    ->first();

        if(!$record){
            return back()->with('error','Invalid or expired OTP');
        }


        /*
        |--------------------------------------------------------------------------
        | Login User
        |--------------------------------------------------------------------------
        */

        if(auth()->attempt([
            'email' => session('otp_email'),
            'password' => session('otp_password')
        ])) {

            $request->session()->regenerate();

            $user = Auth::user();

            if ($user['delete_status'] == 1) {

                Auth::logout();
                Session::flush();
                abort(403,'Please Contact System Admin');

            }

            if ($user->hasRole('Pre-Dealer')) {
                session(['show_pre_dealer_popup' => true]);
            }

            /*
            |--------------------------------------------------------------------------
            | Delete OTP
            |--------------------------------------------------------------------------
            */

            DB::table('login_otps')
              ->where('email',session('otp_email'))
              ->delete();


            $redirectUrl = session('url.intended','/home');

            Session::forget('url.intended');

            return redirect()->to("https://app.tojero.com/home");

        }

        return redirect()->route('login')
                         ->with('error','Login failed');

    }

    public function resendOtp(Request $request)
    {

        $email = session('otp_email');

        Artisan::call('config:clear');
        $okey  = session('organization_key');
        $organizations = DB::connection('master')->table('organizations')->where('organization_key', $okey)->get()->first();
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

        if(!$email){
            return response()->json(['status'=>false,'message'=>'Session expired']);
        }



        $otp = random_int(100000,999999);

        DB::table('login_otps')->updateOrInsert(
            ['email'=>$email],
            [
                'otp'=>$otp,
                'expires_at'=>now()->addMinutes(5)
            ]
        );

        /*
|--------------------------------------------------------------------------
| Get Email Template
|--------------------------------------------------------------------------
*/

        $template = DB::table('email_templates')
                      ->where('template_type','login_otp_email')
                      ->where('default',1)
                      ->first();


        /*
|--------------------------------------------------------------------------
| Get User Name
|--------------------------------------------------------------------------
*/

        $user = DB::table('users')
                  ->where('email',$email)
                  ->first();

        $userName = $user ? $user->name : 'User';


        /*
|--------------------------------------------------------------------------
| Replace Template Variables
|--------------------------------------------------------------------------
*/

        $body = str_replace(
            ['{USER_NAME}','{LOGIN_CODE}'],
            [$userName,$otp],
            $template->body
        );


        /*
    |--------------------------------------------------------------------------
    | Send Email
    |--------------------------------------------------------------------------
    */

        Mail::send([], [], function ($message) use ($email, $template, $body) {

            $message->to($email)
                    ->subject($template->subject)
                ->setBody($body,'text/html');

        });

        return response()->json([
            'status'=>true,
            'message'=>'OTP sent successfully'
        ]);

    }

}
