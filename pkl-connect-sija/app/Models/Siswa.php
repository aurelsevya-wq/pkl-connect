<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Siswa extends Model {
    protected $fillable = ['user_id', 'nama', 'nis', 'kelas', 'jurusan', 'jenis_kelamin', 'status_pkl'];

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function bookings() {
        return $this->hasMany(Booking::class);
    }

    // Mengambil semua booking milik siswa yang diurutkan dari yang terbaru
    public function latestBooking() {
        return $this->hasOne(Booking::class)->latest();
    }
}