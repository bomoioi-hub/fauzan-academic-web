<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class Book extends Model
{
    use SoftDeletes;

    public const ACCESS_MODES = [
        'read_only' => 'Hanya baca online',
        'read_download' => 'Baca online & unduh',
        'restricted' => 'Hanya anggota tertentu',
    ];

    public const AVAILABILITY = [
        'available' => 'Tersedia',
        'coming_soon' => 'Segera Hadir',
        'unavailable' => 'Tidak Tersedia',
    ];

    protected $fillable = [
        'title', 'slug', 'subtitle', 'author', 'publisher', 'isbn', 'published_year', 'edition',
        'page_count', 'language', 'excerpt', 'description', 'table_of_contents', 'cover_path',
        'file_path', 'preview_path', 'file_format', 'file_size', 'preview_pages', 'access_mode',
        'restricted_allow_download', 'availability', 'status', 'is_featured', 'seo_title',
        'meta_description', 'created_by',
    ];

    protected $casts = [
        'is_featured' => 'boolean',
        'restricted_allow_download' => 'boolean',
    ];

    public function getRouteKeyName(): string { return 'slug'; }

    public function categories() { return $this->belongsToMany(BookCategory::class, 'book_category_relations'); }
    public function allowedUsers() { return $this->belongsToMany(User::class, 'book_user_access')->withPivot('granted_at'); }
    public function readingHistories() { return $this->hasMany(BookReadingHistory::class); }
    public function downloadHistories() { return $this->hasMany(BookDownloadHistory::class); }
    public function bookmarks() { return $this->hasMany(Bookmark::class); }

    public function scopePublished(Builder $q): Builder { return $q->where('status', 'published'); }

    public function coverUrl(): ?string
    {
        return $this->cover_path ? Storage::disk('public')->url($this->cover_path) : null;
    }

    public function hasFile(): bool
    {
        return $this->file_path && Storage::disk('private')->exists($this->file_path);
    }

    public function isReadable(): bool
    {
        return $this->status === 'published' && $this->availability === 'available' && $this->hasFile();
    }

    public function accessLabel(): string { return __(self::ACCESS_MODES[$this->access_mode] ?? $this->access_mode); }
    public function availabilityLabel(): string { return __(self::AVAILABILITY[$this->availability] ?? $this->availability); }

    public function readableFileSize(): string
    {
        $b = (int) $this->file_size;
        if ($b <= 0) {
            return '-';
        }
        $u = ['B', 'KB', 'MB', 'GB'];
        $i = (int) floor(log($b, 1024));
        return round($b / (1024 ** $i), 1) . ' ' . $u[$i];
    }

    public function tocLines(): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\r?\n/', (string) $this->table_of_contents))));
    }
}
