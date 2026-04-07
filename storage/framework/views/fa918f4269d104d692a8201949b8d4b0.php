


<?php $__env->startSection('title', 'Dashboard Siswa - SMPN Kutime'); ?>

<?php $__env->startSection('content'); ?>
<!-- Premium CDNs -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.9.3/dist/confetti.browser.min.js"></script>

<div class="dashboard-bg min-vh-100 py-4">

    <!-- Hero Header with Profile -->
    <div class="container-xl">
        <div class="row">
            <div class="col-12">
                <div class="dashboard-hero p-5 mb-5 position-relative overflow-hidden">
                    <div class="row align-items-center">
                        <div class="col-lg-3 text-center mb-4 mb-lg-0">
                            <img src="<?php echo e($siswa->foto ? asset('storage/' . $siswa->foto) : 'https://ui-avatars.com/api/?name=' . urlencode($siswa->nama ?? Auth::user()->name) . '&size=200&background=4F46E5&color=fff'); ?>" 
                                 alt="Foto <?php echo e($siswa->nama ?? ''); ?>" class="profile-hero-img img-fluid mx-auto d-block">
                            <?php if($siswa): ?>
                                <p class="mt-3 mb-0 text-white-50 fw-semibold">Kelas <?php echo e($siswa->kelas->nama_kelas ?? 'Belum ditetapkan'); ?></p>
                            <?php endif; ?>
                        </div>
                        <div class="col-lg-6">
                            <h1 class="display-3 fw-bold mb-3 lh-1" style="background: linear-gradient(45deg, #ffffff, #e0e7ff); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">
                                <i class="fas fa-rocket me-3 text-primary opacity-75"></i>Selamat Datang!
                            </h1>
                            <h2 class="display-5 fw-bold mb-4 text-white" style="text-shadow: 0 4px 12px rgba(0,0,0,0.3);">
                                <?php echo e($siswa->nama ?? Auth::user()->name ?? 'Siswa SMPN Kutime'); ?>

                            </h2>
                            <div class="d-flex flex-wrap gap-2 mb-4">
                                <span class="badge px-4 py-2 fs-6 fw-semibold pulse-glow" style="background: var(--success); color: white; box-shadow: 0 4px 12px rgba(16,185,129,0.4);">
                                    <i class="fas fa-circle-check me-2"></i>Aktif
                                </span>
                                <span class="badge px-4 py-2 fs-6 fw-semibold" style="background: var(--info); color: white; box-shadow: 0 4px 12px rgba(59,130,246,0.4);">
                                    <i class="fas fa-shield-check me-2"></i>Ter-Verifikasi
                                </span>
                                <?php if(($rata_nilai ?? 0) >= 80): ?>
                                    <span class="badge px-4 py-2 fs-6 fw-semibold" style="background: var(--warning); color: white;">
                                        <i class="fas fa-crown me-2"></i>Prestasi!
                                    </span>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="col-lg-3 text-lg-end text-center mt-4 mt-lg-0">
                            <div class="clock-container p-4 bg-white/30 backdrop-blur-xl rounded-3xl shadow-2xl border border-white/20 mx-auto mx-lg-0" style="max-width: 250px;">
                                <div class="h2 fw-bold mb-1 lh-1 text-shadow-lg" style="background: linear-gradient(135deg, #ffffff, #f0f9ff); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;" id="currentTime">
                                    <?php echo e(\Carbon\Carbon::now('Asia/Makassar')->format('H:i:s')); ?>

                                </div>
                                <div class="text-white-50 h5 fw-light mb-0 opacity-90" id="currentDate">
                                    <?php echo e(\Carbon\Carbon::now('Asia/Makassar')->translatedFormat('l, d F Y')); ?>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container-xl">
        <!-- Charts & KPIs -->
        <div class="row g-4 mb-5">
            <div class="col-xl-6 col-lg-6">
                <div class="stat-card stat-primary h-100 p-4 fade-in">
                    <div class="d-flex align-items-center mb-4">
                        <div class="stat-icon primary">
                            <i class="fas fa-calendar-check"></i>
                        </div>
                        <h5 class="mb-0 ms-3 fw-semibold text-indigo">Absensi Bulan Ini</h5>
                    </div>
                    <div class="chart-container">
                        <canvas id="absensiChart"></canvas>
                    </div>
                    <div class="mt-3 text-center">
                        <small class="text-muted">Total: <?php echo e($total_absensi ?? 0); ?> hari</small>
                    </div>
                </div>
            </div>
            <div class="col-xl-6 col-lg-6">
                <div class="stat-card stat-warning h-100 p-4 fade-in">
                    <div class="d-flex align-items-center mb-4">
                        <div class="stat-icon warning">
                            <i class="fas fa-star"></i>
                        </div>
                        <h5 class="mb-0 ms-3 fw-semibold text-warning">Rata-rata Nilai</h5>
                    </div>
                    <div class="chart-container">
                        <canvas id="nilaiChart"></canvas>
                    </div>
                    <div class="mt-3 text-center">
                        <span class="h4 fw-bold text-warning"><?php echo e(number_format($rata_nilai ?? 0, 1)); ?></span>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 col-md-6">
                <div class="stat-card stat-success h-100 p-4 fade-in">
                    <div class="d-flex align-items-center mb-3">
                        <div class="stat-icon success">
                            <i class="fas fa-book-open"></i>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="mb-1 text-muted">Materi Tersedia</h6>
                            <div class="h3 fw-bold text-success mb-0"><?php echo e($total_materi ?? 0); ?></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 col-md-6">
                <div class="stat-card stat-info h-100 p-4 fade-in">
                    <div class="d-flex align-items-center mb-3">
                        <div class="stat-icon info">
                            <i class="fas fa-calendar-days"></i>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="mb-1 text-muted">Jadwal Minggu</h6>
                            <div class="h3 fw-bold text-primary mb-0"><?php echo e($total_jadwal ?? 0); ?></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Profile & Wali Kelas -->
        <div class="row g-4 mb-5">
            <div class="col-lg-8">
                <div class="profile-card h-100 p-4 fade-in">
                    <div class="row">
                        <div class="col-md-3 text-center mb-3 mb-md-0">
                            <img src="<?php echo e($siswa->foto ? asset('storage/' . $siswa->foto) : 'https://ui-avatars.com/api/?name=' . urlencode($siswa->nama) . '&size=150&background=4F46E5&color=fff'); ?>" 
                                 alt="Profil" class="profile-hero-img">
                        </div>
                        <div class="col-md-9">
                            <h4 class="fw-bold mb-2"><?php echo e($siswa->nama ?? ''); ?></h4>
                            <p class="text-muted mb-3"><?php echo e($siswa->nis ?? ''); ?> • <?php echo e($siswa->kelas->nama_kelas ?? ''); ?></p>
                            <div class="d-flex gap-2 flex-wrap">
                                <a href="<?php echo e(route('siswa.profil.index')); ?>" class="btn btn-outline-primary">
                                    <i class="fas fa-edit"></i> Edit Profil
                                </a>
                                <button class="btn btn-success" onclick="shareProfile()">
                                    <i class="fas fa-share"></i> Bagikan
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <?php if($wali_kelas): ?>
                <div class="wali-card h-100 p-4 fade-in">
                    <h5 class="fw-bold mb-3 text-success">
                        <i class="fas fa-chalkboard-teacher me-2"></i>Wali Kelas
                    </h5>
                    <img src="<?php echo e($wali_kelas->foto ?? 'https://ui-avatars.com/api/?name=' . urlencode($wali_kelas->nama) . '&size=100'); ?>" 
                         alt="<?php echo e($wali_kelas->nama); ?>" class="rounded-circle mx-auto d-block mb-3" style="width:80px;height:80px;object-fit:cover;">
                    <h6 class="fw-bold mb-1"><?php echo e($wali_kelas->nama); ?></h6>
                    <p class="text-muted small mb-3"><?php echo e($wali_kelas->mapel ?? ''); ?></p>
                    <a href="https://wa.me/<?php echo e($wali_kelas->no_hp ?? '62'); ?>?text=Halo Pak/Bu <?php echo e($wali_kelas->nama); ?>" 
                       class="wali-contact d-block text-center mb-2">
                        <i class="fab fa-whatsapp me-1"></i>Chat WA
                    </a>
                    <small class="text-success fw-semibold">Online</small>
                </div>
                <?php else: ?>
                <div class="stat-card h-100 p-4 text-center fade-in">
                    <i class="fas fa-user-slash fa-3x text-muted mb-3"></i>
                    <h6 class="text-muted">Wali Kelas Belum Ditetapkan</h6>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Pengumuman Card Only (Simplified as per user) -->
        <div class="row g-4">
            <div class="col-12">
                <div class="announcement-card h-100 fade-in">
                    <div class="p-4 border-bottom">
                        <h5 class="mb-0 fw-semibold">
                            <i class="fas fa-bullhorn me-2 text-warning"></i>Pengumuman Terbaru
                        </h5>
                    </div>
                    <div class="p-3" style="max-height: 400px; overflow-y: auto;">
                        <?php if($pengumuman_terbaru && $pengumuman_terbaru->count() > 0): ?>
                            <?php $__currentLoopData = $pengumuman_terbaru->take(6); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pengumuman): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="ann-item shadow-sm mb-3">
                                    <div class="d-flex align-items-start">
                                        <div class="ann-icon mt-1 me-3 bg-warning text-white rounded-circle d-flex align-items-center justify-content-center" style="width:40px;height:40px;font-size:1rem;">
                                            <i class="fas fa-circle"></i>
                                        </div>
                                        <div class="flex-grow-1">
                                            <h6 class="fw-semibold mb-1 lh-sm"><?php echo e(Str::limit($pengumuman->judul, 55)); ?></h6>
                                            <small class="text-muted">
                                                <i class="fas fa-clock me-1"></i><?php echo e(\Carbon\Carbon::parse($pengumuman->created_at)->diffForHumans()); ?>

                                            </small>
                                            <?php if($pengumuman->file): ?>
                                            <div class="mt-2">
                                                <small class="badge bg-light text-dark">📎 Lampiran</small>
                                            </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <?php else: ?>
                            <div class="p-5 text-center">
                                <i class="fas fa-bullhorn fa-3x text-muted mb-4 opacity-50"></i>
                                <h6 class="text-muted">Tidak ada pengumuman</h6>
                                <p class="text-muted-50 small">Cek lagi nanti!</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>


