<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\Request;

class LibraryController extends Controller
{
    public function favorites(Request $request)
    {
        return view('member.favorites', [
            'books' => $request->user()->favoriteBooks()->with('categories')->published()->latest('bookmarks.created_at')->paginate(12),
        ]);
    }

    public function history(Request $request)
    {
        return view('member.history', [
            'items' => $request->user()->readingHistories()->with('book')->latest('last_read_at')->paginate(15),
        ]);
    }

    public function downloads(Request $request)
    {
        return view('member.downloads', [
            'items' => $request->user()->downloadHistories()->with('book')->latest('created_at')->paginate(15),
        ]);
    }

    public function toggleFavorite(Request $request, Book $book)
    {
        abort_unless($book->status === 'published', 404);
        $user = $request->user();
        $existing = $user->bookmarks()->where('book_id', $book->id)->first();
        if ($existing) {
            $existing->delete();
            $msg = __('Buku dihapus dari favorit.');
            $state = false;
        } else {
            $user->bookmarks()->create(['book_id' => $book->id]);
            $msg = __('Buku ditambahkan ke favorit.');
            $state = true;
        }

        return $request->expectsJson()
            ? response()->json(['favorite' => $state, 'message' => $msg])
            : back()->with('success', $msg);
    }
}
