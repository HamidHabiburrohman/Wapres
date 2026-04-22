@extends('layouts.app')

@section('title', 'Input Data Closing')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="m-0 fw-semibold">
            <i class="fas fa-handshake me-2 text-warning"></i> Input Data Closing
        </h3>
        <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary rounded-pill px-3">
            <i class="fas fa-arrow-left me-2"></i> Kembali
        </a>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-transparent border-0 pt-4 px-4">
            <h6 class="m-0 fw-semibold">
                <i class="fas fa-plus-circle me-2 text-warning"></i> Form Input Closing
            </h6>
        </div>
        <div class="card-body p-4">
            <form action="{{ route('closing.store') }}" method="POST">
                @csrf
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label fw-semibold">Pilih Perusahaan <span class="text-danger">*</span></label>
                        <select name="id_perusahaan" class="form-select rounded-3" required>
                            <option value="">-- Pilih Perusahaan --</option>
                            @foreach ($perusahaans as $item)
                                <option value="{{ $item->id }}">{{ $item->nama_perusahaan }} ({{ $item->kategori }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Tanggal Pembelian <span class="text-danger">*</span></label>
                        <input type="date" name="tanggal_pembelian" class="form-control rounded-3"
                            value="{{ date('Y-m-d') }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Tanggal Pengiriman</label>
                        <input type="date" name="tanggal_pengiriman" class="form-control rounded-3">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Produk yang Dibeli <span class="text-danger">*</span></label>
                        <input type="text" name="produk_dibeli" class="form-control rounded-3"
                            placeholder="Contoh: Mesin X-1000, Alat Lab, dll" required>
                    </div>
                </div>
                <div class="d-flex justify-content-end gap-2 mt-4 pt-2">
                    <button type="reset" class="btn btn-outline-secondary rounded-pill px-4">Reset</button>
                    <button type="submit" class="btn btn-warning rounded-pill px-4">
                        <i class="fas fa-save me-2"></i> Simpan Closing
                    </button>
                </div>
            </form>
        </div>
    </div>

    @if (isset($closingData) && $closingData->count() > 0)
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-transparent border-0 pt-4 px-4">
                <h6 class="m-0 fw-semibold">
                    <i class="fas fa-list me-2 text-warning"></i> Daftar Perusahaan Closing
                </h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th width="50" class="ps-4">No</th>
                                <th>Nama Perusahaan</th>
                                <th>Kategori</th>
                                <th>Tgl Pembelian</th>
                                <th>Tgl Pengiriman</th>
                                <th>Produk Dibeli</th>
                                <th width="80" class="pe-4 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($closingData as $item)
                                <tr>
                                    <td class="ps-4">{{ $loop->iteration }}</td>
                                    <td><strong>{{ $item->perusahaan->nama_perusahaan }}</strong></td>
                                    <td>
                                        <span class="badge px-3 py-2 fw-normal"
                                            style="background: rgba(30, 60, 114, 0.1); color: #1e3c72;">
                                            {{ $item->perusahaan->kategori }}
                                        </span>
                                    </td>
                                    <td>{{ $item->tanggal_pembelian->format('d/m/Y') }}</td>
                                    <td>{{ $item->tanggal_pengiriman ? $item->tanggal_pengiriman->format('d/m/Y') : '-' }}
                                    </td>
                                    <td>{{ $item->produk_dibeli }}</td>
                                    <td class="pe-4 text-center">
                                        <form action="{{ route('closing.destroy', $item) }}" method="POST"
                                            class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm rounded-circle"
                                                style="background: rgba(220, 53, 69, 0.1); color: #dc3545; width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center; border: none;"
                                                onclick="return confirm('Yakin hapus?')">
                                                <i class="fas fa-trash fa-sm"></i>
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
    @endif
@endsection
