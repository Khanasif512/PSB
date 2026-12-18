@extends('frontend.layouts.main')

@section('title', 'Videos | Professionals Society of Bangladesh')

@section('content')
    @php
        $videoCount = $videos->count();
        $newestVideo = $videos->first();
        $heroStills = $videos
            ->flatMap(fn ($video) => [$video->thumbnail_url, $video->secondary_thumbnail_url])
            ->filter()
            ->take(8);
        $wallStills = collect();
        if ($heroStills->isNotEmpty()) {
            while ($wallStills->count() < 10) {
                $wallStills = $wallStills->concat($heroStills);
            }
            $wallStills = $wallStills->take(10);
        }
        $fallbackWallFrames = [
            'Community stories',
            'Ideas in motion',
            'People and purpose',
            'Professionals',
            'Together we grow',
            'PSB network',
            'Bangladesh',
            'On film',
        ];
        $wallSpeeds = [70, 88, 106, 124];
    @endphp

    <main class="psb-videos-page" data-psb-film-carousel>
        <section class="psb-videos-hero" aria-labelledby="psb-videos-title">
            <div class="psb-videos-film-wall" aria-hidden="true">
                <div class="psb-videos-film-wall-plane">
                    @foreach ($wallSpeeds as $speed)
                        <div class="psb-videos-film-wall-row" data-psb-film-wall-row style="--wall-speed: {{ $speed }}s">
                            @for ($copy = 0; $copy < 2; $copy++)
                                <div class="psb-videos-film-wall-track">
                                    @if ($wallStills->isNotEmpty())
                                        @foreach ($wallStills as $still)
                                            <span class="psb-videos-film-wall-tile">
                                                <img src="{{ $still }}" alt=""
                                                    @if ($loop->parent->first && $copy === 0 && $loop->iteration <= 4) fetchpriority="high" @endif>
                                            </span>
                                        @endforeach
                                    @else
                                        @foreach ($fallbackWallFrames as $frame)
                                            <span class="psb-videos-film-wall-tile psb-videos-film-wall-tile-fallback">
                                                <span class="psb-videos-wall-mark">PSB</span>
                                                <span class="psb-videos-wall-label">{{ $frame }}</span>
                                                <span class="psb-videos-wall-index">0{{ $loop->iteration }}</span>
                                            </span>
                                        @endforeach
                                    @endif
                                </div>
                            @endfor
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="psb-videos-hero-shade" aria-hidden="true"></div>

            <div class="psb-videos-shell psb-videos-hero-inner">
                <nav class="psb-videos-breadcrumb" aria-label="Breadcrumb">
                    <a href="{{ route('front.home') }}">Home</a>
                    <span aria-hidden="true"></span>
                    <span aria-current="page">Videos</span>
                </nav>

                <h1 id="psb-videos-title">VIDEOS<span>.</span></h1>
                <div class="psb-videos-hero-support">
                    <p class="psb-videos-intro">
                        PSB gatherings on film: people, ideas and moments from across Bangladesh’s professional
                        community, captured a few minutes at a time.
                    </p>
                    <div class="psb-videos-hero-actions">
                        <p class="psb-videos-film-count">
                            <span>{{ number_format($videoCount) }} {{ \Illuminate\Support\Str::plural('film', $videoCount) }} · PSB videos</span>
                        </p>
                        @if ($newestVideo)
                            <a class="psb-videos-play-newest"
                                href="{{ $newestVideo->video_url }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                data-psb-video-play
                                data-embed-url="{{ $newestVideo->embed_url }}"
                                data-video-kind="{{ $newestVideo->isDirectVideo() ? 'file' : 'embed' }}"
                                data-video-title="{{ $newestVideo->title }}">
                                <span>Play the newest</span>
                                <i class="bi bi-play-fill" aria-hidden="true"></i>
                            </a>
                        @else
                            <a class="psb-videos-play-newest" href="#psb-videos-archive">
                                <span>Explore the library</span>
                                <i class="bi bi-arrow-down" aria-hidden="true"></i>
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </section>

        <section class="psb-videos-archive" id="psb-videos-archive" aria-labelledby="psb-videos-archive-title">
            <div class="psb-videos-shell">
                <header class="psb-videos-archive-heading">
                    <div>
                        <p class="psb-videos-eyebrow psb-videos-eyebrow-dark"><span aria-hidden="true"></span>All films</p>
                        <h2 id="psb-videos-archive-title">Every gathering, on film</h2>
                    </div>
                    <div class="psb-videos-archive-aside">
                        <p>Highlights, ideas and moments from across the PSB community. Newest first.</p>
                        @if ($videoCount > 0)
                            <details class="psb-videos-search-details">
                                <summary>
                                    <i class="bi bi-search" aria-hidden="true"></i>
                                    <span>Search films</span>
                                </summary>
                                <label class="psb-videos-search" for="psb-videos-search">
                                    <span class="visually-hidden">Search videos</span>
                                    <input id="psb-videos-search" type="search" placeholder="Search the films" autocomplete="off">
                                </label>
                            </details>
                        @endif
                    </div>
                </header>

                @if ($videos->isNotEmpty())
                    <p class="visually-hidden psb-videos-result-count" aria-live="polite">
                        Showing <strong data-videos-visible-count>{{ number_format($videoCount) }}</strong>
                        <span data-videos-visible-label>{{ \Illuminate\Support\Str::plural('film', $videoCount) }}</span>
                    </p>

                    <div class="psb-videos-grid" data-videos-grid>
                        @foreach ($videos as $video)
                            @php
                                $poster = $video->thumbnail_url ?: $video->secondary_thumbnail_url;
                                $cardDescription = trim(preg_replace('/\s+/u', ' ', strip_tags((string) $video->description)) ?? '');
                                $descriptionLength = mb_strlen($cardDescription);
                                if ($descriptionLength > 0 && $descriptionLength % 2 === 0) {
                                    $descriptionHalfLength = intdiv($descriptionLength, 2);
                                    if (mb_substr($cardDescription, 0, $descriptionHalfLength) === mb_substr($cardDescription, $descriptionHalfLength)) {
                                        $cardDescription = mb_substr($cardDescription, 0, $descriptionHalfLength);
                                    }
                                }
                                if (
                                    strcasecmp($cardDescription, (string) $video->title) === 0
                                    || strcasecmp($cardDescription, (string) $video->presenter) === 0
                                    || \Illuminate\Support\Str::contains(\Illuminate\Support\Str::lower($cardDescription), 'hren')
                                ) {
                                    $cardDescription = '';
                                }
                                if ($cardDescription === '' && $video->related_event_label) {
                                    $cardDescription = $video->related_event_label;
                                }
                                $searchText = \Illuminate\Support\Str::lower(implode(' ', array_filter([
                                    $video->title,
                                    $video->presenter,
                                    $cardDescription,
                                    $video->venue,
                                ])));
                            @endphp
                            <article class="psb-videos-card" data-video-card data-search="{{ $searchText }}">
                                <a class="psb-videos-card-poster"
                                    href="{{ $video->video_url }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    data-psb-video-play
                                    data-embed-url="{{ $video->embed_url }}"
                                    data-video-kind="{{ $video->isDirectVideo() ? 'file' : 'embed' }}"
                                    data-video-title="{{ $video->title }}"
                                    aria-label="Watch {{ $video->title }}">
                                    @if ($poster)
                                        <img src="{{ $poster }}" alt="" loading="lazy" decoding="async">
                                    @else
                                        <span class="psb-videos-poster-fallback" aria-hidden="true">
                                            <span>PSB</span><i class="bi bi-play-fill"></i>
                                        </span>
                                    @endif
                                    <span class="psb-videos-card-play" aria-hidden="true"><i class="bi bi-play-fill"></i></span>
                                    @if ($video->duration)
                                        <span class="psb-videos-duration">{{ $video->duration }}</span>
                                    @endif
                                </a>
                                <div class="psb-videos-card-copy">
                                    <div class="psb-videos-card-meta">
                                        @if ($video->event_date)
                                            <time datetime="{{ $video->event_date->format('Y-m-d') }}">
                                                {{ $video->event_date->format('d F Y') }}
                                            </time>
                                        @elseif ($video->published_date)
                                            <time datetime="{{ $video->published_date->format('Y-m-d') }}">
                                                {{ $video->published_date->format('d F Y') }}
                                            </time>
                                        @else
                                            <span>PSB film</span>
                                        @endif
                                        @if ($video->venue)
                                            <span class="psb-videos-meta-divider" aria-hidden="true"></span>
                                            <span>{{ $video->venue }}</span>
                                        @endif
                                    </div>
                                    <h3>{{ $video->title }}</h3>
                                    @if ($cardDescription !== '')
                                        <p>{{ $cardDescription }}</p>
                                    @endif
                                    <div class="psb-videos-card-footer">
                                        <a href="{{ $video->video_url }}" target="_blank" rel="noopener noreferrer"
                                            aria-label="Open {{ $video->title }} video">
                                            <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
                                        </a>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>

                    <p class="psb-videos-no-results" data-videos-no-results role="status" hidden>
                        No films match your search. Try another keyword.
                    </p>
                @else
                    <div class="psb-videos-empty">
                        <span class="psb-videos-empty-icon" aria-hidden="true"><i class="bi bi-film"></i></span>
                        <p class="psb-videos-eyebrow psb-videos-eyebrow-dark"><span aria-hidden="true"></span>The story continues</p>
                        <h3>Our next film is<br><span>in the making.</span></h3>
                        <p>There are no films in the library just yet. Check back for PSB gatherings, ideas and moments from our community.</p>
                        <a href="{{ route('event.view') }}">Explore PSB events <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
                    </div>
                @endif
            </div>
        </section>

        <section class="psb-videos-community" aria-labelledby="psb-videos-community-title">
            <div class="psb-videos-shell psb-videos-community-inner">
                <div>
                    <p class="psb-videos-eyebrow"><span aria-hidden="true"></span>Be part of the story</p>
                    <h2 id="psb-videos-community-title">Good ideas travel<br><span>further together.</span></h2>
                    <p>Meet the professionals behind the conversations and join the PSB community.</p>
                </div>
                <div class="psb-videos-community-actions">
                    <a class="psb-videos-community-primary" href="{{ route('member.register') }}">
                        Join the network <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
                    </a>
                    <a class="psb-videos-community-secondary" href="{{ route('event.view') }}">
                        Explore events <i class="bi bi-arrow-right" aria-hidden="true"></i>
                    </a>
                </div>
            </div>
        </section>

        <dialog class="psb-videos-dialog" data-psb-video-dialog aria-label="PSB video player">
            <button class="psb-videos-dialog-close" type="button" data-psb-video-close aria-label="Close video">
                <i class="bi bi-x-lg" aria-hidden="true"></i>
            </button>
            <div class="psb-videos-player" data-psb-video-player></div>
        </dialog>
    </main>
@endsection

@push('js')
    <script src="{{ asset('Frontend/assets/js/videos.js') }}" defer></script>
@endpush
