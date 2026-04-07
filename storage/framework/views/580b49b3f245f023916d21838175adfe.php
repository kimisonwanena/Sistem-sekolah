

<?php $__env->startSection('title', 'Absensi Saya'); ?>

<?php $__env->startSection('content'); ?>
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h3><i class="fas fa-user-clock me-2"></i>Riwayat Absensi Saya</h3>
            </div>
            <div class="card-body">
                
                <?php if($guru): ?>
                <div class="alert alert-info mb-4">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-user-circle fa-2x me-3"></i>
                        <div>
                            <h5 class="mb-1"><?php echo e($guru->nama); ?></h5>
                            <p class="mb-0">NIP: <?php echo e($guru->nip); ?></p>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

                
                <div class="row mb-4 g-3">
                    <div class="col-md-3">
                        <div class="card bg-success text-white h-100">
                            <div class="card-body d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="mb-1">Hadir</h6>
                                    <h3 class="fw-bold mb-0"><?php echo e($totalHadir); ?></h3>
                                </div>
                                <i class="fas fa-check-circle fa-2x"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-warning text-white h-100">
                            <div class="card-body d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="mb-1">Sakit</h6>
                                    <h3 class="fw-bold mb-0"><?php echo e($totalSakit); ?></h3>
                                </div>
                                <i class="fas fa-user-injured fa-2x"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-info text-white h-100">
                            <div class="card-body d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="mb-1">Izin</h6>
                                    <h3 class="fw-bold mb-0"><?php echo e($totalIzin); ?></h3>
                                </div>
                                <i class="fas fa-envelope-open-text fa-2x"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-danger text-white h-100">
                            <div class="card-body d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="mb-1">Alpha</h6>
                                    <h3 class="fw-bold mb-0"><?php echo e($totalAlpha); ?></h3>
                                </div>
                                <i class="fas fa-times-circle fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>

                
                <form method="GET" action="<?php echo e(route('guru.absensi_guru.index')); ?>" class="mb-4">
                    <div class="row">
                        <div class="col-md-4">
                            <label for="bulan" class="form-label">Pilih Bulan</label>
                            <input type="month" name="bulan" id="bulan" class="form-control" value="<?php echo e(request('bulan', date('Y-m'))); ?>">
                        </div>
                        <div class="col-md-4 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary me-2">
                                <i class="fas fa-filter me-1"></i> Filter
                            </button>
                            <a href="<?php echo e(route('guru.absensi_guru.index')); ?>" class="btn btn-secondary">
                                <i class="fas fa-refresh me-1"></i> Reset
                            </a>
                        </div>
                    </div>
                </form>

                
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th class="text-center" style="width: 60px;">No</th>
                                <th>Tanggal</th>
                                <th>Hari</th>
                                <th class="text-center">Status</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $absensiGurus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $absensi): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td class="text-center"><?php echo e($loop->iteration); ?></td>
                                <td><?php echo e(\Carbon\Carbon::parse($absensi->tanggal)->format('d-m-Y')); ?></td>
                                <td><?php echo e($absensi->hari); ?></td>
                                <td class="text-center">
                                    <?php if($absensi->status == 'hadir'): ?>
                                        <span class="badge bg-success">Hadir</span>
                                    <?php elseif($absensi->status == 'sakit'): ?>
                                        <span class="badge bg-warning">Sakit</span>
                                    <?php elseif($absensi->status == 'izin'): ?>
                                        <span class="badge bg-info">Izin</span>
                                    <?php elseif($absensi->status == 'alpha'): ?>
                                        <span class="badge bg-danger">Alpha</span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo e($absensi->keterangan ?? '-'); ?></td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="5" class="text-center py-4">
                                    <div class="empty-state">
                                        <i class="fas fa-calendar-check"></i>
                                        <h5>Tidak Ada Data</h5>
                                        <p class="text-muted">Tidak ada absensi pada periode ini</p>
                                    </div>
                                </td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.guru', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Semester-Genap-6.2026\PRAKTIKUM\Proyek Akhir Tahun\proyek code\Proyek Akhir 3\Sistem-sekolah\resources\views/guru/absensi_guru/index.blade.php ENDPATH**/ ?>