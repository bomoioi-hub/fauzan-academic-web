<?php

namespace App\Services;

use App\Models\WebsiteSetting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

/**
 * Memuat seluruh pengaturan website dari database (di-cache) agar identitas
 * pemilik, logo, warna tema, dan tautan tidak pernah dikunci di kode sumber.
 */
class SettingService
{
    private const CACHE_KEY = 'website_settings.all';

    private ?array $items = null;

    public function all(): array
    {
        if ($this->items !== null) {
            return $this->items;
        }
        try {
            if (! Schema::hasTable('website_settings')) {
                return $this->items = [];
            }
            $this->items = Cache::rememberForever(self::CACHE_KEY, fn () => WebsiteSetting::pluck('value', 'key')->all());
        } catch (\Throwable) {
            $this->items = [];
        }
        return $this->items;
    }

    public function get(string $key, mixed $default = null): mixed
    {
        $v = $this->all()[$key] ?? null;
        return ($v === null || $v === '') ? $default : $v;
    }

    public function bool(string $key, bool $default = false): bool
    {
        $v = $this->get($key);
        return $v === null ? $default : in_array($v, ['1', 1, true, 'true', 'on'], true);
    }

    public function image(string $key): ?string
    {
        $path = $this->get($key);
        return $path ? Storage::disk('public')->url($path) : null;
    }

    public function set(string $key, mixed $value): void
    {
        WebsiteSetting::updateOrCreate(['key' => $key], ['value' => is_array($value) ? json_encode($value) : $value]);
        $this->flush();
    }

    public function flush(): void
    {
        Cache::forget(self::CACHE_KEY);
        $this->items = null;
    }

    /** Tautan akademik & media sosial yang terisi, untuk ditampilkan di footer/kontak. */
    public function socialLinks(): array
    {
        $map = [
            'link_google_scholar' => ['Google Scholar', 'bi-mortarboard'],
            'link_scopus' => ['Scopus', 'bi-journal-bookmark'],
            'link_sinta' => ['SINTA', 'bi-award'],
            'link_orcid' => ['ORCID', 'bi-person-badge'],
            'link_researchgate' => ['ResearchGate', 'bi-diagram-3'],
            'link_linkedin' => ['LinkedIn', 'bi-linkedin'],
            'link_github' => ['GitHub', 'bi-github'],
            'link_youtube' => ['YouTube', 'bi-youtube'],
            'link_instagram' => ['Instagram', 'bi-instagram'],
            'link_x' => ['X', 'bi-twitter-x'],
            'link_facebook' => ['Facebook', 'bi-facebook'],
        ];
        $out = [];
        foreach ($map as $key => [$label, $icon]) {
            if ($url = $this->get($key)) {
                $out[] = ['label' => $label, 'icon' => $icon, 'url' => $url, 'key' => $key];
            }
        }
        return $out;
    }
}
