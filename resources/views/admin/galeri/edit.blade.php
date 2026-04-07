@extends('layouts.admin')

@section('title', 'Edit Galeri')

@section('content')
<div class="container mt-4">
    <div class="card shadow-sm">
        <div class="card-header bg-white">
            <h4 class="mb-0">
                <i class="fas fa-images me-2 text-primary"></i>
                Edit Galeri
            </h4>
        </div>

        <div class="card-body">
            <form action="{{ route('admin.galeri.update', $galeri->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="judul" class="form-label">Judul <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('judul') is-invalid @enderror" 
                           id="judul" name="judul" value="{{ old('judul', $galeri->judul) }}" required>
                    @error('judul')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="tipe" class="form-label">Tipe <span class="text-danger">*</span></label>
                    <select class="form-select @error('tipe') is-invalid @enderror" 
                            id="tipe" name="tipe" required>
                        <option value="foto" {{ $galeri->tipe === 'foto' ? 'selected' : '' }}>Foto</option>
                        <option value="video" {{ $galeri->tipe === 'video' ? 'selected' : '' }}>Video</option>
                    </select>
                    @error('tipe')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3" id="file-input" style="{{ $galeri->tipe === 'foto' ? 'display: block;' : 'display: none;' }}">
                    <label for="file" class="form-label">File Foto</label>
                    @if($galeri->tipe === 'foto' && $galeri->file_path)
                        <div class="mb-2">
                            <img src="{{ asset('storage/' . $galeri->file_path) }}" 
                                 alt="{{ $galeri->judul }}" 
                                 class="img-thumbnail"
                                 style="max-height: 150px;">
                            <small class="d-block text-muted">File saat ini</small>
                        </div>
                    @endif
                    <input type="file" class="form-control @error('file') is-invalid @enderror" 
                           id="file" name="file" accept="image/*">
                    <small class="text-muted">Max: 5MB. Format: JPEG, PNG, JPG, GIF, WEBP. Kosongkan jika tidak ingin mengubah.</small>
                    @error('file')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3" id="video-input" style="{{ $galeri->tipe === 'video' ? 'display: block;' : 'display: none;' }}">
                    <label for="video_url" class="form-label">URL Video <span class="text-danger">*</span></label>
                    <input type="url" class="form-control @error('video_url') is-invalid @enderror" 
                           id="video_url" name="video_url" value="{{ old('video_url', $galeri->video_url) }}" 
                           placeholder="https://www.youtube.com/watch?v=...">
                    <small class="text-muted">Masukkan URL video (YouTube, Vimeo, dll)</small>
                    @error('video_url')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="deskripsi" class="form-label">Deskripsi</label>
                    <textarea class="form-control @error('deskripsi') is-invalid @enderror" 
                              id="deskripsi" name="deskripsi" rows="3">{{ old('deskripsi', $galeri->deskripsi) }}</textarea>
                    @error('deskripsi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('admin.galeri.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-1"></i> Kembali
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.getElementById('tipe').addEventListener('change', function() {
        const fileInput = document.getElementById('file-input');
        const videoInput = document.getElementById('video-input');
        
        if (this.value === 'foto') {
            fileInput.style.display = 'block';
            videoInput.style.display = 'none';
            document.getElementById('video_url').removeAttribute('required');
        } else if (this.value === 'video') {
            fileInput.style.display = 'none';
            videoInput.style.display = 'block';
            document.getElementById('video_url').setAttribute('required', 'required');
        }
    });
</script>
@endsection
