@extends('frontend.layouts.main')

@section('content')
    @php
        $aboutTitle = $aboutPageContent['hero']['title'];
    @endphp
    <main class="about-page">
        <div class="about-scroll-progress" aria-hidden="true"><span></span></div>
        <section class="about-hero" aria-labelledby="about-title">
            <div class="container about-hero-inner">
                <div class="about-hero-copy">
                    <nav class="about-breadcrumb" aria-label="Breadcrumb" data-about-reveal>
                        <a href="{{ route('front.home') }}">Home</a>
                        <span aria-hidden="true"></span>
                        <span aria-current="page">{{ $aboutTitle }}</span>
                    </nav>
                        <p class="about-eyebrow" data-about-reveal>{{ $aboutPageContent['hero']['eyebrow'] }}</p>
                        <h1 id="about-title" aria-label="{{ $aboutTitle }}." data-about-reveal>
                            <span class="about-hero-title-mask" aria-hidden="true"><span class="about-hero-title-text">{{ $aboutTitle }}</span></span><span class="about-hero-title-period" aria-hidden="true">.</span>
                    </h1>
                    <p class="about-hero-intro" data-about-reveal>
                            {{ $aboutPageContent['hero']['intro'] }}
                    </p>
                    <a class="about-scroll-link" href="#our-purpose" data-about-reveal>
                            {{ $aboutPageContent['hero']['cta_label'] }} <i class="bi bi-arrow-down-right" aria-hidden="true"></i>
                    </a>
                </div>

                <div class="about-hero-art" data-about-reveal>
                        <img class="about-site-logo" src="{{ $settings?->logo ? asset('Backend/settingsimage/' . $settings->logo) : asset('Frontend/assets/img/logo.webp') }}"
                        alt="{{ $settings?->site_name ?? 'Professionals Society of Bangladesh' }} logo">
                    <span class="about-art-orbit about-art-orbit-one" aria-hidden="true"></span>
                    <span class="about-art-orbit about-art-orbit-two" aria-hidden="true"></span>
                    <span class="about-art-diamond" aria-hidden="true"></span>
                    <span class="about-art-spark about-art-spark-top" aria-hidden="true"></span>
                    <span class="about-art-spark about-art-spark-right" aria-hidden="true"></span>
                    <span class="about-art-spark about-art-spark-bottom" aria-hidden="true"></span>
                    <span class="about-art-spark about-art-spark-left" aria-hidden="true"></span>
                    <span class="about-art-caption">
                        <span class="about-art-caption-mark" aria-hidden="true">+</span>
                        <span>{{ $settings?->site_name ?? 'Our community' }}</span>
                    </span>
                </div>

                <div class="about-hero-index" aria-hidden="true">
                    <span>01</span>
                    <span></span>
                    <span>{{ $aboutPageContent['hero']['index_label'] }}</span>
                </div>
            </div>
        </section>

        <section class="about-purpose about-section" id="our-purpose" aria-labelledby="purpose-title">
            <div class="container">
                <div class="about-purpose-heading" data-about-reveal>
                    <div>
                        <p class="about-eyebrow">{{ $aboutPageContent['purpose']['eyebrow'] }}</p>
                        <h2 id="purpose-title">{{ $aboutPageContent['purpose']['heading'] }}<br>with <span>{{ $aboutPageContent['purpose']['highlight'] }}</span></h2>
                    </div>
                    <p class="about-purpose-aside">{{ $aboutPageContent['purpose']['aside'] }}</p>
                </div>
                <div class="about-purpose-timeline">
                    <div class="about-rich-copy" data-about-timeline-source>
                        @if ($aboutdetails?->description)
                            {!! $aboutdetails->description !!}
                        @else
                            <p>We bring professionals together to share experience, explore new ideas, and support professional growth.</p>
                        @endif
                    </div>
                </div>
            </div>
        </section>
        <section class="about-audience about-section" aria-labelledby="audience-title">
            <div class="container">
                <div class="about-section-topline">
                    <div data-about-reveal>
                        <p class="about-eyebrow">{{ $aboutPageContent['audience']['eyebrow'] }}</p>
                        <h2 id="audience-title">{{ $aboutPageContent['audience']['heading'] }}<br><span>{{ $aboutPageContent['audience']['highlight'] }}</span></h2>
                    </div>
                    <p class="about-section-aside" data-about-reveal>{{ $aboutPageContent['audience']['aside'] }}</p>
                </div>

                <div class="about-audience-grid">
                    @php
                        $audienceIcons = ['bi-compass', 'bi-graph-up-arrow', 'bi-people'];
                    @endphp
                    @foreach ($aboutPageContent['audience']['cards'] as $index => $card)
                        <article class="about-audience-card" data-about-reveal>
                            <span class="about-card-number">{{ sprintf('%02d', $index + 1) }}</span>
                            <span class="about-card-icon" aria-hidden="true"><i class="bi {{ $audienceIcons[$index] ?? 'bi-people' }}"></i></span>
                            <h3>{{ $card['title'] }}</h3>
                            <p>{{ $card['description'] }}</p>
                            <span class="about-card-arrow" aria-hidden="true"><i class="bi bi-arrow-up-right"></i></span>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="about-journey about-section" aria-labelledby="journey-title">
            <div class="container">
                <div class="about-journey-intro" data-about-reveal>
                    <p class="about-eyebrow">{{ $aboutPageContent['journey']['eyebrow'] }}</p>
                    <h2 id="journey-title">{{ $aboutPageContent['journey']['heading'] }}<br><span>{{ $aboutPageContent['journey']['highlight'] }}</span></h2>
                    <p>{{ $aboutPageContent['journey']['intro'] }}</p>
                </div>

                <div class="about-journey-list">
                    @php
                        $journeyIcons = ['bi-mortarboard', 'bi-journal-text', 'bi-people'];
                    @endphp
                    @foreach ($aboutPageContent['journey']['items'] as $index => $item)
                        <article class="about-journey-item" data-about-reveal>
                            <div>
                                <p class="about-journey-label">{{ $item['label'] }}</p>
                                <h3>{{ $item['title'] }}</h3>
                                <p>{{ $item['description'] }}</p>
                            </div>
                            <i class="bi {{ $journeyIcons[$index] ?? 'bi-circle' }}" aria-hidden="true"></i>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="about-pillars about-section" aria-labelledby="pillars-title">
            <div class="container">
                <div class="about-pillars-heading">
                    <div data-about-reveal>
                        <p class="about-eyebrow">{{ $aboutPageContent['pillars']['eyebrow'] }}</p>
                        <h2 id="pillars-title">{{ $aboutPageContent['pillars']['heading'] }}<br><span>{{ $aboutPageContent['pillars']['highlight'] }}</span></h2>
                    </div>
                    <p data-about-reveal>{{ $aboutPageContent['pillars']['intro'] }}</p>
                </div>
                <div class="about-pillars-grid">
                    @php
                        $pillarDirections = ['top', 'right', 'bottom'];
                    @endphp
                    @foreach ($aboutPageContent['pillars']['items'] as $index => $item)
                        <article class="about-pillar" data-direction="{{ $pillarDirections[$index] ?? 'top' }}" data-about-reveal>
                            <div class="about-pillar-top">
                                <span class="about-pillar-number" data-about-reveal>{{ sprintf('%02d', $index + 1) }} / {{ sprintf('%02d', count($aboutPageContent['pillars']['items'])) }}</span>
                                <span class="about-pillar-mark" aria-hidden="true">
                                    <span class="about-pillar-quarter"></span>
                                    <span class="about-pillar-diamond"></span>
                                </span>
                            </div>
                            <div class="about-pillar-copy">
                                <h3 data-about-reveal>{{ $item['title'] }}</h3>
                                <p data-about-reveal>{{ $item['description'] }}</p>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="about-place about-section" aria-labelledby="place-title">
            <div class="container">
                <div class="about-place-panel" data-about-reveal>
                    <div class="about-place-art" aria-hidden="true">
                        <span class="about-place-sun"></span>
                        <span class="about-place-line about-place-line-one"></span>
                        <span class="about-place-line about-place-line-two"></span>
                        <span class="about-place-line about-place-line-three"></span>
                        <span class="about-place-label">{{ $aboutPageContent['place']['art_label'] }} <i class="bi bi-arrow-up-right"></i></span>
                    </div>
                    <div class="about-place-copy">
                        <p class="about-eyebrow">{{ $aboutPageContent['place']['eyebrow'] }}</p>
                        <h2 id="place-title">{{ $aboutPageContent['place']['heading'] }}<br><span>{{ $aboutPageContent['place']['highlight'] }}</span></h2>
                        <p>{{ $aboutPageContent['place']['intro'] }}</p>
                        @if ($settings?->address)
                            <div class="about-place-detail">
                                <span class="about-place-detail-icon"><i class="bi bi-geo-alt" aria-hidden="true"></i></span>
                                <span><small>{{ $aboutPageContent['place']['location_label'] }}</small><strong>{{ $settings->address }}</strong></span>
                            </div>
                        @endif
                        @if ($settings?->linkedin)
                            <a class="about-text-link" href="{{ $settings->linkedin }}" target="_blank" rel="noopener noreferrer">
                                {{ $aboutPageContent['place']['linkedin_label'] }} <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </section>

        <section class="about-join about-section" aria-labelledby="join-title">
            <div class="container about-join-inner">
                <div data-about-reveal>
                    <p class="about-eyebrow">{{ $aboutPageContent['join']['eyebrow'] }}</p>
                    <h2 id="join-title">{{ $aboutPageContent['join']['heading'] }}<br><span>{{ $aboutPageContent['join']['highlight'] }}</span></h2>
                </div>
                <div class="about-join-actions" data-about-reveal>
                    <p>{{ $aboutPageContent['join']['intro'] }}</p>
                    <a class="about-join-button" href="{{ route('member.register') }}">
                        {{ $aboutPageContent['join']['button_label'] }} <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
                    </a>
                    <a class="about-events-link" href="{{ route('event.view') }}">
                        {{ $aboutPageContent['join']['events_label'] }} <i class="bi bi-arrow-right" aria-hidden="true"></i>
                    </a>
                </div>
            </div>
        </section>
    </main>
