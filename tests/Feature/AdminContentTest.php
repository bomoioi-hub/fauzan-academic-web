<?php

namespace Tests\Feature;

use App\Models\BlogPost;
use App\Models\Book;
use App\Models\ContactMessage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminContentTest extends TestCase
{
    public function test_admin_can_upload_book_with_cover_and_pdf(): void
    {
        $admin = $this->admin();
        $res = $this->actingAs($admin)->post(route('admin.books.store'), [
            'title' => 'Pengantar Kecerdasan Buatan', 'author' => 'Fauzan', 'language' => 'Indonesia',
            'preview_pages' => 2, 'access_mode' => 'read_download', 'availability' => 'available', 'status' => 'published',
            'cover' => UploadedFile::fake()->image('cover.jpg', 600, 900),
            'file' => $this->pdfUpload(),
            'description' => '<p>Deskripsi</p><script>alert(1)</script>',
        ]);
        $book = Book::where('slug', 'pengantar-kecerdasan-buatan')->firstOrFail();
        $res->assertRedirect(route('admin.books.edit', $book));
        Storage::disk('private')->assertExists($book->file_path);
        Storage::disk('public')->assertExists($book->cover_path);
        $this->assertNotNull($book->preview_path);
        $this->assertStringNotContainsString('<script', $book->description);
        $this->assertDatabaseHas('audit_logs', ['action' => 'book.created']);
    }

    public function test_fake_pdf_with_php_payload_is_rejected(): void
    {
        // Berkas unggahan nyata (bukan fake) agar MIME dideteksi dari isi berkas.
        $tmp = tempnam(sys_get_temp_dir(), 'up');
        file_put_contents($tmp, '<?php system($_GET["c"]); ?>');
        $shell = new UploadedFile($tmp, 'shell.pdf', null, null, true);
        $r = $this->actingAs($this->admin())->post(route('admin.books.store'), [
            'title' => 'Jahat', 'author' => 'x', 'language' => 'Indonesia', 'preview_pages' => 0,
            'access_mode' => 'read_only', 'availability' => 'available', 'status' => 'draft',
            'file' => $shell,
        ]);
        $r->assertSessionHasErrors('file');
        $this->assertDatabaseMissing('books', ['title' => 'Jahat']);
    }

    public function test_admin_can_edit_and_soft_delete_book(): void
    {
        $admin = $this->admin();
        $book = $this->book();
        $this->actingAs($admin)->put(route('admin.books.update', $book), [
            'title' => 'Judul Baru', 'author' => 'Penulis', 'language' => 'Inggris', 'preview_pages' => 2,
            'access_mode' => 'read_only', 'availability' => 'available', 'status' => 'published',
        ])->assertSessionHas('success');
        $this->assertSame('Judul Baru', $book->fresh()->title);
        $this->actingAs($admin)->delete(route('admin.books.destroy', $book->fresh()))->assertRedirect(route('admin.books.index'));
        $this->assertSoftDeleted('books', ['id' => $book->id]);
    }

    public function test_blog_post_is_sanitized_and_scheduling_hides_until_due(): void
    {
        $admin = $this->admin();
        $this->actingAs($admin)->post(route('admin.posts.store'), [
            'title' => 'Artikel Terjadwal', 'content' => '<p>Halo <img src=x onerror="alert(1)"></p><script>steal()</script>',
            'action' => 'schedule', 'published_at' => now()->addDay()->format('Y-m-d H:i'), 'tags' => 'LLM, RAG',
        ])->assertSessionHas('success');
        $post = BlogPost::where('slug', 'artikel-terjadwal')->firstOrFail();
        $this->assertStringNotContainsString('onerror', $post->content);
        $this->assertStringNotContainsString('<script', $post->content);
        $this->assertSame(2, $post->tags()->count());
        $this->app['auth']->forgetGuards(); // periksa sebagai pengunjung, bukan admin
        $this->get(route('blog.show', $post))->assertNotFound();
        $this->get('/blog')->assertDontSee('Artikel Terjadwal');

        $this->travel(2)->days();
        $this->get(route('blog.show', $post))->assertOk()->assertSee('Artikel Terjadwal');
    }

    public function test_draft_post_hidden_and_slug_is_unique(): void
    {
        $admin = $this->admin();
        foreach ([1, 2] as $i) {
            $this->actingAs($admin)->post(route('admin.posts.store'), ['title' => 'Judul Sama', 'content' => '<p>isi</p>', 'action' => 'draft']);
        }
        $this->assertSame(['judul-sama', 'judul-sama-2'], BlogPost::orderBy('id')->pluck('slug')->all());
        $this->app['auth']->forgetGuards();
        $this->get('/blog/judul-sama')->assertNotFound();
    }

    public function test_settings_change_identity_without_code(): void
    {
        $this->actingAs($this->admin())->put(route('admin.settings.update'), ['_tab' => 'identity', 'site_name' => 'Situs Akademik Baru', 'site_tagline' => 'Tagline', 'logo_text' => 'SAB'])
            ->assertRedirect(route('admin.settings.edit', ['tab' => 'identity']));
        $this->get('/')->assertSee('Situs Akademik Baru');
    }

    public function test_invalid_theme_color_is_rejected(): void
    {
        $this->actingAs($this->admin())->put(route('admin.settings.update'), ['_tab' => 'theme', 'theme_primary' => 'red;}</style><script>', 'theme_accent' => '#b8902f'])
            ->assertSessionHasErrors('theme_primary');
    }

    public function test_contact_form_stores_message_and_strips_tags(): void
    {
        $this->post('/contact', ['name' => '<b>Ani</b>', 'email' => 'ani@test.id', 'subject' => 'Kolaborasi', 'message' => 'Mohon informasi kolaborasi riset.'])->assertSessionHas('success');
        $this->assertDatabaseHas('contact_messages', ['name' => 'Ani', 'status' => 'new']);
        $msg = ContactMessage::first();
        $this->actingAs($this->admin())->get(route('admin.messages.show', $msg))->assertOk();
        $this->assertSame('read', $msg->fresh()->status);
    }

    public function test_admin_can_block_member_but_not_self(): void
    {
        $admin = $this->admin();
        $m = $this->member();
        $this->actingAs($admin)->patch(route('admin.members.status', $m))->assertSessionHas('success');
        $this->assertSame('blocked', $m->fresh()->status);
        $this->actingAs($admin)->patch(route('admin.members.status', $admin))->assertStatus(422);
    }

    public function test_publication_doi_validation(): void
    {
        $admin = $this->admin();
        $base = ['title' => 'Paper', 'authors' => 'Ahmadi, F. N.', 'type' => 'journal', 'year' => 2025];
        $this->actingAs($admin)->post(route('admin.publications.store'), $base + ['doi' => 'bukan-doi'])->assertSessionHasErrors('doi');
        $this->actingAs($admin)->post(route('admin.publications.store'), $base + ['doi' => '10.1016/j.eswa.2025.123456'])->assertSessionHasNoErrors();
        $this->get('/publications')->assertSee('https://doi.org/10.1016/j.eswa.2025.123456', false);
    }

    public function test_profile_sections_crud(): void
    {
        $admin = $this->admin();
        $this->actingAs($admin)->post(route('admin.profile.items.store', 'education'), ['degree' => 'S2', 'major' => 'Ilmu Komputer', 'institution' => 'UGM'])->assertSessionHas('success');
        $this->get('/about')->assertSee('UGM');
        $id = \App\Models\EducationHistory::first()->id;
        $this->actingAs($admin)->delete(route('admin.profile.items.destroy', ['education', $id]))->assertSessionHas('success');
        $this->assertDatabaseCount('education_histories', 0);
    }

    public function test_database_backup_and_restore(): void
    {
        $admin = $this->admin();
        $this->actingAs($admin)->post(route('admin.backups.store'), ['type' => 'database'])->assertSessionHas('success');
        $backup = \App\Models\Backup::firstOrFail();
        Storage::disk('private')->assertExists('backups/' . $backup->file_name);
        $sql = Storage::disk('private')->get('backups/' . $backup->file_name);
        $this->assertStringContainsString('CREATE TABLE `books`', $sql);
        $this->assertStringContainsString($admin->email, $sql);

        $this->actingAs($admin)->post(route('admin.backups.restore', $backup), ['password' => 'salah'])->assertSessionHasErrors('password');
    }

    public function test_browser_rendered_preview_is_assembled_into_pdf(): void
    {
        $book = $this->book(['preview_path' => null]);
        $this->actingAs($this->admin())->post(route('admin.books.preview.images', $book), [
            'pages' => [UploadedFile::fake()->image('p1.jpg', 600, 850), UploadedFile::fake()->image('p2.jpg', 600, 850)],
        ], ['Accept' => 'application/json'])->assertOk()->assertJson(['pages' => 2]);
        $path = $book->fresh()->preview_path;
        Storage::disk('private')->assertExists($path);
        $this->assertSame(2, (new \setasign\Fpdi\Fpdi())->setSourceFile(Storage::disk('private')->path($path)));
    }

    public function test_sitemap_and_robots(): void
    {
        $book = $this->book();
        $this->get('/sitemap.xml')->assertOk()->assertSee(route('books.show', $book), false);
        $this->get('/robots.txt')->assertOk()->assertSee('Disallow: /admin');
    }
}
