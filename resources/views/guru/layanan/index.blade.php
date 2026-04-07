@extends('layouts.guru')

@section('title', 'Data Layanan')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h3><i class="fas fa-hand-holding-heart me-2"></i>Data Layanan</h3>
                <div class="header-actions">
                    <a href="{{ route('guru.layanan.create') }}" class="btn btn-light text-primary">
                        <i class="fas fa-plus me-1"></i> Tambah Layanan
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
                                <th>Nama Layanan</th>
                                <th class="text-center">Kategori</th>
                                <th>Deskripsi</th>
                                <th class="text-center">Status</th>
                                <th class="text-center" style="width: 180px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($layanans as $layanan)
                            <tr>
                                <td class="text-center">{{ $loop->iteration }}</td>
                                <td><strong>{{ $layanan->nama_layanan }}</strong></td>
                                <td class="text-center">
                                    @if($layanan->kategori === 'digital')
                                        <span class="badge bg-info"><i class="fas fa-laptop me-1"></i> Digital</span>
                                    @elseif($layanan->kategori === 'siswa')
                                        <span class="badge bg-success"><i class="fas fa-user-graduate me-1"></i> Siswa</span>
                                    @else
                                        <span class="badge bg-warning"><i class="fas fa-running me-1"></i> Ekstrakurikuler</span>
                                    @endif
                                </td>
                                <td>{{ \Illuminate\Support\Str::limit($layanan->deskripsi, 50) }}</td>
                                <td class="text-center">
                                    @if($layanan->status)
                                        <span class="badge bg-success">Aktif</span>
                                    @else
                                        <span class="badge bg-secondary">Nonaktif</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('guru.layanan.show', $layanan->id) }}" class="btn btn-info btn-sm btn-action" title="Lihat">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('guru.layanan.edit', $layanan->id) }}" class="btn btn-warning btn-sm btn-action" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('guru.layanan.destroy', $layanan->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm btn-action" onclick="return confirm('Yakin ingin menghapus layanan ini?')" title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center py-4">
                                    <div class="empty-state">
                                        <i class="fas fa-hand-holding-heart"></i>
                                        <h5>Tidak Ada Data</h5>
                                        <p class="text-muted">Belum ada layanan</p>
                                        <a href="{{ route('guru.layanan.create') }}" class="btn btn-primary btn-sm mt-2">
                                            <i class="fas fa-plus me-1"></i> Tambah Layanan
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

