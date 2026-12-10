@extends('layouts.admin')
@section('title', $post->exists ? 'Edit Artikel' : 'Tulis Artikel')
@section('breadcrumb', 'Konten / Blog / ' . ($post->exists ? 'Edit' : 'Baru'))
@push('head')<link rel="stylesheet" href="{{ asset('vendor/quill/quill.snow.css') }}">@endpush
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
    <div><a href="{{ route('admin.posts.index') }}" class="small text-muted"><i class="bi bi-arrow-left"></i> Daftar artikel</a><h1 class="adm-title mt-1 mb-0">{{ $post->exists ? 'Edit Artikel' : 'Tulis Artikel Baru' }}</h1></div>
    @if($post->exists)<a href="{{ route('blog.show', $post) }}" target="_blank" class="btn btn-ghost btn-sm"><i class="bi bi-eye me-1"></i>Pratinjau</a>@endif
</div>
<form method="POST" action="{{ $post->exists ? route('admin.posts.update', $post) : route('admin.posts.store') }}" enctype="multipart/form-data" id="postForm">
    @csrf @if($post->exists) @method('PUT') @endif
    <div class="row g-4">
        <div class="col-xl-8">
            <div class="adm-card mb-4">
                <input name="title" value="{{ old('title', $post->title) }}" class="form-control form-control-lg border-0 px-0 mb-2 @error('title') is-invalid @enderror" placeholder="Judul artikel" style="font-family: var(--font-serif); font-size: 1.9rem; font-weight: 600; box-shadow:none" required id="titleInput">
                <div class="small text-muted mb-3">URL: {{ url('/blog') }}/<input name="slug" value="{{ old('slug', $post->slug) }}" id="slugInput" class="border-0 border-bottom small" style="min-width: 260px; outline: none" placeholder="slug-otomatis"></div>
                <div id="editor">{!! old('content', $post->content) !!}</div>
                <input type="hidden" name="content" id="contentInput">
                @error('content')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                <div class="small text-muted mt-2"><span id="wordCount">0</span> kata · estimasi <span id="readMin">1</span> menit baca</div>
            </div>
            <div class="adm-card mb-4">
                <h2>Ringkasan &amp; SEO</h2>
                <label class="form-label">Ringkasan (excerpt)</label>
                <textarea name="excerpt" rows="2" class="form-control mb-3" maxlength="500" placeholder="Kosongkan untuk dibuat otomatis dari isi artikel">{{ old('excerpt', $post->excerpt) }}</textarea>
                <label class="form-label">SEO title <span class="small text-muted" id="seoCount"></span></label>
                <input name="seo_title" value="{{ old('seo_title', $post->seo_title) }}" class="form-control mb-3" maxlength="191" oninput="document.getElementById('seoCount').textContent=this.value.length+'/60'">
                <label class="form-label">Meta description</label>
                <textarea name="meta_description" rows="2" class="form-control" maxlength="300">{{ old('meta_description', $post->meta_description) }}</textarea>
                <div class="form-text">Disarankan 120–160 karakter. Kosongkan untuk memakai ringkasan.</div>
            </div>
        </div>
        <div class="col-xl-4">
            <div class="adm-card mb-4">
                <h2>Publikasi</h2>
                <div class="small mb-3">Status saat ini: <span class="st {{ $post->isVisible() ? 'st-green' : 'st-gray' }}">{{ $post->exists ? $post->displayStatus() : 'Baru' }}</span></div>
                <div class="form-check form-switch mb-3"><input class="form-check-input" type="checkbox" name="is_featured" value="1" id="feat" @checked(old('is_featured', $post->is_featured))><label class="form-check-label" for="feat">Jadikan artikel pilihan (featured)</label></div>
                <label class="form-label">Jadwal terbit</label>
                <input type="datetime-local" name="published_at" value="{{ old('published_at', optional($post->published_at)->format('Y-m-d\TH:i')) }}" class="form-control mb-1 @error('published_at') is-invalid @enderror">
                <div class="form-text mb-3">Isi untuk menjadwalkan, lalu tekan “Jadwalkan”.</div>
                @error('published_at')<div class="text-danger small mb-2">{{ $message }}</div>@enderror
                <div class="d-grid gap-2">
                    <button name="action" value="publish" class="btn btn-brand"><i class="bi bi-send me-1"></i>{{ $post->isVisible() ? 'Perbarui (Terbit)' : 'Terbitkan Sekarang' }}</button>
                    <button name="action" value="schedule" class="btn btn-outline-brand"><i class="bi bi-calendar-check me-1"></i>Jadwalkan</button>
                    <button name="action" value="draft" class="btn btn-ghost border"><i class="bi bi-save me-1"></i>Simpan sebagai Draft</button>
                </div>
            </div>
            <div class="adm-card mb-4">
                <h2>Kategori &amp; Tag</h2>
                <label class="form-label">Kategori</label>
                <select name="blog_category_id" class="form-select mb-3"><option value="">— Tanpa kategori —</option>@foreach($categories as $c)<option value="{{ $c->id }}" @selected(old('blog_category_id', $post->blog_category_id) == $c->id)>{{ $c->name }}</option>@endforeach</select>
                <label class="form-label">Tag <span class="small text-muted">(pisahkan dengan koma)</span></label>
                <input name="tags" value="{{ old('tags', $post->exists ? $post->tags->pluck('name')->join(', ') : '') }}" class="form-control" list="tagList" placeholder="LLM, RAG, Etika AI">
                <div class="mt-2">@foreach($tags->take(15) as $t)<button type="button" class="btn btn-sm badge-soft me-1 mb-1" onclick="const i=document.querySelector('[name=tags]');const v=i.value.split(',').map(s=>s.trim()).filter(Boolean);if(!v.includes('{{ $t->name }}'))v.push('{{ $t->name }}');i.value=v.join(', ')">#{{ $t->name }}</button>@endforeach</div>
            </div>
            <div class="adm-card mb-4">
                <h2>Gambar Utama</h2>
                <img id="imgPreview" src="{{ $post->imageUrl() }}" class="w-100 rounded-3 mb-2 {{ $post->imageUrl() ? '' : 'd-none' }}" style="aspect-ratio: 16/10; object-fit: cover" alt="">
                <input type="file" name="featured_image" accept="image/jpeg,image/png,image/webp" class="form-control" onchange="if(this.files[0]){const i=document.getElementById('imgPreview');i.src=window.URL.createObjectURL(this.files[0]);i.classList.remove('d-none')}">
                <div class="form-text">Rasio 16:10 disarankan. Diperkecil & dikonversi ke WebP otomatis.</div>
                @if($post->featured_image)<div class="form-check mt-2"><input class="form-check-input" type="checkbox" name="remove_image" value="1" id="ri"><label class="form-check-label small" for="ri">Hapus gambar</label></div>@endif
            </div>
        </div>
    </div>
