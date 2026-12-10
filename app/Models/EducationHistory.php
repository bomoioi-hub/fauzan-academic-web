<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EducationHistory extends Model
{
    protected $fillable = ['profile_id', 'degree', 'major', 'institution', 'location', 'start_year', 'end_year', 'thesis_title', 'sort_order'];

    public function profile() { return $this->belongsTo(Profile::class); }
}
