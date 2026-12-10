<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model
{
    public const UPDATED_AT = null;

    protected $fillable = ['user_id', 'action', 'subject_type', 'subject_id', 'description', 'properties', 'ip_address', 'user_agent'];

    protected $casts = ['properties' => 'array'];

    public function user() { return $this->belongsTo(User::class)->withTrashed(); }
}
