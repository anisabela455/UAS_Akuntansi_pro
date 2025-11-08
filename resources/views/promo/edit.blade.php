@extends('layouts.app')
@section('title', 'Edit Promo')

@section('content')
<div class="container">
    <h4 class="mb-4">Edit Data Promo</h4>

    <form method="POST" action="{{ route('promo.update', $promo->id) }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="nama" class="form-label">Nama Promo</label>
            <input type="text" name="nama" class="form-control" 
                   value="{{ old('nama', $promo->nama) }}" required>
        </div>

        <div class="mb-3">
            <label for="deskripsi" class="form-label">Deskripsi</label>
            <textarea name="deskripsi" class="form-control" rows="3">{{ old('deskripsi', $promo->deskripsi) }}</textarea>
        </div>

        <div class="mb-3">
            <label for="diskon" class="form-label">Diskon (%)</label>
            <input type="number" name="diskon" step="0.01" class="form-control" 
                   value="{{ old('diskon', $promo->diskon) }}" required>
        </div>

        <div class="mb-3">
            <label for="mulai" class="form-label">Tanggal Mulai</label>
            <input type="date" name="mulai" class="form-control" 
                   value="{{ old('mulai', $promo->mulai) }}" required>
        </div>

        <div class="mb-3">
            <label for="berakhir" class="form-label">Tanggal Berakhir</label>
            <input type="date" name="berakhir" class="form-control" 
                   value="{{ old('berakhir', $promo->berakhir) }}" required>
        </div>

        <button type="submit" class="btn btn-success">Perbarui</button>
        <a href="{{ route('promo.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
