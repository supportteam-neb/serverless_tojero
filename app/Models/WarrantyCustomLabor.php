<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WarrantyCustomLabor extends Model
{
    protected $table = 'warranty_custom_labor';

    protected $fillable = [
        'warranty_id',
        'created_by',
        'user_id',
        'labor_name',
        'comments',
        'laborhours',
        'hourrate',
        'total'
    ];
}
