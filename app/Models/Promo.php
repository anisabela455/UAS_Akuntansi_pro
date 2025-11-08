<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Promo extends Model
{
    use HasFactory;

    protected $table = 'promo';

    protected $fillable = [
        'nama',
        'deskripsi',
        'diskon',
        'mulai',
        'berakhir',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
