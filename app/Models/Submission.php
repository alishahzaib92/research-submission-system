<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Submission extends Model
{
    use HasFactory;

    // Fillable fields for mass assignment
    protected $fillable = [
        'student_id',
        'supervisor_id',
        'title',
        'abstract',
        'keywords',
        'file_path',
        'status',
        'comments',
    ];

    // Relation: each submission belongs to one student
    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    // Relation: each submission belongs to one supervisor
    public function supervisor()
    {
        return $this->belongsTo(User::class, 'supervisor_id');
    }
}
