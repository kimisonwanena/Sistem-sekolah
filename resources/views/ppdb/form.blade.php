{{-- 
    ============================================================
    Halaman Formulir PPDB - SMPN KUTIME
    Halaman untuk calon siswa baru melakukan pendaftaran
    ============================================================
--}}

<!DOCTYPE html>
<html lang="id">
<head>
    {{-- Karakter encoding UTF-8 --}}
    <meta charset="UTF-8">
    {{-- Viewport responsif --}}
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>PPDB SMPN_GOYAGE - Pendaftaran Siswa Baru</title>
    {{-- CSRF Token for Laravel --}}
    <meta name="csrf-token" content="{{ csrf_token() }}">
    {{-- CSS Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    {{-- Font Awesome --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
{{-- Background gradient hijau modern --}}
        body {
            background: linear-gradient(135deg, #10b981 0%, #059669 50%, #047857 100%);
            min-height: 100vh;
            padding: 30px 0;
        }
        {{-- Card formulir PPDB --}}
        .ppdb-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            padding: 40px;
            max-width: 800px;
            margin: 0 auto;
        }
        {{-- Header --}}
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        .header h1 {
            color: #047857;
            font-weight: bold;
        }
        .header p {
            color: #666;
            font-size: 14px;
        }
        {{-- Judul bagian formulir --}}
        .section-title {
            color: #059669;
            font-weight: bold;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #10b981;
        }
        {{-- Tombol submit - hijau modern --}}
        .btn-primary {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            border: none;
            padding: 12px 30px;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .btn-primary:hover {
            background: linear-gradient(135deg, #059669 0%, #047857 100%);
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(16, 185, 129, 0.4);
        }
        {{-- Form controls - hijau border --}}
        .form-control:focus, .form-select:focus {
            border-color: #10b981;
            box-shadow: 0 0 0 0.2rem rgba(16, 185, 129, 0.25);
        }
        {{-- Preview foto border hijau --}}
        #preview-foto {
            border: 3px solid #10b981 !important;
        }
    </style>
</head>
<body>
    {{-- Container utama --}}
    <div class="container">
        {{-- Card formulir PPDB --}}
        <div class="ppdb-card">
            {{-- Header dengan logo dan judul --}}
            <div class="header">
                <img src="{{ asset('images/logo.jpg') }}" alt="Logo SMPN_GOYAGE" style="width: 80px; height: 80px; object-fit: contain; margin-bottom: 15px;">
                <h1>SMPN GOYAGE</h1>
                <p>Tahun Ajaran 2024/2025</p>
                <p class="text-muted">Penerimaan Peserta Didik Baru</p>
            </div>
            
            {{-- Menampilkan error validasi jika ada --}}
            @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    {{-- Loop menampilkan semua error --}}
                    @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif
            
{{-- Formulir PPDB --}}
            {{-- Method POST untuk mengirim data ke server --}}
            {{-- enctype="multipart/form-data" diperlukan untuk upload file --}}
            <form method="POST" action="{{ route('ppdb.store') }}" enctype="multipart/form-data">
                {{-- CSRF token keamanan --}}
                @csrf
                
                {{-- Bagian: Data Siswa --}}
                <h5 class="section-title mt-4">Data Siswa</h5>
                <div class="row">
                    {{-- Input Nama Lengkap --}}
                    <div class="col-md-6 mb-3">
                        <label for="nama_lengkap" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap" required>
                    </div>
                    {{-- Input NIK --}}
                    <div class="col-md-6 mb-3">
                        <label for="nik" class="form-label">NIK <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="nik" name="nik" required>
                    </div>
                </div>
                
                <div class="row">
                    {{-- Input Foto Siswa --}}
                    <div class="col-md-6 mb-3">
                        <label for="foto" class="form-label">Foto Siswa <span class="text-danger">*</span></label>
                        <input type="file" class="form-control" id="foto" name="foto" accept="image/*" required onchange="previewFoto(event)">
                        <small class="text-muted">Format: JPG, PNG, JPEG. Max: 2MB</small>
                        {{-- Preview Foto --}}
                        <div class="mt-2">
<img id="preview-foto" src="#" alt="Preview Foto" style="display: none; width: 150px; height: 150px; object-fit: cover; border-radius: 10px; border: 2px solid #10b981;">
                        </div>
                    </div>
                    {{-- Input No HP Siswa --}}
                    <div class="col-md-6 mb-3">
                        <label for="no_telp" class="form-label">No. HP Siswa <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="no_telp" name="no_telp" required>
                    </div>
                </div>
                
                <div class="row">
                    {{-- Input Tempat Lahir --}}
                    <div class="col-md-6 mb-3">
                        <label for="tempat_lahir" class="form-label">Tempat Lahir <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="tempat_lahir" name="tempat_lahir" required>
                    </div>
                    {{-- Input Tanggal Lahir --}}
                    <div class="col-md-6 mb-3">
                        <label for="tgl_lahir" class="form-label">Tanggal Lahir <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" id="tgl_lahir" name="tgl_lahir" required>
                    </div>
                </div>
                
                <div class="row">
                    {{-- Select Jenis Kelamin --}}
                    <div class="col-md-6 mb-3">
                        <label for="jk" class="form-label">Jenis Kelamin <span class="text-danger">*</span></label>
                        <select class="form-select" id="jk" name="jk" required>
                            <option value="">Pilih</option>
                            <option value="L">Laki-laki</option>
                            <option value="P">Perempuan</option>
                        </select>
                    </div>
                    {{-- Input No HP Siswa --}}
                    <div class="col-md-6 mb-3">
                        <label for="no_telp" class="form-label">No. HP Siswa <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="no_telp" name="no_telp" required>
                    </div>
                </div>
                
                {{-- Input Alamat --}}
                <div class="mb-3">
                    <label for="alamat" class="form-label">Alamat <span class="text-danger">*</span></label>
                    <textarea class="form-control" id="alamat" name="alamat" rows="3" required></textarea>
                </div>
                
                {{-- Bagian: Data Orang Tua/Wali --}}
                <h5 class="section-title mt-4">Data Orang Tua/Wali</h5>
                <div class="row">
                    {{-- Input Nama Orang Tua --}}
                    <div class="col-md-6 mb-3">
                        <label for="nama_ortu" class="form-label">Nama Orang Tua/Wali <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="nama_ortu" name="nama_ortu" required>
                    </div>
                    {{-- Input No HP Orang Tua --}}
                    <div class="col-md-6 mb-3">
                        <label for="no_telp_ortu" class="form-label">No. HP Orang Tua <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="no_telp_ortu" name="no_telp_ortu" required>
                    </div>
                </div>
                
                {{-- Bagian: Data Ayah --}}
                <h5 class="section-title mt-4">Data Ayah</h5>
                <div class="row">
                    {{-- Input Nama Ayah --}}
                    <div class="col-md-6 mb-3">
                        <label for="nama_ayah" class="form-label">Nama Ayah</label>
                        <input type="text" class="form-control" id="nama_ayah" name="nama_ayah">
                    </div>
                    {{-- Input Tahun Lahir Ayah --}}
                    <div class="col-md-6 mb-3">
                        <label for="tahun_lahir_ayah" class="form-label">Tahun Lahir Ayah</label>
                        <input type="number" class="form-control" id="tahun_lahir_ayah" name="tahun_lahir_ayah" min="1950" max="2015">
                    </div>
                </div>
                <div class="row">
                    {{-- Input Jenjang Pendidikan Ayah --}}
                    <div class="col-md-6 mb-3">
                        <label for="jenjang_pendidikan_ayah" class="form-label">Jenjang Pendidikan Ayah</label>
                        <select class="form-select" id="jenjang_pendidikan_ayah" name="jenjang_pendidikan_ayah">
                            <option value="">Pilih</option>
                            <option value="Tidak Sekolah">Tidak Sekolah</option>
                            <option value="SD">SD</option>
                            <option value="SMP">SMP</option>
                            <option value="SMA">SMA</option>
                            <option value="D1">D1</option>
                            <option value="D2">D2</option>
                            <option value="D3">D3</option>
                            <option value="S1">S1</option>
                            <option value="S2">S2</option>
                            <option value="S3">S3</option>
                        </select>
                    </div>
                    {{-- Input Pekerjaan Ayah --}}
                    <div class="col-md-6 mb-3">
                        <label for="pekerjaan_ayah" class="form-label">Pekerjaan Ayah</label>
                        <input type="text" class="form-control" id="pekerjaan_ayah" name="pekerjaan_ayah">
                    </div>
                </div>
                <div class="row">
                    {{-- Input Pendapatan Ayah --}}
                    <div class="col-md-6 mb-3">
                        <label for="pendapatan_ayah" class="form-label">Pendapatan Ayah (Rp)</label>
                        <input type="number" class="form-control" id="pendapatan_ayah" name="pendapatan_ayah" min="0">
                    </div>
                    {{-- Input NIK Ayah --}}
                    <div class="col-md-6 mb-3">
                        <label for="nik_ayah" class="form-label">NIK Ayah</label>
                        <input type="text" class="form-control" id="nik_ayah" name="nik_ayah">
                    </div>
                </div>
                
                {{-- Bagian: Data Ibu --}}
                <h5 class="section-title mt-4">Data Ibu</h5>
                <div class="row">
                    {{-- Input Nama Ibu --}}
                    <div class="col-md-6 mb-3">
                        <label for="nama_ibu" class="form-label">Nama Ibu</label>
                        <input type="text" class="form-control" id="nama_ibu" name="nama_ibu">
                    </div>
                    {{-- Input Tahun Lahir Ibu --}}
                    <div class="col-md-6 mb-3">
                        <label for="tahun_lahir_ibu" class="form-label">Tahun Lahir Ibu</label>
                        <input type="number" class="form-control" id="tahun_lahir_ibu" name="tahun_lahir_ibu" min="1950" max="2015">
                    </div>
                </div>
                <div class="row">
                    {{-- Input Jenjang Pendidikan Ibu --}}
                    <div class="col-md-6 mb-3">
                        <label for="jenjang_pendidikan_ibu" class="form-label">Jenjang Pendidikan Ibu</label>
                        <select class="form-select" id="jenjang_pendidikan_ibu" name="jenjang_pendidikan_ibu">
                            <option value="">Pilih</option>
                            <option value="Tidak Sekolah">Tidak Sekolah</option>
                            <option value="SD">SD</option>
                            <option value="SMP">SMP</option>
                            <option value="SMA">SMA</option>
                            <option value="D1">D1</option>
                            <option value="D2">D2</option>
                            <option value="D3">D3</option>
                            <option value="S1">S1</option>
                            <option value="S2">S2</option>
                            <option value="S3">S3</option>
                        </select>
                    </div>
                    {{-- Input Pekerjaan Ibu --}}
                    <div class="col-md-6 mb-3">
                        <label for="pekerjaan_ibu" class="form-label">Pekerjaan Ibu</label>
                        <input type="text" class="form-control" id="pekerjaan_ibu" name="pekerjaan_ibu">
                    </div>
                </div>
                <div class="row">
                    {{-- Input Pendapatan Ibu --}}
                    <div class="col-md-6 mb-3">
                        <label for="pendapatan_ibu" class="form-label">Pendapatan Ibu (Rp)</label>
                        <input type="number" class="form-control" id="pendapatan_ibu" name="pendapatan_ibu" min="0">
                    </div>
                    {{-- Input NIK Ibu --}}
                    <div class="col-md-6 mb-3">
                        <label for="nik_ibu" class="form-label">NIK Ibu</label>
                        <input type="text" class="form-control" id="nik_ibu" name="nik_ibu">
                    </div>
                </div>
                
                {{-- Bagian: Data Asal Sekolah --}}
                <h5 class="section-title mt-4">Data Asal Sekolah</h5>
                <div class="mb-3">
                    <label for="asal_sekolah" class="form-label">Asal Sekolah (SD/MI) <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="asal_sekolah" name="asal_sekolah" required>
                </div>
                
                {{-- Bagian: Berkas Pendukung --}}
                <h5 class="section-title mt-4">Unggah Berkas Pendukung</h5>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="ijazah" class="form-label">Ijazah SD/MI</label>
                        <input type="file" class="form-control" id="ijazah" name="ijazah" accept="image/*,application/pdf">
                        <small class="text-muted">JPG, PNG, PDF. Max 5MB</small>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="akta_lahir" class="form-label">Akta Lahir</label>
                        <input type="file" class="form-control" id="akta_lahir" name="akta_lahir" accept="image/*,application/pdf">
                        <small class="text-muted">JPG, PNG, PDF. Max 5MB</small>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="ktp_ortu" class="form-label">KTP Orang Tua/Wali</label>
                        <input type="file" class="form-control" id="ktp_ortu" name="ktp_ortu" accept="image/*,application/pdf">
                        <small class="text-muted">JPG, PNG, PDF. Max 5MB</small>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="kk" class="form-label">Kartu Keluarga (KK)</label>
                        <input type="file" class="form-control" id="kk" name="kk" accept="image/*,application/pdf">
                        <small class="text-muted">JPG, PNG, PDF. Max 5MB</small>
                    </div>
                </div>
                
                {{-- Bagian: Akun Login --}}
                <h5 class="section-title mt-4">Akun Login</h5>
                {{-- Input Email --}}
                <div class="mb-3">
                    <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                    <input type="email" class="form-control" id="email" name="email" required>
                    <small class="text-muted">Email ini akan digunakan untuk login setelah diterima</small>
                </div>
                
                {{-- Tombol Submit dan Kembali --}}
                <div class="d-grid gap-2 mt-4">
                    <button type="submit" class="btn btn-primary btn-lg">Daftar Sekarang</button>
                    <a href="/" class="btn btn-outline-secondary">Kembali</a>
                </div>
            </form>
            
            {{-- Informasi tambahan --}}
            <div class="text-center mt-4">
                <small class="text-muted">
                    <i class="fas fa-info-circle"></i> 
                    Setelah formulir, tunggu konfirmasi dari pihak sekolah via email
                </small>
            </div>
        </div>
    </div>
{{-- JavaScript Bootstrap --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    {{-- Script untuk preview foto --}}
    <script>
        function previewFoto(event) {
            const file = event.target.files[0];
            const preview = document.getElementById('preview-foto');
            
            if (file) {
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                }
                
                reader.readAsDataURL(file);
            } else {
                preview.src = '#';
                preview.style.display = 'none';
            }
        }
    </script>
    
    {{-- CSRF Token untuk semua request AJAX --}}
    <script>
        // Untuk vanilla JavaScript (tanpa jQuery)
        document.addEventListener('DOMContentLoaded', function() {
            const csrfTokenMeta = document.querySelector('meta[name="csrf-token"]');
            if (!csrfTokenMeta) return;
            
            const csrfToken = csrfTokenMeta.getAttribute('content');
            
            // Intercept form submission untuk menambahkan CSRF token
            const forms = document.querySelectorAll('form');
            forms.forEach(function(form) {
                form.addEventListener('submit', function(e) {
                    // Cek apakah form sudah memiliki CSRF token input
                    const csrfInput = form.querySelector('input[name="_token"]');
                    if (!csrfInput) {
                        // Jika tidak ada, tambahkan token secara manual
                        const tokenInput = document.createElement('input');
                        tokenInput.type = 'hidden';
                        tokenInput.name = '_token';
                        tokenInput.value = csrfToken;
                        form.appendChild(tokenInput);
                    }
                });
            });
        });
    </script>
</body>
</html>
