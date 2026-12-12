<div class="toast-stack">
    @foreach (['success' => 'success', 'error' => 'danger', 'info' => 'info', 'warning' => 'warning'] as $key => $type)
        @if (session($key))
            <div class="alert alert-{{ $type }} alert-dismissible fade show shadow-sm" role="alert">
                <i class="bi {{ $type === 'success' ? 'bi-check-circle' : ($type === 'danger' ? 'bi-exclamation-octagon' : 'bi-info-circle') }} me-2"></i>{{ session($key) }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="{{ __('Tutup') }}"></button>
            </div>
        @endif
    @endforeach
</div>
