@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Dashboard Admin - Versi Lama</h1>
        <div class="text-muted">
            <i class="fas fa-calendar me-1"></i>{{ date('d F Y') }}
        </div>
    </div>

    {{-- Simple Stats Table --}}
    <div class="row">
        <div class="col-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Statistik Sistem</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <tr>
                                <td><strong>Total Siswa:</strong></td>
                                <td>{{ $total_siswa ?? 0 }}</td>
                                <td><strong>Total Guru:</strong></td>
                                <td>{{ $total_guru ?? 0 }}</td>
                            </tr>
                            <tr>
                                <td><strong>Total Kelas:</strong></td>
                                <td>{{ $total_kelas ?? 0 }}</td>
                                <td><strong>Total PPDB:</strong></td>
                                <td>{{ $total_ppdb ?? 0 }}</td>
                            </tr>
                            <tr>
                                <td><strong>Pengumuman:</strong></td>
                                <td>{{ $total_pengumuman ?? 0 }}</td>
                                <td><strong>Galeri:</strong></td>
                                <td>{{ $total_galeri ?? 0 }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Simple Menu Links --}}
    <div class="row">
        <div class="col-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Quick Links</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-2 mb-3"><a href="{{ route('admin.siswa.index') }}" class="btn btn-primary w-100">Siswa</a></div>
                        <div class="col-md-2 mb-3"><a href="{{ route('admin.guru.index') }}" class="btn btn-success w-100">Guru</a></div>
                        <div class="col-md-2 mb-3"><a href="{{ route('admin.absensi.index') }}" class="btn btn-info w-100">Absensi</a></div>
                        <div class="col-md-2 mb-3"><a href="{{ route('admin.ppdb.index') }}" class="btn btn-warning w-100">PPDB</a></div>
                        <div class="col-md-2 mb-3"><a href="{{ route('admin.pengumuman.index') }}" class="btn btn-secondary w-100">Pengumuman</a></div>
                        <div class="col-md-2 mb-3"><a href="{{ route('admin.users.index') }}" class="btn btn-dark w-100">Users</a></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if(isset($pengumuman_terbaru) && $pengumuman_terbaru->count() > 0)
    <div class="row">
        <div class="col-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Pengumuman Terbaru</h6>
                </div>
                <div class="card-body">
                    <ul class="list-group">
                        @foreach($pengumuman_terbaru as $p)
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            {{ Str::limit($p->judul, 50) }}
                            <span class="badge bg-primary rounded-pill">{{ $p->created_at->format('d/m') }}</span>
                        </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection
