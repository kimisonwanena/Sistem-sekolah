{{-- 
    =================================================================
    Halaman Index Materi Guru - SMPN KUTIME
    Halaman untuk melihat dan mengelola data materi pembelajaran
    =================================================================
--}}

@extends('layouts.guru')

@section('title', 'Data Materi')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h3><i class="fas fa-file-alt me-2"></i>Data Materi Pembelajaran</h3>
                <div class="header-actions">
                    <a href="{{ route('guru.materi.create') }}" class="btn btn-light text-primary">
                        <i class="fas fa-plus me-1"></i> Tambah Materi
                    </a>
                </div>
            </div>
            
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th class="text-center" style="width: 60px;">No</th>
                                <th>Mata Pelajaran</th>
                                <th>Judul</th>
                                <th>Deskripsi</th>
                                <th class="text-center">File</th>
                                <th class="text-center" style="width: 180px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($materis as $materi)
                            <tr>
                                <td class="text-center">{{ $loop->iteration }}</td>
                                <td>{{ $materi->mapel->nama }}</td>
                                <td>{{ $materi->judul }}</td>
                                <td>{{ Str::limit($materi->deskripsi, 50) }}</td>
                                <td class="text-center">
                                    @if($materi->file_path)
                                        <a href="{{ route('guru.materi.download', $materi->id) }}" class="btn btn-success btn-sm">
                                            <i class="fas fa-download"></i> Download
                                        </a>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('guru.materi.edit', $materi->id) }}" class="btn btn-warning btn-sm btn-action" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('guru.materi.destroy', $materi->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm btn-action" onclick="return confirm('Yakin hapus?')" title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center py-4">
                                    <div class="empty-state">
                                        <i class="fas fa-file-alt"></i>
                                        <h5>Tidak Ada Data</h5>
                                        <p class="text-muted">Belum ada data materi</p>
                                        <a href="{{ route('guru.materi.create') }}" class="btn btn-primary btn-sm mt-2">
                                            <i class="fas fa-plus me-1"></i> Tambah Materi
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

