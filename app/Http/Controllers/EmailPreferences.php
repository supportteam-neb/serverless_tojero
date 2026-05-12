<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class EmailPreferences extends Controller
{

    /**
     * Constructor
     */
    public function __construct()
    {
        $this->middleware('permission:admin-email-preferences',
            ['only' => ['index', 'create', 'edit', 'update', 'destroy', 'store']]);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {

        $tier_id = Session::get('tier_id');
        $tiers = DB::connection('master')->table('tiers')->where('id', $tier_id)->get()->first();
        $emailPreferencesBoats = DB::table('email_preferences_admin')->select('id', 'user_id', 'type', 'email')
                                   ->where(['type' => 'boat'])->get()->toArray();
        $emailPreferencesParts = DB::table('email_preferences_admin')->select('id', 'user_id', 'type', 'email')
                                   ->where(['type' => 'part'])->get()->toArray();
        $emailPreferencesWarranty = DB::table('email_preferences_admin')->select('id', 'user_id', 'type', 'email')
                                      ->where(['type' => 'warranty'])->get()->toArray();
        $emailPreferencesMarketplace = DB::table('email_preferences_admin')->select('id', 'user_id', 'type', 'email')
                                         ->where(['type' => 'marketplace'])->get()->toArray();

        return view('email-preferences.index', [
            'emailPreferencesBoats'       => $emailPreferencesBoats,
            'emailPreferencesParts'       => $emailPreferencesParts,
            'emailPreferencesWarranty'    => $emailPreferencesWarranty,
            'emailPreferencesMarketplace' => $emailPreferencesMarketplace,
            'tiers'          => $tiers,
        ]);
    }

    public function receiveOrder(Request $request)
    {
        $boat = $request->boat;

        if($boat == null) {
            $boat = [];
        }
        $this->validate($request, [
            'boat.*' => 'required|regex:/^([a-zA-Z0-9_\.\-\+])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$/',
        ]);
        $checkBoat = DB::table('email_preferences_admin')
                       ->select('email')
                       ->where(['type' => 'boat', ])
                       ->get()->toArray();
        $checkBoatNew = [];
        foreach ($checkBoat as $value) {
            $checkBoatNew[] = trim($value->email);
        }

        $boats = array_diff($boat, $checkBoatNew);
        $boatsRemove = array_diff($checkBoatNew, $boat);

        $boatValues = array_values($boats);
        $boatRemoveValues = array_values($boatsRemove);
        //Remove
        if ( !empty($boatRemoveValues)) {
            DB::table('email_preferences_admin')
              ->whereIn('email', $boatRemoveValues,)->where(['type' => 'boat'])->delete();
            $log = Auth::user()->name . " has deleted from Boat Email Address:<br><b>" . implode(', ',
                    $boatRemoveValues) . "</b>";
            \LogActivity::addToLog($log, $type = 'email-preferences');
        }
        //Add
        if ( !empty($boatValues)) {
            foreach ($boatValues as $value) {
                $boatView = [
                    'user_id'    => 0,
                    'type'       => 'boat',
                    'email'      => trim($value),
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s'),
                ];
                $boatSave = DB::table('email_preferences_admin')->insertGetId($boatView);
            }
            $log = Auth::user()->name . " has Updated Boat Email Address: <br><b>" . implode(', ',
                    $boatValues) . "</b>";
            \LogActivity::addToLog($log, $type = 'email-preferences');
        }

        //Parts
        $part = $request->part;
        if($part == null) {
            $part = [];
        }
        $this->validate($request, [
            'part.*' => 'required|regex:/^([a-zA-Z0-9_\.\-\+])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$/',
        ]);
        $checkParts = DB::table('email_preferences_admin')
                        ->select('email')
                        ->where(['type' => 'part',])
                        ->get()->toArray();
        $checkPartNew = [];
        foreach ($checkParts as $value) {
            $checkPartNew[] = trim($value->email);
        }

        $parts = array_diff($part, $checkPartNew);
        $partsRemove = array_diff($checkPartNew, $part);

        $partValues = array_values($parts);
        $partRemoveValues = array_values($partsRemove);
        //Remove
        if ( !empty($partRemoveValues)) {
            DB::table('email_preferences_admin')
              ->whereIn('email', $partRemoveValues)->where(['type' => 'part'])->delete();
            $log = Auth::user()->name . " has deleted from Part Email Address:<br><b>" . implode(', ',
                    $partRemoveValues) . "</b>";
            \LogActivity::addToLog($log, $type = 'email-preferences');
        }
        //Add
        if ( !empty($partValues)) {
            foreach ($partValues as $value) {
                $partView = [
                    'user_id'    => 0,
                    'type'       => 'part',
                    'email'      => trim($value),
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s'),
                ];
                $partSave = DB::table('email_preferences_admin')->insertGetId($partView);
            }
            $log = Auth::user()->name . " has Updated Part Email Address: <br><b>" . implode(', ',
                    $partValues) . "</b>";
            \LogActivity::addToLog($log, $type = 'email-preferences');
        }

        //Warranty
        $warranty = $request->warranty;
        if($warranty == null) {
            $warranty = [];
        }
        $this->validate($request, [
            'warranty.*' => 'required|regex:/^([a-zA-Z0-9_\.\-\+])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$/',
        ]);
        $checkWarranty = DB::table('email_preferences_admin')
                        ->select('email')
                        ->where(['type' => 'warranty',])
                        ->get()->toArray();
        $checkWarrantyNew = [];
        foreach ($checkWarranty as $value) {
            $checkWarrantyNew[] = trim($value->email);
        }

        $warranties = (array_diff($warranty, $checkWarrantyNew));
        $warrantyRemove = (array_diff($checkWarrantyNew, $warranty));

        $warrantiesValues = array_values($warranties);
        $warrantyRemoveValues = array_values($warrantyRemove);
        //Remove
        if ( !empty($warrantyRemoveValues)) {
            DB::table('email_preferences_admin')
              ->whereIn('email', $warrantyRemoveValues)->where(['type' => 'warranty'])->delete();
            $log = Auth::user()->name . " has deleted from Warranty Email Address:<br><b>" . implode(', ',
                    $warrantyRemoveValues) . "</b>";
            \LogActivity::addToLog($log, $type = 'email-preferences');
        }
        //Add
        if ( !empty($warrantiesValues)) {
            foreach ($warrantiesValues as $value) {
                $warrantyView = [
                    'user_id'    => 0,
                    'type'       => 'warranty',
                    'email'      => trim($value),
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s'),
                ];
                $warrantySave = DB::table('email_preferences_admin')->insertGetId($warrantyView);
            }
            $log = Auth::user()->name . " has Updated Warranty Email Address: <br><b>" . implode(', ',
                    $warrantiesValues) . "</b>";
            \LogActivity::addToLog($log, $type = 'email-preferences');
        }


        $marketplace = $request->marketplace;
        if($marketplace == null) {
            $marketplace = [];
        }
        $this->validate($request, [
            'marketplace.*' => 'required|regex:/^([a-zA-Z0-9_\.\-\+])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$/',
        ]);

        $checkMarketplace = DB::table('email_preferences_admin')
                           ->select('email')
                           ->where(['type' => 'marketplace', ])
                           ->get()->toArray();
        $checkMarketplaceNew = [];
        foreach ($checkMarketplace as $value) {
            $checkMarketplaceNew[] = trim($value->email);
        }
        $marketplaces = array_diff($marketplace, $checkMarketplaceNew);
        $marketplacesRemove = array_diff($checkMarketplaceNew, $marketplace);

        $marketplaceValues = array_values($marketplaces);
        $marketplaceRemoveValues = array_values($marketplacesRemove);
        //Remove
        if ( !empty($marketplaceRemoveValues)) {
            DB::table('email_preferences_admin')
              ->whereIn('email', $marketplaceRemoveValues)->where(['type' => 'marketplace'])->delete();
            $log = Auth::user()->name . " has deleted from marketplace Email Address:<br><b>" . implode(', ',
                    $marketplaceRemoveValues) . "</b>";
            \LogActivity::addToLog($log, $type = 'email-preferences');
        }
        //Add
        if ( !empty($marketplaceValues)) {
            foreach ($marketplaceValues as $value) {
                $marketplaceView = [
                    'user_id'    => 0,
                    'type'       => 'marketplace',
                    'email'      => trim($value),
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s'),
                ];
                $marketplaceSave = DB::table('email_preferences_admin')->insertGetId($marketplaceView);
            }
            $log = Auth::user()->name . " has Updated marketplace Email Address: <br><b>" . implode(', ',
                    $marketplaceValues) . "</b>";
            \LogActivity::addToLog($log, $type = 'email-preferences');
        }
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
}
