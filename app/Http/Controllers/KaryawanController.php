<?php

namespace App\Http\Controllers;

use App\Models\Karyawan;
use Illuminate\Http\Request;

class KaryawanController extends Controller
{
    /**
     * Menampilkan daftar semua karyawan.
     */
    public function index()
    {
        $karyawan = Karyawan::all();
        return view('karyawan.index', compact('karyawan'));
    }

    /**
     * Menyimpan data karyawan baru.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama'     => 'required|string|max:255',
            'jabatan'  => 'required|string|max:255',
            'telepon'  => 'required|string|max:20',
            'email'    => 'required|email|max:255|unique:karyawan,email',
            'alamat'   => 'required|string|max:255',
            'status'   => 'required|string|max:50',
        ]);

        Karyawan::create([
            'nama'     => $request->nama,
            'jabatan'  => $request->jabatan,
            'telepon'  => $request->telepon,
            'email'    => $request->email,
            'alamat'   => $request->alamat,
            'status'   => $request->status,
        ]);

        return redirect()->route('karyawan.index')->with('success', 'Data karyawan berhasil ditambahkan.');
    }

    /**
     * Memperbarui data karyawan yang sudah ada.
     */
    public function update(Request $request, $id)
    {
        $karyawan = Karyawan::findOrFail($id);

        $request->validate([
            'nama'     => 'required|string|max:255',
            'jabatan'  => 'required|string|max:255',
            'telepon'  => 'required|string|max:20',
            'email'    => 'required|email|max:255|unique:karyawan,email,' . $karyawan->id,
            'alamat'   => 'required|string|max:255',
            'status'   => 'required|string|max:50',
        ]);

        $karyawan->update([
            'nama'     => $request->nama,
            'jabatan'  => $request->jabatan,
            'telepon'  => $request->telepon,
            'email'    => $request->email,
            'alamat'   => $request->alamat,
            'status'   => $request->status,
        ]);

        return redirect()->route('karyawan.index')->with('success', 'Data karyawan berhasil diperbarui.');
    }

    /**
     * Menghapus data karyawan.
     */
    public function destroy($id)
    {
        $karyawan = Karyawan::findOrFail($id);
        $karyawan->delete();

        return redirect()->route('karyawan.index')->with('success', 'Data karyawan berhasil dihapus.');
    }
}
