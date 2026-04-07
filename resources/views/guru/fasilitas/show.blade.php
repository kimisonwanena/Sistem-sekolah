@extends('layouts.guru')

@section('title', 'Detail Fasilitas - SMPN KUTIME')

@section('content')
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Detail Fasilitas</h1>
                </div>
                <div class="col-sm-6">
                    <a href="{{ route('guru.fasilitas.index') }}" class="btn btn-secondary float-right">Kembali</a>
                </div>
        </div>

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="card card-primary">
                        <div class="card-header">
                            <h3 class="card-title">{{ $fasilitas->nama }}</h3>
                        </div>
                        <div class="card-body">
                            <div class="form-group">
                                <label for="nama">Nama Fasilitas:</label>
                                <p>{{ $fasilitas->nama }}</p>
                            </div>
                            
                            <div class="form-group">
                                <label for="deskripsi">Deskripsi:</label>
                                <p>{{ $fasilitas->deskripsi }}</p>
                            </div>
                            
                            <div class="form-group">
                                <label for="kategori">Kategori:</label>
                                <p>{{ $fasilitas->kategori }}</p>
                            </div>
                            
                            <div class="form-group">
                                <label for="status">Status:</label>
                                <p>{{ $fasilitas->status ? 'Aktif' : 'Tidak Aktif' }}</p>
                            </div>
                            
                            <a href="{{ route('guru.fasilitas.index') }}" class="btn btn-secondary">Kembali</a>
                        </div>
                </div>
        </div>
    </section>
</div>
@endsection
