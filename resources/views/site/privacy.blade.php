@extends('layouts.site')
@section('title', 'Kebijakan Privasi')
@section('content')
<header class="page-header"><div class="container"><h1>Kebijakan Privasi</h1></div></header>
<section class="section-sm"><div class="container" style="max-width: 760px">
    <div class="article-body">{!! nl2br(e($settings->get('privacy_policy', ''))) !!}</div>
</div></section>
@endsection
