@extends('layouts.admin')
@section('title', 'Profil Pemilik')
@section('breadcrumb', 'Profil Pemilik Website')
@push('head')<link rel="stylesheet" href="{{ asset('vendor/quill/quill.snow.css') }}">@endpush
@section('content')
<div class="d-flex justify-content-between align-items-end mb-4">
    <div><h1 class="adm-title mb-1">Profil Pemilik</h1><p class="text-muted small mb-0">Biografi, riwayat pendidikan, pengalaman, keahlian, dan aktivitas akademik yang tampil di halaman publik.</p></div>
    <a href="{{ route('about') }}" target="_blank" class="btn btn-ghost btn-sm"><i class="bi bi-eye me-1"></i>Lihat halaman</a>
</div>
@php $tabs = ['bio' => ['Biografi', 'bi-person'], 'education' => ['Pendidikan', 'bi-mortarboard'], 'experience' => ['Pengalaman', 'bi-briefcase'], 'skills' => ['Keahlian', 'bi-stars'], 'activities' => ['Aktivitas Akademik', 'bi-calendar-event']]; @endphp
<ul class="nav nav-tabs-adm mb-4">
    @foreach($tabs as $k => [$l, $i])<li class="nav-item"><a class="nav-link {{ $tab === $k ? 'active' : '' }}" href="{{ route('admin.profile.edit', ['tab' => $k]) }}"><i class="bi {{ $i }} me-1"></i>{{ $l }}</a></li>@endforeach
</ul>

@if($tab === 'bio')
<form method="POST" action="{{ route('admin.profile.update') }}" enctype="multipart/form-data" class="adm-card" id="bioForm">
    @csrf @method('PUT')
    <div class="row g-4">
        <div class="col-lg-3 text-center">
            <div class="mx-auto mb-3" style="width: 180px; aspect-ratio: 4/5; border-radius: 16px; overflow: hidden; background: var(--paper-2)">
                @if($profile->photoUrl())<img src="{{ $profile->photoUrl() }}" class="w-100 h-100" style="object-fit: cover" alt="">@else<div class="h-100 d-grid" style="place-items:center"><i class="bi bi-person fs-1 text-muted"></i></div>@endif
            </div>
            <label class="form-label">Foto profil</label>
            <input type="file" name="photo" accept="image/jpeg,image/png,image/webp" class="form-control form-control-sm">
            <div class="form-text">Potret vertikal 4:5 disarankan.</div>
            @if($profile->photo_path)<div class="form-check mt-2 text-start"><input class="form-check-input" type="checkbox" name="remove_photo" value="1" id="rp"><label class="form-check-label small" for="rp">Hapus foto</label></div>@endif
            <div class="mt-4 text-start">
                <label class="form-label">CV (PDF publik)</label>
                <input type="file" name="cv" accept="application/pdf" class="form-control form-control-sm">
                @if($profile->cv_path)<div class="small mt-1"><a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($profile->cv_path) }}" target="_blank">CV saat ini</a> · <label><input type="checkbox" name="remove_cv" value="1"> hapus</label></div>@endif
            </div>
        </div>
        <div class="col-lg-9">
            <div class="row g-3">
                <div class="col-md-2"><label class="form-label">Gelar depan</label><input name="front_title" value="{{ old('front_title', $profile->front_title) }}" class="form-control" placeholder="Dr."></div>
                <div class="col-md-6"><label class="form-label">Nama lengkap</label><input name="full_name" value="{{ old('full_name', $profile->full_name) }}" class="form-control" required></div>
                <div class="col-md-4"><label class="form-label">Gelar belakang</label><input name="back_title" value="{{ old('back_title', $profile->back_title) }}" class="form-control" placeholder="S.Kom., M.Cs."></div>
                <div class="col-md-4"><label class="form-label">Jabatan</label><input name="position" value="{{ old('position', $profile->position) }}" class="form-control"></div>
                <div class="col-md-4"><label class="form-label">Institusi</label><input name="institution" value="{{ old('institution', $profile->institution) }}" class="form-control"></div>
                <div class="col-md-4"><label class="form-label">Fakultas / unit</label><input name="department" value="{{ old('department', $profile->department) }}" class="form-control"></div>
                <div class="col-12"><label class="form-label">Headline (kalimat utama di beranda)</label><input name="headline" value="{{ old('headline', $profile->headline) }}" class="form-control"></div>
                <div class="col-12"><label class="form-label">Deskripsi singkat</label><textarea name="short_bio" rows="3" class="form-control">{{ old('short_bio', $profile->short_bio) }}</textarea></div>
                <div class="col-12"><label class="form-label">Bidang penelitian <span class="small text-muted">(satu per baris)</span></label><textarea name="research_interests" rows="4" class="form-control">{{ old('research_interests', $profile->research_interests) }}</textarea></div>
                <div class="col-12">
                    <label class="form-label">Biografi lengkap</label>
                    <div id="editor">{!! old('biography', $profile->biography) !!}</div>
                    <input type="hidden" name="biography" id="bioInput">
                </div>
            </div>
        </div>
    </div>
    <div class="form-section"><button class="btn btn-brand"><i class="bi bi-check2 me-1"></i>Simpan Profil</button></div>
