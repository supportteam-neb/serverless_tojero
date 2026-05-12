<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Organization extends Model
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
        'organization_key',
        'organization_logo',
        'city',
        'state',
        'zip',
        'country',
        'phone',
        'mobile',
        'dob',
        'status',
        'tier_id',
        'created_by',
        'delete_status',
        'product',
        'hin',
    ];

    public function tier()
    {
        return $this->belongsTo(Tier::class);
    }
}
