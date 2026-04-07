@extends('layouts.admin')

@section('title', 'Edit OSIS - SMPN KUTIME')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Edit Data OSIS</h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.osis.update', $osis->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="nama">Nama Lengkap</label>
                                    <input type="text" name="nama" id="nama" class="form-control" value="{{ $osis->nama }}" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="jabatan">Jabatan</label>
                                    <select name="jabatan" id="jabatan" class="form-control" required>
                                        <option value="Ketua OSIS" {{ $osis->jabatan == 'Ketua OSIS' ? 'selected' : '' }}>Ketua OSIS</option>
                                        <option value="Wakil Ketua OSIS" {{ $osis->jabatan == 'Wakil Ketua OSIS' ? 'selected' : '' }}>Wakil Ketua OSIS</option>
                                        <option value="Sekretaris" {{ $osis->jabatan == 'Sekretaris' ? 'selected' : '' }}>Sekretaris</option>
                                        <option value="Bendahara" {{ $osis->jabatan == 'Bendahara' ? 'selected' : '' }}>Bendahara</option>
                                        <option value="Seksi" {{ $osis->jabatan == 'Seksi' ? 'selected' : '' }}>Seksi</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="kategori">Kategori</label>
                                    <select name="kategori" id="kategori" class="form-control" required>
                                        <option value="pengurus" {{ $osis->kategori == 'pengurus' ? 'selected' : '' }}>Pengurus Inti</option>
                                        <option value="seksi" {{ $osis->kategori == 'seksi' ? 'selected' : '' }}>Seksi</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="nama_jabatan">Nama Jabatan (Jika Seksi)</label>
                                    <input type="text" name="nama_jabatan" id="nama_jabatan" class="form-control" value="{{ $osis->nama_jabatan }}">
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="kelas">Kelas</label>
                                    <input type="text" name="kelas" id="kelas" class="form-control" value="{{ $osis->kelas }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="periode">Periode</label>
                                    <input type="number" name="periode" id="periode" class="form-control" value="{{ $osis->periode }}" required>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="status">Status</label>
                                    <select name="status" id="status" class="form-control" required>
                                        <option value="aktif" {{ $osis->status == 'aktif' ? 'selected' : '' }}>Aktif</option>
                                        <option value="nonaktif" {{ $osis->status == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="foto">Foto</label>
                                    @if($osis->foto)
                                        <div class="mb-2">
                                            <img src="{{ asset('storage/' . $osis->foto) }}" alt="{{ $osis->nama }}" width="100">
                                        </div>
                                    @endif
                                    <input type="file" name="foto" id="foto" class="form-control" accept="image/*">
                                    <small class="text-muted">Format: jpeg, png, jpg, gif. Max: 2MB</small>
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="deskripsi">Deskripsi</label>
                            <textarea name="deskripsi" id="deskripsi" class="form-control" rows="3">{{ $osis->deskripsi }}</textarea>
                        </div>
                        
                        <div class="form-group">
                            <label for="urutan">Urutan</label>
                            <input type="number" name="urutan" id="urutan" class="form-control" value="{{ $osis->urutan }}">
                        </div>
                        
                        <div class="form-group">
                            <button type="submit" class="btn btn-primary">Update</button>
                            <a href="{{ route('admin.osis.index') }}" class="btn btn-secondary">Kembali</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
