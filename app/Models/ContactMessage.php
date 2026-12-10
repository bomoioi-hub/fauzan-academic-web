<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactMessage extends Model
{
    public const STATUSES = ['new' => 'Baru', 'read' => 'Dibaca', 'replied' => 'Dibalas', 'archived' => 'Diarsipkan'];

    protected $fillable = ['name', 'email', 'subject', 'message', 'status', 'ip_address', 'user_agent', 'read_at'];

    protected $casts = ['read_at' => 'datetime'];
}
