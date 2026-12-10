<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Services\AuditLogger;
use App\Services\SettingService;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;

class SecurityController extends Controller
{
    public function index()
    {
        $checks = [
            ['APP_DEBUG dimatikan', ! config('app.debug'), 'Set APP_DEBUG=false di .env pada server produksi.'],
            ['APP_ENV production', app()->environment('production'), 'Set APP_ENV=production di server produksi.'],
            ['HTTPS aktif', request()->isSecure(), 'Gunakan sertifikat SSL dan FORCE_HTTPS=true.'],
            ['Password akun ini bukan contoh dari dokumentasi', ! \Illuminate\Support\Facades\Hash::check('GantiDenganPasswordKuat#2026', auth()->user()->password), 'Ganti password melalui menu Profil Akun.'],
            ['Folder berkas e-book tidak publik', ! is_dir(public_path('books')) && ! is_link(public_path('storage/private')), 'PDF harus berada di storage/app/private.'],
            ['Ekstensi zip tersedia (backup berkas)', class_exists(\ZipArchive::class), 'Aktifkan extension=zip di php.ini.'],
            ['Ekstensi GD tersedia (optimasi gambar)', function_exists('imagecreatefromstring'), 'Aktifkan extension=gd di php.ini.'],
            ['Batas unggah PHP ≥ 20 MB', $this->bytes(ini_get('upload_max_filesize')) >= 20 * 1024 * 1024, 'Naikkan upload_max_filesize & post_max_size di php.ini (saat ini ' . ini_get('upload_max_filesize') . ').'],
        ];

        return view('admin.security', [
            'checks' => $checks,
            'failedLogins' => AuditLog::where('action', 'auth.failed')->where('created_at', '>=', now()->subDay())->count(),
            'recentFailed' => AuditLog::where('action', 'auth.failed')->latest('created_at')->take(10)->get(),
            'sessions' => DB::table('sessions')->whereNotNull('user_id')->count(),
            'php' => PHP_VERSION,
            'laravel' => app()->version(),
        ]);
    }

    private function bytes(string $v): int
    {
        $n = (int) $v;
        return match (strtolower(substr(trim($v), -1))) { 'g' => $n * 1073741824, 'm' => $n * 1048576, 'k' => $n * 1024, default => $n };
    }

    public function clearCache(SettingService $settings)
    {
        Artisan::call('optimize:clear');
        $settings->flush();
        AuditLogger::log('system.cache_cleared', 'Membersihkan cache aplikasi');
        return back()->with('success', 'Cache aplikasi dibersihkan.');
    }
}
