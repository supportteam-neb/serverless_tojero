<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;
use Carbon\Carbon;

class User extends Authenticatable
{

    use HasApiTokens, HasRoles, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var string[]
     */
    protected $fillable = [
        'name',
        'business_name',
        'business_licence',
        'first_name',
        'last_name',
        'dob',
        'email',
        'password',
        'address',
        'zip',
        'phone',
        'boats',
        'city',
        'state',
        'country',
        'role',
        'receive_email_notification',
        'tigeboat_percentage',
        'supraboat_percentage',
        'moombaboat_percentage',
        'atxboat_percentage',
        'barlettaboat_percentage',
        'boat',
        'libraries',
        'parts',
        'news',
        'warranty',
        'tige_percentage',
        'supra_percentage',
        'moomba_percentage',
        'atx_percentage',
        'barletta_percentage',
        'indmar_percentage',
        'boatmate_percentage',
        'tige_partretailpercentage',
        'supra_partretailpercentage',
        'moomba_partretailpercentage',
        'atx_partretailpercentage',
        'barletta_partretailpercentage',
        'indmar_partretailpercentage',
        'boatmate_partretailpercentage',
        'tige_hourrate',
        'supra_hourrate',
        'moomba_hourrate',
        'atx_hourrate',
        'barletta_hourrate',
        'tige_warrantypartpercentage',
        'supra_warrantypartpercentage',
        'moomba_warrantypartpercentage',
        'atx_warrantypartpercentage',
        'barletta_warrantypartpercentage',
        'parent_company',
        'delete_status',
        'tigeretail_percentage',
        'supraretail_percentage',
        'moombaretail_percentage',
        'atxretail_percentage',
        'barlettaretail_percentage',
        'floor_finance',
        'lattitude',
        'longitude',
        'tigeboatbase_percentage',
        'supraboatbase_percentage',
        'moombaboatbase_percentage',
        'atxboatbase_percentage',
        'barlettaboatbase_percentage',
        'tigeretailbase_percentage',
        'supraretailbase_percentage',
        'moombaretailbase_percentage',
        'atxretailbase_percentage',
        'barlettaretailbase_percentage',
        'tigeboatengine_percentage',
        'supraboatengine_percentage',
        'moombaboatengine_percentage',
        'atxboatengine_percentage',
        'barlettaboatengine_percentage',
        'tigeretailengine_percentage',
        'supraretailengine_percentage',
        'moombaretailengine_percentage',
        'atxretailengine_percentage',
        'barlettaretailengine_percentage',
        'ride_australia',
        'ride_apac',
        'wake_apac',
        'product_base_percentage',
        'product_base_retail_percentage',
        'product_engine_percentage',
        'product_engine_retail_percentage',
        'product_percentage',
        'product_retail_percentage',
        'part_dealer_percentage',
        'part_retail_percentage',
        'warranty_part_percentage',
        'hourly_rate',
        'form_name',
        'timezone',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'product_base_percentage' => 'array',
        'product_base_retail_percentage' => 'array',
        'product_engine_percentage' => 'array',
        'product_engine_retail_percentage' => 'array',
        'product_percentage' => 'array',
        'product_retail_percentage' => 'array',
        'part_dealer_percentage' => 'array',
        'part_retail_percentage' => 'array',
        'warranty_part_percentage' => 'array',
        'hourly_rate' => 'array',
    ];

    public function getCreatedAtAttribute($value)
    {
        $tz = auth()->user()->timezone ?? config('app.timezone');
        return Carbon::parse($value, 'UTC')->setTimezone($tz);
    }

    public function getUpdatedAtAttribute($value)
    {
        $tz = auth()->user()->timezone ?? config('app.timezone');
        return Carbon::parse($value, 'UTC')->setTimezone($tz);
    }

}
