@extends('layouts.guru')

@section('title', 'Edit Materi')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h3>Edit Materi Pembelajaran</h3>
                <a href="{{ route('guru.materi.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
            <div class="card-body">
                <form action="{{ route('guru.materi.update', $materi->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="mapel_id" class="form-label">Mata Pelajaran</label>
                        <select name="mapel_id" id="mapel_id" class="form-control" required>
                            <option value="">Pilih Mata Pelajaran</option>
                            @foreach($mapels as $mapel)
                                <option value="{{ $mapel->id }}" {{ $materi->mapel_id == $mapel->id ? 'selected' : '' }}>
                                    {{ $mapel->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="judul" class="form-label">Judul Materi</label>
                        <input type="text" name="judul" id="judul" class="form-control" value="{{ $materi->judul }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="deskripsi" class="form-label">Deskripsi</label>
                        <textarea name="deskripsi" id="deskripsi" class="form-control" rows="3">{{ $materi->deskripsi }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label for="file" class="form-label">File Materi (PDF, DOC, DOCX)</label>
                        @if($materi->file_path)
                            <p>File saat ini: <a href="{{ route('guru.materi.download', $materi->id) }}">{{ $materi->file_name }}</a></p>
                        @endif
                        <input type="file" name="file" id="file" class="form-control" accept=".pdf,.doc,.docx">
                        <small class="text-muted">Kosongkan jika tidak ingin mengubah file</small>
                    </div>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
