<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BookCategory;
use App\Services\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class BookCategoryController extends Controller
{
    public function index()
    {
        return view('admin.taxonomy', [
            'title' => 'Kategori Buku', 'routePrefix' => 'admin.book-categories', 'param' => 'book_category',
            'items' => BookCategory::withCount('books')->orderBy('sort_order')->orderBy('name')->get(),
            'hasDescription' => true, 'hasSort' => true, 'countLabel' => 'buku',
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $cat = BookCategory::create($data);
        AuditLogger::log('book_category.created', 'Menambah kategori buku: ' . $cat->name, $cat);
        return back()->with('success', 'Kategori ditambahkan.');
    }

    public function update(Request $request, BookCategory $bookCategory)
    {
        $bookCategory->update($this->validated($request, $bookCategory->id));
        AuditLogger::log('book_category.updated', 'Memperbarui kategori buku: ' . $bookCategory->name, $bookCategory);
        return back()->with('success', 'Kategori diperbarui.');
    }

    public function destroy(BookCategory $bookCategory)
    {
        $bookCategory->delete();
        AuditLogger::log('book_category.deleted', 'Menghapus kategori buku: ' . $bookCategory->name, $bookCategory);
        return back()->with('success', 'Kategori dihapus.');
    }

    private function validated(Request $request, ?int $id = null): array
    {
        $request->merge(['slug' => Str::slug($request->input('slug') ?: $request->input('name'))]);
        return $request->validate([
            'name' => ['required', 'string', 'max:191'],
            'slug' => ['required', 'string', 'max:191', Rule::unique('book_categories', 'slug')->ignore($id)],
            'description' => ['nullable', 'string', 'max:1000'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]) + ['sort_order' => 0];
    }
}
