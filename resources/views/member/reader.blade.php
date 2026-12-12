<!doctype html>
<html lang="{{ app()->getLocale() }}">
<head>
    @include('partials.head-assets')
    <title>{{ $isPreview ? __('Pratinjau') . ': ' : '' }}{{ $book->title }} — {{ $settings->get('site_name') }}</title>
    <meta name="robots" content="noindex, nofollow">
    <style>
        html, body { height: 100%; }
        body { background: #2b2f38; overflow: hidden; }
        .rd-bar { height: 56px; background: #fff; border-bottom: 1px solid var(--line); display: flex; align-items: center; gap: .5rem; padding: 0 .75rem; position: relative; z-index: 5; }
        .rd-bar .title { font-family: var(--font-serif); font-weight: 600; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 32vw; }
        .rd-btn { width: 38px; height: 38px; border-radius: 10px; border: 0; background: transparent; color: var(--ink-2); display: inline-grid; place-items: center; font-size: 1.05rem; }
        .rd-btn:hover { background: var(--paper-2); color: var(--ink); }
        .rd-btn.active { background: var(--brand-primary); color: #fff; }
        .rd-btn:disabled { opacity: .35; }
        .rd-page { width: 56px; text-align: center; border: 1px solid var(--line); border-radius: 8px; height: 34px; font-size: .9rem; }
        .rd-zoom { font-size: .85rem; min-width: 48px; text-align: center; color: var(--ink-2); }
        .rd-main { position: absolute; top: 56px; left: 0; right: 0; bottom: 0; display: flex; }
        .rd-side { width: 0; overflow: hidden; background: #1f232b; transition: width .25s ease; flex: none; display: flex; flex-direction: column; }
        .rd-side.open { width: 230px; }
        .rd-side .tabs { display: flex; border-bottom: 1px solid rgba(255,255,255,.08); }
        .rd-side .tabs button { flex: 1; background: none; border: 0; color: rgba(255,255,255,.6); padding: .6rem; font-size: .8rem; }
        .rd-side .tabs button.active { color: #fff; box-shadow: inset 0 -2px 0 var(--brand-accent); }
        .rd-side .pane { overflow-y: auto; flex: 1; padding: .75rem; }
        .thumb { cursor: pointer; margin-bottom: .9rem; text-align: center; color: rgba(255,255,255,.55); font-size: .75rem; }
        .thumb canvas { width: 100%; background: #fff; border: 2px solid transparent; border-radius: 4px; display: block; margin-bottom: .25rem; }
        .thumb.current canvas { border-color: var(--brand-accent); }
        .thumb.current { color: #fff; }
        .rd-search input { width: 100%; border-radius: 8px; border: 0; padding: .5rem .7rem; font-size: .85rem; }
        .rd-result { display: block; color: rgba(255,255,255,.8); font-size: .8rem; padding: .55rem .4rem; border-bottom: 1px solid rgba(255,255,255,.06); cursor: pointer; }
        .rd-result:hover { background: rgba(255,255,255,.05); }
        .rd-result mark { background: var(--brand-accent); color: #fff; padding: 0 2px; border-radius: 2px; }
        .rd-viewer { flex: 1; overflow: auto; padding: 1.5rem 1rem 4rem; position: relative; }
        .rd-pagewrap { margin: 0 auto 1.25rem; background: #fff; box-shadow: 0 6px 24px rgba(0,0,0,.35); position: relative; }
        .rd-pagewrap canvas { display: block; width: 100%; height: 100%; }
        .rd-pagewrap .pno { position: absolute; bottom: -1.15rem; left: 0; right: 0; text-align: center; font-size: .72rem; color: rgba(255,255,255,.45); }
        .rd-loading { position: absolute; inset: 0; display: grid; place-items: center; color: #fff; }
        .rd-banner { background: var(--brand-accent); color: #fff; font-size: .85rem; padding: .5rem 1rem; text-align: center; }
        .rd-banner a { color: #fff; text-decoration: underline; font-weight: 600; }
        .rd-viewer.with-banner { padding-top: 3.5rem; }
        .rd-banner.floating { position: absolute; top: 0; left: 0; right: 0; z-index: 3; }
        :fullscreen .rd-bar { display: flex; }
        @media (max-width: 767.98px) {
            .rd-bar .title, .hide-sm { display: none !important; }
            .rd-side.open { width: 180px; position: absolute; top: 0; bottom: 0; left: 0; z-index: 4; }
            .rd-viewer { padding: 1rem .5rem 4rem; }
        }
        @media print { body { display: none !important; } }
    </style>
</head>
<body oncontextmenu="return false">
<div class="rd-bar">
    <a href="{{ route('books.show', $book) }}" class="rd-btn" title="{{ __('Kembali ke detail buku') }}" aria-label="{{ __('Kembali') }}"><i class="bi bi-arrow-left"></i></a>
    <button class="rd-btn" id="btnSide" title="{{ __('Daftar halaman') }}" aria-label="{{ __('Daftar halaman') }}"><i class="bi bi-layout-sidebar"></i></button>
    <span class="title ms-1">{{ $book->title }} @if($isPreview)<span class="badge text-bg-warning ms-1">{{ __('Pratinjau') }}</span>@endif</span>
    <div class="mx-auto d-flex align-items-center gap-1">
        <button class="rd-btn" id="btnPrev" title="{{ __('Halaman sebelumnya (←)') }}"><i class="bi bi-chevron-up"></i></button>
        <input class="rd-page" id="pageInput" type="number" min="1" value="1" aria-label="{{ __('Nomor halaman') }}">
        <span class="small text-muted">/ <span id="pageCount">–</span></span>
        <button class="rd-btn" id="btnNext" title="{{ __('Halaman berikutnya (→)') }}"><i class="bi bi-chevron-down"></i></button>
        <span class="mx-2 hide-sm" style="width:1px;height:24px;background:var(--line)"></span>
        <button class="rd-btn" id="btnZoomOut" title="{{ __('Perkecil (-)') }}"><i class="bi bi-zoom-out"></i></button>
        <span class="rd-zoom hide-sm" id="zoomLabel">100%</span>
        <button class="rd-btn" id="btnZoomIn" title="{{ __('Perbesar (+)') }}"><i class="bi bi-zoom-in"></i></button>
        <button class="rd-btn hide-sm" id="btnFit" title="{{ __('Sesuaikan lebar') }}"><i class="bi bi-arrows-angle-expand"></i></button>
    </div>
    <button class="rd-btn" id="btnSearch" title="{{ __('Cari teks (Ctrl+F)') }}"><i class="bi bi-search"></i></button>
    @if($canDownload)<a class="rd-btn" href="{{ route('reader.download', $book) }}" title="{{ __('Unduh PDF') }}"><i class="bi bi-download"></i></a>@endif
    <button class="rd-btn" id="btnFull" title="{{ __('Layar penuh (F)') }}"><i class="bi bi-fullscreen"></i></button>
</div>
<div class="rd-main">
    <aside class="rd-side" id="side">
        <div class="tabs"><button class="active" data-pane="thumbs">{{ __('Halaman') }}</button><button data-pane="search">{{ __('Cari') }}</button></div>
        <div class="pane" id="pane-thumbs"></div>
        <div class="pane d-none" id="pane-search">
            <form class="rd-search mb-2" id="searchForm"><input type="search" id="searchInput" placeholder="{{ __('Cari kata dalam buku…') }}" autocomplete="off"></form>
            <div class="small" style="color:rgba(255,255,255,.5)" id="searchStatus"></div>
            <div id="searchResults"></div>
        </div>
    </aside>
    <div class="rd-viewer {{ $isPreview ? 'with-banner' : '' }}" id="viewer">
        @if($isPreview)
            <div class="rd-banner floating">{!! __('Anda sedang melihat pratinjau :n halaman pertama. :register atau :login untuk membaca buku lengkap.', ['n' => (int) $book->preview_pages, 'register' => '<a href="' . e(route('register')) . '">' . e(__('Daftar')) . '</a>', 'login' => '<a href="' . e(route('login')) . '">' . e(__('masuk')) . '</a>']) !!}</div>
        @endif
        <div class="rd-loading" id="loading"><div class="text-center"><div class="spinner-border mb-3"></div><div class="small">{{ __('Memuat buku…') }}</div></div></div>
        <div id="pages"></div>
    </div>
</div>

<script type="module">
import * as pdfjsLib from "{{ asset('vendor/pdfjs/pdf.min.js') }}";
pdfjsLib.GlobalWorkerOptions.workerSrc = "{{ asset('vendor/pdfjs/pdf.worker.min.js') }}";

const cfg = {
    url: @json($streamUrl),
    start: {{ (int) $startPage }},
    progressUrl: @json($isPreview ? null : route('reader.progress', $book)),
    csrf: document.querySelector('meta[name=csrf-token]').content,
    storeKey: 'reader-zoom-{{ $book->id }}',
};
const $ = (id) => document.getElementById(id);
const viewer = $('viewer'), pagesEl = $('pages'), side = $('side');
let pdf, scale = 1, fitScale = 1, current = 1, baseViewport = null;
const rendered = new Map(); // pageNo -> scale yang sudah dirender
const DPR = Math.min(window.devicePixelRatio || 1, 2);

function saveZoom() { try { localStorage.setItem(cfg.storeKey, String(scale)); } catch (e) {} }
function loadZoom() { try { return parseFloat(localStorage.getItem(cfg.storeKey)) || null; } catch (e) { return null; } }

async function init() {
    try {
        pdf = await pdfjsLib.getDocument({
            url: cfg.url, withCredentials: true,
            cMapUrl: "{{ asset('vendor/pdfjs/cmaps') }}/", cMapPacked: true,
            standardFontDataUrl: "{{ asset('vendor/pdfjs/standard_fonts') }}/",
        }).promise;
    } catch (e) {
        $('loading').innerHTML = '<div class="text-center p-4"><i class="bi bi-exclamation-triangle fs-1"></i><p class="mt-2">' + @js(__('Buku gagal dimuat. Pastikan Anda masih login lalu muat ulang halaman.')) + '</p></div>';
        return;
    }
    $('pageCount').textContent = pdf.numPages;
    $('pageInput').max = pdf.numPages;
    const first = await pdf.getPage(1);
    baseViewport = first.getViewport({ scale: 1 });
    fitScale = Math.min(1.3, (viewer.clientWidth - 40) / baseViewport.width);
    scale = loadZoom() || fitScale;
    buildPages();
    buildThumbs();
    $('loading').remove();
    goTo(Math.min(Math.max(1, cfg.start), pdf.numPages), false);
    if (cfg.progressUrl) saveProgress(true);
}

function buildPages() {
    pagesEl.innerHTML = '';
    rendered.clear();
    for (let i = 1; i <= pdf.numPages; i++) {
        const w = document.createElement('div');
        w.className = 'rd-pagewrap';
        w.dataset.page = i;
        w.innerHTML = `<canvas></canvas><div class="pno">${i}</div>`;
        pagesEl.appendChild(w);
    }
    sizePages();
    pagesEl.querySelectorAll('.rd-pagewrap').forEach((w) => observer.observe(w));
}

function sizePages() {
    pagesEl.querySelectorAll('.rd-pagewrap').forEach((w) => {
        w.style.width = Math.floor(baseViewport.width * scale) + 'px';
        w.style.height = Math.floor(baseViewport.height * scale) + 'px';
    });
    $('zoomLabel').textContent = Math.round(scale * 100) + '%';
}

async function renderPage(no) {
    if (rendered.get(no) === scale) return;
    rendered.set(no, scale);
    const wrap = pagesEl.querySelector(`[data-page="${no}"]`);
    const page = await pdf.getPage(no);
    const vp = page.getViewport({ scale: scale * DPR });
    const canvas = wrap.querySelector('canvas');
    canvas.width = vp.width; canvas.height = vp.height;
    // Ukuran halaman bisa berbeda-beda: sesuaikan wadah dengan halaman aktual.
    wrap.style.height = Math.floor(vp.height / DPR) + 'px';
    wrap.style.width = Math.floor(vp.width / DPR) + 'px';
    await page.render({ canvasContext: canvas.getContext('2d'), viewport: vp }).promise;
}

const observer = new IntersectionObserver((entries) => {
    entries.forEach((e) => { if (e.isIntersecting) renderPage(+e.target.dataset.page); });
}, { root: viewer, rootMargin: '600px 0px' });

// Deteksi halaman aktif saat menggulir
let scrollTimer;
viewer.addEventListener('scroll', () => {
    clearTimeout(scrollTimer);
    scrollTimer = setTimeout(() => {
        const mid = viewer.scrollTop + viewer.clientHeight / 3;
        let best = 1;
        for (const w of pagesEl.children) { if (w.offsetTop <= mid) best = +w.dataset.page; else break; }
        setCurrent(best);
    }, 80);
}, { passive: true });

function setCurrent(no) {
    if (no === current) return;
    current = no;
    $('pageInput').value = no;
    $('btnPrev').disabled = no <= 1;
    $('btnNext').disabled = no >= pdf.numPages;
    document.querySelectorAll('.thumb').forEach((t) => t.classList.toggle('current', +t.dataset.page === no));
    const th = document.querySelector(`.thumb[data-page="${no}"]`);
    if (th && side.classList.contains('open')) th.scrollIntoView({ block: 'nearest' });
    saveProgress();
}

function goTo(no, smooth = true) {
    no = Math.min(Math.max(1, no), pdf.numPages);
    const w = pagesEl.querySelector(`[data-page="${no}"]`);
    viewer.scrollTo({ top: w.offsetTop - 16, behavior: smooth ? 'smooth' : 'auto' });
    current = 0; setCurrent(no);
}

function zoom(newScale) {
    const ratio = viewer.scrollTop / Math.max(1, viewer.scrollHeight);
    scale = Math.min(4, Math.max(0.4, newScale));
    sizePages();
    rendered.clear();
    viewer.scrollTop = ratio * viewer.scrollHeight;
    pagesEl.querySelectorAll('.rd-pagewrap').forEach((w) => { observer.unobserve(w); observer.observe(w); });
    saveZoom();
}

// Simpan halaman terakhir (debounce) — dipakai fitur "lanjutkan membaca"
let progTimer;
function saveProgress(now = false) {
    if (!cfg.progressUrl || !pdf) return;
    clearTimeout(progTimer);
    progTimer = setTimeout(() => {
        fetch(cfg.progressUrl, { method: 'POST', headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': cfg.csrf, 'Accept': 'application/json' }, body: JSON.stringify({ page: current || 1, total: pdf.numPages }), keepalive: true }).catch(() => {});
    }, now ? 0 : 1200);
}

// Daftar halaman (thumbnail)
async function buildThumbs() {
    const pane = $('pane-thumbs');
    for (let i = 1; i <= pdf.numPages; i++) {
        const d = document.createElement('div');
        d.className = 'thumb'; d.dataset.page = i;
        d.innerHTML = `<canvas></canvas>${i}`;
        d.onclick = () => { goTo(i); if (window.innerWidth < 768) side.classList.remove('open'); };
        pane.appendChild(d);
    }
    const thumbObs = new IntersectionObserver((entries) => {
        entries.forEach(async (e) => {
            if (!e.isIntersecting || e.target.dataset.done) return;
            e.target.dataset.done = 1;
            const page = await pdf.getPage(+e.target.dataset.page);
            const vp = page.getViewport({ scale: 180 / page.getViewport({ scale: 1 }).width });
            const c = e.target.querySelector('canvas');
            c.width = vp.width; c.height = vp.height;
            page.render({ canvasContext: c.getContext('2d'), viewport: vp });
        });
    }, { root: pane, rootMargin: '300px' });
    pane.querySelectorAll('.thumb').forEach((t) => thumbObs.observe(t));
}

// Pencarian teks (bila PDF memiliki lapisan teks)
const textCache = new Map();
async function pageText(no) {
    if (!textCache.has(no)) {
        const tc = await (await pdf.getPage(no)).getTextContent();
        textCache.set(no, tc.items.map((it) => it.str).join(' ').replace(/\s+/g, ' '));
    }
    return textCache.get(no);
}
const esc = (s) => s.replace(/[&<>"]/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[c]));
$('searchForm').addEventListener('submit', async (ev) => {
    ev.preventDefault();
    const q = $('searchInput').value.trim();
    const out = $('searchResults'); out.innerHTML = '';
    if (q.length < 2) { $('searchStatus').textContent = @js(__('Ketik minimal 2 karakter.')); return; }
    $('searchStatus').textContent = @js(__('Mencari…'));
    let hits = 0, hasText = false;
    const ql = q.toLowerCase();
    for (let i = 1; i <= pdf.numPages; i++) {
        const t = await pageText(i);
        if (t.trim()) hasText = true;
        const idx = t.toLowerCase().indexOf(ql);
        if (idx >= 0) {
            hits++;
            const s = Math.max(0, idx - 40);
            const snippet = esc(t.slice(s, idx)) + '<mark>' + esc(t.slice(idx, idx + q.length)) + '</mark>' + esc(t.slice(idx + q.length, idx + q.length + 50));
            const a = document.createElement('a');
            a.className = 'rd-result';
            a.innerHTML = `<strong>${esc(@js(__('Hlm :n')).replace(':n', i))}</strong> · …${snippet}…`;
            a.onclick = () => goTo(i);
            out.appendChild(a);
        }
    }
    $('searchStatus').textContent = !hasText ? @js(__('PDF ini tidak memiliki lapisan teks (hasil pindaian), pencarian tidak didukung.')) : @js(__(':n halaman ditemukan.')).replace(':n', hits);
});

// Kontrol
$('btnPrev').onclick = () => goTo(current - 1);
$('btnNext').onclick = () => goTo(current + 1);
$('pageInput').addEventListener('change', (e) => goTo(parseInt(e.target.value, 10) || 1));
$('btnZoomIn').onclick = () => zoom(scale * 1.2);
$('btnZoomOut').onclick = () => zoom(scale / 1.2);
$('btnFit').onclick = () => { fitScale = (viewer.clientWidth - 40) / baseViewport.width; zoom(fitScale); };
$('btnSide').onclick = () => { side.classList.toggle('open'); $('btnSide').classList.toggle('active'); };
function openPane(name) {
    document.querySelectorAll('.rd-side .tabs button').forEach((b) => b.classList.toggle('active', b.dataset.pane === name));
    $('pane-thumbs').classList.toggle('d-none', name !== 'thumbs');
    $('pane-search').classList.toggle('d-none', name !== 'search');
}
document.querySelectorAll('.rd-side .tabs button').forEach((b) => b.onclick = () => openPane(b.dataset.pane));
$('btnSearch').onclick = () => { side.classList.add('open'); $('btnSide').classList.add('active'); openPane('search'); $('searchInput').focus(); };
$('btnFull').onclick = () => {
    if (!document.fullscreenElement) document.documentElement.requestFullscreen?.(); else document.exitFullscreen?.();
};
document.addEventListener('fullscreenchange', () => {
    $('btnFull').innerHTML = document.fullscreenElement ? '<i class="bi bi-fullscreen-exit"></i>' : '<i class="bi bi-fullscreen"></i>';
});
document.addEventListener('keydown', (e) => {
    if (e.target.tagName === 'INPUT') return;
    if ((e.ctrlKey || e.metaKey) && e.key === 'f') { e.preventDefault(); $('btnSearch').click(); }
    else if ((e.ctrlKey || e.metaKey) && (e.key === 'p' || e.key === 's')) { e.preventDefault(); }
    else if (e.key === 'ArrowRight' || e.key === 'PageDown') { e.preventDefault(); goTo(current + 1); }
    else if (e.key === 'ArrowLeft' || e.key === 'PageUp') { e.preventDefault(); goTo(current - 1); }
    else if (e.key === '+' || e.key === '=') zoom(scale * 1.2);
    else if (e.key === '-') zoom(scale / 1.2);
    else if (e.key.toLowerCase() === 'f') $('btnFull').click();
});
window.addEventListener('beforeunload', () => saveProgress(true));
document.addEventListener('visibilitychange', () => { if (document.hidden) saveProgress(true); });
init();
</script>
<script src="{{ asset('vendor/bootstrap/bootstrap.bundle.min.js') }}" defer></script>
</body>
</html>
