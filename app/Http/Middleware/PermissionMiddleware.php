<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Spatie\Permission\Exceptions\UnauthorizedException;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PermissionMiddleware
{

    /**
     * Handle an incoming request.
     *
     * @param \Illuminate\Http\Request                                                                          $request
     * @param \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse) $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    /*public function handle(Request $request, Closure $next)
    {
        return $next($request);
    }*/

    public function handle($request, Closure $next, $permission = null, $guard = null)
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

        $authGuard = app('auth')->guard($guard);

        if ($authGuard->guest()) {
            throw UnauthorizedException::notLoggedIn();
        }

        if ( !is_null($permission)) {
            $permissions = is_array($permission)
                ? $permission
                : explode('|', $permission);
        }

        if (is_null($permission)) {
            $permission = $request->route()->getName();

            $permissions = array($permission);
        }
        $user = Auth::user();

        $parent_id = $user->parent_company;
        $allowedpermissions = [];


        $userPermissions = DB::table('permissions_by_user')
                             ->where('user_id', $user->id)
                             ->where('parent_id', $parent_id)
                             ->pluck('permissions')
                             ->all();
        $userPermission = json_decode(@$userPermissions[ 0 ]);
        $userrole = Auth::User()->roles()->first();

        if ( !$userPermission) {

            $userPermission = DB::table('role_has_permissions')
                                ->where('role_has_permissions.role_id', @$userrole->id)
                                ->pluck('role_has_permissions.permission_id', 'role_has_permissions.permission_id')
                                ->all();
        }
        $allpermissions  = Permission::whereIn('id', $userPermission)->pluck('id', 'name')->all();



        foreach ($allpermissions as $key => $value) {


            $allowedpermissions[] = $key;

        }

        if(!$allowedpermissions){

            $allowedpermissions = $userPermission;
        }


        foreach ($permissions as $permission) {

            if (in_array($permission, $allowedpermissions)) {

                app()->make(\Spatie\Permission\PermissionRegistrar::class)
                     ->forgetCachedPermissions();

                if ($authGuard->user()->can($permission)) {
                    return $next($request);
                }
            }
        }

        abort(403);

        throw UnauthorizedException::forPermissions($permissions);
    }
}
