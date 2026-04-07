@extends('layouts.admin')

@section('title', 'Detail Kelas')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h3>Detail Kelas</h3>
                <a href="{{ route('admin.kelas.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <tr>
                        <th>Nama Kelas</th>
                        <td>{{ $kelas->nama }}</td>
                    </tr>
                    <tr>
                        <th>Tingkat</th>
                        <td>{{ $kelas->tingkat }}</td>
                    </tr>
                    <tr>
                        <th>Wali Kelas</th>
                        <td>{{ $kelas->walikelas->nama ?? '-' }}</td>
                    </tr>
                </table>
                
                <h4 class="mt-4">Daftar Siswa</h4>
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>NIS</th>
                            <th>Nama</th>
                            <th>Alamat</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($kelas->siswas as $siswa)
                        <tr>
                            <td>{{ $siswa->nis }}</td>
                            <td>{{ $siswa->nama }}</td>
                            <td>{{ $siswa->alamat }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="text-center">Tidak ada siswa</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
