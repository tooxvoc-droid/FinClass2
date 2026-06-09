@extends('layouts.app')
@section('title', 'Kelas')
@php $pageTitle = 'Kelola Kelas'; @endphp

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between">
        <span><i class="fas fa-school me-2"></i>Daftar Kelas</span>
        <a href="{{ route('admin.kelas.create') }}" class="btn btn-sm btn-primary">
            <i class="fas fa-plus me-1"></i>Tambah
        </a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th width="50">No</th>
                    <th>Nama</th>
                    <th>Kas</th>
                    <th>Hari</th>
                    <th class="d-none d-sm-table-cell">Siswa</th>
                    <th width="120">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($kelas as $i => $k)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td><strong>{{ $k->class_name }}</strong></td>
                    <td>Rp {{ number_format($k->kas_amount, 0, ',', '.') }}</td>
                    <td><span class="badge bg-info">{{ $k->kas_day_name }}</span></td>
                    <td class="d-none d-sm-table-cell">{{ $k->students_count }}</td>
                    <td>
                        <a href="{{ route('admin.kelas.edit', $k) }}" class="btn btn-sm btn-outline-primary">
                            <i class="fas fa-edit"></i>
                        </a>
                        <button class="btn btn-sm btn-outline-danger" 
                                onclick="confirmDelete('{{ route('admin.kelas.destroy', $k) }}', '{{ $k->class_name }}')">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center py-3 text-muted">Belum ada</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection