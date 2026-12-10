@if($logo = $settings->image('site_logo'))
    <img src="{{ $logo }}" alt="{{ $settings->get('site_name') }}" class="brand-logo">
@else
    <span class="brand-mark">{{ $settings->get('logo_text', 'FNA') }}</span>
@endif
<span class="d-none d-sm-inline">{{ $settings->get('site_name', config('app.name')) }}</span>
