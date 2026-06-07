<section class="space-y-6">
    <header>
        <p class="text-sm text-gray-600 mb-4">
            {{ __('Once your account is deleted, all of its resources and data will be permanently deleted. Before deleting your account, please download any data or information that you wish to retain.') }}
        </p>
    </header>

    <button class="btn btn-danger" onclick="document.getElementById('confirm-user-deletion').style.display='flex'">
        <i data-lucide="trash-2"></i> {{ __('Delete Account') }}
    </button>

    <div id="confirm-user-deletion" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.5); backdrop-filter:blur(4px); z-index:2000; align-items:center; justify-content:center; padding:20px;">
        <div class="card" style="max-width:500px; width:100%; animation: zoomIn 0.2s ease;">
            <form method="post" action="{{ route('profile.destroy') }}" class="p-6">
                @csrf
                @method('delete')

                <h2 class="text-lg font-medium text-gray-900">
                    {{ __('Are you sure you want to delete your account?') }}
                </h2>

                <p class="mt-1 text-sm text-gray-600">
                    {{ __('Once your account is deleted, all of its resources and data will be permanently deleted. Please enter your password to confirm you would like to permanently delete your account.') }}
                </p>

                <div class="form-group mt-6">
                    <label for="password" class="sr-only">{{ __('Password') }}</label>
                    <input id="password" name="password" type="password" placeholder="{{ __('Password') }}" required>
                    @error('password', 'userDeletion') <p class="error-msg">{{ $message }}</p> @enderror
                </div>

                <div class="mt-6 flex justify-end gap-4">
                    <button type="button" class="btn btn-outline" onclick="document.getElementById('confirm-user-deletion').style.display='none'">
                        {{ __('Cancel') }}
                    </button>

                    <button type="submit" class="btn btn-danger">
                        {{ __('Delete Account') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
    <style>
        @keyframes zoomIn { from { opacity:0; transform:scale(0.95); } to { opacity:1; transform:scale(1); } }
    </style>
</section>
