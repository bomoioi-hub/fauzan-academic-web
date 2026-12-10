@extends('layouts.admin')
@section('title', 'Penelitian & Proyek')
@section('breadcrumb', 'Konten / Penelitian & Proyek')
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
    <div><h1 class="adm-title mb-1">Penelitian &amp; Proyek</h1><p class="text-muted small mb-0">Penelitian, proyek pengembangan, dan pengabdian masyarakat.</p></div>
    <a href="{{ route('admin.research.create') }}" class="btn btn-brand"><i class="bi bi-plus-lg me-1"></i>Tambah</a>
</div>
<div class="adm-card p-0"><div class="table-responsive">
<table class="table table-adm align-middle mb-0">
    <thead><tr><th class="ps-3">Judul</th><th>Jenis</th><th>Periode</th><th>Status</th><th class="text-end pe-3">Aksi</th></tr></thead>
    <tbody>
    @forelse($items as $r)
        <tr>
            <td class="ps-3"><div class="fw-medium">{{ $r->title }}</div><div class="small text-muted">{{ $r->role }} @if($r->funder)· {{ $r->funder }}@endif</div></td>
            <td class="small">{{ \App\Models\ResearchProject::KINDS[$r->kind] ?? $r->kind }}</td>
            <td class="small">{{ $r->period() }}</td>
            <td><span class="st {{ $r->status === 'ongoing' ? 'st-blue' : ($r->status === 'completed' ? 'st-green' : 'st-gray') }}">{{ \App\Models\ResearchProject::STATUSES[$r->status] }}</span></td>
            <td class="text-end pe-3 text-nowrap">
                <a href="{{ route('admin.research.edit', $r) }}" class="btn btn-ghost btn-sm"><i class="bi bi-pencil"></i></a>
                <form method="POST" action="{{ route('admin.research.destroy', $r) }}" class="d-inline" data-confirm="Hapus data ini?">@csrf @method('DELETE')<button class="btn btn-ghost btn-sm text-danger"><i class="bi bi-trash"></i></button></form>
            </td>
        </tr>
    @empty
        <tr><td colspan="5" class="empty">Belum ada data.</td></tr>
    @endforelse
    </tbody>
</table></div></div>
<div class="mt-3">{{ $items->links() }}</div>
@endsection
