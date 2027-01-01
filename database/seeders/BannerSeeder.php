<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BannerSeeder extends Seeder
{
    public function run(): void
    {
        $banners = [
            ['BNR001', 'Promo Flagship Smartphone 2026', 'banner_smartphone.jpg', true],
            ['BNR002', 'Diskon Laptop Gaming & Kreator', 'banner_laptop.jpg', true],
            ['BNR003', 'Upgrade PC Kamu Sekarang', 'banner_komponen.jpg', true],
        ];

        foreach ($banners as $b) {
            DB::table('banners')->updateOrInsert(
                ['id_banner' => $b[0]],
                [
                    'judul' => $b[1],
                    'gambar' => $b[2],
                    'is_active' => $b[3],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
    }
}
