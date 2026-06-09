
<?php $__env->startSection('title', 'Bendahara'); ?>
<?php $pageTitle = 'Kelola Bendahara'; ?>

<?php $__env->startSection('content'); ?>
<div class="card">
    <div class="card-header d-flex justify-content-between">
        <span><i class="fas fa-user-tie me-2"></i>Daftar Bendahara</span>
        <a href="<?php echo e(route('admin.users.create')); ?>" class="btn btn-sm btn-primary">
            <i class="fas fa-plus me-1"></i>Tambah
        </a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th width="50" class="d-none d-sm-table-cell">No</th>
                    <th>Nama</th>
                    <th class="d-none d-md-table-cell">Email</th>
                    <th>Kelas</th>
                    <th width="120">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $u): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td class="d-none d-sm-table-cell"><?php echo e($i + 1); ?></td>
                    <td><strong><?php echo e($u->name); ?></strong></td>
                    <td class="d-none d-md-table-cell small"><?php echo e($u->email); ?></td>
                    <td><span class="badge bg-primary"><?php echo e($u->kelas->class_name ?? '-'); ?></span></td>
                    <td>
                        <a href="<?php echo e(route('admin.users.edit', $u)); ?>" class="btn btn-sm btn-outline-primary">
                            <i class="fas fa-edit"></i>
                        </a>
                        <button class="btn btn-sm btn-outline-danger" 
                                onclick="confirmDelete('<?php echo e(route('admin.users.destroy', $u)); ?>', '<?php echo e($u->name); ?>')">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="5" class="text-center py-3 text-muted">Belum ada</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\FinClass1\resources\views/admin/users/index.blade.php ENDPATH**/ ?>