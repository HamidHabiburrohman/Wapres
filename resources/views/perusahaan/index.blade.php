@extends('layouts.app')

@section('title', 'Data Perusahaan')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="m-0 fw-semibold">
            <i class="fas fa-building me-2" style="color: #1e3c72;"></i> Data Perusahaan
        </h3>
        <div>
            <a href="{{ route('pdf.perusahaan') }}" class="btn btn-outline-success me-2 rounded-pill px-3">
                <i class="fas fa-print me-2"></i> Cetak PDF
            </a>
            <button type="button" class="btn btn-primary rounded-pill px-3" data-bs-toggle="modal"
                data-bs-target="#modalTambah">
                <i class="fas fa-plus me-2"></i> Tambah Perusahaan
            </button>
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-transparent border-0 pt-4 px-4">
            <h6 class="m-0 fw-semibold">
                <i class="fas fa-filter me-2" style="color: #1e3c72;"></i> Filter Data
            </h6>
        </div>
        <div class="card-body p-4 pt-0">
            <form method="GET" class="row g-3">
                <div class="col-md-4">
                    <input type="text" name="search" class="form-control" placeholder="Cari perusahaan..."
                        value="{{ request('search') }}">
                </div>
                <div class="col-md-3">
                    <input type="text" name="kategori" class="form-control" placeholder="Filter kategori..."
                        value="{{ request('kategori') }}">
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary w-100 rounded-pill">
                        <i class="fas fa-search me-2"></i> Cari
                    </button>
                </div>
                <div class="col-md-2">
                    <a href="{{ route('perusahaan.index') }}" class="btn btn-outline-secondary w-100 rounded-pill">
                        <i class="fas fa-sync me-2"></i> Reset
                    </a>
                </div>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-transparent border-0 pt-4 px-4">
            <h6 class="m-0 fw-semibold">
                <i class="fas fa-table me-2" style="color: #1e3c72;"></i> Daftar Perusahaan
            </h6>
        </div>
        <div class="card-body p-4 pt-2">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="text-muted small fw-semibold">No</th>
                            <th class="text-muted small fw-semibold">Nama Perusahaan</th>
                            <th class="text-muted small fw-semibold">No. Telepon</th>
                            <th class="text-muted small fw-semibold">Alamat</th>
                            <th class="text-muted small fw-semibold">Kategori</th>
                            <th class="text-muted small fw-semibold text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($perusahaans as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    <strong>{{ $item->nama_perusahaan }}</strong>
                                    @if ($item->gmaps_url)
                                        <br>
                                        <a href="{{ $item->gmaps_url }}" target="_blank"
                                            class="text-muted small text-decoration-none">
                                            <i class="fas fa-map-marker-alt fa-xs me-1"></i> Lihat Maps
                                        </a>
                                    @endif
                                </td>
                                <td>{{ $item->no_tlp }}</td>
                                <td>{{ Str::limit($item->alamat, 50) }}</td>
                                <td>
                                    <span class="badge px-3 py-2 fw-normal"
                                        style="background: rgba(30, 60, 114, 0.1); color: #1e3c72;">
                                        {{ $item->kategori }}
                                    </span>
                                </td>
                                <td>
                                    <div class="d-flex gap-2 justify-content-center">
                                        <a href="{{ route('perusahaan.show', $item) }}" class="btn btn-sm rounded-circle"
                                            style="background: rgba(30, 60, 114, 0.1); color: #1e3c72; width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center;">
                                            <i class="fas fa-eye fa-sm"></i>
                                        </a>
                                        <a href="{{ route('perusahaan.edit', $item) }}" class="btn btn-sm rounded-circle"
                                            style="background: rgba(255, 193, 7, 0.1); color: #ffc107; width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center;">
                                            <i class="fas fa-edit fa-sm"></i>
                                        </a>
                                        <form action="{{ route('perusahaan.destroy', $item) }}" method="POST"
                                            class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm rounded-circle"
                                                style="background: rgba(220, 53, 69, 0.1); color: #dc3545; width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center; border: none;"
                                                onclick="return confirm('Yakin hapus data ini?')" title="Hapus">
                                                <i class="fas fa-trash fa-sm"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <i class="fas fa-building fa-3x text-muted mb-3 d-block"></i>
                                    <p class="text-muted mb-0">Belum ada data perusahaan</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if ($perusahaans->hasPages())
            <div class="card-footer bg-transparent border-0 pb-4 px-4">
                {{ $perusahaans->appends(request()->query())->links() }}
            </div>
        @endif
    </div>

    <div class="modal fade" id="modalTambah" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header" style="background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);">
                    <h5 class="modal-title text-white">
                        <i class="fas fa-plus-circle me-2"></i> Tambah Perusahaan
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('perusahaan.store') }}" method="POST">
                    @csrf
                    <div class="modal-body p-4">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nama Perusahaan <span
                                    class="text-danger">*</span></label>
                            <input type="text" name="nama_perusahaan" class="form-control rounded-3" required>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">No. Telepon <span
                                        class="text-danger">*</span></label>
                                <input type="text" name="no_tlp" class="form-control rounded-3" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Kategori <span class="text-danger">*</span></label>
                                <input type="text" name="kategori" class="form-control rounded-3"
                                    placeholder="Contoh: Otomotif, Makanan, Farmasi, dll" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Alamat <span class="text-danger">*</span></label>
                            <textarea name="alamat" class="form-control rounded-3" rows="2" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Link Google Maps</label>
                            <input type="url" name="gmaps_url" class="form-control rounded-3"
                                placeholder="https://maps.google.com/...">
                        </div>
                    </div>
                    <div class="modal-footer border-0 pt-0 pb-4 px-4">
                        <button type="button" class="btn btn-outline-secondary rounded-pill px-4"
                            data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary rounded-pill px-4">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
