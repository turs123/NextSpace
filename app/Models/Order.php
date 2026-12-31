<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $table = 'orders';

    protected $fillable = [
        'user_id',
        'order_number',
        'total_harga',
        'status',
        'alamat_pengiriman',
        'no_hp_penerima',
        'catatan',
    ];

    // Relasi ke distributor/user
    public function user()
    {
        return $this->belongsTo(
            User::class,
            'user_id',
            'id_user'
        );
    }

    // Relasi ke detail pesanan
    public function details()
    {
        return $this->hasMany(
            OrderDetail::class,
            'order_id',
            'id'
        );
    }
}
