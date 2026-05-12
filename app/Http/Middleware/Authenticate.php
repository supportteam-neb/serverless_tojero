<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Closure;

class Authenticate extends Middleware
{


    public function handle($request, Closure $next, ...$guards)
    {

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
        // ✅ THIS IS THE KEY LINE (DO NOT MISS)
        $this->authenticate($request, $guards);
        return $next($request);

    }
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return string|null
     */
    protected function redirectTo($request)
    {
        if (! $request->expectsJson()) {
            return route('login');
        }
    }
}
