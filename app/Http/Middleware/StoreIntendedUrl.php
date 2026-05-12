<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StoreIntendedUrl
{
    public function handle(Request $request, Closure $next)
    {
        // Only for guests
        if (!Auth::check()) {

            // Store intended URL BEFORE auth redirect
            if (
                $request->isMethod('GET') &&
                !$request->expectsJson() &&
                !$request->is('login') &&
                !$request->is('logout')
            ) {
                session(['url.intended' => $request->fullUrl()]);
            }
        }

        return $next($request);
    }
}
