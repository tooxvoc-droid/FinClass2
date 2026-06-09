<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5, viewport-fit=cover">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <meta name="theme-color" content="#212529">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <title><?php echo e($title ?? 'FinClass'); ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

    <style>
        :root { --primary: #3333FF; --primary-dark: #2525cc; --safe-top: env(safe-area-inset-top); --safe-bottom: env(safe-area-inset-bottom); }
        * { -webkit-tap-highlight-color: transparent; }
        html, body { overscroll-behavior: none; }
        body { background: #f8f9fa; font-size: 14px; min-height: 100dvh; }
        body.no-scroll { overflow: hidden; position: fixed; width: 100%; }

        /* === Sidebar Desktop === */
        .sidebar { background: #212529; width: 240px; position: fixed; top: 0; left: 0; height: 100dvh; z-index: 1000; display: flex; flex-direction: column; }
        .sidebar-brand { padding: 1rem; border-bottom: 1px solid rgba(255,255,255,0.1); display: flex; align-items: center; gap: 0.75rem; }
        .logo-box { width: 38px; height: 38px; background: var(--primary); border-radius: 10px; display: flex; align-items: center; justify-content: center; color: #fff; font-size: 1rem; flex-shrink: 0; }
        
        /* FIX: Mengubah .brand-info menjadi .sidebar-brand agar terbaca */
        .sidebar-brand h5 { color: #fff; margin: 0; font-size: 1rem; font-weight: 700; line-height: 1.2; }
        .sidebar-brand small { color: #6c757d; font-size: 0.65rem; text-transform: uppercase; letter-spacing: 0.5px; display: block; }

        /* === Nav Menu === */
        .nav-menu { flex: 1; overflow-y: auto; padding: 0.5rem 0; }
        .nav-menu::-webkit-scrollbar { width: 4px; }
        .nav-menu::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.1); border-radius: 2px; }
        .nav-menu .nav-link { color: rgba(255,255,255,0.7); padding: 0.75rem 1rem; border-left: 3px solid transparent; display: flex; align-items: center; min-height: 44px; }
        .nav-menu .nav-link:hover { color: #fff; background: rgba(255,255,255,0.05); }
        .nav-menu .nav-link.active { color: #fff; background: var(--primary); border-left-color: #fff; }
        .nav-menu .nav-link i { width: 18px; text-align: center; margin-right: 0.5rem; }

        /* === Sidebar Footer === */
        .sidebar-footer { padding: 0.75rem; border-top: 1px solid rgba(255,255,255,0.1); background: #1a1d21; padding-bottom: calc(0.75rem + var(--safe-bottom)); }
        .user-box { display: flex; align-items: center; gap: 0.6rem; padding: 0.5rem; margin-bottom: 0.5rem; border-radius: 6px; background: rgba(255,255,255,0.05); }
        .user-avatar { width: 32px; height: 32px; border-radius: 50%; background: var(--primary); color: #fff; display: flex; align-items: center; justify-content: center; font-weight: 600; font-size: 0.85rem; flex-shrink: 0; }
        .user-name { color: #fff; font-size: 0.8rem; font-weight: 600; line-height: 1.2; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .user-role { color: #6c757d; font-size: 0.65rem; text-transform: uppercase; }
        .btn-logout { background: transparent; color: rgba(255,255,255,0.7); border: 1px solid rgba(255,255,255,0.2); width: 100%; padding: 0.6rem; font-size: 0.8rem; transition: 0.2s; min-height: 44px; }
        .btn-logout:hover, .btn-logout:active { background: #dc3545; color: #fff; border-color: #dc3545; }
        .main-content { margin-left: 240px; min-height: 100dvh; }

        /* === Topbar Desktop === */
        .topbar { background: #fff; padding: 0.875rem 1.5rem; border-bottom: 1px solid #dee2e6; display: flex; justify-content: space-between; align-items: center; }

        /* === Buttons & Status === */
        .btn-primary { background: var(--primary); border-color: var(--primary); }
        .btn-primary:hover { background: var(--primary-dark); border-color: var(--primary-dark); }
        .btn-outline-primary { color: var(--primary); border-color: var(--primary); }
        .btn-outline-primary:hover { background: var(--primary); border-color: var(--primary); }
        .btn { min-height: 38px; }
        .btn-sm { min-height: 32px; }
        .btn-status { width: 36px; height: 36px; border-radius: 50%; border: none; font-weight: 700; cursor: pointer; transition: 0.2s; display: inline-flex; align-items: center; justify-content: center; }
        .btn-status:hover:not(:disabled) { transform: scale(1.1); }
        .btn-status:disabled { opacity: 0.4; cursor: not-allowed; }
        .btn-status.paid { background: #198754; color: #fff; }
        .btn-status.unpaid { background: #dc3545; color: #fff; }
        .btn-status.future { background: #e9ecef; color: #6c757d; }

        /* === Chart & Avatar === */
        .chart-container { position: relative; height: 280px; width: 100%; }
        .avatar { width: 36px; height: 36px; border-radius: 50%; background: var(--primary); color: #fff; display: flex; align-items: center; justify-content: center; font-weight: 600; }

        /* === Mobile Header === */
        .mobile-header { background: #212529; position: sticky; top: 0; z-index: 999; padding: 0.75rem 1rem; padding-top: calc(0.75rem + var(--safe-top)); }
        .mobile-header .btn-toggle { width: 44px; height: 44px; display: flex; align-items: center; justify-content: center; border-radius: 8px; }

        /* === Offcanvas Mobile === */
        .offcanvas { background: #212529; width: 280px !important; max-width: 85vw !important; display: flex; flex-direction: column; border: none; }
        .offcanvas-header { padding: 1rem; padding-top: calc(1rem + var(--safe-top)); border-bottom: 1px solid rgba(255,255,255,0.1); flex-shrink: 0; }
        .offcanvas-header .btn-close { width: 44px; height: 44px; padding: 0; margin: 0; background-size: 1.25rem; opacity: 0.8; }
        .offcanvas-body { flex: 1; overflow-y: auto; padding: 0; -webkit-overflow-scrolling: touch; }
        .offcanvas .nav-link { color: rgba(255,255,255,0.7); padding: 0.875rem 1rem; display: flex; align-items: center; min-height: 48px; border-left: 3px solid transparent; }
        .offcanvas .nav-link.active { color: #fff; background: var(--primary); border-left-color: #fff; }
        .offcanvas .nav-link i { width: 20px; margin-right: 0.75rem; text-align: center; }
        .offcanvas-backdrop { background: rgba(0,0,0,0.6); backdrop-filter: blur(2px); -webkit-backdrop-filter: blur(2px); }

        /* === Responsive === */
        @media (max-width: 991.98px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.show { transform: translateX(0); }
            .main-content { margin-left: 0; }
            .chart-container { height: 240px; }
            .btn-status { width: 40px; height: 40px; }
            body { font-size: 13px; }
            .card-body { padding: 0.875rem; }
            .card-header { padding: 0.75rem 0.875rem; }
        }
        @media (max-width: 380px) {
            .btn-status { width: 36px; height: 36px; font-size: 0.85rem; }
            .mobile-header { padding: 0.5rem 0.75rem; padding-top: calc(0.5rem + var(--safe-top)); }
        }
        @media (max-height: 500px) and (orientation: landscape) {
            .chart-container { height: 200px; }
            .sidebar-brand { padding: 0.5rem 1rem; }
            .nav-menu .nav-link { padding: 0.5rem 1rem; min-height: 40px; }
        }
        @media (min-width: 768px) and (max-width: 991.98px) { .offcanvas { width: 300px !important; } }
        @media print { .sidebar, .topbar, .mobile-header, .no-print, .offcanvas { display: none !important; } .main-content { margin-left: 0 !important; } }
        @media (max-width: 575.98px) {
            .modal-dialog { margin: 0.5rem; }
            .modal-header { padding: 0.75rem 1rem; }
            .modal-body { padding: 1rem; }
            .toast-container { top: 0 !important; left: 0 !important; right: 0 !important; padding: 0.5rem !important; }
            .toast { width: 100%; }
        }
        .toast-container { padding-top: calc(1rem + var(--safe-top)) !important; }
    </style>
</head>
<body>

<?php if(auth()->guard()->check()): ?>
<?php
    $menus = auth()->user()->role === 'admin' ? [
        ['admin.dashboard', 'admin.dashboard', 'fa-chart-line', 'Dashboard'],
        ['admin.kelas.index', 'admin.kelas.*', 'fa-school', 'Kelola Kelas'],
        ['admin.users.index', 'admin.users.*', 'fa-user-tie', 'Bendahara'],
    ] : [
        ['bendahara.dashboard', 'bendahara.dashboard', 'fa-chart-line', 'Dashboard'],
        ['bendahara.siswa.index', 'bendahara.siswa.*', 'fa-users', 'Data Siswa'],
        ['bendahara.kas.matriks', 'bendahara.kas.matriks', 'fa-table', 'Rekap Kas'],
        ['bendahara.keluar.index', 'bendahara.keluar.*', 'fa-money-bill-wave', 'Pengeluaran'],
    ];

    $renderMenu = fn() => collect($menus)->map(fn($m) => 
        '<a class="nav-link ' . (request()->routeIs($m[1]) ? 'active' : '') . '" href="' . route($m[0]) . '">' .
        '<i class="fas ' . $m[2] . '"></i>' . $m[3] . '</a>'
    )->implode('');

    $renderFooter = fn() => '
        <div class="user-box">
            <div class="user-avatar">' . substr(auth()->user()->name, 0, 1) . '</div>
            <div style="min-width:0;flex:1">
                <div class="user-name">' . auth()->user()->name . '</div>
                <div class="user-role">' . ucfirst(auth()->user()->role) . '</div>
            </div>
        </div>
        <form action="' . route('logout') . '" method="POST" class="m-0">
            ' . csrf_field() . '
            <button type="submit" class="btn btn-logout">
                <i class="fas fa-sign-out-alt me-1"></i>Logout
            </button>
        </form>';
?>


<aside class="sidebar d-none d-lg-flex">
    <div class="sidebar-brand">
        <div class="logo-box"><i class="fas fa-wallet"></i></div>
        <div>
            <h5>FinClass</h5>
            <small>Financial Management</small>
        </div>
    </div>
    <nav class="nav-menu nav flex-column"><?php echo $renderMenu(); ?></nav>
    <div class="sidebar-footer"><?php echo $renderFooter(); ?></div>
</aside>


<div class="offcanvas offcanvas-start d-lg-none" tabindex="-1" id="mobileMenu">
    <div class="offcanvas-header">
        <div class="d-flex align-items-center gap-2">
            <div class="logo-box" style="width:36px;height:36px;border-radius:8px"><i class="fas fa-wallet"></i></div>
            <div>
                <h5 class="text-white mb-0" style="font-size:1rem">FinClass</h5>
                <small class="text-muted" style="font-size:.65rem">FINANCIAL MGMT</small>
            </div>
        </div>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body"><nav class="nav flex-column"><?php echo $renderMenu(); ?></nav></div>
    <div class="sidebar-footer"><?php echo $renderFooter(); ?></div>
</div>


<div class="mobile-header d-lg-none">
    <div class="d-flex align-items-center justify-content-between">
        <button class="btn btn-outline-light btn-toggle" data-bs-toggle="offcanvas" data-bs-target="#mobileMenu" aria-label="Menu">
            <i class="fas fa-bars"></i>
        </button>
        <div class="d-flex align-items-center gap-2">
            <div class="logo-box" style="width:28px;height:28px;border-radius:6px;font-size:.75rem"><i class="fas fa-wallet"></i></div>
            <span class="text-white fw-bold" style="font-size:.95rem">FinClass</span>
        </div>
        <div class="avatar" style="width:36px;height:36px"><?php echo e(substr(auth()->user()->name, 0, 1)); ?></div>
    </div>
</div>


<div class="main-content">
    
    <div class="topbar d-none d-lg-flex">
        <h5 class="mb-0 fw-bold"><?php echo e($pageTitle ?? 'Dashboard'); ?></h5>
        <div class="d-flex align-items-center gap-3">
            <div class="text-end">
                <div class="fw-semibold" style="font-size:0.9rem;">Tanggal</div>
                <small class="text-muted"><?php echo e(now()->format('d M Y')); ?></small>
            </div>
            <div class="avatar"><?php echo e(substr(auth()->user()->name, 0, 1)); ?></div>
        </div>
    </div>

    <div class="container-fluid p-3 p-md-4">
        <h5 class="d-lg-none mb-3 fw-bold"><?php echo e($pageTitle ?? 'Dashboard'); ?></h5>
        <?php echo $__env->yieldContent('content'); ?>
    </div>
</div>
<?php endif; ?>

<?php if(auth()->guard()->guest()): ?> <?php echo $__env->yieldContent('guest_content'); ?> <?php endif; ?>


<div class="toast-container position-fixed top-0 end-0 p-3" style="z-index:1090">
    <div id="globalToast" class="toast" role="alert">
        <div class="toast-header">
            <strong class="me-auto" id="toastTitle">Notifikasi</strong>
            <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
        <div class="toast-body" id="toastMessage"></div>
    </div>
</div>


<div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white py-2">
                <h6 class="modal-title"><i class="fas fa-exclamation-triangle me-2"></i>Konfirmasi</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body"><p class="mb-0">Hapus <strong id="deleteItemName"></strong>?</p></div>
            <div class="modal-footer py-2">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                <form id="deleteForm" method="POST" class="d-inline"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?><button type="submit" class="btn btn-danger btn-sm">Ya, Hapus</button></form>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const CSRF_TOKEN = document.querySelector('meta[name="csrf-token"]').content;

    // Mobile Menu: Prevent Body Scroll
    const mobileMenu = document.getElementById('mobileMenu');
    if (mobileMenu) {
        let scrollPosition = 0;
        mobileMenu.addEventListener('show.bs.offcanvas', () => {
            scrollPosition = window.scrollY;
            document.body.classList.add('no-scroll');
            document.body.style.top = `-${scrollPosition}px`;
        });
        mobileMenu.addEventListener('hidden.bs.offcanvas', () => {
            document.body.classList.remove('no-scroll');
            document.body.style.top = '';
            window.scrollTo(0, scrollPosition);
        });
        mobileMenu.querySelectorAll('.nav-link').forEach(link => {
            link.addEventListener('click', () => bootstrap.Offcanvas.getInstance(mobileMenu)?.hide());
        });
    }

    // Toast
    function showToast(msg, type = 'info') {
        const t = document.getElementById('globalToast');
        const titles = { success: '✓ Berhasil', danger: '✕ Error', warning: '⚠ Warning', info: 'ℹ Info' };
        t.className = `toast border-${type}`;
        document.getElementById('toastTitle').textContent = titles[type] || 'Notifikasi';
        document.getElementById('toastMessage').textContent = msg;
        new bootstrap.Toast(t, { delay: 3000 }).show();
    }

    // Confirm Delete
    function confirmDelete(url, name) {
        document.getElementById('deleteForm').action = url;
        document.getElementById('deleteItemName').textContent = name;
        new bootstrap.Modal(document.getElementById('confirmDeleteModal')).show();
    }

    // Export
    const x = 'x', o = 'o', w = 'w';
    function exportToExcel(data, filename, title = 'Laporan') {
        const html = `<html xmlns:${x}="urn:schemas-microsoft-com:office:excel"><head><meta charset="UTF-8"><style>table{border-collapse:collapse;width:100%}th{background:#3333FF;color:white;padding:8px;border:1px solid #999}td{padding:6px;border:1px solid #999}</style></head><body><h2>${title}</h2><p>Tanggal: ${new Date().toLocaleString('id-ID')}</p>${data}</body></html>`;
        const blob = new Blob(['\ufeff', html], { type: 'application/vnd.ms-excel' }), url = URL.createObjectURL(blob), a = document.createElement('a');
        a.href = url; a.download = filename + '.xls'; a.click(); URL.revokeObjectURL(url);
    }
    function exportToWord(data, filename, title = 'Laporan') {
        const html = `<html xmlns:${o}='urn:schemas-microsoft-com:office:office' xmlns:${w}='urn:schemas-microsoft-com:office:word' xmlns='http://www.w3.org/TR/REC-html40'><head><meta charset='utf-8'><title>${title}</title><style>table{border-collapse:collapse;width:100%}th{background:#3333FF;color:white;padding:8px;border:1px solid #999}td{padding:6px;border:1px solid #999}</style></head><body><h1 style="color:#3333FF">${title}</h1><p>Tanggal: ${new Date().toLocaleString('id-ID')}</p>${data}</body></html>`;
        const blob = new Blob(['\ufeff', html], { type: 'application/msword' }), url = URL.createObjectURL(blob), a = document.createElement('a');
        a.href = url; a.download = filename + '.doc'; a.click(); URL.revokeObjectURL(url);
    }

    function formatRupiah(n) { return 'Rp ' + (n || 0).toLocaleString('id-ID'); }

    // Flash Messages
    <?php if(session('success')): ?> document.addEventListener('DOMContentLoaded', () => showToast('<?php echo e(session('success')); ?>', 'success')); <?php endif; ?>
    <?php if(session('error')): ?> document.addEventListener('DOMContentLoaded', () => showToast('<?php echo e(session('error')); ?>', 'danger')); <?php endif; ?>

    // Realtime Polling
    let realtimeInterval = null, isPollingActive = true;
    function startRealtime(url, callback) {
        realtimeInterval = setInterval(async () => {
            if (!isPollingActive) return;
            try { callback(await (await fetch(url)).json()); } catch (e) {}
        }, 30000);
    }
    document.addEventListener('visibilitychange', () => { isPollingActive = !document.hidden; });
    window.addEventListener('beforeunload', () => { if (realtimeInterval) clearInterval(realtimeInterval); });

    // Fix aria-hidden warning
    document.querySelectorAll('.modal').forEach(m => {
        m.addEventListener('hide.bs.modal', () => {
            const a = document.activeElement;
            if (a && (a.classList.contains('btn-close') || m.contains(a))) { a.blur(); document.body.focus(); }
        });
    });
</script>

<?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html><?php /**PATH C:\laragon\www\FinClass1\resources\views/layouts/app.blade.php ENDPATH**/ ?>