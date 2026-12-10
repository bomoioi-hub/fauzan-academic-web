<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Skill extends Model
{
    public const CATEGORIES = ['expertise' => 'Bidang Keahlian', 'technical' => 'Teknis', 'teaching' => 'Pengajaran'];

    protected $fillable = ['profile_id', 'name', 'category', 'level', 'icon', 'sort_order'];

    public function profile() { return $this->belongsTo(Profile::class); }
}
