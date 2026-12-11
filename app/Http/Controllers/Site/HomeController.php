<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use App\Models\Book;
use App\Models\MediaArticle;
use App\Models\Profile;
use App\Models\Publication;
use App\Models\ResearchProject;

class HomeController extends Controller
{
    public function index()
    {
        $profile = Profile::main()->load(['educations', 'experiences', 'skills']);

        return view('site.home', [
            'profile' => $profile,
            'featuredBooks' => Book::published()->with('categories')->where('is_featured', true)->latest('published_year')->take(4)->get(),
            'publications' => Publication::orderByDesc('is_featured')->orderByDesc('year')->take(4)->get(),
            'research' => ResearchProject::where('status', '!=', 'completed')->orderBy('sort_order')->take(3)->get(),
            'opinions' => MediaArticle::orderByDesc('is_featured')->orderByDesc('published_at')->take(4)->get(),
            'posts' => BlogPost::visible()->with('category')->latest('published_at')->take(3)->get(),
            'shelfBooks' => Book::published()->latest('published_year')->take(5)->get(),
            'stats' => [
                'books' => Book::published()->count(),
                'publications' => Publication::count(),
                // "Tulisan" = artikel blog + opini di media massa
                'writings' => BlogPost::visible()->count() + MediaArticle::count(),
            ],
        ]);
    }

    public function about()
    {
        return view('site.about', [
            'profile' => Profile::main()->load(['educations', 'experiences', 'skills', 'activities']),
            'research' => ResearchProject::orderBy('sort_order')->orderByDesc('start_year')->get(),
        ]);
    }

    public function privacy()
    {
        return view('site.privacy');
    }
}
