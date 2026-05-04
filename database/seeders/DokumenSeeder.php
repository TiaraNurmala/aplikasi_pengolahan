<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Dokumen;

class DokumenSeeder extends Seeder
{
    public function run(): void
    {
        Dokumen::create([
            'nama_dokumen' => 'Dokumen SKKP 1',
            'file' => 'contoh1.pdf',
            'id_skkp' => 1 // opsional, kalau pakai relasi
        ]);
    }
}