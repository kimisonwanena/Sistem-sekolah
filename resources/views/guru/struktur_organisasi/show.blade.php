te_path>resources/views/guru/struktur_organisasi/show.blade.php</absolute_path>
<parameter name="content">
@extends('layouts.guru')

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
                    <a href="{{ route('guru.struktur_organisasi.index') }}" class="btn btn-secondary float-right">Kembali</a>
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
                                <label for="status">Status:</label>
                                <p>{{ $struktur->status ? 'Aktif' : 'Tidak Aktif' }}</p>
                            </div>
                            
                            <a href="{{ route('guru.struktur_organisasi.index') }}" class="btn btn-secondary">Kembali</a>
                        </div>
                </div>
        </div>
    </section>
</div>
@endsection
