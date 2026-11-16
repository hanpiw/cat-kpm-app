@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<div class="mb-4">
    <h3 class="fw-bold mb-1">Dashboard Administrator</h3>
    <p class="text-muted">Pantau status pelaksanaan ujian CAT KPM, peserta, dan hasil ujian.</p>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card card-kpm p-3">
            <span class="text-muted small">Total Peserta</span>
            <h2 class="fw-bold mb-0 text-dark">{{ $totalParticipants ?? 0 }}</h2>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card card-kpm p-3">
            <span class="text-muted small">Sedang Ujian</span>
            <h2 class="fw-bold mb-0 text-primary">{{ $inProgressCount ?? 0 }}</h2>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card card-kpm p-3">
            <span class="text-muted small">Selesai Ujian</span>
            <h2 class="fw-bold mb-0 text-success">{{ $completedCount ?? 0 }}</h2>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card card-kpm p-3">
            <span class="text-muted small">Bank Soal Aktif</span>
            <h2 class="fw-bold mb-0 text-danger">{{ $totalQuestions ?? 0 }}</h2>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card card-kpm shadow-sm">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0">Ujian Berlangsung / Terbaru</h6>
                <a href="{{ route('admin.results.index') }}" class="btn btn-outline-secondary btn-sm">Lihat Semua</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Peserta</th>
                            <th>Status</th>
                            <th>Nilai</th>
                            <th>Waktu Selesai</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentAttempts ?? [] as $att)
                        <tr>
                            <td>
                                <strong>{{ $att->participant->name ?? '-' }}</strong><br>
                                <small class="text-muted">{{ $att->participant->username ?? '' }}</small>
                            </td>
                            <td>
                                @if($att->status === 'completed')
                                    <span class="badge bg-success">Selesai</span>
                                @elseif($att->status === 'in_progress')
                                    <span class="badge bg-primary">Sedang Ujian</span>
                                @elseif($att->status === 'timed_out' || $att->status === 'expired')
                                    <span class="badge bg-warning text-dark">Waktu Habis</span>
                                @else
                                    <span class="badge bg-secondary">{{ ucfirst($att->status) }}</span>
                                @endif
                            </td>
                            <td class="fw-bold">{{ $att->score }}</td>
                            <td class="text-muted small">
                                {{ $att->finished_at ? $att->finished_at->format('H:i:s d/m') : '-' }}
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center py-4 text-muted">
                                Belum ada riwayat attempt ujian.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card card-kpm shadow-sm p-4">
            <h6 class="fw-bold mb-3">Aksi Cepat</h6>
            <div class="d-grid gap-2">
                <a href="{{ route('admin.participants.index') }}" class="btn btn-outline-dark text-start py-2">
                    👥 Kelola Data Peserta
                </a>
                <a href="{{ route('admin.questions.index') }}" class="btn btn-outline-dark text-start py-2">
                    📝 Kelola Bank Soal ({{ \App\Models\Question::count() }} Soal)
                </a>
                <a href="{{ route('admin.exams.index') }}" class="btn btn-outline-dark text-start py-2">
                    ⚙️ Pengaturan Ujian CAT
                </a>
                <a href="{{ route('admin.results.index') }}" class="btn btn-outline-dark text-start py-2">
                    📊 Rekap Hasil & Nilai
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
