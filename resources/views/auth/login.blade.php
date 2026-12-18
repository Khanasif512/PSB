@extends('auth.layouts.main')
@section('authlog')
    <div class="container d-flex justify-content-center align-items-center" style="min-height: 80vh;">
        <div class="card shadow-sm w-100" style="max-width: 850px;">
            <div class="card-body">
                <div class="row align-items-center">

                    <div class="col-md-6 text-center mb-3 mb-md-0 d-none d-md-block">
                        <img src="{{ asset('Backend/assets/images/illustration/img-1.png') }}"
                            style="max-height: 250px; width: auto; object-fit: cover;" alt="Illustration">
                    </div>

                    <div class="col-md-6 ">
                        <div class="text-center">
                            <img class="logo mb-3" src="{{ asset('Backend/settingsimage/' . @$settings->logo) }}"
                                style="max-height: 80px; width: 100%; object-fit: contain;" alt="Logo">
                        </div>
                        <form class="auth-form text-left" method="POST" action="{{ route('login') }}">
                            @csrf

                            <div class="form-group mb-2">
                                <label for="email">Email</label>
                                <input id="email" type="email" name="email" value="{{ old('email') }}"
                                    class="form-control form-control-sm @error('email') is-invalid @enderror" required
                                    autofocus autocomplete="email">
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group mb-2">
                                <label for="password">Password</label>
                                <input id="password" type="password" name="password"
                                    class="form-control form-control-sm @error('password') is-invalid @enderror" required
                                    autocomplete="current-password">
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- <div class="form-group mb-2">
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" name="remember" class="custom-control-input" id="remember_me">
                                    <label class="custom-control-label" for="remember_me">Remember me</label>
                                </div>
                            </div> --}}

                            <div class="form-group mb-3">
                                <button class="btn  btn-primary btn-block" type="submit">Login</button>
                            </div>

                            {{-- <div class="form-group d-flex justify-content-between align-items-center">
                                <p class="mb-0 small">
                                    Don’t have an account?
                                    <a href="{{ route('register') }}">Create One</a>
                                </p>
                                <a href="{{ route('password.request') }}" class="small">Forgot Password?</a>
                            </div> --}}
                        </form>
                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection

