@extends('layouts.admin')

@section('title', 'Detail Pengumuman')

@section('content')
<div class="container mt-4">
    <div class="row">
        <div class="col-md-12">
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <h4 class="mb-0">
                        <i class="fas fa-bullhorn me-2 text-primary"></i>
                        Detail Pengumuman
                    </h4>
                </div>
                <div class="card-body">
                    {{-- Judul --}}
                    <h3 class="mb-3">{{ $pengumuman->judul }}</h3>
                    
                    {{-- Metadata: Kategori, Hari, Jam, Tanggal, Author, Status --}}
                    <div class="d-flex flex-wrap gap-2 mb-4">
                        <span class="badge bg-primary">{{ ucfirst($pengumuman->kategori ?? 'Berita') }}</span>
                        
                        @if($pengumuman->hari)
                            <span class="badge bg-info text-dark">
                                <i class="fas fa-calendar-day me-1"></i>{{ $pengumuman->hari }}
                            </span>
                        @endif
                        
                        @if($pengumuman->jam)
                            <span class="badge bg-info text-dark">
                                <i class="fas fa-clock me-1"></i>{{ \Carbon\Carbon::parse($pengumuman->jam)->format('H:i') }}
                            </span>
                        @endif
                        
                        <span class="badge bg-secondary">
                            <i class="far fa-calendar-alt me-1"></i>{{ $pengumuman->tgl_post }}
                        </span>
                        
                        <span class="badge bg-{{ $pengumuman->status === 'published' ? 'success' : 'warning' }}">
                            {{ $pengumuman->status === 'published' ? 'Published' : 'Draft' }}
                        </span>
                    </div>
                    
                    <hr>
                    
                    {{-- Gambar --}}
                    @if($pengumuman->file_path)
                        <div class="mb-4">
                            <img src="{{ asset('storage/' . $pengumuman->file_path) }}" alt="{{ $pengumuman->judul }}" class="img-fluid rounded" style="max-height: 400px; width: auto;">
                        </div>
                    @endif
                    
                    {{-- Isi --}}
                    <div class="blog-content">
                        {!! $pengumuman->isi !!}
                    </div>
                    
                    <hr>
                    
                    {{-- Author --}}
                    <p class="text-muted">
                        <i class="far fa-user me-1"></i> 
                        Penulis: {{ $pengumuman->author ?? 'Admin' }}
                    </p>
                    
                    {{-- Tombol Kembali --}}
                    <a href="{{ route('admin.pengumuman.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-1"></i> Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
