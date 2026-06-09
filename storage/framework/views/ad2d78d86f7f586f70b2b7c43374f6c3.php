
<?php $__env->startSection('title', 'Kelas'); ?>
<?php $pageTitle = 'Kelola Kelas'; ?>

<?php $__env->startSection('content'); ?>
<div class="card">
    <div class="card-header d-flex justify-content-between">
        <span><i class="fas fa-school me-2"></i>Daftar Kelas</span>
        <a href="<?php echo e(route('admin.kelas.create')); ?>" class="btn btn-sm btn-primary">
            <i class="fas fa-plus me-1"></i>Tambah
        </a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th width="50">No</th>
                    <th>Nama</th>
                    <th>Kas</th>
                    <th>Hari</th>
                    <th class="d-none d-sm-table-cell">Siswa</th>
                    <th width="120">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $kelas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><?php echo e($i + 1); ?></td>
                    <td><strong><?php echo e($k->class_name); ?></strong></td>
                    <td>Rp <?php echo e(number_format($k->kas_amount, 0, ',', '.')); ?></td>
                    <td><span class="badge bg-info"><?php echo e($k->kas_day_name); ?></span></td>
                    <td class="d-none d-sm-table-cell"><?php echo e($k->students_count); ?></td>
                    <td>
                        <a href="<?php echo e(route('admin.kelas.edit', $k)); ?>" class="btn btn-sm btn-outline-primary">
                            <i class="fas fa-edit"></i>
                        </a>
                        <button class="btn btn-sm btn-outline-danger" 
                                onclick="confirmDelete('<?php echo e(route('admin.kelas.destroy', $k)); ?>', '<?php echo e($k->class_name); ?>')">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="6" class="text-center py-3 text-muted">Belum ada</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\FinClass1\resources\views/admin/kelas/index.blade.php ENDPATH**/ ?>