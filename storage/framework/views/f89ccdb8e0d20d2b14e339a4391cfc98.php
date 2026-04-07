





<?php $__env->startSection('title', 'Data Siswa'); ?>


<?php $__env->startSection('content'); ?>
<div class="container-fluid p-0">

    
    <div class="row mb-4">
        <div class="col-12">
            <div class="dashboard-header p-4 rounded-4" style="background: linear-gradient(135deg, #0f1111 0%, #0c0c0c 100%);">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h2 class="fw-bold text-white mb-1">
                            <i class="fas fa-user-graduate me-2"></i>Data Siswa
                        </h2>
                        <p class="text-white-50 mb-0">
                            Kelola data siswa SMPN GOYAGE
                        </p>
                    </div>
                    <div class="col-md-4 text-md-end">
                        <div class="text-white">
                            <i class="fas fa-users me-1"></i> 
                            Total: <strong><?php echo e($siswas->total()); ?> Siswa</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    
    <div class="row g-3 mb-4">
        
        <div class="col-md-3 col-sm-6">
            <div class="stat-card stat-card-primary h-100">
                <div class="stat-card-body">
                    <div class="stat-icon">
                        <i class="fas fa-user-graduate"></i>
                    </div>
                    <div class="stat-info">
                        <p class="stat-label">Total Siswa</p>
                        <h3 class="stat-number"><?php echo e($siswas->total()); ?></h3>
                    </div>
                </div>
            </div>
        </div>

        
        <div class="col-md-3 col-sm-6">
            <div class="stat-card stat-card-success h-100">
                <div class="stat-card-body">
                    <div class="stat-icon">
                        <i class="fas fa-link"></i>
                    </div>
                    <div class="stat-info">
                        <p class="stat-label">Akun Terhubung</p>
                        <h3 class="stat-number"><?php echo e($siswa_terhubung ?? 0); ?></h3>
                    </div>
                </div>
            </div>
        </div>

        
        <div class="col-md-3 col-sm-6">
            <div class="stat-card stat-card-warning h-100">
                <div class="stat-card-body">
                    <div class="stat-icon">
                        <i class="fas fa-user-clock"></i>
                    </div>
                    <div class="stat-info">
                        <p class="stat-label">Belum Terhubung</p>
                        <h3 class="stat-number"><?php echo e($siswa_belum_terhubung ?? 0); ?></h3>
                    </div>
                </div>
            </div>
        </div>

        
        <div class="col-md-3 col-sm-6">
            <div class="stat-card stat-card-info h-100">
                <div class="stat-card-body">
                    <div class="stat-icon">
                        <i class="fas fa-door-open"></i>
                    </div>
                    <div class="stat-info">
                        <p class="stat-label">Jumlah Kelas</p>
                        <h3 class="stat-number"><?php echo e($kelas->count()); ?></h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    
    <div class="card">
        
        <div class="card-header">
            <h3><i class="fas fa-list me-2"></i>Daftar Siswa</h3>
            <div class="d-flex gap-2">
                <a href="<?php echo e(route('admin.siswa.hubungkan')); ?>" class="btn btn-info btn-action-custom">
                    <i class="fas fa-link me-1"></i> Hubungkan User
                </a>
                <a href="<?php echo e(route('admin.siswa.create')); ?>" class="btn btn-light btn-action-custom">
                    <i class="fas fa-plus me-1"></i> Tambah Siswa
                </a>
            </div>
        </div>

        
        <div class="card-body">
            
            <form method="GET" action="<?php echo e(route('admin.siswa.index')); ?>" class="mb-4">
                <div class="row g-3">
                    
                    <div class="col-md-4">
                        <div class="input-group">
                            <span class="input-group-text bg-white"><i class="fas fa-search"></i></span>
                            <input type="text" name="search" class="form-control" placeholder="Cari NIS atau Nama..." value="<?php echo e(request('search')); ?>">
                        </div>
                    </div>
                    
                    
                    <div class="col-md-3">
                        <select name="kelas_id" class="form-select">
                            <option value="">-- Semua Kelas --</option>
                            <?php $__currentLoopData = $kelas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($k->id); ?>" <?php echo e(request('kelas_id') == $k->id ? 'selected' : ''); ?>>
                                    <?php echo e($k->nama); ?>

                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    
                    
                    <div class="col-md-3">
                        <select name="status_akun" class="form-select">
                            <option value="">-- Semua Status --</option>
                            <option value="terhubung" <?php echo e(request('status_akun') == 'terhubung' ? 'selected' : ''); ?>>Terhubung</option>
                            <option value="belum" <?php echo e(request('status_akun') == 'belum' ? 'selected' : ''); ?>>Belum Terhubung</option>
                        </select>
                    </div>
                    
                    
                    <div class="col-md-2">
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary flex-grow-1">
                                <i class="fas fa-filter me-1"></i> Filter
                            </button>
                            <a href="<?php echo e(route('admin.siswa.index')); ?>" class="btn btn-secondary">
                                <i class="fas fa-redo"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </form>

            
            <div class="table-container">
                <table class="table table-bordered table-hover">
                    
                    <thead>
                        <tr>
                            <th class="text-center" style="width: 50px;">No</th>
                            <th>NIS</th>
                            <th>Nama</th>
                            <th>Kelas</th>
                            <th>Jenis Kelamin</th>
                            <th>Alamat</th>
                            <th>No. Telp</th>
                            <th>Status Akun</th>
                            <th class="text-center" style="width: 120px;">Aksi</th>
                        </tr>
                    </thead>
                    
                    
                    <tbody>
                        
