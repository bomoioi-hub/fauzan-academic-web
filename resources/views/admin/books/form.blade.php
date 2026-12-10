@extends('layouts.admin')
@section('title', $book->exists ? 'Edit Buku' : 'Unggah Buku')
@section('breadcrumb', 'Konten / E-Book / ' . ($book->exists ? 'Edit' : 'Baru'))
@push('head')<link rel="stylesheet" href="{{ asset('vendor/quill/quill.snow.css') }}">@endpush
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
    <div><a href="{{ route('admin.books.index') }}" class="small text-muted"><i class="bi bi-arrow-left"></i> Daftar buku</a><h1 class="adm-title mt-1 mb-0">{{ $book->exists ? 'Edit: ' . $book->title : 'Unggah Buku Baru' }}</h1></div>
    @if($book->exists)
        <div class="d-flex gap-2">
            <a href="{{ route('books.show', $book) }}" target="_blank" class="btn btn-ghost btn-sm"><i class="bi bi-eye me-1"></i>Halaman publik</a>
            @if($book->hasFile())<a href="{{ route('reader.show', $book) }}" target="_blank" class="btn btn-outline-brand btn-sm"><i class="bi bi-book-half me-1"></i>Preview buku</a>@endif
        </div>
    @endif
</div>
<form method="POST" action="{{ $book->exists ? route('admin.books.update', $book) : route('admin.books.store') }}" enctype="multipart/form-data" id="bookForm">
    @csrf @if($book->exists) @method('PUT') @endif
    <div class="row g-4">
        <div class="col-xl-8">
            <div class="adm-card mb-4">
                <h2>Informasi Buku</h2>
                <div class="row g-3">
                    <div class="col-12"><label class="form-label">Judul *</label><input name="title" value="{{ old('title', $book->title) }}" class="form-control form-control-lg @error('title') is-invalid @enderror" required>@error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                    <div class="col-12"><label class="form-label">Subjudul</label><input name="subtitle" value="{{ old('subtitle', $book->subtitle) }}" class="form-control"></div>
                    <div class="col-md-6"><label class="form-label">Penulis *</label><input name="author" value="{{ old('author', $book->author) }}" class="form-control" required></div>
                    <div class="col-md-6"><label class="form-label">Penerbit</label><input name="publisher" value="{{ old('publisher', $book->publisher) }}" class="form-control"></div>
                    <div class="col-md-3"><label class="form-label">Tahun terbit</label><input type="number" name="published_year" value="{{ old('published_year', $book->published_year) }}" class="form-control"></div>
                    <div class="col-md-3"><label class="form-label">Jumlah halaman</label><input type="number" name="page_count" value="{{ old('page_count', $book->page_count) }}" class="form-control" placeholder="otomatis"></div>
                    <div class="col-md-3"><label class="form-label">Bahasa *</label><input name="language" value="{{ old('language', $book->language) }}" class="form-control" list="langs" required><datalist id="langs"><option>Indonesia</option><option>Inggris</option><option>Melayu</option><option>Arab</option></datalist></div>
                    <div class="col-md-3"><label class="form-label">Edisi</label><input name="edition" value="{{ old('edition', $book->edition) }}" class="form-control"></div>
                    <div class="col-md-6"><label class="form-label">ISBN</label><input name="isbn" value="{{ old('isbn', $book->isbn) }}" class="form-control"></div>
                    <div class="col-md-6"><label class="form-label">Slug URL</label><input name="slug" value="{{ old('slug', $book->slug) }}" class="form-control" placeholder="otomatis dari judul"></div>
                    <div class="col-12"><label class="form-label">Ringkasan singkat (kartu buku)</label><input name="excerpt" value="{{ old('excerpt', $book->excerpt) }}" class="form-control" maxlength="500"></div>
                    <div class="col-12"><label class="form-label">Deskripsi lengkap</label><div id="editor">{!! old('description', $book->description) !!}</div><input type="hidden" name="description" id="descInput"></div>
                    <div class="col-12"><label class="form-label">Daftar isi <span class="small text-muted">(satu bab per baris)</span></label><textarea name="table_of_contents" rows="6" class="form-control">{{ old('table_of_contents', $book->table_of_contents) }}</textarea></div>
                </div>
            </div>
            <div class="adm-card mb-4">
                <h2>SEO</h2>
                <div class="row g-3">
                    <div class="col-12"><label class="form-label">SEO title</label><input name="seo_title" value="{{ old('seo_title', $book->seo_title) }}" class="form-control" maxlength="191"></div>
                    <div class="col-12"><label class="form-label">Meta description</label><textarea name="meta_description" rows="2" class="form-control" maxlength="300">{{ old('meta_description', $book->meta_description) }}</textarea></div>
                </div>
            </div>
        </div>
        <div class="col-xl-4">
            <div class="adm-card mb-4">
                <h2>Publikasi</h2>
                <label class="form-label">Status</label>
                <select name="status" class="form-select mb-3"><option value="draft" @selected(old('status', $book->status) === 'draft')>Draft (tersembunyi)</option><option value="published" @selected(old('status', $book->status) === 'published')>Terbit</option></select>
                <label class="form-label">Ketersediaan</label>
                <select name="availability" class="form-select mb-3">@foreach(\App\Models\Book::AVAILABILITY as $k => $v)<option value="{{ $k }}" @selected(old('availability', $book->availability) === $k)>{{ $v }}</option>@endforeach</select>
                <div class="form-check form-switch mb-3"><input class="form-check-input" type="checkbox" name="is_featured" value="1" id="feat" @checked(old('is_featured', $book->is_featured))><label class="form-check-label" for="feat">Buku unggulan</label></div>
                <label class="form-label">Kategori</label>
                <div class="border rounded-3 p-2" style="max-height: 170px; overflow:auto">
                    @php $selected = old('categories', $book->exists ? $book->categories->pluck('id')->all() : []); @endphp
                    @forelse($categories as $c)<div class="form-check"><input class="form-check-input" type="checkbox" name="categories[]" value="{{ $c->id }}" id="cat{{ $c->id }}" @checked(in_array($c->id, $selected))><label class="form-check-label small" for="cat{{ $c->id }}">{{ $c->name }}</label></div>@empty<div class="small text-muted">Belum ada kategori. <a href="{{ route('admin.book-categories.index') }}">Buat kategori</a>.</div>@endforelse
                </div>
            </div>
            <div class="adm-card mb-4">
                <h2>Sampul Buku</h2>
                <div class="text-center mb-3">
                    <img id="coverPreview" src="{{ $book->coverUrl() }}" alt="" class="{{ $book->coverUrl() ? '' : 'd-none' }}" style="max-width: 170px; border-radius: 4px 10px 10px 4px; box-shadow: 0 10px 25px -10px rgba(0,0,0,.4)">
                </div>
                <input type="file" name="cover" accept="image/jpeg,image/png,image/webp" class="form-control @error('cover') is-invalid @enderror" onchange="if(this.files[0]){const i=document.getElementById('coverPreview');i.src=window.URL.createObjectURL(this.files[0]);i.classList.remove('d-none')}">
                <div class="form-text">Rasio 2:3 (mis. 1200×1800 px). JPG/PNG/WebP, maks. {{ env('IMAGE_MAX_UPLOAD_MB', 4) }} MB. Gambar diperkecil & dikonversi otomatis.</div>
                @error('cover')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="adm-card mb-4">
                <h2>Berkas PDF</h2>
                @if($book->hasFile())
                    <div class="small mb-2 p-2 bg-light rounded"><i class="bi bi-file-earmark-pdf text-danger me-1"></i>Berkas tersimpan ({{ $book->readableFileSize() }}) · <a href="{{ route('admin.books.file', $book) }}" target="_blank">buka</a></div>
                @endif
                <input type="file" name="file" accept="application/pdf" class="form-control @error('file') is-invalid @enderror">
                <div class="form-text">Hanya PDF (divalidasi dari isi berkas), maks. {{ env('BOOK_MAX_UPLOAD_MB', 50) }} MB. Disimpan di penyimpanan privat dengan nama acak — tidak dapat diakses lewat URL langsung.</div>
                @error('file')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                <div class="form-section">
                    <label class="form-label">Halaman pratinjau untuk pengunjung</label>
                    <input type="number" name="preview_pages" min="0" max="50" value="{{ old('preview_pages', $book->preview_pages) }}" class="form-control mb-2">
                    <div class="form-text mb-2">0 = tanpa pratinjau. PDF pratinjau dibuat otomatis dari N halaman pertama.</div>
                    @if($book->preview_path)<div class="small text-success mb-2"><i class="bi bi-check-circle"></i> PDF pratinjau tersedia</div>@endif
                    <details class="small"><summary class="text-muted">Unggah PDF pratinjau manual</summary><input type="file" name="preview_file" accept="application/pdf" class="form-control form-control-sm mt-2"><div class="form-text">Gunakan bila pratinjau otomatis gagal (PDF terkompresi).</div></details>
                </div>
            </div>
            <div class="adm-card mb-4">
                <h2>Pengaturan Akses</h2>
                @foreach(\App\Models\Book::ACCESS_MODES as $k => $v)
                    <div class="form-check mb-2"><input class="form-check-input" type="radio" name="access_mode" value="{{ $k }}" id="am-{{ $k }}" @checked(old('access_mode', $book->access_mode) === $k) onchange="document.getElementById('restrictBox').classList.toggle('d-none', this.value !== 'restricted')"><label class="form-check-label" for="am-{{ $k }}">{{ $v }}</label></div>
                @endforeach
                <div id="restrictBox" class="{{ old('access_mode', $book->access_mode) === 'restricted' ? '' : 'd-none' }} mt-3 p-3 bg-light rounded-3">
                    <label class="form-label small">Anggota yang diizinkan</label>
                    @php $allowed = old('allowed_users', $book->exists ? $book->allowedUsers->pluck('id')->all() : []); @endphp
                    <input type="search" class="form-control form-control-sm mb-2" placeholder="Saring nama/email…" oninput="const t=this.value.toLowerCase();document.querySelectorAll('.mem-opt').forEach(o=>o.classList.toggle('d-none',!o.textContent.toLowerCase().includes(t)))">
                    <div style="max-height: 200px; overflow: auto">
                        @forelse($members as $m)<div class="form-check mem-opt"><input class="form-check-input" type="checkbox" name="allowed_users[]" value="{{ $m->id }}" id="mu{{ $m->id }}" @checked(in_array($m->id, $allowed))><label class="form-check-label small" for="mu{{ $m->id }}">{{ $m->name }} <span class="text-muted">{{ $m->email }}</span></label></div>@empty<div class="small text-muted">Belum ada anggota.</div>@endforelse
                    </div>
                    <div class="form-check form-switch mt-3"><input class="form-check-input" type="checkbox" name="restricted_allow_download" value="1" id="rad" @checked(old('restricted_allow_download', $book->restricted_allow_download))><label class="form-check-label small" for="rad">Anggota terpilih boleh mengunduh</label></div>
                </div>
            </div>
            <div class="d-grid gap-2 position-sticky" style="bottom: 1rem">
                <button class="btn btn-brand btn-lg"><i class="bi bi-check2 me-1"></i>{{ $book->exists ? 'Simpan Perubahan' : 'Simpan Buku' }}</button>
            </div>
        </div>
    </div>
