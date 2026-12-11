@extends('layouts.admin')
@section('title', $item->exists ? 'Edit Publikasi' : 'Tambah Publikasi')
@section('breadcrumb', 'Konten / Publikasi / ' . ($item->exists ? 'Edit' : 'Baru'))
@section('content')
<a href="{{ route('admin.publications.index') }}" class="small text-muted"><i class="bi bi-arrow-left"></i> Daftar publikasi</a>
<h1 class="adm-title mt-1 mb-4">{{ $item->exists ? 'Edit Publikasi' : 'Tambah Publikasi' }}</h1>
<form method="POST" action="{{ $item->exists ? route('admin.publications.update', $item) : route('admin.publications.store') }}" class="adm-card" style="max-width: 980px">
    @csrf @if($item->exists) @method('PUT') @endif
    <div class="row g-3">
        <div class="col-12"><label class="form-label">Judul *</label><textarea name="title" rows="2" class="form-control @error('title') is-invalid @enderror" required>{{ old('title', $item->title) }}</textarea></div>
        <div class="col-md-8"><label class="form-label">Penulis * <span class="small text-muted">(format APA: Ahmadi, F. N., &amp; Rahman, A.)</span></label><input name="authors" value="{{ old('authors', $item->authors) }}" class="form-control" required></div>
        <div class="col-md-4"><label class="form-label">Jenis *</label><select name="type" class="form-select">@foreach(\App\Models\Publication::TYPES as $k => $v)<option value="{{ $k }}" @selected(old('type', $item->type) === $k)>{{ $v }}</option>@endforeach</select></div>
        <div class="col-md-8"><label class="form-label">Nama jurnal / konferensi</label><input name="venue" value="{{ old('venue', $item->venue) }}" class="form-control"></div>
        <div class="col-md-4"><label class="form-label">Tahun *</label><input type="number" name="year" value="{{ old('year', $item->year) }}" class="form-control" required></div>
        <div class="col-md-4"><label class="form-label">Penerbit</label><input name="publisher" value="{{ old('publisher', $item->publisher) }}" class="form-control" placeholder="Elsevier, IEEE, Springer…"></div>
        <div class="col-md-4"><label class="form-label">Indeksasi</label><input name="indexing" value="{{ old('indexing', $item->indexing) }}" class="form-control" placeholder="Scopus Q1, SINTA 2"></div>
        <div class="col-md-4 d-flex align-items-end"><div class="form-check form-switch mb-2"><input class="form-check-input" type="checkbox" name="is_featured" value="1" id="f" @checked(old('is_featured', $item->is_featured))><label class="form-check-label" for="f">Tampilkan di beranda</label></div></div>
        <div class="col-md-4"><label class="form-label">Volume</label><input name="volume" value="{{ old('volume', $item->volume) }}" class="form-control"></div>
        <div class="col-md-4"><label class="form-label">Nomor (issue)</label><input name="issue" value="{{ old('issue', $item->issue) }}" class="form-control"></div>
        <div class="col-md-4"><label class="form-label">Halaman</label><input name="pages" value="{{ old('pages', $item->pages) }}" class="form-control" placeholder="101–118"></div>
        <div class="col-md-6"><label class="form-label">DOI</label><input name="doi" value="{{ old('doi', $item->doi) }}" class="form-control @error('doi') is-invalid @enderror" placeholder="10.1016/j.eswa.2025.123456">@error('doi')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
        <div class="col-md-6"><label class="form-label">ISBN <span class="small text-muted">(buku/bab buku)</span></label><input name="isbn" value="{{ old('isbn', $item->isbn) }}" class="form-control @error('isbn') is-invalid @enderror" placeholder="9786238321728">@error('isbn')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
        <div class="col-md-6"><label class="form-label">Editor <span class="small text-muted">(format APA, mis. F. N. Ahmadi & V. Sitepu)</span></label><input name="editors" value="{{ old('editors', $item->editors) }}" class="form-control"></div>
        <div class="col-md-6"><label class="form-label">URL publikasi</label><input type="url" name="url" value="{{ old('url', $item->url) }}" class="form-control @error('url') is-invalid @enderror" placeholder="https://">@error('url')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
        <div class="col-12"><label class="form-label">Abstrak</label><textarea name="abstract" rows="5" class="form-control">{{ old('abstract', $item->abstract) }}</textarea></div>
    </div>
    <div class="form-section"><button class="btn btn-brand"><i class="bi bi-check2 me-1"></i>Simpan</button></div>
</form>
@endsection
