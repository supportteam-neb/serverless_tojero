<?php

namespace App\Http\Middleware;

use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Closure;
use Log, Exception, View;

class ShareDataForView
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {

       /* $user  = Auth::user();
        $bank = NULL;
        if ( $user ){
            $bank = $user->bank;
        }*/
       // View::share('user', $user);
      //  session()->put(['bank' => $bank]);

        return $next($request);
    }
}
