<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tier extends Model
{

    use HasFactory;

    protected $fillable = [
        'tier_name',
        'max_dealers',
        'max_crm',
        'max_leads',
        'max_customer',
        'xero_integration',
        'warranty_management',
        'parts_management',
        'home_dashboard',
        'multiple_currency',
        'created_by',
        'delete_status',
    ];
}
