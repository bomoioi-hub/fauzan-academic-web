@extends('layouts.site')
@section('title', __('Atur Ulang Password'))
@section('noindex', '1')
@section('content')
<div class="auth-wrap">
    <div class="auth-card">
        <h1 class="mb-4">{{ __('Atur Ulang Password') }}</h1>
        <form method="POST" action="{{ route('password.update') }}">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            <div class="mb-3">
                <label class="form-label" for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email', $email) }}" class="form-control @error('email') is-invalid @enderror" required>
                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label class="form-label" for="password">{{ __('Password baru') }}</label>
                <input id="password" type="password" name="password" class="form-control @error('password') is-invalid @enderror" required autocomplete="new-password">
                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-4">
                <label class="form-label" for="password_confirmation">{{ __('Konfirmasi password') }}</label>
                <input id="password_confirmation" type="password" name="password_confirmation" class="form-control" required>
            </div>
            <button class="btn btn-brand w-100">{{ __('Simpan Password') }}</button>
        </form>
    </div>
</div>
@endsection
