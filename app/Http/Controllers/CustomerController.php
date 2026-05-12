<?php

namespace App\Http\Controllers;

use App\Helpers\EmailLogs;
use App\Models\AgreementForm;
use App\Models\Branding;
use App\Models\City;
use App\Models\Country;
use App\Models\Customer;
use App\Models\CustomerAttachments;
use App\Models\User;
use App\Models\State;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Modules\BoatModule\Entities\BoatModels;
use Modules\BoatModule\Entities\BoatModule;
use Modules\BoatModule\Entities\BoatYears;
use DataTables;
use App\Models\OrderLogActivity;
use Psr\Log\NullLogger;
use Spatie\Permission\Models\Role;

use App\Helpers\NotificationMessageCenter;

class CustomerController extends Controller
{


    function __construct()
    {
        $this->middleware('permission:customer-list|customer-create|customer-edit|customer-delete',
            ['only' => ['index', 'store', 'show', 'create', 'TransferProductDealerOrder', 'DeleteCustomer']]);
        $this->middleware('permission:customer-list', ['only' => ['DeleteCustomer']]);
        $this->middleware('permission:dealercustomer-list', ['only' => ['Dealerindex', 'TransferProductOrder']]);
        //   $this->middleware('permission:dealercustomer-create', ['only' => ['CreateCustomer', 'StoreCustomer']]);
        $this->middleware('permission:dealercustomer-edit',
            ['only' => ['editcustomer', 'UpdateCustomer', 'TransferProductOrder']]);
        $this->middleware('permission:dealercustomer-delete', ['only' => ['editcustomer', 'DeleteDealerCustomer']]);
    }


    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $boats = BoatModule::get(["name", "id"]);
        $years = BoatYears::groupBy('year')->get(["year", "id"]);
        $models = BoatModels::get(["name", "id"])->groupby('name');
        $customers = Customer::get(["firstname", "id", "email", "lastname"]);
        $countries = DB::table('countries')->select('id', 'name')->get();
        $hidden_columns = DB::table('column_hidden')
                            ->select('column_selected')
                            ->where('user_id', Auth::id())
                            ->where('type', 'customer')
                            ->get()->first();
        $hidden_column = ($hidden_columns != "") ? $hidden_columns->column_selected : "";
        $add_column = array(3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 18, 19);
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

        $statustype = array(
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

        $filterprices = DB::table('boat_order')
                          ->select(\DB::raw('MIN(market_price) AS fromprice, MAX(market_price) AS toprice'))
                          ->get()->toArray();

        return view('customer.index',
            compact('customers', 'boats', 'years', 'models', 'hidden_column', 'columnwidth', 'dealers', 'countries',
                'statustype', 'boattype', 'filterprices'));
    }

    public function Dealerindex()
    {
        $boats = BoatModule::get(["name", "id"]);
        $years = BoatYears::groupBy('year')->get(["year", "id"]);
        $models = BoatModels::get(["name", "id"]);
        $customers = Customer::get(["firstname", "id", "email", "lastname"]);

        $hidden_columns = DB::table('column_hidden')
                            ->select('column_selected')
                            ->where('user_id', Auth::id())
                            ->where('type', 'customer')
                            ->get()->first();
        $hidden_column = ($hidden_columns != "") ? $hidden_columns->column_selected : "";
        $add_column = array(3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 18, 19);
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


        return view('customer.dealerhome',
            compact('customers', 'boats', 'years', 'models', 'hidden_column', 'columnwidth'));
    }


    public function Search(Request $request)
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

