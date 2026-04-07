@extends('layouts.backend')

@section('title', 'Edit Prestasi - SMPN KUTIME')

@section('content')
<div class="page-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Edit Prestasi</h4>
                </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <form action="{{ route('admin.prestasi.update', $produksi->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <div class="mb-3">
                                <label class="form-label">Judul Prestasi</label>
                                <input type="text" name="judul" class="form-control" value="{{ $produksi->judul }}" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Peringkat</label>
                                <select name="peringkat" class="form-select" required>
                                    <option value="Juara 1" {{ $produksi->peringkat == 'Juara 1' ? 'selected' : '' }}>Juara 1</option>
                                    <option value="Juara 2" {{ $produksi->peringkat == 'Juara 2' ? 'selected' : '' }}>Juara 2</option>
                                    <option value="Juara 3" {{ $produksi->peringkat == 'Juara 3' ? 'selected' : '' }}>Juara 3</option>
                                    <option value="Harapan 1" {{ $produksi->peringkat == 'Harapan 1' ? 'selected' : '' }}>Harapan 1</option>
                                    <option value="Harapan 2" {{ $produksi->peringkat == 'Harapan 2' ? 'selected' : '' }}>Harapan 2</option>
                                    <option value="Peserta" {{ $produksi->peringkat == 'Peserta' ? 'selected' : '' }}>Peserta</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Tingkat</label>
                                <select name="tingkat" class="form-select" required>
                                    <option value="Sekolah" {{ $produksi->tingkat == 'Sekolah' ? 'selected' : '' }}>Sekolah</option>
                                    <option value="Kabupaten" {{ $produksi->tingkat == 'Kabupaten' ? 'selected' : '' }}>Kabupaten</option>
                                    <option value="Provinsi" {{ $produksi->tingkat == 'Provinsi' ? 'selected' : '' }}>Provinsi</option>
                                    <option value="Nasional" {{ $produksi->tingkat == 'Nasional' ? 'selected' : '' }}>Nasional</option>
                                    <option value="Internasional" {{ $produksi->tingkat == 'Internasional' ? 'selected' : '' }}>Internasional</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Kategori</label>
                                <select name="kategori" class="form-select" required>
                                    <option value="Akademik" {{ $produksi->kategori == 'Akademik' ? 'selected' : '' }}>Akademik</option>
                                    <option value="Non-Akademik" {{ $produksi->kategori == 'Non-Akademik' ? 'selected' : '' }}>Non-Akademik</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Tahun</label>
                                <input type="number" name="tahun" class="form-control" value="{{ $produksi->tahun }}" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Deskripsi</label>
                                <textarea name="deskripsi" class="form-control" rows="4" required>{{ $produksi->deskripsi }}</textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Gambar</label>
                                @if($produksi->gambar)
                                    <div class="mb-2">
                                        <img src="{{ asset('storage/' . $produksi->gambar) }}" alt="{{ $produksi->judul }}" style="max-width: 200px;">
                                    </div>
                                @endif
                                <input type="file" name="gambar" class="form-control" accept="image/*">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Status</label>
                                <select name="status" class="form-select">
                                    <option value="aktif" {{ $produksi->status == 'aktif' ? 'selected' : '' }}>Aktif</option>
                                    <option value="nonaktif" {{ $produksi->status == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-primary">Update</button>
                            <a href="{{ route('admin.prestasi.index') }}" class="btn btn-secondary">Kembali</a>
                        </form>
                    </div>
            </div>
    </div>
@endsection
