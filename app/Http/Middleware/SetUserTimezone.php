<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class SetUserTimezone
{
    public function handle($request, Closure $next)
    {
        if (Auth::check()) {

            $timezone = Auth::user()->timezone ?: config('app.timezone');

            // Validate timezone
            if (!in_array($timezone, timezone_identifiers_list())) {
                $timezone = config('app.timezone');
            }

            // Apply timezone globally
            config(['app.timezone' => $timezone]);
            date_default_timezone_set($timezone);

            // Optional: set locale for Carbon (not timezone)
            Carbon::setLocale(config('app.locale'));
        }

        return $next($request);
    }
}
