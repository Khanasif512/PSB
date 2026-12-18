@extends('frontend.layouts.main')

@section('title', 'Training | ' . ($settings?->site_name ?? 'Professionals Society of Bangladesh'))

@push('css')
    <link href="{{ asset('Frontend/assets/css/courses.css') }}?v={{ filemtime(public_path('Frontend/assets/css/courses.css')) }}"
        rel="stylesheet" data-psb-page-style>
@endpush

@section('content')
    <main class="psb-courses-page">
        <section class="psb-courses-hero">
            <div class="psb-courses-shell">
                <nav class="psb-courses-breadcrumb" aria-label="Breadcrumb">
                    <a href="{{ route('front.home') }}">Home</a>
                    <span aria-hidden="true"></span>
                    <span aria-current="page">Training</span>
                </nav>

                <div class="psb-courses-hero-grid">
                    <div class="psb-courses-hero-copy">
                        <p class="psb-courses-eyebrow"><span aria-hidden="true"></span>{{ $coursePage->eyebrow }}</p>
                        <h1>{{ $coursePage->heading }} <span>{{ $coursePage->highlight }}</span></h1>
                        <p class="psb-courses-intro">{{ $coursePage->description }}</p>
                        <a class="psb-courses-hero-link" href="{{ route('member.register') }}">
                            {{ $coursePage->button_label }} <span aria-hidden="true">↗</span>
                        </a>
                    </div>

                    <div class="psb-courses-hero-art" aria-hidden="true">
                        <div class="psb-courses-orbit psb-courses-orbit-one"></div>
                        <div class="psb-courses-orbit psb-courses-orbit-two"></div>
                        <div class="psb-courses-orbit psb-courses-orbit-three"></div>
                        <span class="psb-courses-node psb-courses-node-top"></span>
                        <span class="psb-courses-node psb-courses-node-left"></span>
                        <span class="psb-courses-node psb-courses-node-right"></span>
                        <div class="psb-courses-mark">
                            @if ($settings?->logo)
                                <img src="{{ asset('Backend/settingsimage/' . $settings->logo) }}"
                                    alt="" loading="lazy">
                            @else
                                <span>PSB</span>
                            @endif
                        </div>
                        <p class="psb-courses-art-caption">LEARN · SHARE · ADVANCE</p>
                    </div>
                </div>
            </div>
            <div class="psb-courses-hero-footer">
                <span>Professional development</span>
                <span>{{ str_pad((string) $courses->count(), 2, '0', STR_PAD_LEFT) }} learning resources</span>
            </div>
        </section>

        <section class="psb-courses-library" aria-labelledby="psb-courses-heading">
            <div class="psb-courses-shell">
                <div class="psb-courses-section-heading">
                    <div>
                        <p class="psb-courses-eyebrow psb-courses-eyebrow-dark">
                            <span aria-hidden="true"></span>Knowledge in motion
                        </p>
                        <h2 id="psb-courses-heading">Explore our <span>training.</span></h2>
                    </div>
                    <p>Practical resources and learning opportunities, curated by the PSB community.</p>
                </div>

                @if ($courses->isNotEmpty())
                    <div class="psb-courses-grid">
                        @foreach ($courses as $course)
                            <article class="psb-course-card">
                                <div class="psb-course-card-top">
                                    <span class="psb-course-index">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                    <span class="psb-course-card-icon" aria-hidden="true">↗</span>
                                </div>
                                <div class="psb-course-card-content">
                                    @if ($course->start || $course->end)
                                        <p class="psb-course-dates">
                                            @if ($course->start)
                                                <time>{{ $course->start }}</time>
                                            @endif
                                            @if ($course->start && $course->end)
                                                <span aria-hidden="true">—</span>
                                            @endif
                                            @if ($course->end)
                                                <time>{{ $course->end }}</time>
                                            @endif
                                        </p>
                                    @else
                                        <p class="psb-course-dates">PSB learning resource</p>
                                    @endif
                                    <h3>{{ $course->title }}</h3>
                                    <p class="psb-course-description">
                                        {{ \Illuminate\Support\Str::limit(trim(strip_tags($course->description)), 260) }}
                                    </p>
                                </div>
                                @if ($course->file)
                                    <div class="psb-course-card-actions">
                                        <a href="{{ asset('Backend/coursefile/' . $course->file) }}"
                                            target="_blank" rel="noopener">
                                            View resource <span aria-hidden="true">↗</span>
                                        </a>
                                        <a href="{{ asset('Backend/coursefile/' . $course->file) }}" download
                                            aria-label="Download resource for {{ $course->title }}">
                                            Download <span aria-hidden="true">↓</span>
                                        </a>
                                    </div>
                                @else
                                    <div class="psb-course-card-actions">
                                        <a href="{{ route('member.register') }}">
                                            Join the community <span aria-hidden="true">↗</span>
                                        </a>
                                    </div>
                                @endif
                            </article>
                        @endforeach
                    </div>
                @else
                    <div class="psb-courses-empty">
                        <span aria-hidden="true">✳</span>
                        <h3>New learning opportunities are on the way.</h3>
                        <p>Check back soon for training and resources from the PSB community.</p>
                    </div>
                @endif
            </div>
        </section>

        <section class="psb-courses-community">
            <div class="psb-courses-shell psb-courses-community-inner">
                <div>
                    <p class="psb-courses-eyebrow"><span aria-hidden="true"></span>Keep growing together</p>
                    <h2>Bring your next idea into the room.</h2>
                </div>
                <a href="{{ route('member.register') }}">
                    {{ $coursePage->button_label }} <span aria-hidden="true">↗</span>
                </a>
            </div>
        </section>
    </main>
@endsection
