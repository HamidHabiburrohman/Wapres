@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="welcome-card mb-4">
        <div class="card bg-gradient-primary text-white border-0"
            style="background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="mb-1 fw-light">Selamat Datang, {{ Auth::user()->name }}!</h4>
                        <p class="mb-0 opacity-75 small">Sistem Otomatisasi Input Data Perusahaan PT VALTEKINDO Global
                            Intertek</p>
                    </div>
                    <div class="dropdown">
                        <button class="btn btn-light btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown">
                            <i class="fas fa-print me-2"></i> Cetak Laporan
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="{{ route('pdf.perusahaan') }}">
                                    <i class="far fa-building me-2"></i> Semua Perusahaan
                                </a></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li><a class="dropdown-item" href="{{ route('pdf.prospek') }}">
                                    <i class="far fa-chart-line text-success me-2"></i> Data Prospek
                                </a></li>
                            <li><a class="dropdown-item" href="{{ route('pdf.nonprospek') }}">
                                    <i class="far fa-chart-line text-danger me-2"></i> Data Non Prospek
                                </a></li>
                            <li><a class="dropdown-item" href="{{ route('pdf.closing') }}">
                                    <i class="far fa-handshake text-warning me-2"></i> Data Closing
                                </a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted small text-uppercase mb-1 fw-semibold">
                                <i class="far fa-building me-1"></i> Total Perusahaan
                            </p>
                            <h2 class="mb-0 fw-bold">{{ $totalPerusahaan ?? 0 }}</h2>
                        </div>
                        <div class="rounded-3 p-3" style="background: rgba(30, 60, 114, 0.1);">
                            <i class="far fa-building fa-2x" style="color: #1e3c72;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted small text-uppercase mb-1 fw-semibold">
                                <i class="far fa-chart-line me-1"></i> Prospek
                            </p>
                            <h2 class="mb-0 fw-bold">{{ $totalProspek ?? 0 }}</h2>
                        </div>
                        <div class="rounded-3 p-3" style="background: rgba(40, 167, 69, 0.1);">
                            <i class="far fa-chart-line fa-2x text-success"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted small text-uppercase mb-1 fw-semibold">
                                <i class="far fa-chart-line me-1"></i> Non Prospek
                            </p>
                            <h2 class="mb-0 fw-bold">{{ $totalNonProspek ?? 0 }}</h2>
                        </div>
                        <div class="rounded-3 p-3" style="background: rgba(220, 53, 69, 0.1);">
                            <i class="far fa-chart-line fa-2x text-danger"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted small text-uppercase mb-1 fw-semibold">
                                <i class="far fa-handshake me-1"></i> Closing
                            </p>
                            <h2 class="mb-0 fw-bold">{{ $totalClosing ?? 0 }}</h2>
                        </div>
                        <div class="rounded-3 p-3" style="background: rgba(255, 193, 7, 0.1);">
                            <i class="far fa-handshake fa-2x text-warning"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-7">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-transparent border-0 pt-4 px-4">
                    <h6 class="m-0 fw-semibold">
                        <i class="far fa-chart-line me-2" style="color: #1e3c72;"></i> Grafik Aktivitas Promosi Bulanan
                    </h6>
                </div>
                <div class="card-body p-4">
                    <canvas id="chartBulanan" style="height: 320px; width: 100%;"></canvas>
                </div>
            </div>
        </div>

        <div class="col-md-5">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-transparent border-0 pt-4 px-4">
                    <h6 class="m-0 fw-semibold">
                        <i class="far fa-chart-pie me-2" style="color: #1e3c72;"></i> Status Promosi
                    </h6>
                </div>
                <div class="card-body p-4">
                    <div class="row g-4 align-items-center">
                        <div class="col-md-6">
                            <div style="position: relative; height: 180px; width: 100%;">
                                <canvas id="chartStatus"></canvas>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex flex-column gap-3">
                                <div class="d-flex align-items-center justify-content-between p-3 rounded-3"
                                    style="background: rgba(40, 167, 69, 0.08);">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="rounded-circle p-2" style="background: rgba(40, 167, 69, 0.15);">
                                            <i class="fas fa-chart-line text-success"></i>
                                        </div>
                                        <div>
                                            <div class="small text-success fw-semibold text-uppercase">Prospek</div>
                                            <div class="fs-3 fw-bold text-success mb-0">{{ $totalProspek ?? 0 }}</div>
                                        </div>
                                    </div>
                                    <div class="text-success small fw-semibold">
                                        {{ $totalPerusahaan > 0 ? round(($totalProspek / $totalPerusahaan) * 100, 1) : 0 }}%
                                    </div>
                                </div>
                                <div class="d-flex align-items-center justify-content-between p-3 rounded-3"
                                    style="background: rgba(220, 53, 69, 0.08);">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="rounded-circle p-2" style="background: rgba(220, 53, 69, 0.15);">
                                            <i class="fas fa-chart-line text-danger"></i>
                                        </div>
                                        <div>
                                            <div class="small text-danger fw-semibold text-uppercase">Non Prospek</div>
                                            <div class="fs-3 fw-bold text-danger mb-0">{{ $totalNonProspek ?? 0 }}</div>
                                        </div>
                                    </div>
                                    <div class="text-danger small fw-semibold">
                                        {{ $totalPerusahaan > 0 ? round(($totalNonProspek / $totalPerusahaan) * 100, 1) : 0 }}%
                                    </div>
                                </div>
                                <div class="d-flex align-items-center justify-content-between p-3 rounded-3"
                                    style="background: rgba(255, 193, 7, 0.08);">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="rounded-circle p-2" style="background: rgba(255, 193, 7, 0.15);">
                                            <i class="fas fa-handshake text-warning"></i>
                                        </div>
                                        <div>
                                            <div class="small text-warning fw-semibold text-uppercase">Closing</div>
                                            <div class="fs-3 fw-bold text-warning mb-0">{{ $totalClosing ?? 0 }}</div>
                                        </div>
                                    </div>
                                    <div class="text-warning small fw-semibold">
                                        {{ $totalPerusahaan > 0 ? round(($totalClosing / $totalPerusahaan) * 100, 1) : 0 }}%
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-transparent border-0 pt-4 px-4 d-flex justify-content-between align-items-center">
            <h6 class="m-0 fw-semibold">
                <i class="far fa-building me-2" style="color: #1e3c72;"></i> Data Perusahaan Terbaru
            </h6>
            <a href="{{ route('perusahaan.index') }}" class="btn btn-sm btn-outline-primary rounded-pill">
                <i class="fas fa-arrow-right me-1"></i> Lihat Semua
            </a>
        </div>
        <div class="card-body p-4">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th width="50" class="text-muted small fw-semibold">No</th>
                            <th class="text-muted small fw-semibold">Nama Perusahaan</th>
                            <th class="text-muted small fw-semibold">No. Telepon</th>
                            <th class="text-muted small fw-semibold">Alamat</th>
                            <th class="text-muted small fw-semibold">Kategori</th>
                            <th class="text-muted small fw-semibold">Status</th>
                            <th width="80" class="text-muted small fw-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse(($perusahaanTerbaru ?? []) as $item)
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
                                <td>{{ Str::limit($item->alamat, 40) }}</td>
                                <td>
                                    <span class="badge px-3 py-2 fw-normal"
                                        style="background: rgba(30, 60, 114, 0.1); color: #1e3c72;">{{ $item->kategori }}</span>
                                </td>
                                <td>
                                    @php
                                        $status = $item->status ?? 'Belum';
                                        $badgeStyle = match ($status) {
                                            'Prospek' => 'background: rgba(40, 167, 69, 0.1); color: #28a745;',
                                            'Non Prospek' => 'background: rgba(220, 53, 69, 0.1); color: #dc3545;',
                                            'Closing' => 'background: rgba(255, 193, 7, 0.1); color: #ffc107;',
                                            default => 'background: rgba(108, 117, 125, 0.1); color: #6c757d;',
                                        };
                                    @endphp
                                    <span class="badge px-3 py-2 fw-normal"
                                        style="{{ $badgeStyle }}">{{ $status }}</span>
                                </td>
                                <td>
                                    <a href="{{ route('perusahaan.show', $item) }}" class="btn btn-sm rounded-circle"
                                        style="background: rgba(30, 60, 114, 0.1); color: #1e3c72;">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <i class="far fa-building fa-3x text-muted mb-3 d-block"></i>
                                    <p class="text-muted mb-0">Belum ada data perusahaan</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const ctxBulanan = document.getElementById('chartBulanan').getContext('2d');
            new Chart(ctxBulanan, {
                type: 'line',
                data: {
                    labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov',
                        'Des'
                    ],
                    datasets: [{
                            label: 'Prospek',
                            data: {{ json_encode($grafikProspek ?? array_fill(0, 12, 0)) }},
                            borderColor: '#28a745',
                            backgroundColor: 'rgba(40, 167, 69, 0.05)',
                            borderWidth: 2,
                            pointRadius: 3,
                            pointBackgroundColor: '#28a745',
                            pointBorderColor: '#fff',
                            pointBorderWidth: 1,
                            tension: 0.4,
                            fill: true
                        },
                        {
                            label: 'Non Prospek',
                            data: {{ json_encode($grafikNonProspek ?? array_fill(0, 12, 0)) }},
                            borderColor: '#dc3545',
                            backgroundColor: 'rgba(220, 53, 69, 0.05)',
                            borderWidth: 2,
                            pointRadius: 3,
                            pointBackgroundColor: '#dc3545',
                            pointBorderColor: '#fff',
                            pointBorderWidth: 1,
                            tension: 0.4,
                            fill: true
                        },
                        {
                            label: 'Closing',
                            data: {{ json_encode($grafikClosing ?? array_fill(0, 12, 0)) }},
                            borderColor: '#ffc107',
                            backgroundColor: 'rgba(255, 193, 7, 0.05)',
                            borderWidth: 2,
                            pointRadius: 3,
                            pointBackgroundColor: '#ffc107',
                            pointBorderColor: '#fff',
                            pointBorderWidth: 1,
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
                            labels: {
                                usePointStyle: true,
                                boxWidth: 8,
                                padding: 15
                            }
                        },
                        tooltip: {
                            mode: 'index',
                            intersect: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: 'rgba(0, 0, 0, 0.05)'
                            },
                            ticks: {
                                stepSize: 1,
                                precision: 0
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            }
                        }
                    }
                }
            });

            const ctxStatus = document.getElementById('chartStatus').getContext('2d');
            const totalProspek = {{ $totalProspek ?? 0 }};
            const totalNonProspek = {{ $totalNonProspek ?? 0 }};
            const totalClosing = {{ $totalClosing ?? 0 }};

            if (totalProspek === 0 && totalNonProspek === 0 && totalClosing === 0) {
                ctxStatus.font = '14px Inter, system-ui, sans-serif';
                ctxStatus.fillStyle = '#adb5bd';
                ctxStatus.textAlign = 'center';
                ctxStatus.fillText('Belum ada data', ctxStatus.canvas.width / 2, ctxStatus.canvas.height / 2);
            } else {
                new Chart(ctxStatus, {
                    type: 'doughnut',
                    data: {
                        labels: ['Prospek', 'Non Prospek', 'Closing'],
                        datasets: [{
                            data: [totalProspek, totalNonProspek, totalClosing],
                            backgroundColor: ['#28a745', '#dc3545', '#ffc107'],
                            borderWidth: 0,
                            hoverOffset: 8
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: true,
                        cutout: '55%',
                        plugins: {
                            legend: {
                                position: 'bottom',
                                labels: {
                                    usePointStyle: true,
                                    boxWidth: 8,
                                    padding: 10,
                                    font: {
                                        size: 10
                                    }
                                }
                            },
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        const label = context.label || '';
                                        const value = context.parsed || 0;
                                        const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                        const percent = total > 0 ? Math.round((value / total) * 100) :
                                            0;
                                        return `${label}: ${value} (${percent}%)`;
                                    }
                                }
                            }
                        }
                    }
                });
            }
        });
    </script>
@endsection
