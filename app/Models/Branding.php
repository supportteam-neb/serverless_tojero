<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Branding extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'branding_logo',
        'fullcompany',
        'phone',
        'email_address',
        'company',
        'address',
        'abn',
        'abn_label',
        'bankaccount_id',
        'bankaccountaud_id',
        'footer_text',
        'clone_type',
    ];
}
