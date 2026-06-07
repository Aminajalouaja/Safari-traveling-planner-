<section>
    <form method="post" action="{{ route('password.update') }}" class="mt-6">
        @csrf
        @method('put')

        <div class="form-group">
            <label for="update_password_current_password">{{ __('Current Password') }}</label>
            <input id="update_password_current_password" name="current_password" type="password" autocomplete="current-password">
            @error('current_password', 'updatePassword') <p class="error-msg">{{ $message }}</p> @enderror
        </div>

        <div class="form-group">
            <label for="update_password_password">{{ __('New Password') }}</label>
            <input id="update_password_password" name="password" type="password" autocomplete="new-password">
            @error('password', 'updatePassword') <p class="error-msg">{{ $message }}</p> @enderror
        </div>

        <div class="form-group">
            <label for="update_password_password_confirmation">{{ __('Confirm Password') }}</label>
            <input id="update_password_password_confirmation" name="password_confirmation" type="password" autocomplete="new-password">
            @error('password_confirmation', 'updatePassword') <p class="error-msg">{{ $message }}</p> @enderror
        </div>

        <div class="flex items-center gap-4 mt-6">
            <button type="submit" class="btn btn-primary">{{ __('Update Password') }}</button>

            @if (session('status') === 'password-updated')
                <p class="text-success animate-in" style="font-size: 0.9rem; color: var(--success); font-weight: 600;">
                    <i data-lucide="check-circle" style="width: 16px; height: 16px; vertical-align: middle; margin-right: 4px;"></i>
                    {{ __('Updated.') }}
                </p>
            @endif
        </div>
    </form>
</section>
