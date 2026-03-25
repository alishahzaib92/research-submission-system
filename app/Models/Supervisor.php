<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Supervisor extends Model
{
    use HasFactory;

    // Fillable fields for mass assignment
    protected $fillable = [
        'full_name',
        'affiliation',
        'email',
        'expertise',
        'publications'
    ];
}
