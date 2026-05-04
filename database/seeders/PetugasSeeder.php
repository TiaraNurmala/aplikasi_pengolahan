<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Petugas;

class PetugasSeeder extends Seeder
{
    public function run()
    {
        Petugas::create([
            'nama_petugas' => 'Admin Arsip',
            'username' => 'arsip',
            'password' => bcrypt('123'),
            'role' => 'arsip'
        ]);

        Petugas::create([
            'nama_petugas' => 'Admin Scan',
            'username' => 'scan',
            'password' => bcrypt('123'),
            'role' => 'scan'
        ]);
    }
}