@extends('layouts.admin')
@section('title', $item->exists ? 'Edit Penelitian' : 'Tambah Penelitian')
@section('breadcrumb', 'Konten / Penelitian & Proyek / ' . ($item->exists ? 'Edit' : 'Baru'))
@section('content')
<a href="{{ route('admin.research.index') }}" class="small text-muted"><i class="bi bi-arrow-left"></i> Daftar penelitian</a>
<h1 class="adm-title mt-1 mb-4">{{ $item->exists ? 'Edit Penelitian / Proyek' : 'Tambah Penelitian / Proyek' }}</h1>
<form method="POST" action="{{ $item->exists ? route('admin.research.update', $item) : route('admin.research.store') }}" class="adm-card" style="max-width: 900px">
    @csrf @if($item->exists) @method('PUT') @endif
    <div class="row g-3">
        <div class="col-12"><label class="form-label">Judul *</label><textarea name="title" rows="2" class="form-control" required>{{ old('title', $item->title) }}</textarea></div>
        <div class="col-md-4"><label class="form-label">Jenis</label><select name="kind" class="form-select">@foreach(\App\Models\ResearchProject::KINDS as $k => $v)<option value="{{ $k }}" @selected(old('kind', $item->kind) === $k)>{{ $v }}</option>@endforeach</select></div>
        <div class="col-md-4"><label class="form-label">Status</label><select name="status" class="form-select">@foreach(\App\Models\ResearchProject::STATUSES as $k => $v)<option value="{{ $k }}" @selected(old('status', $item->status) === $k)>{{ $v }}</option>@endforeach</select></div>
        <div class="col-md-4"><label class="form-label">Urutan tampil</label><input type="number" name="sort_order" value="{{ old('sort_order', $item->sort_order ?? 0) }}" class="form-control" min="0"></div>
        <div class="col-md-6"><label class="form-label">Peran</label><input name="role" value="{{ old('role', $item->role) }}" class="form-control" placeholder="Ketua / Anggota / Peneliti utama"></div>
        <div class="col-md-6"><label class="form-label">Pendana</label><input name="funder" value="{{ old('funder', $item->funder) }}" class="form-control" placeholder="LPPM USU, Kemdiktisaintek, …"></div>
        <div class="col-md-3"><label class="form-label">Tahun mulai</label><input type="number" name="start_year" value="{{ old('start_year', $item->start_year) }}" class="form-control"></div>
        <div class="col-md-3"><label class="form-label">Tahun selesai</label><input type="number" name="end_year" value="{{ old('end_year', $item->end_year) }}" class="form-control"></div>
        <div class="col-md-6"><label class="form-label">URL</label><input type="url" name="url" value="{{ old('url', $item->url) }}" class="form-control" placeholder="https://"></div>
        <div class="col-12"><label class="form-label">Deskripsi</label><textarea name="description" rows="5" class="form-control">{{ old('description', $item->description) }}</textarea></div>
    </div>
    <div class="form-section"><button class="btn btn-brand"><i class="bi bi-check2 me-1"></i>Simpan</button></div>
</form>
@endsection
