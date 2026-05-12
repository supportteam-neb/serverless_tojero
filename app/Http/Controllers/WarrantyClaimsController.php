<?php

namespace App\Http\Controllers;

use App\Helpers\EmailLogs;
use App\Helpers\NotificationMessageCenter;
use App\Http\Controllers\EmailTemplatesController;
use App\Models\Customer;
use App\Models\User;
use App\Models\WarrantyCustomLabor;
use App\Models\WarrantyProductMap;
use Carbon\Carbon;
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
use function PHPUnit\Framework\isEmpty;
use Modules\BoatModule\Entities\BoatModels;
use Modules\BoatModule\Entities\BoatModule;
use Modules\BoatModule\Entities\BoatYears;
use File;
use ZipArchive;
use Str;
use App\Models\Status;

class WarrantyClaimsController extends Controller
{

    private $email;

    function __construct()
    {
        $this->middleware('permission:warrantyclaim-list', ['only' => ['index', 'store', 'storeWarrantyClaims','quick']]);
        $this->middleware('permission:warrantyclaim-create', ['only' => ['create', 'storeWarrantyClaims','quick']]);
        $this->middleware('permission:warrantyclaim-edit', ['only' => ['edit']]);
        $this->middleware('permission:admin-dashboard', ['only' => ['Labor']]);

        // $this->email   = User::role(['Admin', 'SuperAdmin'])->get()->toArray();
        $this->email = User::whereHas('roles',
            function ($query) { $query->whereIn('name', ['Admin', 'SuperAdmin', 'master']); })->get()->toArray();
        $selectEmail = [];
        foreach ($this->email as $email) {
            if (@$email[ 'receive_email_notification' ]) {
                $selectEmail[] = $email[ 'email' ];
            }
        }
        $this->email = $selectEmail;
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
        if (@$tiers->warranty_management == "No") {
            abort(503, 'User does not have the right permissions.');

        }
        $hidden_columns = DB::table('column_hidden')
                            ->select('column_selected')
                            ->where('user_id', Auth::id())
                            ->where('type', 'warrantydashboard')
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
            Auth::id())->where('type', 'warrantydashboard')->first();

        if (isset($target) && !empty($target)) {

            $columnwidth = $target->data;

            /*  $columnwidth = [];
              foreach ($encode as $select) {
                  $columnwidth[] = [
                      'targets' => $select->targets,
                      'width'   => $select->width,
                  ];
              }*/


        } else {
            $columnwidth = [];
        }
        $user = Auth::user();
        $userwarranty = json_decode($user->warranty ?? '[]', true); // null-safe and ensures it's an array
        $boats = BoatModule::whereIn('name', $userwarranty)->get(["name", "id"]);
        //$years = BoatYears::groupBy('year')->get(["year", "id"]);
        $years = BoatYears::groupBy('year')->orderBy('year', 'desc')->get(["year", "id"]);
        $models = BoatModels::groupBy('name')->get(["name", "id"]);

