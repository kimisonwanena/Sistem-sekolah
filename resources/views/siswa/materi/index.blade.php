@extends('layouts.siswa')

@section('title', 'Data Materi')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h3>Materi Pembelajaran</h3>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Mata Pelajaran</th>
                            <th>Judul</th>
                            <th>Deskripsi</th>
                            <th>Diupload Oleh</th>
                            <th>File</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($materis as $materi)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $materi->mapel->nama }}</td>
                            <td>{{ $materi->judul }}</td>
                            <td>{{ Str::limit($materi->deskripsi, 50) }}</td>
                            <td>
                                @if($materi->user->role === 'admin')
                                    <span class="badge bg-danger">Admin</span>
                                @elseif($materi->user->role === 'guru')
                                    <span class="badge bg-primary">Guru</span>
                                @else
                                    <span class="badge bg-secondary">{{ $materi->user->role }}</span>
                                @endif
                                <small class="d-block text-muted">{{ $materi->user->name }}</small>
                            </td>
                            <td>
                                @if($materi->file_path)
                                    <a href="{{ route('siswa.materi.download', $materi->id) }}" class="btn btn-success btn-sm">
                                        <i class="fas fa-download"></i> Download
                                    </a>
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center">Tidak ada data materi</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
