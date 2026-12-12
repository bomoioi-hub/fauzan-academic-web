@extends('layouts.site')
@section('title', __('Tentang Saya'))
@section('description', profile_l($profile, 'short_bio'))
@section('content')
<header class="page-header">
    <div class="container">
        <nav aria-label="breadcrumb"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="{{ route('home') }}">{{ __('Beranda') }}</a></li><li class="breadcrumb-item active">{{ __('Tentang') }}</li></ol></nav>
        <h1>{{ __('Tentang Saya') }}</h1>
        <p class="lead-serif mb-0">{{ profile_l($profile, 'headline') }}</p>
    </div>
</header>

<section class="section">
    <div class="container">
        <div class="row g-5">
            <aside class="col-lg-4">
                <div class="position-sticky" style="top: 96px">
                    <div class="hero-photo mx-auto mb-4" style="max-width: 300px">
                        <div class="frame">
                            @if($profile->photoUrl())<img src="{{ $profile->photoUrl() }}" alt="{{ __('Foto :name', ['name' => $profile->full_name]) }}">@else<div class="photo-ph">{{ $settings->get('logo_text', 'FNA') }}</div>@endif
                        </div>
                    </div>
                    <h2 class="h4 mb-1 mt-5">{{ $profile->displayName() }}</h2>
                    <p class="text-muted mb-1">{{ profile_l($profile, 'position') }}</p>
                    <p class="small text-muted">{{ $profile->department }}@if($profile->department && $profile->institution), @endif{{ $profile->institution }}</p>
                    @if($profile->cv_path)
                        <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($profile->cv_path) }}" class="btn btn-brand btn-sm mb-3" target="_blank"><i class="bi bi-file-earmark-person me-2"></i>{{ __('Unduh CV') }}</a>
                    @endif
                    <div class="social-grid mt-2">
                        @foreach($settings->socialLinks() as $s)
                            <a href="{{ $s['url'] }}" target="_blank" rel="noopener"><i class="bi {{ $s['icon'] }}"></i>{{ $s['label'] }}</a>
                        @endforeach
                    </div>
                </div>
            </aside>
            <div class="col-lg-8">
                <span class="small-caps">{{ __('Biografi') }}</span>
                <div class="article-body mt-3">{!! profile_l($profile, 'biography') !!}</div>

                @php $interests = array_values(array_filter(array_map('trim', preg_split('/\r?\n|,/', (string) profile_l($profile, 'research_interests'))))); @endphp
                @if($interests)
                <h3 class="h4 mt-5 mb-3">{{ __('Bidang Penelitian & Keahlian') }}</h3>
                <div class="mb-4">@foreach($interests as $i)<span class="interest-chip">{{ $i }}</span>@endforeach</div>
                <div class="row">
                    @foreach($profile->skills as $skill)
                        <div class="col-md-6"><div class="skill" style="--w: {{ $skill->level }}%"><div class="d-flex justify-content-between small"><span>@if($skill->icon)<i class="bi {{ $skill->icon }} me-2 text-muted"></i>@endif{{ $skill->name }}</span><span class="text-muted">{{ $skill->level }}%</span></div><div class="bar"><span></span></div></div></div>
                    @endforeach
                </div>
                @endif

                <div class="row g-5 mt-1">
                    <div class="col-md-6">
                        <h3 class="h4 mb-4">{{ __('Perjalanan Akademik') }}</h3>
                        <div class="timeline">
                            @forelse($profile->educations as $edu)
                                <div class="timeline-item">
                                    <div class="period">{{ $edu->degree }}@if($edu->start_year || $edu->end_year) · {{ $edu->start_year }}{{ $edu->start_year && $edu->end_year ? '–' : '' }}{{ $edu->end_year }}@endif</div>
                                    <h5>{{ $edu->major }}</h5>
                                    <div class="small text-muted">{{ $edu->institution }}@if($edu->location), {{ $edu->location }}@endif</div>
                                    @if($edu->thesis_title)<div class="small fst-italic mt-1">“{{ $edu->thesis_title }}”</div>@endif
                                </div>
                            @empty <p class="text-muted small">{{ __('Belum ada data.') }}</p> @endforelse
                        </div>
                    </div>
                    <div class="col-md-6">
                        <h3 class="h4 mb-4">{{ __('Pengalaman') }}</h3>
                        <div class="timeline">
                            @forelse($profile->experiences as $exp)
                                <div class="timeline-item">
                                    <div class="period">{{ $exp->period() }} · {{ __(\App\Models\Experience::TYPES[$exp->type] ?? '') }}</div>
                                    <h5>{{ $exp->title }}</h5>
                                    <div class="small text-muted">{{ $exp->organization }}</div>
                                    @if($exp->description)<p class="small mt-1 mb-0">{{ $exp->description }}</p>@endif
                                </div>
                            @empty <p class="text-muted small">{{ __('Belum ada data.') }}</p> @endforelse
                        </div>
                    </div>
                </div>

                @if($research->isNotEmpty())
                <h3 class="h4 mt-5 mb-4">{{ __('Penelitian & Proyek') }}</h3>
                <div class="row g-3">
                    @foreach($research as $r)
                        <div class="col-md-6"><div class="card-plain">
                            <div class="d-flex justify-content-between small text-muted mb-1"><span>{{ __(\App\Models\ResearchProject::KINDS[$r->kind] ?? '') }} · {{ __(\App\Models\ResearchProject::STATUSES[$r->status] ?? '') }}</span><span>{{ $r->period() }}</span></div>
                            <h6 class="serif fs-5">{{ $r->title }}</h6>
                            @if($r->role || $r->funder)<div class="small text-muted mb-2">{{ $r->role }}@if($r->role && $r->funder) · @endif{{ $r->funder }}</div>@endif
                            <p class="small mb-0">{{ $r->description }}</p>
                            @if($r->url)<a href="{{ $r->url }}" target="_blank" rel="noopener" class="small fw-semibold">{{ __('Selengkapnya') }} <i class="bi bi-box-arrow-up-right"></i></a>@endif
                        </div></div>
                    @endforeach
                </div>
                @endif

                @if($profile->activities->isNotEmpty())
                <h3 class="h4 mt-5 mb-4">{{ __('Aktivitas Profesional') }}</h3>
                @foreach($profile->activities as $a)
                    <div class="pub-item">
                        <div class="small text-muted">{{ $a->activity_date ? tgl($a->activity_date) : '' }}@if($a->organizer) · {{ $a->organizer }}@endif</div>
                        <div class="fw-semibold">{{ $a->title }}@if($a->role) <span class="badge-soft small ms-1">{{ $a->role }}</span>@endif</div>
                        @if($a->description)<div class="small text-muted">{{ $a->description }}</div>@endif
                        @if($a->url)<a href="{{ $a->url }}" class="small" target="_blank" rel="noopener">{{ __('Tautan') }} <i class="bi bi-box-arrow-up-right"></i></a>@endif
                    </div>
                @endforeach
                @endif
            </div>
        </div>
    </div>
</section>
@endsection
