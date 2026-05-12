<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrganizationSetting extends Model
{
    protected $fillable = [
        'organization_key',
        'logo',
        'header_background_color',
        'crm',
        'customer',
        'part',
        'warranty',
        'marketplace',
        'billing',
        'svccomm',
        'dealers',
        'documents',
        'news',
        'headerfontcolor',
        'searchplaceholder',
    ];

}

