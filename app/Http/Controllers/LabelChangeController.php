<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LabelChangeController extends Controller
{


    public function __construct()
    {
        $this->middleware('permission:admin-dashboard', ['only' => ['index','update']]);

    }
    public function index()
    {
        $labels = config('labels');

        // 🛡️ Ensure $labels is always an array
        if ( !is_array($labels)) {
            $labels = [];
        }

        foreach ($labels as $key => $value) {
            if (is_array($value)) {
                $labels[ $key ] = json_encode($value);
            }
        }

        return view('labelchange.index', compact('labels'));
    }

    public function update(Request $request)
    {
        $existing = config('labels');

        // 🛡️ Ensure $existing is always an array
        if ( !is_array($existing)) {
            $existing = [];
        }

        // Get edited labels (existing ones)
        $data = $request->except(['_token', 'new_key', 'new_value', 'deleted_keys']);

        $normalized = [];
        foreach ($data as $key => $value) {
            $cleanKey = str_replace(' ', '_', strtolower(trim($key)));
            $normalized[ $cleanKey ] = is_array($value) ? json_encode($value) : trim($value);
        }

        // Add new labels
        $newKeys = $request->input('new_key', []);
        $newValues = $request->input('new_value', []);
        foreach ($newKeys as $i => $key) {
            $key = str_replace(' ', '_', strtolower(trim($key)));
            $val = $newValues[ $i ] ?? '';
            if ($key && $val) {
                $normalized[ $key ] = trim($val);
            }
        }

        // Remove deleted keys
        $deleted = $request->input('deleted_keys', []);

        if ($deleted) {
            $deleted = json_decode($deleted, true);

            foreach ($deleted as $delKey) {
                unset($existing[ $delKey ]);
            }
        }
        // Merge new + existing (overwrite existing)
        $final = array_merge($existing, $normalized);

        // Ensure all are strings
        foreach ($final as $key => $value) {
            if (is_array($value)) {
                $final[ $key ] = json_encode($value);
            }
        }

        // Save to config
        $filePath = config_path('labels.php');
        $content = "<?php\nreturn " . var_export($final, true) . ";\n";
        file_put_contents($filePath, $content);

        // ✅ Safe reload of just the 'labels' config
        $configData = include $filePath;
        config(['labels' => $configData]);
        return redirect()->route('labels.index')
            ->with('success', 'Labels saved successfully!');

    }
}
