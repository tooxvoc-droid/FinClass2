
<?php $__env->startSection('title', 'Dashboard Admin'); ?>
<?php $pageTitle = 'Dashboard Admin'; ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <small class="text-muted"><i class="fas fa-circle text-success" style="font-size:8px"></i> Update: <span id="lastUpdate"><?php echo e($updated); ?></span></small>
</div>


<div class="row g-3 mb-4">
    <?php $__currentLoopData = [
        ['Total Kas', 'statTotalKas', 'Rp '.number_format($totalKas,0,',','.'), 'primary', 'fa-coins'],
        ['Total Kelas', 'statTotalKelas', $totalKelas, 'success', 'fa-school'],
        ['Bendahara', 'statTotalBendahara', $totalBendahara, 'warning', 'fa-user-tie'],
        ['Siswa', 'statTotalSiswa', $totalSiswa, 'info', 'fa-user-graduate'],
    ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="col-sm-6 col-xl-3">
        <div class="card border-start border-<?php echo e($s[3]); ?> border-4 h-100">
            <div class="card-body d-flex justify-content-between align-items-start">
                <div><small class="text-muted text-uppercase" style="font-size:.7rem"><?php echo e($s[0]); ?></small><h5 class="text-<?php echo e($s[3]); ?> mb-0 mt-1" id="<?php echo e($s[1]); ?>"><?php echo e($s[2]); ?></h5></div>
                <div class="p-2 rounded" style="background:rgba(<?php echo e($s[3]==='primary'?'51,51,255':($s[3]==='success'?'25,135,84':($s[3]==='warning'?'255,193,7':'13,202,240'))); ?>,.1);color:var(--bs-<?php echo e($s[3]); ?>)"><i class="fas <?php echo e($s[4]); ?>"></i></div>
            </div>
        </div>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>

<div class="row g-3">
    
    <div class="col-lg-5">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="fas fa-chart-pie me-2 text-primary"></i>Proporsi Kas</span>
                <button class="btn btn-sm btn-outline-primary" onclick="exportExcel()"><i class="fas fa-download me-1"></i>Export</button>
            </div>
            <div class="card-body">
                <?php if(count($kelas) > 0): ?>
                    <div class="chart-container"><canvas id="doughnutChart"></canvas></div>
                <?php else: ?>
                    <div class="text-center py-4 text-muted"><i class="fas fa-chart-pie fa-2x mb-2"></i><p class="mb-0">Belum ada data</p></div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    
    <div class="col-lg-7">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="fas fa-list me-2 text-primary"></i>Daftar Kelas</span>
                <a href="<?php echo e(route('admin.kelas.index')); ?>" class="btn btn-sm btn-primary"><i class="fas fa-cog me-1"></i>Kelola</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead><tr><th>Kelas</th><th class="d-none d-sm-table-cell">Kas</th><th>Saldo</th><th width="60"></th></tr></thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $kelas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><strong><?php echo e($k['name']); ?></strong></td>
                            <td class="d-none d-sm-table-cell small">Rp <?php echo e(number_format($k['kas_amount'],0,',','.')); ?></td>
                            <td class="<?php echo e($k['saldo'] >= 0 ? 'text-success' : 'text-danger'); ?> fw-semibold">Rp <?php echo e(number_format(abs($k['saldo']),0,',','.')); ?></td>
                            <td><button class="btn btn-sm btn-primary" onclick="showDetail(<?php echo e($k['id']); ?>,'<?php echo e($k['name']); ?>')"><i class="fas fa-eye"></i></button></td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td colspan="4" class="text-center py-4 text-muted">Belum ada kelas</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>


<div class="modal fade" id="modalDetail" tabindex="-1" aria-labelledby="modalDetailLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white py-2">
                <h6 class="modal-title" id="modalDetailLabel"><i class="fas fa-school me-2"></i>Detail: <span id="modalName"></span></h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="modalLoading" class="text-center py-4"><div class="spinner-border text-primary"></div></div>
                <div id="modalContent" style="display:none">
                    <div class="alert alert-info small mb-3"><i class="fas fa-info-circle me-1"></i>Kas: <strong>Rp <span id="modalKas"></span></strong> setiap <strong><span id="modalDay"></span></strong></div>
                    <div class="row g-2 mb-3">
                        <?php $__currentLoopData = [['Masuk','modalMasuk','success'],['Keluar','modalKeluar','danger'],['Saldo','modalSaldo','primary']]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="col-4"><div class="card border-<?php echo e($c[2]); ?> mb-0"><div class="card-body text-center p-2"><small class="text-muted d-block" style="font-size:.7rem"><?php echo e($c[0]); ?></small><div class="text-<?php echo e($c[2]); ?> fw-bold small" id="<?php echo e($c[1]); ?>"></div></div></div></div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                    <h6 class="small mb-2"><i class="fas fa-chart-bar me-1"></i>Tren 6 Bulan</h6>
                    <div class="chart-container mb-3"><canvas id="modalChart"></canvas></div>
                    <h6 class="small mb-2"><i class="fas fa-history me-1"></i>Transaksi Terakhir</h6>
                    <div class="table-responsive">
                        <table class="table table-sm"><thead class="table-light"><tr><th>Tgl</th><th>Jenis</th><th>Nominal</th><th class="d-none d-md-table-cell">Ket</th></tr></thead><tbody id="modalTrx"></tbody></table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
// Golden Ratio untuk generate warna unik (tidak pernah kembar)
function uniqueColors(n){const c=[],g=.618033988749895;let h=Math.random();for(let i=0;i<n;i++){h=(h+g)%1;c.push(`hsl(${Math.floor(h*360)},65%,55%)`)}return c}
const formatIDR=n=>'Rp '+Math.round(n||0).toLocaleString('id-ID');

// Realtime
startRealtime('<?php echo e(route("admin.dashboard.stats")); ?>',d=>{
    document.getElementById('statTotalKas').textContent=formatIDR(d.totalKas);
    document.getElementById('statTotalKelas').textContent=d.totalKelas;
    document.getElementById('statTotalBendahara').textContent=d.totalBendahara;
    document.getElementById('statTotalSiswa').textContent=d.totalSiswa;
    document.getElementById('lastUpdate').textContent=d.updated;
    if(window.doughnutChart&&d.kelas.length){
        window.doughnutChart.data.labels=d.kelas.map(k=>k.name);
        window.doughnutChart.data.datasets[0].data=d.kelas.map(k=>Math.max(k.saldo,0));
        window.doughnutChart.data.datasets[0].backgroundColor=uniqueColors(d.kelas.length);
        window.doughnutChart.update('none');
    }
});

// Doughnut Chart
const kelasData=<?php echo json_encode($kelas, 15, 512) ?>;
if(kelasData.length){
    window.doughnutChart=new Chart(document.getElementById('doughnutChart'),{
        type:'doughnut',
        data:{labels:kelasData.map(k=>k.name),datasets:[{data:kelasData.map(k=>Math.max(k.saldo,0)),backgroundColor:uniqueColors(kelasData.length),borderWidth:2,borderColor:'#fff',hoverOffset:8}]},
        options:{responsive:true,maintainAspectRatio:false,cutout:'60%',plugins:{legend:{position:'bottom',labels:{padding:12,usePointStyle:true,font:{size:11},generateLabels:c=>c.data.labels.map((l,i)=>({text:l+' ('+formatIDR(c.data.datasets[0].data[i])+')',fillStyle:c.data.datasets[0].backgroundColor[i],strokeStyle:c.data.datasets[0].backgroundColor[i],lineWidth:0,index:i}))}},tooltip:{callbacks:{label:c=>c.label+': '+formatIDR(c.parsed)}}}}
    });
}

// Modal Detail
let modalChart=null;
const modalEl=document.getElementById('modalDetail');

async function showDetail(id,name){
    const m=new bootstrap.Modal(modalEl);
    document.getElementById('modalName').textContent=name;
    document.getElementById('modalLoading').style.display='block';
    document.getElementById('modalContent').style.display='none';
    m.show();
    try{
        const r=await fetch(`<?php echo e(url('admin/kelas')); ?>/${id}/json`),d=await r.json();
        document.getElementById('modalKas').textContent=Math.round(d.kas.amount).toLocaleString('id-ID');
        document.getElementById('modalDay').textContent=d.kas.day;
        document.getElementById('modalMasuk').textContent=formatIDR(d.summary.masuk);
        document.getElementById('modalKeluar').textContent=formatIDR(d.summary.keluar);
        document.getElementById('modalSaldo').textContent=formatIDR(d.summary.saldo);
        document.getElementById('modalTrx').innerHTML=d.trx.length?d.trx.map(t=>`<tr><td class="small">${t.date}</td><td><span class="badge ${t.type==='masuk'?'bg-success':'bg-danger'}">${t.type}</span></td><td class="small fw-semibold">${t.amount}</td><td class="d-none d-md-table-cell small">${t.desc}</td></tr>`).join(''):'<tr><td colspan="4" class="text-center text-muted py-3">Belum ada</td></tr>';
        if(modalChart)modalChart.destroy();
        if(d.monthly.length){
            modalChart=new Chart(document.getElementById('modalChart'),{type:'bar',data:{labels:d.monthly.map(m=>m.month),datasets:[{label:'Masuk',data:d.monthly.map(m=>m.masuk),backgroundColor:'#198754',borderRadius:4},{label:'Keluar',data:d.monthly.map(m=>m.keluar),backgroundColor:'#dc3545',borderRadius:4}]},options:{responsive:true,maintainAspectRatio:false,plugins:{legend:{position:'top',labels:{boxWidth:12}}},scales:{y:{beginAtZero:true,ticks:{callback:v=>'Rp '+(v/1000)+'k'}}}}});
        }
        document.getElementById('modalLoading').style.display='none';
        document.getElementById('modalContent').style.display='block';
    }catch(e){document.getElementById('modalLoading').innerHTML='<p class="text-danger small">Gagal load</p>'}
}

// FIX: Blur tombol close sebelum modal hidden (mencegah aria-hidden warning)
modalEl.addEventListener('hide.bs.modal',function(){
    const active=document.activeElement;
    if(active&&(active.classList.contains('btn-close')||modalEl.contains(active))){
        active.blur();
        document.body.focus();
    }
});

// Cleanup chart saat modal fully hidden
modalEl.addEventListener('hidden.bs.modal',function(){
    if(modalChart){modalChart.destroy();modalChart=null}
});

// Export
async function exportExcel(){
    try{
        showToast('Mempersiapkan...','info');
        const r=await fetch('<?php echo e(route("admin.export.all")); ?>'),j=await r.json();
        let rows='<tr><th>Kelas</th><th>Kas</th><th>Hari</th><th>Siswa</th><th>Masuk</th><th>Keluar</th><th>Saldo</th></tr>';
        j.data.forEach(x=>rows+=`<tr><td>${x.kelas}</td><td>${x.kas}</td><td>${x.hari}</td><td>${x.siswa}</td><td>${x.masuk}</td><td>${x.keluar}</td><td>${x.saldo}</td></tr>`);
        exportToExcel('<table>'+rows+'</table>','Laporan_'+Date.now(),'Laporan Kas');
        showToast('Export berhasil!','success');
    }catch(e){showToast('Gagal: '+e.message,'danger')}
}
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\FinClass1\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>