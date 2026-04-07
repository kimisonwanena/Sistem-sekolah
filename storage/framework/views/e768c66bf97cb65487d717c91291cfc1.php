

<?php $__env->startSection('title', 'Data Nilai'); ?>

<?php $__env->startSection('content'); ?>
<div class="row">
    <div class="col-md-12">
        <div class="card shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="mb-0">
                    <i class="fas fa-star me-2"></i> Data Nilai Siswa
                </h4>
                <a href="<?php echo e(route('admin.nilai.create')); ?>" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus me-1"></i> Tambah Nilai
                </a>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle" id="nilaiTable">
                        <thead class="table-light text-center">
                            <tr>
                                <th width="5%">No</th>
                                <th>NIS</th>
                                <th>Nama Siswa</th>
                                <th>Kelas</th>
                                <th>Mata Pelajaran</th>
                                <th>Jenis Nilai</th>
                                <th>Semester</th>
                                <th>Nilai</th>
                                <th>Grade</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $nilais; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $nilai): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td class="text-center"><?php echo e($loop->iteration); ?></td>
                                <td class="text-center"><?php echo e($nilai->siswa->nis ?? '-'); ?></td>
                                <td>
                                    <strong><?php echo e($nilai->siswa->nama ?? '-'); ?></strong>
                                </td>
                                <td><?php echo e($nilai->siswa->kelas->nama ?? '-'); ?></td>
                                <td><?php echo e($nilai->mapel->nama ?? '-'); ?></td>
                                <td class="text-center">
                                    <?php
                                        $jenisLabel = '';
                                        $jenisClass = '';
                                        switch($nilai->jenis) {
                                            case 'tugas': $jenisLabel = 'Tugas'; $jenisClass = 'info'; break;
                                            case 'uts': $jenisLabel = 'UTS'; $jenisClass = 'primary'; break;
                                            case 'uas': $jenisLabel = 'UAS'; $jenisClass = 'success'; break;
                                            case 'uh': $jenisLabel = 'UH'; $jenisClass = 'warning'; break;
                                            default: $jenisLabel = $nilai->jenis; $jenisClass = 'secondary';
                                        }
                                    ?>
                                    <span class="badge bg-<?php echo e($jenisClass); ?>"><?php echo e($jenisLabel); ?></span>
                                </td>
                                <td class="text-center"><?php echo e($nilai->semester ?? '-'); ?></td>
                                <td class="text-center">
                                    <span class="fw-bold fs-5"><?php echo e($nilai->nilai); ?></span>
                                </td>
                                <td class="text-center">
                                    <?php
                                        $grade = $nilai->grade;
                                        $badgeClass = '';
                                        $badgeStyle = '';
                                        switch($grade) {
                                            case 'A': 
                                                $badgeClass = 'badge-success'; 
                                                $badgeStyle = 'background: linear-gradient(135deg, #28a745 0%, #20c997 100%); color: white;';
                                                break;
                                            case 'B': 
                                                $badgeClass = 'badge-primary'; 
                                                $badgeStyle = 'background: linear-gradient(135deg, #007bff 0%, #6610f2 100%); color: white;';
                                                break;
                                            case 'C': 
                                                $badgeClass = 'badge-warning'; 
                                                $badgeStyle = 'background: linear-gradient(135deg, #ffc107 0%, #fd7e14 100%); color: #212529;';
                                                break;
                                            case 'D': 
                                                $badgeClass = ''; 
                                                $badgeStyle = 'background: linear-gradient(135deg, #fd7e14 0%, #dc3545 100%); color: white;';
                                                break;
                                            case 'E': 
                                                $badgeClass = 'badge-danger'; 
                                                $badgeStyle = 'background: linear-gradient(135deg, #dc3545 0%, #e74c3c 100%); color: white;';
                                                break;
                                        }
                                    ?>
                                    <span class="badge px-3 py-2" style="<?php echo e($badgeStyle); ?> font-size: 14px;">
                                        <strong><?php echo e($grade); ?></strong>
                                    </span>
                                </td>
                                <td class="text-center">
                                    <a href="<?php echo e(route('admin.nilai.edit', $nilai->id)); ?>" 
                                       class="btn btn-sm btn-warning" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>

                                    <form action="<?php echo e(route('admin.nilai.destroy', $nilai->id)); ?>" 
                                          method="POST" class="d-inline">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button type="submit" 
                                                class="btn btn-sm btn-danger"
                                                onclick="return confirm('Yakin hapus data ini?')" 
                                                title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="10" class="text-center py-5">
                                    <div class="empty-state">
                                        <i class="fas fa-star fa-3x mb-3 text-muted"></i>
                                        <p class="text-muted mb-2">Belum ada data nilai</p>
                                        <a href="<?php echo e(route('admin.nilai.create')); ?>" class="btn btn-primary">
                                            <i class="fas fa-plus me-1"></i> Tambah Nilai
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</div>

<style>
    .table th {
        vertical-align: middle;
        text-align: center;
    }
    
    .table td {
        vertical-align: middle;
    }
    
    .badge {
        font-weight: 600;
        padding: 5px 10px;
    }
    
    .empty-state {
        text-align: center;
    }
</style>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Semester-Genap-6.2026\PRAKTIKUM\Proyek Akhir Tahun\proyek code\Proyek Akhir 3\Sistem-sekolah\resources\views/admin/nilai/index.blade.php ENDPATH**/ ?>