<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Backup extends Model
{
    protected $fillable = ['type', 'file_name', 'size', 'created_by'];

    public function creator() { return $this->belongsTo(User::class, 'created_by'); }
}
