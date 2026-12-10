@extends('layouts.admin')
@section('title', $title)
@section('breadcrumb', $title)
@section('content')
<h1 class="adm-title mb-4">{{ $title }}</h1>
<div class="row g-4">
    <div class="col-lg-4">
        <form method="POST" action="{{ route($routePrefix . '.store') }}" class="adm-card">
            @csrf
            <h2>Tambah Baru</h2>
            <div class="mb-3"><label class="form-label">Nama</label><input name="name" class="form-control" required maxlength="191" value="{{ old('name') }}"></div>
            <div class="mb-3"><label class="form-label">Slug <span class="text-muted small">(opsional)</span></label><input name="slug" class="form-control" placeholder="otomatis dari nama"></div>
            @if($hasDescription)<div class="mb-3"><label class="form-label">Deskripsi</label><textarea name="description" class="form-control" rows="2"></textarea></div>@endif
            @if($hasSort)<div class="mb-3"><label class="form-label">Urutan</label><input type="number" name="sort_order" class="form-control" value="0" min="0"></div>@endif
            <button class="btn btn-brand w-100"><i class="bi bi-plus-lg me-1"></i>Tambah</button>
        </form>
    </div>
    <div class="col-lg-8">
        <div class="adm-card p-0">
            <table class="table table-adm align-middle mb-0">
                <thead><tr><th class="ps-3">Nama</th><th>Slug</th><th>Jumlah</th><th class="text-end pe-3">Aksi</th></tr></thead>
                <tbody>
                @forelse($items as $item)
                    <tr>
                        <td class="ps-3 fw-medium">{{ $item->name }}@if($hasDescription && $item->description)<div class="small text-muted fw-normal">{{ \Illuminate\Support\Str::limit($item->description, 80) }}</div>@endif</td>
                        <td class="small text-muted">{{ $item->slug }}</td>
                        <td>{{ $item->{$countField ?? 'books_count'} }} {{ $countLabel }}</td>
                        <td class="text-end pe-3 text-nowrap">
                            <button class="btn btn-ghost btn-sm" data-bs-toggle="collapse" data-bs-target="#edit-{{ $item->id }}"><i class="bi bi-pencil"></i></button>
                            <form method="POST" action="{{ route($routePrefix . '.destroy', [$param => $item]) }}" class="d-inline" data-confirm="Hapus “{{ $item->name }}”?">@csrf @method('DELETE')<button class="btn btn-ghost btn-sm text-danger"><i class="bi bi-trash"></i></button></form>
                        </td>
                    </tr>
                    <tr class="collapse" id="edit-{{ $item->id }}"><td colspan="4" class="bg-light">
                        <form method="POST" action="{{ route($routePrefix . '.update', [$param => $item]) }}" class="row g-2 p-2">
                            @csrf @method('PUT')
                            <div class="col-md-3"><input name="name" value="{{ $item->name }}" class="form-control form-control-sm" required></div>
                            <div class="col-md-3"><input name="slug" value="{{ $item->slug }}" class="form-control form-control-sm"></div>
                            @if($hasDescription)<div class="col-md-4"><input name="description" value="{{ $item->description }}" class="form-control form-control-sm" placeholder="Deskripsi"></div>@endif
                            @if($hasSort)<div class="col-md-1"><input type="number" name="sort_order" value="{{ $item->sort_order }}" class="form-control form-control-sm"></div>@endif
                            <div class="col-auto"><button class="btn btn-brand btn-sm">Simpan</button></div>
                        </form>
                    </td></tr>
                @empty
                    <tr><td colspan="4" class="empty">Belum ada data.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
