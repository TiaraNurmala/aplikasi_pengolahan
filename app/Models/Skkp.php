<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Skkp extends Model
{
    protected $table = 'skkp';
    protected $primaryKey = 'id_skkp';
    protected $fillable = [
        'nomor_skkp',
        'nama_wajib_pajak',
        'tanggal_skkp',
        'id_penaksir'
    ];

    public function penaksir()
    {
        return $this->belongsTo(Penaksir::class, 'id_penaksir');
    }
    public function dokumen()
    {
        return $this->hasMany(Dokumen::class, 'id_skkp', 'id_skkp');
    }
}
