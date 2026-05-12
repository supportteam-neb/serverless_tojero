<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Artisan;

class Handler extends ExceptionHandler
{
    /**
     * A list of the exception types that are not reported.
     *
     * @var array
     */
    protected $dontReport = [
        //
    ];

    /**
     * A list of the inputs that are never flashed for validation exceptions.
     *
     * @var array
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Register the exception handling callbacks for the application.
     *
     * @return void
     */
    public function register()
{
    $this->reportable(function (Throwable $exception) {
        try {
            if (!app()->bound('session')) {
                return; // 🚨 prevent crash during composer/artisan
            }

            $dbname = session('database_name');

            if ($dbname) {

                config(['database.connections.mysql.database' => $dbname]);
                app('db')->purge('mysql');

                if (auth()->check()) {

                    DB::table('error_logs')->insert([
                        'user_id' => auth()->id(),
                        'user_agent' => request()->header('User-Agent', 'unknown'),
                        'page_url' => request()->fullUrl(),
                        'error_message' => $exception->getMessage(),
                        'stack_trace' => $exception->getTraceAsString(),
                        'ip_address' => request()->ip(),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }

        } catch (\Throwable $e) {
            error_log($e->getMessage()); // ✅ safe fallback
        }
    });
}

    public function render($request, Throwable $exception)
    {
        /*$response = parent::render($request, $exception);
        if ($response->status() === 500) {
            return response(view('errors.500'), 500);
        }
        return $response;*/
        if ($this->isHttpException($exception)) {
            switch ($exception->getStatusCode()) {
                case 403:
                    return redirect()->route('home');
                    break;
                default:
                    return $this->renderHttpException($exception);
                    break;
            }
        }else {
            return parent::render($request, $exception);
        }
    }

    public function report(Throwable $exception)
{
    try {
        if (!app()->bound('session')) {
            return parent::report($exception);
        }

        $dbname = session('database_name');

        if ($dbname) {

            config(['database.connections.mysql.database' => $dbname]);
            app('db')->purge('mysql');

            if (auth()->check()) {
                DB::table('error_logs')->insert([
                    'user_id' => auth()->id(),
                    'page_url' => request()->fullUrl(),
                    'error_message' => $exception->getMessage(),
                    'stack_trace' => $exception->getTraceAsString(),
                    'ip_address' => request()->ip(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

    } catch (\Throwable $e) {
        // do nothing (avoid infinite loop)
    }

    parent::report($exception);
}
}
