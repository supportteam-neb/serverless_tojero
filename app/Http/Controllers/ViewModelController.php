<?php namespace App\Http\Controllers;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use PDF;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * Class ViewModelController
 *
 * @package    App\Http\Controllers
 * @author     Acconect
 */
class ViewModelController extends Controller
{

    /**
     * Constructor
     */
    public function __construct() { }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $user = Auth::user();
        $product_name = $this->getproductname();
        if ($user->hasPermissionTo('boat-view-model')) {
            $user = DB::table('users')->select('id', 'boats')->where('id', Auth::id())->first();
            $boat = json_decode($user->boats, true);

            if (is_array($boat)) {
                $data = DB::table('boat_modules')->select('id', 'name')->whereIn('id', $boat)->get();
            } else {
                $data = [];
            }

            return view('view-model.index', ['boats' => $data,'product_name'=>$product_name]);
        } else {
            abort(403, 'Invalid Access');
        }


    }

    /**
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function fetchYears(Request $request)
    {
        $data[ 'years' ] = DB::table('boat_years')->select('id', 'boat_id', 'year')
                             ->where(['boat_id' => $request->boat_id, 'price_list' => 1])->orderBy('year', 'DESC')
                             ->get();

        return $data;
    }

    /**
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function fetchModels(Request $request)
    {
        $data[ 'models' ] = DB::table('boat_models')->select('id', 'boat_id', 'year_id', 'name')
                              ->where(['boat_id' => $request->boat_id, 'year_id' => $request->year_id])->get();

        return $data;
    }

    /**
     * Return type of price list
     *
     * @return array
     */
    public function fetchPriceModel()
    {
        return [
            'retail_price' => 'Retail Price',
            'dealer_cost'  => 'Dealer Cost',
        ];
    }

    /**
     * @param Request $request
     * @return array
     */
    public function fetchModelsOptions(Request $request)
    {
        $input = $request->all();

        $modelId = $input[ 'model_id' ];

        $field_name = '';
        $client = '';
        if ( !empty($input[ 'permission' ])) {
            $permission = $input[ 'permission' ];
            if (in_array('retail_price', $permission)) {
                $field_name = "retail_price";
                $client = 'retail_price';
            }
            if (in_array('dealer_cost', $permission)) {
                $field_name = "dealer_cost";
                $client = 'dealer_cost';
            }
            if (in_array('dealer_cost', $permission) && in_array('retail_price', $permission)) {
                $field_name = 'retail_price, dealer_cost';
                $client = 'retail_price ,dealer_cost';
            }
        } else {
            return;
        }

        $finalarray = array();
        $modelOption = DB::select("select id, name from boat_models_options  WHERE model_id = $modelId order by ordering asc");

        //DB::enableQueryLog();
        //dd(DB::getQueryLog());

        $modelOption = json_decode(json_encode($modelOption), true);
        $i = 0;

        $newmodeloptions = [];
        foreach ($modelOption as $bt) {

            $imagescount = DB::table('boat_model_options_images')->where('option_id', '=', $bt['id'])->where('is_child', '=', 'N')->count();
            $bt['imagescount'] = $imagescount;
            $newmodeloptions[] = $bt;
        }
        $modelOption = $newmodeloptions;

        foreach ($modelOption as $moption) {

            $model_options_id = $moption[ 'id' ];
            $modelOptionspecs = "";
            $modelOptionspecs = DB::select("SELECT id,description, take_percent, $field_name,part_number,solid_color
                                                    FROM boat_models_options_specifications
                                                      WHERE model_options_id = $model_options_id ORDER BY ordering ASC");
            $modelOptionspecs = json_decode(json_encode($modelOptionspecs), true);

            $newmodelOptionspecs = [];
            foreach ($modelOptionspecs as $modelOptionspec)
            {
                $imagescount = DB::table('boat_options_images')->where('option_id', '=', $modelOptionspec['id'])->where('is_child', '=', 'N')->count();
                $modelOptionspec['imagescount'] = $imagescount;
                $newmodelOptionspecs[] = $modelOptionspec;
            }

            $finalarray[ $i ] = $modelOption[ $i ];
            $finalarray[ $i ][ 'specs' ] = $newmodelOptionspecs;

            $i++;
        }

        $boatname = DB::table('boat_modules')
                      ->where('id', $input[ 'boat_id' ])
                      ->first()
            ->name;

        $loggedId = Auth::user();

        if ($client == 'retail_price') {
            $dealerPer = 0;
            $retailPer = 0;
            $engineper = 0;
            $retailengineper = 0;

            // Get existing boat base percentage data (stored as JSON in the database)

            $product_percentage = $loggedId->product_percentage ?? [];
            $product_retail_percentage = $loggedId->product_retail_percentage ?? [];
            $product_engine_percentage = $loggedId->product_engine_percentage ?? [];
            $product_engine_retail_percentage = $loggedId->product_engine_retail_percentage ?? [];

            $boat_id = $input[ 'boat_id' ];
            $dealerPer = @$product_percentage[ $boat_id ] ?? 0;
            $retailPer = @$product_retail_percentage[ $boat_id ] ?? 0;
            $engineper = @$product_engine_percentage[ $boat_id ] ?? 0;
            $retailengineper = @$product_engine_retail_percentage[ $boat_id ] ?? 0;


            $data[ 'models_specs' ] = $finalarray;
            $data[ 'per' ] = $retailPer;
            $data[ 'retailengineper' ] = $retailengineper;
            $data[ 'permission' ] = $client;

//dd($client);
            return $data;
        } elseif ($client == 'dealer_cost') {
            $dealerPer = 0;
            $retailPer = 0;
            $engineper = 0;
            $retailengineper = 0;

            // Get existing boat base percentage data (stored as JSON in the database)

            $product_percentage = $loggedId->product_percentage ?? [];
            $product_retail_percentage = $loggedId->product_retail_percentage ?? [];
            $product_engine_percentage = $loggedId->product_engine_percentage ?? [];
            $product_engine_retail_percentage = $loggedId->product_engine_retail_percentage ?? [];

            $boat_id = $input[ 'boat_id' ];
            $dealerPer = @$product_percentage[ $boat_id ] ?? 0;
            $retailPer = @$product_retail_percentage[ $boat_id ] ?? 0;
            $engineper = @$product_engine_percentage[ $boat_id ] ?? 0;
            $retailengineper = @$product_engine_retail_percentage[ $boat_id ] ?? 0;

            $data[ 'models_specs' ] = $finalarray;
            $data[ 'per' ] = $dealerPer;
            $data[ 'engineper' ] = $engineper;
            $data[ 'permission' ] = $client;

            return $data;
        } elseif ($client == 'retail_price ,dealer_cost') {
            $dealerPer = 0;
            $retailPer = 0;
            $engineper = 0;
            $retailengineper = 0;

            // Get existing boat base percentage data (stored as JSON in the database)

            $product_percentage = $loggedId->product_percentage ?? [];
            $product_retail_percentage = $loggedId->product_retail_percentage ?? [];
            $product_engine_percentage = $loggedId->product_engine_percentage ?? [];
            $product_engine_retail_percentage = $loggedId->product_engine_retail_percentage ?? [];

            $boat_id = $input[ 'boat_id' ];
            $dealerPer = @$product_percentage[ $boat_id ] ?? 0;
            $retailPer = @$product_retail_percentage[ $boat_id ] ?? 0;
            $engineper = @$product_engine_percentage[ $boat_id ] ?? 0;
            $retailengineper = @$product_engine_retail_percentage[ $boat_id ] ?? 0;

            $data[ 'models_specs' ] = $finalarray;
            $data[ 'per_dealer' ] = $dealerPer;
            $data[ 'per_retail' ] = $retailPer;
            $data[ 'engineper' ] = $engineper;
            $data[ 'retailengineper' ] = $retailengineper;
            $data[ 'permission' ] = $client;

            return $data;
        }
    }

    /**
     * @param Request $request
     */
    public function fetchForTrailer(Request $request)
    {
        $user = Auth::user();

//        if ($user->hasPermissionTo('retail-price')) {
//            $field_name = "retail_price";
//        } elseif ($user->hasPermissionTo('dealer-price')) {
//            $field_name = "dealer_cost";
//        }
//dd($field_name);
        if ( !empty($request->permission)) {
            $permission = $request->permission;
            if (in_array('retail_price', $permission)) {
                $field_name = "retail_price";
                $client = 'retail_price';
            }
            if (in_array('dealer_cost', $permission)) {
                $field_name = "dealer_cost";
                $client = 'dealer_cost';
            }
            if (in_array('dealer_cost', $permission) && in_array('retail_price', $permission)) {
                $field_name = 'retail_price, dealer_cost';
                $client = 'retail_price ,dealer_cost';
            }
        } else {
            return;
        }

        $trailer = DB::table('boat_child_models_options')->select('id', 'models_options_specifications_id', 'name')
                     ->where('models_options_specifications_id', $request[ 'vid' ])->where('view',1)->orderBy('ordering', 'DESC')
                     ->get()->toArray();

        $newmodeloptions = [];
        foreach ($trailer as $bt) {

            $imagescount = DB::table('boat_model_options_images')->where('option_id', '=', $bt->id)->where('is_child', '=', 'Y')->count();
            $bt->imagescount = $imagescount;
            $newmodeloptions[] = $bt;
        }
        $trailer = $newmodeloptions;

        foreach ($trailer as $key => $value) {
//            $child = DB::table('boat_child_models_options_specifications')
//                       ->select('id', 'child_model_options_id', 'description', 'take_percent', "$field_name",
//                           'part_number')
//                       ->where('child_model_options_id', $value->id)->get()->toArray();
            $child = DB::select("SELECT id,child_model_options_id,description, take_percent, $field_name,part_number
                                                    FROM boat_child_models_options_specifications
                                                      WHERE child_model_options_id = $value->id ORDER BY ordering ASC");

            $newmodelOptionspecs = [];
            foreach ($child as $modelOptionspec)
            {
                $imagescount = DB::table('boat_options_images')->where('option_id', '=', $modelOptionspec->id)->where('is_child', '=', 'Y')->count();
                $modelOptionspec->imagescount = $imagescount;
                $newmodelOptionspecs[] = $modelOptionspec;
            }
            $trailer[ $key ]->ids = $newmodelOptionspecs;

        }

        $boatname = DB::table('boat_modules')
                      ->where('id', $request[ 'boat_id' ])
                      ->first()
            ->name;

        $loggedId = Auth::user();

        if ($client == 'retail_price') {
            $per = 0;
            $product_retail_percentage = $loggedId->product_retail_percentage ?? [];
            $boat_id = $request[ 'boat_id' ];
            $per = @$product_retail_percentage[ $boat_id ] ?? 0;



            return ['trailer' => $trailer, 'per' => $per, 'permission' => $client];

//dd($client);
            return $data;
        } elseif ($client == 'dealer_cost') {
            $per = 0;
            $product_percentage = $loggedId->product_percentage ?? [];
            $boat_id = $request[ 'boat_id' ];
            $per = @$product_percentage[ $boat_id ] ?? 0;


            return ['trailer' => $trailer, 'per' => $per, 'permission' => $client];
        } elseif ($client == 'retail_price ,dealer_cost') {
            $dealerPer = 0;
            $retailPer =0;
            $product_percentage = $loggedId->product_percentage ?? [];
            $product_retail_percentage = $loggedId->product_retail_percentage ?? [];
            $boat_id = $request[ 'boat_id' ];
            $retailPer = @$product_retail_percentage[ $boat_id ] ?? 0;
            $dealerPer = @$product_percentage[ $boat_id ] ?? 0;


            return [
                'trailer'        => $trailer,
                'trailer_dealer' => $dealerPer,
                'trailer_retail' => $retailPer,
                'permission'     => $client
            ];
        }

        $per = 0;
        $product_percentage = $loggedId->product_percentage ?? [];
        $boat_id = $request[ 'boat_id' ];
        $per = @$product_percentage[ $boat_id ] ?? 0;

        return ['trailer' => $trailer, 'per' => $per, 'permission' => $client];
    }

    /**
     * @param Request $request
     * @return float[]|int[]
     */
    public function fetchBasePrice(Request $request)
    {
        $boat = $request->boat;
        $year = $request->year;
        $model = $request->id_model;

        $user = Auth::user();
        if ( !empty($request->permission)) {
            $permission = $request->permission;
            if (in_array('retail_price', $permission)) {
                $price = "retail_price";
                $client = 'retail_price';
                $basePrice = DB::table('boat_models')->select('retail_price')
                               ->where(['boat_id' => $boat, 'year_id' => $year, 'id' => $model])->first();
            }
            if (in_array('dealer_cost', $permission)) {
                $price = "dealer_price";
                $client = 'dealer_price';
                $basePrice = DB::table('boat_models')->select('dealer_price')
                               ->where(['boat_id' => $boat, 'year_id' => $year, 'id' => $model])->first();
            }
            if (in_array('dealer_cost', $permission) && in_array('retail_price', $permission)) {
                $price = 'retail_price, dealer_price';
                $client = 'retail_dealer';
                $basePrice = DB::table('boat_models')->select('retail_price', 'dealer_price')
                               ->where(['boat_id' => $boat, 'year_id' => $year, 'id' => $model])->first();
            }
        } else {
            return;
        }


        $percentage = DB::table('users')->select('*')->where('id', Auth::id())->first();
        $boatname = DB::table('boat_modules')
                      ->where('id', $boat)
                      ->first()
            ->name;


        $baseper = 0;
        $retailbaseper = 0;

        $product_base_percentage = $user->product_base_percentage ?? [];
        $product_base_retail_percentage = $user->product_base_retail_percentage ?? [];

        $baseper = @$product_base_percentage[ $boat ] ?? 0;
        $retailbaseper = @$product_base_retail_percentage[ $boat ] ?? 0;


        if ($client == 'retail_price') {

            $base_priceretail = $basePrice->retail_price;

            $final_base_price_retail = ($retailbaseper / 100) * (float)$base_priceretail;

            $finalValue = $base_priceretail + $final_base_price_retail;


            return ['retailPercentage' => $finalValue, 'type' => 'retail_price'];
        } elseif ($client == 'dealer_price') {

            $base_price = $basePrice->dealer_price;

            $final_base_price = ($baseper / 100) * (float)$base_price;

            $finalValue = $base_price + $final_base_price;


            return ['dealerPercentage' => $finalValue, 'type' => 'dealer_price'];
        } elseif ($client == 'retail_dealer') {


            $base_price = $basePrice->dealer_price;

            $final_base_price = ($baseper / 100) * (float)$base_price;

            $dealerFinalValue = $base_price + $final_base_price;

            $base_priceretail = $basePrice->retail_price;

            $final_base_price_retail = ($retailbaseper / 100) * (float)$base_priceretail;

            $retailFinalValue = $base_priceretail + $final_base_price_retail;

            return [
                'retailPercentage' => $retailFinalValue,
                'dealerPercentage' => $dealerFinalValue,
                'type'             => 'retail_dealer'
            ];
        }
    }

    /**
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function print(Request $request, $id)
    {
        $user = Auth::user();
        if ($user->hasPermissionTo('boat-view-model')) {

            $connect = explode('&', $id);

            $modelId = $connect[ 0 ];
            if (in_array('retail_price', $connect)) {
                $field_name = "retail_price";
                $client = 'retail_price';
                $boatModal = 'retail_price';
            }
            if (in_array('dealer_cost', $connect)) {
                $field_name = "dealer_cost";
                $client = 'dealer_cost';
                $boatModal = 'dealer_price';
            }
            if (in_array('dealer_cost', $connect) && in_array('retail_price', $connect)) {
                $field_name = 'retail_price, dealer_cost';
                $client = 'retail_price ,dealer_cost';
                $boatModal = 'retail_price ,dealer_price';
            }


//            if ($user->hasPermissionTo('retail-price')) {
//                $field_name = "retail_price";
//                $type = 'retail_price';
//            } elseif ($user->hasPermissionTo('dealer-price')) {
//                $field_name = "dealer_cost";
//                $type = 'dealer_price';
//            }

            $finalarray = [];
            $modelOption = DB::select("select id, name from boat_models_options  WHERE model_id = $modelId order by ordering asc");

            $mustOptionsForTrailer = 'Manufacturer Options for Trailer (Must Select 1)';
            $modelOption = json_decode(json_encode($modelOption), true);
            $i = 0;
            foreach ($modelOption as $moption) {


                $model_options_id = $moption[ 'id' ];
                $modelOptionspecs = "";
                $modelOptionspecs = DB::select("SELECT id, description, take_percent, $field_name, part_number,solid_color
                                                        FROM boat_models_options_specifications
                                                        WHERE model_options_id = $model_options_id order by ordering asc");
                $modelOptionspecs = json_decode(json_encode($modelOptionspecs), true);

                $finalarray[ $i ] = $modelOption[ $i ];
                $finalarray[ $i ][ 'specs' ] = $modelOptionspecs;

                foreach ($modelOptionspecs as $v => $modelOptionspec) {

                    if ($moption[ 'name' ] == $mustOptionsForTrailer) {


                        $trailerId = $modelOptionspec[ 'id' ];
                        $trailer = DB::table('boat_child_models_options')
                                     ->select('id', 'models_options_specifications_id', 'name')
                                     ->where('models_options_specifications_id', $trailerId)->get()->toArray();
                        if ($trailer) {

                            $models_options_specifications_id = $trailer[ 0 ]->models_options_specifications_id;

                            if ($trailerId == $models_options_specifications_id) {
                                foreach ($trailer as $key => $trailerValue) {
//                                    $child = DB::table('boat_child_models_options_specifications')
//                                               ->select('id', 'child_model_options_id', 'description', 'take_percent',
//                                                   "$field_name as price", 'part_number')
//                                               ->where('child_model_options_id', $trailerValue->id)->get()->toArray();

                                    $child = DB::select("SELECT id,child_model_options_id,description, take_percent, $field_name,part_number
                                                    FROM boat_child_models_options_specifications
                                                      WHERE child_model_options_id = $trailerValue->id ORDER BY ordering ASC");
                                    $trailer[ $key ]->id = $child;
                                    //$trailer[ $key ] = $child;
                                }

                                $finalarray[ $i ][ 'specs' ][ $v ][ 'trailer' ] = $trailer;


                            }
                            //dd($extraSpecs);

                            //dd($extraSpecs);
                            // $finalarray[] = $extraSpecs;
                        }

                    }
                }

                $i++;
            }

            if (in_array('dealer_cost', $connect) && in_array('retail_price', $connect)) {
                $boat = DB::table('boat_models')->select('id', 'boat_id', 'year_id', 'name', 'retail_price',
                    'dealer_price')
                    //->select("$type AS price")
                          ->where('id', $modelId)->first();
            } else {
                $boat = DB::table('boat_models')->select('id', 'boat_id', 'year_id', 'name', "$boatModal")
                    //->select("$type AS price")
                          ->where('id', $modelId)->first();
            }

            $boatname = DB::table('boat_modules')
                          ->where('id', $boat->boat_id)
                          ->first()->name;

            $boatYear = DB::table('boat_years')->select('year')->where('id', $boat->year_id)->first();

            $boatYearModel = str_replace('Boats', '', $boatname) . '' . $boatYear->year . ' ' . $boat->name;

            $loggedId = Auth::user();
            // $per = $loggedId[ 'percentage' ];

            $per = 0;
            $retailper = 0;
            $baseper = 0;
            $retailbaseper = 0;
            $engineper = 0;
            $retailengineper = 0;

            // Get existing boat base percentage data (stored as JSON in the database)

            $product_percentage = $loggedId->product_percentage ?? [];
            $product_retail_percentage = $loggedId->product_retail_percentage ?? [];
            $product_base_percentage = $loggedId->product_base_percentage ?? [];
            $product_base_retail_percentage = $loggedId->product_base_retail_percentage ?? [];
            $product_engine_percentage = $loggedId->product_engine_percentage ?? [];
            $product_engine_retail_percentage = $loggedId->product_engine_retail_percentage ?? [];

            /*$boat_modules = DB::table('boat_modules')
                              ->where('name', 'LIKE', '%' . $boatname . '%')->get()->first();*/

            $boat_id = $boat->boat_id;
            $per = @$product_percentage[ $boat_id ] ?? 0;
            $retailper = @$product_retail_percentage[ $boat_id ] ?? 0;
            $baseper = @$product_base_percentage[ $boat_id ] ?? 0;
            $retailbaseper = @$product_base_retail_percentage[ $boat_id ] ?? 0;
            $engineper = @$product_engine_percentage[ $boat_id ] ?? 0;
            $retailengineper = @$product_engine_retail_percentage[ $boat_id ] ?? 0;



            $data[ 'models_specs' ] = $finalarray;
            $data[ 'per' ] = $per;
            $data[ 'retail_per' ] = $retailper;

//        echo '<pre>';
//        print_r($finalarray);
//        echo '<pre>';
//        exit();

            $organizationkey = Session::get('organization_key');
            $env = env('AWS_SERVER').'/'.$organizationkey;
            $boats = DB::table('boat_modules')
                       ->where('id', $boat->boat_id)->get()->toArray();

            $bucketimagelogo = '';
            if ($boats[ 0 ]->boat_logo != "") {
                $imagepath = $env . '/' . $boats[ 0 ]->boat_logo;
                $bucketimagelogo = Storage::disk('s3')->temporaryUrl(
                    $imagepath, Carbon::now()->addMinutes(3)
                );
            }
            $parentusercheck = User::find(Auth::id());

            if ($parentusercheck->parent_company == 0) {
                $parentid = Auth::id();
            } else {
                $parentid = $parentusercheck->parent_company;
            }

            $parent = User::find($parentid);
            $country = DB::table('countries')->select('id', 'name', 'sortname')->where('id',
                $parentusercheck->country)->first();
            if (in_array('dealer_cost', $connect) && in_array('retail_price', $connect)) {

                $pdf = PDF::loadView('view-model.pdf', [
                    'user'          => Auth::user(),
                    'bottom'        => $finalarray,
                    'boatYearModel' => $boatYearModel,
                    'retail_price'  => $boat->retail_price,
                    'dealer_price'  => $boat->dealer_price,
                    'per'           => $per,
                    'retail_per'    => $retailper,
                    'permission'    => 'retail_deliver',
                    'engineper' => $engineper,
                    'retailengineper' => $retailengineper,
                    'baseper' => $baseper,
                    'retailbaseper' => $retailbaseper,
                    'bucketimagelogo'          => $bucketimagelogo,
                    'parent'                   => $parent,
                    'country'                  => $country,
                ]);

                return $pdf->download(env('APP_INVOICE_URL') . $modelId . '_' . time() . '.pdf');
            } elseif (in_array('retail_price', $connect)) {
                $pdf = PDF::loadView('view-model.pdf', [
                    'user'          => Auth::user(),
                    'bottom'        => $finalarray,
                    'boatYearModel' => $boatYearModel,
                    'price'         => $boat->retail_price,
                    'per'           => $per,
                    'retail_per'    => $retailper,
                    'permission'    => 'retail_permission',
                    'engineper' => $engineper,
                    'retailengineper' => $retailengineper,
                    'baseper' => $baseper,
                    'retailbaseper' => $retailbaseper,
                    'bucketimagelogo'          => $bucketimagelogo,
                    'parent'                   => $parent,
                    'country'                  => $country,
                ]);

                return $pdf->download(env('APP_INVOICE_URL') . $modelId . '_' . time() . '.pdf');
            } elseif (in_array('dealer_cost', $connect)) {
                $pdf = PDF::loadView('view-model.pdf', [
                    'user'          => Auth::user(),
                    'bottom'        => $finalarray,
                    'boatYearModel' => $boatYearModel,
                    'price'         => $boat->dealer_price,
                    'per'           => $per,
                    'permission'    => 'deliver_permission',
                    'engineper' => $engineper,
                    'retailengineper' => $retailengineper,
                    'baseper' => $baseper,
                    'retailbaseper' => $retailbaseper,
                    'bucketimagelogo'          => $bucketimagelogo,
                    'parent'                   => $parent,
                    'country'                  => $country,
                ]);
              //  return $pdf->stream();
                return $pdf->download(env('APP_INVOICE_URL') . $modelId . '_' . time() . '.pdf');
            }

        } else {
            abort(403, 'Invalid Access');
        }
    }

    /**
     * @param Request $request
     */
    public function fetchForTrailerPrint(Request $request)
    {
        $trailer = DB::table('boat_child_models_options')->select('id', 'models_options_specifications_id', 'name')
                     ->where('models_options_specifications_id', $request[ 'vid' ])->get()->toArray();

        foreach ($trailer as $key => $value) {
            $child = DB::table('boat_child_models_options_specifications')
                       ->select('id', 'child_model_options_id', 'description', 'take_percent', 'dealer_cost',
                           'retail_price', 'part_number')
                       ->where('child_model_options_id', $value->id)->get()->toArray();
            $trailer[ $key ]->id = $child;

        }

        return $trailer;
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
