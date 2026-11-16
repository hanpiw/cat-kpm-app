@extends('layouts.admin')

@section('title', 'Edit Ujian')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="fw-bold mb-0">Edit Pengaturan Ujian</h4>
            <a href="{{ route('admin.exams.index') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
        </div>

        <div class="card card-kpm shadow-sm p-4">
            <form action="{{ route('admin.exams.update', $exam) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="title" class="form-label fw-semibold">Judul Ujian <span class="text-danger">*</span></label>
                    <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $exam->title) }}" required>
                    @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="seconds_per_question" class="form-label fw-semibold">Batas Waktu / Soal (Detik) <span class="text-danger">*</span></label>
                        <input type="number" name="seconds_per_question" id="seconds_per_question" class="form-control @error('seconds_per_question') is-invalid @enderror" value="{{ old('seconds_per_question', $exam->seconds_per_question) }}" min="10" max="120" required>
                        <small class="text-muted">Standar: 30 detik.</small>
                        @error('seconds_per_question')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="duration_minutes" class="form-label fw-semibold">Durasi Total (Menit) <span class="text-danger">*</span></label>
                        <input type="number" name="duration_minutes" id="duration_minutes" class="form-control @error('duration_minutes') is-invalid @enderror" value="{{ old('duration_minutes', $exam->duration_minutes) }}" min="5" max="180" required>
                        <small class="text-muted">Standar: 50 menit (100 soal @ 30 detik).</small>
                        @error('duration_minutes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label for="status" class="form-label fw-semibold">Status Ujian <span class="text-danger">*</span></label>
                    <select name="status" id="status" class="form-select @error('status') is-invalid @enderror" required>
                        <option value="active" {{ old('status', $exam->status) === 'active' ? 'selected' : '' }}>Active (Dapat Dikerjakan Peserta)</option>
                        <option value="closed" {{ old('status', $exam->status) === 'closed' ? 'selected' : '' }}>Closed (Ditutup)</option>
                        <option value="draft" {{ old('status', $exam->status) === 'draft' ? 'selected' : '' }}>Draft</option>
                    </select>
                    @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="instructions" class="form-label fw-semibold">Petunjuk Pengerjaan</label>
                    <textarea name="instructions" id="instructions" rows="4" class="form-control">{{ old('instructions', $exam->instructions) }}</textarea>
                </div>

                <button type="submit" class="btn btn-kpm-primary w-100 py-2">Simpan Pengaturan Ujian</button>
            </form>
        </div>
    </div>
</div>
@endsection
