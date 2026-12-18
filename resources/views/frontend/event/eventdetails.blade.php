@extends('frontend.layouts.main')

@section('content')
    @php
        $eventDate = $event->published_date
            ? \Illuminate\Support\Carbon::parse($event->published_date)
            : null;
        $eventStart = $event->start_time
            ? \Illuminate\Support\Carbon::parse($event->start_time)
            : null;
    @endphp

    <main class="psb-events-page psb-event-detail-page">
        <section class="psb-event-detail-hero" aria-labelledby="psb-event-title">
            <div class="psb-events-shell">
                <nav class="psb-events-breadcrumb" aria-label="Breadcrumb">
                    <a href="{{ route('front.home') }}">Home</a>
                    <span aria-hidden="true"></span>
                    <a href="{{ route('event.view') }}">Events</a>
                    <span aria-hidden="true"></span>
                    <span aria-current="page">{{ \Illuminate\Support\Str::limit($event->title, 42) }}</span>
                </nav>

                <div class="psb-event-detail-heading">
                    <p class="psb-events-eyebrow"><span aria-hidden="true"></span>{{ $event->type ?: $pageContent['detail']['default_type'] }}</p>
                    <h1 id="psb-event-title">{{ $event->title }}<span>.</span></h1>
                    <div class="psb-event-detail-meta">
                        @if ($eventStart)
                            <span><i class="bi bi-calendar-event" aria-hidden="true"></i>{{ $eventStart->format('d M Y') }}</span>
                            <span><i class="bi bi-clock" aria-hidden="true"></i>{{ $eventStart->format('g:i A') }}</span>
                        @elseif ($eventDate)
                            <span><i class="bi bi-calendar-event" aria-hidden="true"></i>{{ $pageContent['detail']['published_prefix'] }} {{ $eventDate->format('d M Y') }}</span>
                        @endif
                        <a href="{{ route('event.view') }}">{{ $pageContent['detail']['all_events_label'] }} <i class="bi bi-arrow-up-right" aria-hidden="true"></i></a>
                    </div>
                </div>
            </div>
        </section>

        <section class="psb-event-detail-content">
            <div class="psb-events-shell">
                <div class="psb-event-detail-grid">
                    <article class="psb-event-story">
                        @if ($event->image)
                            <figure class="psb-event-detail-image">
                                <img src="{{ asset('Backend/images/eventimage/' . $event->image) }}"
                                    alt="{{ $event->title }}" fetchpriority="high">
                            </figure>
                        @else
                            <div class="psb-event-detail-placeholder" aria-hidden="true">PSB</div>
                        @endif

                        <div class="psb-event-story-copy">
                            @if ($event->description)
                                {!! $event->description !!}
                            @else
                                <p>{{ $pageContent['detail']['description_fallback'] }}</p>
                            @endif
                        </div>

                        <a class="psb-event-back-link" href="{{ route('event.view') }}">
                            <i class="bi bi-arrow-left" aria-hidden="true"></i> {{ $pageContent['detail']['back_label'] }}
                        </a>
                    </article>

                    <aside class="psb-event-detail-aside">
                        <p class="psb-events-eyebrow"><span aria-hidden="true"></span>{{ $pageContent['detail']['stay_connected_eyebrow'] }}</p>
                        <h2>{{ $pageContent['detail']['stay_connected_heading'] }}</h2>
                        <p>{{ $pageContent['detail']['stay_connected_intro'] }}</p>
                        <a class="psb-events-primary-link" href="{{ route('member.register') }}">
                            {{ $pageContent['detail']['join_label'] }} <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
                        </a>
                    </aside>
                </div>
            </div>
        </section>
    </main>
@endsection
