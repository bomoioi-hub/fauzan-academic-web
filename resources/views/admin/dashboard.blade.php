@extends('layouts.admin')
@section('title', 'Dashboard')
@section('breadcrumb', 'Ringkasan aktivitas website')
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
    <div>
        <h1 class="adm-title">Selamat datang, {{ \Illuminate\Support\Str::before(auth()->user()->name, ',') }}</h1>
        <p class="text-muted mb-0 small">{{ tgl(now(), 'l, j F Y') }}</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.books.create') }}" class="btn btn-brand btn-sm"><i class="bi bi-plus-lg me-1"></i>Buku</a>
        <a href="{{ route('admin.posts.create') }}" class="btn btn-outline-brand btn-sm"><i class="bi bi-pencil me-1"></i>Artikel</a>
    </div>
</div>

<div class="row g-3 mb-4">
    @foreach([
        ['bi-people', $stats['members'], 'Total anggota', '+' . $stats['members_new'] . ' dalam 30 hari'],
        ['bi-book', $stats['books'], 'Total e-book', null],
        ['bi-journal-text', $stats['posts'], 'Total artikel', null],
        ['bi-eye', number_format($stats['reads']), 'Total pembacaan buku', null],
        ['bi-download', number_format($stats['downloads']), 'Total unduhan', null],
        ['bi-graph-up', number_format($stats['visits_30']), 'Kunjungan 30 hari', null],
    ] as [$ico, $num, $lbl, $sub])
        <div class="col-6 col-md-4 col-xl-2">
            <div class="kpi"><div class="ico"><i class="bi {{ $ico }}"></i></div><div class="num">{{ $num }}</div><div class="lbl">{{ $lbl }}</div>@if($sub)<div class="small text-success mt-1">{{ $sub }}</div>@endif</div>
        </div>
    @endforeach
</div>

