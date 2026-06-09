
<?php $__env->startSection('title', 'Siswa'); ?>
<?php $pageTitle = 'Data Siswa'; ?>

<?php $__env->startSection('content'); ?>
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
        <span><i class="fas fa-users me-2"></i>Siswa <?php echo e(auth()->user()->kelas->class_name); ?></span>
        <a href="<?php echo e(route('bendahara.siswa.create')); ?>" class="btn btn-sm btn-primary">
            <i class="fas fa-plus me-1"></i>Tambah
        </a>
    </div>
    
    <div class="card-body bg-light py-2 border-bottom">
        <form method="GET" class="row g-2">
            <div class="col-8">
                <input type="text" name="search" class="form-control form-control-sm" 
                       placeholder="Cari nama/NISN..." value="<?php echo e($search ?? ''); ?>">
            </div>
            <div class="col-4">
                <button type="submit" class="btn btn-sm btn-primary w-100">
                    <i class="fas fa-search"></i> Cari
                </button>
            </div>
        </form>
    </div>
    
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th width="70">No</th>
                    <th>Nama</th>
                    <th class="d-none d-sm-table-cell">NISN</th>
                    <th width="120">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $students; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><span class="badge bg-primary"><?php echo e($s->absent_number); ?></span></td>
                    <td><strong><?php echo e($s->name); ?></strong></td>
                    <td class="d-none d-sm-table-cell small text-muted"><?php echo e($s->nisn); ?></td>
                    <td>
                        <a href="<?php echo e(route('bendahara.siswa.edit', $s)); ?>" class="btn btn-sm btn-outline-primary">
                            <i class="fas fa-edit"></i>
                        </a>
                        <button class="btn btn-sm btn-outline-danger" 
                                onclick="confirmDelete('<?php echo e(route('bendahara.siswa.destroy', $s)); ?>', '<?php echo e($s->name); ?>')">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="4" class="text-center py-3 text-muted">
                    <?php echo e($search ?? false ? 'Tidak ditemukan' : 'Belum ada'); ?>

                </td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    
    <?php if($students->count() > 0): ?>
    <div class="card-footer bg-white py-2">
        <small class="text-muted"><?php echo e($students->count()); ?> data</small>
    </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\FinClass1\resources\views/bendahara/siswa/index.blade.php ENDPATH**/ ?>