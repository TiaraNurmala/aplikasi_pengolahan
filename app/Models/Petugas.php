<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Petugas extends Authenticatable
{
    protected $table = 'petugas';
    protected $primaryKey = 'id_petugas';

    protected $fillable = [
        'nama_petugas',
        'username',
        'password',
        'role'
    ];

    protected $hidden = [
        'password'
    ];

    // Relasi ke SKKP
    public function skkp()
    {
        return $this->hasMany(Skkp::class, 'id_petugas');
    }
}