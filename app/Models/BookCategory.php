<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BookCategory extends Model
{
    protected $fillable = ['name', 'slug', 'description', 'sort_order'];

    public function books() { return $this->belongsToMany(Book::class, 'book_category_relations'); }
}
