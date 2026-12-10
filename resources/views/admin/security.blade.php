@extends('layouts.admin')
@section('title', 'Status Keamanan')
@section('breadcrumb', 'Keamanan / Status')
@section('content')
<h1 class="adm-title mb-1">Status Keamanan</h1>
<p class="text-muted small mb-4">Pemeriksaan konfigurasi server dan ringkasan aktivitas login. PHP {{ $php }} · Laravel {{ $laravel }}</p>
<div class="row g-4">
    <div class="col-lg-7">
        <div class="adm-card">
            <h2>Daftar Periksa</h2>
            @foreach($checks as [$label, $ok, $hint])
                <div class="d-flex gap-3 py-2 border-bottom">
                    <i class="bi {{ $ok ? 'bi-check-circle-fill text-success' : 'bi-exclamation-triangle-fill text-warning' }} fs-5"></i>
                    <div><div class="fw-medium">{{ $label }}</div>@unless($ok)<div class="small text-muted">{{ $hint }}</div>@endunless</div>
                </div>
            @endforeach
            <p class="small text-muted mt-3 mb-0">Perlindungan aktif: CSRF token di setiap formulir, escaping output Blade dan sanitasi HTML editor (XSS), query terparameter Eloquent (SQL injection), hashing password bcrypt, pembatasan percobaan login (5× per 15 menit), rate limiting registrasi/kontak/reader, validasi MIME unggahan, header keamanan HTTP, dan sesi yang diregenerasi saat login.</p>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="adm-card mb-4">
            <div class="row text-center">
                <div class="col-6"><div class="kpi border-0 p-0"><div class="num">{{ $failedLogins }}</div><div class="lbl">Login gagal (24 jam)</div></div></div>
                <div class="col-6"><div class="kpi border-0 p-0"><div class="num">{{ $sessions }}</div><div class="lbl">Sesi login aktif</div></div></div>
            </div>
        </div>
        <div class="adm-card mb-4">
            <h2>Login Gagal Terakhir</h2>
            @forelse($recentFailed as $f)
                <div class="small py-1 d-flex justify-content-between"><span>{{ $f->properties['email'] ?? '-' }}</span><span class="text-muted">{{ $f->ip_address }} · {{ $f->created_at->diffForHumans() }}</span></div>
            @empty <div class="small text-muted">Tidak ada.</div> @endforelse
        </div>
        <div class="adm-card">
            <h2>Pemeliharaan</h2>
            <form method="POST" action="{{ route('admin.security.clear-cache') }}">@csrf<button class="btn btn-outline-brand btn-sm"><i class="bi bi-arrow-clockwise me-1"></i>Bersihkan Cache Aplikasi</button></form>
            <p class="small text-muted mt-2 mb-0">Gunakan bila perubahan pengaturan belum tampil.</p>
        </div>
    </div>
</div>
@endsection
