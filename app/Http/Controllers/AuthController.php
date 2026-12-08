<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return $this->redirectByRole(Auth::user());
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'username.required' => 'Username atau NIM wajib diisi.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $user = User::where('username', $credentials['username'])->first();

        // 1. Cek keberadaan user & status akun
        if (! $user) {
            return back()
                ->withInput($request->only('username'))
                ->withErrors(['username' => 'Username atau kata sandi salah.']);
        }

        if ($user->status !== 'ACTIVE') {
            return back()
                ->withInput($request->only('username'))
                ->withErrors(['username' => 'Akun Anda berstatus nonaktif. Silakan hubungi Administrator.']);
        }

        // 2. Cek apakah akun sedang dalam masa kunci (lockout 15 menit)
        if ($user->locked_until && now()->lt($user->locked_until)) {
            $remainingMinutes = (int) ceil(now()->diffInSeconds($user->locked_until) / 60);

            return back()
                ->withInput($request->only('username'))
                ->withErrors([
                    'username' => "Terlalu banyak percobaan login gagal. Akun terkunci sementara, coba lagi dalam {$remainingMinutes} menit.",
                ]);
        }

        // 3. Verifikasi password terhadap kolom password_hash
        if (! Hash::check($credentials['password'], $user->password_hash)) {
            $attempts = $user->failed_attempts + 1;

            if ($attempts >= 5) {
                $user->update([
                    'failed_attempts' => 0,
                    'locked_until' => now()->addMinutes(15),
                ]);

                return back()
                    ->withInput($request->only('username'))
                    ->withErrors([
                        'username' => 'Anda telah gagal login 5 kali. Akun dikunci selama 15 menit demi keamanan.',
                    ]);
            }

            $user->update([
                'failed_attempts' => $attempts,
            ]);

            $sisa = 5 - $attempts;

            return back()
                ->withInput($request->only('username'))
                ->withErrors([
                    'username' => "Username atau kata sandi salah. Sisa percobaan sebelum akun terkunci: {$sisa} kali.",
                ]);
        }

        // 4. Login berhasil: reset counter gagal & buat sesi baru
        $user->update([
            'failed_attempts' => 0,
            'locked_until' => null,
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return $this->redirectByRole($user);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('status', 'Anda telah berhasil keluar dari sistem.');
    }

    private function redirectByRole(User $user)
    {
        return match ($user->role) {
            'ADMIN' => redirect()->route('admin.dashboard'),
            'PETUGAS' => redirect()->route('petugas.dashboard'),
            default => redirect()->route('mahasiswa.dashboard'),
        };
    }
}