@extends('layouts.admin')

@section('title', 'Data Jadwal')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card shadow-sm border-0">

            <div class="card-header d-flex justify-content-between align-items-center">
<h4 class="mb-0">
                    <i class="fas fa-calendar me-2"></i> {{ $title ?? 'Data Jadwal' }}
                </h4>
                <div class="btn-group me-2" role="group">
                    <a href="{{ route('admin.jadwal.index') }}" class="btn btn-outline-primary btn-sm {{ request()->is('admin/jadwal') ? 'active' : '' }}">Semua</a>
                    <a href="{{ route('admin.jadwal.ipa') }}" class="btn btn-outline-success btn-sm {{ request()->is('admin/jadwal/ipa') ? 'active' : '' }}">IPA</a>
                    <a href="{{ route('admin.jadwal.ips') }}" class="btn btn-outline-warning btn-sm {{ request()->is('admin.jadwal/ips') ? 'active' : '' }}">IPS</a>
                </div>
                <a href="{{ route('admin.jadwal.create') }}" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus me-1"></i> Tambah Jadwal
                </a>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead class="table-light text-center">
                            <tr>
                                <th width="5%">No</th>
                                <th>Hari</th>
                                <th>Kelas</th>
                                <th>Mapel</th>
                                <th>Guru</th>
                                <th>Jam</th>
                                <th width="15%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($jadwals as $jadwal)
                            <tr>
                                <td class="text-center">{{ $loop->iteration }}</td>
                                <td>{{ $jadwal->hari }}</td>
                                <td>{{ $jadwal->kelas->nama ?? '-' }}</td>
                                <td>{{ $jadwal->mapel->nama ?? '-' }}</td>
                                <td>{{ $jadwal->guru->nama ?? '-' }}</td>
                                <td>
                                    {{ $jadwal->jam_mulai }} - {{ $jadwal->jam_selesai }}
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('admin.jadwal.edit', $jadwal->id) }}"
                                       class="btn btn-sm btn-warning"
                                       title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>

                                    <form action="{{ route('admin.jadwal.destroy', $jadwal->id) }}"
                                          method="POST"
                                          class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="btn btn-sm btn-danger"
                                                onclick="return confirm('Yakin hapus data ini?')"
                                                title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center py-4">
                                    Tidak ada data jadwal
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