@extends('layouts.site')
@section('noindex', '1')
@section('content')
<section class="section-sm bg-paper" style="min-height: 70vh">
    <div class="container">
        @if(! auth()->user()->hasVerifiedEmail() && $settings->bool('require_email_verification', true))
            <div class="alert alert-warning d-flex justify-content-between align-items-center flex-wrap gap-2">
                <span><i class="bi bi-envelope-exclamation me-2"></i>{{ __('Email Anda belum diverifikasi. Verifikasi untuk membaca e-book.') }}</span>
                <form method="POST" action="{{ route('verification.send') }}">@csrf<button class="btn btn-sm btn-brand">{{ __('Kirim ulang tautan') }}</button></form>
            </div>
        @endif
        <div class="row g-4">
            <aside class="col-lg-3">
                <div class="card-plain">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        @include('partials.avatar', ['u' => auth()->user(), 'class' => ''])
                        <div class="lh-sm"><div class="fw-semibold">{{ auth()->user()->name }}</div><div class="small text-muted">{{ auth()->user()->role->name ?? 'Member' }}</div></div>
                    </div>
                    <nav class="nav flex-column member-nav gap-1">
                        <a class="nav-link {{ request()->routeIs('member.dashboard') ? 'active' : '' }}" href="{{ route('member.dashboard', auth()->user()->isSuperAdmin() ? ['as_member' => 1] : []) }}"><i class="bi bi-grid"></i>Dashboard</a>
                        <a class="nav-link {{ request()->routeIs('member.favorites') ? 'active' : '' }}" href="{{ route('member.favorites') }}"><i class="bi bi-heart"></i>{{ __('Buku Favorit') }}</a>
                        <a class="nav-link {{ request()->routeIs('member.history') ? 'active' : '' }}" href="{{ route('member.history') }}"><i class="bi bi-clock-history"></i>{{ __('Riwayat Baca') }}</a>
                        <a class="nav-link {{ request()->routeIs('member.downloads') ? 'active' : '' }}" href="{{ route('member.downloads') }}"><i class="bi bi-download"></i>{{ __('Riwayat Unduhan') }}</a>
                        <a class="nav-link {{ request()->routeIs('member.profile') ? 'active' : '' }}" href="{{ route('member.profile') }}"><i class="bi bi-person-gear"></i>{{ __('Profil & Password') }}</a>
                        <a class="nav-link" href="{{ route('books.index') }}"><i class="bi bi-collection"></i>{{ __('Jelajahi Buku') }}</a>
                    </nav>
                </div>
            </aside>
            <div class="col-lg-9">@yield('member')</div>
        </div>
    </div>
</section>
@endsection
