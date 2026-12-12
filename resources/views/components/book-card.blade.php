@props(['book', 'dark' => false])
<a href="{{ route('books.show', $book) }}" class="book-card">
    <div class="book-cover">
        @if($book->is_featured)<span class="book-badge gold">{{ __('Unggulan') }}</span>@elseif($book->availability !== 'available')<span class="book-badge">{{ $book->availabilityLabel() }}</span>@endif
        @if($book->coverUrl())
            <img src="{{ $book->coverUrl() }}" alt="{{ __('Sampul :title', ['title' => $book->title]) }}" loading="lazy" decoding="async">
        @else
            <div class="no-cover">{{ $book->title }}<small>{{ $book->author }}</small></div>
        @endif
    </div>
    <div class="book-title">{{ $book->title }}</div>
    <div class="book-meta">
        {{ $book->categories->pluck('name')->join(', ') ?: 'E-Book' }}@if($book->published_year) · {{ $book->published_year }}@endif
    </div>
</a>
