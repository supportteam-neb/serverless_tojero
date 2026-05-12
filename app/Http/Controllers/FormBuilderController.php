<?php
namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\FormTextContent;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class FormBuilderController extends Controller
{

    function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:admin-dashboard', ['only' => ['listForms', 'editForm']]);
    }

    public function listForms()
    {
        $forms = FormTextContent::select('id', 'form_name')
                                ->where('form_name', '!=', 'receivedform')
                                ->where('form_name', '!=', 'crmform')
                                ->where('form_name', '!=', 'updatemodeloptions')
                                ->groupBy('form_name')
                                ->orderBy('form_name')
                                ->get();

        return view('forms.list', compact('forms'));
    }


    public function editForm($formName)
    {
        $formContents = FormTextContent::where('form_name', $formName)
                                       ->pluck('content', 'key')
                                       ->toArray();
        $boat_modules = DB::table('boat_modules')
                          ->select('id', 'name')
                          ->get();

        if ( !empty($formContents[ 'pdf_image' ])) {
            $organizationkey = Session::get('organization_key');
            $env = env('AWS_SERVER') . '/' . $organizationkey;
            $imagepath = $env . '/prospectivepdf/' . $formContents[ 'pdf_image' ];
            $pdfimageurl = Storage::disk('s3')->temporaryUrl(
                $imagepath, Carbon::now()->addMinutes(2)
            );
        } else {
            $pdfimageurl = "https://s3.ap-southeast-2.amazonaws.com/tigeboats.com.au/hullplan-pdf-img/2023-Tige-Boats-Z1-BradenCollum-10025.png";

        }

        // Controller
        $assignedProducts = DB::table('form_assigned_products')
                              ->where('form_name', $formName)
                              ->pluck('value', 'boat_module_id'); // [module_id => value]


        return view('forms.edit',
            compact('formContents', 'formName', 'boat_modules', 'assignedProducts', 'pdfimageurl'));
    }

    public function updateForm(Request $request, $formName)
    {
        $inputs = $request->input('fields', []);
        $updatedCount = 0;
        $userName = Auth::user()->name;

        foreach ($inputs as $id => $content) {
            $field = FormTextContent::find($id);
            if ($field && $field->is_editable) {
                $originalContent = $field->content;

                if ($originalContent !== $content) {
                    $field->content = $content;
                    $field->save();
                    $updatedCount++;

                    \LogActivity::addToLog("$userName updated field '{$field->key}' in form '$formName'", 'form');
                }
            }
        }

        if ($updatedCount > 0) {
            \LogActivity::addToLog("$userName updated $updatedCount field(s) in form '$formName'", 'form');
        } else {
            \LogActivity::addToLog("$userName attempted to update form '$formName' but made no changes", 'form');
        }

        return redirect()->back()->with('success', 'Form updated successfully.');
    }


    // Show form creation page (optional)
    public function create()
    {
        $forms = FormTextContent::select('form_name')
                                ->distinct()
                                ->pluck('form_name');

        return view('forms.create', compact('forms'));
    }

    // Handle form creation
    public function store(Request $request)
    {
        $validated = $request->validate([
            'new_form_name' => 'required|string|unique:form_text_contents,form_name',
            'creation_type' => 'required|in:blank,copy',
            'source_form'   => 'nullable|string'
        ]);

        $newFormName = $validated[ 'new_form_name' ];
        $type = $validated[ 'creation_type' ];
        $sourceForm = $validated[ 'source_form' ] ?? null;
        $userName = Auth::user()->name;

        DB::beginTransaction();

        try {
            if ($type === 'blank') {
                $defaults = FormTextContent::where('form_name', 'default')
                                           ->where('is_editable', 0)
                                           ->get();

                \LogActivity::addToLog("$userName started creating a blank form named '$newFormName'", 'form');
            } elseif ($type === 'copy' && $sourceForm) {
                $defaults = FormTextContent::where('form_name', $sourceForm)->get();

                \LogActivity::addToLog("$userName started copying form '$sourceForm' into new form '$newFormName'",
                    'form');
            } else {
                return back()->withErrors('Invalid form creation type or source form not provided.');
            }

            if ($defaults->isEmpty()) {
                \LogActivity::addToLog("Form creation failed by $userName: No fields found in template/source.",
                    'form');

                return back()->withErrors('No fields found to copy from the selected template.');
            }

            // Copy FormTextContent
            $insertData = $defaults->map(function ($field) use ($newFormName) {
                return [
                    'form_name'   => $newFormName,
                    'key'         => $field->key,
                    'content'     => $field->content,
                    'is_editable' => $field->is_editable,
                    'created_at'  => now(),
                    'updated_at'  => now()
                ];
            })->toArray();

            FormTextContent::insert($insertData);

            \LogActivity::addToLog("$userName inserted " . count($insertData) . " fields into form '$newFormName'",
                'form');

            // Check if sourceForm has any assigned products
            if ($type === 'copy' && $sourceForm) {
                $assignedProducts = DB::table('form_assigned_products')
                                      ->where('form_name', $sourceForm)
                                      ->get();

                if ($assignedProducts->isNotEmpty()) {
                    $assignedInsert = $assignedProducts->map(function ($row) use ($newFormName) {
                        return [
                            'form_name'      => $newFormName,
                            'boat_module_id' => $row->boat_module_id,
                            'value'          => $row->value,
                            'user_id'        => $row->user_id,
                            'created_at'     => now(),
                            'updated_at'     => now()
                        ];
                    })->toArray();

                    DB::table('form_assigned_products')->insert($assignedInsert);

                    \LogActivity::addToLog("$userName also copied " . count($assignedInsert) . " assigned products from '$sourceForm' to '$newFormName'",
                        'form');
                } else {
                    \LogActivity::addToLog("$userName copied form '$sourceForm' but no assigned products were found to copy.",
                        'form');
                }
            }

            DB::commit();

            \LogActivity::addToLog("$userName successfully created form '$newFormName'", 'form');

            return redirect()->route('form-builder.list')->with('success', "Form '$newFormName' created successfully.");
        } catch (\Exception $e) {
            DB::rollBack();

            \Log::error('Form creation error: ' . $e->getMessage());
            \LogActivity::addToLog("$userName encountered error creating form '$newFormName': " . $e->getMessage(),
                'form');

            return back()->withErrors('Error: ' . $e->getMessage());
        }
    }


    public function destroy($formName)
    {
        $userName = Auth::user()->name;

        if ($formName === 'default') {
            \LogActivity::addToLog("$userName attempted to delete the default form '$formName' — action denied.",
                'form');

            return back()->withErrors('Default form cannot be deleted.');
        }

        // Delete form fields
        $deletedFields = FormTextContent::where('form_name', $formName)->delete();

        // Optionally delete assigned products if they exist
        $deletedProducts = DB::table('form_assigned_products')
                             ->where('form_name', $formName)
                             ->delete();

        \LogActivity::addToLog("$userName deleted form '$formName' including $deletedFields fields and $deletedProducts assigned products.",
            'form');

        return back()->with('success', 'Form deleted successfully.');
    }


    public function renameForm(Request $request, $formName)
    {
        $request->validate([
            'new_form_name' => 'required|string|max:255|unique:form_text_contents,form_name',
        ]);

        $userName = Auth::user()->name;

        if ($formName === 'default') {
            \LogActivity::addToLog("$userName attempted to rename the default form — action denied.", 'form');

            return response()->json([
                'status'  => 'error',
                'message' => 'Default form cannot be renamed.',
            ]);
        }

        $newName = $request->input('new_form_name');

        $updatedRows = FormTextContent::where('form_name', $formName)
                                      ->update(['form_name' => $newName]);

        if ($updatedRows > 0) {
            // Update assigned products if any
            $productRows = DB::table('form_assigned_products')
                             ->where('form_name', $formName)
                             ->update(['form_name' => $newName]);

            \LogActivity::addToLog("$userName renamed form '$formName' to '$newName'. Updated $updatedRows field(s) and $productRows assigned product(s).",
                'form');
        } else {
            \LogActivity::addToLog("$userName attempted to rename form '$formName' to '$newName' but no records were updated.",
                'form');
        }

        return response()->json([
            'status'   => 'success',
            'message'  => 'Form renamed successfully.',
            'new_name' => $newName,
        ]);
    }


    public function saveRequired(Request $request)
    {
        $validated = $request->validate([
            'key'     => 'required|string',
            'content' => 'required|in:0,1',
        ]);

        $userName = Auth::user()->name;
        $key = $validated[ 'key' ];
        $isRequired = $validated[ 'content' ] == '1' ? 'required' : 'not required';
        $formName = $request->form_name;

        $field = FormTextContent::updateOrCreate(
            ['form_name' => $formName, 'key' => $key],
            ['content' => $validated[ 'content' ]]
        );

        \LogActivity::addToLog("$userName marked field '$key' in form '$formName' as $isRequired.", 'form');

        return response()->json(['status' => 'success']);
    }


    public function assignProducts(Request $request)
    {
        $data = $request->all();
        $products = $data[ 'products' ] ?? [];

        $rules = [
            'form_name' => 'required|exists:form_text_contents,form_name',
        ];

        // Add validation rules dynamically for selected checkboxes
        foreach ($products as $id => $product) {
            if (isset($product[ 'selected' ]) && $product[ 'selected' ]) {
                $rules[ "products.$id.value" ] = 'required|numeric|min:1';
            }
        }

        $messages = [
            'products.*.value.required' => 'Please enter a value for selected products.',
            'products.*.value.numeric'  => 'Value must be a number.',
            'products.*.value.min'      => 'Value must be at least 1.',
        ];

        $validator = Validator::make($data, $rules, $messages);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $userName = Auth::user()->name;
        $formName = $data[ 'form_name' ];

        // Delete old entries to avoid duplicates
        $deletedCount = DB::table('form_assigned_products')
                          ->where('form_name', $formName)
                          ->delete();

        // Save new data
        $assignedCount = 0;
        foreach ($products as $moduleId => $product) {
            if (isset($product[ 'selected' ]) && $product[ 'selected' ]) {
                DB::table('form_assigned_products')->insert([
                    'form_name'      => $formName,
                    'boat_module_id' => $moduleId,
                    'value'          => $product[ 'value' ],
                    'user_id'        => auth()->id(),
                    'created_at'     => now(),
                    'updated_at'     => now(),
                ]);
                $assignedCount++;
            }
        }

        \LogActivity::addToLog("$userName assigned $assignedCount product(s) to form '$formName'. Replaced $deletedCount old entries.",
            'form');

        return response()->json(['message' => 'Products assigned successfully']);
    }


}


?>
