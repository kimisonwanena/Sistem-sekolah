te_path>resources/views/admin/struktur_organisasi/edit.blade.php</absolute_path>
<parameter name="content">
@extends('layouts.admin')

@section('title', 'Edit Struktur Organisasi - SMPN KUTIME')

@section('content')
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Edit Struktur Organisasi</h1>
                </div>
        </div>

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="card card-primary">
                        <div class="card-header">
                            <h3 class="card-title">Edit Personil</h3>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('admin.struktur_organisasi.update', $struktur->id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                
                                <div class="form-group">
                                    <label for="nama">Nama Lengkap</label>
                                    <input type="text" class="form-control @error('nama') is-invalid @enderror" id="nama" name="nama" value="{{ old('nama', $struktur->nama) }}" required>
                                    @error('nama')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="form-group">
                                    <label for="jabatan">Jabatan</label>
                                    <input type="text" class="form-control @error('jabatan') is-invalid @enderror" id="jabatan" name="jabatan" value="{{ old('jabatan', $struktur->jabatan) }}" required>
                                    @error('jabatan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="form-group">
                                    <label for="nip">NIP</label>
                                    <input type="text" class="form-control @error('nip') is-invalid @enderror" id="nip" name="nip" value="{{ old('nip', $struktur->nip) }}">
                                    @error('nip')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="form-group">
                                    <label for="kategori">Kategori</label>
                                    <select class="form-control @error('kategori') is-invalid @enderror" id="kategori" name="kategori">
                                        <option value="kepala_sekolah" {{ old('kategori', $struktur->kategori) == 'kepala_sekolah' ? 'selected' : '' }}>Kepala Sekolah</option>
                                        <option value="wakasek" {{ old('kategori', $struktur->kategori) == 'wakasek' ? 'selected' : '' }}>Wakasek</option>
                                        <option value="guru" {{ old('kategori', $struktur->kategori) == 'guru' ? 'selected' : '' }}>Guru</option>
                                        <option value="tu" {{ old('kategori', $struktur->kategori) == 'tu' ? 'selected' : '' }}>Tata Usaha</option>
                                        <option value="lainnya" {{ old('kategori', $struktur->kategori) == 'lainnya' ? 'selected' : '' }}>Lainnya</option>
                                    </select>
                                    @error('kategori')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="form-group">
                                    <label for="urutan">Urutan</label>
                                    <input type="number" class="form-control @error('urutan') is-invalid @enderror" id="urutan" name="urutan" value="{{ old('urutan', $struktur->urutan) }}">
                                    @error('urutan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="form-group">
                                    <label for="status">Status</label>
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" id="status" name="status" value="1" {{ old('status', $struktur->status) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="status">Aktif</label>
                                    </div>
                                
                                <div class="form-group">
                                    <button type="submit" class="btn btn-primary">Update</button>
                                    <a href="{{ route('admin.struktur_organisasi.index') }}" class="btn btn-secondary">Batal</a>
                                </div>
                            </form>
                        </div>
                </div>
        </div>
    </section>
</div>
@endsection
