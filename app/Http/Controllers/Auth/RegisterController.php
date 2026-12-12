<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;

class RegisterController extends Controller
{
    public function create()
    {
        abort_unless(app('App\Services\SettingService')->bool('registration_open', true), 404);
        return view('auth.register');
    }

    public function store(Request $request)
    {
        abort_unless(app('App\Services\SettingService')->bool('registration_open', true), 404);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'string', 'email:rfc', 'max:191', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::defaults()],
            'privacy' => ['accepted'],
            'website' => ['nullable', 'size:0'], // honeypot anti-bot
        ], [
            'privacy.accepted' => 'Anda harus menyetujui kebijakan privasi.',
        ]);

        // Registrasi publik SELALU menghasilkan peran member.
        $user = User::create([
            'role_id' => Role::idFor(Role::MEMBER),
            'name' => strip_tags($data['name']),
            'email' => strtolower($data['email']),
            'password' => $data['password'],
            'status' => 'active',
            'privacy_accepted_at' => now(),
            'email_verified_at' => setting('require_email_verification', '1') ? null : now(),
        ]);

        event(new Registered($user));
        AuditLogger::log('member.registered', 'Anggota baru mendaftar: ' . $user->email, $user, userId: $user->id);

        Auth::login($user);
        $request->session()->regenerate();

        return $user->hasVerifiedEmail()
            ? redirect()->route('member.dashboard')->with('success', __('Selamat datang! Akun Anda berhasil dibuat.'))
            : redirect()->route('verification.notice');
    }
}