</form>
@push('scripts')
<script src="{{ asset('vendor/quill/quill.js') }}"></script>
<script>
const q = new Quill('#editor', { theme: 'snow', modules: { toolbar: [[{ header: [2, 3, false] }], ['bold', 'italic', 'underline', 'link'], [{ list: 'ordered' }, { list: 'bullet' }], ['blockquote', 'clean']] } });
document.getElementById('bioForm').addEventListener('submit', () => { document.getElementById('bioInput').value = q.root.innerHTML; });
</script>
@endpush
@else
    @php
        $map = [
            'education' => ['education', $profile->educations, ['degree' => 'Jenjang', 'major' => 'Program studi', 'institution' => 'Institusi', 'location' => 'Lokasi', 'start_year' => 'Tahun masuk', 'end_year' => 'Tahun lulus', 'thesis_title' => 'Judul tugas akhir', 'sort_order' => 'Urutan']],
            'experience' => ['experience', $profile->experiences, ['title' => 'Jabatan/Peran', 'organization' => 'Organisasi', 'type' => 'Jenis', 'start_year' => 'Tahun mulai', 'end_year' => 'Tahun selesai', 'is_current' => 'Masih berlangsung', 'description' => 'Deskripsi', 'sort_order' => 'Urutan']],
            'skills' => ['skill', $profile->skills, ['name' => 'Nama keahlian', 'category' => 'Kategori', 'level' => 'Level (0–100)', 'icon' => 'Ikon Bootstrap (mis. bi-cpu)', 'sort_order' => 'Urutan']],
            'activities' => ['activity', $profile->activities, ['title' => 'Nama aktivitas', 'role' => 'Peran', 'organizer' => 'Penyelenggara', 'activity_date' => 'Tanggal', 'url' => 'Tautan', 'description' => 'Deskripsi']],
        ];
        [$section, $rows, $fields] = $map[$tab] ?? $map['education'];
    @endphp
    <div class="row g-4">
        <div class="col-xl-4">
            <form method="POST" action="{{ route('admin.profile.items.store', $section) }}" class="adm-card">
                @csrf
                <h2>Tambah {{ $tabs[$tab][0] }}</h2>
                @include('admin.profile.fields', ['fields' => $fields, 'item' => null, 'section' => $section])
                <button class="btn btn-brand w-100 mt-2"><i class="bi bi-plus-lg me-1"></i>Tambah</button>
            </form>
        </div>
        <div class="col-xl-8">
            <div class="adm-card">
                <h2>Daftar {{ $tabs[$tab][0] }} ({{ $rows->count() }})</h2>
                @forelse($rows as $row)
                    <div class="border rounded-3 p-3 mb-3">
                        <div class="d-flex justify-content-between gap-3">
                            <div>
                                <div class="fw-semibold">{{ $row->title ?? $row->major ?? $row->name }}</div>
                                <div class="small text-muted">
                                    @if($section === 'education'){{ $row->degree }} · {{ $row->institution }} @if($row->end_year)· {{ $row->end_year }}@endif
                                    @elseif($section === 'experience'){{ $row->organization }} · {{ $row->period() }}
                                    @elseif($section === 'skill'){{ \App\Models\Skill::CATEGORIES[$row->category] ?? '' }} · {{ $row->level }}%
                                    @else{{ $row->role }} {{ $row->organizer ? '· ' . $row->organizer : '' }} {{ $row->activity_date ? '· ' . tgl($row->activity_date) : '' }}@endif
                                </div>
                            </div>
                            <div class="text-nowrap">
                                <button class="btn btn-ghost btn-sm" data-bs-toggle="collapse" data-bs-target="#e-{{ $row->id }}"><i class="bi bi-pencil"></i></button>
                                <form method="POST" action="{{ route('admin.profile.items.destroy', [$section, $row->id]) }}" class="d-inline" data-confirm="Hapus data ini?">@csrf @method('DELETE')<button class="btn btn-ghost btn-sm text-danger"><i class="bi bi-trash"></i></button></form>
                            </div>
                        </div>
                        <form method="POST" action="{{ route('admin.profile.items.update', [$section, $row->id]) }}" class="collapse mt-3" id="e-{{ $row->id }}">
                            @csrf @method('PUT')
                            @include('admin.profile.fields', ['fields' => $fields, 'item' => $row, 'section' => $section])
                            <button class="btn btn-brand btn-sm mt-2">Simpan perubahan</button>
                        </form>
                    </div>
                @empty
                    <div class="empty">Belum ada data. Tambahkan melalui formulir di samping.</div>
                @endforelse
            </div>
        </div>
    </div>
@endif
@endsection
