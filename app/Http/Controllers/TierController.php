<?php

namespace App\Http\Controllers;

use App\Models\Tier;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class TierController extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {


        $data = Tier::where('delete_status', 0)->orderBy('id', 'desc')->paginate(15);

        return view('tier.index', compact('data'));

    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {

        return view('tier.create');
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
            'tier_name'           => 'required',
            'max_dealers'         => 'required',
            'max_crm'             => 'required',
            'xero_integration'    => 'required',
            'warranty_management' => 'required',
            'parts_management'    => 'required',
            'home_dashboard'      => 'required',
            'multiple_currency'   => 'required',
        ]);
        $input = $request->all();

        $addtier = Tier::create($input);

        ///   $name = Auth::user()->name;
        //   $log = $name . " added new Extension <b>" . $request->input('extension') . '</b>';
        // \LogActivity::addToLog($log, $type = 'extension');

        return redirect()->route('tiers.index')
                         ->with('success', 'Tier created successfully.');
    }

    /**
     * Display the specified resource.
     *
     * @param \App\Models\Tier $tier
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {

    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param \App\Models\Tier $tier
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {

        $tierdata = Tier::find($id);

        if ($tierdata->delete_status == 1) {
            abort(403, 'Unauthorized action.');
        }

        return view('tier.edit', compact('tierdata'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Tier         $tier
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {


        $this->validate($request, [
            'tier_name'           => 'required',
            'max_dealers'         => 'required',
            'max_crm'             => 'required',
            'xero_integration'    => 'required',
            'warranty_management' => 'required',
            'parts_management'    => 'required',
            'home_dashboard'      => 'required',
            'multiple_currency'   => 'required',
        ]);

        $input = $request->all();

        $tiers = Tier::find($id);

        $tiers->update($input);


        return redirect()->route('tiers.index')
                         ->with('success', 'Tier updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param \App\Models\Tier $tier
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        DB::update('update tiers set delete_status=?,updated_at=? where id = ?',
            [
                1,
                Carbon::now(),
                $id
            ]);

        return redirect()->route('tiers.index')
                         ->with('success', 'Tier deleted successfully.');
    }
}
