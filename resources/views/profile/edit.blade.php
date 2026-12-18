@extends('backend.layouts.main') 

@section('content')
<div class="container py-4">
    <h2 class="mb-4">Profile</h2>

    <div class="row">
        <div class="col-lg-8">

            <div class="card mb-4 shadow-sm">
                <div class="card-header bg-primary text-white">
                    Update Profile Information
                </div>
                <div class="card-body">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <div class="card mb-4 shadow-sm">
                <div class="card-header bg-primary text-white">
                    Update Password
                </div>
                <div class="card-body">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <div class="card mb-4 shadow-sm">
                <div class="card-header bg-primary text-white">
                    Delete Account
                </div>
                <div class="card-body">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
