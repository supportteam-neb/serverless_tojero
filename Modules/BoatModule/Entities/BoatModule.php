<?php

namespace Modules\BoatModule\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\Permission\Traits\HasRoles;

class BoatModule extends Model
{
    use HasFactory , HasRoles;

    protected $fillable = ['name','boat_logo','fullcompany','phone','company','address','abn','account_name','bank','swift_code','bsb','account','beneficiary','account_name_aud','bank_aud','account_aud','beneficiary_aud','bank_address','bank_aba_routing','email_address','xero_id','bankaccount_id','bankaccountaud_id','warranty_mapping'];

    protected static function newFactory()
    {
        return \Modules\BoatModule\Database\factories\BoatModuleFactory::new();
    }

    protected $casts = [
        'warranty_mapping' => 'array', // Laravel will automatically decode JSON into array
    ];
}
