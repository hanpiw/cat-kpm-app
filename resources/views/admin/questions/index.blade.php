@extends('layouts.admin')

@section('title', 'Bank Soal')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-0">Bank Soal CAT KPM</h3>
        <p class="text-muted small mb-0">Kelola bank soal pilihan ganda, opsi A–D, dan kunci jawaban resmi</p>
    </div>
    <a href="{{ route('admin.questions.create') }}" class="btn btn-kpm-primary">
        + Tambah Soal
    </a>
</div>

<!-- Filter Box -->
<div class="card card-kpm shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.questions.index') }}" class="row g-2">
            <div class="col-md-4">
                <input type="text" name="search" class="form-control" placeholder="Cari teks pertanyaan..." value="{{ request('search') }}">
            </div>
            <div class="col-md-2">
                <select name="category_id" class="form-select">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="status" class="form-select">
                    <option value="">Semua Status</option>
                    <option value="published" {{ request('status') === 'published' ? 'selected' : '' }}>Published</option>
                    <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draft</option>
                    <option value="archived" {{ request('status') === 'archived' ? 'selected' : '' }}>Archived</option>
                </select>
            </div>
            <div class="col-md-2">
                <select name="sort" class="form-select">
                    <option value="asc" {{ request('sort') !== 'desc' ? 'selected' : '' }}>Urut No (Terkecil)</option>
                    <option value="desc" {{ request('sort') === 'desc' ? 'selected' : '' }}>Urut No (Terbesar)</option>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-dark w-100">Filter</button>
                @if(request()->hasAny(['search', 'category_id', 'status', 'sort']))
                    <a href="{{ route('admin.questions.index') }}" class="btn btn-outline-secondary">Reset</a>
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
                    <th scope="col" style="width: 75px;">No / ID</th>
                    <th scope="col">Kategori & Status</th>
                    <th scope="col" style="width: 45%;">Pertanyaan & Pilihan Jawaban</th>
                    <th scope="col">Kunci Jawaban</th>
                    <th scope="col" class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($questions as $q)
                <tr>
                    <td class="text-muted small fw-semibold">#{{ $q->id }}</td>
                    <td>
                        <span class="badge bg-secondary d-block mb-1">{{ $q->category->name ?? '-' }}</span>
                        @if($q->status === 'published')
                            <span class="badge bg-success">Published</span>
                        @elseif($q->status === 'draft')
                            <span class="badge bg-warning text-dark">Draft</span>
                        @else
                            <span class="badge bg-dark">Archived</span>
                        @endif
                    </td>
                    <td>
                        <strong class="d-block mb-2">{{ $q->question_text }}</strong>
                        <div class="row row-cols-1 row-cols-md-2 g-1 small">
                            @foreach($q->options as $opt)
                                @php
                                    $isKey = ($q->answerKey && $q->answerKey->correct_option_id === $opt->id);
                                @endphp
                                <div class="col {{ $isKey ? 'text-success fw-bold' : 'text-muted' }}">
                                    <span>{{ $opt->option_label }}.</span> {{ $opt->option_text }}
                                    @if($isKey) <span title="Kunci Jawaban">✓</span> @endif
                                </div>
                            @endforeach
                        </div>
                    </td>
                    <td>
                        @if($q->answerKey && $q->answerKey->correctOption)
                            <span class="badge bg-success fs-6">
                                {{ $q->answerKey->correctOption->option_label }}. {{ \Illuminate\Support\Str::limit($q->answerKey->correctOption->option_text, 25) }}
                            </span>
                        @else
                            <span class="badge bg-danger">Belum diset</span>
                        @endif
                    </td>
                    <td class="text-end">
                        <div class="btn-group btn-group-sm">
                            <a href="{{ route('admin.questions.edit', $q) }}" class="btn btn-outline-primary">Edit</a>
                            <form action="{{ route('admin.questions.destroy', $q) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus soal ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-4 text-muted">
                        Tidak ada soal yang ditemukan.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($questions->hasPages())
    <div class="card-footer bg-white py-3">
        {{ $questions->links() }}
    </div>
    @endif
</div>
@endsection
