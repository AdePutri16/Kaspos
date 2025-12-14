<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    protected $table = 'items';
    protected $fillable = [
        'name', 'price', 'quantity', 'subtotal', 'tanggal',
        'user_id', 'code', 'deal'
    ];

    // Relasi ke User (KCP)
    public function user()
    {
        return $this->belongsTo(\App\Models\User::class, 'user_id');
    }
}
