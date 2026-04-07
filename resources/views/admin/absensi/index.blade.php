@extends('layouts.admin')

@section('title', 'Data Absensi')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h3>Data Absensi</h3>
                <a href="{{ route('admin.absensi.create') }}" class="btn btn-primary">Tambah Absensi</a>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Siswa</th>
                            <th>Tanggal</th>
                            <th>Hari</th>
                            <th>Status</th>
                            <th>Keterangan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($absensis as $absensi)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $absensi->siswa->nama ?? 'N/A' }}</td>
                            <td>{{ $absensi->tanggal }}</td>
                            <td>{{ $absensi->hari ?? '-' }}</td>
                            <td>
                                @if($absensi->status == 'hadir')
                                <span class="badge badge-success">Hadir</span>
                                @elseif($absensi->status == 'sakit')
                                <span class="badge badge-warning">Sakit</span>
                                @elseif($absensi->status == 'izin')
                                <span class="badge badge-info">Izin</span>
                                @elseif($absensi->status == 'alpha')
                                <span class="badge badge-danger">Alpha</span>
                                @else
                                <span class="badge badge-secondary">{{ $absensi->status ?? 'N/A' }}</span>
                                @endif
                            </td>
                            <td>{{ $absensi->keterangan ?? '-' }}</td>
                            <td>
                                <a href="{{ route('admin.absensi.edit', $absensi->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                <form action="{{ route('admin.absensi.destroy', $absensi->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">Hapus</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center">Tidak ada absensi</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
