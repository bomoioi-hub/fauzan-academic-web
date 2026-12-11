<?php

namespace Tests\Feature;

use App\Models\Publication;
use Database\Seeders\PublicationSeeder;
use Tests\TestCase;

class PublicationSeederTest extends TestCase
{
    public function test_real_publications_replace_demo_entries_and_render(): void
    {
        Publication::create(['title' => 'Judul Demo (contoh)', 'authors' => 'X', 'type' => 'journal', 'year' => 2025]);

        $this->seed(PublicationSeeder::class);
        $this->seed(PublicationSeeder::class); // idempoten

        $this->assertSame(count(PublicationSeeder::rows()) + count(PublicationSeeder::books()), Publication::count());
        $this->assertDatabaseMissing('publications', ['title' => 'Judul Demo (contoh)']);

        $this->get(route('publications.index'))->assertOk()
            ->assertSee('Queueing Theory Meets Pilgrimage Logistics')
            ->assertSee('https://doi.org/10.1109/iccai65301.2025.11279643', false);
        $this->get(route('publications.index', ['type' => 'conference']))->assertOk()
            ->assertDontSee('KUTA-TRANSPARAN');

        // Buku: judul miring, editor, penerbit, ISBN
        $this->get(route('publications.index', ['type' => 'book']))->assertOk()
            ->assertSee('Wijaya, D. A. (2016). <em>Mengenal Bitcoin dan Cryptocurrency</em> (F. Nurahmadi &amp; V. Sitepu, Eds.). Puspantara. ISBN 9786027363441.', false)
            ->assertSee('Nasution, M. (2015). <em>Politik Hukum dalam Sistem Ketatanegaraan Indonesia</em> (F. N. Ahmadi, Ed.).', false);
        $this->get(route('publications.index', ['type' => 'book_chapter']))->assertOk()
            ->assertSee('In <em>Resilient Landscapes and Livelihoods', false);

        // Semua DOI lolos aturan validasi yang dipakai form admin
        foreach (PublicationSeeder::rows() as $r) {
            if ($r[10]) {
                $this->assertMatchesRegularExpression('#^10\.\d{4,9}/\S+$#i', $r[10], $r[0]);
            }
        }
    }
}
