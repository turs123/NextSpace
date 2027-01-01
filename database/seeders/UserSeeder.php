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
                'no_hp' => '081234567890',
                'alamat' => 'Bandung',
                'foto_profil' => null,
                'role' => 'admin',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_user' => 'US002',
                'username' => 'budi_santoso',
                'nama_lengkap' => 'Budi Santoso',
                'email' => 'budi@nextspace.test',
                'password' => Hash::make('password'),
                'no_hp' => '081234567891',
                'alamat' => 'Jakarta',
                'foto_profil' => null,
                'role' => 'customer',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_user' => 'US003',
                'username' => 'siti_aminah',
                'nama_lengkap' => 'Siti Aminah',
                'email' => 'siti@nextspace.test',
                'password' => Hash::make('password'),
                'no_hp' => '081234567892',
                'alamat' => 'Depok',
                'foto_profil' => null,
                'role' => 'customer',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}