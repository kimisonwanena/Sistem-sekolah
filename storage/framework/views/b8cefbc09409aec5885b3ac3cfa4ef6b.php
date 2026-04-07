

<?php $__env->startSection('title', 'Data Guru'); ?>

<?php $__env->startSection('content'); ?>
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h3><i class="fas fa-chalkboard-teacher me-2"></i> Data Guru</h3>
                <a href="<?php echo e(route('admin.guru.create')); ?>" class="btn btn-primary"><i class="fas fa-plus me-1"></i> Tambah Guru</a>
            </div>
            <div class="card-body">
                <div class="table-container">
                    <table class="table table-bordered table-hover table-striped">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Foto</th>
                                <th>NIP</th>
                                <th>Nama</th>
                                <th>Jenis Kelamin</th>
                                <th>Mata Pelajaran</th>
                                <th>No. Telp</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $gurus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $guru): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td><?php echo e($loop->iteration); ?></td>
                                <td>
                                    <?php if($guru->foto): ?>
                                        <img src="<?php echo e(asset('storage/' . $guru->foto)); ?>" alt="Foto <?php echo e($guru->nama); ?>" class="img-thumbnail" style="width: 50px; height: 50px; object-fit: cover;">
                                    <?php else: ?>
                                        <div class="bg-secondary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                            <i class="fas fa-user"></i>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td><span class="badge bg-primary"><?php echo e($guru->nip); ?></span></td>
                                <td><strong><?php echo e($guru->nama); ?></strong></td>
                                <td>
                                    <?php if($guru->jk == 'L'): ?>
                                        <span class="badge bg-secondary">L</span>
                                    <?php elseif($guru->jk == 'P'): ?>
                                        <span class="badge bg-secondary">P</span>
                                    <?php else: ?>
                                        -
                                    <?php endif; ?>
                                </td>
                                <td><span class="badge bg-info"><?php echo e($guru->mapel->nama ?? '-'); ?></span></td>
                                <td>
                                    <?php if($guru->status_pegawai): ?>
                                        <span class="badge bg-success"><?php echo e($guru->status_pegawai); ?></span>
                                    <?php else: ?>
                                        -
                                    <?php endif; ?>
                                </td>
                                <td><i class="fas fa-phone me-1"></i> <?php echo e($guru->no_telp ?? '-'); ?></td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="<?php echo e(route('admin.guru.show', $guru->id)); ?>" class="btn btn-info btn-sm" title="Lihat"><i class="fas fa-eye"></i></a>
                                        <a href="<?php echo e(route('admin.guru.edit', $guru->id)); ?>" class="btn btn-warning btn-sm" title="Edit"><i class="fas fa-edit"></i></a>
                                        <form action="<?php echo e(route('admin.guru.destroy', $guru->id)); ?>" method="POST" class="d-inline" style="margin-left: 5px;">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>
                                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')" title="Hapus"><i class="fas fa-trash"></i></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="8" class="empty-state">
                                    <i class="fas fa-chalkboard-teacher"></i>
                                    <p>Tidak ada data guru</p>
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

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Semester-Genap-6.2026\PRAKTIKUM\Proyek Akhir Tahun\proyek code\Proyek Akhir 3\Sistem-sekolah\resources\views/admin/guru/index.blade.php ENDPATH**/ ?>