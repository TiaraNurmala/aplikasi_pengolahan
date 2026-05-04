<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Penaksir;

class PenaksirSeeder extends Seeder
{
    public function run()
    {
        Penaksir::create([
            'nama_penaksir' => 'Budi Santoso',
            'tanggal_penaksir' => '2024-01-10'
        ]);

        Penaksir::create([
            'nama_penaksir' => 'Siti Aminah',
            'tanggal_penaksir' => '2024-02-15'
        ]);

        Penaksir::create([
            'nama_penaksir' => 'Andi Wijaya',
            'tanggal_penaksir' => '2024-03-20'
        ]);
    }
}