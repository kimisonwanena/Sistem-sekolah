{{-- 
    =================================================================
    Halaman Edit Siswa Admin - SMPN KUTIME
    Form untuk mengedit data siswa
    =================================================================
--}}

@extends('layouts.admin')

@section('title', 'Edit Siswa')

@section('content')
<div class="container-fluid p-0">

    {{-- Header --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="dashboard-header p-4 rounded-4" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h2 class="fw-bold text-white mb-1">
                            <i class="fas fa-user-edit me-2"></i>Edit Data Siswa
                        </h2>
                        <p class="text-white-50 mb-0">
                            Edit data siswa: {{ $siswa->nama }}
                        </p>
                    </div>
                    <div class="col-md-4 text-md-end">
                        <a href="{{ route('admin.siswa.index') }}" class="btn btn-light">
                            <i class="fas fa-arrow-left me-1"></i> Kembali
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <form action="{{ route('admin.siswa.update', $siswa->id) }}" method="POST">
        @csrf
        @method('PUT')

        {{-- Card: Data Utama --}}
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-id-card me-2"></i>Data Utama</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">NIS <span class="text-danger">*</span></label>
                        <input type="text" name="nis" id="nis" class="form-control" value="{{ $siswa->nis }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">NIK</label>
                        <input type="text" name="nik" id="nik" class="form-control" value="{{ $siswa->nik }}" maxlength="20">
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" name="nama" id="nama" class="form-control" value="{{ $siswa->nama }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Jenis Kelamin</label>
                        <select name="jk" id="jk" class="form-select">
                            <option value="">Pilih Jenis Kelamin</option>
                            <option value="L" {{ $siswa->jk == 'L' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="P" {{ $siswa->jk == 'P' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tempat Lahir</label>
                        <input type="text" name="tempat_lahir" id="tempat_lahir" class="form-control" value="{{ $siswa->tempat_lahir }}">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tanggal Lahir</label>
                        <input type="date" name="tgl_lahir" id="tgl_lahir" class="form-control" value="{{ $siswa->tgl_lahir }}">
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Agama</label>
                        <select name="agama" id="agama" class="form-select">
                            <option value="">Pilih Agama</option>
                            <option value="Islam" {{ $siswa->agama == 'Islam' ? 'selected' : '' }}>Islam</option>
                            <option value="Kristen" {{ $siswa->agama == 'Kristen' ? 'selected' : '' }}>Kristen</option>
                            <option value="Katholik" {{ $siswa->agama == 'Katholik' ? 'selected' : '' }}>Katholik</option>
                            <option value="Hindu" {{ $siswa->agama == 'Hindu' ? 'selected' : '' }}>Hindu</option>
                            <option value="Budha" {{ $siswa->agama == 'Budha' ? 'selected' : '' }}>Budha</option>
                            <option value="Konghucu" {{ $siswa->agama == 'Konghucu' ? 'selected' : '' }}>Konghucu</option>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Kelas</label>
                        <select name="kelas_id" id="kelas_id" class="form-select">
                            <option value="">Pilih Kelas</option>
                            @foreach(\App\Models\Kelas::all() as $kelas)
                            <option value="{{ $kelas->id }}" {{ $siswa->kelas_id == $kelas->id ? 'selected' : '' }}>{{ $kelas->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
        </div>

        {{-- Card: Alamat --}}
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-map-marker-alt me-2"></i>Alamat</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label">Alamat Jalan</label>
                    <textarea name="alamat" id="alamat" class="form-control" rows="2">{{ $siswa->alamat }}</textarea>
                </div>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">RT</label>
                        <input type="text" name="rt" id="rt" class="form-control" value="{{ $siswa->rt }}" maxlength="10">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">RW</label>
                        <input type="text" name="rw" id="rw" class="form-control" value="{{ $siswa->rw }}" maxlength="10">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Kode Pos</label>
                        <input type="text" name="kode_pos" id="kode_pos" class="form-control" value="{{ $siswa->kode_pos }}" maxlength="10">
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Dusun</label>
                        <input type="text" name="dusun" id="dusun" class="form-control" value="{{ $siswa->dusun }}">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Kecamatan</label>
                        <input type="text" name="kecamatan" id="kecamatan" class="form-control" value="{{ $siswa->kecamatan }}">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Jenis Tinggal</label>
                        <select name="jenis_tinggal" id="jenis_tinggal" class="form-select">
                            <option value="">Pilih Jenis Tinggal</option>
                            <option value="Bersama Orang Tua" {{ $siswa->jenis_tinggal == 'Bersama Orang Tua' ? 'selected' : '' }}>Bersama Orang Tua</option>
                            <option value="Wali" {{ $siswa->jenis_tinggal == 'Wali' ? 'selected' : '' }}>Wali</option>
                            <option value="Kost" {{ $siswa->jenis_tinggal == 'Kost' ? 'selected' : '' }}>Kost</option>
                            <option value="Asrama" {{ $siswa->jenis_tinggal == 'Asrama' ? 'selected' : '' }}>Asrama</option>
                            <option value="Lainnya" {{ $siswa->jenis_tinggal == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                        </select>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Jalan Transportasi</label>
                    <input type="text" name="jalan_transportasi" id="jalan_transportasi" class="form-control" value="{{ $siswa->jalan_transportasi }}">
                </div>
            </div>
        </div>

        {{-- Card: Kontak & Data Pendukung --}}
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-phone me-2"></i>Kontak & Data Pendukung</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">No. HP</label>
                        <input type="text" name="no_telp" id="no_telp" class="form-control" value="{{ $siswa->no_telp }}">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">SKHUN</label>
                        <input type="text" name="shkun" id="shkun" class="form-control" value="{{ $siswa->shkun }}">
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Penerima KPS</label>
                        <select name="penerima_kps" id="penerima_kps" class="form-select">
                            <option value="Tidak" {{ $siswa->penerima_kps == 'Tidak' ? 'selected' : '' }}>Tidak</option>
                            <option value="Ya" {{ $siswa->penerima_kps == 'Ya' ? 'selected' : '' }}>Ya</option>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3" id="kps_field" style="{{ $siswa->penerima_kps == 'Ya' ? 'display: block;' : 'display: none;' }}">
                        <label class="form-label">No. KPS</label>
                        <input type="text" name="no_kps" id="no_kps" class="form-control" value="{{ $siswa->no_kps }}">
                    </div>
                </div>
            </div>
        </div>

        {{-- Card: Data Orang Tua --}}
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-users me-2"></i>Data Orang Tua</h5>
            </div>
            <div class="card-body">
                {{-- Data Ayah --}}
                <h6 class="text-muted mb-3"><i class="fas fa-user mr-2"></i><strong>Data Ayah</strong></h6>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nama Ayah</label>
                        <input type="text" name="nama_ayah" id="nama_ayah" class="form-control" value="{{ $siswa->nama_ayah }}">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">NIK Ayah</label>
                        <input type="text" name="nik_ayah" id="nik_ayah" class="form-control" value="{{ $siswa->nik_ayah }}" maxlength="20">
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Tahun Lahir Ayah</label>
                        <input type="number" name="tahun_lahir_ayah" id="tahun_lahir_ayah" class="form-control" value="{{ $siswa->tahun_lahir_ayah }}" min="1950" max="2020">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Jenjang Pendidikan Ayah</label>
                        <select name="jenjang_pendidikan_ayah" id="jenjang_pendidikan_ayah" class="form-select">
                            <option value="">Pilih</option>
                            <option value="Tidak Sekolah" {{ $siswa->jenjang_pendidikan_ayah == 'Tidak Sekolah' ? 'selected' : '' }}>Tidak Sekolah</option>
                            <option value="SD/Sederajat" {{ $siswa->jenjang_pendidikan_ayah == 'SD/Sederajat' ? 'selected' : '' }}>SD/Sederajat</option>
                            <option value="SMP/Sederajat" {{ $siswa->jenjang_pendidikan_ayah == 'SMP/Sederajat' ? 'selected' : '' }}>SMP/Sederajat</option>
                            <option value="SMA/Sederajat" {{ $siswa->jenjang_pendidikan_ayah == 'SMA/Sederajat' ? 'selected' : '' }}>SMA/Sederajat</option>
                            <option value="D1" {{ $siswa->jenjang_pendidikan_ayah == 'D1' ? 'selected' : '' }}>D1</option>
                            <option value="D2" {{ $siswa->jenjang_pendidikan_ayah == 'D2' ? 'selected' : '' }}>D2</option>
                            <option value="D3" {{ $siswa->jenjang_pendidikan_ayah == 'D3' ? 'selected' : '' }}>D3</option>
                            <option value="D4/S1" {{ $siswa->jenjang_pendidikan_ayah == 'D4/S1' ? 'selected' : '' }}>D4/S1</option>
                            <option value="S2" {{ $siswa->jenjang_pendidikan_ayah == 'S2' ? 'selected' : '' }}>S2</option>
                            <option value="S3" {{ $siswa->jenjang_pendidikan_ayah == 'S3' ? 'selected' : '' }}>S3</option>
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Pekerjaan Ayah</label>
                        <input type="text" name="pekerjaan_ayah" id="pekerjaan_ayah" class="form-control" value="{{ $siswa->pekerjaan_ayah }}">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Pendapatan Ayah (per bulan)</label>
                    <input type="number" name="pendapatan_ayah" id="pendapatan_ayah" class="form-control" value="{{ $siswa->pendapatan_ayah }}">
                </div>

                <hr class="my-4">

                {{-- Data Ibu --}}
                <h6 class="text-muted mb-3"><i class="fas fa-user mr-2"></i><strong>Data Ibu</strong></h6>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nama Ibu</label>
                        <input type="text" name="nama_ibu" id="nama_ibu" class="form-control" value="{{ $siswa->nama_ibu }}">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">NIK Ibu</label>
                        <input type="text" name="nik_ibu" id="nik_ibu" class="form-control" value="{{ $siswa->nik_ibu }}" maxlength="20">
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Tahun Lahir Ibu</label>
                        <input type="number" name="tahun_lahir_ibu" id="tahun_lahir_ibu" class="form-control" value="{{ $siswa->tahun_lahir_ibu }}" min="1950" max="2020">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Jenjang Pendidikan Ibu</label>
                        <select name="jenjang_pendidikan_ibu" id="jenjang_pendidikan_ibu" class="form-select">
                            <option value="">Pilih</option>
                            <option value="Tidak Sekolah" {{ $siswa->jenjang_pendidikan_ibu == 'Tidak Sekolah' ? 'selected' : '' }}>Tidak Sekolah</option>
                            <option value="SD/Sederajat" {{ $siswa->jenjang_pendidikan_ibu == 'SD/Sederajat' ? 'selected' : '' }}>SD/Sederajat</option>
                            <option value="SMP/Sederajat" {{ $siswa->jenjang_pendidikan_ibu == 'SMP/Sederajat' ? 'selected' : '' }}>SMP/Sederajat</option>
                            <option value="SMA/Sederajat" {{ $siswa->jenjang_pendidikan_ibu == 'SMA/Sederajat' ? 'selected' : '' }}>SMA/Sederajat</option>
                            <option value="D1" {{ $siswa->jenjang_pendidikan_ibu == 'D1' ? 'selected' : '' }}>D1</option>
                            <option value="D2" {{ $siswa->jenjang_pendidikan_ibu == 'D2' ? 'selected' : '' }}>D2</option>
                            <option value="D3" {{ $siswa->jenjang_pendidikan_ibu == 'D3' ? 'selected' : '' }}>D3</option>
                            <option value="D4/S1" {{ $siswa->jenjang_pendidikan_ibu == 'D4/S1' ? 'selected' : '' }}>D4/S1</option>
                            <option value="S2" {{ $siswa->jenjang_pendidikan_ibu == 'S2' ? 'selected' : '' }}>S2</option>
                            <option value="S3" {{ $siswa->jenjang_pendidikan_ibu == 'S3' ? 'selected' : '' }}>S3</option>
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Pekerjaan Ibu</label>
                        <input type="text" name="pekerjaan_ibu" id="pekerjaan_ibu" class="form-control" value="{{ $siswa->pekerjaan_ibu }}">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Pendapatan Ibu (per bulan)</label>
                    <input type="number" name="pendapatan_ibu" id="pendapatan_ibu" class="form-control" value="{{ $siswa->pendapatan_ibu }}">
                </div>
            </div>
        </div>

        {{-- Tombol Update --}}
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <a href="{{ route('admin.siswa.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times me-1"></i> Batal
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i> Update Data Siswa
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>

<style>
    .dashboard-header {
        box-shadow: 0 10px 30px rgba(245, 87, 108, 0.3);
    }

    .card-header {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%) !important;
        color: white;
        border-radius: 12px 12px 0 0 !important;
        padding: 15px 20px;
    }

    .card-header h5 {
        margin: 0;
        font-size: 1rem;
        font-weight: 600;
    }

    .form-label {
        font-weight: 500;
        color: #333;
        margin-bottom: 5px;
    }

    .form-control, .form-select {
        border-radius: 8px;
        border: 1px solid #e0e0e0;
        padding: 10px 15px;
    }

    .form-control:focus, .form-select:focus {
        border-color: #f5576c;
        box-shadow: 0 0 0 0.2rem rgba(245, 87, 108, 0.25);
    }

    .btn-primary {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        border: none;
        padding: 10px 25px;
        border-radius: 8px;
        font-weight: 600;
    }

    .btn-primary:hover {
        background: linear-gradient(135deg, #d881f0 0%, #d93e55 100%);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(245, 87, 108, 0.4);
    }

    .btn-secondary {
        background: #6c757d;
        border: none;
        padding: 10px 25px;
        border-radius: 8px;
        font-weight: 600;
    }

    .btn-secondary:hover {
        background: #5a6268;
    }
</style>

@section('scripts')
<script>
    document.getElementById('penerima_kps').addEventListener('change', function() {
        const kpsField = document.getElementById('kps_field');
        if (this.value === 'Ya') {
            kpsField.style.display = 'block';
        } else {
            kpsField.style.display = 'none';
            document.getElementById('no_kps').value = '';
        }
    });
</script>
@endsection
@endsection

