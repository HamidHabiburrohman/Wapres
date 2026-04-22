@extends('layouts.app')

@section('title', 'Detail Perusahaan')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="m-0 fw-semibold">
            <i class="fas fa-info-circle me-2" style="color: #1e3c72;"></i> Detail Perusahaan
        </h3>
        <div class="d-flex gap-2">
            <a href="{{ route('pdf.single', $perusahaan) }}" class="btn btn-outline-success rounded-pill px-3">
                <i class="fas fa-print me-2"></i> Cetak PDF
            </a>
            <a href="{{ route('perusahaan.edit', $perusahaan) }}" class="btn btn-outline-warning rounded-pill px-3">
                <i class="fas fa-edit me-2"></i> Edit
            </a>
            <a href="{{ route('perusahaan.index') }}" class="btn btn-outline-secondary rounded-pill px-3">
                <i class="fas fa-arrow-left me-2"></i> Kembali
            </a>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-transparent border-0 pt-4 px-4">
                    <h6 class="m-0 fw-semibold">
                        <i class="fas fa-building me-2" style="color: #1e3c72;"></i> Informasi Perusahaan
                    </h6>
                </div>
                <div class="card-body p-4 pt-0">
                    <div class="mb-3 pb-2 border-bottom">
                        <small class="text-muted d-block mb-1">Nama Perusahaan</small>
                        <strong class="fs-5">{{ $perusahaan->nama_perusahaan }}</strong>
                    </div>
                    <div class="mb-3 pb-2 border-bottom">
                        <small class="text-muted d-block mb-1">No. Telepon</small>
                        <strong>{{ $perusahaan->no_tlp }}</strong>
                    </div>
                    <div class="mb-3 pb-2 border-bottom">
                        <small class="text-muted d-block mb-1">Alamat</small>
                        <strong>{{ $perusahaan->alamat }}</strong>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-transparent border-0 pt-4 px-4">
                    <h6 class="m-0 fw-semibold">
                        <i class="fas fa-tag me-2" style="color: #1e3c72;"></i> Kategori & Status
                    </h6>
                </div>
                <div class="card-body p-4 pt-0">
                    <div class="mb-3 pb-2 border-bottom">
                        <small class="text-muted d-block mb-1">Kategori</small>
                        <span class="badge px-3 py-2 fw-normal" style="background: rgba(30, 60, 114, 0.1); color: #1e3c72;">
                            {{ $perusahaan->kategori }}
                        </span>
                    </div>
                    <div class="mb-3 pb-2 border-bottom">
                        <small class="text-muted d-block mb-1">Status Promosi</small>
                        @php
                            $status = $perusahaan->status ?? 'Belum Ditentukan';
                            $statusStyle = match ($status) {
                                'Prospek' => 'background: rgba(40, 167, 69, 0.1); color: #28a745;',
                                'Non Prospek' => 'background: rgba(220, 53, 69, 0.1); color: #dc3545;',
                                'Closing' => 'background: rgba(255, 193, 7, 0.1); color: #ffc107;',
                                default => 'background: rgba(108, 117, 125, 0.1); color: #6c757d;',
                            };
                        @endphp
                        <span class="badge px-3 py-2 fw-normal" style="{{ $statusStyle }}">
                            {{ $status }}
                        </span>
                    </div>
                    @if ($perusahaan->gmaps_url)
                        <div class="mb-3 pb-2 border-bottom">
                            <small class="text-muted d-block mb-1">Google Maps</small>
                            <a href="{{ $perusahaan->gmaps_url }}" target="_blank" class="text-decoration-none">
                                <i class="fas fa-map-marker-alt me-1"></i> Lihat Lokasi
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-transparent border-0 pt-4 px-4">
                    <h6 class="m-0 fw-semibold">
                        <i class="fas fa-exchange-alt me-2" style="color: #1e3c72;"></i> Ubah Status Promosi
                    </h6>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('perusahaan.setStatus', $perusahaan) }}" method="POST">
                        @csrf
                        <div class="row g-3 align-items-end">
                            <div class="col-md-3">
                                <label class="form-label fw-semibold">Pilih Status</label>
                                <select name="status" class="form-select rounded-3" id="statusSelect" required>
                                    <option value="">-- Pilih Status --</option>
                                    <option value="Prospek">Prospek</option>
                                    <option value="Non Prospek">Non Prospek</option>
                                    <option value="Closing">Closing</option>
                                </select>
                            </div>
                            <div class="col-md-4" id="formProspek" style="display:none">
                                <label class="form-label fw-semibold">Keterangan Prospek</label>
                                <input type="text" name="keterangan" class="form-control rounded-3"
                                    placeholder="Masukkan keterangan...">
                            </div>
                            <div class="col-md-4" id="formNonProspek" style="display:none">
                                <label class="form-label fw-semibold">Alasan Non Prospek</label>
                                <input type="text" name="alasan" class="form-control rounded-3"
                                    placeholder="Masukkan alasan...">
                            </div>
                            <div class="col-md-4" id="formClosing" style="display:none">
                                <label class="form-label fw-semibold">Produk Dibeli</label>
                                <input type="text" name="produk_dibeli" class="form-control rounded-3"
                                    placeholder="Masukkan produk...">
                            </div>
                            <div class="col-md-2">
                                <button type="submit" class="btn btn-primary rounded-pill px-4 w-100">
                                    <i class="fas fa-save me-2"></i> Simpan
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('statusSelect').addEventListener('change', function() {
            const value = this.value;
            document.getElementById('formProspek').style.display = value === 'Prospek' ? 'block' : 'none';
            document.getElementById('formNonProspek').style.display = value === 'Non Prospek' ? 'block' : 'none';
            document.getElementById('formClosing').style.display = value === 'Closing' ? 'block' : 'none';
        });
    </script>
@endsection
