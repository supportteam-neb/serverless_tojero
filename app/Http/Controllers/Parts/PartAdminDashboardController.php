<?php namespace App\Http\Controllers\Parts;

use App\Helpers\EmailLogs;
use App\Helpers\NotificationMessageCenter;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Xero\XeroController;
use App\Models\Bankaccounts;
use App\Models\Branding;
use App\Models\dc_invoice_preferences;
use App\Models\User;
use Carbon\Carbon;
use GuzzleHttp\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Spatie\Permission\Traits\HasRoles;
use Spatie\Permission\Traits\HasPermissions;
use DataTables;
use App\Models\OrderLogActivity;
use Illuminate\Support\Str;
use PDF;
use File;
use XeroAPI\XeroPHP\Api\ProjectApi;
use XeroAPI\XeroPHP\Configuration;
use ZipArchive;
use App\Http\Controllers\EmailTemplatesController;
use App\Models\Status;


class PartAdminDashboardController extends Controller
{

    /**
     *
     */
    public function __construct()
    {
        $this->middleware('permission:parts-admin',
            ['only' => ['index', 'insert', 'edit', 'update', 'delete', 'create']]);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {


        $tier_id = Session::get('tier_id');
        $tiers = DB::connection('master')->table('tiers')->where('id', $tier_id)->get()->first();
        if (@$tiers->parts_management == "No") {
            abort(503, 'User does not have the right permissions.');

        }


        if (Auth::user()->hasRole('SuperAdmin') || Auth::user()->hasRole('master')) {
            $manufacturer = DB::table('part_manufacturer')->select('id', 'name')->get();
        } else {
            $authuser = Auth::user();
            $adminboats = $authuser->parts;
            $admindata = json_decode($adminboats, true) ?? []; // Decode JSON (or set empty array)
            $manufacturer = DB::table('part_manufacturer')->wherein('id', $admindata)->get();
        }


        $hidden_columns = DB::table('column_hidden')
                            ->select('column_selected')
                            ->where('user_id', Auth::id())
                            ->where('type', 'partsadmindashboard')
                            ->get()->first();


        $hidden_column = ($hidden_columns != "") ? $hidden_columns->column_selected : "";

        $add_column = array(15);
        if ($hidden_column != "") {

            $hidden_column = $hidden_column;

        } else {


            $add_column = implode(",", $add_column);
            $hidden_column = $add_column;
        }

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
            /*if ($type == 'SuperAdmin' or $type == 'Admin' or $type == 'admin' or $type == 'master') {
                continue;
            }*/

            if (Auth::user()->hasRole('SuperAdmin') || Auth::user()->hasRole('master')) {
                $usersdealer[] = $user;
            } else {
                if (isset($dealer_list) && is_array($dealer_list) && in_array($user->id, $dealer_list)) {
                    $usersdealer[] = $user;
                }
            }

        }
        $target = DB::table('column_dashboard')->select('id', 'user_id', 'data')->where('user_id',
            Auth::id())->where('type', 'partsadmindashboard')->first();

        if (isset($target) && !empty($target)) {

            $columnwidth = $target->data;

            /*   $columnwidth = [];
               foreach ($encode as $select) {
                   $columnwidth[] = [
                       'targets' => $select->targets,
                       'width'   => $select->width,
                   ];
               }*/


        } else {
            $columnwidth = [];
        }

        $carriers = DB::table('shipping_method')
                      ->select('carrier')
                      ->get();

        $partsStatuses = Status::where('type', 'parts')
            ->where('is_active', 1)
            ->orderBy('sort_order')
            ->pluck('label');

        return view('parts.admin-dashboard.index',
            compact('manufacturer', 'hidden_column', 'columnwidth', 'usersdealer', 'carriers','partsStatuses'));
    }


