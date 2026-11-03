@extends('layouts.participant')

@section('title', 'Dashboard Peserta')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card card-kpm shadow-sm p-4 mb-4">
            <div class="d-flex align-items-center gap-3 mb-3">
                <div class="bg-danger bg-opacity-10 rounded-circle p-3 text-danger fs-3">
                    ⛑️
                </div>
                <div>
                    <h4 class="fw-bold mb-0">Ujian CAT KPM — PMR Wira</h4>
                    <span class="text-muted small">Palang Merah Remaja Tingkat Wira</span>
                </div>
            </div>

            <hr>

            <h5 class="fw-bold mb-3">Petunjuk & Ketentuan Ujian:</h5>
            <ul class="list-group list-group-flush mb-4">
                <li class="list-group-item px-0">
                    <strong>Jumlah Soal:</strong> 50 Soal Pilihan Ganda (20 Kepalangmerahan, 15 HPI, 15 Server Access).
                </li>
                <li class="list-group-item px-0">
                    <strong>Batas Waktu per Soal:</strong> Maksimal 30 detik untuk setiap soal.
                </li>
                <li class="list-group-item px-0">
                    <strong>Durasi Maksimal Ujian:</strong> 25 menit.
                </li>
                <li class="list-group-item px-0">
                    <strong>Navigasi Satu Arah:</strong> Pengerjaan hanya maju ke depan. Anda <em>tidak dapat kembali</em> ke soal sebelumnya.
                </li>
                <li class="list-group-item px-0">
                    <strong>Penguncian Jawaban:</strong> Jawaban yang telah Anda klik langsung tersimpan dan terkunci di server.
                </li>
                <li class="list-group-item px-0">
                    <strong>Waktu Habis (Timeout):</strong> Jika waktu 30 detik habis sebelum Anda memilih, soal otomatis terlewat dengan nilai 0.
                </li>
            </ul>

            <div class="alert alert-warning mb-4">
                <strong>Perhatian:</strong> Pastikan koneksi internet Anda stabil sebelum memulai. Jika halaman tidak sengaja termuat ulang (refresh), ujian akan melanjutkan sisa waktu dari server.
            </div>

            @if(isset($activeAttempt) && $activeAttempt->status === 'in_progress')
                <div class="d-grid">
                    <a href="{{ route('participant.attempt.show', $activeAttempt) }}" class="btn btn-kpm-primary py-3 fs-5">
                        Lanjutkan Ujian Yang Sedang Berlangsung &raquo;
                    </a>
                </div>
            @elseif(isset($latestAttempt) && $latestAttempt->status === 'completed')
                <div class="alert alert-success d-flex justify-content-between align-items-center">
                    <div>
                        <strong>Ujian Anda Telah Selesai.</strong><br>
                        Skor Akhir Anda: <span class="fs-4 fw-bold">{{ $latestAttempt->score }} / 100</span>
                    </div>
                    <a href="{{ route('participant.attempt.result', $latestAttempt) }}" class="btn btn-outline-success">
                        Lihat Rincian Hasil
                    </a>
                </div>
            @elseif(isset($exam) && $exam->status === 'active')
                <form action="{{ route('participant.exam.start', $exam) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin memulai ujian sekarang? Waktu 30 detik per soal akan langsung berjalan.')">
                    @csrf
                    <div class="d-grid">
                        <button type="submit" class="btn btn-kpm-primary py-3 fs-5">
                            Mulai Ujian CAT KPM Sekarang &raquo;
                        </button>
                    </div>
                </form>
            @else
                <div class="alert alert-secondary text-center mb-0">
                    Belum ada sesi ujian CAT KPM yang aktif saat ini. Silakan hubungi panitia.
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
