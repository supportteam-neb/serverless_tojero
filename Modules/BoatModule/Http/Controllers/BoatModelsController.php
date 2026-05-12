<?php

namespace Modules\BoatModule\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Spatie\Permission\Models\Role;
use Modules\BoatModule\Entities\BoatModule;
use Modules\BoatModule\Entities\BoatModels;
use App\Imports\AdminImport;
use Maatwebsite\Excel\Facades\Excel;
use Carbon\Carbon;
use Modules\BoatModule\Entities\BoatYears;

class BoatModelsController extends Controller
{

    /**
     * __construct
     */
    public function __construct()
    {
        $this->middleware('permission:boat-model',
            ['only' => ['index', 'create', 'edit', 'update', 'destroy', 'store','bulkPriceUpdate']]);
    }

    /**
     * Display a listing of the resource.
     *
     * @return Renderable
     */
    public function index()
    {
        //$data = BoatModule::get(["name", "id"]);
        if (Auth::user()->hasRole('SuperAdmin') || Auth::user()->hasRole('master')) {
            $data = BoatModule::get(["name", "id"]);
        }else{

            $authuser = Auth::user();
            $adminboats = $authuser->boats;
            $admindata = json_decode($adminboats, true) ?? []; // Decode JSON (or set empty array)

            $data = BoatModule::wherein('id', $admindata)->get(["name", "id"]);
        }
        $product_name = $this->getproductname();
//print_r($data); die;
        return view('boatmodule::boatmodels.index', compact('data', 'product_name'));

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
        return view('boatmodule::boatmodels.create', compact('data', 'product_name'));
    }


    public function bulkPriceUpdate()
    {
        if (Auth::user()->hasRole('SuperAdmin') || Auth::user()->hasRole('master')) {
            $data = BoatModule::get(['id', 'name']);
        } else {
            $authuser   = Auth::user();
            $adminboats = json_decode($authuser->boats, true) ?? [];

            $data = BoatModule::whereIn('id', $adminboats)
                                ->get(['id', 'name']);
        }

        return view('boatmodule::boatmodels.bulk-update-prices', compact('data'));
    }

    public function bulkPreview(Request $request)
    {
        $request->validate([
            'boat_id'            => 'required',
            'description_search' => 'required|string',
            'action_type'        => 'required|in:price,name',
        ]);

        $query = DB::table('boat_models as m')
            ->join('boat_models_options as o', 'o.model_id', '=', 'm.id')
            ->join('boat_models_options_specifications as s', 's.model_options_id', '=', 'o.id')
            ->join('boat_years as by', 'by.id', '=', 'm.year_id')   // 👈 ADD THIS
            ->where('m.boat_id', $request->boat_id)
            ->where('s.description', '=', $request->description_search);

        if ($request->year_id) {
            $query->where('m.year_id', $request->year_id);
        }

        $records = $query->select(
            'm.name as model_name',
            'by.year as year',                    // 👈 ADD THIS
            'o.name as option_name',
            's.id as spec_id',
            's.description',
            's.dealer_cost',
            's.retail_price'
        )->orderBy('by.year', 'DESC')
            ->orderBy('m.name')
            ->get();

        if ($records->isEmpty()) {
            return back()->withErrors(
                'No specifications found with an exact description match.'
            );
        }

        $brand = DB::table('boat_modules')
            ->where('id', $request->boat_id)
            ->value('name');

        $selectedYear = null;

        if (!empty($request->year_id)) {
            $selectedYear = BoatYears::where('id', $request->year_id)
                ->where('boat_id', $request->boat_id)
                ->value('year');
        }

        $view = $request->action_type === 'price'
            ? 'boatmodule::boatmodels.bulk-update-preview'
            : 'boatmodule::boatmodels.bulk-update-name-preview';

        return view($view, [
            'records' => $records,
            'count'   => $records->count(),
            'input'   => $request->all(),
            'brand'   => $brand,
            'year'    => $selectedYear,  // summary year (if filtered)
        ]);
    }


    public function bulkUpdate(Request $request)
    {
        $request->validate([
            'boat_id'            => 'required',
            'description_search' => 'required|string',
            'dealer_price'       => 'required|numeric|min:0',
            'retail_price'       => 'required|numeric|min:0',
            'confirm_text'       => 'required|string',
        ]);

        if ($request->confirm_text !== 'CONFIRM UPDATE') {
            return back()->withErrors('Confirmation text does not match.');
        }

        DB::transaction(function () use ($request) {

            $userName = Auth::user()->name;
            $brand    = BoatModule::find($request->boat_id)->name;

            // Fetch affected rows BEFORE update
            $rows = DB::table('boat_models_options_specifications as s')
                      ->join('boat_models_options as o', 'o.id', '=', 's.model_options_id')
                      ->join('boat_models as m', 'm.id', '=', 'o.model_id')
                      ->where('m.boat_id', $request->boat_id)
                      ->where('s.description', '=', $request->description_search)
                      ->when($request->year_id, function ($q) use ($request) {
                          $q->where('m.year_id', $request->year_id);
                      })
                      ->select(
                          's.id as spec_id',
                          's.description',
                          's.dealer_cost',
                          's.retail_price',
                          'o.name as option_name',
                          'm.name as model_name'
                      )
                      ->get();

            foreach ($rows as $row) {

                $log = $userName . " updated prices for "
                    . "Brand: {$brand}, "
                    . "Model: {$row->model_name}, "
                    . "Option: {$row->option_name}, "
                    . "Spec ID: {$row->spec_id}, "
                    . "Description: '{$row->description}' | "
                    . "Dealer Price: {$row->dealer_cost} → {$request->dealer_price}, "
                    . "Retail Price: {$row->retail_price} → {$request->retail_price}";

                \LogActivity::addToLog($log, $type = 'boat');
            }

            // Perform update
            DB::table('boat_models_options_specifications as s')
              ->join('boat_models_options as o', 'o.id', '=', 's.model_options_id')
              ->join('boat_models as m', 'm.id', '=', 'o.model_id')
              ->where('m.boat_id', $request->boat_id)
              ->where('s.description', '=', $request->description_search)
              ->when($request->year_id, function ($q) use ($request) {
                  $q->where('m.year_id', $request->year_id);
              })
              ->update([
                  's.dealer_cost'  => $request->dealer_price,
                  's.retail_price' => $request->retail_price,
                  's.updated_at'   => now(),
              ]);
        });

        return redirect()
            ->route('productmodels.bulk.update.form')
            ->with('success', 'Prices updated successfully.');
    }


