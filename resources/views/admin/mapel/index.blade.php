@extends('layouts.admin')

@section('title', 'Data Mata Pelajaran')

@section('content')

<style>
    .table-custom {
        border: 2px solid #000;
    }

    .table-custom th,
    .table-custom td {
        border: 2px solid #000 !important;
    }
</style>

<div class="row">
    <div class="col-md-12">
        <div class="card shadow-sm border-0">

            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="mb-0">
                    <i class="fas fa-book me-2"></i> Data Mata Pelajaran
                </h4>
                <a href="{{ route('admin.mapel.create') }}" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus me-1"></i> Tambah Mapel
                </a>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-custom table-hover align-middle">
                        <thead class="text-center">
                            <tr>
                                <th width="5%">No</th>
                                <th>Kode</th>
                                <th>Nama</th>
                                <th width="10%">KKM</th>
                                <th width="20%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($mapels as $mapel)
                            <tr>
                                <td class="text-center">{{ $loop->iteration }}</td>
                                <td>{{ $mapel->kode }}</td>
                                <td>{{ $mapel->nama }}</td>
                                <td class="text-center">{{ $mapel->kkm }}</td>
                                <td class="text-center">
                                    <a href="{{ route('admin.mapel.show', $mapel->id) }}" 
                                       class="btn btn-sm btn-info" title="Lihat">
                                        <i class="fas fa-eye"></i>
                                    </a>

                                    <a href="{{ route('admin.mapel.edit', $mapel->id) }}" 
                                       class="btn btn-sm btn-warning" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>

                                    <form action="{{ route('admin.mapel.destroy', $mapel->id) }}" 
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
                                <td colspan="5" class="text-center py-4">
                                    Tidak ada data mata pelajaran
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