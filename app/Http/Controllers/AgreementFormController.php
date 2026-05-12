<?php

namespace App\Http\Controllers;

use App\Models\AgreementForm;
use App\Models\Field;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;


class AgreementFormController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:admin-dashboard', [
            'only' => ['create', 'edit', 'update', 'index']
        ]);
    }

    /**
     * List Agreement Forms
     */
    public function index()
    {
        $forms = AgreementForm::latest()->get();
        return view('agreement_forms.index', compact('forms'));
    }

    /**
     * Create Form
     */
    public function create()
    {

        $fields = Field::orderBy('label')->get();

        return view('agreement_forms.create', compact('fields'));

    }

    /**
     * Store Form
     */
    public function store(Request $request)
    {
        $request->validate([
            'title'        => 'required|string|max:255',
            'html_content' => 'required|string',
        ]);

        $agreement = AgreementForm::create([
            'title'        => $request->title,
            'description'  => $request->description,
            'html_content' => $request->html_content,
            'created_by'   => Auth::id(),
        ]);

        // ✅ Log activity
        $name = Auth::user()->name ?? 'System';
        $log  = $name . " added new Agreement Form <b>"
            . e($agreement->title)
            . "</b> (ID: <b>{$agreement->id}</b>)";

        \LogActivity::addToLog($log, 'agreement_form');

        // ✅ Redirect to EDIT page of newly created form
        return redirect()
            ->route('agreement_forms.edit', $agreement->id)
            ->with(
                'success',
                'Agreement form created successfully. Form ID: ' . $agreement->id
            );
    }


    /**
     * Show Form
     */
    public function show(AgreementForm $agreementForm)
    {
        return view('agreement_forms.show', compact('agreementForm'));
    }

    /**
     * EDIT FORM + LOAD FIELDS
     */
    public function edit($id)
    {
        $agreementForm = AgreementForm::findOrFail($id);

        $fields = Field::orderBy('label')->get();

        $assignedFields = DB::table('agreement_form_field')
                            ->where('agreement_form_id', $id)
                            ->pluck('field_id')
                            ->toArray();

        // 🔥 Only assigned fields for placeholders
        $placeholderFields = Field::whereIn('id', $assignedFields)
                                  ->orderBy('label')
                                  ->get();

        return view('agreement_forms.edit', compact(
            'agreementForm',
            'fields',
            'assignedFields',
            'placeholderFields'
        ));
    }


    /**
     * Update Form
     */
    public function update(Request $request, AgreementForm $agreementForm)
    {
        $request->validate([
            'title'        => 'required|string|max:255',
            'html_content' => 'required|string',
        ]);

        $oldTitle = $agreementForm->title;

        $agreementForm->update([
            'title'        => $request->title,
            'description'  => $request->description,
            'html_content' => $request->html_content,
        ]);

        // ✅ Log activity
        $name = Auth::user()->name ?? 'System';
        $log  = $name . " updated Agreement Form <b>"
            . e($oldTitle) . "</b> to <b>"
            . e($agreementForm->title) . "</b>";

        \LogActivity::addToLog($log, 'agreement_form');

        return redirect()
            ->route('agreement_forms.index')
            ->with('success', 'Agreement form updated successfully.');
    }

    /**
     * SOFT DELETE
     */
    public function destroy(AgreementForm $agreementForm)
    {
        $title = $agreementForm->title;

        $agreementForm->is_deleted = 1;
        $agreementForm->save();

        // ✅ Log activity
        $name = Auth::user()->name ?? 'System';
        $log  = $name . " deleted Agreement Form <b>" . e($title) . "</b>";
        \LogActivity::addToLog($log, 'agreement_form');

        return redirect()
            ->route('agreement_forms.index')
            ->with('success', 'Agreement form deleted successfully.');
    }

    /**
     * RESTORE FORM
     */
    public function restore($id)
    {
        $agreementForm = AgreementForm::findOrFail($id);

        $agreementForm->is_deleted = 0;
        $agreementForm->save();

        // ✅ Log activity
        $name = Auth::user()->name ?? 'System';
        $log  = $name . " restored Agreement Form <b>"
            . e($agreementForm->title) . "</b>";

        \LogActivity::addToLog($log, 'agreement_form');

        return redirect()
            ->route('agreement_forms.index')
            ->with('success', 'Agreement form restored successfully.');
    }

    /**
     * 🔁 TOGGLE FIELD ASSIGNMENT (AJAX)
     */
    public function toggleField(Request $request, AgreementForm $agreementForm)
    {
        $request->validate([
            'field_id' => 'required|exists:fields,id',
        ]);

        $fieldId = $request->field_id;

        if ($agreementForm->fields()->where('field_id', $fieldId)->exists()) {
            $agreementForm->fields()->detach($fieldId);
            $action = 'unassigned';
        } else {
            $agreementForm->fields()->attach($fieldId);
            $action = 'assigned';
        }

        $name = Auth::user()->name ?? 'System';
        $log  = $name . " {$action} Field ID <b>{$fieldId}</b> for Agreement Form <b>"
            . e($agreementForm->title) . "</b>";

        \LogActivity::addToLog($log, 'agreement_form');

        return response()->json([
            'status' => 'success',
            'action' => $action
        ]);
    }

    public function bulkAssignFields(Request $request, AgreementForm $agreementForm)
    {
        $request->validate([
            'fields'   => 'array',
            'fields.*' => 'exists:fields,id',
        ]);

        $fieldIds = $request->fields ?? [];

        // Sync fields (assign + unassign in one call)
        $agreementForm->fields()->sync($fieldIds);

        // 🔹 Log activity
        $name = Auth::user()->name ?? 'System';
        $log  = $name . " updated fields for Agreement Form <b>"
            . e($agreementForm->title) . "</b>";

        \LogActivity::addToLog($log, 'agreement_form');

        return response()->json([
            'status' => 'success',
            'assigned_count' => count($fieldIds),
        ]);
    }

    public function getAssignedFields($id)
    {
        return Field::whereHas('agreementForms', function ($q) use ($id) {
            $q->where('agreement_form_id', $id);
        })->select('id', 'label')->get();
    }
}
