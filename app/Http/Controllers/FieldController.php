<?php

namespace App\Http\Controllers;

use App\Models\Field;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FieldController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:admin-dashboard', [
            'only' => ['index', 'create', 'store', 'edit', 'update', 'destroy']
        ]);
    }

    /**
     * Display a listing of the fields.
     */
    public function index()
    {
        $fields = Field::orderBy('id', 'desc')->get();
        return view('fields.index', compact('fields'));
    }

    /**
     * Show the form for creating a new field.
     */
    public function create()
    {
        return view('fields.create');
    }

    /**
     * Store a newly created field.
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'label' => 'required|string|max:255|unique:fields,label',
        ]);

        // ✅ Normalize label
        $label = ucwords(strtolower(trim($request->label)));

        $field = Field::create([
            'label'      => $label,
            'created_by' => Auth::id(),
        ]);

        // 🔹 Log activity
        $name = Auth::user()->name;
        $log  = $name . " added new Field <b>" . $label . "</b>";
        \LogActivity::addToLog($log, $type = 'field');

        if ($request->redirect === 'on') {
            return redirect()
                ->route('fields.index')
                ->with('success', 'Field created successfully.');
        }

        return back()->with('success', 'Field created successfully.');
    }

    /**
     * Show the form for editing the field.
     */
    public function edit($id)
    {
        $field = Field::findOrFail($id);
        return view('fields.edit', compact('field'));
    }

    /**
     * Update the field.
     */
    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'label' => 'required|string|max:255|unique:fields,label,' . $id,
        ]);

        $field = Field::findOrFail($id);
        $oldLabel = $field->label;

        // ✅ Normalize label
        $label = ucwords(strtolower(trim($request->label)));

        $field->update([
            'label' => $label,
        ]);

        // 🔹 Log activity
        $name = Auth::user()->name;
        $log  = $name . " Updated Field From <b>" . $oldLabel . "</b> to <b>" . $label . "</b>";
        \LogActivity::addToLog($log, $type = 'field');

        if ($request->redirect === 'on') {
            return redirect()
                ->route('fields.index')
                ->with('success', 'Field updated successfully.');
        }

        return back()->with('success', 'Field updated successfully.');
    }

    /**
     * Remove the field.
     */
    public function destroy($id)
    {
        $field = Field::findOrFail($id);

        // 🔹 Log activity
        $name = Auth::user()->name;
        $log  = $name . " Deleted Field <b>" . $field->label . "</b>";
        \LogActivity::addToLog($log, $type = 'field');

        $field->delete();

        return redirect()
            ->route('fields.index')
            ->with('success', 'Field deleted successfully.');
    }
}
