<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Publication;
use App\Services\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PublicationController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q'));
        return view('admin.publications.index', [
            'items' => Publication::when($q !== '', fn ($x) => $x->where(fn ($w) => $w->where('title', 'like', "%{$q}%")->orWhere('venue', 'like', "%{$q}%")))
                ->when($request->query('type'), fn ($x, $t) => $x->where('type', $t))
                ->orderByDesc('year')->orderBy('title')->paginate(20)->withQueryString(),
            'q' => $q,
        ]);
    }

    public function create() { return view('admin.publications.form', ['item' => new Publication(['type' => 'journal', 'year' => date('Y')])]); }
    public function edit(Publication $publication) { return view('admin.publications.form', ['item' => $publication]); }

    public function store(Request $request)
    {
        $item = Publication::create($this->validated($request));
        AuditLogger::log('publication.created', 'Menambah publikasi: ' . $item->title, $item);
        return redirect()->route('admin.publications.index')->with('success', 'Publikasi ditambahkan.');
    }

    public function update(Request $request, Publication $publication)
    {
        $publication->update($this->validated($request));
        AuditLogger::log('publication.updated', 'Memperbarui publikasi: ' . $publication->title, $publication);
        return redirect()->route('admin.publications.index')->with('success', 'Publikasi diperbarui.');
    }

    public function destroy(Publication $publication)
    {
        $publication->delete();
        AuditLogger::log('publication.deleted', 'Menghapus publikasi: ' . $publication->title, $publication);
        return back()->with('success', 'Publikasi dihapus.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:500'],
            'authors' => ['required', 'string', 'max:500'],
            'type' => ['required', Rule::in(array_keys(Publication::TYPES))],
            'venue' => ['nullable', 'string', 'max:191'],
            'publisher' => ['nullable', 'string', 'max:191'],
            'indexing' => ['nullable', 'string', 'max:191'],
            'year' => ['required', 'integer', 'min:1950', 'max:' . (date('Y') + 2)],
            'volume' => ['nullable', 'string', 'max:50'],
            'issue' => ['nullable', 'string', 'max:50'],
            'pages' => ['nullable', 'string', 'max:50'],
            'doi' => ['nullable', 'string', 'max:191', 'regex:#^(https?://(dx\.)?doi\.org/)?10\.\d{4,9}/\S+$#i'],
            'isbn' => ['nullable', 'string', 'max:20', 'regex:/^(97[89])?[0-9\- ]{9,16}[0-9Xx]$/'],
            'editors' => ['nullable', 'string', 'max:191'],
            'url' => ['nullable', 'url:http,https', 'max:500'],
            'abstract' => ['nullable', 'string', 'max:5000'],
            'is_featured' => ['nullable', 'boolean'],
        ], ['doi.regex' => 'Format DOI tidak valid. Contoh: 10.1016/j.eswa.2025.123456', 'isbn.regex' => 'Format ISBN tidak valid. Contoh: 978-623-8321-72-8']);
        $data['is_featured'] = $request->boolean('is_featured');
        return $data;
    }
}
