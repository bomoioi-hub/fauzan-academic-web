<!doctype html>
<html lang="id">
<head>
    @include('partials.head-assets')
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}?v={{ filemtime(public_path('css/admin.css')) }}">
    <title>@yield('title', 'Dashboard') — Admin {{ $settings->get('site_name') }}</title>
    <meta name="robots" content="noindex, nofollow">
    @stack('head')
</head>
<body class="admin">
@php
    $newMessages = \App\Models\ContactMessage::where('status', 'new')->count();
    $menu = [
        ['Ringkasan', [
            ['admin.dashboard', 'bi-speedometer2', 'Dashboard', 'admin.dashboard'],
        ]],
        ['Konten', [
            ['admin.books.index', 'bi-book', 'E-Book', 'admin.books.*'],
            ['admin.book-categories.index', 'bi-tags', 'Kategori buku', 'admin.book-categories.*'],
            ['admin.posts.index', 'bi-journal-richtext', 'Artikel blog', 'admin.posts.*'],
            ['admin.blog-categories.index', 'bi-folder2', 'Kategori artikel', 'admin.blog-categories.*'],
            ['admin.blog-tags.index', 'bi-hash', 'Tag artikel', 'admin.blog-tags.*'],
            ['admin.publications.index', 'bi-file-earmark-text', 'Publikasi', 'admin.publications.*'],
            ['admin.media-articles.index', 'bi-newspaper', 'Opini di media', 'admin.media-articles.*'],
            ['admin.research.index', 'bi-kanban', 'Penelitian & proyek', 'admin.research.*'],
        ]],
        ['Profil & situs', [
            ['admin.profile.edit', 'bi-person-vcard', 'Profil pemilik', 'admin.profile.*'],
            ['admin.settings.edit', 'bi-sliders', 'Pengaturan website', 'admin.settings.*'],
        ]],
        ['Pengguna', [
            ['admin.members.index', 'bi-people', 'Anggota', 'admin.members.*'],
            ['admin.messages.index', 'bi-envelope', 'Pesan masuk', 'admin.messages.*', $newMessages],
        ]],
        ['Keamanan', [
            ['admin.audit.index', 'bi-activity', 'Audit log', 'admin.audit.*'],
            ['admin.backups.index', 'bi-database-down', 'Backup & restore', 'admin.backups.*'],
            ['admin.security.index', 'bi-shield-check', 'Status keamanan', 'admin.security.*'],
        ]],
    ];
@endphp
<aside class="adm-side" id="admSide">
    <a href="{{ route('admin.dashboard') }}" class="brand text-decoration-none">
        <span class="brand-mark">{{ $settings->get('logo_text', 'FNA') }}</span>
        <span><span class="t1 d-block">Panel admin</span><span class="t2 d-block">{{ auth()->user()->role?->name ?? 'Super Admin' }}</span></span>
    </a>
    <nav>
        @foreach($menu as [$group, $items])
            <div class="grp">{{ $group }}</div>
            @foreach($items as $it)
                <a href="{{ route($it[0]) }}" class="item {{ request()->routeIs($it[3]) ? 'active' : '' }}"><i class="bi {{ $it[1] }}" aria-hidden="true"></i>{{ $it[2] }}@if(!empty($it[4]))<span class="count" aria-label="{{ $it[4] }} baru">{{ $it[4] }}</span>@endif</a>
            @endforeach
        @endforeach
        <div class="grp">Situs</div>
        <a href="{{ route('home') }}" target="_blank" class="item"><i class="bi bi-box-arrow-up-right" aria-hidden="true"></i>Lihat website</a>
    </nav>
</aside>
<div class="adm-backdrop" onclick="document.getElementById('admSide').classList.remove('open')"></div>
<div class="adm-main">
    <header class="adm-top">
        <button class="btn btn-ghost d-lg-none px-2" onclick="document.getElementById('admSide').classList.toggle('open')" aria-label="Menu"><i class="bi bi-list fs-4"></i></button>
        <div class="small text-muted d-none d-md-block">@yield('breadcrumb')</div>
        <div class="ms-auto dropdown">
            <a href="#" class="d-flex align-items-center gap-2 text-body dropdown-toggle text-decoration-none" data-bs-toggle="dropdown">
                @include('partials.avatar', ['u' => auth()->user(), 'class' => ''])
                <span class="small fw-medium d-none d-sm-inline">{{ auth()->user()->name }}</span>
            </a>
            <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                <li><a class="dropdown-item" href="{{ route('member.profile') }}"><i class="bi bi-person me-2"></i>Profil Akun &amp; Password</a></li>
                <li><a class="dropdown-item" href="{{ route('member.dashboard', ['as_member' => 1]) }}"><i class="bi bi-book me-2"></i>Tampilan Anggota</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><form method="POST" action="{{ route('logout') }}">@csrf<button class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-2"></i>Keluar</button></form></li>
            </ul>
        </div>
    </header>
    @include('partials.flash')
    <main class="adm-content">
        @if($errors->any())
            <div class="alert alert-danger small"><i class="bi bi-exclamation-triangle me-2"></i>Periksa kembali isian Anda: {{ $errors->first() }}</div>
        @endif
        @yield('content')
    </main>
</div>
<script src="{{ asset('vendor/bootstrap/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('js/app.js') }}?v={{ filemtime(public_path('js/app.js')) }}"></script>
@stack('scripts')
</body>
</html>
