@extends('layouts.admin')

@section('title', 'Edit MPK - SMPN KUTIME')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Edit Data MPK</h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.mpk.update', $mpk->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="nama">Nama Lengkap</label>
                                    <input type="text" name="nama" id="nama" class="form-control" value="{{ $mpk->nama }}" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="jabatan">Jabatan</label>
                                    <select name="jabatan" id="jabatan" class="form-control" required>
                                        <option value="Ketua MPK" {{ $mpk->jabatan == 'Ketua MPK' ? 'selected' : '' }}>Ketua MPK</option>
                                        <option value="Wakil Ketua MPK" {{ $mpk->jabatan == 'Wakil Ketua MPK' ? 'selected' : '' }}>Wakil Ketua MPK</option>
                                        <option value="Sekretaris" {{ $mpk->jabatan == 'Sekretaris' ? 'selected' : '' }}>Sekretaris</option>
                                        <option value="Bendahara" {{ $mpk->jabatan == 'Bendahara' ? 'selected' : '' }}>Bendahara</option>
                                        <option value="Anggota" {{ $mpk->jabatan == 'Anggota' ? 'selected' : '' }}>Anggota</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="kelas">Kelas</label>
                                    <input type="text" name="kelas" id="kelas" class="form-control" value="{{ $mpk->kelas }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="periode">Periode</label>
                                    <input type="number" name="periode" id="periode" class="form-control" value="{{ $mpk->periode }}" required>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="status">Status</label>
                                    <select name="status" id="status" class="form-control" required>
                                        <option value="aktif" {{ $mpk->status == 'aktif' ? 'selected' : '' }}>Aktif</option>
                                        <option value="nonaktif" {{ $mpk->status == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="foto">Foto</label>
                                    @if($mpk->foto)
                                        <div class="mb-2">
                                            <img src="{{ asset('storage/' . $mpk->foto) }}" alt="{{ $mpk->nama }}" width="100">
                                        </div>
                                    @endif
                                    <input type="file" name="foto" id="foto" class="form-control" accept="image/*">
                                    <small class="text-muted">Format: jpeg, png, jpg, gif. Max: 2MB</small>
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="deskripsi">Deskripsi</label>
                            <textarea name="deskripsi" id="deskripsi" class="form-control" rows="3">{{ $mpk->deskripsi }}</textarea>
                        </div>
                        
                        <div class="form-group">
                            <label for="urutan">Urutan</label>
                            <input type="number" name="urutan" id="urutan" class="form-control" value="{{ $mpk->urutan }}">
                        </div>
                        
                        <div class="form-group">
                            <button type="submit" class="btn btn-primary">Update</button>
                            <a href="{{ route('admin.mpk.index') }}" class="btn btn-secondary">Kembali</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
