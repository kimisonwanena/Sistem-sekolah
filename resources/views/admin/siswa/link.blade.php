
@extends('layouts.admin')

@section('title', 'Hubungkan User-Siswa - Admin')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.siswa.index') }}">Siswa</a></li>
                        <li class="breadcrumb-item active">Hubungkan User</li>
                    </ol>
                </div>
                <h4 class="page-title">🔗 Hubungkan User-Siswa</h4>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-xl-2 col-md-4">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="float-end">{{ $stats['total_siswa'] }}</div>
                    <p class="card-title mb-1">Total Siswa</p>
                </div>
            </div>
        </div>
        <div class="col-xl-2 col-md-4">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <div class="float-end">{{ $stats['terhubung'] }}</div>
                    <p class="card-title mb-1">✅ Terhubung</p>
                </div>
            </div>
        </div>
        <div class="col-xl-2 col-md-4">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <div class="float-end">{{ $stats['belum_terhubung'] }}</div>
                    <p class="card-title mb-1">⚠️ Belum Terhubung</p>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <div class="float-end">{{ $stats['users_available'] }}</div>
                    <p class="card-title mb-1">👤 User Tersedia</p>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <a href="{{ route('admin.siswa.index') }}" class="btn btn-outline-light btn-lg w-100 h-100 d-flex align-items-center justify-content-center">
                <i class="fas fa-list me-2"></i>Daftar Siswa Lengkap
            </a>
        </div>
    </div>

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    <div class="row">
        <div class="col-xl-8">
            <!-- Quick Actions -->
            <div class="card">
                <div class="card-header bg-light">
                    <h5 class="mb-0">🚀 Quick Actions</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.siswa.hubungkan') }}">
                        @csrf
                        <input type="hidden" name="bulk_action" value="auto_match">
                        <button type="submit" class="btn btn-success btn-lg w-100 mb-3">
                            <i class="fas fa-magic me-2"></i>✨ AUTO-MATCH Semua ({{ $stats['belum_terhubung'] }} siswa)
                        </button>
                    </form>
                    
                    <div class="row text-center">
                        <div class="col-6">
                            <a href="{{ route('admin.siswa.hubungkan') }}?manual=1" class="btn btn-outline-primary w-100">
                                Manual Pairing
                            </a>
                        </div>
                        <div class="col-6">
                            <button class="btn btn-outline-secondary w-100" onclick="runSeeder()">
                                Run Seeder
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Unlinked Siswa Table -->
            <div class="card mt-3">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">📋 Siswa Belum Terhubung ({{ $unlinkedSiswa->count() }}/50)</h5>
                    <span class="badge bg-warning">{{ $stats['belum_terhubung'] }} total</span>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>NIS</th>
                                <th>Nama</th>
                                <th>Kelas</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($unlinkedSiswa as $siswa)
                            <tr>
                                <td>{{ $siswa->nis }}</td>
                                <td>{{ $siswa->nama }}</td>
                                <td>{{ $siswa->kelas->nama_kelas ?? '-' }}</td>
                                <td>
                                    <button class="btn btn-sm btn-outline-primary link-user-btn" 
                                            data-siswa-id="{{ $siswa->id }}" 
                                            data-siswa-nama="{{ $siswa->nama }}">
                                        <i class="fas fa-link me-1"></i>Link User
                                    </button>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="4" class="text-center text-muted py-4">✅ Semua siswa sudah terhubung!</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-xl-4">
            <!-- Available Users -->
            <div class="card">
                <div class="card-header">
                    <h6 class="mb-0">👥 Users Tersedia ({{ $availableUsers->count() }}/50)</h6>
                </div>
                <div class="list-group list-group-flush" style="max-height: 400px; overflow-y: auto;">
                    @forelse($availableUsers as $user)
                    <a href="#" class="list-group-item list-group-item-action link-user-target" 
                       data-user-id="{{ $user->id }}" data-user-name="{{ $user->name }}">
                        {{ $user->name }} 
                        <small class="d-block text-muted">{{ $user->email }}</small>
                        <span class="badge bg-secondary float-end">ID: {{ $user->id }}</span>
                    </a>
                    @empty
                    <div class="list-group-item text-center text-muted py-4">No available users</div>
                    @endforelse
                </div>
            </div>

            <!-- Manual Pair Form -->
            <div class="card mt-3">
                <div class="card-header">
                    <h6 class="mb-0">🔧 Manual Link</h6>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.siswa.hubungkan.simpan') }}" id="manualForm">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Pilih Siswa</label>
                            <select name="siswa_id" class="form-select" required>
                                <option value="">-- Siswa --</option>
                                @foreach(Siswa::whereNull('user_id')->take(20)->get() as $s)
                                <option value="{{ $s->id }}">{{ $s->nama }} ({{ $s->nis }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Pilih User</label>
                            <select name="user_id" class="form-select" required>
                                <option value="">-- User --</option>
                                @foreach(User::where('role','siswa')->whereDoesntHave('siswa')->take(20)->get() as $u)
                                <option value="{{ $u->id }}">{{ $u->name }} ({{ $u->email }})</option>
                                @endforeach
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">🔗 Hubungkan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function runSeeder() {
    if (confirm('Run SiswaLinkSeeder? Check logs after.')) {
        fetch('/run-seeder', {method: 'POST'}).then(() => location.reload());
    }
}

$('.link-user-btn').click(function() {
    const btn = $(this);
    const siswaId = btn.data('siswa-id');
    const siswaNama = btn.data('siswa-nama');
    
    $('.manualForm select[name="siswa_id"]').val(siswaId).change();
    $('h6:contains("Manual Link")').after(`<small class="text-primary">Selected: ${siswaNama}</small>`);
});
</script>

@endsection

