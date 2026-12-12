@extends('layouts.member')
@section('title', __('Buku Favorit'))
@section('member')
<h1 class="h3 mb-4">{{ __('Buku Favorit') }}</h1>
<div class="row g-4">
    @forelse($books as $book)
        <div class="col-6 col-md-4 col-xl-3">
            <x-book-card :book="$book" />
            <form method="POST" action="{{ route('member.favorites.toggle', $book) }}" class="mt-2">@csrf<button class="btn btn-ghost btn-sm px-0 text-danger"><i class="bi bi-heartbreak me-1"></i>{{ __('Hapus dari favorit') }}</button></form>
        </div>
    @empty
        <div class="col-12"><div class="card-plain text-center py-5"><i class="bi bi-heart fs-1 text-muted"></i><p class="mt-3 mb-0">{{ __('Belum ada buku favorit. Tekan tombol “Tambah ke Favorit” di halaman detail buku.') }}</p></div></div>
    @endforelse
</div>
<div class="mt-4">{{ $books->links() }}</div>
@endsection
