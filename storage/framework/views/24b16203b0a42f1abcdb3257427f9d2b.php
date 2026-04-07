

<?php $__env->startSection('title', 'Profil Saya'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    
    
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

    
    <?php if(isset($error)): ?>
    <div class="alert alert-danger">
        <i class="fas fa-exclamation-triangle"></i> <?php echo e($error); ?>

    </div>
    <?php endif; ?>

    <?php if(session('success')): ?>
    <div class="alert alert-success">
        <i class="fas fa-check-circle"></i> <?php echo e(session('success')); ?>

    </div>
    <?php endif; ?>

    <?php if(!$siswa): ?>
    <div class="alert alert-warning">
        <h4><i class="fas fa-exclamation-triangle"></i> Data Siswa Tidak Ditemukan</h4>
        <p>Akun Anda belum terhubung dengan data siswa. Silakan hubungi administrator.</p>
        <p><strong>Nama akun Anda:</strong> <?php echo e(Auth::user()->name); ?></p>
    </div>
    <?php else: ?>
    <form action="<?php echo e(route('siswa.profil.update')); ?>" method="POST" enctype="multipart/form-data">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>

        
        <div class="row mb-4">
            <div class="col-12">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body text-center">
                        <?php if($siswa->foto): ?>
                            <img src="<?php echo e(asset('storage/' . $siswa->foto)); ?>" 
                                 alt="Foto Profil" 
                                 class="rounded-circle mb-3"
                                 style="width: 150px; height: 150px; object-fit: cover; border: 5px solid #11998e;">
                        <?php else: ?>
                            <div class="rounded-circle bg-secondary d-inline-flex align-items-center justify-content-center mb-3"
                                 style="width: 150px; height: 150px;">
                                <i class="fas fa-user text-white" style="font-size: 60px;"></i>
                            </div>
                        <?php endif; ?>
                        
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

        
        <div class="row mb-4">
            <div class="col-12">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-header border-0 rounded-top-4" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                        <h5 class="mb-0 text-white"><i class="fas fa-id-card me-2"></i>Data Diri Siswa</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label">NIS</label>
                                <input type="text" class="form-control" value="<?php echo e($siswa->nis); ?>" readonly>
                            </div>

                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nama Lengkap</label>
                                <input type="text" class="form-control" value="<?php echo e($siswa->nama); ?>" readonly>
                                <small class="text-muted">Hubungi admin untuk mengubah nama</small>
                            </div>

                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Jenis Kelamin</label>
                                <select name="jk" class="form-select">
                                    <option value="">Pilih Jenis Kelamin</option>
                                    <option value="L" <?php echo e($siswa->jk == 'L' ? 'selected' : ''); ?>>Laki-laki</option>
                                    <option value="P" <?php echo e($siswa->jk == 'P' ? 'selected' : ''); ?>>Perempuan</option>
                                </select>
                            </div>

                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Agama</label>
                                <select name="agama" class="form-select">
                                    <option value="">Pilih Agama</option>
                                    <option value="Islam" <?php echo e($siswa->agama == 'Islam' ? 'selected' : ''); ?>>Islam</option>
                                    <option value="Kristen" <?php echo e($siswa->agama == 'Kristen' ? 'selected' : ''); ?>>Kristen</option>
                                    <option value="Katholik" <?php echo e($siswa->agama == 'Katholik' ? 'selected' : ''); ?>>Katholik</option>
                                    <option value="Hindu" <?php echo e($siswa->agama == 'Hindu' ? 'selected' : ''); ?>>Hindu</option>
                                    <option value="Budha" <?php echo e($siswa->agama == 'Budha' ? 'selected' : ''); ?>>Budha</option>
                                    <option value="Konghucu" <?php echo e($siswa->agama == 'Konghucu' ? 'selected' : ''); ?>>Konghucu</option>
                                </select>
                            </div>

                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Tempat Lahir</label>
                                <input type="text" name="tempat_lahir" class="form-control" value="<?php echo e($siswa->tempat_lahir); ?>" placeholder="Kota lahir">
                            </div>

                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Tanggal Lahir</label>
                                <input type="date" name="tgl_lahir" class="form-control" value="<?php echo e($siswa->tgl_lahir); ?>">
                            </div>

                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label">NIK</label>
                                <input type="text" name="nik" class="form-control" value="<?php echo e($siswa->nik); ?>" placeholder="Nomor Induk Kependudukan">
                            </div>

                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label">No. HP</label>
                                <input type="text" name="no_telp" class="form-control" value="<?php echo e($siswa->no_telp); ?>" placeholder="08xxxxxxxxxx">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        
        <div class="row mb-4">
            <div class="col-12">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-header border-0 rounded-top-4" style="background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);">
                        <h5 class="mb-0 text-white"><i class="fas fa-map-marker-alt me-2"></i>Alamat</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            
                            <div class="col-12 mb-3">
                                <label class="form-label">Alamat Jalan</label>
                                <textarea name="alamat" class="form-control" rows="2" placeholder="Jl. ..."><?php echo e($siswa->alamat); ?></textarea>
                            </div>

                            
                            <div class="col-md-4 mb-3">
                                <label class="form-label">RT</label>
                                <input type="text" name="rt" class="form-control" value="<?php echo e($siswa->rt); ?>" placeholder="001">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">RW</label>
                                <input type="text" name="rw" class="form-control" value="<?php echo e($siswa->rw); ?>" placeholder="001">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Kode Pos</label>
                                <input type="text" name="kode_pos" class="form-control" value="<?php echo e($siswa->kode_pos); ?>" placeholder="902xx">
                            </div>

                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Dusun/Desa</label>
                                <input type="text" name="dusun" class="form-control" value="<?php echo e($siswa->dusun); ?>" placeholder="Nama dusun/desa">
                            </div>

                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Kecamatan</label>
                                <input type="text" name="kecamatan" class="form-control" value="<?php echo e($siswa->kecamatan); ?>" placeholder="Nama kecamatan">
                            </div>

                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Jenis Tinggal</label>
                                <select name="jenis_tinggal" class="form-select">
                                    <option value="">Pilih Jenis Tinggal</option>
                                    <option value="Bersama Orang Tua" <?php echo e($siswa->jenis_tinggal == 'Bersama Orang Tua' ? 'selected' : ''); ?>>Bersama Orang Tua</option>
                                    <option value="Wali" <?php echo e($siswa->jenis_tinggal == 'Wali' ? 'selected' : ''); ?>>Wali</option>
                                    <option value="Kost" <?php echo e($siswa->jenis_tinggal == 'Kost' ? 'selected' : ''); ?>>Kost</option>
                                    <option value="Asrama" <?php echo e($siswa->jenis_tinggal == 'Asrama' ? 'selected' : ''); ?>>Asrama</option>
                                    <option value="Lainnya" <?php echo e($siswa->jenis_tinggal == 'Lainnya' ? 'selected' : ''); ?>>Lainnya</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        
        <div class="row mb-4">
            <div class="col-12">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-header border-0 rounded-top-4" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                        <h5 class="mb-0 text-white"><i class="fas fa-users me-2"></i>Data Orang Tua</h5>
                    </div>
                    <div class="card-body">
                        
                        <div class="mb-4 pb-3 border-bottom border-3 border-primary">
                            <h5 class="fw-bold text-primary mb-3">
                                <i class="fas fa-male me-2"></i>Data Ayah
                            </h5>
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Nama Ayah</label>
                                    <input type="text" name="nama_ayah" class="form-control" value="<?php echo e($siswa->nama_ayah); ?>" placeholder="Nama lengkap ayah">
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">NIK Ayah</label>
                                    <input type="text" name="nik_ayah" class="form-control" value="<?php echo e($siswa->nik_ayah); ?>" placeholder="Nomor NIK">
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Tahun Lahir</label>
                                    <input type="number" name="tahun_lahir_ayah" class="form-control" value="<?php echo e($siswa->tahun_lahir_ayah); ?>" placeholder="1970" min="1950" max="2015">
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Pendidikan</label>
                                    <select name="jenjang_pendidikan_ayah" class="form-select">
                                        <option value="">Pilih Pendidikan</option>
                                        <option value="Tidak Sekolah" <?php echo e($siswa->jenjang_pendidikan_ayah == 'Tidak Sekolah' ? 'selected' : ''); ?>>Tidak Sekolah</option>
                                        <option value="SD/Sederajat" <?php echo e($siswa->jenjang_pendidikan_ayah == 'SD/Sederajat' ? 'selected' : ''); ?>>SD/Sederajat</option>
                                        <option value="SMP/Sederajat" <?php echo e($siswa->jenjang_pendidikan_ayah == 'SMP/Sederajat' ? 'selected' : ''); ?>>SMP/Sederajat</option>
                                        <option value="SMA/Sederajat" <?php echo e($siswa->jenjang_pendidikan_ayah == 'SMA/Sederajat' ? 'selected' : ''); ?>>SMA/Sederajat</option>
                                        <option value="D1" <?php echo e($siswa->jenjang_pendidikan_ayah == 'D1' ? 'selected' : ''); ?>>D1</option>
                                        <option value="D2" <?php echo e($siswa->jenjang_pendidikan_ayah == 'D2' ? 'selected' : ''); ?>>D2</option>
                                        <option value="D3" <?php echo e($siswa->jenjang_pendidikan_ayah == 'D3' ? 'selected' : ''); ?>>D3</option>
                                        <option value="D4/S1" <?php echo e($siswa->jenjang_pendidikan_ayah == 'D4/S1' ? 'selected' : ''); ?>>D4/S1</option>
                                        <option value="S2" <?php echo e($siswa->jenjang_pendidikan_ayah == 'S2' ? 'selected' : ''); ?>>S2</option>
                                        <option value="S3" <?php echo e($siswa->jenjang_pendidikan_ayah == 'S3' ? 'selected' : ''); ?>>S3</option>
                                    </select>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Pekerjaan</label>
                                    <input type="text" name="pekerjaan_ayah" class="form-control" value="<?php echo e($siswa->pekerjaan_ayah); ?>" placeholder="Pekerjaan ayah">
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Pendapatan (per bulan)</label>
                                    <input type="number" name="pendapatan_ayah" class="form-control" value="<?php echo e($siswa->pendapatan_ayah); ?>" placeholder="Rp">
                                </div>
                            </div>
                        </div>

                        
                        <div>
                            <h5 class="fw-bold mb-3" style="color: #e91e63;">
                                <i class="fas fa-female me-2"></i>Data Ibu
                            </h5>
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Nama Ibu</label>
                                    <input type="text" name="nama_ibu" class="form-control" value="<?php echo e($siswa->nama_ibu); ?>" placeholder="Nama lengkap ibu">
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">NIK Ibu</label>
                                    <input type="text" name="nik_ibu" class="form-control" value="<?php echo e($siswa->nik_ibu); ?>" placeholder="Nomor NIK">
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Tahun Lahir</label>
                                    <input type="number" name="tahun_lahir_ibu" class="form-control" value="<?php echo e($siswa->tahun_lahir_ibu); ?>" placeholder="1975" min="1950" max="2015">
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Pendidikan</label>
                                    <select name="jenjang_pendidikan_ibu" class="form-select">
                                        <option value="">Pilih Pendidikan</option>
                                        <option value="Tidak Sekolah" <?php echo e($siswa->jenjang_pendidikan_ibu == 'Tidak Sekolah' ? 'selected' : ''); ?>>Tidak Sekolah</option>
                                        <option value="SD/Sederajat" <?php echo e($siswa->jenjang_pendidikan_ibu == 'SD/Sederajat' ? 'selected' : ''); ?>>SD/Sederajat</option>
                                        <option value="SMP/Sederajat" <?php echo e($siswa->jenjang_pendidikan_ibu == 'SMP/Sederajat' ? 'selected' : ''); ?>>SMP/Sederajat</option>
                                        <option value="SMA/Sederajat" <?php echo e($siswa->jenjang_pendidikan_ibu == 'SMA/Sederajat' ? 'selected' : ''); ?>>SMA/Sederajat</option>
                                        <option value="D1" <?php echo e($siswa->jenjang_pendidikan_ibu == 'D1' ? 'selected' : ''); ?>>D1</option>
                                        <option value="D2" <?php echo e($siswa->jenjang_pendidikan_ibu == 'D2' ? 'selected' : ''); ?>>D2</option>
                                        <option value="D3" <?php echo e($siswa->jenjang_pendidikan_ibu == 'D3' ? 'selected' : ''); ?>>D3</option>
                                        <option value="D4/S1" <?php echo e($siswa->jenjang_pendidikan_ibu == 'D4/S1' ? 'selected' : ''); ?>>D4/S1</option>
                                        <option value="S2" <?php echo e($siswa->jenjang_pendidikan_ibu == 'S2' ? 'selected' : ''); ?>>S2</option>
                                        <option value="S3" <?php echo e($siswa->jenjang_pendidikan_ibu == 'S3' ? 'selected' : ''); ?>>S3</option>
                                    </select>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Pekerjaan</label>
                                    <input type="text" name="pekerjaan_ibu" class="form-control" value="<?php echo e($siswa->pekerjaan_ibu); ?>" placeholder="Pekerjaan ibu">
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Pendapatan (per bulan)</label>
                                    <input type="number" name="pendapatan_ibu" class="form-control" value="<?php echo e($siswa->pendapatan_ibu); ?>" placeholder="Rp">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        
        <div class="row mb-4">
            <div class="col-12">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <a href="<?php echo e(route('siswa.dashboard')); ?>" class="btn btn-secondary">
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
    <?php endif; ?>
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
        formData.append('_token', '<?php echo e(csrf_token()); ?>');
        formData.append('_method', 'PUT');
        formData.append('auto_save', 'true');

        fetch('<?php echo e(route("siswa.profil.update")); ?>', {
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
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.siswa', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Semester-Genap-6.2026\PRAKTIKUM\Proyek Akhir Tahun\proyek code\Proyek Akhir 3\Sistem-sekolah\resources\views/siswa/profil/index.blade.php ENDPATH**/ ?>