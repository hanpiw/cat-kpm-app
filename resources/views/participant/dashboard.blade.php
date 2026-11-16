@extends('layouts.participant')

@section('title', 'Dashboard Peserta')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card card-kpm shadow-sm p-4 mb-4">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-danger bg-opacity-10 rounded-circle p-3 text-danger fs-3">
                        ⛑️
                    </div>
                    <div>
                        <h4 class="fw-bold mb-0">Ujian CAT KPM — PMR Wira</h4>
                        <span class="text-muted small">Palang Merah Remaja Tingkat Wira</span>
                    </div>
                </div>
                <div class="text-end">
                    <span class="d-block fw-semibold text-dark">{{ Auth::user()?->name ?? 'Peserta' }}</span>
                    <span class="badge bg-danger text-white">{{ Auth::user()?->participant_code ?? 'PMR-WIRA' }}</span>
                </div>
            </div>

            <hr>

            <h5 class="fw-bold mb-3">Petunjuk & Ketentuan Ujian:</h5>
            <ul class="list-group list-group-flush mb-4">
                <li class="list-group-item px-0">
                    <strong>Jumlah Soal:</strong> {{ $exam?->total_questions ?? 100 }} Soal Pilihan Ganda (40 Kepalangmerahan, 30 HPI, 30 Safer Access).
                </li>
                <li class="list-group-item px-0">
                    <strong>Batas Waktu per Soal:</strong> Maksimal {{ $exam?->seconds_per_question ?? 30 }} detik untuk setiap soal.
                </li>
                <li class="list-group-item px-0">
                    <strong>Durasi Maksimal Ujian:</strong> {{ $exam?->duration_minutes ?? 50 }} menit.
                </li>
                <li class="list-group-item px-0">
                    <strong>Navigasi Satu Arah:</strong> Pengerjaan hanya maju ke depan. Setelah tombol Lanjut diklik atau waktu 30 detik habis, soal terkunci dan Anda <em>tidak dapat kembali</em> ke soal sebelumnya.
                </li>
                <li class="list-group-item px-0">
                    <strong>Penyimpanan & Pengubahan Jawaban:</strong> Jawaban yang Anda pilih langsung tersimpan di server. Anda masih dapat mengubah pilihan jawaban selama sisa waktu 30 detik pada soal tersebut belum habis.
                </li>
                <li class="list-group-item px-0">
                    <strong>Waktu Habis (Timeout):</strong> Jika waktu {{ $exam?->seconds_per_question ?? 30 }} detik habis sebelum Anda memilih, soal otomatis terlewat dengan nilai 0.
                </li>
            </ul>

            <div class="alert alert-warning mb-4">
                <strong>Perhatian:</strong> Pastikan Anda login menggunakan akun/kode peserta milik Anda sendiri (lihat nama di pojok kanan atas). Satu akun hanya dapat digunakan oleh 1 orang pada 1 perangkat. Jika perangkat lain login menggunakan akun yang sama, sesi ujian Anda akan terhenti.
            </div>

            @if(isset($activeAttempt) && $activeAttempt->status === 'in_progress')
                <div class="d-grid">
                    <a href="{{ route('participant.attempt.show', $activeAttempt) }}" class="btn btn-kpm-primary py-3 fs-5">
                        Lanjutkan Ujian Yang Sedang Berlangsung &raquo;
                    </a>
                </div>
            @elseif(isset($latestAttempt) && $latestAttempt->status === 'reset')
                <div class="alert alert-warning mb-4 border-warning">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <span class="fs-4">🔄</span>
                        <div>
                            <strong class="d-block text-dark">Sesi Ujian Anda Telah Direset oleh Administrator</strong>
                            <span class="small text-muted">Sesi ujian Anda sebelumnya telah direset oleh panitia/administrator. Anda dapat memulai sesi ujian ulang dari awal ({{ $exam?->total_questions ?? 100 }} butir soal baru).</span>
                        </div>
                    </div>
                </div>

                @if(isset($exam) && ($exam->status === 'active' || (!isset($exam->status) && isset($exam->id))))
                    <form action="{{ route('participant.exam.start', $exam) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin memulai sesi ujian ulang sekarang? Waktu 30 detik per soal akan langsung berjalan.')">
                        @csrf
                        <div class="d-grid">
                            <button type="submit" class="btn btn-warning text-dark fw-bold py-3 fs-5 shadow-sm">
                                🔄 Mulai Sesi Ujian Ulang Sekarang &raquo;
                            </button>
                        </div>
                    </form>
                @else
                    <div class="alert alert-secondary text-center mb-0">
                        Sesi ujian CAT KPM sedang tidak aktif. Silakan hubungi panitia.
                    </div>
                @endif
            @elseif(isset($latestAttempt) && in_array($latestAttempt->status, ['completed', 'timed_out', 'expired']))
                <div class="alert alert-success d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <div>
                        <strong>Ujian Anda Telah Selesai{{ in_array($latestAttempt->status, ['timed_out', 'expired']) ? ' (Waktu Habis)' : '' }}.</strong><br>
                        Skor Akhir Anda: <span class="fs-4 fw-bold">{{ number_format($latestAttempt->score ?? 0, 0) }} / 100</span>
                    </div>
                    <a href="{{ route('participant.attempt.result', $latestAttempt) }}" class="btn btn-outline-success">
                        Lihat Rincian Hasil
                    </a>
                </div>
            @elseif(isset($exam) && ($exam->status === 'active' || (!isset($exam->status) && isset($exam->id))))
                <form action="{{ route('participant.exam.start', $exam) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin memulai ujian sekarang? Waktu 30 detik per soal akan langsung berjalan.')">
                    @csrf
                    <div class="d-grid">
                        <button type="submit" class="btn btn-kpm-primary py-3 fs-5">
                            Mulai Ujian CAT KPM Sekarang &raquo;
                        </button>
                    </div>
                </form>
            @elseif(isset($latestAttempt))
                <div class="alert alert-secondary d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <div>
                        <strong>Status Ujian:</strong> Sesi ujian telah berakhir ({{ ucfirst($latestAttempt->status) }}).
                    </div>
                    <a href="{{ route('participant.attempt.result', $latestAttempt) }}" class="btn btn-outline-secondary">
                        Lihat Rincian
                    </a>
                </div>
            @else
                <div class="alert alert-secondary text-center mb-0">
                    Belum ada sesi ujian CAT KPM yang aktif saat ini. Silakan hubungi panitia.
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