</form>
@push('scripts')
<script src="{{ asset('vendor/quill/quill.js') }}"></script>
<script>
const csrf = document.querySelector('meta[name=csrf-token]').content;
function imageHandler() {
    const input = document.createElement('input');
    input.type = 'file'; input.accept = 'image/*';
    input.onchange = async () => {
        const fd = new FormData(); fd.append('image', input.files[0]);
        const res = await fetch(@json(route('admin.posts.upload-image')), { method: 'POST', headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' }, body: fd });
        if (!res.ok) { alert('Gagal mengunggah gambar (format/ukuran tidak valid).'); return; }
        const { url } = await res.json();
        const range = quill.getSelection(true);
        quill.insertEmbed(range.index, 'image', url, 'user');
    };
    input.click();
}
const quill = new Quill('#editor', {
    theme: 'snow', placeholder: 'Mulai menulis…',
    modules: { toolbar: { container: [[{ header: [2, 3, false] }], ['bold', 'italic', 'underline', 'strike'], ['link', 'image', 'video', 'blockquote', 'code-block'], [{ list: 'ordered' }, { list: 'bullet' }], [{ align: [] }], ['clean']], handlers: { image: imageHandler } } }
});
function stats() { const w = quill.getText().trim().split(/\s+/).filter(Boolean).length; document.getElementById('wordCount').textContent = w; document.getElementById('readMin').textContent = Math.max(1, Math.ceil(w / 200)); }
quill.on('text-change', stats); stats();
document.getElementById('postForm').addEventListener('submit', () => { document.getElementById('contentInput').value = quill.root.innerHTML; });
const slug = document.getElementById('slugInput'); const slugTouched = !!slug.value;
document.getElementById('titleInput').addEventListener('input', (e) => { if (!slugTouched) slug.value = e.target.value.toLowerCase().normalize('NFD').replace(/[̀-ͯ]/g, '').replace(/[^a-z0-9]+/g, '-').replace(/(^-|-$)/g, ''); });
</script>
@endpush
@endsection
