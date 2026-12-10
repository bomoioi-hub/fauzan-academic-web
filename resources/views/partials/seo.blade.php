@php
    $siteName = $settings->get('site_name', config('app.name'));
    $metaTitle = trim(($title ?? null) ? $title . ' — ' . $siteName : $settings->get('seo_default_title', $siteName));
    $metaDesc = \Illuminate\Support\Str::limit(strip_tags($description ?? $settings->get('site_description', '')), 160, '');
    $ogImage = $image ?? $settings->image('seo_og_image') ?? $settings->image('site_logo');
    $canonical = $canonical ?? url()->current();
@endphp
<title>{{ $metaTitle }}</title>
<meta name="description" content="{{ $metaDesc }}">
@if($settings->get('seo_keywords'))<meta name="keywords" content="{{ $settings->get('seo_keywords') }}">@endif
<link rel="canonical" href="{{ $canonical }}">
<meta property="og:site_name" content="{{ $siteName }}">
<meta property="og:type" content="{{ $ogType ?? 'website' }}">
<meta property="og:title" content="{{ $metaTitle }}">
<meta property="og:description" content="{{ $metaDesc }}">
<meta property="og:url" content="{{ $canonical }}">
<meta property="og:locale" content="id_ID">
@if($ogImage)<meta property="og:image" content="{{ $ogImage }}">@endif
<meta name="twitter:card" content="{{ $ogImage ? 'summary_large_image' : 'summary' }}">
<meta name="twitter:title" content="{{ $metaTitle }}">
<meta name="twitter:description" content="{{ $metaDesc }}">
@if($settings->get('google_site_verification'))<meta name="google-site-verification" content="{{ $settings->get('google_site_verification') }}">@endif
@if(!empty($noindex))<meta name="robots" content="noindex, nofollow">@endif
