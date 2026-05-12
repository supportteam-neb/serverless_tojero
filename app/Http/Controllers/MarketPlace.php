<?php

namespace App\Http\Controllers;

use App\Helpers\EmailLogs;
use App\Models\MarketplaceMediaAttachments;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Modules\BoatModule\Entities\BoatModels;
use Modules\BoatModule\Entities\BoatModule;
use Modules\BoatModule\Entities\BoatYears;
use PDF;
use DataTables;
use App\Http\Controllers\EmailTemplatesController;
use Illuminate\Support\Facades\Session;

class MarketPlace extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    function __construct()
    {
        $this->middleware('permission:marketplace-boat', ['only' => ['index', 'store', 'dropzoneStore', 'show']]);

    }


    public function index()
    {


        $userId = Auth::id();

        $parentusercheck = User::find($userId);

        $countryid = $parentusercheck->country;
        if ($parentusercheck->parent_company == 0) {

            $parentid = $userId;
        } else {

            $parentid = $parentusercheck->parent_company;
        }


        $userids = DB::table('users')
                     ->where('parent_company', $parentid)->pluck('id')->toArray();

        array_push($userids, $parentid);

        $boatsdb = json_decode($parentusercheck->boats);

        $userboats = DB::table('boat_modules')
                       ->whereIn('id', $boatsdb)->pluck('name')->toArray();


        $data = DB::table('marketplace')
                  ->leftJoin('boat_order', 'marketplace.order_id', '=', 'boat_order.order_id')
                  ->leftJoin('boat_models', 'boat_order.model_id', '=', 'boat_models.id')
            /*  ->leftJoin('marketplace_media_attachments', 'marketplace.order_id', '=',
                  'marketplace_media_attachments.order_id')*/
                  ->leftJoin('users', 'marketplace.user_id', '=', 'users.id')
                  ->select('marketplace.*',
                      'boat_order.mfg', 'boat_order.year', 'boat_order.model', 'boat_order.color', 'boat_order.engine',
                      'boat_order.user_id', 'boat_models.type', 'boat_models.seating', 'boat_order.market_price as mp')
                  ->where('users.country', $countryid)
                  ->whereIn('boat_order.mfg', $userboats)
            //  ->whereIn('marketplace.user_id', $userids)
                  ->orderBy('marketplace.updated_at', 'DESC')
                  ->groupBy('marketplace.order_id')
                  ->get()->toArray();


        $marketplaceboats = array();
        foreach ($data as $dat) {


            $boatname = $dat->mfg;


            $retailper = 0;
            $retailbaseper = 0;
            $retailengineper = 0;

            // Get existing boat base percentage data (stored as JSON in the database)

            $user = Auth::user();
            $product_retail_percentage = $user->product_retail_percentage ?? [];

            $product_base_retail_percentage = $user->product_base_retail_percentage ?? [];

            $product_engine_retail_percentage = $user->product_engine_retail_percentage ?? [];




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
            $queryForBasePrice = DB::table('boat_models')->select('*')->where('id', $modelId)->first();

            $base_priceretail = $queryForBasePrice->retail_price;

            $final_base_price_retail = ($retailbaseper / 100) * $base_priceretail;

            $reatailbaseprice = $final_base_price_retail + $base_priceretail;

            $total_final_retail_price = $total_final_retail_price + $parent_retail_price + $reatailbaseprice;

            $marketmedias = DB::table('marketplace_media_attachments')
                              ->select('filename')
                              ->where('marketplace_media_attachments.order_id', $dat->order_id)
                              ->orderBy('id', 'DESC')
                //->offset(0)
                //->limit(3)
                              ->get()->toArray();

            $organizationkey = Session::get('organization_key');
            $env = env('AWS_SERVER').'/'.$organizationkey;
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
            $datatoadd->market_price = $dat->mp;
            $datatoadd->market_retailprice = $total_final_retail_price;
            $datatoadd->verified = $dat->verified;


            $marketplaceboats[] = $datatoadd;

        }

        //   print_r($marketplaceboats); die;

        $marketplaceinterests = DB::table('marketplace_interested')
                                  ->whereIn('user_id', $userids)->pluck('order_id')->toArray();


        $boats = BoatModule::whereIn('id', $boatsdb)->get(["name", "id"]);
        $years = BoatYears::whereIn('boat_id', $boatsdb)->groupBy('year')->orderBy('year', 'desc')->get(["year", "id"]);
        $models = BoatModels::whereIn('boat_id', $boatsdb)->groupBy('name')->get(["name", "id"]);

        $seatings = DB::table('boat_models')
                      ->select('boat_models.seating')
                      ->where('boat_models.seating', '!=', '')
                      ->groupBy('boat_models.seating')
                      ->get()->toArray();

        $filterprices = DB::table('boat_order')
                          ->select(\DB::raw('MIN(market_price) AS fromprice, MAX(market_price) AS toprice'))
                          ->get()->toArray();


        return view('marketplace.index', compact('marketplaceboats', 'userids', 'marketplaceinterests', 'boats',
            'years', 'models', 'seatings', 'filterprices'));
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


        $order = DB::table('boat_order')
                   ->select('boat_order.*')
                   ->where('order_id', $id)
                   ->first();


        $boatname = $order->mfg;


        $retailper = 0;
        $retailbaseper = 0;
        $retailengineper = 0;
        // Get existing boat base percentage data (stored as JSON in the database)

        $user = Auth::user();
        $product_retail_percentage = $user->product_retail_percentage ?? [];

        $product_base_retail_percentage = $user->product_base_retail_percentage ?? [];

        $product_engine_retail_percentage = $user->product_engine_retail_percentage ?? [];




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
        $env = env('AWS_SERVER').'/'.$organizationkey;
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


        $marketplaceinterests = DB::table('marketplace_interested')
                                  ->whereIn('user_id', $userids)->pluck('order_id')->toArray();


        $marketplace = DB::table('boat_order')
                         ->select('*')
                         ->where('order_id', $id)
                         ->get()->first();

        $market_price = 0;
        if ($marketplace) {


            $market_price = $marketplace->market_price;
        }

        return view('marketplace.show',
            compact('userids', 'boatdetails', 'seatingtype', 'order', 'imagesslider', 'marketplaceinterests',
                'market_price', 'total_final_retail_price'));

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
        $env = env('AWS_SERVER').'/'.$organizationkey;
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
        $imageUpload->user_id = Auth::id();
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

    public function GetAttachmentsMarketplace(Request $request)
    {

        if ($request->ajax()) {
            $input = $request->all();

            $images = DB::table('marketplace_media_attachments')
                        ->where('id', $input[ 'marketplace_attachment_id' ])
                        ->get()->first();
            $organizationkey = Session::get('organization_key');
            $env = env('AWS_SERVER').'/'.$organizationkey;

            $imagepath = $env . '/' . 'marketplace/' . $images->order_id . '/' . $images->filename;
            $bucketimage = Storage::disk('s3')->temporaryUrl(
                $imagepath, Carbon::now()->addMinutes(2)
            );

            return $bucketimage;

        }


    }

    public function SetMarketplaceDefaultMedia(Request $request)
    {

        if ($request->ajax()) {
            $input = $request->all();


            DB::update('update marketplace_media_attachments set `default`=?,`updated_at`=? where `id` = ?',
                [

                    1,
                    Carbon::now(),
                    $input[ 'marketplace_attachment_id' ]
                ]);

            DB::update('update marketplace_media_attachments set `default`=?,`updated_at`=? where `id` != ? and order_id = ?',
                [

                    0,
                    Carbon::now(),
                    $input[ 'marketplace_attachment_id' ],
                    $input[ 'order_id' ]
                ]);

            return response()->json(['success' => '1']);


        }


    }

    public function DeleteAttachmentsMarketplace(Request $request)
    {

        if ($request->ajax()) {

            $input = $request->all();
            $order_id = $input[ 'order_id' ];

            $marketplacemedia = DB::table('marketplace_media_attachments')
                                  ->where('id', $input[ 'attachment_id' ])
                                  ->where('order_id', $input[ 'order_id' ])
                                  ->first();

            $filename = $marketplacemedia->filename;
            MarketplaceMediaAttachments::where('filename', $filename)->where('id',
                $input[ 'attachment_id' ])->where('order_id', $order_id)->delete();
            $organizationkey = Session::get('organization_key');
            Storage::disk('s3')->delete(env('AWS_SERVER').'/'.$organizationkey . '/marketplace/' . $order_id . '/' . $filename);
            //  $name = Auth::user()->name;
            //  $log = $name . " Deleted  Market Place Media Attachment from  Order ID: " . $order_id . " Name :  " . $filename;

            $name = Auth::user()->name;
            $log = $name . " Removed Attachment in Marketplace Media : " . $request->order_id . " Image Name :  " . $filename;
            // \LogActivity::addToLog($log, $type = 'warranty');

            $dcid = DB::table('boat_order')
                      ->where('order_id', $order_id)
                      ->first();
            \OrderLogActivity::OrderaddToLog($log, $type = 'marketplace', $order_id, $dcid->dc_id);


            return response()->json(['success' => $filename]);
        }
    }

    public function AddtoMarketplace(Request $request)
    {
        if ($request->ajax()) {

            $input = $request->all();

            $order_id = $input[ 'order_id' ];
            $user_id = $input[ 'user_id' ];

            $added_by = Auth::id();
            $user = Auth::user($user_id);


            $boatsdb = json_decode($user->boats);

            //  print_r($boatsdb);

            if ($user->hasPermissionTo('marketplace-boat')) {


                $data = [

                    'order_id'   => $order_id,
                    'added_by'   => $added_by,
                    'user_id'    => $user_id,
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s'),
                ];

                //return $data;
                $db = DB::table('marketplace')->insertGetId($data);


                $name = Auth::user()->name;
                $useremail = Auth::user()->email;
                $edit_preferences = DB::table('email_preferences_admin')->select('email')
                                      ->where(['type' => 'marketplace',])->get()->toArray();
                $adminemail = [];
                foreach ($edit_preferences as $value) {
                    $adminemail[] = trim($value->email);
                }

                $boatdetails = DB::table('boat_order')->select('mfg', 'year', 'model')->where('order_id',
                    $order_id)->first();

                $boat_ids = DB::table('boat_modules')->select('id')->where('name',
                    $boatdetails->mfg)->first();

                $boat_id = $boat_ids->id;


                $send = [
                    'email'    => $adminemail,
                    'order_id' => $order_id,
                    'subject'  => env('APP_NAME') . " - Notification for new Boat available on Marketplace",
                    'status'   => 'Interested',
                    'content'  => [
                        'order_id'     => $order_id,
                        'user_name'    => ucfirst($name),
                        'user_email'   => $useremail,
                        'mfg'          => $boatdetails->mfg,
                        'brand'        => $boatdetails->mfg,
                        'year'         => $boatdetails->year,
                        'model'        => $boatdetails->model,
                        'market_price' => $input[ 'market_price' ],
                        'status'       => 'Interested',
                    ],
                ];

                try {
                    EmailTemplatesController::sendEmail($send, "marketplace_added", "admin");
                } catch (\Exception $e)
                {



                }


                //try {
                /*Mail::send('mail.admin_marketplace_added', $send, function ($message) use ($send) {
                    $message->to($send[ 'email' ])->subject($send[ 'subject' ]);
                });*/


                $country = $user->country;
                $dealers = User::whereHas(
                    'roles', function ($q) {
                    $q->where('name', 'Dealer');
                }
                )->where('boats', 'LIKE', '%' . $boat_id . '%')
                               ->where('parent_company', 0)
                    //->whereRaw("JSON_CONTAINS(boats, ?)",$user->boats)
                    // ->whereJsonContains("boats",$user->boats)
                               ->where('country', $country)
                               ->where('id', '!=', $user_id)
                               ->where('delete_status', 0)
                               ->pluck('id')
                               ->toArray();


                foreach ($dealers as $dealer) {


                    $email = [];
                    $emailQuery = DB::table('email_preferences_user')->select('user_id', 'email')
                                    ->where(['type' => 'marketplace', 'user_id' => $dealer])->get()->toArray();

                    foreach ($emailQuery as $value) {
                        $email[] = trim($value->email);
                    }

                    $getUser = DB::table('users')->select('id', 'name')
                                 ->where('id', $dealer)->first();

                    if ($email) {
                        /* $data = [
                             'email'   => $email,
                             'name'    => $getUser->name,
                             'subject' => "HullPlan - Notification for new Boat available on Marketplace",
                             'message' => '<div>Hey ' . ucfirst($getUser->name) . ',</div><br>
                                 <div>New ' . $boatdetails->mfg . ' ' . $boatdetails->year . ' ' . $boatdetails->model . ' is now available on Marketplace.</div><br>
                                 <div>Please log in to ' . env('APP_URL') . ' for more details. </div>
                                 <br><div>Regards,</div><br>
                                 <div>HullPlan Team</div>
                                 ',
                             'content' => [
                                 'order_id' => $order_id,
                             ],
                         ];*/

                        $send = [
                            'email'    => $email,
                            'subject'  => env('APP_NAME') . " - Notification for new Boat available on Marketplace",
                            'status'   => 'Interested',
                            'order_id' => $order_id,
                            'content'  => [
                                'order_id'  => $order_id,
                                'user_name' => ucfirst($getUser->name),
                                // 'user_email' => $useremail,
                                'status'    => 'Interested',
                                'mfg'       => $boatdetails->mfg,
                                'brand'     => $boatdetails->mfg,
                                'year'      => $boatdetails->year,
                                'model'     => $boatdetails->model,
                            ],
                            'message'  => "New $boatdetails->mfg $boatdetails->year $boatdetails->model  has shown interest in Boat Order ID: $order_id  on Marketplace.",
                        ];

                        try {

                            $userId = $dealer;

                            $parentusercheck = User::find($userId);

                            if (@$parentusercheck->parent_company == 0) {

                                $parentid = $userId;
                            } else {

                                $parentid = $parentusercheck->parent_company;
                            }

                            $checksendemail = User::find($parentid);

                            if($checksendemail->send_email == 1) {
                                /*  Mail::send([], [], function ($message) use ($data) {
                                      $message->to($data[ 'email' ])
                                              ->subject($data[ 'subject' ])->addPart($data[ 'message' ], 'text/html');
                                  });*/

                                EmailTemplatesController::sendEmail($send, "marketplace_added", "dealer");

                                /*Mail::send('mail.marketplace_dealer', $send, function ($message) use ($send) {
                                    $message->to($send[ 'email' ])->subject($send[ 'subject' ]);
                                });*/
                                EmailLogs::sendLogs($getUser->id, $order_id, 'marketplace', $send[ 'email' ],
                                    $send[ 'subject' ],
                                    $send[ 'message' ]);
                            }
                        } catch (\Exception $e) {
                            abort(403, 'Your data is saved. However, there are issues with email');
                        }
                    }
                }


                $name = Auth::user()->name;

                $log = $name . " Added To Marketplace  Order <br /><b>Boat Order ID: " . $order_id . "</b>";

                $dcid = DB::table('boat_order')
                          ->where('order_id', $order_id)
                          ->first();


                \OrderLogActivity::OrderaddToLog($log, $type = 'marketplace', $order_id, $dcid->dc_id);

                // return 1;
                return response()->json(['success' => 1]);
            } else {

                abort(403);
            }


        }


    }


    public function AddtoMarketprice(Request $request)
    {
        if ($request->ajax()) {

            $input = $request->all();

            $order_id = $input[ 'order_id' ];
            $market_price = $input[ 'market_price' ];

            $added_by = Auth::id();
            $user = Auth::user($added_by);


            DB::update('update boat_order set market_price=?,updated_at=? where order_id = ?',
                [

                    $market_price,
                    Carbon::now(),
                    $order_id
                ]);


            $name = Auth::user()->name;

            $log = $name . " Added Marketplace Price: " . $market_price . "  Order <br /><b>Boat Order ID: " . $order_id . "</b>";

            $dcid = DB::table('boat_order')
                      ->where('order_id', $order_id)
                      ->first();


            \OrderLogActivity::OrderaddToLog($log, $type = 'marketplace', $order_id, $dcid->dc_id);

            // return 1;
        } else {

            abort(403);
        }


    }

    public function AddtoMarketRetailprice(Request $request)
    {
        if ($request->ajax()) {

            $input = $request->all();

            $order_id = $input[ 'order_id' ];
            $market_price = $input[ 'market_price' ];

            $added_by = Auth::id();
            $user = Auth::user($added_by);


            DB::update('update boat_order set market_retailprice=?,updated_at=? where order_id = ?',
                [

                    $market_price,
                    Carbon::now(),
                    $order_id
                ]);


            $name = Auth::user()->name;

            $log = $name . " Added Marketplace Retail Price: " . $market_price . "  Order <br /><b>Boat Order ID: " . $order_id . "</b>";

            $dcid = DB::table('boat_order')
                      ->where('order_id', $order_id)
                      ->first();


            \OrderLogActivity::OrderaddToLog($log, $type = 'marketplace', $order_id, $dcid->dc_id);

            // return 1;
        } else {

            abort(403);
        }


    }


    public function RemoveFromMarketplace(Request $request)
    {
        if ($request->ajax()) {

            $input = $request->all();

            $order_id = $input[ 'order_id' ];
            $user_id = $input[ 'user_id' ];

            $added_by = Auth::id();
            $user = Auth::user($user_id);

            if ($user->hasPermissionTo('marketplace-boat')) {


                DB::table('marketplace')
                  ->where('order_id', $order_id)
                  ->where('user_id', $user_id)
                  ->delete();


                $name = Auth::user()->name;

                $log = $name . " Removed From Marketplace Order <br /><b>Boat Order ID: " . $order_id . "</b>";

                $dcid = DB::table('boat_order')
                          ->where('order_id', $order_id)
                          ->first();


                \OrderLogActivity::OrderaddToLog($log, $type = 'marketplace', $order_id, $dcid->dc_id);


                $name = Auth::user()->name;
                $useremail = Auth::user()->email;
                $edit_preferences = DB::table('email_preferences_admin')->select('email')
                                      ->where(['type' => 'marketplace',])->get()->toArray();
                $adminemail = [];
                foreach ($edit_preferences as $value) {
                    $adminemail[] = trim($value->email);
                }

                $boatdetails = DB::table('boat_order')->select('mfg', 'year', 'model')->where('order_id',
                    $order_id)->first();

                $send = [
                    'email'    => $adminemail,
                    'subject'  => env('APP_NAME') . " - Notification for Boat Removed from Marketplace",
                    'status'   => 'Removed',
                    'order_id' => $order_id,
                    'content'  => [
                        'order_id'     => $order_id,
                        'user_name'    => ucfirst($name),
                        'user_email'   => $useremail,
                        'mfg'          => $boatdetails->mfg,
                        'brand'        => $boatdetails->mfg,
                        'year'         => $boatdetails->year,
                        'model'        => $boatdetails->model,
                        'market_price' => $input[ 'market_price' ],
                        'status'       => 'Removed',
                    ],
                ];

                try {
                    EmailTemplatesController::sendEmail($send, "marketplace_removed", "admin");
                } catch (\Exception $e)
                {



                }



                //try {
                /*Mail::send('mail.marketplace_remove', $send, function ($message) use ($send) {
                    $message->to($send[ 'email' ])->subject($send[ 'subject' ]);
                });*/

                return 1;
            } else {

                abort(403);
            }


        }


    }

    public function InterestedOrders(Request $request)
    {
        if ($request->ajax()) {

            $input = $request->all();

            $order_id = $input[ 'order_id' ];
            $user_id = Auth::id();

            $data = [

                'order_id'   => $order_id,
                'user_id'    => $user_id,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ];

            //return $data;
            $db = DB::table('marketplace_interested')->insertOrIgnore($data);


            $name = Auth::user()->name;

            $log = $name . " Added Interest in  Order <br /><b>Boat Order ID: " . $order_id . "</b>";

            $dcid = DB::table('boat_order')
                      ->where('order_id', $order_id)
                      ->first();


            \OrderLogActivity::OrderaddToLog($log, $type = 'marketplace', $order_id, $dcid->dc_id);

            $name = Auth::user()->name;
            $useremail = Auth::user()->email;
            $edit_preferences = DB::table('email_preferences_admin')->select('email')
                                  ->where(['type' => 'marketplace',])->get()->toArray();
            $email = [];
            foreach ($edit_preferences as $value) {
                $email[] = trim($value->email);
            }
            $send = [
                'email'    => $email,
                'subject'  => env('APP_NAME') . " - Notification for Marketplace - BO ID: $order_id",
                'status'   => 'Interested',
                'order_id' => $order_id,
                'content'  => [
                    'order_id'   => $order_id,
                    'user_name'  => ucfirst($name),
                    'user_email' => $useremail,
                    'status'     => 'Interested',
                ],
            ];

            try {

                EmailTemplatesController::sendEmail($send, "marketplace_interest", "admin");
            } catch (\Exception $e)
            {

            }

            //try {
            /* Mail::send('mail.marketplace_interested', $send, function ($message) use ($send) {
                 $message->to($send[ 'email' ])->subject($send[ 'subject' ]);
             });
 */

            return 1;


        }
    }

    public function NotInterestedOrders(Request $request)
    {
        if ($request->ajax()) {

            $input = $request->all();


            $order_id = $input[ 'order_id' ];
            $user_id = Auth::id();

            DB::table('marketplace_interested')
              ->where('order_id', $order_id)
              ->where('user_id', $user_id)
              ->delete();

            $name = Auth::user()->name;

            $log = $name . " Deleted Interest in  Order <br /><b>Boat Order ID: " . $order_id . "</b>";

            $dcid = DB::table('boat_order')
                      ->where('order_id', $order_id)
                      ->first();


            \OrderLogActivity::OrderaddToLog($log, $type = 'marketplace', $order_id, $dcid->dc_id);

            $name = Auth::user()->name;
            $useremail = Auth::user()->email;
            $edit_preferences = DB::table('email_preferences_admin')->select('email')
                                  ->where(['type' => 'marketplace',])->get()->toArray();
            $email = [];
            foreach ($edit_preferences as $value) {
                $email[] = trim($value->email);
            }
            $send = [
                'email'   => $email,
                'subject' => env('APP_NAME') . " - Notification for Marketplace - BO ID: $order_id",
                'status'  => 'Not Interested',
                'order_id'   => $order_id,
                'content' => [
                    'order_id'   => $order_id,
                    'user_name'  => ucfirst($name),
                    'user_email' => $useremail,
                    'status'  => 'Not Interested',
                ],
            ];

            try {
                EmailTemplatesController::sendEmail($send,"marketplace_notinterest", "admin");
            } catch (\Exception $e)
            {
            }



            //try {
          /*  Mail::send('mail.marketplace_notinterested', $send, function ($message) use ($send) {
                $message->to($send[ 'email' ])->subject($send[ 'subject' ]);
            });*/


            return 1;


        }


    }

    public function MarketplaceSearch(Request $request)
    {
        if ($request->ajax()) {

            $input = $request->all();

            //  $query = "";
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

                $priceRange = "";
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


            /*   $brands = @$input[ 'brand' ];
               $years = @$input[ 'year' ];
               $models = @$input[ 'model' ];
               $types = @$input[ 'type' ];
               $seatings = @$input[ 'seating' ];*/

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
            $boats = json_decode($parentusercheck->boats);

            $userboats = DB::table('boat_modules')
                           ->whereIn('id', $boats)->pluck('name')->toArray();

            $countryid = $parentusercheck->country;
            $data = DB::table('marketplace')
                      ->leftJoin('boat_order', 'marketplace.order_id', '=', 'boat_order.order_id')
                      ->leftJoin('boat_models', 'boat_order.model_id', '=', 'boat_models.id')
                      ->leftJoin('users', 'marketplace.user_id', '=', 'users.id')
                      ->select('marketplace.*',
                          'boat_order.mfg', 'boat_order.year', 'boat_order.model', 'boat_order.color',
                          'boat_order.engine',
                          'boat_order.user_id', 'boat_models.type', 'boat_models.seating',
                          'boat_order.market_price as mp')->where('users.country',
                    $countryid)->where(function ($query
                ) use ($brands, $years, $models, $types, $seatings, $priceRange) {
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


                })->whereIn('boat_order.mfg', $userboats)
                      ->orderBy($orderby, $orderform)
                //->orderBy('marketplace.updated_at', 'DESC')
                      ->groupBy('marketplace.order_id')
                //->toSql();
                      ->get()->toArray();
//echo $data; die;
            $marketplaceboats = array();
            foreach ($data as $dat) {


                $boatname = $dat->mfg;


                $retailper = 0;
                $retailbaseper = 0;
                $retailengineper = 0;

                // Get existing boat base percentage data (stored as JSON in the database)

                $user = Auth::user();
                $product_retail_percentage = $user->product_retail_percentage ?? [];

                $product_base_retail_percentage = $user->product_base_retail_percentage ?? [];

                $product_engine_retail_percentage = $user->product_engine_retail_percentage ?? [];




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
                $queryForBasePrice = DB::table('boat_models')->select('*')->where('id', $modelId)->first();

                $base_priceretail = $queryForBasePrice->retail_price;

                $final_base_price_retail = ($retailbaseper / 100) * $base_priceretail;

                $reatailbaseprice = $final_base_price_retail + $base_priceretail;

                $total_final_retail_price = $total_final_retail_price + $parent_retail_price + $reatailbaseprice;

                $marketmedias = DB::table('marketplace_media_attachments')->select('filename')->where('marketplace_media_attachments.order_id',
                    $dat->order_id)
                    //->offset(0)
                    //->limit(3)
                                  ->get()->toArray();

                $organizationkey = Session::get('organization_key');
                $env = env('AWS_SERVER').'/'.$organizationkey;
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
                $datatoadd->market_price = $dat->mp;
                $datatoadd->market_retailprice = $total_final_retail_price;
                $datatoadd->verified = $dat->verified;


                $marketplaceboats[] = $datatoadd;

            }


            $marketplaceinterests = DB::table('marketplace_interested')
                                      ->whereIn('user_id', $userids)->pluck('order_id')->toArray();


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


                $htmlrender .= '<div class="card-body">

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
                                                    <h5 class="mb-0">Marketplace Price</h5>
                                                    <h5 class="text-dark mb-0">$' . number_format((float)$marketplaceboat->market_retailprice,
                        2) . '</h5>
                                                </div>

                                                <div class="d-flex justify-content-between mb-3">
                                                    <a type="button" href="/marketplace/' . $marketplaceboat->order_id . '" class="btn btn-success blue-btn">View more
                                                    </a>';
                if ( !in_array($marketplaceboat->user_id, $userids)) {

                    $user = Auth::user();


                    if ($user->hasPermissionTo('marketplace-boat-interest')) {
                        if (in_array($marketplaceboat->order_id,
                            $marketplaceinterests)) {
                            $htmlrender .= '<button type="button" class="btn btn-danger red-btn"
                                                                id="notinterested" value="{{$option->order_id}}">Not Interested
                                                        </button>';
                        } else {

                            $htmlrender .= '<button type="button" class="btn btn-success green-btn"
                                                                id="interested" value="{{$option->order_id}}">I am Interested
                                                        </button>';
                        }
                    }
                }

                $htmlrender .= '</div></div></div></div>';


                $j++;
            }


            echo $htmlrender;

        }

    }


    public function MarketplaceNotes(Request $request)
    {
        if ($request->ajax()) {

            $input = $request->all();

            $order_id = $input[ 'order_id' ];
            $market_notes = $input[ 'market_notes' ];

            $added_by = Auth::id();
            $user = Auth::user($added_by);


            DB::update('update boat_order set market_notes=?,updated_at=? where order_id = ?',
                [

                    $market_notes,
                    Carbon::now(),
                    $order_id
                ]);


            $name = Auth::user()->name;

            $log = $name . " Added Marketplace Notes: " . $market_notes . "  Order <br /><b>Boat Order ID: " . $order_id . "</b>";

            $dcid = DB::table('boat_order')
                      ->where('order_id', $order_id)
                      ->first();


            \OrderLogActivity::OrderaddToLog($log, $type = 'marketplace', $order_id, $dcid->dc_id);

            // return 1;
        } else {

            abort(403);
        }


    }


    public function pdf(Request $request, $id)
    {
        $user = \auth()->user();

        $order = DB::table('boat_order')
                   ->select('boat_order.*')
                   ->where('order_id', $id)
                   ->first();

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

        $percentage = DB::table('users')->select('*')->where('id', Auth::id())->first();
        $per = 0;
        $retailpercent = 0;

        // Get existing boat base percentage data (stored as JSON in the database)

        $product_percentage = $user->product_percentage ?? [];
        $product_retail_percentage = $user->product_retail_percentage ?? [];

        $boat_modules = DB::table('boat_modules')
                          ->where('name', 'LIKE', '%' . $boatname . '%')->get()->first();

        $boat_id = $boat_modules->id;
        $per = @$product_percentage[ $boat_id ] ?? 0;
        $retailpercent = @$product_retail_percentage[ $boat_id ] ?? 0;


        $total_final_retail_price = 0;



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

        $childproduct = DB::table('boat_order_child_product_trailer_option')
                          ->select('*')
                          ->where('order_id', $order->order_id)
                          ->first();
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
                                    ->orderBy('boat_child_models_options_specifications.ordering', 'ASC')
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
            //   $total_amount = $totalamount + $childproduct->total_amount;
            $order->total_amount = $totalamount + $childproduct->total_amount;
            // $totalamount = $order->total_amount - $newprice;
            //   $order->total_amount = $totalamount + $childproduct->total_amount;


        }

        //


        $base = json_decode($order->data);

        $basedealerprice = $base[ 0 ]->base_price_dealer;
        $baseretailprice = $base[ 0 ]->base_price_retail;
        $total_final_retail_price = $total_final_retail_price + $baseretailprice;

        $user_id = $order->user_id;
        $invoice_id = $order->invoice;
        $invoice = DB::table('invoices')
                     ->select('*')
                     ->where('id', $invoice_id)
                     ->get()->first();
        //$balance_amount = $invoice->amount;

        if (@$invoice->master_dealer_price > 0) {

            $total_amount = $invoice->master_dealer_price;

        } else {

            $total_amount = $order->total_amount;
        }


        $transactions = DB::table('payment_transactions')
                          ->where('invoice_id', $invoice_id)
                          ->where('user_id', $user_id)->orderBy('date_added', 'asc')->get()->toArray();

        $refundtransactions = DB::table('refund_transactions')
                                ->where('invoice_id', $invoice_id)
                                ->where('order_id', $id)->get()->toArray();


        // $total_amount = $order->total_amount;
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
        $balance_amount = $balance_amount + $aitems;

        $sum = $aitems;
        $total_due = (float)$total_amount + (float)$sum;

        $boatitemstotal = DB::table("boat_order_custom_items")->where('order_id',
            $id)->get()->sum("price");

        $total_final_retail_price = $total_final_retail_price + $boatitemstotal;

        $parentusercheck = User::find(Auth::id());

        if ($parentusercheck->parent_company == 0) {
            $parentid = Auth::id();
        } else {
            $parentid = $parentusercheck->parent_company;
        }

        $userids = DB::table('users')
                     ->where('parent_company', $parentid)->pluck('id')->toArray();

        array_push($userids, $parentid);

        $customboatitems = DB::table('boat_order_custom_items')
                             ->where('order_id', $id)->whereIn('user_id', $userids)->get()->toArray();

        $organizationkey = Session::get('organization_key');
        $env = env('AWS_SERVER').'/'.$organizationkey;
        $boats = DB::table('boat_modules')
                   ->where('name', $order->mfg)->get()->toArray();

        $bucketimagelogo = '';
        if ($boats[ 0 ]->boat_logo != "") {
            $imagepath = $env . '/' . $boats[ 0 ]->boat_logo;
            $bucketimagelogo = Storage::disk('s3')->temporaryUrl(
                $imagepath, Carbon::now()->addMinutes(3)
            );
        }


        $parent = User::find($parentid);
        $country = DB::table('countries')->select('id', 'name', 'sortname')->where('id',
            $parentusercheck->country)->first();

        $marketmedias = DB::table('marketplace_media_attachments')
                          ->select('filename')
                          ->where('marketplace_media_attachments.order_id', $id)
                          ->orderBy('id', 'DESC')
            // ->offset(0)
            // ->limit(3)
                          ->get()->toArray();
        $organizationkey = Session::get('organization_key');
        $env = env('AWS_SERVER').'/'.$organizationkey;
        $imagesslider = array();
        foreach ($marketmedias as $marketmedia) {

            $imagepath = $env . '/' . 'marketplace/' . $id . '/' . $marketmedia->filename;
            $bucketimage = Storage::disk('s3')->temporaryUrl(
                $imagepath, Carbon::now()->addMinutes(3)
            );
            $imagesslider[] = $bucketimage;
        }

        $pdf = PDF::loadView('marketplace.pdf',
            [
                'boat'                     => $order,
                'bottom'                   => $art,
                'model'                    => $models,
                'user'                     => $user,
                'boatarts'                 => $boatarts,
                'boattrailerid'            => $boattrailerid,
                'price'                    => number_format((float)$basedealerprice, 2, '.', ''),
                'total_due'                => $total_due,
                'total_amount'             => $total_amount,
                'aud_diposit'              => $aud_diposit,
                'sum'                      => $sum,
                'invoice'                  => $invoice,
                'usd_deposit'              => $usd_deposit,
                'balance_amount'           => $balance_amount,
                'audinvoiceitems'          => $audinvoiceitems,
                'total_final_retail_price' => $total_final_retail_price,
                'Finalretailprice'         => number_format((float)$baseretailprice, 2, '.', ''),
                'customboatitems'          => $customboatitems,
                'bucketimagelogo'          => $bucketimagelogo,
                'country'                  => $country,
                'parent'                   => $parent,
                'imagesslider'             => $imagesslider,
            ]);

        // return $pdf->stream();
        return $pdf->download('tojero_' . $id . '_' . time() . '.pdf');

    }
}
