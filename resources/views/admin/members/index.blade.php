@extends('layouts.admin')
@section('title', 'Anggota')
@section('breadcrumb', 'Pengguna / Anggota')
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
    <div><h1 class="adm-title mb-1">Anggota</h1><p class="text-muted small mb-0">{{ $members->total() }} akun terdaftar</p></div>
</div>
<form class="adm-card mb-3 row g-2" method="GET">
    <div class="col-md-5"><div class="search-box"><i class="bi bi-search"></i><input type="search" name="q" value="{{ $q }}" class="form-control" placeholder="Cari nama atau email"></div></div>
    <div class="col-md-3"><select name="status" class="form-select" onchange="this.form.submit()"><option value="">Semua status</option><option value="active" @selected(request('status') === 'active')>Aktif</option><option value="blocked" @selected(request('status') === 'blocked')>Diblokir</option></select></div>
    <div class="col-md-2"><select name="role" class="form-select" onchange="this.form.submit()"><option value="">Semua peran</option><option value="member" @selected(request('role') === 'member')>Member</option><option value="super_admin" @selected(request('role') === 'super_admin')>Super Admin</option></select></div>
    <div class="col-md-2"><button class="btn btn-outline-brand w-100">Filter</button></div>
</form>
<div class="adm-card p-0"><div class="table-responsive">
<table class="table table-adm align-middle mb-0">
    <thead><tr><th class="ps-3">Anggota</th><th>Peran</th><th>Status</th><th class="text-center">Baca</th><th class="text-center">Unduh</th><th>Terdaftar</th><th class="text-end pe-3">Aksi</th></tr></thead>
    <tbody>
    @forelse($members as $m)
        <tr>
            <td class="ps-3"><a href="{{ route('admin.members.show', $m) }}" class="d-flex align-items-center gap-3 text-body">@include('partials.avatar', ['u' => $m, 'class' => ''])<div class="lh-sm"><div class="fw-medium">{{ $m->name }}</div><div class="small text-muted">{{ $m->email }} @if($m->email_verified_at)<i class="bi bi-patch-check-fill text-success" title="Email terverifikasi"></i>@endif</div></div></a></td>
            <td class="small">{{ $m->role->name ?? '-' }}</td>
            <td><span class="st {{ $m->status === 'active' ? 'st-green' : 'st-red' }}">{{ $m->status === 'active' ? 'Aktif' : 'Diblokir' }}</span></td>
            <td class="text-center">{{ $m->reading_histories_count }}</td>
            <td class="text-center">{{ $m->download_histories_count }}</td>
            <td class="small text-muted">{{ tgl($m->created_at, 'j M Y') }}</td>
            <td class="text-end pe-3 text-nowrap">
                <a href="{{ route('admin.members.show', $m) }}" class="btn btn-ghost btn-sm" title="Detail & riwayat"><i class="bi bi-eye"></i></a>
                <a href="{{ route('admin.members.edit', $m) }}" class="btn btn-ghost btn-sm" title="Edit"><i class="bi bi-pencil"></i></a>
                @if($m->id !== auth()->id())
                    <form method="POST" action="{{ route('admin.members.status', $m) }}" class="d-inline" data-confirm="{{ $m->status === 'active' ? 'Blokir' : 'Aktifkan' }} {{ $m->name }}?">@csrf @method('PATCH')<button class="btn btn-ghost btn-sm {{ $m->status === 'active' ? 'text-warning' : 'text-success' }}" title="{{ $m->status === 'active' ? 'Blokir' : 'Aktifkan' }}"><i class="bi {{ $m->status === 'active' ? 'bi-slash-circle' : 'bi-check-circle' }}"></i></button></form>
                    <form method="POST" action="{{ route('admin.members.destroy', $m) }}" class="d-inline" data-confirm="Hapus akun {{ $m->email }}? Riwayat baca ikut terhapus dari tampilan.">@csrf @method('DELETE')<button class="btn btn-ghost btn-sm text-danger" title="Hapus"><i class="bi bi-trash"></i></button></form>
                @endif
            </td>
        </tr>
    @empty
        <tr><td colspan="7" class="empty">Tidak ada anggota.</td></tr>
    @endforelse
    </tbody>
</table></div></div>
<div class="mt-3">{{ $members->links() }}</div>
@endsection
