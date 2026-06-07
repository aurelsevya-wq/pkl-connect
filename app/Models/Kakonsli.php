<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kakonsli extends Model {
    protected $table = 'kakonslis';
    protected $fillable = ['user_id', 'nama', 'nip', 'jabatan'];

    public function user() {
        return $this->belongsTo(User::class);
    }
}
