<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class DatabaseChanger
{


    /**
     * Handle an incoming request.
     *
     * @param \Illuminate\Http\Request                                                                          $request
     * @param \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse) $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {

      //  print_r(Auth::user()); die;

        $dbname = Session::get('database_name');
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

        return $next($request);

    }
}
