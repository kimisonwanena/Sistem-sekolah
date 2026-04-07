

<?php $__env->startSection('title', 'Data Jadwal'); ?>

<?php $__env->startSection('content'); ?>
<div class="row">
    <div class="col-md-12">
        <div class="card shadow-sm border-0">

            <div class="card-header d-flex justify-content-between align-items-center">
<h4 class="mb-0">
                    <i class="fas fa-calendar me-2"></i> <?php echo e($title ?? 'Data Jadwal'); ?>

                </h4>
                <div class="btn-group me-2" role="group">
                    <a href="<?php echo e(route('admin.jadwal.index')); ?>" class="btn btn-outline-primary btn-sm <?php echo e(request()->is('admin/jadwal') ? 'active' : ''); ?>">Semua</a>
                    <a href="<?php echo e(route('admin.jadwal.ipa')); ?>" class="btn btn-outline-success btn-sm <?php echo e(request()->is('admin/jadwal/ipa') ? 'active' : ''); ?>">IPA</a>
                    <a href="<?php echo e(route('admin.jadwal.ips')); ?>" class="btn btn-outline-warning btn-sm <?php echo e(request()->is('admin.jadwal/ips') ? 'active' : ''); ?>">IPS</a>
                </div>
                <a href="<?php echo e(route('admin.jadwal.create')); ?>" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus me-1"></i> Tambah Jadwal
                </a>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead class="table-light text-center">
                            <tr>
                                <th width="5%">No</th>
                                <th>Hari</th>
                                <th>Kelas</th>
                                <th>Mapel</th>
                                <th>Guru</th>
                                <th>Jam</th>
                                <th width="15%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $jadwals; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $jadwal): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td class="text-center"><?php echo e($loop->iteration); ?></td>
                                <td><?php echo e($jadwal->hari); ?></td>
                                <td><?php echo e($jadwal->kelas->nama ?? '-'); ?></td>
                                <td><?php echo e($jadwal->mapel->nama ?? '-'); ?></td>
                                <td><?php echo e($jadwal->guru->nama ?? '-'); ?></td>
                                <td>
                                    <?php echo e($jadwal->jam_mulai); ?> - <?php echo e($jadwal->jam_selesai); ?>

                                </td>
                                <td class="text-center">
                                    <a href="<?php echo e(route('admin.jadwal.edit', $jadwal->id)); ?>"
                                       class="btn btn-sm btn-warning"
                                       title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>

                                    <form action="<?php echo e(route('admin.jadwal.destroy', $jadwal->id)); ?>"
                                          method="POST"
                                          class="d-inline">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button type="submit"
                                                class="btn btn-sm btn-danger"
                                                onclick="return confirm('Yakin hapus data ini?')"
                                                title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="7" class="text-center py-4">
                                    Tidak ada data jadwal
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
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Semester-Genap-6.2026\PRAKTIKUM\Proyek Akhir Tahun\proyek code\Proyek Akhir 3\Sistem-sekolah\resources\views/admin/jadwal/index.blade.php ENDPATH**/ ?>