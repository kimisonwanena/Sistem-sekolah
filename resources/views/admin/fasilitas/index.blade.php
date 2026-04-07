@extends('layouts.admin')

@section('title', 'Kelola Fasilitas - SMPN KUTIME')

@section('content')
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Kelola Fasilitas</h1>
                </div>
                <div class="col-sm-6">
                    <a href="{{ route('admin.fasilitas.create') }}" class="btn btn-primary float-right">
                        Tambah Fasilitas
                    </a>
                </div>
            </div>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">

                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Daftar Fasilitas</h3>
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
                                        <th>Foto</th>
                                        <th>Kategori</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach($fasilitas as $key => $item)
                                    <tr>
                                        <td>{{ $key + 1 }}</td>
                                        <td>{{ $item->nama }}</td>

                                        <!-- FOTO -->
                                        <td>
@if($item->gambar)
                                                <img src="{{ asset('storage/' . $item->gambar) }}" width="80">
                                            @else
                                                <span>Tidak ada foto</span>
                                            @endif
                                        </td>

                                        <td>{{ $item->kategori }}</td>

                                        <td>
                                            @if($item->status)
                                                <span class="badge badge-success">Aktif</span>
                                            @else
                                                <span class="badge badge-secondary">Tidak Aktif</span>
                                            @endif
                                        </td>

                                        <td>
                                            <a href="{{ route('admin.fasilitas.show', $item->id) }}" class="btn btn-sm btn-info">
                                                Lihat
                                            </a>

                                            <a href="{{ route('admin.fasilitas.edit', $item->id) }}" class="btn btn-sm btn-warning">
                                                Edit
                                            </a>

                                            <form action="{{ route('admin.fasilitas.destroy', $item->id) }}" method="POST" style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger"
                                                    onclick="return confirm('Apakah Anda yakin ingin menghapus?')">
                                                    Hapus
                                                </button>
                                            </form>
                                        </td>

                                    </tr>
                                    @endforeach
                                </tbody>

                            </table>

                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>
</div>
@endsection