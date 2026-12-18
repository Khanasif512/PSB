@extends('frontend.layouts.main')
@section('content')
    <main class="main psb-homepage">
        @if ($heroSection->is_visible)
        <section class="psb-hero {{ $heroSection->show_visual ? '' : 'psb-hero--single' }}"
            aria-labelledby="psb-hero-title">
            @if ($baners->isNotEmpty())
                <div class="psb-hero-background @if ($baners->count() > 1) is-slideshow @endif"
                    style="--slide-duration: {{ $baners->count() * $heroSection->slide_interval }}s;" aria-hidden="true">
                    @foreach ($baners as $key => $baner)
                        <img class="psb-hero-slide" src="{{ asset('Backend/homeimage/' . $baner->image) }}"
                            alt="" fetchpriority="{{ $key === 0 ? 'high' : 'auto' }}"
                            style="--slide-delay: {{ $key * $heroSection->slide_interval }}s; object-position: {{ $baner->hero_position }};">
                    @endforeach
                </div>
            @endif

            <div class="psb-hero-copy">
                @if ($heroSection->show_eyebrow)
                    <p class="psb-hero-eyebrow"><span aria-hidden="true"></span>{{ $heroSection->eyebrow }}</p>
                @endif
                <div class="psb-hero-title-wrap" data-psb-hero-scroll-fill>
                    <h1 id="psb-hero-title" aria-label="{{ trim($heroSection->heading_line_1 . ' ' . $heroSection->heading_line_2) }}">
                        <span class="psb-hero-title-line"><span class="psb-hero-title-line-content">{{ $heroSection->heading_line_1 }}</span></span>
                        <span class="psb-hero-title-line"><span class="psb-hero-title-line-content">{{ $heroSection->heading_line_2 }}</span></span>
                    </h1>
                    <span class="psb-hero-title-fill" data-psb-hero-fill aria-hidden="true">
                        <span class="psb-hero-title-line"><span class="psb-hero-title-line-content">{{ $heroSection->heading_line_1 }}</span></span>
                        <span class="psb-hero-title-line"><span class="psb-hero-title-line-content">{{ $heroSection->heading_line_2 }}</span></span>
                    </span>
                </div>
                @if ($heroSection->show_description)
                    <div class="psb-hero-description">{{ $heroSection->description }}</div>
                @endif
                @if ($heroSection->show_primary_action || $heroSection->show_secondary_action)
                    <div class="psb-hero-actions">
                        @if ($heroSection->show_primary_action)
                            @guest('member')
                                <a class="psb-hero-button psb-hero-button-primary psb-cta-roll" href="{{ route($heroSection->primary_route) }}">
                                    <span class="psb-cta-roll-label">
                                        <span>{{ $heroSection->primary_button_label }}</span>
                                        <span aria-hidden="true">{{ $heroSection->primary_button_label }}</span>
                                    </span>
                                    <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
                                </a>
                            @else
                                <a class="psb-hero-button psb-hero-button-primary psb-cta-roll" href="{{ route($heroSection->member_route) }}">
                                    <span class="psb-cta-roll-label">
                                        <span>{{ $heroSection->member_button_label }}</span>
                                        <span aria-hidden="true">{{ $heroSection->member_button_label }}</span>
                                    </span>
                                    <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
                                </a>
                            @endguest
                        @endif
                        @if ($heroSection->show_secondary_action)
                            <a class="psb-hero-button psb-hero-button-secondary psb-cta-roll" href="{{ route($heroSection->secondary_route) }}">
                                <span class="psb-cta-roll-label">
                                    <span>{{ $heroSection->secondary_button_label }}</span>
                                    <span aria-hidden="true">{{ $heroSection->secondary_button_label }}</span>
                                </span>
                            </a>
                        @endif
                    </div>
                @endif
            </div>

            @if ($heroSection->show_visual)
                <div class="psb-hero-visual" role="img" aria-label="{{ $heroSection->visual_label }}">
                    <span class="psb-hero-shape psb-hero-shape-top" aria-hidden="true"></span>
                    <span class="psb-hero-shape psb-hero-shape-left" aria-hidden="true"></span>
                    <span class="psb-hero-shape psb-hero-shape-right" aria-hidden="true"></span>
                    <span class="psb-hero-shape psb-hero-shape-bottom" aria-hidden="true"></span>
                    <div class="psb-hero-logo">
                        @if ($heroSection->show_site_logo && $heroSection->visual_logo_path)
                            <img src="{{ asset('Backend/homeimage/' . $heroSection->visual_logo_path) }}"
                                alt="" loading="eager">
                        @elseif ($heroSection->show_site_logo && $settings?->logo)
                            <img src="{{ asset('Backend/settingsimage/' . $settings->logo) }}"
                                alt="" loading="eager">
                        @else
                            <span>{{ $heroSection->visual_label }}</span>
                        @endif
                    </div>
                </div>
            @endif
        </section>
        @endif

        <section class="psb-what-we-do" id="what-we-do" data-psb-what-we-do-story
            aria-labelledby="psb-what-we-do-title">
            <div class="psb-what-we-do-inner">
                <header class="psb-what-we-do-heading">
                    <div>
                        <p class="psb-what-we-do-eyebrow"><span aria-hidden="true"></span>What we do</p>
                        <h2 id="psb-what-we-do-title">Four ways we move<br><span>people forward.</span></h2>
                    </div>
                    <p class="psb-what-we-do-intro">
                        A community for HR professionals across Bangladesh to share knowledge, build relationships,
                        and strengthen the workplaces we all depend on.
                    </p>
                </header>

                <div class="psb-what-we-do-grid">
                    <article class="psb-what-we-do-card" data-psb-what-we-do-card>
                        <span class="psb-what-we-do-number">01 / 04</span>
                        <span class="psb-what-we-do-icon" aria-hidden="true"><i class="bi bi-arrow-left-right"></i></span>
                        <h3>Exchange</h3>
                        <p>Share practical ideas in talent management, employee engagement, and people practice.</p>
                        <a href="{{ route('course.view') }}" aria-label="Explore learning and training">
                            Explore learning <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
                        </a>
                    </article>
                    <article class="psb-what-we-do-card" data-psb-what-we-do-card>
                        <span class="psb-what-we-do-number">02 / 04</span>
                        <span class="psb-what-we-do-icon" aria-hidden="true"><i class="bi bi-people"></i></span>
                        <h3>Collaborate</h3>
                        <p>Work together on fresh approaches to the challenges facing Bangladesh’s workplaces.</p>
                        <a href="{{ route('event.view') }}" aria-label="Explore upcoming events">
                            Explore events <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
                        </a>
                    </article>
                    <article class="psb-what-we-do-card" data-psb-what-we-do-card>
                        <span class="psb-what-we-do-number">03 / 04</span>
                        <span class="psb-what-we-do-icon" aria-hidden="true"><i class="bi bi-globe2"></i></span>
                        <h3>Network</h3>
                        <p>Meet peers across industries, from emerging practitioners to experienced people leaders.</p>
                        <a href="{{ route('member.show') }}" aria-label="Meet the members">
                            Meet the members <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
                        </a>
                    </article>
                    <article class="psb-what-we-do-card" data-psb-what-we-do-card>
                        <span class="psb-what-we-do-number">04 / 04</span>
                        <span class="psb-what-we-do-icon" aria-hidden="true"><i class="bi bi-lightbulb"></i></span>
                        <h3>Inspire</h3>
                        <p>Learn from leaders, celebrate excellent people practice, and help the next generation grow.</p>
                        <a href="{{ route('gallery.galleryview') }}" aria-label="Explore community moments">
                            Explore moments <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
                        </a>
                    </article>
                </div>
            </div>
        </section>

        @if ($bangladeshFeature->is_visible)
            <section class="psb-home-bangladesh-feature" aria-labelledby="psb-home-bangladesh-title">
                <div class="psb-home-bangladesh-frame" data-psb-bangladesh-frame>
                    @if ($bangladeshFeature->image_path)
                        <img class="psb-home-bangladesh-image" data-psb-bangladesh-image
                            src="{{ asset('Frontend/assets/img/homepage/' . $bangladeshFeature->image_path) }}"
                            alt="{{ $bangladeshFeature->image_alt }}" style="object-position: {{ $bangladeshFeature->image_position }}"
                            loading="lazy" decoding="async">
                    @elseif ($galleries->isNotEmpty())
                        <img class="psb-home-bangladesh-image" data-psb-bangladesh-image
                            src="{{ asset('Backend/images/galleryimage/' . $galleries->first()->image) }}"
                            alt="{{ $bangladeshFeature->image_alt }}" style="object-position: {{ $bangladeshFeature->image_position }}"
                            loading="lazy" decoding="async">
                    @elseif ($baners->isNotEmpty())
                        <img class="psb-home-bangladesh-image" data-psb-bangladesh-image
                            src="{{ asset('Backend/homeimage/' . $baners->first()->image) }}"
                            alt="{{ $bangladeshFeature->image_alt }}" style="object-position: {{ $bangladeshFeature->image_position }}"
                            loading="lazy" decoding="async">
                    @else
                        <img class="psb-home-bangladesh-image" data-psb-bangladesh-image
                            src="{{ asset('Frontend/assets/img/about/bg_2.jpg') }}"
                            alt="{{ $bangladeshFeature->image_alt }}" style="object-position: {{ $bangladeshFeature->image_position }}"
                            loading="lazy" decoding="async">
                    @endif
                    <span class="psb-home-bangladesh-shade" aria-hidden="true"></span>
                    <div class="psb-home-bangladesh-copy">
                        <h2 id="psb-home-bangladesh-title">{{ $bangladeshFeature->heading_line_1 }}<br>{{ $bangladeshFeature->heading_line_2 }}</h2>
                    </div>
                </div>
            </section>
        @endif
        
        <section class="events psb-home-events psb-home-events-static" aria-labelledby="psb-home-events-title">
            <div class="psb-home-events-shell">
                <header class="psb-home-events-heading">
                    <div>
                        <p class="psb-events-eyebrow"><span aria-hidden="true"></span>News &amp; Events</p>
                        <h2 id="psb-home-events-title">Moments from our <span>community</span></h2>
                    </div>
                    <div class="psb-home-events-heading-side">
                        <p>Gatherings, announcements, and milestones from professionals across Bangladesh.</p>
                        <a class="psb-home-section-link" href="{{ route('event.view') }}">
                            All events <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
                        </a>
                    </div>
                </header>

                <div class="psb-home-event-grid{{ $events->count() === 1 ? ' psb-home-event-grid--single' : '' }}">
                    @forelse ($events->take(3) as $event)
                        <article class="psb-home-event-card">
                            <a href="{{ route('event.details', $event->slug ?: $event->id) }}" class="psb-home-event-link">
                                <span class="psb-home-event-media">
                                    @if ($event->image)
                                        <img src="{{ asset('Backend/images/eventimage/' . $event->image) }}"
                                            alt="" loading="lazy" decoding="async">
                                    @else
                                        <span class="psb-home-event-placeholder" aria-hidden="true">PSB</span>
                                    @endif
                                    <span class="psb-home-event-date">
                                        {{ \Carbon\Carbon::createFromFormat('Y-m-d', $event->published_date)->format('d M Y') }}
                                    </span>
                                    <span class="psb-home-event-arrow" aria-hidden="true">
                                        <i class="bi bi-arrow-up-right"></i>
                                    </span>
                                </span>
                                <span class="psb-home-event-copy">
                                    <span class="psb-home-event-category">Community gathering</span>
                                    <span class="psb-home-event-title">{{ $event->title }}</span>
                                    <span class="psb-home-event-description">
                                        {{ Str::words(html_entity_decode(strip_tags($event->description), ENT_QUOTES | ENT_HTML5, 'UTF-8'), 18, '...') }}
                                    </span>
                                </span>
                            </a>
                        </article>
                    @empty
                        <div class="psb-home-event-empty">
                            <span class="psb-events-eyebrow"><span aria-hidden="true"></span>Stay connected</span>
                            <h3>New events are on the way.</h3>
                            <p>Check back soon for updates from the PSB community.</p>
                        </div>
                    @endforelse
                    @if ($events->count() === 1)
                        <aside class="psb-home-event-invitation">
                            <span class="psb-events-eyebrow"><span aria-hidden="true"></span>Stay connected</span>
                            <span class="psb-home-event-invitation-mark" aria-hidden="true">
                                <i class="bi bi-calendar2-week"></i>
                            </span>
                            <h3>More moments<br>are on the way.</h3>
                            <p>Explore the calendar and join the next conversation with professionals across Bangladesh.</p>
                            <a class="psb-home-section-link" href="{{ route('event.view') }}">
                                Explore all events <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
                            </a>
                        </aside>
                    @endif
                </div>
            </div>
        </section>

        @include('frontend.includes.featured-film', ['featuredVideos' => $featuredVideos])

        @if ($notices->isNotEmpty())
            <section class="psb-home-notices" aria-labelledby="psb-notices-title">
                <div class="psb-notices-inner psb-notices-story-layout" data-psb-notice-story>
                    <aside class="psb-notices-story-aside" aria-hidden="true">
                        <div class="psb-notices-mark" data-psb-notices-mark>
                            <svg viewBox="0 0 1000 940" role="img"
                                aria-label="Professionals Society of Bangladesh mark">
                                <g data-psb-mark-quarter="top">
                                    <path class="psb-notices-mark-panel psb-notices-mark-panel--top"
                                        d="M214 205Q214 188 231 188H769Q786 188 786 205V232C786 295 742 340 679 340H574C538 340 513 364 500 410C487 364 462 340 426 340H321C258 340 214 295 214 232Z"></path>
                                    <path class="psb-notices-mark-head psb-notices-mark-head--top"
                                        d="M500 35L570 105L500 175L430 105Z"></path>
                                </g>
                                <g data-psb-mark-quarter="right">
                                    <g transform="rotate(90 500 470)">
                                        <path class="psb-notices-mark-panel psb-notices-mark-panel--right"
                                            d="M214 205Q214 188 231 188H769Q786 188 786 205V232C786 295 742 340 679 340H574C538 340 513 364 500 410C487 364 462 340 426 340H321C258 340 214 295 214 232Z"></path>
                                        <path class="psb-notices-mark-head psb-notices-mark-head--right"
                                            d="M500 35L570 105L500 175L430 105Z"></path>
                                    </g>
                                </g>
                                <g data-psb-mark-quarter="bottom">
                                    <g transform="rotate(180 500 470)">
                                        <path class="psb-notices-mark-panel psb-notices-mark-panel--bottom"
                                            d="M214 205Q214 188 231 188H769Q786 188 786 205V232C786 295 742 340 679 340H574C538 340 513 364 500 410C487 364 462 340 426 340H321C258 340 214 295 214 232Z"></path>
                                        <path class="psb-notices-mark-head psb-notices-mark-head--bottom"
                                            d="M500 35L570 105L500 175L430 105Z"></path>
                                    </g>
                                </g>
                                <g data-psb-mark-quarter="left">
                                    <g transform="rotate(270 500 470)">
                                        <path class="psb-notices-mark-panel psb-notices-mark-panel--left"
                                            d="M214 205Q214 188 231 188H769Q786 188 786 205V232C786 295 742 340 679 340H574C538 340 513 364 500 410C487 364 462 340 426 340H321C258 340 214 295 214 232Z"></path>
                                        <path class="psb-notices-mark-head psb-notices-mark-head--left"
                                            d="M500 35L570 105L500 175L430 105Z"></path>
                                    </g>
                                </g>
                                <g class="psb-notices-mark-wordmark" data-psb-mark-wordmark>
                                    <text x="500" y="482" text-anchor="middle">PSB</text>
                                    <text class="psb-notices-mark-subtitle" x="500" y="518" text-anchor="middle">
                                        PROFESSIONALS SOCIETY
                                    </text>
                                </g>
                            </svg>
                        </div>
                    </aside>

                    <div class="psb-notices-story-content">
                        <header class="psb-notices-story-heading">
                            <p class="psb-notices-story-kicker"><span aria-hidden="true"></span>Noticeboard</p>
                            <h2 id="psb-notices-title">Updates for <span>our community</span></h2>
                            <p class="psb-notices-story-intro">
                                Official announcements and opportunities for professionals across the PSB network.
                            </p>
                        </header>

                        <ol class="psb-notices-story-list">
                            @foreach ($notices as $index => $notice)
                                <li class="psb-notice-story-step" data-psb-notice-step>
                                    <article class="psb-notice-story-card">
                                        <div class="psb-notice-story-copy" data-psb-notice-copy>
                                            <div class="psb-notice-story-meta">
                                                <span class="psb-notice-story-position">
                                                    {{ sprintf('%02d', $index + 1) }} / {{ sprintf('%02d', $notices->count()) }}
                                                </span>
                                                <span class="psb-notice-story-label">{{ $index === 0 ? 'Latest notice' : 'PSB announcement' }}</span>
                                                <span class="psb-notice-story-meta-dot" aria-hidden="true"></span>
                                                <time datetime="{{ $notice->published_date }}">
                                                    {{ \Carbon\Carbon::createFromFormat('Y-m-d', $notice->published_date)->format('d M Y') }}
                                                </time>
                                            </div>
                                            <h3 id="psb-notice-title-{{ $notice->id }}">
                                                <a href="{{ route('notice.details', $notice->slug) }}">{{ $notice->title }}</a>
                                            </h3>
                                            <p>
                                                {{ Str::words(html_entity_decode(strip_tags($notice->description), ENT_QUOTES | ENT_HTML5, 'UTF-8'), 28, '...') }}
                                            </p>
                                            <a class="psb-notice-story-cta" href="{{ route('notice.details', $notice->slug) }}">
                                                Read announcement <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
                                            </a>
                                        </div>
                                        <a class="psb-notice-story-media" href="{{ route('notice.details', $notice->slug) }}"
                                            aria-label="Read notice: {{ $notice->title }}" data-psb-notice-media>
                                            @if ($notice->image)
                                                <img src="{{ asset('Backend/images/noticeimage/' . $notice->image) }}"
                                                    alt="" loading="lazy" decoding="async">
                                            @else
                                                <span class="psb-notice-story-fallback" aria-hidden="true">PSB</span>
                                            @endif
                                        </a>
                                    </article>
                                </li>
                            @endforeach
                        </ol>
                        <div class="psb-notices-story-footer">
                            <a class="psb-notices-story-all" href="{{ route('notice.view') }}">
                                Browse all notices <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </section>
        @endif
        @if ($memberSection->is_visible)
            <section id="features" class="psb-home-events psb-home-members psb-home-collection"
                aria-labelledby="psb-home-members-title">
                <div class="psb-events-stage">
                    <div class="psb-events-pin">
                        <div class="psb-events-intro">
                            <p class="psb-events-eyebrow">
                                <span aria-hidden="true"></span>{{ $memberSection->eyebrow }}
                            </p>
                            <h2 id="psb-home-members-title">
                                {{ $memberSection->heading }} <span>{{ $memberSection->highlight }}</span>
                            </h2>
                            <p class="psb-events-description">{{ $memberSection->description }}</p>
                            <div class="psb-events-actions">
                                <a class="psb-events-all-link" href="{{ route('member.show') }}">
                                    {{ $memberSection->button_label }} <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
                                </a>
                                <span class="psb-events-counter">
                                    <span>{{ sprintf('%02d', $members->count()) }}</span>
                                    <span>members</span>
                                </span>
                            </div>
                        </div>

                        <div class="psb-events-window" aria-label="PSB members">
                            <div class="psb-events-track">
                                @forelse ($members as $member)
                                    <article class="psb-event-card psb-member-card" data-psb-card-reveal>
                                        <span class="psb-event-index" aria-hidden="true">
                                            {{ sprintf('%02d', $loop->iteration) }}
                                        </span>
                                        <a class="psb-event-card-link" href="{{ route('member.details', $member->id) }}">
                                            <span class="psb-member-image-placeholder" aria-hidden="true"><span></span></span>
                                            <img class="psb-event-image"
                                                src="{{ asset($member->image ? 'Frontend/assets/img/memberimage/' . $member->image : 'defaultimage/default1.jpeg') }}"
                                                alt="" loading="lazy" decoding="async">
                                            <span class="psb-event-shade" aria-hidden="true"></span>
                                            <span class="psb-event-copy">
                                                <span class="psb-member-role">
                                                    {{ $member->position ?: 'PSB Member' }}
                                                </span>
                                                <span class="psb-event-title">
                                                    {{ $member->name }}
                                                </span>
                                                <span class="psb-event-description">
                                                    {{ $member->organization ?: 'Professionals Society of Bangladesh' }}
                                                </span>
                                            </span>
                                        </a>
                                    </article>
                                @empty
                                    <article class="psb-events-empty" data-psb-card-reveal>
                                        <span class="psb-events-eyebrow"><span aria-hidden="true"></span>Our network</span>
                                        <h3>Our member stories are on the way.</h3>
                                        <p>Check back soon to meet professionals from across Bangladesh.</p>
                                    </article>
                                @endforelse

                                @if ($members->isNotEmpty())
                                    <article class="psb-events-end-card" data-psb-card-reveal>
                                        <span class="psb-events-eyebrow"><span aria-hidden="true"></span>Join the network</span>
                                        <h3>More voices make us stronger.</h3>
                                        <p>Connect with professionals and share what you know with the PSB community.</p>
                                        <a class="psb-events-all-link" href="{{ route('member.register') }}">
                                            Become a member <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
                                        </a>
                                    </article>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        @endif

        @php
            $galleryCards = $galleries->values();
            $galleryCollections = $galleries->groupBy(function ($gallery) {
                $title = trim((string) $gallery->title);
                return $title !== '' ? $title : 'psb-community-moments';
            });
        @endphp
        <section id="portfolio" class="psb-home-events psb-home-gallery psb-home-gallery-story"
            aria-labelledby="psb-home-gallery-title">
            <div class="psb-events-stage" data-psb-gallery-stage>
                <div class="psb-events-pin">
                    <header class="psb-events-intro">
                        <p class="psb-events-eyebrow"><span aria-hidden="true"></span>Past gatherings</p>
                        <h2 id="psb-home-gallery-title">Moments from the <span>community</span></h2>
                        <p class="psb-events-description">
                            Conferences, celebrations and shared ideas — each gathering brings the PSB community together.
                        </p>
                        <div class="psb-events-actions">
                            @if ($galleryCards->isNotEmpty())
                                <p class="psb-events-counter" aria-live="polite">
                                    <span data-psb-gallery-current>01</span>
                                    <span aria-hidden="true">/{{ str_pad((string) $galleryCards->count(), 2, '0', STR_PAD_LEFT) }}</span>
                                </p>
                            @endif
                        </div>
                    </header>

                    <div class="psb-events-window" data-psb-gallery-window
                        role="region" aria-label="Past gatherings gallery" tabindex="0">
                        <div class="psb-events-track" data-psb-gallery-track>
                            @forelse ($galleryCards as $gallery)
                                @php
                                    $rawTitle = trim((string) $gallery->title);
                                    $galleryKey = $rawTitle !== '' ? $rawTitle : 'psb-community-moments';
                                    $imageTitle = $rawTitle !== '' ? $rawTitle : 'PSB community moment';
                                    $imageDescription = trim(strip_tags((string) $gallery->description));
                                    if ($imageDescription === '' || strcasecmp($imageDescription, $imageTitle) === 0) {
                                        $imageDescription = 'Photos from the ' . $imageTitle . '.';
                                    }
                                    $imageUrl = asset('Backend/images/galleryimage/' . $gallery->image);
                                    $lightboxGroup = 'psb-home-gathering-' . md5($galleryKey);
                                @endphp
                                <article class="psb-event-card" data-psb-gallery-card>
                                    <a class="psb-event-card-link glightbox"
                                        href="{{ $imageUrl }}"
                                        data-gallery="{{ $lightboxGroup }}"
                                        data-title="{{ $imageTitle }}"
                                        data-description="{{ $imageDescription }}"
                                        aria-label="View photo {{ $loop->iteration }} of {{ $galleryCards->count() }}: {{ $imageTitle }}. {{ $imageDescription }}">
                                        <span class="psb-event-image-mask">
                                            <span class="psb-event-image-inner">
                                                <img class="psb-event-image" src="{{ $imageUrl }}"
                                                    alt="{{ $imageTitle }} - photo {{ $loop->iteration }}"
                                                    loading="eager" decoding="async">
                                            </span>
                                        </span>
                                        <span class="psb-event-shade" aria-hidden="true"></span>
                                        <span class="psb-event-copy">
                                            <span class="psb-gallery-label">PSB community</span>
                                            <span class="psb-event-title">{{ $imageTitle }}</span>
                                            <span class="psb-event-description">{{ $imageDescription }}</span>
                                        </span>
                                    </a>
                                    <span class="psb-event-index" aria-hidden="true">
                                        {{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}
                                    </span>
                                </article>
                            @empty
                                <article class="psb-events-empty">
                                    <span class="psb-events-eyebrow"><span aria-hidden="true"></span>Stay connected</span>
                                    <h3>More moments are on the way.</h3>
                                    <p>Visit again soon to see stories from across the PSB community.</p>
                                    <a class="psb-events-all-link" href="{{ route('gallery.galleryview') }}">
                                        Browse all photos <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
                                    </a>
                                </article>
                            @endforelse

                            @if ($galleryCards->isNotEmpty())
                                <article class="psb-events-end-card" data-psb-gallery-end-card>
                                    <span class="psb-events-eyebrow"><span aria-hidden="true"></span>More from PSB</span>
                                    <h3>More gatherings are on the way.</h3>
                                    <p>Explore more moments from the people and ideas shaping our community.</p>
                                    <a class="psb-events-all-link" href="{{ route('gallery.galleryview') }}">
                                        Explore all photos <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
                                    </a>
                                </article>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </section>

        @if ($audienceSection->is_visible)
        <section id="membership" class="psb-home-audience" aria-labelledby="psb-home-audience-title">
            <div class="psb-home-audience-shell">
                <div class="psb-home-audience-scroll" data-psb-audience-story>
                    <div class="psb-home-audience-scroll-pin">
                        <header class="psb-home-audience-heading">
                            <div>
                                <p class="psb-home-audience-eyebrow"><span aria-hidden="true"></span>{{ $audienceSection->eyebrow }}</p>
                                <h2 id="psb-home-audience-title">{{ $audienceSection->heading }} <span>{{ $audienceSection->highlight }}</span></h2>
                            </div>
                            <p>{{ $audienceSection->description }}</p>
                        </header>

                        <div class="psb-home-audience-sector-row">
                            <div class="psb-home-audience-sector-summary">
                                <p class="psb-home-audience-sector-label"><span aria-hidden="true"></span>{{ $audienceSection->sector_label }}</p>
                                <p class="psb-home-audience-sector-count" aria-label="Sector count">
                                    <span data-psb-audience-current>01</span><span aria-hidden="true">/{{ str_pad((string) count($audienceSection->sectors), 2, '0', STR_PAD_LEFT) }}</span>
                                </p>
                                <p class="psb-home-audience-sector-note">{{ $audienceSection->sector_note }}</p>
                            </div>
                            <div class="psb-home-audience-sector-window">
                                <ol class="psb-home-audience-sectors" aria-label="Industries represented in the PSB network">
                                    @foreach ($audienceSection->sectors as $sector)
                                        <li data-psb-audience-sector>{{ $sector }}</li>
                                    @endforeach
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="psb-home-audience-grid">
                    <article class="psb-home-audience-card psb-home-audience-card--professionals">
                        <div>
                            <p class="psb-home-audience-card-label">{{ $audienceSection->professionals_label }}</p>
                            <h3>{{ $audienceSection->professionals_heading }}</h3>
                        </div>
                        <ul>
                            @foreach ($audienceSection->professionals_points as $point)
                                <li><i class="bi bi-check2" aria-hidden="true"></i>{{ $point }}</li>
                            @endforeach
                        </ul>
                        <a href="{{ $audienceSection->professionals_action === 'contact.section' ? '#contact' : route($audienceSection->professionals_action) }}">
                            {{ $audienceSection->professionals_button_label }} <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
                        </a>
                    </article>

                    <article class="psb-home-audience-card psb-home-audience-card--organizations">
                        <div>
                            <p class="psb-home-audience-card-label">{{ $audienceSection->organizations_label }}</p>
                            <h3>{{ $audienceSection->organizations_heading }}</h3>
                        </div>
                        <ul>
                            @foreach ($audienceSection->organizations_points as $point)
                                <li><i class="bi bi-check2" aria-hidden="true"></i>{{ $point }}</li>
                            @endforeach
                        </ul>
                        <a href="{{ $audienceSection->organizations_action === 'contact.section' ? '#contact' : route($audienceSection->organizations_action) }}">
                            {{ $audienceSection->organizations_button_label }} <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
                        </a>
                    </article>
                </div>
            </div>
        </section>
        @endif

        <section class="psb-home-join" id="join-network" data-psb-join-section
            aria-labelledby="psb-home-join-title">
            <div class="psb-home-join-mark" data-psb-join-ornament aria-hidden="true">
                <span>PSB</span>
                <i></i>
            </div>
            <div class="psb-home-join-shell">
                <p class="psb-home-join-eyebrow"><span aria-hidden="true"></span>Membership</p>
                <h2 id="psb-home-join-title">Join the <span>network.</span></h2>
                <div class="psb-home-join-bottom">
                    <p>
                        “Bring your experience, learn from your peers, and help shape better workplaces across
                        Bangladesh.”
                    </p>
                    <div class="psb-home-join-actions">
                        <a class="psb-home-join-primary" href="{{ route('member.register') }}">
                            Become a member <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
                        </a>
                        <a class="psb-home-join-secondary" href="{{ route('event.view') }}">
                            See events <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <section id="contact" class="contact section dark-background psb-home-contact"
            aria-labelledby="psb-contact-title">
            <div class="psb-contact-shell">
                <header class="psb-contact-intro" data-aos="fade-up">
                    <div class="psb-contact-title-block">
                        <p class="psb-contact-eyebrow"><span aria-hidden="true"></span>Write to the team</p>
                        <h2 id="psb-contact-title">Say hello<span>.</span></h2>
                    </div>
                    <div class="psb-contact-intro-copy">
                        <p>Membership, partnerships, events or a question about PSB — we would be glad to hear from you.</p>
                        <div class="psb-contact-mark" aria-hidden="true">
                            @if ($settings?->logo)
                                <img src="{{ asset('Backend/settingsimage/' . $settings->logo) }}" alt="" loading="lazy">
                            @else
                                <span>PSB</span>
                            @endif
                        </div>
                    </div>
                </header>

                <div class="psb-contact-content">
                    <aside class="psb-contact-info" data-aos="fade-up" data-aos-delay="100">
                        <p class="psb-contact-kicker">Direct line</p>
                        <h3>Find your way to us.</h3>
                        <p class="psb-contact-info-intro">Choose the best way to reach the Professionals Society of Bangladesh.</p>

                        <div class="psb-contact-info-list">
                            <div class="psb-contact-info-row">
                                <span class="psb-contact-icon" aria-hidden="true"><i class="bi bi-geo-alt"></i></span>
                                <div>
                                    <h4>Visit us</h4>
                                    <p>{{ $settings?->address ?: 'Address details coming soon' }}</p>
                                </div>
                            </div>
                            <div class="psb-contact-info-row">
                                <span class="psb-contact-icon" aria-hidden="true"><i class="bi bi-telephone"></i></span>
                                <div>
                                    <h4>Call us</h4>
                                    @if ($settings?->phone)
                                        <a href="tel:{{ preg_replace('/[^\d+]/', '', $settings->phone) }}">{{ $settings->phone }}</a>
                                    @else
                                        <p>Phone details coming soon</p>
                                    @endif
                                </div>
                            </div>
                            <div class="psb-contact-info-row">
                                <span class="psb-contact-icon" aria-hidden="true"><i class="bi bi-envelope"></i></span>
                                <div>
                                    <h4>Email us</h4>
                                    @if ($settings?->email)
                                        <a href="mailto:{{ $settings->email }}">{{ $settings->email }}</a>
                                    @else
                                        <p>Email details coming soon</p>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="psb-contact-info-foot">
                            <span aria-hidden="true"></span>
                            <p>Professionals Society of Bangladesh</p>
                        </div>
                    </aside>

                    <div class="psb-contact-form-panel" data-aos="fade-up" data-aos-delay="180">
                        <div class="psb-contact-form-heading">
                            <div>
                                <p class="psb-contact-kicker">Send a message</p>
                                <h3>What’s on your mind?</h3>
                                <p class="psb-contact-form-lead">
                                    Membership, events, partnerships or another question — send us a note.
                                </p>
                            </div>
                            <span class="psb-contact-form-number" aria-hidden="true">01</span>
                        </div>

                        <form class="psb-contact-form" data-psb-contact-form
                            action="{{ route('contact.store') }}" method="post">
                            @csrf
                            <div class="psb-contact-fields">
                                <div class="psb-contact-field">
                                    <label for="psb-contact-name">Your name</label>
                                    <input id="psb-contact-name" type="text" name="name" autocomplete="name"
                                        placeholder="e.g. Alex Morgan" value="{{ old('name') }}" required>
                                </div>
                                <div class="psb-contact-field">
                                    <label for="psb-contact-email">Email address</label>
                                    <input id="psb-contact-email" type="email" name="email" autocomplete="email"
                                        placeholder="you@example.com" value="{{ old('email') }}" required>
                                </div>
                                <div class="psb-contact-field">
                                    <label for="psb-contact-subject">Subject</label>
                                    <input id="psb-contact-subject" type="text" name="subject"
                                        placeholder="What can we help with?" value="{{ old('subject') }}" required>
                                </div>
                                <div class="psb-contact-field">
                                    <label for="psb-contact-phone">Phone number</label>
                                    <input id="psb-contact-phone" type="tel" name="phone" autocomplete="tel"
                                        placeholder="+880" value="{{ old('phone') }}" required>
                                </div>
                                <div class="psb-contact-field psb-contact-field-full">
                                    <label for="psb-contact-message">Your message</label>
                                    <textarea id="psb-contact-message" name="message" rows="5"
                                        placeholder="Tell us a little about your enquiry..." required>{{ old('message') }}</textarea>
                                </div>
                            </div>
                            <div class="psb-contact-form-footer">
                                <p>All fields are required.</p>
                                <button type="submit">
                                    <span>Send message</span>
                                    <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </section>


    </main>
@endsection
@include('frontend.includes.message')
@push('js')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        $(document).ready(function() {
            if ({{ session()->has('success') ? 'true' : 'false' }}) {
                var toast = new bootstrap.Toast(document.getElementById('successToast'), {
                    delay: 3000
                });
                toast.show();
            }

            if ({{ session()->has('error') ? 'true' : 'false' }}) {
                var toast = new bootstrap.Toast(document.getElementById('errorToast'), {
                    delay: 3000
                });
                toast.show();
            }
        });
    </script>


    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>



    <script data-psb-globals="loadMessages,setReply,cancelReply,deleteMessage">
        // fetch message 
        var myId = "{{ Auth::guard('member')->id() }}";

        // function scrollToBottom() {
        //     const container = $(".chat-messages")[0]; 
        //     setTimeout(() => {
        //         container.scrollTop = container.scrollHeight;
        //     }, 50); 
        // }



        function loadMessages() {
            $.get("/member-messages", function(messages) {
                $("#membermessage").html("");

                messages.forEach(msg => {
                    // for time 

                    let time = new Date(msg.created_at);
                    let formattedTime = time.toLocaleTimeString([], {
                        hour: 'numeric',
                        minute: '2-digit',
                        hour12: true
                    });
                    //   for date 
                    let day = String(time.getDate()).padStart(2, '0');
                    let month = String(time.getMonth() + 1).padStart(2, '0');
                    let year = time.getFullYear();
                    let formattedDate = `${day}/${month}/${year}`;

                    // for delete 
                    let deleteButton = '';
                    if (msg.sender_id == myId) {
                        deleteButton = `
                                    <li>
                                        <a class="dropdown-item" href="#" onclick="deleteMessage(${msg.id})">Delete</a>
                                    </li>
                                `;
                    }

                    let defaultImage = "{{ asset('defaultimage/default1.jpeg') }}";
                    let memberImage = msg.member?.image ?
                        `/Frontend/assets/img/memberimage/${msg.member.image}` :
                        defaultImage;

                    let replyHtml = '';
                    if (msg.parent) {
                        replyHtml = `
                                    <div style="font-size:12px; background:#f0f0f0; border-left:3px solid #075E54; padding:3px 6px; margin-bottom:4px; margin-right:12px;  margin-top:12px;">
                                        Reply to: ${msg.parent.member?.name ?? 'unknown'}: ${msg.parent.message.substring(0,30)}
                                    </div>
                                `;
                    }

                    if (msg.sender_id == myId) {
                        $("#membermessage").append(`
                                <div class="my-bubble mb-1">
                                    ${replyHtml}
                                    <div class="d-flex align-items-center">
                                        <div class="message-date">${formattedDate}</div>
                                        <img src="${memberImage }" 
                                            alt="Member Image"
                                            class="rounded-circle me-1" 
                                            width="15" height="15">
                                        <span style="font-size: 13px;">${msg.member?.name??'unknown'}</span>
                                            <div class="">  <button class="btn btn-sm dropdown-toggle messagetoogle" type="button" id="dropdownMenuButton" 
                                                    data-bs-toggle="dropdown" aria-expanded="false" style="background:transparent; border:0;">
                                                        <i class="fas fa-chevron-down"></i>
                                                </button>
                                                         <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                            <li><a class="dropdown-item" onclick="setReply(${msg.id}, '${msg.message.replace(/'/g,"\\'")}', '${(msg.member?.name ?? 'unknown').replace(/'/g,"\\'")}')"
                                                                 href="#">Reply</a></li>
                                                            ${deleteButton}
                                                         </ul>
                                        </div>
                                    </div>
                                    <p class="mb-0 ps-1">${msg.message}</p>
                                    <div class="message-time">${formattedTime}</div>
                                </div>
                            `);
                    } else {
                        $("#membermessage").append(`
                                <div class="member-bubble mb-1">
                                    ${replyHtml}
                                    <div class="d-flex align-items-center">
                                        <div class="message-date">${formattedDate}</div>
                                        <img src="${memberImage }" 
                                            alt="Member Image"
                                            class="rounded-circle me-1" 
                                            width="15" height="15">
                                        <span style="font-size: 13px;">${msg.member?.name??'unknown'}</span>
                                        <div class="">  <button class="btn btn-sm dropdown-toggle messagetoogle" type="button" id="dropdownMenuButton" 
                                                    data-bs-toggle="dropdown" aria-expanded="false" style="background:transparent; border:0;">
                                                        <i class="fas fa-chevron-down"></i>
                                                </button>
                                                         <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                            <li><a class="dropdown-item" onclick="setReply(${msg.id}, '${msg.message.replace(/'/g,"\\'")}', '${(msg.member?.name ?? 'unknown').replace(/'/g,"\\'")}')"
                                                                 href="#">Reply</a></li>
                                                            ${deleteButton}
                                                         </ul>
                                        </div>
                                    </div>
                                    <p class="mb-0 ps-1">${msg.message}</p>
                                    <div class="message-time">${formattedTime}</div>
                                </div>
                            `);
                    }
                });

                // scrollToBottom();

            });
        }
        let parent_id = null;

        // Send message
        $("#sendBtn").click(function() {
            let mesg = $("#chatInput").val();
            if (mesg.trim() === "") return;

            $.post("/chat-send", {
                _token: "{{ csrf_token() }}",
                message: mesg,
                parent_id: parent_id
            }, function() {
                $("#chatInput").val("");
                parent_id = null;
                $("#replyPreview").hide();
                loadMessages();
            });
        });

        function setReply(id, message, name) {
            parent_id = id;
            $("#replyText").text(name + ": " + message.substring(0, 30));
            $("#replyPreview").show();
        }

        function cancelReply() {
            parent_id = null;
            $("#replyPreview").hide();
        }

        //   for message delete 

        function deleteMessage(id) {
            Swal.fire({
                title: 'Delete?',
                text: "This message will be deleted!",
                position: 'top-end',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes',
                cancelButtonText: 'No',
                width: 300,
                timerProgressBar: true
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: `/chat-delete/${id}`,
                        type: 'DELETE',
                        data: {
                            _token: "{{ csrf_token() }}"
                        },
                        success: function(res) {
                            if (res.success) {
                                Swal.fire({
                                    icon: 'success',
                                    position: 'top-end',
                                    text: 'Message has been deleted.',
                                    showConfirmButton: false,
                                    timer: 3000, // 3 seconds fadeout
                                    width: 250,
                                    timerProgressBar: true,
                                });
                                loadMessages();
                            } else {
                                Swal.fire('Error!', 'Something went wrong.', 'error');
                            }
                        },
                        error: function(err) {
                            Swal.fire('Error!', 'Unauthorized or error occurred.', 'error');
                        }
                    });
                }
            });
        }

        loadMessages();
        setInterval(loadMessages, 5000);
    </script>
    <script>
        const toastTrigger = document.getElementById('sendBtn')
        const toastLiveExample = document.getElementById('liveToast')

        if (toastTrigger) {
            const toastBootstrap = bootstrap.Toast.getOrCreateInstance(toastLiveExample)
            toastTrigger.addEventListener('click', () => {
                toastBootstrap.show()
            })
        }
    </script>
@endpush
