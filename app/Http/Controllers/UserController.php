<?php

namespace App\Http\Controllers;

use App\Helpers\LogActivity;
use Carbon\Carbon;
use Hash;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Password;
use Illuminate\Validation\Validator;
use Modules\BoatModule\Entities\BoatModule;
use Spatie\Permission\Models\Permission;
use App\Models\{AgreementForm,
    Branding,
    FormTextContent,
    ProspectiveDealers,
    User,
    Country,
    State,
    City,
    LibrariesModel
};
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Spatie\Permission\Models\Role;
use App\Repositories\Contract\BoatsNewUserInterface;
use DataTables;
use Illuminate\Support\Str;
use Session;
use Redirect;
use Illuminate\Support\Facades\DB;
use App\Repositories\Parts\ManufacturerInterface;
use NumberFormatter;

class UserController extends Controller
{

    /**
     * @var BoatsNewUserInterface
     */
    public $boatsNewUser;

    /**
     * create a new instance of the class
     *
     * @return void
     */
    function __construct(BoatsNewUserInterface $boatsNewUser, ManufacturerInterface $manufacturerInterface)
    {
        $this->middleware('permission:user-list|user-create|user-edit|user-delete',
            ['only' => ['index', 'store', 'show', 'Dealerindex']]);
        $this->middleware('permission:user-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:user-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:user-delete', ['only' => ['destroy']]);
        $this->middleware('permission:edit-profile', ['only' => ['EditProfile']]);
        //$this->middleware('permission:admin-logs');
        //$this->middleware('permission:user-super-admin', ['only' => ['edit']]);

        $this->boatsNewUser = $boatsNewUser;
        $this->manufacturerInterface = $manufacturerInterface;

    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        // $data = User::orderBy('id', 'desc')->paginate(5);

        $data = User::where("delete_status", 0)->orderBy('id', 'desc')->simplePaginate(15);

        $filterForCountry = DB::table('countries')->select('id', 'name')->get();
        $filterForRoles = DB::table('roles')->select('id', 'name')->where('name', 'LIKE', '%admin%')->get();
        $dbname = \Illuminate\Support\Facades\Session::get('database_name');
        if ($dbname == "") {
            $extend = 'layoutmaster.app';
            $showcontent = 'contentmaster';
        } else {
            $extend = 'layouts.app';
            $showcontent = 'content';

        }

        return view('user.index', compact('data', 'filterForCountry', 'filterForRoles', 'extend', 'showcontent'));
    }

    public function Dealerindex(Request $request)
    {
        // $data = User::orderBy('id', 'desc')->paginate(5);

        $data = User::where("delete_status", 0)->orderBy('id', 'desc')->simplePaginate(15);

        $filterForCountry = DB::table('countries')->select('id', 'name')->get();
        $filterForRoles = DB::table('roles')->select('id', 'name')->where('name', 'NOT LIKE', '%admin%')->get();
        $boats = BoatModule::get(["name", "id"]);

        return view('user.dealerindex', compact('data', 'filterForCountry', 'filterForRoles', 'boats'));
    }

    public function companyindex(Request $request)
    {
        $permission = Auth::user()->roles->pluck('name')[ 0 ] ?? '';
        $parentCompany = DB::table('users')->select('parent_company')->where('id', Auth::id())->first();
        if ($parentCompany->parent_company != 0) {
            return abort(403, 'User does not have the right permissions.');
        }
        if ($permission == 'dealer' or $permission == 'Dealer') {
            return view('user.companyindex');
        }

        return abort(403, 'User does not have the right permissions.');
    }

    public function ChildUsers(Request $request)
    {
        $permission = Auth::user()->roles->pluck('name')[ 0 ] ?? '';
        if ($permission == 'dealer' or $permission == 'Dealer' or $permission == 'customer' or $permission == 'Customer') {
            return abort(403, 'User does not have the right permissions.');
        }

        $assigned_dealers = DB::table('users_dealer_mapping')->select('*')->where('user_id', '=',
            Auth::id())->first();
        $dealer_list = json_decode(@$assigned_dealers->dealers);

        if ($dealer_list) {

        } else {
            $dealer_list = array();
        }
        if (Auth::user()->hasRole('SuperAdmin') || Auth::user()->hasRole('master')) {
            $usersdealer = User::whereHas("roles", function ($q) {
                $q->where("name", "Dealer");
                $q->where("parent_company", 0);
                $q->where("delete_status", 0);
            })->get();
        } else {

            $usersdealer = User::whereHas("roles", function ($q) {
                $q->where("name", "Dealer");
                $q->where("parent_company", 0);
                $q->where("delete_status", 0);
            })->whereIn('id', $dealer_list)->get();
        }


        return view('user.child', compact('usersdealer'));
    }

    public function adminSearch(Request $request)
    {
        if ($request->ajax()) {

            $user = Auth::user();
            if ($user->hasRole('master')) {
                $data = User::select([
                    'id',
                    'name',
                    'email',
                    'phone',
                    'state',
                    'country',
                    'check_banned',
                ])
                            ->where('parent_company', 0)
                            ->where('delete_status', 0)
                    //->where('role','admin')
                            ->with('roles')
                            ->whereHas('roles', function ($q) {
                                $q->where('user_type', 'admin');


                            })
                            ->orderBy('id', 'desc');
            } else {
                $data = User::select([
                    'id',
                    'name',
                    'email',
                    'phone',
                    'state',
                    'country',
                    'check_banned',
                ])
                            ->where('parent_company', 0)
                            ->where('delete_status', 0)
                    //->where('role','admin')
                            ->with('roles')
                            ->whereHas('roles', function ($q) {
                                $q->where('user_type', 'admin');
                                $q->where('name', '!=', 'master');
                            })
                            ->orderBy('id', 'desc');

            }

            return Datatables::of($data)
                             ->addIndexColumn()
                             ->filter(function ($query) use ($request) {
                                 if ( !empty($request->get('role'))) {
                                     $query->whereHas('roles', function ($q) use ($request) {
                                         $q->where('roles.id', $request->get('role'));
                                     });
                                 }
                             })
                             ->addColumn('country', function ($row) {
                                 if ($row->country != "") {
                                     $countries = DB::table('countries')
                                                    ->select('id', 'name')
                                                    ->where('id', $row->country)
                                                    ->first();

                                     return @$countries->name;

                                 }
                             })
                             ->editColumn('id', function ($row) use ($request) {
//                                if ($request->type != "admin") {
//                                    return "<a title='View User Details' href='/users/$row->id?page=dealer'>$row->id</a>";
//                                } else {
//                                    return "<a title='View User Details' href='/users/$row->id?page=admin'>$row->id</a>";
//                                }
                                 return "<a title='View User Details' href='/users/$row->id/edit?page=admin'>$row->id</a>";
                             })
                             ->addColumn('action', function ($row) use ($request) {
                                 $user = Auth::user();
                                 $permission = Auth::user()->roles->pluck('name')[ 0 ] ?? '';
                                 $btn = '';
                                 $roles = $row->toArray();

                                 if ($user->hasPermissionTo('user-edit')) {
                                     if ($request->type != "admin") {
                                         //$btn .= "<a title='Edit User Details' class='' href='/users/$row->id/edit?page=dealer'><i class='fas fa-edit'></i></a>";
                                     } else {
                                         //$btn .= "<a title='Edit User Details' class='' href='/users/$row->id/edit?page=admin'><i class='fas fa-edit'></i></a>";
                                     }
                                 }
                                 if ($user->hasPermissionTo('user-delete')) {
                                     $btn .= "<a title='Delete User' class='btn-delete' data-remote='$row->id'>
                                                    <i class='fas fa-trash'></i></a>&nbsp;&nbsp;&nbsp;";

                                     if ($row->check_banned == 1) {
                                         $btn .= "<a title='Remove Banned' class='btn-banned' data-remote='$row->id'>
                                                    <i class='fa fa-ban' aria-hidden='true'></i></a>";
                                     }
                                 }

                                 return $btn;
                             })
                             ->rawColumns(['action', 'id',])
                             ->make(true);

        }
    }

    public function UserSearch(Request $request)
    {
        if ($request->ajax()) {


            $authorizedRoles = ['Admin', 'SuperAdmin'];
            $assigned_dealers = DB::table('users_dealer_mapping')->select('*')->where('user_id', '=',
                Auth::id())->first();
            $dealer_list = json_decode(@$assigned_dealers->dealers);

            if ($dealer_list) {

            } else {
                $dealer_list = array();
            }
            if (Auth::user()->hasRole('SuperAdmin') || Auth::user()->hasRole('master')) {
                $data = User::select([
                    'id',
                    'name',
                    'email',
                    'phone',
                    'state',
                    'country',
                    'boats',
                    'libraries',
                    'parts',
                    'news',
                    'warranty',
                    'check_banned',
                ])
                            ->where('parent_company', 0)->where('delete_status', 0)
                            ->with('roles')
                    //->where('role','user')
                    //->with('roles')
                            ->whereHas('roles', function ($q) {
                        $q->where('user_type', 'user');
                        $q->where('name', '!=', 'master');
                    })
                    /*->whereHas('roles', static function ($query) use ($authorizedRoles, $request) {
                        if ($request->type == "admin") {
                            return $query->whereIn('name', $authorizedRoles);
                        } else {
                            return $query->whereNotIn('name', $authorizedRoles);
                        }
                    })*/
                            ->orderBy('id', 'desc');
            } else {
                $data = User::select([
                    'id',
                    'name',
                    'email',
                    'phone',
                    'state',
                    'country',
                    'boats',
                    'libraries',
                    'parts',
                    'news',
                    'warranty',
                    'check_banned',
                ])
                            ->where('parent_company', 0)->where('delete_status', 0)
                            ->whereIn('id', $dealer_list)
                            ->with('roles')
                    //->where('role','user')
                    //->with('roles')
                            ->whereHas('roles', function ($q) {
                        $q->where('user_type', 'user');
                        $q->where('name', '!=', 'master');
                    })
                    /*->whereHas('roles', static function ($query) use ($authorizedRoles, $request) {
                        if ($request->type == "admin") {
                            return $query->whereIn('name', $authorizedRoles);
                        } else {
                            return $query->whereNotIn('name', $authorizedRoles);
                        }
                    })*/
                            ->orderBy('id', 'desc');


            }

            return Datatables::of($data)
                             ->addIndexColumn()
                             ->filter(function ($query) use ($request) {

                                 if ( !empty($request->get('search'))) {
                                     $query->orwhere('id', 'like', "%{$request->get('search')}%");
                                     $query->orwhere('name', 'like', "%{$request->get('search')}%");
                                     $query->orwhere('email', 'like', "%{$request->get('search')}%");
                                     $query->orwhere('phone', 'like', "%{$request->get('search')}%");
                                     $query->orwhere('country', 'like', "%{$request->get('search')}%");
                                     $query->orwhere('boats', 'like', "%{$request->get('search')}%");
                                     $query->orwhere('libraries', 'like', "%{$request->get('search')}%");
                                     $query->orwhere('parts', 'like', "%{$request->get('search')}%");
                                     $query->orwhere('news', 'like', "%{$request->get('search')}%");
                                     $query->orwhere('warranty', 'like', "%{$request->get('search')}%");
                                 }
                             })
                             ->addColumn('country', function ($row) {

                                 if ($row->country != "") {
                                     $countries = DB::table('countries')
                                                    ->select('id', 'name')
                                                    ->where('id', $row->country)
                                                    ->first();

                                     return $countries->name;

                                 }
                             })
                             ->addColumn('boats', function ($row) {
                                 if ($row->boats) {
                                     $jsonDecodeForBoat = json_decode($row->boats, true);
                                     if ($jsonDecodeForBoat) {
                                         $boats = DB::table('boat_modules')
                                                    ->select('name')
                                                    ->whereIn('id', $jsonDecodeForBoat)
                                                    ->get();

                                         $show = '';
                                         foreach ($boats as $boat) {
                                             if ($boat->name != "") {
                                                 $show .= substr($boat->name, 0, 1) . ",";
                                             }
                                         }

                                         return $show;
                                     } else {

                                         return "Null";
                                     }
                                 }
                             })->addColumn('boatsearch', function ($row) {
                    if ($row->boats) {
                        $jsonDecodeForBoat = json_decode($row->boats, true);
                        if ($jsonDecodeForBoat) {
                            $boats = DB::table('boat_modules')
                                       ->select('name')
                                       ->whereIn('id', $jsonDecodeForBoat)
                                       ->get();

                            $show = '';
                            foreach ($boats as $boat) {
                                if ($boat->name != "") {
                                    $show .= $boat->name . ",";
                                }
                            }

                            return $show;
                        } else {

                            return "Null";
                        }
                    }
                })
                             ->editColumn('libraries', function ($row) {

                                 if ($row->libraries) {
                                     $jsonDecodeForlib = json_decode($row->libraries, true);
                                     $show = '';
                                     if ($jsonDecodeForlib) {
                                         $boats = DB::table('libraries_models')
                                                    ->select('name')
                                                    ->whereIn('id', $jsonDecodeForlib)
                                                    ->get();

                                         foreach ($boats as $boat) {
//                                             if ($boat->name != "") {
//                                                 $show .= substr($boat->name, 0, 1) . ",";
//                                             }
                                             if ($boat->name == 'Boatmate') {
                                                 //$show .= substr($boat->name, 1, 2) . ",";
                                                 $show .= 'O' . ',';
                                             } elseif ($boat->name != "") {
                                                 $show .= substr($boat->name, 0, 1) . ",";
                                             }
                                         }

                                         return $show;
                                     }

                                 } else {

                                     return "Null";
                                 }

                             })
                             ->editColumn('parts', function ($row) {

                                 if ($row->parts) {
                                     $jsonDecodeForpart = json_decode($row->parts, true);
                                     $show = '';
                                     if ($jsonDecodeForpart) {
                                         $boats = DB::table('part_manufacturer')
                                                    ->select('name')
                                                    ->whereIn('id', $jsonDecodeForpart)
                                                    ->get();

                                         foreach ($boats as $boat) {
                                             if ($boat->name != "") {
                                                 $show .= substr($boat->name, 0, 1) . ",";
                                             }
                                         }

                                         return $show;
                                     }
                                 } else {

                                     return "Null";
                                 }
                             })
                             ->editColumn('news', function ($row) {

                                 if ($row->news) {
                                     $jsonDecodeForpart = json_decode($row->news, true);

                                     $show = '';
                                     if ($jsonDecodeForpart) {
                                         $boats = DB::table('news_categories')
                                                    ->select('name')
                                                    ->whereIn('id', $jsonDecodeForpart)
                                                    ->get();

                                         foreach ($boats as $boat) {
                                             if ($boat->name != "") {
                                                 $show .= str_replace('Boats', '', substr($boat->name, 0, 1) . ",");
                                             }
                                         }

                                         return $show;
                                     }
                                 } else {

                                     return "Null";
                                 }
                             })
                             ->editColumn('warranty', function ($row) {
                                 if ($row->warranty) {
                                     $jsonDecodeForBoat = json_decode($row->warranty, true);
                                     if ($jsonDecodeForBoat) {
                                         $show = '';
                                         foreach ($jsonDecodeForBoat as $boat) {
                                             if (isset($boat)) {
                                                 $show .= substr($boat, 0, 1) . ",";
                                             }
                                         }

                                         return $show;
                                     } else {

                                         return "Null";
                                     }
                                 } else {
                                     return ''; //Very Important, if removed error will occur
                                 }
                             })
                             ->editColumn('id', function ($row) use ($request) {

                                 return "<a title='View User Details' href='/users/$row->id/edit?page=dealer'>$row->id</a>";
//                                 if ($request->type != "admin") {
//                                 } else {
//                                     return "<a title='View User Details' href='/users/$row->id'>$row->id</a>";
//                                 }
                             })
                             ->addColumn('action', function ($row) use ($request) {
                                 $user = Auth::user();
                                 $permission = Auth::user()->roles->pluck('name')[ 0 ] ?? '';
                                 $btn = '';
                                 $roles = $row->toArray();
                                 $roles = $roles[ 'roles' ][ 0 ];

                                 if ($user->hasPermissionTo('user-edit')) {

                                     $btn .= "<a title='Edit User Details' class='' href='/users/$row->id?page=dealer'><i class='fas fa-eye'></i></a>";
                                     /*if ($request->type != "admin") {
                                     } else {
                                         //$btn .= "<a title='Edit User Details' class='' href='/users/$row->id/edit?page=admin'><i class='fas fa-edit'></i></a>";
                                     }*/


                                     /*      if ($permission == 'SuperAdmin' or $permission == 'Admin' or $permission == 'admin') {
                                             if ($roles[ 'name' ] == 'SuperAdmin' or $roles[ 'name' ] == 'Admin' or $roles[ 'name' ] == 'admin'
                                                 or $roles[ 'name' ] == 'dealer' or $roles[ 'name' ] == 'Dealer' or $roles[ 'name' ] == 'Customer' or $roles[ 'name' ] == 'customer') {
                                                 $btn .= "<a title='Edit User Details' class='' href='users/$row->id/edit'><i class='fas fa-edit'></i></a>";
                                             }
                                         }

                                       if ($permission == 'Admin' or $permission == 'admin') {
                                             if ($roles[ 'name' ] == 'Admin' or $roles[ 'name' ] == 'admin' or $roles[ 'name' ] == 'dealer' or $roles[ 'name' ] == 'Dealer'
                                                 or $roles[ 'name' ] == 'Customer' or $roles[ 'name' ] == 'customer') {
                                                 $btn .= "<a title='Edit User Details' class='' href='users/$row->id/edit'><i class='fas fa-edit'></i></a>";
                                             }
                                         }*/
                                 }
                                 if ($user->hasPermissionTo('user-delete')) {
                                     $btn .= "<a title='Delete User' class='btn-delete' data-remote='$row->id'>
                                                    <i class='fas fa-trash'></i></a>&nbsp;&nbsp;";

                                     if ($row->check_banned == 1) {
                                         $btn .= "<a title='Remove Banned' class='btn-banned' data-remote='$row->id'>
                                                    <i class='fa fa-ban' aria-hidden='true'></i></a>";
                                     }
                                     /* if ($permission == 'SuperAdmin' or $permission == 'Admin' or $permission == 'admin') {
                                          if ($roles[ 'name' ] == 'SuperAdmin' or $roles[ 'name' ] == 'Admin' or $roles[ 'name' ] == 'admin'
                                              or $roles[ 'name' ] == 'dealer' or $roles[ 'name' ] == 'Dealer' or $roles[ 'name' ] == 'Customer' or $roles[ 'name' ] == 'customer') {
                                              $btn .= "<a title='Delete User' class='btn-delete' data-remote='$row->id' style='cursor: pointer;'>
                                                     <i class='fas fa-trash' style='color: #d52a1a'></i></a>";
                                          }
                                      }
                                      if ($permission == 'Admin' or $permission == 'admin') {
                                          if ($roles[ 'name' ] == 'Admin' or $roles[ 'name' ] == 'admin' or $roles[ 'name' ] == 'dealer' or $roles[ 'name' ] == 'Dealer'
                                              or $roles[ 'name' ] == 'Customer' or $roles[ 'name' ] == 'customer') {
                                              $btn .= "<a title='Delete User' class='btn-delete' data-remote='$row->id' style='cursor: pointer;'>
                                                     <i class='fas fa-trash' style='color: #d52a1a'></i></a>";
                                          }
                                      }*/
                                 }

                                 return $btn;
                             })
                             ->addColumn('parentchild', function ($row) {


                                 if ($row->parent_company == 0) {

                                     $childcount = DB::table('users')->where('parent_company', $row->id)->count();
                                     if ($childcount > 0) {
                                         $btn = '<span>P</span>';

                                         return $btn;
                                     }

                                 }


                             })
                             ->editColumn('name', function ($row) {
                                 if ($row->name) {
                                     return '<span title="' . $row->name . '">' . $row->name . '</span>';
                                 }
                             })
                             ->editColumn('email', function ($row) {
                                 if ($row->email) {
                                     return '<span title="' . $row->email . '">' . $row->email . '</span>';
                                 }
                             })
                             ->rawColumns(['action', 'id', 'parentchild', 'name', 'email'])
                             ->make(true);
        }
    }


    public function DeleteSearch(Request $request)
    {
        if ($request->ajax()) {

            $authorizedRoles = ['Admin', 'SuperAdmin'];
            $data = User::select([
                'id',
                'name',
                'email',
                'phone',
                'state',
                'country',
                'check_banned',
                //                'boats',
                //                'libraries',
                //                'parts',
                //                'news'
            ])->where('delete_status', 1)
                        ->with('roles')
                //->where('role','admin')
                        ->whereHas('roles', function ($q) {
                    $q->where('user_type', 'admin');
                    $q->where('name', '!=', 'master');
                })
                /*->whereHas('roles', static function ($query) use ($authorizedRoles, $request) {
                    if ($request->type == "admin") {
                        return $query->whereIn('name', $authorizedRoles);
                    } else {
                        return $query->whereNotIn('name', $authorizedRoles);
                    }
                })*/
                        ->orderBy('id', 'desc');


            return Datatables::of($data)
                             ->addIndexColumn()
                             ->filter(function ($query) use ($request) {

                                 if ( !empty($request->get('search'))) {
                                     $query->orwhere('id', 'like', "%{$request->get('search')}%");
                                     $query->orwhere('name', 'like', "%{$request->get('search')}%");
                                     $query->orwhere('email', 'like', "%{$request->get('search')}%");
                                     $query->orwhere('phone', 'like', "%{$request->get('search')}%");
                                     $query->orwhere('country', 'like', "%{$request->get('search')}%");
//                                     $query->orwhere('boats', 'like', "%{$request->get('search')}%");
//                                     $query->orwhere('libraries', 'like', "%{$request->get('search')}%");
//                                     $query->orwhere('parts', 'like', "%{$request->get('search')}%");
//                                     $query->orwhere('news', 'like', "%{$request->get('search')}%");
                                 }
                             })
                             ->addColumn('country', function ($row) {

                                 if ($row->country != "") {
                                     $countries = DB::table('countries')
                                                    ->select('id', 'name')
                                                    ->where('id', $row->country)
                                                    ->first();

                                     return $countries->name;

                                 }
                             })
                             ->addColumn('boats', function ($row) {
                                 if ($row->boats) {
                                     $jsonDecodeForBoat = json_decode($row->boats, true);
                                     if ($jsonDecodeForBoat) {
                                         $boats = DB::table('boat_modules')
                                                    ->select('name')
                                                    ->whereIn('id', $jsonDecodeForBoat)
                                                    ->get();

                                         $show = '';
                                         foreach ($boats as $boat) {
                                             if ($boat->name != "") {
                                                 $show .= substr($boat->name, 0, 1) . ",";
                                             }
                                         }

                                         return $show;
                                     } else {

                                         return "Null";
                                     }
                                 }
                             })
                             ->addColumn('boatsearch', function ($row) {
                                 if ($row->boats) {
                                     $jsonDecodeForBoat = json_decode($row->boats, true);
                                     if ($jsonDecodeForBoat) {
                                         $boats = DB::table('boat_modules')
                                                    ->select('name')
                                                    ->whereIn('id', $jsonDecodeForBoat)
                                                    ->get();

                                         $show = '';
                                         foreach ($boats as $boat) {
                                             if ($boat->name != "") {
                                                 $show .= $boat->name . ",";
                                             }
                                         }

                                         return $show;
                                     } else {

                                         return "Null";
                                     }
                                 }
                             })
                             ->editColumn('libraries', function ($row) {

                                 if ($row->libraries) {
                                     $jsonDecodeForlib = json_decode($row->libraries, true);
                                     $show = '';
                                     if ($jsonDecodeForlib) {
                                         $boats = DB::table('libraries_models')
                                                    ->select('name')
                                                    ->whereIn('id', $jsonDecodeForlib)
                                                    ->get();

                                         foreach ($boats as $boat) {
                                             if ($boat->name != "") {
                                                 $show .= substr($boat->name, 0, 1) . ",";
                                             }
                                         }

                                         return $show;
                                     }

                                 } else {

                                     return "Null";
                                 }

                             })
                             ->editColumn('parts', function ($row) {

                                 if ($row->parts) {
                                     $jsonDecodeForpart = json_decode($row->parts, true);
                                     $show = '';
                                     if ($jsonDecodeForpart) {
                                         $boats = DB::table('part_manufacturer')
                                                    ->select('name')
                                                    ->whereIn('id', $jsonDecodeForpart)
                                                    ->get();

                                         foreach ($boats as $boat) {
                                             if ($boat->name != "") {
                                                 $show .= substr($boat->name, 0, 1) . ",";
                                             }
                                         }

                                         return $show;
                                     }
                                 } else {

                                     return "Null";
                                 }
                             })
                             ->editColumn('news', function ($row) {

                                 if ($row->news) {
                                     $jsonDecodeForpart = json_decode($row->news, true);

                                     $show = '';
                                     if ($jsonDecodeForpart) {
                                         $boats = DB::table('news_categories')
                                                    ->select('name')
                                                    ->whereIn('id', $jsonDecodeForpart)
                                                    ->get();

                                         foreach ($boats as $boat) {
                                             if ($boat->name != "") {
                                                 $show .= str_replace('Boats', '', substr($boat->name, 0, 1) . ",");
                                             }
                                         }

                                         return $show;
                                     }
                                 } else {

                                     return "Null";
                                 }
                             })
                             ->editColumn('id', function ($row) use ($request) {
//                                if ($request->type != "admin") {
//                                    return "<a title='View User Details' href='/users/$row->id?page=dealer'>$row->id</a>";
//                                } else {
//                                    return "<a title='View User Details' href='/users/$row->id?page=admin'>$row->id</a>";
//                                }
                                 return "<span title='View User Details'>$row->id</span>";
                             })
                             ->addColumn('action', function ($row) {
                                 $user = Auth::user();

                                 $btn = '';
                                 /* if ($user->hasPermissionTo('user-edit')) {

                                      $btn .= "<a title='Edit User Details' class='' href='users/$row->id/edit'><i class='fas fa-edit'></i></a>";
                                  }
                                  if ($user->hasPermissionTo('user-delete')) {

                                      $btn .= "<a title='Delete User' class='btn-delete' data-remote='$row->id' style='cursor: pointer;'>
                                                     <i class='fas fa-trash' style='color: #d52a1a'></i></a>";
                                  }*/
                                 if ($user->hasPermissionTo('user-delete')) {

                                     $btn .= "<a title='Enable User' class='btn-enable' data-remote='$row->id' >
                                                    <i class='fa fa-ban'></i></a>";

                                     if ($row->check_banned == 1) {
                                         $btn .= "<a title='Remove Banned' class='btn-banned' data-remote='$row->id'>
                                                    <i class='fa fa-ban' aria-hidden='true'></i></a>";
                                     }
                                 }

                                 return $btn;
                             })
                             ->addColumn('parentchild', function ($row) {
                                 if ($row->parent_company == 0) {
                                     $childcount = DB::table('users')->where('parent_company', $row->id)->count();
                                     if ($childcount > 0) {
                                         $btn = '<span>P</span>';

                                         return $btn;
                                     }
                                 }
                             })
                             ->rawColumns(['action', 'id', 'parentchild'])
                             ->rawColumns(['action', 'id',])
                             ->make(true);
        }
    }


    public function UserSearchCompany(Request $request)
    {
        if ($request->ajax()) {

            $data = User::select([
                'id',
                'name',
                'email',
                'check_banned',
                /*  'phone',
                  'state',
                  'country',
                  'boats',
                  'libraries',
                  'parts',
                  'news'*/
            ])->where('parent_company', Auth::id())->where('delete_status', 0)
                //->where('role','user')
                        ->with('roles')
                        ->whereHas('roles', function ($q) {
                            $q->where('user_type', 'user');
                            $q->where('name', '!=', 'master');
                        })
                        ->orderBy('id', 'desc');


            return Datatables::of($data)
                             ->addIndexColumn()
                             ->filter(function ($query) use ($request) {

                                 if ( !empty($request->get('search'))) {
                                     $query->orwhere('id', 'like', "%{$request->get('search')}%");
                                     $query->orwhere('name', 'like', "%{$request->get('search')}%");
                                     $query->orwhere('email', 'like', "%{$request->get('search')}%");
                                     /*  $query->orwhere('phone', 'like', "%{$request->get('search')}%");
                                       $query->orwhere('country', 'like', "%{$request->get('search')}%");*/
                                 }
                             })
                             ->editColumn('id', function ($row) {
                                 return "<a title='View User Details' href='users/$row->id'>$row->id</a>";
                             })
                             ->addColumn('action', function ($row) {
                                 $user = Auth::user();

                                 $btn = '';


                                 $btn .= "<a title='Edit User Details' class='' href='$row->id/editcompanyuser'><i class='fas fa-edit'></i></a>";


                                 $btn .= "<a title='Delete User' class='btn-delete' data-remote='$row->id'>
                                                    <i class='fas fa-trash'></i></a>";
                                 if ($row->check_banned == 1) {
                                     $btn .= "<a title='Remove Banned' class='btn-banned' data-remote='$row->id'>
                                                    <i class='fa fa-ban' aria-hidden='true'></i></a>";
                                 }

                                 return $btn;
                             })
                             ->rawColumns(['action', 'id'])
                             ->make(true);
        }
    }


    public function UserCompanyChild(Request $request)
    {
        if ($request->ajax()) {

            $input = $request->all();
            $parent_id = $input[ 'user_id' ];
            $data = User::select([
                'id',
                'name',
                'email',
                'check_banned',
                /*  'phone',
                  'state',
                  'country',
                  'boats',
                  'libraries',
                  'parts',
                  'news'*/
            ])->where('parent_company', $parent_id)->where('delete_status', 0)
                        ->with('roles')
                //->where('role','user')
                        ->whereHas('roles', function ($q) {
                    $q->where('user_type', 'user');
                })
                        ->orderBy('id', 'desc');


            return Datatables::of($data)
                             ->addIndexColumn()
                             ->filter(function ($query) use ($request) {

                                 if ( !empty($request->get('search'))) {
                                     $query->orwhere('id', 'like', "%{$request->get('search')}%");
                                     $query->orwhere('name', 'like', "%{$request->get('search')}%");
                                     $query->orwhere('email', 'like', "%{$request->get('search')}%");

                                 }
                             })
                             ->addColumn('action', function ($row) {
                                 $user = Auth::user();

                                 $btn = '';


                                 $btn .= "<a title='Edit User Details' id='edit-item-child' data-item-id='$row->id'><i class='fas fa-edit'></i></a>";


                                 $btn .= "<a title='Delete Child User' class='btn-delete' id='delete-item' data-item-id='$row->id' >
                                                    <i class='fas fa-trash'></i></a>";

                                 if ($row->check_banned == 1) {
                                     $btn .= "<a title='Remove Banned' class='btn-banned' data-remote='$row->id' >
                                                    <i class='fa fa-ban' aria-hidden='true'></i></a>";
                                 }


                                 return $btn;
                             })
                             ->rawColumns(['action', 'id'])
                             ->make(true);
        }
    }

