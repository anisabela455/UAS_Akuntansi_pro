@extends('layouts.app')
@section('title', 'Tambah Layanan')

@section('content')
<div class="container">
    <h4 class="mb-4">Tambah Layanan</h4>

    <form method="POST" action="{{ route('layanan.store') }}">
        @csrf

        <div class="mb-3">
            <label for="nama_layanan" class="form-label">Nama Layanan</label>
            <input type="text" name="nama_layanan" class="form-control" required placeholder="Masukkan nama layanan">
        </div>

        <div class="mb-3">
            <label for="deskripsi" class="form-label">Deskripsi</label>
            <textarea name="deskripsi" class="form-control" rows="3" placeholder="Masukkan deskripsi layanan"></textarea>
        </div>

        <div class="mb-3">
            <label for="harga" class="form-label">Harga</label>
            <input type="number" name="harga" class="form-control" required placeholder="Masukkan harga layanan">
        </div>

        <div class="mb-3">
            <label for="durasi" class="form-label">Durasi</label>
            <input type="number" name="durasi" class="form-control" required placeholder="Masukkan durasi layanan">
        </div>

        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="{{ route('layanan.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
