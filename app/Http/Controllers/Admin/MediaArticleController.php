<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MediaArticle;
use App\Services\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Validation\Rule;

class MediaArticleController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q'));
        return view('admin.media-articles.index', [
            'items' => MediaArticle::when($q !== '', fn ($x) => $x->where(fn ($w) => $w->where('title', 'like', "%{$q}%")->orWhere('outlet', 'like', "%{$q}%")))
                ->when($request->query('topic'), fn ($x, $t) => $x->where('topic', $t))
                ->orderByDesc('published_at')->paginate(20)->withQueryString(),
            'q' => $q,
        ]);
    }

    public function create() { return view('admin.media-articles.form', ['item' => new MediaArticle(['topic' => 'technology', 'published_at' => now()])]); }
    public function edit(MediaArticle $media_article) { return view('admin.media-articles.form', ['item' => $media_article]); }

    public function store(Request $request)
    {
        $item = MediaArticle::create($this->validated($request));
        AuditLogger::log('media_article.created', 'Menambah artikel opini: ' . $item->title, $item);
        Cache::forget('sitemap.xml');
        return redirect()->route('admin.media-articles.index')->with('success', 'Artikel opini ditambahkan.');
    }

    public function update(Request $request, MediaArticle $media_article)
    {
        $media_article->update($this->validated($request, $media_article));
        AuditLogger::log('media_article.updated', 'Memperbarui artikel opini: ' . $media_article->title, $media_article);
        Cache::forget('sitemap.xml');
        return redirect()->route('admin.media-articles.index')->with('success', 'Artikel opini diperbarui.');
    }

    public function destroy(MediaArticle $media_article)
    {
        $media_article->delete();
        AuditLogger::log('media_article.deleted', 'Menghapus artikel opini: ' . $media_article->title, $media_article);
        Cache::forget('sitemap.xml');
        return back()->with('success', 'Artikel opini dihapus.');
    }

    private function validated(Request $request, ?MediaArticle $current = null): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:500'],
            'outlet' => ['required', 'string', 'max:150'],
            'published_at' => ['required', 'date', 'before_or_equal:today'],
            // URL unik (termasuk yang sudah dihapus lunak) agar artikel yang sama tidak tercatat dua kali.
            'url' => ['required', 'url:http,https', 'max:500', Rule::unique('media_articles', 'url')->ignore($current?->id)],
            'co_authors' => ['nullable', 'string', 'max:191'],
            'topic' => ['required', Rule::in(array_keys(MediaArticle::TOPICS))],
            'summary' => ['nullable', 'string', 'max:1000'],
            'is_featured' => ['nullable', 'boolean'],
        ], ['url.unique' => 'Artikel dengan tautan ini sudah tercatat.']);
        $data['is_featured'] = $request->boolean('is_featured');
        return $data;
    }
}
