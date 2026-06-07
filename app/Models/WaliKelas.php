<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WaliKelas extends Model {
    protected $table = 'wali_kelas';
    protected $fillable = ['user_id', 'nama', 'nip', 'kelas_diampu'];

    public function user() {
        return $this->belongsTo(User::class);
    }
}
