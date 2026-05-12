<?php

namespace App\Http\Controllers\Parts;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Support\Facades\Session;

class PartYearsController extends Controller
{


    function __construct()
    {
        $this->middleware('permission:manufacturer-list', ['only' => ['index','store']]);
        $this->middleware('permission:manufacturer-create', ['only' => ['create','store']]);
        $this->middleware('permission:admin-dashboard', ['only' => ['edit','update']]);
        $this->middleware('permission:manufacturer-delete', ['only' => ['destroy']]);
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
        if(@$tiers->parts_management == "No")
        {
            abort(503, 'User does not have the right permissions.');

        }
        $data = DB::table('part_manufacturer')->select('id', 'name')->orderBy('id', 'desc')->get();

        return view('parts.years.index',compact('data'));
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
        if(@$tiers->parts_management == "No")
        {
            abort(503, 'User does not have the right permissions.');

        }
        $data = DB::table('part_manufacturer')->select('id', 'name')->orderBy('id', 'desc')->get();
        return view('parts.years.create',compact('data'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {

        $input = $request->all();
        $years = $input['addmore'];


        if(is_array($years)){

            $insertyear = array();
            foreach ($years as $year) {

                $db = [

                    'year'  => $year,
                    'manufacture_id' => $input['manufacturer'],
                    'created_at'   => date('Y-m-d H:i:s'),
                    'updated_at'   => date('Y-m-d H:i:s'),
                ];
                $insert = DB::table('part_years')->insertOrIgnore($db);
                if($insert == 0){

                    return redirect()->route('partyears.index')
                                     ->with('success', 'Part Year Already Exists.');
                }
                $manufacturername = DB::table('part_manufacturer')
                                      ->where('id', $input['manufacturer'])
                                      ->first()
                    ->name;

                $name = Auth::user()->name;
                $log = $name . " added new Year <b>" . $year ."</b> To Part <b>".$manufacturername.'</b>';
                \OrderLogActivity::OrderaddToLog($log, $type = 'part', '-');
            }
        }

        if ($input[ 'redirect' ] == 'on') {
            return redirect()->route('partyears.index')
                             ->with('success', 'Part Years Created successfully.');
        } elseif ($input[ 'redirect' ] == 'off') {
            return redirect()->route('partyears.create')->with('success', 'Part Years Created successfully.');
        }

        return redirect()->route('partyears.index')
                         ->with('success', 'Part Years Created successfully.');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
    public function fetchYears(Request $request){


        $data['years'] =DB::table('part_years')->where("manufacture_id",$request->boat_id)->get(["year", "id"]);
        return response()->json($data);

    }

    public function PartYearsDelete(Request $request)
    {

        if ($request->ajax()) {
            $name = Auth::user()->name;
            $log = $name . " Deleted Part Year <b>$request->year</b> From Manufacturer <b>" . $request->manufacture_name.'</b>';
            \OrderLogActivity::OrderaddToLog($log, $type = 'part', '-');

            DB::table('part_years')
              ->where('id', $request->year_id)
              ->delete();


            return response()->json($request);
        }
    }

    public function PartYearsEdit(Request $request)
    {


        if ($request->ajax()) {


            $model_options = DB::table('part_years')
                               ->where('id', $request->year_id)
                               ->get();


            $editdesc = $request->desc == $model_options[ 0 ]->year ? "" : " <br />Changed Year From <b>" . $model_options[ 0 ]->year . " To " . $request->desc . "</b>";


            $name = Auth::user()->name;
            $log = $name . " Updated Year <br /> From  <b>" . $model_options[ 0 ]->year . "</b> to Boat  : <b>$request->desc</b> $editdesc";


            \OrderLogActivity::OrderaddToLog($log, $type = 'part', '-');


            $data = array(
                'year'       => $request->desc,
                'updated_at' => Carbon::now(),
            );
            DB::table('part_years')
              ->where('id', $request->year_id)
              ->update($data);

            return response()->json($request);
        }
    }
}
