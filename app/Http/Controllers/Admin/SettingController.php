<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WebsiteSetting;
use App\Services\AuditLogger;
use App\Services\ImageService;
use App\Services\SettingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class SettingController extends Controller
{
    public const GROUPS = [
        'identity' => ['Identitas Website', 'bi-globe2'],
        'theme' => ['Warna Tema', 'bi-palette'],
        'contact' => ['Kontak', 'bi-envelope'],
        'social' => ['Tautan Akademik & Sosial', 'bi-link-45deg'],
        'seo' => ['SEO', 'bi-search'],
        'home' => ['Beranda', 'bi-house'],
        'security' => ['Keanggotaan & Privasi', 'bi-shield-lock'],
        'english' => ['Versi bahasa Inggris', 'bi-translate'],
    ];

    public function edit(Request $request)
    {
        $tab = array_key_exists($request->query('tab'), self::GROUPS) ? $request->query('tab') : 'identity';
        if ($tab === 'english') {
            $this->ensureEnglishSettings();
        }
        return view('admin.settings', [
            'groups' => self::GROUPS,
            'tab' => $tab,
            'items' => WebsiteSetting::where('group', $tab)->orderBy('sort_order')->get(),
        ]);
    }

    public function update(Request $request, SettingService $settings, ImageService $images)
    {
        $tab = $request->input('_tab', 'identity');
        if ($tab === 'english') {
            $this->ensureEnglishSettings();
        }
        $items = WebsiteSetting::where('group', $tab)->get()->keyBy('key');

        $rules = [];
        foreach ($items as $key => $item) {
            $rules[$key] = match ($item->type) {
                'image' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,svg,ico', 'max:' . (int) env('IMAGE_MAX_UPLOAD_MB', 4) * 1024],
                'color' => ['nullable', 'regex:/^#[0-9a-fA-F]{6}$/'],
                'url' => ['nullable', 'url:http,https', 'max:500'],
                'email' => ['nullable', 'email', 'max:191'],
                'boolean' => ['nullable', 'boolean'],
                'textarea' => ['nullable', 'string', 'max:10000'],
                default => ['nullable', 'string', 'max:500'],
            };
        }
        $data = $request->validate($rules);

        $changed = [];
        foreach ($items as $key => $item) {
            if ($item->type === 'image') {
                if ($request->hasFile($key)) {
                    $maxW = $key === 'site_favicon' ? 256 : 1200;
                    $item->value = $images->store($request->file($key), 'settings', $maxW, $item->value);
                    $changed[] = $key;
                }
            } elseif ($item->type === 'boolean') {
                $new = $request->boolean($key) ? '1' : '0';
                if ($item->value !== $new) {
                    $changed[] = $key;
                }
                $item->value = $new;
            } else {
                $new = $data[$key] ?? null;
                if ($item->value !== $new) {
                    $changed[] = $key;
                }
                $item->value = $new;
            }
            $item->save();
        }
        $settings->flush();
        Cache::forget('sitemap.xml');
        AuditLogger::log('settings.updated', 'Memperbarui pengaturan: ' . (self::GROUPS[$tab][0] ?? $tab), properties: ['keys' => $changed]);

        return redirect()->route('admin.settings.edit', ['tab' => $tab])->with('success', 'Pengaturan berhasil disimpan.');
    }

    public function removeImage(string $key, SettingService $settings, ImageService $images)
    {
        $item = WebsiteSetting::where('key', $key)->where('type', 'image')->firstOrFail();
        $images->delete($item->value);
        $item->update(['value' => null]);
        $settings->flush();
        AuditLogger::log('settings.updated', 'Menghapus gambar pengaturan: ' . $key);
        return back()->with('success', 'Gambar dihapus.');
    }

    /**
     * Membuat baris pengaturan versi bahasa Inggris bila belum ada (tanpa migrasi),
     * diisi teks bawaan dari english_defaults(). Baris yang sudah ada tidak diubah.
     */
    private function ensureEnglishSettings(): void
    {
        $created = false;
        $order = 0;
        foreach (english_defaults() as $key => [$value, $type, $label]) {
            $row = WebsiteSetting::firstOrCreate(['key' => $key], [
                'value' => $value,
                'type' => $type,
                'group' => 'english',
                'label' => $label,
                'sort_order' => ++$order,
            ]);
            $created = $created || $row->wasRecentlyCreated;
        }
        if ($created) {
            app(SettingService::class)->flush();
        }
    }
}
