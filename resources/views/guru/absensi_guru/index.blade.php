@extends('layouts.guru')

@section('title', 'Absensi Saya')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h3><i class="fas fa-user-clock me-2"></i>Riwayat Absensi Saya</h3>
            </div>
            <div class="card-body">
                {{-- Info Guru --}}
                @if($guru)
                <div class="alert alert-info mb-4">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-user-circle fa-2x me-3"></i>
                        <div>
                            <h5 class="mb-1">{{ $guru->nama }}</h5>
                            <p class="mb-0">NIP: {{ $guru->nip }}</p>
                        </div>
                    </div>
                </div>
                @endif

                {{-- Statistik Absensi --}}
                <div class="row mb-4 g-3">
                    <div class="col-md-3">
                        <div class="card bg-success text-white h-100">
                            <div class="card-body d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="mb-1">Hadir</h6>
                                    <h3 class="fw-bold mb-0">{{ $totalHadir }}</h3>
                                </div>
                                <i class="fas fa-check-circle fa-2x"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-warning text-white h-100">
                            <div class="card-body d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="mb-1">Sakit</h6>
                                    <h3 class="fw-bold mb-0">{{ $totalSakit }}</h3>
                                </div>
                                <i class="fas fa-user-injured fa-2x"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-info text-white h-100">
                            <div class="card-body d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="mb-1">Izin</h6>
                                    <h3 class="fw-bold mb-0">{{ $totalIzin }}</h3>
                                </div>
                                <i class="fas fa-envelope-open-text fa-2x"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-danger text-white h-100">
                            <div class="card-body d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="mb-1">Alpha</h6>
                                    <h3 class="fw-bold mb-0">{{ $totalAlpha }}</h3>
                                </div>
                                <i class="fas fa-times-circle fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Filter Tanggal --}}
                <form method="GET" action="{{ route('guru.absensi_guru.index') }}" class="mb-4">
                    <div class="row">
                        <div class="col-md-4">
                            <label for="bulan" class="form-label">Pilih Bulan</label>
                            <input type="month" name="bulan" id="bulan" class="form-control" value="{{ request('bulan', date('Y-m')) }}">
                        </div>
                        <div class="col-md-4 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary me-2">
                                <i class="fas fa-filter me-1"></i> Filter
                            </button>
                            <a href="{{ route('guru.absensi_guru.index') }}" class="btn btn-secondary">
                                <i class="fas fa-refresh me-1"></i> Reset
                            </a>
                        </div>
                    </div>
                </form>

                {{-- Tabel Absensi --}}
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th class="text-center" style="width: 60px;">No</th>
                                <th>Tanggal</th>
                                <th>Hari</th>
                                <th class="text-center">Status</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($absensiGurus as $absensi)
                            <tr>
                                <td class="text-center">{{ $loop->iteration }}</td>
                                <td>{{ \Carbon\Carbon::parse($absensi->tanggal)->format('d-m-Y') }}</td>
                                <td>{{ $absensi->hari }}</td>
                                <td class="text-center">
                                    @if($absensi->status == 'hadir')
                                        <span class="badge bg-success">Hadir</span>
                                    @elseif($absensi->status == 'sakit')
                                        <span class="badge bg-warning">Sakit</span>
                                    @elseif($absensi->status == 'izin')
                                        <span class="badge bg-info">Izin</span>
                                    @elseif($absensi->status == 'alpha')
                                        <span class="badge bg-danger">Alpha</span>
                                    @endif
                                </td>
                                <td>{{ $absensi->keterangan ?? '-' }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-4">
                                    <div class="empty-state">
                                        <i class="fas fa-calendar-check"></i>
                                        <h5>Tidak Ada Data</h5>
                                        <p class="text-muted">Tidak ada absensi pada periode ini</p>
                                    </div>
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

