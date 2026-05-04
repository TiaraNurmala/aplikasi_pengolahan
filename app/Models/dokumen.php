<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Skkp; // ✅ tambahkan ini

class Dokumen extends Model
{
    use HasFactory;

    protected $table = 'dokumen'; 
    protected $primaryKey = 'id'; 

    protected $fillable = [
        'nama_dokumen',
        'file',
        'id_skkp' // ✅ WAJIB ditambahkan
    ];
    
    public function skkp()
    {
        return $this->belongsTo(Skkp::class, 'id_skkp', 'id_skkp');
    }
}