<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\MediaArticle;
use Illuminate\Http\Request;

class MediaArticleController extends Controller
{
    public function index(Request $request)
    {
        $topic = $request->query('topic');
        $q = trim((string) $request->query('q'));

        $articles = MediaArticle::query()
            ->when($topic && array_key_exists($topic, MediaArticle::TOPICS), fn ($x) => $x->where('topic', $topic))
            ->when($q !== '', fn ($x) => $x->where(fn ($w) => $w->where('title', 'like', "%{$q}%")->orWhere('summary', 'like', "%{$q}%")->orWhere('outlet', 'like', "%{$q}%")))
            ->orderByDesc('published_at')
            ->paginate(12)->withQueryString();

        return view('site.opinions', [
            'articles' => $articles,
            'grouped' => $articles->getCollection()->groupBy(fn ($a) => $a->published_at->year),
            'outlets' => MediaArticle::selectRaw('outlet, COUNT(*) AS total')->groupBy('outlet')->orderByDesc('total')->get(),
            'total' => MediaArticle::count(),
            'topic' => $topic,
            'q' => $q,
        ]);
    }
}
