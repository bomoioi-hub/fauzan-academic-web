@extends('layouts.admin')
@section('title', $item->exists ? 'Edit Artikel Opini' : 'Tambah Artikel Opini')
@section('breadcrumb', 'Konten / Opini di Media / ' . ($item->exists ? 'Edit' : 'Baru'))
@section('content')
<a href="{{ route('admin.media-articles.index') }}" class="small text-muted"><i class="bi bi-arrow-left"></i> Daftar artikel opini</a>
<h1 class="adm-title mt-1 mb-4">{{ $item->exists ? 'Edit Artikel Opini' : 'Tambah Artikel Opini' }}</h1>
<form method="POST" action="{{ $item->exists ? route('admin.media-articles.update', $item) : route('admin.media-articles.store') }}" class="adm-card" style="max-width: 980px">
    @csrf @if($item->exists) @method('PUT') @endif
    <div class="row g-3">
        <div class="col-12"><label class="form-label">Judul artikel *</label><textarea name="title" rows="2" class="form-control @error('title') is-invalid @enderror" required>{{ old('title', $item->title) }}</textarea>@error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
        <div class="col-md-8"><label class="form-label">Tautan ke artikel asli *</label><input type="url" name="url" value="{{ old('url', $item->url) }}" class="form-control @error('url') is-invalid @enderror" placeholder="https://www.dailyklik.id/…" required>@error('url')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
        <div class="col-md-4"><label class="form-label">Tanggal terbit *</label><input type="date" name="published_at" value="{{ old('published_at', $item->published_at?->format('Y-m-d')) }}" class="form-control @error('published_at') is-invalid @enderror" required>@error('published_at')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
        <div class="col-md-4"><label class="form-label">Nama media *</label><input name="outlet" value="{{ old('outlet', $item->outlet) }}" class="form-control @error('outlet') is-invalid @enderror" placeholder="dailyklik.id, Waspada, Kompas…" required>@error('outlet')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
        <div class="col-md-4"><label class="form-label">Topik *</label><select name="topic" class="form-select">@foreach(\App\Models\MediaArticle::TOPICS as $k => $v)<option value="{{ $k }}" @selected(old('topic', $item->topic) === $k)>{{ $v }}</option>@endforeach</select></div>
        <div class="col-md-4"><label class="form-label">Penulis pendamping <span class="small text-muted">(opsional)</span></label><input name="co_authors" value="{{ old('co_authors', $item->co_authors) }}" class="form-control"></div>
        <div class="col-12"><label class="form-label">Ringkasan <span class="small text-muted">(1–2 kalimat dengan kata-kata sendiri, jangan menyalin isi artikel)</span></label><textarea name="summary" rows="3" class="form-control @error('summary') is-invalid @enderror">{{ old('summary', $item->summary) }}</textarea>@error('summary')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
        <div class="col-12"><div class="form-check form-switch"><input class="form-check-input" type="checkbox" name="is_featured" value="1" id="f" @checked(old('is_featured', $item->is_featured))><label class="form-check-label" for="f">Tampilkan di beranda</label></div></div>
    </div>
    <div class="form-section"><button class="btn btn-brand"><i class="bi bi-check2 me-1"></i>Simpan</button></div>
</form>
@endsection
