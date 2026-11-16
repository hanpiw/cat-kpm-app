@extends('layouts.participant')

@section('title', 'Hasil Ujian')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card card-kpm shadow p-4 text-center">
            <div class="mb-3">
                <div class="d-inline-flex justify-content-center align-items-center bg-success bg-opacity-10 rounded-circle p-3 text-success" style="width: 80px; height: 80px;">
                    <span class="fs-1">🏆</span>
                </div>
            </div>

            <h3 class="fw-bold mb-1">Ujian Selesai!</h3>
            <p class="text-muted small mb-4">Terima kasih telah menyelesaikan ujian CAT KPM Palang Merah Remaja.</p>

            <!-- Score Display -->
            <div class="bg-light rounded-3 p-4 mb-4 border">
                <span class="text-muted small fw-semibold text-uppercase d-block mb-1">Skor Akhir</span>
                <h1 class="display-3 fw-bold text-kpm-primary mb-0">{{ $attempt->score }}</h1>
                <span class="text-muted small">dari total nilai maksimal 100</span>
            </div>

            <!-- Stats Breakdown -->
            <div class="row g-2 mb-4 text-center">
                <div class="col-4">
                    <div class="p-3 border rounded-3 bg-white">
                        <span class="d-block text-muted small">Jawaban Benar</span>
                        <h4 class="fw-bold text-success mb-0">{{ $attempt->total_correct }}</h4>
                    </div>
                </div>
                <div class="col-4">
                    <div class="p-3 border rounded-3 bg-white">
                        <span class="d-block text-muted small">Jawaban Salah</span>
                        <h4 class="fw-bold text-danger mb-0">{{ $attempt->total_wrong }}</h4>
                    </div>
                </div>
                <div class="col-4">
                    <div class="p-3 border rounded-3 bg-white">
                        <span class="d-block text-muted small">Terlewat / Kosong</span>
                        <h4 class="fw-bold text-secondary mb-0">{{ $attempt->total_unanswered }}</h4>
                    </div>
                </div>
            </div>

            <!-- Metadata Info -->
            <ul class="list-group list-group-flush text-start small mb-4">
                <li class="list-group-item d-flex justify-content-between px-0">
                    <span class="text-muted">Nama Peserta:</span>
                    <span class="fw-semibold">{{ $attempt->participant?->name ?? 'Peserta' }}</span>
                </li>
                <li class="list-group-item d-flex justify-content-between px-0">
                    <span class="text-muted">Kode Peserta:</span>
                    <span class="fw-semibold">{{ $attempt->participant?->participant_code ?? '-' }}</span>
                </li>
                <li class="list-group-item d-flex justify-content-between px-0">
                    <span class="text-muted">Waktu Mulai:</span>
                    <span>{{ $attempt->started_at ? $attempt->started_at->format('d M Y H:i:s') : '-' }}</span>
                </li>
                <li class="list-group-item d-flex justify-content-between px-0">
                    <span class="text-muted">Waktu Selesai:</span>
                    <span>{{ $attempt->finished_at ? $attempt->finished_at->format('d M Y H:i:s') : '-' }}</span>
                </li>
            </ul>

            <div class="alert alert-info small text-start mb-4">
                ℹ️ Hasil ujian Anda telah tersimpan secara permanen di database panitia. Sesuai ketentuan panitia KPM, pembahasan dan kunci jawaban tidak dipublikasikan ke peserta.
            </div>

            <a href="{{ route('participant.dashboard') }}" class="btn btn-outline-dark py-2">
                &laquo; Kembali ke Dashboard
            </a>
        </div>
    </div>
</div>
@endsection
