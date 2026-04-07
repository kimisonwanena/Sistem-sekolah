@extends('layouts.admin')

@section('title', 'PPDB - Pendaftaran Siswa Baru')

@section('content')

<style>
    /* Tabel kustom */
    .table-custom {
        border-collapse: collapse;
        width: 100%;
    }

    .table-custom th,
    .table-custom td {
        border: 2px solid #000; /* garis tebal */
        padding: 10px;
        text-align: center;
        vertical-align: middle;
    }

    /* Header tabel berwarna */
    .table-custom th {
        background-color: #f0ad4e; /* warna header */
        color: #fff; /* text putih di header */
    }
</style>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>PPDB - Pendaftaran Siswa Baru</h2>
    </div>

    @if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
    @endif

    <div class="card">
        <div class="card-header">
            <form method="GET" class="d-flex gap-2">
                <select name="status" class="form-select" style="width: auto;">
                    <option value="all">Semua Status</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved</option>
                    <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                </select>
                <button type="submit" class="btn btn-primary">Filter</button>
            </form>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table-custom">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Lengkap</th>
                            <th>NIK</th>
                            <th>Email</th>
                            <th>No. HP</th>
                            <th>Asal Sekolah</th>
                            <th>Status</th>
                            <th>Tanggal Daftar</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($registrations as $key => $reg)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>{{ $reg->nama_lengkap }}</td>
                            <td>{{ $reg->nik }}</td>
                            <td>{{ $reg->email }}</td>
                            <td>{{ $reg->no_telp }}</td>
                            <td>{{ $reg->asal_sekolah }}</td>
                            <td>{{ ucfirst($reg->status) }}</td> <!-- text biasa -->
                            <td>{{ $reg->created_at->format('d-m-Y') }}</td>
                            <td>
                                <a href="{{ route('admin.ppdb.show', $reg->id) }}" class="btn btn-sm btn-info">
                                    Detail
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9">Tidak ada data pendaftaran</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $registrations->links() }}
            </div>
        </div>
    </div>
</div>
@endsection