@extends('layouts.app')
@section('title', 'Daftar Layanan')

@section('content')
<div class="container">
    <br>
    <h4 class="mb-3">Daftar Layanan</h4>

    <!-- Tombol Tambah -->
    <a href="{{ route('layanan.create') }}" class="btn btn-primary mb-3">+ Tambah Layanan</a>

    <!-- Pesan sukses -->
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <!-- Tabel Data Layanan -->
    <table class="table table-bordered table-striped">
        <thead class="table-primary">
            <tr>
                <th>No</th>
                <th>Nama Layanan</th>
                <th>Deskripsi</th>
                <th>Harga</th>
                <th>Durasi (menit)</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($layanan as $key => $layanan)
            <tr>
                <td>{{ $key + 1 }}</td>
                <td>{{ $layanan->nama_layanan }}</td>
                <td>{{ $layanan->deskripsi }}</td>
                <td>{{ number_format($layanan->harga, 2) }}</td>
                <td>{{ $layanan->durasi }}</td>
                <td>
                    <a href="{{ route('layanan.edit', $layanan->id) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('layanan.destroy', $layanan->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus layanan ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center text-muted">Belum ada data layanan</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
