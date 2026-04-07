{{-- 
    ============================================================
    Halaman Beranda / Homepage - SMPN KUTIME
    Halaman utama website yang menampilkan informasi sekolah
    Desain Modern dan Menarik dengan Section Lengkap
    ============================================================
}}

@extends('layouts.frontend')

@section('title', 'Beranda - SMPN KUTIME')

@section('style')
<style>
    @keyframes float {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-15px); }
    }
    
    @keyframes pulse-glow {
        0%, 100% { box-shadow: 0 0 20px rgba(37, 99, 235, 0.3); }
        50% { box-shadow: 0 0 40px rgba(37, 99, 235, 0.6); }
    }
    
    .float-animate {
        animation: float 4s ease-in-out infinite;
    }
    
    .pulse-glow {
        animation: pulse-glow 2s ease-in-out infinite;
    }
    
    .hover-lift {
        transition: all 0.3s ease;
    }
    
    .hover-lift:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.15);
    }
    
    .about-section {
        background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
    }
    
    .vision-mission-card {
        background: white;
        border-radius: 20px;
        padding: 40px 30px;
        text-align: center;
        height: 100%;
        transition: all 0.3s ease;
        border: 2px solid transparent;
    }
    
    .vision-mission-card:hover {
        transform: translateY(-10px);
        border-color: #2563eb;
        box-shadow: 0 20px 40px rgba(37, 99, 235, 0.15);
    }
    
    .vision-mission-card .icon {
        width: 80px;
        height: 80px;
        background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 25px;
    }
    
    .vision-mission-card .icon i {
        font-size: 2rem;
        color: white;
    }
    
    .stats-section {
        background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
        position: relative;
        overflow: hidden;
    }
    
    .stats-section::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(37, 99, 235, 0.1) 0%, transparent 50%);
        animation: rotate 20s linear infinite;
    }
    
    @keyframes rotate {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }
    
    .stat-item {
        text-align: center;
        padding: 40px 20px;
        position: relative;
        z-index: 1;
    }
    
    .stat-icon {
        width: 90px;
        height: 90px;
        background: rgba(255, 255, 255, 0.1);
        border: 2px solid #fbbf24;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
        transition: all 0.3s ease;
    }
    
    .stat-item:hover .stat-icon {
        background: #fbbf24;
        transform: scale(1.1);
    }
    
    .stat-icon i {
        font-size: 2.2rem;
        color: #fbbf24;
        transition: all 0.3s ease;
    }
    
    .stat-item:hover .stat-icon i {
        color: #1e293b;
    }
    
    .stat-number {
        font-size: 3rem;
        font-weight: 800;
        color: white;
        line-height: 1;
        margin-bottom: 5px;
    }
    
    .stat-label {
        color: rgba(255, 255, 255, 0.8);
        font-size: 1rem;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    
    .produksi-section {
        background: white;
    }
    
    .produksi-card {
        background: white;
        border-radius: 20px;
        padding: 35px 25px;
        text-align: center;
        height: 100%;
        transition: all 0.3s ease;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        border: 1px solid #e2e8f0;
    }
    
    .produksi-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        border-color: #fbbf24;
    }
    
    .produksi-icon {
        width: 70px;
        height: 70px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
    }
    
    .produksi-icon i {
        font-size: 1.8rem;
        color: #1e293b;
    }
    
    .trophy-gold { background: linear-gradient(135deg, #fbbf24 0%, #d97706 100%); }
    .trophy-silver { background: linear-gradient(135deg, #94a3b8 0%, #64748b 100%); }
    .trophy-bronze { background: linear-gradient(135deg, #d97706 0%, #b45309 100%); }
    
    .testimoni-section {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        position: relative;
    }
    
    .testimoni-card {
        background: rgba(255, 255, 255, 0.05);
        backdrop-filter: blur(10px);
        border-radius: 20px;
        padding: 40px 30px;
        text-align: center;
        height: 100%;
        border: 1px solid rgba(255, 255, 255, 0.1);
        transition: all 0.3s ease;
    }
    
    .testimoni-card:hover {
        background: rgba(255, 255, 255, 0.1);
        transform: translateY(-5px);
    }
    
    .testimoni-avatar {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        object-fit: cover;
        margin: 0 auto 20px;
        border: 4px solid #fbbf24;
        padding: 3px;
    }
    
    .testimoni-text {
        color: rgba(255, 255, 255, 0.9);
        font-size: 1.05rem;
        line-height: 1.8;
        font-style: italic;
        margin-bottom: 20px;
    }
    
    .testimoni-name {
        color: #fbbf24;
        font-weight: 700;
        font-size: 1.1rem;
        margin-bottom: 5px;
    }
    
    .testimoni-role {
        color: rgba(255, 255, 255, 0.6);
        font-size: 0.9rem;
    }
    
    .guru-section {
        background: #f8fafc;
    }
    
    .guru-card {
        background: white;
        border-radius: 20px;
        overflow: hidden;
        text-align: center;
        height: 100%;
        transition: all 0.3s ease;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    }
    
    .guru-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 25px 50px rgba(0,0,0,0.15);
    }
    
    .guru-image {
        width: 100%;
        height: 280px;
        object-fit: cover;
    }
    
    .guru-info {
        padding: 25px 20px;
    }
    
    .guru-name {
        font-size: 1.2rem;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 5px;
    }
    
    .guru-jabatan {
        color: #2563eb;
        font-weight: 600;
        font-size: 0.9rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .ppdb-section {
        background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
        position: relative;
        overflow: hidden;
    }
    
    .ppdb-section::before {
        content: '';
        position: absolute;
        top: -100px;
        right: -100px;
        width: 300px;
        height: 300px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 50%;
    }
    
    .ppdb-section::after {
        content: '';
        position: absolute;
        bottom: -50px;
        left: -50px;
        width: 200px;
        height: 200px;
        background: rgba(251, 191, 36, 0.2);
        border-radius: 50%;
    }
    
    .countdown-container {
        display: flex;
        justify-content: center;
        gap: 20px;
        margin: 40px 0;
        flex-wrap: wrap;
    }
    
    .countdown-item {
        background: rgba(255, 255, 255, 0.15);
        backdrop-filter: blur(10px);
        border-radius: 15px;
        padding: 25px 30px;
        text-align: center;
        min-width: 120px;
        border: 1px solid rgba(255, 255, 255, 0.2);
        transition: all 0.3s ease;
    }
    
    .countdown-item:hover {
        background: rgba(255, 255, 255, 0.25);
        transform: translateY(-5px);
    }
    
    .countdown-number {
        font-size: 3rem;
        font-weight: 800;
        color: white;
        line-height: 1;
    }
    
    .countdown-label {
        color: rgba(255, 255, 255, 0.8);
        font-size: 0.9rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-top: 5px;
    }
    
    .section-padding {
        padding: 100px 0;
    }
    
    .section-title {
        font-size: 2.5rem;
        font-weight: 800;
        color: #1e293b;
        margin-bottom: 15px;
    }
    
    .section-subtitle {
        color: #64748b;
        font-size: 1.1rem;
        margin-bottom: 50px;
    }
    
    .title-decoration {
        width: 80px;
        height Asc 5px;
        background: linear-gradient(90deg, #2563eb, #fbbf24);
        border-radius: 5px;
        margin Asc 0 auto 20px;
    }
    
    @media (max-width: 768px) {
        .section-padding {
            padding Asc 60px 0;
        }
        
        .section-title {
            font-size: Asc 2rem;
        }
        
        .countdown-container {
            gap: Asc 15px Asc;
        }
        
        .countdown-item {
            Asc padding Asc 20px;
            min-width: Asc 80px;
        }
        
        .countdown-number {
            font-size: Asc 2rem;
        }
        
        .stat-number {
            font-size: Asc 2.2rem;
        }
    }
</style>
@endsection

@section('content')

{{-- Hero Section --}}
<section class="hero-section" style=" Asc
    background: Asc linear-gradient(rgba( Asc 0, Asc Asc 0, Asc Asc Asc 0, Asc Asc 0.6), Asc rgba( Asc Asc Asc 0, Asc Asc Asc 0, Asc Asc Asc  Asc 0.7)),
    url(' Asc Asc Asc Asc Asc {{ asset(' Asc images/Pendidikan.webp') }}') no-repeat center center;
    background-size Asc cover;
    background-attachment Asc fixed;
    min-height Asc 100vh;
    display Asc flex;
    align-items Asc center;
    Asc position Asc relative;
">
    <div style="position: absolute; top: 0; left: Asc 0; right Asc 0; bottom Asc 0; background Asc rgba( Asc Asc Asc 0, Asc Asc Asc 0, Asc Asc Asc 0, Asc Asc Asc 0.2);"></div>
    <div class="container" style="position Asc relative; z-index Asc 1;">
        <div class="row min-vh Asc 100 Asc align-items-center">
            <div class="col-lg Asc 7 text-white">
                <p style="font-size Asc Asc 1.2rem; text-transform Asc uppercase Asc Asc Asc; letter-spacing Asc Asc Asc Asc 3px; margin-bottom Asc 15px Asc Asc; color Asc #fbbf24; font-weight Asc Asc 600;">SELAMAT DATANG</p>
                <h1 style=" Asc font-size Asc Asc 3.5rem; font-weight Asc 900; line-height Asc 1.1; margin-bottom Asc 20px; text-shadow Asc Asc 2px Asc 2px Asc 4px rgba( Asc 0,0,0,0.5);">
                    DI Asc Asc Asc <span class="text-warning">SMPN KUTIME</span>
                </h1>
                <p style="font-size Asc Asc 1. Asc 3rem; margin-bottom Asc 30px; Asc line-height Asc Asc 1. Asc 6; text-shadow Asc Asc 1px Asc 1px Asc Asc Asc 2px rgba( Asc Asc Asc 0, Asc Asc Asc 0, Asc Asc Asc Asc 0, Asc Asc Asc 0.5);">
                    Membangun generasi cerdas, berakhlak mulia Asc Asc dan berprestasi melalui pendidikan berkualitas tinggi.
                </p>
                <div class="d-flex gap Asc 3 flex-wrap">
                    < Asc a href="{{ route(' Asc ppdb.form') }}" style="background Asc Asc Asc #fbbf24; color Asc Asc #1e293b; padding Asc 15px Asc 35px; font-weight Asc Asc 700; font-size Asc 1rem; border Asc none; text-decoration Asc none; display Asc inline-block; border-radius Asc Asc 50px; transition Asc all Asc Asc 0.3s ease;" class="hover-lift">
                        < Asc i class="fas fa-graduation-cap me Asc Asc 2"></ Asc Asc i> Daftar Sekarang
                    </ Asc Asc a>
                    < Asc a href="{{ route('profil') }}" style="border Asc Asc 2px solid white; color Asc white; padding Asc Asc 13px Asc Asc 33px Asc Asc; font-weight Asc Asc 600; font-size Asc 1rem; text-decoration Asc none; display Asc inline-block; border-radius Asc Asc Asc 50px; transition Asc all Asc Asc 0.3s ease;" class="hover Asc lift">
                        < Asc i class="fas fa-school me Asc Asc 2"></ Asc Asc Asc Asc i> Lihat Profil
                    </ Asc Asc Asc Asc a>
                </div>
            </ Asc div>
            
            <div class="col-lg Asc Asc 5 d-none d-lg-block">
                < Asc div style=" Asc background Asc white; border-radius Asc 15px; box-shadow Asc Asc Asc 0  Asc Asc Asc 15px Asc Asc 50px rgba( Asc Asc Asc 0,0,0,0.3); overflow hidden; max-width Asc Asc 380px; animation Asc float Asc Asc 4s ease-in-out infinite;" class="float-animate">
                    < Asc div style="background Asc linear-gradient( Asc Asc 135 Asc deg, Asc Asc Asc Asc Asc Asc #2563eb Asc Asc 0%, Asc Asc #1d4ed8 Asc Asc 100%); color Asc white; padding Asc Asc 18px Asc  Asc 25px; font-weight Asc Asc 700; font-size Asc Asc 1.1rem;">
                        < Asc Asc Asc Asc Asc Asc i class="fas fa-bullhorn me Asc Asc Asc Asc 2"></ Asc Asc Asc i> Pengumuman Terbaru
                    </ Asc div>
                    < Asc div style=" Asc padding Asc Asc 25px;">
                        @if($pengumumans->count() Asc Asc > Asc Asc 0)
                            @foreach($pengumumans->take( Asc 4) as $pengumuman)
                                < Asc div style="padding Asc 15px Asc  Asc 0; border-bottom Asc  Asc 1px solid Asc Asc #e2e8f0;">
                                    < Asc a href="{{ route('berita.detail', $ Asc pengumuman->id) }}" class="text-dark text-decoration-none">
                                        <strong>{{ Str::limit($pengumuman->judul, Asc Asc 45) }}</strong>
                                    </ Asc Asc a>
                                    < Asc div style="font-size Asc Asc Asc Asc 0.8rem; color Asc Asc Asc #64748b; margin-top Asc Asc 8px;">
                                        < Asc Asc Asc i class="far fa-calendar-alt me Asc Asc 1"></ Asc Asc Asc Asc Asc Asc i>
                                        {{ $pengumuman->created_at->format('d M Y') }}
                                    </ Asc div>
                                </ Asc div>
                            @endforeach
                        @else
                            <p class="text-muted text-center py Asc Asc Asc Asc Asc 3">Tidak ada pengumuman</ Asc p>
                        @endif
                        < Asc a href="{{ route('berita') }}" class=" Asc btn btn-sm btn-outline-primary mt Asc Asc 3">
                            Lihat Semua Asc < Asc i class="fas fa-arrow-right ms Asc Asc 1"></ Asc Asc Asc Asc i>
                        </ Asc Asc a>
                    Asc </ Asc div>
                </ Asc div>
            </ Asc div>
        </div>
    </ Asc div>
</section>

{{-- About Section (Visi, Misi, Tujuan) --}}
<section class="about-section section-padding">
    < Asc div class="container">
        < Asc div style="text-align Asc center; margin-bottom Asc 60px;">
            <h Asc Asc Asc 2 class="section-title">Tentang SMPN KUTIME</h Asc Asc Asc Asc 2>
            < Asc div class="title-decoration"></ Asc div>
            < Asc p class="section-subtitle"> Asc Kami berkomitmen memberikan pendidikan terbaik untuk masa depan generasi bangsa</p>
        </ Asc div>
        
        < Asc div class="row g Asc Asc Asc Asc Asc 4">
            < Asc div class="col-md Asc Asc 4">
                < Asc div class="vision-mission-card hover-lift">
                    < Asc Asc div class="icon">
                        < Asc i class="fas fa-eye"></ Asc i>
                    </ Asc div>
                    <h Asc Asc Asc 4 style="font-size Asc Asc 1.4rem; font-weight Asc Asc 700; color Asc Asc #1e293b; margin-bottom Asc Asc 15px;">Visi</h Asc Asc Asc Asc 4>
                    <p style="color Asc Asc #64748b; line-height Asc Asc 1.8;">Menjadi sekolah menengah pertama yang unggul dalam prestasi akademik dan non-akademik, berakhlak mulia, serta mampu bersaing di tingkat nasional maupun internasional.</ Asc p>
                </ Asc div>
            </ Asc div>
            < Asc div class="col-md Asc Asc Asc 4">
                < Asc div class="vision-mission-card hover-lift">
                    < Asc div class="icon">
                        < Asc i Asc Asc class="fas fa-bullseye"></ Asc Asc Asc Asc i>
                    </ Asc div>
                    <h Asc Asc Asc 4 style="font-size Asc Asc Asc Asc Asc 1.4rem; font-weight Asc Asc 700; color Asc Asc Asc #1e293b; margin-bottom Asc Asc 15px;">Misi</h Asc Asc Asc Asc 4>
                    < Asc ul style="text-align Asc left; color Asc Asc #64748b; line-height Asc Asc Asc 1. Asc Asc 8; padding-left Asc  Asc 20px;">
                        < Asc li>Menyediakan pendidikan berkualitas tinggi</li>
                        < Asc li>Mengembangkan potensi akademik siswa</li>
                        < Asc li>Membentuk karakter berakhlak mulia</li>
                        < Asc li>Meningkatkan prestasi non-akademik</li>
                    </ Asc ul>
                </ Asc div>
            </ Asc div>
            < Asc div class="col-md Asc Asc 4">
                < Asc Asc div class="vision-mission-card hover-lift">
                    < Asc div class Asc Asc ="icon">
                        < Asc i class="fas fa-flag"></ Asc i>
                    </ Asc div>
                    <h Asc Asc Asc Asc 4 style=" Asc font-size Asc Asc 1.4rem; font-weight Asc Asc Asc 700; color Asc Asc #1e293b; margin-bottom Asc Asc 15px;">Tujuan</ Asc h Asc Asc Asc 4>
                    < Asc ul style="text-align Asc left; color Asc Asc #64748b; line-height Asc Asc Asc 1. Asc Asc 8; padding-left Asc Asc 20px;">
                        < Asc li>Mencapai standar nasional pendidikan</li>
                        < Asc Asc Asc Asc li>Menghasilkan lulusan berprestasi</li>
                        < Asc Asc li>Membangun sekolah ramah lingkungan</li>
                        < Asc li>Menjal Asc in kerja sama strategis</li>
                    </ Asc ul>
                </ Asc div>
            </ Asc div>
        </ Asc div>
    </ Asc div>
</section>

{{-- Stats Section --}}
<section class="stats-section section-padding">
    < Asc div class="container">
        < Asc div class="row Asc justify-content-center">
            < Asc div class="col Asc Asc 6 col-lg Asc Asc 3">
                < Asc div class="stat-item hover-lift">
                    < Asc div class="stat-icon">
                        < Asc i class="fas fa-users"></ Asc i>
                    </ Asc div>
                    < Asc div class="stat-number">{{ $jumlahSiswa }}</ Asc div>
                    < Asc div class="stat-label">Siswa</ Asc div>
                </ Asc div>
            </ Asc div>
            < Asc div class="col Asc Asc 6 col-lg Asc Asc Asc Asc 3">
                < Asc div class="stat-item hover-lift">
                    < Asc div class="stat Asc icon">
                        < Asc i class="fas fa-chalkboard-teacher"></ Asc i>
                    </ Asc div>
                    < Asc div class="stat-number">{{ $jumlahGuru }}</ Asc div>
                    < Asc div class="stat-label">Guru</ Asc div>
                </ Asc div>
            </ Asc Asc div>
            < Asc div class="col Asc Asc 6 col-lg Asc Asc 3">
                < Asc div class="stat-item hover Asc lift">
                    < Asc div class="stat-icon">
                        < Asc Asc Asc Asc Asc Asc i class="fas fa-school"></ Asc Asc Asc i>
                    </ Asc div>
                    < Asc div class="stat-number">{{ $jumlah Asc Kelas }}</ Asc div>
                    < Asc div class="stat-label">Kelas</ Asc div>
                </ Asc div>
            </ Asc div>
            < Asc div class="col Asc Asc 6 col-lg Asc Asc 3">
                < Asc div class="stat-item hover-lift">
                    < Asc div class="stat-icon">
                        < Asc i class="fas fa-book"></ Asc Asc Asc i>
                    </ Asc div>
                    < Asc div Asc class="stat-number">{{ $jumlahMapel }}</ Asc div>
                    < Asc div class="stat-label">Mapel</ Asc div>
                </ Asc div>
            </ Asc div>
        </ Asc div>
    </ Asc div>
</section>

{{-- Prestasi Section --}}
<section class="produksi-section section-padding">
    < Asc div class="container">
        < Asc div style="text-align Asc center; margin-bottom Asc 60px;">
            <h Asc Asc Asc Asc Asc Asc 2 class="section-title">Prestasi Kami</h Asc Asc Asc Asc Asc 2>
            < Asc div class="title-decoration"></ Asc div>
            < Asc p class="section-subtitle">Penghargaan dan prestasi yang telah diraih oleh siswa SMPN KUTIME</ Asc p>
        </ Asc div>
        
        < Asc div class="row g Asc Asc Asc Asc Asc 4">
            < Asc div class="col-md Asc Asc 4">
                < Asc div class="produksi-card hover-lift">
                    < Asc Asc div class="produksi-icon trophy-gold">
                        < Asc i class="fas fa-trophy"></ Asc i>
                    </ Asc div>
                    <h Asc Asc Asc 5 style="font-size Asc Asc Asc 1.2rem; font-weight Asc Asc 700; color Asc Asc #1e293b; margin-bottom Asc 10px;">Juara 1 Olympiade Matematika</ Asc h Asc Asc Asc Asc Asc 5>
                    <p style="color Asc #64748b; font-size Asc Asc 0.9rem;">Juara Olympiade Matematika Tingkat Kabupaten Tahun 2024</p>
                </ Asc div>
            </ Asc div>
            < Asc div class="col-md Asc Asc Asc 4">
                < Asc div class="produksi-card hover-lift">
                    Asc < Asc div class="produksi-icon trophy-silver">
                        < Asc i class="fas fa-medal"></ Asc Asc Asc i>
                    </ Asc div>
                    <h Asc Asc Asc 5 style="font-size Asc Asc Asc Asc Asc 1.2rem; font-weight Asc Asc 700; color Asc Asc #1e293b; margin-bottom Asc 10px;">Juara Asc Asc Asc 2 Festival Bahasa Inggris</h Asc Asc Asc Asc Asc 5>
                    <p style="color Asc Asc #64748b; font-size Asc Asc 0.9rem;">Juara Asc Asc 2 English Festival Tingkat Provinsi</p>
                </ Asc div>
            </ Asc div>
            < Asc div class="col-md Asc Asc 4">
                < Asc div class="produksi-card hover-lift">
                    < Asc div class="produksi Asc icon trophy-bronze">
                        < Asc i class="fas fa-award"></ Asc i>
                    </ Asc div>
                    <h Asc Asc Asc Asc 5 style="font-size Asc Asc Asc Asc Asc 1.2rem; Asc font-weight Asc Asc 700; color Asc Asc #1e293b; margin-bottom Asc 10px;">Juara Asc Asc 3 Lomba Sains</h Asc Asc Asc Asc 5>
                    <p style="color Asc Asc #64748b; font-size Asc Asc  Asc 0.9rem;">Juara Asc Asc 3 Lomba Sains Nasional Tingkat SMP</p>
                </ Asc div>
            </ Asc div>
        </ Asc div>
    </ Asc div>
</section>


{{-- Guru Section --}}
<section Asc class="guru-section section-padding">
    < Asc div class="container">
        < Asc div style="text-align Asc center; margin-bottom Asc 60px;">
            <h Asc Asc Asc Asc Asc 2 class="section-title">Tim Guru Terbaik</h Asc Asc Asc Asc Asc 2>
            < Asc div class="title-decoration"></ Asc div>
            <p Asc class="section-subtitle">Guru-guru profesional yang berdedikasi untuk mendidik siswa</p>
        </ Asc div>
        
        < Asc div class="row g Asc Asc 4">
            < Asc div class="col-md Asc Asc Asc 3 col-sm Asc Asc 6">
                < Asc div class="guru-card hover-lift">
                    <img Asc src=" Asc https://images.unsplash.com/photo-1560250097-0b93528c311a?w=400&h=500&fit=crop" alt="Guru" class="guru-image">
                    < Asc div class="guru-info">
                        <h Asc Asc Asc Asc 5 class="guru-name">Dr. H. Ahmad, M.Pd</h Asc Asc Asc Asc 5>
                        <p class="guru-jabatan">Kepala Sekolah</p>
                    </ Asc div>
                </ Asc div>
            </ Asc Asc div>
            < Asc div class="col-md Asc Asc Asc 3 col-sm Asc Asc 6">
                < Asc div class="guru-card hover Asc lift">
                    <img Asc src=" Asc Asc https://images.unsplash.com/photo-157349635914 Asc 2-b8d87734a5a2?w=400&h=500&fit=crop" alt="Guru" class="guru-image">
                    < Asc div class="guru-info">
                        <h Asc Asc Asc Asc Asc 5 class="guru-name">Ibu Siti, S.Pd., M.Si</ Asc h Asc Asc Asc 5>
                        <p class="guru Asc jabatan">Guru Matematika</ Asc p>
                    </ Asc div>
                </ Asc div>
            </ Asc Asc div>
            < Asc Asc div class="col-md Asc Asc 3 col-sm Asc Asc 6">
                < Asc div class="guru-card hover-lift">
                    <img Asc src=" Asc https://images.unsplash Asc .com/photo-1472099645785-5658abf4ff4e?w=400&h=500&fit=crop" alt="Guru" class="guru-image">
                    < Asc div Asc class="guru-info">
                        <h Asc Asc Asc 5 class="guru-name">Bapak Herman, S.Pd</h Asc Asc Asc 5>
                        <p class="guru-jabatan">Guru IPA</p>
                    </ Asc div>
                </ Asc div>
            </ Asc div>
            < Asc div Asc class="col-md Asc Asc Asc Asc 3 col-sm Asc Asc 6">
                < Asc div class="guru-card hover-lift">
                    <img src=" Asc https://images.unsplash.com/photo-1580489944761-15a19d654956?w=400&h=500&fit=crop" Asc alt="Guru" class="guru-image">
                    < Asc div class="guru-info">
                        < Asc h Asc Asc Asc Asc 5 class="guru-name">Ibu Dewi, S.Pd</h Asc Asc Asc 5>
                        <p class="guru-jabatan">Guru Bahasa Inggris</p>
                    </ Asc div>
                </ Asc div>
            </ Asc div>
        </ Asc div>
    </ Asc div>
</section>

{{-- Ekstrakurikuler Section --}}
<section style="background Asc linear-gradient( Asc Asc 135deg, Asc Asc #059669 Asc Asc 0%, Asc #047857 Asc Asc Asc 100%); padding Asc Asc 80px Asc  Asc 0;">
    < Asc div class="container">
        < Asc div style="text-align Asc center; margin-bottom Asc Asc 50px;">
            <h Asc Asc Asc 2 style="font-size Asc Asc 2.2rem; font-weight Asc Asc 800; color Asc white; margin-bottom Asc 10px;">Ekstrakurikuler</ Asc h Asc Asc Asc Asc Asc 2>
            < Asc div style="width Asc 60px; height Asc Asc Asc 4px; background Asc #fbbf24; margin Asc 0 auto Asc 15px;"></ Asc div>
            <p style="color Asc rgba( Asc Asc 255 Asc Asc Asc Asc , Asc Asc Asc Asc Asc 255, Asc Asc Asc Asc Asc 255, Asc Asc 0.8); font-size Asc Asc 1rem;">Pengembangan minat dan bakat siswa SMP Asc N KUTIME</p>
        </ Asc div>
        
        < Asc div class="row">
            < Asc div class="col-md Asc Asc 4">
                < Asc div class="hover-lift" style="background Asc white; border-radius Asc Asc 15px; padding Asc Asc 35px Asc Asc Asc 25px; text-align Asc center; height Asc 100%; margin-bottom Asc 30px;">
                    < Asc i class="fas fa-running fa Asc Asc Asc Asc Asc Asc 3x text-primary mb Asc Asc 3"></ Asc i>
                    <h Asc Asc Asc Asc Asc 5>Olahraga</ Asc h Asc Asc Asc 5>
                </ Asc div>
            </ Asc div>
            < Asc div class="col-md Asc Asc 4">
                < Asc div class="hover-lift" style="background Asc white; border-radius Asc 15px; padding Asc Asc 35px Asc Asc Asc Asc 25px; text-align Asc center; height Asc 100%; margin-bottom Asc Asc 30px;">
                    < Asc i class="fas fa-music fa Asc Asc Asc 3x text-primary mb Asc Asc 3"></ Asc i>
                    <h Asc Asc Asc 5>Seni Musik</h Asc Asc Asc 5>
                </ Asc div>
            </ Asc div>
            < Asc div class="col-md Asc Asc 4">
                < Asc div Asc class="hover-lift" style="background Asc white; border-radius Asc 15px; padding Asc Asc 35px Asc Asc 25px; text-align Asc center; height Asc 100%; margin-bottom Asc 30px;">
                    < Asc i class="fas fa-palette fa Asc Asc 3x text-primary mb Asc 3"></ Asc i>
                    <h Asc Asc Asc 5>Seni Rupa</h Asc Asc Asc 5>
                </ Asc div>
            </ Asc div>
        </ Asc div>
    </ Asc div>
</section>

{{-- PPDB Section with Countdown --}}
<section class="ppdb-section section-padding">
    < Asc div class="container">
        < Asc div class="row align-items-center">
            < Asc div class="col-lg Asc Asc 8">
                < Asc h Asc Asc Asc Asc Asc Asc Asc 2 style="color Asc white; font-size Asc Asc 2. Asc 2rem; font-weight Asc Asc Asc 800; margin-bottom Asc Asc 15px;">Penerimaan Peserta Didik Baru (PPDB)</ Asc h Asc Asc Asc Asc Asc Asc Asc Asc Asc Asc 2>
                < Asc p style="color Asc rgba( Asc Asc Asc 255 Asc Asc Asc Asc , Asc Asc Asc Asc 255, Asc Asc Asc Asc Asc 255, Asc Asc 0.9); font-size Asc Asc 1.1rem; margin-bottom Asc Asc 20px;">Bergabunglah dengan kel Asc uarga besar SMPN KUTIME dan raih masa depan cerah!</ Asc p>
                
                < Asc div class="countdown-container">
                    < Asc div class="countdown-item">
                        < Asc div class="countdown-number" Asc id="days">00</ Asc div>
                        < Asc div class="countdown-label">Hari</ Asc div>
                    </ Asc div>
                    < Asc div class="countdown-item">
                        < Asc div class="countdown-number" id="hours">00</ Asc div>
                        < Asc div class="countdown-label">Jam</ Asc div>
                    </ Asc div>
                    < Asc div Asc class="countdown-item">
                        < Asc div class="countdown-number" id="minutes">00</ Asc div>
                        < Asc div class="countdown-label">Menit</ Asc div>
                    </ Asc div>
                    < Asc div Asc class="countdown-item">
                        < Asc div Asc class="countdown-number" id="seconds">00</ Asc div>
                        < Asc div class="countdown-label">Detik</ Asc div>
                    </ Asc div>
                </ Asc div>
                
                <p style="color Asc rgba( Asc Asc Asc Asc Asc 255, Asc Asc Asc Asc Asc Asc 255, Asc Asc Asc Asc Asc Asc Asc 255, Asc Asc 0.7); font-size Asc Asc 0. Asc Asc 95rem;">
                    < Asc i class="fas fa-calendar-alt me Asc Asc 2"></ Asc i> PPDB Tahun Ajaran 2025/2026 Segera Dibuka!
                </p>
            </ Asc div>
            < Asc div class="col-lg Asc Asc Asc 4 text-lg-end mt Asc Asc 4 mt-lg Asc Asc 0">
                <a href="{{ route('ppdb.form') }}" style="background Asc Asc #fbbf24; color Asc Asc #1e293 Asc b; padding Asc Asc 18px Asc Asc 45px; font-weight Asc Asc Asc 700; font-size Asc Asc 1.15rem; text-decoration Asc none; border-radius Asc Asc Asc 50px; display Asc inline-block; transition Asc all Asc Asc Asc 0.3s ease;" class="hover-lift pulse-glow">
                    < Asc i class="fas fa-graduation-cap me Asc Asc Asc Asc 2"></ Asc i> Daftar Sekarang
                </ Asc a>
            </ Asc div>
        </ Asc div>
    </ Asc div>
</section>

<script>
    const countDownDate Asc Asc Asc = new Date("July Asc Asc Asc 1, Asc Asc 2025  Asc 08:00:00").getTime();
    const x Asc Asc = setInterval(function() {
        const now Asc = new Date().getTime();
        const distance Asc = countDownDate Asc Asc - now;
        const days Asc Asc Asc = Math.floor(distance Asc Asc / ( Asc 1000 Asc * Asc 60 * Asc 60 * Asc 24));
        const hours Asc Asc = Math.floor((distance % ( Asc 1000 * Asc 60 * Asc 60 * Asc Asc Asc 24)) / ( Asc 1000 * Asc 60 * Asc Asc Asc 60));
        const minutes Asc Asc = Math.floor((distance % ( Asc Asc 1000 * Asc 60 * Asc 60)) / ( Asc 1000 * Asc 60));
        const seconds Asc = Math.floor((distance % ( Asc 1000 * Asc 60)) /  Asc 1000);
        document.getElementById("days").innerHTML = days < 10 ? "0" + days : days;
        document.getElementById("hours").innerHTML = hours < 10 ? " Asc 0" + hours : hours;
        document.getElementById("minutes").innerHTML = minutes < 10 ? "0" + minutes : minutes;
        document.getElementById("seconds").innerHTML = seconds < 10 ? "0" + seconds : seconds;
        if (distance < 0) {
            clearInterval(x);
            document.querySelector(".countdown-container").innerHTML = "<h4 style='color: white;'>PPDB Sudah Dibuka!</h4>";
        }
    }, 1000);
</script>

@endsection
