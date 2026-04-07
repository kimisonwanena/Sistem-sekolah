

<?php $__env->startSection('title', 'Data Galeri'); ?>

<?php $__env->startSection('content'); ?>
<div class="container mt-4">
    <div class="card shadow-sm">

        
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0">
                <i class="fas fa-images me-2 text-primary"></i>
                Data Galeri
            </h4>

            <a href="<?php echo e(route('admin.galeri.create')); ?>" 
               class="btn btn-primary">
                <i class="fas fa-plus me-1"></i> 
                Tambah Galeri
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
                            <th width="15%">Gambar</th>
                            <th width="15%">Judul</th>
                            <th width="20%">Deskripsi</th>
                            <th width="10%">Tipe</th>
                            <th width="10%">Tanggal</th>
                            <th width="15%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $galeris; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $galeri): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td class="text-center"><?php echo e($loop->iteration); ?></td>

                            <td class="text-center">
                                <?php if($galeri->tipe === 'foto' && $galeri->file_path): ?>
                                    <img src="<?php echo e(asset('storage/' . $galeri->file_path)); ?>" 
                                         alt="<?php echo e($galeri->judul); ?>" 
                                         class="img-thumbnail"
                                         style="max-height: 60px; max-width: 80px;">
                                <?php elseif($galeri->tipe === 'video' && $galeri->video_url): ?>
                                    <i class="fab fa-youtube text-danger fa-2x"></i>
                                <?php else: ?>
                                    <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>

                            <td>
                                <strong><?php echo e($galeri->judul); ?></strong>
                            </td>

                            <td>
                                <?php echo e($galeri->deskripsi ? Str::limit($galeri->deskripsi, 50) : '-'); ?>

                            </td>

                            <td class="text-center">
                                <?php if($galeri->tipe === 'foto'): ?>
                                    <span class="badge bg-success">
                                        <i class="fas fa-image me-1"></i> Foto
                                    </span>
                                <?php else: ?>
                                    <span class="badge bg-danger">
                                        <i class="fas fa-video me-1"></i> Video
                                    </span>
                                <?php endif; ?>
                            </td>

                            <td class="text-center">
                                <span class="badge bg-primary">
                                    <?php echo e($galeri->created_at->format('d-m-Y')); ?>

                                </span>
                            </td>

                            <td class="text-center">
                                <a href="<?php echo e(route('admin.galeri.show', $galeri->id)); ?>" 
                                   class="btn btn-sm btn-info text-white"
                                   title="Lihat">
                                    <i class="fas fa-eye"></i>
                                </a>

                                <a href="<?php echo e(route('admin.galeri.edit', $galeri->id)); ?>" 
                                   class="btn btn-sm btn-warning"
                                   title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>

                                <form action="<?php echo e(route('admin.galeri.destroy', $galeri->id)); ?>" 
                                      method="POST" 
                                      class="d-inline">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit" 
                                            class="btn btn-sm btn-danger"
                                            onclick="return confirm('Yakin ingin menghapus galeri ini?')"
                                            title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">
                                <i class="fas fa-images fa-2x mb-2"></i>
                                <br>
                                Belum ada galeri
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

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Semester-Genap-6.2026\PRAKTIKUM\Proyek Akhir Tahun\proyek code\Proyek Akhir 3\Sistem-sekolah\resources\views/admin/galeri/index.blade.php ENDPATH**/ ?>