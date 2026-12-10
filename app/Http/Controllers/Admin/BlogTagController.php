<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogTag;
use App\Services\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class BlogTagController extends Controller
{
    public function index()
    {
        return view('admin.taxonomy', [
            'title' => 'Tag Artikel', 'routePrefix' => 'admin.blog-tags', 'param' => 'blog_tag',
            'items' => BlogTag::withCount('posts')->orderBy('name')->get(),
            'hasDescription' => false, 'hasSort' => false, 'countLabel' => 'artikel', 'countField' => 'posts_count',
        ]);
    }

    public function store(Request $request)
    {
        $tag = BlogTag::create($this->validated($request));
        AuditLogger::log('blog_tag.created', 'Menambah tag: ' . $tag->name, $tag);
        return back()->with('success', 'Tag ditambahkan.');
    }

    public function update(Request $request, BlogTag $blogTag)
    {
        $blogTag->update($this->validated($request, $blogTag->id));
        return back()->with('success', 'Tag diperbarui.');
    }

    public function destroy(BlogTag $blogTag)
    {
        $blogTag->delete();
        AuditLogger::log('blog_tag.deleted', 'Menghapus tag: ' . $blogTag->name, $blogTag);
        return back()->with('success', 'Tag dihapus.');
    }

    private function validated(Request $request, ?int $id = null): array
    {
        $request->merge(['slug' => Str::slug($request->input('slug') ?: $request->input('name'))]);
        return $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'slug' => ['required', 'string', 'max:120', Rule::unique('blog_tags', 'slug')->ignore($id)],
        ]);
    }
}
