

<?php $__env->startSection('title', 'Tambah Nilai'); ?>

<?php $__env->startSection('content'); ?>
<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="card shadow-sm border-0">

            <div class="card-header bg-success text-white">
                <h4 class="mb-0">
                    <i class="fas fa-plus me-2"></i> Tambah Data Nilai
                </h4>
            </div>

            <div class="card-body">
                <form action="<?php echo e(route('admin.nilai.store')); ?>" method="POST">
                    <?php echo csrf_field(); ?>

                    <div class="row">

                        <!-- Siswa -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Siswa</label>
                            <select name="siswa_id" class="form-select" required>
                                <option value="">Pilih Siswa</option>
                                <?php $__empty_1 = true; $__currentLoopData = $siswa; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <option value="<?php echo e($s->id); ?>">
                                    <?php echo e($s->nama); ?> - <?php echo e($s->kelas->nama ?? 'Belum Kelas'); ?>

                                </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <option value="">Tidak ada siswa</option>
                                <?php endif; ?>
                            </select>
                        </div>

                        <!-- Mapel -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Mata Pelajaran</label>
                            <select name="mapel_id" class="form-select" required>
                                <option value="">Pilih Mapel</option>
                                <?php $__currentLoopData = $mapel; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($m->id); ?>"><?php echo e($m->nama); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>

                        <!-- Guru -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Guru</label>
                            <select name="guru_id" class="form-select" required>
                                <option value="">Pilih Guru</option>
                                <?php $__empty_1 = true; $__currentLoopData = $guru; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $g): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <option value="<?php echo e($g->id); ?>">
                                    <?php echo e($g->nama); ?> - <?php echo e($g->mapel->nama ?? 'Belum Mapel'); ?>

                                </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <option value="">Tidak ada guru</option>
                                <?php endif; ?>
                            </select>
                        </div>

                        <!-- Nilai -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Nilai</label>
                            <input type="number"
                                   name="nilai"
                                   class="form-control"
                                   step="0.01"
                                   placeholder="Masukkan Nilai"
                                   required>
                        </div>

                        <!-- Jenis -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Jenis</label>
                            <select name="jenis" class="form-select" required>
                                <option value="tugas">Tugas</option>
                                <option value="uh">UH</option>
                                <option value="uts">UTS</option>
                                <option value="uas">UAS</option>
                            </select>
                        </div>

                        <!-- Semester -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Semester</label>
                            <input type="text"
                                   name="semester"
                                   class="form-control"
                                   placeholder="Ganjil / Genap"
                                   required>
                        </div>

                    </div>

                    <div class="text-end mt-3">
                        <a href="<?php echo e(route('admin.nilai.index')); ?>" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-1"></i> Kembali
                        </a>
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-save me-1"></i> Simpan Nilai
                        </button>
                    </div>

                </form>
            </div>

        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Semester-Genap-6.2026\PRAKTIKUM\Proyek Akhir Tahun\proyek code\Proyek Akhir 3\Sistem-sekolah\resources\views/admin/nilai/create.blade.php ENDPATH**/ ?>