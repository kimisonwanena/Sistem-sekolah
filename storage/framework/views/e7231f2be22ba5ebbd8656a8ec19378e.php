

<?php $__env->startSection('title', 'Dashboard Admin - SMPN GOYAGE'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <!-- Header Dashboard -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 fw-bold" style="color: #4285f4;">Dashboard Admin</h1>
        <div class="text-muted d-flex align-items-center">
            <i class="fas fa-calendar me-2"></i>
            <span><?php echo e(date('d M Y')); ?></span>
        </div>
    </div>

    <!-- Modern Stats Cards -->
    <div class="row g-4 mb-5">
        <!-- Siswa Card -->
        <div class="col-xl-3 col-md-6">
            <div class="stats-card siswa-card">
                <div class="card-body d-flex align-items-center">
                    <div class="icon-wrapper me-3">
                        <i class="fas fa-user-graduate"></i>
                    </div>
                    <div class="stats-content">
                        <div class="stats-number"><?php echo e($total_siswa ?? 3); ?></div>
                        <div class="stats-label">Siswa</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Guru Card -->
        <div class="col-xl-3 col-md-6">
            <div class="stats-card guru-card">
                <div class="card-body d-flex align-items-center">
                    <div class="icon-wrapper me-3">
                        <i class="fas fa-chalkboard-teacher"></i>
                    </div>
                    <div class="stats-content">
                        <div class="stats-number"><?php echo e($total_guru ?? 1); ?></div>
                        <div class="stats-label">GURU</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- PPDB Card -->
        <div class="col-xl-3 col-md-6">
            <div class="stats-card ppdb-card">
                <div class="card-body d-flex align-items-center">
                    <div class="icon-wrapper me-3">
                        <i class="fas fa-laptop"></i>
                    </div>
                    <div class="stats-content">
                        <div class="stats-number"><?php echo e($total_ppdb ?? 0); ?></div>
                        <div class="stats-label">PPDB</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pengumuman Card -->
        <div class="col-xl-3 col-md-6">
            <div class="stats-card pengumuman-card">
                <div class="card-body d-flex align-items-center">
                    <div class="icon-wrapper me-3">
                        <i class="fas fa-bullhorn"></i>
                    </div>
                    <div class="stats-content">
                        <div class="stats-number"><?php echo e($total_pengumuman ?? 1); ?></div>
                        <div class="stats-label">PENGUMUMAN</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Pengumuman Terbaru Section -->
    <?php if(isset($pengumuman_terbaru) && $pengumuman_terbaru->count() > 0): ?>
    <div class="row mb-5">
        <div class="col-12">
            <div class="pengumuman-section">
                <div class="pengumuman-header">
                    <h5 class="mb-0 text-white fw-bold">Pengumuman Terbaru (5 Terakhir)</h5>
                </div>
                <div class="pengumuman-body">
                    <?php $__currentLoopData = $pengumuman_terbaru; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="pengumuman-item">
                        <div class="pengumuman-content">
                            <h6 class="pengumuman-title"><?php echo e(Str::limit($p->judul ?? 'Kejuangan dari dinas pendidikan', 50)); ?></h6>
                            <small class="pengumuman-date">
                                <i class="fas fa-clock me-1"></i>
                                <?php echo e($p->created_at ? $p->created_at->format('d M Y H:i') : '03 Apr 2026 15:00'); ?>

                            </small>
                        </div>
                        <span class="pengumuman-badge"><?php echo e($p->status ?? 'published'); ?></span>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </div>
    </div>
    <?php else: ?>
    <!-- Default Pengumuman if no data -->
    <div class="row mb-5">
        <div class="col-12">
            <div class="pengumuman-section">
                <div class="pengumuman-header">
                    <h5 class="mb-0 text-white fw-bold">Pengumuman Terbaru (5 Terakhir)</h5>
                </div>
                <div class="pengumuman-body">
                    <div class="pengumuman-item">
                        <div class="pengumuman-content">
                            <h6 class="pengumuman-title">Kejuangan dari dinas pendidikan</h6>
                            <small class="pengumuman-date">
                                <i class="fas fa-clock me-1"></i>
                                03 Apr 2026 15:00
                            </small>
                        </div>
                        <span class="pengumuman-badge">published</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<style>
/* Modern Dashboard Styling */
body {
    background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
    min-height: 100vh;
}

/* Stats Cards */
.stats-card {
    background: white;
    border-radius: 20px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    border: none;
    transition: all 0.3s ease;
    overflow: hidden;
    position: relative;
}

.stats-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
}

.siswa-card::before {
    background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
}

.guru-card::before {
    background: linear-gradient(90deg, #f093fb 0%, #f5576c 100%);
}

.ppdb-card::before {
    background: linear-gradient(90deg, #4facfe 0%, #00f2fe 100%);
}

.pengumuman-card::before {
    background: linear-gradient(90deg, #43e97b 0%, #38f9d7 100%);
}

.stats-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
}

.icon-wrapper {
    width: 60px;
    height: 60px;
    border-radius: 15px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
    color: white;
}

.siswa-card .icon-wrapper {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

.guru-card .icon-wrapper {
    background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
}

.ppdb-card .icon-wrapper {
    background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
}

.pengumuman-card .icon-wrapper {
    background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
}

.stats-number {
    font-size: 2.5rem;
    font-weight: 700;
    color: #2c3e50;
    line-height: 1;
}

.stats-label {
    font-size: 0.9rem;
    font-weight: 600;
    color: #7f8c8d;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

/* Pengumuman Section */
.pengumuman-section {
    background: white;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
}

.pengumuman-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    padding: 20px 25px;
}

.pengumuman-body {
    padding: 0;
}

.pengumuman-item {
    padding: 20px 25px;
    border-bottom: 1px solid #f8f9fa;
    display: flex;
    justify-content: between;
    align-items: center;
    transition: all 0.3s ease;
}

.pengumuman-item:hover {
    background: #f8f9ff;
    padding-left: 35px;
}

.pengumuman-item:last-child {
    border-bottom: none;
}

.pengumuman-content {
    flex: 1;
}

.pengumuman-title {
    font-weight: 600;
    color: #2c3e50;
    margin-bottom: 5px;
    font-size: 1rem;
}

.pengumuman-date {
    color: #7f8c8d;
    font-size: 0.85rem;
}

.pengumuman-badge {
    background: #4285f4;
    color: white;
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: 600;
    text-transform: lowercase;
}

/* Responsive Design */
@media (max-width: 768px) {
    .stats-number {
        font-size: 2rem;
    }
    
    .icon-wrapper {
        width: 50px;
        height: 50px;
        font-size: 20px;
    }
    
    .pengumuman-item {
        flex-direction: column;
        align-items: flex-start;
        gap: 10px;
    }
}
</style>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Semester-Genap-6.2026\PRAKTIKUM\Proyek Akhir Tahun\proyek code\Proyek Akhir 3\Sistem-sekolah\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>