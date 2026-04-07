{{-- 
    ============================================================
    Halaman Berita - SMPN KUTIME
    Menampilkan daftar semua berita/pengumuman sekolah
    ============================================================
--}}

{{-- Meng-extend layout frontend --}}
@extends('layouts.frontend')

{{-- Mengatur judul halaman --}}
@section('title', 'Berita - SMPN KUTIME')

{{-- Mengisi konten utama halaman --}}
@section('content')

{{-- Page Header: Judul bagian atas halaman --}}
<div class="page-header">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center text-white">
                <h1 class="display-4 fw-bold">Berita & Informasi</h1>
                <p class="lead">Informasi terbaru dari SMPN KUTIME</p>
            </div>
        </div>
    </div>
</div>

{{-- Berita Section: Bagian utama menampilkan daftar berita --}}
<section class="py-5">
    <div class="container">
        <div class="row">
            {{-- Cek apakah ada berita --}}
            @if($pengumumans->count() > 0)
                {{-- Loop menampilkan semua berita --}}
                @foreach($pengumumans as $pengumuman)
                    {{-- Kolom untuk setiap berita (3 kolom per baris) --}}
                    <div class="col-md-6 col-lg-4 mb-4">
                        {{-- Card berita --}}
                        <div class="card h-100 shadow-sm">
                            @if($pengumuman->file_path)
                                <img src="{{ asset('storage/' . $pengumuman->file_path) }}" alt="{{ $pengumuman->judul }}" style="height: 200px; object-fit: cover; width: 100%;">
                            @else
                                <img src="https://images.unsplash.com/photo-1523050854058-8df90110c9f1?w=600&h=400&fit=crop" alt="{{ $pengumuman->judul }}" style="height: 200px; object-fit: cover; width: 100%;">
                            @endif
                            <div class="card-body">
                                {{-- Header card: kategori, hari, jam, dan tanggal --}}
                                <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-1">
                                    {{-- Badge kategori berita --}}
                                    <span class="badge bg-primary">{{ $pengumuman->kategori ?? 'Berita' }}</span>
                                    
                                    {{-- Hari dan Jam (jika ada) --}}
                                    @if($pengumuman->hari || $pengumuman->jam)
                                        <small class="text-info">
                                            @if($pengumuman->hari)
                                                <i class="fas fa-calendar-day me-1"></i>{{ $pengumuman->hari }}
                                            @endif
                                            @if($pengumuman->jam)
                                                <i class="fas fa-clock me-1"></i>{{ \Carbon\Carbon::parse($pengumuman->jam)->format('H:i') }}
                                            @endif
                                        </small>
                                    @endif
                                    
                                    {{-- Tanggal publish --}}
                                    <small class="text-muted">{{ $pengumuman->created_at->format('d M Y') }}</small>
                                </div>
                                {{-- Judul berita --}}
                                <h5 class="card-title">{{ $pengumuman->judul }}</h5>
                                {{-- Isi ringkas berita (maks 100 karakter) --}}
                                <p class="card-text text-muted">{{ Str::limit(strip_tags($pengumuman->isi), 100) }}</p>
                                {{-- Link ke detail berita --}}
                                <a href="{{ route('berita.detail', $pengumuman->id) }}" class="btn btn-outline-primary btn-sm">
                                    Baca Selengkapnya <i class="fas fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
                
                {{-- Pagination: Navigasi halaman --}}
                <div class="col-12 mt-4">
                    <div class="d-flex justify-content-center">
                        {{ $pengumumans->links() }}
                    </div>
                </div>
            @else
                {{-- Tampilan jika belum ada berita --}}
                <div class="col-12 text-center py-5">
                    <i class="fas fa-newspaper fa-4x text-muted mb-3"></i>
                    <h4 class="text-muted">Belum ada berita</h4>
                    <p class="text-muted">Berita akan ditampilkan di sini</p>
                    <a href="{{ route('beranda') }}" class="btn btn-primary mt-3">Kembali ke Beranda</a>
                </div>
            @endif
        </div>
    </div>
</section>
@endsection
