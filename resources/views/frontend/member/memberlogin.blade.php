@extends('frontend.layouts.main')
@section('content')
<div class="container d-flex justify-content-center align-items-center my-4">
    <div class="card shadow-lg border-0 rounded-3 overflow-hidden" style="max-width: 750px; width: 100%;">
        <div class="row g-0">
             <div class="col-md-6 d-none d-md-block">
                <img src="{{ asset('Backend/assets/images/illustration/img-1.png') }}" 
                     alt="Login Banner" 
                     class="img-fluid h-100 w-100" 
                     style="object-fit: cover;">
            </div>

            <div class="col-md-6 bg-white py-4 px-2 d-flex flex-column justify-content-center">
                
                <div class="text-center mb-3">
                    <a href="{{route('front.home')}}">
                    <img src="{{ asset('Backend/settingsimage/' . $settings->logo) }}" alt="Logo" style="max-height:60px;">
                    </a>
                </div>
                
                <h5 class="text-center fw-bold mb-4">Login to your account</h5>
                
                <form method="post" action="{{ route('member.login') }}">
                    @csrf
                    <div class="form-group mb-2">
                        <input type="email" name="login_email" id="login_email"
                            class="form-control form-control-sm custominput"
                            value="{{ old('login_email') }}"
                            placeholder="Email">
                        <span class="text-danger" style="font-size:12px;">
                            @if (session('error'))
                                <p class="text-danger">{{ session('error') }}</p>
                            @endif
                        </span>
                    </div>

                    <div class="form-group mb-2">
                        <input type="password" name="password" id="password"
                            class="form-control form-control-sm custominput"
                            placeholder="Password">
                        <span class="text-danger" style="font-size:12px;">
                            @error('password')
                                {{ $message }}
                            @enderror
                        </span>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary btn-sm rounded-pill">Log in</button>
                    </div>
                </form>
                
                <div class="text-center mt-3">
                    <small class="text-muted">Don’t have an account? <a href="{{route('member.register')}}" class="text-primary">Register</a></small>
                </div>
            </div>

           
           
        </div>
    </div>
</div>
@endsection
