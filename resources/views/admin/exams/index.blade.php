@extends('layouts.admin')

@section('title', 'Konfigurasi Ujian')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-0">Konfigurasi Ujian CAT KPM</h3>
        <p class="text-muted small mb-0">Pengaturan durasi, batas waktu per soal, status aktif, dan komposisi butir soal ujian</p>
    </div>
</div>

<!-- Composition Check Card -->
<div class="card card-kpm shadow-sm mb-4 border-{{ $compositionStatus['valid'] ? 'success' : 'danger' }}">
    <div class="card-body">
        <div class="d-flex align-items-center gap-2 mb-2">
            <span class="fs-4">{{ $compositionStatus['valid'] ? '✅' : '⚠️' }}</span>
            <h5 class="fw-bold mb-0">Validasi Komposisi Soal ({{ $compositionStatus['kepalangmerahan']['required'] }} / {{ $compositionStatus['hpi']['required'] }} / {{ $compositionStatus['safer_access']['required'] ?? 30 }})</h5>
        </div>
        <p class="text-muted small mb-3">{{ $compositionStatus['message'] }}</p>

        <div class="row g-2 text-center">
            <div class="col-md-3">
                <div class="p-2 border rounded bg-light">
                    <span class="d-block small text-muted">Kepalangmerahan</span>
                    <strong class="{{ $compositionStatus['kepalangmerahan']['ok'] ? 'text-success' : 'text-danger' }}">
                        {{ $compositionStatus['kepalangmerahan']['available'] }} / {{ $compositionStatus['kepalangmerahan']['required'] }} Soal
                    </strong>
                </div>
            </div>
            <div class="col-md-3">
                <div class="p-2 border rounded bg-light">
                    <span class="d-block small text-muted">HPI</span>
                    <strong class="{{ $compositionStatus['hpi']['ok'] ? 'text-success' : 'text-danger' }}">
                        {{ $compositionStatus['hpi']['available'] }} / {{ $compositionStatus['hpi']['required'] }} Soal
                    </strong>
                </div>
            </div>
            <div class="col-md-3">
                <div class="p-2 border rounded bg-light">
                    <span class="d-block small text-muted">Safer Access</span>
                    <strong class="{{ ($compositionStatus['safer_access']['ok'] ?? $compositionStatus['server_access']['ok'] ?? false) ? 'text-success' : 'text-danger' }}">
                        {{ ($compositionStatus['safer_access']['available'] ?? $compositionStatus['server_access']['available'] ?? 0) }} / {{ ($compositionStatus['safer_access']['required'] ?? $compositionStatus['server_access']['required'] ?? 30) }} Soal
                    </strong>
                </div>
            </div>
            <div class="col-md-3">
                <div class="p-2 border rounded bg-light">
                    <span class="d-block small text-muted">Total Bank Soal</span>
                    <strong class="{{ $compositionStatus['total']['ok'] ? 'text-success' : 'text-danger' }}">
                        {{ $compositionStatus['total']['available'] }} / {{ $compositionStatus['total']['required'] }} Soal
                    </strong>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card card-kpm shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Nama Ujian</th>
                    <th>Kode Ujian</th>
                    <th>Total Soal</th>
                    <th>Waktu / Soal</th>
                    <th>Total Durasi</th>
                    <th>Status</th>
                    <th>Attempt Peserta</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($exams as $exam)
                <tr>
                    <td class="fw-bold">{{ $exam->title }}</td>
                    <td><code>{{ $exam->code }}</code></td>
                    <td>{{ $exam->total_questions }} butir</td>
                    <td>{{ $exam->seconds_per_question }} detik</td>
                    <td>{{ $exam->duration_minutes }} menit</td>
                    <td>
                        @if($exam->status === 'active')
                            <span class="badge bg-success fs-6">Aktif</span>
                        @elseif($exam->status === 'closed')
                            <span class="badge bg-secondary fs-6">Ditutup</span>
                        @else
                            <span class="badge bg-warning text-dark fs-6">{{ ucfirst($exam->status) }}</span>
                        @endif
                    </td>
                    <td>{{ $exam->attempts_count }} sesi</td>
                    <td class="text-end">
                        <div class="btn-group btn-group-sm">
                            <form action="{{ route('admin.exams.toggle', $exam) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn {{ $exam->status === 'active' ? 'btn-outline-danger' : 'btn-outline-success' }}">
                                    {{ $exam->status === 'active' ? 'Tutup Ujian' : 'Buka Ujian' }}
                                </button>
                            </form>
                            <a href="{{ route('admin.exams.edit', $exam) }}" class="btn btn-outline-primary">Edit</a>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
