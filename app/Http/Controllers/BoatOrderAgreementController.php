<?php

namespace App\Http\Controllers;

use App\Models\AgreementForm;
use App\Models\Branding;
use App\Models\User;
use App\Models\Customer;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BoatOrderAgreementController extends Controller
{

    function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:admin-dashboard', ['only' => ['create', 'edit', 'update', 'index']]);
    }

    public function index()
    {
        $assignments = DB::table('boat_order_agreement as boa')
                         ->join('agreement_forms as af', 'boa.agreement_form_id', '=', 'af.id')
                         ->leftJoin('boat_order as bo', 'boa.order_id', '=', 'bo.order_id')
                         ->leftJoin('brandings as b', 'boa.branding_id', '=', 'b.id')
                         ->leftJoin('users as dealer', function ($join) {
                             $join->on('boa.user_id', '=', 'dealer.id')
                                  ->where('boa.user_type', '=', 'dealer');
                         })
                         ->leftJoin('customers as customer', function ($join) {
                             $join->on('boa.user_id', '=', 'customer.id')
                                  ->where('boa.user_type', '=', 'customer');
                         })
                         ->leftJoin('users as ab', 'boa.assigned_by', '=', 'ab.id')
                         ->select(
                             'boa.*',
                             'af.title as agreement_title',
                             'b.name as branding_name',
                             DB::raw("CASE WHEN boa.user_type = 'dealer' THEN dealer.name ELSE CONCAT(customer.firstname, ' ', customer.lastname) END as user_name"),
                             'ab.name as assigned_by_name',
                             'bo.hull_id'
                         )
                         ->get();

        $agreements = AgreementForm::all();
        $boatOrders = DB::table('boat_order')->select('order_id', 'hull_id')->get();
        $brandings = Branding::all();

        return view('boat_order_agreement.index', compact('assignments', 'boatOrders', 'brandings', 'agreements'));
    }


    // Show form to assign agreements
    public function create()
    {
        $agreements = AgreementForm::all();
        $boatOrders = DB::table('boat_order')->select('order_id', 'hull_id')->get();
        $brandings = Branding::all();

        return view('boat_order_agreement.create', compact('agreements', 'boatOrders', 'brandings'));
    }

    // AJAX: get users based on type
    public function getUsers(Request $request)
    {
        $type = $request->type;

        if ($type == 'dealer') {
            $users = User::whereHas('roles', function ($q) {
                $q->where('name', 'Dealer');
            })->get(['id', 'name']);
        } elseif ($type == 'customer') {
            $users = Customer::get(['id', 'firstname', 'lastname'])->map(function ($c) {
                $c->name = $c->firstname . ' ' . $c->lastname;

                return $c;
            });
        } else {
            $users = collect();
        }

        return response()->json($users);
    }


    // Store assignment
    public function store(Request $request)
    {
        $request->validate([
            'agreement_form_ids' => 'required|array',
            'boat_order_id'      => 'required|integer',
            'user_type'          => 'required|in:dealer,customer',
            'user_id'            => 'required|integer',
        ]);

        $lastInsertedId = null; // ⭐ track created assignment

        DB::transaction(function () use ($request, &$lastInsertedId) {

            foreach ($request->agreement_form_ids as $formId) {

                $agreement = DB::table('agreement_forms')
                    ->where('id', $formId)
                    ->select('title', 'html_content')
                    ->first();

                $lastInsertedId = DB::table('boat_order_agreement')->insertGetId([
                    'order_id'          => $request->boat_order_id,
                    'agreement_form_id' => $formId,
                    'agreement_html'    => $agreement->html_content ?? '',
                    'branding_id'       => $request->branding_id ?? 0,
                    'user_type'         => $request->user_type,
                    'user_id'           => $request->user_id,
                    'assigned_by'       => Auth::id(),
                    'assigned_at'       => now(),
                ]);

                // 🔹 Save dynamic field values
                if ($request->has('fields')) {
                    foreach ($request->fields as $fieldId => $value) {
                        DB::table('agreement_field_values')->insert([
                            'boat_order_agreement_id' => $lastInsertedId,
                            'field_id'                => $fieldId,
                            'value'                   => $value,
                            'created_at'              => now(),
                            'updated_at'              => now(),
                        ]);
                    }
                }

                // 🔹 Log
                \LogActivity::addToLog(
                    Auth::user()->name .
                    " assigned Agreement '{$agreement->title}' to Order {$request->boat_order_id} (Assignment ID: {$lastInsertedId})",
                    'boat_order_agreement'
                );
            }
        });

        // ✅ Redirect to EDIT page of newly created assignment
        return redirect()
            ->route('boat_order_agreement.edit', $lastInsertedId)
            ->with(
                'success',
                'Agreement assigned successfully. Assignment ID: ' . $lastInsertedId
            );
    }



