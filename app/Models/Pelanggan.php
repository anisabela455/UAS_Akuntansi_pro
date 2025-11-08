<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pelanggan extends Model
{
    use HasFactory;

    /**
     * Nama tabel di database.
     *
     * @var string
     */
    protected $table = 'pelanggan';

    /**
     * Kolom yang dapat diisi secara mass assignment.
     *
     * @var array
     */
    protected $fillable = [
        'nama',
        'alamat',
        'no_hp',
        'email',
        'tanggal_lahir',
    ];

    /**
     * Relasi: satu pelanggan dapat memiliki banyak treatment.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
