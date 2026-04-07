{{-- 
    ============================================================
    Halaman Detail Berita - SMPN KUTIME
    Menampilkan konten lengkap dari sebuah berita/pengumuman
    ============================================================
--}}

{{-- Meng-extend layout frontend --}}
@extends('layouts.frontend')

{{-- Mengatur judul halaman dengan judul berita --}}
@section('title', $pengumuman->judul . ' - SMPN KUTIME')

{{-- Mengisi konten utama halaman --}}
@section('content')

{{-- Page Header: Judul bagian atas halaman --}}
<div class="page-header">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center text-white">
                <h1 class="display-4 fw-bold">Detail Berita</h1>
                <p class="lead">Informasi lengkap dari SMPN KUTIME</p>
            </div>
        </div>
    </div>
</div>

{{-- Berita Detail Section: Bagian utama menampilkan detail berita --}}
<section class="py-5">
    <div class="container">
        <div class="row">
            {{-- Layout tengah dengan lebar 8 kolom --}}
            <div class="col-lg-8 mx-auto">
                {{-- Breadcrumb: Navigasi lokasi --}}
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        {{-- Link ke Beranda --}}
                        <li class="breadcrumb-item"><a href="{{ route('beranda') }}">Beranda</a></li>
                        {{-- Link ke Daftar Berita --}}
                        <li class="breadcrumb-item"><a href="{{ route('berita') }}">Berita</a></li>
                        {{-- Halaman aktif (judul berita singkat) --}}
                        <li class="breadcrumb-item active" aria-current="page">{{ Str::limit($pengumuman->judul, 30) }}</li>
                    </ol>
                </nav>
                
                {{-- Artikel/postingan blog --}}
                <article class="blog-post">
                    {{-- Tampilkan foto jika ada --}}
                    @if($pengumuman->file_path)
                        <div class="mb-4">
                            <img src="{{ asset('storage/' . $pengumuman->file_path) }}" alt="{{ $pengumuman->judul }}" class="img-fluid rounded" style="max-height: 400px; width: 100%; object-fit: cover;">
                        </div>
                    @endif
                    
                    {{-- Header artikel: kategori, judul, tanggal, author --}}
                    <div class="mb-4">
                        {{-- Badge kategori --}}
                        <span class="badge bg-primary mb-2">{{ $pengumuman->kategori ?? 'Berita' }}</span>
                        {{-- Judul berita --}}
                        <h2 class="blog-post-title">{{ $pengumuman->judul }}</h2>
                        
                        {{-- Info meta: tanggal, hari, jam, dan author --}}
                        <p class="text-muted">
                            <i class="far fa-calendar-alt"></i> {{ $pengumuman->created_at->format('d F Y') }}
                            @if($pengumuman->hari)
                                <span class="mx-2">|</span>
                                <i class="far fa-calendar-day"></i> {{ $pengumuman->hari }}
                            @endif
                            @if($pengumuman->jam)
                                <span class="mx-2">|</span>
                                <i class="far fa-clock"></i> {{ \Carbon\Carbon::parse($pengumuman->jam)->format('H:i') }} WIB
                            @endif
                            <span class="mx-2">|</span>
                            <i class="far fa-user"></i> {{ $pengumuman->author ?? 'Admin' }}
                        </p>
                    </div>
                    
                    {{-- Garis pemisah --}}
                    <hr>
                    
                    {{-- Konten utama berita (didukung HTML) --}}
                    <div class="blog-content">
                        {!! $pengumuman->isi !!}
                    </div>
                    
                    {{-- Garis pemisah --}}
                    <hr class="my-4">
                    
                    {{-- Footer artikel: tombol share dan kembali --}}
                    <div class="d-flex justify-content-between align-items-center">
                        {{-- Tombol berbagi ke media sosial --}}
                        <div class="share-buttons">
                            <span class="me-2">Bagikan:</span>
                            <a href="#" class="btn btn-sm btn-primary"><i class="fab fa-facebook-f"></i></a>
                            <a href="#" class="btn btn-sm btn-info"><i class="fab fa-twitter"></i></a>
                            <a href="#" class="btn btn-sm btn-success"><i class="fab fa-whatsapp"></i></a>
                        </div>
                        {{-- Tombol kembali ke daftar berita --}}
                        <a href="{{ route('berita') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left"></i> Kembali ke Berita
                        </a>
                    </div>
                </article>
            </div>
        </div>
    </div>
</section>

{{-- Style tambahan untuk konten blog --}}
<style>
{{-- Ukuran font konten --}}
.blog-content {
    font-size: 1.1rem;
    line-height: 1.8;
}

{{-- Gambar dalam konten --}}
.blog-content img {
    max-width: 100%;
    height: auto;
    border-radius: 10px;
    margin: 20px 0;
}
</style>
@endsection
