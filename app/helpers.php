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
    /** Format tanggal sesuai bahasa aktif, mis. 11 Desember 2026 atau 11 December 2026. */
    function tgl($date, string $format = 'j F Y'): string
    {
        if (! $date) {
            return '-';
        }
        return \Illuminate\Support\Carbon::parse($date)->locale(app()->getLocale())->translatedFormat($format);
    }
}

if (! function_exists('is_en')) {
    /** Apakah situs sedang ditampilkan dalam bahasa Inggris. */
    function is_en(): bool
    {
        return app()->getLocale() === 'en';
    }
}

if (! function_exists('english_defaults')) {
    /**
     * Teks bahasa Inggris bawaan untuk konten yang tersimpan di database.
     * Nilai ini dipakai sampai pemilik mengisi versinya sendiri di
     * Admin > Pengaturan Website > Versi bahasa Inggris.
     */
    function english_defaults(): array
    {
        return [
            'profile_position_en' => ['Lecturer and Researcher', 'text', 'Jabatan (di atas nama di beranda)'],
            'profile_headline_en' => ['Building trustworthy artificial intelligence for law and public governance', 'text', 'Headline profil'],
            'profile_short_bio_en' => ['Lecturer and researcher at Universitas Sumatera Utara specialising in Artificial Intelligence. My research focuses on large language models for legal informatics, algorithmic bias, and AI governance, while I also write textbooks, monographs, popular books, and fiction.', 'textarea', 'Bio singkat'],
            'profile_biography_en' => ['', 'textarea', 'Biografi lengkap (HTML diperbolehkan; kosongkan untuk memakai versi Indonesia)'],
            'profile_research_interests_en' => ['', 'textarea', 'Bidang penelitian, satu per baris (kosongkan untuk memakai versi Indonesia)'],
            'site_description_en' => ['Official website of Dr. Fauzan Nur Ahmadi, S.Kom., M.Cs., lecturer and Artificial Intelligence researcher at Universitas Sumatera Utara. Academic profile, publications, e-book library, and blog.', 'textarea', 'Deskripsi singkat website (SEO)'],
            'footer_text_en' => ['Content is protected by copyright. The website source code is MIT licensed.', 'text', 'Teks footer'],
            'privacy_policy_en' => ["This website stores your name, email address, and reading history solely to provide the digital library service (resuming where you left off, favourites, and download history). Your data is never sold or shared with third parties. You may request deletion of your account at any time through the contact form.\n\nE-book files are provided for personal and educational use only. Redistribution without the author's permission is prohibited.", 'textarea', 'Kebijakan privasi'],
        ];
    }
}

if (! function_exists('setting_l')) {
    /** Pengaturan sesuai bahasa aktif: versi _en bila situs dalam bahasa Inggris dan isinya tersedia. */
    function setting_l(string $key, mixed $default = null): mixed
    {
        if (is_en()) {
            $v = setting($key . '_en');
            if ($v === null || $v === '') {
                $v = english_defaults()[$key . '_en'][0] ?? null;
            }
            if ($v !== null && $v !== '') {
                return $v;
            }
        }

        return setting($key, $default);
    }
}

if (! function_exists('profile_l')) {
    /** Kolom profil pemilik sesuai bahasa aktif, dengan versi Indonesia sebagai cadangan. */
    function profile_l($profile, string $field): mixed
    {
        if (is_en()) {
            $key = 'profile_' . $field . '_en';
            $v = setting($key);
            if ($v === null || $v === '') {
                $v = english_defaults()[$key][0] ?? null;
            }
            if ($v !== null && $v !== '') {
                return $v;
            }
        }

        return $profile?->{$field};
    }
}

if (! function_exists('lang_url')) {
    /** URL halaman saat ini dalam bahasa lain (dipakai pemilih bahasa dan hreflang). */
    function lang_url(string $locale): string
    {
        return request()->fullUrlWithQuery(['lang' => $locale]);
    }
}
