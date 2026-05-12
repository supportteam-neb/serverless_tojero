<?php namespace App\Http\Controllers\Parts;

use App\Helpers\EmailLogs;
use App\Helpers\NotificationMessageCenter;
use App\Http\Controllers\Controller;
use App\Models\dc_invoice_preferences;
use App\Models\Fileextension;
use App\Models\PartAttachment;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use DataTables;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use PDF;
use function PHPUnit\Framework\isEmpty;
use File;
use ZipArchive;
use Str;
use App\Http\Controllers\EmailTemplatesController;
use App\Models\Status;

/**
 * Class AddPartsOrder
 *
 * @package    App\Http\Controllers\Parts
 * @author     Acconect
 */
class AddPartsOrder extends Controller
{

    private $email;

    /**
     *
     */
    public function __construct()
    {

        $this->middleware('permission:parts-add', ['only' => ['index', 'create', 'store','quick']]);
        $this->middleware('permission:parts-edit', ['only' => ['edit', 'update','quick']]);
        $this->middleware('permission:parts-delete', ['only' => ['delete']]);
        // $this->email   = User::role(['Admin', 'SuperAdmin'])->get()->toArray();
        $this->email = User::whereHas('roles',
            function ($query) { $query->whereIn('name', ['Admin', 'SuperAdmin', 'master']); })->get()->toArray();
        $selectEmail = [];
        foreach ($this->email as $email) {
            if (@$email[ 'receive_email_notification' ]) {
                $selectEmail[] = $email[ 'email' ];
            }
        }
        $this->email = $selectEmail;
    }

    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index()
    {

        $tier_id = Session::get('tier_id');
        $tiers = DB::connection('master')->table('tiers')->where('id', $tier_id)->get()->first();
        if (@$tiers->parts_management == "No") {
            abort(503, 'User does not have the right permissions.');

        }
        $user = DB::table('users')->select('id', 'parts')->where('id', Auth::id())->first();
        if ($user->parts == null) {
            abort(403, 'You do not have any rights to access parts');
        }

        $user = Auth::user();
        $userparts = json_decode($user->parts ?? '[]', true); // null-safe and ensures it's an array
        $manufacturer = DB::table('part_manufacturer')->whereIn('id', $userparts)->select('id', 'name')->get();

        $hidden_columns = DB::table('column_hidden')
                            ->select('column_selected')
                            ->where('user_id', Auth::id())
                            ->where('type', 'partdashboard')
                            ->get()->first();


        $hidden_column = ($hidden_columns != "") ? $hidden_columns->column_selected : "";

        $add_column = array(15);
        if ($hidden_column != "") {

            $hidden_column = $hidden_column;

        } else {


            $add_column = implode(",", $add_column);
            $hidden_column = $add_column;
        }


        $target = DB::table('column_dashboard')->select('id', 'user_id', 'data')->where('user_id',
            Auth::id())->where('type', 'partdashboard')->first();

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

        $shipping = DB::table('shipping_method')->select('id', 'carrier')->get();
        $partsStatuses = Status::where('type', 'parts')
                               ->where('is_active', 1)
                               ->orderBy('sort_order')
                               ->pluck('label');

        return view('parts.add-parts-order.index',
            compact('manufacturer', 'hidden_column', 'columnwidth', 'shipping', 'partsStatuses'));

    }

    /**
     * Data search via AJAX
     *
     * @param Request $request
     * @return void
     */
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

            $data = DB::table('part_order')
                      ->leftJoin('users', 'part_order.user_id', '=', 'users.id')
                      ->leftJoin('shipping_method', function ($join) {
                          $join->on('part_order.req_ship_method', '=', 'shipping_method.id');

                      })
                      ->select('part_order.*', 'users.email', 'shipping_method.carrier')
                //  ->where('part_order.user_id', $userId)
                      ->whereIn('part_order.user_id', $userids)
                      ->where('part_order.delete_status', 0)
                      ->where('part_order.is_quote', 0)
                      ->orderBy('part_order.updated_at', 'DESC');

            return Datatables::of($data)
                             ->addIndexColumn()
                             ->setRowId(function ($row) {

                                 $id = "ordertrans" . $row->order_id;

                                 return $id;
                             })
                             ->filter(function ($query) use ($request) {
                                 if ( !empty($request->get('search'))) {
                                     $query->orwhere('part_order.order_id', 'like', "%{$request->get('search')}%");
                                     $query->orwhere('part_order.dir_order', 'like', "%{$request->get('search')}%");
                                     $query->orwhere('part_order.year', 'like', "%{$request->get('search')}%");
                                     $query->orwhere('part_order.unique_id', 'like', "%{$request->get('search')}%");
                                     $query->orwhere('part_order.oem_unique_id', 'like', "%{$request->get('search')}%");
                                     $query->orwhere('part_order.last_submitted', 'like',
                                         "%{$request->get('search')}%");
                                     $query->orwhere('part_order.total', 'like', "%{$request->get('search')}%");

                                 }

                             })
                             ->addColumn('status_color', function ($row) {
                                 $colorcodes = DB::table('statuses')->select('*')->where('label',
                                     $row->mfg_status)->where('type', 'parts')->first();
                                 if ($colorcodes) {
                                     return $colorcodes->color_code;
                                 } else {
                                     return "";
                                 }
                             })
                             ->editColumn('first_submitted', function ($row) {
                                 if (preg_match("/[1-9]/", $row->first_submitted) && strpos($row->first_submitted,
                                         '1970') === false) {
                                     return $row->first_submitted = date("Y-m-d", strtotime($row->first_submitted));
                                 }
                             })
                             ->editColumn('last_submitted', function ($row) {
                                 if (preg_match("/[1-9]/",
                                         $row->last_submitted) && strpos($row->last_submitted,
                                         '1970') === false) {
                                     return $row->last_submitted = date("Y-m-d", strtotime($row->last_submitted));
                                 }
                             })
                             ->editColumn('product', function ($row) {

                                 if ($row->year == "0") {
                                     $row->year = "";
                                 }
                                 $product = $row->manufacturer_name . " " . $row->year . " " . $row->model . " " . $row->unique_id;

                                 return $product;
                             })
                             ->editColumn('carrier', function ($row) {

                                 $carrier = $row->carrier == null ? 'UPS' : $row->carrier;

                                 return $carrier;
                             })
                             ->addColumn('action', function ($row) {
                                 $btn = "";

                                 $btn .= '<a  title="Print Order"  href="/add-parts-order/' . $row->order_id . '/print?target=print"><i style="top: 0px !important;" class="fas fa-print"></i></a>';
                                 /* if ($row->mfg_status != "Info Required" && $row->mfg_status != "Drafted") {
                                      $btn .= '<a title="View Order" href="add-parts-order/' . $row->order_id . '">
                                               <i style="text-align: center;display: block; "class="fas fa-eye"
                                                 type="submit" value="Show" id=""></i>
                                           </a>';
                                  }*/
                                 /*<a title="View Order" href="add-parts-order/' . $row->order_id . '">
                                              <i style="text-align: center;display: block; "class="fas fa-eye"
                                                type="submit" value="Show" id=""></i>
                                          </a>*/
                                 $user = Auth::user();
                                 //  if ($row->mfg_status == "Info Required" || $row->mfg_status == "Drafted") {

                                 if ($user->hasPermissionTo('parts-edit')) {
                                     $btn .= '<a title="Edit Order" href="add-parts-order/' . $row->order_id . '/edit">
                                              <i style="text-align: center;display: block;"class="fas fa-edit"
                                                type="submit" value="Edit" id=""></i>
                                          </a>';
                                 }
                                 //     }
                                 if ($row->mfg_status == "Drafted") {
                                     $partname = getPartName();
                                     if ($user->hasPermissionTo('parts-delete')) {
                                         $btn .= '<a onclick="return confirm(\'Are you sure you want to Delete ' . $partname . ' Order ID: ' . $row->order_id . '?\')"
                                             title="Delete Order" href="/add-parts-order/' . $row->order_id . '/delete">
                                             <i style="color: red;text-align: center;display: block;"class="fas fa-trash"
                                                id="delorder_' . $row->order_id . '"></i>
                                          </a>';
                                     }
                                 }


                                 return $btn;
                             })
                             ->editColumn('total', function ($row) {

                                 $partOption = DB::table('part_order_option')
                                                 ->leftJoin('part_catalog_description', function ($join) {
                                                     $join->on('part_order_option.part_option_id', '=',
                                                         'part_catalog_description.id');
                                                 })
                                                 ->leftJoin('part_catalog_images', 'part_catalog_description.id', '=',
                                                     'part_catalog_images.option_id')
                                                 ->select(
                                                     'part_order_option.id',
                                                     'part_order_option.part_id',
                                                     'part_catalog_description.part_description',
                                                     'part_catalog_description.mfg_part',
                                                     'part_order_option.qty',
                                                     'part_order_option.qty_ship',
                                                     'part_catalog_description.uom',
                                                     'part_catalog_description.note',
                                                     'part_order_option.price',
                                                     'part_order_option.retail_price',
                                                     'part_order_option.discount',
                                                     'part_order_option.discount_type',
                                                     'part_order_option.final_price',
                                                     'part_order_option.shipping',
                                                     'part_order_option.inv',
                                                     'part_order_option.year_id',
                                                     'part_order_option.model_id',
                                                     'part_catalog_images.filename as image',
                                                     'part_order_option.part_option_id',
                                                     'part_catalog_description.back_ordered',
                                                     DB::raw('
            CASE
                WHEN part_order_option.final_price IS NOT NULL AND part_order_option.final_price > 0
                    THEN (part_order_option.final_price * part_order_option.qty)
                WHEN part_order_option.discount_type = "percent" AND part_order_option.discount > 0
                    THEN GREATEST(
                        (part_order_option.price * part_order_option.qty)
                        - ((part_order_option.price * part_order_option.qty) * (part_order_option.discount / 100)),
                        0
                    )
                WHEN part_order_option.discount_type = "flat" AND part_order_option.discount > 0
                    THEN GREATEST(
                        (part_order_option.price * part_order_option.qty) - part_order_option.discount,
                        0
                    )
                ELSE (part_order_option.price * part_order_option.qty)
            END AS sub_total
        ')
                                                 )
                                                 ->where('part_order_option.part_id', $row->order_id)
                                                 ->groupBy('part_order_option.id')
                                                 ->get();


// 🔹 Custom Parts with identical discount logic
                                 $customparts = DB::table('parts_custom')
                                                  ->select(
                                                      '*',
                                                      DB::raw('
            CASE
                WHEN parts_custom.final_price IS NOT NULL AND parts_custom.final_price > 0
                    THEN (parts_custom.final_price * parts_custom.qty)
                WHEN parts_custom.discount_type = "percent" AND parts_custom.discount > 0
                    THEN GREATEST(
                        (parts_custom.price * parts_custom.qty)
                        - ((parts_custom.price * parts_custom.qty) * (parts_custom.discount / 100)),
                        0
                    )
                WHEN parts_custom.discount_type = "flat" AND parts_custom.discount > 0
                    THEN GREATEST(
                        (parts_custom.price * parts_custom.qty) - parts_custom.discount,
                        0
                    )
                ELSE (parts_custom.price * parts_custom.qty)
            END AS sub_total
        ')
                                                  )
                                                  ->where('order_id', $row->order_id)
                                                  ->get()
                                                  ->toArray();


// 🧮 Totals
                                 $total_parts = 0;
                                 $totalretailparts = 0;

                                 foreach ($partOption as $partoption) {
                                     $total_parts += $partoption->sub_total;
                                     $totalretailparts += ($partoption->retail_price * $partoption->qty);
                                 }

                                 if (is_array($customparts)) {
                                     foreach ($customparts as $custompart) {
                                         $total_parts += $custompart->sub_total;
                                         $totalretailparts += ($custompart->retail_price * $custompart->qty);
                                     }
                                 }


                                 $shipping_costs = DB::table('part_shipping_cost')->select('part_shipping_cost.*',
                                     'users.name')->join('users', 'part_shipping_cost.created_by', '=', 'users.id')
                                                     ->where('part_shipping_cost.part_id', $row->order_id)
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
                                              ->where('order_id', $row->order_id)
                                              ->get()->first();
                                 if (@$invoice->exchange_rate > 0) {
                                     $aud_con = ($total_amount / $invoice->exchange_rate);
                                     $aud_gst = ($total_amount / $invoice->exchange_rate) * 0.1;

                                     $aud_final = $aud_gst + $aud_con;

                                     return "A$" . number_format((float)$aud_final, 2, '.', '');

                                 } else {

                                     return "$" . number_format((float)$total_amount, 2, '.', '');
                                 }
                                 // return number_format((float)$row->total, 2, '.', '');
                             })
                             ->editColumn('fulfilled', function ($row) {


                                 $partOption = DB::table('part_order_option')
                                                 ->leftJoin('part_catalog_description', function ($join) {
                                                     $join->on('part_order_option.part_option_id', '=',
                                                         'part_catalog_description.id');
                                                 })
                                                 ->leftJoin('part_catalog_images', 'part_catalog_description.id', '=',
                                                     'part_catalog_images.option_id')
                                                 ->select(
                                                     'part_order_option.id',
                                                     'part_order_option.part_id',
                                                     'part_catalog_description.part_description',
                                                     'part_catalog_description.mfg_part',
                                                     'part_order_option.qty',
                                                     'part_order_option.qty_ship',
                                                     'part_catalog_description.uom',
                                                     'part_catalog_description.note',
                                                     'part_order_option.price',
                                                     'part_order_option.retail_price',
                                                     'part_order_option.discount',
                                                     'part_order_option.discount_type',
                                                     'part_order_option.final_price',
                                                     'part_order_option.shipping',
                                                     'part_order_option.inv',
                                                     'part_order_option.year_id',
                                                     'part_order_option.model_id',
                                                     'part_catalog_images.filename as image',
                                                     'part_order_option.part_option_id',
                                                     'part_catalog_description.back_ordered',
                                                     DB::raw('
            CASE
                WHEN part_order_option.final_price IS NOT NULL AND part_order_option.final_price > 0
                    THEN (part_order_option.final_price * part_order_option.qty)
                WHEN part_order_option.discount_type = "percent" AND part_order_option.discount > 0
                    THEN GREATEST(
                        (part_order_option.price * part_order_option.qty)
                        - ((part_order_option.price * part_order_option.qty) * (part_order_option.discount / 100)),
                        0
                    )
                WHEN part_order_option.discount_type = "flat" AND part_order_option.discount > 0
                    THEN GREATEST(
                        (part_order_option.price * part_order_option.qty) - part_order_option.discount,
                        0
                    )
                ELSE (part_order_option.price * part_order_option.qty)
            END AS sub_total
        ')
                                                 )
                                                 ->where('part_order_option.part_id', $row->order_id)
                                                 ->groupBy('part_order_option.id')
                                                 ->get();


// 🔹 Custom Parts with identical discount logic
                                 $customparts = DB::table('parts_custom')
                                                  ->select(
                                                      '*',
                                                      DB::raw('
            CASE
                WHEN parts_custom.final_price IS NOT NULL AND parts_custom.final_price > 0
                    THEN (parts_custom.final_price * parts_custom.qty)
                WHEN parts_custom.discount_type = "percent" AND parts_custom.discount > 0
                    THEN GREATEST(
                        (parts_custom.price * parts_custom.qty)
                        - ((parts_custom.price * parts_custom.qty) * (parts_custom.discount / 100)),
                        0
                    )
                WHEN parts_custom.discount_type = "flat" AND parts_custom.discount > 0
                    THEN GREATEST(
                        (parts_custom.price * parts_custom.qty) - parts_custom.discount,
                        0
                    )
                ELSE (parts_custom.price * parts_custom.qty)
            END AS sub_total
        ')
                                                  )
                                                  ->where('order_id', $row->order_id)
                                                  ->get()
                                                  ->toArray();


// 🧮 Totals
                                 $total_parts = 0;
                                 $totalretailparts = 0;

                                 foreach ($partOption as $partoption) {
                                     $total_parts += $partoption->sub_total;
                                     $totalretailparts += ($partoption->retail_price * $partoption->qty);
                                 }

                                 if (is_array($customparts)) {
                                     foreach ($customparts as $custompart) {
                                         $total_parts += $custompart->sub_total;
                                         $totalretailparts += ($custompart->retail_price * $custompart->qty);
                                     }
                                 }


                                 $shipping_costs = DB::table('part_shipping_cost')->select('part_shipping_cost.*',
                                     'users.name')->join('users', 'part_shipping_cost.created_by', '=', 'users.id')
                                                     ->where('part_shipping_cost.part_id', $row->order_id)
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
                                              ->where('order_id', $row->order_id)
                                              ->get()->first();

                                 if (@$invoice->exchange_rate > 0) {

                                     $currency = "aud";
                                 } else {
                                     $currency = "usd";
                                 }

                                 $transactions = DB::table("part_transactions")->select('amount')
                                                   ->where('invoice_id', @$invoice->id)
                                                   ->where('currency', $currency)
                                                   ->get()->sum("amount");

                                 $refunctransactions = DB::table("part_refund_transactions")->select('amount')
                                                         ->where('invoice_id', @$invoice->id)
                                                         ->where('currency', $currency)
                                                         ->get()->sum("amount");

                                 $deposit_paid = $transactions - $refunctransactions;

                                 if (@$invoice->exchange_rate > 0) {
                                     $aud_diposit = $transactions - $refunctransactions;
                                     $aud_con = ($total_amount / $invoice->exchange_rate);
                                     $aud_gst = ($total_amount / $invoice->exchange_rate) * 0.1;
                                     $balance_amount = $aud_con + $aud_gst - $aud_diposit;

                                     return "A$" . number_format((float)$balance_amount, 2, '.', '');
                                 } else {

                                     $balance_amount = $total_amount - $deposit_paid;

                                     return "$" . number_format((float)$balance_amount, 2, '.', '');
                                 }
                                 //return number_format((float)$row->fulfilled, 2, '.', '');
                             })
                             ->addColumn('part_notes', function ($row) {

                                 $partnotes = DB::table('part_notes')->select('notes')->where('part_id',
                                     $row->order_id)->get()->toArray();

                                 $parttracking = DB::table('parts_tracking_id')->select('tracking_id')->where('order_id',
                                     $row->order_id)->where('type', 'part')->get()->toArray();

                                 $notes = "";
                                 if (count($partnotes) > 0) {

                                     foreach ($partnotes as $partnote) {

                                         $notes .= $partnote->notes . " ";
                                     }
                                 }

                                 if (count($parttracking) > 0) {

                                     foreach ($parttracking as $parttrack) {

                                         $notes .= $parttrack->tracking_id . " ";
                                     }
                                 }

                                 return $notes;

                             })->addColumn('part_description', function ($row) {

                    $partnames = DB::table('part_catalog_description')->select('part_catalog_description.part_description')->join('part_order_option',
                        'part_catalog_description.id', '=', 'part_order_option.part_option_id')
                                   ->where('part_order_option.part_id', $row->order_id)
                        //  ->whereIn('warranty_shipping_cost.created_by', $userids)
                                   ->get()->toArray();

                    $partcustoms = DB::table('parts_custom')->select('part_description')->where('order_id',
                        $row->order_id)->get()->toArray();

                    $parts = "";
                    if (count($partnames) > 0) {

                        foreach ($partnames as $partname) {

                            $parts .= $partname->part_description . " ";
                        }
                    }

                    if (count($partcustoms) > 0) {

                        foreach ($partcustoms as $partcustom) {

                            $parts .= $partcustom->part_description . " ";
                        }
                    }


                    return $parts;

                })
                             ->rawColumns(['action', 'order_id', 'part_notes'])
                             ->make(true);


            //return json_encode($data);
            // return view('admindashboard::index');
        }
    }

    /**
     * Data filter search via AJAX
     *
     * @param Request $request
     * @return void
     */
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

            $data = DB::table('part_order')
                      ->leftJoin('users', 'part_order.user_id', '=', 'users.id')
                      ->leftJoin('shipping_method', function ($join) {
                          $join->on('part_order.req_ship_method', '=', 'shipping_method.id');

                      })
                      ->select('part_order.*', 'users.email', 'shipping_method.carrier')
                //  ->where('part_order.user_id', $userId)
                      ->whereIn('part_order.user_id', $userids)
                      ->where('part_order.delete_status', 0)
                      ->orderBy('part_order.updated_at', 'DESC');


            return Datatables::of($data)
                             ->addIndexColumn()
                             ->setRowId(function ($row) {

                                 $id = "ordertrans" . $row->order_id;

                                 return $id;
                             })
                             ->filter(function ($query) use ($request) {


                                 if ($request->has('filter_mfgstatus')) {

                                     $query->where('part_order.mfg_status', 'like',
                                         "%{$request->get('filter_mfgstatus')}%");

                                 }
                                 if ($request->has('filter_mfg')) {

                                     $query->where('part_order.manufacturer_name', 'like',
                                         "%{$request->get('filter_mfg')}%");

                                 }
                                 if ($request->has('filter_ship')) {
                                     //$query->where('part_order.req_ship_method', 'like', "%{$request->get('filter_ship')}%");
                                     $query->where('shipping_method.carrier', 'like',
                                         "%{$request->get('filter_ship')}%");

                                 }

                             })  ->addColumn('status_color', function ($row) {
                    $colorcodes = DB::table('statuses')->select('*')->where('label',
                        $row->mfg_status)->where('type','parts')->first();
                    if ($colorcodes) {
                        return $colorcodes->color_code;
                    } else {
                        return "";
                    }
                })
                             ->editColumn('first_submitted', function ($row) {
                                 if (preg_match("/[1-9]/", $row->first_submitted) && strpos($row->first_submitted,
                                         '1970') === false) {
                                     return $row->first_submitted = date("Y-m-d", strtotime($row->first_submitted));
                                 }
                             })
                             ->editColumn('last_submitted', function ($row) {
                                 if (preg_match("/[1-9]/",
                                         $row->last_submitted) && strpos($row->last_submitted,
                                         '1970') === false) {
                                     return $row->last_submitted = date("Y-m-d", strtotime($row->last_submitted));
                                 }
                             })
                             ->editColumn('product', function ($row) {

                                 if ($row->year == 0) {
                                     $row->year = "";
                                 }
                                 $product = $row->manufacturer_name . " " . $row->year . " " . $row->model . " " . $row->unique_id;

                                 return $product;
                             })
                             ->editColumn('carrier', function ($row) {

                                 $carrier = $row->carrier == null ? 'UPS' : $row->carrier;

                                 return $carrier;
                             })
                             ->addColumn('action', function ($row) {

                                 $user = Auth::user();
                                 $btn = "";
                                 if ($row->mfg_status == "Info Required" || $row->mfg_status == "Drafted") {


                                     if ($user->hasPermissionTo('parts-edit')) {
                                         $btn .= '<a title="Edit Order" href="add-parts-order/' . $row->order_id . '/edit">
                                              <i style="text-align: center;display: block;"class="fas fa-edit"
                                                type="submit" value="Edit" id=""></i>
                                          </a>';
                                     }
                                 }

                                 if ($row->mfg_status == "Drafted") {

                                     if ($user->hasPermissionTo('parts-delete')) {
                                         $btn .= '<a title="Delete Order" href="/add-parts-order/' . $row->order_id . '/delete"><i title="Delete Order" style="color: red;text-align: center;display: block;"
                                           class="fas fa-trash" type="submit" value="Delete"
                                           id="delorder_' . $row->order_id . '"></i></a>';
                                     }
                                 }

                                 /*  if ($row->mfg_status != "Info Required" && $row->mfg_status != "Drafted") {
                                       $btn .= '<a title="View Order" href="add-parts-order/' . $row->order_id . '">
                                                <i style="text-align: center;display: block;"class="fas fa-eye"
                                                  type="submit" value="Show" id=""></i>
                                            </a>';
                                   }*/

                                 return $btn;
                             })->addColumn('part_notes', function ($row) {

                    $partnotes = DB::table('part_notes')->select('notes')->where('part_id',
                        $row->order_id)->get()->toArray();

                    $parttracking = DB::table('parts_tracking_id')->select('tracking_id')->where('order_id',
                        $row->order_id)->where('type', 'part')->get()->toArray();

                    $notes = "";
                    if (count($partnotes) > 0) {

                        foreach ($partnotes as $partnote) {

                            $notes .= $partnote->notes . " ";
                        }
                    }

                    if (count($parttracking) > 0) {

                        foreach ($parttracking as $parttrack) {

                            $notes .= $parttrack->tracking_id . " ";
                        }
                    }

                    return $notes;

                })->addColumn('part_description', function ($row) {

                    $partnames = DB::table('part_catalog_description')->select('part_catalog_description.part_description')->join('part_order_option',
                        'part_catalog_description.id', '=', 'part_order_option.part_option_id')
                                   ->where('part_order_option.part_id', $row->order_id)
                        //  ->whereIn('warranty_shipping_cost.created_by', $userids)
                                   ->get()->toArray();

                    $partcustoms = DB::table('parts_custom')->select('part_description')->where('order_id',
                        $row->order_id)->get()->toArray();

                    $parts = "";
                    if (count($partnames) > 0) {

                        foreach ($partnames as $partname) {

                            $parts .= $partname->part_description . " ";
                        }
                    }

                    if (count($partcustoms) > 0) {

                        foreach ($partcustoms as $partcustom) {

                            $parts .= $partcustom->part_description . " ";
                        }
                    }


                    return $parts;

                })
                             ->rawColumns(['action', 'order_id'])
                             ->make(true);


            //return json_encode($data);
            // return view('admindashboard::index');
        }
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
        if (@$tiers->parts_management == "No") {
            abort(503, 'User does not have the right permissions.');

        }

        $user = DB::table('users')->select('id', 'parts')->where('id', Auth::id())->first();
        if ($user->parts != null) {
            $parts = json_decode($user->parts);
            $manufacturer = DB::table('part_manufacturer')->select('id', 'name')->whereIn('id', $parts)->get();
            $billing = DB::table('users')
                         ->select('users.id', 'users.name as shipping_name', 'address', 'countries.name as country',
                             'state', 'city', 'zip', 'phone')
                         ->join('countries', 'countries.id', '=', 'users.country')
                         ->where(['users.id' => Auth::id()])->first();

            return view('parts.add-parts-order.create',
                ['manufacturer' => $manufacturer, 'billing' => $billing, 'partsearching' => $manufacturer]);
        } else {
            abort(403, 'You do not have any rights to access parts');
        }

    }

