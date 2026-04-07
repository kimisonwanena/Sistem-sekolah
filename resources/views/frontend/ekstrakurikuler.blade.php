@extends('layouts.frontend')

@section('title', 'Ekstrakurikuler - SMPN KUTIME')

@section('content')
<!-- Header Section -->
<section class="py-5 bg-primary text-white">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h1 class="display-4 font-weight-bold">Ekstrakurikuler</h1>
                <p class="lead">Kembangkan potensi dan bakat Anda di luar kelas dengan mengikuti berbagai ekstrakurikuler di SMPN KUTIME</p>
            </div>
            <div class="col-md-4 text-md-end">
                <i class="fas fa-running fa-5x opacity-50"></i>
            </div>
        </div>
    </div>
</section>

<!-- Content Section -->
<section class="py-5">
    <div class="container">
        
        <!-- Olahraga Section -->
        @if($olahraga->count() > 0)
        <div class="mb-5">
            <div class="d-flex align-items-center mb-4">
                <div class="bg-success rounded-circle p-3 me-3">
                    <i class="fas fa-football-ball text-white fa-2x"></i>
                </div>
                <div>
                    <h2 class="mb-0">Olahraga</h2>
                    <p class="text-muted mb-0">Kembangkan kebugaran fisik dan jiwa sportif</p>
                </div>
            </div>
            
            <div class="row">
                @foreach($olahraga as $item)
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card h-100 border-0 shadow-sm">
                        @if($item->gambar && file_exists(public_path('ekstrakurikuler_images/' . $item->gambar)))
                            <img src="{{ asset('ekstrakurikuler_images/' . $item->gambar) }}" class="card-img-top" alt="{{ $item->nama_ekstrakurikuler }}" style="height: 200px; object-fit: cover;">
                        @else
                            <div class="bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                                <i class="fas fa-running fa-3x text-muted"></i>
                            </div>
                        @endif
                        <div class="card-body">
                            <h5 class="card-title">{{ $item->nama_ekstrakurikuler }}</h5>
                            <p class="card-text text-muted">{{ \Illuminate\Support\Str::limit($item->deskripsi, 100) }}</p>
                            
                            @if($item->pembimbing)
                            <div class="mb-2">
                                <small class="text-muted">
                                    <i class="fas fa-user-tie me-1"></i> Pembimbing: {{ $item->pembimbing->nama }}
                                </small>
                            </div>
                            @endif
                            
                            @if($item->hari)
                            <div class="mb-2">
                                <small class="text-muted">
                                    <i class="fas fa-clock me-1"></i> {{ $item->hari }}, {{ $item->jam }}
                                </small>
                            </div>
                            @endif
                            
                            @if($item->tempat)
                            <div class="mb-2">
                                <small class="text-muted">
                                    <i class="fas fa-map-marker-alt me-1"></i> {{ $item->tempat }}
                                </small>
                            </div>
                            @endif
                        </div>
                        @if($item->link_pendaftaran)
                        <div class="card-footer bg-white border-top-0">
                            <a href="{{ $item->link_pendaftaran }}" target="_blank" class="btn btn-success btn-sm w-100">
                                <i class="fas fa-edit me-1"></i> Daftar Sekarang
                            </a>
                        </div>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        <!-- Seni Musik Section -->
        @if($seniMusik->count() > 0)
        <div class="mb-5">
            <div class="d-flex align-items-center mb-4">
                <div class="bg-info rounded-circle p-3 me-3">
                    <i class="fas fa-music text-white fa-2x"></i>
                </div>
                <div>
                    <h2 class="mb-0">Seni Musik</h2>
                    <p class="text-muted mb-0">Kembangkan kreativitas melalui alunan musik</p>
                </div>
            </div>
            
            <div class="row">
                @foreach($seniMusik as $item)
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card h-100 border-0 shadow-sm">
                        @if($item->gambar && file_exists(public_path('ekstrakurikuler_images/' . $item->gambar)))
                            <img src="{{ asset('ekstrakurikuler_images/' . $item->gambar) }}" class="card-img-top" alt="{{ $item->nama_ekstrakurikuler }}" style="height: 200px; object-fit: cover;">
                        @else
                            <div class="bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                                <i class="fas fa-music fa-3x text-muted"></i>
                            </div>
                        @endif
                        <div class="card-body">
                            <h5 class="card-title">{{ $item->nama_ekstrakurikuler }}</h5>
                            <p class="card-text text-muted">{{ \Illuminate\Support\Str::limit($item->deskripsi, 100) }}</p>
                            
                            @if($item->pembimbing)
                            <div class="mb-2">
                                <small class="text-muted">
                                    <i class="fas fa-user-tie me-1"></i> Pembimbing: {{ $item->pembimbing->nama }}
                                </small>
                            </div>
                            @endif
                            
                            @if($item->hari)
                            <div class="mb-2">
                                <small class="text-muted">
                                    <i class="fas fa-clock me-1"></i> {{ $item->hari }}, {{ $item->jam }}
                                </small>
                            </div>
                            @endif
                            
                            @if($item->tempat)
                            <div class="mb-2">
                                <small class="text-muted">
                                    <i class="fas fa-map-marker-alt me-1"></i> {{ $item->tempat }}
                                </small>
                            </div>
                            @endif
                        </div>
                        @if($item->link_pendaftaran)
                        <div class="card-footer bg-white border-top-0">
                            <a href="{{ $item->link_pendaftaran }}" target="_blank" class="btn btn-info btn-sm w-100">
                                <i class="fas fa-edit me-1"></i> Daftar Sekarang
                            </a>
                        </div>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        <!-- Seni Rupa Section -->
        @if($seniRupa->count() > 0)
        <div class="mb-5">
            <div class="d-flex align-items-center mb-4">
                <div class="bg-warning rounded-circle p-3 me-3">
                    <i class="fas fa-palette text-white fa-2x"></i>
                </div>
                <div>
                    <h2 class="mb-0">Seni Rupa</h2>
                    <p class="text-muted mb-0">Ekspresikan diri melalui karya seni visual</p>
                </div>
            </div>
            
            <div class="row">
                @foreach($seniRupa as $item)
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card h-100 border-0 shadow-sm">
                        @if($item->gambar && file_exists(public_path('ekstrakurikuler_images/' . $item->gambar)))
                            <img src="{{ asset('ekstrakurikuler_images/' . $item->gambar) }}" class="card-img-top" alt="{{ $item->nama_ekstrakurikuler }}" style="height: 200px; object-fit: cover;">
                        @else
                            <div class="bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                                <i class="fas fa-palette fa-3x text-muted"></i>
                            </div>
                        @endif
                        <div class="card-body">
                            <h5 class="card-title">{{ $item->nama_ekstrakurikuler }}</h5>
                            <p class="card-text text-muted">{{ \Illuminate\Support\Str::limit($item->deskripsi, 100) }}</p>
                            
                            @if($item->pembimbing)
                            <div class="mb-2">
                                <small class="text-muted">
                                    <i class="fas fa-user-tie me-1"></i> Pembimbing: {{ $item->pembimbing->nama }}
                                </small>
                            </div>
                            @endif
                            
                            @if($item->hari)
                            <div class="mb-2">
                                <small class="text-muted">
                                    <i class="fas fa-clock me-1"></i> {{ $item->hari }}, {{ $item->jam }}
                                </small>
                            </div>
                            @endif
                            
                            @if($item->tempat)
                            <div class="mb-2">
                                <small class="text-muted">
                                    <i class="fas fa-map-marker-alt me-1"></i> {{ $item->tempat }}
                                </small>
                            </div>
                            @endif
                        </div>
                        @if($item->link_pendaftaran)
                        <div class="card-footer bg-white border-top-0">
                            <a href="{{ $item->link_pendaftaran }}" target="_blank" class="btn btn-warning btn-sm w-100">
                                <i class="fas fa-edit me-1"></i> Daftar Sekarang
                            </a>
                        </div>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        <!-- Empty State -->
        @if($ekstrakurikulers->count() == 0)
        <div class="text-center py-5">
            <i class="fas fa-running fa-5x text-muted mb-4"></i>
            <h3>Belum Ada Ekstrakurikuler</h3>
            <p class="text-muted">Saat ini belum ada ekstrakurikuler yang tersedia. Silakan hubungi pihak sekolah untuk informasi lebih lanjut.</p>
        </div>
        @endif

    </div>
</section>
@endsection
