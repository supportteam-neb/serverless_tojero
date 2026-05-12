<?php

namespace Modules\BoatModule\Http\Controllers;


use App\Models\ColumnDefaultSelection;
use App\Models\User;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;
use Modules\BoatModule\Entities\BoatModule;


class BoatModuleController extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @return Renderable
     */

    function __construct()
    {
        $this->middleware('permission:boat-list|boat-create|boat-edit|boat-delete', ['only' => ['index', 'store']]);
        $this->middleware('permission:boat-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:boat-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:boat-delete', ['only' => ['destroy']]);
    }

    public function index()
    {

        if (Auth::user()->hasRole('SuperAdmin') || Auth::user()->hasRole('master')) {
            $data = BoatModule::orderBy('id', 'desc')->paginate(15);
        } else {

            $authuser = Auth::user();
            $adminboats = $authuser->boats;
            $admindata = json_decode($adminboats, true) ?? []; // Decode JSON (or set empty array)
            $data = BoatModule::wherein('id', $admindata)->paginate(15);
        }
        $organizationkey = Session::get('organization_key');
        $organizations = DB::connection('master')->table('organizations')->where('organization_key',
            $organizationkey)->get()->first();
        $product_name = @$organizations->product;
        if ($product_name == "") {
            $product_name = "Product";
        }

        return view('boatmodule::index', compact('data', 'product_name'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Renderable
     */
    public function create()
    {


        $tier_id = Session::get('tier_id');
        $organizationkey = Session::get('organization_key');
        $tiers = DB::connection('master')->table('tiers')->where('id', $tier_id)->get()->first();
        $xeroorganisations = DB::table('xero_api_details')
                               ->select('id', 'tenant_name')
                               ->get()->toArray();
        $organizations = DB::connection('master')->table('organizations')->where('organization_key',
            $organizationkey)->get()->first();
        $product_name = @$organizations->product;
        if ($product_name == "") {
            $product_name = "Product";
        }
        $bankaccountsusd = DB::table('bankaccounts')
                             ->select('id', 'account_name')
                             ->where('currency', '=', 'USD')
                             ->get()->toArray();

        $bankaccountsaud = DB::table('bankaccounts')
                             ->select('id', 'account_name')
                             ->where('currency', '=', 'AUD')
                             ->get()->toArray();

        return view('boatmodule::create',
            compact('xeroorganisations', 'tiers', 'product_name', 'bankaccountsusd', 'bankaccountsaud'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param Request $request
     * @return Renderable
     */
    public function store(Request $request)
    {
        $name = Auth::user()->name;

        $this->validate($request, [
            'name'      => 'required',
            'boat_logo' => 'required|mimes:jpg,png|max:4096',
        ]);

        try {
            $input = $request->all();

            $organizationKey = Session::get('organization_key');
            $envPath = env('AWS_SERVER') . '/' . $organizationKey;

            $file = $request->file('boat_logo');
            $originalFilename = $file->getClientOriginalName();
            $fileExtension = $file->extension();
            $timestamp = time();

            $fileName = str_replace(" ", "_", $input[ 'name' ]) . "_$timestamp." . $fileExtension;
            $s3Path = $envPath . '/' . $fileName;

            // Upload to S3
            Storage::disk('s3')->putFileAs($envPath, $file, $fileName);

            // Optionally store the S3 path in DB
            $input[ 'logo_path' ] = $s3Path;
            $input[ 'boat_logo' ] = $fileName;
            $productName = $this->getproductname();

            if ($request->has('warranty_mapping')) {
                // Encode warranty_mapping array into JSON
                $input['warranty_mapping'] = $request->warranty_mapping;
            }

            // Save boat
            $boat = BoatModule::create($input);

            // Assign boat to specific roles
            $targetRoles = ['Admin', 'SuperAdmin', 'master'];
            $adminUsers = User::whereHas('roles', function ($query) use ($targetRoles) {
                $query->whereIn('name', $targetRoles);
            })->get();

            foreach ($adminUsers as $user) {
                $boatIds = json_decode($user->boats, true) ?? [];
                $warrantyNames = json_decode($user->warranty, true) ?? [];

                $boatsUpdated = false;
                $warrantyUpdated = false;

                if ( !in_array($boat->id, $boatIds)) {
                    $boatIds[] = $boat->id;
                    $boatsUpdated = true;
                }

                if ( !in_array($boat->name, $warrantyNames)) {
                    $warrantyNames[] = $boat->name;
                    $warrantyUpdated = true;
                }

                if ($boatsUpdated || $warrantyUpdated) {
                    DB::table('users')->where('id', $user->id)->update([
                        'boats'    => json_encode($boatIds),
                        'warranty' => json_encode($warrantyNames),
                    ]);
                }
            }

            // Log activity
            $log = "$name added new $productName <b>" . $request->input('name') . '</b>';
            \LogActivity::addToLog($log, 'boat');

            return redirect()->route('products.index')
                             ->with('success', $productName . ' created successfully.');

        } catch (\Exception $e) {
            \Log::error('Boat creation failed: ' . $e->getMessage());

            return back()->with('error', 'Failed to create boat. Please try again.');
        }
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

        $tier_id = Session::get('tier_id');
        $tiers = DB::connection('master')->table('tiers')->where('id', $tier_id)->get()->first();
        $xeroorganisations = DB::table('xero_api_details')
                               ->select('id', 'tenant_name')
                               ->get()->toArray();
        $boats = BoatModule::find($id);
        $organizationkey = Session::get('organization_key');
        $organizations = DB::connection('master')->table('organizations')->where('organization_key',
            $organizationkey)->get()->first();
        $product_name = @$organizations->product;
        if ($product_name == "") {
            $product_name = "Product";
        }
        $bankaccountsusd = DB::table('bankaccounts')
                             ->select('id', 'account_name')
                             ->where('currency', '=', 'USD')
                             ->get()->toArray();

        $bankaccountsaud = DB::table('bankaccounts')
                             ->select('id', 'account_name')
                             ->where('currency', '=', 'AUD')
                             ->get()->toArray();

        $xero_id = $boats->xero_id;
        $xerochecked = "";
        if ($xero_id) {
            require public_path('api') . '/vendor/autoload.php';
            // app(XeroController::class)->refreshtokens();
            $check = $this->Acitverefreshtokens($xero_id);

            if ($check == 1) {
                $xerochecked = "<span style='color: green;'>XERO ACCESS SUCCESS</span>";
            } else {
                $xerochecked = "<span style='color: red;'>XERO ACCESS ERROR</span>";
            }
        }

        $organizationKey = Session::get('organization_key');
        $envPath = env('AWS_SERVER') . '/' . $organizationKey;
        $bucketimagelogo = '';
        if ($boats->boat_logo != "") {
            $imagepath = $envPath . '/' . $boats->boat_logo;
            $bucketimagelogo = Storage::disk('s3')->temporaryUrl(
                $imagepath, \Carbon\Carbon::now()->addMinutes(3)
            );
        }

        return view('boatmodule::edit',
            compact('boats', 'xeroorganisations', 'tiers', 'product_name', 'bankaccountsusd', 'bankaccountsaud',
                'xerochecked', 'bucketimagelogo'));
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
        $this->validate($request, [
            'name' => 'required',
        ]);

        $input = $request->all();
        if (@$input[ 'boat_logo' ]) {


            $this->validate($request, [
                'boat_logo' => 'required|mimes:jpg,png|max:4096',
            ]);

            $organizationkey = Session::get('organization_key');
            $env = env('AWS_SERVER') . '/' . $organizationkey;

            $file = $request->file('boat_logo');

            $original_filename = $file->getClientOriginalName();
            $file_extension = $file->extension();

            $fileName = str_replace(" ", "_", $input[ 'name' ]) . "." . $file_extension;


            Storage::disk('s3')->put($env . '/' . $fileName, file_get_contents($file));

            $input[ 'boat_logo' ] = $fileName;
        }


        $boats = BoatModule::find($id);
        $oldBoatName = $boats->name;
        $data['warranty_mapping'] = $request->warranty_mapping ?? [];
        $boats->update($input);
        $oldboatname = $boats->name;
        $product_name = $this->getproductname();
        $name = Auth::user()->name;
        $log = $name . " Updated $product_name From <b>" . $oldBoatName . "</b> to <b>" . $request->input('name') . '</b>';
        \LogActivity::addToLog($log, $type = 'boat');

        return redirect()->route('products.index')
                         ->with('success', $product_name . ' updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     * @return Renderable
     */
    public function destroy($id)
    {
        $product_name = $this->getproductname();
        $boatname = BoatModule::find($id);
        $name = Auth::user()->name;
        $log = $name . " Deleted $product_name <b>" . $boatname->name . '</b>';
        \LogActivity::addToLog($log, $type = 'boat');
        BoatModule::find($id)->delete();

        return redirect()->route('products.index')
                         ->with('success', $product_name . ' deleted successfully.');
    }


    public function getproductname()
    {
        $organizationkey = Session::get('organization_key');
        $organizations = DB::connection('master')->table('organizations')->where('organization_key',
            $organizationkey)->get()->first();
        $product_name = @$organizations->product;
        if ($product_name == "") {
            $product_name = "Product";
        }

        return $product_name;

    }

    public function Acitverefreshtokens($xeroid)
    {


        $xero_id = $xeroid;

        $xeroorganisation = DB::table('xero_api_details')
                              ->select('id', 'tenant_id', 'refresh_token')
                              ->where('id', $xero_id)
                              ->get()->first();

        $clientId = getenv('XERO_CLIENT_ID');
        $clientSecret = getenv('XERO_CLIENT_SECRET');
        $redirectUri = getenv('XERO_REDIRECT_URI');
        //require_once(public_path('api') . '/storage.php');


        $provider = new \League\OAuth2\Client\Provider\GenericProvider([
            'clientId'                => $clientId,
            'clientSecret'            => $clientSecret,
            'redirectUri'             => $redirectUri,
            'urlAuthorize'            => 'https://login.xero.com/identity/connect/authorize',
            'urlAccessToken'          => 'https://identity.xero.com/connect/token',
            'urlResourceOwnerDetails' => 'https://api.xero.com/api.xro/2.0/Organisation'
        ]);

        $tenant_id = $xeroorganisation->tenant_id;
        $refresh_token = $xeroorganisation->refresh_token;
        /*$newAccessToken = $provider->getAccessToken('refresh_token', [
            'refresh_token' => $refresh_token
        ]);*/

        try {
            $newAccessToken = $provider->getAccessToken(
                'refresh_token', ['refresh_token' => $refresh_token]);

            $new_token = $newAccessToken->getToken();
            $new_expires = $newAccessToken->getExpires();
            $new_refreshtoken = $newAccessToken->getRefreshToken();
            $newid_token = $newAccessToken->getValues()[ "id_token" ];

            DB::update('update xero_api_details set token=?,expires=?,refresh_token=?,id_token=?,updated_at=? where tenant_id = ?',
                [

                    $new_token,
                    $new_expires,
                    $new_refreshtoken,
                    $newid_token,
                    Carbon::now(),
                    $tenant_id
                ]);

            return "1";
        } catch (\League\OAuth2\Client\Provider\Exception\IdentityProviderException $e) {

            return "0";
            echo 'Error: ' . $e->getMessage();
        }


    }

    public function ColumnDefault()
    {

         $columnList = [
            1 => 'Order ID', 2 => 'DC ID', 3 => 'Invoice', 4 => 'User', 5 => 'Mfg Status',
            6 => 'Mfg', 7 => 'Year', 8 => 'Model', 9 => 'Color', 10 => 'Engine',
            11 => 'Unique ID', 12 => 'PO', 13 => 'Eng SN', 14 => 'Hull SN', 15 => 'Trailer SN',
            16 => 'Modified', 17 => 'Req Ship', 18 => 'Pre Prod Conf Date', 19 => 'Planned Pre-Prod Date',
            20 => 'Est Start Build Date', 21 => 'Total', 22 => 'Deposit', 23 => 'Balance',
            24 => 'Invoice Reference', 25 => 'Freight', 26 => 'Freight Service', 27 => 'Port Of Loading', 28 => 'Port of Discharge',
            29 => 'Vessel' ,30 => 'Port Cut-Off Date', 31 => 'Date of Shipment', 32 => 'Date of Arrival',
            33 => 'Booking/BOL Number',34 => 'Mfg No',35 => 'Mfg Supplier Invoice',36 => 'Mfg Supplier Remittance 1',
            37 => 'Mfg Supplier Remittance',38 => 'Dealer Motor Invoice',39 => 'Dealer Remittance 1',40 => 'Dealer Remittance',
            41 => 'Sea Freight Invoice',42 => 'Sea Freight Remittance',43 => 'Sea Freight',44 => 'Shipping History',
        ];
        $type = "admindashboard";
        $record = ColumnDefaultSelection::where('type', $type)->first();
        $checked = $record ? (is_string($record->selected_columns) ? json_decode($record->selected_columns, true) : $record->selected_columns) : [];


        return view('boatmodule::columndefault', compact('type', 'columnList', 'checked'));

    }

    public function saveDefaults(Request $request)
    {
        $type = $request->input('type');
        $selectedColumns = $request->input('hide_columns', []);

        ColumnDefaultSelection::updateOrCreate(
            ['type' => $type],
            ['selected_columns' => $selectedColumns]
        );

        return back()->with('success', 'Columns saved successfully.');
    }

}
