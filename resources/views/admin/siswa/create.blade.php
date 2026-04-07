{{-- 
    =================================================================
    Halaman Tambah Siswa Admin - SMPN KUTIME
    Form untuk menambahkan data siswa baru
    =================================================================
--}}

@extends('layouts.admin')

@section('title', 'Tambah Siswa')

@section('content')
<div class="container-fluid p-0">

    {{-- Header --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="dashboard-header p-4 rounded-4" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h2 class="fw-bold text-white mb-1">
                            <i class="fas fa-user-plus me-2"></i>Tambah Siswa Baru
                        </h2>
                        <p class="text-white-50 mb-0">
                            Isi form di bawah untuk menambahkan data siswa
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

    <form action="{{ route('admin.siswa.store') }}" method="POST">
        @csrf

        {{-- Card: Data Utama --}}
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-id-card me-2"></i>Data Utama</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">NIS <span class="text-danger">*</span></label>
                        <input type="text" name="nis" id="nis" class="form-control" required placeholder="Contoh: 12345">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">NIK</label>
                        <input type="text" name="nik" id="nik" class="form-control" maxlength="20" placeholder="Nomor Induk Kependudukan">
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" name="nama" id="nama" class="form-control" required placeholder="Nama siswa">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Jenis Kelamin</label>
                        <select name="jk" id="jk" class="form-select">
                            <option value="">Pilih Jenis Kelamin</option>
                            <option value="L">Laki-laki</option>
                            <option value="P">Perempuan</option>
                        </select>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tempat Lahir</label>
                        <input type="text" name="tempat_lahir" id="tempat_lahir" class="form-control" placeholder="Kota lahir">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tanggal Lahir</label>
                        <input type="date" name="tgl_lahir" id="tgl_lahir" class="form-control">
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Agama</label>
                        <select name="agama" id="agama" class="form-select">
                            <option value="">Pilih Agama</option>
                            <option value="Islam">Islam</option>
                            <option value="Kristen">Kristen</option>
                            <option value="Katholik">Katholik</option>
                            <option value="Hindu">Hindu</option>
                            <option value="Budha">Budha</option>
                            <option value="Konghucu">Konghucu</option>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Kelas</label>
                        <select name="kelas_id" id="kelas_id" class="form-select">
                            <option value="">Pilih Kelas</option>
                            @foreach(\App\Models\Kelas::all() as $kelas)
                            <option value="{{ $kelas->id }}">{{ $kelas->nama }}</option>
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
                    <textarea name="alamat" id="alamat" class="form-control" rows="2" placeholder="Jl. ..."></textarea>
                </div>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">RT</label>
                        <input type="text" name="rt" id="rt" class="form-control" maxlength="10" placeholder="001">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">RW</label>
                        <input type="text" name="rw" id="rw" class="form-control" maxlength="10" placeholder="001">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Kode Pos</label>
                        <input type="text" name="kode_pos" id="kode_pos" class="form-control" maxlength="10" placeholder="902xx">
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Dusun</label>
                        <input type="text" name="dusun" id="dusun" class="form-control" placeholder="Nama dusun">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Kecamatan</label>
                        <input type="text" name="kecamatan" id="kecamatan" class="form-control" placeholder="Nama kecamatan">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Jenis Tinggal</label>
                        <select name="jenis_tinggal" id="jenis_tinggal" class="form-select">
                            <option value="">Pilih Jenis Tinggal</option>
                            <option value="Bersama Orang Tua">Bersama Orang Tua</option>
                            <option value="Wali">Wali</option>
                            <option value="Kost">Kost</option>
                            <option value="Asrama">Asrama</option>
                            <option value="Lainnya">Lainnya</option>
                        </select>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Jalan Transportasi</label>
                    <input type="text" name="jalan_transportasi" id="jalan_transportasi" class="form-control" placeholder="Contoh: Angkot, Sepeda, Jalan Kaki, dll">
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
                        <input type="text" name="no_telp" id="no_telp" class="form-control" placeholder="08xxxxxxxxxx">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">SKHUN</label>
                        <input type="text" name="shkun" id="shkun" class="form-control" placeholder="Nomor SKHUN">
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Penerima KPS</label>
                        <select name="penerima_kps" id="penerima_kps" class="form-select">
                            <option value="Tidak">Tidak</option>
                            <option value="Ya">Ya</option>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3" id="kps_field" style="display: none;">
                        <label class="form-label">No. KPS</label>
                        <input type="text" name="no_kps" id="no_kps" class="form-control" placeholder="Nomor KPS">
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
                        <input type="text" name="nama_ayah" id="nama_ayah" class="form-control" placeholder="Nama lengkap ayah">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">NIK Ayah</label>
                        <input type="text" name="nik_ayah" id="nik_ayah" class="form-control" maxlength="20" placeholder="NIK ayah">
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Tahun Lahir Ayah</label>
                        <input type="number" name="tahun_lahir_ayah" id="tahun_lahir_ayah" class="form-control" min="1950" max="2020" placeholder="1980">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Jenjang Pendidikan Ayah</label>
                        <select name="jenjang_pendidikan_ayah" id="jenjang_pendidikan_ayah" class="form-select">
                            <option value="">Pilih</option>
                            <option value="Tidak Sekolah">Tidak Sekolah</option>
                            <option value="SD/Sederajat">SD/Sederajat</option>
                            <option value="SMP/Sederajat">SMP/Sederajat</option>
                            <option value="SMA/Sederajat">SMA/Sederajat</option>
                            <option value="D1">D1</option>
                            <option value="D2">D2</option>
                            <option value="D3">D3</option>
                            <option value="D4/S1">D4/S1</option>
                            <option value="S2">S2</option>
                            <option value="S3">S3</option>
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Pekerjaan Ayah</label>
                        <input type="text" name="pekerjaan_ayah" id="pekerjaan_ayah" class="form-control" placeholder="Pekerjaan ayah">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Pendapatan Ayah (per bulan)</label>
                    <input type="number" name="pendapatan_ayah" id="pendapatan_ayah" class="form-control" placeholder="Contoh: 3000000">
                </div>

                <hr class="my-4">

                {{-- Data Ibu --}}
                <h6 class="text-muted mb-3"><i class="fas fa-user mr-2"></i><strong>Data Ibu</strong></h6>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nama Ibu</label>
                        <input type="text" name="nama_ibu" id="nama_ibu" class="form-control" placeholder="Nama lengkap ibu">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">NIK Ibu</label>
                        <input type="text" name="nik_ibu" id="nik_ibu" class="form-control" maxlength="20" placeholder="NIK ibu">
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Tahun Lahir Ibu</label>
                        <input type="number" name="tahun_lahir_ibu" id="tahun_lahir_ibu" class="form-control" min="1950" max="2020" placeholder="1985">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Jenjang Pendidikan Ibu</label>
                        <select name="jenjang_pendidikan_ibu" id="jenjang_pendidikan_ibu" class="form-select">
                            <option value="">Pilih</option>
                            <option value="Tidak Sekolah">Tidak Sekolah</option>
                            <option value="SD/Sederajat">SD/Sederajat</option>
                            <option value="SMP/Sederajat">SMP/Sederajat</option>
                            <option value="SMA/Sederajat">SMA/Sederajat</option>
                            <option value="D1">D1</option>
                            <option value="D2">D2</option>
                            <option value="D3">D3</option>
                            <option value="D4/S1">D4/S1</option>
                            <option value="S2">S2</option>
                            <option value="S3">S3</option>
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Pekerjaan Ibu</label>
                        <input type="text" name="pekerjaan_ibu" id="pekerjaan_ibu" class="form-control" placeholder="Pekerjaan ibu">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Pendapatan Ibu (per bulan)</label>
                    <input type="number" name="pendapatan_ibu" id="pendapatan_ibu" class="form-control" placeholder="Contoh: 3000000">
                </div>
            </div>
        </div>

        {{-- Tombol Simpan --}}
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <a href="{{ route('admin.siswa.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times me-1"></i> Batal
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i> Simpan Data Siswa
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>

<style>
    .dashboard-header {
        box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
    }

    .card-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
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
        border-color: #667eea;
        box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
    }

    .btn-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        padding: 10px 25px;
        border-radius: 8px;
        font-weight: 600;
    }

    .btn-primary:hover {
        background: linear-gradient(135deg, #5a6fd6 0%, #5e3d87 100%);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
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

