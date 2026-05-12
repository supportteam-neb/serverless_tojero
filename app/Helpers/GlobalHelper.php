<?php


use App\Models\OrganizationSetting;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

if ( !function_exists('getProductName')) {
    function getProductName()
    {
        $organizationKey = Session::get('organization_key');

        if ($organizationKey) {
            $organization = DB::connection('master')
                              ->table('organizations')
                              ->where('organization_key', $organizationKey)
                              ->first();

            return $organization->product ?? 'Product';
        }

        return 'Product';
    }

}
if ( !function_exists('getPartName')) {
    function getPartName()
    {
        $organizationKey = Session::get('organization_key');

        if ($organizationKey) {
            $orgsettings = OrganizationSetting::firstOrNew(['organization_key' => $organizationKey]);

            return $orgsettings->part ?? 'Part';
        }

        return 'Part';
    }
}

?>
