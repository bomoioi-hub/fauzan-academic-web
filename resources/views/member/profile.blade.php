@extends('layouts.member')
@section('title', __('Profil Akun'))
@section('member')
<h1 class="h3 mb-4">{{ __('Profil & Password') }}</h1>
<div class="card-plain mb-4">
    <h2 class="h5 mb-4">{{ __('Data Profil') }}</h2>
    <form method="POST" action="{{ route('member.profile.update') }}" enctype="multipart/form-data">
        @csrf @method('PUT')
        <div class="d-flex align-items-center gap-4 mb-4">
            @include('partials.avatar', ['u' => $user, 'class' => 'avatar-lg'])
            <div>
                <label class="form-label" for="avatar">{{ __('Foto profil') }}</label>
                <input type="file" id="avatar" name="avatar" accept="image/jpeg,image/png,image/webp" class="form-control form-control-sm @error('avatar') is-invalid @enderror">
                <div class="form-text">{{ __('JPG/PNG/WebP, maks. 2 MB.') }}</div>
                @error('avatar')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>
        <div class="row g-3">
            <div class="col-md-6"><label class="form-label">{{ __('Nama lengkap') }}</label><input name="name" value="{{ old('name', $user->name) }}" class="form-control @error('name') is-invalid @enderror" required>@error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
            <div class="col-md-6"><label class="form-label">Email</label><input type="email" name="email" value="{{ old('email', $user->email) }}" class="form-control @error('email') is-invalid @enderror" required>@error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                <div class="form-text">{!! $user->hasVerifiedEmail() ? '<i class="bi bi-patch-check-fill text-success"></i> ' . e(__('Terverifikasi')) : '<i class="bi bi-exclamation-circle text-warning"></i> ' . e(__('Belum terverifikasi')) !!}</div></div>
            <div class="col-md-6"><label class="form-label">{{ __('Institusi') }}</label><input name="institution" value="{{ old('institution', $user->institution) }}" class="form-control"></div>
            <div class="col-md-6"><label class="form-label">{{ __('Telepon') }}</label><input name="phone" value="{{ old('phone', $user->phone) }}" class="form-control"></div>
        </div>
        <div class="d-flex gap-2 mt-4">
            <button class="btn btn-brand">{{ __('Simpan Profil') }}</button>
        </div>
    </form>
    @if($user->avatar_path)
        <form method="POST" action="{{ route('member.avatar.destroy') }}" class="mt-2" data-confirm="{{ __('Hapus foto profil?') }}">@csrf @method('DELETE')<button class="btn btn-ghost btn-sm text-danger px-0">{{ __('Hapus foto profil') }}</button></form>
    @endif
</div>
<div class="card-plain">
    <h2 class="h5 mb-4">{{ __('Ubah Password') }}</h2>
    <form method="POST" action="{{ route('member.password.update') }}">
        @csrf @method('PUT')
        <div class="row g-3">
            <div class="col-md-4"><label class="form-label">{{ __('Password saat ini') }}</label><input type="password" name="current_password" class="form-control @error('current_password') is-invalid @enderror" required autocomplete="current-password">@error('current_password')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
            <div class="col-md-4"><label class="form-label">{{ __('Password baru') }}</label><input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required autocomplete="new-password">@error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
            <div class="col-md-4"><label class="form-label">{{ __('Konfirmasi') }}</label><input type="password" name="password_confirmation" class="form-control" required></div>
        </div>
        <button class="btn btn-brand mt-4">{{ __('Ubah Password') }}</button>
    </form>
</div>
@endsection
