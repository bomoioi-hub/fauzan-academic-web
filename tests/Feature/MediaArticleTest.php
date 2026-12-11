<?php

namespace Tests\Feature;

use App\Models\MediaArticle;
use Database\Seeders\MediaArticleSeeder;
use Tests\TestCase;

class MediaArticleTest extends TestCase
{
    public function test_seeder_is_idempotent_and_public_page_lists_articles(): void
    {
        $this->seed(MediaArticleSeeder::class);
        $this->seed(MediaArticleSeeder::class); // dijalankan dua kali tidak menggandakan data
        $this->assertSame(count(MediaArticleSeeder::ARTICLES), MediaArticle::count());

        $this->get(route('opinions.index'))->assertOk()
            ->assertSee('Ketika Alat Sadap Disalahgunakan', false)
            ->assertSee('7 November 2026')
            ->assertSee('dailyklik.id');

        $this->get(route('opinions.index', ['topic' => 'economy']))->assertOk()
            ->assertSee('Koperasi Superholding')
            ->assertDontSee('Ketika Alat Sadap Disalahgunakan');

        $this->get(route('home'))->assertOk()->assertSee('Tulisan di media massa');
        $this->get(route('sitemap'))->assertOk()->assertSee(route('opinions.index'));
    }

    public function test_admin_can_manage_media_articles_and_member_cannot(): void
    {
        $data = [
            'title' => 'Uji Opini', 'outlet' => 'Waspada', 'published_at' => '2026-12-01',
            'url' => 'https://waspada.id/opini/uji-opini', 'topic' => 'technology', 'summary' => 'Ringkasan.',
        ];
        $this->actingAs($this->member())->post(route('admin.media-articles.store'), $data)->assertForbidden();

        $admin = $this->admin();
        $this->actingAs($admin)->post(route('admin.media-articles.store'), $data)->assertRedirect(route('admin.media-articles.index'));
        $item = MediaArticle::where('url', $data['url'])->firstOrFail();
        $this->assertDatabaseHas('audit_logs', ['action' => 'media_article.created']);

        // URL ganda ditolak; tanggal di masa depan ditolak
        $this->actingAs($admin)->post(route('admin.media-articles.store'), $data)->assertSessionHasErrors('url');
        $this->actingAs($admin)->post(route('admin.media-articles.store'), ['published_at' => '2099-01-01', 'url' => 'https://a.id/b'] + $data)->assertSessionHasErrors('published_at');

        $this->actingAs($admin)->get(route('admin.media-articles.index'))->assertOk()->assertSee('Uji Opini');
        $this->actingAs($admin)->put(route('admin.media-articles.update', $item), ['title' => 'Uji Opini Revisi'] + $data)->assertRedirect();
        $this->assertSame('Uji Opini Revisi', $item->fresh()->title);
        $this->actingAs($admin)->delete(route('admin.media-articles.destroy', $item))->assertRedirect();
        $this->assertSoftDeleted($item);
    }
}
