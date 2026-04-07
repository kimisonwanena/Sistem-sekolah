<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'Admin - SMPN_GOYAGE'); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background-color: #f8f9fc;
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
        
        .topbar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        
        .navbar-nav .nav-link {
            color: rgba(255,255,255,0.8) !important;
            padding: 0.75rem 1rem;
        }
        
        .navbar-nav .nav-link:hover {
            background: rgba(255,255,255,0.1);
            border-radius: 0.35rem;
        }
        
        /* Rapi dashboard styles */
        .stats-card {
            transition: all 0.3s ease;
            border: none;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        .stats-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
        }
        .stats-card .card-body {
            padding: 1.5rem;
        }
        .stats-icon {
            font-size: 2.5rem;
            opacity: 0.9;
        }
        .link-card {
            transition: all 0.3s ease;
            border: none;
            text-decoration: none;
        }
        .link-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.2);
        }
        .table th {
            background: #3498db;
            color: white;
            font-weight: bold;
        }
        .btn {
            margin: 2px;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-2 sidebar p-0">
                <div class="sidebar-brand">
                    <h5>SMPN_GOYAGE</h5>
                    <small>Admin Panel Lama</small>
                </div>
                <nav class="nav flex-column">
                    <a href="<?php echo e(route('admin.dashboard')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.dashboard') ? 'active' : ''); ?>">
                        <i class="fas fa-tachometer-alt"></i> Dashboard
                    </a>
                    <a href="<?php echo e(route('admin.siswa.index')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.siswa.*') ? 'active' : ''); ?>">
                        <i class="fas fa-users"></i> Siswa
                    </a>
                    <a href="<?php echo e(route('admin.guru.index')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.guru.*') ? 'active' : ''); ?>">
                        <i class="fas fa-chalkboard-teacher"></i> Guru
                    </a>
                    <a href="<?php echo e(route('admin.kelas.index')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.kelas.*') ? 'active' : ''); ?>">
                        <i class="fas fa-chalkboard"></i> Kelas
                    </a>
                    <a href="<?php echo e(route('admin.ppdb.index')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.ppdb.*') ? 'active' : ''); ?>">
                        <i class="fas fa-file-alt"></i> PPDB
                    </a>
                    <a href="<?php echo e(route('admin.pengumuman.index')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.pengumuman.*') ? 'active' : ''); ?>">
                        <i class="fas fa-bullhorn"></i> Pengumuman
                    </a>
                    <a href="<?php echo e(route('admin.users.index')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.users.*') ? 'active' : ''); ?>">
                        <i class="fas fa-user-cog"></i> Users
                    </a>
                </nav>
            </div>
            
            <!-- Topbar Navbar -->
            <div class="col-md-10 p-0">
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
                    <ul class="navbar-nav ml-auto">
                        <li class="nav-item dropdown no-arrow">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button">
                                <i class="fas fa-user-circle fa-2x text-gray-600"></i>
                            </a>
                        </li>
                        <li class="nav-item dropdown no-arrow mx-1">
                            <a class="nav-link dropdown-toggle" href="#" id="alertsDropdown" role="button">
                                <i class="fas fa-bell fa-2x text-gray-600"></i>
                            </a>
                        </li>
                        <li class="nav-item dropdown no-arrow">
                            <a class="nav-link" href="/" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                <i class="fas fa-sign-out-alt fa-2x text-gray-600"></i> Home
                            </a>
                            <form id="logout-form" action="<?php echo e(route('logout')); ?>" method="POST" class="d-none">
                                <?php echo csrf_field(); ?>
                            </form>
                        </li>
                    </ul>
                </nav>
                <div class="p-4">
                    <?php echo $__env->yieldContent('content'); ?>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <?php echo $__env->yieldContent('scripts'); ?>
</body>
</html>
<?php /**PATH D:\Semester-Genap-6.2026\PRAKTIKUM\Proyek Akhir Tahun\proyek code\Proyek Akhir 3\Sistem-sekolah\resources\views/layouts/admin_old.blade.php ENDPATH**/ ?>