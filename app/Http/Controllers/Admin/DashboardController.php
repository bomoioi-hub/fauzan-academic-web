<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\BlogPost;
use App\Models\Book;
use App\Models\BookDownloadHistory;
use App\Models\BookReadingHistory;
use App\Models\ContactMessage;
use App\Models\PageVisit;
use App\Models\Role;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $memberQuery = User::whereHas('role', fn ($q) => $q->where('code', Role::MEMBER));

        $days = collect(range(13, 0))->map(fn ($d) => now()->subDays($d)->toDateString());
        $visits = PageVisit::where('visit_date', '>=', $days->first())
            ->selectRaw('visit_date, SUM(hits) as hits, SUM(unique_visitors) as uniques')
            ->groupBy('visit_date')->get()->keyBy(fn ($v) => $v->visit_date->toDateString());
        $reads = BookReadingHistory::where('last_read_at', '>=', $days->first())
            ->selectRaw('DATE(last_read_at) as d, COUNT(*) as c')->groupBy('d')->pluck('c', 'd');

        return view('admin.dashboard', [
            'stats' => [
                'members' => (clone $memberQuery)->count(),
                'members_new' => (clone $memberQuery)->where('created_at', '>=', now()->subDays(30))->count(),
                'books' => Book::count(),
                'posts' => BlogPost::count(),
                'reads' => (int) BookReadingHistory::sum('read_count'),
                'downloads' => BookDownloadHistory::count(),
                'messages_new' => ContactMessage::where('status', 'new')->count(),
                'visits_30' => (int) PageVisit::where('visit_date', '>=', now()->subDays(30)->toDateString())->sum('hits'),
            ],
            'chart' => [
                'labels' => $days->map(fn ($d) => tgl($d, 'j M'))->values(),
                'visits' => $days->map(fn ($d) => (int) ($visits[$d]->hits ?? 0))->values(),
                'uniques' => $days->map(fn ($d) => (int) ($visits[$d]->uniques ?? 0))->values(),
                'reads' => $days->map(fn ($d) => (int) ($reads[$d] ?? 0))->values(),
            ],
            'latestMembers' => (clone $memberQuery)->latest()->take(5)->get(),
            'popularBooks' => Book::withSum('readingHistories as reads', 'read_count')->withCount('downloadHistories')->orderByDesc('reads')->orderByDesc('views')->take(5)->get(),
            'popularPosts' => BlogPost::orderByDesc('views')->take(5)->get(),
            'recentLogs' => AuditLog::with('user')->latest('created_at')->take(6)->get(),
        ]);
    }
}
