<?php

namespace App\Http\Controllers;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Modules\BoatModule\Entities\BoatModels;
use Modules\BoatModule\Entities\BoatModule;
use Modules\BoatModule\Entities\BoatYears;
use App\Http\Controllers\EmailTemplatesController;
use Illuminate\Support\Facades\Session;

class MarketPlaceAdmin extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    function __construct()
    {
        $this->middleware('permission:marketplace-admin', ['only' => ['index', 'show']]);

    }

    public function index()
    {

        $assigned_dealers = DB::table('users_dealer_mapping')->select('*')->where('user_id', '=',
            Auth::id())->first();
        $dealer_list = json_decode(@$assigned_dealers->dealers);
        if ($dealer_list) {

        } else {
            $dealer_list = array();
        }
        if (Auth::user()->hasRole('SuperAdmin') || Auth::user()->hasRole('master')) {

            $data = DB::table('marketplace')
                      ->leftJoin('boat_order', 'marketplace.order_id', '=', 'boat_order.order_id')
                      ->leftJoin('boat_models', 'boat_order.model_id', '=', 'boat_models.id')
                      ->leftJoin('users', 'marketplace.user_id', '=', 'users.id')
                      ->leftJoin('countries', 'users.country', '=', 'countries.id')
                      ->select('marketplace.*',
                          'boat_order.mfg', 'boat_order.year', 'boat_order.model', 'boat_order.color',
                          'boat_order.engine',
                          'boat_order.user_id', 'boat_models.type', 'boat_models.seating', 'countries.name as country',
                          'users.name as username', 'boat_order.market_price as mp')
                      ->orderBy('marketplace.updated_at', 'DESC')
                      ->groupBy('marketplace.order_id')
                      ->get()->toArray();
        } else {

            $authuser = Auth::user();
            $adminboats = $authuser->boats;
            $admindata = json_decode($adminboats, true) ?? []; // Decode JSON (or set empty array)
            $boatsname = BoatModule::wherein('id', $admindata)->pluck('name')->all();

            $data = DB::table('marketplace')
                      ->leftJoin('boat_order', 'marketplace.order_id', '=', 'boat_order.order_id')
                      ->leftJoin('boat_models', 'boat_order.model_id', '=', 'boat_models.id')
                      ->leftJoin('users', 'marketplace.user_id', '=', 'users.id')
                      ->leftJoin('countries', 'users.country', '=', 'countries.id')
                      ->select('marketplace.*',
                          'boat_order.mfg', 'boat_order.year', 'boat_order.model', 'boat_order.color',
                          'boat_order.engine',
                          'boat_order.user_id', 'boat_models.type', 'boat_models.seating', 'countries.name as country',
                          'users.name as username', 'boat_order.market_price as mp')
                      ->whereIn('marketplace.user_id', $dealer_list)
                      ->wherein('boat_order.mfg', $boatsname)
                      ->orderBy('marketplace.updated_at', 'DESC')
                      ->groupBy('marketplace.order_id')
                      ->get()->toArray();

        }

        $marketplaceboats = array();
        foreach ($data as $dat) {


            $boatname = $dat->mfg;

            $parentusercheck = User::find($dat->user_id);


            $retailper = 0;
            $retailbaseper = 0;
            $retailengineper = 0;

            // Get existing boat base percentage data (stored as JSON in the database)

            $product_retail_percentage = $parentusercheck->product_retail_percentage ?? [];

            $product_base_retail_percentage = $parentusercheck->product_base_retail_percentage ?? [];

            $product_engine_retail_percentage = $parentusercheck->product_engine_retail_percentage ?? [];




            $boat_modules = DB::table('boat_modules')
                              ->where('name', 'LIKE', '%' . $boatname . '%')->get()->first();

            $boat_id = $boat_modules->id;

            $retailper = @$product_retail_percentage[ $boat_id ] ?? 0;

            $retailbaseper = @$product_base_retail_percentage[ $boat_id ] ?? 0;

            $retailengineper = @$product_engine_retail_percentage[ $boat_id ] ?? 0;


            $total_final_retail_price = 0;



            $order = DB::table('boat_order')
                       ->select('boat_order.*')
                       ->where('order_id', $dat->order_id)
                       ->first();

            $modelId = $order->model_id;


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


            $userselect = $jsonData;
            $selecteduseroptions = [];
            $pricewithdata = [];
            $child_retail_price = 0;
            $parent_retail_price = 0;
            foreach ($userselect as $usersel) {


                if ($usersel == @$boattrailerid) {

                    $childselected = DB::table('boat_order_child_product_trailer_option')
                                       ->where('order_id', $order->order_id)->get()->first();

                    $userchildselectedoptions = json_decode($childselected->data);

                    $parent_model_options_id = $childselected->child_model_options_id;


                    $queryForBasePrice = DB::table('boat_models_options_specifications')->select('*')->where('id',
                        $parent_model_options_id)->first();


                    $base_priceretail = $queryForBasePrice->retail_price;

                    $final_base_price_retail = ($retailper / 100) * $base_priceretail;

                    $childretailbaseprice = $base_priceretail + $final_base_price_retail;

                    foreach ($userchildselectedoptions as $usersel) {


                        $priceDB = DB::table('boat_child_models_options_specifications')
                                     ->select('retail_price', 'dealer_cost', 'child_model_options_id',
                                         'description')->where('id',
                                $usersel->id)->get()->first();


                        if ($retailper >= 0) {

                            $priceDBretailpercent = ($retailper / 100) * $priceDB->retail_price;

                            $newpriceretail = (float)($priceDB->retail_price + $priceDBretailpercent);


                        }

                        $child_retail_price += $newpriceretail;

                    }

                    $total_final_retail_price = $total_final_retail_price + $child_retail_price + $childretailbaseprice;

                } else {

                    $queryForBasePrice = DB::table('boat_models')->select('*')->where('id', $modelId)->first();

                    $base_priceretail = $queryForBasePrice->retail_price;

                    $final_base_price_retail = ($retailbaseper / 100) * $base_priceretail;

                    $reatailbaseprice = $final_base_price_retail + $base_priceretail;

                    $priceDB = DB::table('boat_models_options_specifications')
                                 ->leftJoin('boat_models_options', 'boat_models_options.id', '=',
                                     'boat_models_options_specifications.model_options_id')
                                 ->select('boat_models_options_specifications.*', 'boat_models_options.name')
                                 ->where('boat_models_options_specifications.id', $usersel)->get()->first();


                    $enginename = $priceDB->name;
                    $enchinecheck = strpos($enginename, "Engine");
                    if ($enchinecheck == true) {


                        $retailpercent = ($retailengineper / 100) * (float)$priceDB->retail_price;

                        $retailprice = ((float)$priceDB->retail_price + $retailpercent);


                    } else {


                        $retailpercent = ($retailper / 100) * (float)$priceDB->retail_price;

                        $retailprice = ((float)$priceDB->retail_price + $retailpercent);

                    }

                    $parent_retail_price += $retailprice;

                }

            }
            $total_final_retail_price = $total_final_retail_price + $child_retail_price + @$reatailbaseprice;

            $marketmedias = DB::table('marketplace_media_attachments')
                              ->select('filename')
                              ->where('marketplace_media_attachments.order_id', $dat->order_id)
                              ->orderBy('id', 'DESC')
                              ->offset(0)
                              ->limit(3)
                              ->get()->toArray();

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


            $allcustomers = DB::table('customers')->select('id', 'firstname', 'lastname', 'price_from',
                'price_to')->where('country', 'LIKE', '%' . $dat->country . '%')->get()->toArray();


            $i = 0;
            foreach ($allcustomers as $allcustomer) {
                $price_from = $allcustomer->price_from;
                $price_to = $allcustomer->price_to;
                if ($dat->mp >= $price_from && $dat->mp <= $price_to) {

                } else {
                    unset($allcustomers[ $i ]);

                }
                $i++;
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
            $datatoadd->market_retailprice = $total_final_retail_price;
            $datatoadd->verified = $dat->verified;
            $datatoadd->allcustomers = $allcustomers;


            $marketplaceboats[] = $datatoadd;

        }

        if (Auth::user()->hasRole('SuperAdmin') || Auth::user()->hasRole('master')) {

            $boats = BoatModule::get(["name", "id"]);
        } else {

            $authuser = Auth::user();
            $adminboats = $authuser->boats;
            $admindata = json_decode($adminboats, true) ?? []; // Decode JSON (or set empty array)
            $boats = BoatModule::wherein('id', $admindata)->get();
        }
        $years = BoatYears::groupBy('year')->orderBy('year', 'desc')->get(["year", "id"]);
        $models = BoatModels::groupBy('name')->get(["name", "id"]);
        $countries = DB::table('countries')->select('id', 'name')->get();

        $seatings = DB::table('boat_models')
                      ->select('boat_models.seating')
                      ->where('boat_models.seating', '!=', '')
                      ->groupBy('boat_models.seating')
                      ->get()->toArray();

        $filterprices = DB::table('boat_order')
                          ->select(\DB::raw('MIN(market_price) AS fromprice, MAX(market_price) AS toprice'))
                          ->get()->toArray();

        return view('marketplace.admin.index', compact('marketplaceboats', 'boats',
            'years', 'models', 'seatings', 'countries', 'filterprices'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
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
        $order = DB::table('boat_order')
                   ->select('boat_order.*')
                   ->where('order_id', $id)
                   ->first();

        $userId = $order->user_id;

        $assigned_dealers = DB::table('users_dealer_mapping')->select('*')->where('user_id', '=', Auth::id())->first();
        $dealer_list = json_decode(@$assigned_dealers->dealers);
        if ($dealer_list) {

        } else {
            $dealer_list = array();
        }

        if (Auth::user()->hasRole('SuperAdmin') || Auth::user()->hasRole('master')) {

            //DO Nothing
        } else {

            if (isset($dealer_list) && is_array($dealer_list) && in_array($userId, $dealer_list)) {

            } else {
                abort(403);
            }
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

        $boatname = $order->mfg;



        $retailper = 0;
        $retailbaseper = 0;
        $retailengineper = 0;

        // Get existing boat base percentage data (stored as JSON in the database)

        $product_retail_percentage = $parentusercheck->product_retail_percentage ?? [];

        $product_base_retail_percentage = $parentusercheck->product_base_retail_percentage ?? [];

        $product_engine_retail_percentage = $parentusercheck->product_engine_retail_percentage ?? [];




        $boat_modules = DB::table('boat_modules')
                          ->where('name', 'LIKE', '%' . $boatname . '%')->get()->first();

        $boat_id = $boat_modules->id;

        $retailper = @$product_retail_percentage[ $boat_id ] ?? 0;

        $retailbaseper = @$product_base_retail_percentage[ $boat_id ] ?? 0;

        $retailengineper = @$product_engine_retail_percentage[ $boat_id ] ?? 0;

        $total_final_retail_price = 0;




        $modelId = $order->model_id;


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


        $userselect = $jsonData;
        $selecteduseroptions = [];
        $pricewithdata = [];
        $child_retail_price = 0;
        $parent_retail_price = 0;
        $boatdetails = [];
        $boatarts = [];
        foreach ($userselect as $usersel) {


            if ($usersel == @$boattrailerid) {

                $childselected = DB::table('boat_order_child_product_trailer_option')
                                   ->where('order_id', $order->order_id)->get()->first();

                $userchildselectedoptions = json_decode($childselected->data);

                $parent_model_options_id = $childselected->child_model_options_id;


                $queryForBasePrice = DB::table('boat_models_options_specifications')->select('*')->where('id',
                    $parent_model_options_id)->first();


                $base_priceretail = $queryForBasePrice->retail_price;

                $final_base_price_retail = ($retailper / 100) * $base_priceretail;

                $childretailbaseprice = $base_priceretail + $final_base_price_retail;

                foreach ($userchildselectedoptions as $usersel) {


                    $priceDB = DB::table('boat_child_models_options_specifications')
                                 ->leftJoin('boat_child_models_options', 'boat_child_models_options.id', '=',
                                     'boat_child_models_options_specifications.child_model_options_id')
                                 ->select('boat_child_models_options_specifications.*',
                                     'boat_child_models_options.name')
                        //  ->select('retail_price', 'dealer_cost', 'child_model_options_id','description')
                                 ->where('boat_child_models_options_specifications.id', $usersel->id)->get()->first();


                    if ($retailper >= 0) {

                        $priceDBretailpercent = ($retailper / 100) * $priceDB->retail_price;

                        $newpriceretail = (float)($priceDB->retail_price + $priceDBretailpercent);


                    }

                    $child_retail_price += $newpriceretail;


                    $boatarts[ $priceDB->child_model_options_id ][ $priceDB->name ][] = [
                        'description'  => $priceDB->description,
                        'id'           => $priceDB->id,
                        'retail_price' => $newpriceretail,
                    ];


                    $priceDB = DB::table('boat_models_options_specifications')
                                 ->leftJoin('boat_models_options', 'boat_models_options.id', '=',
                                     'boat_models_options_specifications.model_options_id')
                                 ->select('boat_models_options_specifications.*', 'boat_models_options.name')
                                 ->where('boat_models_options_specifications.id',
                                     $parent_model_options_id)->get()->first();

                    $enginename = $priceDB->name;
                    $enchinecheck = strpos($enginename, "Engine");
                    if ($enchinecheck == true) {


                        $retailpercent = ($retailengineper / 100) * (float)$priceDB->retail_price;

                        $retailprice = ((float)$priceDB->retail_price + $retailpercent);


                    } else {


                        $retailpercent = ($retailper / 100) * (float)$priceDB->retail_price;

                        $retailprice = ((float)$priceDB->retail_price + $retailpercent);

                    }
                    $boatdetails[ $priceDB->model_options_id ][ $priceDB->name ][] = [
                        'description'  => $priceDB->description,
                        'id'           => $priceDB->id,
                        'retail_price' => $retailprice,
                    ];


                }

                $total_final_retail_price = $total_final_retail_price + $child_retail_price + $childretailbaseprice;

            } else {


                $priceDB = DB::table('boat_models_options_specifications')
                             ->leftJoin('boat_models_options', 'boat_models_options.id', '=',
                                 'boat_models_options_specifications.model_options_id')
                             ->select('boat_models_options_specifications.*', 'boat_models_options.name')
                             ->where('boat_models_options_specifications.id', $usersel)->get()->first();


                $enginename = $priceDB->name;
                $enchinecheck = strpos($enginename, "Engine");
                if ($enchinecheck == true) {


                    $retailpercent = ($retailengineper / 100) * (float)$priceDB->retail_price;

                    $retailprice = ((float)$priceDB->retail_price + $retailpercent);


                } else {


                    $retailpercent = ($retailper / 100) * (float)$priceDB->retail_price;

                    $retailprice = ((float)$priceDB->retail_price + $retailpercent);

                }

                $parent_retail_price += $retailprice;


                $boatdetails[ $priceDB->model_options_id ][ $priceDB->name ][] = [
                    'description'  => $priceDB->description,
                    'id'           => $priceDB->id,
                    'retail_price' => $retailprice,
                ];


            }

        }

        $queryForBasePrice = DB::table('boat_models')->select('*')->where('id', $modelId)->first();

        $base_priceretail = $queryForBasePrice->retail_price;

        $final_base_price_retail = ($retailbaseper / 100) * $base_priceretail;

        $reatailbaseprice = $final_base_price_retail + $base_priceretail;

        $total_final_retail_price = $total_final_retail_price + $parent_retail_price + $reatailbaseprice;


        $marketmedias = DB::table('marketplace_media_attachments')
                          ->select('filename')
                          ->where('marketplace_media_attachments.order_id', $order->order_id)
                          ->orderBy('id', 'DESC')
                          ->get()->toArray();

        $organizationkey = Session::get('organization_key');
        $env = env('AWS_SERVER') . '/' . $organizationkey;
        $imagesslider = array();
        foreach ($marketmedias as $marketmedia) {

            $imagepath = $env . '/' . 'marketplace/' . $order->order_id . '/' . $marketmedia->filename;
            $bucketimage[ 'image' ] = Storage::disk('s3')->temporaryUrl(
                $imagepath, Carbon::now()->addMinutes(3)
            );

            if (preg_match("([^\\s]+(\\.(?i)(jpe?g|png|gif|bmp))$)", $marketmedia->filename)) {

                $bucketimage[ 'type' ] = "image";
            } else {

                $bucketimage[ 'type' ] = "video";
            }

            $imagesslider[] = $bucketimage;
        }

        $seatingtype = DB::table('boat_models')
                         ->select('seating', 'type')
                         ->where('id', $order->model_id)->first();


        $userId = $order->user_id;

        $parentusercheck = User::find($userId);

        if ($parentusercheck->parent_company == 0) {

            $parentid = $userId;
        } else {

            $parentid = $parentusercheck->parent_company;
        }


        $userids = DB::table('users')
                     ->where('parent_company', $parentid)->pluck('id')->toArray();

        array_push($userids, $parentid);
        $marketplaceinterests = DB::table('marketplace_interested')
                                  ->whereIn('user_id', $userids)->pluck('order_id')->toArray();

        $marketplace = DB::table('marketplace')
                         ->select('*')
                         ->where('order_id', $id)
                         ->get()->first();


        $market_price = $order->market_price;


        return view('marketplace.admin.show',
            compact('userids', 'boatdetails', 'seatingtype', 'order', 'imagesslider', 'market_price',
                'total_final_retail_price'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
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

    public function MarketplaceAdminSearch(Request $request)
    {
        if ($request->ajax()) {

            $input = $request->all();

            //  $query = "";

            if (@$input[ 'country' ]) {

                $country = $input[ 'country' ];


            } else {

                $country = array();
            }
            if (@$input[ 'brand' ]) {

                $brands = $input[ 'brand' ];

                //$brands = json_encode($brands);
                //  $query .= "->whereIn('boat_order.mfg',$brands)";

            } else {

                $brands = array();
            }
            if (@$input[ 'year' ]) {

                $years = $input[ 'year' ];
                //  $years = json_encode($years);
                //   $query .= "->whereIn('boat_order.year',$years)";
            } else {

                $years = array();
            }
            if (@$input[ 'model' ]) {

                $models = $input[ 'model' ];
                //  $models = json_encode($models);
                //  $query .= "->whereIn('boat_order.model',$models)";
            } else {

                $models = array();
            }
            if (@$input[ 'type' ]) {

                $types = $input[ 'type' ];
                //  $types = json_encode($types);
                // $query .= "->whereIn('boat_models.type',$types)";
            } else {

                $types = array();
            }
            if (@$input[ 'seating' ]) {

                $seatings = $input[ 'seating' ];
                //   $seatings = json_encode($seatings);
                //   $query .= "->whereIn('boat_models.seating',$seatings)";
            } else {

                $seatings = array();
            }
            if (@$input[ 'price_range' ]) {

                $priceRange = $input[ 'price_range' ];
                //   $seatings = json_encode($seatings);
                //   $query .= "->whereIn('boat_models.seating',$seatings)";
            } else {


            }
            if (@$input[ 'filter_option' ]) {
                $filter_option = $input[ 'filter_option' ];
                if ($filter_option == 1) {
                    $orderby = "boat_order.market_price";
                    $orderform = "ASC";
                } elseif ($filter_option == 2) {
                    $orderby = "boat_order.market_price";
                    $orderform = "DESC";
                } elseif ($filter_option == 3) {
                    $orderby = "marketplace.updated_at";
                    $orderform = "DESC";
                } else {
                    $orderby = "marketplace.updated_at";
                    $orderform = "DESC";
                }

            } else {
                $filter_option = "";
                $orderby = "marketplace.updated_at";
                $orderform = "DESC";
            }

            $assigned_dealers = DB::table('users_dealer_mapping')->select('*')->where('user_id', '=',
                Auth::id())->first();
            $dealer_list = json_decode(@$assigned_dealers->dealers);
            if ($dealer_list) {

            } else {
                $dealer_list = array();
            }
            if (Auth::user()->hasRole('SuperAdmin') || Auth::user()->hasRole('master')) {
                $data = DB::table('marketplace')
                          ->leftJoin('boat_order', 'marketplace.order_id', '=', 'boat_order.order_id')
                          ->leftJoin('boat_models', 'boat_order.model_id', '=', 'boat_models.id')
                          ->leftJoin('users', 'marketplace.user_id', '=', 'users.id')
                          ->leftJoin('countries', 'users.country', '=', 'countries.id')
                          ->select('marketplace.*',
                              'boat_order.mfg', 'boat_order.year', 'boat_order.model', 'boat_order.color',
                              'boat_order.engine',
                              'boat_order.user_id', 'boat_models.type', 'boat_models.seating',
                              'users.name as username', 'countries.name as country',
                              'boat_order.market_price as mp')->where(function ($query
                    ) use ($country, $brands, $years, $models, $types, $seatings, $priceRange, $orderby, $orderform) {

                        if (count($country) > 0) {

                            $query->whereIn('users.country', $country);

                        }
                        if (count($brands) > 0) {

                            $query->whereIn('boat_order.mfg', $brands);

                        }
                        if (count($years) > 0) {

                            $query->whereIn('boat_order.year', $years);

                        }
                        if (count($models) > 0) {

                            $query->whereIn('boat_order.model', $models);

                        }
                        if (count($types) > 0) {

                            $query->whereIn('boat_models.type', $types);

                        }
                        if (count($seatings) > 0) {

                            $query->whereIn('boat_models.seating', $seatings);

                        }
                        if ( !empty($priceRange)) {
                            $priceRangeArr = explode(',', $priceRange);
                            $fromprice = $priceRangeArr[ 0 ];
                            $toprice = $priceRangeArr[ 1 ];

                            $query->where('boat_order.market_price', '>=', $fromprice);
                            $query->where('boat_order.market_price', '<=', $toprice);
                        }

                    })->orderBy($orderby, $orderform)
                          ->groupBy('marketplace.order_id')
                    // ->toSql();
                          ->get()->toArray();
            }else{

                $authuser = Auth::user();
                $adminboats = $authuser->boats;
                $admindata = json_decode($adminboats, true) ?? []; // Decode JSON (or set empty array)
                $boatsname = BoatModule::wherein('id', $admindata)->pluck('name')->all();

                $data = DB::table('marketplace')
                          ->leftJoin('boat_order', 'marketplace.order_id', '=', 'boat_order.order_id')
                          ->leftJoin('boat_models', 'boat_order.model_id', '=', 'boat_models.id')
                          ->leftJoin('users', 'marketplace.user_id', '=', 'users.id')
                          ->leftJoin('countries', 'users.country', '=', 'countries.id')
                          ->select('marketplace.*',
                              'boat_order.mfg', 'boat_order.year', 'boat_order.model', 'boat_order.color',
                              'boat_order.engine',
                              'boat_order.user_id', 'boat_models.type', 'boat_models.seating',
                              'users.name as username', 'countries.name as country',
                              'boat_order.market_price as mp')->where(function ($query
                    ) use ($country, $brands, $years, $models, $types, $seatings, $priceRange, $orderby, $orderform) {

                        if (count($country) > 0) {

                            $query->whereIn('users.country', $country);

                        }
                        if (count($brands) > 0) {

                            $query->whereIn('boat_order.mfg', $brands);

                        }
                        if (count($years) > 0) {

                            $query->whereIn('boat_order.year', $years);

                        }
                        if (count($models) > 0) {

                            $query->whereIn('boat_order.model', $models);

                        }
                        if (count($types) > 0) {

                            $query->whereIn('boat_models.type', $types);

                        }
                        if (count($seatings) > 0) {

                            $query->whereIn('boat_models.seating', $seatings);

                        }
                        if ( !empty($priceRange)) {
                            $priceRangeArr = explode(',', $priceRange);
                            $fromprice = $priceRangeArr[ 0 ];
                            $toprice = $priceRangeArr[ 1 ];

                            $query->where('boat_order.market_price', '>=', $fromprice);
                            $query->where('boat_order.market_price', '<=', $toprice);
                        }

                    })->orderBy($orderby, $orderform)->whereIn('marketplace.user_id', $dealer_list)
                      ->wherein('boat_order.mfg', $boatsname)
                          ->groupBy('marketplace.order_id')
                    // ->toSql();
                          ->get()->toArray();

            }


            $marketplaceboats = array();
            foreach ($data as $dat) {

                $marketmedias = DB::table('marketplace_media_attachments')
                                  ->select('filename')
                                  ->where('marketplace_media_attachments.order_id', $dat->order_id)
                                  ->get()->toArray();
                //->offset(0)
                //->limit(3)


                $interseredcount = DB::table('marketplace_interested')->where('marketplace_interested.order_id',
                    $dat->order_id)->count();
                $organizationkey = Session::get('organization_key');
                $env = env('AWS_SERVER') . '/' . $organizationkey;
                $imagesslider = array();
                $i = 1;
                foreach ($marketmedias as $marketmedia) {

                    $imagepath = $env . '/' . 'marketplace/' . $dat->order_id . '/' . $marketmedia->filename;
                    $bucketimage = Storage::disk('s3')->temporaryUrl(
                        $imagepath, Carbon::now()->addMinutes(3)
                    );

                    if (preg_match("([^\\s]+(\\.(?i)(jpe?g|png|gif|bmp))$)", $marketmedia->filename)) {

                        $imagesslider[] = $bucketimage;
                        $i++;
                        if ($i > 3) {
                            break;
                        }
                    } else {

                        // $bucketimage[ 'type' ] = "video";
                    }

                }


                $allcustomers = DB::table('customers')->select('id', 'firstname', 'lastname', 'price_from',
                    'price_to')->where('country', 'LIKE', '%' . $dat->country . '%')->get()->toArray();


                if ($allcustomers) {
                    $i = 0;
                    foreach ($allcustomers as $allcustomer) {
                        $price_from = $allcustomer->price_from;
                        $price_to = $allcustomer->price_to;
                        if ($dat->mp >= $price_from && $dat->mp <= $price_to) {

                        } else {
                            unset($allcustomers[ $i ]);

                        }
                        $i++;
                    }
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
                $datatoadd->type = $dat->type;
                $datatoadd->seating = $dat->seating;
                $datatoadd->country = $dat->country;
                $datatoadd->username = $dat->username;
                $datatoadd->interested = $interseredcount;
                $datatoadd->market_price = $dat->mp;
                $datatoadd->verified = $dat->verified;
                $datatoadd->allcustomers = $allcustomers;


                $marketplaceboats[] = $datatoadd;

            }


            $j = 1;
            $htmlrender = '';
            foreach ($marketplaceboats as $marketplaceboat) {


                if ($marketplaceboat->verified == 1) {
                    $ver = '<span class="verifiedlabel">Verified</span>';

                } else {

                    $ver = '';
                }

                $htmlrender .= '<div class="col-md-6 col-lg-4 mb-4 mb-lg-0" id="marketplace-box">
                                        <div class="card">
                                            <div class="d-flex justify-content-between p-3">
                                                <p class="lead mb-0">' . $marketplaceboat->mfg . ' ' . $marketplaceboat->year . ' ' . $marketplaceboat->model . '</p>' . $ver . '
                                            </div>';

                $htmlrender .= '<div id="demo' . $j . '" class="carousel slide" data-ride="carousel">

                                                <!-- Indicators -->
                                                <ul class="carousel-indicators">';
                $imagecount = count($marketplaceboat->image);
                if ($imagecount > 0) {
                    for ($k = 0; $k < $imagecount; $k++) {
                        $class = '';
                        if ($k == 0) {

                            $class = "active";

                        }

                        $htmlrender .= '<li data-target="#demo' . $j . '" data-slide-to="" class="' . $class . '"></li>';

                    }
                }
                $htmlrender .= '</ul>
                                                <div class="carousel-inner">';
                $i = 1;
                foreach ($marketplaceboat->image as $img) {

                    $class2 = '';
                    if ($i == 1) {

                        $class2 = "active";

                    }
                    $htmlrender .= '<div class="carousel-item ' . $class2 . '">
                                                            <img src="' . $img . '">
                                                        </div>';
                    $i++;
                }

                $htmlrender .= '</div>

                                                <a class="carousel-control-prev" href = "#demo' . $j . '" data-slide = "prev" >
                                                    <span class="carousel-control-prev-icon" ></span >
                                                </a >
                                                <a class="carousel-control-next" href = "#demo' . $j . '" data-slide = "next" >
                                                    <span class="carousel-control-next-icon" ></span >
                                                </a >
                                            </div > ';
                $cust = '';

                foreach ($marketplaceboat->allcustomers as $cutomers) {
                    $cust .= $cutomers->id . ',';

                }

                $htmlrender .= '<div class="card-body">


                                              <div class="d-flex justify-content-between mb-3 marketplace-text">
                                                    <h5 class="mb-0">Order ID</h5>
                                                    <h5 class="text-dark mb-0">' . $marketplaceboat->order_id . '</h5>
                                                </div>
                                                <div class="d-flex justify-content-between mb-3 marketplace-text">
                                                    <h5 class="mb-0">User</h5>
                                                    <h5 class="text-dark mb-0">' . $marketplaceboat->username . '</h5>
                                                </div>
                                                <div class="d-flex justify-content-between mb-3 marketplace-text">
                                                    <h5 class="mb-0">Type</h5>
                                                    <h5 class="text-dark mb-0">' . $marketplaceboat->type . '</h5>
                                                </div>

                                                <div class="d-flex justify-content-between mb-3  marketplace-text">
                                                    <h5 class="mb-0">Engine</h5>
                                                    <h5 class="text-dark mb-0">' . $marketplaceboat->engine . '</h5>
                                                </div>

                                                <div class="d-flex justify-content-between mb-3 marketplace-text">
                                                    <h5 class="mb-0">Color</h5>
                                                    <h5 class="text-dark mb-0">' . $marketplaceboat->color . '</h5>
                                                </div>

                                                <div class="d-flex justify-content-between mb-3 marketplace-text">
                                                    <h5 class="mb-0">Seating</h5>
                                                    <h5 class="text-dark mb-0">' . $marketplaceboat->seating . '</h5>
                                                </div>
                                                <div class="d-flex justify-content-between mb-3 marketplace-text">
                                                    <h5 class="mb-0">Country</h5>
                                                    <h5 class="text-dark mb-0">' . $marketplaceboat->country . '</h5>
                                                </div>
                                                 <div class="d-flex justify-content-between mb-3 marketplace-text">
                                                    <h5 class="mb-0">Marketplace Price</h5>
                                                    <h5 class="text-dark mb-0">$' . number_format((float)$marketplaceboat->market_price,
                        2) . '</h5>
                                                </div>

                                                 <div class="d-flex justify-content-between mb-3 marketplace-text">
                                                    <h5 class="mb-0">Eligible Customer</h5>
                                                    <h5 style="cursor: pointer;" data-item-id="' . $cust . '" class="text-dark mb-0" id="eligible_customers">(' . count($marketplaceboat->allcustomers) . ')</h5>
                                                </div>


                                                <div class="d-flex justify-content-between mb-3">
                                                    <a type="button" href="/marketplace/' . $marketplaceboat->order_id . '" class="btn btn-success blue-btn">View more
                                                    </a>  <a type="button" class="btn btn-success green-btn"
                                                                id="interested" data-item-id="' . $marketplaceboat->order_id . '"> Interested (' . $marketplaceboat->interested . ')
                                                        </a>';

                $htmlrender .= '</div></div></div></div>';


                $j++;
            }


            echo $htmlrender;


        }
    }

    public function MarketplaceInterestedOrders(Request $request)
    {

        if ($request->ajax()) {

            $input = $request->all();
            $order_id = $input[ 'order_id' ];

            $marketplaceinterests = DB::table('marketplace_interested')->leftJoin('users',
                'marketplace_interested.user_id', '=', 'users.id')->select('marketplace_interested.*',
                'users.name as username')
                                      ->where('order_id', $order_id)->get()->toArray();


            if (@$marketplaceinterests) {
                $html = "";
                $html .= '  <table class="table table-on-create" id="interest-table"
                                   style="margin-top: 30px;">
                                <thead class="thead-dark table-bordered">
                                <tr class="">

                                    <th width="3%">ID</th>
                                    <th width="20%">User Name</th>
                                    <th width="20%">Date</th>

                                </tr>
                                </thead>';
                $i = 1;
                foreach ($marketplaceinterests as $marketplaceinterest) {


                    $html .= '<tr class="data-row"><td>' . $i . '</td><td>' . $marketplaceinterest->username . '</td><td>' . date('Y-m-d',
                            strtotime($marketplaceinterest->created_at)) . '</td></tr>';

                    $i++;
                }

                $html .= "</table>";

                return $html;
            }
        }

    }

    public function EligibleCustomers(Request $request)
    {
        if ($request->ajax()) {

            $input = $request->all();
            $customers = explode(",", $input[ 'customers' ]);

            $allcustomers = DB::table('customers')->select('id', 'firstname', 'lastname')
                              ->whereIn('customers.id', $customers)
                              ->get()->toArray();


            if (@$allcustomers) {
                $html = "";
                $html .= '  <table class="table table-on-create" id="interest-table"
                                   style="margin-top: 30px;">
                                <thead class="thead-dark table-bordered">
                                <tr class="">

                                    <th width="3%">ID</th>
                                    <th width="20%">First Name</th>
                                    <th width="20%">Last Name</th>

                                </tr>
                                </thead>';
                $i = 1;
                foreach ($allcustomers as $allcustomer) {


                    $html .= '<tr class="data-row"><td>' . $i . '</td><td><a href="/customer/' . $allcustomer->id . '/edit" >' . $allcustomer->firstname . '</a></td><td>' . $allcustomer->lastname . '</td></tr>';

                    $i++;
                }

                $html .= "</table>";

                return $html;
            }
        }

    }


    public function AddtoVerified(Request $request)
    {
        if ($request->ajax()) {

            $input = $request->all();

            $order_id = $input[ 'order_id' ];
            $checked = $input[ 'checked' ];


            DB::update('update marketplace set verified=?,updated_at=? where order_id = ?',
                [

                    $checked,
                    Carbon::now(),
                    $order_id
                ]);


            $name = Auth::user()->name;

            $log = $name . " Vedified Marketplace:  Order <br /><b> Boat Order ID: " . $order_id . "</b>";

            $dcid = DB::table('boat_order')
                      ->where('order_id', $order_id)
                      ->first();


            \OrderLogActivity::OrderaddToLog($log, $type = 'marketplace', $order_id, $dcid->dc_id);

            // return 1;
        } else {

            abort(403);
        }


    }
}
