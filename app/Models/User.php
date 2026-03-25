<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    // Fields allowed for mass assignment
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'department', 
        'program',
        'affiliation',
        'expertise',
        'publications',
        'supervisor_id',
    ];

    // Hidden fields for security
    protected $hidden = [
        'password',
        'remember_token',
    ];

    // Attribute casting
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Relation: supervisor → many students
    public function students()
    {
        return $this->hasMany(User::class, 'supervisor_id')
                    ->where('role', 'student');
    }

    // Relation: student → one supervisor
    public function supervisor()
    {
        return $this->belongsTo(User::class, 'supervisor_id')
                    ->where('role', 'supervisor');
    }
}
