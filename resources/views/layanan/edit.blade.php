@extends('layouts.app')
@section('title', 'Edit Layanan')

@section('content')
<div class="container">
    <h4 class="mb-4">Edit Data Layanan</h4>

    <form method="POST" action="{{ route('layanan.update', $layanan->id) }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="nama_layanan" class="form-label">Nama Layanan</label>
            <input type="text" name="nama_layanan" value="{{ $layanan->nama_layanan }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="deskripsi" class="form-label">Deskripsi</label>
            <textarea name="deskripsi" class="form-control" rows="3">{{ $layanan->deskripsi }}</textarea>
        </div>

        <div class="mb-3">
            <label for="harga" class="form-label">Harga</label>
            <input type="number" name="harga" value="{{ $layanan->harga }}" class="form-control">
        </div>

        <div class="mb-3">
            <label for="durasi" class="form-label">Durasi</label>
            <input type="number" name="durasi" value="{{ $layanan->durasi }}" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-success">Perbarui</button>
        <a href="{{ route('layanan.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
