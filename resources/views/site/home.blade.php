@extends('layouts.site')
@section('content')
{{-- ============ HERO ============ --}}
<section class="hero">
    <div class="container">
        <div class="row align-items-center g-5 flex-column-reverse flex-lg-row">
            <div class="col-lg-7">
                <span class="hero-badge reveal"><span class="dot"></span>{{ $settings->get('home_hero_badge', $profile->institution) }}</span>
                <h1 class="reveal">
                    {{ trim(($profile->front_title ? $profile->front_title . ' ' : '') . $profile->full_name) }}
                    @if($profile->back_title)<span class="titles">{{ $profile->back_title }} · {{ $profile->position }}</span>@endif
                </h1>
                <p class="lead-serif reveal" style="max-width: 620px">{{ $profile->headline }}</p>
                <p class="text-muted reveal" style="max-width: 620px">{{ $profile->short_bio }}</p>
                <div class="d-flex flex-wrap gap-2 mt-4 reveal">
                    <a href="{{ route('about') }}" class="btn btn-brand"><i class="bi bi-person me-2"></i>Tentang Saya</a>
                    <a href="{{ route('books.index') }}" class="btn btn-outline-brand"><i class="bi bi-book me-2"></i>Jelajahi Buku</a>
                </div>
                <div class="hero-stats reveal">
                    <div><div class="num">{{ $stats['books'] }}</div><div class="lbl">E-Book</div></div>
                    <div><div class="num">{{ $stats['publications'] }}</div><div class="lbl">Publikasi</div></div>
                    <div><div class="num">{{ $stats['posts'] }}</div><div class="lbl">Artikel</div></div>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="hero-photo reveal">
                    <div class="frame">
                        @if($profile->photoUrl())
                            <img src="{{ $profile->photoUrl() }}" alt="Foto {{ $profile->full_name }}" fetchpriority="high">
                        @else
                            <div class="photo-ph">{{ $settings->get('logo_text', 'FNA') }}</div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ============ ABOUT ============ --}}
<section class="section bg-paper" id="about">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-5 reveal">
                <span class="small-caps">Tentang Saya</span>
                <h2 class="mt-2 mb-3">Riset, pengajaran, dan tulisan</h2>
                <div class="divider-accent mb-4"></div>
                <p class="text-muted">{{ $profile->short_bio }}</p>
                <div class="mt-4">
                    <h6 class="mb-3">Bidang penelitian</h6>
                    @foreach($profile->interestList() as $interest)<span class="interest-chip">{{ $interest }}</span>@endforeach
                </div>
                <a href="{{ route('about') }}" class="btn btn-outline-brand btn-sm mt-3">Profil lengkap <i class="bi bi-arrow-right ms-1"></i></a>
            </div>
            <div class="col-lg-7">
                <div class="row g-4">
                    <div class="col-md-6 reveal">
                        <div class="card-plain">
                            <h6 class="mb-3"><i class="bi bi-mortarboard me-2 text-accent"></i>Pendidikan</h6>
                            <div class="timeline">
                                @forelse($profile->educations as $edu)
                                    <div class="timeline-item">
                                        <div class="period">{{ $edu->degree }}@if($edu->end_year) · {{ $edu->end_year }}@endif</div>
                                        <h5>{{ $edu->major }}</h5>
                                        <div class="small text-muted">{{ $edu->institution }}</div>
                                    </div>
                                @empty
                                    <p class="text-muted small">Belum ada data pendidikan.</p>
                                @endforelse
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 reveal">
                        <div class="card-plain">
                            <h6 class="mb-3"><i class="bi bi-briefcase me-2 text-accent"></i>Pengalaman Akademik</h6>
                            <div class="timeline">
                                @forelse($profile->experiences->take(4) as $exp)
                                    <div class="timeline-item">
                                        <div class="period">{{ $exp->period() }}</div>
                                        <h5>{{ $exp->title }}</h5>
                                        <div class="small text-muted">{{ $exp->organization }}</div>
                                    </div>
                                @empty
                                    <p class="text-muted small">Belum ada data pengalaman.</p>
                                @endforelse
                            </div>
                        </div>
                    </div>
                    @if($profile->skills->isNotEmpty())
                    <div class="col-12 reveal">
                        <div class="card-plain">
                            <h6 class="mb-3"><i class="bi bi-stars me-2 text-accent"></i>Keahlian</h6>
                            <div class="row">
                                @foreach($profile->skills as $skill)
                                    <div class="col-md-6">
                                        <div class="skill" style="--w: {{ $skill->level }}%">
                                            <div class="d-flex justify-content-between small"><span>@if($skill->icon)<i class="bi {{ $skill->icon }} me-2 text-muted"></i>@endif{{ $skill->name }}</span><span class="text-muted">{{ $skill->level }}%</span></div>
                                            <div class="bar"><span></span></div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ============ FEATURED BOOKS ============ --}}
