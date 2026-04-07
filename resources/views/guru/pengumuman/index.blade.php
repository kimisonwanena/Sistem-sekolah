@extends('layouts.guru')

@section('title', 'Data Berita')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h3><i class="fas fa-newspaper me-2"></i>Data Berita</h3>
                <div class="header-actions">
                    <a href="{{ route('guru.pengumuman.create') }}" class="btn btn-light text-primary">
                        <i class="fas fa-plus me-1"></i> Tambah Berita
                    </a>
                </div>
            </div>

            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th class="text-center" style="width: 60px;">No</th>
                                <th>Judul</th>
                                <th class="text-center">Media</th>
                                <th class="text-center">Status</th>
                                <th class="text-center">Tanggal</th>
                                <th class="text-center" style="width: 180px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($pengumumans as $pengumuman)
                            <tr>
                                <td class="text-center">{{ $loop->iteration }}</td>
                                <td><strong>{{ $pengumuman->judul }}</strong></td>
                                <td class="text-center">
                                    @if($pengumuman->tipe_file === 'foto' && $pengumuman->file_path)
                                        <span class="badge bg-info"><i class="fas fa-image me-1"></i> Foto</span>
                                    @elseif($pengumuman->tipe_file === 'video' && $pengumuman->video_url)
                                        <span class="badge bg-danger"><i class="fas fa-video me-1"></i> Video</span>
                                    @else
                                        <span class="badge bg-secondary"><i class="fas fa-file-alt me-1"></i> -</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if($pengumuman->status === 'published')
                                        <span class="badge bg-success"><i class="fas fa-check me-1"></i> Published</span>
                                    @else
                                        <span class="badge bg-secondary"><i class="fas fa-edit me-1"></i> Draft</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-primary">{{ \Carbon\Carbon::parse($pengumuman->tgl_post)->format('d-m-Y') }}</span>
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('guru.pengumuman.show', $pengumuman->id) }}" class="btn btn-info btn-sm btn-action" title="Lihat">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('guru.pengumuman.edit', $pengumuman->id) }}" class="btn btn-warning btn-sm btn-action" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('guru.pengumuman.destroy', $pengumuman->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm btn-action" onclick="return confirm('Yakin ingin menghapus berita ini?')" title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center py-4">
                                    <div class="empty-state">
                                        <i class="fas fa-newspaper"></i>
                                        <h5>Tidak Ada Data</h5>
                                        <p class="text-muted">Belum ada berita</p>
                                        <a href="{{ route('guru.pengumuman.create') }}" class="btn btn-primary btn-sm mt-2">
                                            <i class="fas fa-plus me-1"></i> Tambah Berita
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

