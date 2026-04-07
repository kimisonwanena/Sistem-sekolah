<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'Admin - SMPN_GOYAGE'); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            text-rendering: optimizeLegibility;
        }
        
        body {
            background-color: #f8f9fc;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .sidebar {
            min-height: 100vh;
            background: #2c3e50;
            box-shadow: 0 0 35px 0 rgba(154, 161, 171, 0.15);
        }
        
        .sidebar .nav-link {
            color: #b8c7ce;
            text-decoration: none;
            padding: 12px 20px;
            display: flex;
            align-items: center;
            border-radius: 0;
            transition: all 0.3s ease;
            font-size: 0.9rem;
            font-weight: 500;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            text-rendering: optimizeLegibility;
            letter-spacing: 0.3px;
        }
        
        .sidebar .nav-link:hover {
            background: #34495e;
            color: #ffffff;
            padding-left: 25px;
        }
        
        .sidebar .nav-link.active {
            background: #3498db;
            color: #ffffff;
        }
        
        .sidebar .nav-link i {
            width: 20px;
            text-align: center;
            margin-right: 10px;
        }
        
        /* Submenu Styling */
        .submenu {
            background: #34495e;
            padding-left: 0;
        }
        
        .submenu-link {
            padding: 8px 20px 8px 45px !important;
            font-size: 0.85rem !important;
            color: #95a5a6 !important;
            border-left: 3px solid transparent;
            font-weight: 500 !important;
            -webkit-font-smoothing: antialiased !important;
            -moz-osx-font-smoothing: grayscale !important;
            text-rendering: optimizeLegibility !important;
            letter-spacing: 0.2px !important;
        }
        
        .submenu-link:hover {
            background: #3498db !important;
            color: #ffffff !important;
            border-left: 3px solid #ffffff;
            padding-left: 50px !important;
        }
        
        .submenu-link.active {
            background: #3498db !important;
            color: #ffffff !important;
            border-left: 3px solid #ffffff;
        }
        
        .dropdown-toggle::after {
            float: right;
            margin-top: 8px;
        }
        
        /* Logout Button in Sidebar */
        .btn-logout-sidebar {
            background: linear-gradient(135deg, #ff4757, #ff3742);
            border: none;
            color: white;
            padding: 12px 20px;
            border-radius: 10px;
            font-size: 0.9rem;
            font-weight: 600;
            box-shadow: 0 4px 15px rgba(255, 71, 87, 0.3);
            transition: all 0.3s ease;
        }
        
        .btn-logout-sidebar:hover {
            background: linear-gradient(135deg, #ff3742, #ff2d3a);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(255, 71, 87, 0.4);
            color: white;
        }
        
        .sidebar-brand {
            background: #34495e;
            padding: 20px;
            text-align: center;
            border-bottom: 1px solid #34495e;
        }
        
        .sidebar-brand h5 {
            color: #ffffff;
            margin: 0;
            font-weight: 600;
        }
        
        .sidebar-brand small {
            color: #b8c7ce;
            font-size: 0.8rem;
        }
        
        /* Custom Table Styling - Modern & Colorful */
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            margin-bottom: 20px;
        }
        
        .card-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 12px 12px 0 0 !important;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .card-header h3 {
            margin: 0;
            font-size: 1.25rem;
            font-weight: 600;
        }
        
        .card-header .btn-primary {
            background: white;
            color: #667eea;
            border: none;
            font-weight: 600;
            padding: 8px 16px;
            border-radius: 6px;
            transition: all 0.3s ease;
        }
        
        .card-header .btn-primary:hover {
            background: #f0f0f0;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }
        
        /* Modern Table Styling */
        .table-container {
            overflow-x: auto;
            border-radius: 8px;
        }
        
        .table {
            margin-bottom: 0;
            border-collapse: separate;
            border-spacing: 0;
        }
        
        .table thead th {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 0.5px;
            padding: 14px 16px;
            border: none;
            position: sticky;
            top: 0;
            z-index: 10;
        }
        
        .table thead th:first-child {
            border-top-left-radius: 8px;
        }
        
        .table thead th:last-child {
            border-top-right-radius: 8px;
        }
        
        .table tbody tr {
            transition: all 0.3s ease;
            background: #fff;
        }
        
        .table tbody tr:hover {
            background: linear-gradient(90deg, #f8f9ff 0%, #e8f4f8 100%);
            transform: scale(1.01);
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.15);
        }
        
        .table tbody td {
            padding: 12px 16px;
            vertical-align: middle;
            border-color: #e9ecef;
            font-size: 0.9rem;
        }
        
        .table tbody tr:nth-child(even) {
            background: #f8f9fa;
        }
        
        .table tbody tr:nth-child(even):hover {
            background: linear-gradient(90deg, #f0f4ff 0%, #e8f4f8 100%);
        }
        
        /* Action Buttons */
        .btn-action {
            padding: 6px 10px;
            border-radius: 6px;
            font-size: 0.8rem;
            transition: all 0.3s ease;
            margin-right: 4px;
        }
        
        .btn-action:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        }
        
        .btn-info.btn-action {
            background: #17a2b8;
            border-color: #17a2b8;
            color: white;
        }
        
        .btn-warning.btn-action {
            background: #ffc107;
            border-color: #ffc107;
            color: #212529;
        }
        
        .btn-danger.btn-action {
            background: #dc3545;
            border-color: #dc3545;
            color: white;
        }
        
        .btn-success.btn-action {
            background: #28a745;
            border-color: #28a745;
            color: white;
        }
        
        /* Status Badges */
        .badge-status {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
        }
        
        .badge-aktif {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            color: white;
        }
        
        .badge-tidak-aktif {
            background: linear-gradient(135deg, #dc3545 0%, #e74c3c 100%);
            color: white;
        }
        
        .badge-pending {
            background: linear-gradient(135deg, #ffc107 0%, #fd7e14 100%);
            color: #212529;
        }
        
        /* Row Number Column */
        .table tbody td:first-child {
            font-weight: 700;
            color: #667eea;
            background: #f8f9ff;
            text-align: center;
            width: 60px;
        }
        
        /* Footer Pagination Styling */
        .pagination-wrapper {
            margin-top: 20px;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 8px;
        }
        
        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 40px;
            color: #6c757d;
        }
        
        .empty-state i {
            font-size: 3rem;
            margin-bottom: 15px;
            color: #dee2e6;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-2 sidebar p-0">
                <div class="sidebar-brand">
                    <div class="d-flex align-items-center justify-content-center flex-column text-center">
                        <div class="mb-2">
                            <img src="<?php echo e(asset('images/logo.jpg')); ?>" alt="Logo SMPN_GOYAGE" 
                                 class="rounded-circle" 
                                 style="width: 60px; height: 60px; object-fit: cover; border: 3px solid #ffffff;">
                        </div>
                        <div>
                            <h5 class="mb-1 text-white fw-bold" style="font-size: 1.1rem;">SMPN_GOYAGE</h5>
<small class="text-light opacity-75" style="font-size: 0.85rem;">Portal Modern</small>
                        </div>
                    </div>
                </div>
                
                <nav class="nav flex-column">
                    <a href="<?php echo e(route('admin.dashboard')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.dashboard') ? 'active' : ''); ?>">
                        <i class="fas fa-tachometer-alt"></i>
                        Dashboard
                    </a>
                    
                    <!-- Siswa Menu with Submenu -->
                    <div class="nav-item">
                        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="collapse" data-bs-target="#siswaSubmenu" aria-expanded="false">
                            <i class="fas fa-user-graduate"></i>
                            Siswa
                        </a>
                        <div class="collapse" id="siswaSubmenu">
                            <div class="submenu">
                                <a href="<?php echo e(route('admin.siswa.index')); ?>" class="nav-link submenu-link <?php echo e(request()->routeIs('admin.siswa.*') ? 'active' : ''); ?>">
                                    <i class="fas fa-list"></i>
                                    Data Siswa
                                </a>
                                <a href="<?php echo e(route('admin.absensi.index')); ?>" class="nav-link submenu-link <?php echo e(request()->routeIs('admin.absensi.*') ? 'active' : ''); ?>">
                                    <i class="fas fa-calendar-check"></i>
                                    Absensi Siswa
                                </a>
                                <a href="<?php echo e(route('admin.nilai.index')); ?>" class="nav-link submenu-link <?php echo e(request()->routeIs('admin.nilai.*') ? 'active' : ''); ?>">
                                    <i class="fas fa-star"></i>
                                    Nilai
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Guru Menu with Submenu -->
                    <div class="nav-item">
                        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="collapse" data-bs-target="#guruSubmenu" aria-expanded="false">
                            <i class="fas fa-chalkboard-teacher"></i>
                            Guru
                        </a>
                        <div class="collapse" id="guruSubmenu">
                            <div class="submenu">
                                <a href="<?php echo e(route('admin.guru.index')); ?>" class="nav-link submenu-link <?php echo e(request()->routeIs('admin.guru.*') ? 'active' : ''); ?>">
                                    <i class="fas fa-list"></i>
                                    Data Guru
                                </a>
                                <a href="<?php echo e(route('admin.absensi_guru.index')); ?>" class="nav-link submenu-link <?php echo e(request()->routeIs('admin.absensi_guru.*') ? 'active' : ''); ?>">
                                    <i class="fas fa-calendar-check"></i>
                                    Absensi Guru
                                </a>
                                <a href="<?php echo e(route('admin.jadwal.index')); ?>" class="nav-link submenu-link <?php echo e(request()->routeIs('admin.jadwal.*') ? 'active' : ''); ?>">
                                    <i class="fas fa-clock"></i>
                                    Jadwal
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <a href="<?php echo e(route('admin.kelas.index')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.kelas.*') ? 'active' : ''); ?>">
                        <i class="fas fa-door-open"></i>
                        Kelas
                    </a>
                    
                    <a href="<?php echo e(route('admin.ppdb.index')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.ppdb.*') ? 'active' : ''); ?>">
                        <i class="fas fa-file-alt"></i>
                        PPDB
                    </a>
                    
                    <a href="<?php echo e(route('admin.pengumuman.index')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.pengumuman.*') ? 'active' : ''); ?>">
                        <i class="fas fa-bullhorn"></i>
                        Pengumuman
                    </a>
                    
                    <!-- Users & Settings Menu with Submenu -->
                    <div class="nav-item">
                        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="collapse" data-bs-target="#usersSubmenu" aria-expanded="false">
                            <i class="fas fa-users"></i>
                            Users & Settings
                        </a>
                        <div class="collapse" id="usersSubmenu">
                            <div class="submenu">
                                <a href="<?php echo e(route('admin.users.index')); ?>" class="nav-link submenu-link <?php echo e(request()->routeIs('admin.users.*') ? 'active' : ''); ?>">
                                    <i class="fas fa-user"></i>
                                    Users
                                </a>
                                <a href="<?php echo e(route('admin.galeri.index')); ?>" class="nav-link submenu-link <?php echo e(request()->routeIs('admin.galeri.*') ? 'active' : ''); ?>">
                                    <i class="fas fa-images"></i>
                                    Galeri
                                </a>
                                <a href="<?php echo e(route('admin.struktur_organisasi.index')); ?>" class="nav-link submenu-link <?php echo e(request()->routeIs('admin.struktur_organisasi.*') ? 'active' : ''); ?>">
                                    <i class="fas fa-sitemap"></i>
                                    Struktur Organisasi
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Logout Button in Sidebar -->
                    <div class="nav-item mt-4">
                        <form method="POST" action="<?php echo e(route('logout')); ?>" class="px-3">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="btn btn-logout-sidebar w-100">
                                <i class="fas fa-sign-out-alt me-2"></i>
                                Logout
                            </button>
                        </form>
                    </div>
                </nav>
            </div>
            <div class="col-md-10 p-4">
                <!-- Alert Messages - DITAMBAHKAN -->
                <?php if(session('success')): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle me-2"></i><?php echo e(session('success')); ?>

                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>
                
                <?php if(session('error')): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle me-2"></i><?php echo e(session('error')); ?>

                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>
                
                <?php if($errors->any()): ?>
                    <div class="alert alert-warning alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <strong>Terjadi kesalahan:</strong>
                        <ul>
                            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li><?php echo e($error); ?></li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>
                
                <?php echo $__env->yieldContent('content'); ?>
            </div>
        </div>
    </div>
    
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
<!---->
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <?php echo $__env->yieldContent('scripts'); ?>
</body>
</html>

<?php /**PATH D:\Semester-Genap-6.2026\PRAKTIKUM\Proyek Akhir Tahun\proyek code\Proyek Akhir 3\Sistem-sekolah\resources\views/layouts/admin.blade.php ENDPATH**/ ?>