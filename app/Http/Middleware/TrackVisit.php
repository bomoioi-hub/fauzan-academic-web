<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Statistik kunjungan ringan tanpa cookie pelacak pihak ketiga:
 * menghitung hit harian per kelompok halaman dan pengunjung unik per sesi.
 */
class TrackVisit
{
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        if ($request->isMethod('GET') && ! $request->ajax() && $response->getStatusCode() === 200
            && ! preg_match('/bot|crawl|spider|slurp/i', (string) $request->userAgent())) {
            try {
                $first = $request->path() === '/' ? 'home' : explode('/', $request->path())[0];
                $group = in_array($first, ['home', 'books', 'blog', 'about', 'publications', 'contact'], true) ? $first : 'other';
                $sessionKey = 'visited_' . now()->toDateString();
                $unique = $request->hasSession() && ! $request->session()->has($sessionKey) ? 1 : 0;
                if ($unique) {
                    $request->session()->put($sessionKey, true);
                }
                DB::statement(
                    'INSERT INTO page_visits (visit_date, path_group, hits, unique_visitors) VALUES (?, ?, 1, ?)
                     ON DUPLICATE KEY UPDATE hits = hits + 1, unique_visitors = unique_visitors + VALUES(unique_visitors)',
                    [now()->toDateString(), $group, $unique]
                );
            } catch (\Throwable) {
                // statistik bukan fitur kritis
            }
        }
        return $response;
    }
}
