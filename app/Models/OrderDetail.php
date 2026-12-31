<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderDetail extends Model
{
    protected $table = 'order_details';

    protected $fillable = [
        'order_id',
        'product_id',
        'qty',
        'harga_satuan',
        'subtotal',
    ];

    // Relasi ke pesanan
    public function order()
    {
        return $this->belongsTo(
            Order::class,
            'order_id',
            'id'
        );
    }

    // Relasi ke produk
    public function product()
    {
        return $this->belongsTo(
            Product::class,
            'product_id',
            'id_product'
        );
    }
}
