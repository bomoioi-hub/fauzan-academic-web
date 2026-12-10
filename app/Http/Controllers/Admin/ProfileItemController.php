<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicActivity;
use App\Models\EducationHistory;
use App\Models\Experience;
use App\Models\Profile;
use App\Models\Skill;
use App\Services\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** CRUD generik untuk bagian profil: pendidikan, pengalaman, keahlian, aktivitas akademik. */
class ProfileItemController extends Controller
{
    private function config(string $section): array
    {
        $year = ['nullable', 'integer', 'min:1950', 'max:' . (date('Y') + 10)];
        return match ($section) {
            'education' => [EducationHistory::class, 'education', 'Riwayat pendidikan', [
                'degree' => ['required', 'string', 'max:50'], 'major' => ['required', 'string', 'max:191'],
                'institution' => ['required', 'string', 'max:191'], 'location' => ['nullable', 'string', 'max:191'],
                'start_year' => $year, 'end_year' => $year, 'thesis_title' => ['nullable', 'string', 'max:500'],
                'sort_order' => ['nullable', 'integer', 'min:0'],
            ]],
            'experience' => [Experience::class, 'experience', 'Pengalaman', [
                'title' => ['required', 'string', 'max:191'], 'organization' => ['required', 'string', 'max:191'],
                'type' => ['required', Rule::in(array_keys(Experience::TYPES))], 'start_year' => $year, 'end_year' => $year,
                'is_current' => ['nullable', 'boolean'], 'description' => ['nullable', 'string', 'max:3000'],
                'sort_order' => ['nullable', 'integer', 'min:0'],
            ]],
            'skill' => [Skill::class, 'skills', 'Keahlian', [
                'name' => ['required', 'string', 'max:191'], 'category' => ['required', Rule::in(array_keys(Skill::CATEGORIES))],
                'level' => ['required', 'integer', 'min:0', 'max:100'], 'icon' => ['nullable', 'string', 'max:50', 'regex:/^bi-[a-z0-9-]+$/'],
                'sort_order' => ['nullable', 'integer', 'min:0'],
            ]],
            'activity' => [AcademicActivity::class, 'activities', 'Aktivitas akademik', [
                'title' => ['required', 'string', 'max:191'], 'role' => ['nullable', 'string', 'max:191'],
                'organizer' => ['nullable', 'string', 'max:191'], 'activity_date' => ['nullable', 'date'],
                'description' => ['nullable', 'string', 'max:3000'], 'url' => ['nullable', 'url:http,https', 'max:500'],
            ]],
            default => abort(404),
        };
    }

    public function store(Request $request, string $section)
    {
        [$model, $tab, $label, $rules] = $this->config($section);
        $data = $request->validate($rules);
        if ($section === 'experience') {
            $data['is_current'] = $request->boolean('is_current');
        }
        $data['profile_id'] = Profile::firstOrCreate([], ['full_name' => $request->user()->name])->id;
        $item = $model::create($data);
        AuditLogger::log('profile.item_created', "Menambah {$label}", $item);
        return redirect()->route('admin.profile.edit', ['tab' => $tab])->with('success', "{$label} ditambahkan.");
    }

    public function update(Request $request, string $section, int $id)
    {
        [$model, $tab, $label, $rules] = $this->config($section);
        $item = $model::findOrFail($id);
        $data = $request->validate($rules);
        if ($section === 'experience') {
            $data['is_current'] = $request->boolean('is_current');
        }
        $item->update($data);
        AuditLogger::log('profile.item_updated', "Memperbarui {$label}", $item);
        return redirect()->route('admin.profile.edit', ['tab' => $tab])->with('success', "{$label} diperbarui.");
    }

    public function destroy(string $section, int $id)
    {
        [$model, $tab, $label] = $this->config($section);
        $item = $model::findOrFail($id);
        $item->delete();
        AuditLogger::log('profile.item_deleted', "Menghapus {$label}", $item);
        return redirect()->route('admin.profile.edit', ['tab' => $tab])->with('success', "{$label} dihapus.");
    }
}
