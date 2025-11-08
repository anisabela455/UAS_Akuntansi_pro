@extends('layouts.app')
@section('title', 'Edit Pelanggan')

@section('content')
<div class="container">
    <h4 class="mb-4">Edit Pelanggan</h4>

    <form method="POST" action="{{ route('pelanggan.update', $pelanggan->id) }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="nama" class="form-label">Nama Pelanggan</label>
            <input type="text" name="nama" class="form-control" 
                value="{{ old('nama', $pelanggan->nama) }}" 
                required placeholder="Masukkan nama pelanggan">
        </div>

        <div class="mb-3">
            <label for="alamat" class="form-label">Alamat</label>
            <input type="text" name="alamat" class="form-control" 
                value="{{ old('alamat', $pelanggan->alamat) }}" 
                placeholder="Masukkan alamat pelanggan">
        </div>

        <div class="mb-3">
            <label for="no_hp" class="form-label">No. HP</label>
            <input type="text" name="no_hp" class="form-control" 
                value="{{ old('no_hp', $pelanggan->no_hp) }}" 
                placeholder="Masukkan nomor HP pelanggan">
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" name="email" class="form-control" 
                value="{{ old('email', $pelanggan->email) }}" 
                placeholder="Masukkan email pelanggan">
        </div>

        <div class="mb-3">
            <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
            <input type="date" name="tanggal_lahir" class="form-control" 
                value="{{ old('tanggal_lahir', $pelanggan->tanggal_lahir) }}">
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('pelanggan.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
