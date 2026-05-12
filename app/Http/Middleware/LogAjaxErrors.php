<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Throwable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Session;

class LogAjaxErrors
{
    public function handle(Request $request, Closure $next)
    {


        try {
            return $next($request);
        } catch (Throwable $exception) {
            Log::error('AJAX Error: ' . $exception->getMessage());

            try {

                $dbname = Session::get('database_name');
                if ($dbname != "") {


                    Artisan::call('config:clear');
                    $config = \Config::get('database.connections.mysql');
                    $config['database'] = $dbname;
                    config()->set('database.connections.mysql', $config);
                    \DB::purge('mysql');

                    $auth_id = Auth::check() ? Auth::id() : 0;
                    if ($auth_id > 0) {
                        // Get user agent
                        $userAgent = $request->header('User-Agent', 'unknown');
                        DB::table('error_logs')->insert([
                            'user_id' => $auth_id,
                            'user_agent' => $userAgent,
                            'page_url' => request()->fullUrl(),
                            'error_message' => $exception->getMessage(),
                            'stack_trace' => $exception->getTraceAsString(),
                            'ip_address' => request()->ip(),
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    }
                }
            } catch (\Exception $e) {
                Log::error('Failed to log error in DB: ' . $e->getMessage());
            }

            return response()->json(['error' => 'An error occurred.'], 500);
        }
    }
}

