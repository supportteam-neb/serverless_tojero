<?php

namespace Modules\BoatModule\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class BoatYears extends Model
{
    use HasFactory;

    protected $fillable = ['boat_id','year'];

    protected static function newFactory()
    {
        return \Modules\BoatModule\Database\factories\BoatYearsFactory::new();
    }
}
