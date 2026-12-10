<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\BookCategory;
use App\Services\BookAccessService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q'));
        $cat = $request->query('category');
        $sort = $request->query('sort', 'newest');

        $books = Book::published()->with('categories')
            ->when($q !== '', fn ($x) => $x->where(fn ($w) => $w->where('title', 'like', "%{$q}%")->orWhere('subtitle', 'like', "%{$q}%")->orWhere('author', 'like', "%{$q}%")->orWhere('excerpt', 'like', "%{$q}%")))
            ->when($cat, fn ($x) => $x->whereHas('categories', fn ($c) => $c->where('slug', $cat)))
            ->when($request->boolean('featured'), fn ($x) => $x->where('is_featured', true));

        match ($sort) {
            'oldest' => $books->orderBy('published_year')->orderBy('id'),
            'title' => $books->orderBy('title'),
            'popular' => $books->orderByDesc('views'),
            default => $books->orderByDesc('published_year')->orderByDesc('id'),
        };

        return view('site.books.index', [
            'books' => $books->paginate(12)->withQueryString(),
            'categories' => BookCategory::withCount(['books' => fn ($b) => $b->published()])->orderBy('sort_order')->get(),
            'featured' => $q === '' && ! $cat ? Book::published()->where('is_featured', true)->latest('published_year')->take(3)->get() : collect(),
            'q' => $q, 'cat' => $cat, 'sort' => $sort,
        ]);
    }

    public function show(Request $request, Book $book, BookAccessService $access)
    {
        abort_unless($book->status === 'published' || $request->user()?->isSuperAdmin(), 404);
        $book->load('categories');
        $book->increment('views');

        $user = $request->user();
        $related = Book::published()->whereKeyNot($book->id)
            ->whereHas('categories', fn ($c) => $c->whereIn('book_categories.id', $book->categories->pluck('id')))
            ->take(4)->get();
        if ($related->count() < 4) {
            $related = $related->merge(Book::published()->whereKeyNot($book->id)->whereNotIn('id', $related->pluck('id'))->latest()->take(4 - $related->count())->get());
        }

        return view('site.books.show', [
            'book' => $book,
            'related' => $related,
            'denyReason' => $access->denyReadReason($user, $book),
            'canDownload' => $access->canDownload($user, $book),
            'isFavorite' => $user ? $user->bookmarks()->where('book_id', $book->id)->exists() : false,
            'history' => $user ? $user->readingHistories()->where('book_id', $book->id)->first() : null,
            'hasPreview' => $book->preview_path && Storage::disk('private')->exists($book->preview_path),
        ]);
    }

    /** Pratinjau terbatas (N halaman pertama) untuk pengunjung yang belum login. */
    public function preview(Book $book)
    {
        abort_unless($book->status === 'published' && $book->preview_path && Storage::disk('private')->exists($book->preview_path), 404);

        if (request()->query('raw')) {
            return response()->file(Storage::disk('private')->path($book->preview_path), [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'inline; filename="preview.pdf"',
                'Cache-Control' => 'private, no-store, max-age=0',
                'X-Robots-Tag' => 'noindex',
            ]);
        }
        return view('member.reader', [
            'book' => $book,
            'streamUrl' => route('books.preview', [$book, 'raw' => 1]),
            'startPage' => 1,
            'isPreview' => true,
            'canDownload' => false,
        ]);
    }
}
