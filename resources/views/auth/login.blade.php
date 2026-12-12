@extends('layouts.site')
@section('title', __('Masuk'))
@section('noindex', '1')
@section('content')
<div class="auth-wrap">
    <div class="auth-card">
        <span class="small-caps">{{ __('Anggota') }}</span>
        <h1 class="mt-1 mb-1">{{ __('Masuk') }}</h1>
        <p class="text-muted small mb-4">{{ __('Masuk untuk membaca e-book dan melanjutkan bacaan Anda.') }}</p>
        @if (session('success'))<div class="alert alert-success small">{{ session('success') }}</div>@endif
        <form method="POST" action="{{ route('login') }}" novalidate>
            @csrf
            <div class="mb-3">
                <label class="form-label" for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" required autofocus autocomplete="username">
                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <div class="d-flex justify-content-between"><label class="form-label" for="password">Password</label><a href="{{ route('password.request') }}" class="small">{{ __('Lupa password?') }}</a></div>
                <input id="password" type="password" name="password" class="form-control @error('password') is-invalid @enderror" required autocomplete="current-password">
                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="form-check mb-4"><input class="form-check-input" type="checkbox" name="remember" id="remember"><label class="form-check-label small" for="remember">{{ __('Ingat saya') }}</label></div>
            <button class="btn btn-brand w-100">{{ __('Masuk') }}</button>
        </form>
        @if($settings->bool('registration_open', true))
            <p class="small text-center text-muted mt-4 mb-0">{{ __('Belum punya akun?') }} <a href="{{ route('register') }}" class="fw-semibold">{{ __('Daftar gratis') }}</a></p>
        @endif
    </div>
</div>
@endsection
