<?php

namespace App\Providers;

use App\Models\OrganizationSetting;
use App\Models\User;
use Illuminate\Contracts\Pagination\Paginator;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\ServiceProvider;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;

class AppServiceProvider extends ServiceProvider
{

    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
    
    
    URL::forceScheme('https');
        \Illuminate\Pagination\Paginator::useBootstrap();


        /*  $config = \Config::get('database.connections.mysql');
          $config[ 'database' ] = "master_details";
          config()->set('database.connections.mysql', $config);
          \DB::purge('mysql');*/


        view()->composer(
            '*',
            function ($view) {



                $dbname = Session::get('database_name');
                $dealer_list = array();
                if ($dbname != "master_details" && $dbname != "") {

                    // ✅ Dynamically set the database in the config
                    Config::set('database.connections.mysql.database', $dbname);

                    // ✅ Refresh the database connection
                    DB::purge('mysql');
                    DB::reconnect('mysql');

                    $assigned_dealers = DB::table('users_dealer_mapping')->select('*')->where('user_id', '=',
                        Auth::id())->first();
                    $dealer_list = json_decode(@$assigned_dealers->dealers);

                    // ✅ Set default string length to prevent migration issues
                    Schema::defaultStringLength(191);

                }
                $user = Auth::user();

                $allowedpermissions = [];

                if($user) {


                    $parent_id = @$user->parent_company;



                    $userPermissions = DB::table('permissions_by_user')
                                         ->where('user_id', @$user->id)
                                         ->where('parent_id', $parent_id)
                                         ->pluck('permissions')
                                         ->all();
                    $userPermission = json_decode(@$userPermissions[ 0 ]);
                    $userrole = Auth::User()->roles()->first();

                    if ( !$userPermission) {

                        $userPermission = DB::table('role_has_permissions')
                                            ->where('role_has_permissions.role_id', @$userrole->id)
                                            ->pluck('role_has_permissions.permission_id',
                                                'role_has_permissions.permission_id')
                                            ->all();
                    }
                    $allpermissions = $permission = Permission::whereIn('id', $userPermission)->pluck('id',
                        'name')->all();


                    foreach ($allpermissions as $key => $value) {


                        $allowedpermissions[] = $key;

                    }

                    if ( !$allowedpermissions) {

                        $allowedpermissions = $userPermission;
                    }
                }

                $this->menuItems = [];
                $allUsers = User::with('roles')->select('id', 'name', 'email')
                                ->where('id', '!=', Auth::id())->where('delete_status', '=', 0)
                                ->get();

                foreach ($allUsers as $user) {
                    $type = @$user[ 'roles' ][ 0 ][ 'name' ];


                    if ($type == 'SuperAdmin' or $type == 'Admin' or $type == 'admin' or $type == 'master') {
                        continue;
                    }else{
                        if (isset($dealer_list) && is_array($dealer_list) && in_array($user->id, $dealer_list)) {
                            $this->menuItems[] = $user;
                        }else{

                            $this->menuItems[] = $user;
                        }
                    }

                }




                $tier_id = Session::get('tier_id');
                $tiers = DB::connection('master')->table('tiers')->where('id', $tier_id)->get()->first();
                $organizationkey = Session::get('organization_key');
                $organizations = DB::connection('master')->table('organizations')->where('organization_key', $organizationkey)->get()->first();
                $product_name = @$organizations->product;

                if($product_name == "")
                {
                    $product_name = "Product";
                }

                $orgsettings = OrganizationSetting::firstOrNew(['organization_key' => $organizationkey]);
                $view->with(['users' => @$this->menuItems , 'allowedpermissions' => $allowedpermissions,'dbname' => @$dbname, 'tiers' => @$tiers,'product_name' => @$product_name,'orgsettings' => $orgsettings]);
            }
        );
    }
}
