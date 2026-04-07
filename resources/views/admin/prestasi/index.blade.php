@extends('layouts.backend')

@section('title', 'Kelola Prestasi - SMPN KUTIME')

@section('content')
<div class="page-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Kelola Prestasi</h4>
                </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">Daftar Prestasi</h5>
                        <a href="{{ route('admin.prestasi.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Tambah Prestasi
                        </a>
                    </div>
                    <div class="card-body">
                        @if(session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                        @endif

                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Gambar</th>
                                        <th>Judul</th>
                                        <th>Peringkat</th>
                                        <th>Tingkat</th>
                                        <th>Kategori</th>
                                        <th>Tahun</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($prestasis as $index => $produksi)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>
                                            @if($produksi->gambar)
                                                <img src="{{ asset('storage/' . $produksi->gambar) }}" alt="{{ $produksi->judul }}" style="width: 60px; height: 60px; object-fit: cover;" class="rounded">
                                            @else
                                                <div class="bg-secondary rounded d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                                                    <i class="fas fa-trophy text-white"></i>
                                                </div>
                                            @endif
                                        </td>
                                        <td>{{ $produksi->judul }}</td>
                                        <td>
                                            @if($produksi->peringkat == 'Juara 1')
                                                <span class="badge bg-warning">{{ $produksi->peringkat }}</span>
                                            @elseif($produksi->peringkat == 'Juara 2')
                                                <span class="badge bg-secondary">{{ $produksi->peringkat }}</span>
                                            @elseif($produksi->peringkat == 'Juara 3')
                                                <span class="badge bg-danger">{{ $produksi->peringkat }}</span>
                                            @else
                                                <span class="badge bg-info">{{ $produksi->peringkat }}</span>
                                            @endif
                                        </td>
                                        <td>{{ $produksi->tingkat }}</td>
                                        <td>{{ $produksi->kategori }}</td>
                                        <td>{{ $produksi->tahun }}</td>
                                        <td>
                                            @if($produksi->status == 'aktif')
                                                <span class="badge bg-success">Aktif</span>
                                            @else
                                                <span class="badge bg-secondary">Nonaktif</span>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ route('admin.prestasi.show', $produksi->id) }}" class="btn btn-sm btn-info">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('admin.prestasi.edit', $produksi->id) }}" class="btn btn-sm btn-warning">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="{{ route('admin.prestasi.destroy', $produksi->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus?')">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        {{ $prestasis->links() }}
                    </div>
            </div>
    </div>
@endsection
