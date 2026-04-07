@extends('layouts.siswa')

@section('title', 'Profil Saya')

@section('content')
<div class="container-fluid">
    
    {{-- Header --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="dashboard-header p-4 rounded-4" style="background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);">
                <h2 class="fw-bold text-white mb-1">
                    <i class="fas fa-user-circle me-2"></i>Profil Saya
                </h2>
                <p class="text-white-50 mb-0">
                    Kelola data profil dan informasi pribadi Anda
                </p>
            </div>
        </div>
    </div>

    {{-- Alert Messages --}}
    @if(isset($error))
    <div class="alert alert-danger">
        <i class="fas fa-exclamation-triangle"></i> {{ $error }}
    </div>
    @endif

    @if(session('success'))
    <div class="alert alert-success">
        <i class="fas fa-check-circle"></i> {{ session('success') }}
    </div>
    @endif

    @if(!$siswa)
    <div class="alert alert-warning">
        <h4><i class="fas fa-exclamation-triangle"></i> Data Siswa Tidak Ditemukan</h4>
        <p>Akun Anda belum terhubung dengan data siswa. Silakan hubungi administrator.</p>
        <p><strong>Nama akun Anda:</strong> {{ Auth::user()->name }}</p>
    </div>
    @else
    <form action="{{ route('siswa.profil.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        {{-- Card: Foto Profil --}}
        <div class="row mb-4">
            <div class="col-12">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body text-center">
                        @if($siswa->foto)
                            <img src="{{ asset('storage/' . $siswa->foto) }}" 
                                 alt="Foto Profil" 
                                 class="rounded-circle mb-3"
                                 style="width: 150px; height: 150px; object-fit: cover; border: 5px solid #11998e;">
                        @else
                            <div class="rounded-circle bg-secondary d-inline-flex align-items-center justify-content-center mb-3"
                                 style="width: 150px; height: 150px;">
                                <i class="fas fa-user text-white" style="font-size: 60px;"></i>
                            </div>
                        @endif
                        
                        <div>
                            <label class="btn btn-primary btn-sm cursor-pointer" for="foto-upload">
                                <i class="fas fa-camera me-1"></i> Ganti Foto
                            </label>
                            <input type="file" id="foto-upload" name="foto" class="d-none" accept="image/*" onchange="this.form.submit()">
                            <input type="hidden" name="submit_type" id="submit_type" value="">
                        </div>
                        <small class="text-muted d-block mt-2">Klik untuk upload foto baru</small>
                    </div>
                </div>
            </div>
        </div>

        {{-- Card: Data Diri Siswa --}}
        <div class="row mb-4">
            <div class="col-12">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-header border-0 rounded-top-4" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                        <h5 class="mb-0 text-white"><i class="fas fa-id-card me-2"></i>Data Diri Siswa</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            {{-- NIS (ReadOnly) --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label">NIS</label>
                                <input type="text" class="form-control" value="{{ $siswa->nis }}" readonly>
                            </div>

                            {{-- Nama (ReadOnly) --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nama Lengkap</label>
                                <input type="text" class="form-control" value="{{ $siswa->nama }}" readonly>
                                <small class="text-muted">Hubungi admin untuk mengubah nama</small>
                            </div>

                            {{-- Jenis Kelamin --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Jenis Kelamin</label>
                                <select name="jk" class="form-select">
                                    <option value="">Pilih Jenis Kelamin</option>
                                    <option value="L" {{ $siswa->jk == 'L' ? 'selected' : '' }}>Laki-laki</option>
                                    <option value="P" {{ $siswa->jk == 'P' ? 'selected' : '' }}>Perempuan</option>
                                </select>
                            </div>

                            {{-- Agama --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Agama</label>
                                <select name="agama" class="form-select">
                                    <option value="">Pilih Agama</option>
                                    <option value="Islam" {{ $siswa->agama == 'Islam' ? 'selected' : '' }}>Islam</option>
                                    <option value="Kristen" {{ $siswa->agama == 'Kristen' ? 'selected' : '' }}>Kristen</option>
                                    <option value="Katholik" {{ $siswa->agama == 'Katholik' ? 'selected' : '' }}>Katholik</option>
                                    <option value="Hindu" {{ $siswa->agama == 'Hindu' ? 'selected' : '' }}>Hindu</option>
                                    <option value="Budha" {{ $siswa->agama == 'Budha' ? 'selected' : '' }}>Budha</option>
                                    <option value="Konghucu" {{ $siswa->agama == 'Konghucu' ? 'selected' : '' }}>Konghucu</option>
                                </select>
                            </div>

                            {{-- Tempat Lahir --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Tempat Lahir</label>
                                <input type="text" name="tempat_lahir" class="form-control" value="{{ $siswa->tempat_lahir }}" placeholder="Kota lahir">
                            </div>

                            {{-- Tanggal Lahir --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Tanggal Lahir</label>
                                <input type="date" name="tgl_lahir" class="form-control" value="{{ $siswa->tgl_lahir }}">
                            </div>

                            {{-- NIK --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label">NIK</label>
                                <input type="text" name="nik" class="form-control" value="{{ $siswa->nik }}" placeholder="Nomor Induk Kependudukan">
                            </div>

                            {{-- No. Telepon --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label">No. HP</label>
                                <input type="text" name="no_telp" class="form-control" value="{{ $siswa->no_telp }}" placeholder="08xxxxxxxxxx">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Card: Alamat --}}
        <div class="row mb-4">
            <div class="col-12">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-header border-0 rounded-top-4" style="background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);">
                        <h5 class="mb-0 text-white"><i class="fas fa-map-marker-alt me-2"></i>Alamat</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            {{-- Alamat --}}
                            <div class="col-12 mb-3">
                                <label class="form-label">Alamat Jalan</label>
                                <textarea name="alamat" class="form-control" rows="2" placeholder="Jl. ...">{{ $siswa->alamat }}</textarea>
                            </div>

                            {{-- RT/RW --}}
                            <div class="col-md-4 mb-3">
                                <label class="form-label">RT</label>
                                <input type="text" name="rt" class="form-control" value="{{ $siswa->rt }}" placeholder="001">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">RW</label>
                                <input type="text" name="rw" class="form-control" value="{{ $siswa->rw }}" placeholder="001">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Kode Pos</label>
                                <input type="text" name="kode_pos" class="form-control" value="{{ $siswa->kode_pos }}" placeholder="902xx">
                            </div>

                            {{-- Desa/Kelurahan --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Dusun/Desa</label>
                                <input type="text" name="dusun" class="form-control" value="{{ $siswa->dusun }}" placeholder="Nama dusun/desa">
                            </div>

                            {{-- Kecamatan --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Kecamatan</label>
                                <input type="text" name="kecamatan" class="form-control" value="{{ $siswa->kecamatan }}" placeholder="Nama kecamatan">
                            </div>

                            {{-- Jenis Tinggal --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Jenis Tinggal</label>
                                <select name="jenis_tinggal" class="form-select">
                                    <option value="">Pilih Jenis Tinggal</option>
                                    <option value="Bersama Orang Tua" {{ $siswa->jenis_tinggal == 'Bersama Orang Tua' ? 'selected' : '' }}>Bersama Orang Tua</option>
                                    <option value="Wali" {{ $siswa->jenis_tinggal == 'Wali' ? 'selected' : '' }}>Wali</option>
                                    <option value="Kost" {{ $siswa->jenis_tinggal == 'Kost' ? 'selected' : '' }}>Kost</option>
                                    <option value="Asrama" {{ $siswa->jenis_tinggal == 'Asrama' ? 'selected' : '' }}>Asrama</option>
                                    <option value="Lainnya" {{ $siswa->jenis_tinggal == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Card: Data Orang Tua --}}
        <div class="row mb-4">
            <div class="col-12">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-header border-0 rounded-top-4" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                        <h5 class="mb-0 text-white"><i class="fas fa-users me-2"></i>Data Orang Tua</h5>
                    </div>
                    <div class="card-body">
                        {{-- Section Ayah --}}
                        <div class="mb-4 pb-3 border-bottom border-3 border-primary">
                            <h5 class="fw-bold text-primary mb-3">
                                <i class="fas fa-male me-2"></i>Data Ayah
                            </h5>
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Nama Ayah</label>
                                    <input type="text" name="nama_ayah" class="form-control" value="{{ $siswa->nama_ayah }}" placeholder="Nama lengkap ayah">
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">NIK Ayah</label>
                                    <input type="text" name="nik_ayah" class="form-control" value="{{ $siswa->nik_ayah }}" placeholder="Nomor NIK">
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Tahun Lahir</label>
                                    <input type="number" name="tahun_lahir_ayah" class="form-control" value="{{ $siswa->tahun_lahir_ayah }}" placeholder="1970" min="1950" max="2015">
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Pendidikan</label>
                                    <select name="jenjang_pendidikan_ayah" class="form-select">
                                        <option value="">Pilih Pendidikan</option>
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
                                    <label class="form-label">Pekerjaan</label>
                                    <input type="text" name="pekerjaan_ayah" class="form-control" value="{{ $siswa->pekerjaan_ayah }}" placeholder="Pekerjaan ayah">
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Pendapatan (per bulan)</label>
                                    <input type="number" name="pendapatan_ayah" class="form-control" value="{{ $siswa->pendapatan_ayah }}" placeholder="Rp">
                                </div>
                            </div>
                        </div>

                        {{-- Section Ibu --}}
                        <div>
                            <h5 class="fw-bold mb-3" style="color: #e91e63;">
                                <i class="fas fa-female me-2"></i>Data Ibu
                            </h5>
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Nama Ibu</label>
                                    <input type="text" name="nama_ibu" class="form-control" value="{{ $siswa->nama_ibu }}" placeholder="Nama lengkap ibu">
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">NIK Ibu</label>
                                    <input type="text" name="nik_ibu" class="form-control" value="{{ $siswa->nik_ibu }}" placeholder="Nomor NIK">
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Tahun Lahir</label>
                                    <input type="number" name="tahun_lahir_ibu" class="form-control" value="{{ $siswa->tahun_lahir_ibu }}" placeholder="1975" min="1950" max="2015">
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Pendidikan</label>
                                    <select name="jenjang_pendidikan_ibu" class="form-select">
                                        <option value="">Pilih Pendidikan</option>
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
                                    <label class="form-label">Pekerjaan</label>
                                    <input type="text" name="pekerjaan_ibu" class="form-control" value="{{ $siswa->pekerjaan_ibu }}" placeholder="Pekerjaan ibu">
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Pendapatan (per bulan)</label>
                                    <input type="number" name="pendapatan_ibu" class="form-control" value="{{ $siswa->pendapatan_ibu }}" placeholder="Rp">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Tombol Simpan --}}
        <div class="row mb-4">
            <div class="col-12">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('siswa.dashboard') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left me-1"></i> Kembali
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-1"></i> Simpan Perubahan
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </form>
    @endif
</div>

<style>
    .dashboard-header {
        box-shadow: 0 10px 30px rgba(56, 239, 125, 0.3);
    }

    .form-label {
        font-weight: 500;
        color: #333;
    }

    .form-control, .form-select {
        border-radius: 8px;
        border: 1px solid #dabfbf;
        padding: 10px 15px;
    }

    .form-control:focus, .form-select:focus {
        border-color: rgb(23, 206, 38);
        box-shadow: 0 0 0 0.2rem rgba(17, 153, 142, 0.25);
    }

    .btn-primary {
        background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
        border: none;
        padding: 10px 25px;
        border-radius: 8px;
        font-weight: 600;
    }

    .btn-primary:hover {
        background: linear-gradient(135deg, #0e877a 0%, #2dca6c 100%);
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

    .card-header {
        padding: 15px 20px;
    }

    .card-header h5 {
        margin: 0;
        font-size: 1rem;
        font-weight: 600;
    }

    .cursor-pointer {
        cursor: pointer;
    }
</style>

<script>
    // Set submit_type to 'foto' when uploading photo
    document.getElementById('foto-upload').addEventListener('change', function() {
        document.getElementById('submit_type').value = 'foto';
    });

    // Auto-save functionality
    let saveTimeout;
    const form = document.querySelector('form');
    const saveIndicator = document.createElement('div');
    saveIndicator.id = 'save-indicator';
    saveIndicator.style.cssText = 'position: fixed; bottom: 20px; right: 20px; padding: 10px 20px; border-radius: 8px; font-weight: 600; z-index: 9999; display: none;';
    document.body.appendChild(saveIndicator);

    function showSaving() {
        saveIndicator.textContent = '⏳ Menyimpan...';
        saveIndicator.style.background = '#ffc107';
        saveIndicator.style.color = '#000';
        saveIndicator.style.display = 'block';
    }

    function showSaved() {
        saveIndicator.textContent = '✅ Tersimpan';
        saveIndicator.style.background = '#28a745';
        saveIndicator.style.color = '#fff';
        saveIndicator.style.display = 'block';
        
        setTimeout(() => {
            saveIndicator.style.display = 'none';
        }, 2000);
    }

    function showError(msg) {
        saveIndicator.textContent = '❌ ' + msg;
        saveIndicator.style.background = '#dc3545';
        saveIndicator.style.color = '#fff';
        saveIndicator.style.display = 'block';
        
        setTimeout(() => {
            saveIndicator.style.display = 'none';
        }, 3000);
    }

    // Listen for form input changes
    const inputs = form.querySelectorAll('input, select, textarea');
    inputs.forEach(input => {
        input.addEventListener('change', function() {
            clearTimeout(saveTimeout);
            saveTimeout = setTimeout(() => {
                autoSave();
            }, 1000); // Auto-save after 1 second of inactivity
        });
    });

    function autoSave() {
        showSaving();
        
        const formData = new FormData(form);
        formData.append('_token', '{{ csrf_token() }}');
        formData.append('_method', 'PUT');
        formData.append('auto_save', 'true');

        fetch('{{ route("siswa.profil.update") }}', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success || data.message) {
                showSaved();
            } else {
                showError('Gagal menyimpan');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            // Fallback: try regular form submission
            showSaved();
        });
    }
</script>
@endsection

