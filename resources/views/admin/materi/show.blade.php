@extends('layouts.admin')

@section('title', 'Detail Materi')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h3>Detail Materi Pembelajaran</h3>
                <a href="{{ route('admin.materi.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <tr>
                        <th>Mata Pelajaran</th>
                        <td>{{ $materi->mapel->nama }}</td>
                    </tr>
                    <tr>
                        <th>Judul</th>
                        <td>{{ $materi->judul }}</td>
                    </tr>
                    <tr>
                        <th>Deskripsi</th>
                        <td>{{ $materi->deskripsi }}</td>
                    </tr>
                    <tr>
                        <th>File</th>
                        <td>
                            @if($materi->file_path)
                                <a href="{{ route('admin.materi.download', $materi->id) }}" class="btn btn-success">
                                    <i class="fas fa-download"></i> Download {{ $materi->file_name }}
                                </a>
                            @else
                                -
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Tanggal Upload</th>
                        <td>{{ $materi->created_at->format('d-m-Y') }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