<script>
(function() {
    'use strict';
    
    // Live Clock WIT
    function updateClock() {
        const now = new Date();
        document.getElementById('currentTime').textContent = now.toLocaleTimeString('id-ID', {
            hour12: false, timeZone: 'Asia/Makassar', hour: '2-digit', minute: '2-digit', second: '2-digit'
        });
        document.getElementById('currentDate').textContent = now.toLocaleDateString('id-ID', {
            weekday: 'long', year: 'numeric', month: 'long', day: 'numeric', timeZone: 'Asia/Makassar'
        });
    }
    updateClock();
    setInterval(updateClock, 1000);
    
    // Charts
    ['absensiChart', 'nilaiChart'].forEach(id => {
        const ctx = document.getElementById(id)?.getContext('2d');
        if (ctx) {
            new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: id === 'absensiChart' ? ['Hadir', 'Sakit', 'Ijin', 'Alpa'] : ['A', 'B', 'C', 'D'],
                    datasets: [{
                        data: id === 'absensiChart' ? [<?php echo e($absensi_hadir ?? 0); ?>, <?php echo e(max(0, ($total_absensi ?? 0) - ($absensi_hadir ?? 0)) * 0.7); ?>] : [<?php echo e($rata_nilai ?? 0 >=80 ? 60 : 30); ?>, 40],
                        backgroundColor: ['#10b981', '#f59e0b', '#3b82f6', '#ef4444'],
                        borderWidth: 0, cutout: '60%'
                    }]
                },
                options: {
                    responsive: true, maintainAspectRatio: false,
                    plugins: { legend: { position: 'bottom', labels: { padding: 20, usePointStyle: true } } }
                }
            });
        }
    });
    
    // Confetti high grades
    <?php if(($rata_nilai ?? 0) >= 80): ?>
        setTimeout(() => confetti({ particleCount: 100, spread: 70, origin: { y: 0.6 }, colors: ['#10b981', '#fbbf24', '#3b82f6'] }), 500);
    <?php endif; ?>
    
    // Scroll Animations
    new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if (entry.isIntersecting) entry.target.classList.add('fade-in');
        });
    }).observe(document.querySelectorAll('.stat-card, .profile-card'));
    
    // Quick Cards Hover
    document.querySelectorAll('.quick-card').forEach(card => {
        card.onmouseenter = () => card.style.transform = 'translateY(-8px)';
        card.onmouseleave = () => card.style.transform = '';
    });
    
    window.shareProfile = () => {
        if (navigator.share) navigator.share({ title: 'Profil Siswa SMPN Kutime', url: location.href });
        else navigator.clipboard.writeText(location.href), alert('Link disalin!');
    };
})();
</script>

<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.siswa', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Semester-Genap-6.2026\PRAKTIKUM\Proyek Akhir Tahun\proyek code\Proyek Akhir 3\Sistem-sekolah\resources\views/siswa/dashboard.blade.php ENDPATH**/ ?>