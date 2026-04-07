

<?php $__env->startSection('title', 'Galeri - SMPN KUTIME'); ?>

<?php $__env->startSection('content'); ?>
<!-- Page Header -->
<div class="page-header">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center text-white">
                <h1 class="display-4 fw-bold">Galeri</h1>
                <p class="lead">Dokumentasi kegiatan SMPN KUTIME</p>
            </div>
        </div>
    </div>
</div>

<!-- Galeri Foto Section -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Galeri Foto</h2>
            <p class="text-muted">Momen-momen terbaik dari kegiatan sekolah</p>
        </div>
        
        <div class="row">
            <?php $__empty_1 = true; $__currentLoopData = $galeris->where('tipe', 'foto'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $galeri): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="col-md-4 mb-4">
                <div class="card h-100 border-0 shadow">
                    <img src="<?php echo e(asset('storage/' . $galeri->file_path)); ?>" 
                         alt="<?php echo e($galeri->judul); ?>" 
                         class="card-img-top"
                         style="height: 220px; object-fit: cover;">
                    <div class="card-body">
                        <h6 class="card-title fw-bold"><?php echo e($galeri->judul); ?></h6>
                        <?php if($galeri->deskripsi): ?>
                        <p class="card-text text-muted small"><?php echo e($galeri->deskripsi); ?></p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="col-12 text-center">
                <p class="text-muted">Belum ada foto galeri.</p>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Galeri Video Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Galeri Video</h2>
            <p class="text-muted">Video dokumentasi kegiatan sekolah</p>
        </div>
        
        <div class="row">
            <?php $__empty_1 = true; $__currentLoopData = $galeris->where('tipe', 'video'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $galeri): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="col-lg-6 mb-4">
                <div class="card border-0 shadow">
                    <div class="card-body p-0">
                        <div class="video-container">
                            <?php if($galeri->video_url): ?>
                            <iframe width="100%" height="315" src="<?php echo e($galeri->video_url); ?>" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                            <?php endif; ?>
                        </div>
                        <div class="p-3">
                            <h5><?php echo e($galeri->judul); ?></h5>
                            <p class="text-muted mb-0"><?php echo e($galeri->deskripsi ?? 'Video dokumentasi kegiatan sekolah'); ?></p>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="col-12 text-center">
                <p class="text-muted">Belum ada video galeri.</p>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<style>
.video-container {
    position: relative;
    padding-bottom: 56.25%;
    height: 0;
    overflow: hidden;
}

.video-container iframe {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
}
</style>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.frontend', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Semester-Genap-6.2026\PRAKTIKUM\Proyek Akhir Tahun\proyek code\Proyek Akhir 3\Sistem-sekolah\resources\views/frontend/galeri.blade.php ENDPATH**/ ?>