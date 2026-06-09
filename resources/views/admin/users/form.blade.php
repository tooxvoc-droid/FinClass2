@extends('layouts.app')
@section('title', isset($user) ? 'Edit Bendahara' : 'Tambah Bendahara')
@php $pageTitle = isset($user) ? 'Edit Bendahara' : 'Tambah Bendahara'; @endphp

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-user-tie me-2"></i>{{ $pageTitle }}
            </div>
            <div class="card-body">
                <div class="alert alert-warning small mb-3">
                    <strong>Aturan:</strong> 1 kelas = 1 bendahara. Kelas yang sudah ada bendaharanya tidak bisa dipilih.
                </div>

                <form action="{{ isset($user) ? route('admin.users.update', $user) : route('admin.users.store') }}" method="POST">
                    @csrf
                    @if(isset($user)) @method('PUT') @endif

                    <div class="mb-3">
                        <label class="form-label">Nama <span class="text-danger">*</span></label>
                        <input type="text" name="name" 
                               class="form-control @error('name') is-invalid @enderror" 
                               value="{{ old('name', $user->name ?? '') }}" required>
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email <span class="text-danger">*</span></label>
                        <input type="email" name="email" 
                               class="form-control @error('email') is-invalid @enderror" 
                               value="{{ old('email', $user->email ?? '') }}" required>
                        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password {{ isset($user) ? '' : '*' }}</label>
                        <input type="password" name="password" 
                               class="form-control @error('password') is-invalid @enderror"
                               {{ isset($user) ? '' : 'required' }}>
                        @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        @if(isset($user)) <small class="text-muted">Kosongkan jika tidak diubah</small> @endif
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Konfirmasi Password</label>
                        <input type="password" name="password_confirmation" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Kelas <span class="text-danger">*</span></label>
                        <select name="class_id" class="form-select @error('class_id') is-invalid @enderror" required>
                            <option value="">-- Pilih Kelas --</option>
                            @php
                                $terpakai = \App\Models\User::where('role', 'bendahara')
                                    ->whereNotNull('class_id')
                                    ->when(isset($user), fn($q) => $q->where('id', '!=', $user->id))
                                    ->pluck('class_id')->toArray();
                            @endphp
                            @foreach($kelas as $k)
                                @php $terpakai_flag = in_array($k->id, $terpakai); @endphp
                                <option value="{{ $k->id }}" 
                                    {{ $terpakai_flag ? 'disabled' : '' }}
                                    {{ old('class_id', $user->class_id ?? '') == $k->id ? 'selected' : '' }}>
                                    {{ $k->class_name }} {{ $terpakai_flag ? '(sudah ada)' : '' }}
                                </option>
                            @endforeach
                        </select>
                        @error('class_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary flex-fill">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection