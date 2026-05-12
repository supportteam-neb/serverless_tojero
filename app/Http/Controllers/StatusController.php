<?php

namespace App\Http\Controllers;

use App\Models\Status;
use Illuminate\Http\Request;

class StatusController extends Controller
{

    public function __construct()
    {
        $this->middleware('permission:admin-dashboard', [
            'only' => ['index', 'create', 'store', 'edit', 'update', 'destroy']
        ]);
    }
    public function index()
    {
        $statuses = Status::orderBy('id', 'desc')->get();
        return view('statuses.index', compact('statuses'));
    }

    public function create()
    {
        return view('statuses.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'type'       => 'required',
            'label'      => 'required',
            'color_code' => 'nullable|string',
        ]);

        Status::create([
            'type'       => $request->type,
            'label'      => $request->label,
            'color_code' => $request->color_code,
            'is_active'  => 1,
        ]);

        if ($request->redirect === 'on') {
            return redirect()->route('statuses.index')
                             ->with('success', 'Status created successfully');
        }

        return back()->with('success', 'Status created successfully');
    }

    public function show(Status $status)
    {
        return view('statuses.show', compact('status'));
    }

    public function edit(Status $status)
    {
        return view('statuses.edit', compact('status'));
    }

    public function update(Request $request, Status $status)
    {
        $request->validate([
            'label'      => 'required',
            'is_active'  => 'required',
            'color_code' => 'nullable|string',
        ]);

        $status->update([
            'label'      => $request->label,
            'color_code' => $request->color_code,
            'is_active'  => $request->is_active,
        ]);

        if ($request->redirect === 'on') {
            return redirect()->route('statuses.index')
                             ->with('success', 'Status updated successfully');
        }

        return back()->with('success', 'Status updated successfully');
    }

    public function destroy(Status $status)
    {
        $status->delete();

        return redirect()->route('statuses.index')
                         ->with('success', 'Status deleted successfully');
    }
}
