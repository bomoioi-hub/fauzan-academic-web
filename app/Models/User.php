<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;
use App\Notifications\VerifyEmailNotification;
use App\Notifications\ResetPasswordNotification;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'role_id', 'name', 'email', 'password', 'avatar_path', 'institution', 'phone',
        'status', 'privacy_accepted_at', 'last_login_at', 'last_login_ip', 'email_verified_at',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'privacy_accepted_at' => 'datetime',
            'last_login_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    private ?array $permissionCache = null;

    public function role() { return $this->belongsTo(Role::class); }
    public function readingHistories() { return $this->hasMany(BookReadingHistory::class); }
    public function downloadHistories() { return $this->hasMany(BookDownloadHistory::class); }
    public function bookmarks() { return $this->hasMany(Bookmark::class); }
    public function favoriteBooks() { return $this->belongsToMany(Book::class, 'bookmarks')->withTimestamps(); }
    public function grantedBooks() { return $this->belongsToMany(Book::class, 'book_user_access')->withPivot('granted_at'); }

    public function hasRole(string ...$codes): bool
    {
        return in_array($this->role?->code, $codes, true);
    }

    public function isSuperAdmin(): bool { return $this->hasRole(Role::SUPER_ADMIN); }
    public function isActive(): bool { return $this->status === 'active'; }

    public function hasPermission(string $code): bool
    {
        if ($this->isSuperAdmin()) {
            return true;
        }
        if ($this->permissionCache === null) {
            $this->permissionCache = $this->role?->permissions()->pluck('code')->all() ?? [];
        }
        return in_array($code, $this->permissionCache, true);
    }

    public function avatarUrl(): ?string
    {
        return $this->avatar_path ? Storage::disk('public')->url($this->avatar_path) : null;
    }

    public function initials(): string
    {
        $parts = preg_split('/\s+/', trim(preg_replace('/^(Dr\.|Prof\.)\s*/i', '', $this->name)));
        return strtoupper(mb_substr($parts[0] ?? 'U', 0, 1) . mb_substr($parts[1] ?? '', 0, 1));
    }

    public function sendEmailVerificationNotification(): void
    {
        $this->notify(new VerifyEmailNotification());
    }

    public function sendPasswordResetNotification($token): void
    {
        $this->notify(new ResetPasswordNotification($token));
    }
}
