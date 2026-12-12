@extends('layouts.site')
@section('title', __('Kebijakan Privasi'))
@section('content')
<header class="page-header"><div class="container"><h1>{{ __('Kebijakan Privasi') }}</h1></div></header>
<section class="section-sm"><div class="container" style="max-width: 760px">
    <div class="article-body">{!! nl2br(e(setting_l('privacy_policy', ''))) !!}</div>
</div></section>
@endsection
