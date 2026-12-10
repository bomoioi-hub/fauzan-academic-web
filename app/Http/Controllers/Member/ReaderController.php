<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\BookReadingHistory;
use App\Services\AuditLogger;
use App\Services\BookAccessService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Semua akses berkas PDF melewati controller ini. Berkas berada di disk privat
 * (storage/app/private) yang tidak dapat dijangkau lewat URL publik.
 */
class ReaderController extends Controller
{
    public function __construct(private BookAccessService $access) {}

    private function authorizeRead(Request $request, Book $book)
    {
        $reason = $this->access->denyReadReason($request->user(), $book);
        if ($reason === 'unverified') {
            return redirect()->route('verification.notice');
        }
        if ($reason !== null) {
            if ($request->expectsJson() || $request->routeIs('reader.stream', 'reader.download', 'reader.progress')) {
                abort(403, BookAccessService::reasonMessage($reason));
            }
            return redirect()->route('books.show', $book)->with('error', BookAccessService::reasonMessage($reason));
        }
        return null;
    }

    public function show(Request $request, Book $book)
    {
        if ($r = $this->authorizeRead($request, $book)) {
            return $r;
        }
        $history = BookReadingHistory::firstOrNew(['user_id' => $request->user()->id, 'book_id' => $book->id]);
        $history->read_count = $history->exists ? $history->read_count + 1 : 1;
        $history->last_page = $history->last_page ?: 1;
        $history->last_read_at = now();
        $history->save();

        return view('member.reader', [
            'book' => $book,
            'streamUrl' => route('reader.stream', $book),
            'startPage' => max(1, (int) $request->query('page', $history->last_page)),
            'isPreview' => false,
            'canDownload' => $this->access->canDownload($request->user(), $book),
        ]);
    }

    public function stream(Request $request, Book $book)
    {
        if ($r = $this->authorizeRead($request, $book)) {
            return $r;
        }
        // Hanya izinkan pemuatan dari halaman reader di situs ini (mengurangi hotlink).
        $fetchSite = $request->header('Sec-Fetch-Site');
        if ($fetchSite && ! in_array($fetchSite, ['same-origin', 'none'], true)) {
            abort(403);
        }

        return response()->file(Storage::disk('private')->path($book->file_path), [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . Str::slug($book->title) . '.pdf"',
            'Cache-Control' => 'private, no-store, max-age=0',
            'X-Robots-Tag' => 'noindex, nofollow',
        ]);
    }

    public function progress(Request $request, Book $book)
    {
        if ($r = $this->authorizeRead($request, $book)) {
            return $r;
        }
        $data = $request->validate([
            'page' => ['required', 'integer', 'min:1', 'max:100000'],
            'total' => ['nullable', 'integer', 'min:1', 'max:100000'],
        ]);
        BookReadingHistory::updateOrCreate(
            ['user_id' => $request->user()->id, 'book_id' => $book->id],
            ['last_page' => $data['page'], 'total_pages' => $data['total'] ?? null, 'last_read_at' => now()]
        );
        if (! empty($data['total']) && ! $book->page_count) {
            $book->forceFill(['page_count' => $data['total']])->saveQuietly();
        }
        return response()->json(['saved' => true]);
    }

    public function download(Request $request, Book $book)
    {
        if ($r = $this->authorizeRead($request, $book)) {
            return $r;
        }
        abort_unless($this->access->canDownload($request->user(), $book), 403, 'Buku ini hanya dapat dibaca secara online.');

        $request->user()->downloadHistories()->create([
            'book_id' => $book->id,
            'ip_address' => $request->ip(),
            'user_agent' => mb_substr((string) $request->userAgent(), 0, 500),
        ]);
        AuditLogger::log('book.downloaded', 'Mengunduh buku: ' . $book->title, $book);

        return Storage::disk('private')->download($book->file_path, Str::slug($book->title) . '.pdf', [
            'Cache-Control' => 'private, no-store',
        ]);
    }
}
