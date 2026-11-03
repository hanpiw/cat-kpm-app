@extends('layouts.admin')

@section('title', 'Kelola Peserta')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-0">Daftar Akun Peserta</h3>
        <p class="text-muted small mb-0">Kelola akun peserta yang dapat mengikuti ujian CAT KPM</p>
    </div>
    <a href="{{ route('admin.participants.create') }}" class="btn btn-kpm-primary">
        + Tambah Peserta
    </a>
</div>

<div class="card card-kpm shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.participants.index') }}" class="row g-2">
            <div class="col-md-6">
                <input type="text" name="search" class="form-control" placeholder="Cari nama, username, atau kode peserta..." value="{{ request('search') }}">
            </div>
            <div class="col-md-4">
                <select name="status" class="form-select">
                    <option value="">Semua Status</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Aktif</option>
                    <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Nonaktif</option>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-dark w-100">Filter</button>
                @if(request()->hasAny(['search', 'status']))
                    <a href="{{ route('admin.participants.index') }}" class="btn btn-outline-secondary">Reset</a>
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
                    <th scope="col">Nama Peserta</th>
                    <th scope="col">Username</th>
                    <th scope="col">Kode Peserta</th>
                    <th scope="col">Status Akun</th>
                    <th scope="col">Total Attempt</th>
                    <th scope="col">Login Terakhir</th>
                    <th scope="col" class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($participants as $p)
                <tr>
                    <td class="fw-semibold">{{ $p->name }}</td>
                    <td><code>{{ $p->username }}</code></td>
                    <td>
                        @if($p->participant_code)
                            <span class="badge bg-secondary">{{ $p->participant_code }}</span>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td>
                        @if($p->is_active)
                            <span class="badge bg-success">Aktif</span>
                        @else
                            <span class="badge bg-danger">Nonaktif</span>
                        @endif
                    </td>
                    <td>{{ $p->attempts_count }} ujian</td>
                    <td class="text-muted small">
                        {{ $p->last_login_at ? $p->last_login_at->format('d M Y H:i') : 'Belum pernah' }}
                    </td>
                    <td class="text-end">
                        <div class="btn-group btn-group-sm">
                            <form action="{{ route('admin.participants.toggle', $p) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-outline-secondary btn-sm" title="{{ $p->is_active ? 'Nonaktifkan Akun' : 'Aktifkan Akun' }}">
                                    {{ $p->is_active ? 'Matikan' : 'Aktifkan' }}
                                </button>
                            </form>
                            <a href="{{ route('admin.participants.edit', $p) }}" class="btn btn-outline-primary btn-sm">Edit</a>
                            @if($p->attempts_count === 0)
                                <form action="{{ route('admin.participants.destroy', $p) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus akun ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-4 text-muted">
                        Tidak ada data peserta yang ditemukan.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($participants->hasPages())
    <div class="card-footer bg-white py-3">
        {{ $participants->links() }}
    </div>
    @endif
</div>
@endsection
