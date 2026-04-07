@extends('layouts.guru')

@section('title', 'Detail Layanan')

@section('content')
<div class="container mt-4">
    <div class="card shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0">
                <i class="fas fa-hand-holding-heart me-2 text-info"></i>
                Detail Layanan
            </h4>
            <a href="{{ route('guru.layanan.index') }}" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left me-1"></i> Kembali
            </a>
        </div>

        <div class="card-body">
            <div class="mb-4">
                <h3 class="card-title">{{ $layanan->nama_layanan }}</h3>
                <div class="d-flex gap-2 mb-3">
                    @if($layanan->kategori === 'digital')
                        <span class="badge bg-info">
                            <i class="fas fa-laptop me-1"></i> Layanan Digital
                        </span>
                    @elseif($layanan->kategori === 'siswa')
                        <span class="badge bg-success">
                            <i class="fas fa-user-graduate me-1"></i> Layanan Siswa
                        </span>
                    @else
                        <span class="badge bg-warning">
                            <i class="fas fa-running me-1"></i> Ekstrakurikuler
                        </span>
                    @endif

                    @if($layanan->status)
                        <span class="badge bg-success">Aktif</span>
                    @else
                        <span class="badge bg-secondary">Nonaktif</span>
                    @endif
                </div>
            </div>

            <hr>

            <div class="mb-3">
                <h5>Deskripsi</h5>
                <p>{{ $layanan->deskripsi ?? 'Tidak ada deskripsi' }}</p>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <h5>Icon</h5>
                    <p><i class="{{ $layanan->icon ?? 'fas fa-circle' }}"></i> {{ $layanan->icon ?? '-' }}</p>
                </div>
                <div class="col-md-6">
                    <h5>Link</h5>
                    @if($layanan->link)
                        <a href="{{ $layanan->link }}" target="_blank" class="btn btn-sm btn-primary">
                            <i class="fas fa-external-link-alt me-1"></i> Buka Link
                        </a>
                    @else
                        <span class="text-muted">-</span>
                    @endif
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <a href="{{ route('guru.layanan.edit', $layanan->id) }}" class="btn btn-warning">
                    <i class="fas fa-edit me-1"></i> Edit
                </a>
                <form action="{{ route('guru.layanan.destroy', $layanan->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" onclick="return confirm('Yakin ingin menghapus layanan ini?')">
                        <i class="fas fa-trash me-1"></i> Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
