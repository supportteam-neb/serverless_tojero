<?php

namespace App\Http\Controllers;

use App\Models\ServiceAttachments;
use App\Models\ServiceCommunications;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use File;
use Illuminate\Support\Facades\Storage;
use Modules\BoatModule\Entities\BoatModule;
use ZipArchive;
use Str;
use Illuminate\Support\Facades\Auth;
use DataTables;
use App\Models\User;

class ServiceCommunicationsController extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:admin-dashboard', ['only' => ['index']]);
        $this->middleware('permission:admin-dashboard', ['only' => ['edit', 'update', 'store']]);

        $this->middleware('permission:service-communications', ['only' => ['Dealerindex', 'show']]);
    }

    public function index()
    {

        if (Auth::user()->hasRole('SuperAdmin') || Auth::user()->hasRole('master')) {

            $boats = BoatModule::get(["name", "id"]);
            $data = ServiceCommunications::all();
        } else {

            $authuser = Auth::user();
            $adminboats = $authuser->boats;
            $admindata = json_decode($adminboats, true) ?? []; // Decode JSON (or set empty array)

            $boats = BoatModule::wherein('id', $admindata)->get();
            $data =    ServiceCommunications::wherein('mfg', $admindata)->get();
        }

        return view('servicecommunications.index', compact('data', 'boats'));
    }

    public function Dealerindex()
    {

        $data = ServiceCommunications::all();
        $user = Auth::user();
        $userboats = json_decode($user->boats ?? '[]', true); // null-safe and ensures it's an array

// 1. Boats
        $boats = BoatModule::whereIn('id', $userboats)->get(['name', 'id']);

        return view('servicecommunications.dealerindex', compact('data', 'boats'));
    }


    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $data = ServiceCommunications::all();

        $boats = DB::table('boat_modules')->select('id', 'name')->get()->toArray();

        return view('servicecommunications.create', compact('data', 'boats'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {

        $input = $request->all();
        $service = ServiceCommunications::create($input);


        $name = Auth::user()->name;
        $log = $name . " Created New Service COmmunication <b>Name: " . $input[ 'name' ] . "</b><br />
            Level: <b>" . $input[ 'level' ] . "</b><br />Communication: <b>" . $input[ 'communication' ] . "</b><br />Coverage Type: <b>" . $input[ 'coverage_type' ] . "</b><br />
            Description: <b>" . $input[ 'description' ] . "</b><br />Must Be Corrected: <b>" . $input[ 'must_be_corrected' ] . "</b>";

        \OrderLogActivity::OrderaddToLog($log, $type = 'service', $service);

        $redirectpage = $input[ 'redirect' ];
        if ($redirectpage == "on") {

            return redirect('/servicecommunications')->with('success', 'Service Created successfully.');
        } elseif ($redirectpage == "off") {
            return redirect('/servicecommunications/' . $service->id . '/edit')->with('success',
                'Service Created successfully.');
        } else {

            return redirect('/servicecommunications')->with('success', 'Service Created successfully.');
        }
    }

    /**
     * Display the specified resource.
     *
     * @param \App\Models\ServiceCommunications $serviceCommunications
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $service = ServiceCommunications::where('id', $id)->where('delete_status', 0)->first();
        if ($service == null) {
            abort(403);
        }
        $attachments = DB::table('service_attachments')->select('service_attachments.*',
            'users.name')->join('users', 'service_attachments.created_by', '=', 'users.id')
                         ->where('service_id', $id)
                         ->get()->toArray();
        $boats = DB::table('boat_modules')->select('id', 'name')->get()->toArray();

        return view('servicecommunications.show', compact('service', 'attachments', 'boats'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param \App\Models\ServiceCommunications $serviceCommunications
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {

        $service = ServiceCommunications::where('id', $id)->where('delete_status', 0)->first();
        if ($service == null) {
            abort(403);
        }
        $attachments = DB::table('service_attachments')->select('service_attachments.*',
            'users.name')->join('users', 'service_attachments.created_by', '=', 'users.id')
                         ->where('service_id', $id)
                         ->get()->toArray();


        $boats = DB::table('boat_modules')->select('id', 'name')->get()->toArray();
        $mfg_name = DB::table('boat_modules')->where('id', $service->mfg)->pluck('name')->first();

        $servicehins = DB::table('service_hins')->select('service_hins.*', 'boat_order.dc_id')->join('boat_order',
            'service_hins.order_id', '=', 'boat_order.order_id')
                         ->where('service_id', $id)
                         ->get()->toArray();

        $assignedcount = 0;
        foreach ($servicehins as $servicehin) {

            $completed_date = $servicehin->completed_date;
            $warranty_id = $servicehin->warranty_id;

            if ($completed_date != null and $warranty_id != null) {

                $assignedcount = $assignedcount + 1;
            }
        }


        return view('servicecommunications.edit',
            compact('service', 'attachments', 'boats', 'mfg_name', 'assignedcount', 'servicehins'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request          $request
     * @param \App\Models\ServiceCommunications $serviceCommunications
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $input = $request->all();

        $service = ServiceCommunications::find($id);
        $oldservice = $service;


        $editdname = $oldservice->name == $input[ 'name' ] ? "" : " <br />Changed Name From " . $oldservice->name . " To " . $input[ 'name' ];

        $editMfg = $oldservice->mfg == $input[ 'mfg' ] ? "" : " <br />Changed Mfg From " . $oldservice->mfg . " To " . $input[ 'mfg' ];
        $editdlevel = $oldservice->level == $input[ 'level' ] ? "" : " <br />Changed Level From " . $oldservice->level . " To " . $input[ 'level' ];
        $editdcommunication = $oldservice->communication == $input[ 'communication' ] ? "" : " <br />Changed Communication From " . $oldservice->communication . " To " . $input[ 'communication' ];
        $editsafety_recall = $oldservice->safety_recall == $input[ 'safety_recall' ] ? "" : " <br />Changed Safety Recall From " . $oldservice->safety_recall . " To " . $input[ 'safety_recall' ];
        $editrecall_issued_by = $oldservice->recall_issued_by == $input[ 'recall_issued_by' ] ? "" : " <br />Changed recall issued by From " . $oldservice->recall_issued_by . " To " . $input[ 'recall_issued_by' ];
        $editrecall_date = $oldservice->recall_date == $input[ 'recall_date' ] ? "" : " <br />Changed Recall Date From " . $oldservice->recall_date . " To " . $input[ 'recall_date' ];
        $editcoverage_type = $oldservice->coverage_type == $input[ 'coverage_type' ] ? "" : " <br />Changed Coverage Type From " . $oldservice->coverage_type . " To " . $input[ 'coverage_type' ];
        $editmust_be_corrected = $oldservice->must_be_corrected == $input[ 'must_be_corrected' ] ? "" : " <br />Changed Must Be Corrected From " . $oldservice->must_be_corrected . " To " . $input[ 'must_be_corrected' ];

        $editdescription = $oldservice->description == $input[ 'description' ] ? "" : " <br />Changed Description From " . $oldservice->description . " To " . $input[ 'description' ];

        $log = '';
        $log .= Auth::user()->name . " Updated  <b>Service ID: " . $oldservice->id . "</b>
        $editdname $editMfg $editdlevel $editdcommunication $editsafety_recall $editrecall_issued_by $editrecall_date $editcoverage_type $editmust_be_corrected $editdescription";
        \OrderLogActivity::OrderaddToLog($log, $type = 'service', 0);

        $service->update($input);
        $redirectpage = $input[ 'redirect' ];


        if ($redirectpage == "on") {

            return redirect('/servicecommunications')->with('success', 'Service Updated successfully.');
        } elseif ($redirectpage == "off") {
            return redirect('/servicecommunications/' . $id . '/edit')->with('success',
                'Service Updated successfully.');
        } else {

            return redirect('/servicecommunications')->with('success', 'Service Updated successfully.');
        }

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param \App\Models\ServiceCommunications $serviceCommunications
     * @return \Illuminate\Http\Response
     */
    public function destroy(ServiceCommunications $serviceCommunications)
    {
        //
    }

    public function dropzoneStore(Request $request)
    {

        // print_r($request); die;
        $maxFiles = DB::table('service_attachments')->where(['service_id' => $request->service_iddropzone])->count();
        if ($maxFiles > 14) {
            return response('Files cannot be more than 15', 422);
        }

        $organizationkey = Session::get('organization_key');
        $env = env('AWS_SERVER').'/'.$organizationkey;

        $image = $request->file('file');
        $fileInfo = $image->getClientOriginalName();
        $filename = pathinfo($fileInfo, PATHINFO_FILENAME);
        $extension = pathinfo($fileInfo, PATHINFO_EXTENSION);
        $file_name = $filename . '-' . time() . '.' . $extension;
        //  $image->move(public_path('uploads/gallery'),$file_name);
        Storage::disk('s3')->put($env . '/' . 'serviceattachments/' . $request->service_iddropzone . '/' . $file_name,
            file_get_contents($image));

        $imageUpload = new ServiceAttachments();
        $imageUpload->service_id = $request->service_iddropzone;
        $imageUpload->created_by = Auth::id();
        $imageUpload->user_id = Auth::id();


        $imageUpload->original_filename = $fileInfo;
        $imageUpload->filename = $file_name;
        $imageUpload->save();

        $insert = DB::getPdo()->lastInsertId();

        $lastinsert = DB::table('service_attachments')
                        ->select('service_attachments.*', 'users.name')
                        ->join('users', 'service_attachments.created_by', '=', 'users.id')
                        ->where('service_attachments.id', $insert)->first();


        $name = Auth::user()->name;
        $log = $name . " added new Attachment <b>Service ID: " . $request->service_iddropzone . "</b><br>Image Name:  " . $file_name . '';
        \OrderLogActivity::OrderaddToLog($log, $type = 'service', $request->service_iddropzone);

        return response()->json(['success' => $file_name, 'lastinsert' => $lastinsert]);
    }

    public function GetAttachments(Request $request)
    {

        if ($request->ajax()) {
            $input = $request->all();

            $images = DB::table('service_attachments')
                        ->where('id', $input[ 'service_attachment_id' ])
                        ->get()->first();

            $organizationkey = Session::get('organization_key');
            $env = env('AWS_SERVER').'/'.$organizationkey;

            $imagepath = $env . '/' . 'serviceattachments/' . $images->service_id . '/' . $images->filename;
            $bucketimage = Storage::disk('s3')->temporaryUrl(
                $imagepath, Carbon::now()->addMinutes(2)
            );

            return $bucketimage;

        }


    }

    public function DeleteAttachments(Request $request, $service_id)
    {
        $service_id = $request->input('service_id');
        $attachment_id = $request->input('attachment_id');

        $atachment = ServiceAttachments::where('id', $attachment_id)->first();
        ServiceAttachments::where('id', $attachment_id)->where('service_id', $service_id)->delete();
        $organizationkey = Session::get('organization_key');
        $env = env('AWS_SERVER').'/'.$organizationkey;
        Storage::disk('s3')->delete($env . '/' . '/serviceattachments/' . $service_id . '/' . $atachment->filename);
        $name = Auth::user()->name;
        $log = $name . " Deleted  Attachment from  <b>Service ID: " . $service_id . " </b><br>Name:  " . $atachment->filename . '';
        \OrderLogActivity::OrderaddToLog($log, $type = 'service', $service_id);

        return response()->json(['success' => $atachment->filename]);
    }

    public function DownloadAll($id)
    {
        $file = DB::table('service_attachments')
                  ->select('*')
                  ->where('service_id', $id)
            //->where('user_id', Auth::id())
                  ->first();

        if ($file) {
            $user = Auth::user();
            $organizationkey = Session::get('organization_key');
            $env = env('AWS_SERVER').'/'.$organizationkey;
            $directoryname = $env . '/' . 'serviceattachments/' . $id;

            $allfiles = Storage::disk('s3')->allFiles($directoryname);

            $function = function ($image) {
                return Storage::disk('s3')->temporaryUrl(
                    $image, Carbon::now()->addMinutes(2)
                );
            };

            $images = Storage::disk('s3')->allFiles($directoryname);


            $zip = new ZipArchive;

            $fileName = "serviceattachments_" . $id . '.zip';
            $s3 = Storage::disk('s3');
            $client = $s3->getDriver()->getAdapter()->getClient();
            // $filepath = env('AWS_SERVER') . '/parts/' . $id . '/*';
            $organizationkey = Session::get('organization_key');
            $env = env('AWS_SERVER').'/'.$organizationkey;
            if ($zip->open(public_path($fileName), ZipArchive::CREATE) === true) {

                foreach ($images as $image) {

                    $ims = explode("/", $image);

                    $imagename = end($ims);

                    $filepath = $env . '/' . 'serviceattachments/' . $id . "/" . $imagename;


                    //$zip->addFromString(Str::slug($imagename), Storage::disk('s3')->get($filepath));

                    $zip->addFromString(($imagename), Storage::disk('s3')->get($filepath));


                }

                $zip->close();

                // header('Content-disposition: attachment; filename='.$fileName.'.zip');

                header('Pragma: public');
                header('Expires: -1');
                header('Cache-Control: public, must-revalidate, post-check=0, pre-check=0');
                header('Content-Transfer-Encoding: binary');
                header("Content-Disposition: attachment; filename=$fileName");
                header("Content-Type: application/zip");
                header("Content-Length: " . filesize($fileName));
                header("Content-Description: File Transfer");

                header('Content-type: application/zip');


            }


            if (file_exists($fileName)) {


                return response()->download(public_path($fileName));

                // \File::delete(public_path($fileName));
                //  unlink(public_path($fileName));

            }

            return ['status' => 'file does not exist'];
        }

        return ['status' => 'file does not exist'];


    }


    public function ServiceSearch(Request $request)
    {
        if ($request->ajax()) {

            if (Auth::user()->hasRole('SuperAdmin') || Auth::user()->hasRole('master')) {
                $data = ServiceCommunications::where('delete_status', 0);
            }else{
                $authuser = Auth::user();
                $adminboats = $authuser->boats;
                $admindata = json_decode($adminboats, true) ?? []; // Decode JSON (or set empty array)

                $data =    ServiceCommunications::where('delete_status', 0)->wherein('mfg', $admindata)->get();

            }


            return Datatables::of($data)
                             ->addIndexColumn()
                             ->setRowId(function ($row) {

                                 $id = "ordertrans" . $row->id;

                                 return $id;
                             })
                             ->filter(function ($query) use ($request) {

                                 if ( !empty($request->get('search'))) {
                                     $query->orwhere('id', 'like', "%{$request->get('search')}%");
                                     $query->orwhere('name', 'like', "%{$request->get('search')}%");
                                     $query->orwhere('level', 'like', "%{$request->get('search')}%");
                                     $query->orwhere('communication', 'like', "%{$request->get('search')}%");
                                     $query->orwhere('safety_recall', 'like', "%{$request->get('search')}%");
                                     $query->orwhere('recall_issued_by', 'like', "%{$request->get('search')}%");
                                     $query->orwhere('recall_date', 'like', "%{$request->get('search')}%");
                                     $query->orwhere('coverage_type', 'like', "%{$request->get('search')}%");
                                     $query->orwhere('must_be_corrected', 'like', "%{$request->get('search')}%");
                                     $query->orwhere('description', 'like', "%{$request->get('search')}%");
                                 }
                             })
                             ->editColumn('id', function ($row) use ($request) {

                                 return $row->id;

                             })
                             ->editColumn('created_at', function ($row) use ($request) {

                                 return $row->created_at = date("Y-m-d", strtotime($row->created_at));

                             })
                             ->editColumn('recall_date', function ($row) use ($request) {

                                 return $row->recall_date = date("Y-m-d", strtotime($row->recall_date));

                             })
                             ->addColumn('action', function ($row) use ($request) {


                                 //return "<a title='Edit Service Details' href='/users/$row->id/edit?page=dealer'>$row->id</a>";
                                 $btn = "<a title='Edit Service Details' class='' href='/servicecommunications/$row->id/edit'><i class='fas fa-edit'></i></a>";

                                 $btn .= ' <a title="Delete Service" href="#"><i title="Delete Service" class="fas fa-trash" style="color: #d52a1a" type="submit" value="Delete"
                                           id="delservice_' . $row->id . '"></i></a>';

                                 return $btn;
                             })
                             ->editColumn('mfg', function ($row) {
                                 $data = DB::table('boat_modules')->select('id', 'name')->where('id',
                                     $row->mfg)->get()->first();

                                 if ($data) {

                                     return $data->name;
                                 } else {
                                     return "";
                                 }

                             })->editColumn('progress', function ($row) {
                    $servicehins = DB::table('service_hins')->select('service_hins.*',
                        'boat_order.dc_id')->join('boat_order',
                        'service_hins.order_id', '=', 'boat_order.order_id')
                                     ->where('service_id', $row->id)
                                     ->get()->toArray();

                    $assignedcount = 0;
                    foreach ($servicehins as $servicehin) {

                        $completed_date = $servicehin->completed_date;
                        $warranty_id = $servicehin->warranty_id;

                        if ($completed_date != null and $warranty_id != null) {

                            $assignedcount = $assignedcount + 1;
                        }
                    }

                    return $assignedcount . "/" . count($servicehins);

                })
                             ->rawColumns(['action', 'id'])
                             ->make(true);
        }
    }

    public function ServiceDealerSearch(Request $request)
    {
        if ($request->ajax()) {


            $boat_orderids = DB::table('boat_order')->where('user_id', Auth::id())->pluck('order_id')->toArray();

            // $data = ServiceCommunications::where('delete_status', 0)->whereIn('order_id', $boat_orderids);


            $data = DB::table('service_communications')
                      ->leftJoin('service_hins', 'service_hins.service_id', '=', 'service_communications.id')
                      ->select('service_communications.*')
                      ->whereIn('service_hins.order_id', $boat_orderids)
                      ->where('service_communications.delete_status', 0)
                      ->orderBy('service_communications.updated_at', 'DESC')->groupBy('service_communications.id');


            return Datatables::of($data)
                             ->addIndexColumn()
                             ->filter(function ($query) use ($request) {

                                 if ( !empty($request->get('search'))) {
                                     $query->orwhere('id', 'like', "%{$request->get('search')}%");
                                     $query->orwhere('name', 'like', "%{$request->get('search')}%");
                                     $query->orwhere('level', 'like', "%{$request->get('search')}%");
                                     $query->orwhere('communication', 'like', "%{$request->get('search')}%");
                                     $query->orwhere('safety_recall', 'like', "%{$request->get('search')}%");
                                     $query->orwhere('recall_issued_by', 'like', "%{$request->get('search')}%");
                                     $query->orwhere('recall_date', 'like', "%{$request->get('search')}%");
                                     $query->orwhere('coverage_type', 'like', "%{$request->get('search')}%");
                                     $query->orwhere('must_be_corrected', 'like', "%{$request->get('search')}%");
                                     $query->orwhere('description', 'like', "%{$request->get('search')}%");
                                 }
                             })
                             ->editColumn('id', function ($row) use ($request) {

                                 return $row->id;

                             })->editColumn('created_at', function ($row) use ($request) {

                    return $row->created_at = date("Y-m-d", strtotime($row->created_at));

                })
                             ->editColumn('recall_date', function ($row) use ($request) {

                                 return $row->recall_date = date("Y-m-d", strtotime($row->recall_date));

                             })
                             ->addColumn('action', function ($row) use ($request) {


                                 //return "<a title='Edit Service Details' href='/users/$row->id/edit?page=dealer'>$row->id</a>";
                                 $btn = "<a title='View Service Details' class='' href='/servicecommunications/$row->id'><i class='fas fa-eye'></i></a>";


                                 return $btn;
                             })->editColumn('mfg', function ($row) {
                    $data = DB::table('boat_modules')->select('id', 'name')->where('id', $row->mfg)->get()->first();

                    if ($data) {

                        return $data->name;
                    } else {
                        return "";
                    }

                })
                             ->rawColumns(['action', 'id'])
                             ->make(true);
        }
    }

    public function DeleteService(Request $request)
    {

        if ($request->ajax()) {
            $input = $request->all();

            $tid = $input[ 'data' ];
            $tids = explode("_", $tid);
            $service_id = $tids[ 1 ];
            $us = ServiceCommunications::find($service_id);
            $name = Auth::user()->name;

            $log = $name . " Deleted Service " . $service_id;
            \LogActivity::addToLog($log, 'service');

            DB::update('update service_communications set delete_status=?,updated_at=? where id = ?',
                [
                    1,
                    Carbon::now(),
                    $service_id
                ]);
        }

        return response()->json($request);

    }

    public function SearchByHullId(Request $request)
    {


        $boat = DB::table('boat_modules')->select('id', 'name')->where('id', $request->mfg)->get()->first();

        if ($request->searchTerm != "") {


            $hullresults = DB::table('boat_order')->select('order_id', 'mfg', 'year', 'model', 'hull_id')
                             ->where('hull_id', 'like', "{$request->searchTerm}%")
                             ->where('mfg', $boat->name)
                             ->where('delete_status', 0)
                             ->get();

            foreach ($hullresults as $hullresult) {

                $data[] = array("id" => $hullresult->order_id, "text" => $hullresult->hull_id);
            }

            echo json_encode(@$data);

        } else {


            $hullresults = DB::table('boat_order')->select('order_id', 'mfg', 'year', 'model', 'hull_id')
                             ->where('mfg', $boat->name)
                             ->whereNotNull('hull_id')->where('delete_status', 0)
                             ->get();

            foreach ($hullresults as $hullresult) {

                $data[] = array("id" => $hullresult->order_id, "text" => $hullresult->hull_id);
            }

            echo json_encode(@$data);
        }

    }

    public function SearchHullOrder(Request $request)
    {


        if ($request->hull_id != "") {


            $html = '';
            $boat = DB::table('boat_order')
                      ->select('order_id', 'mfg', 'year', 'model', 'mfg_status', 'date_delivered',
                          'hull_id', 'user_id')->where('order_id',
                    $request->hull_id)->first();

            $customer_product = DB::table('customers')
                                  ->leftJoin('customer_products', function ($join) {
                                      $join->on('customers.id', '=', 'customer_products.customer_id');
                                  })
                                  ->select('customers.*',
                                      'customer_products.date_owned')->where('customer_products.hull_id',
                    $request->hull_text)->where('customer_products.transfered_to',
                    0)->first();


            $dealer = User::find(@$customer_product->dealer);

            $html .= '<table class="table" style="color: black;" id="table">
                        <tbody>
                            <tr>
                                <td align="right" style="width: 300px">
                                    <span id="label"><strong>Manufacturer:</strong></span>
                                </td>
                                <td>
                                    <span id="label">' . $boat->mfg . '</span>
                                </td>
                            </tr>
                            <tr>
                                <td align="right" style="width: 300px">
                                    <span id="label"><strong>Year:</strong></span>
                                </td>
                                <td>
                                    <span >' . $boat->year . '</span>
                                </td>
                            </tr>
                            <tr>
                                <td align="right" style="width: 300px">
                                    <span id="label"><strong>Model:</strong></span>
                                </td>
                                <td>
                                    <span>' . $boat->model . '</span>
                                </td>
                            </tr>
                            <tr>
                                <td align="right" style="width: 300px">
                                    <span id="label"><strong>Dealer:</strong></span>
                                </td>
                                <td>
                                    <span>' . @$dealer->name . '</span>
                                </td>
                            </tr>
                            <tr>
                                <td align="right" style="width: 300px">
                                    <span id="label"><strong>Customer:</strong></span>
                                </td>
                                <td>
                                    <span>' . @$customer_product->firstname . ', ' . @$customer_product->lastname . '</span>
                                </td>
                            </tr>
                            <tr>
                                <td align="right" style="width: 300px">
                                    <span id="label"><strong>City:</strong></span>
                                </td>
                                <td>
                                    <span>' . @$customer_product->city . '</span>
                                </td>
                            </tr>
                            <tr>
                                <td align="right" style="width: 300px">
                                    <span id="label"><strong>State:</strong></span>
                                </td>
                                <td>
                                    <span>' . @$customer_product->state . '</span>
                                </td>
                            </tr>
                            <tr>
                                <td align="right" style="width: 300px">
                                    <span id="label"><strong>Product Status:</strong></span>
                                </td>
                                <td>
                                    <span>' . $boat->mfg_status . '</span>
                                </td>
                            </tr>
                            <tr>
                                <td align="right" style="width: 300px">
                                    <span id="label"><strong>Delivered/Wty Start Date:</strong></span>
                                </td>
                                <td>
                                    <span>' . $boat->date_delivered . '</span>
                                </td>
                            </tr>
                            <tr>
                                <td align="right" style="width: 100px">
                                    <span id="label"><strong>Owned Date:</strong></span>
                                </td>
                                <td>
                                    <span>' . @$customer_product->date_owned . '</span>
                                </td>
                            </tr>
                            <tr></tr>
                    </tbody>
                </table>

                <input type="hidden" name="service_id" id="service_id" value="' . $request->service_id . '">
                <button align="center" type="button" class="btn green-btn" id="claim">Assign</button>
                  <a class="btn btn-danger text-center red-btn" href="">Cancel</a><br />
                ';


            return response()->json($html);


        }

    }

    public function AssignService(Request $request)
    {


        if ($request->hull_id_text != "") {

            $service_hin = DB::table('service_hins')
                             ->select('*')
                             ->where('order_id', $request->order_id)
                             ->where('service_id', $request->service_id)->first();
            if ($service_hin) {

                return response(['id' => 0]);
            }

            $boat = DB::table('boat_order')
                      ->select('order_id', 'mfg', 'year', 'model', 'mfg_status', 'date_delivered',
                          'hull_id', 'user_id')->where('order_id',
                    $request->order_id)->first();

            $customer_product = DB::table('customers')
                                  ->leftJoin('customer_products', function ($join) {
                                      $join->on('customers.id', '=', 'customer_products.customer_id');
                                  })
                                  ->select('customers.*',
                                      'customer_products.date_owned')->where('customer_products.hull_id',
                    $request->hull_id_text)->where('customer_products.transfered_to',
                    0)->first();


            $dealer = User::find(@$customer_product->dealer);

            $db = [
                'order_id'            => $request->order_id,
                'service_id'          => $request->service_id,
                'hull_id'             => $request->hull_id_text,
                'user_id'             => Auth::id(),
                'manufacturer'        => $boat->mfg,
                'year'                => $boat->year,
                'model'               => $boat->model,
                'dealer'              => @$dealer->name,
                'customer'            => @$customer_product->firstname . ', ' . @$customer_product->lastname,
                'city'                => @$customer_product->city,
                'state'               => @$customer_product->state,
                'product_status'      => $boat->mfg_status,
                'delivered_startdate' => $boat->date_delivered,
                'owned_date'          => @$customer_product->date_owned,
                'created_at'          => date('Y-m-d H:i:s'),
                'updated_at'          => date('Y-m-d H:i:s'),
            ];
            $insert = DB::table('service_hins')->insertGetId($db);

            $name = Auth::user()->name;
            $log = $name . " assigned new <b>Sevice ID: " . $request->service_id . '</b><br>' . " Hull SN:  " . $request->hull_id_text;
            \OrderLogActivity::OrderaddToLog($log, $type = 'service', $insert);

            return response(['id' => $insert]);
        }

    }

    public function DeleteServiceHins(Request $request)
    {

        if ($request->ajax()) {
            $input = $request->all();

            $service_id = $input[ 'service_id' ];
            $service_hinid = $input[ 'service_hinid' ];


            $name = Auth::user()->name;
            $log = $name . " Deleted  Service Hin from  <b>Service ID: " . $service_id . " </b><br>Service Hin ID:  " . $service_hinid . '';
            \OrderLogActivity::OrderaddToLog($log, $type = 'service', $service_id);
            DB::table('service_hins')
              ->where('id', $service_hinid)
              ->where('service_id', $service_id)
              ->delete();
        }

        return response()->json($request);

    }

    public function ServiceSearchHins(Request $request)
    {
        if ($request->ajax()) {


            // $data = ServiceCommunications::where('delete_status', 0);
            $data = DB::table('service_hins')->select('service_hins.*', 'boat_order.dc_id')->join('boat_order',
                'service_hins.order_id', '=', 'boat_order.order_id')
                      ->where('service_id', $request->service_id)
                      ->get();

            return Datatables::of($data)
                             ->addIndexColumn()
                             ->setRowId(function ($row) {

                                 $id = "ordertrans" . $row->id;

                                 return $id;
                             })
                             ->filter(function ($query) use ($request) {

                                 if ( !empty($request->get('search'))) {
                                     $query->orwhere('id', 'like', "%{$request->get('search')}%");
                                     $query->orwhere('hull_id', 'like', "%{$request->get('search')}%");
                                     $query->orwhere('level', 'like', "%{$request->get('search')}%");
                                     $query->orwhere('manufacturer', 'like', "%{$request->get('search')}%");
                                     $query->orwhere('year', 'like', "%{$request->get('search')}%");
                                     $query->orwhere('model', 'like', "%{$request->get('search')}%");
                                     $query->orwhere('dealer', 'like', "%{$request->get('search')}%");
                                     $query->orwhere('customer', 'like', "%{$request->get('search')}%");
                                     $query->orwhere('city', 'like', "%{$request->get('search')}%");
                                     $query->orwhere('state', 'like', "%{$request->get('search')}%");
                                     $query->orwhere('product_status', 'like', "%{$request->get('search')}%");
                                     $query->orwhere('owned_date', 'like', "%{$request->get('search')}%");
                                     $query->orwhere('created_at', 'like', "%{$request->get('search')}%");
                                 }
                             })
                             ->editColumn('owned_date', function ($row) use ($request) {

                                 if (preg_match("/[1-9]/", $row->owned_date) && strpos($row->owned_date,
                                         '1970') === false) {
                                     return $row->owned_date = date("Y-m-d", strtotime($row->owned_date));
                                 }


                             })
                             ->addColumn('action', function ($row) use ($request) {


                                 //return "<a title='Edit Service Details' href='/users/$row->id/edit?page=dealer'>$row->id</a>";
                                 $btn = '<a id="edit-service" href="javascript:;"
                                                       data-item-id="' . $row->id . '"
                                                       title="Edit"><i class="fas fa-edit"></i></a>';

                                 // $id = $row->id;

                                 $btn .= ' <a title="Delete Service" href="#"><i title="Delete Service" class="fas fa-trash" style="color: #d52a1a" type="submit" value="Delete"
                                           id="delservicehin_' . $row->id . '"></i></a>';

                                 return $btn;
                             })->editColumn('order_id', function ($row) use ($request) {


                    return "<a title='Edit Service Details' href='/admindashboard/$row->order_id/edit'>BO$row->order_id</a>";
                })
                             ->rawColumns(['action', 'id', 'order_id'])
                             ->make(true);
        }
    }


    public function GetWarrantyClaimID(Request $request)
    {
        if ($request->ajax()) {
            $input = $request->all();

            $hull_id = $input[ 'hull_id' ];

            $warrantyids = DB::table('warranty')->where('hull_id',
                $hull_id)->pluck('id')->toArray();
            echo json_encode(@$warrantyids);
        }
    }

    public function EditServiceHins(Request $request)
    {
        if ($request->ajax()) {
            $input = $request->all();

            $servicehinid = $input[ 'servicehin-id' ];
            $completed_date = $input[ 'modal-input-completeddate' ];
            $warrantyclaimid = $input[ 'modal-input-wcclaim' ];

            $oldservice = DB::table('service_hins')->select('*')
                            ->where('id', $servicehinid)->first();

            $editcompleted_date = $oldservice->completed_date == $completed_date ? "" : " <br />Changed Completed Ddate From " . $oldservice->completed_date . " To " . $completed_date;

            $editwarranty_id = $oldservice->warranty_id == $warrantyclaimid ? "" : " <br />Changed Warranty Claim From " . $oldservice->warranty_id . " To " . $warrantyclaimid;

            $log = '';
            $log .= Auth::user()->name . " Updated  <b>Service Hins: " . $servicehinid . "</b> $editcompleted_date  $editwarranty_id";
            \OrderLogActivity::OrderaddToLog($log, $type = 'service', 0);


            DB::update('update service_hins set completed_date=?,warranty_id=?,updated_at=? where id = ?',
                [
                    $completed_date,
                    $warrantyclaimid,
                    Carbon::now(),
                    $servicehinid
                ]);

            return response()->json($request);
        }
    }
}
