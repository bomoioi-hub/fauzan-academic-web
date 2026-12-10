<?php

namespace App\Support;

use Symfony\Component\HtmlSanitizer\HtmlSanitizer as SymfonySanitizer;
use Symfony\Component\HtmlSanitizer\HtmlSanitizerConfig;

/** Membersihkan HTML dari editor WYSIWYG untuk mencegah XSS tersimpan. */
class HtmlSanitizer
{
    public static function clean(?string $html): string
    {
        $config = (new HtmlSanitizerConfig())
            ->allowSafeElements()
            ->allowElement('iframe', ['src', 'width', 'height', 'allowfullscreen', 'frameborder'])
            ->allowAttribute('class', ['p', 'span', 'pre', 'code', 'li', 'ol', 'ul', 'blockquote', 'h2', 'h3', 'h4', 'img', 'iframe'])
            ->allowAttribute('data-list', ['li'])
            ->allowLinkSchemes(['https', 'http', 'mailto'])
            ->allowMediaSchemes(['https', 'http'])
            ->allowRelativeLinks()
            ->allowRelativeMedias()
            ->forceAttribute('a', 'rel', 'noopener noreferrer')
            ->withMaxInputLength(500000);

        $clean = (new SymfonySanitizer($config))->sanitize((string) $html);

        // hanya izinkan iframe dari YouTube/Vimeo
        return preg_replace_callback('#<iframe[^>]*src="([^"]*)"[^>]*>.*?</iframe>#is', function ($m) {
            return preg_match('#^https://(www\.)?(youtube\.com|youtube-nocookie\.com|player\.vimeo\.com)/#', $m[1]) ? $m[0] : '';
        }, $clean);
    }

    public static function readingMinutes(string $html): int
    {
        $words = str_word_count(strip_tags($html));
        return max(1, (int) ceil($words / 200));
    }
}
