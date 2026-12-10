@extends('layouts.admin')
@section('title', 'Edit Anggota')
@section('breadcrumb', 'Pengguna / Anggota / Edit')
@section('content')
<a href="{{ route('admin.members.show', $member) }}" class="small text-muted"><i class="bi bi-arrow-left"></i> Detail anggota</a>
<h1 class="adm-title mt-1 mb-4">Edit Anggota</h1>
<form method="POST" action="{{ route('admin.members.update', $member) }}" class="row g-4">
    @csrf @method('PUT')
    <div class="col-lg-7">
        <div class="adm-card">
            <h2>Data Akun</h2>
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label">Nama</label><input name="name" value="{{ old('name', $member->name) }}" class="form-control" required></div>
                <div class="col-md-6"><label class="form-label">Email</label><input type="email" name="email" value="{{ old('email', $member->email) }}" class="form-control @error('email') is-invalid @enderror" required>@error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                <div class="col-md-6"><label class="form-label">Institusi</label><input name="institution" value="{{ old('institution', $member->institution) }}" class="form-control"></div>
                <div class="col-md-6"><label class="form-label">Telepon</label><input name="phone" value="{{ old('phone', $member->phone) }}" class="form-control"></div>
                <div class="col-md-6"><label class="form-label">Peran</label><select name="role_id" class="form-select" @disabled($member->id === auth()->id())>@foreach($roles as $r)<option value="{{ $r->id }}" @selected(old('role_id', $member->role_id) == $r->id)>{{ $r->name }}</option>@endforeach</select>@if($member->id === auth()->id())<input type="hidden" name="role_id" value="{{ $member->role_id }}">@endif</div>
                <div class="col-md-6"><label class="form-label">Status</label><select name="status" class="form-select" @disabled($member->id === auth()->id())><option value="active" @selected(old('status', $member->status) === 'active')>Aktif</option><option value="blocked" @selected(old('status', $member->status) === 'blocked')>Diblokir</option></select>@if($member->id === auth()->id())<input type="hidden" name="status" value="active">@endif</div>
                <div class="col-12"><div class="form-check form-switch"><input class="form-check-input" type="checkbox" name="email_verified" value="1" id="ev" @checked(old('email_verified', (bool) $member->email_verified_at))><label class="form-check-label" for="ev">Email terverifikasi</label></div></div>
            </div>
            <div class="form-section">
                <h2 class="mb-2" style="font-size: 1rem">Atur Ulang Password <span class="small text-muted fw-normal">(opsional)</span></h2>
                <div class="row g-3">
                    <div class="col-md-6"><input type="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Password baru" autocomplete="new-password">@error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                    <div class="col-md-6"><input type="password" name="password_confirmation" class="form-control" placeholder="Konfirmasi" autocomplete="new-password"></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="adm-card">
            <h2>Akses Buku Terbatas</h2>
            <p class="small text-muted">Beri anggota ini akses ke buku berstatus “Hanya anggota tertentu”.</p>
            @forelse($restrictedBooks as $b)
                <div class="form-check"><input class="form-check-input" type="checkbox" name="granted_books[]" value="{{ $b->id }}" id="gb{{ $b->id }}" @checked(in_array($b->id, old('granted_books', $grantedIds)))><label class="form-check-label" for="gb{{ $b->id }}">{{ $b->title }}</label></div>
            @empty
                <div class="small text-muted">Belum ada buku dengan akses terbatas.</div>
            @endforelse
        </div>
        <button class="btn btn-brand mt-3 w-100"><i class="bi bi-check2 me-1"></i>Simpan</button>
    </div>
</form>
@endsection
