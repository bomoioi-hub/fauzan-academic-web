<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Publication;
use App\Models\ResearchProject;
use Illuminate\Http\Request;

class PublicationController extends Controller
{
    public function index(Request $request)
    {
        $type = $request->query('type');
        $q = trim((string) $request->query('q'));

        $publications = Publication::query()
            ->when($type && array_key_exists($type, Publication::TYPES), fn ($x) => $x->where('type', $type))
            ->when($q !== '', fn ($x) => $x->where(fn ($w) => $w->where('title', 'like', "%{$q}%")->orWhere('authors', 'like', "%{$q}%")->orWhere('venue', 'like', "%{$q}%")))
            ->orderByDesc('year')->orderBy('title')
            ->paginate(15)->withQueryString();

        return view('site.publications', [
            'publications' => $publications,
            'grouped' => $publications->getCollection()->groupBy('year'),
            'research' => ResearchProject::orderBy('sort_order')->orderByDesc('start_year')->get(),
            'type' => $type,
            'q' => $q,
        ]);
    }
}
