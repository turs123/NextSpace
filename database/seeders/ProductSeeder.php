<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            ['PRD001', 'CTG001', 'Samsung', 'Samsung Galaxy A26 5G', 'Smartphone 5G stylish dengan layar Super AMOLED dan baterai tahan lama.', 'galaxy_a26.jpg', 3999000, 100, 500],
            ['PRD002', 'CTG001', 'Samsung', 'Samsung Galaxy S24 Ultra', 'Flagship Samsung dengan S-Pen, bodi titanium, dan kamera 200MP.', 's24_ultra.jpg', 19999000, 8, 550],
            ['PRD003', 'CTG001', 'Apple', 'iPhone 15 Pro Max', 'iPhone dengan chip A17 Pro, rangka titanium, dan kamera telephoto 5x.', 'iphone15_pm.jpg', 21999000, 8, 550],
            ['PRD004', 'CTG001', 'Xiaomi', 'Xiaomi 14 Pro', 'Smartphone performa tinggi dengan kamera optik Leica Summilux.', 'xiaomi14.jpg', 11999000, 15, 550],
            ['PRD005', 'CTG002', 'Samsung', 'Samsung Galaxy Tab S9 FE', 'Tablet serbaguna tahan air IP68 lengkap dengan S-Pen.', 'tabs9_fe.jpg', 6499000, 12, 900],
            ['PRD006', 'CTG002', 'Apple', 'iPad Air 11 (M2)', 'Tablet tipis bertenaga chip Apple M2 untuk produktivitas dan desain.', 'ipad_air.jpg', 10999000, 7, 850],
            ['PRD007', 'CTG003', 'ASUS', 'ASUS Vivobook 14 (X1404VAP) Intel Core 5', 'Laptop harian ringkas dan bertenaga untuk kerja maupun kuliah.', 'vivobook14.jpg', 10500000, 14, 2200],
            ['PRD008', 'CTG003', 'ASUS', 'ASUS ROG Zephyrus G14 Stealth Black', 'Laptop gaming ultra-portabel dengan layar OLED dan grafis bertenaga.', 'zephyrus.jpg', 28999000, 5, 2500],
            ['PRD009', 'CTG003', 'Lenovo', 'Lenovo Legion Slim 5 Gen 9', 'Laptop gaming dan kreator dengan pendingin optimal dan layar tajam.', 'legion5.jpg', 21500000, 5, 3000],
            ['PRD010', 'CTG004', 'Intel', 'Intel Core i7-14700K Processor', 'Prosesor desktop generasi ke-14 untuk gaming dan multitasking berat.', 'intel_i7.jpg', 6800000, 12, 400],
            ['PRD011', 'CTG004', 'Nvidia', 'Nvidia GeForce RTX 4070 Super Founders Edition', 'Kartu grafis generasi terbaru dengan dukungan ray tracing dan DLSS.', 'rtx4070.jpg', 11999000, 8, 1800],
            ['PRD012', 'CTG004', 'Samsung', 'Samsung 990 Pro 2TB PCIe 4.0 NVMe SSD', 'SSD NVMe super cepat untuk loading game dan transfer file besar.', 'samsung_ssd.jpg', 3499000, 25, 200],
            ['PRD013', 'CTG004', 'MSI', 'Motherboard MSI MAG Z790 Tomahawk WIFI', 'Motherboard ATX solid dengan dukungan DDR5 dan konektivitas Wi-Fi.', 'msi_z790.jpg', 4500000, 10, 2000],
            ['PRD014', 'CTG004', 'Corsair', 'Corsair Vengeance RGB DDR5 32GB (2x16GB) 6000MHz', 'RAM dual-channel kecepatan tinggi dengan pencahayaan RGB.', 'corsair_ddr5.jpg', 1850000, 20, 250],
            ['PRD015', 'CTG005', 'Samsung', 'Samsung Galaxy Buds3 FE (Graphite)', 'TWS ergonomis dengan fitur Active Noise Cancellation.', 'buds3fe.jpg', 1499000, 30, 200],
            ['PRD016', 'CTG005', 'Keychron', 'Keychron Q1 Pro Mechanical Keyboard Black', 'Keyboard mekanikal wireless bodi aluminium dengan switch hot-swappable.', 'keychron.jpg', 2750000, 15, 1900],
            ['PRD017', 'CTG005', 'Logitech', 'Logitech G Pro X Superlight 2 Wireless Mouse', 'Mouse gaming esports ultra-ringan dengan sensor HERO 2 presisi tinggi.', 'gpro_x2.jpg', 2199000, 18, 300],
            ['PRD018', 'CTG006', 'LG', 'LG UltraGear 27 inch IPS 165Hz (27GR75Q)', 'Monitor gaming IPS QHD 165Hz dengan waktu respons 1ms.', 'lg_ultragear.jpg', 4750000, 20, 6500],
            ['PRD019', 'CTG006', 'Samsung', 'Samsung Odyssey G7 27 inch Curved QHD', 'Monitor lengkung QHD dengan warna akurat dan refresh rate tinggi.', 'samsung_odyssey.jpg', 8200000, 7, 7200],
            ['PRD020', 'CTG006', 'Xiaomi', 'Mi Curved Gaming Monitor 34 inch', 'Monitor ultrawide lengkung 34 inci untuk pengalaman gaming imersif.', 'xiaomi_monitor34.jpg', 5999000, 9, 8500],
            ['PRD021', 'CTG001', 'Apple', 'iPhone 18 Pro Max Burgundy', 'Edisi spesial warna Burgundy dengan performa flagship terbaru.', 'prd_1794495489_325.jpg', 31449000, 5, 550],
        ];

        foreach ($products as $p) {
            DB::table('products')->updateOrInsert(
                ['id_product' => $p[0]],
                [
                    'id_category' => $p[1],
                    'brand' => $p[2],
                    'nama_produk' => $p[3],
                    'slug' => Str::slug($p[3]),
                    'deskripsi' => $p[4],
                    'gambar' => $p[5],
                    'harga' => $p[6],
                    'stok' => $p[7],
                    'berat_gram' => $p[8],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
    }
}