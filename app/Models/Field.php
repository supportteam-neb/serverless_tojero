<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Field extends Model
{
    protected $fillable = [
        'label',
        'created_by',
    ];

    /**
     * ✅ Field ↔ Agreement Forms
     */
    public function agreementForms()
    {
        return $this->belongsToMany(
            \App\Models\AgreementForm::class,
            'agreement_form_field',
            'field_id',
            'agreement_form_id'
        )->withTimestamps();
    }
}
