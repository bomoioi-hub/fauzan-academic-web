@extends('layouts.member')
@section('title', __('Riwayat Baca'))
@section('member')
<h1 class="h3 mb-4">{{ __('Riwayat Baca') }}</h1>
<div class="card-plain p-0">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light small"><tr><th>{{ __('Buku') }}</th><th>{{ __('Halaman terakhir') }}</th><th>{{ __('Progres') }}</th><th>{{ __('Dibaca') }}</th><th>{{ __('Terakhir') }}</th><th></th></tr></thead>
            <tbody>
            @forelse($items as $h)
                <tr>
                    <td class="fw-medium">{{ $h->book->title ?? __('Buku dihapus') }}</td>
                    <td>{{ $h->last_page }}@if($h->total_pages) / {{ $h->total_pages }}@endif</td>
                    <td style="min-width: 120px"><div class="progress progress-thin"><div class="progress-bar" style="width: {{ $h->progress() }}%"></div></div><span class="small text-muted">{{ $h->progress() }}%</span></td>
                    <td>{{ $h->read_count }}×</td>
                    <td class="small text-muted">{{ $h->last_read_at ? tgl($h->last_read_at, 'j M Y H:i') : '-' }}</td>
                    <td class="text-end">@if($h->book && ! $h->book->trashed())<a href="{{ route('reader.show', $h->book) }}" class="btn btn-brand btn-sm">{{ __('Lanjutkan') }}</a>@endif</td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted py-5">{{ __('Belum ada riwayat baca.') }}</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-4">{{ $items->links() }}</div>
@endsection
