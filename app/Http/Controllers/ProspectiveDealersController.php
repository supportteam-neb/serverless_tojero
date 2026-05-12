<?php

namespace App\Http\Controllers;

use App\Helpers\EmailLogs;
use App\Http\Requests\StoreProspectiveDealersRequest;
use App\Http\Requests\UpdateProspectiveDealersRequest;
use App\Models\ProspectiveDealers;
use App\Models\User;
use App\Models\WarrantyAttachments;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use PDF;
use DataTables;
use Illuminate\Support\Str;
use App\Models\FormTextContent;
use App\Helpers\LogActivity;
use App\Models\Status;




class ProspectiveDealersController extends Controller
{

    function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:admin-dashboard', ['only' => ['EditProspectiveDealerFrom','editdealershipadmin']]);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // Get records for logged-in user
        $formdata = ProspectiveDealers::where("user_id", Auth::id())->get();

        // If no records exist, create one
        if ($formdata->isEmpty()) {

            $prospect = new ProspectiveDealers;
            $prospect->user_id = Auth::id();
            $prospect->status = "Drafted";
            $prospect->form_name = "default";
            $prospect->save();

            return redirect('/prospectivedealer/' . $prospect->id . '/edit');
        }

        // If record(s) exist, show the index page
        return view('prospectivedealer.index', compact('formdata'));
    }


    public function StoreDealerForm(Request $request)
    {

        $input = $request->all();

        $prospect = new ProspectiveDealers;

        $prospect->user_id = $input['dealershipid'];
        $prospect->status = "Drafted";
        $prospect->form_name =$input['dealership_form'];
        $prospect->save();
        $id = $prospect->id;
        $user_id = $prospect->user_id;
        return redirect('/users/' . $user_id . '/edit?page=dealer');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {

        $formContents = FormTextContent::all()->pluck('content', 'key');

        return view('prospectivedealer.create', compact('formContents'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \App\Http\Requests\StoreProspectiveDealersRequest $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        print_r($request->all());
        die;
    }

    public function EditProspectiveDealerFrom()
    {

        $formContents = FormTextContent::all()->pluck('content', 'key');

        if ( !empty($formContents[ 'pdf_image' ])) {
            $organizationkey = Session::get('organization_key');
            $env = env('AWS_SERVER') . '/' . $organizationkey;
            $imagepath = $env . '/prospectivepdf/' . $formContents[ 'pdf_image' ];
            $pdfimageurl = Storage::disk('s3')->temporaryUrl(
                $imagepath, Carbon::now()->addMinutes(2)
            );
        } else {
            $pdfimageurl = "https://s3.ap-southeast-2.amazonaws.com/tigeboats.com.au/hullplan-pdf-img/2023-Tige-Boats-Z1-BradenCollum-10025.png";

        }

        return view('prospectivedealer.prospectivedealerform', compact('formContents', 'pdfimageurl'));
    }

    public function saveContent(Request $request)
    {
        $request->validate([
            'key'     => 'required|string',
            'content' => 'required|string',
        ]);

        $input = $request->all();
        $formName = $input['form_name'];
        $key = $input['key'];
        $newContent = $input['content'];

        $existing = FormTextContent::where('form_name', $formName)->where('key', $key)->first();
        $oldContent = $existing->content ?? null;

        FormTextContent::updateOrCreate(
            ['form_name' => $formName, 'key' => $key],
            ['content' => $newContent]
        );

        if ($oldContent !== $newContent) {
            $user = Auth::user()->name ?? 'System';
            $msg = "$user updated field '$key' in form '$formName'";
            if ($oldContent !== null) {
                $msg .= " (Old: '" . $oldContent . "' → New: '" . $newContent . "')";
            }
            \LogActivity::addToLog($msg, 'form');
        }

        return response()->json(['status' => 'saved']);
    }


    public function updateFrmFields(Request $request)
    {

        $input = $request->all();
        $form_name = $input[ 'formname' ];

        $user = Auth::user();

        // General form update log
        LogActivity::addToLog("{$user->name} started updating form: {$form_name}", 'form');


        foreach ($request->except('_token', 'pdf_image') as $key => $value) {

            $existing = FormTextContent::where('form_name', $form_name)->where('key', $key)->first();

            // Only log if content actually changed
            if (!$existing || $existing->content !== $value) {
                LogActivity::addToLog("{$user->name} updated field '{$key}' in form '{$form_name}'", 'form');
            }

            FormTextContent::updateOrCreate(
                [
                    'form_name' => $form_name,
                    'key'       => $key
                ],
                ['content' => $value]
            );
        }


        // Handle file upload (e.g., image)
        if ($request->hasFile('pdf_image')) {

            $organizationkey = Session::get('organization_key');
            $env = env('AWS_SERVER') . '/' . $organizationkey;
            $file = $request->file('pdf_image');

            $replace = preg_replace('/\s+/', '_', $file->getClientOriginalName());
            $fileName = time() . '_' . $replace;

            Storage::disk('s3')->put($env . '/prospectivepdf/' . $fileName, file_get_contents($file));

            FormTextContent::updateOrCreate(
                [
                    'form_name' => $form_name,
                    'key'       => 'pdf_image'
                ],
                ['content' => $fileName]
            );

            LogActivity::addToLog("{$user->name} uploaded new PDF image '{$fileName}' for form '{$form_name}'", 'form');

        }


        return redirect()->route('form-builder.list')->with('success',
            'Form content updated successfully.')->with('active_tab', 'pdf');
    }

    /**
     * Display the specified resource.
     *
     * @param \App\Models\ProspectiveDealers $prospectiveDealers
     * @return \Illuminate\Http\Response
     */
    public function show(ProspectiveDealers $prospectivedealer)
    {

        if (Auth::id() != $prospectivedealer->user_id) {
            abort(403);
        }
        if ($prospectivedealer->status == "Drafted") {

            return redirect('/prospectivedealer');
        }

        $user = Auth::user();

        $floor_finance = $user->floor_finance;

        if ($floor_finance == "") {
            $floor_finance = 0;
        }
        $attachments = DB::table('prospective_attachments')->select('prospective_attachments.*',
            'users.name')->join('users', 'prospective_attachments.created_by', '=', 'users.id')
                         ->where('prospective_attachments.user_id', Auth::id())
                         ->get()->toArray();

        $employer_row = json_decode(@$prospectivedealer->employer_row);
        $position_row = json_decode(@$prospectivedealer->position_row);
        $period_row = json_decode(@$prospectivedealer->period_row);
        $city_row = json_decode(@$prospectivedealer->city_row);
        $reason_row = json_decode(@$prospectivedealer->reason_row);

        $previousbusiness = array();

        $employer_row = isset($employer_row) ? $employer_row : array();
        for ($i = 0; $i < count($employer_row); $i++) {

            $alldata = array();

            $alldata[ 'employer_row' ] = $employer_row[ $i ];
            $alldata[ 'position_row' ] = $position_row[ $i ];
            $alldata[ 'period_row' ] = $period_row[ $i ];
            $alldata[ 'city_row' ] = $city_row[ $i ];
            $alldata[ 'reason_row' ] = $reason_row[ $i ];


            $previousbusiness[] = $alldata;

        }


        $year_row = json_decode(@$prospectivedealer->year_row);
        $franchise_row = json_decode(@$prospectivedealer->franchise_row);
        $new_row = json_decode(@$prospectivedealer->new_row);
        $market_row = json_decode(@$prospectivedealer->market_row);
        $used_row = json_decode(@$prospectivedealer->used_row);
        $parts_row = json_decode(@$prospectivedealer->parts_row);
        $service_row = json_decode(@$prospectivedealer->service_row);
        $pf_row = json_decode(@$prospectivedealer->pf_row);

        $year_row = isset($year_row) ? $year_row : array();
        $businesshistory = array();


        for ($i = 0; $i < count($year_row); $i++) {

            $alldata = array();

            $alldata[ 'year_row' ] = $year_row[ $i ];
            $alldata[ 'franchise_row' ] = $franchise_row[ $i ];
            $alldata[ 'new_row' ] = $new_row[ $i ];
            $alldata[ 'market_row' ] = $market_row[ $i ];
            $alldata[ 'used_row' ] = $used_row[ $i ];
            $alldata[ 'parts_row' ] = $parts_row[ $i ];
            $alldata[ 'service_row' ] = $service_row[ $i ];
            $alldata[ 'pf_row' ] = $pf_row[ $i ];


            $businesshistory[] = $alldata;

        }

        /*$bailment_surname_row = json_decode(@$prospectivedealer->bailment_surname_row);
        $bailment_name_row = json_decode(@$prospectivedealer->bailment_name_row);
        $bailment_age_row = json_decode(@$prospectivedealer->bailment_age_row);
        $bailment_dob_row = json_decode(@$prospectivedealer->bailment_dob_row);
        $bailment_drno_row = json_decode(@$prospectivedealer->bailment_drno_row);
        $bailment_drexpiry_row = json_decode(@$prospectivedealer->bailment_drexpiry_row);
        $bailment_work_row = json_decode(@$prospectivedealer->bailment_work_row);
        $bailment_mobile_row = json_decode(@$prospectivedealer->bailment_mobile_row);

        $bailment_email_row = json_decode(@$prospectivedealer->bailment_email_row);
        $bailment_residence_row = json_decode(@$prospectivedealer->bailment_residence_row);
        $bailment_dateappointed_row = json_decode(@$prospectivedealer->bailment_dateappointed_row);
        $bailment_share_row = json_decode(@$prospectivedealer->bailment_share_row);
        $bailment_ownership_row = json_decode(@$prospectivedealer->bailment_ownership_row);

        $bailment_surname_row = isset($bailment_surname_row) ? $bailment_surname_row : array();
        $bailments = array();


        for ($i = 0; $i < count($bailment_surname_row); $i++) {

            $alldata = array();

            $alldata[ 'bailment_surname_row' ] = $bailment_surname_row[ $i ];
            $alldata[ 'bailment_name_row' ] = $bailment_name_row[ $i ];
            $alldata[ 'bailment_age_row' ] = $bailment_age_row[ $i ];
            $alldata[ 'bailment_dob_row' ] = $bailment_dob_row[ $i ];
            $alldata[ 'bailment_drno_row' ] = $bailment_drno_row[ $i ];
            $alldata[ 'bailment_drexpiry_row' ] = $bailment_drexpiry_row[ $i ];
            $alldata[ 'bailment_work_row' ] = @$bailment_work_row[ $i ];
            $alldata[ 'bailment_mobile_row' ] = $bailment_mobile_row[ $i ];
            $alldata[ 'bailment_email_row' ] = $bailment_email_row[ $i ];
            $alldata[ 'bailment_residence_row' ] = $bailment_residence_row[ $i ];
            $alldata[ 'bailment_dateappointed_row' ] = $bailment_dateappointed_row[ $i ];
            $alldata[ 'bailment_share_row' ] = @$bailment_share_row[ $i ];
            $alldata[ 'bailment_ownership_row' ] = $bailment_ownership_row[ $i ];


            $bailments[] = $alldata;

        }*/

        $notes = DB::table('prospective_notes')->select('prospective_notes.*', 'users.name')->join('users',
            'prospective_notes.created_from', '=', 'users.id')
                   ->where('prospective_notes.prospective_id', $prospectivedealer->id)
            //  ->whereIn('warranty_notes.created_from', $userids)
                   ->get()->toArray();

        $bailments = DB::table('prospective_bailment')->select('prospective_bailment.*')
                       ->where('prospective_bailment.prospective_id', $prospectivedealer->id)
                       ->get()->toArray();
        $formContents = FormTextContent::all()->pluck('content', 'key');

        return view('prospectivedealer.show',
            compact('prospectivedealer', 'attachments', 'previousbusiness', 'businesshistory', 'bailments', 'notes',
                'floor_finance', 'formContents'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param \App\Models\ProspectiveDealers $prospectiveDealers
     * @return \Illuminate\Http\Response
     */
    public function edit(ProspectiveDealers $prospectivedealer)
    {


        if (Auth::id() != $prospectivedealer->user_id) {
            abort(403);
        }
        if ($prospectivedealer->status != "Drafted" && $prospectivedealer->status !== "Info Required") {

           // return redirect('/prospectivedealer');
        }

        $user = Auth::user();

        $floor_finance = $user->floor_finance;

        if ($floor_finance == "") {
            $floor_finance = 0;
        }
        $attachments = DB::table('prospective_attachments')->select('prospective_attachments.*',
            'users.name')->join('users', 'prospective_attachments.created_by', '=', 'users.id')
                         ->where('prospective_attachments.user_id', Auth::id())
                         ->get()->toArray();

        $employer_row = json_decode(@$prospectivedealer->employer_row);
        $position_row = json_decode(@$prospectivedealer->position_row);
        $period_row = json_decode(@$prospectivedealer->period_row);
        $city_row = json_decode(@$prospectivedealer->city_row);
        $reason_row = json_decode(@$prospectivedealer->reason_row);

        $previousbusiness = array();

        $employer_row = isset($employer_row) ? $employer_row : array();
        for ($i = 0; $i < count($employer_row); $i++) {

            $alldata = array();

            $alldata[ 'employer_row' ] = @$employer_row[ $i ];
            $alldata[ 'position_row' ] = @$position_row[ $i ];
            $alldata[ 'period_row' ] = @$period_row[ $i ];
            $alldata[ 'city_row' ] = @$city_row[ $i ];
            $alldata[ 'reason_row' ] = @$reason_row[ $i ];


            $previousbusiness[] = $alldata;

        }


        $year_row = json_decode(@$prospectivedealer->year_row);
        $franchise_row = json_decode(@$prospectivedealer->franchise_row);
        $new_row = json_decode(@$prospectivedealer->new_row);
        $market_row = json_decode(@$prospectivedealer->market_row);
        $used_row = json_decode(@$prospectivedealer->used_row);
        $parts_row = json_decode(@$prospectivedealer->parts_row);
        $service_row = json_decode(@$prospectivedealer->service_row);
        $pf_row = json_decode(@$prospectivedealer->pf_row);

        $year_row = isset($year_row) ? $year_row : array();
        $businesshistory = array();


        for ($i = 0; $i < count($year_row); $i++) {

            $alldata = array();

            $alldata[ 'year_row' ] = @$year_row[ $i ];
            $alldata[ 'franchise_row' ] = @$franchise_row[ $i ];
            $alldata[ 'new_row' ] = @$new_row[ $i ];
            $alldata[ 'market_row' ] = @$market_row[ $i ];
            $alldata[ 'used_row' ] = @$used_row[ $i ];
            $alldata[ 'parts_row' ] = @$parts_row[ $i ];
            $alldata[ 'service_row' ] = @$service_row[ $i ];
            $alldata[ 'pf_row' ] = @$pf_row[ $i ];


            $businesshistory[] = $alldata;

        }


        $notes = DB::table('prospective_notes')->select('prospective_notes.*', 'users.name')->join('users',
            'prospective_notes.created_from', '=', 'users.id')
                   ->where('prospective_notes.prospective_id', $prospectivedealer->id)
            //  ->whereIn('warranty_notes.created_from', $userids)
                   ->get()->toArray();

        $bailments = DB::table('prospective_bailment')->select('prospective_bailment.*')
                       ->where('prospective_bailment.prospective_id', $prospectivedealer->id)
                       ->get()->toArray();

        $user = Auth::user();
        $formname = $prospectivedealer->form_name;
        $formContents = FormTextContent::where('form_name', $prospectivedealer->form_name)->pluck('content', 'key');

        $assignedProducts = DB::table('form_assigned_products')
                              ->where('form_name', $prospectivedealer->form_name)
                              ->get()
                              ->keyBy('boat_module_id');

//print_r($assignedProducts[2]->value); die;


        $userboats = json_decode($user->boats);

        $boat_modules = DB::table('boat_modules')->whereIn('id', $assignedProducts->keys())->get();

        // Get distinct financial years (based on created_at)
        $years = DB::table('boat_order')
                   ->whereNotNull('created_at')
                   ->whereRaw("YEAR(created_at) > 2000")
                   ->selectRaw("DISTINCT YEAR(created_at) as financial_year")
                   ->orderByDesc('financial_year')
                   ->pluck('financial_year');

        $year_id = $years[ 0 ];
        //$year_id = 2023;

        return view('prospectivedealer.edit',
            compact('prospectivedealer', 'attachments', 'previousbusiness', 'businesshistory', 'bailments', 'notes',
                'floor_finance', 'formContents', 'boat_modules', 'user', 'year_id', 'formname'));
    }


    public function editdealershipadmin($id)
    {


        $prospectivedealer = ProspectiveDealers::where("id", $id)->first();
        if ($prospectivedealer->status != "Drafted" && $prospectivedealer->status !== "Info Required") {

            // return redirect('/prospectivedealer');
        }

        $user = User::find($prospectivedealer->user_id);
        $prospectivedealer = ProspectiveDealers::where("user_id", $prospectivedealer->user_id)->first();

        $floor_finance = $user->floor_finance;

        if ($floor_finance == "") {
            $floor_finance = 0;
        }
        $attachments = DB::table('prospective_attachments')->select('prospective_attachments.*',
            'users.name')->join('users', 'prospective_attachments.created_by', '=', 'users.id')
                         ->where('prospective_attachments.user_id', $user->id)
                         ->get()->toArray();

        $employer_row = json_decode(@$prospectivedealer->employer_row);
        $position_row = json_decode(@$prospectivedealer->position_row);
        $period_row = json_decode(@$prospectivedealer->period_row);
        $city_row = json_decode(@$prospectivedealer->city_row);
        $reason_row = json_decode(@$prospectivedealer->reason_row);

        $previousbusiness = array();

        $employer_row = isset($employer_row) ? $employer_row : array();
        for ($i = 0; $i < count($employer_row); $i++) {

            $alldata = array();

            $alldata[ 'employer_row' ] = @$employer_row[ $i ];
            $alldata[ 'position_row' ] = @$position_row[ $i ];
            $alldata[ 'period_row' ] = @$period_row[ $i ];
            $alldata[ 'city_row' ] = @$city_row[ $i ];
            $alldata[ 'reason_row' ] = @$reason_row[ $i ];


            $previousbusiness[] = $alldata;

        }


        $year_row = json_decode(@$prospectivedealer->year_row);
        $franchise_row = json_decode(@$prospectivedealer->franchise_row);
        $new_row = json_decode(@$prospectivedealer->new_row);
        $market_row = json_decode(@$prospectivedealer->market_row);
        $used_row = json_decode(@$prospectivedealer->used_row);
        $parts_row = json_decode(@$prospectivedealer->parts_row);
        $service_row = json_decode(@$prospectivedealer->service_row);
        $pf_row = json_decode(@$prospectivedealer->pf_row);

        $year_row = isset($year_row) ? $year_row : array();
        $businesshistory = array();


        for ($i = 0; $i < count($year_row); $i++) {

            $alldata = array();

            $alldata[ 'year_row' ] = @$year_row[ $i ];
            $alldata[ 'franchise_row' ] = @$franchise_row[ $i ];
            $alldata[ 'new_row' ] = @$new_row[ $i ];
            $alldata[ 'market_row' ] = @$market_row[ $i ];
            $alldata[ 'used_row' ] = @$used_row[ $i ];
            $alldata[ 'parts_row' ] = @$parts_row[ $i ];
            $alldata[ 'service_row' ] = @$service_row[ $i ];
            $alldata[ 'pf_row' ] = @$pf_row[ $i ];


            $businesshistory[] = $alldata;

        }
        $notes = DB::table('prospective_notes')->select('prospective_notes.*', 'users.name')->join('users',
            'prospective_notes.created_from', '=', 'users.id')
                   ->where('prospective_notes.prospective_id', @$prospectivedealer->id)
            //  ->whereIn('warranty_notes.created_from', $userids)
                   ->get()->toArray();

        $bailments = DB::table('prospective_bailment')->select('prospective_bailment.*')
                       ->where('prospective_bailment.prospective_id', @$prospectivedealer->id)
                       ->get()->toArray();

        $formContents = FormTextContent::where('form_name', $prospectivedealer->form_name)
                                       ->pluck('content', 'key')
                                       ->toArray();

        $formNames = FormTextContent::select('form_name')
                                    ->distinct()
                                    ->orderBy('form_name')
                                    ->pluck('form_name');
        // Get distinct financial years (based on created_at)
        $years = DB::table('boat_order')
                   ->whereNotNull('created_at')
                   ->whereRaw("YEAR(created_at) > 2000")
                   ->selectRaw("DISTINCT YEAR(created_at) as financial_year")
                   ->orderByDesc('financial_year')
                   ->pluck('financial_year');

        $year_id = $years[ 0 ];

        $prospectiveStatuses = Status::where('type', 'prospective')
            ->where('is_active', 1)
            ->orderBy('sort_order')
            ->pluck('label');

        return view('prospectivedealer.editdealership',
            compact('prospectivedealer', 'attachments', 'previousbusiness', 'businesshistory', 'bailments', 'notes',
                'floor_finance', 'formContents',  'user', 'formNames','year_id','prospectiveStatuses'));
    }
    /**
     * Update the specified resource in storage.
     *
     * @param \App\Http\Requests\UpdateProspectiveDealersRequest $request
     * @param \App\Models\ProspectiveDealers                     $prospectiveDealers
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, ProspectiveDealers $prospectivedealer)
    {


        $input = $request->all();
        $prospective = ProspectiveDealers::find($prospectivedealer->id);


        if(@$input['useridprospective'] != "")
        {
            $input[ 'user_id' ] = $input['useridprospective'];
        }else{
        $input[ 'user_id' ] = Auth::id();
        }
        if (@$input[ 'action' ] == "later" || @$input[ 'actionnew' ] || @$input[ 'userprospect' ] == "yes" || @$input[ 'userprospect' ] == "profile") {
            $input[ 'status' ] = "Drafted";
        }
        if (@$input[ 'actionnew' ] == "save") {

            if ($prospective->status == "Info Required") {
                $input[ 'status' ] = "Resubmitted";
            } elseif ($prospective->status == "Drafted") {
                $input[ 'status' ] = "Submitted";
            }
        }
        $input[ 'company_acn_abn' ] = json_encode(@$input[ 'company_acn_abn' ]);


        $input[ 'physical_facilities_locatons' ] = json_encode(@$input[ 'physical_facilities_locatons' ]);


        $input[ 'employer_row' ] = json_encode(@$input[ 'employer_row' ]);
        $input[ 'position_row' ] = json_encode(@$input[ 'position_row' ]);
        $input[ 'period_row' ] = json_encode(@$input[ 'period_row' ]);
        $input[ 'city_row' ] = json_encode(@$input[ 'city_row' ]);
        $input[ 'reason_row' ] = json_encode(@$input[ 'reason_row' ]);

        $input[ 'year_row' ] = json_encode(@$input[ 'year_row' ]);
        $input[ 'franchise_row' ] = json_encode(@$input[ 'franchise_row' ]);
        $input[ 'new_row' ] = json_encode(@$input[ 'new_row' ]);
        $input[ 'market_row' ] = json_encode(@$input[ 'market_row' ]);
        $input[ 'used_row' ] = json_encode(@$input[ 'used_row' ]);
        $input[ 'parts_row' ] = json_encode(@$input[ 'parts_row' ]);
        $input[ 'service_row' ] = json_encode(@$input[ 'service_row' ]);
        $input[ 'pf_row' ] = json_encode(@$input[ 'pf_row' ]);


        $input[ 'business_interest' ] = nl2br($input[ 'business_interest' ]);

        // str_replace("\n", '<br />',  $input[ 'business_interest' ]);
        $prospective->update($input);

        //First email to admin when Submitted

        //Send first email
        if (@$input[ 'status' ] == 'Submitted') {

            $user = Auth::user();
            $edit_preferences = DB::table('email_preferences_admin')->select('email')
                                  ->where(['type' => 'boat',])->get()->toArray();
            $email = [];
            foreach ($edit_preferences as $value) {
                $email[] = trim($value->email);
            }

            $send = [
                'email'   => $email,
                'subject' => env('APP_NAME') . " - Prospective Dealer Form Submitted",
                'content' => [
                    'user_name' => $user->name,

                ],
            ];

            Mail::send('mail.prospective_submitted', $send, function ($message) use ($send) {
                $message->to($send[ 'email' ])->subject($send[ 'subject' ]);
            });
        }

        if (@$input[ 'status' ] == 'Resubmitted') {

            $user = Auth::user();
            $edit_preferences = DB::table('email_preferences_admin')->select('email')
                                  ->where(['type' => 'boat',])->get()->toArray();
            $email = [];
            foreach ($edit_preferences as $value) {
                $email[] = trim($value->email);
            }

            $send = [
                'email'   => $email,
                'subject' => env('APP_NAME') . " - Prospective Dealer Form Resubmitted",
                'content' => [
                    'user_name' => $user->name,

                ],
            ];

            Mail::send('mail.prospective_submitted', $send, function ($message) use ($send) {
                $message->to($send[ 'email' ])->subject($send[ 'subject' ]);
            });
        }


        $primarycontactname = $input[ 'primary_contact_person_name' ];
        $primaryphone = $input[ 'primary_phone' ];
        $primaryfax = $input[ 'primary_fax' ];
        $primaryemail = $input[ 'primary_email' ];
        $primaryaddress = $input[ 'primary_address' ];
        $primarycity = $input[ 'primary_city' ];
        $primarystate = $input[ 'primary_state' ];
        $primarycountry = $input[ 'primary_country' ];
        $primaryzip = $input[ 'primary_zip' ];


        $companyname = $input[ 'company_name' ];
        $companyregisteredoffice = $input[ 'company_registered_office' ];
        $companybusinessoffice = $input[ 'company_business_office' ];
        $companydateincorporated = $input[ 'company_date_incorporated' ];
        $companyacnabn = json_encode($input[ 'company_acn_abn' ]);
        $company_registered_office_nopobox = @$input[ 'company_registered_office_nopobox' ];
        $company_city = $input[ 'company_city' ];
        $company_state = $input[ 'company_state' ];
        $company_postcode = $input[ 'company_postcode' ];
        $company_phone = $input[ 'company_phone' ];
        $company_fax = $input[ 'company_fax' ];
        $company_email = $input[ 'company_email' ];

        $marine_dealership = @$input[ 'marine_dealership' ];
        $marine_dealership_position = @$input[ 'marine_dealership_position' ];

        $employer_row = @$input[ 'employer_row' ];
        $position_row = @$input[ 'position_row' ];
        $period_row = @$input[ 'period_row' ];
        $city_row = @$input[ 'city_row' ];
        $reason_row = @$input[ 'reason_row' ];

        $physical_facilities_locatons = json_encode($input[ 'physical_facilities_locatons' ]);

        $business_interest = @$input[ 'business_interest' ];

        $showroom_building = @$input[ 'showroom_building' ];
        $showroom_yard = @$input[ 'showroom_yard' ];
        $used_building = @$input[ 'used_building' ];
        $used_yard = @$input[ 'used_yard' ];
        $parts_building = $input[ 'parts_building' ];
        $parts_yard = $input[ 'parts_yard' ];
        $service_building = $input[ 'service_building' ];
        $service_yard = $input[ 'service_yard' ];
        $customer_building = $input[ 'customer_building' ];
        $customer_yard = $input[ 'customer_yard' ];
        $employee_building = $input[ 'employee_building' ];
        $employee_yard = $input[ 'employee_yard' ];
        $storage_building = $input[ 'storage_building' ];
        $storage_yard = $input[ 'storage_yard' ];
        $general_building = $input[ 'general_building' ];
        $general_yard = $input[ 'general_yard' ];
        $other_building = $input[ 'other_building' ];
        $other_yard = $input[ 'other_yard' ];

        $new_currentstaffing = $input[ 'new_currentstaffing' ];
        $new_proposedstaffing = $input[ 'new_proposedstaffing' ];
        $new_namepersonnel = $input[ 'new_namepersonnel' ];
        $used_currentstaffing = $input[ 'used_currentstaffing' ];
        $used_proposedstaffing = $input[ 'used_proposedstaffing' ];
        $used_namepersonnel = $input[ 'used_namepersonnel' ];
        $service_currentstaffing = $input[ 'service_currentstaffing' ];
        $service_proposedstaffing = $input[ 'service_proposedstaffing' ];
        $service_namepersonnel = $input[ 'service_namepersonnel' ];
        $parts_currentstaffing = $input[ 'parts_currentstaffing' ];
        $parts_proposedstaffing = $input[ 'parts_proposedstaffing' ];
        $parts_namepersonnel = $input[ 'parts_namepersonnel' ];
        $admin_currentstaffing = $input[ 'admin_currentstaffing' ];
        $admin_proposedstaffing = $input[ 'admin_proposedstaffing' ];
        $admin_namepersonnel = $input[ 'admin_namepersonnel' ];
        $other_currentstaffing = $input[ 'other_currentstaffing' ];
        $other_proposedstaffing = $input[ 'other_proposedstaffing' ];
        $other_namepersonnel = $input[ 'other_namepersonnel' ];


        $year_row = @$input[ 'year_row' ];
        $franchise_row = @$input[ 'franchise_row' ];
        $new_row = @$input[ 'new_row' ];
        $market_row = @$input[ 'market_row' ];
        $used_row = @$input[ 'used_row' ];
        $parts_row = @$input[ 'parts_row' ];
        $service_row = @$input[ 'service_row' ];
        $pf_row = @$input[ 'pf_row' ];


        if(@$input[ 'userprospect' ] == "yes")
        {
            return redirect('/users/' . $prospectivedealer->user_id . '/edit?page=dealer')->with('success',
                'Saved successfully.');

        }elseif (@$input[ 'dealershipform' ] == "yes") {

            return redirect('/dealershipform/' . $prospectivedealer->id.'/edit')->with('success',
                'Saved successfully.');
        }elseif (@$input[ 'userprospect' ] == "profile") {

            return redirect('/users/editprofile/' . $prospectivedealer->user_id)->with('success',
                'Saved successfully.');
        }else{
        return redirect('/prospectivedealer/' . $prospectivedealer->id . '/edit')->with('success',
            'Saved successfully.');
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param \App\Models\ProspectiveDealers $prospectiveDealers
     * @return \Illuminate\Http\Response
     */
    public function destroy(ProspectiveDealers $prospectivedealer)
    {
        //
    }

    public function dropzoneStore(Request $request)
    {

        // print_r($request); die;
        $maxFiles = DB::table('prospective_attachments')->where(['user_id' => $request->prospectivedealerid])->count();
        if ($maxFiles > 10) {
            return response('Files cannot be more than 10', 422);
        }
        $organizationkey = Session::get('organization_key');
        $env = env('AWS_SERVER') . '/' . $organizationkey;

        $image = $request->file('file');
        $fileInfo = $image->getClientOriginalName();
        $filename = pathinfo($fileInfo, PATHINFO_FILENAME);
        $extension = pathinfo($fileInfo, PATHINFO_EXTENSION);
        $file_name = $filename . '-' . time() . '.' . $extension;
        //  $image->move(public_path('uploads/gallery'),$file_name);
        Storage::disk('s3')->put($env . '/' . 'prospectiveattachments/' . $request->prospectivedealerid . '/' . $file_name,
            file_get_contents($image));


        $db = [

            'created_by'        => Auth::id(),
            'user_id'           => $request->prospectivedealerid,
            'original_filename' => $fileInfo,
            'filename'          => $file_name,
            'created_at'        => date('Y-m-d H:i:s'),
            'updated_at'        => date('Y-m-d H:i:s'),
        ];
        $attach_insert = DB::table('prospective_attachments')->insertOrIgnore($db);

        $insert = DB::getPdo()->lastInsertId();

        $lastinsert = DB::table('prospective_attachments')
                        ->select('prospective_attachments.*', 'users.name')
                        ->join('users', 'prospective_attachments.user_id', '=', 'users.id')
                        ->where('prospective_attachments.id', $insert)->first();


        $name = Auth::user()->name;
        $log = $name . " added new Attachment Prospective Dealer : " . $request->prospectivedealerid . " Image Name :  " . $file_name;
        \LogActivity::addToLog($log, $type = 'prospectivedealer');

        return response()->json(['success' => $file_name, 'lastinsert' => $lastinsert]);
    }

    public function DeleteAttachmentProspective(Request $request)
    {

        $input = $request->all();

        $attachment = DB::table('prospective_attachments')
                        ->select('prospective_attachments.*')
                        ->where('prospective_attachments.id', $input[ 'attachment_id' ])
                        ->where('prospective_attachments.user_id', $input[ 'user_id' ])
                        ->first();

        $organizationkey = Session::get('organization_key');
        $env = env('AWS_SERVER') . '/' . $organizationkey;
        Storage::disk('s3')->delete($env . '/' . 'prospectiveattachments/' . $attachment->user_id . '/' . $attachment->filename);

        DB::table('prospective_attachments')
          ->where('id', $input[ 'attachment_id' ])
          ->where('user_id', $input[ 'user_id' ])
          ->delete();

        $name = Auth::user()->name;
        $log = $name . " Deleted  Attachment from  Propective Dealer Form ID : " . $input[ 'attachment_id' ] . " Name :  " . $attachment->filename;
        \LogActivity::addToLog($log, $type = 'prospective');

        return response()->json(['success' => $attachment->filename]);


    }

    public function GetAttachments(Request $request)
    {

        if ($request->ajax()) {
            $input = $request->all();

            $images = DB::table('prospective_attachments')
                        ->where('id', $input[ 'attachment_id' ])
                        ->get()->first();

            $organizationkey = Session::get('organization_key');
            $env = env('AWS_SERVER') . '/' . $organizationkey;

            $imagepath = $env . '/' . 'prospectiveattachments/' . $images->user_id . '/' . $images->filename;
            $bucketimage = Storage::disk('s3')->temporaryUrl(
                $imagepath, Carbon::now()->addMinutes(2)
            );

            return $bucketimage;

        }


    }


    public function AddNewNote(Request $request)
    {


        if ($request->ajax()) {


            $user_id = $request->user_id;
            $prospective_id = $request->prospective_id;

            $note_desc = $request->note_desc;
            $created_by = Auth::id();

            $data = [
                'user_id'        => $user_id,
                'prospective_id' => $prospective_id,
                'created_from'   => $created_by,
                'notes'          => $note_desc,
                'created_at'     => date('Y-m-d H:i:s'),
                'updated_at'     => date('Y-m-d H:i:s'),
            ];
            $insert = DB::table('prospective_notes')->insertGetId($data);


            $name = Auth::user()->name;
            $log = $name . " added new Propective Dealer Note to  ID : " . $prospective_id . " Note:  " . $note_desc;
            \LogActivity::addToLog($log, $type = 'prospective');

            return DB::table('prospective_notes')
                     ->select('prospective_notes.*', 'users.name')
                     ->join('users', 'prospective_notes.created_from', '=', 'users.id')
                     ->where('prospective_notes.id', $insert)->first();

        }


    }

    public function DeleteNotes(Request $request)
    {


        if ($request->ajax()) {


            $note_id = $request->note_id;
            $prospective_id = $request->prospective_id;
            DB::table('prospective_notes')
              ->where('id', $note_id)
              ->where('prospective_id', $prospective_id)
              ->delete();
            $name = Auth::user()->name;
            $log = $name . " Deleted  Note from  Prospective ID : " . $prospective_id . " Note id :  " . $note_id;
            \LogActivity::addToLog($log, $type = 'prospective');

            return response()->json(['success' => '1']);

        }
    }

    public function SaveBailments(Request $request)
    {
        if ($request->ajax()) {

            $user_id = $request->user_id;
            $prospective_id = $request->prospective_id;

            $surname = $request->surname;
            $givenname = $request->givenname;
            $age = $request->age;
            $dob = $request->dob;

            $drno = $request->drno;
            $drexpiry = $request->drexpiry;
            $work = $request->work;
            $mobile = $request->mobile;
            $email = $request->email;
            $address = $request->address;
            $city = $request->city;
            $state = $request->state;
            $country = $request->country;
            $zip = $request->zip;

            $years_living = $request->years_living;
            $dateappointed = $request->dateappointed;
            $share_holder = $request->share_holder;
            $ownership = $request->ownership;

            if ($share_holder == "Yes") {
                $share_holder = 1;
            } else {
                $share_holder = 0;
            }

            $data = [
                'prospective_id' => $prospective_id,
                'user_id'        => $user_id,
                'surname'        => $surname,
                'givenname'      => $givenname,
                'age'            => $age,
                'dob'            => $dob,
                'drno'           => $drno,
                'drexpiry'       => $drexpiry,
                'work'           => $work,
                'mobile'         => $mobile,
                'email'          => $email,
                'address'        => $address,
                'city'           => $city,
                'state'          => $state,
                'country'        => $country,
                'zip'            => $zip,
                'years_living'   => $years_living,
                'dateappointed'  => $dateappointed,
                'share_holder'   => $share_holder,
                'ownership'      => $ownership,
                'created_at'     => date('Y-m-d H:i:s'),
                'updated_at'     => date('Y-m-d H:i:s'),
            ];
            $insert = DB::table('prospective_bailment')->insertGetId($data);


            $name = Auth::user()->name;
            $log = $name . " added new Applicant Propective Dealer  ID : " . $prospective_id;
            \LogActivity::addToLog($log, $type = 'prospective');

            return response()->json($insert);
        }

    }

    public function DeleteBailments(Request $request)
    {

        if ($request->ajax()) {


            $id = $request->id;
            $prospective_id = $request->prospective_id;
            DB::table('prospective_bailment')
              ->where('id', $id)
              ->where('prospective_id', $prospective_id)
              ->delete();
            $name = Auth::user()->name;
            $log = $name . " Deleted  Applicant from  Prospective ID : " . $prospective_id;
            \LogActivity::addToLog($log, $type = 'prospective');

            return response()->json(['success' => '1']);
        }
    }

    public function EditBailments(Request $request)
    {

        if ($request->ajax()) {

            $user_id = $request->user_id;
            $prospective_id = $request->prospective_id;

            $surname = $request->surname;
            $givenname = $request->givenname;
            $age = $request->age;
            $dob = $request->dob;

            $drno = $request->drno;
            $drexpiry = $request->drexpiry;
            $work = $request->work;
            $mobile = $request->mobile;
            $email = $request->email;
            $address = $request->address;
            $city = $request->city;
            $state = $request->state;
            $country = $request->country;
            $zip = $request->zip;

            $years_living = $request->years_living;
            $dateappointed = $request->dateappointed;
            $share_holder = $request->share_holder;
            $ownership = $request->ownership;
            if ($share_holder == "Yes") {
                $share_holder = 1;
            } else {
                $share_holder = 0;
            }

            $data = [
                'surname'       => $surname,
                'givenname'     => $givenname,
                'age'           => $age,
                'dob'           => $dob,
                'drno'          => $drno,
                'drexpiry'      => $drexpiry,
                'work'          => $work,
                'mobile'        => $mobile,
                'email'         => $email,
                'address'       => $address,
                'city'          => $city,
                'state'         => $state,
                'country'       => $country,
                'zip'           => $zip,
                'years_living'  => $years_living,
                'dateappointed' => $dateappointed,
                'share_holder'  => $share_holder,
                'ownership'     => $ownership,
                'updated_at'    => date('Y-m-d H:i:s'),
            ];

            DB::table('prospective_bailment')
              ->where('id', $request->bailement_id)
              ->update($data);

            return response()->json($request);

        }

    }

    public function StatusUpdate(Request $request)
    {

        if ($request->ajax()) {

            $user_id = $request->user_id;
            $prospective_id = $request->prospective_id;
            $status = $request->status;

            $formdata = ProspectiveDealers::where("id", $prospective_id)->first();


            $data = [
                'status'     => $status,
                'updated_at' => date('Y-m-d H:i:s'),
            ];

            DB::table('prospective_dealers')
              ->where('id', $prospective_id)
              ->where('user_id', $user_id)
              ->update($data);

            $name = Auth::user()->name;
            $log = $name . " Changes Status Propective Dealer  ID : " . $prospective_id . " To " . $status . " From " . $formdata->status;
            \LogActivity::addToLog($log, $type = 'prospective');


            $user = User::find($user_id);
            $edit_preferences = DB::table('users')->select('email')
                                  ->where(['id' => $formdata->user_id])->get()->toArray();
            $email = [];
            foreach ($edit_preferences as $value) {
                $email[] = trim($value->email);
            }

            $send = [
                'email'   => $email,
                'subject' => env('APP_NAME') . " - Prospective Dealer Form Status Update",
                'content' => [
                    'user_name' => $user->name,
                    'status'    => $status,

                ],
            ];

            Mail::send('mail.prospective_statusupdate', $send, function ($message) use ($send) {
                $message->to($send[ 'email' ])->subject($send[ 'subject' ]);
            });


            return response()->json($data);

        }

    }

    public function SendNoteEmail(Request $request)
    {

        if ($request->ajax()) {


            $prospective_id = $request->prospective_id;
            $notes = DB::table('prospective_notes')->select('prospective_notes.*')->where('prospective_notes.id',
                $request->note_id)->first();
            $user_id = $notes->user_id;
            $prospective_id = $notes->prospective_id;
            $note_desc = $notes->notes;

            $edit_preferences = DB::table('users')->select('email')
                                  ->where(['id' => $request->user_id])->get()->toArray();
            $email = [];
            foreach ($edit_preferences as $value) {
                $email[] = trim($value->email);
            }
            if (Auth::user()->hasRole(['Admin', 'SuperAdmin', 'master'])) {
                $emailId = DB::table('users')->select('id', 'email', 'name', 'parent_company')
                             ->where('id', $user_id)->first();

                $send = [
                    'email'   => $email,
                    'name'    => $emailId->name,
                    'subject' => env('APP_NAME') . " - Prospective Dealer Form New Note Added",
                    'message' => '<div>Hey ' . ucfirst($emailId->name) . ',</div><br>

                                <div>' . Auth::user()->name . ' has added notes in the Prospective Dealer Form: ' . $note_desc . '</div><br>
                                <div>Please log in to ' . env('APP_URL') . ' for more details. </div>
                                <br><div>Regards,</div>
                                <div>' . env('APP_NAME') . ' Team</div>',
                    'content' => [
                        'user_name'      => $emailId->email,
                        'prospective_id' => $prospective_id,
                        'notes'          => $note_desc,
                        'notes_added_by' => Auth::user()->name,
                    ],
                ];
                Mail::send([], [], function ($message) use ($send) {
                    $message->to($send[ 'email' ])
                            ->subject($send[ 'subject' ])->addPart($send[ 'message' ], 'text/html');
                });
                EmailLogs::sendLogs($emailId->id, $notes->part_id, 'prospective', $send[ 'email' ], $send[ 'subject' ],
                    $send[ 'message' ]);
//                Mail::send('mail.part_notes_admin', $send, function ($message) use ($send) {
//                    $message->to($send[ 'email' ])->subject($send[ 'subject' ]);
//                });
            } else {

                $admins = User::whereHas('roles', function ($q) {
                    $q->where('name', 'admin')->orwhere('name', 'Admin')->orwhere('name', 'SuperAdmin')->orwhere('name',
                        'master');
                })->get();

                $sendingemails = array();
                foreach ($admins as $admin) {

                    $sendingemails[] = $admin->email;


                }


                //$emailId = DB::table('users')->select('email', 'name')->where('id', $user_id)->first(); //Admin
                $emailId = DB::table('users')->select('email', 'name')->where('id', Auth::id())->first();
                $edit_preferences = DB::table('email_preferences_admin')->select('email')
                                      ->where(['type' => 'boat'])->get()->toArray();
                $email = [];
                foreach ($edit_preferences as $value) {
                    $email[] = trim($value->email);
                }

                $send = [
                    'email'   => $email,
                    'name'    => 'Team',
                    'subject' => env('APP_NAME') . " - Prospective Dealer Form New Note Added",
                    'content' => [
                        'user_name'      => $emailId->email,
                        'prospective_id' => $prospective_id,
                        'notes'          => $note_desc,
                        'notes_added_by' => $emailId->name,
                    ],
                ];
                Mail::send('mail.prospective_notes_user', $send, function ($message) use ($send) {
                    $message->to($send[ 'email' ])->subject($send[ 'subject' ]);
                });
            }
        }

    }


    public function SendNoteEmailAdmin(Request $request)
    {

        if ($request->ajax()) {


            $prospective_id = $request->prospective_id;
            $notes = DB::table('prospective_notes')->select('prospective_notes.*')->where('prospective_notes.id',
                $request->note_id)->first();
            $user_id = $notes->user_id;
            $prospective_id = $notes->prospective_id;
            $note_desc = $notes->notes;

            $edit_preferences = DB::table('users')->select('email')
                                  ->where(['id' => $request->user_id])->get()->toArray();

            $user = Auth::user($user_id);
            $email = [];
            foreach ($edit_preferences as $value) {
                $email[] = trim($value->email);
            }

            $send = [
                'email'   => $email,
                'name'    => 'Team',
                'subject' => env('APP_NAME') . " - Prospective Dealer Form New Note Added",
                'content' => [
                    'user_name'      => $user->name,
                    'prospective_id' => $prospective_id,
                    'notes'          => $note_desc,
                    'notes_added_by' => $user->name,
                ],
            ];

            Mail::send('mail.prospective_notes_admin', $send, function ($message) use ($send) {
                $message->to($send[ 'email' ])->subject($send[ 'subject' ]);
            });
        }
    }



    public function pdf(Request $request, $id)
    {
        $prospectivedealer = ProspectiveDealers::findOrFail($id);
        $user = User::findOrFail($prospectivedealer->user_id);
        $floor_finance = $user->floor_finance ?? 0;

        $attachments = DB::table('prospective_attachments')
                         ->select('prospective_attachments.*', 'users.name')
                         ->join('users', 'prospective_attachments.created_by', '=', 'users.id')
                         ->where('prospective_attachments.user_id', $prospectivedealer->user_id)
                         ->get()->toArray();

        // Decode rows
        $previousbusiness = collect(json_decode($prospectivedealer->employer_row, true) ?? [])
            ->map(function ($employer, $i) use ($prospectivedealer) {
                return [
                    'employer_row' => $employer,
                    'position_row' => json_decode($prospectivedealer->position_row, true)[$i] ?? '',
                    'period_row'   => json_decode($prospectivedealer->period_row, true)[$i] ?? '',
                    'city_row'     => json_decode($prospectivedealer->city_row, true)[$i] ?? '',
                    'reason_row'   => json_decode($prospectivedealer->reason_row, true)[$i] ?? '',
                ];
            })->toArray();

        $businesshistory = collect(json_decode($prospectivedealer->year_row, true) ?? [])
            ->map(function ($year, $i) use ($prospectivedealer) {
                return [
                    'year_row'      => $year,
                    'franchise_row' => json_decode($prospectivedealer->franchise_row, true)[$i] ?? '',
                    'new_row'       => json_decode($prospectivedealer->new_row, true)[$i] ?? '',
                    'market_row'    => json_decode($prospectivedealer->market_row, true)[$i] ?? '',
                    'used_row'      => json_decode($prospectivedealer->used_row, true)[$i] ?? '',
                    'parts_row'     => json_decode($prospectivedealer->parts_row, true)[$i] ?? '',
                    'service_row'   => json_decode($prospectivedealer->service_row, true)[$i] ?? '',
                    'pf_row'        => json_decode($prospectivedealer->pf_row, true)[$i] ?? '',
                ];
            })->toArray();

        $bailments = DB::table('prospective_bailment')
                       ->where('prospective_id', $prospectivedealer->id)
                       ->get()
                       ->toArray();

        $formContents = FormTextContent::where('form_name', $prospectivedealer->form_name)
                                       ->pluck('content', 'key')
                                       ->toArray();

        // Image Fallback
        if (!empty($formContents['pdf_image'])) {
            $imagepath = env('AWS_SERVER') . '/' . Session::get('organization_key') . '/prospectivepdf/' . $formContents['pdf_image'];
            $imageContent = Storage::disk('s3')->get($imagepath);
        } else {
            $imagepath = "https://s3.ap-southeast-2.amazonaws.com/tigeboats.com.au/hullplan-pdf-img/2023-Tige-Boats-Z1-BradenCollum-10025.png";
            $imageContent = file_get_contents($imagepath);
        }

        $imageType = pathinfo($imagepath, PATHINFO_EXTENSION);
        $base64 = 'data:image/' . $imageType . ';base64,' . base64_encode($imageContent);

        $formname = $prospectivedealer->form_name;
        $formContents = FormTextContent::where('form_name', $prospectivedealer->form_name)->pluck('content', 'key');

        $assignedProducts = DB::table('form_assigned_products')
                              ->where('form_name', $prospectivedealer->form_name)
                              ->get()
                              ->keyBy('boat_module_id');

//print_r($assignedProducts[2]->value); die;


        $userboats = json_decode($user->boats);

        $boat_modules = DB::table('boat_modules')->whereIn('id', $assignedProducts->keys())->get();

        // Get distinct financial years (based on created_at)
        $years = DB::table('boat_order')
                   ->whereNotNull('created_at')
                   ->whereRaw("YEAR(created_at) > 2000")
                   ->selectRaw("DISTINCT YEAR(created_at) as financial_year")
                   ->orderByDesc('financial_year')
                   ->pluck('financial_year');

        $year_id = $years[ 0 ];
$purchasetable = '<div class="purchaseplantable" id="purchaseplantable">';
        foreach ($boat_modules as $index => $module) {

            $boat_id = $module->id;
            $form_name = $formname;

            if (stripos($module->name, 'barletta') !== false) {
                $models = DB::table('boat_models')
                            ->select('*', DB::raw("SUBSTRING_INDEX(name, ' ', 1) as series"))
                            ->where('year_id', $year_id)
                            ->groupBy('series')
                            ->get()
                            ->toArray();
            } else {
                $models = DB::table('boat_models')
                            ->select('*', DB::raw("name as series"))
                            ->where('year_id', $year_id)
                            ->get()
                            ->toArray();
            }

            $models_plans = DB::table('purchase_plan')->select('*')
                              ->where('user_id', $prospectivedealer->user_id)
                              ->where('boat_id', $boat_id)
                              ->where('year', $year_id)
                              ->first();

            $purchasetable .= '<div class="table-responsive"><table id="dealer_purchase-pdf" border="1" class="table table-bordered" style="text-align: center; border-collapse:collapse; width: 100%" cellpadding="0" cellspacing="0">
                            <tbody>
                            <tr>
                                <td colspan="14" bgcolor="#1a4d80"><div class="col-md-12 header-bar" style="padding:10px;"><p>'.$form_name.' Exhibit A (“Dealer Purchase Plan”)<br/></p></div></td>
                            </tr>
                            <tr>
                                <th></th>
                                <th colspan="3">1st Quarter</th>
                                <th colspan="3">2nd Quarter</th>
                                <th colspan="3">3rd Quarter</th>
                                <th colspan="4">4th Quarter</th>
                            </tr>
                            <tr>
                                <td>Eligible Product</td>
                                <td>JUL</td>
                                <td>AUG</td>
                                <td>SEPT</td>
                                <td>OCT</td>
                                <td>NOV</td>
                                <td>DEC</td>
                                <td>JAN</td>
                                <td>FEB</td>
                                <td>MAR</td>
                                <td>APR</td>
                                <td>MAY</td>
                                <td>JUN</td>
                                <td>TOTAL</td>
                            </tr>';

            $quarter1 = 0;
            $quarter2 = 0;
            $quarter3 = 0;
            $quarter4 = 0;
            $allquarter = 0;
            $row1_total = 0;
            $row2_total = 0;
            $row3_total = 0;
            $row4_total = 0;
            $row5_total = 0;
            $row6_total = 0;
            $row7_total = 0;
            $row8_total = 0;
            $row9_total = 0;
            $row10_total = 0;
            $row11_total = 0;
            $row12_total = 0;
            if ($models_plans) {


                $models_datas = json_decode($models_plans->models_plan, true); // true = associative array

                foreach ($models_datas as $key => $values) {


                    $model_name = explode('_', $key);
                    $titlehead = '';
if($model_name[0] == 'Tige'){
    $titlehead = $model_name[1];
}else{
    $titlehead = $model_name[0];
}
                    $total_valuecolumn = 0;
                    $purchasetable .= '<tr id="monthly"><td><input  style="border: none;" type="text" value="' . $titlehead . '" disabled></td>';
                    $i = 2;
                    $j = 0;
                    $k = 0;

                    foreach ($values as $value) {

                        if ($j < 3) {
                            $quarter1 = $quarter1 + $values[ $j ];
                        }
                        if ($j >= 3 && $j < 6) {
                            $quarter2 = $quarter2 + $values[ $j ];
                        }
                        if ($j >= 6 && $j < 9) {
                            $quarter3 = $quarter3 + $values[ $j ];
                        }
                        if ($j >= 9 && $j < 12) {
                            $quarter4 = $quarter4 + $values[ $j ];
                        }

                        switch ($k) {

                            case 0:
                                $row1_total = $row1_total + $values[ $k ];
                                break;
                            case 1:
                                $row2_total = $row2_total + $values[ $k ];
                                break;
                            case 2:
                                $row3_total = $row3_total + $values[ $k ];
                                break;
                            case 3:
                                $row4_total = $row4_total + $values[ $k ];
                                break;
                            case 4:
                                $row5_total = $row5_total + $values[ $k ];
                                break;
                            case 5:
                                $row6_total = $row6_total + $values[ $k ];
                                break;
                            case 6:
                                $row7_total = $row7_total + $values[ $k ];
                                break;
                            case 7:
                                $row8_total = $row8_total + $values[ $k ];
                                break;
                            case 8:
                                $row9_total = $row9_total + $values[ $k ];
                                break;
                            case 9:
                                $row10_total = $row10_total + $values[ $k ];
                                break;
                            case 10:
                                $row11_total = $row11_total + $values[ $k ];
                                break;
                            case 11:
                                $row12_total = $row12_total + $values[ $k ];
                                break;

                        }
                        $total_valuecolumn = $total_valuecolumn + $value;
                        $purchasetable .= '<td>' . $value . '</td>';

                        $i++;
                        $j++;
                        $k++;

                    }

                    $purchasetable .= '<td>' . $total_valuecolumn . '</td>
                            </tr>';
                }

            } else {
                foreach ($models as $model) {

                    $model->name = str_replace(" ", "-", $model->name);
                    $purchasetable .= '<tr id="monthly" ><td >' . $model->series . '</td>
                                <td>0</td>
                                <td>0</td>
                                <td>0</td>
                                <td>0</td>
                                <td>0</td>
                                <td>0</td>
                                <td>0</td>
                                <td>0</td>
                                <td>0</td>
                                <td>0</td>
                                <td>0</td>
                                <td>0</td>
                                <td>0</td>
                            </tr>';

                }
            }
            $allquarter = $quarter1 + $quarter2 + $quarter3 + $quarter4;
            $purchasetable .= '<tr>
                                <td style="color:#1a4d80;">Product Monthly Totals</td>
                                <td>' . $row1_total . '</td>
                                <td>' . $row2_total . '</td>
                                <td>' . $row3_total . '</td>
                                <td>' . $row4_total . '</td>
                                <td>' . $row5_total . '</td>
                                <td>' . $row6_total . '</td>
                                <td>' . $row7_total . '</td>
                                <td>' . $row8_total . '</td>
                                <td>' . $row9_total . '</td>
                                <td>' . $row10_total . '</td>
                                <td>' . $row11_total . '</td>
                                <td>' . $row12_total . '</td>
                                <td>' . $allquarter . '</td>
                            </tr><tr>
                                <td style="color:#1a4d80;">Quarter Product Totals</td>
                                <td></td>
                                <td></td>
                                <td>' . $quarter1 . '</td>
                                <td></td>
                                <td></td>
                                <td>' . $quarter2 . '</td>
                                <td></td>
                                <td></td>
                                <td>' . $quarter3 . '</td>
                                <td></td>
                                <td></td>
                                <td>' . $quarter4 . '</td>
                                <td>' . $allquarter . '</td>
                            </tr></tbody>
                        </table></div>';

        }
$purchasetable .= '</div> <br />';
        // ✅ Render PDF using Snappy
        $pdf = PDF::loadView('prospectivedealer.pdf', [
            'prospectivedealer' => $prospectivedealer,
            'attachments'       => $attachments,
            'previousbusiness'  => $previousbusiness,
            'businesshistory'   => $businesshistory,
            'bailments'         => $bailments,
            'floor_finance'     => $floor_finance,
            'username'          => $user->name,
            'base64'            => $base64,
            'formContents'      => $formContents,
            'html' => $purchasetable,
        ]);
       // return $pdf->stream('prospective_' . $prospectivedealer->id . '.pdf');
        return $pdf->download('tojero_prospective' . $prospectivedealer->id . '_' . time() . '.pdf');
    }



    public function UpdateProspectiveTerms(Request $request)
    {
        $user_id = $request->user_id;
        $prospective_id = $request->prospective_id;

        $data = [
            'updated_at' => now()
        ];

        if ( !empty($request->read_product_service)) {
            $data[ 'read_product_service' ] = $request->read_product_service;
        }

        if ( !empty($request->terms_condition)) {
            $data[ 'terms_condition' ] = $request->terms_condition;
        }

        DB::table('prospective_dealers')
          ->where('id', $prospective_id)
          ->where('user_id', $user_id)
          ->update($data);
    }

}
