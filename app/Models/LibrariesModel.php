<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class LibrariesModel extends Model
{
    use HasApiTokens, HasRoles, HasFactory, Notifiable;

    protected $fillable = ['name'];
}
