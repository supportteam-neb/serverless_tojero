<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\OrganizationSetting;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class HeaderSettingsController extends Controller
{

    public function edit()
    {
        $organizationkey = Session::get('organization_key');
        $settings = OrganizationSetting::firstOrNew(['organization_key' => $organizationkey]);


        return view('brandings.header', compact('settings'));
    }


    public function update(Request $request)
    {
        $organizationkey = Session::get('organization_key');

        $settings = OrganizationSetting::firstOrNew(['organization_key' => $organizationkey]);
        $original = $settings->exists ? $settings->getOriginal() : []; // old values if record exists

        $request->validate([
            'header_background_color' => 'required|string',
            'cropped_logo'            => 'nullable|string',
        ]);

        // ✅ Handle logo upload
        if ($request->filled('cropped_logo')) {
            $image = str_replace('data:image/png;base64,', '', $request->cropped_logo);
            $image = str_replace(' ', '+', $image);
            $imageName = 'org/' . $organizationkey . '/branding/logo_' . Str::random(10) . '.png';

            Storage::disk('public')->put($imageName, base64_decode($image));

            $settings->logo = $imageName;
        }

        // ✅ Update fields
        $settings->header_background_color = $request->header_background_color;
        $settings->headerfontcolor = $request->headerfontcolor;
        $settings->searchplaceholder = $request->input('searchplaceholder', 'Search HIN/BO/PO/WC IDs');
        $settings->crm = $request->input('crm', 'CRM');
        $settings->customer = $request->input('customer', 'Customers');
        $settings->part = $request->input('part', 'Part');
        $settings->warranty = $request->input('warranty', 'Warranty');
        $settings->marketplace = $request->input('marketplace', 'Marketplace');
        $settings->billing = $request->input('billing', 'Billing');
        $settings->svccomm = $request->input('svccomm', 'SvcComm');
        $settings->dealers = $request->input('dealers', 'Dealers');
        $settings->documents = $request->input('documents', 'Documents');
        $settings->news = $request->input('news', 'News');

        $settings->save();

        // ✅ Log changes
        $changes = $settings->getChanges(); // only modified fields
        $logDetails = [];

        foreach ($changes as $field => $newValue) {
            $oldValue = $original[$field] ?? '(empty)';
            if ($oldValue != $newValue) {
                $logDetails[] = ucfirst($field) . " changed from <b>{$oldValue}</b> to <b>{$newValue}</b>";
            }
        }

        if (!empty($logDetails)) {
            $logMessage = Auth::user()->name
                . " updated Organization Settings for Org <b>{$organizationkey}</b> (ID: {$settings->id}): "
                . implode(', ', $logDetails);

            \LogActivity::addToLog($logMessage, 'organization_settings');
        }

        return back()->with('success', 'Header branding updated successfully.');
    }


}

