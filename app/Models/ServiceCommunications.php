<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServiceCommunications extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'level', 'communication', 'safety_recall', 'recall_issued_by','recall_date','coverage_type','must_be_corrected','description','mfg'];
}
