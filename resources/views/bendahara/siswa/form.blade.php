@extends('layouts.app')
@section('title', isset($student) ? 'Edit Siswa' : 'Tambah Siswa')
@php $pageTitle = isset($student) ? 'Edit Siswa' : 'Tambah Siswa'; @endphp

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-user-graduate me-2"></i>{{ $pageTitle }}
            </div>
            <div class="card-body">
                <form action="{{ isset($student) ? route('bendahara.siswa.update', $student) : route('bendahara.siswa.store') }}" method="POST">
                    @csrf
                    @if(isset($student)) @method('PUT') @endif

                    <div class="mb-3">
                        <label class="form-label">No Absen <span class="text-danger">*</span></label>
                        <input type="number" name="absent_number" 
                               class="form-control @error('absent_number') is-invalid @enderror" 
                               value="{{ old('absent_number', $student->absent_number ?? '') }}" 
                               min="1" required>
                        @error('absent_number') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">NISN <span class="text-danger">*</span></label>
                        <input type="text" name="nisn" 
                               class="form-control @error('nisn') is-invalid @enderror" 
                               value="{{ old('nisn', $student->nisn ?? '') }}" required>
                        @error('nisn') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nama <span class="text-danger">*</span></label>
                        <input type="text" name="name" 
                               class="form-control @error('name') is-invalid @enderror" 
                               value="{{ old('name', $student->name ?? '') }}" required>
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <a href="{{ route('bendahara.siswa.index') }}" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary flex-fill">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection