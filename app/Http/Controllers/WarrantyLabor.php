<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\Facades\DataTables;

class WarrantyLabor extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $manufacturer = DB::table('boat_modules')->select('id', 'name')->get();


        return view('warrantylabor.index', compact('manufacturer'));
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

    public function fetchWarrantyGroup(Request $request)
    {


        $data[ 'modelsoptions' ] = DB::table('warranty_labor_group')
                                     ->where('mfg', $request->manufacture_id)
                                     ->get();


        return response()->json($data);
    }

    public function WarrantyGroupEdit(Request $request)
    {


        if ($request->ajax()) {


            $model_options = DB::table('warranty_labor_group')
                               ->where('id', $request->model_option_id)
                               ->get();


            $editdesc = $request->desc == $model_options[ 0 ]->group ? "" : " <br />Changed Name From <b>" . $model_options[ 0 ]->group . " To " . $request->desc . "</b>";


            $name = Auth::user()->name;
            $log = $name . " Updated Group  $editdesc";


            \OrderLogActivity::OrderaddToLog($log, $type = 'warranty', '-');


            $data = array(
                'group'      => $request->desc,
                'updated_at' => Carbon::now(),
            );
            DB::table('warranty_labor_group')
              ->where('id', $request->model_option_id)
              ->update($data);

            return response()->json($request);
        }
    }

    public function WarrantyNewLabor(Request $request)
    {

        if ($request->ajax()) {
            $input = $request->all();
            $model_id = $input[ 'model_id' ];
            $name = $input[ 'name' ];


            $values = array(
                'mfg'        => $model_id,
                'group'      => $name,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            );

            $model_options_id = DB::table('warranty_labor_group')->insertOrIgnore($values);


            $model_options_id = DB::getPdo()->lastInsertId();

            if ($model_options_id == 0) {

                $toappend = 1;

                return response()->json($toappend);
            }

            $uname = Auth::user()->name;
            $log = $name . " Added new Warranty Group " . $uname;
            \OrderLogActivity::OrderaddToLog($log, $type = 'warranty', '-');


            $toappend = '<tr class="data-row" id="specs_' . $model_options_id . '"><td>' . $model_options_id . '</td><td class="align-middle description">' . $request->name . '</td><td class="align-middle" style="text-align: center;"><a  id="edit-item" data-item-id="' . $model_options_id . '" style="margin: 0 auto;display: inline;cursor: pointer;color: #1a4d80;" title="Edit"><i class="fas fa-edit"></i></a>&nbsp;&nbsp;&nbsp;<a id="delete-item" data-item-id="' . $model_options_id . '" style="margin: 0 auto;display: inline;color:red;cursor: pointer;" title="Delete" ><i class="fas fa-trash"></i></a></td></tr>';


            return response()->json($toappend);

        }

    }


    public function WarrantyGroupDelete(Request $request)
    {

        if ($request->ajax()) {

            $name = Auth::user()->name;
            $log = $name . " Deleted Group <b>$request->desc</b>";
            \OrderLogActivity::OrderaddToLog($log, $type = 'warranty', '-');

            DB::table('warranty_labor_group')
              ->where('id', $request->model_option_id)
              ->where('mfg', $request->model_id)
              ->delete();

            return response()->json($request);
        }
    }

    public function UpdateLaborOptions()
    {
        $manufacturer = DB::table('boat_modules')->select('id', 'name')->get();

        return view('warrantylabor.updatelaboroptions', ['data' => $manufacturer]);

    }

    public function FetchWarrantGroups(Request $request)
    {
        $data = DB::table('warranty_labor_group')
                  ->where("mfg", $request->manufacturer_id)
                  ->orderBy('group', 'ASC')
                  ->get(["group", "id"]);

        return response()->json($data);
    }


    public function WarrantyLaborSearch(Request $request)
    {
        if ($request->ajax()) {

            $manufacture_id = $request->manufacture_id;
            $group_id = $request->group_id;

            $data = DB::table('warranty_labor_option')
                      ->leftJoin('warranty_labor_group', 'warranty_labor_group.id', '=', 'warranty_labor_option.group')
                      ->select(
                          'warranty_labor_option.*',
                          'warranty_labor_group.group as group_name'
                      )
                      ->where('warranty_labor_option.mfg', $manufacture_id);

            if (!empty($group_id) && $group_id !== 'all') {
                $data->where('warranty_labor_option.group', $group_id);
            }

            return Datatables::of($data)
                             ->addIndexColumn()
                             ->setRowId(function ($row) {
                                 return "specs_" . $row->id;
                             })
                             ->filter(function ($query) use ($request) {
                                 if (!empty($request->get('search'))) {
                                     $search = $request->get('search');
                                     $query->where(function ($q) use ($search) {
                                         $q->orWhere('warranty_labor_option.labor_item', 'like', "%{$search}%")
                                           ->orWhere('warranty_labor_option.hours', 'like', "%{$search}%");
                                     });
                                 }
                             })
                             ->addColumn('action', function ($row) {
                                 $btn  = '<a id="edit-item" data-item-id="' . $row->id . '" style="margin: 0 auto;display: inline;cursor: pointer;color: #1a4d80;" title="Edit"><i class="fas fa-edit"></i></a>';
                                 $btn .= '&nbsp;<i title="Delete" data-item-id="' . $row->id . '" style="color: red;" class="fas fa-trash act-last" type="submit" value="Delete" id="delete-item"></i>';
                                 return $btn;
                             })
                             ->rawColumns(['action', 'id'])
                             ->make(true);
        }
    }


    public function WarrantyLaborOptions(Request $request)
    {
        if ($request->ajax()) {

            $newparts = $request->all();

            $laboritem = $newparts[ 'laboritem' ];
            $hours = $newparts[ 'hours' ];
            $flatfee = $newparts[ 'flatfee' ];
            $manufacturer_id = $newparts[ 'manufacturer_id' ];
            $group_id = $newparts[ 'group_id' ];


            $part_array = [
                'mfg'        => $manufacturer_id,
                'group'      => $group_id,
                'labor_item' => addslashes($laboritem),
                'hours'      => $hours,
                'flatfee'    => $flatfee,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ];

            $part_insert = DB::table('warranty_labor_option')->insertOrIgnore($part_array);

            $part_desc_id = DB::getPdo()->lastInsertId();

            $datanew = DB::table('warranty_labor_option')
                         ->join('warranty_labor_group', 'warranty_labor_option.group', '=', 'warranty_labor_group.id')
                         ->where('warranty_labor_option.id', $part_desc_id)
                         ->select(
                             'warranty_labor_option.*',
                             'warranty_labor_group.group as group_name'
                         )
                         ->first();
            if ($part_desc_id > 0) {

                $toappend = '<tr id="specs_' . $part_desc_id . '" class="data-row">
<td>' . $part_desc_id . '</td>
<td class=" labor_item">' . $datanew->group_name . '</td>
<td class=" labor_item">' . $laboritem . '</td>
<td class=" hours">' . $hours . '</td>
<td class=" flatfee">' . $flatfee . '</td>
<td><a id="edit-item" data-item-id="' . $part_desc_id . '" style="margin: 0 auto;display: inline;cursor: pointer;color: #1a4d80;" title="Edit"><i class="fas fa-edit"></i></a>&nbsp;<i title="Delete" data-item-id="' . $part_desc_id . '" style="color: red;" class="fas fa-trash act-last" type="submit" value="Delete" id="delete-item"></i>
</td></tr>';

                return response()->json($toappend);
            }

        }

    }

    public function WarrantyLaborOptionEdit(Request $request)
    {

        if ($request->ajax()) {
            $input = $request->all();


            $labor_item = $input[ 'modal-input-desc' ];

            $flatfee = $input[ 'modal-input-msrp' ];
            $hours = $input[ 'modal-input-dealer_price' ];
            $part_option_id = $input[ 'modal-input-spec-id' ];

            $model_specs = DB::table('warranty_labor_option')
                             ->where('id', $part_option_id)
                             ->get();


            $name = Auth::user()->name;

            $data = array(
                'labor_item' => $labor_item,
                'hours'      => $hours,
                'flatfee'    => $flatfee,
                'updated_at' => Carbon::now(),
            );

            DB::table('warranty_labor_option')
              ->where('id', $part_option_id)
              ->update($data);


            $editdesc = $labor_item == $model_specs[ 0 ]->labor_item ? "" : " <br />Changed Labor Item From <b>" . $model_specs[ 0 ]->labor_item . " To " . $labor_item . "</b>";


            $editmsrp = $flatfee == $model_specs[ 0 ]->flatfee ? "" : " <br />Changed Flat Fee From <b>" . $model_specs[ 0 ]->flatfee . " To " . $flatfee . "</b>";

            $editdealer_price = $hours == $model_specs[ 0 ]->hours ? "" : " <br />Changed Hours From <b>" . $model_specs[ 0 ]->hours . " To " . $hours . "</b>";


            $name = Auth::user()->name;
            $log = $name . " Updated Labor Item options  $editdesc   $editmsrp $editdealer_price";
            \OrderLogActivity::OrderaddToLog($log, $type = 'warranty', '-');

            $datanew = DB::table('warranty_labor_option')
                      ->join('warranty_labor_group', 'warranty_labor_option.group', '=', 'warranty_labor_group.id')
                      ->where('warranty_labor_option.id', $part_option_id)
                      ->select(
                          'warranty_labor_option.*',
                          'warranty_labor_group.group as group_name'
                      )
                      ->first();


            $toappend ='<td>' . $part_option_id . '</td>
<td class=" labor_item">' . $datanew->group_name . '</td>
<td class=" labor_item">' . $labor_item . '</td>
<td class=" hours">' . $hours . '</td>
<td class=" flatfee">' . $flatfee . '</td>

<td><a id="edit-item" data-item-id="' . $part_option_id . '" style="margin: 0 auto;display: inline;cursor: pointer;color: #1a4d80;" title="Edit"><i class="fas fa-edit"></i></a>&nbsp;<i title="Delete" data-item-id="' . $part_option_id . '" style="color: red;" class="fas fa-trash act-last" type="submit" value="Delete" id="delete-item"></i></td>';

            return response()->json($toappend);

        }


    }

    public function WarrantyLaborOptionDelete(Request $request)
    {

        $name = Auth::user()->name;
        $log = $name . " Deleted Labor options <b>$request->desc";
        \OrderLogActivity::OrderaddToLog($log, $type = 'warranty', '-');

        DB::table('warranty_labor_option')
          ->where('id', $request->model_spec_id)
          ->delete();

        return response()->json($request);


    }
}
