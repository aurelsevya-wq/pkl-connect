<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dudi extends Model {
    protected $table = 'dudis';
    protected $fillable = [
        'nama_perusahaan',
        'alamat',
        'deskripsi',
        'kuota',
        'foto_perusahaan',
        'guru_pembimbing_dudi',
        'guru_pembimbing_sekolah',
        'status'
    ];

    public function bookings() {
        return $this->hasMany(Booking::class);
    }
}
