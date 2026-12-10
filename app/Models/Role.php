<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    public const SUPER_ADMIN = 'super_admin';
    public const MEMBER = 'member';

    protected $fillable = ['code', 'name', 'description'];

    public function permissions() { return $this->belongsToMany(Permission::class, 'role_permissions'); }
    public function users() { return $this->hasMany(User::class); }

    public static function idFor(string $code): ?int
    {
        return static::where('code', $code)->value('id');
    }
}
