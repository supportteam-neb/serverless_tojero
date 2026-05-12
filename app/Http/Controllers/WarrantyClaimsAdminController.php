<?php

namespace App\Http\Controllers;

use App\Helpers\EmailLogs;
use App\Helpers\NotificationMessageCenter;
use App\Http\Controllers\EmailTemplatesController;
use App\Http\Controllers\Xero\XeroController;
use App\Models\Customer;
use App\Models\User;
use App\Models\WarrantyProductMap;
use Carbon\Carbon;
use GuzzleHttp\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use DataTables;
use App\Models\OrderLogActivity;
use App\Models\WarrantyAttachments;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Modules\BoatModule\Entities\BoatModels;
use Modules\BoatModule\Entities\BoatModule;
use Modules\BoatModule\Entities\BoatYears;
use XeroAPI\XeroPHP\Api\ProjectApi;
use XeroAPI\XeroPHP\Configuration;
use App\Models\WarrantyCustomLabor;
use App\Models\Status;


class WarrantyClaimsAdminController extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */


    function __construct()
    {
        $this->middleware('permission:warrantyclaimadmin-list', ['only' => ['index', 'store', 'storeWarrantyClaims']]);
        // $this->middleware('permission:warrantyclaim-create', ['only' => ['create', 'storeWarrantyClaims']]);
        $this->middleware('permission:warrantyclaimadmin-edit', ['only' => ['edit', 'create']]);

    }


    public function index()
    {

        $tier_id = Session::get('tier_id');
        $tiers = DB::connection('master')->table('tiers')->where('id', $tier_id)->get()->first();
        if (@$tiers->warranty_management == "No") {
            abort(503, 'User does not have the right permissions.');

        }
        $hidden_columns = DB::table('column_hidden')
                            ->select('column_selected')
                            ->where('user_id', Auth::id())
                            ->where('type', 'warrantyadmindashboard')
                            ->get()->first();


        $hidden_column = ($hidden_columns != "") ? $hidden_columns->column_selected : "";
        $add_column = array(13, 14, 15, 16, 17, 18, 19, 20, 21, 22, 23, 24, 25, 26, 27, 28);
        if ($hidden_column != "") {


            $hidden_column = $hidden_column;

        } else {

            $add_column = implode(",", $add_column);
            $hidden_column = $add_column;
        }

        $target = DB::table('column_dashboard')->select('id', 'user_id', 'data')->where('user_id',
            Auth::id())->where('type', 'warrantyadmindashboard')->first();

        if (isset($target) && !empty($target)) {

            $columnwidth = $target->data;
            /*
                        $columnwidth = [];
                        foreach ($encode as $select) {
                            $columnwidth[] = [
                                'targets' => $select->targets,
                                'width'   => $select->width,
                            ];
                        }*/


        } else {
            $columnwidth = [];
        }

        $assigned_dealers = DB::table('users_dealer_mapping')->select('*')->where('user_id', '=', Auth::id())->first();
        $dealer_list = json_decode(@$assigned_dealers->dealers);
        if ($dealer_list) {

        } else {
            $dealer_list = array();
        }
        if (Auth::user()->hasRole('SuperAdmin') || Auth::user()->hasRole('master')) {

            $dealers = User::whereHas("roles", function ($q) {
                $q->where("name", "Dealer");
            })->get();
        } else {

            $dealers = User::whereHas("roles", function ($q) {
                $q->where("name", "Dealer");
            })->wherein('id', $dealer_list)->get();
        }
        if (Auth::user()->hasRole('SuperAdmin') || Auth::user()->hasRole('master')) {

            $boats = BoatModule::get(["name", "id"]);
        } else {

            $authuser = Auth::user();
            $adminboats = $authuser->warranty;
            $admindata = json_decode($adminboats, true) ?? []; // Decode JSON (or set empty array)
            $boats = BoatModule::wherein('name', $admindata)->get();
        }
        //$years = BoatYears::groupBy('year')->get(["year", "id"]);
        $years = BoatYears::groupBy('year')->orderBy('year', 'desc')->get(["year", "id"]);
        $models = BoatModels::groupBy('name')->get(["name", "id"]);

//        $dealersCode = DB::table('warranty')->select('id', 'user_id')->get();
//        $dealersCode=json_decode(json_encode($dealersCode), true);
//        $temp = array_unique(array_column($dealersCode, 'user_id'));
//        $uniqueArr = array_intersect_key($dealersCode, $temp);
//        $uniqueArr = array_values($uniqueArr);
//
//        $dealer = [];
//        foreach ($uniqueArr as $value) {
//            $userSupport = $value['user_id'];
//            $users = DB::table('users')->select('id as user_id', 'name')->where('id', $userSupport)->first();
//            $users=json_decode(json_encode($users), true);
//            $dealer[$value['id']] = $users;
//            //dd($dealer);
//        }
//        $dealer = array_values($dealer);

        $boatmodules = DB::table('boat_modules')
                         ->pluck('warranty_mapping', 'id')
                         ->map(fn($value) => json_decode($value, true)[ 0 ] ?? null);

        $warrantyStatuses = Status::where('type', 'warranty')
            ->where('is_active', 1)
            ->orderBy('sort_order')
            ->pluck('label'); // labels only

        return view('warrantyclaims.admin.index',
            compact('hidden_column', 'columnwidth', 'dealers', 'boats', 'years', 'models', 'boatmodules','warrantyStatuses'));

        return view('warrantyclaims.admin.index',
            compact('hidden_column', 'columnwidth', 'dealers', 'boats', 'years', 'models','warrantyStatuses'));
    }

    public function Search(Request $request)
    {

        if ($request->ajax()) {


            $authUser = Auth::user();

// Get assigned dealers (if any)
            $assignedDealers = DB::table('users_dealer_mapping')
                                 ->where('user_id', $authUser->id)
                                 ->value('dealers');

            $dealerList = $assignedDealers ? json_decode($assignedDealers, true) : [];

            $query = DB::table('warranty')
                       ->leftJoin('boat_order', 'warranty.order_id', '=', 'boat_order.order_id')
                       ->leftJoin('customers', 'warranty.customer_id', '=', 'customers.id')
                       ->leftJoin('users', 'warranty.user_id', '=', 'users.id')
                       ->select(
                           'warranty.*',
                           'boat_order.mfg',
                           'boat_order.year',
                           'boat_order.model',
                           'customers.firstname',
                           'customers.lastname',
                           'users.name as username',
                           'users.parent_company'
                       )
                //->where('warranty.delete_status', 0)
                       ->orderBy('warranty.updated_at', 'DESC');

// Apply access restrictions for non-superadmin users
            if ( !$authUser->hasRole('SuperAdmin') && !$authUser->hasRole('master')) {
                $boatsAllowed = json_decode($authUser->warranty, true) ?? [];

                $query->whereIn('warranty.user_id', $dealerList)
                      ->whereIn('boat_order.mfg', $boatsAllowed);
            }

            $data = $query->get();


            $warrantyIds = $data->pluck('id')->toArray();

           /* $allWarrantyNotes = DB::table('warranty_notes')
                                  ->whereIn('warranty_id', $warrantyIds)
                                  ->pluck('notes', 'warranty_id');*/

            $allTrackings = DB::table('parts_tracking_id')
                              ->whereIn('order_id', $warrantyIds)
                              ->where('type', 'warranty')
                              ->pluck('tracking_id', 'order_id');

            $allDescriptions = DB::table('warranty_parts')
                                 ->whereIn('warranty_id', $warrantyIds)
                                 ->join('part_catalog_description', 'part_catalog_description.id', '=',
                                     'warranty_parts.part_id')
                                 ->select('warranty_parts.warranty_id', 'part_catalog_description.part_description')
                                 ->get()
                                 ->groupBy('warranty_id');

            $customDescriptions = DB::table('warranty_parts_custom')
                                    ->whereIn('warranty_id', $warrantyIds)
                                    ->select('warranty_id', 'part_description')
                                    ->get()
                                    ->groupBy('warranty_id');

            $allReimbursements = DB::table('users_credit')
                                   ->whereIn('description', array_map(fn($id) => "Warranty ID :WC$id", $warrantyIds))
                                   ->pluck('amount', 'description');

            $parentUsers = DB::table('users')
                             ->whereIn('id', $data->pluck('parent_company')->filter()->unique()->toArray())
                             ->pluck('name', 'id');

            return DataTables::of($data)
                             ->setRowId(fn($row) => "ordertrans" . $row->id)
                             ->addColumn('status_color', function ($row) {
                                 $color = DB::table('statuses')->where('label', $row->status)->where('type','warranty')->value('color_code');

                                 return $color ?: '';
                             })
                             ->addColumn('action', function ($row) {

                                 if ($row->delete_status == 1) {
                                     $partname = getPartName();
                                     $user = Auth::user();
                                     $btn = '';
                                     $btn .= '<a onclick="restore(' . $row->id . ');" id="" title="Restore WC' . $row->id . ' Order" href="javascript:;">
                                            <i title="Restore" class="fas fa-trash-restore"></i>
                                            </a>';


                                         $btn .= '<a onclick="deleteWarrantyOrder(' . $row->id . ')" title="Delete WC' . $row->id . ' Order Permanently" href="javascript:;">
                                            <i class="fas fa-trash"></i>
                                           </a>';


                                     return $btn;
                                 } else {
                                     return '<a title="Delete Warranty" href="#"><i style="color: red; text-align: center; display: inline;" class="fas fa-trash" id="delorder_' . $row->id . '"></i></a>';
                                 }

                             })
                             ->editColumn('id', function ($row) {
                                 return '<a title="Edit Order" style="text-align: center; display: inline;" href="/warrantyclaimsadmin/' . $row->id . '/edit">WC' . $row->id . '</a>';
                             })
                             ->editColumn('mfg', function ($row) {

                                 $mfg = $row->mfg;
                                 if ($row->manufacturer_id != "" || $row->manufacturer_id > 0) {

                                     $mfg = DB::table('boat_modules')
                                              ->where('id', $row->manufacturer_id)
                                              ->first()
                                         ->name;

                                 }

                                 return $mfg;
                             })
                             ->addColumn('customer', fn($row) => "$row->firstname $row->lastname")
                // ->addColumn('product', fn($row) => "$row->year $row->model")
                             ->addColumn('product', function ($row) {


                    $mapoptionmodel = "";
                    if ($row->manufacturer_id != "" || $row->manufacturer_id > 0) {

                        $boat = DB::table('boat_order')
                                  ->select('order_id', 'mfg', 'year', 'model', 'mfg_status', 'date_delivered',
                                      'hull_id', 'user_id', 'data')->where('order_id',
                                $row->order_id)->first();

                        $boat_manuf = explode(" ", $boat->mfg);

                        $boat_manufacturer_id = DB::table('boat_modules')
                                                  ->where('name', 'like', '%' . $boat_manuf[ 0 ] . '%')
                                                  ->first()
                            ->id;


                        $map = WarrantyProductMap::where('parent_boat_id', $row->manufacturer_id)->first();


                        $productOptions = explode(',', @$map->product);


                        if ($productOptions[ 0 ]) {

                            $boatData = json_decode($boat->data, true); // Convert JSON to array
                            $idsboat = array_column($boatData, 'id');   // These are model options IDs
                            if ($boat_manufacturer_id == @$map->boat_id) {
                                $datamapping = DB::table('boat_models_options_specifications as spec')
                                                 ->join('boat_models_options as opt', 'spec.model_options_id', '=',
                                                     'opt.id')
                                                 ->join('boat_models as model', 'opt.model_id', '=', 'model.id')
                                                 ->join('boat_modules as boat', 'model.boat_id', '=', 'boat.id')
                                                 ->where('boat.id', $boat_manufacturer_id)
                                                 ->where(function ($q) use ($productOptions) {
                                                     foreach ($productOptions as $option) {
                                                         $q->orWhere('opt.name', 'LIKE', '%' . trim($option) . '%');
                                                     }
                                                 })
                                                 ->select(
                                                     'model.id',
                                                     'spec.id as spec_id',
                                                     'spec.model_options_id as option_id',
                                                     'spec.description'
                                                 )
                                                 ->orderBy('opt.ordering')
                                                 ->orderBy('spec.ordering')
                                                 ->get()
                                                 ->toArray();


                                foreach ($datamapping as $dm) {
                                    // ✅ Now compare option_id with idsboat
                                    if (in_array($dm->spec_id, $idsboat)) {
                                        // echo "Match Found: Spec ID = " . $dm->spec_id . " | Model Options ID = " . $dm->option_id;
                                        $mapoptionmodel = $dm->description;
                                        break;
                                    }
                                }

                                return $mapoptionmodel;
                            } else {
                                return "$row->year $row->model";
                            }


                        } else {
                            return "$row->year $row->model";
                        }

                    } else {

                        return "$row->year $row->model";
                    }

                })
                             ->addColumn('req_ship_method', function ($row) {
                                 return DB::table('shipping_method')->where('id',
                                     $row->req_shipping)->value('carrier') ?: 'UPS';
                             })
                             ->editColumn('total_claim',
                                 fn($row) => number_format((float)$row->total_claim, 2, '.', ''))
                             ->editColumn('total_labor',
                                 fn($row) => number_format((float)$row->total_labor, 2, '.', ''))
                             ->editColumn('total_parts',
                                 fn($row) => number_format((float)$row->total_parts, 2, '.', ''))
                            /* ->addColumn('warranty_notes', function ($row) use ($allWarrantyNotes, $allTrackings) {
                                 $notes = $allWarrantyNotes[ $row->id ] ?? '';
                                 $tracking = $allTrackings[ $row->id ] ?? '';

                                 return trim("$notes $tracking");
                             })*/
                            ->addColumn('warranty_notes', function ($row) {

                                $warranty_notes = DB::table('warranty_notes')->select('notes')->where('warranty_id',
                                    $row->id)->get()->toArray();

                                $parttracking = DB::table('parts_tracking_id')->select('tracking_id')->where('order_id',
                                    $row->id)->where('type', 'warranty')->get()->toArray();

                                $notes = "";
                                if (count($warranty_notes) > 0) {

                                    foreach ($warranty_notes as $warranty_note) {

                                        $notes .= $warranty_note->notes . " ";
                                    }
                                }
                                if (count($parttracking) > 0) {

                                    foreach ($parttracking as $parttrack) {

                                        $notes .= $parttrack->tracking_id . " ";
                                    }
                                }

                                return $notes;

                            })
                             ->addColumn('part_description',
                                 function ($row) use ($allDescriptions, $customDescriptions) {
                                     $desc = $allDescriptions[ $row->id ] ?? collect();
                                     $custom = $customDescriptions[ $row->id ] ?? collect();
                                     $parts = $desc->pluck('part_description')->merge($custom->pluck('part_description'))->implode(', ');

                                     return $parts;
                                 })
                             ->addColumn('parents', function ($row) use ($parentUsers) {
                                 $parent = $row->parent_company ? ($parentUsers[ $row->parent_company ] ?? '') : '';

                                 return trim($row->username . ($parent ? ", $parent" : ''));
                             })
                             ->addColumn('total_reimbursement', function ($row) use ($allReimbursements) {
                                 return number_format((float)($allReimbursements[ "Warranty ID :WC{$row->id}" ] ?? 0),
                                     2, '.', '');
                             })
                             ->rawColumns(['action', 'id'])
                             ->make(true);


            //return json_encode($data);
            // return view('admindashboard::index');
        }
    }


    public
    function FilterSearch(
        Request $request
    ) {

        if ($request->ajax()) {

            $assigned_dealers = DB::table('users_dealer_mapping')->select('*')->where('user_id', '=',
                Auth::id())->first();
            $dealer_list = json_decode(@$assigned_dealers->dealers);
            if ($dealer_list) {

            } else {
                $dealer_list = array();
            }
            if (Auth::user()->hasRole('SuperAdmin') || Auth::user()->hasRole('master')) {
                $data = DB::table('warranty')
                          ->leftJoin('boat_order', 'warranty.order_id', '=', 'boat_order.order_id')
                          ->leftJoin('customers', 'warranty.customer_id', '=', 'customers.id')
                          ->leftJoin('users', 'warranty.user_id', '=', 'users.id')
                          ->select('warranty.*', 'boat_order.mfg', 'boat_order.year', 'boat_order.model',
                              'customers.firstname', 'customers.lastname', 'users.name as created_by')
                          ->where('warranty.user_id', $request->filter_user)
                          ->where('warranty.delete_status', 0)
                          ->orderBy('warranty.updated_at', 'DESC');
            } else {

                $data = DB::table('warranty')
                          ->leftJoin('boat_order', 'warranty.order_id', '=', 'boat_order.order_id')
                          ->leftJoin('customers', 'warranty.customer_id', '=', 'customers.id')
                          ->leftJoin('users', 'warranty.user_id', '=', 'users.id')
                          ->select('warranty.*', 'boat_order.mfg', 'boat_order.year', 'boat_order.model',
                              'customers.firstname', 'customers.lastname', 'users.name as created_by')
                          ->where('warranty.user_id', $request->filter_user)
                          ->where('warranty.delete_status', 0)
                          ->orderBy('warranty.updated_at', 'DESC');
            }


            return Datatables::of($data)->setRowId(function ($row) {

                $id = "ordertrans" . $row->order_id;

                return $id;
            })
                             ->addColumn('status_color', function ($row) {
                                 $colorcodes = DB::table('statuses')->where('label', $row->status)->where('type','warranty')->value('color_code');

                                 if ($colorcodes) {

                                     return $colorcodes->color_code;
                                 } else {
                                     return "";
                                 }

                             })
                             ->addColumn('action', function ($row) {


                                 $btn = '&nbsp;<a class="act-last" title="Edit Order"  href="warrantyclaimsadmin/' . $row->id . '/edit"><i class="fas fa-edit"></i></a>&nbsp;<a title="Delete Warranty" href="#"><i title="Delete Warranty" style="color: red;text-align: center;display: block;"
                                           class="fas fa-trash" type="submit" value="Delete"
                                           id="delorder_' . $row->id . '"></i></a>';

                                 return $btn;
                             })
//                ->editColumn('actions', function ($row) {
//                    return 'T';
//                })
                             ->addColumn('customer', function ($row) {


                    return $row->firstname . " " . $row->lastname;
                })
                             ->addColumn('product', function ($row) {


                                 return $row->year . " " . $row->model;
                             })
                             ->addColumn('req_ship_method', function ($row) {

                                 $address = DB::table('warranty')
                                              ->select('carrier')
                                              ->join('shipping_method', 'shipping_method.id', '=',
                                                  'warranty.req_shipping')
                                              ->where([
                                                  'warranty.req_shipping' => $row->req_shipping,
                                                  'warranty.user_id'      => $row->user_id
                                              ])
                                     //->toSql();
                                              ->first();


                                 $req_ship = @$address->carrier == "" ? "UPS" : @$address->carrier;

                                 return $req_ship;
                             })
                             ->make(true);


            //return json_encode($data);
            // return view('admindashboard::index');
        }
    }


    public
    function DeleteSearch(
        Request $request
    ) {

        if ($request->ajax()) {


            $assigned_dealers = DB::table('users_dealer_mapping')->select('*')->where('user_id', '=',
                Auth::id())->first();
            $dealer_list = json_decode(@$assigned_dealers->dealers);
            if ($dealer_list) {

            } else {
                $dealer_list = array();
            }
            if (Auth::user()->hasRole('SuperAdmin') || Auth::user()->hasRole('master')) {
                $data = DB::table('warranty')
                          ->leftJoin('boat_order', 'warranty.order_id', '=', 'boat_order.order_id')
                          ->leftJoin('customers', 'warranty.customer_id', '=', 'customers.id')
                          ->leftJoin('users', 'warranty.user_id', '=', 'users.id')
                          ->select('warranty.*', 'boat_order.mfg', 'boat_order.year', 'boat_order.model',
                              'customers.firstname', 'customers.lastname', 'users.name as username',
                              'users.parent_company')
                          ->where('warranty.delete_status', 1)
                          ->orderBy('warranty.updated_at', 'DESC');
            } else {

                $authuser = Auth::user();
                $adminboats = $authuser->warranty;
                $boatsname = json_decode($adminboats, true) ?? []; // Decode JSON (or set empty array)

                $data = DB::table('warranty')
                          ->leftJoin('boat_order', 'warranty.order_id', '=', 'boat_order.order_id')
                          ->leftJoin('customers', 'warranty.customer_id', '=', 'customers.id')
                          ->leftJoin('users', 'warranty.user_id', '=', 'users.id')
                          ->select('warranty.*', 'boat_order.mfg', 'boat_order.year', 'boat_order.model',
                              'customers.firstname', 'customers.lastname', 'users.name as username',
                              'users.parent_company')
                          ->whereIn('warranty.user_id', $dealer_list)
                          ->wherein('boat_order.mfg', $boatsname)
                          ->where('warranty.delete_status', 1)
                          ->orderBy('warranty.updated_at', 'DESC');

            }


            return Datatables::of($data)->setRowId(function ($row) {

                $id = "ordertrans" . $row->id;

                return $id;
            })
                             ->addColumn('status_color', function ($row) {
                                 $colorcodes = DB::table('statuses')->select('*')->where('label',
                                     $row->mfg_status)->where('type','warranty')->first();

                                 if ($colorcodes) {

                                     return $colorcodes->code;
                                 } else {
                                     return "";
                                 }

                             })
                             ->addColumn('action', function ($row) {
                                 $btn = '';
                                 $btn .= '&nbsp;<a class="act-last" title="Edit Order"  href="warrantyclaimsadmin/' . $row->id . '/edit"><i class="fas fa-edit"></i></a>';
                                 $btn = '';
                                 $btn .= '<a onclick="restore(' . $row->id . ');" id="" title="Restore Warranty Order" href="javascript:;">
                                            <i title="Restore" class="fas fa-trash-restore"></i>
                                            </a>
                                        <a onclick="deleteWarrantyOrder(' . $row->id . ')" title="Delete Warraty Order Permanently" href="#">
                                            <i title="Delete Order" style="color: red;"
                                           class="fas fa-trash"></i></a>';

                                 return $btn;
                             })
                             ->editColumn('claim_id', function ($row) {
                                 return 'aa';
                             })
                             ->addColumn('customer', function ($row) {


                                 return $row->firstname . " " . $row->lastname;
                             })
                             ->addColumn('product', function ($row) {


                                 return $row->year . " " . $row->model;
                             })
                             ->addColumn('req_ship_method', function ($row) {


                                 $address = DB::table('warranty')
                                              ->select('carrier')
                                              ->join('shipping_method', 'shipping_method.id', '=',
                                                  'warranty.req_shipping')
                                              ->where([
                                                  'warranty.req_shipping' => $row->req_shipping,
                                                  'warranty.user_id'      => $row->user_id
                                              ])
                                     //->toSql();
                                              ->first();


                                 $req_ship = @$address->carrier == "" ? "UPS" : @$address->carrier;

                                 return $req_ship;
                             })->addColumn('warranty_notes', function ($row) {

                    $warranty_notes = DB::table('warranty_notes')->select('notes')->where('warranty_id',
                        $row->id)->get()->toArray();

                    $notes = "";
                    if (count($warranty_notes) > 0) {

                        foreach ($warranty_notes as $warranty_note) {

                            $notes .= $warranty_note->notes . " ";
                        }
                    }

                    return $notes;

                })->addColumn('part_description', function ($row) {

                    $partnames = DB::table('part_catalog_description')->select('part_catalog_description.part_description')->join('warranty_parts',
                        'part_catalog_description.id', '=', 'warranty_parts.part_id')
                                   ->where('warranty_parts.warranty_id', $row->id)
                                   ->get()->toArray();

                    $partcustoms = DB::table('warranty_parts_custom')->select('part_description')->where('warranty_id',
                        $row->id)->get()->toArray();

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
                        $use = $row->username . ",";
                        $childusers = DB::table('users')->select('name')->where('id',
                            $row->parent_company)->get()->toArray();

                        if (count($childusers) > 0) {

                            foreach ($childusers as $childuser) {

                                $use .= $childuser->name . ",";
                            }
                        }


                        return $use;
                    } else {

                        return $row->username;
                    }

                })
                             ->make(true);


            //return json_encode($data);
            // return view('admindashboard::index');
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public
    function create()
    {
        $tier_id = Session::get('tier_id');
        $tiers = DB::connection('master')->table('tiers')->where('id', $tier_id)->get()->first();
        if (@$tiers->warranty_management == "No") {
            abort(503, 'User does not have the right permissions.');

        }
        //DB::enableQueryLog();
        $dealers = User::whereHas("roles", function ($q) {
            $q->where("name", "Dealer");
        })->get();

        $boatmodules = DB::table('boat_modules')
                         ->pluck('warranty_mapping', 'id')
                         ->map(fn($value) => json_decode($value, true)[ 0 ] ?? null);

        //dd(DB::getQueryLog());
        return view('warrantyclaims.admin.create', compact('dealers', 'boatmodules'));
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

    public function storeWarrantyClaims(Request $request)
    {


        if ($request->hull_id_text != "") {

            if ($request->customer_id == "") {
                $request->customer_id = 0;
            }
            $db = [
                'order_id'        => $request->order_id,
                'customer_id'     => $request->customer_id,
                'dealer_claim'    => $request->dealer_claim,
                'hull_id'         => $request->hull_id_text,
                'user_id'         => $request->dealer_id,
                'first_submitted' => date('Y-m-d'),
                'last_submitted'  => date('Y-m-d'),
                'status'          => 'New (HOLD)',
                'manufacturer_id' => $request->manufacture_id,
                'created_at'      => date('Y-m-d H:i:s'),
                'updated_at'      => date('Y-m-d H:i:s'),
            ];
            $insert = DB::table('warranty')->insertGetId($db);

            $name = Auth::user()->name;
            $log = $name . " added new <b>Warranty Claim ID: " . $insert . '</b><br>' . " Hull SN:  " . $request->hull_id_text;
            \OrderLogActivity::OrderaddToLog($log, $type = 'warranty', $insert);

            //  NotificationMessageCenter::adminNotification(Auth::id(), $insert, 'warranty', $log);

            return response(['id' => $insert]);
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

        abort(403, 'Cannot Access This Page');
        $warranty = DB::table('warranty')->select('*')
                      ->where(['id' => $id])->first();

        $assigned_dealers = DB::table('users_dealer_mapping')->select('*')->where('user_id', '=', Auth::id())->first();
        $dealer_list = json_decode(@$assigned_dealers->dealers);
        if ($dealer_list) {

        } else {
            $dealer_list = array();
        }
        if (Auth::user()->hasRole('SuperAdmin') || Auth::user()->hasRole('master')) {

            //DO Nothing
        } else {

            if (isset($dealer_list) && is_array($dealer_list) && in_array($warranty->user_id, $dealer_list)) {

            } else {
                abort(403);
            }
        }

        $customer = Customer::find($warranty->customer_id);

        $boat = DB::table('boat_order')
                  ->select('order_id', 'mfg', 'year', 'model', 'mfg_status', 'date_delivered',
                      'hull_id', 'user_id')->where('order_id',
                $warranty->order_id)->first();


        /* $manufacturer_id = DB::table('part_manufacturer')
                      ->where('name','like', '%'.$boat->mfg.'%')
                      ->first()
             ->id;*/
        $boat_manuf = explode(" ", $boat->mfg);

        $boat_manufacturer_id = DB::table('boat_modules')
                                  ->where('name', 'like', '%' . $boat_manuf[ 0 ] . '%')
                                  ->first()
            ->id;

        $position = stripos($boat->mfg, "atx");
        if ($position !== false) {
            $boat_manuf[ 0 ] = "Tige";
        }

        $part_manufacturer_id = DB::table('part_manufacturer')
                                  ->where('name', 'like', '%' . $boat_manuf[ 0 ] . '%')
                                  ->first()
            ->id;


        $year = $boat->year;
        $model = $boat->model;

        $year_id = DB::table('part_years')
                     ->where('manufacture_id', $part_manufacturer_id)
                     ->where('year', 'like', '%' . $year . '%')
                     ->first();
        //   ->id;
        $yid = @$year_id->id;
        $model_id = DB::table('part_models')
                      ->where('manufacture_id', $part_manufacturer_id)
                      ->where('year_id', $yid)
                      ->where('name', 'like', '%' . $model . '%')
                      ->first();
        //  ->id;
        $year_model[ 'year_id' ] = $yid;
        $year_model[ 'year_name' ] = @$year;
        $year_model[ 'model_id' ] = @$model_id->id;
        $year_model[ 'model_name' ] = @$model;

        $customer_location = $customer->city . ", " . $customer->country . " " . $customer->state . " " . $customer->zip;


        $usepercentage = DB::table('users')->select('*')->where('id', $warranty->user_id)->get()->first();
        //$usepercentage = DB::table('users')->select('*')->where('id', $boat->user_id)->get()->first();
        $boatname = $boat->mfg;

        $boat_modules = DB::table('boat_modules')
                          ->where('name', 'LIKE', '%' . $boatname . '%')->get()->first();

        $hourrate = 0;
        $partpercentage = 0;

        // Get existing boat base percentage data (stored as JSON in the database)
        $warranty_part_percentage = json_decode(@$usepercentage->warranty_part_percentage, true) ?? [];

        $hourly_rate = json_decode(@$usepercentage->hourly_rate, true) ?? [];


        if (isset($warranty_part_percentage) && array_key_exists($boat_modules->id, $warranty_part_percentage)) {

            $partpercentage = $warranty_part_percentage[ $boat_modules->id ];


        }
        if (isset($hourly_rate) && array_key_exists($boat_modules->id, $hourly_rate)) {

            $hourrate = $hourly_rate[ $boat_modules->id ];
        }

        $permisson = DB::select("SELECT R.name AS RoleName ,P.id As PermissionID, P.name AS PermissionName FROM model_has_roles ur
                                            INNER JOIN roles R on ur.role_id = R.id
                                            INNER JOIN role_has_permissions rp on R.id = rp.role_id
                                            INNER JOIN permissions P on rp.Permission_id = P.id
                                            WHERE ur.model_id = $boat->user_id and (P.name = 'part-msrp-price' or P.name = 'part-dealer-price');");

        if (empty($permisson)) {


            $parts = DB::table('part_catalog_description')
                       ->select('part_catalog_description.id', 'part_catalog_description.dc_part_id',
                           'part_catalog_description.mfg_part', 'part_catalog_description.part_description',
                           'part_catalog_description.uom', 'part_catalog_description.image',
                           'warranty_parts.quantity',
                           'part_catalog_description.dealer_price as price',
                           'warranty_parts.do_not_ship', 'warranty_parts.id as warranty_parts_id',
                           'warranty_parts.return', 'warranty_parts.recieved',
                           'users.name')->selectRaw('part_catalog_description.dealer_price*warranty_parts.quantity as sub_total')
                       ->join('warranty_parts', 'part_catalog_description.id', '=', 'warranty_parts.part_id')
                       ->join('users', 'warranty_parts.user_id', '=', 'users.id')
                       ->where('warranty_parts.warranty_id', $id)->get()->toArray();
        } elseif ($permisson[ 0 ]->PermissionName == "part-msrp-price") {


            $parts = DB::table('part_catalog_description')
                       ->select('part_catalog_description.id', 'part_catalog_description.dc_part_id',
                           'part_catalog_description.mfg_part', 'part_catalog_description.part_description',
                           'part_catalog_description.uom', 'part_catalog_description.image',
                           'warranty_parts.quantity',
                           'part_catalog_description.msrp as price',
                           'warranty_parts.do_not_ship', 'warranty_parts.id as warranty_parts_id',
                           'warranty_parts.return', 'warranty_parts.recieved',
                           'users.name')->selectRaw('part_catalog_description.msrp*warranty_parts.quantity as sub_total')
                       ->join('warranty_parts', 'part_catalog_description.id', '=', 'warranty_parts.part_id')
                       ->join('users', 'warranty_parts.user_id', '=', 'users.id')
                       ->where('warranty_parts.warranty_id', $id)->get()->toArray();
        } else {


            $parts = DB::table('part_catalog_description')
                       ->select('part_catalog_description.id', 'part_catalog_description.dc_part_id',
                           'part_catalog_description.mfg_part', 'part_catalog_description.part_description',
                           'part_catalog_description.uom', 'part_catalog_description.image',
                           'warranty_parts.quantity',
                           'part_catalog_description.dealer_price as price',
                           'warranty_parts.do_not_ship', 'warranty_parts.id as warranty_parts_id',
                           'warranty_parts.return', 'warranty_parts.recieved',
                           'users.name')->selectRaw('part_catalog_description.dealer_price*warranty_parts.quantity as sub_total')
                       ->join('warranty_parts', 'part_catalog_description.id', '=', 'warranty_parts.part_id')
                       ->join('users', 'warranty_parts.user_id', '=', 'users.id')
                       ->where('warranty_parts.warranty_id', $id)->get()->toArray();
        }
        $total_parts = 0;
        if (count($parts) > 0) {


            foreach ($parts as $part) {

                $partprice = ($partpercentage / 100) * $part->sub_total;

                $final = $part->sub_total + $partprice;

                $total_parts = $total_parts + $final;
            }
        }


        $address = DB::table('users_shipping_address')->select('id', 'user_id', 'shipping_name', 'method')
                     ->where('user_id', $boat->user_id)->get()->toArray();

        $shipping_costs = DB::table('warranty_shipping_cost')->select('warranty_shipping_cost.*',
            'users.name')->join('users', 'warranty_shipping_cost.user_id', '=', 'users.id')
                            ->where('warranty_shipping_cost.warranty_id', $warranty->id)->get()->toArray();

        $notes = DB::table('warranty_notes')->select('warranty_notes.*', 'users.name')->join('users',
            'warranty_notes.created_from', '=', 'users.id')
                   ->where('warranty_notes.warranty_id', $warranty->id)->get()->toArray();


        $labors = DB::table('warranty_labor')
                    ->select('warranty_labor.*', 'users.name', 'warranty_labor_group.group',
                        'warranty_labor_option.labor_item')->selectRaw('warranty_labor.laborhours*warranty_labor.hourrate as sub_total')
                    ->join('users', 'warranty_labor.user_id', '=', 'users.id')
                    ->join('warranty_labor_group', 'warranty_labor.groupid', '=', 'warranty_labor_group.id')
                    ->join('warranty_labor_option', 'warranty_labor.laboritemid', '=', 'warranty_labor_option.id')
                    ->where('warranty_labor.warranty_id', $warranty->id)->get()->toArray();


        $total_shipping_cost = 0;
        if (count($shipping_costs) > 0) {


            foreach ($shipping_costs as $shipping_cost) {

                $total_shipping_cost = $total_shipping_cost + $shipping_cost->cost;
            }
        }


        $total_labor_cost = 0;
        if (count($labors) > 0) {


            foreach ($labors as $labor) {

                if ($labor->flatfee != "") {

                    $labor_total = $labor->flatfee;
                } else {

                    $labor_total = (float)$labor->laborhours * (float)$hourrate;

                }
                $total_labor_cost = $total_labor_cost + $labor_total;
            }
        }


        $total_claim = $total_parts + $total_shipping_cost + $total_labor_cost;

        if ($warranty->req_shipping == 0) {
            $shipping = DB::table('users')
                          ->select('users.id', 'users.name', 'address', 'countries.name as ci',
                              'state as sn',
                              'city as co', 'zip', 'phone')
                //->join('cities', 'cities.id', '=', 'users.city')
                //->join('states', 'states.id', '=', 'users.state')
                          ->join('countries', 'countries.id', '=', 'users.country')
                          ->where(['users.id' => $boat->user_id])->first();
        } else {

            $shipping = DB::table('users_shipping_address')
                          ->select('users_shipping_address.id', 'user_id', 'shipping_name', 'address',
                              'city as ci',
                              'state as sn',
                              'countries.name as co', 'users_shipping_address.method',
                              'zip', 'phone', 'carrier', 'comment', 'default')
                //->join('cities', 'cities.id', '=', 'users_shipping_address.city')
                //->join('states', 'states.id', '=', 'users_shipping_address.state')
                          ->join('countries', 'countries.id', '=', 'users_shipping_address.country')
                          ->join('shipping_method', 'shipping_method.id', '=',
                              'users_shipping_address.method')
                          ->where([
                              'users_shipping_address.user_id' => $boat->user_id,
                              'users_shipping_address.method'  => $warranty->req_shipping
                          ])->first();

        }

        $billing = DB::table('users')
                     ->select('users.id', 'users.name as shipping_name', 'address', 'countries.name as country',
                         'state as sn',
                         'city', 'zip', 'phone')
            //->join('cities', 'cities.id', '=', 'users.city')
            // ->join('states', 'states.id', '=', 'users.state')
                     ->join('countries', 'countries.id', '=', 'users.country')
                     ->where(['users.id' => $boat->user_id])->first();


        //  $env = env('AWS_SERVER');
        // $tableImages = array();

        $attachments = DB::table('warranty_attachments')->select('warranty_attachments.*',
            'users.name')->join('users', 'warranty_attachments.user_id', '=', 'users.id')
                         ->where('warranty_id', $warranty->id)
                         ->get()->toArray();


        $laboroptions = DB::table('warranty_labor_group')->distinct()->select('*')
                          ->where('mfg', $boat_manufacturer_id)
                          ->get()->toArray();


        return view('warrantyclaims.admin.show', [
            'warranty'             => $warranty,
            'customer'             => $customer,
            'boat'                 => $boat,
            'customer_location'    => $customer_location,
            'parts'                => $parts,
            'part_manufacturer_id' => $part_manufacturer_id,
            'billing'              => $billing,
            'address'              => $address,
            'total_parts'          => $total_parts,
            'shipping_costs'       => $shipping_costs,
            'total_shipping_cost'  => $total_shipping_cost,
            'total_claim'          => $total_claim,
            'notes'                => $notes,
            'attachments'          => $attachments,
            'shipping'             => $shipping,
            'laboroptions'         => $laboroptions,
            'year_model'           => $year_model,
            'labors'               => $labors,
            'hourrate'             => $hourrate,
            'total_labor_cost'     => $total_labor_cost,
            'partpercentage'       => $partpercentage,
            'boat_manufacturer_id' => $boat_manufacturer_id,
        ]);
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
        if (@$tiers->warranty_management == "No") {
            abort(503, 'User does not have the right permissions.');

        }
        $warranty = DB::table('warranty')->select('*')
                      ->where(['id' => $id])->first();

        $assigned_dealers = DB::table('users_dealer_mapping')->select('*')->where('user_id', '=', Auth::id())->first();
        $dealer_list = json_decode(@$assigned_dealers->dealers);
        if ($dealer_list) {

        } else {
            $dealer_list = array();
        }

        $customer = Customer::find($warranty->customer_id);

        $boat = DB::table('boat_order')
                  ->select('order_id', 'mfg', 'year', 'model', 'mfg_status', 'date_delivered',
                      'hull_id', 'user_id', 'data')->where('order_id',
                $warranty->order_id)->first();


        if (Auth::user()->hasRole('SuperAdmin') || Auth::user()->hasRole('master')) {

            //DO Nothing
        } else {

            $authuser = Auth::user();
            $adminboats = $authuser->boats;
            $admindata = json_decode($adminboats, true) ?? []; // Decode JSON (or set empty array)
            $boatsname = BoatModule::wherein('id', $admindata)->pluck('name')->all();
            if (isset($boatsname) and in_array($boat->mfg, $boatsname)) {
                //DO Nothing
            } else {
                abort(403);
            }

            if (isset($dealer_list) && is_array($dealer_list) && in_array($warranty->user_id, $dealer_list)) {

            } else {
                abort(403);
            }
        }


        /* $manufacturer_id = DB::table('part_manufacturer')
                      ->where('name','like', '%'.$boat->mfg.'%')
                      ->first()
             ->id;*/
        $mapoptionmodel = "";
        if ($warranty->manufacturer_id != "" || $warranty->manufacturer_id > 0) {
            $boat_manuf = explode(" ", $boat->mfg);
            $boat_manufacturer_id = DB::table('boat_modules')
                                      ->where('name', 'like', '%' . $boat_manuf[ 0 ] . '%')
                                      ->first()
                ->id;

            $boat->mfg = DB::table('boat_modules')
                           ->where('id', $warranty->manufacturer_id)
                           ->first()
                ->name;

            $boatId = $warranty->manufacturer_id;   // incoming filter

            $map = WarrantyProductMap::where('parent_boat_id', $boatId)->first();


            $productOptions = explode(',', @$map->product);

            $boatData = json_decode($boat->data, true); // Convert JSON to array
            $idsboat = array_column($boatData, 'id');   // These are model options IDs

            if ($boat_manufacturer_id == @$map->boat_id) {

                $datamapping = DB::table('boat_models_options_specifications as spec')
                                 ->join('boat_models_options as opt', 'spec.model_options_id', '=', 'opt.id')
                                 ->join('boat_models as model', 'opt.model_id', '=', 'model.id')
                                 ->join('boat_modules as boat', 'model.boat_id', '=', 'boat.id')
                                 ->where('boat.id', $boat_manufacturer_id)
                                 ->where(function ($q) use ($productOptions) {
                                     foreach ($productOptions as $option) {
                                         $q->orWhere('opt.name', 'LIKE', '%' . trim($option) . '%');
                                     }
                                 })
                                 ->select(
                                     'model.id',
                                     'spec.id as spec_id',
                                     'spec.model_options_id as option_id',
                                     'spec.description'
                                 )
                                 ->orderBy('opt.ordering')
                                 ->orderBy('spec.ordering')
                                 ->get()
                                 ->toArray();


                foreach ($datamapping as $dm) {
                    // ✅ Now compare option_id with idsboat
                    if (in_array($dm->spec_id, $idsboat)) {
                        // echo "Match Found: Spec ID = " . $dm->spec_id . " | Model Options ID = " . $dm->option_id;
                        $mapoptionmodel = $dm->description;
                        break;
                    }
                }
            }


            // echo "No match found";

        }

        $boat_manuf = explode(" ", $boat->mfg);


        $boat_manufacturer_id = DB::table('boat_modules')
                                  ->where('name', 'like', '%' . $boat_manuf[ 0 ] . '%')
                                  ->first()
            ->id;

        /*  $position = stripos($boat->mfg, "atx");
          if ($position !== false) {
              $boat_manuf[ 0 ] = "Tige";
          }*/

        $part_manufacturer_id = DB::table('part_manufacturer')
                                  ->where('name', 'like', '%' . $boat_manuf[ 0 ] . '%')
            //->where('name', 'like', '%Tige%')
                                  ->first()
            ->id;


        $year = $boat->year;
        $model = $boat->model;

        $year_id = DB::table('part_years')
                     ->where('manufacture_id', $part_manufacturer_id)
                     ->where('year', 'like', '%' . $year . '%')
                     ->first();
        //   ->id;
        $yid = @$year_id->id;
        $model_id = DB::table('part_models')
                      ->where('manufacture_id', $part_manufacturer_id)
                      ->where('year_id', $yid)
                      ->where('name', 'like', '%' . $model . '%')
                      ->first();
        //  ->id;
        $year_model[ 'year_id' ] = $yid;
        $year_model[ 'year_name' ] = @$year;
        $year_model[ 'model_id' ] = @$model_id->id;
        $year_model[ 'model_name' ] = @$model;

        $customer_location = @$customer->city . ", " . @$customer->country . " " . @$customer->state . " " . @$customer->zip;


        $usepercentage = DB::table('users')->select('*')->where('id', $warranty->user_id)->get()->first();
        //$usepercentage = DB::table('users')->select('*')->where('id', $boat->user_id)->get()->first();
        $boatname = $boat->mfg;

        $boat_modules = DB::table('boat_modules')
                          ->where('name', 'LIKE', '%' . $boatname . '%')->get()->first();

        $hourrate = 0;
        $partpercentage = 0;

        // Get existing boat base percentage data (stored as JSON in the database)
        $warranty_part_percentage = json_decode(@$usepercentage->warranty_part_percentage, true) ?? [];

        $hourly_rate = json_decode(@$usepercentage->hourly_rate, true) ?? [];


        if (isset($warranty_part_percentage) && array_key_exists($boat_modules->id, $warranty_part_percentage)) {

            $partpercentage = $warranty_part_percentage[ $boat_modules->id ] ?? 0;


        }
        if (isset($hourly_rate) && array_key_exists($boat_modules->id, $hourly_rate)) {

            $hourrate = $hourly_rate[ $boat_modules->id ] ?? 0;
        }


        $userId = $warranty->user_id;

        $parentusercheck = User::find($userId);

        if (@$parentusercheck->parent_company == 0) {

            $parentid = $userId;
        } else {

            $parentid = $parentusercheck->parent_company;
        }


        $userids = DB::table('users')
                     ->where('parent_company', $parentid)->pluck('id')->toArray();

        array_push($userids, $parentid);

        $permisson = DB::select("SELECT R.name AS RoleName ,P.id As PermissionID, P.name AS PermissionName FROM model_has_roles ur
                                            INNER JOIN roles R on ur.role_id = R.id
                                            INNER JOIN role_has_permissions rp on R.id = rp.role_id
                                            INNER JOIN permissions P on rp.Permission_id = P.id
                                            WHERE ur.model_id = $boat->user_id and (P.name = 'part-msrp-price' or P.name = 'part-dealer-price');");

        $priceField = 'dealer_price';
        $subTotalExpression = 'part_catalog_description.dealer_price * warranty_parts.quantity';

        if ( !empty($permisson) && $permisson[ 0 ]->PermissionName === 'part-msrp-price') {
            $priceField = 'msrp';
            $subTotalExpression = 'part_catalog_description.msrp * warranty_parts.quantity';
        }

        $parts = DB::table('part_catalog_description')
                   ->select(
                       'part_catalog_description.id',
                       'part_catalog_description.dc_part_id',
                       'part_catalog_description.mfg_part',
                       'part_catalog_description.part_description',
                       'part_catalog_description.uom',
                       DB::raw('COALESCE(MIN(part_catalog_images.filename), MIN(model_image_links.image_url)) as image'),
                       'warranty_parts.quantity',
                       "part_catalog_description.$priceField as price",
                       'warranty_parts.do_not_ship',
                       'warranty_parts.id as warranty_parts_id',
                       'warranty_parts.return',
                       'warranty_parts.recieved',
                       'users.name',
                       DB::raw("$subTotalExpression as sub_total")
                   )
                   ->join('warranty_parts', 'part_catalog_description.id', '=', 'warranty_parts.part_id')
                   ->join('users', 'warranty_parts.created_by', '=', 'users.id')
                   ->leftJoin('model_image_links', 'part_catalog_description.id', '=', 'model_image_links.option_id')
                   ->leftJoin('part_catalog_images', 'part_catalog_description.id', '=', 'part_catalog_images.option_id')
                   ->where('warranty_parts.warranty_id', $id)
                   ->groupBy(
                       'part_catalog_description.id',
                       'part_catalog_description.dc_part_id',
                       'part_catalog_description.mfg_part',
                       'part_catalog_description.part_description',
                       'part_catalog_description.uom',
                       'warranty_parts.quantity',
                       'warranty_parts.do_not_ship',
                       'warranty_parts.id',
                       'warranty_parts.return',
                       'warranty_parts.recieved',
                       'users.name',
                       "part_catalog_description.$priceField"
                   )
                   ->get()
                   ->toArray();


        $warranty_reimburse = DB::table('warranty_reimbursement')->select('*')
                                ->where(['warranty_id' => $id])->first();


        $partsall = json_decode(@$warranty_reimburse->parts);
        $partsreimburse = array();
        $custompartsreimburse = array();
        if ($partsall) {
            foreach ($partsall as $partall) {
                $customp = @explode("_", @$partall);

                if (@$customp[ 1 ] == "custom") {
                    $custompartsreimburse [] = @$customp[ 0 ];
                } else {
                    $partsreimburse [] = @$partall;
                }

            }
        }
        $laborreimburse = json_decode(@$warranty_reimburse->labor);
        $shippingreimburse = json_decode(@$warranty_reimburse->shipping);

        $total_reimbursement = 0;

        $total_parts = 0;
        if (count($parts) > 0) {


            foreach ($parts as $part) {

                $partprice = ($partpercentage / 100) * $part->sub_total;

                $final = $part->sub_total + $partprice;

                $total_parts = $total_parts + $final;

                if (is_array($partsreimburse)) {
                    if (in_array($part->id, $partsreimburse)) {
                        $total_reimbursement = $total_reimbursement + $final;
                    }
                }
            }
        }


        $custom_parts = DB::table('warranty_parts_custom')
                          ->select('warranty_parts_custom.*',
                              'users.name')->selectRaw('warranty_parts_custom.unit_price*warranty_parts_custom.quantity as sub_total')
                          ->join('users', 'warranty_parts_custom.created_by', '=', 'users.id')
                          ->where('warranty_parts_custom.warranty_id', $id)->get()->toArray();

        $total_custom_parts = 0;
        if (count($custom_parts) > 0) {

            foreach ($custom_parts as $custom_part) {
                $total_custom_parts = $total_custom_parts + $custom_part->sub_total;


                if (is_array($custompartsreimburse)) {
                    if (in_array($custom_part->id, $custompartsreimburse)) {
                        $total_reimbursement = $total_reimbursement + $custom_part->sub_total;
                    }
                }
            }
        }

        $total_parts = $total_custom_parts + $total_parts;


        $address = DB::table('users_shipping_address')->select('id', 'user_id', 'shipping_name', 'method')
                     ->where('user_id', $boat->user_id)->get()->toArray();

        $shipping_costs = DB::table('warranty_shipping_cost')->select('warranty_shipping_cost.*',
            'users.name')->join('users', 'warranty_shipping_cost.created_by', '=', 'users.id')
                            ->where('warranty_shipping_cost.warranty_id', $warranty->id)
            //  ->whereIn('warranty_shipping_cost.created_by', $userids)
                            ->get()->toArray();

        $total_shipping_cost = 0;
        if (count($shipping_costs) > 0) {


            foreach ($shipping_costs as $shipping_cost) {

                $total_shipping_cost = $total_shipping_cost + $shipping_cost->cost;

                if (is_array($shippingreimburse)) {
                    if (in_array($shipping_cost->id, $shippingreimburse)) {
                        $total_reimbursement = $total_reimbursement + $shipping_cost->cost;
                    }
                }
            }
        }


        $notes = DB::table('warranty_notes')->select('warranty_notes.*', 'users.name')->join('users',
            'warranty_notes.created_from', '=', 'users.id')
                   ->where('warranty_notes.warranty_id', $warranty->id)
            // ->whereIn('warranty_notes.created_from', $userids)
                   ->get()->toArray();


        $labors = DB::table('warranty_labor')
                    ->select('warranty_labor.*', 'users.name', 'warranty_labor_group.group',
                        'warranty_labor_option.labor_item')->selectRaw('warranty_labor.laborhours*warranty_labor.hourrate as sub_total')
                    ->join('users', 'warranty_labor.created_by', '=', 'users.id')
                    ->join('warranty_labor_group', 'warranty_labor.groupid', '=', 'warranty_labor_group.id')
                    ->join('warranty_labor_option', 'warranty_labor.laboritemid', '=', 'warranty_labor_option.id')
                    ->where('warranty_labor.warranty_id', $warranty->id)
            // ->whereIn('warranty_labor.created_by', $userids)
                    ->get()->toArray();

        $customLabors = WarrantyCustomLabor::where('warranty_id', $warranty->id)->get();

        $allLabors = collect();

// Map Normal Labors
        foreach ($labors as $labor) {
            $labor->type = 'normal';
            $labor->labor_item = $labor->labor_item; // already coming from join
            $allLabors->push($labor);
        }

// Map Custom Labors
        foreach ($customLabors as $labor) {
            $labor->type = 'custom';
            $labor->labor_item = $labor->labor_name; // ✅ Rename here
            $labor->group = 'Custom'; // optional, to mark its group
            $labor->name = Auth::user()->name ?? 'Custom'; // optional to show created_by
            $allLabors->push($labor);
        }


        $total_labor_cost = 0;

        if (count($allLabors) > 0) {
            foreach ($allLabors as $labor) {

                if (isset($labor->flatfee) && $labor->flatfee != "") {
                    // Flat fee case (normal labor)
                    $labor_total = $labor->flatfee;
                } else {
                    // Hourly rate case
                    // If custom labor, rate comes from $labor->hourrate directly
                    $rate = isset($labor->hourrate) ? $labor->hourrate : $hourrate;
                    $hours = isset($labor->laborhours) ? $labor->laborhours : 0;
                    $labor_total = (float)$hours * (float)$rate;
                }

                $total_labor_cost += (float)$labor_total;

                // Reimbursement logic
                if (is_array($laborreimburse)) {
                    if (in_array($labor->id, $laborreimburse)) {
                        $total_reimbursement += (float)$labor_total;
                    }
                }
            }
        }


        $total_claim = $total_parts + $total_shipping_cost + $total_labor_cost;

        if ($warranty->req_shipping == 0) {
            $shipping = DB::table('users')
                          ->select('users.id', 'users.name', 'address', 'countries.name as ci',
                              'state as sn',
                              'city as co', 'zip', 'phone')
                //->join('cities', 'cities.id', '=', 'users.city')
                //->join('states', 'states.id', '=', 'users.state')
                          ->join('countries', 'countries.id', '=', 'users.country')
                          ->where(['users.id' => $parentid])->first();
        } else {

            $shipping = DB::table('users_shipping_address')
                          ->select('users_shipping_address.id', 'user_id', 'shipping_name', 'address',
                              'city as ci',
                              'state as sn',
                              'countries.name as co', 'users_shipping_address.method',
                              'zip', 'phone', 'carrier', 'comment', 'default')
                //->join('cities', 'cities.id', '=', 'users_shipping_address.city')
                //->join('states', 'states.id', '=', 'users_shipping_address.state')
                          ->join('countries', 'countries.id', '=', 'users_shipping_address.country')
                          ->join('shipping_method', 'shipping_method.id', '=',
                              'users_shipping_address.method')
                          ->where([
                              //    'users_shipping_address.user_id' => $parentid,
                              'users_shipping_address.id' => $warranty->req_shipping
                          ])->first();

        }

        $billing = DB::table('users')
                     ->select('users.id', 'users.name as shipping_name', 'address', 'countries.name as country',
                         'state as sn',
                         'city', 'zip', 'phone')
            //->join('cities', 'cities.id', '=', 'users.city')
            // ->join('states', 'states.id', '=', 'users.state')
                     ->join('countries', 'countries.id', '=', 'users.country')
                     ->where(['users.id' => $parentid])->first();


        //  $env = env('AWS_SERVER');
        // $tableImages = array();

        $attachments = DB::table('warranty_attachments')->select('warranty_attachments.*',
            'users.name')->join('users', 'warranty_attachments.created_by', '=', 'users.id')
                         ->where('warranty_id', $warranty->id)
            // ->whereIn('warranty_attachments.created_by', $userids)
                         ->get()->toArray();


        $laboroptions = DB::table('warranty_labor_group')->distinct()->select('*')
                          ->where('mfg', $boat_manufacturer_id)
                          ->get()->toArray();


        $orderLogss = DB::table('log_activities')
                        ->select('id', 'subject', 'url', 'method', 'ip', 'agent', 'user_id', 'type',
                            'created_at')
                        ->where(function ($query) use ($id) {
                            $sub = "Order ID: " . $id;
                            $warr = "Warranty Claim ID : " . $id;
                            $query->where('subject', 'like', "%$sub%");
                            $query->orWhere('subject', 'like', "%$warr%");
                        })->where('type', 'warranty')
            // ->orderBy('id', 'desc')->toSql();
                        ->orderBy('id', 'desc')->get();
        $orderLogs = DB::table('order_log_activities')
                       ->select('id', 'subject', 'url', 'method', 'ip',
                           'user_id', 'order_id', 'created_at')
                       ->where(['type' => 'warranty', 'order_id' => $id])->orderBy('created_at', 'DESC')->get();

        $parent = User::find($parentid);

        $orders = DB::table('boat_order')
                    ->select('boat_order.*')
                    ->where('boat_order.order_id', $warranty->order_id)->get()->first();

        $boatname = explode($orders->mfg, " ")[ 0 ];
        $boatmodules = DB::table('boat_modules')
                         ->select('xero_id', 'id')->where('name', 'LIKE', '%' . $orders->mfg . '%')
                         ->get()->first();
        $xero_id = @$boatmodules->xero_id;
        //$xero_id = "";
        if ($xero_id) {
            require public_path('api') . '/vendor/autoload.php';
            // app(XeroController::class)->refreshtokens();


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

            $xeroproject = DB::table('xerowarranty_projects')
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
                // $projectname = $result->getName();
                // $contact_id = $result[ 'contact_id' ];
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
                        ->where('type', 'warranty')
                        ->get()->toArray();


        $servicecoms = DB::table('service_communications')
                         ->leftJoin('service_hins', 'service_hins.service_id', '=', 'service_communications.id')
                         ->leftJoin('boat_order', 'service_hins.order_id', '=', 'boat_order.order_id')
                         ->select('service_communications.*', 'boat_order.dc_id', 'boat_order.order_id')
                         ->where('service_hins.hull_id', $warranty->hull_id)
                         ->where('service_communications.delete_status', 0)
                         ->orderBy('service_communications.updated_at', 'DESC')->get()->toArray();

        $assined = DB::table('assign_extensions')->select('file_limit', 'extensions', 'file_no')->where('type', '=',
            'warranty')->first();
        $file_limit = @$assined->file_limit;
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
        $file_no = @$assined->file_no;

        if ($file_no == "") {
            $file_no = 0;
        }

        $parts_trackingids = DB::table('parts_tracking_id')->where('order_id', $id)->where('type',
            'warranty')->get()->toArray();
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

        $boatmapping = DB::table('boat_modules')
                         ->pluck('warranty_mapping', 'id')
                         ->map(function ($value) {
                             $decoded = json_decode($value, true);

                             return $decoded[ 0 ] ?? null; // Get first value
                         });

        $warrantyStatuses = Status::where('type', 'warranty')
            ->where('is_active', 1)
            ->orderBy('sort_order')
            ->get();  // 👈 ONLY LABELS

        return view('warrantyclaims.admin.edit', [
            'warranty'             => $warranty,
            'customer'             => $customer,
            'boat'                 => $boat,
            'customer_location'    => $customer_location,
            'parts'                => $parts,
            'part_manufacturer_id' => $part_manufacturer_id,
            'billing'              => $billing,
            'address'              => $address,
            'total_parts'          => $total_parts,
            'shipping_costs'       => $shipping_costs,
            'total_shipping_cost'  => $total_shipping_cost,
            'total_claim'          => $total_claim,
            'notes'                => $notes,
            'attachments'          => $attachments,
            'shipping'             => $shipping,
            'laboroptions'         => $laboroptions,
            'year_model'           => $year_model,
            'labors'               => $labors,
            'hourrate'             => $hourrate,
            'total_labor_cost'     => $total_labor_cost,
            'partpercentage'       => $partpercentage,
            'boat_manufacturer_id' => $boat_manufacturer_id,
            'orderLogs'            => $orderLogs,
            'custom_parts'         => $custom_parts,
            'parent'               => $parent,
            'total_reimbursement'  => $total_reimbursement,
            'partsreimburse'       => $partsreimburse,
            'laborreimburse'       => $laborreimburse,
            'shippingreimburse'    => $shippingreimburse,
            'custompartsreimburse' => $custompartsreimburse,
            'adminnotes'           => $adminnotes,
            'xerocontacts'         => $xerocontacts,
            'projectname'          => $projectname,
            'xeroproject'          => $xeroproject,
            'xero_id'              => $xero_id,
            'contact_id'           => $contact_id,
            'warranty_reimburse'   => $warranty_reimburse,
            'servicecoms'          => $servicecoms,
            'file_limit'           => $file_limit,
            'extns'                => $extns,
            'file_no'              => $file_no,
            'partstracking'        => $partstracking,
            'partscustomtracking'  => $partscustomtracking,
            'mapoptionmodel'       => $mapoptionmodel,
            'boatmapping'          => $boatmapping,
            'allLabors'            => $allLabors,
            'warrantyStatuses' => $warrantyStatuses,
        ]);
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

        //  print_r($input); die;
        $statusupdateemail = @$input[ 'statusupdateemail' ] ?? 0;

        $warranty = DB::table('warranty')->select('*')
                      ->where(['id' => $id])->first();
        $boat = DB::table('boat_order')
                  ->select('order_id', 'mfg', 'year', 'model', 'mfg_status',
                      'date_delivered', 'hull_id', 'user_id')
                  ->where('order_id', $warranty->order_id)->first();
        $editdealerclaimid = $input[ 'dc_claim_id' ] == $warranty->dc_claim_id ? "" : " <br />Changed Dealer Claim ID From " . $warranty->dc_claim_id . " To " . $input[ 'dc_claim_id' ];

        $editdealerclaim = $input[ 'dc_claim_number' ] == $warranty->dealer_claim ? "" : " <br />Changed Dealer Claim Number From " . $warranty->dealer_claim . " To " . $input[ 'dc_claim_number' ];
        $editengine_hours = $input[ 'engine_hours' ] == $warranty->engine_hours ? "" : " <br />Changed Engine Hours From " . $warranty->engine_hours . " To " . $input[ 'engine_hours' ];

        $editmfg = $input[ 'mfg_claim_number' ] == $warranty->mfg_claim ? "" : " <br />Changed Mfg From " . $warranty->mfg_claim . " To " . $input[ 'mfg_claim_number' ];

        $editstatus = $input[ 'warranty_status' ] == $warranty->status ? "" : " <br />Changed Status From " . $warranty->status . " To " . $input[ 'warranty_status' ];

        $editfailure = "";

        if (preg_match("/[1-9]/", $input[ 'failure_date' ])) {
            $editfailure = $input[ 'failure_date' ] == date('Y-m-d', strtotime($warranty->failure)) ? "" : " <br />Changed Failure Date
 From " . $warranty->failure . " To " . $input[ 'failure_date' ];
        }

        $status = $input[ 'warranty_status' ];
        $toupdate = "";
        $dateupdate = "";
        if ($status == "New" && $warranty->status != $status) {

            DB::update('update warranty set last_submitted=?,updated_at=? where id = ?',
                [
                    Carbon::now(),
                    Carbon::now(),
                    $id
                ]);
            $status = 'New';

        } elseif ($status == "Pending Approval" && $warranty->status != $status) {

            DB::update('update warranty set pending_approval=?,updated_at=? where id = ?',
                [
                    Carbon::now(),
                    Carbon::now(),
                    $id
                ]);
            $status = 'Pending Approval';
        } elseif ($status == "Accepted" && $warranty->status != $status) {

            DB::update('update warranty set accepted=?,updated_at=? where id = ?',
                [
                    Carbon::now(),
                    Carbon::now(),
                    $id
                ]);
            $status = 'Accepted';
        } elseif ($status == "Declined" && $warranty->status != $status) {
            DB::update('update warranty set declined=?,updated_at=? where id = ?',
                [
                    Carbon::now(),
                    Carbon::now(),
                    $id
                ]);
            $status = 'Declined';
        } elseif ($status == "Info Required" && $warranty->status != $status) {
            DB::update('update warranty set info_required=?,updated_at=? where id = ?',
                [
                    Carbon::now(),
                    Carbon::now(),
                    $id
                ]);
            $status = 'Info Required';
        } elseif ($status == "Resubmitted" && $warranty->status != $status) {
            DB::update('update warranty set last_submitted=?,updated_at=? where id = ?',
                [
                    Carbon::now(),
                    Carbon::now(),
                    $id
                ]);
        } elseif ($status == "Work Completed" && $warranty->status != $status) {
            DB::update('update warranty set work_completed=?,updated_at=? where id = ?',
                [
                    Carbon::now(),
                    Carbon::now(),
                    $id
                ]);
            $status = 'Work Completed';
        } elseif ($status == "Paid" && $warranty->status != $status) {
            DB::update('update warranty set paid=?,updated_at=? where id = ?',
                [
                    Carbon::now(),
                    Carbon::now(),
                    $id
                ]);
            $status = 'Paid';

            $total_reimbursement = $input[ 'totalreimburse' ];
            $creditvalues = array(
                'user_id'     => $warranty->user_id,
                'added_by'    => Auth::id(),
                // 'amount'      => $warranty->total_claim,
                'amount'      => $total_reimbursement,
                'description' => "Warranty ID :WC" . $warranty->id,
                'date_added'  => Carbon::now(),
                'type'        => "add",
                'source'      => "warranty",
                'currency'    => $input[ 'warrantyreimburse_currency' ],
                'created_at'  => Carbon::now(),
                'updated_at'  => Carbon::now()
            );

            DB::table('users_credit')
              ->where('description', 'Warranty ID :WC' . $warranty->id)
              ->delete();
            $insertcredit = DB::table('users_credit')->insertGetId($creditvalues);
            $log = Auth::user()->name . " has Added Credit From Warranty Claim ID WC" . $warranty->id . " For User ID:<b>" . $warranty->user_id . "<br> Amount : " . $warranty->total_claim . "</b>";
            \LogActivity::addToLog($log, $type = 'user');
        }

        if (@$input[ 'rimburseclick' ] == "rimburseclick") {

            $total_reimbursement = $input[ 'totalreimburse' ];
            $creditvalues = array(
                'user_id'     => $warranty->user_id,
                'added_by'    => Auth::id(),
                // 'amount'      => $warranty->total_claim,
                'amount'      => $total_reimbursement,
                'description' => "Warranty ID :WC" . $warranty->id,
                'date_added'  => Carbon::now(),
                'type'        => "add",
                'source'      => "warranty",
                'currency'    => $input[ 'warrantyreimburse_currency' ],
                'created_at'  => Carbon::now(),
                'updated_at'  => Carbon::now()
            );

            DB::table('users_credit')
              ->where('description', 'Warranty ID :WC' . $warranty->id)
              ->delete();
            $insertcredit = DB::table('users_credit')->insertGetId($creditvalues);
            $log = Auth::user()->name . " has Added Credit From Warranty Claim ID WC" . $warranty->id . " For User ID:<b>" . $warranty->user_id . "<br> Amount : " . $warranty->total_claim . "</b>";
            \LogActivity::addToLog($log, $type = 'user');

        }


        $edit_preferences = DB::table('email_preferences_user')->select('email')
                              ->where(['type' => 'warranty', 'user_id' => $warranty->user_id])->get()->toArray();
        $email = [];
        foreach ($edit_preferences as $value) {
            $email[] = trim($value->email);
        }
        $emailId = DB::table('users')->select('id', 'email', 'name', 'parent_company')
                     ->where('id', $warranty->user_id)->first();
        $child = array_filter($edit_preferences);
        if (empty($child)) {
            $updated_emails = DB::table('email_preferences_user')->select('email')
                                ->where(['user_id' => $emailId->parent_company, 'type' => 'warranty'])
                                ->get()->toArray();
            foreach ($updated_emails as $value) {
                $email[] = trim($value->email);
            }
        }
        $send = [
            'email'    => $email,
            'name'     => $emailId->name,
            'subject'  => env('APP_NAME') . " - Notification for Warranty Claim ID: $id",
            'id'       => $id,
            'order_id' => $id,
            'status'   => $status,
            'message'  => '<div>Hey ' . ucfirst($emailId->name) . ',</div><br>
                                <div>Your status for Warranty Claim ID: ' . $id . ' has been updated to Status: ' . $status . '</div><br>
                                <div>Please log in to ' . env('APP_URL') . ' for more details. </div>
                                <br><div>Regards,</div>
                                <div>' . env('APP_NAME') . ' Team</div>
                                ',
            'content'  => [
                'user_name' => ucfirst(Auth::user()->name),
                'order_id'  => $id,
                'status'    => $status,
            ],
        ];
        //dd($send);

        DB::update('update warranty set dc_claim_id=?,dealer_claim=?,engine_hours=?,failure=?,mfg_claim=?,status=?,updated_at=? where id = ?',
            [

                $input[ 'dc_claim_id' ],
                $input[ 'dc_claim_number' ],
                $input[ 'engine_hours' ],
                $input[ 'failure_date' ],
                $input[ 'mfg_claim_number' ],
                $input[ 'warranty_status' ],
                Carbon::now(),
                $id
            ]);

        $name = Auth::user()->name;
        $log = $name . " Updated <b>Warranty Claim ID: " . $warranty->id . '</b>' . $editdealerclaim . $editengine_hours . $editfailure . $editmfg . $editstatus . $editdealerclaimid;
        \OrderLogActivity::OrderaddToLog($log, $type = 'warranty', $warranty->id);
        $notificationLog = "Updated <b>Warranty Claim ID: " . $warranty->id . '</b>' . $editdealerclaim . $editengine_hours . $editfailure . $editmfg . $editstatus . $editdealerclaimid;
        NotificationMessageCenter::adminNotification(Auth::id(), $id, 'warranty', $log, '#warranty');
        NotificationMessageCenter::userNotification($input[ 'user_id' ], $id, 'warranty', $notificationLog,
            '#warranty');

        if ($warranty->status != $status) {

            try {
                if ($statusupdateemail == 1) {

                    $userId = $warranty->user_id;

                    $parentusercheck = User::find($userId);

                    if (@$parentusercheck->parent_company == 0) {

                        $parentid = $userId;
                    } else {

                        $parentid = $parentusercheck->parent_company;
                    }

                    $checksendemail = User::find($parentid);

                    if ($checksendemail->send_email == 1) {

                        EmailTemplatesController::sendEmail($send, "status_warranty_claim", "dealer");
                        /*Mail::send([], [], function ($message) use ($send) {
                            $message->to($send[ 'email' ])
                                    ->subject($send[ 'subject' ])->addPart($send[ 'message' ], 'text/html');
                        });*/
                        EmailLogs::sendLogs($emailId->id, $id, 'warranty', $send[ 'email' ], $send[ 'subject' ],
                            $send[ 'message' ]);
                    }

                }
            } catch (\Exception $e) {

                if ($input[ 'redirect' ] == 'on') {
                    return redirect('/warrantyclaimsadmin/' . $id . '/edit')->with('success',
                        'Warranty Updated successfully, but Email not sent. ');
                } elseif ($input[ 'redirect' ] == 'off') {
                    return redirect('/warrantyclaimsadmin/')->with('success',
                        'Warranty Updated successfully, but Email not sent.');
                }

                // Optional: show or return a user-friendly message
                // return response()->json(['error' => 'Failed to send status update email.'], 500);
            }

            if ($input[ 'redirect' ] == 'on') {
                return redirect('/warrantyclaimsadmin/' . $id . '/edit')->with('success',
                    'Warranty Updated successfully.');
            } elseif ($input[ 'redirect' ] == 'off') {
                return redirect('/warrantyclaimsadmin/')->with('success', 'Warranty Updated successfully.');
            }

        }

        return redirect('/warrantyclaimsadmin/')->with('success', 'Warranty Updated successfully.');
    }


    public function updatereimburse(Request $request)
    {
        $input = $request->all();

        parse_str($input[ 'form_data' ], $checkboxes);

        $warranty_id = $input[ 'warranty_id' ];
        $total_reimbursement = $input[ 'total_reimburse' ];

        $warranty_reimburse = DB::table('warranty_reimbursement')->select('*')
                                ->where(['warranty_id' => $warranty_id])->first();

        if ($warranty_reimburse) {

            DB::update('update warranty_reimbursement set parts=?,labor=?,shipping=?,total_reimbursement=?,currency=?,updated_at=? where warranty_id = ?',
                [

                    json_encode(@$checkboxes[ 'partscheckbox' ]),
                    json_encode(@$checkboxes[ 'laborcheckbox' ]),
                    json_encode(@$checkboxes[ 'shippingcheckbox' ]),
                    $total_reimbursement,
                    @$checkboxes[ 'currency_invoice' ],
                    Carbon::now(),
                    $warranty_id
                ]);

        } else {

            $data = [

                'warranty_id'         => $warranty_id,
                'created_by'          => Auth::id(),
                'parts'               => json_encode(@$checkboxes[ 'partscheckbox' ]),
                'labor'               => json_encode(@$checkboxes[ 'laborcheckbox' ]),
                'shipping'            => json_encode(@$checkboxes[ 'shippingcheckbox' ]),
                'total_reimbursement' => $total_reimbursement,
                'currency'            => @$checkboxes[ 'currency_invoice' ],
                'created_at'          => date('Y-m-d H:i:s'),
                'updated_at'          => date('Y-m-d H:i:s'),
            ];

            $insert = DB::table('warranty_reimbursement')->insertGetId($data);

        }

        return response()->json(['success' => '1']);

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

    public function DeleteWarrantyOrder(Request $request)
    {

        if ($request->ajax()) {
            $input = $request->all();

            $tid = $input[ 'data' ];
            $tids = explode("_", $tid);
            $transactionid = $tids[ 1 ];

            $name = Auth::user()->name;
            $log = $name . " Deleted  <b>Warranty Claim ID: " . $transactionid . "</b>";
//dd($log);
            \OrderLogActivity::OrderaddToLog($log, $type = 'warranty', $transactionid);

            NotificationMessageCenter::adminNotification(Auth::id(), $transactionid, 'warranty', $log, '#warranty');
            //\OrderLogActivity::OrderaddToLog($log, $type = 'warranty', $transactionid);

            /* DB::table('boat_order')
               ->where('order_id', $transactionid)
               ->delete();*/

            DB::update('update warranty set delete_status=?,updated_at=? where id = ?',
                [
                    1,
                    Carbon::now(),
                    $transactionid
                ]);
        }

        return response()->json($request);

    }

    public function GetAttachments(Request $request)
    {

        if ($request->ajax()) {
            $input = $request->all();

            $images = DB::table('warranty_attachments')
                        ->where('id', $input[ 'warranty_attachment_id' ])
                        ->get()->first();

            $organizationkey = Session::get('organization_key');
            $env = env('AWS_SERVER') . '/' . $organizationkey;

            $imagepath = $env . '/' . $images->user_id . '/' . 'warrantyattachments/' . $images->warranty_id . '/' . $images->filename;
            $bucketimage = Storage::disk('s3')->temporaryUrl(
                $imagepath, Carbon::now()->addMinutes(2)
            );

            return $bucketimage;

        }


    }

    /**
     * To Restore the Warranty
     *
     * @param Request $request
     * @return int
     */
    public function restoreOrders(Request $request)
    {
        $log = Auth::user()->name . " Restored the <b>Warranty Claim ID: " . $request->id . "</b>";;

        \OrderLogActivity::OrderaddToLog($log, 'warranty', $request->id);
        NotificationMessageCenter::adminNotification(Auth::id(), $request->id, 'warranty', $log, '#warranty');

        DB::table('warranty')
          ->where(['id' => $request->id])
          ->update(
              [
                  'delete_status' => 0,
                  'updated_at'    => date('Y-m-d h:i:s'),
              ]
          );

        return response()->json($request);
    }

    /**
     * To delete the order from Warranty
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function permanentDelete(Request $request)
    {
        $log = Auth::user()->name . " Permanently Deleted the <b>Warranty Claim ID: " . $request->id . "</b>";

        DB::table('warranty')->where(['id' => $request->id])->delete();
        DB::table('warranty_parts')->where(['warranty_id' => $request->id])->delete();
        DB::table('warranty_parts_custom')->where(['warranty_id' => $request->id])->delete();
        DB::table('warranty_labor')->where(['warranty_id' => $request->id])->delete();
        DB::table('warranty_attachments')->where(['warranty_id' => $request->id])->delete();
        DB::table('warranty_notes')->where(['warranty_id' => $request->id])->delete();
        DB::table('warranty_shipping_cost')->where(['warranty_id' => $request->id])->delete();

        \OrderLogActivity::OrderaddToLog($log, 'warranty', $request->id);
        $request->session()->flash('success',
            'Warranty ID: ' . $request->id . ' Permanently Deleted successfully.');

        return response()->json($request);
    }

    public function GetAttachmentsGrid(Request $request)
    {
        $input = $request->all();

        $images = DB::table('warranty_attachments')
                    ->where('warranty_id', $input[ 'order_id' ])
                    ->orderBy('updated_at', 'desc')
                    ->get()->toArray();
        $organizationkey = Session::get('organization_key');
        $env = env('AWS_SERVER') . '/' . $organizationkey;
        $thumbnails = array();
        foreach ($images as $image) {


            $imagepath = $env . '/' . $image->user_id . '/' . 'warrantyattachments/' . $image->warranty_id . '/' . $image->filename;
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
                $html .= ''; // OPEN ROW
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
                    ".png") !== false || strpos($thumbnail->filename, ".JPEG") !== false) {

                $pdfimage = "<img src = '$thumbnail->filename' width='250px' height='200px' style='padding:10px' />";


            } elseif (strpos($thumbnail->filename, ".doc") !== false || strpos($thumbnail->filename,
                    ".docx") !== false) {

                $pdf = asset("img/docs.jpeg");

                $pdfimage = "<img src = '$pdf' width='250px' height='200px' style='padding:10px' />";

            } else {

                $pdf = asset("img/default.jpeg");

                $pdfimage = "<img src = '$pdf' width='250px' height='200px' style='padding:10px' />";


            }

            //$pdflink = "<a href='$thumbnail->filename' target='_blank'>$pdfimage</a>";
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


            $html .= '<div class="col-md-2 datetime" id="grid_' . $key . '" data-datetime="' . $thumbnail->updated_at . '">' . $pdflink . '<br /> <a title="Delete" href="javascript:;"
                                                   onclick="return  deleteAttachmentRow($(this), ' . $key . ', ' . $count . ')"
                                                   id="attachment-delete"><span style="color: #d52a1a">Delete</span>
                                                </a> <small style="font-size:70%;margin-left: 50px;">' . $thumbnail->updated_at . ' </small><a  title="Edit" href="javascript:;"
                                                   id="edit_attachment" data-id="' . $key . '"><span style="color: #1a4d80 !important">Edit</span></a><br /><span class="descgrid" title="' . @$thumbnail->description . '" id="imagedesc_' . $key . '">' . @$thumbnail->description . '</span></div>';
            // $html .= '<div class="col"> col ' . $i . '</div>';

            if ($i % $totalItemPerLine == ($totalItemPerLine - 1)) {
                //$html .= '</div>'; // CLOSE ROW
            }

            $count++;
            $i++;
        }
        $html .= '<div class="clear"></div>';

        return response()->json($html);


    }

    public function EditWarrantyDescription(Request $request)
    {
        $input = $request->all();

        $attachment_id = $input[ 'attachment_id' ];
        $desc = $input[ 'attachment_desc' ];

        DB::update('update warranty_attachments set description=?,updated_at=? where id = ?',
            [

                $desc,
                Carbon::now(),
                $attachment_id
            ]);

        return response()->json($desc);

    }


    public
    function updatepartstrack(
        Request $request
    ) {
        $input = $request->all();


        parse_str($input[ 'form_data' ], $checkboxes);

        $order_id = $input[ 'order_id' ];
        $type = $input[ 'type' ];
        $tracking_id = $checkboxes[ 'trackparts_id' ];
        $parts = @$checkboxes[ 'partscheckboxtrack' ];

        $trackingemail = @$checkboxes[ 'trackingemail' ];
        $user_id = @$checkboxes[ 'user_id' ];
        $user = User::find($user_id);
        $name = $user->name;

        $email_type = $input[ 'email_type' ];
        // print_r($checkboxes); die;
        if ($parts) {
            $parts_name = "";
            foreach ($parts as $part) {
                $data = [

                    'order_id'   => $order_id,
                    'created_by' => Auth::id(),
                    'parts'      => (@$part),

                    'tracking_id' => $tracking_id,
                    'type'        => $type,
                    'created_at'  => date('Y-m-d H:i:s'),
                    'updated_at'  => date('Y-m-d H:i:s'),
                ];


                $insert = DB::table('parts_tracking_id')->insertGetId($data);

                if (strpos($part, "_custom") !== false) {

                    $partid = explode("_", $part)[ 0 ];
                    $pnames = DB::table('parts_custom')->where('id',
                        @$partid)->get()->first();

                    $parts_name .= $pnames->part_description . "<br />";
                } else {
                    $pnames = DB::table('part_catalog_description')->where('id',
                        @$part)->get()->first();

                    $parts_name .= @$pnames->part_description . "<br />";
                }
            }


            if (@$trackingemail == 1) {
                $edit_preferences = DB::table('email_preferences_user')->select('email')
                                      ->where(['type' => $type, 'user_id' => $user_id])->get()->toArray();
                $email = [];
                foreach ($edit_preferences as $value) {
                    $email[] = trim($value->email);
                }
                $emailId = DB::table('users')->select('email', 'name', 'id', 'parent_company')
                             ->where('id', $user_id)->first();
                $child = array_filter($edit_preferences);
                if (empty($child)) {
                    $updated_emails = DB::table('email_preferences_user')->select('email')
                                        ->where(['user_id' => $emailId->parent_company, 'type' => $type])
                                        ->get()->toArray();
                    foreach ($updated_emails as $value) {
                        $email[] = trim($value->email);
                    }
                }


                $send = [
                    'email'    => $email,
                    'order_id' => $order_id,
                    'content'  => [
                        'user_name'     => ucfirst($name),
                        'parts_name'    => $parts_name,
                        'trackparts_id' => $tracking_id,

                    ],
                ];

                try {

                    $userId = $user_id;

                    $parentusercheck = User::find($userId);

                    if (@$parentusercheck->parent_company == 0) {

                        $parentid = $userId;
                    } else {

                        $parentid = $parentusercheck->parent_company;
                    }

                    $checksendemail = User::find($parentid);

                    if ($checksendemail->send_email == 1) {

                        EmailTemplatesController::sendEmail($send, $email_type, "dealer");
                    }

                    return response()->json(['success' => '1']);
                } catch (\Exception $e) {

                    return response()->json(['success' => '1', 'error' => 'Failed to send status update email.']);

                }
            }
        }

        return response()->json(['success' => '1']);

    }

    public function DeletePartTracking(Request $request)
    {


        if ($request->ajax()) {


            $type = $request->type;
            $part_id = $request->part_id;
            $order_id = $request->order_id;
            $part_type = $request->part_type;

            if ($part_type == 'custom_parts') {

                $part_id = $part_id . "_custom";

            }


            DB::table('parts_tracking_id')
              ->where('parts', $part_id)
              ->where('order_id', $order_id)
              ->where('type', $type)
              ->delete();
            $name = Auth::user()->name;
            $log = $name . " Deleted Part Tracking For <b>Warranty Claim ID: " . $order_id . "</b><br> Part ID:  " . $part_id . '';
            \OrderLogActivity::OrderaddToLog($log, $type = 'warranty', $order_id);

            NotificationMessageCenter::adminNotification(Auth::id(), $order_id, 'warranty', $log, '#warranty');

            return response()->json(['success' => '1']);
        }
    }


    public function ReimburseRefresh(Request $request)
    {


        if ($request->ajax()) {

            $input = $request->all();

            $warranty_id = $input[ 'warranty_id' ];

            $warranty = DB::table('warranty')->select('*')
                          ->where(['id' => $warranty_id])->first();
            $boat = DB::table('boat_order')
                      ->select('order_id', 'mfg', 'year', 'model', 'mfg_status', 'date_delivered',
                          'hull_id', 'user_id')->where('order_id',
                    $warranty->order_id)->first();

            $permisson = DB::select("SELECT R.name AS RoleName ,P.id As PermissionID, P.name AS PermissionName FROM model_has_roles ur
                                            INNER JOIN roles R on ur.role_id = R.id
                                            INNER JOIN role_has_permissions rp on R.id = rp.role_id
                                            INNER JOIN permissions P on rp.Permission_id = P.id
                                            WHERE ur.model_id = $boat->user_id and (P.name = 'part-msrp-price' or P.name = 'part-dealer-price');");

            if (empty($permisson)) {


                $parts = DB::table('part_catalog_description')
                           ->select('part_catalog_description.id', 'part_catalog_description.dc_part_id',
                               'part_catalog_description.mfg_part', 'part_catalog_description.part_description',
                               'part_catalog_description.uom', 'part_catalog_description.image',
                               'warranty_parts.quantity',
                               'part_catalog_description.dealer_price as price',
                               'warranty_parts.do_not_ship', 'warranty_parts.id as warranty_parts_id',
                               'warranty_parts.return', 'warranty_parts.recieved',
                               'users.name')->selectRaw('part_catalog_description.dealer_price*warranty_parts.quantity as sub_total')
                           ->join('warranty_parts', 'part_catalog_description.id', '=', 'warranty_parts.part_id')
                           ->join('users', 'warranty_parts.created_by', '=', 'users.id')
                           ->where('warranty_parts.warranty_id', $warranty_id)
                    // ->whereIn('warranty_parts.created_by', $userids)
                           ->get()->toArray();
            } elseif ($permisson[ 0 ]->PermissionName == "part-msrp-price") {


                $parts = DB::table('part_catalog_description')
                           ->select('part_catalog_description.id', 'part_catalog_description.dc_part_id',
                               'part_catalog_description.mfg_part', 'part_catalog_description.part_description',
                               'part_catalog_description.uom', 'part_catalog_description.image',
                               'warranty_parts.quantity',
                               'part_catalog_description.msrp as price',
                               'warranty_parts.do_not_ship', 'warranty_parts.id as warranty_parts_id',
                               'warranty_parts.return', 'warranty_parts.recieved',
                               'users.name')->selectRaw('part_catalog_description.msrp*warranty_parts.quantity as sub_total')
                           ->join('warranty_parts', 'part_catalog_description.id', '=', 'warranty_parts.part_id')
                           ->join('users', 'warranty_parts.created_by', '=', 'users.id')
                           ->where('warranty_parts.warranty_id', $warranty_id)
                    //  ->whereIn('warranty_parts.created_by', $userids)
                           ->get()->toArray();
            } else {


                $parts = DB::table('part_catalog_description')
                           ->select('part_catalog_description.id', 'part_catalog_description.dc_part_id',
                               'part_catalog_description.mfg_part', 'part_catalog_description.part_description',
                               'part_catalog_description.uom', 'part_catalog_description.image',
                               'warranty_parts.quantity',
                               'part_catalog_description.dealer_price as price',
                               'warranty_parts.do_not_ship', 'warranty_parts.id as warranty_parts_id',
                               'warranty_parts.return', 'warranty_parts.recieved',
                               'users.name')->selectRaw('part_catalog_description.dealer_price*warranty_parts.quantity as sub_total')
                           ->join('warranty_parts', 'part_catalog_description.id', '=', 'warranty_parts.part_id')
                           ->join('users', 'warranty_parts.created_by', '=', 'users.id')
                           ->where('warranty_parts.warranty_id', $warranty_id)
                    // ->whereIn('warranty_parts.created_by', $userids)
                           ->get()->toArray();
            }

            $warranty_reimburse = DB::table('warranty_reimbursement')->select('*')
                                    ->where(['warranty_id' => $warranty_id])->first();

            $partsall = json_decode(@$warranty_reimburse->parts);
            $partsreimburse = array();
            $custompartsreimburse = array();
            if ($partsall) {
                foreach ($partsall as $partall) {
                    $customp = @explode("_", @$partall);

                    if (@$customp[ 1 ] == "custom") {
                        $custompartsreimburse [] = @$customp[ 0 ];
                    } else {
                        $partsreimburse [] = @$partall;
                    }

                }
            }
            $laborreimburse = json_decode(@$warranty_reimburse->labor);
            $shippingreimburse = json_decode(@$warranty_reimburse->shipping);

            $total_reimbursement = 0;

            $usepercentage = DB::table('users')->select('*')->where('id', $warranty->user_id)->get()->first();
            //$usepercentage = DB::table('users')->select('*')->where('id', $boat->user_id)->get()->first();
            $boatname = $boat->mfg;

            $boat_modules = DB::table('boat_modules')
                              ->where('name', 'LIKE', '%' . $boatname . '%')->get()->first();

            $hourrate = 0;
            $partpercentage = 0;

            // Get existing boat base percentage data (stored as JSON in the database)
            $warranty_part_percentage = json_decode(@$usepercentage->warranty_part_percentage, true) ?? [];

            $hourly_rate = json_decode(@$usepercentage->hourly_rate, true) ?? [];


            if (isset($warranty_part_percentage) && array_key_exists($boat_modules->id, $warranty_part_percentage)) {

                $partpercentage = $warranty_part_percentage[ $boat_modules->id ];


            }
            if (isset($hourly_rate) && array_key_exists($boat_modules->id, $hourly_rate)) {

                $hourrate = $hourly_rate[ $boat_modules->id ];
            }

            $total_parts = 0;
            if (count($parts) > 0) {


                foreach ($parts as $part) {

                    $partprice = ($partpercentage / 100) * $part->sub_total;

                    $final = $part->sub_total + $partprice;

                    $total_parts = $total_parts + $final;

                    if (is_array($partsreimburse)) {
                        if (in_array($part->id, $partsreimburse)) {
                            $total_reimbursement = $total_reimbursement + $final;
                        }
                    }
                }
            }

            $custom_parts = DB::table('warranty_parts_custom')
                              ->select('warranty_parts_custom.*',
                                  'users.name')->selectRaw('warranty_parts_custom.unit_price*warranty_parts_custom.quantity as sub_total')
                              ->join('users', 'warranty_parts_custom.created_by', '=', 'users.id')
                              ->where('warranty_parts_custom.warranty_id', $warranty_id)->get()->toArray();

            $total_custom_parts = 0;
            if (count($custom_parts) > 0) {

                foreach ($custom_parts as $custom_part) {
                    $total_custom_parts = $total_custom_parts + $custom_part->sub_total;


                    if (is_array($custompartsreimburse)) {
                        if (in_array($custom_part->id, $custompartsreimburse)) {
                            $total_reimbursement = $total_reimbursement + $custom_part->sub_total;
                        }
                    }
                }
            }

            $total_parts = $total_custom_parts + $total_parts;

            $partmodal_details = '';

            $partmodal_details .= '<div class="table-responsive">';
            $che = '';
            if ((count($parts) + count($custom_parts)) == (count($partsreimburse) + count($custompartsreimburse))) {
                $che = "checked";
            }
            $partmodal_details .= '<input type="checkbox" class="partscheck" id="select_allparts" ' . $che . '  />
                                                            Select all Parts<br/>
                                                            <table class="table table-on-create" id="partmodal-table" style="">
                                                                <thead class="thead-dark table-bordered">
                                                                <tr class="">
                                                                    <th></th>
                                                                    <th>ID</th>
                                                                    <th>Created By</th>
                                                                    <th>Qty</th>
                                                                    <th>Mfg Part #</th>
                                                                    <th>Part Description</th>
                                                                    <th>Price</th>
                                                                    <th>Total</th>

                                                                </tr>
                                                                </thead>';
            $count = 1;
            foreach ($parts as $value => $option) {
                if ((is_array($partsreimburse) && in_array($option->id, $partsreimburse))) {
                    $pche = "checked";
                } else {
                    $pche = "";
                }
                $partmodal_details .= '<tr class="data-row" id="tr_' . $count . '">
                                                                            <?php //dd($data); ?>
                                                                        <td><input type="checkbox" class="partscheck"
                                                                                   value="' . $option->id . '" name="partscheckbox[]" ' . $pche . '>
                                                                        </td>

                                                                        <td style="display: none;"
                                                                            class="result_id">c_' . $option->warranty_parts_id . '</td>
                                                                        <td class="c">' . $count . '</td>
                                                                        <td class="created_by">' . $option->name . '</td>
                                                                        <td class="qty" data-value="' . $option->quantity . '"
                                                                            id="qty_' . $count . '">' . $option->quantity . '</td>


                                                                        <td class="mfg_part">' . $option->mfg_part . '</td>
                                                                        <td class="desc">' . $option->part_description . '</td>

                                                                        <td class="price"
                                                                            id="' . $option->warranty_parts_id . '">';
                $partprice = ($partpercentage / 100) * $option->price;

                $final = $option->price + $partprice;
                $partmodal_details .= '<span
                                                                                class="text-right">$' . number_format((float)$final,
                        2, '.', '') . '</span>
                                                                        </td>';


                $finalAmount = $final * $option->quantity;
                $partmodal_details .= ' <td class="sub" id="' . $count . '" align="right"
                                                                            data-value="' . $option->quantity . '">
                                                        <span
                                                            class="text-right">$' . number_format((float)$finalAmount,
                        2, '.', '') . '</span>
                                                                        </td>';


                $count++;
                $partmodal_details .= '</tr>';
            }

            foreach ($custom_parts as $value => $option) {
                if ((is_array($custompartsreimburse) && in_array($option->id, $custompartsreimburse))) {
                    $cche = "checked";
                } else {
                    $cche = "";
                }

                $partmodal_details .= '<tr class="data-row" id="tr_' . $count . '">

                                                                        <td><input type="checkbox" class="partscheck"
                                                                                   value="' . $option->id . '_custom" name="partscheckbox[]" ' . $cche . '>
                                                                        </td>

                                                                        <td class="c">' . $count . '</td>
                                                                        <td style="display: none;"
                                                                            class="result_id">c_' . $option->id . '</td>

                                                                        <td class="created_by">' . $option->name . '</td>
                                                                        <td class="qty" data-value="' . $option->quantity . '"
                                                                            id="qty_' . $count . '">' . $option->quantity . '</td>

                                                                        <td class="mfg_part"></td>
                                                                        <td class="desc">' . $option->part_description . '</td>

                                                                        <td class="price" id="' . $option->id . '">

                                                                           <span class="text-right">$' . number_format((float)$option->unit_price,
                        2, '.', '') . '</span>
                                                                        </td>

                                                                        <td class="sub " id="' . $count . '" align="right"
                                                                            data-value="' . $option->quantity . '">
                                                        <span
                                                            class="text-right">$' . number_format((float)$option->sub_total,
                        2, '.', '') . '</span> </td>';

                $count++;
                $partmodal_details .= '</tr>';
            }

            $partmodal_details .= '</table></div>';

            $labors = DB::table('warranty_labor')
                        ->select('warranty_labor.*', 'users.name', 'warranty_labor_group.group',
                            'warranty_labor_option.labor_item')->selectRaw('warranty_labor.laborhours*warranty_labor.hourrate as sub_total')
                        ->join('users', 'warranty_labor.created_by', '=', 'users.id')
                        ->join('warranty_labor_group', 'warranty_labor.groupid', '=', 'warranty_labor_group.id')
                        ->join('warranty_labor_option', 'warranty_labor.laboritemid', '=', 'warranty_labor_option.id')
                        ->where('warranty_labor.warranty_id', $warranty->id)
                // ->whereIn('warranty_labor.created_by', $userids)
                        ->get()->toArray();
            if (is_array($laborreimburse) && count($labors) == count($laborreimburse)) {
                $lche = "checked";
            } else {
                $lche = "";
            }


            // ➕ Fetch Custom Labors
            $customLabors = DB::table('warranty_custom_labor')
                              ->select('warranty_custom_labor.*', 'users.name')
                              ->join('users', 'warranty_custom_labor.created_by', '=', 'users.id')
                              ->where('warranty_custom_labor.warranty_id', $warranty->id)
                              ->get()->toArray();

            $labormodal = '';
            $labormodal .= '<div class="table-responsive">

                                                        <input type="checkbox" class="laborcheck" id="select_alllabor" ' . $lche . ' />
                                                        Select all
                                                        Labor<br/>
                                                        <table class="table table-on-create" id="labormodal-table"
                                                               style="margin-top: 30px;">
                                                            <thead class="thead-dark table-bordered">
                                                            <tr class="">
                                                                <th></th>
                                                                <th>ID</th>
                                                                <th>Created By</th>
                                                                <th>Group</th>
                                                                <th>Labor Item</th>
                                                                <th>Comment</th>
                                                                <th>Hours</th>
                                                                <th>Rate</th>
                                                                <th>Total</th>

                                                            </tr>
                                                            </thead>';

            $count = 1;
            foreach ($labors as $value => $option) {
                $labor_total = "";
                if ($option->flatfee != "") {

                    $labor_total = $option->flatfee;
                } else {

                    $labor_total = $option->sub_total;

                }
                if ((is_array($laborreimburse) && in_array($option->id, $laborreimburse))) {
                    $leche = "checked";
                } else {
                    $leche = "";
                }

                $labormodal .= '<tr class="data-row" id="' . $count . '"><td><input type="checkbox" class="laborcheck" value="' . $option->id . '"
                                                                               name="laborcheckbox[]" ' . $leche . '>
                                                                    </td>
                                                                    <td class="c">' . $count . '</td>
                                                                    <td style="display: none;" class="result_id">' . $option->id . '</td>
                                                                    <td class="created_by">' . $option->name . '</td>

                                                                    <td class="group">' . $option->group . '</td>
                                                                    <td class="labor_item">' . $option->labor_item . '</td>
                                                                    <td class="labor_comments">' . $option->comments . '</td>
                                                                    <td class="labor_hours">' . $option->laborhours . '</td>
                                                                    <td class="labor_rate"><span class="text-right">$' . $hourrate . '</span>
                                                                    </td>
                                                                    <td class="labor_total" id="labor_total"><span
                                                                            class="text-right">$' . $labor_total . '</span></td>';

                $count++;
                $labormodal .= '</tr>';
            }
            foreach ($customLabors as $option) {
                // ✅ Check if already selected for reimbursement
                if (is_array($laborreimburse) && in_array($option->id . '_custom', $laborreimburse)) {
                    $leche = "checked";
                } else {
                    $leche = "";
                }

                // Calculate total same way as saved
                $labor_total = $option->total ?? ($option->laborhours * $option->hourrate);

                $labormodal .= '<tr class="data-row custom-labor-row" id="' . $count . '">
                        <td><input type="checkbox" class="laborcheck" value="' . $option->id . '_custom"
                                   name="laborcheckbox[]" ' . $leche . '></td>
                        <td class="c">' . $count . '</td>
                        <td style="display: none;" class="result_id">c_' . $option->id . '</td>
                        <td class="created_by">' . $option->name . '</td>
                        <td class="group">Custom</td>
                        <td class="labor_item">' . $option->labor_name . '</td>
                        <td class="labor_comments">' . $option->comments . '</td>
                        <td class="labor_hours">' . $option->laborhours . '</td>
                        <td class="labor_rate"><span class="text-right">$' . number_format((float)$option->hourrate,2,'.','') . '</span></td>
                        <td class="labor_total"><span class="text-right">$' . number_format((float)$labor_total, 2, '.', '') . '</span></td>
                    </tr>';
                $count++;
            }
            $labormodal .= '</table></div>';

            $shippingmodal = '';

            $shippingmodal .= '<div class="table-responsive">';
            $shipping_costs = DB::table('warranty_shipping_cost')->select('warranty_shipping_cost.*',
                'users.name')->join('users', 'warranty_shipping_cost.created_by', '=', 'users.id')
                                ->where('warranty_shipping_cost.warranty_id', $warranty->id)
                //  ->whereIn('warranty_shipping_cost.created_by', $userids)
                                ->get()->toArray();
            if (is_array($shippingreimburse) && count($shipping_costs) == count($shippingreimburse)) {
                $sche = "checked";
            } else {
                $sche = "";
            }
            $shippingmodal .= '<input type="checkbox" class="shippingcheck" id="select_allshipping" ' . $sche . ' />
                                                        Select all Shipping
                                                        <br/>
                                                        <table class="table table-on-create" id="shippingmodal-table"
                                                               style="margin-top: 30px;">
                                                            <thead class="thead-dark table-bordered">
                                                            <tr class="">
                                                                <th></th>
                                                                <th>ID</th>
                                                                <th>Created By</th>
                                                                <th>Description</th>
                                                                <th>Cost</th>
                                                                <th>Include in Total</th>
                                                            </tr>
                                                            </thead>';
            $count = 1;
            foreach ($shipping_costs as $value => $option) {
                if ((is_array($shippingreimburse) && in_array($option->id, $shippingreimburse))) {
                    $seche = "checked";
                } else {
                    $seche = "";
                }

                if ($option->include_in_total == 1) {
                    $intotal = "checked";
                } else {
                    $intotal = "";
                }
                $shippingmodal .= '<tr class="data-row" id="tr_' . $count . '">

                                                                    <td><input type="checkbox" class="shippingcheck" value="' . $option->id . '"
                                                                               name="shippingcheckbox[]" ' . $seche . '>
                                                                    </td>
                                                                    <td class="c">' . $count . '</td>
                                                                    <td style="display: none;"
                                                                        class="result_id">' . $option->id . '</td>
                                                                    <td class="created_by">' . $option->name . '</td>
                                                                    <td class="shipping_desc">' . $option->description . '</td>
                                                                    <td class="cost" data-value="' . $option->cost . '"
                                                                        id="cost_' . $count . '">' . $option->cost . '</td>
                                                                    <td id="include_in_total" class="include_in_total"><input
                                                                            type="checkbox" id="includeintotal"  ' . $intotal . '   disabled></td>';


                $count++;
                $shippingmodal .= '</tr>';
            }
            $shippingmodal .= '</table></div>';

            return response()->json([
                'partmodal_details' => $partmodal_details,
                'shippingmodal'     => $shippingmodal,
                'labormodal'        => $labormodal
            ]);


        }
    }

    public function storeCustomlabor(Request $request)
    {
        $request->validate([
            'warranty_id' => 'required|integer',
            'labor_name'  => 'required|string',
            'laborhours'  => 'required|numeric',
            'hourrate'    => 'required|numeric',
        ]);

        $labor = new WarrantyCustomLabor();
        $labor->warranty_id = $request->warranty_id;
        $labor->created_by = Auth::id();
        $labor->user_id = $request->user_id;
        $labor->labor_name = $request->labor_name;
        $labor->comments = $request->comments;
        $labor->laborhours = $request->laborhours;
        $labor->hourrate = $request->hourrate;
        $labor->total = $request->laborhours * $request->hourrate;
        $labor->save();

        return response()->json([
            'success' => true,
            'data'    => $labor
        ]);
    }

    public function deleteCustomLabor($id)
    {
        $labor = WarrantyCustomLabor::find($id);

        if ( !$labor) {
            return response()->json(['success' => false, 'message' => 'Labor not found'], 404);
        }

        $labor->delete();

        return response()->json(['success' => true, 'message' => 'Labor deleted successfully']);
    }

    public function editCustomLabor($id)
    {
        $labor = WarrantyCustomLabor::find($id);

        if ( !$labor) {
            return response()->json([
                'success' => false,
                'message' => 'Custom labor not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data'    => $labor
        ]);
    }

    public function updateCustomLabor(Request $request, $id)
    {
        $request->validate([
            'labor_name' => 'required|string',
            'laborhours' => 'required|numeric',
            'hourrate'   => 'required|numeric'
        ]);

        $labor = WarrantyCustomLabor::find($id);

        if ( !$labor) {
            return response()->json([
                'success' => false,
                'message' => 'Custom labor not found'
            ], 404);
        }

        $labor->labor_name = $request->labor_name;
        $labor->comments = $request->comments;
        $labor->laborhours = $request->laborhours;
        $labor->hourrate = $request->hourrate;
        $labor->total = $request->laborhours * $request->hourrate;
        $labor->save();

        return response()->json([
            'success' => true,
            'data'    => $labor,
            'message' => 'Custom labor updated successfully'
        ]);
    }

}
