





<?php $__env->startSection('title', $pengumuman->judul . ' - SMPN KUTIME'); ?>


<?php $__env->startSection('content'); ?>


<div class="page-header">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center text-white">
                <h1 class="display-4 fw-bold">Detail Berita</h1>
                <p class="lead">Informasi lengkap dari SMPN KUTIME</p>
            </div>
        </div>
    </div>
</div>


<section class="py-5">
    <div class="container">
        <div class="row">
            
            <div class="col-lg-8 mx-auto">
                
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        
                        <li class="breadcrumb-item"><a href="<?php echo e(route('beranda')); ?>">Beranda</a></li>
                        
                        <li class="breadcrumb-item"><a href="<?php echo e(route('berita')); ?>">Berita</a></li>
                        
                        <li class="breadcrumb-item active" aria-current="page"><?php echo e(Str::limit($pengumuman->judul, 30)); ?></li>
                    </ol>
                </nav>
                
                
                <article class="blog-post">
                    
                    <?php if($pengumuman->file_path): ?>
                        <div class="mb-4">
                            <img src="<?php echo e(asset('storage/' . $pengumuman->file_path)); ?>" alt="<?php echo e($pengumuman->judul); ?>" class="img-fluid rounded" style="max-height: 400px; width: 100%; object-fit: cover;">
                        </div>
                    <?php endif; ?>
                    
                    
                    <div class="mb-4">
                        
                        <span class="badge bg-primary mb-2"><?php echo e($pengumuman->kategori ?? 'Berita'); ?></span>
                        
                        <h2 class="blog-post-title"><?php echo e($pengumuman->judul); ?></h2>
                        
                        
                        <p class="text-muted">
                            <i class="far fa-calendar-alt"></i> <?php echo e($pengumuman->created_at->format('d F Y')); ?>

                            <?php if($pengumuman->hari): ?>
                                <span class="mx-2">|</span>
                                <i class="far fa-calendar-day"></i> <?php echo e($pengumuman->hari); ?>

                            <?php endif; ?>
                            <?php if($pengumuman->jam): ?>
                                <span class="mx-2">|</span>
                                <i class="far fa-clock"></i> <?php echo e(\Carbon\Carbon::parse($pengumuman->jam)->format('H:i')); ?> WIB
                            <?php endif; ?>
                            <span class="mx-2">|</span>
                            <i class="far fa-user"></i> <?php echo e($pengumuman->author ?? 'Admin'); ?>

                        </p>
                    </div>
                    
                    
                    <hr>
                    
                    
                    <div class="blog-content">
                        <?php echo $pengumuman->isi; ?>

                    </div>
                    
                    
                    <hr class="my-4">
                    
                    
                    <div class="d-flex justify-content-between align-items-center">
                        
                        <div class="share-buttons">
                            <span class="me-2">Bagikan:</span>
                            <a href="#" class="btn btn-sm btn-primary"><i class="fab fa-facebook-f"></i></a>
                            <a href="#" class="btn btn-sm btn-info"><i class="fab fa-twitter"></i></a>
                            <a href="#" class="btn btn-sm btn-success"><i class="fab fa-whatsapp"></i></a>
                        </div>
                        
                        <a href="<?php echo e(route('berita')); ?>" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left"></i> Kembali ke Berita
                        </a>
                    </div>
                </article>
            </div>
        </div>
    </div>
</section>


<style>

.blog-content {
    font-size: 1.1rem;
    line-height: 1.8;
}


.blog-content img {
    max-width: 100%;
    height: auto;
    border-radius: 10px;
    margin: 20px 0;
}
</style>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.frontend', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Semester-Genap-6.2026\PRAKTIKUM\Proyek Akhir Tahun\proyek code\Proyek Akhir 3\Sistem-sekolah\resources\views/frontend/berita_detail.blade.php ENDPATH**/ ?>