<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Profile;
use App\Services\AuditLogger;
use App\Services\ImageService;
use App\Support\HtmlSanitizer;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function edit(Request $request)
    {
        $profile = Profile::firstOrCreate([], ['full_name' => $request->user()->name]);
        return view('admin.profile.edit', [
            'profile' => $profile->load(['educations', 'experiences', 'skills', 'activities']),
            'tab' => $request->query('tab', 'bio'),
        ]);
    }

    public function update(Request $request, ImageService $images)
    {
        $profile = Profile::firstOrCreate([], ['full_name' => $request->user()->name]);
        $data = $request->validate([
            'full_name' => ['required', 'string', 'max:191'],
            'front_title' => ['nullable', 'string', 'max:50'],
            'back_title' => ['nullable', 'string', 'max:100'],
            'position' => ['nullable', 'string', 'max:191'],
            'institution' => ['nullable', 'string', 'max:191'],
            'department' => ['nullable', 'string', 'max:191'],
            'headline' => ['nullable', 'string', 'max:191'],
            'short_bio' => ['nullable', 'string', 'max:2000'],
            'biography' => ['nullable', 'string', 'max:100000'],
            'research_interests' => ['nullable', 'string', 'max:3000'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:' . (int) env('IMAGE_MAX_UPLOAD_MB', 4) * 1024],
            'cv' => ['nullable', 'file', 'mimes:pdf', 'mimetypes:application/pdf', 'max:10240'],
            'remove_photo' => ['nullable', 'boolean'],
            'remove_cv' => ['nullable', 'boolean'],
        ]);

        if ($request->hasFile('photo')) {
            $data['photo_path'] = $images->store($request->file('photo'), 'profile', 1000, $profile->photo_path);
        } elseif ($request->boolean('remove_photo')) {
            $images->delete($profile->photo_path);
            $data['photo_path'] = null;
        }
        if ($request->hasFile('cv')) {
            $images->delete($profile->cv_path);
            $data['cv_path'] = $request->file('cv')->storeAs('profile', 'cv-' . now()->format('YmdHis') . '.pdf', 'public');
        } elseif ($request->boolean('remove_cv')) {
            $images->delete($profile->cv_path);
            $data['cv_path'] = null;
        }
        $data['biography'] = HtmlSanitizer::clean($data['biography'] ?? '');
        unset($data['photo'], $data['cv'], $data['remove_photo'], $data['remove_cv']);

        $profile->update($data);
        app(\App\Services\SettingService::class)->flush();
        AuditLogger::log('profile.owner_updated', 'Memperbarui profil pemilik website', $profile);

        return redirect()->route('admin.profile.edit', ['tab' => 'bio'])->with('success', 'Profil berhasil disimpan.');
    }
}
