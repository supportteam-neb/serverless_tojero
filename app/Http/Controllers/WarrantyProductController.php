<?php

namespace App\Http\Controllers;

use Modules\BoatModule\Entities\BoatModule;
use App\Models\WarrantyProductMap;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WarrantyProductController extends Controller
{
    public function index()
    {
        $maps = WarrantyProductMap::with(['boat', 'parentBoat'])->orderBy('id', 'desc')->get();
        $boats = BoatModule::orderBy('name')->get();

        return view('warrantyproducts.productmap.index', compact('maps', 'boats'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'parent_boat_id' => 'required|exists:boat_modules,id',
            'boat_id' => 'required|exists:boat_modules,id',
            'product' => 'required|string',
        ]);

        $map = WarrantyProductMap::create([
            'parent_boat_id' => $request->parent_boat_id,
            'boat_id' => $request->boat_id,
            'product' => $request->product,
        ]);

        // 🔥 Log Activity
        $name = Auth::user()->name;
        $log = $name . " added new <b>Product Mapping ID: " . $map->id . '</b><br>'
            . " Parent Boat: " . $map->parentBoat->name
            . " | Product Boat: " . $map->boat->name;
        \OrderLogActivity::OrderaddToLog($log, 'warrantymap', $map->id);

        return redirect()->route('warrantyproducts.index')->with('success', 'Product mapping created successfully.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'parent_boat_id' => 'required|exists:boat_modules,id',
            'boat_id' => 'required|exists:boat_modules,id',
            'product' => 'required|string',
        ]);

        $map = WarrantyProductMap::findOrFail($id);
        $map->update([
            'parent_boat_id' => $request->parent_boat_id,
            'boat_id' => $request->boat_id,
            'product' => $request->product,
        ]);

        // 🔥 Log Activity
        $name = Auth::user()->name;
        $log = $name . " updated <b>Product Mapping ID: " . $map->id . '</b><br>'
            . " Parent Boat: " . $map->parentBoat->name
            . " | Product Boat: " . $map->boat->name;
        \OrderLogActivity::OrderaddToLog($log, 'warrantymap', $map->id);

        return redirect()->route('warrantyproducts.index')->with('success', 'Product mapping updated successfully.');
    }

    public function destroy($id)
    {
        $map = WarrantyProductMap::findOrFail($id);
        $map->delete();

        // 🔥 Log Activity
        $name = Auth::user()->name;
        $log = $name . " deleted <b>Product Mapping ID: " . $id . '</b>';
        \OrderLogActivity::OrderaddToLog($log, 'warrantymap', $id);

        return redirect()->route('warrantyproducts.index')->with('success', 'Product mapping deleted successfully.');
    }
}
