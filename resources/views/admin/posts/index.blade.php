@extends('layouts.admin')
@section('title', 'Artikel Blog')
@section('breadcrumb', 'Konten / Blog')
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
    <div><h1 class="adm-title mb-1">Artikel Blog</h1><p class="text-muted small mb-0">{{ $posts->total() }} artikel</p></div>
    <a href="{{ route('admin.posts.create') }}" class="btn btn-brand"><i class="bi bi-pencil-square me-1"></i>Tulis Artikel</a>
</div>
<form class="adm-card mb-3 row g-2" method="GET">
    <div class="col-md-6"><div class="search-box"><i class="bi bi-search"></i><input type="search" name="q" value="{{ $q }}" class="form-control" placeholder="Cari judul"></div></div>
    <div class="col-md-4"><select name="status" class="form-select" onchange="this.form.submit()"><option value="">Semua status</option>@foreach(\App\Models\BlogPost::STATUSES as $k => $v)<option value="{{ $k }}" @selected(request('status') === $k)>{{ $v }}</option>@endforeach</select></div>
    <div class="col-md-2"><button class="btn btn-outline-brand w-100">Filter</button></div>
</form>
<div class="adm-card p-0">
    <div class="table-responsive">
        <table class="table table-adm align-middle mb-0">
            <thead><tr><th class="ps-3">Artikel</th><th>Kategori</th><th>Status</th><th>Terbit</th><th class="text-end">Dibaca</th><th class="text-end pe-3">Aksi</th></tr></thead>
            <tbody>
            @forelse($posts as $p)
                <tr>
                    <td class="ps-3"><div class="d-flex align-items-center gap-3">@if($p->imageUrl())<img src="{{ $p->imageUrl() }}" class="thumb-wide" alt="">@else<div class="thumb-wide d-grid" style="place-items:center"><i class="bi bi-image text-muted"></i></div>@endif<div class="lh-sm"><div class="fw-semibold">{{ $p->title }} @if($p->is_featured)<i class="bi bi-star-fill text-accent small"></i>@endif</div><div class="small text-muted">{{ $p->tags->pluck('name')->map(fn($t) => '#' . $t)->join(' ') }}</div></div></div></td>
                    <td class="small">{{ $p->category->name ?? '-' }}</td>
                    <td><span class="st {{ $p->isVisible() ? 'st-green' : ($p->status === 'scheduled' ? 'st-blue' : 'st-gray') }}">{{ $p->displayStatus() }}</span></td>
                    <td class="small text-muted">{{ $p->published_at ? tgl($p->published_at, 'j M Y H:i') : '-' }}</td>
                    <td class="text-end">{{ number_format($p->views) }}</td>
                    <td class="text-end pe-3 text-nowrap">
                        <a href="{{ route('blog.show', $p) }}" target="_blank" class="btn btn-ghost btn-sm"><i class="bi bi-eye"></i></a>
                        <a href="{{ route('admin.posts.edit', $p) }}" class="btn btn-ghost btn-sm"><i class="bi bi-pencil"></i></a>
                        <form method="POST" action="{{ route('admin.posts.destroy', $p) }}" class="d-inline" data-confirm="Hapus artikel “{{ $p->title }}”?">@csrf @method('DELETE')<button class="btn btn-ghost btn-sm text-danger"><i class="bi bi-trash"></i></button></form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="empty">Belum ada artikel.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $posts->links() }}</div>
@endsection
