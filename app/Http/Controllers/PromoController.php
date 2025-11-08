<?php

namespace App\Http\Controllers;

use App\Models\Promo;
use Illuminate\Http\Request;

class PromoController extends Controller
{
    /**
     * Menampilkan semua data promo
     */
    public function index()
    {
        $promo = Promo::all();
        return view('promo.index', compact('promo'));
    }

    /**
     * Menampilkan form tambah promo
     */
    public function create()
    {
        return view('promo.create');
    }

    /**
     * Menyimpan promo baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama'       => 'required|string|max:255',
            'deskripsi'  => 'nullable|string',
            'diskon'     => 'required|numeric|min:0|max:100',
            'mulai'      => 'required|date',
            'berakhir'   => 'required|date|after_or_equal:mulai',
        ]);

        Promo::create($request->all());

        return redirect()->route('promo.index')->with('success', 'Promo berhasil ditambahkan.');
    }

    /**
     * Menampilkan form edit promo
     */
    public function edit($id)
    {
        $promo = Promo::findOrFail($id);
        return view('promo.edit', compact('promo'));
    }

    /**
     * Memperbarui data promo
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama'       => 'required|string|max:255',
            'deskripsi'  => 'nullable|string',
            'diskon'     => 'required|numeric|min:0|max:100',
            'mulai'      => 'required|date',
            'berakhir'   => 'required|date|after_or_equal:mulai',
        ]);

        $promo = Promo::findOrFail($id);
        $promo->update($request->all());

        return redirect()->route('promo.index')->with('success', 'Promo berhasil diperbarui.');
    }

    /**
     * Menghapus data promo
     */
    public function destroy($id)
    {
        $promo = Promo::findOrFail($id);
        $promo->delete();

        return redirect()->route('promo.index')->with('success', 'Promo berhasil dihapus.');
    }
}
