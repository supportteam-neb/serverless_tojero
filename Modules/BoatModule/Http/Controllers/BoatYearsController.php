<?php

namespace Modules\BoatModule\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Spatie\Permission\Models\Role;
use Modules\BoatModule\Entities\BoatModule;
use Modules\BoatModule\Entities\BoatYears;


class BoatYearsController extends Controller
{

    function __construct()
    {
        $this->middleware('permission:boat-list|boat-create|boat-edit|boat-delete', ['only' => ['index', 'store']]);
        $this->middleware('permission:boat-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:boat-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:boat-delete', ['only' => ['destroy']]);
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
//print_r($data); die;
        return view('boatmodule::boatyears.index', compact('data', 'product_name'));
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
        return view('boatmodule::boatyears.create', compact('data','product_name'));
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
        $years = $input[ 'addmore' ];

        if (is_array($years)) {

            $insertyear = array();
            foreach ($years as $year) {
                $insertyear[ 'year' ] = $year;
                $insertyear[ 'boat_id' ] = $input[ 'boats' ];

                $year_check = DB::table('boat_years')->select('id')->where('boat_id',
                    $insertyear[ 'boat_id' ])->where('year', $insertyear[ 'year' ])->first();

                if (@$year_check->id != "") {

                    return redirect()->route('productyears.create')
                                     ->with('success', 'Boat Year Exist');

                }
                $product_name = $this->getproductname();
                $boats = BoatYears::create($insertyear);
                $boatname = BoatModule::find($input[ 'boats' ]);
                $name = Auth::user()->name;
                $log = $name . " added new $product_name Year <b>" . $year . "</b> To Boat <b>" . $boatname->name.'</b>';
                \LogActivity::addToLog($log, $type = 'boat');
            }
        }

        return redirect()->route('productyears.index')
                         ->with('success', $product_name.' Years created successfully.');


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

    /**
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function fetchYears(Request $request)
    {
        $data[ 'years' ] = BoatYears::where("boat_id", $request->boat_id)->orderBy('year', 'DESC')->get([
            "year",
            'year_visible',
            "id",
            'price_list'
        ]);

        return response()->json($data);
    }

    /**
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getYears(Request $request)
    {
        $data[ 'years' ] = BoatYears::where("boat_id", $request->boat_id)->get([
            "year",
            'year_visible',
            "id",
            "price_list"
        ]);

        return response()->json($data);
    }

    /**
     * @param Request $request
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View
     */
    public function boatListYears(Request $request)
    {
        $user = Auth::user();
        if ($user->hasPermissionTo('boat-list-years')) {


            if (Auth::user()->hasRole('SuperAdmin') || Auth::user()->hasRole('master')) {
                $data = DB::table('boat_modules')->select('id', 'name')->get()->toArray();
            }else{

                $authuser = Auth::user();
                $adminboats = $authuser->boats;
                $admindata = json_decode($adminboats, true) ?? []; // Decode JSON (or set empty array)

                $data = DB::table('boat_modules')->select('id', 'name')->wherein('id', $admindata)->get()->toArray();
               // $data = BoatModule::wherein('id', $admindata)->get(["name", "id"]);
            }
            $product_name = $this->getproductname();
            return view('boatmodule::boatyears.boat-list-years', compact('data','product_name'));
        } else {
            abort(403, 'User does not have the right permissions.');
        }

    }

    /**
     * * To Update year visible
     *
     * @param Request $request
     * @return int|void
     */
    public function boatYearVisible(Request $request)
    {
        $user = Auth::user();
        if ($user->hasPermissionTo('boat-list-years')) {
            $db = DB::table('boat_years')->select('year_visible')
                    ->where('id', $request->id)->first();
            if ($db->year_visible == 1) {
                $update = DB::table('boat_years')->where('id', $request->id)->update(['year_visible' => 0]);
            } else {
                $update = DB::table('boat_years')->where('id', $request->id)->update(['year_visible' => 1]);
            }

            return $update;
        } else {
            abort(403, 'User does not have the right permissions.');
        }
    }

    /**
     * To Update price_list
     *
     * @param Request $request
     * @return void
     */
    public function boatYearPrice(Request $request)
    {
        $user = Auth::user();
        if ($user->hasPermissionTo('boat-list-years')) {
            $db = DB::table('boat_years')->select('price_list')
                    ->where('id', $request->id)->first();
            if ($db->price_list == 1) {
                $update = DB::table('boat_years')->where('id', $request->id)->update(['price_list' => 0]);
            } else {
                $update = DB::table('boat_years')->where('id', $request->id)->update(['price_list' => 1]);
            }

            return $update;
        } else {
            abort(403, 'User does not have the right permissions.');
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
