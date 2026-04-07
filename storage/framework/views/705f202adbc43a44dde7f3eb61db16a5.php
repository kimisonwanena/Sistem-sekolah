

<?php $__env->startSection('title', 'Data Absensi'); ?>

<?php $__env->startSection('content'); ?>
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h3>Data Absensi</h3>
                <a href="<?php echo e(route('admin.absensi.create')); ?>" class="btn btn-primary">Tambah Absensi</a>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Siswa</th>
                            <th>Tanggal</th>
                            <th>Hari</th>
                            <th>Status</th>
                            <th>Keterangan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $absensis; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $absensi): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><?php echo e($loop->iteration); ?></td>
                            <td><?php echo e($absensi->siswa->nama ?? 'N/A'); ?></td>
                            <td><?php echo e($absensi->tanggal); ?></td>
                            <td><?php echo e($absensi->hari ?? '-'); ?></td>
                            <td>
                                <?php if($absensi->status == 'hadir'): ?>
                                <span class="badge badge-success">Hadir</span>
                                <?php elseif($absensi->status == 'sakit'): ?>
                                <span class="badge badge-warning">Sakit</span>
                                <?php elseif($absensi->status == 'izin'): ?>
                                <span class="badge badge-info">Izin</span>
                                <?php elseif($absensi->status == 'alpha'): ?>
                                <span class="badge badge-danger">Alpha</span>
                                <?php else: ?>
                                <span class="badge badge-secondary"><?php echo e($absensi->status ?? 'N/A'); ?></span>
                                <?php endif; ?>
                            </td>
                            <td><?php echo e($absensi->keterangan ?? '-'); ?></td>
                            <td>
                                <a href="<?php echo e(route('admin.absensi.edit', $absensi->id)); ?>" class="btn btn-warning btn-sm">Edit</a>
                                <form action="<?php echo e(route('admin.absensi.destroy', $absensi->id)); ?>" method="POST" class="d-inline">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">Hapus</button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="7" class="text-center">Tidak ada absensi</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Semester-Genap-6.2026\PRAKTIKUM\Proyek Akhir Tahun\proyek code\Proyek Akhir 3\Sistem-sekolah\resources\views/admin/absensi/index.blade.php ENDPATH**/ ?>