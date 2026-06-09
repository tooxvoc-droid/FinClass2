@extends('layouts.app')
@section('title', 'Pengeluaran')
@php $pageTitle = 'Uang Keluar'; @endphp

@section('content')
<div class="row g-3">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-plus-circle me-2"></i>Tambah Pengeluaran
            </div>
            <div class="card-body">
                <form action="{{ route('bendahara.keluar.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Nominal (Rp) <span class="text-danger">*</span></label>
                        <input type="number" name="amount" 
                               class="form-control @error('amount') is-invalid @enderror" 
                               value="{{ old('amount') }}" min="1" required>
                        @error('amount') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Keterangan <span class="text-danger">*</span></label>
                        <textarea name="description" rows="2" 
                                  class="form-control @error('description') is-invalid @enderror" 
                                  required>{{ old('description') }}</textarea>
                        @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tanggal <span class="text-danger">*</span></label>
                        <input type="date" name="transaction_date" 
                               class="form-control @error('transaction_date') is-invalid @enderror" 
                               value="{{ old('transaction_date', date('Y-m-d')) }}" required>
                        @error('transaction_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Simpan</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between">
                <span><i class="fas fa-list me-2"></i>Riwayat</span>
                <span class="badge bg-danger">{{ $expenses->count() }}</span>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th class="d-none d-md-table-cell">Keterangan</th>
                            <th>Nominal</th>
                            <th width="60">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($expenses as $e)
                        <tr>
                            <td class="small">{{ $e->transaction_date->format('d M Y') }}</td>
                            <td class="d-none d-md-table-cell small">{{ $e->description }}</td>
                            <td>
                                <div class="d-md-none small text-muted mb-1">{{ $e->description }}</div>
                                <strong class="text-danger">Rp {{ number_format($e->amount, 0, ',', '.') }}</strong>
                            </td>
                            <td>
                                <button class="btn btn-sm btn-outline-danger" 
                                        onclick="confirmDelete('{{ route('bendahara.keluar.destroy', $e) }}', 'pengeluaran ini')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center py-3 text-muted">Belum ada</td></tr>
                        @endforelse
                    </tbody>
                    @if($expenses->count() > 0)
                    <tfoot class="table-light">
                        <tr>
                            <th colspan="2" class="text-end">Total:</th>
                            <th class="text-danger">Rp {{ number_format($expenses->sum('amount'), 0, ',', '.') }}</th>
                            <th></th>
                        </tr>
                    </tfoot>
                    @endif
                </table>
            </div>
        </div>
    </div>
</div>
@endsection