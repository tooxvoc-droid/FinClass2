@extends('layouts.app')
@section('title', isset($kelas) ? 'Edit Kelas' : 'Tambah Kelas')
@php $pageTitle = isset($kelas) ? 'Edit Kelas' : 'Tambah Kelas'; @endphp

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-school me-2"></i>{{ $pageTitle }}
            </div>
            <div class="card-body">
                <form action="{{ isset($kelas) ? route('admin.kelas.update', $kelas) : route('admin.kelas.store') }}" method="POST">
                    @csrf
                    @if(isset($kelas)) @method('PUT') @endif

                    <div class="mb-3">
                        <label class="form-label">Nama Kelas <span class="text-danger">*</span></label>
                        <input type="text" name="class_name" 
                               class="form-control @error('class_name') is-invalid @enderror" 
                               value="{{ old('class_name', $kelas->class_name ?? '') }}" 
                               placeholder="XII IPA 1" required>
                        @error('class_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nominal Kas (Rp) <span class="text-danger">*</span></label>
                        <input type="number" name="kas_amount" 
                               class="form-control @error('kas_amount') is-invalid @enderror" 
                               value="{{ old('kas_amount', $kelas->kas_amount ?? 5000) }}" 
                               min="0" step="500" required>
                        @error('kas_amount') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Hari Kas <span class="text-danger">*</span></label>
                        <select name="kas_day" class="form-select @error('kas_day') is-invalid @enderror" required>
                            @foreach(['senin','selasa','rabu','kamis','jumat','sabtu'] as $d)
                                <option value="{{ $d }}" {{ old('kas_day', $kelas->kas_day ?? 'senin') == $d ? 'selected' : '' }}>
                                    {{ ucfirst($d) }}
                                </option>
                            @endforeach
                        </select>
                        @error('kas_day') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <a href="{{ route('admin.kelas.index') }}" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary flex-fill">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection