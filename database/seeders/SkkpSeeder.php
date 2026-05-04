<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Skkp;

class SkkpSeeder extends Seeder
{
    public function run()
    {
        Skkp::create([
            'nomor_skkp' => 'SKKP001',
            'nama_wajib_pajak' => 'PT Maju Jaya',
            'tanggal_skkp' => '2024-01-10',
            'id_penaksir' => 1
        ]);
    }
}