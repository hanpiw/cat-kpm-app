@extends('layouts.participant')

@section('title', 'Pengerjaan Ujian')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <!-- Main Card Container -->
        <div class="card card-kpm shadow p-3 p-md-4" id="catContainer">
            <!-- Participant Identity Info Banner -->
            <div class="d-flex justify-content-between align-items-center bg-white border rounded-3 px-3 py-2 mb-3">
                <div class="d-flex align-items-center gap-2">
                    <span class="fs-5">👤</span>
                    <div>
                        <strong class="text-dark d-block" style="font-size: 0.95rem;">{{ Auth::user()?->name ?? 'Peserta' }}</strong>
                        <small class="text-muted">Kode: <code>{{ Auth::user()?->participant_code ?? '-' }}</code> &middot; Username: <code>{{ Auth::user()?->username }}</code></small>
                    </div>
                </div>
                <div class="text-end">
                    <span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25 px-2 py-1">
                        Attempt #{{ $attempt->attempt_number }}
                    </span>
                </div>
            </div>

            <!-- Header: Soal info, section, timer -->
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <span class="text-muted small fw-bold text-uppercase d-block" id="questionNumberText">
                        Soal <span id="currentNum">1</span> / <span id="totalNum">{{ $attempt->exam->total_questions ?? 100 }}</span>
                    </span>
                    <span class="badge bg-secondary" id="categoryBadge">Memuat materi...</span>
                </div>
                <div class="timer-box" id="timerBox">
                    <span class="timer-icon">⏱️</span>
                    <span id="timerText">00:30</span>
                </div>
            </div>

            <!-- Progress Bar -->
            <div class="progress mb-4" style="height: 8px;">
                <div class="progress-bar bg-kpm-primary" role="progressbar" id="progressBar" style="width: 2%;"></div>
            </div>

            <!-- Loading Spinner State -->
            <div id="loadingState" class="text-center py-5">
                <div class="spinner-border text-danger" role="status">
                    <span class="visually-hidden">Memuat soal...</span>
                </div>
                <p class="text-muted mt-2 small">Sinkronisasi soal dari server...</p>
            </div>

            <!-- Error Banner -->
            <div id="errorAlert" class="alert alert-danger d-none" role="alert">
                <span id="errorMessage">Terjadi gangguan koneksi.</span>
                <button type="button" class="btn btn-sm btn-outline-danger ms-2" onclick="fetchCurrentQuestion()">Coba Lagi</button>
            </div>

            <!-- Question Card Body -->
            <div id="questionBody" class="d-none">
                <h5 class="fw-bold mb-4" id="questionText" style="line-height: 1.5;"></h5>

                <!-- Options Grid -->
                <div class="d-grid gap-3 mb-4" id="optionsContainer">
                    <!-- Dynamic Options will be injected here -->
                </div>

                <!-- Footer Action Buttons -->
                <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2 pt-2 border-top">
                    <span class="text-muted small" id="statusHelpText">
                        Pilih salah satu jawaban. Waktu akan terus berjalan.
                    </span>
                    <button type="button" class="btn btn-kpm-primary px-4 py-2 w-100 w-sm-auto" id="btnNext" disabled onclick="advanceQuestion()">
                        Lanjut &raquo;
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const ATTEMPT_ID = {{ $attempt->id }};
    const CSRF_TOKEN = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    let currentQuestionData = null;
    let timerInterval = null;
    let isSubmitting = false;

    // DOM Elements
    const loadingState = document.getElementById('loadingState');
    const questionBody = document.getElementById('questionBody');
    const errorAlert = document.getElementById('errorAlert');
    const errorMessage = document.getElementById('errorMessage');
    const currentNumEl = document.getElementById('currentNum');
    const categoryBadge = document.getElementById('categoryBadge');
    const timerBox = document.getElementById('timerBox');
    const timerText = document.getElementById('timerText');
    const progressBar = document.getElementById('progressBar');
    const questionText = document.getElementById('questionText');
    const optionsContainer = document.getElementById('optionsContainer');
    const btnNext = document.getElementById('btnNext');
    const statusHelpText = document.getElementById('statusHelpText');

    document.addEventListener('DOMContentLoaded', () => {
        fetchCurrentQuestion();
    });

    async function fetchCurrentQuestion() {
        showLoading(true);
        hideError();

        try {
            const res = await fetch(`/participant/attempts/${ATTEMPT_ID}/current`, {
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            if (!res.ok) {
                throw new Error('Gagal memuat status soal dari server.');
            }

            const data = await res.json();

            if (data.status === 'reset' && data.redirect) {
                window.location.href = data.redirect;
                return;
            }

            if (data.status === 'completed' && data.redirect) {
                window.location.href = data.redirect;
                return;
            }

            renderQuestion(data);
        } catch (err) {
            showError(err.message || 'Koneksi terputus. Silakan tekan Coba Lagi.');
        } finally {
            showLoading(false);
        }
    }

    function renderQuestion(data) {
        currentQuestionData = data;
        clearInterval(timerInterval);

        // Update Headers
        currentNumEl.textContent = data.sequence_no;
        const totalNumEl = document.getElementById('totalNum');
        if (totalNumEl && data.total_questions) {
            totalNumEl.textContent = data.total_questions;
        }
        categoryBadge.textContent = data.category_name || 'Kepalangmerahan';
        progressBar.style.width = ((data.sequence_no / data.total_questions) * 100) + '%';
        questionText.textContent = data.question_text;

        // Render Options
        optionsContainer.innerHTML = '';
        data.options.forEach(opt => {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'option-btn';
            btn.id = `opt-${opt.id}`;
            btn.innerHTML = `<span class="option-label">${escapeHtml(opt.label)}.</span> ${escapeHtml(opt.text)}`;

            if (data.is_answered && data.selected_option_id === opt.id) {
                btn.classList.add('selected');
            }

            // Pilihan tetap dapat diklik dan diubah selama sisa waktu belum habis
            btn.onclick = () => selectOption(opt.id);

            optionsContainer.appendChild(btn);
        });

        // Button Next State
        btnNext.textContent = data.is_last ? 'Selesaikan Ujian' : 'Lanjut »';
        btnNext.disabled = !data.is_answered;

        if (data.is_answered) {
            statusHelpText.innerHTML = '<span class="text-success fw-semibold">✓ Jawaban tersimpan.</span> Anda masih dapat mengubah pilihan selama sisa waktu belum habis, atau klik <strong>' + (data.is_last ? 'Selesaikan Ujian' : 'Lanjut »') + '</strong>.';
        } else {
            statusHelpText.textContent = 'Pilih salah satu jawaban. Anda dapat mengubah pilihan selama sisa waktu belum habis.';
        }

        // Start Server Deadline Timer
        startDeadlineTimer(data.deadline_at, data.server_time);
        questionBody.classList.remove('d-none');
    }

    function startDeadlineTimer(deadlineIsoString, serverTimeIsoString) {
        if (!deadlineIsoString) return;

        const deadlineTime = new Date(deadlineIsoString).getTime();
        const serverOffsetMs = serverTimeIsoString ? (new Date(serverTimeIsoString).getTime() - Date.now()) : 0;

        const updateClock = () => {
            const currentServerTime = Date.now() + serverOffsetMs;
            const diffMs = Math.max(0, deadlineTime - currentServerTime);
            const remainingSeconds = Math.ceil(diffMs / 1000);

            // Format mm:ss
            const mins = Math.floor(remainingSeconds / 60);
            const secs = remainingSeconds % 60;
            timerText.textContent = `${String(mins).padStart(2, '0')}:${String(secs).padStart(2, '0')}`;

            // Visual Alert
            if (remainingSeconds <= 10) {
                timerBox.className = 'timer-box timer-danger';
            } else if (remainingSeconds <= 15) {
                timerBox.className = 'timer-box timer-warning';
            } else {
                timerBox.className = 'timer-box';
            }

            if (remainingSeconds <= 0) {
                clearInterval(timerInterval);
                handleTimeout();
            }
        };

        updateClock();
        timerInterval = setInterval(updateClock, 500);
    }

    async function selectOption(optionId) {
        if (isSubmitting) return;

        // Jika opsi yang sama sudah terpilih, tidak perlu kirim request berulang
        if (currentQuestionData && currentQuestionData.selected_option_id === optionId) return;

        isSubmitting = true;
        btnNext.disabled = true; // Kunci tombol agar tidak advance sebelum jawaban tersimpan

        // Visual feedback langsung: beri tanda selected pada tombol yang diklik
        const allBtns = optionsContainer.querySelectorAll('.option-btn');
        allBtns.forEach(btn => btn.classList.remove('selected'));
        const selectedBtn = document.getElementById(`opt-${optionId}`);
        if (selectedBtn) selectedBtn.classList.add('selected');

        statusHelpText.innerHTML = '<span class="spinner-border spinner-border-sm text-secondary me-1" role="status"></span> Menyimpan pilihan jawaban...';

        try {
            const res = await fetch(`/participant/attempts/${ATTEMPT_ID}/answer`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': CSRF_TOKEN,
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({
                    attempt_question_id: currentQuestionData.question_id,
                    selected_option_id: optionId
                })
            });

            const data = await res.json();

            if (data.status === 'reset' && data.redirect) {
                window.location.href = data.redirect;
                return;
            }

            if (data.success) {
                currentQuestionData.is_answered = true;
                currentQuestionData.selected_option_id = optionId;
                btnNext.disabled = false;
                statusHelpText.innerHTML = '<span class="text-success fw-semibold">✓ Jawaban tersimpan.</span> Anda masih dapat mengubah pilihan selama sisa waktu belum habis, atau klik <strong>' + (currentQuestionData.is_last ? 'Selesaikan Ujian' : 'Lanjut »') + '</strong>.';
            } else {
                if (data.timeout) {
                    handleTimeout();
                } else {
                    showError(data.message || 'Gagal menyimpan pilihan jawaban.');
                    btnNext.disabled = !currentQuestionData.is_answered;
                }
            }
        } catch (err) {
            showError('Koneksi terganggu saat menyimpan jawaban. Memverifikasi dengan server...');
            setTimeout(fetchCurrentQuestion, 1500);
        } finally {
            isSubmitting = false;
        }
    }

    async function advanceQuestion() {
        // Jika sedang menyimpan jawaban ke server, tunggu proses submit selesai agar tidak hilang
        if (isSubmitting) {
            statusHelpText.innerHTML = '<span class="spinner-border spinner-border-sm text-secondary me-1" role="status"></span> Menyelesaikan penyimpanan jawaban...';
            await new Promise(resolve => {
                const checkInterval = setInterval(() => {
                    if (!isSubmitting) {
                        clearInterval(checkInterval);
                        resolve();
                    }
                }, 50);
            });
        }

        clearInterval(timerInterval);
        btnNext.disabled = true;

        // Kunci tombol opsi saat berpindah soal
        const allBtns = optionsContainer.querySelectorAll('.option-btn');
        allBtns.forEach(btn => btn.disabled = true);

        showLoading(true);

        try {
            const res = await fetch(`/participant/attempts/${ATTEMPT_ID}/advance`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': CSRF_TOKEN,
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            const data = await res.json();

            if (data.status === 'reset' && data.redirect) {
                window.location.href = data.redirect;
                return;
            }

            if (data.status === 'completed' && data.redirect) {
                window.location.href = data.redirect;
                return;
            }

            renderQuestion(data);
        } catch (err) {
            showError('Gagal memuat soal berikutnya. Memulihkan...');
            setTimeout(fetchCurrentQuestion, 1500);
        } finally {
            showLoading(false);
        }
    }

    function handleTimeout() {
        const allBtns = optionsContainer.querySelectorAll('.option-btn');
        allBtns.forEach(btn => btn.disabled = true);
        btnNext.disabled = true;

        statusHelpText.innerHTML = '<span class="text-danger fw-semibold">⏱️ Waktu soal ini telah habis.</span> Beralih ke soal berikutnya...';
        advanceQuestion();
    }

    function showLoading(show) {
        if (show) {
            loadingState.classList.remove('d-none');
            questionBody.classList.add('d-none');
        } else {
            loadingState.classList.add('d-none');
        }
    }

    function showError(msg) {
        errorMessage.textContent = msg;
        errorAlert.classList.remove('d-none');
    }

    function hideError() {
        errorAlert.classList.add('d-none');
    }

    function escapeHtml(str) {
        if (!str) return '';
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }
</script>
@endpush
