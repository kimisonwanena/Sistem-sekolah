
<parameter name="content">
@extends('layouts.admin')

@section('title', 'Kelola Struktur Organisasi - SMPN KUTIME')

@section('content')
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Kelola Struktur Organisasi</h1>
                </div>
                <div class="col-sm-6">
                    <a href="{{ route('admin.struktur_organisasi.create') }}" class="btn btn-primary float-right">Tambah Personil</a>
                </div>
        </div>

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Daftar Struktur Organisasi</h3>
                        </div>
                        <div class="card-body">
                            @if(session('success'))
                                <div class="alert alert-success">
                                    {{ session('success') }}
                                </div>
                            @endif
                            
                            <table id="example1" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama</th>
                                        <th>Jabatan</th>
                                        <th>Kategori</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($strukturOrganisasis as $key => $struktur)
                                    <tr>
                                        <td>{{ $key + 1 }}</td>
                                        <td>{{ $struktur->nama }}</td>
                                        <td>{{ $struktur->jabatan }}</td>
                                        <td>{{ $struktur->kategori }}</td>
                                        <td>
                                            @if($struktur->status)
                                                <span class="badge badge-success">Aktif</span>
                                            @else
                                                <span class="badge badge-secondary">Tidak Aktif</span>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ route('admin.struktur_organisasi.show', $struktur->id) }}" class="btn btn-sm btn-info">Lihat</a>
                                            <a href="{{ route('admin.struktur_organisasi.edit', $struktur->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                            <form action="{{ route('admin.struktur_organisasi.destroy', $struktur->id) }}" method="POST" style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus?')">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                </div>
        </div>
    </section>
</div>
@endsection
