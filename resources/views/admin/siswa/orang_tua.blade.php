@extends('layouts.admin')

@section('title', 'Data Orang Tua/Wali Siswa')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h3><i class="fas fa-users me-2"></i> Data Orang Tua/Wali Siswa</h3>
            </div>
            <div class="card-body">
                <div class="table-container">
                    <table class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Siswa</th>
                                <th>Kelas</th>
                                <th>Nama Ayah</th>
                                <th>NIK Ayah</th>
                                <th>Pekerjaan Ayah</th>
                                <th>Nama Ibu</th>
                                <th>NIK Ibu</th>
                                <th>Pekerjaan Ibu</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($siswas as $siswa)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td><strong>{{ $siswa->nama }}</strong></td>
                                <td><span class="badge bg-success">{{ $siswa->kelas->nama ?? '-' }}</span></td>
                                <td>{{ $siswa->nama_ayah ?? '-' }}</td>
                                <td>{{ $siswa->nik_ayah ?? '-' }}</td>
                                <td>{{ $siswa->pekerjaan_ayah ?? '-' }}</td>
                                <td>{{ $siswa->nama_ibu ?? '-' }}</td>
                                <td>{{ $siswa->nik_ibu ?? '-' }}</td>
                                <td>{{ $siswa->pekerjaan_ibu ?? '-' }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="9" class="empty-state">
                                    <i class="fas fa-users"></i>
                                    <p>Tidak ada data orang tua siswa</p>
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
