<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lead extends Model
{
    use HasFactory;

    protected $fillable = [
        'first_name',
        'last_name',
        'company_name',
        'email',
        'password',
        'address1',
        'address2',
        'city',
        'state',
        'zip',
        'country',
        'phone',
        'mobile',
        'dob',
        'status'
    ];
}
