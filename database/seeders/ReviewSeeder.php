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
                'user_id' => 2,
                'product_id' => 1,
                'rating' => 5,
                'komentar' => 'Barang sesuai deskripsi, kualitas sangat bagus!',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'user_id' => 3,
                'product_id' => 1,
                'rating' => 4,
                'komentar' => 'Pengiriman cepat dan packing rapi.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
