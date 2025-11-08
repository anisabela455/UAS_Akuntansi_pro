@extends('layouts.app')
@section('title', 'Daftar Promo')

@section('content')
<div class="container">
    <br>
    <h4 class="mb-3">Daftar Promo</h4>

    <!-- Tombol Tambah -->
    <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#modalCreate">
        + Tambah Promo
    </button>

    <!-- Modal Create -->
    <div class="modal fade" id="modalCreate" tabindex="-1">
      <div class="modal-dialog">
        <div class="modal-content">
          <form method="POST" action="{{ route('promo.store') }}">
            @csrf
            <div class="modal-header">
              <h5 class="modal-title">Tambah Promo</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label>Nama Promo</label>
                    <input type="text" name="nama" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="3"></textarea>
                </div>
                <div class="mb-3">
                    <label>Diskon (%)</label>
                    <input type="number" name="diskon" step="0.01" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Tanggal Mulai</label>
                    <input type="date" name="mulai" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Tanggal Berakhir</label>
                    <input type="date" name="berakhir" class="form-control" required>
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

    <!-- Tabel Data Promo -->
    <table class="table table-bordered table-sm">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Promo</th>
                <th>Deskripsi</th>
                <th>Diskon (%)</th>
                <th>Mulai</th>
                <th>Berakhir</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($promo as $key => $p)
            <tr>
                <td>{{ $key + 1 }}</td>
                <td>{{ $p->nama }}</td>
                <td>{{ $p->deskripsi }}</td>
                <td>{{ $p->diskon }}</td>
                <td>{{ $p->mulai }}</td>
                <td>{{ $p->berakhir }}</td>
                <td>
                    <!-- Tombol Edit -->
                    <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#modalEdit{{ $p->id }}">Edit</button>
                    
                    <!-- Form Hapus -->
                    <form action="{{ route('promo.destroy', $p->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus promo ini?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger">Hapus</button>
                    </form>
                </td>
            </tr>

            <!-- Modal Edit -->
            <div class="modal fade" id="modalEdit{{ $p->id }}" tabindex="-1">
              <div class="modal-dialog">
                <div class="modal-content">
                  <form method="POST" action="{{ route('promo.update', $p->id) }}">
                    @csrf @method('PUT')
                    <div class="modal-header">
                      <h5 class="modal-title">Edit Promo: {{ $p->nama }}</h5>
                      <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label>Nama Promo</label>
                            <input type="text" name="nama" value="{{ $p->nama }}" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Deskripsi</label>
                            <textarea name="deskripsi" class="form-control" rows="3">{{ $p->deskripsi }}</textarea>
                        </div>
                        <div class="mb-3">
                            <label>Diskon (%)</label>
                            <input type="number" name="diskon" value="{{ $p->diskon }}" step="0.01" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Tanggal Mulai</label>
                            <input type="date" name="mulai" value="{{ $p->mulai }}" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Tanggal Berakhir</label>
                            <input type="date" name="berakhir" value="{{ $p->berakhir }}" class="form-control" required>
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
                <td colspan="7" class="text-center">Belum ada data promo</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