    public function bulkUpdateName(Request $request)
    {
        $request->validate([
            'boat_id'            => 'required',
            'description_search' => 'required|string',
            'new_description'    => 'required|string',
            'confirm_text'       => 'required|string',
        ]);

        if ($request->confirm_text !== 'CONFIRM UPDATE') {
            return back()->withErrors('Confirmation text does not match.');
        }

        DB::transaction(function () use ($request) {

            $userName = Auth::user()->name;
            $brand    = BoatModule::find($request->boat_id)->name;

            // Fetch affected rows
            $rows = DB::table('boat_models_options_specifications as s')
                      ->join('boat_models_options as o', 'o.id', '=', 's.model_options_id')
                      ->join('boat_models as m', 'm.id', '=', 'o.model_id')
                      ->where('m.boat_id', $request->boat_id)
                      ->where('s.description', '=', $request->description_search)
                      ->when($request->year_id, function ($q) use ($request) {
                          $q->where('m.year_id', $request->year_id);
                      })
                      ->select(
                          's.id as spec_id',
                          's.description',
                          'o.name as option_name',
                          'm.name as model_name'
                      )
                      ->get();

            // Log EACH change
            foreach ($rows as $row) {
                $log = $userName . " updated specification name | "
                    . "Brand: {$brand}, "
                    . "Model: {$row->model_name}, "
                    . "Option: {$row->option_name}, "
                    . "Spec ID: {$row->spec_id}, "
                    . "Description: '{$row->description}' → '{$request->new_description}'";

                \LogActivity::addToLog($log, $type = 'boat');
            }

            // Update
            DB::table('boat_models_options_specifications as s')
              ->join('boat_models_options as o', 'o.id', '=', 's.model_options_id')
              ->join('boat_models as m', 'm.id', '=', 'o.model_id')
              ->where('m.boat_id', $request->boat_id)
              ->where('s.description', '=', $request->description_search)
              ->when($request->year_id, function ($q) use ($request) {
                  $q->where('m.year_id', $request->year_id);
              })
              ->update([
                  's.description' => $request->new_description,
                  's.updated_at'  => now(),
              ]);
        });

        return redirect()
            ->route('productmodels.bulk.update.form')
            ->with('success', 'Specification names updated successfully.');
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

        $request->validate([
            'addmore' => 'required',
            'file'    => 'required|mimes:xls,xlsx',
        ]);

        $models = $input[ 'addmore' ];

        $model_check = DB::table('boat_models')->select('id')->where('year_id', $input[ 'years' ])->where('name',
            $models)->first();

        $product_name = $this->getproductname();
        if (@$model_check->id != "") {

            return redirect()->route('productmodels.create')
                             ->with('success', 'Model Already  Exist');

        }

        try {
            $fileName = $request->file('file')->getClientOriginalName();
            $upload = $request->file->move(public_path('uploads'), $fileName);

            $spreadSheet = IOFactory::load($upload);
            $sheetData = $spreadSheet->getActiveSheet()->toArray("", true, false, true);
            $search = array_search('Base Price', array_column($sheetData, 'C'));


            $finalSearch = $sheetData[ $search + 1 ];


            $retail = $finalSearch[ 'L' ] ?? $finalSearch[ 'L' ];
            $dealer = $finalSearch[ 'J' ] ?? $finalSearch[ 'K' ];


            $models = $input[ 'addmore' ];

            $insertmodel[ 'year_id' ] = $input[ 'years' ];;
            $insertmodel[ 'boat_id' ] = $input[ 'boats' ];
            $insertmodel[ 'name' ] = $models;
            $insertmodel[ 'retail_price' ] = (double)$retail;
            $insertmodel[ 'dealer_price' ] = (double)$dealer;
            $insertmodel[ 'created_at' ] = date('Y-m-d h-i-s');
            $insertmodel[ 'updated_at' ] = date('Y-m-d h-i-s');;

            $id = BoatModels::insertGetId($insertmodel);


            $this->ImportExcel($id, public_path('uploads') . '/' . $fileName, $input[ 'boats' ]);

        } catch (\Exception $exception) {
            return redirect()->route('productmodels.create')
                             ->with('success', 'Some exception has come. Please contact your administrator.');
        }

//        if (is_array($models)) {
//
//            $insertmodel = array();
//            foreach ($models as $model) {
//                $insertmodel[ 'year_id' ] = $input[ 'years' ];;
//                $insertmodel[ 'boat_id' ] = $input[ 'boats' ];
//                $insertmodel[ 'name' ] = $model;
//                if (strlen($model) > 0) {
//                    $boats = BoatModels::create($insertmodel);
//                }
//            }
//        }
        $boatname = BoatModule::find($input[ 'boats' ]);
        $name = Auth::user()->name;
        $log = $name . " added new Model " . $models . " To Product " . $boatname->name;
        \LogActivity::addToLog($log, $type = 'boat');


        return redirect()->route('productmodels.create')
                         ->with('success', $product_name.' Model created successfully.');


    }

