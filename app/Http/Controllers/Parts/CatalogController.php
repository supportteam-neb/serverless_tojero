<?php namespace App\Http\Controllers\Parts;

use App\Http\Controllers\Controller;
use App\Models\FormTextContent;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpSpreadsheet\IOFactory;
use App\Imports\AdminImport;
use Maatwebsite\Excel\Facades\Excel;
use App\Repositories\Parts\ManufacturerInterface;
use App\Repositories\Parts\CatalogInterface;
use DataTables;
use File;
use ZipArchive;
use Str;

/**
 * Class CatalogController
 *
 * @package    App\Http\Controllers\Parts
 * @author     Acconect
 */
class CatalogController extends Controller
{

    /**
     * @var ManufacturerInterface
     * @var CatalogInterface
     */
    private $manufacturerInterface;
    private $catalogInterface;

    /**
     * CatalogController constructor.
     *
     * @param ManufacturerInterface $manufacturerInterface
     * @param CatalogInterface      $catalogInterface
     */
    public function __construct(ManufacturerInterface $manufacturerInterface, CatalogInterface $catalogInterface)
    {
        $this->middleware('permission:catalog-list', ['only' => ['index', 'UpdateModelOptions', 'UpdateModels','getAllPartsList']]);
        $this->middleware('permission:catalog-create',
            ['only' => ['index', 'create', 'edit', 'update', 'UpdateModelOptions', 'UpdateModels']]);
        $this->middleware('permission:catalog-delete', ['only' => ['destroy']]);
        $this->manufacturerInterface = $manufacturerInterface;
        $this->catalogInterface = $catalogInterface;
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
        if (@$tiers->parts_management == "No") {
            abort(503, 'User does not have the right permissions.');

        }
        $query = $this->manufacturerInterface->all();

        return view('parts.catalog.index', ['data' => $query]);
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
        if (@$tiers->parts_management == "No") {
            abort(503, 'User does not have the right permissions.');

        }
        $data = $this->manufacturerInterface->all();

        return view('parts.catalog.create', ['data' => $data]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {

//        $request->validate([
//            'model' => 'required',
//            'file'  => 'required|mimes:xls',
//        ]);

        try {

            $input = $request->all();

            $manufacturer_id = $request->parts;
            $year_id = $input[ 'years' ];
            $model_name = $input[ 'model_name' ];
            if ($year_id == "" && $model_name == "") {
                $year_id = 0;
                $model_id = 0;

            } elseif ($model_name == "") {
                $model_id = 0;
            } else {
                /*  print_r($input); die;

                  $manufacturer_id = $input[ 'parts' ];
                  $year_id = $input[ 'years' ];
                  $model_id = $input[ 'models' ];

                  if($manufacturer_id && $year_id && $model_id){


                  }else{*/
                $db = [

                    'year_id'        => $input[ 'years' ],
                    'manufacture_id' => $input[ 'parts' ],
                    'name'           => $input[ 'model_name' ],
                    'created_at'     => date('Y-m-d H:i:s'),
                    'updated_at'     => date('Y-m-d H:i:s'),
                ];
                $model_insert = DB::table('part_models')->insertOrIgnore($db);

                $model_id = DB::getPdo()->lastInsertId();

                if ($model_id == 0) {

                    $model_id = DB::table('part_models')
                                  ->where('manufacture_id', $input[ 'parts' ])
                                  ->where('year_id', $input[ 'years' ])
                                  ->where('name', $input[ 'model_name' ])
                                  ->first()
                        ->id;


                }

            }


            //   echo $model_id . "<br />";


            $fileName = $request->file('file')->getClientOriginalName();
            $upload = $request->file->move(public_path('uploads'), $fileName);
            $spreadSheet = IOFactory::load($upload);
            $sheet = $spreadSheet->getActiveSheet()->toArray(1, true, false, true);

            $category_parts = array();
            foreach ($sheet as $k => $v) {

                $category_parts[ $v[ 'D' ] ][] = $v;

            }

            //$manufacturer_id = $request->parts;
            //$year_id = $input[ 'years' ];

            array_shift($category_parts);

            //print_r($category_parts); die;
            foreach ($category_parts as $catname => $parts) {


                echo $catname . "<br />";
                if ($model_id > 0) {
                    $storeArray = [
                        'model_id'   => $model_id,
                        'category'   => $catname,
                        'created_at' => date('Y-m-d H:i:s'),
                        'updated_at' => date('Y-m-d H:i:s'),
                    ];

                    $category_insert = DB::table('part_catalog_category')->insertOrIgnore($storeArray);

                    $category_id = DB::getPdo()->lastInsertId();

                    //   echo $category_id . "<br />";

                    if ($category_id == 0) {

                        $category_id = DB::table('part_catalog_category')
                            //  ->where('manufacturer_id', $manufacturer_id)
                                         ->where('category', $catname)
                                         ->first()
                            ->id;


                        // echo $category_id . "from database <br />";
                    }
                } else {

                    $category_id = 0;
                }

                /*echo '<pre>';
                print_r($parts);
                echo '</pre>';*/


                foreach ($parts as $partdesc) {


                    $part_array = [
                        'manufacturer_id'  => $manufacturer_id,
                        'category_id'      => $category_id,
                        'dc_part_id'       => $partdesc[ 'B' ],
                        'mfg_part'         => $partdesc[ 'C' ],
                        'part_description' => addslashes($partdesc[ 'E' ]),
                        'superseded'       => $partdesc[ 'F' ],
                        'note'             => $partdesc[ 'G' ],
                        'uom'              => $partdesc[ 'H' ],
                        'qty'              => $partdesc[ 'I' ],
                        'msrp'             => $partdesc[ 'J' ],
                        'dealer_price'     => $partdesc[ 'K' ],
                        'back_ordered'     => $partdesc[ 'L' ],
                        'has_attachment'   => '',
                        'created_at'       => date('Y-m-d H:i:s'),
                        'updated_at'       => date('Y-m-d H:i:s'),
                    ];

                    $part_insert = DB::table('part_catalog_description')->insertOrIgnore($part_array);

                    $part_desc_id = DB::getPdo()->lastInsertId();

                    // echo $part_desc_id . "<br />"; die;


                    if ($part_desc_id == 0) {

                        $part_desc_id = DB::table('part_catalog_description')
                                          ->where('manufacturer_id', $manufacturer_id)
                                          ->where('dc_part_id', $partdesc[ 'B' ])
                                          ->first()
                            ->id;


                        //    echo $part_desc_id . "from database <br />";

                        $part_update = [
                            'part_description' => addslashes($partdesc[ 'E' ]),
                            'superseded'       => $partdesc[ 'F' ],
                            'note'             => $partdesc[ 'G' ],
                            'uom'              => $partdesc[ 'H' ],
                            'qty'              => $partdesc[ 'I' ],
                            'msrp'             => $partdesc[ 'J' ],
                            'dealer_price'     => $partdesc[ 'K' ],
                            'back_ordered'     => $partdesc[ 'L' ],
                            'has_attachment'   => '',
                            'updated_at'       => date('Y-m-d H:i:s'),
                        ];

                        $updatePart = DB::table('part_catalog_description')
                                        ->where('id', $part_desc_id)
                                        ->update($part_update);
                    }


                    $part_relations = [
                        'manufacture_id' => $manufacturer_id,
                        'year_id'        => $year_id,
                        'model_id'       => $model_id,
                        'category_id'    => $category_id,
                        'part_desc_id'   => $part_desc_id,
                        'created_at'     => date('Y-m-d H:i:s'),
                        'updated_at'     => date('Y-m-d H:i:s'),
                    ];

                    $part_rel = DB::table('part_manu_year_cat_desc_relation')->insertOrIgnore($part_relations);

                    $partrelation = DB::getPdo()->lastInsertId();


                }

            }

            $model_status = @$input[ 'model_status' ];

            if ($model_status != "") {

                return redirect()->route('catalog.updatemodels')
                                 ->with('success', 'Model Updated successfully.');

            } else {

                return redirect()->route('catalog.updatemodels')
                                 ->with('success', 'Model Inserted successfully.');
                //die;
            }

            /*  $category = [];
              foreach ($sheet as $sheetCategory) {
                  if ($sheetCategory[ 'D' ] == 'Category') {
                      continue;
                  }
                  $category[] = $sheetCategory[ 'D' ];
              }


              $uniqueCategory = array_values(array_unique($category));
              $uniqueParts = array_splice($sheet, 1);

              print_r($uniqueParts); die;

              $catStore = [];
              $existing = false;
             // print_r($uniqueParts); die;
              foreach ($uniqueCategory as $store) {

                  $storeArray = [
                      'manufacturer_id' => $request->parts,
                      'category'        => $store,
                      'created_at'      => date('Y-m-d H:i:s'),
                      'updated_at'      => date('Y-m-d H:i:s'),
                  ];

                  //$categoryExist = $this->partModelsInterface->getListingFromPartModelCategory($store, $request->parts);
                  $categoryExist = DB::select("SELECT manufacturer_id FROM part_catalog_category WHERE category IN ('$store') AND manufacturer_id=$request->parts");

                  if ($categoryExist) {
                      $catStore = $uniqueCategory;
                      $existing = true;
                  } else {
                      $dbCategory = DB::table('part_catalog_category')->insertGetId($storeArray);
                      //$dbCategory = $this->catalogInterface->addCategories('part_catalog_category', $storeArray);
                      $catStore[] = $store;

                  }
              }
              //$implodeValue = implode(',', $catStore);
              //$explodeValue = explode(',', $implodeValue);

              //$partQuery = $this->catalogInterface->getCategories('part_catalog_category', $catStore);
              $partQuery = DB::table('part_catalog_category')->select('id', 'category')
                             ->whereIn('category', $catStore)->where('manufacturer_id', $request->parts)
                             ->get()->toArray();

              //if ()
              foreach ($partQuery as $partDb) {
                  foreach ($uniqueParts as $sheetPart) {
                      if ($partDb->category == $sheetPart[ 'D' ]) {
                          if ($existing == false) {
                              $part = [
                                  'manufacturer_id'  => $request->parts,
                                  'category_id'      => $partDb->id,
                                  'dc_part_id'       => $sheetPart[ 'B' ],
                                  'mfg_part'         => $sheetPart[ 'C' ],
                                  'part_description' => $sheetPart[ 'E' ],
                                  'superseded'       => $sheetPart[ 'F' ],
                                  'note'             => $sheetPart[ 'G' ],
                                  'uom'              => $sheetPart[ 'H' ],
                                  'qty'              => $sheetPart[ 'I' ],
                                  'msrp'             => $sheetPart[ 'J' ],
                                  'dealer_price'     => $sheetPart[ 'K' ],
                                  'back_ordered'     => $sheetPart[ 'L' ],
                                  'has_attachment'   => $sheetPart[ 'M' ],
                                  'created_at'       => date('Y-m-d H:i:s'),
                                  'updated_at'       => date('Y-m-d H:i:s'),
                              ];
                              $insertParts = $this->catalogInterface->addDescription('part_catalog_description', $part);
                          } else {
                              $part = [
                                  'part_description' => $sheetPart[ 'E' ],
                                  'superseded'       => $sheetPart[ 'F' ],
                                  'note'             => $sheetPart[ 'G' ],
                                  'uom'              => $sheetPart[ 'H' ],
                                  'qty'              => $sheetPart[ 'I' ],
                                  'msrp'             => $sheetPart[ 'J' ],
                                  'dealer_price'     => $sheetPart[ 'K' ],
                                  'back_ordered'     => $sheetPart[ 'L' ],
                                  'has_attachment'   => $sheetPart[ 'M' ],
                                  'updated_at'       => date('Y-m-d H:i:s'),
                              ];
                              $updatePart = DB::table('part_catalog_description')
                                              ->where('manufacturer_id', $request->parts)
                                              ->where('mfg_part', $sheetPart[ 'C' ])->update($part);
                          }
                      }
                  }
              }*/
        } catch (\Exception $e) {

            print_r($e->getMessage());
            die;

            return redirect()->route('catalog.create')
                             ->with('success', 'Some exception has come. Please contact your administrator.');
        }

        return redirect()->route('catalog.create')->with('success', 'Catalog successfully created.');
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

    public function fetchPartsModelsOptions(Request $request)
    {


        $data[ 'modelsoptions' ] = DB::table('part_catalog_category')
                                     ->where('model_id', $request->model_id)
                                     ->get();


        return response()->json($data);
    }


    public function InsertNewModelOptions(Request $request)
    {

        if ($request->ajax()) {
            $input = $request->all();
            $model_id = $input[ 'model_id' ];
            $name = $input[ 'name' ];
            $model_name = $input[ 'Modelsname' ];
            $partmanufacture_name = $input[ 'partmanufacture_name' ];


            $values = array(
                'model_id'   => $model_id,
                'category'   => $name,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            );

            $model_options_id = DB::table('part_catalog_category')->insertOrIgnore($values);


            $model_options_id = DB::getPdo()->lastInsertId();

            if ($model_options_id == 0) {

                $toappend = 1;

                return response()->json($toappend);
            }

            $uname = Auth::user()->name;
            $log = $name . " Added new Model Options " . $uname . " To Model " . $model_name;
            \OrderLogActivity::OrderaddToLog($log, $type = 'part', '-');


            $toappend = '<tr class="data-row" id="specs_' . $model_options_id . '"><td>' . $model_options_id . '</td><td class="align-middle description">' . $request->name . '</td><td class="align-middle" style="text-align: center;"><a  id="edit-item" data-item-id="' . $model_options_id . '" style="margin: 0 auto;display: inline;cursor: pointer;color: #1a4d80;" title="Edit"><i class="fas fa-edit"></i></a>&nbsp;&nbsp;&nbsp;<a id="delete-item" data-item-id="' . $model_options_id . '" style="margin: 0 auto;display: inline;color:red;cursor: pointer;" title="Delete" ><i class="fas fa-trash"></i></a></td></tr>';


            return response()->json($toappend);

        }

    }


    public function PartsModelOptionsDelete(Request $request)
    {

        if ($request->ajax()) {

            $name = Auth::user()->name;
            $log = $name . " Deleted Model options <b>$request->desc</b> From Model " . $request->model_name;
            \OrderLogActivity::OrderaddToLog($log, $type = 'part', '-');

            DB::table('part_catalog_category')
              ->where('id', $request->model_option_id)
              ->where('model_id', $request->model_id)
              ->delete();

            return response()->json($request);
        }
    }


    public function PartsModelOptionsEdit(Request $request)
    {


        if ($request->ajax()) {


            $model_options = DB::table('part_catalog_category')
                               ->where('id', $request->model_option_id)
                               ->get();


            $editdesc = $request->desc == $model_options[ 0 ]->category ? "" : " <br />Changed Option Name From <b>" . $model_options[ 0 ]->category . " To " . $request->desc . "</b>";


            $name = Auth::user()->name;
            $log = $name . " Updated Model <b>$request->Modelsname</b><br /> From Model <b>" . $request->model_name . "</b>  $editdesc";


            \OrderLogActivity::OrderaddToLog($log, $type = 'part', '-');


            $data = array(
                'category'   => $request->desc,
                'updated_at' => Carbon::now(),
            );
            DB::table('part_catalog_category')
              ->where('id', $request->model_option_id)
              ->update($data);

            return response()->json($request);
        }
    }

    public function PartsModelSpecsAdd(Request $request)
    {
        if ($request->ajax()) {

            $newparts = $request->all();

            $partdesc = $newparts[ 'partdesc' ];
            $dcid = $newparts[ 'dcid' ];
            $mfgpart = $newparts[ 'mfgpart' ];
            $mfgcommnt = $newparts[ 'mfgcommnt' ];
            $msrp = $newparts[ 'retailprice' ];
            $dealerprice = $newparts[ 'dealerprice' ];
            $manufacturer_id = $newparts[ 'manufacturer_id' ];
            $year_id = $newparts[ 'year_id' ];
            $model_id = @$newparts[ 'model_id' ];
            $category_id = @$newparts[ 'category_id' ];
            $category_name = $newparts[ 'category_name' ];
            $supersed = $newparts[ 'supersed' ];
            if ($year_id == "") {
                $year_id = 0;
            }
            if ($model_id == "") {
                $model_id = 0;
            }
            if ($category_id == "") {
                $category_id = 0;
            }

            $checkdcid = DB::table('part_catalog_description')->select('*')->where('dc_part_id',
                $dcid)->where('manufacturer_id', $manufacturer_id)->first();
            $dccheck = @$checkdcid->dc_part_id;


            if ($dccheck == "") {
                $part_array = [
                    'manufacturer_id'  => $manufacturer_id,
                    'category_id'      => $category_id,
                    'dc_part_id'       => $dcid,
                    'mfg_part'         => $mfgpart,
                    'part_description' => addslashes($partdesc),
                    'superseded'       => 0,
                    'note'             => $mfgcommnt,
                    'uom'              => "Each",
                    'qty'              => 1,
                    'msrp'             => $msrp,
                    'dealer_price'     => $dealerprice,
                    'back_ordered'     => "No",
                    'has_attachment'   => 0,
                    'supersed'         => $supersed,
                    'created_at'       => date('Y-m-d H:i:s'),
                    'updated_at'       => date('Y-m-d H:i:s'),
                ];

                $part_insert = DB::table('part_catalog_description')->insertOrIgnore($part_array);

                $part_desc_id = DB::getPdo()->lastInsertId();
            } else {
                $part_desc_id = $checkdcid->id;
            }

            $part_relations = [
                'manufacture_id' => $manufacturer_id,
                'year_id'        => $year_id,
                'model_id'       => $model_id,
                'category_id'    => $category_id,
                'part_desc_id'   => $part_desc_id,
                'created_at'     => date('Y-m-d H:i:s'),
                'updated_at'     => date('Y-m-d H:i:s'),
            ];

            $part_rel = DB::table('part_manu_year_cat_desc_relation')->insertOrIgnore($part_relations);

            $partrelation = DB::getPdo()->lastInsertId();
            if ($part_desc_id > 0) {

                $toappend = '<tr id="specs_' . $part_desc_id . '" class="data-row">
<td class="details-control"></td>
<td>' . $part_desc_id . '</td>
<td></td>
<td class=" dc_part_id">' . $dcid . '</td>
<td class=" mfg_part">' . $mfgpart . '</td>
<td>' . $category_name . '</td>
<td class=" description">' . $partdesc . '</td>
<td class=" note">' . $mfgcommnt . '</td>
<td class=" uom">Each</td>
<td>1</td>

<td class=" dealer_price">' . $dealerprice . '</td>
<td class=" msrp">' . $msrp . '</td>
<td class=" view"><input type="checkbox" class="check-item" data-item-id="' . $part_desc_id . '" checked="checked"></td>
<td class=" supersed">' . $supersed . '</td>
<td><a id="edit-item" data-item-id="' . $part_desc_id . '" style="margin: 0 auto;display: inline;cursor: pointer;color: #1a4d80;" title="Edit"><i class="fas fa-edit"></i></a>&nbsp;<i title="Delete" data-item-id="' . $part_desc_id . '" style="color: red;" class="fas fa-trash act-last" type="submit" value="Delete" id="delete-item"></i><a id="child-item" data-item-id="' . $part_desc_id . '" style="margin-left: 5px;display: inline;cursor: pointer;color: green;" title="Add Child"><i class="fas fa-plus"></i></a>
</td></tr>';

                return response()->json($toappend);
            }

        }

    }

    public function UpdateModels()
    {
        $tier_id = Session::get('tier_id');
        $tiers = DB::connection('master')->table('tiers')->where('id', $tier_id)->get()->first();
        if (@$tiers->parts_management == "No") {
            abort(503, 'User does not have the right permissions.');

        }

        $data = $this->manufacturerInterface->all();

        return view('parts.catalog.updatemodels', ['data' => $data]);


    }

    public function UpdateModelOptions()
    {
        $tier_id = Session::get('tier_id');
        $tiers = DB::connection('master')->table('tiers')->where('id', $tier_id)->get()->first();
        if (@$tiers->parts_management == "No") {
            abort(503, 'User does not have the right permissions.');

        }
        $data = $this->manufacturerInterface->all();

        $formContents = FormTextContent::all()->where('form_name','updatemodeloptions')->pluck('content', 'key');

        if(empty($formContents['dcpart_id_bel_required']))
        {
            $formContents['dcpart_id_label_required'] = 0;
        }

        return view('parts.catalog.updatemodeloptions', ['data' => $data,'formContents' => $formContents]);

    }

    public function DealerPartsOptions()
    {
        $tier_id = Session::get('tier_id');
        $tiers = DB::connection('master')->table('tiers')->where('id', $tier_id)->get()->first();
        if (@$tiers->parts_management == "No") {
            abort(503, 'User does not have the right permissions.');

        }

        $user = DB::table('users')->select('id', 'parts')->where('id', Auth::id())->first();
        if ($user->parts != null) {
            $parts = json_decode($user->parts);
            $data = DB::table('part_manufacturer')->select('id', 'name')->whereIn('id', $parts)->get();

            $formContents = FormTextContent::all()->where('form_name','updatemodeloptions')->pluck('content', 'key');
            if(empty($formContents['dcpart_id_label_required']))
            {
               // $formContents['dcpart_id_label_required'] = 1;
            }
            return view('parts.catalog.partscatalog', ['data' => $data, 'formContents' => $formContents]);

        } else {
            abort(403, 'You do not have any rights to access parts');
        }


    }

    public function fetchPartsModelsOptionsDesc(Request $request)
    {

        if ($request->ajax()) {
            $input = $request->all();

            $data[ 'modelsoptionsspecs' ] = DB::table('part_catalog_description')
                                              ->where('manufacturer_id', $request->manufacture_id)
                                              ->where('category_id', $request->model_id)
                                              ->get();


            return response()->json($data);
        }

    }

    public function CatalogPartSearch(Request $request)
    {

        if ($request->ajax()) {

            $manufacture_id = $request->partmanufacture;
            $year_id = $request->year_id;
            $model_id = $request->model_id;
            $category_id = $request->category_id;

            $data = DB::table('part_catalog_description')
                      ->join('part_manu_year_cat_desc_relation', function ($join) {
                          $join->on('part_catalog_description.id', '=',
                              'part_manu_year_cat_desc_relation.part_desc_id');
                      })
                      ->leftJoin('part_catalog_images', 'part_catalog_description.id', '=',
                          'part_catalog_images.option_id')
                      ->select([
                          'part_catalog_description.id',
                          'part_catalog_description.manufacturer_id',
                          'part_catalog_description.category_id',
                          'part_catalog_description.dc_part_id',
                          'part_catalog_description.mfg_part',
                          'part_catalog_description.part_description',
                          'part_catalog_description.note',
                          'part_catalog_description.uom',
                          'part_catalog_description.qty',
                          'part_catalog_description.msrp',
                          'part_catalog_description.dealer_price',
                          'part_catalog_description.view',
                          'part_catalog_description.supersed',
                          'part_catalog_description.back_ordered',
                          'part_catalog_description.location',
                          'part_catalog_description.shelf_location',
                          'part_catalog_images.filename',
                      ])
                      ->groupBy('part_manu_year_cat_desc_relation.part_desc_id')
                      ->where('part_catalog_description.manufacturer_id', $manufacture_id);

            if ($year_id) {
                $data->where('part_manu_year_cat_desc_relation.year_id', $year_id);
            }

            if ($model_id) {
                $data->where('part_manu_year_cat_desc_relation.model_id', $model_id);
            }

            if ($category_id) {
                $data->where('part_manu_year_cat_desc_relation.category_id', $category_id);
            }

            $childs = DB::table('parts_parent_childrelation')
                        ->pluck('child_id')->toArray();

            $parents = DB::table('parts_parent_childrelation')
                         ->pluck('parent_id')->toArray();

            $parents = array_unique($parents);

            $childs = array_unique($childs);
            $allCategories = DB::table('part_catalog_category')->pluck('category', 'id');


            return Datatables::of($data)
                             ->addIndexColumn()
                             ->setRowId(function ($row) {

                                 $id = "specs_" . $row->id;

                                 return $id;
                             })
                             ->filter(function ($query) use ($request) {


                                // $search = $request->get('search')[ 'value' ] ?? null;
                                 $search = $request->get('search') ?? null;

                                 if ( !empty($search)) {
                                     $query->where(function ($q) use ($search) {
                                         $q->orWhere('part_catalog_description.dc_part_id', 'like', "%{$search}%")
                                           ->orWhere('part_catalog_description.mfg_part', 'like', "%{$search}%")
                                           ->orWhere('part_catalog_description.part_description', 'like', "%{$search}%")
                                           ->orWhere('part_catalog_description.note', 'like', "%{$search}%")
                                           ->orWhere('part_catalog_description.msrp', 'like', "%{$search}%")
                                           ->orWhere('part_catalog_description.dealer_price', 'like', "%{$search}%");
                                     });
                                 }

                             })
                             ->editColumn('category', function ($row) use ($allCategories) {
                                 return $allCategories[ $row->category_id ] ?? '';
                             })
                             ->editColumn('image', function ($row) {

                                 /* $imagename = DB::table('part_catalog_images')
                                                     ->where('option_id', $row->id)
                                                     ->first();*/
                                 if ($row->filename) {
                                     /*return '<a id="show-image" data-item-id="' . $row->id . '" title="' . $row->part_description . '" target="_blank" href="/partfile/download/' . $row->id . '"><i class="fas fa-image"></i></a>';*/

                                     return '<a id="show-image" data-item-id="' . $row->id . '" title="' . $row->part_description . '" style="margin: 0 auto;display: inline;cursor: pointer" ><i class="fas fa-paperclip"></i></a>';

                                 }
                             })
                             ->editColumn('part_description', function ($row) {
                                 if ($row->part_description) {
                                     return '<span title="' . $row->part_description . '">' . $row->part_description . '</span>';
                                 }
                             })->editColumn('back_ordered', function ($row) {
                    if ($row->back_ordered == "" || trim(strtolower($row->back_ordered)) == "no") {
                        return '<label class="switch">
  <input type="checkbox" class="back-order" data-item-id="' . $row->id . '" id="backorder' . $row->id . '">
  <span class="slider round"></span>
</label>';
                    } else {
                        return '<label class="switch">
  <input type="checkbox"  class="back-order" data-item-id="' . $row->id . '" checked id="backorder' . $row->id . '">
  <span class="slider round"></span>
</label>';

                    }
                })
                             ->addColumn('action', function ($row) {


                                 $btn = '<a id="edit-item" data-item-id="' . $row->id . '" style="margin: 0 auto;display: inline;cursor: pointer;color: #1a4d80;" title="Edit"><i class="fas fa-edit"></i></a>';

                                 $btn .= '&nbsp;<i title="Delete" data-item-id="' . $row->id . '" style="color: red;"  class="fas fa-trash act-last" type="submit" value="Delete"
                                           id="delete-item"></i>';

                                 $btn .= '<a id="child-item" data-item-id="' . $row->id . '" style="margin-left: 5px;display: inline;cursor: pointer;color: green;" title="Add Child"><i class="fas fa-plus"></i></a>';

                                 $btn .= '<a id="existing-item" data-item-id="' . $row->id . '" style="display: inline;cursor: pointer;color: green;" title="Map Out"><i class="fas  fa-map-pin"></i></a>';

                                 $btn .= '&nbsp;<a class="open-part-modal" data-bs-toggle="tooltip" title="View Details"    data-part-id="' . $row->id . '" data-manufacturer-id="' . $row->manufacturer_id . '" style="display: inline;cursor: pointer;color: midnightblue;" ><i class="fa fa-eye" aria-hidden="true"></i></a>';

                                 return $btn;
                             })->addColumn('parentchild', function ($row) use ($parents, $childs) {


                    if (in_array($row->id, $childs)) {

                        $btn = '<span style="cursor: pointer;font-weight: bold;">C</span>';

                        return $btn;
                    }
                    if (in_array($row->id, $parents)) {

                        $btn = '<span style="cursor: pointer;font-weight: bold;">P</span>';

                        return $btn;
                    }


                })->addColumn('view', function ($row) {


                    if (@$row->view == 1) {
                        $check = '<input type="checkbox" class="check-item" data-item-id="' . $row->id . '" checked>';
                    } else {

                        $check = '<input type="checkbox" class="check-item" data-item-id="' . $row->id . '">';
                    }

                    return $check;

                })
                             ->rawColumns([
                                 'action',
                                 'id',
                                 'image',
                                 'parentchild',
                                 'part_description',
                                 'view',
                                 'back_ordered'
                             ])
                             ->make(true);

        }

    }


    public function getAllPartsList(Request $request)
    {
        $query = DB::table('part_catalog_description')
                   ->select('id', 'mfg_part', 'part_description', 'uom');

        // Optional filters
        if ($request->has('manufacturer_id')) {
            $query->where('manufacturer_id', $request->manufacturer_id);
        }

        $parts = $query->get();
        return response()->json($parts);
    }



    public function CatalogDealerPartSearch(Request $request)
    {
        if ($request->ajax()) {
            $manufacture_id = $request->partmanufacture;
            $year_id = $request->year_id;
            $model_id = $request->model_id;
            $category_id = $request->category_id;

            $user = Auth::user();
            $dealerPercents = $user->part_dealer_percentage ?? [];
            $retailPercents = $user->part_retail_percentage ?? [];

            $childs = DB::table('parts_parent_childrelation')->pluck('child_id')->toArray();
            $parents = DB::table('parts_parent_childrelation')->pluck('parent_id')->toArray();
            $allCategories = DB::table('part_catalog_category')->pluck('category', 'id');

            $query = DB::table('part_catalog_description')
                       ->join('part_manu_year_cat_desc_relation', function ($join) {
                           $join->on('part_catalog_description.id', '=', 'part_manu_year_cat_desc_relation.part_desc_id');
                       })
                       ->leftJoin('part_catalog_images', 'part_catalog_description.id', '=', 'part_catalog_images.option_id')
                       ->leftJoin('model_image_links', 'part_catalog_description.id', '=', 'model_image_links.option_id')
                       ->select(
                           'part_catalog_description.*',
                           'part_catalog_images.filename as part_image',
                           'model_image_links.image_url as model_image',
                           'part_manu_year_cat_desc_relation.part_desc_id'
                       )
                       ->where('part_catalog_description.manufacturer_id', $manufacture_id)
                       ->where('part_catalog_description.view', 1)
                       ->groupBy('part_manu_year_cat_desc_relation.part_desc_id');

            if ($year_id) {
                $query->where('part_manu_year_cat_desc_relation.year_id', $year_id);
            }

            if ($model_id) {
                $query->where('part_manu_year_cat_desc_relation.model_id', $model_id);
            }

            if ($category_id) {
                $query->where('part_manu_year_cat_desc_relation.category_id', $category_id);
            }

            return Datatables::of($query)
                             ->addIndexColumn()
                             ->setRowId(function ($row) {
                                 return "specs_" . $row->id;
                             })
                             ->filter(function ($query) use ($request) {
                                 $search = isset($request->search['value']) ? $request->search['value'] : null;
                                 if (!empty($search)) {
                                     $search = strtolower(trim($search));
                                     $query->where(function ($q) use ($search) {
                                         $q->orWhereRaw('LOWER(part_catalog_description.dc_part_id) LIKE ?', ["%{$search}%"])
                                           ->orWhereRaw('LOWER(part_catalog_description.mfg_part) LIKE ?', ["%{$search}%"])
                                           ->orWhereRaw('LOWER(part_catalog_description.part_description) LIKE ?', ["%{$search}%"])
                                           ->orWhereRaw('LOWER(part_catalog_description.note) LIKE ?', ["%{$search}%"])
                                           ->orWhereRaw('LOWER(part_catalog_description.msrp) LIKE ?', ["%{$search}%"])
                                           ->orWhereRaw('LOWER(part_catalog_description.dealer_price) LIKE ?', ["%{$search}%"]);
                                     });
                                 }
                             })
                             ->editColumn('category', function ($row) use ($allCategories) {
                                 return isset($allCategories[$row->category_id]) ? $allCategories[$row->category_id] : '';
                             })
                             ->editColumn('dealer_price', function ($row) use ($dealerPercents) {
                                 $base = $row->dealer_price;
                                 $markup = 0;
                                 if (isset($dealerPercents[$row->manufacturer_id])) {
                                     $markup = ($dealerPercents[$row->manufacturer_id] / 100) * $base;
                                 }
                                 return number_format($base + $markup, 2);
                             })
                             ->editColumn('msrp', function ($row) use ($retailPercents) {
                                 $base = $row->msrp;
                                 $markup = 0;
                                 if (isset($retailPercents[$row->manufacturer_id])) {
                                     $markup = ($retailPercents[$row->manufacturer_id] / 100) * $base;
                                 }
                                 return number_format($base + $markup, 2);
                             })
                             ->editColumn('image', function ($row) {
                                 $filename = $row->model_image ?: $row->part_image;
                                 if ($filename) {
                                     return '<a id="show-image" data-item-id="' . $row->id . '" title="' . $row->part_description . '" style="cursor: pointer"><i class="fas fa-paperclip"></i></a>';
                                 }
                                 return '';
                             })
                             ->editColumn('part_description', function ($row) {
                                 return '<span title="' . e($row->part_description) . '">' . e($row->part_description) . '</span>';
                             })
                             ->editColumn('back_ordered', function ($row) {
                                 return ($row->back_ordered == "Yes") ? "Yes" : "No";
                             })
                             ->addColumn('parentchild', function ($row) use ($parents, $childs) {
                                 if (in_array($row->id, $parents)) {
                                     return '<span style="font-weight: bold;">C</span>';
                                 } elseif (in_array($row->id, $childs)) {
                                     return '<span style="font-weight: bold;">P</span>';
                                 }
                                 return '';
                             })
                             ->rawColumns([
                                 'part_description', 'image', 'parentchild', 'back_ordered'
                             ])
                             ->make(true);
        }
    }



    public function ParentChildDD(Request $request)
    {

        if ($request->ajax()) {

            $manufacture_id = $request->partmanufacture;
            $year_id = $request->year_id;
            $model_id = $request->model_id;
            $category_id = $request->category_id;
            $parent_id = $request->parent_id;

            if ($manufacture_id && $year_id == "" && $model_id == "" && $category_id == "") {
                $data = DB::table('part_catalog_description')
                          ->join('part_manu_year_cat_desc_relation', function ($join) use ($manufacture_id) {
                              $join->on('part_catalog_description.id', '=',
                                  'part_manu_year_cat_desc_relation.part_desc_id')
                                   ->where('part_manu_year_cat_desc_relation.manufacture_id', $manufacture_id);
                          })->select('part_catalog_description.*')
                          ->groupBy('part_manu_year_cat_desc_relation.part_desc_id')
                          ->where('part_catalog_description.manufacturer_id', $manufacture_id)->get();

            }
            if ($manufacture_id && $year_id && $model_id == "" && $category_id == "") {
                /* $data = DB::table('part_catalog_description')->select('*')
                           ->where('manufacturer_id', $manufacture_id)->where('year_id', $year_id);*/
                $data = DB::table('part_catalog_description')
                          ->join('part_manu_year_cat_desc_relation', function ($join) use ($manufacture_id, $year_id) {

                              $join->on('part_catalog_description.id', '=',
                                  'part_manu_year_cat_desc_relation.part_desc_id')
                                   ->where('part_manu_year_cat_desc_relation.manufacture_id', $manufacture_id)
                                   ->where('part_manu_year_cat_desc_relation.year_id', $year_id);
                          })->select('part_catalog_description.*')
                          ->groupBy('part_manu_year_cat_desc_relation.part_desc_id')
                          ->where('part_catalog_description.manufacturer_id', $manufacture_id)->get();


            }
            if ($manufacture_id && $year_id && $model_id && $category_id == "") {
                /* $data = DB::table('part_catalog_description')->select('*')
                           ->where('manufacturer_id', $manufacture_id)->where('year_id', $year_id);*/
                $data = DB::table('part_catalog_description')
                          ->join('part_manu_year_cat_desc_relation',
                              function ($join) use ($manufacture_id, $year_id, $model_id) {

                                  $join->on('part_catalog_description.id', '=',
                                      'part_manu_year_cat_desc_relation.part_desc_id')
                                       ->where('part_manu_year_cat_desc_relation.manufacture_id', $manufacture_id)
                                       ->where('part_manu_year_cat_desc_relation.year_id', $year_id)
                                       ->where('part_manu_year_cat_desc_relation.model_id', $model_id);
                              })->select('part_catalog_description.*')
                          ->groupBy('part_manu_year_cat_desc_relation.part_desc_id')
                          ->where('part_catalog_description.manufacturer_id', $manufacture_id)->get();


            }
            if ($manufacture_id && $year_id && $model_id && $category_id) {
                /* $data = DB::table('part_catalog_description')->select('*')
                           ->where('manufacturer_id', $manufacture_id)->where('year_id', $year_id);*/
                $data = DB::table('part_catalog_description')
                          ->join('part_manu_year_cat_desc_relation',
                              function ($join) use ($manufacture_id, $year_id, $model_id, $category_id) {

                                  $join->on('part_catalog_description.id', '=',
                                      'part_manu_year_cat_desc_relation.part_desc_id')
                                       ->where('part_manu_year_cat_desc_relation.manufacture_id', $manufacture_id)
                                       ->where('part_manu_year_cat_desc_relation.year_id', $year_id)
                                       ->where('part_manu_year_cat_desc_relation.model_id', $model_id)
                                       ->where('part_manu_year_cat_desc_relation.category_id', $category_id);
                              })->select('part_catalog_description.*')
                          ->groupBy('part_manu_year_cat_desc_relation.part_desc_id')
                          ->where('part_catalog_description.manufacturer_id', $manufacture_id)->get();
                //  ->toSql();

                //  echo  $data; die;


            }


            if ($parent_id > 0) {

                $parents = DB::table('parts_parent_childrelation')
                             ->where('parent_id', $parent_id)->pluck('child_id')->toArray();


                $parts[ 'childarray' ] = $parents;
            }

            $parts[ 'partsarray' ] = $data;

            return $parts;

        }


    }

    public function PartsPCRelation(Request $request)
    {

        if ($request->ajax()) {
            $input = $request->all();
            $parent_id = $input[ 'parent' ];
            $childs = @$input[ 'childs' ];

            if ($childs == "") {
                $childs = array();
            }
            $parents = DB::table('parts_parent_childrelation')
                         ->where('parent_id', $parent_id)->get()->toArray();

            if (count($parents) > 0) {

                $alreadychild = DB::table('parts_parent_childrelation')
                                  ->where('parent_id', $parent_id)->pluck('child_id')->toArray();

                $newchild = array_diff($childs, $alreadychild);
                $oldchild = array_intersect($childs, $alreadychild);

                foreach ($alreadychild as $alr) {

                    if (is_array($childs) && in_array($alr, $childs)) {

                    } else {
                        $delete = DB::table('parts_parent_childrelation')->where('parent_id',
                            $parent_id)->where('child_id', $alr)->delete();
                    }
                }

                foreach ($newchild as $child) {

                    $childdata = [
                        'parent_id'  => $parent_id,
                        'child_id'   => $child,
                        'flag'       => 0,
                        'created_at' => date('Y-m-d H:i:s'),
                        'updated_at' => date('Y-m-d H:i:s'),
                    ];
                    $createchild = DB::table('parts_parent_childrelation')->insertGetId($childdata);

                }


            } else {
                $parentsdata = [
                    'parent_id'  => $parent_id,
                    'child_id'   => 0,
                    'flag'       => 0,
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s'),
                ];
                $createparent = DB::table('parts_parent_childrelation')->insertGetId($parentsdata);
                foreach ($childs as $child) {

                    $childdata = [
                        'parent_id'  => $parent_id,
                        'child_id'   => $child,
                        'flag'       => 0,
                        'created_at' => date('Y-m-d H:i:s'),
                        'updated_at' => date('Y-m-d H:i:s'),
                    ];
                    $createchild = DB::table('parts_parent_childrelation')->insertGetId($childdata);

                }

            }
return 1;
        }


    }

    public function PartsModelSpecsEdit(Request $request)
    {

        if ($request->ajax()) {
            $input = $request->all();


            $part_description = $input[ 'modal-input-desc' ];
            $note = $input[ 'modal-input-note' ];
            $uom = $input[ 'modal-input-uom' ];
            $msrp = $input[ 'modal-input-msrp' ];
            $dealer_price = $input[ 'modal-input-dealer_price' ];
            $part_option_id = $input[ 'modal-input-spec-id' ];

            $superseded = @$input[ 'modal_edit_superseded' ];
            $model_specs = DB::table('part_catalog_description')
                             ->where('id', $part_option_id)
                             ->get();


            $name = Auth::user()->name;
            $editimage = "";
            if ( !empty($request->file('file'))) {
                $organizationkey = Session::get('organization_key');
                $id = Auth::id();
                $env = env('AWS_SERVER') . '/' . $organizationkey;
                $image = $request->file('file');

                $fileInfo = $image->getClientOriginalName();
                $filename = pathinfo($fileInfo, PATHINFO_FILENAME);
                $extension = pathinfo($fileInfo, PATHINFO_EXTENSION);
                $file_name = $filename . '-' . time() . '.' . $extension;

// Valid image extensions
                $image_ext = array("jpg", "png", "jpeg", "gif", "pdf");

                $response = 0;


                $file = $request->file('file');
                if (in_array($extension, $image_ext)) {

                    $file = $request->file('file');

                    Storage::disk('s3')->put($env . '/parts/' . $part_option_id . '/' . $file_name,
                        file_get_contents($file));
                    $data = array(
                        'option_id'         => $part_option_id,
                        'created_by'        => $id,
                        'original_filename' => $fileInfo,
                        'filename'          => $file_name,
                        'is_child'          => 'N',
                        'created_at'        => Carbon::now(),
                        'updated_at'        => Carbon::now(),
                    );

                    $db = DB::table('part_catalog_images')->insertGetId($data);

                    // $editimage = $filename == $model_specs[ 0 ]->image ? "" : " <br />Changed Image From <b>" . $model_specs[ 0 ]->image . " To " . $filename . "</b>";
                }


            }
            $data = array(
                'part_description' => $part_description,
                'note'             => $note,
                'uom'              => $uom,
                'msrp'             => $msrp,
                'dealer_price'     => $dealer_price,
                'supersed'         => $superseded,
                'updated_at'       => Carbon::now(),
            );

            DB::table('part_catalog_description')
              ->where('id', $part_option_id)
              ->update($data);


            $editdesc = $part_description == $model_specs[ 0 ]->part_description ? "" : " <br />Changed Part Description From <b>" . $model_specs[ 0 ]->part_description . " To " . $part_description . "</b>";

            $editnote = $note == $model_specs[ 0 ]->note ? "" : " <br />Changed Note From <b>" . $model_specs[ 0 ]->note . " To " . $note . "</b>";

            $edituom = $uom == $model_specs[ 0 ]->uom ? "" : " <br />Changed UOM From <b>" . $model_specs[ 0 ]->uom . " To " . $uom . "</b>";

            $editmsrp = $msrp == $model_specs[ 0 ]->msrp ? "" : " <br />Changed MSRP Cost From <b>" . $model_specs[ 0 ]->msrp . " To " . $msrp . "</b>";

            $editdealer_price = $dealer_price == $model_specs[ 0 ]->dealer_price ? "" : " <br />Changed Dealer Price From <b>" . $model_specs[ 0 ]->dealer_price . " To " . $dealer_price . "</b>";


            $name = Auth::user()->name;
            $log = $name . " Updated Part Model options  $editdesc $editnote $edituom $editmsrp $editdealer_price $editimage";
            \OrderLogActivity::OrderaddToLog($log, $type = 'part', '-');


            $category = DB::table('part_catalog_category')
                          ->where('id', $model_specs[ 0 ]->category_id)
                          ->first()
                ->category;

            $imagename = DB::table('part_catalog_images')
                           ->where('option_id', $part_option_id)
                           ->value('filename'); // returns null if not found

            $image = "";
            if ($imagename) {
                // $image = '<a title="' . $part_description . '" target="_blank"  href="/partfile/download/' . $part_option_id . '"><i class="fa fa-paperclip"></i></a>';

                $image = '<a id="show-image" data-item-id="' . $part_option_id . '" title="' . $part_description . '" style="margin: 0 auto;display: inline;cursor: pointer;color: #1a4d80;" ><i class="fas fa-paperclip"></i></a>';

            }


            $toappend = '<td class="details-control"></td><td>' . $part_option_id . '</td><td>' . $image . '</td><td class=" dc_part_id">' . $model_specs[ 0 ]->dc_part_id . '</td><td class=" mfg_part">' . $model_specs[ 0 ]->mfg_part . '</td><td>' . $category . '</td><td class=" description">' . $part_description . '</td><td class=" note">' . $note . '</td><td class=" uom">' . $uom . '</td><td>' . $model_specs[ 0 ]->qty . '</td><td class=" dealer_price">' . $dealer_price . '</td><td class=" msrp">' . $msrp . '</td><td class=" supersed">' . $superseded . '</td><td><a id="edit-item" data-item-id="' . $part_option_id . '" style="margin: 0 auto;display: inline;cursor: pointer;color: #1a4d80;" title="Edit"><i class="fas fa-edit"></i></a>&nbsp;<i title="Delete" data-item-id="' . $part_option_id . '" style="color: red;" class="fas fa-trash act-last" type="submit" value="Delete" id="delete-item"></i></td>';

            return response()->json($toappend);

        }


    }

    public function PartsImagedownload($id)
    {
        $tier_id = Session::get('tier_id');
        $tiers = DB::connection('master')->table('tiers')->where('id', $tier_id)->get()->first();
        if (@$tiers->parts_management == "No") {
            abort(503, 'User does not have the right permissions.');

        }
        $file = DB::table('part_catalog_description')
                  ->select('id', 'image', 'dc_part_id')
                  ->where('id', $id)
            //->where('user_id', Auth::id())
                  ->first();

        $user = Auth::user();
        $organizationkey = Session::get('organization_key');
        $directoryname = env('AWS_SERVER') . '/' . $organizationkey . '/parts/' . $file->id;

        $allfiles = Storage::disk('s3')->allFiles($directoryname);
        $dc_id = $file->dc_part_id;

        $function = function ($image) {
            return Storage::disk('s3')->temporaryUrl(
                $image, Carbon::now()->addMinutes(2)
            );
        };

        $images = Storage::disk('s3')->allFiles($directoryname);

        $ims = array_map($function, $images);

        //  print_r($ims); die;

        $zip = new ZipArchive;

        $fileName = $dc_id . '.zip';
        $s3 = Storage::disk('s3');
        $client = $s3->getDriver()->getAdapter()->getClient();
        // $filepath = env('AWS_SERVER') . '/parts/' . $id . '/*';
        if ($zip->open(public_path($fileName), ZipArchive::CREATE) === true) {
            $organizationkey = Session::get('organization_key');
            foreach ($images as $image) {

                $ims = explode("/", $image);

                $imagename = end($ims);

                $filepath = env('AWS_SERVER') . '/' . $organizationkey . '/parts/' . $file->id . '/' . $imagename;

                //$zip->addFromString($imagename, file_get_contents("s3://".$filepath));
                //  $zip->addFromString(Str::slug($imagename), Storage::disk('s3')->get($filepath));

                //$zip->addFile(Storage::disk('s3')->get($filepath), 200);


                if (Storage::disk('s3')->exists($filepath)) {
                    $fileContents = Storage::disk('s3')->get($filepath);
                    $zip->addFromString($imagename, $fileContents);
                } else {
                    // throw new Exception("File not found at path: " . $filepath);
                }
            }
            /* foreach ($objects as $object) {
                // $contents = file_get_contents("s3://{$bucket}/{$object}");
                 $zip->addEmptyDir($object);
             }*/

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


            /* foreach ($ims as $key => $value) {
                 //echo $value;
                 $relativeNameInZipFile = basename($value);
                 $zip->addFile($value,$relativeNameInZipFile);
             }

             $zip->close();*/
        }


        if (file_exists($fileName)) {


            return response()->download(public_path($fileName));

            // \File::delete(public_path($fileName));
            //  unlink(public_path($fileName));

        }

        return ['status' => 'file does not exist'];

        /*

            $s3 = Storage::disk('s3');
            $client = $s3->getDriver()->getAdapter()->getClient();
            $client->registerStreamWrapper();
            $expiry = "+10 minutes";

            // Create a new zipstream object
            $zip = new ZipStream::make(public_path('test.zip'));
            foreach($allfiles as $file)
            {
                //$filename = $file->original_filename;
                $filepath = env('AWS_SERVER') . '/parts/' . $id . '/' . $file;
                // We need to use a command to get a request for the S3 object
                //  and then we can get the presigned URL.
                $command = $client->getCommand('GetObject', [
                    'Bucket' => env('AWS_BUCKET'),
                    'Key' => $filepath
                ]);

                $signedUrl = $request = $client->createPresignedRequest($command, $expiry)->getUri();

                // We want to fetch the file to a file pointer so we create it here
                //  and create a curl request and store the response into the file
                //  pointer.
                // After we've fetched the file we add the file to the zip file using
                //  the file pointer and then we close the curl request and the file
                //  pointer.
                // Closing the file pointer removes the file.
                $fp = tmpfile();
                $ch = curl_init($signedUrl);
                curl_setopt($ch, CURLOPT_TIMEOUT, 120);
                curl_setopt($ch, CURLOPT_FILE, $fp);
                curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
                curl_exec($ch);
                curl_close($ch);
                $zip->addFileFromStream($filepath, $fp);
                fclose($fp);
            }

            $zip->finish();

            return response()->download(public_path('test.zip'));*/
        // return response()->download(public_path('test.zip'));
        // return Storage::disk('s3')->download();

    }

    public function PartsModelSpecsDelete(Request $request)
    {

        $name = Auth::user()->name;
        $log = $name . " Deleted Part Model options <b>$request->desc";
        \OrderLogActivity::OrderaddToLog($log, $type = 'part', '-');

        DB::table('part_catalog_description')
          ->where('id', $request->model_spec_id)
          ->delete();

        return response()->json($request);


    }

    public function GetImageProduct(Request $request)
    {
        $part_id = $request->parts_id;

        // 1. Validate part
        $file = DB::table('part_catalog_description')
                  ->select('id', 'image')
                  ->where('id', $part_id)
                  ->first();

        if ( !$file) {
            return response()->json('<p class="text-danger">Part not found.</p>');
        }

        $organizationkey = Session::get('organization_key');
        $directoryname = env('AWS_SERVER') . '/' . $organizationkey . '/parts/' . $file->id;

        $html = "";

        // 2. S3 files
        $s3Files = Storage::disk('s3')->allFiles($directoryname);
        foreach ($s3Files as $path) {
            $ext = trim(strtolower(pathinfo(parse_url($path, PHP_URL_PATH), PATHINFO_EXTENSION)));

            $tempUrl = Storage::disk('s3')->temporaryUrl($path, Carbon::now()->addMinutes(10));

            if ($ext === 'pdf') {
                $icon = asset('img/pdf.png');
                $html .= "<a href='$tempUrl' target='_blank'>
                        <img src='$icon' width='250px' height='200px' style='padding:10px' />
                      </a>";
            } else {
                $html .= "<a href='$tempUrl' target='_blank'>
                        <img src='$tempUrl' width='250px' style='padding:10px;' />
                      </a>";
            }
        }

        // 3. Manual image links from model_image_links
        $manualLinks = DB::table('model_image_links')
                         ->where('option_id', $part_id)
                         ->get();

        foreach ($manualLinks as $link) {
            $linkUrl = $link->image_url;
            $title = e($link->title);
            $ext = strtolower(pathinfo(parse_url($linkUrl, PHP_URL_PATH), PATHINFO_EXTENSION));

            if ($ext === 'pdf') {
                $icon = asset('img/pdf.png');
                $html .= "<a href='$linkUrl' target='_blank'>
                        <img src='$icon' width='250px' height='200px' style='padding:10px' title='$title' />
                      </a>";
            } else {
                $icon = asset('img/link-icon.png'); // You can change this to actual thumbnails if desired
                $html .= "<a href='$linkUrl' target='_blank'>
                        <img src='$icon' width='250px' height='200px' style='padding:10px' title='$title' />
                      </a>";
            }
        }

        return response()->json($html);
    }


    public function UploadAttachments()
    {

        $path = "/home/aconnect6/Downloads/hullplan/Hullplan/Parts/Supra/2022";
        $directories = glob($path . '/*', GLOB_ONLYDIR);
        $env = env('AWS_SERVER');
        die;
        foreach ($directories as $directory) {


            $dir_path = explode(" ", $directory);

            $files = scandir($directory);


            $dc_id = $dir_path[ 3 ];
            echo $dc_id . "<br />";
            if ($dc_id) {
                $category_desc = DB::connection('mysql_second')->table('part_catalog_description')
                                   ->select('id')
                                   ->where('dc_part_id', $dc_id)
                    //->where('user_id', Auth::id())
                                   ->first();

                $id = @$category_desc->id;

                echo $id . "<br />";
                die;
                /*  foreach ($files as $file){


                      if($file != "." && $file != ".."){

                          if($id > 0){
                              $filename = $directory.'/'.$file;
                              Storage::disk('s3')->put($env . '/parts/' . $id . '/' . $file,
                                  file_get_contents($filename));

                              $data = array(

                                  'image'            => $file,
                                  'updated_at'       => Carbon::now(),
                              );

                              DB::connection('mysql_second')->table('part_catalog_description')
                                ->where('id', $id)
                                ->update($data);


                          }
                         // echo $file."<br/>";

                      }
                  }*/


            }
        }
        die;


    }


    public function FetchChild(Request $request)
    {

        if ($request->ajax()) {

            $parent_id = $request->part_id;

            $childs = DB::table('parts_parent_childrelation')
                        ->where('parent_id', $parent_id)->pluck('child_id')->toArray();

            $parents = DB::table('parts_parent_childrelation')
                         ->where('child_id', $parent_id)->pluck('parent_id')->toArray();


            if (count($parents) == 0 && count($childs) == 0) {

                return;
            }

            $html = '<ul class="nav nav-tabs" id="myTab" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="Child-tab" data-toggle="tab" href="#home" role="tab"
                               aria-controls="home" aria-selected="true">
                               Child Parts
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="Parent-tab" data-toggle="tab" href="#schedule" role="tab"
                               aria-controls="schedule" aria-selected="false">Parent Parts</a>
                        </li>

                    </ul>
                    <div class="tab-content" id="myTabContent">';
            $childhtml = '<div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="Child-tab">';


            if (count($childs) > 0) {
                $childhtml .= '<table class="table" id="part_desc_child"><thead class="thead-dark"><tr><th></th><th></th><th></th><th></th><th>DC Part ID</th>       <th>Mfg Part#</th><th>Category</th><th>Part Description</th><th>Note</th><th>UOM</th><th>Qty</th><th>MSRP</th><th>Dealer Price</th><th></th></tr></thead><tbody>';
                foreach ($childs as $child) {

                    if ($child > 0) {
                        $row = DB::table('part_catalog_description')
                                 ->leftJoin('part_catalog_category', 'part_catalog_category.id', '=',
                                     'part_catalog_description.category_id')
                                 ->select('part_catalog_description.id', 'part_catalog_description.manufacturer_id',
                                     'part_catalog_description.dc_part_id', 'part_catalog_description.mfg_part',
                                     'part_catalog_description.part_description', 'part_catalog_description.superseded',
                                     'part_catalog_description.note', 'part_catalog_description.uom',
                                     'part_catalog_description.qty', 'part_catalog_description.msrp',
                                     'part_catalog_description.dealer_price',
                                     'part_catalog_description.image', 'part_catalog_category.category')
                                 ->where('part_catalog_description.id', $child)
                                 ->first();

                        $image = '';
                        if (@$row->image) {
                            /*return '<a id="show-image" data-item-id="' . $row->id . '" title="' . $row->part_description . '" target="_blank" href="/partfile/download/' . $row->id . '"><i class="fas fa-image"></i></a>';*/

                            $image = '<a id="show-image" data-item-id="' . $row->id . '" title="' . $row->part_description . '" style="margin: 0 auto;display: inline;cursor: pointer" ><i class="fas fa-paperclip"></i></a>';

                        }
                        $childhtml .= '<tr id="specs_' . $row->id . '" class="data-row odd"><td></td><td></td><td>' . $row->id . '</td><td>' . $image . '</td><td>' . $row->dc_part_id . '</td><td>' . $row->mfg_part . '</td><td>' . $row->category . '</td><td class=" description">' . $row->part_description . '</td><td class=" note">' . $row->note . '</td><td class=" uom">' . $row->uom . '</td><td>' . $row->qty . '</td><td class="">' . $row->msrp . '</td><td class="">' . $row->dealer_price . '</td><td></td></tr>';

                    }
                }

                $childhtml .= "</tbody></table>";
            }
            $childhtml .= "</div>";
            $parenthtml = '<div class="tab-pane fade" id="schedule" role="tabpanel" aria-labelledby="Parent-tab">';
            if (count($parents) > 0) {

                $parenthtml .= '<table class="table" id="part_desc_child"><thead class="thead-dark"><tr><th></th><th></th><th></th><th></th><th>DC Part ID</th>       <th>Mfg Part#</th><th>Category</th><th>Part Description</th><th>Note</th><th>UOM</th><th>Qty</th><th>MSRP</th><th>Dealer Price</th><th></th></tr></thead><tbody>';
                foreach ($parents as $child) {


                    $row = DB::table('part_catalog_description')
                             ->leftJoin('part_catalog_category', 'part_catalog_category.id', '=',
                                 'part_catalog_description.category_id')
                             ->select('part_catalog_description.id', 'part_catalog_description.manufacturer_id',
                                 'part_catalog_description.dc_part_id', 'part_catalog_description.mfg_part',
                                 'part_catalog_description.part_description', 'part_catalog_description.superseded',
                                 'part_catalog_description.note', 'part_catalog_description.uom',
                                 'part_catalog_description.qty', 'part_catalog_description.msrp',
                                 'part_catalog_description.dealer_price', 'part_catalog_description.image',
                                 'part_catalog_category.category')
                             ->where('part_catalog_description.id', $child)
                             ->first();


                    $image = '';
                    if (@$row->image) {
                        /*return '<a id="show-image" data-item-id="' . $row->id . '" title="' . $row->part_description . '" target="_blank" href="/partfile/download/' . $row->id . '"><i class="fas fa-image"></i></a>';*/

                        $image = '<a id="show-image" data-item-id="' . $row->id . '" title="' . $row->part_description . '" style="margin: 0 auto;display: inline;cursor: pointer" ><i class="fas fa-paperclip"></i></a>';

                    }
                    $parenthtml .= '<tr id="specs_' . $row->id . '" class="data-row"><td></td><td></td><td>' . $row->id . '</td><td>' . $image . '</td><td>' . $row->dc_part_id . '</td><td>' . $row->mfg_part . '</td><td>' . $row->category . '</td><td class=" description">' . $row->part_description . '</td><td class=" note">' . $row->note . '</td><td class=" uom">' . $row->uom . '</td><td>' . $row->qty . '</td><td class="">' . $row->msrp . '</td><td class="">' . $row->dealer_price . '</td><td></td></tr>';

                }

                $parenthtml .= "</tbody></table>";
            }
            $parenthtml .= "</div>";

            $html .= $childhtml;
            $html .= $parenthtml;

            return $html;
            die;

        }

    }

    public function GetAttachmentsModelsCategory(Request $request)
    {
        if ($request->ajax()) {
            $organizationkey = Session::get('organization_key');
            $env = env('AWS_SERVER') . '/' . $organizationkey;

            // Uploaded images
            $images = DB::table('part_catalog_images')
                        ->where('option_id', $request->model_spec_id)
                        ->where('is_child', $request->is_child)
                        ->get()
                        ->map(function ($img) use ($env) {
                            $imagePath = $env . '/parts/' . $img->option_id . '/' . $img->filename;
                            $imageUrl = Storage::disk('s3')->temporaryUrl($imagePath, Carbon::now()->addMinutes(10));

                            return (object)[
                                'id'         => $img->id,
                                'filename'   => $img->filename,
                                'image_url'  => $imageUrl,
                                'thumbnail'  => $imageUrl, // 👈 same as full image
                                'source'     => 'upload',
                                'created_by' => $img->created_by ?? 'System',
                                'created_at' => Carbon::parse($img->created_at)->format('Y-m-d H:i:s'),
                            ];
                        });


            // Manual links
            $defaultIcon = asset('img/link-icon.png'); // Use your actual icon path

            $links = DB::table('model_image_links')
                       ->where('option_id', $request->model_spec_id)
                       ->get()
                       ->map(function ($link) use ($defaultIcon) {
                           return (object)[
                               'id'         => $link->id,
                               'filename'   => $link->title,
                               'image_url'  => $link->image_url,
                               'thumbnail'  => $defaultIcon, // 👈 default preview image
                               'source'     => 'manual',
                               'created_by' => 'Manual Entry',
                               'created_at' => Carbon::parse($link->created_at)->format('Y-m-d H:i:s'),
                           ];
                       });


            $all = $images->concat($links)->values();

            return response()->json(['optionimages' => $all]);
        }
    }


    public function DeleteModelsAttachment(Request $request)
    {
        if ($request->ajax()) {

            $input = $request->all();
            $boatimages = DB::table('part_catalog_images')
                            ->where('id', $input[ 'attachment_id' ])
                            ->where('is_child', $request->is_child)
                            ->first();

            $filename = $boatimages->filename;

            DB::table('part_catalog_images')
              ->where('id', $input[ 'attachment_id' ])
              ->where('is_child', $request->is_child)
              ->delete();

            $organizationkey = Session::get('organization_key');
            Storage::disk('s3')->delete(env('AWS_SERVER') . '/' . $organizationkey . '/parts/' . $boatimages->option_id . '/' . $filename);


            $name = Auth::user()->name;
            $log = $name . " Removed Image in Models  : " . $boatimages->option_id . " Image Name :  " . $filename;
            \LogActivity::addToLog($log, $type = 'part');

        }


    }

    public function GetAttachmentsImages(Request $request)
    {

        if ($request->ajax()) {
            $input = $request->all();

            $images = DB::table('part_catalog_images')
                        ->where('id', $request->model_attachment_id)
                        ->where('is_child', $request->is_child)
                        ->get()->first();
            $organizationkey = Session::get('organization_key');
            $env = env('AWS_SERVER') . '/' . $organizationkey;

            if ($request->is_child == "Y") {

                $imagepath = $env . '/' . 'parts/' . $images->option_id . '/' . $images->filename;
                $bucketimage = Storage::disk('s3')->temporaryUrl(
                    $imagepath, Carbon::now()->addMinutes(2)
                );

                return $bucketimage;

            } else {

                $imagepath = $env . '/' . 'parts/' . $images->option_id . '/' . $images->filename;
                $bucketimage = Storage::disk('s3')->temporaryUrl(
                    $imagepath, Carbon::now()->addMinutes(2)
                );

                return $bucketimage;

            }


        }
    }


    public function UpdatePartsImageTable(Request $request)
    {

        $allparts = DB::table('part_catalog_description')->select('id')->orderBy('id', 'asc')->get()->toArray();
        $organizationkey = Session::get('organization_key');
        foreach ($allparts as $parts) {

            $directoryname = env('AWS_SERVER') . '/' . $organizationkey . '/parts/' . $parts->id;
            $images = Storage::disk('s3')->allFiles($directoryname);

            if (count($images) > 0) {

                foreach ($images as $image) {

                    $alimage = explode("/", $image);
                    $image_name = end($alimage);
                    echo $image_name . "<br />";
                    $data = array(
                        'option_id'         => $parts->id,
                        'created_by'        => Auth::id(),
                        'original_filename' => $image_name,
                        'filename'          => $image_name,
                        'is_child'          => 'N',
                        'created_at'        => Carbon::now(),
                        'updated_at'        => Carbon::now(),
                    );

                    $db = DB::table('part_catalog_images')->insertGetId($data);
                }
            }


        }
    }


    public function UpdatePartsView(Request $request)
    {

        if ($request->ajax()) {
            $input = $request->all();

            $part_id = $input[ 'part_id' ];
            $show = $input[ 'show' ];

            $view = "Show";
            if ($show == 0) {
                $view = "Hide";
            }


            $data = array(
                'view'       => $show,
                'updated_at' => Carbon::now(),
            );
            DB::table('part_catalog_description')
              ->where('id', $part_id)
              ->update($data);
            $name = Auth::user()->name;
            $log = $name . " Updated Part ID  : " . @$part_id . " Set TO  :  " . $view;
            \LogActivity::addToLog($log, $type = 'part');

            return response()->json($request);
        }


    }


    public function UpdatePartsBackOrder(Request $request)
    {

        if ($request->ajax()) {
            $input = $request->all();

            $part_id = $input[ 'part_id' ];
            $show = $input[ 'show' ];

            $view = "Yes";
            if ($show == 0) {
                $view = "No";
            }


            $data = array(
                'back_ordered' => $view,
                'updated_at'   => Carbon::now(),
            );
            DB::table('part_catalog_description')
              ->where('id', $part_id)
              ->update($data);
            $name = Auth::user()->name;
            $log = $name . " Updated Part ID  : " . @$part_id . " Backorder Set TO  :  " . $view;
            \LogActivity::addToLog($log, $type = 'part');

            return response()->json($request);
        }


    }


    public function PartsModelSpecsMapout(Request $request)
    {

        if ($request->ajax()) {
            $input = $request->all();


            $part_id = @$input[ 'partid' ];
            $manufacturer_id = isset($input[ 'manufacturer_id' ]) ? (int)$input[ 'manufacturer_id' ] : 0;
            $year_id = isset($input[ 'year_id' ]) ? (int)$input[ 'year_id' ] : 0;
            $model_id = isset($input[ 'model_id' ]) ? (int)$input[ 'model_id' ] : 0;
            $cat_id = isset($input[ 'cat_id' ]) ? (int)$input[ 'cat_id' ] : 0;


            $part_relations = [
                'manufacture_id' => $manufacturer_id,
                'year_id'        => $year_id,
                'model_id'       => $model_id,
                'category_id'    => $cat_id,
                'part_desc_id'   => $part_id,
                'created_at'     => date('Y-m-d H:i:s'),
                'updated_at'     => date('Y-m-d H:i:s'),
            ];

            $part_rel = DB::table('part_manu_year_cat_desc_relation')->insertOrIgnore($part_relations);

            $partrelation = DB::getPdo()->lastInsertId();
            if ($partrelation > 0) {

                return response()->json(1);
            } else {

                return response()->json(0);
            }


        }


    }

    public function updateQty(Request $request)
    {
        $request->validate([
            'id'    => 'required|integer|exists:part_catalog_description,id',
            'field' => 'required|string|in:qty,location,shelf_location',
            'value' => 'nullable|string|max:255'
        ]);

        $partId = $request->id;
        $field = $request->field;
        $value = $request->value;

        $txt = "";
        // Cast value to integer if updating quantity
        if ($field === 'qty') {
            $request->validate([
                'value' => 'required|numeric|min:0'
            ]);
            $value = (int)$value;
            $txt = "Quantity";
        }
        if ($field === 'location') {
            $txt = "Location";
        }
        if ($field === 'shelf_location') {
            $txt = "Shelf Location";
        }

        DB::table('part_catalog_description')
          ->where('id', $partId)
          ->update([
              $field       => $value,
              'updated_at' => Carbon::now(),
          ]);

        return response()->json(['message' => $txt . ' updated successfully']);
    }

    public function getUniqueLocations()
    {
        $locations = DB::table('part_catalog_description')
                       ->select('location')
                       ->whereNotNull('location')
                       ->distinct()
                       ->pluck('location');

        $shelf_locations = DB::table('part_catalog_description')
                             ->select('shelf_location')
                             ->whereNotNull('shelf_location')
                             ->distinct()
                             ->pluck('shelf_location');

        return response()->json([
            'locations'       => $locations,
            'shelf_locations' => $shelf_locations
        ]);
    }

    public function uploadImagesModelOptions(Request $request)
    {

        $request->validate([
            'file'      => 'required|file|mimes:jpg,jpeg,png,gif,pdf|max:5120',
            'option_id' => 'required|integer'
        ]);

        $file = $request->file('file');
        $optionId = $request->input('option_id');
        $id = Auth::id();
        $filename = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $extension = $file->getClientOriginalExtension();
        $storedName = $filename . '-' . time() . '.' . $extension;
        $organizationkey = Session::get('organization_key');
        $env = env('AWS_SERVER') . '/' . $organizationkey;
        $path = $env . '/parts/' . $optionId . '/' . $storedName;
        Storage::disk('s3')->put($path, file_get_contents($file));

        $insertId = DB::table('part_catalog_images')->insertGetId([
            'option_id'         => $optionId,
            'created_by'        => $id,
            'original_filename' => $file->getClientOriginalName(),
            'filename'          => $storedName,
            'is_child'          => 'N',
            'created_at'        => now(),
            'updated_at'        => now(),
        ]);

        return response()->json([
            'id'           => $insertId,
            'created_by'   => $id,
            'created_from' => now()->toDateTimeString(),
            'filename'     => $storedName,
        ]);
    }


    public function insertImageLink(Request $request)
    {
        $request->validate([
            'model_spec_id' => 'required|integer',
            'title'         => 'required|string|max:255',
            'image_url'     => 'required|url'
        ]);

        \DB::table('model_image_links')->insert([
            'option_id'  => $request->model_spec_id,
            'title'      => $request->title,
            'image_url'  => $request->image_url,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json(['success' => true]);
    }

    public function deleteImageLink(Request $request)
    {
        $request->validate([
            'id' => 'required|integer|exists:model_image_links,id'
        ]);

        DB::table('model_image_links')->where('id', $request->id)->delete();

        return response()->json(['success' => true]);
    }


    public function oneTimeImageUploadFromExcel()
    {
        $filePath = storage_path('app/public/plumboss_images.xlsx'); // upload here
        $spreadsheet = IOFactory::load($filePath);
        $rows = $spreadsheet->getActiveSheet()->toArray();

        $organizationkey = session('organization_key', 'default_org');
        $envPathPrefix = env('AWS_SERVER') . '/' . $organizationkey;
        $userId = 1; // or Auth::id() if running in logged-in context

        $inserted = 0;
        $skipped = 0;

        foreach ($rows as $index => $row) {
            if ($index === 0) {
                continue;
            } // skip header if needed

            $mfg_part = trim($row[ 0 ] ?? '');
            $imageUrls = array_map('trim', explode(',', $row[ 1 ] ?? ''));

            if (empty($mfg_part) || empty($imageUrls)) {
                $skipped++;
                continue;
            }

            $option = DB::table('part_catalog_description')->where('mfg_part', $mfg_part)->first();

            if ( !$option) {
                echo "⏩ No match found for: $mfg_part<br>";
                $skipped++;
                continue;
            }

            $optionId = $option->id;

            foreach ($imageUrls as $imageUrl) {
                try {
                    $imageData = @file_get_contents($imageUrl);
                    if ( !$imageData) {
                        echo "❌ Failed to download: $imageUrl<br>";
                        continue;
                    }

                    $ext = pathinfo(parse_url($imageUrl, PHP_URL_PATH), PATHINFO_EXTENSION);
                    $filename = pathinfo($imageUrl, PATHINFO_FILENAME);
                    $storedName = $filename . '-' . time() . '.' . $ext;
                    $s3Path = "$envPathPrefix/parts/$optionId/$storedName";

                    Storage::disk('s3')->put($s3Path, $imageData);

                    DB::table('part_catalog_images')->insert([
                        'option_id'         => $optionId,
                        'created_by'        => $userId,
                        'original_filename' => $filename . '.' . $ext,
                        'filename'          => $storedName,
                        'is_child'          => 'N',
                        'created_at'        => now(),
                        'updated_at'        => now(),
                    ]);

                    echo "✅ Uploaded & Saved: $mfg_part → $storedName<br>";
                    $inserted++;
                } catch (\Exception $e) {
                    echo "⚠️ Error: " . $e->getMessage() . "<br>";
                }
            }
        }

        echo "<hr><strong>✅ Done</strong><br>Inserted: $inserted<br>Skipped: $skipped<br>";
    }


}
