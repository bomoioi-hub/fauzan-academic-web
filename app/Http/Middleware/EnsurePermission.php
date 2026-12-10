<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsurePermission
{
    public function handle(Request $request, Closure $next, string $permission)
    {
        if (! $request->user()?->hasPermission($permission)) {
            abort(403, 'Anda tidak memiliki izin untuk tindakan ini.');
        }
        return $next($request);
    }
}
