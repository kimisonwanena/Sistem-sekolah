@extends('layouts.admin')

@section('title', 'Data Guru')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h3><i class="fas fa-chalkboard-teacher me-2"></i> Data Guru</h3>
                <a href="{{ route('admin.guru.create') }}" class="btn btn-primary"><i class="fas fa-plus me-1"></i> Tambah Guru</a>
            </div>
            <div class="card-body">
                <div class="table-container">
                    <table class="table table-bordered table-hover table-striped">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Foto</th>
                                <th>NIP</th>
                                <th>Nama</th>
                                <th>Jenis Kelamin</th>
                                <th>Mata Pelajaran</th>
                                <th>No. Telp</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($gurus as $guru)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    @if($guru->foto)
                                        <img src="{{ asset('storage/' . $guru->foto) }}" alt="Foto {{ $guru->nama }}" class="img-thumbnail" style="width: 50px; height: 50px; object-fit: cover;">
                                    @else
                                        <div class="bg-secondary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                            <i class="fas fa-user"></i>
                                        </div>
                                    @endif
                                </td>
                                <td><span class="badge bg-primary">{{ $guru->nip }}</span></td>
                                <td><strong>{{ $guru->nama }}</strong></td>
                                <td>
                                    @if($guru->jk == 'L')
                                        <span class="badge bg-secondary">L</span>
                                    @elseif($guru->jk == 'P')
                                        <span class="badge bg-secondary">P</span>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td><span class="badge bg-info">{{ $guru->mapel->nama ?? '-' }}</span></td>
                                <td>
                                    @if($guru->status_pegawai)
                                        <span class="badge bg-success">{{ $guru->status_pegawai }}</span>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td><i class="fas fa-phone me-1"></i> {{ $guru->no_telp ?? '-' }}</td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('admin.guru.show', $guru->id) }}" class="btn btn-info btn-sm" title="Lihat"><i class="fas fa-eye"></i></a>
                                        <a href="{{ route('admin.guru.edit', $guru->id) }}" class="btn btn-warning btn-sm" title="Edit"><i class="fas fa-edit"></i></a>
                                        <form action="{{ route('admin.guru.destroy', $guru->id) }}" method="POST" class="d-inline" style="margin-left: 5px;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')" title="Hapus"><i class="fas fa-trash"></i></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
@empty
                            <tr>
                                <td colspan="8" class="empty-state">
                                    <i class="fas fa-chalkboard-teacher"></i>
                                    <p>Tidak ada data guru</p>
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
