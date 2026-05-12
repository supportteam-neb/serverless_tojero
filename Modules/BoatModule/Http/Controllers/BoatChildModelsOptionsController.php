<?php

namespace Modules\BoatModule\Http\Controllers;

use App\Imports\AdminImport;
use Carbon\Carbon;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use Modules\BoatModule\Entities\BoatModule;
use PhpOffice\PhpSpreadsheet\IOFactory;

class BoatChildModelsOptionsController extends Controller
{

    /**
     * Constructor
     */
    public function __construct()
    {
        $this->middleware('permission:boat-model-child', ['only' => ['index', 'create', 'edit', 'update', 'destroy','store']]);
    }

    /**
     * Display a listing of the resource.
     *
     * @return Renderable
     */
    public function index()
    {

        if (Auth::user()->hasRole('SuperAdmin') || Auth::user()->hasRole('master')) {
            $data = BoatModule::get(["name", "id"]);
        }else{

            $authuser = Auth::user();
            $adminboats = $authuser->boats;
            $admindata = json_decode($adminboats, true) ?? []; // Decode JSON (or set empty array)

            $data = BoatModule::wherein('id', $admindata)->get(["name", "id"]);
        }
        $product_name = $this->getproductname();
        return view('boatmodule::boatchildmodels.index', compact('data', 'product_name'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Renderable
     */
    public function create()
    {
        if (Auth::user()->hasRole('SuperAdmin') || Auth::user()->hasRole('master')) {
            $data = BoatModule::get(["name", "id"]);
        }else{

            $authuser = Auth::user();
            $adminboats = $authuser->boats;
            $admindata = json_decode($adminboats, true) ?? []; // Decode JSON (or set empty array)

            $data = BoatModule::wherein('id', $admindata)->get(["name", "id"]);
        }
        $product_name = $this->getproductname();
        return view('boatmodule::boatchildmodels.create', compact('data', 'product_name'));
    }

    public function UpdateChildModels()
    {

        if (Auth::user()->hasRole('SuperAdmin') || Auth::user()->hasRole('master')) {
            $data = BoatModule::get(["name", "id"]);
        }else{

            $authuser = Auth::user();
            $adminboats = $authuser->boats;
            $admindata = json_decode($adminboats, true) ?? []; // Decode JSON (or set empty array)

            $data = BoatModule::wherein('id', $admindata)->get(["name", "id"]);
        }
        $product_name = $this->getproductname();
        return view('boatmodule::boatchildmodels.updatechildmodel', compact('data', 'product_name'));


    }

    /**
     * Store a newly created resource in storage.
     *
     * @param Request $request
     * @return Renderable
     */
    public function store(Request $request)
    {

        $input = $request->all();

        //  print_r($input); die;

        $request->validate([

            'file' => 'required|mimes:xlsx,xls',
        ]);
        $product_name = $this->getproductname();
        try {
            $fileName = $request->file('file')->getClientOriginalName();
            $upload = $request->file->move(public_path('uploads'), $fileName);

            $sheets = Excel::toArray(new AdminImport, public_path('uploads') . '/' . $fileName);

            $sheetitems = $sheets[ 0 ];


            $selectcolumn1 = "(Select";
            $selectcolumn2 = "(Must Select";
            $headings = array();
            $excelarray = array();
            $i = 0;
            $j = 0;
            $xlskeys = array();
            foreach ($sheetitems as $sheet) {
                foreach ($sheet as $sheetkey => $sheetitem) {

                    if ($sheetitem === "Description") {
                        $xlskeys[ 'desckey' ] = $sheetkey;
                    } elseif ($sheetitem === "Take%") {

                        $xlskeys[ 'takekey' ] = $sheetkey;
                    } elseif ($sheetitem === "Dealer Cost") {

                        $xlskeys[ 'dckey' ] = $sheetkey;
                    } elseif ($sheetitem === "Retail Price") {

                        $xlskeys[ 'rekey' ] = $sheetkey;
                    } elseif ($sheetitem === "Part Number") {

                        $xlskeys[ 'partkey' ] = $sheetkey;
                    }
                    if (strpos($sheetitem, $selectcolumn1) !== false || strpos($sheetitem, $selectcolumn2) !== false) {
                        $headings[ $i ] = $sheetitem;

                    }

                }
                $i++;
            }

            // print_r($headings); die;
            $finalarray = array();

            $keys = array_keys($headings);
            $lastKeyheadings = key(array_slice($headings, -1, 1, true));
            $laskKeysheetitems = key(array_slice($sheetitems, -1, 1, true));

            foreach (array_keys($keys) as $index) {
                $excelarray = array();
                $current_key = current($keys); // or $current_key = $keys[$index];
                //$current_value = $headings[$current_key]; // or $current_value = $a[$keys[$index]];

                $next_key = next($keys);
                // $next_value = $a[$next_key] ?? null;

                //   echo  "{$index}: current = ({$current_key} => {$current_value}); next = ({$next_key} => {$next_value})\n";
                $excelarray[ $current_key ] = $sheetitems[ $current_key ][ $xlskeys[ 'desckey' ] ];
                for ($j = $current_key + 1; $j < $next_key; $j++) {

                    $excelarray[ $j ] = $sheetitems[ $j ];
                }
                if ($current_key == $lastKeyheadings) {

                    for ($j = $lastKeyheadings + 1; $j <= $laskKeysheetitems; $j++) {

                        $excelarray[ $j ] = $sheetitems[ $j ];
                    }

                }
                $finalarray[] = $excelarray;


            }

            $ordering = 0;
            for ($i = 0; $i < count($finalarray); $i++) {

                $firstelement = current($finalarray[ $i ]);
                array_shift($finalarray[ $i ]);

                $specifications = $finalarray[ $i ];
                // $firstelement = "Manufacturer Options for " . $firstelement;
                $ordering = $i + 1;

                $model_child_options = DB::table('boat_child_models_options')
                                         ->where('name', 'like', '%' . $firstelement . '%')
                                         ->where('models_options_specifications_id',
                                             $input[ 'model-option-specs' ])->get();

                if (count($model_child_options) > 0) {

                    $datamodel = array();
                    $model_child_options_id = $model_child_options[ 0 ]->id;
                    $nameold = $model_child_options[ 0 ]->name;

                    if ($nameold !== $firstelement) {

                        $datamodel[ 'name' ] = $firstelement;
                        $datamodel[ 'updated_at' ] = Carbon::now();

                        DB::table('boat_child_models_options')
                          ->where('id', $model_child_options_id)
                          ->update($datamodel);
                    }


                } else {

                    $orderings = DB::table('boat_child_models_options')
                                   ->select('ordering')
                                   ->where('models_options_specifications_id',
                                       $input[ 'model-option-specs' ])->orderBy('ordering', 'DESC')->first();

                    if (empty($orderings)) {
                        $ordering = 1;
                    } else {
                        $ordering = $orderings->ordering + 1;
                    }
                    $values = array(
                        'models_options_specifications_id' => $input[ 'model-option-specs' ],
                        'name'                             => $firstelement,
                        'ordering'                         => $ordering,
                        'created_at'                       => Carbon::now(),
                        'updated_at'                       => Carbon::now()
                    );

                    $model_child_options_id = DB::table('boat_child_models_options')->insertGetId($values);
                }

                $specsordering = 0;
                foreach ($specifications as $specification) {
//print_r($specification);

                    $description = $specification[ $xlskeys[ 'desckey' ] ];
                    $take_percent = (float)$specification[ $xlskeys[ 'takekey' ] ];
                    $dealer_cost = $specification[ $xlskeys[ 'dckey' ] ];
                    $retail_price = $specification[ $xlskeys[ 'rekey' ] ];
                    $part_number = $specification[ $xlskeys[ 'partkey' ] ];

                    //    $description = $specification[ 0 ];
                    // $take_percent = (float)$specification[ 3 ];

                    //    $dealer_cost = $specification[ 4 ];
                    $dealer_cost = str_replace("$", '', $dealer_cost);
                    //   $retail_price = $specification[ 5 ];
                    $retail_price = str_replace("$", '', $retail_price);
                    //   $part_number = $specification[ 6 ];
                    if ( !empty($description)) {
                        $model_options_specification = DB::table('boat_child_models_options_specifications')
                                                         ->where('description', 'like', '%' . $description . '%')
                                                         ->where('child_model_options_id',
                                                             $model_child_options_id)->get();


                        if (count($model_options_specification) > 0) {
                            $model_options_specification_id = $model_options_specification[ 0 ]->id;

                            $descriptionold = $model_options_specification[ 0 ]->description;
                            $take_percentold = (float)$model_options_specification[ 0 ]->take_percent;
                            $dealer_costold = $model_options_specification[ 0 ]->dealer_cost;
                            $retail_priceold = $model_options_specification[ 0 ]->retail_price;
                            $part_numberold = $model_options_specification[ 0 ]->part_number;
                            $dataspecs = array();

                            $dataspecs[ 'description' ] = $description;
                            $dataspecs[ 'take_percent' ] = $take_percent;
                            $dataspecs[ 'dealer_cost' ] = $dealer_cost;
                            $dataspecs[ 'retail_price' ] = $retail_price;
                            $dataspecs[ 'part_number' ] = $part_number;
                            /* if ($descriptionold !== $description) {

                                 $dataspecs[ 'description' ] = $description;
                             }
                             if (round($take_percentold, 2) !== round($take_percent, 2)) {


                                 $dataspecs[ 'take_percent' ] = $take_percent;
                             }
                             if ($dealer_costold !== $dealer_cost) {

                                 $dataspecs[ 'dealer_cost' ] = $dealer_cost;
                             }
                             if ($retail_priceold !== $retail_price) {

                                 $dataspecs[ 'retail_price' ] = $retail_price;
                             }
                             if ($part_numberold !== $part_number) {

                                 $dataspecs[ 'part_number' ] = $part_number;
                             }*/

                            if (count($dataspecs) > 0) {

                                $dataspecs[ 'updated_at' ] = Carbon::now();

                                DB::table('boat_child_models_options_specifications')
                                  ->where('id', $model_options_specification_id)
                                  ->update($dataspecs);
                            } else {


                                $specvalues = array(
                                    'child_model_options_id' => $model_child_options_id,
                                    'description'            => $description,
                                    'take_percent'           => $take_percent,
                                    'dealer_cost'            => $dealer_cost,
                                    'retail_price'           => $retail_price,
                                    'part_number'            => $part_number,
                                    'created_at'             => Carbon::now(),
                                    'updated_at'             => Carbon::now()
                                );
                                if ($description != "Description" && $description != "") {

                                    $model_options_specs_id = DB::table('boat_child_models_options_specifications')->insertGetId($specvalues);
                                }
                            }
                        } else {
                            $specsordering = $specsordering + 1;
                            $specvalues = array(
                                'child_model_options_id' => $model_child_options_id,
                                'description'            => $description,
                                'take_percent'           => $take_percent,
                                'dealer_cost'            => $dealer_cost,
                                'retail_price'           => $retail_price,
                                'part_number'            => $part_number,
                                'ordering'               => $specsordering,
                                'created_at'             => Carbon::now(),
                                'updated_at'             => Carbon::now()
                            );
                            if ($description != "Description" && $description != "") {

                                $model_options__specs_id = DB::table('boat_child_models_options_specifications')->insertGetId($specvalues);
                            }
                        }
                    }


                }

            }

            return redirect()->route('productchildmodels.create')->with('success',
                $product_name.' Child Model created successfully.');
        } catch (\Exception $exception) {


            return redirect()->route('productchildmodels.create')
                             ->with('success', 'Some exception has come. Please contact your administrator.');
        }


    }

    /**
     * Show the specified resource.
     *
     * @param int $id
     * @return Renderable
     */
    public function show($id)
    {
        return view('boatmodule::show');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     * @return Renderable
     */
    public function edit($id)
    {
        return view('boatmodule::edit');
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
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     * @return Renderable
     */
    public function destroy($id)
    {
        //
    }

    public function fetchChildModelsOptions(Request $request)
    {


        $modelOptionspecs = DB::table('boat_child_models_options')
                                     ->where('models_options_specifications_id', $request->model_option_id)
                                     ->orderBy('ordering', 'ASC')
                                     ->get();

        $newmodelOptionspecs = [];
        foreach ($modelOptionspecs as $modelOptionspec)
        {
            $imagescount = DB::table('boat_model_options_images')->where('option_id', '=', $modelOptionspec->id)->where('is_child', '=', 'Y')->count();
            $modelOptionspec->imagescount = $imagescount;
            $newmodelOptionspecs[] = $modelOptionspec;
        }
        $data[ 'modelsoptions' ] = $newmodelOptionspecs;

        return response()->json($data);
    }

    public function InserNewChildModelOptions(Request $request)
    {

        if ($request->ajax()) {

            $input = $request->all();


            $model_id = $input[ 'model_id' ];
            $name = $input[ 'name' ];
            $model_name = $input[ 'Modelsname' ];
            $boat_name = $input[ 'boat_name' ];

            $orderings = DB::table('boat_child_models_options')
                           ->select('ordering')
                           ->where('models_options_specifications_id', $model_id)->orderBy('ordering', 'DESC')->first();

            if (empty($orderings)) {
                $ordering = 1;
            } else {
                $ordering = $orderings->ordering + 1;
            }


            $values = array(
                'models_options_specifications_id' => $model_id,
                'name'                             => $name,
                'ordering'                         => $ordering,
                'created_at'                       => Carbon::now(),
                'updated_at'                       => Carbon::now()
            );

            $model_options_id = DB::table('boat_child_models_options')->insertGetId($values);

            $showimage = '';
            if ( !empty($request->file('file'))) {

                $id = Auth::id();
                $organizationkey = Session::get('organization_key');
                $env = env('AWS_SERVER').'/'.$organizationkey;
                $image = $request->file('file');

                $fileInfo = $image->getClientOriginalName();
                $filename = pathinfo($fileInfo, PATHINFO_FILENAME);
                $extension = pathinfo($fileInfo, PATHINFO_EXTENSION);
                $file_name = $filename . '-' . time() . '.' . $extension;

// Valid image extensions
                $image_ext = array("jpg", "png", "jpeg", "gif", "pdf");

                $response = 0;


                $file = $request->file('file');

                Storage::disk('s3')->put($env . '/boatmodels/models/child/' . $model_options_id . '/' . $file_name,
                    file_get_contents($file));


                $datan = array(
                    'option_id'         => $model_options_id,
                    'created_by'        => $id,
                    'original_filename' => $fileInfo,
                    'filename'          => $file_name,
                    'is_child'          => 'Y',
                    'created_at'        => Carbon::now(),
                    'updated_at'        => Carbon::now(),
                );

                $db = DB::table('boat_model_options_images')->insertGetId($datan);

                $showimage = '<i class="fas fa-image" style="float:right"></i>';

            }

            $product_name = $this->getproductname();
            $uname = Auth::user()->name;
            $log = $uname . " Added New $product_name Child Model Options <br><b>$name</b> To Model <b>" . $model_name.'</b>';
            \LogActivity::addToLog($log, $type = 'boat');


            $toappend = '<tr class="data-row" id="specs_' . $model_options_id . '">
                        <td class="align-middle" style="text-align: center;">
                        <a  id="edit-item" data-item-id="' . $model_options_id . '" style="margin: 0 auto;display: inline;cursor: pointer" title="Edit"><i class="fas fa-edit"></i></a>&nbsp;&nbsp;&nbsp;<a id="delete-item" data-item-id="' . $model_options_id . '" style="margin: 0 auto;display: inline;color:red;cursor: pointer;" title="Delete" ><i class="fas fa-trash"></i></a>
                        </td>
                        <td>'.$ordering.'</td>
                        <td>' . $model_options_id . '</td>
                        <td class="align-middle description">' . $request->name .  $showimage .'</td>
                        <td><input id="' . $model_options_id . '" class="boat_model" name="checked_' . $model_options_id . '" type="checkbox" checked></td>
                        <td><input id="' . $model_options_id . '" class="boat_model" name="checked_' . $model_options_id . '" type="checkbox"></td>
                        </tr>';


            return response()->json($toappend);

        }

    }


    public function ModelChildOptionsEdit(Request $request)
    {


        if ($request->ajax()) {


            $model_options = DB::table('boat_child_models_options')
                               ->where('id', $request->model_option_id)
                               ->get();


            $editdesc = $request->desc == $model_options[ 0 ]->name ? "" : " <br />Changed Boat Child Option Name From <b>" . $model_options[ 0 ]->name . "</b> To <b>" . $request->desc . "</b>";


            $name = Auth::user()->name;
            $log = $name . " Updated Model <b>$request->Modelsname</b><br /> From Model <b>" . $request->model_name . "</b> Boat  : <b>$request->boat_name</b> $editdesc";


            \LogActivity::addToLog($log, $type = 'boat');


            $data = array(
                'name'       => $request->desc,
                'updated_at' => Carbon::now(),
            );
            DB::table('boat_child_models_options')
              ->where('id', $request->model_option_id)
              ->update($data);

            $request['hasimage'] = 0;
            if ( !empty($request->file('file'))) {

                $id = Auth::id();
                $organizationkey = Session::get('organization_key');
                $env = env('AWS_SERVER').'/'.$organizationkey;
                $image = $request->file('file');

                $fileInfo = $image->getClientOriginalName();
                $filename = pathinfo($fileInfo, PATHINFO_FILENAME);
                $extension = pathinfo($fileInfo, PATHINFO_EXTENSION);
                $file_name = $filename . '-' . time() . '.' . $extension;

// Valid image extensions
                $image_ext = array("jpg", "png", "jpeg", "gif", "pdf");

                $response = 0;


                $file = $request->file('file');

                Storage::disk('s3')->put($env . '/boatmodels/models/child/' . $request->model_option_id . '/' . $file_name,
                    file_get_contents($file));


                $data = array(
                    'option_id'         => $request->model_option_id,
                    'created_by'        => $id,
                    'original_filename' => $fileInfo,
                    'filename'          => $file_name,
                    'is_child'          => 'Y',
                    'created_at'        => Carbon::now(),
                    'updated_at'        => Carbon::now(),
                );

                $db = DB::table('boat_model_options_images')->insertGetId($data);

                $request['hasimage'] = 1;

            }

            $request[ 'view_flag' ] = DB::table('boat_child_models_options')->select('view', 'flag','ordering')
                                        ->where('id', $request->model_option_id)->first();

            return response()->json($request);
        }
    }

    public function ModelChildOptionsDelete(Request $request)
    {

        if ($request->ajax()) {
            $product_name = $this->getproductname();
            $name = Auth::user()->name;
            $log = $name . " Deleted $product_name Child Model options <b>$request->desc</b> From Model <b>" . $request->model_name.'</b>';
            \LogActivity::addToLog($log, $type = 'boat');

            DB::table('boat_child_models_options')
              ->where('id', $request->model_option_id)
              ->where('models_options_specifications_id', $request->model_id)
              ->delete();

            DB::table('boat_child_models_options_specifications')
              ->where('child_model_options_id', $request->model_option_id)
              ->delete();

            return response()->json($request);
        }
    }

    public function fetchChildModelsOptionsSpecs(Request $request)
    {


         $modelOptionspecs  = DB::table('boat_child_models_options_specifications')
                                          ->where('child_model_options_id', $request->model_option_id)
                                          ->orderBy('ordering', 'ASC')
                                          ->get();

        $newmodelOptionspecs = [];
        foreach ($modelOptionspecs as $modelOptionspec)
        {
            $imagescount = DB::table('boat_options_images')->where('option_id', '=', $modelOptionspec->id)->where('is_child', '=', 'Y')->count();
            $modelOptionspec->imagescount = $imagescount;
            $newmodelOptionspecs[] = $modelOptionspec;
        }
        $data[ 'modelsoptionsspecs' ] = $newmodelOptionspecs;

        return response()->json($data);
    }


    public function ModelChildSpecsEdit(Request $request)
    {


        if ($request->ajax()) {


            $model_specs = DB::table('boat_child_models_options_specifications')
                             ->where('id', $request->model_option_spec_id)
                             ->get();

            $editdesc = $request->desc == $model_specs[ 0 ]->description ? "" : " <br />Changed Description From <b>" . $model_specs[ 0 ]->description . " To " . $request->desc . "</b>";
            $edittake = $request->take == $model_specs[ 0 ]->take_percent ? "" : " <br />Changed Take Percent From <b>" . $model_specs[ 0 ]->take_percent . " To " . $request->take . "</b>";
            $editdealer = $request->dealer == $model_specs[ 0 ]->dealer_cost ? "" : " <br />Changed Dealer Cost From <b>" . $model_specs[ 0 ]->dealer_cost . " To " . $request->dealer . "</b>";
            $editretail = $request->retail == $model_specs[ 0 ]->retail_price ? "" : " <br />Changed Retail Price From <b>" . $model_specs[ 0 ]->retail_price . " To " . $request->retail . "</b>";
            $editpart = $request->part == $model_specs[ 0 ]->part_number ? "" : " <br />Changed Retail Price From <b>" . $model_specs[ 0 ]->part_number . " To " . $request->part . "</b>";
            $model_specs_id = $model_specs[0]->id;
            $name = Auth::user()->name;
            $log = $name . " Updated Boat Child Model options <b>$request->model_option</b><br /> From Child Model <b>" . $request->model_name . "</b> Year <b>" . $request->year_name . "</b> Boat: <b>$request->boat_name </b> Child Model Id:  $model_specs_id $editdesc $edittake $editdealer $editretail $editpart";
            \LogActivity::addToLog($log, $type = 'boat');


            $data = array(
                'description'  => $request->desc,
                'take_percent' => $request->take,
                'dealer_cost'  => $request->dealer,
                'retail_price' => $request->retail,
                'part_number'  => $request->part,
                'updated_at'   => Carbon::now(),
            );
            DB::table('boat_child_models_options_specifications')
              ->where('id', $request->model_option_spec_id)
              ->update($data);

            if ( !empty($request->file('file'))) {

                $id = Auth::id();
                $organizationkey = Session::get('organization_key');
                $env = env('AWS_SERVER').'/'.$organizationkey;
                $image = $request->file('file');

                $fileInfo = $image->getClientOriginalName();
                $filename = pathinfo($fileInfo, PATHINFO_FILENAME);
                $extension = pathinfo($fileInfo, PATHINFO_EXTENSION);
                $file_name = $filename . '-' . time() . '.' . $extension;

// Valid image extensions
                $image_ext = array("jpg", "png", "jpeg", "gif", "pdf");

                $response = 0;


                $file = $request->file('file');

                Storage::disk('s3')->put($env . '/boatmodels/child/' . $request->model_option_spec_id . '/' . $file_name,
                    file_get_contents($file));


                $data = array(
                    'option_id'         => $request->model_option_spec_id,
                    'created_by'        => $id,
                    'original_filename' => $fileInfo,
                    'filename'          => $file_name,
                    'is_child'          => 'Y',
                    'created_at'        => Carbon::now(),
                    'updated_at'        => Carbon::now(),
                );

                $db = DB::table('boat_options_images')->insertGetId($data);

            }
            $request[ 'view_flag' ] = DB::table('boat_child_models_options_specifications')->select('view', 'flag','ordering')
                                        ->where('id', $request->model_option_spec_id)->first();

            return response()->json($request);
        }
    }


    public function ModelChildSpecsAddNew(Request $request)
    {


        if ($request->ajax()) {


            $input = $request->all();
            $model_option_id = $input[ 'model_option_id' ];

            $orderings = DB::table('boat_child_models_options_specifications')
                           ->select('ordering')
                           ->where('child_model_options_id', $model_option_id)->orderBy('ordering', 'DESC')->first();

            if (empty($orderings)) {
                $ordering = 1;
            } else {
                $ordering = $orderings->ordering + 1;
            }

            $data = array(
                'child_model_options_id' => $request->model_option_id,
                'description'            => $request->descnew,
                'take_percent'           => $request->takenew,
                'dealer_cost'            => $request->dealernew,
                'retail_price'           => $request->retailnew,
                'part_number'            => $request->partnew,
                'ordering'               => $ordering,
                'created_at'             => Carbon::now(),
                'updated_at'             => Carbon::now(),
            );
            $insertspecsidid = DB::table('boat_child_models_options_specifications')->insertGetId($data);


            if ( !empty($request->file('file'))) {

                $id = Auth::id();
                $organizationkey = Session::get('organization_key');
                $env = env('AWS_SERVER').'/'.$organizationkey;
                $image = $request->file('file');

                $fileInfo = $image->getClientOriginalName();
                $filename = pathinfo($fileInfo, PATHINFO_FILENAME);
                $extension = pathinfo($fileInfo, PATHINFO_EXTENSION);
                $file_name = $filename . '-' . time() . '.' . $extension;

// Valid image extensions
                $image_ext = array("jpg", "png", "jpeg", "gif", "pdf");

                $response = 0;


                $file = $request->file('file');

                Storage::disk('s3')->put($env . '/boatmodels/child/' . $insertspecsidid . '/' . $file_name,
                    file_get_contents($file));


                $datan = array(
                    'option_id'         => $insertspecsidid,
                    'created_by'        => $id,
                    'original_filename' => $fileInfo,
                    'filename'          => $file_name,
                    'is_child'          => 'Y',
                    'created_at'        => Carbon::now(),
                    'updated_at'        => Carbon::now(),
                );

                $db = DB::table('boat_options_images')->insertGetId($datan);

            }
            //Add to  logs
            $product_name = $this->getproductname();
            $name = Auth::user()->name;
            $log = $name . " Added New $product_name Child Model options<br/>
                    Description: <b>$request->descnew</b> <br />
                    Dealer price: <b>$request->dealernew</b> <br />
                    Retail price: <b>$request->retailnew</b><br />
                    Part Number: <b>$request->partnew</b><br />
                    For Model <b>" . $request->model_name . "</b> Brand: <b>$request->boat_name</b>";
            \LogActivity::addToLog($log, $type = 'boat');

            $toappend = '<tr class="data-row row1"  data-id="' . $insertspecsidid . '" id="specs_' . $insertspecsidid . '">
                            <td class="align-middle" style="text-align: center;"><a id="edit-item" data-item-id="' . $insertspecsidid . '" style="margin: 0 auto;display: inline;cursor: pointer" title="Edit"><i class="fas fa-edit"></i></a>&nbsp;&nbsp;&nbsp;<a id="delete-item" data-item-id="' . $insertspecsidid . '" style="margin: 0 auto;display: inline;color:red;cursor: pointer;" title="Delete" ><i class="fas fa-trash"></i></a>
                            </td>
                            <td style="cursor: pointer;" class="srno">' . $ordering . '</td>
                            <td>' . $insertspecsidid . '</td>
                            <td class="align-middle description">' . $request->descnew . '</td>
                            <td class="align-middle take">' . $request->takenew . '</td>
                            <td class="align-middle dealer text-right">' . $request->dealernew . '</td>
                            <td class="align-middle retail text-right">' . $request->retailnew . '</td>
                            <td class="align-middle part">' . $request->partnew . '</td>
                            <td><input id="' . $insertspecsidid . '" class="boat_model" name="checked_' . $insertspecsidid . '" type="checkbox" checked></td>
                            <td><input id="' . $insertspecsidid . '" class="boat_model" name="flag_' . $insertspecsidid . '" type="checkbox"></td>
                            </tr>';

            return response()->json($toappend);
        }
    }

    public function ModelChildSpecsDelete(Request $request)
    {


        if ($request->ajax()) {
            $product_name = $this->getproductname();
            $name = Auth::user()->name;
            $log = $name . " Deleted $product_name Child Model options<br/>
                        Description: <b>$request->desc</b> From Model " . $request->model_name . " <br/>
                        Model Options: <b>$request->model_option_name</b>";
            \LogActivity::addToLog($log, $type = 'boat');

            DB::table('boat_child_models_options_specifications')
              ->where('id', $request->model_option_spec_id)
              ->delete();

            return response()->json($request);
        }
    }

    public function viewBoatChildModelsOptions(Request $request)
    {
        $db = DB::table('boat_child_models_options')->select('view')->where('id', $request->id)->first();
        if ($db->view == 1) {
            $update = DB::table('boat_child_models_options')->where('id', $request->id)->update(['view' => 0]);
        } else {
            $update = DB::table('boat_child_models_options')->where('id', $request->id)->update(['view' => 1]);
        }
    }

    public function flagBoatChildModelsOptions(Request $request)
    {
        $db = DB::table('boat_child_models_options')->select('flag')->where('id', $request->id)->first();
        if ($db->flag == 1) {
            $update = DB::table('boat_child_models_options')->where('id', $request->id)->update(['flag' => 0]);
        } else {
            $update = DB::table('boat_child_models_options')->where('id', $request->id)->update(['flag' => 1]);
        }
    }

    public function viewBoatChildModelsOptionsSpecification(Request $request)
    {
        $db = DB::table('boat_child_models_options_specifications')->select('view')->where('id', $request->id)->first();
        if ($db->view == 1) {
            $update = DB::table('boat_child_models_options_specifications')->where('id',
                $request->id)->update(['view' => 0]);
        } else {
            $update = DB::table('boat_child_models_options_specifications')->where('id',
                $request->id)->update(['view' => 1]);
        }
    }

    public function flagBoatChildModelsOptionsSpecification(Request $request)
    {
        $db = DB::table('boat_child_models_options_specifications')->select('*')->where('id', $request->id)->first();
        if ($db->flag == 1) {
            $update = DB::table('boat_child_models_options_specifications')->where('id',
                $request->id)->update(['flag' => 0]);
        } else {
            $update = DB::table('boat_child_models_options_specifications')->where('id',
                $request->id)->update(['flag' => 1]);
        }
    }

    public function UpdateModelsOrdering(Request $request)
    {


        if ($request->ajax()) {

            $priorities = $request->all();
            $plog = "Changed Ordering of Boat Child Model : " . $priorities[ 'childmodels' ] . "Boat :" . $priorities[ 'boat' ] . " Year " . $priorities[ 'year' ] . " Models : " . $priorities[ 'models' ];

            foreach ($priorities[ 'order' ] as $priority) {


                $model_id = $priority[ 'model_id' ];
                $position = $priority[ 'ordering' ];


                DB::update('update boat_child_models_options set ordering=?,updated_at=? where id = ?',
                    [

                        $position,
                        Carbon::now(),
                        $model_id
                    ]);


                $plog .= "Model ID:-  " . $model_id . " TO " . $position . "<br/>";

                $product_name = $this->getproductname();
                $name = Auth::user()->name;
                $log = $name . " Updated  $product_name Child Models Ordering : <br />$plog";


            }
            \LogActivity::addToLog($log, 'boat');

            return response('Update Successfully.', 200);
        }
    }


    public function UpdateModelSpecsOrdering(Request $request)
    {


        if ($request->ajax()) {
            $product_name = $this->getproductname();
            $priorities = $request->all();
            $plog = "Changed Ordering of $product_name " . $priorities[ 'boat' ] . " Year " . $priorities[ 'year' ] . " Models : " . $priorities[ 'models' ] . " Models Option : " . $priorities[ 'modeloptions' ] . " Model  Option  Specs:- " . $priorities[ 'modeloptionspecs' ] . " Model  Option Specs  :- " . $priorities[ 'modelchildoption' ];

            foreach ($priorities[ 'order' ] as $priority) {


                $model_id = $priority[ 'model_id' ];
                $position = $priority[ 'ordering' ];


                DB::update('update boat_child_models_options_specifications set ordering=?,updated_at=? where id = ?',
                    [

                        $position,
                        Carbon::now(),
                        $model_id
                    ]);


                $plog .= "Model ID:-  " . $model_id . " TO " . $position . "<br/>";


                $name = Auth::user()->name;
                $log = $name . " Updated  $product_name Models Ordering : <br />$plog";


            }
            \LogActivity::addToLog($log, 'boat');

            return response('Update Successfully.', 200);
        }
    }

    public function getproductname()
    {
        $organizationkey = Session::get('organization_key');
        $organizations = DB::connection('master')->table('organizations')->where('organization_key', $organizationkey)->get()->first();
        $product_name = @$organizations->product;
        if($product_name == "")
        {
            $product_name = "Product";
        }
        return $product_name;

    }


}
