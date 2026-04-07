@extends('layouts.admin')

@section('title', 'Data Materi')

@section('content')

<style>
    .custom-table thead {
        background: linear-gradient(90deg, #0d6efd, #3d8bfd);
        color: white;
    }

    .custom-table tbody tr:hover {
        background-color: #f2f6ff;
        transition: 0.2s ease-in-out;
    }

    .custom-table th,
    .custom-table td {
        vertical-align: middle;
    }

    .custom-card {
        border-radius: 12px;
    }
</style>

<div class="container mt-4">
    <div class="card shadow custom-card">

        {{-- Header --}}
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0">
                <i class="fas fa-file-alt text-primary me-2"></i>
                Data Materi Pembelajaran
            </h4>

            <a href="{{ route('admin.materi.create') }}" 
               class="btn btn-primary">
                <i class="fas fa-plus me-1"></i> 
                Tambah Materi
            </a>
        </div>

        {{-- Body --}}
        <div class="card-body">

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <div class="table-responsive">
                <table class="table table-hover align-middle custom-table">
                    <thead>
                        <tr class="text-center">
                            <th width="5%">No</th>
                            <th width="15%">Mapel</th>
                            <th width="20%">Judul</th>
                            <th width="25%">Deskripsi</th>
                            <th width="10%">File</th>
                            <th width="25%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($materis as $materi)
                        <tr>
                            <td class="text-center">
                                {{ $loop->iteration }}
                            </td>

                            {{-- MAPEL TANPA WARNA --}}
                            <td class="text-center fw-semibold">
                                {{ $materi->mapel->nama }}
                            </td>

                            <td>
                                <strong>{{ $materi->judul }}</strong>
                            </td>

                            <td>
                                {{ \Illuminate\Support\Str::limit($materi->deskripsi, 60) }}
                            </td>

                            <td class="text-center">
                                @if($materi->file_path)
                                    <a href="{{ route('admin.materi.download', $materi->id) }}" 
                                       class="btn btn-sm btn-success"
                                       title="Download File">
                                        <i class="fas fa-download"></i>
                                    </a>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>

                            <td class="text-center">
                                <a href="{{ route('admin.materi.show', $materi->id) }}" 
                                   class="btn btn-sm btn-info text-white"
                                   title="Lihat">
                                    <i class="fas fa-eye"></i>
                                </a>

                                <a href="{{ route('admin.materi.edit', $materi->id) }}" 
                                   class="btn btn-sm btn-warning"
                                   title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>

                                <form action="{{ route('admin.materi.destroy', $materi->id) }}" 
                                      method="POST" 
                                      class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="btn btn-sm btn-danger"
                                            onclick="return confirm('Yakin ingin menghapus materi ini?')"
                                            title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">
                                <i class="fas fa-file-alt fa-2x mb-2"></i>
                                <br>
                                Belum ada data materi
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>
@endsection