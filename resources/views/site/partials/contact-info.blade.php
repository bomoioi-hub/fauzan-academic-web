<div class="mt-4">
    @if($settings->get('contact_email'))
        <div class="contact-line"><div class="ico"><i class="bi bi-envelope"></i></div><div><div class="small text-muted">Email</div><a href="mailto:{{ $settings->get('contact_email') }}" class="fw-medium">{{ $settings->get('contact_email') }}</a></div></div>
    @endif
    @if($settings->get('contact_phone'))
        <div class="contact-line"><div class="ico"><i class="bi bi-telephone"></i></div><div><div class="small text-muted">{{ __('Telepon') }}</div><span class="fw-medium">{{ $settings->get('contact_phone') }}</span></div></div>
    @endif
    @if($settings->get('contact_address'))
        <div class="contact-line"><div class="ico"><i class="bi bi-geo-alt"></i></div><div><div class="small text-muted">{{ __('Alamat') }}</div><span class="fw-medium">{{ $settings->get('contact_address') }}</span></div></div>
    @endif
</div>
@if(count($settings->socialLinks()))
<div class="social-grid mt-4">
    @foreach($settings->socialLinks() as $s)
        <a href="{{ $s['url'] }}" target="_blank" rel="noopener"><i class="bi {{ $s['icon'] }}"></i>{{ $s['label'] }}</a>
    @endforeach
</div>
@endif