@endsection

@push('js')
    <script>
        (() => {
            const page = document.querySelector('.about-page');
            if (!page) return;

            const progress = page.querySelector('.about-scroll-progress span');
            const hero = page.querySelector('.about-hero');
            const heroArt = page.querySelector('.about-hero-art');
            const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            let scrollUpdateQueued = false;

            const buildPurposeTimeline = () => {
                const source = page.querySelector('[data-about-timeline-source]');
                if (!source) return;

                const entries = [];
                let pendingTitle = '';
                let objectivesEntry = null;
                let narrativeCount = 0;

                const splitParagraph = (paragraph) => {
                    const groups = [[]];
                    [...paragraph.childNodes].forEach((node) => {
                        if (node.nodeType === Node.ELEMENT_NODE && node.nodeName === 'BR') {
                            groups.push([]);
                        } else {
                            groups[groups.length - 1].push(node.cloneNode(true));
                        }
                    });

                    return groups.map((nodes) => ({
                        nodes,
                        text: nodes.map((node) => node.textContent).join('').replace(/\u00a0/g, ' ').trim(),
                    })).filter((segment) => segment.text);
                };

                const addNarrativeEntry = (segment) => {
                    let title = pendingTitle;
                    pendingTitle = '';

                    if (!title) {
                        if (/officially established|established on/i.test(segment.text)) {
                            const date = segment.text.match(/May\s+8,\s*2009/i);
                            title = date ? `Established ${date[0]}` : 'Officially established';
                        } else if (narrativeCount === 0) {
                            title = 'Where the society began';
                        } else if (/continues to expand|continues to grow/i.test(segment.text)) {
                            title = 'A community moving forward';
                        } else {
                            title = 'A shared professional purpose';
                        }
                        narrativeCount += 1;
                    }

                    entries.push({ title, description: [segment.nodes] });
                };

                [...source.children].forEach((block) => {
                    splitParagraph(block).forEach((segment) => {
                        const firstMeaningfulNode = segment.nodes.find((node) => node.textContent.trim());
                        const isLabel = firstMeaningfulNode
                            && firstMeaningfulNode.nodeName === 'STRONG'
                            && segment.text === firstMeaningfulNode.textContent.trim();

                        if (objectivesEntry) {
                            if (/^_{3,}$/.test(segment.text)) {
                                objectivesEntry = null;
                                return;
                            }
                            if (/^\d+[.)]/.test(segment.text)) {
                                objectivesEntry.objectives.push(segment.nodes);
                                return;
                            }
                            objectivesEntry = null;
                        }

                        if (isLabel) {
                            const label = segment.text.replace(/:\s*$/, '');
                            if (/core objectives/i.test(label)) {
                                const entry = { title: label, objectives: [] };
                                entries.push(entry);
                                objectivesEntry = entry;
                            } else {
                                pendingTitle = label;
                            }
                            return;
                        }

                        addNarrativeEntry(segment);
                    });
                });

                if (!entries.length) return;

                const timeline = document.createElement('ol');
                timeline.className = 'about-story-timeline';
                timeline.setAttribute('aria-label', 'Our purpose and story');

                const appendNodes = (parent, nodes) => {
                    nodes.forEach((node) => parent.appendChild(node.cloneNode(true)));
                };

                entries.forEach((entry, index) => {
                    const item = document.createElement('li');
                    item.className = 'about-story-item';
                    item.dataset.side = index % 2 === 0 ? 'left' : 'right';
                    item.dataset.aboutReveal = '';

                    const node = document.createElement('span');
                    node.className = 'about-story-node';
                    node.setAttribute('aria-hidden', 'true');

                    const article = document.createElement('article');
                    article.className = 'about-story-entry';
                    const number = document.createElement('p');
                    number.className = 'about-story-index';
                    number.append(document.createTextNode(String(index + 1).padStart(2, '0') + ' '));

                    const total = document.createElement('span');
                    total.textContent = `/ ${String(entries.length).padStart(2, '0')}`;
                    number.appendChild(total);

                    const title = document.createElement('h3');
                    title.textContent = entry.title;
                    article.append(number, title);

                    if (entry.objectives) {
                        const list = document.createElement('ul');
                        list.className = 'about-story-objectives';
                        entry.objectives.forEach((nodes) => {
                            const item = document.createElement('li');
                            appendNodes(item, nodes);
                            const walker = document.createTreeWalker(item, NodeFilter.SHOW_TEXT);
                            const firstText = walker.nextNode();
                            if (firstText) firstText.textContent = firstText.textContent.replace(/^\s*\d+[.)]\s*/, '');
                            list.appendChild(item);
                        });
                        article.appendChild(list);
                    } else {
                        const description = document.createElement('div');
                        description.className = 'about-story-description';
                        entry.description.forEach((nodes) => {
                            const paragraph = document.createElement('p');
                            appendNodes(paragraph, nodes);
                            description.appendChild(paragraph);
                        });
                        article.appendChild(description);
                    }

                    item.append(node, article);
                    timeline.appendChild(item);
                });

                source.replaceChildren(timeline);
            };

            buildPurposeTimeline();

            if (!reduceMotion) {
                document.documentElement.classList.add('about-smooth-scroll');
            }

            const updateScrollEffects = () => {
                if (scrollUpdateQueued) return;
                scrollUpdateQueued = true;

                window.requestAnimationFrame(() => {
                    const pageTop = page.getBoundingClientRect().top + window.scrollY;
                    const scrollableHeight = Math.max(1, page.offsetHeight - window.innerHeight);
                    const progressValue = Math.min(1, Math.max(0, (window.scrollY - pageTop) / scrollableHeight));
                    progress.style.transform = `scaleX(${progressValue})`;

                    if (heroArt && !reduceMotion) {
                        const distance = Math.min(hero.offsetHeight, Math.max(0, -hero.getBoundingClientRect().top));
                        heroArt.style.setProperty('--about-art-shift', `${distance * 0.055}px`);
                    }

                    scrollUpdateQueued = false;
                });
            };

            window.addEventListener('scroll', updateScrollEffects, { passive: true });
            window.addEventListener('resize', updateScrollEffects);
            updateScrollEffects();

            if (reduceMotion || !('IntersectionObserver' in window)) return;

            const openingItems = [...page.querySelectorAll('.about-hero-copy > [data-about-reveal]')];
            const revealItems = [...page.querySelectorAll('[data-about-reveal]')];
            if (!revealItems.length) return;

            page.dataset.motionReady = 'true';
            const revealObserver = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    entry.target.classList.toggle('is-visible', entry.isIntersecting);
                });
            }, {
                threshold: 0.03,
                rootMargin: '-8% 0px -8% 0px'
            });

            revealItems.forEach((element, index) => {
                const openingIndex = openingItems.indexOf(element);
                const delay = openingIndex >= 0
                    ? openingIndex * 90
                    : element === heroArt
                        ? openingItems.length * 90
                        : (index % 4) * 85;
                element.style.setProperty('--about-reveal-delay', `${delay}ms`);
                revealObserver.observe(element);
            });
        })();
    </script>
@endpush
