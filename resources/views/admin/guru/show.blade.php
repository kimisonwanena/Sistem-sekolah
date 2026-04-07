@extends('layouts.admin')

@section('title', 'Detail Guru')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h3>Detail Guru</h3>
            </div>
            <div class="card-body">
                <!-- Foto Guru -->
                <div class="text-center mb-4">
                    @if($guru->foto)
                        <img src="{{ asset('storage/' . $guru->foto) }}" alt="Foto {{ $guru->nama }}" class="img-thumbnail" style="width: 200px; height: 200px; object-fit: cover; border-radius: 50%;">
                    @else
                        <div class="bg-secondary text-white rounded-circle d-flex align-items-center justify-content-center mx-auto" style="width: 200px; height: 200px;">
                            <i class="fas fa-user fa-4x"></i>
                        </div>
                    @endif
                </div>
                
                <!-- Data Utama -->
                <h5 class="mb-3">Data Utama</h5>
                <table class="table table-bordered">
                    <tr>
                        <th width="30%">NIP</th>
                        <td>{{ $guru->nip }}</td>
                    </tr>
                    <tr>
                        <th>Nama</th>
                        <td>{{ $guru->nama }}</td>
                    </tr>
                    <tr>
                        <th>Tempat, Tanggal Lahir</th>
                        <td>
                            @if($guru->tempat_lahir || $guru->tgl_lahir)
                                {{ $guru->tempat_lahir ?? '-' }}, {{ $guru->tgl_lahir ? \Carbon\Carbon::parse($guru->tgl_lahir)->format('d-m-Y') : '-' }}
                            @else
                                -
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Jenis Kelamin</th>
                        <td>
                            @if($guru->jk == 'L')
                                Laki-laki
                            @elseif($guru->jk == 'P')
                                Perempuan
                            @else
                                -
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Mata Pelajaran</th>
                        <td>{{ $guru->mapel->nama ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Alamat</th>
                        <td>{{ $guru->alamat ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>No. Telp</th>
                        <td>{{ $guru->no_telp ?? '-' }}</td>
                    </tr>
                </table>
                
                <!-- Data Kepegawaian -->
                <h5 class="mb-3 mt-4">Data Kepegawaian</h5>
                <table class="table table-bordered">
                    <tr>
                        <th width="30%">Status Pegawai</th>
                        <td>{{ $guru->status_pegawai ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Pangkat/Golongan Ruang</th>
                        <td>{{ $guru->pangkat_golang ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>No. SK_cpns</th>
                        <td>{{ $guru->no_sk_cpns ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>No. SK Kontrak</th>
                        <td>{{ $guru->no_sk_kontrak ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>No. SK Honor Pertama</th>
                        <td>{{ $guru->no_sk_honor ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>No. SK Teraikir</th>
                        <td>{{ $guru->no_sk_terait ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Pendidikan Terakhir</th>
                        <td>{{ $guru->pendidikan_terakhir ?? '-' }}</td>
                    </tr>
                </table>
                
                <a href="{{ route('admin.guru.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </div>
    </div>
</div>
@endsection
