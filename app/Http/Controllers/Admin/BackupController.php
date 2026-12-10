<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Backup;
use App\Services\AuditLogger;
use App\Services\BackupService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class BackupController extends Controller
{
    public function index()
    {
        return view('admin.backups', [
            'backups' => Backup::with('creator')->latest()->paginate(20),
            'zipAvailable' => class_exists(\ZipArchive::class),
        ]);
    }

    public function store(Request $request, BackupService $service)
    {
        $type = $request->validate(['type' => ['required', Rule::in(['database', 'files'])]])['type'];
        @set_time_limit(300);
        try {
            $backup = $type === 'database' ? $service->backupDatabase($request->user()->id) : $service->backupFiles($request->user()->id);
        } catch (\Throwable $e) {
            report($e);
            return back()->with('error', 'Backup gagal: ' . $e->getMessage());
        }
        AuditLogger::log('backup.created', 'Membuat backup ' . $type . ': ' . $backup->file_name, $backup);
        return back()->with('success', 'Backup berhasil dibuat: ' . $backup->file_name);
    }

    public function download(Backup $backup, BackupService $service)
    {
        abort_unless(is_file($service->path($backup)), 404);
        AuditLogger::log('backup.downloaded', 'Mengunduh backup: ' . $backup->file_name, $backup);
        return response()->download($service->path($backup));
    }

    public function restore(Request $request, Backup $backup, BackupService $service)
    {
        $request->validate(['password' => ['required', 'current_password']], ['password.current_password' => 'Password konfirmasi salah.']);
        abort_unless(is_file($service->path($backup)), 404);
        return $this->doRestore($request, $service, $backup->type, $service->path($backup), $backup->file_name);
    }

    public function uploadRestore(Request $request, BackupService $service)
    {
        $data = $request->validate([
            'password' => ['required', 'current_password'],
            'type' => ['required', Rule::in(['database', 'files'])],
            'backup_file' => ['required', 'file', 'max:512000'],
        ], ['password.current_password' => 'Password konfirmasi salah.']);
        $ext = strtolower($request->file('backup_file')->getClientOriginalExtension());
        if (($data['type'] === 'database' && $ext !== 'sql') || ($data['type'] === 'files' && $ext !== 'zip')) {
            return back()->with('error', 'Jenis berkas tidak sesuai: gunakan .sql untuk database dan .zip untuk berkas.');
        }
        return $this->doRestore($request, $service, $data['type'], $request->file('backup_file')->getRealPath(), $request->file('backup_file')->getClientOriginalName());
    }

    private function doRestore(Request $request, BackupService $service, string $type, string $path, string $name)
    {
        @set_time_limit(600);
        $userEmail = $request->user()->email;
        try {
            $count = $type === 'database' ? $service->restoreDatabase($path) : $service->restoreFiles($path);
        } catch (\Throwable $e) {
            report($e);
            return back()->with('error', 'Restore gagal: ' . $e->getMessage());
        }
        // Setelah restore database, sesi bisa tidak valid; audit dicatat dengan user_id null bila perlu.
        AuditLogger::log('backup.restored', "Restore {$type} dari {$name} oleh {$userEmail} ({$count} item)");
        return redirect()->route('admin.backups.index')->with('success', "Restore {$type} selesai ({$count} item diproses).");
    }

    public function destroy(Backup $backup, BackupService $service)
    {
        @unlink($service->path($backup));
        $backup->delete();
        AuditLogger::log('backup.deleted', 'Menghapus backup: ' . $backup->file_name);
        return back()->with('success', 'Berkas backup dihapus.');
    }
}
