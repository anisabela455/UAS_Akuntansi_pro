<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use Illuminate\Http\Request;

class LayananController extends Controller
{
    /**
     * Menampilkan semua data layanan.
     */
    public function index()
    {
        // ambil semua data dari tabel layanan
        $layanans = Layanan::all();

        // kirim ke view index.blade.php
        return view('layanan.index', compact('layanans'));
    }

    public function create()
{
    // Misalnya kamu ingin menampilkan form tambah layanan
    return view('layanan.create');
}

}