    public function Search(Request $request)
    {
        if ($request->ajax()) {


            $assigned_dealers = DB::table('users_dealer_mapping')
                                  ->select('dealers')
                                  ->where('user_id', Auth::id())
                                  ->first();

            $dealer_list = ($assigned_dealers && $assigned_dealers->dealers)
                ? json_decode($assigned_dealers->dealers, true)
                : [];

            $authUser = Auth::user();

            $query = DB::table('part_order')
                       ->leftJoin('users', 'part_order.user_id', '=', 'users.id')
                       ->leftJoin('shipping_method', 'part_order.req_ship_method', '=', 'shipping_method.id')
                // Join parts total
                       ->leftJoin(DB::raw('(SELECT part_id, SUM(price * qty) AS parts_total FROM part_order_option GROUP BY part_id) AS options_total'),
                    'part_order.order_id', '=', 'options_total.part_id')
                // Join custom parts total
                       ->leftJoin(DB::raw('(SELECT order_id, SUM(price * qty) AS custom_total FROM parts_custom GROUP BY order_id) AS customs_total'),
                    'part_order.order_id', '=', 'customs_total.order_id')
                // Join shipping cost total
                       ->leftJoin(DB::raw('(SELECT part_id, SUM(cost) AS shipping_total FROM part_shipping_cost GROUP BY part_id) AS shipping'),
                    'part_order.order_id', '=', 'shipping.part_id')
                // Join invoice
                       ->leftJoin(DB::raw('(SELECT order_id, exchange_rate, id AS invoice_id FROM part_invoice) AS invoice'),
                    'part_order.order_id', '=', 'invoice.order_id')
                // Join payments
                       ->leftJoin(DB::raw('(SELECT invoice_id, SUM(amount) AS paid FROM part_transactions GROUP BY invoice_id) AS paid_amounts'),
                    'invoice.invoice_id', '=', 'paid_amounts.invoice_id')
                // Join refunds
                       ->leftJoin(DB::raw('(SELECT invoice_id, SUM(amount) AS refunded FROM part_refund_transactions GROUP BY invoice_id) AS refunded_amounts'),
                    'invoice.invoice_id', '=', 'refunded_amounts.invoice_id')
                       ->select(
                           'part_order.*',
                           'users.email',
                           'shipping_method.carrier',
                           'users.parent_company',
                           DB::raw('COALESCE(options_total.parts_total, 0) + COALESCE(customs_total.custom_total, 0) + COALESCE(shipping.shipping_total, 0) AS total_amount'),
                           'invoice.exchange_rate',
                           DB::raw('COALESCE(paid_amounts.paid, 0) - COALESCE(refunded_amounts.refunded, 0) AS deposit_paid')
                       )->where('part_order.is_quote', 0)
                       ->orderBy('part_order.updated_at', 'DESC');

            if ( !$authUser->hasRole('SuperAdmin') && !$authUser->hasRole('master')) {
                $adminboats = $authUser->parts;
                $admindata = json_decode($adminboats, true) ?? [];
                $manufacturer = DB::table('part_manufacturer')
                                  ->whereIn('id', $admindata)
                                  ->pluck('name')
                                  ->toArray();

                $query->whereIn('part_order.user_id', $dealer_list)
                      ->whereIn('part_order.manufacturer_name', $manufacturer);
            }

            $data = $query->get();


            return Datatables::of($data)
                             ->addIndexColumn()
                             ->setRowId(function ($row) {

                                 $id = "ordertrans" . $row->order_id;

                                 return $id;
                             })
                             ->filter(function ($query) use ($request) {
                                 if ( !empty($request->get('search'))) {
                                     $query->orwhere('part_order.order_id', 'like', "%{$request->get('search')}%");
                                     $query->orwhere('part_order.dir_order', 'like', "%{$request->get('search')}%");
                                     $query->orwhere('part_order.year', 'like', "%{$request->get('search')}%");
                                     $query->orwhere('part_order.unique_id', 'like', "%{$request->get('search')}%");
                                     $query->orwhere('part_order.oem_unique_id', 'like', "%{$request->get('search')}%");
                                     $query->orwhere('part_order.last_submitted', 'like',
                                         "%{$request->get('search')}%");
                                     $query->orwhere('part_order.total', 'like', "%{$request->get('search')}%");
                                     $query->orwhere('users.email', 'like', "%{$request->get('search')}%");
                                 }

                             })
                             ->addColumn('status_color', function ($row) {
                                 $colorcodes = DB::table('statuses')->select('*')->where('label',
                                     $row->mfg_status)->where('type','parts')->first();
                                 if ($colorcodes) {
                                     return $colorcodes->color_code;
                                 } else {
                                     return "";
                                 }
                             })
                             ->editColumn('first_submitted', function ($row) {
                                 if (preg_match("/[1-9]/", $row->first_submitted) && strpos($row->first_submitted,
                                         '1970') === false) {
                                     return $row->first_submitted = date("Y-m-d", strtotime($row->first_submitted));
                                 }
                             })
                             ->editColumn('product', function ($row) {

                                 if ($row->year == "0") {
                                     $row->year = "";
                                 }
                                 $product = $row->manufacturer_name . " " . $row->year . " " . $row->model . " " . $row->unique_id;

                                 return $product;
                             })
                             ->editColumn('last_submitted', function ($row) {
                                 if (preg_match("/[1-9]/",
                                         $row->last_submitted) && strpos($row->last_submitted,
                                         '1970') === false) {
                                     return $row->last_submitted = date("Y-m-d", strtotime($row->last_submitted));
                                 }
                             })
                             ->addColumn('action', function ($row) {


                                 if ($row->delete_status == 1) {
                                     $partname = getPartName();
                                     $user = Auth::user();
                                     $btn = '';
                                     $btn .= '<a onclick="restore(' . $row->order_id . ');" id="" title="Restore ' . $partname . ' Order" href="javascript:;">
                                            <i title="Restore" class="fas fa-trash-restore"></i>
                                            </a>';
                                     if ($user->hasPermissionTo('boat-order-delete-superadmin')) {
                                         $btn .= '<a onclick="deletePartOrder(' . $row->order_id . ')" title="Delete ' . $partname . ' Order Permanently" href="javascript:;">
                                            <i class="fas fa-trash"></i>
                                           </a>';
                                     }

                                     return $btn;
                                 } else {
                                     $btn = '<a  title="Edit Order"  href="/part-admin-dashboard/' . $row->order_id . '/print?target=print"><i class="fas fa-print"></i></a><a title="Delete Order" href="javascript:;"><i title="Delete Order"  class="fas fa-trash" type="submit" value="Delete"
                                           id="delorder_' . $row->order_id . '"></i></a>';

                                     return $btn;
                                 }
                             })
                             ->addColumn('order_id', function ($row) {
                                 $btn2 = '<a  title="Edit Order"  href="/part-admin-dashboard/' . $row->order_id . '/edit">PO' . $row->order_id . '</a>';

                                 return $btn2;
                             })
                             ->editColumn('total', function ($row) {
                                 if ($row->exchange_rate > 0) {
                                     $aud_total = ($row->total_amount / $row->exchange_rate) * 1.1;

                                     return "A$" . number_format($aud_total, 2);
                                 }

                                 return "$" . number_format($row->total_amount, 2);
                             })
                             ->editColumn('fulfilled', function ($row) {
                                 if ($row->exchange_rate > 0) {
                                     $aud_total = ($row->total_amount / $row->exchange_rate) * 1.1;
                                     $aud_balance = $aud_total - $row->deposit_paid;

                                     return "A$" . number_format($aud_balance, 2);
                                 }
                                 $usd_balance = $row->total_amount - $row->deposit_paid;

                                 return "$" . number_format($usd_balance, 2);
                             })
                             ->addColumn('part_notes', function ($row) {

                                 $partnotes = DB::table('part_notes')->select('notes')->where('part_id',
                                     $row->order_id)->get()->toArray();

                                 $parttracking = DB::table('parts_tracking_id')->select('tracking_id')->where('order_id',
                                     $row->order_id)->where('type', 'part')->get()->toArray();

                                 $notes = "";
                                 if (count($partnotes) > 0) {

                                     foreach ($partnotes as $partnote) {

                                         $notes .= $partnote->notes . " ";
                                     }
                                 }

                                 if (count($parttracking) > 0) {

                                     foreach ($parttracking as $parttrack) {

                                         $notes .= $parttrack->tracking_id . " ";
                                     }
                                 }

                                 return $notes;

                             })->addColumn('part_description', function ($row) {

                    $partnames = DB::table('part_catalog_description')->select('part_catalog_description.part_description')->join('part_order_option',
                        'part_catalog_description.id', '=', 'part_order_option.part_option_id')
                                   ->where('part_order_option.part_id', $row->order_id)
                        //  ->whereIn('warranty_shipping_cost.created_by', $userids)
                                   ->get()->toArray();

                    $partcustoms = DB::table('parts_custom')->select('part_description')->where('order_id',
                        $row->order_id)->get()->toArray();

                    $parts = "";
                    if (count($partnames) > 0) {

                        foreach ($partnames as $partname) {

                            $parts .= $partname->part_description . " ";
                        }
                    }

                    if (count($partcustoms) > 0) {

                        foreach ($partcustoms as $partcustom) {

                            $parts .= $partcustom->part_description . " ";
                        }
                    }


                    return $parts;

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
                             ->rawColumns(['action', 'order_id', 'part_notes'])
                             ->make(true);
            //return json_encode($data);
            // return view('admindashboard::index');
        }
    }

    public function FilterSearch(Request $request)
    {


        if ($request->ajax()) {


            $assigned_dealers = DB::table('users_dealer_mapping')->select('*')->where('user_id', '=',
                Auth::id())->first();
            $dealer_list = json_decode(@$assigned_dealers->dealers);
            if ($dealer_list) {

            } else {
                $dealer_list = array();
            }
            if (Auth::user()->hasRole('SuperAdmin') || Auth::user()->hasRole('master')) {
                $data = DB::table('part_order')
                          ->leftJoin('users', 'part_order.user_id', '=', 'users.id')
                          ->leftJoin('shipping_method', function ($join) {
                              $join->on('part_order.req_ship_method', '=', 'shipping_method.id');

                          })
                          ->select('part_order.*', 'users.email', 'shipping_method.carrier')
                          ->where('part_order.delete_status', 0)
                          ->orderBy('part_order.updated_at', 'DESC');

            } else {

                $data = DB::table('part_order')
                          ->leftJoin('users', 'part_order.user_id', '=', 'users.id')
                          ->leftJoin('shipping_method', function ($join) {
                              $join->on('part_order.req_ship_method', '=', 'shipping_method.id');

                          })
                          ->select('part_order.*', 'users.email', 'shipping_method.carrier')
                          ->whereIn('part_order.user_id', $dealer_list)
                          ->where('part_order.delete_status', 0)
                          ->orderBy('part_order.updated_at', 'DESC');


            }


            return Datatables::of($data)
                             ->addIndexColumn()
                             ->setRowId(function ($row) {

                                 $id = "ordertrans" . $row->order_id;

                                 return $id;
                             })
                             ->filter(function ($query) use ($request) {

                                 if ($request->has('filter_mfgstatus')) {

                                     $query->where('part_order.mfg_status', 'like',
                                         "%{$request->get('filter_mfgstatus')}%");

                                 }
                                 if ($request->has('filter_mfg')) {

                                     $query->where('part_order.manufacturer_name', 'like',
                                         "%{$request->get('filter_mfg')}%");

                                 }
                                 if ($request->has('filter_ship')) {
                                     $query->where('shipping_method.carrier', 'like',
                                         "%{$request->get('filter_ship')}%");

                                 }
                                 if ($request->has('filter_user')) {
                                     $query->where('users.email', 'like',
                                         "%{$request->get('filter_user')}%");

                                 }

                             })
                             ->addColumn('status_color', function ($row) {
                                 $colorcodes = DB::table('statuses')->select('*')->where('label',
                                     $row->mfg_status)->where('type','parts')->first();

                                 if ($colorcodes) {

                                     return $colorcodes->code;
                                 } else {
                                     return "";
                                 }

                             })
                             ->editColumn('first_submitted', function ($row) {
                                 if (preg_match("/[1-9]/", $row->first_submitted) && strpos($row->first_submitted,
                                         '1970') === false) {
                                     return $row->first_submitted = date("Y-m-d", strtotime($row->first_submitted));
                                 }
                             })
                             ->editColumn('last_submitted', function ($row) {
                                 if (preg_match("/[1-9]/",
                                         $row->last_submitted) && strpos($row->last_submitted,
                                         '1970') === false) {
                                     return $row->last_submitted = date("Y-m-d", strtotime($row->last_submitted));
                                 }
                             })
                             ->editColumn('product', function ($row) {
                                 if ($row->year == "0") {
                                     $row->year = "";
                                 }
                                 $product = $row->manufacturer_name . " " . $row->year . " " . $row->model . " " . $row->unique_id;

                                 return $product;
                             })
                             ->addColumn('action', function ($row) {

                                 $btn = '<a  title="Edit Order"  href="/part-admin-dashboard/' . $row->order_id . '/print?target=print"><i class="fas fa-print"></i></a><a title="Delete Order" href="#"><i title="Delete Order" class="fas fa-trash" type="submit" value="Delete"
                                           id="delorder_' . $row->order_id . '"></i></a>';

                                 return $btn;
                             })
                             ->addColumn('order_id', function ($row) {

                                 $btn2 = '<a  title="Edit Order"  href="/part-admin-dashboard/' . $row->order_id . '/edit">PO' . $row->order_id . '</a>';

                                 return $btn2;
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

            $assigned_dealers = DB::table('users_dealer_mapping')->select('*')->where('user_id', '=',
                Auth::id())->first();
            $dealer_list = json_decode(@$assigned_dealers->dealers);
            if ($dealer_list) {

            } else {
                $dealer_list = array();
            }
            if (Auth::user()->hasRole('SuperAdmin') || Auth::user()->hasRole('master')) {

                $data = DB::table('part_order')
                          ->leftJoin('users', 'part_order.user_id', '=', 'users.id')
                          ->leftJoin('shipping_method', function ($join) {
                              $join->on('part_order.req_ship_method', '=', 'shipping_method.id');

                          })
                          ->select('part_order.*', 'users.email', 'shipping_method.carrier', 'users.parent_company')
                          ->where('part_order.delete_status', 1)
                          ->orderBy('part_order.updated_at', 'DESC');
            } else {
                $authuser = Auth::user();
                $adminboats = $authuser->parts;
                $admindata = json_decode($adminboats, true) ?? []; // Decode JSON (or set empty array)
                $manufacturer = DB::table('part_manufacturer')->wherein('id', $admindata)->pluck('name')->all();

                $data = DB::table('part_order')
                          ->leftJoin('users', 'part_order.user_id', '=', 'users.id')
                          ->leftJoin('shipping_method', function ($join) {
                              $join->on('part_order.req_ship_method', '=', 'shipping_method.id');

                          })
                          ->select('part_order.*', 'users.email', 'shipping_method.carrier', 'users.parent_company')
                          ->whereIn('part_order.user_id', $dealer_list)
                          ->whereIn('part_order.manufacturer_name', $manufacturer)
                          ->where('part_order.delete_status', 1)
                          ->orderBy('part_order.updated_at', 'DESC');
            }


            return Datatables::of($data)
                             ->addIndexColumn()
                             ->setRowId(function ($row) {

                                 $id = "ordertrans" . $row->order_id;

                                 return $id;
                             })
                             ->filter(function ($query) use ($request) {


                                 if ( !empty($request->get('search'))) {
                                     $query->orwhere('part_order.order_id', 'like', "%{$request->get('search')}%");
                                     $query->orwhere('part_order.dir_order', 'like', "%{$request->get('search')}%");
                                     $query->orwhere('part_order.year', 'like', "%{$request->get('search')}%");
                                     $query->orwhere('part_order.unique_id', 'like', "%{$request->get('search')}%");
                                     $query->orwhere('part_order.oem_unique_id', 'like', "%{$request->get('search')}%");
                                     $query->orwhere('part_order.last_submitted', 'like',
                                         "%{$request->get('search')}%");
                                     $query->orwhere('part_order.total', 'like', "%{$request->get('search')}%");
                                     $query->orwhere('users.email', 'like', "%{$request->get('search')}%");


                                 }

                             })
                             ->addColumn('status_color', function ($row) {
                                 $colorcodes = DB::table('statuses')->select('*')->where('label',
                                     $row->mfg_status)->where('type','parts')->first();

                                 if ($colorcodes) {

                                     return $colorcodes->code;
                                 } else {
                                     return "";
                                 }

                             })
                             ->editColumn('first_submitted', function ($row) {
                                 if (preg_match("/[1-9]/", $row->first_submitted) && strpos($row->first_submitted,
                                         '1970') === false) {
                                     return $row->first_submitted = date("Y-m-d", strtotime($row->first_submitted));
                                 }
                             })
                             ->editColumn('product', function ($row) {

                                 if ($row->year == "0") {
                                     $row->year = "";
                                 }
                                 $product = $row->manufacturer_name . " " . $row->year . " " . $row->model . " " . $row->unique_id;

                                 return $product;
                             })
                             ->editColumn('last_submitted', function ($row) {
                                 if (preg_match("/[1-9]/",
                                         $row->last_submitted) && strpos($row->last_submitted,
                                         '1970') === false) {
                                     return $row->last_submitted = date("Y-m-d", strtotime($row->last_submitted));
                                 }
                             })
                             ->addColumn('action', function ($row) {
                                 $user = Auth::user();
                                 $btn = '';
                                 $partname = getPartName();
                                 $btn .= '<a onclick="restore(' . $row->order_id . ');" id="" title="Restore ' . $partname . ' Order" href="javascript:;">
                                            <i title="Restore" class="fas fa-trash-restore"></i>
                                            </a>';
                                 if ($user->hasPermissionTo('boat-order-delete-superadmin')) {
                                     $btn .= '<a onclick="deletePartOrder(' . $row->order_id . ')" title="Delete ' . $partname . ' Order Permanently" href="#">
                                            <i class="fas fa-trash"></i>
                                           </a>';
                                 }

                                 return $btn;
                             })
                             ->addColumn('order_id', function ($row) {

                                 $btn2 = '<a  title="Edit Order"  href="/part-admin-dashboard/' . $row->order_id . '/edit">PO' . $row->order_id . '</a>';

                                 return $btn2;
                             })->addColumn('part_notes', function ($row) {

                    $partnotes = DB::table('part_notes')->select('notes')->where('part_id',
                        $row->order_id)->get()->toArray();

                    $parttracking = DB::table('parts_tracking_id')->select('tracking_id')->where('order_id',
                        $row->order_id)->where('type', 'part')->get()->toArray();

                    $notes = "";
                    if (count($partnotes) > 0) {

                        foreach ($partnotes as $partnote) {

                            $notes .= $partnote->notes . " ";
                        }
                    }

                    if (count($parttracking) > 0) {

                        foreach ($parttracking as $parttrack) {

                            $notes .= $parttrack->tracking_id . " ";
                        }
                    }

                    return $notes;

                })->addColumn('part_description', function ($row) {

                    $partnames = DB::table('part_catalog_description')->select('part_catalog_description.part_description')->join('part_order_option',
                        'part_catalog_description.id', '=', 'part_order_option.part_option_id')
                                   ->where('part_order_option.part_id', $row->order_id)
                        //  ->whereIn('warranty_shipping_cost.created_by', $userids)
                                   ->get()->toArray();

                    $partcustoms = DB::table('parts_custom')->select('part_description')->where('order_id',
                        $row->order_id)->get()->toArray();

                    $parts = "";
                    if (count($partnames) > 0) {

                        foreach ($partnames as $partname) {

                            $parts .= $partname->part_description . " ";
                        }
                    }

                    if (count($partcustoms) > 0) {

                        foreach ($partcustoms as $partcustom) {

                            $parts .= $partcustom->part_description . " ";
                        }
                    }


                    return $parts;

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

        }
    }

    public function DeleteOrder(Request $request)
    {

        if ($request->ajax()) {
            $input = $request->all();

            $tid = $input[ 'data' ];
            $tids = explode("_", $tid);
            $transactionid = $tids[ 1 ];
            $partname = getPartName();
            $name = Auth::user()->name;
            $log = $name . " Deleted <b>$partname Order ID: " . $transactionid . "</b>";

            $dcid = DB::table('part_order')
                      ->where('order_id', $transactionid)
                      ->first()
                ->order_id;

            \OrderLogActivity::OrderaddToLog($log, $type = 'part', $transactionid, $dcid);


            DB::update('update part_order set delete_status=?,updated_at=? where order_id = ?',
                [
                    1,
                    Carbon::now(),
                    $transactionid
                ]);
        }

        return response()->json($request);

    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {


        $tier_id = Session::get('tier_id');
        $tiers = DB::connection('master')->table('tiers')->where('id', $tier_id)->get()->first();
        if (@$tiers->parts_management == "No") {
            abort(503, 'User does not have the right permissions.');

        }

        $user = DB::table('users')->select('id', 'parts')->where('id', Auth::id())->first();
        if ($user->parts != null) {
            $parts = json_decode($user->parts);
            $manufacturer = DB::table('part_manufacturer')->select('id', 'name')->whereIn('id', $parts)->get();

            $allUsers = User::with('roles')->select('id', 'name', 'email')
                            ->where('id', '!=', Auth::id())->where('delete_status', '=', 0)
                            ->get();
            $dealers = [];
            foreach ($allUsers as $user) {
                $type = @$user[ 'roles' ][ 0 ][ 'name' ];


                if ($type == 'SuperAdmin' or $type == 'Admin' or $type == 'admin' or $type == 'master') {
                    continue;
                } else {
                    if (isset($dealer_list) && is_array($dealer_list) && in_array($user->id, $dealer_list)) {
                        $dealers[] = $user;
                    } else {

                        $dealers[] = $user;
                    }
                }

            }

            return view('parts.admin-dashboard.create',
                ['manufacturer' => $manufacturer, 'partsearching' => $manufacturer, 'dealers' => $dealers]);
        } else {
            abort(403, 'You do not have any rights to access parts');
        }

    }

    public function apiUpdateTable(Request $request, string $mfgPart, int $manufacturerId, int $dealerId)
    {
        $user = \App\Models\User::find($dealerId);

        if ( !$user) {
            return response('Invalid user', 404);
        }

        // Calculate price based on permission
        $subTotalColumn = $user->hasPermissionTo('part-msrp-price')
            ? 'part_catalog_description.msrp * part_catalog_description.qty as sub_total'
            : 'part_catalog_description.dealer_price * part_catalog_description.qty as sub_total';

        // Fetch part with joins
        $part = DB::table('part_catalog_description')
                  ->leftJoin('part_catalog_images', 'part_catalog_description.id', '=', 'part_catalog_images.option_id')
                  ->leftJoin('model_image_links', 'part_catalog_description.id', '=', 'model_image_links.option_id')
                  ->select([
                      'part_catalog_description.id',
                      'part_catalog_description.manufacturer_id',
                      'part_catalog_description.dc_part_id',
                      'part_catalog_description.mfg_part',
                      'part_catalog_description.part_description',
                      'part_catalog_description.superseded',
                      'part_catalog_description.note',
                      'part_catalog_description.uom',
                      'part_catalog_description.qty',
                      'part_catalog_description.dealer_price',
                      'part_catalog_description.msrp',
                      'part_catalog_description.back_ordered',
                      DB::raw('part_catalog_images.filename as catalog_image'),
                      DB::raw('model_image_links.image_url as model_image'),
                  ])
                  ->selectRaw($subTotalColumn)
                  ->where('part_catalog_description.id', $mfgPart)
                  ->first();

        if ( !$part) {
            $partname = getPartName();

            return response('Invalid ' . $partname . ' Value', 422);
        }

        // Initialize final prices
        $finalDealerPrice = $part->dealer_price;
        $finalRetailPrice = $part->msrp;

        $dealerPercentage = $user->part_dealer_percentage ?? [];
        $retailPercentage = $user->part_retail_percentage ?? [];

        if (isset($dealerPercentage[ $part->manufacturer_id ])) {
            $extra = ($dealerPercentage[ $part->manufacturer_id ] / 100) * $part->dealer_price;
            $finalDealerPrice += $extra;
        }

        if (isset($retailPercentage[ $part->manufacturer_id ])) {
            $extraRetail = ($retailPercentage[ $part->manufacturer_id ] / 100) * $part->msrp;
            $finalRetailPrice += $extraRetail;
        }

        // Choose image preference
        $finalImage = $part->catalog_image ?? $part->model_image;

        $responseData = [
            'id'               => $part->id,
            'manufacturer_id'  => $part->manufacturer_id,
            'dc_part_id'       => $part->dc_part_id,
            'mfg_part'         => $part->mfg_part,
            'part_description' => $part->part_description,
            'superseded'       => $part->superseded,
            'note'             => $part->note,
            'uom'              => $part->uom,
            'qty'              => $part->qty,
            'dealer_price'     => round($finalDealerPrice, 2),
            'retail_price'     => round($finalRetailPrice, 2),
            'image'            => $finalImage,
            'back_ordered'     => $part->back_ordered,
        ];

        return ['data' => $responseData];
    }


    public function apiSaveForLater(Request $request)
    {


        $input = $request->all();

        $dealerId = $input[ 'dealer_id' ];
        $user = \App\Models\User::find($dealerId);
        $ajaxData = $request->data;
        $splice = array_splice($ajaxData, 1);

        if (empty($splice)) {
            return false;
        }

        $item = [];
        foreach ($splice as $value) {
            $item[] = $value[ 'id' ];
        }

        $partOrder = [
            'user_id'           => $dealerId,
            'manufacturer_id'   => $request->manufacturer_id,
            'manufacturer_name' => $request->manufacturer_name,
            'dir_order'         => $request->dir_order,
            'unique_id'         => $request->hull_id,
            'year'              => $request->year,
            'model'             => $request->model,
            'first_submitted'   => $request->first_submitted,
            'last_submitted'    => $request->last_submitted,
            'shipping'          => (int)$request->shipping_locations,
            'req_ship_method'   => (int)$request->shipping_locations == 0 ? 33 : (int)$request->shipping_locations,
            'data'              => json_encode($item),
            'description'       => '',
            'mfg_status'        => 'Drafted',
            'status'            => false,
            'delete_status'     => false,
            'total'             => $request->final_amount,
            'fulfilled'         => $request->final_amount,
            'created_at'        => date('Y-m-d H:i:s'),
            'updated_at'        => date('Y-m-d H:i:s'),
        ];

        $createPart = DB::table('part_order')->insertGetId($partOrder);

        //update description
        $updateDescription = DB::table('part_order')->where('order_id', $createPart)
                               ->update(['description' => 'Order ' . $createPart]);

        $invoicedata = [
            'id'         => $createPart,
            'order_id'   => $createPart,
            'user_id'    => $dealerId,
            'amount'     => $request->final_amount,
            'due_at'     => date('Y-m-d H:i:s'),
            'paid_at'    => date('Y-m-d H:i:s'),
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ];
       // $invoiceid = DB::table('part_invoice')->insertGetId($invoicedata);
        $invoiceid = $createPart;
        $partOrder = [];


        $manufacturer_id = $request->manufacturer_id;
        $year_id = $request->year_id;
        $model_id = $request->model_id;

        if ($year_id == "" && $request->year != "") {
            $year = $request->year;


            $year_id = DB::table('part_years')
                         ->where('manufacture_id', $manufacturer_id)
                         ->where('year', 'LIKE', "%$year%")
                         ->first()
                ->id;
        }
        if ($model_id == "" && $request->model != "") {
            $model = $request->model;
            $model_id = DB::table('part_models')
                          ->where('manufacture_id', $manufacturer_id)
                          ->where('year_id', $year_id)
                          ->where('name', 'LIKE', "%$model%")
                          ->first()
                ->id;
        }


        $logs = [];
        foreach ($splice as $value) {
            $manufacturerId = (int)$request->manufacturer_id;
            $mfgPart = $value[ 'mfg_part' ];;
            $partDescription = $value[ 'desc' ];
            $qty = (int)$value[ 'qty' ];
            $qtyShip = '';
            $uom = $value[ 'uom' ];
            $note = $value[ 'note' ];
            $part_option_id = $value[ 'id' ];
            $dealer_price = (double)$value[ 'dealer_price' ];
            $retail_price = (double)$value[ 'retail_price' ];
            $shipping = $value[ 'shipping' ];
            $inv = $value[ 'inv' ];
            $created = date('Y-m-d H:i:s');
            $updated = date('Y-m-d H:i:s');
            if ($year_id == "") {
                $year_id = null;
            }
            if ($model_id == "") {
                $model_id = null;
            }


            /*  DB::insert("INSERT INTO `part_order_option` (`part_id`, `user_id`, `manufacturer_id`,`year_id`,`model_id`, `mfg_part`, `part_description`,`qty`, `qty_ship`, `uom`, `note`, `price`, `shipping`, `inv`, `created_at`, `updated_at` )
                                      VALUES($createPart, $user, $request->manufacturer_id,$year_id,$model_id, '$mfgPart', '$partDescription', $qty, '$qtyShip', '$uom','$note', $price, '', '', '$created', '$updated')");*/

            DB::insert("INSERT INTO `part_order_option` (`part_id`, `user_id`, `manufacturer_id`,`year_id`,`model_id`, `part_option_id`,`qty`, `qty_ship`, `price`,`retail_price`, `shipping`, `inv`, `created_at`, `updated_at` ) VALUES($createPart, $dealerId, $request->manufacturer_id,'$year_id','$model_id',$part_option_id, $qty,'$qtyShip', $dealer_price,$retail_price, '', '', '$created', '$updated')");
            $logs[] = [
                'description'  => $partDescription,
                'mfg_part'     => $mfgPart,
                'qty'          => $qty,
                'uom'          => $uom,
                'mfg_comments' => $note,
                'price'        => $dealer_price,
                'retail_price' => $retail_price,
                'sub_total'    => $dealer_price * $qty,
            ];
        }
        $partname = getPartName();
        $log = Auth::user()->name . " created <b>$partname Order ID: <b>$createPart</b></b><br>
                    Hull SN: <b>$request->hull_id</b><br>
                    Brand Name: <b>$request->manufacturer_name</b><br>
                    Year: <b>$request->year</b><br>
                    Model Name: <b>$request->model</b><br>";

        foreach ($logs as $set) {
            $log .= '<hr>Description: <strong>' . $set[ 'description' ] . '</strong><br>Mfg Part: <strong>' . $set[ 'mfg_part' ] . '</strong><br>Quantity: <strong>' . $set[ 'qty' ] .
                '</strong><br>UOM: <strong>' . $set[ 'uom' ] . '</strong><br>Mfg Comment: <strong>' . $set[ 'mfg_comments' ] . '</strong><br>
                Price: <strong>$' . $set[ 'price' ] . '</strong> | Sub-Total <strong>$' . $set[ 'sub_total' ] . '</strong><hr>';
        }


        \OrderLogActivity::OrderaddToLog($log, $type = 'part', $createPart);
        NotificationMessageCenter::adminNotification($user, $createPart, 'part', $log, '#profile');
        $queryForEmail = DB::table('part_order')->select('manufacturer_name', 'year', 'model', 'status')
                           ->where('order_id', $createPart)->first();

        if ($queryForEmail->status == 1) {
            $emailQuery = DB::table('email_preferences_admin')->select('email')
                            ->where(['type' => 'part'])->get()->toArray();
            $email = [];
            foreach ($emailQuery as $value) {
                $email[] = trim($value->email);
            }
            $partname = getPartName();
            $send = [
                'email'    => $email,
                'order_id' => $createPart,
                'subject'  => env('APP_NAME') . " - New $partname Order Notification",
                'content'  => [
                    'user_name' => ucfirst($user->name),
                    'brand'     => $queryForEmail->manufacturer_name,
                    'year'      => $queryForEmail->year,
                    'model'     => $queryForEmail->model,
                ],
            ];
            try {
                EmailTemplatesController::sendEmail($send, "create_part_order", "admin");
            } catch (\Exception $e) {
            }


            /*  Mail::send('mail.part_create_mail', $send, function ($message) use ($send) {
                  $message->to($send[ 'email' ])->subject($send[ 'subject' ]);
              });*/
        }

        return $createPart;

    }

    /**
     * It will permanently save the record to the database
     *
     * @param Request $request
     * @return bool
     */
    public function apiSave(Request $request)
    {
        $input = $request->all();

        $dealerId = $input[ 'dealer_id' ];
        $user = \App\Models\User::find($dealerId);
        $name = Auth::user()->name;

        $ajaxData = $request->data;
        $splice = array_splice($ajaxData, 1);

        if (empty($splice)) {
            return false;
        }

        $item = [];
        foreach ($splice as $value) {
            $item[] = $value[ 'id' ];
        }

        $partOrder = [
            'user_id'           => $dealerId,
            'manufacturer_id'   => $request->manufacturer_id,
            'manufacturer_name' => $request->manufacturer_name,
            'dir_order'         => $request->dir_order,
            'unique_id'         => $request->hull_id,
            'year'              => $request->year,
            'model'             => $request->model,
            'first_submitted'   => $request->first_submitted,
            'last_submitted'    => $request->last_submitted,
            'shipping'          => (int)$request->shipping_locations,
            'req_ship_method'   => (int)$request->shipping_locations == 0 ? 33 : (int)$request->shipping_locations,
            'data'              => json_encode($item),
            'description'       => '',
            'mfg_status'        => 'Submitted',
            'status'            => true,
            'delete_status'     => false,
            'total'             => $request->final_amount,
            'fulfilled'         => $request->final_amount,
            'created_at'        => date('Y-m-d H:i:s'),
            'updated_at'        => date('Y-m-d H:i:s'),
        ];
        $createPart = DB::table('part_order')->insertGetId($partOrder);

        $updateDescription = DB::table('part_order')->where('order_id', $createPart)
                               ->update(['description' => 'Order ' . $createPart]);

        $invoicedata = [
            'id'         => $createPart,
            'order_id'   => $createPart,
            'user_id'    => $dealerId,
            'amount'     => $request->final_amount,
            'due_at'     => date('Y-m-d H:i:s'),
            'paid_at'    => date('Y-m-d H:i:s'),
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ];
       // $invoiceid = DB::table('part_invoice')->insertGetId($invoicedata);
        $invoiceid = $createPart;

        $manufacturer_id = $request->manufacturer_id;
        $year_id = $request->year_id;
        $model_id = $request->model_id;

        if ($year_id == "" && $model_id == "" && $request->year != 'Select Year') {
            $year = $request->year;
            $model = $request->model;
            if ($year != null) {
                $year_id = DB::table('part_years')
                             ->where('manufacture_id', $manufacturer_id)
                             ->where('year', 'LIKE', "%$year%")
                             ->first()
                    ->id;
            }
            if ($model != null) {
                $model_id = DB::table('part_models')
                              ->where('manufacture_id', $manufacturer_id)
                              ->where('year_id', $year_id)
                              ->where('name', 'LIKE', "%$model%")
                              ->first()
                    ->id;
            }
        }

        $partOrder = [];
        $logs = [];
        foreach ($splice as $value) {
            $manufacturerId = (int)$request->manufacturer_id;
            $mfgPart = $value[ 'mfg_part' ];;
            $partDescription = $value[ 'desc' ];
            $qty = (int)$value[ 'qty' ];
            $qtyShip = '';
            $uom = $value[ 'uom' ];
            $note = $value[ 'note' ];
            $dealer_price = (double)$value[ 'dealer_price' ];
            $retail_price = (double)$value[ 'retail_price' ];
            $shipping = $value[ 'shipping' ];
            $inv = $value[ 'inv' ];
            $part_option_id = $value[ 'id' ];
            $created = date('Y-m-d H:i:s');
            $updated = date('Y-m-d H:i:s');
            if ($year_id == null) {
                $year_id = 'null';
            }
            if ($model_id == null) {
                $model_id = 'null';
            }
            /*   DB::insert("INSERT INTO `part_order_option` (`part_id`, `user_id`, `manufacturer_id`, `mfg_part`, `part_description`,
                                                       `qty`, `qty_ship`, `uom`, `note`, `price`, `shipping`, `inv`, `created_at`, `updated_at` )
                                       VALUES($createPart, $user, $request->manufacturer_id, '$mfgPart', '$partDescription', $qty, '$qtyShip', '$uom',
                                         \"$note\", $price, '', '', '$created', '$updated')");*/

            DB::insert("INSERT INTO `part_order_option` (`part_id`, `user_id`, `manufacturer_id`,`year_id`,`model_id`, `part_option_id`,`qty`, `qty_ship`, `price`,`retail_price`, `shipping`, `inv`, `created_at`, `updated_at` )
                                    VALUES($createPart, $dealerId, $request->manufacturer_id,'$year_id','$model_id',$part_option_id, $qty,'$qtyShip', $dealer_price,$retail_price, '', '', '$created', '$updated')");
            $logs[] = [
                'description'  => $partDescription,
                'mfg_part'     => $mfgPart,
                'qty'          => $qty,
                'uom'          => $uom,
                'mfg_comments' => $note,
                'price'        => $dealer_price,
                'retail_price' => $retail_price,
                'sub_total'    => $dealer_price * $qty,
            ];
        }
        $partname = getPartName();
        $log = "$name created <b>$partname Order ID: <b>$createPart</b></b><br>
                    Hull SN: <b>$request->hull_id</b><br>
                    Brand Name: <b>$request->manufacturer_name</b><br>
                    Year: <b>$request->year</b><br>
                    Model Name: <b>$request->model</b><br>";

        $dlog = "<b>$partname Order ID: <b>$createPart</b></b><br>
                    Hull SN: <b>$request->hull_id</b><br>
                    Brand Name: <b>$request->manufacturer_name</b><br>
                    Year: <b>$request->year</b><br>
                    Model Name: <b>$request->model</b><br>";
        foreach ($logs as $set) {
            $log .= '<hr>Description: <strong>' . $set[ 'description' ] . '</strong><br>Mfg Part: <strong>' . $set[ 'mfg_part' ] . '</strong><br>Quantity: <strong>' . $set[ 'qty' ] .
                '</strong><br>UOM: <strong>' . $set[ 'uom' ] . '</strong><br>Mfg Comment: <strong>' . $set[ 'mfg_comments' ] . '</strong><br>
                Price: <strong>$' . $set[ 'price' ] . '</strong> | Sub-Total <strong>$' . $set[ 'sub_total' ] . '</strong><hr>';
        }

        \OrderLogActivity::OrderaddToLog($log, $type = 'part', $createPart);
        NotificationMessageCenter::adminNotification($user, $createPart, 'part', $log, '#profile');
        NotificationMessageCenter::userNotification($user, $createPart, 'part', $dlog);
        //Mail
        $queryForEmail = DB::table('part_order')->select('manufacturer_name', 'year', 'model', 'status')
                           ->where('order_id', $createPart)->first();

        if ($queryForEmail->status == 1) {
            $emailQuery = DB::table('email_preferences_admin')->select('email')
                            ->where(['type' => 'part'])->get()->toArray();
            $email = [];
            foreach ($emailQuery as $value) {
                $email[] = trim($value->email);
            }
            $partname = getPartName();
            $send = [
                'email'    => $email,
                'order_id' => $createPart,
                'subject'  => env('APP_NAME') . " - New $partname Order Notification",
                'content'  => [
                    'user_name' => ucfirst($user->name),
                    'brand'     => $queryForEmail->manufacturer_name,
                    'year'      => $queryForEmail->year,
                    'model'     => $queryForEmail->model,
                ],
            ];

            try {
                EmailTemplatesController::sendEmail($send, "create_part_order", "admin");
            } catch (\Exception $e) {
            }


            /* Mail::send('mail.part_create_mail', $send, function ($message) use ($send) {
                 $message->to($send[ 'email' ])->subject($send[ 'subject' ]);
             });*/
        }

        return true;
    }


    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {

        $tier_id = Session::get('tier_id');
        $tiers = DB::connection('master')->table('tiers')->where('id', $tier_id)->get()->first();
        if (@$tiers->parts_management == "No") {
            abort(503, 'User does not have the right permissions.');

        }
        $orders = DB::table('part_order')
                    ->join('users', 'part_order.user_id', '=', 'users.id')
                    ->select('part_order.*', 'users.email', 'users.name', 'users.id as userid')
                    ->where('part_order.order_id', $id)->get();


        $manufacturer = DB::table('part_manufacturer')->select('id', 'name')->get();
        $user_id = $orders[ 0 ]->user_id;

        $assigned_dealers = DB::table('users_dealer_mapping')->select('*')->where('user_id', '=', Auth::id())->first();
        $dealer_list = json_decode(@$assigned_dealers->dealers);
        if ($dealer_list) {

        } else {
            $dealer_list = array();
        }
        if (Auth::user()->hasRole('SuperAdmin') || Auth::user()->hasRole('master')) {

            //DO Nothing
        } else {

            $authuser = Auth::user();
            $adminboats = $authuser->parts;
            $admindata = json_decode($adminboats, true) ?? []; // Decode JSON (or set empty array)
            $boatsname = DB::table('part_manufacturer')->wherein('id', $admindata)->pluck('name')->all();
            if (isset($boatsname) and in_array($orders[ 0 ]->manufacturer_name, $boatsname)) {
                //DO Nothing
            } else {
                abort(403);
            }

            if (isset($dealer_list) && is_array($dealer_list) && in_array($user_id, $dealer_list)) {

            } else {
                abort(403);
            }
        }

        $permisson = DB::select("SELECT R.name AS RoleName ,P.id As PermissionID, P.name AS PermissionName FROM model_has_roles ur
                                            INNER JOIN roles R on ur.role_id = R.id
                                            INNER JOIN role_has_permissions rp on R.id = rp.role_id
                                            INNER JOIN permissions P on rp.Permission_id = P.id
                                            WHERE ur.model_id = $user_id and (P.name = 'part-msrp-price' or P.name = 'part-dealer-price')");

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
                        ->where('part_order_option.part_id', $id)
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
                         ->where('order_id', $id)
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

        $year_id = @$partOption[ 0 ]->year_id;

        $model_id = @$partOption[ 0 ]->model_id;


        $year_name = DB::table('part_years')
                       ->where('id', $year_id)
                       ->first();
        if (@$year_name->year == null) {
            $year_name = null;
        }
        $model_name = DB::table('part_models')
                        ->where('year_id', $year_id)
                        ->where('id', $model_id)
                        ->first();
        if (@$model_name->name == null) {
            $model_name = null;
        }


        $year_model[ 'year_id' ] = $year_id;
        if (@$year_model[ 'year_name' ] == null) {
            $year_model[ 'year_name' ] = null;
        } else {
            $year_model[ 'year_name' ];
        }

        if (@$year_model[ 'model_id' ] == null) {
            $year_model[ 'model_id' ] = null;
        } else {
            $year_model[ 'model_id' ];
        }
        if (@$year_model[ 'model_name' ] == null) {
            $year_model[ 'model_name' ] = null;
        } else {
            $year_model[ 'model_name' ];
        }

        $data = json_decode($orders[ 0 ]->data, true);


        $user = DB::table('users')
                  ->select('percentage', 'name')
                  ->where('id', $user_id)
                  ->get()->first();
        $clientname = $user->name;

        $invoice = DB::table('part_invoice')
                     ->select('*')
                     ->where('order_id', $id)
                     ->get()->first();

        $shipping_costs = DB::table('part_shipping_cost')->select('part_shipping_cost.*',
            'users.name')->join('users', 'part_shipping_cost.created_by', '=', 'users.id')
                            ->where('part_shipping_cost.part_id', $id)
            //  ->whereIn('warranty_shipping_cost.created_by', $userids)
                            ->get()->toArray();

        $total_shipping_cost = 0;
        if (count($shipping_costs) > 0) {


            foreach ($shipping_costs as $shipping_cost) {

                $total_shipping_cost = $total_shipping_cost + $shipping_cost->cost;
            }
        }

        $total_amount = $total_parts + $total_shipping_cost;
        $aud_diposit = 0;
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
            //   $balance_amount = $orders[ 0 ]->fulfilled;
        } else {

            $balance_amount = $total_amount;
            $transactions = array();
            $refundtransactions = array();

        }

        $deposit = $total_amount - $balance_amount;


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
        //dump($id);
        //dd($user_id);


        if ($orders[ 0 ]->shipping == 0) {
            $shipping = DB::table('users')
                          ->select('users.id', 'users.name as shipping_name', 'address', 'countries.name as ci',
                              'state', 'city', 'zip', 'phone')
                          ->join('countries', 'countries.id', '=', 'users.country')
                          ->where(['users.id' => $parentid])->first();
        } else {

            $shipping = DB::table('users_shipping_address')
                          ->select('users_shipping_address.id', 'user_id', 'shipping_name', 'address',
                              'city', 'state',
                              'countries.name as ct', 'users_shipping_address.method',
                              'zip', 'phone', 'carrier', 'comment', 'default')
                          ->join('countries', 'countries.id', '=', 'users_shipping_address.country')
                          ->join('shipping_method', 'shipping_method.id', '=',
                              'users_shipping_address.method')
                          ->where([
                              //    'users_shipping_address.user_id' => $parentid,
                              'users_shipping_address.id' => $orders[ 0 ]->shipping
                          ])->first();

        }


        $billing = DB::table('users')
                     ->select('users.id', 'users.name as shipping_name', 'address', 'countries.name as country',
                         'state', 'city', 'zip', 'phone')
                     ->join('countries', 'countries.id', '=', 'users.country')
                     ->where(['users.id' => $parentid])->first();

        $orderLogs = DB::table('order_log_activities')
                       ->select('id', 'subject', 'url', 'method', 'ip', 'agent', 'user_id', 'order_id', 'dc_id', 'type',
                           'created_at')
                       ->where(['order_id' => $id, 'type' => 'part'])->orderBy('id', 'desc')->get();


        $years = DB::table('part_years')->where("manufacture_id", $orders[ 0 ]->manufacturer_id)
            //->toSql();
                   ->get(["year", "id"]);


        $userparts = DB::table('users')->select('id', 'parts')->where('id', $user_id)->first();
        if ($userparts->parts != null) {
            $partsarray = json_decode($userparts->parts);
            $user_parts = DB::table('part_manufacturer')->select('id', 'name')->whereIn('id', $partsarray)->get();

        }
        $notes = DB::table('part_notes')->select('part_notes.*', 'users.name')->join('users',
            'part_notes.created_from', '=', 'users.id')
                   ->where('part_notes.part_id', $id)
            //  ->whereIn('warranty_notes.created_from', $userids)
                   ->get()->toArray();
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

        $creditaddedusd = DB::table('part_transactions')
                            ->where('part_transactions.payment_method', 'add')
                            ->where('part_transactions.currency', 'usd')
                            ->whereIn('part_transactions.user_id', $userids)
                            ->sum('part_transactions.amount');

        $creditaddedaud = DB::table('part_transactions')
                            ->where('part_transactions.payment_method', 'add')
                            ->where('part_transactions.currency', 'aud')
                            ->whereIn('part_transactions.user_id', $userids)
                            ->sum('part_transactions.amount');

        $creditremoveusd = DB::table('part_refund_transactions')
                             ->where('part_refund_transactions.refund_type', 'remove')
                             ->where('part_refund_transactions.currency', 'usd')
                             ->whereIn('part_refund_transactions.user_id', $userids)
                             ->sum('part_refund_transactions.amount');

        $creditremoveaud = DB::table('part_refund_transactions')
                             ->where('part_refund_transactions.refund_type', 'remove')
                             ->where('part_refund_transactions.currency', 'aud')
                             ->whereIn('part_refund_transactions.user_id', $userids)
                             ->sum('part_refund_transactions.amount');

        /*   $creditremove = DB::table('part_refund_transactions')
                            ->where('part_refund_transactions.invoice_id', 'remove')
                            ->whereIn('part_transactions.user_id', $userids)
                            ->sum('part_transactions.amount');*/
        $total_usdcredit = $total_usdcredit - $creditaddedusd + $creditremoveusd;

        $creditaddedusd = $creditaddedusd - $creditremoveusd;

        $total_audcredit = $total_audcredit - $creditaddedaud + $creditremoveaud;

        $creditaddedaud = $creditaddedaud - $creditremoveaud;

        $bankaccounts = Bankaccounts::all();

        $attachments = DB::table('part_attachments')->select('part_attachments.*',
            'users.name')->join('users', 'part_attachments.created_by', '=', 'users.id')
                         ->where('part_attachments.part_id', $id)
            // ->whereIn('warranty_attachments.created_by', $userids)
                         ->get()->toArray();

        $dcinvoicepref = dc_invoice_preferences::where(['order_id' => $id, 'type' => 'part'])->first();
        $preferences = json_decode(@$dcinvoicepref->preferences);

        $boatmodules = DB::table('part_manufacturer')
                         ->select('xero_id', 'id')->where('id', $orders[ 0 ]->manufacturer_id)
                         ->get()->first();
        $xero_id = @$boatmodules->xero_id;

        if ($xero_id) {
            require public_path('api') . '/vendor/autoload.php';
            //app(XeroController::class)->refreshtokens();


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
            // $connections = $apiInstance->getContacts($xeroTenantId, null, $where);
            $connections = [];
            $xerocontacts = [];
            foreach ($connections as $connection) {

                $cont = array();
                $cont[ 'contact_id' ] = $connection[ 'contact_id' ];
                $cont[ 'name' ] = $connection[ 'name' ];

                $xerocontacts[] = $cont;
            }

            $xeroproject = DB::table('xeropart_projects')
                             ->select('*')->where('order_id', $id)
                             ->get()->first();
            $projectname = "";
            if ($xeroproject) {
                $projectApi = new ProjectApi(
                    new Client(),
                    $config
                );
                $projectId = $xeroproject->project_id;

                // $result = $projectApi->getProject($xeroTenantId, $projectId);
                //$projectname = $result->getName();
                //   $contact_id = $result[ 'contact_id' ];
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

        }

        $adminnotes = DB::table('admin_notes')->select('admin_notes.*', 'users.name')->join('users',
            'admin_notes.created_from', '=', 'users.id')
                        ->where('admin_notes.order_id', $id)
                        ->where('type', 'part')
                        ->get()->toArray();
        $assined = DB::table('assign_extensions')->select('file_limit', 'extensions', 'file_no')->where('type', '=',
            'parts')->first();
        $file_limit = @$assined->file_limit;
        $extensions = json_decode(@$assined->extensions);
        if ($file_limit == "") {
            $file_limit = 0;
        }
        if (empty($extensions)) {
            $extensions = array();
        }
        $exts = DB::table('fileextensions')->whereIn('id', $extensions)->pluck('extension')->toArray();
        $extns = implode(",", $exts);

        if ($extns == "") {
            $extns = ".text";
        }
        $file_no = @$assined->file_no;

        if ($file_no == "") {
            $file_no = 0;
        }

        $parts_trackingids = DB::table('parts_tracking_id')->where('order_id', $id)->where('type',
            'part')->get()->toArray();
        $partstracking = array();
        $partscustomtracking = array();
        foreach ($parts_trackingids as $trackingid) {

            $partorder_id = $trackingid->parts;
            $t = $trackingid->tracking_id;

            $customtrack = @explode("_", @$partorder_id);

            if (@$customtrack[ 1 ] == "custom") {
                $partscustomtracking [ @$customtrack[ 0 ] ] = @$t;
            } else {
                $partstracking [ @$customtrack[ 0 ] ] = @$t;
            }

        }
        $brandings = Branding::all();

        $partsStatuses = Status::where('type', 'parts')
            ->where('is_active', 1)
            ->orderBy('sort_order')
            ->pluck('label');

        return view('parts.admin-dashboard.edit',
            compact('orders', 'manufacturer', 'partOption', 'year_model', 'data', 'clientname', 'invoice',
                'balance_amount',
                'transactions', 'refundtransactions', 'shipping', 'address', 'billing', 'orderLogs', 'years',
                'user_parts', 'notes', 'shipping_costs', 'total_shipping_cost', 'deposit', 'total_usdcredit',
                'creditaddedusd', 'bankaccounts', 'total_parts', 'aud_diposit', 'attachments', 'preferences',
                'totalretailparts', 'xerocontacts', 'projectname', 'xeroproject', 'xero_id', 'contact_id',
                'customparts', 'adminnotes', 'total_audcredit', 'creditaddedaud', 'file_limit', 'extns', 'file_no',
                'partstracking', 'partscustomtracking', 'dcinvoicepref', 'brandings','total_discount','partsStatuses'));
    }

    /**
     * It will get address
     *
     * @param Request $request
     * @param int     $addressId
     * @return object
     */
    public function apiAdminChangeShippingAddress(Request $request, int $method)
    {

        $orderId = $request->all();
        $userId = DB::table('part_order')->select('order_id', 'user_id')
                    ->where('order_id', $orderId[ 'order_id' ])->first();

        $parentusercheck = User::find($userId->user_id);

        if ($parentusercheck->parent_company == 0) {

            $parentid = $userId->user_id;
        } else {

            $parentid = $parentusercheck->parent_company;
        }


        $userids = DB::table('users')
                     ->where('parent_company', $parentid)->pluck('id')->toArray();

        array_push($userids, $parentid);


        if ($method > 0) {

            $user_shipping = DB::table('users_shipping_address')->select('id', 'user_id', 'shipping_name', 'method')
                               ->where('id', $method)->get()->first();
            $shipping_method = $user_shipping->method;
        } else {
            $shipping_method = 0;

        }
        $updateOrder = [

            'shipping'        => (int)$method,
            'req_ship_method' => (int)$shipping_method == 0 ? 33 : (int)$shipping_method,

        ];

        $update = DB::table('part_order')->where('order_id', $orderId[ 'order_id' ])->update($updateOrder);
        if ($method == 0) {
            return DB::table('users')
                     ->select('users.id', 'users.name as shipping_name', 'address', 'countries.name as co',
                         'state', 'city', 'zip', 'phone')
                     ->join('countries', 'countries.id', '=', 'users.country')
                     ->where(['users.id' => $parentid])->first();

        } else {
            return DB::table('users_shipping_address')
                     ->select('users_shipping_address.id', 'user_id', 'shipping_name', 'address',
                         'city', 'state', 'countries.name as co',
                         'zip', 'phone', 'carrier', 'comment', 'default')
                     ->join('countries', 'countries.id', '=', 'users_shipping_address.country')
                     ->join('shipping_method', 'shipping_method.id', '=',
                         'users_shipping_address.method')
                     ->where([
                         'users_shipping_address.id' => $method,
                         //  'users_shipping_address.user_id' => $userId->user_id
                     ])->first();
        }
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
        //
        //dd($request->all());
        $input = $request->all();

        $order_id = $id;
        $desc = @$input[ 'description' ];
        $mfg_status = @$input[ 'mfg_status' ];
        $unique_id = @$input[ 'unique_id' ];
        $oem_unique_id = @$input[ 'oem_unique_id' ];
        $mfgOrder = @$input[ 'mfg_order' ];
        $dcOrderId = @$input[ 'dc_order' ];
        $dir_order = $request->dir_order;
        $ship_preference = @$input['ship_preference'];
        $statusupdateemail = @$input[ 'statusupdateemail' ];

        //   $shipping = (int)$request->shipping_location;
        //  $req_ship_method = (int)$request->shipping_location == 0 ? 33 : (int)$request->shipping_location;

        /* $completed = $input[ 'completed' ] ? date('Y-m-d H:i:s', strtotime($input[ 'completed' ])) : 'NULL';*/

        //Adding Admin Logs

        $orders = DB::table('part_order')
                    ->where('order_id', $id)
                    ->get();

        $editmfgstat = $mfg_status == $orders[ 0 ]->mfg_status ? "" : " <br />Changed Mfg Status From " . $orders[ 0 ]->mfg_status . " To " . $mfg_status;

        $editdesc = $desc == $orders[ 0 ]->description ? "" : " <br />Changed Description From " . $orders[ 0 ]->description . " To " . $desc;

        $editunique = $unique_id == $orders[ 0 ]->unique_id ? "" : " <br />Changed Unique ID From " . $orders[ 0 ]->unique_id . " To " . $unique_id;

        $editoemunique = $oem_unique_id == $orders[ 0 ]->oem_unique_id ? "" : " <br />Changed OEM Unique ID From " . $orders[ 0 ]->oem_unique_id . " To " . $oem_unique_id;

        $logForMfgOrder = $mfgOrder == $orders[ 0 ]->mfg_order ? "" : " <br />Changed OEM Unique ID From " . $orders[ 0 ]->mfg_order . " To " . $mfgOrder;
        $logForDCOrder = $dcOrderId == $orders[ 0 ]->dc_order ? "" : " <br />Changed OEM Unique ID From " . $orders[ 0 ]->dc_order . " To " . $dcOrderId;

        /*if (preg_match("/[1-9]/", $input[ 'completed' ])) {
            $editcompleted = $input[ 'completed' ] == date('Y-m-d',
                strtotime($orders[ 0 ]->completed)) ? "" : " <br />Changed Completed From " . $orders[ 0 ]->completed . " To " . $input[ 'completed' ];
        } else {

            $editcompleted = "";
        }*/

        $partname = getPartName();
        $name = Auth::user()->name;
        $log = $name . " Updated  <b> $partname Order ID: " . $id . "</b>
        $editmfgstat $editdesc $editunique  $editoemunique $logForMfgOrder $logForDCOrder";

        \OrderLogActivity::OrderaddToLog($log, $type = 'part', $order_id, $dc_id = '');
        //DB::enableQueryLog();
        DB::update('update part_order set mfg_status=?,unique_id=?,oem_unique_id=?,description=?,mfg_order=?,dc_order=?,dir_order=?,ship_preference=?,updated_at=? where order_id = ?',
            [

                $mfg_status,
                $unique_id,
                $oem_unique_id,
                $desc,
                $mfgOrder,
                $dcOrderId,
                $dir_order,
                $ship_preference,
                // $shipping,
                //  $req_ship_method,
                Carbon::now(),
                $order_id,
            ]);
        $edit_preferences = DB::table('email_preferences_user')->select('email')
                              ->where(['type' => 'part', 'user_id' => $orders[ 0 ]->user_id])->get()->toArray();
        $email = [];
        foreach ($edit_preferences as $value) {
            $email[] = trim($value->email);
        }
        $emailId = DB::table('users')->select('email', 'name', 'id', 'parent_company')
                     ->where('id', $orders[ 0 ]->user_id)->first();
        $child = array_filter($edit_preferences);
        if (empty($child)) {
            $updated_emails = DB::table('email_preferences_user')->select('email')
                                ->where(['user_id' => $emailId->parent_company, 'type' => 'part'])
                                ->get()->toArray();
            foreach ($updated_emails as $value) {
                $email[] = trim($value->email);
            }
        }
        $send = [
            'email'    => $email,
            'name'     => $emailId->name,
            'subject'  => env('APP_NAME') . " - Notification for $partname Order ID: $id",
            'id'       => $id,
            'order_id' => $id,
            'status'   => $mfg_status,
            'message'  => '<div>Hey ' . ucfirst($emailId->name) . ',</div><br>
                                <div>Your status for ' . $partname . ' Order ID: ' . $id . ' has been updated to Status: ' . $mfg_status . '.</div><br>
                                <div>Please log in to ' . env('APP_URL') . ' for more details. </div>
                                <br><div>Regards,</div>
                                <div>' . env('APP_NAME') . ' Team</div>
                                ',
            'content'  => [
                'user_name' => ucfirst($emailId->name),
                'order_id'  => $id,
                'status'    => $mfg_status,

            ],
        ];

//        Mail::send('mail.part_create_admin_mail', $send, function ($message) use ($send) {
//            $message->to($send[ 'email' ])->subject($send[ 'subject' ]);
//        });

        if ($input[ 'redirect' ] == 'on') {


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

                    if ($checksendemail->send_email == 1) {

                        EmailTemplatesController::sendEmail($send, "update_part_order", "dealer");
                        /* Mail::send([], [], function ($message) use ($send) {
                             $message->to($send[ 'email' ])
                                     ->subject($send[ 'subject' ])->addPart($send[ 'message' ], 'text/html');
                         });*/
                        EmailLogs::sendLogs($emailId->id, $id, 'part', $send[ 'email' ], $send[ 'subject' ],
                            $send[ 'message' ]);
                    }
                }


            } catch (\Exception $e) {
                return redirect('/part-admin-dashboard/' . $id . '/edit')
                    ->with('success', $partname . ' Order Updated successfully, but Email not sent');
            }

            return redirect('/part-admin-dashboard/' . $id . '/edit')
                ->with('success', $partname . ' Order Updated successfully.');

        } elseif ($input[ 'redirect' ] == 'off') {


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

                    if ($checksendemail->send_email == 1) {
                        EmailTemplatesController::sendEmail($send, "update_part_order", "dealer");

                        /* Mail::send([], [], function ($message) use ($send) {
                             $message->to($send[ 'email' ])
                                     ->subject($send[ 'subject' ])->addPart($send[ 'message' ], 'text/html');
                         });*/
                        EmailLogs::sendLogs($emailId->id, $id, 'part', $send[ 'email' ], $send[ 'subject' ],
                            $send[ 'message' ]);
                    }
                }


            } catch (\Exception $e) {

                return redirect('/part-admin-dashboard')->with('success',
                    $partname . ' Order Updated successfully, but Email not sent');
            }

            return redirect('/part-admin-dashboard')->with('success', $partname . ' Order Updated successfully.');


        } elseif ($input[ 'redirect' ] == 'cancel') {
            return redirect('/part-admin-dashboard');
        }

        return redirect('/part-admin-dashboard')->with('success', $partname . ' Order Updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }

    public function SummaryUpdate(Request $request)
    {


        if ($request->ajax()) {

            $input = $request->all();
            $order_id = $input[ 'order_id' ];
            $invoice_id = $input[ 'invoice_id' ];
            $invoice_date = $input[ 'view_invoice_date' ];
            $invoice_due = $input[ 'view_invoice_due' ];

            $invoice_reference = $input[ 'invoice_reference' ];
            $exchange_rate = $input[ 'exchange_rate' ];

            $invoices = DB::table('part_invoice')
                          ->where('id', $invoice_id)
                          ->get();
            $editcreated = "";
            $editdue = "";
            $userName = Auth::user()->name;

            if (preg_match("/[1-9]/", $invoice_date)) {
                $editcreated = $invoice_date == date('Y-m-d', strtotime($invoices[ 0 ]->paid_at)) ? "" : " <br />Changed Invoice Date
 From " . $invoices[ 0 ]->paid_at . " To " . $input[ 'view_invoice_date' ];
            }
            if (preg_match("/[1-9]/", $input[ 'view_invoice_due' ])) {
                $editdue = $input[ 'view_invoice_due' ] == date('Y-m-d',
                    strtotime($invoices[ 0 ]->due_at)) ? "" : " <br />Changed Invoice Due Date From " . $invoices[ 0 ]->due_at . " To " . $input[ 'view_invoice_due' ];
            }

            $editinvoice_reference = $input[ 'invoice_reference' ] == $invoices[ 0 ]->invoice_reference ? "" : " <br />Changed Invoice Reference From " . $invoices[ 0 ]->invoice_reference . " To " . $input[ 'invoice_reference' ];
            $update = DB::table('part_invoice')->where('order_id', $order_id)
                        ->update([
                            'due_at'            => $invoice_due,
                            'created_at'        => $invoice_date,
                            'invoice_reference' => $invoice_reference,
                            'exchange_rate'     => $input[ 'exchange_rate' ],
                            'updated_at'        => date('Y-m-d H:i:s'),
                        ]);

            $exchangeRateValue = $invoices[ 0 ]->exchange_rate;
            $exchangeRateLog = $exchangeRateValue == $input[ 'exchange_rate' ] ? '' :
                '<br>Exchange Rate Changed From <b>' . $exchangeRateValue . '</b> to <b>' . $exchange_rate . '</b>';
            $partname = getPartName();
            if ($editcreated != "" || $editdue != "" || $editinvoice_reference != '' || $exchangeRateLog != '') {
                $loginvoice = "$userName Updated <b>'.$partname.' Order ID: $order_id</b> $editcreated $editdue $editinvoice_reference  $exchangeRateLog";

                \OrderLogActivity::OrderaddToLog($loginvoice, $type = 'part', $order_id);

            }

            return 1;
        }

    }

    public function InvoiceTransactions(Request $request)
    {
        parse_str($request->input('data'), $payment);

        $transaction_id = $payment[ 'tid' ];
        $invoice_id = $payment[ 'invoice_id' ];
        $user_id = $payment[ 'user_id' ];
        $order_id = $payment[ 'order_id' ];
        $amount = round((float)$payment[ 'amount' ], 2);
        $currency = strtolower($payment[ 'currency' ]);
        $date_added = date('Y-m-d H:i:s', strtotime($payment[ 'date_added' ]));
        $payment_method = $payment[ 'paymentmethod' ];
        $bank_account = $payment[ 'bank_account' ] ?? null;
        $internal_ref = $payment[ 'internal_invoice_reference' ] ?? '';

        $invoice = DB::table('part_invoice')->where('order_id', $order_id)->first();
        $order = DB::table('part_order')->where('order_id', $order_id)->first();

        // 🧮 Total for part_order_option
        $total_parts = DB::table('part_order_option')
                         ->where('part_id', $order_id)
                         ->selectRaw('
        SUM(
            CASE
                WHEN final_price IS NOT NULL AND final_price > 0
                    THEN (final_price * qty)
                WHEN discount_type = "percent" AND discount > 0
                    THEN GREATEST(
                        (price * qty) - ((price * qty) * (discount / 100)),
                        0
                    )
                WHEN discount_type = "flat" AND discount > 0
                    THEN GREATEST(
                        (price * qty) - discount,
                        0
                    )
                ELSE (price * qty)
            END
        ) AS total
    ')
                         ->value('total') ?? 0;


// 🧮 Total for parts_custom
        $custom_total = DB::table('parts_custom')
                          ->where('order_id', $order_id)
                          ->selectRaw('
        SUM(
            CASE
                WHEN final_price IS NOT NULL AND final_price > 0
                    THEN (final_price * qty)
                WHEN discount_type = "percent" AND discount > 0
                    THEN GREATEST(
                        (price * qty) - ((price * qty) * (discount / 100)),
                        0
                    )
                WHEN discount_type = "flat" AND discount > 0
                    THEN GREATEST(
                        (price * qty) - discount,
                        0
                    )
                ELSE (price * qty)
            END
        ) AS total
    ')
                          ->value('total') ?? 0;


        $shipping_total = DB::table('part_shipping_cost')->where('part_id', $order_id)->sum('cost');
        $total_parts += $custom_total;

        // Get transactions & refunds
        $transactions = DB::table('part_transactions')->where('invoice_id', $invoice_id)->get();
        $refunds = DB::table('part_refund_transactions')->where('invoice_id', $invoice_id)->where('order_id',
            $order_id)->get();

        $usd_paid = $transactions->where('currency', 'usd')->sum('amount');
        $aud_paid = $transactions->where('currency', 'aud')->sum('amount');
        $usd_refund = $refunds->where('currency', 'usd')->sum('amount');
        $aud_refund = $refunds->where('currency', 'aud')->sum('amount');

        $total_cost_usd = round($total_parts + $shipping_total - $usd_paid + $usd_refund, 2);
        $aud_balance = 0.00;

        if ($currency === 'aud' && isset($invoice->exchange_rate) && $invoice->exchange_rate > 0) {
            $aud_parts = $total_parts / $invoice->exchange_rate;
            $aud_shipping = $shipping_total / $invoice->exchange_rate;
            $aud_gst = ($aud_parts + $aud_shipping) * 0.1;
            $aud_total = $aud_parts + $aud_shipping + $aud_gst;
            $aud_balance = round($aud_total - ($aud_paid - $aud_refund), 2);
        }

        // Validate against balance
        if ($currency === 'usd' && $amount > $total_cost_usd) {
            return response('Balance is less than Amount', 422);
        }

        if ($currency === 'aud' && $amount > $aud_balance) {
            return response('Balance is less than Amount', 422);
        }

        // Insert transaction
        $transactionData = [
            'transaction_id'             => $transaction_id,
            'invoice_id'                 => $invoice_id,
            'user_id'                    => $user_id,
            'amount'                     => $amount,
            'transaction_fees'           => 0.0,
            'payment_method'             => $payment_method,
            'date_added'                 => $date_added,
            'bank_account'               => $bank_account,
            'internal_invoice_reference' => $internal_ref,
            'currency'                   => $currency,
            'created_at'                 => now(),
            'updated_at'                 => now()
        ];

        $insertId = DB::table('part_transactions')->insertGetId($transactionData);

        // Update fulfilled amount
        $fulfilled = round($order->total - $amount, 2);
        DB::table('part_order')->where('order_id', $order_id)->update(['fulfilled' => $fulfilled]);
        $partname = getPartName();
        // Log + Notification
        $log = Auth::user()->name . " Created New Transaction For <b>'.$partname.' Order ID: $order_id</b><br />
        Date: <b>$date_added</b><br />
        Amount: <b>$amount</b><br />
        Method: <b>$payment_method</b><br />
        TXN ID: <b>$transaction_id</b><br />
        Currency: <b>$currency</b>";

        \OrderLogActivity::OrderaddToLog($log, 'part', $order_id);
        NotificationMessageCenter::adminNotification($user_id, $order_id, 'part', $log, '#profile');
        NotificationMessageCenter::userNotification($user_id, $order_id, 'part', $log, '#invoice');

        // Label correction
        if ($payment_method === 'add') {
            $payment_method = 'Credit Added';
        }

        $tr = '<tr id="trans' . $insertId . '">
        <td>' . now() . '</td>
        <td>' . $payment_method . '</td>
        <td>' . $transaction_id . '</td>
        <td class="text-right">$' . number_format($amount, 2) . '</td>
        <td>' . strtoupper($currency) . '</td>
        <td>
            <button class="btn btn-sm delete-invoice-item delete_transaction"
                    id="del_' . $insertId . '"
                    onclick="return confirm(\'Are you Sure?\')">
                <i class="fas fa-trash"></i>
            </button>
        </td>
    </tr>';

        return response()->json([
            'trtoappend' => $tr,
            'fulfilled'  => $fulfilled
        ]);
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

        $transaction = DB::table('part_transactions')
                         ->where('id', $transactionid)
                         ->get()->first();


        $editdate = date('Y-m-d', strtotime($paymentarray[ 'date_added' ])) == date('Y-m-d',
            strtotime($transaction->date_added)) ? "" : " <br />Changed Date  From " . date('Y-m-d',
                strtotime($transaction->date_added)) . " To " . date('Y-m-d', strtotime($paymentarray[ 'date_added' ]));
        $editpaymentmethod = $payment_method == $transaction->payment_method ? "" : " <br />Changed Payment Method  From " . $transaction->payment_method . " To " . $payment_method;

        $edittransactionid = $transaction_id == $transaction->transaction_id ? "" : " <br />Changed Transaction ID  From " . $transaction->transaction_id . " To " . $transaction_id;

        $editinternalreference = $internal_reference == $transaction->internal_invoice_reference ? "" : " <br />Changed Internal Invoice Reference  From " . $transaction->internal_invoice_reference . " To " . $internal_reference;

        $editbankaccount = $bank_account == $transaction->bank_account ? "" : " <br />Changed Bank Account  From " . $transaction->bank_account . " To " . $bank_account;
        $partname = getPartName();
        $name = Auth::user()->name;
        $log = $name . " Updated Transaction For <b>'.$partname.' Order ID: " . $request->order_id . "</b><br />
            <b>$editdate< $editpaymentmethod $edittransactionid $editinternalreference $editbankaccount/b>";

        $dlog = "Updated Transaction For <b>'.$partname.' Order ID: " . $request->order_id . "</b><br />
            <b>$editdate< $editpaymentmethod $edittransactionid $editinternalreference $editbankaccount/b>";
        NotificationMessageCenter::adminNotification($transaction->user_id, $paymentarray[ 'order_id' ], 'part', $log,
            '#profile');
        NotificationMessageCenter::userNotification($transaction->user_id, $paymentarray[ 'order_id' ], 'part', $dlog,
            '#invoice');

        \OrderLogActivity::OrderaddToLog($log, $type = 'part', $request->order_id);


        $specvalues = array(
            'transaction_id'             => $transaction_id,
            'payment_method'             => $payment_method,
            'date_added'                 => $date_added,
            'bank_account'               => $bank_account,
            'internal_invoice_reference' => $internal_reference,
            'updated_at'                 => Carbon::now()
        );

        $updatetransactionid = DB::table('part_transactions')->where('id', $transactionid)->update($specvalues);

        if ($updatetransactionid) {
            return response()->json($updatetransactionid);
        }
    }

    public function RefundDD(Request $request)
    {

        if ($request->ajax()) {

            $input = $request->all();
            $order_id = $input[ 'order_id' ];
            $invoice_id = $input[ 'invoice_id' ];
            $user_id = $input[ 'us_id' ];

            $transactions = DB::table('part_transactions')
                              ->where('invoice_id', $invoice_id)
                              ->where('user_id', $user_id)->get()->toArray();
            $dropdown = '';
            $dropdown .= '<option value="">Select Transactions</option>';
            foreach ($transactions as $transaction) {
                $optionname = date("d/m/y",
                        strtotime($transaction->date_added)) . " | " . $transaction->transaction_id . " | $" . $transaction->amount;
                if ($transaction->payment_method != "add") {
                    // $optionname =  $transaction->transaction_id . " | $" . $transaction->amount;
                    $dropdown .= '<option date-id="' . $transaction->amount . '" value="' . $transaction->id . '">' . $optionname . '</option>';
                }

            }

            return response()->json($dropdown);
        }


    }

    public function AddRefundTrans(Request $request)
    {
        parse_str($_POST[ 'data' ], $paymentarray);

        $transaction_id = $paymentarray[ 'transactions' ];
        $invoice_id = $paymentarray[ 'invoice_id' ];
        $order_id = $paymentarray[ 'order_id' ];
        $user_id = $paymentarray[ 'user_id' ];
        $amountd = $paymentarray[ 'amountrefund' ];
        $refundtype = $paymentarray[ 'refundtype' ];
        $refundtransaction_id = $paymentarray[ 'refundid' ];
        $currency = strtolower($paymentarray[ 'currency' ]);
        $refundtypemethod = "";
        if ($refundtype != "remove") {
            if ($amountd == "") {

                $transamounts = DB::table('part_transactions')
                                  ->select('amount')
                                  ->where('id', $transaction_id)
                                  ->get()->toArray();

                $amountd = $transamounts[ 0 ]->amount;
            }
            $transactioniddb = DB::table('part_transactions')
                                 ->where('id', $transaction_id)
                                 ->first();

            $currency = DB::table('part_transactions')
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
        } else {
            $refundtypemethod = "remove";
            $transaction_id = 0;
        }
        $transaction_fees = 0.0;
        $specvalues = array(
            'order_id'               => $order_id,
            'invoice_id'             => $invoice_id,
            'user_id'                => $user_id,
            'payment_transaction_id' => $transaction_id,
            'amount'                 => $amountd,
            'refundtransaction_id'   => $refundtransaction_id,
            'refund_type'            => $refundtypemethod,
            'transaction_fees'       => $transaction_fees,
            'currency'               => $currency,
            'created_at'             => Carbon::now(),
            'updated_at'             => Carbon::now()
        );

        $partOrder = DB::table('part_order')->select('order_id', 'fulfilled', 'total')
                       ->where('order_id', $paymentarray[ 'order_id' ])->first();

        $transactions = DB::table('part_transactions')
                          ->where('invoice_id', $invoice_id)
                          ->get()->toArray();

        $refundtransactions = DB::table('part_refund_transactions')
                                ->where('invoice_id', $invoice_id)
                                ->where('order_id', $paymentarray[ 'order_id' ])->get()->toArray();

        $tr = 0;
        foreach ($transactions as $transaction) {

            $tr += $transaction->amount;
        }
        $balance_amountr = ($partOrder->total - $tr);
        $rf = 0;
        foreach ($refundtransactions as $refundtransaction) {

            $rf += $refundtransaction->amount;

        }
        $balance_amountre = $balance_amountr + $rf;

        $balance_amount = $balance_amountre;
        //   $balance_amount = $orders[ 0 ]->fulfilled;

        if ($refundtype != "remove") {
            $givenAmount = (int)$specvalues[ 'amount' ];
            $finalAmount = (int)$transactioniddb->amount;
            $amountRefund = (int)$paymentarray[ 'amountrefund' ];
            $transactionRefund = (int)$transactioniddb->amount;

            $fulfilled = $partOrder->fulfilled + $givenAmount;
            $storeInPartRefund = $transactionRefund - $amountRefund;

            if ($balance_amount > $finalAmount) {
                return response('Balance is less than Amount', 422);
            }

            $tid = $transactioniddb->transaction_id;
        }
        $insertrefundtransactionid = DB::table('part_refund_transactions')->insertGetId($specvalues);

        //
        //DB::enableQueryLog(); // Enable query log

        /*  $updateFulfilled = DB::table('part_order')->where('order_id', $paymentarray[ 'order_id' ])
                               ->update(['fulfilled' => $fulfilled]);
          $updatePartRefund = DB::table('part_transactions')->where('id', $paymentarray[ 'transactions' ])
                                ->update(['amount' => $storeInPartRefund]);*/

        //dd(\DB::getQueryLog());
        $partname = getPartName();
        $name = Auth::user()->name;
        $transactioniddbForLog = @$tid;
        $log = $name . " Created New Refund For <b>'.$partname.' Order ID: " . $paymentarray[ 'order_id' ] . "</b><br />
                            Amount: <b>$amountd</b><br />
                            Payment Method: <b>$refundtypemethod</b><br />
                            Transactions: <b>$transactioniddbForLog</b>";

        $dlog = "Created New Refund For <b>'.$partname.' Order ID: " . $paymentarray[ 'order_id' ] . "</b><br />
                            Amount: <b>$amountd</b><br />
                            Payment Method: <b>$refundtypemethod</b><br />
                            Transactions: <b>$transactioniddbForLog</b>";


        \OrderLogActivity::OrderaddToLog($log, $type = 'part', $paymentarray[ 'order_id' ]);

        NotificationMessageCenter::adminNotification($user_id, $paymentarray[ 'order_id' ], 'part', $log, '#profile');
        NotificationMessageCenter::userNotification($user_id, $paymentarray[ 'order_id' ], 'part', $dlog, '#invoice');

        if ($refundtypemethod == "add") {
            $refundtypemethod = "Credit Removed";
        }

        $trtoappend = '<tr id="transrefund' . $insertrefundtransactionid . '"> <td>' . date('Y-m-d h:i:s') . '</td>
                                    <td>' . $refundtypemethod . '</td>
                                    <td>' . $refundtransaction_id . '</td>
                                    <td class="text-right">-$' . $amountd . '</td>

<td><button class="btn btn-sm delete-invoice-item refund_transaction" onclick="return confirm("Are you Sure")" type="submit" value="Delete" id="refunddelete_' . $insertrefundtransactionid . '"><i class="fas fa-trash"></i></button><input class="btn btn-danger" onclick="return confirm("Are you Sure")" type="submit" value="Delete" id="refunddelete_' . $insertrefundtransactionid . '"></td>
                                </tr>';
        if ($insertrefundtransactionid) {
            //   $array = ['trtoappend' => $trtoappend, 'fulfilled' => (float)$fulfilled];
            $array = ['trtoappend' => $trtoappend];

            return response()->json($array);
        }


    }

    public function TransactionDelete(Request $request)
    {
        if ($request->ajax()) {
            $input = $request->all();
            //dd($input);
            $tid = $input[ 'data' ];
            $tids = explode("_", $tid);
            $transactionid = $tids[ 1 ];

            $refundcheck = DB::table('part_refund_transactions')->select('id')
                             ->where('payment_transaction_id', $transactionid)->get()->toArray();

            if (count($refundcheck) > 0) {
                return response()->json("no");
            }

            //
            $transactioniddb = DB::table('part_transactions')
                                 ->where('id', $transactionid)
                                 ->first();

            $partOrder = DB::table('part_order')->select('order_id', 'fulfilled')
                           ->where('order_id', $input[ 'order_id' ])->first();

            $currentAmount = $transactioniddb->amount + $partOrder->fulfilled;

            DB::table('part_transactions')
              ->where('id', $transactionid)
              ->delete();

            $updateBalance = DB::table('part_order')->where('order_id', $input[ 'order_id' ])
                               ->update(['fulfilled' => $currentAmount]);
            //

            $order_id = $input[ 'order_id' ];
            $invoice_id = $input[ 'invoice_id' ];
            $user_id = $input[ 'us_id' ];
            $total_amount = $input[ 'tamount' ];
            $partname = getPartName();
            $name = Auth::user()->name;
            $transactioniddbInLog = $transactioniddb->transaction_id;
            $log = $name . " Deleted  Transaction For <b>'.$partname.' Order ID: " . $order_id . "</b><br />ID : $transactionid <br />Transaction ID : <b>$transactioniddbInLog</b>";

            $dlog = "Deleted  Transaction For <b>'.$partname.' Order ID: " . $order_id . "</b><br />ID : $transactionid <br />Transaction ID : <b>$transactioniddbInLog</b>";


            \OrderLogActivity::OrderaddToLog($log, $type = 'part', $order_id);

            NotificationMessageCenter::adminNotification($user_id, $input[ 'order_id' ], 'part', $log, '#profile');
            NotificationMessageCenter::userNotification($user_id, $input[ 'order_id' ], 'part', $dlog, '#invoice');

            $transactions = DB::table('part_transactions')
                              ->where('invoice_id', $invoice_id)
                              ->where('user_id', $user_id)->get()->toArray();

            $refundtransactions = DB::table('part_refund_transactions')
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
            $balance_amount = $balance_amount + $rf;
        }

        return response()->json($balance_amount);

    }


    public function RefundDelete(Request $request)
    {

        if ($request->ajax()) {

            $input = $request->all();
            //dd($input);
            $tid = $input[ 'data' ];
            $tids = explode("_", $tid);
            $transactionid = $tids[ 1 ];
            $refundiddb = DB::table('part_refund_transactions')
                            ->where('id', $transactionid)
                            ->first();
            //
            /* $traniddb = DB::table('part_transactions')
                           ->where('id', $refundiddb->payment_transaction_id)
                           ->first();

             $partOrder = DB::table('part_order')->select('order_id', 'fulfilled')
                            ->where('order_id', $input[ 'order_id' ])->first();

             $currentAmount = $partOrder->fulfilled - $refundiddb->amount;
             $rollbackAccount = $refundiddb->amount + $traniddb->amount;*/

            DB::table('part_refund_transactions')
              ->where('id', $transactionid)
              ->delete();

            /*$updateBalance = DB::table('part_order')->where('order_id', $input[ 'order_id' ])
                               ->update(['fulfilled' => $currentAmount]);
            $updateSelectTransaction = DB::table('part_transactions')->where('id', $traniddb->id)
                                         ->update(['amount' => $rollbackAccount]);*/
            //
            $partname = getPartName();
            $name = Auth::user()->name;
            $transactionId = $transactionid;
            $log = $name . " Deleted Refund Transaction For <b>'.$partname.' Order ID: " . $refundiddb->order_id . "</b><br />Refund ID : $transactionid <br />Refund Transaction ID : <b>$refundiddb->refundtransaction_id</b><br />
                                Invoice ID : <b>$refundiddb->invoice_id</b><br />Transaction ID : <b>$transactionId</b>";


            $dlog = "Deleted Refund Transaction For <b>'.$partname.' Order ID: " . $refundiddb->order_id . "</b><br />Refund ID : $transactionid <br />Refund Transaction ID : <b>$refundiddb->refundtransaction_id</b><br />
                                Invoice ID : <b>$refundiddb->invoice_id</b><br />Transaction ID : <b>$transactionId</b>";


            \OrderLogActivity::OrderaddToLog($log, $type = 'part', $refundiddb->order_id);

            NotificationMessageCenter::adminNotification($refundiddb->user_id, $refundiddb->order_id, 'part', $log,
                '#profile');
            NotificationMessageCenter::userNotification($refundiddb->user_id, $refundiddb->order_id, 'part', $dlog,
                '#invoice');

            return response()->json(1);
//            $order_id = $input[ 'order_id' ];
//            $invoice_id = $input[ 'invoice_id' ];
//            $user_id = $input[ 'us_id' ];
//            $total_amount = $currentAmount;
//
//            $transactions = DB::table('part_transactions')
//                              ->where('invoice_id', $invoice_id)
//                              ->where('user_id', $user_id)->get()->toArray();
//
//            $refundtransactions = DB::table('part_refund_transactions')
//                                    ->where('invoice_id', $invoice_id)
//                                    ->where('order_id', $order_id)->get()->toArray();
//
//            $tr = 0;
//            foreach ($transactions as $transaction) {
//
//                $tr += $transaction->amount;
//            }
//            $balance_amount = ($total_amount - $tr);
//            $rf = 0;
//            foreach ($refundtransactions as $refundtransaction) {
//
//                $rf += $refundtransaction->amount;
//
//            }
//            $balance_amount = $balance_amount + $rf;
        }

        return response()->json($balance_amount);

    }

    public function apiEditUpdateTable(Request $request, int $id, int $user_id)
    {
        $user = Auth::user();

        $userDetails = DB::table('users')
                         ->select('*')
                         ->where('id', $user_id)->first();

        $permisson = DB::select("SELECT R.name AS RoleName ,P.id As PermissionID, P.name AS PermissionName FROM model_has_roles ur
                                            INNER JOIN roles R on ur.role_id = R.id
                                            INNER JOIN role_has_permissions rp on R.id = rp.role_id
                                            INNER JOIN permissions P on rp.Permission_id = P.id
                                            WHERE ur.model_id = $user_id and (P.name = 'part-msrp-price' or P.name = 'part-dealer-price');");

        if (empty($permisson)) {
            $data = DB::table('part_catalog_description')
                      ->select('id', 'manufacturer_id', 'dc_part_id', 'mfg_part', 'part_description', 'superseded',
                          'note', 'uom', 'qty', 'image', 'dealer_price', 'msrp', 'back_ordered')
                      ->where(['id' => $id])->first();


            $finalPrice = 0;
            $finalPriceretail = 0;
            // Get existing boat base percentage data (stored as JSON in the database)
            $part_dealer_percentage = json_decode(@$userDetails->part_dealer_percentage, true) ?? [];

            $part_retail_percentage = json_decode(@$userDetails->part_retail_percentage, true) ?? [];

            if (isset($part_dealer_percentage) && array_key_exists($data->manufacturer_id, $part_dealer_percentage)) {

                $priced = ($part_dealer_percentage[ $data->manufacturer_id ] / 100) * $data->dealer_price;
                $finalPrice = ($data->dealer_price) + $priced;


            }
            if (isset($part_retail_percentage) && array_key_exists($data->manufacturer_id, $part_retail_percentage)) {


                $pricer = ($part_retail_percentage[ $data->manufacturer_id ] / 100) * $data->msrp;

                $finalPriceretail = ($data->msrp) + $pricer;
            }

            $data = [
                'id'               => $data->id,
                'manufacturer_id'  => $data->manufacturer_id,
                'dc_part_id'       => $data->dc_part_id,
                'mfg_part'         => $data->mfg_part,
                'part_description' => $data->part_description,
                'superseded'       => $data->superseded,
                'note'             => $data->note,
                'uom'              => $data->uom,
                'qty'              => $data->qty,
                'dealer_price'     => $finalPrice,
                'retail_price'     => $finalPriceretail,
                'image'            => $data->image,
                'back_ordered'     => $data->back_ordered,
            ];

            // return $data;
        } elseif ($permisson[ 0 ]->PermissionName == "part-msrp-price") {
            $data = DB::table('part_catalog_description')
                      ->select('id', 'manufacturer_id', 'dc_part_id', 'mfg_part', 'part_description', 'superseded',
                          'note', 'uom', 'qty', 'image', 'msrp', 'dealer_price', 'back_ordered')
                      ->where(['id' => $id])->first();

            $finalPrice = 0;
            $finalPriceretail = 0;
            // Get existing boat base percentage data (stored as JSON in the database)
            $part_dealer_percentage = json_decode(@$userDetails->part_dealer_percentage, true) ?? [];

            $part_retail_percentage = json_decode(@$userDetails->part_retail_percentage, true) ?? [];

            if (isset($part_dealer_percentage) && array_key_exists($data->manufacturer_id, $part_dealer_percentage)) {

                $priced = ($part_dealer_percentage[ $data->manufacturer_id ] / 100) * $data->dealer_price;
                $finalPrice = ($data->dealer_price) + $priced;


            }
            if (isset($part_retail_percentage) && array_key_exists($data->manufacturer_id, $part_retail_percentage)) {


                $pricer = ($part_retail_percentage[ $data->manufacturer_id ] / 100) * $data->msrp;

                $finalPriceretail = ($data->msrp) + $pricer;
            }

            $data = [
                'id'               => $data->id,
                'manufacturer_id'  => $data->manufacturer_id,
                'dc_part_id'       => $data->dc_part_id,
                'mfg_part'         => $data->mfg_part,
                'part_description' => $data->part_description,
                'superseded'       => $data->superseded,
                'note'             => $data->note,
                'uom'              => $data->uom,
                'qty'              => $data->qty,
                'dealer_price'     => $finalPrice,
                'retail_price'     => $finalPriceretail,
                'image'            => $data->image,
                'back_ordered'     => $data->back_ordered,
            ];

            // return $data;

        } else {
            $data = DB::table('part_catalog_description')
                      ->select('id', 'manufacturer_id', 'dc_part_id', 'mfg_part', 'part_description', 'superseded',
                          'note', 'uom', 'qty', 'image', 'dealer_price', 'msrp', 'back_ordered')
                      ->where(['id' => $id])->first();

            $finalPrice = 0;
            $finalPriceretail = 0;
            // Get existing boat base percentage data (stored as JSON in the database)
            $part_dealer_percentage = json_decode(@$userDetails->part_dealer_percentage, true) ?? [];

            $part_retail_percentage = json_decode(@$userDetails->part_retail_percentage, true) ?? [];

            if (isset($part_dealer_percentage) && array_key_exists($data->manufacturer_id, $part_dealer_percentage)) {

                $priced = ($part_dealer_percentage[ $data->manufacturer_id ] / 100) * $data->dealer_price;
                $finalPrice = ($data->dealer_price) + $priced;


            }
            if (isset($part_retail_percentage) && array_key_exists($data->manufacturer_id, $part_retail_percentage)) {


                $pricer = ($part_retail_percentage[ $data->manufacturer_id ] / 100) * $data->msrp;

                $finalPriceretail = ($data->msrp) + $pricer;
            }

            $data = [
                'id'               => $data->id,
                'manufacturer_id'  => $data->manufacturer_id,
                'dc_part_id'       => $data->dc_part_id,
                'mfg_part'         => $data->mfg_part,
                'part_description' => $data->part_description,
                'superseded'       => $data->superseded,
                'note'             => $data->note,
                'uom'              => $data->uom,
                'qty'              => $data->qty,
                'dealer_price'     => $finalPrice,
                'retail_price'     => $finalPriceretail,
                'image'            => $data->image,
                'back_ordered'     => $data->back_ordered,
            ];

            //return $data;
        }

        $manufacturerId = (int)$data[ 'manufacturer_id' ];
        $mfgPart = $data[ 'mfg_part' ];
        $partDescription = $data[ 'part_description' ];
        $part_option_id = $data[ 'id' ];
        $qty = (int)$request->quantity;
        $qtyShip = '';
        $uom = $data[ 'uom' ];
        $note = $data[ 'note' ];
        $price = (double)$data[ 'dealer_price' ];
        $retail_price = (double)$data[ 'retail_price' ];
        $created = date('Y-m-d H:i:s');
        $updated = date('Y-m-d H:i:s');
        $year_id = $request->year_id;
        $model_id = $request->model_id;
        if ($year_id == null) {
            $year_id = 'null';
        }
        if ($model_id == null) {
            $model_id = 'null';
        }

        $partdata = DB::table('part_order')
                      ->select('data')
                      ->where('order_id', $request->order_id)->first();

        $item = (array)json_decode($partdata->data);

        array_push($item, $part_option_id);


        DB::insert("INSERT INTO `part_order_option` (`part_id`, `user_id`, `manufacturer_id`,`year_id`,`model_id`, `part_option_id`,`qty`, `qty_ship`, `price`,`retail_price`, `shipping`, `inv`, `created_at`, `updated_at` )
                                    VALUES($request->order_id, $user_id, $manufacturerId,$year_id,$model_id,$part_option_id, $qty,'$qtyShip', $price,$retail_price, '', '', '$created', '$updated')");

        $lastid = DB::getPdo()->lastInsertId();

        // 🧩 Part order option totals (with discount + final_price logic)
        $final_amounts = DB::table('part_order_option')
                           ->select(
                               DB::raw('
            CASE
                WHEN final_price IS NOT NULL AND final_price > 0
                    THEN (final_price * qty)
                WHEN discount_type = "percent" AND discount > 0
                    THEN GREATEST(
                        (price * qty) - ((price * qty) * (discount / 100)),
                        0
                    )
                WHEN discount_type = "flat" AND discount > 0
                    THEN GREATEST(
                        (price * qty) - discount,
                        0
                    )
                ELSE (price * qty)
            END AS sub_total
        ')
                           )
                           ->where('part_id', $request->order_id)
                           ->get();


// 🧩 Custom parts (same logic)
        $customparts = DB::table('parts_custom')
                         ->select(
                             DB::raw('
            CASE
                WHEN final_price IS NOT NULL AND final_price > 0
                    THEN (final_price * qty)
                WHEN discount_type = "percent" AND discount > 0
                    THEN GREATEST(
                        (price * qty) - ((price * qty) * (discount / 100)),
                        0
                    )
                WHEN discount_type = "flat" AND discount > 0
                    THEN GREATEST(
                        (price * qty) - discount,
                        0
                    )
                ELSE (price * qty)
            END AS sub_total
        ')
                         )
                         ->where('order_id', $request->order_id)
                         ->get();


// 🧮 Calculate final amount
        $final_amount = 0;

        foreach ($final_amounts as $f) {
            $final_amount += $f->sub_total;
        }

        foreach ($customparts as $custompart) {
            $final_amount += $custompart->sub_total;
        }


        $updateOrder = [
            'total'          => $final_amount,
            'description'    => 'Order ' . $request->order_id,
            'data'           => $item,
            'last_submitted' => $request->last_submitted,
            'updated_at'     => $request->last_submitted,
            // 'mfg_status'      => $request->manufacturer_status,
        ];


        $update = DB::table('part_order')->where('order_id', $request->order_id)->update($updateOrder);

        $invoicedata = [
            'amount'     => $final_amount,
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        $invoiceid = DB::table('part_invoice')->where('order_id', $request->order_id)->update($invoicedata);


        $logs = [
            'description'  => $partDescription,
            'mfg_part'     => $mfgPart,
            'qty'          => $qty,
            'uom'          => $uom,
            'mfg_comments' => $note,
            'price'        => $price,
            'retail_price' => $retail_price,
            'sub_total'    => $price * $qty,
        ];

        $partname = getPartName();
        $name = Auth::user()->name;
        $log = "$name Updated <b>'.$partname.' Order ID: $id</b><br>";

        $log .= '<hr>Description: <strong>' . $logs[ 'description' ] . '</strong><br>Mfg Part: <strong>' . $logs[ 'mfg_part' ] . '</strong><br>Quantity: <strong>' . $logs[ 'qty' ] .
            '</strong><br>UOM: <strong>' . $logs[ 'uom' ] . '</strong><br>Mfg Comment: <strong>' . $logs[ 'mfg_comments' ] . '</strong><br>
                Price: <strong>$' . $logs[ 'price' ] . '</strong> | Sub-Total <strong>$' . $logs[ 'sub_total' ] . '</strong><hr>';


        \OrderLogActivity::OrderaddToLog($log, $type = 'part', $id);


        $data = DB::table('part_order_option')
                  ->leftJoin('part_catalog_description', 'part_order_option.part_option_id', '=',
                      'part_catalog_description.id')
                  ->leftJoin('part_catalog_images', 'part_catalog_description.id', '=', 'part_catalog_images.option_id')
                  ->leftJoin('model_image_links', 'part_catalog_description.id', '=', 'model_image_links.option_id')
                  ->select(
                      'part_order_option.id',
                      'part_order_option.part_id',
                      'part_catalog_description.part_description',
                      'part_catalog_description.mfg_part',
                      'part_order_option.qty',
                      'part_order_option.qty_ship',
                      'part_catalog_description.uom',
                      'part_catalog_description.note',
                      'part_order_option.price as dealer_price',
                      'part_order_option.retail_price',
                      'part_order_option.discount',
                      'part_order_option.discount_type',
                      'part_order_option.final_price',
                      'part_order_option.shipping',
                      'part_order_option.inv',
                      'part_order_option.year_id',
                      'part_order_option.model_id',
                      DB::raw('COALESCE(part_catalog_images.filename, model_image_links.image_url) as image'),
                      'part_order_option.part_option_id',
                      'part_catalog_description.back_ordered',
                      // 🧮 Subtotal with full logic
                      DB::raw('
            CASE
                WHEN part_order_option.final_price IS NOT NULL AND part_order_option.final_price > 0
                    THEN (part_order_option.final_price * part_order_option.qty)
                WHEN part_order_option.discount_type = "percent" AND part_order_option.discount > 0
                    THEN GREATEST(
                        (part_order_option.price * part_order_option.qty)
                        - ((part_order_option.price * part_order_option.qty) * (part_order_option.discount / 100)),
                        0
                    )
                WHEN part_order_option.discount_type = "flat" AND part_order_option.discount > 0
                    THEN GREATEST(
                        (part_order_option.price * part_order_option.qty) - part_order_option.discount,
                        0
                    )
                ELSE (part_order_option.price * part_order_option.qty)
            END AS sub_total
        ')
                  )
                  ->where('part_order_option.id', $lastid)
                  ->first();


        return $data;
    }

    public function CatalogPartSearch(Request $request)
    {
        if ( !$request->ajax()) {
            return;
        }

        $manufacture_id = $request->partmanufacture;
        $year_id = $request->year_id;
        $model_id = $request->model_id;
        $category_id = $request->category_id;
        $user_id = $request->user_id;

        // Fetch user details and permissions
        $userDetails = DB::table('users')->find($user_id);

        $permission = DB::select("
        SELECT P.name AS PermissionName
        FROM model_has_roles ur
        INNER JOIN role_has_permissions rp ON ur.role_id = rp.role_id
        INNER JOIN permissions P ON rp.permission_id = P.id
        WHERE ur.model_id = ?
        AND P.name IN ('part-msrp-price', 'part-dealer-price')
        LIMIT 1
    ", [$user_id]);

        $permissionName = $permission[ 0 ]->PermissionName ?? null;

        // Parent/Child parts
        $parents = DB::table('parts_parent_childrelation')->pluck('parent_id')->unique()->toArray();
        $childs = DB::table('parts_parent_childrelation')->pluck('child_id')->unique()->toArray();

        $dealer_percent = json_decode($userDetails->part_dealer_percentage ?? '[]', true);
        $retail_percent = json_decode($userDetails->part_retail_percentage ?? '[]', true);

        $data = DB::table('part_catalog_description')
                  ->join('part_manu_year_cat_desc_relation',
                      function ($join) use ($manufacture_id, $year_id, $model_id, $category_id) {
                          $join->on('part_catalog_description.id', '=',
                              'part_manu_year_cat_desc_relation.part_desc_id');
                          if ($manufacture_id) {
                              $join->where('part_manu_year_cat_desc_relation.manufacture_id', $manufacture_id);
                          }
                          if ($year_id) {
                              $join->where('part_manu_year_cat_desc_relation.year_id', $year_id);
                          }
                          if ($model_id) {
                              $join->where('part_manu_year_cat_desc_relation.model_id', $model_id);
                          }
                          if ($category_id) {
                              $join->where('part_manu_year_cat_desc_relation.category_id', $category_id);
                          }
                      })
                  ->leftJoin('part_catalog_images', 'part_catalog_description.id', '=', 'part_catalog_images.option_id')
                  ->leftJoin('model_image_links', 'part_catalog_description.id', '=', 'model_image_links.option_id')
                  ->select('part_catalog_description.*',
                      'part_catalog_images.filename as catalog_image',
                      'model_image_links.image_url as model_image')
                  ->where('part_catalog_description.view', 1)
                  ->when($manufacture_id, function ($q) use ($manufacture_id) {
                      $q->where('part_catalog_description.manufacturer_id', $manufacture_id);
                  })
                  ->groupBy('part_manu_year_cat_desc_relation.part_desc_id');

        return DataTables::of($data)
                         ->addIndexColumn()
                         ->setRowId(function ($row) {
                             return 'specs_' . $row->id;
                         })
                         ->filter(function ($query) use ($request) {
                             if ( !empty($request->get('search'))) {
                                 $search = $request->get('search')[ 'value' ] ?? null;
                                 if ($search) {
                                     $query->where(function ($q) use ($search) {
                                         $q->orWhere('part_catalog_description.dc_part_id', 'like', "%{$search}%")
                                           ->orWhere('part_catalog_description.mfg_part', 'like', "%{$search}%")
                                           ->orWhere('part_catalog_description.part_description', 'like', "%{$search}%")
                                           ->orWhere('part_catalog_description.note', 'like', "%{$search}%")
                                           ->orWhere('part_catalog_description.msrp', 'like', "%{$search}%")
                                           ->orWhere('part_catalog_description.dealer_price', 'like', "%{$search}%");
                                     });
                                 }
                             }
                         })
                         ->editColumn('category', function ($row) {
                             return optional(DB::table('part_catalog_category')->find($row->category_id))->category ?? '';
                         })
                         ->editColumn('image', function ($row) {
                             if ($row->catalog_image || $row->model_image) {
                                 return '<a id="show-image" data-item-id="' . $row->id . '" title="' . e($row->part_description) . '"><i class="fas fa-paperclip"></i></a>';
                             }

                             return '';
                         })
                         ->editColumn('price', function ($row) use ($dealer_percent, $retail_percent, $permissionName) {
                             $finalPrice = 0;

                             if ($permissionName === 'part-msrp-price') {
                                 $rate = $retail_percent[ $row->manufacturer_id ] ?? 0;
                                 $finalPrice = $row->msrp + (($rate / 100) * $row->msrp);
                             } elseif ($permissionName === 'part-dealer-price') {
                                 $rate = $dealer_percent[ $row->manufacturer_id ] ?? 0;
                                 $finalPrice = $row->dealer_price + (($rate / 100) * $row->dealer_price);
                             } else {
                                 $rate = $dealer_percent[ $row->manufacturer_id ] ?? 0;
                                 $finalPrice = $row->dealer_price + (($rate / 100) * $row->dealer_price);
                             }

                             return number_format((float)$finalPrice, 2, '.', '');
                         })
                         ->addColumn('action', function ($row) {
                             return '<a id="add-item-pc" data-item-id="' . $row->id . '" title="Add"><i class="fas fa-plus fa-2x"></i></a>';
                         })
                         ->addColumn('parentchild', function ($row) use ($parents, $childs) {
                             if (in_array($row->id, $parents)) {
                                 return '<span>C</span>';
                             }
                             if (in_array($row->id, $childs)) {
                                 return '<span>P</span>';
                             }

                             return '';
                         })
                         ->rawColumns(['image', 'action', 'parentchild'])
                         ->make(true);
    }


    public function FetchChild(Request $request)
    {

        if ($request->ajax()) {

            $parent_id = $request->part_id;

            $user_id = $request->user_id;
            $userDetails = DB::table('users')
                             ->select('*')
                             ->where('id', $user_id)->first();


            $permisson = DB::select("SELECT R.name AS RoleName ,P.id As PermissionID, P.name AS PermissionName FROM model_has_roles ur
                                            INNER JOIN roles R on ur.role_id = R.id
                                            INNER JOIN role_has_permissions rp on R.id = rp.role_id
                                            INNER JOIN permissions P on rp.Permission_id = P.id
                                            WHERE ur.model_id = $user_id and (P.name = 'part-msrp-price' or P.name = 'part-dealer-price')");

            $childs = DB::table('parts_parent_childrelation')
                        ->where('parent_id', $parent_id)->pluck('child_id')->toArray();

            $parents = DB::table('parts_parent_childrelation')
                         ->where('child_id', $parent_id)->pluck('parent_id')->toArray();
            if (count($parents) == 0 && count($childs) == 0) {

                return;
            }

            $html = '<ul class="nav nav-tabs" id="myTab" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="Child-tab" data-toggle="tab" href="#childdiv" role="tab"
                               aria-controls="home" aria-selected="true">
                               Child Parts
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="Parent-tab" data-toggle="tab" href="#schedulediv" role="tab"
                               aria-controls="schedule" aria-selected="false">Parent Parts</a>
                        </li>

                    </ul>
                    <div class="tab-content" id="myTabContent">';
            $childhtml = '<div class="tab-pane fade show active" id="childdiv" role="tabpanel" aria-labelledby="Child-tab">';
            if (count($childs) > 0) {
                $partname = getPartName();
                $childhtml .= '<table class="table" id="part_desc_child"><thead class="thead-dark"><tr><th></th><th></th><th></th><th></th><th>DC Part ID</th>       <th>Mfg Part#</th><th>Category</th><th>' . $partname . ' Description</th><th>Note</th><th>UOM</th><th>Qty</th><th>Price</th><th></th></tr></thead><tbody>';

                foreach ($childs as $child) {

                    if ($child > 0) {

                        if ($permisson[ 0 ]->PermissionName == "part-msrp-price") {


                            $row = DB::table('part_catalog_description')
                                     ->join('part_catalog_category', 'part_catalog_category.id', '=',
                                         'part_catalog_description.category_id')
                                     ->select('part_catalog_description.id', 'part_catalog_description.manufacturer_id',
                                         'part_catalog_description.dc_part_id', 'part_catalog_description.mfg_part',
                                         'part_catalog_description.part_description',
                                         'part_catalog_description.superseded',
                                         'part_catalog_description.note', 'part_catalog_description.uom',
                                         'part_catalog_description.qty', 'part_catalog_description.msrp',
                                         'part_catalog_description.image', 'part_catalog_category.category')
                                     ->where('part_catalog_description.id', $child)
                                     ->first();
                            $finalPrice = 0;
                            $finalPriceretail = 0;
                            // Get existing boat base percentage data (stored as JSON in the database)
                            $part_dealer_percentage = json_decode(@$userDetails->part_dealer_percentage, true) ?? [];

                            $part_retail_percentage = json_decode(@$userDetails->part_retail_percentage, true) ?? [];

                            if (isset($part_dealer_percentage) && array_key_exists($row->manufacturer_id,
                                    $part_dealer_percentage)) {

                                $priced = ($part_dealer_percentage[ $row->manufacturer_id ] / 100) * $row->msrp;
                                $finalPrice = ($row->dealer_price) + $priced;


                            }


                        } elseif ($permisson[ 0 ]->PermissionName == 'part-dealer-price') {


                            $row = DB::table('part_catalog_description')
                                     ->join('part_catalog_category', 'part_catalog_category.id', '=',
                                         'part_catalog_description.category_id')
                                     ->select('part_catalog_description.id', 'part_catalog_description.manufacturer_id',
                                         'part_catalog_description.dc_part_id', 'part_catalog_description.mfg_part',
                                         'part_catalog_description.part_description',
                                         'part_catalog_description.superseded',
                                         'part_catalog_description.note', 'part_catalog_description.uom',
                                         'part_catalog_description.qty', 'part_catalog_description.dealer_price',
                                         'part_catalog_description.image', 'part_catalog_category.category')
                                     ->where('part_catalog_description.id', $child)
                                     ->first();

                            $finalPrice = 0;
                            $finalPriceretail = 0;
                            // Get existing boat base percentage data (stored as JSON in the database)
                            $part_dealer_percentage = json_decode(@$userDetails->part_dealer_percentage, true) ?? [];

                            $part_retail_percentage = json_decode(@$userDetails->part_retail_percentage, true) ?? [];

                            if (isset($part_dealer_percentage) && array_key_exists($row->manufacturer_id,
                                    $part_dealer_percentage)) {

                                $priced = ($part_dealer_percentage[ $row->manufacturer_id ] / 100) * $row->dealer_price;
                                $finalPrice = ($row->dealer_price) + $priced;


                            }


                        } else {

                            $row = DB::table('part_catalog_description')
                                     ->join('part_catalog_category', 'part_catalog_category.id', '=',
                                         'part_catalog_description.category_id')
                                     ->select('part_catalog_description.id', 'part_catalog_description.manufacturer_id',
                                         'part_catalog_description.dc_part_id', 'part_catalog_description.mfg_part',
                                         'part_catalog_description.part_description',
                                         'part_catalog_description.superseded',
                                         'part_catalog_description.note', 'part_catalog_description.uom',
                                         'part_catalog_description.qty', 'part_catalog_description.dealer_price',
                                         'part_catalog_description.image', 'part_catalog_category.category')
                                     ->where('part_catalog_description.id', $child)
                                     ->first();

                            $finalPrice = 0;
                            $finalPriceretail = 0;
                            // Get existing boat base percentage data (stored as JSON in the database)
                            $part_dealer_percentage = json_decode(@$userDetails->part_dealer_percentage, true) ?? [];

                            $part_retail_percentage = json_decode(@$userDetails->part_retail_percentage, true) ?? [];

                            if (isset($part_dealer_percentage) && array_key_exists($row->manufacturer_id,
                                    $part_dealer_percentage)) {

                                $priced = ($part_dealer_percentage[ $row->manufacturer_id ] / 100) * $row->dealer_price;
                                $finalPrice = ($row->dealer_price) + $priced;


                            }

                        }
                        $image = '';
                        if (@$row->image) {
                            /*return '<a id="show-image" data-item-id="' . $row->id . '" title="' . $row->part_description . '" target="_blank" href="/partfile/download/' . $row->id . '"><i class="fas fa-image"></i></a>';*/

                            $image = '<a id="show-image" data-item-id="' . $row->id . '" title="' . $row->part_description . '"><i class="fas fa-paperclip"></i></a>';

                        }
                        $childhtml .= '<tr id="specs_' . $row->id . '" class="data-row odd"><td></td><td></td><td>' . $row->id . '</td><td>' . $image . '</td><td>' . $row->dc_part_id . '</td><td>' . $row->mfg_part . '</td><td>' . $row->category . '</td><td class=" description">' . $row->part_description . '</td><td class=" note">' . $row->note . '</td><td class=" uom">' . $row->uom . '</td><td>' . $row->qty . '</td><td class="">' . $finalPrice . '</td><td><a id="add-item-pc" data-item-id="' . $row->id . '" title="Add"><i class="fas fa-plus fa-2x"></i></a></td></tr>';

                    }
                }
                $childhtml .= "</tbody></table>";

            }
            $childhtml .= "</div>";

            $parenthtml = '<div class="tab-pane fade" id="schedulediv" role="tabpanel" aria-labelledby="Parent-tab">';
            if (count($parents) > 0) {
                $partname = getPartName();
                $parenthtml .= '<table class="table" id="part_desc_child"><thead class="thead-dark"><tr><th></th><th></th><th></th><th></th><th>DC Part ID</th>       <th>Mfg Part#</th><th>Category</th><th>' . $partname . ' Description</th><th>Note</th><th>UOM</th><th>Qty</th><th>Price</th><th></th></tr></thead><tbody>';
                foreach ($parents as $child) {

                    if ($permisson[ 0 ]->PermissionName == "part-msrp-price") {


                        $row = DB::table('part_catalog_description')
                                 ->join('part_catalog_category', 'part_catalog_category.id', '=',
                                     'part_catalog_description.category_id')
                                 ->select('part_catalog_description.id', 'part_catalog_description.manufacturer_id',
                                     'part_catalog_description.dc_part_id', 'part_catalog_description.mfg_part',
                                     'part_catalog_description.part_description', 'part_catalog_description.superseded',
                                     'part_catalog_description.note', 'part_catalog_description.uom',
                                     'part_catalog_description.qty', 'part_catalog_description.msrp',
                                     'part_catalog_description.image', 'part_catalog_category.category')
                                 ->where('part_catalog_description.id', $child)
                                 ->first();
                        $finalPrice = 0;
                        $finalPriceretail = 0;
                        // Get existing boat base percentage data (stored as JSON in the database)
                        $part_dealer_percentage = json_decode(@$userDetails->part_dealer_percentage, true) ?? [];

                        $part_retail_percentage = json_decode(@$userDetails->part_retail_percentage, true) ?? [];

                        if (isset($part_dealer_percentage) && array_key_exists($row->manufacturer_id,
                                $part_dealer_percentage)) {

                            $priced = ($part_dealer_percentage[ $row->manufacturer_id ] / 100) * $row->msrp;
                            $finalPrice = ($row->dealer_price) + $priced;


                        }


                    } elseif ($permisson[ 0 ]->PermissionName == 'part-dealer-price') {


                        $row = DB::table('part_catalog_description')
                                 ->join('part_catalog_category', 'part_catalog_category.id', '=',
                                     'part_catalog_description.category_id')
                                 ->select('part_catalog_description.id', 'part_catalog_description.manufacturer_id',
                                     'part_catalog_description.dc_part_id', 'part_catalog_description.mfg_part',
                                     'part_catalog_description.part_description', 'part_catalog_description.superseded',
                                     'part_catalog_description.note', 'part_catalog_description.uom',
                                     'part_catalog_description.qty', 'part_catalog_description.dealer_price',
                                     'part_catalog_description.image', 'part_catalog_category.category')
                                 ->where('part_catalog_description.id', $child)
                                 ->first();

                        $finalPrice = 0;
                        $finalPriceretail = 0;
                        // Get existing boat base percentage data (stored as JSON in the database)
                        $part_dealer_percentage = json_decode(@$userDetails->part_dealer_percentage, true) ?? [];

                        $part_retail_percentage = json_decode(@$userDetails->part_retail_percentage, true) ?? [];

                        if (isset($part_dealer_percentage) && array_key_exists($row->manufacturer_id,
                                $part_dealer_percentage)) {

                            $priced = ($part_dealer_percentage[ $row->manufacturer_id ] / 100) * $row->dealer_price;
                            $finalPrice = ($row->dealer_price) + $priced;


                        }


                    } else {

                        $row = DB::table('part_catalog_description')
                                 ->join('part_catalog_category', 'part_catalog_category.id', '=',
                                     'part_catalog_description.category_id')
                                 ->select('part_catalog_description.id', 'part_catalog_description.manufacturer_id',
                                     'part_catalog_description.dc_part_id', 'part_catalog_description.mfg_part',
                                     'part_catalog_description.part_description', 'part_catalog_description.superseded',
                                     'part_catalog_description.note', 'part_catalog_description.uom',
                                     'part_catalog_description.qty', 'part_catalog_description.dealer_price',
                                     'part_catalog_description.image', 'part_catalog_category.category')
                                 ->where('part_catalog_description.id', $child)
                                 ->first();

                        $finalPrice = 0;
                        $finalPriceretail = 0;
                        // Get existing boat base percentage data (stored as JSON in the database)
                        $part_dealer_percentage = json_decode(@$userDetails->part_dealer_percentage, true) ?? [];

                        $part_retail_percentage = json_decode(@$userDetails->part_retail_percentage, true) ?? [];

                        if (isset($part_dealer_percentage) && array_key_exists($row->manufacturer_id,
                                $part_dealer_percentage)) {

                            $priced = ($part_dealer_percentage[ $row->manufacturer_id ] / 100) * $row->dealer_price;
                            $finalPrice = ($row->dealer_price) + $priced;


                        }


                    }
                    $image = '';
                    if ($row->image) {
                        /*return '<a id="show-image" data-item-id="' . $row->id . '" title="' . $row->part_description . '" target="_blank" href="/partfile/download/' . $row->id . '"><i class="fas fa-image"></i></a>';*/

                        $image = '<a id="show-image" data-item-id="' . $row->id . '" title="' . $row->part_description . '" ><i class="fas fa-paperclip"></i></a>';

                    }
                    $parenthtml .= '<tr id="specs_' . $row->id . '" class="data-row odd"><td></td><td></td><td>' . $row->id . '</td><td>' . $image . '</td><td>' . $row->dc_part_id . '</td><td>' . $row->mfg_part . '</td><td>' . $row->category . '</td><td class=" description">' . $row->part_description . '</td><td class=" note">' . $row->note . '</td><td class=" uom">' . $row->uom . '</td><td>' . $row->qty . '</td><td class="">' . $finalPrice . '</td><td><a id="add-item-pc" data-item-id="' . $row->id . '" title="Add"><i class="fas fa-plus fa-2x"></i></a></td></tr>';

                }

                $parenthtml .= "</tbody></table>";
            }
            $parenthtml .= "</div>";

            $html .= $childhtml;
            $html .= $parenthtml;

            return $html;
            die;

        }

    }

    /**
     * To Restore the Part
     *
     * @param Request $request
     * @return int
     */
    public function restoreOrders(Request $request)
    {
        $partname = getPartName();
        $log = Auth::user()->name . " Restored <b>'.$partname.' Order ID: " . $request->id . "</b>";

        \OrderLogActivity::OrderaddToLog($log, 'part', $request->id, Auth::id());

        DB::table('part_order')
          ->where(['order_id' => $request->id])
          ->update(
              [
                  'delete_status' => 0,
                  'updated_at'    => date('Y-m-d h:i:s'),
              ]
          );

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
        $partname = getPartName();
        $invoice = DB::table('part_invoice')->select('id')->where(['order_id' => $request->id])->first();
        $log = Auth::user()->name . " Permanently Deleted the <b>'.$partname.' Order ID: " . $request->id . "</b> and <b> Invoice ID: " . $invoice->id . "</b>";

        DB::table('part_order')->where(['order_id' => $request->id])->delete();
        DB::table('part_order_option')->where(['part_id' => $request->id])->delete();
        DB::table('part_invoice')->where(['order_id' => $request->id])->delete();
        DB::table('part_notes')->where(['part_id' => $request->id])->delete();

        \OrderLogActivity::OrderaddToLog($log, 'part', $request->id, Auth::id());
        $request->session()->flash('success',
            $partname . ' Order ' . $request->id . ' Permanently Deleted successfully.');

        return response()->json($request);
    }

    public function print(Request $request, $id)
    {

        $tier_id = Session::get('tier_id');
        $tiers = DB::connection('master')->table('tiers')->where('id', $tier_id)->get()->first();
        if (@$tiers->parts_management == "No") {
            abort(503, 'User does not have the right permissions.');

        }
        $partorder = DB::table('part_order')
                       ->select('part_order.*')
                       ->where('order_id', $id)
                       ->first();

        $assigned_dealers = DB::table('users_dealer_mapping')->select('*')->where('user_id', '=', Auth::id())->first();
        $dealer_list = json_decode(@$assigned_dealers->dealers);

        if (Auth::user()->hasRole('SuperAdmin') || Auth::user()->hasRole('master')) {

            //DO Nothing
        } else {

            if (isset($dealer_list) && is_array($dealer_list) && in_array($partorder->user_id, $dealer_list)) {

            } else {
                abort(403);
            }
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

                            // 🧮 Final, safe subtotal logic
                            DB::raw('
            CASE
                WHEN part_order_option.final_price IS NOT NULL AND part_order_option.final_price > 0
                    THEN (part_order_option.final_price * part_order_option.qty)
                WHEN part_order_option.discount_type = "percent" AND part_order_option.discount > 0
                    THEN GREATEST(
                        (part_order_option.price * part_order_option.qty)
                        - ((part_order_option.price * part_order_option.qty) * (part_order_option.discount / 100)),
                        0
                    )
                WHEN part_order_option.discount_type = "flat" AND part_order_option.discount > 0
                    THEN GREATEST(
                        (part_order_option.price * part_order_option.qty) - part_order_option.discount,
                        0
                    )
                ELSE (part_order_option.price * part_order_option.qty)
            END AS sub_total
        ')
                        )
                        ->where('part_order_option.part_id', $id)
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


// 🔹 Custom parts (exact same logic)
        $customparts = DB::table('parts_custom')
                         ->select(
                             'parts_custom.*',
                             DB::raw('
            CASE
                WHEN parts_custom.final_price IS NOT NULL AND parts_custom.final_price > 0
                    THEN (parts_custom.final_price * parts_custom.qty)
                WHEN parts_custom.discount_type = "percent" AND parts_custom.discount > 0
                    THEN GREATEST(
                        (parts_custom.price * parts_custom.qty)
                        - ((parts_custom.price * parts_custom.qty) * (parts_custom.discount / 100)),
                        0
                    )
                WHEN parts_custom.discount_type = "flat" AND parts_custom.discount > 0
                    THEN GREATEST(
                        (parts_custom.price * parts_custom.qty) - parts_custom.discount,
                        0
                    )
                ELSE (parts_custom.price * parts_custom.qty)
            END AS sub_total
        ')
                         )
                         ->where('order_id', $id)
                         ->get()
                         ->toArray();


// 🧾 Totals
        $total_parts = 0;
        $totalretailparts = 0;

        foreach ($partOption as $partoption) {
            $total_parts += (float)$partoption->sub_total;
            $totalretailparts += ($partoption->retail_price ?? 0) * ($partoption->qty ?? 1);
        }

        if (is_array($customparts)) {
            foreach ($customparts as $custompart) {
                $total_parts += (float)$custompart->sub_total;
                $totalretailparts += ($custompart->retail_price ?? 0) * ($custompart->qty ?? 1);
            }
        }


        $data = json_decode($partorder->data, true);

        $shipping_costs = DB::table('part_shipping_cost')->select('part_shipping_cost.*',
            'users.name')->join('users', 'part_shipping_cost.created_by', '=', 'users.id')
                            ->where('part_shipping_cost.part_id', $id)
            //  ->whereIn('warranty_shipping_cost.created_by', $userids)
                            ->get()->toArray();

        $total_shipping_cost = 0;
        if (count($shipping_costs) > 0) {


            foreach ($shipping_costs as $shipping_cost) {

                $total_shipping_cost = $total_shipping_cost + $shipping_cost->cost;
            }
        }

        $total_amount = $total_parts + $total_shipping_cost;

        $invoice = DB::table('part_invoice')
                     ->select('*')
                     ->where('order_id', $id)
                     ->get()->first();

        if ($invoice) {
            $transactions = DB::table('part_transactions')
                              ->where('invoice_id', $invoice->id)
                              ->get()->toArray();

            $refundtransactions = DB::table('part_refund_transactions')
                                    ->where('invoice_id', $invoice->id)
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
        } else {

            $balance_amount = $total_amount;
            $transactions = array();
            $refundtransactions = array();
        }

        $deposit = $total_amount - $balance_amount;

        $parentusercheck = User::find($partorder->user_id);

        if ($parentusercheck->parent_company == 0) {

            $parentid = $partorder->user_id;
        } else {

            $parentid = $parentusercheck->parent_company;
        }

        $billing = DB::table('users')
                     ->select('users.id', 'users.name as shipping_name', 'address', 'countries.name as country',
                         'state', 'city', 'zip', 'phone')
                     ->join('countries', 'countries.id', '=', 'users.country')
                     ->where(['users.id' => $parentid])->first();


        if ($partorder->shipping == 0) {
            $shipping = DB::table('users')
                          ->select('users.id', 'users.name  as shipping_name', 'address', 'countries.name as country',
                              'state', 'city', 'zip', 'phone')
                          ->join('countries', 'countries.id', '=', 'users.country')
                          ->where(['users.id' => $parentid])->first();
        } else {

            $shipping = DB::table('users_shipping_address')
                          ->select('users_shipping_address.id', 'user_id', 'shipping_name', 'address',
                              'city', 'state',
                              'countries.name as country', 'users_shipping_address.method',
                              'zip', 'phone', 'carrier', 'comment', 'default')
                          ->join('countries', 'countries.id', '=', 'users_shipping_address.country')
                          ->join('shipping_method', 'shipping_method.id', '=',
                              'users_shipping_address.method')
                          ->where([
                              // 'users_shipping_address.user_id' => $parentid,
                              'users_shipping_address.id' => $partorder->shipping
                          ])->first();
        }

        return view('parts.admin-dashboard.print', [
            'order'               => $partorder,
            'part_option'         => $partOption,
            'data'                => $data,
            'total_cost'          => $total_amount,
            'balance_amount'      => $balance_amount,
            'transactions'        => $transactions,
            'refundtransactions'  => $refundtransactions,
            'deposit'             => $deposit,
            'shipping_costs'      => $shipping_costs,
            'total_shipping_cost' => $total_shipping_cost,
            'shipping'            => $shipping,
            'billing'             => $billing,
            'total_parts'         => $total_parts,
            'aud_diposit'         => $aud_diposit,
            'totalretailparts'    => $totalretailparts,
            'customparts'         => $customparts,
        ]);

    }

    public function pdf(Request $request, $id)
    {

        $tier_id = Session::get('tier_id');
        $tiers = DB::connection('master')->table('tiers')->where('id', $tier_id)->get()->first();
        if (@$tiers->parts_management == "No") {
            abort(503, 'User does not have the right permissions.');

        }

        $partorder = DB::table('part_order')
                       ->select('part_order.*')
                       ->where('order_id', $id)
                       ->first();

        $assigned_dealers = DB::table('users_dealer_mapping')->select('*')->where('user_id', '=', Auth::id())->first();
        $dealer_list = json_decode(@$assigned_dealers->dealers);

        if (Auth::user()->hasRole('SuperAdmin') || Auth::user()->hasRole('master')) {

            //DO Nothing
        } else {

            if (isset($dealer_list) && is_array($dealer_list) && in_array($partorder->user_id, $dealer_list)) {

            } else {
                abort(403);
            }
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

                            // 🧮 Final, safe subtotal logic
                            DB::raw('
            CASE
                WHEN part_order_option.final_price IS NOT NULL AND part_order_option.final_price > 0
                    THEN (part_order_option.final_price * part_order_option.qty)
                WHEN part_order_option.discount_type = "percent" AND part_order_option.discount > 0
                    THEN GREATEST(
                        (part_order_option.price * part_order_option.qty)
                        - ((part_order_option.price * part_order_option.qty) * (part_order_option.discount / 100)),
                        0
                    )
                WHEN part_order_option.discount_type = "flat" AND part_order_option.discount > 0
                    THEN GREATEST(
                        (part_order_option.price * part_order_option.qty) - part_order_option.discount,
                        0
                    )
                ELSE (part_order_option.price * part_order_option.qty)
            END AS sub_total
        ')
                        )
                        ->where('part_order_option.part_id', $id)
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


// 🔹 Custom parts (exact same logic)
        $customparts = DB::table('parts_custom')
                         ->select(
                             'parts_custom.*',
                             DB::raw('
            CASE
                WHEN parts_custom.final_price IS NOT NULL AND parts_custom.final_price > 0
                    THEN (parts_custom.final_price * parts_custom.qty)
                WHEN parts_custom.discount_type = "percent" AND parts_custom.discount > 0
                    THEN GREATEST(
                        (parts_custom.price * parts_custom.qty)
                        - ((parts_custom.price * parts_custom.qty) * (parts_custom.discount / 100)),
                        0
                    )
                WHEN parts_custom.discount_type = "flat" AND parts_custom.discount > 0
                    THEN GREATEST(
                        (parts_custom.price * parts_custom.qty) - parts_custom.discount,
                        0
                    )
                ELSE (parts_custom.price * parts_custom.qty)
            END AS sub_total
        ')
                         )
                         ->where('order_id', $id)
                         ->get()
                         ->toArray();


// 🧾 Totals
        $total_parts = 0;
        $totalretailparts = 0;

        foreach ($partOption as $partoption) {
            $total_parts += (float)$partoption->sub_total;
            $totalretailparts += ($partoption->retail_price ?? 0) * ($partoption->qty ?? 1);
        }

        if (is_array($customparts)) {
            foreach ($customparts as $custompart) {
                $total_parts += (float)$custompart->sub_total;
                $totalretailparts += ($custompart->retail_price ?? 0) * ($custompart->qty ?? 1);
            }
        }


        $data = json_decode($partorder->data, true);

        $shipping_costs = DB::table('part_shipping_cost')->select('part_shipping_cost.*',
            'users.name')->join('users', 'part_shipping_cost.created_by', '=', 'users.id')
                            ->where('part_shipping_cost.part_id', $id)
            //  ->whereIn('warranty_shipping_cost.created_by', $userids)
                            ->get()->toArray();

        $total_shipping_cost = 0;
        if (count($shipping_costs) > 0) {


            foreach ($shipping_costs as $shipping_cost) {

                $total_shipping_cost = $total_shipping_cost + $shipping_cost->cost;
            }
        }

        $total_amount = $total_parts + $total_shipping_cost;

        $invoice = DB::table('part_invoice')
                     ->select('*')
                     ->where('order_id', $id)
                     ->get()->first();

        if ($invoice) {
            $transactions = DB::table('part_transactions')
                              ->where('invoice_id', $invoice->id)
                              ->get()->toArray();

            $refundtransactions = DB::table('part_refund_transactions')
                                    ->where('invoice_id', $invoice->id)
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
        } else {

            $balance_amount = $total_amount;
            $transactions = array();
            $refundtransactions = array();
        }

        $deposit = $total_amount - $balance_amount;
        $organizationkey = Session::get('organization_key');
        $env = env('AWS_SERVER') . '/' . $organizationkey;
        $boats = DB::table('part_manufacturer')
                   ->where('name', 'LIKE', '%' . $partorder->manufacturer_name . '%')->get()->toArray();

        $bucketimagelogo = '';
        if ($boats[ 0 ]->part_logo != "") {
            $imagepath = $env . '/partslogo/' . $boats[ 0 ]->part_logo;
            $bucketimagelogo = Storage::disk('s3')->temporaryUrl(
                $imagepath, Carbon::now()->addMinutes(3)
            );
        }
        $parentusercheck = User::find($partorder->user_id);
        $country = DB::table('countries')->select('id', 'name', 'sortname')->where('id',
            $parentusercheck->country)->first();


        if ($parentusercheck->parent_company == 0) {

            $parentid = $partorder->user_id;
        } else {

            $parentid = $parentusercheck->parent_company;
        }
        $billing = DB::table('users')
                     ->select('users.id', 'users.name as shipping_name', 'address', 'countries.name as country',
                         'state', 'city', 'zip', 'phone')
                     ->join('countries', 'countries.id', '=', 'users.country')
                     ->where(['users.id' => $parentid])->first();


        if ($partorder->shipping == 0) {
            $shipping = DB::table('users')
                          ->select('users.id', 'users.name  as shipping_name', 'address', 'countries.name as country',
                              'state', 'city', 'zip', 'phone')
                          ->join('countries', 'countries.id', '=', 'users.country')
                          ->where(['users.id' => $parentid])->first();
        } else {

            $shipping = DB::table('users_shipping_address')
                          ->select('users_shipping_address.id', 'user_id', 'shipping_name', 'address',
                              'city', 'state',
                              'countries.name as country', 'users_shipping_address.method',
                              'zip', 'phone', 'carrier', 'comment', 'default')
                          ->join('countries', 'countries.id', '=', 'users_shipping_address.country')
                          ->join('shipping_method', 'shipping_method.id', '=',
                              'users_shipping_address.method')
                          ->where([
                              //    'users_shipping_address.user_id' => $parentid,
                              'users_shipping_address.id' => $partorder->shipping
                          ])->first();
        }

        $user = \auth()->user();
        $pdf = PDF::loadView('parts.admin-dashboard.pdf',
            [
                'order'               => $partorder,
                'part_option'         => $partOption,
                'data'                => $data,
                'total_cost'          => $total_amount,
                'balance_amount'      => $balance_amount,
                'transactions'        => $transactions,
                'refundtransactions'  => $refundtransactions,
                'deposit'             => $deposit,
                'shipping_costs'      => $shipping_costs,
                'total_shipping_cost' => $total_shipping_cost,
                'bucketimagelogo'     => $bucketimagelogo,
                'country'             => $country,
                'parentusercheck'     => $parentusercheck,
                'user'                => $user,
                'shipping'            => $shipping,
                'billing'             => $billing,
                'total_parts'         => $total_parts,
                'aud_diposit'         => $aud_diposit,
                'invoice'             => $invoice,
                'totalretailparts'    => $totalretailparts,
                'customparts'         => $customparts,
            ]);


        // return $pdf->stream();

        return $pdf->download(env('APP_INVOICE_URL') . $id . '_' . time() . '.pdf');
    }

    public function invoicepdf(Request $request, $id)
    {

        $tier_id = Session::get('tier_id');
        $tiers = DB::connection('master')->table('tiers')->where('id', $tier_id)->get()->first();
        if (@$tiers->parts_management == "No") {
            abort(503, 'User does not have the right permissions.');

        }
        $partorder = DB::table('part_order')
                       ->select('part_order.*')
                       ->where('order_id', $id)
                       ->first();

        $assigned_dealers = DB::table('users_dealer_mapping')->select('*')->where('user_id', '=', Auth::id())->first();
        $dealer_list = json_decode(@$assigned_dealers->dealers);

        if (Auth::user()->hasRole('SuperAdmin') || Auth::user()->hasRole('master') || Auth::user()->hasRole('Dealer')) {

            //DO Nothing
        } else {

            if (isset($dealer_list) && is_array($dealer_list) && in_array($partorder->user_id, $dealer_list)) {

            } else {
                abort(403);
            }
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

                            // 🧮 Final, safe subtotal logic
                            DB::raw('
            CASE
                WHEN part_order_option.final_price IS NOT NULL AND part_order_option.final_price > 0
                    THEN (part_order_option.final_price * part_order_option.qty)
                WHEN part_order_option.discount_type = "percent" AND part_order_option.discount > 0
                    THEN GREATEST(
                        (part_order_option.price * part_order_option.qty)
                        - ((part_order_option.price * part_order_option.qty) * (part_order_option.discount / 100)),
                        0
                    )
                WHEN part_order_option.discount_type = "flat" AND part_order_option.discount > 0
                    THEN GREATEST(
                        (part_order_option.price * part_order_option.qty) - part_order_option.discount,
                        0
                    )
                ELSE (part_order_option.price * part_order_option.qty)
            END AS sub_total
        ')
                        )
                        ->where('part_order_option.part_id', $id)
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


// 🔹 Custom parts (exact same logic)
        $customparts = DB::table('parts_custom')
                         ->select(
                             'parts_custom.*',
                             DB::raw('
            CASE
                WHEN parts_custom.final_price IS NOT NULL AND parts_custom.final_price > 0
                    THEN (parts_custom.final_price * parts_custom.qty)
                WHEN parts_custom.discount_type = "percent" AND parts_custom.discount > 0
                    THEN GREATEST(
                        (parts_custom.price * parts_custom.qty)
                        - ((parts_custom.price * parts_custom.qty) * (parts_custom.discount / 100)),
                        0
                    )
                WHEN parts_custom.discount_type = "flat" AND parts_custom.discount > 0
                    THEN GREATEST(
                        (parts_custom.price * parts_custom.qty) - parts_custom.discount,
                        0
                    )
                ELSE (parts_custom.price * parts_custom.qty)
            END AS sub_total
        ')
                         )
                         ->where('order_id', $id)
                         ->get()
                         ->toArray();


// 🧾 Totals
        $total_parts = 0;
        $total_retail_parts = 0;

        foreach ($partOption as $partoption) {
            $total_parts += (float)$partoption->sub_total;
            $total_retail_parts += ($partoption->retail_price ?? 0) * ($partoption->qty ?? 1);
        }

        if (is_array($customparts)) {
            foreach ($customparts as $custompart) {
                $total_parts += (float)$custompart->sub_total;
                $total_retail_parts += ($custompart->retail_price ?? 0) * ($custompart->qty ?? 1);
            }
        }


        $data = json_decode($partorder->data, true);

        $shipping_costs = DB::table('part_shipping_cost')->select('part_shipping_cost.*',
            'users.name')->join('users', 'part_shipping_cost.created_by', '=', 'users.id')
                            ->where('part_shipping_cost.part_id', $id)
            //  ->whereIn('warranty_shipping_cost.created_by', $userids)
                            ->get()->toArray();

        $total_shipping_cost = 0;
        if (count($shipping_costs) > 0) {


            foreach ($shipping_costs as $shipping_cost) {

                $total_shipping_cost = $total_shipping_cost + $shipping_cost->cost;
            }
        }

        $total_amount = $total_parts + $total_shipping_cost;

        $invoice = DB::table('part_invoice')
                     ->select('*')
                     ->where('order_id', $id)
                     ->get()->first();

        if ($invoice) {
            $transactions = DB::table('part_transactions')
                              ->where('invoice_id', $invoice->id)
                              ->get()->toArray();

            $refundtransactions = DB::table('part_refund_transactions')
                                    ->where('invoice_id', $invoice->id)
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
        } else {

            $balance_amount = $total_amount;
            $transactions = array();
            $refundtransactions = array();
        }

        $deposit = $total_amount - $balance_amount;
        $organizationkey = Session::get('organization_key');
        $env = env('AWS_SERVER') . '/' . $organizationkey;
        $boats = DB::table('part_manufacturer')
                   ->where('name', 'LIKE', '%' . $partorder->manufacturer_name . '%')->get()->first();

        // $bankaccounts = DB::table('bankaccounts')->where('id',$boats->bankaccount_id)->get()->first();

        /* $bucketimagelogo = '';
         if (@$boats->part_logo != "") {
             $imagepath = $env . '/partslogo/' . @$boats->part_logo;
             $bucketimagelogo = Storage::disk('s3')->temporaryUrl(
                 $imagepath, Carbon::now()->addMinutes(3)
             );
         }*/
        $parentusercheck = User::find($partorder->user_id);
        $country = DB::table('countries')->select('id', 'name', 'sortname')->where('id',
            $parentusercheck->country)->first();


        if ($parentusercheck->parent_company == 0) {

            $parentid = $partorder->user_id;
        } else {

            $parentid = $parentusercheck->parent_company;
        }
        $billing = DB::table('users')
                     ->select('users.id', 'users.name as shipping_name', 'address', 'countries.name as country',
                         'state', 'city', 'zip', 'phone', 'first_name', 'last_name', 'business_name')
                     ->join('countries', 'countries.id', '=', 'users.country')
                     ->where(['users.id' => $parentid])->first();


        if ($partorder->shipping == 0) {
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
                              //    'users_shipping_address.user_id' => $parentid,
                              'users_shipping_address.id' => $partorder->shipping
                          ])->first();
        }

        $user = \auth()->user();

        $invoice = DB::table('part_invoice')
                     ->select('*')
                     ->where('order_id', $id)
                     ->get()->first();

        $prefer = DB::table('dc_invoice_preferences')
                    ->where('order_id', $id)
                    ->where('type', 'part')
                    ->select('preferences')
                    ->get()->first();

        $preferences = json_decode(@$prefer->preferences);

        $bankcurency = @$preferences->selectinvoice;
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
            if (@$boats->part_logo != "") {
                $imagepath = $env . '/partslogo/' . @$boats->part_logo;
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

        $pdf = PDF::loadView('parts.admin-dashboard.invoicepdf',
            [
                'order'               => $partorder,
                'part_option'         => $partOption,
                'data'                => $data,
                'total_cost'          => $total_amount,
                'balance_amount'      => $balance_amount,
                'transactions'        => $transactions,
                'refundtransactions'  => $refundtransactions,
                'deposit'             => $deposit,
                'shipping_costs'      => $shipping_costs,
                'total_shipping_cost' => $total_shipping_cost,
                'bucketimagelogo'     => $bucketimagelogo,
                'country'             => $country,
                'parentusercheck'     => $parentusercheck,
                'user'                => $user,
                'shipping'            => $shipping,
                'billing'             => $billing,
                'brand'               => $boats,
                'invoice'             => $invoice,
                'total_parts'         => $total_parts,
                'aud_diposit'         => $aud_diposit,
                'customparts'         => $customparts,
                'preferences'         => $preferences,
                'bankaccounts'        => $bankaccounts,
                'brandings'           => $brandings,
            ]);

       // return $pdf->stream();

        return $pdf->download(env('APP_INVOICE_URL') . $id . '_' . time() . '.pdf');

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
            $partname = getPartName();
            if ($selected == 1) {

                $data = [
                    'email'   => $email,
                    'name'    => $getUser->name,
                    'subject' => env('APP_NAME') . " - $partname Order - New Invoice Generated",
                    'message' => '<div>Dear ' . ucfirst($getUser->name) . ',</div><br>
                                <div>New Invoice has been generated on your account for PO' . $order_id . ' on ' . $created_on . '
</div><br>
<div>You can log in to your Part Order to view and pay the Invoice at ' . env('APP_URL') . '/add-parts-order/' . $order_id . ' </div><br>
                                <div>Please log in to ' . env('APP_URL') . ' for more details. </div>
                                <br><div>Regards,</div>
                                <div>' . env('APP_NAME') . ' Team</div>',
                ];
            }
            if ($selected == 2) {

                $data = [
                    'email'   => $email,
                    'name'    => $getUser->name,
                    'subject' => env('APP_NAME') . " - $partname Order - Invoice Payment Reminder",
                    'message' => '<div>Dear ' . ucfirst($getUser->name) . ',</div><br>
                                <div>PO' . $order_id . ' which was generated on ' . $created_on . '
</div><br><div>PO' . $order_id . '<br>
Total Due: $' . $total_due . '<br>
Balance Due: $' . $balance_due . '</div><br>
<div>You can log in to your ' . $partname . ' Order to view and pay the Invoice at ' . env('APP_URL') . '/add-parts-order/' . $order_id . ' </div><br>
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
                EmailLogs::sendLogs($getUser->id, $order_id, 'part', $data[ 'email' ], $data[ 'subject' ],
                    $data[ 'message' ]);
            } catch (\Exception $e) {
                abort(403, 'Your data is saved. However, there are issues with email');
            }

            return response()->json("1");
        }
    }


    public function invoicepdfmail($id)
    {
        $partorder = DB::table('part_order')
                       ->select('part_order.*')
                       ->where('order_id', $id)
                       ->first();
        $partOption = DB::table('part_order_option')
                        ->leftJoin('part_catalog_description', function ($join) {
                            $join->on('part_order_option.part_option_id', '=', 'part_catalog_description.id');
                        })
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
                            'part_order_option.discount',
                            'part_order_option.discount_type',
                            'part_order_option.final_price',
                            'part_order_option.shipping',
                            'part_order_option.inv',
                            'part_order_option.year_id',
                            'part_order_option.model_id',
                            'part_catalog_description.image',
                            'part_order_option.part_option_id',
                            DB::raw('
            CASE
                WHEN part_order_option.final_price IS NOT NULL AND part_order_option.final_price > 0
                    THEN (part_order_option.final_price * part_order_option.qty)
                WHEN part_order_option.discount_type = "percent" AND part_order_option.discount > 0
                    THEN GREATEST(
                        (part_order_option.price * part_order_option.qty)
                        - ((part_order_option.price * part_order_option.qty) * (part_order_option.discount / 100)),
                        0
                    )
                WHEN part_order_option.discount_type = "flat" AND part_order_option.discount > 0
                    THEN GREATEST(
                        (part_order_option.price * part_order_option.qty) - part_order_option.discount,
                        0
                    )
                ELSE (part_order_option.price * part_order_option.qty)
            END AS sub_total
        ')
                        )
                        ->where('part_order_option.part_id', $id)
                        ->get();

        $total_parts = 0;
        foreach ($partOption as $partoption) {
            $total_parts += $partoption->sub_total;
        }


        $data = json_decode($partorder->data, true);

        $shipping_costs = DB::table('part_shipping_cost')->select('part_shipping_cost.*',
            'users.name')->join('users', 'part_shipping_cost.created_by', '=', 'users.id')
                            ->where('part_shipping_cost.part_id', $id)
            //  ->whereIn('warranty_shipping_cost.created_by', $userids)
                            ->get()->toArray();

        $total_shipping_cost = 0;
        if (count($shipping_costs) > 0) {


            foreach ($shipping_costs as $shipping_cost) {

                $total_shipping_cost = $total_shipping_cost + $shipping_cost->cost;
            }
        }

        $total_amount = $total_parts + $total_shipping_cost;

        $invoice = DB::table('part_invoice')
                     ->select('*')
                     ->where('order_id', $id)
                     ->get()->first();

        if ($invoice) {
            $transactions = DB::table('part_transactions')
                              ->where('invoice_id', $invoice->id)
                              ->get()->toArray();

            $refundtransactions = DB::table('part_refund_transactions')
                                    ->where('invoice_id', $invoice->id)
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
        } else {

            $balance_amount = $total_amount;
            $transactions = array();
            $refundtransactions = array();
        }

        $deposit = $total_amount - $balance_amount;
        $organizationkey = Session::get('organization_key');
        $env = env('AWS_SERVER') . '/' . $organizationkey;
        $boats = DB::table('part_manufacturer')
                   ->where('name', 'LIKE', '%' . $partorder->manufacturer_name . '%')->get()->first();

        $bucketimagelogo = '';
        if ($boats->part_logo != "") {
            $imagepath = $env . '/partslogo/' . $boats->part_logo;
            $bucketimagelogo = Storage::disk('s3')->temporaryUrl(
                $imagepath, Carbon::now()->addMinutes(3)
            );
        }
        $parentusercheck = User::find($partorder->user_id);
        $country = DB::table('countries')->select('id', 'name', 'sortname')->where('id',
            $parentusercheck->country)->first();


        if ($parentusercheck->parent_company == 0) {

            $parentid = $partorder->user_id;
        } else {

            $parentid = $parentusercheck->parent_company;
        }
        $billing = DB::table('users')
                     ->select('users.id', 'users.name as shipping_name', 'address', 'countries.name as country',
                         'state', 'city', 'zip', 'phone')
                     ->join('countries', 'countries.id', '=', 'users.country')
                     ->where(['users.id' => $parentid])->first();


        if ($partorder->shipping == 0) {
            $shipping = DB::table('users')
                          ->select('users.id', 'users.name  as shipping_name', 'address', 'countries.name as country',
                              'state', 'city', 'zip', 'phone')
                          ->join('countries', 'countries.id', '=', 'users.country')
                          ->where(['users.id' => $parentid])->first();
        } else {

            $shipping = DB::table('users_shipping_address')
                          ->select('users_shipping_address.id', 'user_id', 'shipping_name', 'address',
                              'city', 'state',
                              'countries.name as country', 'users_shipping_address.method',
                              'zip', 'phone', 'carrier', 'comment', 'default')
                          ->join('countries', 'countries.id', '=', 'users_shipping_address.country')
                          ->join('shipping_method', 'shipping_method.id', '=',
                              'users_shipping_address.method')
                          ->where([
                              //    'users_shipping_address.user_id' => $parentid,
                              'users_shipping_address.id' => $partorder->shipping
                          ])->first();
        }

        $user = \auth()->user();

        $invoice = DB::table('part_invoice')
                     ->select('*')
                     ->where('order_id', $id)
                     ->get()->first();

        $dcinvoicepref = dc_invoice_preferences::where(['order_id' => $id, 'type' => 'part'])->first();
        $preferences = json_decode(@$dcinvoicepref->preferences);
        $pdf = PDF::loadView('parts.admin-dashboard.invoicepdf',
            [
                'order'               => $partorder,
                'part_option'         => $partOption,
                'data'                => $data,
                'total_cost'          => $total_amount,
                'balance_amount'      => $balance_amount,
                'transactions'        => $transactions,
                'refundtransactions'  => $refundtransactions,
                'deposit'             => $deposit,
                'shipping_costs'      => $shipping_costs,
                'total_shipping_cost' => $total_shipping_cost,
                'bucketimagelogo'     => $bucketimagelogo,
                'country'             => $country,
                'parentusercheck'     => $parentusercheck,
                'user'                => $user,
                'shipping'            => $shipping,
                'billing'             => $billing,
                'brand'               => $boats,
                'invoice'             => $invoice,
                'total_parts'         => $total_parts,
                'aud_diposit'         => $aud_diposit,
                'preferences'         => $preferences,
            ]);

        //return $pdf->stream();

        return $pdf;

    }

    public function GetAttachments(Request $request)
    {

        if ($request->ajax()) {
            $input = $request->all();

            $images = DB::table('part_attachments')
                        ->where('id', $input[ 'part_attachment_id' ])
                        ->get()->first();
            $organizationkey = Session::get('organization_key');
            $env = env('AWS_SERVER') . '/' . $organizationkey;

            $imagepath = $env . '/' . $images->user_id . '/' . 'partattachments/' . $images->part_id . '/' . $images->filename;
            $bucketimage = Storage::disk('s3')->temporaryUrl(
                $imagepath, Carbon::now()->addMinutes(2)
            );

            return $bucketimage;

        }


    }

    public function DeleteOrderParts(Request $request)
    {

        if ($request->ajax()) {

            $part_id = $request->part_id;
            $type = $request->type;
            $order_id = $request->order_id;
            $part_option_id = $request->part_option_id;

            if ($type == "part") {
                $partdata = DB::table('part_order')
                              ->select('data')
                              ->where('order_id', $order_id)->first();

                $item = json_decode($partdata->data);

                if (($key = array_search($part_option_id, $item)) !== false) {
                    unset($item[ $key ]);
                }

                $t = array();
                foreach ($item as $it) {
                    $t[] = $it;

                }

                $updateOrder = [
                    'total'       => $request->final_amount,
                    'description' => 'Order ' . $order_id,
                    'data'        => $t,
                    'updated_at'  => $request->last_submitted,
                ];


                $update = DB::table('part_order')->where('order_id', $request->order_id)->update($updateOrder);

                $invoicedata = [
                    'amount'     => $request->final_amount,
                    'updated_at' => date('Y-m-d H:i:s'),
                ];

                $invoiceid = DB::table('part_invoice')->where('order_id', $order_id)->update($invoicedata);
                DB::table('part_order_option')
                  ->where('id', $part_id)
                  ->where('part_id', $order_id)
                  ->delete();
            } elseif ($type == "custom") {


                $updateOrder = [
                    'total'      => $request->final_amount,
                    'updated_at' => $request->last_submitted,
                ];


                $update = DB::table('part_order')->where('order_id', $request->order_id)->update($updateOrder);

                $invoicedata = [
                    'amount'     => $request->final_amount,
                    'updated_at' => date('Y-m-d H:i:s'),
                ];

                $invoiceid = DB::table('part_invoice')->where('order_id', $order_id)->update($invoicedata);

                DB::table('parts_custom')
                  ->where('id', $part_id)
                  ->where('order_id', $order_id)
                  ->delete();


            }

            return 1;
        }

    }


    public function PartsEditUpdate(Request $request)
    {
        if ( !$request->ajax()) {
            return response()->json(['success' => false, 'message' => 'Invalid request'], 400);
        }

        $part_id = $request->edit_id;
        $type = $request->part_type;
        $order_id = $request->order_id;
        $quantity = (int)$request->quantity;
        $finalAmt = (float)$request->final_amount;
        $finalPrice = (float)$request->final_price;
        $subtotal = (float)$request->subtotal;

        $table = $type === 'custom' ? 'parts_custom' : 'part_order_option';
        $orderTable = 'part_order';
        $invoiceTable = 'part_invoice';

        // 🧮 Compute subtotal if not passed
        if ($subtotal <= 0 && $quantity > 0 && $finalPrice > 0) {
            $subtotal = $finalPrice * $quantity;
        }

        // 🧾 Update main order total
        DB::table($orderTable)
          ->where('order_id', $order_id)
          ->update([
              'total'       => $finalAmt,
              'description' => 'Order ' . $order_id,
              'updated_at'  => now(),
          ]);

        // 🧾 Update invoice total
        DB::table($invoiceTable)
          ->where('order_id', $order_id)
          ->update([
              'amount'     => $finalAmt,
              'updated_at' => now(),
          ]);

        // 🧩 Update item (part/custom)
        $updateData = [
            'qty'         => $quantity,
            'final_price' => $finalPrice,
            // 'sub_total'   => $subtotal,
            'updated_at'  => now(),
        ];

        DB::table($table)->where('id', $part_id)->update($updateData);

        return response()->json([
            'success' => true,
            'message' => ucfirst($type) . ' part updated successfully',
            'data'    => [
                'qty'         => $quantity,
                'final_price' => $finalPrice,
                'sub_total'   => $subtotal,
                'total'       => $finalAmt,
            ]
        ]);
    }


    public function AddAdminNewNote(Request $request)
    {


        if ($request->ajax()) {


            $user_id = Auth::id();

            $note_desc = $request->note_desc;
            $created_by = Auth::id();
            $type = $request->type;
            $data = [
                'order_id'     => $request->order_id,
                'user_id'      => $user_id,
                'created_from' => $created_by,
                'notes'        => $note_desc,
                'type'         => $type,
                'created_at'   => date('Y-m-d H:i:s'),
                'updated_at'   => date('Y-m-d H:i:s'),
            ];
            $insert = DB::table('admin_notes')->insertGetId($data);


            $name = Auth::user()->name;
            $log = $name . " added Note <b>Order ID: " . $request->order_id . " </b><br>Note:  " . $note_desc . '';
            \OrderLogActivity::OrderaddToLog($log, $type = $type, $request->order_id);

            return DB::table('admin_notes')
                     ->select('admin_notes.*', 'users.name')
                     ->join('users', 'admin_notes.created_from', '=', 'users.id')
                     ->where('admin_notes.id', $insert)->first();

        }


    }


    public function DeleteAdminNotes(Request $request)
    {


        if ($request->ajax()) {


            $note_id = $request->note_id;
            $order_id = $request->order_id;
            $type = $request->type;
            DB::table('admin_notes')
              ->where('id', $note_id)
              ->where('order_id', $order_id)
              ->where('type', $type)
              ->delete();
            $name = Auth::user()->name;
            $log = $name . " Deleted  Note from  <b>Order ID: " . $order_id . "</b><br> Note id :  " . $note_id . '';
            \OrderLogActivity::OrderaddToLog($log, $type = $type, $order_id);

            return response()->json(['success' => '1']);

        }
    }

    public function GetAttachmentsGrid(Request $request)
    {
        $input = $request->all();

        $images = DB::table('part_attachments')
                    ->where('part_id', $input[ 'order_id' ])
                    ->get()->toArray();
        $organizationkey = Session::get('organization_key');
        $env = env('AWS_SERVER') . '/' . $organizationkey;
        $thumbnails = array();
        foreach ($images as $image) {


            $imagepath = $env . '/' . $image->user_id . '/' . 'partattachments/' . $image->part_id . '/' . $image->filename;
            $bucketimage = Storage::disk('s3')->temporaryUrl(
                $imagepath, Carbon::now()->addMinutes(2)
            );
            $image->filename = $bucketimage;
            $image->updated_at = $image->updated_at;
            $thumbnails[ $image->id ] = $image;
        }


        $html = '<div  class="gridsort"><button id="sortAsc">Sort Old</button><button id="sortDesc">Sort New</button></div>';
        $totalItemPerLine = 5;
        $totalItem = count($thumbnails);
        $count = 1;
        $i = 0;
        //for ($i = 0; $i < $totalItem; $i++) {

        foreach ($thumbnails as $key => $thumbnail) {


            if ($i % $totalItemPerLine == 0) {
                //  $html .= '<div class="row">'; // OPEN ROW
            }


            if (strpos($thumbnail->filename, ".pdf") !== false) {


                $pdf = asset("img/pdf.png");

                $pdfimage = "<img src = '$pdf' width='250px' height='200px' />";


            } elseif (strpos($thumbnail->filename, ".xls") !== false || strpos($thumbnail->filename,
                    ".xlsx") !== false) {


                $pdf = asset("img/xls.jpeg");

                $pdfimage = "<img src = '$pdf' width='250px' height='200px' />";


            } elseif (strpos($thumbnail->filename, ".ppt") !== false || strpos($thumbnail->filename,
                    ".pptx") !== false) {


                $pdf = asset("img/power.jpeg");

                $pdfimage = "<img src = '$pdf' width='250px' height='200px' />";


            } elseif (strpos($thumbnail->filename, ".mp4") !== false || strpos($thumbnail->filename,
                    ".mov") !== false) {


                $pdf = asset("img/mp4.jpeg");

                $pdfimage = "<img src = '$pdf' width='250px' height='200px' />";


            } elseif (strpos($thumbnail->filename, ".jpg") !== false || strpos($thumbnail->filename,
                    ".JPG") !== false || strpos($thumbnail->filename, ".jpeg") !== false || strpos($thumbnail->filename,
                    ".png") !== false) {

                $pdfimage = "<img src = '$thumbnail->filename' width='250px' height='200px'  />";


            } elseif (strpos($thumbnail->filename, ".doc") !== false || strpos($thumbnail->filename,
                    ".docx") !== false) {

                $pdf = asset("img/docs.jpeg");

                $pdfimage = "<img src = '$pdf' width='250px' height='200px'  />";

            } else {

                $pdf = asset("img/default.jpeg");

                $pdfimage = "<img src = '$pdf' width='250px' height='200px' />";


            }
            // $html .= '<div class="col"> col ' . $i . '</div>';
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
            $html .= '<div class="col-md-2 datetime" id="grid_' . $key . '" data-datetime ="' . $thumbnail->updated_at . '" >' . $pdflink . '<br /> <a title="Delete" href="javascript:;"
                                                   onclick="return  deleteAttachmentRow($(this), ' . $key . ', ' . $count . ')"
                                                   id="attachment-delete"><span>Delete</span>
                                                </a><small>' . $thumbnail->updated_at . ' </small><a  title="Edit" href="javascript:;"
                                                   id="edit_attachment" data-id="' . $key . '"><span>Edit</span></a><br /><span class="descgrid" title="' . @$thumbnail->description . '" id="imagedesc_' . $key . '">' . @$thumbnail->description . '</span></div>';

            if ($i % $totalItemPerLine == ($totalItemPerLine - 1)) {
                // $html .= '</div>'; // CLOSE ROW
            }

            $count++;
            $i++;
        }

        $html .= '<div class="clear"></div>';

        return response()->json($html);


    }

    public function EditPartsDescription(Request $request)
    {

        $attachmentId = $request->attachment_id;
        $desc         = $request->attachment_desc;

        DB::table('part_attachments')
          ->where('id', $attachmentId)
          ->update([
              'description' => $desc,
              'updated_at'  => now(),
          ]);

        // Add log
        $user = Auth::user();
        $log = $user->name . " updated Attachment Description (ID: $attachmentId)<br>New Description: $desc";

        \OrderLogActivity::OrderaddToLog($log, 'attachment_update', $attachmentId);

        return response()->json($desc);
    }


    public function updateDiscount(Request $request)
    {
        $id = $request->id;
        $discountInput = trim($request->discount);
        $type = $request->type;

        // Determine table name
        $table = $type === 'custom' ? 'parts_custom' : 'part_order_option';

        // Get item details
        $item = DB::table($table)
                  ->where('id', $id)
                  ->select('price', 'qty', 'order_id')
                  ->first();

        if (!$item) {
            return response()->json(['success' => false, 'message' => 'Item not found'], 404);
        }

        $dealer_price = (float)$item->price;
        $qty = (int)$item->qty;

        $base_total = $dealer_price * $qty;
        $final_price = $dealer_price;
        $sub_total = $base_total;
        $discount_value = 0.00;
        $discount_type = null;

        if ($discountInput !== '') {

            if (strpos($discountInput, '%') !== false) {
                // Percentage discount
                $discount_type = 'percent';
                $discount_value = (float)str_replace('%', '', $discountInput);

                if ($discount_value > 100) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Percentage discount cannot exceed 100%'
                    ], 422);
                }

                $discounted_per_unit = $dealer_price - ($dealer_price * ($discount_value / 100));
                $final_price = round($discounted_per_unit, 2);
                $sub_total = $final_price * $qty;

            } elseif (is_numeric($discountInput)) {
                // Flat discount
                $discount_type = 'flat';
                $discount_value = (float)$discountInput;

                if ($discount_value > $base_total) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Flat discount cannot exceed total price (qty × price)'
                    ], 422);
                }

                $sub_total = $base_total - $discount_value;
                $final_price = round($sub_total / $qty, 2);
            }
        }

        // Update DB
        DB::table($table)
          ->where('id', $id)
          ->update([
              'discount'      => $discount_value,
              'discount_type' => $discount_type,
              'final_price'   => $final_price,
              'updated_at'    => now(),
          ]);


        /**
         * 🔥 Add Log Entry (just like your note system)
         */
        $user = Auth::user();
        $prettyDiscount = $discount_type === 'percent'
            ? $discount_value . '%'
            : '$' . number_format($discount_value, 2);

        $log = $user->name .
            " updated discount for <b>Order ID: {$item->order_id}</b><br>" .
            "Item ID: {$id}<br>" .
            "Discount: {$prettyDiscount}<br>" .
            "Final Unit Price: $" . number_format($final_price, 2) . "<br>" .
            "New Subtotal: $" . number_format($sub_total, 2);

        \OrderLogActivity::OrderaddToLog($log, 'discount_update', $item->order_id);


        return response()->json([
            'success'       => true,
            'discount'      => $prettyDiscount,
            'discount_type' => $discount_type,
            'final_price'   => number_format($final_price, 2),
            'sub_total'     => number_format($sub_total, 2)
        ]);
    }


    public function apiHullSearchAdmin(Request $request)
    {


        if ($request->searchTerm != "") {


            if ($request->manufacture == 'Tige') {


                $hullresults = DB::table('boat_order')->select('order_id', 'mfg', 'year', 'model', 'hull_id')
                                 ->where(function ($query) use ($request) {
                                     $query->where('mfg', 'LIKE', "%{$request->manufacture}%")
                                           ->orWhere('mfg', 'LIKE', "atx%");
                                 })
                                 ->where('hull_id', 'like', "{$request->searchTerm}%")
                                 ->get();
            } else {
                $hullresults = DB::table('boat_order')->select('order_id', 'mfg', 'year', 'model', 'hull_id')
                                 ->where(function ($query) use ($request) {
                                     $query->where('mfg', 'LIKE', "%{$request->manufacture}%");

                                 })
                                 ->where('hull_id', 'like', "{$request->searchTerm}%")
                                 ->get();
            }


            foreach ($hullresults as $hullresult) {

                $data[] = array("id" => $hullresult->order_id, "text" => $hullresult->hull_id);
            }

            echo json_encode($data);

        } else {


            if ($request->manufacture == 'Tige') {


                $hullresults = DB::table('boat_order')->select('order_id', 'mfg', 'year', 'model', 'hull_id')
                                 ->where(function ($query) use ($request) {
                                     $query->where('mfg', 'LIKE', "%{$request->manufacture}%")
                                           ->orWhere('mfg', 'LIKE', "atx%");
                                 })
                                 ->whereNotNull('hull_id')->limit(10)
                                 ->get();
            } else {
                $hullresults = DB::table('boat_order')->select('order_id', 'mfg', 'year', 'model', 'hull_id')
                                 ->where(function ($query) use ($request) {
                                     $query->where('mfg', 'LIKE', "%{$request->manufacture}%");

                                 })
                                 ->whereNotNull('hull_id')->limit(10)
                                 ->get();
            }


            /*      $hullresults = DB::table('boat_order')->select('order_id', 'mfg', 'year', 'model',
                      'hull_id')->where('mfg', 'like', "%{$request->manufacture}%")->whereNotNull('hull_id')->limit(10)
                      //->where('hull_id', 'like', "{$request->searchTerm}%")
                                   ->get();*/

            foreach ($hullresults as $hullresult) {

                $data[] = array("id" => $hullresult->order_id, "text" => $hullresult->hull_id);
            }

            echo json_encode($data);
        }


    }
}
