{{-- 
    =================================================================
    Halaman Index Absensi Guru - SMPN KUTIME
    Halaman untuk melihat dan mengelola data absensi siswa
    =================================================================
--}}

{{-- Extends layout guru.blade.php untuk menggunakan template guru --}}
@extends('layouts.guru')

{{-- Section title: Judul halaman yang ditampilkan di browser tab --}}
@section('title', 'Data Absensi')

{{-- Section content: Konten utama halaman --}}
@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            {{-- Card Header: Judul dan tombol tambah absensi --}}
            <div class="card-header">
                <h3><i class="fas fa-clipboard-check me-2"></i>Data Absensi</h3>
                <div class="header-actions">
                    <a href="{{ route('guru.absensi.create') }}" class="btn btn-light text-primary">
                        <i class="fas fa-plus me-1"></i> Catat Absensi
                    </a>
                </div>
            </div>
            
            {{-- Card Body: Isi tabel absensi --}}
            <div class="card-body">
                {{-- FORM FILTER --}}
                <form action="{{ route('guru.absensi.index') }}" method="GET" class="mb-4">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="jadwal_id" class="form-label">Filter Jadwal</label>
                                <select name="jadwal_id" id="jadwal_id" class="form-select" onchange="this.form.submit()">
                                    <option value="">-- Semua Jadwal --</option>
                                    @foreach($jadwal as $j)
                                    <option value="{{ $j->id }}" {{ request('jadwal_id') == $j->id ? 'selected' : '' }}>
                                        {{ $j->mapel->nama ?? 'N/A' }} - {{ $j->kelas->nama ?? 'N/A' }} ({{ $j->hari }})
                                    </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                </form>

                {{-- TABEL DATA ABSENSI --}}
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th class="text-center" style="width: 60px;">No</th>
                                <th>Siswa</th>
                                <th>Kelas</th>
                                <th>Mata Pelajaran</th>
                                <th>Tanggal</th>
                                <th>Hari</th>
                                <th class="text-center">Status</th>
                                <th>Keterangan</th>
                                <th class="text-center" style="width: 150px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($absensis as $absensi)
                            <tr>
                                <td class="text-center">{{ $loop->iteration }}</td>
                                <td>{{ $absensi->siswa->nama ?? 'N/A' }}</td>
                                <td>{{ $absensi->jadwal->kelas->nama ?? 'N/A' }}</td>
                                <td>{{ $absensi->jadwal->mapel->nama ?? 'N/A' }}</td>
                                <td>{{ \Carbon\Carbon::parse($absensi->tanggal)->format('d-m-Y') }}</td>
                                <td>{{ $absensi->hari ?? \Carbon\Carbon::parse($absensi->tanggal)->translatedFormat('l') }}</td>
                                <td class="text-center">
                                    @if($absensi->status == 'hadir')
                                    <span class="badge bg-success">Hadir</span>
                                    @elseif($absensi->status == 'sakit')
                                    <span class="badge bg-warning">Sakit</span>
                                    @elseif($absensi->status == 'izin')
                                    <span class="badge bg-info">Izin</span>
                                    @elseif($absensi->status == 'alpha')
                                    <span class="badge bg-danger">Alpha</span>
                                    @else
                                    <span class="badge bg-secondary">{{ $absensi->status ?? 'N/A' }}</span>
                                    @endif
                                </td>
                                <td>{{ $absensi->keterangan ?? '-' }}</td>
                                <td class="text-center">
                                    <a href="{{ route('guru.absensi.edit', $absensi->id) }}" class="btn btn-warning btn-sm btn-action" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('guru.absensi.destroy', $absensi->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm btn-action" onclick="return confirm('Yakin hapus data absensi ini?')" title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="9" class="text-center py-4">
                                    <div class="empty-state">
                                        <i class="fas fa-clipboard-list"></i>
                                        <h5>Tidak Ada Data</h5>
                                        <p class="text-muted">Belum ada data absensi</p>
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

