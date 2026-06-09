@extends('layouts.app')
@section('title', 'Siswa')
@php $pageTitle = 'Data Siswa'; @endphp

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
        <span><i class="fas fa-users me-2"></i>Siswa {{ auth()->user()->kelas->class_name }}</span>
        <a href="{{ route('bendahara.siswa.create') }}" class="btn btn-sm btn-primary">
            <i class="fas fa-plus me-1"></i>Tambah
        </a>
    </div>
    
    <div class="card-body bg-light py-2 border-bottom">
        <form method="GET" class="row g-2">
            <div class="col-8">
                <input type="text" name="search" class="form-control form-control-sm" 
                       placeholder="Cari nama/NISN..." value="{{ $search ?? '' }}">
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
                @forelse($students as $s)
                <tr>
                    <td><span class="badge bg-primary">{{ $s->absent_number }}</span></td>
                    <td><strong>{{ $s->name }}</strong></td>
                    <td class="d-none d-sm-table-cell small text-muted">{{ $s->nisn }}</td>
                    <td>
                        <a href="{{ route('bendahara.siswa.edit', $s) }}" class="btn btn-sm btn-outline-primary">
                            <i class="fas fa-edit"></i>
                        </a>
                        <button class="btn btn-sm btn-outline-danger" 
                                onclick="confirmDelete('{{ route('bendahara.siswa.destroy', $s) }}', '{{ $s->name }}')">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
                @empty
                <tr><td colspan="4" class="text-center py-3 text-muted">
                    {{ $search ?? false ? 'Tidak ditemukan' : 'Belum ada' }}
                </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    @if($students->count() > 0)
    <div class="card-footer bg-white py-2">
        <small class="text-muted">{{ $students->count() }} data</small>
    </div>
    @endif
</div>
@endsection