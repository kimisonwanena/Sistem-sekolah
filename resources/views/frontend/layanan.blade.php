@extends('layouts.frontend')

@section('title', 'Layanan - SMPN KUTIME')

@section('content')
<!-- Page Header -->
<div class="page-header">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center text-white">
                <h1 class="display-4 fw-bold">Layanan Sekolah</h1>
                <p class="lead">Fasilitas dan layanan untuk siswa dan orang tua</p>
            </div>
        </div>
    </div>
</div>



<!-- Ekstrakurikuler di Sekolah Smpn Kutime Section -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Ekstrakurikuler di Sekolah Smpn kutime</h2>
            <p class="text-muted">Pengembangan minat dan bakat siswa</p>
        </div>

@if($layanans->count() > 0)
        <div class="row">
            @foreach($layanans as $layanan)
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="service-card text-center h-100">
@if($layanan->gambar && file_exists(public_path('layanan_images/' . $layanan->gambar)))
                    <img src="{{ asset('layanan_images/' . $layanan->gambar) }}" alt="{{ $layanan->nama_layanan }}" class="img-fluid w-100" style="height: 250px; object-fit: cover; border-radius: 15px 15px 0 0;">
                    @else
                    <div class="d-flex align-items-center justify-content-center" style="height: 250px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                        @if($layanan->icon)
                        <i class="{{ $layanan->icon }} fa-4x" style="color: white;"></i>
                        @else
                        <i class="fas fa-hand-holding-heart fa-4x" style="color: white;"></i>
                        @endif
                    </div>
                    @endif
                    <div class="card-body">
                        <h5 class="mt-2">{{ $layanan->nama_layanan }}</h5>
                        <p>{{ $layanan->deskripsi }}</p>
                        @if($layanan->link)
                        <a href="{{ $layanan->link }}" target="_blank" class="btn btn-sm btn-light">Buka Link</a>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="row">
            <div class="col-md-6 col-lg-3 mb-4">
                <div class="service-card text-center">
                    <div class="card-body">
                        <i class="fas fa-futbol fa-3x mb-3" style="color: #2563eb;"></i>
                        <h5 style="color: #1e293b;">Olahraga</h5>
                        <p style="color: #64748b;">Sepak Bola, Basket, Voli, Futsal</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3 mb-4">
                <div class="service-card text-center">
                    <div class="card-body">
                        <i class="fas fa-music fa-3x mb-3" style="color: #2563eb;"></i>
                        <h5 style="color: #1e293b;">Seni Musik</h5>
                        <p style="color: #64748b;">Paduan Suara, Organ, Gitar</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3 mb-4">
                <div class="service-card text-center">
                    <div class="card-body">
                        <i class="fas fa-palette fa-3x mb-3" style="color: #2563eb;"></i>
                        <h5 style="color: #1e293b;">Seni Rupa</h5>
                        <p style="color: #64748b;">Melukis, Seni Tari, Drama</p>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-3 mb-4">
                <div class="service-card text-center">
                    <div class="card-body">
                        <i class="fas fa-globe fa-3x mb-3" style="color: #2563eb;"></i>
                        <h5 style="color: #1e293b;">Pramuka</h5>
                        <p style="color: #64748b;">Pembentukan karakter dan kedisiplinan</p>
                    </div>
                </div>
            </div>
    
        </div>
        @endif
    </div>
</section>

<!-- CTA Section -->
<section class="py-5 bg-primary text-white">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <h2 class="fw-bold">Siap Bergabung dengan SMPN KUTIME?</h2>
                <p class="lead">Daftar sekarang dan raih masa depan cerah bersama kami</p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <a href="{{ route('ppdb.form') }}" class="btn btn-warning btn-lg">
                    <i class="fas fa-graduation-cap"></i> Daftar Sekarang
                </a>
            </div>
        </div>
    </div>
</section>

<style>
.service-card {
    background: #059669;
    border-radius: 15px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.3);
    transition: all 0.3s;
    height: 100%;
    border: 1px solid #047857;
}

.service-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.4);
}

.service-card h4, 
.service-card h5, 
.service-card p {
    color: white !important;
}
</style>
@endsection
