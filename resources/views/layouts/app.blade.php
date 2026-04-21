<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Sistem Promosi - PT VALTEKINDO</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        /* SIDEBAR */
        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            height: 100vh;
            width: 280px;
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            color: white;
            transition: all 0.3s;
            z-index: 1000;
            overflow-y: auto;
        }
        
        .sidebar-header {
            padding: 25px 20px;
            text-align: center;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        
        .sidebar-header img {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            background: white;
            padding: 10px;
            margin-bottom: 10px;
        }
        
        .sidebar-header h4 {
            font-size: 18px;
            margin: 10px 0 5px;
            font-weight: 600;
        }
        
        .sidebar-header small {
            font-size: 11px;
            opacity: 0.7;
        }
        
        .nav-section {
            padding: 15px 20px 5px;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 2px;
            opacity: 0.5;
            font-weight: 600;
        }
        
        .sidebar .nav-link {
            color: rgba(255,255,255,0.8);
            padding: 12px 20px;
            margin: 4px 15px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            transition: all 0.3s;
        }
        
        .sidebar .nav-link:hover {
            background: rgba(255,255,255,0.15);
            color: white;
            transform: translateX(5px);
        }
        
        .sidebar .nav-link.active {
            background: rgba(255,255,255,0.2);
            color: white;
        }
        
        .sidebar .nav-link i {
            width: 22px;
            font-size: 16px;
            text-align: center;
        }
        
        /* MAIN CONTENT */
        .main-content {
            margin-left: 280px;
            min-height: 100vh;
            background: #f4f6f9;
        }
        
        /* NAVBAR TOP */
        .navbar-top {
            background: white;
            padding: 15px 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 999;
        }
        
        .navbar-top h4 {
            margin: 0;
            font-size: 20px;
            font-weight: 600;
            color: #1e3c72;
        }
        
        .user-dropdown {
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px 15px;
            border-radius: 30px;
            background: #f0f2f5;
        }
        
        .user-dropdown i:first-child {
            font-size: 28px;
            color: #1e3c72;
        }
        
        .user-dropdown span {
            font-weight: 500;
            color: #333;
        }
        
        /* CONTENT WRAPPER */
        .content-wrapper {
            padding: 25px;
        }
        
        /* CARDS */
        .card-stats {
            border: none;
            border-radius: 15px;
            transition: transform 0.3s, box-shadow 0.3s;
            cursor: pointer;
            overflow: hidden;
        }
        
        .card-stats:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }
        
        .card-stats .card-body {
            padding: 20px;
        }
        
        .card-custom {
            border: none;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            margin-bottom: 25px;
            background: white;
        }
        
        .card-custom .card-header {
            background: white;
            border-bottom: 1px solid #eee;
            padding: 15px 20px;
            border-radius: 15px 15px 0 0;
            font-weight: 600;
            font-size: 16px;
        }
        
        /* BADGES */
        .badge-status {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 500;
        }
        .badge-prospek { background: #28a745; color: white; }
        .badge-non-prospek { background: #dc3545; color: white; }
        .badge-closing { background: #ffc107; color: #333; }
        .badge-admin { background: #17a2b8; color: white; }
        .badge-pertambangan { background: #fd7e14; color: white; }
        .badge-plastik { background: #20c997; color: white; }
        
        /* TABLES */
        .table-custom {
            width: 100%;
            border-collapse: collapse;
        }
        .table-custom th {
            background: #f8f9fa;
            padding: 12px 15px;
            font-weight: 600;
            font-size: 13px;
        }
        .table-custom td {
            padding: 12px 15px;
            vertical-align: middle;
            font-size: 13px;
        }
        
        /* BUTTONS */
        .btn-sm {
            padding: 5px 10px;
            font-size: 12px;
        }
        
        /* RESPONSIVE */
        @media (max-width: 768px) {
            .sidebar { width: 70px; }
            .sidebar .nav-link span, 
            .sidebar-header h4, 
            .sidebar-header small, 
            .nav-section { display: none; }
            .main-content { margin-left: 70px; }
            .sidebar .nav-link { justify-content: center; }
            .sidebar .nav-link i { margin: 0; }
        }
    </style>
    @stack('styles')
</head>
<body>
    <!-- SIDEBAR -->
    <div class="sidebar">
        <div class="sidebar-header">
            <img src="https://ui-avatars.com/api/?background=ffffff&color=1e3c72&name=VGI" alt="Logo">
            <h4>PT VALTEKINDO</h4>
            <small>Global Intertek</small>
        </div>
        
        <div class="nav-section">MAIN MENU</div>
        <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="fas fa-tachometer-alt"></i> <span>Dashboard</span>
        </a>
        <a href="{{ route('perusahaan.index') }}" class="nav-link {{ request()->routeIs('perusahaan.*') ? 'active' : '' }}">
            <i class="fas fa-building"></i> <span>Data Perusahaan</span>
        </a>
        
        <div class="nav-section">INPUT DATA</div>
        <a href="{{ route('input.prospek') }}" class="nav-link">
            <i class="fas fa-chart-line"></i> <span>Input Prospek</span>
        </a>
        <a href="{{ route('input.nonprospek') }}" class="nav-link">
            <i class="fas fa-chart-line"></i> <span>Input Non Prospek</span>
        </a>
        <a href="{{ route('input.closing') }}" class="nav-link">
            <i class="fas fa-handshake"></i> <span>Input Closing</span>
        </a>

        <div class="nav-section">LAPORAN PDF</div>
<a href="{{ route('pdf.perusahaan') }}" class="nav-link">
    <i class="fas fa-print"></i> <span>Cetak Semua</span>
</a>
<a href="{{ route('pdf.prospek') }}" class="nav-link">
    <i class="fas fa-chart-line"></i> <span>Cetak Prospek</span>
</a>
<a href="{{ route('pdf.nonprospek') }}" class="nav-link">
    <i class="fas fa-chart-line"></i> <span>Cetak Non Prospek</span>
</a>
<a href="{{ route('pdf.closing') }}" class="nav-link">
    <i class="fas fa-handshake"></i> <span>Cetak Closing</span>
</a>
    </div>
    
    <!-- MAIN CONTENT -->
    <div class="main-content">
        <!-- NAVBAR TOP -->
        <div class="navbar-top">
            <h4>@yield('title')</h4>
            <div class="dropdown user-dropdown">
                <i class="fas fa-user-circle"></i>
                <span>{{ Auth::user()->name }}</span>
                <i class="fas fa-chevron-down small"></i>
                <div class="dropdown-menu dropdown-menu-end">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="dropdown-item">
                            <i class="fas fa-sign-out-alt me-2"></i> Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
        
        <!-- CONTENT -->
        <div class="content-wrapper">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            
            @yield('content')
        </div>
    </div>
    
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Dropdown toggle
        document.querySelector('.user-dropdown')?.addEventListener('click', function(e) {
            e.stopPropagation();
            this.querySelector('.dropdown-menu').classList.toggle('show');
        });
        window.addEventListener('click', function() {
            document.querySelectorAll('.dropdown-menu.show').forEach(menu => menu.classList.remove('show'));
        });
    </script>
    @stack('scripts')
</body>
</html>