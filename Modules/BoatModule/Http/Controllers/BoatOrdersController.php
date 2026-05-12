<?php

namespace Modules\BoatModule\Http\Controllers;

use App\Helpers\NotificationMessageCenter;
use App\Http\Controllers\EmailTemplatesController;
use App\Models\Branding;
use App\Models\dc_invoice_preferences;
use App\Models\Fileextension;
use App\Models\FormTextContent;
use App\Models\Freight;
use App\Models\User;
use Carbon\Carbon;
use http\Client\Response;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Modules\BoatModule\Entities\BoatModule;
use Modules\BoatModule\Entities\BoatYears;
use Modules\BoatModule\Entities\BoatModels;
use phpDocumentor\Reflection\Types\Object_;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\DB;
use PDF;
use DataTables;
use Illuminate\Support\Str;
use function GuzzleHttp\Promise\all;
use App\Models\Status;

class BoatOrdersController extends Controller
{

var $userPrice = 0;
var $email;

function __construct()
{
    $this->middleware('auth');
    $this->middleware('permission:boat-order-create', ['only' => ['index', 'store', 'BoatPriority', 'print', 'pdf']]);
    $this->middleware('permission:boat-order-create', ['only' => ['create', 'store']]);
    $this->middleware('permission:boat-order-edit', ['only' => ['edit']]);
    $this->middleware('permission:boat-order-delete', ['only' => ['destroy', 'DeleteOrder']]);
    /*$this->email = User::role(['admin', 'SuperAdmin'])->get()->toArray();
    $selectEmail =[];
    foreach ($this->email as $email) {
        if ($email['receive_email_notification']){
            $selectEmail[] = $email['email'];
        }
    }
    $this->email = $selectEmail;*/
}

/**
 * Display a listing of the resource.
 *
 * @return Renderable
 */
public function index()
{

    $user = Auth::user();
    $userboats = json_decode($user->boats ?? '[]', true); // null-safe and ensures it's an array

// 1. Boats
    $boats = BoatModule::whereIn('id', $userboats)->get(['name', 'id']);

// 2. Years
    $years = BoatYears::whereIn('boat_id', $userboats)
                      ->groupBy('year')
                      ->orderBy('year', 'desc')
                      ->get(['year', 'id']);

// 3. Models
    $models = BoatModels::whereIn('boat_id', $userboats)
                        ->groupBy('name')
                        ->get(['name', 'id']);

// 4. Hidden Columns (fallback to default set)
    $defaultHidden = [17, 18, 19, 20, 21, 22, 23, 24, 25, 26, 27];

    $hidden_columns = DB::table('column_hidden')
                        ->select('column_selected')
                        ->where('user_id', Auth::id())
                        ->where('type', 'boatdashboard')
                        ->first();

    if ( !empty($hidden_columns) && !empty($hidden_columns->column_selected)) {
        $hidden_column = $hidden_columns->column_selected;
    } else {
        $hidden_column = implode(',', $defaultHidden);
    }

// 5. Column Width Settings
    $target = DB::table('column_dashboard')
                ->select('data')
                ->where('user_id', Auth::id())
                ->where('type', 'boatdashboard')
                ->first();

    $columnwidth = !empty($target) ? $target->data : '';

// 6. Product Name
    $product_name = $this->getproductname();

    $productStatuses = Status::where('type', 'product')
                             ->where('is_active', 1)
                             ->orderBy('sort_order')
                             ->pluck('label');

// 7. Return View
    return view('boatmodule::boatorders.index', compact(
        'boats',
        'years',
        'models',
        'hidden_column',
        'columnwidth',
        'product_name','productStatuses'
    ));


}

public function IndexCopy()
{

    $userId = Auth::id();
    /*  $sql = DB::table('boat_order')
               ->select('order_id', 'invoice', 'mfg_status', 'mfg', 'year', 'model', 'model_id', 'color', 'engine',
                   'dc_id', 'invoice', 'unique_id', 'ordered_by', 'req_ship', 'planned_pre_prod', 'est_ship',
                   'updated_at')
               ->where('user_id', $userId)
               ->orderBy('order_id', 'DESC')->paginate(10);*/
    $user = Auth::user();


    $userboats = json_decode($user->boats);

    $boats = BoatModule::whereIn('id', $userboats)->get(["name", "id"]);
    //$years = BoatYears::groupBy('year')->get(["year", "id"]);
    $years = BoatYears::whereIn('boat_id', $userboats)->groupBy('year')->orderBy('year', 'desc')->get(["year", "id"]);
    $models = BoatModels::whereIn('boat_id', $userboats)->groupBy('name')->get(["name", "id"]);

    $hidden_columns = DB::table('column_hidden')
                        ->select('column_selected')
                        ->where('user_id', Auth::id())
                        ->where('type', 'boatdashboard')
                        ->get()->first();


    $hidden_column = ($hidden_columns != "") ? $hidden_columns->column_selected : "";
    $add_column = array(17, 18, 19, 20, 21, 22, 23, 24, 25, 26, 27);
    if ($hidden_column != "") {


        $hidden_column = $hidden_column;

    } else {

        $add_column = implode(",", $add_column);
        $hidden_column = $add_column;
    }


    $target = DB::table('column_dashboard')->select('id', 'user_id', 'data')->where('user_id',
        Auth::id())->where('type', 'boatdashboard')->first();

    if (isset($target) && !empty($target)) {

        $columnwidth = $target->data;

        /*  $columnwidth = [];
          foreach ($encode as $select) {
              $columnwidth[] = [
                  'targets' => $select->targets,
                  'width'   => $select->width,
              ];
          }*/


    } else {
        $columnwidth = [];
    }
    $product_name = $this->getproductname();

    return view('boatmodule::boatorders.indexcopy',
        compact('boats', 'years', 'models', 'hidden_column', 'columnwidth', 'product_name'));

}

public function quoteindex()
{

    $user = Auth::user();


    $userboats = json_decode($user->boats);

    $boats = BoatModule::whereIn('id', $userboats)->get(["name", "id"]);
    //$years = BoatYears::groupBy('year')->get(["year", "id"]);
    $years = BoatYears::whereIn('boat_id', $userboats)->groupBy('year')->orderBy('year', 'desc')->get(["year", "id"]);
    $models = BoatModels::whereIn('boat_id', $userboats)->groupBy('name')->get(["name", "id"]);

    $hidden_columns = DB::table('column_hidden')
                        ->select('column_selected')
                        ->where('user_id', Auth::id())
                        ->where('type', 'quotedashboard')
                        ->get()->first();


    $hidden_column = ($hidden_columns != "") ? $hidden_columns->column_selected : "";
    $add_column = array(17, 18, 19, 20, 21, 22, 23, 24, 25, 26, 27);
    if ($hidden_column != "") {


        $hidden_column = $hidden_column;

    } else {

        $add_column = implode(",", $add_column);
        $hidden_column = $add_column;
    }


    $target = DB::table('column_dashboard')->select('id', 'user_id', 'data')->where('user_id',
        Auth::id())->where('type', 'quotedashboard')->first();

    if (isset($target) && !empty($target)) {

        $columnwidth = $target->data;


    } else {
        $columnwidth = [];
    }


    return view('boatmodule::boatorders.quoteindex',
        compact('boats', 'years', 'models', 'hidden_column', 'columnwidth'));

}

public function BoatPriority()
{

    $userId = Auth::id();
    $parentusercheck = User::find($userId);

    if ($parentusercheck->parent_company == 0) {

        $parentid = $userId;
    } else {

        $parentid = $parentusercheck->parent_company;
    }


    $userids = DB::table('users')
                 ->where('parent_company', $parentid)->pluck('id')->toArray();

    array_push($userids, $parentid);

    /*   $boatorders = DB::table('boat_order')
                       ->select('order_id','dc_id', 'invoice', 'mfg_status', 'mfg', 'year', 'model', 'model_id', 'color', 'engine')

                       ->where('boat_order.delete_status', 0)

                       ->orderBy('priority', 'ASC')->get();*/


    $boatorders = DB::table('boat_order')
                    ->select('order_id', 'dc_id', 'invoice', 'mfg_status', 'mfg', 'year', 'model', 'model_id',
                        'color', 'engine', 'user_id', 'unique_id')
                    ->whereIn('user_id', $userids)
        //  ->where('user_id', $userId)
                    ->where('boat_order.delete_status', 0)
                    ->where(function ($query) {
                        $query->where('mfg_status', 'Ordered')
                            // ->orWhere('mfg_status', 'Production')
                            //  ->orWhere('mfg_status', 'PreProduction (C)')
                              ->orWhere('mfg_status', 'Ordered (A)');
                        //   ->orWhere('mfg_status', 'PreProduction')
                        //   ->orWhere('mfg_status', 'Shipped');
                    })
                    ->orderBy('priority', 'ASC')->get();


    //return Datatables::of($boatorders);
    $product_name = $this->getproductname();

    return view('boatmodule::boatorders.priority', compact('boatorders', 'product_name'));


}

public function BoatPriorityData(Request $request)
{

    if ($request->ajax()) {

        $priorities = $request->all();
        $plog = "";

        foreach ($priorities[ 'order' ] as $priority) {


            $order_id = $priority[ 'order_id' ];
            $position = $priority[ 'priority' ];


            DB::update('update boat_order set priority=?,updated_at=? where order_id = ?',
                [

                    $position,
                    Carbon::now(),
                    $order_id
                ]);


            $plog .= "Changed Priority of ORDER ID: " . $order_id . " TO " . $position . "<br/>";

            $product_name = $this->getproductname();
            $name = Auth::user()->name;
            $log = $name . " Updated $product_name Orders Priority: <br />$plog";


        }
        \LogActivity::addToLog($log, 'priority');

        NotificationMessageCenter::adminNotification(Auth::id(), $order_id, 'priority', $log);

        return response('Update Successfully.', 200);
    }


}


public function Search(Request $request)
{
    if ($request->ajax()) {


        $userId = Auth::id();

        $parentusercheck = User::find($userId);

        if ($parentusercheck->parent_company == 0) {

            $parentid = $userId;
        } else {

            $parentid = $parentusercheck->parent_company;
        }


        $userids = DB::table('users')
                     ->where('parent_company', $parentid)->pluck('id')->toArray();

        array_push($userids, $parentid);
        /*  $data = DB::table('boat_order')
                    ->where('user_id', $userId)
                    ->orderBy('updated_at', 'DESC');*/

        $data = DB::table('boat_order')
                  ->leftJoin('boat_order_schedule', 'boat_order.order_id', '=', 'boat_order_schedule.order_id')
                  ->leftJoin('invoices', 'boat_order.order_id', '=', 'invoices.order_id')
                  ->leftJoin('statuses', 'boat_order.mfg_status', '=', 'statuses.label')
                  ->leftJoin('documents_in_admin_dashboard', function ($join) {
                      $join->on('boat_order.order_id', '=', 'documents_in_admin_dashboard.order_id')
                           ->where('documents_in_admin_dashboard.type', '=', 'Confirmation')
                           ->where('documents_in_admin_dashboard.access', '=', 1);
                  })
                  ->select('boat_order.*', 'boat_order_schedule.freight',
                      'boat_order_schedule.freight_service', 'boat_order_schedule.loading_port',
                      'boat_order_schedule.discharge_port', 'boat_order_schedule.vessel',
                      'boat_order_schedule.cutoff_date', 'boat_order_schedule.shipment_date',
                      'boat_order_schedule.arrival_date', 'boat_order_schedule.bolnumber',
                      'boat_order_schedule.planned_post_prod',
                      'documents_in_admin_dashboard.id', 'documents_in_admin_dashboard.type',
                      'documents_in_admin_dashboard.document', 'documents_in_admin_dashboard.access',
                      'invoices.exchange_rate',
                      'invoices.master_dealer_price', 'statuses.color_code as status_color')
                  ->whereIn('boat_order.user_id', $userids)
                  ->where('boat_order.delete_status', 0)
                  ->orderBy('boat_order.updated_at', 'DESC');


        return Datatables::of($data)
                         ->addIndexColumn()
                         ->setRowId(function ($row) {

                             $id = "ordertrans" . $row->order_id;

                             return $id;
                         })
                         ->filter(function ($query) use ($request) {
                             if ( !empty($request->get('search'))) {
                                 $query->orwhere('boat_order.unique_id', 'like', "%{$request->get('search')}%");
                                 $query->orwhere('boat_order.order_id', 'like', "%{$request->get('search')}%");
                                 $query->orwhere('boat_order.invoice', 'like', "%{$request->get('search')}%");
                                 $query->orwhere('boat_order.dc_id', 'like', "%{$request->get('search')}%");
                                 $query->orwhere('boat_order.engine_no', 'like', "%{$request->get('search')}%");
                                 $query->orwhere('boat_order.hull_id', 'like', "%{$request->get('search')}%");
                                 $query->orwhere('boat_order.trailer_id', 'like', "%{$request->get('search')}%");

                             }

                         })
                         ->addColumn('status_color', function ($row) {
                             $colorcodes = DB::table('statuses')->select('*')->where('label',
                                 $row->mfg_status)->where('type','product')->first();

                             if ($colorcodes) {

                                 return $colorcodes->color_code;
                             } else {
                                 return "";
                             }

                         })
                         ->editColumn('req_ship', function ($row) {
                             if (preg_match("/[1-9]/", $row->req_ship) && strpos($row->req_ship,
                                     '1970') === false) {
                                 return $row->req_ship = date("Y-m-d", strtotime($row->req_ship));
                             }
                         })
                         ->editColumn('planned_pre_prod', function ($row) {
                             if (preg_match("/[1-9]/",
                                     $row->planned_pre_prod) && strpos($row->planned_pre_prod,
                                     '1970') === false) {
                                 return $row->planned_pre_prod = date("Y-m-d", strtotime($row->planned_pre_prod));
                             }
                         })
                         ->editColumn('planned_post_prod', function ($row) {
                             if (preg_match("/[1-9]/",
                                     $row->planned_post_prod) && strpos($row->planned_post_prod,
                                     '1970') === false) {
                                 return $row->planned_post_prod = date("Y-m-d", strtotime($row->planned_post_prod));
                             }
                         })
                         ->editColumn('est_ship', function ($row) {
                             if (preg_match("/[1-9]/",
                                     $row->est_ship) && strpos($row->est_ship,
                                     '1970') === false) {
                                 return $row->est_ship = date("Y-m-d", strtotime($row->est_ship));
                             }
                         })
                         ->editColumn('cutoff_date', function ($row) {
                             if (preg_match("/[1-9]/",
                                     $row->cutoff_date) && strpos($row->cutoff_date,
                                     '1970') === false) {
                                 return $row->cutoff_date = date("Y-m-d", strtotime($row->cutoff_date));
                             }
                         })
                         ->editColumn('shipment_date', function ($row) {
                             if (preg_match("/[1-9]/",
                                     $row->shipment_date) && strpos($row->shipment_date,
                                     '1970') === false) {
                                 return $row->shipment_date = date("Y-m-d", strtotime($row->shipment_date));
                             }
                         })
                         ->editColumn('arrival_date', function ($row) {
                             if (preg_match("/[1-9]/",
                                     $row->arrival_date) && strpos($row->arrival_date,
                                     '1970') === false) {
                                 return $row->arrival_date = date("Y-m-d", strtotime($row->arrival_date));
                             }
                         })
                         ->editColumn('total_amount', function ($row) {

                             $boatname = $row->mfg;
                             $per = 0;
                             $user = Auth::user();
                             // Get existing boat base percentage data (stored as JSON in the database)

                             $product_percentage = $user->product_percentage ?? [];


                             $boat_modules = DB::table('boat_modules')
                                               ->where('name', 'LIKE', '%' . $boatname . '%')->get()->first();

                             $boat_id = $boat_modules->id;
                             $per = @$product_percentage[ $boat_id ] ?? 0;


                             if ($user->hasPermissionTo('retail-price')) {

                                 $field_name = "retail_price";
                                 $baseFieldName = 'retail_price';
                             } elseif ($user->hasPermissionTo('dealer-price')) {
                                 $field_name = "dealer_cost";
                                 $baseFieldName = 'dealer_price';
                             }
                             $childproduct = DB::table('boat_order_child_product_trailer_option')
                                               ->select('*')
                                               ->where('order_id', $row->order_id)
                                               ->first();

                             $additems = DB::table("invoice_items")->where('order_id',
                                 $row->order_id)->get()->sum("amount");

                             if (@$row->master_dealer_price > 0) {

                                 $master_total = $row->master_dealer_price + $additems;
                                 $nomaster = 0;
                             } else {

                                 $master_total = $row->total_amount + $additems;
                                 $nomaster = 1;
                             }

                             if ($row->exchange_rate > 0) {
                                 $aud_con = ($master_total / $row->exchange_rate);
                                 $aud_gst = ($master_total / $row->exchange_rate) * 0.1;

                                 $aud_final = $aud_gst + $aud_con;

                                 return number_format((float)$aud_final, 2, '.', '');

                             }

                             if ($childproduct != "" && $field_name != "" && $nomaster == 1) {
                                 $priceDB = DB::table('boat_models_options_specifications')
                                              ->select($field_name, 'model_options_id', 'description')->where('id',
                                         $childproduct->child_model_options_id)->get()->first();
                                 if ($per >= 0) {

                                     $priceDBpercent = ($per / 100) * $priceDB->$field_name;

                                     $newprice = (float)($priceDB->$field_name + $priceDBpercent);

                                 }
                                 // $totalamount = $master_total - $newprice;
                                 //  $final = $totalamount + $childproduct->total_amount;

                                 $childtrailersselecteds = json_decode($childproduct->data);

                                 $basedealerchildprice = $childtrailersselecteds[ 0 ]->base_price_dealer;
                                 $baseretailchildprice = $childtrailersselecteds[ 0 ]->base_price_retail;

                                 $totalamount = $master_total - $basedealerchildprice;
                                 $final = $totalamount + $childproduct->total_amount;

                                 return number_format((float)$final, 2, '.', '');
                                 //  return $final;
                             } else {
                                 return number_format((float)$master_total, 2, '.', '');
                                 //  return $row->total_amount;
                             }

                         })
                         ->addColumn('action', function ($row) {


                             $btn = "";
                             /*if ($row->type == "Confirmation" && $row->access == 1) {
                                 $confirmationid = $row->id;

                                 $btn .= '<a title="Print" href="/boat/download/' . $confirmationid . '"><i class="fa fa-print"></i></a>';
                             } else {

                                 if (($row->mfg_status == 'Drafted' || $row->mfg_status == 'Ordered' || $row->mfg_status == 'Ordered (A)' || $row->mfg_status == 'PreProduction') && $row->access == "") {
                                     $btn .= '<a title="Print" href="/boat-orders/' . $row->order_id . '/print"><i class="fa fa-print"></i></a>';
                                 } else {

                                     $btn .= '<a title="Print" href="#" id="print"><i class="fa fa-print" id="print"></i></a>';
                                 }
                             }*/

                             $btn .= '<a title="Print" href="/product-orders/' . $row->order_id . '/print"><i class="fa fa-print"></i></a>';

                             //   $btn .= '<a class="act-last" title="Show Order"  href="/boat-orders/' . $row->order_id . '"><i class="fas fa-eye"></i></a>';


                             //  if ($row->mfg_status == 'Drafted' || $row->mfg_status == 'Ordered' || $row->mfg_status == 'Ordered (A)' || $row->mfg_status == 'PreProduction') {

                             $user = Auth::user();
                             if ($user->hasPermissionTo('boat-order-edit')) {

                                 $btn .= '&nbsp;<a class="act-last" title="Edit Order"  href="/product-orders/' . $row->order_id . '/edit"><i class="fas fa-edit"></i></a>';
                             }
                             //}
                             if ($row->mfg_status == 'Drafted' || $row->mfg_status == 'Ordered') {
                                 if ($user->hasPermissionTo('boat-order-delete')) {
                                     $btn .= '&nbsp;<i title="Delete Order" style="color: red;"  class="fas fa-trash act-last" type="submit" value="Delete"
                                           id="delorder_' . $row->order_id . '"></i>';


                                 }
                             }

                             return $btn;
                         })
                         ->addColumn('order_id', function ($row) {


                             /*  $btn= '<a title="Print" href="/boat-orders/' . $row->order_id . '/print"><i class="fa fa-print"></i></a>';
                  if ($row->mfg_status == 'Drafted' || $row->mfg_status == 'Ordered') {
                      $user = Auth::user();
                      if ($user->hasPermissionTo('boat-order-edit')) {

                          $btn .= '<a  title="Edit Order"  href="/boat-orders/' . $row->order_id . '/edit"><i class="fa fa-edit"></i></a>';
                      }
                      if ($user->hasPermissionTo('boat-order-delete')) {
                          $btn .= '<a title="Delete" href="#"><i title="Delete Order" style="color: red;"  class="fa fa-trash " type="submit" value="Delete"  id="delorder_' . $row->order_id . '"></i></a>';


                      }
                  }*/
                             $btn = "BO" . $row->order_id;

                             return $btn;
                         })
                         ->addColumn('balance_amount', function ($row) {


                             $boatname = $row->mfg;
                             $per = 0;
                             $user = Auth::user();
                             // Get existing boat base percentage data (stored as JSON in the database)

                             $product_percentage = $user->product_percentage ?? [];


                             $boat_modules = DB::table('boat_modules')
                                               ->where('name', 'LIKE', '%' . $boatname . '%')->get()->first();

                             $boat_id = $boat_modules->id;
                             $per = @$product_percentage[ $boat_id ] ?? 0;


                             if ($user->hasPermissionTo('retail-price')) {

                                 $field_name = "retail_price";
                                 $baseFieldName = 'retail_price';
                             } elseif ($user->hasPermissionTo('dealer-price')) {
                                 $field_name = "dealer_cost";
                                 $baseFieldName = 'dealer_price';
                             }
                             $childproduct = DB::table('boat_order_child_product_trailer_option')
                                               ->select('*')
                                               ->where('order_id', $row->order_id)
                                               ->first();

                             if ($row->exchange_rate > 0) {

                                 $currency = "aud";
                             } else {
                                 $currency = "usd";
                             }

                             $additems = DB::table("invoice_items")->where('order_id',
                                 $row->order_id)->get()->sum("amount");
                             if (@$row->master_dealer_price > 0) {

                                 $master_total = $row->master_dealer_price + $additems;
                                 $nomaster = 0;
                             } else {

                                 $master_total = $row->total_amount + $additems;
                                 $nomaster = 1;
                             }


                             //$row->total_amount  =  $row->total_amount  + $additems;
                             $transactions = DB::table("payment_transactions")->where('invoice_id',
                                 $row->invoice)->where('currency', $currency)->get()->sum("amount");
                             $refund = DB::table("refund_transactions")->where('order_id',
                                 $row->order_id)->where('currency', $currency)->get()->sum("amount");

                             if ($row->exchange_rate > 0) {
                                 $aud_diposit = $transactions - $refund;
                                 $aud_con = ($master_total / $row->exchange_rate);
                                 $aud_gst = ($master_total / $row->exchange_rate) * 0.1;
                                 $balance_amount = $aud_con + $aud_gst - $aud_diposit;

                                 return number_format((float)$balance_amount, 2, '.', '');
                             }

                             if ($childproduct != "" && $field_name != "" && $nomaster == 1) {
                                 $priceDB = DB::table('boat_models_options_specifications')
                                              ->select($field_name, 'model_options_id', 'description')->where('id',
                                         $childproduct->child_model_options_id)->get()->first();
                                 if ($per >= 0) {

                                     $priceDBpercent = ($per / 100) * $priceDB->$field_name;

                                     $newprice = (float)($priceDB->$field_name + $priceDBpercent);

                                 }
                                 $childtrailersselecteds = json_decode($childproduct->data);

                                 $basedealerchildprice = $childtrailersselecteds[ 0 ]->base_price_dealer;
                                 $baseretailchildprice = $childtrailersselecteds[ 0 ]->base_price_retail;


                                 $totalamount = $master_total - $basedealerchildprice;
                                 $balance_amount = $totalamount + $childproduct->total_amount;

                                 $balance_amount = $balance_amount - $transactions + $refund;

                                 return number_format((float)$balance_amount, 2, '.', '');


                             } else {

                                 $balance_amount = $master_total - $transactions + $refund;

                                 // $balance_amount = $master_total;

                                 return number_format((float)$balance_amount, 2, '.', '');

                             }


                         })
                         ->addColumn('deposit_paid', function ($row) {
                             if ($row->exchange_rate > 0) {

                                 $currency = "aud";
                             } else {
                                 $currency = "usd";
                             }

                             $transactions = DB::table("payment_transactions")->select('amount')
                                               ->where('invoice_id', $row->invoice)
                                               ->where('currency', $currency)
                                               ->get()->sum("amount");

                             $refunctransactions = DB::table("refund_transactions")->select('amount')
                                                     ->where('invoice_id', $row->invoice)
                                                     ->where('currency', $currency)
                                                     ->get()->sum("amount");

                             $deposit_paid = $transactions - $refunctransactions;

                             return number_format((float)$deposit_paid, 2, '.', '');
                         })
                         ->addColumn('boat_notes', function ($row) {


                             $generalnotes = DB::table('boat_notes')->select('notes')->where('order_id',
                                 $row->order_id)->where('type', 'boat')->get()->toArray();

                             $notes = "";

                             if (count($generalnotes) > 0) {

                                 foreach ($generalnotes as $generalnote) {

                                     $notes .= $generalnote->notes . " ";
                                 }
                             }

                             return $notes;

                         })
                         ->rawColumns(['action', 'order_id', 'balance_amount'])
                         ->make(true);


        //return json_encode($data);
        // return view('admindashboard::index');
    }
}


public function QuoteSearch(Request $request)
{
    if ($request->ajax()) {


        $userId = Auth::id();

        $parentusercheck = User::find($userId);

        if ($parentusercheck->parent_company == 0) {

            $parentid = $userId;
        } else {

            $parentid = $parentusercheck->parent_company;
        }


        $userids = DB::table('users')
                     ->where('parent_company', $parentid)->pluck('id')->toArray();

        array_push($userids, $parentid);
        /*  $data = DB::table('boat_order')
                    ->where('user_id', $userId)
                    ->orderBy('updated_at', 'DESC');*/

        $data = DB::table('boat_quote')
                  ->leftJoin('quote_invoices', 'boat_quote.order_id', '=', 'quote_invoices.order_id')
                  ->select('boat_quote.*', 'quote_invoices.exchange_rate',
                      'quote_invoices.master_dealer_price')
                  ->whereIn('boat_quote.user_id', $userids)
                  ->where('boat_quote.delete_status', 0)
                  ->where('boat_quote.moved_to', 0)
                  ->orderBy('boat_quote.updated_at', 'DESC');


        return Datatables::of($data)
                         ->addIndexColumn()
                         ->setRowId(function ($row) {

                             $id = "ordertrans" . $row->order_id;

                             return $id;
                         })
                         ->filter(function ($query) use ($request) {
                             if ( !empty($request->get('search'))) {
                                 $query->orwhere('boat_quote.unique_id', 'like', "%{$request->get('search')}%");
                                 $query->orwhere('boat_quote.order_id', 'like', "%{$request->get('search')}%");
                                 $query->orwhere('boat_quote.invoice', 'like', "%{$request->get('search')}%");
                                 $query->orwhere('boat_quote.dc_id', 'like', "%{$request->get('search')}%");
                                 $query->orwhere('boat_quote.engine_no', 'like', "%{$request->get('search')}%");
                                 $query->orwhere('boat_quote.hull_id', 'like', "%{$request->get('search')}%");
                                 $query->orwhere('boat_quote.trailer_id', 'like', "%{$request->get('search')}%");

                             }

                         })
                         ->addColumn('status_color', function ($row) {
                             $colorcodes = DB::table('statuses')->select('*')->where('label',
                                 $row->mfg_status)->where('type','product')->first();

                             if ($colorcodes) {

                                 return $colorcodes->code;
                             } else {
                                 return "";
                             }

                         })
                         ->editColumn('req_ship', function ($row) {
                             if (preg_match("/[1-9]/", $row->req_ship) && strpos($row->req_ship,
                                     '1970') === false) {
                                 return $row->req_ship = date("Y-m-d", strtotime($row->req_ship));
                             }
                         })
                         ->editColumn('planned_pre_prod', function ($row) {
                             if (preg_match("/[1-9]/",
                                     $row->planned_pre_prod) && strpos($row->planned_pre_prod,
                                     '1970') === false) {
                                 return $row->planned_pre_prod = date("Y-m-d", strtotime($row->planned_pre_prod));
                             }
                         })
                         ->editColumn('total_amount', function ($row) {

                             $boatname = $row->mfg;
                             $per = 0;
                             $user = Auth::user();
                             // Get existing boat base percentage data (stored as JSON in the database)

                             $product_percentage = $user->product_percentage ?? [];


                             $boat_modules = DB::table('boat_modules')
                                               ->where('name', 'LIKE', '%' . $boatname . '%')->get()->first();

                             $boat_id = $boat_modules->id;
                             $per = @$product_percentage[ $boat_id ] ?? 0;


                             if ($user->hasPermissionTo('retail-price')) {

                                 $field_name = "retail_price";
                                 $baseFieldName = 'retail_price';
                             } elseif ($user->hasPermissionTo('dealer-price')) {
                                 $field_name = "dealer_cost";
                                 $baseFieldName = 'dealer_price';
                             }
                             $childproduct = DB::table('boat_quote_child_product_trailer_option')
                                               ->select('*')
                                               ->where('order_id', $row->order_id)
                                               ->first();

                             $additems = DB::table("invoice_items")->where('order_id',
                                 $row->order_id)->get()->sum("amount");

                             if (@$row->master_dealer_price > 0) {

                                 $master_total = $row->master_dealer_price + $additems;
                                 $nomaster = 0;
                             } else {

                                 $master_total = $row->total_amount + $additems;
                                 $nomaster = 1;
                             }

                             if ($row->exchange_rate > 0) {
                                 $aud_con = ($master_total / $row->exchange_rate);
                                 $aud_gst = ($master_total / $row->exchange_rate) * 0.1;

                                 $aud_final = $aud_gst + $aud_con;

                                 return number_format((float)$aud_final, 2, '.', '');

                             }

                             if ($childproduct != "" && $field_name != "" && $nomaster == 1) {
                                 $priceDB = DB::table('boat_models_options_specifications')
                                              ->select($field_name, 'model_options_id', 'description')->where('id',
                                         $childproduct->child_model_options_id)->get()->first();
                                 if ($per >= 0) {

                                     $priceDBpercent = ($per / 100) * $priceDB->$field_name;

                                     $newprice = (float)($priceDB->$field_name + $priceDBpercent);

                                 }
                                 // $totalamount = $master_total - $newprice;
                                 //  $final = $totalamount + $childproduct->total_amount;

                                 $childtrailersselecteds = json_decode($childproduct->data);

                                 $basedealerchildprice = $childtrailersselecteds[ 0 ]->base_price_dealer;
                                 $baseretailchildprice = $childtrailersselecteds[ 0 ]->base_price_retail;

                                 $totalamount = $master_total - $basedealerchildprice;
                                 $final = $totalamount + $childproduct->total_amount;

                                 return number_format((float)$final, 2, '.', '');
                                 //  return $final;
                             } else {
                                 return number_format((float)$master_total, 2, '.', '');
                                 //  return $row->total_amount;
                             }

                         })
                         ->addColumn('action', function ($row) {


                             $btn = "";
                             /*if ($row->type == "Confirmation" && $row->access == 1) {
                                 $confirmationid = $row->id;

                                 $btn .= '<a title="Print" href="/boat/download/' . $confirmationid . '"><i class="fa fa-print"></i></a>';
                             } else {

                                 if (($row->mfg_status == 'Drafted' || $row->mfg_status == 'Ordered' || $row->mfg_status == 'Ordered (A)' || $row->mfg_status == 'PreProduction') && $row->access == "") {
                                     $btn .= '<a title="Print" href="/boat-orders/' . $row->order_id . '/print"><i class="fa fa-print"></i></a>';
                                 } else {

                                     $btn .= '<a title="Print" href="#" id="print"><i class="fa fa-print" id="print"></i></a>';
                                 }
                             }*/

                             $btn .= '<a title="Print" href="/product-orders/' . $row->order_id . '/pdfquote"><i class="fa fa-print"></i></a>';

                             //   $btn .= '<a class="act-last" title="Show Order"  href="/boat-orders/' . $row->order_id . '"><i class="fas fa-eye"></i></a>';


                             //  if ($row->mfg_status == 'Drafted' || $row->mfg_status == 'Ordered' || $row->mfg_status == 'Ordered (A)' || $row->mfg_status == 'PreProduction') {

                             $user = Auth::user();
                             if ($user->hasPermissionTo('boat-order-edit')) {

                                 $btn .= '&nbsp;<a class="act-last" title="Edit Order"  href="/product-orders/' . $row->order_id . '/editquote"><i class="fas fa-edit"></i></a>';
                             }
                             //}

                             if ($user->hasPermissionTo('boat-order-delete')) {
                                 $btn .= '&nbsp;<i title="Delete Order" style="color: red;"  class="fas fa-trash act-last" type="submit" value="Delete"
                                           id="delorder_' . $row->order_id . '"></i>';


                             }


                             return $btn;
                         })
                         ->addColumn('order_id', function ($row) {


                             /*  $btn= '<a title="Print" href="/boat-orders/' . $row->order_id . '/print"><i class="fa fa-print"></i></a>';
                  if ($row->mfg_status == 'Drafted' || $row->mfg_status == 'Ordered') {
                      $user = Auth::user();
                      if ($user->hasPermissionTo('boat-order-edit')) {

                          $btn .= '<a  title="Edit Order"  href="/boat-orders/' . $row->order_id . '/edit"><i class="fa fa-edit"></i></a>';
                      }
                      if ($user->hasPermissionTo('boat-order-delete')) {
                          $btn .= '<a title="Delete" href="#"><i title="Delete Order" style="color: red;"  class="fa fa-trash " type="submit" value="Delete"  id="delorder_' . $row->order_id . '"></i></a>';


                      }
                  }*/
                             $btn = "QO" . $row->order_id;

                             return $btn;
                         })->addColumn('boat_notes', function ($row) {


                $generalnotes = DB::table('boat_notes')->select('notes')->where('order_id',
                    $row->order_id)->where('type', 'quote')->get()->toArray();

                $notes = "";

                if (count($generalnotes) > 0) {

                    foreach ($generalnotes as $generalnote) {

                        $notes .= $generalnote->notes . " ";
                    }
                }

                return $notes;

            })
                         ->rawColumns(['action', 'order_id', 'balance_amount'])
                         ->make(true);


        //return json_encode($data);
        // return view('admindashboard::index');
    }
}


public function FilterSearch(Request $request)
{
    if ($request->ajax()) {

        $userId = Auth::id();

        $parentusercheck = User::find($userId);

        if ($parentusercheck->parent_company == 0) {

            $parentid = $userId;
        } else {

            $parentid = $parentusercheck->parent_company;
        }


        $userids = DB::table('users')
                     ->where('parent_company', $parentid)->pluck('id')->toArray();

        array_push($userids, $parentid);

        /*$data = DB::table('boat_order')
                  ->where('user_id', $userId)
                  ->orderBy('updated_at', 'DESC');*/

        $data = DB::table('boat_order')
                  ->leftJoin('boat_order_schedule', 'boat_order.order_id', '=', 'boat_order_schedule.order_id')
                  ->leftJoin('invoices', 'boat_order.order_id', '=', 'invoices.order_id')
                  ->leftJoin('documents_in_admin_dashboard', function ($join) {
                      $join->on('boat_order.order_id', '=', 'documents_in_admin_dashboard.order_id')
                           ->where('documents_in_admin_dashboard.type', '=', 'Confirmation')
                           ->where('documents_in_admin_dashboard.access', '=', 1);
                  })
                  ->select('boat_order.*', 'boat_order_schedule.freight',
                      'boat_order_schedule.freight_service', 'boat_order_schedule.loading_port',
                      'boat_order_schedule.discharge_port', 'boat_order_schedule.vessel',
                      'boat_order_schedule.cutoff_date', 'boat_order_schedule.shipment_date',
                      'boat_order_schedule.arrival_date', 'boat_order_schedule.bolnumber',
                      'boat_order_schedule.planned_post_prod',
                      'documents_in_admin_dashboard.id', 'documents_in_admin_dashboard.type',
                      'documents_in_admin_dashboard.document', 'documents_in_admin_dashboard.access',
                      'invoices.exchange_rate',
                      'invoices.master_dealer_price')
            //  ->where('boat_order.user_id', $userId)
                  ->whereIn('boat_order.user_id', $userids)
                  ->where('boat_order.delete_status', 0)
                  ->orderBy('boat_order.updated_at', 'DESC');

        return Datatables::of($data)
                         ->addIndexColumn()
                         ->setRowId(function ($row) {

                             $id = "ordertrans" . $row->order_id;

                             return $id;
                         })
                         ->filter(function ($query) use ($request) {


                             if ($request->has('filter_mfgstatus')) {

                                 $query->where('boat_order.mfg_status', 'like',
                                     "%{$request->get('filter_mfgstatus')}%");

                             }
                             if ($request->has('filter_mfg')) {

                                 $query->where('boat_order.mfg', 'like', "%{$request->get('filter_mfg')}%");

                             }
                             if ($request->has('filter_year')) {
                                 $query->where('boat_order.year', 'like', "%{$request->get('filter_year')}%");

                             }
                             if ($request->has('filter_model')) {
                                 $query->where('boat_order.model', 'like', "%{$request->get('filter_model')}%");

                             }

                         })->addColumn('status_color', function ($row) {
                $colorcodes = DB::table('statuses')->select('*')->where('label',
                    $row->mfg_status)->where('type','product')->first();

                if ($colorcodes) {

                    return $colorcodes->code;
                } else {
                    return "";
                }

            })
                         ->editColumn('req_ship', function ($row) {
                             if (preg_match("/[1-9]/", $row->req_ship) && strpos($row->req_ship,
                                     '1970') === false) {
                                 return $row->req_ship = date("Y-m-d", strtotime($row->req_ship));
                             }
                         })
                         ->editColumn('planned_pre_prod', function ($row) {
                             if (preg_match("/[1-9]/",
                                     $row->planned_pre_prod) && strpos($row->planned_pre_prod,
                                     '1970') === false) {
                                 return $row->planned_pre_prod = date("Y-m-d", strtotime($row->planned_pre_prod));
                             }
                         })
                         ->editColumn('planned_post_prod', function ($row) {
                             if (preg_match("/[1-9]/",
                                     $row->planned_post_prod) && strpos($row->planned_post_prod,
                                     '1970') === false) {
                                 return $row->planned_post_prod = date("Y-m-d", strtotime($row->planned_post_prod));
                             }
                         })
                         ->editColumn('est_ship', function ($row) {
                             if (preg_match("/[1-9]/",
                                     $row->est_ship) && strpos($row->est_ship,
                                     '1970') === false) {
                                 return $row->est_ship = date("Y-m-d", strtotime($row->est_ship));
                             }
                         })->editColumn('cutoff_date', function ($row) {
                if (preg_match("/[1-9]/",
                        $row->cutoff_date) && strpos($row->cutoff_date,
                        '1970') === false) {
                    return $row->cutoff_date = date("Y-m-d", strtotime($row->cutoff_date));
                }
            })
                         ->editColumn('shipment_date', function ($row) {
                             if (preg_match("/[1-9]/",
                                     $row->shipment_date) && strpos($row->shipment_date,
                                     '1970') === false) {
                                 return $row->shipment_date = date("Y-m-d", strtotime($row->shipment_date));
                             }
                         })
                         ->editColumn('arrival_date', function ($row) {
                             if (preg_match("/[1-9]/",
                                     $row->arrival_date) && strpos($row->arrival_date,
                                     '1970') === false) {
                                 return $row->arrival_date = date("Y-m-d", strtotime($row->arrival_date));
                             }
                         })->editColumn('total_amount', function ($row) {

                $boatname = $row->mfg;
                $per = 0;
                $user = Auth::user();
                // Get existing boat base percentage data (stored as JSON in the database)

                $product_percentage = $user->product_percentage ?? [];


                $boat_modules = DB::table('boat_modules')
                                  ->where('name', 'LIKE', '%' . $boatname . '%')->get()->first();

                $boat_id = $boat_modules->id;
                $per = @$product_percentage[ $boat_id ] ?? 0;


                if ($user->hasPermissionTo('retail-price')) {

                    $field_name = "retail_price";
                    $baseFieldName = 'retail_price';
                } elseif ($user->hasPermissionTo('dealer-price')) {
                    $field_name = "dealer_cost";
                    $baseFieldName = 'dealer_price';
                }
                $childproduct = DB::table('boat_order_child_product_trailer_option')
                                  ->select('*')
                                  ->where('order_id', $row->order_id)
                                  ->first();

                $additems = DB::table("invoice_items")->where('order_id',
                    $row->order_id)->get()->sum("amount");

                if (@$row->master_dealer_price > 0) {

                    $master_total = $row->master_dealer_price + $additems;
                    $nomaster = 0;
                } else {

                    $master_total = $row->total_amount + $additems;
                    $nomaster = 1;
                }

                if ($row->exchange_rate > 0) {
                    $aud_con = ($master_total / $row->exchange_rate);
                    $aud_gst = ($master_total / $row->exchange_rate) * 0.1;

                    $aud_final = $aud_gst + $aud_con;

                    return number_format((float)$aud_final, 2, '.', '');

                }

                if ($childproduct != "" && $field_name != "" && $nomaster == 1) {
                    $priceDB = DB::table('boat_models_options_specifications')
                                 ->select($field_name, 'model_options_id', 'description')->where('id',
                            $childproduct->child_model_options_id)->get()->first();
                    if ($per >= 0) {

                        $priceDBpercent = ($per / 100) * $priceDB->$field_name;

                        $newprice = (float)($priceDB->$field_name + $priceDBpercent);

                    }
                    $childtrailersselecteds = json_decode($childproduct->data);

                    $basedealerchildprice = $childtrailersselecteds[ 0 ]->base_price_dealer;
                    $baseretailchildprice = $childtrailersselecteds[ 0 ]->base_price_retail;

                    $totalamount = $master_total - $basedealerchildprice;
                    $final = $totalamount + $childproduct->total_amount;

                    return number_format((float)$final, 2, '.', '');
                    //   $totalamount = $master_total - $newprice;
                    //    $final = $totalamount + $childproduct->total_amount;

                    //   return number_format((float)$final, 2, '.', '');
                    //  return $final;
                } else {
                    return number_format((float)$master_total, 2, '.', '');
                    //  return $row->total_amount;
                }
            })
                         ->addColumn('action', function ($row) {

                             $btn = "";
                             /*if ($row->type == "Confirmation" && $row->access == 1) {
                                 $confirmationid = $row->id;

                                 $btn .= '<a title="Print" href="/boat/download/' . $confirmationid . '"><i class="fa fa-print"></i></a>';
                             } else {

                                 $btn .= '<a title="Print" href="/boat-orders/' . $row->order_id . '/print"><i class="fa fa-print"></i></a>';
                             }*/
                             $btn .= '<a title="Print" href="/product-orders/' . $row->order_id . '/print"><i class="fa fa-print"></i></a>';
                             //  $btn = '<a title="Print" href="/boat-orders/' . $row->order_id . '/print"><i class="fa fa-print"></i></a>';

                             //  if ($row->mfg_status == 'Drafted' || $row->mfg_status == 'Ordered' || $row->mfg_status == 'Ordered (A)' || $row->mfg_status == 'PreProduction') {

                             $user = Auth::user();
                             if ($user->hasPermissionTo('boat-order-edit')) {

                                 $btn .= '<a  title="Edit Order"  href="/product-orders/' . $row->order_id . '/edit"><i class="fas fa-edit"></i></a>';
                             }
                             //  }
                             if ($row->mfg_status == 'Drafted' || $row->mfg_status == 'Ordered') {
                                 if ($user->hasPermissionTo('boat-order-delete')) {
                                     $btn .= '<a title="Delete" href="#"><i title="Delete Order" style="color: red;"  class="fas fa-trash " type="submit" value="Delete"  id="delorder_' . $row->order_id . '"></i></a>';


                                 }
                             }

                             //$btn .= '<a  title="Show Order"  href="/boat-orders/' . $row->order_id . '"><i class="fas fa-eye"></i></a>';

                             return $btn;
                             /*$btn2 = "$row->order_id";


                             return $btn2;*/
                         })
                         ->addColumn('balance_amount', function ($row) {

                             $boatname = $row->mfg;
                             $per = 0;
                             $user = Auth::user();
                             // Get existing boat base percentage data (stored as JSON in the database)

                             $product_percentage = $user->product_percentage ?? [];


                             $boat_modules = DB::table('boat_modules')
                                               ->where('name', 'LIKE', '%' . $boatname . '%')->get()->first();

                             $boat_id = $boat_modules->id;
                             $per = @$product_percentage[ $boat_id ] ?? 0;


                             if ($user->hasPermissionTo('retail-price')) {

                                 $field_name = "retail_price";
                                 $baseFieldName = 'retail_price';
                             } elseif ($user->hasPermissionTo('dealer-price')) {
                                 $field_name = "dealer_cost";
                                 $baseFieldName = 'dealer_price';
                             }
                             $childproduct = DB::table('boat_order_child_product_trailer_option')
                                               ->select('*')
                                               ->where('order_id', $row->order_id)
                                               ->first();

                             if ($row->exchange_rate > 0) {

                                 $currency = "aud";
                             } else {
                                 $currency = "usd";
                             }

                             $additems = DB::table("invoice_items")->where('order_id',
                                 $row->order_id)->get()->sum("amount");
                             if (@$row->master_dealer_price > 0) {

                                 $master_total = $row->master_dealer_price + $additems;
                                 $nomaster = 0;
                             } else {

                                 $master_total = $row->total_amount + $additems;
                                 $nomaster = 1;
                             }


                             //$row->total_amount  =  $row->total_amount  + $additems;
                             $transactions = DB::table("payment_transactions")->where('invoice_id',
                                 $row->invoice)->where('currency', $currency)->get()->sum("amount");
                             $refund = DB::table("refund_transactions")->where('order_id',
                                 $row->order_id)->where('currency', $currency)->get()->sum("amount");

                             if ($row->exchange_rate > 0) {
                                 $aud_diposit = $transactions - $refund;
                                 $aud_con = ($master_total / $row->exchange_rate);
                                 $aud_gst = ($master_total / $row->exchange_rate) * 0.1;
                                 $balance_amount = $aud_con + $aud_gst - $aud_diposit;

                                 return number_format((float)$balance_amount, 2, '.', '');
                             }

                             if ($childproduct != "" && $field_name != "" && $nomaster == 1) {
                                 $priceDB = DB::table('boat_models_options_specifications')
                                              ->select($field_name, 'model_options_id', 'description')->where('id',
                                         $childproduct->child_model_options_id)->get()->first();
                                 if ($per >= 0) {

                                     $priceDBpercent = ($per / 100) * $priceDB->$field_name;

                                     $newprice = (float)($priceDB->$field_name + $priceDBpercent);

                                 }

                                 $childtrailersselecteds = json_decode($childproduct->data);

                                 $basedealerchildprice = $childtrailersselecteds[ 0 ]->base_price_dealer;
                                 $baseretailchildprice = $childtrailersselecteds[ 0 ]->base_price_retail;


                                 $totalamount = $master_total - $basedealerchildprice;
                                 $balance_amount = $totalamount + $childproduct->total_amount;
                                 //  $totalamount = $master_total - $newprice;
                                 //  $balance_amount = $totalamount + $childproduct->total_amount;

                                 $balance_amount = $balance_amount - $transactions + $refund;

                                 return number_format((float)$balance_amount, 2, '.', '');


                             } else {

                                 $balance_amount = $master_total - $transactions + $refund;

                                 // $balance_amount = $master_total;

                                 return number_format((float)$balance_amount, 2, '.', '');

                             }

                         })->addColumn('deposit_paid', function ($row) {
                if ($row->exchange_rate > 0) {

                    $currency = "aud";
                } else {
                    $currency = "usd";
                }

                $transactions = DB::table("payment_transactions")->select('amount')
                                  ->where('invoice_id', $row->invoice)
                                  ->where('currency', $currency)
                                  ->get()->sum("amount");

                $refunctransactions = DB::table("refund_transactions")->select('amount')
                                        ->where('invoice_id', $row->invoice)
                                        ->where('currency', $currency)
                                        ->get()->sum("amount");

                $deposit_paid = $transactions - $refunctransactions;

                return number_format((float)$deposit_paid, 2, '.', '');
            })
                         ->rawColumns(['action', 'order_id'])
                         ->make(true);
        /*->addColumn('action', function ($row) {

                            $btn = '<a  title="Show Order"
                                      href="/boat-orders/' . $row->order_id . '"><i class="fa fa-eye"></i></a>';
                            if ($row->mfg_status == 'Drafted' || $row->mfg_status == 'Ordered') {
                                $user = Auth::user();
                                if ($user->hasPermissionTo('boat-order-edit')) {

                                    $btn .= '&nbsp;<a  title="Edit Order"
                                      href="/boat-orders/' . $row->order_id . '/edit"><i class="fa fa-edit"></i></a>';
                                }
                                if ($user->hasPermissionTo('boat-order-delete')) {
                                    $btn .= '&nbsp;<i title="Delete Order" style="color: red;"
                                      class="fas fa-trash" type="submit" value="Delete"
                                      id="delorder_' . $row->order_id . '"></i>';


                                }
                            }

                            return $btn;
                        })*/

        //return json_encode($data);
        // return view('admindashboard::index');
    }
}

public function DeleteOrder(Request $request)
{

    if ($request->ajax()) {
        $input = $request->all();

        $tid = $input[ 'data' ];
        $tids = explode("_", $tid);
        $transactionid = $tids[ 1 ];

        $name = Auth::user()->name;
        $log = $name . " Deleted <b>Boat Order ID: " . $transactionid . "</b>";

        $dcid = DB::table('boat_order')
                  ->where('order_id', $transactionid)
                  ->first()
            ->dc_id;

        \OrderLogActivity::OrderaddToLog($log, $type = 'order', $transactionid, $dcid);
        NotificationMessageCenter::adminNotification(Auth::id(), (int)$transactionid, 'boat', $log);
        /*   DB::table('boat_order')
             ->where('order_id', $transactionid)
             ->delete();*/
        DB::update('update boat_order set delete_status=?,updated_at=? where order_id = ?',
            [
                1,
                Carbon::now(),
                $transactionid
            ]);
    }

    return response()->json($request);

    //return redirect()->route('boat-orders.index')
    //               ->with('success', 'Boat order  deleted.');

}


public function QuoteDelete(Request $request)
{

    if ($request->ajax()) {
        $input = $request->all();

        $tid = $input[ 'data' ];
        $tids = explode("_", $tid);
        $transactionid = $tids[ 1 ];

        $name = Auth::user()->name;
        $log = $name . " Deleted <b>Boat Quote ID: " . $transactionid . "</b>";

        $dcid = DB::table('boat_quote')
                  ->where('order_id', $transactionid)
                  ->first()
            ->dc_id;

        \OrderLogActivity::OrderaddToLog($log, $type = 'order', $transactionid, $dcid);
        NotificationMessageCenter::adminNotification(Auth::id(), (int)$transactionid, 'boat', $log);
        /*   DB::table('boat_order')
             ->where('order_id', $transactionid)
             ->delete();*/
        DB::update('update boat_quote set delete_status=?,updated_at=? where order_id = ?',
            [
                1,
                Carbon::now(),
                $transactionid
            ]);
    }

    return response()->json($request);

    //return redirect()->route('boat-orders.index')
    //               ->with('success', 'Boat order  deleted.');

}

/**
 * Show the form for creating a new resource.
 *
 * @return Renderable
 */
public function create()
{
    $user = DB::table('users')->select('id', 'boats')->where('id', Auth::id())->first();
    $boat = json_decode($user->boats, true);

    if (is_array($boat)) {
        $data = DB::table('boat_modules')->select('id', 'name')->whereIn('id', $boat)->get();
    } else {
        $data = array();
    }
    $product_name = $this->getproductname();

    return view('boatmodule::boatorders.create', compact('data', 'product_name'));
}


public function createquote()
{
    $user = DB::table('users')->select('id', 'boats')->where('id', Auth::id())->first();
    $boat = json_decode($user->boats, true);

    if (is_array($boat)) {
        $data = DB::table('boat_modules')->select('id', 'name')->whereIn('id', $boat)->get();
    } else {
        $data = array();
    }
    $product_name = $this->getproductname();

    return view('boatmodule::boatorders.createquote', compact('data', 'product_name'));
}

/**
 * Store a newly created resource in storage.
 *
 * @param Request $request
 * @return Renderable
 */
public function store(Request $request)
{
    //print_r($_POST); die;
    $input = $request->all();

    $userId = Auth::id();
    $model_id = $input[ 'models' ];
    $year_id = $input[ 'years' ];
    $boat_id = $input[ 'boats' ];

    $model_name = DB::table('boat_models')
                    ->where('id', $model_id)
                    ->first()
        ->name;
    $year_name = DB::table('boat_years')
                   ->where('id', $year_id)
                   ->first()
        ->year;

    $boat_name = DB::table('boat_modules')
                   ->where('id', $boat_id)
                   ->first()
        ->name;

    if ( !array_key_exists('userselected', $input)) {
        abort(403, 'Please Contact System Admin');
    }
    $fields = implode(",", $input[ 'userselected' ]);

    $color = DB::select("SELECT s.description FROM `boat_models_options_specifications` s,`boat_models_options` m WHERE (m.name like '%Main Panel%' OR m.name LIKE '%Hull Primary Panel%' OR m.name LIKE '%Railskin Color%')
                                       AND m.model_id = $model_id AND s.id IN ($fields) AND s.model_options_id = m.id");

    $engine = DB::select("SELECT s.description FROM `boat_models_options_specifications` s,`boat_models_options` m WHERE (m.name LIKE '%Engine%')
                                           AND m.model_id = $model_id AND s.id IN($fields) AND s.model_options_id = m.id");

    $col = empty($color[ 0 ]->description) ? 0 : $color[ 0 ]->description;
    $eng = empty($engine[ 0 ]->description) ? 0 : $engine[ 0 ]->description;;

    $percentage = DB::table('users')->select('*')->where('id', Auth::id())->first();
    $per = 0;
    $retailper = 0;
    $boatname = $boat_name;
    $user = Auth::user();
    // Get existing boat base percentage data (stored as JSON in the database)

    $product_percentage = $user->product_percentage ?? [];
    $product_retail_percentage = $user->product_retail_percentage ?? [];

    $boat_modules = DB::table('boat_modules')
                      ->where('name', 'LIKE', '%' . $boatname . '%')->get()->first();

    $boat_id = $boat_modules->id;
    $per = @$product_percentage[ $boat_id ] ?? 0;
    $retailper = @$product_retail_percentage[ $boat_id ] ?? 0;

    if ($user->hasPermissionTo('retail-price')) {

        $field_name = "retail_price";
        $baseFieldName = 'retail_price';
    } elseif ($user->hasPermissionTo('dealer-price')) {
        $field_name = "dealer_cost";
        $baseFieldName = 'dealer_price';
    }

    $userselect = $input[ 'userselected' ];
    $selecteduseroptions = [];
    foreach ($userselect as $usersel) {

        $selectedoptions = [];
        $priceDB = DB::table('boat_models_options_specifications')
                     ->select('*')->where('id',
                $usersel)->get()->first();
        if ($per >= 0) {

            $priceDBpercent = ($per / 100) * $priceDB->$field_name;

            $newprice = $priceDB->$field_name + $priceDBpercent;
            $this->userPrice += $newprice;

            $selectedoptions[ 'model_id' ] = $priceDB->model_options_id;
            $selectedoptions[ 'description' ] = $priceDB->description;

            $selecteduseroptions[] = $selectedoptions;
        }
    }

    $groupselected = array();

    foreach ($selecteduseroptions as $value) {
        $groupselected[ $value[ 'model_id' ] ][] = $value;
    }
    $queryForBasePrice = DB::table('boat_models')->select($baseFieldName)->where('id', $model_id)->first();


    $base_price = $queryForBasePrice->$baseFieldName;

    $final_base_price = ($per / 100) * $base_price;

    $final = (float)($this->userPrice + $base_price + $final_base_price);
    //$final = $this->userPrice + $queryForBasePrice->$baseFieldName;

    $data = [
        'mfg_status'   => 'Ordered',
        'mfg'          => $boat_name,
        'year'         => $year_name,
        'model'        => $model_name,
        'model_id'     => $model_id,
        'color'        => $col,
        'engine'       => $eng,
        'user_id'      => $userId,
        'data'         => json_encode($input[ 'userselected' ]),
        'status'       => 1,
        'ordered_by'   => date('Y-m-d H:i:s'),
        'total_amount' => $final,
        'unique_id'    => $request->unique_id,
        'po'           => $request->po,
        'created_at'   => date('Y-m-d H:i:s'),
        'updated_at'   => date('Y-m-d H:i:s'),
    ];

    //return $data;
    $db = DB::table('boat_order')->insertGetId($data);

    $invoice = [
        'order_id'   => $db,
        'user_id'    => Auth::id(),
        'amount'     => $final,
        'due_at'     => date('Y-m-d H:i:s'),
        'paid_at'    => date('Y-m-d H:i:s'),
        'created_at' => date('Y-m-d H:i:s'),
        'updated_at' => date('Y-m-d H:i:s'),
    ];

    $dbInvoice = DB::table('invoices')->insertGetId($invoice);

    $dbInvoiceAgain = DB::table('boat_order')->where('order_id', $db)->update(['invoice' => $dbInvoice]);

    //Adding Logs To order

    $addedspecs = '';
    foreach ($groupselected as $gselect) {

        $modelsnameoption = DB::table('boat_models_options')->select('name')->where('id',
            $gselect[ 0 ][ 'model_id' ])->first();
        $modelname = str_replace("Manufacturer Options for", "", $modelsnameoption->name);
        $modelname = str_replace("(Must Select 1)", "", $modelname);
        $modelname = str_replace("(Must Select 1)", "", $modelname);
        $modelname = str_replace("(Select 0 or more)", "", $modelname);
        $modelname = str_replace("(Select 0 or 1)", "", $modelname);
        $modelname = str_replace("(Must Select at least 1)", "", $modelname);
        $addedspecs .= " <b>$modelname</b> with Option Selected: ";
        foreach ($gselect as $gs) {

            $addedspecs .= $gs[ 'description' ] . ",";
        }
        $addedspecs .= "<br /></br>";

    }
    $name = Auth::user()->name;
    $log = $name . " Created New <b>Boat Order ID: " . $db . "</b><br /><b> Brand Name: " . $boat_name . " <br />Year: " . $year_name . " <br />Model Name: " . $model_name .
        " <br />Status: Ordered</b> <br /><br />$addedspecs <b>  Unique ID: " . $request->unique_id . "<br><b>  PO#: " . $request->po . "</b>";


    $dcid = DB::table('boat_order')
              ->where('order_id', $db)
              ->first()
        ->dc_id;
    \OrderLogActivity::OrderaddToLog($log, $type = 'order', $db, $dcid);
    NotificationMessageCenter::adminNotification(Auth::id(), $db, 'boat', $log);

    //Send email
    $queryForEmail = DB::table('boat_order')->select('order_id', 'mfg', 'year', 'model', 'status')
                       ->where('order_id', $db)->first();

    if ($queryForEmail->status == 1) {
        $send = [
            'email'    => $this->email,
            'order_id' => $db,
            'subject'  => "New Boat Order Notification",
            'content'  => [
                'user_name' => $user->name,
                'brand'     => $queryForEmail->mfg,
                'year'      => $queryForEmail->year,
                'model'     => $queryForEmail->model,
            ],
        ];

        try {
            EmailTemplatesController::sendEmail($send, "create_boat_order", "admin");
        } catch (\Exception $e) {
            return redirect()->route('product-orders.index')
                             ->with('success', 'Your order has been Submitted, but Email not sent');
        }


        /*  Mail::send('mail.boat_order_create', $send, function ($message) use ($send) {
              $message->to($send[ 'email' ])->subject($send[ 'subject' ]);
          });*/
    }

    return redirect()->route('product-orders.index')
                     ->with('success', 'Your order has been Submitted.');
}

/**
 * Show the specified resource.
 *
 * @param int $id
 * @return Renderable
 */
public function show($id)
{

    return redirect('product-orders/' . $id . '/edit');
    $parentusercheck = User::find(Auth::id());

    if ($parentusercheck->parent_company == 0) {
        $parentid = Auth::id();
    } else {
        $parentid = $parentusercheck->parent_company;
    }

    $userids = DB::table('users')
                 ->where('parent_company', $parentid)->pluck('id')->toArray();

    array_push($userids, $parentid);
    $checker = DB::table('boat_order')->select('order_id', 'user_id')
                 ->where('order_id', $id)
                 ->whereIn('user_id', $userids)
                 ->where('delete_status', 0)
                 ->first();

    if ($checker == null) {
        abort(403);
    }

    $order = DB::table('boat_order')
               ->select('boat_order.*')
               ->where('order_id', $id)
               ->first();

    $schedule = DB::table('boat_order_schedule')
                  ->where('order_id', $id)
                  ->first();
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

    $percentage = DB::table('users')->select('*')->where('id', Auth::id())->first();
    $per = 0;
    $retailper = 0;
    $baseper = 0;
    $retailbaseper = 0;
    $engineper = 0;
    $retailengineper = 0;
    $total_final_retail_price = 0;


    // Get existing boat base percentage data (stored as JSON in the database)
    $product_base_percentage = $user->product_base_percentage ?? [];

    $product_base_retail_percentage = $user->product_base_retail_percentage ?? [];
    $product_engine_percentage = $user->product_engine_percentage ?? [];
    $product_engine_retail_percentage = $user->product_engine_retail_percentage ?? [];
    $product_percentage = $user->product_percentage ?? [];

    $product_retail_percentage = $user->product_retail_percentage ?? [];

    $boat_modules = DB::table('boat_modules')
                      ->where('name', 'LIKE', '%' . $boatname . '%')->get()->first();

    $boat_id = $boat_modules->id;
    $per = @$product_percentage[ $boat_id ] ?? 0;
    $retailper = @$product_retail_percentage[ $boat_id ] ?? 0;
    $baseper = @$product_base_percentage[ $boat_id ] ?? 0;
    $retailbaseper = @$product_base_retail_percentage[ $boat_id ] ?? 0;
    $engineper = @$product_engine_percentage[ $boat_id ] ?? 0;
    $retailengineper = @$product_engine_retail_percentage[ $boat_id ] ?? 0;

    $retailpercent = $retailper;
    $art = [];

    $uselects = json_decode($order->data);

    foreach ($result as $value) {


        foreach ($uselects as $uselect) {

            if ($uselect->id == $value[ 'id' ]) {

                $dealerPercentold = ($uselect->dealer_cost);

                $retailPercentold = ($uselect->retail_price);


                break;
            }
        }
        $imagescount = DB::table('boat_options_images')->where('option_id', '=', $value[ 'id' ])->where('is_child', '=',
            'N')->count();

        $total_final_retail_price += $retailPercentold;

        $art[ $value[ 'model_options_id' ] ][ $value[ 'name' ] ][] = [
            'description'     => $value[ 'description' ],
            'take_percent'    => $value[ 'take_percent' ],
            'oldretail_price' => $retailPercentold,
            'part_number'     => $value[ 'part_number' ],
            'oldprice'        => $dealerPercentold,
            'id'              => $value[ 'id' ],
            'imagescount'     => $imagescount,
        ];
    }


    $invoice_id = $order->invoice;
    $total_amount = $order->total_amount;

    $boatarts = [];
    if ($childproduct != "") {

        $priceDB = DB::table('boat_models_options_specifications')
                     ->select('dealer_cost', 'model_options_id', 'description', 'retail_price')->where('id',
                $childproduct->child_model_options_id)->get()->first();
        if ($per >= 0) {

            $priceDBpercent = ($per / 100) * (float)$priceDB->dealer_cost;

            $newprice = (float)($priceDB->dealer_cost + $priceDBpercent);

        }

        if ($retailpercent >= 0) {

            $retailDBpercent = ($retailpercent / 100) * (float)$priceDB->retail_price;

            $newretailprice = (float)$priceDB->retail_price + $retailDBpercent;


        }


        // $total_final_retail_price = $total_final_retail_price - $newretailprice;
        //   $totalamount = $order->total_amount - $newprice;
        //    $total_amount = $totalamount + $childproduct->total_amount;
        //    $order->total_amount = $totalamount + $childproduct->total_amount;

        $childtrailersselecteds = json_decode($childproduct->data);

        $basedealerchildprice = $childtrailersselecteds[ 0 ]->base_price_dealer;
        $baseretailchildprice = $childtrailersselecteds[ 0 ]->base_price_retail;

        $totalamount = $order->total_amount - $basedealerchildprice;
        $total_amount = $totalamount + $childproduct->total_amount;
        $order->total_amount = $totalamount + $childproduct->total_amount;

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
                                ->whereIn('boat_child_models_options_specifications.id', $childtrailersselecteds)
                                ->orderBy('boat_child_models_options.ordering', 'ASC')
                                ->get();

        $boattrailers = json_decode($getBoattrailerInfo, true);

        $uselects = json_decode($childproduct->data);
        foreach ($boattrailers as $value) {

            $priceDBpercent = ($per / 100) * $value[ 'dealer_cost' ];
            $price = $value[ 'dealer_cost' ] + $priceDBpercent;

            $retailDBpercent = ($retailpercent / 100) * $value[ 'retail_price' ];

            $retailprice = $value[ 'retail_price' ] + $retailDBpercent;

            foreach ($uselects as $uselect) {

                if ($uselect->id == $value[ 'id' ]) {

                    $dealerPercentold = (float)($uselect->dealer_cost);

                    $retailPercentold = (float)($uselect->retail_price);

                    $imagescount = DB::table('boat_options_images')->where('option_id', '=',
                        $uselect->id)->where('is_child', '=', 'Y')->count();
                    break;
                }
            }

            $total_final_retail_price += $retailPercentold;

            $boatarts[ $value[ 'child_model_options_id' ] ][ $value[ 'name' ] ][] = [
                'description'     => $value[ 'description' ],
                'take_percent'    => $value[ 'take_percent' ],
                'retail_price'    => $retailprice,
                'oldretail_price' => $retailPercentold,
                'part_number'     => $value[ 'part_number' ],
                //  'dealer_cost'  => $value[ 'dealer_cost' ],
                'oldprice'        => $dealerPercentold,
                'price'           => $price,
                'id'              => $value[ 'id' ],
                'imagescount'     => $imagescount,
            ];
        }

    }

    $user_id = $order->user_id;
    $invoice_id = $order->invoice;

    $invoice = DB::table('invoices')
                 ->select('*')
                 ->where('id', $invoice_id)
                 ->get()->first();
    //$balance_amount = $invoice->amount;

    if (@$invoice->master_dealer_price > 0) {

        $total_amount = $invoice->master_dealer_price;

    }

    $transactions = DB::table('payment_transactions')
                      ->where('invoice_id', $invoice_id)
                      ->where('user_id', $user_id)->orderBy('date_added', 'asc')->get()->toArray();

    $refundtransactions = DB::table('refund_transactions')
                            ->where('invoice_id', $invoice_id)
                            ->where('order_id', $id)->get()->toArray();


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

//print_r($transactions); die;
    //\DB::enableQueryLog();
    $documentInAdmin = DB::table('documents_in_admin_dashboard')
                         ->select('id', 'order_id', 'user_id', 'type', 'document', 'access')
                         ->where(['order_id' => $order->order_id, 'access' => 1])
                         ->where('type', '!=', 'Image')
                         ->get();
    //dd(\DB::getQueryLog());

    $imageInAdmin = DB::table('documents_in_admin_dashboard')
                      ->select('id', 'order_id', 'user_id', 'type', 'document', 'access')
                      ->where(['order_id' => $order->order_id, 'access' => 1, 'type' => 'Image'])
                      ->get();

    $collectiondocument = DB::table('documents_in_admin_dashboard')
                            ->select('id', 'order_id', 'user_id', 'type', 'document', 'access')
                            ->where([
                                'order_id' => $order->order_id,
                                'access'   => 1,
                                'type'     => 'Confirmation'
                            ])->get();


    /* $invoice = DB::table('invoices')
                  ->select('created_at', 'due_at', 'amount', 'original_amount','exchange_rate', 'invoice_reference')
                  ->where('id', $invoice_id)
                  ->get()->first();*/

    //Customer Changes
    $customerInformation = DB::table('customers')
                             ->select('customers.id', 'customers.firstname', 'customers.lastname',
                                 'customers.address1', 'customers.address2', 'customers.city',
                                 'customers.state', 'customers.zip', 'customers.homephone', 'customers.cellphone',
                                 'customers.email', 'customer_products.hull_id', 'customer_products.transfered_to',
                                 'customer_products.customer_id', 'customer_products.date_owned',
                                 'customer_products.order_id')
                             ->join('customer_products', 'customer_products.customer_id', '=', 'customers.id')
                             ->where('customer_products.order_id', $id)
        //->orderBy('customer_products.id', 'ASC')
                             ->get()->toArray();

    foreach ($customerInformation as $cInformation) {
        if (count($customerInformation) == 1) {
            $cInformation->transfered_to = 'Yes';
        } else {
            $customerInformation[ 0 ]->transfered_to = 'Yes';
        }
    }
    $customerInformation = array_reverse($customerInformation, true);

    //

    //$total_final_retail_price = $total_final_retail_price + $Finalretailprice;

    $base = json_decode($order->data);

    $basedealerprice = $base[ 0 ]->base_price_dealer;
    $baseretailprice = $base[ 0 ]->base_price_retail;
    $total_final_retail_price = (float)$total_final_retail_price + (float)$baseretailprice;


    $invoiceItem = DB::table('invoice_items')->select('description', 'amount', 'currency')->where('order_id',
        $id)->get();
    /*  $jsonSum = json_decode(json_encode($invoiceItem), true);
      $sum = 0.0;
      foreach ($jsonSum as $add) {
          $sum += $add[ 'amount' ];
      }*/


    $aitems = 0;
    $audinvoiceitems = 0;
    foreach ($invoiceItem as $addtional_item) {

        if ($addtional_item->currency == "usd") {
            $aitems += $addtional_item->amount;
        }
        if ($addtional_item->currency == "aud") {
            $audinvoiceitems += $addtional_item->amount;
        }


    }
    // echo $balance_amount; die;
    $balance_amount = (float)$balance_amount + (float)$aitems;

    $sum = $aitems;
    $total_due = (float)$total_amount + (float)$sum;

    $invoiceItem = [
        'items' => $invoiceItem,
        'sum'   => number_format((float)$sum, 2, '.', ''),
    ];

    $boatOrderReceivedForm = DB::table('boat_order_received_form')->select('*')
                               ->where('order_id', $id)->first();

    $dealer_id = Auth::id();

    $parentusercheck = User::find($dealer_id);

    if ($parentusercheck->parent_company == 0) {

        $parentid = $dealer_id;
    } else {

        $parentid = $parentusercheck->parent_company;
    }


    $userids = DB::table('users')
                 ->where('parent_company', $parentid)->pluck('id')->toArray();

    array_push($userids, $parentid);

    $allcustomers = DB::table('customers')->select('id', 'firstname', 'lastname')
        //->where('customers.dealer',$dealer_id)
                      ->whereIn('customers.dealer', $userids)
                      ->get()->toArray();

    $inmarket = 0;
    $marketplace = DB::table('marketplace')
                     ->select('*')
                     ->where('order_id', $id)
                     ->get()->first();

    $market_price = $order->market_price;
    if ($marketplace) {

        $inmarket = 1;

    }


    $attachments = DB::table('marketplace_media_attachments')->select('marketplace_media_attachments.*',
        'users.name')->join('users', 'marketplace_media_attachments.created_by', '=', 'users.id')
                     ->where('marketplace_media_attachments.order_id', $id)
                     ->whereIn('marketplace_media_attachments.user_id', $userids)
                     ->get()->toArray();

    $boatitemstotal = DB::table("boat_order_custom_items")->where('order_id',
        $id)->get()->sum("price");

    $total_final_retail_price = $total_final_retail_price + $boatitemstotal;

    $customboatitems = DB::table('boat_order_custom_items')
                         ->where('order_id', $id)->whereIn('user_id', $userids)->get()->toArray();
    $product_name = $this->getproductname();

    return view('boatmodule::boatorders.show', [
        'boat'                     => $order,
        'bottom'                   => $art,
        'model'                    => $models,
        'schedule'                 => $schedule,
        'balance_amount'           => $balance_amount,
        'transactions'             => $transactions,
        'refundtransactions'       => $refundtransactions,
        'documentInAdmin'          => $documentInAdmin,
        'invoice'                  => $invoice,
        'confirmation'             => $collectiondocument,
        'imageInAdmin'             => $imageInAdmin,
        'total_amount'             => $total_amount,
        'boatarts'                 => $boatarts,
        'boattrailerid'            => $boattrailerid,
        'customer_information'     => $customerInformation,
        'price'                    => $basedealerprice,
        'invoice_items'            => $invoiceItem,
        'total_due'                => $total_due,
        'total_amount'             => $total_amount,
        'aud_diposit'              => $aud_diposit,
        'sum'                      => $sum,
        'invoice'                  => $invoice,
        'usd_deposit'              => $usd_deposit,
        'boat_order_received_form' => $boatOrderReceivedForm,
        'allcustomers'             => $allcustomers,
        'audinvoiceitems'          => $audinvoiceitems,
        'inmarket'                 => $inmarket,
        'attachments'              => $attachments,
        'total_final_retail_price' => $total_final_retail_price,
        'Finalretailprice'         => $baseretailprice,
        'customboatitems'          => $customboatitems,
        'market_price'             => $market_price,
        'product_name'             => $product_name,
    ]);

}

/**
 * @param Request $request
 * @return \Illuminate\Support\Collection
 */
public function boatFetchYears(Request $request)
{
    //dd($request->all());
    $data[ 'years' ] = DB::table('boat_years')->select('id', 'boat_id', 'year')
                         ->where(['year_visible' => 1, 'boat_id' => $request->boat_id])->orderBy('year', 'DESC')->get();

    return response()->json($data);
}

/**
 * Show the form for editing the specified resource.
 *
 * @param int $id
 * @return Renderable
 */
public function edit($id)
{
    $userId = Auth::id();

    $parentusercheck = User::find($userId);

    if ($parentusercheck->parent_company == 0) {

        $parentid = $userId;
    } else {

        $parentid = $parentusercheck->parent_company;
    }


    $userids = DB::table('users')
                 ->where('parent_company', $parentid)->pluck('id')->toArray();

    array_push($userids, $parentid);

    $invoice = DB::table('boat_order')
                 ->select('order_id', 'mfg', 'year', 'model', 'user_id', 'model_id', 'data', 'mfg_status',
                     'status', 'unique_id', 'po', 'total_amount', 'invoice', 'hull_id', 'market_price', 'data',
                     'shipping', 'engine_no', 'trailer_id')
                 ->where('order_id', $id)
        // ->where('user_id', Auth::id())
                 ->whereIn('user_id', $userids)
                 ->where('delete_status', 0)->get()->first();
    if ($invoice == null) {
        abort(403);
    }


    $boat_id = DB::table('boat_modules')
                 ->where('name', $invoice->mfg)
                 ->first()
        ->id;
    $year_id = DB::table('boat_years')
                 ->where('year', $invoice->year)
                 ->where('boat_id', $boat_id)
                 ->first()
        ->id;


    $m_id = DB::table('boat_models')
              ->where('year_id', $year_id)
              ->where('boat_id', $boat_id)
              ->where('name', 'LIKE', '%' . $invoice->model . '%')
              ->first()
        ->id;

    $user = Auth::user();

    if ($user->hasPermissionTo('retail-price')) {
        $field_name = "retail_price";
        $baseFieldName = 'retail_price';
    } elseif ($user->hasPermissionTo('dealer-price')) {
        $field_name = "dealer_cost";
        $baseFieldName = 'dealer_price';
    }

    //  if ($invoice->mfg_status == 'Drafted' || $invoice->mfg_status == 'Ordered' || $invoice->mfg_status == 'Ordered (A)' || $invoice->mfg_status == 'PreProduction') {

    $user_id = $invoice->user_id;
    $model_id = $invoice->model_id;


    $usepercentage = DB::table('users')->select('*')->where('id', $user_id)->get()->first();


    $boatname = $invoice->mfg;

    // Get existing boat base percentage data (stored as JSON in the database)
    $product_base_percentage = $user->product_base_percentage ?? [];

    $product_base_retail_percentage = $user->product_base_retail_percentage ?? [];
    $product_engine_percentage = $user->product_engine_percentage ?? [];
    $product_engine_retail_percentage = $user->product_engine_retail_percentage ?? [];
    $product_percentage = $user->product_percentage ?? [];

    $product_retail_percentage = $user->product_retail_percentage ?? [];

    $boat_modules = DB::table('boat_modules')
                      ->where('name', 'LIKE', '%' . $boatname . '%')->get()->first();

    $boat_id = $boat_modules->id;
    $per = @$product_percentage[ $boat_id ] ?? 0;
    $retailper = @$product_retail_percentage[ $boat_id ] ?? 0;
    $baseper = @$product_base_percentage[ $boat_id ] ?? 0;
    $retailbaseper = @$product_base_retail_percentage[ $boat_id ] ?? 0;
    $engineper = @$product_engine_percentage[ $boat_id ] ?? 0;
    $retailengineper = @$product_engine_retail_percentage[ $boat_id ] ?? 0;

    $userpercentage = @$per;
    $userretailpercentage = @$retailper;

    $finalarray = array();
    $modelOption = DB::select("select id, name from boat_models_options  WHERE model_id = $model_id order by ordering asc");


    $modelOption = json_decode(json_encode($modelOption), true);

    $newmodelOptions = [];
    foreach ($modelOption as $modelOptionspec) {
        $imagescount = DB::table('boat_model_options_images')->where('option_id', '=',
            $modelOptionspec[ 'id' ])->where('is_child', '=', 'N')->count();
        $modelOptionspec[ 'imagescount' ] = $imagescount;
        $newmodelOptions[] = $modelOptionspec;
    }
    $modelOption = $newmodelOptions;
    $i = 0;

    $userselected = DB::table('boat_order_child_product_trailer_option')
                      ->where('order_id', $invoice->order_id)->get();

    $child_price = 0;
    $child_retail_price = 0;
    $savedchildprice = 0;
    $savedchild_retail_price = 0;
    $parent_model_options_id = "";
    if ($userselected->isEmpty()) {

        $userchildselectedoptions = array();

        $child_order = 0;
    } else {
        $child_order = 1;

        $userchildselectedoptions = json_decode($userselected[ 0 ]->data);

        $parent_model_options_id = $userselected[ 0 ]->child_model_options_id;

        foreach ($userchildselectedoptions as $usersel) {


            /*   $priceDB = DB::table('boat_child_models_options_specifications')
                            ->select($field_name, 'child_model_options_id', 'description')->where('id',
                       $usersel)->get()->first();*/

            $priceDB = DB::table('boat_child_models_options_specifications')
                         ->select('retail_price', 'dealer_cost', 'child_model_options_id',
                             'description')->where('id',
                    $usersel->id)->get()->first();

            if ($userpercentage >= 0) {

                $priceDBpercent = ($userpercentage / 100) * $priceDB->dealer_cost;

                $newprice = (float)($priceDB->dealer_cost + $priceDBpercent);


            }
            if ($userretailpercentage >= 0) {

                $priceDBretailpercent = ($userretailpercentage / 100) * $priceDB->retail_price;

                $newpriceretail = (float)($priceDB->retail_price + $priceDBretailpercent);


            }
            $savedprice = (float)$usersel->dealer_cost;
            $savedpriceretail = (float)$usersel->retail_price;

            //   $newprice = (float)$priceDB->$field_name;
            $child_price += $newprice;
            $child_retail_price += $newpriceretail;

            $savedchildprice += $savedprice;

            $savedchild_retail_price += $savedpriceretail;


        }
    }
    $total_amount = $invoice->total_amount;
    //$total_amount = $total_amount + $child_price;

    $total_amount = $total_amount + $savedchildprice;


    $invoiceTable = DB::table('invoices')
                      ->select('*')
                      ->where('order_id', $invoice->order_id)
                      ->get()->first();

    if ($invoiceTable->master_dealer_price > 0) {

        $total_amount = $invoiceTable->master_dealer_price;

    }

    $invoiceData = json_decode($invoice->data);
    $invoiceData = json_decode(json_encode($invoiceData), true);
    foreach ($modelOption as $moption) {

        $model_options_id = $moption[ 'id' ];

        $modelOptionspecs = "";
        $modelOptionspecs = DB::select("select id,description,take_percent,dealer_cost,retail_price,part_number, view,solid_color from boat_models_options_specifications
                                                WHERE model_options_id = $model_options_id order by ordering asc");

        foreach ($modelOptionspecs as $key => $option) {
            if ($option->view == 0) {
                $check = in_array($option->id, $invoiceData);
                if ($check == true) {
                    $modelOptionspecs[ $key ] = $option;
                } else {
                    unset($modelOptionspecs[ $key ]);
                }
            }
        }

        $newmodelOptionspecs = [];
        foreach ($modelOptionspecs as $modelOptionspec) {
            $imagescount = DB::table('boat_options_images')->where('option_id', '=',
                $modelOptionspec->id)->where('is_child', '=', 'N')->count();
            $modelOptionspec->imagescount = $imagescount;
            $newmodelOptionspecs[] = $modelOptionspec;
        }


        $finalarray[ $i ] = $modelOption[ $i ];
        $finalarray[ $i ][ 'specs' ] = $newmodelOptionspecs;

        $i++;
        //dd($finalarray);
    }
    $formoptions = $finalarray;

    $userselectedoptions = json_decode($invoice->data);

    $datanew = [];
    foreach ($userselectedoptions as $u) {
        $datanew[] = $u->id;
    }

    $userselectedoptions = $datanew;

    //dd($formoptions);
    //print_r($finalarray); die;


    //dd($formoptions);
    $documentInAdmin = DB::table('documents_in_admin_dashboard')
                         ->select('id', 'order_id', 'user_id', 'type', 'document', 'access')
                         ->where(['order_id' => $invoice->order_id, 'access' => 1])
                         ->where('type', '!=', 'Image')->get();

    $collectiondocument = DB::table('documents_in_admin_dashboard')
                            ->select('id', 'order_id', 'user_id', 'type', 'document', 'access')
                            ->where([
                                'order_id' => $invoice->order_id,
                                'access'   => 1,
                                'type'     => 'Confirmation'
                            ])->get();

    //
    $invoice_id = $invoice->invoice;

    $transactions = DB::table('payment_transactions')
                      ->where('invoice_id', $invoice_id)
                      ->get()->toArray();
    $refundtransactions = DB::table('refund_transactions')
                            ->where('invoice_id', $invoice_id)
                            ->where('order_id', $id)->get()->toArray();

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


    //For Invoice Items
    $invoiceItems = DB::table('invoice_items')
                      ->where('order_id', $id)
                      ->get()
                      ->toArray();

    $aitems = 0;
    $audinvoiceitems = 0;
    $audinvoiceitemgst = 0;
    $aud_gstamount = 0;

    $dcinvoicepref = dc_invoice_preferences::where([
        'order_id' => $id,
        'type'     => 'boat'
    ])->first();

    $preferences = json_decode(@$dcinvoicepref->preferences);

// Loop through invoice items
    foreach ($invoiceItems as $addtional_item) {

        // ✅ Prefer final_amount (discounted) if available, fallback to amount
        $itemAmount = ($addtional_item->final_amount > 0)
            ? (float)$addtional_item->final_amount
            : (float)$addtional_item->amount;

        $currency = strtolower(trim($addtional_item->currency ?? ''));

        // --- USD Items ---
        if ($currency === "usd") {
            $aitems += $itemAmount;
        }

        // --- AUD Items ---
        if ($currency === "aud") {
            $showTax = @$preferences->showtax ?? 0;

            if ($showTax == 2) {
                // 🧾 Prices include tax
                if ($addtional_item->taxed == 1) {
                    // Remove 10% GST portion
                    $aud_amount = ($itemAmount * 100) / (100 + 10);
                    $audinvoiceitemgst += $aud_amount;
                    $aud_gstamount += ($aud_amount * 0.1);

                    // Add total (tax inclusive)
                    $audinvoiceitems += $itemAmount;
                } else {
                    // Not taxed
                    $audinvoiceitems += $itemAmount;
                    $audinvoiceitemgst += $itemAmount;
                }
            } else {
                // 🧾 Prices exclude tax — add GST if taxed
                if ($addtional_item->taxed == 1) {
                    $audinvoiceitemgst += $itemAmount;
                    $audinvoiceitems += $itemAmount;
                    $aud_gstamount += ($itemAmount * 0.1); // add 10% GST
                } else {
                    $audinvoiceitems += $itemAmount;
                    $audinvoiceitemgst += $itemAmount;
                }
            }
        }
    }

    $sum = $aitems;
    $total_due = (float)$total_amount + (float)$sum;
    $invoiceItem = [
        'items' => $invoiceItems,
        'sum'   => number_format((float)$sum, 2, '.', ''),
    ];

    $balance_amount = $balance_amount + $sum;
    //End
    //Customer
    $customerInformation = DB::table('customers')
                             ->select('customers.id', 'customers.firstname', 'customers.lastname',
                                 'customers.address1', 'customers.address2', 'customers.city',
                                 'customers.state', 'customers.zip', 'customers.homephone', 'customers.cellphone',
                                 'customers.email', 'customer_products.hull_id', 'customer_products.transfered_to',
                                 'customer_products.customer_id', 'customer_products.date_owned',
                                 'customer_products.order_id')
                             ->join('customer_products', 'customer_products.customer_id', '=', 'customers.id')
                             ->where('customer_products.order_id', $id)
        //->orderBy('customer_products.id', 'ASC')
                             ->get()->toArray();

    foreach ($customerInformation as $cInformation) {
        if (count($customerInformation) == 1) {
            $cInformation->transfered_to = 'Yes';
        } else {
            $customerInformation[ 0 ]->transfered_to = 'Yes';
        }
    }
    $customerInformation = array_reverse($customerInformation, true);


    $inmarket = 0;
    $marketplace = DB::table('marketplace')
                     ->select('*')
                     ->where('order_id', $invoice->order_id)
                     ->get()->first();

    $market_price = $invoice->market_price;
    if ($marketplace) {

        $inmarket = 1;

        //  $market_price = $marketplace->market_price;
    }


    $attachments = DB::table('marketplace_media_attachments')->select('marketplace_media_attachments.*',
        'users.name')->join('users', 'marketplace_media_attachments.created_by', '=', 'users.id')
                     ->where('marketplace_media_attachments.order_id', $id)
                     ->whereIn('marketplace_media_attachments.user_id', $userids)
                     ->get()->toArray();

    $imageInAdmin = DB::table('documents_in_admin_dashboard')
                      ->select('id', 'order_id', 'user_id', 'type', 'document', 'access', 'description')
                      ->where(['order_id' => $id, 'access' => 1, 'type' => 'Image'])
                      ->get();


    $customboatitems = DB::table('boat_order_custom_items')
                         ->where('order_id', $id)->whereIn('user_id', $userids)->get()->toArray();


    $orderschedule = DB::table('boat_order')
                       ->join('boat_order_schedule', 'boat_order.order_id', '=', 'boat_order_schedule.order_id')
                       ->select('boat_order.order_id', 'boat_order.user_id', 'boat_order.req_ship',
                           'boat_order.planned_pre_prod', 'boat_order.est_ship', 'boat_order_schedule.*')
                       ->where('boat_order.order_id', $id)->get();

    //$order = new Object_();
    //$order = new Object_();
    if ( !$orderschedule->isEmpty()) {

        $ordersh = $orderschedule;


    } else {

        $orders = DB::table('boat_order')
                    ->select('order_id', 'user_id', 'req_ship', 'planned_pre_prod', 'est_ship')
                    ->where('order_id', $id)
                    ->get();


        $order = (object)null;
        foreach ($orders as $ordernew) {

            $order->order_id = $id;
            $order->user_id = $ordernew->user_id;
            $order->freight = "";
            $order->freight_service = "";
            $order->loading_port = "";
            $order->discharge_port = "";
            $order->vessel = "";
            $order->cutoff_date = "";
            $order->shipment_date = "";
            $order->arrival_date = "";
            $order->req_ship = $ordernew->req_ship;
            $order->planned_pre_prod = $ordernew->planned_pre_prod;
            $order->est_ship = $ordernew->est_ship;
            $order->bolnumber = "";
            $order->est_completion_date = $ordernew->est_ship;;
        }

        $ordersh[] = $order;
    }

    $boatOrderReceivedForm = DB::table('boat_order_received_form')->select('*')
                               ->where('order_id', $id)->first();
    $dcinvoicepref = dc_invoice_preferences::where(['order_id' => $id, 'type' => 'boat'])->first();
    $preferences = json_decode(@$dcinvoicepref->preferences);


    $generalnotes = DB::table('boat_notes')->select('boat_notes.*', 'users.name')->join('users',
        'boat_notes.created_from', '=', 'users.id')
                      ->where('boat_notes.order_id', $id)
                      ->where('boat_notes.type', 'boat')
                      ->get()->toArray();

    $shipping = $invoice->shipping;

    if ($shipping == 0) {
        $shipping_name = "Default";
    } else {
        $address = DB::table('users_shipping_address')->select('id', 'user_id', 'shipping_name', 'method')
                     ->where('id', $shipping)->get()->first();
        $shipping_name = $address->shipping_name;
    }

    $servicecoms = DB::table('service_communications')
                     ->leftJoin('service_hins', 'service_hins.service_id', '=', 'service_communications.id')
                     ->leftJoin('boat_order', 'service_hins.order_id', '=', 'boat_order.order_id')
                     ->select('service_communications.*', 'boat_order.dc_id', 'boat_order.order_id')
                     ->where('service_hins.hull_id', @$invoice->hull_id)
                     ->where('service_hins.hull_id', '<>', '')
                     ->where('service_communications.delete_status', 0)
                     ->orderBy('service_communications.updated_at', 'DESC')->get()->toArray();

    $assined = DB::table('assign_extensions')->select('file_limit', 'extensions', 'file_no')->where('type', '=',
        'boat')->first();
    $file_limit = @$assined->file_limit;
    $extensions = json_decode(@$assined->extensions);
    if (empty($extensions)) {
        $extensions = array();
    }

    $exts = DB::table('fileextensions')->whereIn('id', $extensions)->pluck('extension')->toArray();
    $extns = implode(",", $exts);

    if ($extns == "") {
        $extns = ".text";
    }
    if ($file_limit == "") {
        $file_limit = 0;
    }
    $file_no = @$assined->file_no;

    if ($file_no == "") {
        $file_no = 0;
    }
    $base = json_decode($invoice->data);
    $manretailprice = 0;
    $mandealerprice = 0;
    foreach ($base as $bas) {
        $manretailprice = $manretailprice + $bas->retail_price;
        $mandealerprice = $mandealerprice + $bas->dealer_cost;

    }

    $manretailprice = $manretailprice + $savedchild_retail_price;
    $mandealerprice = $mandealerprice + $savedchildprice;
    $basedealerprice = $base[ 0 ]->base_price_dealer;
    $baseretailprice = $base[ 0 ]->base_price_retail;
    $product_name = $this->getproductname();
    $brandings = Branding::all();
    $freights = Freight::all();
    $formContents = FormTextContent::all()->pluck('content', 'key');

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
                     ->where('boa.order_id', $id)
                     ->get();

    return view('boatmodule::boatorders.edit', [
        'data'                     => $invoice,
        'percentage'               => $usepercentage,
        'userselectedoptions'      => $userselectedoptions,
        'formoptions'              => $formoptions,
        'documentInAdmin'          => $documentInAdmin,
        'confirmation'             => $collectiondocument,
        'm_id'                     => $m_id,
        'userpercentage'           => $userpercentage,
        'userretailpercentage'     => $userretailpercentage,
        'field_name'               => $field_name,
        'child_price'              => $child_price,
        'child_retail_price'       => $child_retail_price,
        'savedchildprice'          => $savedchildprice,
        'savedchild_retail_price'  => $savedchild_retail_price,
        'parent_model_options_id'  => $parent_model_options_id,
        'invoice'                  => $invoiceTable,
        'invoice_items'            => $invoiceItem,
        'balance_amount'           => $balance_amount,
        'boat'                     => $invoice,
        'total_amount'             => $total_amount,
        'transactions'             => $transactions,
        'refundtransactions'       => $refundtransactions,
        'customer_information'     => $customerInformation,
        'total_due'                => $total_due,
        'aud_diposit'              => $aud_diposit,
        'usd_deposit'              => $usd_deposit,
        'audinvoiceitems'          => $audinvoiceitems,
        'inmarket'                 => $inmarket,
        'attachments'              => $attachments,
        'imageInAdmin'             => $imageInAdmin,
        'customboatitems'          => $customboatitems,
        'market_price'             => $market_price,
        'child_order'              => $child_order,
        'baseper'                  => $baseper,
        'retailbaseper'            => $retailbaseper,
        'engineper'                => $engineper,
        'retailengineper'          => $retailengineper,
        'ordersh'                  => $ordersh,
        'boat_order_received_form' => $boatOrderReceivedForm,
        'preferences'              => $preferences,
        'generalnotes'             => $generalnotes,
        'shipping_name'            => $shipping_name,
        'aud_gstamount'            => $aud_gstamount,
        'servicecoms'              => $servicecoms,
        'file_limit'               => $file_limit,
        'file_no'                  => $file_no,
        'extns'                    => $extns,
        'basedealerprice'          => $basedealerprice,
        'audinvoiceitemgst'        => $audinvoiceitemgst,
        'freights'                 => $freights,
        'product_name'             => $product_name,
        'formContents'             => $formContents,
        'dcinvoicepref'            => $dcinvoicepref,
        'brandings'                => $brandings,
        'assignments'   => $assignments,
    ]);
    /*  } else {
          return redirect()->route('boat-orders.index')
                           ->with('success', 'You can\'t edit the Order.');
      }*/
}

public function editquote($id)
{
    $userId = Auth::id();

    $parentusercheck = User::find($userId);

    if ($parentusercheck->parent_company == 0) {

        $parentid = $userId;
    } else {

        $parentid = $parentusercheck->parent_company;
    }


    $userids = DB::table('users')
                 ->where('parent_company', $parentid)->pluck('id')->toArray();

    array_push($userids, $parentid);


    $invoice = DB::table('boat_quote')
                 ->select('order_id', 'mfg', 'year', 'model', 'user_id', 'model_id', 'data', 'mfg_status',
                     'status', 'unique_id', 'po', 'total_amount', 'invoice', 'hull_id', 'market_price', 'data')
                 ->where('order_id', $id)
        // ->where('user_id', Auth::id())
                 ->whereIn('user_id', $userids)
                 ->where('delete_status', 0)->get()->first();
    if ($invoice == null) {
        abort(403);
    }

    $boat_id = DB::table('boat_modules')
                 ->where('name', $invoice->mfg)
                 ->first()
        ->id;
    $year_id = DB::table('boat_years')
                 ->where('year', $invoice->year)
                 ->where('boat_id', $boat_id)
                 ->first()
        ->id;


    $m_id = DB::table('boat_models')
              ->where('year_id', $year_id)
              ->where('boat_id', $boat_id)
              ->where('name', 'LIKE', '%' . $invoice->model . '%')
              ->first()
        ->id;

    $user = Auth::user();

    if ($user->hasPermissionTo('retail-price')) {
        $field_name = "retail_price";
        $baseFieldName = 'retail_price';
    } elseif ($user->hasPermissionTo('dealer-price')) {
        $field_name = "dealer_cost";
        $baseFieldName = 'dealer_price';
    }

    //  if ($invoice->mfg_status == 'Drafted' || $invoice->mfg_status == 'Ordered' || $invoice->mfg_status == 'Ordered (A)' || $invoice->mfg_status == 'PreProduction') {

    $user_id = $invoice->user_id;
    $model_id = $invoice->model_id;


    $usepercentage = DB::table('users')->select('*')->where('id', $user_id)->get()->first();


    $boatname = $invoice->mfg;

    // Get existing boat base percentage data (stored as JSON in the database)
    $product_base_percentage = $user->product_base_percentage ?? [];

    $product_base_retail_percentage = $user->product_base_retail_percentage ?? [];
    $product_engine_percentage = $user->product_engine_percentage ?? [];
    $product_engine_retail_percentage = $user->product_engine_retail_percentage ?? [];
    $product_percentage = $user->product_percentage ?? [];

    $product_retail_percentage = $user->product_retail_percentage ?? [];

    $boat_modules = DB::table('boat_modules')
                      ->where('name', 'LIKE', '%' . $boatname . '%')->get()->first();

    $boat_id = $boat_modules->id;
    $per = @$product_percentage[ $boat_id ] ?? 0;
    $retailper = @$product_retail_percentage[ $boat_id ] ?? 0;
    $baseper = @$product_base_percentage[ $boat_id ] ?? 0;
    $retailbaseper = @$product_base_retail_percentage[ $boat_id ] ?? 0;
    $engineper = @$product_engine_percentage[ $boat_id ] ?? 0;
    $retailengineper = @$product_engine_retail_percentage[ $boat_id ] ?? 0;


    $userpercentage = @$per;
    $userretailpercentage = @$retailper;

    $finalarray = array();
    $modelOption = DB::select("select id, name from boat_models_options  WHERE model_id = $model_id order by ordering asc");


    $modelOption = json_decode(json_encode($modelOption), true);

    $newmodelOptions = [];
    foreach ($modelOption as $modelOptionspec) {
        $imagescount = DB::table('boat_model_options_images')->where('option_id', '=',
            $modelOptionspec[ 'id' ])->where('is_child', '=', 'N')->count();
        $modelOptionspec[ 'imagescount' ] = $imagescount;
        $newmodelOptions[] = $modelOptionspec;
    }
    $modelOption = $newmodelOptions;
    $i = 0;

    $userselected = DB::table('boat_quote_child_product_trailer_option')
                      ->where('order_id', $invoice->order_id)->get();

    $child_price = 0;
    $child_retail_price = 0;
    $savedchildprice = 0;
    $savedchild_retail_price = 0;
    $parent_model_options_id = "";
    if ($userselected->isEmpty()) {

        $userchildselectedoptions = array();

        $child_order = 0;
    } else {
        $child_order = 1;

        $userchildselectedoptions = json_decode($userselected[ 0 ]->data);

        $parent_model_options_id = $userselected[ 0 ]->child_model_options_id;

        foreach ($userchildselectedoptions as $usersel) {


            /*   $priceDB = DB::table('boat_child_models_options_specifications')
                            ->select($field_name, 'child_model_options_id', 'description')->where('id',
                       $usersel)->get()->first();*/

            $priceDB = DB::table('boat_child_models_options_specifications')
                         ->select('retail_price', 'dealer_cost', 'child_model_options_id',
                             'description')->where('id',
                    $usersel->id)->get()->first();

            if ($userpercentage >= 0) {

                $priceDBpercent = ($userpercentage / 100) * $priceDB->dealer_cost;

                $newprice = (float)($priceDB->dealer_cost + $priceDBpercent);


            }
            if ($userretailpercentage >= 0) {

                $priceDBretailpercent = ($userretailpercentage / 100) * $priceDB->retail_price;

                $newpriceretail = (float)($priceDB->retail_price + $priceDBretailpercent);


            }
            $savedprice = (float)$usersel->dealer_cost;
            $savedpriceretail = (float)$usersel->retail_price;

            //   $newprice = (float)$priceDB->$field_name;
            $child_price += $newprice;
            $child_retail_price += $newpriceretail;

            $savedchildprice += $savedprice;

            $savedchild_retail_price += $savedpriceretail;


        }
    }
    $total_amount = $invoice->total_amount;
    //$total_amount = $total_amount + $child_price;

    $total_amount = $total_amount + $savedchildprice;


    $invoiceTable = DB::table('quote_invoices')
                      ->select('*')
                      ->where('order_id', $invoice->order_id)
                      ->get()->first();

    if ($invoiceTable->master_dealer_price > 0) {

        $total_amount = $invoiceTable->master_dealer_price;

    }

    $invoiceData = json_decode($invoice->data);
    $invoiceData = json_decode(json_encode($invoiceData), true);
    foreach ($modelOption as $moption) {

        $model_options_id = $moption[ 'id' ];

        $modelOptionspecs = "";
        $modelOptionspecs = DB::select("select id,description,take_percent,dealer_cost,retail_price,part_number, view,solid_color from boat_models_options_specifications
                                                WHERE model_options_id = $model_options_id order by ordering asc");

        foreach ($modelOptionspecs as $key => $option) {
            if ($option->view == 0) {
                $check = in_array($option->id, $invoiceData);
                if ($check == true) {
                    $modelOptionspecs[ $key ] = $option;
                } else {
                    unset($modelOptionspecs[ $key ]);
                }
            }
        }

        $newmodelOptionspecs = [];
        foreach ($modelOptionspecs as $modelOptionspec) {
            $imagescount = DB::table('boat_options_images')->where('option_id', '=',
                $modelOptionspec->id)->where('is_child', '=', 'N')->count();
            $modelOptionspec->imagescount = $imagescount;
            $newmodelOptionspecs[] = $modelOptionspec;
        }


        $finalarray[ $i ] = $modelOption[ $i ];
        $finalarray[ $i ][ 'specs' ] = $newmodelOptionspecs;

        $i++;
        //dd($finalarray);
    }
    $formoptions = $finalarray;

    $userselectedoptions = json_decode($invoice->data);

    $datanew = [];
    foreach ($userselectedoptions as $u) {
        $datanew[] = $u->id;
    }

    $userselectedoptions = $datanew;

    //dd($formoptions);
    //print_r($finalarray); die;


    $customboatitems = DB::table('boat_quote_custom_items')
                         ->where('order_id', $id)->whereIn('user_id', $userids)->get()->toArray();
    $base = json_decode($invoice->data);


    $basedealerprice = $base[ 0 ]->base_price_dealer;
    $baseretailprice = $base[ 0 ]->base_price_retail;

    $boatitemstotal = DB::table("boat_quote_custom_items")->where('order_id',
        $id)->get()->sum("price");
    $manretailprice = 0;
    $mandealerprice = 0;
    foreach ($base as $bas) {
        $manretailprice = $manretailprice + $bas->retail_price;
        $mandealerprice = $mandealerprice + $bas->dealer_cost;

    }

    $manretailprice = $manretailprice + $savedchild_retail_price;
    $mandealerprice = $mandealerprice + $savedchildprice;


    $generalnotes = DB::table('boat_notes')->select('boat_notes.*', 'users.name')->join('users',
        'boat_notes.created_from', '=', 'users.id')
                      ->where('boat_notes.order_id', $id)
                      ->where('boat_notes.type', 'quote')
                      ->get()->toArray();

    return view('boatmodule::boatorders.editquote', [
        'data'                    => $invoice,
        'percentage'              => $usepercentage,
        'userselectedoptions'     => $userselectedoptions,
        'formoptions'             => $formoptions,
        'm_id'                    => $m_id,
        'userpercentage'          => $userpercentage,
        'userretailpercentage'    => $userretailpercentage,
        'field_name'              => $field_name,
        'child_price'             => $child_price,
        'child_retail_price'      => $child_retail_price,
        'savedchildprice'         => $savedchildprice,
        'savedchild_retail_price' => $savedchild_retail_price,
        'parent_model_options_id' => $parent_model_options_id,
        'invoice'                 => $invoiceTable,
        'boat'                    => $invoice,
        'total_amount'            => $total_amount,
        'customboatitems'         => $customboatitems,
        'child_order'             => $child_order,
        'baseper'                 => $baseper,
        'retailbaseper'           => $retailbaseper,
        'engineper'               => $engineper,
        'retailengineper'         => $retailengineper,
        'basedealerprice'         => $basedealerprice,
        'baseretailprice'         => $baseretailprice,
        'boatitemstotal'          => $boatitemstotal,
        'manretailprice'          => $manretailprice,
        'mandealerprice'          => $mandealerprice,
        'generalnotes'            => $generalnotes,
    ]);
    /*  } else {
          return redirect()->route('boat-orders.index')
                           ->with('success', 'You can\'t edit the Order.');
      }*/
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
    $userId = Auth::id();
    $edit_preferences = DB::table('email_preferences_admin')->select('email')
                          ->where(['type' => 'boat',])->get()->toArray();
    $email = [];
    foreach ($edit_preferences as $value) {
        $email[] = trim($value->email);
    }

    $boats = $request->all();

    $percentage = DB::table('users')->select('*')->where('id', Auth::id())->first();
    //$per = $percentage->percentage;

    $boatname = $boats[ 'idBoats' ];


    $child_product = DB::table('boat_order_child_product_trailer_option')
                       ->where('order_id', $id)->get()->first();

    $child_model_options_id = @$child_product->child_model_options_id;

    $userselect = @$boats[ 'userselect' ];

    if ($userselect == "") {

        if (@$boats[ 'mfg_status' ] != "") {

            $mfg_status = @$boats[ 'mfg_status' ];
            $data = [
                'order_id'   => $id,
                'user_id'    => $userId,
                'updated_at' => date('Y-m-d H:i:s'),
                'mfg_status' => $mfg_status,

            ];

        }
        $db = DB::table('boat_order')->where('order_id', $id)->update($data);

        $name = Auth::user()->name;
        $logmfg = $name . " Updated <b>Boat Order ID: " . $id . "</b><br />Changed Mfg Status to " . $boats[ 'mfg_status' ];

        $dcid = DB::table('boat_order')
                  ->where('order_id', $id)
                  ->first()
            ->dc_id;

        \OrderLogActivity::OrderaddToLog($logmfg, $type = 'order', $id, $dcid);

        return redirect()->route('product-orders.index')
                         ->with('success', 'Order Saved successfully.');
    }

    if (is_array($userselect) && in_array($child_model_options_id, $userselect)) {

        // DO nothing
    } else {

        $deletechild = DB::table('boat_order_child_product_trailer_option')->where('order_id', $id)->delete();
    }


    $user = Auth::user();
    // Get existing boat base percentage data (stored as JSON in the database)
    $product_base_percentage = $user->product_base_percentage ?? [];

    $product_base_retail_percentage = $user->product_base_retail_percentage ?? [];
    $product_engine_percentage = $user->product_engine_percentage ?? [];
    $product_engine_retail_percentage = $user->product_engine_retail_percentage ?? [];
    $product_percentage = $user->product_percentage ?? [];

    $product_retail_percentage = $user->product_retail_percentage ?? [];

    $boat_modules = DB::table('boat_modules')
                      ->where('name', 'LIKE', '%' . $boatname . '%')->get()->first();

    $boat_id = $boat_modules->id;
    $per = @$product_percentage[ $boat_id ] ?? 0;
    $retailper = @$product_retail_percentage[ $boat_id ] ?? 0;
    $baseper = @$product_base_percentage[ $boat_id ] ?? 0;
    $retailbaseper = @$product_base_retail_percentage[ $boat_id ] ?? 0;
    $engineper = @$product_engine_percentage[ $boat_id ] ?? 0;
    $retailengineper = @$product_engine_retail_percentage[ $boat_id ] ?? 0;


    if ($userselect == null) {
        abort(403, 'Please Contact System Admin');
    }


    $userselectedordersfromdb = DB::table('boat_order')
                                  ->where('order_id', $id)
                                  ->first()
        ->data;

    $existingJson = json_decode($userselectedordersfromdb, true);
    $existingOrderId = [];
    foreach ($existingJson as $value) {
        $existingOrderId[] = $value[ 'id' ];
    }
    $boatDiffArray = array_diff($existingOrderId, $boats[ 'userselect' ]);
    $boatDiffValue = array_values($boatDiffArray);
    $boatDiffQuery = DB::table('boat_models_options_specifications')
                       ->whereIn('id', $boatDiffValue)
                       ->get()->toArray();
    $deletedLogs = '';
    foreach ($boatDiffQuery as $boatDiffValue) {
        //$deletedLogs.= $boatDiffValue->description.' is Removed<br>';
        $boatDiffParent = DB::table('boat_models_options')
                            ->select('name')
                            ->where(['id' => $boatDiffValue->model_options_id])
                            ->first();

        foreach ($boatDiffParent as $value) {
            $modelname = str_replace("Manufacturer Options for", "", $value);
            $modelname = str_replace("(Must Select 1)", "", $modelname);
            $modelname = str_replace("(Must Select 1)", "", $modelname);
            $modelname = str_replace("(Select 0 or more)", "", $modelname);
            $modelname = str_replace("(Select 0 or 1)", "", $modelname);
            $modelname = str_replace("(Must Select at least 1)", "", $modelname);
            $deletedLogs .= 'Removed <b>' . $modelname . '</b> with Option Selected: <b>' . $boatDiffValue->description . '</b><br>';
        }
    }

    $model_id = $boats[ 'model_id' ];

    $datanew = [];
    foreach (json_decode($userselectedordersfromdb) as $u) {
        $datanew[] = $u->id;
    }

    // $userselectedordersfromdb = json_decode($userselectedordersfromdb);

    $userselectedordersfromdb = $datanew;

    $newspecs = array_diff($userselect, $userselectedordersfromdb);

    @$fields = implode(",", $boats[ 'userselect' ]);

    $color = DB::select("SELECT s.description FROM `boat_models_options_specifications` s,`boat_models_options` m WHERE (m.name like '%Main Panel%' OR m.name LIKE '%Hull Primary Panel%' OR m.name LIKE '%Railskin Color%')
                                       AND m.model_id = $model_id AND s.id IN ($fields) AND s.model_options_id = m.id");

    $engine = DB::select("SELECT s.description FROM `boat_models_options_specifications` s,`boat_models_options` m WHERE (m.name LIKE '%Engine%')
                                           AND m.model_id = $model_id AND s.id IN($fields) AND s.model_options_id = m.id");

    $col = empty($color[ 0 ]->description) ? 0 : $color[ 0 ]->description;
    $eng = empty($engine[ 0 ]->description) ? 0 : $engine[ 0 ]->description;;

    $selecteduseroptions = [];
    $modelidsdb = [];
    $pricewithdata = [];


    $modelId = $boats[ 'model_id' ];
    $queryForBasePrice = DB::table('boat_models')->select('*')->where('id', $modelId)->first();

    $base_price = $queryForBasePrice->dealer_price;

    $final_base_price = ($baseper / 100) * (float)$base_price;

    $dbaseprice = $base_price + $final_base_price;


    $base_priceretail = $queryForBasePrice->retail_price;

    $final_base_price_retail = ($retailbaseper / 100) * (float)$base_priceretail;

    $retailbaseprice = $base_priceretail + $final_base_price_retail;

    foreach ($userselect as $usersel) {

        $selectedoptions = [];
        $pwithd = [];
        /*$priceDB = DB::table('boat_models_options_specifications')
                     ->select($field_name, 'model_options_id', 'description', 'id')->where('id',
                $usersel)->get()->first();*/

        /* $priceDB = DB::table('boat_models_options_specifications')
                      ->select('*')->where('id',
                 $usersel)->get()->first();*/

        $priceDB = DB::table('boat_models_options_specifications')
                     ->leftJoin('boat_models_options', 'boat_models_options.id', '=',
                         'boat_models_options_specifications.model_options_id')
                     ->select('boat_models_options_specifications.*', 'boat_models_options.name')
                     ->where('boat_models_options_specifications.id', $usersel)->get()->first();

        $pwithd[ 'id' ] = $usersel;

        $pwithd[ 'base_price_dealer' ] = round($dbaseprice, 2);
        $pwithd[ 'base_price_retail' ] = round($retailbaseprice, 2);
        $enginename = $priceDB->name;
        $enchinecheck = strpos($enginename, "Engine");
        if ($enchinecheck == true) {

            $dealerpercent = ($engineper / 100) * (float)$priceDB->dealer_cost;

            $dealerprice = ((float)$priceDB->dealer_cost + $dealerpercent);
            $this->userPrice += $dealerprice;
            $retailpercent = ($retailengineper / 100) * (float)$priceDB->retail_price;

            $retailprice = ((float)$priceDB->retail_price + $retailpercent);

            $pwithd[ 'retail_price' ] = round($retailprice, 2);
            $pwithd[ 'dealer_cost' ] = round($dealerprice, 2);
            $selectedoptions[ 'model_id' ] = $priceDB->model_options_id;
            $selectedoptions[ 'description' ] = $priceDB->description;

            $selecteduseroptions[] = $selectedoptions;

        } else {

            $dealerpercent = ($per / 100) * (float)$priceDB->dealer_cost;

            $dealerprice = ((float)$priceDB->dealer_cost + $dealerpercent);
            $this->userPrice += $dealerprice;
            $retailpercent = ($retailper / 100) * (float)$priceDB->retail_price;

            $retailprice = ((float)$priceDB->retail_price + $retailpercent);

            $pwithd[ 'retail_price' ] = round($retailprice, 2);
            $pwithd[ 'dealer_cost' ] = round($dealerprice, 2);
            $selectedoptions[ 'model_id' ] = $priceDB->model_options_id;
            $selectedoptions[ 'description' ] = $priceDB->description;

            $selecteduseroptions[] = $selectedoptions;
        }
        $pricewithdata[] = $pwithd;
        /*$dealerpercent = ($per / 100) * (float)$priceDB->dealer_cost;

        $dealerprice = ((float)$priceDB->dealer_cost + $dealerpercent);

        $retailpercent = ($retailper / 100) * (float)$priceDB->retail_price;

        $retailprice = ((float)$priceDB->retail_price + $retailpercent);

        $pwithd[ 'retail_price' ] = $retailprice;
        $pwithd[ 'dealer_cost' ] = $dealerprice;
        $pricewithdata[] = $pwithd;
        if ($per >= 0) {

            //echo "test"; die;
            $priceDBpercent = ($per / 100) * (float)$priceDB->dealer_cost;

            $newprice = ((float)$priceDB->dealer_cost + $priceDBpercent);
            $this->userPrice += $newprice;

            if (in_array($usersel, $userselectedordersfromdb)) {

                //Do nothing
                $modelidsdb[] = $priceDB->model_options_id;

            } else {
                $selectedoptions[ 'model_id' ] = $priceDB->model_options_id;
                $selectedoptions[ 'description' ] = $priceDB->description;
                $selectedoptions[ 'spec_id' ] = $priceDB->id;

                $selecteduseroptions[] = $selectedoptions;
            }
        }*/
    }

    $groupselected = array();

    foreach ($selecteduseroptions as $value) {
        $groupselected[ $value[ 'model_id' ] ][] = $value;
    }
//print_r($groupselected); die;
    $modelId = $boats[ 'model_id' ];
    /*$queryForBasePrice = DB::table('boat_models')->select($baseFieldName)->where('id', $modelId)->first();

    $base_price = $queryForBasePrice->$baseFieldName;

    $final_base_price = ($per / 100) * $base_price;*/

    $final = (float)($this->userPrice + $base_price + $final_base_price);


    $addedspecs = '';
    $changedorderspec = '';
    foreach ($groupselected as $gselect) {

        $modelsnameoption = DB::table('boat_models_options')->select('name')->where('id',
            $gselect[ 0 ][ 'model_id' ])->first();
        $modelname = str_replace("Manufacturer Options for", "", $modelsnameoption->name);
        $modelname = str_replace("(Must Select 1)", "", $modelname);
        $modelname = str_replace("(Must Select 1)", "", $modelname);
        $modelname = str_replace("(Select 0 or more)", "", $modelname);
        $modelname = str_replace("(Select 0 or 1)", "", $modelname);
        $modelname = str_replace("(Must Select at least 1)", "", $modelname);


        foreach ($gselect as $gs) {

            if (in_array($gs[ 'model_id' ], $modelidsdb)) {

                $changedorderspec .= " Modified <b>$modelname</b> To ";
                $changedorderspec .= $gs[ 'description' ] . ", <br />";

            } else {
                $addedspecs .= " Added <b>$modelname</b> with Option Selected: ";
                $addedspecs .= '<b>' . $gs[ 'description' ] . ", </b><br />";
            }
        }

        $addedspecs .= "";
    }
    $name = Auth::user()->name;
    //$uid = $boats[ 'unique_id' ];
    //$po = $boats[ 'po' ];
    $log = $name . " Updated  <b>Boat Order ID: " . $id . "</b><br />
                $addedspecs $changedorderspec";

    $dcid = DB::table('boat_order')
              ->where('order_id', $id)
              ->first();
    $oldStatus = $dcid->status;

    $mfg_status = '';
    if ($request->mfg_status == null) {
        $boats[ 'action' ] = 'pre';
        $boats[ 'mfg_status' ] = 'PreProduction';
    }
    if ($request->mfg_status == 'PreProduction (C)') {
        $boats[ 'mfg_status' ] = 'PreProduction (C)';
        $boats[ 'action' ] = 'preprod';
    }

    $newStatus = '';
    $finalStatus = '';
    if ($boats[ 'action' ] == 'later' or $boats[ 'action' ] == 'draft_stay') {
        $newStatus = "Drafted";
        $status = 0;
    }
    if ($boats[ 'action' ] == 'save' or $boats[ 'action' ] == 'stay' or $boats[ 'action' ] == 'preprod' or $boats[ 'action' ] == 'pre') {
        if ($boats[ 'mfg_status' ] == 'Drafted') {
            $mfg_status = 'Ordered';
            $newStatus = $mfg_status;
            $finalStatus = 'Ordered';
            $status = 1;
        } elseif ($boats[ 'mfg_status' ] == 'Ordered') {
            $mfg_status = 'Ordered';
            $newStatus = $mfg_status;
            $status = 2;
        } elseif ($boats[ 'mfg_status' ] == 'Ordered (A)') {
            $mfg_status = 'Ordered (A)';
            $newStatus = $mfg_status;
            $status = 3;
        } elseif ($boats[ 'mfg_status' ] == 'PreProduction (C)') {
            $mfg_status = 'PreProduction (C)';
            $newStatus = $mfg_status;
            $status = 4;
            $count = DB::table('boat_order_schedule')->where('order_id', $id)->count();

            if ($count > 0) {

                DB::update('update boat_order_schedule set planned_pre_prod=?,updated_at=? where order_id = ?',
                    [

                        Carbon::now(),
                        Carbon::now(),
                        $id
                    ]);

                DB::update('update boat_order set planned_pre_prod=?,updated_at=? where order_id = ?',
                    [


                        Carbon::now(),
                        Carbon::now(),
                        $id
                    ]);
            } else {

                $data = [
                    'order_id'         => $id,
                    'planned_pre_prod' => date('Y-m-d H:i:s'),
                    'created_at'       => date('Y-m-d H:i:s'),
                    'updated_at'       => date('Y-m-d H:i:s'),
                ];

                //return $data;
                $db = DB::table('boat_order_schedule')->insertGetId($data);

                DB::update('update boat_order set planned_pre_prod=?,updated_at=? where order_id = ?',
                    [


                        Carbon::now(),
                        Carbon::now(),
                        $id
                    ]);

            }
        } else {
            $mfg_status = 'PreProduction';
            $newStatus = $mfg_status;
            $status = 5;
        }
        //dd($boats);
    }

    if ($boats[ 'action' ] == 'save' && @$boats[ 'mfg_status' ] != "") {

        $mfg_status = @$boats[ 'mfg_status' ];
        $status = 1;
    }

    $data = [
        'order_id'     => $id,
        'user_id'      => $userId,
        //  'data'         => json_encode($boats[ 'userselect' ]),
        'data'         => json_encode($pricewithdata),
        'total_amount' => $final,
        'color'        => $col,
        'engine'       => $eng,
        'updated_at'   => date('Y-m-d H:i:s'),
        'status'       => $status,
        // 'unique_id'    => $boats[ 'unique_id' ],
        //'po'           => $boats[ 'po' ],
        'mfg_status'   => $newStatus,
    ];

    $uid = @$boats[ 'unique_id' ];
    $po = @$boats[ 'po' ];
    $newUID = $dcid->unique_id;
    $newPo = $dcid->po;

    $uid = '';
    $po = '';

    //$log .= "Updated $uid to $newUID";
    //$log .= "<br>Updated $po to $newPo";

    if (@$dcid->unique_id !== @$boats[ 'unique_id' ]) {
        $log .= '<b>Updated Unique ID From</b> ' . $dcid->unique_id . ' <b>To ' . @$boats[ 'unique_id' ] . '</b>';

    }
    if (@$dcid->po !== @$boats[ 'po' ]) {
        $log .= '<br><b>Updated PO# From</b> ' . $dcid->po . ' <b>To ' . @$boats[ 'po' ] . '</b>';
    }

    $log .= "$deletedLogs";
    \OrderLogActivity::OrderaddToLog($log, $type = 'order', $id, $dcid->dc_id);
    NotificationMessageCenter::adminNotification(Auth::id(), $id, 'boat', $log, '#home');
    //return $data;

    //Email to admin when Pre-Production
    $mfg = $data[ 'mfg_status' ];
    if ($mfg == 'PreProduction (C)') {
        $send = [
            'email'    => $email,
            'subject'  => env('APP_NAME') . " - Notification for Boat Order ID: $id",
            'status'   => 'PreProduction',
            'order_id' => $id,
            'content'  => [
                'order_id'  => $id,
                'user_name' => $user->name,
            ],
        ];

        try {
            EmailTemplatesController::sendEmail($send, "update_boat_order", "admin");
        } catch (\Exception $e) {
        }


        //try {
        /*  Mail::send('mail.boat_order_update', $send, function ($message) use ($send) {
              $message->to($send[ 'email' ])->subject($send[ 'subject' ]);
          });*/
        //} catch (\Exception $e) {
        //  abort(403, 'Your data is saved. However, there are issues with email');
        //}
    }

    $db = DB::table('boat_order')->where('order_id', $id)->update($data);

    //Send first email
    if ( !$oldStatus && $finalStatus == 'Ordered') {

        $send = [
            'email'    => $email,
            'order_id' => $id,
            'subject'  => env('APP_NAME') . " - New Boat Order Notification",
            'content'  => [
                'user_name' => ucfirst($user->name),
                'brand'     => $dcid->mfg,
                'year'      => $dcid->year,
                'model'     => $dcid->model,
            ],
        ];


        try {
            EmailTemplatesController::sendEmail($send, "create_boat_order", "admin");
        } catch (\Exception $e) {
        }

        /* Mail::send('mail.boat_order_create', $send, function ($message) use ($send) {
             $message->to($send[ 'email' ])->subject($send[ 'subject' ]);
         });*/
    }

    $invoice = [
        'user_id'    => Auth::id(),
        'amount'     => $final,
        'updated_at' => date('Y-m-d H:i:s'),
    ];
    $product_name = $this->getproductname();
    $dbInvoice = DB::table('invoices')->where('order_id', $db)->update($invoice);
    if ($boats[ 'mfg_status' ] == 'Drafted' && $boats[ 'action' ] == 'later') {
        return redirect('product-orders/' . $id . '/edit')->with('success',
            $product_name . ' Order Saved successfully.');
    } elseif ($boats[ 'mfg_status' ] == 'Drafted' && $boats[ 'action' ] == 'save') {
        return redirect()->route('product-orders.index')->with('success',
            $product_name . ' Order Submitted successfully.');
    } elseif ($boats[ 'mfg_status' ] == 'Drafted' && $boats[ 'action' ] == 'draft_stay') {
        return redirect()->route('product-orders.index')->with('success',
            $product_name . ' Order Updated successfully.');
    } elseif ($boats[ 'mfg_status' ] == 'Ordered' && $boats[ 'action' ] == 'stay') {
        //return redirect()->route('boat-orders.index')->with('success', 'Boat Order Updated successfully.');
        return redirect(url('product-orders/' . $id . '/edit'))->with('success',
            $product_name . ' Order Updated successfully.');
    } elseif ($boats[ 'mfg_status' ] == 'Ordered' && $boats[ 'action' ] == 'save') {
        //return redirect(url('boat-orders/'.$id.'/edit'))->with('success', 'Boat Order Updated successfully.');
        return redirect()->route('product-orders.index')->with('success',
            $product_name . ' Order Updated successfully.');
        //return redirect()->route('boat-orders.index')->with('success', 'Boat Order Updated successfully.');
    } elseif ($boats[ 'mfg_status' ] == 'Ordered (A)' && $boats[ 'action' ] == 'save') {
        return redirect()->route('product-orders.index')->with('success',
            $product_name . ' Order Submitted successfully.');
        //return redirect(url('boat-orders/' . $id . '/edit'))->with('success', 'Boat Order Updated successfully.');
    } elseif ($boats[ 'mfg_status' ] == 'Ordered (A)' && $boats[ 'action' ] == 'stay') {
        return redirect(url('product-orders/' . $id . '/edit'))->with('success',
            $product_name . ' Order Updated successfully.');
        //return redirect()->route('boat-orders.index')->with('success', 'Boat Order Submitted successfully.');
    } elseif ($boats[ 'mfg_status' ] == 'PreProduction' && $boats[ 'action' ] == 'stay') {
        return redirect(url('product-orders/' . $id . '/edit'))->with('success',
            $product_name . ' Order Updated successfully.');
    } elseif ($boats[ 'mfg_status' ] == 'PreProduction' && $boats[ 'action' ] == 'pre') {
        return redirect()->route('product-orders.index')->with('success',
            $product_name . ' Order Submitted successfully.');
    } elseif ($boats[ 'mfg_status' ] == 'PreProduction (C)' && $boats[ 'action' ] == 'preprod') {
        return redirect()->route('product-orders.index')->with('success',
            $product_name . ' Order Submitted successfully.');
    } else {
        return redirect()->route('product-orders.index')->with('success', $product_name . ' Order Saved successfully.');
        //dd($boats);
    }
}


public function updatequote(Request $request, $id)
{
    $userId = Auth::id();


    $boats = $request->all();

    $percentage = DB::table('users')->select('*')->where('id', Auth::id())->first();
    //$per = $percentage->percentage;

    $boatname = $boats[ 'idBoats' ];


    $child_product = DB::table('boat_quote_child_product_trailer_option')
                       ->where('order_id', $id)->get()->first();

    $child_model_options_id = @$child_product->child_model_options_id;

    $userselect = @$boats[ 'userselect' ];

    if ($userselect == "") {

        if (@$boats[ 'mfg_status' ] != "") {

            $mfg_status = @$boats[ 'mfg_status' ];
            $data = [
                'order_id'   => $id,
                'user_id'    => $userId,
                'updated_at' => date('Y-m-d H:i:s'),
                'mfg_status' => $mfg_status,

            ];

        }
        $db = DB::table('boat_quote')->where('order_id', $id)->update($data);

        $name = Auth::user()->name;
        $logmfg = $name . " Updated <b>Boat Quote ID: " . $id . "</b><br />Changed Mfg Status to " . $boats[ 'mfg_status' ];

        $dcid = DB::table('boat_quote')
                  ->where('order_id', $id)
                  ->first()
            ->dc_id;

        \OrderLogActivity::OrderaddToLog($logmfg, $type = 'order', $id, $dcid);

        return redirect()->route('product-orders.quoteindex')
                         ->with('success', 'Quote Saved successfully.');
    }

    if (is_array($userselect) && in_array($child_model_options_id, $userselect)) {

        // DO nothing
    } else {

        $deletechild = DB::table('boat_quote_child_product_trailer_option')->where('order_id', $id)->delete();
    }
    $user = Auth::user();
    // Get existing boat base percentage data (stored as JSON in the database)
    $product_base_percentage = $user->product_base_percentage ?? [];

    $product_base_retail_percentage = $user->product_base_retail_percentage ?? [];
    $product_engine_percentage = $user->product_engine_percentage ?? [];
    $product_engine_retail_percentage = $user->product_engine_retail_percentage ?? [];
    $product_percentage = $user->product_percentage ?? [];

    $product_retail_percentage = $user->product_retail_percentage ?? [];

    $boat_modules = DB::table('boat_modules')
                      ->where('name', 'LIKE', '%' . $boatname . '%')->get()->first();

    $boat_id = $boat_modules->id;
    $per = @$product_percentage[ $boat_id ] ?? 0;
    $retailper = @$product_retail_percentage[ $boat_id ] ?? 0;
    $baseper = @$product_base_percentage[ $boat_id ] ?? 0;
    $retailbaseper = @$product_base_retail_percentage[ $boat_id ] ?? 0;
    $engineper = @$product_engine_percentage[ $boat_id ] ?? 0;
    $retailengineper = @$product_engine_retail_percentage[ $boat_id ] ?? 0;


    if ($userselect == null) {
        abort(403, 'Please Contact System Admin');
    }


    $userselectedordersfromdb = DB::table('boat_quote')
                                  ->where('order_id', $id)
                                  ->first()
        ->data;

    $existingJson = json_decode($userselectedordersfromdb, true);
    $existingOrderId = [];
    foreach ($existingJson as $value) {
        $existingOrderId[] = $value[ 'id' ];
    }
    $boatDiffArray = array_diff($existingOrderId, $boats[ 'userselect' ]);
    $boatDiffValue = array_values($boatDiffArray);
    $boatDiffQuery = DB::table('boat_models_options_specifications')
                       ->whereIn('id', $boatDiffValue)
                       ->get()->toArray();
    $deletedLogs = '';
    foreach ($boatDiffQuery as $boatDiffValue) {
        //$deletedLogs.= $boatDiffValue->description.' is Removed<br>';
        $boatDiffParent = DB::table('boat_models_options')
                            ->select('name')
                            ->where(['id' => $boatDiffValue->model_options_id])
                            ->first();

        foreach ($boatDiffParent as $value) {
            $modelname = str_replace("Manufacturer Options for", "", $value);
            $modelname = str_replace("(Must Select 1)", "", $modelname);
            $modelname = str_replace("(Must Select 1)", "", $modelname);
            $modelname = str_replace("(Select 0 or more)", "", $modelname);
            $modelname = str_replace("(Select 0 or 1)", "", $modelname);
            $modelname = str_replace("(Must Select at least 1)", "", $modelname);
            $deletedLogs .= 'Removed <b>' . $modelname . '</b> with Option Selected: <b>' . $boatDiffValue->description . '</b><br>';
        }
    }

    $model_id = $boats[ 'model_id' ];

    $datanew = [];
    foreach (json_decode($userselectedordersfromdb) as $u) {
        $datanew[] = $u->id;
    }

    // $userselectedordersfromdb = json_decode($userselectedordersfromdb);

    $userselectedordersfromdb = $datanew;

    $newspecs = array_diff($userselect, $userselectedordersfromdb);

    @$fields = implode(",", $boats[ 'userselect' ]);

    $color = DB::select("SELECT s.description FROM `boat_models_options_specifications` s,`boat_models_options` m WHERE (m.name like '%Main Panel%' OR m.name LIKE '%Hull Primary Panel%' OR m.name LIKE '%Railskin Color%')
                                       AND m.model_id = $model_id AND s.id IN ($fields) AND s.model_options_id = m.id");

    $engine = DB::select("SELECT s.description FROM `boat_models_options_specifications` s,`boat_models_options` m WHERE (m.name LIKE '%Engine%')
                                           AND m.model_id = $model_id AND s.id IN($fields) AND s.model_options_id = m.id");

    $col = empty($color[ 0 ]->description) ? 0 : $color[ 0 ]->description;
    $eng = empty($engine[ 0 ]->description) ? 0 : $engine[ 0 ]->description;;

    $selecteduseroptions = [];
    $modelidsdb = [];
    $pricewithdata = [];


    $modelId = $boats[ 'model_id' ];
    $queryForBasePrice = DB::table('boat_models')->select('*')->where('id', $modelId)->first();

    $base_price = $queryForBasePrice->dealer_price;

    $final_base_price = ($baseper / 100) * (float)$base_price;

    $dbaseprice = $base_price + $final_base_price;


    $base_priceretail = $queryForBasePrice->retail_price;

    $final_base_price_retail = ($retailbaseper / 100) * (float)$base_priceretail;

    $retailbaseprice = $base_priceretail + $final_base_price_retail;

    foreach ($userselect as $usersel) {

        $selectedoptions = [];
        $pwithd = [];
        /*$priceDB = DB::table('boat_models_options_specifications')
                     ->select($field_name, 'model_options_id', 'description', 'id')->where('id',
                $usersel)->get()->first();*/

        /* $priceDB = DB::table('boat_models_options_specifications')
                      ->select('*')->where('id',
                 $usersel)->get()->first();*/

        $priceDB = DB::table('boat_models_options_specifications')
                     ->leftJoin('boat_models_options', 'boat_models_options.id', '=',
                         'boat_models_options_specifications.model_options_id')
                     ->select('boat_models_options_specifications.*', 'boat_models_options.name')
                     ->where('boat_models_options_specifications.id', $usersel)->get()->first();

        $pwithd[ 'id' ] = $usersel;

        $pwithd[ 'base_price_dealer' ] = round($dbaseprice, 2);
        $pwithd[ 'base_price_retail' ] = round($retailbaseprice, 2);
        $enginename = $priceDB->name;
        $enchinecheck = strpos($enginename, "Engine");
        if ($enchinecheck == true) {

            $dealerpercent = ($engineper / 100) * (float)$priceDB->dealer_cost;

            $dealerprice = ((float)$priceDB->dealer_cost + $dealerpercent);
            $this->userPrice += $dealerprice;
            $retailpercent = ($retailengineper / 100) * (float)$priceDB->retail_price;

            $retailprice = ((float)$priceDB->retail_price + $retailpercent);

            $pwithd[ 'retail_price' ] = round($retailprice, 2);
            $pwithd[ 'dealer_cost' ] = round($dealerprice, 2);
            $selectedoptions[ 'model_id' ] = $priceDB->model_options_id;
            $selectedoptions[ 'description' ] = $priceDB->description;

            $selecteduseroptions[] = $selectedoptions;

        } else {

            $dealerpercent = ($per / 100) * (float)$priceDB->dealer_cost;

            $dealerprice = ((float)$priceDB->dealer_cost + $dealerpercent);
            $this->userPrice += $dealerprice;
            $retailpercent = ($retailper / 100) * (float)$priceDB->retail_price;

            $retailprice = ((float)$priceDB->retail_price + $retailpercent);

            $pwithd[ 'retail_price' ] = round($retailprice, 2);
            $pwithd[ 'dealer_cost' ] = round($dealerprice, 2);
            $selectedoptions[ 'model_id' ] = $priceDB->model_options_id;
            $selectedoptions[ 'description' ] = $priceDB->description;

            $selecteduseroptions[] = $selectedoptions;
        }
        $pricewithdata[] = $pwithd;
        /*$dealerpercent = ($per / 100) * (float)$priceDB->dealer_cost;

        $dealerprice = ((float)$priceDB->dealer_cost + $dealerpercent);

        $retailpercent = ($retailper / 100) * (float)$priceDB->retail_price;

        $retailprice = ((float)$priceDB->retail_price + $retailpercent);

        $pwithd[ 'retail_price' ] = $retailprice;
        $pwithd[ 'dealer_cost' ] = $dealerprice;
        $pricewithdata[] = $pwithd;
        if ($per >= 0) {

            //echo "test"; die;
            $priceDBpercent = ($per / 100) * (float)$priceDB->dealer_cost;

            $newprice = ((float)$priceDB->dealer_cost + $priceDBpercent);
            $this->userPrice += $newprice;

            if (in_array($usersel, $userselectedordersfromdb)) {

                //Do nothing
                $modelidsdb[] = $priceDB->model_options_id;

            } else {
                $selectedoptions[ 'model_id' ] = $priceDB->model_options_id;
                $selectedoptions[ 'description' ] = $priceDB->description;
                $selectedoptions[ 'spec_id' ] = $priceDB->id;

                $selecteduseroptions[] = $selectedoptions;
            }
        }*/
    }

    $groupselected = array();

    foreach ($selecteduseroptions as $value) {
        $groupselected[ $value[ 'model_id' ] ][] = $value;
    }
//print_r($groupselected); die;
    $modelId = $boats[ 'model_id' ];
    /*$queryForBasePrice = DB::table('boat_models')->select($baseFieldName)->where('id', $modelId)->first();

    $base_price = $queryForBasePrice->$baseFieldName;

    $final_base_price = ($per / 100) * $base_price;*/

    $final = (float)($this->userPrice + $base_price + $final_base_price);


    $addedspecs = '';
    $changedorderspec = '';
    foreach ($groupselected as $gselect) {

        $modelsnameoption = DB::table('boat_models_options')->select('name')->where('id',
            $gselect[ 0 ][ 'model_id' ])->first();
        $modelname = str_replace("Manufacturer Options for", "", $modelsnameoption->name);
        $modelname = str_replace("(Must Select 1)", "", $modelname);
        $modelname = str_replace("(Must Select 1)", "", $modelname);
        $modelname = str_replace("(Select 0 or more)", "", $modelname);
        $modelname = str_replace("(Select 0 or 1)", "", $modelname);
        $modelname = str_replace("(Must Select at least 1)", "", $modelname);


        foreach ($gselect as $gs) {

            if (in_array($gs[ 'model_id' ], $modelidsdb)) {

                $changedorderspec .= " Modified <b>$modelname</b> To ";
                $changedorderspec .= $gs[ 'description' ] . ", <br />";

            } else {
                $addedspecs .= " Added <b>$modelname</b> with Option Selected: ";
                $addedspecs .= '<b>' . $gs[ 'description' ] . ", </b><br />";
            }
        }

        $addedspecs .= "";
    }
    $name = Auth::user()->name;
    //$uid = $boats[ 'unique_id' ];
    //$po = $boats[ 'po' ];
    $log = $name . " Updated  <b>Boat Quote ID: " . $id . "</b><br />
                $addedspecs $changedorderspec";

    $dcid = DB::table('boat_quote')
              ->where('order_id', $id)
              ->first();
    $oldStatus = $dcid->status;

    $mfg_status = '';
    if ($request->mfg_status == null) {
        $boats[ 'action' ] = 'pre';
        $boats[ 'mfg_status' ] = 'PreProduction';
    }
    if ($request->mfg_status == 'PreProduction (C)') {
        $boats[ 'mfg_status' ] = 'PreProduction (C)';
        $boats[ 'action' ] = 'preprod';
    }

    $newStatus = '';
    $finalStatus = '';
    if ($boats[ 'action' ] == 'later' or $boats[ 'action' ] == 'draft_stay') {
        $newStatus = "Drafted";
        $status = 0;
    }


    if ($boats[ 'action' ] == 'save' && @$boats[ 'mfg_status' ] != "") {

        $mfg_status = @$boats[ 'mfg_status' ];
        $status = 1;
    }

    $data = [
        'order_id'     => $id,
        'user_id'      => $userId,
        'unique_id'    => @$boats[ 'unique_id' ],
        'po'           => @$boats[ 'po' ],
        //  'data'         => json_encode($boats[ 'userselect' ]),
        'data'         => json_encode($pricewithdata),
        'total_amount' => $final,
        'color'        => $col,
        'engine'       => $eng,
        'updated_at'   => date('Y-m-d H:i:s'),
        'status'       => $status,
        // 'unique_id'    => $boats[ 'unique_id' ],
        //'po'           => $boats[ 'po' ],
        //'mfg_status'   => $newStatus,
    ];

    $uid = @$boats[ 'unique_id' ];
    $po = @$boats[ 'po' ];
    $newUID = $dcid->unique_id;
    $newPo = $dcid->po;

    $uid = '';
    $po = '';

    //$log .= "Updated $uid to $newUID";
    //$log .= "<br>Updated $po to $newPo";

    if (@$dcid->unique_id !== @$boats[ 'unique_id' ]) {
        $log .= '<b>Updated Unique ID From</b> ' . $dcid->unique_id . ' <b>To ' . @$boats[ 'unique_id' ] . '</b>';

    }
    if (@$dcid->po !== @$boats[ 'po' ]) {
        $log .= '<br><b>Updated PO# From</b> ' . $dcid->po . ' <b>To ' . @$boats[ 'po' ] . '</b>';
    }

    $log .= "$deletedLogs";
    \OrderLogActivity::OrderaddToLog($log, $type = 'order', $id, $dcid->dc_id);
    NotificationMessageCenter::adminNotification(Auth::id(), $id, 'boat', $log, '#home');
    //return $data;

    //Email to admin when Pre-Production
    //$mfg = $data[ 'mfg_status' ];


    $db = DB::table('boat_quote')->where('order_id', $id)->update($data);


    $invoice = [
        'user_id'    => Auth::id(),
        'amount'     => $final,
        'updated_at' => date('Y-m-d H:i:s'),
    ];

    $dbInvoice = DB::table('quote_invoices')->where('order_id', $db)->update($invoice);
    $product_name = $this->getproductname();
    if ($boats[ 'action' ] == 'later') {
        return redirect('product-orders/' . $id . '/editquote')->with('success',
            $product_name . ' Quote Saved successfully.');
    } elseif ($boats[ 'action' ] == 'draft_stay') {
        return redirect()->route('product-order.quoteindex')->with('success',
            $product_name . ' Quote Submitted successfully.');
    }

}

/**
 * Remove the specified resource from storage.
 *
 * @param int $id
 * @return \Illuminate\Http\RedirectResponse
 */
public function destroy($id)
{

    $name = Auth::user()->name;
    $log = $name . " Deleted <b>Boat Order ID: " . $id . '</b>';

    $dcid = DB::table('boat_order')
              ->where('order_id', $id)
              ->first()
        ->dc_id;
    \OrderLogActivity::OrderaddToLog($log, $type = 'order', $id, $dcid);

    DB::update('update boat_order set delete_status=?,updated_at=? where order_id = ?',
        [
            1,
            Carbon::now(),
            $id
        ]);

    /*$delOrder = DB::table('boat_order')->where('order_id', ' = ', $id)->delete();
    $delInvoice = DB::table('invoices')->where('order_id', $id)->delete();*/

    $product_name = $this->getproductname();

    return redirect()->route('product-orders . index')
                     ->with('success', $product_name . ' order is successfully deleted . ');
}

/**
 * @param Request $request
 */
public function fetchModelsOptions(Request $request)
{
    $input = $request->all();

    $modelId = $input[ 'model_id' ];

    $dealer_id = @$input[ 'dealer_id' ];


    if($dealer_id != "") {
        $user = User::find($dealer_id);
    }else
    {
        $user = Auth::user();
    }
    if ($user->hasPermissionTo('retail-price')) {

        $field_name = "retail_price";


    } elseif ($user->hasPermissionTo('dealer-price')) {

        $field_name = "dealer_cost";


    }


    //$modelOption = DB::select("select m.id, m.name,s.description,s.take_percent,s.retail_price,s.part_number from boat_models_options m,boat_models_options_specifications s
    //                              WHERE m.id = s.model_options_id and m.model_id = $modelId order by m.ordering asc");


    $finalarray = array();
    $modelOption = DB::select("select id, name from boat_models_options WHERE model_id = $modelId AND view = 1 order by ordering asc");

    $modelOption = json_decode(json_encode($modelOption), true);

    $newmodelOptions = [];
    foreach ($modelOption as $modelOptionspec) {
        $imagescount = DB::table('boat_model_options_images')->where('option_id', '=',
            $modelOptionspec[ 'id' ])->where('is_child', '=', 'N')->count();
        $modelOptionspec[ 'imagescount' ] = $imagescount;
        $newmodelOptions[] = $modelOptionspec;
    }
    $modelOption = $newmodelOptions;
    $i = 0;
    foreach ($modelOption as $moption) {

        $model_options_id = $moption[ 'id' ];
        $modelOptionspecs = "";
        $modelOptionspecs = DB::select("select id,description,take_percent,dealer_cost as dealer_price,retail_price,part_number,solid_color from boat_models_options_specifications
            WHERE model_options_id = $model_options_id AND view = 1 order by ordering asc");
        $modelOptionspecs = json_decode(json_encode($modelOptionspecs), true);

        $newmodelOptionspecs = [];
        foreach ($modelOptionspecs as $modelOptionspec) {
            $imagescount = DB::table('boat_options_images')->where('option_id', '=',
                $modelOptionspec[ 'id' ])->where('is_child', '=', 'N')->count();
            $modelOptionspec[ 'imagescount' ] = $imagescount;
            $newmodelOptionspecs[] = $modelOptionspec;
        }


        //$finalarray[ 'modeloption' ] = $moption->name;
        //$finalarray[ 'modeloption'] = $modelOptionspecs;

        // $mergearray = array_merge($modelOption[ $i ], $modelOptionspecs);


        $finalarray[ $i ] = $modelOption[ $i ];
        $finalarray[ $i ][ 'specs' ] = $newmodelOptionspecs;

        $i++;
    }
    //  echo ' < pre>';
    /*print_r($finalarray); die;*/
    //  echo ' </pre > ';
    //dd($finalarray);


    $boatname = DB::table('boat_modules')
                  ->where('id', $input[ 'boat_id' ])
                  ->first()
        ->name;

    $loggedId = Auth::user();
    // $per = $loggedId[ 'percentage' ];
    // Get existing boat base percentage data (stored as JSON in the database)
    $product_base_percentage = $user->product_base_percentage ?? [];

    $product_base_retail_percentage = $user->product_base_retail_percentage ?? [];
    $product_engine_percentage = $user->product_engine_percentage ?? [];
    $product_engine_retail_percentage = $user->product_engine_retail_percentage ?? [];
    $product_percentage = $user->product_percentage ?? [];

    $product_retail_percentage = $user->product_retail_percentage ?? [];

    /*$boat_modules = DB::table('boat_modules')
                      ->where('name', 'LIKE', '%' . $boatname . '%')->get()->first();*/

    $boat_id = $input[ 'boat_id' ];
    $per = @$product_percentage[ $boat_id ] ?? 0;
    $retailper = @$product_retail_percentage[ $boat_id ] ?? 0;
    $baseper = @$product_base_percentage[ $boat_id ] ?? 0;
    $retailbaseper = @$product_base_retail_percentage[ $boat_id ] ?? 0;
    $engineper = @$product_engine_percentage[ $boat_id ] ?? 0;
    $retailengineper = @$product_engine_retail_percentage[ $boat_id ] ?? 0;

    $data[ 'models_specs' ] = $finalarray;
    $data[ 'per' ] = $per;
    $data[ 'retailper' ] = $retailper;
    $data[ 'baseper' ] = $baseper;
    $data[ 'retailbaseper' ] = $retailbaseper;
    $data[ 'engineper' ] = $engineper;
    $data[ 'retailengineper' ] = $retailengineper;

    return $data;
}

/**
 * Insert to DB
 *
 * @param Request $request
 * @return array
 */
public function fetchModelsInsert(Request $request)
{
    $input = $request->all();



    $dealer_id = @$input[ 'dealer_id' ];


    if($dealer_id != "") {
        $user = User::find($dealer_id);
        $userId = $dealer_id;
    }else
    {
        $user = Auth::user();
        $userId = Auth::id();
    }

    $model_id = $input[ 'model_id' ];
    $fields = implode(",", $input[ 'data' ]);

    $color = DB::select("SELECT s.description FROM `boat_models_options_specifications` s,`boat_models_options` m WHERE (m.name like '%Main Panel%' OR m.name LIKE '%Hull Primary Panel%' OR m.name LIKE '%Railskin Color%')
                                       AND m.model_id = $model_id AND s.id IN ($fields) AND s.model_options_id = m.id");

    $engine = DB::select("SELECT s.description FROM `boat_models_options_specifications` s,`boat_models_options` m WHERE (m.name LIKE '%Engine%')
                                           AND m.model_id = $model_id AND s.id IN($fields) AND s.model_options_id = m.id");

    $col = empty($color[ 0 ]->description) ? 0 : $color[ 0 ]->description;
    $eng = empty($engine[ 0 ]->description) ? 0 : $engine[ 0 ]->description;;

    $boatname = $input[ 'idBoats' ];
    $boat_id = $input[ 'boat_id' ];

    // $user = Auth::user();
    // Get existing boat base percentage data (stored as JSON in the database)
    $product_base_percentage = $user->product_base_percentage ?? [];

    $product_base_retail_percentage = $user->product_base_retail_percentage ?? [];
    $product_engine_percentage = $user->product_engine_percentage ?? [];
    $product_engine_retail_percentage = $user->product_engine_retail_percentage ?? [];
    $product_percentage = $user->product_percentage ?? [];

    $product_retail_percentage = $user->product_retail_percentage ?? [];


    $per = @$product_percentage[ $boat_id ] ?? 0;
    $retailper = @$product_retail_percentage[ $boat_id ] ?? 0;
    $baseper = @$product_base_percentage[ $boat_id ] ?? 0;
    $retailbaseper = @$product_base_retail_percentage[ $boat_id ] ?? 0;
    $engineper = @$product_engine_percentage[ $boat_id ] ?? 0;
    $retailengineper = @$product_engine_retail_percentage[ $boat_id ] ?? 0;


    $modelId = $input[ 'model_id' ];
    $queryForBasePrice = DB::table('boat_models')->select('*')->where('id', $modelId)->first();

    $base_price = $queryForBasePrice->dealer_price;

    $final_base_price = ($baseper / 100) * $base_price;

    $dealerbaseprice = $final_base_price + $base_price;

    $base_priceretail = $queryForBasePrice->retail_price;

    $final_base_price_retail = ($retailbaseper / 100) * $base_priceretail;

    $reatailbaseprice = $final_base_price_retail + $base_priceretail;

    $userselect = $input[ 'data' ];
    $selecteduseroptions = [];
    $pricewithdata = [];
    foreach ($userselect as $usersel) {

        $selectedoptions = [];
        $pwithd = [];
        /*$priceDB = DB::table('boat_models_options_specifications')
                     ->select($field_name, 'model_options_id', 'description')->where('id',
                $usersel)->get()->first();*/

        $priceDB = DB::table('boat_models_options_specifications')
                     ->leftJoin('boat_models_options', 'boat_models_options.id', '=',
                         'boat_models_options_specifications.model_options_id')
                     ->select('boat_models_options_specifications.*', 'boat_models_options.name')
                     ->where('boat_models_options_specifications.id', $usersel)->get()->first();

        $pwithd[ 'id' ] = $usersel;
        $pwithd[ 'base_price_dealer' ] = round($dealerbaseprice, 2);
        $pwithd[ 'base_price_retail' ] = round($reatailbaseprice, 2);

        $enginename = $priceDB->name;
        $enchinecheck = strpos($enginename, "Engine");
        if ($enchinecheck == true) {

            $dealerpercent = ($engineper / 100) * (float)$priceDB->dealer_cost;

            $dealerprice = ((float)$priceDB->dealer_cost + $dealerpercent);
            $this->userPrice += $dealerprice;
            $retailpercent = ($retailengineper / 100) * (float)$priceDB->retail_price;

            $retailprice = ((float)$priceDB->retail_price + $retailpercent);

            $pwithd[ 'retail_price' ] = round($retailprice, 2);
            $pwithd[ 'dealer_cost' ] = round($dealerprice, 2);
            $selectedoptions[ 'model_id' ] = $priceDB->model_options_id;
            $selectedoptions[ 'description' ] = $priceDB->description;

            $selecteduseroptions[] = $selectedoptions;

        } else {

            $dealerpercent = ($per / 100) * (float)$priceDB->dealer_cost;

            $dealerprice = ((float)$priceDB->dealer_cost + $dealerpercent);
            $this->userPrice += $dealerprice;
            $retailpercent = ($retailper / 100) * (float)$priceDB->retail_price;

            $retailprice = ((float)$priceDB->retail_price + $retailpercent);

            $pwithd[ 'retail_price' ] = round($retailprice, 2);
            $pwithd[ 'dealer_cost' ] = round($dealerprice, 2);
            $selectedoptions[ 'model_id' ] = $priceDB->model_options_id;
            $selectedoptions[ 'description' ] = $priceDB->description;

            $selecteduseroptions[] = $selectedoptions;
        }


        /*if ($per >= 0) {

            $priceDBpercent = ($per / 100) * (float)$priceDB->dealer_cost;

            $newprice = ((float)$priceDB->dealer_cost + $priceDBpercent);
            $this->userPrice += $newprice;


        }*/
        $pricewithdata[] = $pwithd;
    }

    $groupselected = array();

    foreach ($selecteduseroptions as $value) {
        $groupselected[ $value[ 'model_id' ] ][] = $value;
    }


    $final = (float)($this->userPrice + $base_price + $final_base_price);


    if ($input[ 'status' ] == 0) {
        $mfg_status = "Drafted";
        $status = 0;
    }
    if ($input[ 'status' ] == 1) {
        $mfg_status = "Ordered";
        $status = 1;
    }

    $data = [
        'mfg_status'   => $mfg_status,
        'mfg'          => $input[ 'idBoats' ],
        'year'         => $input[ 'idYears' ],
        'model'        => $input[ 'modalName' ],
        'model_id'     => $input[ 'model_id' ],
        'color'        => $col,
        'engine'       => $eng,
        'user_id'      => $userId,
        //  'data'         => json_encode($input[ 'data' ]),
        'data'         => json_encode($pricewithdata),
        'status'       => $input[ 'status' ],
        'total_amount' => $final,
        'unique_id'    => $request->uid,
        'po'           => $request->po,
        'ordered_by'   => date('Y-m-d H:i:s'),
        'created_at'   => date('Y-m-d H:i:s'),
        'updated_at'   => date('Y-m-d H:i:s'),
    ];

    //return $data;
    $db = DB::table('boat_order')->insertGetId($data);

    $invoice = [
        'order_id'   => $db,
        'user_id'    => Auth::id(),
        'amount'     => $final,
        'due_at'     => date('Y-m-d H:i:s'),
        'paid_at'    => date('Y-m-d H:i:s'),
        'created_at' => date('Y-m-d H:i:s'),
        'updated_at' => date('Y-m-d H:i:s'),
    ];

    $dbInvoice = DB::table('invoices')->insertGetId($invoice);

    $dbInvoiceAgain = DB::table('boat_order')->where('order_id', $db)->update(['invoice' => $dbInvoice]);

    $addedspecs = '';
    foreach ($groupselected as $gselect) {

        $modelsnameoption = DB::table('boat_models_options')->select('name')->where('id',
            $gselect[ 0 ][ 'model_id' ])->first();
        $modelname = str_replace("Manufacturer Options for", "", $modelsnameoption->name);
        $modelname = str_replace("(Must Select 1)", "", $modelname);
        $modelname = str_replace("(Must Select 1)", "", $modelname);
        $modelname = str_replace("(Select 0 or more)", "", $modelname);
        $modelname = str_replace("(Select 0 or 1)", "", $modelname);
        $modelname = str_replace("(Must Select at least 1)", "", $modelname);
        $addedspecs .= " <b>$modelname</b> with Option Selected: ";
        foreach ($gselect as $gs) {

            $addedspecs .= $gs[ 'description' ] . ",";
        }

        $addedspecs .= "<br /></br>";
    }
    $name = Auth::user()->name;
    $log = $name . " Created New Order <b>Boat Order ID: " . $db . "</b><br /><b> Brand Name: " . $input[ 'idBoats' ] . " <br />Year: " . $input[ 'idYears' ] .
        " <br />Model Name: " . $input[ 'modalName' ] . " <br />Status: Drafted</b><br /><br />
            $addedspecs <b>Unique ID: </b>" . $request->uid . " <b><br>PO#: </b>" . $request->po . "";

    $dcid = DB::table('boat_order')
              ->where('order_id', $db)
              ->first()
        ->dc_id;
    \OrderLogActivity::OrderaddToLog($log, $type = 'order', $db, $dcid);

    if($dealer_id == "") {
        NotificationMessageCenter::adminNotification(Auth::id(), $db, 'boat', $log);
        //Send email
        $queryForEmail = DB::table('boat_order')->select('order_id', 'mfg', 'year', 'model', 'status')
                           ->where('order_id', $db)->first();

        $edit_preferences = DB::table('email_preferences_admin')->select('email')
                              ->where(['type' => 'boat',])->get()->toArray();
        $email = [];
        foreach ($edit_preferences as $value) {
            $email[] = trim($value->email);
        }
        if ($queryForEmail->status == 1) {
            $send = [
                'email'    => $email,
                'order_id' => $db,
                'subject'  => env('APP_NAME') . " - New Boat Order Notification",
                'content'  => [
                    'user_name' => $user->name,
                    'brand'     => $queryForEmail->mfg,
                    'year'      => $queryForEmail->year,
                    'model'     => $queryForEmail->model,
                ],
            ];

            try {
                EmailTemplatesController::sendEmail($send, "create_boat_order", "admin");
            } catch (\Exception $e) {
            }

            /*Mail::send('mail.boat_order_create', $send, function ($message) use ($send) {
                $message->to($send[ 'email' ])->subject($send[ 'subject' ]);
            });*/
        }
    }
    $product_name = $this->getproductname();
    if ($request->status == 0) {
        $check = \request()->session()->flash('success', $product_name . ' Order Saved successfully.');
    } elseif ($request->status == 1) {
        $check = \request()->session()->flash('success', $product_name . ' Order Created successfully.');
    }

    if ($dealer_id)
    {
        return response()->json('admindashboard');
    }else {
        return response()->json('product-orders');
    }
    /*return redirect()->route('boat-orders . index')
                     ->with('success', 'Boat order is successfully deleted . ');*/
}


public function fetchModelsInsertQuote(Request $request)
{
    $input = $request->all();

    $dealer_id = @$input[ 'dealer_id' ];


    if($dealer_id != "") {
        $user = User::find($dealer_id);
        $userId = $dealer_id;
    }else
    {
        $user = Auth::user();
        $userId = Auth::id();
    }
    $model_id = $input[ 'model_id' ];
    $fields = implode(",", $input[ 'data' ]);

    $color = DB::select("SELECT s.description FROM `boat_models_options_specifications` s,`boat_models_options` m WHERE (m.name like '%Main Panel%' OR m.name LIKE '%Hull Primary Panel%' OR m.name LIKE '%Railskin Color%')
                                       AND m.model_id = $model_id AND s.id IN ($fields) AND s.model_options_id = m.id");

    $engine = DB::select("SELECT s.description FROM `boat_models_options_specifications` s,`boat_models_options` m WHERE (m.name LIKE '%Engine%')
                                           AND m.model_id = $model_id AND s.id IN($fields) AND s.model_options_id = m.id");

    $col = empty($color[ 0 ]->description) ? 0 : $color[ 0 ]->description;
    $eng = empty($engine[ 0 ]->description) ? 0 : $engine[ 0 ]->description;;

    $percentage = DB::table('users')->select('*')->where('id', Auth::id())->first();


    $boatname = $input[ 'idBoats' ];
    //  $user = Auth::user();
    // Get existing boat base percentage data (stored as JSON in the database)
    $product_base_percentage = $user->product_base_percentage ?? [];

    $product_base_retail_percentage = $user->product_base_retail_percentage ?? [];
    $product_engine_percentage = $user->product_engine_percentage ?? [];
    $product_engine_retail_percentage = $user->product_engine_retail_percentage ?? [];
    $product_percentage = $user->product_percentage ?? [];

    $product_retail_percentage = $user->product_retail_percentage ?? [];

    $boat_modules = DB::table('boat_modules')
                      ->where('name', 'LIKE', '%' . $boatname . '%')->get()->first();

    $boat_id = $boat_modules->id;
    $per = @$product_percentage[ $boat_id ] ?? 0;
    $retailper = @$product_retail_percentage[ $boat_id ] ?? 0;
    $baseper = @$product_base_percentage[ $boat_id ] ?? 0;
    $retailbaseper = @$product_base_retail_percentage[ $boat_id ] ?? 0;
    $engineper = @$product_engine_percentage[ $boat_id ] ?? 0;
    $retailengineper = @$product_engine_retail_percentage[ $boat_id ] ?? 0;


    $user = Auth::user();

    if ($user->hasPermissionTo('retail-price')) {

        $field_name = "retail_price";
        $baseFieldName = 'retail_price';
    } elseif ($user->hasPermissionTo('dealer-price')) {
        $field_name = "dealer_cost";
        $baseFieldName = 'dealer_price';
    }


    $modelId = $input[ 'model_id' ];
    $queryForBasePrice = DB::table('boat_models')->select('*')->where('id', $modelId)->first();

    $base_price = $queryForBasePrice->dealer_price;

    $final_base_price = ($baseper / 100) * $base_price;

    $dealerbaseprice = $final_base_price + $base_price;

    $base_priceretail = $queryForBasePrice->retail_price;

    $final_base_price_retail = ($retailbaseper / 100) * $base_priceretail;

    $reatailbaseprice = $final_base_price_retail + $base_priceretail;

    $userselect = $input[ 'data' ];
    $selecteduseroptions = [];
    $pricewithdata = [];
    foreach ($userselect as $usersel) {

        $selectedoptions = [];
        $pwithd = [];
        /*$priceDB = DB::table('boat_models_options_specifications')
                     ->select($field_name, 'model_options_id', 'description')->where('id',
                $usersel)->get()->first();*/

        $priceDB = DB::table('boat_models_options_specifications')
                     ->leftJoin('boat_models_options', 'boat_models_options.id', '=',
                         'boat_models_options_specifications.model_options_id')
                     ->select('boat_models_options_specifications.*', 'boat_models_options.name')
                     ->where('boat_models_options_specifications.id', $usersel)->get()->first();

        $pwithd[ 'id' ] = $usersel;
        $pwithd[ 'base_price_dealer' ] = round($dealerbaseprice, 2);
        $pwithd[ 'base_price_retail' ] = round($reatailbaseprice, 2);

        $enginename = $priceDB->name;
        $enchinecheck = strpos($enginename, "Engine");
        if ($enchinecheck == true) {

            $dealerpercent = ($engineper / 100) * (float)$priceDB->dealer_cost;

            $dealerprice = ((float)$priceDB->dealer_cost + $dealerpercent);
            $this->userPrice += $dealerprice;
            $retailpercent = ($retailengineper / 100) * (float)$priceDB->retail_price;

            $retailprice = ((float)$priceDB->retail_price + $retailpercent);

            $pwithd[ 'retail_price' ] = round($retailprice, 2);
            $pwithd[ 'dealer_cost' ] = round($dealerprice, 2);
            $selectedoptions[ 'model_id' ] = $priceDB->model_options_id;
            $selectedoptions[ 'description' ] = $priceDB->description;

            $selecteduseroptions[] = $selectedoptions;

        } else {

            $dealerpercent = ($per / 100) * (float)$priceDB->dealer_cost;

            $dealerprice = ((float)$priceDB->dealer_cost + $dealerpercent);
            $this->userPrice += $dealerprice;
            $retailpercent = ($retailper / 100) * (float)$priceDB->retail_price;

            $retailprice = ((float)$priceDB->retail_price + $retailpercent);

            $pwithd[ 'retail_price' ] = round($retailprice, 2);
            $pwithd[ 'dealer_cost' ] = round($dealerprice, 2);
            $selectedoptions[ 'model_id' ] = $priceDB->model_options_id;
            $selectedoptions[ 'description' ] = $priceDB->description;

            $selecteduseroptions[] = $selectedoptions;
        }


        /*if ($per >= 0) {

            $priceDBpercent = ($per / 100) * (float)$priceDB->dealer_cost;

            $newprice = ((float)$priceDB->dealer_cost + $priceDBpercent);
            $this->userPrice += $newprice;


        }*/
        $pricewithdata[] = $pwithd;
    }

    $groupselected = array();

    foreach ($selecteduseroptions as $value) {
        $groupselected[ $value[ 'model_id' ] ][] = $value;
    }


    $final = (float)($this->userPrice + $base_price + $final_base_price);


    if ($input[ 'status' ] == 0) {
        $mfg_status = "Quote";
        $status = 0;
    }
    if ($input[ 'status' ] == 1) {
        $mfg_status = "Ordered";
        $status = 1;
    }

    $data = [
        'mfg_status'   => $mfg_status,
        'mfg'          => $input[ 'idBoats' ],
        'year'         => $input[ 'idYears' ],
        'model'        => $input[ 'modalName' ],
        'model_id'     => $input[ 'model_id' ],
        'color'        => $col,
        'engine'       => $eng,
        'user_id'      => $userId,
        //  'data'         => json_encode($input[ 'data' ]),
        'data'         => json_encode($pricewithdata),
        'status'       => $input[ 'status' ],
        'total_amount' => $final,
        'unique_id'    => $request->uid,
        'po'           => $request->po,
        'ordered_by'   => date('Y-m-d H:i:s'),
        'created_at'   => date('Y-m-d H:i:s'),
        'updated_at'   => date('Y-m-d H:i:s'),
    ];

    //return $data;
    $db = DB::table('boat_quote')->insertGetId($data);

    $invoice = [
        'order_id'   => $db,
        'user_id'    => Auth::id(),
        'amount'     => $final,
        'due_at'     => date('Y-m-d H:i:s'),
        'paid_at'    => date('Y-m-d H:i:s'),
        'created_at' => date('Y-m-d H:i:s'),
        'updated_at' => date('Y-m-d H:i:s'),
    ];

    $dbInvoice = DB::table('quote_invoices')->insertGetId($invoice);

    $dbInvoiceAgain = DB::table('boat_quote')->where('order_id', $db)->update(['invoice' => $dbInvoice]);

    $addedspecs = '';
    foreach ($groupselected as $gselect) {

        $modelsnameoption = DB::table('boat_models_options')->select('name')->where('id',
            $gselect[ 0 ][ 'model_id' ])->first();
        $modelname = str_replace("Manufacturer Options for", "", $modelsnameoption->name);
        $modelname = str_replace("(Must Select 1)", "", $modelname);
        $modelname = str_replace("(Must Select 1)", "", $modelname);
        $modelname = str_replace("(Select 0 or more)", "", $modelname);
        $modelname = str_replace("(Select 0 or 1)", "", $modelname);
        $modelname = str_replace("(Must Select at least 1)", "", $modelname);
        $addedspecs .= " <b>$modelname</b> with Option Selected: ";
        foreach ($gselect as $gs) {

            $addedspecs .= $gs[ 'description' ] . ",";
        }

        $addedspecs .= "<br /></br>";
    }
    $name = Auth::user()->name;
    $log = $name . " Created New Order <b>Boat Quote ID: " . $db . "</b><br /><b> Brand Name: " . $input[ 'idBoats' ] . " <br />Year: " . $input[ 'idYears' ] .
        " <br />Model Name: " . $input[ 'modalName' ] . " <br />Status: Drafted</b><br /><br />
            $addedspecs <b>Unique ID: </b>" . $request->uid . " <b><br>PO#: </b>" . $request->po . "";

    $dcid = DB::table('boat_quote')
              ->where('order_id', $db)
              ->first()
        ->dc_id;
    \OrderLogActivity::OrderaddToLog($log, $type = 'order', $db, $dcid);

    if($dealer_id == "") {
        NotificationMessageCenter::adminNotification(Auth::id(), $db, 'boat', $log);
    }
    $product_name = $this->getproductname();
    $check = \request()->session()->flash('success', $product_name .' Quote Created successfully.');


    // return response()->json('product-orders/quoteindex');
    if ($dealer_id)
    {
        return response()->json('admindashboard/quoteindex');
    }else {
        return response()->json('product-orders/quoteindex');
    }
    /*return redirect()->route('boat-orders . index')
                     ->with('success', 'Boat order is successfully deleted . ');*/
}

public function fetchModelsDelete(Request $request)
{

}

/**
 * Edit DB
 *
 * @param Request $request
 * @return string
 */
public function fetchModelsEdit(Request $request)
{
    return 'Edit';
}

/**
 * Cancel request
 *
 * @param Request $request
 * @return string
 */
public function fetchModelsCancel(Request $request)
{
    return 'Cancel';
}

/**
 *  Print view the Boat info
 *
 * @param Request $request
 * @param         $id
 * @return view
 */
public function print(Request $request, $id)
{

    $parentusercheck = User::find(Auth::id());

    if ($parentusercheck->parent_company == 0) {
        $parentid = Auth::id();
    } else {
        $parentid = $parentusercheck->parent_company;
    }

    $userids = DB::table('users')
                 ->where('parent_company', $parentid)->pluck('id')->toArray();

    array_push($userids, $parentid);
    $checker = DB::table('boat_order')->select('order_id', 'user_id')
                 ->where('order_id', $id)
                 ->whereIn('user_id', $userids)
                 ->where('delete_status', 0)
                 ->first();

    if ($checker == null) {
        abort(403);
    }

    $order = DB::table('boat_order')
               ->select('boat_order.*')
               ->where('order_id', $id)
               ->first();

    $schedule = DB::table('boat_order_schedule')
                  ->select('boat_order_schedule.*')
                  ->where('order_id', $id)
                  ->first();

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

    $percentage = DB::table('users')->select('*')->where('id', Auth::id())->first();


    $user = Auth::user();
    // Get existing boat base percentage data (stored as JSON in the database)
    $product_base_percentage = $user->product_base_percentage ?? [];

    $product_base_retail_percentage = $user->product_base_retail_percentage ?? [];
    $product_engine_percentage = $user->product_engine_percentage ?? [];
    $product_engine_retail_percentage = $user->product_engine_retail_percentage ?? [];
    $product_percentage = $user->product_percentage ?? [];

    $product_retail_percentage = $user->product_retail_percentage ?? [];

    $boat_modules = DB::table('boat_modules')
                      ->where('name', 'LIKE', '%' . $boatname . '%')->get()->first();

    $boat_id = $boat_modules->id;
    $per = @$product_percentage[ $boat_id ] ?? 0;
    $retailpercent = @$product_retail_percentage[ $boat_id ] ?? 0;
    $baseper = @$product_base_percentage[ $boat_id ] ?? 0;
    $retailbaseper = @$product_base_retail_percentage[ $boat_id ] ?? 0;
    $engineper = @$product_engine_percentage[ $boat_id ] ?? 0;
    $retailengineper = @$product_engine_retail_percentage[ $boat_id ] ?? 0;
    $total_final_retail_price = 0;
    $art = [];
    $uselects = json_decode($order->data);
    foreach ($result as $value) {

        $priceDBpercent = ($per / 100) * (float)$value[ 'dealer_cost' ];
        $price = (float)$value[ 'dealer_cost' ] + $priceDBpercent;

        $retailDBpercent = ($retailpercent / 100) * (float)$value[ 'retail_price' ];

        $retailprice = (float)$value[ 'retail_price' ] + $retailDBpercent;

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
            'retail_price'    => $retailprice,
            'oldretail_price' => $retailPercentold,
            //'retail_price' => $value[ 'retail_price' ],
            'part_number'     => $value[ 'part_number' ],
            //  'dealer_cost'  => $value[ 'dealer_cost' ],
            'oldprice'        => $dealerPercentold,
            'price'           => $price,
            'id'              => $value[ 'id' ],
        ];
    }

    $childproduct = DB::table('boat_order_child_product_trailer_option')
                      ->select('*')
                      ->where('order_id', $order->order_id)
                      ->first();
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
                                ->whereIn('boat_child_models_options_specifications.id', $childtrailersselecteds)
                                ->orderBy('boat_child_models_options.ordering', 'ASC')
                                ->orderBy('boat_child_models_options_specifications.ordering', 'ASC')
                                ->get();

        $boattrailers = json_decode($getBoattrailerInfo, true);

        $boatarts = [];
        $uselects = json_decode($childproduct->data);
        foreach ($boattrailers as $value) {

            $priceDBpercent = ($per / 100) * (float)$value[ 'dealer_cost' ];
            $price = (float)$value[ 'dealer_cost' ] + $priceDBpercent;

            $retailDBpercent = ($retailpercent / 100) * (float)$value[ 'retail_price' ];

            $retailprice = (float)$value[ 'retail_price' ] + $retailDBpercent;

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
                'retail_price'    => $retailprice,
                'oldretail_price' => $retailPercentold,
                //'retail_price' => $value[ 'retail_price' ],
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

            $priceDBpercent = ($per / 100) * (float)$priceDB->dealer_cost;

            $newprice = (float)($priceDB->dealer_cost + $priceDBpercent);

        }
        if ($retailpercent >= 0) {

            $retailDBpercent = ($retailpercent / 100) * (float)$priceDB->retail_price;

            $newretailprice = (float)$priceDB->retail_price + $retailDBpercent;


        }

        $childtrailersselecteds = json_decode($childproduct->data);

        $basedealerchildprice = $childtrailersselecteds[ 0 ]->base_price_dealer;
        $baseretailchildprice = $childtrailersselecteds[ 0 ]->base_price_retail;

        $totalamount = $order->total_amount - $basedealerchildprice;
        //   $total_amount = $totalamount + $childproduct->total_amount;
        $order->total_amount = $totalamount + $childproduct->total_amount;


        //    $totalamount = $order->total_amount - $newprice;
        //   $order->total_amount = $totalamount + $childproduct->total_amount;


    }

    //

    $base = json_decode($order->data);

    $basedealerprice = $base[ 0 ]->base_price_dealer;
    $baseretailprice = $base[ 0 ]->base_price_retail;
    $total_final_retail_price = $total_final_retail_price + $baseretailprice;

    $user_id = $order->user_id;
    $invoice_id = $order->invoice;
    $invoice = DB::table('invoices')
                 ->select('*')
                 ->where('id', $invoice_id)
                 ->get()->first();
    //$balance_amount = $invoice->amount;

    if (@$invoice->master_dealer_price > 0) {

        $total_amount = $invoice->master_dealer_price;

    } else {

        $total_amount = $order->total_amount;
    }

    $transactions = DB::table('payment_transactions')
                      ->where('invoice_id', $invoice_id)
                      ->where('user_id', $user_id)->orderBy('date_added', 'asc')->get()->toArray();

    $refundtransactions = DB::table('refund_transactions')
                            ->where('invoice_id', $invoice_id)
                            ->where('order_id', $id)->get()->toArray();


    // $total_amount = $order->total_amount;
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

    //For Invoice Items
    $invoiceItems = DB::table('invoice_items')
                      ->where('order_id', $id)
                      ->get()
                      ->toArray();

    $aitems = 0;
    $audinvoiceitems = 0;
    $audinvoiceitemgst = 0;
    $aud_gstamount = 0;

    $dcinvoicepref = dc_invoice_preferences::where([
        'order_id' => $id,
        'type'     => 'boat'
    ])->first();

    $preferences = json_decode(@$dcinvoicepref->preferences);

// Loop through invoice items
    foreach ($invoiceItems as $addtional_item) {

        // ✅ Prefer final_amount (discounted) if available, fallback to amount
        $itemAmount = ($addtional_item->final_amount > 0)
            ? (float)$addtional_item->final_amount
            : (float)$addtional_item->amount;

        $currency = strtolower(trim($addtional_item->currency ?? ''));

        // --- USD Items ---
        if ($currency === "usd") {
            $aitems += $itemAmount;
        }

        // --- AUD Items ---
        if ($currency === "aud") {
            $showTax = @$preferences->showtax ?? 0;

            if ($showTax == 2) {
                // 🧾 Prices include tax
                if ($addtional_item->taxed == 1) {
                    // Remove 10% GST portion
                    $aud_amount = ($itemAmount * 100) / (100 + 10);
                    $audinvoiceitemgst += $aud_amount;
                    $aud_gstamount += ($aud_amount * 0.1);

                    // Add total (tax inclusive)
                    $audinvoiceitems += $itemAmount;
                } else {
                    // Not taxed
                    $audinvoiceitems += $itemAmount;
                    $audinvoiceitemgst += $itemAmount;
                }
            } else {
                // 🧾 Prices exclude tax — add GST if taxed
                if ($addtional_item->taxed == 1) {
                    $audinvoiceitemgst += $itemAmount;
                    $audinvoiceitems += $itemAmount;
                    $aud_gstamount += ($itemAmount * 0.1); // add 10% GST
                } else {
                    $audinvoiceitems += $itemAmount;
                    $audinvoiceitemgst += $itemAmount;
                }
            }
        }
    }

    // $balance_amount = $balance_amount + $aitems;

    $sum = $aitems;
    $total_due = (float)$total_amount + (float)$sum;
    $balance_amount = $balance_amount + $sum;

    $boatitemstotal = DB::table("boat_order_custom_items")->where('order_id',
        $id)->get()->sum("price");

    $total_final_retail_price = $total_final_retail_price + $boatitemstotal;
    $customboatitems = DB::table('boat_order_custom_items')
                         ->where('order_id', $id)->whereIn('user_id', $userids)->get()->toArray();

    $product_name = $this->getproductname();

    //dd($art);
    return view('boatmodule::print', [
        'boat'                     => $order,
        'bottom'                   => $art,
        'model'                    => $models,
        'boatarts'                 => $boatarts,
        'boattrailerid'            => $boattrailerid,
        'price'                    => number_format((float)$basedealerprice, 2, '.', ''),
        'schedule'                 => $schedule,
        'total_due'                => $total_due,
        'total_amount'             => $total_amount,
        'aud_diposit'              => $aud_diposit,
        'sum'                      => $sum,
        'invoice'                  => $invoice,
        'usd_deposit'              => $usd_deposit,
        'balance_amount'           => $balance_amount,
        'audinvoiceitems'          => $audinvoiceitems,
        'total_final_retail_price' => $total_final_retail_price,
        'Finalretailprice'         => number_format((float)$baseretailprice, 2, '.', ''),
        'customboatitems'          => $customboatitems,
        'preferences'              => $preferences,
        'aud_gstamount'            => $aud_gstamount,
        'product_name'             => $product_name,
    ]);
    //return view('admindashboard::print', ['boat' => $order, 'bottom' => $art, 'model' => $models]);
}

/**
 * Download the pdf file
 *
 * @param Request $request
 * @param         $id
 * @return PDF
 */
public function pdf(Request $request, $id)
{
    $user = \auth()->user();

    $order = DB::table('boat_order')
               ->select('boat_order.*')
               ->where('order_id', $id)
               ->first();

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

    $percentage = DB::table('users')->select('*')->where('id', Auth::id())->first();

    $total_final_retail_price = 0;

    // Get existing boat base percentage data (stored as JSON in the database)
    $product_base_percentage = $user->product_base_percentage ?? [];

    $product_base_retail_percentage = $user->product_base_retail_percentage ?? [];
    $product_engine_percentage = $user->product_engine_percentage ?? [];
    $product_engine_retail_percentage = $user->product_engine_retail_percentage ?? [];
    $product_percentage = $user->product_percentage ?? [];

    $product_retail_percentage = $user->product_retail_percentage ?? [];

    $boat_modules = DB::table('boat_modules')
                      ->where('name', 'LIKE', '%' . $boatname . '%')->get()->first();

    $boat_id = $boat_modules->id;
    $per = @$product_percentage[ $boat_id ] ?? 0;
    $retailpercent = @$product_retail_percentage[ $boat_id ] ?? 0;
    $baseper = @$product_base_percentage[ $boat_id ] ?? 0;
    $retailbaseper = @$product_base_retail_percentage[ $boat_id ] ?? 0;
    $engineper = @$product_engine_percentage[ $boat_id ] ?? 0;
    $retailengineper = @$product_engine_retail_percentage[ $boat_id ] ?? 0;

    $art = [];
    $uselects = json_decode($order->data);

    foreach ($result as $value) {

        $priceDBpercent = ($per / 100) * (float)$value[ 'dealer_cost' ];
        $price = (float)$value[ 'dealer_cost' ] + $priceDBpercent;

        $retailDBpercent = ($retailpercent / 100) * (float)$value[ 'retail_price' ];

        $retailprice = (float)$value[ 'retail_price' ] + $retailDBpercent;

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
            'retail_price'    => $retailprice,
            'oldretail_price' => $retailPercentold,
            //'retail_price' => $value[ 'retail_price' ],
            'part_number'     => $value[ 'part_number' ],
            //  'dealer_cost'  => $value[ 'dealer_cost' ],
            'oldprice'        => $dealerPercentold,
            'price'           => $price,
            'id'              => $value[ 'id' ],
        ];
    }

    $childproduct = DB::table('boat_order_child_product_trailer_option')
                      ->select('*')
                      ->where('order_id', $order->order_id)
                      ->first();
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
                                ->whereIn('boat_child_models_options_specifications.id', $childtrailersselecteds)
                                ->orderBy('boat_child_models_options.ordering', 'ASC')
                                ->orderBy('boat_child_models_options_specifications.ordering', 'ASC')
                                ->get();

        $boattrailers = json_decode($getBoattrailerInfo, true);

        $boatarts = [];
        $uselects = json_decode($childproduct->data);
        foreach ($boattrailers as $value) {

            $priceDBpercent = ($per / 100) * (float)$value[ 'dealer_cost' ];
            $price = (float)$value[ 'dealer_cost' ] + $priceDBpercent;

            $retailDBpercent = ($retailpercent / 100) * (float)$value[ 'retail_price' ];

            $retailprice = (float)$value[ 'retail_price' ] + $retailDBpercent;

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
                'retail_price'    => $retailprice,
                'oldretail_price' => $retailPercentold,
                //'retail_price' => $value[ 'retail_price' ],
                'part_number'     => $value[ 'part_number' ],
                //  'dealer_cost'  => $value[ 'dealer_cost' ],
                'price'           => $price,
                'oldprice'        => $dealerPercentold,
                'id'              => $value[ 'id' ],
            ];
        }
        $priceDB = DB::table('boat_models_options_specifications')
                     ->select('dealer_cost', 'model_options_id', 'description', 'retail_price')->where('id',
                $childproduct->child_model_options_id)->get()->first();
        if ($per >= 0) {

            $priceDBpercent = ($per / 100) * (float)$priceDB->dealer_cost;

            $newprice = (float)($priceDB->dealer_cost + $priceDBpercent);

        }

        if ($retailpercent >= 0) {

            $retailDBpercent = ($retailpercent / 100) * (float)$priceDB->retail_price;

            $newretailprice = (float)$priceDB->retail_price + $retailDBpercent;


        }


        $childtrailersselecteds = json_decode($childproduct->data);

        $basedealerchildprice = $childtrailersselecteds[ 0 ]->base_price_dealer;
        $baseretailchildprice = $childtrailersselecteds[ 0 ]->base_price_retail;

        $totalamount = $order->total_amount - $basedealerchildprice;
        //   $total_amount = $totalamount + $childproduct->total_amount;
        $order->total_amount = $totalamount + $childproduct->total_amount;
        // $totalamount = $order->total_amount - $newprice;
        //   $order->total_amount = $totalamount + $childproduct->total_amount;


    }

    //


    $base = json_decode($order->data);

    $basedealerprice = $base[ 0 ]->base_price_dealer;
    $baseretailprice = $base[ 0 ]->base_price_retail;
    $total_final_retail_price = $total_final_retail_price + $baseretailprice;

    $user_id = $order->user_id;
    $invoice_id = $order->invoice;
    $invoice = DB::table('invoices')
                 ->select('*')
                 ->where('id', $invoice_id)
                 ->get()->first();
    //$balance_amount = $invoice->amount;

    if (@$invoice->master_dealer_price > 0) {

        $total_amount = $invoice->master_dealer_price;

    } else {

        $total_amount = $order->total_amount;
    }


    $transactions = DB::table('payment_transactions')
                      ->where('invoice_id', $invoice_id)
                      ->where('user_id', $user_id)->orderBy('date_added', 'asc')->get()->toArray();

    $refundtransactions = DB::table('refund_transactions')
                            ->where('invoice_id', $invoice_id)
                            ->where('order_id', $id)->get()->toArray();


    // $total_amount = $order->total_amount;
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

    //For Invoice Items
    $invoiceItems = DB::table('invoice_items')
                      ->where('order_id', $id)
                      ->get()
                      ->toArray();

    $aitems = 0;
    $audinvoiceitems = 0;
    $audinvoiceitemgst = 0;
    $aud_gstamount = 0;

    $dcinvoicepref = dc_invoice_preferences::where([
        'order_id' => $id,
        'type'     => 'boat'
    ])->first();

    $preferences = json_decode(@$dcinvoicepref->preferences);

// Loop through invoice items
    foreach ($invoiceItems as $addtional_item) {

        // ✅ Prefer final_amount (discounted) if available, fallback to amount
        $itemAmount = ($addtional_item->final_amount > 0)
            ? (float)$addtional_item->final_amount
            : (float)$addtional_item->amount;

        $currency = strtolower(trim($addtional_item->currency ?? ''));

        // --- USD Items ---
        if ($currency === "usd") {
            $aitems += $itemAmount;
        }

        // --- AUD Items ---
        if ($currency === "aud") {
            $showTax = @$preferences->showtax ?? 0;

            if ($showTax == 2) {
                // 🧾 Prices include tax
                if ($addtional_item->taxed == 1) {
                    // Remove 10% GST portion
                    $aud_amount = ($itemAmount * 100) / (100 + 10);
                    $audinvoiceitemgst += $aud_amount;
                    $aud_gstamount += ($aud_amount * 0.1);

                    // Add total (tax inclusive)
                    $audinvoiceitems += $itemAmount;
                } else {
                    // Not taxed
                    $audinvoiceitems += $itemAmount;
                    $audinvoiceitemgst += $itemAmount;
                }
            } else {
                // 🧾 Prices exclude tax — add GST if taxed
                if ($addtional_item->taxed == 1) {
                    $audinvoiceitemgst += $itemAmount;
                    $audinvoiceitems += $itemAmount;
                    $aud_gstamount += ($itemAmount * 0.1); // add 10% GST
                } else {
                    $audinvoiceitems += $itemAmount;
                    $audinvoiceitemgst += $itemAmount;
                }
            }
        }
    }

    $balance_amount = $balance_amount + $aitems;

    $sum = $aitems;
    $total_due = (float)$total_amount + (float)$sum;

    $boatitemstotal = DB::table("boat_order_custom_items")->where('order_id',
        $id)->get()->sum("price");

    $total_final_retail_price = $total_final_retail_price + $boatitemstotal;

    $parentusercheck = User::find(Auth::id());

    if ($parentusercheck->parent_company == 0) {
        $parentid = Auth::id();
    } else {
        $parentid = $parentusercheck->parent_company;
    }

    $userids = DB::table('users')
                 ->where('parent_company', $parentid)->pluck('id')->toArray();

    array_push($userids, $parentid);

    $customboatitems = DB::table('boat_order_custom_items')
                         ->where('order_id', $id)->whereIn('user_id', $userids)->get()->toArray();


    $organizationkey = Session::get('organization_key');
    $env = env('AWS_SERVER') . '/' . $organizationkey;
    $boats = DB::table('boat_modules')
               ->where('name', $order->mfg)->get()->toArray();

    $bucketimagelogo = '';
    if ($boats[ 0 ]->boat_logo != "") {
        $imagepath = $env . '/' . $boats[ 0 ]->boat_logo;
        $bucketimagelogo = Storage::disk('s3')->temporaryUrl(
            $imagepath, Carbon::now()->addMinutes(3)
        );
    }
    $base = json_decode($order->data);

    $basedealerprice = $base[ 0 ]->base_price_dealer;
    $baseretailprice = $base[ 0 ]->base_price_retail;

    $parent = User::find($parentid);
    $country = DB::table('countries')->select('id', 'name', 'sortname')->where('id',
        $parentusercheck->country)->first();

    $pdf = PDF::loadView('boatmodule::pdf',
        [
            'boat'                     => $order,
            'bottom'                   => $art,
            'model'                    => $models,
            'user'                     => $user,
            'boatarts'                 => $boatarts,
            'boattrailerid'            => $boattrailerid,
            'price'                    => number_format((float)$basedealerprice, 2, '.', ''),
            'total_due'                => $total_due,
            'total_amount'             => $total_amount,
            'aud_diposit'              => $aud_diposit,
            'sum'                      => $sum,
            'invoice'                  => $invoice,
            'usd_deposit'              => $usd_deposit,
            'balance_amount'           => $balance_amount,
            'audinvoiceitems'          => $audinvoiceitems,
            'total_final_retail_price' => $total_final_retail_price,
            'Finalretailprice'         => number_format((float)$baseretailprice, 2, '.', ''),
            'customboatitems'          => $customboatitems,
            'bucketimagelogo'          => $bucketimagelogo,
            'country'                  => $country,
            'parent'                   => $parent,
            'preferences'              => $preferences,
            'aud_gstamount'            => $aud_gstamount,
            'basedealerprice'          => $basedealerprice,
            'audinvoiceitemgst'        => $audinvoiceitemgst,
        ]);

    //return $pdf->stream();
    return $pdf->download(env('APP_INVOICE_URL') . $id . '_' . time() . '.pdf');

}



public function pdfquote(Request $request, $id)
{


    $user = \auth()->user();

    $order = DB::table('boat_quote')
               ->select('boat_quote.*')
               ->where('order_id', $id)
               ->first();

    $models = DB::table('boat_models')
                ->select('id', 'name', 'retail_price', 'dealer_price', 'boat_id', 'year_id')
                ->where('id', $order->model_id)->first();

    $jsonData = json_decode($order->data);

    $childproduct = DB::table('boat_quote_child_product_trailer_option')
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

    $percentage = DB::table('users')->select('*')->where('id', Auth::id())->first();

    $total_final_retail_price = 0;
    // Get existing boat base percentage data (stored as JSON in the database)
    $product_base_percentage = $user->product_base_percentage ?? [];

    $product_base_retail_percentage = $user->product_base_retail_percentage ?? [];
    $product_engine_percentage = $user->product_engine_percentage ?? [];
    $product_engine_retail_percentage = $user->product_engine_retail_percentage ?? [];
    $product_percentage = $user->product_percentage ?? [];

    $product_retail_percentage = $user->product_retail_percentage ?? [];

    $boat_modules = DB::table('boat_modules')
                      ->where('name', 'LIKE', '%' . $boatname . '%')->get()->first();

    $boat_id = $boat_modules->id;
    $per = @$product_percentage[ $boat_id ] ?? 0;
    $retailpercent = @$product_retail_percentage[ $boat_id ] ?? 0;
    $baseper = @$product_base_percentage[ $boat_id ] ?? 0;
    $retailbaseper = @$product_base_retail_percentage[ $boat_id ] ?? 0;
    $engineper = @$product_engine_percentage[ $boat_id ] ?? 0;
    $retailengineper = @$product_engine_retail_percentage[ $boat_id ] ?? 0;

    $art = [];
    $uselects = json_decode($order->data);

    foreach ($result as $value) {

        $priceDBpercent = ($per / 100) * (float)$value[ 'dealer_cost' ];
        $price = (float)$value[ 'dealer_cost' ] + $priceDBpercent;

        $retailDBpercent = ($retailpercent / 100) * (float)$value[ 'retail_price' ];

        $retailprice = (float)$value[ 'retail_price' ] + $retailDBpercent;

        foreach ($uselects as $uselect) {

            if ($uselect->id == $value[ 'id' ]) {

                $dealerPercentold = (float)($uselect->dealer_cost);

                $retailPercentold = (float)($uselect->retail_price);
                break;
            }
        }

        $total_final_retail_price += @$retailPercentold;

        $art[ $value[ 'model_options_id' ] ][ $value[ 'name' ] ][] = [
            'description'     => $value[ 'description' ],
            'take_percent'    => $value[ 'take_percent' ],
            'retail_price'    => $retailprice,
            'oldretail_price' => @$retailPercentold,
            //'retail_price' => $value[ 'retail_price' ],
            'part_number'     => $value[ 'part_number' ],
            //  'dealer_cost'  => $value[ 'dealer_cost' ],
            'oldprice'        => @$dealerPercentold,
            'price'           => $price,
            'id'              => $value[ 'id' ],
        ];
    }

    $childproduct = DB::table('boat_quote_child_product_trailer_option')
                      ->select('*')
                      ->where('order_id', $order->order_id)
                      ->first();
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
                                ->whereIn('boat_child_models_options_specifications.id', $childtrailersselecteds)
                                ->orderBy('boat_child_models_options.ordering', 'ASC')
                                ->orderBy('boat_child_models_options_specifications.ordering', 'ASC')
                                ->get();

        $boattrailers = json_decode($getBoattrailerInfo, true);

        $boatarts = [];
        $uselects = json_decode($childproduct->data);
        foreach ($boattrailers as $value) {

            $priceDBpercent = ($per / 100) * (float)$value[ 'dealer_cost' ];
            $price = (float)$value[ 'dealer_cost' ] + $priceDBpercent;

            $retailDBpercent = ($retailpercent / 100) * (float)$value[ 'retail_price' ];

            $retailprice = (float)$value[ 'retail_price' ] + $retailDBpercent;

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
                'retail_price'    => $retailprice,
                'oldretail_price' => $retailPercentold,
                //'retail_price' => $value[ 'retail_price' ],
                'part_number'     => $value[ 'part_number' ],
                //  'dealer_cost'  => $value[ 'dealer_cost' ],
                'price'           => $price,
                'oldprice'        => $dealerPercentold,
                'id'              => $value[ 'id' ],
            ];
        }
        $priceDB = DB::table('boat_models_options_specifications')
                     ->select('dealer_cost', 'model_options_id', 'description', 'retail_price')->where('id',
                $childproduct->child_model_options_id)->get()->first();
        if ($per >= 0) {

            $priceDBpercent = ($per / 100) * (float)$priceDB->dealer_cost;

            $newprice = (float)($priceDB->dealer_cost + $priceDBpercent);

        }

        if ($retailpercent >= 0) {

            $retailDBpercent = ($retailpercent / 100) * (float)$priceDB->retail_price;

            $newretailprice = (float)$priceDB->retail_price + $retailDBpercent;


        }


        $childtrailersselecteds = json_decode($childproduct->data);

        $basedealerchildprice = $childtrailersselecteds[ 0 ]->base_price_dealer;
        $baseretailchildprice = $childtrailersselecteds[ 0 ]->base_price_retail;

        $totalamount = $order->total_amount - $basedealerchildprice;
        //   $total_amount = $totalamount + $childproduct->total_amount;
        $order->total_amount = $totalamount + $childproduct->total_amount;
        // $totalamount = $order->total_amount - $newprice;
        //   $order->total_amount = $totalamount + $childproduct->total_amount;


    }

    //


    $base = json_decode($order->data);

    $basedealerprice = $base[ 0 ]->base_price_dealer;
    $baseretailprice = $base[ 0 ]->base_price_retail;
    $total_final_retail_price = $total_final_retail_price + $baseretailprice;

    $user_id = $order->user_id;
    $invoice_id = $order->invoice;
    $invoice = DB::table('quote_invoices')
                 ->select('*')
                 ->where('id', $invoice_id)
                 ->get()->first();
    //$balance_amount = $invoice->amount;

    if (@$invoice->master_dealer_price > 0) {

        $total_amount = $invoice->master_dealer_price;

    } else {

        $total_amount = $order->total_amount;
    }


    $transactions = DB::table('payment_transactions')
                      ->where('invoice_id', $invoice_id)
                      ->where('user_id', $user_id)->orderBy('date_added', 'asc')->get()->toArray();

    $refundtransactions = DB::table('refund_transactions')
                            ->where('invoice_id', $invoice_id)
                            ->where('order_id', $id)->get()->toArray();


    // $total_amount = $order->total_amount;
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

    //For Invoice Items
    $invoiceItems = DB::table('invoice_items')
                      ->where('order_id', $id)->get()->toArray();

    $aitems = 0;
    $audinvoiceitems = 0;
    foreach ($invoiceItems as $addtional_item) {

        if ($addtional_item->currency == "usd") {
            $aitems += $addtional_item->amount;
        }
        if ($addtional_item->currency == "aud") {
            $audinvoiceitems += $addtional_item->amount;
        }


    }
    $balance_amount = $balance_amount + $aitems;

    $sum = $aitems;
    $total_due = (float)$total_amount + (float)$sum;

    $boatitemstotal = DB::table("boat_quote_custom_items")->where('order_id',
        $id)->get()->sum("price");

    $total_final_retail_price = $total_final_retail_price + $boatitemstotal;

    $parentusercheck = User::find(Auth::id());

    if ($parentusercheck->parent_company == 0) {
        $parentid = Auth::id();
    } else {
        $parentid = $parentusercheck->parent_company;
    }

    $userids = DB::table('users')
                 ->where('parent_company', $parentid)->pluck('id')->toArray();

    array_push($userids, $parentid);

    $customboatitems = DB::table('boat_quote_custom_items')
                         ->where('order_id', $id)->whereIn('user_id', $userids)->get()->toArray();


    $organizationkey = Session::get('organization_key');
    $env = env('AWS_SERVER') . '/' . $organizationkey;
    $boats = DB::table('boat_modules')
               ->where('name', $order->mfg)->get()->toArray();

    $bucketimagelogo = '';
    if ($boats[ 0 ]->boat_logo != "") {
        $imagepath = $env . '/' . $boats[ 0 ]->boat_logo;
        $bucketimagelogo = Storage::disk('s3')->temporaryUrl(
            $imagepath, Carbon::now()->addMinutes(3)
        );
    }


    $parent = User::find($parentid);
    $country = DB::table('countries')->select('id', 'name', 'sortname')->where('id',
        $parentusercheck->country)->first();

    $pdf = PDF::loadView('boatmodule::pdfquote',
        [
            'boat'                     => $order,
            'bottom'                   => $art,
            'model'                    => $models,
            'user'                     => $user,
            'boatarts'                 => $boatarts,
            'boattrailerid'            => $boattrailerid,
            'price'                    => number_format((float)$basedealerprice, 2, '.', ''),
            'total_due'                => $total_due,
            'total_amount'             => $total_amount,
            'aud_diposit'              => $aud_diposit,
            'sum'                      => $sum,
            'invoice'                  => $invoice,
            'usd_deposit'              => $usd_deposit,
            'balance_amount'           => $balance_amount,
            'audinvoiceitems'          => $audinvoiceitems,
            'total_final_retail_price' => $total_final_retail_price,
            'Finalretailprice'         => number_format((float)$baseretailprice, 2, '.', ''),
            'customboatitems'          => $customboatitems,
            'bucketimagelogo'          => $bucketimagelogo,
            'country'                  => $country,
            'parent'                   => $parent,
        ]);

    //return $pdf->stream();
    return $pdf->download(env('APP_INVOICE_URL') . $id . '_' . time() . '.pdf');

}


public function invoicepdf(Request $request, $id)
{
    $user = Auth::user();

    $order = DB::table('boat_order')
               ->select('boat_order.*')
               ->where('order_id', $id)
               ->first();

    $models = DB::table('boat_models')
                ->select('id', 'name', 'retail_price', 'dealer_price', 'boat_id', 'year_id')
                ->where('id', $order->model_id)->first();

    $jsonData = json_decode($order->data);

    $datanew = [];
    foreach ($jsonData as $u) {
        $datanew[] = $u->id;
    }

    $jsonData = $datanew;

    $childproduct = DB::table('boat_order_child_product_trailer_option')
                      ->select('*')
                      ->where('order_id', $order->order_id)
                      ->first();

    $boattrailerid = @$childproduct->child_model_options_id;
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

    $total_final_retail_price = 0;
    // Get existing boat base percentage data (stored as JSON in the database)
    $product_base_percentage = $user->product_base_percentage ?? [];

    $product_base_retail_percentage = $user->product_base_retail_percentage ?? [];
    $product_engine_percentage = $user->product_engine_percentage ?? [];
    $product_engine_retail_percentage = $user->product_engine_retail_percentage ?? [];
    $product_percentage = $user->product_percentage ?? [];

    $product_retail_percentage = $user->product_retail_percentage ?? [];

    $boat_modules = DB::table('boat_modules')
                      ->where('name', 'LIKE', '%' . $boatname . '%')->get()->first();

    $boat_id = $boat_modules->id;
    $per = @$product_percentage[ $boat_id ] ?? 0;
    $retailpercent = @$product_retail_percentage[ $boat_id ] ?? 0;
    $baseper = @$product_base_percentage[ $boat_id ] ?? 0;
    $retailbaseper = @$product_base_retail_percentage[ $boat_id ] ?? 0;
    $engineper = @$product_engine_percentage[ $boat_id ] ?? 0;
    $retailengineper = @$product_engine_retail_percentage[ $boat_id ] ?? 0;

    $art = [];
    $uselects = json_decode($order->data);
    foreach ($result as $value) {

        $priceDBpercent = ($per / 100) * (float)$value[ 'dealer_cost' ];
        $price = (float)$value[ 'dealer_cost' ] + $priceDBpercent;

        $retailDBpercent = ($retailpercent / 100) * (float)$value[ 'retail_price' ];

        $retailprice = (float)$value[ 'retail_price' ] + $retailDBpercent;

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
            'retail_price'    => $retailprice,
            'oldretail_price' => $retailPercentold,
            //'retail_price' => $value[ 'retail_price' ],
            'part_number'     => $value[ 'part_number' ],
            //  'dealer_cost'  => $value[ 'dealer_cost' ],
            'oldprice'        => $dealerPercentold,
            'price'           => $price,
            'id'              => $value[ 'id' ],
        ];
    }

    $childproduct = DB::table('boat_order_child_product_trailer_option')
                      ->select('*')
                      ->where('order_id', $order->order_id)
                      ->first();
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
                                ->whereIn('boat_child_models_options_specifications.id', $childtrailersselecteds)
                                ->orderBy('boat_child_models_options.ordering', 'ASC')
                                ->orderBy('boat_child_models_options_specifications.ordering', 'ASC')
                                ->get();

        $boattrailers = json_decode($getBoattrailerInfo, true);

        $boatarts = [];
        $uselects = json_decode($childproduct->data);
        foreach ($boattrailers as $value) {

            $priceDBpercent = ($per / 100) * (float)$value[ 'dealer_cost' ];
            $price = (float)$value[ 'dealer_cost' ] + $priceDBpercent;

            $retailDBpercent = ($retailpercent / 100) * (float)$value[ 'retail_price' ];

            $retailprice = (float)$value[ 'retail_price' ] + $retailDBpercent;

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
                'retail_price'    => $retailprice,
                'oldretail_price' => $retailPercentold,
                //'retail_price' => $value[ 'retail_price' ],
                'part_number'     => $value[ 'part_number' ],
                //  'dealer_cost'  => $value[ 'dealer_cost' ],
                'price'           => $price,
                'oldprice'        => $dealerPercentold,
                'id'              => $value[ 'id' ],
            ];
        }
        $priceDB = DB::table('boat_models_options_specifications')
                     ->select('dealer_cost', 'model_options_id', 'description')->where('id',
                $childproduct->child_model_options_id)->get()->first();
        if ($per >= 0) {

            $priceDBpercent = ($per / 100) * (float)$priceDB->dealer_cost;

            $newprice = (float)($priceDB->dealer_cost + $priceDBpercent);

        }
        $totalamount = $order->total_amount - $newprice;
        $order->total_amount = $totalamount + $childproduct->total_amount;


    }

    //
    $base = json_decode($order->data);

    $basedealerprice = $base[ 0 ]->base_price_dealer;
    $baseretailprice = $base[ 0 ]->base_price_retail;

    $user_id = $order->user_id;
    $invoice_id = $order->invoice;
    $invoice = DB::table('invoices')
                 ->select('*')
                 ->where('id', $invoice_id)
                 ->get()->first();
    //$balance_amount = $invoice->amount;

    if (@$invoice->master_dealer_price > 0) {

        $total_amount = $invoice->master_dealer_price;

    } else {

        $total_amount = $order->total_amount;
    }


    $transactions = DB::table('payment_transactions')
                      ->where('invoice_id', $invoice_id)
                      ->where('user_id', $user_id)->orderBy('date_added', 'asc')->get()->toArray();

    $refundtransactions = DB::table('refund_transactions')
                            ->where('invoice_id', $invoice_id)
                            ->where('order_id', $id)->get()->toArray();


    // $total_amount = $order->total_amount;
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

    //For Invoice Items
    $invoiceItems = DB::table('invoice_items')
                      ->where('order_id', $id)
                      ->get()
                      ->toArray();

    $aitems = 0;
    $audinvoiceitems = 0;
    $audinvoiceitemgst = 0;
    $aud_gstamount = 0;

    $dcinvoicepref = dc_invoice_preferences::where([
        'order_id' => $id,
        'type'     => 'boat'
    ])->first();

    $preferences = json_decode(@$dcinvoicepref->preferences);

// Loop through invoice items
    foreach ($invoiceItems as $addtional_item) {

        // ✅ Prefer final_amount (discounted) if available, fallback to amount
        $itemAmount = ($addtional_item->final_amount > 0)
            ? (float)$addtional_item->final_amount
            : (float)$addtional_item->amount;

        $currency = strtolower(trim($addtional_item->currency ?? ''));

        // --- USD Items ---
        if ($currency === "usd") {
            $aitems += $itemAmount;
        }

        // --- AUD Items ---
        if ($currency === "aud") {
            $showTax = @$preferences->showtax ?? 0;

            if ($showTax == 2) {
                // 🧾 Prices include tax
                if ($addtional_item->taxed == 1) {
                    // Remove 10% GST portion
                    $aud_amount = ($itemAmount * 100) / (100 + 10);
                    $audinvoiceitemgst += $aud_amount;
                    $aud_gstamount += ($aud_amount * 0.1);

                    // Add total (tax inclusive)
                    $audinvoiceitems += $itemAmount;
                } else {
                    // Not taxed
                    $audinvoiceitems += $itemAmount;
                    $audinvoiceitemgst += $itemAmount;
                }
            } else {
                // 🧾 Prices exclude tax — add GST if taxed
                if ($addtional_item->taxed == 1) {
                    $audinvoiceitemgst += $itemAmount;
                    $audinvoiceitems += $itemAmount;
                    $aud_gstamount += ($itemAmount * 0.1); // add 10% GST
                } else {
                    $audinvoiceitems += $itemAmount;
                    $audinvoiceitemgst += $itemAmount;
                }
            }
        }
    }

    $balance_amount = $balance_amount + $aitems;

    $sum = $aitems;
    $total_due = (float)$total_amount + (float)$sum;

    $base = json_decode($order->data);

    $basedealerprice = $base[ 0 ]->base_price_dealer;
    $baseretailprice = $base[ 0 ]->base_price_retail;
    $total_final_retail_price = $total_final_retail_price + $baseretailprice;
    $customboatitems = DB::table('boat_order_custom_items')
                         ->where('order_id', $id)->get()->toArray();

    $boatitemstotal = DB::table("boat_order_custom_items")->where('order_id',
        $id)->get()->sum("price");

    $total_final_retail_price = $total_final_retail_price + $boatitemstotal;
    $finalValue = $basedealerprice;
    $parentusercheck = User::find(Auth::id());

    if ($parentusercheck->parent_company == 0) {
        $parentid = Auth::id();
    } else {
        $parentid = $parentusercheck->parent_company;
    }

    $userids = DB::table('users')
                 ->where('parent_company', $parentid)->pluck('id')->toArray();

    array_push($userids, $parentid);


    $organizationkey = Session::get('organization_key');
    $env = env('AWS_SERVER') . '/' . $organizationkey;
    $boats = DB::table('boat_modules')
               ->where('name', 'LIKE', '%' . $order->mfg . '%')->get()->first();
    // $bankaccounts = DB::table('bankaccounts')->where('id',$boats->bankaccount_id)->get()->first();

    /*    $bucketimagelogo = '';
        if (@$boats->boat_logo != "" && strpos($boats->boat_logo,"/tmp/php") === false) {
            $imagepath = $env . '/' . $boats->boat_logo;
            $bucketimagelogo = Storage::disk('s3')->temporaryUrl(
                $imagepath, Carbon::now()->addMinutes(3)
            );
        }*/


    $parent = User::find($parentid);
    $country = DB::table('countries')->select('id', 'name', 'sortname')->where('id',
        $parentusercheck->country)->first();

    $billing = DB::table('users')
                 ->select('users.id', 'users.name as shipping_name', 'address', 'countries.name as country',
                     'state', 'city', 'zip', 'phone', 'first_name', 'last_name', 'business_name')
                 ->join('countries', 'countries.id', '=', 'users.country')
                 ->where(['users.id' => $parentid])->first();

    if ($order->shipping == 0) {

        $shipping = DB::table('users')
                      ->select('users.id', 'users.name  as shipping_name', 'address', 'countries.name as country',
                          'state', 'city', 'zip', 'phone', 'first_name', 'last_name', 'business_name')
                      ->join('countries', 'countries.id', '=', 'users.country')
                      ->where(['users.id' => $parentid])->first();
    } else {


        $shipping = DB::table('users_shipping_address')
                      ->select('users_shipping_address.id', 'user_id', 'shipping_name', 'address',
                          'city', 'state',
                          'countries.name as country', 'users_shipping_address.method',
                          'zip', 'phone', 'carrier', 'comment', 'default', 'first_name', 'last_name', 'business_name')
                      ->join('countries', 'countries.id', '=', 'users_shipping_address.country')
                      ->join('shipping_method', 'shipping_method.id', '=',
                          'users_shipping_address.method')
                      ->where([
                          'users_shipping_address.id' => $order->shipping
                      ])->first();
    }

    $prefer = DB::table('dc_invoice_preferences')
                ->where('order_id', $id)
                ->where('type', 'boat')
                ->select('preferences')
                ->get()->first();

    $preferences = json_decode(@$prefer->preferences);

    $bankcurency = $preferences->selectinvoice;
    $brandings = '';
    $bucketimagelogo = '';
    if ( !empty(@$preferences->other_banking_enabled) && $preferences->other_banking_enabled == 1 && @$preferences->other_banking_account > 0) {
        $brandings = Branding::find($preferences->other_banking_account);
        if (@$brandings->branding_logo != "") {

            if ($brandings->clone_type == "part") {

                $imagepath = $env . '/partslogo/' . $brandings->branding_logo;
            } else {

                $imagepath = $env . '/' . $brandings->branding_logo;
            }
            // $imagepath = $env . '/' . $brandings->branding_logo;
            $bucketimagelogo = Storage::disk('s3')->temporaryUrl(
                $imagepath, Carbon::now()->addMinutes(3)
            );
        }

    } else {
        if (@$boats->boat_logo != "" && strpos($boats->boat_logo, "/tmp/php") === false) {
            $imagepath = $env . '/' . $boats->boat_logo;
            $bucketimagelogo = Storage::disk('s3')->temporaryUrl(
                $imagepath, Carbon::now()->addMinutes(3)
            );
        }
    }

    if ($bankcurency == "SWIFT") {

        if ( !empty(@$preferences->other_banking_enabled) && $preferences->other_banking_enabled == 1 && @$preferences->other_banking_account > 0) {

            $brandings = Branding::find($preferences->other_banking_account);

            $bacountid = @$brandings->bankaccount_id;

        } else {
            $bacountid = $boats->bankaccount_id;
        }
    }
    if ($bankcurency == "BSB") {

        if ( !empty(@$preferences->other_banking_enabled) && $preferences->other_banking_enabled == 1 && @$preferences->other_banking_account > 0) {
            $brandings = Branding::find($preferences->other_banking_account);
            $bacountid = @$brandings->bankaccountaud_id;

        } else {
            $bacountid = $boats->bankaccountaud_id;
        }

    }

    $bankaccounts = DB::table('bankaccounts')->where('id', $bacountid)->get()->first();

    $pdf = PDF::loadView('boatmodule::invoicepdf',
        [
            'boat'                     => $order,
            'bottom'                   => $art,
            'model'                    => $models,
            'user'                     => $user,
            'boatarts'                 => $boatarts,
            'boattrailerid'            => $boattrailerid,
            'price'                    => number_format((float)$basedealerprice, 2, '.', ''),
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
            'parent'                   => $parent,
            'brand'                    => $boats,
            'billing'                  => $billing,
            'shipping'                 => $shipping,
            'total_final_retail_price' => $total_final_retail_price,
            'Finalretailprice'         => $baseretailprice,
            'customboatitems'          => $customboatitems,
            'preferences'              => $preferences,
            'aud_gstamount'            => $aud_gstamount,
            'bankaccounts'             => $bankaccounts,
            'brandings'                => $brandings,
            'basedealerprice'=> $basedealerprice,
            'audinvoiceitemgst'        => $audinvoiceitemgst,

        ]);

    //return $pdf->stream();
    return $pdf->download(env('APP_INVOICE_URL') . $id . '_' . time() . ' . pdf');

}


public function Schedule(Request $request)
{
    if ($request->ajax()) {
        $input = $request->all();

        $order_id = $input[ 'order_id' ];
        $orderschedule = DB::table('boat_order')
                           ->join('boat_order_schedule', 'boat_order.order_id', '=', 'boat_order_schedule.order_id')
                           ->select('boat_order.order_id', 'boat_order.user_id', 'boat_order.req_ship',
                               'boat_order.planned_pre_prod', 'boat_order.est_ship', 'boat_order_schedule.*')
                           ->where('boat_order.order_id', $order_id)->get();

        //$order = new Object_();
        //$order = new Object_();
        if ( !$orderschedule->isEmpty()) {

            $ordersh = $orderschedule;


        } else {

            $orders = DB::table('boat_order')
                        ->select('order_id', 'user_id', 'req_ship', 'planned_pre_prod', 'est_ship')
                        ->where('order_id', $order_id)
                        ->get();

            $order = new Object_();
            foreach ($orders as $ordernew) {

                $order->order_id = $order_id;
                $order->user_id = $ordernew->user_id;
                $order->freight = "";
                $order->freight_service = "";
                $order->loading_port = "";
                $order->discharge_port = "";
                $order->vessel = "";
                $order->cutoff_date = "";
                $order->shipment_date = "";
                $order->arrival_date = "";
                $order->req_ship = $ordernew->req_ship;
                $order->planned_pre_prod = $ordernew->planned_pre_prod;
                $order->est_ship = $ordernew->est_ship;
                $order->bolnumber = "";
                $order->est_completion_date = $ordernew->est_ship;;
            }

            $ordersh[] = $order;
        }


        return view('boatmodule::boatorders.schedule', compact('ordersh'));
    }
}

public function UpdateSchedule(Request $request)
{


    $input = $request->all();
    $order_id = $input[ 'order_id' ];
    $user_id = $input[ 'user_id' ];
    $freight = $input[ 'freight' ];
    $freight_service = $input[ 'freight_service' ];
    $loading_port = $input[ 'loading_port' ];
    $discharge_port = $input[ 'discharge_port' ];
    $req_ship = $input[ 'req_ship' ] ? date('Y-m-d H:i:s', strtotime($input[ 'req_ship' ])) : 'NULL';

    $count = DB::table('boat_order_schedule')->where('order_id', $order_id)->count();


    $orders = DB::table('boat_order')
                ->where('order_id', $order_id)
                ->get();
    $editreq_ship = "";

    if (preg_match("/[1-9]/", $input[ 'req_ship' ])) {
        $editreq_ship = $input[ 'req_ship' ] == date('Y-m-d', strtotime($orders[ 0 ]->req_ship)) ? "" : " <br />Changed Req Ship
 From " . $orders[ 0 ]->req_ship . " To " . $input[ 'req_ship' ];
    }


    $schedule = DB::table('boat_order_schedule')
                  ->where('order_id', $order_id)
                  ->get();
    if ( !$schedule->isEmpty()) {


        $editfreight = $freight == $schedule[ 0 ]->freight ? "" : " <br />Changed Freight  From " . $schedule[ 0 ]->freight . " To " . $freight;
        $editfreightser = $freight_service == $schedule[ 0 ]->freight_service ? "" : " <br />Changed Freight Service  From " . $schedule[ 0 ]->freight_service . " To " . $freight_service;

        $editloading = $loading_port == $schedule[ 0 ]->loading_port ? "" : " <br />Changed Port Of Loading  From " . $schedule[ 0 ]->loading_port . " To " . $loading_port;

        $editdischarge = $discharge_port == $schedule[ 0 ]->discharge_port ? "" : " <br />Changed Port of Discharge  From " . $schedule[ 0 ]->discharge_port . " To " . $discharge_port;


    } else {


        $editfreight = $freight != "" ? " <br />Added Freight " . $freight : "";
        $editfreightser = $freight_service != "" ? " <br />Added Freight Service " . $freight_service : "";

        $editloading = $loading_port != "" ? " <br />Added Port Of Loading  " . $loading_port : "";

        $editdischarge = $discharge_port != "" ? "<br />Added Port of Discharge " . $discharge_port : "";


    }
    if ($count > 0) {

        DB::update('update boat_order_schedule set user_id=?,freight=?,freight_service=?,req_ship=?,loading_port=?,discharge_port=?,updated_at=? where order_id = ?',
            [
                $user_id,
                $freight,
                $freight_service,
                $req_ship,
                $loading_port,
                $discharge_port,
                Carbon::now(),
                $order_id
            ]);

        DB::update('update boat_order set req_ship=?,updated_at=? where order_id = ?',
            [

                $req_ship,
                Carbon::now(),
                $order_id
            ]);
    } else {

        $data = [
            'order_id'        => $order_id,
            'user_id'         => $user_id,
            'freight'         => $freight,
            'freight_service' => $freight_service,
            'req_ship'        => $req_ship,
            'loading_port'    => $loading_port,
            'discharge_port'  => $discharge_port,
            'created_at'      => date('Y-m-d H:i:s'),
            'updated_at'      => date('Y-m-d H:i:s'),
        ];

        //return $data;
        $db = DB::table('boat_order_schedule')->insertGetId($data);

        DB::update('update boat_order set req_ship=?,updated_at=? where order_id = ?',
            [

                $req_ship,
                Carbon::now(),
                $order_id
            ]);

    }

    $name = Auth::user()->name;
    $log = $name . " Updated Shipment For <b>Boat Order ID: " . $order_id . "</b>
 $editfreight $editfreightser $editreq_ship $editloading $editdischarge";

    $dcid = DB::table('boat_order')
              ->where('order_id', $order_id)
              ->first()
        ->dc_id;

    \OrderLogActivity::OrderaddToLog($log, $type = 'order', $order_id, $dcid);

    if ($input[ 'redirect' ] == 'on') {
        return redirect('/product-orders')->with('success', 'Schedule Edited successfully.');
    } elseif ($input[ 'redirect' ] == 'off') {
        return redirect('/product-orders/' . $order_id . '/edit')->with('success', 'Schedule Edited successfully.');
    }

    return redirect('/product-orders/ ')->with('success', 'Schedule Edited successfully . ');
}

/**
 * View file
 *
 * @param $id
 * @return Response/abort
 * @author AJ`
 */
public function downloadBoat($id)
{
    $file = DB::table('documents_in_admin_dashboard')
              ->select('id', 'order_id', 'document', 'user_id')
              ->where('id', $id)
              ->first();
    $organizationkey = Session::get('organization_key');
    $env = env('AWS_SERVER') . '/' . $organizationkey;
    $filepath = $env . '/' . $file->order_id . '/' . $file->document;

    /*return redirect(Storage::disk('s3')->temporaryUrl($filepath,
        now()->addMinute(1),
        ['ResponseContentDisposition' => 'attachment']
    ));*/

    return Storage::disk('s3')->download($filepath);
    //return Storage::disk('local')->download($filepath);
}

/**
 * Store Data in form
 *
 * @param Request $request
 */
public function customerUpdateForm(Request $request)
{
//    dump(Auth::id());
//    dump($request->all());
    $check = DB::table('boat_order_received_form')->select('id', 'order_id')
               ->where('order_id', $request->order_id)->first();

    //If there are no data, create one in table
    if ($check == null) {
        $insert = [
            'user_id'                     => Auth::id(),
            'order_id'                    => $request->order_id,
            'dealership_name'             => $request->dealership_name,
            'hull_sn'                     => $request->hull_sn,
            'model_year'                  => $request->model_year,
            'boat_model'                  => $request->boat_model,
            'today_date'                  => $request->today_date,
            'dealer_rep'                  => $request->dealer_rep,
            'date_received_at_dealership' => $request->date_received_at_dealership,
            'damage_during_transit'       => $request->damage_during_transit,
            'report_tige_logistics'       => $request->report_tige_logistics,
            'describe_if_any'             => $request->describe_if_any,
            'boat_shipped_without'        => $request->boat_shipped_without,
            'missing_parts'               => $request->missing_parts,
            'cosmetic_exterior'           => $request->cosmetic_exterior,
            'cosmetic_interior'           => $request->cosmetic_interior,
            'component_discrepancies'     => $request->component_discrepancies,
            'created_at'                  => date('Y-m-d h:i:s'),
            'updated_at'                  => date('Y-m-d h:i:s'),
        ];
        DB::table('boat_order_received_form')->insertGetId($insert);
        $updateBoat = ['mfg_status' => 'Received'];
        DB::table('boat_order')->where('order_id', $request->order_id)->update($updateBoat);
        $log = '';
        $log .= Auth::user()->name . " has Created Received Boat Inspection Report with <b>Boat Order ID: $request->order_id</b><br>";
        $log .= "<b>Dealership Name:</b> $request->dealership_name<br>";
        $log .= "<b>Hull SN:</b> $request->hull_sn<br>";
        $log .= "<b>Model Year:</b> $request->model_year<br>";
        $log .= "<b>Boat Model:</b> $request->boat_model<br>";
        $log .= "<b>Today Date:</b> $request->today_date<br>";
        $log .= "<b>Dealer Rep:</b> $request->dealer_rep<br>";
        $log .= "<b>Date Received At Dealership:</b> $request->date_received_at_dealership<br>";
        $log .= "<b>Damage During Transit:</b> $request->damage_during_transit<br>";
        $log .= "<b>Report Tige Logistics:</b> $request->report_tige_logistics<br>";
        $log .= "<b>Describe If Any:</b> $request->describe_if_any<br>";
        $log .= "<b>Boat Shipped Without:</b> $request->boat_shipped_without<br>";
        $log .= "<b>Missing Parts:</b> $request->missing_parts<br>";
        $log .= "<b>Cosmetic Exterior:</b> $request->cosmetic_exterior<br>";
        $log .= "<b>Cosmetic Interior:</b> $request->cosmetic_interior<br>";
        $log .= "<b>Component Discrepancies:</b> $request->component_discrepancies<br>";
        \OrderLogActivity::OrderaddToLog($log, $type = 'order', $request->order_id);
    } else {
        $update = [
            'dealer_rep'                  => $request->dealer_rep,
            'date_received_at_dealership' => $request->date_received_at_dealership,
            'damage_during_transit'       => $request->damage_during_transit,
            'report_tige_logistics'       => $request->report_tige_logistics,
            'describe_if_any'             => $request->describe_if_any,
            'boat_shipped_without'        => $request->boat_shipped_without,
            'missing_parts'               => $request->missing_parts,
            'cosmetic_exterior'           => $request->cosmetic_exterior,
            'cosmetic_interior'           => $request->cosmetic_interior,
            'component_discrepancies'     => $request->component_discrepancies,
            'updated_at'                  => date('Y-m-d h:i:s'),
        ];

        DB::table('boat_order_received_form')->where('order_id', $check->order_id)->update($update);
        $updateBoat = ['mfg_status' => 'Received'];
        DB::table('boat_order')->where('order_id', $request->order_id)->update($updateBoat);

    }

    //Send email
    $queryForEmail = DB::table('boat_order')->select('order_id', 'mfg', 'year', 'model', 'status')
                       ->where('order_id', $request->order_id)->first();

    $edit_preferences = DB::table('email_preferences_admin')->select('email')
                          ->where(['type' => 'boat',])->get()->toArray();

    $email = [];
    foreach ($edit_preferences as $value) {
        $email[] = trim($value->email);
    }

   // if ($queryForEmail->status == 1) {
        $send = [
            'email'    => $email,
            'order_id' => $queryForEmail->order_id,
            'subject'  => env('APP_NAME') . " - Notification for Boat Order ID: " . $queryForEmail->order_id,
            'content'  => [
                'order_id' => $queryForEmail->order_id,
                'status'   => 'Received',
            ],
        ];

        try {
            EmailTemplatesController::sendEmail($send, "boat_order_received_form", "admin");

            $emailBody = "
Boat Inspection Report

Order ID: {$request->order_id}

Dealership Name: {$request->dealership_name}
Hull SN: {$request->hull_sn}
Model Year: {$request->model_year}
Boat Model: {$request->boat_model}
Today Date: {$request->today_date}

Dealer Rep: {$request->dealer_rep}
Date Received At Dealership: {$request->date_received_at_dealership}

Damage During Transit: {$request->damage_during_transit}
Report Tige Logistics: {$request->report_tige_logistics}
Describe If Any: {$request->describe_if_any}

Boat Shipped Without: {$request->boat_shipped_without}
Missing Parts: {$request->missing_parts}

Cosmetic Exterior: {$request->cosmetic_exterior}
Cosmetic Interior: {$request->cosmetic_interior}

Component Discrepancies: {$request->component_discrepancies}
";

            foreach ($email as $adminEmail) {

                Mail::send([], [], function ($message) use ($adminEmail, $emailBody, $request) {

                    $message->to($adminEmail)
                        ->subject("Boat Inspection Report - Order ID: ".$request->order_id)
                        ->setBody(nl2br($emailBody), 'text/html');

                });

            }
        } catch (\Exception $e) {
        }


        /*Mail::send('mail.boat_order_received_form', $send, function ($message) use ($send) {
            $message->to($send[ 'email' ])->subject($send[ 'subject' ]);
        });*/
//email logs first
 //   }
    $product_name = $this->getproductname();

    return redirect('/product-orders/' . $queryForEmail->order_id . '/edit/')->with('success',
        'Detailed ' . $product_name . ' Inspection Report Submitted successfully.');//->back()->with('success', 'Detailed Boat Inspection Report Submitted successfully.')->withInput(['tab' => 'received-tab']);
    //return redirect()->back()->with('success', 'Detailed Boat Inspection Report Submitted successfully.');
}

/**
 * @param Request $request
 * @param         $id
 * @return \Symfony\Component\HttpFoundation\BinaryFileResponse|void
 * @throws \Illuminate\Contracts\Filesystem\FileNotFoundException
 */
public function downloadAll(Request $request, $id)
{
    $attachments = DB::table('marketplace_media_attachments')
                     ->select('marketplace_media_attachments.*')
                     ->where('marketplace_media_attachments.order_id', $id)
                     ->get()->toArray();
    $json = json_decode(json_encode($attachments), true);

    if (count($json) === 0) {
        echo "<script>alert('There are no items to download');window.close();</script>";

        return;
    }
    $organizationkey = Session::get('organization_key');
    $env = env('AWS_SERVER') . '/' . $organizationkey;
    $directory = $env . '/marketplace/' . $id;

    $files = Storage::disk('s3')->allFiles($directory);

    $zip = new \ZipArchive();

    $fileName = "merketplace_" . $id . '_' . time() . '.zip';

    $s3 = Storage::disk('s3');

    if ($zip->open(public_path($fileName), \ZipArchive::CREATE) === true) {
        $organizationkey = Session::get('organization_key');
        $env = env('AWS_SERVER') . '/' . $organizationkey;
        foreach ($files as $file) {
            $fileCut = explode("/", $file);
            $fileNameAfter = end($fileCut);

            $filepath = $env . '/' . 'marketplace/' . $id . "/" . $fileNameAfter;

            $zip->addFromString($fileNameAfter, Storage::disk('s3')->get($filepath));

        }
        $zip->close();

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
        return response()->download(public_path($fileName))->deleteFileAfterSend(true);
    }

}

/**
 * @param Request $request
 * @return void
 */
public function deleteAllImages(Request $request)
{
    //$directory = env('AWS_SERVER') . '/marketplace/' . $id;

    //$delete = Storage::disk('s3')->deleteDirectory($directory);

    $attachments = DB::table('marketplace_media_attachments')
                     ->select('id', 'order_id', 'filename')
                     ->whereIn('marketplace_media_attachments.id', $request->marketplace_id)
                     ->get()->toArray();

    $deleteId = [];
    $log = '';
    $organizationkey = Session::get('organization_key');
    $env = env('AWS_SERVER') . '/' . $organizationkey;
    foreach ($attachments as $attachment) {
        Storage::disk('s3')
               ->delete($env . '/marketplace/' . $request->order_id . '/' . $attachment->filename);
        $deleteId[] = $attachment->id;
        $log .= 'File Id: ' . $attachment->id . ' File Name: ' . $attachment->filename . '<br>';
    }

    //Logs
    $logName = Auth::user()->name . " has succesfully Deleted Marketplace images
                    <b>Order ID: " . $request->order_id . " </b><br>$log";
    \LogActivity::addToLog($logName, 'marketplace');

    $deleteAll = DB::table('marketplace_media_attachments')
                   ->whereIn('id', $deleteId)
                   ->delete();

    return response()->json(
        ['status' => true, 'message' => "Marketplace Images are deleted successfully."]);
}

public function deleteImagesExceptLast(Request $request)
{
    $id = $request->order_id;
    $organizationkey = Session::get('organization_key');
    $env = env('AWS_SERVER') . '/' . $organizationkey;
    $directory = $env . '/marketplace/';

    if ($request->inmarket == 0) {
        $attachments = DB::table('marketplace_media_attachments')
                         ->select('id', 'order_id', 'filename')
                         ->whereIn('marketplace_media_attachments.id', $request->marketplace_id)
                         ->get()->toArray();
        //$directory = env('AWS_SERVER') . '/marketplace/' . $id;

        //$delete = Storage::disk('s3')->deleteDirectory($directory);

        $deleteId = [];
        $log = '';
        $organizationkey = Session::get('organization_key');
        $env = env('AWS_SERVER') . '/' . $organizationkey;
        foreach ($attachments as $attachment) {
            Storage::disk('s3')
                   ->delete($env . '/marketplace/' . $request->order_id . '/' . $attachment->filename);
            $deleteId[] = $attachment->id;
            $log .= 'File Id: ' . $attachment->id . ' File Name: ' . $attachment->filename . '<br>';
        }

        $logName = Auth::user()->name . " has succesfully Deleted Marketplace images
                    <b>Order ID: " . $request->order_id . " </b><br>$log";
        \LogActivity::addToLog($logName, 'marketplace');

        $deleteAll = DB::table('marketplace_media_attachments')
                       ->whereIn('id', $deleteId)
                       ->delete();

        return response()->json(
            ['status' => true, 'message' => "Marketplace Images are deleted successfully."]);
    }

    $attachmentsCount = DB::table('marketplace_media_attachments')
                          ->where('order_id', $request->order_id)
                          ->count();
    $attachments = DB::table('marketplace_media_attachments')
                     ->select('id', 'order_id', 'filename')
                     ->whereIn('marketplace_media_attachments.id', $request->marketplace_id)
                     ->get()->toArray();

    if ($attachmentsCount == 1) {
        return response()->json(false, 500);
    }

    if (($attachmentsCount) > count($attachments)) {
        $deleteId = [];
        foreach ($attachments as $attachment) {
            $deleteId[] = $attachment->id;
        }

        $log = '';
        $organizationkey = Session::get('organization_key');
        $env = env('AWS_SERVER') . '/' . $organizationkey;
        foreach ($attachments as $attachment) {
            Storage::disk('s3')
                   ->delete($env . '/marketplace/' . $request->order_id . '/' . $attachment->filename);
            $log .= 'File Id: ' . $attachment->id . ' File Name: ' . $attachment->filename . '<br>';
        }

        $logName = Auth::user()->name . " has succesfully Deleted Marketplace images
                    <b>Order ID: " . $request->order_id . " </b><br>$log";
        \LogActivity::addToLog($logName, 'marketplace');

        $deleteAll = DB::table('marketplace_media_attachments')
                       ->whereIn('id', $deleteId)
                       ->delete();

        return response()->json(
            ['status' => true, 'message' => "Marketplace Images are deleted successfully."]);
    } else {
        $deleteId = [];
        foreach ($attachments as $attachment) {
            $deleteId[] = $attachment->id;
        }
        //Remove the last item from the list
        array_pop($deleteId);
        array_pop($attachments);

        $log = '';
        $organizationkey = Session::get('organization_key');
        $env = env('AWS_SERVER') . '/' . $organizationkey;
        foreach ($attachments as $attachment) {
            Storage::disk('s3')
                   ->delete($env . '/marketplace/' . $request->order_id . '/' . $attachment->filename);
            $log .= 'File Id: ' . $attachment->id . ' File Name: ' . $attachment->filename . '<br>';
        }

        $logName = Auth::user()->name . " has succesfully Deleted Marketplace images
                    <b>Order ID: " . $request->order_id . " </b><br>$log";
        \LogActivity::addToLog($logName, 'marketplace');

        $deleteAll = DB::table('marketplace_media_attachments')
                       ->whereIn('id', $deleteId)
                       ->delete();

        return response()->json(
            ['status' => true, 'message' => "Marketplace Images are deleted successfully."]);
    }


}

/**
 * The method will be called via AJAX & set the width of column
 *
 * @param Request $request
 * @param         $columns float
 * @return string
 */
public function setWidthOfColumn(Request $request, $columns)
{
    $value = [];
    foreach ($request->userColumnDefs as $val) {
        $value[] = [
            'targets' => (int)$val[ 'targets' ],
            'width'   => (float)$val[ 'width' ],
        ];
    }
    $encode = json_encode($value);

    $existing = DB::table('column_dashboard')
                  ->select('id', 'user_id', 'data')
                  ->where('user_id', Auth::id())
                  ->where('type', 'boatdashboard')
                  ->first();

    if ($existing == null) {
        //Insert

        $data = [
            'user_id'    => Auth::id(),
            'type'       => 'boatdashboard',
            'data'       => $encode,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        $insert = DB::table('column_dashboard')->insertGetId($data);
    } else {
        //Update

        $data = [
            'data'       => $encode,
            'updated_at' => date('Y-m-d H:i:s'),
        ];
        $update = DB::table('column_dashboard')->where('user_id', Auth::id())->where('type',
            'boatdashboard')->update($data);
    }
}

public function getWidthOfColumn(Request $request)
{
    $target = DB::table('column_dashboard')->select('id', 'user_id', 'data')->where('user_id',
        Auth::id())->where('type', 'boatdashboard')->first();

    if (isset($target) && !empty($target)) {

        $encode = json_decode($target->data);

        $val = [];
        foreach ($encode as $select) {
            $val[] = [
                'targets' => $select->targets,
                'width'   => $select->width,
            ];
        }

        return ($val);
    } else {
        return [];
    }

}

/**
 * Get Miscellaneous Items with logs
 *
 * @param Request $request
 * @return \Illuminate\Database\Eloquent\Model|\Illuminate\Database\Query\Builder|object|null
 */
public function miscellaneousItems(Request $request)
{
    //Logs
    $original = DB::table('boat_order_custom_items')
                  ->select('*')
                  ->where(['id' => $request[ 'model_option_spec_id' ]])
                  ->first();

    $update = DB::table('boat_order_custom_items')
                ->where(['id' => $request[ 'model_option_spec_id' ]])
                ->update([
                    'description' => $request[ 'desc' ],
                    'price'       => $request[ 'dealer' ],
                    'part_number' => $request[ 'part' ],
                ]);
    $return = DB::table('boat_order_custom_items')
                ->select('*')
                ->where(['id' => $request[ 'model_option_spec_id' ]])
                ->first();

    //Logs
    $descriptionLog = $original->description == $return->description ? "" : " <br />Changed Description From <b>" . $original->description . " To " . $return->description . "</b>";
    $priceLog = $original->price == $return->price ? '' : "<br/>Changed Price From <b>" . $original->price . " To $return->price </b>";
    $partNumberLog = $original->part_number == $return->part_number ? '' : "<br/>Changed Part Number From <b>" . $original->part_number . " To $return->part_number </b>";;

    $log = Auth::user()->name . " has Updated <b>Boat Order ID: $original->order_id</b><br>
            $descriptionLog  $priceLog $partNumberLog";
//\LogActivity::addToLog($log, $type = 'order');
    \OrderLogActivity::OrderaddToLog($log, $type = 'order', $original->order_id);

    $log = Auth::user()->name . " has Updated Boat Order with ID <b>$request->model_option_spec_id</b><br>Description: $descriptionLog";

    //\LogActivity::addToLog($log, $type = 'order');

    return response()->json($return);
}


public function miscellaneousItemsQuote(Request $request)
{
    //Logs
    $original = DB::table('boat_quote_custom_items')
                  ->select('*')
                  ->where(['id' => $request[ 'model_option_spec_id' ]])
                  ->first();


    $update = DB::table('boat_quote_custom_items')
                ->where(['id' => $request[ 'model_option_spec_id' ]])
                ->update([
                    'description' => $request[ 'desc' ],
                    'price'       => $request[ 'dealer' ],
                    'part_number' => $request[ 'part' ],
                ]);
    $return = DB::table('boat_quote_custom_items')
                ->select('*')
                ->where(['id' => $request[ 'model_option_spec_id' ]])
                ->first();

    //Logs
    $descriptionLog = $original->description == $return->description ? "" : " <br />Changed Description From <b>" . $original->description . " To " . $return->description . "</b>";
    $priceLog = $original->price == $return->price ? '' : "<br/>Changed Price From <b>" . $original->price . " To $return->price </b>";
    $partNumberLog = $original->part_number == $return->part_number ? '' : "<br/>Changed Part Number From <b>" . $original->part_number . " To $return->part_number </b>";;

    $log = Auth::user()->name . " has Updated <b>Boat Quote ID: $original->order_id</b><br>
            $descriptionLog  $priceLog $partNumberLog";
//\LogActivity::addToLog($log, $type = 'order');
    \OrderLogActivity::OrderaddToLog($log, $type = 'order', $original->order_id);

    $log = Auth::user()->name . " has Updated Boat Quote with ID <b>$request->model_option_spec_id</b><br>Description: $descriptionLog";

    //\LogActivity::addToLog($log, $type = 'order');

    return response()->json($return);
}

public function GetChildProduct(Request $request)
{


$input = $request->all();
$order_id = $input[ 'order_id' ];
$user_id = $input[ 'user_id' ];
$model_option_specification_id = $input[ 'model_option_specification_id' ];

$showdealer = $input[ 'showdealer' ];

$usepercentage = DB::table('users')->select('*')->where('id', $user_id)->get()->first();

$orders = DB::table('boat_order')
            ->select('mfg_status')
            ->where('order_id', $order_id)
            ->get()->first();

$disabled = '';
if ($orders->mfg_status != 'Drafted' and $orders->mfg_status != 'Ordered' and $orders->mfg_status != 'Ordered (A)' and $orders->mfg_status != 'PreProduction') {
    $disabled = 'disabled';
}

$user = Auth::user($user_id);


$boatname = $input[ 'boat_name' ];;
// Get existing boat base percentage data (stored as JSON in the database)

$product_percentage = $user->product_percentage ?? [];
$product_retail_percentage = $user->product_retail_percentage ?? [];

$boat_modules = DB::table('boat_modules')
                  ->where('name', 'LIKE', '%' . $boatname . '%')->get()->first();

$boat_id = $boat_modules->id;
$per = @$product_percentage[ $boat_id ] ?? 0;
$retailpercent = @$product_retail_percentage[ $boat_id ] ?? 0;

$userpercentage = @$per;


$finalarray = array();
$modelOption = DB::select("select id, name from boat_child_models_options  WHERE models_options_specifications_id = $model_option_specification_id
                                        AND view = 1 order by ordering asc");
$modelData = DB::table('boat_order_child_product_trailer_option')->select('data')
               ->where(['order_id' => $input[ 'order_id' ]])->first();
$modelData = json_decode(@$modelData->data);

$modelOption = json_decode(json_encode($modelOption), true);

$newmodeloptions = [];
foreach ($modelOption as $bt) {

    $imagescount = DB::table('boat_model_options_images')->where('option_id', '=', $bt[ 'id' ])->where('is_child', '=',
        'Y')->count();
    $bt[ 'imagescount' ] = $imagescount;
    $newmodeloptions[] = $bt;
}
$modelOption = $newmodeloptions;
$i = 0;
foreach ($modelOption as $moption) {

    $model_options_id = $moption[ 'id' ];
    $modelOptionspecs = "";
    $modelOptionspecs = DB::select("select id,description,take_percent,dealer_cost,retail_price,part_number, view from boat_child_models_options_specifications
                                                WHERE child_model_options_id = $model_options_id order by ordering asc");

    foreach ($modelOptionspecs as $key => $option) {
        if ($option->view == 0) {
            $check = in_array($option->id, $modelData);
            if ($check == true) {
                $modelOptionspecs[ $key ] = $option;
            } else {
                unset($modelOptionspecs[ $key ]);
            }
        }
    }

    $newmodelOptionspecs = [];
    foreach ($modelOptionspecs as $modelOptionspec) {
        $imagescount = DB::table('boat_options_images')->where('option_id', '=',
            $modelOptionspec->id)->where('is_child', '=', 'Y')->count();
        $modelOptionspec->imagescount = $imagescount;
        $newmodelOptionspecs[] = $modelOptionspec;
    }

    $finalarray[ $i ] = $modelOption[ $i ];
    $finalarray[ $i ][ 'specs' ] = $modelOptionspecs;

    $i++;
    //dd($finalarray);
}
$formoptions = $finalarray;


$userselected = DB::table('boat_order_child_product_trailer_option')
                  ->where('order_id', $order_id)->get();


if ($userselected->isEmpty()) {

    $userselectedoptions = array();
} else {
    $userselectedoptions = json_decode($userselected[ 0 ]->data);

    $datanew = [];
    foreach ($userselectedoptions as $u) {
        $datanew[] = $u->id;
    }

    $userselectedoptions = $datanew;
}
$uselects = @json_decode($userselected[ 0 ]->data);
foreach ($formoptions

as $points) {
$show_model_child_clip_images = '';
if ($points[ 'imagescount' ] > 0) {
    $show_model_child_clip_images = '<span><a id="show-image-model-child-slider" data-item-id="' . $points[ 'id' ] . '" style="margin: 0 auto;display: inline;cursor: pointer;margin-left:20px;color:white;" ><i class="fas fa-paperclip"></i></a></span>';
}
?>
<input type="hidden" id="model_option_specification_id" value="<?= $model_option_specification_id ?>">
<thead class="thead-dark">
<tr>
    <th id="<?= $points[ "id" ] ?>" colspan="10"
        class="childheader_<?= $points[ "id" ] ?>"><?= $points[ "name" ] ?><?php echo htmlspecialchars_decode($show_model_child_clip_images) ?></th>
</tr>
<tr>
    <td></td>
    <td><strong>Description</strong></td>
    <td><strong>Part Number</strong></td>
    <td><strong>Take%</strong></td>
    <?php if ($showdealer == 1) { ?>
        <td class="text-right"><strong>Dealer Price</strong></td>
        <!--        <td class="text-right"><strong>Current Dealer Price</strong></td>-->
    <?php } ?>
    <td class="text-right"><strong>Retail Price</strong></td>
    <!--    <td class="text-right"><strong>Current Retail Price</strong></td>-->

</tr>

<?php

$specs = $points[ 'specs' ];
$normal = array_flip($userselectedoptions);
$filtered = array_filter($specs,
    function ($el) use ($normal) {
        return isset($normal[ $el->id ]);
    });


foreach ($specs as $desc) {

    $takePercent = (float)$desc->take_percent * 100;
    $retail = ($userpercentage / 100) * (float)$desc->dealer_cost;
    $retailsPercent = ($retail) + (float)($desc->dealer_cost);

    $retailDBpercent = ($retailpercent / 100) * (float)$desc->retail_price;

    $retailprice = (float)$desc->retail_price + $retailDBpercent;
    $retailsPercentold = "";
    $retailpriceold = "";

    if ($uselects) {
        foreach ($uselects as $uselect) {


            if ($uselect->id == $desc->id) {
                // $retailold = ($userpercentage / 100) * (float)$uselect->$field_name;
                $retailsPercentold = (float)($uselect->dealer_cost);

                // $retailDBpercentold = ($retailpercent / 100) * (float)$uselect->retail_price;

                $retailpriceold = (float)$uselect->retail_price;
                break;
            }

        }
    }

    $mustSelect = "Must Select 1";
    $select1Or0 = "Select 0 or 1";
    $select0OrMore = "Select 0 or more";
    $selectAtLeastOne = 'Must Select at least 1';
    $mustSelectAll = 'Must Select All';
    $childtrailers = "Manufacturer Options for Trailer (Must Select 1)";
    $child_product = "";
    $viewchild = "";
    $show_clip_child_images = '';
    if ($desc->imagescount > 0) {
        $show_clip_child_images = '<span style="float: right"><a id="show-child-image-slider" data-item-id="' . $desc->id . '" style="margin: 0 auto;display: inline;cursor: pointer" ><i class="fas fa-paperclip"></i></a></span>';
    }
    $position1 = strpos($points[ 'name' ], $mustSelect);
    if ($position1 == true) {

        if (strpos("Part Number", $desc->part_number) === false) {
            ?>


            <tr class="data-row" id="<?= $desc->id ?>">
                <td>
                    <input <?php if (count($filtered) == 0) {
                        echo "required ";
                    } ?>data-id="<?= $points[ 'id' ] ?>" type="checkbox"
                           class="check_<?= $points[ 'id' ] ?>"
                           id="<?= $desc->id ?>" value="<?= $desc->id ?>" name="childselect[]"
                        <?php if (is_array($userselectedoptions) && in_array($desc->id, $userselectedoptions)) {
                            echo "checked ";
                        }
                        echo $disabled; ?> >
                </td>
                <td><?= $desc->description ?><?= htmlspecialchars_decode($show_clip_child_images) ?><?php echo htmlspecialchars_decode($viewchild) ?></td>
                <td><?= $desc->part_number ?></td>
                <td><?= round($takePercent, 1) ?></td>
                <?php if ($showdealer == 1) { ?>
                    <!--                    <td class="text-right" id="trailer_<?= $desc->id ?>"><?php if ($retailsPercentold != "") {
                        echo "$" . number_format((float)$retailsPercentold, 2, '.', '');
                    } ?></td>-->
                    <td class="text-right" id="trailer_<?= $desc->id ?>">$<?= number_format((float)$retailsPercent, 2,
                            '.', '') ?></td>
                <?php } ?>

                <!--                <td class="text-right" id="trailer_<?= $desc->id ?>"><?php if ($retailpriceold != "") {
                    echo "$" . number_format((float)$retailpriceold, 2, '.', '');
                } ?></td>-->
                <td class="text-right" id="trailer_<?= $desc->id ?>">$<?= number_format((float)$retailprice, 2, '.',
                        '') ?></td>

            </tr>
            <?php
        }
    }
    $position2 = strpos($points[ 'name' ], $select1Or0);
    if ($position2 == true) {
        if (strpos("Part Number", $desc->part_number) === false) {
            ?>
            <tr>
                <td>
                    <input type="checkbox" class="checkSelect1or0_<?= $points[ 'id' ] ?>"
                           id="<?= $desc->id ?>"
                           value="<?= $desc->id ?>" name="childselect[]"
                        <?php if (is_array($userselectedoptions) && in_array($desc->id, $userselectedoptions)) {
                            echo "checked ";
                        }
                        echo $disabled; ?>>
                </td>
                <td><?= $desc->description ?> <?= htmlspecialchars_decode($show_clip_child_images) ?></td>
                <td><?= $desc->part_number ?></td>
                <td><?= round($takePercent, 1) ?></td>
                <?php if ($showdealer == 1) { ?>
                    <!--                    <td class="text-right" id="trailer_<?= $desc->id ?>"><?php if ($retailsPercentold != "") {
                        echo "$" . number_format((float)$retailsPercentold, 2, '.', '');
                    } ?></td>-->
                    <td class="text-right">$<?= number_format((float)$retailsPercent, 2, '.', '') ?></td>
                <?php } ?>
                <!--                <td class="text-right" id="trailer_<?= $desc->id ?>"><?php if ($retailpriceold != "") {
                    echo "$" . number_format((float)$retailpriceold, 2, '.', '');
                } ?></td>-->
                <td class="text-right">$<?= number_format((float)$retailprice, 2, '.', '') ?></td>

            </tr>
            <?php
        }
    }
    $position3 = strpos($points[ 'name' ], $select0OrMore);
    if ($position3 == true) {
        if (strpos("Part Number", $desc->part_number) === false) {
            ?>
            <tr>
                <td>
                    <input type="checkbox" class="checkoormore_<?= $points[ 'id' ] ?>"
                           id="<?= $desc->id ?>" value="<?= $desc->id ?>" name="childselect[]"
                        <?php if (is_array($userselectedoptions) && in_array($desc->id, $userselectedoptions)) {
                            echo "checked ";
                        }
                        echo $disabled; ?>>
                </td>
                <td><?= $desc->description ?> <?= htmlspecialchars_decode($show_clip_child_images) ?></td>
                <td><?= $desc->part_number ?></td>
                <td><?= round($takePercent, 1) ?></td>
                <?php if ($showdealer == 1) { ?>
                    <!--                    <td class="text-right" id="trailer_<?= $desc->id ?>"><?php if ($retailsPercentold != "") {
                        echo "$" . number_format((float)$retailsPercentold, 2, '.', '');
                    } ?></td>-->
                    <td class="text-right">$<?= number_format((float)$retailsPercent, 2, '.', '') ?></td>
                <?php } ?>

                <!--                <td class="text-right" id="trailer_<?= $desc->id ?>"><?php if ($retailpriceold != "") {
                    echo "$" . number_format((float)$retailpriceold, 2, '.', '');
                } ?></td>-->
                <td class="text-right">$<?= number_format((float)$retailprice, 2, '.', '') ?></td>

            </tr>
            <?php
        }
    }
    $position4 = strpos($points[ 'name' ], $selectAtLeastOne);
    if ($position4 == true) {
        if (strpos("Part Number", $desc->part_number) === false) {
            ?>
            <tr>
                <td>
                    <input <?php if (count($filtered) == 0) {
                        echo "required";
                    } ?> type="checkbox"
                         class="checkAtLeastOne_<?= $points[ 'id' ] ?>"
                         id="<?= $desc->id ?>" value="<?= $desc->id ?>"
                         name="childselect[]"
                        <?php if (is_array($userselectedoptions) && in_array($desc->id, $userselectedoptions)) {
                            echo "checked ";
                        }
                        echo $disabled; ?>>
                </td>
                <td><?= $desc->description ?> <?= htmlspecialchars_decode($show_clip_child_images) ?></td>
                <td><?= $desc->part_number ?></td>
                <td><?= round($takePercent, 1) ?></td>
                <?php if ($showdealer == 1) { ?>
                    <!--                    <td class="text-right" id="trailer_<?= $desc->id ?>"><?php if ($retailsPercentold != "") {
                        echo "$" . number_format((float)$retailsPercentold, 2, '.', '');
                    } ?></td>-->
                    <td class="text-right">$<?= number_format((float)$retailsPercent, 2, '.', '') ?></td>
                <?php } ?>

                <!--                <td class="text-right" id="trailer_<?= $desc->id ?>"><?php if ($retailpriceold != "") {
                    echo "$" . number_format((float)$retailpriceold, 2, '.', '');
                } ?></td>-->
                <td class="text-right">$<?= number_format((float)$retailprice, 2, '.', '') ?></td>

            </tr>
            <?php
        }
    }
    $position5 = strpos($points[ 'name' ], $mustSelectAll);
    if ($position5 == true) {
        if (strpos("Part Number", $desc->part_number) === false) {
            ?>
            <tr>
                <td>
                    <input required type="checkbox"
                           class="checkSelectAll_<?= $points[ 'id' ] ?>"
                           id="<?= $desc->id ?>" value="<?= $desc->id ?>"
                           name="childselect[]"
                        <?php if (is_array($userselectedoptions) && in_array($desc->id, $userselectedoptions)) {
                            echo "checked ";
                        }
                        echo $disabled; ?>>
                </td>
                <td><?= $desc->description ?> <?= htmlspecialchars_decode($show_clip_child_images) ?></td>
                <td><?= $desc->part_number ?></td>
                <td><?= round($takePercent, 1) ?></td>

                <?php if ($showdealer == 1) { ?>
                    <!--                    <td class="text-right" id="trailer_<?= $desc->id ?>"><?php if ($retailsPercentold != "") {
                        echo "$" . number_format((float)$retailsPercentold, 2, '.', '');
                    } ?></td>-->
                    <td class="text-right">$<?= number_format((float)$retailsPercent, 2, '.', '') ?></td>
                <?php } ?>
                <!--                <td class="text-right" id="trailer_<?= $desc->id ?>"><?php if ($retailpriceold != "") {
                    echo "$" . number_format((float)$retailpriceold, 2, '.', '');
                } ?></td>-->
                <td class="text-right">$<?= number_format((float)$retailprice, 2, '.', '') ?></td>

            </tr>
            <?php
        }
    }

}
}
}

public function GetChildProductQuote(Request $request)
{


$input = $request->all();
$order_id = $input[ 'order_id' ];
$user_id = $input[ 'user_id' ];
$model_option_specification_id = $input[ 'model_option_specification_id' ];

$showdealer = $input[ 'showdealer' ];

$usepercentage = DB::table('users')->select('*')->where('id', $user_id)->get()->first();

$orders = DB::table('boat_quote')
            ->select('mfg_status')
            ->where('order_id', $order_id)
            ->get()->first();

$disabled = '';
if ($orders->mfg_status != 'Drafted' and $orders->mfg_status != 'Ordered' and $orders->mfg_status != 'Ordered (A)' and $orders->mfg_status != 'PreProduction') {
    $disabled = '';
}

$user = Auth::user($user_id);
$boatname = $input[ 'boat_name' ];;
// Get existing boat base percentage data (stored as JSON in the database)

$product_percentage = $user->product_percentage ?? [];

$product_retail_percentage = $user->product_retail_percentage ?? [];

$boat_modules = DB::table('boat_modules')
                  ->where('name', 'LIKE', '%' . $boatname . '%')->get()->first();

$boat_id = $boat_modules->id;
$per = @$product_percentage[ $boat_id ] ?? 0;
$retailpercent = @$product_retail_percentage[ $boat_id ] ?? 0;

$userpercentage = @$per;

$user = Auth::user($user_id);

if ($user->hasPermissionTo('retail-price')) {
    $field_name = "retail_price";

} elseif ($user->hasPermissionTo('dealer-price')) {
    $field_name = "dealer_cost";

}

$finalarray = array();
$modelOption = DB::select("select id, name from boat_child_models_options  WHERE models_options_specifications_id = $model_option_specification_id
                                        AND view = 1 order by ordering asc");
$modelData = DB::table('boat_order_child_product_trailer_option')->select('data')
               ->where(['order_id' => $input[ 'order_id' ]])->first();
$modelData = json_decode(@$modelData->data);

$modelOption = json_decode(json_encode($modelOption), true);

$newmodeloptions = [];
foreach ($modelOption as $bt) {

    $imagescount = DB::table('boat_model_options_images')->where('option_id', '=', $bt[ 'id' ])->where('is_child', '=',
        'Y')->count();
    $bt[ 'imagescount' ] = $imagescount;
    $newmodeloptions[] = $bt;
}
$modelOption = $newmodeloptions;
$i = 0;
foreach ($modelOption as $moption) {

    $model_options_id = $moption[ 'id' ];
    $modelOptionspecs = "";
    $modelOptionspecs = DB::select("select id,description,take_percent,dealer_cost,retail_price,part_number, view from boat_child_models_options_specifications
                                                WHERE child_model_options_id = $model_options_id order by ordering asc");

    foreach ($modelOptionspecs as $key => $option) {
        if ($option->view == 0) {
            $check = in_array($option->id, $modelData);
            if ($check == true) {
                $modelOptionspecs[ $key ] = $option;
            } else {
                unset($modelOptionspecs[ $key ]);
            }
        }
    }

    $newmodelOptionspecs = [];
    foreach ($modelOptionspecs as $modelOptionspec) {
        $imagescount = DB::table('boat_options_images')->where('option_id', '=',
            $modelOptionspec->id)->where('is_child', '=', 'Y')->count();
        $modelOptionspec->imagescount = $imagescount;
        $newmodelOptionspecs[] = $modelOptionspec;
    }

    $finalarray[ $i ] = $modelOption[ $i ];
    $finalarray[ $i ][ 'specs' ] = $modelOptionspecs;

    $i++;
    //dd($finalarray);
}
$formoptions = $finalarray;


$userselected = DB::table('boat_quote_child_product_trailer_option')
                  ->where('order_id', $order_id)->get();


if ($userselected->isEmpty()) {

    $userselectedoptions = array();
} else {
    $userselectedoptions = json_decode($userselected[ 0 ]->data);

    $datanew = [];
    foreach ($userselectedoptions as $u) {
        $datanew[] = $u->id;
    }

    $userselectedoptions = $datanew;
}
$uselects = @json_decode($userselected[ 0 ]->data);
foreach ($formoptions

as $points) {
$show_model_child_clip_images = '';
if ($points[ 'imagescount' ] > 0) {
    $show_model_child_clip_images = '<span><a id="show-image-model-child-slider" data-item-id="' . $points[ 'id' ] . '" style="margin: 0 auto;display: inline;cursor: pointer;margin-left:20px;color:white;" ><i class="fas fa-paperclip"></i></a></span>';
}
?>
<input type="hidden" id="model_option_specification_id" value="<?= $model_option_specification_id ?>">
<thead class="thead-dark">
<tr>
    <th id="<?= $points[ "id" ] ?>" colspan="10"
        class="childheader_<?= $points[ "id" ] ?>"><?= $points[ "name" ] ?><?php echo htmlspecialchars_decode($show_model_child_clip_images) ?></th>
</tr>
<tr>
    <td></td>
    <td><strong>Description</strong></td>
    <td><strong>Part Number</strong></td>
    <td><strong>Take%</strong></td>
    <?php if ($showdealer == 1) { ?>
        <td class="text-right"><strong>Dealer Price</strong></td>
        <!--        <td class="text-right"><strong>Current Dealer Price</strong></td>-->
    <?php } ?>
    <td class="text-right"><strong>Retail Price</strong></td>
    <!--    <td class="text-right"><strong>Current Retail Price</strong></td>-->

</tr>

<?php

$specs = $points[ 'specs' ];
$normal = array_flip($userselectedoptions);
$filtered = array_filter($specs,
    function ($el) use ($normal) {
        return isset($normal[ $el->id ]);
    });


foreach ($specs as $desc) {

    $takePercent = (float)$desc->take_percent * 100;
    $retail = ($userpercentage / 100) * (float)$desc->dealer_cost;
    $retailsPercent = ($retail) + (float)($desc->dealer_cost);

    $retailDBpercent = ($retailpercent / 100) * (float)$desc->retail_price;

    $retailprice = (float)$desc->retail_price + $retailDBpercent;
    $retailsPercentold = "";
    $retailpriceold = "";

    if ($uselects) {
        foreach ($uselects as $uselect) {


            if ($uselect->id == $desc->id) {
                // $retailold = ($userpercentage / 100) * (float)$uselect->$field_name;
                $retailsPercentold = (float)($uselect->dealer_cost);

                // $retailDBpercentold = ($retailpercent / 100) * (float)$uselect->retail_price;

                $retailpriceold = (float)$uselect->retail_price;
                break;
            }

        }
    }

    $mustSelect = "Must Select 1";
    $select1Or0 = "Select 0 or 1";
    $select0OrMore = "Select 0 or more";
    $selectAtLeastOne = 'Must Select at least 1';
    $mustSelectAll = 'Must Select All';
    $childtrailers = "Manufacturer Options for Trailer (Must Select 1)";
    $child_product = "";
    $viewchild = "";
    $show_clip_child_images = '';
    if ($desc->imagescount > 0) {
        $show_clip_child_images = '<span style="float: right"><a id="show-child-image-slider" data-item-id="' . $desc->id . '" style="margin: 0 auto;display: inline;cursor: pointer" ><i class="fas fa-paperclip"></i></a></span>';
    }
    $position1 = strpos($points[ 'name' ], $mustSelect);
    if ($position1 == true) {

        if (strpos("Part Number", $desc->part_number) === false) {
            ?>


            <tr class="data-row" id="<?= $desc->id ?>">
                <td>
                    <input <?php if (count($filtered) == 0) {
                        echo "required ";
                    } ?>data-id="<?= $points[ 'id' ] ?>" type="checkbox"
                           class="check_<?= $points[ 'id' ] ?>"
                           id="<?= $desc->id ?>" value="<?= $desc->id ?>" name="childselect[]"
                        <?php if (is_array($userselectedoptions) && in_array($desc->id, $userselectedoptions)) {
                            echo "checked ";
                        }
                        echo $disabled; ?> >
                </td>
                <td><?= $desc->description ?><?= htmlspecialchars_decode($show_clip_child_images) ?><?php echo htmlspecialchars_decode($viewchild) ?></td>
                <td><?= $desc->part_number ?></td>
                <td><?= round($takePercent, 1) ?></td>
                <?php if ($showdealer == 1) { ?>
                    <!--                    <td class="text-right" id="trailer_<?= $desc->id ?>"><?php if ($retailsPercentold != "") {
                        echo "$" . number_format((float)$retailsPercentold, 2, '.', '');
                    } ?></td>-->
                    <td class="text-right" id="trailer_<?= $desc->id ?>">$<?= number_format((float)$retailsPercent, 2,
                            '.', '') ?></td>
                <?php } ?>

                <!--                <td class="text-right" id="trailer_<?= $desc->id ?>"><?php if ($retailpriceold != "") {
                    echo "$" . number_format((float)$retailpriceold, 2, '.', '');
                } ?></td>-->
                <td class="text-right" id="trailer_<?= $desc->id ?>">$<?= number_format((float)$retailprice, 2, '.',
                        '') ?></td>

            </tr>
            <?php
        }
    }
    $position2 = strpos($points[ 'name' ], $select1Or0);
    if ($position2 == true) {
        if (strpos("Part Number", $desc->part_number) === false) {
            ?>
            <tr>
                <td>
                    <input type="checkbox" class="checkSelect1or0_<?= $points[ 'id' ] ?>"
                           id="<?= $desc->id ?>"
                           value="<?= $desc->id ?>" name="childselect[]"
                        <?php if (is_array($userselectedoptions) && in_array($desc->id, $userselectedoptions)) {
                            echo "checked ";
                        }
                        echo $disabled; ?>>
                </td>
                <td><?= $desc->description ?> <?= htmlspecialchars_decode($show_clip_child_images) ?></td>
                <td><?= $desc->part_number ?></td>
                <td><?= round($takePercent, 1) ?></td>
                <?php if ($showdealer == 1) { ?>
                    <!--                    <td class="text-right" id="trailer_<?= $desc->id ?>"><?php if ($retailsPercentold != "") {
                        echo "$" . number_format((float)$retailsPercentold, 2, '.', '');
                    } ?></td>-->
                    <td class="text-right">$<?= number_format((float)$retailsPercent, 2, '.', '') ?></td>
                <?php } ?>
                <!--                <td class="text-right" id="trailer_<?= $desc->id ?>"><?php if ($retailpriceold != "") {
                    echo "$" . number_format((float)$retailpriceold, 2, '.', '');
                } ?></td>-->
                <td class="text-right">$<?= number_format((float)$retailprice, 2, '.', '') ?></td>

            </tr>
            <?php
        }
    }
    $position3 = strpos($points[ 'name' ], $select0OrMore);
    if ($position3 == true) {
        if (strpos("Part Number", $desc->part_number) === false) {
            ?>
            <tr>
                <td>
                    <input type="checkbox" class="checkoormore_<?= $points[ 'id' ] ?>"
                           id="<?= $desc->id ?>" value="<?= $desc->id ?>" name="childselect[]"
                        <?php if (is_array($userselectedoptions) && in_array($desc->id, $userselectedoptions)) {
                            echo "checked ";
                        }
                        echo $disabled; ?>>
                </td>
                <td><?= $desc->description ?> <?= htmlspecialchars_decode($show_clip_child_images) ?></td>
                <td><?= $desc->part_number ?></td>
                <td><?= round($takePercent, 1) ?></td>
                <?php if ($showdealer == 1) { ?>
                    <!--                    <td class="text-right" id="trailer_<?= $desc->id ?>"><?php if ($retailsPercentold != "") {
                        echo "$" . number_format((float)$retailsPercentold, 2, '.', '');
                    } ?></td>-->
                    <td class="text-right">$<?= number_format((float)$retailsPercent, 2, '.', '') ?></td>
                <?php } ?>

                <!--                <td class="text-right" id="trailer_<?= $desc->id ?>"><?php if ($retailpriceold != "") {
                    echo "$" . number_format((float)$retailpriceold, 2, '.', '');
                } ?></td>-->
                <td class="text-right">$<?= number_format((float)$retailprice, 2, '.', '') ?></td>

            </tr>
            <?php
        }
    }
    $position4 = strpos($points[ 'name' ], $selectAtLeastOne);
    if ($position4 == true) {
        if (strpos("Part Number", $desc->part_number) === false) {
            ?>
            <tr>
                <td>
                    <input <?php if (count($filtered) == 0) {
                        echo "required";
                    } ?> type="checkbox"
                         class="checkAtLeastOne_<?= $points[ 'id' ] ?>"
                         id="<?= $desc->id ?>" value="<?= $desc->id ?>"
                         name="childselect[]"
                        <?php if (is_array($userselectedoptions) && in_array($desc->id, $userselectedoptions)) {
                            echo "checked ";
                        }
                        echo $disabled; ?>>
                </td>
                <td><?= $desc->description ?> <?= htmlspecialchars_decode($show_clip_child_images) ?></td>
                <td><?= $desc->part_number ?></td>
                <td><?= round($takePercent, 1) ?></td>
                <?php if ($showdealer == 1) { ?>
                    <!--                    <td class="text-right" id="trailer_<?= $desc->id ?>"><?php if ($retailsPercentold != "") {
                        echo "$" . number_format((float)$retailsPercentold, 2, '.', '');
                    } ?></td>-->
                    <td class="text-right">$<?= number_format((float)$retailsPercent, 2, '.', '') ?></td>
                <?php } ?>

                <!--                <td class="text-right" id="trailer_<?= $desc->id ?>"><?php if ($retailpriceold != "") {
                    echo "$" . number_format((float)$retailpriceold, 2, '.', '');
                } ?></td>-->
                <td class="text-right">$<?= number_format((float)$retailprice, 2, '.', '') ?></td>

            </tr>
            <?php
        }
    }
    $position5 = strpos($points[ 'name' ], $mustSelectAll);
    if ($position5 == true) {
        if (strpos("Part Number", $desc->part_number) === false) {
            ?>
            <tr>
                <td>
                    <input required type="checkbox"
                           class="checkSelectAll_<?= $points[ 'id' ] ?>"
                           id="<?= $desc->id ?>" value="<?= $desc->id ?>"
                           name="childselect[]"
                        <?php if (is_array($userselectedoptions) && in_array($desc->id, $userselectedoptions)) {
                            echo "checked ";
                        }
                        echo $disabled; ?>>
                </td>
                <td><?= $desc->description ?> <?= htmlspecialchars_decode($show_clip_child_images) ?></td>
                <td><?= $desc->part_number ?></td>
                <td><?= round($takePercent, 1) ?></td>

                <?php if ($showdealer == 1) { ?>
                    <!--                    <td class="text-right" id="trailer_<?= $desc->id ?>"><?php if ($retailsPercentold != "") {
                        echo "$" . number_format((float)$retailsPercentold, 2, '.', '');
                    } ?></td>-->
                    <td class="text-right">$<?= number_format((float)$retailsPercent, 2, '.', '') ?></td>
                <?php } ?>
                <!--                <td class="text-right" id="trailer_<?= $desc->id ?>"><?php if ($retailpriceold != "") {
                    echo "$" . number_format((float)$retailpriceold, 2, '.', '');
                } ?></td>-->
                <td class="text-right">$<?= number_format((float)$retailprice, 2, '.', '') ?></td>

            </tr>
            <?php
        }
    }

}
}
}

public function StoreChildProduct(Request $request)
{

    if ($request->ajax()) {

        $input = $request->all();

        $child_products = $input[ 'child_product' ];
        $order_id = $input[ 'order_id' ];
        $user_id = $input[ 'user_id' ];

        $model_option_specification_id = $input[ 'model_option_specification_id' ];

        $user = Auth::user($user_id);

        if ($user->hasPermissionTo('retail-price')) {
            $field_name = "retail_price";

        } elseif ($user->hasPermissionTo('dealer-price')) {
            $field_name = "dealer_cost";

        }

        $per = $input[ 'user_percentage' ];

        $retailper = $input[ 'user_retail_percentage' ];

        $userselect = $input[ 'child_product' ];
        $is_present = DB::table('boat_order_child_product_trailer_option')
                        ->where('order_id', $order_id)->get();


        $userselectedordersfromdb = @json_decode($is_present[ 0 ]->data);

        if ($userselectedordersfromdb) {
            $datanew = [];
            foreach ($userselectedordersfromdb as $u) {
                $datanew[] = $u->id;
            }
            $userselectedordersfromdb = $datanew;
        }
        //$newspecs = array_diff($userselect, $userselectedordersfromdb);


        $selecteduseroptions = [];
        $modelidsdb = [];
        $pricewithdata = [];

        $queryForBasePrice = DB::table('boat_models_options_specifications')->select('*')->where('id',
            $model_option_specification_id)->first();

        $base_price = $queryForBasePrice->dealer_cost;

        $final_base_price = ($per / 100) * $base_price;

        $dealerbaseprice = $base_price + $final_base_price;

        $base_priceretail = $queryForBasePrice->retail_price;

        $final_base_price_retail = ($retailper / 100) * $base_priceretail;

        $retailbaseprice = $base_priceretail + $final_base_price_retail;

        foreach ($userselect as $usersel) {

            $pwithd = [];
            $priceDB = DB::table('boat_child_models_options_specifications')
                         ->select('*')->where('id',
                    $usersel)->get()->first();

            $pwithd[ 'id' ] = $usersel;
            $pwithd[ 'base_price_dealer' ] = $dealerbaseprice;
            $pwithd[ 'base_price_retail' ] = $retailbaseprice;

            $dealerpercent = ($per / 100) * (float)$priceDB->dealer_cost;

            $dealerprice = ((float)$priceDB->dealer_cost + $dealerpercent);

            $retailpercent = ($retailper / 100) * (float)$priceDB->retail_price;

            $retailprice = ((float)$priceDB->retail_price + $retailpercent);

            $pwithd[ 'retail_price' ] = $retailprice;
            $pwithd[ 'dealer_cost' ] = $dealerprice;

            $pricewithdata[] = $pwithd;
            if ($per >= 0) {

                $priceDBpercent = ($per / 100) * $priceDB->dealer_cost;

                $newprice = (float)($priceDB->dealer_cost + $priceDBpercent);
                $this->userPrice += $newprice;

                if (is_array($userselectedordersfromdb) && in_array($usersel, $userselectedordersfromdb)) {

                    //Do nothing
                    $modelidsdb[] = $priceDB->child_model_options_id;

                } else {
                    $selectedoptions[ 'model_id' ] = $priceDB->child_model_options_id;
                    $selectedoptions[ 'description' ] = $priceDB->description;
                    $selectedoptions[ 'spec_id' ] = $priceDB->id;

                    $selecteduseroptions[] = $selectedoptions;
                }


            }
        }

        $groupselected = array();

        foreach ($selecteduseroptions as $value) {
            $groupselected[ $value[ 'model_id' ] ][] = $value;
        }


        $final = (float)($this->userPrice + $base_price + $final_base_price);

        $addedspecs = '';
        $changedorderspec = '';

        foreach ($groupselected as $gselect) {

            $modelsnameoption = DB::table('boat_child_models_options')->select('name')->where('id',
                $gselect[ 0 ][ 'model_id' ])->first();
            $modelname = str_replace("Manufacturer Options for", "", $modelsnameoption->name);
            $modelname = str_replace("(Must Select 1)", "", $modelname);
            $modelname = str_replace("(Must Select 1)", "", $modelname);
            $modelname = str_replace("(Select 0 or more)", "", $modelname);
            $modelname = str_replace("(Select 0 or 1)", "", $modelname);
            $modelname = str_replace("(Must Select at least 1)", "", $modelname);


            foreach ($gselect as $gs) {


                if (in_array($gs[ 'model_id' ], $modelidsdb)) {

                    $changedorderspec .= " Modified <b>$modelname</b> To ";
                    $changedorderspec .= $gs[ 'description' ] . ", <br />";

                } else {
                    $addedspecs .= " Added <b>$modelname</b> with Option Selected: ";
                    $addedspecs .= '<b>' . $gs[ 'description' ] . ",</b> <br />";
                }
            }

            $addedspecs .= "<br /><br />";
        }
        $name = Auth::user()->name;

        $log = $name . " Updated <b>Boat Order ID: " . $order_id . "</b><br />
                $addedspecs <br />$changedorderspec<br>";

        $dcid = DB::table('boat_order')
                  ->where('order_id', $order_id)
                  ->first();

        if ($is_present->isEmpty()) {
            $data = [

                'order_id'               => $order_id,
                'user_id'                => $user_id,
                'child_model_options_id' => $model_option_specification_id,
                // 'data'                   => json_encode($child_products),
                'data'                   => json_encode($pricewithdata),
                'total_amount'           => $final,
                'created_at'             => date('Y-m-d H:i:s'),
                'updated_at'             => date('Y-m-d H:i:s'),
            ];

            //return $data;
            $db = DB::table('boat_order_child_product_trailer_option')->insertGetId($data);
        } else {

            $data = [

                'child_model_options_id' => $model_option_specification_id,
                // 'data'                   => json_encode($child_products),
                'data'                   => json_encode($pricewithdata),
                'total_amount'           => $final,
                'updated_at'             => date('Y-m-d H:i:s'),
            ];

            $updatetrailer = DB::table('boat_order_child_product_trailer_option')->where('order_id',
                $order_id)->update($data);

        }

        \OrderLogActivity::OrderaddToLog($log, $type = 'order', $order_id, $dcid->dc_id);

        NotificationMessageCenter::adminNotification(Auth::id(), $order_id, 'boat', $log);

        return response()->json('$' . $final);

    }


}

public function StoreChildProductquote(Request $request)
{

    if ($request->ajax()) {

        $input = $request->all();

        $child_products = $input[ 'child_product' ];
        $order_id = $input[ 'order_id' ];
        $user_id = $input[ 'user_id' ];

        $model_option_specification_id = $input[ 'model_option_specification_id' ];

        $user = Auth::user($user_id);

        if ($user->hasPermissionTo('retail-price')) {
            $field_name = "retail_price";

        } elseif ($user->hasPermissionTo('dealer-price')) {
            $field_name = "dealer_cost";

        }

        $per = $input[ 'user_percentage' ];

        $retailper = $input[ 'user_retail_percentage' ];

        $userselect = $input[ 'child_product' ];
        $is_present = DB::table('boat_quote_child_product_trailer_option')
                        ->where('order_id', $order_id)->get();


        $userselectedordersfromdb = @json_decode($is_present[ 0 ]->data);

        if ($userselectedordersfromdb) {
            $datanew = [];
            foreach ($userselectedordersfromdb as $u) {
                $datanew[] = $u->id;
            }
            $userselectedordersfromdb = $datanew;
        }
        //$newspecs = array_diff($userselect, $userselectedordersfromdb);


        $selecteduseroptions = [];
        $modelidsdb = [];
        $pricewithdata = [];

        $queryForBasePrice = DB::table('boat_models_options_specifications')->select('*')->where('id',
            $model_option_specification_id)->first();

        $base_price = $queryForBasePrice->dealer_cost;

        $final_base_price = ($per / 100) * $base_price;

        $dealerbaseprice = $base_price + $final_base_price;

        $base_priceretail = $queryForBasePrice->retail_price;

        $final_base_price_retail = ($retailper / 100) * $base_priceretail;

        $retailbaseprice = $base_priceretail + $final_base_price_retail;

        foreach ($userselect as $usersel) {

            $pwithd = [];
            $priceDB = DB::table('boat_child_models_options_specifications')
                         ->select('*')->where('id',
                    $usersel)->get()->first();

            $pwithd[ 'id' ] = $usersel;
            $pwithd[ 'base_price_dealer' ] = $dealerbaseprice;
            $pwithd[ 'base_price_retail' ] = $retailbaseprice;

            $dealerpercent = ($per / 100) * (float)$priceDB->dealer_cost;

            $dealerprice = ((float)$priceDB->dealer_cost + $dealerpercent);

            $retailpercent = ($retailper / 100) * (float)$priceDB->retail_price;

            $retailprice = ((float)$priceDB->retail_price + $retailpercent);

            $pwithd[ 'retail_price' ] = $retailprice;
            $pwithd[ 'dealer_cost' ] = $dealerprice;

            $pricewithdata[] = $pwithd;
            if ($per >= 0) {

                $priceDBpercent = ($per / 100) * $priceDB->dealer_cost;

                $newprice = (float)($priceDB->dealer_cost + $priceDBpercent);
                $this->userPrice += $newprice;

                if (is_array($userselectedordersfromdb) && in_array($usersel, $userselectedordersfromdb)) {

                    //Do nothing
                    $modelidsdb[] = $priceDB->child_model_options_id;

                } else {
                    $selectedoptions[ 'model_id' ] = $priceDB->child_model_options_id;
                    $selectedoptions[ 'description' ] = $priceDB->description;
                    $selectedoptions[ 'spec_id' ] = $priceDB->id;

                    $selecteduseroptions[] = $selectedoptions;
                }


            }
        }

        $groupselected = array();

        foreach ($selecteduseroptions as $value) {
            $groupselected[ $value[ 'model_id' ] ][] = $value;
        }


        $final = (float)($this->userPrice + $base_price + $final_base_price);

        $addedspecs = '';
        $changedorderspec = '';

        foreach ($groupselected as $gselect) {

            $modelsnameoption = DB::table('boat_child_models_options')->select('name')->where('id',
                $gselect[ 0 ][ 'model_id' ])->first();
            $modelname = str_replace("Manufacturer Options for", "", $modelsnameoption->name);
            $modelname = str_replace("(Must Select 1)", "", $modelname);
            $modelname = str_replace("(Must Select 1)", "", $modelname);
            $modelname = str_replace("(Select 0 or more)", "", $modelname);
            $modelname = str_replace("(Select 0 or 1)", "", $modelname);
            $modelname = str_replace("(Must Select at least 1)", "", $modelname);


            foreach ($gselect as $gs) {


                if (in_array($gs[ 'model_id' ], $modelidsdb)) {

                    $changedorderspec .= " Modified <b>$modelname</b> To ";
                    $changedorderspec .= $gs[ 'description' ] . ", <br />";

                } else {
                    $addedspecs .= " Added <b>$modelname</b> with Option Selected: ";
                    $addedspecs .= '<b>' . $gs[ 'description' ] . ",</b> <br />";
                }
            }

            $addedspecs .= "<br /><br />";
        }
        $name = Auth::user()->name;

        $log = $name . " Updated <b>Boat Quote ID: " . $order_id . "</b><br />
                $addedspecs <br />$changedorderspec<br>";

        $dcid = DB::table('boat_quote')
                  ->where('order_id', $order_id)
                  ->first();

        if ($is_present->isEmpty()) {
            $data = [

                'order_id'               => $order_id,
                'user_id'                => $user_id,
                'child_model_options_id' => $model_option_specification_id,
                // 'data'                   => json_encode($child_products),
                'data'                   => json_encode($pricewithdata),
                'total_amount'           => $final,
                'created_at'             => date('Y-m-d H:i:s'),
                'updated_at'             => date('Y-m-d H:i:s'),
            ];

            //return $data;
            $db = DB::table('boat_quote_child_product_trailer_option')->insertGetId($data);
        } else {

            $data = [

                'child_model_options_id' => $model_option_specification_id,
                // 'data'                   => json_encode($child_products),
                'data'                   => json_encode($pricewithdata),
                'total_amount'           => $final,
                'updated_at'             => date('Y-m-d H:i:s'),
            ];

            $updatetrailer = DB::table('boat_quote_child_product_trailer_option')->where('order_id',
                $order_id)->update($data);

        }

        \OrderLogActivity::OrderaddToLog($log, $type = 'order', $order_id, $dcid->dc_id);

        NotificationMessageCenter::adminNotification(Auth::id(), $order_id, 'boat', $log);

        return response()->json('$' . $final);

    }


}


public function CustomBoatItems(Request $request)
{
    if ($request->ajax()) {

        $input = $request->all();

        $data = array(
            'order_id'    => $request->order_id,
            'user_id'     => Auth::id(),
            'description' => $request->descnew,
            'price'       => $request->price,
            'part_number' => $request->partnew,
            'created_at'  => Carbon::now(),
            'updated_at'  => Carbon::now(),
        );
        $insertcustomid = DB::table('boat_order_custom_items')->insertGetId($data);

        $addeditems = "Added New Items Description: " . $request->descnew . "<br /> Price: " . $request->price . "<br/>Part Number: $request->partnew";

        $name = Auth::user()->name;

        $log = $name . " Added New Boat items to <b>Boat Order ID: " . $request->order_id . "</b><br />$addeditems <br>";

        $dcid = DB::table('boat_order')
                  ->where('order_id', $request->order_id)
                  ->first();

        \OrderLogActivity::OrderaddToLog($log, $type = 'order', $request->order_id, $dcid->dc_id);

        $toappend = '<tr class="data-row row1" data-id="' . $insertcustomid . '" id="specs_' . $insertcustomid . '">
                            <td class="align-middle" style="text-align: center;">
                            <a href="javascript:;" id="edit-miscellaneous-item" data-item-id="' . $insertcustomid . '" style="margin: 0 auto;display: inline;cursor: pointer" title="Edit Custom"><i class="fas fa-edit"></i></a>&nbsp;&nbsp;&nbsp;
                            <a id="delete-custom-item" data-item-id="' . $insertcustomid . '" style="margin: 0 auto;display: inline;color:red;cursor: pointer;" title="Delete" ><i class="fas fa-trash"></i></a></td>

                            <td class="align-middle description">' . $request->descnew . '</td>
                             <td width="5%"><strong></strong></td>
                            <td class="align-middle dealer text-right">$' . number_format((float)$request->price, 2,
                '.', '') . '</td>
       <td class="align-middle part">' . $request->partnew . '</td>

                            </tr>';

        return response()->json($toappend);
    }


}

public function CustomQuoteItems(Request $request)
{
    if ($request->ajax()) {

        $input = $request->all();

        $data = array(
            'order_id'    => $request->order_id,
            'user_id'     => Auth::id(),
            'description' => $request->descnew,
            'price'       => $request->price,
            'part_number' => $request->partnew,
            'created_at'  => Carbon::now(),
            'updated_at'  => Carbon::now(),
        );
        $insertcustomid = DB::table('boat_quote_custom_items')->insertGetId($data);

        $addeditems = "Added New Items Description: " . $request->descnew . "<br /> Price: " . $request->price . "<br/>Part Number: $request->partnew";

        $name = Auth::user()->name;

        $log = $name . " Added New Boat items to <b>Boat Quote ID: " . $request->order_id . "</b><br />$addeditems <br>";

        $dcid = DB::table('boat_quote')
                  ->where('order_id', $request->order_id)
                  ->first();

        \OrderLogActivity::OrderaddToLog($log, $type = 'order', $request->order_id, $dcid->dc_id);

        $toappend = '<tr class="data-row row1" data-id="' . $insertcustomid . '" id="specs_' . $insertcustomid . '">
                            <td class="align-middle" style="text-align: center;">
                            <a href="javascript:;" id="edit-miscellaneous-item" data-item-id="' . $insertcustomid . '" style="margin: 0 auto;display: inline;cursor: pointer" title="Edit Custom"><i class="fas fa-edit"></i></a>&nbsp;&nbsp;&nbsp;
                            <a id="delete-custom-item" data-item-id="' . $insertcustomid . '" style="margin: 0 auto;display: inline;color:red;cursor: pointer;" title="Delete" ><i class="fas fa-trash"></i></a></td>

                            <td class="align-middle description">' . $request->descnew . '</td>
                             <td width="5%"><strong></strong></td>
                            <td class="align-middle dealer text-right">$' . number_format((float)$request->price, 2,
                '.', '') . '</td>
       <td class="align-middle part">' . $request->partnew . '</td>

                            </tr>';

        return response()->json($toappend);
    }


}

public function CustomBoatItemsDelete(Request $request)
{

    if ($request->ajax()) {

        $name = Auth::user()->name;
        $log = $name . " Deleted Boat Items <b>$request->desc</b> From Order ID " . $request->order_id . "</b> By User ID: " . Auth::id();
        \LogActivity::addToLog($log, $type = 'boat');

        DB::table('boat_order_custom_items')
          ->where('id', $request->boat_item_id)
          ->delete();

        return response()->json($request);
    }

}

public function ConvertoInvoice(Request $request)
{

    if ($request->ajax()) {


        $input = $request->all();

        $order_id = $input[ 'order_id' ];

        $quote = DB::table('boat_quote')
                   ->where('order_id', $order_id)
                   ->first();


        $data = [
            'mfg_status'   => "Drafted",
            'mfg'          => $quote->mfg,
            'year'         => $quote->year,
            'model'        => $quote->model,
            'model_id'     => $quote->model_id,
            'color'        => $quote->color,
            'engine'       => $quote->engine,
            'user_id'      => $quote->user_id,
            //  'data'         => json_encode($input[ 'data' ]),
            'data'         => $quote->data,
            'status'       => $quote->status,
            'total_amount' => $quote->total_amount,
            'unique_id'    => $quote->unique_id,
            'po'           => $quote->po,
            'ordered_by'   => date('Y-m-d H:i:s'),
            'created_at'   => date('Y-m-d H:i:s'),
            'updated_at'   => date('Y-m-d H:i:s'),
        ];

        //return $data;
        $db = DB::table('boat_order')->insertGetId($data);

        $invoice = [
            'order_id'   => $db,
            'user_id'    => Auth::id(),
            'amount'     => $quote->total_amount,
            'due_at'     => date('Y-m-d H:i:s'),
            'paid_at'    => date('Y-m-d H:i:s'),
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        $dbInvoice = DB::table('invoices')->insertGetId($invoice);

        $dbInvoiceAgain = DB::table('boat_order')->where('order_id', $db)->update(['invoice' => $dbInvoice]);

        $quotecustoms = DB::table('boat_quote_custom_items')
                          ->where('order_id', $order_id)
                          ->get()->toArray();

        foreach ($quotecustoms as $quotecustom) {
            $data = array(
                'order_id'    => $db,
                'user_id'     => $quotecustom->user_id,
                'description' => $quotecustom->description,
                'price'       => $quotecustom->price,
                'part_number' => $quotecustom->part_number,
                'created_at'  => Carbon::now(),
                'updated_at'  => Carbon::now(),
            );
            $insertcustomid = DB::table('boat_order_custom_items')->insertGetId($data);
        }

        $quotechild = DB::table('boat_quote_child_product_trailer_option')
                        ->where('order_id', $order_id)
                        ->first();

        if ($quotechild) {
            $data = [

                'order_id'               => $db,
                'user_id'                => $quotechild->user_id,
                'child_model_options_id' => $quotechild->child_model_options_id,
                // 'data'                   => json_encode($child_products),
                'data'                   => $quotechild->data,
                'total_amount'           => $quotechild->total_amount,
                'created_at'             => date('Y-m-d H:i:s'),
                'updated_at'             => date('Y-m-d H:i:s'),
            ];


            //return $data;
            $dbchild = DB::table('boat_order_child_product_trailer_option')->insertGetId($data);
        }
        $moveto = [
            'moved_to'   => 1,
            'updated_at' => date('Y-m-d H:i:s'),

        ];
        $generalnotes = [
            'type'       => 'boat',
            'updated_at' => date('Y-m-d H:i:s'),

        ];
        $gnotes = DB::table('boat_notes')->where('order_id', $order_id)->update($generalnotes);

        $move = DB::table('boat_quote')->where('order_id', $order_id)->update($moveto);

        $check = \request()->session()->flash('success',
            'QO' . $order_id . ' has been successfully converted to BO' . $db);

        return response()->json($request);
    }

}



public function CustomQuoteItemsDelete(Request $request)
{

    if ($request->ajax()) {

        $name = Auth::user()->name;
        $log = $name . " Deleted Boat Items <b>$request->desc</b> From Quote ID " . $request->order_id . "</b> By User ID: " . Auth::id();
        \LogActivity::addToLog($log, $type = 'boat');

        DB::table('boat_quote_custom_items')
          ->where('id', $request->boat_item_id)
          ->delete();

        return response()->json($request);
    }

}



public function UpdateoldOrdersFormat()
{
    $allorders = DB::table('boat_order')
                   ->select('*')
        // ->orderBy('order_id', 'desc')
                   ->get()
                   ->toArray();


    foreach ($allorders as $allorder) {

        $percentage = DB::table('users')->select('*')->where('id', $allorder->user_id)->first();

        $boatname = $allorder->mfg;
        $per = 0;
        $retailper = 0;

        // Get existing boat base percentage data (stored as JSON in the database)

        $product_percentage = $user->product_percentage ?? [];

        $product_retail_percentage = $user->product_retail_percentage ?? [];

        $boat_modules = DB::table('boat_modules')
                          ->where('name', 'LIKE', '%' . $boatname . '%')->get()->first();

        $boat_id = $boat_modules->id;
        $per = @$product_percentage[ $boat_id ] ?? 0;
        $retailper = @$product_retail_percentage[ $boat_id ] ?? 0;


        $user_id = $allorder->user_id;
        $permisson = DB::select("SELECT R.name AS RoleName ,P.id As PermissionID, P.name AS PermissionName FROM model_has_roles ur INNER JOIN roles R on ur.role_id = R.id INNER JOIN role_has_permissions rp on R.id = rp.role_id INNER JOIN permissions P on rp.Permission_id = P.id WHERE ur.model_id = $user_id and (P.name = 'retail-price' or P.name = 'dealer-price');");

        $user_permission = @$permisson[ 0 ]->PermissionName;


        if ($user_permission == "retail-price") {

            $field_name = "retail_price";
            $baseFieldName = "retail_price";

        } elseif ($user_permission == "dealer-price") {

            $field_name = "dealer_cost";
            $baseFieldName = "dealer_price";
        }

        $model_id = $allorder->model_id;
        $userselectedordersfromdb = json_decode($allorder->data);
        // print_r($userselectedordersfromdb);
        $cid = 0;
        if (@$userselectedordersfromdb[ 0 ]->id == "") {
            $cid = 1;
        }

        // echo ($cid) . "--------------------\n";
        if ($cid == 1) {

            $queryForBasePrice = DB::table('boat_models')->select('*')->where('id', $model_id)->first();

            $base_price = @$queryForBasePrice->$baseFieldName;

            $final_base_price = ($per / 100) * $base_price;

            $dbaseprice = $base_price + $final_base_price;


            $base_priceretail = @$queryForBasePrice->retail_price;

            $final_base_price_retail = ($retailper / 100) * $base_priceretail;

            $retailbaseprice = $base_priceretail + $final_base_price_retail;
            $pricewithdata = [];
            $this->userPrice = 0;
            foreach ($userselectedordersfromdb as $usersel) {


                $pwithd = [];

                $priceDB = DB::table('boat_models_options_specifications')
                             ->select('*')->where('id',
                        $usersel)->get()->first();

                $pwithd[ 'id' ] = $usersel;

                $pwithd[ 'base_price_dealer' ] = number_format((float)$dbaseprice, 2, '.', '');
                $pwithd[ 'base_price_retail' ] = number_format((float)$retailbaseprice, 2, '.', '');

                $dealerpercent = ($per / 100) * (float)@$priceDB->dealer_cost;

                $dealerprice = ((float)@$priceDB->dealer_cost + $dealerpercent);

                $retailpercent = ($retailper / 100) * (float)@$priceDB->retail_price;

                $retailprice = ((float)@$priceDB->retail_price + $retailpercent);

                $pwithd[ 'retail_price' ] = number_format((float)$retailprice, 2, '.', '');
                $pwithd[ 'dealer_cost' ] = number_format((float)$dealerprice, 2, '.', '');
                $pricewithdata[] = $pwithd;

                $this->userPrice += $dealerprice;

            }

            $final = (float)($this->userPrice + $base_price + $final_base_price);

            $data = [
                'data'         => json_encode($pricewithdata),
                'total_amount' => $final,
                'updated_at'   => date('Y-m-d H:i:s'),
            ];
            //  print_r($data);
            $db = DB::table('boat_order')->where('order_id', $allorder->order_id)->update($data);

        }
        $childproduct = DB::table('boat_order_child_product_trailer_option')
                          ->select('*')
                          ->where('order_id', $allorder->order_id)
                          ->first();

        if ($childproduct) {
            echo $allorder->order_id;
            $childfromdb = json_decode(@$childproduct->data);
            $chid = 0;
            if (@$childfromdb[ 0 ]->id == "") {
                $chid = 1;
            }

            echo ($chid) . "--------------------\n";
            if ($chid == 1) {

                $model_option_id = $childproduct->child_model_options_id;

                $pricewithdata = [];

                $queryForBasePrice = DB::table('boat_models_options_specifications')->select('*')->where('id',
                    $model_option_id)->first();

                $base_price = @$queryForBasePrice->$field_name;

                $final_base_price = ($per / 100) * $base_price;

                $dealerbaseprice = $base_price + $final_base_price;

                $base_priceretail = @$queryForBasePrice->retail_price;

                $final_base_price_retail = ($retailper / 100) * $base_priceretail;

                $retailbaseprice = $base_priceretail + $final_base_price_retail;
                $this->userPrice = 0;

                foreach ($childfromdb as $usersel) {

                    $pwithd = [];
                    $priceDB = DB::table('boat_child_models_options_specifications')
                                 ->select('*')->where('id',
                            $usersel)->get()->first();

                    $pwithd[ 'id' ] = $usersel;
                    $pwithd[ 'base_price_dealer' ] = number_format((float)$dbaseprice, 2, '.', '');
                    $pwithd[ 'base_price_retail' ] = number_format((float)$retailbaseprice, 2, '.', '');

                    $dealerpercent = ($per / 100) * (float)@$priceDB->dealer_cost;

                    $dealerprice = ((float)@$priceDB->dealer_cost + $dealerpercent);

                    $retailpercent = ($retailper / 100) * (float)@$priceDB->retail_price;

                    $retailprice = ((float)@$priceDB->retail_price + $retailpercent);

                    $pwithd[ 'retail_price' ] = number_format((float)$retailprice, 2, '.', '');
                    $pwithd[ 'dealer_cost' ] = number_format((float)$dealerprice, 2, '.', '');

                    $pricewithdata[] = $pwithd;
                    $this->userPrice += $dealerprice;

                }

                $finalchild = (float)($this->userPrice + $base_price + $final_base_price);

                $datachild = [

                    'data'         => json_encode($pricewithdata),
                    'total_amount' => $finalchild,
                    'updated_at'   => date('Y-m-d H:i:s'),
                ];
                print_r($datachild);

                $updatetrailer = DB::table('boat_order_child_product_trailer_option')->where('order_id',
                    $allorder->order_id)->update($datachild);


            }

        }
    }


}

public function UpdateChildTrailers()
{

    $allorders = DB::table('boat_order')
                   ->select('*')
        // ->orderBy('order_id', 'desc')
                   ->get()
                   ->toArray();

    foreach ($allorders as $allorder) {

        $percentage = DB::table('users')->select('*')->where('id', $allorder->user_id)->first();

        $boatname = $allorder->mfg;
        $per = 0;
        $retailper = 0;
        $user_id = $allorder->user_id;
        $user = Auth::user($user_id);
        // Get existing boat base percentage data (stored as JSON in the database)

        $product_percentage = $user->product_percentage ?? [];

        $product_retail_percentage = $user->product_retail_percentage ?? [];

        $boat_modules = DB::table('boat_modules')
                          ->where('name', 'LIKE', '%' . $boatname . '%')->get()->first();

        $boat_id = $boat_modules->id;
        $per = @$product_percentage[ $boat_id ] ?? 0;
        $retailper = @$product_retail_percentage[ $boat_id ] ?? 0;


        $permisson = DB::select("SELECT R.name AS RoleName ,P.id As PermissionID, P.name AS PermissionName FROM model_has_roles ur INNER JOIN roles R on ur.role_id = R.id INNER JOIN role_has_permissions rp on R.id = rp.role_id INNER JOIN permissions P on rp.Permission_id = P.id WHERE ur.model_id = $user_id and (P.name = 'retail-price' or P.name = 'dealer-price');");

        $user_permission = @$permisson[ 0 ]->PermissionName;


        if ($user_permission == "retail-price") {

            $field_name = "retail_price";
            $baseFieldName = "retail_price";

        } elseif ($user_permission == "dealer-price") {

            $field_name = "dealer_cost";
            $baseFieldName = "dealer_price";
        }
        $childproduct = DB::table('boat_order_child_product_trailer_option')
                          ->select('*')
                          ->where('order_id', $allorder->order_id)
                          ->first();

        if ($childproduct) {
            echo $allorder->order_id;
            $childfromdb = json_decode(@$childproduct->data);


            $model_option_id = $childproduct->child_model_options_id;

            $pricewithdata = [];

            $queryForBasePrice = DB::table('boat_models_options_specifications')->select('*')->where('id',
                $model_option_id)->first();

            $base_price = @$queryForBasePrice->$field_name;

            $final_base_price = ($per / 100) * $base_price;

            $dealerbaseprice = $base_price + $final_base_price;

            $base_priceretail = @$queryForBasePrice->retail_price;

            $final_base_price_retail = ($retailper / 100) * $base_priceretail;

            $retailbaseprice = $base_priceretail + $final_base_price_retail;
            $this->userPrice = 0;

            foreach ($childfromdb as $usersel) {

                $pwithd = [];
                $priceDB = DB::table('boat_child_models_options_specifications')
                             ->select('*')->where('id',
                        $usersel->id)->get()->first();

                $pwithd[ 'id' ] = $usersel->id;
                $pwithd[ 'base_price_dealer' ] = number_format((float)$dealerbaseprice, 2, '.', '');
                $pwithd[ 'base_price_retail' ] = number_format((float)$retailbaseprice, 2, '.', '');

                $dealerpercent = ($per / 100) * (float)@$priceDB->dealer_cost;

                $dealerprice = ((float)@$priceDB->dealer_cost + $dealerpercent);

                $retailpercent = ($retailper / 100) * (float)@$priceDB->retail_price;

                $retailprice = ((float)@$priceDB->retail_price + $retailpercent);

                $pwithd[ 'retail_price' ] = number_format((float)$retailprice, 2, '.', '');
                $pwithd[ 'dealer_cost' ] = number_format((float)$dealerprice, 2, '.', '');

                $pricewithdata[] = $pwithd;
                $this->userPrice += $dealerprice;

            }

            $finalchild = (float)($this->userPrice + $base_price + $final_base_price);

            $datachild = [

                'data'         => json_encode($pricewithdata),
                'total_amount' => $finalchild,
                'updated_at'   => date('Y-m-d H:i:s'),
            ];
            print_r($datachild);

            $updatetrailer = DB::table('boat_order_child_product_trailer_option')->where('order_id',
                $allorder->order_id)->update($datachild);


        }
    }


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
public function GetAttachmentsGridImagesDealer(Request $request)
{
    $input = $request->all();

    //$mfg_status = @$input['mfg_status'];
    $images = DB::table('documents_in_admin_dashboard')
                ->where('order_id', $input[ 'order_id' ])
                ->where('type', 'Image')
                ->where('access', 1)
                ->get()->toArray();


    $organizationkey = Session::get('organization_key');
    $env = env('AWS_SERVER') . '/' . $organizationkey;
    $id = $input[ 'order_id' ];
    $thumbnails = array();
    foreach ($images as $image) {


        $imagepath = $env . '/' . $image->order_id . '/' . $image->document;
        $bucketimage = Storage::disk('s3')->temporaryUrl(
            $imagepath, Carbon::now()->addMinutes(2)
        );
        $image->filename = $bucketimage;
        $image->updated_at = $image->updated_at;
        $thumbnails[ $image->id ] = $image;
    }


    $html = '';
    $totalItemPerLine = 5;
    $totalItem = count($thumbnails);
    $count = 1;
    $i = 0;
    //for ($i = 0; $i < $totalItem; $i++) {

    foreach ($thumbnails as $key => $thumbnail) {


        if ($i % $totalItemPerLine == 0) {
            $html .= '<div class="row">'; // OPEN ROW
        }


        if (strpos($thumbnail->filename, ".pdf") !== false) {


            $pdf = asset("img/pdf.png");

            $pdfimage = "<img src = '$pdf' width='250px' height='200px' style='padding:10px' />";


        } elseif (strpos($thumbnail->filename, ".xls") !== false || strpos($thumbnail->filename,
                ".xlsx") !== false) {


            $pdf = asset("img/xls.jpeg");

            $pdfimage = "<img src = '$pdf' width='250px' height='200px' style='padding:10px' />";


        } elseif (strpos($thumbnail->filename, ".ppt") !== false || strpos($thumbnail->filename,
                ".pptx") !== false) {


            $pdf = asset("img/power.jpeg");

            $pdfimage = "<img src = '$pdf' width='250px' height='200px' style='padding:10px' />";


        } elseif (strpos($thumbnail->filename, ".mp4") !== false || strpos($thumbnail->filename,
                ".mov") !== false) {


            $pdf = asset("img/mp4.jpeg");

            $pdfimage = "<img src = '$pdf' width='250px' height='200px' style='padding:10px' />";


        } elseif (strpos($thumbnail->filename, ".jpg") !== false || strpos($thumbnail->filename,
                ".JPG") !== false || strpos($thumbnail->filename, ".jpeg") !== false || strpos($thumbnail->filename,
                ".png") !== false) {

            $pdfimage = "<img src = '$thumbnail->filename' width='250px' height='200px' style='padding:10px' />";


        } elseif (strpos($thumbnail->filename, ".doc") !== false || strpos($thumbnail->filename,
                ".docx") !== false) {

            $pdf = asset("img/docs.jpeg");

            $pdfimage = "<img src = '$pdf' width='250px' height='200px' style='padding:10px' />";

        } else {

            $pdf = asset("img/default.jpeg");

            $pdfimage = "<img src = '$pdf' width='250px' height='200px' style='padding:10px' />";


        }
        // $html .= '<div class="col"> col ' . $i . '</div>';
       // $pdflink = "<a href='$thumbnail->filename' target='_blank'>$pdfimage</a>";

        if (
            strpos($thumbnail->filename, ".jpg") !== false ||
            strpos($thumbnail->filename, ".jpeg") !== false ||
            strpos($thumbnail->filename, ".png") !== false ||
            strpos($thumbnail->filename, ".JPG") !== false
        ) {

            $pdflink = "
        <img src='{$thumbnail->filename}'
             class='gallery-image'
             data-id='{$key}'
             data-src='{$thumbnail->filename}'
             style='width:250px;height:200px;object-fit:cover;cursor:pointer;' />
    ";

        } else {

            // non-image (keep old behavior)
            $pdflink = "<a href='{$thumbnail->filename}' target='_blank'>{$pdfimage}</a>";

        }

        $check = $thumbnail->access === 1 ? 'checked' : '';
        $html .= '<div class="col" id="grid_' . $key . '">' . $pdflink . '<br /><span class="descgrid" title="' . @$thumbnail->description . '" id="imagenewdesc_' . $key . '">' . @$thumbnail->description . '</span></div>';


        if ($i % $totalItemPerLine == ($totalItemPerLine - 1)) {
            $html .= '</div>'; // CLOSE ROW
        }

        $count++;
        $i++;
    }

    return response()->json($html);


}


}


?>
