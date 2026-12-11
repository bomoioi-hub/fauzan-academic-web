@extends('layouts.site')
@section('title', 'Opini di Media')
@section('description', 'Kumpulan artikel opini Dr. Fauzan Nur Ahmadi di media massa tentang teknologi, AI, hukum, koperasi, dan kebijakan publik.')
@section('content')
<header class="page-header">
    <div class="container">
        <nav aria-label="breadcrumb"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li><li class="breadcrumb-item active">Opini</li></ol></nav>
        <h1>Opini di Media</h1>
        <p class="text-muted mb-0">Tulisan opini yang terbit di media massa tentang teknologi, hukum, koperasi, dan kebijakan publik.</p>
    </div>
</header>
<section class="section-sm">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-8">
                <form class="d-flex flex-column flex-md-row gap-3 mb-4" method="GET">
                    <div class="search-box flex-grow-1"><i class="bi bi-search"></i><input type="search" name="q" value="{{ $q }}" class="form-control" placeholder="Cari judul, isi ringkasan, atau nama media…"></div>
                    @if($topic)<input type="hidden" name="topic" value="{{ $topic }}">@endif
                </form>
                <div class="filter-pills mb-4">
                    <a href="{{ route('opinions.index', array_filter(['q' => $q])) }}" class="{{ ! $topic ? 'active' : '' }}">Semua</a>
                    @foreach(\App\Models\MediaArticle::TOPICS as $k => $label)
                        <a href="{{ route('opinions.index', array_filter(['topic' => $k, 'q' => $q])) }}" class="{{ $topic === $k ? 'active' : '' }}">{{ $label }}</a>
                    @endforeach
                </div>
                @forelse($grouped as $year => $items)
                    <div class="row mb-2">
                        <div class="col-md-2"><div class="pub-year pt-3">{{ $year }}</div></div>
                        <div class="col-md-10">
                            @foreach($items as $a)
                                <article class="pub-item">
                                    <div class="d-flex gap-2 mb-1 flex-wrap align-items-center">
                                        <span class="badge-soft small">{{ $a->topicLabel() }}</span>
                                        <span class="small text-muted"><i class="bi bi-newspaper me-1"></i>{{ $a->outlet }} · {{ $a->dateLabel() }}</span>
                                    </div>
                                    <h2 class="pub-title fs-6 mb-0"><a href="{{ $a->url }}" target="_blank" rel="noopener" class="text-reset">{{ $a->title }}</a></h2>
                                    @if($a->co_authors)<div class="small text-muted">Ditulis bersama {{ $a->co_authors }}</div>@endif
                                    @if($a->summary)<p class="small text-muted mt-1 mb-1">{{ $a->summary }}</p>@endif
                                    <div class="d-flex gap-3 small">
                                        <a href="{{ $a->url }}" target="_blank" rel="noopener">Baca di {{ $a->outlet }} <i class="bi bi-box-arrow-up-right"></i></a>
                                        <a data-bs-toggle="collapse" href="#cite-{{ $a->id }}" role="button"><i class="bi bi-quote"></i> Sitasi APA</a>
                                    </div>
                                    <div class="collapse" id="cite-{{ $a->id }}"><p class="small text-muted mt-2 mb-0">{!! $a->apaCitation() !!}</p></div>
                                </article>
                            @endforeach
                        </div>
                    </div>
                @empty
                    <p class="text-muted">Tidak ada artikel yang cocok.</p>
                @endforelse
                {{ $articles->links() }}
            </div>
            <aside class="col-lg-4">
                <div class="card-plain h-auto mb-4">
                    <div class="small-caps mb-1">Ringkasan</div>
                    <div class="display-6 serif">{{ $total }}</div>
                    <p class="small text-muted mb-0">artikel opini telah terbit di media massa.</p>
                </div>
                <h2 class="h5 mb-3">Media</h2>
                <ul class="list-unstyled small mb-4">
                    @foreach($outlets as $o)
                        <li class="d-flex justify-content-between border-bottom py-2"><span><i class="bi bi-newspaper me-2 text-muted"></i>{{ $o->outlet }}</span><span class="text-muted">{{ $o->total }} tulisan</span></li>
                    @endforeach
                </ul>
                <p class="small text-muted">Tautan mengarah ke halaman asli di situs media. Hak cipta naskah mengikuti ketentuan masing-masing media.</p>
            </aside>
        </div>
    </div>
</section>
@endsection
