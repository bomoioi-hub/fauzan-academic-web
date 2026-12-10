@extends('layouts.admin')
@section('title', 'Pengaturan Website')
@section('breadcrumb', 'Pengaturan / ' . $groups[$tab][0])
@section('content')
<h1 class="adm-title mb-1">Pengaturan Website</h1>
<p class="text-muted small mb-4">Seluruh identitas website disimpan di database — tidak ada yang dikunci di kode sumber.</p>
<ul class="nav nav-tabs-adm mb-4">
    @foreach($groups as $key => [$label, $icon])
        <li class="nav-item"><a class="nav-link {{ $tab === $key ? 'active' : '' }}" href="{{ route('admin.settings.edit', ['tab' => $key]) }}"><i class="bi {{ $icon }} me-1"></i>{{ $label }}</a></li>
    @endforeach
</ul>
<form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" class="adm-card">
    @csrf @method('PUT')
    <input type="hidden" name="_tab" value="{{ $tab }}">
    @if($tab === 'identity')
        <div class="alert alert-light border small"><i class="bi bi-info-circle me-1"></i>Nama, gelar, biografi, dan foto profil pemilik diatur di menu <a href="{{ route('admin.profile.edit') }}">Profil Pemilik</a>.</div>
    @endif
    <div class="row g-4">
        @foreach($items as $item)
            @php $err = $errors->first($item->key); @endphp
            <div class="{{ in_array($item->type, ['textarea']) ? 'col-12' : 'col-md-6' }}">
                <label class="form-label" for="f-{{ $item->key }}">{{ $item->label ?? $item->key }}</label>
                @switch($item->type)
                    @case('textarea')
                        <textarea id="f-{{ $item->key }}" name="{{ $item->key }}" rows="{{ $item->key === 'privacy_policy' ? 8 : 3 }}" class="form-control @if($err) is-invalid @endif">{{ old($item->key, $item->value) }}</textarea>
                        @break
                    @case('boolean')
                        <div class="form-check form-switch"><input type="hidden" name="{{ $item->key }}" value="0"><input class="form-check-input" type="checkbox" role="switch" id="f-{{ $item->key }}" name="{{ $item->key }}" value="1" @checked(old($item->key, $item->value) == '1')><label class="form-check-label small text-muted" for="f-{{ $item->key }}">Aktif</label></div>
                        @break
                    @case('color')
                        <div class="d-flex gap-2"><input type="color" class="form-control form-control-color" value="{{ old($item->key, $item->value) }}" oninput="this.nextElementSibling.value=this.value"><input id="f-{{ $item->key }}" name="{{ $item->key }}" value="{{ old($item->key, $item->value) }}" class="form-control @if($err) is-invalid @endif" pattern="#[0-9a-fA-F]{6}" oninput="this.previousElementSibling.value=this.value"></div>
                        @break
                    @case('image')
                        @if($item->value)
                            <div class="d-flex align-items-center gap-3 mb-2">
                                <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($item->value) }}" class="img-preview" alt="">
                            </div>
                        @endif
                        <input type="file" id="f-{{ $item->key }}" name="{{ $item->key }}" accept="image/*,.ico,.svg" class="form-control @if($err) is-invalid @endif">
                        <div class="form-text">{{ $item->key === 'site_favicon' ? 'PNG/ICO persegi, disarankan 512×512.' : 'JPG/PNG/WebP/SVG, maks. ' . env('IMAGE_MAX_UPLOAD_MB', 4) . ' MB.' }}</div>
                        @break
                    @default
                        <input id="f-{{ $item->key }}" type="{{ in_array($item->type, ['url', 'email']) ? $item->type : 'text' }}" name="{{ $item->key }}" value="{{ old($item->key, $item->value) }}" class="form-control @if($err) is-invalid @endif" @if($item->type === 'url') placeholder="https://" @endif>
                @endswitch
                @if($err)<div class="invalid-feedback d-block">{{ $err }}</div>@endif
            </div>
        @endforeach
    </div>
    <div class="form-section d-flex gap-2"><button class="btn btn-brand"><i class="bi bi-check2 me-1"></i>Simpan Pengaturan</button></div>
</form>
@foreach($items->where('type', 'image')->whereNotNull('value')->where('value', '!=', '') as $img)
    <form method="POST" action="{{ route('admin.settings.image.destroy', $img->key) }}" class="d-inline" data-confirm="Hapus gambar {{ $img->label }}?">@csrf @method('DELETE')<button class="btn btn-ghost btn-sm text-danger mt-2"><i class="bi bi-trash me-1"></i>Hapus {{ $img->label }}</button></form>
@endforeach
@endsection
