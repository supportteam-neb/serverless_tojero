<?php

namespace App\Http\Controllers;

use App\Models\Freight;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class FreightController extends Controller
{



    public function __construct()
    {

        $this->middleware('permission:freights', ['only' => ['index','create','store','edit','update','destroy']]);

    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $freight = Freight::all();

        return view('freight.index', compact('freight'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $data = array();

        return view('freight.create', compact('data'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'name' => 'required',
            'url'  => 'required',

        ]);
        $input = $request->all();
        $input[ 'user_id' ] = Auth::id();

        Freight::create($input);

        if ($request->redirect == 'on') {
            return redirect()->route('freight.index')->with('success', 'Freight Created successfully.');
        } elseif ($request->redirect == 'off') {
            return redirect()->route('freight.create')->with('success', 'Freight Created successfully.');
        }
    }

    /**
     * Display the specified resource.
     *
     * @param \App\Models\Freight $freight
     * @return \Illuminate\Http\Response
     */
    public function show(Freight $freight)
    {

    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param \App\Models\Freight $freight
     * @return \Illuminate\Http\Response
     */
    public function edit(Freight $freight)
    {


        return view('freight.edit', ['freight' => $freight]);

    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Freight      $freight
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Freight $freight)
    {

        $freight->update($request->all());

        if ($request->redirect == 'on') {
            return redirect()->route('freight.index')->with('success', 'Freight Updated successfully.');
        } elseif ($request->redirect == 'off') {
            return redirect('/freight/' . $freight->id . '/edit')->with('success', 'Freight Updated successfully.');
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param \App\Models\Freight $freight
     * @return \Illuminate\Http\Response
     */
    public function destroy(Freight $freight)
    {

        $freight_name = $freight->url;

        $freightcount = DB::table('boat_order_schedule')
                          ->select('id')
                          ->where('freight_service', $freight_name)
                          ->get()->toArray();

        if (count($freightcount) > 0) {

            return redirect()->route('freight.index')
                             ->with('error', 'Freight Cannot be Deleted.');
        } else {
            Freight::find($freight->id)->delete();


            return redirect()->route('freight.index')
                             ->with('success', 'Freight Deleted successfully.');
        }
    }
}
