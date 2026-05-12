<?php

namespace App\Http\Controllers\Xero;

use App\Http\Controllers\Controller;
use App\Models\dc_invoice_preferences;
use App\Models\User;
use Carbon\Carbon;
use GuzzleHttp\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use XeroAPI\XeroPHP\Api\IdentityApi;
use XeroAPI\XeroPHP\Api\ProjectApi;
use XeroAPI\XeroPHP\Configuration;
use XeroAPI\XeroPHP\JWTClaims;
use XeroAPI\XeroPHP\Models\Project\ProjectCreateOrUpdate;
use Barryvdh\DomPDF\Facade as PDF;

require public_path('api') . '/vendor/autoload.php';


class XeroController extends Controller
{

    function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:admin-dashboard',
            ['only' => ['authorizexero', 'refreshtokens', 'callback', 'setToken']]);
        $this->middleware('permission:admin-dashboard', ['only' => ['edit', 'update']]);
        if ( !isset($_SESSION)) {
            $this->init_session();
        }
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {


    }

    public function authorizexero()
    {


        $clientId = getenv('XERO_CLIENT_ID');
        $clientSecret = getenv('XERO_CLIENT_SECRET');
        $redirectUri = getenv('XERO_REDIRECT_URI');

// Storage Classe uses sessions for storing access token > extend to your DB of choice


        $provider = new \League\OAuth2\Client\Provider\GenericProvider([
            'clientId'                => $clientId,
            'clientSecret'            => $clientSecret,
            'redirectUri'             => $redirectUri,
            'urlAuthorize'            => 'https://login.xero.com/identity/connect/authorize',
            'urlAccessToken'          => 'https://identity.xero.com/connect/token',
            'urlResourceOwnerDetails' => 'https://api.xero.com/api.xro/2.0/Organisation'
        ]);


        $options = [
            'scope' => ['openid email profile offline_access assets projects accounting.settings accounting.transactions accounting.contacts accounting.journals.read accounting.reports.read accounting.attachments projects']
            // finance.accountingactivity.read finance.bankstatementsplus.read finance.cashvalidation.read finance.statements.read
        ];

// Fetch the authorization URL from the provider; this returns the urlAuthorize option and generates and applies any necessary parameters (e.g. state).
        $authorizationUrl = $provider->getAuthorizationUrl($options);

// Get the state generated for you and store it to the session.
        $_SESSION[ 'oauth2state' ] = $provider->getState();

// Redirect the user to the authorization URL.
        header('Location: ' . $authorizationUrl);
        exit();


    }

    public function callback()
    {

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


// If we don't have an authorization code then get one
        if ( !isset($_GET[ 'code' ])) {
            echo "Something went wrong, no authorization code found";
            header("Location: /xero/authorizexero");
            exit();

            // Check given state against previously stored one to mitigate CSRF attack
        } elseif (empty($_GET[ 'state' ]) || ($_GET[ 'state' ] !== $_SESSION[ 'oauth2state' ])) {
            echo "Invalid State";
            unset($_SESSION[ 'oauth2state' ]);
            exit('Invalid state');
        } else {
            try {
                require public_path('api') . '/vendor/autoload.php';
                // Try to get an access token using the authorization code grant.
                $accessToken = $provider->getAccessToken('authorization_code', [
                    'code' => $_GET[ 'code' ]
                ]);

                $jwt = new JWTClaims;

                $jwt->setTokenId($accessToken->getValues()[ "id_token" ]);

                $jwt->decode();

                $config = Configuration::getDefaultConfiguration()->setAccessToken((string)$accessToken->getToken());

                $identityInstance = new IdentityApi(
                    new Client(),
                    $config
                );

                // Get Array of Tenant Ids
                $result = $identityInstance->getConnections();


                foreach ($result as $res) {
                    $tenant_id = $res[ 'tenant_id' ];
                    $tenant_name = $res[ 'tenant_name' ];
                    $token = $accessToken->getToken();
                    $expires = $accessToken->getExpires();
                    $refreshtoken = $accessToken->getRefreshToken();
                    $id_token = $accessToken->getValues()[ "id_token" ];
                    $xero = DB::table('xero_api_details')->select('*')
                              ->where(['tenant_id' => $tenant_id])->first();
                    if ($xero) {
                        DB::update('update xero_api_details set tenant_name=?,token=?,expires=?,refresh_token=?,id_token=?,updated_at=? where tenant_id = ?',
                            [

                                $tenant_name,
                                $token,
                                $expires,
                                $refreshtoken,
                                $id_token,
                                Carbon::now(),
                                $tenant_id
                            ]);
                    } else {

                        $db = [
                            'tenant_id'     => $tenant_id,
                            'tenant_name'   => $tenant_name,
                            'token'         => $token,
                            'expires'       => $expires,
                            'refresh_token' => $refreshtoken,
                            'id_token'      => $id_token,
                            'created_at'    => date('Y-m-d H:i:s'),
                            'updated_at'    => date('Y-m-d H:i:s'),
                        ];
                        $insert = DB::table('xero_api_details')->insertGetId($db);

                    }

                }

                // Save my token, expiration and tenant_id
                $this->setToken(
                    $accessToken->getToken(),
                    $accessToken->getExpires(),
                    $result[ 0 ]->getTenantId(),
                    $accessToken->getRefreshToken(),
                    $accessToken->getValues()[ "id_token" ]
                );

                header('Location: ' . '/home');
                exit();

            } catch (\League\OAuth2\Client\Provider\Exception\IdentityProviderException $e) {
                echo "Failed!!!";
                // Failed to get the access token or user details.
                exit($e->getMessage());
            }
        }

    }

    public function refreshtokens()
    {


        $xeroorganisations = DB::table('xero_api_details')
                               ->select('id', 'tenant_id', 'refresh_token')
                               ->get()->toArray();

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

        foreach ($xeroorganisations as $xeroorganisation) {
            $tenant_id = $xeroorganisation->tenant_id;
            $refresh_token = $xeroorganisation->refresh_token;
            /*$newAccessToken = $provider->getAccessToken('refresh_token', [
                'refresh_token' => $refresh_token
            ]);*/

            try {
                $newAccessToken = $provider->getAccessToken(
                    'refresh_token', ['refresh_token' => $refresh_token ]);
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
               // return "ok";
            } catch (\League\OAuth2\Client\Provider\Exception\IdentityProviderException $e) {
                continue;
              //  return "error";
              //  echo 'Error: ' . $e->getMessage();
            }


        }

    }

    public function CheckAcitverefreshtokens(Request $request)
    {

        $input = $request->all();

        $xero_id = $input[ 'xero_id' ];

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


    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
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
        $input = $request->all();


        $contact_id = @$input[ 'xerocontact' ];
        $todo = $input[ 'todo' ];

        $xero_id = $input[ 'xero_id' ];

        $xeroapi = DB::table('xero_api_details')
                     ->select('*')->where('id', $xero_id)
                     ->get()->first();
        $xeroTenantId = $xeroapi->tenant_id;
        $config = Configuration::getDefaultConfiguration()->setAccessToken((string)$xeroapi->token);

        $accountingApi = new \XeroAPI\XeroPHP\Api\AccountingApi(
            new Client(),
            $config
        );

        $projectApi = new ProjectApi(
            new Client(),
            $config
        );
        $boatorder = DB::table('boat_order')
                       ->leftJoin('users', 'boat_order.user_id', '=', 'users.id')
                       ->select('boat_order.*', 'users.email as username')->where('boat_order.order_id', $id)
                       ->get()->first();

        $hullid = $boatorder->hull_id;
        $order_id = "BO" . $boatorder->order_id;
        $brand = $boatorder->mfg;
        $year = $boatorder->year;
        $model = $boatorder->model;
        $dealername = $boatorder->username;
        $dc_id = $boatorder->dc_id;
        if ($todo == "createxero") {


            $projectname = $hullid . " - " . $order_id . " - " . $brand . " " . $year . " " . $model . " - " . $dealername . " - " . $dc_id;

            $projectCreateOrUpdate = new ProjectCreateOrUpdate();
            $projectCreateOrUpdate->setContactId($contact_id)
                                  ->setName($projectname);

            $result = $projectApi->createProject($xeroTenantId, $projectCreateOrUpdate);

            $pid = $result[ 'project_id' ];

            $db = [
                'order_id'   => $id,
                'project_id' => $pid,
                'contact_id' => $contact_id,
                'date_added' => date('Y-m-d H:i:s'),

            ];
            $insert = DB::table('xero_projects')->insertGetId($db);

            return redirect('/admindashboard/' . $id . '/edit')->with('success', 'Xero Order Created successfully.');

        } elseif ($todo == "updatexero") {
            $xeroproject = DB::table('xero_projects')
                             ->select('*')->where('order_id', $id)
                             ->get()->first();

            $projectname = $hullid . " - " . $order_id . " - " . $brand . " " . $year . " " . $model . " - " . $dealername . " - " . $dc_id;

            $projectId = $xeroproject->project_id;
            $projectCreateOrUpdate = new ProjectCreateOrUpdate();
            $projectCreateOrUpdate->setContactId($contact_id)
                                  ->setName($projectname);


            $result = $projectApi->updateProject($xeroTenantId, $projectId, $projectCreateOrUpdate);


            $log = '';
            $name = Auth::user()->name;
            $editcontact = $contact_id == $xeroproject->contact_id ? "" : " <br />Changed Contact From " . $xeroproject->contact_id . " To " . $contact_id;
            $log .= $name . " Updated <b>Boat Order ID: " . $id . "</b><br>
            $editcontact";
            $dc_id = $boatorder->dc_id;
            \OrderLogActivity::OrderaddToLog($log, $type = 'order', $id, $dc_id);

            DB::update('update xero_projects set contact_id=? where order_id = ?',
                [

                    $contact_id,
                    $id
                ]);

            return redirect('/admindashboard/' . $id . '/edit')->with('success', 'Xero Order Updated successfully.');
        }

    }


    public function updateparts(Request $request, $id)
    {
        $input = $request->all();


        $todo = $input[ 'todo' ];

        $xero_id = $input[ 'xero_id' ];

        $xeroapi = DB::table('xero_api_details')
                     ->select('*')->where('id', $xero_id)
                     ->get()->first();
        $xeroTenantId = $xeroapi->tenant_id;
        $config = Configuration::getDefaultConfiguration()->setAccessToken((string)$xeroapi->token);

        $accountingApi = new \XeroAPI\XeroPHP\Api\AccountingApi(
            new Client(),
            $config
        );

        $projectApi = new ProjectApi(
            new Client(),
            $config
        );
        $boatorder = DB::table('part_order')
                       ->leftJoin('users', 'part_order.user_id', '=', 'users.id')
                       ->select('part_order.*', 'users.name as username')->where('part_order.order_id', $id)
                       ->get()->first();


        $order_id = "PO" . $boatorder->order_id;
        $brand = $boatorder->manufacturer_name;
        $year = $boatorder->year;
        $model = $boatorder->model;
        $dealername = $boatorder->username;
        $dc_id = $boatorder->dc_order;
        if ($todo == "createxero") {

            $contact_id = $input[ 'xerocontact' ];
            $projectname = $order_id . " - " . $brand . " " . $year . " " . $model . " - " . $dealername . " - " . $dc_id;

            $projectCreateOrUpdate = new ProjectCreateOrUpdate();
            $projectCreateOrUpdate->setContactId($contact_id)
                                  ->setName($projectname);

            $result = $projectApi->createProject($xeroTenantId, $projectCreateOrUpdate);

            $pid = $result[ 'project_id' ];

            $db = [
                'order_id'   => $id,
                'project_id' => $pid,
                'contact_id' => $contact_id,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),

            ];
            $insert = DB::table('xeropart_projects')->insertGetId($db);

            return redirect('/part-admin-dashboard/' . $id . '/edit')->with('success',
                'Xero Order Created successfully.');

        } elseif ($todo == "updatexero") {
            $xeroproject = DB::table('xeropart_projects')
                             ->select('*')->where('order_id', $id)
                             ->get()->first();

            $projectname = $order_id . " - " . $brand . " " . $year . " " . $model . " - " . $dealername . " - " . $dc_id;

            $projectId = $xeroproject->project_id;
            $projectCreateOrUpdate = new ProjectCreateOrUpdate();
            $projectCreateOrUpdate//->setContactId($contact_id)
            ->setName($projectname);


            $result = $projectApi->updateProject($xeroTenantId, $projectId, $projectCreateOrUpdate);


            $log = '';
            $name = Auth::user()->name;
            // $editcontact = $contact_id == $xeroproject->contact_id ? "" : " <br />Changed Contact From " . $xeroproject->contact_id . " To " . $contact_id;
            $log .= $name . " Updated <b>Boat Order ID: " . $id . "</b><br>";
            $dc_id = @$boatorder->dc_id;
            \OrderLogActivity::OrderaddToLog($log, $type = 'order', $id, $dc_id);

            /* DB::update('update xeropart_projects set contact_id=? where order_id = ?',
                 [

                     $contact_id,
                     $id
                 ]);*/

            return redirect('/part-admin-dashboard/' . $id . '/edit')->with('success',
                'Xero Order Updated successfully.');
        }

    }

    public function updatewarranty(Request $request, $id)
    {
        $input = $request->all();


        $todo = $input[ 'todo' ];

        $xero_id = $input[ 'xero_id' ];

        $xeroapi = DB::table('xero_api_details')
                     ->select('*')->where('id', $xero_id)
                     ->get()->first();
        $xeroTenantId = $xeroapi->tenant_id;
        $config = Configuration::getDefaultConfiguration()->setAccessToken((string)$xeroapi->token);

        $accountingApi = new \XeroAPI\XeroPHP\Api\AccountingApi(
            new Client(),
            $config
        );

        $projectApi = new ProjectApi(
            new Client(),
            $config
        );
        $boatorder = DB::table('warranty')
                       ->leftJoin('users', 'warranty.user_id', '=', 'users.id')
                       ->select('warranty.*', 'users.name as username')->where('warranty.id', $id)
                       ->get()->first();
        $border = DB::table('boat_order')
                    ->select('mfg', 'year', 'model')->where('order_id', $boatorder->order_id)
                    ->get()->first();


        $order_id = "WC" . $boatorder->id;
        $brand = $border->mfg;
        $year = $border->year;
        $model = $border->model;
        $dealername = $boatorder->username;
        $dc_id = $boatorder->dc_claim_id;
        if ($todo == "createxero") {

            $contact_id = $input[ 'xerocontact' ];
            $projectname = $order_id . " - " . $brand . " " . $year . " " . $model . " - " . $dealername . " - " . $dc_id;

            $projectCreateOrUpdate = new ProjectCreateOrUpdate();
            $projectCreateOrUpdate->setContactId($contact_id)
                                  ->setName($projectname);

            $result = $projectApi->createProject($xeroTenantId, $projectCreateOrUpdate);

            $pid = $result[ 'project_id' ];

            $db = [
                'order_id'   => $id,
                'project_id' => $pid,
                'contact_id' => $contact_id,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),

            ];
            $insert = DB::table('xerowarranty_projects')->insertGetId($db);

            return redirect('/warrantyclaimsadmin/' . $id . '/edit')->with('success',
                'Xero Order Created successfully.');

        } elseif ($todo == "updatexero") {
            $xeroproject = DB::table('xerowarranty_projects')
                             ->select('*')->where('order_id', $id)
                             ->get()->first();

            $projectname = $order_id . " - " . $brand . " " . $year . " " . $model . " - " . $dealername . " - " . $dc_id;

            $projectId = $xeroproject->project_id;
            $projectCreateOrUpdate = new ProjectCreateOrUpdate();
            $projectCreateOrUpdate//->setContactId($contact_id)
            ->setName($projectname);


            $result = $projectApi->updateProject($xeroTenantId, $projectId, $projectCreateOrUpdate);


            $log = '';
            $name = Auth::user()->name;
            // $editcontact = $contact_id == $xeroproject->contact_id ? "" : " <br />Changed Contact From " . $xeroproject->contact_id . " To " . $contact_id;
            $log .= $name . " Updated <b>Warranty ID: " . $id . "</b><br>";
            $dc_id = @$boatorder->dc_claim_id;
            \OrderLogActivity::OrderaddToLog($log, $type = 'order', $id, $dc_id);

            /* DB::update('update xeropart_projects set contact_id=? where order_id = ?',
                 [

                     $contact_id,
                     $id
                 ]);*/

            return redirect('/warrantyclaimsadmin/' . $id . '/edit')->with('success',
                'Xero Order Updated successfully.');
        }

    }


    public function invoicesendtoxero(Request $request)
    {
        if ($request->ajax()) {

            $order_id = $request->order_id;
            $xero_id = $request->xero_id;
            $currency = $request->currency;


            $user = \auth()->user();

            $order = DB::table('boat_order')
                       ->join('users', 'boat_order.user_id', '=', 'users.id')
                       ->select('boat_order.*', 'users.email', 'users.name as username')
                       ->where('boat_order.order_id', $order_id)
                       ->first();

            $hullid = $order->hull_id;
            $oid = "BO" . $order->order_id;
            $brand = $order->mfg;
            $year = $order->year;
            $model = $order->model;
            $dealername = $order->username;
            $dc_id = $order->dc_id;

            $projectname = $hullid . " - " . $oid . " - " . $brand . " " . $year . " " . $model . " - " . $dealername . " - " . $dc_id;


            $models = DB::table('boat_models')
                        ->select('id', 'name', 'retail_price', 'dealer_price', 'boat_id', 'year_id')
                        ->where('id', $order->model_id)->first();

            $jsonData = json_decode($order->data);

            $childproduct = DB::table('boat_order_child_product_trailer_option')
                              ->select('*')
                              ->where('order_id', $order->order_id)
                              ->first();

            $boattrailerid = @$childproduct->child_model_options_id;

            $datanew = [];
            foreach ($jsonData as $u) {
                $datanew[] = $u->id;
            }

            $jsonData = $datanew;
            if (in_array($boattrailerid, $jsonData)) {


            } else {
                $jsonData[] = $boattrailerid;
            }

            if (in_array($boattrailerid, $jsonData)) {


            } else {
                $jsonData[] = $boattrailerid;
            }

            $getBoatInfo = DB::table('boat_models_options_specifications')
                             ->join('boat_models_options', 'boat_models_options.id',
                                 '=',
                                 'boat_models_options_specifications.model_options_id')
                             ->select('boat_models_options_specifications.id',
                                 'boat_models_options_specifications.model_options_id',
                                 'boat_models_options_specifications.description',
                                 'boat_models_options_specifications.take_percent',
                                 'boat_models_options_specifications.dealer_cost',
                                 'boat_models_options_specifications.id',
                                 'boat_models_options.name',
                                 'boat_models_options_specifications.retail_price',
                                 'boat_models_options_specifications.part_number')
                             ->whereIn('boat_models_options_specifications.id', $jsonData)
                             ->orderBy('boat_models_options.ordering', 'ASC')
                             ->orderBy('boat_models_options_specifications.ordering', 'ASC')
                             ->get();

            $result = json_decode($getBoatInfo, true);

            $user_id = $order->user_id;
            $permisson = DB::select("SELECT R.name AS RoleName ,P.id As PermissionID, P.name AS PermissionName FROM model_has_roles ur
                                            INNER JOIN roles R on ur.role_id = R.id
                                            INNER JOIN role_has_permissions rp on R.id = rp.role_id
                                            INNER JOIN permissions P on rp.Permission_id = P.id
                                            WHERE ur.model_id = $user_id and (P.name = 'retail-price' or P.name = 'dealer-price');");

            $user_permission = $permisson[ 0 ]->PermissionName;

            if ($user_permission == "retail-price") {

                $field_name = "retail_price";

            } elseif ($user_permission == "dealer-price") {

                $field_name = "dealer_cost";
            }

            $boatname = $order->mfg;

            $percentage = DB::table('users')->select('*')->where('id', $order->user_id)->first();
            $per = 0;
            $retailpercent = 0;

            $product_percentage = $percentage->product_percentage ?? [];
            $product_retail_percentage = $percentage->product_retail_percentage ?? [];
            $boat_modules = DB::table('boat_modules')
                              ->where('name', 'LIKE', '%' . $boatname . '%')->get()->first();
            $boat_id = $boat_modules->id;
            $per = json_decode(@$product_percentage,true)[$boat_id] ?? 0;
            $retailpercent = json_decode(@$product_retail_percentage,true)[$boat_id] ?? 0;

            $total_final_retail_price = 0;

            $art = [];
            $uselects = json_decode($order->data);
            foreach ($result as $value) {

                $priceDBpercent = ($per / 100) * $value[ 'dealer_cost' ];
                $price = $value[ 'dealer_cost' ] + $priceDBpercent;
                $retailDBpercent = ($retailpercent / 100) * $value[ 'retail_price' ];

                $retailprice = $value[ 'retail_price' ] + $retailDBpercent;

                foreach ($uselects as $uselect) {

                    if ($uselect->id == $value[ 'id' ]) {

                        $dealerPercentold = (float)($uselect->dealer_cost);

                        $retailPercentold = (float)($uselect->retail_price);
                        break;
                    }
                }
                $total_final_retail_price += $retailPercentold;
                $art[ $value[ 'model_options_id' ] ][ $value[ 'name' ] ][] = [
                    'description'     => $value[ 'description' ],
                    'take_percent'    => $value[ 'take_percent' ],
                    //'retail_price' => $value[ 'retail_price' ],
                    'retail_price'    => $retailprice,
                    'oldretail_price' => $retailPercentold,
                    'part_number'     => $value[ 'part_number' ],
                    //  'dealer_cost'  => $value[ 'dealer_cost' ],
                    'oldprice'        => $dealerPercentold,
                    'price'           => $price,
                    'id'              => $value[ 'id' ],
                ];
            }


            $boatarts = [];
            if ($childproduct != "") {

                $childtrailersselecteds = json_decode($childproduct->data);

                $datanew = [];
                foreach ($childtrailersselecteds as $u) {
                    $datanew[] = $u->id;
                }

                $childtrailersselecteds = $datanew;

                $getBoattrailerInfo = DB::table('boat_child_models_options_specifications')
                                        ->join('boat_child_models_options', 'boat_child_models_options.id',
                                            '=',
                                            'boat_child_models_options_specifications.child_model_options_id')
                                        ->select('boat_child_models_options_specifications.id',
                                            'boat_child_models_options_specifications.child_model_options_id',
                                            'boat_child_models_options_specifications.description',
                                            'boat_child_models_options_specifications.take_percent',
                                            'boat_child_models_options_specifications.dealer_cost',
                                            'boat_child_models_options_specifications.id',
                                            'boat_child_models_options.name',
                                            'boat_child_models_options_specifications.retail_price',
                                            'boat_child_models_options_specifications.part_number')
                                        ->whereIn('boat_child_models_options_specifications.id',
                                            $childtrailersselecteds)
                                        ->orderBy('boat_child_models_options.ordering', 'ASC')
                                        ->get();

                $boattrailers = json_decode($getBoattrailerInfo, true);

                $boatarts = [];
                $uselects = json_decode($childproduct->data);
                foreach ($boattrailers as $value) {

                    $priceDBpercent = ($per / 100) * $value[ 'dealer_cost' ];
                    $price = $value[ 'dealer_cost' ] + $priceDBpercent;

                    $retailDBpercent = ($retailpercent / 100) * $value[ 'retail_price' ];

                    $retailprice = $value[ 'retail_price' ] + $retailDBpercent;

                    foreach ($uselects as $uselect) {

                        if ($uselect->id == $value[ 'id' ]) {
                            //   $dealerold = ($per / 100) * (float)$uselect->$field_name;
                            $dealerPercentold = (float)($uselect->dealer_cost);

                            //$retailold = ($retailpercent / 100) * (float)$uselect->retail_price;
                            $retailPercentold = (float)($uselect->retail_price);
                            break;
                        }
                    }

                    $total_final_retail_price += $retailPercentold;
                    $boatarts[ $value[ 'child_model_options_id' ] ][ $value[ 'name' ] ][] = [
                        'description'     => $value[ 'description' ],
                        'take_percent'    => $value[ 'take_percent' ],
                        //'retail_price' => $value[ 'retail_price' ],
                        'retail_price'    => $retailprice,
                        'oldretail_price' => $retailPercentold,
                        'part_number'     => $value[ 'part_number' ],
                        //  'dealer_cost'  => $value[ 'dealer_cost' ],
                        'oldprice'        => $dealerPercentold,
                        'price'           => $price,
                        'id'              => $value[ 'id' ],
                    ];
                }
                $priceDB = DB::table('boat_models_options_specifications')
                             ->select('dealer_cost', 'model_options_id', 'description', 'retail_price')->where('id',
                        $childproduct->child_model_options_id)->get()->first();
                if ($per >= 0) {

                    $priceDBpercent = ($per / 100) * $priceDB->dealer_cost;

                    $newprice = (float)($priceDB->dealer_cost + $priceDBpercent);

                }

                if ($retailpercent >= 0) {

                    $retailDBpercent = ($retailpercent / 100) * $priceDB->retail_price;

                    $newretailprice = $priceDB->retail_price + $retailDBpercent;


                }

                $childtrailersselecteds = json_decode($childproduct->data);

                $basedealerchildprice = $childtrailersselecteds[ 0 ]->base_price_dealer;
                $baseretailchildprice = $childtrailersselecteds[ 0 ]->base_price_retail;

                $totalamount = $order->total_amount - $basedealerchildprice;
                $total_amount = $totalamount + $childproduct->total_amount;
                $order->total_amount = $totalamount + $childproduct->total_amount;

                /*$totalamount = $order->total_amount - $newprice;
                $total_amount = $totalamount + $childproduct->total_amount;
                $order->total_amount = $totalamount + $childproduct->total_amount;*/


            } else {

                $total_amount = $order->total_amount;
            }

            $invoice_id = $order->invoice;
            $invoice = DB::table('invoices')
                         ->select('*')
                         ->where('id', $invoice_id)
                         ->get()->first();
            //$balance_amount = $invoice->amount;

            if ($invoice->master_dealer_price > 0) {

                $total_amount = $invoice->master_dealer_price;

            }


            $user_id = $order->user_id;

            $transactions = DB::table('payment_transactions')
                              ->where('invoice_id', $invoice_id)
                              ->where('user_id', $user_id)->orderBy('date_added', 'asc')->get()->toArray();

            $refundtransactions = DB::table('refund_transactions')
                                    ->where('invoice_id', $invoice_id)
                                    ->where('order_id', $order_id)->get()->toArray();


            $tr = 0;
            $auditems = 0;
            foreach ($transactions as $transaction) {

                if ($transaction->currency == "usd") {
                    $tr += $transaction->amount;
                }
                if ($transaction->currency == "aud") {
                    $auditems += $transaction->amount;
                }
            }
            $balance_amountr = ($total_amount - $tr);
            $rf = 0;
            $rauditemms = 0;
            foreach ($refundtransactions as $refundtransaction) {

                if ($refundtransaction->currency == "usd") {
                    $rf += $refundtransaction->amount;
                }
                if ($refundtransaction->currency == "aud") {
                    $rauditemms += $refundtransaction->amount;
                }

            }
            $aud_diposit = $auditems - $rauditemms;
            $balance_amountre = $balance_amountr + $rf;
            $usd_deposit = $tr - $rf;
            $balance_amount = $balance_amountre;

            /* $invoice = DB::table('invoices')
                          ->select('id', 'created_at', 'due_at', 'invoice_reference', 'amount', 'original_amount',
                              'exchange_rate')
                          ->where('id', $invoice_id)
                          ->get()->first();*/


            //For Invoice Items
            $invoiceItems = DB::table('invoice_items')
                              ->where('order_id', $order_id)->get()->toArray();

            $aitems = 0;
            $audinvoiceitems = 0;
            $aud_gstamount = 0;
            $audinvoiceitemgst = 0;
            $dcinvoicepref = dc_invoice_preferences::where(['order_id' => $order_id, 'type' => 'boat'])->first();
            $preferences = json_decode(@$dcinvoicepref->preferences);
            foreach ($invoiceItems as $addtional_item) {

                if ($addtional_item->currency == "usd") {
                    $aitems += $addtional_item->amount;
                }
                if (@$preferences->showtax == 2) {
                    if ($addtional_item->taxed == 1) {

                        $aud_amount = ($addtional_item->amount * 100) / (100 + 10);
                        $audinvoiceitemgst += $aud_amount;
                        $aud_amount = $aud_amount + ($aud_amount * 0.1);
                        $audinvoiceitems += $aud_amount;
                        $aud_gstamount += $aud_amount;
                    } else {
                        $audinvoiceitems += $addtional_item->amount;
                        $audinvoiceitemgst += $addtional_item->amount;
                    }
                } else {

                    if ($addtional_item->taxed == 1) {

                        $aud_amount = $addtional_item->amount;
                        $audinvoiceitemgst += $addtional_item->amount;
                        $audinvoiceitems += $aud_amount;
                        $aud_gstamount += $aud_amount;
                    } else {
                        $audinvoiceitems += $addtional_item->amount;
                        $audinvoiceitemgst += $addtional_item->amount;
                    }
                    // $audinvoiceitems += $addtional_item->amount;
                }
            }

            $base = json_decode($order->data);

            $basedealerprice = $base[ 0 ]->base_price_dealer;
            $baseretailprice = $base[ 0 ]->base_price_retail;
            $total_final_retail_price = $total_final_retail_price + $baseretailprice;
            $customboatitems = DB::table('boat_order_custom_items')
                                 ->where('order_id', $order_id)->get()->toArray();

            $boatitemstotal = DB::table("boat_order_custom_items")->where('order_id',
                $order_id)->get()->sum("price");

            $total_final_retail_price = $total_final_retail_price + $boatitemstotal;
            $finalValue = $basedealerprice;
            // echo $balance_amount; die;
            $balance_amount = (float)$balance_amount + (float)$aitems;

            $sum = $aitems;
            $total_due = (float)$total_amount + (float)$sum;

            $parentusercheck = User::find($order->user_id);
            $country = DB::table('countries')->select('id', 'name', 'sortname')->where('id',
                $parentusercheck->country)->first();


            if ($parentusercheck->parent_company == 0) {

                $parentid = $order->user_id;
            } else {

                $parentid = $parentusercheck->parent_company;
            }

            $billing = DB::table('users')
                         ->select('users.id', 'users.name as shipping_name', 'address', 'countries.name as country',
                             'state', 'city', 'zip', 'phone', 'first_name', 'last_name', 'business_name')
                         ->join('countries', 'countries.id', '=', 'users.country')
                         ->where(['users.id' => $parentid])->first();


            $shipping = DB::table('users')
                          ->select('users.id', 'users.name  as shipping_name', 'address', 'countries.name as country',
                              'state', 'city', 'zip', 'phone', 'first_name', 'last_name', 'business_name')
                          ->join('countries', 'countries.id', '=', 'users.country')
                          ->where(['users.id' => $parentid])->first();
            $organizationkey = Session::get('organization_key');
            $env = env('AWS_SERVER').'/'.$organizationkey;
            $boats = DB::table('boat_modules')
                       ->where('name', 'LIKE', '%' . $order->mfg . '%')->get()->first();


            $bucketimagelogo = '';
            if (@$boats->boat_logo != "") {
                $imagepath = $env . '/' . $boats->boat_logo;
                $bucketimagelogo = Storage::disk('s3')->temporaryUrl(
                    $imagepath, Carbon::now()->addMinutes(3)
                );
            }

            $country = DB::table('countries')->select('id', 'name', 'sortname')->where('id',
                $parentusercheck->country)->first();

            $dcinvoicepref = dc_invoice_preferences::where(['order_id' => $order_id, 'type' => 'boat'])->first();
            $preferences = json_decode(@$dcinvoicepref->preferences);

            $pdf = PDF::loadView('admindashboard::invoicepdf',
                [
                    'boat'                     => $order,
                    'bottom'                   => $art,
                    'model'                    => $models,
                    'user'                     => $user,
                    'boatarts'                 => $boatarts,
                    'boattrailerid'            => $boattrailerid,
                    'total_due'                => $total_due,
                    'total_amount'             => $total_amount,
                    'aud_diposit'              => $aud_diposit,
                    'sum'                      => $sum,
                    'invoice'                  => $invoice,
                    'usd_deposit'              => $usd_deposit,
                    'balance_amount'           => $balance_amount,
                    'audinvoiceitems'          => $audinvoiceitems,
                    'invoiceItems'             => $invoiceItems,
                    'transactions'             => $transactions,
                    'refundtransactions'       => $refundtransactions,
                    'bucketimagelogo'          => $bucketimagelogo,
                    'country'                  => $country,
                    'parentusercheck'          => $parentusercheck,
                    'shipping'                 => $shipping,
                    'billing'                  => $billing,
                    'brand'                    => $boats,
                    'price'                    => number_format((float)$basedealerprice, 2, '.', ''),
                    'total_final_retail_price' => $total_final_retail_price,
                    'Finalretailprice'         => $baseretailprice,
                    'customboatitems'          => $customboatitems,
                    'preferences'              => $preferences,
                    'aud_gstamount'            => $aud_gstamount,
                    'basedealerprice'          => $basedealerprice,
                    'audinvoiceitemgst'        => $audinvoiceitemgst,


                ]);


            $xeroproject = DB::table('xero_projects')
                             ->select('*')->where('order_id', $order_id)
                             ->get()->first();


            $inid = $xeroproject->invoice_id;


            $xeroapi = DB::table('xero_api_details')
                         ->select('*')->where('id', $xero_id)
                         ->get()->first();
            $xeroTenantId = $xeroapi->tenant_id;
            $tenant_name = $xeroapi->tenant_name;
            $accountcode = "";
            if (strpos($tenant_name, "Wake") !== false) {
                $accountcode = "W4101";
            } elseif (stripos($tenant_name, "ride apac") !== false) {
                $accountcode = "A4101";
            } elseif (strpos($tenant_name, "Australia") !== false) {
                $accountcode = "R4101";
            }

            $config = Configuration::getDefaultConfiguration()->setAccessToken((string)$xeroapi->token);

            $apiInstance = new \XeroAPI\XeroPHP\Api\AccountingApi(
                new Client(),
                $config
            );

            if ($inid == "") {

                $tax = "NO_TAX";
                /*$where = 'Status=="' . \XeroAPI\XeroPHP\Models\Accounting\Account::STATUS_ACTIVE .'" AND Type=="' .  \XeroAPI\XeroPHP\Models\Accounting\Account::BANK_ACCOUNT_TYPE_BANK . '"';
                $getAccount = $apiInstance->getAccounts($xeroTenantId, null, $where);
                $accountId = $getAccount->getAccounts()[0]->getAccountId();
                $accountCode = $getAccount->getAccounts()[0]->getCode();

                echo $accountCode; die;*/


                $contactId = $xeroproject->contact_id;
                $contact = new \XeroAPI\XeroPHP\Models\Accounting\Contact;
                $contact->setContactId($contactId);

                $projectNo = $xeroproject->project_id;
                $lineItemTracking = new \XeroAPI\XeroPHP\Models\Accounting\LineItemTracking;
                $lineItemTracking->setTrackingCategoryID("00000000-0000-0000-0000-000000000000");
                $lineItemTracking->setOption($projectNo);
                $lineItemTrackings = [];
                array_push($lineItemTrackings, $lineItemTracking);
                $digits = 9;
                $lineitems = [];
                if ($currency == "USD") {
                    $lineitem = new \XeroAPI\XeroPHP\Models\Accounting\LineItem;
                    $lineitem->setDescription($order->mfg . ' ' . $order->year . ' ' . $order->model . "- Base Price")
                             ->setQuantity(1)
                             ->setUnitAmount($basedealerprice)
                             ->setTaxType("EXEMPTOUTPUT")
                        //->setAccountCode(random_int( 10 ** ( $digits - 1 ), ( 10 ** $digits ) - 1))
                             ->setAccountCode($accountcode)
                             ->setTracking($lineItemTrackings);

                    array_push($lineitems, $lineitem);

                    $lineitem = new \XeroAPI\XeroPHP\Models\Accounting\LineItem;
                    $lineitem->setDescription($order->mfg . ' ' . $order->year . ' ' . $order->model . "- Manufacturer Options Total")
                             ->setQuantity(1)
                             ->setUnitAmount($total_amount - $basedealerprice)
                             ->setTaxType("EXEMPTOUTPUT")
                        //->setAccountCode(random_int( 10 ** ( $digits - 1 ), ( 10 ** $digits ) - 1))
                             ->setAccountCode($accountcode)
                             ->setTracking($lineItemTrackings);

                    array_push($lineitems, $lineitem);


                    $lineitem = new \XeroAPI\XeroPHP\Models\Accounting\LineItem;
                    $lineitem->setDescription("Sub Total ")
                             ->setQuantity(1)
                             ->setUnitAmount($sum)
                             ->setTaxType("EXEMPTOUTPUT")
                        //->setAccountCode(random_int( 10 ** ( $digits - 1 ), ( 10 ** $digits ) - 1))
                             ->setAccountCode($accountcode)
                             ->setTracking($lineItemTrackings);

                    array_push($lineitems, $lineitem);


                }
                if ($currency == "AUD") {

                    if (@$preferences->showtax == 2) {
                        $tax_rate = "EXEMPTOUTPUT";

                    } else {


                        $tax_rate = "OUTPUT";
                    }
                    $lineitem = new \XeroAPI\XeroPHP\Models\Accounting\LineItem;
                    $audbaseprice = ($price / $invoice->exchange_rate);
                    $lineitem->setDescription("AUD " . $order->mfg . ' ' . $order->year . ' ' . $order->model . "- Base Price")
                             ->setQuantity(1)
                             ->setUnitAmount($audbaseprice)
                             ->setTaxType($tax_rate)
                        //->setAccountCode(random_int( 10 ** ( $digits - 1 ), ( 10 ** $digits ) - 1))
                             ->setAccountCode($accountcode)
                             ->setTracking($lineItemTrackings);

                    array_push($lineitems, $lineitem);

                    $lineitem = new \XeroAPI\XeroPHP\Models\Accounting\LineItem;
                    $audmanf = (($total_due - $price) / $invoice->exchange_rate);
                    $lineitem->setDescription("AUD " . $order->mfg . ' ' . $order->year . ' ' . $order->model . "- Manufacturer Options Total")
                             ->setQuantity(1)
                             ->setUnitAmount($audmanf)
                             ->setTaxType($tax_rate)
                        //->setAccountCode(random_int( 10 ** ( $digits - 1 ), ( 10 ** $digits ) - 1))
                             ->setAccountCode($accountcode)
                             ->setTracking($lineItemTrackings);

                    array_push($lineitems, $lineitem);


                    $lineitem = new \XeroAPI\XeroPHP\Models\Accounting\LineItem;
                    $lineitem->setDescription("AUD Sub Total ")
                             ->setQuantity(1)
                             ->setUnitAmount($audinvoiceitems)
                             ->setTaxType($tax_rate)
                        //->setAccountCode(random_int( 10 ** ( $digits - 1 ), ( 10 ** $digits ) - 1))
                             ->setAccountCode($accountcode)
                             ->setTracking($lineItemTrackings);

                    array_push($lineitems, $lineitem);


                    $aud_con = ($total_due / $invoice->exchange_rate);
                    $aud_gst = ($aud_con + $audinvoiceitems) * 0.1;
                    $lineitem = new \XeroAPI\XeroPHP\Models\Accounting\LineItem;
                    $lineitem->setDescription("AUD GST ")
                             ->setQuantity(1)
                             ->setUnitAmount($aud_gst)
                             ->setTaxType($tax_rate)
                        //->setAccountCode(random_int( 10 ** ( $digits - 1 ), ( 10 ** $digits ) - 1))
                             ->setAccountCode($accountcode)
                             ->setTracking($lineItemTrackings);

                    array_push($lineitems, $lineitem);



                    if (@$preferences->showtax == 2) {
                        $tax = "INCLUSIVE";
                    } else {

                        $tax = "EXCLUSIVE";
                    }
                }
                $arr_invoices = [];

                $invoice_1 = new \XeroAPI\XeroPHP\Models\Accounting\Invoice;
                $invoice_1->setReference($projectname)
                    // ->setDueDate(date('Y-m-d'))
                          ->setDate($invoice->created_at)
                          ->setDueDate(date($invoice->due_at))
                          ->setInvoiceNumber("BO" . $order_id)
                          ->setCurrencyCode($currency)
                          ->setContact($contact)
                          ->setLineItems($lineitems)
                    //->setStatus(\XeroAPI\XeroPHP\Models\Accounting\Invoice::STATUS_DRAFT)
                          ->setStatus(\XeroAPI\XeroPHP\Models\Accounting\Invoice::STATUS_AUTHORISED)
                          ->setType(\XeroAPI\XeroPHP\Models\Accounting\Invoice::TYPE_ACCREC);
                //->setLineAmountTypes(\XeroAPI\XeroPHP\Models\Accounting\LineAmountTypes::NO_TAX);

                if ($tax == "INCLUSIVE") {
                    $invoice_1->setLineAmountTypes(\XeroAPI\XeroPHP\Models\Accounting\LineAmountTypes::INCLUSIVE);
                }
                if ($tax == "EXCLUSIVE") {
                    $invoice_1->setLineAmountTypes(\XeroAPI\XeroPHP\Models\Accounting\LineAmountTypes::EXCLUSIVE);
                }
                if ($tax == "NO_TAX") {
                    $invoice_1->setLineAmountTypes(\XeroAPI\XeroPHP\Models\Accounting\LineAmountTypes::NO_TAX);
                }
                array_push($arr_invoices, $invoice_1);

                $invoices = new \XeroAPI\XeroPHP\Models\Accounting\Invoices;
                $invoices->setInvoices($arr_invoices);

                $result = $apiInstance->createInvoices($xeroTenantId, $invoices);
                $in_id = $result->getInvoices()[ 0 ]->getInvoiceId();

                /* $attachmentname = "BO".$order_id;
                 //$attachmentname = $pdf->output();
                 $includeOnline = true;

                 try {
                     $uploadattachment = $apiInstance->createInvoiceAttachmentByFileName($xeroTenantId, $in_id, $attachmentname, $pdf->output(), $includeOnline, "");
                 } catch (Exception $e) {
                     echo 'Exception when calling AccountingApi->createInvoiceAttachmentByFileName: ', $e->getMessage(), PHP_EOL;
                 }*/

                DB::update('update xero_projects set invoice_id=? where order_id = ?',
                    [

                        $in_id,
                        $order_id
                    ]);

                $attachmentname = "BO" . $order_id . ".pdf";
                //$attachmentname = $pdf->output();
                $content = $pdf->download()->getOriginalContent();
                $pdf->save(public_path($attachmentname));
                //Storage::put(public_path($attachmentname),$content) ;
                $includeOnline = true;
                $filename = public_path($attachmentname);
                $handle = fopen($filename, "r");
                $contents = fread($handle, filesize($filename));
                fclose($handle);

                try {
                    $uploadattachment = $apiInstance->createInvoiceAttachmentByFileName($xeroTenantId, $in_id,
                        $attachmentname, $contents, $includeOnline);

                } catch (Exception $e) {
                    echo 'Exception when calling AccountingApi->createInvoiceAttachmentByFileName: ', $e->getMessage(), PHP_EOL;
                }

                unlink($filename);

            } else {
                $unitdp = 4;
                $tax = "NO_TAX";
                $invoc = $apiInstance->getInvoice($xeroTenantId, $inid, $unitdp);

                $existingInvoice = $invoc->getInvoices()[ 0 ];

                $contactId = $xeroproject->contact_id;
                $contact = new \XeroAPI\XeroPHP\Models\Accounting\Contact;
                $contact->setContactId($contactId);

                $projectNo = $xeroproject->project_id;
                $lineItemTracking = new \XeroAPI\XeroPHP\Models\Accounting\LineItemTracking;
                $lineItemTracking->setTrackingCategoryID("00000000-0000-0000-0000-000000000000");
                $lineItemTracking->setOption($projectNo);
                $lineItemTrackings = [];
                array_push($lineItemTrackings, $lineItemTracking);
                $digits = 9;
                $lineitems = [];
                if ($currency == "USD") {
                    $lineitem = new \XeroAPI\XeroPHP\Models\Accounting\LineItem;
                    $lineitem->setDescription($order->mfg . ' ' . $order->year . ' ' . $order->model . "- Base Price")
                             ->setQuantity(1)
                             ->setUnitAmount($basedealerprice)
                             ->setTaxType("EXEMPTOUTPUT")
                        //->setAccountCode(random_int( 10 ** ( $digits - 1 ), ( 10 ** $digits ) - 1))
                             ->setAccountCode($accountcode)
                             ->setTracking($lineItemTrackings);

                    array_push($lineitems, $lineitem);

                    $lineitem = new \XeroAPI\XeroPHP\Models\Accounting\LineItem;
                    $lineitem->setDescription($order->mfg . ' ' . $order->year . ' ' . $order->model . "- Manufacturer Options Total")
                             ->setQuantity(1)
                             ->setUnitAmount($total_amount - $basedealerprice)
                             ->setTaxType("EXEMPTOUTPUT")
                        //->setAccountCode(random_int( 10 ** ( $digits - 1 ), ( 10 ** $digits ) - 1))
                             ->setAccountCode($accountcode)
                             ->setTracking($lineItemTrackings);

                    array_push($lineitems, $lineitem);


                    $lineitem = new \XeroAPI\XeroPHP\Models\Accounting\LineItem;
                    $lineitem->setDescription("Sub Total ")
                             ->setQuantity(1)
                             ->setUnitAmount($sum)
                             ->setTaxType("EXEMPTOUTPUT")
                        //->setAccountCode(random_int( 10 ** ( $digits - 1 ), ( 10 ** $digits ) - 1))
                             ->setAccountCode($accountcode)
                             ->setTracking($lineItemTrackings);

                    array_push($lineitems, $lineitem);


                }
                if ($currency == "AUD") {

                    if (@$preferences->showtax == 2) {
                        $tax_rate = "EXEMPTOUTPUT";

                    } else {


                        $tax_rate = "OUTPUT";
                    }
                    $lineitem = new \XeroAPI\XeroPHP\Models\Accounting\LineItem;
                    $audbaseprice = ($price / $invoice->exchange_rate);
                    $lineitem->setDescription("AUD " . $order->mfg . ' ' . $order->year . ' ' . $order->model . "- Base Price")
                             ->setQuantity(1)
                             ->setUnitAmount($audbaseprice)
                             ->setTaxType("EXEMPTOUTPUT")
                        //->setAccountCode(random_int( 10 ** ( $digits - 1 ), ( 10 ** $digits ) - 1))
                             ->setAccountCode($accountcode)
                             ->setTracking($lineItemTrackings);

                    array_push($lineitems, $lineitem);

                    $lineitem = new \XeroAPI\XeroPHP\Models\Accounting\LineItem;
                    $audmanf = (($total_due - $price) / $invoice->exchange_rate);
                    $lineitem->setDescription("AUD " . $order->mfg . ' ' . $order->year . ' ' . $order->model . "- Manufacturer Options Total")
                             ->setQuantity(1)
                             ->setUnitAmount($audmanf)
                             ->setTaxType("EXEMPTOUTPUT")
                        //->setAccountCode(random_int( 10 ** ( $digits - 1 ), ( 10 ** $digits ) - 1))
                             ->setAccountCode($accountcode)
                             ->setTracking($lineItemTrackings);

                    array_push($lineitems, $lineitem);


                    $lineitem = new \XeroAPI\XeroPHP\Models\Accounting\LineItem;
                    $lineitem->setDescription("AUD Sub Total ")
                             ->setQuantity(1)
                             ->setUnitAmount($audinvoiceitems)
                             ->setTaxType("EXEMPTOUTPUT")
                        //->setAccountCode(random_int( 10 ** ( $digits - 1 ), ( 10 ** $digits ) - 1))
                             ->setAccountCode($accountcode)
                             ->setTracking($lineItemTrackings);

                    array_push($lineitems, $lineitem);


                    $aud_con = ($total_due / $invoice->exchange_rate);
                    $aud_gst = ($aud_con + $audinvoiceitems) * 0.1;
                    $lineitem = new \XeroAPI\XeroPHP\Models\Accounting\LineItem;
                    $lineitem->setDescription("AUD GST ")
                             ->setQuantity(1)
                             ->setUnitAmount($aud_gst)
                             ->setTaxType("EXEMPTOUTPUT")
                        //->setAccountCode(random_int( 10 ** ( $digits - 1 ), ( 10 ** $digits ) - 1))
                             ->setAccountCode($accountcode)
                             ->setTracking($lineItemTrackings);

                    array_push($lineitems, $lineitem);
                    if (@$preferences->showtax == 2) {
                        $tax = "INCLUSIVE";
                    } else {

                        $tax = "EXCLUSIVE";
                    }

                }
                $arr_invoices = [];

                $invoice_1 = new \XeroAPI\XeroPHP\Models\Accounting\Invoice;
                $invoice_1->setReference($projectname)
                    // ->setDueDate(date('Y-m-d'))
                          ->setDate($invoice->created_at)
                          ->setDueDate(date($invoice->due_at))
                          ->setInvoiceNumber("BO" . $order_id)
                          ->setCurrencyCode($currency)
                          ->setContact($contact)
                          ->setLineItems($lineitems)
                          ->setStatus(\XeroAPI\XeroPHP\Models\Accounting\Invoice::STATUS_AUTHORISED)
                          ->setType(\XeroAPI\XeroPHP\Models\Accounting\Invoice::TYPE_ACCREC);
                //->setLineAmountTypes(\XeroAPI\XeroPHP\Models\Accounting\LineAmountTypes::NO_TAX);

                if ($tax == "INCLUSIVE") {
                    $invoice_1->setLineAmountTypes(\XeroAPI\XeroPHP\Models\Accounting\LineAmountTypes::INCLUSIVE);
                }
                if ($tax == "EXCLUSIVE") {
                    $invoice_1->setLineAmountTypes(\XeroAPI\XeroPHP\Models\Accounting\LineAmountTypes::EXCLUSIVE);
                }
                if ($tax == "NO_TAX") {
                    $invoice_1->setLineAmountTypes(\XeroAPI\XeroPHP\Models\Accounting\LineAmountTypes::NO_TAX);
                }
                array_push($arr_invoices, $invoice_1);

                array_push($arr_invoices, $existingInvoice);

                $invoices = new \XeroAPI\XeroPHP\Models\Accounting\Invoices;
                $invoices->setInvoices($arr_invoices);

                $result = $apiInstance->updateOrCreateInvoices($xeroTenantId, $invoices);
                $totallineitems = 0;
                foreach ($result->getInvoices()[ 0 ]->getLineItems() as $lineItem) {

                    $totallineitems = $totallineitems + $lineItem->getUnitAmount();
                }


                $attachmentname = "BO" . $order_id . ".pdf";
                //$attachmentname = $pdf->output();
                $content = $pdf->download()->getOriginalContent();
                $pdf->save(public_path($attachmentname));
                //Storage::put(public_path($attachmentname),$content) ;
                $includeOnline = true;
                $filename = public_path($attachmentname);
                $handle = fopen($filename, "r");
                $contents = fread($handle, filesize($filename));
                fclose($handle);

                try {
                    //$uploadattachment = $apiInstance->createInvoiceAttachmentByFileName($xeroTenantId, $inid, $attachmentname, $contents, $includeOnline, "");
                    $uploadattachment = $apiInstance->updateInvoiceAttachmentByFileName($xeroTenantId, $inid,
                        $attachmentname, $contents, md5(uniqid(rand(), true)));
                } catch (Exception $e) {
                    echo 'Exception when calling AccountingApi->createInvoiceAttachmentByFileName: ', $e->getMessage(), PHP_EOL;
                }
            }

            unlink($filename);

            if (@$totallineitems != $total_amount) {
                $check = \request()->session()->flash('danger', 'Sent to Xero not Successful.');
            } else {

                $check = \request()->session()->flash('success', 'Sent to Xero Successfully.');
            }

            return response()->json($request);

        }

    }


    public function invoicepartsendtoxero(Request $request)
    {
        if ($request->ajax()) {

            $order_id = $request->order_id;
            $xero_id = $request->xero_id;
            $currency = $request->currency;


            $user = \auth()->user();

            $partorder = DB::table('part_order')
                           ->join('users', 'part_order.user_id', '=', 'users.id')
                           ->select('part_order.*', 'users.email', 'users.name as username')
                           ->where('part_order.order_id', $order_id)
                           ->first();


            $oid = "PO" . $partorder->order_id;
            $brand = $partorder->manufacturer_name;
            $year = $partorder->year;
            $model = $partorder->model;
            $dealername = $partorder->username;
            $dc_id = $partorder->dc_order;

            $projectname = $oid . " - " . $brand . " " . $year . " " . $model . " - " . $dealername . " - " . $dc_id;


            $partOption = DB::table('part_order_option')
                            ->leftJoin('part_catalog_description', function ($join) {
                                $join->on('part_order_option.part_option_id', '=', 'part_catalog_description.id');

                            })
                            ->select('part_order_option.id', 'part_order_option.part_id',
                                'part_catalog_description.part_description', 'part_catalog_description.mfg_part',
                                'part_order_option.qty', 'part_order_option.qty_ship', 'part_catalog_description.uom',
                                'part_catalog_description.note', 'part_order_option.price',
                                'part_order_option.shipping', 'part_order_option.inv', 'part_order_option.year_id',
                                'part_order_option.model_id', 'part_catalog_description.image',
                                'part_order_option.part_option_id')->selectRaw('part_order_option.price*part_order_option.qty as sub_total')
                            ->where('part_order_option.part_id', $order_id)->get();

            $total_parts = 0;
            foreach ($partOption as $partoption) {
                $total_parts = $total_parts + $partoption->sub_total;


            }

            $customparts = DB::table('parts_custom')->select('*')
                             ->selectRaw('parts_custom.price*parts_custom.qty as sub_total')
                             ->where('order_id', $order_id)->get()->toArray();

            if (is_array($customparts)) {
                foreach ($customparts as $custompart) {

                    $total_parts = $total_parts + $custompart->sub_total;

                }
            }

            $data = json_decode($partorder->data, true);

            $shipping_costs = DB::table('part_shipping_cost')->select('part_shipping_cost.*',
                'users.name')->join('users', 'part_shipping_cost.created_by', '=', 'users.id')
                                ->where('part_shipping_cost.part_id', $order_id)
                //  ->whereIn('warranty_shipping_cost.created_by', $userids)
                                ->get()->toArray();

            $total_shipping_cost = 0;
            if (count($shipping_costs) > 0) {


                foreach ($shipping_costs as $shipping_cost) {

                    $total_shipping_cost = $total_shipping_cost + $shipping_cost->cost;
                }
            }

            $total_amount = $total_parts + $total_shipping_cost;

            $invoice = DB::table('part_invoice')
                         ->select('*')
                         ->where('order_id', $order_id)
                         ->get()->first();

            if ($invoice) {
                $transactions = DB::table('part_transactions')
                                  ->where('invoice_id', $invoice->id)
                                  ->get()->toArray();

                $refundtransactions = DB::table('part_refund_transactions')
                                        ->where('invoice_id', $invoice->id)
                                        ->where('order_id', $order_id)->get()->toArray();

                $tr = 0;
                $auditems = 0;
                foreach ($transactions as $transaction) {

                    if ($transaction->currency == "usd") {
                        $tr += $transaction->amount;
                    }
                    if ($transaction->currency == "aud") {
                        $auditems += $transaction->amount;
                    }
                }
                $balance_amountr = ($total_amount - $tr);
                $rf = 0;
                $rauditemms = 0;
                foreach ($refundtransactions as $refundtransaction) {

                    if ($refundtransaction->currency == "usd") {
                        $rf += $refundtransaction->amount;
                    }
                    if ($refundtransaction->currency == "aud") {
                        $rauditemms += $refundtransaction->amount;
                    }

                }
                $aud_diposit = $auditems - $rauditemms;
                $balance_amountre = $balance_amountr + $rf;
                $usd_deposit = $tr - $rf;
                $balance_amount = $balance_amountre;
            } else {

                $balance_amount = $total_amount;
                $transactions = array();
                $refundtransactions = array();
            }

            $deposit = $total_amount - $balance_amount;
            $organizationkey = Session::get('organization_key');
            $env = env('AWS_SERVER').'/'.$organizationkey;
            $boats = DB::table('part_manufacturer')
                       ->where('name', 'LIKE', '%' . $partorder->manufacturer_name . '%')->get()->first();

            $bucketimagelogo = '';
            if ($boats->part_logo != "") {
                $imagepath = $env . '/partslogo/' . $boats->part_logo;
                $bucketimagelogo = Storage::disk('s3')->temporaryUrl(
                    $imagepath, Carbon::now()->addMinutes(3)
                );
            }
            $parentusercheck = User::find($partorder->user_id);
            $country = DB::table('countries')->select('id', 'name', 'sortname')->where('id',
                $parentusercheck->country)->first();


            if ($parentusercheck->parent_company == 0) {

                $parentid = $partorder->user_id;
            } else {

                $parentid = $parentusercheck->parent_company;
            }
            $billing = DB::table('users')
                         ->select('users.id', 'users.name as shipping_name', 'address', 'countries.name as country',
                             'state', 'city', 'zip', 'phone')
                         ->join('countries', 'countries.id', '=', 'users.country')
                         ->where(['users.id' => $parentid])->first();


            if ($partorder->shipping == 0) {
                $shipping = DB::table('users')
                              ->select('users.id', 'users.name  as shipping_name', 'address',
                                  'countries.name as country',
                                  'state', 'city', 'zip', 'phone')
                              ->join('countries', 'countries.id', '=', 'users.country')
                              ->where(['users.id' => $parentid])->first();
            } else {

                $shipping = DB::table('users_shipping_address')
                              ->select('users_shipping_address.id', 'user_id', 'shipping_name', 'address',
                                  'city', 'state',
                                  'countries.name as country', 'users_shipping_address.method',
                                  'zip', 'phone', 'carrier', 'comment', 'default')
                              ->join('countries', 'countries.id', '=', 'users_shipping_address.country')
                              ->join('shipping_method', 'shipping_method.id', '=',
                                  'users_shipping_address.method')
                              ->where([
                                  //    'users_shipping_address.user_id' => $parentid,
                                  'users_shipping_address.id' => $partorder->shipping
                              ])->first();
            }

            $user = \auth()->user();

            $invoice = DB::table('part_invoice')
                         ->select('*')
                         ->where('order_id', $order_id)
                         ->get()->first();

            $dcinvoicepref = dc_invoice_preferences::where(['order_id' => $order_id, 'type' => 'part'])->first();
            $preferences = json_decode(@$dcinvoicepref->preferences);

            $pdf = PDF::loadView('parts.admin-dashboard.invoicepdf',
                [
                    'order'               => $partorder,
                    'part_option'         => $partOption,
                    'data'                => $data,
                    'total_cost'          => $total_amount,
                    'balance_amount'      => $balance_amount,
                    'transactions'        => $transactions,
                    'refundtransactions'  => $refundtransactions,
                    'deposit'             => $deposit,
                    'shipping_costs'      => $shipping_costs,
                    'total_shipping_cost' => $total_shipping_cost,
                    'bucketimagelogo'     => $bucketimagelogo,
                    'country'             => $country,
                    'parentusercheck'     => $parentusercheck,
                    'user'                => $user,
                    'shipping'            => $shipping,
                    'billing'             => $billing,
                    'brand'               => $boats,
                    'invoice'             => $invoice,
                    'total_parts'         => $total_parts,
                    'aud_diposit'         => $aud_diposit,
                    'preferences'         => $preferences,
                ]);


            $xeroproject = DB::table('xeropart_projects')
                             ->select('*')->where('order_id', $order_id)
                             ->get()->first();


            $inid = $xeroproject->invoice_id;


            $xeroapi = DB::table('xero_api_details')
                         ->select('*')->where('id', $xero_id)
                         ->get()->first();
            $xeroTenantId = $xeroapi->tenant_id;
            $tenant_name = $xeroapi->tenant_name;
            $accountcode = "";
            if (strpos($tenant_name, "Wake") !== false) {
                $accountcode = "W4101";
            } elseif (stripos($tenant_name, "ride apac") !== false) {
                $accountcode = "A4101";
            } elseif (strpos($tenant_name, "Australia") !== false) {
                $accountcode = "R4101";
            }

            $config = Configuration::getDefaultConfiguration()->setAccessToken((string)$xeroapi->token);

            $apiInstance = new \XeroAPI\XeroPHP\Api\AccountingApi(
                new Client(),
                $config
            );

            if ($inid == "") {

                $tax = "NO_TAX";
                /*$where = 'Status=="' . \XeroAPI\XeroPHP\Models\Accounting\Account::STATUS_ACTIVE .'" AND Type=="' .  \XeroAPI\XeroPHP\Models\Accounting\Account::BANK_ACCOUNT_TYPE_BANK . '"';
                $getAccount = $apiInstance->getAccounts($xeroTenantId, null, $where);
                $accountId = $getAccount->getAccounts()[0]->getAccountId();
                $accountCode = $getAccount->getAccounts()[0]->getCode();

                echo $accountCode; die;*/


                $contactId = $xeroproject->contact_id;
                $contact = new \XeroAPI\XeroPHP\Models\Accounting\Contact;
                $contact->setContactId($contactId);

                $projectNo = $xeroproject->project_id;
                $lineItemTracking = new \XeroAPI\XeroPHP\Models\Accounting\LineItemTracking;
                $lineItemTracking->setTrackingCategoryID("00000000-0000-0000-0000-000000000000");
                $lineItemTracking->setOption($projectNo);
                $lineItemTrackings = [];
                array_push($lineItemTrackings, $lineItemTracking);
                $digits = 9;
                $lineitems = [];
                if ($currency == "USD") {


                    foreach ($partOption as $key => $part) {
                        $lineitem = new \XeroAPI\XeroPHP\Models\Accounting\LineItem;
                        $lineitem->setDescription($part->part_description)
                                 ->setQuantity($part->qty)
                                 ->setUnitAmount($part->price)
                                 ->setTaxType("EXEMPTOUTPUT")
                            //->setAccountCode(random_int( 10 ** ( $digits - 1 ), ( 10 ** $digits ) - 1))
                                 ->setAccountCode($accountcode)
                                 ->setTracking($lineItemTrackings);

                        array_push($lineitems, $lineitem);
                    }


                    foreach ($customparts as $key => $part) {
                        $lineitem = new \XeroAPI\XeroPHP\Models\Accounting\LineItem;
                        $lineitem->setDescription($part->part_description)
                                 ->setQuantity($part->qty)
                                 ->setUnitAmount($part->price)
                                 ->setTaxType("EXEMPTOUTPUT")
                            //->setAccountCode(random_int( 10 ** ( $digits - 1 ), ( 10 ** $digits ) - 1))
                                 ->setAccountCode($accountcode)
                                 ->setTracking($lineItemTrackings);

                        array_push($lineitems, $lineitem);
                    }


                    foreach ($shipping_costs as $shipping_cost) {


                        $lineitem = new \XeroAPI\XeroPHP\Models\Accounting\LineItem;
                        $lineitem->setDescription($shipping_cost->description)
                                 ->setQuantity(1)
                                 ->setUnitAmount($shipping_cost->cost)
                                 ->setTaxType("EXEMPTOUTPUT")
                            //->setAccountCode(random_int( 10 ** ( $digits - 1 ), ( 10 ** $digits ) - 1))
                                 ->setAccountCode($accountcode)
                                 ->setTracking($lineItemTrackings);

                        array_push($lineitems, $lineitem);
                    }


                }
                if ($currency == "AUD") {

                    if (@$preferences->showtax == 2) {
                        $tax_rate = "EXEMPTOUTPUT";

                    } else {


                        $tax_rate = "OUTPUT";
                    }

                    foreach ($partOption as $key => $part) {

                        $aud_parts = (($part->price) / $invoice->exchange_rate);

                        if (@$preferences->showtax == 2) {
                            $aud_parts = ($aud_parts * 100) / (100 + 10);
                            // $aud_con = $aud_con;

                        } else {

                            $aud_parts = $aud_parts;

                        }

                        $lineitem = new \XeroAPI\XeroPHP\Models\Accounting\LineItem;
                        $lineitem->setDescription($part->part_description)
                                 ->setQuantity($part->qty)
                                 ->setUnitAmount($aud_parts)
                                 ->setTaxType($tax_rate)
                            //->setAccountCode(random_int( 10 ** ( $digits - 1 ), ( 10 ** $digits ) - 1))
                                 ->setAccountCode($accountcode)
                                 ->setTracking($lineItemTrackings);

                        array_push($lineitems, $lineitem);
                    }

                    foreach ($customparts as $key => $part) {
                        $lineitem = new \XeroAPI\XeroPHP\Models\Accounting\LineItem;
                        $lineitem->setDescription($part->part_description)
                                 ->setQuantity($part->qty)
                                 ->setUnitAmount($part->price / $invoice->exchange_rate)
                                 ->setTaxType($tax_rate)
                            //->setAccountCode(random_int( 10 ** ( $digits - 1 ), ( 10 ** $digits ) - 1))
                                 ->setAccountCode($accountcode)
                                 ->setTracking($lineItemTrackings);

                        array_push($lineitems, $lineitem);
                    }


                    foreach ($shipping_costs as $shipping_cost) {


                        $aud_shipping = (($shipping_cost->cost) / $invoice->exchange_rate);

                        /*if(@$preferences->showtax == 2)
                        {
                            $aud_shipping = ($aud_shipping*100)/(100+10);
                            // $aud_con = $aud_con;
                        }else{

                            $aud_shipping = $aud_shipping;
                        }*/
                        $lineitem = new \XeroAPI\XeroPHP\Models\Accounting\LineItem;
                        $lineitem->setDescription($shipping_cost->description)
                                 ->setQuantity(1)
                                 ->setUnitAmount($aud_shipping)
                                 ->setTaxType($tax_rate)
                            //->setAccountCode(random_int( 10 ** ( $digits - 1 ), ( 10 ** $digits ) - 1))
                                 ->setAccountCode($accountcode)
                                 ->setTracking($lineItemTrackings);

                        array_push($lineitems, $lineitem);
                    }


                    /*    $lineitem = new \XeroAPI\XeroPHP\Models\Accounting\LineItem;
                        $lineitem->setDescription("Shipping Total ")
                                 ->setQuantity(1)
                                 ->setUnitAmount($aud_shipping)
                                 ->setTaxType("EXEMPTOUTPUT")
                            //->setAccountCode(random_int( 10 ** ( $digits - 1 ), ( 10 ** $digits ) - 1))
                                 ->setAccountCode($accountcode)
                                 ->setTracking($lineItemTrackings);

                        array_push($lineitems, $lineitem);*/


                    $aud_con = (($total_parts + $total_shipping_cost) / $invoice->exchange_rate);
                    /* $aud_gst = ($aud_con) * 0.1;
                     $lineitem = new \XeroAPI\XeroPHP\Models\Accounting\LineItem;
                     $lineitem->setDescription("AUD GST ")
                              ->setQuantity(1)
                              ->setUnitAmount($aud_gst)
                              ->setTaxType("EXEMPTOUTPUT")
                         //->setAccountCode(random_int( 10 ** ( $digits - 1 ), ( 10 ** $digits ) - 1))
                              ->setAccountCode($accountcode)
                              ->setTracking($lineItemTrackings);

                     array_push($lineitems, $lineitem);*/

                    if (@$preferences->showtax == 2) {
                        $tax = "INCLUSIVE";
                    } else {

                        $tax = "EXCLUSIVE";
                    }

                }

                $arr_invoices = [];

                $invoice_1 = new \XeroAPI\XeroPHP\Models\Accounting\Invoice;
                $invoice_1->setReference($projectname)
                    // ->setDueDate(date('Y-m-d'))
                          ->setDate($invoice->created_at)
                          ->setDueDate(date($invoice->due_at))
                          ->setInvoiceNumber("PO" . $order_id)
                          ->setCurrencyCode($currency)
                          ->setContact($contact)
                          ->setLineItems($lineitems)
                          ->setStatus(\XeroAPI\XeroPHP\Models\Accounting\Invoice::STATUS_AUTHORISED)
                          ->setType(\XeroAPI\XeroPHP\Models\Accounting\Invoice::TYPE_ACCREC);
                //->setLineAmountTypes(\XeroAPI\XeroPHP\Models\Accounting\LineAmountTypes::$tax);
                if ($tax == "INCLUSIVE") {
                    $invoice_1->setLineAmountTypes(\XeroAPI\XeroPHP\Models\Accounting\LineAmountTypes::INCLUSIVE);
                }
                if ($tax == "EXCLUSIVE") {
                    $invoice_1->setLineAmountTypes(\XeroAPI\XeroPHP\Models\Accounting\LineAmountTypes::EXCLUSIVE);
                }
                if ($tax == "NO_TAX") {
                    $invoice_1->setLineAmountTypes(\XeroAPI\XeroPHP\Models\Accounting\LineAmountTypes::NO_TAX);
                }
                array_push($arr_invoices, $invoice_1);

                $invoices = new \XeroAPI\XeroPHP\Models\Accounting\Invoices;
                $invoices->setInvoices($arr_invoices);

                $result = $apiInstance->createInvoices($xeroTenantId, $invoices);
                $in_id = $result->getInvoices()[ 0 ]->getInvoiceId();

                /* $attachmentname = "BO".$order_id;
                 //$attachmentname = $pdf->output();
                 $includeOnline = true;

                 try {
                     $uploadattachment = $apiInstance->createInvoiceAttachmentByFileName($xeroTenantId, $in_id, $attachmentname, $pdf->output(), $includeOnline, "");
                 } catch (Exception $e) {
                     echo 'Exception when calling AccountingApi->createInvoiceAttachmentByFileName: ', $e->getMessage(), PHP_EOL;
                 }*/

                DB::update('update xeropart_projects set invoice_id=? where order_id = ?',
                    [

                        $in_id,
                        $order_id
                    ]);

                $attachmentname = "PO" . $order_id . ".pdf";
                //$attachmentname = $pdf->output();
                $content = $pdf->download()->getOriginalContent();
                $pdf->save(public_path($attachmentname));
                //Storage::put(public_path($attachmentname),$content) ;
                $includeOnline = true;
                $filename = public_path($attachmentname);
                $handle = fopen($filename, "r");
                $contents = fread($handle, filesize($filename));
                fclose($handle);

                try {
                    $uploadattachment = $apiInstance->createInvoiceAttachmentByFileName($xeroTenantId, $in_id,
                        $attachmentname, $contents, $includeOnline, "");

                } catch (Exception $e) {
                    echo 'Exception when calling AccountingApi->createInvoiceAttachmentByFileName: ', $e->getMessage(), PHP_EOL;
                }

                unlink($filename);

            } else {
                $unitdp = 4;
                $tax = "NO_TAX";
                $invoc = $apiInstance->getInvoice($xeroTenantId, $inid, $unitdp);

                $existingInvoice = $invoc->getInvoices()[ 0 ];

                $contactId = $xeroproject->contact_id;
                $contact = new \XeroAPI\XeroPHP\Models\Accounting\Contact;
                $contact->setContactId($contactId);

                $projectNo = $xeroproject->project_id;
                $lineItemTracking = new \XeroAPI\XeroPHP\Models\Accounting\LineItemTracking;
                $lineItemTracking->setTrackingCategoryID("00000000-0000-0000-0000-000000000000");
                $lineItemTracking->setOption($projectNo);
                $lineItemTrackings = [];
                array_push($lineItemTrackings, $lineItemTracking);
                $digits = 9;
                $lineitems = [];
                if ($currency == "USD") {


                    foreach ($partOption as $key => $part) {


                        $lineitem = new \XeroAPI\XeroPHP\Models\Accounting\LineItem;
                        $lineitem->setDescription($part->part_description)
                                 ->setQuantity($part->qty)
                                 ->setUnitAmount($part->price)
                                 ->setTaxType("EXEMPTOUTPUT")
                            //->setAccountCode(random_int( 10 ** ( $digits - 1 ), ( 10 ** $digits ) - 1))
                                 ->setAccountCode($accountcode)
                                 ->setTracking($lineItemTrackings);

                        array_push($lineitems, $lineitem);
                    }

                    foreach ($customparts as $key => $part) {
                        $lineitem = new \XeroAPI\XeroPHP\Models\Accounting\LineItem;
                        $lineitem->setDescription($part->part_description)
                                 ->setQuantity($part->qty)
                                 ->setUnitAmount($part->price)
                                 ->setTaxType("EXEMPTOUTPUT")
                            //->setAccountCode(random_int( 10 ** ( $digits - 1 ), ( 10 ** $digits ) - 1))
                                 ->setAccountCode($accountcode)
                                 ->setTracking($lineItemTrackings);

                        array_push($lineitems, $lineitem);
                    }


                    foreach ($shipping_costs as $shipping_cost) {


                        $lineitem = new \XeroAPI\XeroPHP\Models\Accounting\LineItem;
                        $lineitem->setDescription($shipping_cost->description)
                                 ->setQuantity(1)
                                 ->setUnitAmount($shipping_cost->cost)
                                 ->setTaxType("EXEMPTOUTPUT")
                            //->setAccountCode(random_int( 10 ** ( $digits - 1 ), ( 10 ** $digits ) - 1))
                                 ->setAccountCode($accountcode)
                                 ->setTracking($lineItemTrackings);

                        array_push($lineitems, $lineitem);
                    }
                    /* $lineitem = new \XeroAPI\XeroPHP\Models\Accounting\LineItem;
                     $lineitem->setDescription("Shipping Total ")
                              ->setQuantity(1)
                              ->setUnitAmount($total_shipping_cost)
                              ->setTaxType("EXEMPTOUTPUT")
                         //->setAccountCode(random_int( 10 ** ( $digits - 1 ), ( 10 ** $digits ) - 1))
                              ->setAccountCode($accountcode)
                              ->setTracking($lineItemTrackings);

                     array_push($lineitems, $lineitem);*/

                    $t_amount = $total_parts + $total_shipping_cost;

                    $total_amount = $t_amount;

                }
                if ($currency == "AUD") {


                    if (@$preferences->showtax == 2) {
                        $tax_rate = "EXEMPTOUTPUT";

                    } else {


                        $tax_rate = "OUTPUT";
                    }

                    foreach ($partOption as $key => $part) {

                        $aud_parts = (($part->price) / $invoice->exchange_rate);

                        if (@$preferences->showtax == 2) {
                            $aud_parts = ($aud_parts * 100) / (100 + 10);
                            // $aud_con = $aud_con;

                        } else {

                            $aud_parts = $aud_parts;

                        }


                        $lineitem = new \XeroAPI\XeroPHP\Models\Accounting\LineItem;
                        $lineitem->setDescription($part->part_description)
                                 ->setQuantity($part->qty)
                                 ->setUnitAmount($aud_parts)
                                 ->setTaxType($tax_rate)
                            //->setAccountCode(random_int( 10 ** ( $digits - 1 ), ( 10 ** $digits ) - 1))
                                 ->setAccountCode($accountcode)
                                 ->setTracking($lineItemTrackings);

                        array_push($lineitems, $lineitem);
                    }

                    foreach ($customparts as $key => $part) {
                        $lineitem = new \XeroAPI\XeroPHP\Models\Accounting\LineItem;
                        $lineitem->setDescription($part->part_description)
                                 ->setQuantity($part->qty)
                                 ->setUnitAmount($part->price / $invoice->exchange_rate)
                                 ->setTaxType($tax_rate)
                            //->setAccountCode(random_int( 10 ** ( $digits - 1 ), ( 10 ** $digits ) - 1))
                                 ->setAccountCode($accountcode)
                                 ->setTracking($lineItemTrackings);

                        array_push($lineitems, $lineitem);
                    }
                    /* $lineitem = new \XeroAPI\XeroPHP\Models\Accounting\LineItem;
                     $lineitem->setDescription("Shipping Total ")
                              ->setQuantity(1)
                              ->setUnitAmount($total_shipping_cost / $invoice->exchange_rate)
                              ->setTaxType("EXEMPTOUTPUT")
                         //->setAccountCode(random_int( 10 ** ( $digits - 1 ), ( 10 ** $digits ) - 1))
                              ->setAccountCode($accountcode)
                              ->setTracking($lineItemTrackings);

                     array_push($lineitems, $lineitem);*/

                    foreach ($shipping_costs as $shipping_cost) {


                        $aud_shipping = (($shipping_cost->cost) / $invoice->exchange_rate);

                        /* if(@$preferences->showtax == 2)
                         {
                             $aud_shipping = ($aud_shipping*100)/(100+10);
                             // $aud_con = $aud_con;
                         }else{

                             $aud_shipping = $aud_shipping;
                         }*/
                        $lineitem = new \XeroAPI\XeroPHP\Models\Accounting\LineItem;
                        $lineitem->setDescription($shipping_cost->description)
                                 ->setQuantity(1)
                                 ->setUnitAmount($aud_shipping)
                                 ->setTaxType($tax_rate)
                            //->setAccountCode(random_int( 10 ** ( $digits - 1 ), ( 10 ** $digits ) - 1))
                                 ->setAccountCode($accountcode)
                                 ->setTracking($lineItemTrackings);

                        array_push($lineitems, $lineitem);
                    }


                    $aud_con = (($total_parts + $total_shipping_cost) / $invoice->exchange_rate);
                    /*$aud_gst = ($aud_con) * 0.1;
                    $lineitem = new \XeroAPI\XeroPHP\Models\Accounting\LineItem;
                    $lineitem->setDescription("AUD GST ")
                             ->setQuantity(1)
                             ->setUnitAmount($aud_gst)
                             ->setTaxType("EXEMPTOUTPUT")
                        //->setAccountCode(random_int( 10 ** ( $digits - 1 ), ( 10 ** $digits ) - 1))
                             ->setAccountCode($accountcode)
                             ->setTracking($lineItemTrackings);

                    array_push($lineitems, $lineitem);*/

                    // $total_amount = $aud_con + $aud_gst;
                    $total_amount = $aud_con;
                    if (@$preferences->showtax == 2) {
                        $tax = "INCLUSIVE";
                    } else {

                        $tax = "EXCLUSIVE";
                    }
                }

                $linamounttype = "\XeroAPI\XeroPHP\Models\Accounting\LineAmountTypes::" . $tax;
                $arr_invoices = [];

                $invoice_1 = new \XeroAPI\XeroPHP\Models\Accounting\Invoice;
                $invoice_1->setReference($projectname)
                    // ->setDueDate(date('Y-m-d'))
                          ->setDate($invoice->created_at)
                          ->setDueDate(date($invoice->due_at))
                          ->setInvoiceNumber("PO" . $order_id)
                          ->setCurrencyCode($currency)
                          ->setContact($contact)
                          ->setLineItems($lineitems)
                          ->setStatus(\XeroAPI\XeroPHP\Models\Accounting\Invoice::STATUS_AUTHORISED)
                          ->setType(\XeroAPI\XeroPHP\Models\Accounting\Invoice::TYPE_ACCREC);
                //  ->setLineAmountTypes($linamounttype);

                if ($tax == "INCLUSIVE") {
                    $invoice_1->setLineAmountTypes(\XeroAPI\XeroPHP\Models\Accounting\LineAmountTypes::INCLUSIVE);
                }
                if ($tax == "EXCLUSIVE") {
                    $invoice_1->setLineAmountTypes(\XeroAPI\XeroPHP\Models\Accounting\LineAmountTypes::EXCLUSIVE);


                }
                if ($tax == "NO_TAX") {
                    $invoice_1->setLineAmountTypes(\XeroAPI\XeroPHP\Models\Accounting\LineAmountTypes::NO_TAX);
                }

                array_push($arr_invoices, $invoice_1);

                array_push($arr_invoices, $existingInvoice);

                $invoices = new \XeroAPI\XeroPHP\Models\Accounting\Invoices;
                $invoices->setInvoices($arr_invoices);

                $result = $apiInstance->updateOrCreateInvoices($xeroTenantId, $invoices);


                $totallineitems = 0;
                foreach ($result->getInvoices()[ 0 ]->getLineItems() as $lineItem) {

                    $totallineitems = $totallineitems + $lineItem->getUnitAmount();
                }
                $attachmentname = "PO" . $order_id . ".pdf";
                //$attachmentname = $pdf->output();
                $content = $pdf->download()->getOriginalContent();
                $pdf->save(public_path($attachmentname));
                //Storage::put(public_path($attachmentname),$content) ;
                $includeOnline = true;
                $filename = public_path($attachmentname);
                $handle = fopen($filename, "r");
                $contents = fread($handle, filesize($filename));
                fclose($handle);

                try {
                    //$uploadattachment = $apiInstance->createInvoiceAttachmentByFileName($xeroTenantId, $inid, $attachmentname, $contents, $includeOnline, "");
                    $uploadattachment = $apiInstance->updateInvoiceAttachmentByFileName($xeroTenantId, $inid,
                        $attachmentname, $contents, md5(uniqid(rand(), true)));
                } catch (Exception $e) {
                    echo 'Exception when calling AccountingApi->createInvoiceAttachmentByFileName: ', $e->getMessage(), PHP_EOL;
                }
            }

            //unlink($filename);

            if (@$totallineitems != $total_amount) {
                $check = \request()->session()->flash('danger', 'Sent to Xero not Successful.');
            } else {

                $check = \request()->session()->flash('success', 'Sent to Xero Successfully.');
            }

            return response()->json($request);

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
        //
    }


    public function init_session()
    {
        session_start();
    }

    public function getSession()
    {
        return $_SESSION[ 'oauth2' ];
    }

    public function startSession($token, $secret, $expires = null)
    {
        session_start();
    }

    public function setToken($token, $expires = null, $tenantId = null, $refreshToken = null, $idToken = null)
    {
        $_SESSION[ 'oauth2' ] = [
            'token'         => $token,
            'expires'       => $expires,
            'tenant_id'     => $tenantId,
            'refresh_token' => $refreshToken,
            'id_token'      => $idToken
        ];
    }

    public function getToken()
    {
        //If it doesn't exist or is expired, return null
        if (empty($this->getSession())
            || ($_SESSION[ 'oauth2' ][ 'expires' ] !== null
                && $_SESSION[ 'oauth2' ][ 'expires' ] <= time())
        ) {
            return null;
        }

        return $this->getSession();
    }

    public function getAccessToken()
    {
        return $_SESSION[ 'oauth2' ][ 'token' ];
    }

    public function getRefreshToken()
    {
        return $_SESSION[ 'oauth2' ][ 'refresh_token' ];
    }

    public function getExpires()
    {
        return $_SESSION[ 'oauth2' ][ 'expires' ];
    }

    public function getXeroTenantId()
    {
        return $_SESSION[ 'oauth2' ][ 'tenant_id' ];
    }

    public function getIdToken()
    {
        return $_SESSION[ 'oauth2' ][ 'id_token' ];
    }

    public function getHasExpired()
    {
        if ( !empty($this->getSession())) {
            if (time() > $this->getExpires()) {
                return true;
            } else {
                return false;
            }
        } else {
            return true;
        }
    }

    public function XeroTransactions()
    {

        $this->refreshtokens();
        $xeroproject = DB::table('xero_projects')
                         ->select('*')->whereNotNull('invoice_id')
                         ->get()->toArray();


        foreach ($xeroproject as $xproject) {
            $order_id = $xproject->order_id;

            $order = DB::table('boat_order')
                       ->select('boat_order.*')
                       ->where('boat_order.order_id', $order_id)->get()->first();

            $boatname = explode($order->mfg, " ")[ 0 ];
            $boatmodules = DB::table('boat_modules')
                             ->select('xero_id', 'id')->where('name', 'LIKE', '%' . $order->mfg . '%')
                             ->get()->first();
            $xero_id = @$boatmodules->xero_id;
            $invoice_id = $xproject->invoice_id;

            $xeroapi = DB::table('xero_api_details')
                         ->select('*')->where('id', $xero_id)
                         ->get()->first();


            $xeroTenantId = $xeroapi->tenant_id;
            $tenant_name = $xeroapi->tenant_name;

            $accountcode = "";
            if (strpos($tenant_name, "Wake") !== false) {
                $accountcode = "W4101";
            } elseif (stripos($tenant_name, "ride apac") !== false) {
                $accountcode = "A4101";
            } elseif (strpos($tenant_name, "Australia") !== false) {
                $accountcode = "R4101";
            }

            if (strpos($invoice_id, "00000000") === false) {


                $config = Configuration::getDefaultConfiguration()->setAccessToken((string)$xeroapi->token);

                $apiInstance = new \XeroAPI\XeroPHP\Api\AccountingApi(
                    new Client(),
                    $config
                );

                $unitdp = 4;

                $invoc = $apiInstance->getInvoice($xeroTenantId, $invoice_id, $unitdp);
                $existingInvoice = $invoc->getInvoices()[ 0 ];

                $allpayments = @$existingInvoice[ 'payments' ];

                if (is_array($allpayments) && count(@$allpayments) > 0) {
                    foreach ($allpayments as $allpayment) {

                        $payment_id = $allpayment[ 'payment_id' ];
                        $amount = $allpayment[ 'amount' ];
                        $currency_rate = $allpayment[ 'currency_rate' ];

                        $date = $allpayment[ 'date' ];
                        //preg_match('#^/Date\((\d{10})#', $date, $matches);
                        $timeStamp = substr($date, 6, 10);


                        echo date('Y-m-d', $timeStamp);    // 2021-04-06 00:00:00


                    }

                }
            }
        }


    }

    public function XeroPartTransactions()
    {

        $this->refreshtokens();
        $xeroproject = DB::table('xeropart_projects')
                         ->select('*')->whereNotNull('invoice_id')
                         ->get()->toArray();


        foreach ($xeroproject as $xproject) {
            $order_id = $xproject->order_id;

            $order = DB::table('part_order')
                       ->select('part_order.*')
                       ->where('part_order.order_id', $order_id)->get()->first();

            $boatname = explode($order->manufacturer_name, " ")[ 0 ];
            $boatmodules = DB::table('part_manufacturer')
                             ->select('xero_id', 'id')->where('name', 'LIKE', '%' . $order->mfg . '%')
                             ->get()->first();
            $xero_id = @$boatmodules->xero_id;
            $invoice_id = $xproject->invoice_id;

            $xeroapi = DB::table('xero_api_details')
                         ->select('*')->where('id', $xero_id)
                         ->get()->first();


            $xeroTenantId = $xeroapi->tenant_id;
            $tenant_name = $xeroapi->tenant_name;

            $accountcode = "";
            if (strpos($tenant_name, "Wake") !== false) {
                $accountcode = "W4101";
            } elseif (stripos($tenant_name, "ride apac") !== false) {
                $accountcode = "A4101";
            } elseif (strpos($tenant_name, "Australia") !== false) {
                $accountcode = "R4101";
            }

            if (strpos($invoice_id, "00000000") === false) {


                $config = Configuration::getDefaultConfiguration()->setAccessToken((string)$xeroapi->token);

                $apiInstance = new \XeroAPI\XeroPHP\Api\AccountingApi(
                    new Client(),
                    $config
                );

                $unitdp = 4;

                $invoc = $apiInstance->getInvoice($xeroTenantId, $invoice_id, $unitdp);

                $existingInvoice = $invoc->getInvoices()[ 0 ];
                $allpayments = @$existingInvoice[ 'payments' ];

                if (is_array($allpayments) && count(@$allpayments) > 0) {
                    foreach ($allpayments as $allpayment) {

                        $payment_id = $allpayment[ 'payment_id' ];
                        $amount = $allpayment[ 'amount' ];
                        $currency_rate = $allpayment[ 'currency_rate' ];

                        $date = $allpayment[ 'date' ];
                        //preg_match('#^/Date\((\d{10})#', $date, $matches);
                        $timeStamp = substr($date, 6, 10);


                        echo date('Y-m-d', $timeStamp);    // 2021-04-06 00:00:00


                    }

                }
            }
        }


    }
}
