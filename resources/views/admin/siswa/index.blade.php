{{-- 
    =================================================================
    Halaman Index Siswa Admin - SMPN GOYAGE
    Halaman untuk melihat dan mengelola data siswa
    Dilengkapi dengan pencarian, filter, dan pagination
    =================================================================
--}}

{{-- Extends layout admin.blade.php --}}
@extends('layouts.admin')

{{-- Section title: Judul halaman --}}
@section('title', 'Data Siswa')

{{-- Section content: Konten utama halaman --}}
@section('content')
<div class="container-fluid p-0">

    {{-- ============================================================
    HEADER DASHBOARD
    Menampilkan judul halaman dan statistik singkat
    ============================================================ --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="dashboard-header p-4 rounded-4" style="background: linear-gradient(135deg, #0f1111 0%, #0c0c0c 100%);">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h2 class="fw-bold text-white mb-1">
                            <i class="fas fa-user-graduate me-2"></i>Data Siswa
                        </h2>
                        <p class="text-white-50 mb-0">
                            Kelola data siswa SMPN GOYAGE
                        </p>
                    </div>
                    <div class="col-md-4 text-md-end">
                        <div class="text-white">
                            <i class="fas fa-users me-1"></i> 
                            Total: <strong>{{ $siswas->total() }} Siswa</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ============================================================
    STATISTICS CARDS - Ringkasan
    ============================================================ --}}
    <div class="row g-3 mb-4">
        {{-- Card: Total Siswa --}}
        <div class="col-md-3 col-sm-6">
            <div class="stat-card stat-card-primary h-100">
                <div class="stat-card-body">
                    <div class="stat-icon">
                        <i class="fas fa-user-graduate"></i>
                    </div>
                    <div class="stat-info">
                        <p class="stat-label">Total Siswa</p>
                        <h3 class="stat-number">{{ $siswas->total() }}</h3>
                    </div>
                </div>
            </div>
        </div>

        {{-- Card: Siswa Terhubung --}}
        <div class="col-md-3 col-sm-6">
            <div class="stat-card stat-card-success h-100">
                <div class="stat-card-body">
                    <div class="stat-icon">
                        <i class="fas fa-link"></i>
                    </div>
                    <div class="stat-info">
                        <p class="stat-label">Akun Terhubung</p>
                        <h3 class="stat-number">{{ $siswa_terhubung ?? 0 }}</h3>
                    </div>
                </div>
            </div>
        </div>

        {{-- Card: Belum Terhubung --}}
        <div class="col-md-3 col-sm-6">
            <div class="stat-card stat-card-warning h-100">
                <div class="stat-card-body">
                    <div class="stat-icon">
                        <i class="fas fa-user-clock"></i>
                    </div>
                    <div class="stat-info">
                        <p class="stat-label">Belum Terhubung</p>
                        <h3 class="stat-number">{{ $siswa_belum_terhubung ?? 0 }}</h3>
                    </div>
                </div>
            </div>
        </div>

        {{-- Card: Total Kelas --}}
        <div class="col-md-3 col-sm-6">
            <div class="stat-card stat-card-info h-100">
                <div class="stat-card-body">
                    <div class="stat-icon">
                        <i class="fas fa-door-open"></i>
                    </div>
                    <div class="stat-info">
                        <p class="stat-label">Jumlah Kelas</p>
                        <h3 class="stat-number">{{ $kelas->count() }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ============================================================
    CARD UTAMA
    Berisi tabel data siswa dengan search dan filter
    ============================================================ --}}
    <div class="card">
        {{-- Card Header: Judul dan tombol aksi --}}
        <div class="card-header">
            <h3><i class="fas fa-list me-2"></i>Daftar Siswa</h3>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.siswa.hubungkan') }}" class="btn btn-info btn-action-custom">
                    <i class="fas fa-link me-1"></i> Hubungkan User
                </a>
                <a href="{{ route('admin.siswa.create') }}" class="btn btn-light btn-action-custom">
                    <i class="fas fa-plus me-1"></i> Tambah Siswa
                </a>
            </div>
        </div>

        {{-- Card Body: Filter dan Tabel --}}
        <div class="card-body">
            {{-- Form Filter dan Search --}}
            <form method="GET" action="{{ route('admin.siswa.index') }}" class="mb-4">
                <div class="row g-3">
                    {{-- Input Search --}}
                    <div class="col-md-4">
                        <div class="input-group">
                            <span class="input-group-text bg-white"><i class="fas fa-search"></i></span>
                            <input type="text" name="search" class="form-control" placeholder="Cari NIS atau Nama..." value="{{ request('search') }}">
                        </div>
                    </div>
                    
                    {{-- Select Filter Kelas --}}
                    <div class="col-md-3">
                        <select name="kelas_id" class="form-select">
                            <option value="">-- Semua Kelas --</option>
                            @foreach($kelas as $k)
                                <option value="{{ $k->id }}" {{ request('kelas_id') == $k->id ? 'selected' : '' }}>
                                    {{ $k->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    
                    {{-- Select Filter Status Akun --}}
                    <div class="col-md-3">
                        <select name="status_akun" class="form-select">
                            <option value="">-- Semua Status --</option>
                            <option value="terhubung" {{ request('status_akun') == 'terhubung' ? 'selected' : '' }}>Terhubung</option>
                            <option value="belum" {{ request('status_akun') == 'belum' ? 'selected' : '' }}>Belum Terhubung</option>
                        </select>
                    </div>
                    
                    {{-- Tombol Filter dan Reset --}}
                    <div class="col-md-2">
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary flex-grow-1">
                                <i class="fas fa-filter me-1"></i> Filter
                            </button>
                            <a href="{{ route('admin.siswa.index') }}" class="btn btn-secondary">
                                <i class="fas fa-redo"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </form>

            {{-- Container tabel dengan overflow-x --}}
            <div class="table-container">
                <table class="table table-bordered table-hover">
                    {{-- Table Header --}}
                    <thead>
                        <tr>
                            <th class="text-center" style="width: 50px;">No</th>
                            <th>NIS</th>
                            <th>Nama</th>
                            <th>Kelas</th>
                            <th>Jenis Kelamin</th>
                            <th>Alamat</th>
                            <th>No. Telp</th>
                            <th>Status Akun</th>
                            <th class="text-center" style="width: 120px;">Aksi</th>
                        </tr>
                    </thead>
                    
                    {{-- Table Body: Data siswa --}}
                    <tbody>
                        {{-- @forelse: Loop data siswa dengan handling empty state --}}
@forelse($siswas as $siswa)
                        <tr class="siswa-row status-{{ $siswa->user_id ? 'terhubung' : 'belum' }}"> 
                            {{-- $loop->iteration: Nomor urut --}}
                            <td class="text-center">
                                {{ ($siswas->currentPage() - 1) * $siswas->perPage() + $loop->iteration }}
                            </td>
                            {{-- NIS dengan badge --}}
                            <td>
                                <span class="badge-nis">{{ $siswa->nis }}</span>
                            </td>
                            {{-- Nama siswa dengan bold dan foto --}}
                            <td>
                                <div class="d-flex align-items-center">
                                    @if($siswa->foto)
                                        <img src="{{ asset('storage/' . $siswa->foto) }}" alt="" class="rounded-circle me-2" style="width: 35px; height: 35px; object-fit: cover;">
                                    @else
                                        <div class="rounded-circle bg-secondary d-flex align-items-center justify-content-center me-2" style="width: 35px; height: 35px;">
                                            <i class="fas fa-user text-white small"></i>
                                        </div>
                                    @endif
                                    <strong>{{ $siswa->nama }}</strong>
                                </div>
                            </td>
                            {{-- Nama kelas dari relasi (nullable) --}}
                            <td>
                                {{ $siswa->kelas->nama ?? '-' }}
                            </td>
                            {{-- Jenis Kelamin --}}
                            <td>
                                {{ $siswa->jk == 'L' ? 'Laki-laki' : ($siswa->jk == 'P' ? 'Perempuan' : '-') }}
                            </td>
                            {{-- Alamat siswa --}}
                            <td>{{ $siswa->alamat ?? '-' }}</td>
                            {{-- Nomor telepon dengan ikon --}}
                            <td>
                                @if($siswa->no_telp)
                                    <i class="fas fa-phone me-1 text-muted"></i> {{ $siswa->no_telp }}
                                @else
                                    -
                                @endif
                            </td>
                            <td>
                                {{-- @if: Cek apakah siswa sudah terhubung dengan user account --}}
                                @if($siswa->user_id)
                                    <span class="badge-status badge-connected">
                                        <i class="fas fa-check-circle me-1"></i> Terhubung
                                    </span>
                                @else
                                    <span class="badge-status badge-disconnected">
                                        <i class="fas fa-times-circle me-1"></i> Belum
                                    </span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex justify-content-center gap-1">
                                    {{-- Tombol View: Lihat detail siswa --}}
                                    <a href="{{ route('admin.siswa.show', $siswa->id) }}" class="btn btn-action btn-info" title="Lihat">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    {{-- Tombol Edit: Ke halaman edit --}}
                                    <a href="{{ route('admin.siswa.edit', $siswa->id) }}" class="btn btn-action btn-warning" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    {{-- Form Delete: Hapus data siswa --}}
                                    <form action="{{ route('admin.siswa.destroy', $siswa->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-action btn-danger" onclick="return confirm('Yakin hapus?')" title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        {{-- @empty: Pesan jika tidak ada data --}}
                        @empty
                        <tr>
                            <td colspan="9" class="empty-state">
                                <i class="fas fa-user-graduate fa-3x mb-3"></i>
                                <p>Tidak ada data siswa</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            @if($siswas->hasPages())
            <div class="pagination-wrapper">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="text-muted">
                        Menampilkan {{ $siswas->firstItem() ?? 0 }} - {{ $siswas->lastItem() ?? 0 }} dari {{ $siswas->total() }} data
                    </div>
                    {{ $siswas->links('pagination::bootstrap-5') }}
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

{{-- ============================================================
CUSTOM STYLES
CSS kustom untuk styling halaman data siswa
============================================================ --}}
<style>
    {{-- Dashboard Header Style --}}
    .dashboard-header {
        box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
    }

    {{-- Statistics Cards Base Style --}}
    .stat-card {
        border-radius: 16px;
        overflow: hidden;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    }

    {{-- Hover Effect: Angkat card ke atas --}}
    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
    }

    {{-- Card Body: Layout flex untuk ikon dan info --}}
    .stat-card-body {
        padding: 20px;
        display: flex;
        align-items: center;
        gap: 15px;
    }

    {{-- Stat Icon: Kotak untuk ikon --}}
    .stat-icon {
        width: 50px;
        height: 50px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.3rem;
        color: white;
        flex-shrink: 0;
    }

    {{-- Stat Info: Area untuk label dan nomor --}}
    .stat-info {
        flex: 1;
    }

    {{-- Stat Label: Teks label kategori --}}
    .stat-label {
        font-size: 0.8rem;
        color: rgba(255, 255, 255, 0.8);
        margin-bottom: 0;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    {{-- Stat Number: Nomor statistik besar --}}
    .stat-number {
        font-size: 1.5rem;
        font-weight: 700;
        color: white;
        margin-bottom: 0;
        line-height: 1;
    }

    {{-- Card Colors: Gradient background --}}
    .stat-card-primary { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
    .stat-card-primary .stat-icon { background: rgba(255, 255, 255, 0.2); }

    .stat-card-success { background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); }
    .stat-card-success .stat-icon { background: rgba(255, 255, 255, 0.2); }

    .stat-card-warning { background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); }
    .stat-card-warning .stat-icon { background: rgba(255, 255, 255, 0.2); }

    .stat-card-info { background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); }
