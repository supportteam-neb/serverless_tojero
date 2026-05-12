<?php

namespace Modules\AdminDashboard\Http\Controllers;

use App\Helpers\NotificationMessageCenter;
use App\Http\Controllers\EmailTemplatesController;
use App\Models\Bankaccounts;
use App\Models\Branding;
use App\Models\ColumnDefaultSelection;
use App\Models\dc_invoice_preferences;
use App\Models\Fileextension;
use App\Models\FormTextContent;
use App\Models\Freight;
use App\Models\MarketplaceMediaAttachments;
use Calcinai\OAuth2\Client\Provider\Xero;
use Carbon\Carbon;
use Dotenv\Validator;

//use http\Client\Curl\User;
use GuzzleHttp\Client;
use http\Env\Response;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use phpDocumentor\Reflection\Types\Object_;
use SidneyAllen\XeroPHP\AccountingApiTest;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\DB;
use Modules\AdminDashboard\Entities\Transactions;
use Spatie\Permission\Models\Permission;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Spatie\Permission\Traits\HasRoles;
use Spatie\Permission\Traits\HasPermissions;
use DataTables;
use Illuminate\Support\Str;
use PDF;
use Modules\BoatModule\Entities\BoatModule;
use Modules\BoatModule\Entities\BoatModels;
use Modules\BoatModule\Entities\BoatYears;
use App\Models\OrderLogActivity;
use Symfony\Component\Console\Input\Input;
use XeroAPI\XeroPHP\Api\IdentityApi;
use XeroAPI\XeroPHP\Api\ProjectApi;
use XeroAPI\XeroPHP\Configuration;
use XeroAPI\XeroPHP\Models\Accounting\Accounts;
use ZipStream\File;
use App\Models\User;
use App\Helpers\EmailLogs;
use App\Http\Controllers\Xero\XeroController;
use App\Models\Status;


//require public_path('api') . '/vendor/autoload.php';

class AdminDashboardController extends Controller
{

    var $userPrice = 0;

    function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:boat-admin', ['only' => ['index', 'BoatAdminPriority', 'print', 'pdf']]);
        $this->middleware('permission:admin-dashboard', ['only' => ['create','createquote','edit', 'update', 'EditReceivedFrom']]);
    }


    /**
     * Display a listing of the resource.
     *
     * @return Renderable
     */
    public function index(Request $request)
    {

        // 1. Get Years (Descending Order)
        $years = BoatYears::groupBy('year')->orderBy('year', 'desc')->get(['year', 'id']);

        // 2. Get Unique Boat Models
        $models = BoatModels::groupBy('name')->get(['name', 'id']);

        // 3. Get All Users (excluding current user, and soft-deleted ones)
        $allUsers = User::with('roles')->select('id', 'name', 'email')
                        ->where('id', '!=', Auth::id())
                        ->where('delete_status', 0)
                        ->get();

        // 4. Initialize dealer list based on user mapping
        $assignedDealers = DB::table('users_dealer_mapping')
                             ->where('user_id', Auth::id())
                             ->first();

        $dealerList = json_decode(optional($assignedDealers)->dealers, true) ?? [];

        // 5. Filter relevant users for current user
        $usersdealer = [];
        foreach ($allUsers as $user) {
            $role = $user->roles[0]->name ?? '';

            if (Auth::user()->hasRole(['SuperAdmin', 'master'])) {
                $usersdealer[] = $user;
            } elseif (in_array($user->id, $dealerList)) {
                $usersdealer[] = $user;
            }
        }

        // 6. Boats based on role
        if (Auth::user()->hasRole(['SuperAdmin', 'master'])) {
            $boats = BoatModule::select('id', 'name')->get();
        } else {
            $userBoats = json_decode(Auth::user()->boats, true) ?? [];
            $boats = BoatModule::whereIn('id', $userBoats)->select('id', 'name')->get();
        }

        // 7. Handle Hidden Columns
        $defaultHidden = [18, 19, 20, 21, 22, 23, 24, 25, 26, 27, 28, 45, 46, 47, 48];

        $pref = DB::table('column_hidden')
                  ->where('user_id', Auth::id())
                  ->where('type', 'admindashboard')
                  ->value('column_selected');

        if ($pref) {
            $hidden_column = array_map('intval', explode(',', $pref));
        } else {
            $record = ColumnDefaultSelection::where('type', 'admindashboard')->first();
            $hidden_column = (isset($record) && is_array($record->selected_columns))
                ? array_map('intval', $record->selected_columns)
                : $defaultHidden;
        }


        // 8. Column Width Configuration
        $columnwidth = DB::table('column_dashboard')
                         ->where('user_id', Auth::id())
                         ->where('type', 'admindashboard')
                         ->value('data') ?? '';


        $productStatuses = Status::where('type', 'product')
                                 ->where('is_active', 1)
                                 ->orderBy('sort_order')
                                 ->pluck('label');


        // 9. Load the view with all required data
        return view('admindashboard::index', compact(
            'boats',
            'years',
            'models',
            'usersdealer',
            'hidden_column',
            'columnwidth','productStatuses'
        ));
    }

    public function IndexCopy(Request $request)
    {
        // 1. Get Years (Descending Order)
        $years = BoatYears::groupBy('year')->orderBy('year', 'desc')->get(['year', 'id']);

        // 2. Get Unique Boat Models
        $models = BoatModels::groupBy('name')->get(['name', 'id']);

        // 3. Get All Users (excluding current user, and soft-deleted ones)
        $allUsers = User::with('roles')->select('id', 'name', 'email')
                        ->where('id', '!=', Auth::id())
                        ->where('delete_status', 0)
                        ->get();

        // 4. Initialize dealer list based on user mapping
        $assignedDealers = DB::table('users_dealer_mapping')
                             ->where('user_id', Auth::id())
                             ->first();

        $dealerList = json_decode(optional($assignedDealers)->dealers, true) ?? [];

        // 5. Filter relevant users for current user
        $usersdealer = [];
        foreach ($allUsers as $user) {
            $role = $user->roles[0]->name ?? '';

            if (Auth::user()->hasRole(['SuperAdmin', 'master'])) {
                $usersdealer[] = $user;
            } elseif (in_array($user->id, $dealerList)) {
                $usersdealer[] = $user;
            }
        }

        // 6. Boats based on role
        if (Auth::user()->hasRole(['SuperAdmin', 'master'])) {
            $boats = BoatModule::select('id', 'name')->get();
        } else {
            $userBoats = json_decode(Auth::user()->boats, true) ?? [];
            $boats = BoatModule::whereIn('id', $userBoats)->select('id', 'name')->get();
        }

        // 7. Handle Hidden Columns
        $defaultHidden = [18, 19, 20, 21, 22, 23, 24, 25, 26, 27, 28, 45, 46, 47, 48];

        $pref = DB::table('column_hidden')
                  ->where('user_id', Auth::id())
                  ->where('type', 'admindashboard')
                  ->value('column_selected');

        if ($pref) {
            $hidden_column = array_map('intval', explode(',', $pref));
        } else {
            $record = ColumnDefaultSelection::where('type', 'admindashboard')->first();
            $hidden_column = is_array($record?->selected_columns)
                ? array_map('intval', $record->selected_columns)
                : $defaultHidden;
        }

        // 8. Column Width Configuration
        $columnwidth = DB::table('column_dashboard')
                         ->where('user_id', Auth::id())
                         ->where('type', 'admindashboard')
                         ->value('data') ?? '';

        // 9. Load the view with all required data
        return view('admindashboard::indexcopy', compact(
            'boats',
            'years',
            'models',
            'usersdealer',
            'hidden_column',
            'columnwidth'
        ));
    }


    public function quoteindex(Request $request)
    {


        $authUser = Auth::user();

// 1. Boats
        if ($authUser->hasRole('SuperAdmin') || $authUser->hasRole('master')) {
            $boats = BoatModule::get(['name', 'id']);
        } else {
            $adminBoatIds = json_decode($authUser->boats ?? '[]', true);
            $boats = BoatModule::whereIn('id', $adminBoatIds)->get();
        }

// 2. Years & Models
        $years = BoatYears::select('year', 'id')->groupBy('year')->orderBy('year', 'desc')->get();
        $models = BoatModels::select('name', 'id')->groupBy('name')->get();

// 3. Users Dealer Filtering
        $usersdealer = [];

        $allUsers = User::with('roles')
                        ->select('id', 'name', 'email')
                        ->where('id', '!=', $authUser->id)
                        ->where('delete_status', 0)
                        ->get();

        $assignedDealers = DB::table('users_dealer_mapping')
                             ->where('user_id', $authUser->id)
                             ->value('dealers');

        $dealerList = json_decode($assignedDealers ?? '[]', true);

        foreach ($allUsers as $user) {
            $roleName = optional($user->roles->first())->name;

            if (in_array(strtolower($roleName), ['superadmin', 'admin', 'master'])) {
                continue;
            }

            // Add if in dealer list OR user is SuperAdmin/master
            if (
                (is_array($dealerList) && in_array($user->id, $dealerList)) ||
                $authUser->hasRole('SuperAdmin') || $authUser->hasRole('master')
            ) {
                $usersdealer[] = $user;
            }
        }

// 4. Product Name
        $product_name = $this->getproductname();

// 5. Return View
        return view('admindashboard::quoteindex', compact('boats', 'years', 'models', 'usersdealer', 'product_name'));

    }

    public function BoatAdminPriority()
    {
        //$users = \Illuminate\Foundation\Auth\User::get(["name", "id", "email"])->where('id', '!=', Auth::id());
        // $users = \Illuminate\Foundation\Auth\User::where('delete_status', '=', 0)->get(["name", "id", "email"]);
        $product_name = $this->getproductname();
        // return view('admindashboard::priority', compact('users','product_name'));
        // $users = \Illuminate\Foundation\Auth\User::where('delete_status', '=', 0)->get(["name", "id", "email"]);

        $usersdealer = [];
        $allUsers = User::with('roles')->select('id', 'name', 'email')
                        ->where('id', '!=', Auth::id())->where('delete_status', '=', 0)
                        ->get();
        $assigned_dealers = DB::table('users_dealer_mapping')->select('*')->where('user_id', '=', Auth::id())->first();
        $dealer_list = json_decode(@$assigned_dealers->dealers);
        if ($dealer_list) {

        } else {
            $dealer_list = array();
        }
        foreach ($allUsers as $user) {

            $type = @$user[ 'roles' ][ 0 ][ 'name' ];
            if ($type == 'SuperAdmin' or $type == 'Admin' or $type == 'admin' or $type == 'master') {
                continue;
            }
            if (isset($dealer_list) && is_array($dealer_list) && in_array($user->id, $dealer_list)) {
                $usersdealer[] = $user;
            }
            if (Auth::user()->hasRole('SuperAdmin') || Auth::user()->hasRole('master')) {
                $usersdealer[] = $user;
            }
        }

        return view('admindashboard::priority', compact('usersdealer', 'product_name'));

    }

    public function BoatPriorityData(Request $request)
    {

        if ($request->ajax()) {

            if (Auth::user()->hasRole('SuperAdmin') || Auth::user()->hasRole('master')) {
                $boatorders = DB::table('boat_order')
                                ->select('order_id', 'dc_id', 'invoice', 'mfg_status', 'mfg', 'year', 'model',
                                    'model_id',
                                    'color', 'engine', 'user_id', 'unique_id')
                                ->where('user_id', $request->user_id)
                                ->where('boat_order.delete_status', 0)
                                ->where(function ($query) {
                                    $query->where('mfg_status', 'Ordered')
                                        //   ->orWhere('mfg_status', 'Production')
                                        //    ->orWhere('mfg_status', 'PreProduction (C)')
                                          ->orWhere('mfg_status', 'Ordered (A)');
                                    //    ->orWhere('mfg_status', 'PreProduction')
                                    //   ->orWhere('mfg_status', 'Shipped');
                                })
                                ->orderBy('priority', 'ASC')->get();

            } else {


                $authuser = Auth::user();
                $adminboats = $authuser->boats;
                $admindata = json_decode($adminboats, true) ?? []; // Decode JSON (or set empty array)
                $boatsname = BoatModule::wherein('id', $admindata)->pluck('name')->all();

                $boatorders = DB::table('boat_order')
                                ->select('order_id', 'dc_id', 'invoice', 'mfg_status', 'mfg', 'year', 'model',
                                    'model_id',
                                    'color', 'engine', 'user_id', 'unique_id')
                                ->where('user_id', $request->user_id)
                                ->wherein('boat_order.mfg', $boatsname)
                                ->where('boat_order.delete_status', 0)
                                ->where(function ($query) {
                                    $query->where('mfg_status', 'Ordered')
                                        //   ->orWhere('mfg_status', 'Production')
                                        //    ->orWhere('mfg_status', 'PreProduction (C)')
                                          ->orWhere('mfg_status', 'Ordered (A)');
                                    //    ->orWhere('mfg_status', 'PreProduction')
                                    //   ->orWhere('mfg_status', 'Shipped');
                                })
                                ->orderBy('priority', 'ASC')->get();

            }
            $toappend = "";

            $i = 1;
            foreach ($boatorders as $boat) {
                $toappend .= '<tr class="row1" data-id="' . $boat->order_id . '">
                                    <td class="pl-3"><i class="fas fa-sort" title="Drag To Reorder"></i></td>
                                    <td class="srno">' . $i . '</td>
                                    <td>' . $boat->order_id . '</td>
                                    <td>' . $boat->dc_id . '</td>
                                    <td>' . $boat->invoice . '</td>
                                    <td>' . $boat->mfg_status . '</td>
                                    <td>' . $boat->mfg . '</td>
                                    <td>' . $boat->year . '</td>
                                    <td>' . $boat->model . '</td>
                                    <td>' . $boat->color . '</td>
                                    <td>' . $boat->unique_id . '</td>
                                     <td>' . $boat->engine . '</td>
                                       </tr>';
                $i++;
            }

            return response()->json($toappend);
        }


    }

    public function Search(Request $request)
    {

        /*$data = DB::table('boat_order')->orderBy('updated_at', 'DESC')
                  ->get();*/
        if ($request->ajax()) {

            /*  $data = DB::table('boat_order')
                        ->join('users', 'boat_order.user_id', '=', 'users.id')
                        ->select('boat_order.*', 'users.email')
                        ->orderBy('boat_order.updated_at', 'DESC');*/

            $assigned_dealers = DB::table('users_dealer_mapping')->select('*')->where('user_id', '=',
                Auth::id())->first();
            $dealer_list = json_decode(@$assigned_dealers->dealers);
            if ($dealer_list) {

            } else {
                $dealer_list = array();
            }
            if (Auth::user()->hasRole('SuperAdmin') || Auth::user()->hasRole('master')) {


                $data = DB::table('boat_order')
                          ->leftJoin('boat_order_schedule', 'boat_order.order_id', '=', 'boat_order_schedule.order_id')
                          ->leftJoin('users', 'boat_order.user_id', '=', 'users.id')
                          ->leftJoin('boat_invoice_admin_area', 'boat_invoice_admin_area.order_id', '=',
                              'boat_order.order_id')
                          ->leftJoin('invoices', 'boat_order.order_id', '=', 'invoices.order_id')
                          ->leftJoin('statuses', 'boat_order.mfg_status', '=', 'statuses.label')
                          ->select('boat_order.order_id', 'users.email', 'boat_order_schedule.freight',
                              'boat_order_schedule.freight_service', 'boat_order_schedule.loading_port',
                              'boat_order_schedule.discharge_port', 'boat_order_schedule.vessel',
                              'boat_order_schedule.cutoff_date', 'boat_order_schedule.shipment_date',
                              'boat_order_schedule.arrival_date', 'boat_order_schedule.bolnumber',
                              'boat_order_schedule.planned_post_prod',
                              'mfg_supplier_invoice', 'mfg_supplier_remittance_1', 'mfg_supplier_remittance',
                              'dealer_boat_invoice', 'dealer_remittance_1', 'dealer_remittance', 'sea_freight_invoice',
                              'sea_freight_remittance', 'sea_freight', 'shipping_history', 'invoices.exchange_rate',
                              'invoices.master_dealer_price', 'statuses.color_code as status_color', 'boat_order.dc_id',
                              'boat_order.invoice', 'boat_order.mfg_status', 'boat_order.mfg', 'boat_order.year',
                              'boat_order.model', 'boat_order.color', 'boat_order.engine', 'boat_order.unique_id',
                              'boat_order.engine_no', 'boat_order.hull_id', 'boat_order.trailer_id',
                              'boat_order.ordered_by', 'boat_order.req_ship', 'boat_order.planned_pre_prod',
                              'boat_order.est_ship', 'boat_order.mfg_no', 'boat_order.date_delivered',
                              'boat_order.user_id',
                              'boat_order.model_id', 'boat_order.po', 'boat_order.total_amount', 'boat_order.status',
                              'boat_order.delete_status', 'boat_order.priority', 'boat_order.market_price',
                              'boat_order.market_notes', 'boat_order.updated_at', 'users.parent_company')
                    //->where('boat_order.delete_status', 0)
                          ->orderBy('boat_order.updated_at', 'DESC')->groupBy('boat_order.order_id');
            } else {

                $authuser = Auth::user();
                $adminboats = $authuser->boats;
                $admindata = json_decode($adminboats, true) ?? []; // Decode JSON (or set empty array)
                $boatsname = BoatModule::wherein('id', $admindata)->pluck('name')->all();

                $data = DB::table('boat_order')
                          ->leftJoin('boat_order_schedule', 'boat_order.order_id', '=', 'boat_order_schedule.order_id')
                          ->leftJoin('users', 'boat_order.user_id', '=', 'users.id')
                          ->leftJoin('boat_invoice_admin_area', 'boat_invoice_admin_area.order_id', '=',
                              'boat_order.order_id')
                          ->leftJoin('invoices', 'boat_order.order_id', '=', 'invoices.order_id')
                          ->leftJoin('statuses', 'boat_order.mfg_status', '=', 'statuses.label')
                          ->select('boat_order.order_id', 'users.email', 'boat_order_schedule.freight',
                              'boat_order_schedule.freight_service', 'boat_order_schedule.loading_port',
                              'boat_order_schedule.discharge_port', 'boat_order_schedule.vessel',
                              'boat_order_schedule.cutoff_date', 'boat_order_schedule.shipment_date',
                              'boat_order_schedule.arrival_date', 'boat_order_schedule.bolnumber',
                              'boat_order_schedule.planned_post_prod',
                              'mfg_supplier_invoice', 'mfg_supplier_remittance_1', 'mfg_supplier_remittance',
                              'dealer_boat_invoice', 'dealer_remittance_1', 'dealer_remittance', 'sea_freight_invoice',
                              'sea_freight_remittance', 'sea_freight', 'shipping_history', 'invoices.exchange_rate',
                              'invoices.master_dealer_price', 'statuses.color_code as status_color', 'boat_order.dc_id',
                              'boat_order.invoice', 'boat_order.mfg_status', 'boat_order.mfg', 'boat_order.year',
                              'boat_order.model', 'boat_order.color', 'boat_order.engine', 'boat_order.unique_id',
                              'boat_order.engine_no', 'boat_order.hull_id', 'boat_order.trailer_id',
                              'boat_order.ordered_by', 'boat_order.req_ship', 'boat_order.planned_pre_prod',
                              'boat_order.est_ship', 'boat_order.mfg_no', 'boat_order.date_delivered',
                              'boat_order.user_id',
                              'boat_order.model_id', 'boat_order.po', 'boat_order.total_amount', 'boat_order.status',
                              'boat_order.delete_status', 'boat_order.priority', 'boat_order.market_price',
                              'boat_order.market_notes', 'boat_order.updated_at', 'users.parent_company')
                    //->where('boat_order.delete_status', 0)
                          ->wherein('boat_order.user_id', $dealer_list)
                          ->wherein('boat_order.mfg', $boatsname)
                          ->orderBy('boat_order.updated_at', 'DESC')->groupBy('boat_order.order_id');


            }


            /*   $data = DB::select("select `boat_order`.*, `users`.`email`, `boat_order_schedule`.`freight`, `boat_order_schedule`.`freight_service`, `boat_order_schedule`.`loading_port`, `boat_order_schedule`.`discharge_port`, `boat_order_schedule`.`vessel`, `boat_order_schedule`.`cutoff_date`, `boat_order_schedule`.`shipment_date`, `boat_order_schedule`.`arrival_date`, `boat_order_schedule`.`bolnumber` from `boat_order` left join `boat_order_schedule` on `boat_order`.`order_id` = `boat_order_schedule`.`order_id` left join `users` on `boat_order`.`user_id` = `users`.`id` where `boat_order`.`delete_status` = 0 order by `boat_order`.`updated_at` desc");*/


            return Datatables::of($data)
                             ->addIndexColumn()
                             ->setRowId(function ($row) {
                                 $id = "ordertrans" . $row->order_id;

                                 return $id;
                             })
                             ->filter(function ($query) use ($request) {
                                 if ( !empty($request->get('search'))) {
                                     $query->orwhere('boat_order.unique_id', 'like', "%{$request->get('search')}%");
                                     $query->orwhere('boat_order.order_id', 'like', "%{$request->get('search')}%");
                                     $query->orwhere('boat_order.invoice', 'like', "%{$request->get('search')}%");
                                     $query->orwhere('boat_order.dc_id', 'like', "%{$request->get('search')}%");
                                     $query->orwhere('boat_order.engine_no', 'like', "%{$request->get('search')}%");
                                     $query->orwhere('boat_order.hull_id', 'like', "%{$request->get('search')}%");
                                     $query->orwhere('boat_order.trailer_id', 'like', "%{$request->get('search')}%");
                                     $query->orwhere('boat_order.total_amount', 'like', "%{$request->get('search')}%");
                                     $query->orwhere('boat_order.model', 'like',
                                         "%{$request->get('search')}%");
                                     $query->orwhere('users.email', 'like', "%{$request->get('search')}%");
                                     $query->orwhere('boat_order_schedule.vessel', 'like',
                                         "%{$request->get('search')}%");
                                     $query->orwhere('boat_order_schedule.freight', 'like',
                                         "%{$request->get('search')}%");
                                     $query->orwhere('boat_order_schedule.freight_service', 'like',
                                         "%{$request->get('search')}%");
                                     $query->orwhere('boat_order_schedule.loading_port', 'like',
                                         "%{$request->get('search')}%");
                                     $query->orwhere('boat_order_schedule.discharge_port', 'like',
                                         "%{$request->get('search')}%");
                                     $query->orwhere('boat_order_schedule.cutoff_date', 'like',
                                         "%{$request->get('search')}%");
                                     $query->orwhere('boat_order_schedule.shipment_date', 'like',
                                         "%{$request->get('search')}%");
                                     $query->orwhere('boat_order_schedule.arrival_date', 'like',
                                         "%{$request->get('search')}%");
                                     $query->orwhere('boat_order_schedule.bolnumber', 'like',
                                         "%{$request->get('search')}%");
                                     $query->orwhere('boat_order_schedule.planned_post_prod', 'like',
                                         "%{$request->get('search')}%");

                                 }

                             })
                /*->addColumn('deposit_paid', function ($row) {
                    $deposit_paid = DB::table("payment_transactions")->select('amount')
                                      ->where('invoice_id', $row->invoice)
                                      ->get()->sum("amount");

                    return $deposit_paid;
                })*/

                             ->editColumn('total_amount', function ($row) {

                    return $row->total_amount;
                    $boatname = $row->mfg;

                    $percentage = DB::table('users')->select('*')->where('id', $row->user_id)->first();
                    $per = 0;
                    if (stripos($boatname, 'tige') !== false) {

                        $per = @$percentage->tigeboat_percentage;
                    }
                    if (stripos($boatname, 'supra') !== false) {

                        $per = @$percentage->supraboat_percentage;
                    }
                    if (stripos($boatname, 'moomba') !== false) {

                        $per = @$percentage->moombaboat_percentage;
                    }
                    if (stripos($boatname, 'atx') !== false) {

                        $per = @$percentage->atxboat_percentage;
                    }
                    if (stripos($boatname, 'barletta') !== false) {

                        $per = @$percentage->barlettaboat_percentage;
                    }

                    $user_id = $row->user_id;

                    $permisson = DB::select("SELECT P.name AS PermissionName FROM model_has_roles ur INNER JOIN roles R on ur.role_id = R.id INNER JOIN role_has_permissions rp on R.id = rp.role_id INNER JOIN permissions P on rp.Permission_id = P.id WHERE ur.model_id = $user_id and (P.name = 'retail-price' or P.name = 'dealer-price');");


                    $user_permission = @$permisson[ 0 ]->PermissionName;

                    if ($user_permission == "retail-price") {

                        $field_name = "retail_price";
                        $baseFieldName = "retail_price";

                    } elseif ($user_permission == "dealer-price") {

                        $field_name = "dealer_cost";
                        $baseFieldName = "dealer_price";
                    } else {

                        $field_name = "";
                    }
                    $childproduct = DB::table('boat_order_child_product_trailer_option')
                                      ->select('*')
                                      ->where('order_id', $row->order_id)
                                      ->first();
                    $additems = DB::table("invoice_items")->where('order_id',
                        $row->order_id)->get()->sum("amount");

                    if (@$row->master_dealer_price > 0) {

                        $master_total = $row->master_dealer_price + $additems;
                        $nomaster = 0;
                    } else {

                        $master_total = $row->total_amount + $additems;
                        $nomaster = 1;
                    }

                    if ($row->exchange_rate > 0) {
                        $aud_con = ($master_total / $row->exchange_rate);
                        $aud_gst = ($master_total / $row->exchange_rate) * 0.1;

                        $aud_final = $aud_gst + $aud_con;

                        return number_format((float)$aud_final, 2, '.', '');

                    }


                    if ($childproduct != "" && $field_name != "" && $nomaster == 1) {
                        $priceDB = DB::table('boat_models_options_specifications')
                                     ->select($field_name, 'model_options_id', 'description')->where('id',
                                $childproduct->child_model_options_id)->get()->first();
                        if ($per >= 0) {

                            $priceDBpercent = ($per / 100) * $priceDB->$field_name;

                            $newprice = (float)($priceDB->$field_name + $priceDBpercent);

                        }

                        $childtrailersselecteds = json_decode($childproduct->data);

                        $basedealerchildprice = $childtrailersselecteds[ 0 ]->base_price_dealer;
                        $baseretailchildprice = $childtrailersselecteds[ 0 ]->base_price_retail;

                        $totalamount = $master_total - $basedealerchildprice;
                        $final = $totalamount + $childproduct->total_amount;
                        // $totalamount = $master_total - $newprice;
                        // $final = $totalamount + $childproduct->total_amount;

                        return number_format((float)$final, 2, '.', '');
                        //  return $final;
                    } else {

                        return number_format((float)$master_total, 2, '.', '');
                        //  return $row->total_amount;
                    }

                })
                             ->addColumn('action', function ($row) {


                                 if ($row->delete_status == 1) {
                                     $user = Auth::user();

                                     $btn = '';

                                     $btn .= '<a onclick="restore(' . $row->order_id . ');" id="" title="Restore" href="javascript:;">
                                            <i title="Restore" class="fas fa-trash-restore"></i>
                                            </a>';
                                     if ($user->hasPermissionTo('boat-order-delete-superadmin')) {
                                         $btn .= '<a onclick="deleteOrder(' . $row->order_id . ');" id="deleteOrder" title="Delete Order" href="javascript:;">
                                                <i title="Delete Order" style="color: red;" class="fas fa-trash"></i>
                                                </a>';
                                     }

                                     return $btn;
                                 } else {
                                     $btn = '<a title="Print" href="/admindashboard/' . $row->order_id . '/print?target=print"><i class="fas fa-print"></i></a><a title="Delete Order" href="#"><i title="Delete Order" style="color: red;text-align: center;display: block;"
                                           class="fas fa-trash" type="submit" value="Delete"
                                           id="delorder_' . $row->order_id . '"></i></a>';

                                     return $btn;
                                 }
                             })
                             ->addColumn('order_id', function ($row) {

                                 $btn2 = '<a  title="Edit Order"  href="/admindashboard/' . $row->order_id . '/edit">BO' . $row->order_id . '</a>';

                                 return $btn2;
                             })
                             ->addColumn('balance_amount', function ($row) {

                                 return "";
                                 $boatname = $row->mfg;

                                 $percentage = DB::table('users')->select('*')->where('id', $row->user_id)->first();
                                 $per = 0;
                                 if (stripos($boatname, 'tige') !== false) {

                                     $per = @$percentage->tigeboat_percentage;
                                 }
                                 if (stripos($boatname, 'supra') !== false) {

                                     $per = @$percentage->supraboat_percentage;
                                 }
                                 if (stripos($boatname, 'moomba') !== false) {

                                     $per = @$percentage->moombaboat_percentage;
                                 }
                                 if (stripos($boatname, 'atx') !== false) {

                                     $per = @$percentage->atxboat_percentage;
                                 }
                                 if (stripos($boatname, 'barletta') !== false) {

                                     $per = @$percentage->barlettaboat_percentage;
                                 }

                                 $user_id = $row->user_id;
                                 $permisson = DB::select("SELECT P.name AS PermissionName FROM model_has_roles ur INNER JOIN roles R on ur.role_id = R.id INNER JOIN role_has_permissions rp on R.id = rp.role_id INNER JOIN permissions P on rp.Permission_id = P.id WHERE ur.model_id = $user_id and (P.name = 'retail-price' or P.name = 'dealer-price');");


                                 $user_permission = @$permisson[ 0 ]->PermissionName;

                                 if ($user_permission == "retail-price") {

                                     $field_name = "retail_price";
                                     $baseFieldName = "retail_price";

                                 } elseif ($user_permission == "dealer-price") {

                                     $field_name = "dealer_cost";
                                     $baseFieldName = "dealer_price";
                                 } else {

                                     $field_name = "";
                                 }

                                 if ($row->exchange_rate > 0) {

                                     $currency = "aud";
                                 } else {
                                     $currency = "usd";
                                 }

                                 $additems = DB::table("invoice_items")->where('order_id',
                                     $row->order_id)->get()->sum("amount");
                                 if (@$row->master_dealer_price > 0) {

                                     $master_total = $row->master_dealer_price + $additems;
                                     $nomaster = 0;
                                 } else {

                                     $master_total = $row->total_amount + $additems;
                                     $nomaster = 1;
                                 }


                                 $childproduct = DB::table('boat_order_child_product_trailer_option')
                                                   ->select('*')
                                                   ->where('order_id', $row->order_id)
                                                   ->first();

                                 //$row->total_amount  =  $row->total_amount  + $additems;
                                 $transactions = DB::table("payment_transactions")->where('invoice_id',
                                     $row->invoice)->where('currency', $currency)->get()->sum("amount");
                                 $refund = DB::table("refund_transactions")->where('order_id',
                                     $row->order_id)->where('currency', $currency)->get()->sum("amount");

                                 if ($row->exchange_rate > 0) {
                                     $aud_diposit = $transactions - $refund;
                                     $aud_con = ($master_total / $row->exchange_rate);
                                     $aud_gst = ($master_total / $row->exchange_rate) * 0.1;
                                     $balance_amount = $aud_con + $aud_gst - $aud_diposit;

                                     return number_format((float)$balance_amount, 2, '.', '');
                                 }

                                 if ($childproduct != "" && $field_name != "" && $nomaster == 1) {
                                     $priceDB = DB::table('boat_models_options_specifications')
                                                  ->select($field_name, 'model_options_id', 'description')->where('id',
                                             $childproduct->child_model_options_id)->get()->first();
                                     if ($per >= 0) {

                                         $priceDBpercent = ($per / 100) * $priceDB->$field_name;

                                         $newprice = (float)($priceDB->$field_name + $priceDBpercent);

                                     }
                                     // $totalamount = $master_total - $newprice;
                                     //     $balance_amount = $totalamount + $childproduct->total_amount - $transactions + $refund;

                                     $childtrailersselecteds = json_decode($childproduct->data);

                                     $basedealerchildprice = $childtrailersselecteds[ 0 ]->base_price_dealer;
                                     $baseretailchildprice = $childtrailersselecteds[ 0 ]->base_price_retail;


                                     $totalamount = $master_total - $basedealerchildprice;
                                     $balance_amount = $totalamount + $childproduct->total_amount;

                                     $balance_amount = $balance_amount - $transactions + $refund;

                                     return number_format((float)$balance_amount, 2, '.', '');


                                 } else {

                                     $balance_amount = $master_total - $transactions + $refund;

                                     return number_format((float)$balance_amount, 2, '.', '');

                                 }


                                 //return $balance_amount;

                             })
                             ->addColumn('invoice_reference', function ($row) {
                                 $query = DB::table('invoices')->select('id', 'invoice_reference')
                                            ->where([
                                                'order_id' => $row->order_id,
                                                'user_id'  => $row->user_id
                                            ])->first();

                                 return @$query->invoice_reference == null ? '' : @$query->invoice_reference;
                             })
                             ->addColumn('deposit_paid', function ($row) {

                                 if ($row->exchange_rate > 0) {

                                     $currency = "aud";
                                 } else {
                                     $currency = "usd";
                                 }

                                 $transactions = DB::table("payment_transactions")->select('amount')
                                                   ->where('invoice_id', $row->invoice)
                                                   ->where('currency', $currency)
                                                   ->get()->sum("amount");

                                 $refunctransactions = DB::table("refund_transactions")->select('amount')
                                                         ->where('invoice_id', $row->invoice)
                                                         ->where('currency', $currency)
                                                         ->get()->sum("amount");

                                 $deposit_paid = $transactions - $refunctransactions;

                                 return number_format((float)$deposit_paid, 2, '.', '');
                                 //return $deposit_paid;
                             })
                             ->addColumn('interested', function ($row) {

                                 $interseredcount = DB::table('marketplace_interested')->where('marketplace_interested.order_id',
                                     $row->order_id)->count();

                                 return $interseredcount;
                             })
                             ->addColumn('in_marketplace', function ($row) {

                                 $inmarket = DB::table('marketplace')->where('marketplace.order_id',
                                     $row->order_id)->count();

                                 return $inmarket;
                             })
                             ->addColumn('boat_notes', function ($row) {

                                 $adminnotes = DB::table('admin_notes')->select('notes')->where('order_id',
                                     $row->order_id)->where('type', 'boat')->get()->toArray();
                                 $generalnotes = DB::table('boat_notes')->select('notes')->where('order_id',
                                     $row->order_id)->where('type', 'boat')->get()->toArray();

                                 $notes = "";
                                 if (count($adminnotes) > 0) {

                                     foreach ($adminnotes as $adminnote) {

                                         $notes .= $adminnote->notes . " ";
                                     }
                                 }
                                 if (count($generalnotes) > 0) {

                                     foreach ($generalnotes as $generalnote) {

                                         $notes .= $generalnote->notes . " ";
                                     }
                                 }


                                 return $notes;

                             })->addColumn('parents', function ($row) {

                    if ($row->parent_company > 0) {
                        $use = $row->email . ",";
                        $childusers = DB::table('users')->select('email')->where('id',
                            $row->parent_company)->get()->toArray();

                        if (count($childusers) > 0) {

                            foreach ($childusers as $childuser) {

                                $use .= $childuser->email . ",";
                            }
                        }


                        return $use;
                    } else {

                        return $row->email;
                    }

                })
                             ->rawColumns(['action', 'order_id'])
                             ->make(true);


            //return json_encode($data);
            // return view('admindashboard::index');
        }
    }

    public function QuoteSearch(Request $request)
    {

        /*$data = DB::table('boat_order')->orderBy('updated_at', 'DESC')
                  ->get();*/
        if ($request->ajax()) {

            /*  $data = DB::table('boat_order')
                        ->join('users', 'boat_order.user_id', '=', 'users.id')
                        ->select('boat_order.*', 'users.email')
                        ->orderBy('boat_order.updated_at', 'DESC');*/

            $assigned_dealers = DB::table('users_dealer_mapping')->select('*')->where('user_id', '=',
                Auth::id())->first();
            $dealer_list = json_decode(@$assigned_dealers->dealers);
            if ($dealer_list) {

            } else {
                $dealer_list = array();
            }
            if (Auth::user()->hasRole('SuperAdmin') || Auth::user()->hasRole('master')) {

                $data = DB::table('boat_quote')
                          ->leftJoin('users', 'boat_quote.user_id', '=', 'users.id')
                          ->leftJoin('quote_invoices', 'boat_quote.order_id', '=', 'quote_invoices.order_id')
                          ->select('boat_quote.*', 'users.email', 'quote_invoices.exchange_rate',
                              'quote_invoices.master_dealer_price')
                    // ->where('boat_quote.delete_status', 0)
                          ->orderBy('boat_quote.updated_at', 'DESC');
            } else {

                $authuser = Auth::user();
                $adminboats = $authuser->boats;
                $admindata = json_decode($adminboats, true) ?? []; // Decode JSON (or set empty array)
                $boatsname = BoatModule::wherein('id', $admindata)->pluck('name')->all();
                $data = DB::table('boat_quote')
                          ->leftJoin('users', 'boat_quote.user_id', '=', 'users.id')
                          ->leftJoin('quote_invoices', 'boat_quote.order_id', '=', 'quote_invoices.order_id')
                          ->select('boat_quote.*', 'users.email', 'quote_invoices.exchange_rate',
                              'quote_invoices.master_dealer_price')
                          ->whereIn('boat_quote.user_id', $dealer_list)
                          ->whereIn('boat_order.mfg', $boatsname)
                          ->orderBy('boat_quote.updated_at', 'DESC');
            }


            return Datatables::of($data)
                             ->addIndexColumn()
                             ->setRowId(function ($row) {
                                 $id = "ordertrans" . $row->order_id;

                                 return $id;
                             })
                             ->filter(function ($query) use ($request) {
                                 if ( !empty($request->get('search'))) {
                                     $query->orwhere('boat_quote.unique_id', 'like', "%{$request->get('search')}%");
                                     $query->orwhere('boat_quote.order_id', 'like', "%{$request->get('search')}%");
                                     $query->orwhere('boat_quote.invoice', 'like', "%{$request->get('search')}%");
                                     $query->orwhere('boat_quote.dc_id', 'like', "%{$request->get('search')}%");
                                     $query->orwhere('boat_quote.engine_no', 'like', "%{$request->get('search')}%");
                                     $query->orwhere('boat_quote.hull_id', 'like', "%{$request->get('search')}%");
                                     $query->orwhere('boat_quote.trailer_id', 'like', "%{$request->get('search')}%");
                                     $query->orwhere('boat_quote.total_amount', 'like', "%{$request->get('search')}%");
                                     $query->orwhere('boat_quote.model', 'like',
                                         "%{$request->get('search')}%");
                                     $query->orwhere('users.email', 'like', "%{$request->get('search')}%");

                                 }

                             })
                             ->addColumn('status_color', function ($row) {
                                 $colorcodes = DB::table('statuses')->select('*')->where('label',
                                     $row->mfg_status)->where('type','product')->first();

                                 if ($colorcodes) {

                                     return $colorcodes->code;
                                 } else {
                                     return "";
                                 }

                             })
                /*->addColumn('deposit_paid', function ($row) {
                    $deposit_paid = DB::table("payment_transactions")->select('amount')
                                      ->where('invoice_id', $row->invoice)
                                      ->get()->sum("amount");

                    return $deposit_paid;
                })*/

                             ->editColumn('total_amount', function ($row) {

                    $boatname = $row->mfg;

                    $percentage = DB::table('users')->select('*')->where('id', $row->user_id)->first();
                    $per = 0;
                    if (stripos($boatname, 'tige') !== false) {

                        $per = @$percentage->tigeboat_percentage;
                    }
                    if (stripos($boatname, 'supra') !== false) {

                        $per = @$percentage->supraboat_percentage;
                    }
                    if (stripos($boatname, 'moomba') !== false) {

                        $per = @$percentage->moombaboat_percentage;
                    }
                    if (stripos($boatname, 'atx') !== false) {

                        $per = @$percentage->atxboat_percentage;
                    }
                    if (stripos($boatname, 'barletta') !== false) {

                        $per = @$percentage->barlettaboat_percentage;
                    }

                    $user_id = $row->user_id;

                    $permisson = DB::select("SELECT P.name AS PermissionName FROM model_has_roles ur INNER JOIN roles R on ur.role_id = R.id INNER JOIN role_has_permissions rp on R.id = rp.role_id INNER JOIN permissions P on rp.Permission_id = P.id WHERE ur.model_id = $user_id and (P.name = 'retail-price' or P.name = 'dealer-price');");


                    $user_permission = @$permisson[ 0 ]->PermissionName;

                    if ($user_permission == "retail-price") {

                        $field_name = "retail_price";
                        $baseFieldName = "retail_price";

                    } elseif ($user_permission == "dealer-price") {

                        $field_name = "dealer_cost";
                        $baseFieldName = "dealer_price";
                    } else {

                        $field_name = "";
                    }
                    $childproduct = DB::table('boat_quote_child_product_trailer_option')
                                      ->select('*')
                                      ->where('order_id', $row->order_id)
                                      ->first();

                    if (@$row->master_dealer_price > 0) {

                        $master_total = $row->master_dealer_price;
                        $nomaster = 0;
                    } else {

                        $master_total = $row->total_amount;
                        $nomaster = 1;
                    }

                    if ($row->exchange_rate > 0) {
                        $aud_con = ($master_total / $row->exchange_rate);
                        $aud_gst = ($master_total / $row->exchange_rate) * 0.1;

                        $aud_final = $aud_gst + $aud_con;

                        return number_format((float)$aud_final, 2, '.', '');

                    }


                    if ($childproduct != "" && $field_name != "" && $nomaster == 1) {
                        $priceDB = DB::table('boat_models_options_specifications')
                                     ->select($field_name, 'model_options_id', 'description')->where('id',
                                $childproduct->child_model_options_id)->get()->first();
                        if ($per >= 0) {

                            $priceDBpercent = ($per / 100) * $priceDB->$field_name;

                            $newprice = (float)($priceDB->$field_name + $priceDBpercent);

                        }

                        $childtrailersselecteds = json_decode($childproduct->data);

                        $basedealerchildprice = $childtrailersselecteds[ 0 ]->base_price_dealer;
                        $baseretailchildprice = $childtrailersselecteds[ 0 ]->base_price_retail;

                        $totalamount = $master_total - $basedealerchildprice;
                        $final = $totalamount + $childproduct->total_amount;
                        // $totalamount = $master_total - $newprice;
                        // $final = $totalamount + $childproduct->total_amount;

                        return number_format((float)$final, 2, '.', '');
                        //  return $final;
                    } else {

                        return number_format((float)$master_total, 2, '.', '');
                        //  return $row->total_amount;
                    }

                })
                             ->addColumn('action', function ($row) {

                                 $btn = "";
                                 if ($row->delete_status == 1) {

                                     $btn .= '<a onclick="restore(' . $row->order_id . ');" id="" title="Restore" href="javascript:;">
                                            <i title="Restore" class="fas fa-trash-restore"></i>
                                            </a>';
                                 } else {

                                     $btn .= '<a title="Delete Order" href="#"><i title="Delete Order" style="color: red;text-align: center;display: block;"
                                           class="fas fa-trash" type="submit" value="Delete"
                                           id="delorder_' . $row->order_id . '"></i></a>';
                                 }


                                 return $btn;
                             })
                             ->addColumn('order_id', function ($row) {

                                 $btn2 = '<a  title="Edit Order"  href="/admindashboard/' . $row->order_id . '/editquote">QO' . $row->order_id . '</a>';

                                 //  $btn2 = "QO". $row->order_id ;

                                 return $btn2;
                             })
                             ->addColumn('boat_notes', function ($row) {

                                 $adminnotes = DB::table('admin_notes')->select('notes')->where('order_id',
                                     $row->order_id)->where('type', 'quote')->get()->toArray();
                                 $generalnotes = DB::table('boat_notes')->select('notes')->where('order_id',
                                     $row->order_id)->where('type', 'quote')->get()->toArray();

                                 $notes = "";
                                 if (count($adminnotes) > 0) {

                                     foreach ($adminnotes as $adminnote) {

                                         $notes .= $adminnote->notes . " ";
                                     }
                                 }
                                 if (count($generalnotes) > 0) {

                                     foreach ($generalnotes as $generalnote) {

                                         $notes .= $generalnote->notes . " ";
                                     }
                                 }

                                 return $notes;

                             })
                             ->rawColumns(['action', 'order_id'])
                             ->make(true);


            //return json_encode($data);
            // return view('admindashboard::index');
        }
    }

    public function FilterSearch(Request $request)
    {


        if ($request->ajax()) {

            /*  $data = DB::table('boat_order')
                        ->join('users', 'boat_order.user_id', '=', 'users.id')
                        ->select('boat_order.*', 'users.email')
                        ->orderBy('boat_order.updated_at', 'DESC');*/

            $assigned_dealers = DB::table('users_dealer_mapping')->select('*')->where('user_id', '=',
                Auth::id())->first();
            $dealer_list = json_decode(@$assigned_dealers->dealers);
            if ($dealer_list) {

            } else {
                $dealer_list = array();
            }
            if (Auth::user()->hasRole('SuperAdmin') || Auth::user()->hasRole('master')) {

                $data = DB::table('boat_order')
                          ->leftJoin('boat_order_schedule', 'boat_order.order_id', '=', 'boat_order_schedule.order_id')
                          ->leftJoin('users', 'boat_order.user_id', '=', 'users.id')
                          ->leftJoin('invoices', 'boat_order.order_id', '=', 'invoices.order_id')
                          ->select('boat_order.*', 'users.email', 'boat_order_schedule.freight',
                              'boat_order_schedule.freight_service', 'boat_order_schedule.loading_port',
                              'boat_order_schedule.discharge_port', 'boat_order_schedule.vessel',
                              'boat_order_schedule.cutoff_date', 'boat_order_schedule.shipment_date',
                              'boat_order_schedule.arrival_date', 'boat_order_schedule.bolnumber',
                              'boat_order_schedule.planned_post_prod',
                              'invoices.exchange_rate', 'invoices.master_dealer_price')
                          ->where('boat_order.delete_status', 0)
                          ->orderBy('boat_order.updated_at', 'DESC');
            } else {
                $authuser = Auth::user();
                $adminboats = $authuser->boats;
                $admindata = json_decode($adminboats, true) ?? []; // Decode JSON (or set empty array)
                $boatsname = BoatModule::wherein('id', $admindata)->pluck('name')->all();

                $data = DB::table('boat_order')
                          ->leftJoin('boat_order_schedule', 'boat_order.order_id', '=', 'boat_order_schedule.order_id')
                          ->leftJoin('users', 'boat_order.user_id', '=', 'users.id')
                          ->leftJoin('invoices', 'boat_order.order_id', '=', 'invoices.order_id')
                          ->select('boat_order.*', 'users.email', 'boat_order_schedule.freight',
                              'boat_order_schedule.freight_service', 'boat_order_schedule.loading_port',
                              'boat_order_schedule.discharge_port', 'boat_order_schedule.vessel',
                              'boat_order_schedule.cutoff_date', 'boat_order_schedule.shipment_date',
                              'boat_order_schedule.arrival_date', 'boat_order_schedule.bolnumber',
                              'boat_order_schedule.planned_post_prod',
                              'invoices.exchange_rate', 'invoices.master_dealer_price')
                          ->whereIn('boat_order.user_id', $dealer_list)
                          ->wherein('boat_order.mfg', $boatsname)
                          ->where('boat_order.delete_status', 0)
                          ->orderBy('boat_order.updated_at', 'DESC');

            }

            return Datatables::of($data)
                             ->addIndexColumn()
                             ->setRowId(function ($row) {

                                 $id = "ordertrans" . $row->order_id;

                                 return $id;
                             })
                             ->filter(function ($query) use ($request) {
                                 if ($request->has('filter_mfgstatus')) {

                                     $query->where('boat_order.mfg_status', 'like',
                                         "%{$request->get('filter_mfgstatus')}%");

                                 }
                                 if ($request->has('filter_mfg')) {
                                     $query->where('boat_order.mfg', 'like', "%{$request->get('filter_mfg')}%");
                                 }
                                 if ($request->has('filter_year')) {
                                     $query->where('boat_order.year', 'like', "%{$request->get('filter_year')}%");
                                 }
                                 if ($request->has('filter_model')) {
                                     $query->where('boat_order.model', 'like', "%{$request->get('filter_model')}%");
                                 }
                                 if ($request->has('filter_user')) {
                                     $query->where('users.email', 'like', "%{$request->get('filter_user')}%");
                                 }
                             })
                             ->addColumn('status_color', function ($row) {
                                 $colorcodes = DB::table('statuses')->select('*')->where('label',
                                     $row->mfg_status)->where('type','product')->first();
                                 if ($colorcodes) {
                                     return $colorcodes->code;
                                 } else {
                                     return "";
                                 }
                             })
                             ->editColumn('req_ship', function ($row) {
                                 if (preg_match("/[1-9]/", $row->req_ship) && strpos($row->req_ship,
                                         '1970') === false) {
                                     return $row->req_ship = date("Y-m-d", strtotime($row->req_ship));
                                 }
                             })
                             ->editColumn('planned_pre_prod', function ($row) {
                                 if (preg_match("/[1-9]/",
                                         $row->planned_pre_prod) && strpos($row->planned_pre_prod,
                                         '1970') === false) {
                                     return $row->planned_pre_prod = date("Y-m-d", strtotime($row->planned_pre_prod));
                                 }
                             })
                             ->editColumn('planned_post_prod', function ($row) {
                                 if (preg_match("/[1-9]/",
                                         $row->planned_post_prod) && strpos($row->planned_post_prod,
                                         '1970') === false) {
                                     return $row->planned_post_prod = date("Y-m-d", strtotime($row->planned_post_prod));
                                 }
                             })
                             ->editColumn('est_ship', function ($row) {
                                 if (preg_match("/[1-9]/",
                                         $row->est_ship) && strpos($row->est_ship,
                                         '1970') === false) {
                                     return $row->est_ship = date("Y-m-d", strtotime($row->est_ship));
                                 }
                             })
                             ->editColumn('cutoff_date', function ($row) {
                                 if (preg_match("/[1-9]/",
                                         $row->cutoff_date) && strpos($row->cutoff_date,
                                         '1970') === false) {
                                     return $row->cutoff_date = date("Y-m-d", strtotime($row->cutoff_date));
                                 }
                             })
                             ->editColumn('shipment_date', function ($row) {
                                 if (preg_match("/[1-9]/",
                                         $row->shipment_date) && strpos($row->shipment_date,
                                         '1970') === false) {
                                     return $row->shipment_date = date("Y-m-d", strtotime($row->shipment_date));
                                 }
                             })
                             ->editColumn('arrival_date', function ($row) {
                                 if (preg_match("/[1-9]/",
                                         $row->arrival_date) && strpos($row->arrival_date,
                                         '1970') === false) {
                                     return $row->arrival_date = date("Y-m-d", strtotime($row->arrival_date));
                                 }
                             })
                             ->editColumn('total_amount', function ($row) {
                                 $boatname = $row->mfg;

                                 $percentage = DB::table('users')->select('*')->where('id', $row->user_id)->first();
                                 $per = 0;
                                 if (stripos($boatname, 'tige') !== false) {

                                     $per = @$percentage->tigeboat_percentage;
                                 }
                                 if (stripos($boatname, 'supra') !== false) {

                                     $per = @$percentage->supraboat_percentage;
                                 }
                                 if (stripos($boatname, 'moomba') !== false) {

                                     $per = @$percentage->moombaboat_percentage;
                                 }
                                 if (stripos($boatname, 'atx') !== false) {

                                     $per = @$percentage->atxboat_percentage;
                                 }
                                 if (stripos($boatname, 'barletta') !== false) {

                                     $per = @$percentage->barlettaboat_percentage;
                                 }

                                 $user_id = $row->user_id;

                                 $permisson = DB::select("SELECT R.name AS RoleName ,P.id As PermissionID, P.name AS PermissionName FROM model_has_roles ur INNER JOIN roles R on ur.role_id = R.id INNER JOIN role_has_permissions rp on R.id = rp.role_id INNER JOIN permissions P on rp.Permission_id = P.id WHERE ur.model_id = $user_id and (P.name = 'retail-price' or P.name = 'dealer-price');");


                                 $user_permission = @$permisson[ 0 ]->PermissionName;

                                 if ($user_permission == "retail-price") {

                                     $field_name = "retail_price";
                                     $baseFieldName = "retail_price";

                                 } elseif ($user_permission == "dealer-price") {

                                     $field_name = "dealer_cost";
                                     $baseFieldName = "dealer_price";
                                 } else {

                                     $field_name = "";
                                 }
                                 $childproduct = DB::table('boat_order_child_product_trailer_option')
                                                   ->select('*')
                                                   ->where('order_id', $row->order_id)
                                                   ->first();
                                 $additems = DB::table("invoice_items")->where('order_id',
                                     $row->order_id)->get()->sum("amount");

                                 if (@$row->master_dealer_price > 0) {

                                     $master_total = $row->master_dealer_price + $additems;
                                     $nomaster = 0;
                                 } else {

                                     $master_total = $row->total_amount + $additems;
                                     $nomaster = 1;
                                 }

                                 if ($row->exchange_rate > 0) {
                                     $aud_con = ($master_total / $row->exchange_rate);
                                     $aud_gst = ($master_total / $row->exchange_rate) * 0.1;

                                     $aud_final = $aud_gst + $aud_con;

                                     return number_format((float)$aud_final, 2, '.', '');

                                 }


                                 if ($childproduct != "" && $field_name != "" && $nomaster == 1) {
                                     $priceDB = DB::table('boat_models_options_specifications')
                                                  ->select($field_name, 'model_options_id', 'description')->where('id',
                                             $childproduct->child_model_options_id)->get()->first();
                                     if ($per >= 0) {

                                         $priceDBpercent = ($per / 100) * $priceDB->$field_name;

                                         $newprice = (float)($priceDB->$field_name + $priceDBpercent);

                                     }
                                     // $totalamount = $master_total - $newprice;
                                     // $final = $totalamount + $childproduct->total_amount;

                                     $childtrailersselecteds = json_decode($childproduct->data);

                                     $basedealerchildprice = $childtrailersselecteds[ 0 ]->base_price_dealer;
                                     $baseretailchildprice = $childtrailersselecteds[ 0 ]->base_price_retail;

                                     $totalamount = $master_total - $basedealerchildprice;
                                     $final = $totalamount + $childproduct->total_amount;

                                     return number_format((float)$final, 2, '.', '');
                                     //  return $final;
                                 } else {

                                     $master_total = $master_total;

                                     return number_format((float)$master_total, 2, '.', '');
                                     //  return $row->total_amount;
                                 }

                             })
                             ->addColumn('action', function ($row) {

                                 $btn = '<a title="Print" href="/admindashboard/' . $row->order_id . '/print"><i class="fas fa-print"></i></a><i title="Delete Order" style="color: red;text-align: center;display: block;"
                                           class="fas fa-trash" type="submit" value="Delete"
                                           id="delorder_' . $row->order_id . '"></i>';

                                 return $btn;
                             })
                             ->addColumn('order_id', function ($row) {

                                 $btn2 = '<a style="display: block" title="Edit Order"
                                           href="/admindashboard/' . $row->order_id . '/edit">BO' . $row->order_id . '</a>';

                                 return $btn2;
                             })
                             ->addColumn('balance_amount', function ($row) {

                                 $boatname = $row->mfg;

                                 $percentage = DB::table('users')->select('*')->where('id', $row->user_id)->first();
                                 $per = 0;
                                 if (stripos($boatname, 'tige') !== false) {

                                     $per = @$percentage->tigeboat_percentage;
                                 }
                                 if (stripos($boatname, 'supra') !== false) {

                                     $per = @$percentage->supraboat_percentage;
                                 }
                                 if (stripos($boatname, 'moomba') !== false) {

                                     $per = @$percentage->moombaboat_percentage;
                                 }
                                 if (stripos($boatname, 'atx') !== false) {

                                     $per = @$percentage->atxboat_percentage;
                                 }
                                 if (stripos($boatname, 'barletta') !== false) {

                                     $per = @$percentage->barlettaboat_percentage;
                                 }

                                 $user_id = $row->user_id;
                                 $permisson = DB::select("SELECT R.name AS RoleName ,P.id As PermissionID, P.name AS PermissionName FROM model_has_roles ur INNER JOIN roles R on ur.role_id = R.id INNER JOIN role_has_permissions rp on R.id = rp.role_id INNER JOIN permissions P on rp.Permission_id = P.id WHERE ur.model_id = $user_id and (P.name = 'retail-price' or P.name = 'dealer-price');");


                                 $user_permission = @$permisson[ 0 ]->PermissionName;

                                 if ($user_permission == "retail-price") {

                                     $field_name = "retail_price";
                                     $baseFieldName = "retail_price";

                                 } elseif ($user_permission == "dealer-price") {

                                     $field_name = "dealer_cost";
                                     $baseFieldName = "dealer_price";
                                 } else {

                                     $field_name = "";
                                 }

                                 if ($row->exchange_rate > 0) {

                                     $currency = "aud";
                                 } else {
                                     $currency = "usd";
                                 }

                                 $additems = DB::table("invoice_items")->where('order_id',
                                     $row->order_id)->get()->sum("amount");
                                 if (@$row->master_dealer_price > 0) {

                                     $master_total = $row->master_dealer_price + $additems;
                                     $nomaster = 0;
                                 } else {

                                     $master_total = $row->total_amount + $additems;
                                     $nomaster = 1;
                                 }


                                 $childproduct = DB::table('boat_order_child_product_trailer_option')
                                                   ->select('*')
                                                   ->where('order_id', $row->order_id)
                                                   ->first();

                                 //$row->total_amount  =  $row->total_amount  + $additems;
                                 $transactions = DB::table("payment_transactions")->where('invoice_id',
                                     $row->invoice)->where('currency', $currency)->get()->sum("amount");
                                 $refund = DB::table("refund_transactions")->where('order_id',
                                     $row->order_id)->where('currency', $currency)->get()->sum("amount");

                                 if ($row->exchange_rate > 0) {
                                     $aud_diposit = $transactions - $refund;
                                     $aud_con = ($master_total / $row->exchange_rate);
                                     $aud_gst = ($master_total / $row->exchange_rate) * 0.1;
                                     $balance_amount = $aud_con + $aud_gst - $aud_diposit;

                                     return number_format((float)$balance_amount, 2, '.', '');
                                 }

                                 if ($childproduct != "" && $field_name != "" && $nomaster == 1) {
                                     $priceDB = DB::table('boat_models_options_specifications')
                                                  ->select($field_name, 'model_options_id', 'description')->where('id',
                                             $childproduct->child_model_options_id)->get()->first();
                                     if ($per >= 0) {

                                         $priceDBpercent = ($per / 100) * $priceDB->$field_name;

                                         $newprice = (float)($priceDB->$field_name + $priceDBpercent);

                                     }
                                     //   $totalamount = $master_total - $newprice;
                                     //    $balance_amount = $totalamount + $childproduct->total_amount - $transactions + $refund;

                                     $childtrailersselecteds = json_decode($childproduct->data);

                                     $basedealerchildprice = $childtrailersselecteds[ 0 ]->base_price_dealer;
                                     $baseretailchildprice = $childtrailersselecteds[ 0 ]->base_price_retail;


                                     $totalamount = $master_total - $basedealerchildprice;
                                     $balance_amount = $totalamount + $childproduct->total_amount;

                                     $balance_amount = $balance_amount - $transactions + $refund;

                                     return number_format((float)$balance_amount, 2, '.', '');


                                 } else {

                                     $balance_amount = $master_total - $transactions + $refund;

                                     return number_format((float)$balance_amount, 2, '.', '');

                                 }


                             })
                             ->addColumn('invoice_reference', function ($row) {
                                 $query = DB::table('invoices')->select('id', 'invoice_reference')
                                            ->where([
                                                'order_id' => $row->order_id,
                                                'user_id'  => $row->user_id
                                            ])->first();

                                 return @$query->invoice_reference == null ? '' : @$query->invoice_reference;
                             })->addColumn('deposit_paid', function ($row) {
                    if ($row->exchange_rate > 0) {

                        $currency = "aud";
                    } else {
                        $currency = "usd";
                    }

                    $transactions = DB::table("payment_transactions")->select('amount')
                                      ->where('invoice_id', $row->invoice)
                                      ->where('currency', $currency)
                                      ->get()->sum("amount");

                    $refunctransactions = DB::table("refund_transactions")->select('amount')
                                            ->where('invoice_id', $row->invoice)
                                            ->where('currency', $currency)
                                            ->get()->sum("amount");

                    $deposit_paid = $transactions - $refunctransactions;

                    return number_format((float)$deposit_paid, 2, '.', '');
                })->addColumn('interested', function ($row) {

                    $interseredcount = DB::table('marketplace_interested')->where('marketplace_interested.order_id',
                        $row->order_id)->count();

                    return $interseredcount;
                })
                             ->rawColumns(['action', 'order_id'])
                             ->make(true);


            //return json_encode($data);
            // return view('admindashboard::index');
        }
    }


    public function DeleteSearch(Request $request)
    {


        if ($request->ajax()) {

            /*  $data = DB::table('boat_order')
                        ->join('users', 'boat_order.user_id', '=', 'users.id')
                        ->select('boat_order.*', 'users.email')
                        ->orderBy('boat_order.updated_at', 'DESC');*/

            $assigned_dealers = DB::table('users_dealer_mapping')->select('*')->where('user_id', '=',
                Auth::id())->first();
            $dealer_list = json_decode(@$assigned_dealers->dealers);
            if ($dealer_list) {

            } else {
                $dealer_list = array();
            }
            if (Auth::user()->hasRole('SuperAdmin') || Auth::user()->hasRole('master')) {


                $data = DB::table('boat_order')
                          ->leftJoin('boat_order_schedule', 'boat_order.order_id', '=', 'boat_order_schedule.order_id')
                          ->leftJoin('users', 'boat_order.user_id', '=', 'users.id')
                          ->leftJoin('boat_invoice_admin_area', 'boat_invoice_admin_area.order_id', '=',
                              'boat_order.order_id')
                          ->leftJoin('invoices', 'boat_order.order_id', '=', 'invoices.order_id')
                          ->select('boat_order.order_id', 'users.email', 'boat_order_schedule.freight',
                              'boat_order_schedule.freight_service', 'boat_order_schedule.loading_port',
                              'boat_order_schedule.discharge_port', 'boat_order_schedule.vessel',
                              'boat_order_schedule.cutoff_date', 'boat_order_schedule.shipment_date',
                              'boat_order_schedule.arrival_date', 'boat_order_schedule.bolnumber',
                              'boat_order_schedule.planned_post_prod',
                              'boat_invoice_admin_area.mfg_supplier_invoice',
                              'boat_invoice_admin_area.mfg_supplier_remittance_1',
                              //Collect data from admin_area_invoice table till end
                              'boat_invoice_admin_area.mfg_supplier_remittance',
                              'boat_invoice_admin_area.dealer_boat_invoice',
                              'boat_invoice_admin_area.dealer_remittance_1',
                              'boat_invoice_admin_area.dealer_remittance',
                              'boat_invoice_admin_area.sea_freight_invoice',
                              'boat_invoice_admin_area.sea_freight_remittance',
                              'boat_invoice_admin_area.sea_freight', 'boat_invoice_admin_area.shipping_history',
                              'invoices.exchange_rate',
                              'invoices.master_dealer_price', 'boat_order.dc_id', 'boat_order.invoice',
                              'boat_order.mfg_status', 'boat_order.mfg', 'boat_order.year', 'boat_order.model',
                              'boat_order.color', 'boat_order.engine', 'boat_order.unique_id', 'boat_order.engine_no',
                              'boat_order.hull_id', 'boat_order.trailer_id', 'boat_order.ordered_by',
                              'boat_order.req_ship',
                              'boat_order.planned_pre_prod', 'boat_order.est_ship', 'boat_order.mfg_no',
                              'boat_order.date_delivered', 'boat_order.user_id', 'boat_order.model_id', 'boat_order.po',
                              'boat_order.total_amount', 'boat_order.status', 'boat_order.delete_status',
                              'boat_order.priority', 'boat_order.market_price', 'boat_order.market_notes',
                              'boat_order.updated_at', 'users.parent_company')
                          ->where('boat_order.delete_status', 1)
                          ->orderBy('boat_order.updated_at', 'DESC');

            } else {

                $authuser = Auth::user();
                $adminboats = $authuser->boats;
                $admindata = json_decode($adminboats, true) ?? []; // Decode JSON (or set empty array)
                $boatsname = BoatModule::wherein('id', $admindata)->pluck('name')->all();
                $data = DB::table('boat_order')
                          ->leftJoin('boat_order_schedule', 'boat_order.order_id', '=', 'boat_order_schedule.order_id')
                          ->leftJoin('users', 'boat_order.user_id', '=', 'users.id')
                          ->leftJoin('boat_invoice_admin_area', 'boat_invoice_admin_area.order_id', '=',
                              'boat_order.order_id')
                          ->leftJoin('invoices', 'boat_order.order_id', '=', 'invoices.order_id')
                          ->select('boat_order.order_id', 'users.email', 'boat_order_schedule.freight',
                              'boat_order_schedule.freight_service', 'boat_order_schedule.loading_port',
                              'boat_order_schedule.discharge_port', 'boat_order_schedule.vessel',
                              'boat_order_schedule.cutoff_date', 'boat_order_schedule.shipment_date',
                              'boat_order_schedule.arrival_date', 'boat_order_schedule.bolnumber',
                              'boat_order_schedule.planned_post_prod',
                              'boat_invoice_admin_area.mfg_supplier_invoice',
                              'boat_invoice_admin_area.mfg_supplier_remittance_1',
                              //Collect data from admin_area_invoice table till end
                              'boat_invoice_admin_area.mfg_supplier_remittance',
                              'boat_invoice_admin_area.dealer_boat_invoice',
                              'boat_invoice_admin_area.dealer_remittance_1',
                              'boat_invoice_admin_area.dealer_remittance',
                              'boat_invoice_admin_area.sea_freight_invoice',
                              'boat_invoice_admin_area.sea_freight_remittance',
                              'boat_invoice_admin_area.sea_freight', 'boat_invoice_admin_area.shipping_history',
                              'invoices.exchange_rate',
                              'invoices.master_dealer_price', 'boat_order.dc_id', 'boat_order.invoice',
                              'boat_order.mfg_status', 'boat_order.mfg', 'boat_order.year', 'boat_order.model',
                              'boat_order.color', 'boat_order.engine', 'boat_order.unique_id', 'boat_order.engine_no',
                              'boat_order.hull_id', 'boat_order.trailer_id', 'boat_order.ordered_by',
                              'boat_order.req_ship',
                              'boat_order.planned_pre_prod', 'boat_order.est_ship', 'boat_order.mfg_no',
                              'boat_order.date_delivered', 'boat_order.user_id', 'boat_order.model_id', 'boat_order.po',
                              'boat_order.total_amount', 'boat_order.status', 'boat_order.delete_status',
                              'boat_order.priority', 'boat_order.market_price', 'boat_order.market_notes',
                              'boat_order.updated_at', 'users.parent_company')
                          ->whereIn('boat_order.user_id', $dealer_list)
                          ->whereIn('boat_order.mfg', $boatsname)
                          ->where('boat_order.delete_status', 1)
                          ->orderBy('boat_order.updated_at', 'DESC');
            }

            return Datatables::of($data)
                             ->addIndexColumn()
                             ->setRowId(function ($row) {

                                 $id = "ordertrans" . $row->order_id;

                                 return $id;
                             })
                             ->filter(function ($query) use ($request) {


                                 if ($request->has('delete_status')) {

                                     $query->where('boat_order.delete_status', 'like',
                                         "%{$request->get('delete_status')}%");

                                 }


                             })
                             ->addColumn('status_color', function ($row) {
                                 $colorcodes = DB::table('statuses')->select('*')->where('label',
                                     $row->mfg_status)->where('type','product')->first();

                                 if ($colorcodes) {

                                     return $colorcodes->code;
                                 } else {
                                     return "";
                                 }

                             })
                             ->addColumn('deposit_paid', function ($row) {
                                 $deposit_paid = DB::table("payment_transactions")->select('amount')
                                                   ->where('invoice_id', $row->invoice)
                                                   ->get()->sum("amount");

                                 return $deposit_paid;
                             })
                             ->editColumn('req_ship', function ($row) {
                                 if (preg_match("/[1-9]/", $row->req_ship) && strpos($row->req_ship,
                                         '1970') === false) {
                                     return $row->req_ship = date("Y-m-d", strtotime($row->req_ship));
                                 }
                             })
                             ->editColumn('planned_pre_prod', function ($row) {
                                 if (preg_match("/[1-9]/",
                                         $row->planned_pre_prod) && strpos($row->planned_pre_prod,
                                         '1970') === false) {
                                     return $row->planned_pre_prod = date("Y-m-d", strtotime($row->planned_pre_prod));
                                 }
                             })
                             ->editColumn('planned_post_prod', function ($row) {
                                 if (preg_match("/[1-9]/",
                                         $row->planned_post_prod) && strpos($row->planned_post_prod,
                                         '1970') === false) {
                                     return $row->planned_post_prod = date("Y-m-d", strtotime($row->planned_post_prod));
                                 }
                             })
                             ->editColumn('est_ship', function ($row) {
                                 if (preg_match("/[1-9]/",
                                         $row->est_ship) && strpos($row->est_ship,
                                         '1970') === false) {
                                     return $row->est_ship = date("Y-m-d", strtotime($row->est_ship));
                                 }
                             })
                             ->editColumn('cutoff_date', function ($row) {
                                 if (preg_match("/[1-9]/",
                                         $row->cutoff_date) && strpos($row->cutoff_date,
                                         '1970') === false) {
                                     return $row->cutoff_date = date("Y-m-d", strtotime($row->cutoff_date));
                                 }
                             })
                             ->editColumn('shipment_date', function ($row) {
                                 if (preg_match("/[1-9]/",
                                         $row->shipment_date) && strpos($row->shipment_date,
                                         '1970') === false) {
                                     return $row->shipment_date = date("Y-m-d", strtotime($row->shipment_date));
                                 }
                             })
                             ->editColumn('arrival_date', function ($row) {
                                 if (preg_match("/[1-9]/",
                                         $row->arrival_date) && strpos($row->arrival_date,
                                         '1970') === false) {
                                     return $row->arrival_date = date("Y-m-d", strtotime($row->arrival_date));
                                 }
                             })
                             ->editColumn('total_amount', function ($row) {

                                 $boatname = $row->mfg;

                                 $percentage = DB::table('users')->select('*')->where('id', $row->user_id)->first();
                                 $per = 0;
                                 if (stripos($boatname, 'tige') !== false) {

                                     $per = @$percentage->tigeboat_percentage;
                                 }
                                 if (stripos($boatname, 'supra') !== false) {

                                     $per = @$percentage->supraboat_percentage;
                                 }
                                 if (stripos($boatname, 'moomba') !== false) {

                                     $per = @$percentage->moombaboat_percentage;
                                 }
                                 if (stripos($boatname, 'atx') !== false) {

                                     $per = @$percentage->atxboat_percentage;
                                 }
                                 if (stripos($boatname, 'barletta') !== false) {

                                     $per = @$percentage->barlettaboat_percentage;
                                 }

                                 $user_id = $row->user_id;

                                 $permisson = DB::select("SELECT R.name AS RoleName ,P.id As PermissionID, P.name AS PermissionName FROM model_has_roles ur INNER JOIN roles R on ur.role_id = R.id INNER JOIN role_has_permissions rp on R.id = rp.role_id INNER JOIN permissions P on rp.Permission_id = P.id WHERE ur.model_id = $user_id and (P.name = 'retail-price' or P.name = 'dealer-price');");


                                 $user_permission = @$permisson[ 0 ]->PermissionName;

                                 if ($user_permission == "retail-price") {

                                     $field_name = "retail_price";
                                     $baseFieldName = "retail_price";

                                 } elseif ($user_permission == "dealer-price") {

                                     $field_name = "dealer_cost";
                                     $baseFieldName = "dealer_price";
                                 } else {

                                     $field_name = "";
                                 }
                                 $childproduct = DB::table('boat_order_child_product_trailer_option')
                                                   ->select('*')
                                                   ->where('order_id', $row->order_id)
                                                   ->first();
                                 $additems = DB::table("invoice_items")->where('order_id',
                                     $row->order_id)->get()->sum("amount");

                                 if (@$row->master_dealer_price > 0) {

                                     $master_total = $row->master_dealer_price + $additems;
                                     $nomaster = 0;
                                 } else {

                                     $master_total = $row->total_amount + $additems;
                                     $nomaster = 1;
                                 }

                                 if ($row->exchange_rate > 0) {
                                     $aud_con = ($master_total / $row->exchange_rate);
                                     $aud_gst = ($master_total / $row->exchange_rate) * 0.1;

                                     $aud_final = $aud_gst + $aud_con;

                                     return number_format((float)$aud_final, 2, '.', '');

                                 }


                                 if ($childproduct != "" && $field_name != "" && $nomaster == 1) {
                                     $priceDB = DB::table('boat_models_options_specifications')
                                                  ->select($field_name, 'model_options_id', 'description')->where('id',
                                             $childproduct->child_model_options_id)->get()->first();
                                     if ($per >= 0) {

                                         $priceDBpercent = ($per / 100) * $priceDB->$field_name;

                                         $newprice = (float)($priceDB->$field_name + $priceDBpercent);

                                     }

                                     $childtrailersselecteds = json_decode($childproduct->data);

                                     $basedealerchildprice = $childtrailersselecteds[ 0 ]->base_price_dealer;
                                     $baseretailchildprice = $childtrailersselecteds[ 0 ]->base_price_retail;

                                     $totalamount = $master_total - $basedealerchildprice;
                                     $final = $totalamount + $childproduct->total_amount;
                                     // $totalamount = $master_total - $newprice;
                                     // $final = $totalamount + $childproduct->total_amount;

                                     return number_format((float)$final, 2, '.', '');
                                     // return $final;
                                 } else {

                                     return number_format((float)$master_total, 2, '.', '');
                                     // return $row->total_amount;
                                 }

                             })
                             ->addColumn('action', function ($row) {
                                 $user = Auth::user();

                                 $btn = '';

                                 $btn .= '<a onclick="restore(' . $row->order_id . ');" id="" title="Restore" href="javascript:;">
                                            <i title="Restore" class="fas fa-trash-restore"></i>
                                            </a>';
                                 if ($user->hasPermissionTo('boat-order-delete-superadmin')) {
                                     $btn .= '<a onclick="deleteOrder(' . $row->order_id . ');" id="deleteOrder" title="Delete Order" href="javascript:;">
                                                <i title="Delete Order" style="color: red;" class="fas fa-trash"></i>
                                                </a>';
                                 }

                                 return $btn;
                             })
                             ->addColumn('order_id', function ($row) {

                                 $btn2 = '<a title="Edit Order" href="/admindashboard/' . $row->order_id . '/edit">BO' . $row->order_id . '</a>';

                                 return $btn2;
                             })
                             ->addColumn('balance_amount', function ($row) {

                                 $boatname = $row->mfg;

                                 $percentage = DB::table('users')->select('*')->where('id', $row->user_id)->first();
                                 $per = 0;
                                 if (stripos($boatname, 'tige') !== false) {

                                     $per = @$percentage->tigeboat_percentage;
                                 }
                                 if (stripos($boatname, 'supra') !== false) {

                                     $per = @$percentage->supraboat_percentage;
                                 }
                                 if (stripos($boatname, 'moomba') !== false) {

                                     $per = @$percentage->moombaboat_percentage;
                                 }
                                 if (stripos($boatname, 'atx') !== false) {

                                     $per = @$percentage->atxboat_percentage;
                                 }
                                 if (stripos($boatname, 'barletta') !== false) {

                                     $per = @$percentage->barlettaboat_percentage;
                                 }

                                 $user_id = $row->user_id;
                                 $permisson = DB::select("SELECT R.name AS RoleName ,P.id As PermissionID, P.name AS PermissionName FROM model_has_roles ur INNER JOIN roles R on ur.role_id = R.id INNER JOIN role_has_permissions rp on R.id = rp.role_id INNER JOIN permissions P on rp.Permission_id = P.id WHERE ur.model_id = $user_id and (P.name = 'retail-price' or P.name = 'dealer-price');");


                                 $user_permission = @$permisson[ 0 ]->PermissionName;

                                 if ($user_permission == "retail-price") {

                                     $field_name = "retail_price";
                                     $baseFieldName = "retail_price";

                                 } elseif ($user_permission == "dealer-price") {

                                     $field_name = "dealer_cost";
                                     $baseFieldName = "dealer_price";
                                 } else {

                                     $field_name = "";
                                 }

                                 if ($row->exchange_rate > 0) {

                                     $currency = "aud";
                                 } else {
                                     $currency = "usd";
                                 }

                                 $additems = DB::table("invoice_items")->where('order_id',
                                     $row->order_id)->get()->sum("amount");
                                 if (@$row->master_dealer_price > 0) {

                                     $master_total = $row->master_dealer_price + $additems;
                                     $nomaster = 0;
                                 } else {

                                     $master_total = $row->total_amount + $additems;
                                     $nomaster = 1;
                                 }


                                 $childproduct = DB::table('boat_order_child_product_trailer_option')
                                                   ->select('*')
                                                   ->where('order_id', $row->order_id)
                                                   ->first();

                                 //$row->total_amount = $row->total_amount + $additems;
                                 $transactions = DB::table("payment_transactions")->where('invoice_id',
                                     $row->invoice)->where('currency', $currency)->get()->sum("amount");
                                 $refund = DB::table("refund_transactions")->where('order_id',
                                     $row->order_id)->where('currency', $currency)->get()->sum("amount");

                                 if ($row->exchange_rate > 0) {
                                     $aud_diposit = $transactions - $refund;
                                     $aud_con = ($master_total / $row->exchange_rate);
                                     $aud_gst = ($master_total / $row->exchange_rate) * 0.1;
                                     $balance_amount = $aud_con + $aud_gst - $aud_diposit;

                                     return number_format((float)$balance_amount, 2, '.', '');
                                 }

                                 if ($childproduct != "" && $field_name != "" && $nomaster == 1) {
                                     $priceDB = DB::table('boat_models_options_specifications')
                                                  ->select($field_name, 'model_options_id', 'description')->where('id',
                                             $childproduct->child_model_options_id)->get()->first();
                                     if ($per >= 0) {

                                         $priceDBpercent = ($per / 100) * $priceDB->$field_name;

                                         $newprice = (float)($priceDB->$field_name + $priceDBpercent);

                                     }
                                     // $totalamount = $master_total - $newprice;
                                     // $balance_amount = $totalamount + $childproduct->total_amount - $transactions + $refund;

                                     $childtrailersselecteds = json_decode($childproduct->data);

                                     $basedealerchildprice = $childtrailersselecteds[ 0 ]->base_price_dealer;
                                     $baseretailchildprice = $childtrailersselecteds[ 0 ]->base_price_retail;


                                     $totalamount = $master_total - $basedealerchildprice;
                                     $balance_amount = $totalamount + $childproduct->total_amount;

                                     $balance_amount = $balance_amount - $transactions + $refund;

                                     return number_format((float)$balance_amount, 2, '.', '');


                                 } else {

                                     $balance_amount = $master_total - $transactions + $refund;

                                     return number_format((float)$balance_amount, 2, '.', '');

                                 }


                                 //return $balance_amount;

                             })
                             ->addColumn('invoice_reference', function ($row) {
                                 $query = DB::table('invoices')->select('id', 'invoice_reference')
                                            ->where([
                                                'order_id' => $row->order_id,
                                                'user_id'  => $row->user_id
                                            ])->first();

                                 return @$query->invoice_reference == null ? '' : @$query->invoice_reference;
                             })
                             ->addColumn('deposit_paid', function ($row) {

                                 if ($row->exchange_rate > 0) {

                                     $currency = "aud";
                                 } else {
                                     $currency = "usd";
                                 }

                                 $transactions = DB::table("payment_transactions")->select('amount')
                                                   ->where('invoice_id', $row->invoice)
                                                   ->where('currency', $currency)
                                                   ->get()->sum("amount");

                                 $refunctransactions = DB::table("refund_transactions")->select('amount')
                                                         ->where('invoice_id', $row->invoice)
                                                         ->where('currency', $currency)
                                                         ->get()->sum("amount");

                                 $deposit_paid = $transactions - $refunctransactions;

                                 return number_format((float)$deposit_paid, 2, '.', '');
                                 //return $deposit_paid;
                             })
                             ->addColumn('interested', function ($row) {

                                 $interseredcount = DB::table('marketplace_interested')->where('marketplace_interested.order_id',
                                     $row->order_id)->count();

                                 return $interseredcount;
                             })->addColumn('boat_notes', function ($row) {

                    $adminnotes = DB::table('admin_notes')->select('notes')->where('order_id',
                        $row->order_id)->where('type', 'boat')->get()->toArray();
                    $generalnotes = DB::table('boat_notes')->select('notes')->where('order_id',
                        $row->order_id)->where('type', 'boat')->get()->toArray();

                    $notes = "";
                    if (count($adminnotes) > 0) {

                        foreach ($adminnotes as $adminnote) {

                            $notes .= $adminnote->notes . " ";
                        }
                    }
                    if (count($generalnotes) > 0) {

                        foreach ($generalnotes as $generalnote) {

                            $notes .= $generalnote->notes . " ";
                        }
                    }


                    return $notes;

                })->addColumn('parents', function ($row) {

                    if ($row->parent_company > 0) {
                        $use = $row->email . ",";
                        $childusers = DB::table('users')->select('email')->where('id',
                            $row->parent_company)->get()->toArray();

                        if (count($childusers) > 0) {

                            foreach ($childusers as $childuser) {

                                $use .= $childuser->email . ",";
                            }
                        }


                        return $use;
                    } else {

                        return $row->email;
                    }

                })
                             ->rawColumns(['action', 'order_id'])
                             ->make(true);


            //return json_encode($data);
            // return view('admindashboard::index');
        }
    }

    function action(Request $request)
    {
        if ($request->ajax()) {
            if ($request->action == 'edit') {
                // print_r($request->dc_id); die;
                $data = array(
                    'dc_id'      => $request->dc_id,
                    'mfg_status' => $request->mfg_status,
                    'unique_id'  => $request->unique_id,
                    'updated_at' => Carbon::now(),
                );
                DB::table('boat_order')
                  ->where('order_id', $request->order_id)
                  ->update($data);
            }
            if ($request->action == 'delete') {
                DB::table('boat_order')
                  ->where('order_id', $request->order_id)
                  ->delete();
            }

            return response()->json($request);
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Renderable
     */
    public function create()
    {

        //DB::enableQueryLog();
        $dealers = User::whereHas("roles", function ($q) {
            $q->where("name", "Dealer");
        })->get();
        $data = DB::table('boat_modules')->select('id', 'name')->get();
        $product_name = $this->getproductname();

        return view('admindashboard::create', compact('data', 'product_name','dealers'));
        //  return view('admindashboard::create');
    }


    public function createquote()
    {

        //DB::enableQueryLog();
        $dealers = User::whereHas("roles", function ($q) {
            $q->where("name", "Dealer");
        })->get();
        $data = DB::table('boat_modules')->select('id', 'name')->get();
        $product_name = $this->getproductname();

        return view('admindashboard::createquote', compact('data', 'product_name','dealers'));
        //  return view('admindashboard::create');
    }


    public function getBoats($id)
    {
        $user = DB::table('users')->select('id', 'boats')->where('id', $id)->first();

        $boats = [];
        if ($user && $user->boats) {
            $boatIds = json_decode($user->boats, true);

            if (is_array($boatIds)) {
                $boats = DB::table('boat_modules')
                           ->select('id', 'name')
                           ->whereIn('id', $boatIds)
                           ->get();
            }
        }

        return response()->json($boats);
    }
    public function getBoatsWarranty($id)
    {
        $user = DB::table('users')->select('id', 'warranty')->where('id', $id)->first();

        $boats = [];
        if ($user && $user->warranty) {
            $boatIds = json_decode($user->warranty, true);

            if (is_array($boatIds)) {
                $boats = DB::table('boat_modules')
                           ->select('id', 'name')
                           ->whereIn('name', $boatIds)
                           ->get();
            }
        }

        return response()->json($boats);
    }

    public function getParts($id)
    {
        $user = DB::table('users')->select('id', 'parts')->where('id', $id)->first();

        $boats = [];
        if ($user && $user->parts) {
            $boatIds = json_decode($user->parts, true);

            if (is_array($boatIds)) {
                $boats = DB::table('part_manufacturer')
                           ->select('id', 'name')
                           ->whereIn('id', $boatIds)
                           ->get();
            }
        }

        return response()->json($boats);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param Request $request
     * @return Renderable
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Show the specified resource.
     *
     * @param int $id
     * @return Renderable
     */
    public function show($id)
    {
        return view('admindashboard::show');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     * @return Renderable
     */
    public function edit($id)
    {

        $user = Auth::user();


        if ($user->hasPermissionTo('admin-dashboard')) {
            /* $orders = DB::table('boat_order')
                         ->where('order_id', $id)
                         ->get();*/

            $orders = DB::table('boat_order')
                        ->join('users', 'boat_order.user_id', '=', 'users.id')
                        ->select('boat_order.*', 'users.email', 'users.name', 'users.id as userid')
                        ->where('boat_order.order_id', $id)->get();

            $assigned_dealers = DB::table('users_dealer_mapping')->select('*')->where('user_id', '=',
                Auth::id())->first();
            $dealer_list = json_decode(@$assigned_dealers->dealers);
            if ($dealer_list) {

            } else {
                $dealer_list = array();
            }
            $model_id = $orders[ 0 ]->model_id;
            $user_id = $orders[ 0 ]->user_id;
            $invoice_id = $orders[ 0 ]->invoice;
            $total_amount = $orders[ 0 ]->total_amount;
            $boatname = $orders[ 0 ]->mfg;
            if (Auth::user()->hasRole('SuperAdmin') || Auth::user()->hasRole('master')) {

                //DO Nothing
            } else {


                $authuser = Auth::user();
                $adminboats = $authuser->boats;
                $admindata = json_decode($adminboats, true) ?? []; // Decode JSON (or set empty array)
                $boatsname = BoatModule::wherein('id', $admindata)->pluck('name')->all();
                if (isset($boatsname) and in_array($orders[ 0 ]->mfg, $boatsname)) {
                    //DO Nothing
                } else {
                    abort(403);
                }

                if (isset($dealer_list) && is_array($dealer_list) && in_array($user_id, $dealer_list)) {
                    //DO Nothing
                } else {
                    abort(403);
                }
            }


            //$userorder = Auth::user($user_id);
            $userorder = DB::table('users')->select('*')->where('id', $user_id)->first();

            $percentage = 0;
            $retailper = 0;
            $baseper = 0;
            $retailbaseper = 0;
            $engineper = 0;
            $retailengineper = 0;

            // Get existing boat base percentage data (stored as JSON in the database)
            $product_base_percentage = is_string($userorder->product_base_percentage)
                ? json_decode($userorder->product_base_percentage, true)
                : $userorder->product_base_percentage;

            $product_base_retail_percentage = is_string($userorder->product_base_retail_percentage)
                ? json_decode($userorder->product_base_retail_percentage, true)
                : $userorder->product_base_retail_percentage;
            $product_engine_percentage = is_string($userorder->product_engine_percentage)
                ? json_decode($userorder->product_engine_percentage, true)
                : $userorder->product_engine_percentage;
            $product_engine_retail_percentage = is_string($userorder->product_engine_retail_percentage)
                ? json_decode($userorder->product_engine_retail_percentage, true)
                : $userorder->product_engine_retail_percentage;
            $product_percentage = is_string($userorder->product_percentage)
                ? json_decode($userorder->product_percentage, true)
                : $userorder->product_percentage;

            $product_retail_percentage = is_string($userorder->product_retail_percentage)
                ? json_decode($userorder->product_retail_percentage, true)
                : $userorder->product_retail_percentage;

            $boat_modules = DB::table('boat_modules')
                              ->where('name', 'LIKE', '%' . $boatname . '%')->get()->first();

            $boat_id = $boat_modules->id;

            $percentage = $product_percentage[ $boat_id ] ?? 0;
            $retailper = $product_retail_percentage[ $boat_id ] ?? 0;
            $baseper = $product_base_percentage[ $boat_id ] ?? 0;
            $retailbaseper = $product_base_retail_percentage[ $boat_id ] ?? 0;
            $engineper = $product_engine_percentage[ $boat_id ] ?? 0;
            $retailengineper = $product_engine_retail_percentage[ $boat_id ] ?? 0;


            $permisson = DB::select("SELECT R.name AS RoleName ,P.id As PermissionID, P.name AS PermissionName FROM model_has_roles ur INNER JOIN roles R on ur.role_id = R.id INNER JOIN role_has_permissions rp on R.id = rp.role_id INNER JOIN permissions P on rp.Permission_id = P.id WHERE ur.model_id = $user_id and (P.name = 'retail-price' or P.name = 'dealer-price');");


            $user_permission = @$permisson[ 0 ]->PermissionName;

            if ($user_permission == "retail-price") {

                $field_name = "retail_price";
                $baseFieldName = "retail_price";

            } elseif ($user_permission == "dealer-price") {

                $field_name = "dealer_cost";
                $baseFieldName = "dealer_price";
            } else {

                $field_name = "retail_price";
                $baseFieldName = "retail_price";

            }
            $userselected = DB::table('boat_order_child_product_trailer_option')
                              ->where('order_id', $orders[ 0 ]->order_id)->get();

            $child_price = 0;
            $child_retail_price = 0;
            $savedchildprice = 0;
            $savedchild_retail_price = 0;
            $parent_model_options_id = "";
            $userretailpercentage = @$retailper;
            if ($userselected->isEmpty()) {

                $userchildselectedoptions = array();
                $child_order = 0;
            } else {

                $child_order = 1;
                $userchildselectedoptions = json_decode($userselected[ 0 ]->data);

                $parent_model_options_id = $userselected[ 0 ]->child_model_options_id;

                foreach ($userchildselectedoptions as $usersel) {


                    /*   $priceDB = DB::table('boat_child_models_options_specifications')
                                    ->select($field_name, 'child_model_options_id', 'description')->where('id',
                               $usersel)->get()->first();*/

                    $priceDB = DB::table('boat_child_models_options_specifications')
                                 ->select('dealer_cost', 'child_model_options_id', 'description',
                                     'retail_price')->where('id',
                            $usersel->id)->get()->first();

                    if ($percentage >= 0) {

                        $priceDBpercent = ($percentage / 100) * $priceDB->dealer_cost;

                        $newprice = (float)($priceDB->dealer_cost + $priceDBpercent);

                    }
                    if ($userretailpercentage >= 0) {

                        $priceDBretailpercent = ($userretailpercentage / 100) * $priceDB->retail_price;

                        $newpriceretail = (float)($priceDB->retail_price + $priceDBretailpercent);


                    }

                    $savedprice = (float)$usersel->dealer_cost;
                    $savedpriceretail = (float)$usersel->retail_price;

                    //   $newprice = (float)$priceDB->$field_name;
                    $child_price += $newprice;
                    $child_retail_price += $newpriceretail;

                    $savedchildprice += $savedprice;

                    $savedchild_retail_price += $savedpriceretail;


                }
            }
            //   $total_amount = $total_amount + $child_price;
            $total_amount = $total_amount + $savedchildprice;

            $original_total_amount = $total_amount;
            /*  $childproduct = DB::table('boat_order_child_product_trailer_option')
                                ->select('*')
                                ->where('order_id', $id)
                                ->first();

              if ($childproduct != "") {
                  $priceDB = DB::table('boat_models_options_specifications')
                               ->select($field_name, 'model_options_id', 'description')->where('id',
                          $childproduct->child_model_options_id)->get()->first();
                  if ($percentage >= 0) {

                      $priceDBpercent = ($percentage / 100) * $priceDB->$field_name;

                      $newprice = (float)($priceDB->$field_name + $priceDBpercent);

                  }
                  $totalamount = $orders[ 0 ]->total_amount - $newprice;
                  $total_amount = $totalamount + $childproduct->total_amount;


              }*/

            $invoice = DB::table('invoices')
                         ->select('*')
                         ->where('id', $invoice_id)
                         ->get()->first();
            //$balance_amount = $invoice->amount;

            if (@$invoice->master_dealer_price > 0) {

                $total_amount = $invoice->master_dealer_price;

            }

            $transactions = DB::table('payment_transactions')
                              ->leftJoin('bankaccounts', 'payment_transactions.bank_account', '=', 'bankaccounts.id')
                              ->select('payment_transactions.*', 'bankaccounts.account_number',
                                  'bankaccounts.account_name', 'bankaccounts.currency as bankcurrency',
                                  'bankaccounts.bank_name')
                              ->where('payment_transactions.invoice_id', $invoice_id)
                              ->where('payment_transactions.user_id', $user_id)
                              ->orderBy('payment_transactions.date_added', 'asc')
                              ->get()->toArray();


            $refundtransactions = DB::table('refund_transactions')
                                    ->where('invoice_id', $invoice_id)
                                    ->where('order_id', $id)->get()->toArray();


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
//print_r($transactions); die;
            $user = DB::table('users')
                      ->select('*')
                      ->where('id', $user_id)
                      ->get()->first();
            $clientname = $user->name;


            //  $percentage = $user->percentage;


            $modelOption = DB::table('boat_models_options')
                             ->select("id", "name")
                             ->where('model_id', $model_id)
                             ->orderby('ordering', 'asc')
                             ->get();

            $modelOption = json_decode(json_encode($modelOption), true);
            $newmodelOptions = [];
            foreach ($modelOption as $modelOptionspec) {
                $imagescount = DB::table('boat_model_options_images')->where('option_id', '=',
                    $modelOptionspec[ 'id' ])->where('is_child', '=', 'N')->count();
                $modelOptionspec[ 'imagescount' ] = $imagescount;
                $newmodelOptions[] = $modelOptionspec;
            }
            $modelOption = $newmodelOptions;

            // print_r($modelOption); die;
            $i = 0;


            $finalarray = array();
            foreach ($modelOption as $moption) {

                $model_options_id = $moption[ 'id' ];
                $modelOptionspecs = "";
                $modelOptionspecs = DB::select("select id,description,take_percent,dealer_cost,retail_price,part_number,solid_color from boat_models_options_specifications  WHERE model_options_id = $model_options_id order by ordering asc");
                //  $modelOptionspecs = json_decode(json_encode($modelOptionspecs), true);


                $newmodelOptionspecs = [];
                foreach ($modelOptionspecs as $modelOptionspec) {
                    $imagescount = DB::table('boat_options_images')->where('option_id', '=',
                        $modelOptionspec->id)->where('is_child', '=', 'N')->count();
                    $modelOptionspec->imagescount = $imagescount;
                    $newmodelOptionspecs[] = $modelOptionspec;
                }

                $finalarray[ $i ] = $modelOption[ $i ];
                $finalarray[ $i ][ 'specs' ] = $newmodelOptionspecs;

                $i++;
            }
            $formoptions = $finalarray;

            $useroptionselected = json_decode($orders[ 0 ]->data);

            $datanew = [];
            foreach ($useroptionselected as $u) {
                $datanew[] = $u->id;
            }

            $useroptionselected = $datanew;

//            $orderlogs = OrderLogActivity::where(['order_id' => $id, 'type' => 'document'])
//                                         ->orderBy('created_at', 'desc')->get();

            $orderlogs = DB::table('order_log_activities')
                           ->select('id', 'subject', 'url', 'method', 'ip', 'agent', 'user_id', 'order_id', 'dc_id',
                               'type', 'updated_at', 'created_at')->orWhere(function ($query) {
                    $query->where('type', 'order')->orWhere('type', 'document')->orWhere('type', 'marketplace');
                })->where('order_id', $id)->orderBy('created_at', 'desc')->get();

            $documents = DB::table('documents_in_admin_dashboard')
                           ->select('id', 'order_id', 'user_id', 'type', 'document', 'access')
                           ->where('order_id', $id)
                           ->get()->toArray();

            $jsonDoc = json_decode(json_encode($documents), true);

            $doc = [];
            foreach ($jsonDoc as $document) {
                $doc[ $document[ 'type' ] ] = $document;
            }

            $docOthers = DB::table('documents_in_admin_dashboard')
                           ->select('id', 'order_id', 'user_id', 'type', 'document', 'access')
                           ->where('order_id', $id)
                           ->whereIn('type', ['Others', 'Invoices'])
                           ->get()->toArray();

            $docOthers = json_decode(json_encode($docOthers), true);
            $multi = $docOthers;
//            foreach ($docOthers as $document) {
//                $multi[ $document[ 'document' ] ] = $document;
//            }

            //For an Image
            $docImage = DB::table('documents_in_admin_dashboard')
                          ->select('id', 'order_id', 'user_id', 'type', 'document', 'access', 'description')
                          ->where('order_id', $id)
                          ->where('type', 'Image')
                          ->get()->toArray();

            $docImage = json_decode(json_encode($docImage), true);

            $multiImage = [];
            foreach ($docImage as $document) {
                $multiImage[ $document[ 'document' ] ] = $document;

            }

            $admindocuments = DB::table('documents_in_admin_dashboard')
                                ->join('users', 'documents_in_admin_dashboard.user_id', '=', 'users.id')
                                ->select('documents_in_admin_dashboard.*', 'users.name')
                                ->where('documents_in_admin_dashboard.order_id', $id)
                                ->where('documents_in_admin_dashboard.type', 'admindocument')
                                ->get()->toArray();
            //

            /* $invoice = DB::table('invoices')
                          ->select('id', 'created_at', 'due_at', 'invoice_reference', 'amount', 'original_amount',
                              'exchange_rate')
                          ->where('id', $invoice_id)
                          ->get()->first();*/
            //$balance_amount = $invoice->amount;

            //Customer Information
            $customer = DB::table('customers')
                          ->select('customers.id', 'customers.firstname', 'customers.lastname',
                              'customers.address1', 'customers.address2', 'customers.city',
                              'customers.state', 'customers.zip', 'customers.homephone',
                              'customers.cellphone',
                              'customers.email', 'customer_products.hull_id',
                              'customer_products.transfered_to',
                              'customer_products.customer_id', 'customer_products.date_owned',
                              'customer_products.order_id')
                          ->join('customer_products', 'customer_products.customer_id', '=', 'customers.id')
                          ->where('customer_products.order_id', $id)
                //->orderBy('customer_products.id', 'ASC')
                          ->get()->toArray();

            foreach ($customer as $cInformation) {
                if (count($customer) == 1) {
                    $cInformation->transfered_to = 'Yes';
                } else {
                    $customer[ 0 ]->transfered_to = 'Yes';
                }
            }

            $customer = array_reverse($customer, true);

            //For Invoice Items
            $invoiceItems = DB::table('invoice_items')->leftJoin('users', 'users.id', '=',
                'invoice_items.created_by')->select('invoice_items.*',
                'users.name')
                              ->where('order_id', $id)->get()->toArray();

            $aitems = 0;
            $audinvoiceitems = 0;
            $audinvoiceitemgst = 0;
            $aud_gstamount = 0;
            $dcinvoicepref = dc_invoice_preferences::where(['order_id' => $id, 'type' => 'boat'])->first();
            $preferences = json_decode(@$dcinvoicepref->preferences);

            foreach ($invoiceItems as $addtional_item) {
                // 🧮 Always prefer final_amount if available
                $itemAmount = $addtional_item->final_amount > 0 ? $addtional_item->final_amount : $addtional_item->amount;

                if ($addtional_item->currency == "usd") {
                    // USD items — simple sum
                    $aitems += $itemAmount;
                }

                if ($addtional_item->currency == "aud") {
                    // AUD items — handle tax display preferences
                    if (@$preferences->showtax == 2) {
                        // Show tax-inclusive prices
                        if ($addtional_item->taxed == 1) {
                            $aud_amount = ($itemAmount * 100) / (100 + 10);
                            $audinvoiceitemgst += $aud_amount;
                            $aud_gstamount += ($aud_amount * 0.1);
                            $aud_amount = $aud_amount + ($aud_amount * 0.1);
                            $audinvoiceitems += $aud_amount;
                        } else {
                            $audinvoiceitems += $itemAmount;
                            $audinvoiceitemgst += $itemAmount;
                        }
                    } else {
                        // Show separate tax column
                        if ($addtional_item->taxed == 1) {
                            $aud_amount = $itemAmount;
                            $audinvoiceitemgst += $aud_amount;
                            $audinvoiceitems += $aud_amount;
                            $aud_gstamount += ($aud_amount * 0.1);
                        } else {
                            $audinvoiceitems += $itemAmount;
                            $audinvoiceitemgst += $itemAmount;
                        }
                    }
                }
            }



            // echo $balance_amount; die;
            $balance_amount = (float)$balance_amount + (float)$aitems;

            $sum = $aitems;
            $total_due = (float)$total_amount + (float)$sum;

            //Admin area
            $adminInvoice = DB::table('boat_invoice_admin_area')->select('order_id', 'user_id', 'mfg_supplier_invoice',
                'mfg_supplier_remittance_1', 'mfg_supplier_remittance', 'dealer_boat_invoice', 'dealer_remittance_1',
                'dealer_remittance', 'sea_freight_invoice', 'sea_freight_remittance', 'sea_freight', 'shipping_history',
                'custom_charges')
                              ->where('order_id', $id)->first();

            //$totalDue = DB::table('invoice_items')->select('amount')->where('order_id', $invoice->id)->get();
            // $jsonSum = json_decode(json_encode($invoiceItems), true);
            //   $sum = 0.0;
            //  foreach ($jsonSum as $add) {
            //       $sum += $add[ 'amount' ];
            //  }
            //    $invoice->amount = $invoice->amount + $sum;


            //print_r($useroptionselected); die;
            //Users list
            $transfer = DB::table('users')
                          ->select('name', 'id')->where('delete_status', 0)->orderBy('name')
                          ->get();

            //Schedule
            $orderschedule = DB::table('boat_order')
                               ->join('boat_order_schedule', 'boat_order.order_id', '=', 'boat_order_schedule.order_id')
                               ->select('boat_order.order_id', 'boat_order.user_id', 'boat_order.req_ship',
                                   'boat_order.planned_pre_prod', 'boat_order.est_ship', 'boat_order_schedule.*')
                               ->where('boat_order.order_id', $id)->get();
            $orderschedule = json_decode(json_encode($orderschedule), true);
            if ( !empty($orderschedule)) {
                $ordersh = $orderschedule;

            } else {

                $scheduleOrders = DB::table('boat_order')
                                    ->select('order_id', 'user_id', 'req_ship', 'planned_pre_prod', 'est_ship')
                                    ->where('order_id', $id)
                                    ->get()->toArray();
                $finalarray = [];
                foreach ($scheduleOrders as $ordernew) {

                    $finalarray[ 'order_id' ] = $id;
                    $finalarray[ 'user_id' ] = $ordernew->user_id;
                    $finalarray[ 'freight' ] = "";
                    $finalarray[ 'freight_service' ] = "";
                    $finalarray[ 'loading_port' ] = "";
                    $finalarray[ 'discharge_port' ] = "";
                    $finalarray[ 'vessel' ] = "";
                    $finalarray[ 'cutoff_date' ] = "";
                    $finalarray[ 'shipment_date' ] = "";
                    $finalarray[ 'arrival_date' ] = "";
                    $finalarray[ 'req_ship' ] = $ordernew->req_ship;
                    $finalarray[ 'planned_pre_prod' ] = $ordernew->planned_pre_prod;
                    $finalarray[ 'est_ship' ] = $ordernew->est_ship;
                    $finalarray[ 'bolnumber' ] = "";
                    $finalarray[ 'est_completion_date' ] = "";
                    $finalarray[ 'planned_post_prod' ] = "";
                }

                $ordersh[] = $finalarray;
            }

            $boatOrderReceivedForm = DB::table('boat_order_received_form')->select('*')
                                       ->where('order_id', $id)->first();

            $marketplaceinterests = DB::table('marketplace_interested')
                                      ->leftJoin('users', 'users.id', '=',
                                          'marketplace_interested.user_id')->select('marketplace_interested.*',
                    'users.name', 'users.id as userid',
                    'users.email as user_email')->where('marketplace_interested.order_id', $id)
                                      ->orderBy('marketplace_interested.updated_at', 'DESC')
                                      ->get()->toArray();

            $verified = @DB::table('marketplace')->where('order_id', $id)->first()->verified;


            $customboatitems = DB::table('boat_order_custom_items')
                                 ->where('order_id', $id)->get()->toArray();

            $bankaccounts = Bankaccounts::all();

            $admininvoiceattachments = DB::table('boat_order_admin_invoice')->select('boat_order_admin_invoice.*',
                'users.name')->join('users', 'boat_order_admin_invoice.user_id', '=', 'users.id')
                                         ->where('order_id', $id)
                                         ->get()->toArray();

//print_r($preferences); die;


            $boatname = explode($orders[ 0 ]->mfg, " ")[ 0 ];
            $boatmodules = DB::table('boat_modules')
                             ->select('xero_id', 'id')->where('name', 'LIKE', '%' . $orders[ 0 ]->mfg . '%')
                             ->get()->first();
            $xero_id = @$boatmodules->xero_id;
            $xerochecked = "";
            if ($xero_id) {
                require public_path('api') . '/vendor/autoload.php';
                // app(XeroController::class)->refreshtokens();

                $check = app(XeroController::class)->Acitverefreshtokens($xero_id);
                if ($check == 1) {
                    $xeroapi = DB::table('xero_api_details')
                                 ->select('*')->where('id', $xero_id)
                                 ->get()->first();
                    $xeroTenantId = $xeroapi->tenant_id;
                    $config = Configuration::getDefaultConfiguration()->setAccessToken((string)$xeroapi->token);

                    $apiInstance = new \XeroAPI\XeroPHP\Api\AccountingApi(
                        new Client(),
                        $config
                    );
                    $where = 'ContactStatus=="ACTIVE"';
                    //$connections = $apiInstance->getContacts($xeroTenantId, null, $where);
                    $connections = [];
                    $xerocontacts = [];
                    foreach ($connections as $connection) {

                        $cont = array();
                        $cont[ 'contact_id' ] = $connection[ 'contact_id' ];
                        $cont[ 'name' ] = $connection[ 'name' ];

                        $xerocontacts[] = $cont;
                    }

                    $xeroproject = DB::table('xero_projects')
                                     ->select('*')->where('order_id', $id)
                                     ->get()->first();
                    $projectname = "";
                    if ($xeroproject) {
                        $projectApi = new ProjectApi(
                            new Client(),
                            $config
                        );
                        $projectId = $xeroproject->project_id;

                        /*$result = $projectApi->getProject($xeroTenantId, $projectId);
                        $projectname = $result->getName();
                        $contact_id = $result[ 'contact_id' ];*/

                        $projectname = "";
                        $contact_id = "";

                    } else {
                        $projectname = "";
                        $contact_id = "";
                    }
                } else {
                    $xerocontacts = [];
                    $projectname = "";
                    $xeroproject = [];
                    $contact_id = "";
                    $xerochecked = "Failed To Connect to Xero";
                }
            } else {

                $xerocontacts = [];
                $projectname = "";
                $xeroproject = [];
                $contact_id = "";

            }

            $adminnotes = DB::table('admin_notes')->select('admin_notes.*', 'users.name')->join('users',
                'admin_notes.created_from', '=', 'users.id')
                            ->where('admin_notes.order_id', $id)
                            ->where('type', 'boat')
                            ->get()->toArray();


            $generalnotes = DB::table('boat_notes')->select('boat_notes.*', 'users.name')->join('users',
                'boat_notes.created_from', '=', 'users.id')
                              ->where('boat_notes.order_id', $id)
                              ->where('boat_notes.type', 'boat')
                              ->get()->toArray();


            $warranty = DB::table('warranty')
                          ->leftJoin('boat_order', 'warranty.order_id', '=', 'boat_order.order_id')
                          ->leftJoin('customers', 'warranty.customer_id', '=', 'customers.id')
                          ->leftJoin('users', 'warranty.user_id', '=', 'users.id')
                          ->leftJoin('statuses', 'warranty.status', '=', 'statuses.label')
                          ->select('warranty.*', 'boat_order.mfg', 'boat_order.year', 'boat_order.model',
                              'customers.firstname', 'customers.lastname', 'users.name as created_by',
                              'statuses.color_code as status_color')
                          ->where('warranty.delete_status', 0)
                          ->where('warranty.hull_id', $orders[ 0 ]->hull_id)
                          ->orderBy('warranty.updated_at', 'DESC')->get()->toArray();

            $allwarranty = [];
            foreach ($warranty as $war) {

                $warrantydesc = "Warranty ID :WC" . $war->id;
                $total_reimbusement = DB::table('users_credit')->select('amount')->where('description',
                    $warrantydesc)->get()->first();
                $war->total_reimbursement = @$total_reimbusement->amount != "" ? @$total_reimbusement->amount : 0;
                $allwarranty[] = $war;
            }

            $parentusercheck = User::find($orders[ 0 ]->user_id);

            if ($parentusercheck->parent_company == 0) {

                $parentid = $orders[ 0 ]->user_id;
            } else {

                $parentid = $parentusercheck->parent_company;
            }


            $userids = DB::table('users')
                         ->where('parent_company', $parentid)->pluck('id')->toArray();

            array_push($userids, $parentid);
            $address = DB::table('users_shipping_address')->select('id', 'user_id', 'shipping_name', 'method')
                         ->whereIn('user_id', $userids)->get()->toArray();

            $servicecoms = DB::table('service_communications')
                             ->leftJoin('service_hins', 'service_hins.service_id', '=', 'service_communications.id')
                             ->leftJoin('boat_order', 'service_hins.order_id', '=', 'boat_order.order_id')
                             ->select('service_communications.*', 'boat_order.dc_id', 'boat_order.order_id')
                             ->where('service_hins.hull_id', @$orders[ 0 ]->hull_id)
                             ->where('service_hins.hull_id', '<>', '')
                             ->where('service_communications.delete_status', 0)
                             ->orderBy('service_communications.updated_at', 'DESC')->get()->toArray();
            $assined = DB::table('assign_extensions')->select('file_limit', 'extensions', 'file_no')->where('type', '=',
                'boat')->first();
            $file_limit = @$assined->file_limit;
            $file_no = @$assined->file_no;
            $extensions = json_decode(@$assined->extensions);
            if (empty($extensions)) {
                $extensions = array();
            }
            $exts = DB::table('fileextensions')->whereIn('id', $extensions)->pluck('extension')->toArray();
            $extns = implode(",", $exts);
            if ($extns == "") {
                $extns = ".text";
            }
            if ($file_limit == "") {
                $file_limit = 0;
            }
            if ($file_no == "") {
                $file_no = 0;
            }

            $base = json_decode($orders[ 0 ]->data);
            $manretailprice = 0;
            $mandealerprice = 0;
            foreach ($base as $bas) {
                $manretailprice = $manretailprice + $bas->retail_price;
                $mandealerprice = $mandealerprice + $bas->dealer_cost;

            }

            $manretailprice = $manretailprice + $savedchild_retail_price;
            $mandealerprice = $mandealerprice + $savedchildprice;
            $basedealerprice = $base[ 0 ]->base_price_dealer;
            $baseretailprice = $base[ 0 ]->base_price_retail;

            $marketattachments = DB::table('marketplace_media_attachments')->select('marketplace_media_attachments.*',
                'users.name')->join('users', 'marketplace_media_attachments.created_by', '=', 'users.id')
                                   ->where('marketplace_media_attachments.order_id', $id)
                                   ->get()->toArray();


            $freights = Freight::all();

            $brandings = Branding::all();
            $product_name = $this->getproductname();
            $multicurrency = $this->getmulticurrency();
            $formContents = FormTextContent::all()->pluck('content', 'key');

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
                             ->where('boa.order_id', $id)
                             ->get();

            $productStatuses = Status::where('type', 'product')
                                     ->where('is_active', 1)
                                     ->orderBy('sort_order')
                                     ->pluck('label');
            return view('admindashboard::edit',
                compact('orders', 'formoptions', 'useroptionselected', 'percentage', 'clientname', 'user_id',
                    'transactions', 'balance_amount', 'refundtransactions', 'orderlogs', 'doc', 'multi', 'invoice',
                    'multiImage', 'field_name', 'child_price', 'parent_model_options_id', 'total_amount', 'customer',
                    'invoiceItems', 'sum', 'total_due', 'adminInvoice', 'transfer', 'aud_diposit', 'usd_deposit',
                    'ordersh', 'original_total_amount', 'boatOrderReceivedForm', 'audinvoiceitems',
                    'marketplaceinterests', 'verified', 'userretailpercentage', 'customboatitems', 'child_order',
                    'baseper', 'retailbaseper', 'engineper', 'retailengineper', 'child_price', 'child_retail_price',
                    'bankaccounts', 'admininvoiceattachments', 'preferences', 'xerocontacts', 'projectname',
                    'xeroproject', 'xero_id', 'admindocuments', 'contact_id', 'adminnotes', 'generalnotes',
                    'allwarranty', 'address', 'aud_gstamount', 'servicecoms', 'file_limit', 'extns', 'file_no',
                    'basedealerprice', 'audinvoiceitemgst', 'marketattachments', 'freights', 'product_name',
                    'multicurrency', 'xerochecked', 'formContents', 'brandings', 'dcinvoicepref','assignments','productStatuses'));
        }
    }

    public function editquote($id)
    {

        $user = Auth::user();


        if ($user->hasPermissionTo('admin-dashboard')) {
            /* $orders = DB::table('boat_order')
                         ->where('order_id', $id)
                         ->get();*/

            $orders = DB::table('boat_quote')
                        ->join('users', 'boat_quote.user_id', '=', 'users.id')
                        ->select('boat_quote.*', 'users.email', 'users.name')
                        ->where('boat_quote.order_id', $id)->get();

            $model_id = $orders[ 0 ]->model_id;
            $user_id = $orders[ 0 ]->user_id;
            $invoice_id = $orders[ 0 ]->invoice;
            $total_amount = $orders[ 0 ]->total_amount;
            $boatname = $orders[ 0 ]->mfg;

            $assigned_dealers = DB::table('users_dealer_mapping')->select('*')->where('user_id', '=',
                Auth::id())->first();
            $dealer_list = json_decode(@$assigned_dealers->dealers);

            if (Auth::user()->hasRole('SuperAdmin') || Auth::user()->hasRole('master')) {

                //DO Nothing
            } else {
                $authuser = Auth::user();
                $adminboats = $authuser->boats;
                $admindata = json_decode($adminboats, true) ?? []; // Decode JSON (or set empty array)
                $boatsname = BoatModule::wherein('id', $admindata)->pluck('name')->all();
                if (isset($boatsname) and in_array($orders[ 0 ]->mfg, $boatsname)) {
                    //DO Nothing
                } else {
                    abort(403);
                }

                if (isset($dealer_list) && is_array($dealer_list) && in_array($user_id, $dealer_list)) {

                } else {
                    abort(403);
                }
            }


            //$userorder = Auth::user($user_id);
            $userorder = DB::table('users')->select('*')->where('id', $user_id)->first();

            $percentage = 0;
            $retailper = 0;
            $baseper = 0;
            $retailbaseper = 0;
            $engineper = 0;
            $retailengineper = 0;

            // Get existing boat base percentage data (stored as JSON in the database)
            $product_base_percentage = is_string($userorder->product_base_percentage)
                ? json_decode($userorder->product_base_percentage, true)
                : $userorder->product_base_percentage;

            $product_base_retail_percentage = is_string($userorder->product_base_retail_percentage)
                ? json_decode($userorder->product_base_retail_percentage, true)
                : $userorder->product_base_retail_percentage;
            $product_engine_percentage = is_string($userorder->product_engine_percentage)
                ? json_decode($userorder->product_engine_percentage, true)
                : $userorder->product_engine_percentage;
            $product_engine_retail_percentage = is_string($userorder->product_engine_retail_percentage)
                ? json_decode($userorder->product_engine_retail_percentage, true)
                : $userorder->product_engine_retail_percentage;
            $product_percentage = is_string($userorder->product_percentage)
                ? json_decode($userorder->product_percentage, true)
                : $userorder->product_percentage;

            $product_retail_percentage = is_string($userorder->product_retail_percentage)
                ? json_decode($userorder->product_retail_percentage, true)
                : $userorder->product_retail_percentage;

            $boat_modules = DB::table('boat_modules')
                              ->where('name', 'LIKE', '%' . $boatname . '%')->get()->first();

            $boat_id = $boat_modules->id;

            $percentage = $product_percentage[ $boat_id ] ?? 0;
            $retailper = $product_retail_percentage[ $boat_id ] ?? 0;
            $baseper = $product_base_percentage[ $boat_id ] ?? 0;
            $retailbaseper = $product_base_retail_percentage[ $boat_id ] ?? 0;
            $engineper = $product_engine_percentage[ $boat_id ] ?? 0;
            $retailengineper = $product_engine_retail_percentage[ $boat_id ] ?? 0;


            $permisson = DB::select("SELECT R.name AS RoleName ,P.id As PermissionID, P.name AS PermissionName FROM model_has_roles ur INNER JOIN roles R on ur.role_id = R.id INNER JOIN role_has_permissions rp on R.id = rp.role_id INNER JOIN permissions P on rp.Permission_id = P.id WHERE ur.model_id = $user_id and (P.name = 'retail-price' or P.name = 'dealer-price');");


            $user_permission = $permisson[ 0 ]->PermissionName;

            if ($user_permission == "retail-price") {

                $field_name = "retail_price";
                $baseFieldName = "retail_price";

            } elseif ($user_permission == "dealer-price") {

                $field_name = "dealer_cost";
                $baseFieldName = "dealer_price";
            }
            $userselected = DB::table('boat_quote_child_product_trailer_option')
                              ->where('order_id', $orders[ 0 ]->order_id)->get();

            $child_price = 0;
            $child_retail_price = 0;
            $savedchildprice = 0;
            $savedchild_retail_price = 0;
            $parent_model_options_id = "";
            $userretailpercentage = @$retailper;
            if ($userselected->isEmpty()) {

                $userchildselectedoptions = array();
                $child_order = 0;
            } else {

                $child_order = 1;
                $userchildselectedoptions = json_decode($userselected[ 0 ]->data);

                $parent_model_options_id = $userselected[ 0 ]->child_model_options_id;

                foreach ($userchildselectedoptions as $usersel) {


                    /*   $priceDB = DB::table('boat_child_models_options_specifications')
                                    ->select($field_name, 'child_model_options_id', 'description')->where('id',
                               $usersel)->get()->first();*/

                    $priceDB = DB::table('boat_child_models_options_specifications')
                                 ->select('dealer_cost', 'child_model_options_id', 'description',
                                     'retail_price')->where('id',
                            $usersel->id)->get()->first();

                    if ($percentage >= 0) {

                        $priceDBpercent = ($percentage / 100) * $priceDB->dealer_cost;

                        $newprice = (float)($priceDB->dealer_cost + $priceDBpercent);

                    }
                    if ($userretailpercentage >= 0) {

                        $priceDBretailpercent = ($userretailpercentage / 100) * $priceDB->retail_price;

                        $newpriceretail = (float)($priceDB->retail_price + $priceDBretailpercent);


                    }

                    $savedprice = (float)$usersel->dealer_cost;
                    $savedpriceretail = (float)$usersel->retail_price;

                    //   $newprice = (float)$priceDB->$field_name;
                    $child_price += $newprice;
                    $child_retail_price += $newpriceretail;

                    $savedchildprice += $savedprice;

                    $savedchild_retail_price += $savedpriceretail;


                }
            }
            //   $total_amount = $total_amount + $child_price;
            $total_amount = $total_amount + $savedchildprice;

            $original_total_amount = $total_amount;
            /*  $childproduct = DB::table('boat_order_child_product_trailer_option')
                                ->select('*')
                                ->where('order_id', $id)
                                ->first();

              if ($childproduct != "") {
                  $priceDB = DB::table('boat_models_options_specifications')
                               ->select($field_name, 'model_options_id', 'description')->where('id',
                          $childproduct->child_model_options_id)->get()->first();
                  if ($percentage >= 0) {

                      $priceDBpercent = ($percentage / 100) * $priceDB->$field_name;

                      $newprice = (float)($priceDB->$field_name + $priceDBpercent);

                  }
                  $totalamount = $orders[ 0 ]->total_amount - $newprice;
                  $total_amount = $totalamount + $childproduct->total_amount;


              }*/

            $invoice = DB::table('quote_invoices')
                         ->select('*')
                         ->where('id', $invoice_id)
                         ->get()->first();
            //$balance_amount = $invoice->amount;

            if (@$invoice->master_dealer_price > 0) {

                $total_amount = $invoice->master_dealer_price;

            }


            $user = DB::table('users')
                      ->select('*')
                      ->where('id', $user_id)
                      ->get()->first();
            $clientname = $user->name;


            //  $percentage = $user->percentage;


            $modelOption = DB::table('boat_models_options')
                             ->select("id", "name")
                             ->where('model_id', $model_id)
                             ->orderby('ordering', 'asc')
                             ->get();

            $modelOption = json_decode(json_encode($modelOption), true);
            $newmodelOptions = [];
            foreach ($modelOption as $modelOptionspec) {
                $imagescount = DB::table('boat_model_options_images')->where('option_id', '=',
                    $modelOptionspec[ 'id' ])->where('is_child', '=', 'N')->count();
                $modelOptionspec[ 'imagescount' ] = $imagescount;
                $newmodelOptions[] = $modelOptionspec;
            }
            $modelOption = $newmodelOptions;

            // print_r($modelOption); die;
            $i = 0;


            $finalarray = array();
            foreach ($modelOption as $moption) {

                $model_options_id = $moption[ 'id' ];
                $modelOptionspecs = "";
                $modelOptionspecs = DB::select("select id,description,take_percent,dealer_cost,retail_price,part_number,solid_color from boat_models_options_specifications  WHERE model_options_id = $model_options_id order by ordering asc");
                //  $modelOptionspecs = json_decode(json_encode($modelOptionspecs), true);


                $newmodelOptionspecs = [];
                foreach ($modelOptionspecs as $modelOptionspec) {
                    $imagescount = DB::table('boat_options_images')->where('option_id', '=',
                        $modelOptionspec->id)->where('is_child', '=', 'N')->count();
                    $modelOptionspec->imagescount = $imagescount;
                    $newmodelOptionspecs[] = $modelOptionspec;
                }

                $finalarray[ $i ] = $modelOption[ $i ];
                $finalarray[ $i ][ 'specs' ] = $newmodelOptionspecs;

                $i++;
            }
            $formoptions = $finalarray;

            $useroptionselected = json_decode($orders[ 0 ]->data);

            $datanew = [];
            foreach ($useroptionselected as $u) {
                $datanew[] = $u->id;
            }

            $useroptionselected = $datanew;

            $customboatitems = DB::table('boat_quote_custom_items')
                                 ->where('order_id', $id)->get()->toArray();

            $boatitemstotal = DB::table("boat_quote_custom_items")->where('order_id',
                $id)->get()->sum("price");

            $base = json_decode($orders[ 0 ]->data);
            $manretailprice = 0;
            $mandealerprice = 0;
            foreach ($base as $bas) {
                $manretailprice = $manretailprice + $bas->retail_price;
                $mandealerprice = $mandealerprice + $bas->dealer_cost;

            }

            $manretailprice = $manretailprice + $savedchild_retail_price;
            $mandealerprice = $mandealerprice + $savedchildprice;
            $basedealerprice = $base[ 0 ]->base_price_dealer;
            $baseretailprice = $base[ 0 ]->base_price_retail;


            $adminnotes = DB::table('admin_notes')->select('admin_notes.*', 'users.name')->join('users',
                'admin_notes.created_from', '=', 'users.id')
                            ->where('admin_notes.order_id', $id)
                            ->where('type', 'quote')
                            ->get()->toArray();


            $generalnotes = DB::table('boat_notes')->select('boat_notes.*', 'users.name')->join('users',
                'boat_notes.created_from', '=', 'users.id')
                              ->where('boat_notes.order_id', $id)
                              ->where('boat_notes.type', 'quote')
                              ->get()->toArray();
            $product_name = $this->getproductname();

            $orderlogs = DB::table('order_log_activities')
                           ->select('id', 'subject', 'url', 'method', 'ip', 'agent', 'user_id', 'order_id', 'dc_id',
                               'type', 'updated_at', 'created_at')->orWhere(function ($query) {
                    $query->where('type', 'order')->orWhere('type', 'document')->orWhere('type', 'marketplace');
                })->where('order_id', $id)->orderBy('created_at', 'desc')->get();

            return view('admindashboard::editquote',
                compact('orders', 'formoptions', 'useroptionselected', 'percentage', 'clientname', 'user_id',
                    'invoice', 'field_name', 'child_price', 'parent_model_options_id', 'total_amount',
                    'original_total_amount', 'userretailpercentage', 'child_order',
                    'baseper', 'retailbaseper', 'engineper', 'retailengineper', 'child_price', 'child_retail_price',
                    'customboatitems', 'boatitemstotal', 'basedealerprice', 'baseretailprice', 'manretailprice',
                    'mandealerprice', 'adminnotes', 'generalnotes', 'product_name','orderlogs'));
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param Request $request
     * @param int     $id
     * @return Renderable
     */
    public function update(Request $request, $id)
    {
        $input = $request->all();

        $order_id = $id;
        $dc_id = $input[ 'dc_id' ];
        //  $mfg_status = $input[ 'mfg_status' ];
        //  $unique_id = $input[ 'unique_id' ];

        // $req_ship = $input[ 'req_ship' ] ? date('Y-m-d H:i:s', strtotime($input[ 'req_ship' ])) : 'NULL';

        // $planned_pre_prod = $input[ 'planned_pre_prod' ] ? date('Y-m-d H:i:s',
        //   strtotime($input[ 'planned_pre_prod' ])) : 'NULL';

        // $est_ship = $input[ 'est_ship' ] ? date('Y-m-d H:i:s', strtotime($input[ 'est_ship' ])) : 'NULL';

        //   $model_name = $input[ 'model_name' ];

        $model_id = $input[ 'model_id' ];

        //   $engine_no = $input[ 'engine_no' ];

        //   $hull_id = $input[ 'hull_id' ];

        //    $trailer_id = $input[ 'trailer_id' ];

        //  $mfgValue = $input[ 'mfg_no' ];
        // $poValue = $input[ 'po' ];
        // $dateDelivered = $input[ 'date_delivered' ];

        $fields = implode(",", $input[ 'userspecs' ]);

        $color = DB::select("SELECT s.description FROM `boat_models_options_specifications` s,`boat_models_options` m WHERE (m.name like '%Main Panel%' OR m.name LIKE '%Hull Primary Panel%' OR m.name LIKE '%Railskin Color%')
                                       AND m.model_id = $model_id AND s.id IN ($fields) AND s.model_options_id = m.id");

        $engine = DB::select("SELECT s.description FROM `boat_models_options_specifications` s,`boat_models_options` m WHERE (m.name LIKE '%Engine%')
                                           AND m.model_id = $model_id AND s.id IN($fields) AND s.model_options_id = m.id");

        $col = empty($color[ 0 ]->description) ? 0 : $color[ 0 ]->description;
        $eng = empty($engine[ 0 ]->description) ? 0 : $engine[ 0 ]->description;;

        //echo $req_ship; die;
        $userdealerpercentage = $input[ 'percentage' ];

        $userretailpercentage = $input[ 'userretailpercentage' ];
        $userselected = $input[ 'userspecs' ];

        $user_id = $input[ 'user_ids' ];


        $permisson = DB::select("SELECT R.name AS RoleName ,P.id As PermissionID, P.name AS PermissionName FROM model_has_roles ur INNER JOIN roles R on ur.role_id = R.id INNER JOIN role_has_permissions rp on R.id = rp.role_id INNER JOIN permissions P on rp.Permission_id = P.id WHERE ur.model_id = $user_id and (P.name = 'retail-price' or P.name = 'dealer-price');");


        $user_permission = $permisson[ 0 ]->PermissionName;

        if ($user_permission == "retail-price") {

            $field_name = "retail_price";
            $baseFieldName = "retail_price";

        } elseif ($user_permission == "dealer-price") {

            $field_name = "dealer_cost";
            $baseFieldName = "dealer_price";
        }

        $usepercentage = DB::table('users')->select('*')->where('id', $user_id)->get()->first();

        $per = 0;
        $retailper = 0;
        $baseper = 0;
        $retailbaseper = 0;
        $engineper = 0;
        $retailengineper = 0;

        $boatname = $input[ 'idBoats' ];

        // Get existing boat base percentage data (stored as JSON in the database)
        $product_base_percentage = is_string($usepercentage->product_base_percentage)
            ? json_decode($usepercentage->product_base_percentage, true)
            : $usepercentage->product_base_percentage;

        $product_base_retail_percentage = is_string($usepercentage->product_base_retail_percentage)
            ? json_decode($usepercentage->product_base_retail_percentage, true)
            : $usepercentage->product_base_retail_percentage;
        $product_engine_percentage = is_string($usepercentage->product_engine_percentage)
            ? json_decode($usepercentage->product_engine_percentage, true)
            : $usepercentage->product_engine_percentage;
        $product_engine_retail_percentage = is_string($usepercentage->product_engine_retail_percentage)
            ? json_decode($usepercentage->product_engine_retail_percentage, true)
            : $usepercentage->product_engine_retail_percentage;
        $product_percentage = is_string($usepercentage->product_percentage)
            ? json_decode($usepercentage->product_percentage, true)
            : $usepercentage->product_percentage;

        $product_retail_percentage = is_string($usepercentage->product_retail_percentage)
            ? json_decode($usepercentage->product_retail_percentage, true)
            : $usepercentage->product_retail_percentage;

        $boat_modules = DB::table('boat_modules')
                          ->where('name', 'LIKE', '%' . $boatname . '%')->get()->first();

        $boat_id = $boat_modules->id;

        $per = $product_percentage[ $boat_id ] ?? 0;
        $retailper = $product_retail_percentage[ $boat_id ] ?? 0;
        $baseper = $product_base_percentage[ $boat_id ] ?? 0;
        $retailbaseper = $product_base_retail_percentage[ $boat_id ] ?? 0;
        $engineper = $product_engine_percentage[ $boat_id ] ?? 0;
        $retailengineper = $product_engine_retail_percentage[ $boat_id ] ?? 0;


        $userdealerpercentage = @$per;
        $userretailpercentage = @$retailper;

        $queryForBasePrice = DB::table('boat_models')->select('*')->where('id', $model_id)->first();

        $base_price = $queryForBasePrice->dealer_price;

        $final_base_price = ($baseper / 100) * $base_price;

        $dbaseprice = $base_price + $final_base_price;


        $base_priceretail = $queryForBasePrice->retail_price;

        $final_base_price_retail = ($retailbaseper / 100) * $base_priceretail;

        $retailbaseprice = $base_priceretail + $final_base_price_retail;

        $user_price = 0;

        $userselectedordersfromdb = DB::table('boat_order')
                                      ->where('order_id', $order_id)
                                      ->first()
            ->data;

        $userselectedordersfromdb = json_decode($userselectedordersfromdb);

        $datanew = [];
        foreach ($userselectedordersfromdb as $u) {
            $datanew[] = $u->id;
        }


        $userselectedordersfromdb = $datanew;

        $newspecs = array_diff($userselected, $userselectedordersfromdb);

        //  print_r($newspecs); die;
        $selecteduseroptions = [];
        $modelidsdb = [];
        $pricewithdata = [];
        foreach ($userselected as $userelect) {

            $selectedoptions = [];
            $pwithd = [];

            /* $individualprice = DB::table('boat_models_options_specifications')->select('*')->where('id',
                 $userelect)->first();*/

            $individualprice = DB::table('boat_models_options_specifications')
                                 ->leftJoin('boat_models_options', 'boat_models_options.id', '=',
                                     'boat_models_options_specifications.model_options_id')
                                 ->select('boat_models_options_specifications.*', 'boat_models_options.name')
                                 ->where('boat_models_options_specifications.id', $userelect)->get()->first();

            $original_value = $individualprice->dealer_cost;

            $pwithd[ 'id' ] = $userelect;

            $pwithd[ 'base_price_dealer' ] = round($dbaseprice, 2);
            $pwithd[ 'base_price_retail' ] = round($retailbaseprice, 2);


            $enginename = $individualprice->name;
            $enchinecheck = strpos($enginename, "Engine");

            if ($enchinecheck == true) {

                $dealerpercent = ($engineper / 100) * (float)$individualprice->dealer_cost;

                $dealerprice = ((float)$individualprice->dealer_cost + $dealerpercent);

                $retailpercent = ($retailengineper / 100) * (float)$individualprice->retail_price;

                $retailprice = ((float)$individualprice->retail_price + $retailpercent);

                $pwithd[ 'retail_price' ] = round($retailprice, 2);
                $pwithd[ 'dealer_cost' ] = round($dealerprice, 2);

                $user_price += $dealerprice;

            } else {

                $dealerpercent = ($userdealerpercentage / 100) * (float)$individualprice->dealer_cost;

                $dealerprice = ((float)$individualprice->dealer_cost + $dealerpercent);

                $retailpercent = ($userretailpercentage / 100) * (float)$individualprice->retail_price;

                $retailprice = ((float)$individualprice->retail_price + $retailpercent);

                $pwithd[ 'retail_price' ] = round($retailprice, 2);
                $pwithd[ 'dealer_cost' ] = round($dealerprice, 2);

                $user_price += $dealerprice;

            }


            $pricewithdata[] = $pwithd;
            /* if ($userpercentage != "") {

                 $newprice = ($userpercentage / 100) * $original_value;

                 $new_price = (float)($newprice + $original_value);
             }
             $user_price += $new_price;*/

            if (in_array($userelect, $userselectedordersfromdb)) {

                //Do nothing
                $modelidsdb[] = $individualprice->model_options_id;

            } else {
                $selectedoptions[ 'model_id' ] = $individualprice->model_options_id;
                $selectedoptions[ 'description' ] = $individualprice->description;
                $selectedoptions[ 'spec_id' ] = $individualprice->id;

                $selecteduseroptions[] = $selectedoptions;
            }
        }

        $groupselected = array();

        foreach ($selecteduseroptions as $value) {
            $groupselected[ $value[ 'model_id' ] ][] = $value;
        }
        //   $base_price = $queryForBasePrice->$baseFieldName;

        // $final_base_price = ($userpercentage / 100) * $base_price;
        $final_price = (float)($user_price + $base_price + $final_base_price);

        //Adding Admin Logs

        $orders = DB::table('boat_order')
                    ->where('order_id', $id)
                    ->get();

        $existingJson = json_decode($orders[ 0 ]->data, true);
        $existingOrderId = [];
        foreach ($existingJson as $value) {
            $existingOrderId[] = $value[ 'id' ];
        }
        $boatDiffArray = array_diff($existingOrderId, $userselected);
        $boatDiffValue = array_values($boatDiffArray);
        $boatDiffQuery = DB::table('boat_models_options_specifications')
                           ->whereIn('id', $boatDiffValue)
                           ->get()->toArray();

        $deletedLogs = '';
        foreach ($boatDiffQuery as $boatDiffValue) {
            //$deletedLogs.= $boatDiffValue->description.' is Removed<br>';
            $boatDiffParent = DB::table('boat_models_options')
                                ->select('name')
                                ->where(['id' => $boatDiffValue->model_options_id])
                                ->first();

            foreach ($boatDiffParent as $value) {
                $modelname = str_replace("Manufacturer Options for", "", $value);
                $modelname = str_replace("(Must Select 1)", "", $modelname);
                $modelname = str_replace("(Must Select 1)", "", $modelname);
                $modelname = str_replace("(Select 0 or more)", "", $modelname);
                $modelname = str_replace("(Select 0 or 1)", "", $modelname);
                $modelname = str_replace("(Must Select at least 1)", "", $modelname);
                $deletedLogs .= 'Removed <b>' . $modelname . '</b> with Option Selected: ' . $boatDiffValue->description . '<br>';
            }
        }
        /*  $engineSN = DB::table('boat_order')->select('order_id', 'engine_no')
                      ->where(['engine_no' => $engine_no])
                      ->first();
          $hullSN = DB::table('boat_order')->select('order_id', 'hull_id')
                      ->where(['hull_id' => $hull_id])
                      ->first();*/
//        $existingHullID = $orders[ 0 ]->hull_id;
//        $hullSNValue = [];
//        foreach ($hullSN as $item) {
//            $check = $item->hull_id;
//            if ($check == null) {
//                continue;
//            }
//            $hullSNValue[ $item->order_id ] = $item->hull_id;
//        }
//        $setKey = array_values($hullSNValue);
//        $hullSearch = in_array($hull_id, $setKey);

        //  $editdcid = $dc_id == $orders[ 0 ]->dc_id ? "" : " <br />Changed DC ID From " . $orders[ 0 ]->dc_id . " To " . $dc_id;
        //   $editmfgstat = $mfg_status == $orders[ 0 ]->mfg_status ? "" : " <br />Changed Mfg Status From " . $orders[ 0 ]->mfg_status . " To " . $mfg_status;
        $editcolor = $col == $orders[ 0 ]->color ? "" : " <br />Changed Color From " . $orders[ 0 ]->color . " To " . $col;
        $editengine = $eng == $orders[ 0 ]->engine ? "" : " <br />Changed Engine From " . $orders[ 0 ]->engine . " To " . $eng;

        //   $editunique = $unique_id == $orders[ 0 ]->unique_id ? "" : " <br />Changed Unique ID From " . $orders[ 0 ]->unique_id . " To " . $unique_id;
        //   $edittrailer = $trailer_id == $orders[ 0 ]->trailer_id ? "" : " <br />Changed Trailer SN From " . $orders[ 0 ]->trailer_id . " To " . $trailer_id;
        //   $editMfgValue = $mfgValue == $orders[ 0 ]->mfg_no ? '' : "<br/> Changed Mfg# from " . $orders[ 0 ]->mfg_no . " To " . $mfgValue;
        //   $editPoValue = $poValue == $orders[ 0 ]->po ? '' : "<br/> Changed PO# from " . $orders[ 0 ]->po . " To " . $poValue;
        //   $editDateDelivered = $dateDelivered == $orders[ 0 ]->date_delivered ? '' : "<br/> Changed Date Delivered from " . $orders[ 0 ]->date_delivered . " To " . $dateDelivered;

        /*$editreq_ship = "";
        $editplanned_pre_prod = "";
        $editest_ship = "";
        if (preg_match("/[1-9]/", $input[ 'req_ship' ])) {
            $editreq_ship = $input[ 'req_ship' ] == date('Y-m-d', strtotime($orders[ 0 ]->req_ship)) ? "" : " <br />Changed Req Ship
 From " . $orders[ 0 ]->req_ship . " To " . $input[ 'req_ship' ];
        }
        if (preg_match("/[1-9]/", $input[ 'planned_pre_prod' ])) {
            $editplanned_pre_prod = $input[ 'planned_pre_prod' ] == date('Y-m-d',
                strtotime($orders[ 0 ]->planned_pre_prod)) ? "" : " <br />Changed Planned Pre-Prod From " . $orders[ 0 ]->planned_pre_prod . " To " . $input[ 'planned_pre_prod' ];
        }
        if (preg_match("/[1-9]/", $input[ 'est_ship' ])) {
            $editest_ship = $input[ 'est_ship' ] == date('Y-m-d',
                strtotime($orders[ 0 ]->est_ship)) ? "" : " <br />Changed Est Ship From " . $orders[ 0 ]->est_ship . " To " . $input[ 'est_ship' ];
        }*/
        $addedspecs = '';
        $changedorderspec = '';
        foreach ($groupselected as $gselect) {

            $modelsnameoption = DB::table('boat_models_options')->select('name')->where('id',
                $gselect[ 0 ][ 'model_id' ])->first();
            $modelname = str_replace("Manufacturer Options for", "", $modelsnameoption->name);
            $modelname = str_replace("(Must Select 1)", "", $modelname);
            $modelname = str_replace("(Must Select 1)", "", $modelname);
            $modelname = str_replace("(Select 0 or more)", "", $modelname);
            $modelname = str_replace("(Select 0 or 1)", "", $modelname);
            $modelname = str_replace("(Must Select at least 1)", "", $modelname);


            foreach ($gselect as $gs) {

                if (in_array($gs[ 'model_id' ], $modelidsdb)) {

                    $changedorderspec .= " Modified <b>$modelname</b> To ";
                    $changedorderspec .= $gs[ 'description' ] . ", <br />";

                } else {
                    $addedspecs .= " Added <b>$modelname</b> with Option Selected: ";
                    $addedspecs .= $gs[ 'description' ] . ", <br />";
                }
            }

            $addedspecs .= "";
        }

        $log = '';
        $name = Auth::user()->name;
        /* $log.= $name . " Updated  Order <br /><b> ORDER ID : " . $id . "</b>
         $editdcid $editmfgstat $editcolor $editengine $editunique $edittrailer $editMfgValue $editPoValue $editDateDelivered <br /> $addedspecs <br />$changedorderspec";*/


        $log .= $name . " Updated <b>Boat Order ID: " . $id . "</b><br>
        $editcolor $editengine $addedspecs $changedorderspec";
        $log .= "$deletedLogs";

        $dlog = "Updated <b>Boat Order ID: " . $id . "</b><br>
        $editcolor $editengine $addedspecs $changedorderspec";
        $dlog .= "$deletedLogs";
        \OrderLogActivity::OrderaddToLog($log, $type = 'order', $order_id, $dc_id);
        NotificationMessageCenter::adminNotification($orders[ 0 ]->user_id, $order_id, 'boat', $log, '#home');
        NotificationMessageCenter::userNotification($orders[ 0 ]->user_id, $order_id, 'boat', $dlog, '#home');

        //print_r($_POST); die;
        DB::update('update boat_order set total_amount=?,data=?,color=?,engine=?,updated_at=? where order_id = ?',
            [

                /* $req_ship,
                 $planned_pre_prod,
                 $est_ship,*/
                $final_price,
                // json_encode($userselected),
                json_encode($pricewithdata),
                $col,
                $eng,
                Carbon::now(),
                $order_id
            ]);
        DB::update('update invoices set amount = ?,updated_at=? where order_id = ?',
            [$final_price, Carbon::now(), $order_id]);


        $redirectpage = $input[ 'up' ];


        if ($redirectpage == "close") {

            return redirect('/admindashboard')->with('success', 'Order Updated successfully.');
        } elseif ($redirectpage == "stay") {
            return redirect('/admindashboard/' . $id . '/edit')->with('success', 'Order Updated successfully.');
        } else {

            return redirect('/admindashboard')->with('success', 'Order Updated successfully.');
        }
        //Send Email
        //     return redirect('/admindashboard')->with('success', 'Order Updated successfully.');
        //  return redirect()->route('admindashboard.index')
        //     ->with('success', 'Order updated successfully.');

    }

    public function updatequote(Request $request, $id)
    {
        $input = $request->all();

        $order_id = $id;
        $dc_id = $input[ 'dc_id' ];
        //  $mfg_status = $input[ 'mfg_status' ];
        $unique_id = $input[ 'unique_id' ];

        // $req_ship = $input[ 'req_ship' ] ? date('Y-m-d H:i:s', strtotime($input[ 'req_ship' ])) : 'NULL';

        // $planned_pre_prod = $input[ 'planned_pre_prod' ] ? date('Y-m-d H:i:s',
        //   strtotime($input[ 'planned_pre_prod' ])) : 'NULL';

        // $est_ship = $input[ 'est_ship' ] ? date('Y-m-d H:i:s', strtotime($input[ 'est_ship' ])) : 'NULL';

        //   $model_name = $input[ 'model_name' ];

        $model_id = $input[ 'model_id' ];

        //   $engine_no = $input[ 'engine_no' ];

        //   $hull_id = $input[ 'hull_id' ];

        //    $trailer_id = $input[ 'trailer_id' ];

        //  $mfgValue = $input[ 'mfg_no' ];
        $poValue = $input[ 'po' ];
        // $dateDelivered = $input[ 'date_delivered' ];

        $fields = implode(",", $input[ 'userspecs' ]);

        $color = DB::select("SELECT s.description FROM `boat_models_options_specifications` s,`boat_models_options` m WHERE (m.name like '%Main Panel%' OR m.name LIKE '%Hull Primary Panel%' OR m.name LIKE '%Railskin Color%')
                                       AND m.model_id = $model_id AND s.id IN ($fields) AND s.model_options_id = m.id");

        $engine = DB::select("SELECT s.description FROM `boat_models_options_specifications` s,`boat_models_options` m WHERE (m.name LIKE '%Engine%')
                                           AND m.model_id = $model_id AND s.id IN($fields) AND s.model_options_id = m.id");

        $col = empty($color[ 0 ]->description) ? 0 : $color[ 0 ]->description;
        $eng = empty($engine[ 0 ]->description) ? 0 : $engine[ 0 ]->description;;

        //echo $req_ship; die;
        $userdealerpercentage = $input[ 'percentage' ];

        $userretailpercentage = $input[ 'userretailpercentage' ];
        $userselected = $input[ 'userspecs' ];

        $user_id = $input[ 'user_ids' ];


        $permisson = DB::select("SELECT R.name AS RoleName ,P.id As PermissionID, P.name AS PermissionName FROM model_has_roles ur INNER JOIN roles R on ur.role_id = R.id INNER JOIN role_has_permissions rp on R.id = rp.role_id INNER JOIN permissions P on rp.Permission_id = P.id WHERE ur.model_id = $user_id and (P.name = 'retail-price' or P.name = 'dealer-price');");


        $user_permission = $permisson[ 0 ]->PermissionName;

        if ($user_permission == "retail-price") {

            $field_name = "retail_price";
            $baseFieldName = "retail_price";

        } elseif ($user_permission == "dealer-price") {

            $field_name = "dealer_cost";
            $baseFieldName = "dealer_price";
        }

        $usepercentage = DB::table('users')->select('*')->where('id', $user_id)->get()->first();

        $per = 0;
        $retailper = 0;
        $baseper = 0;
        $retailbaseper = 0;
        $engineper = 0;
        $retailengineper = 0;

        $boatname = $input[ 'idBoats' ];

        // Get existing boat base percentage data (stored as JSON in the database)
        $product_base_percentage = is_string($usepercentage->product_base_percentage)
            ? json_decode($usepercentage->product_base_percentage, true)
            : $usepercentage->product_base_percentage;

        $product_base_retail_percentage = is_string($usepercentage->product_base_retail_percentage)
            ? json_decode($usepercentage->product_base_retail_percentage, true)
            : $usepercentage->product_base_retail_percentage;
        $product_engine_percentage = is_string($usepercentage->product_engine_percentage)
            ? json_decode($usepercentage->product_engine_percentage, true)
            : $usepercentage->product_engine_percentage;
        $product_engine_retail_percentage = is_string($usepercentage->product_engine_retail_percentage)
            ? json_decode($usepercentage->product_engine_retail_percentage, true)
            : $usepercentage->product_engine_retail_percentage;
        $product_percentage = is_string($usepercentage->product_percentage)
            ? json_decode($usepercentage->product_percentage, true)
            : $usepercentage->product_percentage;

        $product_retail_percentage = is_string($usepercentage->product_retail_percentage)
            ? json_decode($usepercentage->product_retail_percentage, true)
            : $usepercentage->product_retail_percentage;

        $boat_modules = DB::table('boat_modules')
                          ->where('name', 'LIKE', '%' . $boatname . '%')->get()->first();

        $boat_id = $boat_modules->id;

        $per = $product_percentage[ $boat_id ] ?? 0;
        $retailper = $product_retail_percentage[ $boat_id ] ?? 0;
        $baseper = $product_base_percentage[ $boat_id ] ?? 0;
        $retailbaseper = $product_base_retail_percentage[ $boat_id ] ?? 0;
        $engineper = $product_engine_percentage[ $boat_id ] ?? 0;
        $retailengineper = $product_engine_retail_percentage[ $boat_id ] ?? 0;

        $userdealerpercentage = @$per;
        $userretailpercentage = @$retailper;

        $queryForBasePrice = DB::table('boat_models')->select('*')->where('id', $model_id)->first();

        $base_price = $queryForBasePrice->dealer_price;

        $final_base_price = ($baseper / 100) * $base_price;

        $dbaseprice = $base_price + $final_base_price;


        $base_priceretail = $queryForBasePrice->retail_price;

        $final_base_price_retail = ($retailbaseper / 100) * $base_priceretail;

        $retailbaseprice = $base_priceretail + $final_base_price_retail;

        $user_price = 0;

        $userselectedordersfromdb = DB::table('boat_quote')
                                      ->where('order_id', $order_id)
                                      ->first()
            ->data;

        $userselectedordersfromdb = json_decode($userselectedordersfromdb);

        $datanew = [];
        foreach ($userselectedordersfromdb as $u) {
            $datanew[] = $u->id;
        }


        $userselectedordersfromdb = $datanew;

        $newspecs = array_diff($userselected, $userselectedordersfromdb);

        //  print_r($newspecs); die;
        $selecteduseroptions = [];
        $modelidsdb = [];
        $pricewithdata = [];
        foreach ($userselected as $userelect) {

            $selectedoptions = [];
            $pwithd = [];

            /* $individualprice = DB::table('boat_models_options_specifications')->select('*')->where('id',
                 $userelect)->first();*/

            $individualprice = DB::table('boat_models_options_specifications')
                                 ->leftJoin('boat_models_options', 'boat_models_options.id', '=',
                                     'boat_models_options_specifications.model_options_id')
                                 ->select('boat_models_options_specifications.*', 'boat_models_options.name')
                                 ->where('boat_models_options_specifications.id', $userelect)->get()->first();

            $original_value = $individualprice->dealer_cost;

            $pwithd[ 'id' ] = $userelect;

            $pwithd[ 'base_price_dealer' ] = round($dbaseprice, 2);
            $pwithd[ 'base_price_retail' ] = round($retailbaseprice, 2);


            $enginename = $individualprice->name;
            $enchinecheck = strpos($enginename, "Engine");

            if ($enchinecheck == true) {

                $dealerpercent = ($engineper / 100) * (float)$individualprice->dealer_cost;

                $dealerprice = ((float)$individualprice->dealer_cost + $dealerpercent);

                $retailpercent = ($retailengineper / 100) * (float)$individualprice->retail_price;

                $retailprice = ((float)$individualprice->retail_price + $retailpercent);

                $pwithd[ 'retail_price' ] = round($retailprice, 2);
                $pwithd[ 'dealer_cost' ] = round($dealerprice, 2);

                $user_price += $dealerprice;

            } else {

                $dealerpercent = ($userdealerpercentage / 100) * (float)$individualprice->dealer_cost;

                $dealerprice = ((float)$individualprice->dealer_cost + $dealerpercent);

                $retailpercent = ($userretailpercentage / 100) * (float)$individualprice->retail_price;

                $retailprice = ((float)$individualprice->retail_price + $retailpercent);

                $pwithd[ 'retail_price' ] = round($retailprice, 2);
                $pwithd[ 'dealer_cost' ] = round($dealerprice, 2);

                $user_price += $dealerprice;

            }


            $pricewithdata[] = $pwithd;
            /* if ($userpercentage != "") {

                 $newprice = ($userpercentage / 100) * $original_value;

                 $new_price = (float)($newprice + $original_value);
             }
             $user_price += $new_price;*/

            if (in_array($userelect, $userselectedordersfromdb)) {

                //Do nothing
                $modelidsdb[] = $individualprice->model_options_id;

            } else {
                $selectedoptions[ 'model_id' ] = $individualprice->model_options_id;
                $selectedoptions[ 'description' ] = $individualprice->description;
                $selectedoptions[ 'spec_id' ] = $individualprice->id;

                $selecteduseroptions[] = $selectedoptions;
            }
        }

        $groupselected = array();

        foreach ($selecteduseroptions as $value) {
            $groupselected[ $value[ 'model_id' ] ][] = $value;
        }
        //   $base_price = $queryForBasePrice->$baseFieldName;

        // $final_base_price = ($userpercentage / 100) * $base_price;
        $final_price = (float)($user_price + $base_price + $final_base_price);

        //Adding Admin Logs

        $orders = DB::table('boat_quote')
                    ->where('order_id', $id)
                    ->get();

        $existingJson = json_decode($orders[ 0 ]->data, true);
        $existingOrderId = [];
        foreach ($existingJson as $value) {
            $existingOrderId[] = $value[ 'id' ];
        }
        $boatDiffArray = array_diff($existingOrderId, $userselected);
        $boatDiffValue = array_values($boatDiffArray);
        $boatDiffQuery = DB::table('boat_models_options_specifications')
                           ->whereIn('id', $boatDiffValue)
                           ->get()->toArray();

        $deletedLogs = '';
        foreach ($boatDiffQuery as $boatDiffValue) {
            //$deletedLogs.= $boatDiffValue->description.' is Removed<br>';
            $boatDiffParent = DB::table('boat_models_options')
                                ->select('name')
                                ->where(['id' => $boatDiffValue->model_options_id])
                                ->first();

            foreach ($boatDiffParent as $value) {
                $modelname = str_replace("Manufacturer Options for", "", $value);
                $modelname = str_replace("(Must Select 1)", "", $modelname);
                $modelname = str_replace("(Must Select 1)", "", $modelname);
                $modelname = str_replace("(Select 0 or more)", "", $modelname);
                $modelname = str_replace("(Select 0 or 1)", "", $modelname);
                $modelname = str_replace("(Must Select at least 1)", "", $modelname);
                $deletedLogs .= 'Removed <b>' . $modelname . '</b> with Option Selected: ' . $boatDiffValue->description . '<br>';
            }
        }

        $editcolor = $col == $orders[ 0 ]->color ? "" : " <br />Changed Color From " . $orders[ 0 ]->color . " To " . $col;
        $editengine = $eng == $orders[ 0 ]->engine ? "" : " <br />Changed Engine From " . $orders[ 0 ]->engine . " To " . $eng;

        $editunique = $unique_id == $orders[ 0 ]->unique_id ? "" : " <br />Changed Unique ID From " . $orders[ 0 ]->unique_id . " To " . $unique_id;

        $editPoValue = $poValue == $orders[ 0 ]->po ? '' : "<br/> Changed PO# from " . $orders[ 0 ]->po . " To " . $poValue;


        $addedspecs = '';
        $changedorderspec = '';
        foreach ($groupselected as $gselect) {

            $modelsnameoption = DB::table('boat_models_options')->select('name')->where('id',
                $gselect[ 0 ][ 'model_id' ])->first();
            $modelname = str_replace("Manufacturer Options for", "", $modelsnameoption->name);
            $modelname = str_replace("(Must Select 1)", "", $modelname);
            $modelname = str_replace("(Must Select 1)", "", $modelname);
            $modelname = str_replace("(Select 0 or more)", "", $modelname);
            $modelname = str_replace("(Select 0 or 1)", "", $modelname);
            $modelname = str_replace("(Must Select at least 1)", "", $modelname);


            foreach ($gselect as $gs) {

                if (in_array($gs[ 'model_id' ], $modelidsdb)) {

                    $changedorderspec .= " Modified <b>$modelname</b> To ";
                    $changedorderspec .= $gs[ 'description' ] . ", <br />";

                } else {
                    $addedspecs .= " Added <b>$modelname</b> with Option Selected: ";
                    $addedspecs .= $gs[ 'description' ] . ", <br />";
                }
            }

            $addedspecs .= "";
        }

        $log = '';
        $name = Auth::user()->name;
        /* $log.= $name . " Updated  Order <br /><b> ORDER ID : " . $id . "</b>
         $editdcid $editmfgstat $editcolor $editengine $editunique $edittrailer $editMfgValue $editPoValue $editDateDelivered <br /> $addedspecs <br />$changedorderspec";*/


        $log .= $name . " Updated <b>Boat Quote ID: " . $id . "</b><br>
        $editcolor $editengine $addedspecs $changedorderspec";
        $log .= "$deletedLogs";
        \OrderLogActivity::OrderaddToLog($log, $type = 'order', $order_id, $dc_id);

        //print_r($_POST); die;
        DB::update('update boat_quote set total_amount=?,data=?,color=?,engine=?,unique_id=?,po=?,updated_at=? where order_id = ?',
            [

                /* $req_ship,
                 $planned_pre_prod,
                 $est_ship,*/
                $final_price,
                // json_encode($userselected),
                json_encode($pricewithdata),
                $col,
                $eng,
                $unique_id,
                $poValue,
                Carbon::now(),
                $order_id
            ]);
        DB::update('update quote_invoices set amount = ?,updated_at=? where order_id = ?',
            [$final_price, Carbon::now(), $order_id]);


        $redirectpage = $input[ 'up' ];


        if ($redirectpage == "close") {

            return redirect('/admindashboard')->with('success', 'Order Updated successfully.');
        } elseif ($redirectpage == "stay") {
            return redirect('/admindashboard/' . $id . '/editquote')->with('success', 'Order Updated successfully.');
        } else {

            return redirect('/admindashboard')->with('success', 'Order Updated successfully.');
        }
        //Send Email
        //     return redirect('/admindashboard')->with('success', 'Order Updated successfully.');
        //  return redirect()->route('admindashboard.index')
        //     ->with('success', 'Order updated successfully.');

    }

    public function UpdateRest(Request $request, $id)
    {
        $input = $request->all();

        $order_id = $id;
        $dc_id = $input[ 'dc_id' ];
        $mfg_status = $input[ 'mfg_status' ];
        $unique_id = $input[ 'unique_id' ];


        $engine_no = $input[ 'engine_no' ];

        $hull_id = $input[ 'hull_id' ];

        $trailer_id = $input[ 'trailer_id' ];

        $mfgValue = $input[ 'mfg_no' ];
        $poValue = $input[ 'po' ];
        $dateDelivered = $input[ 'date_delivered' ];

        $redirectpage = $input[ 'up' ];

        $statusupdateemail = @$input[ 'statusupdateemail' ];
        //Adding Admin Logs

        $shipping = $input[ 'shipping_location' ];
        $orders = DB::table('boat_order')
                    ->where('order_id', $id)
                    ->get();

        $engineSN = DB::table('boat_order')->select('order_id', 'engine_no')
                      ->where(['engine_no' => $engine_no])
                      ->where('engine_no', '<>', '')
                      ->where('order_id', '!=', $id)
                      ->first();


        $hullSN = DB::table('boat_order')->select('order_id', 'hull_id')
                    ->where(['hull_id' => $hull_id])
                    ->where('hull_id', '<>', '')
                    ->where('order_id', '!=', $id)
                    ->first();

        $mfgcheck = DB::table('boat_order')->select('order_id', 'mfg_no')
                      ->where(['mfg_no' => $mfgValue])
                      ->where('mfg_no', '<>', '')
                      ->where('order_id', '!=', $id)
                      ->first();

        $trailercheck = DB::table('boat_order')->select('order_id', 'trailer_id')
                          ->where(['trailer_id' => $trailer_id])
                          ->where('trailer_id', '<>', '')
                          ->where('order_id', '!=', $id)
                          ->first();

        if (@$engineSN) {
            return redirect('/admindashboard/' . $id . '/edit')->with('danger', 'Engine SN already exists.');
        }
        if (@$hullSN) {
            return redirect('/admindashboard/' . $id . '/edit')->with('danger', 'Hull SN already exists.');
        }
        if (@$mfgcheck) {
            return redirect('/admindashboard/' . $id . '/edit')->with('danger',
                'MFG # already exits. in OrderID : ' . $mfgcheck->order_id);
        }

        if (@$trailercheck) {
            return redirect('/admindashboard/' . $id . '/edit')->with('danger',
                'Trailer SN already exits. in OrderID : ' . $trailercheck->order_id);
        }
        $editdcid = $dc_id == $orders[ 0 ]->dc_id ? "" : " <br />Changed DC ID From " . $orders[ 0 ]->dc_id . " To " . $dc_id;
        $editmfgstat = $mfg_status == $orders[ 0 ]->mfg_status ? "" : " <br />Changed Mfg Status From " . $orders[ 0 ]->mfg_status . " To " . $mfg_status;

        // $editengine = $eng == $orders[ 0 ]->engine ? "" : " <br />Changed Engine From " . $orders[ 0 ]->engine . " To " . $eng;

        $editunique = $unique_id == $orders[ 0 ]->unique_id ? "" : " <br />Changed Unique ID From " . $orders[ 0 ]->unique_id . " To " . $unique_id;
        $edittrailer = $trailer_id == $orders[ 0 ]->trailer_id ? "" : " <br />Changed Trailer SN From " . $orders[ 0 ]->trailer_id . " To " . $trailer_id;
        $editMfgValue = $mfgValue == $orders[ 0 ]->mfg_no ? '' : "<br/> Changed Mfg# from " . $orders[ 0 ]->mfg_no . " To " . $mfgValue;
        $editPoValue = $poValue == $orders[ 0 ]->po ? '' : "<br/> Changed PO# from " . $orders[ 0 ]->po . " To " . $poValue;
        $editDateDelivered = $dateDelivered == $orders[ 0 ]->date_delivered ? '' : "<br/> Changed Date Delivered from " . $orders[ 0 ]->date_delivered . " To " . $dateDelivered;


        $log = '';
        $dlog = '';
        $log .= Auth::user()->name . " Updated  <b>Boat Order ID: " . $id . "</b>
        $editdcid $editmfgstat $editunique $edittrailer $editMfgValue $editPoValue $editDateDelivered";

        $dlog .= "Updated  <b>Boat Order ID: " . $id . "</b>
        $editdcid $editmfgstat $editunique $edittrailer $editMfgValue $editPoValue $editDateDelivered";

        //DB::enableQueryLog();
        //print_r($_POST); die;
        DB::update('update boat_order set dc_id = ?,mfg_status=?,unique_id=?,engine_no=?,
                      /*engine_no=?,hull_id=?,*/trailer_id=?,mfg_no=?,po=?,date_delivered=?,shipping=?,updated_at=? where order_id = ?',
            [
                $dc_id,
                $mfg_status,
                $unique_id,
                $engine_no,
                /*$engine_no,*/
                /*$hull_id,*/
                $trailer_id,
                $mfgValue,
                $poValue,
                $dateDelivered,
                $shipping,
                Carbon::now(),
                $order_id
            ]);


        //Send Email
        //1. Email Not Required
        if ($orders[ 0 ]->mfg_status == $mfg_status) {
        } else {
            //Email is Required
            $email = [];
            $emailQuery = DB::table('email_preferences_user')->select('user_id', 'email')
                            ->where(['type' => 'boat', 'user_id' => $orders[ 0 ]->user_id,])->get()->toArray();
            $getUser = DB::table('users')->select('id', 'name', 'parent_company')
                         ->where('id', $orders[ 0 ]->user_id)->first();
            $child = array_filter($emailQuery);
            if (empty($child)) {
                $updated_emails = DB::table('email_preferences_user')->select('email')
                                    ->where(['user_id' => $getUser->parent_company, 'type' => 'boat'])
                                    ->get()->toArray();
                foreach ($updated_emails as $value) {
                    $email[] = trim($value->email);
                }
            }
            foreach ($emailQuery as $value) {
                $email[] = trim($value->email);
            }

            $data = [
                'email'    => $email,
                'name'     => $getUser->name,
                'order_id' => $id,
                'subject'  => env('APP_NAME') . " - Notification for Boat Order ID: " . $id,
                'message'  => '<div>Hey ' . ucfirst($getUser->name) . ',</div><br>
                                <div>Your status for Boat Order ID: ' . $id . ' has been updated to Status: ' . $mfg_status . '.</div><br>
                                <div>Please log in to ' . env('APP_URL') . ' for more details. </div>
                                <br><div>Regards,</div>
                                <div>' . env('APP_NAME') . ' Team</div>',
                'content'  => [
                    'order_id'  => $id,
                    'status'    => $mfg_status,
                    'user_name' => ucfirst($getUser->name),
                ],
            ];

            try {
                if ($statusupdateemail == 1) {

                    $userId = $orders[ 0 ]->user_id;

                    $parentusercheck = User::find($userId);

                    if (@$parentusercheck->parent_company == 0) {

                        $parentid = $userId;
                    } else {

                        $parentid = $parentusercheck->parent_company;
                    }

                    $checksendemail = User::find($parentid);

                    if ($checksendemail == 1) {
                        EmailTemplatesController::sendEmail($data, "update_boat_order", "dealer");

                        /*
                        Mail::send([], [], function ($message) use ($data) {
                            $message->to($data[ 'email' ])
                                    ->subject($data[ 'subject' ])->addPart($data[ 'message' ], 'text/html');
                        });*/
                        EmailLogs::sendLogs($getUser->id, $id, 'boat', $data[ 'email' ], $data[ 'subject' ],
                            $data[ 'message' ]);
                    }
                }
            } catch (\Exception $e) {
                abort(403, 'Your data is saved. However, there are issues with email');
            }

        }

        $engine_noCheck = false;
        $hull_idCheck = false;

        if ($engineSN == null) {
            DB::table('boat_order')->where('order_id', $order_id)->update(['engine_no' => $engine_no]);
            $log .= $engine_no == $orders[ 0 ]->engine_no ? "" : " <br />Changed Engine SN From " . $orders[ 0 ]->engine_no . " To " . $engine_no;
            $dlog .= $engine_no == $orders[ 0 ]->engine_no ? "" : " <br />Changed Engine SN From " . $orders[ 0 ]->engine_no . " To " . $engine_no;
        } elseif ($engine_no == $orders[ 0 ]->engine_no) {
            //return redirect('/admindashboard')->with('success', 'Order Updated successfully.1');
        } elseif ($engine_no == null) {
            DB::table('boat_order')->where('order_id', $order_id)->update(['engine_no' => $engine_no]);
            $log .= $engine_no == $orders[ 0 ]->engine_no ? "" : " <br />Changed Engine SN From " . $orders[ 0 ]->engine_no . " To " . $engine_no;

            $dlog .= $engine_no == $orders[ 0 ]->engine_no ? "" : " <br />Changed Engine SN From " . $orders[ 0 ]->engine_no . " To " . $engine_no;
        } else {
            $engine_noCheck = true;
        } //
        if ($hullSN == null) {
            if (str_contains($hull_id, ' ')) {
                return redirect('/admindashboard/' . $id . '/edit')->with('danger', 'Hull SN Invalid.');
            }
            DB::table('boat_order')->where('order_id', $order_id)->update(['hull_id' => $hull_id]);
            $log .= $hull_id == $orders[ 0 ]->hull_id ? "" : " <br />Changed Hull SN From " . $orders[ 0 ]->hull_id . " To " . $hull_id;

            $dlog .= $hull_id == $orders[ 0 ]->hull_id ? "" : " <br />Changed Hull SN From " . $orders[ 0 ]->hull_id . " To " . $hull_id;

        } elseif ($hull_id == $orders[ 0 ]->hull_id) {
            //return redirect('/admindashboard')->with('success', 'Order Updated successfully.4');
        } elseif ($hull_id == null) {
            DB::table('boat_order')->where('order_id', $order_id)->update(['hull_id' => $hull_id]);
            $log .= $hull_id == $orders[ 0 ]->hull_id ? "" : " <br />Changed Hull SN From " . $orders[ 0 ]->hull_id . " To " . $hull_id;

            $dlog .= $hull_id == $orders[ 0 ]->hull_id ? "" : " <br />Changed Hull SN From " . $orders[ 0 ]->hull_id . " To " . $hull_id;
        } else {
            $hull_idCheck = true;
        } //

        \OrderLogActivity::OrderaddToLog($log, $type = 'order', $order_id, $dc_id);

        NotificationMessageCenter::adminNotification($orders[ 0 ]->user_id, $order_id, 'boat', $log, '#home');
        NotificationMessageCenter::userNotification($orders[ 0 ]->user_id, $order_id, 'boat', $dlog, '#home');
        if ($engine_noCheck) {
            return redirect('/admindashboard/' . $id . '/edit')->with('danger', 'Engine SN already exists.');
        } elseif ($hull_idCheck) {
            return redirect('/admindashboard/' . $id . '/edit')->with('danger', 'Hull SN already exists.');
        }
        if ($redirectpage == "close") {

            return redirect('/admindashboard')->with('success', 'Order Updated successfully.');
        } elseif ($redirectpage == "stay") {
            return redirect('/admindashboard/' . $id . '/edit')->with('success', 'Order Updated successfully.');
        } else {

            return redirect('/admindashboard')->with('success', 'Order Updated successfully.');
        }
        //  return redirect()->route('admindashboard.index')
        //     ->with('success', 'Order updated successfully.');

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     * @return Renderable
     */
    public function destroy($id)
    {
        dump($id);
    }

    public function InvoiceTransactions(Request $request)
    {


        parse_str($_POST[ 'data' ], $paymentarray);
        // print_r($paymentarray); die;
        $inserttransactions = Transactions::InserTransactions($paymentarray);
        $transaction_id = $paymentarray[ 'tid' ];
        $invoice_id = $paymentarray[ 'invoice_id' ];
        $user_id = $paymentarray[ 'user_id' ];
        $amountd = $paymentarray[ 'amount' ];
        //$transaction_fees = $paymentarray[ 'transactionfees' ];
        $payment_method = $paymentarray[ 'paymentmethod' ];
        $currency = $paymentarray[ 'currency' ];
        $date_added = date('Y-m-d H:m:s', strtotime($paymentarray[ 'date_added' ]));
        //   $date_added = date('y-m-d');
        $bank_account = $paymentarray[ 'bank_account' ];
        $internal_invoice_reference = $paymentarray[ 'internal_invoice_reference' ];

        $name = Auth::user()->name;
        $log = $name . " Created New Transaction For <b>Boat Order ID: " . $paymentarray[ 'order_id' ] . "</b><br />
            Date: <b>$date_added</b><br />Amount: <b>$amountd</b><br />Payment Method: <b>$payment_method</b><br />
            Currency: <b>$currency</b><br />Transaction ID: <b>$transaction_id</b>";

        $dealerlog = "Created New Transaction For <b>Boat Order ID: " . $paymentarray[ 'order_id' ] . "</b><br />
            Date: <b>$date_added</b><br />Amount: <b>$amountd</b><br />Payment Method: <b>$payment_method</b><br />
            Currency: <b>$currency</b><br />Transaction ID: <b>$transaction_id</b>";

//        $dcid = DB::table('boat_order')
//                  ->where('order_id', $paymentarray[ 'order_id' ])
//                  ->first()
//            ->dc_id;
        $dcid = DB::table('boat_order')
                  ->where('order_id', $paymentarray[ 'order_id' ])
                  ->first();
        $logDcId = $dcid->dc_id;
        \OrderLogActivity::OrderaddToLog($log, $type = 'order', $paymentarray[ 'order_id' ], $logDcId);

        NotificationMessageCenter::adminNotification($dcid->user_id, $dcid->order_id, 'boat', $log, '#profile');
        NotificationMessageCenter::userNotification($dcid->user_id, $dcid->order_id, 'boat', $dealerlog, '#invoice');


        $trtoappend = '<tr id="trans' . $inserttransactions . '"> <td>' . $date_added . '</td>
                                    <td>' . $payment_method . '</td>
                                    <td>' . $transaction_id . '</td>
                                    <td>' . $amountd . '</td>
                                    <td>' . strtoupper($currency) . '</td>
<td><input class="btn btn-danger" onclick="return confirm("Are you Sure")" type="submit" value="Delete" id="del_' . $inserttransactions . '"></td>
                                </tr>';
        if ($inserttransactions) {
            return response()->json($trtoappend);
        }
    }

    public function EditInvoiceTransactions(Request $request)
    {


        $paymentarray = $request->all();

        $transactionid = $paymentarray[ 'transactionid' ];

        $payment_method = $paymentarray[ 'paymentmethod' ];

        $date_added = date('Y-m-d H:m:s', strtotime($paymentarray[ 'date_added' ]));
        $transaction_id = $paymentarray[ 'transaction_id' ];

        $bank_account = $paymentarray[ 'bankaccountid' ];

        $internal_reference = $paymentarray[ 'internal_reference' ];


        $transaction = DB::table('payment_transactions')
                         ->where('id', $transactionid)
                         ->get()->first();


        $editdate = date('Y-m-d', strtotime($paymentarray[ 'date_added' ])) == date('Y-m-d',
            strtotime($transaction->date_added)) ? "" : " <br />Changed Date  From " . date('Y-m-d',
                strtotime($transaction->date_added)) . " To " . date('Y-m-d', strtotime($paymentarray[ 'date_added' ]));
        $editpaymentmethod = $payment_method == $transaction->payment_method ? "" : " <br />Changed Payment Method  From " . $transaction->payment_method . " To " . $payment_method;

        $edittransactionid = $transaction_id == $transaction->transaction_id ? "" : " <br />Changed Transaction ID  From " . $transaction->transaction_id . " To " . $transaction_id;

        $editinternalreference = $internal_reference == $transaction->internal_invoice_reference ? "" : " <br />Changed Internal Invoice Reference  From " . $transaction->internal_invoice_reference . " To " . $internal_reference;

        $editbankaccount = $bank_account == $transaction->bank_account ? "" : " <br />Changed Bank Account  From " . $transaction->bank_account . " To " . $bank_account;

        $name = Auth::user()->name;
        $log = $name . " Updated Transaction For <b>Boat Order ID: " . $transaction->invoice_id . "</b><br />
            <b>$editdate</b> $editpaymentmethod $edittransactionid $editinternalreference $editbankaccount";
        $dlog = "Updated Transaction For <b>Boat Order ID: " . $transaction->invoice_id . "</b><br />
            <b>$editdate</b> $editpaymentmethod $edittransactionid $editinternalreference $editbankaccount";
        $dcid = DB::table('boat_order')
                  ->select('order_id', 'dc_id')
                  ->where('invoice', $transaction->invoice_id)
                  ->first();


        \OrderLogActivity::OrderaddToLog($log, $type = 'order', $dcid->order_id, $dcid->dc_id);

        NotificationMessageCenter::adminNotification($transaction->user_id, $dcid->order_id, 'boat', $log, '#profile');
        NotificationMessageCenter::userNotification($transaction->user_id, $dcid->order_id, 'boat', $dlog, '#invoice');

        $specvalues = array(
            'transaction_id'             => $transaction_id,
            'payment_method'             => $payment_method,
            'date_added'                 => $date_added,
            'bank_account'               => $bank_account,
            'internal_invoice_reference' => $internal_reference,
            'updated_at'                 => Carbon::now()
        );

        $updatetransactionid = DB::table('payment_transactions')->where('id', $transactionid)->update($specvalues);

        if ($updatetransactionid) {
            return response()->json($updatetransactionid);
        }
    }

    public function TransactionDelete(Request $request)
    {

        if ($request->ajax()) {
            $input = $request->all();

            $tid = $input[ 'data' ];
            $tids = explode("_", $tid);
            $transactionid = $tids[ 1 ];

            $refundcheck = DB::table('refund_transactions')->select('id')
                             ->where('payment_transaction_id', $transactionid)->get()->toArray();

            if (count($refundcheck) > 0) {
                return response()->json("no");
            }

            $transactioniddb = DB::table('payment_transactions')
                                 ->where('id', $transactionid)
                                 ->first()
                ->transaction_id;
            DB::table('payment_transactions')
              ->where('id', $transactionid)
              ->delete();

            $order_id = $input[ 'order_id' ];
            $invoice_id = $input[ 'invoice_id' ];
            $user_id = $input[ 'us_id' ];
            //$total_amount = $input[ 'tamount' ];

            $query = DB::table('boat_order')->select('total_amount')->where('order_id', $order_id)->first();
            $invoiceAmount = DB::table('invoice_items')->select('amount')
                               ->where('order_id', $order_id)->get()->toArray();
            $jsonSum = json_decode(json_encode($invoiceAmount), true);
            $sum = 0;
            foreach ($jsonSum as $add) {
                $sum += $add[ 'amount' ];
            }
            $total_amount = $query->total_amount + $sum;

            $name = Auth::user()->name;
            $log = $name . " Deleted Transaction For <b>Boat Order ID: " . $order_id . "</b><br />
                                ID: <b>$transactionid </b><br />Transaction ID: <b>$transactioniddb</b>";

            $dlog = "Deleted Transaction For <b>Boat Order ID: " . $order_id . "</b><br />
                                ID: <b>$transactionid </b><br />Transaction ID: <b>$transactioniddb</b>";

            $dcid = DB::table('boat_order')
                      ->where('order_id', $order_id)
                      ->first()
                ->dc_id;

            \OrderLogActivity::OrderaddToLog($log, $type = 'order', $order_id, $dcid);


            NotificationMessageCenter::adminNotification($input[ 'us_id' ], $input[ 'order_id' ], 'boat', $log,
                '#profile');
            NotificationMessageCenter::userNotification($input[ 'us_id' ], $input[ 'order_id' ], 'boat', $dlog,
                '#invoice');

            $transactions = DB::table('payment_transactions')
                              ->where('invoice_id', $invoice_id)
                              ->where('user_id', $user_id)->get()->toArray();

            $refundtransactions = DB::table('refund_transactions')
                                    ->where('invoice_id', $invoice_id)
                                    ->where('order_id', $order_id)->get()->toArray();

            $tr = 0;
            foreach ($transactions as $transaction) {

                $tr += $transaction->amount;
            }
            $balance_amount = ($total_amount - $tr);
            $rf = 0;
            foreach ($refundtransactions as $refundtransaction) {

                $rf += $refundtransaction->amount;

            }
            $balance_amount = "$" . $balance_amount + $rf;
        }

        return response()->json($balance_amount);

    }

    public function RefundDelete(Request $request)
    {

        if ($request->ajax()) {
            $input = $request->all();

            $tid = $input[ 'data' ];
            $tids = explode("_", $tid);
            $transactionid = $tids[ 1 ];
            $refundiddb = DB::table('refund_transactions')
                            ->where('id', $transactionid)
                            ->first();

            $traniddb = DB::table('payment_transactions')
                          ->where('id', $refundiddb->payment_transaction_id)
                          ->first()->transaction_id;


            DB::table('refund_transactions')
              ->where('id', $transactionid)
              ->delete();

            $name = Auth::user()->name;
            $log = $name . " Deleted Refund Transaction For <b> Boat Order ID: " . $refundiddb->order_id . "</b><br />
                                Refund ID: <b>$transactionid</b> <br />Refund Transaction ID: <b>$refundiddb->refundtransaction_id</b><br />
                                Invoice ID: <b>$refundiddb->invoice_id</b><br />Transaction ID: <b>$traniddb</b>";

            $dlog = "Deleted Refund Transaction For <b> Boat Order ID: " . $refundiddb->order_id . "</b><br />
                                Refund ID: <b>$transactionid</b> <br />Refund Transaction ID: <b>$refundiddb->refundtransaction_id</b><br />
                                Invoice ID: <b>$refundiddb->invoice_id</b><br />Transaction ID: <b>$traniddb</b>";

            $dcid = DB::table('boat_order')
                      ->where('order_id', $refundiddb->order_id)
                      ->first()
                ->dc_id;

            \OrderLogActivity::OrderaddToLog($log, $type = 'order', $refundiddb->order_id, $dcid);

            NotificationMessageCenter::adminNotification($refundiddb->user_id, $refundiddb->order_id, 'boat', $log,
                '#profile');
            NotificationMessageCenter::userNotification($refundiddb->user_id, $refundiddb->order_id, 'boat', $dlog,
                '#invoice');
            $order_id = $input[ 'order_id' ];
            $invoice_id = $input[ 'invoice_id' ];
            $user_id = $input[ 'us_id' ];
            $total_amount = $input[ 'tamount' ];

            $transactions = DB::table('payment_transactions')
                              ->where('invoice_id', $invoice_id)
                              ->where('user_id', $user_id)->get()->toArray();

            $refundtransactions = DB::table('refund_transactions')
                                    ->where('invoice_id', $invoice_id)
                                    ->where('order_id', $order_id)->get()->toArray();

            $tr = 0;
            foreach ($transactions as $transaction) {

                $tr += $transaction->amount;
            }
            $balance_amount = ($total_amount - $tr);
            $rf = 0;
            foreach ($refundtransactions as $refundtransaction) {

                $rf += $refundtransaction->amount;

            }
            $balance_amount = "$" . $balance_amount + $rf;
        }

        return response()->json($balance_amount);

    }

    public function DeleteOrder(Request $request)
    {

        if ($request->ajax()) {
            $input = $request->all();

            $tid = $input[ 'data' ];
            $tids = explode("_", $tid);
            $transactionid = $tids[ 1 ];

            $name = Auth::user()->name;
            $log = $name . " Deleted <b>Boat Order ID: " . $transactionid . "</b>";

            $dcid = DB::table('boat_order')
                      ->where('order_id', $transactionid)
                      ->first()
                ->dc_id;

            \OrderLogActivity::OrderaddToLog($log, $type = 'order', $transactionid, $dcid);

            /* DB::table('boat_order')
               ->where('order_id', $transactionid)
               ->delete();*/

            DB::update('update boat_order set delete_status=?,updated_at=? where order_id = ?',
                [
                    1,
                    Carbon::now(),
                    $transactionid
                ]);
        }

        return response()->json($request);

    }

    public function OrderSummary(Request $request)
    {

        if ($request->ajax()) {
            $input = $request->all();

            $order_id = $input[ 'order_id' ];
            $invoice_id = $input[ 'invoice_id' ];
            $user_id = $input[ 'us_id' ];
            $total_amount = $input[ 'tamount' ];
            //$query = DB::table('boat_order')->select('total_amount')->where('order_id', $order_id)->first();


            $transactions = DB::table('payment_transactions')
                              ->where('invoice_id', $invoice_id)
                              ->where('user_id', $user_id)->get()->toArray();

            $refundtransactions = DB::table('refund_transactions')
                                    ->where('invoice_id', $invoice_id)
                                    ->where('order_id', $order_id)->get()->toArray();

            $tr = 0;
            foreach ($transactions as $transaction) {

                $tr += $transaction->amount;
            }

            $balance_amount = ($total_amount - $tr);

            $rf = 0;
            foreach ($refundtransactions as $refundtransaction) {

                $rf += $refundtransaction->amount;

            }
            //For Invoice Items
            $invoiceItems = DB::table('invoice_items')
                              ->where('order_id', $order_id)->get()->toArray();

            $aitems = 0;
            foreach ($invoiceItems as $addtional_item) {

                $aitems += $addtional_item->amount;

            }
            $balance_amount = "$" . $balance_amount + $rf + $aitems;

            return response()->json($balance_amount);
        }
    }

    public function RefundDD(Request $request)
    {

        if ($request->ajax()) {

            $input = $request->all();
            $order_id = $input[ 'order_id' ];
            $invoice_id = $input[ 'invoice_id' ];
            $user_id = $input[ 'us_id' ];

            $transactions = DB::table('payment_transactions')
                              ->where('invoice_id', $invoice_id)
                              ->where('user_id', $user_id)->get()->toArray();
            $dropdown = '';
            $dropdown .= '<option value="">Select Transactions</option>';
            foreach ($transactions as $transaction) {
                $optionname = date("d/m/y",
                        strtotime($transaction->date_added)) . " | " . $transaction->transaction_id . " | $" . $transaction->amount;

                // $optionname =  $transaction->transaction_id . " | $" . $transaction->amount;
                $dropdown .= '<option value="' . $transaction->id . '">' . $optionname . '</option>';

            }

            return response()->json($dropdown);
        }


    }

    public function AddRefundTrans(Request $request)
    {

        parse_str($_POST[ 'data' ], $paymentarray);


        // print_r($paymentarray);
        $transaction_id = $paymentarray[ 'transactions' ];
        $invoice_id = $paymentarray[ 'invoice_id' ];
        $order_id = $paymentarray[ 'order_id' ];
        $amountd = $paymentarray[ 'amountrefund' ];
        $refundtype = $paymentarray[ 'refundtype' ];
        $refundtransaction_id = $paymentarray[ 'refundid' ];
        $refundtypemethod = "";
        if ($amountd == "") {

            $transamounts = DB::table('payment_transactions')
                              ->select('amount')
                              ->where('id', $transaction_id)
                              ->get()->toArray();

            $amountd = $transamounts[ 0 ]->amount;
        }
        $transactioniddb = DB::table('payment_transactions')
                             ->where('id', $transaction_id)
                             ->first()
            ->transaction_id;

        $currency = DB::table('payment_transactions')
                      ->where('id', $transaction_id)
                      ->first()
            ->currency;

        $paymentarray[ 'currency' ] = $currency;
        $paymentarray[ 'amountrefund' ] = $amountd;

        if ($refundtype == "manual") {

            $refundtypemethod = "Manual Refund Processed Externally";
        } elseif ($refundtype == "senttogateway") {

            $refundtypemethod = "Refund through Gateway (Ifsupported by module)";

        }
        $insertrefundtransactions = Transactions::InserRefundTransactions($paymentarray);


        $name = Auth::user()->name;
        $log = $name . " Created New Refund For <b> Boat Order ID: " . $paymentarray[ 'order_id' ] . "</b><br />
                            Amount: <b>$amountd</b><br />Payment Method: <b>$refundtypemethod</b><br />Transactions: <b>$transactioniddb</b>";

        $dcid = DB::table('boat_order')
                  ->where('order_id', $paymentarray[ 'order_id' ])
                  ->first()
            ->dc_id;

        \OrderLogActivity::OrderaddToLog($log, $type = 'order', $paymentarray[ 'order_id' ], $dcid);

        $trtoappend = '<tr id="transrefund' . $insertrefundtransactions . '"> <td>' . date('Y-m-d h-m-s') . '</td>
                                    <td>' . $refundtypemethod . '</td>
                                    <td>' . $refundtransaction_id . '</td>
                                    <td>-$' . $amountd . '</td>
                                    <td>' . strtoupper($currency) . '</td>
<td><input class="btn btn-danger" onclick="return confirm("Are you Sure")" type="submit" value="Delete" id="refunddelete_' . $insertrefundtransactions . '"></td>
                                </tr>';
        if ($insertrefundtransactions) {
            return response()->json($trtoappend);
        }


    }

    /**
     *  Print view the Boat info
     *
     * @param Request $request
     * @param         $id
     * @return view
     */
    public function print(Request $request, $id)
    {

        $order = DB::table('boat_order')
                   ->select('boat_order.*')
                   ->where('order_id', $id)
                   ->first();

        $assigned_dealers = DB::table('users_dealer_mapping')->select('*')->where('user_id', '=', Auth::id())->first();
        $dealer_list = json_decode(@$assigned_dealers->dealers);
        if ($dealer_list) {

        } else {
            $dealer_list = array();
        }
        if (Auth::user()->hasRole('SuperAdmin') || Auth::user()->hasRole('master')) {

            //DO Nothing
        } else {

            if (isset($dealer_list) && is_array($dealer_list) && in_array($order->user_id, $dealer_list)) {

            } else {
                abort(403);
            }
        }

        $schedule = DB::table('boat_order_schedule')->select('boat_order_schedule.*')
                      ->where('order_id', $id)->first();

        $models = DB::table('boat_models')
                    ->select('id', 'name', 'retail_price', 'dealer_price', 'boat_id', 'year_id')
                    ->where('id', $order->model_id)->first();

        $jsonData = json_decode($order->data);

        $childproduct = DB::table('boat_order_child_product_trailer_option')
                          ->select('*')
                          ->where('order_id', $order->order_id)
                          ->first();

        $boattrailerid = @$childproduct->child_model_options_id;

        $datanew = [];
        foreach ($jsonData as $u) {
            $datanew[] = $u->id;
        }

        $jsonData = $datanew;

        if (in_array($boattrailerid, $jsonData)) {


        } else {
            $jsonData[] = $boattrailerid;
        }

        $getBoatInfo = DB::table('boat_models_options_specifications')
                         ->join('boat_models_options', 'boat_models_options.id',
                             '=',
                             'boat_models_options_specifications.model_options_id')
                         ->select('boat_models_options_specifications.id',
                             'boat_models_options_specifications.model_options_id',
                             'boat_models_options_specifications.description',
                             'boat_models_options_specifications.take_percent',
                             'boat_models_options_specifications.dealer_cost',
                             'boat_models_options_specifications.id',
                             'boat_models_options.name',
                             'boat_models_options_specifications.retail_price',
                             'boat_models_options_specifications.part_number')
                         ->whereIn('boat_models_options_specifications.id', $jsonData)
                         ->orderBy('boat_models_options.ordering', 'ASC')
                         ->orderBy('boat_models_options_specifications.ordering', 'ASC')
                         ->get();

        $result = json_decode($getBoatInfo, true);

        $user_id = $order->user_id;
        $permisson = DB::select("SELECT R.name AS RoleName ,P.id As PermissionID, P.name AS PermissionName FROM model_has_roles ur
                                            INNER JOIN roles R on ur.role_id = R.id
                                            INNER JOIN role_has_permissions rp on R.id = rp.role_id
                                            INNER JOIN permissions P on rp.Permission_id = P.id
                                            WHERE ur.model_id = $user_id and (P.name = 'retail-price' or P.name = 'dealer-price');");

        $user_permission = $permisson[ 0 ]->PermissionName;

        if ($user_permission == "retail-price") {

            $field_name = "retail_price";

        } elseif ($user_permission == "dealer-price") {

            $field_name = "dealer_cost";
        }

        $boatname = $order->mfg;

        $percentage = DB::table('users')->select('*')->where('id', $order->user_id)->first();
        $per = 0;
        $retailpercent = 0;
        $total_final_retail_price = 0;

        // Get existing boat base percentage data (stored as JSON in the database)
        $product_percentage = $percentage->product_percentage ?? [];

        $product_retail_percentage = $percentage->product_retail_percentage ?? [];

        $boat_modules = DB::table('boat_modules')
                          ->where('name', 'LIKE', '%' . $boatname . '%')->get()->first();

        $boat_id = $boat_modules->id;
        $per = (is_array($product_percentage) ? $product_percentage : json_decode($product_percentage, true))[$boat_id] ?? 0;

        $retailpercent = (is_array($product_retail_percentage) ? $product_retail_percentage : json_decode($product_retail_percentage, true))[$boat_id] ?? 0;



        $art = [];
        $uselects = json_decode($order->data);
        foreach ($result as $value) {


            $retailDBpercent = ($retailpercent / 100) * (float)$value[ 'retail_price' ];

            $retailprice = (float)$value[ 'retail_price' ] + $retailDBpercent;

            foreach ($uselects as $uselect) {

                if ($uselect->id == $value[ 'id' ]) {

                    $dealerPercentold = (float)($uselect->dealer_cost);

                    $retailPercentold = (float)($uselect->retail_price);
                    break;
                }
            }
            $total_final_retail_price += $retailPercentold;

            $priceDBpercent = ($per / 100) * (float)$value[ 'dealer_cost' ];
            $price = (float)$value[ 'dealer_cost' ] + $priceDBpercent;
            $art[ $value[ 'model_options_id' ] ][ $value[ 'name' ] ][] = [
                'description'     => $value[ 'description' ],
                'take_percent'    => $value[ 'take_percent' ],
                'oldretail_price' => $retailPercentold,
                'retail_price'    => $value[ 'retail_price' ],
                'part_number'     => $value[ 'part_number' ],
                //  'dealer_cost'  => $value[ 'dealer_cost' ],
                'price'           => $price,
                'oldprice'        => $dealerPercentold,
                'id'              => $value[ 'id' ],
            ];
        }
        $boatarts = [];

        if ($childproduct != "") {

            $childtrailersselecteds = json_decode($childproduct->data);

            $datanew = [];
            foreach ($childtrailersselecteds as $u) {
                $datanew[] = $u->id;
            }

            $childtrailersselecteds = $datanew;

            $getBoattrailerInfo = DB::table('boat_child_models_options_specifications')
                                    ->join('boat_child_models_options', 'boat_child_models_options.id',
                                        '=',
                                        'boat_child_models_options_specifications.child_model_options_id')
                                    ->select('boat_child_models_options_specifications.id',
                                        'boat_child_models_options_specifications.child_model_options_id',
                                        'boat_child_models_options_specifications.description',
                                        'boat_child_models_options_specifications.take_percent',
                                        'boat_child_models_options_specifications.dealer_cost',
                                        'boat_child_models_options_specifications.id',
                                        'boat_child_models_options.name',
                                        'boat_child_models_options_specifications.retail_price',
                                        'boat_child_models_options_specifications.part_number')
                                    ->whereIn('boat_child_models_options_specifications.id', $childtrailersselecteds)
                                    ->orderBy('boat_child_models_options.ordering', 'ASC')
                                    ->get();

            $boattrailers = json_decode($getBoattrailerInfo, true);

            $uselects = json_decode($childproduct->data);
            foreach ($boattrailers as $value) {


                $retailDBpercent = ($retailpercent / 100) * (float)$value[ 'retail_price' ];

                $retailprice = (float)$value[ 'retail_price' ] + $retailDBpercent;

                $priceDBpercent = ($per / 100) * (float)$value[ 'dealer_cost' ];
                $price = (float)$value[ 'dealer_cost' ] + $priceDBpercent;

                foreach ($uselects as $uselect) {

                    if ($uselect->id == $value[ 'id' ]) {
                        //   $dealerold = ($per / 100) * (float)$uselect->$field_name;
                        $dealerPercentold = (float)($uselect->dealer_cost);

                        //$retailold = ($retailpercent / 100) * (float)$uselect->retail_price;
                        $retailPercentold = (float)($uselect->retail_price);
                        break;
                    }
                }

                $total_final_retail_price += $retailPercentold;
                $boatarts[ $value[ 'child_model_options_id' ] ][ $value[ 'name' ] ][] = [
                    'description'     => $value[ 'description' ],
                    'take_percent'    => $value[ 'take_percent' ],
                    //'retail_price' => $value[ 'retail_price' ],
                    'retail_price'    => $retailprice,
                    'oldretail_price' => $retailPercentold,
                    'part_number'     => $value[ 'part_number' ],
                    //  'dealer_cost'  => $value[ 'dealer_cost' ],
                    'oldprice'        => $dealerPercentold,
                    'price'           => $price,
                    'id'              => $value[ 'id' ],
                ];
            }
            $priceDB = DB::table('boat_models_options_specifications')
                         ->select('dealer_cost', 'model_options_id', 'description', 'retail_price')->where('id',
                    $childproduct->child_model_options_id)->get()->first();
            if ($per >= 0) {

                $priceDBpercent = ($per / 100) * (float)$priceDB->dealer_cost;

                $newprice = (float)($priceDB->dealer_cost + $priceDBpercent);

            }

            $childtrailersselecteds = json_decode($childproduct->data);

            $basedealerchildprice = $childtrailersselecteds[ 0 ]->base_price_dealer;
            $baseretailchildprice = $childtrailersselecteds[ 0 ]->base_price_retail;

            $totalamount = $order->total_amount - $basedealerchildprice;
            $total_amount = $totalamount + $childproduct->total_amount;
            $order->total_amount = $totalamount + $childproduct->total_amount;

            /* $totalamount = $order->total_amount - $newprice;
             $total_amount = $totalamount + $childproduct->total_amount;
             $order->total_amount = $totalamount + $childproduct->total_amount;*/


        } else {

            $total_amount = $order->total_amount;
        }

        $invoice_id = $order->invoice;
        $invoice = DB::table('invoices')
                     ->select('*')
                     ->where('id', $invoice_id)
                     ->get()->first();
        //$balance_amount = $invoice->amount;

        if (@$invoice->master_dealer_price > 0) {

            $total_amount = $invoice->master_dealer_price;

        }

        $orderId = $order->user_id;
        $user = User::find($orderId);

        //  print_r($user); die;
        //   $retailDealerPrice = $user->hasPermissionTo('retail-price') ? $models->retail_price : $models->dealer_price;

        if ($user_permission == "retail-price") {

            $retailDealerPrice = $models->retail_price;

        } elseif ($user_permission == "dealer-price") {

            $retailDealerPrice = $models->dealer_price;
        }

        $base = json_decode($order->data);

        $basedealerprice = $base[ 0 ]->base_price_dealer;
        $baseretailprice = $base[ 0 ]->base_price_retail;
        $total_final_retail_price = $total_final_retail_price + $baseretailprice;
        $user_id = $order->user_id;


        $transactions = DB::table('payment_transactions')
                          ->where('invoice_id', $invoice_id)
                          ->where('user_id', $user_id)->orderBy('date_added', 'asc')->get()->toArray();

        $refundtransactions = DB::table('refund_transactions')
                                ->where('invoice_id', $invoice_id)
                                ->where('order_id', $id)->get()->toArray();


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

        /* $invoice = DB::table('invoices')
                      ->select('id', 'created_at', 'due_at', 'invoice_reference', 'amount', 'original_amount',
                          'exchange_rate')
                      ->where('id', $invoice_id)
                      ->get()->first();*/


        //For Invoice Items
        $invoiceItems = DB::table('invoice_items')
                          ->where('order_id', $id)
                          ->get()
                          ->toArray();

        $aitems = 0;
        $audinvoiceitems = 0;
        $audinvoiceitemgst = 0;
        $aud_gstamount = 0;

        $dcinvoicepref = dc_invoice_preferences::where([
            'order_id' => $id,
            'type'     => 'boat'
        ])->first();

        $preferences = json_decode(@$dcinvoicepref->preferences);

// Loop through invoice items
        foreach ($invoiceItems as $addtional_item) {

            // ✅ Prefer final_amount (discounted) if available, fallback to amount
            $itemAmount = ($addtional_item->final_amount > 0)
                ? (float)$addtional_item->final_amount
                : (float)$addtional_item->amount;

            $currency = strtolower(trim($addtional_item->currency ?? ''));

            // --- USD Items ---
            if ($currency === "usd") {
                $aitems += $itemAmount;
            }

            // --- AUD Items ---
            if ($currency === "aud") {
                $showTax = @$preferences->showtax ?? 0;

                if ($showTax == 2) {
                    // 🧾 Prices include tax
                    if ($addtional_item->taxed == 1) {
                        // Remove 10% GST portion
                        $aud_amount = ($itemAmount * 100) / (100 + 10);
                        $audinvoiceitemgst += $aud_amount;
                        $aud_gstamount += ($aud_amount * 0.1);

                        // Add total (tax inclusive)
                        $audinvoiceitems += $itemAmount;
                    } else {
                        // Not taxed
                        $audinvoiceitems += $itemAmount;
                        $audinvoiceitemgst += $itemAmount;
                    }
                } else {
                    // 🧾 Prices exclude tax — add GST if taxed
                    if ($addtional_item->taxed == 1) {
                        $audinvoiceitemgst += $itemAmount;
                        $audinvoiceitems += $itemAmount;
                        $aud_gstamount += ($itemAmount * 0.1); // add 10% GST
                    } else {
                        $audinvoiceitems += $itemAmount;
                        $audinvoiceitemgst += $itemAmount;
                    }
                }
            }
        }

        // echo $balance_amount; die;
        $balance_amount = (float)$balance_amount + (float)$aitems;

        $sum = $aitems;
        $total_due = (float)$total_amount + (float)$sum;

        $customboatitems = DB::table('boat_order_custom_items')
                             ->where('order_id', $id)->get()->toArray();

        $boatitemstotal = DB::table("boat_order_custom_items")->where('order_id',
            $id)->get()->sum("price");

        $total_final_retail_price = $total_final_retail_price + $boatitemstotal;
        $finalValue = $basedealerprice;
        $product_name = $this->getproductname();

        return view('admindashboard::print', [
            'boat'                     => $order,
            'bottom'                   => $art,
            'model'                    => $models,
            'boatarts'                 => $boatarts,
            'boattrailerid'            => $boattrailerid,
            'schedule'                 => $schedule,
            'price'                    => number_format((float)$basedealerprice, 2, '.', ''),
            'total_due'                => $total_due,
            'total_amount'             => $total_amount,
            'aud_diposit'              => $aud_diposit,
            'sum'                      => $sum,
            'invoice'                  => $invoice,
            'usd_deposit'              => $usd_deposit,
            'balance_amount'           => $balance_amount,
            'audinvoiceitems'          => $audinvoiceitems,
            'Finalretailprice'         => $baseretailprice,
            'customboatitems'          => $customboatitems,
            'total_final_retail_price' => $total_final_retail_price,
            'preferences'              => $preferences,
            'aud_gstamount'            => $aud_gstamount,
            'product_name'             => $product_name,

        ]);
    }

    /**
     * Download the pdf file
     *
     * @param Request $request
     * @param         $id
     * @return PDF
     */
    public function pdf(Request $request, $id)
    {
        $user = \auth()->user();

        $order = DB::table('boat_order')
                   ->select('boat_order.*')
                   ->where('order_id', $id)
                   ->first();

        $assigned_dealers = DB::table('users_dealer_mapping')->select('*')->where('user_id', '=', Auth::id())->first();
        $dealer_list = json_decode(@$assigned_dealers->dealers);
        if ($dealer_list) {

        } else {
            $dealer_list = array();
        }
        if (Auth::user()->hasRole('SuperAdmin') || Auth::user()->hasRole('master')) {

            //DO Nothing
        } else {

            if (isset($dealer_list) && is_array($dealer_list) && in_array($order->user_id, $dealer_list)) {

            } else {
                abort(403);
            }
        }
        $models = DB::table('boat_models')
                    ->select('id', 'name', 'retail_price', 'dealer_price', 'boat_id', 'year_id')
                    ->where('id', $order->model_id)->first();

        $jsonData = json_decode($order->data);

        $childproduct = DB::table('boat_order_child_product_trailer_option')
                          ->select('*')
                          ->where('order_id', $order->order_id)
                          ->first();

        $boattrailerid = @$childproduct->child_model_options_id;

        $datanew = [];
        foreach ($jsonData as $u) {
            $datanew[] = $u->id;
        }

        $jsonData = $datanew;

        if (in_array($boattrailerid, $jsonData)) {


        } else {
            $jsonData[] = $boattrailerid;
        }

        $getBoatInfo = DB::table('boat_models_options_specifications')
                         ->join('boat_models_options', 'boat_models_options.id',
                             '=',
                             'boat_models_options_specifications.model_options_id')
                         ->select('boat_models_options_specifications.id',
                             'boat_models_options_specifications.model_options_id',
                             'boat_models_options_specifications.description',
                             'boat_models_options_specifications.take_percent',
                             'boat_models_options_specifications.dealer_cost',
                             'boat_models_options_specifications.id',
                             'boat_models_options.name',
                             'boat_models_options_specifications.retail_price',
                             'boat_models_options_specifications.part_number')
                         ->whereIn('boat_models_options_specifications.id', $jsonData)
                         ->orderBy('boat_models_options.ordering', 'ASC')
                         ->orderBy('boat_models_options_specifications.ordering', 'ASC')
                         ->get();

        $result = json_decode($getBoatInfo, true);

        $user_id = $order->user_id;
        $permisson = DB::select("SELECT R.name AS RoleName ,P.id As PermissionID, P.name AS PermissionName FROM model_has_roles ur
                                            INNER JOIN roles R on ur.role_id = R.id
                                            INNER JOIN role_has_permissions rp on R.id = rp.role_id
                                            INNER JOIN permissions P on rp.Permission_id = P.id
                                            WHERE ur.model_id = $user_id and (P.name = 'retail-price' or P.name = 'dealer-price');");

        $user_permission = $permisson[ 0 ]->PermissionName;

        if ($user_permission == "retail-price") {

            $field_name = "retail_price";

        } elseif ($user_permission == "dealer-price") {

            $field_name = "dealer_cost";
        }

        $boatname = $order->mfg;

        $percentage = DB::table('users')->select('*')->where('id', $order->user_id)->first();
        $per = 0;
        $retailpercent = 0;
        $total_final_retail_price = 0;
        // Get existing boat base percentage data (stored as JSON in the database)

        $product_percentage = $percentage->product_percentage ?? [];

        $product_retail_percentage = $percentage->product_retail_percentage ?? [];

        $boat_modules = DB::table('boat_modules')
                          ->where('name', 'LIKE', '%' . $boatname . '%')->get()->first();

        $boat_id = $boat_modules->id;
        $per = (is_array($product_percentage) ? $product_percentage : json_decode($product_percentage, true))[$boat_id] ?? 0;

        $retailpercent = (is_array($product_retail_percentage) ? $product_retail_percentage : json_decode($product_retail_percentage, true))[$boat_id] ?? 0;



        $art = [];
        $uselects = json_decode($order->data);
        foreach ($result as $value) {

            $priceDBpercent = ($per / 100) * (float)$value[ 'dealer_cost' ];
            $price = (float)$value[ 'dealer_cost' ] + $priceDBpercent;

            $retailDBpercent = ($retailpercent / 100) * (float)$value[ 'retail_price' ];

            $retailprice = (float)$value[ 'retail_price' ] + $retailDBpercent;

            foreach ($uselects as $uselect) {

                if ($uselect->id == $value[ 'id' ]) {

                    $dealerPercentold = (float)($uselect->dealer_cost);

                    $retailPercentold = (float)($uselect->retail_price);
                    break;
                }
            }

            $total_final_retail_price += $retailPercentold;
            $art[ $value[ 'model_options_id' ] ][ $value[ 'name' ] ][] = [
                'description'     => $value[ 'description' ],
                'take_percent'    => $value[ 'take_percent' ],
                'retail_price'    => $retailprice,
                'oldretail_price' => $retailPercentold,
                //'retail_price' => $value[ 'retail_price' ],
                'part_number'     => $value[ 'part_number' ],
                //  'dealer_cost'  => $value[ 'dealer_cost' ],
                'oldprice'        => $dealerPercentold,
                'price'           => $price,
                'id'              => $value[ 'id' ],
            ];
        }


        $boatarts = [];
        if ($childproduct != "") {

            $childtrailersselecteds = json_decode($childproduct->data);

            $datanew = [];
            foreach ($childtrailersselecteds as $u) {
                $datanew[] = $u->id;
            }

            $childtrailersselecteds = $datanew;

            $getBoattrailerInfo = DB::table('boat_child_models_options_specifications')
                                    ->join('boat_child_models_options', 'boat_child_models_options.id',
                                        '=',
                                        'boat_child_models_options_specifications.child_model_options_id')
                                    ->select('boat_child_models_options_specifications.id',
                                        'boat_child_models_options_specifications.child_model_options_id',
                                        'boat_child_models_options_specifications.description',
                                        'boat_child_models_options_specifications.take_percent',
                                        'boat_child_models_options_specifications.dealer_cost',
                                        'boat_child_models_options_specifications.id',
                                        'boat_child_models_options.name',
                                        'boat_child_models_options_specifications.retail_price',
                                        'boat_child_models_options_specifications.part_number')
                                    ->whereIn('boat_child_models_options_specifications.id', $childtrailersselecteds)
                                    ->orderBy('boat_child_models_options.ordering', 'ASC')
                                    ->get();

            $boattrailers = json_decode($getBoattrailerInfo, true);

            $boatarts = [];
            $uselects = json_decode($childproduct->data);
            foreach ($boattrailers as $value) {

                $priceDBpercent = ($per / 100) * (float)$value[ 'dealer_cost' ];
                $price = (float)$value[ 'dealer_cost' ] + $priceDBpercent;

                $retailDBpercent = ($retailpercent / 100) * (float)$value[ 'retail_price' ];

                $retailprice = (float)$value[ 'retail_price' ] + $retailDBpercent;

                foreach ($uselects as $uselect) {

                    if ($uselect->id == $value[ 'id' ]) {
                        //   $dealerold = ($per / 100) * (float)$uselect->$field_name;
                        $dealerPercentold = (float)($uselect->dealer_cost);

                        //$retailold = ($retailpercent / 100) * (float)$uselect->retail_price;
                        $retailPercentold = (float)($uselect->retail_price);
                        break;
                    }
                }

                $total_final_retail_price += $retailPercentold;

                $boatarts[ $value[ 'child_model_options_id' ] ][ $value[ 'name' ] ][] = [
                    'description'     => $value[ 'description' ],
                    'take_percent'    => $value[ 'take_percent' ],
                    'retail_price'    => $retailprice,
                    'oldretail_price' => $retailPercentold,
                    //'retail_price' => $value[ 'retail_price' ],
                    'part_number'     => $value[ 'part_number' ],
                    //  'dealer_cost'  => $value[ 'dealer_cost' ],
                    'price'           => $price,
                    'oldprice'        => $dealerPercentold,
                    'id'              => $value[ 'id' ],
                ];
            }
            $priceDB = DB::table('boat_models_options_specifications')
                         ->select('dealer_cost', 'model_options_id', 'description', 'retail_price')->where('id',
                    $childproduct->child_model_options_id)->get()->first();
            if ($per >= 0) {

                $priceDBpercent = ($per / 100) * (float)$priceDB->dealer_cost;

                $newprice = (float)($priceDB->dealer_cost + $priceDBpercent);

            }

            if ($retailpercent >= 0) {

                $retailDBpercent = ($retailpercent / 100) * (float)$priceDB->retail_price;

                $newretailprice = (float)$priceDB->retail_price + $retailDBpercent;


            }


            $childtrailersselecteds = json_decode($childproduct->data);

            $basedealerchildprice = $childtrailersselecteds[ 0 ]->base_price_dealer;
            $baseretailchildprice = $childtrailersselecteds[ 0 ]->base_price_retail;

            $totalamount = $order->total_amount - $basedealerchildprice;
            $total_amount = $totalamount + $childproduct->total_amount;
            $order->total_amount = $totalamount + $childproduct->total_amount;

            /*$totalamount = $order->total_amount - $newprice;
            $total_amount = $totalamount + $childproduct->total_amount;
            $order->total_amount = $totalamount + $childproduct->total_amount;*/


        } else {

            $total_amount = $order->total_amount;
        }

        $invoice_id = $order->invoice;
        $invoice = DB::table('invoices')
                     ->select('*')
                     ->where('id', $invoice_id)
                     ->get()->first();
        //$balance_amount = $invoice->amount;

        if ($invoice->master_dealer_price > 0) {

            $total_amount = $invoice->master_dealer_price;

        }


        $user_id = $order->user_id;

        $transactions = DB::table('payment_transactions')
                          ->where('invoice_id', $invoice_id)
                          ->where('user_id', $user_id)->orderBy('date_added', 'asc')->get()->toArray();

        $refundtransactions = DB::table('refund_transactions')
                                ->where('invoice_id', $invoice_id)
                                ->where('order_id', $id)->get()->toArray();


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

        /* $invoice = DB::table('invoices')
                      ->select('id', 'created_at', 'due_at', 'invoice_reference', 'amount', 'original_amount',
                          'exchange_rate')
                      ->where('id', $invoice_id)
                      ->get()->first();*/


        //For Invoice Items
        $invoiceItems = DB::table('invoice_items')
                          ->where('order_id', $id)
                          ->get()
                          ->toArray();

        $aitems = 0;
        $audinvoiceitems = 0;
        $audinvoiceitemgst = 0;
        $aud_gstamount = 0;

        $dcinvoicepref = dc_invoice_preferences::where([
            'order_id' => $id,
            'type'     => 'boat'
        ])->first();

        $preferences = json_decode(@$dcinvoicepref->preferences);

// Loop through invoice items
        foreach ($invoiceItems as $addtional_item) {

            // ✅ Prefer final_amount (discounted) if available, fallback to amount
            $itemAmount = ($addtional_item->final_amount > 0)
                ? (float)$addtional_item->final_amount
                : (float)$addtional_item->amount;

            $currency = strtolower(trim($addtional_item->currency ?? ''));

            // --- USD Items ---
            if ($currency === "usd") {
                $aitems += $itemAmount;
            }

            // --- AUD Items ---
            if ($currency === "aud") {
                $showTax = @$preferences->showtax ?? 0;

                if ($showTax == 2) {
                    // 🧾 Prices include tax
                    if ($addtional_item->taxed == 1) {
                        // Remove 10% GST portion
                        $aud_amount = ($itemAmount * 100) / (100 + 10);
                        $audinvoiceitemgst += $aud_amount;
                        $aud_gstamount += ($aud_amount * 0.1);

                        // Add total (tax inclusive)
                        $audinvoiceitems += $itemAmount;
                    } else {
                        // Not taxed
                        $audinvoiceitems += $itemAmount;
                        $audinvoiceitemgst += $itemAmount;
                    }
                } else {
                    // 🧾 Prices exclude tax — add GST if taxed
                    if ($addtional_item->taxed == 1) {
                        $audinvoiceitemgst += $itemAmount;
                        $audinvoiceitems += $itemAmount;
                        $aud_gstamount += ($itemAmount * 0.1); // add 10% GST
                    } else {
                        $audinvoiceitems += $itemAmount;
                        $audinvoiceitemgst += $itemAmount;
                    }
                }
            }
        }

        // echo $balance_amount; die;
        $balance_amount = (float)$balance_amount + (float)$aitems;

        $sum = $aitems;
        $total_due = (float)$total_amount + (float)$sum;

        if ($user_permission == "retail-price") {

            $retailDealerPrice = $models->retail_price;

        } elseif ($user_permission == "dealer-price") {

            $retailDealerPrice = $models->dealer_price;
        }


        $base = json_decode($order->data);

        $basedealerprice = $base[ 0 ]->base_price_dealer;
        $baseretailprice = $base[ 0 ]->base_price_retail;
        $total_final_retail_price = $total_final_retail_price + $baseretailprice;
        $customboatitems = DB::table('boat_order_custom_items')
                             ->where('order_id', $id)->get()->toArray();

        $boatitemstotal = DB::table("boat_order_custom_items")->where('order_id',
            $id)->get()->sum("price");

        $total_final_retail_price = $total_final_retail_price + $boatitemstotal;
        $finalValue = $basedealerprice;

        $organizationkey = Session::get('organization_key');
        $env = env('AWS_SERVER') . '/' . $organizationkey;
        $boats = DB::table('boat_modules')
                   ->where('name', $order->mfg)->get()->toArray();

        $bucketimagelogo = '';
        if ($boats[ 0 ]->boat_logo != "") {
            $imagepath = $env . '/' . $boats[ 0 ]->boat_logo;
            $bucketimagelogo = Storage::disk('s3')->temporaryUrl(
                $imagepath, Carbon::now()->addMinutes(3)
            );
        }


        $parentusercheck = User::find($order->user_id);
        $country = DB::table('countries')->select('id', 'name', 'sortname')->where('id',
            $parentusercheck->country)->first();
        $pdf = PDF::loadView('admindashboard::pdf',
            [
                'boat'                     => $order,
                'bottom'                   => $art,
                'model'                    => $models,
                'user'                     => $user,
                'boatarts'                 => $boatarts,
                'boattrailerid'            => $boattrailerid,
                'total_due'                => $total_due,
                'total_amount'             => $total_amount,
                'aud_diposit'              => $aud_diposit,
                'sum'                      => $sum,
                'invoice'                  => $invoice,
                'usd_deposit'              => $usd_deposit,
                'balance_amount'           => $balance_amount,
                'audinvoiceitems'          => $audinvoiceitems,
                'price'                    => number_format((float)$basedealerprice, 2, '.', ''),
                'total_final_retail_price' => $total_final_retail_price,
                'Finalretailprice'         => $baseretailprice,
                'customboatitems'          => $customboatitems,
                'bucketimagelogo'          => $bucketimagelogo,
                'country'                  => $country,
                'parentusercheck'          => $parentusercheck,
                'preferences'              => $preferences,
                'aud_gstamount'            => $aud_gstamount,
                'basedealerprice'          => $basedealerprice,
                'audinvoiceitemgst'        => $audinvoiceitemgst,
            ]);

        //return $pdf->stream();

        return $pdf->download(env('APP_INVOICE_URL') . $id . '_' . time() . '.pdf');

    }


    public function invoicepdf(Request $request, $id)
    {
        $user = \auth()->user();

        $order = DB::table('boat_order')
                   ->select('boat_order.*')
                   ->where('order_id', $id)
                   ->first();

        $assigned_dealers = DB::table('users_dealer_mapping')->select('*')->where('user_id', '=', Auth::id())->first();
        $dealer_list = json_decode(@$assigned_dealers->dealers);
        if ($dealer_list) {

        } else {
            $dealer_list = array();
        }
        if (Auth::user()->hasRole('SuperAdmin') || Auth::user()->hasRole('master')) {

            //DO Nothing
        } else {

            if (isset($dealer_list) && is_array($dealer_list) && in_array($order->user_id, $dealer_list)) {

            } else {
                abort(403);
            }
        }

        $models = DB::table('boat_models')
                    ->select('id', 'name', 'retail_price', 'dealer_price', 'boat_id', 'year_id')
                    ->where('id', $order->model_id)->first();

        $jsonData = json_decode($order->data);

        $childproduct = DB::table('boat_order_child_product_trailer_option')
                          ->select('*')
                          ->where('order_id', $order->order_id)
                          ->first();

        $boattrailerid = @$childproduct->child_model_options_id;

        $datanew = [];
        foreach ($jsonData as $u) {
            $datanew[] = $u->id;
        }

        $jsonData = $datanew;
        if (in_array($boattrailerid, $jsonData)) {


        } else {
            $jsonData[] = $boattrailerid;
        }

        if (in_array($boattrailerid, $jsonData)) {


        } else {
            $jsonData[] = $boattrailerid;
        }

        $getBoatInfo = DB::table('boat_models_options_specifications')
                         ->join('boat_models_options', 'boat_models_options.id',
                             '=',
                             'boat_models_options_specifications.model_options_id')
                         ->select('boat_models_options_specifications.id',
                             'boat_models_options_specifications.model_options_id',
                             'boat_models_options_specifications.description',
                             'boat_models_options_specifications.take_percent',
                             'boat_models_options_specifications.dealer_cost',
                             'boat_models_options_specifications.id',
                             'boat_models_options.name',
                             'boat_models_options_specifications.retail_price',
                             'boat_models_options_specifications.part_number')
                         ->whereIn('boat_models_options_specifications.id', $jsonData)
                         ->orderBy('boat_models_options.ordering', 'ASC')
                         ->orderBy('boat_models_options_specifications.ordering', 'ASC')
                         ->get();

        $result = json_decode($getBoatInfo, true);

        $user_id = $order->user_id;
        $permisson = DB::select("SELECT R.name AS RoleName ,P.id As PermissionID, P.name AS PermissionName FROM model_has_roles ur
                                            INNER JOIN roles R on ur.role_id = R.id
                                            INNER JOIN role_has_permissions rp on R.id = rp.role_id
                                            INNER JOIN permissions P on rp.Permission_id = P.id
                                            WHERE ur.model_id = $user_id and (P.name = 'retail-price' or P.name = 'dealer-price');");

        $user_permission = $permisson[ 0 ]->PermissionName;

        if ($user_permission == "retail-price") {

            $field_name = "retail_price";

        } elseif ($user_permission == "dealer-price") {

            $field_name = "dealer_cost";
        }

        $boatname = $order->mfg;

        $percentage = DB::table('users')->select('*')->where('id', $order->user_id)->first();
        $per = 0;
        $retailpercent = 0;
        $total_final_retail_price = 0;


        // Get existing boat base percentage data (stored as JSON in the database)

        $product_percentage = $percentage->product_percentage ?? [];

        $product_retail_percentage = $percentage->product_retail_percentage ?? [];

        $boat_modules = DB::table('boat_modules')
                          ->where('name', 'LIKE', '%' . $boatname . '%')->get()->first();

        $boat_id = $boat_modules->id;
        $per = (is_array($product_percentage) ? $product_percentage : json_decode($product_percentage, true))[$boat_id] ?? 0;

        $retailpercent = (is_array($product_retail_percentage) ? $product_retail_percentage : json_decode($product_retail_percentage, true))[$boat_id] ?? 0;


        $art = [];
        $uselects = json_decode($order->data);
        foreach ($result as $value) {

            $priceDBpercent = ($per / 100) * $value[ 'dealer_cost' ];
            $price = $value[ 'dealer_cost' ] + $priceDBpercent;
            $retailDBpercent = ($retailpercent / 100) * $value[ 'retail_price' ];

            $retailprice = $value[ 'retail_price' ] + $retailDBpercent;

            foreach ($uselects as $uselect) {

                if ($uselect->id == $value[ 'id' ]) {

                    $dealerPercentold = (float)($uselect->dealer_cost);

                    $retailPercentold = (float)($uselect->retail_price);
                    break;
                }
            }
            $total_final_retail_price += $retailPercentold;
            $art[ $value[ 'model_options_id' ] ][ $value[ 'name' ] ][] = [
                'description'     => $value[ 'description' ],
                'take_percent'    => $value[ 'take_percent' ],
                //'retail_price' => $value[ 'retail_price' ],
                'retail_price'    => $retailprice,
                'oldretail_price' => $retailPercentold,
                'part_number'     => $value[ 'part_number' ],
                //  'dealer_cost'  => $value[ 'dealer_cost' ],
                'oldprice'        => $dealerPercentold,
                'price'           => $price,
                'id'              => $value[ 'id' ],
            ];
        }


        $boatarts = [];
        if ($childproduct != "") {

            $childtrailersselecteds = json_decode($childproduct->data);

            $datanew = [];
            foreach ($childtrailersselecteds as $u) {
                $datanew[] = $u->id;
            }

            $childtrailersselecteds = $datanew;

            $getBoattrailerInfo = DB::table('boat_child_models_options_specifications')
                                    ->join('boat_child_models_options', 'boat_child_models_options.id',
                                        '=',
                                        'boat_child_models_options_specifications.child_model_options_id')
                                    ->select('boat_child_models_options_specifications.id',
                                        'boat_child_models_options_specifications.child_model_options_id',
                                        'boat_child_models_options_specifications.description',
                                        'boat_child_models_options_specifications.take_percent',
                                        'boat_child_models_options_specifications.dealer_cost',
                                        'boat_child_models_options_specifications.id',
                                        'boat_child_models_options.name',
                                        'boat_child_models_options_specifications.retail_price',
                                        'boat_child_models_options_specifications.part_number')
                                    ->whereIn('boat_child_models_options_specifications.id', $childtrailersselecteds)
                                    ->orderBy('boat_child_models_options.ordering', 'ASC')
                                    ->get();

            $boattrailers = json_decode($getBoattrailerInfo, true);

            $boatarts = [];
            $uselects = json_decode($childproduct->data);
            foreach ($boattrailers as $value) {

                $priceDBpercent = ($per / 100) * $value[ 'dealer_cost' ];
                $price = $value[ 'dealer_cost' ] + $priceDBpercent;

                $retailDBpercent = ($retailpercent / 100) * $value[ 'retail_price' ];

                $retailprice = $value[ 'retail_price' ] + $retailDBpercent;

                foreach ($uselects as $uselect) {

                    if ($uselect->id == $value[ 'id' ]) {
                        //   $dealerold = ($per / 100) * (float)$uselect->$field_name;
                        $dealerPercentold = (float)($uselect->dealer_cost);

                        //$retailold = ($retailpercent / 100) * (float)$uselect->retail_price;
                        $retailPercentold = (float)($uselect->retail_price);
                        break;
                    }
                }

                $total_final_retail_price += $retailPercentold;
                $boatarts[ $value[ 'child_model_options_id' ] ][ $value[ 'name' ] ][] = [
                    'description'     => $value[ 'description' ],
                    'take_percent'    => $value[ 'take_percent' ],
                    //'retail_price' => $value[ 'retail_price' ],
                    'retail_price'    => $retailprice,
                    'oldretail_price' => $retailPercentold,
                    'part_number'     => $value[ 'part_number' ],
                    //  'dealer_cost'  => $value[ 'dealer_cost' ],
                    'oldprice'        => $dealerPercentold,
                    'price'           => $price,
                    'id'              => $value[ 'id' ],
                ];
            }
            $priceDB = DB::table('boat_models_options_specifications')
                         ->select('dealer_cost', 'model_options_id', 'description', 'retail_price')->where('id',
                    $childproduct->child_model_options_id)->get()->first();
            if ($per >= 0) {

                $priceDBpercent = ($per / 100) * $priceDB->dealer_cost;

                $newprice = (float)($priceDB->dealer_cost + $priceDBpercent);

            }

            if ($retailpercent >= 0) {

                $retailDBpercent = ($retailpercent / 100) * $priceDB->retail_price;

                $newretailprice = $priceDB->retail_price + $retailDBpercent;


            }

            $childtrailersselecteds = json_decode($childproduct->data);

            $basedealerchildprice = $childtrailersselecteds[ 0 ]->base_price_dealer;
            $baseretailchildprice = $childtrailersselecteds[ 0 ]->base_price_retail;

            $totalamount = $order->total_amount - $basedealerchildprice;
            $total_amount = $totalamount + $childproduct->total_amount;
            $order->total_amount = $totalamount + $childproduct->total_amount;

            /*$totalamount = $order->total_amount - $newprice;
            $total_amount = $totalamount + $childproduct->total_amount;
            $order->total_amount = $totalamount + $childproduct->total_amount;*/


        } else {

            $total_amount = $order->total_amount;
        }

        $invoice_id = $order->invoice;
        $invoice = DB::table('invoices')
                     ->select('*')
                     ->where('id', $invoice_id)
                     ->get()->first();
        //$balance_amount = $invoice->amount;

        if ($invoice->master_dealer_price > 0) {

            $total_amount = $invoice->master_dealer_price;

        }


        $user_id = $order->user_id;

        $transactions = DB::table('payment_transactions')
                          ->where('invoice_id', $invoice_id)
                          ->where('user_id', $user_id)->orderBy('date_added', 'asc')->get()->toArray();

        $refundtransactions = DB::table('refund_transactions')
                                ->where('invoice_id', $invoice_id)
                                ->where('order_id', $id)->get()->toArray();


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

        /* $invoice = DB::table('invoices')
                      ->select('id', 'created_at', 'due_at', 'invoice_reference', 'amount', 'original_amount',
                          'exchange_rate')
                      ->where('id', $invoice_id)
                      ->get()->first();*/


        //For Invoice Items
        $invoiceItems = DB::table('invoice_items')
                          ->where('order_id', $id)
                          ->get()
                          ->toArray();

        $aitems = 0;
        $audinvoiceitems = 0;
        $audinvoiceitemgst = 0;
        $aud_gstamount = 0;

        $dcinvoicepref = dc_invoice_preferences::where(['order_id' => $id, 'type' => 'boat'])->first();
        $preferences = json_decode(@$dcinvoicepref->preferences);

// Loop through all invoice items
        foreach ($invoiceItems as $addtional_item) {
            // ✅ Always prefer final_amount (discounted), fallback to amount
            $itemAmount = ($addtional_item->final_amount > 0)
                ? (float)$addtional_item->final_amount
                : (float)$addtional_item->amount;

            // --- USD items ---
            if (strtolower($addtional_item->currency) === "usd") {
                $aitems += $itemAmount;
            }

            // --- AUD items ---
            if (strtolower($addtional_item->currency) === "aud") {
                $showTax = @$preferences->showtax ?? 0;

                if ($showTax == 2) {
                    // 🧾 Prices include tax (GST already in the amount)
                    if ($addtional_item->taxed == 1) {
                        $aud_amount = ($itemAmount * 100) / (100 + 10); // remove GST portion
                        $audinvoiceitemgst += $aud_amount;
                        $aud_gstamount += ($aud_amount * 0.1);
                        $audinvoiceitems += $itemAmount; // add full tax-inclusive amount
                    } else {
                        // Not taxed — just add as is
                        $audinvoiceitems += $itemAmount;
                        $audinvoiceitemgst += $itemAmount;
                    }
                } else {
                    // 🧾 Prices exclude tax — add GST if taxed
                    if ($addtional_item->taxed == 1) {
                        $audinvoiceitemgst += $itemAmount;
                        $audinvoiceitems += $itemAmount;
                        $aud_gstamount += ($itemAmount * 0.1); // 10% GST
                    } else {
                        $audinvoiceitems += $itemAmount;
                        $audinvoiceitemgst += $itemAmount;
                    }
                }
            }
        }


        $base = json_decode($order->data);

        $basedealerprice = $base[ 0 ]->base_price_dealer;
        $baseretailprice = $base[ 0 ]->base_price_retail;
        $total_final_retail_price = $total_final_retail_price + $baseretailprice;
        $customboatitems = DB::table('boat_order_custom_items')
                             ->where('order_id', $id)->get()->toArray();

        $boatitemstotal = DB::table("boat_order_custom_items")->where('order_id',
            $id)->get()->sum("price");

        $total_final_retail_price = $total_final_retail_price + $boatitemstotal;
        $finalValue = $basedealerprice;
        // echo $balance_amount; die;
        $balance_amount = (float)$balance_amount + (float)$aitems;

        $sum = $aitems;
        $total_due = (float)$total_amount + (float)$sum;

        $parentusercheck = User::find($order->user_id);
        $country = DB::table('countries')->select('id', 'name', 'sortname')->where('id',
            $parentusercheck->country)->first();


        if ($parentusercheck->parent_company == 0) {

            $parentid = $order->user_id;
        } else {

            $parentid = $parentusercheck->parent_company;
        }

        $billing = DB::table('users')
                     ->select('users.id', 'users.name as shipping_name', 'address', 'countries.name as country',
                         'state', 'city', 'zip', 'phone', 'first_name', 'last_name', 'business_name')
                     ->join('countries', 'countries.id', '=', 'users.country')
                     ->where(['users.id' => $parentid])->first();

        if ($order->shipping == 0) {

            $shipping = DB::table('users')
                          ->select('users.id', 'users.name  as shipping_name', 'address', 'countries.name as country',
                              'state', 'city', 'zip', 'phone', 'first_name', 'last_name', 'business_name')
                          ->join('countries', 'countries.id', '=', 'users.country')
                          ->where(['users.id' => $parentid])->first();
        } else {


            $shipping = DB::table('users_shipping_address')
                          ->select('users_shipping_address.id', 'user_id', 'shipping_name', 'address',
                              'city', 'state',
                              'countries.name as country', 'users_shipping_address.method',
                              'zip', 'phone', 'carrier', 'comment', 'default', 'first_name', 'last_name',
                              'business_name')
                          ->join('countries', 'countries.id', '=', 'users_shipping_address.country')
                          ->join('shipping_method', 'shipping_method.id', '=',
                              'users_shipping_address.method')
                          ->where([
                              'users_shipping_address.id' => $order->shipping
                          ])->first();
        }
        $organizationkey = Session::get('organization_key');
        $env = env('AWS_SERVER') . '/' . $organizationkey;
        $boats = DB::table('boat_modules')
                   ->where('name', 'LIKE', '%' . $order->mfg . '%')->get()->first();

        $bankcurency = $preferences->selectinvoice;


        $brandings = '';
        $bucketimagelogo = '';
        if ( !empty(@$preferences->other_banking_enabled) && $preferences->other_banking_enabled == 1 && @$preferences->other_banking_account > 0) {
            $brandings = Branding::find($preferences->other_banking_account);
            if (@$brandings->branding_logo != "") {


                if ($brandings->clone_type == "part") {

                    $imagepath = $env . '/partslogo/' . $brandings->branding_logo;
                } else {

                    $imagepath = $env . '/' . $brandings->branding_logo;
                }
                //  $imagepath = $env . '/' . $brandings->branding_logo;
                $bucketimagelogo = Storage::disk('s3')->temporaryUrl(
                    $imagepath, Carbon::now()->addMinutes(3)
                );
            }

        } else {
            if (@$boats->boat_logo != "" && strpos($boats->boat_logo, "/tmp/php") === false) {
                $imagepath = $env . '/' . $boats->boat_logo;
                $bucketimagelogo = Storage::disk('s3')->temporaryUrl(
                    $imagepath, Carbon::now()->addMinutes(3)
                );
            }
        }

        if ($bankcurency == "SWIFT") {

            if ( !empty(@$preferences->other_banking_enabled) && $preferences->other_banking_enabled == 1 && @$preferences->other_banking_account > 0) {

                $brandings = Branding::find($preferences->other_banking_account);

                $bacountid = @$brandings->bankaccount_id;

            } else {
                $bacountid = $boats->bankaccount_id;
            }
        }
        if ($bankcurency == "BSB") {

            if ( !empty(@$preferences->other_banking_enabled) && $preferences->other_banking_enabled == 1 && @$preferences->other_banking_account > 0) {
                $brandings = Branding::find($preferences->other_banking_account);
                $bacountid = @$brandings->bankaccountaud_id;

            } else {
                $bacountid = $boats->bankaccountaud_id;
            }

        }

        $bankaccounts = DB::table('bankaccounts')->where('id', $bacountid)->get()->first();

        $country = DB::table('countries')->select('id', 'name', 'sortname')->where('id',
            $parentusercheck->country)->first();


        $prefer = DB::table('dc_invoice_preferences')
                    ->where('order_id', $id)
                    ->where('type', 'boat')
                    ->select('preferences')
                    ->get()->first();

        $preferences = json_decode(@$prefer->preferences);

        $base = json_decode($order->data);

        $basedealerprice = $base[ 0 ]->base_price_dealer;
        $baseretailprice = $base[ 0 ]->base_price_retail;

        $pdf = PDF::loadView('admindashboard::invoicepdf',
            [
                'boat'                     => $order,
                'bottom'                   => $art,
                'model'                    => $models,
                'user'                     => $user,
                'boatarts'                 => $boatarts,
                'boattrailerid'            => $boattrailerid,
                'total_due'                => $total_due,
                'total_amount'             => $total_amount,
                'aud_diposit'              => $aud_diposit,
                'sum'                      => $sum,
                'invoice'                  => $invoice,
                'usd_deposit'              => $usd_deposit,
                'balance_amount'           => $balance_amount,
                'audinvoiceitems'          => $audinvoiceitems,
                'invoiceItems'             => $invoiceItems,
                'transactions'             => $transactions,
                'refundtransactions'       => $refundtransactions,
                'bucketimagelogo'          => $bucketimagelogo,
                'country'                  => $country,
                'parentusercheck'          => $parentusercheck,
                'shipping'                 => $shipping,
                'billing'                  => $billing,
                'brand'                    => $boats,
                'price'                    => number_format((float)$basedealerprice, 2, '.', ''),
                'total_final_retail_price' => $total_final_retail_price,
                'Finalretailprice'         => $baseretailprice,
                'customboatitems'          => $customboatitems,
                'preferences'              => $preferences,
                'aud_gstamount'            => $aud_gstamount,
                'basedealerprice'          => $basedealerprice,
                'audinvoiceitemgst'        => $audinvoiceitemgst,
                'bankaccounts'             => $bankaccounts,
                'brandings'                => $brandings,


            ]);


        // return $pdf->stream();
        return $pdf->download(env('APP_INVOICE_URL') . $id . '_' . time() . '.pdf');

    }

    public function Schedule(Request $request)
    {
        if ($request->ajax()) {
            $input = $request->all();

            $order_id = $input[ 'order_id' ];
            $orderschedule = DB::table('boat_order')
                               ->join('boat_order_schedule', 'boat_order.order_id', '=', 'boat_order_schedule.order_id')
                               ->select('boat_order.order_id', 'boat_order.user_id', 'boat_order.req_ship',
                                   'boat_order.planned_pre_prod', 'boat_order.est_ship', 'boat_order_schedule.*')
                               ->where('boat_order.order_id', $order_id)->get();
            $order = new Object_();
            if ( !$orderschedule->isEmpty()) {

                $ordersh = $orderschedule;


            } else {

                $orders = DB::table('boat_order')
                            ->select('order_id', 'user_id', 'req_ship', 'planned_pre_prod', 'est_ship')
                            ->where('order_id', $order_id)
                            ->get();

                foreach ($orders as $ordernew) {

                    $order->order_id = $order_id;
                    $order->user_id = $ordernew->user_id;
                    $order->freight = "";
                    $order->freight_service = "";
                    $order->loading_port = "";
                    $order->discharge_port = "";
                    $order->vessel = "";
                    $order->cutoff_date = "";
                    $order->shipment_date = "";
                    $order->arrival_date = "";
                    $order->req_ship = $ordernew->req_ship;
                    $order->planned_pre_prod = $ordernew->planned_pre_prod;
                    $order->est_ship = $ordernew->est_ship;
                    $order->bolnumber = "";
                    $order->est_completion_date = "";
                }

                $ordersh[] = $order;
            }


            return view('admindashboard::schedule', compact('ordersh'));
        }
    }

    public function UpdateSchedule(Request $request)
    {

        // print_r($_POST);
        $input = $request->all();
        $order_id = $input[ 'order_id' ];
        $user_id = $input[ 'user_id' ];
        $freight = $input[ 'freight' ];
        $freight_service = $input[ 'freight_service' ];
        $loading_port = $input[ 'loading_port' ];
        $discharge_port = $input[ 'discharge_port' ];
        $vessel = $input[ 'vessel' ];
        $req_ship = $input[ 'req_ship' ] ? date('Y-m-d H:i:s', strtotime($input[ 'req_ship' ])) : null;
        $send_email = @$input[ 'schduleemail' ];
        $planned_pre_prod = $input[ 'planned_pre_prod' ] ? date('Y-m-d H:i:s',
            strtotime($input[ 'planned_pre_prod' ])) : null;

        $est_ship = $input[ 'est_ship' ] ? date('Y-m-d H:i:s', strtotime($input[ 'est_ship' ])) : null;
        $est_completion_date = $input[ 'est_completion_date' ] ? date('Y-m-d H:i:s',
            strtotime($input[ 'est_completion_date' ])) : null;

        $cutoff = $input[ 'cutoff' ] ? date('Y-m-d H:i:s', strtotime($input[ 'cutoff' ])) : null;

        $date_shipment = $input[ 'date_shipment' ] ? date('Y-m-d H:i:s', strtotime($input[ 'date_shipment' ])) : null;

        $date_arrival = $input[ 'date_arrival' ] ? date('Y-m-d H:i:s', strtotime($input[ 'date_arrival' ])) : null;

        $bolnumber = $input[ 'bolnumber' ];

        $plannedPostProd = $input[ 'planned_post_prod' ] ? date('Y-m-d H:i:s',
            strtotime($input[ 'planned_post_prod' ])) : null;

        $count = DB::table('boat_order_schedule')->where('order_id', $order_id)->count();


        $orders = DB::table('boat_order')
                    ->where('order_id', $order_id)
                    ->get();
        $editreq_ship = "";
        $editplanned_pre_prod = "";
        $editest_ship = "";
        $editcutoff = "";
        $editarrival = "";
        $editshipment = "";
        $estCompletionDate = '';
        $editPlannedPostProd = '';

        $reqShipEmail = '';
        $plannedPreProdEmail = '';
        $estShpEmail = '';
        $emailCutOffEmail = '';
        $dateShipmentEmail = '';
        $dateArrivalEmail = '';
        $estCompletionDateEmail = '';
        $editPlannedPostProdEmail = '';

        if (preg_match("/[1-9]/", $input[ 'req_ship' ])) {
            $editreq_ship = $input[ 'req_ship' ] == date('Y-m-d', strtotime($orders[ 0 ]->req_ship)) ? "" : " <br />Changed Req Ship
 From " . $orders[ 0 ]->req_ship . " To " . $input[ 'req_ship' ];
            $reqShipEmail = $input[ 'req_ship' ] == date('Y-m-d',
                strtotime($orders[ 0 ]->req_ship)) ? "" : 'Req Ship: ' . $input[ 'req_ship' ];
        }
        if (preg_match("/[1-9]/", $input[ 'planned_pre_prod' ])) {
            $editplanned_pre_prod = $input[ 'planned_pre_prod' ] == date('Y-m-d',
                strtotime($orders[ 0 ]->planned_pre_prod)) ? "" : " <br />Changed Pre Prod Conf From " . $orders[ 0 ]->planned_pre_prod . " To " . $input[ 'planned_pre_prod' ];
            $plannedPreProdEmail = $input[ 'planned_pre_prod' ] == date('Y-m-d',
                strtotime($orders[ 0 ]->planned_pre_prod)) ? "" : 'Planned Pre Prod: ' . $input[ 'planned_pre_prod' ];
        }
        if (preg_match("/[1-9]/", $input[ 'est_ship' ])) {
            $editest_ship = $input[ 'est_ship' ] == date('Y-m-d',
                strtotime($orders[ 0 ]->est_ship)) ? "" : " <br />Changed Est Ship From " . $orders[ 0 ]->est_ship . " To " . $input[ 'est_ship' ];
            $estShpEmail = $input[ 'est_ship' ] == date('Y-m-d',
                strtotime($orders[ 0 ]->est_ship)) ? "" : 'Edt Ship: ' . $input[ 'est_ship' ];
        }

        $schedule = DB::table('boat_order_schedule')
                      ->where('order_id', $order_id)
                      ->get();

        if ( !$schedule->isEmpty()) {
            if (preg_match("/[1-9]/", $input[ 'cutoff' ])) {
                $editcutoff = $input[ 'cutoff' ] == date('Y-m-d',
                    strtotime($schedule[ 0 ]->cutoff_date)) ? "" : " <br />Changed Cut-Off Date
 From " . $schedule[ 0 ]->cutoff_date . " To " . $input[ 'cutoff' ];
                $emailCutOffEmail = $input[ 'cutoff' ] == date('Y-m-d',
                    strtotime($schedule[ 0 ]->cutoff_date)) ? "" : 'Cut-Off Date: ' . $input[ 'cutoff' ];
            }
            if (preg_match("/[1-9]/", $input[ 'date_shipment' ])) {
                $editshipment = $input[ 'date_shipment' ] == date('Y-m-d',
                    strtotime($schedule[ 0 ]->shipment_date)) ? "" : " <br />Changed Date of Shipment From " . $schedule[ 0 ]->shipment_date . " To " . $input[ 'date_shipment' ];
                $dateShipmentEmail = $input[ 'date_shipment' ] == date('Y-m-d',
                    strtotime($schedule[ 0 ]->shipment_date)) ? "" : 'Date of Shipment: ' . $input[ 'date_shipment' ];
            }
            if (preg_match("/[1-9]/", $input[ 'date_arrival' ])) {
                $editarrival = $input[ 'date_arrival' ] == date('Y-m-d',
                    strtotime($schedule[ 0 ]->arrival_date)) ? "" : " <br />Changed Date of Arrival From " . $schedule[ 0 ]->arrival_date . " To " . $input[ 'date_arrival' ];
                $dateArrivalEmail = $input[ 'date_arrival' ] == date('Y-m-d',
                    strtotime($schedule[ 0 ]->arrival_date)) ? "" : 'Date of Arrival: ' . $input[ 'date_arrival' ];
            }

            $editfreight = $freight == $schedule[ 0 ]->freight ? "" : " <br />Changed Req Freight From " . $schedule[ 0 ]->freight . " To " . $freight;
            $freightEmail = $freight == $schedule[ 0 ]->freight ? "" : "Req Freight: " . $freight;

            $editfreightser = $freight_service == $schedule[ 0 ]->freight_service ? "" : " <br />Changed Req Freight Service From " . $schedule[ 0 ]->freight_service . " To " . $freight_service;
            $freightServiceEmail = $freight_service == $schedule[ 0 ]->freight_service ? "" : 'Req Freight Service: ' . $freight_service;;

            $editloading = $loading_port == $schedule[ 0 ]->loading_port ? "" : " <br />Changed Port Of Loading From " . $schedule[ 0 ]->loading_port . " To " . $loading_port;
            $loadingPortEmail = $loading_port == $schedule[ 0 ]->loading_port ? "" : 'Port Of Loading: ' . $loading_port;

            $editdischarge = $discharge_port == $schedule[ 0 ]->discharge_port ? "" : " <br />Changed Port of Discharge From " . $schedule[ 0 ]->discharge_port . " To " . $discharge_port;
            $dischargePortEmail = $discharge_port == $schedule[ 0 ]->discharge_port ? "" : 'Port of Discharge: ' . $discharge_port;

            $editvessel = $vessel == $schedule[ 0 ]->vessel ? "" : " <br />Changed Vessel From " . $schedule[ 0 ]->vessel . " To " . $vessel;
            $vesselEmail = $vessel == $schedule[ 0 ]->vessel ? "" : 'Vessel: ' . $vessel;

            $editbol = $bolnumber == $schedule[ 0 ]->bolnumber ? "" : " <br />Changed Booking/BOL Number From " . $schedule[ 0 ]->bolnumber . " To " . $bolnumber;
            $bolNumberEmail = $bolnumber == $schedule[ 0 ]->bolnumber ? "" : 'Booking/BOL Number: ' . $bolnumber;

            if (preg_match("/[1-9]/", $input[ 'est_completion_date' ])) {
                $estCompletionDate = $input[ 'est_completion_date' ] == date('Y-m-d',
                    strtotime($schedule[ 0 ]->est_completion_date)) ? '' : '<br>Change EST Completion Date From ' . $schedule[ 0 ]->est_completion_date . ' To ' . $input[ 'est_completion_date' ];
                $estCompletionDateEmail = $input[ 'est_completion_date' ] == date('Y-m-d',
                    strtotime($schedule[ 0 ]->est_completion_date)) ? ""
                    : 'Est Completion Date: ' . $input[ 'est_completion_date' ];
            }
            if (preg_match("/[1-9]/", $input[ 'planned_post_prod' ])) {
                $editPlannedPostProd = $input[ 'planned_post_prod' ] == date('Y-m-d',
                    strtotime($schedule[ 0 ]->planned_post_prod)) ? "" : " <br />Changed Planned Pre-Prod " . $schedule[ 0 ]->planned_post_prod . " To " . $input[ 'planned_post_prod' ];
                $editPlannedPostProdEmail = $input[ 'planned_post_prod' ] == date('Y-m-d',
                    strtotime($schedule[ 0 ]->planned_post_prod)) ? "" : 'Planned Pre-Prod Date: ' . $input[ 'planned_post_prod' ];
            }

        } else {
            if (preg_match("/[1-9]/", $input[ 'cutoff' ])) {
                $editcutoff = $input[ 'cutoff' ] != "" ? " <br />Added Boat Cut-Off Date: " . $input[ 'cutoff' ] : "";
                $emailCutOffEmail = $input[ 'cutoff' ] != "" ? "Cut-Off Date: " . $input[ 'cutoff' ] : "";
            }

            if (preg_match("/[1-9]/", $input[ 'date_shipment' ])) {
                $editshipment = "<br />Added Date of Shipment:  " . $input[ 'date_shipment' ];
                $dateShipmentEmail = "Date of Shipment: " . $input[ 'date_shipment' ];
            }
            if (preg_match("/[1-9]/", $input[ 'date_arrival' ])) {
                $editarrival = " <br />Added Date of Arrival: " . $input[ 'date_arrival' ];
                $dateArrivalEmail = 'Date of Arrival: ' . $input[ 'date_arrival' ];
            }
            if (preg_match("/[1-9]/", $input[ 'planned_post_prod' ])) {
                $editPlannedPostProd = " <br />Added Planned Pre-Prod: " . $input[ 'planned_post_prod' ];
                $editPlannedPostProdEmail = 'Planned Pre-Prod Date: ' . $input[ 'planned_post_prod' ];
            }
            $editfreight = $freight != "" ? " <br />Added Req Freight: " . $freight : "";
            $freightEmail = $freight != "" ? "Freight: " . $freight : "";;

            $editfreightser = $freight_service != "" ? " <br />Added Req Freight Service: " . $freight_service : "";
            $freightServiceEmail = $freight_service != "" ? "Freight Service: " . $freight_service : "";

            $editloading = $loading_port != "" ? " <br />Added Port Of Loading:  " . $loading_port : "";
            $loadingPortEmail = $loading_port != "" ? "Port Of Loading: " . $loading_port : "";

            $editdischarge = $discharge_port != "" ? "<br />Added Port of Discharge: " . $discharge_port : "";
            $dischargePortEmail = $discharge_port != "" ? "Port of Discharge: " . $discharge_port : "";

            $editvessel = $vessel != "" ? " <br />Added Vessel: " . $vessel : "";
            $vesselEmail = $vessel != "" ? "Vessel: " . $vessel : "";

            $editbol = $bolnumber != "" ? " <br />Added Booking/BOL Number: " . $bolnumber : "";
            $bolNumberEmail = $bolnumber != "" ? "Booking/BOL Number: " . $bolnumber : "";

            if (preg_match("/[1-9]/", $input[ 'est_completion_date' ])) {
                $estCompletionDate = '<br>Added Est Completion Date: ' . $input[ 'est_completion_date' ];
                $estCompletionDateEmail = 'Est Completion Date: ' . $input[ 'est_completion_date' ];
            }

            if (empty($reqShipEmail) && empty($plannedPreProdEmail) && empty($estShpEmail) && empty($emailCutOffEmail)
                && empty($dateShipmentEmail) && empty($dateArrivalEmail) && empty($freightEmail) && empty($freightServiceEmail)
                && empty($loadingPortEmail) && empty($dischargePortEmail) && empty($vesselEmail)
                && empty($bolNumberEmail) && empty($estCompletionDateEmail) && empty($editPlannedPostProdEmail)) {
                return redirect()->back()->with('danger', 'Please fill the details.');
            }
        }

        if ($count > 0) {

            DB::update('update boat_order_schedule set user_id=?,freight=?,freight_service=?,req_ship=?,loading_port=?,discharge_port=?,planned_pre_prod=?,
                               est_ship=?,est_completion_date=?,vessel=?,cutoff_date=?,shipment_date=?,arrival_date=?,bolnumber=?,planned_post_prod=?,updated_at=? where order_id = ?',
                [

                    $user_id,
                    $freight,
                    $freight_service,
                    $req_ship,
                    $loading_port,
                    $discharge_port,
                    $planned_pre_prod,
                    $est_ship,
                    $est_completion_date,
                    $vessel,
                    $cutoff,
                    $date_shipment,
                    $date_arrival,
                    $bolnumber,
                    $plannedPostProd,
                    Carbon::now(),
                    $order_id
                ]);

            DB::update('update boat_order set req_ship=?,planned_pre_prod=?,est_ship=?,updated_at=? where order_id = ?',
                [

                    $req_ship,
                    $planned_pre_prod,
                    $est_ship,
                    Carbon::now(),
                    $order_id
                ]);
        } else {

            $data = [
                'order_id'            => $order_id,
                'user_id'             => $user_id,
                'freight'             => $freight,
                'freight_service'     => $freight_service,
                'req_ship'            => $req_ship,
                'loading_port'        => $loading_port,
                'discharge_port'      => $discharge_port,
                'planned_pre_prod'    => $planned_pre_prod,
                'est_ship'            => $est_ship,
                'est_completion_date' => $est_completion_date,
                'vessel'              => $vessel,
                'cutoff_date'         => $cutoff,
                'shipment_date'       => $date_shipment,
                'arrival_date'        => $date_arrival,
                'bolnumber'           => $bolnumber,
                'planned_post_prod'   => $plannedPostProd,
                'created_at'          => date('Y-m-d H:i:s'),
                'updated_at'          => date('Y-m-d H:i:s'),
            ];

            //return $data;
            $db = DB::table('boat_order_schedule')->insertGetId($data);

            DB::update('update boat_order set req_ship=?,planned_pre_prod=?,est_ship=?,updated_at=? where order_id = ?',
                [

                    $req_ship,
                    $planned_pre_prod,
                    $est_ship,
                    Carbon::now(),
                    $order_id
                ]);

        }

        $name = Auth::user()->name;
        $log = $name . " Updated  Shipment For <b> Boat Order ID: " . $order_id . "</b>
 $editfreight $editfreightser $editreq_ship $editloading $editdischarge $editplanned_pre_prod $editest_ship $editvessel $editcutoff $editshipment $editarrival $editbol $estCompletionDate $editPlannedPostProd";

        if ($send_email == 1) {
            $log .= "<br />Checked email to send";
        }


        $dlog = "Updated  Shipment For <b> Boat Order ID: " . $order_id . "</b>
 $editfreight $editfreightser $editreq_ship $editloading $editdischarge $editplanned_pre_prod $editest_ship $editvessel $editcutoff $editshipment $editarrival $editbol $estCompletionDate $editPlannedPostProd";

        $dcid = DB::table('boat_order')
                  ->where('order_id', $order_id)
                  ->first()
            ->dc_id;

        \OrderLogActivity::OrderaddToLog($log, $type = 'order', $order_id, $dcid);

        if (empty($reqShipEmail) && empty($plannedPreProdEmail) && empty($estShpEmail) &&
            empty($emailCutOffEmail) && empty($dateShipmentEmail) && empty($dateArrivalEmail) && empty($freightEmail)
            && empty($freightServiceEmail) && empty($loadingPortEmail) && empty($dischargePortEmail) && empty($vesselEmail)
            && empty($bolNumberEmail) && empty($estCompletionDateEmail) && empty($editPlannedPostProdEmail)) {
            return redirect()->back()->with('danger', 'Please fill the details.');
        }
        NotificationMessageCenter::adminNotification($orders[ 0 ]->user_id, $order_id, 'boat', $log, '#schedule');
        NotificationMessageCenter::userNotification($orders[ 0 ]->user_id, $order_id, 'boat', $dlog, '#schedule');

        if ($send_email == 1) {
            $emailLog = "Schedule for Boat Order ID: $order_id<br><br>";
            if ($reqShipEmail != '') {
                $emailLog .= "$reqShipEmail<br>";
            }
            if ($plannedPreProdEmail != '') {
                $emailLog .= "$plannedPreProdEmail<br>";
            }
            if ($estShpEmail != '') {
                $emailLog .= "$estShpEmail<br>";
            }
            if ($emailCutOffEmail != '') {
                $emailLog .= "$emailCutOffEmail<br>";
            }
            if ($dateShipmentEmail != '') {
                $emailLog .= "$dateShipmentEmail<br>";
            }
            if ($dateArrivalEmail != '') {
                $emailLog .= "$dateArrivalEmail<br>";
            }
            if ($freightEmail != '') {
                $emailLog .= "$freightEmail<br>";
            }
            if ($freightServiceEmail != '') {
                $emailLog .= "$freightServiceEmail<br>";
            }
            if ($loadingPortEmail != '') {
                $emailLog .= "$loadingPortEmail<br>";
            }
            if ($dischargePortEmail != '') {
                $emailLog .= "$dischargePortEmail<br>";
            }
            if ($vesselEmail != '') {
                $emailLog .= "$vesselEmail<br>";
            }
            if ($bolNumberEmail != '') {
                $emailLog .= "$bolNumberEmail<br>";
            }
            if ($estCompletionDateEmail != '') {
                $emailLog .= "$estCompletionDateEmail<br>";
            }
            if ($editPlannedPostProdEmail != '') {
                $emailLog .= "$editPlannedPostProdEmail<br>";
            }

            //Email
            $email = [];
            $emailQuery = DB::table('email_preferences_user')->select('user_id', 'email')
                            ->where(['type' => 'boat', 'user_id' => $orders[ 0 ]->user_id,])->get()->toArray();
            $getUser = DB::table('users')->select('id', 'name', 'parent_company')
                         ->where('id', $orders[ 0 ]->user_id)->first();
            $child = array_filter($emailQuery);
            if (empty($child)) {
                $updated_emails = DB::table('email_preferences_user')->select('email')
                                    ->where(['user_id' => $getUser->parent_company, 'type' => 'boat'])
                                    ->get()->toArray();
                foreach ($updated_emails as $value) {
                    $email[] = trim($value->email);
                }
            }
            foreach ($emailQuery as $value) {
                $email[] = trim($value->email);
            }

            $data = [
                'email'   => $email,
                'name'    => $getUser->name,
                'subject' => env('APP_NAME') . " - Schedule for Boat Order ID: " . $orders[ 0 ]->order_id,
                'message' => '<div>Hey ' . ucfirst($getUser->name) . ',</div><br>
                                ' . $emailLog . '
                                <br><div>Regards,</div>
                                <div>' . env('APP_NAME') . ' Team</div>',
                'content' => [
                    'order_id'  => $orders[ 0 ]->order_id,
                    'status'    => 'Testing',
                    'user_name' => ucfirst($getUser->name),
                    'emailLog'  => $emailLog,
                    'message'   => '<div>Hey ' . ucfirst($getUser->name) . ',</div><br>
                                ' . $emailLog . '
                                <br><div>Regards,</div>
                                <div>' . env('APP_NAME') . ' Team</div>',
                ],
            ];


            try {
                $userId = $orders[ 0 ]->user_id;

                $parentusercheck = User::find($userId);

                if (@$parentusercheck->parent_company == 0) {

                    $parentid = $userId;
                } else {

                    $parentid = $parentusercheck->parent_company;
                }

                $checksendemail = User::find($parentid);

                if ($checksendemail == 1) {
                    EmailTemplatesController::sendEmail($data, "update_boat_schedule", "dealer");

                    /*Mail::send([], [], function ($message) use ($data) {
                        $message->to($data[ 'email' ])
                                ->subject($data[ 'subject' ])->addPart($data[ 'message' ], 'text/html');
                    });*/
                    EmailLogs::sendLogs($getUser->id, $orders[ 0 ]->order_id, 'boat', $data[ 'email' ],
                        $data[ 'subject' ],
                        $data[ 'message' ]);
                }
            } catch (\Exception $e) {

            }


        }

        if ($editfreight != '') {
            //NotificationMessageCenter::adminNotification($orders[ 0 ]->user_id, $order_id, 'boat-req-freight');
            //NotificationMessageCenter::userNotification($orders[ 0 ]->user_id, $order_id, 'boat-req_freight');
        }
        if ($editfreightser != '') {
            //NotificationMessageCenter::adminNotification($orders[ 0 ]->user_id, $order_id, 'boat-req-freight-service');
            //NotificationMessageCenter::userNotification($orders[ 0 ]->user_id, $order_id, 'boat-req_freight_service');
        }
        if ($editreq_ship != '') {
            //NotificationMessageCenter::adminNotification($orders[ 0 ]->user_id, $order_id, 'boat-req-ship');
            //NotificationMessageCenter::userNotification($orders[ 0 ]->user_id, $order_id, 'boat-req_ship');
        }
        if ($editloading != '') {
            //NotificationMessageCenter::adminNotification($orders[ 0 ]->user_id, $order_id, 'boat-port-loading');
            //NotificationMessageCenter::userNotification($orders[ 0 ]->user_id, $order_id, 'boat-port_loading');
        }
        if ($editdischarge != '') {
            //NotificationMessageCenter::adminNotification($orders[ 0 ]->user_id, $order_id, 'boat-port-discharge');
            //NotificationMessageCenter::userNotification($orders[ 0 ]->user_id, $order_id, 'boat-port_discharge');
        }
        if ($editplanned_pre_prod != '') {
            //NotificationMessageCenter::adminNotification($orders[ 0 ]->user_id, $order_id, 'boat-pre-prod_conf');
            //NotificationMessageCenter::userNotification($orders[ 0 ]->user_id, $order_id, 'boat-pre_prod_conf');
        }
        if ($editest_ship != '') {
            //NotificationMessageCenter::adminNotification($orders[ 0 ]->user_id, $order_id, 'boat-est-build-date');
            //NotificationMessageCenter::userNotification($orders[ 0 ]->user_id, $order_id, 'boat-est_build_date');
        }
        if ($estCompletionDate != '') {
            //NotificationMessageCenter::adminNotification($orders[ 0 ]->user_id, $order_id, 'boat-est-completion-date');
            //NotificationMessageCenter::userNotification($orders[ 0 ]->user_id, $order_id, 'boat-est_completion_date');
        }
        if ($editvessel != '') {
            //NotificationMessageCenter::adminNotification($orders[ 0 ]->user_id, $order_id, 'boat-vessel');
            //NotificationMessageCenter::userNotification($orders[ 0 ]->user_id, $order_id, 'boat-vessel');
        }
        if ($editcutoff != '') {
            //NotificationMessageCenter::adminNotification($orders[ 0 ]->user_id, $order_id, 'boat-cut-off-date');
            //NotificationMessageCenter::userNotification($orders[ 0 ]->user_id, $order_id, 'boat-cut_off_date');
        }
        if ($editshipment != '') {
            //NotificationMessageCenter::adminNotification($orders[ 0 ]->user_id, $order_id, 'boat-shipment');
            //NotificationMessageCenter::userNotification($orders[ 0 ]->user_id, $order_id, 'boat-shipment');
        }
        if ($editarrival != '') {
            //NotificationMessageCenter::adminNotification($orders[ 0 ]->user_id, $order_id, 'boat-arrival');
            //NotificationMessageCenter::userNotification($orders[ 0 ]->user_id, $order_id, 'boat-arrival');
        }
        if ($editbol != '') {
            //NotificationMessageCenter::adminNotification($orders[ 0 ]->user_id, $order_id, 'boat-booking');
            //NotificationMessageCenter::userNotification($orders[ 0 ]->user_id, $order_id, 'boat-booking');
        }

        //return redirect('/admindashboard/')->with('success', 'Schedule Edited successfully.');

        // return redirect()->back()->with('success', 'Schedule Edited successfully.')->withInput(['tab' => 'schedule-tab']);
        //return redirect()->back()->with('success', 'Schedule Updated successfully and email sent to User.');
        //return redirect('/admindashboard/'.$order_id.'/edit')->with('success', 'Order Edited successfully.');

        $emailtext = "";
        if ($send_email == 1) {
            $emailtext = " and email sent to User.";
        }
        if ($input[ 'redirect' ] == 'on') {


            return redirect()->route('admindashboard')
                             ->with('success', 'Schedule Updated successfully ' . $emailtext);
        } elseif ($input[ 'redirect' ] == 'off') {
            return redirect()->back()->with('success', 'Schedule Updated successfully ' . $emailtext);
        }
    }

    /**
     * AJAX for file upload method
     *
     * @param Request $request
     * @param         $id
     * @return mixed
     * @author AJ
     */
    public function tvc(Request $request, $id)
    {
        $name = Auth::user()->name;


        $type = '';
        $fileName = '';
        $organizationkey = Session::get('organization_key');
        $env = env('AWS_SERVER') . '/' . $organizationkey;

        if ( !empty($request->file('file_1'))) {

            $request->validate([
                'file_1' => 'required|mimes:pdf|max:4096',
            ]);

            $file = $request->file('file_1');
            $fileName = 'Trailer_Certificate.pdf';
            $type = 'Trailer';

            Storage::disk('s3')->put($env . '/' . $id . '/' . $fileName, file_get_contents($file));

            //$file = $request->file('file_1');
            //$fileName = 'Trailer_Certificate.pdf';
            //$file->getClientOriginalExtension();
            //$file->move(storage_path('app/public/documents/' . $id), $fileName);
            $log = $name . " Uploaded <b>$type Certificate</b> <br /><b>Boat Order: " . $id . "</b>";
        }

        if ( !empty($request->file('file_2'))) {

            $request->validate([
                'file_2' => 'required|mimes:pdf|max:4096',
            ]);

            $file = $request->file('file_2');
            $fileName = 'Vessel_Certificate.pdf';
            $type = 'Vessel';
            Storage::disk('s3')->put($env . '/' . $id . '/' . $fileName, file_get_contents($file));

            $log = $name . " Uploaded <b>$type Certificate</b> <br /><b>Boat Order ID: " . $id . "</b>";
        }

        if ( !empty($request->file('file_3'))) {

            $request->validate([
                'file_3' => 'required|mimes:pdf|max:4096',
            ]);

            $file = $request->file('file_3');
            $fileName = 'Builders_Certificate.pdf';
            $type = 'Builders';
            Storage::disk('s3')->put($env . '/' . $id . '/' . $fileName, file_get_contents($file));
            $log = $name . " Uploaded <b>$type Certificate</b> <br /><b>Boat Order ID: " . $id . "</b>";
        }

        if ( !empty($request->file('file_4'))) {

            $request->validate([
                'file_4' => 'required|mimes:pdf|max:4096',
            ]);

            $file = $request->file('file_4');
            $fileName = 'House_Bill_of_Lading.pdf';
            $type = 'House';
            Storage::disk('s3')->put($env . '/' . $id . '/' . $fileName, file_get_contents($file));
            $log = $name . " Uploaded <b>$type Bill of Lading</b> <br /><b>Boat Order ID: " . $id . "</b>";
        }

        if ( !empty($request->file('file_5'))) {

            $request->validate([
                'file_5' => 'required|mimes:pdf|max:4096',
            ]);

            $file = $request->file('file_5');
            $fileName = 'Vehicle_Import_Permit.pdf';
            $type = 'Vehicle';
            Storage::disk('s3')->put($env . '/' . $id . '/' . $fileName, file_get_contents($file));
            $log = $name . " Uploaded <b>$type Import Permit </b><br /><b>Boat Order ID: " . $id . "</b>";
        }

        if ( !empty($request->file('file_6'))) {

            $request->validate([
                'file_6' => 'required|mimes:pdf|max:4096',
            ]);

            $file = $request->file('file_6');
            $fileName = 'Delivery_Order.pdf';
            $type = 'Delivery';
            Storage::disk('s3')->put($env . '/' . $id . '/' . $fileName, file_get_contents($file));
            $log = $name . " Uploaded <b>$type Order </b><br /><b>Boat Order ID: " . $id . "</b>";
        }

        if ( !empty($request->file('file_7'))) {

            $request->validate([
                'file_7' => 'required|mimes:pdf|max:4096',
            ]);

            $file = $request->file('file_7');
            $fileName = 'Master_Bill_of_Lading.pdf';
            $type = 'Master';
            Storage::disk('s3')->put($env . '/' . $id . '/' . $fileName, file_get_contents($file));
            $log = $name . " Uploaded <b>$type Bill of Lading </b><br /><b>Boat Order ID: " . $id . "</b>";
        }

        if ( !empty($request->file('file_8'))) {

            $request->validate([
                'file_8' => 'required|mimes:pdf|max:4096',
            ]);

            $file = $request->file('file_8');
            $fileName = 'Dock_Receipt.pdf';
            $type = 'Receipt';
            Storage::disk('s3')->put($env . '/' . $id . '/' . $fileName, file_get_contents($file));
            $log = $name . " Uploaded <b>$type</b><br /><b>Boat Order ID: " . $id . "</b>";
        }

        if ( !empty($request->hasFile('file_9'))) {
            $request->validate([
                'file_9' => 'required|max:4096',
            ]);

            $file = $request->file('file_9');
            $replace = preg_replace('/\s+/', '_', $file->getClientOriginalName());
            $fileName = time() . '_' . $replace;
            $type = 'Others';
            Storage::disk('s3')->put($env . '/' . $id . '/' . $fileName, file_get_contents($file));

            //$file->getClientOriginalExtension();
            //$file->move(storage_path('app/public/documents/' . $id), $fileName);

            $log = $name . " Uploaded <b>CE $type Certificate[$fileName]</b>  <br /><b>Boat Order ID: " . $id . "</b>";
        }

        if ( !empty($request->file('file_10'))) {

            $request->validate([
                'file_10' => 'required|mimes:pdf|max:4096',
            ]);

            $file = $request->file('file_10');
            $fileName = 'Confirmation.pdf';
            $type = 'Confirmation';
            Storage::disk('s3')->put($env . '/' . $id . '/' . $fileName, file_get_contents($file));
            $log = $name . " Uploaded <b>$type</b><br /><b>Boat Order ID: " . $id . "</b>";
        }

        if ( !empty($request->hasFile('file_11'))) {
            $request->validate([
                'file_11' => 'required|mimes:jpeg,jpg,png,JPG|max:4096',
            ]);

            $file = $request->file('file_11');
            //dump($file);
            $replace = preg_replace('/\s+/', '_', $file->getClientOriginalName());
            $fileName = time() . '_' . $replace;

            $type = 'Image';

            //Storage::disk('local')->put($env . '/' . $id . '/' . $fileName, file_get_contents($file));
            Storage::disk('s3')->put($env . '/' . $id . '/' . $fileName, file_get_contents($file));

            //$file->getClientOriginalExtension();
            //$file->move(storage_path('app/public/documents/' . $id), $fileName);

            $log = $name . " Uploaded <b>$type [$fileName]</b>  <br /><b>Boat Order ID: " . $id . "</b>";
        }

        if ( !empty($request->file('file_12'))) {

            $request->validate([
                'file_12' => 'required|mimes:pdf|max:4096',
            ]);

            $file = $request->file('file_12');
            $fileName = 'Delivery_Invoice.pdf';
            $type = 'DeliveryInvoice';
            //Storage::disk('local')->put($env . '/' . $id . '/' . $fileName, file_get_contents($file));
            Storage::disk('s3')->put($env . '/' . $id . '/' . $fileName, file_get_contents($file));
            $log = $name . " Uploaded <b>$type Order </b><br /><b>Boat Order ID: " . $id . "</b>";
        }

        if ( !empty($request->file('file_13'))) {
            $query = DB::table('documents_in_admin_dashboard')
                       ->where(['type' => 'Invoices', 'order_id' => $id,])->count();

            $request->validate([
                'file_13' => 'required|mimes:pdf|max:4096',
            ]);

            if ($query > 10) {
                return redirect()->back()->with('danger', 'Maximum Files 10');
            }
            $file = $request->file('file_13');
            $replace = preg_replace('/\s+/', '_', $file->getClientOriginalName());
            $fileName = time() . '_' . $replace;

            $type = 'Invoices';
            Storage::disk('s3')->put($env . '/' . $id . '/' . $fileName, file_get_contents($file));
            $log = $name . " Uploaded <b>Invoice Pdf [$fileName]</b>  <br /><b>Boat Order ID: " . $id . "</b>";
        }

        if ( !empty($request->file('file_14'))) {
            $request->validate([
                'file_14' => 'required|mimes:pdf|max:4096',
            ]);
            $file = $request->file('file_14');
            $fileName = 'Insurance_Certificate.pdf';
            $type = 'InsuranceCertificate';
            Storage::disk('s3')->put($env . '/' . $id . '/' . $fileName, file_get_contents($file));
            $log = $name . " Uploaded <b>$type</b><br /><b>Boat Order ID: " . $id . "</b>";
        }

        if ( !empty($request->file('file'))) {

            $file = $request->file('file');
            $replace = preg_replace('/\s+/', '_', $file->getClientOriginalName());
            $fileName = time() . '_' . $replace;

            $type = 'admindocument';
            Storage::disk('s3')->put($env . '/' . $id . '/' . $fileName, file_get_contents($file));
            $log = $name . " Uploaded <b>$type</b><br /><b>Boat Order ID: " . $id . "</b>";


        }

        if ($fileName == '' || $type == '') {
            return abort(422, 'Validation Failed');
        }

        $db = DB::table('documents_in_admin_dashboard')->insertGetId([
            'order_id'   => $id,
            'user_id'    => Auth::id(),
            'type'       => $type,
            'document'   => $fileName,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        $dcid = DB::table('boat_order')
                  ->where('order_id', $id)
                  ->first()
            ->dc_id;

        \OrderLogActivity::OrderaddToLog($log, $type = 'document', $id, $dcid);
        $check = \request()->session()->flash('success', 'Document Created successfully.');

        if ( !empty($request->file('file'))) {

            $lastinsert = DB::table('documents_in_admin_dashboard')
                            ->join('users', 'documents_in_admin_dashboard.user_id', '=', 'users.id')
                            ->select('documents_in_admin_dashboard.*', 'users.name')
                            ->where('documents_in_admin_dashboard.id', $db)->first();

            return response()->json(['success' => $fileName, 'lastinsert' => $lastinsert]);

        } else {
            return redirect('/admindashboard/' . $id . '/edit')->withInput(['tab' => 'documents-tab']);
        }
    }

    public function DeleteAttachmentAdminDocument(Request $request)
    {
        if ($request->ajax()) {
            $image = DB::table('documents_in_admin_dashboard')
                       ->select('*')
                       ->where(['id' => $request->attachment_id])
                       ->first();

            $log = Auth::user()->name . " has Deleted the Attachment <b>Order ID: " . $request->order_id . "</b>
                    <br>Image Name: <b>$image->document</b>";

            $attachment_id = $request->attachment_id;
            $order_id = $request->order_id;
            $organizationkey = Session::get('organization_key');
            $env = env('AWS_SERVER') . '/' . $organizationkey;
            Storage::disk('s3')->delete($env . '/' . $image->order_id . '/' . $image->document);
            DB::table('documents_in_admin_dashboard')
              ->where('id', $attachment_id)
              ->where('order_id', $order_id)
              ->delete();
            \OrderLogActivity::OrderaddToLog($log, 'order', $request->order_id);

            return response()->json($request);
        }
    }

    public function GetAttachments(Request $request)
    {

        if ($request->ajax()) {
            $input = $request->all();

            $images = DB::table('documents_in_admin_dashboard')
                        ->where('id', $input[ 'admin_attachment_id' ])
                        ->get()->first();


            $organizationkey = Session::get('organization_key');
            $env = env('AWS_SERVER') . '/' . $organizationkey;
            $imagepath = $env . '/' . $images->order_id . '/' . $images->document;
            $bucketimage = Storage::disk('s3')->temporaryUrl(
                $imagepath, Carbon::now()->addMinutes(2)
            );

            return $bucketimage;

        }


    }


    public function admininvoice(Request $request, $id)
    {


        $name = Auth::user()->name;

        $type = '';
        $fileName = '';
        $organizationkey = Session::get('organization_key');
        $env = env('AWS_SERVER') . '/' . $organizationkey;

        if ( !empty($request->file('invoice_doc'))) {

            $request->validate([
                //  'invoice_doc' => 'required|mimes:pdf|max:4096',
                'invoice_category'      => 'required',
                'invoice_date'          => 'required',
                'invoice_amount'        => 'required',
                'invoice_currency'      => 'required',
                'invoice_supplier_name' => 'required',
                'invoice_doc'           => 'required|max:4096',
            ]);


            $organizationkey = Session::get('organization_key');
            $env = env('AWS_SERVER') . '/' . $organizationkey;
            $image = $request->file('invoice_doc');

            $fileInfo = $image->getClientOriginalName();
            $filename = pathinfo($fileInfo, PATHINFO_FILENAME);
            $extension = pathinfo($fileInfo, PATHINFO_EXTENSION);
            $fileName = $filename . '-' . time() . '.' . $extension;
            Storage::disk('s3')->put($env . '/' . $id . '/admininvoice/' . $fileName, file_get_contents($image));

            $log = $name . " Uploaded <b>$type Document in Admin Invoice</b> <br /><b>Boat Order: " . $id . "</b>";
        }


        if ($fileName == '') {
            return abort(422, 'Validation Failed');
        }

        $db = DB::table('boat_order_admin_invoice')->insertGetId([
            'order_id'                       => $id,
            'invoice_id'                     => $request->invoice_id,
            'user_id'                        => Auth::id(),
            'invoice_category'               => $request->invoice_category,
            'invoice_date'                   => date('Y-m-d H:i:s', strtotime($request->invoice_date)),
            'invoice_amount'                 => $request->invoice_amount,
            'invoice_currency'               => $request->invoice_currency,
            'invoice_supplier_name'          => json_encode($request->invoice_supplier_name),
            'invoice_remittance_date'        => date('Y-m-d H:i:s', strtotime($request->invoice_remittance_date)),
            'invoice_remittance_reference'   => $request->invoice_remittance_reference,
            'invoice_remittance_bankaccount' => $request->invoice_remittance_bankaccount,
            'invoice_doc_original'           => $fileInfo,
            'invoice_doc'                    => $fileName,
            'created_at'                     => date('Y-m-d H:i:s'),
            'updated_at'                     => date('Y-m-d H:i:s'),
        ]);
        $dcid = DB::table('boat_order')
                  ->where('order_id', $id)
                  ->first()
            ->dc_id;

        \OrderLogActivity::OrderaddToLog($log, $type = 'order', $id, $dcid);
        $check = \request()->session()->flash('success', 'Created successfully.');

        return redirect('/admindashboard/' . $id . '/edit')->withInput(['tab' => 'profile-tab']);
    }

    public function DeleteAttachmentInvoice(Request $request)
    {
        if ($request->ajax()) {
            $image = DB::table('boat_order_admin_invoice')
                       ->select('*')
                       ->where(['id' => $request->attachment_id])
                       ->first();

            $log = Auth::user()->name . " has Deleted the Attachment Invoice <b> Boat Order ID: " . $request->order_id . "</b>
                    <br>Image Name: <b>$image->invoice_doc_original</b>";

            $attachment_id = $request->attachment_id;
            $order_id = $request->order_id;
            $organizationkey = Session::get('organization_key');
            $env = env('AWS_SERVER') . '/' . $organizationkey;
            Storage::disk('s3')->delete($env . '/' . $order_id . '/admininvoice/' . $image->invoice_doc);
            DB::table('boat_order_admin_invoice')
              ->where('id', $attachment_id)
              ->where('order_id', $order_id)
              ->delete();
            \OrderLogActivity::OrderaddToLog($log, 'order', $request->order_id);

            return response()->json($request);
        }
    }

    public function GetInvoiceAttachments(Request $request)
    {

        if ($request->ajax()) {
            $input = $request->all();

            $images = DB::table('boat_order_admin_invoice')
                        ->where('id', $input[ 'attachment_id' ])
                        ->get()->first();

            $organizationkey = Session::get('organization_key');
            $env = env('AWS_SERVER') . '/' . $organizationkey;

            $imagepath = $env . '/' . $images->order_id . '/admininvoice/' . $images->invoice_doc;
            $bucketimage = Storage::disk('s3')->temporaryUrl(
                $imagepath, Carbon::now()->addMinutes(2)
            );

            return $bucketimage;

        }


    }

    public function editInvoiceItem(Request $request)
    {
        if ($request->ajax()) {


            $admininvoice = DB::table('boat_order_admin_invoice')
                              ->where('id', $request->admininvoice_id)
                              ->get()->first();

            if ( !empty($request->file('edit_invoice_doc'))) {
                $organizationkey = Session::get('organization_key');
                $env = env('AWS_SERVER') . '/' . $organizationkey;

                $image = $request->file('edit_invoice_doc');

                $fileInfo = $image->getClientOriginalName();
                $filename = pathinfo($fileInfo, PATHINFO_FILENAME);
                $extension = pathinfo($fileInfo, PATHINFO_EXTENSION);
                $fileName = $filename . '-' . time() . '.' . $extension;
                Storage::disk('s3')->put($env . '/' . $admininvoice->order_id . '/admininvoice/' . $fileName,
                    file_get_contents($image));
                $organizationkey = Session::get('organization_key');
                $env = env('AWS_SERVER') . '/' . $organizationkey;

                Storage::disk('s3')->delete($env . '/' . $admininvoice->order_id . '/admininvoice/' . $admininvoice->invoice_doc);


                $data = array(
                    'invoice_doc_original' => $fileInfo,
                    'invoice_doc'          => $fileName,
                    'updated_at'           => Carbon::now(),
                );

                DB::table('boat_order_admin_invoice')
                  ->where('id', $request->admininvoice_id)
                  ->update($data);
            }

            $data = array(
                'invoice_category'               => $request->edit_invoice_category,
                'invoice_date'                   => date('Y-m-d H:i:s', strtotime($request->edit_invoice_date)),
                'invoice_amount'                 => $request->edit_invoice_amount,
                'invoice_currency'               => $request->edit_invoice_currency,
                'invoice_supplier_name'          => json_encode($request->edit_invoice_supplier_name),
                'invoice_remittance_date'        => date('Y-m-d H:i:s',
                    strtotime($request->edit_invoice_remittance_date)),
                'invoice_remittance_reference'   => $request->edit_invoice_remittance_reference,
                'invoice_remittance_bankaccount' => $request->edit_invoice_remittance_bankaccount,
                'updated_at'                     => Carbon::now(),
            );

            DB::table('boat_order_admin_invoice')
              ->where('id', $request->admininvoice_id)
              ->update($data);

            $request = DB::table('boat_order_admin_invoice')
                         ->where('id', $request->admininvoice_id)
                         ->get()->first();

            return response()->json($request);

            /*   $editcategory = $request->edit_invoice_category == $admininvoice->invoice_category ? "" : " <br />Changed Category  From <b>" . $admininvoice->invoice_category . " To " . $request->edit_invoice_category . "</b>";

               $editinvoice_date = $request->invoice_date == $admininvoice->invoice_date ? "" : " <br />Changed Invoice Date  From <b>" . $admininvoice->invoice_date . " To " . $request->edit_invoice_category . "</b>";*/
        }

    }

    public function adminarea(Request $request, $id)
    {
        $orderExist = DB::table('boat_invoice_admin_area')->select('order_id')
                        ->where('order_id', $id)->first();
        if ($orderExist == null) {
            $db = [
                'order_id'                  => $id,
                'user_id'                   => Auth::id(),
                'mfg_supplier_invoice'      => $request->mfg_supplier_invoice,
                'mfg_supplier_remittance_1' => $request->mfg_supplier_remittance_1,
                'mfg_supplier_remittance'   => $request->mfg_supplier_remittance,
                'dealer_boat_invoice'       => $request->dealer_boat_invoice,
                'dealer_remittance_1'       => $request->dealer_remittance_1,
                'dealer_remittance'         => $request->dealer_remittance,
                'sea_freight_invoice'       => $request->sea_freight_invoice,
                'sea_freight_remittance'    => $request->sea_freight_remittance,
                'sea_freight'               => $request->sea_freight,
                'shipping_history'          => $request->shipping_history,
                'custom_charges'            => $request->custom_charges,
                'created_at'                => date('Y-m-d H:i:s'),
                'updated_at'                => date('Y-m-d H:i:s'),
            ];
            DB::table('boat_invoice_admin_area')->insert($db);
            $log = '';
            $log .= Auth::user()->name . " has Created Boat Invoice Admin Area with <b>Boat Order ID: $id</b><br>";
            $log .= "<b>MFG / Supplier Invoice:</b> $request->mfg_supplier_invoice<br>";
            $log .= "<b>MFG / Supplier Remittance 1:</b> $request->mfg_supplier_remittance_1<br>";
            $log .= "<b>MFG / Supplier Remittance Date:</b> $request->mfg_supplier_remittance<br>";
            $log .= "<b>Dealer Boat Invoice:</b> $request->dealer_boat_invoice<br>";
            $log .= "<b>Dealer Remittance 1:</b> $request->dealer_remittance_1<br>";
            $log .= "<b>Dealer Remittance Date:</b> $request->dealer_remittance<br>";
            $log .= "<b>Sea Freight Invoice:</b> $request->sea_freight_invoice<br>";
            $log .= "<b>Sea Freight Remittance:</b> $request->sea_freight_remittance<br>";
            $log .= "<b>Sea Freight Date:</b> $request->sea_freight<br>";
            $log .= "<b>Shipping History/Dock Receipt:</b> $request->shipping_history<br>";
            $log .= "<b>Custom Charges:</b> $request->custom_charges<br>";
            \OrderLogActivity::OrderaddToLog($log, $type = 'order', $id);
        } else {
            $boatInvoiceAdminArea = DB::table('boat_invoice_admin_area')->select('*')
                                      ->where(['order_id' => $id])->first();
            $input = $request->all();

            $db = [
                'order_id'                  => $id,
                'user_id'                   => Auth::id(),
                'mfg_supplier_invoice'      => $request->mfg_supplier_invoice,
                'mfg_supplier_remittance_1' => $request->mfg_supplier_remittance_1,
                'mfg_supplier_remittance'   => $request->mfg_supplier_remittance,
                'dealer_boat_invoice'       => $request->dealer_boat_invoice,
                'dealer_remittance_1'       => $request->dealer_remittance_1,
                'dealer_remittance'         => $request->dealer_remittance,
                'sea_freight_invoice'       => $request->sea_freight_invoice,
                'sea_freight_remittance'    => $request->sea_freight_remittance,
                'sea_freight'               => $request->sea_freight,
                'shipping_history'          => $request->shipping_history,
                'custom_charges'            => $request->custom_charges,
                'updated_at'                => date('Y-m-d H:i:s'),
            ];
            DB::table('boat_invoice_admin_area')->where('order_id', $id)->update($db);

            $mfg_supplier_invoice = $input[ 'mfg_supplier_invoice' ] == $boatInvoiceAdminArea->mfg_supplier_invoice ? '' :
                '<br>Changed MFG / Supplier Invoice  From ' . $boatInvoiceAdminArea->mfg_supplier_invoice . ' To ' . $input[ 'mfg_supplier_invoice' ];

            $mfg_supplier_remittance_1 = $input[ 'mfg_supplier_remittance_1' ] == $boatInvoiceAdminArea->mfg_supplier_remittance_1 ? '' :
                '<br>Changed MFG / Supplier Remittance 1  From ' . $boatInvoiceAdminArea->mfg_supplier_remittance_1 . ' To ' . $input[ 'mfg_supplier_remittance_1' ];

            $mfg_supplier_remittance = $input[ 'mfg_supplier_remittance' ] == $boatInvoiceAdminArea->mfg_supplier_remittance ? '' :
                '<br>Changed MFG / Supplier Remittance Date From ' . $boatInvoiceAdminArea->mfg_supplier_remittance . ' To ' . $input[ 'mfg_supplier_remittance' ];

            $dealer_boat_invoice = $input[ 'dealer_boat_invoice' ] == $boatInvoiceAdminArea->dealer_boat_invoice ? '' :
                '<br>Changed Dealer Boat Invoice From ' . $boatInvoiceAdminArea->dealer_boat_invoice . ' To ' . $input[ 'dealer_boat_invoice' ];

            $dealer_remittance_1 = $input[ 'dealer_remittance_1' ] == $boatInvoiceAdminArea->dealer_remittance_1 ? '' :
                '<br>Changed Dealer Remittance 1 From ' . $boatInvoiceAdminArea->dealer_remittance_1 . ' To ' . $input[ 'dealer_remittance_1' ];

            $dealer_remittance = $input[ 'dealer_remittance' ] == $boatInvoiceAdminArea->dealer_remittance ? '' :
                '<br>Changed Dealer Remittance Date From ' . $boatInvoiceAdminArea->dealer_remittance . ' To ' . $input[ 'dealer_remittance' ];

            $sea_freight_invoice = $input[ 'sea_freight_invoice' ] == $boatInvoiceAdminArea->sea_freight_invoice ? '' :
                '<br>Changed Sea Freight Invoice  From ' . $boatInvoiceAdminArea->sea_freight_invoice . ' To ' . $input[ 'sea_freight_invoice' ];

            $sea_freight_remittance = $input[ 'sea_freight_remittance' ] == $boatInvoiceAdminArea->sea_freight_remittance ? '' :
                '<br>Changed Sea Freight Remittance From ' . $boatInvoiceAdminArea->sea_freight_remittance . ' To ' . $input[ 'sea_freight_remittance' ];

            $sea_freight = $input[ 'sea_freight' ] == $boatInvoiceAdminArea->sea_freight ? '' :
                '<br>Changed Sea Freight Date From ' . $boatInvoiceAdminArea->sea_freight . ' To ' . $input[ 'sea_freight' ];

            $shipping_history = $input[ 'shipping_history' ] == $boatInvoiceAdminArea->shipping_history ? '' :
                '<br>Changed Shipping History/Dock Receipt From ' . $boatInvoiceAdminArea->shipping_history . ' To ' . $input[ 'shipping_history' ];

            $custom_charges = $input[ 'custom_charges' ] == $boatInvoiceAdminArea->custom_charges ? '' :
                '<br>Changed Custom Charges From ' . $boatInvoiceAdminArea->custom_charges . ' To ' . $input[ 'custom_charges' ];

            if ($mfg_supplier_invoice != '' || $mfg_supplier_remittance_1 != '' || $mfg_supplier_remittance != '' || $dealer_boat_invoice != '' || $dealer_remittance_1 != ''
                || $dealer_remittance != '' || $sea_freight_invoice != '' || $sea_freight_remittance != '' || $sea_freight != '' || $shipping_history != '' || $custom_charges != '') {

                $log = Auth::user()->name . " has Updated Boat Invoice Admin Area with <b>Boat Order ID: $id</b>" .
                    $mfg_supplier_invoice . $mfg_supplier_remittance_1 . $mfg_supplier_remittance . $dealer_boat_invoice
                    . $dealer_remittance_1 . $dealer_remittance . $sea_freight_invoice . $sea_freight_remittance . $sea_freight . $shipping_history . $custom_charges;
                \OrderLogActivity::OrderaddToLog($log, $type = 'order', $id);
            }

        }

        $check = \request()->session()->flash('success', 'Order Updated Successfully.');

        return redirect('/admindashboard/' . $id . '/edit')->withInput(['tab' => 'profile-tab']);
        $name = Auth::user()->name;

        $type = '';
        $organizationkey = Session::get('organization_key');
        $env = env('AWS_SERVER') . '/' . $organizationkey;

        if ( !empty($request->file('file_1'))) {

            $request->validate([
                'file_1' => 'required|mimes:pdf|max:4096',
            ]);

            $file = $request->file('file_1');
            $fileName = 'MFG_Supplier_Invoice.pdf';
            $type = 'Mfg-supplier-invoice';

            Storage::disk('s3')->put($env . '/' . $id . '/' . $fileName, file_get_contents($file));


            $log = $name . " Uploaded <b>$type Certificate</b> <br /><b> ORDER  : " . $id . "</b>";
        }

        if ( !empty($request->file('file_2'))) {

            $request->validate([
                'file_2' => 'required|mimes:pdf|max:4096',
            ]);

            $file = $request->file('file_2');
            $fileName = 'MFG_Supplier_Remittance_1.pdf';
            $type = 'Mfg-supplier-remittance-1';

            Storage::disk('s3')->put($env . '/' . $id . '/' . $fileName, file_get_contents($file));


            $log = $name . " Uploaded <b>$type Certificate</b> <br /><b> ORDER  : " . $id . "</b>";
        }

        if ( !empty($request->file('file_3'))) {

            $request->validate([
                'file_3' => 'required|mimes:pdf|max:4096',
            ]);

            $file = $request->file('file_3');
            $fileName = 'MFG_Supplier_Remittance_2.pdf';
            $type = 'Mfg-supplier-remittance-2';

            Storage::disk('s3')->put($env . '/' . $id . '/' . $fileName, file_get_contents($file));


            $log = $name . " Uploaded <b>$type Certificate</b> <br /><b> ORDER  : " . $id . "</b>";
        }

        if ( !empty($request->file('file_4'))) {

            $request->validate([
                'file_4' => 'required|mimes:pdf|max:4096',
            ]);

            $file = $request->file('file_4');
            $fileName = 'Dealer_Boat_Invoice.pdf';
            $type = 'Dealer-boat_invoice';

            Storage::disk('s3')->put($env . '/' . $id . '/' . $fileName, file_get_contents($file));


            $log = $name . " Uploaded <b>$type Certificate</b> <br /><b> ORDER  : " . $id . "</b>";
        }

        if ( !empty($request->file('file_5'))) {

            $request->validate([
                'file_5' => 'required|mimes:pdf|max:4096',
            ]);

            $file = $request->file('file_5');
            $fileName = 'Dealer_Remittance_1.pdf';
            $type = 'Dealer-remittance-1';

            Storage::disk('s3')->put($env . '/' . $id . '/' . $fileName, file_get_contents($file));


            $log = $name . " Uploaded <b>$type Certificate</b> <br /><b> ORDER  : " . $id . "</b>";
        }
        if ( !empty($request->file('file_6'))) {

            $request->validate([
                'file_6' => 'required|mimes:pdf|max:4096',
            ]);

            $file = $request->file('file_6');
            $fileName = 'Dealer_Remittance_2.pdf';
            $type = 'Dealer-remittance-2';

            Storage::disk('s3')->put($env . '/' . $id . '/' . $fileName, file_get_contents($file));


            $log = $name . " Uploaded <b>$type Certificate</b> <br /><b> ORDER  : " . $id . "</b>";
        }
        if ( !empty($request->file('file_7'))) {

            $request->validate([
                'file_7' => 'required|mimes:pdf|max:4096',
            ]);

            $file = $request->file('file_7');
            $fileName = 'Dealer_Remittance_3.pdf';
            $type = 'Dealer-remittance-3';

            Storage::disk('s3')->put($env . '/' . $id . '/' . $fileName, file_get_contents($file));


            $log = $name . " Uploaded <b>$type Certificate</b> <br /><b> ORDER  : " . $id . "</b>";
        }
        if ( !empty($request->file('file_8'))) {

            $request->validate([
                'file_8' => 'required|mimes:pdf|max:4096',
            ]);

            $file = $request->file('file_8');
            $fileName = 'Sea_Freight_Invoice.pdf';
            $type = 'Sea-freight-invoice';

            Storage::disk('s3')->put($env . '/' . $id . '/' . $fileName, file_get_contents($file));


            $log = $name . " Uploaded <b>$type Certificate</b> <br /><b> ORDER  : " . $id . "</b>";
        }

        if ( !empty($request->file('file_9'))) {

            $request->validate([
                'file_9' => 'required|mimes:pdf|max:4096',
            ]);

            $file = $request->file('file_9');
            $fileName = 'Sea_Freight_Remittance.pdf';
            $type = 'Sea-freight-remittance';

            Storage::disk('s3')->put($env . '/' . $id . '/' . $fileName, file_get_contents($file));


            $log = $name . " Uploaded <b>$type Certificate</b> <br /><b> ORDER  : " . $id . "</b>";
        }

        if ( !empty($request->file('file_10'))) {
            $request->validate([
                'file_10' => 'required|mimes:pdf|max:4096',
            ]);
            $file = $request->file('file_10');
            $fileName = 'Shipping_History.pdf';
            $type = 'Shipping_History';
            Storage::disk('s3')->put($env . '/' . $id . '/' . $fileName, file_get_contents($file));
            $log = $name . " Uploaded <b>$type Certificate</b> <br /><b> ORDER  : " . $id . "</b>";
        }

        $db = DB::table('documents_in_admin_dashboard')->insertGetId([
            'order_id'   => $id,
            'user_id'    => Auth::id(),
            'type'       => $type,
            'document'   => $fileName,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        $dcid = DB::table('boat_order')
                  ->where('order_id', $id)
                  ->first()
            ->dc_id;

        \OrderLogActivity::OrderaddToLog($log, $type = 'document', $id, $dcid);
        $check = \request()->session()->flash('success', 'Invoice Document  created successfully.');

        return redirect('/admindashboard/' . $id . '/edit')->withInput(['tab' => 'profile-tab']);

    }

    /**
     * AJAX for order
     *
     * @param Request $request
     * @param         $id
     * @author AJ
     */
    public function access(Request $request, $id)
    {
        //dd($id);
        $db = DB::table('documents_in_admin_dashboard')
                ->where('id', $id)->first();

        $order = DB::table('boat_order')->select('order_id', 'user_id')
                   ->where('order_id', $db->order_id)->first();
        $name = Auth::user()->name;
        //$str = str_replace('.pdf', '', $db->document);
        //$type = str_replace('_', ' ', $str);

        if ($db->access === 1) {
            DB::table('documents_in_admin_dashboard')
              ->where('id', $db->id)->update(['access' => 0]);
            $log = $name . " Revoked <b>$db->type</b> document for <b>Boat Order ID: " . $db->order_id . "</b>";

            $dlog = "Revoked <b>$db->type</b> document for <b>Boat Order ID: " . $db->order_id . "</b>";
        } else {
            DB::table('documents_in_admin_dashboard')
              ->where('id', $db->id)->update(['access' => 1]);
            $log = $name . " Shared <b>$db->type</b> document for <b>Boat Order ID: " . $db->order_id . "</b>";
            $dlog = "Shared <b>$db->type</b> document for <b>Boat Order ID: " . $db->order_id . "</b>";

            NotificationMessageCenter::adminNotification($order->user_id, $order->order_id, 'boat', $log, '#documents');
            NotificationMessageCenter::userNotification($order->user_id, $order->order_id, 'boat', $dlog, '#documents');
        }

        $dcid = DB::table('boat_order')
                  ->where('order_id', $db->order_id)
                  ->first()
            ->dc_id;
        \OrderLogActivity::OrderaddToLog($log, $type = 'document', $db->order_id, $dcid);
    }

    /**
     * Delete files for different parameters
     *
     * @param Request $request
     * @param         $type
     * @param         $id
     * @return mixed
     * @author AJ
     */
    public function delete(Request $request, $type, $id)
    {
        $file = DB::table('documents_in_admin_dashboard')
                  ->select('id', 'order_id', 'document')
                  ->where('type', $type)
                  ->where('order_id', $id)
                  ->first();
        $organizationkey = Session::get('organization_key');
        $env = env('AWS_SERVER') . '/' . $organizationkey;
        Storage::disk('s3')->delete($env . '/' . $id . '/' . $file->document);
        //$path = storage_path('app/public/documents/' . $id . '/' . $file->document);
        //unlink($path);

        DB::table('documents_in_admin_dashboard')
          ->where('order_id', $id)
          ->where('type', $type)
          ->delete();

        $check = \request()->session()->flash('success', 'Your document is deleted successfully.');

        //Log
        $name = Auth::user()->name;
        $str = str_replace('.pdf', '', $file->document);
        $type = str_replace('_', ' ', $str);
        $log = $name . " Deleted <b>$type</b> document from <b>Boat Order ID: " . $file->order_id . "</b>";

        $dcid = DB::table('boat_order')
                  ->where('order_id', $file->order_id)
                  ->first()
            ->dc_id;
        \OrderLogActivity::OrderaddToLog($log, $type = 'document', $file->order_id, $dcid);

        //return response()->json('boat-orders');
        return redirect('/admindashboard/' . $id . '/edit')->withInput(['tab' => 'documents-tab']);


    }

    /**
     * Delete files for others
     *
     * @param Request $request
     * @param         $id
     * @return mixed
     * @author AJ
     */
    public function delOther(Request $request, $id)
    {
        $file = DB::table('documents_in_admin_dashboard')
                  ->select('id', 'order_id', 'document')
                  ->where('id', $id)->first();
        $organizationkey = Session::get('organization_key');
        $env = env('AWS_SERVER') . '/' . $organizationkey;
        Storage::disk('s3')->delete($env . '/' . $file->order_id . '/' . $file->document);
        //$path = storage_path('app/public/documents/' . $file->order_id . '/' . $file->document);
        //unlink($path);

        DB::table('documents_in_admin_dashboard')->where('id', $id)->delete();

        $name = Auth::user()->name;
        $str = str_replace('.pdf', '', $file->document);
        $type = str_replace('_', ' ', $str);
        $log = $name . " Deleted <b>CE Others[$type]</b> document from <b>Boat Order ID: " . $file->order_id . "</b>";

        $dcid = DB::table('boat_order')
                  ->where('order_id', $file->order_id)
                  ->first()
            ->dc_id;
        \OrderLogActivity::OrderaddToLog($log, $type = 'document', $file->order_id, $dcid);

        return redirect('/admindashboard/' . $file->order_id . '/edit')->with('success',
            'Document is successfully deleted.')->withInput(['tab' => 'documents-tab']);
    }

    /**
     * Delete and Image
     *
     * @param Request $request
     * @param         $id
     * @return mixed
     * @author AJ
     */
    public function delImages(Request $request, $id)
    {
        $file = DB::table('documents_in_admin_dashboard')
                  ->select('id', 'order_id', 'document')
                  ->where('id', $id)->first();
        $organizationkey = Session::get('organization_key');
        $env = env('AWS_SERVER') . '/' . $organizationkey;
        Storage::disk('s3')->delete($env . '/' . $file->order_id . '/' . $file->document);
        DB::table('documents_in_admin_dashboard')->where('id', $id)->delete();

        $name = Auth::user()->name;
        $log = $name . " Deleted Image for <b>Boat Order ID: " . $file->order_id . "</b>";
        $dcid = DB::table('boat_order')
                  ->where('order_id', $file->order_id)
                  ->first()
            ->dc_id;
        \OrderLogActivity::OrderaddToLog($log, $type = 'document', $file->order_id, $dcid);

        return redirect('/admindashboard/' . $file->order_id . '/edit')->with('success',
            'Document is successfully deleted.')->withInput(['tab' => 'documents-tab']);
    }

    /**
     * The method will connect to Amazon S3
     *
     * @param $id
     * @return file
     */
    public function download($id)
    {
        $file = DB::table('documents_in_admin_dashboard')
                  ->select('id', 'order_id', 'document', 'user_id')
                  ->where('id', $id)
            //->where('user_id', Auth::id())
                  ->first();

        $user = Auth::user();

        if ($user->hasPermissionTo('user-list')) {
            $organizationkey = Session::get('organization_key');
            $env = env('AWS_SERVER') . '/' . $organizationkey;
            $filepath = $env . '/' . $file->order_id . '/' . $file->document;

            /*  return redirect(Storage::disk('s3')->temporaryUrl($filepath,
                  now()->addMinute(1),
                  ['ResponseContentDisposition' => 'attachment']
              ));*/

            return Storage::disk('s3')->download($filepath);

        } else {
            return abort('403');
        }

        //$filepath = storage_path('app/public/documents/' . $file->order_id . '/' . $file->document);
        //return response()->file($filepath);
    }


//        $fileName = $request->file('tvc')->getClientOriginalName();
//        $upload = $request->file->move(storage_path('app/public/' . $id), $fileName);
//
//        return $upload;


    public function OrderTransfer(Request $request)
    {
        if ($request->ajax()) {
            $input = $request->all();

            $order_id = $input[ 'order_id' ];
            $order = DB::table('boat_order')
                       ->join('users', 'boat_order.user_id', '=', 'users.id')
                       ->select('boat_order.order_id', 'boat_order.user_id', 'users.email', 'users.name')
                       ->where('boat_order.order_id', $order_id)
                       ->get()->first();

            $users = DB::table('users')
                       ->select('name', 'id')->where('delete_status', 0)->orderBy('name')
                       ->get();


            return view('admindashboard::transfer', compact('order', 'users'));
        }
    }

    public function UpdateTransfer(Request $request)
    {

        if ($request->ajax()) {
            $input = $request->all();

            $order_id = $input[ 'order_id' ];
            $user_id = $input[ 'selected_user' ];
            $user_name = $input[ 'selected_username' ];
            $type = $input[ 'selected_action' ];

            if ($type == "transfer") {

                $orders = DB::table('boat_order')
                            ->where('order_id', $order_id)
                            ->get()->first();

                $percentage = DB::table('users')->select('*')->where('id', $user_id)->first();

                $boatname = $orders->mfg;
                $per = 0;
                $retailper = 0;
                $baseper = 0;
                $retailbaseper = 0;
                $engineper = 0;
                $retailengineper = 0;


                // Get existing boat base percentage data (stored as JSON in the database)
                $product_base_percentage = is_string($percentage->product_base_percentage)
                    ? json_decode($percentage->product_base_percentage, true)
                    : $percentage->product_base_percentage;

                $product_base_retail_percentage = is_string($percentage->product_base_retail_percentage)
                    ? json_decode($percentage->product_base_retail_percentage, true)
                    : $percentage->product_base_retail_percentage;
                $product_engine_percentage = is_string($percentage->product_engine_percentage)
                    ? json_decode($percentage->product_engine_percentage, true)
                    : $percentage->product_engine_percentage;
                $product_engine_retail_percentage = is_string($percentage->product_engine_retail_percentage)
                    ? json_decode($percentage->product_engine_retail_percentage, true)
                    : $percentage->product_engine_retail_percentage;
                $product_percentage = is_string($percentage->product_percentage)
                    ? json_decode($percentage->product_percentage, true)
                    : $percentage->product_percentage;

                $product_retail_percentage = is_string($percentage->product_retail_percentage)
                    ? json_decode($percentage->product_retail_percentage, true)
                    : $percentage->product_retail_percentage;

                $boat_modules = DB::table('boat_modules')
                                  ->where('name', 'LIKE', '%' . $boatname . '%')->get()->first();

                $boat_id = $boat_modules->id;

                $per = $product_percentage[ $boat_id ] ?? 0;
                $retailper = $product_retail_percentage[ $boat_id ] ?? 0;
                $baseper = $product_base_percentage[ $boat_id ] ?? 0;
                $retailbaseper = $product_base_retail_percentage[ $boat_id ] ?? 0;
                $engineper = $product_engine_percentage[ $boat_id ] ?? 0;
                $retailengineper = $product_engine_retail_percentage[ $boat_id ] ?? 0;

                $queryForBasePrice = DB::table('boat_models')->select('*')->where('id', $orders->model_id)->first();

                $base_price = $queryForBasePrice->dealer_price;

                $final_base_price = ($baseper / 100) * $base_price;

                $dealerbaseprice = $final_base_price + $base_price;

                $base_priceretail = $queryForBasePrice->retail_price;

                $final_base_price_retail = ($retailbaseper / 100) * $base_priceretail;

                $reatailbaseprice = $final_base_price_retail + $base_priceretail;

                $permisson = DB::select("SELECT R.name AS RoleName ,P.id As PermissionID, P.name AS PermissionName FROM model_has_roles ur INNER JOIN roles R on ur.role_id = R.id INNER JOIN role_has_permissions rp on R.id = rp.role_id INNER JOIN permissions P on rp.Permission_id = P.id WHERE ur.model_id = $user_id and (P.name = 'retail-price' or P.name = 'dealer-price');");


                $user_permission = $permisson[ 0 ]->PermissionName;

                if ($user_permission == "retail-price") {

                    $field_name = "retail_price";
                    $baseFieldName = "retail_price";

                } elseif ($user_permission == "dealer-price") {

                    $field_name = "dealer_cost";
                    $baseFieldName = "dealer_price";
                }

                $userselect = json_decode($orders->data);
                // print_r($userselect); die;
                $user_price = 0;
                $pricewithdata = [];
                foreach ($userselect as $usersel) {

                    $pwithd = [];
                    /*$priceDB = DB::table('boat_models_options_specifications')
                                 ->select($field_name, 'model_options_id', 'description')->where('id',
                            $usersel)->get()->first();*/

                    $priceDB = DB::table('boat_models_options_specifications')
                                 ->leftJoin('boat_models_options', 'boat_models_options.id', '=',
                                     'boat_models_options_specifications.model_options_id')
                                 ->select('boat_models_options_specifications.*', 'boat_models_options.name')
                                 ->where('boat_models_options_specifications.id', $usersel->id)->get()->first();
                    $pwithd[ 'id' ] = $usersel->id;
                    $pwithd[ 'base_price_dealer' ] = round($dealerbaseprice, 2);
                    $pwithd[ 'base_price_retail' ] = round($reatailbaseprice, 2);

                    $enginename = $priceDB->name;
                    $enchinecheck = strpos($enginename, "Engine");
                    if ($enchinecheck == true) {

                        $dealerpercent = ($engineper / 100) * (float)$priceDB->dealer_cost;

                        $dealerprice = ((float)$priceDB->dealer_cost + $dealerpercent);
                        $this->userPrice += $dealerprice;
                        $retailpercent = ($retailengineper / 100) * (float)$priceDB->retail_price;

                        $retailprice = ((float)$priceDB->retail_price + $retailpercent);

                        $pwithd[ 'retail_price' ] = round($retailprice, 2);
                        $pwithd[ 'dealer_cost' ] = round($dealerprice, 2);
                        $selectedoptions[ 'model_id' ] = $priceDB->model_options_id;
                        $selectedoptions[ 'description' ] = $priceDB->description;

                        $selecteduseroptions[] = $selectedoptions;

                    } else {

                        $dealerpercent = ($per / 100) * (float)$priceDB->dealer_cost;

                        $dealerprice = ((float)$priceDB->dealer_cost + $dealerpercent);
                        $this->userPrice += $dealerprice;
                        $retailpercent = ($retailper / 100) * (float)$priceDB->retail_price;

                        $retailprice = ((float)$priceDB->retail_price + $retailpercent);

                        $pwithd[ 'retail_price' ] = round($retailprice, 2);
                        $pwithd[ 'dealer_cost' ] = round($dealerprice, 2);
                        $selectedoptions[ 'model_id' ] = $priceDB->model_options_id;
                        $selectedoptions[ 'description' ] = $priceDB->description;

                        $selecteduseroptions[] = $selectedoptions;
                    }


                    $pricewithdata[] = $pwithd;
                }


                $final = (float)($this->userPrice + $base_price + $final_base_price);


                DB::update('update boat_order set user_id=?,total_amount=?,data=?,updated_at=? where order_id = ?',
                    [

                        $user_id,
                        $final,
                        json_encode($pricewithdata),
                        Carbon::now(),
                        $order_id
                    ]);


                DB::update('update boat_order_schedule set user_id=?,updated_at=? where order_id = ?',
                    [

                        $user_id,
                        Carbon::now(),
                        $order_id
                    ]);

                DB::update('update invoices set user_id=?,amount=?,updated_at=? where order_id = ?',
                    [

                        $user_id,
                        $final,
                        Carbon::now(),
                        $order_id
                    ]);

                DB::update('update documents_in_admin_dashboard set user_id=?,updated_at=? where order_id = ?',
                    [

                        $user_id,
                        Carbon::now(),
                        $order_id
                    ]);

                DB::update('update marketplace set user_id=?,updated_at=? where order_id = ?',
                    [

                        $user_id,
                        Carbon::now(),
                        $order_id
                    ]);
                DB::update('update marketplace_media_attachments set user_id=?,updated_at=? where order_id = ?',
                    [

                        $user_id,
                        Carbon::now(),
                        $order_id
                    ]);

                $model_option_specification_id = @$childproduct->child_model_options_id;
                $base_price = $queryForBasePrice->dealer_price;

                $final_base_price = ($baseper / 100) * $base_price;

                $dealerbaseprice = $final_base_price + $base_price;

                $base_priceretail = $queryForBasePrice->retail_price;

                $final_base_price_retail = ($retailbaseper / 100) * $base_priceretail;

                $reatailbaseprice = $final_base_price_retail + $base_priceretail;


                $childproduct = DB::table('boat_order_child_product_trailer_option')
                                  ->select('*')
                                  ->where('order_id', $order_id)
                                  ->first();
                $pricewithdata = [];
                $child_price = 0;
                if ($childproduct) {
                    $userselect = json_decode($childproduct->data);
                    $child_price = 0;
                    foreach ($userselect as $usersel) {


                        $priceDB = DB::table('boat_child_models_options_specifications')
                                     ->select('id', $field_name, 'child_model_options_id', 'description')->where('id',
                                $usersel->id)->get()->first();


                        $dealerpercent = ($per / 100) * (float)$priceDB->dealer_cost;

                        $dealerprice = ((float)$priceDB->dealer_cost + $dealerpercent);
                        $child_price += $dealerprice;
                        $retailpercent = ($retailper / 100) * (float)$priceDB->retail_price;

                        $retailprice = ((float)$priceDB->retail_price + $retailpercent);

                        $pwithd[ 'retail_price' ] = round($retailprice, 2);
                        $pwithd[ 'dealer_cost' ] = round($dealerprice, 2);


                        $pricewithdata[] = $pwithd;
                    }
                }
                $finalchild = (float)($child_price + $base_price + $final_base_price);


                DB::update('update boat_order_child_product_trailer_option set user_id=?,total_amount=?,data=?,updated_at=? where order_id = ?',
                    [

                        $user_id,
                        $finalchild,
                        json_encode($pricewithdata),
                        Carbon::now(),
                        $order_id
                    ]);

                $name = Auth::user()->name;
                $log = $name . " Transfer <b>Boat Order ID: " . $order_id . "</b> To <b>$user_name</b>";

                $dcid = DB::table('boat_order')
                          ->where('order_id', $order_id)
                          ->first()
                    ->dc_id;

                \OrderLogActivity::OrderaddToLog($log, $type = 'transfer', $order_id, $dcid);

                return response()->json($request);
            }
            if ($type == "copy") {

                $orders = DB::table('boat_order')
                            ->where('order_id', $order_id)
                            ->get()->first();

                $percentage = DB::table('users')->select('*')->where('id', $user_id)->first();
                $boatname = $orders->mfg;
                $per = 0;
                $retailper = 0;
                $baseper = 0;
                $retailbaseper = 0;
                $engineper = 0;
                $retailengineper = 0;

                // Get existing boat base percentage data (stored as JSON in the database)
                $product_base_percentage = is_string($percentage->product_base_percentage)
                    ? json_decode($percentage->product_base_percentage, true)
                    : $percentage->product_base_percentage;

                $product_base_retail_percentage = is_string($percentage->product_base_retail_percentage)
                    ? json_decode($percentage->product_base_retail_percentage, true)
                    : $percentage->product_base_retail_percentage;
                $product_engine_percentage = is_string($percentage->product_engine_percentage)
                    ? json_decode($percentage->product_engine_percentage, true)
                    : $percentage->product_engine_percentage;
                $product_engine_retail_percentage = is_string($percentage->product_engine_retail_percentage)
                    ? json_decode($percentage->product_engine_retail_percentage, true)
                    : $percentage->product_engine_retail_percentage;
                $product_percentage = is_string($percentage->product_percentage)
                    ? json_decode($percentage->product_percentage, true)
                    : $percentage->product_percentage;

                $product_retail_percentage = is_string($percentage->product_retail_percentage)
                    ? json_decode($percentage->product_retail_percentage, true)
                    : $percentage->product_retail_percentage;

                $boat_modules = DB::table('boat_modules')
                                  ->where('name', 'LIKE', '%' . $boatname . '%')->get()->first();

                $boat_id = $boat_modules->id;

                $per = $product_percentage[ $boat_id ] ?? 0;
                $retailper = $product_retail_percentage[ $boat_id ] ?? 0;
                $baseper = $product_base_percentage[ $boat_id ] ?? 0;
                $retailbaseper = $product_base_retail_percentage[ $boat_id ] ?? 0;
                $engineper = $product_engine_percentage[ $boat_id ] ?? 0;
                $retailengineper = $product_engine_retail_percentage[ $boat_id ] ?? 0;

                $queryForBasePrice = DB::table('boat_models')->select('*')->where('id', $orders->model_id)->first();

                $base_price = $queryForBasePrice->dealer_price;

                $final_base_price = ($baseper / 100) * $base_price;

                $dealerbaseprice = $final_base_price + $base_price;

                $base_priceretail = $queryForBasePrice->retail_price;

                $final_base_price_retail = ($retailbaseper / 100) * $base_priceretail;

                $reatailbaseprice = $final_base_price_retail + $base_priceretail;

                $permisson = DB::select("SELECT R.name AS RoleName ,P.id As PermissionID, P.name AS PermissionName FROM model_has_roles ur INNER JOIN roles R on ur.role_id = R.id INNER JOIN role_has_permissions rp on R.id = rp.role_id INNER JOIN permissions P on rp.Permission_id = P.id WHERE ur.model_id = $user_id and (P.name = 'retail-price' or P.name = 'dealer-price');");


                $user_permission = $permisson[ 0 ]->PermissionName;

                if ($user_permission == "retail-price") {

                    $field_name = "retail_price";
                    $baseFieldName = "retail_price";

                } elseif ($user_permission == "dealer-price") {

                    $field_name = "dealer_cost";
                    $baseFieldName = "dealer_price";
                }

                $userselect = json_decode($orders->data);
                // print_r($userselect); die;
                $user_price = 0;
                $pricewithdata = [];
                foreach ($userselect as $usersel) {

                    $pwithd = [];
                    /*$priceDB = DB::table('boat_models_options_specifications')
                                 ->select($field_name, 'model_options_id', 'description')->where('id',
                            $usersel)->get()->first();*/

                    $priceDB = DB::table('boat_models_options_specifications')
                                 ->leftJoin('boat_models_options', 'boat_models_options.id', '=',
                                     'boat_models_options_specifications.model_options_id')
                                 ->select('boat_models_options_specifications.*', 'boat_models_options.name')
                                 ->where('boat_models_options_specifications.id', $usersel->id)->get()->first();
                    $pwithd[ 'id' ] = $usersel->id;
                    $pwithd[ 'base_price_dealer' ] = round($dealerbaseprice, 2);
                    $pwithd[ 'base_price_retail' ] = round($reatailbaseprice, 2);

                    $enginename = $priceDB->name;
                    $enchinecheck = strpos($enginename, "Engine");
                    if ($enchinecheck == true) {

                        $dealerpercent = ($engineper / 100) * (float)$priceDB->dealer_cost;

                        $dealerprice = ((float)$priceDB->dealer_cost + $dealerpercent);
                        $this->userPrice += $dealerprice;
                        $retailpercent = ($retailengineper / 100) * (float)$priceDB->retail_price;

                        $retailprice = ((float)$priceDB->retail_price + $retailpercent);

                        $pwithd[ 'retail_price' ] = round($retailprice, 2);
                        $pwithd[ 'dealer_cost' ] = round($dealerprice, 2);
                        $selectedoptions[ 'model_id' ] = $priceDB->model_options_id;
                        $selectedoptions[ 'description' ] = $priceDB->description;

                        $selecteduseroptions[] = $selectedoptions;

                    } else {

                        $dealerpercent = ($per / 100) * (float)$priceDB->dealer_cost;

                        $dealerprice = ((float)$priceDB->dealer_cost + $dealerpercent);
                        $this->userPrice += $dealerprice;
                        $retailpercent = ($retailper / 100) * (float)$priceDB->retail_price;

                        $retailprice = ((float)$priceDB->retail_price + $retailpercent);

                        $pwithd[ 'retail_price' ] = round($retailprice, 2);
                        $pwithd[ 'dealer_cost' ] = round($dealerprice, 2);
                        $selectedoptions[ 'model_id' ] = $priceDB->model_options_id;
                        $selectedoptions[ 'description' ] = $priceDB->description;

                        $selecteduseroptions[] = $selectedoptions;
                    }


                    $pricewithdata[] = $pwithd;
                }


                $final = (float)($this->userPrice + $base_price + $final_base_price);


                $data = [
                    'mfg_status'   => $orders->mfg_status,
                    'mfg'          => $orders->mfg,
                    'year'         => $orders->year,
                    'model'        => $orders->model,
                    'model_id'     => $orders->model_id,
                    'color'        => $orders->color,
                    'engine'       => $orders->engine,
                    'user_id'      => $user_id,
                    'data'         => $orders->data,
                    'status'       => $orders->status,
                    'ordered_by'   => date('Y-m-d H:i:s'),
                    'total_amount' => $final,
                    'created_at'   => date('Y-m-d H:i:s'),
                    'updated_at'   => date('Y-m-d H:i:s'),
                ];

                //return $data;
                $db = DB::table('boat_order')->insertGetId($data);

                $invoice = [
                    'order_id' => $db,
                    'user_id'  => $user_id,
                    'amount'   => $final,
                ];

                $dbInvoice = DB::table('invoices')->insertGetId($invoice);

                $dbInvoiceAgain = DB::table('boat_order')->where('order_id', $db)->update(['invoice' => $dbInvoice]);


                $childproduct = DB::table('boat_order_child_product_trailer_option')
                                  ->select('*')
                                  ->where('order_id', $order_id)
                                  ->first();

                if ($childproduct) {
                    $userselect = json_decode($childproduct->data);
                    $child_price = 0;
                    foreach ($userselect as $usersel) {


                        $priceDB = DB::table('boat_child_models_options_specifications')
                                     ->select('id', $field_name, 'child_model_options_id', 'description')->where('id',
                                $usersel->id)->get()->first();
                        if ($per >= 0) {

                            $priceDBpercent = ($per / 100) * $priceDB->$field_name;

                            $newprice = (float)($priceDB->$field_name + $priceDBpercent);
                            $child_price += $newprice;


                        }
                    }

                    $model_option_specification_id = $childproduct->child_model_options_id;
                    $queryForBasePrice = DB::table('boat_models_options_specifications')->select($field_name)->where('id',
                        $model_option_specification_id)->first();

                    $base_price = $queryForBasePrice->$field_name;

                    $final_base_price = ($per / 100) * $base_price;

                    $finalchild = (float)($child_price + $base_price + $final_base_price);

                    $data = [

                        'order_id'               => $db,
                        'user_id'                => $user_id,
                        'child_model_options_id' => $model_option_specification_id,
                        'data'                   => $childproduct->data,
                        'total_amount'           => $finalchild,
                        'created_at'             => date('Y-m-d H:i:s'),
                        'updated_at'             => date('Y-m-d H:i:s'),
                    ];

                    //return $data;
                    $db = DB::table('boat_order_child_product_trailer_option')->insertGetId($data);
                }

                $name = Auth::user()->name;
                $log = $name . " Copied <b>Boat Order ID: " . $order_id . "</b> To $user_name New <b>Boat Order ID: $db</b>";

                $dcid = DB::table('boat_order')
                          ->where('order_id', $order_id)
                          ->first()
                    ->dc_id;

                \OrderLogActivity::OrderaddToLog($log, $type = 'copy', $order_id, $order_id);

                //Started
                $jsonData = json_decode($orders->data);
                $getBoatInfo = DB::table('boat_models_options_specifications')
                                 ->join('boat_models_options', 'boat_models_options.id',
                                     '=',
                                     'boat_models_options_specifications.model_options_id')
                                 ->select('boat_models_options_specifications.id',
                                     'boat_models_options_specifications.model_options_id',
                                     'boat_models_options_specifications.description',
                                     'boat_models_options.name')
                                 ->whereIn('boat_models_options_specifications.id', $jsonData)
                                 ->orderBy('boat_models_options.ordering', 'ASC')
                                 ->get();
                $result = json_decode($getBoatInfo, true);

                $load = [];
                foreach ($result as $value) {
                    $load[ $value[ 'model_options_id' ] ][ $value[ 'name' ] ][] = [
                        'description' => $value[ 'description' ],
                    ];
                }

                //$logCopy = "New order copied from <b>$order_id</b> and your new Id is <b>$db</b>";
                $logCopy = "$name created new order from <br><b>Existing Order: $order_id</b><br><b>New Order: $db</b>";
                foreach ($load as $value) {
                    foreach ($value as $key => $bottom1) {
                        $key1 = str_replace('Manufacturer Options for', '', $key);
                        $key1 = str_replace('(Must Select 1)', '', $key1);
                        $key1 = str_replace('(Select 0 or more)', '', $key1);
                        $key1 = str_replace('(Select 0 or 1)', '', $key1);
                        $key1 = str_replace('(Must Select at least 1)', '', $key1);
                        $key1 = str_replace('(Must Select All)', '', $key1);
                        $logCopy .= " <br><br><b>$key1</b>";
                        foreach ($bottom1 as $item) {
                            $logCopy .= 'Selected: <b>' . $item[ 'description' ] . '</b>. ';
                        }
                    }
                }

                $dcid = DB::table('boat_order')
                          ->where('order_id', $db)
                          ->first()
                    ->dc_id;

                \OrderLogActivity::OrderaddToLog($logCopy, $type = 'copy', $db, $dcid);

                //End

                return response()->json($request);
            }
        }


    }

    public function ColumnsSorting(Request $request)
    {


        if ($request->ajax()) {
            $input = $request->all();


            if (isset($input[ 'data' ])) {
                $checked = $input[ 'data' ];

            } else {
                $checked = array();
            }
            $user_id = Auth::id();

            $type = $input[ 'type' ];

            $checked_string = implode(",", $checked);

            $column_hidden = DB::table('column_hidden')
                               ->where('user_id', $user_id)
                               ->where('type', $type)
                               ->count();


            if ($column_hidden > 0) {

                DB::update('update column_hidden set column_selected=?,updated_at=? where user_id = ? AND type =?',
                    [
                        $checked_string,
                        Carbon::now(),
                        $user_id,
                        $type,
                    ]);
            } else {

                $data = [
                    'column_selected' => $checked_string,
                    'user_id'         => $user_id,
                    'type'            => $type,
                    'created_at'      => date('Y-m-d H:i:s'),
                    'updated_at'      => date('Y-m-d H:i:s'),
                ];

                //return $data;
                $db = DB::table('column_hidden')->insertGetId($data);
            }


        }


    }


    public function SummaryUpdate(Request $request)
    {


        if ($request->ajax()) {
            $input = $request->all();
            //dd($request->all());
            $order_id = $input[ 'order_id' ];
            $invoice_id = $input[ 'invoice_id' ];
            $invoice_date = $input[ 'invoice_date' ];
            $invoice_due = $input[ 'invoice_due' ];
            $invoiceReference = $input[ 'invoice_reference' ];
            $exchange_rate = @$input[ 'exchange_rate' ];
            $master_dealer_price = $input[ 'master_dealer_price' ];

            $invoices = DB::table('invoices')
                          ->where('id', $invoice_id)
                          ->get();

            $editcreated = "";
            $editdue = "";
            $invoiceReferenceLog = '';
            $userName = Auth::user()->name;

            if (preg_match("/[1-9]/", $invoice_date)) {
                $editcreated = $invoice_date == date('Y-m-d', strtotime($invoices[ 0 ]->paid_at)) ? "" : " <br />Changed Invoice Date
 From " . $invoices[ 0 ]->paid_at . " To " . $input[ 'invoice_date' ];
            }
            if (preg_match("/[1-9]/", $input[ 'invoice_due' ])) {
                $editdue = $input[ 'invoice_due' ] == date('Y-m-d',
                    strtotime($invoices[ 0 ]->due_at)) ? "" : " <br />Changed Invoice Due Date From " . $invoices[ 0 ]->due_at . " To " . $input[ 'invoice_due' ];
            }

            //DB::enableQueryLog();
            $update = DB::table('invoices')->where(['id' => $invoice_id])
                        ->update([

                            'due_at'              => $input[ 'invoice_due' ],
                            'paid_at'             => $input[ 'invoice_date' ],
                            'invoice_reference'   => $input[ 'invoice_reference' ],
                            'exchange_rate'       => @$input[ 'exchange_rate' ],
                            'master_dealer_price' => $master_dealer_price,
                            'updated_at'          => date('Y-m-d, H:i:s'),
                        ]);

            /*DB::update('update invoices set created_at=?,due_at=?,updated_at=? where id = ?',
                [

                    $invoice_date,
                    $invoice_due,
                    //$invoiceReference,
                    Carbon::now(),
                    $invoice_id
                ]);*/


            $dcid = DB::table('boat_order')
                      ->where('order_id', $order_id)
                      ->first()
                ->dc_id;

            $invoiceReferenceValue = $invoices[ 0 ]->invoice_reference;
            $invoiceReferenceLog = $invoiceReferenceValue == $input[ 'invoice_reference' ] ? ''
                : "<br>Invoice Reference Changed From <b>$invoiceReferenceValue</b> to <b>$invoiceReference</b>";

            $masterDealerPriceValue = $invoices[ 0 ]->master_dealer_price;
            $masterDealerPriceLog = $masterDealerPriceValue == $input[ 'master_dealer_price' ] ? '' :
                '<br>Master Dealer Price Changed From <b>' . $masterDealerPriceValue . '</b> to <b>' . $master_dealer_price . '</b>';

            $exchangeRateValue = $invoices[ 0 ]->exchange_rate;
            $exchangeRateLog = $exchangeRateValue == @$input[ 'exchange_rate' ] ? '' :
                '<br>Exchange Rate Changed From <b>' . $exchangeRateValue . '</b> to <b>' . $exchange_rate . '</b>';


            if ($editcreated != "" || $editdue != "" || $invoiceReferenceLog != '' || $masterDealerPriceLog != '' || $exchangeRateLog != '') {
                $loginvoice = "$userName Updated <b>Boat Order ID:  $order_id</b> <br> $editcreated $editdue $invoiceReferenceLog $masterDealerPriceLog $exchangeRateLog";

                \OrderLogActivity::OrderaddToLog($loginvoice, $type = 'order', $order_id, $dcid);

            }

            return 1;
        }

    }


    /**
     * The method will be called via AJAX & set the width of column
     *
     * @param Request $request
     * @param         $columns float
     * @return string
     */
    public function setWidthOfColumn(Request $request, $columns)
    {
        $value = [];

        //print_r($request->userwidth); die;
        /* foreach ($request->userColumnDefs as $val) {
             $value[] = [
                 'targets' => (int)$val[ 'targets' ],
                 'width'   => (float)$val[ 'width' ],
             ];
         }*/
        //  $encode = json_encode($value);

        $encode = json_encode($request->userwidth);

        $type = $request->type;

        $existing = DB::table('column_dashboard')
                      ->select('id', 'user_id', 'data')
                      ->where('user_id', Auth::id())
                      ->where('type', $type)
                      ->first();

        if ($existing == null) {
            //Insert into column

            $data = [
                'user_id'    => Auth::id(),
                'type'       => $type,
                'data'       => $encode,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ];

            $insert = DB::table('column_dashboard')->insertGetId($data);
        } else {
            //Update

            $data = [
                'data'       => $encode,
                'updated_at' => date('Y-m-d H:i:s'),
            ];
            $update = DB::table('column_dashboard')->where('user_id', Auth::id())->where('type', $type)->update($data);
        }
    }


    public function setWidthOfColumnNew(Request $request)
    {
        $userId = Auth::id();
        $type = $request->input('type');
        $widths = json_encode($request->input('userwidth'));

        // Upsert logic
        DB::table('column_dashboard')->updateOrInsert(
            [
                'user_id' => $userId,
                'type'    => $type,
            ],
            [
                'data'       => $widths,
                'updated_at' => now(),
                'created_at' => now(), // Only used if inserting
            ]
        );

        return response()->json(['success' => true, 'message' => 'Column widths saved.']);
    }

    public function getWidthOfColumn(Request $request)
    {
        $target = DB::table('column_dashboard')->select('id', 'user_id', 'data')->where('user_id',
            Auth::id())->where('type', 'admindashboard')->first();

        if (isset($target) && !empty($target)) {

            $encode = json_decode($target->data);

            $val = [];
            foreach ($encode as $select) {
                $val[] = [
                    'targets' => $select->targets,
                    'width'   => $select->width,
                ];
            }

            return ($val);
        } else {
            return [];
        }

    }

    public function invoiceItems(Request $request)
    {
        $description = $request->description;
        $amount = (float) $request->amount;
        $currency = $request->currency;

        if (empty($description) || empty($amount) || empty($currency)) {
            return response('Please fill all the details', 422);
        }

        // 🧮 Handle Discount Logic
        $discount = (float) ($request->discount ?? 0);
        $discountType = $request->discount_type ?? 'flat';
        $finalAmount = $amount;

        if ($discount > 0) {
            if ($discountType === 'percent') {
                $finalAmount = $amount - ($amount * $discount / 100);
            } else {
                $finalAmount = $amount - $discount;
            }
        }

        if ($finalAmount < 0) {
            $finalAmount = 0;
        }

        $finalAmount = number_format((float)$finalAmount, 2, '.', '');
        $amount = number_format((float)$amount, 2, '.', '');

        $taxed = (int) ($request->taxed ?? 0);
        $total_due = (float) ($request->total_due ?? 0);
        $balance_due = (float) ($request->balance_due ?? 0);

        // 🧾 Insert new invoice item
        $order = [
            'order_id'       => $request->order_id,
            'description'    => $description,
            'amount'         => $amount,
            'discount'       => $discount,
            'discount_type'  => $discountType,
            'final_amount'   => $finalAmount,
            'currency'       => $currency,
            'taxed'          => $taxed,
            'created_by'     => Auth::id(),
            'created_at'     => now(),
            'updated_at'     => now(),
        ];

        $insertId = DB::table('invoice_items')->insertGetId($order);

        // 🧮 Update totals dynamically
        $total_due += $finalAmount;
        $balance_due += $finalAmount;

        $order['id'] = $insertId;
        $order['total_due'] = $total_due;
        $order['balance_due'] = $balance_due;
        $order['name'] = Auth::user()->name;
        $order['created_at'] = now()->format('Y-m-d H:i');

        // 🪵 Log activity
        $log = sprintf(
            "%s created a new invoice item for <b>Order ID: %s</b><br>
        Description: %s<br>
        Amount: %.2f<br>
        Discount: %s %s<br>
        Final Amount: %.2f<br>
        Currency: %s",
            Auth::user()->name,
            $request->order_id,
            $description,
            $amount,
            $discount,
            $discountType === 'percent' ? '%' : 'flat',
            $finalAmount,
            strtoupper($currency)
        );

        \OrderLogActivity::OrderaddToLog($log, 'order', $request->order_id);

        // ✅ Return JSON for AJAX
        return response()->json($order);
    }


    public function removeInvoiceItems(Request $request)
    {
        //$modelInvoiceId = $request->model_option_id;

        $invoiceItems = DB::table('invoice_items')->select('id', 'order_id', 'amount', 'description', 'currency')
                          ->where('id', $request->invoice_id)->first();
        // dump($request->all());
        //  dump($invoiceItems);
        $invoice = DB::table('invoices')->select('id', 'order_id', 'amount')
                     ->where('order_id', $request->order_id)->first();

        $total_due = $request->total_due;
        $balance_due = $request->balance_due;

        $total_due = $total_due - (float)$invoiceItems->amount;
        $balance_due = $balance_due - (float)$invoiceItems->amount;
        //  dump($invoice);
        //  dd();
        $delete = DB::table('invoice_items')->where('id', $request->invoice_id)->delete();

        // $finalAmount = $selectInvoice->amount - $selectInvoiceItems->amount;

//        $updateInvoice = DB::table('invoices')
//                           ->where('order_id', $selectInvoiceItems->order_id)->update(['amount' => $finalAmount]);

        //$updateBoat = DB::table('boat_order')->where('order_id', $selectInvoiceItems->order_id)->update(['total_amount' => $finalAmount]);
//        $boat_order = DB::table('boat_order')->select('total_amount')
//                        ->where('order_id', $selectInvoiceItems->order_id)->first();
//        $boat_order = $boat_order->total_amount;

        //
        /* $paymentTransaction = DB::select('SELECT sum(amount) as amount FROM payment_transactions WHERE invoice_id=' . $selectInvoice->id);
         $paymentTransaction = $paymentTransaction[ 0 ];

         $transaction = 0;
         if ($paymentTransaction == null) {
             $transaction = $selectInvoice->amount - $selectInvoiceItems->amount;
         } else {
             $transaction = $selectInvoice->amount - $paymentTransaction->amount - $selectInvoiceItems->amount;
         }*/
        $log = '';
        $log .= Auth::user()->name . ' Deleted New Invoice Item with <b>Boat Order ID: ' . $request->order_id . '</b><br>
                Description: ' . $invoiceItems->description . '<br>Amount: ' . $invoiceItems->amount . ' <br>Currency: ' . $invoiceItems->currency;
        \OrderLogActivity::OrderaddToLog($log, $type = 'order', $request->order_id);


        return [
            'amount'      => $invoiceItems->amount,
            'deleted'     => $request->invoice_id,
            'total_due'   => $total_due,
            'balance_due' => $balance_due,
            //'res_amount'    => $boat_order,
        ];

        return response('Invoice Item Deleted Successfully', 200);
    }

    /**
     * Store Data in form
     *
     * @param Request $request
     */
    public function customerReceivedForm(Request $request)
    {
        $check = DB::table('boat_order_received_form')->select('*')
                   ->where('order_id', $request->order_id)->first();

        $input = $request->all();
        $dealerRep = $input[ 'dealer_rep' ] == $check->dealer_rep ? '' : '<br>Changed Dealer Rep From ' . $check->dealer_rep . ' To ' . $input[ 'dealer_rep' ];

        $date_received_at_dealership = $input[ 'date_received_at_dealership' ] == $check->date_received_at_dealership ? '' :
            '<br>Changed Date Received at Dealership From ' . $check->date_received_at_dealership . ' To ' . $input[ 'date_received_at_dealership' ];

        $damage_during_transit = $input[ 'damage_during_transit' ] == $check->damage_during_transit ? '' :
            '<br>Changed Damage Caused During Transit From ' . $check->damage_during_transit . ' To ' . $input[ 'damage_during_transit' ];

        $report_tige_logistics = $input[ 'report_tige_logistics' ] == $check->report_tige_logistics ? '' :
            '<br>Changed Did you Report it to Tige Logistics From ' . $check->report_tige_logistics . ' To ' . $input[ 'report_tige_logistics' ];

        $describe_if_any = $input[ 'describe_if_any' ] == $check->describe_if_any ? '' :
            '<br>Changed Describe, if any From ' . $check->describe_if_any . ' To ' . $input[ 'describe_if_any' ];

        $boat_shipped_without = $input[ 'boat_shipped_without' ] == $check->boat_shipped_without ? '' :
            '<br>Changed Boat Shipped Without From ' . $check->boat_shipped_without . ' To ' . $input[ 'boat_shipped_without' ];

        $missing_parts = $input[ 'missing_parts' ] == $check->missing_parts ? '' :
            '<br>Changed If any Part missing From ' . $check->missing_parts . ' To ' . $input[ 'missing_parts' ];
        $cosmetic_exterior = $input[ 'cosmetic_exterior' ] == $check->cosmetic_exterior ? '' :
            '<br>Changed Cosmetic Exterior Discrepancies From ' . $check->cosmetic_exterior . ' To ' . $input[ 'cosmetic_exterior' ];

        $cosmetic_interior = $input[ 'cosmetic_interior' ] == $check->cosmetic_interior ? '' :
            '<br>Changed Cosmetic Interior Discrepancies From ' . $check->cosmetic_interior . ' To ' . $input[ 'cosmetic_interior' ];

        $component_discrepancies = $input[ 'component_discrepancies' ] == $check->component_discrepancies ? '' :
            '<br>Changed Component Discrepancies From ' . $check->component_discrepancies . ' To ' . $input[ 'component_discrepancies' ];

        $log = Auth::user()->name . " has Updated Received Boat Inspection Report with <b>Boat Order ID: " . $request->order_id . "</b>" .
            $dealerRep . $date_received_at_dealership . $damage_during_transit . $report_tige_logistics . $describe_if_any .
            $boat_shipped_without . $missing_parts . $cosmetic_exterior . $cosmetic_interior . $component_discrepancies;

        \OrderLogActivity::OrderaddToLog($log, $type = 'order', $request->order_id);

        $update = [
            'dealer_rep'                  => $request->dealer_rep,
            'date_received_at_dealership' => $request->date_received_at_dealership,
            'damage_during_transit'       => $request->damage_during_transit,
            'report_tige_logistics'       => $request->report_tige_logistics,
            'describe_if_any'             => $request->describe_if_any,
            'boat_shipped_without'        => $request->boat_shipped_without,
            'missing_parts'               => $request->missing_parts,
            'cosmetic_exterior'           => $request->cosmetic_exterior,
            'cosmetic_interior'           => $request->cosmetic_interior,
            'component_discrepancies'     => $request->component_discrepancies,
            'updated_at'                  => date('Y-m-d h:i:s'),
        ];

        DB::table('boat_order_received_form')->where('order_id', $check->order_id)->update($update);
        $updateBoat = ['mfg_status' => 'Received'];
        DB::table('boat_order')->where('order_id', $request->order_id)->update($updateBoat);

        $name = Auth::user()->name;
        $edit_preferences = DB::table('email_preferences_admin')->select('email')
                              ->where(['type' => 'boat',])->get()->toArray();
        $email = [];
        foreach ($edit_preferences as $value) {
            $email[] = trim($value->email);
        }
        $send = [
            'email'   => $email,
            'subject' => env('APP_NAME') . " - Notification for Boat Order ID: $request->order_id",
            'status'  => 'Received',
            'content' => [
                'order_id'  => $request->order_id,
                'user_name' => ucfirst($name),
                'status'    => 'Received',
            ],
        ];

        try {

            EmailTemplatesController::sendEmail($send, "boat_order_received_form", "admin");
            //try {
            /* Mail::send('mail.boat_recieved_update', $send, function ($message) use ($send) {
                 $message->to($send[ 'email' ])->subject($send[ 'subject' ]);
             });*/

            return redirect()->back()->with('success', 'Detailed Boat Inspection Report Submitted successfully.');

        } catch (\Exception $e) {
            return redirect()->back()->with('success',
                'Detailed Boat Inspection Report Submitted successfully, but Email not sent');
        }


    }

    /**
     * To Restore the order
     *
     * @param Request $request
     * @return int
     */
    public function restoreOrders(Request $request)
    {
        $log = Auth::user()->name . " Restored the <b>Boat Order ID: " . $request->id . "</b>";

        \OrderLogActivity::OrderaddToLog($log, $type = 'order', $request->id);

        DB::table('boat_order')->where(['order_id' => $request->id])->update(['delete_status' => 0]);

        return response()->json($request);
    }

    public function restoreQuotes(Request $request)
    {
        $log = Auth::user()->name . " Restored the <b>Boat Quote ID: " . $request->id . "</b>";

        \OrderLogActivity::OrderaddToLog($log, $type = 'order', $request->id);

        DB::table('boat_quote')->where(['order_id' => $request->id])->update(['delete_status' => 0]);

        return response()->json($request);
    }

    /**
     * To delete the order from system
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function permanentDelete(Request $request)
    {
        $invoice = DB::table('invoices')->select('id')->where(['order_id' => $request->id])->first();
        $log = Auth::user()->name . " Permanently Deleted the <b>Boat Order ID: " . $request->id . "</b> and <b> Invoice ID: " . $invoice->id . "</b>";

        \OrderLogActivity::OrderaddToLog($log, $type = 'order', $request->id);

        DB::table('boat_order')->where(['order_id' => $request->id])->delete();
        DB::table('invoices')->where(['order_id' => $request->id])->delete();

        $request->session()->flash('success', 'Boat Order ' . $request->id . ' Permanently Deleted successfully.');

        return response()->json($request);
    }


    public function SendInvoiceEmail(Request $request)
    {
        if ($request->ajax()) {
            $input = $request->all();

            $order_id = $input[ 'order_id' ];
            $user_id = $input[ 'user_id' ];
            $selected = $input[ 'selected' ];
            $total_due = $input[ 'total_due' ];
            $balance_due = $input[ 'balance_due' ];

            $created_on = date('d/m/Y', strtotime($input[ 'created_on' ]));

            //Email is Required
            $email = [];
            $emailQuery = DB::table('email_preferences_user')->select('user_id', 'email')
                            ->where(['type' => 'boat', 'user_id' => $user_id])->get()->toArray();
            $getUser = DB::table('users')->select('id', 'name', 'parent_company')
                         ->where('id', $user_id)->first();
            $child = array_filter($emailQuery);
            if (empty($child)) {
                $updated_emails = DB::table('email_preferences_user')->select('email')
                                    ->where(['user_id' => $getUser->parent_company, 'type' => 'boat'])
                                    ->get()->toArray();
                foreach ($updated_emails as $value) {
                    $email[] = trim($value->email);
                }
            }
            foreach ($emailQuery as $value) {
                $email[] = trim($value->email);
            }
            if ($selected == 1) {

                $data = [
                    'email'   => $email,
                    'name'    => $getUser->name,
                    'subject' => env('APP_NAME') . " - Boat Order - New Invoice Generated ",
                    'message' => '<div>Dear ' . ucfirst($getUser->name) . ',</div><br>
                                <div>New Invoice has been generated on your account for BO' . $order_id . ' on ' . $created_on . '
</div><br>
<div>You can log in to your Boat order to view and pay the Invoice at ' . env('APP_URL') . '/boat-orders/' . $order_id . '#invoice/ </div><br>
                                <div>Please log in to ' . env('APP_URL') . ' for more details. </div>
                                <br><div>Regards,</div>
                                <div>' . env('APP_NAME') . ' Team</div>',
                ];
            }
            if ($selected == 2) {

                $data = [
                    'email'   => $email,
                    'name'    => $getUser->name,
                    'subject' => env('APP_NAME') . " - Boat Order - Invoice Payment Reminder",
                    'message' => '<div>Dear ' . ucfirst($getUser->name) . ',</div><br>
                                <div>BO_' . $order_id . ' which was generated on ' . $created_on . '
</div><br><div>BO' . $order_id . '<br>
Total Due: $' . $total_due . '<br>
Balance Due: $' . $balance_due . '</div><br>
<div>You can log in to your Boat order to view and pay the Invoice at ' . env('APP_URL') . '/boat-orders/' . $order_id . '#invoice/ </div><br>
                                <div>Please log in to ' . env('APP_URL') . ' for more details. </div>
                                <br><div>Regards,</div>
                                <div>' . env('APP_NAME') . ' Team</div>',
                ];

            }

            $pdf = $this->invoicepdfmail($order_id);


            try {


//                Mail::send('mail.admin_dashboard_update', $data, function ($message) use ($data) {
//                    $message->to($data[ 'email' ])->subject($data[ 'subject' ]);
//                });

                Mail::send([], [], function ($message) use ($data, $pdf, $order_id) {
                    $message->to($data[ 'email' ])
                            ->subject($data[ 'subject' ])->addPart($data[ 'message' ], 'text/html');
                    $message->attachData($pdf->Output(), env('APP_INVOICE_URL') . $order_id . '_' . time() . '.pdf', [
                        'mime' => 'application/pdf',
                    ]);
                });
                EmailLogs::sendLogs($getUser->id, $order_id, 'boat', $data[ 'email' ], $data[ 'subject' ],
                    $data[ 'message' ]);
            } catch (\Exception $e) {
                abort(403, 'Your data is saved. However, there are issues with email');
            }


        }
    }


    public static function invoicepdfmail($id)
    {


        $order = DB::table('boat_order')
                   ->select('boat_order.*')
                   ->where('order_id', $id)
                   ->first();

        $user = User::find($order->user_id);
        $models = DB::table('boat_models')
                    ->select('id', 'name', 'retail_price', 'dealer_price', 'boat_id', 'year_id')
                    ->where('id', $order->model_id)->first();

        $jsonData = json_decode($order->data);

        $childproduct = DB::table('boat_order_child_product_trailer_option')
                          ->select('*')
                          ->where('order_id', $order->order_id)
                          ->first();

        $boattrailerid = @$childproduct->child_model_options_id;

        $datanew = [];
        foreach ($jsonData as $u) {
            $datanew[] = $u->id;
        }

        $jsonData = $datanew;
        if (in_array($boattrailerid, $jsonData)) {


        } else {
            $jsonData[] = $boattrailerid;
        }

        if (in_array($boattrailerid, $jsonData)) {


        } else {
            $jsonData[] = $boattrailerid;
        }

        $getBoatInfo = DB::table('boat_models_options_specifications')
                         ->join('boat_models_options', 'boat_models_options.id',
                             '=',
                             'boat_models_options_specifications.model_options_id')
                         ->select('boat_models_options_specifications.id',
                             'boat_models_options_specifications.model_options_id',
                             'boat_models_options_specifications.description',
                             'boat_models_options_specifications.take_percent',
                             'boat_models_options_specifications.dealer_cost',
                             'boat_models_options_specifications.id',
                             'boat_models_options.name',
                             'boat_models_options_specifications.retail_price',
                             'boat_models_options_specifications.part_number')
                         ->whereIn('boat_models_options_specifications.id', $jsonData)
                         ->orderBy('boat_models_options.ordering', 'ASC')
                         ->orderBy('boat_models_options_specifications.ordering', 'ASC')
                         ->get();

        $result = json_decode($getBoatInfo, true);

        $user_id = $order->user_id;
        $permisson = DB::select("SELECT R.name AS RoleName ,P.id As PermissionID, P.name AS PermissionName FROM model_has_roles ur
                                            INNER JOIN roles R on ur.role_id = R.id
                                            INNER JOIN role_has_permissions rp on R.id = rp.role_id
                                            INNER JOIN permissions P on rp.Permission_id = P.id
                                            WHERE ur.model_id = $user_id and (P.name = 'retail-price' or P.name = 'dealer-price');");

        $user_permission = $permisson[ 0 ]->PermissionName;

        if ($user_permission == "retail-price") {

            $field_name = "retail_price";

        } elseif ($user_permission == "dealer-price") {

            $field_name = "dealer_cost";
        }

        $boatname = $order->mfg;

        $percentage = DB::table('users')->select('*')->where('id', $order->user_id)->first();
        $per = 0;
        $retailpercent = 0;
        $total_final_retail_price = 0;

        // Get existing boat base percentage data (stored as JSON in the database)

        $product_percentage = $percentage->product_percentage ?? [];

        $product_retail_percentage = $percentage->product_retail_percentage ?? [];

        $boat_modules = DB::table('boat_modules')
                          ->where('name', 'LIKE', '%' . $boatname . '%')->get()->first();

        $boat_id = $boat_modules->id;
        $per = json_decode(@$product_percentage, true)[ $boat_id ] ?? 0;
        $retailper = json_decode(@$product_retail_percentage, true)[ $boat_id ] ?? 0;


        $art = [];
        $uselects = json_decode($order->data);
        foreach ($result as $value) {

            $priceDBpercent = ($per / 100) * $value[ 'dealer_cost' ];
            $price = $value[ 'dealer_cost' ] + $priceDBpercent;
            $retailDBpercent = ($retailpercent / 100) * $value[ 'retail_price' ];

            $retailprice = $value[ 'retail_price' ] + $retailDBpercent;

            foreach ($uselects as $uselect) {

                if ($uselect->id == $value[ 'id' ]) {

                    $dealerPercentold = (float)($uselect->dealer_cost);

                    $retailPercentold = (float)($uselect->retail_price);
                    break;
                }
            }
            $total_final_retail_price += $retailPercentold;
            $art[ $value[ 'model_options_id' ] ][ $value[ 'name' ] ][] = [
                'description'     => $value[ 'description' ],
                'take_percent'    => $value[ 'take_percent' ],
                //'retail_price' => $value[ 'retail_price' ],
                'retail_price'    => $retailprice,
                'oldretail_price' => $retailPercentold,
                'part_number'     => $value[ 'part_number' ],
                //  'dealer_cost'  => $value[ 'dealer_cost' ],
                'oldprice'        => $dealerPercentold,
                'price'           => $price,
                'id'              => $value[ 'id' ],
            ];
        }


        $boatarts = [];
        if ($childproduct != "") {

            $childtrailersselecteds = json_decode($childproduct->data);

            $datanew = [];
            foreach ($childtrailersselecteds as $u) {
                $datanew[] = $u->id;
            }

            $childtrailersselecteds = $datanew;

            $getBoattrailerInfo = DB::table('boat_child_models_options_specifications')
                                    ->join('boat_child_models_options', 'boat_child_models_options.id',
                                        '=',
                                        'boat_child_models_options_specifications.child_model_options_id')
                                    ->select('boat_child_models_options_specifications.id',
                                        'boat_child_models_options_specifications.child_model_options_id',
                                        'boat_child_models_options_specifications.description',
                                        'boat_child_models_options_specifications.take_percent',
                                        'boat_child_models_options_specifications.dealer_cost',
                                        'boat_child_models_options_specifications.id',
                                        'boat_child_models_options.name',
                                        'boat_child_models_options_specifications.retail_price',
                                        'boat_child_models_options_specifications.part_number')
                                    ->whereIn('boat_child_models_options_specifications.id', $childtrailersselecteds)
                                    ->orderBy('boat_child_models_options.ordering', 'ASC')
                                    ->get();

            $boattrailers = json_decode($getBoattrailerInfo, true);

            $boatarts = [];
            $uselects = json_decode($childproduct->data);
            foreach ($boattrailers as $value) {

                $priceDBpercent = ($per / 100) * $value[ 'dealer_cost' ];
                $price = $value[ 'dealer_cost' ] + $priceDBpercent;

                $retailDBpercent = ($retailpercent / 100) * $value[ 'retail_price' ];

                $retailprice = $value[ 'retail_price' ] + $retailDBpercent;

                foreach ($uselects as $uselect) {

                    if ($uselect->id == $value[ 'id' ]) {
                        //   $dealerold = ($per / 100) * (float)$uselect->$field_name;
                        $dealerPercentold = (float)($uselect->dealer_cost);

                        //$retailold = ($retailpercent / 100) * (float)$uselect->retail_price;
                        $retailPercentold = (float)($uselect->retail_price);
                        break;
                    }
                }

                $total_final_retail_price += $retailPercentold;
                $boatarts[ $value[ 'child_model_options_id' ] ][ $value[ 'name' ] ][] = [
                    'description'     => $value[ 'description' ],
                    'take_percent'    => $value[ 'take_percent' ],
                    //'retail_price' => $value[ 'retail_price' ],
                    'retail_price'    => $retailprice,
                    'oldretail_price' => $retailPercentold,
                    'part_number'     => $value[ 'part_number' ],
                    //  'dealer_cost'  => $value[ 'dealer_cost' ],
                    'oldprice'        => $dealerPercentold,
                    'price'           => $price,
                    'id'              => $value[ 'id' ],
                ];
            }
            $priceDB = DB::table('boat_models_options_specifications')
                         ->select('dealer_cost', 'model_options_id', 'description', 'retail_price')->where('id',
                    $childproduct->child_model_options_id)->get()->first();
            if ($per >= 0) {

                $priceDBpercent = ($per / 100) * $priceDB->dealer_cost;

                $newprice = (float)($priceDB->dealer_cost + $priceDBpercent);

            }

            if ($retailpercent >= 0) {

                $retailDBpercent = ($retailpercent / 100) * $priceDB->retail_price;

                $newretailprice = $priceDB->retail_price + $retailDBpercent;


            }

            $childtrailersselecteds = json_decode($childproduct->data);

            $basedealerchildprice = $childtrailersselecteds[ 0 ]->base_price_dealer;
            $baseretailchildprice = $childtrailersselecteds[ 0 ]->base_price_retail;

            $totalamount = $order->total_amount - $basedealerchildprice;
            $total_amount = $totalamount + $childproduct->total_amount;
            $order->total_amount = $totalamount + $childproduct->total_amount;

            /*$totalamount = $order->total_amount - $newprice;
            $total_amount = $totalamount + $childproduct->total_amount;
            $order->total_amount = $totalamount + $childproduct->total_amount;*/


        } else {

            $total_amount = $order->total_amount;
        }

        $invoice_id = $order->invoice;
        $invoice = DB::table('invoices')
                     ->select('*')
                     ->where('id', $invoice_id)
                     ->get()->first();
        //$balance_amount = $invoice->amount;

        if ($invoice->master_dealer_price > 0) {

            $total_amount = $invoice->master_dealer_price;

        }


        $user_id = $order->user_id;

        $transactions = DB::table('payment_transactions')
                          ->where('invoice_id', $invoice_id)
                          ->where('user_id', $user_id)->orderBy('date_added', 'asc')->get()->toArray();

        $refundtransactions = DB::table('refund_transactions')
                                ->where('invoice_id', $invoice_id)
                                ->where('order_id', $id)->get()->toArray();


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

        /* $invoice = DB::table('invoices')
                      ->select('id', 'created_at', 'due_at', 'invoice_reference', 'amount', 'original_amount',
                          'exchange_rate')
                      ->where('id', $invoice_id)
                      ->get()->first();*/


        //For Invoice Items
        $invoiceItems = DB::table('invoice_items')
                          ->where('order_id', $id)->get()->toArray();

        $aitems = 0;
        $audinvoiceitems = 0;
        foreach ($invoiceItems as $addtional_item) {

            if ($addtional_item->currency == "usd") {
                $aitems += $addtional_item->amount;
            }
            if ($addtional_item->currency == "aud") {
                $audinvoiceitems += $addtional_item->amount;
            }


        }

        $base = json_decode($order->data);

        $basedealerprice = $base[ 0 ]->base_price_dealer;
        $baseretailprice = $base[ 0 ]->base_price_retail;
        $total_final_retail_price = $total_final_retail_price + $baseretailprice;
        $customboatitems = DB::table('boat_order_custom_items')
                             ->where('order_id', $id)->get()->toArray();

        $boatitemstotal = DB::table("boat_order_custom_items")->where('order_id',
            $id)->get()->sum("price");

        $total_final_retail_price = $total_final_retail_price + $boatitemstotal;
        $finalValue = $basedealerprice;
        // echo $balance_amount; die;
        $balance_amount = (float)$balance_amount + (float)$aitems;

        $sum = $aitems;
        $total_due = (float)$total_amount + (float)$sum;

        $parentusercheck = User::find($order->user_id);
        $country = DB::table('countries')->select('id', 'name', 'sortname')->where('id',
            $parentusercheck->country)->first();


        if ($parentusercheck->parent_company == 0) {

            $parentid = $order->user_id;
        } else {

            $parentid = $parentusercheck->parent_company;
        }

        $billing = DB::table('users')
                     ->select('users.id', 'users.name as shipping_name', 'address', 'countries.name as country',
                         'state', 'city', 'zip', 'phone')
                     ->join('countries', 'countries.id', '=', 'users.country')
                     ->where(['users.id' => $parentid])->first();


        $shipping = DB::table('users')
                      ->select('users.id', 'users.name  as shipping_name', 'address', 'countries.name as country',
                          'state', 'city', 'zip', 'phone')
                      ->join('countries', 'countries.id', '=', 'users.country')
                      ->where(['users.id' => $parentid])->first();

        $organizationkey = Session::get('organization_key');
        $env = env('AWS_SERVER') . '/' . $organizationkey;
        $boats = DB::table('boat_modules')
                   ->where('name', 'LIKE', '%' . $order->mfg . '%')->get()->first();


        $bucketimagelogo = '';
        if (@$boats->boat_logo != "") {
            $imagepath = $env . '/' . $boats->boat_logo;
            $bucketimagelogo = Storage::disk('s3')->temporaryUrl(
                $imagepath, Carbon::now()->addMinutes(3)
            );
        }

        $country = DB::table('countries')->select('id', 'name', 'sortname')->where('id',
            $parentusercheck->country)->first();


        $dcinvoicepref = dc_invoice_preferences::where(['order_id' => $id, 'type' => 'boat'])->first();
        $preferences = json_decode(@$dcinvoicepref->preferences);

        $pdf = PDF::loadView('admindashboard::invoicepdf',
            [
                'boat'                     => $order,
                'bottom'                   => $art,
                'model'                    => $models,
                'user'                     => $user,
                'boatarts'                 => $boatarts,
                'boattrailerid'            => $boattrailerid,
                'total_due'                => $total_due,
                'total_amount'             => $total_amount,
                'aud_diposit'              => $aud_diposit,
                'sum'                      => $sum,
                'invoice'                  => $invoice,
                'usd_deposit'              => $usd_deposit,
                'balance_amount'           => $balance_amount,
                'audinvoiceitems'          => $audinvoiceitems,
                'invoiceItems'             => $invoiceItems,
                'transactions'             => $transactions,
                'refundtransactions'       => $refundtransactions,
                'bucketimagelogo'          => $bucketimagelogo,
                'country'                  => $country,
                'parentusercheck'          => $parentusercheck,
                'shipping'                 => $shipping,
                'billing'                  => $billing,
                'brand'                    => $boats,
                'price'                    => number_format((float)$basedealerprice, 2, '.', ''),
                'total_final_retail_price' => $total_final_retail_price,
                'Finalretailprice'         => $baseretailprice,
                'customboatitems'          => $customboatitems,
                'preferences'              => $preferences,


            ]);

        //return $pdf->stream();
        return $pdf;

    }


    public function InvoiceDCPreferences(Request $request)
    {
        if ($request->ajax()) {
            $input = $request->all();

            parse_str($_POST[ 'data' ], $preferences);
            $order_id = $preferences[ 'order_id' ];
            $type = $preferences[ 'ordertype' ];

            $preferences[ 'other_banking_enabled' ] = isset($preferences[ 'other_banking_enabled' ]) ? 1 : 0;
            $prefs = DB::table('dc_invoice_preferences')
                       ->where('order_id', $order_id)
                       ->where('type', $type)
                       ->get()->first();

            if ($prefs) {


                DB::table('dc_invoice_preferences')
                  ->where(['order_id' => $order_id])
                  ->where(['type' => $type])
                  ->update(
                      [
                          'preferences' => json_encode($preferences),
                          'updated_at'  => date('Y-m-d h:i:s'),
                      ]
                  );


            } else {


                $insertpreferences = new dc_invoice_preferences();


                $insertpreferences->order_id = $order_id;
                $insertpreferences->type = $type;
                $insertpreferences->preferences = json_encode($preferences);


                $insertpreferences->save();
            }
            $cur = '';
            foreach ($preferences[ 'selectcurrency' ] as $currency) {
                $cur .= $currency . ",";
            }
            $exchange = "";
            $scurency = "";
            if (@$preferences[ 'selectexchange' ] != "" && @$preferences[ 'selectexchange' ] == 1) {
                $exchange = "Yes";

            }

            if (@$preferences[ 'showcurrency' ] != "" && @$preferences[ 'showcurrency' ] == 1) {
                $scurency = "Yes";

            }

            if (@$preferences[ 'selectexchange' ] != "" && @$preferences[ 'selectexchange' ] == 0) {
                $exchange = "No";

            }

            if (@$preferences[ 'showcurrency' ] != "" && @$preferences[ 'showcurrency' ] == 0) {
                $scurency = "No";

            }

            $selectinvoice = $preferences[ 'selectinvoice' ];
            if ($selectinvoice == "BSB") {
                $selectinvoice = "AUD";
            } else {

                $selectinvoice = "USD";
            }
            $aud_tax = @$preferences[ 'aud_tax' ];
            $showtax = @$preferences[ 'showtax' ];
            if ($showtax == 1) {
                $showtax = "Tax Exclusive";
            }
            if ($showtax == 2) {
                $showtax = "Tax Inclusive";
            }


            $log = Auth::user()->name . " Added DC Invoice Preferences <b> Boat Order ID: " . $order_id . "</b> <br />
<b> Currency:  $cur <br />  Banking: $selectinvoice <br />  Exchange Rate: $exchange <br />  Show Currency: $scurency <br />  Tax (Represents Text Only): $aud_tax <br />  Show Tax: $showtax</b>";

            \OrderLogActivity::OrderaddToLog($log, $type, $order_id);

            return response()->json($request);

        }

    }

    public function InvoiceDCPreferencesReset(Request $request)
    {
        if ($request->ajax()) {
            $input = $request->all();


            $order_id = $input[ 'order_id' ];
            $type = $input[ 'ordertype' ];

            $prefs = DB::table('dc_invoice_preferences')
                       ->where('order_id', $order_id)
                       ->where('type', $type)
                       ->delete();

            return 1;

        }
    }

    public function GetInvoiceDCPreferences(Request $request)
    {
        if ($request->ajax()) {
            $input = $request->all();


            $order_id = $input[ 'order_id' ];
            $type = $input[ 'type' ];

            $prefs = DB::table('dc_invoice_preferences')
                       ->where('order_id', $order_id)
                       ->where('type', $type)
                       ->select('preferences')
                       ->get()->first();


            if ($prefs) {
                return response()->json(json_decode($prefs->preferences));
            } else {
                return 0;
            }
        }
    }


    public function AddNewNote(Request $request)
    {


        if ($request->ajax()) {


            $user_id = $request->user_id;
            $order_id = $request->order_id;

            $note_desc = $request->note_desc;
            $created_by = Auth::id();
            $type = $request->type;
            $data = [
                'user_id'      => $user_id,
                'order_id'     => $order_id,
                'created_from' => $created_by,
                'notes'        => $note_desc,
                'type'         => $type,
                'created_at'   => date('Y-m-d H:i:s'),
                'updated_at'   => date('Y-m-d H:i:s'),
            ];
            $insert = DB::table('boat_notes')->insertGetId($data);


            $name = Auth::user()->name;
            $log = $name . " added new Note to <b>Boat Order ID: " . $request->order_id . " Note:  " . $note_desc . '</b> ';
            \LogActivity::addToLog($log, $type = 'boat');

            return DB::table('boat_notes')
                     ->select('boat_notes.*', 'users.name')
                     ->join('users', 'boat_notes.created_from', '=', 'users.id')
                     ->where('boat_notes.id', $insert)->first();

        }


    }

    public function DeleteNotes(Request $request)
    {


        if ($request->ajax()) {


            $note_id = $request->note_id;
            $order_id = $request->order_id;
            $type = $request->type;
            DB::table('boat_notes')
              ->where('id', $note_id)
              ->where('order_id', $order_id)
              ->where('type', $type)
              ->delete();
            $name = Auth::user()->name;
            $log = $name . " Deleted  Note from  <b>Boat Order ID: " . $order_id . " Note id:  " . $note_id . '</b>';
            \LogActivity::addToLog($log, $type = 'boat');

            return response()->json(['success' => '1']);

        }
    }

    public function getproductname()
    {
        $organizationkey = Session::get('organization_key');
        $organizations = DB::connection('master')->table('organizations')->where('organization_key',
            $organizationkey)->get()->first();
        $product_name = @$organizations->product;
        if ($product_name == "") {
            $product_name = "Product";
        }

        return $product_name;

    }

    public function getmulticurrency()
    {
        $tier_id = \Illuminate\Support\Facades\Session::get('tier_id');
        $tiers = DB::connection('master')->table('tiers')->where('id', $tier_id)->get()->first();
        $multicurency = $tiers->multiple_currency;

        return $multicurency;

    }

    public function dropzoneStore(Request $request)
    {

        // print_r($request); die;
        $maxFiles = DB::table('marketplace_media_attachments')->where(['order_id' => $request->order_id])->count();
        if ($maxFiles > 40) {
            return response('Files cannot be more than 15', 422);
        }


        $c = DB::table('marketplace_media_attachments')
               ->where('order_id', $request->order_id)
               ->count();

        $organizationkey = Session::get('organization_key');
        $env = env('AWS_SERVER') . '/' . $organizationkey;
        $userid = Auth::id();
        $image = $request->file('file');
        $fileInfo = $image->getClientOriginalName();
        $filename = pathinfo($fileInfo, PATHINFO_FILENAME);
        $extension = pathinfo($fileInfo, PATHINFO_EXTENSION);
        $file_name = $filename . '-' . time() . '.' . $extension;
        //  $image->move(public_path('uploads/gallery'),$file_name);
        Storage::disk('s3')->put($env . '/' . 'marketplace/' . $request->order_id . '/' . $file_name,
            file_get_contents($image));

        $imageUpload = new MarketplaceMediaAttachments();
        $imageUpload->order_id = $request->order_id;
        $imageUpload->created_by = Auth::id();
        $imageUpload->user_id = $request->usermarket_id;
        if ($c == 0) {

            $imageUpload->default = 1;
        }

        $imageUpload->original_filename = $fileInfo;
        $imageUpload->filename = $file_name;
        $imageUpload->save();

        $insert = DB::getPdo()->lastInsertId();

        $lastinsert = DB::table('marketplace_media_attachments')
                        ->select('marketplace_media_attachments.*', 'users.name')
                        ->join('users', 'marketplace_media_attachments.created_by', '=', 'users.id')
                        ->where('marketplace_media_attachments.id', $insert)->first();


        $name = Auth::user()->name;
        $log = $name . " added new Attachment in Marketplace : " . $request->order_id . " Image Name :  " . $file_name;
        // \LogActivity::addToLog($log, $type = 'warranty');

        $dcid = DB::table('boat_order')
                  ->where('order_id', $request->order_id)
                  ->first();


        \OrderLogActivity::OrderaddToLog($log, $type = 'marketplace', $request->order_id, $dcid->dc_id);

        return response()->json(['success' => $file_name, 'lastinsert' => $lastinsert]);
    }

    public function GetAttachmentsGrid(Request $request)
    {
        $input = $request->all();

        //$mfg_status = @$input['mfg_status'];
        $images = DB::table('marketplace_media_attachments')
                    ->where('order_id', $input[ 'order_id' ])
                    ->get()->toArray();
        $organizationkey = Session::get('organization_key');
        $env = env('AWS_SERVER') . '/' . $organizationkey;
        $thumbnails = array();
        foreach ($images as $image) {


            $imagepath = $env . '/' . 'marketplace/' . $image->order_id . '/' . $image->filename;
            $bucketimage = Storage::disk('s3')->temporaryUrl(
                $imagepath, Carbon::now()->addMinutes(2)
            );
            $image->filename = $bucketimage;
            $image->updated_at = $image->updated_at;
            $thumbnails[ $image->id ] = $image;
        }

        $from = @$input[ 'from' ];
        $html = '<div  class="gridsort"><button id="sortAsc">Sort Old</button><button id="sortDesc">Sort New</button></div>';
        $totalItemPerLine = 5;
        $totalItem = count($thumbnails);
        $count = 1;
        $i = 0;
        //for ($i = 0; $i < $totalItem; $i++) {

        foreach ($thumbnails as $key => $thumbnail) {


            if ($i % $totalItemPerLine == 0) {
                // $html .= '<div class="row">'; // OPEN ROW
            }


            if (strpos($thumbnail->filename, ".pdf") !== false) {


                $pdf = asset("img/pdf.png");

                $pdfimage = "<img src = '$pdf' width='250px' height='200px' style='padding:10px' />";


            } elseif (strpos($thumbnail->filename, ".xls") !== false || strpos($thumbnail->filename,
                    ".xlsx") !== false) {


                $pdf = asset("img/xls.jpeg");

                $pdfimage = "<img src = '$pdf' width='250px' height='200px' style='padding:10px' />";


            } elseif (strpos($thumbnail->filename, ".ppt") !== false || strpos($thumbnail->filename,
                    ".pptx") !== false) {


                $pdf = asset("img/power.jpeg");

                $pdfimage = "<img src = '$pdf' width='250px' height='200px' style='padding:10px' />";


            } elseif (strpos($thumbnail->filename, ".mp4") !== false || strpos($thumbnail->filename,
                    ".mov") !== false) {


                $pdf = asset("img/mp4.jpeg");

                $pdfimage = "<img src = '$pdf' width='250px' height='200px' style='padding:10px' />";


            } elseif (strpos($thumbnail->filename, ".jpg") !== false || strpos($thumbnail->filename,
                    ".JPG") !== false || strpos($thumbnail->filename, ".jpeg") !== false || strpos($thumbnail->filename,
                    ".png") !== false) {

                $pdfimage = "<img src = '$thumbnail->filename' width='250px' height='200px' style='padding:10px' />";


            } elseif (strpos($thumbnail->filename, ".doc") !== false || strpos($thumbnail->filename,
                    ".docx") !== false) {

                $pdf = asset("img/docs.jpeg");

                $pdfimage = "<img src = '$pdf' width='250px' height='200px' style='padding:10px' />";

            } else {

                $pdf = asset("img/default.jpeg");

                $pdfimage = "<img src = '$pdf' width='250px' height='200px' style='padding:10px' />";


            }
            // $html .= '<div class="col"> col ' . $i . '</div>';
           // $pdflink = "<a href='$thumbnail->filename' target='_blank'>$pdfimage</a>";

            if (
                strpos($thumbnail->filename, ".jpg") !== false ||
                strpos($thumbnail->filename, ".jpeg") !== false ||
                strpos($thumbnail->filename, ".png") !== false ||
                strpos($thumbnail->filename, ".JPG") !== false
            ) {

                $pdflink = "
        <img src='{$thumbnail->filename}'
             class='gallery-image'
             data-id='{$key}'
             data-src='{$thumbnail->filename}'
             style='width:250px;height:200px;object-fit:cover;cursor:pointer;' />
    ";

            } else {

                // non-image (keep old behavior)
                $pdflink = "<a href='{$thumbnail->filename}' target='_blank'>{$pdfimage}</a>";

            }
            if ($from == "dealer") {
                $thumbnail->updated_at = date('Y-m-d', strtotime($thumbnail->updated_at));
            } else {
//no change
            }

            $html .= '<div class="col-md-2 datetime" id="grid_' . $key . '" data-datetime ="' . $thumbnail->updated_at . '">' . $pdflink . '<br /> <a title="Delete" href="javascript:;"
                                                   onclick="return  deleteAttachmentRow($(this), ' . $key . ', ' . $count . ')"
                                                   id="attachment-delete"><span>Delete</span>
                                                </a><a title="Edit" href="javascript:;"
                                                   id="edit_attachmentlist" data-id="' . $key . '"><small>' . $thumbnail->updated_at . ' </small><span>Edit</span></a><br /><span class="descgrid" title="' . @$thumbnail->description . '" id="imagedesc_' . $key . '">' . @$thumbnail->description . '</span></div>';


            if ($i % $totalItemPerLine == ($totalItemPerLine - 1)) {
                //$html .= '</div>'; // CLOSE ROW
            }

            $count++;
            $i++;
        }
        $html .= '<div class="clear"></div>';

        return response()->json($html);


    }

    public function EditBoatMarketplaceDescription(Request $request)
    {
        $input = $request->all();

        $attachment_id = $input[ 'attachment_id' ];
        $desc = $input[ 'attachment_desc' ];

        DB::update('update marketplace_media_attachments set description=?,updated_at=? where id = ?',
            [

                $desc,
                Carbon::now(),
                $attachment_id
            ]);

        return response()->json($desc);

    }

    public function dropzoneStoreimages(Request $request)
    {
        $file = $request->file('file');
        //dump($file);
        $replace = preg_replace('/\s+/', '_', $file->getClientOriginalName());
        $fileName = time() . '_' . $replace;
        $organizationkey = Session::get('organization_key');
        $env = env('AWS_SERVER') . '/' . $organizationkey;
        $type = 'Image';

        $id = $request->input('image_iddropzone');
        //Storage::disk('local')->put($env . '/' . $id . '/' . $fileName, file_get_contents($file));
        Storage::disk('s3')->put($env . '/' . $id . '/' . $fileName, file_get_contents($file));

        //$file->getClientOriginalExtension();
        //$file->move(storage_path('app/public/documents/' . $id), $fileName);
        $name = Auth::user()->name;
        $log = $name . " Uploaded <b>$type [$fileName]</b>  <br /><b>Boat Order ID: " . $id . "</b>";

        $db = DB::table('documents_in_admin_dashboard')->insertGetId([
            'order_id'   => $id,
            'user_id'    => Auth::id(),
            'type'       => $type,
            'document'   => $fileName,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        $dcid = DB::table('boat_order')
                  ->where('order_id', $id)
                  ->first()
            ->dc_id;

        \OrderLogActivity::OrderaddToLog($log, $type = 'document', $id, $dcid);
        $check = \request()->session()->flash('success', 'Document Created successfully.');

        $lastinsert = DB::table('documents_in_admin_dashboard')
                        ->join('users', 'documents_in_admin_dashboard.user_id', '=', 'users.id')
                        ->select('documents_in_admin_dashboard.*', 'users.name')
                        ->where('documents_in_admin_dashboard.id', $db)->first();

        return response()->json(['success' => $fileName, 'lastinsert' => $lastinsert]);


    }


    public function GetAttachmentsGridImages(Request $request)
    {
        $input = $request->all();

        //$mfg_status = @$input['mfg_status'];
        $images = DB::table('documents_in_admin_dashboard')
                    ->where('order_id', $input[ 'order_id' ])
                    ->where('type', 'Image')
                    ->get()->toArray();

        $organizationkey = Session::get('organization_key');
        $env = env('AWS_SERVER') . '/' . $organizationkey;
        $id = $input[ 'order_id' ];
        $thumbnails = array();
        foreach ($images as $image) {


            $imagepath = $env . '/' . $image->order_id . '/' . $image->document;
            $bucketimage = Storage::disk('s3')->temporaryUrl(
                $imagepath, Carbon::now()->addMinutes(2)
            );
            $image->filename = $bucketimage;
            $image->updated_at = $image->updated_at;
            $thumbnails[ $image->id ] = $image;
        }


        $html = '';
        $totalItemPerLine = 5;
        $totalItem = count($thumbnails);
        $count = 1;
        $i = 0;
        //for ($i = 0; $i < $totalItem; $i++) {

        foreach ($thumbnails as $key => $thumbnail) {


            if ($i % $totalItemPerLine == 0) {
                $html .= '<div class="row">'; // OPEN ROW
            }


            if (strpos($thumbnail->filename, ".pdf") !== false) {


                $pdf = asset("img/pdf.png");

                $pdfimage = "<img src = '$pdf' width='250px' height='200px' style='padding:10px' />";


            } elseif (strpos($thumbnail->filename, ".xls") !== false || strpos($thumbnail->filename,
                    ".xlsx") !== false) {


                $pdf = asset("img/xls.jpeg");

                $pdfimage = "<img src = '$pdf' width='250px' height='200px' style='padding:10px' />";


            } elseif (strpos($thumbnail->filename, ".ppt") !== false || strpos($thumbnail->filename,
                    ".pptx") !== false) {


                $pdf = asset("img/power.jpeg");

                $pdfimage = "<img src = '$pdf' width='250px' height='200px' style='padding:10px' />";


            } elseif (strpos($thumbnail->filename, ".mp4") !== false || strpos($thumbnail->filename,
                    ".mov") !== false) {


                $pdf = asset("img/mp4.jpeg");

                $pdfimage = "<img src = '$pdf' width='250px' height='200px' style='padding:10px' />";


            } elseif (strpos($thumbnail->filename, ".jpg") !== false || strpos($thumbnail->filename,
                    ".JPG") !== false || strpos($thumbnail->filename, ".jpeg") !== false || strpos($thumbnail->filename,
                    ".png") !== false) {

                $pdfimage = "<img src = '$thumbnail->filename' width='250px' height='200px' style='padding:10px' />";


            } elseif (strpos($thumbnail->filename, ".doc") !== false || strpos($thumbnail->filename,
                    ".docx") !== false) {

                $pdf = asset("img/docs.jpeg");

                $pdfimage = "<img src = '$pdf' width='250px' height='200px' style='padding:10px' />";

            } else {

                $pdf = asset("img/default.jpeg");

                $pdfimage = "<img src = '$pdf' width='250px' height='200px' style='padding:10px' />";


            }
            // $html .= '<div class="col"> col ' . $i . '</div>';
          //  $pdflink = "<a href='$thumbnail->filename' target='_blank'>$pdfimage</a>";

            if (
                strpos($thumbnail->filename, ".jpg") !== false ||
                strpos($thumbnail->filename, ".jpeg") !== false ||
                strpos($thumbnail->filename, ".png") !== false ||
                strpos($thumbnail->filename, ".JPG") !== false
            ) {

                $pdflink = "
        <img src='{$thumbnail->filename}'
             class='gallery-image'
             data-id='{$key}'
             data-src='{$thumbnail->filename}'
             style='width:250px;height:200px;object-fit:cover;cursor:pointer;' />
    ";

            } else {

                // non-image (keep old behavior)
                $pdflink = "<a href='{$thumbnail->filename}' target='_blank'>{$pdfimage}</a>";

            }
            $check = $thumbnail->access == 1 ? 'checked' : '';
            $html .= '<div class="col" id="grid_' . $key . '">' . $pdflink . '<br /> <a  href="/admindashboard/' . $thumbnail->id . '/delImages"
                                               onclick="return confirm(' . "'Are you sure you want to Delete ?'" . ');"
                                               title="Delete an Image_' . $thumbnail->id . '">
                                                Delete</a><small>' . $thumbnail->updated_at . ' </small><a  title="Edit" href="javascript:;"
                                                   id="edit_imageattachmentlist" data-id="' . $key . '"><span>Edit</span></a> <span id="showshare">Share
                                            <label class="switch" title="Enable/Disable the CE Document">
                                                <input type="checkbox" id="ce" data-value="' . $thumbnail->id . '"
                                                       class="certificate_ce_' . $thumbnail->id . '" ' . $check . '/>
                                                <div class="slider"></div>
                                            </label></span><br /><span class="descgrid" title="' . @$thumbnail->description . '" id="imagenewdesc_' . $key . '">' . @$thumbnail->description . '</span></div>';


            if ($i % $totalItemPerLine == ($totalItemPerLine - 1)) {
                $html .= '</div>'; // CLOSE ROW
            }

            $count++;
            $i++;
        }

        return response()->json($html);


    }

    public function EditImageDescription(Request $request)
    {
        $input = $request->all();

        $attachment_id = $input[ 'attachment_id' ];
        $desc = $input[ 'attachment_desc' ];

        DB::update('update documents_in_admin_dashboard set description=?,updated_at=? where id = ?',
            [

                $desc,
                Carbon::now(),
                $attachment_id
            ]);

        return response()->json($desc);

    }

    public function EditReceivedFrom()
    {

        $formContents = FormTextContent::all()->where('form_name','receivedform')->pluck('content', 'key');

        $product_name = $this->getproductname();

        return view('admindashboard::recievedform', compact('formContents', 'product_name'));
    }

    public function updateShareInvoice(Request $request, $id)
    {
        $preference = dc_invoice_preferences::findOrFail($id);

        $oldValue = $preference->share_dc;
        $newValue = $request->input('share_dc') == 1 ? 1 : 0;

        $preference->share_dc = $newValue;
        $preference->save();

        // Only log if value changed
        if ($oldValue != $newValue) {
            $statusText = $newValue ? 'enabled' : 'disabled';
            $orderId = $preference->order_id;


            $logMessage = "Updated <b> $request->type  Order ID: $orderId</b><br>Share DC Invoice <b>$statusText</b>";

            \OrderLogActivity::OrderaddToLog($logMessage, $request->type, $orderId);
        }

        return response()->json(['success' => true]);
    }


    public function storeColums(Request $request)
    {
        $userId = Auth::id();
        $userName = Auth::user()->name;
        $type = $request->input('type'); // e.g. 'orders'
        $columns = $request->input('columns');

        \DB::table('column_hidden')->updateOrInsert(
            ['user_id' => $userId, 'type' => $type],
            ['column_selected' => json_encode($columns), 'updated_at' => now()]
        );

        \LogActivity::addToLog("$userName updated visible/hidden columns for '$type' table.", 'columns');

        return response()->json(['status' => 'success']);
    }


    public function resetColumns(Request $request)
    {
        $userId = auth()->id();
        $userName = auth()->user()->name;
        $type = $request->input('type');

        // Delete user's column preference for the given type
        DB::table('column_hidden')
          ->where('user_id', $userId)
          ->where('type', $type)
          ->delete();

        \LogActivity::addToLog("$userName reset column preferences for '$type' table.", 'columns');

        return response()->json(['status' => 'success']);
    }



    public function resetColumnsWidth(Request $request)
    {
        $userId = auth()->id();
        $userName = auth()->user()->name;
        $type = $request->input('type');

        DB::table('column_dashboard')
          ->where('user_id', $userId)
          ->where('type', $type)
          ->delete();

        \LogActivity::addToLog("$userName reset column width preferences for '$type' table.", 'columns');

        return response()->json(['status' => 'success']);
    }


}