<div class="row g-3 mb-3">
    <div class="col-xl-8">
        <div class="adm-card h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="mb-0" style="font-size: 1rem; font-family: var(--font-sans)">Statistik Pengunjung &amp; Pembacaan (14 hari)</h2>
                <div class="small d-flex gap-3"><span><i class="bi bi-square-fill" style="color: var(--brand-primary)"></i> Kunjungan</span><span><i class="bi bi-square-fill" style="color: var(--brand-accent)"></i> Pembaca buku</span></div>
            </div>
            @php
                $vals = $chart['visits']; $reads = $chart['reads'];
                $max = max(4, (int) ceil(max($vals->max(), $reads->max()) / 4) * 4);
                $W = 700; $H = 230; $pad = 28; $n = $vals->count(); $step = ($W - $pad * 2) / max(1, $n - 1);
                $pt = fn ($i, $v) => round($pad + $i * $step, 1) . ',' . round($H - $pad - ($v / $max) * ($H - $pad * 2), 1);
                $line = $vals->map(fn ($v, $i) => $pt($i, $v))->join(' ');
                $area = $pt(0, 0) . ' ' . $line . ' ' . $pt($n - 1, 0);
            @endphp
            <svg viewBox="0 0 {{ $W }} {{ $H }}" class="w-100" style="height: 260px" role="img" aria-label="Grafik kunjungan">
                @for($g = 0; $g <= 4; $g++)
                    @php $y = $pad + $g * ($H - $pad * 2) / 4; @endphp
                    <line x1="{{ $pad }}" x2="{{ $W - $pad }}" y1="{{ $y }}" y2="{{ $y }}" stroke="#ecebe7" stroke-width="1"/>
                    <text x="4" y="{{ $y + 4 }}" font-size="10" fill="#999">{{ round($max - $g * $max / 4) }}</text>
                @endfor
                @foreach($reads as $i => $v)
                    @php $bh = ($v / $max) * ($H - $pad * 2); @endphp
                    <rect x="{{ $pad + $i * $step - 6 }}" y="{{ $H - $pad - $bh }}" width="12" height="{{ $bh }}" rx="3" fill="var(--brand-accent)" opacity=".85"><title>{{ $chart['labels'][$i] }}: {{ $v }} pembaca</title></rect>
                @endforeach
                <polygon points="{{ $area }}" fill="var(--brand-primary)" opacity=".07"/>
                <polyline points="{{ $line }}" fill="none" stroke="var(--brand-primary)" stroke-width="2.5" stroke-linejoin="round"/>
                @foreach($vals as $i => $v)
                    @php [$cx, $cy] = explode(',', $pt($i, $v)); @endphp
                    <circle cx="{{ $cx }}" cy="{{ $cy }}" r="3.5" fill="#fff" stroke="var(--brand-primary)" stroke-width="2"><title>{{ $chart['labels'][$i] }}: {{ $v }} kunjungan ({{ $chart['uniques'][$i] }} unik)</title></circle>
                    @if($i % 2 === 0)<text x="{{ $cx }}" y="{{ $H - 6 }}" font-size="10" fill="#999" text-anchor="middle">{{ $chart['labels'][$i] }}</text>@endif
                @endforeach
            </svg>
            <p class="small text-muted mb-0">Statistik dihitung tanpa cookie pelacak pihak ketiga (bot dan perayap mesin pencari diabaikan).</p>
        </div>
    </div>
    <div class="col-xl-4">
        <div class="adm-card h-100">
            <div class="d-flex justify-content-between"><h2>Anggota Terbaru</h2><a href="{{ route('admin.members.index') }}" class="small">Semua</a></div>
            @forelse($latestMembers as $m)
                <a href="{{ route('admin.members.show', $m) }}" class="d-flex align-items-center gap-3 py-2 border-bottom text-body">
                    @include('partials.avatar', ['u' => $m, 'class' => ''])
                    <div class="lh-sm flex-grow-1 text-truncate"><div class="fw-medium text-truncate">{{ $m->name }}</div><div class="small text-muted text-truncate">{{ $m->email }}</div></div>
                    <span class="small text-muted text-nowrap">{{ $m->created_at->diffForHumans(null, true) }}</span>
                </a>
            @empty
                <div class="empty">Belum ada anggota.</div>
            @endforelse
            @if($stats['messages_new'])
                <a href="{{ route('admin.messages.index', ['status' => 'new']) }}" class="alert alert-warning small d-block mt-3 mb-0"><i class="bi bi-envelope me-2"></i>{{ $stats['messages_new'] }} pesan baru belum dibaca</a>
            @endif
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-6">
        <div class="adm-card h-100">
            <h2>Buku Populer</h2>
            <table class="table table-adm align-middle mb-0">
                <thead><tr><th>Buku</th><th class="text-end">Dibaca</th><th class="text-end">Unduh</th><th class="text-end">Dilihat</th></tr></thead>
                <tbody>
                @forelse($popularBooks as $b)
                    <tr>
                        <td><a href="{{ route('admin.books.edit', $b) }}" class="d-flex align-items-center gap-2 text-body">@if($b->coverUrl())<img src="{{ $b->coverUrl() }}" class="thumb-sm" alt="" style="width:30px;height:44px">@endif<span class="text-truncate" style="max-width: 220px">{{ $b->title }}</span></a></td>
                        <td class="text-end">{{ (int) $b->reads }}</td><td class="text-end">{{ $b->download_histories_count }}</td><td class="text-end">{{ $b->views }}</td>
                    </tr>
                @empty <tr><td colspan="4" class="empty">Belum ada data.</td></tr> @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="adm-card h-100">
            <h2>Artikel Populer</h2>
            <table class="table table-adm align-middle mb-0">
                <thead><tr><th>Artikel</th><th>Status</th><th class="text-end">Dibaca</th></tr></thead>
                <tbody>
                @forelse($popularPosts as $p)
                    <tr><td><a href="{{ route('admin.posts.edit', $p) }}" class="text-body d-inline-block text-truncate" style="max-width: 280px">{{ $p->title }}</a></td><td><span class="st {{ $p->isVisible() ? 'st-green' : 'st-gray' }}">{{ $p->displayStatus() }}</span></td><td class="text-end">{{ number_format($p->views) }}</td></tr>
                @empty <tr><td colspan="3" class="empty">Belum ada artikel.</td></tr> @endforelse
                </tbody>
            </table>
            <h2 class="mt-4">Aktivitas Terakhir</h2>
            @foreach($recentLogs as $log)
                <div class="d-flex gap-2 small py-1"><span class="text-muted text-nowrap">{{ $log->created_at->diffForHumans() }}</span><span class="text-truncate">{{ $log->description }}</span></div>
            @endforeach
        </div>
    </div>
</div>
@endsection
