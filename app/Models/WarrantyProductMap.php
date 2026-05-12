<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Modules\BoatModule\Entities\BoatModule;

class WarrantyProductMap extends Model
{
    use HasFactory;

    protected $table = 'warranty_product_map';

    protected $fillable = [
        'boat_id',
        'parent_boat_id', // ✅ Add this
        'product',
    ];

    // Relationship to the mapped boat
    public function boat()
    {
        return $this->belongsTo(BoatModule::class, 'boat_id');
    }

    // ✅ Relationship to the parent boat
    public function parentBoat()
    {
        return $this->belongsTo(BoatModule::class, 'parent_boat_id');
    }
}
