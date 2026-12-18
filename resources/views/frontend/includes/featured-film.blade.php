@php
    $filmVideos = $featuredVideos ?? collect();
@endphp

<article class="psb-home-featured-film" role="region" aria-roledescription="carousel"
    aria-labelledby="psb-featured-film-heading" data-psb-film-carousel>
    <h2 id="psb-featured-film-heading" class="visually-hidden">Featured PSB videos</h2>
    <div class="psb-film-lights" data-psb-film-lights aria-hidden="true"></div>
    <div class="psb-film-shell">
        <div class="psb-film-meta">
            <p class="psb-film-eyebrow"><span aria-hidden="true"></span>On film</p>
            <div class="psb-film-meta-side">
                <div class="psb-film-date-stack">
                    @foreach ($filmVideos as $video)
                        <time datetime="{{ $video->published_date->format('Y-m-d') }}" data-psb-film-date
                            @if ($loop->first) data-shown @else aria-hidden="true" @endif>
                            {{ $video->published_date->format('d F Y') }}
                        </time>
                    @endforeach
                </div>
                @if ($filmVideos->count() > 1)
                    <div class="psb-film-carousel-controls" aria-label="Featured video controls">
                        <!-- <span class="psb-film-count">
                            <span data-psb-film-current aria-live="off">01</span>
                            <span aria-hidden="true">/</span>
                            <span>{{ sprintf('%02d', $filmVideos->count()) }}</span>
                        </span>
                        <button class="psb-film-control" type="button" data-psb-film-previous
                            aria-label="Show previous video">
                            <i class="bi bi-arrow-left" aria-hidden="true"></i>
                        </button>
                        <button class="psb-film-control" type="button" data-psb-film-next
                            aria-label="Show next video">
                            <i class="bi bi-arrow-right" aria-hidden="true"></i>
                        </button>
                        <button class="psb-film-control" type="button" data-psb-film-toggle
                            aria-label="Pause automatic video rotation">
                            <i class="bi bi-pause-fill" aria-hidden="true"></i>
                        </button> -->
                    </div>
                @endif
            </div>
        </div>

        <div class="psb-film-screen-wrap">
            <div class="psb-film-glow" data-psb-film-glow aria-hidden="true"></div>
            <div class="psb-film-screen" data-psb-film-screen>
                @if ($filmVideos->isNotEmpty())
                    @foreach ($filmVideos as $video)
                    @php
                        $filmThumbnails = array_values(array_filter([
                            $video->thumbnail_url,
                            $video->secondary_thumbnail_url,
                        ]));
                    @endphp
                    <div class="psb-film-video-slide" data-psb-film-video-slide
                        data-poster="{{ $filmThumbnails[0] ?? '' }}"
                        role="group" aria-roledescription="slide"
                        aria-label="{{ $loop->iteration }} of {{ $filmVideos->count() }}: {{ $video->title }}"
                        @if ($loop->first) data-shown @else inert aria-hidden="true" @endif>
                        @if ($filmThumbnails)
                            <div class="psb-film-stills" data-psb-film-stills aria-hidden="true">
                                @foreach ($filmThumbnails as $filmThumbnail)
                                    <div class="psb-film-still" data-psb-film-still
                                        @if ($loop->first) data-shown @endif>
                                        <img class="psb-film-poster" src="{{ $filmThumbnail }}" alt=""
                                            loading="{{ $loop->parent->first ? 'eager' : 'lazy' }}" decoding="async">
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="psb-film-poster-fallback" aria-hidden="true">
                                <span>PSB</span><i class="bi bi-play-fill"></i>
                            </div>
                        @endif
                        <span class="psb-film-shade" aria-hidden="true"></span>
                        <a class="psb-film-play" href="{{ $video->video_url }}" target="_blank" rel="noopener noreferrer"
                            data-psb-video-play data-embed-url="{{ $video->embed_url }}"
                            data-video-kind="{{ $video->isDirectVideo() ? 'file' : 'embed' }}"
                            data-video-title="{{ $video->title }}"
                            aria-label="Play video: {{ $video->title }}">
                            <span aria-hidden="true"><i class="bi bi-play-fill"></i></span>
                        </a>
                    </div>
                    @endforeach
                @else
                    <div class="psb-film-video-slide psb-film-video-slide--empty" data-psb-film-video-slide data-shown>
                        <div class="psb-film-poster-fallback psb-film-poster-fallback--empty" aria-hidden="true">
                            <span>PSB</span><i class="bi bi-play-fill"></i>
                        </div>
                        <span class="psb-film-shade" aria-hidden="true"></span>
                    </div>
                @endif
            </div>
        </div>

        <div class="psb-film-copy" data-psb-film-copy>
            @if ($filmVideos->isNotEmpty())
                @foreach ($filmVideos as $video)
                <div class="psb-film-copy-slide" data-psb-film-copy-slide
                    @if ($loop->first) data-shown @else inert aria-hidden="true" @endif>
                    <p class="psb-film-presenter">{{ $video->presenter }}</p>
                    <h3>{{ $video->title }}</h3>
                    @if ($video->description)
                        <p class="psb-film-description">{{ $video->description }}</p>
                    @endif
                    @if ($video->event_date || $video->venue || $video->duration)
                        <ul class="psb-film-details">
                            @if ($video->event_date)
                                <li><time datetime="{{ $video->event_date->format('Y-m-d') }}">{{ $video->event_date->format('d F Y') }}</time></li>
                            @endif
                            @if ($video->venue)
                                @if ($video->event_date)<li class="psb-film-detail-divider" aria-hidden="true"></li>@endif
                                <li>{{ $video->venue }}</li>
                            @endif
                            @if ($video->duration)
                                @if ($video->event_date || $video->venue)<li class="psb-film-detail-divider" aria-hidden="true"></li>@endif
                                <li>{{ $video->duration }}</li>
                            @endif
                        </ul>
                    @endif
                    <div class="psb-film-actions">
                        <a class="psb-film-link" href="{{ route('videos.view') }}">
                            <span>All videos</span><span class="psb-film-link-icon" aria-hidden="true"><i class="bi bi-arrow-right"></i></span>
                        </a>
                        <a class="psb-film-link"
                            href="{{ $video->related_event_url ?: route('event.view') }}"
                            @if ($video->related_event_url) target="_blank" rel="noopener noreferrer" @endif>
                            <span>{{ $video->related_event_label ?: 'The gathering' }}</span>
                            <span class="psb-film-link-icon" aria-hidden="true"><i class="bi bi-arrow-right"></i></span>
                        </a>
                    </div>
                </div>
                @endforeach
            @else
                <div class="psb-film-copy-slide psb-film-copy-slide--empty" data-psb-film-copy-slide data-shown>
                    <p class="psb-film-presenter">Professionals Society of Bangladesh presents</p>
                    <h3>Stories from our community</h3>
                    <p class="psb-film-description">
                        Our latest PSB film will be featured here. Visit the video library for community stories and event highlights.
                    </p>
                    <div class="psb-film-actions">
                        <a class="psb-film-link" href="{{ route('videos.view') }}">
                            <span>All videos</span><span class="psb-film-link-icon" aria-hidden="true"><i class="bi bi-arrow-right"></i></span>
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </div>
    <dialog class="psb-film-dialog" data-psb-video-dialog aria-label="Video player">
        <button class="psb-film-dialog-close" type="button" data-psb-video-close aria-label="Close video">
            <i class="bi bi-x-lg" aria-hidden="true"></i>
        </button>
        <div class="psb-film-player" data-psb-video-player></div>
    </dialog>
</article>
