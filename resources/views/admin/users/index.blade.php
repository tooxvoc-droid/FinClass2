@extends('layouts.app')
@section('title', 'Bendahara')
@php $pageTitle = 'Kelola Bendahara'; @endphp

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between">
        <span><i class="fas fa-user-tie me-2"></i>Daftar Bendahara</span>
        <a href="{{ route('admin.users.create') }}" class="btn btn-sm btn-primary">
            <i class="fas fa-plus me-1"></i>Tambah
        </a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th width="50" class="d-none d-sm-table-cell">No</th>
                    <th>Nama</th>
                    <th class="d-none d-md-table-cell">Email</th>
                    <th>Kelas</th>
                    <th width="120">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $i => $u)
                <tr>
                    <td class="d-none d-sm-table-cell">{{ $i + 1 }}</td>
                    <td><strong>{{ $u->name }}</strong></td>
                    <td class="d-none d-md-table-cell small">{{ $u->email }}</td>
                    <td><span class="badge bg-primary">{{ $u->kelas->class_name ?? '-' }}</span></td>
                    <td>
                        <a href="{{ route('admin.users.edit', $u) }}" class="btn btn-sm btn-outline-primary">
                            <i class="fas fa-edit"></i>
                        </a>
                        <button class="btn btn-sm btn-outline-danger" 
                                onclick="confirmDelete('{{ route('admin.users.destroy', $u) }}', '{{ $u->name }}')">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center py-3 text-muted">Belum ada</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection