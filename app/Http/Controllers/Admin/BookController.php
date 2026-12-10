<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\BookCategory;
use App\Models\Role;
use App\Models\User;
use App\Services\AuditLogger;
use App\Services\BookPreviewService;
use App\Services\ImageService;
use App\Support\HtmlSanitizer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class BookController extends Controller
{
    private ?bool $previewResult = null;

    public function index(Request $request)
    {
        $q = trim((string) $request->query('q'));
        $books = Book::with('categories')
            ->withSum('readingHistories as reads', 'read_count')
            ->withCount('downloadHistories')
            ->when($q !== '', fn ($x) => $x->where(fn ($w) => $w->where('title', 'like', "%{$q}%")->orWhere('author', 'like', "%{$q}%")))
            ->when($request->query('status'), fn ($x, $s) => $x->where('status', $s))
            ->when($request->query('category'), fn ($x, $c) => $x->whereHas('categories', fn ($w) => $w->where('book_categories.id', $c)))
            ->latest()->paginate(15)->withQueryString();

        return view('admin.books.index', ['books' => $books, 'categories' => BookCategory::orderBy('sort_order')->get(), 'q' => $q]);
    }

    public function create()
    {
        return view('admin.books.form', $this->formData(new Book([
            'author' => \App\Models\Profile::main()->full_name, 'language' => 'Indonesia', 'preview_pages' => 5,
            'access_mode' => 'read_only', 'availability' => 'available', 'status' => 'draft', 'published_year' => date('Y'),
        ])));
    }

    public function edit(Book $book)
    {
        return view('admin.books.form', $this->formData($book->load(['categories', 'allowedUsers'])));
    }

    private function formData(Book $book): array
    {
        return [
            'book' => $book,
            'categories' => BookCategory::orderBy('sort_order')->get(),
            'members' => User::whereHas('role', fn ($q) => $q->where('code', Role::MEMBER))->orderBy('name')->get(['id', 'name', 'email']),
        ];
    }

    /** Pertahanan berlapis: berkas harus diawali tanda tangan biner PDF (%PDF-). */
    private function pdfSignature(): \Closure
    {
        return function (string $attribute, $value, \Closure $fail) {
            $fh = @fopen($value->getRealPath(), 'rb');
            $head = $fh ? fread($fh, 1024) : '';
            if ($fh) {
                fclose($fh);
            }
            if (! str_contains((string) $head, '%PDF-')) {
                $fail('Berkas bukan PDF yang valid.');
            }
        };
    }

    private function rules(?Book $book = null): array
    {
        $maxMb = (int) env('BOOK_MAX_UPLOAD_MB', 50);
        return [
            'title' => ['required', 'string', 'max:300'],
            'slug' => ['nullable', 'string', 'max:191', 'alpha_dash', Rule::unique('books', 'slug')->ignore($book?->id)],
            'subtitle' => ['nullable', 'string', 'max:300'],
            'author' => ['required', 'string', 'max:191'],
            'publisher' => ['nullable', 'string', 'max:191'],
            'isbn' => ['nullable', 'string', 'max:30'],
            'published_year' => ['nullable', 'integer', 'min:1900', 'max:' . (date('Y') + 5)],
            'edition' => ['nullable', 'string', 'max:50'],
            'page_count' => ['nullable', 'integer', 'min:1', 'max:100000'],
            'language' => ['required', 'string', 'max:30'],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'description' => ['nullable', 'string', 'max:100000'],
            'table_of_contents' => ['nullable', 'string', 'max:20000'],
            'categories' => ['nullable', 'array'],
            'categories.*' => ['integer', 'exists:book_categories,id'],
            'cover' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:' . (int) env('IMAGE_MAX_UPLOAD_MB', 4) * 1024],
            // Validasi MIME berdasarkan isi berkas (bukan hanya ekstensi).
            'file' => ['nullable', 'file', 'mimes:pdf', 'mimetypes:application/pdf', 'max:' . $maxMb * 1024, $this->pdfSignature()],
            'preview_file' => ['nullable', 'file', 'mimes:pdf', 'mimetypes:application/pdf', 'max:' . $maxMb * 1024, $this->pdfSignature()],
            'preview_pages' => ['required', 'integer', 'min:0', 'max:50'],
            'access_mode' => ['required', Rule::in(array_keys(Book::ACCESS_MODES))],
            'restricted_allow_download' => ['nullable', 'boolean'],
            'allowed_users' => ['nullable', 'array'],
            'allowed_users.*' => ['integer', 'exists:users,id'],
            'availability' => ['required', Rule::in(array_keys(Book::AVAILABILITY))],
            'status' => ['required', Rule::in(['draft', 'published'])],
            'is_featured' => ['nullable', 'boolean'],
            'seo_title' => ['nullable', 'string', 'max:191'],
            'meta_description' => ['nullable', 'string', 'max:300'],
        ];
    }

    public function store(Request $request, ImageService $images, BookPreviewService $preview)
    {
        $data = $request->validate($this->rules());
        $book = new Book();
        $this->fillAndSave($request, $book, $data, $images, $preview);
        AuditLogger::log('book.created', 'Menambah buku: ' . $book->title, $book);
        return redirect()->route('admin.books.edit', $book)->with('success', 'Buku berhasil ditambahkan.' . $this->previewNotice($book))->with('preview_failed', $this->previewResult === false);
    }

    public function update(Request $request, Book $book, ImageService $images, BookPreviewService $preview)
    {
        $data = $request->validate($this->rules($book));
        $this->fillAndSave($request, $book, $data, $images, $preview);
        AuditLogger::log('book.updated', 'Memperbarui buku: ' . $book->title, $book);
        return redirect()->route('admin.books.edit', $book)->with('success', 'Perubahan buku disimpan.' . $this->previewNotice($book))->with('preview_failed', $this->previewResult === false);
    }

    private function fillAndSave(Request $request, Book $book, array $data, ImageService $images, BookPreviewService $preview): void
    {
        $fileChanged = false;
        $book->fill(collect($data)->except(['cover', 'file', 'preview_file', 'categories', 'allowed_users', 'slug'])->all());
        $book->slug = $this->uniqueSlug(($data['slug'] ?? null) ?: $data['title'], $book->id);
        $book->description = HtmlSanitizer::clean($data['description'] ?? '');
        $book->is_featured = $request->boolean('is_featured');
        $book->restricted_allow_download = $request->boolean('restricted_allow_download');
        $book->created_by ??= $request->user()->id;

        if ($request->hasFile('cover')) {
            $book->cover_path = $images->store($request->file('cover'), 'covers', 900, $book->cover_path);
        }
        if ($request->hasFile('file')) {
            $old = $book->file_path;
            // Nama acak UUID agar berkas tidak dapat ditebak; disimpan di disk privat.
            $book->file_path = $request->file('file')->storeAs('books', Str::uuid() . '.pdf', 'private');
            $book->file_size = $request->file('file')->getSize();
            $book->file_format = 'PDF';
            if ($old) {
                Storage::disk('private')->delete($old);
            }
            $fileChanged = true;
        }
        $book->save();

        $book->categories()->sync($data['categories'] ?? []);
        $sync = collect($data['allowed_users'] ?? [])->mapWithKeys(fn ($id) => [$id => ['granted_at' => now()]])->all();
        $book->allowedUsers()->sync($book->access_mode === 'restricted' ? $sync : []);

        if ($request->hasFile('preview_file')) {
            $path = $request->file('preview_file')->storeAs('previews', Str::uuid() . '-manual.pdf', 'private');
            if ($book->preview_path) {
                Storage::disk('private')->delete($book->preview_path);
            }
            $book->forceFill(['preview_path' => $path])->save();
        } elseif ($fileChanged || ($book->wasChanged('preview_pages') && $book->hasFile())) {
            $this->previewResult = $preview->generate($book);
        }
        Cache::forget('sitemap.xml');
    }

    private function previewNotice(Book $book): string
    {
        if ($this->previewResult !== null) {
            return $this->previewResult
                ? ' Pratinjau ' . $book->preview_pages . ' halaman dibuat otomatis.'
                : ' Pratinjau sedang dibuat melalui peramban Anda — biarkan halaman ini terbuka beberapa detik.';
        }
        return '';
    }

    private function uniqueSlug(string $base, ?int $ignoreId): string
    {
        $slug = Str::slug($base) ?: 'buku';
        $candidate = $slug;
        $i = 2;
        while (Book::withTrashed()->where('slug', $candidate)->when($ignoreId, fn ($q) => $q->whereKeyNot($ignoreId))->exists()) {
            $candidate = $slug . '-' . $i++;
        }
        return $candidate;
    }

    public function destroy(Book $book)
    {
        // Soft delete: berkas tetap disimpan sehingga dapat dipulihkan dari database.
        $book->delete();
        Cache::forget('sitemap.xml');
        AuditLogger::log('book.deleted', 'Menghapus buku: ' . $book->title, $book);
        return redirect()->route('admin.books.index')->with('success', 'Buku dihapus.');
    }

    public function regeneratePreview(Book $book, BookPreviewService $preview)
    {
        $ok = $preview->generate($book);
        AuditLogger::log('book.preview_regenerated', 'Membuat ulang pratinjau: ' . $book->title, $book);
        return $ok
            ? back()->with('success', 'Pratinjau berhasil dibuat ulang.')
            : back()->with('info', 'Pemotongan di server tidak didukung untuk PDF ini; pratinjau dibuat melalui peramban Anda.')->with('preview_failed', true);
    }

    /**
     * Jalur cadangan pratinjau: peramban admin merender N halaman pertama dengan PDF.js
     * menjadi gambar, lalu server menyusunnya menjadi PDF pratinjau. Berhasil untuk PDF apa pun,
     * termasuk yang tidak dapat dibaca FPDI versi gratis.
     */
    public function storePreviewImages(Request $request, Book $book)
    {
        $request->validate([
            'pages' => ['required', 'array', 'min:1', 'max:50'],
            'pages.*' => ['required', 'file', 'mimes:jpg,jpeg', 'mimetypes:image/jpeg', 'max:4096'],
        ]);
        $pdf = new \FPDF('P', 'mm', 'A4');
        $pdf->SetAutoPageBreak(false);
        foreach ($request->file('pages') as $img) {
            [$w, $h] = getimagesize($img->getRealPath());
            $pw = 148;
            $ph = round($pw * $h / max(1, $w), 2);
            $pdf->AddPage($ph >= $pw ? 'P' : 'L', [$pw, $ph]);
            $pdf->Image($img->getRealPath(), 0, 0, $pw, $ph, 'JPG');
        }
        $path = 'previews/' . Str::uuid() . '-browser.pdf';
        Storage::disk('private')->put($path, $pdf->Output('S'));
        if ($book->preview_path) {
            Storage::disk('private')->delete($book->preview_path);
        }
        $book->forceFill(['preview_path' => $path])->save();
        AuditLogger::log('book.preview_generated', 'Membuat pratinjau dari peramban: ' . $book->title, $book);

        return response()->json(['ok' => true, 'pages' => count($request->file('pages'))]);
    }

    /** Pratinjau berkas oleh admin (tetap melalui endpoint terproteksi). */
    public function file(Book $book)
    {
        abort_unless($book->hasFile(), 404);
        return response()->file(Storage::disk('private')->path($book->file_path), [
            'Content-Type' => 'application/pdf',
            'Cache-Control' => 'private, no-store',
        ]);
    }
}
