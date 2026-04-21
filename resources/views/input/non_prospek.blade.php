@extends('layouts.app')

@section('title', 'Input Data Non Prospek')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3><i class="fas fa-chart-line me-2 text-danger"></i> Input Data Non Prospek</h3>
    <a href="{{ route('dashboard') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-2"></i> Kembali
    </a>
</div>

<div class="card-custom">
    <div class="card-header bg-danger text-white">
        <i class="fas fa-plus-circle me-2"></i> Form Input Non Prospek
    </div>
    <div class="card-body">
        <form action="{{ route('nonprospek.store') }}" method="POST">
            @csrf
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Pilih Perusahaan <span class="text-danger">*</span></label>
                    <select name="id_perusahaan" class="form-select" required>
                        <option value="">-- Pilih Perusahaan --</option>
                        @foreach($perusahaans as $item)
                        <option value="{{ $item->id }}">{{ $item->nama_perusahaan }} ({{ $item->kategori }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Tanggal Non Prospek <span class="text-danger">*</span></label>
                    <input type="date" name="tanggal_non_prospek" class="form-control" value="{{ date('Y-m-d') }}" required>
                </div>
                <div class="col-12 mb-3">
                    <label class="form-label">Alasan</label>
                    <textarea name="alasan" class="form-control" rows="4" placeholder="Isi alasan non prospek..."></textarea>
                </div>
            </div>
            <div class="d-flex justify-content-end">
                <button type="reset" class="btn btn-secondary me-2">Reset</button>
                <button type="submit" class="btn btn-danger">
                    <i class="fas fa-save me-2"></i> Simpan Non Prospek
                </button>
            </div>
        </form>
    </div>
</div>

@if(isset($nonProspekData) && $nonProspekData->count() > 0)
<div class="card-custom mt-4">
    <div class="card-header bg-danger text-white">
        <i class="fas fa-list me-2"></i> Daftar Perusahaan Non Prospek
    </div>
    <div class="card-body p-0">
        <table class="table table-custom table-hover mb-0">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Perusahaan</th>
                    <th>Kategori</th>
                    <th>Tanggal</th>
                    <th>Alasan</th>
                    <th width="80">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($nonProspekData as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->perusahaan->nama_perusahaan }}</td>
                    <td><span class="badge-status badge-{{ strtolower($item->perusahaan->kategori) }}">{{ $item->perusahaan->kategori }}</span></td>
                    <td>{{ $item->tanggal_non_prospek->format('d/m/Y') }}</td>
                    <td>{{ Str::limit($item->alasan, 50) }}</td>
                    <td>
                        <form action="{{ route('nonprospek.destroy', $item) }}" method="POST" class="d-inline">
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
@endif
@endsection