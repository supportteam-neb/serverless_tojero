<?php

namespace App\Http\Controllers;

use App\Models\Organization;
use App\Models\Tier;
use App\Models\User;
use Illuminate\Http\Request;
use App\Models\Lead;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class LeadController extends Controller
{
    public function index()
    {
        $leads = Lead::all();
        return view('leads.index', compact('leads'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name'    => 'required|string|max:100',
            'last_name'     => 'required|string|max:100',
            'company_name'  => 'nullable|string|max:100',
            'email'         => 'required|email|unique:leads,email',
            'password'      => 'required|string|min:6',
            'address1'      => 'required|string',
            'address2'      => 'nullable|string',
            'city'          => 'required|string',
            'state'         => 'required|string',
            'zip'           => 'required|string',
            'country'       => 'required|string',
            'phone'         => 'nullable|string',
            'mobile'        => 'required|string',
            'dob'           => 'required|date',
        ]);

        $validated['password'] = Hash::make($validated['password']);

        $lead = Lead::create($validated);

        return response()->json(['message' => 'Lead created', 'lead' => $lead], 201);
    }

    public function edit($id)
    {
        $organizations = Lead::findOrFail($id);

        if ($organizations->status === 1) {
            abort(403, 'Unauthorized action.');
        }
        $tierdata = Tier::where('delete_status', 0)->get();
        return view('leads.edit', compact('organizations', 'tierdata'));
    }

    public function show($id)
    {
      //  $lead = Lead::findOrFail($id);
       // return response()->json($lead);
    }

    public function update(Request $request, $id)
    {
        $lead = Lead::findOrFail($id);


        $input = $request->all();
        $randomNum = $this->generateUniqueCode();
        $input[ 'status' ] = 1;
        $lead->update($input);
        $parent_folder = env('AWS_SERVER');
        $folder_name = $randomNum;
        $folder_to_create = $parent_folder . "/" . $folder_name;
        $input = $request->all();
        $input[ 'password' ] = $lead->password;
        $input[ 'email' ] = $lead->email;
        $input[ 'organization_key' ] = $randomNum;
        $input[ 'created_by' ] = Auth::id();
        $addorganization = Organization::create($input);

        $libraries = env('AWS_SERVER');
        $libraries_name = $randomNum."/libraries";
        $create_libraries = $libraries . "/" . $libraries_name;
        Storage::disk('s3')->makeDirectory($folder_to_create);
        Storage::disk('s3')->makeDirectory($create_libraries);

        $schemaname = $addorganization->id . "_tojero";

        $this->createSchema($schemaname);


        $this->configureConnectionByName($schemaname, $input);

        return redirect()->route('leads.index')
                         ->with('success', 'Organization created successfully.');



    }

    public function destroy($id)
    {
        $lead = Lead::findOrFail($id);
        $lead->delete();

        return response()->json(['message' => 'Lead deleted']);
    }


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
      /*  do {
            $randomNum = substr(str_shuffle("0123456789"), 0, 4);
        } while (Organization::where("organization_key", "=", $randomNum)->first());

        return $randomNum;*/

        do {
            $randomNum = str_pad(mt_rand(0, 9999), 4, '0', STR_PAD_LEFT);
        } while (Organization::where('organization_key', $randomNum)->exists());

        return $randomNum;
    }
}
