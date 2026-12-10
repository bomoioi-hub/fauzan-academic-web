@extends('layouts.admin')
@section('title', 'Audit Log')
@section('breadcrumb', 'Keamanan / Audit Log')
@section('content')
<h1 class="adm-title mb-1">Audit Log</h1>
<p class="text-muted small mb-4">Jejak seluruh aksi administratif dan peristiwa autentikasi penting.</p>
<form class="adm-card mb-3 row g-2" method="GET">
    <div class="col-md-5"><div class="search-box"><i class="bi bi-search"></i><input type="search" name="q" value="{{ $q }}" class="form-control" placeholder="Cari deskripsi atau IP"></div></div>
    <div class="col-md-3"><select name="action" class="form-select" onchange="this.form.submit()"><option value="">Semua kategori</option>@foreach($actions as $a)<option value="{{ $a }}" @selected(request('action') === $a)>{{ $a }}</option>@endforeach</select></div>
    <div class="col-md-2"><input type="date" name="date" value="{{ request('date') }}" class="form-control" onchange="this.form.submit()"></div>
    <div class="col-md-2"><button class="btn btn-outline-brand w-100">Filter</button></div>
</form>
<div class="adm-card p-0"><div class="table-responsive">
<table class="table table-adm align-middle mb-0">
    <thead><tr><th class="ps-3">Waktu</th><th>Pengguna</th><th>Aksi</th><th>Deskripsi</th><th>IP</th></tr></thead>
    <tbody>
    @forelse($logs as $log)
        <tr>
            <td class="ps-3 small text-nowrap">{{ tgl($log->created_at, 'j M Y H:i:s') }}</td>
            <td class="small">{{ $log->user->name ?? 'Sistem/Tamu' }}</td>
            <td><code class="small {{ str_contains($log->action, 'failed') || str_contains($log->action, 'deleted') || str_contains($log->action, 'blocked') ? 'text-danger' : 'text-body' }}">{{ $log->action }}</code></td>
            <td class="small">{{ $log->description }}@if($log->subject_type)<span class="text-muted"> · {{ $log->subject_type }} #{{ $log->subject_id }}</span>@endif</td>
            <td class="small text-muted">{{ $log->ip_address }}</td>
        </tr>
    @empty
        <tr><td colspan="5" class="empty">Belum ada catatan.</td></tr>
    @endforelse
    </tbody>
</table></div></div>
<div class="mt-3">{{ $logs->links() }}</div>
@endsection
