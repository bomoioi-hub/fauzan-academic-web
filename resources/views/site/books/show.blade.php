@extends('layouts.site')
@section('title', $book->seo_title ?: $book->title)
@section('description', $book->meta_description ?: ($book->excerpt ?: strip_tags($book->description)))
@section('og_image', $book->coverUrl())
@section('og_type', 'book')
@push('head')
<script type="application/ld+json">{!! json_encode(['@context' => 'https://schema.org', '@type' => 'Book', 'name' => $book->title, 'author' => ['@type' => 'Person', 'name' => $book->author], 'datePublished' => (string) $book->published_year, 'inLanguage' => $book->language, 'numberOfPages' => $book->page_count, 'publisher' => $book->publisher, 'isbn' => $book->isbn, 'image' => $book->coverUrl(), 'url' => route('books.show', $book)], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush
@section('content')
<section class="section-sm bg-paper border-bottom">
    <div class="container">
        <nav aria-label="breadcrumb" class="mb-4"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="{{ route('home') }}">{{ __('Beranda') }}</a></li><li class="breadcrumb-item"><a href="{{ route('books.index') }}">E-Book</a></li><li class="breadcrumb-item active text-truncate" style="max-width: 260px">{{ $book->title }}</li></ol></nav>
        <div class="row g-5">
            <div class="col-md-5 col-lg-4">
                <div class="book-card book-detail-cover mx-auto">
                    <div class="book-cover">
                        @if($book->coverUrl())<img src="{{ $book->coverUrl() }}" alt="{{ __('Sampul :title', ['title' => $book->title]) }}" fetchpriority="high">@else<div class="no-cover">{{ $book->title }}<small>{{ $book->author }}</small></div>@endif
                    </div>
                </div>
            </div>
            <div class="col-md-7 col-lg-8">
                <div class="d-flex gap-2 flex-wrap mb-2">
                    @foreach($book->categories as $c)<a href="{{ route('books.index', ['category' => $c->slug]) }}" class="small-caps">{{ $c->name }}</a>@endforeach
                    @if($book->status !== 'published')<span class="badge text-bg-warning">{{ __('Draft (hanya terlihat admin)') }}</span>@endif
                </div>
                <h1 class="mb-1" style="font-size: clamp(1.9rem, 4vw, 2.8rem)">{{ $book->title }}</h1>
                @if($book->subtitle)<p class="lead-serif mb-2">{{ $book->subtitle }}</p>@endif
                <p class="text-muted">{{ __('oleh') }} <strong class="text-body">{{ $book->author }}</strong>@if($book->published_year) · {{ $book->published_year }}@endif</p>

                <div class="access-box my-4">
                    @if($book->availability !== 'available')
                        <p class="mb-0"><i class="bi bi-hourglass-split me-2"></i>{{ $book->availabilityLabel() }} — {{ __('buku ini belum dapat dibaca.') }}</p>
                    @elseif($denyReason === null)
                        <div class="d-flex flex-wrap gap-2 align-items-center">
                            <a href="{{ route('reader.show', $book) }}" class="btn btn-brand"><i class="bi bi-book-half me-2"></i>{{ $history ? __('Lanjutkan Membaca (hlm :page)', ['page' => $history->last_page]) : __('Baca Buku') }}</a>
                            @if($canDownload)<a href="{{ route('reader.download', $book) }}" class="btn btn-outline-brand"><i class="bi bi-download me-2"></i>{{ __('Unduh PDF') }}</a>@endif
                            <form method="POST" action="{{ route('member.favorites.toggle', $book) }}" data-favorite data-on="{{ __('Favorit') }}" data-off="{{ __('Tambah ke Favorit') }}">@csrf
                                <button class="btn btn-ghost"><i class="bi {{ $isFavorite ? 'bi-heart-fill text-danger' : 'bi-heart' }}"></i> <span class="lbl">{{ $isFavorite ? __('Favorit') : __('Tambah ke Favorit') }}</span></button>
                            </form>
                        </div>
                        @if($history && $history->total_pages)
                            <div class="mt-3"><div class="d-flex justify-content-between small text-muted mb-1"><span>{{ __('Progres membaca') }}</span><span>{{ $history->progress() }}%</span></div><div class="progress progress-thin"><div class="progress-bar" style="width: {{ $history->progress() }}%"></div></div></div>
                        @endif
                        <p class="small text-muted mt-3 mb-0"><i class="bi bi-shield-lock me-1"></i>{{ $book->accessLabel() }}. {{ __('Berkas dilindungi dan hanya dapat diakses anggota yang login.') }}</p>
                    @else
                        <p class="mb-3"><i class="bi bi-lock me-2"></i>{{ \App\Services\BookAccessService::reasonMessage($denyReason) }}</p>
                        <div class="d-flex flex-wrap gap-2">
                            @if($denyReason === 'login')
                                <a href="{{ route('register') }}" class="btn btn-brand"><i class="bi bi-person-plus me-2"></i>{{ __('Daftar Gratis') }}</a>
                                <a href="{{ route('login') }}" class="btn btn-outline-brand">{{ __('Masuk') }}</a>
                            @elseif($denyReason === 'unverified')
                                <a href="{{ route('verification.notice') }}" class="btn btn-brand">{{ __('Verifikasi Email') }}</a>
                            @elseif($denyReason === 'restricted')
                                <a href="{{ route('contact') }}" class="btn btn-outline-brand">{{ __('Minta Akses') }}</a>
                            @endif
                            @if($hasPreview)<a href="{{ route('books.preview', $book) }}" class="btn btn-ghost"><i class="bi bi-eye me-2"></i>{{ __('Pratinjau :n halaman', ['n' => $book->preview_pages]) }}</a>@endif
                        </div>
                    @endif
                </div>

                <table class="meta-table">
                    <tr><th>{{ __('Penulis') }}</th><td>{{ $book->author }}</td></tr>
                    @if($book->publisher)<tr><th>{{ __('Penerbit') }}</th><td>{{ $book->publisher }}</td></tr>@endif
                    @if($book->published_year)<tr><th>{{ __('Tahun terbit') }}</th><td>{{ $book->published_year }}</td></tr>@endif
                    @if($book->edition)<tr><th>{{ __('Edisi') }}</th><td>{{ $book->edition }}</td></tr>@endif
                    @if($book->isbn)<tr><th>ISBN</th><td>{{ $book->isbn }}</td></tr>@endif
                    <tr><th>{{ __('Jumlah halaman') }}</th><td>{{ $book->page_count ?: '-' }}</td></tr>
                    <tr><th>{{ __('Bahasa') }}</th><td>{{ $book->language }}</td></tr>
                    <tr><th>Format</th><td>{{ $book->file_format }} · {{ $book->readableFileSize() }}</td></tr>
                    <tr><th>Status</th><td><span class="badge-soft small">{{ $book->availabilityLabel() }}</span></td></tr>
                </table>
            </div>
        </div>
    </div>
</section>

<section class="section-sm">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-7">
                <h2 class="h3 mb-3">{{ __('Deskripsi') }}</h2>
                <div class="article-body" style="font-size: 1.08rem">{!! $book->description !!}</div>
            </div>
            <div class="col-lg-5">
                @if($book->tocLines())
                <h2 class="h3 mb-3">{{ __('Daftar Isi') }}</h2>
                <ol class="toc-list">
                    @foreach($book->tocLines() as $line)<li><i class="bi bi-bookmark text-accent"></i><span>{{ $line }}</span></li>@endforeach
                </ol>
                @endif
            </div>
        </div>
    </div>
</section>

@if($related->isNotEmpty())
<section class="section-sm bg-paper">
    <div class="container">
        <h2 class="h3 mb-4">{{ __('Buku Terkait') }}</h2>
        <div class="row g-4 g-lg-5">
            @foreach($related as $r)<div class="col-6 col-md-3"><x-book-card :book="$r" /></div>@endforeach
        </div>
    </div>
</section>
@endif
@endsection
