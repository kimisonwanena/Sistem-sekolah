@extends('layouts.guru')

@section('title', 'Detail Berita')

@section('content')
<div class="container mt-4">
    <div class="card shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0">
                <i class="fas fa-newspaper me-2 text-info"></i>
                Detail Berita
            </h4>
            <a href="{{ route('guru.pengumuman.index') }}" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left me-1"></i> Kembali
            </a>
        </div>

        <div class="card-body">
            <div class="mb-4">
                <h3 class="card-title">{{ $pengumuman->judul }}</h3>
                <div class="d-flex gap-3 text-muted small">
                    <span>
                        <i class="fas fa-calendar me-1"></i>
                        {{ \Carbon\Carbon::parse($pengumuman->tgl_post)->format('d F Y') }}
                    </span>
                    <span>
                        <i class="fas fa-user me-1"></i>
                        {{ $pengumuman->author ?? 'Admin' }}
                    </span>
                    <span>
                        @if($pengumuman->status === 'published')
                            <span class="badge bg-success">Published</span>
                        @else
                            <span class="badge bg-secondary">Draft</span>
                        @endif
                    </span>
                </div>
            </div>

            <hr>

            {{-- Tampilkan foto atau video jika ada --}}
            @if($pengumuman->tipe_file === 'foto' && $pengumuman->file_path)
                <div class="mb-4">
                    <img src="{{ asset('storage/' . $pengumuman->file_path) }}" alt="{{ $pengumuman->judul }}" class="img-fluid rounded" style="max-height: 400px; width: 100%; object-fit: cover;">
                </div>
            @elseif($pengumuman->tipe_file === 'video' && $pengumuman->video_url)
                <div class="mb-4">
                    @php
                        $videoId = '';
                        if (preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/', $pengumuman->video_url, $match)) {
                            $videoId = $match[1];
                        }
                    @endphp
                    @if($videoId)
                        <div class="ratio ratio-16x9">
                            <iframe src="https://www.youtube.com/embed/{{ $videoId }}" title="{{ $pengumuman->judul }}" allowfullscreen></iframe>
                        </div>
                    @else
                        <a href="{{ $pengumuman->video_url }}" target="_blank" class="btn btn-danger">
                            <i class="fab fa-youtube"></i> Tonton Video
                        </a>
                    @endif
                </div>
            @endif

            <div class="card-text">
                {!! nl2br(e($pengumuman->isi)) !!}
            </div>

            <div class="mt-4 d-flex gap-2">
                <a href="{{ route('guru.pengumuman.edit', $pengumuman->id) }}" class="btn btn-warning">
                    <i class="fas fa-edit me-1"></i> Edit
                </a>
                <form action="{{ route('guru.pengumuman.destroy', $pengumuman->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" onclick="return confirm('Yakin ingin menghapus berita ini?')">
                        <i class="fas fa-trash me-1"></i> Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