                $data = DB::table('customers')
                          ->leftJoin('users', 'customers.dealer', '=', 'users.id')
                          ->select('customers.*', 'users.parent_company', 'users.name as username')
                          ->where('customers.delete_status', 0)
                          ->where('in_customer', 1)
                          ->orderBy('customers.updated_at', 'DESC');

            } else {

                $data = DB::table('customers')
                          ->leftJoin('users', 'customers.dealer', '=', 'users.id')
                          ->select('customers.*', 'users.parent_company', 'users.name as username')
                          ->whereIn('customers.dealer', $dealer_list)
                          ->where('customers.delete_status', 0)
                          ->where('in_customer', 1)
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

                                 $btn = '<a  title="Edit Customer"  href="/customer/' . $row->id . '/edit"><i class="fas fa-edit"></i></a>&nbsp;';
                                 if ($row->cust_type == "New") {
                                     $btn .= '<a title="Delete Customer" href="#"><i title="Delete Customer" class="fas fa-trash" style="color: #d52a1a" type="submit" value="Delete"
                                           id="delorder_' . $row->id . '"></i></a>';
                                 }

                                 return $btn;
                             })->addColumn('customer', function ($row) {

                    return $row->firstname . ', ' . $row->lastname;
                })->addColumn('dealer_name', function ($row) {

                    $dealer = User::find($row->dealer);

                    return $dealer->name;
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
                             ->rawColumns(['action', 'id'])
                             ->make(true);


            //return json_encode($data);
            // return view('admindashboard::index');
        }
    }


    public function DeleteSearchCustomer(Request $request)
    {


        if ($request->ajax()) {


            $data = DB::table('customers')
                      ->leftJoin('users', 'customers.dealer', '=', 'users.id')
                      ->select('customers.*', 'users.parent_company', 'users.name as username')
                      ->where('customers.delete_status', 1)
                      ->where('customers.in_customer', 1)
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

                                 $btn = '<a onclick="restore(' . $row->id . ');" id="" title="Restore" href="javascript:;">
                                              <i title="Restore" class="fas fa-trash-restore"></i>
                                              </a>';

                                 return $btn;
                             })->addColumn('customer', function ($row) {

                    return $row->firstname . ', ' . $row->lastname;
                })->addColumn('dealer_name', function ($row) {

                    $dealer = User::find($row->dealer);

                    return $dealer->name;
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
                             ->rawColumns(['action', 'id'])
                             ->make(true);


            //return json_encode($data);
            // return view('admindashboard::index');
        }
    }

    public function restoreCustomer(Request $request)
    {

        $tier_id = \Illuminate\Support\Facades\Session::get('tier_id');
        $organizationkey = Session::get('organization_key');
        $tiers = DB::connection('master')->table('tiers')->where('id', $tier_id)->get()->first();
        $max_customer = $tiers->max_customer;
        $sutomer_count = DB::table('customers')->where('customers.delete_status', 0)->where('in_customer',
            1)->get()->count();
        if ($sutomer_count >= $max_customer && $max_customer > 0) {

            return response()->json(1);
            //return redirect('/customer')->with('error', 'Max Customer Count Exceeded.');
        }

        $log = Auth::user()->name . " Restored Lead ID : " . $request->lead_id . " To Customer ID " . $request->lead_id;
        \LogActivity::addToLog($log, $type = 'customcustomer-' . $request->lead_id);

        DB::table('customers')->where(['id' => $request->lead_id])->update(['delete_status' => 0]);

        return response()->json($request);
    }


    public function FilterSearch(Request $request)
    {

        if ($request->ajax()) {


            $data = DB::table('customers')
                      ->where('customers.dealer', $request->filter_user)
                      ->where('in_customer', 1)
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

                                 $btn = '<a  title="Edit Customer"  href="/customer/' . $row->id . '/edit"><i class="fas fa-edit"></i></a>&nbsp;';
                                 if ($row->cust_type == "New") {

                                     $btn .= '<a title="Delete Customer" href="#"><i title="Delete Customer" class="fas fa-trash" style="color: #d52a1a" type="submit" value="Delete"  id="delorder_' . $row->id . '"></i></a>';
                                 }

                                 return $btn;
                             })->addColumn('customer', function ($row) {

                    return $row->firstname . ', ' . $row->lastname;
                })->addColumn('dealer_name', function ($row) {

                    $dealer = User::find($row->dealer);

                    return $dealer->name;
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

            if (@$request->dealer_id == "") {
                $dealer_id = Auth::id();
            } else {
                $dealer_id = $request->dealer_id;
            }
            $parentusercheck = User::find($dealer_id);

            if ($parentusercheck->parent_company == 0) {

                $parentid = $dealer_id;
            } else {

                $parentid = $parentusercheck->parent_company;
            }


            $userids = DB::table('users')
                         ->where('parent_company', $parentid)->pluck('id')->toArray();

            array_push($userids, $parentid);
            $data = DB::table('customers')
                // ->where('customers.dealer', $dealer_id)
                      ->whereIn('customers.dealer', $userids)
                      ->where('in_customer', 1)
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
                             ->addColumn('action', function ($row) use ($request) {

                                 if ($request->assign == "warranty") {

                                 } else {
                                     $btn = '<a  title="Edit Customer"  href="/customer/' . $row->id . '/editcustomer"><i class="fas fa-edit"></i></a>&nbsp;';

                                     if ($row->cust_type == "New") {
                                         $btn .= '<a title="Delete Customer" href="#"><i title="Delete Customer" class="fas fa-trash" style="color: #d52a1a" type="submit" value="Delete"
                                           id="delorder_' . $row->id . '"></i></a>';
                                     }

                                     return $btn;
                                 }

                             })->addColumn('customer', function ($row) {

                    return $row->firstname . ', ' . $row->lastname;
                })
                             ->rawColumns(['action', 'id'])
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

        return view('customer.create',
            compact('countries', 'dealers', 'statustype', 'boattype', 'purchasetime', 'prospectstatus', 'boats',
                'models'));
    }


    public function CreateCustomer()
    {

        $countries = Country::get(["name", "id"]);


        return view('customer.createcustomer', compact('countries'));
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

            'firstname'  => 'required',
            'lastname'   => 'required',
            'country'    => 'required',
            'price_from' => 'required|numeric|min:1',
            'price_to'   => 'required|numeric|gt:price_from',
            'email'      => 'required|email',
            'dealer'     => 'required',
            'cellphone'  => 'required',
        ], [
                'price_from.min' => 'Budget Range Start must be at least :min.',
                'price_to.gt'    => 'Budget Range End should be greater than Budget Range Start.'
            ]

        );

        $tier_id = \Illuminate\Support\Facades\Session::get('tier_id');
        $organizationkey = Session::get('organization_key');
        $tiers = DB::connection('master')->table('tiers')->where('id', $tier_id)->get()->first();
        $max_customer = $tiers->max_customer;
        $sutomer_count = DB::table('customers')->where('customers.delete_status', 0)->where('in_customer',
            1)->get()->count();
        if ($sutomer_count >= $max_customer && $max_customer > 0) {
            return redirect('/customer')->with('error', 'Max Customer Count Exceeded.');
        }

        $input = $request->all();
        $input[ 'cust_type' ] = "New";
        $input[ 'boat_type' ] = json_encode(@$input[ 'boat_type' ]);
        $input[ 'brand_name' ] = json_encode(@$input[ 'brand_name' ]);
        $input[ 'model_name' ] = json_encode(@$input[ 'model_name' ]);
        $input[ 'in_customer' ] = 1;
        $customer = Customer::create($input)->id;
        $name = Auth::user()->name;
        $log = $name . " added new Customer " . $request->input('firstname') . " " . $request->input('email');
        \LogActivity::addToLog($log, $type = 'customer-' . $customer);

        NotificationMessageCenter::adminNotification(Auth::id(), $customer, 'customer', $log);
        if ($input[ 'redirect' ] == 'on') {
            return redirect()->route('customer.index')
                             ->with('success', 'Customer Created successfully.');
        } elseif ($input[ 'redirect' ] == 'off') {
            return redirect()->route('customer.create')->with('success', 'Customer Created successfully.');
        }

        return redirect()->route('customer.index')
                         ->with('success', 'Customer Created successfully.');
    }

    public function StoreCustomer(Request $request)
    {


        $this->validate($request, [
            'firstname' => 'required',
            'lastname'  => 'required',
            'country'   => 'required',
            'state'     => 'required',
            'city'      => 'required',
            'address1'  => 'required',
            'zip'       => 'required',
            'email'     => 'required|email',
        ]);

        $tier_id = \Illuminate\Support\Facades\Session::get('tier_id');
        $organizationkey = Session::get('organization_key');

        $tiers = DB::connection('master')->table('tiers')->where('id', $tier_id)->get()->first();
        $max_customer = $tiers->max_customer;
        $sutomer_count = DB::table('customers')->where('customers.delete_status', 0)->where('in_customer',
            1)->get()->count();

        $input = $request->all();

        $input[ 'cust_type' ] = "New";
        $dealer_id = @$input[ 'dealerselectid' ];
        if ($sutomer_count >= $max_customer && $max_customer > 0 && $dealer_id > 0) {
            // return redirect('/customer/home')->with('error', 'Max Customer Count Exceeded.');
        }

        if ($dealer_id) {
            $input[ 'dealer' ] = $dealer_id;
        } else {
            $input[ 'dealer' ] = Auth::id();
        }
        $input[ 'in_customer' ] = 1;
        $customer = Customer::create($input)->id;
        $name = Auth::user()->name;
        $log = $name . " created new Customer " . $request->input('firstname') . " " . $request->input('email');
        \LogActivity::addToLog($log, $type = 'customer-' . $customer);
        $dlog = "created new Customer " . $request->input('firstname') . " " . $request->input('email');
        \LogActivity::addToLog($log, $type = 'customer-' . $customer);
        if ($dealer_id == "") {
            NotificationMessageCenter::adminNotification(Auth::id(), $customer, 'customer', $log);
            NotificationMessageCenter::userNotification(Auth::id(), $customer, 'customer', $dlog);
        }
        if ($input[ 'redirect' ] == 'on') {
            return redirect()->route('customer.home')
                             ->with('success', 'Customer Created successfully.');
        } elseif ($input[ 'redirect' ] == 'off') {
            return redirect()->route('customer.createcustomer')->with('success', 'Customer Created successfully.');
        }

        return redirect()->route('customer.home')
                         ->with('success', 'Customer Created successfully.');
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
            NotificationMessageCenter::adminNotification(Auth::id(), $us->id, 'customer', $log);

            DB::update('update customers set delete_status=?,updated_at=? where id = ?',
                [
                    1,
                    Carbon::now(),
                    $customer_id
                ]);
        }

        return response()->json($request);

    }

    public function DeleteDealerCustomer(Request $request)
    {

        if ($request->ajax()) {
            $input = $request->all();

            $tid = $input[ 'data' ];
            $tids = explode("_", $tid);
            $customer_id = $tids[ 1 ];
            $us = Customer::find($customer_id);
            $name = Auth::user()->name;

            $log = $name . " Deleted Customer " . $us->firstname;
            $dlog = "Deleted Customer " . $us->firstname;
            \LogActivity::addToLog($log, 'customer-' . $customer_id);
            NotificationMessageCenter::adminNotification(Auth::id(), $us->id, 'customer', $log);
            NotificationMessageCenter::userNotification(Auth::id(), $us->id, 'customer', $dlog);

            DB::update('update customers set delete_status=?,updated_at=? where id = ?',
                [
                    1,
                    Carbon::now(),
                    $customer_id
                ]);
        }

        return response()->json($request);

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
        if ($customer->delete_status == 1) {
            abort(403, 'Please Contact Administrator');
        }
        //   $countries = Country::get(["name", "id"]);
        //   $states = State::get(["name", "id"]);
        //  $city = City::get(["name", "id"]);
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

            if (isset($dealer_list) && is_array($dealer_list) && in_array($customer->dealer, $dealer_list)) {

            } else {
                if (Auth::id() == $customer->dealer) {

                } else {
                    abort(403);
                }
            }
            $dealers = User::whereHas("roles", function ($q) {
                $q->where("name", "Dealer");
            })->wherein('id', $dealer_list)->get();
        }


        $allcustomers = DB::table('customers')->select('id', 'firstname', 'lastname')->where('id', '!=',
            $id)->get()->toArray();

        $products = DB::table('boat_order')
                      ->leftJoin('customer_products', function ($join) {
                          $join->on('customer_products.order_id', '=', 'boat_order.order_id');
                      })
                      ->select('boat_order.*', 'customer_products.date_owned', 'customer_products.id as cpid',
                          'customer_products.customer_id as customer_id')
                      ->where('customer_products.customer_id', $id)
                      ->where('customer_products.transfered_to', 0)
                      ->orderBy('customer_products.updated_at', 'DESC')->paginate(20);;


        $price_from = @$customer->price_from;
        $price_to = @$customer->price_to;
        $data = DB::table('marketplace')
                  ->leftJoin('boat_order', 'marketplace.order_id', '=', 'boat_order.order_id')
                  ->leftJoin('boat_models', 'boat_order.model_id', '=', 'boat_models.id')
                  ->leftJoin('users', 'marketplace.user_id', '=', 'users.id')
                  ->leftJoin('countries', 'users.country', '=', 'countries.id')
                  ->select('marketplace.*',
                      'boat_order.mfg', 'boat_order.year', 'boat_order.model', 'boat_order.color', 'boat_order.engine',
                      'boat_order.user_id', 'boat_models.type', 'boat_models.seating', 'countries.name as country',
                      'users.name as username', 'boat_order.market_price as mp')
                  ->where(function ($query) use ($customer) {
                      if ($customer->price_from > 0) {
                          $query->where('boat_order.market_price', '>=', $customer->price_from);
                      }
                      if ($customer->price_to > 0) {
                          $query->where('boat_order.market_price', '<=', $customer->price_to);
                      }
                      if ($customer->country > 0) {
                          $query->where('countries.name', 'LIKE', '%' . $customer->country . '%');
                      }

                  })
                  ->orderBy('marketplace.updated_at', 'DESC')
                  ->groupBy('marketplace.order_id')
                  ->get()->toArray();


        $marketplaceboats = array();
        foreach ($data as $dat) {

            $marketmedias = DB::table('marketplace_media_attachments')->select('filename')->where('marketplace_media_attachments.order_id',
                $dat->order_id)->offset(0)->limit(3)->get()->toArray();

            $interseredcount = DB::table('marketplace_interested')->where('marketplace_interested.order_id',
                $dat->order_id)->count();
            $organizationkey = Session::get('organization_key');
            $env = env('AWS_SERVER') . '/' . $organizationkey;
            $imagesslider = array();
            foreach ($marketmedias as $marketmedia) {

                $imagepath = $env . '/' . 'marketplace/' . $dat->order_id . '/' . $marketmedia->filename;
                $bucketimage = Storage::disk('s3')->temporaryUrl(
                    $imagepath, Carbon::now()->addMinutes(3)
                );
                $imagesslider[] = $bucketimage;
            }

            $datatoadd = (object)[];

            // $datatoadd->media_attachment_id = $dat->id;
            $datatoadd->order_id = $dat->order_id;
            $datatoadd->mfg = $dat->mfg;
            $datatoadd->year = $dat->year;
            $datatoadd->model = $dat->model;
            $datatoadd->color = $dat->color;
            $datatoadd->engine = $dat->engine;
            $datatoadd->user_id = $dat->user_id;
            $datatoadd->image = $imagesslider;
            $datatoadd->interested = $interseredcount;
            $datatoadd->type = $dat->type;
            $datatoadd->seating = $dat->seating;
            $datatoadd->country = $dat->country;
            $datatoadd->username = $dat->username;
            $datatoadd->market_price = $dat->mp;
            $datatoadd->verified = $dat->verified;


            $marketplaceboats[] = $datatoadd;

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

        $attachments = DB::table('customer_attachments')->select('customer_attachments.*',
            'users.name')->join('users', 'customer_attachments.created_by', '=', 'users.id')
                         ->where('customer_id', $customer->id)
                         ->get()->toArray();

        $product_name = $this->getproductname();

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
                         ->where('boa.user_type', 'customer')
                         ->where('boa.user_id', $id)
                         ->get();


        return view('customer.edit',
            compact('customer', 'dealers', 'products', 'allcustomers', 'marketplaceboats', 'notes', 'customer_logs',
                'statustype', 'boattype', 'purchasetime', 'prospectstatus', 'boats', 'models', 'attachments',
                'product_name', 'assignments'));
    }

    public function editcustomer($id)
    {
        $customer = Customer::find($id);
        // $countries = Country::get(["name", "id"]);
        //  $states = State::get(["name", "id"]);
        // $city = City::get(["name", "id"]);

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

        $allcustomers = DB::table('customers')->select('id', 'firstname', 'lastname')
                          ->where('id', '!=', $id)
            // ->where('customers.dealer', $dealer_id)
                          ->whereIn('customers.dealer', $userids)
                          ->get()->toArray();

        $products = DB::table('boat_order')
                      ->leftJoin('customer_products', function ($join) {
                          $join->on('customer_products.order_id', '=', 'boat_order.order_id');
                      })
                      ->select('boat_order.*', 'customer_products.date_owned')
                      ->where('customer_products.customer_id', $id)
                      ->where('customer_products.transfered_to', 0)
                      ->orderBy('customer_products.updated_at', 'DESC')->paginate(20);;

        $attachments = DB::table('customer_attachments')->select('customer_attachments.*',
            'users.name')->join('users', 'customer_attachments.created_by', '=', 'users.id')
                         ->where('customer_id', $customer->id)
                         ->get()->toArray();
        $product_name = $this->getproductname();

        return view('customer.editcustomer',
            compact('customer', 'products', 'allcustomers', 'attachments', 'product_name'));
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

                'firstname'  => 'required',
                'lastname'   => 'required',
                'country'    => 'required',
                'price_from' => 'required|numeric|min:1',
                'price_to'   => 'required|numeric|gt:price_from',
                'email'      => 'required|email',
                'dealer'     => 'required',
                'cellphone'  => 'required',
            ]
            , [
                'price_from.min' => 'Budget Range Start must be at least :min.',
                'price_to.gt'    => 'Budget Range End should be greater than Budget Range Start.'
            ]
        );
        $input = $request->all();

        $input[ 'boat_type' ] = json_encode(@$input[ 'boat_type' ]);
        $input[ 'brand_name' ] = json_encode(@$input[ 'brand_name' ]);
        $input[ 'model_name' ] = json_encode(@$input[ 'model_name' ]);
        $customer = Customer::find($id);
        $editfirstname = $input[ 'firstname' ] == $customer[ 'firstname' ] ? "" : " <br />Changed First Name From " . $customer[ 'firstname' ] . " To " . $input[ 'firstname' ];
        $editlastname = $input[ 'lastname' ] == $customer[ 'lastname' ] ? "" : " <br />Changed Last Name From " . $customer[ 'lastname' ] . " To " . $input[ 'lastname' ];
        if (@$input[ 'company_owned' ]) {
            $editcompanyowned = $input[ 'company_owned' ] == $customer[ 'company_owned' ] ? "" : " <br />Changed Company Owned From " . $customer[ 'company_owned' ] . " To " . $input[ 'company_owned' ];
        } else {

            $input[ 'company_owned' ] = 0;
            $editcompanyowned = $input[ 'company_owned' ] == $customer[ 'company_owned' ] ? "" : " <br />Changed Company Owned From " . $customer[ 'company_owned' ] . " To " . $input[ 'company_owned' ];
        }
        $editcompanyname = $input[ 'companyname' ] == $customer[ 'companyname' ] ? "" : " <br />Changed Company Name From " . $customer[ 'companyname' ] . " To " . $input[ 'companyname' ];
        $editbirthday = $input[ 'birthday' ] == $customer[ 'birthday' ] ? "" : " <br />Changed Birthday From " . $customer[ 'birthday' ] . " To " . $input[ 'birthday' ];

        $editalt_contact_type = $input[ 'alt_contact_type' ] == $customer[ 'alt_contact_type' ] ? "" : " <br />Changed Alt Contact Type From " . $customer[ 'alt_contact_type' ] . " To " . $input[ 'alt_contact_type' ];

        $editalt_firstname = $input[ 'alt_firstname' ] == $customer[ 'alt_firstname' ] ? "" : " <br />Changed Alt Contact First Name From " . $customer[ 'alt_firstname' ] . " To " . $input[ 'alt_firstname' ];
        $editalt_lastnames = $input[ 'alt_lastname' ] == $customer[ 'alt_lastname' ] ? "" : " <br />Changed Alt Contact Last Name From " . $customer[ 'alt_lastname' ] . " To " . $input[ 'alt_lastname' ];

        $editalt_birthday = $input[ 'alt_birthday' ] == $customer[ 'alt_birthday' ] ? "" : " <br />Changed Alt Contact Birthday From " . $customer[ 'alt_birthday' ] . " To " . $input[ 'alt_birthday' ];


        $editdealer = $input[ 'dealer' ] == $customer[ 'dealer' ] ? "" : " <br />Changed Dealer From " . $customer[ 'dealer' ] . " To " . $input[ 'dealer' ];

        $editcountry = $input[ 'country' ] == $customer[ 'country' ] ? "" : " <br />Changed Country From " . $customer[ 'country' ] . " To " . $input[ 'country' ];

        $editstate = $input[ 'state' ] == $customer[ 'state' ] ? "" : " <br />Changed State From " . $customer[ 'state' ] . " To " . $input[ 'state' ];

        $editcity = $input[ 'city' ] == $customer[ 'city' ] ? "" : " <br />Changed City From " . $customer[ 'city' ] . " To " . $input[ 'city' ];

        $editaddress1 = $input[ 'address1' ] == $customer[ 'address1' ] ? "" : " <br />Changed Address1 From " . $customer[ 'address1' ] . " To " . $input[ 'address1' ];

        $editaddress2 = $input[ 'address2' ] == $customer[ 'address2' ] ? "" : " <br />Changed Address2 From " . $customer[ 'address2' ] . " To " . $input[ 'address2' ];

        $editzip = $input[ 'zip' ] == $customer[ 'zip' ] ? "" : " <br />Changed Postal Code From " . $customer[ 'zip' ] . " To " . $input[ 'zip' ];

        $edithomephone = $input[ 'homephone' ] == $customer[ 'homephone' ] ? "" : " <br />Changed Home Phone From " . $customer[ 'homephone' ] . " To " . $input[ 'homephone' ];

        $editcellphone = $input[ 'cellphone' ] == $customer[ 'cellphone' ] ? "" : " <br />Changed Cell Phone From " . $customer[ 'cellphone' ] . " To " . $input[ 'cellphone' ];

        $editemail = $input[ 'email' ] == $customer[ 'email' ] ? "" : " <br />Changed Email From " . $customer[ 'email' ] . " To " . $input[ 'email' ];

        $editcompanyphone = $input[ 'companyphone' ] == $customer[ 'companyphone' ] ? "" : " <br />Changed Company Phone From " . $customer[ 'companyphone' ] . " To " . $input[ 'companyphone' ];

        $editpricefrom = $input[ 'price_from' ] == $customer[ 'price_from' ] ? "" : " <br />Changed Budget Range Start From " . $customer[ 'price_from' ] . " To " . $input[ 'price_from' ];

        $editpriceto = $input[ 'price_to' ] == $customer[ 'price_to' ] ? "" : " <br />Budget Range End " . $customer[ 'price_to' ] . " To " . $input[ 'price_to' ];

        $editpurchasedate = $input[ 'est_purchase_date' ] == $customer[ 'est_purchase_date' ] ? "" : " <br />Changed Est Purchase Date From " . $customer[ 'est_purchase_date' ] . " To " . $input[ 'est_purchase_date' ];

        $editcontactdate = $input[ 'next_contact_date' ] == $customer[ 'next_contact_date' ] ? "" : " <br />Changed Next Contact Date From " . $customer[ 'next_contact_date' ] . " To " . $input[ 'next_contact_date' ];

        $editstatus = $input[ 'status' ] == $customer[ 'status' ] ? "" : " <br />Changed Status From " . $customer[ 'status' ] . " To " . $input[ 'status' ];

        $editboattype = $input[ 'boat_type' ] == $customer[ 'boat_type' ] ? "" : " <br />Changed Boat Type From " . $customer[ 'boat_type' ] . " To " . $input[ 'boat_type' ];

        if (@$input[ 'demo' ]) {
            $editdemo = $input[ 'demo' ] == $customer[ 'demo' ] ? "" : " <br />Changed Demo From " . $customer[ 'demo' ] . " To " . $input[ 'demo' ];
        } else {

            $input[ 'demo' ] = 0;
            $editdemo = $input[ 'demo' ] == $customer[ 'demo' ] ? "" : " <br />Changed Demo From " . $customer[ 'demo' ] . " To " . $input[ 'demo' ];
        }


        $editkids = $input[ 'kids' ] == $customer[ 'kids' ] ? "" : " <br />Changed Kids From " . $customer[ 'kids' ] . " To " . $input[ 'kids' ];

        $editanimals = $input[ 'animals' ] == $customer[ 'animals' ] ? "" : " <br />Changed Animals From " . $customer[ 'animals' ] . " To " . $input[ 'animals' ];

        $edithistorylocation = $input[ 'holiday_location' ] == $customer[ 'holiday_location' ] ? "" : " <br />Changed History Location From " . $customer[ 'holiday_location' ] . " To " . $input[ 'holiday_location' ];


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


        $log = $name . " Updated Customer " . $customer[ 'firstname' ] . "<br />" . $editfirstname . $editlastname . $editcompanyowned . $editcompanyname . $editbirthday . $editalt_contact_type . $editalt_firstname . $editalt_lastnames . $editalt_birthday . $editdealer . $editcountry . $editstate . $editcity . $editaddress1 . $editaddress2 . $editzip . $edithomephone . $editcellphone . $editcompanyphone . $editemail . $editpricefrom . $editpriceto . $editpurchasedate . $editcontactdate . $editstatus . $editboattype . $editkids . $editanimals . $edithistorylocation . $editbrand . $editmodel . $editsize . $editenginepref . $editcolour . $edituse . $editnon_negotiable . $editpurchase_time . $editcurrent_boat . $editprevious_owned_boat . $editboating_history . $editdemo . $editpricefrom . $editpriceto . $editprospect_status;
        \LogActivity::addToLog($log, 'customer-' . $id);
        NotificationMessageCenter::adminNotification(Auth::id(), $customer->id, 'customer', $log);
        $customer->update($input);

        if ($input[ 'redirect' ] == 'on') {
            return redirect()->route('customer.index')
                             ->with('success', 'Customer Updated successfully.');
        } elseif ($input[ 'redirect' ] == 'off') {
            return redirect('/customer/' . $id . '/edit')->with('success', 'Customer Updated successfully.');
        }

        return redirect()->route('customer.index')
                         ->with('success', 'Customer Updated successfully.');
    }


    public function UpdateCustomer(Request $request, $id)
    {

        $this->validate($request, [
            'firstname' => 'required',
            'lastname'  => 'required',
            'country'   => 'required',
            'state'     => 'required',
            'city'      => 'required',
            'address1'  => 'required',
            'zip'       => 'required',
            'email'     => 'required|email',
        ]);
        $input = $request->all();


        $customer = Customer::find($id);
        $editfirstname = $input[ 'firstname' ] == $customer[ 'firstname' ] ? "" : " <br />Changed First Name From " . $customer[ 'firstname' ] . " To " . $input[ 'firstname' ];
        $editlastname = $input[ 'lastname' ] == $customer[ 'lastname' ] ? "" : " <br />Changed Last Name From " . $customer[ 'lastname' ] . " To " . $input[ 'lastname' ];
        if (@$input[ 'company_owned' ]) {
            $editcompanyowned = $input[ 'company_owned' ] == $customer[ 'company_owned' ] ? "" : " <br />Changed Company Owned From " . $customer[ 'company_owned' ] . " To " . $input[ 'company_owned' ];
        } else {

            $input[ 'company_owned' ] = 0;
            $editcompanyowned = $input[ 'company_owned' ] == $customer[ 'company_owned' ] ? "" : " <br />Changed Company Owned From " . $customer[ 'company_owned' ] . " To " . $input[ 'company_owned' ];
        }
        $editcompanyname = $input[ 'companyname' ] == $customer[ 'companyname' ] ? "" : " <br />Changed Company Name From " . $customer[ 'companyname' ] . " To " . $input[ 'companyname' ];
        $editbirthday = $input[ 'birthday' ] == $customer[ 'birthday' ] ? "" : " <br />Changed Birthday From " . $customer[ 'birthday' ] . " To " . $input[ 'birthday' ];

        $editalt_contact_type = $input[ 'alt_contact_type' ] == $customer[ 'alt_contact_type' ] ? "" : " <br />Changed Alt Contact Type From " . $customer[ 'alt_contact_type' ] . " To " . $input[ 'alt_contact_type' ];

        $editalt_firstname = $input[ 'alt_firstname' ] == $customer[ 'alt_firstname' ] ? "" : " <br />Changed Alt Contact First Name From " . $customer[ 'alt_firstname' ] . " To " . $input[ 'alt_firstname' ];
        $editalt_lastnames = $input[ 'alt_lastname' ] == $customer[ 'alt_lastname' ] ? "" : " <br />Changed Alt Contact Last Name From " . $customer[ 'alt_lastname' ] . " To " . $input[ 'alt_lastname' ];

        $editalt_birthday = $input[ 'alt_birthday' ] == $customer[ 'alt_birthday' ] ? "" : " <br />Changed Alt Contact Birthday From " . $customer[ 'alt_birthday' ] . " To " . $input[ 'alt_birthday' ];


        $editcountry = $input[ 'country' ] == $customer[ 'country' ] ? "" : " <br />Changed Country From " . $customer[ 'country' ] . " To " . $input[ 'country' ];

        $editstate = $input[ 'state' ] == $customer[ 'state' ] ? "" : " <br />Changed State From " . $customer[ 'state' ] . " To " . $input[ 'state' ];

        $editcity = $input[ 'city' ] == $customer[ 'city' ] ? "" : " <br />Changed City From " . $customer[ 'city' ] . " To " . $input[ 'city' ];

        $editaddress1 = $input[ 'address1' ] == $customer[ 'address1' ] ? "" : " <br />Changed Address1 From " . $customer[ 'address1' ] . " To " . $input[ 'address1' ];

        $editaddress2 = $input[ 'address2' ] == $customer[ 'address2' ] ? "" : " <br />Changed Address2 From " . $customer[ 'address2' ] . " To " . $input[ 'address2' ];

        $editzip = $input[ 'zip' ] == $customer[ 'zip' ] ? "" : " <br />Changed Postal Code From " . $customer[ 'zip' ] . " To " . $input[ 'zip' ];

        $edithomephone = $input[ 'homephone' ] == $customer[ 'homephone' ] ? "" : " <br />Changed Home Phone From " . $customer[ 'homephone' ] . " To " . $input[ 'homephone' ];

        $editcellphone = $input[ 'cellphone' ] == $customer[ 'cellphone' ] ? "" : " <br />Changed Cell Phone From " . $customer[ 'cellphone' ] . " To " . $input[ 'cellphone' ];

        $editcompanyphone = $input[ 'companyphone' ] == $customer[ 'companyphone' ] ? "" : " <br />Changed Company Phone From " . $customer[ 'companyphone' ] . " To " . $input[ 'companyphone' ];

        $editemail = $input[ 'email' ] == $customer[ 'email' ] ? "" : " <br />Changed Email From " . $customer[ 'email' ] . " To " . $input[ 'email' ];

        $name = Auth::user()->name;


        $log = $name . " Updated Customer " . $customer[ 'firstname' ] . "<br />" . $editfirstname . $editlastname . $editcompanyowned . $editcompanyname . $editbirthday . $editalt_contact_type . $editalt_firstname . $editalt_lastnames . $editalt_birthday . $editcountry . $editstate . $editcity . $editaddress1 . $editaddress2 . $editzip . $edithomephone . $editcellphone . $editcompanyphone . $editemail;

        $dlog = "Updated Customer " . $customer[ 'firstname' ] . "<br />" . $editfirstname . $editlastname . $editcompanyowned . $editcompanyname . $editbirthday . $editalt_contact_type . $editalt_firstname . $editalt_lastnames . $editalt_birthday . $editcountry . $editstate . $editcity . $editaddress1 . $editaddress2 . $editzip . $edithomephone . $editcellphone . $editcompanyphone . $editemail;
        \LogActivity::addToLog($log, 'customer-' . $id);
        NotificationMessageCenter::adminNotification(Auth::id(), $customer->id, 'customer', $log);
        NotificationMessageCenter::userNotification(Auth::id(), $customer->id, 'customer', $dlog);

        $customer->update($input);

        if ($input[ 'redirect' ] == 'on') {
            return redirect()->route('customer.home')
                             ->with('success', 'Customer Updated successfully.');
        } elseif ($input[ 'redirect' ] == 'off') {
            return redirect('/customer/' . $id . '/editcustomer')->with('success', 'Customer Updated successfully.');
        }

        return redirect()->route('customer.home')
                         ->with('success', 'Customer Updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request, int $id)
    {
        DB::table('customer_products')->where('id', $id)->delete();

        return redirect()->back()->with('success',
            $request[ 'hull_sn' ] . ' Unassigned successfully.')->withInput(['tab' => 'schedule-tab']);
    }


    public function SearchByHullId(Request $request)
    {
        $data = [];

        // Get boat if boat_id is provided
        $boat = !empty($request->boat_id) ? BoatModule::find($request->boat_id) : null;

        // Determine warranty mapping columns
        // Determine warranty mapping columns
        $warrantyMapping = [];
        if ($boat) {
            if (is_string($boat->warranty_mapping)) {
                $warrantyMapping = json_decode($boat->warranty_mapping, true);
            } elseif (is_array($boat->warranty_mapping)) {
                $warrantyMapping = $boat->warranty_mapping; // already array
            }
        }

        if (empty($warrantyMapping)) {
            $warrantyMapping = ['hull_id']; // default
        }


        // Get user (dealer or logged-in)
        $user = !empty($request->dealer_id) ? \App\Models\User::find($request->dealer_id) : Auth::user();
        $userWarranty = json_decode(@$user->warranty) ?? [];

        // Base query
        $query = DB::table('boat_order')->select('order_id', 'mfg', 'year', 'model', 'hull_id', 'engine_no', 'trailer_id')
                   ->whereIn('mfg', $userWarranty)
                   ->where('delete_status', 0);

        if (!empty($request->searchTerm)) {
            // Apply searchTerm to all warranty mapping columns
            $query->where(function ($q) use ($warrantyMapping, $request) {
                foreach ($warrantyMapping as $column) {
                    $q->orWhere($column, 'like', "{$request->searchTerm}%");
                }
            });
        } else {
            // No search term: limit to 10 and check non-null values in warranty columns
            $query->where(function ($q) use ($warrantyMapping) {
                foreach ($warrantyMapping as $column) {
                    $q->orWhereNotNull($column);
                }
            })->limit(10);
        }

        $results = $query->get();

        foreach ($results as $result) {
            // Pick first non-empty value from warranty mapping for display
            $text = null;
            foreach ($warrantyMapping as $column) {
                if (!empty($result->$column)) {
                    $text = $result->$column;
                    break;
                }
            }
            $data[] = [
                'id' => $result->order_id,
                'text' => $text ?? ''
            ];
        }

        return response()->json($data);
    }


    public function SearchHullOrder(Request $request)
    {

        if ($request->hull_id != "") {

            $customer_product = DB::table('customer_products')
                                  ->select('*')->where('hull_id', $request->hull_text)->where('transfered_to',
                    0)->first();
            $html = '';
            if ($customer_product) {

                $boat = DB::table('boat_order')
                          ->select('order_id', 'mfg', 'year', 'model')->where('order_id', $request->hull_id)->first();

                $html .= '<table id="order-details"><tbody><tr><td align="right" style="width: 100px; border: 1px solid #e3e6f0; "><span id="label"><strong>Manufacturer:</strong></span></td><td style="background:#efefef;"><span id="label">' . $boat->mfg . '</span></td></tr><tr><td align="right" style="width: 100px; border: 1px solid #e3e6f0; "><span id="label"><strong>Year:</strong></span></td><td style="background:#efefef; border: 1px solid #fff; border-right: transparent; "><span id="cDDPTCCW_lblFoundModelYear">' . $boat->year . '</span></td></tr><tr><td align="right" style="width: 100px; border: 1px solid #e3e6f0; "><span id="label"><strong>Model:</strong></span></td><td style="background:#efefef;"><span id="cDDPTCCW_lblFoundModel">' . $boat->model . '</span></td></tr><tr><td></td></tr></tbody></table>';

                $customerid = $customer_product->customer_id;
                $customer = DB::table('customers')
                              ->select('*')->where('id', $customerid)->first();

                $html .= "<br /><span style='color: red;' id='duplicate-alert'>This product is currently owned by $customer->firstname,$customer->lastname with an Owned Date of $customer_product->date_owned. If you proceed, the product will be marked Previously Owned by $customer->firstname,$customer->lastname and will then be Delivered to the Customer you choose on the following screens.</span><input type='hidden' id='custid' value='$customerid'><button align='right' type='button' class='btn green-btn' id='product-add-continue'>Continue</button>";

                return response()->json($html);
            } else {
                $boatOrderReceivedForm = DB::table('boat_order_received_form')->select('id',
                    'order_id')->where('order_id', $request->hull_id)->first();
                if ($boatOrderReceivedForm == null) {

                    $route = url("product-orders/$request->hull_id/edit");
                    $html .= 'Received Report not filled, please go to Received Tab of your Boat Order and Submit the report, in order to Deliver the Boat. <a class="btn btn-primary green-btn" href="' . $route . '">Recieved Tab</a>';

                    return response()->json($html);
                }
                $boat = DB::table('boat_order')
                          ->select('order_id', 'mfg', 'year', 'model')->where('order_id', $request->hull_id)->first();
                $html .= '<table><tbody><tr><td align="right" style="width: 100px"><span id="label"><strong>Manufacturer:</strong></span></td><td><span id="label">' . $boat->mfg . '</span></td></tr><tr><td align="right" style="width: 100px"><span id="label"><strong>Year:</strong></span></td><td><span id="cDDPTCCW_lblFoundModelYear">' . $boat->year . '</span></td></tr><tr><td align="right" style="width: 100px"><span id="label"><strong>Model:</strong></span></td><td><span id="cDDPTCCW_lblFoundModel">' . $boat->model . '</span></td></tr><tr><td><button align="right" type="button" class="btn btn-primary" id="product-next">Next</button></td></tr></tbody></table>';

                return response()->json($html);


            }

            /*   $boat = DB::table('boat_order')
                         ->select('order_id', 'mfg', 'year', 'model')->where('order_id', $request->hull_id)->first();

               return $boat;*/

        }

    }


    public function SearchProductOrder(Request $request)
    {


        if ($request->hull_id != "") {

            $product_details = array();
            $boat = DB::table('boat_order')
                      ->select('*')->where('order_id', $request->hull_id)->first();

            $customer = DB::table('customers')
                          ->select('*')->where('id', $request->customer_id)->first();


            $product_details[ 'order_id' ] = $boat->order_id;
            $product_details[ 'dc_id' ] = $boat->dc_id;
            $product_details[ 'mfg_status' ] = $boat->mfg_status;
            $product_details[ 'mfg' ] = $boat->mfg;
            $product_details[ 'year' ] = $boat->year;
            $product_details[ 'model' ] = $boat->model;
            $product_details[ 'color' ] = $boat->color;
            $product_details[ 'unique_id' ] = $boat->unique_id;
            $product_details[ 'hull_id' ] = $boat->hull_id;
            $product_details[ 'ordered_by' ] = $boat->ordered_by;
            $product_details[ 'est_ship' ] = $boat->est_ship;
            $product_details[ 'date_delivered' ] = $boat->date_delivered;

            $product_details[ 'firstname' ] = $customer->firstname . ", " . $customer->lastname;

            $product_details[ 'cust_id' ] = $customer->id;


            return $product_details;

        }

    }


    public function AddProductsCustomer(Request $request)
    {

        $input = $request->all();
        // print_r($input); die;

        $customersproduct = DB::table('customer_products')
                              ->select('id', 'order_id', 'customer_id')
                              ->where('customer_id', $input[ 'customer_id' ])
                              ->where('hull_id', $input[ 'hull_id' ])
                              ->get()->toArray();
        $customer = DB::table('customers')
                      ->select('firstname', 'lastname', 'delete_status')
                      ->where('id', (int)$input[ 'customer_id' ])
                      ->first();
        $finalHullID = $input[ 'hull_id' ];
        $customerName = $customer->firstname . ' ' . $customer->lastname;

        if ($customer->delete_status == 1) {
            abort(403, 'Please Contact Administrator');
        }

        if ($customersproduct) {

            $cid = $customersproduct[ 0 ]->id;
            $customer_id = $customersproduct[ 0 ]->customer_id;


            DB::update('update customer_products set transfered_date=?,transfered_to=?,updated_at=? where id = ?',
                [

                    date('Y-m-d'),
                    0,
                    Carbon::now(),
                    $cid
                ]);

        } else {
            $data = [
                'order_id'    => $input[ 'order_id' ],
                'customer_id' => $input[ 'customer_id' ],
                'hull_id'     => $input[ 'hull_id' ],
                'date_owned'  => $input[ 'date_owned' ],
                'created_at'  => date('Y-m-d H:i:s'),
                'updated_at'  => date('Y-m-d H:i:s'),
            ];

            $insert = DB::table('customer_products')->insertGetId($data);


            DB::update('update customers set cust_type=?,updated_at=? where id = ?',
                [

                    "Customer",
                    Carbon::now(),
                    $input[ 'customer_id' ]
                ]);
        }
        DB::update('update boat_order set mfg_status=?,updated_at=? where order_id = ?',
            [

                "Delivered",
                Carbon::now(),
                $input[ 'order_id' ]
            ]);
        $order_id = $input[ 'order_id' ];
        $us = Customer::find($input[ 'customer_id' ]);
        $name = Auth::user()->name;
        $log = $name . " added Product to Customer " . $us->firstname . " " . $us->email;
        $dcid = DB::table('boat_order')
                  ->where('order_id', $order_id)
                  ->first()
            ->dc_id;

        \OrderLogActivity::OrderaddToLog($log, $type = 'customer-' . $input[ 'customer_id' ], $order_id, $dcid);

        $edit_preferences = DB::table('email_preferences_admin')
            ->select('email')
            ->where('type','boat')
            ->get();

        $emailList = [];

        foreach ($edit_preferences as $value) {
            $emailList[] = trim($value->email);
        }

        $emailBody = "
Boat Delivered To Customer

Order ID: {$input['order_id']}
Hull ID: {$input['hull_id']}

Customer Name: {$us->firstname} {$us->lastname}
Customer Email: {$us->email}

Assigned By: ".Auth::user()->name."
Assigned Date: ".date('Y-m-d')."
";

        foreach ($emailList as $adminEmail) {

            Mail::send([], [], function ($message) use ($adminEmail, $emailBody, $input) {

                $message->to($adminEmail)
                    ->subject("Boat Assigned To Customer - Order ".$input['order_id'])
                    ->setBody(nl2br($emailBody), 'text/html');

            });

        }


            NotificationMessageCenter::adminNotification(Auth::id(), $input[ 'customer_id' ], 'customer', $log);
        $check = \request()->session()->flash('success', 'Product Added successfully.');

        return redirect('/customer/' . $input[ 'customer_id' ] . '/edit')->withInput(['tab' => 'schedule-tab']);


    }

    public function AddProductsDealerCustomer(Request $request)
    {

        $input = $request->all();

        $customersproduct = DB::table('customer_products')
                              ->select('id', 'order_id', 'hull_id')
                              ->where('customer_id', $input[ 'customer_id' ])
                              ->where('hull_id', $input[ 'hull_id' ])
                              ->get()->toArray();

        $customer = DB::table('customers')
                      ->select('firstname', 'lastname', 'delete_status')
                      ->where('id', (int)$input[ 'customer_id' ])
                      ->first();
        $finalHullID = $input[ 'hull_id' ];
        $customerName = $customer->firstname . ' ' . $customer->lastname;

        if ($customer->delete_status == 1) {
            abort(403, 'Please Contact Administrator');
        }

        if ($customersproduct) {

            $cid = $customersproduct[ 0 ]->id;

            DB::update('update customer_products set transfered_date=?,transfered_to=?,updated_at=? where id = ?',
                [

                    "",
                    0,
                    Carbon::now(),
                    $cid
                ]);

        } else {
            $data = [
                'order_id'    => $input[ 'order_id' ],
                'customer_id' => $input[ 'customer_id' ],
                'hull_id'     => $input[ 'hull_id' ],
                'date_owned'  => $input[ 'date_owned' ],
                'created_at'  => date('Y-m-d H:i:s'),
                'updated_at'  => date('Y-m-d H:i:s'),
            ];

            $insert = DB::table('customer_products')->insertGetId($data);


            DB::update('update customers set cust_type=?,updated_at=? where id = ?',
                [

                    "Customer",
                    Carbon::now(),
                    $input[ 'customer_id' ]
                ]);
        }

        DB::update('update boat_order set mfg_status=?,updated_at=? where order_id = ?',
            [

                "Delivered",
                Carbon::now(),
                $input[ 'order_id' ]
            ]);
        $order_id = $input[ 'order_id' ];
        $us = Customer::find($input[ 'customer_id' ]);
        $name = Auth::user()->name;
        $log = $name . " added Product to Customer " . $us->firstname . " " . $us->email;
        $dcid = DB::table('boat_order')
                  ->where('order_id', $order_id)
                  ->first()
            ->dc_id;


        \OrderLogActivity::OrderaddToLog($log, $type = 'customer-' . $input[ 'customer_id' ], $order_id, $dcid);

        if(@$input['dealer_id'] == "") {
            $edit_preferences = DB::table('email_preferences_admin')->select('email')
                                  ->where(['type' => 'boat',])->get()->toArray();
            $email = [];
            foreach ($edit_preferences as $value) {
                $email[] = trim($value->email);
            }
            $send = [
                'email'   => $email,
                'subject' => "HullPlan - Notification for Boat Order ID: $order_id",
                'status'  => 'Delivered',
                'content' => [
                    'order_id'  => $order_id,
                    'user_name' => $name,
                ],
            ];

            //try {
            Mail::send('mail.boat_deliver_customer', $send, function ($message) use ($send) {
                $message->to($send[ 'email' ])->subject($send[ 'subject' ]);
            });

            $emailBody = "
Boat Delivered To Customer

Order ID: {$input['order_id']}
Hull ID: {$input['hull_id']}

Customer Name: {$us->firstname} {$us->lastname}
Customer Email: {$us->email}

Assigned By: ".Auth::user()->name."
Assigned Date: ".date('Y-m-d')."
";

            foreach ($email as $adminEmail) {

                Mail::send([], [], function ($message) use ($adminEmail, $emailBody, $input) {

                    $message->to($adminEmail)
                        ->subject("Boat Assigned To Customer - Order ".$input['order_id'])
                        ->setBody(nl2br($emailBody), 'text/html');

                });

            }

            NotificationMessageCenter::adminNotification(Auth::id(), $input[ 'customer_id' ], 'customer', $log);
            //   NotificationMessageCenter::userNotification(Auth::id(), $customer->id, 'customer-updated');

            //NotificationMessageCenter::adminNotification(Auth::id(), $id, 'news-updated', $request->input('title'), '#schedule');
        }

        $check = \request()->session()->flash('success', 'Product Added successfully.');

        return redirect('/customer/' . $input[ 'customer_id' ] . '/editcustomer')->withInput(['tab' => 'schedule-tab']);


    }

    public function TransferProductOrder(Request $request)
    {

        $input = $request->all();


        $customersproduct = DB::table('customer_products')
                              ->select('id', 'order_id', 'customer_id')
                              ->where('customer_id', $input[ 'customer_id' ])
                              ->where('hull_id', $input[ 'hull_id' ])
                              ->get()->toArray();

        $oldcustomer_id = $input[ 'oldcustomer_id' ];

        if ($customersproduct) {

            $cid = $customersproduct[ 0 ]->id;
            $customer_id = $customersproduct[ 0 ]->customer_id;
            if ($oldcustomer_id != $customer_id) {
                DB::update('update customer_products set transfered_date=?,transfered_to=?,date_owned=?,updated_at=? where id = ?',
                    [

                        Carbon::now(),
                        0,
                        $input[ 'date_owned' ],
                        Carbon::now(),
                        $cid
                    ]);

                DB::update('update customer_products set transfered_date=?,transfered_to=?,updated_at=? where customer_id = ? and hull_id=?',
                    [

                        Carbon::now(),
                        $input[ 'customer_id' ],
                        Carbon::now(),
                        $oldcustomer_id,
                        $input[ 'hull_id' ]
                    ]);

            }

        } else {
            $data = [
                'order_id'    => $input[ 'order_id' ],
                'customer_id' => $input[ 'customer_id' ],
                'hull_id'     => $input[ 'hull_id' ],
                'date_owned'  => $input[ 'date_owned' ],
                'created_at'  => date('Y-m-d H:i:s'),
                'updated_at'  => date('Y-m-d H:i:s'),
            ];

            $insert = DB::table('customer_products')->insertGetId($data);


            DB::update('update customer_products set transfered_date=?,transfered_to=?,updated_at=? where customer_id = ? and hull_id=?',
                [

                    Carbon::now(),
                    $input[ 'customer_id' ],
                    Carbon::now(),
                    $oldcustomer_id,
                    $input[ 'hull_id' ]
                ]);


            DB::update('update customers set cust_type=?,updated_at=? where id = ?',
                [

                    "Customer",
                    Carbon::now(),
                    $input[ 'customer_id' ]
                ]);


        }


        $order_id = $input[ 'order_id' ];
        $old = Customer::find($oldcustomer_id);
        $new = Customer::find($input[ 'customer_id' ]);
        $name = Auth::user()->name;
        $log = $name . " Transfered Product From Customer " . $old->firstname . " " . $old->email . " To Customer " . $new->firstname . " " . $new->email;
        $dcid = DB::table('boat_order')
                  ->where('order_id', $order_id)
                  ->first()
            ->dc_id;


        \OrderLogActivity::OrderaddToLog($log, $type = 'customer-' . $oldcustomer_id, $order_id, $dcid);

        $check = \request()->session()->flash('success', 'Product Transferred successfully.');

        return redirect('/customer/' . $input[ 'customer_id' ] . '/editcustomer')->withInput(['tab' => 'schedule-tab']);

    }

    public function TransferProductDealerOrder(Request $request)
    {

        $input = $request->all();


        $customersproduct = DB::table('customer_products')
                              ->select('id', 'order_id', 'customer_id')
                              ->where('customer_id', $input[ 'customer_id' ])
                              ->where('hull_id', $input[ 'hull_id' ])
                              ->get()->toArray();

        $oldcustomer_id = $input[ 'oldcustomer_id' ];

        if ($customersproduct) {

            $cid = $customersproduct[ 0 ]->id;
            $customer_id = $customersproduct[ 0 ]->customer_id;

            if ($oldcustomer_id != $customer_id) {

                DB::update('update customer_products set transfered_date=?,transfered_to=?,updated_at=? where id = ?',
                    [

                        Carbon::now(),
                        0,
                        Carbon::now(),
                        $cid
                    ]);

                DB::update('update customer_products set transfered_date=?,transfered_to=?,updated_at=? where customer_id = ? and hull_id=?',
                    [

                        Carbon::now(),
                        $input[ 'customer_id' ],
                        Carbon::now(),
                        $oldcustomer_id,
                        $input[ 'hull_id' ]
                    ]);
            }

        } else {
            $data = [
                'order_id'    => $input[ 'order_id' ],
                'customer_id' => $input[ 'customer_id' ],
                'hull_id'     => $input[ 'hull_id' ],
                'date_owned'  => $input[ 'date_owned' ],
                'created_at'  => date('Y-m-d H:i:s'),
                'updated_at'  => date('Y-m-d H:i:s'),
            ];

            $insert = DB::table('customer_products')->insertGetId($data);


            DB::update('update customer_products set transfered_date=?,transfered_to=?,updated_at=? where customer_id = ? and hull_id=?',
                [

                    Carbon::now(),
                    $input[ 'customer_id' ],
                    Carbon::now(),
                    $oldcustomer_id,
                    $input[ 'hull_id' ]
                ]);


            DB::update('update customers set cust_type=?,updated_at=? where id = ?',
                [

                    "Customer",
                    Carbon::now(),
                    $input[ 'customer_id' ]
                ]);


        }


        $order_id = $input[ 'order_id' ];
        $old = Customer::find($oldcustomer_id);
        $new = Customer::find($input[ 'customer_id' ]);
        $name = Auth::user()->name;
        $log = $name . " Transfered Product From Customer " . $old->firstname . " " . $old->email . " To Customer " . $new->firstname . " " . $new->email;
        $dcid = DB::table('boat_order')
                  ->where('order_id', $order_id)
                  ->first()
            ->dc_id;


        \OrderLogActivity::OrderaddToLog($log, $type = 'customer-' . $oldcustomer_id, $order_id, $dcid);

        $check = \request()->session()->flash('success', 'Product Transferred successfully.');

        return redirect('/customer/' . $oldcustomer_id . '/edit')->withInput(['tab' => 'schedule-tab']);

    }

    public function TransferProductDealers()
    {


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

        $allcustomers = DB::table('customers')->select('id', 'firstname', 'lastname')
            //->where('customers.dealer',$dealer_id)
                          ->whereIn('customers.dealer', $userids)
                          ->get()->toArray();


        return view('customer.transfercustomer',
            compact('allcustomers'));

    }

    public function TransferProductCustomers()
    {


        $dealer_id = Auth::id();
        $allcustomers = DB::table('customers')->select('id', 'firstname', 'lastname')->get()->toArray();


        return view('customer.transfer',
            compact('allcustomers'));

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
            $insert = DB::table('customer_notes')->insertGetId($data);


            $name = Auth::user()->name;
            $log = $name . " added new Note to Customer  ID : " . $request->customer_id . " Note:  " . $note_desc;
            \LogActivity::addToLog($log, $type = 'customer-' . $request->customer_id);

            return DB::table('customer_notes')
                     ->select('customer_notes.*', 'users.name')
                     ->join('users', 'customer_notes.created_from', '=', 'users.id')
                     ->where('customer_notes.id', $insert)->first();

        }


    }

    public function SendNoteEmail(Request $request)
    {

        if ($request->ajax()) {


            $note_id = $request->note_id;
            $notes = DB::table('customer_notes')->select('customer_notes.*')->where('customer_notes.id',
                $note_id)->first();
            $user_id = $notes->user_id;
            $customer_id = $notes->customer_id;
            $note_desc = $notes->notes;

            $edit_preferences = DB::table('email_preferences_user')->select('email')
                                  ->where(['type' => 'boat', 'user_id' => $notes->user_id])->get()->toArray();
            $email = [];
            foreach ($edit_preferences as $value) {
                $email[] = trim($value->email);
            }
            if (Auth::user()->hasRole(['Admin', 'SuperAdmin']) || Auth::user()->hasRole('master')) {
                $emailId = DB::table('users')->select('id', 'email', 'name', 'parent_company')
                             ->where('id', $user_id)->first();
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
                    'email'   => $email,
                    'name'    => $emailId->name,
                    'subject' => "HullPlan - Customer ID: $customer_id New Note Added",
                    'message' => '<div>Hey ' . ucfirst($emailId->name) . ',</div><br>
                                <div>Customer ID: ' . $customer_id . '.</div>
                                <div>Notes Added by ' . Auth::user()->name . ': ' . $note_desc . '</div><br>
                                <div>Please log in to ' . env('APP_URL') . ' for more details. </div>
                                <br><div>Regards,</div>
                                <div>HullPlan Team</div>',
                    'content' => [
                        'user_name'      => $emailId->email,
                        'customer_id'    => $customer_id,
                        'notes'          => $note_desc,
                        'notes_added_by' => Auth::user()->name,
                    ],
                ];
                Mail::send([], [], function ($message) use ($send) {
                    $message->to($send[ 'email' ])
                            ->subject($send[ 'subject' ])->addPart($send[ 'message' ], 'text/html');
                });
                EmailLogs::sendLogs($emailId->id, $notes->customer_id, 'part', $send[ 'email' ], $send[ 'subject' ],
                    $send[ 'message' ]);
//                Mail::send('mail.part_notes_admin', $send, function ($message) use ($send) {
//                    $message->to($send[ 'email' ])->subject($send[ 'subject' ]);
//                });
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
                                      ->where(['type' => 'part'])->get()->toArray();
                $email = [];
                foreach ($edit_preferences as $value) {
                    $email[] = trim($value->email);
                }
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
                    'email'   => $email,
                    'name'    => 'Team',
                    'subject' => "HullPlan Customer ID: $customer_id New Notes Added",
                    'content' => [
                        'user_name'      => $emailId->email,
                        'customer_id'    => $customer_id,
                        'notes'          => $note_desc,
                        'notes_added_by' => $emailId->name,
                    ],
                ];
                Mail::send('mail.customer_notes_user', $send, function ($message) use ($send) {
                    $message->to($send[ 'email' ])->subject($send[ 'subject' ]);
                });
            }
        }

    }

    public function DeleteNotes(Request $request)
    {


        if ($request->ajax()) {


            $note_id = $request->note_id;
            $customer_id = $request->customer_id;
            DB::table('customer_notes')
              ->where('id', $note_id)
              ->where('customer_id', $customer_id)
              ->delete();
            $name = Auth::user()->name;
            $log = $name . " Deleted  Note from Customer ID : " . $customer_id . " Note id :  " . $note_id;
            \LogActivity::addToLog($log, $type = 'customer-' . $request->customer_id);

            return response()->json(['success' => '1']);

        }
    }

    public function MoveToCRM(Request $request)
    {
        if ($request->ajax()) {
            $input = $request->all();


            $customer_id = $input[ 'customer_id' ];
            if ($customer_id > 0) {


                DB::update('update customers set in_crm=?,updated_at=? where id = ?',
                    [

                        1,
                        Carbon::now(),
                        $customer_id
                    ]);

                $name = Auth::user()->name;

                $log = $name . " Moved Customer To CRM ID:" . $customer_id;
                \LogActivity::addToLog($log, 'customer-' . $customer_id);

                return response()->json(['success' => '1']);
            }

        }


    }

    public function RemoveFromCRM(Request $request)
    {
        if ($request->ajax()) {
            $input = $request->all();


            $customer_id = $input[ 'customer_id' ];
            if ($customer_id > 0) {


                DB::update('update customers set in_crm=?,updated_at=? where id = ?',
                    [

                        0,
                        Carbon::now(),
                        $customer_id
                    ]);

                $name = Auth::user()->name;

                $log = $name . " Removed Customer From CRM ID:" . $customer_id;
                \LogActivity::addToLog($log, 'customer-' . $customer_id);

                return response()->json(['success' => '1']);
            }

        }


    }


    public function dropzoneStore(Request $request)
    {

        // print_r($request); die;
        $maxFiles = DB::table('customer_attachments')->where(['customer_id' => $request->customer_iddropzone])->count();
        if ($maxFiles > 14) {
            return response('Files cannot be more than 15', 422);
        }
        $organizationkey = Session::get('organization_key');
        $env = env('AWS_SERVER') . '/' . $organizationkey;
        $userid = DB::table('customers')
                    ->where('id', $request->customer_iddropzone)
                    ->first()
            ->dealer;
        $image = $request->file('file');
        $fileInfo = $image->getClientOriginalName();
        $filename = pathinfo($fileInfo, PATHINFO_FILENAME);
        $extension = pathinfo($fileInfo, PATHINFO_EXTENSION);
        $file_name = $filename . '-' . time() . '.' . $extension;
        //  $image->move(public_path('uploads/gallery'),$file_name);
        Storage::disk('s3')->put($env . '/customerattachments/' . $request->customer_iddropzone . '/' . $file_name,
            file_get_contents($image));

        $imageUpload = new CustomerAttachments();
        $imageUpload->customer_id = $request->customer_iddropzone;
        $imageUpload->created_by = Auth::id();
        $imageUpload->user_id = $userid;


        $imageUpload->original_filename = $fileInfo;
        $imageUpload->filename = $file_name;
        $imageUpload->save();

        $insert = DB::getPdo()->lastInsertId();

        $lastinsert = DB::table('customer_attachments')
                        ->select('customer_attachments.*', 'users.name')
                        ->join('users', 'customer_attachments.created_by', '=', 'users.id')
                        ->where('customer_attachments.id', $insert)->first();


        $name = Auth::user()->name;
        $log = $name . " added new Document <b>Customer ID: " . $request->customer_iddropzone . "</b><br>Name:  " . $file_name . '';
        \OrderLogActivity::OrderaddToLog($log, $type = 'customer-' . $request->customer_iddropzone,
            $request->customer_iddropzone);

        return response()->json(['success' => $file_name, 'lastinsert' => $lastinsert]);
    }


    public function GetAttachments(Request $request)
    {

        if ($request->ajax()) {
            $input = $request->all();

            $images = DB::table('customer_attachments')
                        ->where('id', $input[ 'customer_attachment_id' ])
                        ->get()->first();
            $organizationkey = Session::get('organization_key');
            $env = env('AWS_SERVER') . '/' . $organizationkey;

            $imagepath = $env . '/customerattachments/' . $images->customer_id . '/' . $images->filename;
            $bucketimage = Storage::disk('s3')->temporaryUrl(
                $imagepath, Carbon::now()->addMinutes(2)
            );

            return $bucketimage;

        }


    }


    public function DeleteAttachmentCustomer(Request $request)
    {
        if ($request->ajax()) {
            $image = DB::table('customer_attachments')
                       ->select('*')
                       ->where(['id' => $request->attachment_id])
                       ->first();
            $attachment_id = $request->attachment_id;
            $customer_id = $request->customer_id;

            $log = Auth::user()->name . " has Deleted the Document <b>Customer ID: " . $request->customer_id . "</b>
                    <br>Image Name: <b>$image->original_filename</b>";

            $organizationkey = Session::get('organization_key');
            Storage::disk('s3')->delete(env('AWS_SERVER') . '/' . $organizationkey . '/customerattachments/' . $customer_id . '/' . $image->filename);
            DB::table('customer_attachments')
              ->where('id', $attachment_id)
              ->where('customer_id', $customer_id)
              ->delete();
            \OrderLogActivity::OrderaddToLog($log, 'customer-' . $request->customer_id, $request->customer_id);

            return response()->json($request);
        }
    }


    public function DownloadAll($id)
    {
        $file = DB::table('customer_attachments')
                  ->select('*')
                  ->where('customer_id', $id)
            //->where('user_id', Auth::id())
                  ->first();

        if ($file) {
            $user = Auth::user();
            $organizationkey = Session::get('organization_key');
            $directoryname = env('AWS_SERVER') . '/' . $organizationkey . '/customerattachments/' . $id;

            $allfiles = Storage::disk('s3')->allFiles($directoryname);

            $function = function ($image) {
                return Storage::disk('s3')->temporaryUrl(
                    $image, Carbon::now()->addMinutes(2)
                );
            };

            $images = Storage::disk('s3')->allFiles($directoryname);


            $zip = new ZipArchive;

            $fileName = "customerdocuments_" . $id . '.zip';
            $s3 = Storage::disk('s3');
            $client = $s3->getDriver()->getAdapter()->getClient();
            // $filepath = env('AWS_SERVER') . '/parts/' . $id . '/*';
            if ($zip->open(public_path($fileName), ZipArchive::CREATE) === true) {
                $organizationkey = Session::get('organization_key');
                foreach ($images as $image) {

                    $ims = explode("/", $image);

                    $imagename = end($ims);

                    $filepath = env('AWS_SERVER') . '/' . $organizationkey . '/customerattachments/' . $id . "/" . $imagename;

                    $zip->addFromString(($imagename), Storage::disk('s3')->get($filepath));


                }

                $zip->close();

                // header('Content-disposition: attachment; filename='.$fileName.'.zip');

                header('Pragma: public');
                header('Expires: -1');
                header('Cache-Control: public, must-revalidate, post-check=0, pre-check=0');
                header('Content-Transfer-Encoding: binary');
                header("Content-Disposition: attachment; filename=$fileName");
                header("Content-Type: application/zip");
                header("Content-Length: " . filesize($fileName));
                header("Content-Description: File Transfer");

                header('Content-type: application/zip');


            }


            if (file_exists($fileName)) {


                return response()->download(public_path($fileName));

                // \File::delete(public_path($fileName));
                //  unlink(public_path($fileName));

            }

            return ['status' => 'file does not exist'];
        }

        return ['status' => 'file does not exist'];


    }

    public function GetMatchedBoats(Request $request)
    {
        $input = $request->all();

        $customer_id = $input[ 'customer_id' ];

        $customer = Customer::find($customer_id);

        $data = DB::table('marketplace')
                  ->leftJoin('boat_order', 'marketplace.order_id', '=', 'boat_order.order_id')
                  ->leftJoin('boat_models', 'boat_order.model_id', '=', 'boat_models.id')
                  ->leftJoin('users', 'marketplace.user_id', '=', 'users.id')
                  ->leftJoin('countries', 'users.country', '=', 'countries.id')
                  ->select('marketplace.*',
                      'boat_order.mfg', 'boat_order.year', 'boat_order.model', 'boat_order.color', 'boat_order.engine',
                      'boat_order.user_id', 'boat_models.type', 'boat_models.seating', 'countries.name as country',
                      'users.name as username', 'boat_order.market_price as mp')
                  ->where(function ($query) use ($customer) {
                      if ($customer->price_from > 0) {
                          $query->where('boat_order.market_price', '>=', $customer->price_from);
                      }
                      if ($customer->price_to > 0) {
                          $query->where('boat_order.market_price', '<=', $customer->price_to);
                      }
                      if ($customer->country > 0) {
                          $query->where('countries.name', 'LIKE', '%' . $customer->country . '%');
                      }

                  })
                  ->orderBy('marketplace.updated_at', 'DESC')
                  ->groupBy('marketplace.order_id')
                  ->get()->toArray();


        $marketplaceboats = array();
        foreach ($data as $dat) {

            $marketmedias = DB::table('marketplace_media_attachments')->select('filename')->where('marketplace_media_attachments.order_id',
                $dat->order_id)->offset(0)->limit(3)->get()->toArray();

            $interseredcount = DB::table('marketplace_interested')->where('marketplace_interested.order_id',
                $dat->order_id)->count();
            $organizationkey = Session::get('organization_key');
            $env = env('AWS_SERVER') . '/' . $organizationkey;
            $imagesslider = array();
            foreach ($marketmedias as $marketmedia) {

                $imagepath = $env . '/' . 'marketplace/' . $dat->order_id . '/' . $marketmedia->filename;
                $bucketimage = Storage::disk('s3')->temporaryUrl(
                    $imagepath, Carbon::now()->addMinutes(3)
                );
                $imagesslider[] = $bucketimage;
            }

            $datatoadd = (object)[];

            // $datatoadd->media_attachment_id = $dat->id;
            $datatoadd->order_id = $dat->order_id;
            $datatoadd->mfg = $dat->mfg;
            $datatoadd->year = $dat->year;
            $datatoadd->model = $dat->model;
            $datatoadd->color = $dat->color;
            $datatoadd->engine = $dat->engine;
            $datatoadd->user_id = $dat->user_id;
            $datatoadd->image = $imagesslider;
            $datatoadd->interested = $interseredcount;
            $datatoadd->type = $dat->type;
            $datatoadd->seating = $dat->seating;
            $datatoadd->country = $dat->country;
            $datatoadd->username = $dat->username;
            $datatoadd->market_price = $dat->mp;
            $datatoadd->verified = $dat->verified;


            $marketplaceboats[] = $datatoadd;

        }

        $html = '';

        $j = 1;
        foreach ($marketplaceboats as $value => $option) {
            $html .= '<div class="col-md-6 col-lg-4 mb-4 mb-lg-0" id="marketplace-box">
                                        <div class="card">
                                            <div class="d-flex justify-content-between p-3">
                                                <p class="lead mb-0">' . $option->mfg . $option->year . $option->model;

            if ($option->verified == 1) {
                $html .= '<span class="verifiedlabel">Verified</span>';
            }
            $html .= '</p>
                                            </div>


                                            <!--slider-->
                                            <div id="demo' . $j . '" class="carousel slide" data-ride="carousel">

                                                <!-- Indicators -->
                                                <ul class="carousel-indicators">';
            $imagecount = count($option->image);
            if ($imagecount > 0) {
                for ($k = 0; $k < $imagecount; $k++) {
                    if ($k == 0) {
                        $a = "active";
                    } else {
                        $a = "";
                    }

                    $html .= '<li data-target="#demo' . $j . '" data-slide-to=""
                                                        class="' . $a . '"></li>';

                }
            }
            $html .= '</ul>
                                                <div class="carousel-inner">';
            $i = 1;
            foreach ($option->image as $img) {
                if ($i == 1) {
                    $a = "active";
                } else {
                    $a = "";
                }
                $html .= '<div class="carousel-item ' . $a . '">
                                                            <img src="' . $img . '">
                                                        </div>';
                $i++;
            }

            $html .= '</div>
                                                <!-- Left and right controls -->
                                                <a class="carousel-control-prev" href="#demo' . $j . '" data-slide="prev">
                                                    <span class="carousel-control-prev-icon"></span>
                                                </a>
                                                <a class="carousel-control-next" href="#demo' . $j . '" data-slide="next">
                                                    <span class="carousel-control-next-icon"></span>
                                                </a>
                                            </div>

                                            <!--slider-->


                                            <div class="card-body">

                                                <div class="d-flex justify-content-between mb-3 marketplace-text">
                                                    <h5 class="mb-0">Order ID</h5>
                                                    <h5 class="text-dark mb-0">' . $option->order_id . '</h5>
                                                </div>
                                                <div class="d-flex justify-content-between mb-3  marketplace-text">
                                                    <h5 class="mb-0">User</h5>
                                                    <h5 class="text-dark mb-0">' . $option->username . '</h5>
                                                </div>
                                                <div class="d-flex justify-content-between mb-3 marketplace-text">
                                                    <h5 class="mb-0">Type</h5>
                                                    <h5 class="text-dark mb-0">' . $option->type . '</h5>
                                                </div>

                                                <div class="d-flex justify-content-between mb-3  marketplace-text">
                                                    <h5 class="mb-0">Engine</h5>
                                                    <h5 class="text-dark mb-0">' . $option->engine . '</h5>
                                                </div>

                                                <div class="d-flex justify-content-between mb-3 marketplace-text">
                                                    <h5 class="mb-0">Color</h5>
                                                    <h5 class="text-dark mb-0">' . $option->color . '</h5>
                                                </div>

                                                <div class="d-flex justify-content-between mb-3 marketplace-text">
                                                    <h5 class="mb-0">Seating</h5>
                                                    <h5 class="text-dark mb-0">' . $option->seating . '</h5>
                                                </div>

                                                <div class="d-flex justify-content-between mb-3 marketplace-text">
                                                    <h5 class="mb-0">Country</h5>
                                                    <h5 class="text-dark mb-0">' . $option->country . '</h5>
                                                </div>

                                                <div class="d-flex justify-content-between mb-3 marketplace-text">
                                                    <h5 class="mb-0">Marketplace Price</h5>
                                                    <h5 class="text-dark mb-0">' .
                "$" . number_format((float)$option->market_price, 2, ' . ', '') . '</h5>
                                                </div>
                                                <div class="d-flex justify-content-between mb-3">
                                                    <a type="button" href="/marketplaceadmin/' . $option->order_id . '"
                                                       class="btn green-btn">View more
                                                    </a>

                                                </div>
                                            </div>
                                        </div>
                                    </div>';
            $j++;

        }

        return response()->json($html);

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


}
