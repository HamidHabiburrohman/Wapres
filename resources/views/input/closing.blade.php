@extends('layouts.app')

@section('title', 'Input Data Closing')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3><i class="fas fa-handshake me-2 text-warning"></i> Input Data Closing</h3>
    <a href="{{ route('dashboard') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-2"></i> Kembali
    </a>
</div>

<div class="card-custom">
    <div class="card-header bg-warning text-dark">
        <i class="fas fa-plus-circle me-2"></i> Form Input Closing
    </div>
    <div class="card-body">
        <form action="{{ route('closing.store') }}" method="POST">
            @csrf
            <div class="row">
                <div class="col-md-12 mb-3">
                    <label class="form-label">Pilih Perusahaan <span class="text-danger">*</span></label>
                    <select name="id_perusahaan" class="form-select" required>
                        <option value="">-- Pilih Perusahaan --</option>
                        @foreach($perusahaans as $item)
                        <option value="{{ $item->id }}">{{ $item->nama_perusahaan }} ({{ $item->kategori }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Tanggal Pembelian <span class="text-danger">*</span></label>
                    <input type="date" name="tanggal_pembelian" class="form-control" value="{{ date('Y-m-d') }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Tanggal Pengiriman</label>
                    <input type="date" name="tanggal_pengiriman" class="form-control">
                </div>
                <div class="col-12 mb-3">
                    <label class="form-label">Produk yang Dibeli <span class="text-danger">*</span></label>
                    <input type="text" name="produk_dibeli" class="form-control" placeholder="Contoh: Mesin X-1000, Alat Lab, dll" required>
                </div>
            </div>
            <div class="d-flex justify-content-end">
                <button type="reset" class="btn btn-secondary me-2">Reset</button>
                <button type="submit" class="btn btn-warning">
                    <i class="fas fa-save me-2"></i> Simpan Closing
                </button>
            </div>
        </form>
    </div>
</div>

<div class="card-custom mt-4">
    <div class="card-header bg-warning text-dark">
        <i class="fas fa-list me-2"></i> Daftar Perusahaan Closing
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-custom table-hover mb-0">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Perusahaan</th>
                        <th>Kategori</th>
                        <th>Tgl Pembelian</th>
                        <th>Tgl Pengiriman</th>
                        <th>Produk Dibeli</th>
                        <th width="80">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($closingData as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->perusahaan->nama_perusahaan }}</td>
                        <td><span class="badge-status bg-info text-white">{{ $item->perusahaan->kategori }}</span></td>
                        <td>{{ $item->tanggal_pembelian->format('d/m/Y') }}</td>
                        <td>{{ $item->tanggal_pengiriman ? $item->tanggal_pengiriman->format('d/m/Y') : '-' }}</td>
                        <td>{{ $item->produk_dibeli }}</td>
                        <td>
                            <form action="{{ route('closing.destroy', $item) }}" method="POST">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus?')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection