@extends('layouts.frontend')

@section('title', 'Profil - SMPN KUTIME')

@section('content')
<!-- Page Header -->
<div class="page-header">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center text-white">
                <h1 class="display-4 fw-bold">Profil Sekolah</h1>
                <p class="lead">Mengenal lebih dekat SMPN KUTIME</p>
            </div>
        </div>
    </div>
</div>

<!-- Visi Misi Section -->
<section class="py-5">
    <div class="container">
        <div class="row mb-5">
            <div class="col-lg-6 mb-4">
                <div class="card border-0 shadow h-100">
                    <div class="card-body p-4">
                        <div class="text-center mb-4">
                            <div class="bg-primary rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                                <i class="fas fa-eye fa-2x text-white"></i>
                            </div>
                        </div>
                        <h3 class="text-center mb-4">Visi</h3>
                        <p class="lead text-center">"Menjadi sekolah menengah pertama yang menghasilkan lulusan berakhlak mulia, berprestasi, dan kompetitif dalam era globalisasi."</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 mb-4">
                <div class="card border-0 shadow h-100">
                    <div class="card-body p-4">
                        <div class="text-center mb-4">
                            <div class="bg-success rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                                <i class="fas fa-bullseye fa-2x text-white"></i>
                            </div>
                        </div>
                        <h3 class="text-center mb-4">Misi</h3>
                        <ul class="list-unstyled">
                            <li class="mb-3"><i class="fas fa-check text-success me-2"></i>Menyelenggarakan pembelajaran yang berkualitas dan inovatif</li>
                            <li class="mb-3"><i class="fas fa-check text-success me-2"></i>Membentuk karakter siswa yang berakhlakul karimah</li>
                            <li class="mb-3"><i class="fas fa-check text-success me-2"></i>Mengembangkan potensi akademik dan non-akademik siswa</li>
                            <li class="mb-3"><i class="fas fa-check text-success me-2"></i>Membangun kerja sama dengan orang tua dan masyarakat</li>
                            <li class="mb-3"><i class="fas fa-check text-success me-2"></i>Menyediakan fasilitas yang memadai untuk pembelajaran</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Sejarah Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4">
                <img src="{{ asset('images/sekolah.jpg') }}" alt="Sejarah Sekolah" class="img-fluid rounded-3 shadow">
            </div>
            <div class="col-lg-6">
                <h2 class="mb-4">Sejarah SMPN KUTIME</h2>
                <p class="text-muted">SMPN KUTIME didirikan pada tahun 2009 dengan tujuan memberikan pendidikan berkualitas bagi masyarakat di wilayah KUTIME dan sekitarnya.</p>
                <p class="text-muted">Selama perjalanan hidupnya, sekolah ini telah mengalami berbagai perkembangan dan peningkatan mutu pendidikan. Kini, SMPN KUTIME menjadi salah satu sekolah favorit di wilayah ini dengan jumlah siswa yang terus meningkat.</p>
                <p class="text-muted">Dengan dukungan tenaga pengajar yang profesional dan fasilitas yang memadai, kami berkomitmen untuk terus meningkatkan kualitas pendidikan.</p>
            </div>
        </div>
    </div>
</section>

<!-- Struktur Organisasi Section -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Struktur Organisasi</h2>
            <p class="text-muted">Tim manajemen SMPN KUTIME</p>
        </div>
        
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="row text-center">
                    <div class="col-md-4 mb-4">
                        <div class="team-card">
                            <div class="team-image mb-3">
                                <img src="https://source.unsplash.com/150x150/?person,man" alt="Kepala Sekolah" class="rounded-circle" width="120" height="120">
                            </div>
                            <h5>Drs. H. Ahmad Wijaya, M.Pd</h5>
                            <p class="text-primary">Kepala Sekolah</p>
                        </div>
                    </div>
                    <div class="col-md-4 mb-4">
                        <div class="team-card">
                            <div class="team-image mb-3">
                                <img src="https://source.unsplash.com/150x150/?person,woman" alt="Wak Kurikulum" class="rounded-circle" width="120" height="120">
                            </div>
                            <h5>Siti Rahayu, S.Pd, M.Si</h5>
                            <p class="text-primary">Wakasek Kurikulum</p>
                        </div>
                    </div>
                    <div class="col-md-4 mb-4">
                        <div class="team-card">
                            <div class="team-image mb-3">
                                <img src="https://source.unsplash.com/150x150/?person" alt="Wak Kesiswaan" class="rounded-circle" width="120" height="120">
                            </div>
                            <h5>Budi Santoso, S.Pd</h5>
                            <p class="text-primary">Wakasek Kesiswaan</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Fasilitas Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Fasilitas Sekolah</h2>
            <p class="text-muted">Fasilitas pendukung pembelajaran</p>
        </div>
        
        <div class="row">
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="facility-card">
                    <i class="fas fa-chalkboard fa-3x text-primary mb-3"></i>
                    <h5>Ruang Kelas</h5>
                    <p class="text-muted">Ruang kelas yang nyaman dengan kapasitas 30-35 siswa per kelas</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="facility-card">
                    <i class="fas fa-laptop fa-3x text-primary mb-3"></i>
                    <h5>Lab Komputer</h5>
                    <p class="text-muted">Lab komputer dengan spesifikasi tinggi dan koneksi internet cepat</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="facility-card">
                    <i class="fas fa-book fa-3x text-primary mb-3"></i>
                    <h5>Perpustakaan</h5>
                    <p class="text-muted">Koleksi buku lengkap dengan suasana belajar yang nyaman</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="facility-card">
                    <i class="fas fa-flask fa-3x text-primary mb-3"></i>
                    <h5>Lab IPA</h5>
                    <p class="text-muted">Laboratorium IPA lengkap untuk praktikum siswa</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="facility-card">
                    <i class="fas fa-futbol fa-3x text-primary mb-3"></i>
                    <h5>Lapangan Olahraga</h5>
                    <p class="text-muted">Lapangan bola voli, basket, dan futsal yang luas</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="facility-card">
                    <i class="fas fa-mosque fa-3x text-primary mb-3"></i>
                    <h5>Masjid</h5>
                    <p class="text-muted">Tempat ibadah untuk kegiatan religius siswa</p>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
.team-card {
    padding: 20px;
    background: white;
    border-radius: 15px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    transition: all 0.3s;
}

.team-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.2);
}

.facility-card {
    text-align: center;
    padding: 30px;
    background: white;
    border-radius: 15px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    transition: all 0.3s;
    height: 100%;
}

.facility-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.2);
}
</style>
@endsection
