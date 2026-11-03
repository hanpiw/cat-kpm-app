@extends('layouts.admin')

@section('title', 'Tambah Soal Baru')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="fw-bold mb-0">Tambah Soal Pilihan Ganda</h4>
            <a href="{{ route('admin.questions.index') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
        </div>

        <div class="card card-kpm shadow-sm p-4">
            <form action="{{ route('admin.questions.store') }}" method="POST">
                @csrf

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="category_id" class="form-label fw-semibold">Kategori Materi <span class="text-danger">*</span></label>
                        <select name="category_id" id="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                            <option value="">Pilih Kategori</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="status" class="form-label fw-semibold">Status Publikasi <span class="text-danger">*</span></label>
                        <select name="status" id="status" class="form-select @error('status') is-invalid @enderror" required>
                            <option value="published" {{ old('status', 'published') === 'published' ? 'selected' : '' }}>Published (Dapat diujikan)</option>
                            <option value="draft" {{ old('status') === 'draft' ? 'selected' : '' }}>Draft (Konsep)</option>
                            <option value="archived" {{ old('status') === 'archived' ? 'selected' : '' }}>Archived (Arsip)</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-4">
                    <label for="question_text" class="form-label fw-semibold">Teks Pertanyaan <span class="text-danger">*</span></label>
                    <textarea name="question_text" id="question_text" rows="4" class="form-control @error('question_text') is-invalid @enderror" placeholder="Tuliskan butir soal pilihan ganda..." required>{{ old('question_text') }}</textarea>
                    @error('question_text')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <h6 class="fw-bold mb-3 border-bottom pb-2">Pilihan Jawaban & Kunci Resmi</h6>
                <p class="text-muted small">Pilih tombol radio di sebelah kiri untuk menandai opsi yang menjadi kunci jawaban benar.</p>

                @php $labels = ['A', 'B', 'C', 'D']; @endphp
                @foreach($labels as $i => $lbl)
                <div class="mb-3">
                    <div class="input-group">
                        <div class="input-group-text">
                            <input class="form-check-input mt-0" type="radio" name="correct_index" value="{{ $i }}" {{ old('correct_index') == $i ? 'checked' : ($i === 0 ? 'checked' : '') }} id="key_{{ $lbl }}" required>
                            <label for="key_{{ $lbl }}" class="ms-2 mb-0 fw-bold">{{ $lbl }}</label>
                        </div>
                        <input type="text" name="options[{{ $i }}]" class="form-control @error('options.' . $i) is-invalid @enderror" placeholder="Teks pilihan jawaban {{ $lbl }}" value="{{ old('options.' . $i) }}" required>
                    </div>
                    @error('options.' . $i)
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>
                @endforeach

                <div class="mb-4 mt-3">
                    <label for="explanation" class="form-label fw-semibold">Pembahasan / Catatan Panitia (Opsional)</label>
                    <textarea name="explanation" id="explanation" rows="2" class="form-control" placeholder="Penjelasan atau referensi materi PDF...">{{ old('explanation') }}</textarea>
                    <small class="text-muted">Catatan ini hanya dapat dibaca oleh administrator, tidak ditampilkan kepada peserta.</small>
                </div>

                <button type="submit" class="btn btn-kpm-primary w-100 py-2">Simpan Butir Soal</button>
            </form>
        </div>
    </div>
</div>
@endsection
