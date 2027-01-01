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
                'id_user' => 'US001',
                'username' => 'admin',
                'nama_lengkap' => 'Admin NextSpace',
                'email' => 'admin@nextspace.test',
                'password' => Hash::make('password'),
                'no_hp' => '081200000001',
                'alamat' => 'Jl. Merdeka No. 1, Jakarta',
                'role' => 'admin',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_user' => 'US002',
                'username' => 'budi',
                'nama_lengkap' => 'Budi Santoso',
                'email' => 'budi@nextspace.test',
                'password' => Hash::make('password'),
                'no_hp' => '081200000002',
                'alamat' => 'Jl. Sudirman No. 2, Bandung',
                'role' => 'customer',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_user' => 'US003',
                'username' => 'siti',
                'nama_lengkap' => 'Siti Aminah',
                'email' => 'siti@nextspace.test',
                'password' => Hash::make('password'),
                'no_hp' => '081200000003',
                'alamat' => 'Jl. Diponegoro No. 3, Surabaya',
                'role' => 'customer',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}