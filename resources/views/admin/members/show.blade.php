@extends('layouts.admin')
@section('title', $member->name)
@section('breadcrumb', 'Pengguna / Anggota / Detail')
@section('content')
<a href="{{ route('admin.members.index') }}" class="small text-muted"><i class="bi bi-arrow-left"></i> Daftar anggota</a>
<div class="row g-4 mt-1">
    <div class="col-lg-4">
        <div class="adm-card text-center">
            @include('partials.avatar', ['u' => $member, 'class' => 'avatar-lg mx-auto'])
            <h1 class="h4 mt-3 mb-0">{{ $member->name }}</h1>
            <p class="text-muted small">{{ $member->email }}</p>
            <div class="d-flex justify-content-center gap-2 mb-3">
                <span class="st {{ $member->status === 'active' ? 'st-green' : 'st-red' }}">{{ $member->status === 'active' ? 'Aktif' : 'Diblokir' }}</span>
                <span class="st st-gray">{{ $member->role->name ?? '-' }}</span>
                <span class="st {{ $member->email_verified_at ? 'st-blue' : 'st-amber' }}">{{ $member->email_verified_at ? 'Email terverifikasi' : 'Belum verifikasi' }}</span>
            </div>
            <table class="meta-table text-start small">
                <tr><th>Institusi</th><td>{{ $member->institution ?: '-' }}</td></tr>
                <tr><th>Telepon</th><td>{{ $member->phone ?: '-' }}</td></tr>
                <tr><th>Terdaftar</th><td>{{ tgl($member->created_at, 'j F Y H:i') }}</td></tr>
                <tr><th>Login terakhir</th><td>{{ $member->last_login_at ? tgl($member->last_login_at, 'j F Y H:i') : '-' }}</td></tr>
                <tr><th>IP terakhir</th><td>{{ $member->last_login_ip ?: '-' }}</td></tr>
                <tr><th>Setuju privasi</th><td>{{ $member->privacy_accepted_at ? tgl($member->privacy_accepted_at, 'j M Y') : '-' }}</td></tr>
            </table>
            <div class="d-grid gap-2 mt-3">
                <a href="{{ route('admin.members.edit', $member) }}" class="btn btn-brand btn-sm"><i class="bi bi-pencil me-1"></i>Edit Data &amp; Akses</a>
                @if($member->id !== auth()->id())
                <form method="POST" action="{{ route('admin.members.status', $member) }}" data-confirm="Ubah status anggota ini?">@csrf @method('PATCH')<button class="btn btn-outline-brand btn-sm w-100">{{ $member->status === 'active' ? 'Blokir Anggota' : 'Aktifkan Anggota' }}</button></form>
                @endif
            </div>
        </div>
        @if($granted->isNotEmpty())
        <div class="adm-card mt-3"><h2>Akses Buku Khusus</h2>@foreach($granted as $b)<div class="small py-1"><i class="bi bi-unlock text-accent me-1"></i>{{ $b->title }}</div>@endforeach</div>
        @endif
        @if($favorites->isNotEmpty())
        <div class="adm-card mt-3"><h2>Buku Favorit</h2>@foreach($favorites as $b)<div class="small py-1"><i class="bi bi-heart text-danger me-1"></i>{{ $b->title }}</div>@endforeach</div>
        @endif
    </div>
    <div class="col-lg-8">
        <div class="adm-card mb-4">
            <h2>Riwayat Pembacaan</h2>
            <table class="table table-adm align-middle mb-0"><thead><tr><th>Buku</th><th>Halaman</th><th>Dibaca</th><th>Terakhir</th></tr></thead><tbody>
            @forelse($reads as $h)
                <tr><td>{{ $h->book->title ?? '-' }}</td><td>{{ $h->last_page }}{{ $h->total_pages ? ' / ' . $h->total_pages : '' }}</td><td>{{ $h->read_count }}×</td><td class="small text-muted">{{ $h->last_read_at ? tgl($h->last_read_at, 'j M Y H:i') : '-' }}</td></tr>
            @empty <tr><td colspan="4" class="empty">Belum ada riwayat baca.</td></tr> @endforelse
            </tbody></table>
            <div class="mt-2">{{ $reads->links() }}</div>
        </div>
        <div class="adm-card">
            <h2>Riwayat Unduhan</h2>
            <table class="table table-adm align-middle mb-0"><thead><tr><th>Buku</th><th>Waktu</th><th>IP</th></tr></thead><tbody>
            @forelse($downloads as $d)
                <tr><td>{{ $d->book->title ?? '-' }}</td><td class="small">{{ tgl($d->created_at, 'j M Y H:i') }}</td><td class="small text-muted">{{ $d->ip_address }}</td></tr>
            @empty <tr><td colspan="3" class="empty">Belum ada unduhan.</td></tr> @endforelse
            </tbody></table>
            <div class="mt-2">{{ $downloads->links() }}</div>
        </div>
    </div>
</div>
@endsection
