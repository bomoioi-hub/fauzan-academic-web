@extends('layouts.site')
@section('title', __('Kontak'))
@section('content')
<header class="page-header">
    <div class="container">
        <nav aria-label="breadcrumb"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="{{ route('home') }}">{{ __('Beranda') }}</a></li><li class="breadcrumb-item active">{{ __('Kontak') }}</li></ol></nav>
        <h1>{{ __('Kontak') }}</h1>
        <p class="text-muted mb-0">{{ __('Undangan narasumber, kolaborasi penelitian, atau pertanyaan seputar buku dan publikasi.') }}</p>
    </div>
</header>
<section class="section" id="contact-form">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-5">@include('site.partials.contact-info')</div>
            <div class="col-lg-7"><div class="card-plain p-4 p-lg-5"><h2 class="h4 mb-4">{{ __('Kirim pesan') }}</h2>@include('site.partials.contact-form')</div></div>
        </div>
    </div>
</section>
@endsection
