{{-- 
    ============================================================
    Layout Utama Guru - SMPN KUTIME
    Template untuk halaman dashboard dan menu guru
    ============================================================
--}}

<!DOCTYPE html>
<html lang="id">
<head>
    {{-- Karakter encoding UTF-8 --}}
    <meta charset="UTF-8">
    {{-- Viewport responsif --}}
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    {{-- Judul halaman dinamis --}}
<title>@yield('title', 'Guru - SMPN_GOYAGE')</title>
    {{-- Bootstrap CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    {{-- Font Awesome --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* ============================================================
           MAIN LAYOUT STYLES
           ============================================================ */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f4f6f9;
            min-height: 100vh;
        }

        /* Sidebar Styles - Modern Gradient */
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(135deg, #0c0d0eb7 0%, #0b0a0c 100%);
            box-shadow: 4px 0 15px rgba(0, 0, 0, 0.1);
        }

        .sidebar .logo-area {
            padding: 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            background: rgba(0, 0, 0, 0.1);
        }

        .sidebar .logo-area img {
            width: 70px;
            height: 70px;
            object-fit: cover;
            border-radius: 50%;
            border: 3px solid rgba(255, 255, 255, 0.3);
        }

        .sidebar .logo-area h5 {
            color: white;
            font-weight: 600;
            margin-top: 10px;
            font-size: 1.1rem;
        }

        .sidebar .logo-area small {
            color: rgba(255, 255, 255, 0.7);
            font-size: 0.8rem;
        }

        .sidebar .user-info {
            padding: 15px 20px;
            background: rgba(0, 0, 0, 0.1);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .sidebar .user-info .user-name {
            color: white;
            font-weight: 600;
            font-size: 0.9rem;
        }

        .sidebar .user-info .user-role {
            color: rgba(255, 255, 255, 0.6);
            font-size: 0.75rem;
        }

        /* Navigation Menu */
        .sidebar nav {
            padding: 15px 0;
        }

        .sidebar a.menu-link {
            color: rgba(255, 255, 255, 0.85);
            text-decoration: none;
            padding: 12px 20px;
            display: flex;
            align-items: center;
            transition: all 0.3s ease;
            border-left: 3px solid transparent;
            font-size: 0.9rem;
            margin: 2px 10px;
            border-radius: 8px;
        }

        .sidebar a.menu-link:hover {
            background: rgba(255, 255, 255, 0.15);
            color: white;
            border-left-color: white;
            transform: translateX(5px);
        }

        .sidebar a.menu-link.active {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            border-left-color: white;
            font-weight: 600;
        }

        .sidebar a.menu-link i {
            width: 25px;
            text-align: center;
            font-size: 1rem;
        }

        /* Dropdown Menu */
        .sidebar .dropdown-menu {
            background: rgba(0, 0, 0, 0.2);
            border: none;
            border-radius: 8px;
            padding: 5px;
            margin: 5px 10px;
        }

        .sidebar .dropdown-menu a {
            color: rgba(255, 255, 255, 0.8) !important;
            padding: 10px 15px 10px 35px !important;
            font-size: 0.85rem;
            border-radius: 5px;
            transition: all 0.3s ease;
        }

        .sidebar .dropdown-menu a:hover {
            background: rgba(255, 255, 255, 0.15) !important;
            color: white !important;
            padding-left: 40px !important;
        }

        .dropdown-toggle::after {
            margin-left: auto;
        }

        /* Main Content Area */
        .main-content {
            background: #f4f6f9;
            min-height: 100vh;
            padding: 0;
        }

        /* Top Header Bar */
        .top-header {
            background: white;
            padding: 15px 25px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .top-header .page-title {
            font-size: 1.3rem;
            font-weight: 600;
            color: #333;
            margin: 0;
        }

        .top-header .datetime {
            color: #666;
            font-size: 0.9rem;
        }

        .top-header .datetime i {
            color: #667eea;
            margin-right: 5px;
        }

        /* Content Padding */
        .content-wrapper {
            padding: 25px;
        }

        /* ============================================================
           CARD STYLES - Modern & Colorful
           ============================================================ */
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            margin-bottom: 20px;
            overflow: hidden;
        }

        .card-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 12px 12px 0 0 !important;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .card-header h3, 
        .card-header h4, 
        .card-header h5 {
            margin: 0;
            font-weight: 600;
        }

        .card-header .header-actions {
            display: flex;
            gap: 10px;
        }

        .card-body {
            padding: 20px;
            background: white;
        }

        /* ============================================================
           TABLE STYLES - Modern & Interactive
           ============================================================ */
        .table-container {
            overflow-x: auto;
            border-radius: 8px;
        }

        .table {
            margin-bottom: 0;
            border-collapse: separate;
            border-spacing: 0;
        }

        .table thead th {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.8rem;
            letter-spacing: 0.5px;
            padding: 14px 16px;
            border: none;
            white-space: nowrap;
        }

        .table thead th:first-child {
            border-top-left-radius: 8px;
        }

        .table thead th:last-child {
            border-top-right-radius: 8px;
        }

        .table tbody tr {
            transition: all 0.3s ease;
            background: #fff;
        }

        .table tbody tr:hover {
            background: linear-gradient(90deg, #f8f9ff 0%, #e8f4f8 100%);
            transform: scale(1.01);
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.15);
        }

        .table tbody td {
            padding: 12px 16px;
            vertical-align: middle;
            border-color: #e9ecef;
            font-size: 0.9rem;
            color: #444;
        }

        .table tbody td:first-child {
            font-weight: 600;
            color: #667eea;
        }

        /* ============================================================
           BUTTON STYLES
           ============================================================ */
        .btn {
            border-radius: 8px;
            padding: 8px 16px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #5a6fd6 0%, #6a4190 100%);
        }

        .btn-success {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
            border: none;
        }

        .btn-warning {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            border: none;
            color: white;
        }

        .btn-danger {
            background: linear-gradient(135deg, #eb3349 0%, #f45c43 100%);
            border: none;
        }

        .btn-info {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            border: none;
            color: white;
        }

        .btn-sm {
            padding: 6px 12px;
            font-size: 0.8rem;
        }

        .btn-action {
            padding: 6px 10px;
            border-radius: 6px;
            font-size: 0.8rem;
            transition: all 0.3s ease;
            margin-right: 4px;
        }

        .btn-action:last-child {
            margin-right: 0;
        }

        /* ============================================================
           BADGE STYLES
           ============================================================ */
        .badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
        }

        .bg-success {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%) !important;
        }

        .bg-warning {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%) !important;
            color: white !important;
        }

        .bg-danger {
            background: linear-gradient(135deg, #eb3349 0%, #f45c43 100%) !important;
        }

        .bg-info {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%) !important;
            color: white !important;
        }

        .bg-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
        }

        .bg-secondary {
            background: linear-gradient(135deg, #919ea9 0%, #bdc3c7 100%) !important;
        }

        /* ============================================================
           ALERT STYLES
           ============================================================ */
        .alert {
            border-radius: 8px;
            border: none;
            padding: 12px 20px;
        }

        .alert-success {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
            color: white;
        }

        .alert-danger {
            background: linear-gradient(135deg, #dc3545 0%, #e74c3c 100%);
            color: white;
        }

        .alert-warning {
            background: linear-gradient(135deg, #ffc107 0%, #fd7e14 100%);
            color: #212529;
        }

        .alert-info {
            background: linear-gradient(135deg, #17a2b8 0%, #6610f2 100%);
            color: white;
        }

        /* ============================================================
           FORM STYLES
           ============================================================ */
        .form-control,
        .form-select {
            border-radius: 8px;
            border: 2px solid #e9ecef;
            padding: 10px 15px;
            transition: all 0.3s ease;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .form-label {
            font-weight: 600;
            color: #444;
            margin-bottom: 8px;
        }

        /* ============================================================
           EMPTY STATE
           ============================================================ */
        .empty-state {
            text-align: center;
            padding: 50px 20px;
            color: #999;
        }

        .empty-state i {
            font-size: 3rem;
            margin-bottom: 15px;
            color: #ccc;
        }

        .empty-state h5 {
            color: #666;
            margin-bottom: 10px;
        }

        /* ============================================================
           RESPONSIVE STYLES
           ============================================================ */
        @media (max-width: 768px) {
            .sidebar {
                position: fixed;
                left: -100%;
                width: 280px;
                z-index: 1000;
                transition: all 0.3s ease;
            }

            .sidebar.active {
                left: 0;
            }

            .main-content {
                margin-left: 0;
            }

            .top-header {
                padding: 10px 15px;
            }

            .content-wrapper {
                padding: 15px;
            }

            .card-header {
                flex-direction: column;
                gap: 10px;
                text-align: center;
            }

            .table {
                font-size: 0.8rem;
            }

            .table thead th,
            .table tbody td {
                padding: 8px 10px;
            }
        }

        /* ============================================================
           ANIMATIONS
           ============================================================ */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .card {
            animation: fadeIn 0.5s ease;
        }

        /* Image thumbnail */
        .img-thumbnail {
            border-radius: 8px;
            border: 2px solid #e9ecef;
        }
    </style>
</head>
<body>
    {{-- Container fluid untuk lebar penuh --}}
    <div class="container-fluid">
        <div class="row g-0">
            {{-- Kolom sidebar kiri --}}
            <div class="col-md-2 sidebar p-0">
                {{-- Header sidebar dengan logo sekolah --}}
                <div class="logo-area text-center py-4">
                    <img src="{{ asset('images/logo.jpg') }}" alt="Logo SMPN_GOYAGE" class="mb-3">
                    <h5>SMPN_GOYAGE</h5>
                    <small>Portal Guru</small>
                </div>
                
                {{-- Info User yang login --}}
                <div class="user-info">
                    <div class="d-flex align-items-center">
                        <div class="user-avatar me-3">
                            <i class="fas fa-user-circle fa-2x"></i>
                        </div>
                        <div>
                            <div class="user-name">{{ Auth::user()->name ?? 'Guru' }}</div>
                            <div class="user-role">Guru</div>
                        </div>
                    </div>
                </div>
                
                {{-- Menu navigasi guru --}}
                <nav class="py-3">
                    <a href="{{ route('guru.dashboard') }}" class="menu-link rounded">
                        <i class="fas fa-home"></i> Dashboard
                    </a>
                    
                    {{-- Akademik Dropdown --}}
                    <div class="nav-item mt-2">
                        <a class="menu-link rounded dropdown-toggle" data-bs-toggle="dropdown" href="#" role="button" aria-expanded="false">
                            <i class="fas fa-graduation-cap"></i> Akademik
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('guru.jadwal.index') }}"><i class="fas fa-calendar-alt"></i> Jadwal Mengajar</a></li>
                            <li><a class="dropdown-item" href="{{ route('guru.nilai.index') }}"><i class="fas fa-star"></i> Input Nilai</a></li>
                            <li><a class="dropdown-item" href="{{ route('guru.materi.index') }}"><i class="fas fa-file-alt"></i> Materi</a></li>
                        </ul>
                    </div>
                    
                    {{-- Absensi Dropdown --}}
                    <div class="nav-item mt-2">
                        <a class="menu-link rounded dropdown-toggle" data-bs-toggle="dropdown" href="#" role="button" aria-expanded="false">
                            <i class="fas fa-clipboard-check"></i> Absensi
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('guru.absensi.index') }}"><i class="fas fa-user-graduate"></i> Absensi Siswa</a></li>
                            <li><a class="dropdown-item" href="{{ route('guru.absensi_guru.index') }}"><i class="fas fa-user-clock"></i> Absensi Saya</a></li>
                        </ul>
                    </div>
                    
                    <a href="{{ route('guru.siswa.index') }}" class="menu-link rounded">
                        <i class="fas fa-user-graduate"></i> Data Siswa
                    </a>
                    
                    {{-- Content Dropdown (Galeri, Layanan, Ekstrakurikuler, Struktur Organisasi, Fasilitas) --}}
                    <div class="nav-item mt-2">
                        <a class="menu-link rounded dropdown-toggle" data-bs-toggle="dropdown" href="#" role="button" aria-expanded="false">
                            <i class="fas fa-images"></i> Content
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('guru.galeri.index') }}"><i class="fas fa-images"></i> Galeri</a></li>
                            <li><a class="dropdown-item" href="{{ route('guru.layanan.index') }}"><i class="fas fa-hand-holding-heart"></i> Layanan</a></li>
                            <li><a class="dropdown-item" href="{{ route('guru.ekstrakurikuler.index') }}"><i class="fas fa-running"></i> Ekstrakurikuler</a></li>
                            <li><a class="dropdown-item" href="{{ route('guru.struktur_organisasi.index') }}"><i class="fas fa-sitemap"></i> Struktur Organisasi</a></li>
                            <li><a class="dropdown-item" href="{{ route('guru.fasilitas.index') }}"><i class="fas fa-building"></i> Fasilitas</a></li>
                        </ul>
                    </div>
                    
                    <a href="{{ route('guru.pengumuman.index') }}" class="menu-link rounded">
                        <i class="fas fa-newspaper"></i> Berita
                    </a>
                    
                    <a href="{{ route('guru.osis.index') }}" class="menu-link rounded">
                        <i class="fas fa-users"></i> OSIS
                    </a>
                    
                    {{-- Form Logout --}}
                    <div class="px-3 mt-3">
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-light w-100 text-danger">
                                <i class="fas fa-sign-out-alt me-2"></i> Logout
                            </button>
                        </form>
                    </div>
                </nav>
            </div>
            
            {{-- Kolom konten utama --}}
            <div class="col-md-10 main-content">
                {{-- Top Header --}}
                <div class="top-header">
                    <h1 class="page-title">@yield('title', 'Dashboard')</h1>
                    <div class="datetime">
                        <i class="fas fa-calendar-alt"></i>
                        <span id="currentDate">{{ date('d M Y') }}</span>
                        <span class="mx-2">|</span>
                        <i class="fas fa-clock"></i>
                        <span id="currentTime">{{ date('H:i') }}</span> WITA
                    </div>
                </div>
                
                {{-- Content Wrapper --}}
                <div class="content-wrapper">
                    {{-- Alert Messages --}}
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif
                    
                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif
                    
                    {{-- Konten halaman --}}
                    @yield('content')
                </div>
            </div>
        </div>
    </div>
    
    {{-- jQuery --}}
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    {{-- Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    {{-- Script untuk update waktu --}}
    <script>
        function updateTime() {
            const now = new Date();
            const options = { weekday: 'long', year: 'numeric', month: 'short', day: 'numeric' };
            document.getElementById('currentDate').textContent = now.toLocaleDateString('id-ID', options);
            
            const timeOptions = { hour: '2-digit', minute: '2-digit', timeZone: 'Asia/Makassar' };
            document.getElementById('currentTime').textContent = now.toLocaleTimeString('id-ID', timeOptions);
        }
        
        updateTime();
        setInterval(updateTime, 60000);
    </script>
    
    {{-- Stack untuk script tambahan dari child view --}}
    @stack('scripts')
</body>
</html>

