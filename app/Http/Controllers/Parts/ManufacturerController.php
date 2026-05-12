<?php namespace App\Http\Controllers\Parts;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use App\Repositories\Parts\ManufacturerInterface;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;

/**
 * Class ManufacturerController
 *
 * @package    App\Http\Controllers\Parts
 * @author     Acconect
 */
class ManufacturerController extends Controller
{

    /**
     * @var ManufacturerInterface
     */
    private $manufacturerInterface;

    /**
     * Manufacturer constructor.
     *
     * @param ManufacturerInterface $manufacturerInterface
     */
    public function __construct(ManufacturerInterface $manufacturerInterface)
    {
        $this->middleware('permission:manufacturer-list', ['only' => ['index']]);
       $this->middleware('permission:manufacturer-create', ['only' => ['index', 'create', 'edit', 'update']]);
        $this->middleware('permission:manufacturer-delete', ['only' => ['destroy']]);
        $this->manufacturerInterface = $manufacturerInterface;
    }

    /**
     * Display a listing of the resource.
     *
     * @return void
     */
    public function index()
    {
        $tier_id = Session::get('tier_id');
        $tiers = DB::connection('master')->table('tiers')->where('id', $tier_id)->get()->first();
        if(@$tiers->parts_management == "No")
        {
            abort(503, 'User does not have the right permissions.');

        }

        if (Auth::user()->hasRole('SuperAdmin') || Auth::user()->hasRole('master')) {
            $query = DB::table('part_manufacturer')->select('id', 'name')->get();
        } else {
            $authuser = Auth::user();
            $adminboats = $authuser->parts;
            $admindata = json_decode($adminboats, true) ?? []; // Decode JSON (or set empty array)
            $query = DB::table('part_manufacturer')->wherein('id', $admindata)->get();
        }
     //   $query = $this->manufacturerInterface->all();

        return view('parts.manufacturer.index', ['data' => $query]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create()
    {
        $tier_id = Session::get('tier_id');
        $tiers = DB::connection('master')->table('tiers')->where('id', $tier_id)->get()->first();
        if(@$tiers->parts_management == "No")
        {
            abort(503, 'User does not have the right permissions.');

        }

        $xeroorganisations = DB::table('xero_api_details')
            ->select('id','tenant_name')
            ->get()->toArray();
        $bankaccountsusd = DB::table('bankaccounts')
                             ->select('id','account_name')
                             ->where('currency','=','USD')
                             ->get()->toArray();

        $bankaccountsaud = DB::table('bankaccounts')
                             ->select('id','account_name')
                             ->where('currency','=','AUD')
                             ->get()->toArray();
        return view('parts.manufacturer.create',compact('xeroorganisations','tiers','bankaccountsusd','bankaccountsaud'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param Request $request
     * @return Response
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'name' => 'required',
            'part_logo' => 'required|mimes:jpg,png|max:4096',
        ]);
        $input = $request->all();

        $type = '';
        $fileName = '';
        $organizationkey = Session::get('organization_key');
        $env = env('AWS_SERVER').'/'.$organizationkey;

        $file = $request->file('part_logo');

        $original_filename = $file->getClientOriginalName();
        $file_extension = $file->extension();

        $fileName = str_replace(" ","_",$input['name']).".".$file_extension;



        Storage::disk('s3')->put($env . '/partslogo/' . $fileName, file_get_contents($file));

        $data = [
            'name'       => $request->name,
            'part_logo' => $fileName,
            'fullcompany' => $request->fullcompany,
            'phone' => $request->phone,
            'company' => $request->company,
            'address' => $request->address,
            'abn' => $request->abn,
            /*'account_name' => $request->account_name,
            'bank' => $request->bank,
            'swift_code' => $request->swift_code,
            'bsb' => $request->bsb,
            'account' => $request->account,
            'beneficiary' => $request->beneficiary,
            'account_name_aud' => $request->account_name_aud,
            'bank_aud' => $request->bank_aud,
            'account_aud' => $request->account_aud,
            'beneficiary_aud' => $request->beneficiary_aud,
            'bank_address' => $request->bank_address,
            'bank_aba_routing' => $request->bank_aba_routing,*/
            'email_address' => $request->email_address,
            'xero_id' => $request->xero_id,
            'bankaccount_id' => $request->bankaccount_id,
            'bankaccountaud_id' => $request->bankaccountaud_id,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        $manufacturer = $this->manufacturerInterface->save($data);
        /* Code to Add New Boats TO below Roles in boats fields for access */
        $allusers =  User::whereHas('roles', function ($query) { $query->whereIn('name', ['Admin', 'SuperAdmin','master']); })->get()->toArray();


        foreach ($allusers as $record) {


            $userdata = json_decode($record['parts'], true) ?? []; // Decode JSON (or set empty array)

            if (!in_array($manufacturer, $userdata)) {
                $userdata[] = $manufacturer; // Add new boat ID if not already present
            }

            $modules = DB::table('users')
                         ->where('id', $record['id'])
                         ->update([
                             'parts'     => json_encode($userdata),
                         ]);
        }
        $log = Auth::user()->name . ' has Created New Part Manufacturer <b>' . $data['name'] . '</b>';
        \OrderLogActivity::OrderaddToLog($log, $type = 'part', '-');

        if ($request[ 'redirect' ] == 'on') {
            return redirect()->route('manufacturer.index')->with('success', 'Manufacturer Created successfully.');
        } elseif ($request[ 'redirect' ] == 'off') {
            return redirect()->route('manufacturer.create')->with('success', 'Manufacturer Created successfully.');
        }

        return redirect()->route('manufacturer.index')
                         ->with('success', 'Manufacturer Created successfully.');


    }

    /**
     * Display the specified resource (Not required).
     *
     * @param int $id
     * @return Response
     */
    public function show($id)
    {
        //return view('parts.part.show');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     * @return Response
     */
    public function edit($id)
    {

        $tier_id = Session::get('tier_id');
        $tiers = DB::connection('master')->table('tiers')->where('id', $tier_id)->get()->first();
        if(@$tiers->parts_management == "No")
        {
            abort(503, 'User does not have the right permissions.');

        }
        $xeroorganisations = DB::table('xero_api_details')
            ->select('id','tenant_name')
            ->get()->toArray();
        $manufacturer = $this->manufacturerInterface->edit($id);


        if (Auth::user()->hasRole('SuperAdmin') || Auth::user()->hasRole('master')) {

            //DO Nothing
        } else {

            $authuser = Auth::user();
            $adminboats = $authuser->parts;
            $admindata = json_decode($adminboats, true) ?? []; // Decode JSON (or set empty array)
            $boatsname = DB::table('part_manufacturer')->wherein('id', $admindata)->pluck('name')->all();
            if (isset($boatsname) and in_array($manufacturer->name, $boatsname)) {
                //DO Nothing
            } else {
                abort(403);
            }

        }

            $bankaccountsusd = DB::table('bankaccounts')
                             ->select('id','account_name')
                             ->where('currency','=','USD')
                             ->get()->toArray();

        $bankaccountsaud = DB::table('bankaccounts')
                             ->select('id','account_name')
                             ->where('currency','=','AUD')
                             ->get()->toArray();

        $organizationkey = Session::get('organization_key');
        $env = env('AWS_SERVER').'/'.$organizationkey;
        $bucketimagelogo = '';
        if (@$manufacturer->part_logo != "") {
            $imagepath = $env . '/partslogo/' . $manufacturer->part_logo;
            $bucketimagelogo = Storage::disk('s3')->temporaryUrl(
                $imagepath, \Carbon\Carbon::now()->addMinutes(3)
            );
        }

        return view('parts.manufacturer.edit', ['data' => $manufacturer,'xeroorganisations' => $xeroorganisations,'tiers' => $tiers,'bankaccountsusd' => $bankaccountsusd,'bankaccountsaud' => $bankaccountsaud,'bucketimagelogo' => $bucketimagelogo]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param Request $request
     * @param int     $id
     * @return Response
     */
    public function update(Request $request, int $id)
    {
        $this->validate($request, [
            'name' => 'required',
        ]);

        $input = $request->all();
        $originalManufacturer = DB::table('part_manufacturer')
                            ->select('id', 'name')
                            ->where(['id' => $id])->first();

        if (@$input['part_logo']) {


            $this->validate($request, [
                'part_logo' => 'required|mimes:jpg,png|max:4096',
            ]);

            $organizationkey = Session::get('organization_key');
            $env = env('AWS_SERVER').'/'.$organizationkey;

            $file = $request->file('part_logo');

            $original_filename = $file->getClientOriginalName();
            $file_extension = $file->extension();

            $fileName = str_replace(" ","_",$input['name']).".".$file_extension;



            Storage::disk('s3')->put($env . '/partslogo/' . $fileName, file_get_contents($file));

            $input['boat_logo'] = $fileName;
            $data = [
                'name'       => $request->name,
                'part_logo' =>$fileName,
                'fullcompany' => $request->fullcompany,
                'phone' => $request->phone,
                'company' => $request->company,
                'address' => $request->address,
                'abn' => $request->abn,
                /*'account_name' => $request->account_name,
                'bank' => $request->bank,
                'swift_code' => $request->swift_code,
                'bsb' => $request->bsb,
                'account' => $request->account,
                'beneficiary' => $request->beneficiary,
                'account_name_aud' => $request->account_name_aud,
                'bank_aud' => $request->bank_aud,
                'account_aud' => $request->account_aud,
                'beneficiary_aud' => $request->beneficiary_aud,
                'bank_address' => $request->bank_address,
                'bank_aba_routing' => $request->bank_aba_routing,*/
                'email_address' => $request->email_address,
                'xero_id' => $request->xero_id,
                'bankaccount_id' => $request->bankaccount_id,
                'bankaccountaud_id' => $request->bankaccountaud_id,
                'updated_at' => date('Y-m-d H:i:s'),
            ];
        }
        else {
            $data = [
                'name'       => $request->name,
                'fullcompany' => $request->fullcompany,
                'phone' => $request->phone,
                'company' => $request->company,
                'address' => $request->address,
                'abn' => $request->abn,
                /*'account_name' => $request->account_name,
                'bank' => $request->bank,
                'swift_code' => $request->swift_code,
                'bsb' => $request->bsb,
                'account' => $request->account,
                'beneficiary' => $request->beneficiary,
                'account_name_aud' => $request->account_name_aud,
                'bank_aud' => $request->bank_aud,
                'account_aud' => $request->account_aud,
                'beneficiary_aud' => $request->beneficiary_aud,
                'bank_address' => $request->bank_address,
                'bank_aba_routing' => $request->bank_aba_routing,*/
                'email_address' => $request->email_address,
                'xero_id' => $request->xero_id,
                'bankaccount_id' => $request->bankaccount_id,
                'bankaccountaud_id' => $request->bankaccountaud_id,
                'updated_at' => date('Y-m-d H:i:s'),
            ];
        }
        $manufacturer = $this->manufacturerInterface->update($id, $data);

        $log = Auth::user()->name." has Update the Part <b>".$originalManufacturer->name. "</b> to <b>". $request->name. '</b>';
        \OrderLogActivity::OrderaddToLog($log, $type = 'part', '-');

        if ($input[ 'redirect' ] == 'on') {
            return redirect()->route('manufacturer.index')
                             ->with('success', 'Manufacturer Updated successfully.');
        } elseif ($input[ 'redirect' ] == 'off') {
            return redirect('/manufacturer/' . $id . '/edit')->with('success', 'Manufacturer Updated successfully.');
        }

        return redirect()->route('manufacturer.index')
                         ->with('success', 'Manufacturer Updated successfully.');

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     * @return Response
     */
    public function destroy(int $id)
    {

        $tier_id = Session::get('tier_id');
        $tiers = DB::connection('master')->table('tiers')->where('id', $tier_id)->get()->first();
        if(@$tiers->parts_management == "No")
        {
            abort(503, 'User does not have the right permissions.');

        }
        $originalManufacturer = DB::table('part_manufacturer')
                            ->select('id', 'name')
                            ->where(['id' => $id])->first();

        $manufacturer = $this->manufacturerInterface->delete($id);

        $log = Auth::user()->name . " has Deleted the Manufacturer Part <b>" . $originalManufacturer->name. '</b>';
        \OrderLogActivity::OrderaddToLog($log, $type = 'part', '-');

        return redirect()->route('manufacturer.index')
                         ->with('success', 'Manufacturer Deleted successfully.');

    }
}
