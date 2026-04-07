@extends('layouts.admin')

@section('title', 'Detail Galeri')

@section('content')
<div class="container mt-4">
    <div class="card shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0">
                <i class="fas fa-images me-2 text-primary"></i>
                Detail Galeri
            </h4>
            <a href="{{ route('admin.galeri.index') }}" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left me-1"></i> Kembali
            </a>
        </div>

        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    @if($galeri->tipe === 'foto' && $galeri->file_path)
                        <img src="{{ asset('storage/' . $galeri->file_path) }}" 
                             alt="{{ $galeri->judul }}" 
                             class="img-fluid rounded"
                             style="max-height: 400px; width: 100%; object-fit: cover;">
                    @elseif($galeri->tipe === 'video' && $galeri->video_url)
                        <div class="ratio ratio-16x9">
                            <iframe src="{{ $galeri->video_url }}" 
                                    title="{{ $galeri->judul }}" 
                                    allowfullscreen></iframe>
                        </div>
                    @else
                        <div class="bg-light d-flex align-items-center justify-content-center" 
                             style="height: 200px;">
                            <span class="text-muted">Tidak ada file</span>
                        </div>
                    @endif
                </div>
                <div class="col-md-6">
                    <table class="table table-borderless">
                        <tr>
                            <th width="30%">Judul</th>
                            <td>: <strong>{{ $galeri->judul }}</strong></td>
                        </tr>
                        <tr>
                            <th>Tipe</th>
                            <td>: 
                                @if($galeri->tipe === 'foto')
                                    <span class="badge bg-success">
                                        <i class="fas fa-image me-1"></i> Foto
                                    </span>
                                @else
                                    <span class="badge bg-danger">
                                        <i class="fas fa-video me-1"></i> Video
                                    </span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Deskripsi</th>
                            <td>: {{ $galeri->deskripsi ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Tanggal Upload</th>
                            <td>: {{ $galeri->created_at->format('d F Y') }}</td>
                        </tr>
                        <tr>
                            <th>Diupload Oleh</th>
                            <td>: {{ $galeri->user->name ?? '-' }}</td>
                        </tr>
                    </table>

                    <div class="mt-3">
                        <a href="{{ route('admin.galeri.edit', $galeri->id) }}" 
                           class="btn btn-warning">
                            <i class="fas fa-edit me-1"></i> Edit
                        </a>
                        <form action="{{ route('admin.galeri.destroy', $galeri->id) }}" 
                              method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                    class="btn btn-danger"
                                    onclick="return confirm('Yakin ingin menghapus galeri ini?')">
                                <i class="fas fa-trash me-1"></i> Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
