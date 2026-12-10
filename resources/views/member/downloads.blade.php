@extends('layouts.member')
@section('title', 'Riwayat Unduhan')
@section('member')
<h1 class="h3 mb-4">Riwayat Unduhan</h1>
<div class="card-plain p-0">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light small"><tr><th>Buku</th><th>Waktu unduh</th><th>Alamat IP</th><th></th></tr></thead>
            <tbody>
            @forelse($items as $d)
                <tr>
                    <td class="fw-medium">{{ $d->book->title ?? 'Buku dihapus' }}</td>
                    <td class="small">{{ tgl($d->created_at, 'j F Y H:i') }}</td>
                    <td class="small text-muted">{{ $d->ip_address }}</td>
                    <td class="text-end">@if($d->book && ! $d->book->trashed())<a href="{{ route('books.show', $d->book) }}" class="btn btn-ghost btn-sm">Detail</a>@endif</td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-center text-muted py-5">Belum ada unduhan.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-4">{{ $items->links() }}</div>
@endsection
