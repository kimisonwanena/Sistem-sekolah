@extends('layouts.guru')

@section('title', 'Tambah Berita')

@section('content')
<div class="container mt-4">
    <div class="card shadow-sm">
        <div class="card-header bg-white">
            <h4 class="mb-0">
                <i class="fas fa-plus-circle me-2 text-primary"></i>
                Tambah Berita
            </h4>
        </div>

        <div class="card-body">
            <form action="{{ route('guru.pengumuman.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label for="judul" class="form-label">Judul Berita <span class="text-danger">*</span></label>
                    <input type="text" 
                           class="form-control @error('judul') is-invalid @enderror" 
                           id="judul" 
                           name="judul" 
                           value="{{ old('judul') }}" 
                           required>
                    @error('judul')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="isi" class="form-label">Isi Berita <span class="text-danger">*</span></label>
                    <textarea class="form-control @error('isi') is-invalid @enderror" 
                              id="isi" 
                              name="isi" 
                              rows="8" 
                              required>{{ old('isi') }}</textarea>
                    @error('isi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="tgl_post" class="form-label">Tanggal Posting <span class="text-danger">*</span></label>
                            <input type="date" 
                                   class="form-control @error('tgl_post') is-invalid @enderror" 
                                   id="tgl_post" 
                                   name="tgl_post" 
                                   value="{{ old('tgl_post', date('Y-m-d')) }}" 
                                   required>
                            @error('tgl_post')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                            <select class="form-select @error('status') is-invalid @enderror" 
                                    id="status" 
                                    name="status" 
                                    required>
                                <option value="">Pilih Status</option>
                                <option value="published" {{ old('status') === 'published' ? 'selected' : '' }}>Published</option>
                                <option value="draft" {{ old('status') === 'draft' ? 'selected' : '' }}>Draft</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="tipe_file" class="form-label">Tipe File</label>
                    <select class="form-select" id="tipe_file" name="tipe_file">
                        <option value="">Tidak Ada File</option>
                        <option value="foto" {{ old('tipe_file') === 'foto' ? 'selected' : '' }}>Foto</option>
                        <option value="video" {{ old('tipe_file') === 'video' ? 'selected' : '' }}>Video</option>
                    </select>
                    <small class="text-muted">Opsional: Tambahkan foto atau video untuk berita</small>
                </div>

                <div id="foto-input" class="mb-3" style="display: none;">
                    <label for="file" class="form-label">Upload Foto</label>
                    <input type="file" 
                           class="form-control @error('file') is-invalid @enderror" 
                           id="file" 
                           name="file" 
                           accept="image/*">
                    <small class="text-muted">Format: JPEG, PNG, JPG, GIF, WEBP (Max 5MB)</small>
                    @error('file')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div id="video-input" class="mb-3" style="display: none;">
                    <label for="video_url" class="form-label">URL Video (YouTube)</label>
                    <input type="url" 
                           class="form-control @error('video_url') is-invalid @enderror" 
                           id="video_url" 
                           name="video_url" 
                           value="{{ old('video_url') }}" 
                           placeholder="https://www.youtube.com/watch?v=...">
                    <small class="text-muted">Masukkan URL video YouTube</small>
                    @error('video_url')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('guru.pengumuman.index') }}" class="btn btn-secondary">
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

@push('scripts')
<script>
    document.getElementById('tipe_file').addEventListener('change', function() {
        var fotoInput = document.getElementById('foto-input');
        var videoInput = document.getElementById('video-input');
        
        if (this.value === 'foto') {
            fotoInput.style.display = 'block';
            videoInput.style.display = 'none';
        } else if (this.value === 'video') {
            fotoInput.style.display = 'none';
            videoInput.style.display = 'block';
        } else {
            fotoInput.style.display = 'none';
            videoInput.style.display = 'none';
        }
    });
</script>
@endpush
