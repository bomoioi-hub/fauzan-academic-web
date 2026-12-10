<?php

namespace App\Services;

use App\Models\AuditLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class AuditLogger
{
    public static function log(string $action, ?string $description = null, ?Model $subject = null, array $properties = [], ?int $userId = null): void
    {
        try {
            $request = request();
            AuditLog::create([
                'user_id' => $userId ?? Auth::id(),
                'action' => $action,
                'subject_type' => $subject ? class_basename($subject) : null,
                'subject_id' => $subject?->getKey(),
                'description' => $description ? mb_substr($description, 0, 500) : null,
                'properties' => $properties ?: null,
                'ip_address' => $request?->ip(),
                'user_agent' => mb_substr((string) $request?->userAgent(), 0, 500),
            ]);
        } catch (\Throwable $e) {
            report($e); // audit tidak boleh menggagalkan aksi utama
        }
    }
}
