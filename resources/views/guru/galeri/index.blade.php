@extends('layouts.guru')

@section('title', 'Data Galeri')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h3><i class="fas fa-images me-2"></i>Data Galeri</h3>
                <div class="header-actions">
                    <a href="{{ route('guru.galeri.create') }}" class="btn btn-light text-primary">
                        <i class="fas fa-plus me-1"></i> Tambah Galeri
                    </a>
                </div>
            </div>

            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger">
                        {{ session('error') }}
                    </div>
                @endif

                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th class="text-center" style="width: 60px;">No</th>
                                <th class="text-center">Gambar</th>
                                <th>Judul</th>
                                <th>Deskripsi</th>
                                <th class="text-center">Tipe</th>
                                <th class="text-center">Tanggal</th>
                                <th class="text-center" style="width: 180px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($galeris as $galeri)
                            <tr>
                                <td class="text-center">{{ $loop->iteration }}</td>
                                <td class="text-center">
                                    @if($galeri->tipe === 'foto' && $galeri->file_path)
                                        <img src="{{ asset('storage/' . $galeri->file_path) }}" 
                                             alt="{{ $galeri->judul }}" 
                                             class="img-thumbnail"
                                             style="max-height: 50px; max-width: 70px; object-fit: cover;">
                                    @elseif($galeri->tipe === 'video' && $galeri->video_url)
                                        <i class="fab fa-youtube text-danger fa-2x"></i>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td><strong>{{ $galeri->judul }}</strong></td>
                                <td>{{ $galeri->deskripsi ? Str::limit($galeri->deskripsi, 40) : '-' }}</td>
                                <td class="text-center">
                                    @if($galeri->tipe === 'foto')
                                        <span class="badge bg-success"><i class="fas fa-image me-1"></i> Foto</span>
                                    @else
                                        <span class="badge bg-danger"><i class="fas fa-video me-1"></i> Video</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-primary">{{ $galeri->created_at->format('d-m-Y') }}</span>
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('guru.galeri.show', $galeri->id) }}" class="btn btn-info btn-sm btn-action" title="Lihat">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('guru.galeri.edit', $galeri->id) }}" class="btn btn-warning btn-sm btn-action" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('guru.galeri.destroy', $galeri->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm btn-action" onclick="return confirm('Yakin ingin menghapus galeri ini?')" title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center py-4">
                                    <div class="empty-state">
                                        <i class="fas fa-images"></i>
                                        <h5>Tidak Ada Data</h5>
                                        <p class="text-muted">Belum ada galeri</p>
                                        <a href="{{ route('guru.galeri.create') }}" class="btn btn-primary btn-sm mt-2">
                                            <i class="fas fa-plus me-1"></i> Tambah Galeri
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

