@extends('layouts.siswa')

@section('title', 'Detail Nilai')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Detail Nilai</h3>
                <a href="{{ route('siswa.nilai.index') }}" class="btn btn-secondary btn-sm float-end">Kembali</a>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <tr>
                        <th width="30%">Mata Pelajaran</th>
                        <td>{{ $nilai->mapel->nama ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Guru</th>
                        <td>{{ $nilai->guru->nama ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Nilai</th>
                        <td>
                            <span class="badge badge-{{ $nilai->nilai >= 75 ? 'success' : 'danger' }}">
                                {{ $nilai->nilai }}
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <th>Jenis Nilai</th>
                        <td>{{ $nilai->jenis }}</td>
                    </tr>
                    <tr>
                        <th>Semester</th>
                        <td>Semester {{ $nilai->semester }}</td>
                    </tr>
                    <tr>
                        <th>Keterangan</th>
                        <td>{{ $nilai->keterangan ?? '-' }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
