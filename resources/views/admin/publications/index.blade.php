@extends('layouts.admin')
@section('title', 'Publikasi')
@section('breadcrumb', 'Konten / Publikasi Ilmiah')
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
    <div><h1 class="adm-title mb-1">Publikasi Ilmiah</h1><p class="text-muted small mb-0">Artikel jurnal, prosiding, dan bab buku beserta DOI.</p></div>
    <a href="{{ route('admin.publications.create') }}" class="btn btn-brand"><i class="bi bi-plus-lg me-1"></i>Tambah Publikasi</a>
</div>
<form class="adm-card mb-3 row g-2" method="GET">
    <div class="col-md-6"><div class="search-box"><i class="bi bi-search"></i><input type="search" name="q" value="{{ $q }}" class="form-control" placeholder="Cari judul atau jurnal"></div></div>
    <div class="col-md-4"><select name="type" class="form-select" onchange="this.form.submit()"><option value="">Semua jenis</option>@foreach(\App\Models\Publication::TYPES as $k => $v)<option value="{{ $k }}" @selected(request('type') === $k)>{{ $v }}</option>@endforeach</select></div>
    <div class="col-md-2"><button class="btn btn-outline-brand w-100">Filter</button></div>
</form>
<div class="adm-card p-0"><div class="table-responsive">
<table class="table table-adm align-middle mb-0">
    <thead><tr><th class="ps-3">Tahun</th><th>Judul</th><th>Jenis</th><th>DOI / Tautan</th><th class="text-end pe-3">Aksi</th></tr></thead>
    <tbody>
    @forelse($items as $p)
        <tr>
            <td class="ps-3 fw-semibold">{{ $p->year }}</td>
            <td><div class="fw-medium">{{ $p->title }} @if($p->is_featured)<i class="bi bi-star-fill text-accent small"></i>@endif</div><div class="small text-muted">{{ $p->authors }} · <em>{{ $p->venue }}</em> @if($p->indexing)· {{ $p->indexing }}@endif</div></td>
            <td><span class="st st-gray">{{ $p->typeLabel() }}</span></td>
            <td class="small">@if($p->link())<a href="{{ $p->link() }}" target="_blank" rel="noopener">{{ $p->doi ?: 'Tautan' }}</a>@else<span class="text-muted">-</span>@endif</td>
            <td class="text-end pe-3 text-nowrap">
                <a href="{{ route('admin.publications.edit', $p) }}" class="btn btn-ghost btn-sm"><i class="bi bi-pencil"></i></a>
                <form method="POST" action="{{ route('admin.publications.destroy', $p) }}" class="d-inline" data-confirm="Hapus publikasi ini?">@csrf @method('DELETE')<button class="btn btn-ghost btn-sm text-danger"><i class="bi bi-trash"></i></button></form>
            </td>
        </tr>
    @empty
        <tr><td colspan="5" class="empty">Belum ada publikasi.</td></tr>
    @endforelse
    </tbody>
</table></div></div>
<div class="mt-3">{{ $items->links() }}</div>
@endsection
