@extends('layouts.guru')

@section('title', 'Tambah Layanan')

@section('content')
<div class="container mt-4">
    <div class="card shadow-sm">
        <div class="card-header bg-white">
            <h4 class="mb-0">
                <i class="fas fa-plus-circle me-2 text-primary"></i>
                Tambah Layanan
            </h4>
        </div>

        <div class="card-body">
            <form action="{{ route('guru.layanan.store') }}" method="POST">
                @csrf

                <div class="mb-4">
                    <label for="nama_layanan" class="form-label fw-bold">Nama Layanan <span class="text-danger">*</span></label>
                    <input type="text" 
                           class="form-control form-control-lg @error('nama_layanan') is-invalid @enderror" 
                           id="nama_layanan" 
                           name="nama_layanan" 
                           value="{{ old('nama_layanan') }}" 
                           required>
                    @error('nama_layanan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="kategori" class="form-label fw-bold">Kategori <span class="text-danger">*</span></label>
                    <select class="form-select form-control-lg @error('kategori') is-invalid @enderror" 
                            id="kategori" 
                            name="kategori" 
                            required>
                        <option value="">Pilih Kategori</option>
                        <option value="digital" {{ old('kategori') === 'digital' ? 'selected' : '' }}>Layanan Digital</option>
                        <option value="siswa" {{ old('kategori') === 'siswa' ? 'selected' : '' }}>Layanan Siswa</option>
                        <option value="ekstrakurikuler" {{ old('kategori') === 'ekstrakurikuler' ? 'selected' : '' }}>Ekstrakurikuler</option>
                    </select>
                    @error('kategori')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="deskripsi" class="form-label fw-bold">Deskripsi</label>
                    <textarea class="form-control form-control-lg @error('deskripsi') is-invalid @enderror" 
                              id="deskripsi" 
                              name="deskripsi" 
                              rows="6">{{ old('deskripsi') }}</textarea>
                    @error('deskripsi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-4">
                            <label for="icon" class="form-label fw-bold">Icon (FontAwesome)</label>
                            <input type="text" 
                                   class="form-control form-control-lg @error('icon') is-invalid @enderror" 
                                   id="icon" 
                                   name="icon" 
                                   value="{{ old('icon') }}" 
                                   placeholder="fa fa-laptop">
                            <small class="text-muted">Contoh: fa fa-laptop, fa fa-graduation-cap</small>
                            @error('icon')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="mb-4">
                            <label for="link" class="form-label fw-bold">Link Layanan</label>
                            <input type="url" 
                                   class="form-control form-control-lg @error('link') is-invalid @enderror" 
                                   id="link" 
                                   name="link" 
                                   value="{{ old('link') }}" 
                                   placeholder="https://contoh.com">
                            @error('link')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="mb-4">
                    <div class="form-check">
                        <input class="form-check-input" 
                               type="checkbox" 
                               id="status" 
                               name="status" 
                               value="1" 
                               {{ old('status') ? 'checked' : '' }}>
                        <label class="form-check-label fw-bold" for="status">
                            Aktif
                        </label>
                    </div>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('guru.layanan.index') }}" class="btn btn-secondary btn-lg">
                        <i class="fas fa-arrow-left me-1"></i> Kembali
                    </a>
                    <button type="submit" class="btn btn-primary btn-lg">
                        <i class="fas fa-save me-1"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
