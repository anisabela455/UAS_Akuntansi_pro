<?php

namespace App\Http\Controllers;

use App\Models\Teknisi;
use Illuminate\Http\Request;

class TeknisiController extends Controller
{
    /**
     * Menampilkan semua data teknisi
     */
    public function index()
    {
        $teknisi = Teknisi::all();
        return view('teknisi.index', compact('teknisi'));
    }

    /**
     * Menampilkan form tambah teknisi
     */
    public function create()
    {
        return view('teknisi.create');
    }

    /**
     * Menyimpan teknisi baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama'      => 'required|string|max:255',
            'spesialis' => 'required|string|max:255',
            'no_hp'     => 'nullable|string|max:20',
            'alamat'    => 'nullable|string|max:255',
        ]);

        Teknisi::create($request->all());

        return redirect()->route('teknisi.index')->with('success', 'Data teknisi berhasil ditambahkan.');
    }

    /**
     * Menampilkan form edit teknisi
     */
    public function edit($id)
    {
        $teknisi = Teknisi::findOrFail($id);
        return view('teknisi.edit', compact('teknisi'));
    }

    /**
     * Memperbarui data teknisi
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama'      => 'required|string|max:255',
            'spesialis' => 'required|string|max:255',
            'no_hp'     => 'nullable|string|max:20',
            'alamat'    => 'nullable|string|max:255',
        ]);

        $teknisi = Teknisi::findOrFail($id);
        $teknisi->update($request->all());

        return redirect()->route('teknisi.index')->with('success', 'Data teknisi berhasil diperbarui.');
    }

    /**
     * Menghapus data teknisi
     */
    public function destroy($id)
    {
        $teknisi = Teknisi::findOrFail($id);
        $teknisi->delete();

        return redirect()->route('teknisi.index')->with('success', 'Data teknisi berhasil dihapus.');
    }
}
