@extends('layouts.site')
@section('title', $post->seo_title ?: $post->title)
@section('description', $post->meta_description ?: $post->excerpt)
@section('og_image', $post->imageUrl())
@section('og_type', 'article')
@push('head')
<meta property="article:published_time" content="{{ optional($post->published_at)->toAtomString() }}">
<script type="application/ld+json">{!! json_encode(['@context' => 'https://schema.org', '@type' => 'BlogPosting', 'headline' => $post->title, 'datePublished' => optional($post->published_at)->toAtomString(), 'dateModified' => $post->updated_at->toAtomString(), 'author' => ['@type' => 'Person', 'name' => $post->author->name ?? $settings->get('site_name')], 'image' => $post->imageUrl(), 'description' => $post->meta_description ?: $post->excerpt, 'mainEntityOfPage' => route('blog.show', $post)], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush
@section('content')
<div class="reading-progress"></div>
<article>
    <header class="section-sm pb-4">
        <div class="container" style="max-width: 820px">
            <nav aria-label="breadcrumb" class="mb-4"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="{{ route('home') }}">{{ __('Beranda') }}</a></li><li class="breadcrumb-item"><a href="{{ route('blog.index') }}">Blog</a></li>@if($post->category)<li class="breadcrumb-item"><a href="{{ route('blog.index', ['category' => $post->category->slug]) }}">{{ $post->category->name }}</a></li>@endif</ol></nav>
            @if(! $post->isVisible())<div class="alert alert-warning small">{{ __('Pratinjau admin — artikel berstatus') }} <strong>{{ $post->displayStatus() }}</strong>@if($post->published_at), {{ __('terbit') }} {{ tgl($post->published_at, 'j F Y H:i') }}@endif.</div>@endif
            <h1 style="font-size: clamp(2rem, 4.5vw, 3rem); line-height: 1.15">{{ $post->title }}</h1>
            <p class="lead-serif mt-3">{{ $post->excerpt }}</p>
            <div class="post-meta mt-3">
                <span><i class="bi bi-person me-1"></i>{{ $post->author->name ?? $settings->get('site_name') }}</span>
                <span><i class="bi bi-calendar3 me-1"></i>{{ tgl($post->published_at ?? $post->created_at) }}</span>
                <span><i class="bi bi-clock me-1"></i>{{ __(':n menit baca', ['n' => $post->reading_minutes]) }}</span>
                <span><i class="bi bi-eye me-1"></i>{{ __(':n kali dibaca', ['n' => number_format($post->views)]) }}</span>
            </div>
        </div>
    </header>
    @if($post->imageUrl())
        <div class="container mb-5" style="max-width: 1040px"><img src="{{ $post->imageUrl() }}" alt="{{ $post->title }}" class="w-100 rounded-4" style="max-height: 520px; object-fit: cover"></div>
    @endif
    <div class="container" style="max-width: 760px">
        <div class="article-body">{!! $post->content !!}</div>
        @if($post->tags->isNotEmpty())
            <div class="filter-pills mt-5">@foreach($post->tags as $t)<a href="{{ route('blog.index', ['tag' => $t->slug]) }}">#{{ $t->name }}</a>@endforeach</div>
        @endif
        <div class="d-flex flex-wrap align-items-center gap-2 mt-4 pt-4 border-top">
            <span class="small text-muted me-2">{{ __('Bagikan:') }}</span>
            <a class="btn btn-ghost btn-sm" target="_blank" rel="noopener" href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode(route('blog.show', $post)) }}"><i class="bi bi-linkedin"></i></a>
            <a class="btn btn-ghost btn-sm" target="_blank" rel="noopener" href="https://twitter.com/intent/tweet?url={{ urlencode(route('blog.show', $post)) }}&text={{ urlencode($post->title) }}"><i class="bi bi-twitter-x"></i></a>
            <a class="btn btn-ghost btn-sm" target="_blank" rel="noopener" href="https://wa.me/?text={{ urlencode($post->title . ' ' . route('blog.show', $post)) }}"><i class="bi bi-whatsapp"></i></a>
        </div>
    </div>
</article>
@if($related->isNotEmpty())
<section class="section bg-paper mt-5">
    <div class="container">
        <h2 class="h3 mb-4">{{ __('Artikel Terkait') }}</h2>
        <div class="row g-4 g-lg-5">@foreach($related as $r)<div class="col-md-4"><x-post-card :post="$r" /></div>@endforeach</div>
    </div>
</section>
@endif
@endsection
