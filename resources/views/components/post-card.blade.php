@props(['post'])
<article class="post-card h-100">
    <a href="{{ route('blog.show', $post) }}" class="thumb d-block">
        @if($post->imageUrl())
            <img src="{{ $post->imageUrl() }}" alt="{{ $post->title }}" loading="lazy" decoding="async">
        @else
            <div class="ph"><i class="bi bi-journal-text"></i></div>
        @endif
    </a>
    <div class="post-meta mt-3">
        @if($post->category)<a href="{{ route('blog.index', ['category' => $post->category->slug]) }}" class="small-caps">{{ $post->category->name }}</a>@endif
    </div>
    <h3><a href="{{ route('blog.show', $post) }}">{{ $post->title }}</a></h3>
    <p class="text-muted mb-2" style="font-size:.95rem">{{ \Illuminate\Support\Str::limit($post->excerpt, 140) }}</p>
    <div class="post-meta"><span><i class="bi bi-calendar3 me-1"></i>{{ tgl($post->published_at) }}</span><span><i class="bi bi-clock me-1"></i>{{ __(':n menit baca', ['n' => $post->reading_minutes]) }}</span></div>
</article>
