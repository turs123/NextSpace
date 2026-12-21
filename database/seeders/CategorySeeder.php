<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['CTG001', 'Smartphone', 'Berbagai pilihan smartphone flagship dan mid-range terbaru.'],
            ['CTG002', 'Tablet', 'Tablet untuk kebutuhan produktivitas, belajar, dan hiburan.'],
            ['CTG003', 'Laptop', 'Laptop kerja, kuliah, hingga gaming performa tinggi.'],
            ['CTG004', 'Komponen PC', 'Prosesor, VGA, SSD, motherboard, dan RAM original.'],
            ['CTG005', 'Aksesoris', 'Audio, keyboard mekanikal, mouse gaming, dan lainnya.'],
            ['CTG006', 'Monitor', 'Monitor gaming dan desain dengan resolusi tinggi.'],
        ];

        foreach ($categories as $c) {
            DB::table('categories')->updateOrInsert(
                ['id_category' => $c[0]],
                [
                    'nama_category' => $c[1],
                    'slug' => Str::slug($c[1]),
                    'deskripsi' => $c[2],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
    }
}