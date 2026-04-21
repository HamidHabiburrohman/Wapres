@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<!-- Header Welcome -->
<div class="welcome-card mb-4">
    <div class="card bg-gradient-primary text-white border-0" style="background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="mb-1">Selamat Datang, {{ Auth::user()->name }}!</h4>
                    <p class="mb-0 opacity-75">Sistem Otomatisasi Input Data Perusahaan PT VALTEKINDO Global Intertek</p>
                </div>
                <div class="dropdown">
                    <button class="btn btn-light dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        <i class="fas fa-print me-2"></i> Cetak Laporan
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="{{ route('pdf.perusahaan') }}">
                            <i class="fas fa-building me-2"></i> Semua Perusahaan
                        </a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="{{ route('pdf.prospek') }}">
                            <i class="fas fa-chart-line text-success me-2"></i> Data Prospek
                        </a></li>
                        <li><a class="dropdown-item" href="{{ route('pdf.nonprospek') }}">
                            <i class="fas fa-chart-line text-danger me-2"></i> Data Non Prospek
                        </a></li>
                        <li><a class="dropdown-item" href="{{ route('pdf.closing') }}">
                            <i class="fas fa-handshake text-warning me-2"></i> Data Closing
                        </a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Statistik Cards -->
<div class="row">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2" style="border-left: 4px solid #1e3c72;">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                            <i class="fas fa-building me-1"></i> Total Perusahaan
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalPerusahaan ?? 0 }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-building fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2" style="border-left: 4px solid #28a745;">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                            <i class="fas fa-chart-line me-1"></i> Prospek
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalProspek ?? 0 }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-chart-line fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-danger shadow h-100 py-2" style="border-left: 4px solid #dc3545;">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                            <i class="fas fa-chart-line me-1"></i> Non Prospek
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalNonProspek ?? 0 }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-chart-line fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-warning shadow h-100 py-2" style="border-left: 4px solid #ffc107;">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                            <i class="fas fa-handshake me-1"></i> Closing
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalClosing ?? 0 }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-handshake fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Grafik Bulanan -->
<div class="row mb-4">
    <div class="col-md-8">
        <div class="card shadow">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-chart-line me-2"></i> Grafik Aktivitas Promosi Bulanan
                </h6>
            </div>
            <div class="card-body">
                <canvas id="chartBulanan" style="height: 300px; width: 100%;"></canvas>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-chart-pie me-2"></i> Status Promosi
                </h6>
            </div>
            <div class="card-body">
                <canvas id="chartStatus" style="height: 250px; width: 100%;"></canvas>
                <div class="mt-3 text-center">
                    <div class="row">
                        <div class="col-4">
                            <span class="badge bg-success px-3 py-2">Prospek<br>{{ $totalProspek ?? 0 }}</span>
                        </div>
                        <div class="col-4">
                            <span class="badge bg-danger px-3 py-2">Non Prospek<br>{{ $totalNonProspek ?? 0 }}</span>
                        </div>
                        <div class="col-4">
                            <span class="badge bg-warning px-3 py-2 text-dark">Closing<br>{{ $totalClosing ?? 0 }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Data Perusahaan Terbaru -->
<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-primary">
            <i class="fas fa-building me-2"></i> Data Perusahaan Terbaru
        </h6>
        <a href="{{ route('perusahaan.index') }}" class="btn btn-sm btn-primary">
            <i class="fas fa-arrow-right me-1"></i> Lihat Semua
        </a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="bg-light">
                    <tr>
                        <th width="50">No</th>
                        <th>Nama Perusahaan</th>
                        <th>No. Telepon</th>
                        <th>Alamat</th>
                        <th>Kategori</th>
                        <th>Status</th>
                        <th width="80">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse(($perusahaanTerbaru ?? []) as $item)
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
                        <td>{{ Str::limit($item->alamat, 40) }}</td>
                        <td>
                            <span class="badge bg-info text-white">{{ $item->kategori }}</span>
                        </td>
                        <td>
                            @php
                                $status = $item->status ?? 'Belum';
                                $badgeClass = match($status) {
                                    'Prospek' => 'bg-success',
                                    'Non Prospek' => 'bg-danger',
                                    'Closing' => 'bg-warning text-dark',
                                    default => 'bg-secondary'
                                };
                            @endphp
                            <span class="badge {{ $badgeClass }}">{{ $status }}</span>
                        </td>
                        <td>
                            <a href="{{ route('perusahaan.show', $item) }}" class="btn btn-sm btn-info">
                                <i class="fas fa-eye"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-4">
                            <i class="fas fa-building fa-3x text-muted mb-2 d-block"></i>
                            Belum ada data perusahaan
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Script untuk Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Grafik Bulanan
    const ctxBulanan = document.getElementById('chartBulanan').getContext('2d');
    new Chart(ctxBulanan, {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
            datasets: [
                {
                    label: 'Prospek',
                    data: {{ json_encode($grafikProspek ?? array_fill(0, 12, 0)) }},
                    borderColor: '#28a745',
                    backgroundColor: 'rgba(40, 167, 69, 0.1)',
                    tension: 0.4,
                    fill: true
                },
                {
                    label: 'Non Prospek',
                    data: {{ json_encode($grafikNonProspek ?? array_fill(0, 12, 0)) }},
                    borderColor: '#dc3545',
                    backgroundColor: 'rgba(220, 53, 69, 0.1)',
                    tension: 0.4,
                    fill: true
                },
                {
                    label: 'Closing',
                    data: {{ json_encode($grafikClosing ?? array_fill(0, 12, 0)) }},
                    borderColor: '#ffc107',
                    backgroundColor: 'rgba(255, 193, 7, 0.1)',
                    tension: 0.4,
                    fill: true
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'top',
                },
                title: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    }
                }
            }
        }
    });

    // Grafik Status (Donut)
    const ctxStatus = document.getElementById('chartStatus').getContext('2d');
    new Chart(ctxStatus, {
        type: 'doughnut',
        data: {
            labels: ['Prospek', 'Non Prospek', 'Closing'],
            datasets: [{
                data: [{{ $totalProspek ?? 0 }}, {{ $totalNonProspek ?? 0 }}, {{ $totalClosing ?? 0 }}],
                backgroundColor: ['#28a745', '#dc3545', '#ffc107'],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });
</script>
@endsection