@extends('layouts.admin')
@section('title', 'Opini di Media')
@section('breadcrumb', 'Konten / Opini di Media')
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
    <div><h1 class="adm-title mb-1">Opini di Media</h1><p class="text-muted small mb-0">Artikel opini yang terbit di koran atau media daring, ditautkan ke halaman aslinya.</p></div>
    <a href="{{ route('admin.media-articles.create') }}" class="btn btn-brand"><i class="bi bi-plus-lg me-1"></i>Tambah Artikel</a>
</div>
<form class="adm-card mb-3 row g-2" method="GET">
    <div class="col-md-6"><div class="search-box"><i class="bi bi-search"></i><input type="search" name="q" value="{{ $q }}" class="form-control" placeholder="Cari judul atau nama media"></div></div>
    <div class="col-md-4"><select name="topic" class="form-select" onchange="this.form.submit()"><option value="">Semua topik</option>@foreach(\App\Models\MediaArticle::TOPICS as $k => $v)<option value="{{ $k }}" @selected(request('topic') === $k)>{{ $v }}</option>@endforeach</select></div>
    <div class="col-md-2"><button class="btn btn-outline-brand w-100">Filter</button></div>
</form>
<div class="adm-card p-0"><div class="table-responsive">
<table class="table table-adm align-middle mb-0">
    <thead><tr><th class="ps-3">Tanggal</th><th>Judul</th><th>Topik</th><th>Media</th><th class="text-end pe-3">Aksi</th></tr></thead>
    <tbody>
    @forelse($items as $a)
        <tr>
            <td class="ps-3 small text-nowrap">{{ $a->dateLabel() }}</td>
            <td><div class="fw-medium">{{ $a->title }} @if($a->is_featured)<i class="bi bi-star-fill text-accent small"></i>@endif</div>@if($a->co_authors)<div class="small text-muted">bersama {{ $a->co_authors }}</div>@endif</td>
            <td><span class="st st-gray">{{ $a->topicLabel() }}</span></td>
            <td class="small"><a href="{{ $a->url }}" target="_blank" rel="noopener">{{ $a->outlet }} <i class="bi bi-box-arrow-up-right"></i></a></td>
            <td class="text-end pe-3 text-nowrap">
                <a href="{{ route('admin.media-articles.edit', $a) }}" class="btn btn-ghost btn-sm"><i class="bi bi-pencil"></i></a>
                <form method="POST" action="{{ route('admin.media-articles.destroy', $a) }}" class="d-inline" data-confirm="Hapus artikel ini dari daftar?">@csrf @method('DELETE')<button class="btn btn-ghost btn-sm text-danger"><i class="bi bi-trash"></i></button></form>
            </td>
        </tr>
    @empty
        <tr><td colspan="5" class="empty">Belum ada artikel opini.</td></tr>
    @endforelse
    </tbody>
</table></div></div>
<div class="mt-3">{{ $items->links() }}</div>
@endsection
