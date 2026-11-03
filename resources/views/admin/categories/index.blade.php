@extends('layouts.admin')

@section('title', 'Kategori Materi')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-0">Kategori Materi Ujian</h3>
        <p class="text-muted small mb-0">Kelola 3 kategori materi ujian: Kepalangmerahan, HPI, Server Access</p>
    </div>
    <a href="{{ route('admin.categories.create') }}" class="btn btn-kpm-primary">
        + Tambah Kategori
    </a>
</div>

<div class="card card-kpm shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th scope="col" style="width: 70px;">Urutan</th>
                    <th scope="col">Nama Kategori</th>
                    <th scope="col">Slug Identifier</th>
                    <th scope="col">Deskripsi</th>
                    <th scope="col">Jumlah Soal</th>
                    <th scope="col" class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($categories as $cat)
                <tr>
                    <td class="fw-bold text-center">{{ $cat->sort_order }}</td>
                    <td class="fw-semibold">{{ $cat->name }}</td>
                    <td><code>{{ $cat->slug }}</code></td>
                    <td class="text-muted small">{{ $cat->description ?? '-' }}</td>
                    <td>
                        <span class="badge bg-secondary fs-6">{{ $cat->questions_count }} soal</span>
                    </td>
                    <td class="text-end">
                        <a href="{{ route('admin.categories.edit', $cat) }}" class="btn btn-outline-primary btn-sm">Edit</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-4 text-muted">Belum ada kategori materi.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
