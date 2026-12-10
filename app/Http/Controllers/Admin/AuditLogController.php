<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use Illuminate\Http\Request;

class AuditLogController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q'));
        return view('admin.audit', [
            'logs' => AuditLog::with('user')
                ->when($request->query('action'), fn ($x, $a) => $x->where('action', 'like', $a . '%'))
                ->when($q !== '', fn ($x) => $x->where(fn ($w) => $w->where('description', 'like', "%{$q}%")->orWhere('ip_address', 'like', "%{$q}%")))
                ->when($request->query('date'), fn ($x, $d) => $x->whereDate('created_at', $d))
                ->latest('created_at')->paginate(30)->withQueryString(),
            'actions' => AuditLog::selectRaw("SUBSTRING_INDEX(action, '.', 1) as grp")->distinct()->pluck('grp'),
            'q' => $q,
        ]);
    }
}
