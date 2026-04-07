{{-- 
    =================================================================
    Halaman Dashboard Guru - SMPN KUTIME
    Halaman utama setelah login sebagai guru
    Menampilkan statistik, menu cepat, dan absensi guru
    =================================================================
--}}

@extends('layouts.guru')

@section('title', 'Dashboard')

@section('content')
<div class="container-fluid">
    {{-- HEADER DASHBOARD --}}
    <div class="dashboard-header mb-4">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h2 class="fw-bold text-white mb-1">
                    <i class="fas fa-school me-2"></i>Dashboard Guru
                </h2>
                <p class="text-white-50 mb-0">
                    Selamat Datang, <strong>{{ Auth::user()->name }}</strong>! 👋
                </p>
            </div>
            <div class="col-md-4 text-md-end">
                <div class="text-white-50">
                    <i class="fas fa-calendar-alt me-1"></i> 
                    <span id="currentDateDashboard">{{ date('d M Y') }}</span>
                </div>
                <div class="text-white-50 mt-1">
                    <i class="fas fa-clock me-1"></i> 
                    <span id="currentTimeDashboard">{{ date('H:i') }}</span> WITA
                </div>
            </div>
        </div>
    </div>

    {{-- MENU UTAMA: Card-menu untuk akses cepat ke fitur-fitur --}}
    <div class="row g-4 mb-4">
        <div class="col-md-3 col-sm-6">
            <div class="stat-card stat-card-primary h-100">
                <div class="stat-card-body">
                    <div class="stat-icon">
                        <i class="fas fa-file-alt"></i>
                    </div>
                    <div class="stat-info">
                        <p class="stat-label">Materi</p>
                        <h3 class="stat-number">Kelola</h3>
                    </div>
                </div>
                <div class="stat-card-footer">
                    <a href="{{ route('guru.materi.index') }}" class="text-white text-decoration-none">
                        Buka Menu <i class="fas fa-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 col-sm-6">
            <div class="stat-card stat-card-success h-100">
                <div class="stat-card-body">
                    <div class="stat-icon">
                        <i class="fas fa-calendar-alt"></i>
                    </div>
                    <div class="stat-info">
                        <p class="stat-label">Jadwal</p>
                        <h3 class="stat-number">Lihat</h3>
                    </div>
                </div>
                <div class="stat-card-footer">
                    <a href="{{ route('guru.jadwal.index') }}" class="text-white text-decoration-none">
                        Buka Menu <i class="fas fa-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 col-sm-6">
            <div class="stat-card stat-card-warning h-100">
                <div class="stat-card-body">
                    <div class="stat-icon">
                        <i class="fas fa-star"></i>
                    </div>
                    <div class="stat-info">
                        <p class="stat-label">Nilai</p>
                        <h3 class="stat-number">Input</h3>
                    </div>
                </div>
                <div class="stat-card-footer">
                    <a href="{{ route('guru.nilai.index') }}" class="text-white text-decoration-none">
                        Buka Menu <i class="fas fa-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 col-sm-6">
            <div class="stat-card stat-card-info h-100">
                <div class="stat-card-body">
                    <div class="stat-icon">
                        <i class="fas fa-clipboard-check"></i>
                    </div>
                    <div class="stat-info">
                        <p class="stat-label">Absensi</p>
                        <h3 class="stat-number">Kelola</h3>
                    </div>
                </div>
                <div class="stat-card-footer">
                    <a href="{{ route('guru.absensi.index') }}" class="text-white text-decoration-none">
                        Buka Menu <i class="fas fa-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- ABSENSI CEPAT PER KELAS --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow border-0">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-clipboard-list me-2"></i> Absensi Cepat per Kelas</h5>
                    <p class="mb-0 mt-1" style="opacity: 0.9;">Pilih kelas untuk mencatat absensi siswa:</p>
                </div>
                
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <a href="{{ route('guru.absensi.create', ['kategori_kelas' => 'umum']) }}" class="quick-action-btn text-center d-block p-3 rounded-3 text-decoration-none">
                                <i class="fas fa-school fa-2x mb-2 text-primary"></i>
                                <p class="mb-0 fw-bold">Kelas Umum (VII)</p>
                            </a>
                        </div>
                        
                        <div class="col-md-4">
                            <a href="{{ route('guru.absensi.create', ['kategori_kelas' => 'ips']) }}" class="quick-action-btn text-center d-block p-3 rounded-3 text-decoration-none">
                                <i class="fas fa-globe fa-2x mb-2 text-success"></i>
                                <p class="mb-0 fw-bold">Kelas IPS</p>
                            </a>
                        </div>
                        
                        <div class="col-md-4">
                            <a href="{{ route('guru.absensi.create', ['kategori_kelas' => 'ipa']) }}" class="quick-action-btn text-center d-block p-3 rounded-3 text-decoration-none">
                                <i class="fas fa-flask fa-2x mb-2 text-info"></i>
                                <p class="mb-0 fw-bold">Kelas IPA</p>
                            </a>
                        </div>
                </div>
        </div>
    </div>
</div>

{{-- Custom Styles for Dashboard --}}
<style>
    .dashboard-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
    }

    .stat-card {
        border-radius: 16px;
        overflow: hidden;
        transition: all 0.3s ease;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
    }

    .stat-card-body {
        padding: 20px;
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .stat-icon {
        width: 55px;
        height: 55px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        color: white;
        background: rgba(255, 255, 255, 0.2);
    }

    .stat-info {
        flex: 1;
    }

    .stat-label {
        font-size: 0.8rem;
        color: rgba(255, 255, 255, 0.8);
        margin-bottom: 0;
        text-transform: uppercase;
    }

    .stat-number {
        font-size: 1.5rem;
        font-weight: 700;
        color: white;
        margin-bottom: 0;
    }

    .stat-card-footer {
        padding: 12px 20px;
        background: rgba(0, 0, 0, 0.1);
        font-size: 0.85rem;
    }

    .stat-card:hover .stat-card-footer {
        background: rgba(0, 0, 0, 0.2);
    }

    .stat-card-primary { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
    .stat-card-success { background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); }
    .stat-card-warning { background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); }
    .stat-card-info { background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); }
    .stat-card-danger { background: linear-gradient(135deg, #eb3349 0%, #f45c43 100%); }

    .quick-action-btn {
        background: #f8f9fa;
        border: 2px solid transparent;
        transition: all 0.3s ease;
    }

    .quick-action-btn:hover {
        background: white;
        border-color: #667eea;
        transform: translateY(-3px);
        box-shadow: 0 5px 20px rgba(102, 126, 234, 0.2);
    }

    @media (max-width: 768px) {
        .dashboard-header h2 {
            font-size: 1.3rem;
        }
        
        .stat-card-body {
            padding: 15px;
        }
        
        .stat-icon {
            width: 45px;
            height: 45px;
            font-size: 1.2rem;
        }
        
        .stat-number {
            font-size: 1.2rem;
        }
    }
</style>

<script>
    function updateDashboardTime() {
        const now = new Date();
        const options = { weekday: 'long', year: 'numeric', month: 'short', day: 'numeric' };
        document.getElementById('currentDateDashboard').textContent = now.toLocaleDateString('id-ID', options);
        
        const timeOptions = { hour: '2-digit', minute: '2-digit', timeZone: 'Asia/Makassar' };
        document.getElementById('currentTimeDashboard').textContent = now.toLocaleTimeString('id-ID', timeOptions);
    }
    
    updateDashboardTime();
    setInterval(updateDashboardTime, 60000);
</script>
@endsection

