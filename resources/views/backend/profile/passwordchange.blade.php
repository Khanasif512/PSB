@extends('backend.layouts.main')
@section('content')
    <div class="container d-flex justify-content-center align-items-center" style="min-height: 80vh;">
        <div class="card shadow-sm w-100" style="max-width: 400px;">
            @include('backend.includes.message')
            <div class="card-header">
                <h3>Password Change</h3>
            </div>
            <div class="card-body">

                <form method="post" action="{{ route('password.updates') }}">
                    @csrf
                    @method('put')
                    <div class="row">
                        <div class="col-md-12">

                            <div class="form-group row mb-1 pl-2">
                                <label for="current_password" class="col-sm-3 p-0 col-form-label"
                                    style="font-size: 12px;">Current Password</label>
                                <div class="col-sm-9">
                                    <input id="current_password" name="current_password" type="password"
                                        class="form-control custominput @error('current_password') is-invalid @enderror">
                                    @error('current_password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="form-group row mb-1 pl-2">
                                <label for="password" class="col-sm-3 p-0 col-form-label"
                                    style="font-size: 12px;">Password</label>
                                <div class="col-sm-9">
                                    <input id="password" name="password" type="password"
                                        class="form-control custominput @error('password') is-invalid @enderror">
                                    @error('password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="form-group row mb-1 pl-2">
                                <label for="password_confirmation" class="col-sm-3 p-0 col-form-label"
                                    style="font-size:12px;">Confirm Password</label>
                                <div class="col-sm-9">
                                    <input id="password_confirmation" name="password_confirmation" type="password"
                                        class="form-control custominput @error('password_confirmation') is-invalid @enderror">
                                    @error('password_confirmation')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                        </div>

                    </div>
                    <hr>
                    <div class="form-group d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary">Save</button>
                    </div>
                </form>
            </div>

        </div>
    </div>
@endsection
@push('js')
    <script>
        $(document).ready(function() {
            @if (session('success'))
                $('#successToast').toast({
                    delay: 3000
                });
                $('#successToast').toast('show');
            @endif

            @if (session('error'))
                $('#errorToast').toast({
                    delay: 3000
                });
                $('#errorToast').toast('show');
            @endif
        });
    </script>
@endpush
