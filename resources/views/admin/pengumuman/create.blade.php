@extends('layouts.admin')

@section('title', 'Tambah Pengumuman')

@section('content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Tambah Pengumuman</h4>
                </div>

                <div class="card-body">
                    
                    <form action="{{ route('admin.pengumuman.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        {{-- Judul --}}
                        <div class="mb-3">
                            <label for="judul" class="form-label">Judul</label>
                            <input type="text" 
                                   name="judul" 
                                   id="judul" 
                                   class="form-control @error('judul') is-invalid @enderror"
                                   value="{{ old('judul') }}"
                                   required>
                            @error('judul')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        {{-- Isi --}}
                        <div class="mb-3">
                            <label for="isi" class="form-label">Isi Pengumuman</label>
                            <textarea name="isi" 
                                      id="isi" 
                                      rows="5" 
                                      class="form-control @error('isi') is-invalid @enderror"
                                      required>{{ old('isi') }}</textarea>
                            @error('isi')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        {{-- Kategori --}}
                        <div class="mb-3">
                            <label for="kategori" class="form-label">Kategori</label>
                            <select name="kategori" 
                                    id="kategori" 
                                    class="form-select @error('kategori') is-invalid @enderror"
                                    required>
                                <option value="">-- Pilih Kategori --</option>
                                <option value="berita" {{ old('kategori') === 'berita' ? 'selected' : '' }}>Berita</option>
                                <option value="pengumuman" {{ old('kategori') === 'pengumuman' ? 'selected' : '' }}>Pengumuman</option>
                                <option value="sekolah" {{ old('kategori') === 'sekolah' ? 'selected' : '' }}>Sekolah</option>
                                <option value="pendidikan" {{ old('kategori') === 'pendidikan' ? 'selected' : '' }}>Pendidikan</option>
                                <option value="acara" {{ old('kategori') === 'acara' ? 'selected' : '' }}>Acara</option>
                            </select>
                            @error('kategori')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        {{-- Hari --}}
                        <div class="mb-3">
                            <label for="hari" class="form-label">Hari</label>
                            <select name="hari" 
                                    id="hari" 
                                    class="form-select @error('hari') is-invalid @enderror">
                                <option value="">-- Pilih Hari (Opsional) --</option>
                                <option value="Senin" {{ old('hari') === 'Senin' ? 'selected' : '' }}>Senin</option>
                                <option value="Selasa" {{ old('hari') === 'Selasa' ? 'selected' : '' }}>Selasa</option>
                                <option value="Rabu" {{ old('hari') === 'Rabu' ? 'selected' : '' }}>Rabu</option>
                                <option value="Kamis" {{ old('hari') === 'Kamis' ? 'selected' : '' }}>Kamis</option>
                                <option value="Jumat" {{ old('hari') === 'Jumat' ? 'selected' : '' }}>Jumat</option>
                                <option value="Sabtu" {{ old('hari') === 'Sabtu' ? 'selected' : '' }}>Sabtu</option>
                                <option value="Minggu" {{ old('hari') === 'Minggu' ? 'selected' : '' }}>Minggu</option>
                            </select>
                            @error('hari')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        {{-- Jam --}}
                        <div class="mb-3">
                            <label for="jam" class="form-label">Jam</label>
                            <input type="time" 
                                   name="jam" 
                                   id="jam" 
                                   class="form-control @error('jam') is-invalid @enderror"
                                   value="{{ old('jam') }}">
                            @error('jam')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                            <small class="text-muted">Contoh: 08:00, 10:30, 14:00</small>
                        </div>

                        {{-- Tanggal Posting --}}
                        <div class="mb-4">
                            <label for="tgl_post" class="form-label">Tanggal Posting</label>
                            <input type="date" 
                                   name="tgl_post" 
                                   id="tgl_post" 
                                   class="form-control @error('tgl_post') is-invalid @enderror"
                                   value="{{ old('tgl_post') }}"
                                   required>
                            @error('tgl_post')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        {{-- File Gambar --}}
                        <div class="mb-3">
                            <label for="file_path" class="form-label">Gambar</label>
                            <input type="file" 
                                   name="file_path" 
                                   id="file_path" 
                                   class="form-control @error('file_path') is-invalid @enderror"
                                   accept="image/*">
                            @error('file_path')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                            <small class="text-muted">Format: JPG, PNG, JPEG (Maks 2MB)</small>
                        </div>

                        {{-- Status --}}
                        <div class="mb-4">
                            <label for="status" class="form-label">Status</label>
                            <select name="status" 
                                    id="status" 
                                    class="form-select @error('status') is-invalid @enderror"
                                    required>
                                <option value="published" {{ old('status') === 'published' ? 'selected' : '' }}>Published</option>
                                <option value="draft" {{ old('status') === 'draft' ? 'selected' : '' }}>Draft</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        {{-- Tombol --}}
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('admin.pengumuman.index') }}" 
                               class="btn btn-secondary">
                                ← Kembali
                            </a>

                            <button type="submit" class="btn btn-primary">
                                💾 Simpan Pengumuman
                            </button>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>
</div>
@endsection
