<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FormTextContent extends Model
{
    use HasFactory;

    protected $fillable = ['form_name', 'key', 'content', 'is_editable'];
}
