<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AgreementForm extends Model
{
    protected $fillable = [
        'title',
        'description',
        'html_content',
        'created_by',
    ];

    /**
     * Existing: Agreement ↔ Boat Orders
     */
    public function boatOrders()
    {
        return $this->belongsToMany(
            BoatOrder::class,
            'boat_order_agreement',
            'agreement_form_id',
            'order_id'
        )->withPivot(
            'branding_id',
            'user_type',
            'user_id',
            'assigned_by',
            'assigned_at'
        )->withTimestamps();
    }

    /**
     * ✅ NEW: Agreement Form ↔ Fields
     */
    public function fields()
    {
        return $this->belongsToMany(
            \App\Models\Field::class,
            'agreement_form_field',
            'agreement_form_id',
            'field_id'
        )->withTimestamps();
    }

}