    public function DeleteSearchDealer(Request $request)
    {
        if ($request->ajax()) {
            $assigned_dealers = DB::table('users_dealer_mapping')->select('*')->where('user_id', '=',
                Auth::id())->first();
            $dealer_list = json_decode(@$assigned_dealers->dealers);

            if (Auth::user()->hasRole('SuperAdmin') || Auth::user()->hasRole('master')) {
                $data = User::select([
                    'id',
                    'name',
                    'email',
                    'phone',
                    'state',
                    'country',
                    'boats',
                    'libraries',
                    'parts',
                    'news',
                    'warranty',
                    'check_banned',
                ])
                            ->where(['delete_status' => 1])
                    //->where('role','user')
                            ->with('roles')
                            ->whereHas('roles', function ($q) {
                                $q->where('user_type', 'user');
                            })
                    /*->whereHas('roles', function ($q) {

                        $q->whereIn('name', ['Dealer', 'Customer', 'Prospective Dealer']);
    //                    if ($request->type == "Dealer") {
    //                        return $query->whereIn('name', $authorizedRoles);
    //                    } elseif ($request->type == "Prospective Dealer"){
    //                        return $query->whereNotIn('name', $authorizedRoles);
    //                    } elseif($request->type == "Customer") {
    //                        return $query->whereNotIn('name', $authorizedRoles);
    //                    }
                    })*/
                            ->orderBy('id', 'desc');
            } else {

                $data = User::select([
                    'id',
                    'name',
                    'email',
                    'phone',
                    'state',
                    'country',
                    'boats',
                    'libraries',
                    'parts',
                    'news',
                    'warranty',
                    'check_banned',
                ])
                            ->where(['delete_status' => 1])
                            ->whereIn('id', $dealer_list)
                            ->with('roles')
                            ->whereHas('roles', function ($q) {
                                $q->where('user_type', 'user');
                            })
                            ->orderBy('id', 'desc');

            }

            return Datatables::of($data)
                             ->addIndexColumn()
                             ->filter(function ($query) use ($request) {
                                 if ( !empty($request->get('role'))) {
                                     $query->whereHas('roles', function ($q) use ($request) {
                                         $q->where('roles.id', $request->get('role'));
                                     });
                                 }
                             })
                             ->addColumn('country', function ($row) {

                                 if ($row->country != "") {
                                     $countries = DB::table('countries')
                                                    ->select('id', 'name')
                                                    ->where('id', $row->country)
                                                    ->first();

                                     return $countries->name;

                                 }
                             })
                             ->addColumn('boats', function ($row) {
                                 if ($row->boats) {
                                     $jsonDecodeForBoat = json_decode($row->boats, true);
                                     if ($jsonDecodeForBoat) {
                                         $boats = DB::table('boat_modules')
                                                    ->select('name')
                                                    ->whereIn('id', $jsonDecodeForBoat)
                                                    ->get();

                                         $show = '';
                                         foreach ($boats as $boat) {
                                             if ($boat->name != "") {
                                                 $show .= substr($boat->name, 0, 1) . ",";
                                             }
                                         }

                                         return $show;
                                     } else {

                                         return "Null";
                                     }
                                 }
                             })
                             ->addColumn('libraries', function ($row) {

                                 if ($row->libraries) {
                                     $jsonDecodeForlib = json_decode($row->libraries, true);
                                     $show = '';
                                     if ($jsonDecodeForlib) {
                                         $boats = DB::table('libraries_models')
                                                    ->select('name')
                                                    ->whereIn('id', $jsonDecodeForlib)
                                                    ->get();
                                         foreach ($boats as $boat) {
                                             if ($boat->name == 'Boatmate') {
                                                 //$show .= substr($boat->name, 1, 2) . ",";
                                                 $show .= 'O' . ',';
                                             } elseif ($boat->name != "") {
                                                 $show .= substr($boat->name, 0, 1) . ",";
                                             }
                                         }

                                         return $show;
                                     }
                                 } else {
                                     return "Null";
                                 }

//                    if ($row->libraries) {
//                        $jsonDecodeForlib = json_decode($row->libraries, true);
//                        $show = '';
//                        if ($jsonDecodeForlib) {
//                            $boats = DB::table('libraries_models')
//                                       ->select('name')
//                                       ->whereIn('id', $jsonDecodeForlib)
//                                       ->get();
//
//                            foreach ($boats as $boat) {
//                                if ($boat->name != "") {
//                                    $show .= substr($boat->name, 0, 1) . ",";
//                                }
//                            }
//
//                            return $show;
//                        } else {
//                            return "Null";
//                        }
//                    }
                             })
                             ->editColumn('parts', function ($row) {

                                 if ($row->parts) {
                                     $jsonDecodeForpart = json_decode($row->parts, true);
                                     $show = '';
                                     if ($jsonDecodeForpart) {
                                         $boats = DB::table('part_manufacturer')
                                                    ->select('name')
                                                    ->whereIn('id', $jsonDecodeForpart)
                                                    ->get();

                                         foreach ($boats as $boat) {
                                             if ($boat->name != "") {
                                                 $show .= substr($boat->name, 0, 1) . ",";
                                             }
                                         }

                                         return $show;
                                     }
                                 } else {

                                     return "Null";
                                 }
                             })
                             ->editColumn('news', function ($row) {

                                 if ($row->news) {
                                     $jsonDecodeForpart = json_decode($row->news, true);

                                     $show = '';
                                     if ($jsonDecodeForpart) {
                                         $boats = DB::table('news_categories')
                                                    ->select('name')
                                                    ->whereIn('id', $jsonDecodeForpart)
                                                    ->get();

                                         foreach ($boats as $boat) {
                                             if ($boat->name != "") {
                                                 $show .= str_replace('Boats', '', substr($boat->name, 0, 1) . ",");
                                             }
                                         }

                                         return $show;
                                     }
                                 } else {

                                     return "Null";
                                 }
                             })
                             ->editColumn('warranty', function ($row) {
                                 if ($row->warranty) {
                                     $jsonDecodeForBoat = json_decode($row->warranty, true);
                                     if ($jsonDecodeForBoat) {
                                         $show = '';
                                         foreach ($jsonDecodeForBoat as $boat) {
                                             if (isset($boat)) {
                                                 $show .= substr($boat, 0, 1) . ",";
                                             }
                                         }

                                         return $show;
                                     } else {

                                         return "Null";
                                     }
                                 } else {
                                     return '';
                                 }
                             })->addColumn('boatsearch', function ($row) {
                    if ($row->boats) {
                        $jsonDecodeForBoat = json_decode($row->boats, true);
                        if ($jsonDecodeForBoat) {
                            $boats = DB::table('boat_modules')
                                       ->select('name')
                                       ->whereIn('id', $jsonDecodeForBoat)
                                       ->get();

                            $show = '';
                            foreach ($boats as $boat) {
                                if ($boat->name != "") {
                                    $show .= $boat->name . ",";
                                }
                            }

                            return $show;
                        } else {

                            return "Null";
                        }
                    }
                })
//
                             ->addColumn('action', function ($row) {
                    $user = Auth::user();

                    $btn = '';
                    /* if ($user->hasPermissionTo('user-edit')) {

                         $btn .= "<a title='Edit User Details' class='' href='users/$row->id/edit'><i class='fas fa-edit'></i></a>";
                     }
                     if ($user->hasPermissionTo('user-delete')) {

                         $btn .= "<a title='Delete User' class='btn-delete' data-remote='$row->id' style='cursor: pointer;'>
                                        <i class='fas fa-trash' style='color: #d52a1a'></i></a>";
                     }*/
                    if ($user->hasPermissionTo('user-delete')) {

                        $btn .= "<a title='Enable User' class='btn-enable' data-remote='$row->id'>
                                                                <i class='fa fa-ban'></i></a>";

                        if ($row->check_banned == 1) {
                            $btn .= "<a title='Remove Banned' class='btn-banned' data-remote='$row->id'>
                                                    <i class='fa fa-ban' aria-hidden='true'></i></a>";
                        }
                    }

                    return $btn;
                })
//                             ->addColumn('parentchild', function ($row) {
//                                 if ($row->parent_company == 0) {
//                                     $childcount = DB::table('users')->where('parent_company', $row->id)->count();
//                                     if ($childcount > 0) {
//                                         $btn = '<span style="cursor: pointer;font-weight: bold;">P</span>';
//                                         return $btn;
//                                     }
//                                 }
//                             })
                //->rawColumns(['action', 'id', 'parentchild'])
                             ->rawColumns(['action', 'id',])
                             ->make(true);
        }
    }

    public function adminFilterSearch(Request $request)
    {
        if ($request->ajax()) {
            $data = User::select([
                'id',
                'name',
                'email',
                'phone',
                'state',
                'country',
                'check_banned',
            ])
                        ->where('parent_company', 0)
                        ->where('delete_status', 0)
                        ->with('roles')
                //->where('role','admin')
                        ->whereHas('roles', function ($q) {
                    $q->where('user_type', 'admin');
                })
                /*->whereHas('roles', function ($q) {
                    $q->whereIn('name', ['Admin', 'SuperAdmin',]);
                })*/
                        ->orderBy('id', 'desc');

            return Datatables::of($data)
                             ->addIndexColumn()
                             ->filter(function ($query) use ($request) {
                                 if ( !empty($request->get('country'))) {
                                     $query->where('country', $request->get('country'));
                                 }
                                 //@Mohsin
                                 if ( !empty($request->get('role'))) {
                                     $query->whereHas('roles', function ($q) use ($request) {
                                         $q->where('roles.id', $request->get('role'));
                                     });
                                 }
                                 //End
                             })
                             ->addColumn('country', function ($row) {
                                 if ($row->country != "") {
                                     $countries = DB::table('countries')
                                                    ->select('id', 'name')
                                                    ->where('id', $row->country)
                                                    ->first();

                                     return $countries->name;
                                 }
                             })
                             ->editColumn('id', function ($row) use ($request) {
//                                 if ($request->type != "admin") {
//                                     return "<a title='View User Details' href='/users/$row->id?page=dealer'>$row->id</a>";
//                                 } else {
//                                 }
                                 return "<a title='View User Details' href='/users/$row->id/edit?page=admin'>$row->id</a>";
                             })
                             ->addColumn('action', function ($row) use ($request) {
                                 $user = Auth::user();
                                 $permission = Auth::user()->roles->pluck('name')[ 0 ] ?? '';
                                 $btn = '';
                                 $roles = $row->toArray();

//                                 if ($user->hasPermissionTo('user-edit')) {
//                                     if ($request->type != "admin") {
//                                         $btn .= "<a title='Edit User Details' class='' href='/users/$row->id/edit?page=dealer'><i class='fas fa-edit'></i></a>";
//                                     } else {
//                                         $btn .= "<a title='Edit User Details' class='' href='/users/$row->id/edit?page=admin'><i class='fas fa-edit'></i></a>";
//                                     }
//                                 }
                                 if ($user->hasPermissionTo('user-delete')) {
                                     $btn .= "<a title='Delete User' class='btn-delete' data-remote='$row->id'>
                                                    <i class='fas fa-trash'></i></a>";

                                     if ($row->check_banned == 1) {
                                         $btn .= "<a title='Remove Banned' class='btn-banned' data-remote='$row->id'>
                                                    <i class='fa fa-ban' aria-hidden='true'></i></a>";
                                     }
                                 }

                                 return $btn;
                             })
                             ->rawColumns(['action', 'id',])
                             ->make(true);

        }
    }

