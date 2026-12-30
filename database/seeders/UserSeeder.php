<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        DB::table('users')->insert([
            [
                'id_user' => 'USR001',
                'username' => 'admin_next',
                'nama_lengkap' => 'Admin NextSpace',
                'email' => 'admin@nextspace.test',
                'password' => Hash::make('password'),
                'no_hp' => '081234567890',
                'alamat' => 'Jl. Merdeka No. 1, Bandung',
                'foto_profil' => null,
                'role' => 'admin',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id_user' => 'USR002',
                'username' => 'budi_cust',
                'nama_lengkap' => 'Budi Santoso',
                'email' => 'budi@nextspace.test',
                'password' => Hash::make('password'),
                'no_hp' => '081234567891',
                'alamat' => 'Jl. Asia Afrika No. 10, Bandung',
                'foto_profil' => null,
                'role' => 'customer',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id_user' => 'USR003',
                'username' => 'siti_dist',
                'nama_lengkap' => 'Siti Aminah',
                'email' => 'siti@nextspace.test',
                'password' => Hash::make('password'),
                'no_hp' => '081234567892',
                'alamat' => 'Jl. Dago No. 25, Bandung',
                'foto_profil' => null,
                'role' => 'distributor',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }
}