// Update assignment
    public function update(Request $request, $id)
    {
        $request->validate([
            'agreement_form_ids' => 'required|array',
            'boat_order_id'      => 'required|integer',
            'user_type'          => 'required|in:dealer,customer',
            'user_id'            => 'required|integer',
        ]);

        DB::transaction(function () use ($request, $id) {

            $oldAssignment = DB::table('boat_order_agreement')->where('id', $id)->first();
            $newFormId = $request->agreement_form_ids[ 0 ];

            $updateData = [
                'order_id'          => $request->boat_order_id,
                'agreement_form_id' => $newFormId,
                'branding_id'       => $request->branding_id ?? 0,
                'user_type'         => $request->user_type,
                'user_id'           => $request->user_id,
                'assigned_by'       => Auth::id(),
                'assigned_at'       => now(),
            ];

            // Replace HTML ONLY if form changed
            if ($oldAssignment->agreement_form_id != $newFormId) {
                $updateData[ 'agreement_html' ] = DB::table('agreement_forms')
                                                    ->where('id', $newFormId)
                                                    ->value('html_content');
            } else {
                $updateData[ 'agreement_html' ] = $request->html_content;
            }

            // 1️⃣ Update main assignment
            DB::table('boat_order_agreement')
              ->where('id', $id)
              ->update($updateData);

            // 2️⃣ Remove old field values
            DB::table('agreement_field_values')
              ->where('boat_order_agreement_id', $id)
              ->delete();

            // 3️⃣ Insert updated field values
            if ($request->filled('fields')) {
                foreach ($request->fields as $fieldId => $value) {
                    DB::table('agreement_field_values')->insert([
                        'boat_order_agreement_id' => $id,
                        'field_id'                => $fieldId,
                        'value'                   => $value,
                        'created_at'              => now(),
                        'updated_at'              => now(),
                    ]);
                }
            }

            // 4️⃣ Log
            $agreementTitle = DB::table('agreement_forms')->where('id', $newFormId)->value('title');

            \LogActivity::addToLog(
                Auth::user()->name .
                " updated Agreement '{$agreementTitle}' for Order {$request->boat_order_id}",
                'boat_order_agreement'
            );
        });

        return redirect()
            ->route('boat_order_agreement.index')
            ->with('success', 'Agreement updated successfully.');
    }


