@extends('frontend.layouts.main')

@section('title', 'Member registration | ' . ($settings?->site_name ?? 'Professionals Society of Bangladesh'))

@push('css')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css"
        rel="stylesheet" data-psb-page-style>
    <link href="{{ asset('Frontend/assets/css/registration.css') }}?v={{ filemtime(public_path('Frontend/assets/css/registration.css')) }}"
        rel="stylesheet" data-psb-page-style>
@endpush

@section('content')
    <main class="psb-registration-page">
        <section class="psb-registration-hero">
            <div class="psb-registration-shell">
                <nav class="psb-registration-breadcrumb" aria-label="Breadcrumb">
                    <a href="{{ route('front.home') }}">Home</a>
                    <span aria-hidden="true"></span>
                    <span aria-current="page">Member registration</span>
                </nav>
                <div class="psb-registration-hero-grid">
                    <div class="psb-registration-hero-copy">
                        <p class="psb-registration-eyebrow"><span aria-hidden="true"></span>{{ $registrationPage->eyebrow }}</p>
                        <h1>{{ $registrationPage->heading }} <span>{{ $registrationPage->highlight }}</span></h1>
                        <p>{{ $registrationPage->description }}</p>
                        <a class="psb-registration-hero-link" href="#registration-form">
                            Start your registration <span aria-hidden="true">↓</span>
                        </a>
                    </div>
                    <div class="psb-registration-hero-art" aria-hidden="true">
                        <div class="psb-registration-orbit psb-registration-orbit-one"></div>
                        <div class="psb-registration-orbit psb-registration-orbit-two"></div>
                        <div class="psb-registration-orbit psb-registration-orbit-three"></div>
                        <span class="psb-registration-node psb-registration-node-top"></span>
                        <span class="psb-registration-node psb-registration-node-left"></span>
                        <span class="psb-registration-node psb-registration-node-right"></span>
                        <div class="psb-registration-mark">
                            @if ($settings?->logo)
                                <img src="{{ asset('Backend/settingsimage/' . $settings->logo) }}" alt="" loading="lazy">
                            @else
                                <span>PSB</span>
                            @endif
                        </div>
                        <p class="psb-registration-art-caption">PEOPLE · PURPOSE · PROGRESS</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="psb-registration-body" id="registration-form">
            <div class="psb-registration-shell psb-registration-layout">
                <aside class="psb-registration-aside">
                    <p class="psb-registration-eyebrow psb-registration-eyebrow-dark">
                        <span aria-hidden="true"></span>Why join PSB
                    </p>
                    <h2>Make your next connection count.</h2>
                    <p>Membership brings you closer to people and ideas that help professional practice move forward.</p>
                    <ul>
                        <li><span aria-hidden="true">01</span> Meet professionals across industries</li>
                        <li><span aria-hidden="true">02</span> Take part in events and learning</li>
                        <li><span aria-hidden="true">03</span> Share what you know with the community</li>
                    </ul>
                    <a href="{{ route('course.view') }}">Explore PSB training <span aria-hidden="true">↗</span></a>
                </aside>

                <div class="psb-registration-card">
                    <div class="psb-registration-card-heading">
                        <p class="psb-registration-step">MEMBERSHIP APPLICATION <span>01 / 01</span></p>
                        <h2>{{ $registrationPage->form_heading }}</h2>
                        <p>Complete your profile and create your sign-in details.</p>
                    </div>

                    @if (session('success'))
                        <div class="psb-registration-alert psb-registration-success" role="status">
                            {{ session('success') }}
                        </div>
                    @endif
                    @if ($errors->any())
                        <div class="psb-registration-alert psb-registration-error" role="alert">
                            <strong>Please review the highlighted information.</strong>
                            <ul class="mb-0 mt-2">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form class="psb-registration-form" method="post" action="{{ route('member.store') }}"
                        enctype="multipart/form-data">
                        @csrf
                        <fieldset class="psb-registration-fieldset">
                            <legend><span>01</span> About you</legend>
                            <div class="psb-registration-fields">
                                <div class="psb-registration-field">
                                    <label for="name">Full name <span>*</span></label>
                                    <input type="text" name="name" id="name" value="{{ old('name') }}"
                                        placeholder="Your full name" autocomplete="name" required>
                                    @error('name')<small class="psb-registration-field-error">{{ $message }}</small>@enderror
                                </div>
                                <div class="psb-registration-field">
                                    <label for="organization">Present organization <span>*</span></label>
                                    <input type="text" name="organization" id="organization"
                                        value="{{ old('organization') }}" placeholder="Organization name"
                                        autocomplete="organization" required>
                                    @error('organization')<small class="psb-registration-field-error">{{ $message }}</small>@enderror
                                </div>
                                <div class="psb-registration-field">
                                    <label for="position">Position</label>
                                    <input type="text" name="position" id="position" value="{{ old('position') }}"
                                        placeholder="Your role or position">
                                    @error('position')<small class="psb-registration-field-error">{{ $message }}</small>@enderror
                                </div>
                                <div class="psb-registration-field">
                                    <label for="batch_group">PSB batch <span>*</span></label>
                                    <select class="psb-registration-select" name="batch_group" id="batch_group" required>
                                        <option value="">Select batch</option>
                                        @foreach ($batchs as $key => $batch)
                                            <option value="{{ $key }}" @selected(old('batch_group') === $key)>
                                                {{ $batch }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('batch_group')<small class="psb-registration-field-error">{{ $message }}</small>@enderror
                                </div>
                                <div class="psb-registration-field">
                                    <label for="blood_group">Blood group <span>*</span></label>
                                    <select class="psb-registration-select" name="blood_group" id="blood_group" required>
                                        <option value="">Select blood group</option>
                                        @foreach ($bloods as $key => $blood)
                                            <option value="{{ $key }}" @selected(old('blood_group') === $key)>
                                                {{ $blood }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('blood_group')<small class="psb-registration-field-error">{{ $message }}</small>@enderror
                                </div>
                                <div class="psb-registration-field">
                                    <label for="career_start">Career start year</label>
                                    <input type="number" name="career_start" id="career_start"
                                        value="{{ old('career_start') }}" placeholder="e.g. 2015" min="1950"
                                        max="{{ now()->year }}">
                                    @error('career_start')<small class="psb-registration-field-error">{{ $message }}</small>@enderror
                                </div>
                            </div>
                        </fieldset>

                        <fieldset class="psb-registration-fieldset">
                            <legend><span>02</span> Contact and location</legend>
                            <div class="psb-registration-fields">
                                <div class="psb-registration-field">
                                    <label for="email">Professional email</label>
                                    <input type="email" name="email" id="email" value="{{ old('email') }}"
                                        placeholder="name@example.com" autocomplete="email">
                                    @error('email')<small class="psb-registration-field-error">{{ $message }}</small>@enderror
                                </div>
                                <div class="psb-registration-field">
                                    <label for="phone">Phone number</label>
                                    <input type="tel" name="phone" id="phone" value="{{ old('phone') }}"
                                        placeholder="+880" autocomplete="tel">
                                    @error('phone')<small class="psb-registration-field-error">{{ $message }}</small>@enderror
                                </div>
                                <div class="psb-registration-field">
                                    <label for="area">District / area</label>
                                    <select class="psb-registration-select" name="area" id="area">
                                        <option value="">Select area</option>
                                        @foreach ($areas as $division => $districts)
                                            <optgroup label="{{ $division }}">
                                                @foreach ($districts as $district)
                                                    <option value="{{ $district }}" @selected(old('area') === $district)>
                                                        {{ $district }}
                                                    </option>
                                                @endforeach
                                            </optgroup>
                                        @endforeach
                                    </select>
                                    @error('area')<small class="psb-registration-field-error">{{ $message }}</small>@enderror
                                </div>
                                <div class="psb-registration-field">
                                    <label for="job_type_local">Work location</label>
                                    <div class="psb-registration-radio-group">
                                        <label>
                                            <input type="radio" name="job_type" id="job_type_local" value="local"
                                                @checked(old('job_type') === 'local')>
                                            <span>Bangladesh</span>
                                        </label>
                                        <label>
                                            <input type="radio" name="job_type" id="job_type_abroad" value="abroad"
                                                @checked(old('job_type') === 'abroad')>
                                            <span>Abroad</span>
                                        </label>
                                    </div>
                                    @error('job_type')<small class="psb-registration-field-error">{{ $message }}</small>@enderror
                                </div>
                                <div class="psb-registration-field">
                                    <label for="present_address">Present address</label>
                                    <input type="text" name="present_address" id="present_address"
                                        value="{{ old('present_address') }}" placeholder="Present address"
                                        autocomplete="street-address">
                                    @error('present_address')<small class="psb-registration-field-error">{{ $message }}</small>@enderror
                                </div>
                                <div class="psb-registration-field">
                                    <label for="permanent_address">Permanent address</label>
                                    <input type="text" name="permanent_address" id="permanent_address"
                                        value="{{ old('permanent_address') }}" placeholder="Permanent address">
                                    @error('permanent_address')<small class="psb-registration-field-error">{{ $message }}</small>@enderror
                                </div>
                                <div class="psb-registration-field">
                                    <label for="facebook_id">Facebook profile</label>
                                    <input type="text" name="facebook_id" id="facebook_id"
                                        value="{{ old('facebook_id') }}" placeholder="https://">
                                    @error('facebook_id')<small class="psb-registration-field-error">{{ $message }}</small>@enderror
                                </div>
                                <div class="psb-registration-field">
                                    <label for="linkdin_id">LinkedIn profile</label>
                                    <input type="text" name="linkdin_id" id="linkdin_id"
                                        value="{{ old('linkdin_id') }}" placeholder="https://">
                                    @error('linkdin_id')<small class="psb-registration-field-error">{{ $message }}</small>@enderror
                                </div>
                            </div>
                        </fieldset>

                        <fieldset class="psb-registration-fieldset">
                            <legend><span>03</span> Profile documents</legend>
                            <div class="psb-registration-fields">
                                <div class="psb-registration-field">
                                    <label for="image">Profile photo</label>
                                    <input type="file" name="image" id="image" accept="image/jpeg,image/png,image/gif,image/svg+xml">
                                    <small>JPG, PNG, GIF or SVG · up to 2 MB</small>
                                    @error('image')<small class="psb-registration-field-error">{{ $message }}</small>@enderror
                                    <img class="psb-registration-preview" id="imagePreview" alt="Profile photo preview" hidden>
                                </div>
                                <div class="psb-registration-field">
                                    <label for="visiting_card">Visiting card</label>
                                    <input type="file" name="visiting_card" id="visiting_card"
                                        accept="image/jpeg,image/png,image/gif,image/svg+xml">
                                    <small>JPG, PNG, GIF or SVG · up to 2 MB</small>
                                    @error('visiting_card')<small class="psb-registration-field-error">{{ $message }}</small>@enderror
                                    <img class="psb-registration-preview" id="visiting_cardPreview"
                                        alt="Visiting card preview" hidden>
                                </div>
                            </div>
                        </fieldset>

                        <fieldset class="psb-registration-fieldset">
                            <legend><span>04</span> Sign-in details</legend>
                            <div class="psb-registration-fields">
                                <div class="psb-registration-field">
                                    <label for="login_email">Account email <span>*</span></label>
                                    <input type="email" name="login_email" id="login_email"
                                        value="{{ old('login_email') }}" placeholder="name@example.com"
                                        autocomplete="email" required>
                                    @error('login_email')<small class="psb-registration-field-error">{{ $message }}</small>@enderror
                                </div>
                                <div class="psb-registration-field">
                                    <label for="password">Create password <span>*</span></label>
                                    <input type="password" name="password" id="password" placeholder="Create a password"
                                        autocomplete="new-password" required>
                                    @error('password')<small class="psb-registration-field-error">{{ $message }}</small>@enderror
                                </div>
                            </div>
                        </fieldset>

                        <div class="psb-registration-submit">
                            @if ($registrationPage->privacy_note)
                                <p>{{ $registrationPage->privacy_note }}</p>
                            @endif
                            <button type="submit">{{ $registrationPage->submit_label }} <span aria-hidden="true">↗</span></button>
                        </div>
                    </form>
                </div>
            </div>
        </section>
    </main>
@endsection

@push('js')
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        $(function () {
            if (!$.fn.select2) return;

            $('.psb-registration-select').select2({
                width: '100%',
                minimumResultsForSearch: 8
            });
        });

        (() => {
            document.querySelectorAll('.psb-registration-field input[type="file"]').forEach((input) => {
                input.addEventListener('change', () => {
                    const preview = document.getElementById(`${input.id}Preview`);
                    const file = input.files?.[0];
                    if (!preview) return;

                    if (!file) {
                        preview.removeAttribute('src');
                        preview.hidden = true;
                        return;
                    }

                    preview.src = URL.createObjectURL(file);
                    preview.hidden = false;
                });
            });
        })();
    </script>
@endpush
