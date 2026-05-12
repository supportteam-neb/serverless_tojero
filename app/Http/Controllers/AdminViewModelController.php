<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use PDF;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AdminViewModelController extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $user = Auth::user();

        if ($user->hasPermissionTo('admin-view-model')) {
            $user = DB::table('users')->select('id', 'boats')->where('id', Auth::id())->first();
            $boat = json_decode($user->boats, true);

            if (is_array($boat)) {
                $data = DB::table('boat_modules')->select('id', 'name')->whereIn('id', $boat)->get();
            } else {
                $data = [];
            }
            $product_name = $this->getproductname();
            return view('admin-view-model.index', ['boats' => $data,'product_name'=>$product_name]);
        } else {
            abort(403, 'USER DOES NOT HAVE THE RIGHT PERMISSIONS.');
        }
    }

    /**
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function fetchYears(Request $request)
    {
        $data[ 'years' ] = DB::table('boat_years')->select('id', 'boat_id', 'year')
                             ->where('boat_id', $request->boat_id)->orderBy('year', 'DESC')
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
     * @param Request $request
     * @return float[]|int[]
     */
    public function fetchBasePrice(Request $request)
    {
        $boat = $request->boat;
        $year = $request->year;
        $model = $request->id_model;

        $basePrice = DB::table('boat_models')->select('retail_price', 'dealer_price')
                       ->where(['boat_id' => $boat, 'year_id' => $year, 'id' => $model])->first();

        return $basePrice;
    }

    /**
     * @param Request $request
     * @return array
     */
    public function fetchModelsOptions(Request $request)
    {
        $input = $request->all();

        $modelId = $input[ 'model_id' ];

        $finalarray = array();
        $modelOption = DB::select("select id, name, view, flag from boat_models_options  WHERE model_id = $modelId order by ordering asc");

        $modelOption = json_decode(json_encode($modelOption), true);
        $i = 0;
        foreach ($modelOption as $moption) {

            $model_options_id = $moption[ 'id' ];
            $modelOptionspecs = "";
            $modelOptionspecs = DB::select("select id,description,take_percent,retail_price,dealer_cost,part_number, view, flag,solid_color
                                                        from boat_models_options_specifications  WHERE model_options_id = $model_options_id order by ordering asc");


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

        $data[ 'models_specs' ] = $finalarray;

        return $data;
    }

    public function fetchModelTrailer(Request $request)
    {
        $trailer = DB::table('boat_child_models_options')->select('id', 'models_options_specifications_id', 'name')
                     ->where('models_options_specifications_id', $request[ 'vid' ])->where('view',
                1)->orderBy('ordering', 'DESC')
                     ->get()->toArray();
        foreach ($trailer as $key => $value) {
            $child = DB::table('boat_child_models_options_specifications')
                       ->select('id', 'child_model_options_id', 'description', 'take_percent', 'retail_price',
                           'dealer_cost', 'part_number', 'view', 'flag')
                       ->where('child_model_options_id', $value->id)->orderBy('ordering', 'ASC')->get()->toArray();
            $trailer[ $key ]->id = $child;

        }

        return ['trailer' => $trailer];
    }

    /**
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function print(Request $request, $id)
    {
        $user = Auth::user();
        if ($user->hasPermissionTo('admin-view-model')) {

            $modelId = $id;

            $finalarray = [];
            $modelOption = DB::select("select id, name from boat_models_options  WHERE model_id = $modelId order by ordering asc");

            $mustOptionsForTrailer = 'Manufacturer Options for Trailer (Must Select 1)';
            $modelOption = json_decode(json_encode($modelOption), true);
            $i = 0;
            foreach ($modelOption as $moption) {


                $model_options_id = $moption[ 'id' ];
                $modelOptionspecs = "";
                $modelOptionspecs = DB::select("select id,description,take_percent,retail_price,dealer_cost,part_number from boat_models_options_specifications  WHERE model_options_id = $model_options_id order by ordering asc");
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
                                    $child = DB::table('boat_child_models_options_specifications')
                                               ->select('id', 'child_model_options_id', 'description', 'take_percent',
                                                   'retail_price', 'dealer_cost', 'part_number')
                                               ->where('child_model_options_id', $trailerValue->id)->get()->toArray();
                                    $trailer[ $key ]->id = $child;
                                }

                                $finalarray[ $i ][ 'specs' ][ $v ][ 'trailer' ] = $trailer;


                            }
                        }

                    }
                }

                $i++;
            }

            $boat = DB::table('boat_models')->select('id', 'boat_id', 'year_id', 'name', 'retail_price', 'dealer_price')
                //->select("$type AS price")
                      ->where('id', $id)->first();

            $boatname = DB::table('boat_modules')
                          ->where('id', $boat->boat_id)
                          ->first()->name;

            $boatModules = DB::table('boat_modules')->where('id', $boat->boat_id)
                             ->first();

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

            $boatYear = DB::table('boat_years')->select('year')->where('id', $boat->year_id)->first();

            $boatYearModel = str_replace('Boats', '', $boatname) . '' . $boatYear->year . ' ' . $boat->name;


            $pdf = PDF::loadView('admin-view-model.pdf', [
                'user'          => Auth::user(),
                'bottom'        => $finalarray,
                'boatYearModel' => $boatYearModel,
                'boat_price'    => $boat,
                'boatModules'  => $boatModules,
                'bucketimagelogo' => $bucketimagelogo,
            ]);

            return $pdf->download(env('APP_INVOICE_URL') . $id . '_' . time() . '.pdf');
        } else {
            abort(403, 'Invalid Access');
        }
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

    public function fetchModelsOptionsAdminView(Request $request)
    {
        $input = $request->all();

        $modelId = $input[ 'model_id' ];
        $flag = $input[ 'flag' ];
        $boat_id = $input[ 'boat_id' ];
        $year_id = $input[ 'year_id' ];
        $basePrice = DB::table('boat_models')->select('retail_price', 'dealer_price')
                       ->where(['boat_id' => $boat_id, 'year_id' => $year_id, 'id' => $modelId])->first();


        if ($flag == 0) {


            $boat_models = DB::select("select id, name, view, flag from boat_models_options  WHERE model_id = $modelId order by ordering asc");

            $boat_models = json_decode(json_encode($boat_models), true);
            $mustOptionsForTrailer = 'Manufacturer Options for Trailer (Must Select 1)';

            $newmodelOption = [];
            foreach ($boat_models as $modelOptionspec)
            {
                $imagescount = DB::table('boat_model_options_images')->where('option_id', '=', $modelOptionspec['id'])->where('is_child', '=', 'N')->count();
                $modelOptionspec['imagescount'] = $imagescount;
                $newmodelOption[] = $modelOptionspec;
            }

            $finalarray = array();

            $i = 0;
            $alltrailer = [];

            foreach ($newmodelOption as $boat_model) {


                $modelname = @$boat_model[ 'name' ];

                if ($modelname != "" && $mustOptionsForTrailer == $modelname) {

                    $model_options_id = $boat_model[ 'id' ];
                    $boat_models_specifications = "";
                    $boat_models_specifications = DB::select("select id,description,take_percent,retail_price,dealer_cost,part_number, view, flag,solid_color  from boat_models_options_specifications  WHERE model_options_id = $model_options_id order by ordering asc");
                    $boat_models_specifications = json_decode(json_encode($boat_models_specifications), true);


                    $newmodelOptionspecs = [];
                    foreach ($boat_models_specifications as $modelOptionspec)
                    {
                        $imagescount = DB::table('boat_options_images')->where('option_id', '=', $modelOptionspec['id'])->where('is_child', '=', 'N')->count();
                        $modelOptionspec['imagescount'] = $imagescount;
                        $newmodelOptionspecs[] = $modelOptionspec;
                    }

                    foreach ($newmodelOptionspecs as $boat_child_spec_key => $boat_models_specification) {

                        $models_options_specifications_id = @$boat_models_specification[ 'id' ];

                        $boat_child_trailers = DB::table('boat_child_models_options')->select('id',
                            'models_options_specifications_id',
                            'name')
                                                 ->where('models_options_specifications_id',
                                                     $models_options_specifications_id)->where('view',
                                1)->orderBy('ordering', 'DESC')
                                                 ->get()->toArray();

                        if ($boat_child_trailers) {
                            $newboat_child_trailers = [];
                            foreach ($boat_child_trailers as $bt) {

                                $imagescount = DB::table('boat_model_options_images')->where('option_id', '=', $bt->id)->where('is_child', '=', 'Y')->count();
                                $bt->imagescount = $imagescount;
                                $newboat_child_trailers = $bt;
                            }

                            foreach ($boat_child_trailers as $key => $value) {



                                $boat_child_trailers_options = DB::table('boat_child_models_options_specifications')
                                                                 ->select('id', 'child_model_options_id', 'description',
                                                                     'take_percent',
                                                                     'retail_price',
                                                                     'dealer_cost', 'part_number', 'view', 'flag')
                                                                 ->where('child_model_options_id',
                                                                     $value->id)->orderBy('ordering',
                                        'ASC')->get()->toArray();

                                $newmodelOptionspecs = [];
                                foreach ($boat_child_trailers_options as $modelOptionspec)
                                {
                                    $imagescount = DB::table('boat_options_images')->where('option_id', '=', $modelOptionspec->id)->where('is_child', '=', 'Y')->count();
                                    $modelOptionspec->imagescount = $imagescount;
                                    $newmodelOptionspecs[] = $modelOptionspec;
                                }

                                if ($boat_child_trailers_options) {
                                    $boat_models_specifications[ $boat_child_spec_key ][ 'child_models' ] = $boat_child_trailers;

                                    $boat_models_specifications[ $boat_child_spec_key ][ 'child_models' ][ $key ]->child_model_specs = $newmodelOptionspecs;
                                }
                            }

                        }
                    }


                    $finalarray[ $i ] = $newmodelOption[ $i ];
                    $finalarray[ $i ][ 'specs' ] = $boat_models_specifications;


                } else {

                    $model_options_id = $boat_model[ 'id' ];
                    $boat_models_specifications = "";
                    $boat_models_specifications = DB::select("select id,description,take_percent,retail_price,dealer_cost,part_number, view, flag,solid_color  from boat_models_options_specifications  WHERE model_options_id = $model_options_id order by ordering asc");
                    $boat_models_specifications = json_decode(json_encode($boat_models_specifications), true);
                    $newmodelOptionspecs = [];
                    foreach ($boat_models_specifications as $modelOptionspec)
                    {
                        $imagescount = DB::table('boat_options_images')->where('option_id', '=', $modelOptionspec['id'])->where('is_child', '=', 'N')->count();
                        $modelOptionspec['imagescount'] = $imagescount;
                        $newmodelOptionspecs[] = $modelOptionspec;
                    }



                    $finalarray[ $i ] = $newmodelOption[ $i ];
                    $finalarray[ $i ][ 'specs' ] = $newmodelOptionspecs;


                }


                $i++;
            }

        } else {


          /*  $data = DB::table('boat_models_options')
                      ->leftJoin('boat_models_options_specifications', 'boat_models_options.id', '=',
                          'boat_models_options_specifications.model_options_id')
                      ->rightJoin('boat_child_models_options', 'boat_models_options_specifications.id', '=',
                          'boat_child_models_options.models_options_specifications_id')
                      ->rightJoin('boat_child_models_options_specifications', 'boat_child_models_options.id', '=',
                          'boat_child_models_options_specifications.child_model_options_id')
                      ->select('boat_models_options.id', 'boat_models_options.name', 'boat_models_options.view',
                          'boat_models_options.flag', 'boat_models_options_specifications.id as modelspecs_id',
                          'boat_models_options_specifications.description as modelspecs_desc',
                          'boat_models_options_specifications.take_percent as modelspecs_tp',
                          'boat_models_options_specifications.retail_price as modelspecs_rp',
                          'boat_models_options_specifications.dealer_cost as modelspecs_dc',
                          'boat_models_options_specifications.part_number as modelspecs_pn',
                          'boat_models_options_specifications.view as modelspecs_view',
                          'boat_models_options_specifications.flag as modelspecs_flag',
                          'boat_child_models_options.id as child_models_id',
                          'boat_child_models_options.name as child_models_name',
                          'boat_child_models_options.models_options_specifications_id as child_models_spec_id',
                          'boat_child_models_options_specifications.id as chilsmodelspecs_id',
                          'boat_child_models_options_specifications.description as chilsmodelspecs_desc',
                          'boat_child_models_options_specifications.take_percent as childmodelspecs_tp',
                          'boat_child_models_options_specifications.retail_price as childmodelspecs_rp',
                          'boat_child_models_options_specifications.dealer_cost as childmodelspecs_dc',
                          'boat_child_models_options_specifications.part_number as childmodelspecs_pn',
                          'boat_child_models_options_specifications.view as childmodelspecs_view',
                          'boat_child_models_options_specifications.flag as childmodelspecs_flag')
                      ->where('boat_models_options.view', 1)
                      ->where('boat_models_options_specifications.view', 1)
                      ->where('boat_child_models_options.view', 1)
                      ->where('boat_child_models_options_specifications.view', 1)
                      ->where(
                          function ($query) {
                              return $query
                                  ->where('boat_models_options.flag', 1)
                                  ->orWhere('boat_models_options_specifications.flag', 1)
                                  ->orWhere('boat_child_models_options.flag', 1)
                                  ->orWhere('boat_child_models_options_specifications.flag', 1);
                          })
                      ->where('boat_models_options.model_id', $modelId)
                      ->orderBy('boat_models_options.ordering',
                          'ASC')->get()->toArray();*/

            $boat_models = DB::select("select id, name, view, flag from boat_models_options  WHERE model_id = $modelId order by ordering asc");

            $boat_models = json_decode(json_encode($boat_models), true);
            $mustOptionsForTrailer = 'Manufacturer Options for Trailer (Must Select 1)';

            $newmodelOption = [];
            foreach ($boat_models as $modelOptionspec)
            {
                $imagescount = DB::table('boat_model_options_images')->where('option_id', '=', $modelOptionspec['id'])->where('is_child', '=', 'N')->count();
                $modelOptionspec['imagescount'] = $imagescount;
                $newmodelOption[] = $modelOptionspec;
            }
            $finalarray = array();

            $i = 0;
            $alltrailer = [];

            foreach ($newmodelOption as $boat_model) {


                $modelname = @$boat_model[ 'name' ];
                $modelflag = $boat_model[ 'flag' ];

                if ($modelname != "" && $mustOptionsForTrailer == $modelname) {


                    $model_options_id = $boat_model[ 'id' ];
                    $boat_models_specifications = "";
                    $boat_models_specifications = DB::select("select id,description,take_percent,retail_price,dealer_cost,part_number, view, flag,solid_color   from boat_models_options_specifications  WHERE model_options_id = $model_options_id and view = 1 order by ordering asc");
                    $boat_models_specifications = json_decode(json_encode($boat_models_specifications), true);


                    foreach ($boat_models_specifications as $boat_child_spec_key => $boat_models_specification) {

                        $models_options_specifications_id = @$boat_models_specification[ 'id' ];
                        $boat_models_specificationsflag = @$boat_models_specification[ 'flag' ];
                        $boat_child_trailers = DB::table('boat_child_models_options')->select('id',
                            'models_options_specifications_id',
                            'name','view','flag')
                                                 ->where('models_options_specifications_id',
                                                     $models_options_specifications_id)->where('view',
                                1)->orderBy('ordering', 'ASC')
                                                 ->get()->toArray();


                        if (count($boat_child_trailers) > 0) {

                            foreach ($boat_child_trailers as $key => $value) {


                                $boat_child_trailers_options = DB::table('boat_child_models_options_specifications')
                                                                 ->select('id', 'child_model_options_id', 'description',
                                                                     'take_percent',
                                                                     'retail_price',
                                                                     'dealer_cost', 'part_number', 'view', 'flag')
                                                                 ->where('child_model_options_id',
                                                                     $value->id)->where('view',
                                        1)->orderBy('ordering',
                                        'ASC')->get()->toArray();
                                $boat_child_trailersflag = $value->flag;
                                $boat_child_trailers_optionsnew = [];
if(count($boat_child_trailers_options) == 0){

    unset($boat_child_trailers[$key]);
}
                                    foreach ($boat_child_trailers_options as $boat_child_trailers_option) {
                                        $boat_child_trailers_optionsflag = $boat_child_trailers_option->flag;
                                        $imagescount = DB::table('boat_model_options_images')->where('option_id', '=', $boat_child_trailers_option->id)->where('is_child', '=', 'Y')->count();
                                        $boat_child_trailers_option->imagescount = $imagescount;
                                        if ($boat_child_trailers_optionsflag == 1) {
                                            $boat_child_trailers_optionsnew[] = $boat_child_trailers_option;
                                        }

                                    }

                                    if (count($boat_child_trailers_optionsnew) > 0) {

                                        $boat_models_specifications[ $boat_child_spec_key ][ 'child_models' ][ $key ] = $boat_child_trailers[$key ];

                                        $boat_models_specifications[ $boat_child_spec_key ][ 'child_models' ][ $key ]->child_model_specs = $boat_child_trailers_optionsnew;

                                        $finalarray[ $i ] = $newmodelOption[ $i ];
                                        $finalarray[ $i ][ 'specs' ] = $boat_models_specifications;

                                    }elseif ($value->flag == 1 && count($boat_child_trailers_optionsnew) > 0){
                                        $boat_models_specifications[ $boat_child_spec_key ][ 'child_models' ][ $key ] = $boat_child_trailers[$key ];

                                        $boat_models_specifications[ $boat_child_spec_key ][ 'child_models' ][ $key ]->child_model_specs = $boat_child_trailers_optionsnew;
                                        $finalarray[ $i ] = $newmodelOption[ $i ];
                                        $finalarray[ $i ][ 'specs' ] = $boat_models_specifications;

                                    }elseif ($value->flag == 1 && count($boat_child_trailers_optionsnew) == 0)
                                    {
                                        $boat_models_specifications[ $boat_child_spec_key ][ 'child_models' ][ $key ] = $boat_child_trailers[$key ];

                                        $boat_models_specifications[ $boat_child_spec_key ][ 'child_models' ][ $key ]->child_model_specs = $boat_child_trailers_options;
                                        $finalarray[ $i ] = $newmodelOption[ $i ];
                                        $finalarray[ $i ][ 'specs' ] = $boat_models_specifications;
                                    }

                            }

                        }else{

                            unset($boat_models_specifications[$boat_child_spec_key]);
                        }
                    }


                } else {

                    $model_options_id = $boat_model[ 'id' ];
                    $boat_models_specifications = "";
                    $modelflag = $boat_model[ 'flag' ];
                    $boat_models_specifications = DB::select("select id,description,take_percent,retail_price,dealer_cost,part_number, view, flag
                                                        from boat_models_options_specifications  WHERE model_options_id = $model_options_id and view = 1  order by ordering asc");
                    $boat_models_specifications = json_decode(json_encode($boat_models_specifications), true);
                    $boat_models_specificationsnew = [];
                    foreach ($boat_models_specifications as $boat_models_specification)
                    {
                        $flagspec = $boat_models_specification['flag'];
                        $imagescount = DB::table('boat_model_options_images')->where('option_id', '=', $boat_models_specification['id'])->where('is_child', '=', 'Y')->count();
                        $boat_models_specification['imagescount'] = $imagescount;
                        if($flagspec == 1)
                        {
                            $boat_models_specificationsnew[] = $boat_models_specification;
                        }

                    }

                    if($boat_models_specificationsnew) {
                        $finalarray[ $i ] = $boat_models[ $i ];
                        $finalarray[ $i ][ 'specs' ] = $boat_models_specificationsnew;
                    }elseif ($boat_models[ $i ]['flag'] == 1 && count($boat_models_specificationsnew) > 0){
                        $finalarray[ $i ] = $boat_models[ $i ];
                        $finalarray[ $i ][ 'specs' ] = $boat_models_specificationsnew;
                    }elseif ($boat_models[ $i ]['flag'] == 1 && count($boat_models_specificationsnew) == 0){
                        $finalarray[ $i ] = $boat_models[ $i ];
                        $finalarray[ $i ][ 'specs' ] = $boat_models_specifications;
                    }

                }


                $i++;
            }

        }


        $data[ 'retail_price' ] = $basePrice->retail_price;
        $data[ 'dealer_price' ] = $basePrice->dealer_price;


        $user = Auth::user();

        if ($user->hasPermissionTo('retail-price')) {

            $field_name = "retail_price";


        } elseif ($user->hasPermissionTo('dealer-price')) {

            $field_name = "dealer_cost";


        }


        $boatname = DB::table('boat_modules')
                      ->where('id', $input[ 'boat_id' ])
                      ->first()
            ->name;

        $loggedId = Auth::user();
        // $per = $loggedId[ 'percentage' ];
        $per = 0;
        $retailper = 0;

        // Get existing boat base percentage data (stored as JSON in the database)

        $product_percentage = $loggedId->product_percentage ?? [];
        $product_retail_percentage = $loggedId->product_retail_percentage ?? [];

        /*$boat_modules = DB::table('boat_modules')
                          ->where('name', 'LIKE', '%' . $boatname . '%')->get()->first();*/

        $boat_id = $input[ 'boat_id' ];
        $per = @$product_percentage[ $boat_id ] ?? 0;
        $retailper = @$product_retail_percentage[ $boat_id ] ?? 0;



        $data[ 'models_specs' ] = $finalarray;
        $data[ 'per' ] = $per;
        $data[ 'retail_price' ] = $basePrice->retail_price;
        $data[ 'dealer_price' ] = $basePrice->dealer_price;

        return $data;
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
