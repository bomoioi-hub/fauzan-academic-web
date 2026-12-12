<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Experience extends Model
{
    public const TYPES = ['academic' => 'Akademik', 'professional' => 'Profesional', 'organization' => 'Organisasi'];

    protected $fillable = ['profile_id', 'title', 'organization', 'type', 'start_year', 'end_year', 'is_current', 'description', 'sort_order'];

    protected $casts = ['is_current' => 'boolean'];

    public function profile() { return $this->belongsTo(Profile::class); }

    public function period(): string
    {
        return ($this->start_year ?: '?') . ' – ' . ($this->is_current ? __('Sekarang') : ($this->end_year ?: '?'));
    }
}