    /**
     * Show the specified resource.
     *
     * @param int $id
     * @return Renderable
     */
    public function show($id)
    {
        $product_name = $this->getproductname();
        return view('boatmodule::show', compact('product_name'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     * @return Renderable
     */
    public function edit($id)
    {
        $product_name = $this->getproductname();
        return view('boatmodule::edit', compact('product_name'));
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

    public function editbase()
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
        return view('boatmodule::boatmodels.baseprice', compact('data', 'product_name'));
    }

    public function fetchModelsBasePrice(Request $request)
    {
        $data[ 'modelsprice' ] = DB::table('boat_models')
                                   ->where('boat_id', $request->boat_id)
                                   ->where('year_id', $request->year_id)
                                   ->get();


        return response()->json($data);
    }

    public function fetchModels(Request $request)
    {


        $data[ 'models' ] = BoatModels::where("boat_id", $request->boat_id)
                                      ->Where("year_id", $request->year_id)
                                      ->get(["name", "id"]);

        return response()->json($data);
    }

    public function fetchModelsOptions(Request $request)
    {


        $modelOptionspecs = DB::table('boat_models_options')
                                     ->where('model_id', $request->model_id)
                                     ->orderBy('ordering', 'ASC')
                                     ->get();

        $newmodelOptionspecs = [];
        foreach ($modelOptionspecs as $modelOptionspec)
        {
            $imagescount = DB::table('boat_model_options_images')->where('option_id', '=', $modelOptionspec->id)->where('is_child', '=', 'N')->count();
            $modelOptionspec->imagescount = $imagescount;
            $newmodelOptionspecs[] = $modelOptionspec;
        }

        $data[ 'modelsoptions' ] = $newmodelOptionspecs;


        return response()->json($data);
    }

    public function UpdateModelsOrdering(Request $request)
    {


        if ($request->ajax()) {

            $priorities = $request->all();
            $plog = "Changed Ordering of Boat " . $priorities[ 'boat' ] . " Year " . $priorities[ 'year' ] . " Models: " . $priorities[ 'models' ];

            foreach ($priorities[ 'order' ] as $priority) {


                $model_id = $priority[ 'model_id' ];
                $position = $priority[ 'ordering' ];


                DB::update('update boat_models_options set ordering=?,updated_at=? where id = ?',
                    [

                        $position,
                        Carbon::now(),
                        $model_id
                    ]);

                $product_name = $this->getproductname();
                $plog .= "Model ID:  " . $model_id . " TO " . $position . "<br/>";


                $name = Auth::user()->name;
                $log = $name . " Updated $product_name Models Ordering: <br />$plog";


            }
            \LogActivity::addToLog($log, 'boat');

            return response('Update Successfully.', 200);
        }
    }


    public function UpdateModelSpecsOrdering(Request $request)
    {


        if ($request->ajax()) {

            $priorities = $request->all();
            $plog = "Changed Ordering of Boat " . $priorities[ 'boat' ] . " Year " . $priorities[ 'year' ] . " Models: " . $priorities[ 'models' ] . " Models Option: " . $priorities[ 'modeloptions' ];

            foreach ($priorities[ 'order' ] as $priority) {


                $model_id = $priority[ 'model_id' ];
                $position = $priority[ 'ordering' ];


                DB::update('update boat_models_options_specifications set ordering=?,updated_at=? where id = ?',
                    [

                        $position,
                        Carbon::now(),
                        $model_id
                    ]);


                $plog .= "Model ID:  " . $model_id . " TO " . $position . "<br/>";

                $product_name = $this->getproductname();
                $name = Auth::user()->name;
                $log = $name . " Updated  $product_name Models Ordering: <br />$plog";


            }
            \LogActivity::addToLog($log, 'boat');

            return response('Update Successfully.', 200);
        }
    }

    public function fetchModelsOptionsSpecs(Request $request)
    {


        $modelOptionspecs = DB::table('boat_models_options_specifications')
                                          ->where('model_options_id', $request->model_option_id)->orderBy('ordering',
                'ASC')
                                          ->get();

        $newmodelOptionspecs = [];
        foreach ($modelOptionspecs as $modelOptionspec)
        {
            $imagescount = DB::table('boat_options_images')->where('option_id', '=', $modelOptionspec->id)->where('is_child', '=', 'N')->count();
            $modelOptionspec->imagescount = $imagescount;
            $newmodelOptionspecs[] = $modelOptionspec;
        }

        $data[ 'modelsoptionsspecs' ] = $newmodelOptionspecs;
        return response()->json($data);
    }

    public function ModelEditBase(Request $request)
    {


        if ($request->ajax()) {


            $model_specs = DB::table('boat_models')
                             ->where('id', $request->model_option_spec_id)
                             ->get();

            $editdesc = $request->desc == $model_specs[ 0 ]->name ? "" : " <br />Changed Name From <b>" . $model_specs[ 0 ]->name . " To " . $request->desc . "</b>";

            $editdealer = $request->dealer == $model_specs[ 0 ]->dealer_price ? "" : " <br />Changed Dealer Cost From <b>" . $model_specs[ 0 ]->dealer_price . " To " . $request->dealer . "</b>";
            $editretail = $request->retail == $model_specs[ 0 ]->retail_price ? "" : " <br />Changed Retail Price From <b>" . $model_specs[ 0 ]->retail_price . " To " . $request->retail . "</b>";

            $editseating = $request->seating == $model_specs[ 0 ]->seating ? "" : " <br />Changed Seating From <b>" . $model_specs[ 0 ]->seating . " To " . $request->seating . "</b>";

            $edittype = $request->type_models == $model_specs[ 0 ]->type ? "" : " <br />Changed Type From <b>" . $model_specs[ 0 ]->type . " To " . $request->type_models . "</b>";

            $name = Auth::user()->name;
            $log = $name . " Updated Boat Model Base Price <br /> From Model <b>" . $request->desc . "</b> Boat: <b>$request->idBoat</b> $editdesc  $editdealer $editretail  $editseating  $edittype";
            \LogActivity::addToLog($log, $type = 'boat');


            $data = array(
                'name'         => $request->desc,
                'dealer_price' => $request->dealer,
                'retail_price' => $request->retail,
                'seating'      => $request->seating,
                'type'         => $request->type_models,
                'updated_at'   => Carbon::now(),
            );
            DB::table('boat_models')
              ->where('id', $request->model_option_spec_id)
              ->update($data);

            return response()->json($request);
        }
    }

    public function ModelSpecsEdit(Request $request)
    {


        if ($request->ajax()) {


            $model_specs = DB::table('boat_models_options_specifications')
                             ->where('id', $request->model_option_spec_id)
                             ->get();

            $editdesc = $request->desc == $model_specs[ 0 ]->description ? "" : " <br />Changed Description From <b>" . $model_specs[ 0 ]->description . " To " . $request->desc . "</b>";
            $edittake = $request->take == $model_specs[ 0 ]->take_percent ? "" : " <br />Changed Take Percent From <b>" . $model_specs[ 0 ]->take_percent . " To " . $request->take . "</b>";
            $editdealer = $request->dealer == $model_specs[ 0 ]->dealer_cost ? "" : " <br />Changed Dealer Cost From <b>" . $model_specs[ 0 ]->dealer_cost . " To " . $request->dealer . "</b>";
            $editretail = $request->retail == $model_specs[ 0 ]->retail_price ? "" : " <br />Changed Retail Price From <b>" . $model_specs[ 0 ]->retail_price . " To " . $request->retail . "</b>";
            $editpart = $request->part == $model_specs[ 0 ]->part_number ? "" : " <br />Changed Retail Price From <b>" . $model_specs[ 0 ]->part_number . " To " . $request->part . "</b>";
            $model_specs_id = $model_specs[0]->id;
            $name = Auth::user()->name;
            $log = $name . " Updated Model options <b>$request->model_option</b><br /> From Model <b>" . $request->model_name . "</b> Year <b>" . $request->year_name . "</b> Boat: <b>$request->boat_name </b> Model Id:  $model_specs_id $editdesc $edittake $editdealer $editretail $editpart";
            \LogActivity::addToLog($log, $type = 'boat');


            $data = array(
                'description'  => $request->desc,
                'take_percent' => $request->take,
                'dealer_cost'  => $request->dealer,
                'retail_price' => $request->retail,
                'part_number'  => $request->part,
                'solid_color' => $request->solid_color,
                'updated_at'   => Carbon::now(),
            );

            DB::table('boat_models_options_specifications')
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

                Storage::disk('s3')->put($env . '/boatmodels/' . $request->model_option_spec_id . '/' . $file_name,
                    file_get_contents($file));


                $data = array(
                    'option_id'         => $request->model_option_spec_id,
                    'created_by'        => $id,
                    'original_filename' => $fileInfo,
                    'filename'          => $file_name,
                    'is_child'          => 'N',
                    'created_at'        => Carbon::now(),
                    'updated_at'        => Carbon::now(),
                );

                $db = DB::table('boat_options_images')->insertGetId($data);

            }


            $request[ 'view_flag' ] = DB::table('boat_models_options_specifications')->select('view', 'flag',
                'ordering')
                                        ->where('id', $request->model_option_spec_id)->first();

            return response()->json($request);
        }
    }


    public function ModelSpecsAddNew(Request $request)
    {


        if ($request->ajax()) {


            $input = $request->all();

            $model_option_id = $input[ 'model_option_id' ];

            $orderings = DB::table('boat_models_options_specifications')
                           ->select('ordering')
                           ->where('model_options_id', $model_option_id)->orderBy('ordering', 'DESC')->first();

            if (empty($orderings)) {
                $ordering = 1;
            } else {
                $ordering = $orderings->ordering + 1;
            }

            $data = array(
                'model_options_id' => $request->model_option_id,
                'description'      => $request->descnew,
                'take_percent'     => $request->takenew,
                'dealer_cost'      => $request->dealernew,
                'retail_price'     => $request->retailnew,
                'part_number'      => $request->partnew,
                'ordering'         => $ordering,
                'solid_color'     => $request->solid_color,
                'created_at'       => Carbon::now(),
                'updated_at'       => Carbon::now(),
            );
            $insertspecsidid = DB::table('boat_models_options_specifications')->insertGetId($data);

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

                Storage::disk('s3')->put($env . '/boatmodels/' . $insertspecsidid . '/' . $file_name,
                    file_get_contents($file));


                $datan = array(
                    'option_id'         => $insertspecsidid,
                    'created_by'        => $id,
                    'original_filename' => $fileInfo,
                    'filename'          => $file_name,
                    'is_child'          => 'N',
                    'created_at'        => Carbon::now(),
                    'updated_at'        => Carbon::now(),
                );

                $db = DB::table('boat_options_images')->insertGetId($datan);

            }

            //Add to  logs

            $name = Auth::user()->name;
            $log = $name . " Added New Model options<br>
                                Description: <b>$request->descnew</b> <br />
                                Dealer price: <b>$request->dealernew</b> <br />
                                Retail price: <b>$request->retailnew</b><br />
                                Part Number: <b>$request->partnew</b><br />
                                For Model: <b>" . $request->model_name . "</b> <br/>
                                Brand: <b>$request->boat_name</b>";
            \LogActivity::addToLog($log, $type = 'boat');

            $toappend = '<tr class="data-row row1" data-id="' . $insertspecsidid . '" id="specs_' . $insertspecsidid . '">
                            <td class="align-middle" style="text-align: center;"><a  id="edit-item" data-item-id="' . $insertspecsidid . '" style="margin: 0 auto;display: inline;cursor: pointer" title="Edit"><i class="fas fa-edit"></i></a>&nbsp;&nbsp;&nbsp;<a id="delete-item" data-item-id="' . $insertspecsidid . '" style="margin: 0 auto;display: inline;color:red;cursor: pointer;" title="Delete" ><i class="fas fa-trash"></i></a></td>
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

    public function ModelSpecsDelete(Request $request)
    {


        if ($request->ajax()) {
            $product_name = $this->getproductname();
            $name = Auth::user()->name;
            $log = $name . " Deleted $product_name Model options <b>$request->desc</b><br>
                                From Model <b>" . $request->model_name . "</b> Model Options: <b>$request->model_option_name</b>";
            \LogActivity::addToLog($log, $type = 'boat');

            DB::table('boat_models_options_specifications')
              ->where('id', $request->model_option_spec_id)
              ->delete();

            return response()->json($request);
        }
    }


    public function ImportExcel($modelId = "", $path = "", $boatNo = "")
    {

        //$path = "/home/aconnect6/Desktop/tige/tige_24RZX.xls";
        //die;
        $sheets = Excel::toArray(new AdminImport, $path);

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


        $insertingmodelsoptions = BoatModels::InserModelOptions($finalarray, $modelId, $boatNo, $xlskeys);

        return true;
        die;
        /*Excel::import(new AdminImport, $path);

        return redirect('/')->with('success', 'All good!');*/

    }

    public function InserNewModelOptions(Request $request)
    {

        if ($request->ajax()) {
            $input = $request->all();
            $model_id = $input[ 'model_id' ];
            $name = $input[ 'name' ];
            $model_name = $input[ 'Modelsname' ];
            $boat_name = $input[ 'boat_name' ];

            $orderings = DB::table('boat_models_options')
                           ->select('ordering')
                           ->where('model_id', $model_id)->orderBy('ordering', 'DESC')->first();

            if (empty($orderings)) {
                $ordering = 1;
            } else {
                $ordering = $orderings->ordering + 1;
            }


            $values = array(
                'model_id'   => $model_id,
                'name'       => $name,
                'ordering'   => $ordering,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            );

            $model_options_id = DB::table('boat_models_options')->insertGetId($values);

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

                Storage::disk('s3')->put($env . '/boatmodels/models/' . $model_options_id . '/' . $file_name,
                    file_get_contents($file));


                $datan = array(
                    'option_id'         => $model_options_id,
                    'created_by'        => $id,
                    'original_filename' => $fileInfo,
                    'filename'          => $file_name,
                    'is_child'          => 'N',
                    'created_at'        => Carbon::now(),
                    'updated_at'        => Carbon::now(),
                );

                $db = DB::table('boat_model_options_images')->insertGetId($datan);

                $showimage = '<i class="fas fa-image" style="float:right"></i>';

            }
            $product_name = $this->getproductname();
            $uname = Auth::user()->name;
            //$log = '<b>' . $name . '</b>' . " Added new Model Options by " . $uname . " To Model " . $model_name;
            $log = "$uname added new $product_name Model Options<br>Model Options: <b>$name</b> To Model <b>$model_name</b>";
            \LogActivity::addToLog($log, $type = 'boat');



            $toappend = '<tr class="data-row row1" data-id="' . $model_options_id . '" id="specs_' . $model_options_id . '">
                <td class="align-middle" style="text-align: center;">
                <a id="edit-item" data-item-id="' . $model_options_id . '" style="margin: 0 auto;display: inline;cursor: pointer" title="Edit"><i class="fas fa-edit"></i></a>&nbsp;&nbsp;&nbsp;<a id="delete-item" data-item-id="' . $model_options_id . '" style="margin: 0 auto;display: inline;color:red;cursor: pointer;" title="Delete" ><i class="fas fa-trash"></i></a>
                </td>
                <td style="cursor: pointer;" class="srno">' . $ordering . '</td>
                <td>' . $model_options_id . '</td>
                <td class="align-middle description">' . $request->name .  $showimage.'</td>
                <td><input id="' . $model_options_id . '" class="boat_model" name="checked_' . $model_options_id . '" type="checkbox" checked></td>
                <td><input id="' . $model_options_id . '" class="boat_model" name="flag_' . $model_options_id . '" type="checkbox"></td>
                </tr>';

            return response()->json($toappend);

        }

    }

    public function EditModelOptions(Request $request)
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
//print_r($data); die;
        return view('boatmodule::boatmodels.modeloptions', compact('data','product_name'));

    }

    public function ModelOptionsEdit(Request $request)
    {


        if ($request->ajax()) {


            $model_options = DB::table('boat_models_options')
                               ->where('id', $request->model_option_id)
                               ->get();


            $editdesc = $request->desc == $model_options[ 0 ]->name ? "" : " <br />Changed Option Name From <b>" . $model_options[ 0 ]->name . "</b> To
                            <b>" . $request->desc . "</b>";


            $name = Auth::user()->name;
            $log = $name . " Updated Boat Model <b>$request->Modelsname</b><br /> From Model <b>" . $request->model_name . "</b> Boat: <b>$request->boat_name</b> $editdesc";


            \LogActivity::addToLog($log, $type = 'boat');


            $data = array(
                'name'       => $request->desc,
                'updated_at' => Carbon::now(),
            );
            DB::table('boat_models_options')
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

                Storage::disk('s3')->put($env . '/boatmodels/models/' . $request->model_option_id . '/' . $file_name,
                    file_get_contents($file));


                $data = array(
                    'option_id'         => $request->model_option_id,
                    'created_by'        => $id,
                    'original_filename' => $fileInfo,
                    'filename'          => $file_name,
                    'is_child'          => 'N',
                    'created_at'        => Carbon::now(),
                    'updated_at'        => Carbon::now(),
                );

                $db = DB::table('boat_model_options_images')->insertGetId($data);

                $request['hasimage'] = 1;

            }

            $request[ 'view_flag' ] = DB::table('boat_models_options')->select('view', 'flag', 'ordering')
                                        ->where('id', $request->model_option_id)->first();



            return response()->json($request);
        }
    }

