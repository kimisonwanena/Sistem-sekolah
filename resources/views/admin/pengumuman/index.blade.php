@extends('layouts.admin')

@section('title', 'Data Pengumuman')

@section('content')
<div class="container mt-4">
    <div class="card shadow-sm">

        {{-- Header --}}
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0">
                <i class="fas fa-bullhorn me-2 text-primary"></i>
                Data Pengumuman
            </h4>

            <a href="{{ route('admin.pengumuman.create') }}" 
               class="btn btn-primary">
                <i class="fas fa-plus me-1"></i> 
                Tambah Pengumuman
            </a>
        </div>

        {{-- Body --}}
        <div class="card-body">

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr class="text-center">
                            <th width="5%">No</th>
                            <th width="18%">Judul</th>
                            <th width="12%">Kategori</th>
                            <th width="8%">Hari</th>
                            <th width="8%">Jam</th>
                            <th width="17%">Isi</th>
                            <th width="10%">Tanggal</th>
                            <th width="22%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pengumumans as $pengumuman)
                        <tr>
                            <td class="text-center">{{ $loop->iteration }}</td>

                            <td>
                                <strong>{{ $pengumuman->judul }}</strong>
                            </td>

                            <td class="text-center">
                                <span class="badge bg-info text-dark">
                                    {{ ucfirst($pengumuman->kategori ?? '-') }}
                                </span>
                            </td>

                            <td class="text-center">
                                {{ $pengumuman->hari ?? '-' }}
                            </td>

                            <td class="text-center">
                                {{ $pengumuman->jam ? \Carbon\Carbon::parse($pengumuman->jam)->format('H:i') : '-' }}
                            </td>

                            <td>
                                {{ \Illuminate\Support\Str::limit($pengumuman->isi, 40) }}
                            </td>

                            <td class="text-center">
                                <span class="badge bg-primary">
                                    {{ $pengumuman->tgl_post }}
                                </span>
                            </td>

                            <td class="text-center">
                                <a href="{{ route('admin.pengumuman.show', $pengumuman->id) }}" 
                                   class="btn btn-sm btn-info text-white"
                                   title="Lihat">
                                    <i class="fas fa-eye"></i>
                                </a>

                                <a href="{{ route('admin.pengumuman.edit', $pengumuman->id) }}" 
                                   class="btn btn-sm btn-warning"
                                   title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>

                                <form action="{{ route('admin.pengumuman.destroy', $pengumuman->id) }}" 
                                      method="POST" 
                                      class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="btn btn-sm btn-danger"
                                            onclick="return confirm('Yakin ingin menghapus pengumuman ini?')"
                                            title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">
                                <i class="fas fa-bullhorn fa-2x mb-2"></i>
                                <br>
                                Belum ada pengumuman
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>
@endsection