@if($settings->bool('home_show_books', true) && $featuredBooks->isNotEmpty())
<section class="section">
    <div class="container">
        <div class="section-head d-flex flex-wrap justify-content-between align-items-end gap-3 reveal">
            <div>
                <span class="small-caps">Perpustakaan Digital</span>
                <h2>Buku Unggulan</h2>
                <p class="text-muted mb-0">Buku teks, monograf, buku populer, dan fiksi yang dapat dibaca anggota langsung di peramban.</p>
            </div>
            <a href="{{ route('books.index') }}" class="btn btn-outline-brand btn-sm">Semua buku <i class="bi bi-arrow-right ms-1"></i></a>
        </div>
        <div class="row g-4 g-lg-5">
            @foreach($featuredBooks as $book)
                <div class="col-6 col-md-3 reveal">
                    <x-book-card :book="$book" />
                    <p class="small text-muted mt-2 mb-2 d-none d-md-block">{{ \Illuminate\Support\Str::limit($book->excerpt, 90) }}</p>
                    <a href="{{ route('books.show', $book) }}" class="small fw-semibold">Lihat detail <i class="bi bi-arrow-right"></i></a>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ============ RESEARCH & PUBLICATIONS ============ --}}
@if($settings->bool('home_show_publications', true))
<section class="section bg-paper">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-7">
                <div class="section-head reveal">
                    <span class="small-caps">Publikasi Ilmiah</span>
                    <h2>Research &amp; Publications</h2>
                </div>
                @forelse($publications as $pub)
                    <div class="pub-item reveal">
                        <div class="d-flex gap-2 mb-1 flex-wrap">
                            <span class="badge-soft small">{{ $pub->typeLabel() }}</span>
                            @if($pub->indexing)<span class="badge-soft small text-accent">{{ $pub->indexing }}</span>@endif
                            <span class="small text-muted">{{ $pub->year }}</span>
                        </div>
                        <div class="pub-title">{{ $pub->title }}</div>
                        <div class="small text-muted">{{ $pub->authors }}@if($pub->venue) · <em>{{ $pub->venue }}</em>@endif</div>
                        @if($pub->link())<a href="{{ $pub->link() }}" target="_blank" rel="noopener" class="small fw-semibold">{{ $pub->doi ? 'DOI: ' . $pub->doi : 'Tautan publikasi' }} <i class="bi bi-box-arrow-up-right"></i></a>@endif
                    </div>
                @empty
                    <p class="text-muted">Belum ada publikasi.</p>
                @endforelse
                <a href="{{ route('publications.index') }}" class="btn btn-outline-brand btn-sm mt-4">Semua publikasi <i class="bi bi-arrow-right ms-1"></i></a>
            </div>
            <div class="col-lg-5">
                <div class="section-head reveal"><span class="small-caps">Sedang Dikerjakan</span><h2>Penelitian</h2></div>
                @foreach($research as $r)
                    <div class="card-plain h-auto mb-3 reveal">
                        <div class="d-flex justify-content-between small text-muted mb-1"><span>{{ \App\Models\ResearchProject::KINDS[$r->kind] ?? '' }}</span><span>{{ $r->period() }}</span></div>
                        <h6 class="serif fs-5 mb-2">{{ $r->title }}</h6>
                        <p class="small text-muted mb-0">{{ \Illuminate\Support\Str::limit($r->description, 140) }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
@endif

{{-- ============ OPINI DI MEDIA ============ --}}
@if($settings->bool('home_show_media', true) && $opinions->isNotEmpty())
<section class="section pb-0">
    <div class="container">
        <div class="section-head d-flex flex-wrap justify-content-between align-items-end gap-3 reveal">
            <div><span class="small-caps">Opini di Media</span><h2>Tulisan di Media Massa</h2></div>
            <a href="{{ route('opinions.index') }}" class="btn btn-outline-brand btn-sm">Semua opini <i class="bi bi-arrow-right ms-1"></i></a>
        </div>
        <div class="row g-4">
            @foreach($opinions as $a)
                <div class="col-md-6 col-lg-3 reveal">
                    <a href="{{ $a->url }}" target="_blank" rel="noopener" class="card-plain d-flex flex-column text-reset text-decoration-none">
                        <div class="small text-muted mb-2"><i class="bi bi-newspaper me-1"></i>{{ $a->outlet }} · {{ $a->dateLabel() }}</div>
                        <h3 class="serif fs-6 fw-semibold mb-2">{{ $a->title }}</h3>
                        <p class="small text-muted mb-3">{{ \Illuminate\Support\Str::limit($a->summary, 120) }}</p>
                        <span class="small fw-semibold mt-auto">Baca artikel <i class="bi bi-box-arrow-up-right"></i></span>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ============ BLOG ============ --}}
@if($settings->bool('home_show_blog', true) && $posts->isNotEmpty())
<section class="section">
    <div class="container">
        <div class="section-head d-flex flex-wrap justify-content-between align-items-end gap-3 reveal">
            <div><span class="small-caps">Blog</span><h2>Tulisan Terbaru</h2></div>
            <a href="{{ route('blog.index') }}" class="btn btn-outline-brand btn-sm">Semua artikel <i class="bi bi-arrow-right ms-1"></i></a>
        </div>
        <div class="row g-4 g-lg-5">
            @foreach($posts as $post)
                <div class="col-md-4 reveal"><x-post-card :post="$post" /></div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ============ CONTACT ============ --}}
<section class="section bg-paper" id="contact-form">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-5 reveal">
                <span class="small-caps">Kontak</span>
                <h2 class="mt-2">Mari berkolaborasi</h2>
                <p class="text-muted">Undangan narasumber, kolaborasi riset, atau pertanyaan tentang buku — silakan kirim pesan.</p>
                @include('site.partials.contact-info')
            </div>
            <div class="col-lg-7 reveal">
                <div class="card-plain p-4 p-lg-5">@include('site.partials.contact-form')</div>
            </div>
        </div>
    </div>
</section>
@endsection