        $warrantyStatuses = Status::where('type', 'warranty')
            ->where('is_active', 1)
            ->orderBy('sort_order')
            ->pluck('label'); // labels only
        return view('warrantyclaims.index',
            compact('hidden_column', 'columnwidth', 'boats', 'years', 'models','warrantyStatuses'));
    }

    public function Search(Request $request)
    {

        if ($request->ajax()) {


            $userId = Auth::id();

            $parentusercheck = User::find($userId);

            if ($parentusercheck->parent_company == 0) {

                $parentid = $userId;
            } else {

                $parentid = $parentusercheck->parent_company;
            }


            $userids = DB::table('users')
                         ->where('parent_company', $parentid)->pluck('id')->toArray();

            array_push($userids, $parentid);

            $data = DB::table('warranty')
                      ->leftJoin('boat_order', 'warranty.order_id', '=', 'boat_order.order_id')
                      ->leftJoin('customers', 'warranty.customer_id', '=', 'customers.id')
                      ->leftJoin('users', 'warranty.user_id', '=', 'users.id')
                      ->select('warranty.*', 'boat_order.mfg', 'boat_order.year', 'boat_order.model',
                          'customers.firstname', 'customers.lastname', 'users.name as created_by')
                // ->where('warranty.user_id', Auth::id())
                      ->whereIn('warranty.user_id', $userids)
                      ->where('warranty.delete_status', 0)
                      ->orderBy('warranty.updated_at', 'DESC');


            return Datatables::of($data)->setRowId(function ($row) {

                $id = "ordertrans" . $row->id;

                return $id;
            })->addColumn('status_color', function ($row) {
                $color = DB::table('statuses')->where('label', $row->status)->where('type','warranty')->value('color_code');

                return $color ?: '';
            })->addColumn('action', function ($row) {


                $btn = "";
                /*    if ($row->status != "Info Required" && $row->status != "New (HOLD)") {
                        $btn .= '&nbsp;<a class="act-last" title="Show Order"  href="warrantyclaims/' . $row->id . '"><i style="text-align: center;display: inline;" class="fas fa-eye"></i></a>';
                    }*/
                //  if ($row->status == "Info Required" || $row->status == "New (HOLD)") {
                $btn .= '&nbsp;<a class="act-last" title="Edit Order"  href="warrantyclaims/' . $row->id . '/edit"><i style="text-align: center;display: inline;" class="fas fa-edit"></i></a>';

                //    }
                if ($row->status == "New (HOLD)") {

                    $btn .= '&nbsp;&nbsp;<a class="act-last" title="Delete Warranty" href="#"><i title="Delete Warranty" style="color: red;text-align: center;display: inline;" class="fas fa-trash" type="submit" value="Delete"  id="delorder_' . $row->id . '"></i></a>';
                }


                return $btn;
            })->addColumn('customer', function ($row) {


                return $row->firstname . " " . $row->lastname;
            })/*->addColumn('product', function ($row) {


                return $row->year . " " . $row->model;
            })*/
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
                        if ($boat_manufacturer_id == $map->boat_id) {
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
                             ->editColumn('total_claim', function ($row) {
                                 return number_format((float)$row->total_claim, 2, '.', '');
                             })
                             ->editColumn('total_labor', function ($row) {
                                 return number_format((float)$row->total_labor, 2, '.', '');
                             })
                             ->editColumn('total_parts', function ($row) {
                                 return number_format((float)$row->total_parts, 2, '.', '');
                             })->addColumn('warranty_notes', function ($row) {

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
    public function create()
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

        $user = DB::table('users')->select('id', 'warranty')->where('id', Auth::id())->first();
        $boat = json_decode($user->warranty, true);

        if (is_array($boat)) {
            $data = DB::table('boat_modules')->select('id', 'name')->whereIn('name', $boat)->get();
        } else {
            $data = array();
        }
        $boatmodules = DB::table('boat_modules')
                         ->pluck('warranty_mapping', 'id')
                         ->map(fn($value) => json_decode($value, true)[ 0 ] ?? null);

        //dd(DB::getQueryLog());
        return view('warrantyclaims.create', compact('dealers', 'data', 'boatmodules'));
    }
    public function quick(Request $request)
    {
        // SAME DATA AS create()
        $tier_id = Session::get('tier_id');
        $tiers = DB::connection('master')->table('tiers')->where('id', $tier_id)->first();
        if (@$tiers->warranty_management === "No") {
            abort(503);
        }
        $issue = $request->issue;
        $hin   = $request->hin;
        $user = DB::table('users')->select('id','warranty')->where('id',Auth::id())->first();
        $boat = json_decode($user->warranty, true);

        $data = is_array($boat)
            ? DB::table('boat_modules')->whereIn('name',$boat)->get()
            : [];

        $boatmodules = DB::table('boat_modules')
                         ->pluck('warranty_mapping','id')
                         ->map(fn($v)=>json_decode($v,true)[0] ?? null);

        return view('warrantyclaims.quick', compact('data','boatmodules','issue','hin'));

    }

    public function quickEdit($id)
    {
        $claim = DB::table('warranty')->where('id',$id)->first();

        if (!$claim) abort(404);

        return view('warrantyclaims.quick', [
            'editId' => $id,
            'claim'  => $claim
        ]);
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

        abort(403);
        $parentusercheck = User::find(Auth::id());
        if ($parentusercheck->parent_company == 0) {
            $parentid = Auth::id();
        } else {
            $parentid = $parentusercheck->parent_company;
        }
        $userids = DB::table('users')
                     ->where('parent_company', $parentid)->pluck('id')->toArray();
        array_push($userids, $parentid);
        $checker = DB::table('warranty')->select('order_id', 'user_id', 'id')
                     ->where('id', $id)
                     ->whereIn('user_id', $userids)
                     ->where('delete_status', 0)
                     ->first();
        if ($checker == null) {
            abort(403);
        }

        $warranty = DB::table('warranty')->select('*')
                      ->where(['id' => $id])->first();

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
        //->id;

        $yid = @$year_id->id;

        $model_id = DB::table('part_models')
                      ->where('manufacture_id', $part_manufacturer_id)
                      ->where('year_id', $yid)
                      ->where('name', 'like', '%' . $model . '%')
                      ->first();
        //->id;
        $year_model[ 'year_id' ] = @$year_id->id;
        $year_model[ 'year_name' ] = $year;
        $year_model[ 'model_id' ] = @$model_id->id;
        $year_model[ 'model_name' ] = $model;

        $customer_location = @$customer->city . ", " . @$customer->country . " " . @$customer->state . " " . @$customer->zip;


        $usepercentage = Auth::user();

        //$usepercentage = DB::table('users')->select('*')->where('id', $boat->user_id)->get()->first();

        $boatname = $boat->mfg;


        $boat_modules = DB::table('boat_modules')
                          ->where('name', 'LIKE', '%' . $boatname . '%')->get()->first();

        $hourrate = 0;
        $partpercentage = 0;

        // Get existing boat base percentage data (stored as JSON in the database)
        $warranty_part_percentage = $usepercentage->warranty_part_percentage ?? [];

        $hourly_rate = $usepercentage->hourly_rate ?? [];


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
                           'part_catalog_description.uom', 'part_catalog_description.image', 'warranty_parts.quantity',
                           'part_catalog_description.dealer_price as price',
                           'warranty_parts.do_not_ship', 'warranty_parts.id as warranty_parts_id',
                           'warranty_parts.return', 'warranty_parts.recieved',
                           'users.name')->selectRaw('part_catalog_description.dealer_price*warranty_parts.quantity as sub_total')
                       ->join('warranty_parts', 'part_catalog_description.id', '=', 'warranty_parts.part_id')
                       ->join('users', 'warranty_parts.created_by', '=', 'users.id')
                       ->where('warranty_parts.warranty_id', $id)->get()->toArray();
        } elseif ($permisson[ 0 ]->PermissionName == "part-msrp-price") {


            $parts = DB::table('part_catalog_description')
                       ->select('part_catalog_description.id', 'part_catalog_description.dc_part_id',
                           'part_catalog_description.mfg_part', 'part_catalog_description.part_description',
                           'part_catalog_description.uom', 'part_catalog_description.image', 'warranty_parts.quantity',
                           'part_catalog_description.msrp as price',
                           'warranty_parts.do_not_ship', 'warranty_parts.id as warranty_parts_id',
                           'warranty_parts.return', 'warranty_parts.recieved',
                           'users.name')->selectRaw('part_catalog_description.msrp*warranty_parts.quantity as sub_total')
                       ->join('warranty_parts', 'part_catalog_description.id', '=', 'warranty_parts.part_id')
                       ->join('users', 'warranty_parts.created_by', '=', 'users.id')
                       ->where('warranty_parts.warranty_id', $id)->get()->toArray();
        } else {


            $parts = DB::table('part_catalog_description')
                       ->select('part_catalog_description.id', 'part_catalog_description.dc_part_id',
                           'part_catalog_description.mfg_part', 'part_catalog_description.part_description',
                           'part_catalog_description.uom', 'part_catalog_description.image', 'warranty_parts.quantity',
                           'part_catalog_description.dealer_price as price',
                           'warranty_parts.do_not_ship', 'warranty_parts.id as warranty_parts_id',
                           'warranty_parts.return', 'warranty_parts.recieved',
                           'users.name')->selectRaw('part_catalog_description.dealer_price*warranty_parts.quantity as sub_total')
                       ->join('warranty_parts', 'part_catalog_description.id', '=', 'warranty_parts.part_id')
                       ->join('users', 'warranty_parts.created_by', '=', 'users.id')
                       ->where('warranty_parts.warranty_id', $id)->get()->toArray();
        }
        $total_parts = 0;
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
        if (count($parts) > 0) {


            foreach ($parts as $part) {

                $partprice = ($partpercentage / 100) * $part->sub_total;

                $final = $part->sub_total + $partprice;

                $total_parts = $total_parts + $final;
            }
            if (is_array($partsreimburse)) {
                if (in_array($part->id, $partsreimburse)) {
                    $total_reimbursement = $total_reimbursement + $final;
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

                if (is_array($shippingreimburse)) {
                    if (in_array($shipping_cost->id, $shippingreimburse)) {
                        $total_reimbursement = $total_reimbursement + $shipping_cost->cost;
                    }
                }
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
                $total_labor_cost = (float)$total_labor_cost + (float)$labor_total;

                if (is_array($laborreimburse)) {
                    if (in_array($labor->id, $laborreimburse)) {
                        $total_reimbursement = $total_reimbursement + (float)$labor_total;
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
                // ->join('cities', 'cities.id', '=', 'users.city')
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
                              'users_shipping_address.user_id' => $boat->user_id,
                              'users_shipping_address.method'  => $warranty->req_shipping
                          ])->first();

        }

        $billing = DB::table('users')
                     ->select('users.id', 'users.name as shipping_name', 'address', 'countries.name as country',
                         'state as sn',
                         'city as city', 'zip', 'phone')
            // ->join('cities', 'cities.id', '=', 'users.city')
            //->join('states', 'states.id', '=', 'users.state')
                     ->join('countries', 'countries.id', '=', 'users.country')
                     ->where(['users.id' => $parentid])->first();


        //  $env = env('AWS_SERVER');
        // $tableImages = array();

        $attachments = DB::table('warranty_attachments')->select('warranty_attachments.*',
            'users.name')->join('users', 'warranty_attachments.user_id', '=', 'users.id')
                         ->where('warranty_id', $warranty->id)
                         ->get()->toArray();


        $laboroptions = DB::table('warranty_labor_group')->distinct()->select('*')
                          ->where('mfg', $boat_manufacturer_id)
                          ->get()->toArray();
        $servicecoms = DB::table('service_communications')
                         ->leftJoin('service_hins', 'service_hins.service_id', '=', 'service_communications.id')
                         ->leftJoin('boat_order', 'service_hins.order_id', '=', 'boat_order.order_id')
                         ->select('service_communications.*', 'boat_order.dc_id', 'boat_order.order_id')
                         ->where('service_hins.hull_id', $warranty->hull_id)
                         ->where('service_communications.delete_status', 0)
                         ->orderBy('service_communications.updated_at', 'DESC')->get()->toArray();


        return view('warrantyclaims.show', [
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
            'custom_parts'         => $custom_parts,
            'total_reimbursement'  => $total_reimbursement,
            'servicecoms'          => $servicecoms,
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

        $data = $this->buildEditData($id);

        return view('warrantyclaims.edit', $data);

    }
    public function quickParts($id)
    {
        $data = $this->buildEditData($id);

        // ❗ Render ONLY the parts tab
        return view('warrantyclaims.partials.parts', $data);
    }



    public function quickLabor($id)
    {
        $data = $this->buildEditData($id);

        // ❗ Render ONLY the parts tab
        return view('warrantyclaims.partials.labor', $data);
    }

    public function quickAttachments($id)
    {
        $data = $this->buildEditData($id);

        // ❗ Render ONLY the parts tab
        return view('warrantyclaims.partials.attachments', $data);
    }
    public function quickNotes($id)
    {
        $data = $this->buildEditData($id);

        // ❗ Render ONLY the parts tab
        return view('warrantyclaims.partials.notes', $data);
    }

    public function quickReview($id)
    {
        $data = $this->buildEditData($id);

        // Flag to make partials READ-ONLY
        $data['review'] = true;

        return view('warrantyclaims.partials.review', $data);
    }

    public function buildEditData($id)
    {
        // 🔁 MOVE EVERYTHING from edit()
        // ❌ EXCEPT: return view(...)
        // ❌ EXCEPT: permission aborts if you want Quick accessible

        $parentusercheck = User::find(Auth::id());
        if ($parentusercheck->parent_company == 0) {
            $parentid = Auth::id();
        } else {
            $parentid = $parentusercheck->parent_company;
        }
        $userids = DB::table('users')
                     ->where('parent_company', $parentid)->pluck('id')->toArray();
        array_push($userids, $parentid);
        $checker = DB::table('warranty')->select('order_id', 'user_id', 'id', 'status')
                     ->where('id', $id)
                     ->whereIn('user_id', $userids)
                     ->where('delete_status', 0)
                     ->first();

        /*  if ($checker == null || $checker->status == 'New' || $checker->status == 'Pending Approval' || $checker->status == 'Accepted'
              || $checker->status == 'Declined' || $checker->status == 'Resubmitted' || $checker->status == 'Work Completed'
              || $checker->status == 'Paid') {
              abort(401);
          }*/
        if ($checker == null) {
            abort(401);
        }

        $warranty = DB::table('warranty')->select('*')
                      ->where(['id' => $id])->first();

        $customer = Customer::find($warranty->customer_id);

        $boat = DB::table('boat_order')
                  ->select('order_id', 'mfg', 'year', 'model', 'mfg_status', 'date_delivered',
                      'hull_id', 'user_id','data')->where('order_id',
                $warranty->order_id)->first();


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

            $boatData = json_decode(@$boat->data, true); // Convert JSON to array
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


        //$position = stripos($boat->mfg, "atx");

        /* if ($position !== false) {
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
        //->id;

        $yid = @$year_id->id;

        $model_id = DB::table('part_models')
                      ->where('manufacture_id', $part_manufacturer_id)
                      ->where('year_id', $yid)
                      ->where('name', 'like', '%' . $model . '%')
                      ->first();
        //->id;
        $year_model[ 'year_id' ] = @$year_id->id;
        $year_model[ 'year_name' ] = $year;
        $year_model[ 'model_id' ] = @$model_id->id;
        $year_model[ 'model_name' ] = $model;

        $customer_location = @$customer->city . ", " . @$customer->country . " " . @$customer->state . " " . @$customer->zip;


        $usepercentage = Auth::user();
        //$usepercentage = DB::table('users')->select('*')->where('id', $boat->user_id)->get()->first();
        $boatname = $boat->mfg;


        $boat_modules = DB::table('boat_modules')
                          ->where('name', 'LIKE', '%' . $boatname . '%')->get()->first();

        $hourrate = 0;
        $partpercentage = 0;


        // Get existing boat base percentage data (stored as JSON in the database)
        $warranty_part_percentage = $usepercentage->warranty_part_percentage ?? [];

        $hourly_rate = $usepercentage->hourly_rate ?? [];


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


        $userId = Auth::id();

        $parentusercheck = User::find($userId);

        if ($parentusercheck->parent_company == 0) {

            $parentid = $userId;
        } else {

            $parentid = $parentusercheck->parent_company;
        }


        $userids = DB::table('users')
                     ->where('parent_company', $parentid)->pluck('id')->toArray();

        array_push($userids, $parentid);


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



        $custom_parts = DB::table('warranty_parts_custom')
                          ->select('warranty_parts_custom.*',
                              'users.name')->selectRaw('warranty_parts_custom.unit_price*warranty_parts_custom.quantity as sub_total')
                          ->join('users', 'warranty_parts_custom.created_by', '=', 'users.id')
                          ->where('warranty_parts_custom.warranty_id', $id)->get()->toArray();
        $total_parts = 0;
        $total_custom_parts = 0;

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

        if (count($custom_parts) > 0) {

            foreach ($custom_parts as $custom_part) {
                $total_custom_parts = $total_custom_parts + $custom_part->sub_total;
            }

            if (is_array($custompartsreimburse)) {
                if (in_array($custom_part->id, $custompartsreimburse)) {
                    $total_reimbursement = $total_reimbursement + $custom_part->sub_total;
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
            }
            if (is_array($shippingreimburse)) {
                if (in_array($shipping_cost->id, $shippingreimburse)) {
                    $total_reimbursement = $total_reimbursement + $shipping_cost->cost;
                }
            }
        }

        $notes = DB::table('warranty_notes')->select('warranty_notes.*', 'users.name')->join('users',
            'warranty_notes.created_from', '=', 'users.id')
                   ->where('warranty_notes.warranty_id', $warranty->id)
            //  ->whereIn('warranty_notes.created_from', $userids)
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
                // ->join('cities', 'cities.id', '=', 'users.city')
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
                         'city as city', 'zip', 'phone')
            // ->join('cities', 'cities.id', '=', 'users.city')
            //->join('states', 'states.id', '=', 'users.state')
                     ->join('countries', 'countries.id', '=', 'users.country')
                     ->where(['users.id' => $boat->user_id])->first();


        //  $env = env('AWS_SERVER');
        // $tableImages = array();

        $attachments = DB::table('warranty_attachments')->select('warranty_attachments.*',
            'users.name')->join('users', 'warranty_attachments.created_by', '=', 'users.id')
                         ->where('warranty_id', $warranty->id)
            //  ->whereIn('warranty_attachments.created_by', $userids)
                         ->get()->toArray();


        $laboroptions = DB::table('warranty_labor_group')->distinct()->select('*')
                          ->where('mfg', $boat_manufacturer_id)
                          ->get()->toArray();

        $parent = User::find($parentid);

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

        return [
            'warranty'             => $warranty,
            'customer'             => $customer,
            'boat'                 => $boat,
            'customer_location'    => $customer_location,
            'parts'                => $parts,
            'custom_parts'         => $custom_parts,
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
            'parent'               => $parent,
            'total_reimbursement'  => $total_reimbursement,
            'servicecoms'          => $servicecoms,
            'file_limit'           => $file_limit,
            'extns'                => $extns,
            'file_no'              => $file_no,
            'partstracking'        => $partstracking,
            'partscustomtracking'  => $partscustomtracking,
            'mapoptionmodel'       => $mapoptionmodel,
            'boatmapping'          => $boatmapping,
            'allLabors'            => $allLabors,
        ];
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
        $emailQuery = DB::table('email_preferences_admin')->select('email')
                        ->where(['type' => 'warranty',])->get()->toArray();
        $email = [];
        foreach ($emailQuery as $value) {
            $email[] = trim($value->email);
        }
        $input = $request->all();

        $warranty = DB::table('warranty')->select('order_id')
                      ->where(['id' => $id])->first();

        $boat = DB::table('boat_order')
                  ->select('order_id', 'mfg', 'year', 'model', 'mfg_status',
                      'date_delivered', 'hull_id', 'user_id')
                  ->where('order_id', $warranty->order_id)->first();
        $boat_manuf = explode(" ", $boat->mfg);

        $part_manufacturer_id = DB::table('part_manufacturer')
                                  ->where('name', 'LIKE', '%' . $boat_manuf[ 0 ] . '%')
            //->where('name', 'like', '%Tige%')
                                  ->first()->id;
        $year = $boat->year;
        $model = $boat->model;

        $year_id = DB::table('part_years')
                     ->where('manufacture_id', $part_manufacturer_id)
                     ->where('year', 'like', '%' . $year . '%')
                     ->first();

        $yid = @$year_id->id;
        $model_id = DB::table('part_models')
                      ->where('manufacture_id', $part_manufacturer_id)
                      ->where('year_id', $yid)
                      ->where('name', 'like', '%' . $model . '%')
                      ->first();

        $year_model[ 'year_id' ] = @$year_id->id;
        $year_model[ 'year_name' ] = $year;
        $year_model[ 'model_id' ] = @$model_id->id;
        $year_model[ 'model_name' ] = $model;

        $submit = @$input[ 'submit' ];

        $warranty = DB::table('warranty')->select('*')
                      ->where(['id' => $id])->first();

        $editdealerclaim = $input[ 'dc_claim_number' ] == $warranty->dealer_claim ? "" : " <br />Changed Dealer Claim Number From" . $warranty->dealer_claim . " To " . $input[ 'dc_claim_number' ];
        $editengine_hours = $input[ 'engine_hours' ] == $warranty->engine_hours ? "" : " <br />Changed Engine Hours From" . $warranty->engine_hours . " To " . $input[ 'engine_hours' ];
        $editfailure = "";

        if (preg_match("/[1-9]/", $input[ 'failure_date' ])) {
            $editfailure = $input[ 'failure_date' ] == date('Y-m-d', strtotime($warranty->failure)) ? "" : " <br />Changed Failure Date
 From " . $warranty->failure . " To " . $input[ 'failure_date' ];
        }

        DB::update('update warranty set dealer_claim=?,engine_hours=?,failure=?,updated_at=? where id = ?',
            [

                $input[ 'dc_claim_number' ],
                $input[ 'engine_hours' ],
                $input[ 'failure_date' ],
                Carbon::now(),
                $id
            ]);

        $name = Auth::user()->name;
        $log = $name . " Updated <b>Warranty Claim ID: " . $warranty->id . '</b>' . $editdealerclaim . $editengine_hours . $editfailure;
        \OrderLogActivity::OrderaddToLog($log, $type = 'warranty', $warranty->id);
        NotificationMessageCenter::adminNotification(Auth::id(), $warranty->id, 'warranty', $log);
        if ($submit == "Submit") {

            DB::update('update warranty set status=?,updated_at=? where id = ?',
                [

                    "New",
                    Carbon::now(),
                    $id
                ]);

            $name = Auth::user()->name;
            $log = $name . " Submitted  <b>Warranty Claim ID: " . $warranty->id . '</b>';
            \OrderLogActivity::OrderaddToLog($log, $type = 'warranty', $warranty->id);
            //Email
            $send = [
                'email'    => $email,
                'id'       => $id,
                'order_id' => $id,
                'subject'  => env('APP_NAME') . " - New Warranty Claim Notification",
                'content'  => [
                    'user_name' => ucfirst(Auth::user()->name),
                    'brand'     => $boat->mfg,
                    'year'      => $year_model[ 'year_name' ],
                    'model'     => $year_model[ 'model_name' ],
                ],
            ];

            try {
                EmailTemplatesController::sendEmail($send, "create_warranty_claim", "admin");

                return redirect('/warrantyclaims')->with('success', 'Warranty Updated successfully.');
            } catch (\Exception $e) {

                return redirect('/warrantyclaims')->with('success',
                    'Warranty Updated successfully, but Email not sent');

            }


            /*Mail::send('mail.warranty_claim_mail', $send, function ($message) use ($send) {
                $message->to($send[ 'email' ])->subject($send[ 'subject' ]);
            });*/


        }
        if ($submit == "Resubmit") {
            DB::update('update warranty set status=?,updated_at=? where id = ?',
                [

                    "Resubmitted",
                    Carbon::now(),
                    $id
                ]);

            $name = Auth::user()->name;
            $log = $name . " ReSubmitted <b>Warranty Claim ID: " . $warranty->id . '</b>';
            \OrderLogActivity::OrderaddToLog($log, $type = 'warranty', $warranty->id);
            //Email
            $send = [
                'email'    => $email,
                'id'       => $id,
                'order_id' => $id,
                'subject'  => env('APP_NAME') . " - Notification for Warranty Claim ID: $id",
                'status'   => 'ReSubmitted',
                'content'  => [
                    'user_name' => ucfirst(Auth::user()->name),
                    'brand'     => $boat->mfg,
                    'year'      => $year_model[ 'year_name' ],
                    'model'     => $year_model[ 'model_name' ],
                    'status'    => 'Resubmitted',
                ],
            ];


            try {

                EmailTemplatesController::sendEmail($send, "status_warranty_claim", "admin");

                return redirect('/warrantyclaims')->with('success', 'Warranty Updated successfully.');
            } catch (\Exception $e) {
                return redirect('/warrantyclaims')->with('success',
                    'Warranty Updated successfully, but Email not sent');


            }


            /* Mail::send('mail.warranty_status_admin', $send, function ($message) use ($send) {
                 $message->to($send[ 'email' ])->subject($send[ 'subject' ]);
             });*/


        }

        if ($request->save == 'save') {
            return redirect('/warrantyclaims/' . $id . '/edit')->with('success', 'Warranty Updated successfully.');
        }
        if ($request->save_close == 'save_close') {
            return redirect('/warrantyclaims')->with('success', 'Warranty Updated successfully.');
        }

        if ($request->redirect == 'on') {
            return redirect('/warrantyclaims')->with('success', 'Warranty Updated successfully.');
        } elseif ($request->redirect == 'off') {
            return redirect('/warrantyclaims/' . $id . '/edit')->with('success', 'Warranty Updated successfully.');
        }

        return redirect('/warrantyclaims')->with('success', 'Warranty Updated successfully.');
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

    public function SearchHullOrder(Request $request)
    {


        if ($request->hull_id != "") {


            $html = '';
            $boat = DB::table('boat_order')
                      ->select('order_id', 'mfg', 'year', 'model', 'mfg_status', 'date_delivered',
                          'hull_id', 'user_id', 'engine_no', 'trailer_id')->where('order_id',
                    $request->hull_id)->first();


            $customer_product = DB::table('customers')
                                  ->leftJoin('customer_products', function ($join) {
                                      $join->on('customers.id', '=', 'customer_products.customer_id');
                                  })
                                  ->select('customers.*',
                                      'customer_products.date_owned')->where('customer_products.hull_id',
                    $boat->hull_id)->where('customer_products.transfered_to',
                    0)->first();


            /* $country = DB::table('countries')
                       ->where('id', $customer_product->country)
                       ->first()
                 ->name;*/

            /*  $state = DB::table('states')
                         ->where('id', $customer_product->state)
                         ->first()
                  ->name;

              $city = DB::table('cities')
                        ->where('id', $customer_product->city)
                        ->first()
                  ->name;*/


            if ($customer_product) {
                $dealer = User::find($customer_product->dealer);

                $html .= '<table class="table" style="color: black;" id="table">
                        <tbody>
                            <tr>
                                <td align="right" style="width: 300px">
                                    <span id="label"><strong>Manufacturer:</strong></span>
                                </td>
                                <td>
                                    <span id="label">' . $boat->mfg . '</span>
                                </td>
                            </tr>
                            <tr>
                                <td align="right" style="width: 300px">
                                    <span id="label"><strong>Year:</strong></span>
                                </td>
                                <td>
                                    <span >' . $boat->year . '</span>
                                </td>
                            </tr>
                            <tr>
                                <td align="right" style="width: 300px">
                                    <span id="label"><strong>Model:</strong></span>
                                </td>
                                <td>
                                    <span>' . $boat->model . '</span>
                                </td>
                            </tr>
                            <tr>
                                <td align="right" style="width: 300px">
                                    <span id="label"><strong>Dealer:</strong></span>
                                </td>
                                <td>
                                    <span>' . $dealer->name . '</span>
                                </td>
                            </tr>
                            <tr>
                                <td align="right" style="width: 300px">
                                    <span id="label"><strong>Customer:</strong></span>
                                </td>
                                <td>
                                    <span>' . $customer_product->firstname . ', ' . $customer_product->lastname . '</span>
                                </td>
                            </tr>
                            <tr>
                                <td align="right" style="width: 300px">
                                    <span id="label"><strong>City:</strong></span>
                                </td>
                                <td>
                                    <span>' . $customer_product->city . '</span>
                                </td>
                            </tr>
                            <tr>
                                <td align="right" style="width: 300px">
                                    <span id="label"><strong>State:</strong></span>
                                </td>
                                <td>
                                    <span>' . $customer_product->state . '</span>
                                </td>
                            </tr>
                            <tr>
                                <td align="right" style="width: 300px">
                                    <span id="label"><strong>Product Status:</strong></span>
                                </td>
                                <td>
                                    <span>' . $boat->mfg_status . '</span>
                                </td>
                            </tr>
                            <tr>
                                <td align="right" style="width: 300px">
                                    <span id="label"><strong>Delivered/Wty Start Date:</strong></span>
                                </td>
                                <td>
                                    <span>' . $boat->date_delivered . '</span>
                                </td>
                            </tr>
                            <tr>
                                <td align="right" style="width: 100px">
                                    <span id="label"><strong>Owned Date:</strong></span>
                                </td>
                                <td>
                                    <span>' . $customer_product->date_owned . '</span>
                                </td>
                            </tr>
                            <tr></tr>
                            <tr class="correct-product">
                                <td align="right" style="width: 300px">
                                    <span id="label"><strong>Is this the correct product?	</strong></span>
                                </td>
                                <td style="padding: 10px;">
                                    <input type="radio" name="product" class="product"   value="yes"> Yes </input>
                                    <input type="radio"    name="product" class="product"   value="no"> No </input>
                                </td>
                            </tr>
                            <tr class="correct-customer">
                                <td align="right" style="width: 300px">
                                    <span id="label"><strong>Is this the correct customer?</strong></span>
                                </td>
                                <td style="padding: 10px;">
                                    <input type="radio" name="customer" class="customer"  value="yes"> Yes </input>
                                    <input type="radio"    name="customer" class="customer"  value="no"> No </input>
                                </td>
                            </tr>

                    </tbody>
                </table>
                <p style="display: none" id="dealer_claim">
                    Dealer Claim #
                    <input type="text" class="form-control" id="dealer_claim_textbox" placeholder="Dealer Claim" required>
                </p>

                <input type="hidden" name="customer_id" id="customer_id" value="' . $customer_product->id . '">
                <button align="center" type="button" class="btn green-btn" id="claim" style="display: none;">Create Claim</button>
                ';

            } else {


                $boatOrderReceivedForm = DB::table('boat_order_received_form')->select('id',
                    'order_id')->where('order_id', $request->hull_id)->first();
                if ($boatOrderReceivedForm == null) {

                    $route = url("product-orders/$request->hull_id/edit");
                    //$htmlboat = 'Received Report not filled, please go to Received Tab of your Boat Order and Submit the report, in order to Deliver the Boat. <a class="btn btn-primary green-btn" href="'.$route.'">Recieved Tab</a>';

                    $boats = DB::table('boat_order')->select('user_id')->where('order_id', $request->hull_id)->first();

                    $userId = Auth::id();

                    $parentusercheck = User::find($userId);

                    if ($parentusercheck->parent_company == 0) {

                        $parentid = $userId;
                    } else {

                        $parentid = $parentusercheck->parent_company;
                    }


                    $userids = DB::table('users')
                                 ->where('parent_company', $parentid)->pluck('id')->toArray();

                    array_push($userids, $parentid);

                    if (in_array(@$boats->user_id, $userids)) {
                        $route = url("product-orders/$request->hull_id/edit");

                        $htmlboat = '<br />Received Report not filed.<br /><a class="btn btn-primary green-btn" href="' . $route . '">Go to Received Report</a>';


                    } else {

                        $htmlboat = '<br />We cannot find this boat on your account, please contact the Support Team <a  href="mailto:support@tojero.com">support@tojero.com</a> for more information on this.';


                    }


                } else {

                    $htmlboat = '<p style="display: block" id="dealerstock_claim">
                    Dealer Claim #
                    <input type="text" class="form-control" id="dealer_claim_textbox" placeholder="Dealer Claim" required>
                </p>

                <button align="center" type="button" class="btn green-btn" id="claim" style="display: block;">Create Claim</button>';
                }
                $route = route("customer.home");
                $dealer = User::find(@$boat->user_id);
                $html .= '<table class="table" style="color: black;" id="table">
                        <tbody>
                            <tr>
                                <td align="right" style="width: 300px">
                                    <span id="label"><strong>Manufacturer:</strong></span>
                                </td>
                                <td>
                                    <span id="label">' . $boat->mfg . '</span>
                                </td>
                            </tr>
                            <tr>
                                <td align="right" style="width: 300px">
                                    <span id="label"><strong>Year:</strong></span>
                                </td>
                                <td>
                                    <span >' . $boat->year . '</span>
                                </td>
                            </tr>
                            <tr>
                                <td align="right" style="width: 300px">
                                    <span id="label"><strong>Model:</strong></span>
                                </td>
                                <td>
                                    <span>' . $boat->model . '</span>
                                </td>
                            </tr>
                            <tr>
                                <td align="right" style="width: 300px">
                                    <span id="label"><strong>Dealer:</strong></span>
                                </td>
                                <td>
                                    <span>' . $dealer->name . '</span>
                                </td>
                            </tr>
                            <tr>
                                <td align="right" style="width: 300px">
                                    <span id="label"><strong>Customer:</strong></span>
                                </td>
                                <td>
                                    <span>None</span>
                                </td>
                            </tr>


                            <tr>
                                <td align="right" style="width: 300px">
                                    <span id="label"><strong>Product Status:</strong></span>
                                </td>
                                <td>
                                    <span>' . $boat->mfg_status . '</span>
                                </td>
                            </tr>


                            <tr></tr>
                            <tr class="correct-product">
                                <td align="right" style="width: 300px">
                                    <span id="label"><strong>Is this the correct product?	</strong></span>
                                </td>
                                <td style="padding: 10px;">
                                    <input type="radio" name="product" class="product"   value="yes"> Yes </input>
                                    <input type="radio"    name="product" class="product"   value="no"> No </input>
                                </td>
                            </tr>
                         </tbody>
                </table>
                <div id="next_steps" style="display: none;">
                <div class="form-check">
  <input class="form-check-input" type="radio" name="flexRadioDefault" id="customer_add" value="customer">
  <label class="form-check-label" for="flexRadioDefault1">
   Customer is not assigned to this Boat in order to proceed with warranty please assign the Customer first.
  </label>
</div>
<div class="form-check">
  <input class="form-check-input" type="radio" name="flexRadioDefault" id="dealer_stock" value="dealer">
  <label class="form-check-label" for="flexRadioDefault2">
   Dealer Stock - The Product is in dealer stock and you have received it
  </label>
</div>
</div>
<div id="dealerstockstep" style="display: none">
' . $htmlboat . '</div>
               <!-- <div>Customer is not assigned to this Boat in order to proceed with warranty please assign the Customer first.  <a class="btn btn-primary green-btn" href="' . $route . '">Assign Customer</a></div> -->';
            }

            return response()->json($html);


        }

    }

    public function SearchHullOrderQuick(Request $request)
    {


        if ($request->hull_id != "") {


            $html = '';
            $boat = DB::table('boat_order')
                      ->select('order_id', 'mfg', 'year', 'model', 'mfg_status', 'date_delivered',
                          'hull_id', 'user_id', 'engine_no', 'trailer_id')->where('order_id',
                    $request->hull_id)->first();


            $customer_product = DB::table('customers')
                                  ->leftJoin('customer_products', function ($join) {
                                      $join->on('customers.id', '=', 'customer_products.customer_id');
                                  })
                                  ->select('customers.*',
                                      'customer_products.date_owned')->where('customer_products.hull_id',
                    $boat->hull_id)->where('customer_products.transfered_to',
                    0)->first();


            /* $country = DB::table('countries')
                       ->where('id', $customer_product->country)
                       ->first()
                 ->name;*/

            /*  $state = DB::table('states')
                         ->where('id', $customer_product->state)
                         ->first()
                  ->name;

              $city = DB::table('cities')
                        ->where('id', $customer_product->city)
                        ->first()
                  ->name;*/


            if ($customer_product) {
                $dealer = User::find($customer_product->dealer);

                $html .= '<table class="table" style="color: black;" id="table">
                        <tbody>
                            <tr>
                                <td align="right" style="width: 300px">
                                    <span id="label"><strong>Manufacturer:</strong></span>
                                </td>
                                <td>
                                    <span id="label">' . $boat->mfg . '</span>
                                </td>
                            </tr>
                            <tr>
                                <td align="right" style="width: 300px">
                                    <span id="label"><strong>Year:</strong></span>
                                </td>
                                <td>
                                    <span >' . $boat->year . '</span>
                                </td>
                            </tr>
                            <tr>
                                <td align="right" style="width: 300px">
                                    <span id="label"><strong>Model:</strong></span>
                                </td>
                                <td>
                                    <span>' . $boat->model . '</span>
                                </td>
                            </tr>
                            <tr>
                                <td align="right" style="width: 300px">
                                    <span id="label"><strong>Dealer:</strong></span>
                                </td>
                                <td>
                                    <span>' . @$dealer->name . '</span>
                                </td>
                            </tr>
                            <tr>
                                <td align="right" style="width: 300px">
                                    <span id="label"><strong>Customer:</strong></span>
                                </td>
                                <td>
                                    <span>' . $customer_product->firstname . ', ' . $customer_product->lastname . '</span>
                                </td>
                            </tr>
                            <tr>
                                <td align="right" style="width: 300px">
                                    <span id="label"><strong>City:</strong></span>
                                </td>
                                <td>
                                    <span>' . $customer_product->city . '</span>
                                </td>
                            </tr>
                            <tr>
                                <td align="right" style="width: 300px">
                                    <span id="label"><strong>State:</strong></span>
                                </td>
                                <td>
                                    <span>' . $customer_product->state . '</span>
                                </td>
                            </tr>
                            <tr>
                                <td align="right" style="width: 300px">
                                    <span id="label"><strong>Product Status:</strong></span>
                                </td>
                                <td>
                                    <span>' . $boat->mfg_status . '</span>
                                </td>
                            </tr>
                            <tr>
                                <td align="right" style="width: 300px">
                                    <span id="label"><strong>Delivered/Wty Start Date:</strong></span>
                                </td>
                                <td>
                                    <span>' . $boat->date_delivered . '</span>
                                </td>
                            </tr>
                            <tr>
                                <td align="right" style="width: 100px">
                                    <span id="label"><strong>Owned Date:</strong></span>
                                </td>
                                <td>
                                    <span>' . $customer_product->date_owned . '</span>
                                </td>
                            </tr>
                            <tr></tr>
                            <tr class="correct-product">
                                <td align="right" style="width: 300px">
                                    <span id="label"><strong>Is this the correct product?	</strong></span>
                                </td>
                                <td style="padding: 10px;">
                                    <input type="radio" name="product" class="product"   value="yes"> Yes </input>
                                    <input type="radio"    name="product" class="product"   value="no"> No </input>
                                </td>
                            </tr>
                            <tr class="correct-customer">
                                <td align="right" style="width: 300px">
                                    <span id="label"><strong>Is this the correct customer?</strong></span>
                                </td>
                                <td style="padding: 10px;">
                                    <input type="radio" name="customer" class="customer"  value="yes"> Yes </input>
                                    <input type="radio"    name="customer" class="customer"  value="no"> No </input>
                                </td>
                            </tr>

                    </tbody>
                </table>
                <p style="display: none" id="dealer_claim">
                    Dealer Claim #
                    <input type="text" class="form-control" id="dealer_claim_textbox" placeholder="Dealer Claim" required>
                </p>

                <input type="hidden" name="customer_id" id="customer_id" value="' . $customer_product->id . '">
                <button align="center" type="button" class="btn green-btn" id="claim" style="display: none;">Next</button>
                ';

            } else {


                $boatOrderReceivedForm = DB::table('boat_order_received_form')->select('id',
                    'order_id')->where('order_id', $request->hull_id)->first();
                if ($boatOrderReceivedForm == null) {

                    $route = url("product-orders/$request->hull_id/edit");
                    //$htmlboat = 'Received Report not filled, please go to Received Tab of your Boat Order and Submit the report, in order to Deliver the Boat. <a class="btn btn-primary green-btn" href="'.$route.'">Recieved Tab</a>';

                    $boats = DB::table('boat_order')->select('user_id')->where('order_id', $request->hull_id)->first();

                    $userId = Auth::id();

                    $parentusercheck = User::find($userId);

                    if ($parentusercheck->parent_company == 0) {

                        $parentid = $userId;
                    } else {

                        $parentid = $parentusercheck->parent_company;
                    }


                    $userids = DB::table('users')
                                 ->where('parent_company', $parentid)->pluck('id')->toArray();

                    array_push($userids, $parentid);

                    if (in_array(@$boats->user_id, $userids)) {
                        $route = url("product-orders/$request->hull_id/edit");

                        $htmlboat = '<br />Received Report not filed.<br /><a class="btn btn-primary green-btn" href="' . $route . '">Go to Received Report</a>';


                    } else {

                        $htmlboat = '<br />We cannot find this boat on your account, please contact the Support Team <a  href="mailto:support@tojero.com">support@tojero.com</a> for more information on this.';


                    }


                } else {

                    $htmlboat = '<p style="display: block" id="dealerstock_claim">
                    Dealer Claim #
                    <input type="text" class="form-control" id="dealer_claim_textbox" placeholder="Dealer Claim" required>
                </p>

                <button align="center" type="button" class="btn green-btn" id="claim" style="display: block;">Next</button>';
                }
                $route = route("customer.home");
                $dealer = User::find(@$boat->user_id);
                $html .= '<table class="table" style="color: black;" id="table">
                        <tbody>
                            <tr>
                                <td align="right" style="width: 300px">
                                    <span id="label"><strong>Manufacturer:</strong></span>
                                </td>
                                <td>
                                    <span id="label">' . $boat->mfg . '</span>
                                </td>
                            </tr>
                            <tr>
                                <td align="right" style="width: 300px">
                                    <span id="label"><strong>Year:</strong></span>
                                </td>
                                <td>
                                    <span >' . $boat->year . '</span>
                                </td>
                            </tr>
                            <tr>
                                <td align="right" style="width: 300px">
                                    <span id="label"><strong>Model:</strong></span>
                                </td>
                                <td>
                                    <span>' . $boat->model . '</span>
                                </td>
                            </tr>
                            <tr>
                                <td align="right" style="width: 300px">
                                    <span id="label"><strong>Dealer:</strong></span>
                                </td>
                                <td>
                                    <span>' . $dealer->name . '</span>
                                </td>
                            </tr>
                            <tr>
                                <td align="right" style="width: 300px">
                                    <span id="label"><strong>Customer:</strong></span>
                                </td>
                                <td>
                                    <span>None</span>
                                </td>
                            </tr>


                            <tr>
                                <td align="right" style="width: 300px">
                                    <span id="label"><strong>Product Status:</strong></span>
                                </td>
                                <td>
                                    <span>' . $boat->mfg_status . '</span>
                                </td>
                            </tr>


                            <tr></tr>
                            <tr class="correct-product">
                                <td align="right" style="width: 300px">
                                    <span id="label"><strong>Is this the correct product?	</strong></span>
                                </td>
                                <td style="padding: 10px;">
                                    <input type="radio" name="product" class="product"   value="yes"> Yes </input>
                                    <input type="radio"    name="product" class="product"   value="no"> No </input>
                                </td>
                            </tr>
                         </tbody>
                </table>
                <div id="next_steps" style="display: none;">
                <div class="form-check">
  <input class="form-check-input" type="radio" name="flexRadioDefault" id="customer_add" value="customer">
  <label class="form-check-label" for="flexRadioDefault1">
   Customer is not assigned to this Boat in order to proceed with warranty please assign the Customer first.
  </label>
</div>
<div class="form-check">
  <input class="form-check-input" type="radio" name="flexRadioDefault" id="dealer_stock" value="dealer">
  <label class="form-check-label" for="flexRadioDefault2">
   Dealer Stock - The Product is in dealer stock and you have received it
  </label>
</div>
</div>
<div id="dealerstockstep" style="display: none">
' . $htmlboat . '</div>
               <!-- <div>Customer is not assigned to this Boat in order to proceed with warranty please assign the Customer first.  <a class="btn btn-primary green-btn" href="' . $route . '">Assign Customer</a></div> -->';
            }

            return response()->json($html);


        }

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
                'user_id'         => Auth::id(),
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

            NotificationMessageCenter::adminNotification(Auth::id(), $insert, 'warranty', $log);

            return response(['id' => $insert]);
        }

    }

    public function SearchParts(Request $request)
    {
        if ($request->searchTerm != "") {


            $parts = DB::table('part_catalog_description')
                       ->select('id', 'dc_part_id', 'mfg_part', 'part_description', 'uom')
                       ->where('mfg_part', 'like', "{$request->searchTerm}%")->orWhere('part_description', 'like',
                    "{$request->searchTerm}%")->orWhere('uom', 'like', "{$request->searchTerm}%")->get();

            foreach ($parts as $part) {

                $desc = $part->mfg_part . ' - ' . $part->part_description . ' (' . $part->uom . ')';
                $data[] = array("id" => $part->id, "text" => $desc);
            }

            echo json_encode($data);

        } else {


            $parts = DB::table('part_catalog_description')
                       ->select('id', 'dc_part_id', 'mfg_part', 'part_description', 'uom')
                       ->where('manufacturer_id', $request->manufacturer_id)->limit(10)->get();

            foreach ($parts as $part) {

                $desc = $part->mfg_part . ' - ' . $part->part_description . ' (' . $part->uom . ')';
                $data[] = array("id" => $part->id, "text" => $desc);
            }

            echo json_encode($data);
        }
    }

    public function AddPartWarranty(Request $request)
    {


        if ($request->ajax()) {

            $user = Auth::user();

            $user_id = $request->user_id;
            $id = $request->part_id;
            $created_by = Auth::id();

            $quantity = $request->qty;
            $donotship = $request->dns;
            $manufacturer_id = $request->manufacturer_id;
            $warranty_id = $request->warranty_id;
            $partpercentage = $request->partpercentage;

            $data = [
                'part_id'        => $id,
                'warranty_id'    => $warranty_id,
                'manufacture_id' => $manufacturer_id,
                'user_id'        => $user_id,
                'created_by'     => $created_by,
                'quantity'       => $quantity,
                'do_not_ship'    => $donotship,
                'created_at'     => date('Y-m-d H:i:s'),
                'updated_at'     => date('Y-m-d H:i:s'),
            ];

            $name = Auth::user()->name;
            $log = $name . " added new Part For <b> Warranty Claim ID: " . $warranty_id . '</b><br>' . " Part ID:  " . $id;

            $dlog = " added new Part For <b> Warranty Claim ID: " . $warranty_id . '</b><br>' . " Part ID:  " . $id;

            \OrderLogActivity::OrderaddToLog($log, $type = 'warranty', $warranty_id);
            NotificationMessageCenter::adminNotification(Auth::id(), $warranty_id, 'warranty', $log);

            if ($user_id != Auth::id()) {
                NotificationMessageCenter::userNotification($user_id, $warranty_id, 'warranty', $dlog,
                    '#warranty');
            }
            $insert = DB::table('warranty_parts')->insertGetId($data);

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
                               'warranty_parts.return',
                               'warranty_parts.recieved')->selectRaw('part_catalog_description.dealer_price*warranty_parts.quantity as sub_total')
                           ->join('warranty_parts', 'part_catalog_description.id', '=', 'warranty_parts.part_id')
                           ->where('warranty_parts.warranty_id', $warranty_id)->get()->toArray();

                $total_parts = 0;
                if (count($parts) > 0) {


                    foreach ($parts as $part) {

                        $partprice = ($partpercentage / 100) * $part->sub_total;

                        $final = $part->sub_total + $partprice;

                        $total_parts = $total_parts + $final;
                    }

                    $total_labor = $request->total_labor;
                    $total_shipping = $request->total_shipping;

                    $total_claim = $total_labor + $total_parts + $total_shipping;

                    DB::update('update warranty set total_parts=?,total_claim=?,updated_at=? where id = ?',
                        [

                            $total_parts,
                            $total_claim,
                            Carbon::now(),
                            $warranty_id
                        ]);

                }


                return DB::table('part_catalog_description')
                         ->select(
                             'part_catalog_description.id',
                             'part_catalog_description.dc_part_id',
                             'part_catalog_description.mfg_part',
                             'part_catalog_description.part_description',
                             'part_catalog_description.uom',
                             DB::raw('COALESCE(part_catalog_description.image, model_image_links.image_url) as image'),
                             // fallback image
                             'warranty_parts.quantity',
                             'part_catalog_description.dealer_price as price',
                             'warranty_parts.do_not_ship',
                             'warranty_parts.id as warranty_parts_id',
                             'warranty_parts.return',
                             'warranty_parts.recieved',
                             'users.name'
                         )
                         ->selectRaw('part_catalog_description.dealer_price * warranty_parts.quantity as sub_total')
                         ->join('warranty_parts', 'part_catalog_description.id', '=', 'warranty_parts.part_id')
                         ->join('users', 'warranty_parts.created_by', '=', 'users.id')
                         ->leftJoin('model_image_links', 'part_catalog_description.id', '=',
                             'model_image_links.option_id') // for fallback
                         ->where('warranty_parts.id', $insert)
                         ->first();


            } elseif ($permisson[ 0 ]->PermissionName == "part-msrp-price") {

                $parts = DB::table('part_catalog_description')
                           ->select('part_catalog_description.id', 'part_catalog_description.dc_part_id',
                               'part_catalog_description.mfg_part', 'part_catalog_description.part_description',
                               'part_catalog_description.uom', 'part_catalog_description.image',
                               'warranty_parts.quantity',
                               'part_catalog_description.msrp as price',
                               'warranty_parts.do_not_ship', 'warranty_parts.id as warranty_parts_id',
                               'warranty_parts.return',
                               'warranty_parts.recieved')->selectRaw('part_catalog_description.msrp*warranty_parts.quantity as sub_total')
                           ->join('warranty_parts', 'part_catalog_description.id', '=', 'warranty_parts.part_id')
                           ->where('warranty_parts.warranty_id', $warranty_id)->get()->toArray();

                $total_parts = 0;
                if (count($parts) > 0) {


                    foreach ($parts as $part) {

                        $partprice = ($partpercentage / 100) * $part->sub_total;

                        $final = $part->sub_total + $partprice;

                        $total_parts = $total_parts + $final;
                    }

                    $total_labor = $request->total_labor;
                    $total_shipping = $request->total_shipping;

                    $total_claim = $total_labor + $total_parts + $total_shipping;

                    DB::update('update warranty set total_parts=?,total_claim=?,updated_at=? where id = ?',
                        [

                            $total_parts,
                            $total_claim,
                            Carbon::now(),
                            $warranty_id
                        ]);

                }


                return DB::table('part_catalog_description')
                         ->select(
                             'part_catalog_description.id',
                             'part_catalog_description.dc_part_id',
                             'part_catalog_description.mfg_part',
                             'part_catalog_description.part_description',
                             'part_catalog_description.uom',
                             DB::raw('COALESCE(part_catalog_description.image, model_image_links.image_url) as image'),
                             // fallback image
                             'warranty_parts.quantity',
                             'part_catalog_description.dealer_price as price',
                             'warranty_parts.do_not_ship',
                             'warranty_parts.id as warranty_parts_id',
                             'warranty_parts.return',
                             'warranty_parts.recieved',
                             'users.name'
                         )
                         ->selectRaw('part_catalog_description.dealer_price * warranty_parts.quantity as sub_total')
                         ->join('warranty_parts', 'part_catalog_description.id', '=', 'warranty_parts.part_id')
                         ->join('users', 'warranty_parts.created_by', '=', 'users.id')
                         ->leftJoin('model_image_links', 'part_catalog_description.id', '=',
                             'model_image_links.option_id') // for fallback
                         ->where('warranty_parts.id', $insert)
                         ->first();


            } else {


                $parts = DB::table('part_catalog_description')
                           ->select('part_catalog_description.id', 'part_catalog_description.dc_part_id',
                               'part_catalog_description.mfg_part', 'part_catalog_description.part_description',
                               'part_catalog_description.uom', 'part_catalog_description.image',
                               'warranty_parts.quantity',
                               'part_catalog_description.dealer_price as price',
                               'warranty_parts.do_not_ship', 'warranty_parts.id as warranty_parts_id',
                               'warranty_parts.return',
                               'warranty_parts.recieved')->selectRaw('part_catalog_description.dealer_price*warranty_parts.quantity as sub_total')
                           ->join('warranty_parts', 'part_catalog_description.id', '=', 'warranty_parts.part_id')
                           ->where('warranty_parts.warranty_id', $warranty_id)->get()->toArray();

                $total_parts = 0;
                if (count($parts) > 0) {


                    foreach ($parts as $part) {

                        $partprice = ($partpercentage / 100) * $part->sub_total;

                        $final = $part->sub_total + $partprice;

                        $total_parts = $total_parts + $final;
                    }


                    $total_labor = $request->total_labor;
                    $total_shipping = $request->total_shipping;

                    $total_claim = $total_labor + $total_parts + $total_shipping;

                    DB::update('update warranty set total_parts=?,total_claim=?,updated_at=? where id = ?',
                        [

                            $total_parts,
                            $total_claim,
                            Carbon::now(),
                            $warranty_id
                        ]);

                }


                return DB::table('part_catalog_description')
                         ->select(
                             'part_catalog_description.id',
                             'part_catalog_description.dc_part_id',
                             'part_catalog_description.mfg_part',
                             'part_catalog_description.part_description',
                             'part_catalog_description.uom',
                             DB::raw('COALESCE(part_catalog_description.image, model_image_links.image_url) as image'),
                             // fallback image
                             'warranty_parts.quantity',
                             'part_catalog_description.dealer_price as price',
                             'warranty_parts.do_not_ship',
                             'warranty_parts.id as warranty_parts_id',
                             'warranty_parts.return',
                             'warranty_parts.recieved',
                             'users.name'
                         )
                         ->selectRaw('part_catalog_description.dealer_price * warranty_parts.quantity as sub_total')
                         ->join('warranty_parts', 'part_catalog_description.id', '=', 'warranty_parts.part_id')
                         ->join('users', 'warranty_parts.created_by', '=', 'users.id')
                         ->leftJoin('model_image_links', 'part_catalog_description.id', '=',
                             'model_image_links.option_id') // for fallback
                         ->where('warranty_parts.id', $insert)
                         ->first();

            }

        }


    }

    public function AddNewPartWarranty(Request $request)
    {


        if ($request->ajax()) {

            $user = Auth::user();

            $user_id = $request->user_id;
            //$id = $request->part_id;
            $created_by = Auth::id();

            $part_desc = $request->part_desc;
            $unit_price = $request->unit_price;
            $comments = $request->comments;
            $quantity = $request->quanity_value;
            $donotship = $request->dns;
            $manufacturer_id = $request->manufacturer_id;
            $warranty_id = $request->warranty_id;
            //$partpercentage = $request->partpercentage;

            $data = [
                'part_id'          => 0,
                'warranty_id'      => $warranty_id,
                'manufacture_id'   => $manufacturer_id,
                'user_id'          => $user_id,
                'created_by'       => $created_by,
                'quantity'         => $quantity,
                'do_not_ship'      => $donotship,
                'part_description' => $part_desc,
                'unit_price'       => $unit_price,
                'comments'         => $comments,
                'created_at'       => date('Y-m-d H:i:s'),
                'updated_at'       => date('Y-m-d H:i:s'),
            ];

            $name = Auth::user()->name;
            $log = $name . " added new Custom Part For <b>Warranty Claim  ID: " . $warranty_id . '</b>';

            $dlog = " added new Custom Part For <b>Warranty Claim  ID: " . $warranty_id . '</b>';
            \OrderLogActivity::OrderaddToLog($log, $type = 'warranty', $warranty_id);
            NotificationMessageCenter::adminNotification(Auth::id(), $warranty_id, 'warranty', $log);

            if ($user_id != Auth::id()) {
                NotificationMessageCenter::userNotification($user_id, $warranty_id, 'warranty', $dlog,
                    '#warranty');
            }
            $insert = DB::table('warranty_parts_custom')->insertGetId($data);


            $total_parts = ($unit_price * $quantity) + $request->total_parts;

            $total_labor = $request->total_labor;
            $total_shipping = $request->total_shipping;

            $total_claim = $total_labor + $total_parts + $total_shipping;

            DB::update('update warranty set total_parts=?,total_claim=?,updated_at=? where id = ?',
                [

                    $total_parts,
                    $total_claim,
                    Carbon::now(),
                    $warranty_id
                ]);

            return DB::table('warranty_parts_custom')
                     ->select('warranty_parts_custom.*',
                         'users.name')->selectRaw('warranty_parts_custom.unit_price*warranty_parts_custom.quantity as sub_total')
                     ->join('users', 'warranty_parts_custom.created_by', '=', 'users.id')
                     ->where('warranty_parts_custom.id', $insert)->first();

        }

    }

    public function DeletePartWarranty(Request $request)
    {


        if ($request->ajax()) {


            //$partids = explode('_', $request->part_id);
            $type = $request->type;
            $part_id = $request->part_id;
            $warranty_id = $request->warranty_id;
            //$pid = $partids[ 1 ];
            //dd($type);
            if ($type == 'custom_parts') {
                $pid = explode('_', $request->part_id);
                $pid = $pid[ 1 ];
                DB::table('warranty_parts_custom')
                  ->where('id', $pid)
                  ->where('warranty_id', $warranty_id)
                  ->delete();
                $name = Auth::user()->name;
                $log = $name . " Deleted Part For <b>Warranty Claim ID: " . $warranty_id . "</b><br> Part ID:  " . $pid . '';
                \OrderLogActivity::OrderaddToLog($log, $type = 'warranty', $warranty_id);
                NotificationMessageCenter::adminNotification(Auth::id(), $warranty_id, 'warranty', $log);
            } elseif ($type == 'parts') {
                $pid = explode('_', $request->part_id);
                $partId = $pid[ 1 ];
                DB::table('warranty_parts')
                  ->where('id', $pid[ 1 ])
                  ->where('warranty_id', $warranty_id)
                  ->delete();

                $name = Auth::user()->name;
                $log = $name . " Deleted Part For <b>Warranty Claim ID: " . $warranty_id . "</b><br> Part ID:  " . $partId . '';
                \OrderLogActivity::OrderaddToLog($log, $type = 'warranty', $warranty_id);
                NotificationMessageCenter::adminNotification(Auth::id(), $warranty_id, 'warranty', $log);


            }

            $partpercentage = $request->partpercentage;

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
                               'warranty_parts.return',
                               'warranty_parts.recieved')->selectRaw('part_catalog_description.dealer_price*warranty_parts.quantity as sub_total')
                           ->join('warranty_parts', 'part_catalog_description.id', '=', 'warranty_parts.part_id')
                           ->where('warranty_parts.warranty_id', $warranty_id)->get()->toArray();

                $total_parts = 0;
                if (count($parts) > 0) {


                    foreach ($parts as $part) {

                        $partprice = ($partpercentage / 100) * $part->sub_total;

                        $final = $part->sub_total + $partprice;

                        $total_parts = $total_parts + $final;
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
                    }
                }

                $total_parts = $total_custom_parts + $total_parts;
                $total_labor = $request->total_labor;
                $total_shipping = $request->total_shipping;

                $total_claim = $total_labor + $total_parts + $total_shipping;

                DB::update('update warranty set total_parts=?,total_claim=?,updated_at=? where id = ?',
                    [

                        $total_parts,
                        $total_claim,
                        Carbon::now(),
                        $warranty_id
                    ]);


            } elseif ($permisson[ 0 ]->PermissionName == "part-msrp-price") {

                $parts = DB::table('part_catalog_description')
                           ->select('part_catalog_description.id', 'part_catalog_description.dc_part_id',
                               'part_catalog_description.mfg_part', 'part_catalog_description.part_description',
                               'part_catalog_description.uom', 'part_catalog_description.image',
                               'warranty_parts.quantity',
                               'part_catalog_description.msrp as price',
                               'warranty_parts.do_not_ship', 'warranty_parts.id as warranty_parts_id',
                               'warranty_parts.return',
                               'warranty_parts.recieved')->selectRaw('part_catalog_description.msrp*warranty_parts.quantity as sub_total')
                           ->join('warranty_parts', 'part_catalog_description.id', '=', 'warranty_parts.part_id')
                           ->where('warranty_parts.warranty_id', $warranty_id)->get()->toArray();

                $total_parts = 0;
                if (count($parts) > 0) {


                    foreach ($parts as $part) {

                        $partprice = ($partpercentage / 100) * $part->sub_total;

                        $final = $part->sub_total + $partprice;

                        $total_parts = $total_parts + $final;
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
                    }
                }

                $total_parts = $total_custom_parts + $total_parts;

                $total_labor = $request->total_labor;
                $total_shipping = $request->total_shipping;

                $total_claim = $total_labor + $total_parts + $total_shipping;

                DB::update('update warranty set total_parts=?,total_claim=?,updated_at=? where id = ?',
                    [

                        $total_parts,
                        $total_claim,
                        Carbon::now(),
                        $warranty_id
                    ]);


            } else {


                $parts = DB::table('part_catalog_description')
                           ->select('part_catalog_description.id', 'part_catalog_description.dc_part_id',
                               'part_catalog_description.mfg_part', 'part_catalog_description.part_description',
                               'part_catalog_description.uom', 'part_catalog_description.image',
                               'warranty_parts.quantity',
                               'part_catalog_description.dealer_price as price',
                               'warranty_parts.do_not_ship', 'warranty_parts.id as warranty_parts_id',
                               'warranty_parts.return',
                               'warranty_parts.recieved')->selectRaw('part_catalog_description.dealer_price*warranty_parts.quantity as sub_total')
                           ->join('warranty_parts', 'part_catalog_description.id', '=', 'warranty_parts.part_id')
                           ->where('warranty_parts.warranty_id', $warranty_id)->get()->toArray();

                $total_parts = 0;
                if (count($parts) > 0) {


                    foreach ($parts as $part) {

                        $partprice = ($partpercentage / 100) * $part->sub_total;

                        $final = $part->sub_total + $partprice;

                        $total_parts = $total_parts + $final;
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
                    }
                }

                $total_parts = $total_custom_parts + $total_parts;

                $total_labor = $request->total_labor;
                $total_shipping = $request->total_shipping;

                $total_claim = $total_labor + $total_parts + $total_shipping;

                DB::update('update warranty set total_parts=?,total_claim=?,updated_at=? where id = ?',
                    [

                        $total_parts,
                        $total_claim,
                        Carbon::now(),
                        $warranty_id
                    ]);


            }


            return response()->json(['success' => '1']);
        }
    }

    public function EditLaborItem(Request $request)
    {


        if ($request->ajax()) {


            $user_id = $request->user_id;
            $warranty_id = $request->warranty_id;

            $comment = $request->comment;
            $groupid = $request->groupid;
            $laboritemid = $request->laboritemid;
            $laborcomment = $request->laborcomment;
            $hourrate = $request->hourrate;
            $laborhours = $request->laborhours;
            $flatfee = $request->flatfee;
            $laborid = $request->labor_id;

            $data = [
                'groupid'     => $groupid,
                'laboritemid' => $laboritemid,
                'comments'    => $laborcomment,
                'hourrate'    => $hourrate,
                'laborhours'  => $laborhours,
                'flatfee'     => $flatfee,
                'updated_at'  => date('Y-m-d H:i:s'),
            ];
            DB::table('warranty_labor')
              ->where('id', $laborid)
              ->update($data);
            $log = '';
            $log .= Auth::user()->name . " has Edit Labor <b>Warranty Claim ID: " . $warranty_id . "</b><br> ";
            $log .= "Comments: $laborcomment, Hours: $hourrate<br>Labor Item: $laborhours, Flat Fee: $flatfee";
            \OrderLogActivity::OrderaddToLog($log, $type = 'warranty', $warranty_id);

            $labors = DB::table('warranty_labor')
                        ->select('warranty_labor.*')->selectRaw('warranty_labor.laborhours*warranty_labor.hourrate as sub_total')
                        ->where('warranty_labor.warranty_id', $warranty_id)->get()->toArray();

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
            $total_parts = $request->total_parts;
            $total_labor = $total_labor_cost;
            $total_shipping = $request->total_shipping;

            $total_claim = $total_labor + $total_parts + $total_shipping;

            DB::update('update warranty set total_labor=?,total_claim=?,updated_at=? where id = ?',
                [

                    $total_labor,
                    $total_claim,
                    Carbon::now(),
                    $warranty_id
                ]);


            $query = DB::table('warranty_labor')
                       ->select('warranty_labor.*', 'users.name', 'warranty_labor_group.group',
                           'warranty_labor_option.labor_item')->selectRaw('warranty_labor.laborhours*warranty_labor.hourrate as sub_total')
                       ->join('users', 'warranty_labor.created_by', '=', 'users.id')
                       ->join('warranty_labor_group', 'warranty_labor.groupid', '=', 'warranty_labor_group.id')
                       ->join('warranty_labor_option', 'warranty_labor.laboritemid', '=', 'warranty_labor_option.id')
                       ->where('warranty_labor.id', $laborid)->first();

            $data = array(
                'total_labor' => $total_labor,
                'total_claim' => $total_claim,
                'query'       => $query
            );

            return $data;
        }


    }

    public function EditPartWarranty(Request $request)
    {


        if ($request->ajax()) {


            $part_ids = explode('_', $request->part_id);
            $part_id = $part_ids[ 1 ];
            //echo $part_id; die;
            $type = $request->type;

            $warranty_id = $request->warranty_id;
            $partpercentage = $request->partpercentage;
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

            if ($type == "custom") {

                DB::update('update warranty_parts_custom set quantity=?,updated_at=? where id = ?',
                    [

                        $request->quantity,
                        Carbon::now(),
                        $part_id
                    ]);

            } else {
                DB::update('update warranty_parts set quantity=?,updated_at=? where id = ?',
                    [

                        $request->quantity,
                        Carbon::now(),
                        $part_id
                    ]);

            }


            if (empty($permisson)) {
                $parts = DB::table('part_catalog_description')
                           ->select('part_catalog_description.id', 'part_catalog_description.dc_part_id',
                               'part_catalog_description.mfg_part', 'part_catalog_description.part_description',
                               'part_catalog_description.uom', 'part_catalog_description.image',
                               'warranty_parts.quantity',
                               'part_catalog_description.dealer_price as price',
                               'warranty_parts.do_not_ship', 'warranty_parts.id as warranty_parts_id',
                               'warranty_parts.return',
                               'warranty_parts.recieved')->selectRaw('part_catalog_description.dealer_price*warranty_parts.quantity as sub_total')
                           ->join('warranty_parts', 'part_catalog_description.id', '=', 'warranty_parts.part_id')
                           ->where('warranty_parts.warranty_id', $warranty_id)->get()->toArray();

                $total_parts = 0;
                if (count($parts) > 0) {


                    foreach ($parts as $part) {

                        $partprice = ($partpercentage / 100) * $part->sub_total;

                        $final = $part->sub_total + $partprice;

                        $total_parts = $total_parts + $final;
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
                    }
                }

                $total_parts = $total_parts + $total_custom_parts;

                $total_labor = $request->total_labor;
                $total_shipping = $request->total_shipping;

                $total_claim = $total_labor + $total_parts + $total_shipping;

                DB::update('update warranty set total_parts=?,total_claim=?,updated_at=? where id = ?',
                    [

                        $total_parts,
                        $total_claim,
                        Carbon::now(),
                        $warranty_id
                    ]);


            } elseif ($permisson[ 0 ]->PermissionName == "part-msrp-price") {

                $parts = DB::table('part_catalog_description')
                           ->select('part_catalog_description.id', 'part_catalog_description.dc_part_id',
                               'part_catalog_description.mfg_part', 'part_catalog_description.part_description',
                               'part_catalog_description.uom', 'part_catalog_description.image',
                               'warranty_parts.quantity',
                               'part_catalog_description.msrp as price',
                               'warranty_parts.do_not_ship', 'warranty_parts.id as warranty_parts_id',
                               'warranty_parts.return',
                               'warranty_parts.recieved')->selectRaw('part_catalog_description.msrp*warranty_parts.quantity as sub_total')
                           ->join('warranty_parts', 'part_catalog_description.id', '=', 'warranty_parts.part_id')
                           ->where('warranty_parts.warranty_id', $warranty_id)->get()->toArray();

                $total_parts = 0;
                if (count($parts) > 0) {


                    foreach ($parts as $part) {

                        $partprice = ($partpercentage / 100) * $part->sub_total;

                        $final = $part->sub_total + $partprice;

                        $total_parts = $total_parts + $final;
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
                    }
                }

                $total_parts = $total_parts + $total_custom_parts;
                $total_labor = $request->total_labor;
                $total_shipping = $request->total_shipping;

                $total_claim = $total_labor + $total_parts + $total_shipping;

                DB::update('update warranty set total_parts=?,total_claim=?,updated_at=? where id = ?',
                    [

                        $total_parts,
                        $total_claim,
                        Carbon::now(),
                        $warranty_id
                    ]);


            } else {


                $parts = DB::table('part_catalog_description')
                           ->select('part_catalog_description.id', 'part_catalog_description.dc_part_id',
                               'part_catalog_description.mfg_part', 'part_catalog_description.part_description',
                               'part_catalog_description.uom', 'part_catalog_description.image',
                               'warranty_parts.quantity',
                               'part_catalog_description.dealer_price as price',
                               'warranty_parts.do_not_ship', 'warranty_parts.id as warranty_parts_id',
                               'warranty_parts.return',
                               'warranty_parts.recieved')->selectRaw('part_catalog_description.dealer_price*warranty_parts.quantity as sub_total')
                           ->join('warranty_parts', 'part_catalog_description.id', '=', 'warranty_parts.part_id')
                           ->where('warranty_parts.warranty_id', $warranty_id)->get()->toArray();

                $total_parts = 0;
                if (count($parts) > 0) {


                    foreach ($parts as $part) {

                        $partprice = ($partpercentage / 100) * $part->sub_total;

                        $final = $part->sub_total + $partprice;

                        $total_parts = $total_parts + $final;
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
                    }
                }

                $total_parts = $total_parts + $total_custom_parts;
                $total_labor = $request->total_labor;
                $total_shipping = $request->total_shipping;

                $total_claim = $total_labor + $total_parts + $total_shipping;

                DB::update('update warranty set total_parts=?,total_claim=?,updated_at=? where id = ?',
                    [

                        $total_parts,
                        $total_claim,
                        Carbon::now(),
                        $warranty_id
                    ]);


            }

            $name = Auth::user()->name;
            $log = $name . " Edited  Part  For <b>Warranty Claim  ID: " . $request->warranty_id . "</b><br>
                                Part ID:  " . $request->part_id . " Changed Quantity to " . $request->quantity . '</b>';
            \OrderLogActivity::OrderaddToLog($log, $type = 'warranty', $request->warranty_id);
            NotificationMessageCenter::adminNotification(Auth::id(), $request->warranty_id, 'warranty', $log);
        }

    }


    public function AddShippingCosts(Request $request)
    {


        if ($request->ajax()) {

            $user_id = $request->user_id;
            $warranty_id = $request->warranty_id;
            $cost = $request->cost;
            $shipping_desc = $request->shipping_desc;
            $created_by = Auth::id();
            $include_in_total = $request->include_in_shipping;
            $data = [
                'user_id'          => $user_id,
                'warranty_id'      => $warranty_id,
                'created_by'       => $created_by,
                'description'      => $shipping_desc,
                'created_by'       => $created_by,
                'cost'             => $cost,
                'include_in_total' => $include_in_total,
                'created_at'       => date('Y-m-d H:i:s'),
                'updated_at'       => date('Y-m-d H:i:s'),
            ];

            $insert = DB::table('warranty_shipping_cost')->insertGetId($data);


            $shipping_costs = DB::table('warranty_shipping_cost')->select('warranty_shipping_cost.*')
                                ->where('warranty_shipping_cost.warranty_id', $warranty_id)->get()->toArray();


            $total_shipping_cost = 0;
            if (count($shipping_costs) > 0) {


                foreach ($shipping_costs as $shipping_cost) {

                    $total_shipping_cost = $total_shipping_cost + $shipping_cost->cost;
                }
            }

            $total_parts = $request->total_parts;
            $total_labor = $request->total_labor;
            $total_shipping = $request->total_shipping;

            $total_claim = $total_labor + $total_parts + $total_shipping_cost;

            DB::update('update warranty set total_claim=?,updated_at=? where id = ?',
                [

                    $total_claim,
                    Carbon::now(),
                    $warranty_id
                ]);


            $name = Auth::user()->name;
            $log = $name . " added Shipping Cost <b>Warranty Claim ID: " . $request->warranty_id . "</b><br>
                    Description :  " . $shipping_desc . "<br/> Cost: " . $cost . '';

            $dlog = "added Shipping Cost <b>Warranty Claim ID: " . $request->warranty_id . "</b><br>
                    Description :  " . $shipping_desc . "<br/> Cost: " . $cost . '';
            \OrderLogActivity::OrderaddToLog($log, $type = 'warranty', $request->warranty_id);
            NotificationMessageCenter::adminNotification(Auth::id(), $request->warranty_id, 'warranty', $log);

            if ($user_id != Auth::id()) {
                NotificationMessageCenter::userNotification($user_id, $request->warranty_id, 'warranty', $dlog,
                    '#warranty');
            }

            return DB::table('warranty_shipping_cost')
                     ->select('*')
                     ->where('id', $insert)->first();

        }
    }


    public function dropzoneStore(Request $request)
    {

        // print_r($request); die;
        /*   $maxFiles = DB::table('warranty_attachments')->where(['warranty_id' => $request->warranty_iddropzone])->count();
           if ($maxFiles > 14) {
               return response('Files cannot be more than 15', 422);
           }*/

        $organizationkey = Session::get('organization_key');
        $env = env('AWS_SERVER') . '/' . $organizationkey;
        $userid = DB::table('warranty')
                    ->where('id', $request->warranty_iddropzone)
                    ->first()
            ->user_id;
        $image = $request->file('file');
        $fileInfo = $image->getClientOriginalName();
        $filename = pathinfo($fileInfo, PATHINFO_FILENAME);
        $extension = pathinfo($fileInfo, PATHINFO_EXTENSION);
        $file_name = $filename . '-' . time() . '.' . $extension;
        //  $image->move(public_path('uploads/gallery'),$file_name);
        Storage::disk('s3')->put($env . '/' . $userid . '/' . 'warrantyattachments/' . $request->warranty_iddropzone . '/' . $file_name,
            file_get_contents($image));

        $imageUpload = new WarrantyAttachments();
        $imageUpload->warranty_id = $request->warranty_iddropzone;
        $imageUpload->created_by = Auth::id();
        $imageUpload->user_id = $userid;


        $imageUpload->original_filename = $fileInfo;
        $imageUpload->filename = $file_name;
        $imageUpload->save();

        $insert = DB::getPdo()->lastInsertId();

        $lastinsert = DB::table('warranty_attachments')
                        ->select('warranty_attachments.*', 'users.name')
                        ->join('users', 'warranty_attachments.created_by', '=', 'users.id')
                        ->where('warranty_attachments.id', $insert)->first();


        $name = Auth::user()->name;
        $log = $name . " added new Attachment <b>Warranty Claim ID: " . $request->warranty_iddropzone . "</b><br>Image Name:  " . $file_name . '';
        \OrderLogActivity::OrderaddToLog($log, $type = 'warranty', $request->warranty_iddropzone);
        NotificationMessageCenter::adminNotification(Auth::id(), $request->warranty_iddropzone, 'warranty', $log);

        return response()->json(['success' => $file_name, 'lastinsert' => $lastinsert]);
    }

    public function getAttachments(Request $request, $warranty_id)
    {

        $userid = DB::table('warranty')
                    ->where('id', $warranty_id)
                    ->first()
            ->user_id;
        $organizationkey = Session::get('organization_key');
        $env = env('AWS_SERVER') . '/' . $organizationkey;
        $tableImages = array();

        $images = DB::table('warranty_attachments')
                    ->where('warranty_id', $warranty_id)
                    ->get()->toArray();
        foreach ($images as $image) {
            $tableImages[] = $image->filename;
        }

        $directory = $env . '/' . $userid . '/' . 'warrantyattachments/' . $warranty_id . '/';


        $files = Storage::disk('s3')->allFiles($directory);

        $data = array();

        // $files = scandir($storeFolder);
        foreach ($files as $fils) {


            $fil = explode("/", $fils);

            $file = end($fil);

            if ($file != '.' && $file != '..' && in_array($file, $tableImages)) {


                $obj[ 'name' ] = $file;


                // $file_path = Storage::disk('s3')->size($env . '/' . $userid . '/' . 'warrantyattachments/' . $warranty_id . '/' . $file);
                // $obj['size'] = filesize($file_path);
                $obj[ 'size' ] = Storage::disk('s3')->size($env . '/' . $userid . '/' . 'warrantyattachments/' . $warranty_id . '/' . $file);
                $obj[ 'path' ] = Storage::disk('s3')->url($env . '/' . $userid . '/' . 'warrantyattachments/' . $warranty_id . '/' . $file);
                $data[] = $obj;


            }

        }

        //dd($data);
        return response()->json($data);
    }

    public function DeleteAttachments(Request $request, $warranty_id)
    {
        $filename = $request->get('filename');
        $userid = DB::table('warranty')
                    ->where('id', $warranty_id)
                    ->first()
            ->user_id;
        WarrantyAttachments::where('filename', $filename)->where('warranty_id', $warranty_id)->delete();
        $organizationkey = Session::get('organization_key');
        $env = env('AWS_SERVER') . '/' . $organizationkey;
        Storage::disk('s3')->delete($env . '/' . $userid . '/warrantyattachments/' . $warranty_id . '/' . $filename);
        $name = Auth::user()->name;
        $log = $name . " Deleted  Attachment from  <b>Warranty Claim ID: " . $warranty_id . " </b><br>Name:  " . $filename . '';
        \OrderLogActivity::OrderaddToLog($log, $type = 'warranty', $warranty_id);
        NotificationMessageCenter::adminNotification(Auth::id(), $warranty_id, 'warranty', $log);

        return response()->json(['success' => $filename]);
    }

    public function AddNewNote(Request $request)
    {


        if ($request->expectsJson() || $request->ajax()) {


            $user_id = $request->user_id;
            $warranty_id = $request->warranty_id;

            $note_desc = $request->note_desc;
            $created_by = Auth::id();

            $data = [
                'user_id'      => $user_id,
                'warranty_id'  => $warranty_id,
                'created_from' => $created_by,
                'notes'        => $note_desc,
                'created_at'   => date('Y-m-d H:i:s'),
                'updated_at'   => date('Y-m-d H:i:s'),
            ];
            $insert = DB::table('warranty_notes')->insertGetId($data);


            $name = Auth::user()->name;
            $log = $name . " added Note <b>Warranty Claim ID: " . $request->warranty_id . " </b><br>Note:  " . $note_desc . '';

            $dlog = "Note added <b>Warranty Claim ID: " . $request->warranty_id . " </b><br>Note:  " . $note_desc . '';
            \OrderLogActivity::OrderaddToLog($log, $type = 'warranty', $request->warranty_id);
            NotificationMessageCenter::adminNotification(Auth::id(), $request->warranty_id, 'warranty', $log);
            if ($user_id != Auth::id()) {
                NotificationMessageCenter::userNotification($user_id, $request->warranty_id, 'warranty', $dlog,
                    'noteid' . $insert);
            }

            return DB::table('warranty_notes')
                     ->select('warranty_notes.*', 'users.name')
                     ->join('users', 'warranty_notes.created_from', '=', 'users.id')
                     ->where('warranty_notes.id', $insert)->first();

        }


    }

    public function SendNoteEmail(Request $request)
    {

        if ($request->ajax()) {


            $note_id = $request->note_id;
            $notes = DB::table('warranty_notes')->select('warranty_notes.*')->where('warranty_notes.id',
                $note_id)->first();
            $user_id = $notes->user_id;
            $warranty_id = $notes->warranty_id;
            $note_desc = $notes->notes;

            $edit_preferences = DB::table('email_preferences_user')->select('email')
                                  ->where(['type' => 'warranty', 'user_id' => $notes->user_id])->get()->toArray();
            $email = [];
            foreach ($edit_preferences as $value) {
                $email[] = trim($value->email);
            }
            if (Auth::user()->hasRole(['Admin', 'SuperAdmin', 'master'])) {
                $emailId = DB::table('users')->select('id', 'email', 'name', 'parent_company')
                             ->where('id', $user_id)->first();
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
                    'order_id' => $warranty_id,
                    'subject'  => env('APP_NAME') . " - Warranty Claim ID: $warranty_id New Note Added",
                    'message'  => '<div>Hey ' . ucfirst($emailId->name) . ',</div><br>
                                <div>Warranty Claim ID: ' . $warranty_id . '.</div>
                                <div>Notes Added by ' . Auth::user()->name . ': ' . $note_desc . '</div><br>
                                <div>Please log in to ' . env('APP_URL') . ' for more details. </div>
                                <br><div>Regards,</div>
                                <div>' . env('APP_NAME') . ' Team</div>
                                ',
                    'content'  => [
                        'user_name'      => ucfirst($emailId->name),
                        'notes'          => $note_desc,
                        'notes_added_by' => ucfirst(Auth::user()->name),
                    ],
                ];

                try {

                    $userId = $notes->user_id;

                    $parentusercheck = User::find($userId);

                    if (@$parentusercheck->parent_company == 0) {

                        $parentid = $userId;
                    } else {

                        $parentid = $parentusercheck->parent_company;
                    }

                    $checksendemail = User::find($parentid);

                    if ($checksendemail->send_email == 1) {

                        EmailTemplatesController::sendEmail($send, "warranty_notes", "dealer");
                        /*Mail::send([], [], function ($message) use ($send) {
                            $message->to($send[ 'email' ])
                                    ->subject($send[ 'subject' ])->addPart($send[ 'message' ], 'text/html');
                        });*/
                        EmailLogs::sendLogs($emailId->id, $notes->warranty_id, 'warranty', $send[ 'email' ],
                            $send[ 'subject' ],
                            $send[ 'message' ]);
                    }
                } catch (\Exception $e) {


                }


            } else {

                $admins = User::whereHas('roles', function ($q) {
                    $q->where('name', 'admin')->orwhere('name', 'Admin')->orwhere('name', 'SuperAdmin')->orwhere('name',
                        'master');
                })->get();

                $sendingemails = array();
                foreach ($admins as $admin) {

                    $sendingemails[] = $admin->email;


                }


                //$emailId = DB::table('users')->select('email', 'name')->where('id', $user_id)->first(); //Admin
                $emailId = DB::table('users')->select('email', 'name')->where('id', Auth::id())->first();
                $edit_preferences = DB::table('email_preferences_admin')->select('email')
                                      ->where(['type' => 'warranty'])->get()->toArray();
                $email = [];
                foreach ($edit_preferences as $value) {
                    $email[] = trim($value->email);
                }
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
                    'name'     => 'Team',
                    'order_id' => $warranty_id,
                    'subject'  => env('APP_NAME') . " Warranty Claim ID: $warranty_id New Notes Added",
                    'content'  => [
                        'user_name'      => ucfirst($emailId->email),
                        'warranty_id'    => $warranty_id,
                        'notes'          => $note_desc,
                        'notes_added_by' => ucfirst($emailId->name),
                    ],
                ];

                try {
                    EmailTemplatesController::sendEmail($send, "warranty_notes", "admin");
                } catch (\Exception $e) {


                }

                /* Mail::send('mail.warranty_notes_user', $send, function ($message) use ($send) {
                     $message->to($send[ 'email' ])->subject($send[ 'subject' ]);
                 });*/
            }
        }

    }

    public function DeleteNotes(Request $request)
    {


        if ($request->ajax()) {


            $note_id = $request->note_id;
            $warranty_id = $request->warranty_id;
            DB::table('warranty_notes')
              ->where('id', $note_id)
              ->where('warranty_id', $warranty_id)
              ->delete();
            $name = Auth::user()->name;
            $log = $name . " Deleted  Note from  <b>Warranty Claim ID: " . $warranty_id . "</b><br> Note id :  " . $note_id . '';
            \OrderLogActivity::OrderaddToLog($log, $type = 'warranty', $warranty_id);
            NotificationMessageCenter::adminNotification(Auth::id(), $warranty_id, 'warranty', $log);
            NotificationMessageCenter::DeleteUserNoteNotification('warranty', 'noteid' . $note_id);

            return response()->json(['success' => '1']);

        }
    }

    public function DeleteShippingCost(Request $request)
    {


        if ($request->ajax()) {


            $shipping_id = $request->shipping_id;
            $warranty_id = $request->warranty_id;

            DB::table('warranty_shipping_cost')
              ->where('id', $shipping_id)
              ->where('warranty_id', $warranty_id)
              ->delete();

            $log = Auth::user()->name . " has Deleted Shipping Cost <b>Warranty Claim ID: " . $request->warranty_id . "</b>";
            \OrderLogActivity::OrderaddToLog($log, $type = 'warranty', $request->warranty_id);
            NotificationMessageCenter::adminNotification(Auth::id(), $request->warranty_id, 'warranty', $log);
            $shipping_costs = DB::table('warranty_shipping_cost')->select('warranty_shipping_cost.*',
                'users.name')->join('users', 'warranty_shipping_cost.user_id', '=', 'users.id')
                                ->where('warranty_shipping_cost.warranty_id', $warranty_id)->get()->toArray();


            $total_shipping_cost = 0;
            if (count($shipping_costs) > 0) {


                foreach ($shipping_costs as $shipping_cost) {

                    $total_shipping_cost = $total_shipping_cost + $shipping_cost->cost;
                }

                $total_parts = $request->total_parts;
                $total_labor = $request->total_labor;
                $total_shipping = $request->total_shipping;

                $total_claim = $total_labor + $total_parts + $total_shipping;

                DB::update('update warranty set total_claim=?,updated_at=? where id = ?',
                    [

                        $total_claim,
                        Carbon::now(),
                        $warranty_id
                    ]);
            }


        }
    }


    public function SelectShippingAddress(Request $request, $addressId, $user_id)
    {

        $warranty_id = $request->warranty_id;
        if ($addressId == 0) {
            $address = DB::table('users')
                         ->select('users.id', 'users.name as shipping_name', 'address', 'countries.name as co',
                             'state as sn',
                             'city as ci', 'zip', 'phone')
                //->join('cities', 'cities.id', '=', 'users.city')
                //->join('states', 'states.id', '=', 'users.state')
                         ->join('countries', 'countries.id', '=', 'users.country')
                         ->where(['users.id' => $user_id])->first();

            DB::update('update warranty set req_shipping=?,updated_at=? where id = ?',
                [

                    $addressId,
                    Carbon::now(),
                    $warranty_id
                ]);

            return $address;
        } else {
            $address = DB::table('users_shipping_address')
                         ->select('users_shipping_address.id', 'user_id', 'shipping_name', 'address',
                             'city as ci',
                             'state as sn',
                             'countries.name as co',
                             'zip', 'phone', 'carrier', 'comment', 'default')
                //->join('cities', 'cities.id', '=', 'users_shipping_address.city')
                // ->join('states', 'states.id', '=', 'users_shipping_address.state')
                         ->join('countries', 'countries.id', '=', 'users_shipping_address.country')
                         ->join('shipping_method', 'shipping_method.id', '=',
                             'users_shipping_address.method')
                         ->where(['users_shipping_address.method' => $addressId, 'user_id' => $user_id])->first();

            DB::update('update warranty set req_shipping=?,updated_at=? where id = ?',
                [

                    $addressId,
                    Carbon::now(),
                    $warranty_id
                ]);

            return $address;
        }

    }


    public function fetchLaborItem(Request $request)
    {

        if ($request->manufacture_id != "") {
            $data = DB::table('warranty_labor_option')->where("mfg", $request->manufacture_id)->get([
                "labor_item",
                "id"
            ]);

        } else {
            $data = DB::table('warranty_labor_option')->where("group", $request->group_name)->get([
                "labor_item",
                "id"
            ]);
        }

        return response()->json($data);
    }

    public function fetchLaborHours(Request $request)
    {
        $data = DB::table('warranty_labor_option')->where("id", $request->labor_item_id)->get([
            "hours",
            "flatfee",
        ])->first();


        return response()->json($data);
    }


    public function Labor()
    {

        $tier_id = Session::get('tier_id');
        $tiers = DB::connection('master')->table('tiers')->where('id', $tier_id)->get()->first();
        if (@$tiers->warranty_management == "No") {
            abort(503, 'User does not have the right permissions.');

        }
        $data = DB::table('boat_modules')->select('id', 'name')->get();

        return view('warrantyclaims.labor', compact('data'));
    }


    public function StoreLabor(Request $request)
    {

        $request->validate([
            'file' => 'required|mimes:xlsx',
        ]);

        try {

            $input = $request->all();


            $fileName = $request->file('file')->getClientOriginalName();
            $upload = $request->file->move(public_path('uploads'), $fileName);
            $spreadSheet = IOFactory::load($upload);
            $sheets = $spreadSheet->getActiveSheet()->toArray("", true, false, true);

            //   print_r($sheets); die;
            $final = array();
            foreach ($sheets as $sheet) {

                $hours = $sheet[ 'B' ];
                $cats = explode("|", $sheet[ 'A' ]);
                $group[ 'group' ] = trim($cats[ 0 ]);
                $group[ 'laboritem' ] = $sheet;

                $final[] = $group;


            }
            //  print_r($final); die;
            $outputs = array_reduce(
// Process the input list
                $final,
                // Add each $item from $input to $carry (partial results)
                function (array $carry, array $item) {
                    $group = $item[ 'group' ];

                    if (array_key_exists($group, $carry)) {
                        // Update the existing item

                        $carry[ $group ][] = $item[ 'laboritem' ];
                    } else {
                        // Create a new item, index by group
                        $carry[ $group ][] = $item[ 'laboritem' ];
                    }

                    // Always return the updated partial result
                    return $carry;
                },
                // Start with an empty list
                array()
            );


            $mfg = $input[ 'boats' ];
            foreach ($outputs as $group => $laboritems) {


                $group_name = $group;


                $values = array(
                    'mfg'        => $mfg,
                    'group'      => $group_name,
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now()
                );

                $group_insert = DB::table('warranty_labor_group')->insertOrIgnore($values);


                $groupid = DB::getPdo()->lastInsertId();

                if ($groupid == 0) {

                    $groupid = DB::table('warranty_labor_group')
                                 ->where('mfg', $mfg)
                                 ->where('group', 'like', '%' . $group_name . '%')
                                 ->first()
                        ->id;


                }

                foreach ($laboritems as $laboritem) {


                    $labor_array = [
                        'mfg'        => $mfg,
                        'group'      => $groupid,
                        'labor_item' => $laboritem[ 'A' ],
                        'hours'      => $laboritem[ 'B' ],
                        'flatfee'    => @$laboritem[ 'C' ],
                        'created_at' => date('Y-m-d H:i:s'),
                        'updated_at' => date('Y-m-d H:i:s'),
                    ];

                    $labor_insert = DB::table('warranty_labor_option')->insertOrIgnore($labor_array);

                    $labor_id = DB::getPdo()->lastInsertId();

                    if ($labor_id == 0) {

                        $labor_id = DB::table('warranty_labor_option')
                                      ->where('mfg', $mfg)
                                      ->where('group', $groupid)
                                      ->where('labor_item', 'like', '%' . $laboritem[ 'A' ] . '%')
                                      ->first()
                            ->id;

                        $labor_update = [
                            'labor_item' => $laboritem[ 'A' ],
                            'hours'      => $laboritem[ 'B' ],
                            'flatfee'    => @$laboritem[ 'C' ],
                            'updated_at' => date('Y-m-d H:i:s'),
                        ];

                        $updatePart = DB::table('warranty_labor_option')
                                        ->where('id', $labor_id)
                                        ->update($labor_update);

                    }
                }


            }


            return redirect()->route('warrantyclaims.labor')->with('success', 'Warranty Labor created.');

        } catch (\Exception $e) {

            print_r($e->getMessage());

            //   die;

            return redirect()->route('warrantyclaims.labor')
                             ->with('success', 'Some exception has come. Please contact your administrator.');
        }

        //   return redirect()->route('warrantyclaims.labor')->with('success', 'Catalog successfully created.');
    }


    public function AddNewLabor(Request $request)
    {


        if ($request->ajax()) {


            $user_id = $request->user_id;
            $warranty_id = $request->warranty_id;

            $comment = $request->comment;
            $groupid = $request->groupid;
            $laboritemid = $request->laboritemid;
            $laborcomment = $request->laborcomment;
            $hourrate = $request->hourrate;
            $laborhours = $request->laborhours;
            $flatfee = $request->flatfee;

            $created_by = Auth::id();

            if ($groupid == "all") {

                $groups = DB::table('warranty_labor_option')
                            ->select('group')->where('id', $laboritemid)->get()->first();

                $groupid = $groups->group;
            }
            $data = [
                'user_id'     => $user_id,
                'warranty_id' => $warranty_id,
                'created_by'  => $created_by,
                'groupid'     => $groupid,
                'laboritemid' => $laboritemid,
                'comments'    => $laborcomment,
                'hourrate'    => $hourrate,
                'laborhours'  => $laborhours,
                'flatfee'     => $flatfee,
                'created_at'  => date('Y-m-d H:i:s'),
                'updated_at'  => date('Y-m-d H:i:s'),
            ];

            $insert = DB::table('warranty_labor')->insertGetId($data);

            $labors = DB::table('warranty_labor')
                        ->select('warranty_labor.*')->selectRaw('warranty_labor.laborhours*warranty_labor.hourrate as sub_total')
                        ->where('warranty_labor.warranty_id', $warranty_id)->get()->toArray();

            // print_r($labors);

            $customLabors = WarrantyCustomLabor::where('warranty_id', $warranty_id)->get();

            $allLabors = collect();

// Map Normal Labors
            foreach ($labors as $labor) {
                $labor->type = 'normal';
                $labor->labor_item = $labor->laboritemid; // already coming from join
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
                }
            }
            $total_parts = $request->total_parts;
            $total_labor = $total_labor_cost;
            $total_shipping = $request->total_shipping;

            $total_claim = (float)$total_labor + (float)($total_parts) + (float)$total_shipping;

            DB::update('update warranty set total_labor=?,total_claim=?,updated_at=? where id = ?',
                [

                    $total_labor,
                    $total_claim,
                    Carbon::now(),
                    $warranty_id
                ]);

            $name = Auth::user()->name;
            $log = $name . " added new Labor Item to <b>Warranty Claim  ID: " . $request->warranty_id . " </b><br>
                                Group ID:  " . $groupid . " <br>
                                Labor Item ID:  " . $laboritemid . "<br>
                                Commets:  " . $laborcomment . "<br>
                                Hours:  " . $laborhours . "<br> Flat Fee:  " . $flatfee;
            \OrderLogActivity::OrderaddToLog($log, $type = 'warranty', $request->warranty_id);


            NotificationMessageCenter::adminNotification(Auth::id(), $request->warranty_id, 'warranty', $log);

            if ($user_id != Auth::id()) {

                $dlog = "added new Labor Item to <b>Warranty Claim  ID: " . $request->warranty_id . " </b><br>
                                Group ID:  " . $groupid . " <br>
                                Labor Item ID:  " . $laboritemid . "<br>
                                Commets:  " . $laborcomment . "<br>
                                Hours:  " . $laborhours . "<br> Flat Fee:  " . $flatfee;
                NotificationMessageCenter::userNotification($user_id, $request->warranty_id, 'warranty', $dlog,
                    '#warranty');
            }

            return DB::table('warranty_labor')
                     ->select('warranty_labor.*', 'users.name', 'warranty_labor_group.group',
                         'warranty_labor_option.labor_item')->selectRaw('warranty_labor.laborhours*warranty_labor.hourrate as sub_total')
                     ->join('users', 'warranty_labor.created_by', '=', 'users.id')
                     ->join('warranty_labor_group', 'warranty_labor.groupid', '=', 'warranty_labor_group.id')
                     ->join('warranty_labor_option', 'warranty_labor.laboritemid', '=', 'warranty_labor_option.id')
                     ->where('warranty_labor.id', $insert)->first();

        }


    }

    public function DeleteLaborWarranty(Request $request)
    {


        if ($request->ajax()) {


            $labor_id = $request->labor_id;
            $warranty_id = $request->warranty_id;
            DB::table('warranty_labor')
              ->where('id', $labor_id)
              ->where('warranty_id', $warranty_id)
              ->delete();

            $log = Auth::user()->name . " has Deleted Labor Item <b>Warranty Claim ID: " . $request->warranty_id . "</b><br>Labour ID: $labor_id";
            \OrderLogActivity::OrderaddToLog($log, $type = 'warranty', $request->warranty_id);

            $hourrate = $request->hourrate;
            $labors = DB::table('warranty_labor')
                        ->select('warranty_labor.*')->selectRaw('warranty_labor.laborhours*warranty_labor.hourrate as sub_total')
                        ->where('warranty_labor.warranty_id', $warranty_id)->get()->toArray();

            $customLabors = WarrantyCustomLabor::where('warranty_id', $warranty_id)->get();

            $allLabors = collect();

// Map Normal Labors
            foreach ($labors as $labor) {
                $labor->type = 'normal';
                $labor->labor_item = $labor->laboritemid; // already coming from join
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
                }
            }
            $total_parts = $request->total_parts;
            $total_labor = $request->total_labor;
            $total_shipping = $request->total_shipping;

            $total_claim = (float)$total_labor + (float)$total_parts + (float)$total_shipping;

            DB::update('update warranty set total_labor=?,total_claim=?,updated_at=? where id = ?',
                [

                    $total_labor,
                    $total_claim,
                    Carbon::now(),
                    $warranty_id
                ]);

            return response()->json(['success' => '1']);
        }
    }


    public function DeleteAttachmentWarranty(Request $request)
    {
        if ($request->ajax()) {
            $image = DB::table('warranty_attachments')
                       ->select('*')
                       ->where(['id' => $request->attachment_id])
                       ->first();

            $log = Auth::user()->name . " has Deleted the Attachment <b>Warranty Claim ID: " . $request->warranty_id . "</b>
                    <br>Image Name: <b>$image->original_filename</b>";

            $attachment_id = $request->attachment_id;
            $warranty_id = $request->warranty_id;

            DB::table('warranty_attachments')
              ->where('id', $attachment_id)
              ->where('warranty_id', $warranty_id)
              ->delete();
            \OrderLogActivity::OrderaddToLog($log, 'warranty', $request->warranty_id);

            return response()->json($request);
        }
    }

    public function DownloadAll($id)
    {
        $files = DB::table('warranty_attachments')
                   ->where('warranty_id', $id)
                   ->get();

        if ($files->isEmpty()) {
            return response()->json(['status' => 'No files found'], 404);
        }

        $zipFileName = "warrantyattachment_{$id}.zip";
        $zipFilePath = public_path($zipFileName);

        $zip = new ZipArchive;
        if ($zip->open($zipFilePath, ZipArchive::CREATE | ZipArchive::OVERWRITE) === true) {
            $organizationKey = Session::get('organization_key');
            $basePath = env('AWS_SERVER') . '/' . $organizationKey;

            foreach ($files as $file) {
                $imageName = $file->filename;
                $filePath = "{$basePath}/{$file->user_id}/warrantyattachments/{$id}/{$imageName}";

                if (Storage::disk('s3')->exists($filePath)) {
                    $fileContents = Storage::disk('s3')->get($filePath);
                    $zip->addFromString($imageName, $fileContents);
                }
            }

            $zip->close();

            return response()->download($zipFilePath)->deleteFileAfterSend(true);
        }

        return response()->json(['status' => 'Failed to create ZIP file'], 500);
    }


    public function CheckBoatRecieved(Request $request)
    {
        if ($request->ajax()) {


            $boatOrderReceivedForm = DB::table('boat_order_received_form')->select('id',
                'order_id')->where('order_id', $request->order_id)->first();
            if ($boatOrderReceivedForm == null) {
                $boat = DB::table('boat_order')->select('user_id')->where('order_id', $request->order_id)->first();

                if ($request->dealer_id != "") {
                    $userId = $request->dealer_id;
                } else {
                    $userId = Auth::id();

                }


                $parentusercheck = User::find($userId);

                if ($parentusercheck->parent_company == 0) {

                    $parentid = $userId;
                } else {

                    $parentid = $parentusercheck->parent_company;
                }


                $userids = DB::table('users')
                             ->where('parent_company', $parentid)->pluck('id')->toArray();

                array_push($userids, $parentid);

                if (in_array(@$boat->user_id, $userids)) {
                    $route = url("product-orders/$request->order_id/edit");

                    $htmlboat = 'Received Report not filed.<br /> <a class="btn btn-primary green-btn" href="' . $route . '">Go to Received Report</a>';

                    return response()->json($htmlboat);
                } else {

                    $htmlboat = 'We cannot find this boat on your account, please contact the Support Team <a href="mailto:support@tojero.com">support@tojero.com</a> for more information on this.';

                    return response()->json($htmlboat);

                }
            } else {

                $return = 1;

                return response()->json($return);
            }

        }

    }

    public function GetAttachmentsGrid(Request $request)
    {
        $input = $request->all();


        $warrantyorder = DB::table('warranty')
                           ->where('id', $input[ 'order_id' ])
                           ->first();
        $warranty_status = $warrantyorder->status;
        $images = DB::table('warranty_attachments')
                    ->where('warranty_id', $input[ 'order_id' ])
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

         //   $pdflink = "<a href='$thumbnail->filename' target='_blank'>$pdfimage</a>";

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

            $html .= '<div class="col-md-2 datetime" id="grid_' . $key . '" data-datetime="' . $thumbnail->updated_at . '">' . $pdflink . '<br />';
            if ($warranty_status == "New (HOLD)") {
                $html .= '<a title="Delete" href="javascript:;"
                                                   onclick="return  deleteAttachmentRow($(this), ' . $key . ', ' . $count . ')"
                                                   id="attachment-delete"><span style="color: #d52a1a">Delete</span>
                                                </a>';
            }

            $html .= '<small style="font-size:70%;margin-left: 110px;">' . date('Y-m-d',
                    strtotime($thumbnail->updated_at)) . ' </small>';

            $html .= '<a  title="Edit" href="javascript:;"
                                                   id="edit_attachment" data-id="' . $key . '"><span style="color: #1a4d80 !important">Edit</span></a><br /><span class="descgrid" title="' . @$thumbnail->description . '" id="imagedesc_' . $key . '">' . @$thumbnail->description . '</span></div>';
            // $html .= '<div class="col"> col ' . $i . '</div>';

            if ($i % $totalItemPerLine == ($totalItemPerLine - 1)) {
                // $html .= '</div>'; // CLOSE ROW
            }

            $count++;
            $i++;
        }
        $html .= '<div class="clear"></div>';

        return response()->json($html);


    }


}
