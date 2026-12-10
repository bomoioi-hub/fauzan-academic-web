<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
@if($fav = $settings->image('site_favicon'))
<link rel="icon" href="{{ $fav }}">
@else
<link rel="icon" href="{{ asset('favicon.ico') }}">
@endif
<link rel="preload" href="{{ asset('vendor/fonts/inter-latin-wght-normal.woff2') }}" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="{{ asset('vendor/bootstrap/bootstrap.min.css') }}">
<link rel="stylesheet" href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.min.css') }}">
<link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ filemtime(public_path('css/app.css')) }}">
<style>:root{--brand-primary:{{ $settings->get('theme_primary', '#14213d') }};--brand-accent:{{ $settings->get('theme_accent', '#b8902f') }};}</style>
