@extends('layouts.admin')

@section('title', 'Edit Peserta')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="fw-bold mb-0">Edit Akun Peserta</h4>
            <a href="{{ route('admin.participants.index') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
        </div>

        <div class="card card-kpm shadow-sm p-4">
            <form action="{{ route('admin.participants.update', $participant) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="name" class="form-label fw-semibold">Nama Lengkap Peserta <span class="text-danger">*</span></label>
                    <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $participant->name) }}" required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="username" class="form-label fw-semibold">Username Login <span class="text-danger">*</span></label>
                    <input type="text" name="username" id="username" class="form-control @error('username') is-invalid @enderror" value="{{ old('username', $participant->username) }}" required>
                    @error('username')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="participant_code" class="form-label fw-semibold">Kode Peserta (Opsional)</label>
                    <input type="text" name="participant_code" id="participant_code" class="form-control @error('participant_code') is-invalid @enderror" value="{{ old('participant_code', $participant->participant_code) }}">
                    @error('participant_code')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label fw-semibold">Ganti Password (Kosongkan jika tidak diubah)</label>
                    <input type="text" name="password" id="password" class="form-control @error('password') is-invalid @enderror" placeholder="Biarkan kosong jika tetap">
                    <small class="text-muted">Masukkan password baru jika ingin mereset password peserta.</small>
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4 form-check">
                    <input type="checkbox" name="is_active" id="is_active" value="1" class="form-check-input" {{ old('is_active', $participant->is_active) ? 'checked' : '' }}>
                    <label for="is_active" class="form-check-label fw-semibold">Akun Aktif (Dapat Login)</label>
                </div>

                <button type="submit" class="btn btn-kpm-primary w-100 py-2">
                    Perbarui Data Peserta
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
