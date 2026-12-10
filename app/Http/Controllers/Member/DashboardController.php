<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        if ($user->isSuperAdmin() && ! $request->query('as_member')) {
            return redirect()->route('admin.dashboard');
        }

        $history = $user->readingHistories()->with('book')->latest('last_read_at')->get()->filter(fn ($h) => $h->book);

        return view('member.dashboard', [
            'user' => $user,
            'lastRead' => $history->first(),
            'recent' => $history->take(4),
            'favorites' => $user->favoriteBooks()->published()->latest('bookmarks.created_at')->take(4)->get(),
            'counts' => [
                'read' => $history->count(),
                'favorites' => $user->bookmarks()->count(),
                'downloads' => $user->downloadHistories()->count(),
            ],
            'recommended' => Book::published()->whereNotIn('id', $history->pluck('book_id'))->where('access_mode', '!=', 'restricted')->latest()->take(4)->get(),
        ]);
    }
}
