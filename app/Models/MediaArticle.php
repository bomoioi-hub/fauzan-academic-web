<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MediaArticle extends Model
{
    use SoftDeletes;

    public const TOPICS = [
        'technology' => 'Teknologi & AI',
        'law' => 'Hukum & Tata Kelola',
        'economy' => 'Koperasi & Ekonomi',
        'public' => 'Kebijakan Publik',
    ];

    protected $fillable = ['title', 'outlet', 'published_at', 'url', 'co_authors', 'topic', 'summary', 'is_featured'];

    protected $casts = ['published_at' => 'date', 'is_featured' => 'boolean'];

    public function topicLabel(): string { return __(self::TOPICS[$this->topic] ?? $this->topic); }

    /** Tanggal gaya Indonesia, mis. "7 November 2026". */
    public function dateLabel(): string { return $this->published_at?->copy()->locale(app()->getLocale())->translatedFormat('j F Y') ?? ''; }

    /** Sitasi APA 7 untuk artikel surat kabar daring. */
    public function apaCitation(string $owner = 'Ahmadi, F. N.'): string
    {
        $authors = $owner . ($this->co_authors ? ', & ' . $this->co_authors : '');
        $d = $this->published_at;
        return e($authors) . ' (' . $d->year . ', ' . $d->copy()->locale('id')->translatedFormat('j F') . '). ' . e($this->title) . '. <em>' . e($this->outlet) . '</em>. ' . e($this->url);
    }
}
