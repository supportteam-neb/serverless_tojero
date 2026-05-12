<?php

namespace App\Http\Controllers;

use App\Models\Fileextension;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class FileextensionController extends Controller
{


    function __construct()
    {
        $this->middleware('permission:admin-dashboard', ['only' => ['index', 'insert', 'edit', 'update', 'destroy']]);


    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data = Fileextension::orderBy('id', 'desc')->paginate(15);

        return view('extension.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('extension.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $name = Auth::user()->name;

        $this->validate($request, [
            'extension' => 'required',
        ]);
        $input = $request->all();

        $addfiles = Fileextension::create($input);

        $name = Auth::user()->name;
        $log = $name . " added new Extension <b>" . $request->input('extension') . '</b>';
        \LogActivity::addToLog($log, $type = 'extension');

        return redirect()->route('extension.index')
                         ->with('success', 'Extension created successfully.');
    }

    /**
     * Display the specified resource.
     *
     * @param \App\Models\Fileextension $fileextension
     * @return \Illuminate\Http\Response
     */
    public function show(Fileextension $fileextension)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param \App\Models\Fileextension $fileextension
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $boats = Fileextension::find($id);


        return view('extension.edit', compact('boats'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request  $request
     * @param \App\Models\Fileextension $fileextension
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'extension' => 'required',
        ]);

        $input = $request->all();

        $extensions = Fileextension::find($id);
        $oldName = $extensions->extension;

        $extensions->update($input);

        $name = Auth::user()->name;
        $log = $name . " Updated Extension From <b>" . $oldName . "</b> to <b>" . $request->input('extension') . '</b>';
        \LogActivity::addToLog($log, $type = 'extension');

        return redirect()->route('extension.index')
                         ->with('success', 'Extension updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param \App\Models\Fileextension $fileextension
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $extensionname = Fileextension::find($id);
        $name = Auth::user()->name;
        $log = $name . " Deleted Extension <b>" . $extensionname->extension . '</b>';
        \LogActivity::addToLog($log, $type = 'extension');
        Fileextension::find($id)->delete();

        return redirect()->route('extension.index')
                         ->with('success', 'Extension deleted successfully.');
    }

    public function assign()
    {
        $allarrays = array('boat', 'parts', 'warranty', 'documents');

        $extensions = Fileextension::orderBy('id', 'desc')->get()->toArray();


        return view('extension.assign', compact('allarrays', 'extensions'));
    }

    public function GetExtensionsToAssign(Request $request)
    {

        $input = $request->all();

        $type = $input[ 'data' ][ 0 ];

        $assined = DB::table('assign_extensions')->select('*')->where('type', '=', $type)->first();

        if ($assined) {

            $data[ 'file_limit' ] = $assined->file_limit;
            $data[ 'extensions' ] = json_decode($assined->extensions);
            $data[ 'file_no' ] = $assined->file_no;
            return response()->json($data);
        }
        return response()->json(1);

    }

    public function StoreExtension(Request $request)
    {

        $input = $request->all();



        $type = $input[ 'filter_assigned' ];
        $file_limit = $input[ 'file_limit' ];
        $filenumber = $input[ 'file_no' ];
        $extentions = json_encode(@$input[ 'extensionsname' ]);


        $assined = DB::table('assign_extensions')->select('*')->where('type', '=', $type)->first();

        if(is_null($assined)){

            $data = [
                'file_limit'  => $file_limit,
                'file_no'     => $filenumber,
                'type'      => $type,
                'extensions'       => $extentions,
                'created_at'       => date('Y-m-d H:i:s'),
                'updated_at'       => date('Y-m-d H:i:s'),
            ];

            $insert = DB::table('assign_extensions')->insertOrIgnore($data);

        }
        else{

            $data = [
                'file_limit'  => $file_limit,
                'file_no'     => $filenumber,
                'type'      => $type,
                'extensions'       => $extentions,
                'updated_at'       => date('Y-m-d H:i:s'),
            ];

            $insert = DB::table('assign_extensions')->where('id','=',$assined->id)->update($data);


        }
        $name = Auth::user()->name;
        $log = $name . " Assigned Extension <b>" . $request->input('type') . '</b>';
        \LogActivity::addToLog($log, $type = 'extension');

        return redirect()->route('extension.assign')->with('success', 'Extension Assigned successfully.');

    }
}
