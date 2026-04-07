
@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')
<div class="container-fluid">
    {{-- Header --}}
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Dashboard Admin</h1>
        <div class="text-muted">
            <i class="fas fa-calendar me-1"></i>{{ date('d F Y') }}
        </div>
    </div>

    {{-- Statistics Cards --}}
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Siswa</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $total_siswa ?? 0 }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-user-graduate fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Total Guru</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $total_guru ?? 0 }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-chalkboard-teacher fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Pengumuman</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $total_pengumuman ?? 0 }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-bullhorn fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">PPDB</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $total_ppdb ?? 0 }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-user-plus fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Menu Grid --}}
    <div class="row">
        <div class="col-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Menu Admin</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        {{-- Absensi --}}
                        <div class="col-lg-3 col-md-4 col-sm-6 mb-3">
                            <a href="{{ route('admin.absensi.index') }}" class="text-decoration-none">
                                <div class="card border-left-primary h-100">
                                    <div class="card-body text-center">
                                        <i class="fas fa-clipboard-check fa-2x text-primary mb-2"></i>
                                        <h6 class="text-primary">Absensi</h6>
                                    </div>
                                </div>
                            </a>
                        </div>

                        {{-- Absensi Guru --}}
                        <div class="col-lg-3 col-md-4 col-sm-6 mb-3">
                            <a href="{{ route('admin.absensi_guru.index') }}" class="text-decoration-none">
                                <div class="card border-left-success h-100">
                                    <div class="card-body text-center">
                                        <i class="fas fa-chalkboard-teacher fa-2x text-success mb-2"></i>
                                        <h6 class="text-success">Absensi Guru</h6>
                                    </div>
                                </div>
                            </a>
                        </div>

                        {{-- Ekstrakurikuler --}}
                        <div class="col-lg-3 col-md-4 col-sm-6 mb-3">
                            <a href="{{ route('admin.ekstrakurikuler.index') }}" class="text-decoration-none">
                                <div class="card border-left-info h-100">
                                    <div class="card-body text-center">
                                        <i class="fas fa-futbol fa-2x text-info mb-2"></i>
                                        <h6 class="text-info">Ekstrakurikuler</h6>
                                    </div>
                                </div>
                            </a>
                        </div>

                        {{-- Fasilitas --}}
                        <div class="col-lg-3 col-md-4 col-sm-6 mb-3">
                            <a href="{{ route('admin.fasilitas.index') }}" class="text-decoration-none">
                                <div class="card border-left-warning h-100">
                                    <div class="card-body text-center">
                                        <i class="fas fa-hospital fa-2x text-warning mb-2"></i>
                                        <h6 class="text-warning">Fasilitas</h6>
                                    </div>
                                </div>
                            </a>
                        </div>

                        {{-- Galeri --}}
                        <div class="col-lg-3 col-md-4 col-sm-6 mb-3">
                            <a href="{{ route('admin.galeri.index') }}" class="text-decoration-none">
                                <div class="card border-left-primary h-100">
                                    <div class="card-body text-center">
                                        <i class="fas fa-camera fa-2x text-primary mb-2"></i>
                                        <h6 class="text-primary">Galeri</h6>
                                    </div>
                                </div>
                            </a>
                        </div>

                        {{-- Guru --}}
                        <div class="col-lg-3 col-md-4 col-sm-6 mb-3">
                            <a href="{{ route('admin.guru.index') }}" class="text-decoration-none">
                                <div class="card border-left-success h-100">
                                    <div class="card-body text-center">
                                        <i class="fas fa-user-tie fa-2x text-success mb-2"></i>
                                        <h6 class="text-success">Guru</h6>
                                    </div>
                                </div>
                            </a>
                        </div>

                        {{-- Jadwal --}}
                        <div class="col-lg-3 col-md-4 col-sm-6 mb-3">
                            <a href="{{ route('admin.jadwal.index') }}" class="text-decoration-none">
                                <div class="card border-left-info h-100">
                                    <div class="card-body text-center">
                                        <i class="fas fa-clock fa-2x text-info mb-2"></i>
                                        <h6 class="text-info">Jadwal</h6>
                                    </div>
                                </div>
                            </a>
                        </div>

                        {{-- Kelas --}}
                        <div class="col-lg-3 col-md-4 col-sm-6 mb-3">
                            <a href="{{ route('admin.kelas.index') }}" class="text-decoration-none">
                                <div class="card border-left-warning h-100">
                                    <div class="card-body text-center">
                                        <i class="fas fa-chalkboard fa-2x text-warning mb-2"></i>
                                        <h6 class="text-warning">Kelas</h6>
                                    </div>
                                </div>
                            </a>
                        </div>

                        {{-- Kontak --}}
                        <div class="col-lg-3 col-md-4 col-sm-6 mb-3">
                            <a href="{{ route('admin.kontak.index') }}" class="text-decoration-none">
                                <div class="card border-left-primary h-100">
                                    <div class="card-body text-center">
                                        <i class="fas fa-address-book fa-2x text-primary mb-2"></i>
                                        <h6 class="text-primary">Kontak</h6>
                                    </div>
                                </div>
                            </a>
                        </div>

                        {{-- Layanan --}}
                        <div class="col-lg-3 col-md-4 col-sm-6 mb-3">
                            <a href="{{ route('admin.layanan.index') }}" class="text-decoration-none">
                                <div class="card border-left-success h-100">
                                    <div class="card-body text-center">
                                        <i class="fas fa-concierge-bell fa-2x text-success mb-2"></i>
                                        <h6 class="text-success">Layanan</h6>
                                    </div>
                                </div>
                            </a>
                        </div>

                        {{-- Mapel --}}
                        <div class="col-lg-3 col-md-4 col-sm-6 mb-3">
                            <a href="{{ route('admin.mapel.index') }}" class="text-decoration-none">
                                <div class="card border-left-info h-100">
                                    <div class="card-body text-center">
                                        <i class="fas fa-book-open fa-2x text-info mb-2"></i>
                                        <h6 class="text-info">Mata Pelajaran</h6>
                                    </div>
                                </div>
                            </a>
                        </div>

                        {{-- Materi --}}
                        <div class="col-lg-3 col-md-4 col-sm-6 mb-3">
                            <a href="{{ route('admin.materi.index') }}" class="text-decoration-none">
                                <div class="card border-left-warning h-100">
                                    <div class="card-body text-center">
                                        <i class="fas fa-file-pdf fa-2x text-warning mb-2"></i>
                                        <h6 class="text-warning">Materi</h6>
                                    </div>
                                </div>
                            </a>
                        </div>

                        {{-- MPK --}}
                        <div class="col-lg-3 col-md-4 col-sm-6 mb-3">
                            <a href="{{ route('admin.mpk.index') }}" class="text-decoration-none">
                                <div class="card border-left-primary h-100">
                                    <div class="card-body text-center">
                                        <i class="fas fa-user-friends fa-2x text-primary mb-2"></i>
                                        <h6 class="text-primary">MPK</h6>
                                    </div>
                                </div>
                            </a>
                        </div>

                        {{-- Nilai --}}
                        <div class="col-lg-3 col-md-4 col-sm-6 mb-3">
                            <a href="{{ route('admin.nilai.index') }}" class="text-decoration-none">
                                <div class="card border-left-success h-100">
                                    <div class="card-body text-center">
                                        <i class="fas fa-graduation-cap fa-2x text-success mb-2"></i>
                                        <h6 class="text-success">Nilai</h6>
                                    </div>
                                </div>
                            </a>
                        </div>

                        {{-- OSIS --}}
                        <div class="col-lg-3 col-md-4 col-sm-6 mb-3">
                            <a href="{{ route('admin.osis.index') }}" class="text-decoration-none">
                                <div class="card border-left-info h-100">
                                    <div class="card-body text-center">
                                        <i class="fas fa-users-cog fa-2x text-info mb-2"></i>
                                        <h6 class="text-info">OSIS</h6>
                                    </div>
                                </div>
                            </a>
                        </div>

                        {{-- Pengumuman --}}
                        <div class="col-lg-3 col-md-4 col-sm-6 mb-3">
                            <a href="{{ route('admin.pengumuman.index') }}" class="text-decoration-none">
                                <div class="card border-left-warning h-100">
                                    <div class="card-body text-center">
                                        <i class="fas fa-megaphone fa-2x text-warning mb-2"></i>
                                        <h6 class="text-warning">Pengumuman</h6>
                                    </div>
                                </div>
                            </a>
                        </div>

                        {{-- PPDB --}}
                        <div class="col-lg-3 col-md-4 col-sm-6 mb-3">
                            <a href="{{ route('admin.ppdb.index') }}" class="text-decoration-none">
                                <div class="card border-left-primary h-100">
                                    <div class="card-body text-center">
                                        <i class="fas fa-user-edit fa-2x text-primary mb-2"></i>
                                        <h6 class="text-primary">PPDB</h6>
                                    </div>
                                </div>
                            </a>
                        </div>

                        {{-- Prestasi --}}
                        <div class="col-lg-3 col-md-4 col-sm-6 mb-3">
                            <a href="{{ route('admin.prestasi.index') }}" class="text-decoration-none">
                                <div class="card border-left-success h-100">
                                    <div class="card-body text-center">
                                        <i class="fas fa-medal fa-2x text-success mb-2"></i>
                                        <h6 class="text-success">Prestasi</h6>
                                    </div>
                                </div>
                            </a>
                        </div>

                        {{-- Profil Sekolah --}}
                        <div class="col-lg-3 col-md-4 col-sm-6 mb-3">
                            <a href="#" class="text-decoration-none" onclick="alert('Fitur Profil Sekolah sedang dalam pengembangan')">
                                <div class="card border-left-info h-100">
                                    <div class="card-body text-center">
                                        <i class="fas fa-university fa-2x text-info mb-2"></i>
                                        <h6 class="text-info">Profil Sekolah</h6>
                                    </div>
                                </div>
                            </a>
                        </div>

                        {{-- Struktur Organisasi --}}
                        <div class="col-lg-3 col-md-4 col-sm-6 mb-3">
                            <a href="{{ route('admin.struktur_organisasi.index') }}" class="text-decoration-none">
                                <div class="card border-left-warning h-100">
                                    <div class="card-body text-center">
                                        <i class="fas fa-sitemap fa-2x text-warning mb-2"></i>
                                        <h6 class="text-warning">Struktur Organisasi</h6>
                                    </div>
                                </div>
                            </a>
                        </div>

                        {{-- Users --}}
                        <div class="col-lg-3 col-md-4 col-sm-6 mb-3">
                            <a href="{{ route('admin.users.index') }}" class="text-decoration-none">
                                <div class="card border-left-primary h-100">
                                    <div class="card-body text-center">
                                        <i class="fas fa-users fa-2x text-primary mb-2"></i>
                                        <h6 class="text-primary">Kelola User</h6>
                                    </div>
                                </div>
                            </a>
                        </div>

                        {{-- Siswa --}}
                        <div class="col-lg-3 col-md-4 col-sm-6 mb-3">
                            <a href="{{ route('admin.siswa.index') }}" class="text-decoration-none">
                                <div class="card border-left-warning h-100">
                                    <div class="card-body text-center">
                                        <i class="fas fa-user-graduate fa-2x text-warning mb-2"></i>
                                        <h6 class="text-warning">Siswa</h6>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .text-gray-800 {
        color: #5a5c69 !important;
    }
    
    .border-left-primary {
        border-left: 0.25rem solid #4e73df !important;
    }
    
    .border-left-success {
        border-left: 0.25rem solid #1cc88a !important;
    }
    
    .border-left-info {
        border-left: 0.25rem solid #36b9cc !important;
    }
    
    .border-left-warning {
        border-left: 0.25rem solid #f6c23e !important;
    }
    
    .card {
        transition: all 0.3s;
    }
    
    .card:hover {
        transform: translateY(-2px);
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
    }
    
    .text-xs {
        font-size: 0.7rem;
    }
</style>
@endsection

