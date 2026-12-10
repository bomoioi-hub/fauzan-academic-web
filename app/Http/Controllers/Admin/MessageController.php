<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Services\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MessageController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');
        return view('admin.messages.index', [
            'messages' => ContactMessage::when($status, fn ($q) => $q->where('status', $status))->latest()->paginate(20)->withQueryString(),
            'counts' => ContactMessage::selectRaw('status, COUNT(*) c')->groupBy('status')->pluck('c', 'status'),
            'status' => $status,
        ]);
    }

    public function show(ContactMessage $message)
    {
        if ($message->status === 'new') {
            $message->update(['status' => 'read', 'read_at' => now()]);
        }
        return view('admin.messages.show', compact('message'));
    }

    public function update(Request $request, ContactMessage $message)
    {
        $data = $request->validate(['status' => ['required', Rule::in(array_keys(ContactMessage::STATUSES))]]);
        $message->update($data);
        AuditLogger::log('message.status', 'Mengubah status pesan menjadi ' . ContactMessage::STATUSES[$data['status']], $message);
        return back()->with('success', 'Status pesan diperbarui.');
    }

    public function destroy(ContactMessage $message)
    {
        $message->delete();
        AuditLogger::log('message.deleted', 'Menghapus pesan dari ' . $message->email, $message);
        return redirect()->route('admin.messages.index')->with('success', 'Pesan dihapus.');
    }
}
