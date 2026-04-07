@extends('layouts.admin')

@section('title', 'Kelola Layanan - SMPN KUTIME')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Kelola Data Layanan</h3>
                    <div class="card-tools">
                        <a href="{{ route('admin.layanan.create') }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-plus"></i> Tambah Layanan
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible">
                            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-bordered table-striped" id="layananTable">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Gambar</th>
                                    <th>Nama Layanan</th>
                                    <th>Kategori</th>
                                    <th>Deskripsi</th>
                                    <th>Icon</th>
                                    <th>Link</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($layanans as $key => $item)
                                    <tr>
                                        <td>{{ $key + 1 }}</td>
                                        <td>
@if($item->gambar && file_exists(public_path('layanan_images/' . $item->gambar)))
                                                <img src="{{ asset('layanan_images/' . $item->gambar) }}" alt="{{ $item->nama_layanan }}" width="60" height="60" style="object-fit: cover; border-radius: 8px;">
                                            @else
                                                <img src="{{ asset('images/123.jpg') }}" alt="Default" width="60" height="60" style="object-fit: cover; border-radius: 8px;">
                                            @endif
                                        </td>
                                        <td>
                                            <strong>{{ $item->nama_layanan }}</strong>
                                        </td>
                                        <td>
                                            @if($item->kategori == 'digital')
                                                <span class="badge bg-info">Digital</span>
                                            @elseif($item->kategori == 'siswa')
                                                <span class="badge bg-success">Siswa</span>
                                            @elseif($item->kategori == 'ekstrakurikuler')
                                                <span class="badge bg-warning">Ekstrakurikuler</span>
                                            @endif
                                        </td>
                                        <td>{{ \Illuminate\Support\Str::limit($item->deskripsi, 50) }}</td>
                                        <td>
                                            @if($item->icon)
                                                <i class="{{ $item->icon }} fa-lg"></i>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($item->link)
                                                <a href="{{ $item->link }}" target="_blank" class="btn btn-sm btn-info">
                                                    <i class="fas fa-external-link-alt"></i> Buka
                                                </a>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($item->status)
                                                <span class="badge bg-success">Aktif</span>
                                            @else
                                                <span class="badge bg-secondary">Nonaktif</span>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ route('admin.layanan.edit', $item->id) }}" class="btn btn-warning btn-sm">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="{{ route('admin.layanan.destroy', $item->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus layanan ini?')">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9" class="text-center">Belum ada data layanan</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
