@extends('layouts.site')
@section('title', __('Publikasi & Penelitian'))
@section('content')
<header class="page-header">
    <div class="container">
        <nav aria-label="breadcrumb"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="{{ route('home') }}">{{ __('Beranda') }}</a></li><li class="breadcrumb-item active">{{ __('Publikasi') }}</li></ol></nav>
        <h1>{{ __('Publikasi & Penelitian') }}</h1>
        <p class="text-muted mb-0">{{ __('Artikel jurnal, prosiding, bab buku, dan proyek penelitian.') }}</p>
    </div>
</header>
<section class="section-sm">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-8">
                <form class="d-flex flex-column flex-md-row gap-3 mb-4" method="GET">
                    <div class="search-box flex-grow-1"><i class="bi bi-search"></i><input type="search" name="q" value="{{ $q }}" class="form-control" placeholder="{{ __('Cari judul, penulis, atau jurnal…') }}"></div>
                    @if($type)<input type="hidden" name="type" value="{{ $type }}">@endif
                </form>
                <div class="filter-pills mb-4">
                    <a href="{{ route('publications.index', array_filter(['q' => $q])) }}" class="{{ ! $type ? 'active' : '' }}">{{ __('Semua') }}</a>
                    @foreach(\App\Models\Publication::TYPES as $k => $label)
                        <a href="{{ route('publications.index', array_filter(['type' => $k, 'q' => $q])) }}" class="{{ $type === $k ? 'active' : '' }}">{{ __($label) }}</a>
                    @endforeach
                </div>
                @forelse($grouped as $year => $items)
                    <div class="row mb-2">
                        <div class="col-md-2"><div class="pub-year pt-3">{{ $year }}</div></div>
                        <div class="col-md-10">
                            @foreach($items as $pub)
                                <div class="pub-item">
                                    <div class="d-flex gap-2 mb-1 flex-wrap">
                                        <span class="badge-soft small">{{ $pub->typeLabel() }}</span>
                                        @if($pub->indexing)<span class="badge-soft small text-accent">{{ $pub->indexing }}</span>@endif
                                    </div>
                                    <div class="pub-title">{{ $pub->title }}</div>
                                    <div class="small text-muted mt-1">{!! $pub->apaCitation() !!}</div>
                                    <div class="d-flex gap-3 mt-2 small">
                                        @if($pub->doiUrl())<a href="{{ $pub->doiUrl() }}" target="_blank" rel="noopener"><i class="bi bi-link-45deg"></i> DOI</a>@endif
                                        @if($pub->url)<a href="{{ $pub->url }}" target="_blank" rel="noopener"><i class="bi bi-box-arrow-up-right"></i> {{ __('Tautan') }}</a>@endif
                                        @if($pub->abstract)<a data-bs-toggle="collapse" href="#abs-{{ $pub->id }}" role="button"><i class="bi bi-text-paragraph"></i> {{ __('Abstrak') }}</a>@endif
                                    </div>
                                    @if($pub->abstract)<div class="collapse" id="abs-{{ $pub->id }}"><p class="small text-muted mt-2 mb-0">{{ $pub->abstract }}</p></div>@endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                @empty
                    <p class="text-muted">{{ __('Tidak ada publikasi yang cocok.') }}</p>
                @endforelse
                {{ $publications->links() }}
            </div>
            <aside class="col-lg-4">
                <h2 class="h4 mb-3">{{ __('Penelitian & Proyek') }}</h2>
                @foreach($research as $r)
                    <div class="card-plain h-auto mb-3">
                        <div class="d-flex justify-content-between small text-muted mb-1"><span>{{ __(\App\Models\ResearchProject::STATUSES[$r->status] ?? '') }}</span><span>{{ $r->period() }}</span></div>
                        <h6 class="serif fs-6 fw-semibold">{{ $r->title }}</h6>
                        <p class="small text-muted mb-0">{{ \Illuminate\Support\Str::limit($r->description, 160) }}</p>
                    </div>
                @endforeach
                <div class="social-grid mt-4">
                    @foreach($settings->socialLinks() as $s)
                        @if(in_array($s['key'], ['link_google_scholar', 'link_scopus', 'link_sinta', 'link_orcid', 'link_researchgate']))
                            <a href="{{ $s['url'] }}" target="_blank" rel="noopener"><i class="bi {{ $s['icon'] }}"></i>{{ $s['label'] }}</a>
                        @endif
                    @endforeach
                </div>
            </aside>
        </div>
    </div>
</section>
@endsection
