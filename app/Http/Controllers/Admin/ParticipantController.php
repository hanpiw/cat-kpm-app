<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ParticipantController extends Controller
{
    public function index(Request $request)
    {
        $query = User::where('role', 'participant')
            ->withCount('attempts');

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('username', 'like', "%{$search}%")
                  ->orWhere('participant_code', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $status = $request->input('status') === 'active';
            $query->where('is_active', $status);
        }

        $participants = $query->orderBy('name')->paginate(15)->withQueryString();

        return view('admin.participants.index', compact('participants'));
    }

    public function create()
    {
        return view('admin.participants.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'username' => ['required', 'string', 'max:60', 'alpha_dash', 'unique:users,username'],
            'participant_code' => ['nullable', 'string', 'max:40', 'unique:users,participant_code'],
            'password' => ['required', 'string', 'min:6'],
            'is_active' => ['boolean'],
        ], [
            'username.alpha_dash' => 'Username hanya boleh berisi huruf, angka, tanda strip, dan garis bawah.',
            'username.unique' => 'Username sudah digunakan peserta lain.',
            'participant_code.unique' => 'Kode peserta sudah terdaftar.',
        ]);

        $validated['role'] = 'participant';
        $validated['password'] = Hash::make($validated['password']);
        $validated['is_active'] = $request->boolean('is_active', true);

        User::create($validated);

        return redirect()->route('admin.participants.index')->with('success', 'Akun peserta berhasil dibuat.');
    }

    public function edit(User $participant)
    {
        if ($participant->role !== 'participant') {
            abort(404);
        }

        return view('admin.participants.edit', compact('participant'));
    }

    public function update(Request $request, User $participant)
    {
        if ($participant->role !== 'participant') {
            abort(404);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'username' => ['required', 'string', 'max:60', 'alpha_dash', Rule::unique('users')->ignore($participant->id)],
            'participant_code' => ['nullable', 'string', 'max:40', Rule::unique('users')->ignore($participant->id)],
            'password' => ['nullable', 'string', 'min:6'],
            'is_active' => ['boolean'],
        ]);

        $updateData = [
            'name' => $validated['name'],
            'username' => $validated['username'],
            'participant_code' => $validated['participant_code'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ];

        if (!empty($validated['password'])) {
            $updateData['password'] = Hash::make($validated['password']);
        }

        $participant->update($updateData);

        return redirect()->route('admin.participants.index')->with('success', 'Data peserta berhasil diperbarui.');
    }

    public function toggleStatus(User $participant)
    {
        if ($participant->role !== 'participant') {
            abort(404);
        }

        $participant->update([
            'is_active' => !$participant->is_active,
        ]);

        $statusText = $participant->is_active ? 'diaktifkan' : 'dinonaktifkan';
        return back()->with('success', "Akun peserta {$participant->name} berhasil {$statusText}.");
    }

    public function destroy(User $participant)
    {
        if ($participant->role !== 'participant') {
            abort(404);
        }

        if ($participant->attempts()->exists()) {
            return back()->with('error', 'Peserta tidak dapat dihapus karena sudah memiliki rekaman ujian. Silakan nonaktifkan akun.');
        }

        $participant->delete();
        return redirect()->route('admin.participants.index')->with('success', 'Akun peserta berhasil dihapus.');
    }
}
