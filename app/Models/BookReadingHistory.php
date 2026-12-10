<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BookReadingHistory extends Model
{
    protected $fillable = ['user_id', 'book_id', 'last_page', 'total_pages', 'read_count', 'last_read_at'];

    protected $casts = ['last_read_at' => 'datetime'];

    public function user() { return $this->belongsTo(User::class); }
    public function book() { return $this->belongsTo(Book::class)->withTrashed(); }

    public function progress(): int
    {
        if (! $this->total_pages) {
            return 0;
        }
        return (int) min(100, round($this->last_page / $this->total_pages * 100));
    }
}
