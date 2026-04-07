@extends('layouts.frontend')

@section('title', 'Galeri - SMPN KUTIME')

@section('content')
<!-- Page Header -->
<div class="page-header">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center text-white">
                <h1 class="display-4 fw-bold">Galeri</h1>
                <p class="lead">Dokumentasi kegiatan SMPN KUTIME</p>
            </div>
        </div>
    </div>
</div>

<!-- Galeri Foto Section -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Galeri Foto</h2>
            <p class="text-muted">Momen-momen terbaik dari kegiatan sekolah</p>
        </div>
        
        <div class="row">
            @forelse($galeris->where('tipe', 'foto') as $galeri)
            <div class="col-md-4 mb-4">
                <div class="card h-100 border-0 shadow">
                    <img src="{{ asset('storage/' . $galeri->file_path) }}" 
                         alt="{{ $galeri->judul }}" 
                         class="card-img-top"
                         style="height: 220px; object-fit: cover;">
                    <div class="card-body">
                        <h6 class="card-title fw-bold">{{ $galeri->judul }}</h6>
                        @if($galeri->deskripsi)
                        <p class="card-text text-muted small">{{ $galeri->deskripsi }}</p>
                        @endif
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center">
                <p class="text-muted">Belum ada foto galeri.</p>
            </div>
            @endforelse
        </div>
    </div>
</section>

<!-- Galeri Video Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Galeri Video</h2>
            <p class="text-muted">Video dokumentasi kegiatan sekolah</p>
        </div>
        
        <div class="row">
            @forelse($galeris->where('tipe', 'video') as $galeri)
            <div class="col-lg-6 mb-4">
                <div class="card border-0 shadow">
                    <div class="card-body p-0">
                        <div class="video-container">
                            @if($galeri->video_url)
                            <iframe width="100%" height="315" src="{{ $galeri->video_url }}" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                            @endif
                        </div>
                        <div class="p-3">
                            <h5>{{ $galeri->judul }}</h5>
                            <p class="text-muted mb-0">{{ $galeri->deskripsi ?? 'Video dokumentasi kegiatan sekolah' }}</p>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center">
                <p class="text-muted">Belum ada video galeri.</p>
            </div>
            @endforelse
        </div>
    </div>
</section>

<style>
.video-container {
    position: relative;
    padding-bottom: 56.25%;
    height: 0;
    overflow: hidden;
}

.video-container iframe {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
}
</style>
@endsection
