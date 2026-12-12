<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    public function create()
    {
        return view('auth.login');
    }

    public function store(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        // Proteksi brute force: kunci 15 menit setelah 5 kegagalan untuk email+IP yang sama.
        $key = 'login-fail:' . strtolower($credentials['email']) . '|' . $request->ip();
        if (RateLimiter::tooManyAttempts($key, 5)) {
            $minutes = ceil(RateLimiter::availableIn($key) / 60);
            throw ValidationException::withMessages(['email' => __('Terlalu banyak percobaan login. Coba lagi dalam :n menit.', ['n' => $minutes])]);
        }

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            RateLimiter::hit($key, 15 * 60);
            AuditLogger::log('auth.failed', 'Login gagal untuk ' . $credentials['email'], properties: ['email' => $credentials['email']]);
            throw ValidationException::withMessages(['email' => __('Email atau password tidak sesuai.')]);
        }

        /** @var User $user */
        $user = Auth::user();
        if (! $user->isActive()) {
            Auth::logout();
            throw ValidationException::withMessages(['email' => __('Akun Anda dinonaktifkan. Hubungi administrator.')]);
        }

        RateLimiter::clear($key);
        $request->session()->regenerate();
        $user->forceFill(['last_login_at' => now(), 'last_login_ip' => $request->ip()])->saveQuietly();
        AuditLogger::log('auth.login', 'Login berhasil', $user);

        $fallback = $user->isSuperAdmin() ? route('admin.dashboard') : route('member.dashboard');
        return redirect()->intended($fallback);
    }

    public function destroy(Request $request)
    {
        AuditLogger::log('auth.logout', 'Logout');
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home');
    }
}