    public function quick()
    {
        $tier_id = Session::get('tier_id');
        $tiers = DB::connection('master')->table('tiers')->where('id', $tier_id)->get()->first();
        if (@$tiers->parts_management == "No") {
            abort(503, 'User does not have the right permissions.');

        }

        $user = DB::table('users')->select('id', 'parts')->where('id', Auth::id())->first();
        if ($user->parts != null) {
            $parts = json_decode($user->parts);
            $manufacturer = DB::table('part_manufacturer')->select('id', 'name')->whereIn('id', $parts)->get();
            $billing = DB::table('users')
                         ->select('users.id', 'users.name as shipping_name', 'address', 'countries.name as country',
                             'state', 'city', 'zip', 'phone')
                         ->join('countries', 'countries.id', '=', 'users.country')
                         ->where(['users.id' => Auth::id()])->first();

            return view('parts.add-parts-order.quick',
                ['manufacturer' => $manufacturer, 'billing' => $billing, 'partsearching' => $manufacturer]);
        } else {
            abort(403, 'You do not have any rights to access parts');
        }
    }

    /**
     * AJAX to get Part search with data.
     *
     * @param Request $request
     * @return string
     */
    public function apiSearchParts(Request $request)
    {

        $input = $request->all();


        // print_r($input);
        $boat = DB::table('boat_order')
                  ->select('order_id', 'mfg', 'year', 'model')->where('order_id', $request->hull_id)->first();
        /*  if ($request->hull_id != "") {

              $manufacturer_id = $request->manufacturer_id;
              $year = $boat->year;
              $model = $boat->model;

              $year_id = DB::table('part_years')
                           ->where('manufacture_id', $manufacturer_id)
                           ->where('year', $year)
                           ->first()
                  ->id;

              $model_id = DB::table('part_models')
                            ->where('manufacture_id', $manufacturer_id)
                            ->where('year_id', $year)
                            ->where('name', $model)
                            ->first()
                  ->id;


          }*/

        /*   $parts = DB::table('part_catalog_description')
                      ->select('id', 'dc_part_id', 'mfg_part', 'part_description', 'uom')
                      ->where('manufacturer_id', $request[ 'manufacturer_id' ])
                      ->where(function ($query) use ($request) {
                          $query->where('mfg_part', 'like', "%$request->search_data%")
                                ->orWhere('part_description', 'like', "%$request->search_data%");
                      })
               //->where('mfg_part', 'like', "%$request->search_data%")
               //->orwhere('part_description', 'like', "%$request->search_data%")

               //->orWhere('part_description', 'like', "%$request->search_data%")
               // ->whereIn('part_description','like',"%$request->search_data%")
   //                   ->where(function ($query) use ($request) {
   //                       $query->where('mfg_part', 'like', "%$request->search_data%")
   //                             ->orWhere('part_description', 'like', "%$request->search_data%")
   //                             ->orWhere('uom', 'like', "%$request->search_data%");
   //                   })
                      ->get()->toArray();*/


        $address = DB::table('users_shipping_address')->select('id', 'user_id', 'shipping_name', 'method')
                     ->where('user_id', Auth::id())->get()->toArray();

        $billing = DB::table('users')
                     ->select('users.id', 'users.name as shipping_name', 'address', 'countries.name as country',
                         'state', 'city', 'zip', 'phone')
                     ->join('countries', 'countries.id', '=', 'users.country')
                     ->where(['users.id' => Auth::id()])->first();

        $parts = array("id" => 0, "text" => "Testing");

        return [
            'part'    => $parts,
            'user_id' => auth()->id(),
            'boat'    => $boat,
            'address' => $address,
            'billing' => $billing,
        ];
    }


    public function apiSearchPartsAdmin(Request $request)
    {

        $input = $request->all();


        // print_r($input);
        $boat = DB::table('boat_order')
                  ->select('order_id', 'mfg', 'year', 'model')->where('order_id', $request->hull_id)->first();
        /*  if ($request->hull_id != "") {

              $manufacturer_id = $request->manufacturer_id;
              $year = $boat->year;
              $model = $boat->model;

              $year_id = DB::table('part_years')
                           ->where('manufacture_id', $manufacturer_id)
                           ->where('year', $year)
                           ->first()
                  ->id;

              $model_id = DB::table('part_models')
                            ->where('manufacture_id', $manufacturer_id)
                            ->where('year_id', $year)
                            ->where('name', $model)
                            ->first()
                  ->id;


          }*/

        /*   $parts = DB::table('part_catalog_description')
                      ->select('id', 'dc_part_id', 'mfg_part', 'part_description', 'uom')
                      ->where('manufacturer_id', $request[ 'manufacturer_id' ])
                      ->where(function ($query) use ($request) {
                          $query->where('mfg_part', 'like', "%$request->search_data%")
                                ->orWhere('part_description', 'like', "%$request->search_data%");
                      })
               //->where('mfg_part', 'like', "%$request->search_data%")
               //->orwhere('part_description', 'like', "%$request->search_data%")

               //->orWhere('part_description', 'like', "%$request->search_data%")
               // ->whereIn('part_description','like',"%$request->search_data%")
   //                   ->where(function ($query) use ($request) {
   //                       $query->where('mfg_part', 'like', "%$request->search_data%")
   //                             ->orWhere('part_description', 'like', "%$request->search_data%")
   //                             ->orWhere('uom', 'like', "%$request->search_data%");
   //                   })
                      ->get()->toArray();*/


        $parentusercheck = User::find($input[ 'dealer_id' ]);

        if ($parentusercheck->parent_company == 0) {

            $parentid = $input[ 'dealer_id' ];
        } else {

            $parentid = $parentusercheck->parent_company;
        }

        $userids = DB::table('users')
                     ->where('parent_company', $parentid)->pluck('id')->toArray();

        array_push($userids, $parentid);
        $address = DB::table('users_shipping_address')->select('id', 'user_id', 'shipping_name', 'method')
                     ->whereIn('user_id', $userids)->get()->toArray();

        $address = DB::table('users')
                     ->select('users.id', 'users.name as shipping_name', 'address', 'countries.name as ci',
                         'state', 'city', 'zip', 'phone')
                     ->join('countries', 'countries.id', '=', 'users.country')
                     ->where(['users.id' => $parentid])->first();
        $billing = DB::table('users')
                     ->select('users.id', 'users.name as shipping_name', 'address', 'countries.name as country',
                         'state', 'city', 'zip', 'phone')
                     ->join('countries', 'countries.id', '=', 'users.country')
                     ->where(['users.id' => $parentid])->first();

        $parts = array("id" => 0, "text" => "Testing");

        return [
            'part'    => $parts,
            'user_id' => auth()->id(),
            'boat'    => $boat,
            'address' => $address,
            'billing' => $billing,
        ];
    }

    public function FetchPartYears(Request $request)
    {


        $data = DB::table('part_years')->where("manufacture_id", $request->manufacturer_id)->orderBy('year', 'DESC')
            //->toSql();
                  ->get(["year", "id"]);

        return response()->json($data);

    }

    public function FetchPartModels(Request $request)
    {

        $input = $request->all();

        //  print_r($input); die;
        $data = DB::table('part_models')->where("manufacture_id", $input[ 'manufacture_id' ])->where("year_id",
            $input[ 'year_id' ])->get(["name", "id"]);

        /*  print_r($data); die;
          dd(DB::getQueryLog());*/

        return response()->json($data);

    }


