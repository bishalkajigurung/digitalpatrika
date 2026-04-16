<form method="POST" action="{{ route('password.update') }}" class="mt-3">
    @csrf
    @method('PUT')

    <div class="mb-4">
        <label for="current_password" class="form-label">{{ __('Current Password') }}</label>
        <input type="password"
               id="current_password"
               name="current_password"
               class="form-control @error('current_password') is-invalid @enderror"
               autocomplete="current-password">
        @error('current_password')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-4">
        <label for="password" class="form-label">{{ __('New Password') }}</label>
        <input type="password"
               id="password"
               name="password"
               class="form-control @error('password') is-invalid @enderror"
               autocomplete="new-password">
        @error('password')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-4">
        <label for="password_confirmation" class="form-label">{{ __('Confirm New Password') }}</label>
        <input type="password"
               id="password_confirmation"
               name="password_confirmation"
               class="form-control @error('password_confirmation') is-invalid @enderror"
               autocomplete="new-password">
        @error('password_confirmation')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="d-flex align-items-center gap-3">
        <button type="submit" class="btn btn-primary">
            {{ __('Update Password') }}
        </button>

        @if (session('status') === 'password-updated')
            <span class="text-success small">
                <i class="bi bi-check-circle"></i> {{ __('Saved.') }}
            </span>
        @endif
    </div>
</form>
