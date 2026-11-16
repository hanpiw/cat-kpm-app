<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'CAT KPM') }} - @yield('title', 'Ujian')</title>
    
    <!-- Bootstrap 5 CSS -->
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}">
    <!-- Local App CSS -->
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @stack('styles')
</head>
<body class="bg-light d-flex flex-column min-vh-100">
    <nav class="navbar navbar-expand-lg navbar-dark bg-kpm-primary shadow-sm">
        <div class="container">
            <span class="navbar-brand fw-bold mb-0">CAT KPM</span>
            <div class="d-flex align-items-center gap-3">
                <span class="text-white small d-none d-sm-inline">
                    {{ Auth::user()?->name ?? 'Peserta' }} 
                    @if(Auth::user()?->participant_code)
                        <span class="badge bg-white text-dark ms-1">{{ Auth::user()->participant_code }}</span>
                    @endif
                </span>
                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-outline-light btn-sm" onclick="return confirm('Apakah Anda yakin ingin keluar?')">Keluar</button>
                </form>
            </div>
        </div>
    </nav>

    <main class="container py-4 flex-grow-1">
        @include('partials.alerts')
        @yield('content')
    </main>

    <footer class="py-3 text-center text-muted small border-top bg-white mt-auto">
        &copy; 2026 CAT KPM — Palang Merah Remaja (PMR) Wira
    </footer>

    <!-- Bootstrap 5 Bundle JS -->
    <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    @stack('scripts')
</body>
</html>