    public function apiSearchProductParts(Request $request)
    {
        $manufacturer_id = $request->manufacturer_id;
        $year_id = $request->year_id;
        $model_id = $request->model_id;
        $page = $request->page ?? 1;
        $resultCount = 30;
        $offset = ($page - 1) * $resultCount;
        $search = $request->searchTerm;
        $data = [];

        try {
            // If order_id provided, override year_id and model_id
            if ( !empty($request->order_id)) {
                $boat = DB::table('boat_order')
                          ->select('order_id', 'mfg', 'year', 'model')
                          ->where('order_id', $request->order_id)
                          ->first();

                if ($boat) {
                    $yearRecord = DB::table('part_years')
                                    ->where('manufacture_id', $manufacturer_id)
                                    ->where('year', $boat->year)
                                    ->first();

                    if ($yearRecord) {
                        $year_id = $yearRecord->id;

                        $modelRecord = DB::table('part_models')
                                         ->where('manufacture_id', $manufacturer_id)
                                         ->where('year_id', $year_id)
                                         ->where('name', 'like', '%' . $boat->model . '%')
                                         ->first();

                        if ($modelRecord) {
                            $model_id = $modelRecord->id;
                        }
                    }
                }
            }

            // Base query
            $query = DB::table('part_catalog_description')
                       ->leftJoin('part_manu_year_cat_desc_relation', 'part_catalog_description.id', '=',
                           'part_manu_year_cat_desc_relation.part_desc_id')
                       ->select(
                           'part_catalog_description.id',
                           'part_catalog_description.dc_part_id',
                           'part_catalog_description.mfg_part',
                           'part_catalog_description.part_description',
                           'part_catalog_description.uom',
                           'part_catalog_description.back_ordered'
                       )->distinct()
                       ->where('part_manu_year_cat_desc_relation.manufacture_id', $manufacturer_id)
                       ->where('part_catalog_description.manufacturer_id', $manufacturer_id)
                       ->where('part_catalog_description.view', 1);

            // Apply optional filters
            if ( !empty($year_id)) {
                $query->where('part_manu_year_cat_desc_relation.year_id', $year_id);
            }

            if ( !empty($model_id)) {
                $query->where('part_manu_year_cat_desc_relation.model_id', $model_id);
            }

            // Apply search if provided
            if ( !empty($search)) {
                $query->where(function ($q) use ($search) {
                    $q->where('part_catalog_description.mfg_part', 'LIKE', '%' . $search . '%')
                      ->orWhere('part_catalog_description.part_description', 'LIKE', '%' . $search . '%')
                      ->orWhere('part_catalog_description.uom', 'LIKE', '%' . $search . '%');
                });
            }

            // Paginate
            $parts = $query->skip($offset)->take($resultCount)->get();
            $count = $parts->count();
            $morePages = $count === $resultCount;

            // Format response
            foreach ($parts as $part) {
                $back_order = $part->back_ordered === "Yes" ? "Yes" : "";
                $desc = "{$part->mfg_part} - {$part->part_description} ({$part->uom}) {$back_order}";
                $data[] = [
                    "id"   => $part->id,
                    "text" => $desc
                ];
            }

            return response()->json([
                "results"     => $data,
                "total_count" => $count,
                "pagination"  => [
                    "more" => $morePages
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Something went wrong: ' . $e->getMessage()
            ], 500);
        }
    }


    public function apiSearchPartsNohullid(Request $request)
    {


        $manufacturer_id = $request->manufacturer_id;
        $year_id = $request->year_id;
        $model_id = $request->model_id;


        $parts = DB::table('part_catalog_description')
                   ->leftJoin('part_manu_year_cat_desc_relation', 'part_catalog_description.id', '=',
                       'part_manu_year_cat_desc_relation.part_desc_id')
                   ->select('part_catalog_description.id', 'part_catalog_description.dc_part_id',
                       'part_catalog_description.mfg_part', 'part_catalog_description.part_description',
                       'part_catalog_description.uom',
                       'part_catalog_description.back_ordered')->distinct()
                   ->where('part_manu_year_cat_desc_relation.manufacture_id', $manufacturer_id)
                   ->where('part_manu_year_cat_desc_relation.year_id', $year_id)
                   ->where('part_manu_year_cat_desc_relation.model_id', $model_id)
                   ->where('part_catalog_description.view', 1)
                   ->where('part_catalog_description.mfg_part', 'like',
                       "{$request->searchTerm}%")
                   ->orWhere('part_catalog_description.part_description', 'like',
                       "{$request->searchTerm}%")
                   ->orWhere('part_catalog_description.uom', 'like',
                       "{$request->searchTerm}%")->limit(10)
                   ->get();


        foreach ($parts as $part) {
            $back_order = '';
            if ($part->back_ordered == "Yes") {
                $back_order = "Yes";
            }
            $desc = $part->mfg_part . ' - ' . $part->part_description . ' (' . $part->uom . ') ' . $back_order;
            $data[] = array("id" => $part->id, "text" => $desc);
        }

        echo json_encode($data);


    }

    public function apiSearchPartsNohullidAdmin(Request $request)
    {


        $manufacturer_id = $request->manufacturer_id;
        $year_id = $request->year_id;
        $model_id = $request->model_id;


        $parentusercheck = User::find($request->dealer_id);

        if ($parentusercheck->parent_company == 0) {

            $parentid = $request->dealer_id;
        } else {

            $parentid = $parentusercheck->parent_company;
        }

        $userids = DB::table('users')
                     ->where('parent_company', $parentid)->pluck('id')->toArray();

        array_push($userids, $parentid);
        $address = DB::table('users_shipping_address')->select('id', 'user_id', 'shipping_name', 'method')
                     ->whereIn('user_id', $userids)->get()->toArray();

        $address = DB::table('users')
                     ->select('users.id', 'users.name as shipping_name', 'address', 'countries.name as ci',
                         'state', 'city', 'zip', 'phone')
                     ->join('countries', 'countries.id', '=', 'users.country')
                     ->where(['users.id' => $parentid])->first();
        $billing = DB::table('users')
                     ->select('users.id', 'users.name as shipping_name', 'address', 'countries.name as country',
                         'state', 'city', 'zip', 'phone')
                     ->join('countries', 'countries.id', '=', 'users.country')
                     ->where(['users.id' => $parentid])->first();

        $parts = DB::table('part_catalog_description')
                   ->leftJoin('part_manu_year_cat_desc_relation', 'part_catalog_description.id', '=',
                       'part_manu_year_cat_desc_relation.part_desc_id')
                   ->select('part_catalog_description.id', 'part_catalog_description.dc_part_id',
                       'part_catalog_description.mfg_part', 'part_catalog_description.part_description',
                       'part_catalog_description.uom',
                       'part_catalog_description.back_ordered')
                   ->where('part_manu_year_cat_desc_relation.manufacture_id', $manufacturer_id)
                   ->where('part_manu_year_cat_desc_relation.year_id', $year_id)
                   ->where('part_manu_year_cat_desc_relation.model_id', $model_id)
                   ->where('part_catalog_description.view', 1)
                   ->where('part_catalog_description.mfg_part', 'like',
                       "{$request->searchTerm}%")
                   ->orWhere('part_catalog_description.part_description', 'like',
                       "{$request->searchTerm}%")
                   ->orWhere('part_catalog_description.uom', 'like',
                       "{$request->searchTerm}%")->limit(10)
                   ->get();


        foreach ($parts as $part) {
            $back_order = '';
            if ($part->back_ordered == "Yes") {
                $back_order = "Yes";
            }
            $desc = $part->mfg_part . ' - ' . $part->part_description . ' (' . $part->uom . ') ' . $back_order;
            $data[] = array("id" => $part->id, "text" => $desc);
        }

        echo json_encode($data);


    }

    public function apiHullSearch(Request $request)
    {


        if ($request->searchTerm != "") {


            if ($request->manufacture == 'Tige') {


                $hullresults = DB::table('boat_order')->select('order_id', 'mfg', 'year', 'model', 'hull_id')
                                 ->where(function ($query) use ($request) {
                                     $query->where('mfg', 'LIKE', "%{$request->manufacture}%")
                                           ->orWhere('mfg', 'LIKE', "atx%");
                                 })
                                 ->where('hull_id', 'like', "{$request->searchTerm}%")
                                 ->get();
            } else {
                $hullresults = DB::table('boat_order')->select('order_id', 'mfg', 'year', 'model', 'hull_id')
                                 ->where(function ($query) use ($request) {
                                     $query->where('mfg', 'LIKE', "%{$request->manufacture}%");

                                 })
                                 ->where('hull_id', 'like', "{$request->searchTerm}%")
                                 ->get();
            }


            foreach ($hullresults as $hullresult) {

                $data[] = array("id" => $hullresult->order_id, "text" => $hullresult->hull_id);
            }

            echo json_encode($data);

        } else {


            if ($request->manufacture == 'Tige') {


                $hullresults = DB::table('boat_order')->select('order_id', 'mfg', 'year', 'model', 'hull_id')
                                 ->where(function ($query) use ($request) {
                                     $query->where('mfg', 'LIKE', "%{$request->manufacture}%")
                                           ->orWhere('mfg', 'LIKE', "atx%");
                                 })
                                 ->whereNotNull('hull_id')->limit(10)
                                 ->get();
            } else {
                $hullresults = DB::table('boat_order')->select('order_id', 'mfg', 'year', 'model', 'hull_id')
                                 ->where(function ($query) use ($request) {
                                     $query->where('mfg', 'LIKE', "%{$request->manufacture}%");

                                 })
                                 ->whereNotNull('hull_id')->limit(10)
                                 ->get();
            }


            /*      $hullresults = DB::table('boat_order')->select('order_id', 'mfg', 'year', 'model',
                      'hull_id')->where('mfg', 'like', "%{$request->manufacture}%")->whereNotNull('hull_id')->limit(10)
                      //->where('hull_id', 'like', "{$request->searchTerm}%")
                                   ->get();*/

            foreach ($hullresults as $hullresult) {

                $data[] = array("id" => $hullresult->order_id, "text" => $hullresult->hull_id);
            }

            echo json_encode($data);
        }


    }


    /**
     * AJAX to get data for table
     *
     * @param Request $request
     * @param string  $mfgPart
     * @param int     $manufacturerId
     * @return array
     */
    public function apiUpdateTable(Request $request, string $mfgPart, int $manufacturerId)
    {
        $user = Auth::user();

        if ($user->hasPermissionTo('part-msrp-price')) {
            $data = DB::table('part_catalog_description')
                      ->select('id', 'manufacturer_id', 'dc_part_id', 'mfg_part', 'part_description', 'superseded',
                          'note', 'uom', 'qty', 'msrp', 'dealer_price', 'image',
                          'back_ordered')->selectRaw('msrp*qty as sub_total')
                //->where(['manufacturer_id' => $manufacturerId, 'id' => $mfgPart])->first();
                      ->where(['id' => $mfgPart])->first();

            if ($data == null) {
                $partname = getPartName();

                return response('Invalid ' . $partname . ' Value', 422);
            }


            $finalPrice = 0;
            $finalPriceretail = 0;
            // Get existing boat base percentage data (stored as JSON in the database)
            $part_dealer_percentage = $user->part_dealer_percentage ?? [];

            $part_retail_percentage = $user->part_retail_percentage ?? [];

            if (isset($part_dealer_percentage) && array_key_exists($data->manufacturer_id, $part_dealer_percentage)) {

                $priced = ($part_dealer_percentage[ $data->manufacturer_id ] / 100) * $data->dealer_price;
                $finalPrice = ($data->dealer_price) + $priced;


            }
            if (isset($part_retail_percentage) && array_key_exists($data->manufacturer_id, $part_retail_percentage)) {


                $pricer = ($part_retail_percentage[ $data->manufacturer_id ] / 100) * $data->msrp;

                $finalPriceretail = ($data->msrp) + $pricer;
            }

            $data = [
                'id'               => $data->id,
                'manufacturer_id'  => $data->manufacturer_id,
                'dc_part_id'       => $data->dc_part_id,
                'mfg_part'         => $data->mfg_part,
                'part_description' => $data->part_description,
                'superseded'       => $data->superseded,
                'note'             => $data->note,
                'uom'              => $data->uom,
                'qty'              => $data->qty,
                'dealer_price'     => $finalPrice,
                'retail_price'     => $finalPriceretail,
                'image'            => $data->image,
                'back_ordered'     => $data->back_ordered,
            ];
        } elseif ($user->hasPermissionTo('part-dealer-price')) {
            $data = DB::table('part_catalog_description')
                      ->select('id', 'manufacturer_id', 'dc_part_id', 'mfg_part', 'part_description', 'superseded',
                          'note', 'uom', 'qty', 'dealer_price', 'msrp', 'image',
                          'back_ordered')->selectRaw('dealer_price*qty as sub_total')
                //->where(['manufacturer_id' => $manufacturerId, 'id' => $mfgPart])->first();
                      ->where(['id' => $mfgPart])->first();

            if ($data == null) {
                $partname = getPartName();

                return response('Invalid ' . $partname . ' Value', 422);
            }

            $finalPrice = 0;
            $finalPriceretail = 0;
            // Get existing boat base percentage data (stored as JSON in the database)
            $part_dealer_percentage = $user->part_dealer_percentage ?? [];

            $part_retail_percentage = $user->part_retail_percentage ?? [];

            if (isset($part_dealer_percentage) && array_key_exists($data->manufacturer_id, $part_dealer_percentage)) {

                $priced = ($part_dealer_percentage[ $data->manufacturer_id ] / 100) * $data->dealer_price;
                $finalPrice = ($data->dealer_price) + $priced;


            }
            if (isset($part_retail_percentage) && array_key_exists($data->manufacturer_id, $part_retail_percentage)) {


                $pricer = ($part_retail_percentage[ $data->manufacturer_id ] / 100) * $data->msrp;

                $finalPriceretail = ($data->msrp) + $pricer;
            }


            $data = [
                'id'               => $data->id,
                'manufacturer_id'  => $data->manufacturer_id,
                'dc_part_id'       => $data->dc_part_id,
                'mfg_part'         => $data->mfg_part,
                'part_description' => $data->part_description,
                'superseded'       => $data->superseded,
                'note'             => $data->note,
                'uom'              => $data->uom,
                'qty'              => $data->qty,
                'dealer_price'     => $finalPrice,
                'retail_price'     => $finalPriceretail,
                'image'            => $data->image,
                'back_ordered'     => $data->back_ordered,
            ];

        } else {
            $data = DB::table('part_catalog_description')
                      ->select('id', 'manufacturer_id', 'dc_part_id', 'mfg_part', 'part_description', 'superseded',
                          'note', 'uom', 'qty', 'dealer_price', 'msrp', 'image',
                          'back_ordered')->selectRaw('dealer_price*qty as sub_total')
                //->where(['manufacturer_id' => $manufacturerId, 'mfg_part' => $mfgPart])->first();
                      ->where(['id' => $mfgPart])->first();
            if ($data == null) {
                $partname = getPartName();

                return response('Invalid ' . $partname . ' Value', 422);
            }

            $finalPrice = 0;
            $finalPriceretail = 0;
            // Get existing boat base percentage data (stored as JSON in the database)
            $part_dealer_percentage = $user->part_dealer_percentage ?? [];

            $part_retail_percentage = $user->part_retail_percentage ?? [];

            if (isset($part_dealer_percentage) && array_key_exists($data->manufacturer_id, $part_dealer_percentage)) {

                $priced = ($part_dealer_percentage[ $data->manufacturer_id ] / 100) * $data->dealer_price;
                $finalPrice = ($data->dealer_price) + $priced;


            }
            if (isset($part_retail_percentage) && array_key_exists($data->manufacturer_id, $part_retail_percentage)) {


                $pricer = ($part_retail_percentage[ $data->manufacturer_id ] / 100) * $data->msrp;

                $finalPriceretail = ($data->msrp) + $pricer;
            }


            $data = [
                'id'               => $data->id,
                'manufacturer_id'  => $data->manufacturer_id,
                'dc_part_id'       => $data->dc_part_id,
                'mfg_part'         => $data->mfg_part,
                'part_description' => $data->part_description,
                'superseded'       => $data->superseded,
                'note'             => $data->note,
                'uom'              => $data->uom,
                'qty'              => $data->qty,
                'dealer_price'     => $finalPrice,
                'retail_price'     => $finalPriceretail,
                'image'            => $data->image,
                'back_ordered'     => $data->back_ordered,
            ];
        }

//print_r($data); die;

        return ['data' => $data,];
    }

    /**
     * It will save the record to the database
     *
     * @param Request $request
     * @return bool
     */
    public function apiSaveForLater(Request $request)
    {
        $user = Auth::id();
        $name = Auth::user()->name;
        $input = $request->all();


        $ajaxData = $request->data;
        $splice = array_splice($ajaxData, 1);

        if (empty($splice)) {
            return false;
        }

        $item = [];
        foreach ($splice as $value) {
            $item[] = $value[ 'id' ];
        }

        $partOrder = [
            'user_id'           => $user,
            'manufacturer_id'   => $request->manufacturer_id,
            'manufacturer_name' => $request->manufacturer_name,
            'dir_order'         => $request->dir_order,
            'unique_id'         => $request->hull_id,
            'year'              => $request->year,
            'model'             => $request->model,
            'first_submitted'   => $request->first_submitted,
            'last_submitted'    => $request->last_submitted,
            'shipping'          => (int)$request->shipping_locations,
            'req_ship_method'   => (int)$request->shipping_locations == 0 ? 33 : (int)$request->shipping_locations,
            'data'              => json_encode($item),
            'description'       => '',
            'mfg_status'        => 'Drafted',
            'status'            => false,
            'delete_status'     => false,
            'total'             => $request->final_amount,
            'fulfilled'         => $request->final_amount,
            'created_at'        => date('Y-m-d H:i:s'),
            'updated_at'        => date('Y-m-d H:i:s'),
        ];

        $createPart = DB::table('part_order')->insertGetId($partOrder);

        //update description
        $updateDescription = DB::table('part_order')->where('order_id', $createPart)
                               ->update(['description' => 'Order ' . $createPart]);

        $invoicedata = [
            'id'       => $createPart,
            'order_id'   => $createPart,
            'user_id'    => $user,
            'amount'     => $request->final_amount,
            'due_at'     => date('Y-m-d H:i:s'),
            'paid_at'    => date('Y-m-d H:i:s'),
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ];
        //$invoiceid = DB::table('part_invoice')->insertGetId($invoicedata);
        $invoiceid = $createPart;


        $partOrder = [];


        $manufacturer_id = $request->manufacturer_id;
        $year_id = $request->year_id;
        $model_id = $request->model_id;

        if ($year_id == "" && $request->year != "") {
            $year = $request->year;


            $year_id = DB::table('part_years')
                         ->where('manufacture_id', $manufacturer_id)
                         ->where('year', 'LIKE', "%$year%")
                         ->first()
                ->id;
        }
        if ($model_id == "" && $request->model != "") {
            $model = $request->model;
            $model_id = DB::table('part_models')
                          ->where('manufacture_id', $manufacturer_id)
                          ->where('year_id', $year_id)
                          ->where('name', 'LIKE', "%$model%")
                          ->first()
                ->id;
        }


        $logs = [];
        foreach ($splice as $value) {
            $manufacturerId = (int)$request->manufacturer_id;
            $mfgPart = $value[ 'mfg_part' ];;
            $partDescription = $value[ 'desc' ];
            $qty = (int)$value[ 'qty' ];
            $qtyShip = '';
            $uom = $value[ 'uom' ];
            $note = $value[ 'note' ];
            $part_option_id = $value[ 'id' ];
            $dealer_price = (double)$value[ 'dealer_price' ];
            $retail_price = (double)$value[ 'retail_price' ];
            $shipping = $value[ 'shipping' ];
            $inv = $value[ 'inv' ];
            $created = date('Y-m-d H:i:s');
            $updated = date('Y-m-d H:i:s');
            if ($year_id == "") {
                $year_id = null;
            }
            if ($model_id == "") {
                $model_id = null;
            }


            /*  DB::insert("INSERT INTO `part_order_option` (`part_id`, `user_id`, `manufacturer_id`,`year_id`,`model_id`, `mfg_part`, `part_description`,`qty`, `qty_ship`, `uom`, `note`, `price`, `shipping`, `inv`, `created_at`, `updated_at` )
                                      VALUES($createPart, $user, $request->manufacturer_id,$year_id,$model_id, '$mfgPart', '$partDescription', $qty, '$qtyShip', '$uom','$note', $price, '', '', '$created', '$updated')");*/

            DB::insert("INSERT INTO `part_order_option` (`part_id`, `user_id`, `manufacturer_id`,`year_id`,`model_id`, `part_option_id`,`qty`, `qty_ship`, `price`,`retail_price`, `shipping`, `inv`, `created_at`, `updated_at` ) VALUES($createPart, $user, $request->manufacturer_id,'$year_id','$model_id',$part_option_id, $qty,'$qtyShip', $dealer_price,$retail_price, '', '', '$created', '$updated')");
            $logs[] = [
                'description'  => $partDescription,
                'mfg_part'     => $mfgPart,
                'qty'          => $qty,
                'uom'          => $uom,
                'mfg_comments' => $note,
                'price'        => $dealer_price,
                'retail_price' => $retail_price,
                'sub_total'    => $dealer_price * $qty,
            ];
        }
        $partname = getPartName();
        $log = "$name created <b>'.$partname.' Order ID: <b>$createPart</b></b><br>
                    Hull SN: <b>$request->hull_id</b><br>
                    Brand Name: <b>$request->manufacturer_name</b><br>
                    Year: <b>$request->year</b><br>
                    Model Name: <b>$request->model</b><br>";

        foreach ($logs as $set) {
            $log .= '<hr>Description: <strong>' . $set[ 'description' ] . '</strong><br>Mfg Part: <strong>' . $set[ 'mfg_part' ] . '</strong><br>Quantity: <strong>' . $set[ 'qty' ] .
                '</strong><br>UOM: <strong>' . $set[ 'uom' ] . '</strong><br>Mfg Comment: <strong>' . $set[ 'mfg_comments' ] . '</strong><br>
                Price: <strong>$' . $set[ 'price' ] . '</strong> | Sub-Total <strong>$' . $set[ 'sub_total' ] . '</strong><hr>';
        }


        \OrderLogActivity::OrderaddToLog($log, $type = 'part', $createPart);
        NotificationMessageCenter::adminNotification($user, $createPart, 'part', $log, '#profile');
        $queryForEmail = DB::table('part_order')->select('manufacturer_name', 'year', 'model', 'status')
                           ->where('order_id', $createPart)->first();

        if ($queryForEmail->status == 1) {
            $emailQuery = DB::table('email_preferences_admin')->select('email')
                            ->where(['type' => 'part'])->get()->toArray();
            $email = [];
            foreach ($emailQuery as $value) {
                $email[] = trim($value->email);
            }

            $send = [
                'email'    => $email,
                'order_id' => $createPart,
                'subject'  => env('APP_NAME') . " - New $partname Order Notification",
                'content'  => [
                    'user_name' => ucfirst(Auth::user()->name),
                    'brand'     => $queryForEmail->manufacturer_name,
                    'year'      => $queryForEmail->year,
                    'model'     => $queryForEmail->model,
                ],
            ];
            try {
                EmailTemplatesController::sendEmail($send, "create_part_order", "admin");
            } catch (\Exception $e) {
            }


            /*  Mail::send('mail.part_create_mail', $send, function ($message) use ($send) {
                  $message->to($send[ 'email' ])->subject($send[ 'subject' ]);
              });*/
        }

        return $createPart;

    }

    public function apiCreateQuickDraft(Request $request)
    {
        DB::beginTransaction();

        try {

            $user = Auth::id();

            $user = Auth::id();
            $name = Auth::user()->name;
            $partname = getPartName();

            $orderId = DB::table('part_order')->insertGetId([
                'user_id'           => $user,
                'manufacturer_id'   => $request->manufacturer_id,
                'manufacturer_name' => $request->manufacturer_name,
                'dir_order'         => $request->dir_order,
                'unique_id'         => $request->hull_id,
                'year'              => $request->year,
                'model'             => $request->model,
                'first_submitted'   => $request->first_submitted,
                'last_submitted'    => $request->last_submitted,
                'shipping'          => 0,
                'req_ship_method'   => 33,
                'data'              => json_encode([]),
                'description'       => 'Order', // temporary
                'mfg_status'        => 'Drafted',
                'status'            => false,
                'delete_status'     => false,
                'total'             => 0,
                'fulfilled'         => 0,
                'created_at'        => now(),
                'updated_at'        => now(),
            ]);

            // Update description
            DB::table('part_order')
                ->where('order_id', $orderId)
                ->update([
                    'description' => 'Order ' . $orderId
                ]);

            // Create invoice with SAME ID
            DB::table('part_invoice')->insert([
                'id'         => $orderId,
                'order_id'   => $orderId,
                'user_id'    => $user,
                'amount'     => 0,
                'due_at'     => now(),
                'paid_at'    => null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            /*
      |--------------------------------
      | Order Activity Log
      |--------------------------------
      */

            $log = "$name created draft <b>$partname Order ID: <b>$orderId</b></b><br>
                Hull SN: <b>$request->hull_id</b><br>
                Brand Name: <b>$request->manufacturer_name</b><br>
                Year: <b>$request->year</b><br>
                Model Name: <b>$request->model</b><br>";

            \OrderLogActivity::OrderaddToLog($log, 'part', $orderId);

            /*
            |--------------------------------
            | Notification
            |--------------------------------
            */

            NotificationMessageCenter::adminNotification(
                $user,
                $orderId,
                'part',
                $log,
                '#profile'
            );

            DB::commit();

            return response()->json([
                'success' => true,
                'order_id' => $orderId
            ]);

        } catch (\Exception $e) {

            DB::rollback();

            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }


    /**
     * It will permanently save the record to the database
     *
     * @param Request $request
     * @return bool
     */
    public function apiSave(Request $request)
    {
        $user = Auth::id();
        $name = Auth::user()->name;

        $ajaxData = $request->data;
        $splice = array_splice($ajaxData, 1);

        if (empty($splice)) {
            return false;
        }

        $item = [];
        foreach ($splice as $value) {
            $item[] = $value[ 'id' ];
        }

        $partOrder = [
            'user_id'           => $user,
            'manufacturer_id'   => $request->manufacturer_id,
            'manufacturer_name' => $request->manufacturer_name,
            'dir_order'         => $request->dir_order,
            'unique_id'         => $request->hull_id,
            'year'              => $request->year,
            'model'             => $request->model,
            'first_submitted'   => $request->first_submitted,
            'last_submitted'    => $request->last_submitted,
            'shipping'          => (int)$request->shipping_locations,
            'req_ship_method'   => (int)$request->shipping_locations == 0 ? 33 : (int)$request->shipping_locations,
            'data'              => json_encode($item),
            'description'       => '',
            'mfg_status'        => 'Submitted',
            'status'            => true,
            'delete_status'     => false,
            'total'             => $request->final_amount,
            'fulfilled'         => $request->final_amount,
            'created_at'        => date('Y-m-d H:i:s'),
            'updated_at'        => date('Y-m-d H:i:s'),
        ];
        $createPart = DB::table('part_order')->insertGetId($partOrder);

        $updateDescription = DB::table('part_order')->where('order_id', $createPart)
                               ->update(['description' => 'Order ' . $createPart]);

        $invoicedata = [
            'id'       => $createPart,
            'order_id'   => $createPart,
            'user_id'    => $user,
            'amount'     => $request->final_amount,
            'due_at'     => date('Y-m-d H:i:s'),
            'paid_at'    => date('Y-m-d H:i:s'),
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ];
       // $invoiceid = DB::table('part_invoice')->insertGetId($invoicedata);
        $invoiceid = $createPart;

        $manufacturer_id = $request->manufacturer_id;
        $year_id = $request->year_id;
        $model_id = $request->model_id;

        if ($year_id == "" && $model_id == "" && $request->year != 'Select Year') {
            $year = $request->year;
            $model = $request->model;
            if ($year != null) {
                $year_id = DB::table('part_years')
                             ->where('manufacture_id', $manufacturer_id)
                             ->where('year', 'LIKE', "%$year%")
                             ->first()
                    ->id;
            }
            if ($model != null) {
                $model_id = DB::table('part_models')
                              ->where('manufacture_id', $manufacturer_id)
                              ->where('year_id', $year_id)
                              ->where('name', 'LIKE', "%$model%")
                              ->first()
                    ->id;
            }
        }

        $partOrder = [];
        $logs = [];
        foreach ($splice as $value) {
            $manufacturerId = (int)$request->manufacturer_id;
            $mfgPart = $value[ 'mfg_part' ];;
            $partDescription = $value[ 'desc' ];
            $qty = (int)$value[ 'qty' ];
            $qtyShip = '';
            $uom = $value[ 'uom' ];
            $note = $value[ 'note' ];
            $dealer_price = (double)$value[ 'dealer_price' ];
            $retail_price = (double)$value[ 'retail_price' ];
            $shipping = $value[ 'shipping' ];
            $inv = $value[ 'inv' ];
            $part_option_id = $value[ 'id' ];
            $created = date('Y-m-d H:i:s');
            $updated = date('Y-m-d H:i:s');
            if ($year_id == null) {
                $year_id = 'null';
            }
            if ($model_id == null) {
                $model_id = 'null';
            }
            /*   DB::insert("INSERT INTO `part_order_option` (`part_id`, `user_id`, `manufacturer_id`, `mfg_part`, `part_description`,
                                                       `qty`, `qty_ship`, `uom`, `note`, `price`, `shipping`, `inv`, `created_at`, `updated_at` )
                                       VALUES($createPart, $user, $request->manufacturer_id, '$mfgPart', '$partDescription', $qty, '$qtyShip', '$uom',
                                         \"$note\", $price, '', '', '$created', '$updated')");*/

            DB::insert("INSERT INTO `part_order_option` (`part_id`, `user_id`, `manufacturer_id`,`year_id`,`model_id`, `part_option_id`,`qty`, `qty_ship`, `price`,`retail_price`, `shipping`, `inv`, `created_at`, `updated_at` )
                                    VALUES($createPart, $user, $request->manufacturer_id,'$year_id','$model_id',$part_option_id, $qty,'$qtyShip', $dealer_price,$retail_price, '', '', '$created', '$updated')");
            $logs[] = [
                'description'  => $partDescription,
                'mfg_part'     => $mfgPart,
                'qty'          => $qty,
                'uom'          => $uom,
                'mfg_comments' => $note,
                'price'        => $dealer_price,
                'retail_price' => $retail_price,
                'sub_total'    => $dealer_price * $qty,
            ];
        }
        $partname = getPartName();
        $log = "$name created <b>'.$partname.' Order ID: <b>$createPart</b></b><br>
                    Hull SN: <b>$request->hull_id</b><br>
                    Brand Name: <b>$request->manufacturer_name</b><br>
                    Year: <b>$request->year</b><br>
                    Model Name: <b>$request->model</b><br>";

        $dlog = "<b>'.$partname.' Order ID: <b>$createPart</b></b><br>
                    Hull SN: <b>$request->hull_id</b><br>
                    Brand Name: <b>$request->manufacturer_name</b><br>
                    Year: <b>$request->year</b><br>
                    Model Name: <b>$request->model</b><br>";
        foreach ($logs as $set) {
            $log .= '<hr>Description: <strong>' . $set[ 'description' ] . '</strong><br>Mfg Part: <strong>' . $set[ 'mfg_part' ] . '</strong><br>Quantity: <strong>' . $set[ 'qty' ] .
                '</strong><br>UOM: <strong>' . $set[ 'uom' ] . '</strong><br>Mfg Comment: <strong>' . $set[ 'mfg_comments' ] . '</strong><br>
                Price: <strong>$' . $set[ 'price' ] . '</strong> | Sub-Total <strong>$' . $set[ 'sub_total' ] . '</strong><hr>';
        }

        \OrderLogActivity::OrderaddToLog($log, $type = 'part', $createPart);
        NotificationMessageCenter::adminNotification($user, $createPart, 'part', $log, '#profile');
        NotificationMessageCenter::userNotification($user, $createPart, 'part', $dlog);
        //Mail
        $queryForEmail = DB::table('part_order')->select('manufacturer_name', 'year', 'model', 'status')
                           ->where('order_id', $createPart)->first();

        if ($queryForEmail->status == 1) {
            $emailQuery = DB::table('email_preferences_admin')->select('email')
                            ->where(['type' => 'part'])->get()->toArray();
            $email = [];
            foreach ($emailQuery as $value) {
                $email[] = trim($value->email);
            }

            $send = [
                'email'    => $email,
                'order_id' => $createPart,
                'subject'  => env('APP_NAME') . " - New $partname Order Notification",
                'content'  => [
                    'user_name' => ucfirst(Auth::user()->name),
                    'brand'     => $queryForEmail->manufacturer_name,
                    'year'      => $queryForEmail->year,
                    'model'     => $queryForEmail->model,
                ],
            ];

            try {
                EmailTemplatesController::sendEmail($send, "create_part_order", "admin");
            } catch (\Exception $e) {
            }


            /* Mail::send('mail.part_create_mail', $send, function ($message) use ($send) {
                 $message->to($send[ 'email' ])->subject($send[ 'subject' ]);
             });*/
        }

        return true;
    }


    /**
     * Show Hull SN on Search
     *
     * @param Request $request
     * @return array
     */
    public function apiHullId(Request $request)
    {
        //DB::enableQueryLog();
        if ($request->option == 'Tige') {
            $db = DB::table('boat_order')->select('order_id', 'mfg', 'year', 'model', 'hull_id')
                    ->where(function ($query) use ($request) {
                        $query->where('mfg', 'LIKE', "{$request->option}%")
                              ->orWhere('mfg', 'LIKE', "atx%");
                    })->whereNotNull('hull_id')->get();

            //dd(DB::getQueryLog());

            return $db;
        } else {
            $db = DB::table('boat_order')->select('order_id', 'mfg', 'year', 'model', 'hull_id')
                    ->where('mfg', 'like', "{$request->option}%")
                    ->whereNotNull('hull_id')->get();

            return $db;
        }
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return Response
     */
    public function show($id)
    {
        abort(403);
        $tier_id = Session::get('tier_id');
        $tiers = DB::connection('master')->table('tiers')->where('id', $tier_id)->get()->first();
        if (@$tiers->parts_management == "No") {
            abort(503, 'User does not have the right permissions.');

        }


        $user = Auth::user();
        $partOrderStatus = DB::table('part_order')->select('*')
                             ->where('order_id', $id)->first();

        if ($partOrderStatus->delete_status == true) {
            abort(403, 'Invalid Order');
        }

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

        $check = DB::table('part_order')->select('order_id', 'user_id')
                   ->where('order_id', $id)
                   ->whereIn('user_id', $userids)
                   ->where('delete_status', 0)
                   ->first();
        if ($check == null) {
            abort(403);
        }

        // if (Auth::id() == $partOrderStatus->user_id) {

        if (in_array(Auth::id(), $userids)) {
            $manufacturer = DB::table('part_order')
                              ->select('*')
                              ->where('order_id', $id)->first();


            if ($user->hasPermissionTo('part-msrp-price')) {
                $catalogDescription = DB::table('part_catalog_description')
                                        ->select('id', 'manufacturer_id', 'dc_part_id', 'mfg_part', 'part_description',
                                            'superseded',
                                            'note', 'uom', 'qty', 'msrp as price')
                                        ->where('manufacturer_id', $manufacturer->manufacturer_id)->get();

            } elseif ($user->hasPermissionTo('part-dealer-price')) {
                $catalogDescription = DB::table('part_catalog_description')
                                        ->select('id', 'manufacturer_id', 'dc_part_id', 'mfg_part', 'part_description',
                                            'superseded',
                                            'note', 'uom', 'qty', 'dealer_price as price')
                                        ->where('manufacturer_id', $manufacturer->manufacturer_id)->get();
            } else {
                $catalogDescription = DB::table('part_catalog_description')
                                        ->select('id', 'manufacturer_id', 'dc_part_id', 'mfg_part', 'part_description',
                                            'superseded',
                                            'note', 'uom', 'qty', 'dealer_price as price')
                                        ->where('manufacturer_id', $manufacturer->manufacturer_id)->get();
            }

            /*  $catalogDescription = DB::table('part_catalog_description')
                                      ->select('id', 'manufacturer_id', 'dc_part_id', 'mfg_part', 'part_description',
                                          'superseded', 'note', 'uom', 'qty', 'msrp as price')
                                      ->where('manufacturer_id', $manufacturer->manufacturer_id)->get();*/

            /*   $partOption = DB::table('part_order_option')
                               ->select('id', 'part_id', 'part_description', 'mfg_part', 'qty', 'qty_ship', 'uom', 'note',
                                   'price', 'shipping', 'inv')->selectRaw('price*qty as sub_total')
                               ->where('part_id', $manufacturer->order_id)->get();*/
            $partOption = DB::table('part_order_option')
                            ->leftJoin('part_catalog_description', function ($join) {
                                $join->on('part_order_option.part_option_id', '=', 'part_catalog_description.id');
                            })
                            ->leftJoin('part_catalog_images', 'part_catalog_description.id', '=',
                                'part_catalog_images.option_id')
                            ->select(
                                'part_order_option.id',
                                'part_order_option.part_id',
                                'part_catalog_description.part_description',
                                'part_catalog_description.mfg_part',
                                'part_order_option.qty',
                                'part_order_option.qty_ship',
                                'part_catalog_description.uom',
                                'part_catalog_description.note',
                                'part_order_option.price',
                                'part_order_option.retail_price',
                                'part_order_option.discount',
                                'part_order_option.discount_type',
                                'part_order_option.final_price',
                                'part_order_option.shipping',
                                'part_order_option.inv',
                                'part_order_option.year_id',
                                'part_order_option.model_id',
                                'part_order_option.part_option_id',
                                'part_catalog_images.filename as image',
                                'part_catalog_description.back_ordered',
                                DB::raw('
            CASE
                WHEN part_order_option.final_price IS NOT NULL AND part_order_option.final_price > 0
                    THEN (part_order_option.final_price * part_order_option.qty)
                WHEN part_order_option.discount_type = "percent" AND part_order_option.discount > 0
                    THEN GREATEST(
                        (part_order_option.price * part_order_option.qty)
                        - ((part_order_option.price * part_order_option.qty) * (part_order_option.discount / 100)),
                        0
                    )
                WHEN part_order_option.discount_type = "flat" AND part_order_option.discount > 0
                    THEN GREATEST(
                        (part_order_option.price * part_order_option.qty) - part_order_option.discount,
                        0
                    )
                ELSE (part_order_option.price * part_order_option.qty)
            END AS sub_total
        ')
                            )
                            ->where('part_order_option.part_id', $manufacturer->order_id)
                            ->groupBy('part_order_option.id')
                            ->get();


// 🔹 Custom Parts with same logic
            $customparts = DB::table('parts_custom')
                             ->select(
                                 '*',
                                 DB::raw('
            CASE
                WHEN parts_custom.final_price IS NOT NULL AND parts_custom.final_price > 0
                    THEN (parts_custom.final_price * parts_custom.qty)
                WHEN parts_custom.discount_type = "percent" AND parts_custom.discount > 0
                    THEN GREATEST(
                        (parts_custom.price * parts_custom.qty)
                        - ((parts_custom.price * parts_custom.qty) * (parts_custom.discount / 100)),
                        0
                    )
                WHEN parts_custom.discount_type = "flat" AND parts_custom.discount > 0
                    THEN GREATEST(
                        (parts_custom.price * parts_custom.qty) - parts_custom.discount,
                        0
                    )
                ELSE (parts_custom.price * parts_custom.qty)
            END AS sub_total
        ')
                             )
                             ->where('order_id', $id)
                             ->get()
                             ->toArray();


// 🧮 Totals
            $total_parts = 0;
            $totalretailparts = 0;

            foreach ($partOption as $partoption) {
                $total_parts += $partoption->sub_total;
                $totalretailparts += ($partoption->retail_price * $partoption->qty);
            }

            if (is_array($customparts)) {
                foreach ($customparts as $custompart) {
                    $total_parts += $custompart->sub_total;
                    $totalretailparts += ($custompart->retail_price * $custompart->qty);
                }
            }

            $data = json_decode($manufacturer->data, true);

            $invoice = DB::table('part_invoice')
                         ->select('*')
                         ->where('order_id', $manufacturer->order_id)
                         ->get()->first();

            $shipping_costs = DB::table('part_shipping_cost')->select('part_shipping_cost.*',
                'users.name')->join('users', 'part_shipping_cost.created_by', '=', 'users.id')
                                ->where('part_shipping_cost.part_id', $id)
                //  ->whereIn('warranty_shipping_cost.created_by', $userids)
                                ->get()->toArray();

            $total_shipping_cost = 0;
            if (count($shipping_costs) > 0) {


                foreach ($shipping_costs as $shipping_cost) {

                    $total_shipping_cost = $total_shipping_cost + $shipping_cost->cost;
                }
            }

            $total_amount = $total_parts + $total_shipping_cost;
            if ($invoice) {
                $transactions = DB::table('part_transactions')
                                  ->where('invoice_id', $invoice->id)
                                  ->where('user_id', $manufacturer->user_id)->get()->toArray();

                $refundtransactions = DB::table('part_refund_transactions')
                                        ->where('invoice_id', $invoice->id)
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
            } else {

                $balance_amount = $total_amount;
                $transactions = array();
                $refundtransactions = array();
            }
            $deposit = $total_amount - $balance_amount;


            $notes = DB::table('part_notes')->select('part_notes.*', 'users.name')->join('users',
                'part_notes.created_from', '=', 'users.id')
                       ->where('part_notes.part_id', $id)
                //  ->whereIn('warranty_notes.created_from', $userids)
                       ->get()->toArray();

            $billing = DB::table('users')
                         ->select('users.id', 'users.name as shipping_name', 'address', 'countries.name as country',
                             'state', 'city', 'zip', 'phone')
                         ->join('countries', 'countries.id', '=', 'users.country')
                         ->where(['users.id' => $parentid])->first();


            if ($partOrderStatus->shipping == 0) {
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
                                  'users_shipping_address.id' => $partOrderStatus->shipping
                              ])->first();
            }

            $attachments = DB::table('part_attachments')->select('part_attachments.*',
                'users.name')->join('users', 'part_attachments.created_by', '=', 'users.id')
                             ->where('part_attachments.part_id', $id)
                // ->whereIn('warranty_attachments.created_by', $userids)
                             ->get()->toArray();

            $user_id = $manufacturer->user_id;
            $user = DB::table('users')
                      ->select('name')
                      ->where('id', $user_id)
                      ->get()->first();
            $clientname = $user->name;


            $dcinvoicepref = dc_invoice_preferences::where(['order_id' => $id, 'type' => 'part'])->first();
            $preferences = json_decode(@$dcinvoicepref->preferences);
            $assined = DB::table('assign_extensions')->select('file_limit', 'extensions')->where('type', '=',
                'parts')->first();
            $file_limit = @$assined->file_limit;
            $extensions = json_decode(@$assined->extensions);
            if ($file_limit == "") {
                $file_limit = 50;
            }
            if (empty($extensions)) {
                $extensions = array();
            }
            $exts = DB::table('fileextensions')->whereIn('id', $extensions)->pluck('extension')->toArray();
            $extns = implode(",", $exts);

            return view('parts.add-parts-order.show',
                [
                    'manufacturer'        => $manufacturer,
                    'parts'               => $catalogDescription,
                    'part_option'         => $partOption,
                    'data'                => $data,
                    'total_cost'          => $total_amount,
                    'deposit'             => $deposit,
                    'balance_amount'      => $balance_amount,
                    'transactions'        => $transactions,
                    'refundtransactions'  => $refundtransactions,
                    'shipping_costs'      => $shipping_costs,
                    'total_shipping_cost' => $total_shipping_cost,
                    'notes'               => $notes,
                    'shipping'            => $shipping,
                    'billing'             => $billing,
                    'total_parts'         => $total_parts,
                    'aud_diposit'         => $aud_diposit,
                    'attachments'         => $attachments,
                    'clientname'          => $clientname,
                    'invoice'             => $invoice,
                    'preferences'         => $preferences,
                    'totalretailparts'    => $totalretailparts,
                    'customparts'         => $customparts,
                    'file_limit'          => $file_limit,
                    'extns'               => $extns

                ]);
        } else {
            abort(403, 'You cannot access it');
        }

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
        if (@$tiers->parts_management == "No") {
            abort(503, 'User does not have the right permissions.');

        }
        $data = $this->buildEditData($id);
        return view('parts.add-parts-order.edit',$data);

    }

    public function buildEditData($id)
    {
        $user = Auth::user();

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

        $check = DB::table('part_order')->select('order_id', 'user_id')
                   ->where('order_id', $id)
                   ->whereIn('user_id', $userids)
                   ->where('delete_status', 0)
                   ->first();
        if ($check == null) {
            abort(403);
        }

        $partOrderStatus = DB::table('part_order')->select('order_id', 'delete_status', 'user_id', 'mfg_status')
                             ->where('order_id', $id)->first();
        if ($partOrderStatus->delete_status == true) {
            abort(403, 'Invalid Order');
        }


        // if (Auth::id() == $partOrderStatus->user_id) {

        if (in_array(Auth::id(), $userids)) {

            $manufacturer = DB::table('part_order')
                              ->select('order_id', 'manufacturer_id', 'manufacturer_name', 'unique_id', 'year', 'model',
                                  'dir_order', 'total', 'first_submitted', 'last_submitted', 'total', 'data',
                                  'mfg_status',
                                  'shipping', 'status', 'user_id')
                              ->where('order_id', $id)->first();


            $partOption = DB::table('part_order_option')
                            ->leftJoin('part_catalog_description', 'part_order_option.part_option_id', '=',
                                'part_catalog_description.id')
                            ->leftJoin(DB::raw('(SELECT option_id, MIN(filename) as filename FROM part_catalog_images GROUP BY option_id) as pci'),
                                'pci.option_id', '=', 'part_catalog_description.id')
                            ->leftJoin(DB::raw('(SELECT option_id, MIN(image_url) as image_url FROM model_image_links GROUP BY option_id) as mil'),
                                'mil.option_id', '=', 'part_catalog_description.id')
                            ->select(
                                'part_order_option.id',
                                'part_order_option.part_id',
                                'part_catalog_description.part_description',
                                'part_catalog_description.mfg_part',
                                'part_order_option.qty',
                                'part_order_option.qty_ship',
                                'part_catalog_description.uom',
                                'part_catalog_description.note',
                                'part_order_option.price',
                                'part_order_option.retail_price',
                                'part_order_option.discount',
                                'part_order_option.discount_type',
                                'part_order_option.final_price',
                                'part_order_option.shipping',
                                'part_order_option.inv',
                                'part_order_option.year_id',
                                'part_order_option.model_id',
                                DB::raw('COALESCE(pci.filename, mil.image_url) as image'),
                                'part_order_option.part_option_id',
                                'part_catalog_description.back_ordered',

                                // 🧮 Corrected subtotal logic
                                DB::raw('
            CASE
                WHEN part_order_option.final_price IS NOT NULL AND part_order_option.final_price > 0
                    THEN (part_order_option.final_price * part_order_option.qty)
                WHEN part_order_option.discount_type = "percent" AND part_order_option.discount > 0
                    THEN ((part_order_option.price * part_order_option.qty) - ((part_order_option.price * part_order_option.qty) * (part_order_option.discount / 100)))
                WHEN part_order_option.discount_type = "flat" AND part_order_option.discount > 0
                    THEN GREATEST((part_order_option.price * part_order_option.qty) - part_order_option.discount, 0)
                ELSE (part_order_option.price * part_order_option.qty)
            END AS sub_total
        ')
                            )
                            ->where('part_order_option.part_id', $id)
                            ->groupBy(
                                'part_order_option.id',
                                'part_order_option.part_id',
                                'part_catalog_description.part_description',
                                'part_catalog_description.mfg_part',
                                'part_order_option.qty',
                                'part_order_option.qty_ship',
                                'part_catalog_description.uom',
                                'part_catalog_description.note',
                                'part_order_option.price',
                                'part_order_option.retail_price',
                                'part_order_option.discount',
                                'part_order_option.discount_type',
                                'part_order_option.final_price',
                                'part_order_option.shipping',
                                'part_order_option.inv',
                                'part_order_option.year_id',
                                'part_order_option.model_id',
                                'pci.filename',
                                'mil.image_url',
                                'part_order_option.part_option_id',
                                'part_catalog_description.back_ordered'
                            )
                            ->get();


// 🔹 Custom parts
            $customparts = DB::table('parts_custom')
                             ->select(
                                 '*',
                                 DB::raw('
            CASE
                WHEN parts_custom.final_price IS NOT NULL AND parts_custom.final_price > 0
                    THEN (parts_custom.final_price * parts_custom.qty)
                WHEN parts_custom.discount_type = "percent" AND parts_custom.discount > 0
                    THEN ((parts_custom.price * parts_custom.qty) - ((parts_custom.price * parts_custom.qty) * (parts_custom.discount / 100)))
                WHEN parts_custom.discount_type = "flat" AND parts_custom.discount > 0
                    THEN GREATEST((parts_custom.price * parts_custom.qty) - parts_custom.discount, 0)
                ELSE (parts_custom.price * parts_custom.qty)
            END AS sub_total
        ')
                             )
                             ->where('order_id', $id)
                             ->get()
                             ->toArray();


// 🧾 Totals
            $total_parts = 0;
            $totalretailparts = 0;
            $total_discount = 0;

            foreach ($partOption as $partoption) {
                $total_parts += $partoption->sub_total;
                $totalretailparts += ($partoption->retail_price * $partoption->qty);
                $original = $partoption->price * $partoption->qty;
                $total_discount += ($original - $partoption->sub_total);
            }

            if (is_array($customparts)) {
                foreach ($customparts as $custompart) {

                    $total_parts += $custompart->sub_total;
                    $totalretailparts += ($custompart->retail_price * $custompart->qty);
                    $original = $custompart->price * $custompart->qty;
                    $total_discount += ($original - $custompart->sub_total);
                }
            }

            /*$year_id = $partOption[ 0 ]->year_id;

            $model_id = $partOption[ 0 ]->model_id;


            $year_name = DB::table('part_years')
                           ->where('id', $year_id)
                           ->first()
                ->year;

            $model_name = DB::table('part_models')
                            ->where('year_id', $year_id)
                            ->where('id', $model_id)
                            ->first()
                ->name;


            $year_model[ 'year_id' ] = $year_id;
            $year_model[ 'year_name' ] = $year_name;
            $year_model[ 'model_id' ] = $model_id;
            $year_model[ 'model_name' ] = $model_name;*/

            $data = json_decode($manufacturer->data, true);


            $address = DB::table('users_shipping_address')->select('id', 'user_id', 'shipping_name', 'method')
                         ->whereIn('user_id', $userids)->get()->toArray();
            //dd($manufacturer);

            if ($manufacturer->shipping == 0) {
                $shipping = DB::table('users')
                              ->select('users.id', 'users.name as shipping_name', 'address',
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
                                  'users_shipping_address.id' => $manufacturer->shipping
                              ])->first();
            }
            $user_id = $manufacturer->user_id;
            $user = DB::table('users')
                      ->select('name')
                      ->where('id', $user_id)
                      ->get()->first();
            $clientname = $user->name;
            $billing = DB::table('users')
                         ->select('users.id', 'users.name as shipping_name', 'address', 'countries.name as country',
                             'state', 'city', 'zip', 'phone')
                         ->join('countries', 'countries.id', '=', 'users.country')
                         ->where(['users.id' => $parentid])->first();

            $years = DB::table('part_years')->where("manufacture_id", $manufacturer->manufacturer_id)
                //->toSql();
                       ->get(["year", "id"]);


            $user = DB::table('users')->select('id', 'parts')->where('id', Auth::id())->first();
            if ($user->parts != null) {
                $parts = json_decode($user->parts);
                $userparts = DB::table('part_manufacturer')->select('id', 'name')->whereIn('id', $parts)->get();

            }

            $notes = DB::table('part_notes')->select('part_notes.*', 'users.name')->join('users',
                'part_notes.created_from', '=', 'users.id')
                       ->where('part_notes.part_id', $id)
                //  ->whereIn('warranty_notes.created_from', $userids)
                       ->get()->toArray();

            $shipping_costs = DB::table('part_shipping_cost')->select('part_shipping_cost.*',
                'users.name')->join('users', 'part_shipping_cost.created_by', '=', 'users.id')
                                ->where('part_shipping_cost.part_id', $id)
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
                         ->where('order_id', $id)
                         ->get()->first();

            if ($invoice) {
                $transactions = DB::table('part_transactions')
                                  ->leftJoin('bankaccounts', 'part_transactions.bank_account', '=', 'bankaccounts.id')
                                  ->select('part_transactions.*', 'bankaccounts.account_number',
                                      'bankaccounts.account_name', 'bankaccounts.currency as bankcurrency',
                                      'bankaccounts.bank_name')
                                  ->where('part_transactions.invoice_id', $invoice->id)
                                  ->get()->toArray();

                $refundtransactions = DB::table('part_refund_transactions')
                                        ->where('invoice_id', $invoice->id)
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
                $aud_diposit = 0;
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
                //   $balance_amount = $orders[ 0 ]->fulfilled;
            } else {

                $balance_amount = $total_amount;
                $transactions = array();
                $refundtransactions = array();
                $aud_diposit = 0;
            }

            $deposit = $total_amount - $balance_amount;

            $dcinvoicepref = dc_invoice_preferences::where(['order_id' => $id, 'type' => 'part'])->first();
            $preferences = json_decode(@$dcinvoicepref->preferences);

            $attachments = DB::table('part_attachments')->select('part_attachments.*',
                'users.name')->join('users', 'part_attachments.created_by', '=', 'users.id')
                             ->where('part_attachments.part_id', $id)
                // ->whereIn('warranty_attachments.created_by', $userids)
                             ->get()->toArray();
            $assined = DB::table('assign_extensions')->select('file_limit', 'extensions', 'file_no')->where('type', '=',
                'parts')->first();
            $file_limit = @$assined->file_limit;

            $extensions = json_decode(@$assined->extensions);
            if ($file_limit == "") {
                $file_limit = 0;
            }
            if (empty($extensions)) {
                $extensions = array();
            }
            $exts = Fileextension::whereIn('id', $extensions)->pluck('extension')->toArray();
            $extns = implode(",", $exts);

            if ($extns == "") {
                $extns = ".text";
            }
            $file_no = @$assined->file_no;

            if ($file_no == "") {
                $file_no = 0;
            }


            $parts_trackingids = DB::table('parts_tracking_id')->where('order_id', $id)->where('type',
                'part')->get()->toArray();
            $partstracking = array();
            $partscustomtracking = array();
            foreach ($parts_trackingids as $trackingid) {

                $partorder_id = $trackingid->parts;
                $t = $trackingid->tracking_id;

                $customtrack = @explode("_", @$partorder_id);

                if (@$customtrack[ 1 ] == "custom") {
                    $partscustomtracking [ @$customtrack[ 0 ] ] = @$t;
                } else {
                    $partstracking [ @$customtrack[ 0 ] ] = @$t;
                }

            }

            return
                [
                    'manufacturer'        => $manufacturer,
                    // 'parts'        => $catalogDescription,
                    'part_option'         => $partOption,
                    'data'                => $data,
                    'address'             => $address,
                    'shipping'            => $shipping,
                    'billing'             => $billing,
                    //  'year_model'   => $year_model,
                    'years'               => $years,
                    'partsearching'       => $userparts,
                    'notes'               => $notes,
                    'shipping_costs'      => $shipping_costs,
                    'total_shipping_cost' => $total_shipping_cost,
                    'total_parts'         => $total_parts,
                    'invoice'             => $invoice,
                    'clientname'          => $clientname,
                    'deposit'             => $deposit,
                    'balance_amount'      => $balance_amount,
                    'aud_diposit'         => $aud_diposit,
                    'transactions'        => $transactions,
                    'refundtransactions'  => $refundtransactions,
                    'total_amount'        => $total_amount,
                    'preferences'         => $preferences,
                    'totalretailparts'    => $totalretailparts,
                    'attachments'         => $attachments,
                    'customparts'         => $customparts,
                    'file_limit'          => $file_limit,
                    'extns'               => $extns,
                    'file_no'             => $file_no,
                    'partstracking'       => $partstracking,
                    'partscustomtracking' => $partscustomtracking,
                    'dcinvoicepref'       => $dcinvoicepref,
                    'total_discount'      => $total_discount,

                ];
        } else {
            abort(403, 'You cannot access it');
        }

    }

    public function quickParts($id)
    {
        $data = $this->buildEditData($id);

        // ❗ Render ONLY the parts tab
        return view('parts.add-parts-order.partials.parts', $data);
    }
    public function quickAttachments($id)
    {
        $data = $this->buildEditData($id);

        // ❗ Render ONLY the parts tab
        return view('parts.add-parts-order.partials.attachments', $data);
    }

    public function quickNotes($id)
    {
        $data = $this->buildEditData($id);

        // ❗ Render ONLY the parts tab
        return view('parts.add-parts-order.partials.notes', $data);
    }

    public function quickReview($id)
    {
        $data = $this->buildEditData($id);

        // Flag to make partials READ-ONLY
        $data['review'] = true;

        return view('parts.add-parts-order.partials.review', $data);
    }

    /**
     * @param Request $request
     * @param int     $id
     * @return \Illuminate\Database\Eloquent\Model|\Illuminate\Database\Query\Builder|object|null
     */
    public function apiEditUpdateTable(Request $request, int $id, int $userId = null)
    {

        if ($userId > 0) {
            $user_id = $userId;

            $permisson = DB::select("SELECT R.name AS RoleName ,P.id As PermissionID, P.name AS PermissionName FROM model_has_roles ur
                                                INNER JOIN roles R on ur.role_id = R.id
                                                INNER JOIN role_has_permissions rp on R.id = rp.role_id
                                                INNER JOIN permissions P on rp.Permission_id = P.id
                                                WHERE ur.model_id = $user_id and (P.name = 'part-msrp-price' or P.name = 'part-dealer-price')");

            $user = Auth::user();
            $user_permission = $permisson[ 0 ]->PermissionName;
            if ($user_permission == "part-msrp-price") {
                $data = DB::table('part_catalog_description')
                          ->select('id', 'manufacturer_id', 'dc_part_id', 'mfg_part', 'part_description', 'superseded',
                              'note', 'uom', 'qty', 'msrp', 'dealer_price', 'image', 'back_ordered')
                          ->where(['id' => $id])->first();

                $finalPrice = 0;
                $finalPriceretail = 0;
                // Get existing boat base percentage data (stored as JSON in the database)
                $part_dealer_percentage = $user->part_dealer_percentage ?? [];

                $part_retail_percentage = $user->part_retail_percentage ?? [];

                if (isset($part_dealer_percentage) && array_key_exists($data->manufacturer_id,
                        $part_dealer_percentage)) {

                    $priced = ($part_dealer_percentage[ $data->manufacturer_id ] / 100) * $data->dealer_price;
                    $finalPrice = ($data->dealer_price) + $priced;


                }
                if (isset($part_retail_percentage) && array_key_exists($data->manufacturer_id,
                        $part_retail_percentage)) {


                    $pricer = ($part_retail_percentage[ $data->manufacturer_id ] / 100) * $data->msrp;

                    $finalPriceretail = ($data->msrp) + $pricer;
                }


                $data = [
                    'id'               => $data->id,
                    'manufacturer_id'  => $data->manufacturer_id,
                    'dc_part_id'       => $data->dc_part_id,
                    'mfg_part'         => $data->mfg_part,
                    'part_description' => $data->part_description,
                    'superseded'       => $data->superseded,
                    'note'             => $data->note,
                    'uom'              => $data->uom,
                    'qty'              => $data->qty,
                    'dealer_price'     => $finalPrice,
                    'retail_price'     => $finalPriceretail,
                    'image'            => $data->image,
                    'back_ordered'     => $data->back_ordered,
                ];

                //   return $data;
            } elseif ($user_permission == "part-dealer-price") {
                $data = DB::table('part_catalog_description')
                          ->select('id', 'manufacturer_id', 'dc_part_id', 'mfg_part', 'part_description', 'superseded',
                              'note', 'uom', 'qty', 'dealer_price', 'msrp', 'image', 'back_ordered')
                          ->where(['id' => $id])->first();

                $finalPrice = 0;
                $finalPriceretail = 0;
                // Get existing boat base percentage data (stored as JSON in the database)
                $part_dealer_percentage = $user->part_dealer_percentage ?? [];

                $part_retail_percentage = $user->part_retail_percentage ?? [];

                if (isset($part_dealer_percentage) && array_key_exists($data->manufacturer_id,
                        $part_dealer_percentage)) {

                    $priced = ($part_dealer_percentage[ $data->manufacturer_id ] / 100) * $data->dealer_price;
                    $finalPrice = ($data->dealer_price) + $priced;


                }
                if (isset($part_retail_percentage) && array_key_exists($data->manufacturer_id,
                        $part_retail_percentage)) {


                    $pricer = ($part_retail_percentage[ $data->manufacturer_id ] / 100) * $data->msrp;

                    $finalPriceretail = ($data->msrp) + $pricer;
                }


                $data = [
                    'id'               => $data->id,
                    'manufacturer_id'  => $data->manufacturer_id,
                    'dc_part_id'       => $data->dc_part_id,
                    'mfg_part'         => $data->mfg_part,
                    'part_description' => $data->part_description,
                    'superseded'       => $data->superseded,
                    'note'             => $data->note,
                    'uom'              => $data->uom,
                    'qty'              => $data->qty,
                    'dealer_price'     => $finalPrice,
                    'retail_price'     => $finalPriceretail,
                    'image'            => $data->image,
                    'back_ordered'     => $data->back_ordered,
                ];

                //  return $data;
            } else {
                $data = DB::table('part_catalog_description')
                          ->select('id', 'manufacturer_id', 'dc_part_id', 'mfg_part', 'part_description', 'superseded',
                              'note', 'uom', 'qty', 'dealer_price', 'msrp', 'image', 'back_ordered')
                          ->where(['id' => $id])->first();

                $finalPrice = 0;
                $finalPriceretail = 0;
                // Get existing boat base percentage data (stored as JSON in the database)
                $part_dealer_percentage = $user->part_dealer_percentage ?? [];

                $part_retail_percentage = $user->part_retail_percentage ?? [];

                if (isset($part_dealer_percentage) && array_key_exists($data->manufacturer_id,
                        $part_dealer_percentage)) {

                    $priced = ($part_dealer_percentage[ $data->manufacturer_id ] / 100) * $data->dealer_price;
                    $finalPrice = ($data->dealer_price) + $priced;


                }
                if (isset($part_retail_percentage) && array_key_exists($data->manufacturer_id,
                        $part_retail_percentage)) {


                    $pricer = ($part_retail_percentage[ $data->manufacturer_id ] / 100) * $data->msrp;

                    $finalPriceretail = ($data->msrp) + $pricer;
                }


                $data = [
                    'id'               => $data->id,
                    'manufacturer_id'  => $data->manufacturer_id,
                    'dc_part_id'       => $data->dc_part_id,
                    'mfg_part'         => $data->mfg_part,
                    'part_description' => $data->part_description,
                    'superseded'       => $data->superseded,
                    'note'             => $data->note,
                    'uom'              => $data->uom,
                    'qty'              => $data->qty,
                    'dealer_price'     => $finalPrice,
                    'retail_price'     => $finalPriceretail,
                    'image'            => $data->image,
                    'back_ordered'     => $data->back_ordered,
                ];

                // return $data;
            }
        } else {
            $user = Auth::user();
            if ($user->hasPermissionTo('part-msrp-price')) {
                $data = DB::table('part_catalog_description')
                          ->select('id', 'manufacturer_id', 'dc_part_id', 'mfg_part', 'part_description', 'superseded',
                              'note', 'uom', 'qty', 'msrp', 'dealer_price', 'image', 'back_ordered')
                          ->where(['id' => $id])->first();


                $finalPrice = 0;
                $finalPriceretail = 0;
                // Get existing boat base percentage data (stored as JSON in the database)
                $part_dealer_percentage = $user->part_dealer_percentage ?? [];

                $part_retail_percentage = $user->part_retail_percentage ?? [];

                if (isset($part_dealer_percentage) && array_key_exists($data->manufacturer_id,
                        $part_dealer_percentage)) {

                    $priced = ($part_dealer_percentage[ $data->manufacturer_id ] / 100) * $data->dealer_price;
                    $finalPrice = ($data->dealer_price) + $priced;


                }
                if (isset($part_retail_percentage) && array_key_exists($data->manufacturer_id,
                        $part_retail_percentage)) {


                    $pricer = ($part_retail_percentage[ $data->manufacturer_id ] / 100) * $data->msrp;

                    $finalPriceretail = ($data->msrp) + $pricer;
                }


                $data = [
                    'id'               => $data->id,
                    'manufacturer_id'  => $data->manufacturer_id,
                    'dc_part_id'       => $data->dc_part_id,
                    'mfg_part'         => $data->mfg_part,
                    'part_description' => $data->part_description,
                    'superseded'       => $data->superseded,
                    'note'             => $data->note,
                    'uom'              => $data->uom,
                    'qty'              => $data->qty,
                    'dealer_price'     => $finalPrice,
                    'retail_price'     => $finalPriceretail,
                    'image'            => $data->image,
                    'back_ordered'     => $data->back_ordered,
                ];

                // return $data;

            } elseif ($user->hasPermissionTo('part-dealer-price')) {
                $data = DB::table('part_catalog_description')
                          ->select('id', 'manufacturer_id', 'dc_part_id', 'mfg_part', 'part_description', 'superseded',
                              'note', 'uom', 'qty', 'dealer_price', 'msrp', 'image', 'back_ordered')
                          ->where(['id' => $id])->first();

                $finalPrice = 0;
                $finalPriceretail = 0;
                // Get existing boat base percentage data (stored as JSON in the database)
                $part_dealer_percentage = $user->part_dealer_percentage ?? [];

                $part_retail_percentage = $user->part_retail_percentage ?? [];

                if (isset($part_dealer_percentage) && array_key_exists($data->manufacturer_id,
                        $part_dealer_percentage)) {

                    $priced = ($part_dealer_percentage[ $data->manufacturer_id ] / 100) * $data->dealer_price;
                    $finalPrice = ($data->dealer_price) + $priced;


                }
                if (isset($part_retail_percentage) && array_key_exists($data->manufacturer_id,
                        $part_retail_percentage)) {


                    $pricer = ($part_retail_percentage[ $data->manufacturer_id ] / 100) * $data->msrp;

                    $finalPriceretail = ($data->msrp) + $pricer;
                }


                $data = [
                    'id'               => $data->id,
                    'manufacturer_id'  => $data->manufacturer_id,
                    'dc_part_id'       => $data->dc_part_id,
                    'mfg_part'         => $data->mfg_part,
                    'part_description' => $data->part_description,
                    'superseded'       => $data->superseded,
                    'note'             => $data->note,
                    'uom'              => $data->uom,
                    'qty'              => $data->qty,
                    'dealer_price'     => $finalPrice,
                    'retail_price'     => $finalPriceretail,
                    'image'            => $data->image,
                    'back_ordered'     => $data->back_ordered,
                ];

                // return $data;
            } else {
                $data = DB::table('part_catalog_description')
                          ->select('id', 'manufacturer_id', 'dc_part_id', 'mfg_part', 'part_description', 'superseded',
                              'note', 'uom', 'qty', 'dealer_price', 'msrp', 'image', 'back_ordered')
                          ->where(['id' => $id])->first();

                $finalPrice = 0;
                $finalPriceretail = 0;
                // Get existing boat base percentage data (stored as JSON in the database)
                $part_dealer_percentage = $user->part_dealer_percentage ?? [];

                $part_retail_percentage = $user->part_retail_percentage ?? [];

                if (isset($part_dealer_percentage) && array_key_exists($data->manufacturer_id,
                        $part_dealer_percentage)) {

                    $priced = ($part_dealer_percentage[ $data->manufacturer_id ] / 100) * $data->dealer_price;
                    $finalPrice = ($data->dealer_price) + $priced;


                }
                if (isset($part_retail_percentage) && array_key_exists($data->manufacturer_id,
                        $part_retail_percentage)) {


                    $pricer = ($part_retail_percentage[ $data->manufacturer_id ] / 100) * $data->msrp;

                    $finalPriceretail = ($data->msrp) + $pricer;
                }

                $data = [
                    'id'               => $data->id,
                    'manufacturer_id'  => $data->manufacturer_id,
                    'dc_part_id'       => $data->dc_part_id,
                    'mfg_part'         => $data->mfg_part,
                    'part_description' => $data->part_description,
                    'superseded'       => $data->superseded,
                    'note'             => $data->note,
                    'uom'              => $data->uom,
                    'qty'              => $data->qty,
                    'dealer_price'     => $finalPrice,
                    'retail_price'     => $finalPriceretail,
                    'image'            => $data->image,
                    'back_ordered'     => $data->back_ordered,
                ];

                // return $data;
            }
        }


        $manufacturerId = (int)$data[ 'manufacturer_id' ];
        $mfgPart = $data[ 'mfg_part' ];
        $partDescription = $data[ 'part_description' ];
        $part_option_id = $data[ 'id' ];
        $qty = (int)$request->quantity;
        $qtyShip = '';
        $uom = $data[ 'uom' ];
        $note = $data[ 'note' ];
        $price = (double)$data[ 'dealer_price' ];
        $retail_price = (double)$data[ 'retail_price' ];
        $created = date('Y-m-d H:i:s');
        $updated = date('Y-m-d H:i:s');
        $year_id = $request->year_id;
        $model_id = $request->model_id;
        if ($year_id == null) {
            $year_id = 'null';
        }
        if ($model_id == null) {
            $model_id = 'null';
        }

        $partdata = DB::table('part_order')
                      ->select('data', 'total')
                      ->where('order_id', $request->order_id)->first();

        $item = json_decode($partdata->data);
        $item[] = $part_option_id;


        $user_id = Auth::id();
        DB::insert("INSERT INTO `part_order_option` (`part_id`, `user_id`, `manufacturer_id`,`year_id`,`model_id`, `part_option_id`,`qty`, `qty_ship`, `price`,`retail_price`, `shipping`, `inv`, `created_at`, `updated_at` )
                                    VALUES($request->order_id, $user_id, $manufacturerId,$year_id,$model_id,$part_option_id, $qty,'$qtyShip', $price,$retail_price, '', '', '$created', '$updated')");
        $lastid = DB::getPdo()->lastInsertId();

        // 🧩 Part order options
        $partOptions = DB::table('part_order_option')
                         ->select(
                             DB::raw('
            CASE
                WHEN final_price IS NOT NULL AND final_price > 0
                    THEN (final_price * qty)
                WHEN discount_type = "percent" AND discount > 0
                    THEN GREATEST((price * qty) - ((price * qty) * (discount / 100)), 0)
                WHEN discount_type = "flat" AND discount > 0
                    THEN GREATEST((price * qty) - discount, 0)
                ELSE (price * qty)
            END AS sub_total
        ')
                         )
                         ->where('part_id', $request->order_id)
                         ->get();


// 🧩 Custom parts (same logic)
        $customParts = DB::table('parts_custom')
                         ->select(
                             DB::raw('
            CASE
                WHEN final_price IS NOT NULL AND final_price > 0
                    THEN (final_price * qty)
                WHEN discount_type = "percent" AND discount > 0
                    THEN GREATEST((price * qty) - ((price * qty) * (discount / 100)), 0)
                WHEN discount_type = "flat" AND discount > 0
                    THEN GREATEST((price * qty) - discount, 0)
                ELSE (price * qty)
            END AS sub_total
        ')
                         )
                         ->where('order_id', $request->order_id)
                         ->get();


// 🧾 Calculate final total
        $final_amount = 0;

        foreach ($partOptions as $part) {
            $final_amount += $part->sub_total;
        }

        foreach ($customParts as $custom) {
            $final_amount += $custom->sub_total;
        }

        $updateOrder = [
            'total'          => $final_amount,
            'description'    => 'Order ' . $request->order_id,
            'data'           => json_encode($item),
            'last_submitted' => $request->last_submitted,
            'updated_at'     => $request->last_submitted,
            // 'mfg_status'      => $request->manufacturer_status,
        ];


        $update = DB::table('part_order')->where('order_id', $request->order_id)->update($updateOrder);

        $invoicedata = [
            'amount'     => $final_amount,
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        $invoiceid = DB::table('part_invoice')->where('order_id', $request->order_id)->update($invoicedata);

        $logs = [
            'description'  => $partDescription,
            'mfg_part'     => $mfgPart,
            'qty'          => $qty,
            'uom'          => $uom,
            'mfg_comments' => $note,
            'price'        => $price,
            'retail_price' => $retail_price,
            'sub_total'    => $price * $qty,
        ];

        $partname = getPartName();
        $name = Auth::user()->name;
        $log = "$name Updated <b>'.$partname.' Order ID: $id</b><br>";

        $log .= '<hr>Description: <strong>' . $logs[ 'description' ] . '</strong><br>Mfg Part: <strong>' . $logs[ 'mfg_part' ] . '</strong><br>Quantity: <strong>' . $logs[ 'qty' ] .
            '</strong><br>UOM: <strong>' . $logs[ 'uom' ] . '</strong><br>Mfg Comment: <strong>' . $logs[ 'mfg_comments' ] . '</strong><br>
                Price: <strong>$' . $logs[ 'price' ] . '</strong> | Sub-Total <strong>$' . $logs[ 'sub_total' ] . '</strong><hr>';


        \OrderLogActivity::OrderaddToLog($log, $type = 'part', $id);

        $data = DB::table('part_order_option')
                  ->leftJoin('part_catalog_description', 'part_order_option.part_option_id', '=',
                      'part_catalog_description.id')
                  ->leftJoin('part_catalog_images', 'part_catalog_description.id', '=', 'part_catalog_images.option_id')
                  ->leftJoin('model_image_links', 'part_catalog_description.id', '=', 'model_image_links.option_id')
                  ->select(
                      'part_order_option.id',
                      'part_order_option.part_id',
                      'part_catalog_description.part_description',
                      'part_catalog_description.mfg_part',
                      'part_order_option.qty',
                      'part_order_option.qty_ship',
                      'part_catalog_description.uom',
                      'part_catalog_description.note',
                      'part_order_option.price as dealer_price',
                      'part_order_option.retail_price',
                      'part_order_option.discount',
                      'part_order_option.discount_type',
                      'part_order_option.final_price',
                      'part_order_option.shipping',
                      'part_order_option.inv',
                      'part_order_option.year_id',
                      'part_order_option.model_id',
                      DB::raw('COALESCE(part_catalog_images.filename, model_image_links.image_url) as image'),
                      'part_order_option.part_option_id',
                      'part_catalog_description.back_ordered',
                      // 🧮 Subtotal with full logic
                      DB::raw('
            CASE
                WHEN part_order_option.final_price IS NOT NULL AND part_order_option.final_price > 0
                    THEN (part_order_option.final_price * part_order_option.qty)
                WHEN part_order_option.discount_type = "percent" AND part_order_option.discount > 0
                    THEN GREATEST(
                        (part_order_option.price * part_order_option.qty)
                        - ((part_order_option.price * part_order_option.qty) * (part_order_option.discount / 100)),
                        0
                    )
                WHEN part_order_option.discount_type = "flat" AND part_order_option.discount > 0
                    THEN GREATEST(
                        (part_order_option.price * part_order_option.qty) - part_order_option.discount,
                        0
                    )
                ELSE (part_order_option.price * part_order_option.qty)
            END AS sub_total
        ')
                  )
                  ->where('part_order_option.id', $lastid)
                  ->first();


        return $data;


    }

    /**
     * It will update & save the record to the database
     *
     * @param Request $request
     * @param         $id
     * @return bool
     */
    public function apiEditSaveSubmit(Request $request, $id)
    {
        $user = Auth::id();
        /* $ajaxData = @$request->data;

         $splice = array_splice($ajaxData, 1);

         if (empty($splice)) {
             //return false;
             $request->final_amount = 0;
         }

         $item = [];
         foreach ($splice as $value) {
             $item[] = $value[ 'id' ];
         }*/


        $updateOrder = [
            //  'total'          => $request->final_amount,
            //'fulfilled'       => $balanceAmount->fulfilled,
            'dir_order'      => $request->dir_order,
            //'mfg_order'       => $request->mfg_order,
            //  'description'    => 'Order ' . $id,
            // 'data'           => json_encode($item),
            'last_submitted' => $request->last_submitted,
            'updated_at'     => $request->last_submitted,
            // 'mfg_status'      => $request->manufacturer_status,
        ];
        //dd($updateOrder);
        if (isset($request->status_check)) {
        } else {
            //$updateOrder[ 'mfg_status' ] = 'Drafted';
        }

        $update = DB::table('part_order')->where('order_id', $id)->update($updateOrder);

        /*  $invoicedata = [
              'amount'     => $request->final_amount,
              'updated_at' => date('Y-m-d H:i:s'),
          ];

          $invoiceid = DB::table('part_invoice')->where('order_id', $id)->update($invoicedata);*/


        //  $delete = DB::table('part_order_option')->where('part_id', $request->order_id)->delete();

        $manufacturer_id = $request->manufacturer_id;
        $year_id = $request->year_id;
        $model_id = $request->model_id;

        /* if ($year_id == "" && $model_id == "") {
             $year = $request->year;
             $model = $request->model;

             $year_id = DB::table('part_years')
                          ->where('manufacture_id', $manufacturer_id)
                          ->where('year', 'LIKE', "%$year%")
                          ->first()
                 ->id;

             $model_id = DB::table('part_models')
                           ->where('manufacture_id', $manufacturer_id)
                           ->where('year_id', $year_id)
                           ->where('name', 'LIKE', "%$model%")
                           ->first()
                 ->id;
         }*/


        /* $logs = [];
         foreach ($splice as $value) {

             $manufacturerId = (int)$request->manufacturer_id;
             $mfgPart = $value[ 'mfg_part' ];
             $partDescription = $value[ 'desc' ];
             $part_option_id = $value[ 'id' ];
             $qty = (int)$value[ 'qty' ];
             $qtyShip = '';
             $uom = $value[ 'uom' ];
             $note = $value[ 'note' ];
             $price = (double)$value[ 'dealer_price' ];
             $retail_price = (double)$value[ 'retail_price' ];
             $shipping = $value[ 'shipping' ];
             $inv = $value[ 'inv' ];
             $created = date('Y-m-d H:i:s');
             $updated = date('Y-m-d H:i:s');
             if ($year_id == null) {
                 $year_id = 'null';
             }
             if ($model_id == null) {
                 $model_id = 'null';
             }

             DB::insert("INSERT INTO `part_order_option` (`part_id`, `user_id`, `manufacturer_id`,`year_id`,`model_id`, `part_option_id`,`qty`, `qty_ship`, `price`,`retail_price`, `shipping`, `inv`, `created_at`, `updated_at` )
                                     VALUES($request->order_id, $user, $request->manufacturer_id,$year_id,$model_id,$part_option_id, $qty,'$qtyShip', $price,$retail_price, '', '', '$created', '$updated')");
             $logs[] = [
                 'description'  => $partDescription,
                 'mfg_part'     => $mfgPart,
                 'qty'          => $qty,
                 'uom'          => $uom,
                 'mfg_comments' => $note,
                 'price'        => $price,
                 'retail_price' => $retail_price,
                 'sub_total'    => $price * $qty,
             ];
         }

         $name = Auth::user()->name;
         $log = "$name Updated <b>Part Order ID: $id</b><br>";
         foreach ($logs as $set) {
             $log .= '<hr>Description: <strong>' . $set[ 'description' ] . '</strong><br>Mfg Part: <strong>' . $set[ 'mfg_part' ] . '</strong><br>Quantity: <strong>' . $set[ 'qty' ] .
                 '</strong><br>UOM: <strong>' . $set[ 'uom' ] . '</strong><br>Mfg Comment: <strong>' . $set[ 'mfg_comments' ] . '</strong><br>
                 Price: <strong>$' . $set[ 'price' ] . '</strong> | Sub-Total <strong>$' . $set[ 'sub_total' ] . '</strong><hr>';
         }

         \OrderLogActivity::OrderaddToLog($log, $type = 'part', $id);*/

        $partname = getPartName();
        $check = \request()->session()->flash('success', $partname . ' Order Updated successfully.');


        return $id;
    }

    /**
     * It will update & permanently save the record to the database
     *
     * @param Request $request
     * @param         $id
     * @return bool
     */
    public function apiEditSubmit(Request $request, $id)
    {
        //print_r($request->all()); die;
        $user = Auth::id();
        //  $ajaxData = $request->data;
        // $splice = array_splice($ajaxData, 1);

        if (empty($splice)) {
            //return false;
            $request->final_amount = 0;
        }

        /*  $item = [];
          foreach ($splice as $value) {
              $item[] = $value[ 'id' ];
          }*/


        $updateOrder = [
            //  'total'          => $request->final_amount,
            //   'fulfilled'       => $request->final_amount,
            'dir_order'      => $request->dir_order,
            //'mfg_order'       => $request->mfg_order,
            //  'description'    => 'Order ' . $id,
            //  'data'           => json_encode($item),
            'last_submitted' => $request->last_submitted,
            'updated_at'     => $request->last_submitted,
            'status'         => 1,
            'mfg_status'     => $request->status,
        ];

        $update = DB::table('part_order')->where('order_id', $id)->update($updateOrder);

        /*   $invoicedata = [
               'amount'     => $request->final_amount,
               'updated_at' => date('Y-m-d H:i:s'),
           ];
           $invoiceid = DB::table('part_invoice')->where('order_id', $id)->update($invoicedata);*/


        /*  $delete = DB::table('part_order_option')->where('part_id', $request->order_id)->delete();*/

        $manufacturer_id = $request->manufacturer_id;
        $year_id = $request->year_id;
        $model_id = $request->model_id;
        /* if ($year_id == "" && $model_id == "") {
             $year = $request->year;
             $model = $request->model;

             $year_id = DB::table('part_years')
                          ->where('manufacture_id', $manufacturer_id)
                          ->where('year', 'LIKE', "%$year%")
                          ->first()
                 ->id;

             $model_id = DB::table('part_models')
                           ->where('manufacture_id', $manufacturer_id)
                           ->where('year_id', $year_id)
                           ->where('name', 'LIKE', "%$model%")
                           ->first()
                 ->id;
         }*/

        /*  $logs = [];
          foreach ($splice as $value) {

              $manufacturerId = (int)$request->manufacturer_id;
              $mfgPart = $value[ 'mfg_part' ];
              $partDescription = $value[ 'desc' ];
              $part_option_id = $value[ 'id' ];
              $qty = (int)$value[ 'qty' ];
              $qtyShip = '';
              $uom = $value[ 'uom' ];
              $note = $value[ 'note' ];
              $price = (double)$value[ 'dealer_price' ];
              $retail_price = (double)$value[ 'retail_price' ];
              $shipping = $value[ 'shipping' ];
              $inv = $value[ 'inv' ];
              $updated = date('Y-m-d H:i:s');
              if ($year_id == null) {
                  $year_id = 'null';
              }
              if ($model_id == null) {
                  $model_id = 'null';
              }


              DB::insert("INSERT INTO `part_order_option` (`part_id`, `user_id`, `manufacturer_id`,`year_id`,`model_id`, `part_option_id`,`qty`, `qty_ship`, `price`,`retail_price`, `shipping`, `inv`, `updated_at` )
                                      VALUES($request->order_id, $user, $request->manufacturer_id,$year_id,$model_id,$part_option_id, $qty,'$qtyShip', $price,$retail_price, '', '', '$updated')");
              $logs[] = [
                  'description'  => $partDescription,
                  'mfg_part'     => $mfgPart,
                  'qty'          => $qty,
                  'uom'          => $uom,
                  'mfg_comments' => $note,
                  'price'        => $price,
                  'retail_price' => $retail_price,
                  'sub_total'    => $price * $qty,
              ];
          }
          $name = Auth::user()->name;
          $log = "$name Updated a new Part<br>
                      Order Id: <b>$id</b><br>";

          foreach ($logs as $set) {
              $log .= '<hr>Description: <strong>' . $set[ 'description' ] . '</strong><br>Mfg Part: <strong>' . $set[ 'mfg_part' ] . '</strong><br>Quantity: <strong>' . $set[ 'qty' ] .
                  '</strong><br>UOM: <strong>' . $set[ 'uom' ] . '</strong><br>Mfg Comment: <strong>' . $set[ 'mfg_comments' ] . '</strong><br>
                  Price: <strong>$' . $set[ 'price' ] . '</strong> | Sub-Total <strong>$' . $set[ 'sub_total' ] . '</strong><hr>';
          }

          \OrderLogActivity::OrderaddToLog($log, $type = 'part', $id);

          */


        // NotificationMessageCenter::adminNotification($user, $id, 'part');
        //NotificationMessageCenter::userNotification($user, $id, 'part');

        //Mail
        $queryForEmail = DB::table('part_order')->select('manufacturer_name', 'year', 'model', 'status', 'mfg_status')
                           ->where('order_id', $id)->first();

        if ($queryForEmail->status == 1 && $queryForEmail->mfg_status == 'Submitted') {
            $emailQuery = DB::table('email_preferences_admin')->select('email')
                            ->where(['type' => 'part'])->get()->toArray();
            $email = [];
            foreach ($emailQuery as $value) {
                $email[] = trim($value->email);
            }

            $partname = getPartName();
            $send = [
                'email'    => $email,
                'order_id' => $id,
                'subject'  => env('APP_NAME') . " - New $partname Order Notification",
                'content'  => [
                    'user_name' => ucfirst(Auth::user()->name),
                    'brand'     => $queryForEmail->manufacturer_name,
                    'year'      => $queryForEmail->year,
                    'model'     => $queryForEmail->model,
                ],
            ];


            try {
                EmailTemplatesController::sendEmail($send, "create_part_order", "admin");
            } catch (\Exception $e) {
            }


            /* Mail::send('mail.part_create_mail', $send, function ($message) use ($send) {
                 $message->to($send[ 'email' ])->subject($send[ 'subject' ]);
             });*/
        } elseif ($queryForEmail->mfg_status == 'Info Required') {
            $emailQuery = DB::table('email_preferences_admin')->select('email')
                            ->where(['type' => 'part'])->get()->toArray();
            $email = [];
            foreach ($emailQuery as $value) {
                $email[] = trim($value->email);
            }
            $partname = getPartName();
            $send = [
                'email'    => $email,
                'order_id' => $id,
                'subject'  => "Notification for $partname Order ID: $id",
                'content'  => [
                    'user_name' => ucfirst(Auth::user()->name),
                    'brand'     => $queryForEmail->manufacturer_name,
                    'year'      => $queryForEmail->year,
                    'model'     => $queryForEmail->model,
                ],
            ];
            try {
                EmailTemplatesController::sendEmail($send, "resubmitted_part_order", "admin");
            } catch (\Exception $e) {
            }


            /* Mail::send('mail.part_resubmitted_mail', $send, function ($message) use ($send) {
                 $message->to($send[ 'email' ])->subject($send[ 'subject' ]);
             });*/
            $updateInfoRequired = DB::table('part_order')->where(['order_id' => $id])->update(['mfg_status' => 'Resubmitted']);
        }

        $check = \request()->session()->flash('success', $partname . ' Order Updated successfully.');

        return $id;

    }

    /**
     * It will get address
     *
     * @param Request $request
     * @param int     $addressId
     * @return object
     */
    public function apiChangeShippingAddress(Request $request, int $addressId)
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

        if ($addressId > 0) {

            $user_shipping = DB::table('users_shipping_address')->select('id', 'user_id', 'shipping_name', 'method')
                               ->where('id', $addressId)->get()->first();
            $shipping_method = $user_shipping->method;
        } else {
            $shipping_method = 0;

        }

        $updateOrder = [

            'shipping'        => (int)$addressId,
            'req_ship_method' => (int)$shipping_method == 0 ? 33 : (int)$shipping_method,

        ];

        $update = DB::table('part_order')->where('order_id', $request->part_id)->update($updateOrder);

        if ($addressId == 0) {
            $address = DB::table('users')
                         ->select('users.id', 'users.name as shipping_name', 'address', 'countries.name as country',
                             'state', 'city', 'zip', 'phone')
                         ->join('countries', 'countries.id', '=', 'users.country')
                         ->where(['users.id' => $parentid])
                ///  ->whereIn(['users.id' => $userids])
                         ->first();

            return $address;
        } else {

            $partorder = DB::table('part_order')
                           ->select('part_order.*')
                           ->where('order_id', $request->part_id)
                           ->first();
            $address = DB::table('users_shipping_address')
                         ->select('users_shipping_address.id', 'user_id', 'shipping_name', 'address',
                             'city', 'state', 'countries.name as co',
                             'zip', 'phone', 'carrier', 'comment', 'default')
                         ->join('countries', 'countries.id', '=', 'users_shipping_address.country')
                         ->join('shipping_method', 'shipping_method.id', '=',
                             'users_shipping_address.method')
                         ->where([
                             'users_shipping_address.id' => $addressId,
                             //   'users_shipping_address.user_id' => $partorder->user_id
                         ])->first();


            return $address;
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param int                      $id
     * @return Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     * @return Response
     */
    public function destroy($id)
    {

    }

    /**
     * Delete data
     *
     * @param Request $request
     * @param         $id
     * @return void
     */
    public function delete(Request $request, $id)
    {

        $tier_id = Session::get('tier_id');
        $tiers = DB::connection('master')->table('tiers')->where('id', $tier_id)->get()->first();
        if (@$tiers->parts_management == "No") {
            abort(503, 'User does not have the right permissions.');

        }
        $status = ['delete_status' => 1];
        $update = DB::table('part_order')->where('order_id', $id)->update($status);

        $log = "Item with id: <b>$id</b> deleted successfully";
        \OrderLogActivity::OrderaddToLog($log, $type = 'part', $id);
        NotificationMessageCenter::adminNotification(Auth::id(), $id, 'part', $log);
        NotificationMessageCenter::userNotification(Auth::id(), $id, 'part', $log);
        $partname = getPartName();

        return redirect('/add-parts-order')->with('status', $partname . ' Order Deleted successfully.');
    }

    /**
     * Update the dealer order from already submitted order
     *
     * @param Request $request
     * @return void|Response
     */
    public function updateDealerOrderForSubmittedPart(Request $request)
    {
        $updatePart = DB::table('part_order')->where(['order_id' => $request[ 'part_id' ]])
                        ->update(['dir_order' => $request[ 'dir_order' ]]);

        return $updatePart;
    }


    public function CatalogPartSearch(Request $request)
    {
        if ( !$request->ajax()) {
            abort(403, 'Unauthorized access');
        }

        $manufacture_id = $request->partmanufacture;
        $year_id = $request->year_id;
        $model_id = $request->model_id;
        $category_id = $request->category_id;

        $query = DB::table('part_catalog_description')
                   ->join('part_manu_year_cat_desc_relation',
                       function ($join) use ($manufacture_id, $year_id, $model_id, $category_id) {
                           $join->on('part_catalog_description.id', '=',
                               'part_manu_year_cat_desc_relation.part_desc_id');

                           if ($manufacture_id) {
                               $join->where('part_manu_year_cat_desc_relation.manufacture_id', $manufacture_id);
                           }
                           if ($year_id) {
                               $join->where('part_manu_year_cat_desc_relation.year_id', $year_id);
                           }
                           if ($model_id) {
                               $join->where('part_manu_year_cat_desc_relation.model_id', $model_id);
                           }
                           if ($category_id) {
                               $join->where('part_manu_year_cat_desc_relation.category_id', $category_id);
                           }
                       })
                   ->leftJoin('part_catalog_images', 'part_catalog_description.id', '=',
                       'part_catalog_images.option_id')
                   ->leftJoin('model_image_links', 'part_catalog_description.id', '=', 'model_image_links.option_id')
                   ->select('part_catalog_description.*',
                       'part_catalog_images.filename as catalog_image',
                       'model_image_links.image_url as model_image')
                   ->groupBy('part_manu_year_cat_desc_relation.part_desc_id')
                   ->where('part_catalog_description.view', 1);

        if ($manufacture_id) {
            $query->where('part_catalog_description.manufacturer_id', $manufacture_id);
        }

        $data = $query;

        $childs = DB::table('parts_parent_childrelation')->pluck('child_id')->unique()->toArray();
        $parents = DB::table('parts_parent_childrelation')->pluck('parent_id')->unique()->toArray();

        return DataTables::of($data)
                         ->addIndexColumn()
                         ->setRowId(fn($row) => "specs_" . $row->id)
                         ->filter(function ($query) use ($request) {
                             if ( !empty($request->get('search'))) {
                                 $search = "%{$request->get('search')}%";
                                 $query->where(function ($q) use ($search) {
                                     $q->where('part_catalog_description.dc_part_id', 'like', $search)
                                       ->orWhere('part_catalog_description.mfg_part', 'like', $search)
                                       ->orWhere('part_catalog_description.part_description', 'like', $search)
                                       ->orWhere('part_catalog_description.note', 'like', $search)
                                       ->orWhere('part_catalog_description.msrp', 'like', $search)
                                       ->orWhere('part_catalog_description.dealer_price', 'like', $search);
                                 });
                             }
                         })
                         ->editColumn('category', function ($row) {
                             return optional(DB::table('part_catalog_category')->where('id',
                                 $row->category_id)->first())->category ?? '';
                         })
                         ->editColumn('image', function ($row) {
                             if ($row->catalog_image || $row->model_image) {
                                 return '<a id="show-image" data-item-id="' . $row->id . '" title="' . e($row->part_description) . '" style="margin:0 auto; display:inline; cursor:pointer"><i class="fas fa-paperclip"></i></a>';
                             }

                             return '';
                         })
                         ->editColumn('price', function ($row) {
                             $user = Auth::user();
                             $dealer_percent = $user->part_dealer_percentage[ $row->manufacturer_id ] ?? 0;
                             $retail_percent = $user->part_retail_percentage[ $row->manufacturer_id ] ?? 0;

                             if ($user->hasPermissionTo('part-msrp-price')) {
                                 $price = $row->msrp + (($retail_percent / 100) * $row->msrp);
                             } elseif ($user->hasPermissionTo('part-dealer-price')) {
                                 $price = $row->dealer_price + (($dealer_percent / 100) * $row->dealer_price);
                             } else {
                                 $price = $row->dealer_price + (($dealer_percent / 100) * $row->dealer_price);
                             }

                             return number_format($price, 2, '.', '');
                         })
                         ->addColumn('parentchild', function ($row) use ($parents, $childs) {
                             if (in_array($row->id, $parents)) {
                                 return '<span style="cursor: pointer;font-weight: bold;">C</span>';
                             } elseif (in_array($row->id, $childs)) {
                                 return '<span style="cursor: pointer;font-weight: bold;">P</span>';
                             }

                             return '';
                         })
                         ->addColumn('action', function ($row) {
                             return '<a id="add-item-pc" data-item-id="' . $row->id . '" style="margin: 0 auto;display: inline;cursor: pointer;" title="Add"><i style="color:green;font-size: 30px;" class="fas fa-plus fa-2x"></i></a>';
                         })
                         ->rawColumns(['action', 'image', 'parentchild'])
                         ->make(true);
    }


    public function FetchChild(Request $request)
    {

        if ($request->ajax()) {

            $parent_id = $request->part_id;

            $childs = DB::table('parts_parent_childrelation')
                        ->where('parent_id', $parent_id)->pluck('child_id')->toArray();

            $parents = DB::table('parts_parent_childrelation')
                         ->where('child_id', $parent_id)->pluck('parent_id')->toArray();
            if (count($parents) == 0 && count($childs) == 0) {

                return;
            }

            $html = '<ul class="nav nav-tabs" id="myTab" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="Child-tab" data-toggle="tab" href="#home" role="tab"
                               aria-controls="home" aria-selected="true">
                               Child Parts
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="Parent-tab" data-toggle="tab" href="#schedule" role="tab"
                               aria-controls="schedule" aria-selected="false">Parent Parts</a>
                        </li>

                    </ul>
                    <div class="tab-content" id="myTabContent">';
            $childhtml = '<div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="Child-tab">';
            if (count($childs) > 0) {
                $partname = getPartName();
                $childhtml .= '<table class="table" id="part_desc_child"><thead class="thead-dark"><tr><th></th><th></th><th></th><th></th><th>DC Part ID</th>       <th>Mfg Part#</th><th>Category</th><th>' . $partname . ' Description</th><th>Note</th><th>UOM</th><th>Qty</th><th>Price</th><th></th></tr></thead><tbody>';

                foreach ($childs as $child) {
                    if ($child > 0) {
                        $user = Auth::user();
                        if ($user->hasPermissionTo('part-msrp-price')) {


                            $row = DB::table('part_catalog_description')
                                     ->join('part_catalog_category', 'part_catalog_category.id', '=',
                                         'part_catalog_description.category_id')
                                     ->select('part_catalog_description.id', 'part_catalog_description.manufacturer_id',
                                         'part_catalog_description.dc_part_id', 'part_catalog_description.mfg_part',
                                         'part_catalog_description.part_description',
                                         'part_catalog_description.superseded',
                                         'part_catalog_description.note', 'part_catalog_description.uom',
                                         'part_catalog_description.qty', 'part_catalog_description.msrp',
                                         'part_catalog_description.image', 'part_catalog_category.category')
                                     ->where('part_catalog_description.id', $child)
                                     ->first();
                            $finalPrice = 0;
                            $finalPriceretail = 0;
                            // Get existing boat base percentage data (stored as JSON in the database)
                            $part_dealer_percentage = $user->part_dealer_percentage ?? [];

                            $part_retail_percentage = $user->part_retail_percentage ?? [];

                            if (isset($part_retail_percentage) && array_key_exists($row->manufacturer_id,
                                    $part_retail_percentage)) {


                                $pricer = ($part_retail_percentage[ $row->manufacturer_id ] / 100) * $row->msrp;

                                $finalPrice = ($row->msrp) + $pricer;
                            }


                        } elseif ($user->hasPermissionTo('part-dealer-price')) {


                            $row = DB::table('part_catalog_description')
                                     ->join('part_catalog_category', 'part_catalog_category.id', '=',
                                         'part_catalog_description.category_id')
                                     ->select('part_catalog_description.id', 'part_catalog_description.manufacturer_id',
                                         'part_catalog_description.dc_part_id', 'part_catalog_description.mfg_part',
                                         'part_catalog_description.part_description',
                                         'part_catalog_description.superseded',
                                         'part_catalog_description.note', 'part_catalog_description.uom',
                                         'part_catalog_description.qty', 'part_catalog_description.dealer_price',
                                         'part_catalog_description.image', 'part_catalog_category.category')
                                     ->where('part_catalog_description.id', $child)
                                     ->first();

                            $finalPrice = 0;
                            $finalPriceretail = 0;
                            // Get existing boat base percentage data (stored as JSON in the database)
                            $part_dealer_percentage = $user->part_dealer_percentage ?? [];

                            $part_retail_percentage = $user->part_retail_percentage ?? [];

                            if (isset($part_dealer_percentage) && array_key_exists($row->manufacturer_id,
                                    $part_dealer_percentage)) {

                                $priced = ($part_dealer_percentage[ $row->manufacturer_id ] / 100) * $row->dealer_price;
                                $finalPrice = ($row->dealer_price) + $priced;


                            }


                        } else {

                            $row = DB::table('part_catalog_description')
                                     ->join('part_catalog_category', 'part_catalog_category.id', '=',
                                         'part_catalog_description.category_id')
                                     ->select('part_catalog_description.id', 'part_catalog_description.manufacturer_id',
                                         'part_catalog_description.dc_part_id', 'part_catalog_description.mfg_part',
                                         'part_catalog_description.part_description',
                                         'part_catalog_description.superseded',
                                         'part_catalog_description.note', 'part_catalog_description.uom',
                                         'part_catalog_description.qty', 'part_catalog_description.dealer_price',
                                         'part_catalog_description.image', 'part_catalog_category.category')
                                     ->where('part_catalog_description.id', $child)
                                     ->first();

                            $finalPrice = 0;
                            $finalPriceretail = 0;
                            // Get existing boat base percentage data (stored as JSON in the database)
                            $part_dealer_percentage = $user->part_dealer_percentage ?? [];

                            $part_retail_percentage = $user->part_retail_percentage ?? [];

                            if (isset($part_dealer_percentage) && array_key_exists($row->manufacturer_id,
                                    $part_dealer_percentage)) {

                                $priced = ($part_dealer_percentage[ $row->manufacturer_id ] / 100) * $row->dealer_price;
                                $finalPrice = ($row->dealer_price) + $priced;


                            }


                        }
                        $image = '';
                        if (@$row->image) {
                            /*return '<a id="show-image" data-item-id="' . $row->id . '" title="' . $row->part_description . '" target="_blank" href="/partfile/download/' . $row->id . '"><i class="fas fa-image"></i></a>';*/

                            $image = '<a id="show-image" data-item-id="' . $row->id . '" title="' . $row->part_description . '" style="margin: 0 auto;display: inline;cursor: pointer" ><i class="fas fa-paperclip"></i></a>';

                        }
                        $childhtml .= '<tr id="specs_' . $row->id . '" class="data-row odd"><td></td><td></td><td>' . $row->id . '</td><td>' . $image . '</td><td>' . $row->dc_part_id . '</td><td>' . $row->mfg_part . '</td><td>' . $row->category . '</td><td class=" description">' . $row->part_description . '</td><td class=" note">' . $row->note . '</td><td class=" uom">' . $row->uom . '</td><td>' . $row->qty . '</td><td class="">' . $finalPrice . '</td><td><a id="add-item-pc" data-item-id="' . $row->id . '" style="margin: 0 auto;display: inline;cursor: pointer;" title="Add"><i style="color:green;font-size: 30px;" class="fas fa-plus fa-2x"></i></a></td></tr>';

                    }
                }
                $childhtml .= "</tbody></table>";

            }
            $childhtml .= "</div>";

            $parenthtml = '<div class="tab-pane fade" id="schedule" role="tabpanel" aria-labelledby="Parent-tab">';
            if (count($parents) > 0) {

                $parenthtml .= '<table class="table" id="part_desc_child"><thead class="thead-dark"><tr><th></th><th></th><th></th><th></th><th>DC Part ID</th>       <th>Mfg Part#</th><th>Category</th><th>Part Description</th><th>Note</th><th>UOM</th><th>Qty</th><th>Price</th><th></th></tr></thead><tbody>';
                foreach ($parents as $child) {

                    $user = Auth::user();
                    if ($user->hasPermissionTo('part-msrp-price')) {


                        $row = DB::table('part_catalog_description')
                                 ->join('part_catalog_category', 'part_catalog_category.id', '=',
                                     'part_catalog_description.category_id')
                                 ->select('part_catalog_description.id', 'part_catalog_description.manufacturer_id',
                                     'part_catalog_description.dc_part_id', 'part_catalog_description.mfg_part',
                                     'part_catalog_description.part_description', 'part_catalog_description.superseded',
                                     'part_catalog_description.note', 'part_catalog_description.uom',
                                     'part_catalog_description.qty', 'part_catalog_description.msrp',
                                     'part_catalog_description.image', 'part_catalog_category.category')
                                 ->where('part_catalog_description.id', $child)
                                 ->first();
                        $finalPrice = 0;
                        $finalPriceretail = 0;
                        // Get existing boat base percentage data (stored as JSON in the database)
                        $part_dealer_percentage = $user->part_dealer_percentage ?? [];

                        $part_retail_percentage = $user->part_retail_percentage ?? [];


                        if (isset($part_retail_percentage) && array_key_exists($row->manufacturer_id,
                                $part_retail_percentage)) {


                            $pricer = ($part_retail_percentage[ $row->manufacturer_id ] / 100) * $row->msrp;

                            $finalPriceretail = ($row->msrp) + $pricer;
                        }


                    } elseif ($user->hasPermissionTo('part-dealer-price')) {


                        $row = DB::table('part_catalog_description')
                                 ->join('part_catalog_category', 'part_catalog_category.id', '=',
                                     'part_catalog_description.category_id')
                                 ->select('part_catalog_description.id', 'part_catalog_description.manufacturer_id',
                                     'part_catalog_description.dc_part_id', 'part_catalog_description.mfg_part',
                                     'part_catalog_description.part_description', 'part_catalog_description.superseded',
                                     'part_catalog_description.note', 'part_catalog_description.uom',
                                     'part_catalog_description.qty', 'part_catalog_description.dealer_price',
                                     'part_catalog_description.image', 'part_catalog_category.category')
                                 ->where('part_catalog_description.id', $child)
                                 ->first();

                        $finalPrice = 0;
                        $finalPriceretail = 0;
                        // Get existing boat base percentage data (stored as JSON in the database)
                        $part_dealer_percentage = $user->part_dealer_percentage ?? [];

                        $part_retail_percentage = $user->part_retail_percentage ?? [];

                        if (isset($part_dealer_percentage) && array_key_exists($row->manufacturer_id,
                                $part_dealer_percentage)) {

                            $priced = ($part_dealer_percentage[ $row->manufacturer_id ] / 100) * $row->dealer_price;
                            $finalPrice = ($row->dealer_price) + $priced;


                        }


                    } else {

                        $row = DB::table('part_catalog_description')
                                 ->join('part_catalog_category', 'part_catalog_category.id', '=',
                                     'part_catalog_description.category_id')
                                 ->select('part_catalog_description.id', 'part_catalog_description.manufacturer_id',
                                     'part_catalog_description.dc_part_id', 'part_catalog_description.mfg_part',
                                     'part_catalog_description.part_description', 'part_catalog_description.superseded',
                                     'part_catalog_description.note', 'part_catalog_description.uom',
                                     'part_catalog_description.qty', 'part_catalog_description.dealer_price',
                                     'part_catalog_description.image', 'part_catalog_category.category')
                                 ->where('part_catalog_description.id', $child)
                                 ->first();

                        $finalPrice = 0;
                        $finalPriceretail = 0;
                        // Get existing boat base percentage data (stored as JSON in the database)
                        $part_dealer_percentage = $user->part_dealer_percentage ?? [];

                        $part_retail_percentage = $user->part_retail_percentage ?? [];

                        if (isset($part_dealer_percentage) && array_key_exists($row->manufacturer_id,
                                $part_dealer_percentage)) {

                            $priced = ($part_dealer_percentage[ $row->manufacturer_id ] / 100) * $row->dealer_price;
                            $finalPrice = ($row->dealer_price) + $priced;


                        }
                    }
                    $image = '';
                    if ($row->image) {
                        /*return '<a id="show-image" data-item-id="' . $row->id . '" title="' . $row->part_description . '" target="_blank" href="/partfile/download/' . $row->id . '"><i class="fas fa-image"></i></a>';*/

                        $image = '<a id="show-image" data-item-id="' . $row->id . '" title="' . $row->part_description . '" style="margin: 0 auto;display: inline;cursor: pointer" ><i class="fas fa-paperclip"></i></a>';

                    }
                    $parenthtml .= '<tr id="specs_' . $row->id . '" class="data-row odd"><td></td><td></td><td>' . $row->id . '</td><td>' . $image . '</td><td>' . $row->dc_part_id . '</td><td>' . $row->mfg_part . '</td><td>' . $row->category . '</td><td class=" description">' . $row->part_description . '</td><td class=" note">' . $row->note . '</td><td class=" uom">' . $row->uom . '</td><td>' . $row->qty . '</td><td class="">' . $finalPrice . '</td><td><a id="add-item-pc" data-item-id="' . $row->id . '" style="margin: 0 auto;display: inline;cursor: pointer;" title="Add"><i style="color:green;font-size: 30px;" class="fas fa-plus fa-2x"></i></a></td></tr>';

                }

                $parenthtml .= "</tbody></table>";
            }
            $parenthtml .= "</div>";

            $html .= $childhtml;
            $html .= $parenthtml;

            return $html;
            die;

        }

    }

    public function AddNewNote(Request $request)
    {


       // if ($request->ajax()) {


            $user_id = $request->user_id;
            $part_id = $request->part_id;

            $note_desc = $request->note_desc;
            $created_by = Auth::id();

            $data = [
                'user_id'      => $user_id,
                'part_id'      => $part_id,
                'created_from' => $created_by,
                'notes'        => $note_desc,
                'created_at'   => date('Y-m-d H:i:s'),
                'updated_at'   => date('Y-m-d H:i:s'),
            ];
            $insert = DB::table('part_notes')->insertGetId($data);

            $partname = getPartName();
            $name = Auth::user()->name;
        $log = $name . " added new Note to <b>{$partname} Order ID: {$request->part_id} Note: {$note_desc}</b>";
            \LogActivity::addToLog($log, $type = 'part');

            NotificationMessageCenter::adminNotification(Auth::id(), $request->part_id, 'part', $log);
            if ($user_id != Auth::id()) {

                $dlog = $name . " added new Note to <b>'.$partname.' Order ID: " . $request->part_id . " Note:  " . $note_desc . '</b> ';
                NotificationMessageCenter::userNotification($user_id, $request->part_id, 'part', $dlog,
                    'noteid' . $insert);
            }

            return DB::table('part_notes')
                     ->select('part_notes.*', 'users.name')
                     ->join('users', 'part_notes.created_from', '=', 'users.id')
                     ->where('part_notes.id', $insert)->first();

     //   }


    }

    public function SendNoteEmail(Request $request)
    {

        if ($request->ajax()) {


            $note_id = $request->note_id;
            $notes = DB::table('part_notes')->select('part_notes.*')->where('part_notes.id',
                $note_id)->first();
            $user_id = $notes->user_id;
            $part_id = $notes->part_id;
            $note_desc = $notes->notes;

            $edit_preferences = DB::table('email_preferences_user')->select('email')
                                  ->where(['type' => 'part', 'user_id' => $notes->user_id])->get()->toArray();
            $email = [];
            foreach ($edit_preferences as $value) {
                $email[] = trim($value->email);
            }
            if (Auth::user()->hasRole(['Admin', 'SuperAdmin', 'master'])) {
                $emailId = DB::table('users')->select('id', 'email', 'name', 'parent_company')
                             ->where('id', $user_id)->first();
                $child = array_filter($edit_preferences);
                if (empty($child)) {
                    $updated_emails = DB::table('email_preferences_user')->select('email')
                                        ->where(['user_id' => $emailId->parent_company, 'type' => 'part'])
                                        ->get()->toArray();
                    foreach ($updated_emails as $value) {
                        $email[] = trim($value->email);
                    }
                }
                $partname = getPartName();
                $send = [
                    'email'    => $email,
                    'name'     => $emailId->name,
                    'order_id' => $part_id,
                    'subject'  => env('APP_NAME') . " - $partname Order ID: $part_id New Note Added",
                    'message'  => '<div>Hey ' . ucfirst($emailId->name) . ',</div><br>
                                <div>' . $partname . ' Order ID: ' . $part_id . '.</div>
                                <div>Notes Added by ' . Auth::user()->name . ': ' . $note_desc . '</div><br>
                                <div>Please log in to ' . env('APP_URL') . ' for more details. </div>
                                <br><div>Regards,</div>
                                <div>' . env('APP_NAME') . ' Team</div>
                                ',
                    'content'  => [
                        'user_name'      => $emailId->name,
                        'part_id'        => $part_id,
                        'notes'          => $note_desc,
                        'notes_added_by' => ucfirst(Auth::user()->name),
                    ],
                ];

                try {
                    EmailTemplatesController::sendEmail($send, "part_notes", "dealer");
                    EmailLogs::sendLogs($emailId->id, $notes->part_id, 'part', $send[ 'email' ], $send[ 'subject' ],
                        $send[ 'message' ]);
                } catch (\Exception $e) {
                }


                /* Mail::send([], [], function ($message) use ($send) {
                     $message->to($send[ 'email' ])
                             ->subject($send[ 'subject' ])->addPart($send[ 'message' ], 'text/html');
                 });*/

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
                $emailId = DB::table('users')->select('email', 'name', 'parent_company')->where('id',
                    Auth::id())->first();
                $edit_preferences = DB::table('email_preferences_admin')->select('email')
                                      ->where(['type' => 'part'])->get()->toArray();
                $email = [];
                foreach ($edit_preferences as $value) {
                    $email[] = trim($value->email);
                }
                $child = array_filter($edit_preferences);
                if (empty($child)) {
                    $updated_emails = DB::table('email_preferences_user')->select('email')
                                        ->where(['user_id' => $emailId->parent_company, 'type' => 'part'])
                                        ->get()->toArray();
                    foreach ($updated_emails as $value) {
                        $email[] = trim($value->email);
                    }
                }
                $partname = getPartName();
                $send = [
                    'email'    => $email,
                    'name'     => 'Team',
                    'order_id' => $part_id,
                    'subject'  => env('APP_NAME') . $partname . "  Order ID: $part_id New Notes Added",
                    'content'  => [
                        'user_name'      => ucfirst($emailId->name),
                        'part_id'        => $part_id,
                        'notes'          => $note_desc,
                        'notes_added_by' => ucfirst($emailId->name),
                    ],
                ];

                try {
                    EmailTemplatesController::sendEmail($send, "part_notes", "admin");
                } catch (\Exception $e) {
                }


                /*Mail::send('mail.part_notes_user', $send, function ($message) use ($send) {
                    $message->to($send[ 'email' ])->subject($send[ 'subject' ]);
                });*/
            }
        }

    }

    public function DeleteNotes(Request $request)
    {


        if ($request->ajax()) {


            $note_id = $request->note_id;
            $part_id = $request->part_id;
            DB::table('part_notes')
              ->where('id', $note_id)
              ->where('part_id', $part_id)
              ->delete();
            $partname = getPartName();
            $name = Auth::user()->name;
            $log = $name . " Deleted  Note from  <b>'.$partname.' Order ID: " . $part_id . " Note id:  " . $note_id . '</b>';
            \LogActivity::addToLog($log, $type = 'part');

            NotificationMessageCenter::DeleteUserNoteNotification('part', 'noteid' . $note_id);

            return response()->json(['success' => '1']);

        }
    }

    public function AddShippingCosts(Request $request)
    {


        if ($request->ajax()) {

            $user_id = $request->user_id;
            $part_id = $request->parts_id;
            $cost = $request->cost;
            $shipping_desc = $request->shipping_desc;
            $created_by = Auth::id();
            $include_in_total = $request->include_in_shipping;
            $data = [
                'user_id'          => $user_id,
                'part_id'          => $part_id,
                'created_by'       => $created_by,
                'description'      => $shipping_desc,
                'created_by'       => $created_by,
                'cost'             => $cost,
                'include_in_total' => $include_in_total,
                'created_at'       => date('Y-m-d H:i:s'),
                'updated_at'       => date('Y-m-d H:i:s'),
            ];

            $insert = DB::table('part_shipping_cost')->insertGetId($data);

            $shipping_costs = DB::table('part_shipping_cost')->select('part_shipping_cost.*')
                                ->where('part_shipping_cost.part_id', $part_id)->get()->toArray();


            $total_shipping_cost = 0;
            if (count($shipping_costs) > 0) {


                foreach ($shipping_costs as $shipping_cost) {

                    $total_shipping_cost = $total_shipping_cost + $shipping_cost->cost;
                }
            }

            $partOption = DB::table('part_order_option')
                            ->leftJoin('part_catalog_description', function ($join) {
                                $join->on('part_order_option.part_option_id', '=', 'part_catalog_description.id');
                            })
                            ->select(
                                'part_order_option.id',
                                'part_order_option.part_id',
                                'part_catalog_description.part_description',
                                'part_catalog_description.mfg_part',
                                'part_order_option.qty',
                                'part_order_option.qty_ship',
                                'part_catalog_description.uom',
                                'part_catalog_description.note',
                                'part_order_option.price',
                                'part_order_option.shipping',
                                'part_order_option.inv',
                                'part_order_option.year_id',
                                'part_order_option.model_id',
                                'part_catalog_description.image',
                                'part_order_option.part_option_id',
                                DB::raw('
            CASE
                WHEN part_order_option.final_price IS NOT NULL AND part_order_option.final_price > 0
                    THEN (part_order_option.final_price * part_order_option.qty)
                WHEN part_order_option.discount_type = "percent" AND part_order_option.discount > 0
                    THEN GREATEST(
                        (part_order_option.price * part_order_option.qty)
                        - ((part_order_option.price * part_order_option.qty) * (part_order_option.discount / 100)),
                        0
                    )
                WHEN part_order_option.discount_type = "flat" AND part_order_option.discount > 0
                    THEN GREATEST(
                        (part_order_option.price * part_order_option.qty) - part_order_option.discount,
                        0
                    )
                ELSE (part_order_option.price * part_order_option.qty)
            END AS sub_total
        ')
                            )
                            ->where('part_order_option.part_id', $part_id)
                            ->get();

// 🧮 Calculate total
            $total_parts = 0;
            foreach ($partOption as $partoption) {
                $total_parts += $partoption->sub_total;
            }

            $partOrder = DB::table('part_order')->select('order_id', 'fulfilled', 'total')
                           ->where('order_id', $part_id)->first();
            $total_claim = $total_parts + $total_shipping_cost;

            DB::update('update part_order set total=?,updated_at=? where order_id = ?',
                [

                    $total_claim,
                    Carbon::now(),
                    $part_id
                ]);

            $partname = getPartName();
            $name = Auth::user()->name;
            $log = $name . " added Shipping Cost <b>'.$partname.' ID: " . $request->part_id . "</b><br>
                    Description :  " . $shipping_desc . "<br/> Cost: " . $cost . '';
            \LogActivity::addToLog($log, $type = 'part');

            return DB::table('part_shipping_cost')
                     ->select('*')
                     ->where('id', $insert)->first();

        }
    }

    public function DeleteShippingCost(Request $request)
    {


        if ($request->ajax()) {


            $shipping_id = $request->shipping_id;
            $part_id = $request->part_id;
            $cost = $request->cost;

            DB::table('part_shipping_cost')
              ->where('id', $shipping_id)
              ->where('part_id', $part_id)
              ->delete();


            $shipping_costs = DB::table('part_shipping_cost')->select('part_shipping_cost.*')
                                ->where('part_shipping_cost.part_id', $part_id)->get()->toArray();


            $total_shipping_cost = 0;
            if (count($shipping_costs) > 0) {


                foreach ($shipping_costs as $shipping_cost) {

                    $total_shipping_cost = $total_shipping_cost + $shipping_cost->cost;
                }
            }

            $partOption = DB::table('part_order_option')
                            ->leftJoin('part_catalog_description', function ($join) {
                                $join->on('part_order_option.part_option_id', '=', 'part_catalog_description.id');
                            })
                            ->select(
                                'part_order_option.id',
                                'part_order_option.part_id',
                                'part_catalog_description.part_description',
                                'part_catalog_description.mfg_part',
                                'part_order_option.qty',
                                'part_order_option.qty_ship',
                                'part_catalog_description.uom',
                                'part_catalog_description.note',
                                'part_order_option.price',
                                'part_order_option.shipping',
                                'part_order_option.inv',
                                'part_order_option.year_id',
                                'part_order_option.model_id',
                                'part_catalog_description.image',
                                'part_order_option.part_option_id',
                                DB::raw('
            CASE
                WHEN part_order_option.final_price IS NOT NULL AND part_order_option.final_price > 0
                    THEN (part_order_option.final_price * part_order_option.qty)
                WHEN part_order_option.discount_type = "percent" AND part_order_option.discount > 0
                    THEN GREATEST(
                        (part_order_option.price * part_order_option.qty)
                        - ((part_order_option.price * part_order_option.qty) * (part_order_option.discount / 100)),
                        0
                    )
                WHEN part_order_option.discount_type = "flat" AND part_order_option.discount > 0
                    THEN GREATEST(
                        (part_order_option.price * part_order_option.qty) - part_order_option.discount,
                        0
                    )
                ELSE (part_order_option.price * part_order_option.qty)
            END AS sub_total
        ')
                            )
                            ->where('part_order_option.part_id', $part_id)
                            ->get();

// 🧮 Calculate total
            $total_parts = 0;
            foreach ($partOption as $partoption) {
                $total_parts += $partoption->sub_total;
            }


            //$partOrder = DB::table('part_order')->select('order_id', 'fulfilled', 'total')
            //  ->where('order_id', $part_id)->first();
            $total_claim = $total_parts + $total_shipping_cost;

            DB::update('update part_order set total=?,updated_at=? where order_id = ?',
                [

                    $total_claim,
                    Carbon::now(),
                    $part_id
                ]);
            $partname = getPartName();
            $name = Auth::user()->name;
            $log = $name . " Deleted Shipping Cost <b>'.$partname.' ID: " . $request->part_id . "</b><br/> Cost: " . $cost;
            \LogActivity::addToLog($log, $type = 'part');
        }


    }

    public function print(Request $request, $id)
    {

        $tier_id = Session::get('tier_id');
        $tiers = DB::connection('master')->table('tiers')->where('id', $tier_id)->get()->first();
        if (@$tiers->parts_management == "No") {
            abort(503, 'User does not have the right permissions.');

        }
        $partorder = DB::table('part_order')
                       ->select('part_order.*')
                       ->where('order_id', $id)
                       ->first();
        $partOption = DB::table('part_order_option')
                        ->leftJoin('part_catalog_description', 'part_order_option.part_option_id', '=',
                            'part_catalog_description.id')
                        ->leftJoin(DB::raw('(SELECT option_id, MIN(filename) as filename FROM part_catalog_images GROUP BY option_id) as pci'),
                            'pci.option_id', '=', 'part_catalog_description.id')
                        ->leftJoin(DB::raw('(SELECT option_id, MIN(image_url) as image_url FROM model_image_links GROUP BY option_id) as mil'),
                            'mil.option_id', '=', 'part_catalog_description.id')
                        ->select(
                            'part_order_option.id',
                            'part_order_option.part_id',
                            'part_catalog_description.part_description',
                            'part_catalog_description.mfg_part',
                            'part_order_option.qty',
                            'part_order_option.qty_ship',
                            'part_catalog_description.uom',
                            'part_catalog_description.note',
                            'part_order_option.price',
                            'part_order_option.retail_price',
                            'part_order_option.discount',
                            'part_order_option.discount_type',
                            'part_order_option.final_price',
                            'part_order_option.shipping',
                            'part_order_option.inv',
                            'part_order_option.year_id',
                            'part_order_option.model_id',
                            DB::raw('COALESCE(pci.filename, mil.image_url) as image'),
                            'part_order_option.part_option_id',
                            'part_catalog_description.back_ordered',

                            // 🧮 Corrected subtotal logic
                            DB::raw('
            CASE
                WHEN part_order_option.final_price IS NOT NULL AND part_order_option.final_price > 0
                    THEN (part_order_option.final_price * part_order_option.qty)
                WHEN part_order_option.discount_type = "percent" AND part_order_option.discount > 0
                    THEN ((part_order_option.price * part_order_option.qty) - ((part_order_option.price * part_order_option.qty) * (part_order_option.discount / 100)))
                WHEN part_order_option.discount_type = "flat" AND part_order_option.discount > 0
                    THEN GREATEST((part_order_option.price * part_order_option.qty) - part_order_option.discount, 0)
                ELSE (part_order_option.price * part_order_option.qty)
            END AS sub_total
        ')
                        )
                        ->where('part_order_option.part_id', $id)
                        ->groupBy(
                            'part_order_option.id',
                            'part_order_option.part_id',
                            'part_catalog_description.part_description',
                            'part_catalog_description.mfg_part',
                            'part_order_option.qty',
                            'part_order_option.qty_ship',
                            'part_catalog_description.uom',
                            'part_catalog_description.note',
                            'part_order_option.price',
                            'part_order_option.retail_price',
                            'part_order_option.discount',
                            'part_order_option.discount_type',
                            'part_order_option.final_price',
                            'part_order_option.shipping',
                            'part_order_option.inv',
                            'part_order_option.year_id',
                            'part_order_option.model_id',
                            'pci.filename',
                            'mil.image_url',
                            'part_order_option.part_option_id',
                            'part_catalog_description.back_ordered'
                        )
                        ->get();


// 🔹 Custom parts
        $customparts = DB::table('parts_custom')
                         ->select(
                             '*',
                             DB::raw('
            CASE
                WHEN parts_custom.final_price IS NOT NULL AND parts_custom.final_price > 0
                    THEN (parts_custom.final_price * parts_custom.qty)
                WHEN parts_custom.discount_type = "percent" AND parts_custom.discount > 0
                    THEN ((parts_custom.price * parts_custom.qty) - ((parts_custom.price * parts_custom.qty) * (parts_custom.discount / 100)))
                WHEN parts_custom.discount_type = "flat" AND parts_custom.discount > 0
                    THEN GREATEST((parts_custom.price * parts_custom.qty) - parts_custom.discount, 0)
                ELSE (parts_custom.price * parts_custom.qty)
            END AS sub_total
        ')
                         )
                         ->where('order_id', $id)
                         ->get()
                         ->toArray();


// 🧾 Totals
        $total_parts = 0;
        $totalretailparts = 0;

        foreach ($partOption as $partoption) {
            $total_parts += (float)$partoption->sub_total;
            $totalretailparts += ($partoption->retail_price ?? 0) * ($partoption->qty ?? 1);
        }

        if (is_array($customparts)) {
            foreach ($customparts as $custompart) {
                $total_parts += (float)$custompart->sub_total;
                $totalretailparts += ($custompart->retail_price ?? 0) * ($custompart->qty ?? 1);
            }
        }

        $data = json_decode($partorder->data, true);

        $shipping_costs = DB::table('part_shipping_cost')->select('part_shipping_cost.*',
            'users.name')->join('users', 'part_shipping_cost.created_by', '=', 'users.id')
                            ->where('part_shipping_cost.part_id', $id)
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
                     ->where('order_id', $id)
                     ->get()->first();

        if ($invoice) {
            $transactions = DB::table('part_transactions')
                              ->where('invoice_id', $invoice->id)
                              ->get()->toArray();

            $refundtransactions = DB::table('part_refund_transactions')
                                    ->where('invoice_id', $invoice->id)
                                    ->where('order_id', $id)->get()->toArray();

            $tr = 0;
            foreach ($transactions as $transaction) {

                $tr += $transaction->amount;
            }
            $balance_amountr = ($total_amount - $tr);
            $rf = 0;
            foreach ($refundtransactions as $refundtransaction) {

                $rf += $refundtransaction->amount;

            }
            $balance_amountre = $balance_amountr + $rf;

            $balance_amount = $balance_amountre;
        } else {

            $balance_amount = $total_amount;
            $transactions = array();
            $refundtransactions = array();
        }

        $deposit = $total_amount - $balance_amount;
        $userId = Auth::id();

        $parentusercheck = User::find($userId);

        if ($parentusercheck->parent_company == 0) {

            $parentid = $userId;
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
                          ->select('users.id', 'users.name  as shipping_name', 'address', 'countries.name as country',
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
                              //   'users_shipping_address.user_id' => $parentid,
                              'users_shipping_address.id' => $partorder->shipping
                          ])->first();
        }

        return view('parts.add-parts-order.print', [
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
            'shipping'            => $shipping,
            'billing'             => $billing,
            'totalretailparts'    => $totalretailparts,
            'customparts'         => $customparts,
            'total_parts'         => $total_parts,
        ]);

    }

    public function pdf(Request $request, $id)
    {

        $tier_id = Session::get('tier_id');
        $tiers = DB::connection('master')->table('tiers')->where('id', $tier_id)->get()->first();
        if (@$tiers->parts_management == "No") {
            abort(503, 'User does not have the right permissions.');

        }

        $partorder = DB::table('part_order')
                       ->select('part_order.*')
                       ->where('order_id', $id)
                       ->first();
        $partOption = DB::table('part_order_option')
                        ->leftJoin('part_catalog_description', 'part_order_option.part_option_id', '=',
                            'part_catalog_description.id')
                        ->leftJoin(DB::raw('(SELECT option_id, MIN(filename) as filename FROM part_catalog_images GROUP BY option_id) as pci'),
                            'pci.option_id', '=', 'part_catalog_description.id')
                        ->leftJoin(DB::raw('(SELECT option_id, MIN(image_url) as image_url FROM model_image_links GROUP BY option_id) as mil'),
                            'mil.option_id', '=', 'part_catalog_description.id')
                        ->select(
                            'part_order_option.id',
                            'part_order_option.part_id',
                            'part_catalog_description.part_description',
                            'part_catalog_description.mfg_part',
                            'part_order_option.qty',
                            'part_order_option.qty_ship',
                            'part_catalog_description.uom',
                            'part_catalog_description.note',
                            'part_order_option.price',
                            'part_order_option.retail_price',
                            'part_order_option.discount',
                            'part_order_option.discount_type',
                            'part_order_option.final_price',
                            'part_order_option.shipping',
                            'part_order_option.inv',
                            'part_order_option.year_id',
                            'part_order_option.model_id',
                            DB::raw('COALESCE(pci.filename, mil.image_url) as image'),
                            'part_order_option.part_option_id',
                            'part_catalog_description.back_ordered',

                            // 🧮 Corrected subtotal logic
                            DB::raw('
            CASE
                WHEN part_order_option.final_price IS NOT NULL AND part_order_option.final_price > 0
                    THEN (part_order_option.final_price * part_order_option.qty)
                WHEN part_order_option.discount_type = "percent" AND part_order_option.discount > 0
                    THEN ((part_order_option.price * part_order_option.qty) - ((part_order_option.price * part_order_option.qty) * (part_order_option.discount / 100)))
                WHEN part_order_option.discount_type = "flat" AND part_order_option.discount > 0
                    THEN GREATEST((part_order_option.price * part_order_option.qty) - part_order_option.discount, 0)
                ELSE (part_order_option.price * part_order_option.qty)
            END AS sub_total
        ')
                        )
                        ->where('part_order_option.part_id', $id)
                        ->groupBy(
                            'part_order_option.id',
                            'part_order_option.part_id',
                            'part_catalog_description.part_description',
                            'part_catalog_description.mfg_part',
                            'part_order_option.qty',
                            'part_order_option.qty_ship',
                            'part_catalog_description.uom',
                            'part_catalog_description.note',
                            'part_order_option.price',
                            'part_order_option.retail_price',
                            'part_order_option.discount',
                            'part_order_option.discount_type',
                            'part_order_option.final_price',
                            'part_order_option.shipping',
                            'part_order_option.inv',
                            'part_order_option.year_id',
                            'part_order_option.model_id',
                            'pci.filename',
                            'mil.image_url',
                            'part_order_option.part_option_id',
                            'part_catalog_description.back_ordered'
                        )
                        ->get();


// 🔹 Custom parts
        $customparts = DB::table('parts_custom')
                         ->select(
                             '*',
                             DB::raw('
            CASE
                WHEN parts_custom.final_price IS NOT NULL AND parts_custom.final_price > 0
                    THEN (parts_custom.final_price * parts_custom.qty)
                WHEN parts_custom.discount_type = "percent" AND parts_custom.discount > 0
                    THEN ((parts_custom.price * parts_custom.qty) - ((parts_custom.price * parts_custom.qty) * (parts_custom.discount / 100)))
                WHEN parts_custom.discount_type = "flat" AND parts_custom.discount > 0
                    THEN GREATEST((parts_custom.price * parts_custom.qty) - parts_custom.discount, 0)
                ELSE (parts_custom.price * parts_custom.qty)
            END AS sub_total
        ')
                         )
                         ->where('order_id', $id)
                         ->get()
                         ->toArray();


// 🧾 Totals
        $total_parts = 0;
        $totalretailparts = 0;

        foreach ($partOption as $partoption) {
            $total_parts += (float)$partoption->sub_total;
            $totalretailparts += ($partoption->retail_price ?? 0) * ($partoption->qty ?? 1);
        }

        if (is_array($customparts)) {
            foreach ($customparts as $custompart) {
                $total_parts += (float)$custompart->sub_total;
                $totalretailparts += ($custompart->retail_price ?? 0) * ($custompart->qty ?? 1);
            }
        }


        $data = json_decode($partorder->data, true);

        $shipping_costs = DB::table('part_shipping_cost')->select('part_shipping_cost.*',
            'users.name')->join('users', 'part_shipping_cost.created_by', '=', 'users.id')
                            ->where('part_shipping_cost.part_id', $id)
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
                     ->where('order_id', $id)
                     ->get()->first();

        if ($invoice) {
            $transactions = DB::table('part_transactions')
                              ->where('invoice_id', $invoice->id)
                              ->get()->toArray();

            $refundtransactions = DB::table('part_refund_transactions')
                                    ->where('invoice_id', $invoice->id)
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
        } else {

            $balance_amount = $total_amount;
            $transactions = array();
            $refundtransactions = array();
        }

        $deposit = $total_amount - $balance_amount;
        $organizationkey = Session::get('organization_key');
        $env = env('AWS_SERVER') . "/" . $organizationkey;
        $boats = DB::table('part_manufacturer')
                   ->where('name', 'LIKE', '%' . $partorder->manufacturer_name . '%')->get()->toArray();

        $bucketimagelogo = '';
        if ($boats[ 0 ]->part_logo != "") {
            $imagepath = $env . '/partslogo/' . $boats[ 0 ]->part_logo;
            $bucketimagelogo = Storage::disk('s3')->temporaryUrl(
                $imagepath, Carbon::now()->addMinutes(3)
            );
        }
        $parentusercheck = User::find($partorder->user_id);
        $country = DB::table('countries')->select('id', 'name', 'sortname')->where('id',
            $parentusercheck->country)->first();
        $userId = Auth::id();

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
                          ->select('users.id', 'users.name  as shipping_name', 'address', 'countries.name as country',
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
                              // 'users_shipping_address.user_id' => $parentid,
                              'users_shipping_address.id' => $partorder->shipping
                          ])->first();
        }

        $attachments = DB::table('part_attachments')->select('part_attachments.*',
            'users.name')->join('users', 'part_attachments.created_by', '=', 'users.id')
                         ->where('part_attachments.part_id', $id)
            // ->whereIn('warranty_attachments.created_by', $userids)
                         ->get()->toArray();


        $user = \auth()->user();
        $pdf = PDF::loadView('parts.add-parts-order.pdf',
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
                'attachments'         => $attachments,
                'total_parts'         => $total_parts,
                'aud_diposit'         => $aud_diposit,
                'invoice'             => $invoice,
                'totalretailparts'    => $totalretailparts,
                'customparts'         => $customparts,
            ]);


        //return $pdf->stream();

        return $pdf->download(env('APP_INVOICE_URL') . $id . '_' . time() . '.pdf');
    }

    public function dropzoneStore(Request $request)
    {

        // print_r($request); die;
        $maxFiles = DB::table('part_attachments')->where(['part_id' => $request->part_iddropzone])->count();
        if ($maxFiles > 14) {
            return response('Files cannot be more than 15', 422);
        }
        $organizationkey = Session::get('organization_key');
        $env = env('AWS_SERVER') . "/" . $organizationkey;
        $userid = DB::table('part_order')
                    ->where('order_id', $request->part_iddropzone)
                    ->first()
            ->user_id;
        $image = $request->file('file');
        $fileInfo = $image->getClientOriginalName();
        $filename = pathinfo($fileInfo, PATHINFO_FILENAME);
        $extension = pathinfo($fileInfo, PATHINFO_EXTENSION);
        $file_name = $filename . '-' . time() . '.' . $extension;
        //  $image->move(public_path('uploads/gallery'),$file_name);

        Storage::disk('s3')->putFileAs(
            $env . '/' . $userid . '/partattachments/' . $request->part_iddropzone,
            $image,
            $file_name
        );
       // Storage::disk('s3')->put($env . '/' . $userid . '/' . 'partattachments/' . $request->part_iddropzone . '/' . $file_name,
         //   file_get_contents($image));

        $imageUpload = new PartAttachment();
        $imageUpload->part_id = $request->part_iddropzone;
        $imageUpload->created_by = Auth::id();
        $imageUpload->user_id = $userid;


        $imageUpload->original_filename = $fileInfo;
        $imageUpload->filename = $file_name;
        $imageUpload->save();

        $insert = DB::getPdo()->lastInsertId();

        $lastinsert = DB::table('part_attachments')
                        ->select('part_attachments.*', 'users.name')
                        ->join('users', 'part_attachments.created_by', '=', 'users.id')
                        ->where('part_attachments.id', $insert)->first();

        $partname = getPartName();
        $name = Auth::user()->name;
        $log = $name . " added new Attachment <b>'.$partname.' ID: " . $request->part_iddropzone . "</b><br>Image Name:  " . $file_name . '';
        \OrderLogActivity::OrderaddToLog($log, $type = 'part', $request->part_iddropzone);

        return response()->json(['success' => $file_name, 'lastinsert' => $lastinsert]);
    }

    public function DeleteAttachments(Request $request, $part_id)
    {
        $filename = $request->get('filename');
        $userid = DB::table('part_order')
                    ->where('order_id', $part_id)
                    ->first()
            ->user_id;
        PartAttachment::where('filename', $filename)->where('part_id', $part_id)->delete();
        $organizationkey = Session::get('organization_key');
        Storage::disk('s3')->delete(env('AWS_SERVER') . '/' . $organizationkey . '/' . $userid . '/partattachments/' . $part_id . '/' . $filename);
        $partname = getPartName();
        $name = Auth::user()->name;
        $log = $name . " Deleted  Attachment from  <b>'.$partname.'  ID: " . $part_id . " </b><br>Name:  " . $filename . '';
        \OrderLogActivity::OrderaddToLog($log, $type = 'part', $part_id);

        return response()->json(['success' => $filename]);
    }

    public function DownloadAll($id)
    {
        $file = DB::table('part_attachments')
                  ->select('*')
                  ->where('part_id', $id)
            //->where('user_id', Auth::id())
                  ->first();

        if ($file) {
            $user = Auth::user();
            $organizationkey = Session::get('organization_key');
            $directoryname = env('AWS_SERVER') . '/' . $organizationkey . '/' . $file->user_id . '/' . 'partattachments/' . $id;

            $allfiles = Storage::disk('s3')->allFiles($directoryname);

            $function = function ($image) {
                return Storage::disk('s3')->temporaryUrl(
                    $image, Carbon::now()->addMinutes(2)
                );
            };

            $images = Storage::disk('s3')->allFiles($directoryname);


            $zip = new ZipArchive;

            $fileName = "partattachments_" . $id . '.zip';
            $s3 = Storage::disk('s3');
            $client = $s3->getDriver()->getAdapter()->getClient();
            // $filepath = env('AWS_SERVER') . '/parts/' . $id . '/*';
            if ($zip->open(public_path($fileName), ZipArchive::CREATE) === true) {
                $organizationkey = Session::get('organization_key');
                foreach ($images as $image) {

                    $ims = explode("/", $image);

                    $imagename = end($ims);

                    $filepath = env('AWS_SERVER') . '/' . $organizationkey . '/' . $file->user_id . '/' . 'partattachments/' . $id . "/" . $imagename;


                    $zip->addFromString(Str::slug($imagename), Storage::disk('s3')->get($filepath));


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

    public function PartsModelSpecsAddCustom(Request $request)
    {
       // if ($request->ajax()) {
            $data = $request->all();

            $partdesc = trim($data[ 'partdesc' ]);
            $mfgpart = trim($data[ 'mfgpart' ]);
            $mfgcommnt = trim($data[ 'mfgcommnt' ]);
            $retailprice = (float)$data[ 'retailprice' ];
            $dealerprice = (float)$data[ 'dealerprice' ];
            $quantity = (int)$data[ 'quantity' ];
            $uom = trim($data[ 'uom' ]);
            $discountRaw = isset($data[ 'discount' ]) ? trim($data[ 'discount' ]) : null;

            $discount_value = 0;
            $discount_type = 'flat';
            $final_price = $dealerprice;

            // 🧮 Apply discount logic (same as front-end)
            if ($discountRaw) {
                if (str_contains($discountRaw, '%')) {
                    $discount_type = 'percent';
                    $discount_value = (float)str_replace('%', '', $discountRaw);
                    if ($discount_value > 100) {
                        return response()->json([
                            'success' => false,
                            'message' => 'Percentage discount cannot exceed 100%.'
                        ], 422);
                    }
                    $final_price = $dealerprice - ($dealerprice * ($discount_value / 100));
                } elseif (is_numeric($discountRaw)) {
                    $discount_type = 'flat';
                    $discount_value = (float)$discountRaw;
                    if ($discount_value > $dealerprice) {
                        return response()->json([
                            'success' => false,
                            'message' => 'Flat discount cannot exceed dealer price.'
                        ], 422);
                    }
                    $final_price = $dealerprice - $discount_value;
                }
            }

            // 💾 Insert new part
            $part_array = [
                'order_id'         => $data[ 'order_id' ],
                'user_id'          => Auth::id(),
                'part_description' => addslashes($partdesc),
                'mfg_part'         => $mfgpart,
                'mfg_comment'      => $mfgcommnt,
                'uom'              => $uom,
                'qty'              => $quantity,
                'retail_price'     => $retailprice,
                'price'            => $dealerprice,
                'discount'         => $discount_value,
                'discount_type'    => $discount_type,
                'final_price'      => number_format($final_price, 2, '.', ''),
                'created_at'       => now(),
                'updated_at'       => now(),
            ];

            $part_insert = DB::table('parts_custom')->insert($part_array);
            $part_desc_id = DB::getPdo()->lastInsertId();

            if ($part_desc_id > 0) {
                $partdata = DB::table('parts_custom')->find($part_desc_id);

                // Attach readable discount text
                $partdata->discount_text = $discount_type === 'percent'
                    ? $discount_value . '%'
                    : ($discount_value > 0 ? $discount_value : '-');

                return response()->json([
                    'success'          => true,
                    'id'               => $part_desc_id,
                    'part_description' => $partdesc,
                    'mfg_part'         => $mfgpart,
                    'mfg_comment'      => $mfgcommnt,
                    'uom'              => $uom,
                    'qty'              => $quantity,
                    'price'            => $dealerprice,
                    'retail_price'     => $retailprice,
                    'discount'         => $partdata->discount_text,
                    'final_price'      => $final_price,
                ]);
            }

            return response()->json(['success' => false, 'message' => 'Failed to add part.'], 500);
      //  }
    }


    public function SupersedCheck(Request $request)
    {
        $part_id = $request->part_id;

        $partdata = DB::select("
        SELECT * FROM part_catalog_description
        WHERE id = (
            SELECT supersed FROM part_catalog_description WHERE id = ?
        )
    ", [$part_id]);

        if ($partdata) {
            $part_id = $partdata[0]->id;
        }

        $imageData = DB::table('part_catalog_description')
                       ->leftJoin('part_catalog_images', 'part_catalog_description.id', '=', 'part_catalog_images.option_id')
                       ->leftJoin('model_image_links', 'part_catalog_description.id', '=', 'model_image_links.option_id')
                       ->where('part_catalog_description.id', $part_id)
                       ->where(function ($query) {
                           $query->whereNotNull('part_catalog_images.filename')
                                 ->orWhereNotNull('model_image_links.image_url');
                       })
                       ->select(
                           'part_catalog_description.id as part_id',
                           'part_catalog_images.filename as catalog_image',
                           'model_image_links.image_url as model_image'
                       )
                       ->first();

        return response()->json([
            'part'          => $partdata[0] ?? null,
            'catalog_image' => $imageData->catalog_image ?? null,
            'model_image'   => $imageData->model_image ?? null,
        ]);
    }

    public function GetAttachmentsGrid(Request $request)
    {
        $input = $request->all();

        $partorder = DB::table('part_order')
                       ->where('order_id', $input[ 'order_id' ])
                       ->first();
        $mfg_status = $partorder->mfg_status;
        $images = DB::table('part_attachments')
                    ->where('part_id', $input[ 'order_id' ])
                    ->get()->toArray();
        $organizationkey = Session::get('organization_key');
        $env = env('AWS_SERVER') . '/' . $organizationkey;
        $thumbnails = array();
        foreach ($images as $image) {


            $imagepath = $env . '/' . $image->user_id . '/' . 'partattachments/' . $image->part_id . '/' . $image->filename;
            $bucketimage = Storage::disk('s3')->temporaryUrl(
                $imagepath, Carbon::now()->addMinutes(2)
            );
            $image->filename = $bucketimage;
            $image->updated_at = $image->updated_at;
            $thumbnails[ $image->id ] = $image;
        }


        $html = '<div  class="gridsort"><button id="sortAsc">Sort Old</button><button id="sortDesc">Sort New</button></div>';
        $totalItemPerLine = 5;
        $totalItem = count($thumbnails);
        $count = 1;
        $i = 0;
        //for ($i = 0; $i < $totalItem; $i++) {

        foreach ($thumbnails as $key => $thumbnail) {


            if ($i % $totalItemPerLine == 0) {
                // $html .= '<div class="row">'; // OPEN ROW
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
            $html .= '<div class="col-md-2 datetime" id="grid_' . $key . '" data-datetime ="' . $thumbnail->updated_at . '" >' . $pdflink . '<br />';
            if ($mfg_status == "Drafted") {
                $html .= '<a title="Delete" href="javascript:;"
                                                   onclick="return  deleteAttachmentRow($(this), ' . $key . ', ' . $count . ')"
                                                   id="attachment-delete"><span style="color: #d52a1a">Delete</span>
                                                </a>';
            }

            $html .= '<small style="font-size:70%;margin-left: 110px;">' . date('Y-m-d',
                    strtotime($thumbnail->updated_at)) . ' </small>';
            $html .= '<a title="Edit" href="javascript:;"
                                                   id="edit_attachment" data-id="' . $key . '"><span style="color: #1a4d80 !important">Edit</span></a><br /><span class="descgrid" style="text-overflow: ellipsis;" title="' . @$thumbnail->description . '" id="imagedesc_' . $key . '">' . @$thumbnail->description . '</span></div>';
            // $html .= '<div class="col"> col ' . $i . '</div>';

            if ($i % $totalItemPerLine == ($totalItemPerLine - 1)) {
                // $html .= '</div>'; // CLOSE ROW
            }

            $count++;
            $i++;
        }
        $html .= '<div class="clear"></div>';

        return response()->json($html);


    }

}
