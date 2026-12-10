<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Models\BlogTag;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q'));
        $cat = $request->query('category');
        $tag = $request->query('tag');

        $posts = BlogPost::visible()->with(['category', 'tags'])
            ->when($q !== '', fn ($x) => $x->where(fn ($w) => $w->where('title', 'like', "%{$q}%")->orWhere('excerpt', 'like', "%{$q}%")->orWhere('content', 'like', "%{$q}%")))
            ->when($cat, fn ($x) => $x->whereHas('category', fn ($c) => $c->where('slug', $cat)))
            ->when($tag, fn ($x) => $x->whereHas('tags', fn ($t) => $t->where('slug', $tag)))
            ->latest('published_at');

        $filtering = $q !== '' || $cat || $tag;
        $featured = ! $filtering && ! $request->query('page')
            ? BlogPost::visible()->with('category')->where('is_featured', true)->latest('published_at')->first()
            : null;
        if ($featured) {
            $posts->whereKeyNot($featured->id);
        }

        return view('site.blog.index', [
            'featured' => $featured,
            'posts' => $posts->paginate(9)->withQueryString(),
            'categories' => BlogCategory::withCount(['posts' => fn ($p) => $p->visible()])->orderBy('name')->get(),
            'tags' => BlogTag::whereHas('posts', fn ($p) => $p->visible())->orderBy('name')->get(),
            'q' => $q, 'cat' => $cat, 'tag' => $tag,
        ]);
    }

    public function show(Request $request, BlogPost $post)
    {
        abort_unless($post->isVisible() || $request->user()?->isSuperAdmin(), 404);
        $post->load(['category', 'tags', 'author']);
        if ($post->isVisible()) {
            $post->increment('views');
        }

        $related = BlogPost::visible()->whereKeyNot($post->id)
            ->where(fn ($w) => $w->where('blog_category_id', $post->blog_category_id)
                ->orWhereHas('tags', fn ($t) => $t->whereIn('blog_tags.id', $post->tags->pluck('id'))))
            ->latest('published_at')->take(3)->get();

        return view('site.blog.show', compact('post', 'related'));
    }
}
