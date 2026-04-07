



<?php $__env->startSection('title', 'Data Materi'); ?>

<?php $__env->startSection('content'); ?>
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h3><i class="fas fa-file-alt me-2"></i>Data Materi Pembelajaran</h3>
                <div class="header-actions">
                    <a href="<?php echo e(route('guru.materi.create')); ?>" class="btn btn-light text-primary">
                        <i class="fas fa-plus me-1"></i> Tambah Materi
                    </a>
                </div>
            </div>
            
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th class="text-center" style="width: 60px;">No</th>
                                <th>Mata Pelajaran</th>
                                <th>Judul</th>
                                <th>Deskripsi</th>
                                <th class="text-center">File</th>
                                <th class="text-center" style="width: 180px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $materis; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $materi): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td class="text-center"><?php echo e($loop->iteration); ?></td>
                                <td><?php echo e($materi->mapel->nama); ?></td>
                                <td><?php echo e($materi->judul); ?></td>
                                <td><?php echo e(Str::limit($materi->deskripsi, 50)); ?></td>
                                <td class="text-center">
                                    <?php if($materi->file_path): ?>
                                        <a href="<?php echo e(route('guru.materi.download', $materi->id)); ?>" class="btn btn-success btn-sm">
                                            <i class="fas fa-download"></i> Download
                                        </a>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <a href="<?php echo e(route('guru.materi.edit', $materi->id)); ?>" class="btn btn-warning btn-sm btn-action" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="<?php echo e(route('guru.materi.destroy', $materi->id)); ?>" method="POST" class="d-inline">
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
                                <td colspan="6" class="text-center py-4">
                                    <div class="empty-state">
                                        <i class="fas fa-file-alt"></i>
                                        <h5>Tidak Ada Data</h5>
                                        <p class="text-muted">Belum ada data materi</p>
                                        <a href="<?php echo e(route('guru.materi.create')); ?>" class="btn btn-primary btn-sm mt-2">
                                            <i class="fas fa-plus me-1"></i> Tambah Materi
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


<?php echo $__env->make('layouts.guru', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Semester-Genap-6.2026\PRAKTIKUM\Proyek Akhir Tahun\proyek code\Proyek Akhir 3\Sistem-sekolah\resources\views/guru/materi/index.blade.php ENDPATH**/ ?>