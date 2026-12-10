<?php

namespace Tests\Feature;

use App\Services\BookPreviewService;
use Tests\TestCase;

class BookAccessTest extends TestCase
{
    public function test_pdf_files_are_not_stored_in_public_folder(): void
    {
        $book = $this->book();
        $this->assertStringStartsWith(storage_path('framework/testing/disks/private'), \Storage::disk('private')->path($book->file_path));
        $this->get('/uploads/' . $book->file_path)->assertNotFound();
        $this->get('/storage/' . $book->file_path)->assertNotFound();
    }

    public function test_guest_cannot_stream_or_download(): void
    {
        $book = $this->book(['access_mode' => 'read_download']);
        $this->get(route('reader.stream', $book))->assertRedirect(route('login'));
        $this->get(route('reader.download', $book))->assertRedirect(route('login'));
        $this->get(route('books.show', $book))->assertOk()->assertSee('Daftar Gratis');
    }

    public function test_unverified_member_cannot_read(): void
    {
        $book = $this->book();
        $m = $this->member(['email_verified_at' => null]);
        $this->actingAs($m)->get(route('reader.show', $book))->assertRedirect(route('verification.notice'));
        $this->actingAs($m)->get(route('reader.stream', $book))->assertRedirect(route('verification.notice'));
    }

    public function test_verified_member_can_read_but_not_download_read_only_book(): void
    {
        $book = $this->book(['access_mode' => 'read_only']);
        $m = $this->member();
        $this->actingAs($m)->get(route('reader.show', $book))->assertOk()->assertSee('pdf.min.js');
        $res = $this->actingAs($m)->get(route('reader.stream', $book));
        $res->assertOk();
        $this->assertSame('application/pdf', $res->headers->get('Content-Type'));
        $this->assertStringContainsString('no-store', $res->headers->get('Cache-Control'));
        $this->actingAs($m)->get(route('reader.download', $book))->assertForbidden();
        $this->assertDatabaseHas('book_reading_histories', ['user_id' => $m->id, 'book_id' => $book->id]);
    }

    public function test_cross_site_stream_requests_are_rejected(): void
    {
        $book = $this->book();
        $this->actingAs($this->member())->get(route('reader.stream', $book), ['Sec-Fetch-Site' => 'cross-site'])->assertForbidden();
    }

    public function test_download_is_allowed_and_logged_for_read_download_book(): void
    {
        $book = $this->book(['access_mode' => 'read_download']);
        $m = $this->member();
        $this->actingAs($m)->get(route('reader.download', $book))->assertOk()->assertDownload();
        $this->assertDatabaseHas('book_download_histories', ['user_id' => $m->id, 'book_id' => $book->id]);
    }

    public function test_restricted_book_requires_explicit_grant(): void
    {
        $book = $this->book(['access_mode' => 'restricted']);
        $m = $this->member();
        $this->actingAs($m)->get(route('reader.stream', $book))->assertForbidden();
        $book->allowedUsers()->attach($m->id, ['granted_at' => now()]);
        $this->actingAs($m)->get(route('reader.stream', $book))->assertOk();
        $this->actingAs($m)->get(route('reader.download', $book))->assertForbidden();
        $book->update(['restricted_allow_download' => true]);
        $this->actingAs($m)->get(route('reader.download', $book))->assertOk();
    }

    public function test_draft_book_is_hidden_from_public_and_members(): void
    {
        $book = $this->book(['status' => 'draft']);
        $this->get(route('books.show', $book))->assertNotFound();
        $this->actingAs($this->member())->get(route('reader.stream', $book))->assertForbidden();
        $this->actingAs($this->admin())->get(route('books.show', $book))->assertOk();
    }

    public function test_reading_progress_is_saved_and_resumed(): void
    {
        $book = $this->book();
        $m = $this->member();
        $this->actingAs($m)->postJson(route('reader.progress', $book), ['page' => 7, 'total' => 12])->assertOk();
        $this->assertDatabaseHas('book_reading_histories', ['user_id' => $m->id, 'book_id' => $book->id, 'last_page' => 7, 'total_pages' => 12]);
        $this->actingAs($m)->get(route('reader.show', $book))->assertSee('start: 7', false);
        $this->actingAs($m)->get(route('member.history'))->assertSee($book->title);
    }

    public function test_guest_preview_contains_only_limited_pages(): void
    {
        $book = $this->book(['preview_pages' => 2]);
        $this->assertTrue(app(BookPreviewService::class)->generate($book));
        $res = $this->get(route('books.preview', [$book->fresh(), 'raw' => 1]));
        $res->assertOk();
        $pdf = new \setasign\Fpdi\Fpdi();
        $count = $pdf->setSourceFile(\Storage::disk('private')->path($book->fresh()->preview_path));
        $this->assertSame(2, $count);
    }

    public function test_favorite_toggle(): void
    {
        $book = $this->book();
        $m = $this->member();
        $this->actingAs($m)->postJson(route('member.favorites.toggle', $book))->assertJson(['favorite' => true]);
        $this->actingAs($m)->get(route('member.favorites'))->assertSee($book->title);
        $this->actingAs($m)->postJson(route('member.favorites.toggle', $book))->assertJson(['favorite' => false]);
    }

    public function test_catalog_search_and_filter(): void
    {
        $a = $this->book(['title' => 'Kecerdasan Buatan Dasar']);
        $b = $this->book(['title' => 'Sejarah Medan']);
        $this->get('/books?q=Kecerdasan')->assertSee($a->title)->assertDontSee($b->title);
    }
}
