<?php

namespace App\Http\Controllers;

use App\Models\Bankaccounts;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\BoatModule\Entities\BoatModels;
use Modules\BoatModule\Entities\BoatModule;
use Modules\BoatModule\Entities\BoatYears;
use MongoDB\Driver\Session;
use Yajra\DataTables\DataTables;


class BillingController extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    public function transactions()
    {

        $data = array();
        //   $users = \Illuminate\Foundation\Auth\User::get(["name", "id", "email"])->where('id', '!=', Auth::id());

        $usersdealer = [];
        $allUsers = User::with('roles')->select('id', 'name', 'email')
                        ->where('id', '!=', Auth::id())->where('delete_status', '=', 0)
                        ->get();
        $assigned_dealers = DB::table('users_dealer_mapping')->select('*')->where('user_id', '=',
            Auth::id())->first();
        $dealer_list = json_decode(@$assigned_dealers->dealers);

        if ($dealer_list) {

        } else {
            $dealer_list = array();
        }
        foreach ($allUsers as $user) {
            $type = @$user[ 'roles' ][ 0 ][ 'name' ];


            if ($type == 'SuperAdmin' or $type == 'Admin' or $type == 'admin' or $type == 'master') {
                continue;
            }
            if (isset($dealer_list) && is_array($dealer_list) && in_array($user->id, $dealer_list)) {
                $usersdealer[] = $user;
            }
            if (Auth::user()->hasRole('SuperAdmin') || Auth::user()->hasRole('master')) {
                $usersdealer[] = $user;
            }

        }
        $bankaccounts = Bankaccounts::all();

        $filterpricesboat = DB::table('payment_transactions')
                              ->select(\DB::raw('MIN(payment_transactions.amount) AS fromprice, MAX(payment_transactions.amount) AS toprice'))
                              ->get()->toArray();

        $filterpricespart = DB::table('part_transactions')
                              ->select(\DB::raw('MIN(part_transactions.amount) AS fromprice, MAX(part_transactions.amount) AS toprice'))
                              ->get()->toArray();

        $filterprices = array();

        if ($filterpricesboat[ 0 ]->fromprice <= $filterpricespart[ 0 ]->fromprice) {
            $filterprices[ 'fromprice' ] = $filterpricesboat[ 0 ]->fromprice;
        } else {
            $filterprices[ 'fromprice' ] = $filterpricespart[ 0 ]->fromprice;
        }

        if ($filterpricesboat[ 0 ]->toprice >= $filterpricespart[ 0 ]->toprice) {
            $filterprices[ 'toprice' ] = $filterpricesboat[ 0 ]->toprice;
        } else {
            $filterprices[ 'toprice' ] = $filterpricespart[ 0 ]->toprice;
        }


        return view('billing.transactions', compact('usersdealer', 'bankaccounts', 'filterprices'));
    }

    public function Boattransactions()
    {

        $data = array();
        // $users = \Illuminate\Foundation\Auth\User::get(["name", "id", "email"])->where('id', '!=', Auth::id());
        $usersdealer = [];
        $allUsers = User::with('roles')->select('id', 'name', 'email')
                        ->where('id', '!=', Auth::id())->where('delete_status', '=', 0)
                        ->get();
        $assigned_dealers = DB::table('users_dealer_mapping')->select('*')->where('user_id', '=',
            Auth::id())->first();
        $dealer_list = json_decode(@$assigned_dealers->dealers);

        if ($dealer_list) {

        } else {
            $dealer_list = array();
        }
        foreach ($allUsers as $user) {
            $type = @$user[ 'roles' ][ 0 ][ 'name' ];


            if ($type == 'SuperAdmin' or $type == 'Admin' or $type == 'admin' or $type == 'master') {
                continue;
            }
            if (isset($dealer_list) && is_array($dealer_list) && in_array($user->id, $dealer_list)) {
                $usersdealer[] = $user;
            }
            if (Auth::user()->hasRole('SuperAdmin') || Auth::user()->hasRole('master')) {
                $usersdealer[] = $user;
            }

        }

        $bankaccounts = Bankaccounts::all();

        $filterpricesboat = DB::table('payment_transactions')
                              ->select(\DB::raw('MIN(payment_transactions.amount) AS fromprice, MAX(payment_transactions.amount) AS toprice'))
                              ->get()->toArray();


        $filterprices = array();
        $filterprices[ 'fromprice' ] = $filterpricesboat[ 0 ]->fromprice;

        $filterprices[ 'toprice' ] = $filterpricesboat[ 0 ]->toprice;

        if (Auth::user()->hasRole('SuperAdmin') || Auth::user()->hasRole('master')) {

            $boats = BoatModule::get(["name", "id"]);
        } else {

            $authuser = Auth::user();
            $adminboats = $authuser->boats;
            $admindata = json_decode($adminboats, true) ?? []; // Decode JSON (or set empty array)
            $boats = BoatModule::wherein('id', $admindata)->get();
        }
        //$years = BoatYears::groupBy('year')->get(["year", "id"]);
        $years = BoatYears::groupBy('year')->orderBy('year', 'desc')->get(["year", "id"]);
        $models = BoatModels::groupBy('name')->get(["name", "id"]);
        $product_name = $this->getproductname();

        return view('billing.boattransactions',
            compact('usersdealer', 'bankaccounts', 'filterprices', 'boats', 'years', 'models', 'product_name'));
    }

    public function Parttransactions()
    {

        $data = array();
        //  $users = \Illuminate\Foundation\Auth\User::get(["name", "id", "email"])->where('id', '!=', Auth::id());

        $usersdealer = [];
        $allUsers = User::with('roles')->select('id', 'name', 'email')
                        ->where('id', '!=', Auth::id())->where('delete_status', '=', 0)
                        ->get();
        $assigned_dealers = DB::table('users_dealer_mapping')->select('*')->where('user_id', '=',
            Auth::id())->first();
        $dealer_list = json_decode(@$assigned_dealers->dealers);

        if ($dealer_list) {

        } else {
            $dealer_list = array();
        }
        foreach ($allUsers as $user) {
            $type = @$user[ 'roles' ][ 0 ][ 'name' ];


            if ($type == 'SuperAdmin' or $type == 'Admin' or $type == 'admin' or $type == 'master') {
                continue;
            }
            if (isset($dealer_list) && is_array($dealer_list) && in_array($user->id, $dealer_list)) {
                $usersdealer[] = $user;
            }
            if (Auth::user()->hasRole('SuperAdmin') || Auth::user()->hasRole('master')) {
                $usersdealer[] = $user;
            }

        }


        $bankaccounts = Bankaccounts::all();


        $filterpricespart = DB::table('part_transactions')
                              ->select(\DB::raw('MIN(part_transactions.amount) AS fromprice, MAX(part_transactions.amount) AS toprice'))
                              ->get()->toArray();

        $filterprices = array();


        $filterprices[ 'fromprice' ] = $filterpricespart[ 0 ]->fromprice;


        $filterprices[ 'toprice' ] = $filterpricespart[ 0 ]->toprice;

        if (Auth::user()->hasRole('SuperAdmin') || Auth::user()->hasRole('master')) {
            $manufacturer = DB::table('part_manufacturer')->select('id', 'name')->get();
        } else {
            $authuser = Auth::user();
            $adminboats = $authuser->parts;
            $admindata = json_decode($adminboats, true) ?? []; // Decode JSON (or set empty array)
            $manufacturer = DB::table('part_manufacturer')->wherein('id', $admindata)->get();
        }

        return view('billing.parttransactions', compact('manufacturer', 'usersdealer', 'bankaccounts', 'filterprices'));
    }

    public function getallTransactions(Request $request)
    {

        $assigned_dealers = DB::table('users_dealer_mapping')->select('*')->where('user_id', '=',
            Auth::id())->first();
        $dealer_list = json_decode(@$assigned_dealers->dealers);

        if ($dealer_list) {

        } else {
            $dealer_list = array();
        }
        if (Auth::user()->hasRole('SuperAdmin') || Auth::user()->hasRole('master')) {


            $data1 = DB::table('payment_transactions')
                       ->leftJoin('users', 'payment_transactions.user_id', '=', 'users.id')
                       ->where(function ($query) use ($request) {
                           //  $query->where('type', '=', 'user');
                       })
                       ->select('payment_transactions.id', 'payment_transactions.transaction_id',
                           'payment_transactions.date_added', 'payment_transactions.amount',
                           'payment_transactions.invoice_id', 'users.name', DB::raw("'boat' as source"), 'users.email',
                           'payment_transactions.bank_account', 'payment_transactions.internal_invoice_reference',
                           'payment_transactions.currency')
                       ->orderBy('payment_transactions.date_added', 'DESC');

            $data2 = DB::table('part_transactions')
                       ->leftJoin('users', 'part_transactions.user_id', '=', 'users.id')
                       ->where(function ($query) use ($request) {
                           //  $query->where('type', '=', 'user');
                       })
                       ->select('part_transactions.id', 'part_transactions.transaction_id',
                           'part_transactions.date_added',
                           'part_transactions.amount', 'part_transactions.invoice_id', 'users.name',
                           DB::raw("'part' as source"), 'users.email', 'part_transactions.bank_account',
                           'part_transactions.internal_invoice_reference', DB::raw("'usd' as currency"))
                       ->orderBy('part_transactions.date_added', 'DESC')->union($data1);


            $data3 = DB::table('part_refund_transactions')
                       ->leftJoin('users', 'part_refund_transactions.user_id', '=', 'users.id')
                       ->where(function ($query) use ($request) {
                           //  $query->where('type', '=', 'user');
                       })
                       ->select('part_refund_transactions.id',
                           'part_refund_transactions.refundtransaction_id as transaction_id',
                           'part_refund_transactions.created_at as date_added', 'part_refund_transactions.amount',
                           'part_refund_transactions.invoice_id', 'users.name', DB::raw("'part' as source"),
                           'users.email',
                           DB::raw("'refund' as bank_account"), DB::raw("'' as internal_invoice_reference"),
                           DB::raw("'usd' as currency"))
                       ->orderBy('part_refund_transactions.created_at', 'DESC')->union($data2);


            $data4 = DB::table('refund_transactions')
                       ->leftJoin('part_transactions', 'part_transactions.id', '=',
                           'refund_transactions.payment_transaction_id')
                       ->leftJoin('users', 'part_transactions.user_id', '=', 'users.id')
                       ->where(function ($query) use ($request) {
                           //  $query->where('type', '=', 'user');
                       })
                       ->select('refund_transactions.id', 'refund_transactions.refundtransaction_id as transaction_id',
                           'refund_transactions.created_at as date_added', 'refund_transactions.amount',
                           'refund_transactions.invoice_id', 'users.name', DB::raw("'part' as source"), 'users.email',
                           DB::raw("'refund' as bank_account"), DB::raw("'' as internal_invoice_reference"),
                           'refund_transactions.currency')
                       ->orderBy('refund_transactions.created_at', 'DESC')->union($data3);
        } else {

            $data1 = DB::table('payment_transactions')
                       ->leftJoin('users', 'payment_transactions.user_id', '=', 'users.id')
                       ->where(function ($query) use ($request) {
                           //  $query->where('type', '=', 'user');
                       })->whereIn('users.id', $dealer_list)
                       ->select('payment_transactions.id', 'payment_transactions.transaction_id',
                           'payment_transactions.date_added', 'payment_transactions.amount',
                           'payment_transactions.invoice_id', 'users.name', DB::raw("'boat' as source"), 'users.email',
                           'payment_transactions.bank_account', 'payment_transactions.internal_invoice_reference',
                           'payment_transactions.currency')
                       ->orderBy('payment_transactions.date_added', 'DESC');

            $data2 = DB::table('part_transactions')
                       ->leftJoin('users', 'part_transactions.user_id', '=', 'users.id')
                       ->where(function ($query) use ($request) {
                           //  $query->where('type', '=', 'user');
                       })->whereIn('users.id', $dealer_list)
                       ->select('part_transactions.id', 'part_transactions.transaction_id',
                           'part_transactions.date_added',
                           'part_transactions.amount', 'part_transactions.invoice_id', 'users.name',
                           DB::raw("'part' as source"), 'users.email', 'part_transactions.bank_account',
                           'part_transactions.internal_invoice_reference', DB::raw("'usd' as currency"))
                       ->orderBy('part_transactions.date_added', 'DESC')->union($data1);


            $data3 = DB::table('part_refund_transactions')
                       ->leftJoin('users', 'part_refund_transactions.user_id', '=', 'users.id')
                       ->where(function ($query) use ($request) {
                           //  $query->where('type', '=', 'user');
                       })->whereIn('users.id', $dealer_list)
                       ->select('part_refund_transactions.id',
                           'part_refund_transactions.refundtransaction_id as transaction_id',
                           'part_refund_transactions.created_at as date_added', 'part_refund_transactions.amount',
                           'part_refund_transactions.invoice_id', 'users.name', DB::raw("'part' as source"),
                           'users.email',
                           DB::raw("'refund' as bank_account"), DB::raw("'' as internal_invoice_reference"),
                           DB::raw("'usd' as currency"))
                       ->orderBy('part_refund_transactions.created_at', 'DESC')->union($data2);


            $data4 = DB::table('refund_transactions')
                       ->leftJoin('part_transactions', 'part_transactions.id', '=',
                           'refund_transactions.payment_transaction_id')
                       ->leftJoin('users', 'part_transactions.user_id', '=', 'users.id')
                       ->where(function ($query) use ($request) {
                           //  $query->where('type', '=', 'user');
                       })->whereIn('users.id', $dealer_list)
                       ->select('refund_transactions.id', 'refund_transactions.refundtransaction_id as transaction_id',
                           'refund_transactions.created_at as date_added', 'refund_transactions.amount',
                           'refund_transactions.invoice_id', 'users.name', DB::raw("'part' as source"), 'users.email',
                           DB::raw("'refund' as bank_account"), DB::raw("'' as internal_invoice_reference"),
                           'refund_transactions.currency')
                       ->orderBy('refund_transactions.created_at', 'DESC')->union($data3);

        }

        return Datatables::of($data4)
                         ->addIndexColumn()
                         ->filter(function ($query) use ($request) {


                             if ( !empty($request->get('search'))) {
                                 $query->orwhere('payment_transactions.transaction_id', 'like',
                                     "%{$request->get('search')}%");
                             }

                         })->editColumn('date_added', function ($row) {

                return date('Y-m-d', strtotime($row->date_added));
            })->editColumn('amount', function ($row) {

                if ($row->bank_account != "refund") {
                    return "<span class='text-right' style='float: right;'>$" . number_format((float)$row->amount, 2,
                            '.',
                            ',') . "</span>";
                } else {
                    return "<span class='text-right' style='float: right;'>-$" . number_format((float)$row->amount, 2,
                            '.',
                            ',') . "</span>";
                }

            })->editColumn('transaction_id', function ($row) {


                if ($row->source == "boat") {
                    //return "BO" . $row->id;
                    $btn2 = "Invoice Payment (<a  title='Edit Order'  href='/admindashboard/$row->invoice_id/edit'>#BO$row->invoice_id</a>)<br />";

                    //  $btn2 .= 'Trans ID: '.$row->transaction_id;

                    return $btn2;

                }
                if ($row->source == "part") {
                    $btn2 = "Invoice Payment (<a  title='Edit Order'  href='/part-admin-dashboard/$row->invoice_id/edit'>#PO$row->invoice_id</a>)<br />";

                    //   $btn2 .= 'Trans ID: '.$row->transaction_id;

                    return $btn2;
                }
            })->addColumn('transactionid_new', function ($row) {

                return $row->transaction_id;

            })->editColumn('bank_account', function ($row) {

                if ($row->bank_account != "" && $row->bank_account != "refund") {
                    $bankaccount = Bankaccounts::find($row->bank_account);

                    return $bankaccount->account_name . " - " . $bankaccount->currency . " - " . substr($bankaccount->account_number,
                            -4);
                }
            })->addColumn('original_amount_usd', function ($row) {

                if ($row->bank_account != "refund") {
                    if ($row->currency == "usd") {
                        return $row->amount;
                    } else {
                        return 0;
                    }
                } else {
                    if ($row->currency == "usd") {
                        return "-" . $row->amount;
                    } else {
                        return 0;
                    }
                }
            })->addColumn('original_amount_aud', function ($row) {

                if ($row->bank_account != "refund") {
                    if ($row->currency == "aud") {
                        return $row->amount;
                    } else {
                        return 0;
                    }
                } else {

                    if ($row->currency == "aud") {
                        return "-" . $row->amount;
                    } else {
                        return 0;
                    }

                }
            })->addColumn('order_of', function ($row) {

                if ($row->source == "boat") {
                    //return "BO" . $row->id;
                    $btn2 = "BO";

                    return $btn2;

                }
                if ($row->source == "part") {
                    $btn2 = "PO";

                    return $btn2;
                }

            })->editColumn('currency', function ($row) {

                return strtoupper($row->currency);
            })
                         ->rawColumns(['transaction_id', 'amount'])
                         ->make(true);


    }


    public function getallBoatTransactions(Request $request)
    {
        $assigned_dealers = DB::table('users_dealer_mapping')->select('*')->where('user_id', '=',
            Auth::id())->first();
        $dealer_list = json_decode(@$assigned_dealers->dealers);

        if ($dealer_list) {

        } else {
            $dealer_list = array();
        }
        if (Auth::user()->hasRole('SuperAdmin') || Auth::user()->hasRole('master')) {

            $data1 = DB::table('payment_transactions')
                       ->leftJoin('users', 'payment_transactions.user_id', '=', 'users.id')
                       ->leftJoin('boat_order', 'payment_transactions.invoice_id', '=', 'boat_order.invoice')
                       ->where(function ($query) use ($request) {
                           //  $query->where('type', '=', 'user');
                       })
                       ->select('payment_transactions.id', 'payment_transactions.transaction_id',
                           'payment_transactions.date_added', 'payment_transactions.amount',
                           'payment_transactions.invoice_id', 'users.name', DB::raw("'boat' as source"), 'users.email',
                           'payment_transactions.bank_account', 'payment_transactions.internal_invoice_reference',
                           'payment_transactions.currency', 'boat_order.mfg', 'boat_order.year', 'boat_order.model')
                       ->orderBy('payment_transactions.date_added', 'DESC');


            $data4 = DB::table('refund_transactions')
                       ->leftJoin('payment_transactions', 'payment_transactions.id', '=',
                           'refund_transactions.payment_transaction_id')
                       ->leftJoin('users', 'payment_transactions.user_id', '=', 'users.id')
                       ->leftJoin('boat_order', 'boat_order.invoice', '=', 'payment_transactions.invoice_id')
                       ->where(function ($query) use ($request) {
                           //  $query->where('type', '=', 'user');
                       })
                       ->select('refund_transactions.id', 'refund_transactions.refundtransaction_id as transaction_id',
                           'refund_transactions.created_at as date_added', 'refund_transactions.amount',
                           'refund_transactions.invoice_id', 'users.name', DB::raw("'boat' as source"), 'users.email',
                           DB::raw("'refund' as bank_account"), DB::raw("'' as internal_invoice_reference"),
                           'refund_transactions.currency', 'boat_order.mfg', 'boat_order.year', 'boat_order.model')
                       ->orderBy('refund_transactions.created_at', 'DESC')->union($data1);
        } else {


            $authuser = Auth::user();
            $adminboats = $authuser->boats;
            $admindata = json_decode($adminboats, true) ?? []; // Decode JSON (or set empty array)
            $boatsname = BoatModule::wherein('id', $admindata)->pluck('name')->all();

            $data1 = DB::table('payment_transactions')
                       ->leftJoin('users', 'payment_transactions.user_id', '=', 'users.id')
                       ->leftJoin('boat_order', 'payment_transactions.invoice_id', '=', 'boat_order.invoice')
                       ->where(function ($query) use ($request) {
                           //  $query->where('type', '=', 'user');
                       })->whereIn('users.id', $dealer_list)->wherein('boat_order.mfg', $boatsname)
                       ->select('payment_transactions.id', 'payment_transactions.transaction_id',
                           'payment_transactions.date_added', 'payment_transactions.amount',
                           'payment_transactions.invoice_id', 'users.name', DB::raw("'boat' as source"), 'users.email',
                           'payment_transactions.bank_account', 'payment_transactions.internal_invoice_reference',
                           'payment_transactions.currency', 'boat_order.mfg', 'boat_order.year', 'boat_order.model')
                       ->orderBy('payment_transactions.date_added', 'DESC');


            $data4 = DB::table('refund_transactions')
                       ->leftJoin('payment_transactions', 'payment_transactions.id', '=',
                           'refund_transactions.payment_transaction_id')
                       ->leftJoin('users', 'payment_transactions.user_id', '=', 'users.id')
                       ->leftJoin('boat_order', 'boat_order.invoice', '=', 'payment_transactions.invoice_id')
                       ->where(function ($query) use ($request) {
                           //  $query->where('type', '=', 'user');
                       })->whereIn('users.id', $dealer_list)->wherein('boat_order.mfg', $boatsname)
                       ->select('refund_transactions.id', 'refund_transactions.refundtransaction_id as transaction_id',
                           'refund_transactions.created_at as date_added', 'refund_transactions.amount',
                           'refund_transactions.invoice_id', 'users.name', DB::raw("'boat' as source"), 'users.email',
                           DB::raw("'refund' as bank_account"), DB::raw("'' as internal_invoice_reference"),
                           'refund_transactions.currency', 'boat_order.mfg', 'boat_order.year', 'boat_order.model')
                       ->orderBy('refund_transactions.created_at', 'DESC')->union($data1);


        }

        return Datatables::of($data4)
                         ->addIndexColumn()
                         ->filter(function ($query) use ($request) {


                             if ( !empty($request->get('search'))) {
                                 $query->orwhere('payment_transactions.transaction_id', 'like',
                                     "%{$request->get('search')}%");
                             }

                         })->editColumn('date_added', function ($row) {

                return date('Y-m-d', strtotime($row->date_added));
            })->editColumn('amount', function ($row) {

                if ($row->bank_account != "refund") {
                    return "<span class='text-right' style='float: right;'>$" . number_format((float)$row->amount, 2,
                            '.',
                            ',') . "</span>";
                } else {
                    return "<span class='text-right' style='float: right;'>-$" . number_format((float)$row->amount, 2,
                            '.',
                            ',') . "</span>";
                }

            })->editColumn('transaction_id', function ($row) {


                if ($row->source == "boat") {
                    //return "BO" . $row->id;
                    $btn2 = "Invoice Payment (<a  title='Edit Order'  href='/admindashboard/$row->invoice_id/edit'>#BO$row->invoice_id</a>)<br />";

                    //  $btn2 .= 'Trans ID: '.$row->transaction_id;

                    return $btn2;

                }
                if ($row->source == "part") {
                    $btn2 = "Invoice Payment (<a  title='Edit Order'  href='/part-admin-dashboard/$row->invoice_id/edit'>#PO$row->invoice_id</a>)<br />";

                    //   $btn2 .= 'Trans ID: '.$row->transaction_id;

                    return $btn2;
                }
            })->addColumn('transactionid_new', function ($row) {

                return $row->transaction_id;

            })->editColumn('bank_account', function ($row) {

                if ($row->bank_account != "" && $row->bank_account != "refund") {
                    $bankaccount = Bankaccounts::find($row->bank_account);

                    return $bankaccount->account_name . " - " . $bankaccount->currency . " - " . substr($bankaccount->account_number,
                            -4);
                }
            })->addColumn('original_amount_usd', function ($row) {

                if ($row->bank_account != "refund") {
                    if ($row->currency == "usd") {
                        return $row->amount;
                    } else {
                        return 0;
                    }
                } else {
                    if ($row->currency == "usd") {
                        return "-" . $row->amount;
                    } else {
                        return 0;
                    }
                }
            })->addColumn('original_amount_aud', function ($row) {

                if ($row->bank_account != "refund") {
                    if ($row->currency == "aud") {
                        return $row->amount;
                    } else {
                        return 0;
                    }
                } else {

                    if ($row->currency == "aud") {
                        return "-" . $row->amount;
                    } else {
                        return 0;
                    }

                }
            })->addColumn('order_of', function ($row) {

                if ($row->source == "boat") {
                    //return "BO" . $row->id;
                    $btn2 = "BO";

                    return $btn2;

                }
                if ($row->source == "part") {
                    $btn2 = "PO";

                    return $btn2;
                }

            })->editColumn('currency', function ($row) {

                return strtoupper($row->currency);
            })
                         ->rawColumns(['transaction_id', 'amount'])
                         ->make(true);


    }


    public function getallPartTransactions(Request $request)
    {

        $assigned_dealers = DB::table('users_dealer_mapping')->select('*')->where('user_id', '=',
            Auth::id())->first();
        $dealer_list = json_decode(@$assigned_dealers->dealers);

        if ($dealer_list) {

        } else {
            $dealer_list = array();
        }
        if (Auth::user()->hasRole('SuperAdmin') || Auth::user()->hasRole('master')) {
            $data2 = DB::table('part_transactions')
                       ->leftJoin('users', 'part_transactions.user_id', '=', 'users.id')
                       ->leftJoin('part_order', 'part_order.order_id', '=', 'part_transactions.invoice_id')
                       ->where(function ($query) use ($request) {
                           //  $query->where('type', '=', 'user');
                       })
                       ->select('part_transactions.id', 'part_transactions.transaction_id',
                           'part_transactions.date_added',
                           'part_transactions.amount', 'part_transactions.invoice_id', 'users.name',
                           DB::raw("'part' as source"), 'users.email', 'part_transactions.bank_account',
                           'part_transactions.internal_invoice_reference', DB::raw("'usd' as currency"),
                           'part_order.manufacturer_name', 'part_order.year', 'part_order.model')
                       ->orderBy('part_transactions.date_added', 'DESC');


            $data3 = DB::table('part_refund_transactions')
                       ->leftJoin('users', 'part_refund_transactions.user_id', '=', 'users.id')
                       ->leftJoin('part_order', 'part_order.order_id', '=', 'part_refund_transactions.order_id')
                       ->where(function ($query) use ($request) {
                           //  $query->where('type', '=', 'user');
                       })
                       ->select('part_refund_transactions.id',
                           'part_refund_transactions.refundtransaction_id as transaction_id',
                           'part_refund_transactions.created_at as date_added', 'part_refund_transactions.amount',
                           'part_refund_transactions.invoice_id', 'users.name', DB::raw("'part' as source"),
                           'users.email',
                           DB::raw("'refund' as bank_account"), DB::raw("'' as internal_invoice_reference"),
                           DB::raw("'usd' as currency"), 'part_order.manufacturer_name', 'part_order.year',
                           'part_order.model')
                       ->orderBy('part_refund_transactions.created_at', 'DESC')->union($data2);
        } else {

            $authuser = Auth::user();
            $adminboats = $authuser->parts;
            $admindata = json_decode($adminboats, true) ?? []; // Decode JSON (or set empty array)
            $manufacturer = DB::table('part_manufacturer')->wherein('id', $admindata)->get();

            $data2 = DB::table('part_transactions')
                       ->leftJoin('users', 'part_transactions.user_id', '=', 'users.id')
                       ->leftJoin('part_order', 'part_order.order_id', '=', 'part_transactions.invoice_id')
                       ->where(function ($query) use ($request) {
                           //  $query->where('type', '=', 'user');
                       })->whereIn('users.id', $dealer_list)
                       ->wherein('boat_order.mfg', $manufacturer)
                       ->select('part_transactions.id', 'part_transactions.transaction_id',
                           'part_transactions.date_added',
                           'part_transactions.amount', 'part_transactions.invoice_id', 'users.name',
                           DB::raw("'part' as source"), 'users.email', 'part_transactions.bank_account',
                           'part_transactions.internal_invoice_reference', DB::raw("'usd' as currency"),
                           'part_order.manufacturer_name', 'part_order.year', 'part_order.model')
                       ->orderBy('part_transactions.date_added', 'DESC');


            $data3 = DB::table('part_refund_transactions')
                       ->leftJoin('users', 'part_refund_transactions.user_id', '=', 'users.id')
                       ->leftJoin('part_order', 'part_order.order_id', '=', 'part_refund_transactions.order_id')
                       ->where(function ($query) use ($request) {
                           //  $query->where('type', '=', 'user');
                       })->whereIn('users.id', $dealer_list)
                       ->wherein('boat_order.mfg', $manufacturer)
                       ->select('part_refund_transactions.id',
                           'part_refund_transactions.refundtransaction_id as transaction_id',
                           'part_refund_transactions.created_at as date_added', 'part_refund_transactions.amount',
                           'part_refund_transactions.invoice_id', 'users.name', DB::raw("'part' as source"),
                           'users.email',
                           DB::raw("'refund' as bank_account"), DB::raw("'' as internal_invoice_reference"),
                           DB::raw("'usd' as currency"), 'part_order.manufacturer_name', 'part_order.year',
                           'part_order.model')
                       ->orderBy('part_refund_transactions.created_at', 'DESC')->union($data2);

        }

        return Datatables::of($data3)
                         ->addIndexColumn()
                         ->filter(function ($query) use ($request) {


                             if ( !empty($request->get('search'))) {
                                 $query->orwhere('payment_transactions.transaction_id', 'like',
                                     "%{$request->get('search')}%");
                             }

                         })->editColumn('date_added', function ($row) {

                return date('Y-m-d', strtotime($row->date_added));
            })->editColumn('amount', function ($row) {

                if ($row->bank_account != "refund") {
                    return "<span class='text-right' style='float: right;'>$" . number_format((float)$row->amount, 2,
                            '.',
                            ',') . "</span>";
                } else {
                    return "<span class='text-right' style='float: right;'>-$" . number_format((float)$row->amount, 2,
                            '.',
                            ',') . "</span>";
                }

            })->editColumn('transaction_id', function ($row) {


                if ($row->source == "boat") {
                    //return "BO" . $row->id;
                    $btn2 = "Invoice Payment (<a  title='Edit Order'  href='/admindashboard/$row->invoice_id/edit'>#BO$row->invoice_id</a>)<br />";

                    //  $btn2 .= 'Trans ID: '.$row->transaction_id;

                    return $btn2;

                }
                if ($row->source == "part") {
                    $btn2 = "Invoice Payment (<a  title='Edit Order'  href='/part-admin-dashboard/$row->invoice_id/edit'>#PO$row->invoice_id</a>)<br />";

                    //   $btn2 .= 'Trans ID: '.$row->transaction_id;

                    return $btn2;
                }
            })->addColumn('transactionid_new', function ($row) {

                return $row->transaction_id;

            })->editColumn('bank_account', function ($row) {

                if ($row->bank_account != "" && $row->bank_account != "refund") {
                    $bankaccount = Bankaccounts::find($row->bank_account);

                    return $bankaccount->account_name . " - " . $bankaccount->currency . " - " . substr($bankaccount->account_number,
                            -4);
                }
            })->addColumn('original_amount_usd', function ($row) {

                if ($row->bank_account != "refund") {
                    if ($row->currency == "usd") {
                        return $row->amount;
                    } else {
                        return 0;
                    }
                } else {
                    if ($row->currency == "usd") {
                        return "-" . $row->amount;
                    } else {
                        return 0;
                    }
                }
            })->addColumn('original_amount_aud', function ($row) {

                if ($row->bank_account != "refund") {
                    if ($row->currency == "aud") {
                        return $row->amount;
                    } else {
                        return 0;
                    }
                } else {

                    if ($row->currency == "aud") {
                        return "-" . $row->amount;
                    } else {
                        return 0;
                    }

                }
            })->addColumn('order_of', function ($row) {

                if ($row->source == "boat") {
                    //return "BO" . $row->id;
                    $btn2 = "BO";

                    return $btn2;

                }
                if ($row->source == "part") {
                    $btn2 = "PO";

                    return $btn2;
                }

            })->editColumn('currency', function ($row) {

                return strtoupper($row->currency);
            })
                         ->rawColumns(['transaction_id', 'amount'])
                         ->make(true);


    }

    public function invoices()
    {

        //  $users = \Illuminate\Foundation\Auth\User::get(["name", "id", "email"])->where('id', '!=', Auth::id());
        $usersdealer = [];
        $allUsers = User::with('roles')->select('id', 'name', 'email')
                        ->where('id', '!=', Auth::id())->where('delete_status', '=', 0)
                        ->get();
        $assigned_dealers = DB::table('users_dealer_mapping')->select('*')->where('user_id', '=',
            Auth::id())->first();
        $dealer_list = json_decode(@$assigned_dealers->dealers);

        if ($dealer_list) {

        } else {
            $dealer_list = array();
        }
        foreach ($allUsers as $user) {
            $type = @$user[ 'roles' ][ 0 ][ 'name' ];


            if ($type == 'SuperAdmin' or $type == 'Admin' or $type == 'admin' or $type == 'master') {
                continue;
            }
            if (isset($dealer_list) && is_array($dealer_list) && in_array($user->id, $dealer_list)) {
                $usersdealer[] = $user;
            }
            if (Auth::user()->hasRole('SuperAdmin') || Auth::user()->hasRole('master')) {
                $usersdealer[] = $user;
            }

        }
        $filterpricesboat = DB::table('invoices')
                              ->select(\DB::raw('MIN(invoices.amount) AS fromprice, MAX(invoices.amount) AS toprice'))
                              ->get()->toArray();

        $filterpricespart = DB::table('part_invoice')
                              ->select(\DB::raw('MIN(part_invoice.amount) AS fromprice, MAX(part_invoice.amount) AS toprice'))
                              ->get()->toArray();

        $filterprices = array();

        if ($filterpricesboat[ 0 ]->fromprice <= $filterpricespart[ 0 ]->fromprice) {
            $filterprices[ 'fromprice' ] = $filterpricesboat[ 0 ]->fromprice;
        } else {
            $filterprices[ 'fromprice' ] = $filterpricespart[ 0 ]->fromprice;
        }

        if ($filterpricesboat[ 0 ]->toprice >= $filterpricespart[ 0 ]->toprice) {
            $filterprices[ 'toprice' ] = $filterpricesboat[ 0 ]->toprice;
        } else {
            $filterprices[ 'toprice' ] = $filterpricespart[ 0 ]->toprice;
        }
        $product_name = $this->getproductname();

        return view('billing.invoices', compact('usersdealer', 'filterprices', 'product_name'));
    }

    public function getallInvoices(Request $request)
    {

        $assigned_dealers = DB::table('users_dealer_mapping')->select('*')->where('user_id', '=',
            Auth::id())->first();
        $dealer_list = json_decode(@$assigned_dealers->dealers);

        if ($dealer_list) {

        } else {
            $dealer_list = array();
        }
        if (Auth::user()->hasRole('SuperAdmin') || Auth::user()->hasRole('master')) {
            $data1 = DB::table('invoices')
                       ->leftJoin('users', 'invoices.user_id', '=', 'users.id')
                       ->where(function ($query) use ($request) {
                           //  $query->where('type', '=', 'user');
                       })
                       ->select('invoices.id', 'invoices.amount', 'invoices.due_at', 'invoices.paid_at',
                           'invoices.updated_at', 'users.name', DB::raw("'boat' as source"),
                           'invoices.order_id', 'users.email', 'invoices.exchange_rate')->orderBy('invoices.updated_at',
                    'DESC');


            $data2 = DB::table('part_invoice')
                       ->leftJoin('users', 'part_invoice.user_id', '=', 'users.id')
                       ->where(function ($query) use ($request) {
                           //  $query->where('type', '=', 'user');
                       })
                       ->select('part_invoice.id', 'part_invoice.amount', 'part_invoice.due_at', 'part_invoice.paid_at',
                           'part_invoice.updated_at', 'users.name', DB::raw("'part' as source"),
                           'part_invoice.order_id', 'users.email','part_invoice.exchange_rate'
                           /*DB::raw("'' as exchange_rate")*/)->orderBy('part_invoice.updated_at',
                    'DESC')->union($data1);
        } else {


            $authuser = Auth::user();
            $adminboats = $authuser->boats;
            $admindata = json_decode($adminboats, true) ?? []; // Decode JSON (or set empty array)
            $boatsname = BoatModule::wherein('id', $admindata)->pluck('name')->all();


            $adminparts = $authuser->parts;
            $admindataparts = json_decode($adminparts, true) ?? []; // Decode JSON (or set empty array)
            $manufacturer = DB::table('part_manufacturer')->wherein('id', $admindataparts)->pluck('name')->all();

            $data1 = DB::table('invoices')
                       ->leftJoin('users', 'invoices.user_id', '=', 'users.id')
                       ->leftJoin('boat_order', 'invoices.order_id', '=', 'boat_order.order_id')
                       ->where(function ($query) use ($request) {
                           //  $query->where('type', '=', 'user');
                       })->whereIn('users.id', $dealer_list)->wherein('boat_order.mfg', $boatsname)
                       ->select('invoices.id', 'invoices.amount', 'invoices.due_at', 'invoices.paid_at',
                           'invoices.updated_at', 'users.name', DB::raw("'boat' as source"),
                           'invoices.order_id', 'users.email', 'invoices.exchange_rate')->orderBy('invoices.updated_at',
                    'DESC');


            $data2 = DB::table('part_invoice')
                       ->leftJoin('users', 'part_invoice.user_id', '=', 'users.id')
                       ->leftJoin('part_order', 'part_invoice.order_id', '=', 'part_order.order_id')
                       ->where(function ($query) use ($request) {
                           //  $query->where('type', '=', 'user');
                       })->whereIn('users.id', $dealer_list)->whereIn('part_order.manufacturer_name', $manufacturer)
                       ->select('part_invoice.id', 'part_invoice.amount', 'part_invoice.due_at', 'part_invoice.paid_at',
                           'part_invoice.updated_at', 'users.name', DB::raw("'part' as source"),
                           'part_invoice.order_id', 'users.email','part_invoice.exchange_rate'
                       /*DB::raw("'' as exchange_rate")*/)->orderBy('part_invoice.updated_at',
                    'DESC')->union($data1);


        }


        return Datatables::of($data2)
                         ->addIndexColumn()
                         ->filter(function ($query) use ($request) {


                             if ( !empty($request->get('search'))) {
                                 $query->orwhere('invoices.id', 'like', "%{$request->get('search')}%");
                             }

                         })->editColumn('id', function ($row) {
                if ($row->source == "boat") {
                    //return "BO" . $row->id;

                    $btn2 = '<a  title="Edit Order"  href="/admindashboard/' . $row->order_id . '/edit">BO' . $row->id . '</a>';

                    return $btn2;

                }
                if ($row->source == "part") {
                    //   return "PO" . $row->id;

                    $btn2 = '<a  title="Edit Order"  href="/part-admin-dashboard/' . $row->order_id . '/edit">PO' . $row->id . '</a>';

                    return $btn2;
                }
            })->editColumn('updated_at', function ($row) {

                return date('Y-m-d', strtotime($row->updated_at));
            })->editColumn('amount', function ($row) {
                return "<span class='text-right' style='float: right;'>$" . number_format((float)$row->amount, 2, '.',
                        ',') . "</span>";
            })->addColumn('original_amount_usd', function ($row) {

                if ($row->exchange_rate == "") {
                    return $row->amount;
                } else {
                    return 0;
                }


            })->addColumn('original_amount_aud', function ($row) {

                if ($row->exchange_rate == "") {
                    return 0;
                } else {
                    return $row->amount;
                }


            })->addColumn('order_of', function ($row) {

                if ($row->source == "boat") {
                    //return "BO" . $row->id;
                    $btn2 = "BO";

                    return $btn2;

                }
                if ($row->source == "part") {
                    $btn2 = "PO";

                    return $btn2;
                }

            })->addColumn('currency', function ($row) {

                if ($row->exchange_rate == "") {
                    return "USD";
                } else {
                    return "AUD";
                }

            })
                         ->rawColumns(['id', 'updated_at', 'amount'])
                         ->make(true);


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
        //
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

    public function getproductname()
    {
        $organizationkey = \Illuminate\Support\Facades\Session::get('organization_key');
        $organizations = DB::connection('master')->table('organizations')->where('organization_key',
            $organizationkey)->get()->first();
        $product_name = @$organizations->product;
        if ($product_name == "") {
            $product_name = "Product";
        }

        return $product_name;

    }
}
