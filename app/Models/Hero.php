<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Hero extends Model
{
    use HasFactory;

    // Nama tabel kalau tidak sesuai plural default 'heros'
    // protected $table = 'heroes';

    // Field yang boleh diisi massal
    protected $fillable = [
        'small_title',
        'title',
        'desc',
        'button',
        'image',
        'badges', // bisa disimpan sebagai JSON atau text
    ];

    // Jika badges disimpan sebagai array/json
    protected $casts = [
        'badges' => 'array',
    ];
}
