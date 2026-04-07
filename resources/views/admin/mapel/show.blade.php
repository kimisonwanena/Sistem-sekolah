@extends('layouts.admin')

@section('title', 'Detail Mata Pelajaran')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h3>Detail Mata Pelajaran</h3>
                <a href="{{ route('admin.mapel.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <tr>
                        <th>Kode</th>
                        <td>{{ $mapel->kode }}</td>
                    </tr>
                    <tr>
                        <th>Nama</th>
                        <td>{{ $mapel->nama }}</td>
                    </tr>
                    <tr>
                        <th>KKM</th>
                        <td>{{ $mapel->kkm }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
