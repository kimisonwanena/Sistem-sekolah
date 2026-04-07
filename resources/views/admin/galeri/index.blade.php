@extends('layouts.admin')

@section('title', 'Data Galeri')

@section('content')
<div class="container mt-4">
    <div class="card shadow-sm">

        {{-- Header --}}
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0">
                <i class="fas fa-images me-2 text-primary"></i>
                Data Galeri
            </h4>

            <a href="{{ route('admin.galeri.create') }}" 
               class="btn btn-primary">
                <i class="fas fa-plus me-1"></i> 
                Tambah Galeri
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
                            <th width="15%">Gambar</th>
                            <th width="15%">Judul</th>
                            <th width="20%">Deskripsi</th>
                            <th width="10%">Tipe</th>
                            <th width="10%">Tanggal</th>
                            <th width="15%">Aksi</th>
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
                                         style="max-height: 60px; max-width: 80px;">
                                @elseif($galeri->tipe === 'video' && $galeri->video_url)
                                    <i class="fab fa-youtube text-danger fa-2x"></i>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>

                            <td>
                                <strong>{{ $galeri->judul }}</strong>
                            </td>

                            <td>
                                {{ $galeri->deskripsi ? Str::limit($galeri->deskripsi, 50) : '-' }}
                            </td>

                            <td class="text-center">
                                @if($galeri->tipe === 'foto')
                                    <span class="badge bg-success">
                                        <i class="fas fa-image me-1"></i> Foto
                                    </span>
                                @else
                                    <span class="badge bg-danger">
                                        <i class="fas fa-video me-1"></i> Video
                                    </span>
                                @endif
                            </td>

                            <td class="text-center">
                                <span class="badge bg-primary">
                                    {{ $galeri->created_at->format('d-m-Y') }}
                                </span>
                            </td>

                            <td class="text-center">
                                <a href="{{ route('admin.galeri.show', $galeri->id) }}" 
                                   class="btn btn-sm btn-info text-white"
                                   title="Lihat">
                                    <i class="fas fa-eye"></i>
                                </a>

                                <a href="{{ route('admin.galeri.edit', $galeri->id) }}" 
                                   class="btn btn-sm btn-warning"
                                   title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>

                                <form action="{{ route('admin.galeri.destroy', $galeri->id) }}" 
                                      method="POST" 
                                      class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="btn btn-sm btn-danger"
                                            onclick="return confirm('Yakin ingin menghapus galeri ini?')"
                                            title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">
                                <i class="fas fa-images fa-2x mb-2"></i>
                                <br>
                                Belum ada galeri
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
