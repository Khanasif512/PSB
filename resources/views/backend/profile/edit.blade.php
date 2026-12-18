@extends('backend.layouts.main')
@section('content')
    <div class="container d-flex justify-content-center align-items-center" style="min-height: 80vh;">
        <div class="card shadow-sm w-100" style="max-width: 850px;">
            @include('backend.includes.message')
            <div class="card-header">
                <h3>Profile Update</h3>
            </div>
            <div class="card-body">

                <form method="post" enctype="multipart/form-data" action="{{ route('profile.update') }}">
                    @csrf
                    @method('put')
                    <div class="row">
                        
                        <div class="col-md-6">
                            <div class="form-group row mb-1 pl-2">
                                <label for="name" class="col-sm-3 p-0 col-form-label"
                                    style="font-size:12px;">Name</label>
                                <div class="col-sm-9">
                                    <input id="name" name="name" type="text"
                                        class="form-control custominput @error('name') is-invalid @enderror"
                                        value="{{ old('name', $myprofiles->name) }}" required autofocus autocomplete="name">
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="form-group row mb-1 pl-2">
                                <label for="username" class="col-sm-3 p-0 col-form-label"
                                    style="font-size: 12px;">Username</label>
                                <div class="col-sm-9">
                                    <input id="username" name="username" type="text"
                                        class="form-control custominput @error('username') is-invalid @enderror"
                                        value="{{ old('username', $myprofiles->username) }}" required
                                        autocomplete="username">
                                    @error('username')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror

                                </div>
                            </div>
                            <div class="form-group row mb-1 pl-2">
                                <label for="email"
                                    class="col-sm-3 p-0 col-form-label"style="font-size: 12px;">Email</label>
                                <div class="col-sm-9">
                                    <input id="email" name="email" type="email"
                                        class="form-control custominput @error('email') is-invalid @enderror"
                                        value="{{ old('email', $myprofiles->email) }}" required autocomplete="username">
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror

                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">

                            <div class="form-group row mb-1 pl-2">
                                <label for="image" class="col-sm-3 p-0 col-form-label" style="font-size: 12px;">User
                                    Image</label>
                                <div class="custom-file col-sm-9">
                                    <input type="file" class="custom-file-input" name="image" id="tf3">
                                    <label class="custom-file-label" for="tf3">Choose a Image</label>
                                    @if ($myprofiles->image ?? '')
                                        <img src="{{ asset('Backend/userimage/' . $myprofiles->image) }}" alt=""
                                            height="50px" width="50px" class="mt-2">
                                    @endif
                                    <span class="text-danger">
                                        @error('image')
                                            {{ $message }}
                                        @enderror
                                    </span>
                                </div>

                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="form-group d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary">Save</button>
                    </div>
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
