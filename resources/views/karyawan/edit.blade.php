@extends('layouts.app')
@section('title', 'Edit Karyawan')

@section('content')
<div class="container">
    <h4 class="mb-4">Edit Karyawan</h4>

    <form method="POST" action="{{ route('karyawan.update', $karyawan->id) }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="nama" class="form-label">Nama Karyawan</label>
            <input type="text" name="nama" class="form-control" 
                   value="{{ old('nama', $karyawan->nama) }}" required 
                   placeholder="Masukkan nama karyawan">
        </div>

        <div class="mb-3">
            <label for="jabatan" class="form-label">Jabatan</label>
            <input type="text" name="jabatan" class="form-control" 
                   value="{{ old('jabatan', $karyawan->jabatan) }}" required 
                   placeholder="Masukkan jabatan karyawan">
        </div>

        <div class="mb-3">
            <label for="telepon" class="form-label">Telepon</label>
            <input type="text" name="telepon" class="form-control" 
                   value="{{ old('telepon', $karyawan->telepon) }}" required 
                   placeholder="Masukkan nomor telepon">
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" name="email" class="form-control" 
                   value="{{ old('email', $karyawan->email) }}" required 
                   placeholder="Masukkan email karyawan">
        </div>

        <div class="mb-3">
            <label for="alamat" class="form-label">Alamat</label>
            <textarea name="alamat" class="form-control" rows="3" 
                      placeholder="Masukkan alamat karyawan">{{ old('alamat', $karyawan->alamat) }}</textarea>
        </div>

        <div class="mb-3">
            <label for="status" class="form-label">Status</label>
            <select name="status" class="form-select" required>
                <option value="Aktif" {{ old('status', $karyawan->status) == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                <option value="Tidak Aktif" {{ old('status', $karyawan->status) == 'Tidak Aktif' ? 'selected' : '' }}>Tidak Aktif</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('karyawan.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
