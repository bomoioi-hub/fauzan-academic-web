<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AcademicActivity extends Model
{
    protected $fillable = ['profile_id', 'title', 'role', 'organizer', 'activity_date', 'description', 'url'];

    protected $casts = ['activity_date' => 'date'];

    public function profile() { return $this->belongsTo(Profile::class); }
}
