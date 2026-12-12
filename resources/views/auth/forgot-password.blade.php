@extends('layouts.site')
@section('title', __('Lupa Password'))
@section('noindex', '1')
@section('content')
<div class="auth-wrap">
    <div class="auth-card">
        <h1 class="mb-1">{{ __('Lupa Password') }}</h1>
        <p class="text-muted small mb-4">{{ __('Masukkan email akun Anda. Kami akan mengirim tautan untuk mengatur ulang password.') }}</p>
        @if (session('success'))<div class="alert alert-success small">{{ session('success') }}</div>@endif
        <form method="POST" action="{{ route('password.email') }}">
            @csrf
            <div class="mb-4">
                <label class="form-label" for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" required autofocus>
                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <button class="btn btn-brand w-100">{{ __('Kirim Tautan Reset') }}</button>
        </form>
        <p class="small text-center mt-4 mb-0"><a href="{{ route('login') }}"><i class="bi bi-arrow-left"></i> {{ __('Kembali ke halaman masuk') }}</a></p>
    </div>
</div>
@endsection
