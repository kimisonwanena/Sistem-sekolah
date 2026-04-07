{{-- 
    ============================================================
    Layout Utama Siswa - SMPN KUTIME
    Template untuk halaman dashboard dan menu siswa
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
<title>@yield('title', 'Siswa - SMPN_GOYAGE')</title>
    {{-- Bootstrap CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
{{-- Font Awesome --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    {{-- Siswa Dashboard Enhanced CSS --}}
    <link rel="stylesheet" href="{{ asset('css/siswa-dashboard.css') }}">

    <style>
        {{-- Sidebar: Menu samping dengan background gelap --}}
        .sidebar {
            min-height: 100vh;
            background: #0b0e0c;
        }
        {{-- Link di sidebar --}}
        .sidebar a {
            color: white;
            text-decoration: none;
            padding: 10px 15px;
            display: block;
            transition: all 0.3s ease;
        }
        {{-- Efek hover pada link sidebar --}}
        .sidebar a:hover {
            background: #141814;
        }

        /* Custom Card Styling - Modern & Colorful */
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            margin-bottom: 20px;
        }

        .card-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 12px 12px 0 0 !important;
            padding: 15px 20px;
        }

        /* Modern Table Styling */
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
            font-size: 0.85rem;
            letter-spacing: 0.5px;
            padding: 14px 16px;
            border: none;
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
        }

        /* Action Buttons */
        .btn-action {
            padding: 6px 10px;
            border-radius: 6px;
            font-size: 0.8rem;
            transition: all 0.3s ease;
            margin-right: 4px;
        }

        .btn-action:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        }

        /* Status Badges */
        .badge-status {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
        }

        /* Alert Messages */
        .alert {
            border-radius: 8px;
            border: none;
        }

        .alert-success {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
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
    </style>
</head>
<body>
    {{-- Container fluid untuk lebar penuh --}}
    <div class="container-fluid">
        <div class="row">
            {{-- Kolom sidebar kiri --}}
            <div class="col-md-2 sidebar p-0">
                {{-- Header sidebar dengan logo sekolah --}}
                <div class="text-center py-3 border-bottom">
alt="Logo SMPN_GOYAGE"
                    <h5 class="text-white">SMPN_GOYAGE</h5>
                    <small class="text-white">Siswa</small>
                </div>
                {{-- Menu navigasi siswa --}}
                <nav class="px-2">
                    {{-- Link Dashboard --}}
                    <a href="{{ url('/siswa/dashboard') }}" class="rounded"><i class="fas fa-home me-2"></i> Dashboard</a>
                    {{-- Link Jadwal Pelajaran --}}
                    <a href="{{ url('/siswa/jadwal') }}" class="rounded"><i class="fas fa-calendar me-2"></i> Jadwal Pelajaran</a>
                    {{-- Link Nilai --}}
                    <a href="{{ url('/siswa/nilai') }}" class="rounded"><i class="fas fa-star me-2"></i> Nilai</a>
                    {{-- Link Absensi --}}
                    <a href="{{ url('/siswa/absensi') }}" class="rounded"><i class="fas fa-clipboard-check me-2"></i> Absensi</a>
                    {{-- Link Materi --}}
                    <a href="{{ url('/siswa/materi') }}" class="rounded"><i class="fas fa-file-alt me-2"></i> Materi</a>
                    {{-- Link Profil --}}
                    <a href="{{ url('/siswa/profil') }}" class="rounded"><i class="fas fa-user me-2"></i> Profil</a>
                    {{-- Form Logout --}}
                    <form action="{{ route('logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-danger w-100 mt-3"><i class="fas fa-sign-out-alt me-2"></i> Logout</button>
                    </form>
                </nav>
            </div>
            {{-- Kolom konten utama --}}
            <div class="col-md-10 p-4">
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
    {{-- Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

