<?php

namespace App\Http\Controllers;

use DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\Auth;

class PermissionController extends Controller
{
    /**
     * create a new instance of the class
     *
     * @return void
     */
    function __construct()
    {
        $this->middleware('permission:permission-list|permission-create|permission-edit|permission-delete', ['only' => ['index','store']]);
        $this->middleware('permission:permission-create', ['only' => ['create','store']]);
        $this->middleware('permission:permission-edit', ['only' => ['edit','update']]);
        $this->middleware('permission:permission-delete', ['only' => ['destroy']]);

    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
       // $data = Permission::orderBy('id','DESC')->paginate(5);
        //$data = Permission::orderBy('id','DESC')->simplePaginate(100);
        $data = Permission::orderBy('id','DESC')->get();
        $dbname = Session::get('database_name');
        $roles = Auth::user();

        $rolename = @$roles->roles[0]->name;

        if ($dbname == "") {
            $extend = 'layoutmaster.app';
            $showcontent = 'contentmaster';
        } else {
            $extend = 'layouts.app';
            $showcontent = 'content';

        }
        return view('permissions.index', compact('data','dbname','rolename','extend','showcontent'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {   $user = Auth::user();
        if ($user->hasRole('master')) {
            $dbname = Session::get('database_name');
            if ($dbname == "") {
                $extend = 'layoutmaster.app';
                $showcontent = 'contentmaster';
            } else {
                $extend = 'layouts.app';
                $showcontent = 'content';

            }
            return view('permissions.create', compact('dbname','extend','showcontent'));
        }else{

            abort(403);
        }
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
            'name' => 'required|unique:permissions,name',
        ]);

        $permission = Permission::create(['name' => $request->input('name')]);

        $name = Auth::user()->name;
        $log = $name." added new Permission ". $request->input('name');
        \LogActivity::addToLog($log,$type = 'permission');

        if ($request->redirect == 'on') {
            return redirect()->route('permissions.index')
                             ->with('success', 'Permission Created successfully.');

        } elseif ($request->redirect == 'off') {
            return redirect()->route('permissions.create')->with('success', 'Permission Created successfully.');
        }
        return redirect()->route('permissions.index')
            ->with('success', 'Permission Created successfully.');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $permission = Permission::find($id);
        $dbname = Session::get('database_name');
        if ($dbname == "") {
            $extend = 'layoutmaster.app';
            $showcontent = 'contentmaster';
        } else {
            $extend = 'layouts.app';
            $showcontent = 'content';

        }
        return view('permissions.show', compact('permission','dbname','extend','showcontent'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {

        $user = Auth::user();
        if ($user->hasRole('master')) {
            $permission = Permission::find($id);
            $dbname = Session::get('database_name');
            if ($dbname == "") {
                $extend = 'layoutmaster.app';
                $showcontent = 'contentmaster';
            } else {
                $extend = 'layouts.app';
                $showcontent = 'content';

            }

            return view('permissions.edit', compact('permission', 'dbname','extend','showcontent'));
        }else{

            abort(403);
        }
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
            'name' => 'required'
        ]);

        $permission = Permission::find($id);
        $oldpermissionname = $permission->name;
        $permission->name = $request->input('name');
        $permission->save();

        $name = Auth::user()->name;
        $log = $name." Updated Permission From ".$oldpermissionname. " to ". $request->input('name');
        \LogActivity::addToLog($log,$type = 'permission');

        if ($request->redirect == 'on') {
            return redirect()->route('permissions.index')
                             ->with('success', 'Permission Updated successfully.');
        } elseif ($request->redirect == 'off') {
            return redirect('/permissions/' . $permission->id . '/edit')->with('success', 'Permission Updated successfully.');
        }
        return redirect()->route('permissions.index')
            ->with('success', 'Permission Updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {

        $permission = Permission::find($id);
        $name = Auth::user()->name;
        $log = $name." Deleted Permission ".$permission->name;
        \LogActivity::addToLog($log ,$type = 'permission');

        Permission::find($id)->delete();

        return redirect()->route('permissions.index')
            ->with('success', 'Permission Deleted successfully');
    }
}
