<?php

namespace App\Http\Controllers;

use DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleController extends Controller
{


    /**
     * create a new instance of the class
     *
     * @return void
     */
    function __construct()
    {

        $this->middleware('DatabaseChanger');
        $this->middleware('permission:role-list|role-create|role-edit|role-delete', ['only' => ['index', 'store']]);
        $this->middleware('permission:role-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:role-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:role-delete', ['only' => ['destroy']]);
        // $config = \Config::get('database.connections.mysql');
        //print_r($config); die;

    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {


        $dbname = Session::get('database_name');

        $roles = Auth::user();
        $data = Role::orderBy('id', 'DESC')->get();

        $rolename = @$roles->roles[ 0 ]->name;
        if ($dbname == "") {
            $extend = 'layoutmaster.app';
            $showcontent = 'contentmaster';
        } else {
            $extend = 'layouts.app';
            $showcontent = 'content';

        }

        return view('roles.index', compact('data', 'dbname', 'rolename','extend','showcontent'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {

        $user = Auth::user();
        if ($user->hasRole('master')) {
            $permission = Permission::get();

            $dbname = Session::get('database_name');
            if ($dbname == "") {
                $extend = 'layoutmaster.app';
                $showcontent = 'contentmaster';
            } else {
                $extend = 'layouts.app';
                $showcontent = 'content';

            }
            return view('roles.create', compact('permission', 'dbname','extend','showcontent'));
        } else {

            abort(403, 'User does not have the right permissions.');
        }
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
            'name'       => 'required|unique:roles,name',
            'permission' => 'required',
            'user_type'  => 'required',
        ]);


        $role = Role::create(['name' => $request->input('name'), 'user_type' => $request->input('user_type')]);
        $role->syncPermissions($request->input('permission'));

        $addedpermission = "";
        foreach ($request->input('permission') as $a) {

            $permission = Permission::find($a);
            $addedpermission .= $permission->name . ", ";
        }

        $name = Auth::user()->name;
        $log = $name . " New Role Added " . $role->name . " With Premissions " . $addedpermission;
        \LogActivity::addToLog($log, $type = 'role');

        if ($request->redirect == 'on') {
            return redirect()->route('roles.index')
                             ->with('success', 'Role Created successfully.');
        } elseif ($request->redirect == 'off') {
            return redirect()->route('roles.create')->with('success', 'Role Created successfully.');
        }

        return redirect()->route('roles.index')
                         ->with('success', 'Role Created successfully.');
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $role = Role::find($id);
        $rolePermissions = Permission::join('role_has_permissions', 'role_has_permissions.permission_id',
            'permissions.id')
                                     ->where('role_has_permissions.role_id', $id)
                                     ->get();
        $dbname = Session::get('database_name');
        if ($dbname == "") {
            $extend = 'layoutmaster.app';
            $showcontent = 'contentmaster';
        } else {
            $extend = 'layouts.app';
            $showcontent = 'content';

        }
        return view('roles.show', compact('role', 'rolePermissions', 'dbname','extend','showcontent'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {

        $user = Auth::user();
       if ($user->hasRole('master')) {


            //DB::enableQueryLog();
            $role = Role::find($id);
            //dd(DB::getQueryLog());
            $permission = Permission::get();
            $permission = json_decode(json_encode($permission), true);

            $getPermission = [];
            foreach ($permission as $value) {
                $replace = strstr($value[ 'name' ], '-', true);

                if ($replace == 'retail' or $replace == 'dealer') {
                    $getPermission[ 'price' ][] = $value;
                } elseif ($replace == 'part') {
                    $getPermission[ 'part' ][] = $value;
                } else {
                    $getPermission[ $replace ][] = $value;
                }
            }
            //dd($getPermission);

            $rolePermissions = DB::table('role_has_permissions')
                                 ->where('role_has_permissions.role_id', $id)
                                 ->pluck('role_has_permissions.permission_id', 'role_has_permissions.permission_id')
                                 ->all();
            $dbname = Session::get('database_name');
            if ($dbname == "") {
                $extend = 'layoutmaster.app';
                $showcontent = 'contentmaster';
            } else {
                $extend = 'layouts.app';
                $showcontent = 'content';

            }
            return view('roles.edit', compact('role', 'rolePermissions', 'getPermission', 'dbname','extend','showcontent'));
        } else {

            abort(403, 'User does not have the right permissions.');
       }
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
        $this->validate($request, [
            'name'       => 'required',
            'permission' => 'required',
            'user_type'  => 'required',
        ]);


        $role = Role::find($id);
        $newpermission = $request->input('permission');
        $rolePermissions = Permission::join('role_has_permissions', 'role_has_permissions.permission_id',
            'permissions.id')
                                     ->where('role_has_permissions.role_id', $id)
                                     ->get();
        $removedpermission = "";
        $roleperm = [];
        foreach ($rolePermissions as $permission) {

            $roleperm[] = $permission->id;
            if (in_array($permission->id, $newpermission)) {

                //Do Nothing
            } else {
                $removedpermission .= $permission->name . ",";

            }
        }

        $aa = array_diff($newpermission, $roleperm);
        $addedpermission = "";
        foreach ($aa as $a) {

            $permission = Permission::find($a);
            $addedpermission .= $permission->name . ",";
        }

        if ($removedpermission != "") {

            $r = " Removed Permissions " . $removedpermission;
        } else {
            $r = "";
        }
        if ($addedpermission != "") {

            $ads = " Added Permissions " . $addedpermission;
        } else {

            $ads = "";
        }

        $oldrolename = $role->name;
        $role->name = $request->input('name');
        $role->user_type = $request->input('user_type');
        $role->save();
        if ($oldrolename != $role->name) {
            $updatedname = "From " . $oldrolename . " to " . $role->name;
        } else {
            $updatedname = "";
        }
        $role->syncPermissions($request->input('permission'));
        $name = Auth::user()->name;
        $log = $name . " Updated Role " . $role->name . $updatedname . $r . $ads;
        \LogActivity::addToLog($log, $type = 'role');

        if ($request->redirect == 'on') {
            return redirect()->route('roles.index')
                             ->with('success', 'Role Updated successfully.');
        } elseif ($request->redirect == 'off') {
            return redirect('/roles/' . $role->id . '/edit')->with('success', 'Role Updated successfully.');
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $role = Role::find($id);
        $name = Auth::user()->name;
        $log = $name . " Deleted Role " . $role->name;
        \LogActivity::addToLog($log, $type = 'role');
        Role::find($id)->delete();

        return redirect()->route('roles.index')
                         ->with('success', 'Role Deleted successfully');
    }
}
