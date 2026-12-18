<section class="card shadow-sm p-4">
    <div class="card-header bg-primary text-white">
        <h2 class="h5 mb-0">Profile Information</h2>
        <small>Update your account's profile information and email address.</small>
    </div>

    <div class="card-body">
        {{-- Email Verification Form --}}
        <form id="send-verification" method="post" action="{{ route('verification.send') }}">
            @csrf
        </form>

        {{-- Profile Update Form --}}
        <form method="post" action="{{ route('profile.update') }}">
            @csrf
            @method('patch')

            {{-- Name --}}
            <div class="form-group">
                <label for="name">Name</label>
                <input 
                    id="name" 
                    name="name" 
                    type="text" 
                    class="form-control @error('name') is-invalid @enderror" 
                    value="{{ old('name', $user->name) }}" 
                    required 
                    autofocus 
                    autocomplete="name">
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Email --}}
            <div class="form-group mt-3">
                <label for="email">Email</label>
                <input 
                    id="email" 
                    name="email" 
                    type="email" 
                    class="form-control @error('email') is-invalid @enderror" 
                    value="{{ old('email', $user->email) }}" 
                    required 
                    autocomplete="username">
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror

                {{-- If email not verified --}}
                @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                    <div class="alert alert-warning mt-2">
                        <p class="mb-1">Your email address is unverified.</p>
                        <button form="send-verification" class="btn btn-link p-0">
                            Click here to re-send the verification email.
                        </button>

                        @if (session('status') === 'verification-link-sent')
                            <p class="text-success mt-2">A new verification link has been sent to your email address.</p>
                        @endif
                    </div>
                @endif
            </div>

            {{-- Save Button --}}
            <div class="form-group mt-4 d-flex align-items-center">
                <button type="submit" class="btn btn-primary">Save</button>

                @if (session('status') === 'profile-updated')
                    <span class="text-success ml-3">Saved.</span>
                @endif
            </div>
        </form>
    </div>
</section>
