<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Profile extends Model
{
    protected $fillable = [
        'full_name', 'front_title', 'back_title', 'position', 'institution', 'department',
        'headline', 'short_bio', 'biography', 'research_interests', 'photo_path', 'cv_path',
    ];

    public function educations() { return $this->hasMany(EducationHistory::class)->orderBy('sort_order')->orderByDesc('end_year'); }
    public function experiences() { return $this->hasMany(Experience::class)->orderByDesc('is_current')->orderByDesc('start_year')->orderBy('sort_order'); }
    public function skills() { return $this->hasMany(Skill::class)->orderBy('sort_order'); }
    public function activities() { return $this->hasMany(AcademicActivity::class)->orderByDesc('activity_date'); }

    public static function main(): self
    {
        return static::query()->first() ?? new static(['full_name' => config('app.name')]);
    }

    public function displayName(): string
    {
        return trim(($this->front_title ? $this->front_title . ' ' : '') . $this->full_name . ($this->back_title ? ', ' . $this->back_title : ''));
    }

    public function interestList(): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\r?\n|,/', (string) $this->research_interests))));
    }

    public function photoUrl(): ?string
    {
        return $this->photo_path ? Storage::disk('public')->url($this->photo_path) : null;
    }
}
