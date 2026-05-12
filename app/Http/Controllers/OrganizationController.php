<?php

namespace App\Http\Controllers;

use App\Models\Organization;
use App\Models\Tier;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class OrganizationController extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {

       // $data = Organization::where('delete_status', 0)->orderBy('id', 'desc')->paginate(15);
        $data = Organization::where('delete_status', 0)
                            ->with('tier') // eager load the tier
                            ->orderBy('id', 'desc')
                            ->get();


        return view('organization.index', compact('data'));

    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $tiers_name = Tier::where('delete_status', 0)->get();

        return view('organization.create', compact('tiers_name'));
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
            'first_name' => 'required',
            'last_name'  => 'required',
            'email'      => 'required|email|unique:organizations,email',
            'password'   => [
                'required',
                'regex:/^\S*$/u',
                \Illuminate\Validation\Rules\Password::min(8)->letters()->mixedCase()->numbers()->symbols(),
            ],
            'address1'   => 'required',
            'city'       => 'required',
            'state'      => 'required',
            'zip'        => 'required',
            'country'    => 'required',
            'phone'      => 'required',
            'dob'        => 'required',
            'status'     => 'required',
            'tier_id'    => 'required',
        ]);

        $input = $request->all();
        $randomNum = $this->generateUniqueCode();
        $input[ 'password' ] = Hash::make($input[ 'password' ]);
        $input[ 'organization_key' ] = $randomNum;
        $input[ 'created_by' ] = Auth::id();

        $parent_folder = env('AWS_SERVER');
        $folder_name = $randomNum;
        $folder_to_create = $parent_folder . "/" . $folder_name;

        $addorganization = Organization::create($input);

        $libraries = env('AWS_SERVER');
        $libraries_name = $randomNum."/libraries";
        $create_libraries = $libraries . "/" . $libraries_name;
        Storage::disk('s3')->makeDirectory($folder_to_create);
        Storage::disk('s3')->makeDirectory($create_libraries);

        $schemaname = $addorganization->id . "_tojero";

        $this->createSchema($schemaname);


        $this->configureConnectionByName($schemaname, $input);

        return redirect()->route('organizations.index')
                         ->with('success', 'Organization created successfully.');
    }

    /**
     * Display the specified resource.
     *
     * @param \App\Models\Organization $organization
     * @return \Illuminate\Http\Response
     */
    public function show(Organization $organization)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param \App\Models\Organization $organization
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $organizations = Organization::find($id);

        if ($organizations->delete_status === 1) {
            abort(403, 'Unauthorized action.');
        }
        $tierdata = Tier::where('delete_status', 0)->get();

        return view('organization.edit', compact('organizations', 'tierdata'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Organization $organization
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {

        $input = $request->all();

        $organization = Organization::find($id);

        if ( !empty($input[ 'password' ])) {
            $this->validate($request, [
                'password' => [
                    'regex:/^\S*$/u',
                    \Illuminate\Validation\Rules\Password::min(8)->letters()->mixedCase()->numbers()->symbols(),
                ],
            ]);
            $input[ 'password' ] = Hash::make($input[ 'password' ]);
        } else {
            $input = Arr::except($input, array('password'));
        }

        $organization->update($input);

        return redirect()->route('organizations.index')->with('success', 'Organization Updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param \App\Models\Organization $organization
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        DB::update('update organizations set delete_status=?,updated_at=? where id = ?',
            [
                1,
                Carbon::now(),
                $id
            ]);

        return redirect()->route('organizations.index')
                         ->with('success', 'Organization deleted successfully.');
    }


    /**
     * Creates a new database schema.
     *
     * @param string $schemaName The new schema name.
     * @return bool
     */
    function createSchema($schemaName)
    {

        // We will use the `statement` method from the connection class so that
        // we have access to parameter binding.
        return DB::statement('CREATE DATABASE IF NOT EXISTS ' . $schemaName . ';');
        //return   DB::getDefaultConnection()->statement('CREATE DATABASE :schema', array('schema' => $schemaName));
    }

    /**
     * Configures a tenant's database connection.
     *
     * @param string $tenantName The database name.
     * @return void
     */
    function configureConnectionByName($tenantName, $input)
    {
        $config = \Config::get('database.connections.mysql');
        $config[ 'database' ] = $tenantName;
        config()->set('database.connections.mysql', $config);
        \DB::purge('mysql');

        $file_path = database_path('sql/tojero.sql');

        \DB::unprepared(
            file_get_contents($file_path)
        );


        $input[ 'parent_company' ] = 0;
       /* $input[ 'boats' ] = null;
        $input[ 'libraries' ] = null;
        $input[ 'parts' ] = null;
        $input[ 'news' ] = null;
        $input[ 'warranty' ] = null;*/
        $input[ 'name' ] = $input['first_name'] . ' ' . $input['last_name'];

        $user = User::find(2);
        $user->update($input);
       // $user = User::create($input);
      //  $user->assignRole('SuperAdmin');

        /*  // Just get access to the config.
          $config = App::make('config');

          // Will contain the array of connections that appear in our database config file.
          $connections = $config->get('database.connections');

          // This line pulls out the default connection by key (by default it's `mysql`)
          $defaultConnection = $connections[$config->get('database.default')];

          // Now we simply copy the default connection information to our new connection.
          $newConnection = $defaultConnection;
          // Override the database name.
          $newConnection['database'] = $tenantName;

          // This will add our new connection to the run-time configuration for the duration of the request.
          App::make('config')->set('database.connections.'.$tenantName, $newConnection);*/


    }

    public function generateUniqueCode()
    {
        /*do {
            $randomNum = substr(str_shuffle("0123456789"), 0, 4);
        } while (Organization::where("organization_key", "=", $randomNum)->first());

        return $randomNum;*/

        do {
            $randomNum = str_pad(mt_rand(0, 9999), 4, '0', STR_PAD_LEFT);
        } while (Organization::where('organization_key', $randomNum)->exists());

        return $randomNum;
    }
}
