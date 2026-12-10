@extends('layouts.admin')
@section('title', 'Pesan: ' . $message->subject)
@section('breadcrumb', 'Pengguna / Pesan Masuk / Detail')
@section('content')
<a href="{{ route('admin.messages.index') }}" class="small text-muted"><i class="bi bi-arrow-left"></i> Kotak masuk</a>
<div class="row g-4 mt-1">
    <div class="col-lg-8">
        <div class="adm-card">
            <h1 class="h4 serif">{{ $message->subject }}</h1>
            <div class="d-flex align-items-center gap-2 small text-muted mb-4"><i class="bi bi-person-circle"></i><strong class="text-body">{{ $message->name }}</strong> &lt;{{ $message->email }}&gt; · {{ tgl($message->created_at, 'l, j F Y H:i') }}</div>
            <div style="white-space: pre-line; font-size: 1.02rem; line-height: 1.75">{{ $message->message }}</div>
            <div class="form-section d-flex gap-2 flex-wrap">
                <a href="mailto:{{ $message->email }}?subject={{ rawurlencode('Re: ' . $message->subject) }}" class="btn btn-brand btn-sm"><i class="bi bi-reply me-1"></i>Balas via Email</a>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="adm-card">
            <h2>Status Pesan</h2>
            <form method="POST" action="{{ route('admin.messages.update', $message) }}">@csrf @method('PATCH')
                <select name="status" class="form-select mb-2">@foreach(\App\Models\ContactMessage::STATUSES as $k => $v)<option value="{{ $k }}" @selected($message->status === $k)>{{ $v }}</option>@endforeach</select>
                <button class="btn btn-outline-brand btn-sm w-100">Ubah Status</button>
            </form>
            <table class="meta-table small mt-3"><tr><th>IP</th><td>{{ $message->ip_address }}</td></tr><tr><th>Dibaca</th><td>{{ $message->read_at ? tgl($message->read_at, 'j M Y H:i') : '-' }}</td></tr></table>
            <form method="POST" action="{{ route('admin.messages.destroy', $message) }}" class="mt-3" data-confirm="Hapus pesan ini?">@csrf @method('DELETE')<button class="btn btn-ghost btn-sm text-danger px-0"><i class="bi bi-trash me-1"></i>Hapus pesan</button></form>
        </div>
    </div>
</div>
@endsection
