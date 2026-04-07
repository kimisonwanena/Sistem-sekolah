te_path>resources/views/admin/struktur_organisasi/show.blade.php</absolute_path>
<parameter name="content">
@extends('layouts.admin')

@section('title', 'Detail Struktur Organisasi - SMPN KUTIME')

@section('content')
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Detail Struktur Organisasi</h1>
                </div>
                <div class="col-sm-6">
                    <a href="{{ route('admin.struktur_organisasi.index') }}" class="btn btn-secondary float-right">Kembali</a>
                </div>
        </div>

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="card card-primary">
                        <div class="card-header">
                            <h3 class="card-title">{{ $struktur->nama }}</h3>
                        </div>
                        <div class="card-body">
                            <div class="form-group">
                                <label for="nama">Nama:</label>
                                <p>{{ $struktur->nama }}</p>
                            </div>
                            
                            <div class="form-group">
                                <label for="jabatan">Jabatan:</label>
                                <p>{{ $struktur->jabatan }}</p>
                            </div>
                            
                            <div class="form-group">
                                <label for="nip">NIP:</label>
                                <p>{{ $struktur->nip ?? '-' }}</p>
                            </div>
                            
                            <div class="form-group">
                                <label for="kategori">Kategori:</label>
                                <p>{{ $struktur->kategori }}</p>
                            </div>
                            
                            <div class="form-group">
                                <label for="urutan">Urutan:</label>
                                <p>{{ $struktur->urutan }}</p>
                            </div>
                            
                            <div class="form-group">
                                <label for="status">Status:</label>
                                <p>{{ $struktur->status ? 'Aktif' : 'Tidak Aktif' }}</p>
                            </div>
                            
                            <a href="{{ route('admin.struktur_organisasi.edit', $struktur->id) }}" class="btn btn-primary">Edit</a>
                            <a href="{{ route('admin.struktur_organisasi.index') }}" class="btn btn-secondary">Kembali</a>
                        </div>
                </div>
        </div>
    </section>
</div>
@endsection
