/**
 * FinClass - Main JavaScript
 * Berisi: CSRF, Toast, Export, Realtime, Accessibility fixes
 */

// ===== CSRF Token =====
const CSRF_TOKEN = document.querySelector('meta[name="csrf-token"]').content;

// ===== Mobile Menu: Prevent Body Scroll (iOS fix) =====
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
    
    // Auto-close offcanvas saat klik link menu
    mobileMenu.querySelectorAll('.nav-link').forEach(link => {
        link.addEventListener('click', () => {
            bootstrap.Offcanvas.getInstance(mobileMenu)?.hide();
        });
    });
}

// ===== Toast Notification =====
function showToast(message, type = 'info') {
    const toast = document.getElementById('globalToast');
    const titles = {
        success: '✓ Berhasil',
        danger: '✕ Error',
        warning: '⚠ Warning',
        info: 'ℹ Info'
    };
    
    toast.className = `toast border-${type}`;
    document.getElementById('toastTitle').textContent = titles[type] || 'Notifikasi';
    document.getElementById('toastMessage').textContent = message;
    
    new bootstrap.Toast(toast, { delay: 3000 }).show();
}

// ===== Delete Confirmation =====
function confirmDelete(url, itemName) {
    document.getElementById('deleteForm').action = url;
    document.getElementById('deleteItemName').textContent = itemName;
    new bootstrap.Modal(document.getElementById('confirmDeleteModal')).show();
}

// ===== Export Functions =====
const x = 'x', o = 'o', w = 'w';

function exportToExcel(data, filename, title = 'Laporan') {
    const html = `<html xmlns:${x}="urn:schemas-microsoft-com:office:excel">
        <head>
            <meta charset="UTF-8">
            <style>
                table { border-collapse: collapse; width: 100%; }
                th { background: #3333FF; color: white; padding: 8px; border: 1px solid #999; }
                td { padding: 6px; border: 1px solid #999; }
            </style>
        </head>
        <body>
            <h2>${title}</h2>
            <p>Tanggal: ${new Date().toLocaleString('id-ID')}</p>
            ${data}
        </body>
    </html>`;
    
    const blob = new Blob(['\ufeff', html], { type: 'application/vnd.ms-excel' });
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = filename + '.xls';
    a.click();
    URL.revokeObjectURL(url);
}

function exportToWord(data, filename, title = 'Laporan') {
    const html = `<html xmlns:${o}='urn:schemas-microsoft-com:office:office' xmlns:${w}='urn:schemas-microsoft-com:office:word' xmlns='http://www.w3.org/TR/REC-html40'>
        <head>
            <meta charset='utf-8'>
            <title>${title}</title>
            <style>
                table { border-collapse: collapse; width: 100%; }
                th { background: #3333FF; color: white; padding: 8px; border: 1px solid #999; }
                td { padding: 6px; border: 1px solid #999; }
            </style>
        </head>
        <body>
            <h1 style="color:#3333FF">${title}</h1>
            <p>Tanggal: ${new Date().toLocaleString('id-ID')}</p>
            ${data}
        </body>
    </html>`;
    
    const blob = new Blob(['\ufeff', html], { type: 'application/msword' });
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = filename + '.doc';
    a.click();
    URL.revokeObjectURL(url);
}

// ===== Format Helper =====
function formatRupiah(num) {
    return 'Rp ' + (num || 0).toLocaleString('id-ID');
}

// ===== Realtime Polling =====
let realtimeInterval = null;
let isPollingActive = true;

function startRealtime(url, callback) {
    realtimeInterval = setInterval(async () => {
        if (!isPollingActive) return;
        try {
            const response = await fetch(url);
            const data = await response.json();
            callback(data);
        } catch (error) {
            console.error('Realtime error:', error);
        }
    }, 30000); // 30 detik
}

// Pause polling saat tab tidak aktif (hemat bandwidth)
document.addEventListener('visibilitychange', () => {
    isPollingActive = !document.hidden;
});

// Cleanup saat pindah halaman
window.addEventListener('beforeunload', () => {
    if (realtimeInterval) clearInterval(realtimeInterval);
});

// ===== Fix aria-hidden Warning pada Semua Modal =====
// Blur element yang focus sebelum modal hidden agar tidak kena aria-hidden
document.querySelectorAll('.modal').forEach(modal => {
    modal.addEventListener('hide.bs.modal', () => {
        const activeElement = document.activeElement;
        
        if (activeElement && (
            activeElement.classList.contains('btn-close') || 
            modal.contains(activeElement)
        )) {
            activeElement.blur();
            document.body.focus();
        }
    });
});