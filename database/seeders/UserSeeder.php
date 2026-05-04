<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('users')->insert([

            // 🔥 ADMIN
            [
                'name' => 'user',
                'email' => 'user@gmail.com',
                'password' => bcrypt('12345678'),
                'role' => 'user'
            ],

            // 🔥 PETUGAS SCAN
            [
                'name' => 'scan',
                'email' => 'scan@gmail.com',
                'password' => bcrypt('12345678'),
                'role' => 'scan'
            ],

            // 🔥 PETUGAS ARSIP (opsional)
            [
                'name' => 'arsip',
                'email' => 'arsip@gmail.com',
                'password' => bcrypt('12345678'),
                'role' => 'arsip'
            ],

        ]);
    }
}
