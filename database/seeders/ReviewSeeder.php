<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ReviewSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('reviews')->insert([
            [
                'id_review' => 'REV001',
                'id_user' => '2',
                'id_product' => 'PRD001', // Pastikan ID ini ada di ProductSeeder kamu
                'rating' => 5,
                'komentar' => 'Barang sesuai deskripsi, kualitas sangat bagus!',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_review' => 'REV002',
                'id_user' => '3',
                'id_product' => 'PRD001', // Pastikan ID ini ada di ProductSeeder kamu
                'rating' => 4,
                'komentar' => 'Pengiriman cepat dan packing rapi.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
