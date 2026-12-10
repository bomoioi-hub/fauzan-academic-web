@extends('layouts.site')
@section('title', 'Verifikasi Email')
@section('noindex', '1')
@section('content')
<div class="auth-wrap">
    <div class="auth-card text-center">
        <div class="mb-3"><i class="bi bi-envelope-check fs-1 text-accent"></i></div>
        <h1 class="h3 mb-2">Verifikasi Email Anda</h1>
        <p class="text-muted small">Kami telah mengirim tautan verifikasi ke <strong>{{ auth()->user()->email }}</strong>. Klik tautan tersebut untuk mulai membaca e-book. Periksa juga folder spam.</p>
        @if (session('success'))<div class="alert alert-success small">{{ session('success') }}</div>@endif
        <form method="POST" action="{{ route('verification.send') }}" class="mt-4">@csrf<button class="btn btn-brand w-100">Kirim Ulang Tautan</button></form>
        <div class="d-flex justify-content-between mt-3 small">
            <a href="{{ route('member.profile') }}">Ubah email</a>
            <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn btn-link btn-sm p-0 text-danger">Keluar</button></form>
        </div>
    </div>
</div>
@endsection
