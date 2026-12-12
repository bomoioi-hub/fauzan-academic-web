<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\AuditLogger;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password as PasswordRule;

class PasswordResetController extends Controller
{
    public function request()
    {
        return view('auth.forgot-password');
    }

    public function email(Request $request)
    {
        $request->validate(['email' => ['required', 'email']]);
        Password::sendResetLink($request->only('email'));
        // Pesan selalu sama agar tidak membocorkan email mana yang terdaftar.
        return back()->with('success', __('Jika email tersebut terdaftar, tautan reset password telah dikirim. Periksa kotak masuk Anda.'));
    }

    public function reset(Request $request, string $token)
    {
        return view('auth.reset-password', ['token' => $token, 'email' => $request->query('email')]);
    }

    public function update(Request $request)
    {
        $request->validate([
            'token' => ['required'],
            'email' => ['required', 'email'],
            'password' => ['required', 'confirmed', PasswordRule::defaults()],
        ]);

        $status = Password::reset($request->only('email', 'password', 'password_confirmation', 'token'), function ($user, $password) {
            $user->forceFill(['password' => $password, 'remember_token' => Str::random(60)])->save();
            event(new PasswordReset($user));
            AuditLogger::log('auth.password_reset', 'Password direset melalui email', $user, userId: $user->id);
        });

        return $status === Password::PASSWORD_RESET
            ? redirect()->route('login')->with('success', __('Password berhasil diatur ulang. Silakan masuk.'))
            : back()->withErrors(['email' => __('Tautan reset tidak valid atau sudah kedaluwarsa.')]);
    }
}
