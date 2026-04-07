@extends('layouts.admin')

@section('title', 'Kelola Pesan Kontak')

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Kelola Pesan Kontak</h1>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Pesan Kontak</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Subjek</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($kontaks as $kontak)
                        <tr class="{{ !$kontak->is_read ? 'table-warning' : '' }}">
                            <td>{{ $loop->iteration + ($kontaks->currentPage() - 1) * $kontaks->perPage() }}</td>
                            <td>{{ $kontak->nama }}</td>
                            <td>{{ $kontak->email }}</td>
                            <td>{{ Str::limit($kontak->subjek, 30) }}</td>
                            <td>{{ $kontak->created_at->format('d/m/Y H:i') }}</td>
                            <td>
                                @if($kontak->is_read)
                                    <span class="badge badge-success">Dibaca</span>
                                @else
                                    <span class="badge badge-warning">Belum Dibaca</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.kontak.show', $kontak) }}" class="btn btn-info btn-sm">
                                    <i class="fas fa-eye"></i> Lihat
                                </a>
                                <form action="{{ route('admin.kontak.destroy', $kontak) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus pesan ini?')">
                                        <i class="fas fa-trash"></i> Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center">Tidak ada pesan kontak</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            {{ $kontaks->links() }}
        </div>
    </div>
</div>
@endsection