@extends('frontend.layouts.main')

@section('content')
    @php
        $nextEvent = $upcomingEvents->first();
        $linkedinUrl = $settings?->linkedin;
    @endphp

    <main class="psb-events-page">
        <section class="psb-events-hero" aria-labelledby="psb-events-title">
            <div class="psb-events-shell">
                <nav class="psb-events-breadcrumb" aria-label="Breadcrumb">
                    <a href="{{ route('front.home') }}">Home</a>
                    <span aria-hidden="true"></span>
                    <span aria-current="page">Events</span>
                </nav>

                <div class="psb-events-hero-grid">
                    <div class="psb-events-hero-copy">
                        <p class="psb-events-eyebrow"><span aria-hidden="true"></span>{{ $pageContent['hero']['eyebrow'] }}</p>
                        <h1 id="psb-events-title">{{ $pageContent['hero']['title'] }}<span>.</span></h1>
                        <p>{{ $pageContent['hero']['intro'] }}</p>
                        <a class="psb-events-hero-link" href="#psb-events-archive">
                            {{ $pageContent['hero']['archive_link'] }} <i class="bi bi-arrow-down-right" aria-hidden="true"></i>
                        </a>
                    </div>

                    <div class="psb-events-hero-art" aria-hidden="true">
                        <span class="psb-events-hero-orbit psb-events-hero-orbit-one"></span>
                        <span class="psb-events-hero-orbit psb-events-hero-orbit-two"></span>
                        <span class="psb-events-hero-shape psb-events-hero-shape-top"></span>
                        <span class="psb-events-hero-shape psb-events-hero-shape-left"></span>
                        <span class="psb-events-hero-shape psb-events-hero-shape-right"></span>
                        <span class="psb-events-hero-mark">
                            @if ($settings?->logo)
                                <img src="{{ asset('Backend/settingsimage/' . $settings->logo) }}" alt="">
                            @else
                                <span>PSB</span>
                            @endif
                        </span>
                        <span class="psb-events-hero-caption">{{ $pageContent['hero']['visual_caption'] }}</span>
                    </div>
                </div>

                <div class="psb-events-hero-foot">
                    <span>{{ $pageContent['hero']['footer_left'] }}</span>
                    <span>{{ $pageContent['hero']['footer_right'] }} <i class="bi bi-arrow-down-right" aria-hidden="true"></i></span>
                </div>
            </div>
        </section>

        <section class="psb-events-next-section" aria-labelledby="psb-events-next-title">
            <div class="psb-events-shell">
                @if ($nextEvent)
                    @php
                        $nextEventDate = \Illuminate\Support\Carbon::parse($nextEvent->start_time);
                    @endphp
                    <article class="psb-events-next-card">
                        <div class="psb-events-next-copy">
                            <span class="psb-events-pill"><span aria-hidden="true"></span>{{ $pageContent['next']['label'] }}</span>
                            <p class="psb-events-next-date">
                                <span>{{ $nextEventDate->format('M') }}</span>
                                {{ $nextEventDate->format('d') }}
                            </p>
                            <h2 id="psb-events-next-title">{{ $nextEvent->title }}</h2>
                            @if ($nextEvent->description)
                                <p class="psb-events-next-description">
                                    {{ \Illuminate\Support\Str::words(strip_tags(html_entity_decode($nextEvent->description, ENT_QUOTES | ENT_HTML5)), 35, '…') }}
                                </p>
                            @endif
                            <a class="psb-events-primary-link" href="{{ route('event.details', $nextEvent->slug ?: $nextEvent->id) }}">
                                {{ $pageContent['next']['details_label'] }} <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
                            </a>
                        </div>
                        <div class="psb-events-next-media">
                            @if ($nextEvent->image)
                                <img src="{{ asset('Backend/images/eventimage/' . $nextEvent->image) }}"
                                    alt="{{ $nextEvent->title }}" loading="lazy" decoding="async">
                            @else
                                <span class="psb-events-next-placeholder" aria-hidden="true">PSB</span>
                            @endif
                            <span class="psb-events-next-media-caption">{{ $pageContent['next']['media_caption'] }}</span>
                        </div>
                    </article>
                @else
                    <article class="psb-events-tba-card" aria-labelledby="psb-events-next-title">
                        <div class="psb-events-tba-copy">
                            <span class="psb-events-pill"><span aria-hidden="true"></span>{{ $pageContent['next']['label'] }}</span>
                            <p class="psb-events-tba">{{ $pageContent['next']['tba_label'] }}</p>
                            <h2 id="psb-events-next-title">{{ $pageContent['next']['empty_heading'] }}</h2>
                        </div>
                        <div class="psb-events-tba-note">
                            <p>{{ $pageContent['next']['empty_intro'] }}</p>
                            <a class="psb-events-primary-link"
                                href="{{ $linkedinUrl ?: route('member.register') }}"
                                @if ($linkedinUrl) target="_blank" rel="noopener noreferrer" @endif>
                                {{ $linkedinUrl ? $pageContent['next']['linkedin_label'] : $pageContent['next']['member_label'] }}
                                <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
                            </a>
                        </div>
                    </article>
                @endif
            </div>
        </section>

        <section class="psb-events-formats" aria-labelledby="psb-events-formats-title">
            <div class="psb-events-shell">
                <header class="psb-events-section-heading">
                    <div>
                        <p class="psb-events-eyebrow"><span aria-hidden="true"></span>{{ $pageContent['formats']['eyebrow'] }}</p>
                        <h2 id="psb-events-formats-title">{{ $pageContent['formats']['heading'] }}<br><span>{{ $pageContent['formats']['highlight'] }}</span></h2>
                    </div>
                    <p>{{ $pageContent['formats']['intro'] }}</p>
                </header>

                <div class="psb-events-format-grid">
                    @php
                        $formatIcons = ['bi-people', 'bi-lightbulb', 'bi-chat-heart'];
                    @endphp
                    @foreach ($pageContent['formats']['items'] as $index => $format)
                        <article class="psb-events-format-card">
                            <div class="psb-events-format-meta"><span>{{ sprintf('%02d', $index + 1) }}</span><span>{{ $format['meta'] }}</span></div>
                            <span class="psb-events-format-icon" aria-hidden="true"><i class="bi {{ $formatIcons[$index] ?? 'bi-stars' }}"></i></span>
                            <h3>{{ $format['title'] }}</h3>
                            <p>{{ $format['description'] }}</p>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="psb-events-archive" id="psb-events-archive" aria-labelledby="psb-events-archive-title">
            <div class="psb-events-shell">
                <header class="psb-events-section-heading psb-events-archive-heading">
                    <div>
                        <p class="psb-events-eyebrow"><span aria-hidden="true"></span>{{ $pageContent['archive']['eyebrow'] }}</p>
                        <h2 id="psb-events-archive-title">{{ $pageContent['archive']['heading'] }}<br><span>{{ $pageContent['archive']['highlight'] }}</span></h2>
                    </div>
                    <p>{{ $pastEvents->count() }} {{ $pastEvents->count() === 1 ? $pageContent['archive']['count_singular'] : $pageContent['archive']['count_plural'] }} {{ $pageContent['archive']['count_suffix'] }}</p>
                </header>

                @forelse ($eventsByYear as $year => $yearEvents)
                    <div class="psb-events-year-group">
                        <h3 class="psb-events-year">{{ $year }}</h3>
                        <div class="psb-events-list">
                            @foreach ($yearEvents as $event)
                                @php
                                    $eventDate = $event->published_date
                                        ? \Illuminate\Support\Carbon::parse($event->published_date)
                                        : null;
                                    $eventUrl = route('event.details', $event->slug ?: $event->id);
                                    $eventSummary = \Illuminate\Support\Str::words(
                                        strip_tags(html_entity_decode($event->description ?? '', ENT_QUOTES | ENT_HTML5)),
                                        24,
                                        '…'
                                    );
                                @endphp
                                <article class="psb-events-list-card">
                                    <a class="psb-events-list-media" href="{{ $eventUrl }}" aria-label="Read {{ $event->title }}">
                                        @if ($event->image)
                                            <img src="{{ asset('Backend/images/eventimage/' . $event->image) }}"
                                                alt="" loading="lazy" decoding="async">
                                        @else
                                            <span class="psb-events-list-placeholder" aria-hidden="true">PSB</span>
                                        @endif
                                    </a>
                                    <div class="psb-events-list-date">
                                        @if ($eventDate)
                                            <time datetime="{{ $eventDate->format('Y-m-d') }}">{{ $eventDate->format('d M Y') }}</time>
                                        @else
                                            <span>{{ $pageContent['archive']['date_unknown'] }}</span>
                                        @endif
                                        @if ($event->type)
                                            <span class="psb-events-list-type">{{ $event->type }}</span>
                                        @endif
                                    </div>
                                    <div class="psb-events-list-copy">
                                        <h4><a href="{{ $eventUrl }}">{{ $event->title }}</a></h4>
                                        @if ($eventSummary)
                                            <p>{{ $eventSummary }}</p>
                                        @endif
                                    </div>
                                    <a class="psb-events-list-arrow" href="{{ $eventUrl }}"
                                        aria-label="Read more about {{ $event->title }}">
                                        <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
                                    </a>
                                </article>
                            @endforeach
                        </div>
                    </div>
                @empty
                    <div class="psb-events-empty">
                        <span class="psb-events-empty-mark" aria-hidden="true"><i class="bi bi-calendar2-week"></i></span>
                        <h3>{{ $pageContent['archive']['empty_heading'] }}</h3>
                        <p>{{ $pageContent['archive']['empty_intro'] }}</p>
                        <a class="psb-events-primary-link" href="{{ route('member.register') }}">
                            {{ $pageContent['archive']['empty_link_label'] }} <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
                        </a>
                    </div>
                @endforelse
            </div>
        </section>

        <section class="psb-events-join" aria-labelledby="psb-events-join-title">
            <div class="psb-events-shell psb-events-join-inner">
                <div class="psb-events-join-mark" aria-hidden="true">
                    @if ($settings?->logo)
                        <img src="{{ asset('Backend/settingsimage/' . $settings->logo) }}" alt="">
                    @else
                        <span>PSB</span>
                    @endif
                </div>
                <div class="psb-events-join-copy">
                    <p class="psb-events-eyebrow"><span aria-hidden="true"></span>{{ $pageContent['join']['eyebrow'] }}</p>
                    <h2 id="psb-events-join-title">{{ $pageContent['join']['heading'] }}<br><span>{{ $pageContent['join']['highlight'] }}</span></h2>
                    <p>{{ $pageContent['join']['intro'] }}</p>
                    <div class="psb-events-join-actions">
                        <a class="psb-events-join-primary" href="{{ route('member.register') }}">
                            {{ $pageContent['join']['member_label'] }} <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
                        </a>
                        @if ($linkedinUrl)
                            <a class="psb-events-join-secondary" href="{{ $linkedinUrl }}" target="_blank" rel="noopener noreferrer">
                                {{ $pageContent['join']['linkedin_label'] }} <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection
