<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use App\Models\User;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        if (Auth::check()) {
            return Auth::user()->role === 'admin'
                ? redirect()->route('admin.dashboard')
                : redirect()->route('participant.dashboard');
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'login_id' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'login_id.required' => 'Username atau Kode Peserta wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $throttleKey = Str::lower($request->input('login_id')) . '|' . $request->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            return back()->with('error', "Terlalu banyak percobaan login gagal. Silakan coba lagi dalam {$seconds} detik.")
                         ->withInput($request->only('login_id'));
        }

        $loginId = trim($request->input('login_id'));

        // Cek user via username atau participant_code
        $user = User::where('username', $loginId)
            ->orWhere('participant_code', $loginId)
            ->first();

        if (!$user || !Auth::validate(['username' => $user->username, 'password' => $request->password])) {
            RateLimiter::hit($throttleKey, 60);
            return back()->with('error', 'Kredensial yang dimasukkan tidak cocok dengan catatan kami.')
                         ->withInput($request->only('login_id'));
        }

        if (!$user->is_active) {
            return back()->with('error', 'Akun Anda dinonaktifkan oleh administrator.')
                         ->withInput($request->only('login_id'));
        }

        RateLimiter::clear($throttleKey);

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        // Single Session Enforcement: Jika peserta login di perangkat baru, batalkan sesi aktif di perangkat lain
        if ($user->role === 'participant' && config('session.driver') === 'database') {
            try {
                \Illuminate\Support\Facades\DB::table('sessions')
                    ->where('user_id', $user->id)
                    ->where('id', '!=', $request->session()->getId())
                    ->delete();
            } catch (\Throwable $e) {
                // Abaikan jika tabel sessions tidak dapat diakses
            }
        }

        $user->update([
            'last_login_at' => now(),
        ]);

        if ($user->role === 'admin') {
            return redirect()->intended(route('admin.dashboard'))->with('success', 'Selamat datang kembali, Administrator.');
        }

        // Pastikan peserta tidak terlempar ke URL intended admin jika sebelumnya mencoba akses admin
        $intended = session('url.intended');
        if ($intended && str_contains($intended, '/admin')) {
            session()->forget('url.intended');
        }

        return redirect()->intended(route('participant.dashboard'))->with('success', 'Selamat datang di CAT KPM.');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda telah berhasil keluar.');
    }
}
