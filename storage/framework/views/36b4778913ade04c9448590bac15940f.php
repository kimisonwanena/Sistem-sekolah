

<?php $__env->startSection('title', 'OSIS & MPK'); ?>

<?php $__env->startSection('content'); ?>
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h3><i class="fas fa-users me-2"></i>Data OSIS & MPK</h3>
            </div>
            <div class="card-body">
                
                <ul class="nav nav-tabs" id="myTab" role="tablist">
                    <li class="nav-item">
                        <button class="nav-link active" id="osis-tab" data-bs-toggle="tab" data-bs-target="#osis" type="button">
                            <i class="fas fa-user-tie me-2"></i>OSIS
                        </button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" id="mpk-tab" data-bs-toggle="tab" data-bs-target="#mpk" type="button">
                            <i class="fas fa-balance-scale me-2"></i>MPK
                        </button>
                    </li>
                </ul>
                
                
                <div class="tab-content mt-4" id="myTabContent">
                    
                    <div class="tab-pane fade show active" id="osis" role="tabpanel">
                        <h5 class="mb-3"><i class="fas fa-user-tie me-2"></i>Struktur Kepengurusan OSIS</h5>
                        <?php if($osis->count() > 0): ?>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th class="text-center" style="width: 60px;">No</th>
                                            <th class="text-center">Foto</th>
                                            <th>Nama</th>
                                            <th>Jabatan</th>
                                            <th>Kelas</th>
                                            <th>Periode</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $__currentLoopData = $osis; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <tr>
                                                <td class="text-center"><?php echo e($key + 1); ?></td>
                                                <td class="text-center">
                                                    <?php if($item->foto): ?>
                                                        <img src="<?php echo e(asset('storage/' . $item->foto)); ?>" 
                                                             alt="<?php echo e($item->nama); ?>" 
                                                             style="width: 45px; height: 45px; object-fit: cover; border-radius: 50%;">
                                                    <?php else: ?>
                                                        <img src="<?php echo e(asset('images/123.jpg')); ?>" 
                                                             alt="Default" 
                                                             style="width: 45px; height: 45px; object-fit: cover; border-radius: 50%;">
                                                    <?php endif; ?>
                                                </td>
                                                <td><strong><?php echo e($item->nama); ?></strong></td>
                                                <td>
                                                    <?php if($item->kategori == 'pengurus'): ?>
                                                        <span class="badge bg-primary"><?php echo e($item->jabatan); ?></span>
                                                    <?php else: ?>
                                                        <span class="badge bg-info"><?php echo e($item->nama_jabatan ?? $item->jabatan); ?></span>
                                                    <?php endif; ?>
                                                </td>
                                                <td><?php echo e($item->kelas ?? '-'); ?></td>
                                                <td><?php echo e($item->periode); ?></td>
                                            </tr>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle me-2"></i>Belum ada data OSIS
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    
                    <div class="tab-pane fade" id="mpk" role="tabpanel">
                        <h5 class="mb-3"><i class="fas fa-balance-scale me-2"></i>Struktur Kepengurusan MPK</h5>
                        <?php if($mpk->count() > 0): ?>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th class="text-center" style="width: 60px;">No</th>
                                            <th class="text-center">Foto</th>
                                            <th>Nama</th>
                                            <th>Jabatan</th>
                                            <th>Kelas</th>
                                            <th>Periode</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $__currentLoopData = $mpk; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <tr>
                                                <td class="text-center"><?php echo e($key + 1); ?></td>
                                                <td class="text-center">
                                                    <?php if($item->foto): ?>
                                                        <img src="<?php echo e(asset('storage/' . $item->foto)); ?>" 
                                                             alt="<?php echo e($item->nama); ?>" 
                                                             style="width: 45px; height: 45px; object-fit: cover; border-radius: 50%;">
                                                    <?php else: ?>
                                                        <img src="<?php echo e(asset('images/123.jpg')); ?>" 
                                                             alt="Default" 
                                                             style="width: 45px; height: 45px; object-fit: cover; border-radius: 50%;">
                                                    <?php endif; ?>
                                                </td>
                                                <td><strong><?php echo e($item->nama); ?></strong></td>
                                                <td><span class="badge bg-success"><?php echo e($item->jabatan); ?></span></td>
                                                <td><?php echo e($item->kelas ?? '-'); ?></td>
                                                <td><?php echo e($item->periode); ?></td>
                                            </tr>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle me-2"></i>Belum ada data MPK
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.guru', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Semester-Genap-6.2026\PRAKTIKUM\Proyek Akhir Tahun\proyek code\Proyek Akhir 3\Sistem-sekolah\resources\views/guru/osis/index.blade.php ENDPATH**/ ?>