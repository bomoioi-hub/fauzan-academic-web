@extends('layouts.admin')
@section('title', 'Dashboard')
@section('breadcrumb', 'Dashboard')
@section('content')
<div class="dash-head">
    <h1 class="adm-title">Ringkasan<span class="date">{{ tgl(now(), 'l, j F Y') }}</span></h1>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.books.create') }}" class="btn btn-brand btn-sm"><i class="bi bi-plus-lg me-1" aria-hidden="true"></i>Tambah buku</a>
        <a href="{{ route('admin.posts.create') }}" class="btn btn-outline-brand btn-sm">Tulis artikel</a>
    </div>
</div>

{{-- Strip statistik: angka saja, kunjungan di depan karena paling sering dipantau --}}
@php
    $cells = [
        ['Kunjungan 30 hari', $stats['visits_30'], null, true],
        ['Pembacaan buku', $stats['reads'], 'sepanjang waktu', false],
        ['Unduhan', $stats['downloads'], 'sepanjang waktu', false],
        ['Anggota', $stats['members'], $stats['members_new'] . ' baru dalam 30 hari', false],
        ['E-book', $stats['books'], null, false],
        ['Artikel blog', $stats['posts'], null, false],
    ];
@endphp
<div class="stat-strip">
    @foreach($cells as [$lbl, $val, $sub, $lead])
        <div class="cell {{ $lead ? 'lead' : '' }}">
            <div class="lbl">{{ $lbl }}</div>
            <div class="val {{ (int) $val === 0 ? 'zero' : '' }}">{{ number_format((int) $val, 0, ',', '.') }}</div>
            @if($sub)<div class="sub">{{ $sub }}</div>@endif
        </div>
    @endforeach
</div>

