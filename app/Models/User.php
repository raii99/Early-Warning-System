<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'program_studi',
        'nim',
        'nidn',
        'ipk',
        'total_sks',
        'semester'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    // Tambahkan method-method helper ini:
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isDosen()
    {
        return $this->role === 'dosen';
    }

    public function isMahasiswa()
    {
        return $this->role === 'mahasiswa';
    }

    // Relasi dengan grades (untuk mahasiswa)
    public function grades()
    {
        return $this->hasMany(Grade::class, 'student_id');
    }

    // Relasi dengan courses (untuk dosen) - optional
    public function courses()
    {
        return $this->hasMany(Course::class, 'lecturer_id');
    }

    public function earlyWarnings()
{
    return $this->hasMany(EarlyWarning::class, 'student_id');
}
}