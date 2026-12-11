<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use App\Models\Book;
use Illuminate\Support\Facades\Cache;

class SeoController extends Controller
{
    public function sitemap()
    {
        $xml = Cache::remember('sitemap.xml', 3600, function () {
            $urls = [
                ['loc' => route('home'), 'priority' => '1.0'],
                ['loc' => route('about'), 'priority' => '0.8'],
                ['loc' => route('books.index'), 'priority' => '0.9'],
                ['loc' => route('publications.index'), 'priority' => '0.8'],
                ['loc' => route('opinions.index'), 'priority' => '0.7'],
                ['loc' => route('blog.index'), 'priority' => '0.8'],
                ['loc' => route('contact'), 'priority' => '0.5'],
            ];
            foreach (Book::published()->get(['slug', 'updated_at']) as $b) {
                $urls[] = ['loc' => route('books.show', $b), 'lastmod' => $b->updated_at->toAtomString(), 'priority' => '0.7'];
            }
            foreach (BlogPost::visible()->get(['slug', 'updated_at']) as $p) {
                $urls[] = ['loc' => route('blog.show', $p), 'lastmod' => $p->updated_at->toAtomString(), 'priority' => '0.6'];
            }
            // Disusun langsung (tanpa Blade): pada server dengan short_open_tag=On,
            // teks "<?xml" di template dibaca sebagai tag pembuka PHP.
            $xml = '<' . '?xml version="1.0" encoding="UTF-8"?' . '>' . "\n"
                . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
            foreach ($urls as $u) {
                $xml .= "  <url>\n    <loc>" . htmlspecialchars($u['loc'], ENT_XML1) . "</loc>\n";
                if (! empty($u['lastmod'])) {
                    $xml .= '    <lastmod>' . $u['lastmod'] . "</lastmod>\n";
                }
                $xml .= '    <priority>' . $u['priority'] . "</priority>\n  </url>\n";
            }
            return $xml . "</urlset>\n";
        });

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }

    public function robots()
    {
        $body = "User-agent: *\nDisallow: /admin\nDisallow: /member\nDisallow: /read/\nDisallow: /login\nDisallow: /register\nAllow: /\n\nSitemap: " . route('sitemap') . "\n";
        return response($body, 200, ['Content-Type' => 'text/plain']);
    }
}
