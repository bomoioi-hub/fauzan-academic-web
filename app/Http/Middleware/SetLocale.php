<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Cookie;
use Symfony\Component\HttpFoundation\Response;

/**
 * Menentukan bahasa tampilan situs publik (Indonesia atau Inggris).
 *
 * Urutan: parameter ?lang= pada URL, lalu pilihan yang tersimpan di sesi,
 * lalu cookie (bertahan satu tahun), dan terakhir bahasa default Indonesia.
 * Panel admin selalu berbahasa Indonesia.
 */
class SetLocale
{
    public const SUPPORTED = ['id', 'en'];

    public const DEFAULT = 'id';

    public function handle(Request $request, Closure $next): Response
    {
        $locale = self::DEFAULT;

        if (! $request->is('admin', 'admin/*')) {
            $query = $request->query('lang');
            if (is_string($query) && in_array($query, self::SUPPORTED, true)) {
                $locale = $query;
                if ($request->hasSession()) {
                    $request->session()->put('locale', $locale);
                }
                Cookie::queue('locale', $locale, 60 * 24 * 365);
            } else {
                $stored = $request->hasSession() ? $request->session()->get('locale') : null;
                $stored ??= $request->cookie('locale');
                if (is_string($stored) && in_array($stored, self::SUPPORTED, true)) {
                    $locale = $stored;
                }
            }
        }

        App::setLocale($locale);
        Carbon::setLocale($locale);

        return $next($request);
    }
}
