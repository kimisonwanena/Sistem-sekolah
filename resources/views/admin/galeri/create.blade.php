@extends('layouts.admin')

@section('title', 'Tambah Galeri')

@section('content')
<div class="container mt-4">
    <div class="card shadow-sm">
        <div class="card-header bg-white">
            <h4 class="mb-0">
                <i class="fas fa-images me-2 text-primary"></i>
                Tambah Galeri
            </h4>
        </div>

        <div class="card-body">
            {{-- Tampilkan error jika ada --}}
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Tampilkan pesan session --}}
            @if(session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            {{-- Form Sederhana Tanpa JavaScript --}}
            <form action="/admin/galeri" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label for="judul" class="form-label">Judul <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="judul" name="judul" value="{{ old('judul') }}" required>
                </div>

                <div class="mb-3">
                    <label for="tipe" class="form-label">Tipe <span class="text-danger">*</span></label>
                    <select class="form-select" id="tipe" name="tipe" required>
                        <option value="">Pilih Tipe</option>
                        <option value="foto">Foto</option>
                        <option value="video">Video</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="file" class="form-label">File Foto</label>
                    <input type="file" class="form-control" id="file" name="file" accept="image/*">
                    <small class="text-muted">Max: 5MB. Format: JPEG, PNG, JPG, GIF, WEBP</small>
                </div>

                <div class="mb-3">
                    <label for="video_url" class="form-label">URL Video</label>
                    <input type="url" class="form-control" id="video_url" name="video_url" value="{{ old('video_url') }}" placeholder="https://www.youtube.com/watch?v=...">
                    <small class="text-muted">Masukkan URL video (YouTube, Vimeo, dll)</small>
                </div>

                <div class="mb-3">
                    <label for="deskripsi" class="form-label">Deskripsi</label>
                    <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3">{{ old('deskripsi') }}</textarea>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('admin.galeri.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-1"></i> Kembali
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
