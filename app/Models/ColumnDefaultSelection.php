<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ColumnDefaultSelection extends Model
{
    protected $table = 'columns_default_selections';

    protected $fillable = [
        'type',
        'selected_columns',
    ];

    protected $casts = [
        'selected_columns' => 'array',
    ];
}

