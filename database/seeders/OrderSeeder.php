<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Insert Data Orders
        $orderId1 = DB::table('orders')->insertGetId([
            'user_id' => '2',
            'order_number' => 'ORD-20270101-001',
            'total_harga' => 4949000,
            'status' => 'paid',
            'alamat_pengiriman' => 'Jl. Merdeka No. 10, Bandung',
            'no_hp_penerima' => '081234567890',
            'catatan' => 'Tolong packing kayu agar aman',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $orderId2 = DB::table('orders')->insertGetId([
            'user_id' => '3',
            'order_number' => 'ORD-20270101-002',
            'total_harga' => 8200000,
            'status' => 'pending',
            'alamat_pengiriman' => 'Jl. Sudirman No. 25, Surabaya',
            'no_hp_penerima' => '089876543210',
            'catatan' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 2. Insert Data Order Details
        DB::table('order_details')->insert([
            [
                'order_id' => $orderId1,
                'product_id' => 'PRD016', // Keychron Q1 Pro Mechanical Keyboard
                'qty' => 1,
                'harga_satuan' => 2750000,
                'subtotal' => 2750000,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'order_id' => $orderId1,
                'product_id' => 'PRD017', // Logitech G Pro X Superlight 2
                'qty' => 1,
                'harga_satuan' => 2199000,
                'subtotal' => 2199000,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'order_id' => $orderId2,
                'product_id' => 'PRD019', // Samsung Odyssey G7 27 inch
                'qty' => 1,
                'harga_satuan' => 8200000,
                'subtotal' => 8200000,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
