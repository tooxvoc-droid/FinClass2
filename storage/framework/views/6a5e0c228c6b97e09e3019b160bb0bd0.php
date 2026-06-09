
<?php $__env->startSection('title', 'Rekap Kas'); ?>
<?php $pageTitle = 'Rekap Kas'; ?>

<?php $__env->startSection('content'); ?>
<div class="alert alert-info small mb-3">
    <i class="fas fa-info-circle me-1"></i>
    Kelas <strong><?php echo e($kelas->class_name); ?></strong> • 
    Rp <?php echo e(number_format($kelas->kas_amount, 0, ',', '.')); ?> setiap <?php echo e($kelas->kas_day_name); ?>

</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
        <span><i class="fas fa-table me-2"></i>Rekap Kas Mingguan</span>
        <form method="GET" class="d-flex gap-2">
            <input type="month" name="period" value="<?php echo e($period); ?>" class="form-control form-control-sm" style="width: 140px;">
            <button type="submit" class="btn btn-sm btn-primary">Filter</button>
        </form>
    </div>
    
    <div class="card-body bg-light py-2 border-bottom">
        <div class="d-flex gap-3 small flex-wrap">
            <span><span class="btn-status paid" style="width:16px;height:16px;display:inline-flex;font-size:0.6rem;">✓</span> Lunas</span>
            <span><span class="btn-status unpaid" style="width:16px;height:16px;display:inline-flex;font-size:0.6rem;">✕</span> Belum</span>
            <span><span class="btn-status future" style="width:16px;height:16px;display:inline-flex;font-size:0.6rem;">-</span> Belum waktunya</span>
            <span class="text-muted ms-auto">Klik untuk ubah status</span>
        </div>
    </div>
    
    <div class="table-responsive">
        <table class="table table-bordered table-hover mb-0">
            <thead class="table-light">
                <tr class="text-center">
                    <th width="50" class="d-none d-sm-table-cell">No</th>
                    <th>Nama Siswa</th>
                    <th class="d-none d-md-table-cell">NISN</th>
                    <?php $__currentLoopData = $weeks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $w): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <th width="70" class="<?php echo e($w['is_today'] ? 'bg-warning bg-opacity-25' : ''); ?>">
                        <div class="fw-bold">M<?php echo e($w['num']); ?></div>
                        <small class="text-muted d-block" style="font-size:0.65rem;"><?php echo e($w['date']); ?></small>
                        <?php if($w['is_today']): ?>
                            <span class="badge bg-warning text-dark mt-1" style="font-size:0.6rem;">HARI INI</span>
                        <?php endif; ?>
                    </th>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $students; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <?php $myTrans = $transactions[$s->id] ?? collect(); ?>
                <tr>
                    <td class="text-center d-none d-sm-table-cell"><?php echo e($s->absent_number); ?></td>
                    <td><strong><?php echo e($s->name); ?></strong></td>
                    <td class="d-none d-md-table-cell small text-muted"><?php echo e($s->nisn); ?></td>
                    <?php $__currentLoopData = $weeks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $w): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php 
                        $paid = $myTrans->where('week_of_month', $w['num'])->count() > 0;
                        $canEdit = $w['passed']; // Hanya bisa edit jika tanggal sudah lewat atau hari ini
                    ?>
                    <td class="text-center">
                        <?php if($canEdit): ?>
                            <button class="btn-status <?php echo e($paid ? 'paid' : 'unpaid'); ?>"
                                    onclick="toggleKas(<?php echo e($s->id); ?>, <?php echo e($w['num']); ?>, this)"
                                    title="<?php echo e($paid ? 'Klik untuk batalkan' : 'Klik untuk tandai lunas'); ?>">
                                <?php echo e($paid ? '✓' : '✕'); ?>

                            </button>
                        <?php else: ?>
                            <button class="btn-status future" disabled 
                                    data-tooltip="Belum waktunya (<?php echo e($w['date']); ?>)"
                                    title="Belum waktunya - Tanggal <?php echo e($w['date']); ?>">
                                <i class="fas fa-clock" style="font-size:0.7rem;"></i>
                            </button>
                        <?php endif; ?>
                    </td>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="7" class="text-center py-3 text-muted">Belum ada siswa</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    
    <div class="card-footer bg-white no-print">
        <button class="btn btn-sm btn-primary w-100" onclick="exportMatriks()">
            <i class="fas fa-download me-1"></i>Export Excel
        </button>
    </div>
</div>


<div class="alert alert-light border mt-3 small">
    <h6 class="alert-heading mb-2"><i class="fas fa-info-circle me-1"></i>Cara Kerja:</h6>
    <ul class="mb-0 ps-3">
        <li>Tombol <span class="btn-status future" style="width:14px;height:14px;display:inline-flex;font-size:0.5rem;"><i class="fas fa-clock"></i></span> = Belum waktunya (tanggal kas belum tiba)</li>
        <li>Tombol <span class="btn-status unpaid" style="width:14px;height:14px;display:inline-flex;font-size:0.5rem;">✕</span> = Belum bayar (klik untuk tandai lunas)</li>
        <li>Tombol <span class="btn-status paid" style="width:14px;height:14px;display:inline-flex;font-size:0.5rem;">✓</span> = Sudah lunas (klik untuk batalkan)</li>
        <li>Kolom dengan background kuning = Hari kas hari ini</li>
    </ul>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
async function toggleKas(studentId, week, btn) {
    btn.disabled = true;
    const orig = btn.innerHTML;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
    
    try {
        const res = await fetch('<?php echo e(route("bendahara.kas.toggle")); ?>', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF_TOKEN },
            body: JSON.stringify({ student_id: studentId, week: week, period: '<?php echo e($period); ?>' })
        });
        const data = await res.json();
        
        if (data.success) {
            if (data.status === 'paid') {
                btn.classList.remove('unpaid');
                btn.classList.add('paid');
                btn.innerHTML = '✓';
                btn.title = 'Klik untuk batalkan';
            } else {
                btn.classList.remove('paid');
                btn.classList.add('unpaid');
                btn.innerHTML = '✕';
                btn.title = 'Klik untuk tandai lunas';
            }
            showToast(data.msg, 'success');
        } else {
            showToast(data.msg || 'Gagal mengubah status', 'danger');
            btn.innerHTML = orig;
        }
    } catch(e) {
        const errorData = await e.response?.json().catch(() => ({}));
        showToast(errorData.msg || 'Error koneksi', 'danger');
        btn.innerHTML = orig;
    } finally {
        btn.disabled = false;
    }
}

function exportMatriks() {
    const table = document.querySelector('table').cloneNode(true);
    table.querySelectorAll('.btn-status').forEach(b => {
        const isPaid = b.classList.contains('paid');
        const isFuture = b.classList.contains('future');
        if (isFuture) {
            b.parentElement.innerHTML = '<span class="text-muted">-</span>';
        } else {
            b.parentElement.innerHTML = isPaid ? '✓ Lunas' : '✕ Belum';
        }
    });
    exportToExcel(table.outerHTML, 'Matriks_<?php echo e($period); ?>', 'Rekap Kas <?php echo e($kelas->class_name); ?>');
}
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\FinClass1\resources\views/bendahara/kas/matriks.blade.php ENDPATH**/ ?>