@extends('backend.layouts.main')
@section('content')
    <div class="page">
        <div class="page-inner">
            <header class="page-title-bar">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item active">
                            <a href="#"> <i class="fa fa-home mr-1"></i>Home</a>
                        </li>
                        <li class="breadcrumb-item active">
                            <a href="#">Settings</a>
                        </li>
                    </ol>
                </nav>
            </header>
            <div class="page-section">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            @include('backend.includes.message')

                            <div class="card-header "style="font-size: 17px; font-weight: normal;">
                                <span class="mr-1"><i class="fa fa-cube"></i></span>Settings Update
                            </div>
                            <div class="card-body">
                                <form action="{{ route('settings.updateOrInsert') }}" method="POST"
                                    enctype="multipart/form-data">
                                    @csrf
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group row mb-1">
                                                <label for="site_name" class="col-sm-3 p-0 pl-2 col-form-label"
                                                    style="font-size:12px;">Company Name</label>
                                                <div class="col-sm-9">

                                                    <input type="text" name="site_name" id="site_name"
                                                        class="form-control custominput"
                                                        value="{{ $settings->site_name ?? '' }}">
                                                    @error('site_name')
                                                        <span class="text-danger">{{ $message }}</span>
                                                    @enderror
                                                </div>

                                            </div>
                                            <div class="form-group row mb-1">
                                                <label for="phone" class="col-sm-3 p-0 pl-2 col-form-label"
                                                    style="font-size:12px;">Phone</label>
                                                <div class="col-sm-9">

                                                    <input type="text" name="phone" id="phone"
                                                        class="form-control custominput"
                                                        value="{{ $settings->phone ?? '' }}">
                                                    @error('phone')
                                                        <span class="text-danger">{{ $message }}</span>
                                                    @enderror
                                                </div>

                                            </div>
                                            <div class="form-group row mb-1">
                                                <label for="email" class="col-sm-3 p-0 pl-2 col-form-label"
                                                    style="font-size:12px;">Email</label>
                                                <div class="col-sm-9">

                                                    <input type="email" name="email" id="email"
                                                        class="form-control custominput"
                                                        value="{{ $settings->email ?? '' }}">
                                                    @error('email')
                                                        <span class="text-danger">{{ $message }}</span>
                                                    @enderror
                                                </div>

                                            </div>

                                            <div class="form-group row mb-1">
                                                <label for="map" class="col-sm-3 p-0 pl-2 col-form-label"
                                                    style="font-size:12px;">Map</label>
                                                <div class="col-sm-9">

                                                    <input type="text" name="map" id="map"
                                                        class="form-control custominput" value="{{ $settings->map ?? '' }}">
                                                    @error('map')
                                                        <span class="text-danger">{{ $message }}</span>
                                                    @enderror
                                                </div>

                                            </div>
                                            <div class="form-group row mb-1">
                                                <label for="address" class="col-sm-3 p-0 pl-2 col-form-label"
                                                    style="font-size:12px;">Address</label>
                                                <div class="col-sm-9">

                                                    <textarea type="text" name="address" id="address" class="form-control "rows="4" cols="40">{{ $settings->address ?? '' }}</textarea>
                                                    @error('address')
                                                        <span class="text-danger">{{ $message }}</span>
                                                    @enderror
                                                </div>

                                            </div>



                                        </div>

                                        <div class="col-md-6">

                                            <div class="form-group row mb-1">
                                                <label for="facebook" class="col-sm-3 p-0 pl-2 col-form-label"
                                                    style="font-size:12px;">Facebook</label>
                                                <div class="col-sm-9">

                                                    <input type="text" name="facebook" id="facebook"
                                                        class="form-control custominput"
                                                        value="{{ $settings->facebook ?? '' }}">
                                                    @error('facebook')
                                                        <span class="text-danger">{{ $message }}</span>
                                                    @enderror
                                                </div>

                                            </div>
                                            <div class="form-group row mb-1">
                                                <label for="instagram" class="col-sm-3 p-0 pl-2 col-form-label"
                                                    style="font-size:12px;">Instagram</label>
                                                <div class="col-sm-9">

                                                    <input type="text" name="instagram" id="instagram"
                                                        class="form-control custominput"
                                                        value="{{ $settings->instagram ?? '' }}">
                                                    @error('instagram')
                                                        <span class="text-danger">{{ $message }}</span>
                                                    @enderror
                                                </div>

                                            </div>

                                            <div class="form-group row mb-1">
                                                <label for="linkedin" class="col-sm-3 p-0 pl-2 col-form-label"
                                                    style="font-size:12px;">Linkedin</label>
                                                <div class="col-sm-9">

                                                    <input type="text" name="linkedin" id="linkedin"
                                                        class="form-control custominput"
                                                        value="{{ $settings->linkedin ?? '' }}">
                                                    @error('linkedin')
                                                        <span class="text-danger">{{ $message }}</span>
                                                    @enderror
                                                </div>

                                            </div>

                                            <div class="form-group row mb-1">
                                                <label for="twitter" class="col-sm-3 p-0 pl-2 col-form-label"
                                                    style="font-size:12px;">Twitter</label>
                                                <div class="col-sm-9">

                                                    <input type="text" name="twitter" id="twitter"
                                                        class="form-control custominput"
                                                        value="{{ $settings->twitter ?? '' }}">
                                                    @error('twitter')
                                                        <span class="text-danger">{{ $message }}</span>
                                                    @enderror
                                                </div>

                                            </div>

                                            <div class="form-group row mb-1">
                                                <label for="logo" class="col-sm-3 p-0 pl-2 col-form-label"
                                                    style="font-size:12px;">Logo</label>
                                                <div class="col-md-9">
                                                    <div class="custom-file">
                                                        <input type="file" class="custom-file-input" name="logo"
                                                            id="tf3">
                                                        <label class="custom-file-label" for="tf3">Choose
                                                            Logo</label>
                                                    </div>
                                                    @if ($settings->logo ?? '')
                                                        <img src="{{ asset('Backend/settingsimage/' . $settings->logo) }}"
                                                            alt="" width="100" class="mt-2">
                                                    @endif
                                                </div>
                                            </div>

                                            <div class="form-group row mb-1">
                                                <label for="favicon" class="col-sm-3 p-0 pl-2 col-form-label"
                                                    style="font-size:12px;">Favicon</label>
                                                <div class="col-md-9">
                                                    <div class="custom-file">
                                                        <input type="file" class="custom-file-input" name="favicon"
                                                            id="tf3">
                                                        <label class="custom-file-label" for="tf3">Choose
                                                            favicon</label>
                                                    </div>
                                                    @if ($settings->favicon ?? '')
                                                        <img src="{{ asset('Backend/settingsimage/' . $settings->favicon) }}"
                                                            alt="" width="100" class="mt-2">
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-footer d-flex justify-content-end">
                                        <div class="m-1">
                                            <a href="{{ route('settings.index') }}"
                                                class="btn btn-secondary btn-sm mr-1">Cancel</a>
                                            <button class="btn btn-primary btn-sm mr-1" type="submit">Save
                                            </button>
                                        </div>
                                    </div>
                                </form>

                            </div>

                        </div>



                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection
@push('js')
    <script src="https://cdn.ckeditor.com/4.22.1/basic/ckeditor.js"></script>

    <script>
        CKEDITOR.replace('description', {

        });
    </script>
    <script>
        $(document).ready(function() {
            @if (session('success'))
                $('#successToast').toast({
                    delay: 3000
                }); // 3 sec
                $('#successToast').toast('show');
            @endif
        });
    </script>
@endpush
