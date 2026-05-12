<?php

namespace App\Http\Controllers;

use App\Models\ColorCode;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Response;

class ColorCodeController extends Controller
{

    public function __construct()
    {
        $this->middleware('permission:admin-dashboard', ['only' => ['index', 'create', 'edit', 'update', 'destroy','store']]);
        $this->middleware('permission:admin-color-code', ['only' => ['index', 'create', 'edit', 'update', 'destroy','store']]);
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data = ColorCode::orderBy('id', 'desc')->paginate(100);

        return view('colorcode.index',compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('colorcode.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'name' => 'required',
            'code' => 'required',
        ]);
        $input = $request->all();

        $boats = ColorCode::create($input);

        $name = Auth::user()->name;
        $log = $name . " added new Color Code for  " . $request->input('name') . ", Code: " . $request->input('code');
        \LogActivity::addToLog($log, $type = 'boat');

        if ($input[ 'redirect' ] == 'on') {
            return redirect()->route('colorcode.index')
                             ->with('success', 'Color Code Created successfully.');
        } elseif ($input[ 'redirect' ] == 'off') {
            return redirect()->route('colorcode.create')->with('success', 'Color Code Created successfully.');
        }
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
        $boats = ColorCode::find($id);
        return view('colorcode.edit',compact('boats'));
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
        $this->validate($request, [
            'name' => 'required',
            'code' => 'required',
        ]);

        $input = $request->all();

        $boats = ColorCode::find($id);

        $oldboatname = $boats->code;
        $oldName = $boats->name;

        $boats->update($input);


        $name = Auth::user()->name;
        if ($oldName != $request->name || $oldboatname != $request->code) {
            $log = $name . ' Updated Color Code <br> Name: ' . $oldName . ' to ' . $request->input('name') . ', Color Code: ' . $oldboatname . ' to ' . $request->input('code');
            \LogActivity::addToLog($log, $type = 'boat');
        }

        if ($input[ 'redirect' ] == 'on') {
            return redirect()->route('colorcode.index')
                             ->with('success', 'Color Code Updated successfully.');
        } elseif ($input[ 'redirect' ] == 'off') {
            return redirect('/colorcode/' . $boats->id . '/edit')->with('success', 'Color Code Updated successfully.');
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $boatname = ColorCode::find($id);
        $name = Auth::user()->name;
        $log = $name . " Deleted Color " . $boatname->name;
        \LogActivity::addToLog($log,$type = 'boat');
        ColorCode::find($id)->delete();

        return redirect()->route('colorcode.index')
                         ->with('success', 'Color Code Deleted successfully.');
    }
}
