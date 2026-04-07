

<?php $__env->startSection('title', 'Tambah Galeri'); ?>

<?php $__env->startSection('content'); ?>
<div class="container mt-4">
    <div class="card shadow-sm">
        <div class="card-header bg-white">
            <h4 class="mb-0">
                <i class="fas fa-images me-2 text-primary"></i>
                Tambah Galeri
            </h4>
        </div>

        <div class="card-body">
            
            <?php if($errors->any()): ?>
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li><?php echo e($error); ?></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                </div>
            <?php endif; ?>

            
            <?php if(session('error')): ?>
                <div class="alert alert-danger">
                    <?php echo e(session('error')); ?>

                </div>
            <?php endif; ?>

            
            <form action="/admin/galeri" method="POST" enctype="multipart/form-data">
                <?php echo csrf_field(); ?>

                <div class="mb-3">
                    <label for="judul" class="form-label">Judul <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="judul" name="judul" value="<?php echo e(old('judul')); ?>" required>
                </div>

                <div class="mb-3">
                    <label for="tipe" class="form-label">Tipe <span class="text-danger">*</span></label>
                    <select class="form-select" id="tipe" name="tipe" required>
                        <option value="">Pilih Tipe</option>
                        <option value="foto">Foto</option>
                        <option value="video">Video</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="file" class="form-label">File Foto</label>
                    <input type="file" class="form-control" id="file" name="file" accept="image/*">
                    <small class="text-muted">Max: 5MB. Format: JPEG, PNG, JPG, GIF, WEBP</small>
                </div>

                <div class="mb-3">
                    <label for="video_url" class="form-label">URL Video</label>
                    <input type="url" class="form-control" id="video_url" name="video_url" value="<?php echo e(old('video_url')); ?>" placeholder="https://www.youtube.com/watch?v=...">
                    <small class="text-muted">Masukkan URL video (YouTube, Vimeo, dll)</small>
                </div>

                <div class="mb-3">
                    <label for="deskripsi" class="form-label">Deskripsi</label>
                    <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3"><?php echo e(old('deskripsi')); ?></textarea>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="<?php echo e(route('admin.galeri.index')); ?>" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-1"></i> Kembali
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Semester-Genap-6.2026\PRAKTIKUM\Proyek Akhir Tahun\proyek code\Proyek Akhir 3\Sistem-sekolah\resources\views/admin/galeri/create.blade.php ENDPATH**/ ?>