    public function ModelOptionsDelete(Request $request)
    {

        if ($request->ajax()) {

            $name = Auth::user()->name;
            $log = $name . " Deleted Boat Model options <b>$request->desc</b> From Model <b>" . $request->model_name . '</b>';
            \LogActivity::addToLog($log, $type = 'boat');

            DB::table('boat_models_options')
              ->where('id', $request->model_option_id)
              ->where('model_id', $request->model_id)
              ->delete();

            DB::table('boat_models_options_specifications')
              ->where('model_options_id', $request->model_option_id)
              ->delete();

            return response()->json($request);
        }
    }

    public function UpdateModels()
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
        return view('boatmodule::boatmodels.models', compact('data','product_name'));

    }

    public function StoreUpdateModels(Request $request)
    {
        $input = $request->all();

        $request->validate([
            'file' => 'required|mimes:xlsx,xls',
        ]);


        //   try {
        $fileName = $request->file('file')->getClientOriginalName();
        $upload = $request->file->move(public_path('uploads'), $fileName);

        $spreadSheet = IOFactory::load($upload);
        $sheetData = $spreadSheet->getActiveSheet()->toArray("", true, false, true);
        $search = array_search('Base Price', array_column($sheetData, 'C'));

        $finalSearch = $sheetData[ $search + 1 ];

        $retail = $finalSearch[ 'L' ];
        $dealer = $finalSearch[ 'J' ];
        $model_id = $input[ 'models' ];
        $boatNo = $input[ 'boats' ];
        if ($retail > 0 && $retail != "") {
            $data = array(
                'retail_price' => (double)$retail,
                'updated_at'   => Carbon::now(),
            );
            DB::table('boat_models')
              ->where('id', $model_id)
              ->update($data);
        }
        if ($dealer > 0 && $dealer != "") {
            $data = array(
                'dealer_price' => (double)$dealer,
                'updated_at'   => Carbon::now(),
            );
            DB::table('boat_models')
              ->where('id', $model_id)
              ->update($data);
        }
        /*  $data = array(
              'dealer_price' => (double)$dealer,
              'retail_price' => (double)$retail,
              'updated_at'   => Carbon::now(),
          );
          DB::table('boat_models')
            ->where('id', $model_id)
            ->update($data);*/

        $sheets = Excel::toArray(new AdminImport, $upload);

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

        $data = $finalarray;

        for ($i = 0; $i < count($data); $i++) {

            $firstelement = current($data[ $i ]);
            array_shift($data[ $i ]);
            $moptions = $firstelement;
            $specifications = $data[ $i ];
            $firstelement = "Manufacturer Options for " . $firstelement;


            $model_options = DB::table('boat_models_options')
                               ->select('id', 'name', 'ordering')
                               ->where('name', 'like', '%' . $moptions . '%')
                               ->where('model_id', $model_id)->get();

            if (count($model_options) > 0) {

                $model_option_id = $model_options[ 0 ]->id;

                foreach ($specifications as $specification) {


                    /*    $description = $specification[ 2 ];
                        //  $take_percent = $specification[ 5 ];
                        $take_percent = ($boatNo == 3 || $boatNo == 4) ? $specification[ 6 ] : $specification[ 5 ];
                        $dealer_cost = ($boatNo == 3 || $boatNo == 4) ? $specification[ 9 ] : $specification[ 8 ];
                        $retail_price = ($boatNo == 3 || $boatNo == 4) ? $specification[ 11] : $specification[ 10 ];
                        $part_number = ($boatNo == 3 || $boatNo == 4) ? $specification[ 14 ] : $specification[ 13 ];*/

                    $description = $specification[ $xlskeys[ 'desckey' ] ];
                    $take_percent = $specification[ $xlskeys[ 'takekey' ] ];
                    $dealer_cost = $specification[ $xlskeys[ 'dckey' ] ];
                    $retail_price = $specification[ $xlskeys[ 'rekey' ] ];
                    $part_number = $specification[ $xlskeys[ 'partkey' ] ];

                    if ( !empty($description)) {

                        $model_options_specification = DB::table('boat_models_options_specifications')
                                                         ->where('description', 'like', '%' . $description . '%')
                                                         ->where('model_options_id', $model_option_id)->get();


                        // print_r($model_options_specification);
                        if (count($model_options_specification) > 0) {


                            $model_options_specification_id = $model_options_specification[ 0 ]->id;

                            $descriptionold = $model_options_specification[ 0 ]->description;
                            $take_percentold = $model_options_specification[ 0 ]->take_percent;
                            $dealer_costold = $model_options_specification[ 0 ]->dealer_cost;
                            $retail_priceold = $model_options_specification[ 0 ]->retail_price;
                            $part_numberold = $model_options_specification[ 0 ]->part_number;
                            $dataspecs = array();


                            $dataspecs[ 'description' ] = $description;
                            $dataspecs[ 'take_percent' ] = $take_percent;
                            $dataspecs[ 'dealer_cost' ] = $dealer_cost;
                            $dataspecs[ 'retail_price' ] = $retail_price;
                            $dataspecs[ 'part_number' ] = $part_number;

                            if (count($dataspecs) > 0) {

                                $dataspecs[ 'updated_at' ] = Carbon::now();

                                DB::table('boat_models_options_specifications')
                                  ->where('id', $model_options_specification_id)
                                  ->update($dataspecs);
                            }

                        } else {


                            $sorderings = DB::table('boat_models_options_specifications')
                                            ->select('ordering')
                                            ->where('model_options_id', $model_option_id)->orderBy('ordering',
                                    'DESC')->first();

                            if (empty($sorderings)) {
                                $sordering = 1;
                            } else {
                                $sordering = $sorderings->ordering + 1;
                            }


                            $specvalues = array(
                                'model_options_id' => $model_option_id,
                                'description'      => $description,
                                'take_percent'     => $take_percent,
                                'dealer_cost'      => $dealer_cost,
                                'retail_price'     => $retail_price,
                                'part_number'      => $part_number,
                                'ordering'         => $sordering,
                                'created_at'       => Carbon::now(),
                                'updated_at'       => Carbon::now()
                            );

                            if ($description) {
                                $model_options__specs_id = DB::table('boat_models_options_specifications')->insertGetId($specvalues);
                            }
                        }
                    }
                }

            } else {

                $orderings = DB::table('boat_models_options')
                               ->select('ordering')
                               ->where('model_id', $model_id)->orderBy('ordering', 'DESC')->first();

                if (empty($orderings)) {
                    $ordering = 1;
                } else {
                    $ordering = $orderings->ordering + 1;
                }

                $values = array(
                    'model_id'   => $model_id,
                    'name'       => $firstelement,
                    'ordering'   => $ordering,
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now()
                );

                $modeloptionid = DB::table('boat_models_options')->insertGetId($values);

                foreach ($specifications as $specification) {


                    $sorderings = DB::table('boat_models_options_specifications')
                                    ->select('ordering')
                                    ->where('model_options_id', $modeloptionid)->orderBy('ordering', 'DESC')->first();

                    if (empty($sorderings)) {
                        $sordering = 1;
                    } else {
                        $sordering = $sorderings->ordering + 1;
                    }

                    /*
                                        $description = $specification[ 2 ];
                                        //  $take_percent = $specification[ 5 ];

                                        $dealer_cost = ($boatNo == 3 || $boatNo == 4) ? $specification[ 9 ] : $specification[ 8 ];
                                        $retail_price = ($boatNo == 3 || $boatNo == 4) ? $specification[ 11 ] : $specification[ 10 ];
                                        $part_number = ($boatNo == 3 || $boatNo == 4) ? $specification[ 14 ] : $specification[ 13 ];
                                        $take_percent = ($boatNo == 3 || $boatNo == 4) ? $specification[ 6 ] : $specification[ 5 ];*/

                    $description = $specification[ $xlskeys[ 'desckey' ] ];
                    $take_percent = $specification[ $xlskeys[ 'takekey' ] ];
                    $dealer_cost = $specification[ $xlskeys[ 'dckey' ] ];
                    $retail_price = $specification[ $xlskeys[ 'rekey' ] ];
                    $part_number = $specification[ $xlskeys[ 'partkey' ] ];

                    $specvalues = array(

                        'model_options_id' => $modeloptionid,
                        'description'      => $description,
                        'take_percent'     => $take_percent,
                        'dealer_cost'      => $dealer_cost,
                        'retail_price'     => $retail_price,
                        'part_number'      => $part_number,
                        'ordering'         => $sordering,
                        'created_at'       => Carbon::now(),
                        'updated_at'       => Carbon::now()
                    );
                    if ($description) {
                        $modeloptionsspecs_id = DB::table('boat_models_options_specifications')->insertGetId($specvalues);
                    }
                }


            }

        }

        $product_name = $this->getproductname();
        $boatname = BoatModule::find($input[ 'boats' ]);
        $name = Auth::user()->name;
        $model_name = DB::table('boat_models')
                        ->where('id', $model_id)
                        ->first()
            ->name;
        $log = $name . " Updated Model " . $model_name . " To Boat " . $boatname->name;
        \LogActivity::addToLog($log, $type = 'boat');


        return redirect()->route('productmodels.updatemodels')
                         ->with('success', $product_name.' Model Updated successfully.');

    }

    /**
     * @param Request $request
     * @return void
     */
    public function viewBoatModelParent(Request $request)
    {
        $db = DB::table('boat_models_options')->select('view')->where('id', $request->id)->first();
        if ($db->view == 1) {
            $update = DB::table('boat_models_options')->where('id', $request->id)->update(['view' => 0]);
        } else {
            $update = DB::table('boat_models_options')->where('id', $request->id)->update(['view' => 1]);
        }
    }

    /**
     * @param Request $request
     * @return void
     */
    public function viewBoatModelParentChildren(Request $request)
    {
        $db = DB::table('boat_models_options_specifications')->select('view')
                ->where('id', $request->id)->first();
        if ($db->view == 1) {
            $update = DB::table('boat_models_options_specifications')->where('id', $request->id)->update(['view' => 0]);
        } else {
            $update = DB::table('boat_models_options_specifications')->where('id', $request->id)->update(['view' => 1]);
        }
    }

    /**
     * @param Request $request
     * @return void
     */
    public function flagBoatModelParent(Request $request)
    {
        $db = DB::table('boat_models_options')->select('flag')
                ->where('id', $request->id)->first();
        if ($db->flag == 1) {
            $update = DB::table('boat_models_options')->where('id', $request->id)->update(['flag' => 0]);
        } else {
            $update = DB::table('boat_models_options')->where('id', $request->id)->update(['flag' => 1]);
        }
    }

    /**
     * @param Request $request
     * @return void
     */
    public function flagBoatModeParentChildren(Request $request)
    {
        $db = DB::table('boat_models_options_specifications')->select('flag')
                ->where('id', $request->id)->first();
        if ($db->flag == 1) {
            $update = DB::table('boat_models_options_specifications')->where('id', $request->id)->update(['flag' => 0]);
        } else {
            $update = DB::table('boat_models_options_specifications')->where('id', $request->id)->update(['flag' => 1]);
        }
    }

    public function GetModelsAttachment(Request $request)
    {

        if ($request->ajax()) {

            $data[ 'optionimages' ] = DB::table('boat_options_images')
                                        ->where('option_id', $request->model_spec_id)
                                        ->where('is_child', $request->is_child)
                                        ->get();


            return response()->json($data);

        }
    }

    public function GetModelsAttachmentCategory(Request $request)
    {

        if ($request->ajax()) {

            $data[ 'optionimages' ] = DB::table('boat_model_options_images')
                                        ->where('option_id', $request->model_spec_id)
                                        ->where('is_child', $request->is_child)
                                        ->get();


            return response()->json($data);

        }
    }

    public function DeleteModelsAttachment(Request $request)
    {
        if ($request->ajax()) {

            $input = $request->all();
            $boatimages = DB::table('boat_options_images')
                            ->where('id', $input[ 'attachment_id' ])
                            ->where('is_child', $request->is_child)
                            ->first();

            $filename = $boatimages->filename;

            DB::table('boat_options_images')
              ->where('id', $input[ 'attachment_id' ])
              ->where('is_child', $request->is_child)
              ->delete();
            $organizationkey = Session::get('organization_key');
            $env = env('AWS_SERVER').'/'.$organizationkey;
            if ($request->is_child == "Y") {
                Storage::disk('s3')->delete($env . '/boatmodels/child/' . $boatimages->option_id . '/' . $filename);

            } else {
                Storage::disk('s3')->delete($env . '/boatmodels/' . $boatimages->option_id . '/' . $filename);

            }


            $name = Auth::user()->name;
            $log = $name . " Removed Image in Models  : " . $boatimages->option_id . " Image Name :  " . $filename;
            \LogActivity::addToLog($log, $type = 'boat');

        }


    }

    public function DeleteModelsAttachmentCategory(Request $request)
    {
        if ($request->ajax()) {

            $input = $request->all();
            $boatimages = DB::table('boat_model_options_images')
                            ->where('id', $input[ 'attachment_id' ])
                            ->where('is_child', $request->is_child)
                            ->first();

            $filename = $boatimages->filename;

            DB::table('boat_model_options_images')
              ->where('id', $input[ 'attachment_id' ])
              ->where('is_child', $request->is_child)
              ->delete();
            $organizationkey = Session::get('organization_key');
            $env = env('AWS_SERVER').'/'.$organizationkey;
            if ($request->is_child == "Y") {
                Storage::disk('s3')->delete($env . '/boatmodels/models/child/' . $boatimages->option_id . '/' . $filename);

            } else {
                Storage::disk('s3')->delete($env . '/boatmodels/models/' . $boatimages->option_id . '/' . $filename);

            }


            $name = Auth::user()->name;
            $log = $name . " Removed Image in Models  : " . $boatimages->option_id . " Image Name :  " . $filename;
            \LogActivity::addToLog($log, $type = 'boat');

        }


    }

    public function GetAttachmentsModels(Request $request)
    {

        if ($request->ajax()) {
            $input = $request->all();

            $images = DB::table('boat_options_images')
                        ->where('id', $request->model_attachment_id)
                        ->where('is_child', $request->is_child)
                        ->get()->first();

            $organizationkey = Session::get('organization_key');
            $env = env('AWS_SERVER').'/'.$organizationkey;

            if ($request->is_child == "Y") {

                $imagepath = $env . '/' . 'boatmodels/child/' . $images->option_id . '/' . $images->filename;
                $bucketimage = Storage::disk('s3')->temporaryUrl(
                    $imagepath, Carbon::now()->addMinutes(2)
                );

                return $bucketimage;

            } else {

                $imagepath = $env . '/' . 'boatmodels/' . $images->option_id . '/' . $images->filename;
                $bucketimage = Storage::disk('s3')->temporaryUrl(
                    $imagepath, Carbon::now()->addMinutes(2)
                );

                return $bucketimage;

            }



        }
    }

    public function GetAttachmentsModelsCategory(Request $request)
    {

        if ($request->ajax()) {
            $input = $request->all();

            $images = DB::table('boat_model_options_images')
                        ->where('id', $request->model_attachment_id)
                        ->where('is_child', $request->is_child)
                        ->get()->first();

            $organizationkey = Session::get('organization_key');
            $env = env('AWS_SERVER').'/'.$organizationkey;

            if ($request->is_child == "Y") {

                $imagepath = $env . '/' . 'boatmodels/models/child/' . $images->option_id . '/' . $images->filename;
                $bucketimage = Storage::disk('s3')->temporaryUrl(
                    $imagepath, Carbon::now()->addMinutes(2)
                );

                return $bucketimage;

            } else {

                $imagepath = $env . '/' . 'boatmodels/models/' . $images->option_id . '/' . $images->filename;
                $bucketimage = Storage::disk('s3')->temporaryUrl(
                    $imagepath, Carbon::now()->addMinutes(2)
                );

                return $bucketimage;

            }



        }
    }

    public function getAllSilder(Request $request)
    {
        if ($request->ajax()) {

            $images = DB::table('boat_options_images')
                        ->where('option_id', $request->option_id)
                        ->where('is_child', $request->is_child)
                        ->get();

            $finalimages = [];
            $organizationkey = Session::get('organization_key');
            $env = env('AWS_SERVER').'/'.$organizationkey;

            foreach ($images as $image) {
                $imagepath = $env . '/boatmodels/'
                    . ($request->is_child == "Y" ? 'child/' : '')
                    . $image->option_id . '/' . $image->filename;

                $bucketimage = Storage::disk('s3')->temporaryUrl($imagepath, Carbon::now()->addMinutes(2));
                $finalimages[] = $bucketimage;
            }

            // Build carousel indicators
            $carousel = '<ul class="carousel-indicators">';
            foreach ($finalimages as $index => $url) {
                $active = $index === 0 ? ' class="active"' : '';
                $carousel .= '<li data-target="#demoslider" data-slide-to="'.$index.'"'.$active.'></li>';
            }
            $carousel .= '</ul>';

            // Build carousel items with clickable images
            $carousel .= '<div class="carousel-inner">';
            foreach ($finalimages as $index => $url) {
                $active = $index === 0 ? ' active' : '';
                $carousel .= '<div class="carousel-item'.$active.'">
                            <a href="'.$url.'" target="_blank" class="carousel-image-link">
                                <img src="'.$url.'" class="d-block w-100">
                                <span class="open-icon"><i class="fas fa-paperclip"></i></span>
                            </a>
                          </div>';
            }
            $carousel .= '</div>';

            // Carousel controls
            $carousel .= '<a class="carousel-control-prev" href="#demoslider" data-slide="prev">
                          <span class="carousel-control-prev-icon"></span>
                       </a>
                       <a class="carousel-control-next" href="#demoslider" data-slide="next">
                          <span class="carousel-control-next-icon"></span>
                       </a>';

            // Return plain HTML
            return $carousel;
        }
    }


    public function getAllSilderCategory(Request $request)
    {
        if ($request->ajax()) {

            $images = DB::table('boat_model_options_images')
                        ->where('option_id', $request->option_id)
                        ->where('is_child', $request->is_child)
                        ->get();

            $finalimages = [];
            $organizationkey = Session::get('organization_key');
            $env = env('AWS_SERVER').'/'.$organizationkey;

            foreach ($images as $image) {
                $image_text = $image->image_text ?: $image->id;

                $imagepath = $env . '/boatmodels/models/'
                    . ($request->is_child == "Y" ? 'child/' : '')
                    . $image->option_id . '/' . $image->filename;

                $bucketimage = Storage::disk('s3')->temporaryUrl($imagepath, Carbon::now()->addMinutes(2));
                $finalimages[$image_text] = $bucketimage;
            }

            // Build carousel indicators
            $carousel = '<ul class="carousel-indicators">';
            $i = 0;
            foreach ($finalimages as $key => $url) {
                $active = $i === 0 ? ' class="active"' : '';
                $carousel .= '<li data-target="#demoslider" data-slide-to="'.$i.'"'.$active.'></li>';
                $i++;
            }
            $carousel .= '</ul>';

            // Build carousel items with <a> to open in new tab
            $carousel .= '<div class="carousel-inner">';
            $j = 0;
            foreach ($finalimages as $key => $url) {
                $active = $j === 0 ? ' active' : '';
                $carousel .= '<div class="carousel-item'.$active.'">
                <a href="'.$url.'" target="_blank" class="carousel-image-link">
                    <img src="'.$url.'" class="d-block w-100">
                    <span class="open-icon"><i class="fas fa-paperclip"></i></span> <!-- link icon -->
                </a>
                <span class="image_desc">'.$key.'</span>
              </div>';

                $j++;
            }
            $carousel .= '</div>';

            // Carousel controls
            $carousel .= '<a class="carousel-control-prev" href="#demoslider" data-slide="prev">
                          <span class="carousel-control-prev-icon"></span>
                       </a>
                       <a class="carousel-control-next" href="#demoslider" data-slide="next">
                          <span class="carousel-control-next-icon"></span>
                       </a>';

            // Return as plain HTML, not JSON
            return $carousel;
        }
    }


    public function UpdateModelOptionImageText(Request $request)
    {

        if ($request->ajax()) {
            $input = $request->all();
            $text = $input['editval'];
            $part_id = $input['id'];

            DB::update('update boat_model_options_images set image_text=?,updated_at=? where id = ?',
                [

                    $text,
                    Carbon::now(),
                    $part_id
                ]);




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
