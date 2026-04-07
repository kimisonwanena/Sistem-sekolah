

<?php $__env->startSection('title', 'Data Pengumuman'); ?>

<?php $__env->startSection('content'); ?>
<div class="container mt-4">
    <div class="card shadow-sm">

        
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0">
                <i class="fas fa-bullhorn me-2 text-primary"></i>
                Data Pengumuman
            </h4>

            <a href="<?php echo e(route('admin.pengumuman.create')); ?>" 
               class="btn btn-primary">
                <i class="fas fa-plus me-1"></i> 
                Tambah Pengumuman
            </a>
        </div>

        
        <div class="card-body">

            <?php if(session('success')): ?>
                <div class="alert alert-success">
                    <?php echo e(session('success')); ?>

                </div>
            <?php endif; ?>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr class="text-center">
                            <th width="5%">No</th>
                            <th width="18%">Judul</th>
                            <th width="12%">Kategori</th>
                            <th width="8%">Hari</th>
                            <th width="8%">Jam</th>
                            <th width="17%">Isi</th>
                            <th width="10%">Tanggal</th>
                            <th width="22%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $pengumumans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pengumuman): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td class="text-center"><?php echo e($loop->iteration); ?></td>

                            <td>
                                <strong><?php echo e($pengumuman->judul); ?></strong>
                            </td>

                            <td class="text-center">
                                <span class="badge bg-info text-dark">
                                    <?php echo e(ucfirst($pengumuman->kategori ?? '-')); ?>

                                </span>
                            </td>

                            <td class="text-center">
                                <?php echo e($pengumuman->hari ?? '-'); ?>

                            </td>

                            <td class="text-center">
                                <?php echo e($pengumuman->jam ? \Carbon\Carbon::parse($pengumuman->jam)->format('H:i') : '-'); ?>

                            </td>

                            <td>
                                <?php echo e(\Illuminate\Support\Str::limit($pengumuman->isi, 40)); ?>

                            </td>

                            <td class="text-center">
                                <span class="badge bg-primary">
                                    <?php echo e($pengumuman->tgl_post); ?>

                                </span>
                            </td>

                            <td class="text-center">
                                <a href="<?php echo e(route('admin.pengumuman.show', $pengumuman->id)); ?>" 
                                   class="btn btn-sm btn-info text-white"
                                   title="Lihat">
                                    <i class="fas fa-eye"></i>
                                </a>

                                <a href="<?php echo e(route('admin.pengumuman.edit', $pengumuman->id)); ?>" 
                                   class="btn btn-sm btn-warning"
                                   title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>

                                <form action="<?php echo e(route('admin.pengumuman.destroy', $pengumuman->id)); ?>" 
                                      method="POST" 
                                      class="d-inline">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit" 
                                            class="btn btn-sm btn-danger"
                                            onclick="return confirm('Yakin ingin menghapus pengumuman ini?')"
                                            title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">
                                <i class="fas fa-bullhorn fa-2x mb-2"></i>
                                <br>
                                Belum ada pengumuman
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Semester-Genap-6.2026\PRAKTIKUM\Proyek Akhir Tahun\proyek code\Proyek Akhir 3\Sistem-sekolah\resources\views/admin/pengumuman/index.blade.php ENDPATH**/ ?>