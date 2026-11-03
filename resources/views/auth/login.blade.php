@extends('layouts.guest')

@section('title', 'Login Masuk')

@section('content')
<div class="card card-kpm shadow-sm p-4">
    <div class="text-center mb-4">
        <div class="d-inline-flex justify-content-center align-items-center bg-danger bg-opacity-10 rounded-circle mb-3" style="width: 68px; height: 68px;">
            <span class="fs-2">⛑️</span>
        </div>
        <h3 class="fw-bold text-kpm-primary mb-1">CAT KPM</h3>
        <p class="text-muted small">Computer Assisted Test — PMR Wira</p>
    </div>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="mb-3">
            <label for="login_id" class="form-label fw-semibold">Username atau Kode Peserta</label>
            <input type="text" 
                   class="form-control @error('login_id') is-invalid @enderror" 
                   id="login_id" 
                   name="login_id" 
                   value="{{ old('login_id') }}" 
                   placeholder="Contoh: admin atau PMR-001" 
                   required 
                   autofocus>
        </div>

        <div class="mb-3">
            <label for="password" class="form-label fw-semibold">Password</label>
            <div class="input-group">
                <input type="password" 
                       class="form-control @error('password') is-invalid @enderror" 
                       id="password" 
                       name="password" 
                       placeholder="Masukkan password Anda" 
                       required>
                <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                    <span id="togglePasswordIcon">👁️</span>
                </button>
            </div>
        </div>

        <div class="mb-4 form-check">
            <input type="checkbox" class="form-check-input" id="remember" name="remember">
            <label class="form-check-label text-muted small" for="remember">Ingat saya pada perangkat ini</label>
        </div>

        <button type="submit" class="btn btn-kpm-primary w-100 py-2">
            Masuk ke Ujian
        </button>
    </form>

    <div class="mt-4 pt-3 border-top text-center text-muted small">
        Panitia KPM — Palang Merah Remaja
    </div>
</div>
@endsection

@push('scripts')
<script>
    const toggleBtn = document.getElementById('togglePassword');
    const pwdInput = document.getElementById('password');
    const pwdIcon = document.getElementById('togglePasswordIcon');

    toggleBtn.addEventListener('click', function () {
        const type = pwdInput.getAttribute('type') === 'password' ? 'text' : 'password';
        pwdInput.setAttribute('type', type);
        pwdIcon.textContent = type === 'password' ? '👁️' : '🙈';
    });
</script>
@endpush
