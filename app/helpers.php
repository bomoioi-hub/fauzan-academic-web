<?php

use App\Services\SettingService;

if (! function_exists('setting')) {
    /** Ambil nilai pengaturan website dari database (lihat SettingService). */
    function setting(string $key, mixed $default = null): mixed
    {
        return app(SettingService::class)->get($key, $default);
    }
}

if (! function_exists('tgl')) {
    /** Format tanggal Indonesia, mis. 11 Desember 2026. */
    function tgl($date, string $format = 'j F Y'): string
    {
        if (! $date) {
            return '-';
        }
        return \Illuminate\Support\Carbon::parse($date)->locale('id')->translatedFormat($format);
    }
}
