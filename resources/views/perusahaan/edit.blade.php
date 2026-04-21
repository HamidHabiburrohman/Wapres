@extends('layouts.app')

@section('title', 'Edit Perusahaan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3><i class="fas fa-edit me-2"></i> Edit Data Perusahaan</h3>
    <a href="{{ route('perusahaan.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-2"></i> Kembali
    </a>
</div>

<div class="card-custom">
    <div class="card-header">
        <i class="fas fa-building me-2"></i> Form Edit Perusahaan
    </div>
    <div class="card-body">
        <form action="{{ route('perusahaan.update', $perusahaan) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="row">
                <div class="col-md-12 mb-3">
                    <label for="nama_perusahaan" class="form-label">Nama Perusahaan <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('nama_perusahaan') is-invalid @enderror" 
                           id="nama_perusahaan" name="nama_perusahaan" value="{{ old('nama_perusahaan', $perusahaan->nama_perusahaan) }}" required>
                    @error('nama_perusahaan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="no_tlp" class="form-label">No. Telepon <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('no_tlp') is-invalid @enderror" 
                           id="no_tlp" name="no_tlp" value="{{ old('no_tlp', $perusahaan->no_tlp) }}" required>
                    @error('no_tlp')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="kategori" class="form-label">Kategori <span class="text-danger">*</span></label>
                    <select class="form-select @error('kategori') is-invalid @enderror" id="kategori" name="kategori" required>
                        <option value="Admin" {{ old('kategori', $perusahaan->kategori) == 'Admin' ? 'selected' : '' }}>Admin</option>
                        <option value="Pertambangan" {{ old('kategori', $perusahaan->kategori) == 'Pertambangan' ? 'selected' : '' }}>Pertambangan</option>
                        <option value="Plastik" {{ old('kategori', $perusahaan->kategori) == 'Plastik' ? 'selected' : '' }}>Plastik</option>
                    </select>
                    @error('kategori')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12 mb-3">
                    <label for="alamat" class="form-label">Alamat <span class="text-danger">*</span></label>
                    <textarea class="form-control @error('alamat') is-invalid @enderror" 
                              id="alamat" name="alamat" rows="3" required>{{ old('alamat', $perusahaan->alamat) }}</textarea>
                    @error('alamat')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12 mb-3">
                    <label for="gmaps_url" class="form-label">Link Google Maps</label>
                    <input type="url" class="form-control @error('gmaps_url') is-invalid @enderror" 
                           id="gmaps_url" name="gmaps_url" value="{{ old('gmaps_url', $perusahaan->gmaps_url) }}" 
                           placeholder="https://maps.google.com/...">
                    @error('gmaps_url')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('perusahaan.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-2"></i> Update
                </button>
            </div>
        </form>
    </div>
</div>
@endsection