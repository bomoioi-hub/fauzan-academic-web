<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BookDownloadHistory extends Model
{
    public const UPDATED_AT = null;

    protected $fillable = ['user_id', 'book_id', 'ip_address', 'user_agent'];

    public function user() { return $this->belongsTo(User::class); }
    public function book() { return $this->belongsTo(Book::class)->withTrashed(); }
}
