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
                'id_review' => 'RVW001',
                'id_product' => 'PRD001',
                'id_user' => 'US002',
                'rating' => 5,
                'komentar' => 'Barang sesuai deskripsi, kualitas sangat bagus!',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_review' => 'RVW002',
                'id_product' => 'PRD001',
                'id_user' => 'US003',
                'rating' => 4,
                'komentar' => 'Pengiriman cepat dan packing rapi.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}