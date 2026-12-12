@extends('layouts.site')
@section('title', 'E-Book Library')
@section('description', __('Koleksi e-book: buku teks, monograf, buku populer, dan fiksi yang dapat dibaca anggota langsung di peramban.'))
@section('content')
<header class="page-header">
    <div class="container">
        <nav aria-label="breadcrumb"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="{{ route('home') }}">{{ __('Beranda') }}</a></li><li class="breadcrumb-item active">E-Book</li></ol></nav>
        <div class="row align-items-end g-3">
            <div class="col-lg-7">
                <h1>E-Book Library</h1>
                <p class="text-muted mb-0">{{ __('Koleksi buku yang dapat dibaca langsung di peramban.') }} @guest {!! __(':link untuk membaca buku lengkap.', ['link' => '<a href="' . e(route('register')) . '">' . e(__('Daftar gratis')) . '</a>']) !!}@endguest</p>
            </div>
            <div class="col-lg-5">
                <form method="GET" class="search-box">
                    <i class="bi bi-search"></i>
                    <input type="search" name="q" value="{{ $q }}" class="form-control form-control-lg" placeholder="{{ __('Cari judul, penulis, kata kunci…') }}" aria-label="{{ __('Cari buku') }}">
                    @if($cat)<input type="hidden" name="category" value="{{ $cat }}">@endif
                    <input type="hidden" name="sort" value="{{ $sort }}">
                </form>
            </div>
        </div>
    </div>
</header>

@if($featured->isNotEmpty())
<section class="section-sm pb-0">
    <div class="container">
        <div class="featured-shelf reveal">
            <div class="row g-4 align-items-center">
                <div class="col-lg-4">
                    <span class="small-caps">{{ __('Pilihan Penulis') }}</span>
                    <h2 class="mt-2">{{ __('Buku Unggulan') }}</h2>
                    <p style="color: rgba(255,255,255,.7)">{{ __('Karya terpilih yang paling banyak dibaca dan dirujuk.') }}</p>
                </div>
                <div class="col-lg-8">
                    <div class="row g-4">
                        @foreach($featured as $book)
                            <div class="col-4"><x-book-card :book="$book" /></div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endif

<section class="section-sm">
    <div class="container">
        <div class="d-flex flex-column flex-lg-row justify-content-between gap-3 mb-4">
            <div class="filter-pills">
                <a href="{{ route('books.index', array_filter(['q' => $q, 'sort' => $sort])) }}" class="{{ ! $cat ? 'active' : '' }}">{{ __('Semua') }}</a>
                @foreach($categories as $c)
                    <a href="{{ route('books.index', array_filter(['category' => $c->slug, 'q' => $q, 'sort' => $sort])) }}" class="{{ $cat === $c->slug ? 'active' : '' }}">{{ $c->name }} <span class="opacity-50">{{ $c->books_count }}</span></a>
                @endforeach
            </div>
            <form method="GET" class="d-flex align-items-center gap-2">
                @if($q)<input type="hidden" name="q" value="{{ $q }}">@endif
                @if($cat)<input type="hidden" name="category" value="{{ $cat }}">@endif
                <label for="sort" class="small text-muted text-nowrap">{{ __('Urutkan') }}</label>
                <select id="sort" name="sort" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="newest" @selected($sort === 'newest')>{{ __('Terbaru') }}</option>
                    <option value="oldest" @selected($sort === 'oldest')>{{ __('Terlama') }}</option>
                    <option value="title" @selected($sort === 'title')>{{ __('Judul A–Z') }}</option>
                    <option value="popular" @selected($sort === 'popular')>{{ __('Terpopuler') }}</option>
                </select>
            </form>
        </div>

        @if($q)<p class="text-muted small">{{ __(':count hasil untuk “:q”', ['count' => $books->total(), 'q' => $q]) }}</p>@endif

        <div class="row g-4 g-lg-5">
            @forelse($books as $book)
                <div class="col-6 col-md-4 col-lg-3 reveal">
                    <x-book-card :book="$book" />
                    <div class="d-flex gap-2 mt-2 flex-wrap">
                        <span class="badge-soft small">{{ $book->language }}</span>
                        <span class="badge-soft small">{{ $book->file_format }}</span>
                        @if($book->page_count)<span class="badge-soft small">{{ __(':n hlm', ['n' => $book->page_count]) }}</span>@endif
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <i class="bi bi-book fs-1 text-muted"></i>
                    <p class="text-muted mt-3">{{ __('Buku tidak ditemukan. Coba kata kunci lain.') }}</p>
                </div>
            @endforelse
        </div>
        <div class="mt-5 d-flex justify-content-center">{{ $books->links() }}</div>
    </div>
</section>
@endsection
