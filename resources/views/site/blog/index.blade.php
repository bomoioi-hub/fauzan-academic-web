@extends('layouts.site')
@section('title', 'Blog')
@section('description', __('Tulisan seputar kecerdasan buatan, hukum dan teknologi, penulisan akademik, dan catatan kuliah.'))
@section('content')
<header class="page-header">
    <div class="container">
        <nav aria-label="breadcrumb"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="{{ route('home') }}">{{ __('Beranda') }}</a></li><li class="breadcrumb-item active">Blog</li></ol></nav>
        <div class="row align-items-end g-3">
            <div class="col-lg-7"><h1>Blog</h1><p class="text-muted mb-0">{{ __('Catatan riset, opini, dan materi kuliah.') }}</p></div>
            <div class="col-lg-5">
                <form method="GET" class="search-box"><i class="bi bi-search"></i><input type="search" name="q" value="{{ $q }}" class="form-control form-control-lg" placeholder="{{ __('Cari artikel…') }}" aria-label="{{ __('Cari artikel') }}"></form>
            </div>
        </div>
    </div>
</header>

<section class="section-sm">
    <div class="container">
        @if($featured)
            <article class="row g-4 g-lg-5 align-items-center mb-5 pb-5 border-bottom post-card reveal">
                <div class="col-lg-7">
                    <a href="{{ route('blog.show', $featured) }}" class="thumb d-block" style="aspect-ratio: 16/9">
                        @if($featured->imageUrl())<img src="{{ $featured->imageUrl() }}" alt="{{ $featured->title }}">@else<div class="ph"><i class="bi bi-journal-richtext"></i></div>@endif
                    </a>
                </div>
                <div class="col-lg-5">
                    <span class="small-caps">{{ __('Artikel Pilihan') }} @if($featured->category)· {{ $featured->category->name }}@endif</span>
                    <h2 class="mt-2" style="font-size: clamp(1.6rem, 3vw, 2.2rem)"><a href="{{ route('blog.show', $featured) }}" class="text-body">{{ $featured->title }}</a></h2>
                    <p class="text-muted">{{ $featured->excerpt }}</p>
                    <div class="post-meta mb-3"><span><i class="bi bi-calendar3 me-1"></i>{{ tgl($featured->published_at) }}</span><span><i class="bi bi-clock me-1"></i>{{ __(':n menit baca', ['n' => $featured->reading_minutes]) }}</span></div>
                    <a href="{{ route('blog.show', $featured) }}" class="btn btn-brand btn-sm">{{ __('Baca artikel') }} <i class="bi bi-arrow-right ms-1"></i></a>
                </div>
            </article>
        @endif

        <div class="row g-5">
            <div class="col-lg-9">
                @if($q || $cat || $tag)
                    <p class="text-muted small mb-4">{{ $q ? __(':count artikel ditemukan untuk “:q”', ['count' => $posts->total(), 'q' => $q]) : __(':count artikel ditemukan', ['count' => $posts->total()]) }} <a href="{{ route('blog.index') }}" class="ms-2">{{ __('Reset filter') }}</a></p>
                @else
                    <h2 class="h4 mb-4">{{ __('Artikel Terbaru') }}</h2>
                @endif
                <div class="row g-4 g-lg-5">
                    @forelse($posts as $post)
                        <div class="col-md-6 col-xl-4 reveal"><x-post-card :post="$post" /></div>
                    @empty
                        <div class="col-12"><p class="text-muted">{{ __('Belum ada artikel.') }}</p></div>
                    @endforelse
                </div>
                <div class="mt-5">{{ $posts->links() }}</div>
            </div>
            <aside class="col-lg-3">
                <h6 class="small-caps mb-3">{{ __('Kategori') }}</h6>
                <ul class="list-unstyled d-grid gap-2 mb-5">
                    @foreach($categories as $c)
                        <li><a href="{{ route('blog.index', ['category' => $c->slug]) }}" class="d-flex justify-content-between {{ $cat === $c->slug ? 'fw-semibold' : 'text-body' }}"><span>{{ $c->name }}</span><span class="text-muted small">{{ $c->posts_count }}</span></a></li>
                    @endforeach
                </ul>
                @if($tags->isNotEmpty())
                <h6 class="small-caps mb-3">Tag</h6>
                <div class="filter-pills">
                    @foreach($tags as $t)<a href="{{ route('blog.index', ['tag' => $t->slug]) }}" class="{{ $tag === $t->slug ? 'active' : '' }}">#{{ $t->name }}</a>@endforeach
                </div>
                @endif
            </aside>
        </div>
    </div>
</section>
@endsection
