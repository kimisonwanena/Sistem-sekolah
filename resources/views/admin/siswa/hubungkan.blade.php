@extends('layouts.admin')

@section('title', 'Hubungkan User dengan Siswa')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h3><i class="fas fa-link me-2"></i> Hubungkan User dengan Siswa</h3>
                <a href="{{ route('admin.siswa.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left me-1"></i> Kembali</a>
            </div>
            <div class="card-body">
                @if($users->count() == 0 && $siswas->count() == 0)
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> Semua user siswa sudah terhubung dengan data siswa!
                </div>
                @else
                <form action="{{ route('admin.siswa.hubungkan.simpan') }}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-md-6">
                            <div class="card mb-3">
                                <div class="card-header bg-primary text-white">
                                    <h5 class="mb-0">User yang Belum Terhubung</h5>
                                </div>
                                <div class="card-body">
                                    @if($users->count() > 0)
                                    <table class="table table-bordered table-hover">
                                        <thead>
                                            <tr>
                                                <th>Pilih</th>
                                                <th>Nama User</th>
                                                <th>Email</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($users as $user)
                                            <tr>
                                                <td>
                                                    <input type="radio" name="user_id" value="{{ $user->id }}" required>
                                                </td>
                                                <td>{{ $user->name }}</td>
                                                <td>{{ $user->email }}</td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                    @else
                                    <p class="text-muted">Tidak ada user yang perlu dihubungkan</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card mb-3">
                                <div class="card-header bg-success text-white">
                                    <h5 class="mb-0">Siswa yang Belum Punya User</h5>
                                </div>
                                <div class="card-body">
                                    @if($siswas->count() > 0)
                                    <table class="table table-bordered table-hover">
                                        <thead>
                                            <tr>
                                                <th>Pilih</th>
                                                <th>NIS</th>
                                                <th>Nama</th>
                                                <th>Kelas</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($siswas as $siswa)
                                            <tr>
                                                <td>
                                                    <input type="radio" name="siswa_id" value="{{ $siswa->id }}" required>
                                                </td>
                                                <td>{{ $siswa->nis }}</td>
                                                <td>{{ $siswa->nama }}</td>
                                                <td>{{ $siswa->kelas->nama ?? '-' }}</td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                    @else
                                    <p class="text-muted">Semua siswa sudah punya user</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    @if($users->count() > 0 && $siswas->count() > 0)
                    <div class="row">
                        <div class="col-md-12">
                            <button type="submit" class="btn btn-primary btn-lg"><i class="fas fa-save me-2"></i> Simpan Hubungan</button>
                        </div>
                    </div>
                    @endif
                </form>
                @endif
                
                <hr>
                
                <h5>Cara Menggunakan:</h5>
                <ol>
                    <li>Pilih satu user siswa dari kolom kiri</li>
                    <li>Pilih satu siswa dari kolom kanan yang belum punya user</li>
                    <li>Klik tombol "Simpan Hubungan"</li>
                    <li>Setelah terhubung, siswa tersebut bisa login dan melihat nilai, absensi, jadwal</li>
                </ol>
            </div>
        </div>
    </div>
</div>
@endsection