// Delete assignment
    public function destroy($id)
    {
        $assignment = DB::table('boat_order_agreement')->where('id', $id)->first();

        if ( !$assignment) {
            return redirect()->route('boat_order_agreement.index')
                             ->with('error', 'Assignment not found.');
        }

        DB::table('boat_order_agreement')->where('id', $id)->delete();

        // ✅ Log deletion
        $agreementTitle = DB::table('agreement_forms')->where('id', $assignment->agreement_form_id)->value('title');
        $userName = $assignment->user_type == 'dealer'
            ? DB::table('users')->where('id', $assignment->user_id)->value('name')
            : DB::table('customers')->where('id', $assignment->user_id)
                ->selectRaw("CONCAT(firstname, ' ', lastname) as name")->value('name');

        $log = Auth::user()->name . " deleted Assignment ID {$id}: Agreement '{$agreementTitle}' for {$userName} (Boat Order ID {$assignment->order_id})";
        \LogActivity::addToLog($log, 'boat_order_agreement');

        return redirect()->route('boat_order_agreement.index')->with('success', 'Assignment deleted successfully.');
    }

    // Show edit form
    public function edit($id)
    {
        $assignment = DB::table('boat_order_agreement')->where('id', $id)->first();

        // ✅ Load ONLY the needed agreement WITH fields
        $agreementForm = AgreementForm::with('fields')
                                      ->findOrFail($assignment->agreement_form_id);

        $agreements = AgreementForm::all();
        $boatOrders = DB::table('boat_order')->select('order_id', 'hull_id')->get();
        $brandings = Branding::all();

        // Users
        if ($assignment->user_type === 'dealer') {
            $usersall = User::whereHas('roles', fn($q) => $q->where('name', 'Dealer'))
                         ->get(['id', 'name']);
        } else {
            $usersall = Customer::selectRaw("id, CONCAT(firstname,' ',lastname) as name")->get();
        }

        // Field values
        $fieldValues = DB::table('agreement_field_values')
                         ->where('boat_order_agreement_id', $id)
                         ->pluck('value', 'field_id')
                         ->toArray();

        return view('boat_order_agreement.edit', compact(
            'assignment',
            'agreements',
            'agreementForm',   // 🔥 IMPORTANT
            'boatOrders',
            'brandings',
            'usersall',
            'fieldValues'
        ));
    }


    public function getHtml($id)
    {
        // 1️⃣ Fetch the agreement record
        $agreement = AgreementForm::findOrFail($id);

        // 2️⃣ Fetch the related boat_order_agreement record
        $boatOrderAgreement = DB::table('boat_order_agreement')
                                ->where('agreement_form_id', $id)
                                ->first();

        // 6️⃣ Fetch agreement field values
        $fieldValues = DB::table('agreement_field_values as afv')
                         ->join('fields as f', 'f.id', '=', 'afv.field_id')
                         ->where('afv.boat_order_agreement_id', $boatOrderAgreement->id)
                         ->select('f.label', 'afv.value')
                         ->get();



        if ( !$boatOrderAgreement) {
            //return response()->json(['error' => 'Agreement record not found for this form.'], 404);
        }

        // 3️⃣ Fetch related data
        $boatOrder = DB::table('boat_order')->where('order_id', @$boatOrderAgreement->order_id)->first();
        $branding = DB::table('brandings')->where('id', @$boatOrderAgreement->branding_id)->first();
        $user = DB::table('users')->where('id', @$boatOrderAgreement->user_id)->first();
        $userType = @$boatOrderAgreement->user_type; // 'dealer' or 'customer'

        // 4️⃣ Decide which HTML to use: custom agreement_html or default html_content
        $rawHtml = @$boatOrderAgreement->agreement_html ?? @$agreement->html_content;
        $brand = DB::table('boat_modules')
                   ->where('name', 'LIKE', '%' . @$boatOrder->mfg . '%')->get()->first();
       /* $html = $this->applyPlaceholders(
            $rawHtml,
            $boatOrderAgreement,
            $agreement,
            $boatOrder,
            $branding,
            $user,
            $userType
        );*/

        /* ================= PRODUCT LOGO ================= */

        $productLogo = !empty($branding?->logo_url)
            ? '<img src="'.$branding->logo_url.'" height="60">'
            : '';

        /* ================= SYSTEM PLACEHOLDERS ================= */

        $system = [
            '{date}' => now()->format('d M Y'),

            // PRODUCT
            '{product_make}'  => $boatOrder->mfg ?? '',
            '{product_model}' => $boatOrder->model ?? '',
            '{product_year}'  => $boatOrder->year ?? '',
            '{product_hin}'   => $boatOrder->hull_id ?? '',
            '{product_vin}'   => $boatOrder->trailer_id ?? '',
            '{engine_sn}'     => $boatOrder->engine_no ?? '',

            // BRANDING
            '{product_logo}'      => $productLogo,
            '{brand_full_company}' => $branding->fullcompany ?? '',
            '{brand_phone}'        => $branding->phone ?? '',
            '{brand_email}'        => $branding->email ?? '',
            '{brand_company}'      => $branding->company ?? '',
            '{brand_address}'      => $branding->address ?? '',
            '{brand_abn}'          => $branding->abn ?? '',

            // CUSTOMER
            '{customer_first_name}' => $userType === 'customer' ? ($user->first_name ?? '') : '',
            '{customer_last_name}'  => $userType === 'customer' ? ($user->last_name ?? '') : '',
            '{customer_address_1}'  => $userType === 'customer' ? ($user->address1 ?? '') : '',
            '{customer_address_2}'  => $userType === 'customer' ? ($user->address2 ?? '') : '',
            '{customer_city}'       => $userType === 'customer' ? ($user->city ?? '') : '',
            '{customer_state}'      => $userType === 'customer' ? ($user->state ?? '') : '',
            '{customer_postcode}'   => $userType === 'customer' ? ($user->postcode ?? '') : '',
            '{customer_birthday}'   => $userType === 'customer' ? ($user->dob ?? '') : '',

            // DEALER
            '{dealer_first_name}' => $userType === 'dealer' ? ($user->first_name ?? '') : '',
            '{dealer_last_name}'  => $userType === 'dealer' ? ($user->last_name ?? '') : '',
            '{dealer_business_name}'  => $userType === 'dealer' ? ($user->business_name ?? '') : '',
            '{dealer_address_1}'  => $userType === 'dealer' ? ($user->address ?? '') : '',
            '{dealer_city}'       => $userType === 'dealer' ? ($user->city ?? '') : '',
            '{dealer_state}'      => $userType === 'dealer' ? ($user->state ?? '') : '',
            '{dealer_postcode}'   => $userType === 'dealer' ? ($user->postcode ?? '') : '',
            '{dealer_business_licence}' => $userType === 'dealer' ? ($user->business_licence ?? '') : '',
            '{dealer_dob}'        => $userType === 'dealer' ? ($user->dob ?? '') : '',
        ];

        /* ================= DYNAMIC AGREEMENT FIELDS ================= */

        $dynamic = [];

        $fields = DB::table('agreement_field_values as afv')
                    ->join('fields as f', 'f.id', '=', 'afv.field_id')
                    ->where('afv.boat_order_agreement_id', $boatOrderAgreement->id)
                    ->select('f.label', 'afv.value')
                    ->get();

        foreach ($fields as $field) {
            $dynamic['{{'.Str::slug($field->label, '_').'}}'] = $field->value;
        }

        /* ================= FINAL ================= */

        $rawHtml = str_replace(
            array_keys($system + $dynamic),
            array_values($system + $dynamic),
            $rawHtml
        );

        return response()->json(['html_content' => $rawHtml]);

    }


    public function preview($id)
    {
        // 1️⃣ Get the boat_order_agreement record
        $boatOrderAgreement = DB::table('boat_order_agreement')->where('id', $id)->first();
        if ( !$boatOrderAgreement) {
            return response()->json(['error' => 'Agreement not found.'], 404);
        }


        // 2️⃣ Get related records
        $agreement = AgreementForm::findOrFail($boatOrderAgreement->agreement_form_id);
        $boatOrder = DB::table('boat_order')->where('order_id', $boatOrderAgreement->order_id)->first();
        $branding = DB::table('brandings')->where('id', $boatOrderAgreement->branding_id)->first();

        $user = DB::table('users')->where('id', $boatOrderAgreement->user_id)->first();
        $userType = $boatOrderAgreement->user_type;

        $brand = DB::table('boat_modules')
                   ->where('name', 'LIKE', '%' . $boatOrder->mfg . '%')->get()->first();

        // 3️⃣ Use custom agreement_html if available
        $rawHtml = $boatOrderAgreement->agreement_html ?? $agreement->html_content;



        /* ================= PRODUCT LOGO ================= */

        $productLogo = !empty($branding?->logo_url)
            ? '<img src="'.$branding->logo_url.'" height="60">'
            : '';

        /* ================= SYSTEM PLACEHOLDERS ================= */

        $system = [
            '{date}' => now()->format('d M Y'),

            // PRODUCT
            '{product_make}'  => $boatOrder->mfg ?? '',
            '{product_model}' => $boatOrder->model ?? '',
            '{product_year}'  => $boatOrder->year ?? '',
            '{product_hin}'   => $boatOrder->hull_id ?? '',
            '{product_vin}'   => $boatOrder->trailer_id ?? '',
            '{engine_sn}'     => $boatOrder->engine_no ?? '',

            // BRANDING
            '{product_logo}'      => $productLogo,
            '{brand_full_company}' => $branding->fullcompany ?? '',
            '{brand_phone}'        => $branding->phone ?? '',
            '{brand_email}'        => $branding->email ?? '',
            '{brand_company}'      => $branding->company ?? '',
            '{brand_address}'      => $branding->address ?? '',
            '{brand_abn}'          => $branding->abn ?? '',

            // CUSTOMER
            '{customer_first_name}' => $userType === 'customer' ? ($user->first_name ?? '') : '',
            '{customer_last_name}'  => $userType === 'customer' ? ($user->last_name ?? '') : '',
            '{customer_address_1}'  => $userType === 'customer' ? ($user->address1 ?? '') : '',
            '{customer_address_2}'  => $userType === 'customer' ? ($user->address2 ?? '') : '',
            '{customer_city}'       => $userType === 'customer' ? ($user->city ?? '') : '',
            '{customer_state}'      => $userType === 'customer' ? ($user->state ?? '') : '',
            '{customer_postcode}'   => $userType === 'customer' ? ($user->postcode ?? '') : '',
            '{customer_birthday}'   => $userType === 'customer' ? ($user->dob ?? '') : '',

            // DEALER
            '{dealer_first_name}' => $userType === 'dealer' ? ($user->first_name ?? '') : '',
            '{dealer_last_name}'  => $userType === 'dealer' ? ($user->last_name ?? '') : '',
            '{dealer_business_name}'  => $userType === 'dealer' ? ($user->business_name ?? '') : '',
            '{dealer_address_1}'  => $userType === 'dealer' ? ($user->address ?? '') : '',
            '{dealer_city}'       => $userType === 'dealer' ? ($user->city ?? '') : '',
            '{dealer_state}'      => $userType === 'dealer' ? ($user->state ?? '') : '',
            '{dealer_postcode}'   => $userType === 'dealer' ? ($user->postcode ?? '') : '',
            '{dealer_business_licence}' => $userType === 'dealer' ? ($user->business_licence ?? '') : '',
            '{dealer_dob}'        => $userType === 'dealer' ? ($user->dob ?? '') : '',
        ];

        /* ================= DYNAMIC AGREEMENT FIELDS ================= */

        $dynamic = [];

        $fields = DB::table('agreement_field_values as afv')
                    ->join('fields as f', 'f.id', '=', 'afv.field_id')
                    ->where('afv.boat_order_agreement_id', $boatOrderAgreement->id)
                    ->select('f.label', 'afv.value')
                    ->get();

        foreach ($fields as $field) {
            $dynamic['{{'.Str::slug($field->label, '_').'}}'] = $field->value;
        }

        /* ================= FINAL ================= */

        $rawHtml =  str_replace(
            array_keys($system + $dynamic),
            array_values($system + $dynamic),
            $rawHtml
        );

        $html = view(
            'boat_order_agreement.pdf_template',
            compact('agreement', 'boatOrder', 'branding', 'user', 'userType', 'rawHtml', 'brand')
        )->render();

        return response()->json(['html_content' => $html]);

    }

    public function download($id)
    {
        // 1️⃣ Get the boat_order_agreement record
        $boatOrderAgreement = DB::table('boat_order_agreement')->where('id', $id)->first();
        if ( !$boatOrderAgreement) {
            abort(404, 'Agreement not found.');
        }

        // 2️⃣ Get related records
        $agreement = AgreementForm::find($boatOrderAgreement->agreement_form_id);
        if ( !$agreement) {
            abort(404, 'Agreement form not found.');
        }

        $boatOrder = DB::table('boat_order')->where('order_id', $boatOrderAgreement->order_id)->first();
        $branding = DB::table('brandings')->where('id', $boatOrderAgreement->branding_id)->first();


        $userType = $boatOrderAgreement->user_type;

        if ($userType === 'dealer') {
            $user = DB::table('users')->where('id', $boatOrderAgreement->user_id)->first();
        } else {
            $user = DB::table('customers')->where('id', $boatOrderAgreement->user_id)->first();
        }



        $brand = DB::table('boat_modules')
                   ->where('name', 'LIKE', '%' . $boatOrder->mfg . '%')->get()->first();
        // 3️⃣ Use custom agreement_html if available
        $rawHtml = $boatOrderAgreement->agreement_html ?? $agreement->html_content;




        $organizationkey = Session::get('organization_key');
        $env = env('AWS_SERVER') . '/' . $organizationkey;
        $orderdetails = DB::table('boat_order')
                          ->select('order_id', 'mfg', 'year')
                          ->where('order_id', $boatOrderAgreement->order_id)
                          ->where('delete_status', 0)->get()->first();
        $boats = DB::table('boat_modules')
                   ->where('name', 'LIKE', '%' . $boatOrder->mfg . '%')->get()->toArray();

        $bucketimagelogo = '';
        if ($boats[ 0 ]->boat_logo != "") {
            $imagepath = $env . '/' . $boats[ 0 ]->boat_logo;
            $bucketimagelogo = Storage::disk('s3')->temporaryUrl(
                $imagepath, Carbon::now()->addMinutes(3)
            );
        }

        /* ================= PRODUCT LOGO ================= */

        $productLogo = !empty($branding?->logo_url)
            ? '<img src="'.$branding->logo_url.'" height="60">'
            : '<img src="'.$bucketimagelogo.'" height="60">';

        /* ================= SYSTEM PLACEHOLDERS ================= */

        $system = [
            '{date}' => now()->format('d M Y'),

            // PRODUCT
            '{product_make}'  => $boatOrder->mfg ?? '',
            '{product_model}' => $boatOrder->model ?? '',
            '{product_year}'  => $boatOrder->year ?? '',
            '{product_hin}'   => $boatOrder->hull_id ?? '',
            '{product_vin}'   => $boatOrder->trailer_id ?? '',
            '{engine_sn}'     => $boatOrder->engine_no ?? '',

            // BRANDING
            '{product_logo}'      => $productLogo,
            '{brand_full_company}' => $branding->fullcompany ?? '',
            '{brand_phone}'        => $branding->phone ?? '',
            '{brand_email}'        => $branding->email_address ?? '',
            '{brand_company}'      => $branding->company ?? '',
            '{brand_address}'      => $branding->address ?? '',
            '{brand_abn}'          => $branding->abn ?? '',

            // CUSTOMER
            '{customer_first_name}' => $userType === 'customer' ? ($user->firstname ?? '') : '',
            '{customer_last_name}'  => $userType === 'customer' ? ($user->lastname ?? '') : '',
            '{customer_address_1}'  => $userType === 'customer' ? ($user->address1 ?? '') : '',
            '{customer_address_2}'  => $userType === 'customer' ? ($user->address2 ?? '') : '',
            '{customer_city}'       => $userType === 'customer' ? ($user->city ?? '') : '',
            '{customer_state}'      => $userType === 'customer' ? ($user->state ?? '') : '',
            '{customer_postcode}'   => $userType === 'customer' ? ($user->zip ?? '') : '',
            '{customer_birthday}'   => $userType === 'customer' ? ($user->dob ?? '') : '',

            // DEALER
            '{dealer_first_name}' => $userType === 'dealer' ? ($user->first_name ?? '') : '',
            '{dealer_last_name}'  => $userType === 'dealer' ? ($user->last_name ?? '') : '',
            '{dealer_business_name}'  => $userType === 'dealer' ? ($user->business_name ?? '') : '',
            '{dealer_address_1}'  => $userType === 'dealer' ? ($user->address ?? '') : '',
            '{dealer_city}'       => $userType === 'dealer' ? ($user->city ?? '') : '',
            '{dealer_state}'      => $userType === 'dealer' ? ($user->state ?? '') : '',
            '{dealer_postcode}'   => $userType === 'dealer' ? ($user->postcode ?? '') : '',
            '{dealer_business_licence}' => $userType === 'dealer' ? ($user->business_licence ?? '') : '',
            '{dealer_dob}'        => $userType === 'dealer' ? ($user->dob ?? '') : '',
        ];

        /* ================= DYNAMIC AGREEMENT FIELDS ================= */

        $dynamic = [];

        $fields = DB::table('agreement_field_values as afv')
                    ->join('fields as f', 'f.id', '=', 'afv.field_id')
                    ->where('afv.boat_order_agreement_id', $boatOrderAgreement->id)
                    ->select('f.label', 'afv.value')
                    ->get();

        foreach ($fields as $field) {
            $dynamic['{{'.Str::slug($field->label, '_').'}}'] = $field->value;
        }

        /* ================= FINAL ================= */

        $rawHtml =  str_replace(
            array_keys($system + $dynamic),
            array_values($system + $dynamic),
            $rawHtml
        );

        $parentusercheck = User::find($boatOrderAgreement->user_id);
        $country = DB::table('countries')->select('id', 'name', 'sortname')->where('id',
            @$parentusercheck->country)->first();
        $usermain = \auth()->user();
        $pdf = \PDF::loadView('boat_order_agreement.pdf_template',
            compact('agreement', 'boatOrder', 'branding', 'user', 'userType', 'rawHtml', 'brand', 'bucketimagelogo',
                'country', 'parentusercheck', 'usermain'));
        //return $pdf->stream();
        return $pdf->download('boat_order_agreement_' . $id . '.pdf');
    }

    private function applyPlaceholders(
        string $html,
        $boatOrderAgreement,
        $boatOrder,
        $branding,
        $user,
        $userType,
        $bucketimagelogo=''
    ) {



        /* ================= PRODUCT LOGO ================= */

        $productLogo = !empty($branding?->logo_url)
            ? '<img src="'.$branding->logo_url.'" height="60">'
            : '<img src="'.$bucketimagelogo.'" height="60">';

        /* ================= SYSTEM PLACEHOLDERS ================= */

        $system = [
            '{date}' => now()->format('d M Y'),

            // PRODUCT
            '{product_make}'  => $boatOrder->mfg ?? '',
            '{product_model}' => $boatOrder->model ?? '',
            '{product_year}'  => $boatOrder->year ?? '',
            '{product_hin}'   => $boatOrder->hull_id ?? '',
            '{product_vin}'   => $boatOrder->trailer_id ?? '',
            '{engine_sn}'     => $boatOrder->engine_no ?? '',

            // BRANDING
            '{product_logo}'      => $productLogo,
            '{brand_full_company}' => $branding->fullcompany ?? '',
            '{brand_phone}'        => $branding->phone ?? '',
            '{brand_email}'        => $branding->email ?? '',
            '{brand_company}'      => $branding->company ?? '',
            '{brand_address}'      => $branding->address ?? '',
            '{brand_abn}'          => $branding->abn ?? '',

            // CUSTOMER
            '{customer_first_name}' => $userType === 'customer' ? ($user->first_name ?? '') : '',
            '{customer_last_name}'  => $userType === 'customer' ? ($user->last_name ?? '') : '',
            '{customer_address_1}'  => $userType === 'customer' ? ($user->address1 ?? '') : '',
            '{customer_address_2}'  => $userType === 'customer' ? ($user->address2 ?? '') : '',
            '{customer_city}'       => $userType === 'customer' ? ($user->city ?? '') : '',
            '{customer_state}'      => $userType === 'customer' ? ($user->state ?? '') : '',
            '{customer_postcode}'   => $userType === 'customer' ? ($user->postcode ?? '') : '',
            '{customer_birthday}'   => $userType === 'customer' ? ($user->dob ?? '') : '',

            // DEALER
            '{dealer_first_name}' => $userType === 'dealer' ? ($user->first_name ?? '') : '',
            '{dealer_last_name}'  => $userType === 'dealer' ? ($user->last_name ?? '') : '',
            '{dealer_business_name}'  => $userType === 'dealer' ? ($user->business_name ?? '') : '',
            '{dealer_address_1}'  => $userType === 'dealer' ? ($user->address ?? '') : '',
            '{dealer_city}'       => $userType === 'dealer' ? ($user->city ?? '') : '',
            '{dealer_state}'      => $userType === 'dealer' ? ($user->state ?? '') : '',
            '{dealer_postcode}'   => $userType === 'dealer' ? ($user->postcode ?? '') : '',
            '{dealer_business_licence}' => $userType === 'dealer' ? ($user->business_licence ?? '') : '',
            '{dealer_dob}'        => $userType === 'dealer' ? ($user->dob ?? '') : '',
        ];

        /* ================= DYNAMIC AGREEMENT FIELDS ================= */

        $dynamic = [];

        $fields = DB::table('agreement_field_values as afv')
                    ->join('fields as f', 'f.id', '=', 'afv.field_id')
                    ->where('afv.boat_order_agreement_id', $boatOrderAgreement->id)
                    ->select('f.label', 'afv.value')
                    ->get();

        foreach ($fields as $field) {
            $dynamic['{{'.Str::slug($field->label, '_').'}}'] = $field->value;
        }

        /* ================= FINAL ================= */

        return str_replace(
            array_keys($system + $dynamic),
            array_values($system + $dynamic),
            $html
        );
    }




}
