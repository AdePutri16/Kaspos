<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    use HasFactory;

    protected $table = 'transaksis'; // ← perbaikan DI SINI

    protected $fillable = [
        'user_id',
        'tanggal',
        'kategori',
        'jenis',
        'keterangan',
        'jumlah',
        'pemasukan',
        'pengeluaran',
        'request',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
