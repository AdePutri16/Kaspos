<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PengosonganKas extends Model
{
    use HasFactory;

    protected $table = 'pengosongan_kas';

    protected $fillable = [
        'user_id',
        'kas_hari_ini',
        'kas_setor',
        'panjar_bpm',
        'amprah_hari_ini',
        'total_bpm',
        'total_pecahan',
        'selisih_kas',
        'selisih_bpm',
        'keterangan_selisih',
        'pecahan_100000',
        'pecahan_75000',
        'pecahan_50000',
        'pecahan_20000',
        'pecahan_10000',
        'pecahan_5000',
        'pecahan_2000',
        'pecahan_1000',
        'pecahan_lainnya',
    ];

    // RELASI USER
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
