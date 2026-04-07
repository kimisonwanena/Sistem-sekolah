

<?php $__env->startSection('title', 'PPDB - Pendaftaran Siswa Baru'); ?>

<?php $__env->startSection('content'); ?>

<style>
    /* Tabel kustom */
    .table-custom {
        border-collapse: collapse;
        width: 100%;
    }

    .table-custom th,
    .table-custom td {
        border: 2px solid #000; /* garis tebal */
        padding: 10px;
        text-align: center;
        vertical-align: middle;
    }

    /* Header tabel berwarna */
    .table-custom th {
        background-color: #f0ad4e; /* warna header */
        color: #fff; /* text putih di header */
    }
</style>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>PPDB - Pendaftaran Siswa Baru</h2>
    </div>

    <?php if(session('success')): ?>
    <div class="alert alert-success">
        <?php echo e(session('success')); ?>

    </div>
    <?php endif; ?>

    <div class="card">
        <div class="card-header">
            <form method="GET" class="d-flex gap-2">
                <select name="status" class="form-select" style="width: auto;">
                    <option value="all">Semua Status</option>
                    <option value="pending" <?php echo e(request('status') == 'pending' ? 'selected' : ''); ?>>Pending</option>
                    <option value="approved" <?php echo e(request('status') == 'approved' ? 'selected' : ''); ?>>Approved</option>
                    <option value="rejected" <?php echo e(request('status') == 'rejected' ? 'selected' : ''); ?>>Rejected</option>
                </select>
                <button type="submit" class="btn btn-primary">Filter</button>
            </form>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table-custom">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Lengkap</th>
                            <th>NIK</th>
                            <th>Email</th>
                            <th>No. HP</th>
                            <th>Asal Sekolah</th>
                            <th>Status</th>
                            <th>Tanggal Daftar</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $registrations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $reg): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><?php echo e($key + 1); ?></td>
                            <td><?php echo e($reg->nama_lengkap); ?></td>
                            <td><?php echo e($reg->nik); ?></td>
                            <td><?php echo e($reg->email); ?></td>
                            <td><?php echo e($reg->no_telp); ?></td>
                            <td><?php echo e($reg->asal_sekolah); ?></td>
                            <td><?php echo e(ucfirst($reg->status)); ?></td> <!-- text biasa -->
                            <td><?php echo e($reg->created_at->format('d-m-Y')); ?></td>
                            <td>
                                <a href="<?php echo e(route('admin.ppdb.show', $reg->id)); ?>" class="btn btn-sm btn-info">
                                    Detail
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="9">Tidak ada data pendaftaran</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                <?php echo e($registrations->links()); ?>

            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Semester-Genap-6.2026\PRAKTIKUM\Proyek Akhir Tahun\proyek code\Proyek Akhir 3\Sistem-sekolah\resources\views/admin/ppdb/index.blade.php ENDPATH**/ ?>