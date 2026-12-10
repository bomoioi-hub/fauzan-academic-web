@extends('layouts.admin')
@section('title', 'Backup & Restore')
@section('breadcrumb', 'Keamanan / Backup & Restore')
@section('content')
<h1 class="adm-title mb-1">Backup &amp; Restore</h1>
<p class="text-muted small mb-4">Cadangkan database dan berkas unggahan secara berkala, lalu simpan salinannya di luar server (Google Drive/flashdisk).</p>
<div class="row g-4 mb-4">
    <div class="col-md-6">
        <div class="adm-card h-100">
            <h2><i class="bi bi-database me-2 text-accent"></i>Backup Database</h2>
            <p class="small text-muted">Ekspor seluruh tabel ke berkas .sql (tanpa memerlukan mysqldump). Berisi data anggota, buku, artikel, dan pengaturan.</p>
            <form method="POST" action="{{ route('admin.backups.store') }}">@csrf<input type="hidden" name="type" value="database"><button class="btn btn-brand"><i class="bi bi-download me-1"></i>Buat Backup Database</button></form>
        </div>
    </div>
    <div class="col-md-6">
        <div class="adm-card h-100">
            <h2><i class="bi bi-folder-symlink me-2 text-accent"></i>Backup Berkas</h2>
            <p class="small text-muted">Arsip ZIP berisi PDF e-book, sampul, foto, dan gambar artikel.</p>
            @if($zipAvailable)
                <form method="POST" action="{{ route('admin.backups.store') }}">@csrf<input type="hidden" name="type" value="files"><button class="btn btn-brand"><i class="bi bi-file-zip me-1"></i>Buat Backup Berkas</button></form>
            @else
                <div class="alert alert-warning small mb-0">Ekstensi PHP <code>zip</code> belum aktif. Aktifkan di php.ini.</div>
            @endif
        </div>
    </div>
</div>
<div class="adm-card p-0 mb-4"><div class="table-responsive">
<table class="table table-adm align-middle mb-0">
    <thead><tr><th class="ps-3">Berkas</th><th>Jenis</th><th>Ukuran</th><th>Dibuat</th><th class="text-end pe-3">Aksi</th></tr></thead>
    <tbody>
    @forelse($backups as $b)
        <tr>
            <td class="ps-3 fw-medium"><i class="bi {{ $b->type === 'database' ? 'bi-filetype-sql' : 'bi-file-zip' }} me-2"></i>{{ $b->file_name }}</td>
            <td><span class="st {{ $b->type === 'database' ? 'st-blue' : 'st-amber' }}">{{ $b->type === 'database' ? 'Database' : 'Berkas' }}</span></td>
            <td class="small">{{ number_format($b->size / 1024, 1) }} KB</td>
            <td class="small text-muted">{{ tgl($b->created_at, 'j M Y H:i') }} · {{ $b->creator->name ?? '-' }}</td>
            <td class="text-end pe-3 text-nowrap">
                <a href="{{ route('admin.backups.download', $b) }}" class="btn btn-ghost btn-sm" title="Unduh"><i class="bi bi-download"></i></a>
                <button class="btn btn-ghost btn-sm text-warning" title="Restore" data-bs-toggle="modal" data-bs-target="#restore-{{ $b->id }}"><i class="bi bi-arrow-counterclockwise"></i></button>
                <form method="POST" action="{{ route('admin.backups.destroy', $b) }}" class="d-inline" data-confirm="Hapus berkas backup ini?">@csrf @method('DELETE')<button class="btn btn-ghost btn-sm text-danger" title="Hapus"><i class="bi bi-trash"></i></button></form>
                <div class="modal fade text-start" id="restore-{{ $b->id }}" tabindex="-1"><div class="modal-dialog"><form method="POST" action="{{ route('admin.backups.restore', $b) }}" class="modal-content">@csrf
                    <div class="modal-header"><h5 class="modal-title">Restore {{ $b->file_name }}</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                    <div class="modal-body"><div class="alert alert-danger small">{{ $b->type === 'database' ? 'Seluruh data saat ini akan DIGANTI dengan isi backup. Data yang dibuat setelah backup akan hilang.' : 'Berkas dengan nama sama akan ditimpa.' }} Buat backup terbaru terlebih dahulu bila ragu.</div><label class="form-label">Konfirmasi dengan password Anda</label><input type="password" name="password" class="form-control" required autocomplete="current-password"></div>
                    <div class="modal-footer"><button type="button" class="btn btn-ghost" data-bs-dismiss="modal">Batal</button><button class="btn btn-accent">Restore Sekarang</button></div>
                </form></div></div>
            </td>
        </tr>
    @empty
        <tr><td colspan="5" class="empty">Belum ada backup.</td></tr>
    @endforelse
    </tbody>
</table></div></div>
<div class="adm-card" style="max-width: 720px">
    <h2><i class="bi bi-upload me-2 text-accent"></i>Restore dari Berkas Unggahan</h2>
    <p class="small text-muted">Gunakan untuk memindahkan data dari komputer lokal (XAMPP) ke hosting, atau sebaliknya.</p>
    <form method="POST" action="{{ route('admin.backups.upload-restore') }}" enctype="multipart/form-data" class="row g-2" data-confirm="Lanjutkan restore? Data saat ini dapat tertimpa.">
        @csrf
        <div class="col-md-4"><select name="type" class="form-select"><option value="database">Database (.sql)</option><option value="files">Berkas (.zip)</option></select></div>
        <div class="col-md-8"><input type="file" name="backup_file" class="form-control" accept=".sql,.zip" required></div>
        <div class="col-md-8"><input type="password" name="password" class="form-control" placeholder="Password Anda untuk konfirmasi" required autocomplete="current-password"></div>
        <div class="col-md-4"><button class="btn btn-accent w-100">Restore</button></div>
    </form>
</div>
@endsection
