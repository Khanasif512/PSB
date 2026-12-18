<section class="card shadow-sm p-4">
    <div class="card-header bg-primary text-white">
        <h2 class="h5 mb-0">Update Password</h2>
        <small>Ensure your account is using a long, random password to stay secure.</small>
    </div>

    <div class="card-body">
        <form method="post" action="{{ route('password.update') }}">
            @csrf
            @method('put')

            {{-- Current Password --}}
            <div class="form-group">
                <label for="update_password_current_password">Current Password</label>
                <input id="update_password_current_password" type="password" name="current_password"
                    class="form-control @error('current_password', 'updatePassword') is-invalid @enderror"
                    autocomplete="current-password">
                @error('current_password', 'updatePassword')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- New Password --}}
            <div class="form-group mt-3">
                <label for="update_password_password">New Password</label>
                <input id="update_password_password" type="password" name="password"
                    class="form-control @error('password', 'updatePassword') is-invalid @enderror"
                    autocomplete="new-password">
                @error('password', 'updatePassword')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Confirm Password --}}
            <div class="form-group mt-3">
                <label for="update_password_password_confirmation">Confirm Password</label>
                <input id="update_password_password_confirmation" type="password" name="password_confirmation"
                    class="form-control @error('password_confirmation', 'updatePassword') is-invalid @enderror"
                    autocomplete="new-password">
                @error('password_confirmation', 'updatePassword')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Save Button --}}
            <div class="form-group mt-4 d-flex align-items-center">
                <button type="submit" class="btn btn-primary">Save</button>

                @if (session('status') === 'password-updated')
                    <span class="text-success ml-3">Saved.</span>
                @endif
            </div>
        </form>
    </div>
</section>
