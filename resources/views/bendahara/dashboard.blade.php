@extends('layouts.app')
@section('title', 'Dashboard Bendahara')
@php $pageTitle = 'Dashboard Bendahara'; @endphp

@section('content')
<div class="alert alert-primary small mb-3">
    <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
        <div>
            <i class="fas fa-info-circle me-1"></i>
            Kelas <strong>{{ $kelas->class_name }}</strong>
            <span class="d-none d-sm-inline">• Kas Rp {{ number_format($kelas->kas_amount, 0, ',', '.') }} setiap {{ $kelas->kas_day_name }}</span>
        </div>
        <small class="text-muted">
            <i class="fas fa-circle text-success" style="font-size:8px;"></i>
            <span id="lastUpdate">{{ $updated }}</span>
        </small>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card border-start border-success border-4 h-100">
            <div class="card-body">
                <small class="text-muted text-uppercase" style="font-size:0.7rem;">Total Masuk</small>
                <h5 class="text-success mb-0 mt-1" id="statMasuk">Rp {{ number_format($masuk, 0, ',', '.') }}</h5>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-start border-danger border-4 h-100">
            <div class="card-body">
                <small class="text-muted text-uppercase" style="font-size:0.7rem;">Total Keluar</small>
                <h5 class="text-danger mb-0 mt-1" id="statKeluar">Rp {{ number_format($keluar, 0, ',', '.') }}</h5>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-start border-primary border-4 h-100">
            <div class="card-body">
                <small class="text-muted text-uppercase" style="font-size:0.7rem;">Saldo Akhir</small>
                <h5 class="text-primary mb-0 mt-1" id="statSaldo">Rp {{ number_format($saldo, 0, ',', '.') }}</h5>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-8">
        <div class="card h-100">
            <div class="card-header"><i class="fas fa-chart-bar me-2 text-primary"></i>Tren 6 Bulan</div>
            <div class="card-body">
                @if(count($monthly) > 0)
                    <div class="chart-container"><canvas id="trendChart"></canvas></div>
                @else
                    <div class="text-center py-4 text-muted">
                        <i class="fas fa-chart-bar fa-2x mb-2"></i>
                        <p class="mb-0">Belum ada transaksi</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="fas fa-history me-2 text-primary"></i>Transaksi Terakhir</span>
                <button class="btn btn-sm btn-outline-primary" onclick="exportExcel()">
                    <i class="fas fa-download"></i>
                </button>
            </div>
            <div class="list-group list-group-flush" style="max-height:320px;overflow-y:auto;">
                @forelse($trx as $t)
                <div class="list-group-item py-2">
                    <div class="d-flex justify-content-between align-items-start">
                        <div class="me-2" style="min-width:0;flex:1;">
                            <div class="fw-semibold text-truncate small">{{ $t->description ?? ($t->student->name ?? '-') }}</div>
                            <small class="text-muted">{{ $t->transaction_date->format('d M Y') }}</small>
                        </div>
                        <div class="text-end flex-shrink-0">
                            <div class="small fw-bold {{ $t->type === 'masuk' ? 'text-success' : 'text-danger' }}">
                                {{ $t->type === 'masuk' ? '+' : '-' }}Rp {{ number_format($t->amount, 0, ',', '.') }}
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="list-group-item text-center text-muted py-4">Belum ada transaksi</div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mt-3">
    <div class="col-md-6">
        <div class="card">
            <div class="card-body py-3">
                <div class="d-flex justify-content-between">
                    <div>
                        <small class="text-muted d-block" style="font-size:0.75rem;">Kas Bulan Ini</small>
                        <strong class="text-success">Rp {{ number_format($masukBulanIni, 0, ',', '.') }}</strong>
                    </div>
                    <div>
                        <small class="text-muted d-block text-end" style="font-size:0.75rem;">Pengeluaran Bulan Ini</small>
                        <strong class="text-danger">Rp {{ number_format($keluarBulanIni, 0, ',', '.') }}</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-body py-3">
                <div class="d-flex justify-content-between">
                    <div>
                        <small class="text-muted d-block" style="font-size:0.75rem;">Total Siswa</small>
                        <strong>{{ $totalSiswa }} orang</strong>
                    </div>
                    <div>
                        <small class="text-muted d-block text-end" style="font-size:0.75rem;">Kas per Pertemuan</small>
                        <strong class="text-primary">Rp {{ number_format($kelas->kas_amount, 0, ',', '.') }}</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function formatIDR(n) { return 'Rp ' + Math.round(n || 0).toLocaleString('id-ID'); }

const monthlyData = @json($monthly);
let trendChart = null;
if (monthlyData.length > 0) {
    trendChart = new Chart(document.getElementById('trendChart'), {
        type: 'bar',
        data: {
            labels: monthlyData.map(m => m.month),
            datasets: [
                { label: 'Masuk', data: monthlyData.map(m => m.masuk), backgroundColor: '#198754', borderRadius: 4 },
                { label: 'Keluar', data: monthlyData.map(m => m.keluar), backgroundColor: '#dc3545', borderRadius: 4 }
            ]
        },
        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'top', labels: { boxWidth: 12 } } }, scales: { y: { beginAtZero: true, ticks: { callback: v => 'Rp ' + (v/1000) + 'k' } } } }
    });
}

startRealtime('{{ route("bendahara.dashboard.stats") }}', function(data) {
    document.getElementById('statMasuk').textContent = formatIDR(data.masuk);
    document.getElementById('statKeluar').textContent = formatIDR(data.keluar);
    document.getElementById('statSaldo').textContent = formatIDR(data.saldo);
    document.getElementById('lastUpdate').textContent = data.updated;
    if (trendChart && data.monthly.length > 0) {
        trendChart.data.labels = data.monthly.map(m => m.month);
        trendChart.data.datasets[0].data = data.monthly.map(m => m.masuk);
        trendChart.data.datasets[1].data = data.monthly.map(m => m.keluar);
        trendChart.update('none');
    }
});

async function exportExcel() {
    try {
        showToast('Mempersiapkan...', 'info');
        const res = await fetch('{{ route("bendahara.export.class") }}');
        const json = await res.json();
        let html = `<h3>Kelas: ${json.kelas}</h3><p>Kas: Rp ${json.kas.nominal} setiap ${json.kas.hari}</p><table><tr><th>Masuk</th><th>Keluar</th><th>Saldo</th></tr><tr><td>${json.summary.masuk}</td><td>${json.summary.keluar}</td><td>${json.summary.saldo}</td></tr></table><h4>Transaksi</h4><table><tr><th>Tanggal</th><th>Jenis</th><th>Nominal</th><th>Keterangan</th></tr>${json.trx.map(t => `<tr><td>${t.tanggal}</td><td>${t.jenis}</td><td>${t.nominal}</td><td>${t.keterangan}</td></tr>`).join('')}</table>`;
        exportToExcel(html, 'Laporan_' + json.kelas, 'Laporan Kelas');
        showToast('Export berhasil!', 'success');
    } catch(e) { showToast('Gagal: ' + e.message, 'danger'); }
}
</script>
@endpush