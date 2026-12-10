@extends('layouts.member')
@section('title', 'Perpustakaan Saya')
@section('member')
<h1 class="h2 mb-1">Halo, {{ \Illuminate\Support\Str::before($user->name, ' ') ?: $user->name }} 👋</h1>
<p class="text-muted">Selamat datang di perpustakaan pribadi Anda.</p>

<div class="row g-3 mb-4">
    <div class="col-4"><div class="stat-card"><div class="num">{{ $counts['read'] }}</div><div class="lbl">Buku dibaca</div></div></div>
    <div class="col-4"><div class="stat-card"><div class="num">{{ $counts['favorites'] }}</div><div class="lbl">Favorit</div></div></div>
    <div class="col-4"><div class="stat-card"><div class="num">{{ $counts['downloads'] }}</div><div class="lbl">Unduhan</div></div></div>
</div>

@if($lastRead)
<div class="card-plain mb-4">
    <div class="row g-4 align-items-center">
        <div class="col-3 col-md-2"><div class="book-cover">@if($lastRead->book->coverUrl())<img src="{{ $lastRead->book->coverUrl() }}" alt="">@else<div class="no-cover small">{{ $lastRead->book->title }}</div>@endif</div></div>
        <div class="col-9 col-md-10">
            <span class="small-caps">Terakhir Dibaca</span>
            <h2 class="h4 mt-1 mb-1">{{ $lastRead->book->title }}</h2>
            <p class="small text-muted mb-2">Halaman {{ $lastRead->last_page }}@if($lastRead->total_pages) dari {{ $lastRead->total_pages }}@endif · {{ $lastRead->last_read_at?->diffForHumans() }}</p>
            @if($lastRead->total_pages)<div class="progress progress-thin mb-3" style="max-width: 360px"><div class="progress-bar" style="width: {{ $lastRead->progress() }}%"></div></div>@endif
            <a href="{{ route('reader.show', $lastRead->book) }}" class="btn btn-brand btn-sm"><i class="bi bi-book-half me-2"></i>Lanjutkan Membaca</a>
        </div>
    </div>
</div>
@else
<div class="card-plain mb-4 text-center py-5">
    <i class="bi bi-book fs-1 text-muted"></i>
    <p class="mt-3 mb-3">Anda belum membaca buku apa pun.</p>
    <a href="{{ route('books.index') }}" class="btn btn-brand btn-sm">Jelajahi Koleksi</a>
</div>
@endif

@if($recent->count() > 1)
<h2 class="h5 mb-3">Riwayat Baca Terbaru</h2>
<div class="row g-4 mb-4">
    @foreach($recent->skip(1) as $h)
        <div class="col-4 col-md-3"><x-book-card :book="$h->book->load('categories')" /><div class="progress progress-thin mt-2"><div class="progress-bar" style="width: {{ $h->progress() }}%"></div></div></div>
    @endforeach
</div>
@endif

@if($favorites->isNotEmpty())
<div class="d-flex justify-content-between align-items-center mb-3"><h2 class="h5 mb-0">Favorit</h2><a href="{{ route('member.favorites') }}" class="small">Lihat semua</a></div>
<div class="row g-4 mb-4">@foreach($favorites as $b)<div class="col-4 col-md-3"><x-book-card :book="$b->load('categories')" /></div>@endforeach</div>
@endif

@if($recommended->isNotEmpty())
<h2 class="h5 mb-3">Rekomendasi untuk Anda</h2>
<div class="row g-4">@foreach($recommended as $b)<div class="col-4 col-md-3"><x-book-card :book="$b->load('categories')" /></div>@endforeach</div>
@endif
@endsection
