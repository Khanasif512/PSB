@extends('frontend.layouts.main')

@section('content')
    @php
        $memberCode = $memberdetails->member_code ?: 'PSB-' . sprintf('%06d', $memberdetails->id);
        $imagePath = $memberdetails->image
            ? 'Frontend/assets/img/memberimage/' . $memberdetails->image
            : null;
        $profileImage = asset($imagePath && is_file(public_path($imagePath))
            ? $imagePath
            : 'Frontend/assets/img/logo.webp');
        $visitingCardPath = $memberdetails->visiting_card
            ? 'Frontend/assets/img/visitingcardimage/' . $memberdetails->visiting_card
            : null;
        $memberFacts = [
            'Organization' => $memberdetails->organization,
            'Member batch' => $memberdetails->batch_group,
            'Job type' => $memberdetails->job_type,
            'Work area' => $memberdetails->area,
            'Career started' => $memberdetails->career_start,
            'Experience' => $memberdetails->experience,
            'Blood group' => $memberdetails->blood_group,
            'Present address' => $memberdetails->present_address,
            'Permanent address' => $memberdetails->permanent_address,
        ];
    @endphp

    <main class="psb-members-page psb-member-profile-page">
        <section class="psb-member-profile-hero" aria-labelledby="psb-member-profile-title">
            <div class="psb-members-shell">
                <nav class="psb-members-breadcrumb" aria-label="Breadcrumb">
                    <a href="{{ route('front.home') }}">Home</a>
                    <span aria-hidden="true"></span>
                    <a href="{{ route('member.show') }}">Members</a>
                    <span aria-hidden="true"></span>
                    <span aria-current="page">{{ \Illuminate\Support\Str::limit($memberdetails->name, 40) }}</span>
                </nav>

                <div class="psb-member-profile-heading">
                    <p class="psb-members-eyebrow"><span aria-hidden="true"></span>{{ $memberCode }}</p>
                    <h1 id="psb-member-profile-title">{{ $memberdetails->name }}<span>.</span></h1>
                    @if ($memberdetails->position)
                        <p class="psb-member-profile-position">{{ $memberdetails->position }}</p>
                    @endif
                    <a class="psb-member-profile-back" href="{{ route('member.show') }}">
                        <i class="bi bi-arrow-left" aria-hidden="true"></i> Back to members
                    </a>
                </div>
            </div>
        </section>

        <section class="psb-member-profile-content">
            <div class="psb-members-shell">
                <div class="psb-member-profile-grid">
                    <aside class="psb-member-profile-card" aria-label="Member profile">
                        <div class="psb-member-profile-photo">
                            <img src="{{ $profileImage }}" alt="{{ $memberdetails->name }}" fetchpriority="high">
                        </div>
                        <div class="psb-member-profile-card-copy">
                            <p class="psb-member-card-code">{{ $memberCode }}</p>
                            <h2>{{ $memberdetails->name }}</h2>
                            @if ($memberdetails->position)
                                <p>{{ $memberdetails->position }}</p>
                            @endif
                            @if ($memberdetails->organization)
                                <strong><i class="bi bi-building" aria-hidden="true"></i>{{ $memberdetails->organization }}</strong>
                            @endif
                        </div>
                        @if ($visitingCardPath && is_file(public_path($visitingCardPath)))
                            <a class="psb-member-visiting-card"
                                href="{{ asset($visitingCardPath) }}"
                                target="_blank" rel="noopener noreferrer">
                                <span><i class="bi bi-card-image" aria-hidden="true"></i> Visiting card</span>
                                <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
                            </a>
                        @endif
                    </aside>

                    <div class="psb-member-profile-details">
                        <header>
                            <p class="psb-members-eyebrow"><span aria-hidden="true"></span>Professional profile</p>
                            <h2>Experience, perspective<br><span>and connection.</span></h2>
                        </header>

                        <dl class="psb-member-facts">
                            @foreach ($memberFacts as $label => $value)
                                @if ($value)
                                    <div>
                                        <dt>{{ $label }}</dt>
                                        <dd>{{ $value }}</dd>
                                    </div>
                                @endif
                            @endforeach
                            @if ($memberdetails->email)
                                <div>
                                    <dt>Email</dt>
                                    <dd><a href="mailto:{{ $memberdetails->email }}">{{ $memberdetails->email }}</a></dd>
                                </div>
                            @endif
                            @if ($memberdetails->phone)
                                <div>
                                    <dt>Phone</dt>
                                    <dd><a href="tel:{{ preg_replace('/[^0-9+]/', '', $memberdetails->phone) }}">{{ $memberdetails->phone }}</a></dd>
                                </div>
                            @endif
                        </dl>

                        <a class="psb-member-profile-all" href="{{ route('member.show') }}">
                            Explore all members <i class="bi bi-arrow-right" aria-hidden="true"></i>
                        </a>
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection
