<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogCategory;
use App\Services\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class BlogCategoryController extends Controller
{
    public function index()
    {
        return view('admin.taxonomy', [
            'title' => 'Kategori Artikel', 'routePrefix' => 'admin.blog-categories', 'param' => 'blog_category',
            'items' => BlogCategory::withCount('posts')->orderBy('name')->get(),
            'hasDescription' => true, 'hasSort' => false, 'countLabel' => 'artikel', 'countField' => 'posts_count',
        ]);
    }

    public function store(Request $request)
    {
        $cat = BlogCategory::create($this->validated($request));
        AuditLogger::log('blog_category.created', 'Menambah kategori artikel: ' . $cat->name, $cat);
        return back()->with('success', 'Kategori ditambahkan.');
    }

    public function update(Request $request, BlogCategory $blogCategory)
    {
        $blogCategory->update($this->validated($request, $blogCategory->id));
        AuditLogger::log('blog_category.updated', 'Memperbarui kategori artikel: ' . $blogCategory->name, $blogCategory);
        return back()->with('success', 'Kategori diperbarui.');
    }

    public function destroy(BlogCategory $blogCategory)
    {
        $blogCategory->delete();
        AuditLogger::log('blog_category.deleted', 'Menghapus kategori artikel: ' . $blogCategory->name, $blogCategory);
        return back()->with('success', 'Kategori dihapus. Artikel di dalamnya menjadi tanpa kategori.');
    }

    private function validated(Request $request, ?int $id = null): array
    {
        $request->merge(['slug' => Str::slug($request->input('slug') ?: $request->input('name'))]);
        return $request->validate([
            'name' => ['required', 'string', 'max:191'],
            'slug' => ['required', 'string', 'max:191', Rule::unique('blog_categories', 'slug')->ignore($id)],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);
    }
}
