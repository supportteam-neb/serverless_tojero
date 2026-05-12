<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class Customer extends Model
{
    use HasApiTokens, HasRoles, HasFactory, Notifiable;

    protected $fillable = [
        'email',
        'firstname',
        'lastname',
        'company_owned',
        'companyname',
        'birthday',
        'alt_contact_type',
        'alt_firstname',
        'alt_lastname',
        'alt_birthday',
        'cust_type',
        'dealer',
        'country',
        'state',
        'city',
        'address1',
        'address2',
        'zip',
        'homephone',
        'cellphone',
        'companyphone',
        'price_from',
        'price_to',
        'est_purchase_date',
        'next_contact_date',
        'status',
        'boat_type',
        'kids',
        'animals',
        'holiday_location',
        'brand_name',
        'model_name',
        'size',
        'engine_preference',
        'colour',
        'use',
        'non_negotiable',
        'purchase_time',
        'current_boat',
        'previous_owned_boat',
        'boating_history',
        'demo',
        'prospect_status',
        'in_crm',
        'in_customer',
        'userornew',
        'passenger_number',
        'boat_location',
        'warranty_type',
        'water_type',
        'newbuyboat',
        'boatvalue',
        'nextapproachdate'
    ];
}
