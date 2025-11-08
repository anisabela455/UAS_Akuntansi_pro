<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Teknisi extends Model
{
    use HasFactory;

    // Nama tabel di database
    protected $table = 'teknisi';

    // Field yang bisa diisi massal
    protected $fillable = [
        'nama',
        'spesialis',
        'no_hp',
        'alamat',
    ];
}
