<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Fileextension extends Model
{
    use HasFactory;

    protected $fillable = ['file_limit','file_no','type','extension'];
}
