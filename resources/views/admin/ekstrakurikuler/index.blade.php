@extends('layouts.admin')

@section('title', 'Kelola Ekstrakurikuler - SMPN KUTIME')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Kelola Data Ekstrakurikuler</h3>
                    <div class="card-tools">
                        <a href="{{ route('admin.ekstrakurikuler.create') }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-plus"></i> Tambah Ekstrakurikuler
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible">
                            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-bordered table-striped" id="ekstrakurikulerTable">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Gambar</th>
                                    <th>Nama Ekstrakurikuler</th>
                                    <th>Kategori</th>
                                    <th>Pembimbing</th>
                                    <th>Jadwal</th>
                                    <th>Tempat</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($ekstrakurikulers as $key => $item)
                                    <tr>
                                        <td>{{ $key + 1 }}</td>
                                        <td>
                                            @if($item->gambar && file_exists(public_path('ekstrakurikuler_images/' . $item->gambar)))
                                                <img src="{{ asset('ekstrakurikuler_images/' . $item->gambar) }}" alt="{{ $item->nama_ekstrakurikuler }}" width="60" height="60" style="object-fit: cover; border-radius: 8px;">
                                            @else
                                                <img src="{{ asset('images/123.jpg') }}" alt="Default" width="60" height="60" style="object-fit: cover; border-radius: 8px;">
                                            @endif
                                        </td>
                                        <td>
                                            <strong>{{ $item->nama_ekstrakurikuler }}</strong>
                                        </td>
                                        <td>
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
                                        <td>
                                            @if($item->status)
                                                <span class="badge bg-success">Aktif</span>
                                            @else
                                                <span class="badge bg-secondary">Nonaktif</span>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ route('admin.ekstrakurikuler.edit', $item->id) }}" class="btn btn-warning btn-sm">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="{{ route('admin.ekstrakurikuler.destroy', $item->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus ekstrakurikuler ini?')">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9" class="text-center">Belum ada data ekstrakurikuler</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
