<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PageVisit extends Model
{
    public $timestamps = false;

    protected $fillable = ['visit_date', 'path_group', 'hits', 'unique_visitors'];

    protected $casts = ['visit_date' => 'date'];
}
