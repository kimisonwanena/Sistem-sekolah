{{-- 
    =================================================================
    Halaman Detail Siswa Admin - SMPN KUTIME
    Menampilkan detail lengkap data siswa (Versi Premium)
    =================================================================
--}}

@extends('layouts.admin')

@section('title', 'Detail Siswa')

@section('content')
<div class="container-fluid p-0">

    {{-- Header Stats --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="profile-header rounded-4 p-4" style="background: linear-gradient(135deg, #1e3c72 0%, #2a5298 50%, #667eea 100%); position: relative; overflow: hidden;">
                <div style="position: absolute; top: -50%; right: -10%; width: 300px; height: 300px; background: rgba(255,255,255,0.1); border-radius: 50%;"></div>
                <div style="position: absolute; bottom: -30%; left: -5%; width: 200px; height: 200px; background: rgba(255,255,255,0.05); border-radius: 50%;"></div>
                <div class="row align-items-center position-relative">
                    <div class="col-md-9">
                        <div class="d-flex align-items-center">
                            <div class="me-4">
                                @if($siswa->foto)
                                    <img src="{{ asset('storage/' . $siswa->foto) }}" alt="Foto {{ $siswa->nama }}" 
                                         class="rounded-circle shadow" style="width: 120px; height: 120px; object-fit: cover; border: 4px solid rgba(255,255,255,0.5);">
                                @else
                                    <div class="rounded-circle bg-white bg-opacity-25 d-flex align-items-center justify-content-center shadow" style="width: 120px; height: 120px;">
                                        <i class="fas fa-user text-white" style="font-size: 50px;"></i>
                                    </div>
                                @endif
                            </div>
                            <div>
                                <h2 class="fw-bold text-white mb-1" style="font-size: 1.8rem;">{{ $siswa->nama }}</h2>
                                <p class="text-white-50 mb-2">
                                    <span class="badge bg-white bg-opacity-25 text-white me-2">
                                        <i class="fas fa-id-card me-1"></i> NIS: {{ $siswa->nis }}
                                    </span>
                                </p>
                                <span class="badge-kelas">{{ $siswa->kelas->nama ?? 'Belum Kelas' }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 text-md-end mt-3 mt-md-0">
                        <a href="{{ route('admin.siswa.index') }}" class="btn btn-light btn-sm me-2">
                            <i class="fas fa-arrow-left me-1"></i> Kembali
                        </a>
                        <a href="{{ route('admin.siswa.edit', $siswa->id) }}" class="btn btn-warning btn-sm">
                            <i class="fas fa-edit me-1"></i> Edit
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        {{-- Kolom Informasi Utama --}}
        <div class="col-lg-4 mb-4">
            {{-- Card Identitas --}}
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-header bg-white border-0 pt-3 pb-0">
                    <h6 class="fw-bold text-primary"><i class="fas fa-id-card me-2"></i>Identitas Siswa</h6>
                </div>
                <div class="card-body">
                    <div class="info-item d-flex align-items-start mb-3">
                        <div class="icon-box rounded-circle bg-primary bg-opacity-10 me-3 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; min-width: 40px;">
                            <i class="fas fa-venus-mars text-primary"></i>
                        </div>
                        <div>
                            <small class="text-muted d-block">Jenis Kelamin</small>
                            <span class="fw-semibold">{{ $siswa->jk == 'L' ? 'Laki-laki' : ($siswa->jk == 'P' ? 'Perempuan' : '<span class="text-muted">Belum diisi</span>') }}</span>
                        </div>
                    </div>
                    <div class="info-item d-flex align-items-start mb-3">
                        <div class="icon-box rounded-circle bg-success bg-opacity-10 me-3 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; min-width: 40px;">
                            <i class="fas fa-birthday-cake text-success"></i>
                        </div>
                        <div>
                            <small class="text-muted d-block">Tempat, Tanggal Lahir</small>
                            <span class="fw-semibold">
                                @if($siswa->tempat_lahir || $siswa->tgl_lahir)
                                    {{ $siswa->tempat_lahir ?? '-' }}, {{ $siswa->tgl_lahir ? \Carbon\Carbon::parse($siswa->tgl_lahir)->format('d M Y') : '-' }}
                                @else
                                    <span class="text-muted">Belum diisi</span>
                                @endif
                            </span>
                        </div>
                    </div>
                    <div class="info-item d-flex align-items-start mb-3">
                        <div class="icon-box rounded-circle bg-warning bg-opacity-10 me-3 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; min-width: 40px;">
                            <i class="fas fa-pray text-warning"></i>
                        </div>
                        <div>
                            <small class="text-muted d-block">Agama</small>
                            <span class="fw-semibold">{{ $siswa->agama ?? '<span class="text-muted">Belum diisi</span>' }}</span>
                        </div>
                    </div>
                    <div class="info-item d-flex align-items-start mb-3">
                        <div class="icon-box rounded-circle bg-info bg-opacity-10 me-3 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; min-width: 40px;">
                            <i class="fas fa-id-card text-info"></i>
                        </div>
                        <div>
                            <small class="text-muted d-block">NIK</small>
                            <span class="fw-semibold">{{ $siswa->nik ?? '<span class="text-muted">Belum diisi</span>' }}</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Card Kontak --}}
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-header bg-white border-0 pt-3 pb-0">
                    <h6 class="fw-bold text-primary"><i class="fas fa-phone me-2"></i>Informasi Kontak</h6>
                </div>
                <div class="card-body">
                    <div class="info-item d-flex align-items-start mb-3">
                        <div class="icon-box rounded-circle bg-success bg-opacity-10 me-3 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; min-width: 40px;">
                            <i class="fas fa-phone text-success"></i>
                        </div>
                        <div>
                            <small class="text-muted d-block">No. Telepon</small>
                            <span class="fw-semibold">
                                @if($siswa->no_telp)
                                    {{ $siswa->no_telp }}
                                @else
                                    <span class="text-muted">Belum diisi</span>
                                @endif
                            </span>
                        </div>
                    </div>
                    <div class="info-item d-flex align-items-start">
                        <div class="icon-box rounded-circle bg-danger bg-opacity-10 me-3 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; min-width: 40px;">
                            <i class="fas fa-map-marker-alt text-danger"></i>
                        </div>
                        <div>
                            <small class="text-muted d-block">Alamat</small>
                            <span class="fw-semibold">
                                @if($siswa->alamat)
                                    {{ $siswa->alamat }}
                                @else
                                    <span class="text-muted">Belum diisi</span>
                                @endif
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Card Alamat Lengkap --}}
            @if($siswa->rt || $siswa->rw || $siswa->dusun || $siswa->kecamatan)
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-0 pt-3 pb-0">
                    <h6 class="fw-bold text-primary"><i class="fas fa-map me-2"></i>Alamat Lengkap</h6>
                </div>
                <div class="card-body">
                    @if($siswa->rt || $siswa->rw)
                    <div class="mb-2">
                        <small class="text-muted d-block">RT / RW</small>
                        <span class="fw-semibold">{{ $siswa->rt ?? '-' }} / {{ $siswa->rw ?? '-' }}</span>
                    </div>
                    @endif
                    @if($siswa->dusun)
                    <div class="mb-2">
                        <small class="text-muted d-block">Dusun</small>
                        <span class="fw-semibold">{{ $siswa->dusun }}</span>
                    </div>
                    @endif
                    @if($siswa->kecamatan)
                    <div class="mb-2">
                        <small class="text-muted d-block">Kecamatan</small>
                        <span class="fw-semibold">{{ $siswa->kecamatan }}</span>
                    </div>
                    @endif
                    @if($siswa->jenis_tinggal)
                    <div class="mb-2">
                        <small class="text-muted d-block">Jenis Tinggal</small>
                        <span class="fw-semibold">{{ $siswa->jenis_tinggal }}</span>
                    </div>
                    @endif
                    @if($siswa->kode_pos)
                    <div>
                        <small class="text-muted d-block">Kode Pos</small>
                        <span class="fw-semibold">{{ $siswa->kode_pos }}</span>
                    </div>
                    @endif
                </div>
            </div>
            @endif
        </div>

        {{-- Kolom Data Detail --}}
        <div class="col-lg-8">
            {{-- Card: Data Orang Tua - Ayah --}}
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-header bg-white border-0 pt-3 pb-0">
                    <div class="d-flex justify-content-between align-items-center">
                        <h6 class="fw-bold text-primary"><i class="fas fa-user-friends me-2"></i>Data Orang Tua</h6>
                        @if(!$siswa->nama_ayah && !$siswa->nama_ibu)
                        <span class="badge bg-warning">Data belum lengkap</span>
                        @endif
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        {{-- Data Ayah --}}
                        <div class="col-md-6 mb-4">
                            <div class="parent-card p-3 rounded-3" style="background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);">
                                <div class="d-flex align-items-center mb-3">
                                    <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center me-2" style="width: 36px; height: 36px; min-width: 36px;">
                                        <i class="fas fa-male"></i>
                                    </div>
                                    <h6 class="mb-0 fw-bold text-primary">Data Ayah</h6>
                                </div>
                                <div class="row">
                                    <div class="col-12 mb-2">
                                        <small class="text-muted d-block">Nama Ayah</small>
                                        <span class="fw-semibold">{{ $siswa->nama_ayah ?? '<span class="text-muted">Belum diisi</span>' }}</span>
                                    </div>
                                    <div class="col-12 mb-2">
                                        <small class="text-muted d-block">NIK Ayah</small>
                                        <span class="fw-semibold">{{ $siswa->nik_ayah ?? '<span class="text-muted">Belum diisi</span>' }}</span>
                                    </div>
                                    <div class="col-6 mb-2">
                                        <small class="text-muted d-block">Tahun Lahir</small>
                                        <span class="fw-semibold">{{ $siswa->tahun_lahir_ayah ?? '<span class="text-muted">-</span>' }}</span>
                                    </div>
                                    <div class="col-6 mb-2">
                                        <small class="text-muted d-block">Pendidikan</small>
                                        <span class="fw-semibold">{{ $siswa->jenjang_pendidikan_ayah ?? '<span class="text-muted">-</span>' }}</span>
                                    </div>
                                    <div class="col-12">
                                        <small class="text-muted d-block">Pekerjaan</small>
                                        <span class="fw-semibold">{{ $siswa->pekerjaan_ayah ?? '<span class="text-muted">Belum diisi</span>' }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Data Ibu --}}
                        <div class="col-md-6 mb-4">
                            <div class="parent-card p-3 rounded-3" style="background: linear-gradient(135deg, #fce4ec 0%, #f8bbd9 100%);">
                                <div class="d-flex align-items-center mb-3">
                                    <div class="rounded-circle bg-pink text-white d-flex align-items-center justify-content-center me-2" style="width: 36px; height: 36px; min-width: 36px; background: #e91e63;">
                                        <i class="fas fa-female"></i>
                                    </div>
                                    <h6 class="mb-0 fw-bold" style="color: #e91e63;">Data Ibu</h6>
                                </div>
                                <div class="row">
                                    <div class="col-12 mb-2">
                                        <small class="text-muted d-block">Nama Ibu</small>
                                        <span class="fw-semibold">{{ $siswa->nama_ibu ?? '<span class="text-muted">Belum diisi</span>' }}</span>
                                    </div>
                                    <div class="col-12 mb-2">
                                        <small class="text-muted d-block">NIK Ibu</small>
                                        <span class="fw-semibold">{{ $siswa->nik_ibu ?? '<span class="text-muted">Belum diisi</span>' }}</span>
                                    </div>
                                    <div class="col-6 mb-2">
                                        <small class="text-muted d-block">Tahun Lahir</small>
                                        <span class="fw-semibold">{{ $siswa->tahun_lahir_ibu ?? '<span class="text-muted">-</span>' }}</span>
                                    </div>
                                    <div class="col-6 mb-2">
                                        <small class="text-muted d-block">Pendidikan</small>
                                        <span class="fw-semibold">{{ $siswa->jenjang_pendidikan_ibu ?? '<span class="text-muted">-</span>' }}</span>
                                    </div>
                                    <div class="col-12">
                                        <small class="text-muted d-block">Pekerjaan</small>
                                        <span class="fw-semibold">{{ $siswa->pekerjaan_ibu ?? '<span class="text-muted">Belum diisi</span>' }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Card: Data Pendukung --}}
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-header bg-white border-0 pt-3 pb-0">
                    <h6 class="fw-bold text-primary"><i class="fas fa-file-alt me-2"></i>Data Pendukung</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <div class="support-card p-3 rounded-3 text-center" style="background: #f8f9fa;">
                                <i class="fas fa-file text-secondary mb-2" style="font-size: 24px;"></i>
                                <small class="text-muted d-block">SKHUN</small>
                                <span class="fw-bold">{{ $siswa->shkun ?? '<span class="text-muted">-</span>' }}</span>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="support-card p-3 rounded-3 text-center" style="background: #f8f9fa;">
                                <i class="fas fa-hand-holding-usd text-success mb-2" style="font-size: 24px;"></i>
                                <small class="text-muted d-block">Penerima KPS</small>
                                <span class="fw-bold">{{ $siswa->penerima_kps ?? 'Tidak' }}</span>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="support-card p-3 rounded-3 text-center" style="background: #f8f9fa;">
                                <i class="fas fa-id-card text-info mb-2" style="font-size: 24px;"></i>
                                <small class="text-muted d-block">No. KPS</small>
                                <span class="fw-bold">{{ $siswa->no_kps ?? '<span class="text-muted">-</span>' }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Tombol Aksi --}}
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <a href="{{ route('admin.siswa.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-2"></i> Kembali ke Daftar
                        </a>
                        <div class="d-flex gap-2">
                            <a href="{{ route('admin.siswa.edit', $siswa->id) }}" class="btn btn-warning">
                                <i class="fas fa-edit me-2"></i> Edit Data
                            </a>
                            <form action="{{ route('admin.siswa.destroy', $siswa->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger" onclick="return confirm('Yakin hapus data siswa ini? Data yang dihapus tidak dapat dikembalikan.')">
                                    <i class="fas fa-trash me-2"></i> Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .profile-header {
        box-shadow: 0 20px 40px rgba(30, 60, 114, 0.3);
    }

    .badge-kelas {
        background: rgba(255, 255, 255, 0.25);
        color: white;
        padding: 8px 20px;
        border-radius: 25px;
        font-size: 0.9rem;
        font-weight: 600;
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.3);
    }

    .card {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .card:hover {
        transform: translateY(-2px);
    }

    .info-item .icon-box {
        transition: transform 0.2s ease;
    }

    .info-item:hover .icon-box {
        transform: scale(1.1);
    }

    .parent-card {
        transition: transform 0.2s ease;
    }

    .parent-card:hover {
        transform: scale(1.02);
    }

    .support-card {
        transition: all 0.2s ease;
    }

    .support-card:hover {
        background: #e9ecef !important;
        transform: translateY(-3px);
    }

    .btn {
        padding: 10px 20px;
        border-radius: 8px;
        font-weight: 600;
        transition: all 0.2s ease;
    }

    .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }

    .btn-secondary {
        background: #6c757d;
        border: none;
    }

    .btn-secondary:hover {
        background: #5a6268;
    }

    .btn-warning {
        background: #ffc107;
        border: none;
        color: #212529;
    }

    .btn-warning:hover {
        background: #e0a800;
    }

    .btn-danger {
        background: #dc3545;
        border: none;
    }

    .btn-danger:hover {
        background: #c82333;
    }

    h6 {
        font-size: 0.95rem;
    }

    .fw-semibold {
        font-weight: 500;
    }
</style>
@endsection

