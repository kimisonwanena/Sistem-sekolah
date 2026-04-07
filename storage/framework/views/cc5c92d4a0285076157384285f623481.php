

<?php $__env->startSection('title', 'Data Nilai'); ?>

<?php $__env->startSection('content'); ?>
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h3><i class="fas fa-star me-2"></i>Data Nilai</h3>
                <div class="header-actions">
                    <a href="<?php echo e(route('guru.nilai.create')); ?>" class="btn btn-light text-primary">
                        <i class="fas fa-plus me-1"></i> Tambah Nilai
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th class="text-center" style="width: 60px;">No</th>
                                <th>Siswa</th>
                                <th>Mata Pelajaran</th>
                                <th class="text-center">Nilai</th>
                                <th>Jenis</th>
                                <th>Semester</th>
                                <th class="text-center" style="width: 180px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $nilais; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $nilai): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td class="text-center"><?php echo e($loop->iteration); ?></td>
                                <td><?php echo e($nilai->siswa->nama); ?></td>
                                <td><?php echo e($nilai->mapel->nama); ?></td>
                                <td class="text-center">
                                    <span class="badge bg-primary"><?php echo e($nilai->nilai); ?></span>
                                </td>
                                <td><?php echo e(ucfirst($nilai->jenis)); ?></td>
                                <td><?php echo e(ucfirst(strtolower($nilai->semester ?? ''))); ?></td>
                                <td class="text-center">
                                    <a href="<?php echo e(route('guru.nilai.edit', $nilai->id)); ?>" class="btn btn-warning btn-sm btn-action" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="<?php echo e(route('guru.nilai.destroy', $nilai->id)); ?>" method="POST" class="d-inline">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button type="submit" class="btn btn-danger btn-sm btn-action" onclick="return confirm('Yakin hapus?')" title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="7" class="text-center py-4">
                                    <div class="empty-state">
                                        <i class="fas fa-star"></i>
                                        <h5>Tidak Ada Data</h5>
                                        <p class="text-muted">Belum ada data nilai</p>
                                        <a href="<?php echo e(route('guru.nilai.create')); ?>" class="btn btn-primary btn-sm mt-2">
                                            <i class="fas fa-plus me-1"></i> Tambah Nilai
                                        </a>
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


<?php echo $__env->make('layouts.guru', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Semester-Genap-6.2026\PRAKTIKUM\Proyek Akhir Tahun\proyek code\Proyek Akhir 3\Sistem-sekolah\resources\views/guru/nilai/index.blade.php ENDPATH**/ ?>