<?php $__empty_1 = true; $__currentLoopData = $siswas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $siswa): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="siswa-row status-<?php echo e($siswa->user_id ? 'terhubung' : 'belum'); ?>"> 
                            
                            <td class="text-center">
                                <?php echo e(($siswas->currentPage() - 1) * $siswas->perPage() + $loop->iteration); ?>

                            </td>
                            
                            <td>
                                <span class="badge-nis"><?php echo e($siswa->nis); ?></span>
                            </td>
                            
                            <td>
                                <div class="d-flex align-items-center">
                                    <?php if($siswa->foto): ?>
                                        <img src="<?php echo e(asset('storage/' . $siswa->foto)); ?>" alt="" class="rounded-circle me-2" style="width: 35px; height: 35px; object-fit: cover;">
                                    <?php else: ?>
                                        <div class="rounded-circle bg-secondary d-flex align-items-center justify-content-center me-2" style="width: 35px; height: 35px;">
                                            <i class="fas fa-user text-white small"></i>
                                        </div>
                                    <?php endif; ?>
                                    <strong><?php echo e($siswa->nama); ?></strong>
                                </div>
                            </td>
                            
                            <td>
                                <?php echo e($siswa->kelas->nama ?? '-'); ?>

                            </td>
                            
                            <td>
                                <?php echo e($siswa->jk == 'L' ? 'Laki-laki' : ($siswa->jk == 'P' ? 'Perempuan' : '-')); ?>

                            </td>
                            
                            <td><?php echo e($siswa->alamat ?? '-'); ?></td>
                            
                            <td>
                                <?php if($siswa->no_telp): ?>
                                    <i class="fas fa-phone me-1 text-muted"></i> <?php echo e($siswa->no_telp); ?>

                                <?php else: ?>
                                    -
                                <?php endif; ?>
                            </td>
                            <td>
                                
                                <?php if($siswa->user_id): ?>
                                    <span class="badge-status badge-connected">
                                        <i class="fas fa-check-circle me-1"></i> Terhubung
                                    </span>
                                <?php else: ?>
                                    <span class="badge-status badge-disconnected">
                                        <i class="fas fa-times-circle me-1"></i> Belum
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="d-flex justify-content-center gap-1">
                                    
                                    <a href="<?php echo e(route('admin.siswa.show', $siswa->id)); ?>" class="btn btn-action btn-info" title="Lihat">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    
                                    <a href="<?php echo e(route('admin.siswa.edit', $siswa->id)); ?>" class="btn btn-action btn-warning" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    
                                    <form action="<?php echo e(route('admin.siswa.destroy', $siswa->id)); ?>" method="POST" class="d-inline">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button type="submit" class="btn btn-action btn-danger" onclick="return confirm('Yakin hapus?')" title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="9" class="empty-state">
                                <i class="fas fa-user-graduate fa-3x mb-3"></i>
                                <p>Tidak ada data siswa</p>
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            
            <?php if($siswas->hasPages()): ?>
            <div class="pagination-wrapper">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="text-muted">
                        Menampilkan <?php echo e($siswas->firstItem() ?? 0); ?> - <?php echo e($siswas->lastItem() ?? 0); ?> dari <?php echo e($siswas->total()); ?> data
                    </div>
                    <?php echo e($siswas->links('pagination::bootstrap-5')); ?>

                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>


<style>
    
    .dashboard-header {
        box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
    }

    
    .stat-card {
        border-radius: 16px;
        overflow: hidden;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    }

    
    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
    }

    
    .stat-card-body {
        padding: 20px;
        display: flex;
        align-items: center;
        gap: 15px;
    }

    
    .stat-icon {
        width: 50px;
        height: 50px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.3rem;
        color: white;
        flex-shrink: 0;
    }

    
    .stat-info {
        flex: 1;
    }

    
    .stat-label {
        font-size: 0.8rem;
        color: rgba(255, 255, 255, 0.8);
        margin-bottom: 0;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    
    .stat-number {
        font-size: 1.5rem;
        font-weight: 700;
        color: white;
        margin-bottom: 0;
        line-height: 1;
    }

    
    .stat-card-primary { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
    .stat-card-primary .stat-icon { background: rgba(255, 255, 255, 0.2); }

    .stat-card-success { background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); }
    .stat-card-success .stat-icon { background: rgba(255, 255, 255, 0.2); }

    .stat-card-warning { background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); }
    .stat-card-warning .stat-icon { background: rgba(255, 255, 255, 0.2); }

    .stat-card-info { background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); }
