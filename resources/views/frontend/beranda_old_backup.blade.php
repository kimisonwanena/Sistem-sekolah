{{-- BACKUP LAMA BERANDA - before modern redesign --}}

@extends('layouts.frontend')

@section('title', 'Beranda - SMPN KUTIME')

@section('content')
<!-- Hero Section -->
<section class="hero">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1>SMPN KUTIME</h1>
                <p>Sekolah favorit dengan fasilitas lengkap dan guru berkualitas</p>
                <a href="{{ route('ppdb.form') }}" class="btn btn-primary btn-lg">Daftar PPDB</a>
            </div>
            <div class="col-lg-6">
                <img src="{{ asset('images/sekolah.jpg') }}" class="img-fluid" alt="Sekolah">
            </div>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="stats py-5">
    <div class="container">
        <div class="row text-center">
            <div class="col-md-3">
                <h2>{{ $jumlahSiswa }}</h2>
                <p>Siswa</p>
            </div>
            <div class="col-md-3">
                <h2>{{ $jumlahGuru }}</h2>
                <p>Guru</p>
            </div>
            <div class="col-md-3">
                <h2>{{ $jumlahKelas }}</h2>
                <p>Kelas</p>
            </div>
            <div class="col-md-3">
                <h2>{{ $jumlahMapel }}</h2>
                <p>Mapel</p>
            </div>
        </div>
    </div>
</section>

<!-- Pengumuman -->
<section class="pengumuman py-5 bg-light">
    <div class="container">
        <h2 class="text-center mb-4">Pengumuman Terbaru</h2>
        @foreach($pengumumans as $p)
        <div class="card mb-3">
            <div class="card-body">
                <h5>{{ $p->judul }}</h5>
                <p>{{ Str::limit($p->isi, 100) }}</p>
            </div>
        </div>
        @endforeach
    </div>
</section>

<!-- Guru -->
<section class="guru py-5">
    <div class="container">
        <h2 class="text-center mb-4">Tim Guru</h2>
        <div class="row">
            @foreach($gurus as $guru)
            <div class="col-md-4 mb-4">
                <div class="card">
                    <img src="{{ asset('images/logo.jpg') }}" class="card-img-top">
                    <div class="card-body">
                        <h5>{{ $guru->nama }}</h5>
                        <p>{{ $guru->mapel }}</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<a href="{{ route('ppdb.form') }}" class="btn btn-primary btn-lg d-block text-center py-5">Daftar PPDB</a>
@endsection
