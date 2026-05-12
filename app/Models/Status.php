<?php

// app/Models/Status.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Status extends Model
{
    protected $fillable = [
        'type',
        'code',
        'label',
        'color_code',
        'is_active',
        'sort_order'
    ];
}
