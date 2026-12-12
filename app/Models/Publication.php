<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Publication extends Model
{
    use SoftDeletes;

    public const TYPES = [
        'journal' => 'Artikel Jurnal', 'conference' => 'Prosiding Konferensi',
        'book_chapter' => 'Bab Buku', 'book' => 'Buku', 'other' => 'Lainnya',
    ];

    protected $fillable = ['title', 'authors', 'type', 'venue', 'publisher', 'indexing', 'year', 'volume', 'issue', 'pages', 'doi', 'isbn', 'editors', 'url', 'abstract', 'is_featured'];

    protected $casts = ['is_featured' => 'boolean'];

    public function doiUrl(): ?string
    {
        if (! $this->doi) {
            return null;
        }
        $doi = preg_replace('#^https?://(dx\.)?doi\.org/#i', '', trim($this->doi));
        return 'https://doi.org/' . $doi;
    }

    public function link(): ?string
    {
        return $this->doiUrl() ?? $this->url;
    }

    public function typeLabel(): string { return __(self::TYPES[$this->type] ?? $this->type); }

    /**
     * Sitasi gaya APA 7. Buku: judul miring lalu penerbit; bab buku: "In" + judul
     * buku miring; artikel/prosiding: nama wadah miring, volume miring, (nomor), halaman.
     * Editor ditulis "(X & Y, Eds.)" setelah judul buku. Semua teks di-escape.
     */
    public function apaCitation(): string
    {
        $s = e($this->authors) . ' (' . $this->year . '). ';
        $eds = $this->editors ? ' (' . e($this->editors) . ', ' . (str_contains($this->editors, '&') ? 'Eds.' : 'Ed.') . ')' : '';

        if ($this->type === 'book') {
            $s .= '<em>' . e($this->title) . '</em>' . $eds . '.';
            if ($this->publisher) {
                $s .= ' ' . e($this->publisher) . '.';
            }
        } elseif ($this->type === 'book_chapter') {
            $s .= e($this->title) . '.';
            if ($this->venue) {
                $s .= ' In <em>' . e($this->venue) . '</em>' . $eds . ($this->pages ? ' (pp. ' . e($this->pages) . ')' : '') . '.';
            }
            if ($this->publisher) {
                $s .= ' ' . e($this->publisher) . '.';
            }
        } else {
            $s .= e($this->title) . '.';
            if ($this->venue) {
                $s .= ' <em>' . e($this->venue) . '</em>';
                if ($this->volume) {
                    $s .= ', <em>' . e($this->volume) . '</em>';
                }
                if ($this->issue) {
                    $s .= '(' . e($this->issue) . ')';
                }
                if ($this->pages) {
                    $s .= ', ' . e($this->pages);
                }
                $s .= '.';
            }
        }
        if ($this->isbn) {
            $s .= ' ISBN ' . e($this->isbn) . '.';
        }
        return $s;
    }
}
