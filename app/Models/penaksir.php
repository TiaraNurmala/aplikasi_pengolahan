<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penaksir extends Model
{
    protected $table = 'penaksir';

    protected $primaryKey = 'id_penaksir';

    protected $fillable = [
        'nama_penaksir',
        'tanggal_penaksir'
    ];

    // Relasi ke SKKP (1 penaksir punya banyak SKKP)
    public function skkp()
    {
        return $this->hasMany(Skkp::class, 'id_penaksir');
    }
}