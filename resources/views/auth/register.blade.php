@extends('layouts.site')
@section('title', 'Daftar Anggota')
@section('noindex', '1')
@section('content')
<div class="auth-wrap">
    <div class="auth-card" style="max-width: 480px">
        <span class="small-caps">Keanggotaan Gratis</span>
        <h1 class="mt-1 mb-1">Daftar Anggota</h1>
        <p class="text-muted small mb-4">Buat akun untuk membaca koleksi e-book, menyimpan favorit, dan melanjutkan bacaan dari halaman terakhir.</p>
        <form method="POST" action="{{ route('register') }}" novalidate>
            @csrf
            <div class="d-none" aria-hidden="true"><input type="text" name="website" tabindex="-1" autocomplete="off"></div>
            <div class="mb-3">
                <label class="form-label" for="name">Nama lengkap</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" required autofocus autocomplete="name">
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label class="form-label" for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" required autocomplete="email">
                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="row g-3 mb-3">
                <div class="col-sm-6">
                    <label class="form-label" for="password">Password</label>
                    <input id="password" type="password" name="password" class="form-control @error('password') is-invalid @enderror" required autocomplete="new-password">
                </div>
                <div class="col-sm-6">
                    <label class="form-label" for="password_confirmation">Konfirmasi</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" class="form-control" required autocomplete="new-password">
                </div>
                @error('password')<div class="col-12"><div class="text-danger small">{{ $message }}</div></div>@enderror
                <div class="col-12"><div class="form-text">Minimal 8 karakter, memuat huruf besar, huruf kecil, dan angka.</div></div>
            </div>
            <div class="form-check mb-4">
                <input class="form-check-input @error('privacy') is-invalid @enderror" type="checkbox" name="privacy" id="privacy" value="1" @checked(old('privacy'))>
                <label class="form-check-label small" for="privacy">Saya menyetujui <a href="{{ route('privacy') }}" target="_blank">kebijakan privasi</a> dan tidak akan menyebarluaskan berkas buku tanpa izin.</label>
                @error('privacy')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <button class="btn btn-brand w-100">Buat Akun</button>
        </form>
        <p class="small text-center text-muted mt-4 mb-0">Sudah punya akun? <a href="{{ route('login') }}" class="fw-semibold">Masuk</a></p>
    </div>
</div>
@endsection
