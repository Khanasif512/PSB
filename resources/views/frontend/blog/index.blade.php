@extends('frontend.layouts.main')

@section('title', 'Blog | Professionals Society of Bangladesh')

@section('content')
    <main class="psb-blog-page" data-psb-blog>
        <section class="psb-blog-hero" aria-labelledby="psb-blog-title">
            <div class="psb-blog-shell psb-blog-hero-inner">
                <div class="psb-blog-hero-copy">
                    <nav class="psb-blog-breadcrumb" aria-label="Breadcrumb">
                        <a href="{{ route('front.home') }}">Home</a>
                        <span aria-hidden="true"></span>
                        <span aria-current="page">Blog</span>
                    </nav>

                    <h1 id="psb-blog-title">BLOG<span>.</span></h1>
                    <p>Stories from PSB gatherings: ideas shared, lessons learned, and the people shaping our professional community.</p>
                </div>

                <div class="psb-blog-mark" aria-hidden="true">
                    <span class="psb-blog-mark-shape psb-blog-mark-shape-top"></span>
                    <span class="psb-blog-mark-shape psb-blog-mark-shape-right"></span>
                    <span class="psb-blog-mark-shape psb-blog-mark-shape-bottom"></span>
                    <span class="psb-blog-mark-shape psb-blog-mark-shape-left"></span>
                    <span class="psb-blog-mark-center">
                        @if ($settings?->logo)
                            <img src="{{ asset('Backend/settingsimage/' . $settings->logo) }}" alt="">
                        @else
                            <span>PSB</span>
                        @endif
                    </span>
                </div>
            </div>
        </section>

        <section class="psb-blog-featured" aria-labelledby="psb-blog-featured-title">
            <div class="psb-blog-shell">
                @if ($featuredStory)
                    @php
                        $featuredEvent = $featuredStory['event'];
                        $featuredUrl = route('event.details', $featuredEvent->slug ?: $featuredEvent->id);
                    @endphp
                    <article class="psb-blog-feature">
                        <a class="psb-blog-feature-media" href="{{ $featuredUrl }}" aria-label="Read {{ $featuredStory['title'] }}">
                            @if ($featuredStory['image'])
                                <img src="{{ $featuredStory['image'] }}" alt="" fetchpriority="high">
                            @else
                                <span class="psb-blog-media-fallback" aria-hidden="true">PSB</span>
                            @endif
                            <span class="psb-blog-feature-index" aria-hidden="true">01</span>
                        </a>
                        <div class="psb-blog-feature-copy">
                            <p class="psb-blog-feature-label"><span>Latest</span><i aria-hidden="true"></i>{{ $featuredStory['category'] }}</p>
                            <h2 id="psb-blog-featured-title"><a href="{{ $featuredUrl }}">{{ $featuredStory['title'] }}</a></h2>
                            <p class="psb-blog-feature-excerpt">{{ $featuredStory['excerpt'] }}</p>
                            <p class="psb-blog-feature-meta">
                                @if ($featuredStory['date'])
                                    <time datetime="{{ $featuredStory['date']->format('Y-m-d') }}">{{ $featuredStory['date']->format('d F Y') }}</time>
                                @else
                                    <span>PSB community story</span>
                                @endif
                                <span aria-hidden="true">·</span>
                                <span>{{ $featuredStory['reading_minutes'] }} min read</span>
                            </p>
                            <a class="psb-blog-read-link" href="{{ $featuredUrl }}">
                                Read the story <span aria-hidden="true"><i class="bi bi-arrow-up-right"></i></span>
                            </a>
                        </div>
                    </article>
                @else
                    <div class="psb-blog-feature-empty">
                        <p class="psb-blog-feature-label"><span>Latest</span><i aria-hidden="true"></i>PSB community</p>
                        <h2 id="psb-blog-featured-title">Our stories are taking shape.</h2>
                        <p>Reflections from PSB gatherings will be shared here. Explore upcoming events in the meantime.</p>
                        <a class="psb-blog-read-link" href="{{ route('event.view') }}">
                            Explore events <span aria-hidden="true"><i class="bi bi-arrow-up-right"></i></span>
                        </a>
                    </div>
                @endif
            </div>
        </section>

        <section class="psb-blog-archive" aria-labelledby="psb-blog-archive-title">
            <div class="psb-blog-shell">
                <header class="psb-blog-archive-heading">
                    <div>
                        <p class="psb-blog-eyebrow"><span aria-hidden="true"></span>All stories</p>
                        <h2 id="psb-blog-archive-title">Notes from <span>the community.</span></h2>
                    </div>
                    <p>Perspectives and moments from the people, conversations, and gatherings that move our community forward.</p>
                </header>

                @if ($archiveStories->isNotEmpty())
                    <div class="psb-blog-filters" role="group" aria-label="Filter stories by topic" data-blog-filters>
                        <button type="button" class="is-active" data-blog-filter="all" aria-pressed="true">All</button>
                        @foreach ($topics as $topic)
                            <button type="button" data-blog-filter="{{ \Illuminate\Support\Str::slug($topic) }}" aria-pressed="false">{{ $topic }}</button>
                        @endforeach
                    </div>

                    <div class="psb-blog-grid" data-blog-grid>
                        @foreach ($archiveStories as $index => $story)
                            @php
                                $event = $story['event'];
                                $storyUrl = route('event.details', $event->slug ?: $event->id);
                            @endphp
                            <article class="psb-blog-card" data-blog-card data-blog-category="{{ $story['category_key'] }}">
                                <a class="psb-blog-card-media" href="{{ $storyUrl }}" aria-label="Read {{ $story['title'] }}">
                                    @if ($story['image'])
                                        <img src="{{ $story['image'] }}" alt="" loading="lazy" decoding="async">
                                    @else
                                        <span class="psb-blog-media-fallback" aria-hidden="true">PSB</span>
                                    @endif
                                    <span class="psb-blog-card-number" aria-hidden="true">{{ str_pad((string) ($index + 2), 2, '0', STR_PAD_LEFT) }}</span>
                                </a>
                                <div class="psb-blog-card-meta">
                                    <span>{{ $story['category'] }}</span>
                                    @if ($story['date'])
                                        <time datetime="{{ $story['date']->format('Y-m-d') }}">{{ $story['date']->format('d M Y') }}</time>
                                    @else
                                        <span>PSB story</span>
                                    @endif
                                    <span>{{ $story['reading_minutes'] }} min</span>
                                </div>
                                <h3><a href="{{ $storyUrl }}">{{ $story['title'] }}</a></h3>
                                <p class="psb-blog-card-excerpt">{{ $story['excerpt'] }}</p>
                                <a class="psb-blog-card-link" href="{{ $storyUrl }}" aria-label="Read {{ $story['title'] }}">
                                    <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
                                </a>
                            </article>
                        @endforeach
                    </div>
                    <p class="psb-blog-no-results" data-blog-empty role="status" hidden>No stories in this topic yet.</p>
                @else
                    <div class="psb-blog-archive-empty">
                        <span aria-hidden="true"><i class="bi bi-journal-text"></i></span>
                        <p>More perspectives are on the way.</p>
                        <a href="{{ route('event.view') }}">Browse PSB events <i class="bi bi-arrow-up-right" aria-hidden="true"></i></a>
                    </div>
                @endif
            </div>
        </section>

        <section class="psb-blog-community" aria-labelledby="psb-blog-community-title">
            <div class="psb-blog-shell psb-blog-community-inner">
                <div>
                    <p class="psb-blog-eyebrow"><span aria-hidden="true"></span>Keep the exchange going</p>
                    <h2 id="psb-blog-community-title">Good ideas grow<br><span>when we share them.</span></h2>
                    <p>Meet the professionals behind the conversations and be part of the next PSB gathering.</p>
                </div>
                <div class="psb-blog-community-actions">
                    <a href="{{ route('member.register') }}">Join the network <i class="bi bi-arrow-up-right" aria-hidden="true"></i></a>
                    <a href="{{ route('contact.page') }}">Share a story <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
                </div>
            </div>
        </section>
    </main>
@endsection

@push('js')
    <script src="{{ asset('Frontend/assets/js/blog.js') }}?v={{ filemtime(public_path('Frontend/assets/js/blog.js')) }}" defer></script>
@endpush
