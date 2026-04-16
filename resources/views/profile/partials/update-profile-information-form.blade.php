<form method="POST" action="{{ route('profile.update') }}" class="mt-3">
    @csrf
    @method('PATCH')

    <div class="mb-4">
        <label for="name" class="form-label">{{ __('Name') }}</label>
        <input type="text"
               id="name"
               name="name"
               class="form-control @error('name') is-invalid @enderror"
               value="{{ old('name', $user->name) }}"
               required autofocus autocomplete="name">
        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-4">
        <label for="email" class="form-label">{{ __('Email') }}</label>
        <input type="email"
               id="email"
               name="email"
               class="form-control @error('email') is-invalid @enderror"
               value="{{ old('email', $user->email) }}"
               required autocomplete="username">
        @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror

        @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
            <div class="mt-3">
                <p class="text-muted small">
                    {{ __('Your email address is unverified.') }}
                    <button form="send-verification"
                            type="submit"
                            class="btn btn-link p-0 text-decoration-underline">
                        {{ __('Click here to re-send the verification email.') }}
                    </button>
                </p>

                @if (session('status') === 'verification-link-sent')
                    <p class="text-success small mt-2">
                        {{ __('A new verification link has been sent to your email address.') }}
                    </p>
                @endif
            </div>
        @endif
    </div>

    <div class="d-flex align-items-center gap-3">
        <button type="submit" class="btn btn-primary">
            {{ __('Save Changes') }}
        </button>

        @if (session('status') === 'profile-updated')
            <span class="text-success small">
                <i class="bi bi-check-circle"></i> {{ __('Saved.') }}
            </span>
        @endif
    </div>
</form>

<form id="send-verification" method="POST" action="{{ route('verification.send') }}">
    @csrf
</form>
