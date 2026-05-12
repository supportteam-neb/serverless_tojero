<?php

namespace App\Http\Controllers;

use App\Models\Bankaccounts;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use DataTables;
use Modules\BoatModule\Entities\BoatModule;

class BankaccountsController extends Controller
{

    function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:admin-dashboard', ['only' => ['index', 'create','store']]);
        $this->middleware('permission:admin-dashboard', ['only' => ['edit', 'update']]);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data = Bankaccounts::orderBy('id', 'desc')->simplePaginate(15);


        return view('bankaccounts.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('bankaccounts.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'account_name' => 'required',
            'currency'     => 'required',
        ]);

        $input = $request->all();

        // ✅ Normalize USD account/bank fields if provided
        if (!empty($input['account_number_usd'])) {
            $input['account_number'] = $input['account_number_usd'];
        }
        if (!empty($input['bank_name_usd'])) {
            $input['bank_name'] = $input['bank_name_usd'];
        }

        // ✅ Create bank account
        $bankaccount = Bankaccounts::create($input);

        // ✅ Build detailed log of all attributes
        $logDetails = [];
        foreach ($bankaccount->getAttributes() as $field => $value) {
            $logDetails[] = "<b>{$field}:</b> {$value}";
        }

        $organizationKey = Session::get('organization_key');

        // ✅ Write structured log
        $logMessage = Auth::user()->name
            . " created a new Bank Account (ID: {$bankaccount->id}) "
            . "in Org <b>{$organizationKey}</b>:<br>"
            . implode('<br>', $logDetails);

        \LogActivity::addToLog($logMessage, 'account');

        return redirect()->route('accounts.index')
                         ->with('success', 'Account created successfully.');
    }


    /**
     * Display the specified resource.
     *
     * @param \App\Models\Bankaccounts $bankaccounts
     * @return \Illuminate\Http\Response
     */
    public function show(Bankaccounts $bankaccounts)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param \App\Models\Bankaccounts $bankaccounts
     * @return \Illuminate\Http\Response
     */
    public function edit(Bankaccounts $bankaccounts, $id)
    {

        $accounts = Bankaccounts::find($id);

        return view('bankaccounts.edit', compact('accounts'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Bankaccounts $bankaccounts
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Bankaccounts $bankaccounts, $id)
    {
        $this->validate($request, [
            'account_name' => 'required',
            'currency'     => 'required',
        ]);

        $input = $request->all();

        // ✅ Normalize USD fields
        if (!empty($input['account_number_usd'])) {
            $input['account_number'] = $input['account_number_usd'];
        }
        if (!empty($input['bank_name_usd'])) {
            $input['bank_name'] = $input['bank_name_usd'];
        }

        $account = Bankaccounts::findOrFail($id);

        // ✅ Detect changes (dynamic)
        $changes = [];
        foreach ($input as $field => $newValue) {
            if (array_key_exists($field, $account->getAttributes()) && $newValue != $account->$field) {
                $oldValue = $account->$field ?? 'N/A';
                $changes[] = "Changed <b>" . ucfirst(str_replace('_', ' ', $field)) .
                    "</b> from <b>{$oldValue}</b> to <b>{$newValue}</b>";
            }
        }

        // ✅ Update account
        $account->update($input);

        // ✅ Build log
        $user = Auth::user()->name;
        $log = $user . " updated Bank Account (ID: {$id})";
        $log .= !empty($changes) ? "<br />" . implode("<br />", $changes) : " (no fields changed)";

        \LogActivity::addToLog($log, 'account');

        // ✅ Redirect handling
        $redirect = $input['redirect'] ?? 'off';
        if ($redirect === 'on') {
            return redirect()->route('accounts.index')
                             ->with('success', 'Account updated successfully.');
        }

        return redirect()->route('accounts.edit', $id)
                         ->with('success', 'Account updated successfully.');
    }



    /**
     * Remove the specified resource from storage.
     *
     * @param \App\Models\Bankaccounts $bankaccounts
     * @return \Illuminate\Http\Response
     */
    public function destroy(Bankaccounts $bankaccounts)
    {
        //
    }

    public function AccountSearch(Request $request)
    {
        if ($request->ajax()) {

            $data = Bankaccounts::select([
                '*'
            ])->orderBy('id', 'desc');


            return Datatables::of($data)
                             ->addIndexColumn()
                             ->filter(function ($query) use ($request) {

                                 if ( !empty($request->get('search'))) {
                                     $query->orwhere('id', 'like', "%{$request->get('search')}%");
                                     $query->orwhere('account_number', 'like', "%{$request->get('search')}%");
                                     $query->orwhere('account_name_usd', 'like', "%{$request->get('search')}%");
                                     $query->orwhere('account_name', 'like', "%{$request->get('search')}%");
                                     $query->orwhere('currency', 'like', "%{$request->get('search')}%");
                                     $query->orwhere('bank_name', 'like', "%{$request->get('search')}%");

                                 }
                             })
                             ->addColumn('action', function ($row) use ($request) {


                                 return "<a title='Edit Account Details' class='' href='/accounts/$row->id/edit'><i class='fas fa-edit'></i></a> <a title='Delete Account' class='btn-delete' data-remote='$row->id' style='cursor: pointer;'>
                                                    <i class='fas fa-trash' style='color: #d52a1a'></i></a>";


                             })->addColumn('account_name_same', function ($row) {
                    if ($row->currency == 'USD') {
                        return $row->account_name_usd;
                    }
                    if ($row->currency == 'AUD') {
                        return $row->account_name_aud;
                    }
                })->addColumn('beneficiary_same', function ($row) {
                    if ($row->currency == 'USD') {
                        return $row->beneficiary;
                    }
                    if ($row->currency == 'AUD') {
                        return $row->beneficiary_aud;
                    }
                })
                             ->rawColumns(['action'])
                             ->make(true);
        }
    }

    public
    function AccountDelete(
        Request $request
    ) {
        if ($request->ajax()) {

            $input = $request->all();
            $id = $input[ 'id' ];
            $us = Bankaccounts::find($id);
            $name = Auth::user()->name;
            $log = $name . " Deleted Account " . $us->bank_name;
            \LogActivity::addToLog($log, 'account');

            Bankaccounts::destroy($id);

            return response()->json($id);

        }
    }
}
