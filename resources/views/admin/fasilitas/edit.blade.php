@extends('layouts.admin')

@section('title', 'Edit Fasilitas - SMPN KUTIME')

@section('content')
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Edit Fasilitas</h1>
                </div>
            </div>
        </div>
    </div>

<section class="content">
<div class="container-fluid">
<div class="row">
<div class="col-md-12">

<div class="card card-primary">

<div class="card-header">
<h3 class="card-title">Edit Fasilitas</h3>
</div>

<div class="card-body">

<form action="{{ route('admin.fasilitas.update', $fasilitas->id) }}" method="POST" enctype="multipart/form-data">
@csrf
@method('PUT')

<div class="form-group">
<label for="nama">Nama Fasilitas</label>
<input type="text" class="form-control @error('nama') is-invalid @enderror"
id="nama" name="nama" value="{{ old('nama', $fasilitas->nama) }}" required>
@error('nama')
<div class="invalid-feedback">{{ $message }}</div>
@enderror
</div>

<div class="form-group">
<label for="deskripsi">Deskripsi</label>
<textarea class="form-control @error('deskripsi') is-invalid @enderror"
id="deskripsi" name="deskripsi" rows="4">{{ old('deskripsi', $fasilitas->deskripsi) }}</textarea>
@error('deskripsi')
<div class="invalid-feedback">{{ $message }}</div>
@enderror
</div>

<div class="form-group">
<label for="kategori">Kategori</label>
<select class="form-control @error('kategori') is-invalid @enderror"
id="kategori" name="kategori">
<option value="akademik" {{ old('kategori',$fasilitas->kategori)=='akademik' ? 'selected' : '' }}>Akademik</option>
<option value="olahraga" {{ old('kategori',$fasilitas->kategori)=='olahraga' ? 'selected' : '' }}>Olahraga</option>
<option value="seni" {{ old('kategori',$fasilitas->kategori)=='seni' ? 'selected' : '' }}>Seni</option>
<option value="lainnya" {{ old('kategori',$fasilitas->kategori)=='lainnya' ? 'selected' : '' }}>Lainnya</option>
</select>
@error('kategori')
<div class="invalid-feedback">{{ $message }}</div>
@enderror
</div>

<!-- Field urutan yang hilang -->
<div class="form-group">
<label for="urutan">Urutan</label>
<input type="number" class="form-control @error('urutan') is-invalid @enderror"
id="urutan" name="urutan" value="{{ old('urutan', $fasilitas->urutan) }}" min="0" required>
@error('urutan')
<div class="invalid-feedback">{{ $message }}</div>
@enderror>
</div>

<!-- Field icon yang hilang -->
<div class="form-group">
<label for="icon">Icon (opsional, e.g. fas fa-building)</label>
<input type="text" class="form-control @error('icon') is-invalid @enderror"
id="icon" name="icon" value="{{ old('icon', $fasilitas->icon) }}">
@error('icon')
<div class="invalid-feedback">{{ $message }}</div>
@enderror>
</div>

<!-- FOTO -->
<div class="form-group">
<label>Foto Fasilitas</label>
<input type="file" name="foto" class="form-control">

@if($fasilitas->gambar)
<br>
                        <img src="{{ asset('storage/' . $fasilitas->gambar) }}" width="120">
@endif>
</div>

<div class="form-group">
<label for="status">Status</label>
<div class="form-check">
<input type="checkbox" class="form-check-input"
id="status" name="status" value="1"
{{ old('status', $fasilitas->status) ? 'checked' : '' }}>
<label class="form-check-label" for="status">Aktif</label>
</div>
</div>

<div class="form-group">
<button type="submit" class="btn btn-primary">Update</button>
<a href="{{ route('admin.fasilitas.index') }}" class="btn btn-secondary">Batal</a>
</div>

</form>

</div>
</div>
</div>
</div>
</div>
</section>
</div>
@endsection
