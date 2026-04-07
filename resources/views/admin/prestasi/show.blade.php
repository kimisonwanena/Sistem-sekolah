@extends('layouts.backend')

@section('title', 'Detail Prestasi - SMPN KUTIME')

@section('content')
<div class="page-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Detail Prestasi</h4>
                </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        @if($produksi->gambar)
                            <img src="{{ asset('storage/' . $produksi->gambar) }}" alt="{{ $produksi->judul }}" class="img-fluid rounded">
                        @else
                            <div class="bg-secondary rounded d-flex align-items-center justify-content-center" style="height: 200px;">
                                <i class="fas fa-trophy text-white" style="font-size: 3rem;"></i>
                            </div>
                        @endif
                    </div>
            </div>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">{{ $produksi->judul }}</h5>
                        <table class="table table-borderless">
                            <tr>
                                <td><strong>Peringkat</strong></td>
                                <td>: {{ $produksi->peringkat }}</td>
                            </tr>
                            <tr>
                                <td><strong>Tingkat</strong></td>
                                <td>: {{ $produksi->tingkat }}</td>
                            </tr>
                            <tr>
                                <td><strong>Kategori</strong></td>
                                <td>: {{ $produksi->kategori }}</td>
                            </tr>
                            <tr>
                                <td><strong>Tahun</strong></td>
                                <td>: {{ $produksi->tahun }}</td>
                            </tr>
                            <tr>
                                <td><strong>Status</strong></td>
                                <td>: 
                                    @if($produksi->status == 'aktif')
                                        <span class="badge bg-success">Aktif</span>
                                    @else
                                        <span class="badge bg-secondary">Nonaktif</span>
                                    @endif
                                </td>
                            </tr>
                        </table>
                        <h6>Deskripsi:</h6>
                        <p>{{ $produksi->deskripsi }}</p>
                        <a href="{{ route('admin.prestasi.edit', $produksi->id) }}" class="btn btn-warning">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <a href="{{ route('admin.prestasi.index') }}" class="btn btn-secondary">Kembali</a>
                    </div>
            </div>
    </div>
@endsection
