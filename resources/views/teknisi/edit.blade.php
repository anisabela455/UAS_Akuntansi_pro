@extends('layouts.app')
@section('title', 'Edit Teknisi')

@section('content')
<div class="container">
    <h4 class="mb-4">Edit Data Teknisi</h4>

    <form method="POST" action="{{ route('teknisi.update', $teknisi->id) }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="nama" class="form-label">Nama Teknisi</label>
            <input type="text" name="nama" class="form-control" 
                   value="{{ old('nama', $teknisi->nama) }}" required>
        </div>

        <div class="mb-3">
            <label for="spesialis" class="form-label">Spesialis / Keahlian</label>
            <input type="text" name="spesialis" class="form-control" 
                   value="{{ old('spesialis', $teknisi->spesialis) }}" required>
        </div>

        <div class="mb-3">
            <label for="no_hp" class="form-label">No HP</label>
            <input type="text" name="no_hp" class="form-control" 
                   value="{{ old('no_hp', $teknisi->no_hp) }}" required>
        </div>

        <div class="mb-3">
            <label for="alamat" class="form-label">Alamat</label>
            <textarea name="alamat" class="form-control" rows="3" required>{{ old('alamat', $teknisi->alamat) }}</textarea>
        </div>

        <button type="submit" class="btn btn-success">Perbarui</button>
        <a href="{{ route('teknisi.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