.stat-card-info .stat-icon { background: rgba(255, 255, 255, 0.2); }

    /* ENHANCED TABLE STYLES */
    .table-container table {
        box-shadow: 0 8px 32px rgba(0,0,0,0.1);
        border-radius: 12px;
        overflow: hidden;
        background: white;
    }

    .table-container .table thead th {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
        color: white !important;
        font-weight: 700 !important;
        padding: 18px 16px !important;
        border: none !important;
        font-size: 0.9rem !important;
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4) !important;
        position: relative;
    }
    .table-container .table thead th::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: linear-gradient(90deg, #667eea, #764ba2, #667eea);
    }

    .table-container .table tbody tr.siswa-row:nth-child(even) {
        background-color: rgba(102, 126, 234, 0.02) !important;
    }

    .table-container .table tbody tr.siswa-row:nth-child(odd) {
        background-color: rgba(255, 255, 255, 1) !important;
    }

    /* Status-based row colors - RELIABLE */
    .status-terhubung {
        background-color: rgba(40, 167, 69, 0.1) !important;
        border-left: 5px solid #28a745 !important;
    }
    .status-belum {
        background-color: rgba(220, 53, 69, 0.1) !important;
        border-left: 5px solid #dc3545 !important;
    }

    .table-container .table tbody tr.siswa-row:hover {
        background-color: linear-gradient(90deg, rgba(102, 126, 234, 0.15), rgba(118, 75, 162, 0.15)) !important;
        transform: translateY(-1px) scale(1.005) !important;
        box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3) !important;
        transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1) !important;
    }

    /* Text colors */
    .badge-nis { color: #fff !important; text-shadow: 0 1px 2px rgba(0,0,0,0.2); }
    strong { color: #2c3e50 !important; font-weight: 700 !important; }
    .table td { color: #34495e; font-weight: 500; }
    .badge-kelas, .badge-lakilaki, .badge-perempuan { 
        box-shadow: 0 2px 8px rgba(0,0,0,0.15);
        text-shadow: 0 1px 1px rgba(0,0,0,0.1);
    }

    .badge-status {
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        transition: all 0.3s ease;
    }

    .badge-status:hover {
        transform: translateY(-2px) scale(1.05);
        box-shadow: 0 8px 25px rgba(0,0,0,0.25);
    }

    {{-- Card Header --}}
    .card-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
        color: white;
        border-radius: 12px 12px 0 0 !important;
        padding: 15px 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
    }

    .card-header h3 {
        margin: 0;
        font-size: 1.25rem;
        font-weight: 600;
    }

    {{-- Custom Button Styles --}}
    .btn-action-custom {
        padding: 8px 16px;
        border-radius: 6px;
        font-weight: 600;
        font-size: 0.9rem;
        transition: all 0.3s ease;
        border: none;
    }

    .btn-action-custom:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }

    .btn-light {
        background: white;
        color: #667eea;
    }

    .btn-info {
        background: #17a2b8;
        color: white;
    }

    {{-- Badge Styles --}}
    .badge-nis {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 0.8rem;
        font-weight: 600;
    }

    .badge-kelas {
        background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
        color: white;
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 0.8rem;
        font-weight: 600;
    }

    .badge-lakilaki {
        background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        color: white;
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 0.8rem;
    }

    .badge-perempuan {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        color: white;
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 0.8rem;
    }

    {{-- Status Badge Styles --}}
    .badge-status {
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
        display: inline-block;
    }

    .badge-connected {
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        color: white;
    }

    .badge-disconnected {
        background: linear-gradient(135deg, #dc3545 0%, #e74c3c 100%);
        color: white;
    }

    {{-- Empty State --}}
    .empty-state {
        text-align: center;
        padding: 40px;
        color: #6c757d;
    }

    .empty-state i {
        color: #dee2e6;
    }

    {{-- Pagination Wrapper --}}
    .pagination-wrapper {
        margin-top: 20px;
        padding: 15px;
        background: #f8f9fa;
        border-radius: 8px;
    }

    .pagination {
        margin: 0;
    }

    .page-link {
        color: #667eea;
        border-radius: 6px;
        margin: 0 2px;
    }

    .page-item.active .page-link {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-color: #667eea;
    }

    {{-- Responsive --}}
    @media (max-width: 768px) {
        .card-header {
            flex-direction: column;
            align-items: flex-start;
        }
        
        .card-header .d-flex {
            width: 100%;
        }
        
        .btn-action-custom {
            flex: 1;
        }
        
        .table-container {
            font-size: 0.85rem;
        }
    }
</style>
@endsection

