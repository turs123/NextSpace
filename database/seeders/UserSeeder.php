<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('users')->insert([
            [
                'id_user' => 1,
                'nama_lengkap' => 'Admin NextSpace',
                'username' => 'admin',
                'email' => 'admin@nextspace.test',
                'password' => Hash::make('password'),
                'alamat' => 'Jl. NextSpace No. 1, Jakarta',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_user' => 2,
                'nama_lengkap' => 'Budi Santoso',
                'username' => 'budi',
                'email' => 'budi@nextspace.test',
                'password' => Hash::make('password'),
                'alamat' => 'Jl. Merdeka No. 10, Bandung',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_user' => 3,
                'nama_lengkap' => 'Siti Aminah',
                'username' => 'siti',
                'email' => 'siti@nextspace.test',
                'password' => Hash::make('password'),
                'alamat' => 'Jl. Sudirman No. 25, Surabaya',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
