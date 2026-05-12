<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class Bankaccounts extends Model
{
    use HasApiTokens, HasRoles, HasFactory, Notifiable;

    protected $fillable = ['account_number','account_name_alias','account_name','currency','bank_name','account_name_usd','bank','swift_code','bsb','account','beneficiary','bank_address','account_name_aud','bank_aud','account_aud','beneficiary_aud','bank_aba_routing'];
}
