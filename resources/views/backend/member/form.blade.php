@extends('backend.layouts.main')
@section('content')
    @php($editing = $member->exists)
    <div class="page">
        <div class="page-inner">
            <header class="page-title-bar">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('member.index') }}">Members</a></li>
                        <li class="breadcrumb-item active" aria-current="page">{{ $editing ? 'Edit member' : 'Add member' }}</li>
                    </ol>
                </nav>
                <h1 class="page-title">{{ $editing ? 'Edit member profile' : 'Add member profile' }}</h1>
            </header>

            <div class="page-section">
                @include('backend.includes.message')

                @if ($errors->any())
                    <div class="alert alert-danger" role="alert">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="card">
                    <div class="card-body">
                        <form method="POST" enctype="multipart/form-data"
                            action="{{ $editing ? route('member.update', $member->id) : route('member.admin.store') }}">
                            @csrf
                            @if ($editing)
                                @method('PUT')
                            @endif

                            <h2 class="h5 mb-3">Public profile</h2>
                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label for="member-name">Full name <span class="text-danger">*</span></label>
                                    <input id="member-name" class="form-control" name="name" required maxlength="255"
                                        value="{{ old('name', $member->name) }}">
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="member-position">Position / designation</label>
                                    <input id="member-position" class="form-control" name="position" maxlength="255"
                                        value="{{ old('position', $member->position) }}">
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="member-organization">Organization</label>
                                    <input id="member-organization" class="form-control" name="organization" maxlength="255"
                                        value="{{ old('organization', $member->organization) }}">
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="member-email">Public email</label>
                                    <input id="member-email" class="form-control" type="email" name="email" maxlength="255"
                                        value="{{ old('email', $member->email) }}">
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="member-phone">Phone</label>
                                    <input id="member-phone" class="form-control" name="phone" maxlength="50"
                                        value="{{ old('phone', $member->phone) }}">
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="member-area">Area</label>
                                    <input id="member-area" class="form-control" name="area" maxlength="255"
                                        value="{{ old('area', $member->area) }}">
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="member-image">Profile image</label>
                                    <input id="member-image" class="form-control-file" type="file" name="image"
                                        accept="image/jpeg,image/png,image/gif,image/webp">
                                    @if ($member->image)
                                        <div class="mt-2">
                                            <img src="{{ asset('Frontend/assets/img/memberimage/' . $member->image) }}"
                                                alt="Current profile image" style="max-width:120px;max-height:120px">
                                        </div>
                                    @endif
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="member-visiting-card">Visiting card</label>
                                    <input id="member-visiting-card" class="form-control-file" type="file"
                                        name="visiting_card" accept="image/jpeg,image/png,image/gif,image/webp">
                                    @if ($member->visiting_card)
                                        <div class="mt-2">
                                            <a href="{{ asset('Frontend/assets/img/visitingcardimage/' . $member->visiting_card) }}"
                                                target="_blank" rel="noopener">View current card</a>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <hr>
                            <h2 class="h5 mb-3">Membership details</h2>
                            <div class="form-row">
                                <div class="form-group col-md-4">
                                    <label for="member-bim-id">BIM ID</label>
                                    <input id="member-bim-id" class="form-control" name="bim_id" maxlength="255"
                                        value="{{ old('bim_id', $member->bim_id) }}">
                                </div>
                                <div class="form-group col-md-4">
                                    <label for="member-code">Member code</label>
                                    <input id="member-code" class="form-control" name="member_code" maxlength="255"
                                        value="{{ old('member_code', $member->member_code) }}">
                                </div>
                                <div class="form-group col-md-4">
                                    <label for="member-batch">Batch</label>
                                    <input id="member-batch" class="form-control" name="batch_group" maxlength="255"
                                        value="{{ old('batch_group', $member->batch_group) }}">
                                </div>
                                <div class="form-group col-md-4">
                                    <label for="member-blood">Blood group</label>
                                    <input id="member-blood" class="form-control" name="blood_group" maxlength="20"
                                        value="{{ old('blood_group', $member->blood_group) }}">
                                </div>
                                <div class="form-group col-md-4">
                                    <label for="member-career-start">Career start</label>
                                    <input id="member-career-start" class="form-control" name="career_start" maxlength="255"
                                        value="{{ old('career_start', $member->career_start) }}">
                                </div>
                                <div class="form-group col-md-4">
                                    <label for="member-experience">Experience</label>
                                    <input id="member-experience" class="form-control" name="experience" maxlength="255"
                                        value="{{ old('experience', $member->experience) }}">
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="member-job-type">Job type</label>
                                    <input id="member-job-type" class="form-control" name="job_type" maxlength="255"
                                        value="{{ old('job_type', $member->job_type) }}">
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="member-facebook">Facebook profile</label>
                                    <input id="member-facebook" class="form-control" name="facebook_id" maxlength="255"
                                        value="{{ old('facebook_id', $member->facebook_id) }}">
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="member-linkedin">LinkedIn profile</label>
                                    <input id="member-linkedin" class="form-control" name="linkdin_id" maxlength="255"
                                        value="{{ old('linkdin_id', $member->linkdin_id) }}">
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="member-present-address">Present address</label>
                                    <textarea id="member-present-address" class="form-control" name="present_address"
                                        rows="2" maxlength="2000">{{ old('present_address', $member->present_address) }}</textarea>
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="member-permanent-address">Permanent address</label>
                                    <textarea id="member-permanent-address" class="form-control" name="permanent_address"
                                        rows="2" maxlength="2000">{{ old('permanent_address', $member->permanent_address) }}</textarea>
                                </div>
                            </div>

                            <hr>
                            <h2 class="h5 mb-3">Account and homepage display</h2>
                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label for="member-login-email">Login email <span class="text-danger">*</span></label>
                                    <input id="member-login-email" class="form-control" type="email" name="login_email"
                                        required maxlength="255" autocomplete="username"
                                        value="{{ old('login_email', $member->login_email) }}">
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="member-password">
                                        Password {{ $editing ? '(leave blank to keep current)' : '*' }}
                                    </label>
                                    <input id="member-password" class="form-control" type="password" name="password"
                                        minlength="8" autocomplete="new-password" {{ $editing ? '' : 'required' }}>
                                </div>
                                <div class="form-group col-md-4">
                                    <label for="member-homepage-order">Homepage order</label>
                                    <input id="member-homepage-order" class="form-control" type="number"
                                        name="homepage_order" min="0" max="65535" required
                                        value="{{ old('homepage_order', $member->homepage_order ?? 0) }}">
                                    <small class="form-text text-muted">Lower numbers appear first.</small>
                                </div>
                                <div class="form-group col-md-8 d-flex align-items-center">
                                    <input type="hidden" name="is_homepage_visible" value="0">
                                    <div class="custom-control custom-checkbox">
                                        <input id="member-homepage-visible" class="custom-control-input"
                                            type="checkbox" name="is_homepage_visible" value="1"
                                            {{ old('is_homepage_visible', $member->is_homepage_visible ?? true) ? 'checked' : '' }}>
                                        <label class="custom-control-label" for="member-homepage-visible">
                                            Show this profile in the homepage Our members section
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex flex-wrap mt-3">
                                <button class="btn btn-primary mr-2" type="submit">
                                    {{ $editing ? 'Save member' : 'Create member' }}
                                </button>
                                <a class="btn btn-light" href="{{ route('member.index') }}">Cancel</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