    public function FilterSearch(Request $request)
    {
        if ($request->ajax()) {

            //dump($request->all());
            //DB::enableQueryLog();
            $data = User::select([
                'id',
                'name',
                'email',
                'phone',
                'state',
                'country',
                'boats',
                'libraries',
                'parts',
                'news',
                'warranty',
                'check_banned',
            ])
                        ->where('parent_company', 0)->where('delete_status', 0)
                        ->with('roles')
                //->where('role','user')
                        ->whereHas('roles', function ($q) {
                    $q->where('user_type', 'user');
                })
                /*->whereHas('roles', function ($q) {
                    $q->whereIn('name', ['Customer', 'Dealer', 'Prospective Dealer']);
                })*/
                        ->orderBy('id', 'desc');//->get()->toArray();
            //dd($data);
            //dd(DB::getQueryLog());


            return Datatables::of($data)
                             ->addIndexColumn()
                             ->filter(function ($query) use ($request) {
                                 if ( !empty($request->get('country'))) {
                                     $query->where('country', $request->get('country'));
                                 }
                                 //@Mohsin
                                 if ( !empty($request->get('role'))) {
                                     $query->whereHas('roles', function ($q) use ($request) {
                                         $q->where('roles.id', $request->get('role'));
                                     });
                                 }
                                 //End
                             })
                             ->addColumn('country', function ($row) {
                                 if ($row->country != "") {
                                     $countries = DB::table('countries')
                                                    ->select('id', 'name')
                                                    ->where('id', $row->country)
                                                    ->first();

                                     return $countries->name;
                                 }
                             })
                             ->addColumn('boats', function ($row) {
                                 if ($row->boats) {
                                     $jsonDecodeForBoat = json_decode($row->boats, true);
                                     if ($jsonDecodeForBoat) {
                                         $boats = DB::table('boat_modules')
                                                    ->select('name')
                                                    ->whereIn('id', $jsonDecodeForBoat)
                                                    ->get();
                                         $show = '';
                                         foreach ($boats as $boat) {
                                             if ($boat->name != "") {
                                                 $show .= substr($boat->name, 0, 1) . ",";
                                             }
                                         }

                                         return $show;
                                     } else {

                                         return "Null";
                                     }
                                 }
                             })->addColumn('boatsearch', function ($row) {
                    if ($row->boats) {
                        $jsonDecodeForBoat = json_decode($row->boats, true);
                        if ($jsonDecodeForBoat) {
                            $boats = DB::table('boat_modules')
                                       ->select('name')
                                       ->whereIn('id', $jsonDecodeForBoat)
                                       ->get();

                            $show = '';
                            foreach ($boats as $boat) {
                                if ($boat->name != "") {
                                    $show .= $boat->name . ",";
                                }
                            }

                            return $show;
                        } else {

                            return "Null";
                        }
                    }
                })
                             ->editColumn('libraries', function ($row) {

                                 if ($row->libraries) {
                                     $jsonDecodeForlib = json_decode($row->libraries, true);
                                     $show = '';
                                     if ($jsonDecodeForlib) {
                                         $boats = DB::table('libraries_models')
                                                    ->select('name')
                                                    ->whereIn('id', $jsonDecodeForlib)
                                                    ->get();

                                         foreach ($boats as $boat) {
                                             if ($boat->name == 'Boatmate') {
                                                 //$show .= substr($boat->name, 1, 2) . ",";
                                                 $show .= 'O' . ',';
                                             } elseif ($boat->name != "") {
                                                 $show .= substr($boat->name, 0, 1) . ",";
                                             }
                                         }

                                         return $show;
                                     }

                                 } else {

                                     return "Null";
                                 }

                             })
                             ->editColumn('parts', function ($row) {

                                 if ($row->parts) {
                                     $jsonDecodeForpart = json_decode($row->parts, true);
                                     $show = '';
                                     if ($jsonDecodeForpart) {
                                         $boats = DB::table('part_manufacturer')
                                                    ->select('name')
                                                    ->whereIn('id', $jsonDecodeForpart)
                                                    ->get();

                                         foreach ($boats as $boat) {
                                             if ($boat->name != "") {
                                                 $show .= substr($boat->name, 0, 1) . ",";
                                             }
                                         }

                                         return $show;
                                     }
                                 } else {

                                     return "Null";
                                 }
                             })
                             ->editColumn('news', function ($row) {

                                 if ($row->news) {
                                     $jsonDecodeForpart = json_decode($row->news, true);

                                     $show = '';
                                     if ($jsonDecodeForpart) {
                                         $boats = DB::table('news_categories')
                                                    ->select('name')
                                                    ->whereIn('id', $jsonDecodeForpart)
                                                    ->get();

                                         foreach ($boats as $boat) {
                                             if ($boat->name != "") {
                                                 $show .= str_replace('Boats', '', substr($boat->name, 0, 1) . ",");
                                             }
                                         }

                                         return $show;
                                     }
                                 } else {

                                     return "Null";
                                 }
                             })
                             ->editColumn('warranty', function ($row) {
                                 if ($row->warranty) {
                                     $jsonDecodeForBoat = json_decode($row->warranty, true);
                                     if ($jsonDecodeForBoat) {
                                         $show = '';
                                         foreach ($jsonDecodeForBoat as $boat) {
                                             if (isset($boat)) {
                                                 $show .= substr($boat, 0, 1) . ",";
                                             }
                                         }

                                         return $show;
                                     } else {

                                         return "Null";
                                     }
                                 } else {

                                     return "Null";
                                 }
                             })
                             ->editColumn('id', function ($row) use ($request) {
                                 return "<a title='View User Details' href='/users/$row->id/edit?page=dealer'>$row->id</a>";
                             })
                             ->addColumn('action', function ($row) {
                                 $user = Auth::user();
                                 $permission = Auth::user()->roles->pluck('name')[ 0 ] ?? '';
                                 $btn = '';
                                 $roles = $row->toArray();
                                 $roles = $roles[ 'roles' ][ 0 ];

                                 if ($user->hasPermissionTo('user-edit')) {
                                     $btn .= "<a title='Edit User Details' class='' href='/users/$row->id?page=dealer'><i class='fas fa-eye'></i></a>";
                                     /*if ($permission == 'SuperAdmin') {
                                         if ($roles[ 'name' ] == 'SuperAdmin' or $roles[ 'name' ] == 'Admin' or $roles[ 'name' ] == 'admin'
                                             or $roles[ 'name' ] == 'dealer' or $roles[ 'name' ] == 'Dealer'
                                             or $roles[ 'name' ] == 'Customer' or $roles[ 'name' ] == 'customer'
                                                or $roles['name'] == 'Prospective Dealer') {
                                             $btn .= "<a title='Edit User Detailss' class='' href='/users/$row->id/edit?page=dealer'><i class='fas fa-edit'></i></a>";
                                         }
                                     }
                                     if ($permission == 'Admin' or $permission == 'admin') {
                                         if ($roles[ 'name' ] == 'Admin' or $roles[ 'name' ] == 'admin' or $roles[ 'name' ] == 'dealer' or $roles[ 'name' ] == 'Dealer'
                                             or $roles[ 'name' ] == 'Customer' or $roles[ 'name' ] == 'customer') {
                                             $btn .= "<a title='Edit User Details' class='' href='/users/$row->id/edit'><i class='fas fa-edit'></i></a>";
                                         }
                                     }
                                     if ($permission == 'Dealer' or $permission == 'dealer') {
                                         if ($roles[ 'name' ] == 'Admin' or $roles[ 'name' ] == 'admin' or $roles[ 'name' ] == 'dealer' or $roles[ 'name' ] == 'Dealer'
                                             or $roles[ 'name' ] == 'Customer' or $roles[ 'name' ] == 'customer') {
                                             $btn .= "<a title='Edit User Details' class='' href='/users/$row->id/edit'><i class='fas fa-edit'></i></a>";
                                         }
                                     }*/
                                 }
                                 if ($user->hasPermissionTo('user-delete')) {
                                     $btn .= "<a title='Delete User' class='btn-delete' data-remote='$row->id'>
                                                    <i class='fas fa-trash'></i></a>";

                                     if ($row->check_banned == 1) {
                                         $btn .= "<a title='Remove Banned' class='btn-banned' data-remote='$row->id'>
                                                    <i class='fa fa-ban' aria-hidden='true'></i></a>";
                                     }
                                     /*if ($permission == 'SuperAdmin') {
                                         if ($roles[ 'name' ] == 'SuperAdmin' or $roles[ 'name' ] == 'Admin' or $roles[ 'name' ] == 'admin'
                                             or $roles[ 'name' ] == 'dealer' or $roles[ 'name' ] == 'Dealer'
                                             or $roles[ 'name' ] == 'Customer' or $roles[ 'name' ] == 'customer'
                                             or $roles['name'] == 'Prospective Dealer') {
                                             $btn .= "<a title='Delete User' class='btn-delete' data-remote='$row->id' style='cursor: pointer;'>
                                                    <i class='fas fa-trash' style='color: #d52a1a'></i></a>";
                                         }
                                     }
                                     if ($permission == 'Admin' or $permission == 'admin') {
                                         if ($roles[ 'name' ] == 'Admin' or $roles[ 'name' ] == 'admin' or $roles[ 'name' ] == 'dealer' or $roles[ 'name' ] == 'Dealer'
                                             or $roles[ 'name' ] == 'Customer' or $roles[ 'name' ] == 'customer') {
                                             $btn .= "<a title='Delete User' class='btn-delete' data-remote='$row->id' style='cursor: pointer;'>
                                                    <i class='fas fa-trash' style='color: #d52a1a'></i></a>";
                                         }
                                     }*/
                                 }

                                 return $btn;
                             })
                             ->addColumn('parentchild', function ($row) {

                                 if ($row->parent_company == 0) {

                                     $childcount = DB::table('users')->where('parent_company', $row->id)->count();
                                     if ($childcount > 0) {
                                         $btn = '<span>P</span>';

                                         return $btn;
                                     }

                                 }
                             })
                             ->rawColumns(['action', 'id', 'roles', 'parentchild'])
                             ->make(true);


        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $roles = Role::pluck('name', 'name')->all();
//        if ($_GET[ 'page' ] == 'admin_create') {
//            unset($roles[ 'Customer' ]);
//            unset($roles[ 'Dealer' ]);
//            unset($roles[ 'Prospective Dealer' ]);
//        } elseif ($_GET[ 'page' ] == 'dealer_create') {
//            unset($roles[ 'Admin' ]);
//            unset($roles[ 'SuperAdmin' ]);
//        }
        $role = Auth::user()->getRoleNames()->toArray();

        if (Auth::user()->hasRole('master')) {


        } else {
            if ($_GET[ 'page' ] == 'admin_create') {
                if ($role[ 0 ] == 'Admin') {
                    unset($roles[ 'SuperAdmin' ]);
                    unset($roles[ 'Customer' ]);
                    unset($roles[ 'Dealer' ]);
                    unset($roles[ 'master' ]);
                    unset($roles[ 'Prospective Dealer' ]);
                } else {
                    //$roles = Role::pluck('name', 'name')->all();
                    unset($roles[ 'Customer' ]);
                    unset($roles[ 'Dealer' ]);
                    unset($roles[ 'Prospective Dealer' ]);
                    unset($roles[ 'master' ]);
                }
            } elseif ($_GET[ 'page' ] == 'dealer_create') {
                unset($roles[ 'admin' ]);
                unset($roles[ 'Admin' ]);
                unset($roles[ 'SuperAdmin' ]);
                unset($roles[ 'master' ]);
            }
        }

//        if (Auth::user()->hasRole('admin') || Auth::user()->hasRole('Admin')) {
//            $roles = Role::pluck('name', 'name')->all();
//            unset($roles[ 'SuperAdmin' ]);
//        } else {
//            $roles = Role::pluck('name', 'name')->all();
//        }
//
//        if (Auth::user()->hasRole('admin') || Auth::user()->hasRole('Admin')) {
//            $roles = Role::pluck('name', 'name')->all();
//            unset($roles[ 'SuperAdmin' ]);
//        } else {
//            $roles = Role::pluck('name', 'name')->all();
//        }

        $countries = Country::get(["name", "id"]);

        $parentusers = DB::table('users')->select('id', 'name')->where('parent_company', '=',
            0)->get();

        $dbname = \Illuminate\Support\Facades\Session::get('database_name');
        if ($dbname != "") {
            $libraries = LibrariesModel::get(["name", "id"]);


            $boats = $this->boatsNewUser->viewAllBoats();

            $parts = $this->manufacturerInterface->all();

            $news = DB::table('news_categories')->select('id', 'name', 'parent_category')->where('parent_category',
                '!=',
                0)->get();
        } else {
            $libraries = array();
            $boats = array();
            $parts = array();
            $news = array();

        }
        $product_name = "";
        $dbname = \Illuminate\Support\Facades\Session::get('database_name');
        if ($dbname == "") {
            $extend = 'layoutmaster.app';
            $showcontent = 'contentmaster';
        } else {
            $extend = 'layouts.app';
            $showcontent = 'content';
            $product_name = $this->getproductname();
        }


        return view('user.create',
            compact('roles', 'countries', 'boats', 'libraries', 'parts', 'news', 'parentusers', 'extend', 'showcontent',
                'product_name'));
    }

    public function createcompanyuser()
    {
        $user = DB::table('users')->select('parent_company')->where('id', Auth::id())->first();
        if ($user->parent_company != 0) {
            return abort(403, 'User does not have the right permissions.');
        }
        $countries = Country::get(["name", "id"]);

        return view('user.createcompanyuser', compact('countries'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {

        $dbname = \Illuminate\Support\Facades\Session::get('database_name');

        if ($dbname != "") {
            $this->validate($request, [
                'first_name' => 'required',
                //'address'                 => 'required',
                //'city'  => 'required',
                //'state'  => 'required',
                //  'zip'                     => 'required',
                'country'    => 'required',
                'phone'      => 'required',
                'email'      => 'required|email|unique:users,email',
                'password'   => [
                    'required',
                    'regex:/^\S*$/u',
                    \Illuminate\Validation\Rules\Password::min(8)->letters()->mixedCase()->numbers()->symbols(),
                ],
                'password.'  => '',
                'roles'      => 'required',
                /*'tige_percentage'         => 'required',
                'supra_percentage'        => 'required',
                'moomba_percentage'       => 'required',
                'atx_percentage'          => 'required',
                'barletta_percentage'     => 'required',
                'indmar_percentage'       => 'required',
                'boatmate_percentage'     => 'required',
                'tigeboat_percentage'     => 'required',
                'supraboat_percentage'    => 'required',
                'moombaboat_percentage'   => 'required',
                'atxboat_percentage'      => 'required',
                'barlettaboat_percentage' => 'required',*/
                // 'boats'    => 'required',

            ]);
        } else {
            $this->validate($request, [
                'first_name' => 'required',
                'country'    => 'required',
                'phone'      => 'required',
                'email'      => 'required|email|unique:users,email',
                'password'   => [
                    'required',
                    'regex:/^\S*$/u',
                    \Illuminate\Validation\Rules\Password::min(8)->letters()->mixedCase()->numbers()->symbols(),
                ],
                'password.'  => '',
                'roles'      => 'required',
            ]);


        }
        $input = $request->all();

        if ($request->input('roles') == "Dealer") {

            $tier_id = \Illuminate\Support\Facades\Session::get('tier_id');
            $organizationkey = \Illuminate\Support\Facades\Session::get('organization_key');
            $tiers = DB::connection('master')->table('tiers')->where('id', $tier_id)->get()->first();
            $max_dealers = $tiers->max_dealers;
            $dealer_count = User::whereHas("roles", function ($q) {
                $q->where("name", "Dealer");
                $q->where("parent_company", 0);
                $q->where("delete_status", 0);
            })->get()->count();
            if ($dealer_count >= $max_dealers && $max_dealers > 0) {
                return redirect('/users/dealers')->with('error', 'Max Dealer Count Exceeded.');
            }
        }
        $input[ 'parent_company' ] = 0;

        $password = $request->password;

//print_r($input); die;
        $input[ 'password' ] = Hash::make($input[ 'password' ]);

        if ($dbname != "") {
            // $input[ 'boats' ] = json_encode($input[ 'boats' ]);

            if (empty($input[ 'boats' ])) {

                $input[ 'boats' ] = "null";
            } else {

                $input[ 'boats' ] = json_encode($input[ 'boats' ]);
            }
            if (empty($input[ 'libraries' ])) {

                $input[ 'libraries' ] = null;
            } else {

                $input[ 'libraries' ] = json_encode($input[ 'libraries' ]);
            }
            if (empty($input[ 'parts' ])) {

                $input[ 'parts' ] = null;
            } else {

                $input[ 'parts' ] = json_encode($input[ 'parts' ]);
            }
            if (empty($input[ 'news' ])) {

                $input[ 'news' ] = null;
            } else {

                $input[ 'news' ] = json_encode($input[ 'news' ]);
            }
            if (empty($input[ 'warranty' ])) {

                $input[ 'warranty' ] = null;
            } else {

                $input[ 'warranty' ] = json_encode($input[ 'warranty' ]);
            }
        }

        $input[ 'name' ] = $request->input('first_name') . ' ' . $request->input('last_name');
        $user = User::create($input);
        $user->assignRole($request->input('roles'));

        if ($input[ 'onpage' ] == 'admin_create' && $dbname != "") {

            $encodeBoats = [];
            $boats = $this->boatsNewUser->viewAllBoats();
            foreach ($boats as $boat) {
                $encodeBoats[] = $boat->id;
            }

            $encodeParts = [];
            $parts = $this->manufacturerInterface->all();
            foreach ($parts as $part) {
                $encodeParts[] = $part->id;
            }

            $news = DB::table('news_categories')
                      ->select('id', 'name', 'parent_category')
                      ->where('parent_category', '!=', 0)
                      ->get();
            $encodeNews = [];
            foreach ($news as $value) {
                $encodeNews[] = $value->id;
            }

            $libraries = DB::table('libraries_models')
                           ->select('id', 'name')
                           ->get();
            $encodeLibraries = [];
            foreach ($libraries as $library) {
                $encodeLibraries[] = $library->id;
            }

            $encodeWarranty = [];
            $boats = $this->boatsNewUser->viewAllBoats();
            foreach ($boats as $value) {
                $encodeWarranty[] = $value->name;
            }

            $modules = DB::table('users')
                         ->where('id', $user->id)
                         ->update([
                             'boats'     => json_encode($encodeBoats),
                             'parts'     => json_encode($encodeParts),
                             'news'      => json_encode($encodeNews),
                             'warranty'  => json_encode($encodeWarranty),
                             'libraries' => json_encode($encodeLibraries),
                         ]);


        }

        $name = Auth::user()->name;
        $log = $name . " added new User " . $request->input('name') . " " . $request->input('email') . " with Role " . $request->input('roles');
        \LogActivity::addToLog($log, $type = 'user');

        //User Permission
        if ($input[ 'roles' ] == 'dealer' || $input[ 'roles' ] == 'Dealer') {
            $boatView = [
                'user_id'    => $user->id,
                'type'       => 'boat',
                'email'      => $input[ 'email' ],
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ];
            DB::table('email_preferences_user')->insertGetId($boatView);
            $partView = [
                'user_id'    => $user->id,
                'type'       => 'part',
                'email'      => $input[ 'email' ],
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ];
            DB::table('email_preferences_user')->insertGetId($partView);
            $warrantyView = [
                'user_id'    => $user->id,
                'type'       => 'warranty',
                'email'      => $input[ 'email' ],
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ];
            DB::table('email_preferences_user')->insertGetId($warrantyView);
        }

        if ($input[ 'redirect' ] == 'on') {
            if ($input[ 'onpage' ] == "dealer_create") {
                return redirect()->route('users.dealers')
                                 ->with('success', 'User Created successfully.');
            } else {
                return redirect()->route('users.index')
                                 ->with('success', 'User Created successfully.');
            }
        } elseif ($input[ 'redirect' ] == 'off') {
            if ($input[ 'onpage' ] == "dealer_create") {
                return redirect('/users/create?page=dealer_create')->with('success', 'User Created successfully.');
            } elseif ($input[ 'onpage' ] == 'admin_create') {
                return redirect('/users/create?page=admin_create')->with('success', 'User Created successfully.');
            } else {
                return redirect('/users/create?page=admin_create')->with('success', 'User Created successfully.');
            }
        }

        return redirect()->route('users.index')
                         ->with('success', 'User Created successfully.');
    }


    public function storecompanyuser(Request $request)
    {


        $this->validate($request, [
            'name'     => 'required',
            'email'    => 'required|email|unique:users,email',
            'password' => [
                'required',
                'regex:/^\S*$/u',
                \Illuminate\Validation\Rules\Password::min(8)->letters()->mixedCase()->numbers()->symbols(),
            ],
        ]);

        $input = $request->all();

        $password = $request->password;

        $parentuserid = Auth::id();

        $parentuser = User::find($parentuserid);
        $rolename = $parentuser->getRoleNames();

        $input[ 'password' ] = Hash::make($input[ 'password' ]);


        $input[ 'boats' ] = $parentuser->boats;

        $input[ 'libraries' ] = $parentuser->libraries;

        $input[ 'parts' ] = $parentuser->parts;

        $input[ 'news' ] = $parentuser->news;

        $input[ 'warranty' ] = $parentuser->warranty;

        $input[ 'address' ] = $parentuser->address;
        $input[ 'city' ] = $parentuser->city;
        $input[ 'state' ] = $parentuser->state;
        $input[ 'zip' ] = $parentuser->zip;
        $input[ 'country' ] = $parentuser->country;
        $input[ 'phone' ] = $parentuser->phone;

        $input[ 'tigeboat_percentage' ] = $parentuser->tigeboat_percentage;
        $input[ 'supraboat_percentage' ] = $parentuser->supraboat_percentage;
        $input[ 'moombaboat_percentage' ] = $parentuser->moombaboat_percentage;
        $input[ 'atxboat_percentage' ] = $parentuser->atxboat_percentage;
        $input[ 'barlettaboat_percentage' ] = $parentuser->barlettaboat_percentage;


        $input[ 'tigeretail_percentage' ] = $parentuser->tigeretail_percentage;
        $input[ 'supraretail_percentage' ] = $parentuser->supraretail_percentage;
        $input[ 'moombaretail_percentage' ] = $parentuser->moombaretail_percentage;
        $input[ 'atxretail_percentage' ] = $parentuser->atxretail_percentage;
        $input[ 'barlettaretail_percentage' ] = $parentuser->barlettaretail_percentage;


        $input[ 'tige_percentage' ] = $parentuser->tige_percentage;
        $input[ 'supra_percentage' ] = $parentuser->supra_percentage;
        $input[ 'moomba_percentage' ] = $parentuser->moomba_percentage;
        $input[ 'atx_percentage' ] = $parentuser->atx_percentage;
        $input[ 'barletta_percentage' ] = $parentuser->barletta_percentage;
        $input[ 'indmar_percentage' ] = $parentuser->indmar_percentage;
        $input[ 'boatmate_percentage' ] = $parentuser->boatmate_percentage;

        $input[ 'tige_partretailpercentage' ] = $parentuser->tige_partretailpercentage;
        $input[ 'supra_partretailpercentage' ] = $parentuser->supra_partretailpercentage;
        $input[ 'moomba_partretailpercentage' ] = $parentuser->moomba_partretailpercentage;
        $input[ 'atx_partretailpercentage' ] = $parentuser->atx_partretailpercentage;
        $input[ 'barletta_partretailpercentage' ] = $parentuser->barletta_partretailpercentage;
        $input[ 'indmar_partretailpercentage' ] = $parentuser->indmar_partretailpercentage;
        $input[ 'boatmate_partretailpercentage' ] = $parentuser->boatmate_partretailpercentage;


        $input[ 'tige_hourrate' ] = $parentuser->tige_hourrate;
        $input[ 'supra_hourrate' ] = $parentuser->supra_hourrate;
        $input[ 'moomba_hourrate' ] = $parentuser->moomba_hourrate;
        $input[ 'atx_hourrate' ] = $parentuser->atx_hourrate;
        $input[ 'barletta_hourrate' ] = $parentuser->barletta_hourrate;


        $input[ 'tige_warrantypartpercentage' ] = $parentuser->tige_warrantypartpercentage;
        $input[ 'supra_warrantypartpercentage' ] = $parentuser->supra_warrantypartpercentage;
        $input[ 'moomba_warrantypartpercentage' ] = $parentuser->moomba_warrantypartpercentage;
        $input[ 'atx_warrantypartpercentage' ] = $parentuser->atx_warrantypartpercentage;
        $input[ 'barletta_warrantypartpercentage' ] = $parentuser->barletta_warrantypartpercentage;


        $input[ 'tigeboatbase_percentage' ] = $parentuser->tigeboatbase_percentage;
        $input[ 'supraboatbase_percentage' ] = $parentuser->supraboatbase_percentage;
        $input[ 'moombaboatbase_percentage' ] = $parentuser->moombaboatbase_percentage;
        $input[ 'atxboatbase_percentage' ] = $parentuser->atxboatbase_percentage;
        $input[ 'barlettaboatbase_percentage' ] = $parentuser->barlettaboatbase_percentage;

        $input[ 'tigeretailbase_percentage' ] = $parentuser->tigeretailbase_percentage;
        $input[ 'supraretailbase_percentage' ] = $parentuser->supraretailbase_percentage;
        $input[ 'moombaretailbase_percentage' ] = $parentuser->moombaretailbase_percentage;
        $input[ 'atxretailbase_percentage' ] = $parentuser->atxretailbase_percentage;
        $input[ 'barlettaretailbase_percentage' ] = $parentuser->barlettaretailbase_percentage;

        $input[ 'tigeboatengine_percentage' ] = $parentuser->tigeboatengine_percentage;
        $input[ 'supraboatengine_percentage' ] = $parentuser->supraboatengine_percentage;
        $input[ 'moombaboatengine_percentage' ] = $parentuser->moombaboatengine_percentage;
        $input[ 'atxboatengine_percentage' ] = $parentuser->atxboatengine_percentage;
        $input[ 'barlettaboatengine_percentage' ] = $parentuser->barlettaboatengine_percentage;

        $input[ 'tigeretailengine_percentage' ] = $parentuser->tigeretailengine_percentage;
        $input[ 'supraretailengine_percentage' ] = $parentuser->supraretailengine_percentage;
        $input[ 'moombaretailengine_percentage' ] = $parentuser->moombaretailengine_percentage;
        $input[ 'atxretailengine_percentage' ] = $parentuser->atxretailengine_percentage;
        $input[ 'barlettaretailengine_percentage' ] = $parentuser->barlettaretailengine_percentage;


        $input[ 'product_base_percentage' ] = $parentuser->product_base_percentage;
        $input[ 'product_base_retail_percentage' ] = $parentuser->product_base_retail_percentage;
        $input[ 'product_engine_percentage' ] = $parentuser->product_engine_percentage;
        $input[ 'product_engine_retail_percentage' ] = $parentuser->product_engine_retail_percentage;
        $input[ 'product_percentage' ] = $parentuser->product_percentage;
        $input[ 'product_retail_percentage' ] = $parentuser->product_retail_percentage;
        $input[ 'part_dealer_percentage' ] = $parentuser->part_dealer_percentage;
        $input[ 'part_retail_percentage' ] = $parentuser->part_retail_percentage;
        $input[ 'warranty_part_percentage' ] = $parentuser->warranty_part_percentage;
        $input[ 'hourly_rate' ] = $parentuser->hourly_rate;

        $input[ 'parent_company' ] = $parentuser->id;

        $input[ 'floor_finance' ] = $parentuser->floor_finance;
        $input[ 'lattitude' ] = $parentuser->lattitude;
        $input[ 'longitude' ] = $parentuser->longitude;

        // $input[ 'role' ] = $parentuser->role;

        // dd($input);
        $user = User::create($input);
        $user->assignRole($rolename[ 0 ]);

        $name = Auth::user()->name;
        $log = 'Dealer ' . $name . " has Added new Company User.<br> Name: " . $request->input('name') . ", Email: " . $request->input('email');
        //$log = $name . " added new Company User " . $request->input('name') . " " . $request->input('email') . " with Role " . $request->input('roles');
        \LogActivity::addToLog($log, $type = 'user');

        if ($input[ 'redirect' ] == 'on') {
            return redirect()->route('user.companyindex')
                             ->with('success', 'Sub Account Created successfully.');
        } elseif ($input[ 'redirect' ] == 'off') {
            return redirect()->route('user.createcompanyuser')->with('success', 'Sub Account Created successfully.');
        }

        return redirect()->route('user.companyindex')
                         ->with('success', 'Sub Account Created successfully.');
    }

    public function AddChildUser(Request $request)
    {
        $this->validate($request, [
            'name'     => 'required',
            'email'    => 'required',
            'password' => [
                'required',
                'regex:/^\S*$/u',
                \Illuminate\Validation\Rules\Password::min(8)->letters()->mixedCase()->numbers()->symbols(),
            ],
        ]);

        $input = $request->all();

        $password = $request->password;
        $email = $input[ 'email' ];

        $checkemail = DB::table('users')
                        ->select('id')
                        ->where('email', $email)
                        ->get()->first();

        if (@$checkemail->id > 0) {

            return 1;
        }
        $parentuserid = $input[ 'dealer_id' ];

        $parentuser = User::find($parentuserid);
        $rolename = $parentuser->getRoleNames();

        $input[ 'password' ] = Hash::make($input[ 'password' ]);


        $input[ 'boats' ] = $parentuser->boats;

        $input[ 'libraries' ] = $parentuser->libraries;

        $input[ 'parts' ] = $parentuser->parts;


        $input[ 'news' ] = $parentuser->news;

        $input[ 'warranty' ] = $parentuser->news;

        $input[ 'address' ] = $parentuser->address;
        $input[ 'city' ] = $parentuser->city;
        $input[ 'state' ] = $parentuser->state;
        $input[ 'zip' ] = $parentuser->zip;
        $input[ 'country' ] = $parentuser->country;
        $input[ 'phone' ] = $parentuser->phone;

        $input[ 'tigeboat_percentage' ] = $parentuser->tigeboat_percentage;
        $input[ 'supraboat_percentage' ] = $parentuser->supraboat_percentage;
        $input[ 'moombaboat_percentage' ] = $parentuser->moombaboat_percentage;
        $input[ 'atxboat_percentage' ] = $parentuser->atxboat_percentage;
        $input[ 'barlettaboat_percentage' ] = $parentuser->barlettaboat_percentage;

        $input[ 'tigeretail_percentage' ] = $parentuser->tigeretail_percentage;
        $input[ 'supraretail_percentage' ] = $parentuser->supraretail_percentage;
        $input[ 'moombaretail_percentage' ] = $parentuser->moombaretail_percentage;
        $input[ 'atxretail_percentage' ] = $parentuser->atxretail_percentage;
        $input[ 'barlettaretail_percentage' ] = $parentuser->barlettaretail_percentage;


        $input[ 'tige_percentage' ] = $parentuser->tige_percentage;
        $input[ 'supra_percentage' ] = $parentuser->supra_percentage;
        $input[ 'moomba_percentage' ] = $parentuser->moomba_percentage;
        $input[ 'atx_percentage' ] = $parentuser->atx_percentage;
        $input[ 'barletta_percentage' ] = $parentuser->barletta_percentage;
        $input[ 'indmar_percentage' ] = $parentuser->indmar_percentage;
        $input[ 'boatmate_percentage' ] = $parentuser->boatmate_percentage;

        $input[ 'tige_partretailpercentage' ] = $parentuser->tige_partretailpercentage;
        $input[ 'supra_partretailpercentage' ] = $parentuser->supra_partretailpercentage;
        $input[ 'moomba_partretailpercentage' ] = $parentuser->moomba_partretailpercentage;
        $input[ 'atx_partretailpercentage' ] = $parentuser->atx_partretailpercentage;
        $input[ 'barletta_partretailpercentage' ] = $parentuser->barletta_partretailpercentage;
        $input[ 'indmar_partretailpercentage' ] = $parentuser->indmar_partretailpercentage;
        $input[ 'boatmate_partretailpercentage' ] = $parentuser->boatmate_partretailpercentage;


        $input[ 'tige_hourrate' ] = $parentuser->tige_hourrate;
        $input[ 'supra_hourrate' ] = $parentuser->supra_hourrate;
        $input[ 'moomba_hourrate' ] = $parentuser->moomba_hourrate;
        $input[ 'atx_hourrate' ] = $parentuser->atx_hourrate;
        $input[ 'barletta_hourrate' ] = $parentuser->barletta_hourrate;


        $input[ 'tige_warrantypartpercentage' ] = $parentuser->tige_warrantypartpercentage;
        $input[ 'supra_warrantypartpercentage' ] = $parentuser->supra_warrantypartpercentage;
        $input[ 'moomba_warrantypartpercentage' ] = $parentuser->moomba_warrantypartpercentage;
        $input[ 'atx_warrantypartpercentage' ] = $parentuser->atx_warrantypartpercentage;
        $input[ 'barletta_warrantypartpercentage' ] = $parentuser->barletta_warrantypartpercentage;

        $input[ 'tigeboatbase_percentage' ] = $parentuser->tigeboatbase_percentage;
        $input[ 'supraboatbase_percentage' ] = $parentuser->supraboatbase_percentage;
        $input[ 'moombaboatbase_percentage' ] = $parentuser->moombaboatbase_percentage;
        $input[ 'atxboatbase_percentage' ] = $parentuser->atxboatbase_percentage;
        $input[ 'barlettaboatbase_percentage' ] = $parentuser->barlettaboatbase_percentage;

        $input[ 'tigeretailbase_percentage' ] = $parentuser->tigeretailbase_percentage;
        $input[ 'supraretailbase_percentage' ] = $parentuser->supraretailbase_percentage;
        $input[ 'moombaretailbase_percentage' ] = $parentuser->moombaretailbase_percentage;
        $input[ 'atxretailbase_percentage' ] = $parentuser->atxretailbase_percentage;
        $input[ 'barlettaretailbase_percentage' ] = $parentuser->barlettaretailbase_percentage;

        $input[ 'tigeboatengine_percentage' ] = $parentuser->tigeboatengine_percentage;
        $input[ 'supraboatengine_percentage' ] = $parentuser->supraboatengine_percentage;
        $input[ 'moombaboatengine_percentage' ] = $parentuser->moombaboatengine_percentage;
        $input[ 'atxboatengine_percentage' ] = $parentuser->atxboatengine_percentage;
        $input[ 'barlettaboatengine_percentage' ] = $parentuser->barlettaboatengine_percentage;

        $input[ 'tigeretailengine_percentage' ] = $parentuser->tigeretailengine_percentage;
        $input[ 'supraretailengine_percentage' ] = $parentuser->supraretailengine_percentage;
        $input[ 'moombaretailengine_percentage' ] = $parentuser->moombaretailengine_percentage;
        $input[ 'atxretailengine_percentage' ] = $parentuser->atxretailengine_percentage;
        $input[ 'barlettaretailengine_percentage' ] = $parentuser->barlettaretailengine_percentage;


        $input[ 'product_base_percentage' ] = $parentuser->product_base_percentage;
        $input[ 'product_base_retail_percentage' ] = $parentuser->product_base_retail_percentage;
        $input[ 'product_engine_percentage' ] = $parentuser->product_engine_percentage;
        $input[ 'product_engine_retail_percentage' ] = $parentuser->product_engine_retail_percentage;
        $input[ 'product_percentage' ] = $parentuser->product_percentage;
        $input[ 'product_retail_percentage' ] = $parentuser->product_retail_percentage;
        $input[ 'part_dealer_percentage' ] = $parentuser->part_dealer_percentage;
        $input[ 'part_retail_percentage' ] = $parentuser->part_retail_percentage;
        $input[ 'warranty_part_percentage' ] = $parentuser->warranty_part_percentage;
        $input[ 'hourly_rate' ] = $parentuser->hourly_rate;


        $input[ 'parent_company' ] = $parentuser->id;

        $input[ 'floor_finance' ] = $parentuser->floor_finance;
        $input[ 'lattitude' ] = $parentuser->lattitude;
        $input[ 'longitude' ] = $parentuser->longitude;
        // $input[ 'role' ] = $parentuser->role;

        // dd($input);
        $user = User::create($input);
        $user->assignRole($rolename[ 0 ]);

        $name = Auth::user()->name;
        $log = $name . " added new Sub Account User " . $request->input('name') . " " . $request->input('email') . " with Role " . $request->input('roles');
        \LogActivity::addToLog($log, $type = 'user');

        $check = \request()->session()->flash('success', 'Boat Order Saved successfully.');

        return response()->json($request);
    }

    public function EditChildUser(Request $request)
    {
        $this->validate($request, [
            'modal-input-name' => 'required',
        ]);
        $input = $request->all();
        $user_id = $input[ 'modal-input-spec-id' ];
        if ( !empty($input[ 'modal-input-password' ])) {
            $rules = [
                'modal-input-password' => [
                    'regex:/^\S*$/u',
                    \Illuminate\Validation\Rules\Password::min(8)->letters()->mixedCase()->numbers()->symbols(),
                ],
            ];
            $validation = \Validator::make($input, $rules);
            if ($validation->fails()) {
                return response('Invalid Password', 422);
            }

            $input[ 'password' ] = Hash::make($input[ 'modal-input-password' ]);
        } else {
            $input = Arr::except($input, array('modal-input-password'));
        }

        $user = User::find($user_id);

        //print_r($rolename); die;
        $editname = $input[ 'modal-input-name' ] == $user[ 'name' ] ? "" : " <br />Changed Name From " . $user[ 'name' ] . " To " . $input[ 'modal-input-name' ];
        $editpass = !empty($input[ 'modal-input-password' ]) ? " <br />Changed Password " : "";


        $name = Auth::user()->name;


        $log = $name . " Updated User " . $user[ 'name' ] . "<br />" . $editname . $editpass;

        \LogActivity::addToLog($log, 'user');
        $input[ 'name' ] = $input[ 'modal-input-name' ];

        $user->update($input);

        return response()->json($request);
    }


    public function DeleteChildUser(Request $request)
    {

        if ($request->ajax()) {

            $input = $request->all();
            $us = User::find($input[ 'user_id' ]);
            $name = Auth::user()->name;
            $log = $name . " Deleted User " . $us->name;
            \LogActivity::addToLog($log, 'user');
            // User::find($input['user_id'])->delete();

            DB::update('update users set delete_status=?,updated_at=? where id = ?',
                [
                    1,
                    Carbon::now(),
                    $input[ 'user_id' ]
                ]);

            return response()->json($request);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $user = User::find($id);

        $country = DB::table('countries')->select('id', 'name', 'sortname')->where('id', $user->country)->first();

        $assigned_dealers = DB::table('users_dealer_mapping')->select('*')->where('user_id', '=', Auth::id())->first();
        $dealer_list = json_decode(@$assigned_dealers->dealers);
        if ($dealer_list) {

        } else {
            $dealer_list = array();
        }

        if (Auth::user()->hasRole('SuperAdmin') || Auth::user()->hasRole('master')) {

            //DO Nothing
        } else {

            if (isset($dealer_list) && is_array($dealer_list) && in_array($id, $dealer_list)) {

            } else {
                abort(403);
            }
        }

        //$state = DB::table('states')->select('id', 'name')->where('id', $user->state)->first();
        //$city = DB::table('cities')->select('id', 'name', 'state_id')->where('id', $user->city)->first();

        //$jsonDecodeForBoat = json_decode($user->boats, true);
        //$boat = DB::table('boat_modules')->select('id', 'name')->whereIn('id', $jsonDecodeForBoat)->get();

        $boatPartPercent = [
            'tigeboat_percentage'             => $user->tigeboat_percentage,
            'supraboat_percentage'            => $user->supraboat_percentage,
            'moombaboat_percentage'           => $user->moombaboat_percentage,
            'atxboat_percentage'              => $user->atxboat_percentage,
            'barlettaboat_percentage'         => $user->barlettaboat_percentage,
            'tige_percentage'                 => $user->tige_percentage,
            'supra_percentage'                => $user->supra_percentage,
            'moomba_percentage'               => $user->moomba_percentage,
            'atx_percentage'                  => $user->atx_percentage,
            'barletta_percentage'             => $user->barletta_percentage,
            'indmar_percentage'               => $user->indmar_percentage,
            'boatmate_percentage'             => $user->boatmate_percentage,
            'tige_partretailpercentage'       => $user->tige_partretailpercentage,
            'supra_partretailpercentage'      => $user->supra_partretailpercentage,
            'moomba_partretailpercentage'     => $user->moomba_partretailpercentage,
            'atx_partretailpercentage'        => $user->atx_partretailpercentage,
            'barletta_partretailpercentage'   => $user->barletta_partretailpercentage,
            'indmar_partretailpercentage'     => $user->indmar_partretailpercentage,
            'boatmate_partretailpercentage'   => $user->boatmate_partretailpercentage,
            'tige_warrantypartpercentage'     => $user->tige_warrantypartpercentage,
            'supra_warrantypartpercentage'    => $user->supra_warrantypartpercentage,
            'moomba_warrantypartpercentage'   => $user->moomba_warrantypartpercentage,
            'atx_warrantypartpercentage'      => $user->atx_warrantypartpercentage,
            'barletta_warrantypartpercentage' => $user->barletta_warrantypartpercentage,
            'tige_hourrate'                   => $user->tige_hourrate,
            'supra_hourrate'                  => $user->supra_hourrate,
            'moomba_hourrate'                 => $user->moomba_hourrate,
            'atx_hourrate'                    => $user->atx_hourrate,
            'barletta_hourrate'               => $user->barletta_hourrate,
            'tigeboatbase_percentage'         => $user->tigeboatbase_percentage,
            'supraboatbase_percentage'        => $user->supraboatbase_percentage,
            'moombaboatbase_percentage'       => $user->moombaboatbase_percentage,
            'atxboatbase_percentage'          => $user->atxboatbase_percentage,
            'barlettaboatbase_percentage'     => $user->barlettaboatbase_percentage,
            'tigeretailbase_percentage'       => $user->tigeretailbase_percentage,
            'supraretailbase_percentage'      => $user->supraretailbase_percentage,
            'moombaretailbase_percentage'     => $user->moombaretailbase_percentage,
            'atxretailbase_percentage'        => $user->atxretailbase_percentage,
            'barlettaretailbase_percentage'   => $user->barlettaretailbase_percentage,
            'tigeboatengine_percentage'       => $user->tigeboatengine_percentage,
            'supraboatengine_percentage'      => $user->supraboatengine_percentage,
            'moombaboatengine_percentage'     => $user->moombaboatengine_percentage,
            'atxboatengine_percentage'        => $user->atxboatengine_percentage,
            'barlettaboatengine_percentage'   => $user->barlettaboatengine_percentage,
            'tigeretailengine_percentage'     => $user->tigeretailengine_percentage,
            'supraretailengine_percentage'    => $user->supraretailengine_percentage,
            'moombaretailengine_percentage'   => $user->moombaretailengine_percentage,
            'atxretailengine_percentage'      => $user->atxretailengine_percentage,
            'barlettaretailengine_percentage' => $user->barlettaretailengine_percentage,
            'tigeretail_percentage'           => $user->tigeretail_percentage,
            'supraretail_percentage'          => $user->supraretail_percentage,
            'moombaretail_percentage'         => $user->moombaretail_percentage,
            'atxretail_percentage'            => $user->atxretail_percentage,
            'barlettaretail_percentage'       => $user->barlettaretail_percentage,

        ];

        $boats = json_decode($user->boats, true);
        $boatsQuery = [];
        if ($boats != null) {
            $boatsQuery = DB::table('boat_modules')->select('name')->whereIn('id', $boats)->get();
        }

        $parts = json_decode($user->parts, true);
        $partsQuery = [];
        if ($parts != null) {
            $partsQuery = DB::table('part_manufacturer')->select('name')->whereIn('id', $parts)->get();
        }

        $news = json_decode($user->news, true);
        $newsQuery = [];
        if ($news != null) {
            $newsQuery = DB::table('news_categories')->select('name')->whereIn('id', $news)->get();
        }

        $library = json_decode($user->libraries, true);
        $libraryQuery = [];
        if ($library != null) {
            $libraryQuery = DB::table('libraries_models')->select('name')->whereIn('id', $library)->get();
        }
        $warranty = json_decode($user->warranty);

        $role = $user->getRoleNames();
        $role = $role[ 0 ];

        $emailPreference = DB::table('email_preferences_user')->select('user_id', 'type', 'email')
                             ->where('user_id', $id)->get()->toArray();

        $shipping = DB::table('users_shipping_address')
                      ->join('countries', 'countries.id', '=', 'users_shipping_address.country')
                      ->where('user_id', $id)
            //  ->where('user_id', $id)
                      ->get();
        //Email logs
        $emailLogs = DB::table('email_logs')->select('id', 'user_id', 'type_id', 'type', 'to', 'subject', 'body',
            'created_at')
                       ->where(['user_id' => $id])->get()->toArray();

        $prospectivedealer = ProspectiveDealers::where("user_id", $user->id)->first();

        $floor_finance = $user->floor_finance;

        if ($floor_finance == "") {
            $floor_finance = 0;
        }
        $attachments = DB::table('prospective_attachments')->select('prospective_attachments.*',
            'users.name')->join('users', 'prospective_attachments.created_by', '=', 'users.id')
                         ->where('prospective_attachments.user_id', $user->id)
                         ->get()->toArray();

        $employer_row = json_decode(@$prospectivedealer->employer_row);
        $position_row = json_decode(@$prospectivedealer->position_row);
        $period_row = json_decode(@$prospectivedealer->period_row);
        $city_row = json_decode(@$prospectivedealer->city_row);
        $reason_row = json_decode(@$prospectivedealer->reason_row);

        $previousbusiness = array();

        $employer_row = isset($employer_row) ? $employer_row : array();
        for ($i = 0; $i < count($employer_row); $i++) {

            $alldata = array();

            $alldata[ 'employer_row' ] = $employer_row[ $i ];
            $alldata[ 'position_row' ] = $position_row[ $i ];
            $alldata[ 'period_row' ] = $period_row[ $i ];
            $alldata[ 'city_row' ] = $city_row[ $i ];
            $alldata[ 'reason_row' ] = $reason_row[ $i ];


            $previousbusiness[] = $alldata;

        }


        $year_row = json_decode(@$prospectivedealer->year_row);
        $franchise_row = json_decode(@$prospectivedealer->franchise_row);
        $new_row = json_decode(@$prospectivedealer->new_row);
        $market_row = json_decode(@$prospectivedealer->market_row);
        $used_row = json_decode(@$prospectivedealer->used_row);
        $parts_row = json_decode(@$prospectivedealer->parts_row);
        $service_row = json_decode(@$prospectivedealer->service_row);
        $pf_row = json_decode(@$prospectivedealer->pf_row);

        $year_row = isset($year_row) ? $year_row : array();
        $businesshistory = array();


        for ($i = 0; $i < count($year_row); $i++) {

            $alldata = array();

            $alldata[ 'year_row' ] = $year_row[ $i ];
            $alldata[ 'franchise_row' ] = $franchise_row[ $i ];
            $alldata[ 'new_row' ] = $new_row[ $i ];
            $alldata[ 'market_row' ] = $market_row[ $i ];
            $alldata[ 'used_row' ] = $used_row[ $i ];
            $alldata[ 'parts_row' ] = $parts_row[ $i ];
            $alldata[ 'service_row' ] = $service_row[ $i ];
            $alldata[ 'pf_row' ] = $pf_row[ $i ];


            $businesshistory[] = $alldata;

        }
        $notes = DB::table('prospective_notes')->select('prospective_notes.*', 'users.name')->join('users',
            'prospective_notes.created_from', '=', 'users.id')
                   ->where('prospective_notes.prospective_id', @$prospectivedealer->id)
            //  ->whereIn('warranty_notes.created_from', $userids)
                   ->get()->toArray();

        $bailments = DB::table('prospective_bailment')->select('prospective_bailment.*')
                       ->where('prospective_bailment.prospective_id', @$prospectivedealer->id)
                       ->get()->toArray();
        $formContents = FormTextContent::all()->pluck('content', 'key');

        return view('user.show', compact('user', 'country', 'boatPartPercent',
            'partsQuery', 'newsQuery', 'libraryQuery', 'boatsQuery', 'role', 'shipping', 'emailPreference',
            'emailLogs', 'prospectivedealer', 'attachments', 'previousbusiness', 'businesshistory', 'bailments',
            'notes',
            'floor_finance', 'warranty', 'formContents'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id, BoatsNewUserInterface $boatsNewUser)
    {


        $assigned_dealers = DB::table('users_dealer_mapping')->select('*')->where('user_id', '=', Auth::id())->first();
        $dealer_list = json_decode(@$assigned_dealers->dealers);
        if ($dealer_list) {

        } else {
            $dealer_list = array();
        }

        if (Auth::user()->hasRole('SuperAdmin') || Auth::user()->hasRole('master')) {

            //DO Nothing
        } else {

            if (isset($dealer_list) && is_array($dealer_list) && in_array($id, $dealer_list)) {

            } else {
                abort(403);
            }
        }

        $roles = Role::pluck('name', 'name')->all();

        if ($_GET[ 'page' ] == 'admin') {
            if (Auth::user()->hasRole('admin') || Auth::user()->hasRole('Admin')) {
                $roles = Role::pluck('name', 'name')->all();
                unset($roles[ 'SuperAdmin' ]);
                unset($roles[ 'Customer' ]);
                unset($roles[ 'Dealer' ]);
                unset($roles[ 'Prospective Dealer' ]);
            } else {
                //$roles = Role::pluck('name', 'name')->all();
                unset($roles[ 'Customer' ]);
                unset($roles[ 'Dealer' ]);
                unset($roles[ 'Prospective Dealer' ]);
            }
        } elseif ($_GET[ 'page' ] == 'dealer') {
            unset($roles[ 'Admin' ]);
            unset($roles[ 'SuperAdmin' ]);
        }

        $user = User::find($id);
        $parentusercheck = User::find($id);

        if ($parentusercheck->parent_company == 0) {

            $parentid = $id;
        } else {

            $parentid = $parentusercheck->parent_company;
        }


        $userids = DB::table('users')
                     ->where('parent_company', $parentid)->pluck('id')->toArray();

        array_push($userids, $parentid);

        /* $defaultshipping = (object)array();
         $defaultshipping->id = 0;
         $defaultshipping->shipping_name = 'Profile Address';
         $defaultshipping->address = $user->address;
         $defaultshipping->city = $user->city;
         $defaultshipping->state = $user->state;
         $defaultshipping->country = $user->country;
         $defaultshipping->zip = $user->zip;
         $defaultshipping->phone = $user->phone;
         $defaultshipping->method = 1;
         $defaultshipping->comment = 'Default Profile Address';*/

        $role = $user->getRoleNames();
        $role = $role[ 0 ];

        if (Auth::user()->hasRole('SuperAdmin') && $role == "master") {
            abort(403);
        }
        $user_type = Role::where('name', $role)->get()->first()->user_type;
        $countries = Country::get(["name", "id"]);

        $userRole = $user->roles->pluck('name', 'name')->all();
        $dbname = \Illuminate\Support\Facades\Session::get('database_name');

        if ($dbname != "") {


            $shipping = DB::table('users_shipping_address')
                          ->whereIn('user_id', $userids)
                //  ->where('user_id', $id)
                          ->get();


            if (count($shipping) == 0) {
                // $defaultshipping->default = 0;
                // $shipping_address[] = $defaultshipping;
                $shipping_address = array();

            } else {
                // $defaultshipping->default = 0;
                //  $shipping_address[] = $defaultshipping;
                foreach ($shipping as $ship) {

                    $shipping_address[] = $ship;
                }
            }
            //dd($user);

            //$roles = Role::pluck('name', 'name')->all();

            $states = State::get(["name", "id"]);
            $city = City::get(["name", "id"]);

            $boats = $this->boatsNewUser->viewAllBoats();
            //dd($boats);

            $libraries = LibrariesModel::orderBy('name', 'asc')->get(["name", "id"]);
            $userlibraries = json_decode($user[ 'libraries' ]);


            $parts = $this->manufacturerInterface->all();

            $userparts = json_decode($user[ 'parts' ]);


            $userboats = json_decode($user[ 'boats' ]);

            $userwarranty = json_decode($user[ 'warranty' ]);

            $ship = DB::table('shipping_method')->select('id', 'carrier')->get();

            $news = DB::table('news_categories')->select('id', 'name', 'parent_category')
                      ->where('parent_category', '!=', 0)->orderBy('name', 'asc')->get();
            $userNews = json_decode($user[ 'news' ]);
            $parentusers = DB::table('users')->select('id', 'name')->where('parent_company', '=',
                0)->get();

            $emailPreferencesBoats = DB::table('email_preferences_user')->select('id', 'user_id', 'type', 'email')
                                       ->where(['user_id' => $id, 'type' => 'boat'])->get()->toArray();
            $emailPreferencesParts = DB::table('email_preferences_user')->select('id', 'user_id', 'type', 'email')
                                       ->where(['user_id' => $id, 'type' => 'part'])->get()->toArray();
            $emailPreferencesWarranty = DB::table('email_preferences_user')->select('id', 'user_id', 'type', 'email')
                                          ->where(['user_id' => $id, 'type' => 'warranty'])->get()->toArray();
            $emailPreferencesMarketplace = DB::table('email_preferences_user')->select('id', 'user_id', 'type', 'email')
                                             ->where(['user_id' => $id, 'type' => 'marketplace'])->get()->toArray();

            $permission = Auth::user()->roles->pluck('name')[ 0 ] ?? '';
            $checkRole = $user->toArray();
            $checkRole = $checkRole[ 'roles' ][ 0 ];
            if (($permission == 'admin' or $permission == 'Admin') && ($checkRole[ 'name' ] == 'SuperAdmin' || $checkRole[ 'name' ] == 'master')) {
                abort(401, 'User does not have the right permissions.');
            }

//        if (Auth::user()->hasRole('admin') || Auth::user()->hasRole('Admin')) {
//            $roles = Role::pluck('name', 'name')->all();
//            unset($roles[ 'SuperAdmin' ]);
//        } else {
//            $roles = Role::pluck('name', 'name')->all();
//        }


            $usernew = DB::table('users')->select('id', 'boats')->where('id', $id)->first();
            $boat = json_decode($usernew->boats, true);

            if (is_array($boat)) {
                $userboatsnew = DB::table('boat_modules')->select('id', 'name')->whereIn('id', $boat)->get();
            } else {
                $userboatsnew = array();
            }

            $credits = DB::table('users_credit')->select('users_credit.*')
                         ->whereIn('users_credit.user_id', $userids)
                         ->get()->toArray();

            $total_usdcredit = 0;
            $total_audcredit = 0;
            $removed_usdcredit = 0;
            $removed_audcredit = 0;
            foreach ($credits as $credit) {

                if ($credit->type == "remove") {
                    if ($credit->currency == "usd") {
                        $removed_usdcredit = $removed_usdcredit + $credit->amount;
                    }
                    if ($credit->currency == "aud") {
                        $removed_audcredit = $removed_audcredit + $credit->amount;
                    }

                } else {

                    if ($credit->currency == "usd") {
                        $total_usdcredit = $total_usdcredit + $credit->amount;
                    }
                    if ($credit->currency == "aud") {
                        $total_audcredit = $total_audcredit + $credit->amount;
                    }

                }

            }

            $total_usdcredit = $total_usdcredit - $removed_usdcredit;
            $total_audcredit = $total_audcredit - $removed_audcredit;


            $transactions = DB::table('part_transactions')
                              ->where('part_transactions.payment_method', 'add')
                              ->whereIn('part_transactions.user_id', $userids)
                              ->orderBy('date_added', 'DESC')
                              ->get()->toArray();

            $refundtransactions = DB::table('part_refund_transactions')
                                    ->where('part_refund_transactions.refund_type', 'remove')
                                    ->whereIn('part_refund_transactions.user_id', $userids)
                                    ->orderBy('created_at', 'DESC')
                                    ->get()->toArray();

            $userboatsname = array();

            foreach ($userboatsnew as $userboatone) {

                $userboatsname[] = $userboatone->name;
            }

            if (is_array($userparts)) {
                $userpartsnew = DB::table('part_manufacturer')->select('id', 'name')->whereIn('id', $userparts)->get();
            } else {
                $userpartsnew = array();
            }
            $userpartsname = array();
            foreach ($userpartsnew as $userpartone) {

                $userpartsname[] = $userpartone->name;
            }
            if ($dbname == "") {
                $extend = 'layoutmaster.app';
                $showcontent = 'contentmaster';
            } else {
                $extend = 'layouts.app';
                $showcontent = 'content';

                $assigned_dealers = DB::table('users_dealer_mapping')->select('*')->where('user_id', '=', $id)->first();
                $dealer_list = json_decode(@$assigned_dealers->dealers);

                if ($dealer_list == "") {

                    $dealer_list = array();
                }

// Get distinct financial years (based on created_at)
                $years = DB::table('boat_order')
                           ->whereNotNull('created_at')
                           ->whereRaw("YEAR(created_at) > 2000")
                           ->selectRaw("DISTINCT YEAR(created_at) as financial_year")
                           ->orderByDesc('financial_year')
                           ->pluck('financial_year');


                //Email logs
                $emailLogs = DB::table('email_logs')->select('id', 'user_id', 'type_id', 'type', 'to', 'subject',
                    'body',
                    'created_at')
                               ->where(['user_id' => $id])->get()->toArray();



                $prospectivedealer = ProspectiveDealers::where("user_id", $user->id)->first();

                $floor_finance = $user->floor_finance;

                if ($floor_finance == "") {
                    $floor_finance = 0;
                }
                $attachments = DB::table('prospective_attachments')->select('prospective_attachments.*',
                    'users.name')->join('users', 'prospective_attachments.created_by', '=', 'users.id')
                                 ->where('prospective_attachments.user_id', $user->id)
                                 ->get()->toArray();

                $employer_row = json_decode(@$prospectivedealer->employer_row);
                $position_row = json_decode(@$prospectivedealer->position_row);
                $period_row = json_decode(@$prospectivedealer->period_row);
                $city_row = json_decode(@$prospectivedealer->city_row);
                $reason_row = json_decode(@$prospectivedealer->reason_row);

                $previousbusiness = array();

                $employer_row = isset($employer_row) ? $employer_row : array();
                for ($i = 0; $i < count($employer_row); $i++) {

                    $alldata = array();

                    $alldata[ 'employer_row' ] = @$employer_row[ $i ];
                    $alldata[ 'position_row' ] = @$position_row[ $i ];
                    $alldata[ 'period_row' ] = @$period_row[ $i ];
                    $alldata[ 'city_row' ] = @$city_row[ $i ];
                    $alldata[ 'reason_row' ] = @$reason_row[ $i ];


                    $previousbusiness[] = $alldata;

                }


                $year_row = json_decode(@$prospectivedealer->year_row);
                $franchise_row = json_decode(@$prospectivedealer->franchise_row);
                $new_row = json_decode(@$prospectivedealer->new_row);
                $market_row = json_decode(@$prospectivedealer->market_row);
                $used_row = json_decode(@$prospectivedealer->used_row);
                $parts_row = json_decode(@$prospectivedealer->parts_row);
                $service_row = json_decode(@$prospectivedealer->service_row);
                $pf_row = json_decode(@$prospectivedealer->pf_row);

                $year_row = isset($year_row) ? $year_row : array();
                $businesshistory = array();


                for ($i = 0; $i < count($year_row); $i++) {

                    $alldata = array();

                    $alldata[ 'year_row' ] = @$year_row[ $i ];
                    $alldata[ 'franchise_row' ] = @$franchise_row[ $i ];
                    $alldata[ 'new_row' ] = @$new_row[ $i ];
                    $alldata[ 'market_row' ] = @$market_row[ $i ];
                    $alldata[ 'used_row' ] = @$used_row[ $i ];
                    $alldata[ 'parts_row' ] = @$parts_row[ $i ];
                    $alldata[ 'service_row' ] = @$service_row[ $i ];
                    $alldata[ 'pf_row' ] = @$pf_row[ $i ];


                    $businesshistory[] = $alldata;

                }
                $notes = DB::table('prospective_notes')->select('prospective_notes.*', 'users.name')->join('users',
                    'prospective_notes.created_from', '=', 'users.id')
                           ->where('prospective_notes.prospective_id', @$prospectivedealer->id)
                    //  ->whereIn('warranty_notes.created_from', $userids)
                           ->get()->toArray();

                $bailments = DB::table('prospective_bailment')->select('prospective_bailment.*')
                               ->where('prospective_bailment.prospective_id', @$prospectivedealer->id)
                               ->get()->toArray();

                $product_name = $this->getproductname();
                $formContents = FormTextContent::where('form_name', @$prospectivedealer->form_name)
                                               ->pluck('content', 'key')
                                               ->toArray();

                $formNames = FormTextContent::select('form_name')
                                            ->distinct()
                                            ->orderBy('form_name')
                                            ->pluck('form_name');


                $assignments = DB::table('boat_order_agreement as boa')
                                 ->join('agreement_forms as af', 'boa.agreement_form_id', '=', 'af.id')
                                 ->leftJoin('boat_order as bo', 'boa.order_id', '=', 'bo.order_id')
                                 ->leftJoin('brandings as b', 'boa.branding_id', '=', 'b.id')
                                 ->leftJoin('users as dealer', function ($join) {
                                     $join->on('boa.user_id', '=', 'dealer.id')
                                          ->where('boa.user_type', '=', 'dealer');
                                 })
                                 ->leftJoin('customers as customer', function ($join) {
                                     $join->on('boa.user_id', '=', 'customer.id')
                                          ->where('boa.user_type', '=', 'customer');
                                 })
                                 ->leftJoin('users as ab', 'boa.assigned_by', '=', 'ab.id')
                                 ->select(
                                     'boa.*',
                                     'af.title as agreement_title',
                                     'b.name as branding_name',
                                     DB::raw("CASE WHEN boa.user_type = 'dealer' THEN dealer.name ELSE CONCAT(customer.firstname, ' ', customer.lastname) END as user_name"),
                                     'ab.name as assigned_by_name',
                                     'bo.hull_id'
                                 )
                                 ->where('boa.user_type', 'dealer')
                                 ->where('boa.user_id', $id)
                                 ->get();

                $dealershipforms = ProspectiveDealers::where("user_id", $user->id)->get();


                return view('user.edit',
                    compact('user', 'roles', 'userRole', 'countries', 'states', 'city', 'boats', 'userboats',
                        'libraries',
                        'userlibraries', 'parts', 'userparts', 'shipping_address', 'ship', 'news', 'userNews',
                        'parentusers',
                        'role',
                        'emailPreferencesBoats', 'emailPreferencesParts', 'emailPreferencesWarranty',
                        'emailPreferencesMarketplace', 'userboatsnew', 'credits', 'total_usdcredit',
                        'removed_usdcredit',
                        'transactions', 'refundtransactions', 'userwarranty', 'userboatsname', 'userpartsname',
                        'removed_audcredit', 'total_audcredit', 'extend', 'showcontent', 'dealer_list', 'user_type',
                        'years', 'formContents', 'emailLogs', 'prospectivedealer', 'attachments', 'previousbusiness',
                        'businesshistory', 'bailments',
                        'notes', 'floor_finance', 'product_name', 'formNames', 'assignments','dealershipforms'));
            }
        } else {
            $userboatsname = '';
            $userpartsname = '';
            $userwarranty = '';
            $boats = array();
            $libraries = array();
            $parts = array();
            $news = array();
            $parentusers = array();
            $shipping_address = array();
            $emailPreferencesBoats = array();
            $emailPreferencesParts = array();
            $emailPreferencesWarranty = array();
            $emailPreferencesMarketplace = array();
            $userboatsnew = array();
            $total_usdcredit = '';
            $total_audcredit = '';
            $credits = array();
            $transactions = array();
            $refundtransactions = array();
            $ship = array();
            $product_name = "";
            $dbname = \Illuminate\Support\Facades\Session::get('database_name');
            if ($dbname == "") {
                $extend = 'layoutmaster.app';
                $showcontent = 'contentmaster';
            } else {
                $extend = 'layouts.app';
                $showcontent = 'content';
                $product_name = $this->getproductname();
            }

            // Get distinct financial years (based on created_at)
            $years = DB::table('boat_order')
                       ->whereNotNull('created_at')
                       ->selectRaw("YEAR(created_at - INTERVAL 6 MONTH) as financial_year")
                       ->distinct()
                       ->orderByDesc('financial_year')
                       ->pluck('financial_year')
                       ->filter()
                       ->unique()
                       ->values();
            $formContents = FormTextContent::all()->pluck('content', 'key');


            return view('user.edit',
                compact('user', 'roles', 'countries', 'role', 'userRole', 'userboatsname', 'userpartsname',
                    'userwarranty', 'boats', 'libraries', 'parts', 'news', 'parentusers', 'shipping_address',
                    'emailPreferencesBoats', 'emailPreferencesParts', 'emailPreferencesWarranty',
                    'emailPreferencesMarketplace', 'userboatsnew', 'total_usdcredit', 'total_audcredit', 'credits',
                    'transactions', 'refundtransactions', 'ship', 'extend', 'showcontent', 'product_name', 'years',
                    'formContents'));
        }


    }


    public function editcompanyuser($id, BoatsNewUserInterface $boatsNewUser)
    {

        $user = User::find($id);
//        $parentCompany = DB::table('users')->select('id', 'parent_company')
//                           ->where('id', $user->parent_company)
//                           ->first();
        if ($user->parent_company != Auth::id()) {
            abort(403);
        }

        $shipping = DB::table('users_shipping_address')
                      ->where('user_id', $id)
                      ->get();

        $userrole = Auth::User()->roles()->first();
        $permission = Permission::get();
        $permission = json_decode(json_encode($permission), true);

        $userPermissions = DB::table('permissions_by_user')
                             ->where('user_id', $id)
                             ->pluck('permissions')
                             ->all();
        $userPermission = json_decode(@$userPermissions[ 0 ]);


        $rolePermissions = DB::table('role_has_permissions')
                             ->where('role_has_permissions.role_id', $userrole->id)
                             ->pluck('role_has_permissions.permission_id', 'role_has_permissions.permission_id')
                             ->all();


        $rolePermissionss = [];
        foreach ($permission as $perm) {

            if (in_array($perm[ 'id' ], $rolePermissions)) {
                $rolePermissionss[] = $perm;
            }
        }


        $permission = Permission::get();
        $permission = json_decode(json_encode($permission), true);

        $getPermission = [];

        foreach ($permission as $value) {

            if (in_array($value[ 'id' ], $rolePermissions)) {
                $replace = strstr($value[ 'name' ], '-', true);

                if ($replace == 'retail' or $replace == 'dealer') {
                    $getPermission[ 'price' ][] = $value;
                } elseif ($replace == 'part') {
                    $getPermission[ 'part' ][] = $value;
                } else {
                    $getPermission[ $replace ][] = $value;
                }
            }
        }

        if ($userPermission) {

            $rolePermissions = $userPermission;

        }


        return view('user.editcompanyuser',
            compact('user', 'rolePermissions', 'getPermission', 'userPermission'));
    }


    public function EditProfile($id)
    {
        $loggedIn = \auth()->user()->toArray();
        if ($loggedIn[ 'id' ] != $id) {
            abort(403, 'User does not have the right permissions.');
        }
        $user = User::find($id);
        //  dd($user);
        $countries = Country::get(["name", "id"]);
        //$states = State::get(["name", "id"]);
        //$city = City::get(["name", "id"]);
        $defaultshipping = (object)array();
        $defaultshipping->id = 0;
        $defaultshipping->shipping_name = 'Profile Address';
        $defaultshipping->address = $user->address;
        $defaultshipping->city = $user->city;
        $defaultshipping->state = $user->state;
        $defaultshipping->country = $user->country;
        $defaultshipping->zip = $user->zip;
        $defaultshipping->phone = $user->phone;
        $defaultshipping->method = 1;
        $defaultshipping->comment = 'Default Profile Address';


        if ($user->parent_company == 0) {

            $parentid = $id;
        } else {

            $parentid = $user->parent_company;
        }

        $userids = DB::table('users')
                     ->where('parent_company', $parentid)->pluck('id')->toArray();

        array_push($userids, $parentid);

        $dbname = \Illuminate\Support\Facades\Session::get('database_name');
        $roles = $user->getRoleNames();
        $roles = $roles[ 0 ];
        if ($dbname != "") {
            $shipping = DB::table('users_shipping_address')
                // ->where('user_id', $id)
                          ->whereIn('user_id', $userids)
                          ->get();

            $shipping_address = array();
            if (count($shipping) == 0) {
                //  $defaultshipping->default = 0;
                //  $shipping_address[] = $defaultshipping;
                $shipping_address = array();
            } else {
                // $defaultshipping->default = 0;
                //  $shipping_address[] = $defaultshipping;
                foreach ($shipping as $ship) {

                    $shipping_address[] = $ship;
                }
            }
            $emailPreferencesBoats = DB::table('email_preferences_user')->select('id', 'user_id', 'type', 'email')
                                       ->where(['user_id' => Auth::id(), 'type' => 'boat'])->get()->toArray();
            $emailPreferencesParts = DB::table('email_preferences_user')->select('id', 'user_id', 'type', 'email')
                                       ->where(['user_id' => Auth::id(), 'type' => 'part'])->get()->toArray();
            $emailPreferencesWarranty = DB::table('email_preferences_user')->select('id', 'user_id', 'type', 'email')
                                          ->where(['user_id' => Auth::id(), 'type' => 'warranty'])->get()->toArray();

            $emailPreferencesMarketplace = DB::table('email_preferences_user')->select('id', 'user_id', 'type', 'email')
                                             ->where(['user_id' => $id, 'type' => 'marketplace'])->get()->toArray();

            $ship = DB::table('shipping_method')->select('id', 'carrier')->get();


            $usernew = DB::table('users')->select('id', 'boats')->where('id', Auth::id())->first();
            $boat = json_decode($usernew->boats, true);

            if (is_array($boat)) {
                $userboats = DB::table('boat_modules')->select('id', 'name')->whereIn('id', $boat)->get();
            } else {
                $userboats = array();
            }

            $credits = DB::table('users_credit')->select('users_credit.*')
                         ->whereIn('users_credit.user_id', $userids)
                         ->get()->toArray();

            $transactions = DB::table('part_transactions')
                              ->where('part_transactions.payment_method', 'add')
                              ->whereIn('part_transactions.user_id', $userids)
                              ->orderBy('date_added', 'DESC')
                              ->get()->toArray();

            $refundtransactions = DB::table('part_refund_transactions')
                                    ->where('part_refund_transactions.refund_type', 'remove')
                                    ->whereIn('part_refund_transactions.user_id', $userids)
                                    ->orderBy('created_at', 'DESC')
                                    ->get()->toArray();
        } else {

            $shipping_address = array();
            $ship = array();
            $emailPreferencesBoats = array();
            $emailPreferencesParts = array();
            $emailPreferencesWarranty = array();
            $emailPreferencesMarketplace = array();
            $userboats = array();
            $credits = array();
            $transactions = array();
            $refundtransactions = array();

        }

        $dbname = \Illuminate\Support\Facades\Session::get('database_name');
        if ($dbname == "") {
            $extend = 'layoutmaster.app';
            $showcontent = 'contentmaster';
        } else {
            $extend = 'layouts.app';
            $showcontent = 'content';

        }
        $years = DB::table('boat_order')
                   ->whereNotNull('created_at')
                   ->whereRaw("YEAR(created_at) > 2000")
                   ->selectRaw("DISTINCT YEAR(created_at) as financial_year")
                   ->orderByDesc('financial_year')
                   ->pluck('financial_year');


        $dealershipforms = ProspectiveDealers::where("user_id", $user->id)->get();




        $product_name = $this->getproductname();
        /*$formContents = FormTextContent::where('form_name', $user[ 'form_name' ])
                                       ->pluck('content', 'key')
                                       ->toArray();*/



        //$userboats = json_decode($user->boats);


        // Get distinct financial years (based on created_at)
        $years = DB::table('boat_order')
                   ->whereNotNull('created_at')
                   ->whereRaw("YEAR(created_at) > 2000")
                   ->selectRaw("DISTINCT YEAR(created_at) as financial_year")
                   ->orderByDesc('financial_year')
                   ->pluck('financial_year');

        $year_id = @$years[ 0 ];

        return view('user.editprofile',
            compact('user', 'countries', 'shipping_address', 'ship', 'roles', 'emailPreferencesBoats',
                'emailPreferencesParts', 'emailPreferencesWarranty', 'emailPreferencesMarketplace', 'userboats',
                'credits', 'transactions', 'refundtransactions', 'dbname', 'extend', 'showcontent', 'years',
                'dealershipforms', 'product_name','year_id'));
    }

   public function parseJsonField($value)
    {
        if (is_array($value)) {
            return $value;
        }

        return json_decode($value, true) ?? [];
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param int                      $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $input = $request->all();


        $parent_user = $input[ 'pc' ];

        if ($parent_user == 0) {
            $this->validate($request, [
                'first_name' => 'required',
                'last_name'  => 'required',
                'email'      => 'required',
                // 'role'   => 'required',
                'state'      => 'required',
                //'country'               => 'required',
                'phone'      => 'required',
                //   'tige_percentage'         => 'required',
                //   'supra_percentage'        => 'required',
                //   'moomba_percentage'       => 'required',
                //   'tigeboat_percentage'     => 'required',
                //   'supraboat_percentage'    => 'required',
                //   'moombaboat_percentage'   => 'required',
                //   'atxboat_percentage'      => 'required',
                //  'barlettaboat_percentage' => 'required',
            ]);

        } else {
            $this->validate($request, [
                'first_name' => 'required',
                'last_name'  => 'required',
                'email'      => 'required',
                // 'role'   => 'required',
                'state'      => 'required',
                //'country'               => 'required',
                'phone'      => 'required',
            ]);

        }

        if ($input[ 'roles' ][ 0 ] == "Dealer") {
            $tier_id = \Illuminate\Support\Facades\Session::get('tier_id');
            $tiers = DB::connection('master')->table('tiers')->where('id', $tier_id)->get()->first();
            $max_dealers = $tiers->max_dealers;
            $organizationkey = \Illuminate\Support\Facades\Session::get('organization_key');
            $dealer_count = User::whereHas("roles", function ($q) {
                $q->where("name", "Dealer");
                $q->where("parent_company", 0);
                $q->where("delete_status", 0);
            })->get()->count();
            if ($dealer_count >= $max_dealers && $max_dealers > 0) {
                // return redirect('/users/dealers')->with('error', 'Max Dealer Count Exceeded.');
            }
        }

        if ( !empty($input[ 'password' ])) {
            $this->validate($request, [
                'password' => [
                    'regex:/^\S*$/u',
                    \Illuminate\Validation\Rules\Password::min(8)->letters()->mixedCase()->numbers()->symbols(),
                ],
            ]);
            $input[ 'password' ] = Hash::make($input[ 'password' ]);
        } else {
            $input = Arr::except($input, array('password'));
        }
        $user = User::find($id);
        $countryFrom = DB::table('countries')->select('name')->where(['id' => $user->country])->first();
        $countryTo = DB::table('countries')->select('name')->where(['id' => $input[ 'country' ]])->first();

        $rolename = $user->getRoleNames();
        //print_r($rolename); die;
        $editname = @$input[ 'name' ] == $user[ 'name' ] ? "" : " <br />Changed Name From " . $user[ 'name' ] . " To " . @$input[ 'name' ];
        $editpass = !empty($input[ 'password' ]) ? " <br />Changed Password " : "";

        //$editpercent = $input[ 'percentage' ] == $user[ 'percentage' ] ? "" : " <br />Changed Percentage From " . $user[ 'percentage' ] . " To " . $input[ 'percentage' ];
        $dbname = \Illuminate\Support\Facades\Session::get('database_name');

        if ($parent_user == 0 && $dbname != "") {
            $editaddr = @$input[ 'address' ] == $user[ 'address' ] ? "" : " <br />Changed Address From " . $user[ 'address' ] . " To " . @$input[ 'address' ];
            $editcountry = @$countryFrom->name == $countryTo->name ? "" : "<br /> Changed Country From " . @$countryFrom->name . ' To ' . @$countryTo->name;
            $editstate = @$input[ 'state' ] == $user[ 'state' ] ? "" : " <br />Changed State From " . $user[ 'state' ] . ' To ' . @$input[ 'state' ];
            $editcity = @$input[ 'city' ] == $user[ 'city' ] ? "" : " <br />Changed City From " . $user[ 'city' ] . ' To ' . @$input[ 'city' ];
            $editzip = @$input[ 'zip' ] == $user[ 'zip' ] ? "" : " <br />Changed Zip From " . $user[ 'zip' ] . " To " . @$input[ 'zip' ];
            $editphone = $input[ 'phone' ] == $user[ 'phone' ] ? "" : " <br />Changed Phone From " . $user[ 'phone' ] . " To " . $input[ 'phone' ];
            $edittigeboatpercent = @$input[ 'tigeboat_percentage' ] == $user[ 'tigeboat_percentage' ] ? "" : " <br />Changed Tige Boat Percentage From " . $user[ 'tigeboat_percentage' ] . " To " . @$input[ 'tigeboat_percentage' ];
            $editsupraboatpercent = @$input[ 'supraboat_percentage' ] == $user[ 'supraboat_percentage' ] ? "" : " <br />Changed Supra Boat Percentage From " . $user[ 'supraboat_percentage' ] . " To " . @$input[ 'supraboat_percentage' ];
            $editmoombaboatpercent = @$input[ 'moombaboat_percentage' ] == $user[ 'moombaboat_percentage' ] ? "" : " <br />Changed Moomba Boat Percentage From " . $user[ 'moombaboat_percentage' ] . " To " . @$input[ 'moombaboat_percentage' ];
            $editatxboatpercent = @$input[ 'atxboat_percentage' ] == $user[ 'atxboat_percentage' ] ? "" : " <br />Changed Atx Boat Percentage From " . $user[ 'atxboat_percentage' ] . " To " . @$input[ 'atxboat_percentage' ];
            $editbarlettaboatpercent = @$input[ 'barlettaboat_percentage' ] == $user[ 'barlettaboat_percentage' ] ? "" : " <br />Changed Barletta Boat Percentage From " . $user[ 'barlettaboat_percentage' ] . " To " . @$input[ 'barlettaboat_percentage' ];


            $edittigereatilpercent = @$input[ 'tigeretail_percentage' ] == $user[ 'tigeretail_percentage' ] ? "" : " <br />Changed Tige Boat Retail Percentage From " . $user[ 'tigeretail_percentage' ] . " To " . @$input[ 'tigeretail_percentage' ];
            $editsupraretailpercent = @$input[ 'supraretail_percentage' ] == $user[ 'supraretail_percentage' ] ? "" : " <br />Changed Supra Boat Retail Percentage From " . $user[ 'supraretail_percentage' ] . " To " . @$input[ 'supraretail_percentage' ];
            $editmoombaretailpercent = @$input[ 'moombaretail_percentage' ] == $user[ 'moombaretail_percentage' ] ? "" : " <br />Changed Moomba Boat Retail Percentage From " . $user[ 'moombaretail_percentage' ] . " To " . @$input[ 'moombaretail_percentage' ];
            $editatxretailpercent = @$input[ 'atxretail_percentage' ] == $user[ 'atxretail_percentage' ] ? "" : " <br />Changed Atx Boat Retail Percentage From " . $user[ 'atxretail_percentage' ] . " To " . @$input[ 'atxretail_percentage' ];
            $editbarlettaretailpercent = @$input[ 'barlettaretail_percentage' ] == $user[ 'barlettaretail_percentage' ] ? "" : " <br />Changed Barletta Boat Retail Percentage From " . $user[ 'barlettaretail_percentage' ] . " To " . @$input[ 'barlettaretail_percentage' ];


            $edittigehourrate = @$input[ 'tige_hourrate' ] == $user[ 'tige_hourrate' ] ? "" : " <br />Changed Tige Hour Rate From " . $user[ 'tige_hourrate' ] . " To " . @$input[ 'tige_hourrate' ];
            $editsuprahourrate = @$input[ 'supra_hourrate' ] == $user[ 'supra_hourrate' ] ? "" : " <br />Changed Supra Hour Rate From " . $user[ 'supra_hourrate' ] . " To " . @$input[ 'supra_hourrate' ];
            $editmppmbahourrate = @$input[ 'moomba_hourrate' ] == $user[ 'moomba_hourrate' ] ? "" : " <br />Changed Moomba Hour Rate From " . $user[ 'moomba_hourrate' ] . " To " . @$input[ 'moomba_hourrate' ];
            $editatxhourrate = @$input[ 'atx_hourrate' ] == $user[ 'atx_hourrate' ] ? "" : " <br />Changed ATX Hour Rate From " . $user[ 'atx_hourrate' ] . " To " . @$input[ 'atx_hourrate' ];
            $editbarlettahourrate = @$input[ 'barletta_hourrate' ] == $user[ 'barletta_hourrate' ] ? "" : " <br />Changed Barletta Hour Rate From " . $user[ 'barletta_hourrate' ] . " To " . @$input[ 'barletta_hourrate' ];


            $edittige_warrantypartpercentage = @$input[ 'tige_warrantypartpercentage' ] == $user[ 'tige_warrantypartpercentage' ] ? "" : " <br />Changed Tige Warranty Part Percentage From " . $user[ 'tige_warrantypartpercentage' ] . " To " . @$input[ 'tige_warrantypartpercentage' ];
            $editsupra_warrantypartpercentage = @$input[ 'supra_warrantypartpercentage' ] == $user[ 'supra_warrantypartpercentage' ] ? "" : " <br />Changed Supra Warranty Part Percentage From " . $user[ 'supra_warrantypartpercentage' ] . " To " . @$input[ 'supra_warrantypartpercentage' ];
            $editmoomba_warrantypartpercentage = @$input[ 'moomba_warrantypartpercentage' ] == $user[ 'moomba_warrantypartpercentage' ] ? "" : " <br />Changed Moomba  Warranty Part Percentage From " . $user[ 'moomba_warrantypartpercentage' ] . " To " . @$input[ 'moomba_warrantypartpercentage' ];
            $editatx_warrantypartpercentage = @$input[ 'atx_warrantypartpercentage' ] == $user[ 'atx_warrantypartpercentage' ] ? "" : " <br />Changed ATX  Warranty Part Percentage From " . $user[ 'atx_warrantypartpercentage' ] . " To " . @$input[ 'atx_warrantypartpercentage' ];

            $editbarletta_warrantypartpercentage = @$input[ 'barletta_warrantypartpercentage' ] == $user[ 'barletta_warrantypartpercentage' ] ? "" : " <br />Changed Barletta  Warranty Part Percentage From " . $user[ 'barletta_warrantypartpercentage' ] . " To " . @$input[ 'barletta_warrantypartpercentage' ];


            $edittigeboatbase_percentage = @$input[ 'tigeboatbase_percentage' ] == $user[ 'tigeboatbase_percentage' ] ? "" : " <br />Changed Tige Boat Base Dealer Percentage From " . $user[ 'tigeboatbase_percentage' ] . " To " . @$input[ 'tigeboatbase_percentage' ];
            $edittigeretailbase_percentage = @$input[ 'tigeretailbase_percentage' ] == $user[ 'tigeretailbase_percentage' ] ? "" : " <br />Changed Tige Boat Base Retail Percentage From " . $user[ 'tigeretailbase_percentage' ] . " To " . @$input[ 'tigeretailbase_percentage' ];
            $edittigeboatengine_percentage = @$input[ 'tigeboatengine_percentage' ] == $user[ 'tigeboatengine_percentage' ] ? "" : " <br />Changed Tige Boat Engine Dealer Percentage From " . $user[ 'tigeboatengine_percentage' ] . " To " . @$input[ 'tigeboatengine_percentage' ];
            $edittigeretailengine_percentage = @$input[ 'tigeretailengine_percentage' ] == $user[ 'tigeretailengine_percentage' ] ? "" : " <br />Changed Tige Boat Retail Percentage From " . $user[ 'tigeretailengine_percentage' ] . " To " . @$input[ 'tigeretailengine_percentage' ];

            $editsupraboatbase_percentage = @$input[ 'supraboatbase_percentage' ] == $user[ 'supraboatbase_percentage' ] ? "" : " <br />Changed Tige Boat Base Dealer Percentage From " . $user[ 'supraboatbase_percentage' ] . " To " . @$input[ 'supraboatbase_percentage' ];
            $editsupraretailbase_percentage = @$input[ 'supraretailbase_percentage' ] == $user[ 'supraretailbase_percentage' ] ? "" : " <br />Changed Supra Boat Base Retail Percentage From " . $user[ 'supraretailbase_percentage' ] . " To " . @$input[ 'supraretailbase_percentage' ];
            $editsupraboatengine_percentage = @$input[ 'supraboatengine_percentage' ] == $user[ 'supraboatengine_percentage' ] ? "" : " <br />Changed Supra Boat Engine Dealer Percentage From " . $user[ 'supraboatengine_percentage' ] . " To " . @$input[ 'supraboatengine_percentage' ];
            $editsupraretailengine_percentage = @$input[ 'supraretailengine_percentage' ] == $user[ 'supraretailengine_percentage' ] ? "" : " <br />Changed Supra Boat Retail Percentage From " . $user[ 'supraretailengine_percentage' ] . " To " . @$input[ 'supraretailengine_percentage' ];

            $editmoombaboatbase_percentage = @$input[ 'moombaboatbase_percentage' ] == $user[ 'moombaboatbase_percentage' ] ? "" : " <br />Changed Moomba Boat Base Dealer Percentage From " . $user[ 'moombaboatbase_percentage' ] . " To " . @$input[ 'moombaboatbase_percentage' ];
            $editmoombaretailbase_percentage = @$input[ 'moombaretailbase_percentage' ] == $user[ 'moombaretailbase_percentage' ] ? "" : " <br />Changed Moomba Boat Base Retail Percentage From " . $user[ 'moombaretailbase_percentage' ] . " To " . @$input[ 'moombaretailbase_percentage' ];
            $editmoombaboatengine_percentage = @$input[ 'moombaboatengine_percentage' ] == $user[ 'moombaboatengine_percentage' ] ? "" : " <br />Changed Moomba Boat Engine Dealer Percentage From " . $user[ 'moombaboatengine_percentage' ] . " To " . @$input[ 'moombaboatengine_percentage' ];
            $editmoombaretailengine_percentage = @$input[ 'moombaretailengine_percentage' ] == $user[ 'moombaretailengine_percentage' ] ? "" : " <br />Changed Moomba Boat Retail Percentage From " . $user[ 'moombaretailengine_percentage' ] . " To " . @$input[ 'moombaretailengine_percentage' ];

            $editatxboatbase_percentage = @$input[ 'atxboatbase_percentage' ] == $user[ 'atxboatbase_percentage' ] ? "" : " <br />Changed ATX Boat Base Dealer Percentage From " . $user[ 'atxboatbase_percentage' ] . " To " . @$input[ 'atxboatbase_percentage' ];
            $editatxretailbase_percentage = @$input[ 'atxretailbase_percentage' ] == $user[ 'atxretailbase_percentage' ] ? "" : " <br />Changed ATX Boat Base Retail Percentage From " . $user[ 'atxretailbase_percentage' ] . " To " . @$input[ 'atxretailbase_percentage' ];
            $editatxboatengine_percentage = @$input[ 'atxboatengine_percentage' ] == $user[ 'atxboatengine_percentage' ] ? "" : " <br />Changed ATX Boat Engine Dealer Percentage From " . $user[ 'atxboatengine_percentage' ] . " To " . @$input[ 'atxboatengine_percentage' ];
            $editatxretailengine_percentage = @$input[ 'atxretailengine_percentage' ] == $user[ 'atxretailengine_percentage' ] ? "" : " <br />Changed ATX Boat Retail Percentage From " . $user[ 'atxretailengine_percentage' ] . " To " . @$input[ 'atxretailengine_percentage' ];

            $editbarlettaboatbase_percentage = @$input[ 'barlettaboatbase_percentage' ] == $user[ 'barlettaboatbase_percentage' ] ? "" : " <br />Changed Barletta Boat Base Dealer Percentage From " . $user[ 'barlettaboatbase_percentage' ] . " To " . @$input[ 'barlettaboatbase_percentage' ];
            $editbarlettaretailbase_percentage = @$input[ 'barlettaretailbase_percentage' ] == $user[ 'barlettaretailbase_percentage' ] ? "" : " <br />Changed Barletta Boat Base Retail Percentage From " . $user[ 'barlettaretailbase_percentage' ] . " To " . @$input[ 'barlettaretailbase_percentage' ];
            $editbarlettaboatengine_percentage = @$input[ 'barlettaboatengine_percentage' ] == $user[ 'barlettaboatengine_percentage' ] ? "" : " <br />Changed Barletta Boat Engine Dealer Percentage From " . $user[ 'barlettaboatengine_percentage' ] . " To " . @$input[ 'barlettaboatengine_percentage' ];
            $editbarlettaretailengine_percentage = @$input[ 'barlettaretailengine_percentage' ] == $user[ 'barlettaretailengine_percentage' ] ? "" : " <br />Changed Barletta Boat Retail Percentage From " . $user[ 'barlettaretailengine_percentage' ] . " To " . @$input[ 'barlettaretailengine_percentage' ];


            $editroles = $input[ 'roles' ][ 0 ] == @$rolename[ 0 ] ? "" : " <br />Changed Role From " . @$rolename[ 0 ] . " To " . $input[ 'roles' ][ 0 ];
            $userboats = json_decode($user[ 'boats' ]);
            $userLibraries = json_decode($user[ 'libraries' ]);
            $userParts = json_decode($user[ 'parts' ]);
            $userNews = json_decode($user[ 'news' ]);
            $userWarranty = json_decode($user[ 'warranty' ]);
            // print_r($userboats);

            if (empty($input[ 'boats' ])) {

                $input[ 'boats' ] = "null";
            }
            if (empty($input[ 'libraries' ])) {

                $input[ 'libraries' ] = null;
            } /*else {

                if ($input[ 'roles' ][ 0 ] == "Prospective Dealer") {
                    return redirect('/users/' . $user->id . '/edit?page=dealer')->with('error',
                        'Can\'t assign permission to Prospective Dealer.');
                }
            }*/
            if (empty($input[ 'parts' ])) {

                $input[ 'parts' ] = null;
            }
            if (empty($input[ 'news' ])) {

                $input[ 'news' ] = null;
            }
            if (empty($input[ 'warranty' ])) {

                $input[ 'warranty' ] = null;
            }

            $newboats = is_array(@$input[ 'boats' ]) ? @$input[ 'boats' ] : "";
            $newLibraries = is_array(@$input[ 'libraries' ]) ? @$input[ 'libraries' ] : "";;
            $newParts = is_array(@$input[ 'parts' ]) ? @$input[ 'parts' ] : "";;
            $newNews = is_array(@$input[ 'news' ]) ? @$input[ 'news' ] : "";;
            $newWarranty = is_array(@$input[ 'warranty' ]) ? @$input[ 'warranty' ] : "";
            //print_r($newboats); die;
            //Boats
            $aboats = array();
            $boatIf = [];
            if (is_array($newboats) && is_array($userboats)) {
                $aboats = array_diff($newboats, $userboats);
            }

            $removedboats = "";
            $allboatadd = DB::table('boat_modules')->get()->keyBy('id')->toArray();

            if (is_array($userboats) && is_array($newboats)) {
                foreach ($userboats as $allbot) {
                    if (in_array($allbot, $newboats)) {
                        //Do Nothing
                    } else {
                        echo $allbot . "\n";
                        $removedboats .= @$allboatadd[ $allbot ]->name . ",<br />";
                    }
                }
            }
            $addedboats = "";
            if (is_array($aboats) && !empty($aboats)) {
                foreach ($aboats as $a) {
                    $boatadd = DB::table('boat_modules')->where('id', $a)->get()->toArray();
                    $addedboats .= $boatadd[ 0 ]->name . ",<br />";
                }
            } elseif ($newboats == $userboats) { //
            } else {
                if ($newboats == '') {
                } else {
                    $boatAdd = DB::table('boat_modules')->whereIn('id', $newboats)->get()->toArray();
                    foreach ($boatAdd as $add) {
                        $boatIf[] .= $add->name;
                    }
                    $addedboats = implode(', ', $boatIf);
                    $addedboats .= '<br>';
                }
            }

            //dd();
            if ($removedboats != "") {
                $r = " Removed Boats " . $removedboats;
            } else {
                $r = "";
            }
            if ($addedboats != "") {
                $ads = " Added Boats " . $addedboats;
            } else {
                $ads = "";
            }

            //Libraries
            $aLibrary = [];
            if (is_array($newLibraries) && is_array($userLibraries)) {
                $aLibrary = array_diff($newLibraries, $userLibraries);
            }

            $removedLibrary = '';
            $allLibraryQuery = DB::table('libraries_models')->get()->keyBy('id')->toArray();
            if (is_array($userLibraries) && is_array($newLibraries)) {
                foreach ($userLibraries as $allLibrary) {
                    if (in_array($allLibrary, $newLibraries)) { //Do Nothing
                    } else {
                        echo $allLibrary . "\n";
                        $removedLibrary .= @$allLibraryQuery[ $allLibrary ]->name . ",<br />";
                    }
                }
            }
            $addedLibrary = '';
            $libraryIf = [];
            if (is_array($aLibrary) && !empty($aLibrary)) {
                foreach ($aLibrary as $a) {
                    $libraryAdd = DB::table('libraries_models')->where('id', $a)->get()->toArray();
                    $addedLibrary .= $libraryAdd[ 0 ]->name . ",<br />";
                }
            } elseif ($newLibraries == $userLibraries) { //
            } else {
                if ($newLibraries == '') {
                } else {
                    $libraryAdd = DB::table('libraries_models')->whereIn('id', $newLibraries)->get()->toArray();
                    foreach ($libraryAdd as $add) {
                        $libraryIf[] .= $add->name;
                    }
                    $addedLibrary = implode(', ', $libraryIf);
                    $addedLibrary .= '<br>';
                }
            }

            if ($removedLibrary != "") {
                $removeLibrary = " Removed Library " . $removedLibrary;
            } else {
                $removeLibrary = "";
            }
            if ($addedLibrary != "") {
                $addLibrary = " Added Library " . $addedLibrary;
            } else {
                $addLibrary = "";
            }

            //Parts
            $aParts = [];
            $partIf = [];
            if (is_array($newParts) && is_array($userParts)) {
                $aParts = array_diff($newParts, $userParts);
            }
            $removedParts = '';
            $allPartsQuery = DB::table('part_manufacturer')->get()->keyBy('id')->toArray();
            if (is_array($userParts) && is_array($newParts)) {
                foreach ($userParts as $allParts) {
                    if (in_array($allParts, $newParts)) { //Do Nothing
                    } else {
                        echo $allParts . "\n";
                        $removedParts .= @$allPartsQuery[ $allParts ]->name . ",<br />";
                    }
                }
            }
            $addedParts = '';
            if (is_array($aParts) && !empty($aParts)) {
                foreach ($aParts as $a) {
                    $partsAdd = DB::table('part_manufacturer')->where('id', $a)->get()->toArray();
                    $addedParts .= $partsAdd[ 0 ]->name . ",<br />";
                }
            } elseif ($newParts == $userParts) {
            } else {
                if ($newParts == '') {
                } else {
                    $partsAdd = DB::table('part_manufacturer')->whereIn('id', $newParts)->get()->toArray();
                    foreach ($partsAdd as $add) {
                        $partIf[] .= $add->name;
                    }
                    $addedParts = implode(', ', $partIf);
                    $addedParts .= '<br>';
                }
            }
            if ($removedParts != "") {
                $removeParts = " Removed Parts " . $removedParts;
            } else {
                $removeParts = "";
            }
            if ($addedParts != "") {
                $addParts = " Added Parts " . $addedParts;
            } else {
                $addParts = "";
            }

            //News
            $aNews = [];
            $newsIf = [];
            if (is_array($newNews) && is_array($userNews)) {
                $aNews = array_diff($newNews, $userNews);
            }
            $removedNews = '';
            $allNewsQuery = DB::table('news_categories')->where('parent_category', 1)->get()->keyBy('id')->toArray();
            //$query= array_values($allNewsQuery);
            if (is_array($userNews) && is_array($newNews)) {
                foreach ($userNews as $allNews) {
                    if (in_array($allNews, $newNews)) { //Do Nothing
                    } else {
                        echo $allNews . "\n";
                        $removedNews .= @$allNewsQuery[ $allNews ]->name . ",<br />";
                    }
                }
            }
            $addedNews = '';
            if (is_array($aNews) && !empty($aNews)) {
                foreach ($aNews as $a) {
                    $newsAdd = DB::table('news_categories')->where('parent_category', 1)->where('id',
                        $a)->get()->toArray();
                    $addedNews .= $newsAdd[ 0 ]->name . ",<br />";
                }
            } elseif ($newNews == $userNews) {
            } else {
                if ($newNews == '') {
                } else {
                    $newNewsAdd = DB::table('news_categories')->where('parent_category', 1)
                                    ->whereIn('id', $newNews)->get()->toArray();
                    foreach ($newNewsAdd as $add) {
                        $newsIf[] .= $add->name;
                    }
                    $addedNews = implode(', ', $newsIf);
                    $addedNews .= '<br>';
                }
            }
            if ($removedNews != "") {
                $removeNews = " Removed News " . $removedNews;
            } else {
                $removeNews = "";
            }
            if ($addedNews != "") {
                $addNews = " Added News " . $addedNews;
            } else {
                $addNews = "";
            }


//Warranty
            $awarranty = array();
            $warrantyIf = [];
            if (is_array($newWarranty) && is_array($userWarranty)) {
                $awarranty = array_diff($newWarranty, $userWarranty);
            }

            $removedwarranty = "";
            $allboatadd = DB::table('boat_modules')->get()->keyBy('name')->toArray();

            if (is_array($userWarranty) && is_array($newWarranty)) {
                foreach ($userWarranty as $allbot) {
                    if (in_array($allbot, $newWarranty)) {
                        //Do Nothing
                    } else {
                        echo $allbot . "\n";
                        $removedwarranty .= @$allboatadd[ $allbot ]->name . ",<br />";
                    }
                }
            }
            $addedwarranty = "";
            if (is_array($awarranty) && !empty($awarranty)) {
                foreach ($awarranty as $a) {
                    $boatadd = DB::table('boat_modules')->where('name', $a)->get()->toArray();
                    $addedwarranty .= $boatadd[ 0 ]->name . ",<br />";
                }
            } elseif ($newWarranty == $userWarranty) { //
            } else {
                if ($newWarranty == '') {
                } else {
                    $boatAdd = DB::table('boat_modules')->whereIn('name', $newWarranty)->get()->toArray();
                    foreach ($boatAdd as $add) {
                        $warrantyIf[] .= $add->name;
                    }
                    $addedwarranty = implode(', ', $warrantyIf);
                    $addedwarranty .= '<br>';
                }
            }

            //dd();
            if ($removedwarranty != "") {
                $rwarranty = " Removed Warranty " . $removedwarranty;
            } else {
                $rwarranty = "";
            }
            if ($addedwarranty != "") {
                $adswarranty = " Added Warranty " . $addedwarranty;
            } else {
                $adswarranty = "";
            }


            $boatNames = DB::table('boat_modules')->pluck('name','id')->toArray();
            $partNames = DB::table('part_manufacturer')->pluck('name','id')->toArray();

            $old = $this->parseJsonField($user['product_base_percentage'], true) ?? [];
            $new = $input['product_base_percentage'] ?? [];

            $productBaseLog = "";

            foreach($new as $boatId => $value){

                $oldVal = $old[$boatId] ?? null;

                if($oldVal != $value){

                    $boat = $boatNames[$boatId] ?? $boatId;

                    $productBaseLog .= $boat." Base % changed from ".$oldVal." → ".$value."<br>";
                }
            }

            $old = $this->parseJsonField($user['product_engine_percentage'], true) ?? [];
            $new = $input['product_engine_percentage'] ?? [];

            $productEngineLog = "";

            foreach($new as $boatId => $value){

                $oldVal = $old[$boatId] ?? null;

                if($oldVal != $value){

                    $boat = $boatNames[$boatId] ?? $boatId;

                    $productEngineLog .= $boat." Engine % changed from ".$oldVal." → ".$value."<br>";
                }
            }

            $old = $this->parseJsonField($user['product_percentage'], true) ?? [];
            $new = $input['product_percentage'] ?? [];

            $productLog = "";

            foreach($new as $boatId => $value){

                $oldVal = $old[$boatId] ?? null;

                if($oldVal != $value){

                    $boat = $boatNames[$boatId] ?? $boatId;

                    $productLog .= $boat." Product % changed from ".$oldVal." → ".$value."<br>";
                }
            }

            $old = $this->parseJsonField($user['part_dealer_percentage'], true) ?? [];
            $new = $input['part_dealer_percentage'] ?? [];

            $partDealerLog = "";

            foreach($new as $partId => $value){

                $oldVal = $old[$partId] ?? null;

                if($oldVal != $value){

                    $part = $partNames[$partId] ?? $partId;

                    $partDealerLog .= $part." Dealer % changed from ".$oldVal." → ".$value."<br>";
                }
            }

            $old = $this->parseJsonField($user['part_retail_percentage'], true) ?? [];
            $new = $input['part_retail_percentage'] ?? [];

            $partRetailLog = "";

            foreach($new as $partId => $value){

                $oldVal = $old[$partId] ?? null;

                if($oldVal != $value){

                    $part = $partNames[$partId] ?? $partId;

                    $partRetailLog .= $part." Retail % changed from ".$oldVal." → ".$value."<br>";
                }
            }

            $old = $this->parseJsonField($user['warranty_part_percentage'], true) ?? [];
            $new = $input['warranty_part_percentage'] ?? [];

            $warrantyLog = "";

            foreach($new as $boatId => $value){

                $oldVal = $old[$boatId] ?? null;

                if($oldVal != $value){

                    $boat = $boatNames[$boatId] ?? $boatId;

                    $warrantyLog .= $boat." Warranty % changed from ".$oldVal." → ".$value."<br>";
                }
            }

            $old = $this->parseJsonField($user['hourly_rate'], true) ?? [];
            $new = $input['hourly_rate'] ?? [];

            $hourRateLog = "";

            foreach($new as $boatId => $value){

                $oldVal = $old[$boatId] ?? null;

                if($oldVal != $value){

                    $boat = $boatNames[$boatId] ?? $boatId;

                    $hourRateLog .= $boat." Hourly Rate changed from ".$oldVal." → ".$value."<br>";
                }
            }

            $name = Auth::user()->name;
            $log = $name . " Updated User " . $user[ 'name' ] . "<br />" . $editname . $editaddr . $editpass . $editcountry . $editcity . $editstate . $editzip . $edittigeboatpercent .
                $editsupraboatpercent . $editmoombaboatpercent . $editatxboatpercent . $editphone .
                $r . $ads . $removeLibrary . $addLibrary . $removeParts . $addParts . $removeNews . $addNews .
                $editroles . $edittigehourrate . $editsuprahourrate . $editmppmbahourrate . $edittige_warrantypartpercentage . $editmoomba_warrantypartpercentage . $editsupra_warrantypartpercentage . $editatxhourrate . $editatx_warrantypartpercentage . $editbarlettaboatpercent . $editbarlettahourrate . $editbarletta_warrantypartpercentage . $edittigereatilpercent . $editatxretailpercent . $editbarlettaretailpercent . $editsupraretailpercent . $editmoombaretailpercent . $edittigeboatbase_percentage . $edittigeretailbase_percentage . $edittigeboatengine_percentage . $edittigeretailengine_percentage . $editsupraboatbase_percentage . $editsupraretailbase_percentage . $editsupraboatengine_percentage . $editsupraretailengine_percentage . $editmoombaboatbase_percentage . $editmoombaretailbase_percentage . $editmoombaboatengine_percentage . $editmoombaretailengine_percentage . $editatxboatbase_percentage . $editatxretailbase_percentage . $editatxboatengine_percentage . $editatxretailengine_percentage . $editbarlettaboatbase_percentage . $editbarlettaretailbase_percentage . $editbarlettaboatengine_percentage . $editbarlettaretailengine_percentage . $rwarranty . $adswarranty . $productBaseLog
                .$productEngineLog
                .$productLog
                .$partDealerLog
                .$partRetailLog
                .$warrantyLog
                .$hourRateLog;

            \LogActivity::addToLog($log, 'user');

            $user->update($input);

            DB::table('model_has_roles')
              ->where('model_id', $id)
              ->delete();

            $user->assignRole($request->input('roles'));
        } elseif ($dbname == "") {
            $user->update($input);
            DB::table('model_has_roles')
              ->where('model_id', $id)
              ->delete();

            $user->assignRole($request->input('roles'));

        } else {

            $name = Auth::user()->name;
            $log = $name . " Updated User " . $user[ 'name' ] . "<br />" . $editname . $editpass;

            \LogActivity::addToLog($log, 'user');

            $user->update($input);
        }


        if ($parent_user == 0 && $dbname != "") {
            //updating Child Users if present


            $data = [
                'address'                         => @$input[ 'address' ],
                'city'                            => @$input[ 'city' ],
                'state'                           => @$input[ 'state' ],
                'zip'                             => @$input[ 'zip' ],
                'country'                         => @$input[ 'country' ],
                'phone'                           => @$input[ 'phone' ],
                'boats'                           => json_encode(@$input[ 'boats' ]),
                'libraries'                       => json_encode(@$input[ 'libraries' ]),
                'parts'                           => json_encode(@$input[ 'parts' ]),
                'news'                            => json_encode(@$input[ 'news' ]),
                'warranty'                        => json_encode(@$input[ 'warranty' ]),
                'tigeboat_percentage'             => @$input[ 'tigeboat_percentage' ],
                'supraboat_percentage'            => @$input[ 'supraboat_percentage' ],
                'moombaboat_percentage'           => @$input[ 'moombaboat_percentage' ],
                'atxboat_percentage'              => @$input[ 'atxboat_percentage' ],
                'barlettaboat_percentage'         => @$input[ 'barlettaboat_percentage' ],
                'tigeretail_percentage'           => @$input[ 'tigeretail_percentage' ],
                'supraretail_percentage'          => @$input[ 'supraretail_percentage' ],
                'moombaretail_percentage'         => @$input[ 'moombaretail_percentage' ],
                'atxretail_percentage'            => @$input[ 'atxretail_percentage' ],
                'barlettaretail_percentage'       => @$input[ 'barlettaretail_percentage' ],
                'tige_percentage'                 => @$input[ 'tige_percentage' ],
                'supra_percentage'                => @$input[ 'supra_percentage' ],
                'moomba_percentage'               => @$input[ 'moomba_percentage' ],
                'atx_percentage'                  => @$input[ 'atx_percentage' ],
                'barletta_percentage'             => @$input[ 'barletta_percentage' ],
                'indmar_percentage'               => @$input[ 'indmar_percentage' ],
                'boatmate_percentage'             => @$input[ 'boatmate_percentage' ],
                'tige_partretailpercentage'       => @$input[ 'tige_partretailpercentage' ],
                'supra_partretailpercentage'      => @$input[ 'supra_partretailpercentage' ],
                'moomba_partretailpercentage'     => @$input[ 'moomba_partretailpercentage' ],
                'atx_partretailpercentage'        => @$input[ 'atx_partretailpercentage' ],
                'barletta_partretailpercentage'   => @$input[ 'barletta_partretailpercentage' ],
                'indmar_partretailpercentage'     => @$input[ 'indmar_partretailpercentage' ],
                'boatmate_partretailpercentage'   => @$input[ 'boatmate_partretailpercentage' ],
                'tige_hourrate'                   => @$input[ 'tige_hourrate' ],
                'supra_hourrate'                  => @$input[ 'supra_hourrate' ],
                'moomba_hourrate'                 => @$input[ 'moomba_hourrate' ],
                'atx_hourrate'                    => @$input[ 'atx_hourrate' ],
                'barletta_hourrate'               => @$input[ 'barletta_hourrate' ],
                'tige_warrantypartpercentage'     => @$input[ 'tige_warrantypartpercentage' ],
                'supra_warrantypartpercentage'    => @$input[ 'supra_warrantypartpercentage' ],
                'moomba_warrantypartpercentage'   => @$input[ 'moomba_warrantypartpercentage' ],
                'atx_warrantypartpercentage'      => @$input[ 'atx_warrantypartpercentage' ],
                'barletta_warrantypartpercentage' => @$input[ 'barletta_warrantypartpercentage' ],
                'floor_finance'                   => @$input[ 'floor_finance' ],
                'lattitude'                       => @$input[ 'lattitude' ],
                'longitude'                       => @$input[ 'longitude' ],
                'tigeboatbase_percentage'         => @$input[ 'tigeboatbase_percentage' ],
                'supraboatbase_percentage'        => @$input[ 'supraboatbase_percentage' ],
                'moombaboatbase_percentage'       => @$input[ 'moombaboatbase_percentage' ],
                'atxboatbase_percentage'          => @$input[ 'atxboatbase_percentage' ],
                'barlettaboatbase_percentage'     => @$input[ 'barlettaboatbase_percentage' ],
                'tigeretailbase_percentage'       => @$input[ 'tigeretailbase_percentage' ],
                'supraretailbase_percentage'      => @$input[ 'supraretailbase_percentage' ],
                'moombaretailbase_percentage'     => @$input[ 'moombaretailbase_percentage' ],
                'atxretailbase_percentage'        => @$input[ 'atxretailbase_percentage' ],
                'barlettaretailbase_percentage'   => @$input[ 'barlettaretailbase_percentage' ],
                'tigeboatengine_percentage'       => @$input[ 'tigeboatengine_percentage' ],
                'supraboatengine_percentage'      => @$input[ 'supraboatengine_percentage' ],
                'moombaboatengine_percentage'     => @$input[ 'moombaboatengine_percentage' ],
                'atxboatengine_percentage'        => @$input[ 'atxboatengine_percentage' ],
                'barlettaboatengine_percentage'   => @$input[ 'barlettaboatengine_percentage' ],
                'tigeretailengine_percentage'     => @$input[ 'tigeretailengine_percentage' ],
                'supraretailengine_percentage'    => @$input[ 'supraretailengine_percentage' ],
                'moombaretailengine_percentage'   => @$input[ 'moombaretailengine_percentage' ],
                'atxretailengine_percentage'      => @$input[ 'atxretailengine_percentage' ],
                'barlettaretailengine_percentage' => @$input[ 'barlettaretailengine_percentage' ],
                // 'role' => @$input['role'],

                'product_base_percentage'          => @$input[ 'product_base_percentage' ],
                'product_base_retail_percentage'   => @$input[ 'product_base_retail_percentage' ],
                'product_engine_percentage'        => @$input[ 'product_engine_percentage' ],
                'product_engine_retail_percentage' => @$input[ 'product_engine_retail_percentage' ],
                'product_percentage'               => @$input[ 'product_percentage' ],
                'product_retail_percentage'        => @$input[ 'product_retail_percentage' ],
                'part_dealer_percentage'           => @$input[ 'part_dealer_percentage' ],
                'part_retail_percentage'           => @$input[ 'part_retail_percentage' ],
                'warranty_part_percentage'         => @$input[ 'warranty_part_percentage' ],
                'hourly_rate'                      => @$input[ 'hourly_rate' ],

            ];


            $childuserids = DB::table('users')
                              ->where('parent_company', $id)->pluck('id')->toArray();


            foreach ($childuserids as $childuserid) {

                $db = DB::table('users')->where('id', $childuserid)->update($data);
            }

        }

        if ($input[ 'redirect' ] == 'on') {
            if ($input[ 'onpage' ] == "dealer") {
                return redirect()->route('users.dealers')
                                 ->with('success', 'User Updated successfully.');
            } else {


                return redirect()->route('users.index')
                                 ->with('success', 'User Updated successfully.');
            }
        } elseif ($input[ 'redirect' ] == 'off') {
            if ($input[ 'onpage' ] == "dealer") {
                return redirect('/users/' . $user->id . '/edit?page=dealer')->with('success',
                    'User Updated successfully.');
            } elseif ($input[ 'onpage' ] == 'admin') {
                return redirect('/users/' . $user->id . '/edit?page=admin')->with('success',
                    'User Updated successfully.');
            } else {

                return redirect('/users/' . $user->id . '/edit')->with('success', 'User Updated successfully.');
            }
        }

        if ($input[ 'onpage' ] == "dealer") {
            return redirect()->route('users.dealers')->with('success', 'User Updated successfully.');
        } else {


            return redirect()->route('users.index')->with('success', 'User Updated successfully.');
        }
    }


    public function updatecompanyuser(Request $request, $id)
    {
        $this->validate($request, [
            'name'     => 'required',
            'password' => [
                'required',
                'regex:/^\S*$/u',
                \Illuminate\Validation\Rules\Password::min(8)->letters()->mixedCase()->numbers()->symbols(),
            ],
        ]);

        $input = $request->all();


        if ( !empty($input[ 'password' ])) {
            $input[ 'password' ] = Hash::make($input[ 'password' ]);
        } else {
            $input = Arr::except($input, array('password'));
        }

        $user = User::find($id);

        //print_r($rolename); die;
        $editname = $input[ 'name' ] == $user[ 'name' ] ? "" : " <br />Changed Name From " . $user[ 'name' ] . " To " . $input[ 'name' ];
        $editpass = !empty($input[ 'password' ]) ? " <br />Changed Password " : "";


        $name = Auth::user()->name;


        $log = $name . " Updated User " . $user[ 'name' ] . "" . $editname . $editpass;

        \LogActivity::addToLog($log, 'user');


        $user->update($input);

        if ($input[ 'redirect' ] == 'on') {
            return redirect()->route('user.companyindex')
                             ->with('success', 'Sub Account Edited successfully.');
        } elseif ($input[ 'redirect' ] == 'off') {
            return redirect('/company/' . $user->id . '/editcompanyuser')->with('success',
                'Sub Account Edited successfully.');
        }

        return redirect()->route('user.companyindex')->with('success', 'Sub Account Edited successfully.');
    }

    public function updatexerocontact(Request $request, $id)
    {


        $input = $request->all();


        $user = User::find($id);

        $editrideaus = $input[ 'ride_australia' ] == $user[ 'ride_australia' ] ? "" : " <br />Changed Ride Australia Contact From " . $user[ 'ride_australia' ] . " To " . $input[ 'ride_australia' ];

        $editrideapac = $input[ 'ride_apac' ] == $user[ 'ride_apac' ] ? "" : " <br />Changed Ride APAC Contact From " . $user[ 'ride_apac' ] . " To " . $input[ 'ride_apac' ];

        $editwakeapac = $input[ 'wake_apac' ] == $user[ 'wake_apac' ] ? "" : " <br />Changed Ride Australia Contact From " . $user[ 'wake_apac' ] . " To " . $input[ 'wake_apac' ];


        $name = Auth::user()->name;


        $log = $name . " Updated User " . $user[ 'name' ] . "" . $editrideaus . $editrideapac . $editwakeapac;

        \LogActivity::addToLog($log, 'user');


        $user->update($input);


        return redirect('/users/' . $user->id . '/edit?page=dealer')->with('success', 'Xero contacts updated.');


        return redirect()->route('user.companyindex')->with('success', 'Sub Account Edited successfully.');
    }

    public function UpdateProfile(Request $request)
    {


        $input = $request->all();
        $user = User::find($input[ 'user_id' ]);
        $dbname = \Illuminate\Support\Facades\Session::get('database_name');
        if ($user[ 'parent_company' ] == 0 && $dbname != "") {
            $this->validate($request, [
                'first_name' => 'required',
               // 'address'    => 'required',
               // 'city'       => 'required',
               // 'state'      => 'required',
               // 'zip'        => 'required',
                //'country'  => 'required',
              //  'phone'      => 'required',
            ]);
        }


        if ( !empty($input[ 'password' ])) {
            $this->validate($request, [
                'password' => [
                    'regex:/^\S*$/u',
                    \Illuminate\Validation\Rules\Password::min(8)->letters()->mixedCase()->numbers()->symbols(),
                ],
            ]);
            $input[ 'password' ] = Hash::make($input[ 'password' ]);
        } else {
            $input = Arr::except($input, array('password'));
        }

        $user = User::find($input[ 'user_id' ]);

        //print_r($rolename); die;
        $editname = @$input[ 'first_name' ] == @$user[ 'first_name' ] ? "" : " <br />Changed Name From " . @$user[ 'first_name' ] . " To " . @$input[ 'first_name' ];
        $editpass = !empty($input[ 'password' ]) ? " <br />Changed Password " : "";
        if ($user[ 'parent_company' ] == 0 && $dbname != "") {
            $editaddr = @$input[ 'address' ] == $user[ 'address' ] ? "" : " <br />Changed Address From " . $user[ 'address' ] . " To " . @$input[ 'address' ];
            $editcountry = @$input[ 'country' ] == $user[ 'country' ] ? "" : "<br /> Changed Country " . $input[ 'country' ];
            $editstate = @[ 'state' ] == $user[ 'state' ] ? "" : " <br />Changed State " . @$input[ 'state' ];
            $editcity = @$input[ 'city' ] == $user[ 'city' ] ? "" : " <br />Changed City " . @$input[ 'city' ];
            $editzip = @$input[ 'zip' ] == $user[ 'zip' ] ? "" : " <br />Changed Zip From " . $user[ 'zip' ] . " To " . @$input[ 'zip' ];
            $editphone = @$input[ 'phone' ] == $user[ 'phone' ] ? "" : " <br />Changed Phone From " . $user[ 'phone' ] . " To " . @$input[ 'phone' ];
        }

        $name = Auth::user()->name;

        if ($user[ 'parent_company' ] == 0 && $dbname != "") {
            $log = $name . " Updated Profile <br />" . $editname . $editaddr . $editpass . $editcountry . $editcity . $editstate . $editphone;
        } else {
            $log = $name . " Updated Profile <br />" . $editname . $editpass;
        }
        \LogActivity::addToLog($log, 'user');
        $user->update($input);


        $check = \request()->session()->flash('success', 'Profile updated successfully.');

        return redirect('/users/editprofile/' . $user->id)->withInput(['tab' => 'documents-tab']);

    }


    public
    function fetchState(
        Request $request
    ) {
        $data = State::where("country_id", $request->country_id)->get(["name", "id"]);

        return response()->json($data);
    }

    public
    function fetchCity(
        Request $request
    ) {
        $data = City::where("state_id", $request->state_id)->get(["name", "id"]);

        return response()->json($data);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public
    function destroy(
        $id
    ) {

        $us = User::find($id);
        $name = Auth::user()->name;
        $log = $name . " Deleted User " . $us->name;
        \LogActivity::addToLog($log, 'user');
        //User::find($id)->delete();

        DB::update('update users set delete_status=?,updated_at=? where id = ?',
            [
                1,
                Carbon::now(),
                $id
            ]);

        return redirect()->route('users.index')
                         ->with('success', 'User deleted successfully.');
    }

    public
    function UserDelete(
        Request $request
    ) {
        if ($request->ajax()) {

            $input = $request->all();
            $id = $input[ 'id' ];
            $us = User::find($id);
            $name = Auth::user()->name;
            $log = $name . " Deleted User " . $us->name;
            \LogActivity::addToLog($log, 'user');
            //  User::find($id)->delete();

            DB::update('update users set delete_status=?,updated_at=? where id = ?',
                [
                    1,
                    Carbon::now(),
                    $id
                ]);

            return response()->json($id);
            //return redirect()->route('users.index')
            //   ->with('success', 'User deleted successfully.');

        }
    }

    public
    function UserBanned(
        Request $request
    ) {
        if ($request->ajax()) {

            $input = $request->all();
            $id = $input[ 'id' ];
            $us = User::find($id);
            $name = Auth::user()->name;
            $log = $name . " Removed Banned  User " . $us->name;
            \LogActivity::addToLog($log, 'user');
            //  User::find($id)->delete();

            DB::update('update users set check_banned=?,updated_at=? where id = ?',
                [
                    0,
                    Carbon::now(),
                    $id
                ]);

            return response()->json($id);
            //return redirect()->route('users.index')
            //   ->with('success', 'User deleted successfully.');

        }
    }

    public
    function UserEnable(
        Request $request
    ) {
        if ($request->ajax()) {


            $tier_id = \Illuminate\Support\Facades\Session::get('tier_id');
            $tiers = DB::connection('master')->table('tiers')->where('id', $tier_id)->get()->first();
            $max_dealers = $tiers->max_dealers;
            $organizationkey = \Illuminate\Support\Facades\Session::get('organization_key');
            $dealer_count = User::whereHas("roles", function ($q) {
                $q->where("name", "Dealer");
                $q->where("parent_company", 0);
                $q->where("delete_status", 0);
            })->get()->count();
            if ($dealer_count >= $max_dealers && $max_dealers > 0) {
                return response()->json(1);
            }


            $input = $request->all();
            $id = $input[ 'id' ];
            $us = User::find($id);
            $name = Auth::user()->name;
            $log = $name . " Enabled User " . $us->name;
            \LogActivity::addToLog($log, 'user');
            //  User::find($id)->delete();

            DB::update('update users set delete_status=?,updated_at=? where id = ?',
                [
                    0,
                    Carbon::now(),
                    $id
                ]);

            //return redirect()->route('users.index')
            //   ->with('success', 'User deleted successfully.');

        }
    }

    /**
     * Send Email depending on selection
     *
     * @param Request $request
     * @param         $id
     * @return string
     */
    public
    function sendEmail(
        Request $request,
        $id
    ) {
        $getInfo = DB::table('users')->select('id', 'name', 'city', 'state', 'zip', 'country', 'phone', 'email',
            'boats')->where('id', $id)->first();

        //Send email
        $data = [
            'email'    => $getInfo->email,
            'password' => '#' . $getInfo->id . '4855hP',
            'name'     => $getInfo->name,
        ];

        $email = $getInfo->email;

        try {
            Mail::send('mail.user_mail', $data, function ($message) use ($email) {
                $message->to($email, 'subject')->subject('Welcome to ' . env('APP_NAME'));
                //$message->attach(storage_path('app/public/email'));
            });
        } catch (\Exception $e) {
            abort(403, 'Please Contact System Admin');
        }

        return redirect()->route('users.index')
                         ->with('success', 'Email is sent successfully');

    }

    public
    function user_switch_start(
        $new_user
    ) {
        $new_user = User::find($new_user);
        Session::put('orig_user', Auth::id());
        Auth::login($new_user);

        return redirect('/home');
        if ($new_user->hasRole('admin') || $new_user->hasRole('Admin') || $new_user->hasRole('SuperAdmin')) {
            return redirect()->route('admindashboard');
        } elseif ($new_user->hasRole('Prospective Dealer')) {

            return redirect()->route('prospectivedealer.index');

        } else {
            return redirect()->route('boat-orders.index');
        }

        //return redirect()->route('boat-orders.index');
    }

    public
    function user_switch_stop()
    {
        $id = Session::pull('orig_user');
        $orig_user = User::find($id);
        Auth::login($orig_user);

        return redirect('/home');
        //   return redirect()->route('admindashboard');
    }

    public
    function AddNewShipping(
        Request $request
    ) {


        $counname = DB::table('countries')
                      ->where('id', $request->country)
                      ->first()
            ->name;
//        $statename = DB::table('states')
//                       ->where('id', $request->state)
//                       ->first()
//            ->name;
//        $cityname = DB::table('cities')
//                      ->where('id', $request->city)
//                      ->first()
//            ->name;


        if ($request->ajax()) {

            $data = array(
                'shipping_name' => $request->shipping_name,
                'business_name' => $request->business_name,
                'first_name'    => $request->first_name,
                'last_name'     => $request->last_name,
                'address'       => $request->address,
                'phone'         => $request->phone,
                'zip'           => $request->zip,
                'country'       => $request->country,
                'state'         => $request->state,
                'city'          => $request->city,
                'method'        => $request->req_method,
                'comment'       => $request->comments,
                'user_id'       => $request->user_id,
                'created_at'    => Carbon::now(),
                'updated_at'    => Carbon::now(),


            );

            $insertshippingadd = DB::table('users_shipping_address')->insertGetId($data);

//Add to  logs

            $name = Auth::user()->name;
            $log = $name . " Added New Shipping Address :<br />shipping name : <b>$request->shipping_name</b> <br />Address : <b>$request->address</b><br />Phone : <b>$request->phone</b><br />zip <b>" . $request->zip . "</b> country : <b>$request->country</b><br />state <b>" . $request->state . "</b><br />city <b>" . $request->city . "</b><br />method <b>" . $request->req_method . "</b><br />comments <b>" . $request->comments . "</b>";
            \LogActivity::addToLog($log, $type = 'user');


            $toappend = '<div class="column" id="ship_' . $insertshippingadd . '">
                                <div class="card">
                                    <div class="data-row" id="' . $insertshippingadd . '">
<input type="hidden" name="de" id="de" value="' . $insertshippingadd . '">
<b>Shipping Alias Name : </b><span
    id="shippingname">' . $request->shipping_name . '</span><br>
    <b>Business Name : </b><span
    id="businessname">' . $request->business_name . '</span><br>
    <b>First Name : </b><span
    id="firstname">' . $request->first_name . '</span><br>
    <b>Last Name : </b><span
    id="lastname">' . $request->last_name . '</span><br>
<b>Address : </b><span id="address">' . $request->address . '</span><br>
<b>Phone number: </b> <span id="phone">' . $request->phone . '</span><br>
<b>Zip : </b><span id="zip">' . $request->zip . '</span><br>
<b>City : </b><span id="cityn"">' . $request->city . '</b></span>
<span id="city"  style="display: none;">' . $request->city . '</span><br>
<b>State : </b><span id="staten">' . $request->state . '</span>
<span id="state"style="display: none;">' . $request->state . '</span><br>
<b>Country : </b><span id="countryn" >' . $counname . '</span>
<span id="country"  style="display: none;">' . $request->country . '</span><br>
<b>Method : </b><span id="method">' . $request->req_method . '</b></span><br>
<b>Comments : </b><span
    id="comments">' . $request->comments . '</span><br><br>
<p>
    <a href="#" id="edit-ship">Edit</a>
    <i class="fas fa-ellipsis-v"></i>
    <a href="" id="delete-item">Delete</a>
    <i class="fas fa-ellipsis-v"></i>';

            if ($request->default == '0') {
                $toappend .= ' <a href="#"  name="default" id="default">Make as default</a>';
            }

            $toappend .= '</p></div></div></div>';


            return response()->json($toappend);

        }
    }

    public
    function ShippingEdit(
        Request $request
    ) {

        if ($request->ajax()) {

            $shipid = $request->ship_id;
            if ($shipid > 0) {
                $data = array(
                    'shipping_name' => $request->shippingname,
                    'business_name' => $request->business_name,
                    'first_name'    => $request->first_name,
                    'last_name'     => $request->last_name,
                    'address'       => $request->address,
                    'phone'         => $request->phone,
                    'zip'           => $request->zip,
                    'country'       => $request->country,
                    'state'         => $request->state,
                    'city'          => $request->city,
                    'method'        => $request->model_method,
                    'comment'       => $request->modal_comments,
                    'updated_at'    => Carbon::now(),
                );

                DB::table('users_shipping_address')
                  ->where('id', $request->ship_id)
                  ->update($data);

                return response()->json($request);
            }
        }

    }

    public
    function ShippingDelete(
        Request $request
    ) {

        if ($request->ajax()) {
            $shipid = $request->ship_id;
            if ($shipid > 0) {

                DB::table('users_shipping_address')
                  ->where('id', $request->ship_id)
                  ->where('user_id', $request->user_id)
                  ->delete();


                return response()->json($request);
            }
        }
    }

    public
    function ShippingDefault(
        Request $request
    ) {

        if ($request->ajax()) {
            $shipid = $request->ship_id;
            if ($shipid > 0) {

                $updatedefault = array(
                    'default' => 0,
                );
                DB::table('users_shipping_address')
                  ->where('user_id', $request->user_id)
                  ->update($updatedefault);

                $data = array(
                    'default' => 1,
                );

                DB::table('users_shipping_address')
                  ->where('id', $request->ship_id)
                  ->update($data);

                return response()->json($request);
            }
        }
    }

    public
    function fetchParentUser(
        Request $request
    ) {
        if ($request->ajax()) {
            $user_id = $request->parent_id;

            $parent_user = User::find($user_id);

            //print_r($parent_user); die;
            $data = array();
            if ($parent_user) {
                $data = array(
                    'tigeboat_percentage'             => $parent_user->tigeboat_percentage,
                    'supraboat_percentage'            => $parent_user->supraboat_percentage,
                    'moombaboat_percentage'           => $parent_user->moombaboat_percentage,
                    'atxboat_percentage'              => $parent_user->atxboat_percentage,
                    'barlettaboat_percentage'         => $parent_user->barlettaboat_percentage,
                    'tige_percentage'                 => $parent_user->tige_percentage,
                    'supra_percentage'                => $parent_user->supra_percentage,
                    'moomba_percentage'               => $parent_user->moomba_percentage,
                    'atx_percentage'                  => $parent_user->atx_percentage,
                    'barletta_percentage'             => $parent_user->barletta_percentage,
                    'indmar_percentage'               => $parent_user->indmar_percentage,
                    'boatmate_percentage'             => $parent_user->boatmate_percentage,
                    'tige_partretailpercentage'       => $parent_user->tige_partretailpercentage,
                    'supra_partretailpercentage'      => $parent_user->supra_partretailpercentage,
                    'moomba_partretailpercentage'     => $parent_user->moomba_partretailpercentage,
                    'atx_partretailpercentage'        => $parent_user->atx_partretailpercentage,
                    'barletta_partretailpercentage'   => $parent_user->barletta_partretailpercentage,
                    'indmar_partretailpercentage'     => $parent_user->indmar_partretailpercentage,
                    'boatmate_partretailpercentage'   => $parent_user->boatmate_partretailpercentage,
                    'tige_hourrate'                   => $parent_user->tige_hourrate,
                    'supra_hourrate'                  => $parent_user->supra_hourrate,
                    'moomba_hourrate'                 => $parent_user->moomba_hourrate,
                    'atx_hourrate'                    => $parent_user->atx_hourrate,
                    'barletta_hourrate'               => $parent_user->barletta_hourrate,
                    'tige_warrantypartpercentage'     => $parent_user->tige_warrantypartpercentage,
                    'supra_warrantypartpercentage'    => $parent_user->supra_warrantypartpercentage,
                    'moomba_warrantypartpercentage'   => $parent_user->moomba_warrantypartpercentage,
                    'atx_warrantypartpercentage'      => $parent_user->atx_warrantypartpercentage,
                    'barletta_warrantypartpercentage' => $parent_user->barletta_warrantypartpercentage,
                    'boats'                           => $parent_user->boats,
                    'parts'                           => $parent_user->parts,
                    'libraries'                       => $parent_user->libraries,
                    'news'                            => $parent_user->news,
                    'warranty'                        => $parent_user->warranty,
                    'tigeretail_percentage'           => $parent_user->tigeretail_percentage,
                    'supraretail_percentage'          => $parent_user->supraretail_percentage,
                    'moombaretail_percentage'         => $parent_user->moombaretail_percentage,
                    'atxretail_percentage'            => $parent_user->atxretail_percentage,
                    'barlettaretail_percentage'       => $parent_user->barlettaretail_percentage,
                    'tigeboatbase_percentage'         => $parent_user->tigeboatbase_percentage,
                    'supraboatbase_percentage'        => $parent_user->supraboatbase_percentage,
                    'moombaboatbase_percentage'       => $parent_user->moombaboatbase_percentage,
                    'atxboatbase_percentage'          => $parent_user->atxboatbase_percentage,
                    'barlettaboatbase_percentage'     => $parent_user->barlettaboatbase_percentage,
                    'tigeretailbase_percentage'       => $parent_user->tigeretailbase_percentage,
                    'supraretailbase_percentage'      => $parent_user->supraretailbase_percentage,
                    'moombaretailbase_percentage'     => $parent_user->moombaretailbase_percentage,
                    'atxretailbase_percentage'        => $parent_user->atxretailbase_percentage,
                    'barlettaretailbase_percentage'   => $parent_user->barlettaretailbase_percentage,
                    'tigeboatengine_percentage'       => $parent_user->tigeboatengine_percentage,
                    'supraboatengine_percentage'      => $parent_user->supraboatengine_percentage,
                    'moombaboatengine_percentage'     => $parent_user->moombaboatengine_percentage,
                    'atxboatengine_percentage'        => $parent_user->atxboatengine_percentage,
                    'barlettaboatengine_percentage'   => $parent_user->barlettaboatengine_percentage,
                    'tigeretailengine_percentage'     => $parent_user->tigeretailengine_percentage,
                    'supraretailengine_percentage'    => $parent_user->supraretailengine_percentage,
                    'moombaretailengine_percentage'   => $parent_user->moombaretailengine_percentage,
                    'atxretailengine_percentage'      => $parent_user->atxretailengine_percentage,
                    'barlettaretailengine_percentage' => $parent_user->barlettaretailengine_percentage,

                    'product_base_percentage'          => @$parent_user->product_base_percentage,
                    'product_base_retail_percentage'   => @$parent_user->product_base_retail_percentage,
                    'product_engine_percentage'        => @$parent_user->product_engine_percentage,
                    'product_engine_retail_percentage' => @$parent_user->product_engine_retail_percentage,
                    'product_percentage'               => @$parent_user->product_percentage,
                    'product_retail_percentage'        => @$parent_user->product_retail_percentage,
                    'part_dealer_percentage'           => @$parent_user->part_dealer_percentage,
                    'part_retail_percentage'           => @$parent_user->part_retail_percentage,
                    'warranty_part_percentage'         => @$parent_user->warranty_part_percentage,
                    'hourly_rate'                      => @$parent_user->hourly_rate,
                );
            }

            return response()->json($data);

        }
    }

    /**
     * Receive Email Notification
     *
     * @param Request $request
     */
    public function receiveEmailNotification(Request $request)
    {
        $id = (int)$request->all()[ 'id' ];
        $user = DB::table('users')->select('id', 'receive_email_notification')
                  ->where('id', $id)->first();
        if ($user->receive_email_notification == 1) {
            $update = DB::table('users')->where('id', $id)->update(['receive_email_notification' => 0]);

            return 0;
        } else {
            $update = DB::table('users')->where('id', $id)->update(['receive_email_notification' => 1]);

            return 1;
        }
    }

    /**
     * Receive Email Notification
     *
     * @param Request $request
     */
    public function receiveOrders(Request $request)
    {

        $boat = $request->boat;
        if ($boat == null) {
            $boat = [];
        }
        if ($request->id > 0) {
            $user_id = $request->id;
        } else {
            $user_id = Auth::id();
        }
        $this->validate($request, [
            'boat.*' => 'required|regex:/^([a-zA-Z0-9_\.\-\+])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$/',
        ]);
        $checkBoat = DB::table('email_preferences_user')
                       ->select('email')
                       ->where(['type' => 'boat', 'user_id' => $user_id])
                       ->get()->toArray();
        $checkBoatNew = [];
        foreach ($checkBoat as $value) {
            $checkBoatNew[] = trim($value->email);
        }

        $boats = array_diff($boat, $checkBoatNew);
        $boatsRemove = array_diff($checkBoatNew, $boat);

        $boatValues = array_values($boats);
        $boatRemoveValues = array_values($boatsRemove);
        //Remove
        if ( !empty($boatRemoveValues)) {
            DB::table('email_preferences_user')
              ->whereIn('email', $boatRemoveValues)->where(['type' => 'boat'])->delete();
            $log = Auth::user()->name . " has deleted from Boat Email Address:<br><b>" . implode(', ',
                    $boatRemoveValues) . "</b>";
            \LogActivity::addToLog($log, $type = 'email-preferences');
        }
        //Add
        if ( !empty($boatValues)) {
            foreach ($boatValues as $value) {
                $boatView = [
                    'user_id'    => $user_id,
                    'type'       => 'boat',
                    'email'      => trim($value),
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s'),
                ];
                $boatSave = DB::table('email_preferences_user')->insertGetId($boatView);
            }
            $log = Auth::user()->name . " has Updated Boat Email Address: <br><b>" . implode(', ',
                    $boatValues) . "</b>";
            \LogActivity::addToLog($log, $type = 'email-preferences');
        }

        //Parts
        $part = $request->part;
        if ($part == null) {
            $part = [];
        }
        $this->validate($request, [
            'part.*' => 'required|regex:/^([a-zA-Z0-9_\.\-\+])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$/',
        ]);
        $checkParts = DB::table('email_preferences_user')
                        ->select('email')
                        ->where(['type' => 'part', 'user_id' => $user_id])
                        ->get()->toArray();
        $checkPartNew = [];
        foreach ($checkParts as $value) {
            $checkPartNew[] = trim($value->email);
        }

        $parts = array_diff($part, $checkPartNew);
        $partsRemove = array_diff($checkPartNew, $part);

        $partValues = array_values($parts);
        $partRemoveValues = array_values($partsRemove);
        //Remove
        if ( !empty($partRemoveValues)) {
            DB::table('email_preferences_user')
              ->whereIn('email', $partRemoveValues)->where(['type' => 'part'])->delete();
            $log = Auth::user()->name . " has deleted from Part Email Address:<br><b>" . implode(', ',
                    $partRemoveValues) . "</b>";
            \LogActivity::addToLog($log, $type = 'email-preferences');
        }
        //Add
        if ( !empty($partValues)) {
            foreach ($partValues as $value) {
                $partView = [
                    'user_id'    => $user_id,
                    'type'       => 'part',
                    'email'      => trim($value),
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s'),
                ];
                $partSave = DB::table('email_preferences_user')->insertGetId($partView);
            }
            $log = Auth::user()->name . " has Updated Part Email Address: <br><b>" . implode(', ',
                    $partValues) . "</b>";
            \LogActivity::addToLog($log, $type = 'email-preferences');
        }

        //Warranty
        $warranty = $request->warranty;
        if ($warranty == null) {
            $warranty = [];
        }
        $this->validate($request, [
            'warranty.*' => 'required|regex:/^([a-zA-Z0-9_\.\-\+])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$/',
        ]);
        $checkWarranty = DB::table('email_preferences_user')
                           ->select('email')
                           ->where(['type' => 'warranty', 'user_id' => $user_id])
                           ->get()->toArray();
        $checkWarrantyNew = [];
        foreach ($checkWarranty as $value) {
            $checkWarrantyNew[] = trim($value->email);
        }

        $warranties = (array_diff($warranty, $checkWarrantyNew));
        $warrantyRemove = (array_diff($checkWarrantyNew, $warranty));

        $warrantiesValues = array_values($warranties);
        $warrantyRemoveValues = array_values($warrantyRemove);
        //Remove
        if ( !empty($warrantyRemoveValues)) {
            DB::table('email_preferences_user')
              ->whereIn('email', $warrantyRemoveValues)->where(['type' => 'warranty'])->delete();
            $log = Auth::user()->name . " has deleted from Warranty Email Address:<br><b>" . implode(', ',
                    $warrantyRemoveValues) . "</b>";
            \LogActivity::addToLog($log, $type = 'email-preferences');
        }
        //Add
        if ( !empty($warrantiesValues)) {
            foreach ($warrantiesValues as $value) {
                $warrantyView = [
                    'user_id'    => $user_id,
                    'type'       => 'warranty',
                    'email'      => trim($value),
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s'),
                ];
                $warrantySave = DB::table('email_preferences_user')->insertGetId($warrantyView);
            }
            $log = Auth::user()->name . " has Updated Warranty Email Address: <br><b>" . implode(', ',
                    $warrantiesValues) . "</b>";
            \LogActivity::addToLog($log, $type = 'email-preferences');
        }


        $marketplace = $request->marketplace;
        if ($marketplace == null) {
            $marketplace = [];
        }
        $this->validate($request, [
            'marketplace.*' => 'required|regex:/^([a-zA-Z0-9_\.\-\+])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$/',
        ]);

        $checkMarketplace = DB::table('email_preferences_user')
                              ->select('email')
                              ->where(['type' => 'marketplace', 'user_id' => $user_id])
                              ->get()->toArray();
        $checkMarketplaceNew = [];
        foreach ($checkMarketplace as $value) {
            $checkMarketplaceNew[] = trim($value->email);
        }
        $marketplaces = array_diff($marketplace, $checkMarketplaceNew);
        $marketplacesRemove = array_diff($checkMarketplaceNew, $marketplace);

        $marketplaceValues = array_values($marketplaces);
        $marketplaceRemoveValues = array_values($marketplacesRemove);
        //Remove
        if ( !empty($marketplaceRemoveValues)) {
            DB::table('email_preferences_user')
              ->whereIn('email', $marketplaceRemoveValues)->where(['type' => 'marketplace'])->delete();
            $log = Auth::user()->name . " has deleted from marketplace Email Address:<br><b>" . implode(', ',
                    $marketplaceRemoveValues) . "</b>";
            \LogActivity::addToLog($log, $type = 'email-preferences');
        }
        //Add
        if ( !empty($marketplaceValues)) {
            foreach ($marketplaceValues as $value) {
                $marketplaceView = [
                    'user_id'    => $user_id,
                    'type'       => 'marketplace',
                    'email'      => trim($value),
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s'),
                ];
                $marketplaceSave = DB::table('email_preferences_user')->insertGetId($marketplaceView);
            }
            $log = Auth::user()->name . " has Updated marketplace Email Address: <br><b>" . implode(', ',
                    $marketplaceValues) . "</b>";
            \LogActivity::addToLog($log, $type = 'email-preferences');
        }
    }

    /**\
     * @param Request $request
     */
    public function sendEmailPreference(Request $request)
    {
        $boat = explode(',', $request->boat);
        $part = explode(',', $request->part);
        $warranty = explode(',', $request->warranty);
        $merge = array_merge($boat, $part, $warranty);
        $filter = array_filter($merge);
        //dd($filter);
        //Email
        $data = [
            'email'   => $merge,
            'name'    => 'Email',
            'subject' => env('APP_NAME') . ' Order ID: Email Status Update Notification',
            'content' => [
                'order_id' => 1,
                'status'   => 1,
            ],
        ];
    }

    /**
     * For switch account
     *
     * @param Request $request
     * @return array
     */
    public function switchAccount(Request $request)
    {
        $users = \Illuminate\Foundation\Auth\User::where(['delete_status' => 0])->get(["name", "id", "email"]);

        return $users;
    }


    public function FetchChildUsers(Request $request)
    {

        if ($request->ajax()) {

            $parent_id = $request->parent_id;

            /*$childs = DB::table('users')
                        ->where('parent_company', $parent_id)->pluck('id')->toArray();*/


            $childs = User::select([
                'id',
                'name',
                'email',
                'phone',
                'country',
                'boats',
                'libraries',
                'parts',
                'news',
                'warranty',
            ])->where('parent_company', $parent_id)->where('delete_status', 0)
                          ->with('roles')
                          ->orderBy('id', 'desc')->get()->toArray();


            if (count($childs) == 0) {

                return;
            }

            $html = '<ul class="nav nav-tabs" id="myTab" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="Child-tab" data-toggle="tab" href="#home" role="tab"
                               aria-controls="home" aria-selected="true">
                               Child Users
                            </a>
                        </li>
                                            </ul>
                    <div class="tab-content" id="myTabContent">';
            $childhtml = '<div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="Child-tab">';


            if (count($childs) > 0) {
                $childhtml .= '<table class="bordered dataTable dataTables_scrollBody" id="part_desc_child"><thead class="thead-dark"><tr>
                            <th width="1%"></th>
                            <th width="2%">Action</th>
                            <th width="2%">ID</th>
                            <th width="10%">Name</th>
                            <th width="10%">Email</th>
                            <th width="5%">Phone</th>
                            <th width="5%">Country</th>
                            <th width="5%">Boat</th>
                            <th width="5%">Libraries</th>
                            <th width="5%">Parts</th>
                            <th width="5%">News</th>
                            <th width="5%">Warranty</th>
                            <th width="2%">Roles</th>
                            </tr></thead><tbody>';
                foreach ($childs as $child) {
//dump($child);

                    $countries = DB::table('countries')
                                   ->select('id', 'name')
                                   ->where('id', $child[ 'country' ])
                                   ->first();

                    $countryname = $countries->name;

                    $showboats = '';
                    if ($child[ 'boats' ]) {
                        $jsonDecodeForBoat = json_decode($child[ 'boats' ], true);
                        if ($jsonDecodeForBoat) {
                            $boats = DB::table('boat_modules')
                                       ->select('name')
                                       ->whereIn('id', $jsonDecodeForBoat)
                                       ->get();


                            foreach ($boats as $boat) {
                                if ($boat->name != "") {
                                    $bname = substr($boat->name, 0, 1);

                                    if ($bname == 'T') {
                                        $showboats .= '<label title="Tige" class="badge badge-dark">' . $bname . '</label> ';
                                    }
                                    if ($bname == 'S') {
                                        $showboats .= '<label title="Supra" class="badge badge-dark">' . $bname . '</label> ';
                                    }
                                    if ($bname == 'M') {
                                        $showboats .= '<label title="Moomba" class="badge badge-dark">' . $bname . '</label> ';
                                    }
                                    if ($bname == 'A') {
                                        $showboats .= '<label title="ATX" class="badge badge-dark">' . $bname . '</label> ';
                                    }
                                    if ($bname == 'B') {
                                        $showboats .= '<label title="Barletta" class="badge badge-dark">' . $bname . '</label> ';
                                    }
                                }
                            }


                        }
                    }


                    $showlibraries = '';
                    if ($child[ 'libraries' ]) {
                        $jsonDecodeForBoat = json_decode($child[ 'libraries' ], true);
                        if ($jsonDecodeForBoat) {
                            $boats = DB::table('libraries_models')
                                       ->select('name')
                                       ->whereIn('id', $jsonDecodeForBoat)
                                       ->get();


                            foreach ($boats as $boat) {

                                if ($boat->name != "") {
                                    $bname = substr($boat->name, 0, 2);

                                    if ($bname == 'Ti') {
                                        $showlibraries .= '<label title="Tige" class="badge badge-dark">T</label> ';
                                    }
                                    if ($bname == 'Su') {
                                        $showlibraries .= '<label title="Supra" class="badge badge-dark">S</label> ';
                                    }
                                    if ($bname == 'Mo') {
                                        $showlibraries .= '<label title="Moomba" class="badge badge-dark">M</label> ';
                                    }
                                    if ($bname == 'AT') {
                                        $showlibraries .= '<label title="ATX" class="badge badge-dark">A</label> ';
                                    }
                                    if ($bname == 'In') {
                                        $showlibraries .= '<label title="Indmar" class="badge badge-dark">I</label> ';
                                    }
                                    if ($bname == 'Ba') {
                                        $showlibraries .= '<label title="Barletta" class="badge badge-dark">B</label> ';
                                    }
                                    if ($bname == 'Bo') {
                                        $showlibraries .= '<label title="Boatmate" class="badge badge-dark">B</label> ';
                                    }
                                    if ($bname == 'PC') {
                                        $showlibraries .= '<label title="PCM" class="badge badge-dark">P</label> ';
                                    }
                                }
                            }
                        }
                    }

                    $showparts = '';
                    if ($child[ 'parts' ]) {
                        $jsonDecodeForBoat = json_decode($child[ 'parts' ], true);
                        if ($jsonDecodeForBoat) {
                            $boats = DB::table('part_manufacturer')
                                       ->select('name')
                                       ->whereIn('id', $jsonDecodeForBoat)
                                       ->get();


                            foreach ($boats as $boat) {
                                if ($boat->name != "") {


                                    $bname = substr($boat->name, 0, 1);

                                    if ($bname == 'T') {
                                        $showparts .= '<label title="Tige" class="badge badge-dark">' . $bname . '</label> ';
                                    }
                                    if ($bname == 'S') {
                                        $showparts .= '<label title="Supra" class="badge badge-dark">' . $bname . '</label> ';
                                    }
                                    if ($bname == 'M') {
                                        $showparts .= '<label title="Moomba" class="badge badge-dark">' . $bname . '</label> ';
                                    }
                                    if ($bname == 'A') {
                                        $showparts .= '<label title="ATX" class="badge badge-dark" >' . $bname . '</label> ';
                                    }
                                    if ($bname == 'B') {
                                        $showparts .= '<label title="Barletta" class="badge badge-dark">' . $bname . '</label> ';
                                    }
                                    if ($bname == 'I') {
                                        $showparts .= '<label title="Indmar" class="badge badge-dark">' . $bname . '</label> ';
                                    }
                                }
                            }


                        }
                    }

                    $shownews = '';
                    if ($child[ 'news' ]) {
                        $jsonDecodeForBoat = json_decode($child[ 'news' ], true);
                        if ($jsonDecodeForBoat) {
                            $boats = DB::table('news_categories')
                                       ->select('name')
                                       ->whereIn('id', $jsonDecodeForBoat)
                                       ->get();

                            foreach ($boats as $boat) {
                                if ($boat->name != "") {


                                    $bname = substr($boat->name, 0, 1);

                                    if ($bname == 'T') {
                                        $shownews .= '<label title="Tige" class="badge badge-dark">' . $bname . '</label> ';
                                    }
                                    if ($bname == 'S') {
                                        $shownews .= '<label title="Supra" class="badge badge-dark">' . $bname . '</label> ';
                                    }
                                    if ($bname == 'M') {
                                        $shownews .= '<label title="Moomba" class="badge badge-dark">' . $bname . '</label> ';
                                    }
                                    if ($bname == 'A') {
                                        $shownews .= '<label title="ATX" class="badge badge-dark">' . $bname . '</label> ';
                                    }
                                    if ($bname == 'I') {
                                        $shownews .= '<label title="Indmar" class="badge badge-dark">' . $bname . '</label> ';
                                    }
                                    if ($bname == 'B') {
                                        $shownews .= '<label title="Barletta" class="badge badge-dark" >' . $bname . '</label> ';
                                    }
                                }
                            }


                        }
                    }

                    $showWarranty = '';
                    if ($child[ 'warranty' ]) {
                        $jsonDecodeForBoat = json_decode($child[ 'warranty' ], true);
                        if ($jsonDecodeForBoat) {
                            foreach ($jsonDecodeForBoat as $boat) {
                                if (isset($boat)) {
                                    $bname = substr($boat, 0, 1);

                                    if ($bname == 'T') {
                                        $showWarranty .= '<label title="Tige" class="badge badge-dark">' . $bname . '</label> ';
                                    }
                                    if ($bname == 'S') {
                                        $showWarranty .= '<label title="Supra" class="badge badge-dark">' . $bname . '</label> ';
                                    }
                                    if ($bname == 'M') {
                                        $showWarranty .= '<label title="Moomba" class="badge badge-dark">' . $bname . '</label> ';
                                    }
                                    if ($bname == 'A') {
                                        $showWarranty .= '<label title="ATX" class="badge badge-dark">' . $bname . '</label> ';
                                    }
                                    if ($bname == 'B') {
                                        $showWarranty .= '<label title="Barletta" class="badge badge-dark">' . $bname . '</label> ';
                                    }
                                }
                            }
                        }
                    }

                    $roles = @$child[ 'roles' ][ 0 ][ 'name' ];

                    $childhtml .= '<tr class="odd">
                                        <td></td>
                                        <td>
                                            <a title="Edit User Details" class="" href="/users/' . $child[ "id" ] . '?page=dealer"><i class="fas fa-eye"></i></a>
                                            <a title="Delete User" class="btn-delete" data-remote="' . $child[ "id" ] . '" ><i class="fas fa-trash"></i></a>
                                        </td>
                                        <td>
                                            <a title="View User Details" href="/users/' . $child[ "id" ] . '/edit?page=dealer">' . $child[ "id" ] . '</a>
                                        </td>
                                        <td>' . $child[ "name" ] . '</td>
                                        <td>' . $child[ "email" ] . '</td>
                                        <td>' . $child[ "phone" ] . '</td>

                                        <td>' . $countryname . '</td>
                                        <td class=" boats">' . $showboats . ' </td>
                                        <td class=" libraries">' . $showlibraries . ' </td><td class=" parts">' . $showparts . ' </td><td class=" news">' . $shownews . '</td><td>' . $showWarranty . '</td><td class=" roles"><label class="badge badge-dark">' . $roles . '</label></td></tr>';

                }
            }

            $childhtml .= "</tbody></table>";
        }
        $childhtml .= "</div>";


        $html .= $childhtml;


        return $html;
        die;


    }

    public function UpdateChildPermissions(Request $request, $userid)
    {
        /* $ar = array(1,2,3,6,5);
         $a2 = array();
         $a3  = array_diff($ar,$a2);
         print_r($a3); die;*/
        $parent_id = Auth::id();

        $input = $request->all();

        $permissions = json_encode($input[ 'permission' ]);
        //  print_r($permissions); die;

        $check = DB::table('permissions_by_user')->select('id')
                   ->where('user_id', $userid)
                   ->where('parent_id', $parent_id)
                   ->first();

        if ($check == null) {

            $data = [
                'user_id'     => $userid,
                'parent_id'   => $parent_id,
                'permissions' => $permissions,
                'created_at'  => date('Y-m-d H:i:s'),
                'updated_at'  => date('Y-m-d H:i:s'),
            ];
            $insert = DB::table('permissions_by_user')->insertGetId($data);


        } else {

            $data = [
                'user_id'     => $userid,
                'parent_id'   => $parent_id,
                'permissions' => $permissions,
                'updated_at'  => date('Y-m-d H:i:s'),
            ];

            DB::table('permissions_by_user')
              ->where('user_id', $userid)
              ->where('parent_id', $parent_id)
              ->update($data);


        }

        if ($input[ 'redirect' ] == 'on') {
            return redirect()->route('user.companyindex')
                             ->with('success', 'Sub Account Edited successfully.');
        } elseif ($input[ 'redirect' ] == 'off') {
            return redirect('/company/' . $userid . '/editcompanyuser')->with('success',
                'Permissions Edited successfully.');
        }

    }


    public function PurchasePlanForm(Request $request)
    {
        if ($request->ajax()) {

            $input = $request->all();

            $boat_id = $input[ 'boat_id' ];
            $selectedyear = $input[ 'year_id' ];
            //$year = DB::table('boat_years')->select('*')->where('boat_id', $boat_id)->orderBy('year',
            //  'DESC')->limit(1)->first();
            $year = DB::table('boat_years')->select('*')->where('boat_id', $boat_id)->where('year',
                $selectedyear)->orderBy('year',
                'DESC')->limit(1)->first();
            $year_id = @$year->id;
            $year = @$year->year;
            if ($year_id == "") {
                return response()->json("");
            }

            $boatsname = DB::table('boat_modules')->select('name')->where('id', $boat_id)->get()->first();
            //   $models = DB::table('boat_models')->select('*')->where('year_id', $year_id)->get()->toArray();

            if (stripos($boatsname->name, 'barletta') !== false) {
                $models = DB::table('boat_models')
                            ->select('*', DB::raw("SUBSTRING_INDEX(name, ' ', 1) as series"))
                            ->where('year_id', $year_id)
                            ->groupBy('series')
                            ->get()
                            ->toArray();
            } else {
                $models = DB::table('boat_models')
                            ->select('*', DB::raw("name as series"))
                            ->where('year_id', $year_id)
                            ->get()
                            ->toArray();
            }


            $user_id = $input[ 'user_id' ];
            $models_plans = DB::table('purchase_plan')->select('*')
                              ->where('user_id', $user_id)
                              ->where('boat_id', $boat_id)
                              ->where('year', $year)
                              ->first();

            $form_name = @$input[ 'form_name' ];

            // Sum of assigned product values
            $assignedTotal = DB::table('form_assigned_products')
                               ->where('form_name', $form_name)
                               ->where('boat_module_id', $boat_id)
                               ->sum('value'); // Use sum directly


            $purchasetable = '<input type="hidden" value="' . $assignedTotal . '" name="assigned_value_product"><input type="hidden" value="' . $year . '" name="year_id"><div class="table-responsive"><table id="dealer_purchase" border="1" class="table table-bordered"  cellpadding="0" cellspacing="0">
                            <tbody>
                            <tr>
                                <td colspan="14">Exhibit A (“Dealer Purchase Plan”)</td>
                            </tr>
                            <tr>
                                <th></th>
                                <th colspan="3">1st Quarter</th>
                                <th colspan="3">2nd Quarter</th>
                                <th colspan="3">3rd Quarter</th>
                                <th colspan="3">4th Quarter</th>
                            </tr>
                            <tr>
                                <td>Eligible Product</td>
                                <td>JUL</td>
                                <td>AUG</td>
                                <td>SEPT</td>
                                <td>OCT</td>
                                <td>NOV</td>
                                <td>DEC</td>
                                <td>JAN</td>
                                <td>FEB</td>
                                <td>MAR</td>
                                <td>APR</td>
                                <td>MAY</td>
                                <td>JUN</td>
                                <td>TOTAL</td>
                            </tr>';

            $quarter1 = 0;
            $quarter2 = 0;
            $quarter3 = 0;
            $quarter4 = 0;
            $allquarter = 0;
            $row1_total = 0;
            $row2_total = 0;
            $row3_total = 0;
            $row4_total = 0;
            $row5_total = 0;
            $row6_total = 0;
            $row7_total = 0;
            $row8_total = 0;
            $row9_total = 0;
            $row10_total = 0;
            $row11_total = 0;
            $row12_total = 0;
            if ($models_plans) {


                $models_datas = json_decode($models_plans->models_plan, true); // true = associative array

                foreach ($models_datas as $key => $values) {


                    $model_name = explode('_', $key);

                    $total_valuecolumn = 0;
                    $purchasetable .= '<tr id="monthly"><td><input   type="text" value="' . $model_name[ 0 ] . '" disabled></td>';
                    $i = 2;
                    $j = 0;
                    $k = 0;

                    foreach ($values as $value) {

                        if ($j < 3) {
                            $quarter1 = $quarter1 + $values[ $j ];
                        }
                        if ($j >= 3 && $j < 6) {
                            $quarter2 = $quarter2 + $values[ $j ];
                        }
                        if ($j >= 6 && $j < 9) {
                            $quarter3 = $quarter3 + $values[ $j ];
                        }
                        if ($j >= 9 && $j < 12) {
                            $quarter4 = $quarter4 + $values[ $j ];
                        }

                        switch ($k) {

                            case 0:
                                $row1_total = $row1_total + $values[ $k ];
                                break;
                            case 1:
                                $row2_total = $row2_total + $values[ $k ];
                                break;
                            case 2:
                                $row3_total = $row3_total + $values[ $k ];
                                break;
                            case 3:
                                $row4_total = $row4_total + $values[ $k ];
                                break;
                            case 4:
                                $row5_total = $row5_total + $values[ $k ];
                                break;
                            case 5:
                                $row6_total = $row6_total + $values[ $k ];
                                break;
                            case 6:
                                $row7_total = $row7_total + $values[ $k ];
                                break;
                            case 7:
                                $row8_total = $row8_total + $values[ $k ];
                                break;
                            case 8:
                                $row9_total = $row9_total + $values[ $k ];
                                break;
                            case 9:
                                $row10_total = $row10_total + $values[ $k ];
                                break;
                            case 10:
                                $row11_total = $row11_total + $values[ $k ];
                                break;
                            case 11:
                                $row12_total = $row12_total + $values[ $k ];
                                break;

                        }
                        $total_valuecolumn = $total_valuecolumn + $value;
                        $purchasetable .= '<td><input id="row' . $i . '" class="' . $key . '" name="' . $key . '[]" type="number" value="' . $value . '" required  /></td>';

                        $i++;
                        $j++;
                        $k++;

                    }

                    $purchasetable .= '<td><input id="' . $model_name[ 0 ] . '_total"   disabled  type="number" value="' . $total_valuecolumn . '"  /></td>
                            </tr>';
                }

            } else {
                foreach ($models as $model) {

                    $model->name = str_replace(" ", "-", $model->name);
                    $purchasetable .= '<tr id="monthly"><td><input  type="text" value="' . $model->series . '" disabled></td>
                                <td><input id="row2" class="' . $model->series . '_amount" name="' . $model->series . '_amount[]" type="number" value="0" required  /></td>
                                <td><input id="row3" class="' . $model->series . '_amount" name="' . $model->series . '_amount[]" type="number" value="0" required  /></td>
                                <td><input id="row4" class="' . $model->series . '_amount" name="' . $model->series . '_amount[]" type="number"  value="0" required /></td>
                                <td><input id="row5" class="' . $model->series . '_amount" name="' . $model->series . '_amount[]" type="number" value="0" required  /></td>
                                <td><input id="row6" class="' . $model->series . '_amount" name="' . $model->series . '_amount[]" type="number" value="0" required  /></td>
                                <td><input id="row7" class="' . $model->series . '_amount" name="' . $model->series . '_amount[]" type="number" value="0" required  /></td>
                                <td><input id="row8" class="' . $model->series . '_amount" name="' . $model->series . '_amount[]" type="number" value="0" required  /></td>
                                <td><input id="row9" class="' . $model->series . '_amount" name="' . $model->series . '_amount[]" type="number" value="0" required  /></td>
                                <td><input id="row10" class="' . $model->series . '_amount" name="' . $model->series . '_amount[]" type="number" value="0" required  /></td>
                                <td><input id="row11" class="' . $model->series . '_amount" name="' . $model->series . '_amount[]" type="number" value="0" required  /></td>
                                <td><input id="row12" class="' . $model->series . '_amount" name="' . $model->series . '_amount[]" type="number" value="0" required /></td>
                                <td><input id="row13" class="' . $model->series . '_amount" name="' . $model->series . '_amount[]" type="number" value="0" required /></td>
                                <td><input id="' . $model->series . '_total"  disabled  type="number" value="0"  /></td>
                            </tr>';

                }
            }
            $allquarter = $quarter1 + $quarter2 + $quarter3 + $quarter4;
            $purchasetable .= '<tr>
                                <td>Product Monthly Totals</td>
                                <td><input id="row2_total" class="rowall"   type="text" value="' . $row1_total . '" disabled></td>
                                <td><input id="row3_total" class="rowall"   type="text" value="' . $row2_total . '" disabled></td>
                                <td><input id="row4_total" class="rowall"   type="text" value="' . $row3_total . '" disabled></td>
                                <td><input id="row5_total" class="rowall"   type="text" value="' . $row4_total . '" disabled></td>
                                <td><input id="row6_total" class="rowall"   type="text" value="' . $row5_total . '" disabled></td>
                                <td><input id="row7_total" class="rowall"   type="text" value="' . $row6_total . '" disabled></td>
                                <td><input id="row8_total" class="rowall"   type="text" value="' . $row7_total . '" disabled></td>
                                <td><input id="row9_total" class="rowall"   type="text" value="' . $row8_total . '" disabled></td>
                                <td><input id="row10_total" class="rowall"   type="text" value="' . $row9_total . '" disabled></td>
                                <td><input id="row11_total" class="rowall"   type="text" value="' . $row10_total . '" disabled></td>
                                <td><input id="row12_total" class="rowall"   type="text" value="' . $row11_total . '" disabled></td>
                                <td><input id="row13_total" class="rowall"   type="text" value="' . $row12_total . '" disabled></td>
                                <td><input id="rowall_total"   type="text" value="' . $allquarter . '" disabled></td>
                            </tr><tr>
                                <td>Quarter Product Totals</td>
                                <td></td>
                                <td></td>
                                <td><input id="firstquarter"   type="text" value="' . $quarter1 . '" disabled></td>
                                <td></td>
                                <td></td>
                                <td><input id="secondquarter"   type="text" value="' . $quarter2 . '" disabled></td>
                                <td></td>
                                <td></td>
                                <td><input id="thirdquarter"   type="text" value="' . $quarter3 . '" disabled></td>
                                <td></td>
                                <td></td>
                                <td><input id="fourthquarter"   type="text" value="' . $quarter4 . '" disabled></td>
                                <td><input id="allquarter"   type="text" value="' . $allquarter . '" disabled></td>
                            </tr></tbody>
                        </table></div>';


            $isQualified = $allquarter >= $assignedTotal;
            $requiredTotalWords = $this->numberToWords($assignedTotal);

            return response()->json([
                'html'        => $purchasetable,
                'isQualified' => (bool)$isQualified,
                'boat_id'     => $boat_id,
                'small_text'  => "$boatsname->name Purchase Plan Policy, a minimum commitment of $requiredTotalWords ($assignedTotal) product/s is/are required to qualify for dealership consideration.",
            ]);

            //  return response()->json($purchasetable);


        }

    }

    public function numberToWords($number)
    {
        $f = new NumberFormatter("en", NumberFormatter::SPELLOUT);

        return ucfirst($f->format($number));
    }

    public function PurchasePlanFormUpdate(Request $request, $id)
    {
        $user_id = $id;
        $input = $request->all();

        $boat_id = $input[ 'brandboats' ];
        $year_id = $input[ 'year_id' ];
        $form_name = $input[ 'form_name' ] ?? null;
        $submitfrom = $input[ 'submitfrom' ];

        // Extract and calculate total
        $purchases = collect($input)->except([
            '_token',
            'brandboats',
            'financialyear',
            'submitfrom',
            'year_id',
            'user_id',
            'boat_id',
            'form_name',
            'assigned_value_product'
        ])->toArray();

        $finalArray = [];
        $submittedTotal = 0;

        foreach ($purchases as $key => $monthlyValues) {
            $finalArray[ $key ] = $monthlyValues;
            foreach ($monthlyValues as $val) {
                $submittedTotal += (int)$val;
            }
        }

        $assignedTotal = DB::table('form_assigned_products')
                           ->where('form_name', $form_name)
                           ->where('boat_module_id', $boat_id)
                           ->sum('value');

        // Check if current boat's submitted total is valid
        if ($request->ajax() && $submittedTotal < $assignedTotal) {
            $productName = BoatModule::where('id', $boat_id)->value("name");
            $requiredTotalWords = $this->numberToWords($assignedTotal);
            $submittedTotalWords = $this->numberToWords($submittedTotal);

            return response()->json([
                'success'          => false,
                'message'          => "$productName Purchase Plan Policy, a minimum commitment of $requiredTotalWords ($assignedTotal) product/s is/are required to qualify for dealership consideration. As your current commitment reflects only $submittedTotalWords ($submittedTotal) product/s, it does not meet the minimum threshold established by $productName.

Please be advised that until the minimum commitment requirement is fulfilled, we are unable to proceed with the processing or approval of your dealership application.

Kindly update your commitment accordingly to ensure compliance and enable further consideration.",
                'boat_id'          => $boat_id,
                'previous_boat_id' => $input[ 'brandboats' ],
            ]);
        }

        $modelsPlanJson = json_encode($finalArray);

        $data = [
            'models_plan' => $modelsPlanJson,
            'updated_at'  => now(),
        ];

        $existing = DB::table('purchase_plan')
                      ->where('user_id', $user_id)
                      ->where('boat_id', $boat_id)
                      ->where('year', $year_id)
                      ->first();

        if ($existing) {
            DB::table('purchase_plan')
              ->where('user_id', $user_id)
              ->where('boat_id', $boat_id)
              ->where('year', $year_id)
              ->update($data);
        } else {
            $data[ 'user_id' ] = $user_id;
            $data[ 'boat_id' ] = $boat_id;
            $data[ 'year' ] = $year_id;
            $data[ 'created_at' ] = now();

            DB::table('purchase_plan')->insert($data);
        }

        // Validate all plans after saving
        if ($request->ajax()) {
            $previous_boat_id = $input[ 'brandboats' ];
            $result = $this->validateAssignedTotals($user_id, $form_name, $year_id, $previous_boat_id);
            if ( !$result[ 'success' ]) {
                return response()->json($result);
            }

            return response()->json(['success' => true, 'message' => 'Purchase Plan saved successfully!']);
        }

        // For non-AJAX requests (fallback)
        $msg = 'Purchase Plan saved successfully!';

        return redirect($submitfrom === 'adminsubmit'
            ? "/users/{$user_id}/edit?page=dealer"
            : "/users/editprofile/{$user_id}"
        )->with('success', $msg);
    }


    private function validateAssignedTotals($user_id, $form_name, $year_id, $previous_boat_id)
    {
        $assignedBoats = DB::table('form_assigned_products')
                           ->where('form_name', $form_name)
                           ->get();

        foreach ($assignedBoats as $assignedBoat) {
            $boatId = $assignedBoat->boat_module_id;
            $requiredTotal = $assignedBoat->value;

            $plan = DB::table('purchase_plan')
                      ->where('user_id', $user_id)
                      ->where('boat_id', $boatId)
                      ->where('year', $year_id)
                      ->first();

            $submittedTotal = 0;

            if ($plan) {
                $models = json_decode($plan->models_plan, true);
                foreach ($models as $row) {
                    foreach ($row as $val) {
                        $submittedTotal += (int)$val;
                    }
                }
            }

            if ($submittedTotal < $requiredTotal) {
                $productName = BoatModule::where('id', $boatId)->value('name');
                $requiredTotalWords = $this->numberToWords($requiredTotal);
                $submittedTotalWords = $this->numberToWords($submittedTotal);

                return [
                    'success'          => false,
                    'message'          => "$productName Purchase Plan Policy, a minimum commitment of $requiredTotalWords ($requiredTotal) product/s is/are required to qualify for dealership consideration. As your current commitment reflects only $submittedTotalWords ($submittedTotal) product/s, it does not meet the minimum threshold established by $productName.

Please be advised that until the minimum commitment requirement is fulfilled, we are unable to proceed with the processing or approval of your dealership application.

Kindly update your commitment accordingly to ensure compliance and enable further consideration.",
                    'boat_id'          => $boatId,
                    'previous_boat_id' => $previous_boat_id,
                ];
            }
        }

        return ['success' => true];
    }


    public function AddNewCredits(Request $request)
    {
        if ($request->ajax()) {
            $input = $request->all();

            $amount = $input[ 'camount' ];
            $desc = $input[ 'cdesc' ];
            $date_added = $input[ 'cdate' ];
            $source = $input[ 'source' ];
            $type = $input[ 'type' ];
            $user_id = $input[ 'user_id' ];
            $currency = $input[ 'currency' ];
            $added_by = Auth::id();
            $creditvalues = array(
                'user_id'     => $user_id,
                'added_by'    => $added_by,
                'amount'      => $amount,
                'description' => $desc,
                'date_added'  => $date_added,
                'type'        => $type,
                'source'      => $source,
                'currency'    => $currency,
                'created_at'  => Carbon::now(),
                'updated_at'  => Carbon::now()
            );

            $insertcredit = DB::table('users_credit')->insertGetId($creditvalues);

            if ($type == "add") {
                $log = Auth::user()->name . " has Added Credit For User ID:<b>" . $user_id . "<br> Amount : " . $amount . "</b>";
                \LogActivity::addToLog($log, $type = 'user');

            }
            if ($type == "remove") {
                $log = Auth::user()->name . " has Removed Credit For User ID:<b>" . $user_id . "<br> Amount : " . $amount . "</b>";
                \LogActivity::addToLog($log, $type = 'user');

            }

            $trans = DB::table('users_credit')
                       ->select('*')
                       ->where('id', $insertcredit)
                       ->get()->first();

            if ($insertcredit) {
                $array = ['trtoappend' => $trans, 'fulfilled' => (float)$amount];

                return response()->json($array);
            }
        }
    }

    public function EditNewCredits(Request $request)
    {
        if ($request->ajax()) {
            $input = $request->all();


            $desc = $input[ 'cdesc' ];
            $date_added = $input[ 'cdate' ];
            $credit_id = $input[ 'credit_id' ];

            $creditvalues = array(

                'description' => $desc,
                'date_added'  => $date_added,
                'updated_at'  => Carbon::now()
            );

            $updatecredit = DB::table('users_credit')->where('id', $credit_id)->update($creditvalues);


            return response()->json(1);
        }
    }

    public function DeleteCredits(Request $request)
    {
        if ($request->ajax()) {
            $input = $request->all();

            $credit_id = $input[ 'credit_id' ];
            $amount = $input[ 'amount' ];
            $user_id = $input[ 'user_id' ];

            DB::table('users_credit')
              ->where('id', $credit_id)
              ->delete();
            $log = Auth::user()->name . " has Deleted Credit  ID:<b>" . $credit_id . "<br> Amount : " . $amount . " of User ID : " . $user_id . "</b>";
            \LogActivity::addToLog($log, $type = 'user');

            return response()->json(1);
        }
    }

    public function IpBlocking()
    {
        $bannedips = DB::select("SELECT max(b.id) as id,f.email_address,b.created_at,b.blocktime from  banned_ip b,failed_login_attempts f where b.ip_address = f.ip_address group by b.ip_address");

        $ipaddress = [];
        foreach ($bannedips as $bannedip) {


            $checkbanned = DB::table('banned_ip')->where('id', $bannedip->id)->get()->first();
            $checkbanned->email_address = $bannedip->email_address;
            $checkbanned->created_at = $bannedip->created_at;
            $checkbanned->blocktime = $bannedip->blocktime;
            if ($checkbanned->blocktime > 0) {
                $ipaddress[] = $checkbanned;
            }
        }

        return view('user.ipblock', compact('ipaddress'));
    }

    public function UnBlockIP($id)
    {

        $name = Auth::user()->name;


        DB::update('update banned_ip set blocktime=?,updated_at=? where id = ?',
            [
                0,
                Carbon::now(),
                $id
            ]);
        $log = Auth::user()->name . " has Unblocked IP Address  ID:<b>" . $id;
        \LogActivity::addToLog($log, $type = 'user');

        return redirect()->route('users.ipblocking')
                         ->with('success', 'Ip Unblocked successfully.');
    }

    public function AssignDealer(Request $request)
    {

        $input = $request->all();

        $user_id = $input[ 'assignuserid' ];
        $dealerlist = json_encode($input[ 'dealerslist' ]);

        $assined = DB::table('users_dealer_mapping')->select('*')->where('user_id', '=', $user_id)->first();
        $old_dealers = json_decode(@$assined->dealers);
        $old_dealers = is_array(@$old_dealers) ? @$old_dealers : array();

        $submit_dealers = json_decode($dealerlist);

        $new_dealers = array_diff($submit_dealers, $old_dealers);


        if (is_null($assined)) {

            $data = [
                'created_by' => Auth::id(),
                'user_id'    => $user_id,
                'dealers'    => $dealerlist,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ];

            $insert = DB::table('users_dealer_mapping')->insertOrIgnore($data);
            $addeddealers = "";
            foreach ($new_dealers as $new_dealer) {
                $addealer = User::find($new_dealer);
                $addeddealers .= $new_dealer . " : " . $addealer->name . "<br />";
            }

            $foruser = User::find($user_id);
            $name = Auth::user()->name;
            $log = $name . " Updated User  " . $foruser->name . " Assigned Dealers <br />" . $addeddealers;

            \LogActivity::addToLog($log, 'user');

        } else {

            $data = [
                'created_by' => Auth::id(),
                'user_id'    => $user_id,
                'dealers'    => $dealerlist,
                'updated_at' => date('Y-m-d H:i:s'),
            ];

            $insert = DB::table('users_dealer_mapping')->where('user_id', '=', $user_id)->update($data);
            $addeddealers = "";
            $removeddealers = "";

            if (is_array($old_dealers) && count($old_dealers) > 0 && is_array($submit_dealers)) {
                foreach ($old_dealers as $allbot) {
                    if (in_array($allbot, $submit_dealers)) {
                        //Do Nothing
                    } else {

                        $addealer = User::find($allbot);
                        $removeddealers .= $allbot . " : " . $addealer->name . "<br />";

                    }
                }
            }

            if (is_array($new_dealers) && !empty($new_dealers)) {
                foreach ($new_dealers as $a) {
                    $addealer = User::find($a);
                    $addeddealers .= $a . " : " . $addealer->name . "<br />";
                }
            } elseif ($new_dealers == $old_dealers) { //
            } else {

            }
            $add = "";
            if ($addeddealers == "") {
                $add = "";
            } else {

                $add = "Assigned Dealers " . $addeddealers;
            }

            $rem = "";
            if ($removeddealers == "") {
                $rem = "";
            } else {

                $rem = "Removed Dealers :" . $removeddealers;
            }

            $foruser = User::find($user_id);
            $name = Auth::user()->name;
            $log = $name . " Updated User  " . $foruser->name . " <br />" . $add . "<br />  : " . $rem;

            \LogActivity::addToLog($log, 'user');
        }


        if ($input[ 'redirect' ] == 'on') {


            return redirect()->route('users.index')
                             ->with('success', 'User Updated successfully.');

        } elseif
        ($input[ 'redirect' ] == 'off') {

            return redirect('/users/' . $user_id . '/edit?page=admin')->with('success',
                'User Updated successfully.');

        }
    }


    public function getproductname()
    {
        $organizationkey = \Illuminate\Support\Facades\Session::get('organization_key');
        $organizations = DB::connection('master')->table('organizations')->where('organization_key',
            $organizationkey)->get()->first();
        $product_name = @$organizations->product;
        if ($product_name == "") {
            $product_name = "Product";
        }

        return $product_name;

    }

    public function UpdateUserPercentage()
    {

        die;
        $users = User::with('roles')->get()->toArray();

        foreach ($users as $user) {


            $rolename = @$user[ 'roles' ][ 0 ][ 'name' ];
            $product_base_percentage = array();
            $product_base_retail_percentage = array();
            $product_engine_percentage = array();
            $product_engine_retail_percentage = array();
            $product_percentage = array();
            $product_retail_percentage = array();
            $part_dealer_percentage = array();
            $part_retail_percentage = array();
            $warranty_part_percentage = array();
            $hourly_rate = array();

            if ($rolename != "admin" && $rolename != "Admin" && $rolename != "SuperAdmin" && $rolename != "master") {


                $userboats = json_decode($user[ 'boats' ]) ?? [];
                $userparts = json_decode($user[ 'parts' ]) ?? [];
                $userwarranty = json_decode($user[ 'warranty' ]) ?? [];

                $boats = BoatModule::all();

                //  if(is_array($userboats) && count($userboats) > 0) {
                foreach ($boats as $userboat) {

                    //   $boats = BoatModule::where('id', $userboat)->get()->first();
                    $boatname = @$userboat->name;

                    if (stripos($boatname, 'tige') !== false) {

                        $tigeboatbase_percentage = $user[ 'tigeboatbase_percentage' ];
                        $product_base_percentage[ $userboat->id ] = $tigeboatbase_percentage;


                        $tigeretailbase_percentage = $user[ 'tigeretailbase_percentage' ];
                        $product_base_retail_percentage[ $userboat->id ] = $tigeretailbase_percentage;

                        $tigeboatengine_percentage = $user[ 'tigeboatengine_percentage' ];
                        $product_engine_percentage[ $userboat->id ] = $tigeboatengine_percentage;

                        $tigeretailengine_percentage = $user[ 'tigeretailengine_percentage' ];
                        $product_engine_retail_percentage[ $userboat->id ] = $tigeretailengine_percentage;

                        $tigeboat_percentage = $user[ 'tigeboat_percentage' ];
                        $product_percentage[ $userboat->id ] = $tigeboat_percentage;

                        $tigeretail_percentage = $user[ 'tigeretail_percentage' ];
                        $product_retail_percentage[ $userboat->id ] = $tigeretail_percentage;

                    }
                    if (stripos($boatname, 'supra') !== false) {

                        $supraboatbase_percentage = $user[ 'supraboatbase_percentage' ];
                        $product_base_percentage[ $userboat->id ] = $supraboatbase_percentage;

                        $supraretailbase_percentage = $user[ 'supraretailbase_percentage' ];
                        $product_base_retail_percentage[ $userboat->id ] = $supraretailbase_percentage;

                        $supraboatengine_percentage = $user[ 'supraboatengine_percentage' ];
                        $product_engine_percentage[ $userboat->id ] = $supraboatengine_percentage;

                        $supraretailengine_percentage = $user[ 'supraretailengine_percentage' ];
                        $product_engine_retail_percentage[ $userboat->id ] = $supraretailengine_percentage;

                        $supraboat_percentage = $user[ 'supraboat_percentage' ];
                        $product_percentage[ $userboat->id ] = $supraboat_percentage;

                        $supraretail_percentage = $user[ 'supraretail_percentage' ];
                        $product_retail_percentage[ $userboat->id ] = $supraretail_percentage;

                    }
                    if (stripos($boatname, 'moomba') !== false) {

                        $moombaboatbase_percentage = $user[ 'moombaboatbase_percentage' ];
                        $product_base_percentage[ $userboat->id ] = $moombaboatbase_percentage;

                        $moombaretailbase_percentage = $user[ 'moombaretailbase_percentage' ];
                        $product_base_retail_percentage[ $userboat->id ] = $moombaretailbase_percentage;

                        $moombaboatengine_percentage = $user[ 'moombaboatengine_percentage' ];
                        $product_engine_percentage[ $userboat->id ] = $moombaboatengine_percentage;

                        $moombaretailengine_percentage = $user[ 'moombaretailengine_percentage' ];
                        $product_engine_retail_percentage[ $userboat->id ] = $moombaretailengine_percentage;

                        $moombaboat_percentage = $user[ 'moombaboat_percentage' ];
                        $product_percentage[ $userboat->id ] = $moombaboat_percentage;

                        $moombaretail_percentage = $user[ 'moombaretail_percentage' ];
                        $product_retail_percentage[ $userboat->id ] = $moombaretail_percentage;

                    }
                    if (stripos($boatname, 'atx') !== false) {

                        $atxboatbase_percentage = $user[ 'atxboatbase_percentage' ];
                        $product_base_percentage[ $userboat->id ] = $atxboatbase_percentage;

                        $atxretailbase_percentage = $user[ 'atxretailbase_percentage' ];
                        $product_base_retail_percentage[ $userboat->id ] = $atxretailbase_percentage;

                        $atxboatengine_percentage = $user[ 'atxboatengine_percentage' ];
                        $product_engine_percentage[ $userboat->id ] = $atxboatengine_percentage;

                        $atxretailengine_percentage = $user[ 'atxretailengine_percentage' ];
                        $product_engine_retail_percentage[ $userboat->id ] = $atxretailengine_percentage;

                        $atxboat_percentage = $user[ 'atxboat_percentage' ];
                        $product_percentage[ $userboat->id ] = $atxboat_percentage;

                        $atxretail_percentage = $user[ 'atxretail_percentage' ];
                        $product_retail_percentage[ $userboat->id ] = $atxretail_percentage;

                    }
                    if (stripos($boatname, 'barletta') !== false) {

                        $barlettaboatbase_percentage = $user[ 'barlettaboatbase_percentage' ];
                        $product_base_percentage[ $userboat->id ] = $barlettaboatbase_percentage;

                        $barlettaretailbase_percentage = $user[ 'barlettaretailbase_percentage' ];
                        $product_base_retail_percentage[ $userboat->id ] = $barlettaretailbase_percentage;

                        $barlettaboatengine_percentage = $user[ 'barlettaboatengine_percentage' ];
                        $product_engine_percentage[ $userboat->id ] = $barlettaboatengine_percentage;

                        $barlettaretailengine_percentage = $user[ 'barlettaretailengine_percentage' ];
                        $product_engine_retail_percentage[ $userboat->id ] = $barlettaretailengine_percentage;

                        $barlettaboat_percentage = $user[ 'barlettaboat_percentage' ];
                        $product_percentage[ $userboat->id ] = $barlettaboat_percentage;

                        $barlettaretail_percentage = $user[ 'barlettaretail_percentage' ];
                        $product_retail_percentage[ $userboat->id ] = $barlettaretail_percentage;
                    }

                }
                //  }


                $partsname = DB::table('part_manufacturer')->get();

                //    if(is_array($userparts) && count($userparts) > 0) {
                foreach ($partsname as $userpart) {

                    //  $partsname = DB::table('part_manufacturer')->where('id', $userpart)->get()->first();
                    $partname = @$userpart->name;
                    if (stripos($partname, 'tige') !== false) {


                        $tige_percentage = $user[ 'tige_percentage' ];
                        $part_dealer_percentage[ $userpart->id ] = $tige_percentage;

                        $tige_partretailpercentage = $user[ 'tige_partretailpercentage' ];
                        $part_retail_percentage[ $userpart->id ] = $tige_partretailpercentage;


                    }
                    if (stripos($partname, 'supra') !== false) {

                        $supra_percentage = $user[ 'supra_percentage' ];
                        $part_dealer_percentage[ $userpart->id ] = $supra_percentage;

                        $supra_partretailpercentage = $user[ 'supra_partretailpercentage' ];
                        $part_retail_percentage[ $userpart->id ] = $supra_partretailpercentage;


                    }
                    if (stripos($partname, 'moomba') !== false) {


                        $moomba_percentage = $user[ 'moomba_percentage' ];
                        $part_dealer_percentage[ $userpart->id ] = $moomba_percentage;

                        $moomba_partretailpercentage = $user[ 'moomba_partretailpercentage' ];
                        $part_retail_percentage[ $userpart->id ] = $moomba_partretailpercentage;

                    }
                    if (stripos($partname, 'atx') !== false) {


                        $atx_percentage = $user[ 'atx_percentage' ];
                        $part_dealer_percentage[ $userpart->id ] = $atx_percentage;

                        $atx_partretailpercentage = $user[ 'atx_partretailpercentage' ];
                        $part_retail_percentage[ $userpart->id ] = $atx_partretailpercentage;

                    }
                    if (stripos($partname, 'barletta') !== false) {


                        $barletta_percentage = $user[ 'barletta_percentage' ];
                        $part_dealer_percentage[ $userpart->id ] = $barletta_percentage;

                        $barletta_partretailpercentage = $user[ 'barletta_partretailpercentage' ];
                        $part_retail_percentage[ $userpart->id ] = $barletta_partretailpercentage;

                    }
                    if (stripos($partname, 'indmar') !== false) {

                        $indmar_percentage = $user[ 'indmar_percentage' ];
                        $part_dealer_percentage[ $userpart->id ] = $indmar_percentage;

                        $indmar_partretailpercentage = $user[ 'indmar_partretailpercentage' ];
                        $part_retail_percentage[ $userpart->id ] = $indmar_partretailpercentage;

                    }


                }
                //     }

                //   if(is_array($userwarranty) && count($userwarranty) > 0) {
                foreach ($boats as $userwarranty) {


                    $userwarrant = $userwarranty->name;
                    if (stripos($userwarrant, 'tige') !== false) {


                        $tige_warrantypartpercentage = $user[ 'tige_warrantypartpercentage' ];
                        $warranty_part_percentage[ $userwarranty->id ] = $tige_warrantypartpercentage;

                        $tige_hourrate = $user[ 'tige_hourrate' ];
                        $hourly_rate[ $userwarranty->id ] = $tige_hourrate;

                    }
                    if (stripos($userwarrant, 'supra') !== false) {

                        $supra_warrantypartpercentage = $user[ 'supra_warrantypartpercentage' ];
                        $warranty_part_percentage[ $userwarranty->id ] = $supra_warrantypartpercentage;

                        $supra_hourrate = $user[ 'supra_hourrate' ];
                        $hourly_rate[ $userwarranty->id ] = $supra_hourrate;
                    }
                    if (stripos($userwarrant, 'moomba') !== false) {

                        $moomba_warrantypartpercentage = $user[ 'moomba_warrantypartpercentage' ];
                        $warranty_part_percentage[ $userwarranty->id ] = $moomba_warrantypartpercentage;

                        $moomba_hourrate = $user[ 'moomba_hourrate' ];
                        $hourly_rate[ $userwarranty->id ] = $moomba_hourrate;
                    }
                    if (stripos($userwarrant, 'atx') !== false) {

                        $atx_warrantypartpercentage = $user[ 'atx_warrantypartpercentage' ];
                        $warranty_part_percentage[ $userwarranty->id ] = $atx_warrantypartpercentage;

                        $atx_hourrate = $user[ 'atx_hourrate' ];
                        $hourly_rate[ $userwarranty->id ] = $atx_hourrate;
                    }
                    if (stripos($userwarrant, 'barletta') !== false) {

                        $barletta_warrantypartpercentage = $user[ 'barletta_warrantypartpercentage' ];
                        $warranty_part_percentage[ $userwarranty->id ] = $barletta_warrantypartpercentage;

                        $barletta_hourrate = $user[ 'barletta_hourrate' ];
                        $hourly_rate[ $userwarranty->id ] = $barletta_hourrate;
                    }

                }
                //  }


                echo $user[ 'email' ] . "\n<br />";
                echo $rolename . "\n<br />";
                print_r($product_base_percentage);
                print_r($product_base_retail_percentage);
                print_r($product_engine_percentage);
                print_r($product_engine_retail_percentage);
                print_r($product_percentage);
                print_r($product_retail_percentage);
                print_r($part_dealer_percentage);
                print_r($part_retail_percentage);
                print_r($warranty_part_percentage);
                print_r($hourly_rate);
//die;
                $data = [
                    'product_base_percentage'          => $product_base_percentage,
                    'product_base_retail_percentage'   => $product_base_retail_percentage,
                    'product_engine_percentage'        => $product_engine_percentage,
                    'product_engine_retail_percentage' => $product_engine_retail_percentage,
                    'product_percentage'               => $product_percentage,
                    'product_retail_percentage'        => $product_retail_percentage,
                    'part_dealer_percentage'           => $part_dealer_percentage,
                    'part_retail_percentage'           => $part_retail_percentage,
                    'warranty_part_percentage'         => $warranty_part_percentage,
                    'hourly_rate'                      => $hourly_rate,

                ];

                // $user->update($data);
                DB::table('users')->where('id', $user[ 'id' ])->update($data);
                $childuserids = DB::table('users')
                                  ->where('parent_company', $user[ 'id' ])->pluck('id')->toArray();


                foreach ($childuserids as $childuserid) {

                    $db = DB::table('users')->where('id', $childuserid)->update($data);
                }


                echo "============================================================================";
            }

        }

    }

    public function updateEmailSendUser(Request $request)
    {
        if ($request->ajax()) {

            $input = $request->all();
            $user_id = $input[ 'user_id' ];
            $is_checked = $input[ 'is_checked' ];

            DB::update('update users set send_email=?,updated_at=? where id = ?',
                [

                    $is_checked,
                    Carbon::now(),
                    $user_id,
                ]);

            $log = Auth::user()->name . "<b> Updated User  ID :" . $user_id . ": Set Send Email to : " . $is_checked . " </b>";

            LogActivity::addToLog($log, 'user');

            return response()->json(['message' => 'User updated successfully']);
        }
    }


    public function assignFormToUser(Request $request)
    {
        $request->validate([
            'form_name' => 'required|string|exists:form_text_contents,form_name',
        ]);


        DB::update('update prospective_dealers set form_name=?,updated_at=? where user_id = ?',
            [

                $request->form_name,
                Carbon::now(),
                $request->user_id,
            ]);

        return response()->json(['status' => 'success']);
    }

    public function exportPDF(Request $request)
    {
        $userid = @$request->input('userid');
        $from = @$request->input('from_date');
        $to = @$request->input('to_date');
        $exportAll = @$request->input('export_all'); // support export all

        // Validate user
        $user = User::find($userid);
        if ( !$user) {
            return back()->with('error', 'User not found.');
        }

        // Determine parent company
        $parentid = $user->parent_company == 0 ? $userid : $user->parent_company;

        // Get all related user IDs
        $userids = DB::table('users')
                     ->where('parent_company', $parentid)
                     ->pluck('id')
                     ->toArray();
        array_push($userids, $parentid);

        // --- Safe default ---
        $toDateTime = null;

        // 🧭 If not export all, validate and process date range
        if ( !$exportAll) {
            if ( !$from || !$to) {
                return back()->with('error', 'Please select both From and To dates.');
            }

            if (strtotime($from) > strtotime($to)) {
                [$from, $to] = [$to, $from]; // auto-swap
            }

            // Include the full day for "to"
            $toDateTime = date('Y-m-d 23:59:59', strtotime($to));
        }

        // ==========================
        //  🔹 Fetch Credits
        // ==========================
        $credits = DB::table('users_credit')
                     ->select('users_credit.*')
                     ->whereIn('users_credit.user_id', $userids)
                     ->when(!$exportAll, function ($query) use ($from, $toDateTime) {
                         $query->whereBetween('users_credit.created_at', [$from, $toDateTime]);
                     })
                     ->orderBy('created_at', 'DESC')
                     ->get()
                     ->toArray();

        // --- Credit Totals ---
        $total_usdcredit = $total_audcredit = $removed_usdcredit = $removed_audcredit = 0;

        foreach ($credits as $credit) {
            $currency = strtolower($credit->currency ?? '');
            $amount = (float)$credit->amount;

            if ($credit->type === "remove") {
                if ($currency === "usd") {
                    $removed_usdcredit += $amount;
                }
                if ($currency === "aud") {
                    $removed_audcredit += $amount;
                }
            } else {
                if ($currency === "usd") {
                    $total_usdcredit += $amount;
                }
                if ($currency === "aud") {
                    $total_audcredit += $amount;
                }
            }
        }

        $total_usdcredit -= $removed_usdcredit;
        $total_audcredit -= $removed_audcredit;

        // ==========================
        //  🔹 Transactions
        // ==========================
        $transactions = DB::table('part_transactions')
                          ->where('payment_method', 'add')
                          ->whereIn('user_id', $userids)
                          ->when(!$exportAll, function ($query) use ($from, $toDateTime) {
                              $query->whereBetween('date_added', [$from, $toDateTime]);
                          })
                          ->orderBy('created_at', 'DESC')
                          ->get()
                          ->toArray();

        // 🔹 Refund Transactions
        $refundtransactions = DB::table('part_refund_transactions')
                                ->where('refund_type', 'remove')
                                ->whereIn('user_id', $userids)
                                ->when(!$exportAll, function ($query) use ($from, $toDateTime) {
                                    $query->whereBetween('created_at', [$from, $toDateTime]);
                                })
                                ->orderBy('created_at', 'DESC')
                                ->get()
                                ->toArray();

        // --- Totals ---
        $totalTransactions = count($transactions) + count($refundtransactions);

        $totalTransactionAmount =
            collect($transactions)->sum(fn($t) => ($t->payment_method ?? '') === 'add' ? $t->amount : -$t->amount)
            - collect($refundtransactions)->sum(fn($r) => $r->amount);

        // ==========================
        //  🔹 Company / Client Info
        // ==========================
        $company = [
            'name'    => 'My Company LLC',
            'address' => '85 Sheffield Lane, New York, NY 1137',
            'phone'   => '0123456789',
            'tax_no'  => 'EN3564738210',
            'reg_no'  => '097654321',
            'bank'    => [
                'name'   => 'My Bank Name',
                'iban'   => 'BAAM12345',
                'bic'    => 'EN1234567890',
                'paypal' => 'paypal@email.com',
            ],
        ];

        $client = [
            'name'    => $user->business_name ?? $user->name,
            'address' => $user->address ?? 'N/A',
            'reg_no'  => $user->gst_number ?? 'N/A',
            'tax_no'  => $user->tax_number ?? 'N/A',
        ];

        // ==========================
        //  🔹 Billing Info
        // ==========================
        $billing = DB::table('users')
                     ->select(
                         'users.id', 'users.name as shipping_name', 'address', 'countries.name as country',
                         'state', 'city', 'zip', 'phone', 'first_name', 'last_name', 'business_name'
                     )
                     ->leftJoin('countries', 'countries.id', '=', 'users.country')
                     ->where('users.id', $parentid)
                     ->first();

        // ==========================
        //  🔹 Orders & Invoices
        // ==========================
        $orders = DB::table('part_order')
                    ->whereIn('user_id', $userids)
                    ->where('delete_status', 0)
                    ->where('is_quote', 0)
                    ->where('mfg_status', '!=', 'Cancelled')
                    ->where('mfg_status', '!=', 'Drafted')
                    ->orderBy('updated_at', 'DESC')
                    ->get();

        $invoices = [];
        foreach ($orders as $order) {
            $invoices[] = $this->calculateTotal($order->order_id);
        }

        // ==========================
        //  🔹 Generate PDF
        // ==========================
        $pdf = \PDF::loadView('user.credits_transactions', [
            'invoices'               => $invoices,
            'company'                => $company,
            'client'                 => $client,
            'credits'                => $credits,
            'transactions'           => $transactions,
            'refundtransactions'     => $refundtransactions,
            'total_usdcredit'        => $total_usdcredit,
            'total_audcredit'        => $total_audcredit,
            'totalTransactions'      => $totalTransactions,
            'totalTransactionAmount' => $totalTransactionAmount,
            'from'                   => $from,
            'to'                     => $to,
            'exportAll'              => $exportAll,
            'billing'                => $billing,
        ]);

        $filename = $exportAll
            ? "credits_transactions_all.pdf"
            : "credits_transactions_{$from}_to_{$to}.pdf";

        // Build a timestamp like 2025-11-12_14-25-30
        $timestamp = date('Y-m-d_H-i-s');

// Use the user's unique ID or code for Client ID
        $clientId = $userid ?? 'UnknownClient';

        $filename = "Account Summary {$clientId} {$timestamp}.pdf";

        // 🔥 Log PDF export
        $userName = Auth::user()->name ?? 'Unknown User';
        $logMessage = "$userName downloaded Account Summary PDF<br>"
            . "Client ID: {$clientId}<br>"
            . "Date Range: "
            . ($exportAll ? "ALL" : "{$from} to {$to}")
            . "<br>Filename: {$filename}";

        \OrderLogActivity::OrderaddToLog($logMessage, 'credit_pdf_export', $clientId);

        //return $pdf->stream();
        return $pdf->download($filename);
    }


    public function calculateTotal($order_id)
    {
        // --- Order details ---
        $order = DB::table('part_order')
                   ->leftJoin('users', 'part_order.user_id', '=', 'users.id')
                   ->leftJoin('shipping_method', 'part_order.req_ship_method', '=', 'shipping_method.id')
                   ->select('part_order.*', 'users.email', 'shipping_method.carrier')
                   ->where('part_order.order_id', $order_id)
                   ->where('part_order.delete_status', 0)
                   ->where('part_order.is_quote', 0)
                   ->first();

        if ( !$order) {
            return null;
        }

        $partOption = DB::table('part_order_option')
                        ->leftJoin('part_catalog_description', 'part_order_option.part_option_id', '=',
                            'part_catalog_description.id')
                        ->leftJoin(DB::raw('(SELECT option_id, MIN(filename) as filename FROM part_catalog_images GROUP BY option_id) as pci'),
                            'pci.option_id', '=', 'part_catalog_description.id')
                        ->leftJoin(DB::raw('(SELECT option_id, MIN(image_url) as image_url FROM model_image_links GROUP BY option_id) as mil'),
                            'mil.option_id', '=', 'part_catalog_description.id')
                        ->select(
                            'part_order_option.id',
                            'part_order_option.part_id',
                            'part_catalog_description.part_description',
                            'part_catalog_description.mfg_part',
                            'part_order_option.qty',
                            'part_order_option.qty_ship',
                            'part_catalog_description.uom',
                            'part_catalog_description.note',
                            'part_order_option.price',
                            'part_order_option.retail_price',
                            'part_order_option.discount',
                            'part_order_option.discount_type',
                            'part_order_option.final_price',
                            'part_order_option.shipping',
                            'part_order_option.inv',
                            'part_order_option.year_id',
                            'part_order_option.model_id',
                            DB::raw('COALESCE(pci.filename, mil.image_url) as image'),
                            'part_order_option.part_option_id',
                            'part_catalog_description.back_ordered',

                            // 🧮 Corrected subtotal logic
                            DB::raw('
            CASE
                WHEN part_order_option.final_price IS NOT NULL AND part_order_option.final_price > 0
                    THEN (part_order_option.final_price * part_order_option.qty)
                WHEN part_order_option.discount_type = "percent" AND part_order_option.discount > 0
                    THEN ((part_order_option.price * part_order_option.qty) - ((part_order_option.price * part_order_option.qty) * (part_order_option.discount / 100)))
                WHEN part_order_option.discount_type = "flat" AND part_order_option.discount > 0
                    THEN GREATEST((part_order_option.price * part_order_option.qty) - part_order_option.discount, 0)
                ELSE (part_order_option.price * part_order_option.qty)
            END AS sub_total
        ')
                        )
                        ->where('part_order_option.part_id', $order_id)
                        ->groupBy(
                            'part_order_option.id',
                            'part_order_option.part_id',
                            'part_catalog_description.part_description',
                            'part_catalog_description.mfg_part',
                            'part_order_option.qty',
                            'part_order_option.qty_ship',
                            'part_catalog_description.uom',
                            'part_catalog_description.note',
                            'part_order_option.price',
                            'part_order_option.retail_price',
                            'part_order_option.discount',
                            'part_order_option.discount_type',
                            'part_order_option.final_price',
                            'part_order_option.shipping',
                            'part_order_option.inv',
                            'part_order_option.year_id',
                            'part_order_option.model_id',
                            'pci.filename',
                            'mil.image_url',
                            'part_order_option.part_option_id',
                            'part_catalog_description.back_ordered'
                        )
                        ->get();


// 🔹 Custom parts
        $customparts = DB::table('parts_custom')
                         ->select(
                             '*',
                             DB::raw('
            CASE
                WHEN parts_custom.final_price IS NOT NULL AND parts_custom.final_price > 0
                    THEN (parts_custom.final_price * parts_custom.qty)
                WHEN parts_custom.discount_type = "percent" AND parts_custom.discount > 0
                    THEN ((parts_custom.price * parts_custom.qty) - ((parts_custom.price * parts_custom.qty) * (parts_custom.discount / 100)))
                WHEN parts_custom.discount_type = "flat" AND parts_custom.discount > 0
                    THEN GREATEST((parts_custom.price * parts_custom.qty) - parts_custom.discount, 0)
                ELSE (parts_custom.price * parts_custom.qty)
            END AS sub_total
        ')
                         )
                         ->where('order_id', $order_id)
                         ->get()
                         ->toArray();


// 🧾 Totals
        $total_parts = 0;
        $totalretailparts = 0;
        $total_discount = 0;
        foreach ($partOption as $partoption) {

            $total_parts += $partoption->sub_total;
            $totalretailparts += ($partoption->retail_price * $partoption->qty);
            $original = $partoption->price * $partoption->qty;
            $total_discount += ($original - $partoption->sub_total);
        }

        if (is_array($customparts)) {
            foreach ($customparts as $custompart) {
                $total_parts += $custompart->sub_total;
                $totalretailparts += ($custompart->retail_price * $custompart->qty);
                $original = $custompart->price * $custompart->qty;
                $total_discount += ($original - $custompart->sub_total);
            }
        }



        $invoice = DB::table('part_invoice')
                     ->select('*')
                     ->where('order_id', $order_id)
                     ->get()->first();

        $shipping_costs = DB::table('part_shipping_cost')->select('part_shipping_cost.*',
            'users.name')->join('users', 'part_shipping_cost.created_by', '=', 'users.id')
                            ->where('part_shipping_cost.part_id', $order_id)
            //  ->whereIn('warranty_shipping_cost.created_by', $userids)
                            ->get()->toArray();

        $total_shipping_cost = 0;
        if (count($shipping_costs) > 0) {


            foreach ($shipping_costs as $shipping_cost) {

                $total_shipping_cost = $total_shipping_cost + $shipping_cost->cost;
            }
        }

        $total_amount = $total_parts + $total_shipping_cost;
        if ($invoice) {
            $transactions = DB::table('part_transactions')
                              ->leftJoin('bankaccounts', 'part_transactions.bank_account', '=', 'bankaccounts.id')
                              ->select('part_transactions.*', 'bankaccounts.account_number',
                                  'bankaccounts.account_name', 'bankaccounts.currency as bankcurrency',
                                  'bankaccounts.bank_name')
                              ->where('part_transactions.invoice_id', $invoice->id)
                              ->get()->toArray();

            $refundtransactions = DB::table('part_refund_transactions')
                                    ->where('invoice_id', $invoice->id)
                                    ->where('order_id', $order_id)->get()->toArray();

            $tr = 0;
            $auditems = 0;
            foreach ($transactions as $transaction) {

                if ($transaction->currency == "usd") {
                    $tr += $transaction->amount;
                }
                if ($transaction->currency == "aud") {
                    $auditems += $transaction->amount;
                }
            }
            $balance_amountr = ($total_amount - $tr);
            $rf = 0;
            $rauditemms = 0;
            foreach ($refundtransactions as $refundtransaction) {

                if ($refundtransaction->currency == "usd") {
                    $rf += $refundtransaction->amount;
                }
                if ($refundtransaction->currency == "aud") {
                    $rauditemms += $refundtransaction->amount;
                }

            }
            $aud_diposit = $auditems - $rauditemms;
            $balance_amountre = $balance_amountr + $rf;
            $usd_deposit = $tr - $rf;
            $balance_amount = $balance_amountre;
            //   $balance_amount = $orders[ 0 ]->fulfilled;
            $formatted_balance = "$" . number_format((float)$balance_amount, 2, '.', '');
        } else {

            $balance_amount = $total_amount;
            $transactions = array();
            $refundtransactions = array();
            $formatted_balance = "$" . number_format((float)$balance_amount, 2, '.', '');
        }

        $deposit = $total_amount - $balance_amount;


        $statuspaid = ($balance_amount <= 0.01) ? "PAID" : "UNPAID";

        return [
            'order'             => $order,
            'total_amount'      => $total_amount,
            'total_shipping'    => $total_shipping_cost,
            'total_parts'       => $total_parts,
            'formatted_balance' => $formatted_balance,
            'status'            => $statuspaid,
            'balance_amount'    => $balance_amount,
        ];
    }


    private function buildCreditSummaryPDFData($userid, $from, $to, $exportAll)
    {
        $userid = $userid;
        $from = $from;
        $to = $to;
        $exportAll = $exportAll; // support export all

        // Validate user
        $user = User::find($userid);
        if ( !$user) {
            return back()->with('error', 'User not found.');
        }

        // Determine parent company
        $parentid = $user->parent_company == 0 ? $userid : $user->parent_company;

        // Get all related user IDs
        $userids = DB::table('users')
                     ->where('parent_company', $parentid)
                     ->pluck('id')
                     ->toArray();
        array_push($userids, $parentid);

        // --- Safe default ---
        $toDateTime = null;

        // 🧭 If not export all, validate and process date range
        if ( !$exportAll) {
            if ( !$from || !$to) {
                return back()->with('error', 'Please select both From and To dates.');
            }

            if (strtotime($from) > strtotime($to)) {
                [$from, $to] = [$to, $from]; // auto-swap
            }

            // Include the full day for "to"
            $toDateTime = date('Y-m-d 23:59:59', strtotime($to));
        }

        // ==========================
        //  🔹 Fetch Credits
        // ==========================
        $credits = DB::table('users_credit')
                     ->select('users_credit.*')
                     ->whereIn('users_credit.user_id', $userids)
                     ->when(!$exportAll, function ($query) use ($from, $toDateTime) {
                         $query->whereBetween('users_credit.created_at', [$from, $toDateTime]);
                     })
                     ->orderBy('created_at', 'DESC')
                     ->get()
                     ->toArray();

        // --- Credit Totals ---
        $total_usdcredit = $total_audcredit = $removed_usdcredit = $removed_audcredit = 0;

        foreach ($credits as $credit) {
            $currency = strtolower($credit->currency ?? '');
            $amount = (float)$credit->amount;

            if ($credit->type === "remove") {
                if ($currency === "usd") {
                    $removed_usdcredit += $amount;
                }
                if ($currency === "aud") {
                    $removed_audcredit += $amount;
                }
            } else {
                if ($currency === "usd") {
                    $total_usdcredit += $amount;
                }
                if ($currency === "aud") {
                    $total_audcredit += $amount;
                }
            }
        }

        $total_usdcredit -= $removed_usdcredit;
        $total_audcredit -= $removed_audcredit;

        // ==========================
        //  🔹 Transactions
        // ==========================
        $transactions = DB::table('part_transactions')
                          ->where('payment_method', 'add')
                          ->whereIn('user_id', $userids)
                          ->when(!$exportAll, function ($query) use ($from, $toDateTime) {
                              $query->whereBetween('date_added', [$from, $toDateTime]);
                          })
                          ->orderBy('created_at', 'DESC')
                          ->get()
                          ->toArray();

        // 🔹 Refund Transactions
        $refundtransactions = DB::table('part_refund_transactions')
                                ->where('refund_type', 'remove')
                                ->whereIn('user_id', $userids)
                                ->when(!$exportAll, function ($query) use ($from, $toDateTime) {
                                    $query->whereBetween('created_at', [$from, $toDateTime]);
                                })
                                ->orderBy('created_at', 'DESC')
                                ->get()
                                ->toArray();

        // --- Totals ---
        $totalTransactions = count($transactions) + count($refundtransactions);

        $totalTransactionAmount =
            collect($transactions)->sum(fn($t) => ($t->payment_method ?? '') === 'add' ? $t->amount : -$t->amount)
            - collect($refundtransactions)->sum(fn($r) => $r->amount);

        // ==========================
        //  🔹 Company / Client Info
        // ==========================
        $company = [
            'name'    => 'My Company LLC',
            'address' => '85 Sheffield Lane, New York, NY 1137',
            'phone'   => '0123456789',
            'tax_no'  => 'EN3564738210',
            'reg_no'  => '097654321',
            'bank'    => [
                'name'   => 'My Bank Name',
                'iban'   => 'BAAM12345',
                'bic'    => 'EN1234567890',
                'paypal' => 'paypal@email.com',
            ],
        ];

        $client = [
            'name'    => $user->business_name ?? $user->name,
            'address' => $user->address ?? 'N/A',
            'reg_no'  => $user->gst_number ?? 'N/A',
            'tax_no'  => $user->tax_number ?? 'N/A',
        ];

        // ==========================
        //  🔹 Billing Info
        // ==========================
        $billing = DB::table('users')
                     ->select(
                         'users.id', 'users.name as shipping_name', 'address', 'countries.name as country',
                         'state', 'city', 'zip', 'phone', 'first_name', 'last_name', 'business_name'
                     )
                     ->leftJoin('countries', 'countries.id', '=', 'users.country')
                     ->where('users.id', $parentid)
                     ->first();

        // ==========================
        //  🔹 Orders & Invoices
        // ==========================
        $orders = DB::table('part_order')
                    ->whereIn('user_id', $userids)
                    ->where('delete_status', 0)
                    ->where('is_quote', 0)
                    ->where('mfg_status', '!=', 'Cancelled')
                    ->where('mfg_status', '!=', 'Drafted')
                    ->orderBy('updated_at', 'DESC')
                    ->get();

        $invoices = [];
        foreach ($orders as $order) {
            $invoices[] = $this->calculateTotal($order->order_id);
        }

        // Build a timestamp like 2025-11-12_14-25-30
        $timestamp = date('Y-m-d_H-i-s');

// Use the user's unique ID or code for Client ID
        $clientId = $userid ?? 'UnknownClient';

        $filename = "Account Summary {$clientId} {$timestamp}.pdf";

        // ==========================
        //  🔹 Generate PDF
        // ==========================
        $pdf = \PDF::loadView('user.credits_transactions', [
            'invoices'               => $invoices,
            'company'                => $company,
            'client'                 => $client,
            'credits'                => $credits,
            'transactions'           => $transactions,
            'refundtransactions'     => $refundtransactions,
            'total_usdcredit'        => $total_usdcredit,
            'total_audcredit'        => $total_audcredit,
            'totalTransactions'      => $totalTransactions,
            'totalTransactionAmount' => $totalTransactionAmount,
            'from'                   => $from,
            'to'                     => $to,
            'exportAll'              => $exportAll,
            'billing'                => $billing,
        ]);

        // return:
        return [
            'pdf' => $pdf,
            'filename' => $filename,
            'user' => $user,
            'clientId' => $clientId,
            'from' => $from,
            'to' => $to,
            'exportAll' => $exportAll,
        ];
    }


    public function sendCreditEmail(Request $request)
    {
        $userid    = $request->userid;
        $from      = $request->from_date;
        $to        = $request->to_date;
        $exportAll = $request->export_all;

        // Build data
        $data = $this->buildCreditSummaryPDFData($userid, $from, $to, $exportAll);

        // ❌ If error, return JSON error (handled by AJAX)
        if (!empty($data['error'])) {
            return response()->json([
                'success' => false,
                'message' => $data['error']
            ], 422);
        }

        $pdfContent = $data['pdf']->output();
        $filename   = $data['filename'];
        $user       = $data['user'];
        $clientId   = $data['clientId'];

        // Send email
        Mail::send([], [], function ($message) use ($user, $pdfContent, $filename) {
            $message->to($user->email)
                    ->subject('Your Account Summary PDF')
                    ->attachData($pdfContent, $filename, [
                        'mime' => 'application/pdf',
                    ]);
        });

        // Log email
        $adminName = Auth::user()->name ?? 'Unknown Admin';

        $logMessage = "$adminName sent Account Summary PDF by email<br>"
            . "Client ID: {$clientId}<br>"
            . "Date Range: "
            . ($data['exportAll'] ? "ALL" : "{$data['from']} to {$data['to']}")
            . "<br>Filename: {$filename}";

        \OrderLogActivity::OrderaddToLog($logMessage, 'credit_email_sent', $clientId);

        return response()->json([
            'success' => true,
            'message' => 'Email sent successfully'
        ]);
    }






}
