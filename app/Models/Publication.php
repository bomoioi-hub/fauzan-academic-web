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

    protected $fillable = ['title', 'authors', 'type', 'venue', 'publisher', 'indexing', 'year', 'volume', 'issue', 'pages', 'doi', 'url', 'abstract', 'is_featured'];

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

    public function typeLabel(): string { return self::TYPES[$this->type] ?? $this->type; }

    /** Sitasi gaya APA 7 sederhana */
    public function apaCitation(): string
    {
        $s = e($this->authors) . ' (' . $this->year . '). ' . e($this->title) . '.';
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
        return $s;
    }
}
