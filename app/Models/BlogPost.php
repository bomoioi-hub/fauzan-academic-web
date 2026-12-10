<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class BlogPost extends Model
{
    use SoftDeletes;

    public const STATUSES = ['draft' => 'Draft', 'scheduled' => 'Terjadwal', 'published' => 'Terbit'];

    protected $fillable = [
        'blog_category_id', 'author_id', 'title', 'slug', 'excerpt', 'content', 'featured_image',
        'status', 'published_at', 'is_featured', 'seo_title', 'meta_description', 'reading_minutes',
    ];

    protected $casts = ['published_at' => 'datetime', 'is_featured' => 'boolean'];

    public function getRouteKeyName(): string { return 'slug'; }

    public function category() { return $this->belongsTo(BlogCategory::class, 'blog_category_id'); }
    public function author() { return $this->belongsTo(User::class, 'author_id'); }
    public function tags() { return $this->belongsToMany(BlogTag::class, 'blog_post_tags'); }

    /** Artikel yang tampil ke publik: status terbit/terjadwal dan waktu terbit sudah lewat. */
    public function scopeVisible(Builder $q): Builder
    {
        return $q->whereIn('status', ['published', 'scheduled'])
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }

    public function isVisible(): bool
    {
        return in_array($this->status, ['published', 'scheduled'], true) && $this->published_at && $this->published_at->lte(now());
    }

    public function imageUrl(): ?string
    {
        return $this->featured_image ? Storage::disk('public')->url($this->featured_image) : null;
    }

    public function displayStatus(): string
    {
        if ($this->status === 'scheduled' && $this->published_at?->lte(now())) {
            return 'Terbit';
        }
        return self::STATUSES[$this->status] ?? $this->status;
    }
}
