@extends('layouts.admin')

@section('title', 'Detail Absensi')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h3>Detail Absensi</h3>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <tr>
                        <th>Siswa</th>
                        <td>{{ $absensi->siswa->nama ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Tanggal</th>
                        <td>{{ $absensi->tanggal }}</td>
                    </tr>
                    <tr>
                        <th>Status</th>
                        <td>{{ $absensi->status }}</td>
                    </tr>
                    <tr>
                        <th>Keterangan</th>
                        <td>{{ $absensi->keterangan ?? '-' }}</td>
                    </tr>
                </table>
                <a href="{{ route('admin.absensi.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </div>
    </div>
</div>
@endsection
