<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class StoreLastUrl
{
    public function handle($request, Closure $next)
    {
        // Only store for GET requests and if not already on login
        if ($request->method() === 'GET' &&
            !$request->expectsJson() &&
            !Auth::check() &&
            !$request->is('login') &&
            !$request->is('logout')) {

            Session::put('url.intended', $request->fullUrl());
        }

        return $next($request);
    }
}

