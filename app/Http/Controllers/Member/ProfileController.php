<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Services\AuditLogger;
use App\Services\ImageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    public function edit(Request $request)
    {
        return view('member.profile', ['user' => $request->user()]);
    }

    public function update(Request $request, ImageService $images)
    {
        $user = $request->user();
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email:rfc', 'max:191', Rule::unique('users', 'email')->ignore($user->id)],
            'institution' => ['nullable', 'string', 'max:191'],
            'phone' => ['nullable', 'string', 'max:30'],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048', 'dimensions:max_width=5000,max_height=5000'],
        ]);

        if ($request->hasFile('avatar')) {
            $data['avatar_path'] = $images->store($request->file('avatar'), 'avatars', 400, $user->avatar_path);
        }
        unset($data['avatar']);

        $emailChanged = strtolower($data['email']) !== $user->email;
        $data['name'] = strip_tags($data['name']);
        $user->fill($data);
        if ($emailChanged) {
            $user->email = strtolower($data['email']);
            $user->email_verified_at = null;
        }
        $user->save();
        if ($emailChanged) {
            $user->sendEmailVerificationNotification();
        }
        AuditLogger::log('profile.updated', 'Memperbarui profil akun', $user);

        return back()->with('success', $emailChanged ? __('Profil disimpan. Verifikasi email baru Anda melalui tautan yang dikirim.') : __('Profil berhasil diperbarui.'));
    }

    public function password(Request $request)
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::defaults(), 'different:current_password'],
        ], ['current_password.current_password' => 'Password saat ini tidak sesuai.']);

        $request->user()->update(['password' => Hash::make($request->password)]);
        AuditLogger::log('auth.password_changed', 'Mengubah password', $request->user());

        return back()->with('success', __('Password berhasil diubah.'));
    }

    public function removeAvatar(Request $request, ImageService $images)
    {
        $user = $request->user();
        $images->delete($user->avatar_path);
        $user->update(['avatar_path' => null]);
        return back()->with('success', __('Foto profil dihapus.'));
    }
}
