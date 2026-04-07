@extends('layouts.siswa')

@section('title', 'Absensi Saya')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h3>Absensi Saya</h3>
                @if(isset($siswa))
                <p class="mb-0">Siswa: <strong>{{ $siswa->nama ?? '-' }}</strong> | NIS: <strong>{{ $siswa->nis ?? '-' }}</strong></p>
                @endif
            </div>
            <div class="card-body">
                <!-- Filter Bulan -->
                <form method="GET" action="{{ route('siswa.absensi.index') }}" class="mb-3">
                    <div class="row">
                        <div class="col-md-4">
                            <select name="bulan" class="form-control" onchange="this.form.submit()">
                                <option value="">Semua Bulan</option>
                                <option value="1" {{ request('bulan') == '1' ? 'selected' : '' }}>Januari</option>
                                <option value="2" {{ request('bulan') == '2' ? 'selected' : '' }}>Februari</option>
                                <option value="3" {{ request('bulan') == '3' ? 'selected' : '' }}>Maret</option>
                                <option value="4" {{ request('bulan') == '4' ? 'selected' : '' }}>April</option>
                                <option value="5" {{ request('bulan') == '5' ? 'selected' : '' }}>Mei</option>
                                <option value="6" {{ request('bulan') == '6' ? 'selected' : '' }}>Juni</option>
                                <option value="7" {{ request('bulan') == '7' ? 'selected' : '' }}>Juli</option>
                                <option value="8" {{ request('bulan') == '8' ? 'selected' : '' }}>Agustus</option>
                                <option value="9" {{ request('bulan') == '9' ? 'selected' : '' }}>September</option>
                                <option value="10" {{ request('bulan') == '10' ? 'selected' : '' }}>Oktober</option>
                                <option value="11" {{ request('bulan') == '11' ? 'selected' : '' }}>November</option>
                                <option value="12" {{ request('bulan') == '12' ? 'selected' : '' }}>Desember</option>
                            </select>
                        </div>
                    </div>
                </form>

                @if($absensis->count() > 0)
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Tanggal</th>
                                <th>Hari</th>
                                <th>Status</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($absensis as $absensi)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ \Carbon\Carbon::parse($absensi->tanggal)->format('d-m-Y') }}</td>
                                <td>{{ $absensi->hari ?? '-' }}</td>
                                <td>
                                    @if($absensi->status == 'hadir')
                                    <span class="badge bg-success">Hadir</span>
                                    @elseif($absensi->status == 'sakit')
                                    <span class="badge bg-warning">Sakit</span>
                                    @elseif($absensi->status == 'izin')
                                    <span class="badge bg-info">Izin</span>
                                    @else
                                    <span class="badge bg-danger">Alpha</span>
                                    @endif
                                </td>
                                <td>{{ $absensi->keterangan ?? '-' }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                <!-- Ringkasan Absensi -->
                <div class="row mt-3">
                    <div class="col-md-12">
                        <div class="alert alert-info">
                            <h5>Ringkasan Absensi</h5>
                            <?php
                            $total = $absensis->count();
                            $hadir = $absensis->where('status', 'hadir')->count();
                            $sakit = $absensis->where('status', 'sakit')->count();
                            $izin = $absensis->where('status', 'izin')->count();
                            $alpha = $absensis->where('status', 'alpha')->count();
                            ?>
                            <div class="row">
                                <div class="col-md-3">
                                    <span class="badge bg-success">Hadir: {{ $hadir }}</span>
                                </div>
                                <div class="col-md-3">
                                    <span class="badge bg-warning">Sakit: {{ $sakit }}</span>
                                </div>
                                <div class="col-md-3">
                                    <span class="badge bg-info">Izin: {{ $izin }}</span>
                                </div>
                                <div class="col-md-3">
                                    <span class="badge bg-danger">Alpha: {{ $alpha }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @else
                <div class="alert alert-info">
                    <p>Belum ada data absensi. Silakan hubungi guru atau administrator.</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
