<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable {
    use Notifiable;

    protected $fillable = ['username', 'password', 'role'];
    protected $hidden = ['password', 'remember_token'];

    // Relasi ke Siswa
    public function siswa() {
        return $this->hasOne(Siswa::class, 'user_id');
    }

    // Relasi ke WaliKelas
    public function waliKelas() {
        return $this->hasOne(WaliKelas::class, 'user_id');
    }

    // Relasi ke Kakonsli
    public function kakonsli() {
        return $this->hasOne(Kakonsli::class, 'user_id');
    }

    public function isAdmin() {
        return $this->role === 'admin';
    }
}