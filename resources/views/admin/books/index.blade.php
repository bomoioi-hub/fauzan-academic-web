@extends('layouts.admin')
@section('title', 'E-Book')
@section('breadcrumb', 'Konten / E-Book')
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
    <div><h1 class="adm-title mb-1">E-Book</h1><p class="text-muted small mb-0">{{ $books->total() }} buku · berkas PDF disimpan di penyimpanan privat.</p></div>
    <a href="{{ route('admin.books.create') }}" class="btn btn-brand"><i class="bi bi-cloud-upload me-1"></i>Unggah Buku Baru</a>
</div>
<form class="adm-card mb-3 row g-2 align-items-center" method="GET">
    <div class="col-md-5"><div class="search-box"><i class="bi bi-search"></i><input type="search" name="q" value="{{ $q }}" class="form-control" placeholder="Cari judul atau penulis"></div></div>
    <div class="col-md-3"><select name="category" class="form-select" onchange="this.form.submit()"><option value="">Semua kategori</option>@foreach($categories as $c)<option value="{{ $c->id }}" @selected(request('category') == $c->id)>{{ $c->name }}</option>@endforeach</select></div>
    <div class="col-md-2"><select name="status" class="form-select" onchange="this.form.submit()"><option value="">Semua status</option><option value="published" @selected(request('status') === 'published')>Terbit</option><option value="draft" @selected(request('status') === 'draft')>Draft</option></select></div>
    <div class="col-md-2"><button class="btn btn-outline-brand w-100">Filter</button></div>
</form>
<div class="adm-card p-0">
    <div class="table-responsive">
        <table class="table table-adm align-middle mb-0">
            <thead><tr><th class="ps-3">Buku</th><th>Kategori</th><th>Akses</th><th>Status</th><th class="text-end">Baca / Unduh</th><th class="text-end pe-3">Aksi</th></tr></thead>
            <tbody>
            @forelse($books as $b)
                <tr>
                    <td class="ps-3">
                        <div class="d-flex align-items-center gap-3">
                            @if($b->coverUrl())<img src="{{ $b->coverUrl() }}" class="thumb-sm" alt="">@else<div class="thumb-sm d-grid" style="place-items:center"><i class="bi bi-book text-muted"></i></div>@endif
                            <div class="lh-sm">
                                <div class="fw-semibold">{{ $b->title }} @if($b->is_featured)<i class="bi bi-star-fill text-accent small" title="Unggulan"></i>@endif</div>
                                <div class="small text-muted">{{ $b->author }} · {{ $b->published_year }} · {{ $b->readableFileSize() }}</div>
                                @if(! $b->hasFile())<div class="small text-danger"><i class="bi bi-exclamation-circle"></i> PDF belum diunggah</div>@endif
                            </div>
                        </div>
                    </td>
                    <td class="small">{{ $b->categories->pluck('name')->join(', ') ?: '-' }}</td>
                    <td><span class="st {{ $b->access_mode === 'restricted' ? 'st-amber' : ($b->access_mode === 'read_download' ? 'st-blue' : 'st-gray') }}">{{ $b->accessLabel() }}</span></td>
                    <td><span class="st {{ $b->status === 'published' ? 'st-green' : 'st-gray' }}">{{ $b->status === 'published' ? 'Terbit' : 'Draft' }}</span>@if($b->availability !== 'available')<div class="small text-muted">{{ $b->availabilityLabel() }}</div>@endif</td>
                    <td class="text-end">{{ (int) $b->reads }} / {{ $b->download_histories_count }}</td>
                    <td class="text-end pe-3 text-nowrap">
                        <a href="{{ route('books.show', $b) }}" target="_blank" class="btn btn-ghost btn-sm" title="Lihat"><i class="bi bi-eye"></i></a>
                        <a href="{{ route('admin.books.edit', $b) }}" class="btn btn-ghost btn-sm" title="Edit"><i class="bi bi-pencil"></i></a>
                        <form method="POST" action="{{ route('admin.books.destroy', $b) }}" class="d-inline" data-confirm="Hapus buku “{{ $b->title }}”?">@csrf @method('DELETE')<button class="btn btn-ghost btn-sm text-danger" title="Hapus"><i class="bi bi-trash"></i></button></form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="empty">Belum ada buku. <a href="{{ route('admin.books.create') }}">Unggah buku pertama</a>.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $books->links() }}</div>
@endsection
