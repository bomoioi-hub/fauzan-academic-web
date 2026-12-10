<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Models\BlogTag;
use App\Services\AuditLogger;
use App\Services\ImageService;
use App\Support\HtmlSanitizer;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class BlogPostController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q'));
        $posts = BlogPost::with(['category', 'tags'])
            ->when($q !== '', fn ($x) => $x->where('title', 'like', "%{$q}%"))
            ->when($request->query('status'), fn ($x, $s) => $x->where('status', $s))
            ->latest('updated_at')->paginate(15)->withQueryString();
        return view('admin.posts.index', ['posts' => $posts, 'q' => $q]);
    }

    public function create()
    {
        return view('admin.posts.form', $this->formData(new BlogPost(['status' => 'draft'])));
    }

    public function edit(BlogPost $post)
    {
        return view('admin.posts.form', $this->formData($post->load('tags')));
    }

    private function formData(BlogPost $post): array
    {
        return ['post' => $post, 'categories' => BlogCategory::orderBy('name')->get(), 'tags' => BlogTag::orderBy('name')->get()];
    }

    private function rules(?BlogPost $post = null): array
    {
        return [
            'title' => ['required', 'string', 'max:300'],
            'slug' => ['nullable', 'string', 'max:191', 'alpha_dash', Rule::unique('blog_posts', 'slug')->ignore($post?->id)],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'content' => ['required', 'string', 'max:500000'],
            'blog_category_id' => ['nullable', 'integer', 'exists:blog_categories,id'],
            'tags' => ['nullable', 'string', 'max:500'], // dipisah koma
            'featured_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:' . (int) env('IMAGE_MAX_UPLOAD_MB', 4) * 1024],
            'remove_image' => ['nullable', 'boolean'],
            'action' => ['required', Rule::in(['draft', 'publish', 'schedule'])],
            'published_at' => ['nullable', 'date', 'required_if:action,schedule'],
            'is_featured' => ['nullable', 'boolean'],
            'seo_title' => ['nullable', 'string', 'max:191'],
            'meta_description' => ['nullable', 'string', 'max:300'],
        ];
    }

    public function store(Request $request, ImageService $images)
    {
        $post = new BlogPost(['author_id' => $request->user()->id]);
        $this->save($request, $post, $request->validate($this->rules(), ['published_at.required_if' => 'Tentukan tanggal & jam publikasi terjadwal.']), $images);
        AuditLogger::log('post.created', 'Membuat artikel: ' . $post->title, $post);
        return redirect()->route('admin.posts.edit', $post)->with('success', $this->message($post));
    }

    public function update(Request $request, BlogPost $post, ImageService $images)
    {
        $this->save($request, $post, $request->validate($this->rules($post), ['published_at.required_if' => 'Tentukan tanggal & jam publikasi terjadwal.']), $images);
        AuditLogger::log('post.updated', 'Memperbarui artikel: ' . $post->title, $post);
        return redirect()->route('admin.posts.edit', $post)->with('success', $this->message($post));
    }

    private function message(BlogPost $post): string
    {
        return match ($post->status) {
            'published' => 'Artikel diterbitkan.',
            'scheduled' => 'Artikel dijadwalkan terbit pada ' . tgl($post->published_at, 'j F Y H:i') . '.',
            default => 'Draft disimpan.',
        };
    }

    private function save(Request $request, BlogPost $post, array $data, ImageService $images): void
    {
        $content = HtmlSanitizer::clean($data['content']);
        $post->fill([
            'title' => strip_tags($data['title']),
            'excerpt' => ($data['excerpt'] ?? null) ?: Str::limit(trim(html_entity_decode(strip_tags($content))), 220),
            'content' => $content,
            'blog_category_id' => $data['blog_category_id'] ?? null,
            'is_featured' => $request->boolean('is_featured'),
            'seo_title' => $data['seo_title'] ?? null,
            'meta_description' => $data['meta_description'] ?? null,
            'reading_minutes' => HtmlSanitizer::readingMinutes($content),
        ]);
        $post->slug = $this->uniqueSlug(($data['slug'] ?? null) ?: $data['title'], $post->id);

        if ($data['action'] === 'publish') {
            // Pertahankan tanggal terbit asli bila artikel sudah pernah terbit.
            $alreadyLive = in_array($post->getOriginal('status'), ['published', 'scheduled'], true) && $post->published_at && $post->published_at->lte(now());
            $post->status = 'published';
            $post->published_at = $alreadyLive ? $post->published_at : now();
        } elseif ($data['action'] === 'schedule') {
            $post->status = 'scheduled';
            $post->published_at = Carbon::parse($data['published_at'], config('app.timezone'));
        } else {
            $post->status = 'draft';
        }

        if ($request->hasFile('featured_image')) {
            $post->featured_image = $images->store($request->file('featured_image'), 'blog', 1600, $post->featured_image);
        } elseif ($request->boolean('remove_image')) {
            $images->delete($post->featured_image);
            $post->featured_image = null;
        }
        if ($post->is_featured) {
            BlogPost::whereKeyNot($post->id ?? 0)->update(['is_featured' => false]);
        }
        $post->save();

        $tagIds = collect(explode(',', (string) ($data['tags'] ?? '')))
            ->map(fn ($t) => trim(strip_tags($t)))->filter()->unique()
            ->map(fn ($name) => BlogTag::firstOrCreate(['slug' => Str::slug($name)], ['name' => $name])->id);
        $post->tags()->sync($tagIds);
        Cache::forget('sitemap.xml');
    }

    private function uniqueSlug(string $base, ?int $ignoreId): string
    {
        $slug = Str::slug($base) ?: 'artikel';
        $candidate = $slug;
        $i = 2;
        while (BlogPost::withTrashed()->where('slug', $candidate)->when($ignoreId, fn ($q) => $q->whereKeyNot($ignoreId))->exists()) {
            $candidate = $slug . '-' . $i++;
        }
        return $candidate;
    }

    public function destroy(BlogPost $post)
    {
        $post->delete();
        Cache::forget('sitemap.xml');
        AuditLogger::log('post.deleted', 'Menghapus artikel: ' . $post->title, $post);
        return redirect()->route('admin.posts.index')->with('success', 'Artikel dihapus.');
    }

    /** Endpoint unggah gambar dari editor WYSIWYG. */
    public function uploadImage(Request $request, ImageService $images)
    {
        $request->validate(['image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:' . (int) env('IMAGE_MAX_UPLOAD_MB', 4) * 1024]]);
        $path = $images->store($request->file('image'), 'blog/content', 1400);
        return response()->json(['url' => \Illuminate\Support\Facades\Storage::disk('public')->url($path)]);
    }
}
