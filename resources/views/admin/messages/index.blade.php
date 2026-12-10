@extends('layouts.admin')
@section('title', 'Pesan Masuk')
@section('breadcrumb', 'Pengguna / Pesan Masuk')
@section('content')
<h1 class="adm-title mb-4">Pesan Masuk</h1>
<ul class="nav nav-tabs-adm mb-3">
    <li class="nav-item"><a class="nav-link {{ ! $status ? 'active' : '' }}" href="{{ route('admin.messages.index') }}">Semua <span class="text-muted">{{ $counts->sum() }}</span></a></li>
    @foreach(\App\Models\ContactMessage::STATUSES as $k => $v)
        <li class="nav-item"><a class="nav-link {{ $status === $k ? 'active' : '' }}" href="{{ route('admin.messages.index', ['status' => $k]) }}">{{ $v }} <span class="text-muted">{{ $counts[$k] ?? 0 }}</span></a></li>
    @endforeach
</ul>
<div class="adm-card p-0"><div class="table-responsive">
<table class="table table-adm table-hover align-middle mb-0">
    <thead><tr><th class="ps-3">Pengirim</th><th>Subjek</th><th>Status</th><th>Diterima</th></tr></thead>
    <tbody>
    @forelse($messages as $m)
        <tr style="cursor:pointer" onclick="location='{{ route('admin.messages.show', $m) }}'" class="{{ $m->status === 'new' ? 'fw-semibold' : '' }}">
            <td class="ps-3"><div>{{ $m->name }}</div><div class="small text-muted fw-normal">{{ $m->email }}</div></td>
            <td><div>{{ $m->subject }}</div><div class="small text-muted fw-normal text-truncate" style="max-width: 420px">{{ $m->message }}</div></td>
            <td><span class="st {{ ['new' => 'st-amber', 'read' => 'st-gray', 'replied' => 'st-green', 'archived' => 'st-gray'][$m->status] }}">{{ \App\Models\ContactMessage::STATUSES[$m->status] }}</span></td>
            <td class="small text-muted fw-normal">{{ tgl($m->created_at, 'j M Y H:i') }}</td>
        </tr>
    @empty
        <tr><td colspan="4" class="empty">Tidak ada pesan.</td></tr>
    @endforelse
    </tbody>
</table></div></div>
<div class="mt-3">{{ $messages->links() }}</div>
@endsection
