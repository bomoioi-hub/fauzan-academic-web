<?php

namespace App\Services;

use App\Models\Book;
use App\Models\User;

/**
 * Satu-satunya tempat aturan hak akses e-book diputuskan, dipakai oleh
 * controller, view, dan pengujian agar aturannya konsisten.
 */
class BookAccessService
{
    /** Alasan penolakan; null berarti boleh membaca. */
    public function denyReadReason(?User $user, Book $book): ?string
    {
        if (! $user) {
            return 'login';
        }
        if (! $user->isActive()) {
            return 'blocked';
        }
        if (! $user->hasVerifiedEmail() && app(SettingService::class)->bool('require_email_verification', true)) {
            return 'unverified';
        }
        if ($user->isSuperAdmin()) {
            return $book->hasFile() ? null : 'no_file';
        }
        if ($book->status !== 'published') {
            return 'unpublished';
        }
        if ($book->availability !== 'available') {
            return 'unavailable';
        }
        if (! $book->hasFile()) {
            return 'no_file';
        }
        if ($book->access_mode === 'restricted' && ! $book->allowedUsers()->whereKey($user->id)->exists()) {
            return 'restricted';
        }
        return null;
    }

    public function canRead(?User $user, Book $book): bool
    {
        return $this->denyReadReason($user, $book) === null;
    }

    public function canDownload(?User $user, Book $book): bool
    {
        if (! $this->canRead($user, $book)) {
            return false;
        }
        if ($user->isSuperAdmin()) {
            return true;
        }
        return $book->access_mode === 'read_download'
            || ($book->access_mode === 'restricted' && $book->restricted_allow_download);
    }

    public static function reasonMessage(?string $reason): string
    {
        return match ($reason) {
            'login' => __('Silakan masuk atau daftar sebagai anggota untuk membaca buku ini.'),
            'blocked' => __('Akun Anda sedang dinonaktifkan. Hubungi administrator.'),
            'unverified' => __('Verifikasi email Anda terlebih dahulu untuk membaca buku.'),
            'unpublished', 'unavailable' => __('Buku ini belum tersedia untuk dibaca.'),
            'no_file' => __('Berkas buku belum diunggah.'),
            'restricted' => __('Buku ini hanya tersedia untuk anggota tertentu. Hubungi administrator untuk meminta akses.'),
            default => __('Akses ditolak.'),
        };
    }
}
