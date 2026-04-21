@extends('layouts.app')

@section('title', 'Detail Perusahaan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3><i class="fas fa-info-circle me-2"></i> Detail Perusahaan</h3>
    <div>
        <div class="d-flex justify-content-between align-items-center mb-4">
    <h3><i class="fas fa-info-circle me-2"></i> Detail Perusahaan</h3>
    <div>
        <a href="{{ route('pdf.single', $perusahaan) }}" class="btn btn-success">
            <i class="fas fa-print me-2"></i> Cetak PDF
        </a>
        <a href="{{ route('perusahaan.edit', $perusahaan) }}" class="btn btn-warning">
            <i class="fas fa-edit me-2"></i> Edit
        </a>
        <a href="{{ route('perusahaan.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i> Kembali
        </a>
    </div>
</div>
    </div>
</div>

<div class="card-custom">
    <div class="card-header">
        <i class="fas fa-building me-2"></i> Informasi Perusahaan
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <table class="table table-bordered">
                    <tr><th width="35%">Nama Perusahaan</th><td>{{ $perusahaan->nama_perusahaan }}</td></tr>
                    <tr><th>No. Telepon</th><td>{{ $perusahaan->no_tlp }}</td></tr>
                    <tr><th>Alamat</th><td>{{ $perusahaan->alamat }}</td></tr>
                </table>
            </div>
            <div class="col-md-6">
                <table class="table table-bordered">
                    <tr><th width="35%">Kategori</th><td><span class="badge-status badge-{{ strtolower($perusahaan->kategori) }}">{{ $perusahaan->kategori }}</span></td></tr>
                    <tr><th>Status</th><td><span class="badge-status {{ $perusahaan->status == 'Prospek' ? 'badge-prospek' : ($perusahaan->status == 'Non Prospek' ? 'badge-non-prospek' : 'badge-closing') }}">{{ $perusahaan->status ?? 'Belum Ditentukan' }}</span></td></tr>
                    @if($perusahaan->gmaps_url)
                    <tr><th>Google Maps</th><td><a href="{{ $perusahaan->gmaps_url }}" target="_blank">Lihat Lokasi</a></td></tr>
                    @endif
                </table>
            </div>
        </div>
    </div>
</div>

<div class="card-custom mt-4">
    <div class="card-header">
        <i class="fas fa-tag me-2"></i> Ubah Status Promosi
    </div>
    <div class="card-body">
        <form action="{{ route('perusahaan.setStatus', $perusahaan) }}" method="POST">
            @csrf
            <div class="row">
                <div class="col-md-3">
                    <select name="status" class="form-select" id="statusSelect" required>
                        <option value="">Pilih Status</option>
                        <option value="Prospek">Prospek</option>
                        <option value="Non Prospek">Non Prospek</option>
                        <option value="Closing">Closing</option>
                    </select>
                </div>
                <div class="col-md-4" id="formProspek" style="display:none">
                    <input type="text" name="keterangan" class="form-control" placeholder="Keterangan Prospek">
                </div>
                <div class="col-md-4" id="formNonProspek" style="display:none">
                    <input type="text" name="alasan" class="form-control" placeholder="Alasan Non Prospek">
                </div>
                <div class="col-md-4" id="formClosing" style="display:none">
                    <input type="text" name="produk_dibeli" class="form-control" placeholder="Produk Dibeli">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">Simpan Status</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
document.getElementById('statusSelect').addEventListener('change', function() {
    document.getElementById('formProspek').style.display = this.value == 'Prospek' ? 'block' : 'none';
    document.getElementById('formNonProspek').style.display = this.value == 'Non Prospek' ? 'block' : 'none';
    document.getElementById('formClosing').style.display = this.value == 'Closing' ? 'block' : 'none';
});
</script>
@endsection