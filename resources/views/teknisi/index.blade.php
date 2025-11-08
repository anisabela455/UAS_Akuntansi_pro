@extends('layouts.app')
@section('title', 'Daftar Teknisi')

@section('content')
<div class="container">
    <br>
    <h4 class="mb-3">Daftar Teknisi</h4>

    <!-- Tombol Tambah -->
    <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#modalCreate">
        + Tambah Teknisi
    </button>

    <!-- Modal Create -->
    <div class="modal fade" id="modalCreate" tabindex="-1">
      <div class="modal-dialog">
        <div class="modal-content">
          <form method="POST" action="{{ route('teknisi.store') }}">
            @csrf
            <div class="modal-header">
              <h5 class="modal-title">Tambah Teknisi</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label>Nama</label>
                    <input type="text" name="nama" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Spesialis</label>
                    <input type="text" name="spesialis" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>No HP</label>
                    <input type="text" name="no_hp" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Alamat</label>
                    <textarea name="alamat" class="form-control" rows="3" required></textarea>
                </div>
            </div>
            <div class="modal-footer">
              <button class="btn btn-success">Simpan</button>
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <!-- Tabel Data Teknisi -->
    <table class="table table-bordered table-sm">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Spesialis</th>
                <th>No HP</th>
                <th>Alamat</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($teknisi as $key => $t)
            <tr>
                <td>{{ $key + 1 }}</td>
                <td>{{ $t->nama }}</td>
                <td>{{ $t->spesialis }}</td>
                <td>{{ $t->no_hp }}</td>
                <td>{{ $t->alamat }}</td>
                <td>
                    <!-- Tombol Edit -->
                    <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#modalEdit{{ $t->id }}">Edit</button>
                    
                    <!-- Form Hapus -->
                    <form action="{{ route('teknisi.destroy', $t->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus teknisi ini?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger">Hapus</button>
                    </form>
                </td>
            </tr>

            <!-- Modal Edit -->
            <div class="modal fade" id="modalEdit{{ $t->id }}" tabindex="-1">
              <div class="modal-dialog">
                <div class="modal-content">
                  <form method="POST" action="{{ route('teknisi.update', $t->id) }}">
                    @csrf @method('PUT')
                    <div class="modal-header">
                      <h5 class="modal-title">Edit Teknisi: {{ $t->nama }}</h5>
                      <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label>Nama</label>
                            <input type="text" name="nama" value="{{ $t->nama }}" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Spesialis</label>
                            <input type="text" name="spesialis" value="{{ $t->spesialis }}" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>No HP</label>
                            <input type="text" name="no_hp" value="{{ $t->no_hp }}" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Alamat</label>
                            <textarea name="alamat" class="form-control" rows="3" required>{{ $t->alamat }}</textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                      <button class="btn btn-success">Perbarui</button>
                      <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    </div>
                  </form>
                </div>
              </div>
            </div>
            @empty
            <tr>
                <td colspan="6" class="text-center">Belum ada data teknisi</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
