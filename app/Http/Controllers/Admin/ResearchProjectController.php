<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ResearchProject;
use App\Services\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ResearchProjectController extends Controller
{
    public function index()
    {
        return view('admin.research.index', ['items' => ResearchProject::orderBy('sort_order')->orderByDesc('start_year')->paginate(20)]);
    }

    public function create() { return view('admin.research.form', ['item' => new ResearchProject(['kind' => 'research', 'status' => 'ongoing', 'start_year' => date('Y')])]); }
    public function edit(ResearchProject $research) { return view('admin.research.form', ['item' => $research]); }

    public function store(Request $request)
    {
        $item = ResearchProject::create($this->validated($request));
        AuditLogger::log('research.created', 'Menambah penelitian/proyek: ' . $item->title, $item);
        return redirect()->route('admin.research.index')->with('success', 'Data ditambahkan.');
    }

    public function update(Request $request, ResearchProject $research)
    {
        $research->update($this->validated($request));
        AuditLogger::log('research.updated', 'Memperbarui penelitian/proyek: ' . $research->title, $research);
        return redirect()->route('admin.research.index')->with('success', 'Data diperbarui.');
    }

    public function destroy(ResearchProject $research)
    {
        $research->delete();
        AuditLogger::log('research.deleted', 'Menghapus penelitian/proyek: ' . $research->title, $research);
        return back()->with('success', 'Data dihapus.');
    }

    private function validated(Request $request): array
    {
        $year = ['nullable', 'integer', 'min:1950', 'max:' . (date('Y') + 10)];
        return $request->validate([
            'title' => ['required', 'string', 'max:500'],
            'kind' => ['required', Rule::in(array_keys(ResearchProject::KINDS))],
            'role' => ['nullable', 'string', 'max:191'],
            'funder' => ['nullable', 'string', 'max:191'],
            'start_year' => $year,
            'end_year' => $year,
            'status' => ['required', Rule::in(array_keys(ResearchProject::STATUSES))],
            'description' => ['nullable', 'string', 'max:5000'],
            'url' => ['nullable', 'url:http,https', 'max:500'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]) + ['sort_order' => 0];
    }
}
