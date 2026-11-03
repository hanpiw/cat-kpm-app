@extends('layouts.admin')

@section('title', 'Rincian Hasil Peserta')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-0">Rincian Hasil Jawaban Peserta</h3>
        <p class="text-muted small mb-0">{{ $attempt->participant->name }} ({{ $attempt->participant->username }}) — Attempt #{{ $attempt->attempt_number }}</p>
    </div>
    <a href="{{ route('admin.results.index') }}" class="btn btn-outline-secondary">
        &laquo; Kembali ke Rekap
    </a>
</div>

<!-- Score Summary Card -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card card-kpm p-3 text-center">
            <span class="text-muted small">Skor Akhir</span>
            <h2 class="fw-bold mb-0 text-kpm-primary">{{ $attempt->score }} <small class="fs-6 text-muted">/100</small></h2>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card card-kpm p-3 text-center">
            <span class="text-muted small">Jawaban Benar</span>
            <h2 class="fw-bold mb-0 text-success">{{ $attempt->total_correct }}</h2>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card card-kpm p-3 text-center">
            <span class="text-muted small">Jawaban Salah</span>
            <h2 class="fw-bold mb-0 text-danger">{{ $attempt->total_wrong }}</h2>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card card-kpm p-3 text-center">
            <span class="text-muted small">Tidak Dijawab / Timeout</span>
            <h2 class="fw-bold mb-0 text-secondary">{{ $attempt->total_unanswered }}</h2>
        </div>
    </div>
</div>

<!-- 50 Question Review Breakdown -->
<div class="card card-kpm shadow-sm p-4">
    <h5 class="fw-bold mb-4 border-bottom pb-2">Daftar Pemeriksaan 50 Soal</h5>

    <div class="d-flex flex-column gap-3">
        @foreach($attempt->attemptQuestions as $attQ)
            @php
                $correctKeyOpt = $attQ->question && $attQ->question->answerKey 
                    ? $attQ->question->answerKey->correctOption 
                    : null;
                $userSelectedOpt = $attQ->selectedOption;
            @endphp
            <div class="p-3 border rounded-3 {{ $attQ->is_correct ? 'bg-success bg-opacity-10 border-success' : ($attQ->status === 'timed_out' ? 'bg-light' : 'bg-danger bg-opacity-10 border-danger') }}">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <strong class="fs-6">
                        No. {{ $attQ->sequence_no }}: {{ $attQ->question_text_snapshot }}
                    </strong>
                    <div>
                        @if($attQ->is_correct)
                            <span class="badge bg-success">✅ Benar (+2)</span>
                        @elseif($attQ->status === 'timed_out' || !$userSelectedOpt)
                            <span class="badge bg-secondary">⏱️ Timeout / Kosong (0)</span>
                        @else
                            <span class="badge bg-danger">❌ Salah (0)</span>
                        @endif
                    </div>
                </div>

                <div class="small ps-2">
                    <div>
                        <span class="text-muted">Jawaban Peserta:</span>
                        @if($userSelectedOpt)
                            <strong>{{ $userSelectedOpt->option_label_snapshot }}. {{ $userSelectedOpt->option_text_snapshot }}</strong>
                        @else
                            <em class="text-secondary">Tidak menjawab</em>
                        @endif
                    </div>
                    <div>
                        <span class="text-muted">Kunci Resmi:</span>
                        @if($correctKeyOpt)
                            <span class="text-success fw-bold">{{ $correctKeyOpt->option_label }}. {{ $correctKeyOpt->option_text }}</span>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
