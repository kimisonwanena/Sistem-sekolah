

<?php $__env->startSection('title', 'Data Kelas'); ?>

<?php $__env->startSection('content'); ?>
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="mb-0">
                    <i class="fas fa-door-open me-2"></i> Data Kelas
                </h3>
                <a href="<?php echo e(route('admin.kelas.create')); ?>" class="btn btn-primary">
                    <i class="fas fa-plus me-1"></i> Tambah Kelas
                </a>
            </div>

            <div class="card-body">
                <div class="table-container">
                    <table class="table table-bordered table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Nama Kelas</th>
                                <th>Tingkat</th>
                                <th>Wali Kelas</th>
                                <th width="150">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $kelas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td><?php echo e($loop->iteration); ?></td>
                                <td><strong><?php echo e($item->nama); ?></strong></td>
                                <td><?php echo e($item->tingkat); ?></td>
                                <td><?php echo e($item->walikelas->nama ?? '-'); ?></td>
                                <td>
                                    <a href="<?php echo e(route('admin.kelas.show', $item->id)); ?>" 
                                       class="btn btn-sm btn-info" title="Lihat">
                                       <i class="fas fa-eye"></i>
                                    </a>

                                    <a href="<?php echo e(route('admin.kelas.edit', $item->id)); ?>" 
                                       class="btn btn-sm btn-warning" title="Edit">
                                       <i class="fas fa-edit"></i>
                                    </a>

                                    <form action="<?php echo e(route('admin.kelas.destroy', $item->id)); ?>" 
                                          method="POST" 
                                          class="d-inline delete-form">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button type="submit" 
                                                class="btn btn-sm btn-danger btn-delete" 
                                                title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="5" class="text-center">
                                    Tidak ada data kelas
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

<?php $__env->startSection('scripts'); ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const deleteButtons = document.querySelectorAll('.btn-delete');
    
    deleteButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            
            if (confirm('Yakin hapus data kelas ini?')) {
                const form = this.closest('.delete-form');
                form.submit();
            }
        });
    });
});
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Semester-Genap-6.2026\PRAKTIKUM\Proyek Akhir Tahun\proyek code\Proyek Akhir 3\Sistem-sekolah\resources\views/admin/kelas/index.blade.php ENDPATH**/ ?>