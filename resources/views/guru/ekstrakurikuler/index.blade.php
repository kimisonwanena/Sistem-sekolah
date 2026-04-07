@extends('layouts.guru')

@section('title', 'Kelola Ekstrakurikuler')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h3><i class="fas fa-running me-2"></i>Kelola Data Ekstrakurikuler</h3>
                <div class="header-actions">
                    <a href="{{ route('guru.ekstrakurikuler.create') }}" class="btn btn-light text-primary">
                        <i class="fas fa-plus me-1"></i> Tambah Ekstrakurikuler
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
                                <th class="text-center">Gambar</th>
                                <th>Nama Ekstrakurikuler</th>
                                <th class="text-center">Kategori</th>
                                <th>Pembimbing</th>
                                <th>Jadwal</th>
                                <th>Tempat</th>
                                <th class="text-center">Status</th>
                                <th class="text-center" style="width: 150px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($ekstrakurikulers as $key => $item)
                            <tr>
                                <td class="text-center">{{ $key + 1 }}</td>
                                <td class="text-center">
                                    @if($item->gambar && file_exists(public_path('ekstrakurikuler_images/' . $item->gambar)))
                                        <img src="{{ asset('ekstrakurikuler_images/' . $item->gambar) }}" 
                                             alt="{{ $item->nama_ekstrakurikuler }}" 
                                             style="width: 50px; height: 50px; object-fit: cover; border-radius: 8px;">
                                    @else
                                        <img src="{{ asset('images/123.jpg') }}" 
                                             alt="Default" 
                                             style="width: 50px; height: 50px; object-fit: cover; border-radius: 8px;">
                                    @endif
                                </td>
                                <td><strong>{{ $item->nama_ekstrakurikuler }}</strong></td>
                                <td class="text-center">
                                    @if($item->kategori == 'olahraga')
                                        <span class="badge bg-success">Olahraga</span>
                                    @elseif($item->kategori == 'seni_musik')
                                        <span class="badge bg-info">Seni Musik</span>
                                    @elseif($item->kategori == 'seni_rupa')
                                        <span class="badge bg-warning">Seni Rupa</span>
                                    @endif
                                </td>
                                <td>
                                    @if($item->pembimbing)
                                        {{ $item->pembimbing->nama }}
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    @if($item->hari)
                                        {{ $item->hari }}, {{ $item->jam }}
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    @if($item->tempat)
                                        {{ $item->tempat }}
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if($item->status)
                                        <span class="badge bg-success">Aktif</span>
                                    @else
                                        <span class="badge bg-secondary">Nonaktif</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('guru.ekstrakurikuler.edit', $item->id) }}" class="btn btn-warning btn-sm btn-action" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('guru.ekstrakurikuler.destroy', $item->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm btn-action" onclick="return confirm('Apakah Anda yakin ingin menghapus ekstrakurikuler ini?')" title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="9" class="text-center py-4">
                                    <div class="empty-state">
                                        <i class="fas fa-running"></i>
                                        <h5>Tidak Ada Data</h5>
                                        <p class="text-muted">Belum ada data ekstrakurikuler</p>
                                        <a href="{{ route('guru.ekstrakurikuler.create') }}" class="btn btn-primary btn-sm mt-2">
                                            <i class="fas fa-plus me-1"></i> Tambah Ekstrakurikuler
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

