@extends('layouts.app')

@section('title', 'Data Perusahaan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3><i class="fas fa-building me-2"></i> Data Perusahaan</h3>
    <div>
        <a href="{{ route('pdf.perusahaan') }}" class="btn btn-success me-2">
            <i class="fas fa-print me-2"></i> Cetak PDF
        </a>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambah">
            <i class="fas fa-plus me-2"></i> Tambah Perusahaan
        </button>
    </div>
</div>

<!-- Filter -->
<div class="card-custom mb-4">
    <div class="card-header">
        <i class="fas fa-filter me-2"></i> Filter
    </div>
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-4">
                <input type="text" name="search" class="form-control" placeholder="Cari perusahaan..." value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <input type="text" name="kategori" class="form-control" placeholder="Filter kategori..." value="{{ request('kategori') }}">
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="fas fa-search me-2"></i> Cari
                </button>
            </div>
            <div class="col-md-2">
                <a href="{{ route('perusahaan.index') }}" class="btn btn-secondary w-100">
                    <i class="fas fa-sync me-2"></i> Reset
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Tabel Data -->
<div class="card-custom">
    <div class="card-header">
        <i class="fas fa-table me-2"></i> Daftar Perusahaan
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-custom table-hover mb-0">
                <thead>
                    <tr>
                        <th width="50">No</th>
                        <th>Nama Perusahaan</th>
                        <th width="120">No. Telepon</th>
                        <th>Alamat</th>
                        <th width="120">Kategori</th>
                        <th width="150">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($perusahaans as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            <strong>{{ $item->nama_perusahaan }}</strong>
                            @if($item->gmaps_url)
                                <br>
                                <a href="{{ $item->gmaps_url }}" target="_blank" class="text-muted small">
                                    <i class="fas fa-map-marker-alt"></i> Lihat Maps
                                </a>
                            @endif
                        </td>
                        <td>{{ $item->no_tlp }}</td>
                        <td>{{ Str::limit($item->alamat, 50) }}</td>
                        <td>
                            <span class="badge-status bg-info text-white">{{ $item->kategori }}</span>
                        </td>
                        <td>
                            <a href="{{ route('perusahaan.show', $item) }}" class="btn btn-sm btn-info" title="Detail">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('perusahaan.edit', $item) }}" class="btn btn-sm btn-warning" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('perusahaan.destroy', $item) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus data ini?')" title="Hapus">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-4">
                            <i class="fas fa-building fa-3x text-muted mb-2 d-block"></i>
                            Belum ada data perusahaan
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($perusahaans->hasPages())
    <div class="card-footer bg-white">
        {{ $perusahaans->appends(request()->query())->links() }}
    </div>
    @endif
</div>

<!-- Modal Tambah Perusahaan -->
<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">
                    <i class="fas fa-plus-circle me-2"></i> Tambah Perusahaan
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('perusahaan.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama Perusahaan <span class="text-danger">*</span></label>
                        <input type="text" name="nama_perusahaan" class="form-control" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">No. Telepon <span class="text-danger">*</span></label>
                            <input type="text" name="no_tlp" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Kategori <span class="text-danger">*</span></label>
                            <input type="text" name="kategori" class="form-control" 
                                   placeholder="Contoh: Otomotif, Makanan, Farmasi, dll" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Alamat <span class="text-danger">*</span></label>
                        <textarea name="alamat" class="form-control" rows="2" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Link Google Maps</label>
                        <input type="url" name="gmaps_url" class="form-control" placeholder="https://maps.google.com/...">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection