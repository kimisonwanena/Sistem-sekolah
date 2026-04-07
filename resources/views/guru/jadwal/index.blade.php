@extends('layouts.guru')

@section('title', 'Jadwal Mengajar')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h3><i class="fas fa-calendar-alt me-2"></i>Jadwal Mengajar</h3>
                <div class="header-actions">
                    <a href="{{ route('guru.jadwal.create') }}" class="btn btn-light text-primary">
                        <i class="fas fa-plus me-1"></i> Tambah Jadwal
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th class="text-center" style="width: 60px;">No</th>
                                <th>Hari</th>
                                <th>Kelas</th>
                                <th>Mata Pelajaran</th>
                                <th>Jam Mulai</th>
                                <th>Jam Selesai</th>
                                <th class="text-center" style="width: 180px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($jadwal as $j)
                            <tr>
                                <td class="text-center">{{ $loop->iteration }}</td>
                                <td>{{ $j->hari }}</td>
                                <td>{{ $j->kelas->nama }}</td>
                                <td>{{ $j->mapel->nama }}</td>
                                <td>{{ $j->jam_mulai }}</td>
                                <td>{{ $j->jam_selesai }}</td>
                                <td class="text-center">
                                    <a href="{{ route('guru.jadwal.edit', $j->id) }}" class="btn btn-warning btn-sm btn-action" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('guru.jadwal.destroy', $j->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm btn-action" onclick="return confirm('Yakin hapus?')" title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center py-4">
                                    <div class="empty-state">
                                        <i class="fas fa-calendar-alt"></i>
                                        <h5>Tidak Ada Data</h5>
                                        <p class="text-muted">Belum ada jadwal</p>
                                        <a href="{{ route('guru.jadwal.create') }}" class="btn btn-primary btn-sm mt-2">
                                            <i class="fas fa-plus me-1"></i> Tambah Jadwal
                                        </a>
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

