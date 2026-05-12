<?php

namespace App\Http\Controllers\CRM;

use App\Http\Controllers\Controller;
use App\Models\Country;
use App\Models\Customer;
use App\Models\FormTextContent;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Modules\BoatModule\Entities\BoatModels;
use Modules\BoatModule\Entities\BoatModule;
use Modules\BoatModule\Entities\BoatYears;
use DataTables;
use App\Models\OrderLogActivity;
use Psr\Log\NullLogger;
use Spatie\Permission\Models\Role;

class CrmProspect extends Controller
{


    function __construct()
    {
        $this->middleware('permission:crm-customer-list', ['only' => ['index','EditCRMFrom','EditCustomProspect']]);

        $this->middleware('permission:crm-customer-create', ['only' => ['create']]);
        //$this->middleware('permission:crm-customer-edit|crm-dealer-edit', ['only' => ['edit', 'store', 'update', 'DeleteCustomer']]);
        //$this->middleware('permission:crm-customer-delete', ['only' => ['DeleteCustomer']]);
        $this->middleware('permission:crm-customer-transfer', ['only' => ['TransfertoCustomer']]);

        $this->middleware('permission:crm-dealer-list', ['only' => ['Dealerindex']]);


    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {

        $hidden_columns = DB::table('column_hidden')
                            ->select('column_selected')
                            ->where('user_id', Auth::id())
                            ->where('type', 'crm')
                            ->get()->first();
        $hidden_column = ($hidden_columns != "") ? $hidden_columns->column_selected : "";
        $add_column = array(5, 6, 7, 8, 9, 10, 13, 14, 16, 17, 18, 19, 21, 22, 23, 24, 25);
        if ($hidden_column != "") {

            $hidden_column = $hidden_column;

        } else {


            $add_column = implode(",", $add_column);
            $hidden_column = $add_column;
        }

        $target = DB::table('column_dashboard')->select('id', 'user_id', 'data')->where('user_id',
            Auth::id())->where('type', 'customer')->first();

        if (isset($target) && !empty($target)) {

            $columnwidth = $target->data;

            /*$columnwidth = [];
            foreach ($encode as $select) {
                $columnwidth[] = [
                    'targets' => $select->targets,
                    'width'   => $select->width,
                ];
            }*/


        } else {
            $columnwidth = [];
        }

        $filterprices = DB::table('boat_order')
                          ->select(\DB::raw('MIN(market_price) AS fromprice, MAX(market_price) AS toprice'))
                          ->get()->toArray();

        $prospectstatus = array(

            'New'                  => 'New',
            'Window Shopping'      => 'Window Shopping',
            'Needs Touches'        => 'Needs Touches',
            'Ready To Buy'         => 'Ready To Buy',
            'Buying'               => 'Buying',
            'Bought Another Brand' => 'Bought Another Brand',
        );
        $purchasetime = array(

            'As soon as possible' => 'As soon as possible',
            '1-3 months'          => '1-3 months',
            '3 - 6 months'        => '3 - 6 months',
            '6 -12 months'        => '6 -12 months',
        );

        $boats = BoatModule::get(["name", "id"]);
        $modelss = BoatModels::get(["name", "id", "boat_id"])->groupby('name');
        $models = [];
        foreach ($modelss as $mod) {
            if ($mod[ 0 ]->boat_id == 6) {
                $models[] = explode(" ", $mod[ 0 ]->name)[ 0 ];
            } else {
                $models[] = $mod[ 0 ]->name;
            }
        }
        $models = array_unique($models);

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


        return view('crm.index',
            compact('hidden_column', 'columnwidth', 'filterprices', 'purchasetime', 'prospectstatus', 'boats', 'models',
                'dealers'));
    }

    public function Dealerindex()
    {

        $hidden_columns = DB::table('column_hidden')
                            ->select('column_selected')
                            ->where('user_id', Auth::id())
                            ->where('type', 'crm')
                            ->get()->first();
        $hidden_column = ($hidden_columns != "") ? $hidden_columns->column_selected : "";
        $add_column = array(5, 6, 7, 8, 9, 10, 13, 14, 16, 17, 18, 19, 21, 22, 23, 24, 25);
        if ($hidden_column != "") {

            $hidden_column = $hidden_column;

        } else {


            $add_column = implode(",", $add_column);
            $hidden_column = $add_column;
        }

        $target = DB::table('column_dashboard')->select('id', 'user_id', 'data')->where('user_id',
            Auth::id())->where('type', 'customer')->first();

        if (isset($target) && !empty($target)) {

            $columnwidth = $target->data;

            /*$columnwidth = [];
            foreach ($encode as $select) {
                $columnwidth[] = [
                    'targets' => $select->targets,
                    'width'   => $select->width,
                ];
            }*/


        } else {
            $columnwidth = [];
        }

        $filterprices = DB::table('boat_order')
                          ->select(\DB::raw('MIN(market_price) AS fromprice, MAX(market_price) AS toprice'))
                          ->get()->toArray();

        $prospectstatus = array(

            'New'                  => 'New',
            'Window Shopping'      => 'Window Shopping',
            'Needs Touches'        => 'Needs Touches',
            'Ready To Buy'         => 'Ready To Buy',
            'Buying'               => 'Buying',
            'Bought Another Brand' => 'Bought Another Brand',
        );
        $purchasetime = array(

            'As soon as possible' => 'As soon as possible',
            '1-3 months'          => '1-3 months',
            '3 - 6 months'        => '3 - 6 months',
            '6 -12 months'        => '6 -12 months',
        );

        $user = Auth::user();
        $userboats = json_decode($user->boats ?? '[]', true); // null-safe and ensures it's an array

// 1. Boats
        $boats = BoatModule::whereIn('id', $userboats)->get(['name', 'id']);
        $modelss = BoatModels::get(["name", "id", "boat_id"])->groupby('name');
        $models = [];
        foreach ($modelss as $mod) {
            if ($mod[ 0 ]->boat_id == 6) {
                $models[] = explode(" ", $mod[ 0 ]->name)[ 0 ];
            } else {
                $models[] = $mod[ 0 ]->name;
            }
        }
        $models = array_unique($models);

        $dealers = User::whereHas("roles", function ($q) {
            $q->where("name", "Dealer");
        })->get();

        return view('crm.dealerhome',
            compact('hidden_column', 'columnwidth', 'filterprices', 'purchasetime', 'prospectstatus', 'boats', 'models',
                'dealers'));
    }


    public function Customindex()
    {


        $filterprices = DB::table('boat_order')
                          ->select(\DB::raw('MIN(market_price) AS fromprice, MAX(market_price) AS toprice'))
                          ->get()->toArray();


        $purchasetime = array(

            'As soon as possible' => 'As soon as possible',
            '1-3 months'          => '1-3 months',
            '3 - 6 months'        => '3 - 6 months',
            '6 -12 months'        => '6 -12 months',
        );

        $boats = BoatModule::get(["name", "id"]);
        $models = BoatModels::groupBy('name')->get(["name", "id"]);
        $data = DB::table('crm_customprospects')//->where('movedtocrm', 0)
                                                ->where('delete_status', 0)->get();

        /*foreach ($data as $d){

            $p = json_decode($d->purchase_time);
           //print_r($p); die;
            $purchase_time = @$p[ 0 ];
            $nextapproachdate = '';
            if ($purchase_time != "") {
                if ($purchase_time == "As soon as possible") {
                    $date = strtotime("+7 day");
                    $nextapp = date('Y-m-d', $date);
                    $nextapproachdate = $nextapp;
                } elseif ($purchase_time == "1-3 months") {
                    $date = strtotime("+45 days");
                    $nextapp = date('Y-m-d', $date);
                    $nextapproachdate = $nextapp;

                } elseif ($purchase_time == "3 - 6 months") {
                    $date = strtotime("+135 days");
                    $nextapp = date('Y-m-d', $date);
                    $nextapproachdate = $nextapp;
                } elseif ($purchase_time == "6 -12 months") {
                    $date = strtotime("+9 months");
                    $nextapp = date('Y-m-d', $date);
                    $nextapproachdate = $nextapp;
                }
                DB::update('update crm_customprospects set nextapproachdate=?,updated_at=? where id = ?',
                    [

                        $nextapproachdate,
                        Carbon::now(),
                        $d->id
                    ]);

echo $nextapproachdate."<br />";
            }
        }*/

        return view('crm.customhome', compact('filterprices', 'purchasetime', 'boats', 'models', 'data'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $countries = Country::get(["name", "id"]);
        $assigned_dealers = DB::table('users_dealer_mapping')->select('*')->where('user_id', '=', Auth::id())->first();
        $dealer_list = json_decode(@$assigned_dealers->dealers);

        if (Auth::user()->hasRole('SuperAdmin') || Auth::user()->hasRole('master')) {

            $dealers = User::whereHas("roles", function ($q) {
                $q->where("name", "Dealer");
            })->get();
        } else {

            $dealers = User::whereHas("roles", function ($q) {
                $q->where("name", "Dealer");
            })->wherein('id', $dealer_list)->get();
        }

        $statustype = array(
            'NULL'        => null,
            'Active'      => 'Active',
            'Inactive'    => 'Inactive',
            'Bought New'  => 'Bought New',
            'Bought Used' => 'Bought Used'
        );
        $boattype = array(
            'Wake'    => 'Wake',
            'Pontoon' => 'Pontoon',
            'Ski'     => 'Ski',
            'Surf'    => 'Surf',
            'Fish'    => 'Fish',
            'Cruise'  => 'Cruise'
        );

        $purchasetime = array(
            'NULL'                => null,
            'As soon as possible' => 'As soon as possible',
            '1-3 months'          => '1-3 months',
            '3 - 6 months'        => '3 - 6 months',
            '6 -12 months'        => '6 -12 months',
        );

        $prospectstatus = array(
            'NULL'                 => null,
            'New'                  => 'New',
            'Window Shopping'      => 'Window Shopping',
            'Needs Touches'        => 'Needs Touches',
            'Ready To Buy'         => 'Ready To Buy',
            'Buying'               => 'Buying',
            'Bought Another Brand' => 'Bought Another Brand',
        );

        $boats = BoatModule::get(["name", "id"]);
        $modelss = BoatModels::get(["name", "id", "boat_id"])->groupby('name');
        $models = [];
        foreach ($modelss as $mod) {
            if ($mod[ 0 ]->boat_id == 6) {
                $models[] = explode(" ", $mod[ 0 ]->name)[ 0 ];
            } else {
                $models[] = $mod[ 0 ]->name;
            }
        }
        $models = array_unique($models);
        $usearray = array('Wake', 'Ski', 'Surf', 'Tube', 'Cruise', 'Foot', 'Knee');
        $waterway = array('Lake', 'River', 'Harbor', 'Dam', 'Other');
        $watertype = array('Salt', 'Fresh', 'Brackish');

        $formContents = FormTextContent::all()->where('form_name','crmform')->pluck('content', 'key');

        return view('crm.create',
            compact('countries', 'dealers', 'statustype', 'boattype', 'purchasetime', 'prospectstatus', 'boats',
                'usearray', 'waterway', 'watertype','formContents'));
    }

    public function CreateProspect()
    {
        $countries = Country::get(["name", "id"]);
        $dealers = User::whereHas("roles", function ($q) {
            $q->where("name", "Dealer");
        })->get();

        $statustype = array(
            'NULL'        => null,
            'Active'      => 'Active',
            'Inactive'    => 'Inactive',
            'Bought New'  => 'Bought New',
            'Bought Used' => 'Bought Used'
        );
        $boattype = array(
            'Wake'    => 'Wake',
            'Pontoon' => 'Pontoon',
            'Ski'     => 'Ski',
            'Surf'    => 'Surf',
            'Fish'    => 'Fish',
            'Cruise'  => 'Cruise'
        );

        $purchasetime = array(
            'NULL'                => null,
            'As soon as possible' => 'As soon as possible',
            '1-3 months'          => '1-3 months',
            '3 - 6 months'        => '3 - 6 months',
            '6 -12 months'        => '6 -12 months',
        );

        $prospectstatus = array(
            'NULL'                 => null,
            'New'                  => 'New',
            'Window Shopping'      => 'Window Shopping',
            'Needs Touches'        => 'Needs Touches',
            'Ready To Buy'         => 'Ready To Buy',
            'Buying'               => 'Buying',
            'Bought Another Brand' => 'Bought Another Brand',
        );

        $boats = BoatModule::get(["name", "id"]);
        $modelss = BoatModels::get(["name", "id", "boat_id"])->groupby('name');
        $models = [];
        foreach ($modelss as $mod) {
            if ($mod[ 0 ]->boat_id == 6) {
                $models[] = explode(" ", $mod[ 0 ]->name)[ 0 ];
            } else {
                $models[] = $mod[ 0 ]->name;
            }
        }
        $models = array_unique($models);
        $usearray = array('Wake', 'Ski', 'Surf', 'Tube', 'Cruise', 'Foot', 'Knee');
        $waterway = array('Lake', 'River', 'Harbor', 'Dam', 'Other');
        $watertype = array('Salt', 'Fresh', 'Brackish');

        return view('crm.createprospect',
            compact('countries', 'dealers', 'statustype', 'boattype', 'purchasetime', 'prospectstatus', 'boats',
                'models', 'usearray', 'waterway', 'watertype'));
    }


    public function CreateCustomProspect()
    {
        $countries = Country::get(["name", "id"]);
        $dealers = User::whereHas("roles", function ($q) {
            $q->where("name", "Dealer");
        })->get();

        $statustype = array(
            'NULL'        => null,
            'Active'      => 'Active',
            'Inactive'    => 'Inactive',
            'Bought New'  => 'Bought New',
            'Bought Used' => 'Bought Used'
        );
        $boattype = array(
            'Wake'    => 'Wake',
            'Pontoon' => 'Pontoon',
            'Ski'     => 'Ski',
            'Surf'    => 'Surf',
            'Fish'    => 'Fish',
            'Cruise'  => 'Cruise'
        );

        $purchasetime = array(
            'NULL'                => null,
            'As soon as possible' => 'As soon as possible',
            '1-3 months'          => '1-3 months',
            '3 - 6 months'        => '3 - 6 months',
            '6 -12 months'        => '6 -12 months',
        );

        $prospectstatus = array(
            'NULL'                 => null,
            'New'                  => 'New',
            'Window Shopping'      => 'Window Shopping',
            'Needs Touches'        => 'Needs Touches',
            'Ready To Buy'         => 'Ready To Buy',
            'Buying'               => 'Buying',
            'Bought Another Brand' => 'Bought Another Brand',
        );

        $boats = BoatModule::get(["name", "id"]);
        $modelss = BoatModels::get(["name", "id", "boat_id"])->groupby('name');
        $models = [];
        foreach ($modelss as $mod) {
            if ($mod[ 0 ]->boat_id == 6) {
                $models[] = explode(" ", $mod[ 0 ]->name)[ 0 ];
            } else {
                $models[] = $mod[ 0 ]->name;
            }
        }
        $models = array_unique($models);
        $usearray = array('Wake', 'Ski', 'Surf', 'Tube', 'Cruise', 'Foot', 'Knee');
        $waterway = array('Lake', 'River', 'Harbor', 'Dam', 'Other');
        $watertype = array('Salt', 'Fresh', 'Brackish');

        return view('crm.createcustomprospect',
            compact('countries', 'dealers', 'statustype', 'boattype', 'purchasetime', 'prospectstatus', 'boats',
                'models', 'usearray', 'waterway', 'watertype'));
    }


    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $this->validate($request, [

            'firstname' => 'required',
            // 'price_from' => 'min:1',
            //  'price_to'   => 'gt:price_from',
            'cellphone' => 'required',
        ], [
                //     'price_from.min' => 'Budget Range Start must be at least :min.',
                //       'price_to.gt'    => 'Budget Range End should be greater than Budget Range Start.'
            ]

        );



        $tier_id = \Illuminate\Support\Facades\Session::get('tier_id');
        $tiers = DB::connection('master')->table('tiers')->where('id', $tier_id)->get()->first();
            $max_crm = $tiers->max_crm;
        $organizationkey = Session::get('organization_key');
            $crm_count = Customer::where(["in_crm"=>1,'delete_status' => 0])->get()->count();
            if ($crm_count >= $max_crm && $max_crm > 0) {
                return redirect('/prospect')->with('error', 'Max Crm Prospect Count Exceeded.');
            }


        $input = $request->all();
        $input[ 'cust_type' ] = "New";
        $input[ 'in_crm' ] = 1;
        $input[ 'brand_name' ] = json_encode(@$input[ 'brand_name' ]);
        $input[ 'model_name' ] = json_encode(@$input[ 'model_name' ]);
        $input[ 'use' ] = json_encode(@$input[ 'use' ]);
        $input[ 'userornew' ] = json_encode(@$input[ 'userornew' ]);
        $input[ 'warranty_type' ] = json_encode(@$input[ 'warranty_type' ]);
        $input[ 'water_type' ] = json_encode(@$input[ 'water_type' ]);
        $purchase_time = @$input[ 'purchase_time' ][ 0 ];
        if ($purchase_time != "") {
            if ($purchase_time == "As soon as possible") {
                $date = strtotime("+7 day");
                $nextapp = date('Y-m-d', $date);
                $input[ 'nextapproachdate' ] = $nextapp;
            } elseif ($purchase_time == "1-3 months") {
                $date = strtotime("+45 days");
                $nextapp = date('Y-m-d', $date);
                $input[ 'nextapproachdate' ] = $nextapp;

            } elseif ($purchase_time == "3 - 6 months") {
                $date = strtotime("+135 days");
                $nextapp = date('Y-m-d', $date);
                $input[ 'nextapproachdate' ] = $nextapp;
            } elseif ($purchase_time == "6 -12 months") {
                $date = strtotime("+9 months");
                $nextapp = date('Y-m-d', $date);
                $input[ 'nextapproachdate' ] = $nextapp;
            }

        }
        $input[ 'purchase_time' ] = json_encode(@$input[ 'purchase_time' ]);
        $input[ 'recommendboat' ] = json_encode(@$input[ 'recommendboat' ]);
        $price_range = explode(',', $_POST[ 'price_range' ]);
        $input[ 'price_from' ] = $price_range[ 0 ];
        $input[ 'price_to' ] = $price_range[ 1 ];


        $customerid = Customer::create($input)->id;
        $name = Auth::user()->name;
        $log = $name . " added new Customer " . $request->input('firstname') . " " . $request->input('email');
        \LogActivity::addToLog($log, $type = 'customer-' . $customerid);


        if ($input[ 'redirect' ] == 'on') {
            return redirect()->route('prospect.index')
                             ->with('success', 'Customer Created successfully.');
        } elseif ($input[ 'redirect' ] == 'off') {
            return redirect()->route('prospect.create')->with('success', 'Customer Created successfully.');
        }

        return redirect()->route('prospect.index')
                         ->with('success', 'Customer Created successfully.');
    }

    public function StoreProspect(Request $request)
    {
        $this->validate($request, [

            'firstname' => 'required',
            // 'price_from' => 'min:1',
            //  'price_to'   => 'gt:price_from',
            'cellphone' => 'required',
        ], [
                'price_from.min' => 'Budget Range Start must be at least :min.',
                'price_to.gt'    => 'Budget Range End should be greater than Budget Range Start.'
            ]

        );
        $tier_id = \Illuminate\Support\Facades\Session::get('tier_id');
        $tiers = DB::connection('master')->table('tiers')->where('id', $tier_id)->get()->first();
        $max_crm = $tiers->max_crm;
        $crm_count = Customer::where(["in_crm"=>1,'delete_status' => 0])->get()->count();
        $organizationkey = Session::get('organization_key');
        if ($crm_count >= $max_crm && $max_crm > 0) {
            return redirect('/prospect/home')->with('error', 'Max Crm Prospect Count Exceeded.');
        }
        $input = $request->all();
        $input[ 'cust_type' ] = "New";
        $input[ 'in_crm' ] = 1;
        $input[ 'dealer' ] = Auth::id();
        $input[ 'brand_name' ] = json_encode(@$input[ 'brand_name' ]);
        $input[ 'model_name' ] = json_encode(@$input[ 'model_name' ]);
        $input[ 'use' ] = json_encode(@$input[ 'use' ]);
        $input[ 'userornew' ] = json_encode(@$input[ 'userornew' ]);
        $input[ 'warranty_type' ] = json_encode(@$input[ 'warranty_type' ]);
        $input[ 'water_type' ] = json_encode(@$input[ 'water_type' ]);
        $purchase_time = @$input[ 'purchase_time' ][ 0 ];
        if ($purchase_time != "") {
            if ($purchase_time == "As soon as possible") {
                $date = strtotime("+7 day");
                $nextapp = date('Y-m-d', $date);
                $input[ 'nextapproachdate' ] = $nextapp;
            } elseif ($purchase_time == "1-3 months") {
                $date = strtotime("+45 days");
                $nextapp = date('Y-m-d', $date);
                $input[ 'nextapproachdate' ] = $nextapp;

            } elseif ($purchase_time == "3 - 6 months") {
                $date = strtotime("+135 days");
                $nextapp = date('Y-m-d', $date);
                $input[ 'nextapproachdate' ] = $nextapp;
            } elseif ($purchase_time == "6 -12 months") {
                $date = strtotime("+9 months");
                $nextapp = date('Y-m-d', $date);
                $input[ 'nextapproachdate' ] = $nextapp;
            }

        }
        $input[ 'purchase_time' ] = json_encode(@$input[ 'purchase_time' ]);
        $input[ 'recommendboat' ] = json_encode(@$input[ 'recommendboat' ]);
        $price_range = explode(',', $_POST[ 'price_range' ]);
        $input[ 'price_from' ] = $price_range[ 0 ];
        $input[ 'price_to' ] = $price_range[ 1 ];

        $customerid = Customer::create($input)->id;
        $name = Auth::user()->name;
        $log = $name . " added new Customer " . $request->input('firstname') . " " . $request->input('email');
        \LogActivity::addToLog($log, $type = 'customer-' . $customerid);


        if ($input[ 'redirect' ] == 'on') {
            return redirect()->route('prospect.home')
                             ->with('success', 'Customer Created successfully.');
        } elseif ($input[ 'redirect' ] == 'off') {
            return redirect()->route('prospect.createprospect')->with('success', 'Customer Created successfully.');
        }

        return redirect()->route('prospect.home')
                         ->with('success', 'Customer Created successfully.');
    }

    public function StoreCustomProspect(Request $request)
    {
        // ✅ VALIDATION
        $request->validate([
            'firstname'         => 'required|string|max:255',
            'cellphone'         => 'required|string|max:20',

        ]);



        // ✅ CRM LIMIT CHECK
        $tierId = session('tier_id');
        $tier   = DB::connection('master')->table('tiers')->find($tierId);

        if ($tier && $tier->max_leads > 0) {
            $crmCount = DB::table('crm_customprospects')
                ->where('movedtocrm', 0)
                ->where('delete_status', 0)
                ->count();

            if ($crmCount >= $tier->max_leads) {
                return back()->with('error', 'Max CRM Lead Count Exceeded.');
            }
        }

        // ✅ PRICE RANGE
        [$price_from, $price_to] = array_pad(
            explode(',', (string) $request->price_range),
            2,
            null
        );

        // ✅ PURCHASE TIME → NEXT APPROACH DATE
        $nextapproachdate = null;
        $purchaseTimes = $request->purchase_time ?? [];

        if (!empty($purchaseTimes)) {
            $nextapproachdate = match ($purchaseTimes[0]) {
                'As soon as possible' => now()->addDays(7),
                '1-3 months'          => now()->addDays(45),
                '3 - 6 months'        => now()->addDays(135),
                '6 -12 months'        => now()->addMonths(9),
                default               => null,
            };
        }

        // ✅ DATA PREP (FULL & CORRECT)
        $data = [
            // Personal
            'firstname'        => $request->firstname,
            'lastname'         => $request->lastname,
            'cellphone'        => $request->cellphone,
            'email'            => $request->email,
            'city'             => $request->city,
            'state'            => $request->state,
            'zip'              => $request->zip,
            'companyname'      => $request->companyname,

            // Looking for boat
            'userornew'        => json_encode($request->userornew),
            'brand_name'       => json_encode($request->brand_name),
            'model_name'       => json_encode($request->model_name),
            'use'              => json_encode($request->use),
            'size'             => $request->size,
            'boat_location'    => $request->boat_location,
            'passenger_number' => $request->passenger_number,
            'non_negotiable'   => $request->non_negotiable,

            // Water / Warranty
            'warranty_type'    => json_encode($request->warranty_type),
            'water_type'       => json_encode($request->water_type),

            // Purchase
            'purchase_time'    => json_encode($request->purchase_time),
            'price_from'       => $price_from,
            'price_to'         => $price_to,
            'recommendboat'    => json_encode($request->recommendboat),

            // ✅ CURRENT BOAT (FIXED)
            'oldbrand'        => $request->oldbrand,
            'oldmodel' => $request->oldmodel,
            'oldcolor'     => $request->oldcolor,
            'boatvalue'           => $request->boatvalue,
            'newbuyboat'          => $request->newbuyboat,

            // Comments
            'comments'         => $request->comments,

            // Follow-up
            'nextapproachdate' => $nextapproachdate,

            // Timestamps
            'created_at'       => now(),
            'updated_at'       => now(),
        ];

        // ✅ INSERT
        $customerId = DB::table('crm_customprospects')->insertGetId($data);

        // ✅ LOG
        \LogActivity::addToLog(
            auth()->user()->name . " added new Prospect {$request->firstname} {$request->email}",
            'customcustomer-' . $customerId
        );

        return redirect()
            ->route('prospect.customprospect')
            ->with('success', 'Lead Created successfully.');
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
        $customer = Customer::find($id);

        $assigned_dealers = DB::table('users_dealer_mapping')->select('*')->where('user_id', '=', Auth::id())->first();
        $dealer_list = json_decode(@$assigned_dealers->dealers);
        if ($dealer_list) {

        } else {
            $dealer_list = array();
        }

        if (Auth::user()->hasRole('SuperAdmin') || Auth::user()->hasRole('master')) {
            $dealers = User::whereHas("roles", function ($q) {
                $q->where("name", "Dealer");
            })->where('parent_company', 0)->get();

            //DO Nothing
        } else {

            if(isset($dealer_list) &&  is_array($dealer_list) && in_array($customer->dealer, $dealer_list)) {

                $dealers = User::whereHas("roles", function ($q) {
                    $q->where("name", "Dealer");
                })->where('parent_company', 0)->wherein('id', $dealer_list)->get();
            }else{
                abort(403);
            }
        }


        $notes = DB::table('customer_notes')->select('customer_notes.*', 'users.name')->join('users',
            'customer_notes.created_from', '=', 'users.id')
                   ->where('customer_notes.customer_id', $id)->get()->toArray();

        $customerlogs1 = DB::table('order_log_activities')
                           ->select('id', 'subject', 'url', 'method', 'ip', 'agent', 'user_id', 'order_id', 'dc_id',
                               'type', 'updated_at', 'created_at')->where('type', 'customer-' . $id)->get()->toArray();

        $customerlogs2 = DB::table('log_activities')
                           ->select('id', 'subject', 'url', 'method', 'ip', 'agent', 'user_id',
                               'type', 'updated_at', 'created_at')->where('type', 'customer-' . $id)->get()->toArray();

        $customer_logs = array_merge(@$customerlogs1, @$customerlogs2);

        $key_values = array_column($customer_logs, 'updated_at');
        array_multisort($key_values, SORT_ASC, $customer_logs);

        $purchasetime = array(

            'As soon as possible' => 'As soon as possible',
            '1-3 months'          => '1-3 months',
            '3 - 6 months'        => '3 - 6 months',
            '6 -12 months'        => '6 -12 months',
        );

        $prospectstatus = array(
            'NULL'                 => null,
            'New'                  => 'New',
            'Window Shopping'      => 'Window Shopping',
            'Needs Touches'        => 'Needs Touches',
            'Ready To Buy'         => 'Ready To Buy',
            'Buying'               => 'Buying',
            'Bought Another Brand' => 'Bought Another Brand',
        );
        $boats = BoatModule::get(["name", "id"]);
        $modelss = BoatModels::get(["name", "id", "boat_id"])->groupby('name');
        $models = [];
        foreach ($modelss as $mod) {
            if ($mod[ 0 ]->boat_id == 6) {
                $models[] = explode(" ", $mod[ 0 ]->name)[ 0 ];
            } else {
                $models[] = $mod[ 0 ]->name;
            }
        }
        $models = array_unique($models);

        $attachments = DB::table('customer_attachments')->select('customer_attachments.*',
            'users.name')->join('users', 'customer_attachments.created_by', '=', 'users.id')
                         ->where('customer_id', $customer->id)
                         ->get()->toArray();
        $usearray = array('Wake', 'Ski', 'Surf', 'Tube', 'Cruise', 'Foot', 'Knee');
        $waterway = array('Lake', 'River', 'Harbor', 'Dam', 'Other');
        $watertype = array('Salt', 'Fresh', 'Brackish');

        $formContents = FormTextContent::all()->where('form_name','crmform')->pluck('content', 'key');

        return view('crm.edit',
            compact('customer', 'notes', 'customer_logs', 'purchasetime', 'prospectstatus', 'dealers', 'boats',
                'models', 'attachments', 'usearray', 'waterway', 'watertype','formContents'));
    }

    public function EditCustomProspect($id)
    {

        $boats = BoatModule::get(["name", "id"]);
        $modelss = BoatModels::get(["name", "id", "boat_id"])->groupby('name');
        $models = [];
        foreach ($modelss as $mod) {
            if ($mod[ 0 ]->boat_id == 6) {
                $models[] = explode(" ", $mod[ 0 ]->name)[ 0 ];
            } else {
                $models[] = $mod[ 0 ]->name;
            }
        }
        $models = array_unique($models);

        $data = DB::table('crm_customprospects')->select('crm_customprospects.*')
                  ->where('id', $id)
                  ->get()->toArray();
        //   print_r($data); die;

        $usearray = array('Wake', 'Ski', 'Surf', 'Tube', 'Cruise', 'Foot', 'Knee');
        $waterway = array('Lake', 'River', 'Harbor', 'Dam', 'Other');
        $watertype = array('Salt', 'Fresh', 'Brackish');
        $purchasetime = array(
            'As soon as possible' => 'As soon as possible',
            '1-3 months'          => '1-3 months',
            '3 - 6 months'        => '3 - 6 months',
            '6 -12 months'        => '6 -12 months',
        );

        $notes = DB::table('customcustomer_notes')->select('customcustomer_notes.*', 'users.name')->join('users',
            'customcustomer_notes.created_from', '=', 'users.id')->where('customcustomer_notes.customer_id',
            $id)->get()->toArray();

        $customerlogs1 = DB::table('order_log_activities')
                           ->select('id', 'subject', 'url', 'method', 'ip', 'agent', 'user_id', 'order_id', 'dc_id',
                               'type', 'updated_at', 'created_at')->where('type',
                'customcustomer-' . $id)->get()->toArray();

        $customerlogs2 = DB::table('log_activities')
                           ->select('id', 'subject', 'url', 'method', 'ip', 'agent', 'user_id',
                               'type', 'updated_at', 'created_at')->where('type', '=',
                'customcustomer-' . $id)->get()->toArray();

        $customer_logs = array_merge(@$customerlogs1, @$customerlogs2);

        $key_values = array_column($customer_logs, 'updated_at');
        array_multisort($key_values, SORT_ASC, $customer_logs);

        return view('crm.editcustomprospect',
            compact('data', 'boats', 'models', 'usearray', 'waterway', 'watertype', 'purchasetime', 'notes',
                'customer_logs'));
    }

    public function EditCRMFrom()
    {

        $formContents = FormTextContent::all()->where('form_name','crmform')->pluck('content', 'key');


        return view('crm.editcrmprospectform', compact('formContents'));
    }

    public function editprospect($id)
    {
        $customer = Customer::find($id);


        $dealer_id = Auth::id();
        $parentusercheck = User::find($dealer_id);

        if ($parentusercheck->parent_company == 0) {

            $parentid = $dealer_id;
        } else {

            $parentid = $parentusercheck->parent_company;
        }


        $userids = DB::table('users')
                     ->where('parent_company', $parentid)->pluck('id')->toArray();

        array_push($userids, $parentid);
        $check = DB::table('customers')->select('id', 'dealer')
                   ->where('id', $id)
                   ->whereIn('dealer', $userids)
                   ->where('delete_status', 0)
                   ->first();
        if ($check == null) {
            abort(403);
        }

        $dealers = User::whereHas("roles", function ($q) {
            $q->where("name", "Dealer");
        })->where('parent_company', 0)->get();
        $notes = DB::table('customer_notes')->select('customer_notes.*', 'users.name')->join('users',
            'customer_notes.created_from', '=', 'users.id')
                   ->where('customer_notes.customer_id', $id)->get()->toArray();

        $customerlogs1 = DB::table('order_log_activities')
                           ->select('id', 'subject', 'url', 'method', 'ip', 'agent', 'user_id', 'order_id', 'dc_id',
                               'type', 'updated_at', 'created_at')->where('type', 'customer-' . $id)->get()->toArray();

        $customerlogs2 = DB::table('log_activities')
                           ->select('id', 'subject', 'url', 'method', 'ip', 'agent', 'user_id',
                               'type', 'updated_at', 'created_at')->where('type', 'customer-' . $id)->get()->toArray();

        $customer_logs = array_merge(@$customerlogs1, @$customerlogs2);

        $key_values = array_column($customer_logs, 'updated_at');
        array_multisort($key_values, SORT_ASC, $customer_logs);

        $purchasetime = array(
            'NULL'                => null,
            'As soon as possible' => 'As soon as possible',
            '1-3 months'          => '1-3 months',
            '3 - 6 months'        => '3 - 6 months',
            '6 -12 months'        => '6 -12 months',
        );

        $prospectstatus = array(
            'NULL'                 => null,
            'New'                  => 'New',
            'Window Shopping'      => 'Window Shopping',
            'Needs Touches'        => 'Needs Touches',
            'Ready To Buy'         => 'Ready To Buy',
            'Buying'               => 'Buying',
            'Bought Another Brand' => 'Bought Another Brand',
        );
        $boats = BoatModule::get(["name", "id"]);
        $modelss = BoatModels::get(["name", "id", "boat_id"])->groupby('name');
        $models = [];
        foreach ($modelss as $mod) {
            if ($mod[ 0 ]->boat_id == 6) {
                $models[] = explode(" ", $mod[ 0 ]->name)[ 0 ];
            } else {
                $models[] = $mod[ 0 ]->name;
            }
        }
        $models = array_unique($models);

        $attachments = DB::table('customer_attachments')->select('customer_attachments.*',
            'users.name')->join('users', 'customer_attachments.created_by', '=', 'users.id')
                         ->where('customer_id', $customer->id)
                         ->get()->toArray();

        $usearray = array('Wake', 'Ski', 'Surf', 'Tube', 'Cruise', 'Foot', 'Knee');
        $waterway = array('Lake', 'River', 'Harbor', 'Dam', 'Other');
        $watertype = array('Salt', 'Fresh', 'Brackish');

        return view('crm.editprospect',
            compact('customer', 'notes', 'customer_logs', 'purchasetime', 'prospectstatus', 'dealers', 'boats',
                'models', 'attachments', 'usearray', 'waterway', 'watertype'));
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
        $this->validate($request, [

                'firstname' => 'required',
                'cellphone' => 'required',
            ]
            , [
                //  'price_from.min' => 'Budget Range Start must be at least :min.',
                //'price_to.gt'    => 'Budget Range End should be greater than Budget Range Start.'
            ]
        );
        $input = $request->all();
        $purchase_time = @$input[ 'purchase_time' ][ 0 ];

        $customer = Customer::find($id);
        /*        if ($purchase_time != "") {
                    if ($purchase_time == "As soon as possible") {

                        $nextapp = date('Y-m-d', strtotime("+7 day", strtotime($customer[ 'created_at' ])));
                        $input[ 'nextapproachdate' ] = $nextapp;
                    } elseif ($purchase_time == "1-3 months") {
                        $nextapp = date('Y-m-d', strtotime("+45 days", strtotime($customer[ 'created_at' ])));
                        $input[ 'nextapproachdate' ] = $nextapp;

                    } elseif ($purchase_time == "3 - 6 months") {
                        $nextapp = date('Y-m-d', strtotime("+135 days", strtotime($customer[ 'created_at' ])));
                        $input[ 'nextapproachdate' ] = $nextapp;
                    } elseif ($purchase_time == "6 -12 months") {
                        $nextapp = date('Y-m-d', strtotime("+9 months", strtotime($customer[ 'created_at' ])));
                        $input[ 'nextapproachdate' ] = $nextapp;
                    }

                }*/
        $input[ 'brand_name' ] = json_encode(@$input[ 'brand_name' ]);
        $input[ 'model_name' ] = json_encode(@$input[ 'model_name' ]);
        $input[ 'use' ] = json_encode(@$input[ 'use' ]);
        $input[ 'userornew' ] = json_encode(@$input[ 'userornew' ]);
        $input[ 'warranty_type' ] = json_encode(@$input[ 'warranty_type' ]);
        $input[ 'water_type' ] = json_encode(@$input[ 'water_type' ]);
        $input[ 'purchase_time' ] = json_encode(@$input[ 'purchase_time' ]);
        $input[ 'recommendboat' ] = json_encode(@$input[ 'recommendboat' ]);
        $price_range = explode(',', $_POST[ 'price_range' ]);
        $input[ 'price_from' ] = $price_range[ 0 ];
        $input[ 'price_to' ] = $price_range[ 1 ];


        $editfirstname = $input[ 'firstname' ] == $customer[ 'firstname' ] ? "" : " <br />Changed Name From " . $customer[ 'firstname' ] . " To " . $input[ 'firstname' ];


        $editcompanyname = $input[ 'companyname' ] == $customer[ 'companyname' ] ? "" : " <br />Changed Business nam From " . $customer[ 'companyname' ] . " To " . $input[ 'companyname' ];

        $editalt_firstname = $input[ 'alt_firstname' ] == $customer[ 'alt_firstname' ] ? "" : " <br />Changed Partner Name From " . $customer[ 'alt_firstname' ] . " To " . $input[ 'alt_firstname' ];


        $editstate = $input[ 'state' ] == $customer[ 'state' ] ? "" : " <br />Changed State From " . $customer[ 'state' ] . " To " . $input[ 'state' ];

        $editcity = $input[ 'city' ] == $customer[ 'city' ] ? "" : " <br />Changed Location (Town) From " . $customer[ 'city' ] . " To " . $input[ 'city' ];


        $editzip = $input[ 'zip' ] == $customer[ 'zip' ] ? "" : " <br />Changed Postal Code From " . $customer[ 'zip' ] . " To " . $input[ 'zip' ];


        $editcellphone = $input[ 'cellphone' ] == $customer[ 'cellphone' ] ? "" : " <br />Changed Cell Phone From " . $customer[ 'cellphone' ] . " To " . $input[ 'cellphone' ];

        $editemail = $input[ 'email' ] == $customer[ 'email' ] ? "" : " <br />Changed Email From " . $customer[ 'email' ] . " To " . $input[ 'email' ];


        $editpricefrom = $input[ 'price_from' ] == $customer[ 'price_from' ] ? "" : " <br />Changed Budget Range Start From " . $customer[ 'price_from' ] . " To " . $input[ 'price_from' ];

        $editpriceto = $input[ 'price_to' ] == $customer[ 'price_to' ] ? "" : " <br />Budget Range End " . $customer[ 'price_to' ] . " To " . $input[ 'price_to' ];

        if (@$input[ 'demo' ]) {
            $editdemo = $input[ 'demo' ] == $customer[ 'demo' ] ? "" : " <br />Changed Demo From " . $customer[ 'demo' ] . " To " . $input[ 'demo' ];
            $input[ 'demo' ] = 1;
        } else {

            $input[ 'demo' ] = 0;
            $editdemo = $input[ 'demo' ] == $customer[ 'demo' ] ? "" : " <br />Changed Demo From " . $customer[ 'demo' ] . " To " . $input[ 'demo' ];
        }

        $editemail = $input[ 'email' ] == $customer[ 'email' ] ? "" : " <br />Changed Email From " . $customer[ 'email' ] . " To " . $input[ 'email' ];

        $editkids = @$input[ 'kids' ] == $customer[ 'kids' ] ? "" : " <br />Changed Kids From " . $customer[ 'kids' ] . " To " . $input[ 'kids' ];

        $editanimals = @$input[ 'animals' ] == $customer[ 'animals' ] ? "" : " <br />Changed Animals From " . $customer[ 'animals' ] . " To " . $input[ 'animals' ];

        $edithistorylocation = @$input[ 'holiday_location' ] == $customer[ 'holiday_location' ] ? "" : " <br />Changed History Location From " . $customer[ 'holiday_location' ] . " To " . $input[ 'holiday_location' ];


        $editbrand = $input[ 'brand_name' ] == $customer[ 'brand_name' ] ? "" : " <br />Changed Brand From " . $customer[ 'brand_name' ] . " To " . $input[ 'brand_name' ];
        $editmodel = $input[ 'model_name' ] == $customer[ 'model_name' ] ? "" : " <br />Changed Model From " . $customer[ 'model_name' ] . " To " . $input[ 'model_name' ];
        $editsize = $input[ 'size' ] == $customer[ 'size' ] ? "" : " <br />Changed Size From " . $customer[ 'size' ] . " To " . $input[ 'size' ];
        $editenginepref = $input[ 'engine_preference' ] == $customer[ 'engine_preference' ] ? "" : " <br />Changed Engine Preference From " . $customer[ 'engine_preference' ] . " To " . $input[ 'engine_preference' ];
        $editcolour = $input[ 'colour' ] == $customer[ 'colour' ] ? "" : " <br />Changed Colour From " . $customer[ 'colour' ] . " To " . $input[ 'colour' ];
        $edituse = $input[ 'use' ] == $customer[ 'use' ] ? "" : " <br />Changed Use From " . $customer[ 'use' ] . " To " . $input[ 'use' ];
        $editnon_negotiable = $input[ 'non_negotiable' ] == $customer[ 'non_negotiable' ] ? "" : " <br />Changed Email From " . $customer[ 'non_negotiable' ] . " To " . $input[ 'non_negotiable' ];
        $editpurchase_time = $input[ 'purchase_time' ] == $customer[ 'purchase_time' ] ? "" : " <br />Changed Purchase Time From " . $customer[ 'purchase_time' ] . " To " . $input[ 'purchase_time' ];
        $editcurrent_boat = $input[ 'current_boat' ] == $customer[ 'current_boat' ] ? "" : " <br />Changed Current Boat From " . $customer[ 'current_boat' ] . " To " . $input[ 'current_boat' ];
        $editprevious_owned_boat = $input[ 'previous_owned_boat' ] == $customer[ 'previous_owned_boat' ] ? "" : " <br />Changed Previous Owned Boat From " . $customer[ 'previous_owned_boat' ] . " To " . $input[ 'previous_owned_boat' ];
        $editboating_history = $input[ 'boating_history' ] == $customer[ 'boating_history' ] ? "" : " <br />Changed Boat History From " . $customer[ 'boating_history' ] . " To " . $input[ 'boating_history' ];

        $editprospect_status = $input[ 'prospect_status' ] == $customer[ 'prospect_status' ] ? "" : " <br />Changed Prospect Status From " . $customer[ 'prospect_status' ] . " To " . $input[ 'prospect_status' ];

        $name = Auth::user()->name;


        $log = $name . " Updated Customer " . $customer[ 'firstname' ] . "<br />" . $editfirstname . $editcellphone . $editemail . $editcity . $editstate . $editzip . $editalt_firstname . $editkids . $editanimals . $edithistorylocation . $editcompanyname . $editbrand . $editmodel . $editsize . $editenginepref . $editcolour . $edituse . $editnon_negotiable . $editpurchase_time . $editcurrent_boat . $editprevious_owned_boat . $editboating_history . $editdemo . $editpricefrom . $editpriceto . $editprospect_status;
        \LogActivity::addToLog($log, 'customer-' . $id);
        //NotificationMessageCenter::adminNotification(Auth::id(), $customer->id, 'customer-updated', 'Customer with ID: ' . $customer->id . ' Updated');
        $customer->update($input);

        if ($input[ 'redirect' ] == 'on') {
            return redirect()->route('prospect.index')
                             ->with('success', 'Customer Updated successfully.');
        } elseif ($input[ 'redirect' ] == 'off') {
            return redirect('/prospect/' . $id . '/edit')->with('success', 'Customer Updated successfully.');
        } elseif ($input[ 'redirect' ] == 'dealeron') {
            return redirect()->route('prospect.home')
                             ->with('success', 'Prospect Updated successfully.');
        } elseif ($input[ 'redirect' ] == 'dealeroff') {
            return redirect('/prospect/' . $id . '/editprospect')->with('success', 'Prospect Updated successfully.');
        }

        return redirect()->route('prospect.index')
                         ->with('success', 'Customer Updated successfully.');
    }


    public function UpdateCustomProspect(Request $request, $id)
    {

        $this->validate($request, [

            //'cellphone' => 'required',
           // 'email'     => 'required|email',

        ]);
        $input = $request->all();
//print_r($input); die;
        $firstname = $input[ 'firstname' ];
        $lastname = $input[ 'lastname' ];
        $cellphone = $input[ 'cellphone' ];
        $email = @$input[ 'email' ];
        $city = @$input[ 'city' ];
        $companyname = @$input[ 'companyname' ];
        $state = @$input[ 'state' ];
        $zip = @$input[ 'zip' ];
        $oldbrand = @$input[ 'oldbrand' ];
        $oldmodel = @$input[ 'oldmodel' ];
        $oldcolor = @$input[ 'oldcolor' ];
        $boatvalue = @$input[ 'boatvalue' ];
        $newbuyboat = @$input[ 'newbuyboat' ];
        $useornew = json_encode(@$input[ 'userornew' ]);
        $brand_name = json_encode(@$input[ 'brand_name' ]);
        $model_name = @$input[ 'model_name' ];
        $size = @$input[ 'size' ];
        $use = json_encode(@$input[ 'use' ]);
        $boat_location = @$input[ 'boat_location' ];
        $warranty_type = json_encode(@$input[ 'warranty_type' ]);
        $water_type = json_encode(@$input[ 'water_type' ]);
        $passenger_number = @$input[ 'passenger_number' ];
        $non_negotiable = @$input[ 'non_negotiable' ];
        // $price_from = @$input[ 'price_from' ];
        // $price_to = @$input[ 'price_to' ];

        /* $ptime =  @$input[ 'purchase_time' ][0];
         if($ptime != "")
         {
             if($ptime == "As soon as possible")
             {
                 $date = strtotime("+7 day");
                 $nextapp =  date('Y-m-d', $date);
                 $input[ 'nextapproachdate' ] =$nextapp;
             }elseif ($ptime == "1-3 months")
             {
                 $date = strtotime("+45 days");
                 $nextapp =  date('Y-m-d', $date);
                 $input[ 'nextapproachdate' ] = $nextapp;

             }elseif ($ptime == "3 - 6 months")
             {
                 $date = strtotime("+135 days");
                 $nextapp =  date('Y-m-d', $date);
                 $input[ 'nextapproachdate' ] = $nextapp;
             }
             elseif ($ptime == "6 -12 months")
             {
                 $date = strtotime("+9 months");
                 $nextapp =  date('Y-m-d', $date);
                 $input[ 'nextapproachdate' ] = $nextapp;
             }

         }*/
        $nextapproachdate = $input[ 'nextapproachdate' ];
        $purchase_time = json_encode(@$input[ 'purchase_time' ]);
        $recommendboat = @$input[ 'recommendboat' ];
        $comments = @$input[ 'comments' ];
        $price_range = explode(',', $_POST[ 'price_range' ]);
        $price_from = $price_range[ 0 ];
        $price_to = $price_range[ 1 ];

        $customer = DB::table('crm_customprospects')->select('*')
                      ->where('id', '=', $id)
                      ->get()->first();


        $editfirstname = $firstname == $customer->firstname ? "" : " <br />Changed First Name From " . $customer->firstname . " To " . $firstname;
        $editlastname = $lastname == $customer->lastname ? "" : " <br />Changed Last Name From " . $customer->lastname . " To " . $lastname;

        $editphone = $cellphone == $customer->cellphone ? "" : " <br />Changed Phone Number From " . $customer->cellphone . " To " . $cellphone;

        $editemail = $email == $customer->email ? "" : " <br />Changed Email From " . $customer->email . " To " . $email;

        $editcity = $city == $customer->city ? "" : " <br />Changed City From " . $customer->city . " To " . $city;
        $editcompanyname = $companyname == $customer->companyname ? "" : " <br />Changed Company Name From " . $customer->companyname . " To " . $companyname;;
        $editstate = $state == $customer->state ? "" : " <br />Changed State From " . $customer->state . " To " . $state;

        $editzip = $zip == $customer->zip ? "" : " <br />Changed Postal Code From " . $customer->zip . " To " . $zip;
        $editoldbrand = $oldbrand == $customer->oldbrand ? "" : " <br />Changed Old Brand From " . $customer->oldbrand . " To " . $oldbrand;
        $editoldmodel = $oldmodel == $customer->oldmodel ? "" : " <br />Changed Old Model From " . $customer->oldmodel . " To " . $oldmodel;

        $editoldcolor = $oldcolor == $customer->oldcolor ? "" : " <br />Changed Old Color From " . $customer->oldcolor . " To " . $oldcolor;

        $editboatvalue = $boatvalue == $customer->boatvalue ? "" : " <br />Changed Boat Value From " . $customer->boatvalue . " To " . $boatvalue;

        $editnewbuyboat = $newbuyboat == $customer->newbuyboat ? "" : "<br />Changed New Buy Boat From " . $customer->newbuyboat . " To " . $newbuyboat;

        $edituserornew = $useornew == $customer->userornew ? "" : "<br />Changed Use or New From " . $customer->userornew . " To " . $useornew;
        $editbrand_name = $brand_name == $customer->brand_name ? "" : "<br />Changed Brand Name From " . $customer->brand_name . " To " . $brand_name;

        $editmodel_name = $model_name == $customer->model_name ? "" : "<br />Changed Model Name From " . $customer->model_name . " To " . $model_name;

        $editsize = $size == $customer->size ? "" : "<br />Changed Size From " . $customer->size . " To " . $size;
        $edituse = $use == $customer->use ? "" : "<br />Changed Use From " . $customer->use . " To " . $use;
        $editboat_location = $boat_location == $customer->boat_location ? "" : "<br />Changed Boat Location From " . $customer->boat_location . " To " . $boat_location;
        $editwarranty_type = $warranty_type == $customer->warranty_type ? "" : "<br />Changed Waterway Type From " . $customer->warranty_type . " To " . $warranty_type;

        $editwater_type = $water_type == $customer->water_type ? "" : "<br />Changed Water Type From " . $customer->water_type . " To " . $water_type;
        $editpassenger_number = $passenger_number == $customer->passenger_number ? "" : "<br />Changed Passenger No From " . $customer->passenger_number . " To " . $passenger_number;

        $editnon_negotiable = $non_negotiable == $customer->non_negotiable ? "" : "<br />Changed Non Negotiable From " . $customer->non_negotiable . " To " . $non_negotiable;
        $editpurchase_time = $purchase_time == $customer->purchase_time ? "" : "<br />Changed Purchase Time From " . $customer->purchase_time . " To " . $purchase_time;
        $editprice_from = $price_from == $customer->price_from ? "" : "<br />Changed Price From " . $customer->price_from . " To " . $price_from;

        $editprice_to = $price_to == $customer->price_to ? "" : "<br />Changed Price To " . $customer->price_to . " To " . $price_to;
        $editrecommendboat = $recommendboat == $customer->recommendboat ? "" : "<br />Changed Recommend Boat " . $customer->recommendboat . " To " . $recommendboat;

        $editcomments = $comments == $customer->comments ? "" : "<br />Changed Comments To " . $customer->comments . " To " . $comments;
        $name = Auth::user()->name;
        $log = $name . " Updated Lead " . $customer->id . "<br />" . $editfirstname . $editlastname . $editcompanyname . $editphone . $editemail . $editcity . $editstate . $editzip . $editoldbrand . $editoldmodel . $editoldcolor . $editboatvalue . $editnewbuyboat . $edituserornew . $editbrand_name . $editmodel_name . $editsize . $edituse . $editboat_location . $editwarranty_type . $editwater_type . $editpassenger_number . $editnon_negotiable . $editpurchase_time . $editprice_from . $editprice_to . $editrecommendboat . $editcomments;

        \LogActivity::addToLog($log, 'customcustomer-' . $id);

        DB::update('update crm_customprospects set firstname=?,lastname=?,cellphone=?,email=?,city=?,companyname=?,state=?,zip=?,oldbrand=?,oldmodel=?,oldcolor=?,boatvalue=?,newbuyboat=?,userornew=?,brand_name=?,model_name=?,size=?,`use`=?,boat_location=?,warranty_type=?,water_type=?,passenger_number=?,non_negotiable=?,purchase_time=?,price_from=?,price_to=?,recommendboat=?,comments=?,nextapproachdate=?,updated_at=? where id = ?',
            [

                $firstname,
                $lastname,
                $cellphone,
                $email,
                $city,
                $companyname,
                $state,
                $zip,
                $oldbrand,
                $oldmodel,
                $oldcolor,
                $boatvalue,
                $newbuyboat,
                $useornew,
                $brand_name,
                $model_name,
                $size,
                $use,
                $boat_location,
                $warranty_type,
                $water_type,
                $passenger_number,
                $non_negotiable,
                $purchase_time,
                $price_from,
                $price_to,
                $recommendboat,
                $comments,
                $nextapproachdate,
                Carbon::now(),
                $id
            ]);


        return redirect()->route('prospect.customprospect')
                         ->with('success', 'Lead Updated successfully.');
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

    public function Search(Request $request)
    {

        if ($request->ajax()) {


            $assigned_dealers = DB::table('users_dealer_mapping')->select('*')->where('user_id', '=',
                Auth::id())->first();
            $dealer_list = json_decode(@$assigned_dealers->dealers);

            if (Auth::user()->hasRole('SuperAdmin') || Auth::user()->hasRole('master')) {

                $data = DB::table('customers')
                          ->where('customers.delete_status', 0)
                          ->where('in_crm', 1)
                          ->orderBy('customers.updated_at', 'DESC');

            } else {

                $data = DB::table('customers')
                          ->whereIn('customers.dealer', $dealer_list)
                          ->where('customers.delete_status', 0)
                          ->where('in_crm', 1)
                          ->orderBy('customers.updated_at', 'DESC');

            }


            return Datatables::of($data)
                             ->addIndexColumn()
                             ->setRowId(function ($row) {

                                 $id = "ordertrans" . $row->id;

                                 return $id;
                             })
                             ->filter(function ($query) use ($request) {


                                 if ( !empty($request->get('search'))) {
                                     $query->orwhere('customers.firstname', 'like', "%{$request->get('firstname')}%");
                                     $query->orwhere('customers.lastname', 'like', "%{$request->get('lastname')}%");
                                     $query->orwhere('customers.comapanyname', 'like',
                                         "%{$request->get('companyname')}%");
                                     $query->orwhere('customers.email', 'like', "%{$request->get('email')}%");


                                 }

                             })
                             ->addColumn('action', function ($row) {
                                 $btn = '';
                                 $user = Auth::user();
                                 if ($user->hasPermissionTo('crm-customer-edit')) {
                                   //  $btn = '<a  title="Edit Customer"  href="/prospect/' . $row->id . '/edit"><i class="fas fa-edit"></i></a>&nbsp;';
                                 }
                                 if ($user->hasPermissionTo('crm-customer-delete') && $row->in_customer == 0) {
                                     $btn = '<a title="Delete Customer" href="#"><i title="Delete Customer" class="fas fa-trash" style="color: #d52a1a" type="submit" value="Delete"
                                           id="delorder_' . $row->id . '"></i></a>';
                                 }

                                 return $btn;
                             })->addColumn('demo', function ($row) {
                    if ($row->demo == 0) {
                        return "No";
                    } else {
                        return "Yes";
                    }

                })->addColumn('brand_name', function ($row) {


                    if ($row->brand_name != null) {
                        $b = json_decode($row->brand_name);

                        if (is_array($b)) {
                            $brands = implode(",", $b);

                            return $brands;
                        } else {
                            return $brands = '';
                        }

                    } else {

                        return $brands = '';
                    }


                })->addColumn('model_name', function ($row) {
                    if ($row->model_name != null) {
                        $m = json_decode($row->model_name);
                        if (is_array($m)) {
                            $models = implode(",", $m);

                            return $models;
                        } else {

                            return $models = '';
                        }
                    } else {

                        return $models = '';
                    }
                })->addColumn('dealer_name', function ($row) {

                    $dealer = User::find($row->dealer);

                    if ($dealer) {
                        return $dealer->name;
                    } else {
                        return '';
                    }
                })->addColumn('crm_notes', function ($row) {

                    $warranty_notes = DB::table('customer_notes')->select('notes')->where('customer_id',
                        $row->id)->get()->toArray();

                    $notes = "";
                    if (count($warranty_notes) > 0) {

                        foreach ($warranty_notes as $warranty_note) {

                            $notes .= $warranty_note->notes . " ";
                        }
                    }

                    return $notes;

                })->editColumn('id', function ($row) use ($request) {


                    return "<a  title='Edit Customer'  href='/prospect/$row->id/edit'>$row->id</a>";
                })
                             ->rawColumns(['action', 'id'])
                             ->make(true);


            //return json_encode($data);
            // return view('admindashboard::index');
        }
    }

    public function DealerSearch(Request $request)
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

            $data = DB::table('customers')
                      ->whereIn('customers.dealer', $userids)
                      ->where('delete_status', 0)
                      ->where('in_crm', 1)
                      ->orderBy('updated_at', 'DESC');


            return Datatables::of($data)
                             ->addIndexColumn()
                             ->setRowId(function ($row) {

                                 $id = "ordertrans" . $row->id;

                                 return $id;
                             })
                             ->filter(function ($query) use ($request) {


                                 if ( !empty($request->get('search'))) {
                                     $query->orwhere('customers.firstname', 'like', "%{$request->get('firstname')}%");
                                     $query->orwhere('customers.lastname', 'like', "%{$request->get('lastname')}%");
                                     $query->orwhere('customers.comapanyname', 'like',
                                         "%{$request->get('companyname')}%");
                                     $query->orwhere('customers.email', 'like', "%{$request->get('email')}%");


                                 }

                             })
                             ->addColumn('action', function ($row) {

                                 $user = Auth::user();
                                 if ($user->hasPermissionTo('crm-dealer-edit')) {
                                     $btn = '<a  title="Edit Customer"  href="/prospect/' . $row->id . '/editprospect"><i class="fas fa-edit"></i></a>&nbsp;';
                                 }
                                 if ($user->hasPermissionTo('crm-dealer-delete') && $row->in_customer == 0) {
                                     $btn .= '<a title="Delete Customer" href="#"><i title="Delete Customer" class="fas fa-trash" style="color: #d52a1a" type="submit" value="Delete"
                                           id="delorder_' . $row->id . '"></i></a>';
                                 }

                                 return $btn;
                             })->addColumn('demo', function ($row) {
                    if ($row->demo == 0) {
                        return "No";
                    } else {
                        return "Yes";
                    }

                })->addColumn('brand_name', function ($row) {


                    if ($row->brand_name != null) {
                        $b = json_decode($row->brand_name);

                        if (is_array($b)) {
                            $brands = implode(",", $b);

                            return $brands;
                        } else {
                            return $brands = '';
                        }

                    } else {

                        return $brands = '';
                    }


                })->addColumn('model_name', function ($row) {
                    if ($row->model_name != null) {
                        $m = json_decode($row->model_name);
                        if (is_array($m)) {
                            $models = implode(",", $m);

                            return $models;
                        } else {

                            return $models = '';
                        }
                    } else {

                        return $models = '';
                    }
                })
                             ->rawColumns(['action', 'id'])
                             ->make(true);


            //return json_encode($data);
            // return view('admindashboard::index');
        }
    }


    public function FilterSearch(Request $request)
    {

        if ($request->ajax()) {


            $data = DB::table('customers')
                      ->where('customers.dealer', $request->filter_user)
                      ->where('in_crm', 1)
                      ->where('customers.delete_status', 0)
                      ->orderBy('customers.updated_at', 'DESC');


            return Datatables::of($data)
                             ->addIndexColumn()
                             ->setRowId(function ($row) {

                                 $id = "ordertrans" . $row->id;

                                 return $id;
                             })
                             ->filter(function ($query) use ($request) {


                                 if ( !empty($request->get('search'))) {
                                     $query->orwhere('customers.firstname', 'like', "%{$request->get('firstname')}%");
                                     $query->orwhere('customers.lastname', 'like', "%{$request->get('lastname')}%");
                                     $query->orwhere('customers.comapanyname', 'like',
                                         "%{$request->get('companyname')}%");
                                     $query->orwhere('customers.email', 'like', "%{$request->get('email')}%");


                                 }

                             })
                             ->addColumn('action', function ($row) {

                                 $btn = '<a  title="Edit Customer"  href="/prospect/' . $row->id . '/edit"><i class="fas fa-edit"></i></a>&nbsp;';
                                 if ($row->cust_type == "New") {

                                     $btn .= '<a title="Delete Customer" href="#"><i title="Delete Customer" class="fas fa-trash" style="color: #d52a1a" type="submit" value="Delete"  id="delorder_' . $row->id . '"></i></a>';
                                 }

                                 return $btn;
                             })->addColumn('demo', function ($row) {
                    if ($row->demo == 0) {
                        return "No";
                    } else {
                        return "Yes";
                    }

                })
                             ->rawColumns(['action', 'id'])
                             ->make(true);


            //return json_encode($data);
            // return view('admindashboard::index');
        }
    }

    public function DeleteCustomer(Request $request)
    {

        if ($request->ajax()) {
            $input = $request->all();

            $tid = $input[ 'data' ];
            $tids = explode("_", $tid);
            $customer_id = $tids[ 1 ];
            $us = Customer::find($customer_id);
            $name = Auth::user()->name;

            $log = $name . " Deleted Customer " . $us->firstname;
            \LogActivity::addToLog($log, 'customer-' . $customer_id);
            //NotificationMessageCenter::adminNotification(Auth::id(), $us->id, 'customer-deleted');

            DB::update('update customers set delete_status=?,updated_at=? where id = ?',
                [
                    1,
                    Carbon::now(),
                    $customer_id
                ]);
        }

        return response()->json($request);

    }

    public function ProspectDelete(Request $request)
    {

        if ($request->ajax()) {
            $input = $request->all();

            $tid = $input[ 'data' ];
            $tids = explode("_", $tid);
            $customer_id = $tids[ 1 ];

            $name = Auth::user()->name;

            $log = $name . " Deleted Prospect " . $customer_id;
            \LogActivity::addToLog($log, 'customcustomer-' . $customer_id);

            DB::update('update crm_customprospects set delete_status=?,updated_at=? where id = ?',
                [
                    1,
                    Carbon::now(),
                    $customer_id
                ]);
        }

        return response()->json($request);

    }

    public function TransfertoCustomer(Request $request)
    {
        if ($request->ajax()) {
            $input = $request->all();

            $dealer_id = $input[ 'dealer_id' ];
            $customer_id = $input[ 'customer_id' ];
            if ($dealer_id > 0) {


                DB::update('update customers set dealer=?,in_crm=?,in_customer=?,updated_at=? where id = ?',
                    [
                        $dealer_id,
                        0,
                        1,
                        Carbon::now(),
                        $customer_id
                    ]);

                $name = Auth::user()->name;

                $log = $name . " Tranfered Customer To Dealer ID:" . $dealer_id;
                \LogActivity::addToLog($log, 'customer-' . $customer_id);

                return response()->json(['success' => '1']);
            }

        }


    }


    public function AddNewNote(Request $request)
    {


        if ($request->ajax()) {


            $user_id = $request->user_id;
            $customer_id = $request->customer_id;

            $note_desc = $request->note_desc;
            $created_by = Auth::id();

            $data = [
                'user_id'      => $user_id,
                'customer_id'  => $customer_id,
                'created_from' => $created_by,
                'notes'        => $note_desc,
                'created_at'   => date('Y-m-d H:i:s'),
                'updated_at'   => date('Y-m-d H:i:s'),
            ];
            $insert = DB::table('customcustomer_notes')->insertGetId($data);


            $name = Auth::user()->name;
            $log = $name . " added new Note to Lead Form Dashboard  ID : " . $request->customer_id . " Note:  " . $note_desc;
            \LogActivity::addToLog($log, $type = 'customcustomer-' . $request->customer_id);

            return DB::table('customcustomer_notes')
                     ->select('customcustomer_notes.*', 'users.name')
                     ->join('users', 'customcustomer_notes.created_from', '=', 'users.id')
                     ->where('customcustomer_notes.id', $insert)->first();

        }


    }

    public function DeleteNotes(Request $request)
    {


        if ($request->ajax()) {


            $note_id = $request->note_id;
            $customer_id = $request->customer_id;
            DB::table('customcustomer_notes')
              ->where('id', $note_id)
              ->where('customer_id', $customer_id)
              ->delete();
            $name = Auth::user()->name;
            $log = $name . " Deleted  Note from Customer ID : " . $customer_id . " Note id :  " . $note_id;
            \LogActivity::addToLog($log, $type = 'customcustomer-' . $request->customer_id);

            return response()->json(['success' => '1']);

        }
    }

    public function MovetoCRM(Request $request)
    {


        if ($request->ajax()) {


            $lead_id = $request->lead_id;

            $customer = DB::table('crm_customprospects')->select('*')
                          ->where('id', '=', $lead_id)
                          ->get()->first();


            $customernotes = DB::table('customcustomer_notes')->select('*')
                               ->where('customer_id', '=', $lead_id)
                               ->get()->toArray();
            $customerlogs = DB::table('log_activities')
                              ->select('id', 'subject', 'url', 'method', 'ip', 'agent', 'user_id',
                                  'type', 'updated_at', 'created_at')->where('type', '=',
                    'customcustomer-' . $lead_id)->get()->toArray();


            $input[ 'cust_type' ] = "New";
            $input[ 'in_crm' ] = 1;
            $input[ 'firstname' ] = $customer->firstname;
            $input[ 'lastname' ] = $customer->lastname;
            $input[ 'cellphone' ] = $customer->cellphone;
            $input[ 'email' ] = $customer->email;
            $input[ 'city' ] = $customer->city;
            $input[ 'state' ] = $customer->state;
            $input[ 'zip' ] = $customer->zip;
            $input[ 'companyname' ] = $customer->companyname;
            $input[ 'userornew' ] = $customer->userornew;
            $input[ 'brand_name' ] = $customer->brand_name;
            $input[ 'model_name' ] = $customer->model_name;
            $input[ 'size' ] = $customer->size;
            $input[ 'use' ] = $customer->use;
            $input[ 'passenger_number' ] = $customer->passenger_number;
            $input[ 'non_negotiable' ] = $customer->non_negotiable;
            $input[ 'price_from' ] = $customer->price_from;
            $input[ 'price_to' ] = $customer->price_to;
            $input[ 'boat_location' ] = $customer->boat_location;
            $input[ 'warranty_type' ] = $customer->warranty_type;
            $input[ 'water_type' ] = $customer->water_type;
            $input[ 'recommendboat' ] = $customer->recommendboat;
            $input[ 'current_boat' ] = $customer->oldbrand . " " . $customer->oldmodel . " " . $customer->oldcolor;
            $input[ 'comments' ] = $customer->comments;
            $input[ 'dealer' ] = 28;

            $customerid = Customer::create($input)->id;
            DB::update('update crm_customprospects set movedtocrm=?,updated_at=? where id = ?',
                [
                    1,
                    Carbon::now(),
                    $lead_id
                ]);

            foreach ($customerlogs as $customerlog) {

                $data = [
                    'subject'    => $customerlog->subject,
                    'url'        => $customerlog->url,
                    'method'     => $customerlog->method,
                    'ip'         => $customerlog->ip,
                    'agent'      => $customerlog->agent,
                    'user_id'    => $customerlog->user_id,
                    'type'       => "customer-" . $customerid,
                    'created_at' => $customerlog->created_at,
                    'updated_at' => $customerlog->updated_at,
                ];
                $insert = DB::table('log_activities')->insertGetId($data);

            }

            foreach ($customernotes as $customernote) {

                $data = [
                    'user_id'      => $customernote->user_id,
                    'customer_id'  => $customerid,
                    'created_from' => $customernote->created_from,
                    'notes'        => $customernote->notes,
                    'created_at'   => $customernote->created_at,
                    'updated_at'   => $customernote->updated_at,
                ];
                $insert = DB::table('customer_notes')->insertGetId($data);

            }

            //   `firstname`,`lastname`,`cellphone`,`email`,`city`,`state`,`zip`,`companyname`,`userornew`,`brand_name`,`model_name`,`size`,`use`,`passenger_number`,`non_negotiable`,`price_from`,`price_to`,`purchase_time`,`boat_location`,`warranty_type`,`water_type`,`recommendboat`,`current_boat`,`comments`,`nextapproachdate`
            $name = Auth::user()->name;
            $log = $name . " Moved Lead ID : " . $lead_id . " To CRM Prospect ID " . $customerid;
            \LogActivity::addToLog($log, $type = 'customer-' . $customerid);

            return response()->json(['success' => '1']);

        }
    }

    public function DeleteSearchProspect(Request $request)
    {


        if ($request->ajax()) {


            $data = DB::table('crm_customprospects')->where('movedtocrm', 0)->where('delete_status', 1);

            return Datatables::of($data)
                             ->addIndexColumn()
                             ->setRowId(function ($row) {

                                 $id = "ordertrans" . $row->id;

                                 return $id;
                             })
                             ->filter(function ($query) use ($request) {


                                 if ($request->has('delete_status')) {

                                     $query->where('crm_customprospects.delete_status', 'like',
                                         "%{$request->get('delete_status')}%");

                                 }


                             })->editColumn('brand_name', function ($row) {
                    $brand_name = str_replace('["', '', $row->brand_name);
                    $brand_name = str_replace('"]', '', $brand_name);
                    $brand_name = str_replace('"', '', $brand_name);

                    return $brand_name;
                })->editColumn('model_name', function ($row) {
                    $model_name = str_replace('["', '', $row->model_name);
                    $model_name = str_replace('"]', '', $model_name);
                    $model_name = str_replace('"', '', $model_name);

                    return $model_name;
                })->editColumn('purchase_time', function ($row) {
                    $purchase_time = str_replace('["', '', $row->purchase_time);
                    $purchase_time = str_replace('"]', '', $purchase_time);
                    $purchase_time = str_replace('"', '', $purchase_time);
                    if ($purchase_time != "null") {
                        return $purchase_time;
                    }
                })
                             ->addColumn('action', function ($row) {
                                 $user = Auth::user();

                                 $btn = '';

                                 $btn .= '<a onclick="restore(' . $row->id . ');" id="" title="Restore" href="javascript:;">
                                              <i title="Restore" class="fas fa-trash-restore"></i>
                                              </a>';

                                 /*  if ($user->hasPermissionTo('boat-order-delete-superadmin')) {
                                       $btn .= '<a onclick="deleteOrder(' . $row->d . ');" id="deleteOrder" title="Delete Order" href="javascript:;">
                                                  <i title="Delete Order" style="color: red;" class="fas fa-trash"></i>
                                                  </a>';
                                   }*/

                                 return $btn;
                             })
                             ->rawColumns(['action', 'brand_name', 'model_name', 'purchase_time'])
                             ->make(true);


            //return json_encode($data);
            // return view('admindashboard::index');
        }
    }


    public function DeleteSearchCRM(Request $request)
    {


        if ($request->ajax()) {


            $assigned_dealers = DB::table('users_dealer_mapping')->select('*')->where('user_id', '=',
                Auth::id())->first();
            $dealer_list = json_decode(@$assigned_dealers->dealers);

            if (Auth::user()->hasRole('SuperAdmin') || Auth::user()->hasRole('master')) {

                $data = DB::table('customers')
                          ->where('customers.delete_status', 1)
                          ->where('in_crm', 1)
                          ->orderBy('customers.updated_at', 'DESC');
            } else {

                $data = DB::table('customers')
                          ->whereIn('customers.dealer', $dealer_list)
                          ->where('customers.delete_status', 1)
                          ->where('in_crm', 1)
                          ->orderBy('customers.updated_at', 'DESC');
            }


            return Datatables::of($data)
                             ->addIndexColumn()
                             ->setRowId(function ($row) {

                                 $id = "ordertrans" . $row->id;

                                 return $id;
                             })
                             ->filter(function ($query) use ($request) {


                                 if ( !empty($request->get('search'))) {
                                     $query->orwhere('customers.firstname', 'like', "%{$request->get('firstname')}%");
                                     $query->orwhere('customers.lastname', 'like', "%{$request->get('lastname')}%");
                                     $query->orwhere('customers.comapanyname', 'like',
                                         "%{$request->get('companyname')}%");
                                     $query->orwhere('customers.email', 'like', "%{$request->get('email')}%");


                                 }

                             })
                             ->addColumn('action', function ($row) {

                                 $user = Auth::user();

                                 $btn = '';

                                 $btn .= '<a onclick="restore(' . $row->id . ');" id="" title="Restore" href="javascript:;">
                                              <i title="Restore" class="fas fa-trash-restore"></i>
                                              </a>';

                                 /*  if ($user->hasPermissionTo('boat-order-delete-superadmin')) {
                                       $btn .= '<a onclick="deleteOrder(' . $row->d . ');" id="deleteOrder" title="Delete Order" href="javascript:;">
                                                  <i title="Delete Order" style="color: red;" class="fas fa-trash"></i>
                                                  </a>';
                                   }*/

                                 return $btn;

                             })->addColumn('demo', function ($row) {
                    if ($row->demo == 0) {
                        return "No";
                    } else {
                        return "Yes";
                    }

                })->addColumn('brand_name', function ($row) {


                    if ($row->brand_name != null) {
                        $b = json_decode($row->brand_name);

                        if (is_array($b)) {
                            $brands = implode(",", $b);

                            return $brands;
                        } else {
                            return $brands = '';
                        }

                    } else {

                        return $brands = '';
                    }


                })->addColumn('model_name', function ($row) {
                    if ($row->model_name != null) {
                        $m = json_decode($row->model_name);
                        if (is_array($m)) {
                            $models = implode(",", $m);

                            return $models;
                        } else {

                            return $models = '';
                        }
                    } else {

                        return $models = '';
                    }
                })->addColumn('dealer_name', function ($row) {

                    $dealer = User::find($row->dealer);

                    if ($dealer) {
                        return $dealer->name;
                    } else {
                        return '';
                    }
                })->addColumn('crm_notes', function ($row) {

                    $warranty_notes = DB::table('customer_notes')->select('notes')->where('customer_id',
                        $row->id)->get()->toArray();

                    $notes = "";
                    if (count($warranty_notes) > 0) {

                        foreach ($warranty_notes as $warranty_note) {

                            $notes .= $warranty_note->notes . " ";
                        }
                    }

                    return $notes;

                })
                             ->rawColumns(['action', 'id'])
                             ->make(true);


            //return json_encode($data);
            // return view('admindashboard::index');
        }
    }

    public function restoreCustomProspects(Request $request)
    {

        $tier_id = \Illuminate\Support\Facades\Session::get('tier_id');
        $tiers = DB::connection('master')->table('tiers')->where('id', $tier_id)->get()->first();
        $max_crm = $tiers->max_crm;
        $organizationkey = Session::get('organization_key');
        $crm_count = DB::table('crm_customprospects')->where('movedtocrm', 0)->where('delete_status', 0)->get()->count();
        if ($crm_count >= $max_crm && $max_crm > 0) {
            return response()->json(1);
        }

        $log = Auth::user()->name . " Restored Lead ID : " . $request->lead_id . " To CRM Prospect ID " . $request->lead_id;
        \LogActivity::addToLog($log, $type = 'customcustomer-' . $request->lead_id);

        DB::table('crm_customprospects')->where(['id' => $request->lead_id])->update(['delete_status' => 0]);

        return response()->json($request);
    }

    public function restoreCrmProspects(Request $request)
    {


        $tier_id = \Illuminate\Support\Facades\Session::get('tier_id');
        $tiers = DB::connection('master')->table('tiers')->where('id', $tier_id)->get()->first();
        $max_crm = $tiers->max_crm;
        $organizationkey = Session::get('organization_key');
        $crm_count = Customer::where(["in_crm"=>1,'delete_status' => 0])->get()->count();
        if ($crm_count >= $max_crm && $max_crm > 0) {
            return response()->json(1);
        }
        $log = Auth::user()->name . " Restored Customer ID : " . $request->lead_id . " To CRM Prospect ID " . $request->lead_id;
        \LogActivity::addToLog($log, $type = 'customer-' . $request->lead_id);

        DB::table('customers')->where(['id' => $request->lead_id])->update(['delete_status' => 0]);

        return response()->json($request);
    }

    public function updatenextapproachdate()
    {
        $datas = DB::table('crm_customprospects')->get()->toArray();
        foreach ($datas as $data) {

            $ptime = json_decode(@$data->purchase_time);
            $lead_id = $data->id;
            $purchase_time = @$ptime[ 0 ];
            if ($purchase_time != "") {
                if ($purchase_time == "As soon as possible") {
                    $date = strtotime("+7 day");
                    $nextapp = date('Y-m-d', $date);

                } elseif ($purchase_time == "1-3 months") {
                    $date = strtotime("+45 days");
                    $nextapp = date('Y-m-d', $date);


                } elseif ($purchase_time == "3 - 6 months") {
                    $date = strtotime("+135 days");
                    $nextapp = date('Y-m-d', $date);

                } elseif ($purchase_time == "6 -12 months") {
                    $date = strtotime("+9 months");
                    $nextapp = date('Y-m-d', $date);

                }
                echo $nextapp . "\n";
                DB::table('crm_customprospects')->where(['id' => $lead_id])->update(['nextapproachdate' => $nextapp]);


            }

        }

    }

}
