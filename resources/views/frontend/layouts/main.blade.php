<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>@yield('title', (($settings?->site_name ?? 'Professionals Society of Bangladesh') . ' — Collaboration for Excellence'))</title>
    <meta name="description" content="Professionals Society of Bangladesh (PSB) connects professionals across Bangladesh to exchange knowledge, strengthen collaboration, and advance professional practice.">
    <meta name="keywords" content="Professionals Society of Bangladesh, PSB, professional network Bangladesh, professional development, networking, collaboration">
    <meta name="application-name" content="{{ $settings?->site_name ?? 'Professionals Society of Bangladesh' }}">
    <meta name="theme-color" content="#0b0826">
    <meta name="color-scheme" content="light">
    <meta property="og:title" content="{{ $settings?->site_name ?? 'Professionals Society of Bangladesh' }} — Collaboration for Excellence">
    <meta property="og:description" content="Professionals Society of Bangladesh (PSB) connects professionals across Bangladesh to exchange knowledge, strengthen collaboration, and advance professional practice.">
    <meta property="og:site_name" content="{{ $settings?->site_name ?? 'Professionals Society of Bangladesh' }}">
    <meta property="og:locale" content="en_BD">
    <meta property="og:type" content="website">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $settings?->site_name ?? 'Professionals Society of Bangladesh' }} — Collaboration for Excellence">
    <meta name="twitter:description" content="Professionals Society of Bangladesh (PSB) connects professionals across Bangladesh to exchange knowledge, strengthen collaboration, and advance professional practice.">

    <!-- Favicons -->
    <link href="{{ asset('Backend/settingsimage/' . @$settings->favicon) }}" rel="icon">
    <link href="{{ asset('Backend/settingsimage/' . @$settings->favicon) }}" rel="apple-touch-icon">

    @if ($settings?->logo)
        <link rel="preload" as="image" href="{{ asset('Backend/settingsimage/' . $settings->logo) }}" fetchpriority="high">
    @endif
    @if (request()->routeIs('front.home') && isset($heroSection) && $heroSection->is_visible && isset($baners) && $baners->isNotEmpty())
        @php($heroPreviewImage = asset('Backend/homeimage/' . $baners->first()->image))
        <link rel="preload" as="image" href="{{ $heroPreviewImage }}" fetchpriority="high">
        <meta property="og:image" content="{{ $heroPreviewImage }}">
        <meta property="og:image:alt" content="Professionals Society of Bangladesh community">
        <meta name="twitter:image" content="{{ $heroPreviewImage }}">
        <meta name="twitter:image:alt" content="Professionals Society of Bangladesh community">
    @endif

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com" rel="preconnect">
    <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Archivo:wght@400..900&family=Geist+Mono:wght@400..700&family=Manrope:wght@200..800&display=swap"
        rel="stylesheet">

    <!-- Vendor CSS Files -->
    <link href="{{ asset('Frontend/assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet" data-psb-shell-style>
    <link href="{{ asset('Frontend/assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet" data-psb-shell-style>
    <link href="{{ asset('Frontend/assets/vendor/aos/aos.css') }}" rel="stylesheet" data-psb-shell-style>
    <link href="{{ asset('Frontend/assets/vendor/glightbox/css/glightbox.min.css') }}" rel="stylesheet" data-psb-shell-style>
    <link href="{{ asset('Frontend/assets/vendor/swiper/swiper-bundle.min.css') }}" rel="stylesheet" data-psb-shell-style>
    {{-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css"> --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" data-psb-shell-style>

    <!-- Main CSS File -->
    <link href="{{ asset('Frontend/assets/css/main.css') }}" rel="stylesheet" data-psb-shell-style>
    <link href="{{ asset('Frontend/assets/css/custom.css') }}?v={{ filemtime(public_path('Frontend/assets/css/custom.css')) }}" rel="stylesheet" data-psb-shell-style>
    <script src="{{ asset('Frontend/assets/slider/engine1/jquery.js') }}" data-psb-shell-script></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" data-psb-shell-script></script>
    <!-- =======================================================
  ======================================================== -->
  @stack('css')
  <link href="{{ asset('Frontend/assets/css/about.css') }}?v={{ filemtime(public_path('Frontend/assets/css/about.css')) }}" rel="stylesheet" data-psb-shell-style>
    @if (request()->routeIs('contact.page'))
      <link href="{{ asset('Frontend/assets/css/contact.css') }}?v={{ filemtime(public_path('Frontend/assets/css/contact.css')) }}" rel="stylesheet" data-psb-page-style>
    @endif
    @if (request()->routeIs('event.view', 'event.details'))
      <link href="{{ asset('Frontend/assets/css/events.css') }}" rel="stylesheet" data-psb-page-style>
    @endif
    @if (request()->routeIs('member.show', 'member.details', 'member.details.legacy'))
      <link href="{{ asset('Frontend/assets/css/members.css') }}" rel="stylesheet" data-psb-page-style>
    @endif
    @if (request()->routeIs('videos.view'))
      <link href="{{ asset('Frontend/assets/css/videos.css') }}?v={{ filemtime(public_path('Frontend/assets/css/videos.css')) }}" rel="stylesheet" data-psb-page-style>
    @endif
    @if (request()->routeIs('blog.view'))
      <link href="{{ asset('Frontend/assets/css/blog.css') }}?v={{ filemtime(public_path('Frontend/assets/css/blog.css')) }}" rel="stylesheet" data-psb-page-style>
    @endif
    @if (request()->routeIs('gallery.galleryview'))
      <link href="{{ asset('Frontend/assets/css/gallery.css') }}" rel="stylesheet" data-psb-page-style>
    @endif
    <link href="{{ asset('Frontend/assets/css/motion-rhythm.css') }}?v={{ filemtime(public_path('Frontend/assets/css/motion-rhythm.css')) }}" rel="stylesheet" data-psb-shell-style>
    <script>
      window.psbPageLifecycle = (() => {
          const nativeAddEventListener = EventTarget.prototype.addEventListener;
          const nativeSetTimeout = window.setTimeout.bind(window);
          const nativeClearTimeout = window.clearTimeout.bind(window);
          const nativeSetInterval = window.setInterval.bind(window);
          const nativeClearInterval = window.clearInterval.bind(window);
          const nativeRequestAnimationFrame = window.requestAnimationFrame.bind(window);
          const nativeCancelAnimationFrame = window.cancelAnimationFrame.bind(window);
          let controller = new AbortController();
          let active = true;
          const timers = new Map();
          const frames = new Set();
          window.psbAddPersistentEventListener = (target, type, listener, options) =>
              nativeAddEventListener.call(target, type, listener, options);

          EventTarget.prototype.addEventListener = function(type, listener, options) {
              if (active && (this === window || this === document)) {
                  const trackedOptions = typeof options === 'boolean'
                      ? { capture: options, signal: controller.signal }
                      : { ...(options || {}), signal: controller.signal };
                  return nativeAddEventListener.call(this, type, listener, trackedOptions);
              }

              return nativeAddEventListener.call(this, type, listener, options);
          };

          window.setTimeout = function(callback, delay, ...args) {
              if (!active || typeof callback !== 'function') {
                  return nativeSetTimeout(callback, delay, ...args);
              }

              let timer;
              timer = nativeSetTimeout(() => {
                  timers.delete(timer);
                  callback(...args);
              }, delay);
              timers.set(timer, () => nativeClearTimeout(timer));
              return timer;
          };

          window.clearTimeout = function(timer) {
              timers.delete(timer);
              nativeClearTimeout(timer);
          };

          window.setInterval = function(callback, delay, ...args) {
              if (!active || typeof callback !== 'function') {
                  return nativeSetInterval(callback, delay, ...args);
              }

              const timer = nativeSetInterval(() => callback(...args), delay);
              timers.set(timer, () => nativeClearInterval(timer));
              return timer;
          };

          window.clearInterval = function(timer) {
              timers.delete(timer);
              nativeClearInterval(timer);
          };

          window.requestAnimationFrame = function(callback) {
              if (!active) return nativeRequestAnimationFrame(callback);
              let frame;
              frame = nativeRequestAnimationFrame(timestamp => {
                  frames.delete(frame);
                  callback(timestamp);
              });
              frames.add(frame);
              return frame;
          };

          window.cancelAnimationFrame = function(frame) {
              frames.delete(frame);
              nativeCancelAnimationFrame(frame);
          };

          return {
              pause() {
                  active = false;
              },
              resume() {
                  active = true;
              },
              reset() {
                  controller.abort();
                  timers.forEach(clear => clear());
                  timers.clear();
                  frames.forEach(nativeCancelAnimationFrame);
                  frames.clear();
                  controller = new AbortController();
              }
          };
      })();
    </script>
    <script>
        const root = document.documentElement;
        const navigationAt = Number(sessionStorage.getItem('psb-navigation-enter-at'));
        sessionStorage.removeItem('psb-navigation-enter-at');
        const navigationAge = Date.now() - navigationAt;
        const navigationEntry = Number.isFinite(navigationAt) && navigationAt > 0
            && navigationAge >= 0 && navigationAge < 10000;
        const homepageEntry = "{{ request()->routeIs('front.home') ? 'true' : 'false' }}" === 'true';

        if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            if (navigationEntry) {
                root.classList.add('psb-navigation-enter');
            } else if (homepageEntry) {
                root.classList.add('psb-home-intro-playing');
            }
        }
    </script>
</head>

<body class="index-page {{ request()->routeIs('videos.view') ? 'psb-videos-route' : '' }} {{ request()->routeIs('blog.view') ? 'psb-blog-route' : '' }}">

    @include('frontend.includes.header')

    @unless (request()->routeIs('about.details'))
        <div class="site-scroll-progress" aria-hidden="true"><span></span></div>
    @endunless

    <div class="about-intro-preloader" aria-hidden="true">
        <span class="about-intro-panel"></span>
        <span class="about-intro-panel"></span>
        <span class="about-intro-panel"></span>
        <span class="about-intro-panel"></span>
        <span class="about-intro-panel"></span>
        <span class="about-intro-panel"></span>
        <span class="about-intro-panel"></span>
        <span class="about-intro-panel"></span>
        <div class="about-intro-mark {{ request()->routeIs('front.home') ? 'psb-home-intro-lockup' : '' }}">
            <span class="about-intro-orbit">
                <span class="about-intro-spark about-intro-spark-top"></span>
                <span class="about-intro-spark about-intro-spark-right"></span>
                <span class="about-intro-spark about-intro-spark-bottom"></span>
                <span class="about-intro-spark about-intro-spark-left"></span>
            </span>
            @if ($settings?->logo)
                <span class="about-intro-logo-badge">
                    <img src="{{ asset('Backend/settingsimage/' . $settings->logo) }}" alt="">
                </span>
            @else
                <span class="about-intro-logo-fallback">PSB</span>
            @endif
            @if (request()->routeIs('front.home'))
                <span class="psb-home-intro-lockup-copy">
                    <span class="psb-home-intro-lockup-name">{{ $settings?->site_name ?: 'Professionals Society of Bangladesh' }}</span>
                    <span class="psb-home-intro-lockup-tagline">Collaboration for Excellence</span>
                </span>
            @endif
        </div>
    </div>

    <div class="psb-navigation-curtain" aria-hidden="true">
        <span class="psb-navigation-stripe"></span>
        <span class="psb-navigation-stripe"></span>
        <span class="psb-navigation-stripe"></span>
        <span class="psb-navigation-stripe"></span>
    </div>

    <div id="psb-page-content">
        @yield('content')
    </div>

    @include('frontend.includes.footer')

    <!-- Scroll Top -->
    <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i
            class="bi bi-arrow-up-short"></i></a>

    <!-- Preloader -->


    <!-- Vendor JS Files -->
    <script src="{{ asset('Frontend/assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}" data-psb-shell-script></script>
    <script src="{{ asset('Frontend/assets/vendor/php-email-form/validate.js') }}" data-psb-shell-script></script>
    <script src="{{ asset('Frontend/assets/vendor/aos/aos.js') }}" data-psb-shell-script></script>
    <script src="{{ asset('Frontend/assets/vendor/glightbox/js/glightbox.min.js') }}" data-psb-shell-script></script>
    <script src="{{ asset('Frontend/assets/vendor/purecounter/purecounter_vanilla.js') }}" data-psb-shell-script></script>
    <script src="{{ asset('Frontend/assets/vendor/waypoints/noframework.waypoints.js') }}" data-psb-shell-script></script>
    <script src="{{ asset('Frontend/assets/vendor/imagesloaded/imagesloaded.pkgd.min.js') }}" data-psb-shell-script></script>
    <script src="{{ asset('Frontend/assets/vendor/isotope-layout/isotope.pkgd.min.js') }}" data-psb-shell-script></script>
    <script src="{{ asset('Frontend/assets/vendor/swiper/swiper-bundle.min.js') }}" data-psb-shell-script></script>
    <!-- Main JS File -->
    <script id="psb-main-js" src="{{ asset('Frontend/assets/js/main.js') }}?v={{ filemtime(public_path('Frontend/assets/js/main.js')) }}"></script>
    <div id="psb-page-scripts" hidden>
        @stack('js')
    </div>
    <script>
        (() => {
            const root = document.documentElement;
            const preloader = document.querySelector('.about-intro-preloader');
            const navigationCurtain = document.querySelector('.psb-navigation-curtain');
            const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            const header = document.querySelector('.site-header-about');
            const footer = document.querySelector('#footer.footer-about');
            const scrollProgress = document.querySelector('.site-scroll-progress span');
            const navigationEntry = root.classList.contains('psb-navigation-enter');
            let keyboardNavigation = false;
            let progressUpdateQueued = false;
            let siteRevealObserver = null;

            const updateScrollProgress = () => {
                if (!scrollProgress || progressUpdateQueued) return;
                progressUpdateQueued = true;

                window.requestAnimationFrame(() => {
                    const scrollingElement = document.scrollingElement || document.documentElement;
                    const maxScroll = Math.max(0, scrollingElement.scrollHeight - window.innerHeight);
                    const progress = maxScroll ? scrollingElement.scrollTop / maxScroll : 0;
                    scrollProgress.style.transform = `scaleX(${progress})`;
                    progressUpdateQueued = false;
                });
            };

            const initializeSiteReveals = () => {
                siteRevealObserver?.disconnect();
                siteRevealObserver = null;
                document.body.classList.remove('site-motion-ready');

                if (reduceMotion || !('IntersectionObserver' in window)
                    || document.querySelector('.about-page')
                    || (document.querySelector('.psb-videos-page') && !navigationEntry)) return;

                const revealSelector = 'main > section';
                const firstPageSection = navigationEntry
                    ? document.querySelector('main > :first-child')
                    : null;
                const excludedElements = new Set([
                    header,
                    preloader,
                    footer,
                    document.querySelector('#scroll-top'),
                    document.querySelector('.site-scroll-progress')
                ]);
                const revealElements = Array.from(document.querySelectorAll(revealSelector)).filter(element =>
                    !excludedElements.has(element)
                    && !element.hasAttribute('data-aos')
                    && !element.closest('#header, #footer, .about-intro-preloader, #scroll-top, .site-scroll-progress')
                    && (!element.closest('.psb-hero, .psb-home-events, .psb-home-notices, .psb-home-contact')
                        || element === firstPageSection)
                );

                if (!revealElements.length) return;

                document.body.classList.add('site-motion-ready');
                siteRevealObserver = new IntersectionObserver(entries => {
                    entries.forEach(entry => {
                        if (!entry.isIntersecting) return;
                        entry.target.classList.add('is-site-visible');
                        siteRevealObserver?.unobserve(entry.target);
                    });
                }, {
                    threshold: 0.04,
                    rootMargin: '0px 0px -7% 0px'
                });

                revealElements.forEach(element => {
                    element.setAttribute('data-site-reveal', '');
                    siteRevealObserver.observe(element);
                });
            };
            window.psbRefreshPageReveals = initializeSiteReveals;

            if (!reduceMotion && !document.querySelector('.about-page')) {
                root.classList.add('site-smooth-scroll');
            }

            window.psbAddPersistentEventListener(window, 'scroll', updateScrollProgress, { passive: true });
            window.psbAddPersistentEventListener(window, 'resize', updateScrollProgress, { passive: true });
            window.psbAddPersistentEventListener(window, 'load', updateScrollProgress, { once: true });
            updateScrollProgress();

            if (header) {
                let previousScrollY = window.scrollY;
                const updateHeader = () => {
                    const currentScrollY = window.scrollY;
                    const direction = currentScrollY - previousScrollY;
                    previousScrollY = currentScrollY;
                    header.classList.toggle('is-scrolled', currentScrollY > 24);

                    if (reduceMotion || document.body.classList.contains('mobile-nav-active')
                        || (keyboardNavigation && header.contains(document.activeElement))
                        || currentScrollY < 120) {
                        header.classList.remove('is-scroll-hidden');
                        return;
                    }

                    if (direction > 3 && currentScrollY > 420) {
                        header.classList.add('is-scroll-hidden');
                    } else if (direction < -3) {
                        header.classList.remove('is-scroll-hidden');
                    }
                };

                window.psbAddPersistentEventListener(document, 'keydown', (event) => {
                    if (event.key === 'Tab') keyboardNavigation = true;
                }, true);
                window.psbAddPersistentEventListener(document, 'pointerdown', () => {
                    keyboardNavigation = false;
                }, { capture: true, passive: true });
                window.psbAddPersistentEventListener(window, 'scroll', updateHeader, { passive: true });
                updateHeader();
            }

            if (footer && !reduceMotion) {
                footer.dataset.motionReady = 'true';
                if ('IntersectionObserver' in window) {
                    const footerObserver = new IntersectionObserver((entries) => {
                        entries.forEach((entry) => {
                            entry.target.classList.toggle('is-visible', entry.isIntersecting);
                        });
                    }, { threshold: 0.12 });
                    footer.querySelectorAll('[data-about-reveal]')
                        .forEach((item) => footerObserver.observe(item));
                }

                const wordmark = footer.querySelector('.about-footer-wordmark');
                const letterMasks = wordmark
                    ? Array.from(wordmark.querySelectorAll('[data-footer-letter-trigger]'))
                    : [];
                const supportsScrollTimeline = Boolean(window.CSS?.supports?.('animation-timeline: scroll(root block)'));
                let footerMotionFrame = 0;
                let lastFooterRangeSignature = '';

                const updateFooterWordmark = () => {
                    footerMotionFrame = 0;
                    if (!wordmark || !letterMasks.length) return;

                    const viewportHeight = Math.max(window.innerHeight, 1);
                    const scrollingElement = document.scrollingElement || root;
                    const maxScroll = Math.max(scrollingElement.scrollHeight - viewportHeight, 0);
                    const wordmarkTop = wordmark.getBoundingClientRect().top + window.scrollY;
                    const rangeSignature = `${viewportHeight}:${maxScroll}:${wordmarkTop.toFixed(2)}`;
                    const sequenceStart = Math.max(0, Math.min(maxScroll, wordmarkTop - viewportHeight));
                    const sequenceSpan = Math.max(maxScroll - sequenceStart, 1);
                    const duration = sequenceSpan * .4;
                    const gap = letterMasks.length > 1
                        ? (sequenceSpan - duration) / (letterMasks.length - 1)
                        : 0;

                    if (supportsScrollTimeline && rangeSignature === lastFooterRangeSignature) return;

                    letterMasks.forEach((mask, index) => {
                        const letter = mask.querySelector('.about-footer-letter');
                        if (!letter) return;

                        const start = sequenceStart + index * gap;
                        const end = start + duration;

                        if (supportsScrollTimeline) {
                            const range = `${start}px ${end}px`;
                            mask.style.animationRange = range;
                            letter.style.animationRange = range;
                            return;
                        }

                        const progress = Math.max(0, Math.min(1, (window.scrollY - start) / duration));
                        mask.style.translate = `${(progress - 1) * 100}% ${(1 - progress) * 15}%`;
                        letter.style.translate = `${(1 - progress) * 100}% 0`;
                    });

                    lastFooterRangeSignature = rangeSignature;
                };

                const scheduleFooterWordmark = () => {
                    if (footerMotionFrame) return;
                    footerMotionFrame = window.requestAnimationFrame(updateFooterWordmark);
                };

                window.addEventListener('scroll', scheduleFooterWordmark, { passive: true });
                window.addEventListener('resize', scheduleFooterWordmark, { passive: true });
                scheduleFooterWordmark();
            }

            if (!preloader || reduceMotion) {
                initializeSiteReveals();
                return;
            }

            if (!root.classList.contains('about-intro-active')) initializeSiteReveals();

            if (root.classList.contains('psb-home-intro-active')) {
                const homepageIntroStartedAt = performance.now();
                const titleLines = Array.from(document.querySelectorAll('#psb-hero-title .psb-hero-title-line-content'));
                const fillLines = Array.from(document.querySelectorAll('[data-psb-hero-fill] .psb-hero-title-line-content'));
                const segmenter = window.Intl && typeof window.Intl.Segmenter === 'function'
                    ? new window.Intl.Segmenter(undefined, { granularity: 'grapheme' })
                    : null;
                let lastCharacterDelay = 0;
                let homepageIntroLeaving = false;

                const splitTitleLine = (line, lineIndex, trackDelay) => {
                    const text = line.textContent || '';
                    const characters = segmenter
                        ? Array.from(segmenter.segment(text), (part) => part.segment)
                        : Array.from(text);
                    const fragment = document.createDocumentFragment();
                    let word = null;

                    characters.forEach((character, characterIndex) => {
                        if (!character.trim()) {
                            if (word) {
                                fragment.append(word);
                                word = null;
                            }
                            fragment.append(document.createTextNode(character));
                            return;
                        }

                        const delay = lineIndex * 80 + characterIndex * 8;
                        if (!word) {
                            word = document.createElement('span');
                            word.className = 'psb-hero-title-word';
                        }

                        const span = document.createElement('span');
                        span.className = 'psb-hero-title-char';
                        span.setAttribute('aria-hidden', 'true');
                        span.style.animationDelay = `${delay}ms`;
                        span.textContent = character;
                        word.append(span);

                        if (trackDelay) lastCharacterDelay = Math.max(lastCharacterDelay, delay);
                    });

                    if (word) fragment.append(word);
                    line.replaceChildren(fragment);
                };

                titleLines.forEach((line, index) => splitTitleLine(line, index, true));
                fillLines.forEach((line, index) => splitTitleLine(line, index, false));

                const ctaDelay = Math.max(360, lastCharacterDelay + 180);
                root.style.setProperty('--psb-home-intro-cta-delay', `${ctaDelay}ms`);
                root.style.setProperty('--psb-home-intro-cta-secondary-delay', `${ctaDelay + 100}ms`);

                const startHomepageIntro = () => {
                    if (homepageIntroLeaving || !root.classList.contains('psb-home-intro-active')) return;
                    homepageIntroLeaving = true;

                    const preloaderHold = Math.max(0, 500 - (performance.now() - homepageIntroStartedAt));
                    window.setTimeout(() => {
                        root.classList.add('psb-home-intro-leaving');
                        window.setTimeout(() => {
                            root.classList.remove('psb-home-intro-active', 'psb-home-intro-leaving');
                            root.classList.add('psb-home-intro-playing');
                        }, 560);
                    }, preloaderHold);
                };

                if (document.readyState === 'complete') {
                    window.setTimeout(startHomepageIntro, 160);
                } else {
                    window.psbAddPersistentEventListener(window, 'load', () => {
                        window.setTimeout(startHomepageIntro, 160);
                    }, { once: true });
                }
                window.setTimeout(startHomepageIntro, 3000);
            }

            if (navigationEntry) {
                const finalStripe = navigationCurtain.lastElementChild;
                let navigationEntryFinished = false;
                let navigationEntryFallback = 0;

                const finishNavigationEntry = () => {
                    if (navigationEntryFinished) return;
                    navigationEntryFinished = true;
                    window.clearTimeout(navigationEntryFallback);
                    root.classList.remove('psb-navigation-enter', 'psb-navigation-revealing');
                };

                finalStripe.addEventListener('animationend', (event) => {
                    if (event.animationName === 'psb-navigation-stripe-reveal') {
                        finishNavigationEntry();
                    }
                }, { once: true });

                window.requestAnimationFrame(() => root.classList.add('psb-navigation-revealing'));
                navigationEntryFallback = window.setTimeout(finishNavigationEntry, 420);
            }

            let exitStarted = false;
            let exitFallback = 0;
            let initialExitTimer = 0;
            let failsafeTimer = 0;
            let exitListener = null;

            const cancelExit = () => {
                window.clearTimeout(exitFallback);
                if (exitListener) preloader.removeEventListener('animationend', exitListener);
                exitListener = null;
                exitStarted = false;
            };

            const finishExit = () => {
                cancelExit();
                root.classList.remove('about-intro-active', 'about-intro-leaving');
                updateScrollProgress();
                initializeSiteReveals();
            };

            const beginExit = () => {
                if (exitStarted || !root.classList.contains('about-intro-active')) return;
                exitStarted = true;
                root.classList.add('about-intro-leaving');
                const finalPanel = preloader.querySelector('.about-intro-panel:last-of-type');
                exitListener = (event) => {
                    if (event.target === finalPanel
                        && event.animationName === 'about-intro-panel-exit') finishExit();
                };
                preloader.addEventListener('animationend', exitListener);
                exitFallback = window.setTimeout(finishExit, 700);
            };

            const scheduleInitialExit = () => {
                initialExitTimer = window.setTimeout(beginExit, 520);
            };

            if (root.classList.contains('about-intro-active')) {
                if (document.readyState === 'complete') {
                    scheduleInitialExit();
                } else {
                    window.psbAddPersistentEventListener(window, 'load', scheduleInitialExit, { once: true });
                }
                failsafeTimer = window.setTimeout(beginExit, 1600);
            }

        })();
    </script>
    <script src="{{ asset('Frontend/assets/js/navigation.js') }}?v={{ filemtime(public_path('Frontend/assets/js/navigation.js')) }}"></script>


</body>

</html>
