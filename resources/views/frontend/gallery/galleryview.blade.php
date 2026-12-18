@extends('frontend.layouts.main')

@section('title', 'Gallery — Professionals Society of Bangladesh')

@section('content')
    @php
        $galleryItems = $galleries ?? collect();
    @endphp

    <main class="psb-gallery-page">
        <section class="psb-gallery-hero" aria-labelledby="gallery-heading">
            @if ($galleryItems->isNotEmpty())
                <div class="psb-gallery-hero-wall" aria-hidden="true">
                    @foreach ($galleryItems->take(7) as $gallery)
                        <div class="psb-gallery-hero-tile psb-gallery-hero-tile--{{ $loop->iteration }}">
                            <img
                                src="{{ asset('Backend/images/galleryimage/' . $gallery->image) }}"
                                alt=""
                                loading="{{ $loop->first ? 'eager' : 'lazy' }}"
                                fetchpriority="{{ $loop->first ? 'high' : 'auto' }}"
                            >
                        </div>
                    @endforeach
                </div>
            @endif
            <div class="psb-gallery-hero-shade"></div>

            <div class="psb-gallery-shell psb-gallery-hero-content">
                <div class="psb-gallery-breadcrumb" aria-label="Breadcrumb">
                    <a href="{{ route('front.home') }}">Home</a>
                    <span aria-hidden="true">/</span>
                    <span>Gallery</span>
                </div>

                <div class="psb-gallery-hero-copy">
                    <p class="psb-gallery-eyebrow"><span></span> The PSB community, in focus</p>
                    <h1 id="gallery-heading">GALLERY<span>.</span></h1>
                    <p class="psb-gallery-intro">
                        A collection of the people, conversations and moments that bring our professional community together.
                    </p>
                    <a class="psb-gallery-hero-link" href="#gallery-collection">
                        Explore the collection
                        <i class="bi bi-arrow-down-right" aria-hidden="true"></i>
                    </a>
                </div>

                <div class="psb-gallery-hero-foot">
                    <span>Professionals Society of Bangladesh</span>
                    <span class="psb-gallery-count">
                        <strong>{{ $galleryItems->count() }}</strong>
                        {{ $galleryItems->count() === 1 ? 'moment' : 'moments' }} captured
                    </span>
                </div>
            </div>
        </section>

        <section class="psb-gallery-collection" id="gallery-collection" aria-labelledby="gallery-collection-heading">
            <div class="psb-gallery-shell">
                <header class="psb-gallery-section-head">
                    <div>
                        <p class="psb-gallery-kicker">From the archive</p>
                        <h2 id="gallery-collection-heading">A community in<br>every frame<span>.</span></h2>
                    </div>
                    <p class="psb-gallery-section-note">
                        Moments worth keeping — from shared milestones to the everyday connections that make PSB.
                    </p>
                </header>

                @if ($galleryItems->isNotEmpty())
                    <div class="psb-gallery-grid" aria-label="PSB photo gallery">
                        @foreach ($galleryItems as $gallery)
                            @php
                                $imageUrl = asset('Backend/images/galleryimage/' . $gallery->image);
                                $imageTitle = trim((string) $gallery->title) ?: 'PSB community moment';
                                $imageDescription = trim(strip_tags((string) $gallery->description));
                                if ($imageDescription === '' || strcasecmp($imageDescription, $imageTitle) === 0) {
                                    $imageDescription = 'Photos from the ' . $imageTitle . '.';
                                }
                            @endphp
                            <article class="psb-gallery-card">
                                <a
                                    class="psb-gallery-card-link glightbox"
                                    href="{{ $imageUrl }}"
                                    data-gallery="psb-community-gallery"
                                    data-title="{{ $imageTitle }}"
                                    data-description="{{ $imageDescription }}"
                                    aria-label="View photo: {{ $imageTitle }}. {{ $imageDescription }}"
                                >
                                    <span class="psb-gallery-card-image">
                                        <img
                                            src="{{ $imageUrl }}"
                                            alt="{{ $imageTitle }}"
                                            loading="lazy"
                                            decoding="async"
                                        >
                                    </span>
                                    <span class="psb-gallery-card-index" aria-hidden="true">
                                        {{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}
                                    </span>
                                    <span class="psb-gallery-card-overlay">
                                        <span class="psb-gallery-card-copy">
                                            <span class="psb-gallery-card-label">PSB moment</span>
                                            <span class="psb-gallery-card-title">{{ $imageTitle }}</span>
                                            <span class="psb-gallery-card-description">{{ $imageDescription }}</span>
                                        </span>
                                        <span class="psb-gallery-card-open" aria-hidden="true">
                                            <i class="bi bi-arrow-up-right"></i>
                                        </span>
                                    </span>
                                </a>
                            </article>
                        @endforeach
                    </div>
                @else
                    <div class="psb-gallery-empty">
                        <span class="psb-gallery-empty-icon" aria-hidden="true"><i class="bi bi-camera"></i></span>
                        <p class="psb-gallery-kicker">The archive is growing</p>
                        <h3>Our next moment is just around the corner.</h3>
                        <p>Check back soon to see more of the PSB community together.</p>
                    </div>
                @endif
            </div>
        </section>

        <section class="psb-gallery-cta" aria-label="Get involved with PSB">
            <div class="psb-gallery-shell psb-gallery-cta-inner">
                <div>
                    <p class="psb-gallery-kicker">Make the next memory</p>
                    <h2>Be part of the<br>PSB story<span>.</span></h2>
                </div>
                <a href="{{ route('contact.page') }}" class="psb-gallery-cta-link">
                    Get in touch
                    <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
                </a>
            </div>
        </section>
    </main>
@endsection
