<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'nama_lengkap',
        'hak_akses',
        'kantor_cabang',
        'nippos',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];
}
