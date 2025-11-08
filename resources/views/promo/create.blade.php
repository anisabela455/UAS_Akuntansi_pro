@extends('layouts.app')
@section('title', 'Tambah Promo')

@section('content')
<div class="container">
    <h4 class="mb-4">Tambah Promo</h4>

    <form method="POST" action="{{ route('promo.store') }}">
        @csrf

        <div class="mb-3">
            <label for="nama" class="form-label">Nama Promo</label>
            <input type="text" name="nama" class="form-control" required placeholder="Masukkan nama promo">
        </div>

        <div class="mb-3">
            <label for="deskripsi" class="form-label">Deskripsi</label>
            <textarea name="deskripsi" class="form-control" rows="3" placeholder="Masukkan deskripsi promo"></textarea>
        </div>

        <div class="mb-3">
            <label for="diskon" class="form-label">Diskon (%)</label>
            <input type="number" name="diskon" step="0.01" class="form-control" required placeholder="Masukkan besar diskon, misal 15 untuk 15%">
        </div>

        <div class="mb-3">
            <label for="mulai" class="form-label">Tanggal Mulai</label>
            <input type="date" name="mulai" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="berakhir" class="form-label">Tanggal Berakhir</label>
            <input type="date" name="berakhir" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('promo.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