<div class="row g-4 mb-4">
    <div class="col-xl-8">
        <div class="adm-card h-100">
            @php
                $vals = $chart['visits']; $reads = $chart['reads']; $labels = $chart['labels'];
                $n = $vals->count();
                // Sumbu Y dengan langkah "bulat" (1, 2, 5 x 10^k) supaya tanda sumbu mudah dibaca
                $peakVal = max(1, $vals->max(), $reads->max());
                $raw = $peakVal / 4; $mag = 10 ** floor(log10($raw)); $norm = $raw / $mag;
                $stepY = ($norm <= 1 ? 1 : ($norm <= 2 ? 2 : ($norm <= 5 ? 5 : 10))) * $mag;
                $max = $stepY * (int) ceil($peakVal / $stepY);
                $W = 720; $H = 240; $L = 36; $R = 28; $T = 28; $B = 28;
                $sx = ($W - $L - $R) / max(1, $n - 1);
                $X = fn ($i) => $L + $i * $sx;
                $Y = fn ($v) => $T + (1 - $v / $max) * ($H - $T - $B);
                // Kurva halus: Catmull-Rom diubah menjadi Bezier kubik, dijepit agar tidak turun di bawah nol
                $pts = $vals->map(fn ($v, $i) => [$X($i), $Y($v)])->values();
                $base = $Y(0);
                $d = 'M' . round($pts[0][0], 1) . ',' . round($pts[0][1], 1);
                for ($i = 0; $i < $n - 1; $i++) {
                    $p0 = $pts[max(0, $i - 1)]; $p1 = $pts[$i]; $p2 = $pts[$i + 1]; $p3 = $pts[min($n - 1, $i + 2)];
                    $c1 = [$p1[0] + ($p2[0] - $p0[0]) / 6, min($base, $p1[1] + ($p2[1] - $p0[1]) / 6)];
                    $c2 = [$p2[0] - ($p3[0] - $p1[0]) / 6, min($base, $p2[1] - ($p3[1] - $p1[1]) / 6)];
                    $d .= ' C' . round($c1[0], 1) . ',' . round($c1[1], 1) . ' ' . round($c2[0], 1) . ',' . round($c2[1], 1) . ' ' . round($p2[0], 1) . ',' . round($p2[1], 1);
                }
                $area = $d . ' L' . round($X($n - 1), 1) . ',' . $base . ' L' . $L . ',' . $base . ' Z';
                $peakI = $vals->search($vals->max());
                $sumVisits = $vals->sum(); $sumUniq = $chart['uniques']->sum(); $sumReads = $reads->sum();
            @endphp
            <div class="chart-head">
                <h2>Kunjungan dan pembacaan, 14 hari terakhir</h2>
                <div class="chart-legend" aria-hidden="true"><span class="k"><span class="ln"></span>Kunjungan</span><span class="k"><span class="dt"></span>Pembacaan buku</span></div>
            </div>
            <div class="chart-sum"><b>{{ number_format($sumVisits, 0, ',', '.') }}</b> kunjungan dari <b>{{ number_format($sumUniq, 0, ',', '.') }}</b> pengunjung unik, <b>{{ number_format($sumReads, 0, ',', '.') }}</b> pembacaan buku</div>
            <div class="chart-scroll"><svg viewBox="0 0 {{ $W }} {{ $H }}" class="dash-chart" role="img" aria-label="Grafik kunjungan dan pembacaan buku 14 hari terakhir">
                @for($g = 0; $g * $stepY <= $max; $g++)
                    @php $y = $Y($g * $stepY); @endphp
                    <line x1="{{ $L }}" x2="{{ $W - $R }}" y1="{{ $y }}" y2="{{ $y }}" stroke="{{ $g === 0 ? '#d6cebf' : '#efebe4' }}" stroke-width="1"/>
                    <text x="{{ $L - 10 }}" y="{{ $y + 4 }}" text-anchor="end">{{ $g * $stepY }}</text>
                @endfor
                <path d="{{ $area }}" fill="var(--brand-primary)" opacity=".06"/>
                <path d="{{ $d }}" fill="none" stroke="var(--brand-primary)" stroke-width="2" stroke-linejoin="round" stroke-linecap="round"/>
                @foreach($vals as $i => $v)
                    <rect x="{{ $X($i) - $sx / 2 }}" y="{{ $T }}" width="{{ $sx }}" height="{{ $H - $T - $B }}" fill="transparent"><title>{{ $labels[$i] }}: {{ $v }} kunjungan ({{ $chart['uniques'][$i] }} unik), {{ $reads[$i] }} pembacaan</title></rect>
                    @if($reads[$i] > 0)<circle cx="{{ $X($i) }}" cy="{{ $Y($reads[$i]) }}" r="4" fill="var(--brand-accent)" stroke="#fff" stroke-width="1.5"/>@endif
                    @if(($n - 1 - $i) % 2 === 0)<text x="{{ $X($i) }}" y="{{ $H - 6 }}" text-anchor="middle">{{ $labels[$i] }}</text>@endif
                @endforeach
                @if($vals->max() > 0)
                    @php $px = $X($peakI); $py = $Y($vals[$peakI]); $anchor = $peakI > $n - 3 ? 'end' : ($peakI < 2 ? 'start' : 'middle'); @endphp
                    <circle cx="{{ $px }}" cy="{{ $py }}" r="4.5" fill="#fff" stroke="var(--brand-primary)" stroke-width="2"/>
                    <text x="{{ $px }}" y="{{ $py - 12 }}" text-anchor="{{ $anchor }}" class="peak-lbl">{{ $vals[$peakI] }} kunjungan, {{ $labels[$peakI] }}</text>
                @endif
            </svg></div>
            <p class="dash-note">Dihitung tanpa cookie pelacak pihak ketiga. Bot dan perayap mesin pencari tidak ikut dihitung.</p>
        </div>
    </div>
    <div class="col-xl-4">
        <div class="adm-card h-100">
            <div class="side-sec">
                <div class="d-flex justify-content-between align-items-baseline"><h2>Anggota terbaru</h2><a href="{{ route('admin.members.index') }}" class="text-link">Semua anggota</a></div>
                @forelse($latestMembers as $m)
                    <a href="{{ route('admin.members.show', $m) }}" class="member-row">
                        @include('partials.avatar', ['u' => $m, 'class' => ''])
                        <div class="lh-sm flex-grow-1 text-truncate"><div class="fw-medium text-truncate">{{ $m->name }}</div><div class="small text-muted text-truncate">{{ $m->email }}</div></div>
                        <span class="small text-muted text-nowrap">{{ $m->created_at->diffForHumans(null, true) }}</span>
                    </a>
                @empty
                    <div class="empty-sm">Belum ada anggota yang mendaftar</div>
                @endforelse
                @if($stats['messages_new'])
                    <a href="{{ route('admin.messages.index', ['status' => 'new']) }}" class="notice"><span class="dot"></span>{{ $stats['messages_new'] }} pesan baru belum dibaca</a>
                @endif
            </div>
            <div class="side-sec">
                <h2>Aktivitas terakhir</h2>
                @forelse($recentLogs as $log)
                    <div class="log-row"><span class="t">{{ $log->created_at->diffForHumans(null, true) }} lalu</span><span class="d" title="{{ $log->description }}">{{ $log->description }}</span></div>
                @empty
                    <div class="empty-sm">Belum ada aktivitas</div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="adm-card h-100">
            <div class="d-flex justify-content-between align-items-baseline"><h2>Buku populer</h2><a href="{{ route('admin.books.index') }}" class="text-link">Semua buku</a></div>
            @php $topReads = max(1, (int) $popularBooks->max('reads'), (int) $popularBooks->max('views')); $useViews = (int) $popularBooks->max('reads') === 0; @endphp
            @if($popularBooks->isEmpty())
                <div class="empty-sm">Belum ada buku</div>
            @else
                <ol class="rank">
                    @foreach($popularBooks as $b)
                        @php $metric = $useViews ? (int) $b->views : (int) $b->reads; @endphp
                        <li>
                            <span class="no">{{ $loop->iteration }}</span>
                            <span class="spine">@if($b->coverUrl())<img src="{{ $b->coverUrl() }}" alt="" loading="lazy">@endif</span>
                            <div class="ttl">
                                <a href="{{ route('admin.books.edit', $b) }}" title="{{ $b->title }}">{{ $b->title }}</a>
                                <div class="bar"><span style="width: {{ round($metric / $topReads * 100) }}%"></span></div>
                            </div>
                            <div class="meta"><b>{{ number_format($metric, 0, ',', '.') }}</b> {{ $useViews ? 'dilihat' : 'dibaca' }}<br>{{ (int) $b->download_histories_count }} unduhan{{ $useViews ? '' : ' · ' . (int) $b->views . ' dilihat' }}</div>
                        </li>
                    @endforeach
                </ol>
                @if($useViews)<p class="dash-note">Belum ada pembacaan, jadi peringkat memakai jumlah dilihat.</p>@endif
            @endif
        </div>
    </div>
    <div class="col-lg-5">
        <div class="adm-card h-100">
            <div class="d-flex justify-content-between align-items-baseline"><h2>Artikel populer</h2><a href="{{ route('admin.posts.index') }}" class="text-link">Semua artikel</a></div>
            <div class="table-responsive"><table class="table table-adm align-middle mb-0">
                <thead><tr><th>Artikel</th><th>Status</th><th class="text-end num">Dibaca</th></tr></thead>
                <tbody>
                @forelse($popularPosts as $p)
                    <tr><td><a href="{{ route('admin.posts.edit', $p) }}" class="text-body d-inline-block text-truncate" style="max-width: min(260px, 52vw)">{{ $p->title }}</a></td><td><span class="st {{ $p->isVisible() ? 'st-green' : 'st-gray' }}">{{ $p->displayStatus() }}</span></td><td class="text-end num">{{ number_format($p->views, 0, ',', '.') }}</td></tr>
                @empty <tr><td colspan="3" class="empty-sm">Belum ada artikel</td></tr> @endforelse
                </tbody>
            </table></div>
        </div>
    </div>
</div>
@endsection
