@extends('layouts.app')
@section('title', 'Rekap Kas')
@php $pageTitle = 'Rekap Kas'; @endphp

@section('content')
<div class="alert alert-info small mb-3">
    <i class="fas fa-info-circle me-1"></i>
    Kelas <strong>{{ $kelas->class_name }}</strong> • 
    Rp {{ number_format($kelas->kas_amount, 0, ',', '.') }} setiap {{ $kelas->kas_day_name }}
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
        <span><i class="fas fa-table me-2"></i>Rekap Kas Mingguan</span>
        <form method="GET" class="d-flex gap-2">
            <input type="month" name="period" value="{{ $period }}" class="form-control form-control-sm" style="width: 140px;">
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
                    @foreach($weeks as $w)
                    <th width="70" class="{{ $w['is_today'] ? 'bg-warning bg-opacity-25' : '' }}">
                        <div class="fw-bold">M{{ $w['num'] }}</div>
                        <small class="text-muted d-block" style="font-size:0.65rem;">{{ $w['date'] }}</small>
                        @if($w['is_today'])
                            <span class="badge bg-warning text-dark mt-1" style="font-size:0.6rem;">HARI INI</span>
                        @endif
                    </th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @forelse($students as $s)
                @php $myTrans = $transactions[$s->id] ?? collect(); @endphp
                <tr>
                    <td class="text-center d-none d-sm-table-cell">{{ $s->absent_number }}</td>
                    <td><strong>{{ $s->name }}</strong></td>
                    <td class="d-none d-md-table-cell small text-muted">{{ $s->nisn }}</td>
                    @foreach($weeks as $w)
                    @php 
                        $paid = $myTrans->where('week_of_month', $w['num'])->count() > 0;
                        $canEdit = $w['passed']; // Hanya bisa edit jika tanggal sudah lewat atau hari ini
                    @endphp
                    <td class="text-center">
                        @if($canEdit)
                            <button class="btn-status {{ $paid ? 'paid' : 'unpaid' }}"
                                    onclick="toggleKas({{ $s->id }}, {{ $w['num'] }}, this)"
                                    title="{{ $paid ? 'Klik untuk batalkan' : 'Klik untuk tandai lunas' }}">
                                {{ $paid ? '✓' : '✕' }}
                            </button>
                        @else
                            <button class="btn-status future" disabled 
                                    data-tooltip="Belum waktunya ({{ $w['date'] }})"
                                    title="Belum waktunya - Tanggal {{ $w['date'] }}">
                                <i class="fas fa-clock" style="font-size:0.7rem;"></i>
                            </button>
                        @endif
                    </td>
                    @endforeach
                </tr>
                @empty
                <tr><td colspan="7" class="text-center py-3 text-muted">Belum ada siswa</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <div class="card-footer bg-white no-print">
        <button class="btn btn-sm btn-primary w-100" onclick="exportMatriks()">
            <i class="fas fa-download me-1"></i>Export Excel
        </button>
    </div>
</div>

{{-- Info Box --}}
<div class="alert alert-light border mt-3 small">
    <h6 class="alert-heading mb-2"><i class="fas fa-info-circle me-1"></i>Cara Kerja:</h6>
    <ul class="mb-0 ps-3">
        <li>Tombol <span class="btn-status future" style="width:14px;height:14px;display:inline-flex;font-size:0.5rem;"><i class="fas fa-clock"></i></span> = Belum waktunya (tanggal kas belum tiba)</li>
        <li>Tombol <span class="btn-status unpaid" style="width:14px;height:14px;display:inline-flex;font-size:0.5rem;">✕</span> = Belum bayar (klik untuk tandai lunas)</li>
        <li>Tombol <span class="btn-status paid" style="width:14px;height:14px;display:inline-flex;font-size:0.5rem;">✓</span> = Sudah lunas (klik untuk batalkan)</li>
        <li>Kolom dengan background kuning = Hari kas hari ini</li>
    </ul>
</div>
@endsection

@push('scripts')
<script>
async function toggleKas(studentId, week, btn) {
    btn.disabled = true;
    const orig = btn.innerHTML;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
    
    try {
        const res = await fetch('{{ route("bendahara.kas.toggle") }}', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF_TOKEN },
            body: JSON.stringify({ student_id: studentId, week: week, period: '{{ $period }}' })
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
    exportToExcel(table.outerHTML, 'Matriks_{{ $period }}', 'Rekap Kas {{ $kelas->class_name }}');
}
</script>
@endpush