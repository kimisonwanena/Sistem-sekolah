@extends('layouts.admin')

@section('title', 'Edit Materi')

@section('content')

<style>
    .custom-card {
        border-radius: 12px;
    }
</style>

<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="card shadow custom-card">

                {{-- Header --}}
                <div class="card-header bg-warning text-dark d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">
                        <i class="fas fa-edit me-2"></i>
                        Edit Materi Pembelajaran
                    </h4>

                    <a href="{{ route('admin.materi.index') }}" 
                       class="btn btn-sm btn-secondary">
                        ← Kembali
                    </a>
                </div>

                {{-- Body --}}
                <div class="card-body">

                    <form action="{{ route('admin.materi.update', $materi->id) }}" 
                          method="POST" 
                          enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        {{-- Mata Pelajaran --}}
                        <div class="mb-3">
                            <label for="mapel_id" class="form-label">Mata Pelajaran</label>
                            <select name="mapel_id" 
                                    id="mapel_id" 
                                    class="form-select @error('mapel_id') is-invalid @enderror"
                                    required>
                                <option value="">Pilih Mata Pelajaran</option>
                                @foreach($mapels as $mapel)
                                    <option value="{{ $mapel->id }}" 
                                        {{ old('mapel_id', $materi->mapel_id) == $mapel->id ? 'selected' : '' }}>
                                        {{ $mapel->nama }}
                                    </option>
                                @endforeach
                            </select>
                            @error('mapel_id')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        {{-- Judul --}}
                        <div class="mb-3">
                            <label for="judul" class="form-label">Judul Materi</label>
                            <input type="text" 
                                   name="judul" 
                                   id="judul" 
                                   class="form-control @error('judul') is-invalid @enderror"
                                   value="{{ old('judul', $materi->judul) }}"
                                   required>
                            @error('judul')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        {{-- Deskripsi --}}
                        <div class="mb-3">
                            <label for="deskripsi" class="form-label">Deskripsi</label>
                            <textarea name="deskripsi" 
                                      id="deskripsi" 
                                      rows="4" 
                                      class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $materi->deskripsi) }}</textarea>
                            @error('deskripsi')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        {{-- File --}}
                        <div class="mb-4">
                            <label for="file" class="form-label">
                                File Materi (PDF, DOC, DOCX)
                            </label>

                            @if($materi->file_path)
                                <div class="mb-2 p-2 border rounded bg-light">
                                    <i class="fas fa-file me-2 text-primary"></i>
                                    File saat ini:
                                    <a href="{{ route('admin.materi.download', $materi->id) }}" 
                                       class="fw-semibold">
                                        {{ $materi->file_name }}
                                    </a>
                                </div>
                            @endif

                            <input type="file" 
                                   name="file" 
                                   id="file" 
                                   class="form-control @error('file') is-invalid @enderror"
                                   accept=".pdf,.doc,.docx">

                            <small class="text-muted">
                                Kosongkan jika tidak ingin mengubah file
                            </small>

                            @error('file')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        {{-- Tombol --}}
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('admin.materi.index') }}" 
                               class="btn btn-secondary">
                                ← Batal
                            </a>

                            <button type="submit" 
                                    class="btn btn-warning text-dark">
                                <i class="fas fa-save me-1"></i>
                                Simpan Perubahan
                            </button>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

@endsection