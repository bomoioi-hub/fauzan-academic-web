<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    @include('partials.head-assets')
    @include('partials.seo', ['title' => $__env->yieldContent('title') ?: null, 'description' => $__env->yieldContent('description') ?: null, 'image' => $__env->yieldContent('og_image') ?: null, 'ogType' => $__env->yieldContent('og_type') ?: 'website', 'noindex' => $__env->yieldContent('noindex')])
    @stack('head')
</head>
<body>
<a class="visually-hidden-focusable position-absolute p-2" href="#main">{{ __('Lewati ke konten') }}</a>
<nav class="navbar navbar-expand-lg site-nav sticky-top py-2">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">@include('partials.brand')</a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Menu">
            <i class="bi bi-list fs-2"></i>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav mx-auto">
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">{{ __('Beranda') }}</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">{{ __('Tentang') }}</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('books.*') ? 'active' : '' }}" href="{{ route('books.index') }}">E-Book</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('publications.*') ? 'active' : '' }}" href="{{ route('publications.index') }}">{{ __('Publikasi') }}</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('opinions.*') ? 'active' : '' }}" href="{{ route('opinions.index') }}">{{ __('Opini') }}</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('blog.*') ? 'active' : '' }}" href="{{ route('blog.index') }}">Blog</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}">{{ __('Kontak') }}</a></li>
            </ul>
            <div class="d-flex align-items-center gap-2 mt-3 mt-lg-0">
                <div class="lang-switch me-lg-2" role="group" aria-label="{{ __('Pilih bahasa') }}">
                    <a href="{{ lang_url('id') }}" hreflang="id" lang="id" class="{{ app()->getLocale() === 'id' ? 'active' : '' }}" @if(app()->getLocale() === 'id') aria-current="true" @endif title="Bahasa Indonesia">ID</a>
                    <a href="{{ lang_url('en') }}" hreflang="en" lang="en" class="{{ app()->getLocale() === 'en' ? 'active' : '' }}" @if(app()->getLocale() === 'en') aria-current="true" @endif title="English">EN</a>
                </div>
                @auth
                    <div class="dropdown">
                        <a href="#" class="d-flex align-items-center gap-2 text-decoration-none text-body dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                            @include('partials.avatar', ['u' => auth()->user(), 'class' => ''])
                            <span class="small fw-medium d-lg-none d-xl-inline">{{ \Illuminate\Support\Str::limit(auth()->user()->name, 18) }}</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                            @if(auth()->user()->isSuperAdmin())
                                <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2 me-2"></i>{{ __('Dashboard Admin') }}</a></li>
                            @endif
                            <li><a class="dropdown-item" href="{{ route('member.dashboard', auth()->user()->isSuperAdmin() ? ['as_member' => 1] : []) }}"><i class="bi bi-book me-2"></i>{{ __('Perpustakaan Saya') }}</a></li>
                            <li><a class="dropdown-item" href="{{ route('member.profile') }}"><i class="bi bi-person me-2"></i>{{ __('Profil Akun') }}</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><form method="POST" action="{{ route('logout') }}">@csrf<button class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-2"></i>{{ __('Keluar') }}</button></form></li>
                        </ul>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="btn btn-ghost btn-sm">{{ __('Masuk') }}</a>
                    @if($settings->bool('registration_open', true))
                        <a href="{{ route('register') }}" class="btn btn-brand btn-sm">{{ __('Daftar Anggota') }}</a>
                    @endif
                @endauth
            </div>
        </div>
    </div>
</nav>

@include('partials.flash')

<main id="main">
    @yield('content')
</main>

<footer class="site-footer">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-5">
                <div class="brand mb-2">{{ $settings->get('site_name') }}</div>
                <p class="mb-3" style="max-width: 420px">{{ setting_l('site_tagline') }}</p>
                <div class="social">
                    @foreach($settings->socialLinks() as $s)
                        <a href="{{ $s['url'] }}" target="_blank" rel="noopener" title="{{ $s['label'] }}" aria-label="{{ $s['label'] }}"><i class="bi {{ $s['icon'] }}"></i></a>
                    @endforeach
                </div>
            </div>
            <div class="col-6 col-lg-2">
                <h6>{{ __('Jelajahi') }}</h6>
                <ul class="list-unstyled d-grid gap-2">
                    <li><a href="{{ route('about') }}">{{ __('Tentang Saya') }}</a></li>
                    <li><a href="{{ route('books.index') }}">E-Book</a></li>
                    <li><a href="{{ route('publications.index') }}">{{ __('Publikasi') }}</a></li>
                    <li><a href="{{ route('opinions.index') }}">{{ __('Opini di Media') }}</a></li>
                    <li><a href="{{ route('blog.index') }}">Blog</a></li>
                </ul>
            </div>
            <div class="col-6 col-lg-2">
                <h6>{{ __('Anggota') }}</h6>
                <ul class="list-unstyled d-grid gap-2">
                    @auth
                        <li><a href="{{ route('member.dashboard') }}">{{ __('Perpustakaan Saya') }}</a></li>
                        <li><a href="{{ route('member.favorites') }}">{{ __('Favorit') }}</a></li>
                    @else
                        <li><a href="{{ route('login') }}">{{ __('Masuk') }}</a></li>
                        <li><a href="{{ route('register') }}">{{ __('Daftar') }}</a></li>
                    @endauth
                    <li><a href="{{ route('privacy') }}">{{ __('Kebijakan Privasi') }}</a></li>
                </ul>
            </div>
            <div class="col-lg-3">
                <h6>{{ __('Kontak') }}</h6>
                @if($settings->get('contact_email'))<p class="mb-1"><i class="bi bi-envelope me-2"></i><a href="mailto:{{ $settings->get('contact_email') }}">{{ $settings->get('contact_email') }}</a></p>@endif
                @if($settings->get('contact_address'))<p class="mb-0 small"><i class="bi bi-geo-alt me-2"></i>{{ $settings->get('contact_address') }}</p>@endif
            </div>
        </div>
        <div class="bottom d-flex flex-column flex-md-row justify-content-between gap-2">
            <span>&copy; {{ date('Y') }} {{ $settings->get('site_name') }}. {{ setting_l('footer_text') }}</span>
            <a href="{{ route('sitemap') }}">Sitemap</a>
        </div>
    </div>
</footer>

<script src="{{ asset('vendor/bootstrap/bootstrap.bundle.min.js') }}" defer></script>
<script src="{{ asset('js/app.js') }}?v={{ filemtime(public_path('js/app.js')) }}" defer></script>
@stack('scripts')
</body>
</html>
