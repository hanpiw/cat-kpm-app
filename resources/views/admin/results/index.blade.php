@extends('layouts.admin')

@section('title', 'Rekap Hasil Ujian')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-0">Rekap Hasil Ujian CAT KPM</h3>
        <p class="text-muted small mb-0">Daftar perolehan nilai peserta ujian (skor otomatis 2 poin per jawaban benar)</p>
    </div>
    <a href="{{ route('admin.results.export') }}" class="btn btn-success">
        📥 Unduh CSV
    </a>
</div>

<!-- Search & Filter Card -->
<div class="card card-kpm shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.results.index') }}" class="row g-2">
            <div class="col-md-6">
                <input type="text" name="search" class="form-control" placeholder="Cari nama, username, atau kode peserta..." value="{{ request('search') }}">
            </div>
            <div class="col-md-4">
                <select name="status" class="form-select">
                    <option value="">Semua Status Sesi</option>
                    <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Selesai</option>
                    <option value="in_progress" {{ request('status') === 'in_progress' ? 'selected' : '' }}>Sedang Berlangsung</option>
                    <option value="reset" {{ request('status') === 'reset' ? 'selected' : '' }}>Di-reset</option>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-dark w-100">Filter</button>
                @if(request()->hasAny(['search', 'status']))
                    <a href="{{ route('admin.results.index') }}" class="btn btn-outline-secondary">Reset</a>
                @endif
            </div>
        </form>
    </div>
</div>

<div class="card card-kpm shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Peserta</th>
                    <th>Kode</th>
                    <th>Attempt</th>
                    <th>Status</th>
                    <th>Benar</th>
                    <th>Salah</th>
                    <th>Kosong</th>
                    <th>Skor Akhir</th>
                    <th>Waktu Mulai / Selesai</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($attempts as $att)
                <tr>
                    <td>
                        <strong class="d-block">{{ $att->participant->name ?? '-' }}</strong>
                        <small class="text-muted"><code>{{ $att->participant->username ?? '' }}</code></small>
                    </td>
                    <td>
                        <span class="badge bg-secondary">{{ $att->participant->participant_code ?? '-' }}</span>
                    </td>
                    <td class="text-center">#{{ $att->attempt_number }}</td>
                    <td>
                        @if($att->status === 'completed')
                            <span class="badge bg-success">Selesai</span>
                        @elseif($att->status === 'in_progress')
                            <span class="badge bg-primary">Sedang Ujian</span>
                        @elseif($att->status === 'timed_out' || $att->status === 'expired')
                            <span class="badge bg-warning text-dark">Waktu Habis</span>
                        @elseif($att->status === 'reset')
                            <span class="badge bg-secondary">Di-reset</span>
                        @else
                            <span class="badge bg-secondary">{{ ucfirst($att->status) }}</span>
                        @endif
                    </td>
                    <td class="text-success fw-bold">{{ $att->total_correct }}</td>
                    <td class="text-danger fw-bold">{{ $att->total_wrong }}</td>
                    <td class="text-muted">{{ $att->total_unanswered }}</td>
                    <td>
                        <span class="fs-5 fw-bold text-kpm-primary">{{ $att->score }}</span>
                        <small class="text-muted">/100</small>
                    </td>
                    <td class="text-muted small">
                        Mulai: {{ $att->started_at ? $att->started_at->format('H:i:s d/m') : '-' }}<br>
                        Selesai: {{ $att->finished_at ? $att->finished_at->format('H:i:s d/m') : '-' }}
                    </td>
                    <td class="text-end">
                        <div class="btn-group btn-group-sm">
                            <a href="{{ route('admin.results.show', $att) }}" class="btn btn-outline-primary btn-sm">Rincian</a>
                            @if($att->status !== 'reset')
                                <button type="button" class="btn btn-outline-danger btn-sm" data-bs-toggle="modal" data-bs-target="#resetModal-{{ $att->id }}">
                                    Reset
                                </button>
                            @endif
                        </div>

                        <!-- Modal Reset Attempt -->
                        @if($att->status !== 'reset')
                        <div class="modal fade" id="resetModal-{{ $att->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content text-start">
                                    <form action="{{ route('admin.results.reset', $att) }}" method="POST">
                                        @csrf
                                        <div class="modal-header">
                                            <h5 class="modal-title fw-bold text-danger">Konfirmasi Reset Attempt</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <p>Apakah Anda yakin ingin mereset attempt #{{ $att->attempt_number }} untuk peserta <strong>{{ $att->participant->name }}</strong>?</p>
                                            <p class="text-muted small">Catatan: Sesi lama akan ditandai sebagai <code>reset</code> dan peserta diberikan hak membuat attempt baru. Riwayat lama tetap tercatat dalam database.</p>
                                            <div class="mb-3">
                                                <label class="form-label fw-semibold">Alasan Reset <span class="text-danger">*</span></label>
                                                <input type="text" name="reason" class="form-control" placeholder="Contoh: Gangguan jaringan / perangkat mati" required>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn btn-danger">Reset Sesi Peserta</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="10" class="text-center py-4 text-muted">
                        Belum ada riwayat hasil ujian yang tercatat.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($attempts->hasPages())
    <div class="card-footer bg-white py-3">
        {{ $attempts->links() }}
    </div>
    @endif
</div>
@endsection
