<?php

namespace Database\Seeders;

use App\Models\WebsiteSetting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /** [key => [value, type, group, label]] */
    public const DEFAULTS = [
        // Identitas
        'site_name' => ['Dr. Fauzan Nur Ahmadi', 'text', 'identity', 'Nama website'],
        'site_tagline' => ['Artificial Intelligence · Legal Informatics · Academic Writing', 'text', 'identity', 'Tagline'],
        'site_description' => ['Situs resmi Dr. Fauzan Nur Ahmadi, S.Kom., M.Cs. — dosen dan peneliti Kecerdasan Buatan di Universitas Sumatera Utara. Profil akademik, publikasi, perpustakaan e-book, dan blog.', 'textarea', 'identity', 'Deskripsi singkat website'],
        'site_logo' => ['', 'image', 'identity', 'Logo'],
        'site_favicon' => ['', 'image', 'identity', 'Favicon'],
        'logo_text' => ['FNA', 'text', 'identity', 'Teks logo (bila tanpa gambar)'],
        'footer_text' => ['Hak cipta konten dilindungi. Kode sumber website berlisensi MIT.', 'text', 'identity', 'Teks footer'],
        // Tema
        'theme_primary' => ['#14213d', 'color', 'theme', 'Warna utama (navy)'],
        'theme_accent' => ['#b8902f', 'color', 'theme', 'Warna aksen (gold)'],
        // Kontak
        'contact_email' => ['fauzan@example.ac.id', 'email', 'contact', 'Email publik'],
        'contact_phone' => ['', 'text', 'contact', 'Telepon/WhatsApp'],
        'contact_address' => ['Fakultas Ilmu Komputer dan Teknologi Informasi, Universitas Sumatera Utara, Medan', 'textarea', 'contact', 'Alamat'],
        'contact_notify_admin' => ['0', 'boolean', 'contact', 'Kirim email notifikasi saat ada pesan baru'],
        // Tautan akademik & sosial
        'link_google_scholar' => ['', 'url', 'social', 'Google Scholar'],
        'link_scopus' => ['https://www.scopus.com/authid/detail.uri?authorId=57223183867', 'url', 'social', 'Scopus'],
        'link_sinta' => ['', 'url', 'social', 'SINTA'],
        'link_orcid' => ['', 'url', 'social', 'ORCID'],
        'link_researchgate' => ['', 'url', 'social', 'ResearchGate'],
        'link_linkedin' => ['', 'url', 'social', 'LinkedIn'],
        'link_github' => ['https://github.com/bomoioi-hub', 'url', 'social', 'GitHub'],
        'link_youtube' => ['', 'url', 'social', 'YouTube'],
        'link_instagram' => ['', 'url', 'social', 'Instagram'],
        'link_x' => ['', 'url', 'social', 'X (Twitter)'],
        'link_facebook' => ['', 'url', 'social', 'Facebook'],
        // SEO
        'seo_default_title' => ['Dr. Fauzan Nur Ahmadi — Dosen & Peneliti Kecerdasan Buatan', 'text', 'seo', 'Judul SEO bawaan'],
        'seo_keywords' => ['kecerdasan buatan, large language model, legal informatics, USU, e-book, publikasi', 'text', 'seo', 'Kata kunci'],
        'seo_og_image' => ['', 'image', 'seo', 'Gambar Open Graph bawaan'],
        'google_site_verification' => ['', 'text', 'seo', 'Kode verifikasi Google Search Console'],
        // Keanggotaan & keamanan
        'registration_open' => ['1', 'boolean', 'security', 'Registrasi anggota dibuka'],
        'require_email_verification' => ['1', 'boolean', 'security', 'Wajib verifikasi email sebelum membaca'],
        'privacy_policy' => ["Website ini menyimpan nama, email, dan riwayat baca Anda semata-mata untuk menyediakan layanan perpustakaan digital (melanjutkan bacaan, daftar favorit, dan riwayat unduhan). Data tidak dijual atau dibagikan kepada pihak ketiga. Anda dapat meminta penghapusan akun kapan saja melalui formulir kontak.\n\nBerkas e-book disediakan untuk penggunaan pribadi dan pendidikan. Dilarang menyebarluaskan ulang tanpa izin penulis.", 'textarea', 'security', 'Kebijakan privasi'],
        // Beranda
        'home_show_books' => ['1', 'boolean', 'home', 'Tampilkan buku unggulan'],
        'home_show_publications' => ['1', 'boolean', 'home', 'Tampilkan publikasi'],
        'home_show_media' => ['1', 'boolean', 'home', 'Tampilkan artikel opini di media'],
        'home_show_blog' => ['1', 'boolean', 'home', 'Tampilkan artikel terbaru'],
        'home_hero_badge' => ['Universitas Sumatera Utara', 'text', 'home', 'Label kecil di atas nama'],
    ];

    public function run(): void
    {
        $i = 0;
        foreach (self::DEFAULTS as $key => [$value, $type, $group, $label]) {
            $existing = WebsiteSetting::where('key', $key)->first();
            if ($existing) {
                $existing->update(['type' => $type, 'group' => $group, 'label' => $label, 'sort_order' => $i++]);
            } else {
                WebsiteSetting::create(compact('key', 'value', 'type', 'group', 'label') + ['sort_order' => $i++]);
            }
        }
        app(\App\Services\SettingService::class)->flush();
    }
}
