<form method="POST" action="{{ route('contact.store') }}" novalidate>
    @csrf
    <div class="d-none" aria-hidden="true"><input type="text" name="website" tabindex="-1" autocomplete="off"></div>
    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label" for="c-name">{{ __('Nama') }}</label>
            <input id="c-name" type="text" name="name" value="{{ old('name', auth()->user()->name ?? '') }}" class="form-control @error('name') is-invalid @enderror" required maxlength="120">
            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6">
            <label class="form-label" for="c-email">Email</label>
            <input id="c-email" type="email" name="email" value="{{ old('email', auth()->user()->email ?? '') }}" class="form-control @error('email') is-invalid @enderror" required>
            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-12">
            <label class="form-label" for="c-subject">{{ __('Subjek') }}</label>
            <input id="c-subject" type="text" name="subject" value="{{ old('subject') }}" class="form-control @error('subject') is-invalid @enderror" required maxlength="200">
            @error('subject')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-12">
            <label class="form-label" for="c-message">{{ __('Pesan') }}</label>
            <textarea id="c-message" name="message" rows="5" class="form-control @error('message') is-invalid @enderror" required minlength="10" maxlength="5000">{{ old('message') }}</textarea>
            @error('message')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-12"><button class="btn btn-brand"><i class="bi bi-send me-2"></i>{{ __('Kirim Pesan') }}</button></div>
    </div>
</form>
