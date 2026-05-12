<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class dc_invoice_preferences extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'type',
        'preferences',
        'share_dc',
    ];
}