.stat-card-info .stat-icon { background: rgba(255, 255, 255, 0.2); }

    /* ENHANCED TABLE STYLES */
    .table-container table {
        box-shadow: 0 8px 32px rgba(0,0,0,0.1);
        border-radius: 12px;
        overflow: hidden;
        background: white;
    }

    .table-container .table thead th {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
        color: white !important;
        font-weight: 700 !important;
        padding: 18px 16px !important;
        border: none !important;
        font-size: 0.9rem !important;
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4) !important;
        position: relative;
    }
    .table-container .table thead th::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: linear-gradient(90deg, #667eea, #764ba2, #667eea);
    }

    .table-container .table tbody tr.siswa-row:nth-child(even) {
        background-color: rgba(102, 126, 234, 0.02) !important;
    }

    .table-container .table tbody tr.siswa-row:nth-child(odd) {
        background-color: rgba(255, 255, 255, 1) !important;
    }

    /* Status-based row colors - RELIABLE */
    .status-terhubung {
        background-color: rgba(40, 167, 69, 0.1) !important;
        border-left: 5px solid #28a745 !important;
    }
    .status-belum {
        background-color: rgba(220, 53, 69, 0.1) !important;
        border-left: 5px solid #dc3545 !important;
    }

    .table-container .table tbody tr.siswa-row:hover {
        background-color: linear-gradient(90deg, rgba(102, 126, 234, 0.15), rgba(118, 75, 162, 0.15)) !important;
        transform: translateY(-1px) scale(1.005) !important;
        box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3) !important;
        transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1) !important;
    }

    /* Text colors */
    .badge-nis { color: #fff !important; text-shadow: 0 1px 2px rgba(0,0,0,0.2); }
    strong { color: #2c3e50 !important; font-weight: 700 !important; }
    .table td { color: #34495e; font-weight: 500; }
    .badge-kelas, .badge-lakilaki, .badge-perempuan { 
        box-shadow: 0 2px 8px rgba(0,0,0,0.15);
        text-shadow: 0 1px 1px rgba(0,0,0,0.1);
    }

    .badge-status {
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        transition: all 0.3s ease;
    }

    .badge-status:hover {
        transform: translateY(-2px) scale(1.05);
        box-shadow: 0 8px 25px rgba(0,0,0,0.25);
    }

    
    .card-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
        color: white;
        border-radius: 12px 12px 0 0 !important;
        padding: 15px 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
    }

    .card-header h3 {
        margin: 0;
        font-size: 1.25rem;
        font-weight: 600;
    }

    
    .btn-action-custom {
        padding: 8px 16px;
        border-radius: 6px;
        font-weight: 600;
        font-size: 0.9rem;
        transition: all 0.3s ease;
        border: none;
    }

    .btn-action-custom:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }

    .btn-light {
        background: white;
        color: #667eea;
    }

    .btn-info {
        background: #17a2b8;
        color: white;
    }

    
    .badge-nis {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 0.8rem;
        font-weight: 600;
    }

    .badge-kelas {
        background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
        color: white;
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 0.8rem;
        font-weight: 600;
    }

    .badge-lakilaki {
        background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        color: white;
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 0.8rem;
    }

    .badge-perempuan {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        color: white;
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 0.8rem;
    }

    
    .badge-status {
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
        display: inline-block;
    }

    .badge-connected {
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        color: white;
    }

    .badge-disconnected {
        background: linear-gradient(135deg, #dc3545 0%, #e74c3c 100%);
        color: white;
    }

    
    .empty-state {
        text-align: center;
        padding: 40px;
        color: #6c757d;
    }

    .empty-state i {
        color: #dee2e6;
    }

    
    .pagination-wrapper {
        margin-top: 20px;
        padding: 15px;
        background: #f8f9fa;
        border-radius: 8px;
    }

    .pagination {
        margin: 0;
    }

    .page-link {
        color: #667eea;
        border-radius: 6px;
        margin: 0 2px;
    }

    .page-item.active .page-link {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-color: #667eea;
    }

    
    @media (max-width: 768px) {
        .card-header {
            flex-direction: column;
            align-items: flex-start;
        }
        
        .card-header .d-flex {
            width: 100%;
        }
        
        .btn-action-custom {
            flex: 1;
        }
        
        .table-container {
            font-size: 0.85rem;
        }
    }
</style>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Semester-Genap-6.2026\PRAKTIKUM\Proyek Akhir Tahun\proyek code\Proyek Akhir 3\Sistem-sekolah\resources\views/admin/siswa/index.blade.php ENDPATH**/ ?>