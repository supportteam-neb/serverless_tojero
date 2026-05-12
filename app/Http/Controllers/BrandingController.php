<?php

// BrandingController.php

namespace App\Http\Controllers;

use App\Http\Controllers\Parts\ManufacturerController;
use App\Models\Branding;
use App\Models\FormTextContent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Modules\BoatModule\Entities\BoatModule;

class BrandingController extends Controller
{


    function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:admin-dashboard', ['only' => ['index']]);
        $this->middleware('permission:admin-dashboard', ['only' => ['edit', 'update']]);
    }

    public function index()
    {
        $brandings = Branding::all();
        return view('brandings.index', compact('brandings'));
    }

    public function create()
    {
        $bankaccountsusd = \App\Models\Bankaccounts::where('currency', 'USD')->get();
        $bankaccountsaud = \App\Models\Bankaccounts::where('currency', 'AUD')->get();
        $formContents = FormTextContent::where('form_name', 'default')->where('key', 'branding_abn')->pluck('content', 'key')
                                       ->toArray();

        $boats = BoatModule::all();

        $parts = DB::table('part_manufacturer')->get();
        return view('brandings.create', compact('bankaccountsusd', 'bankaccountsaud','formContents','boats', 'parts'));
    }

    public function store(Request $request)
    {
        $organizationKey = Session::get('organization_key');

        // ✅ Handle cloning
        if ($request->filled('clone_type') && $request->filled('clone_id')) {
            $cloneData = null;
            $logo = null;

            if ($request->clone_type == 'boat') {
                $cloneData = BoatModule::findOrFail($request->clone_id);
                $logo = $cloneData->boat_logo;
            } elseif ($request->clone_type == 'part') {
                $cloneData = DB::table('part_manufacturer')->where('id', $request->clone_id)->first();
                $logo = $cloneData->part_logo;
            }

            if ($cloneData) {
                $branding = new Branding();
                $branding->name = $cloneData->name;
                $branding->fullcompany = $cloneData->fullcompany;
                $branding->phone = $cloneData->phone;
                $branding->company = $cloneData->company;
                $branding->address = $cloneData->address;
                $branding->abn = $cloneData->abn;
                $branding->email_address = $cloneData->email_address;
                $branding->bankaccount_id = $cloneData->bankaccount_id;
                $branding->bankaccountaud_id = $cloneData->bankaccountaud_id;
                $branding->branding_logo = $logo;
                $branding->abn_label = "ABN";
                $branding->clone_type = $request->clone_type;
                $branding->footer_text = "Please send through remittance advice to <a href='mailto:{$cloneData->email_address}'>{$cloneData->email_address}</a> when payment is arranged. Kindly note, goods will not be released until payment is arranged and cleared to our bank account.";
                $branding->save();

                // ✅ Log cloning event with org context
                \LogActivity::addToLog(
                    Auth::user()->name . " cloned a Branding from {$request->clone_type} into Org <b>{$organizationKey}</b> (Branding ID: {$branding->id}): <b>{$branding->name}</b>",
                    'branding'
                );

                return redirect()->route('brandings.index')->with('success', 'Branding cloned successfully.');
            }
        }

        // ✅ Normal creation
        $data = $request->validate([
            'name' => 'required',
            'branding_logo' => 'required|image|mimes:jpeg,png,jpg,gif,svg',
            'fullcompany' => 'required',
            'phone' => 'required',
            'email_address' => 'required|email',
            'company' => 'required',
            'address' => 'required',
            'abn' => 'required',
            'bankaccount_id' => 'nullable|exists:bankaccounts,id',
            'bankaccountaud_id' => 'nullable|exists:bankaccounts,id',
            'footer_text' => 'nullable|string',
            'abn_label' => 'nullable|string|max:255',
            'clone_type' => 'nullable',
        ]);

        // ✅ Upload logo to S3
        if ($request->hasFile('branding_logo')) {
            $file = $request->file('branding_logo');
            $originalFilename = $file->getClientOriginalName();
            $fileExtension = $file->extension();
            $timestamp = time();

            $fileName = str_replace(" ", "_", $request->name) . "_$timestamp." . $fileExtension;
            $envPath = env('AWS_SERVER') . '/' . $organizationKey;

            Storage::disk('s3')->putFileAs($envPath, $file, $fileName);
            $data['branding_logo'] = $fileName;
        }

        $branding = Branding::create($data);

        // ✅ Build log details for created branding
        $logDetails = [];
        foreach ($branding->getAttributes() as $key => $value) {
            $logDetails[] = "<b>$key:</b> $value";
        }

        // ✅ Log creation with org context
        \LogActivity::addToLog(
            Auth::user()->name . " created a new Branding in Org <b>{$organizationKey}</b> (Branding ID: {$branding->id}): <b>{$branding->name}</b><br>" . implode('<br>', $logDetails),
            'branding'
        );

        return redirect()->route('brandings.index')->with('success', 'Branding created successfully.');
    }


    public function edit(Branding $branding)
    {
        $bankaccountsusd = \App\Models\Bankaccounts::where('currency', 'USD')->get();
        $bankaccountsaud = \App\Models\Bankaccounts::where('currency', 'AUD')->get();

        $organizationKey = Session::get('organization_key');
        $envPath = env('AWS_SERVER') . '/' . $organizationKey;

        if ($branding->branding_logo != "") {

            if($branding->clone_type == "part")
            {
                $imagepath = $envPath . '/partslogo/' . $branding->branding_logo;
            }else{

                $imagepath = $envPath . '/' . $branding->branding_logo;
            }

            $branding->branding_logo = Storage::disk('s3')->temporaryUrl(
                $imagepath, \Carbon\Carbon::now()->addMinutes(3)
            );
        }
        return view('brandings.edit', compact('branding', 'bankaccountsusd', 'bankaccountsaud'));
    }

    public function update(Request $request, Branding $branding)
    {
        $data = $request->validate([
            'name' => 'required',
            'branding_logo' => 'nullable|image',
            'fullcompany' => 'required',
            'phone' => 'required',
            'email_address' => 'required|email',
            'company' => 'required',
            'address' => 'required',
            'abn' => 'required',
            'bankaccount_id' => 'nullable|exists:bankaccounts,id',
            'bankaccountaud_id' => 'nullable|exists:bankaccounts,id',
            'footer_text' => 'nullable|string',
            'abn_label' => 'nullable|string|max:255',
            'clone_type' => 'nullable',
        ]);

        // ✅ Save original values before update
        $original = $branding->getOriginal();

        // ✅ Handle logo upload
        if ($request->hasFile('branding_logo')) {
            $organizationkey = Session::get('organization_key');

            if ($branding->clone_type == "part") {
                $env = env('AWS_SERVER') . '/partslogo/' . $organizationkey;
            } else {
                $env = env('AWS_SERVER') . '/' . $organizationkey;
            }

            $file = $request->file('branding_logo');
            $fileExtension = $file->extension();
            $fileName = str_replace(" ", "_", $request->name) . "." . $fileExtension;

            // Upload to S3
            Storage::disk('s3')->put($env . '/' . $fileName, file_get_contents($file));

            $data['branding_logo'] = $fileName;
        }

        // ✅ Perform update
        $branding->update($data);

        // ✅ Capture changes
        $changes = $branding->getChanges();
        $logDetails = [];

        foreach ($changes as $field => $newValue) {
            $oldValue = $original[$field] ?? '(empty)';
            if ($oldValue != $newValue) {
                $logDetails[] = "<b>$field:</b> '{$oldValue}' → '{$newValue}'";
            }
        }

        if (!empty($logDetails)) {
            $organizationKey = Session::get('organization_key');
            $logMessage = Auth::user()->name
                . " updated Branding (ID: {$branding->id}) in Org <b>{$organizationKey}</b>:<br>"
                . implode('<br>', $logDetails);

            \LogActivity::addToLog($logMessage, 'branding');
        }

        return redirect()->route('brandings.index')->with('success', 'Branding updated successfully.');
    }


    public function destroy(Branding $branding)
    {
        $brandingName = $branding->name;
        $branding->delete();

        \LogActivity::addToLog(Auth::user()->name . " has successfully deleted Branding: <b>{{$brandingName}}</b>", 'branding');

        return back()->with('success', 'Branding deleted.');
    }

    public function copy(Branding $branding)
    {
        $newBranding = $branding->replicate(); // clone all attributes except ID
        $newBranding->name = $branding->name . ' (Copy)';
        $newBranding->save();

        \LogActivity::addToLog(Auth::user()->name . " copied Branding: <b>{$branding->name}</b> to <b>{$newBranding->name}</b>", 'branding');

        return redirect()->route('brandings.index')->with('success', 'Branding copied successfully.');
    }


    public function copyFromBoat($id)
    {
        $boat = BoatModule::findOrFail($id);

        return response()->json([
            'name' => $boat->name,
            'fullcompany' => $boat->fullcompany,
            'phone' => $boat->phone,
            'company' => $boat->company,
            'address' => $boat->address,
            'abn' => $boat->abn,
            'email_address' => $boat->email_address,
            'bankaccount_id' => $boat->bankaccount_id,
            'bankaccountaud_id' => $boat->bankaccountaud_id,
        ]);
    }

    public function copyFromPart($id)
    {

        $part = DB::table('part_manufacturer')->where('id', $id)->get()->first();

        return response()->json([
            'name' => $part->name,
            'fullcompany' => $part->fullcompany,
            'phone' => $part->phone,
            'company' => $part->company,
            'address' => $part->address,
            'abn' => $part->abn,
            'email_address' => $part->email_address,
            'bankaccount_id' => $part->bankaccount_id,
            'bankaccountaud_id' => $part->bankaccountaud_id,
        ]);
    }


}