</form>
@if($book->exists && $book->hasFile())
    <div class="d-flex flex-wrap gap-2 align-items-center mt-3">
        <form method="POST" action="{{ route('admin.books.preview.regenerate', $book) }}">@csrf<button class="btn btn-ghost btn-sm"><i class="bi bi-arrow-repeat me-1"></i>Buat ulang PDF pratinjau</button></form>
        <button type="button" class="btn btn-ghost btn-sm" id="browserPreviewBtn"><i class="bi bi-window me-1"></i>Buat pratinjau melalui peramban</button>
        <span class="small text-muted" id="browserPreviewStatus"></span>
    </div>
    <script type="module">
    import * as pdfjsLib from "{{ asset('vendor/pdfjs/pdf.min.js') }}";
    pdfjsLib.GlobalWorkerOptions.workerSrc = "{{ asset('vendor/pdfjs/pdf.worker.min.js') }}";
    const btn = document.getElementById('browserPreviewBtn'), st = document.getElementById('browserPreviewStatus');
    async function run() {
        const n = parseInt(document.querySelector('[name=preview_pages]').value || '0', 10);
        if (n < 1) { st.textContent = 'Atur jumlah halaman pratinjau lebih dari 0.'; return; }
        btn.disabled = true; st.textContent = 'Merender halaman…';
        try {
            const pdf = await pdfjsLib.getDocument({ url: @json(route('admin.books.file', $book)), withCredentials: true }).promise;
            const fd = new FormData();
            for (let i = 1; i <= Math.min(n, pdf.numPages); i++) {
                const page = await pdf.getPage(i);
                const vp = page.getViewport({ scale: 1100 / page.getViewport({ scale: 1 }).width });
                const c = document.createElement('canvas'); c.width = vp.width; c.height = vp.height;
                const ctx = c.getContext('2d'); ctx.fillStyle = '#fff'; ctx.fillRect(0, 0, c.width, c.height);
                await page.render({ canvasContext: ctx, viewport: vp }).promise;
                const blob = await new Promise((r) => c.toBlob(r, 'image/jpeg', 0.82));
                fd.append('pages[]', blob, `p${i}.jpg`);
                st.textContent = `Merender halaman ${i}…`;
            }
            st.textContent = 'Mengunggah…';
            const res = await fetch(@json(route('admin.books.preview.images', $book)), { method: 'POST', headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content, 'Accept': 'application/json' }, body: fd });
            if (!res.ok) throw new Error(res.status);
            const data = await res.json();
            st.innerHTML = `<span class="text-success"><i class="bi bi-check-circle"></i> Pratinjau ${data.pages} halaman berhasil dibuat.</span>`;
        } catch (e) { st.innerHTML = '<span class="text-danger">Gagal membuat pratinjau. Unggah PDF pratinjau manual.</span>'; }
        btn.disabled = false;
    }
    btn.addEventListener('click', run);
    @if(session('preview_failed')) run(); @endif
    </script>
@endif
@push('scripts')
<script src="{{ asset('vendor/quill/quill.js') }}"></script>
<script>
const q = new Quill('#editor', { theme: 'snow', modules: { toolbar: [[{ header: [2, 3, false] }], ['bold', 'italic', 'underline', 'link'], [{ list: 'ordered' }, { list: 'bullet' }], ['blockquote', 'clean']] } });
document.getElementById('bookForm').addEventListener('submit', () => { document.getElementById('descInput').value = q.root.innerHTML; });
</script>
@endpush
@endsection
