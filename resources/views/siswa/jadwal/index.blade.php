@extends('layouts.siswa')

@section('title', 'Jadwal Pelajaran')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h3>Jadwal Pelajaran</h3>
                @if(isset($siswa))
                <p class="mb-0">Kelas: <strong>{{ $siswa->kelas->nama ?? 'Belum memiliki kelas' }}</strong></p>
                @endif
            </div>
            <div class="card-body">
                @if(isset($error))
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle"></i> {{ $error }}
                </div>
                @endif
                
                @if($jadwal->count() > 0)
                <!-- Group by Hari -->
                @php
                    $jadwalByHari = $jadwal->groupBy('hari');
                    $hariOrder = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
                @endphp
                
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Hari</th>
                                <th>Mata Pelajaran</th>
                                <th>Guru</th>
                                <th>Jam Mulai</th>
                                <th>Jam Selesai</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($jadwal as $j)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $j->hari }}</td>
                                <td>{{ $j->mapel->nama ?? '-' }}</td>
                                <td>{{ $j->guru->nama ?? '-' }}</td>
                                <td>{{ $j->jam_mulai }}</td>
                                <td>{{ $j->jam_selesai }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                <!-- Ringkasan Jadwal -->
                <div class="row mt-3">
                    <div class="col-md-12">
                        <div class="alert alert-info">
                            <h5>Informasi Jadwal</h5>
                            <p>Total Mata Pelajaran: <strong>{{ $jadwal->count() }}</strong></p>
                            <p>Hari Efektif: <strong>{{ $jadwal->pluck('hari')->unique()->count() }}</strong></p>
                        </div>
                    </div>
                </div>
                @else
                <div class="alert alert-info">
                    <p>Belum ada jadwal pelajaran untuk kelas Anda. Silakan hubungi administrator.</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
