/**
* Template Name: FlexBiz
* Template URL: https://bootstrapmade.com/flexbiz-bootstrap-business-template/
* Updated: Aug 04 2025 with Bootstrap v5.3.7
* Author: BootstrapMade.com
* License: https://bootstrapmade.com/license/
*/

(function() {
  "use strict";

  window.psbMainCleanup?.();
  const lifecycleCleanups = [];
  window.psbRegisterMainCleanup = (cleanup) => lifecycleCleanups.push(cleanup);
  window.psbMainCleanup = () => {
    lifecycleCleanups.splice(0).reverse().forEach((cleanup) => cleanup());
    window.psbMainCleanup = null;
    window.psbRegisterMainCleanup = null;
  };

  function onPageReady(callback) {
    if (document.readyState === 'complete') {
      callback();
    } else {
      window.addEventListener('load', callback, { once: true });
    }
  }

  function getDocumentTop(element) {
    let top = 0;
    let current = element;

    while (current) {
      top += current.offsetTop;
      current = current.offsetParent;
    }

    return top;
  }

  /**
   * Apply .scrolled class to the body as the page is scrolled down
   */
  function toggleScrolled() {
    const selectBody = document.querySelector('body');
    const selectHeader = document.querySelector('#header');
    if (!selectHeader.classList.contains('scroll-up-sticky') && !selectHeader.classList.contains('sticky-top') && !selectHeader.classList.contains('fixed-top')) return;
    window.scrollY > 100 ? selectBody.classList.add('scrolled') : selectBody.classList.remove('scrolled');
  }

  document.addEventListener('scroll', toggleScrolled);
  onPageReady(toggleScrolled);

  /**
   * Mobile nav toggle
   */
  const mobileNavToggleBtn = document.querySelector('.mobile-nav-toggle');
  const mobileNavToggleIcon = mobileNavToggleBtn?.querySelector('i');

  function mobileNavToogle() {
    const isOpen = document.querySelector('body').classList.toggle('mobile-nav-active');
    mobileNavToggleIcon?.classList.toggle('bi-list', !isOpen);
    mobileNavToggleIcon?.classList.toggle('bi-x', isOpen);
    mobileNavToggleBtn.setAttribute('aria-expanded', String(isOpen));
    mobileNavToggleBtn.setAttribute('aria-label', isOpen ? 'Close menu' : 'Open menu');
  }
  if (mobileNavToggleBtn) {
    mobileNavToggleBtn.addEventListener('click', mobileNavToogle);
  }

  window.addEventListener('resize', () => {
    if (window.matchMedia('(min-width: 1081px)').matches && document.body.classList.contains('mobile-nav-active')) {
      mobileNavToogle();
    }
  });

  document.addEventListener('keydown', event => {
    if (event.key === 'Escape' && document.body.classList.contains('mobile-nav-active')) {
      mobileNavToogle();
    }
  });

  /**
   * Hide mobile nav on same-page/hash links
   */
  document.querySelectorAll('#navmenu a').forEach(navmenu => {
    navmenu.addEventListener('click', () => {
      if (document.querySelector('.mobile-nav-active')) {
        mobileNavToogle();
      }
    });

  });

  /**
   * Toggle mobile nav dropdowns
   */
  document.querySelectorAll('.navmenu .toggle-dropdown').forEach(navmenu => {
    navmenu.addEventListener('click', function(e) {
      e.preventDefault();
      this.parentNode.classList.toggle('active');
      this.parentNode.nextElementSibling.classList.toggle('dropdown-active');
      e.stopImmediatePropagation();
    });
  });

  /**
   * Preloader
   */
  const preloader = document.querySelector('#preloader');
  if (preloader) {
    onPageReady(() => {
      preloader.remove();
    });
  }

  /**
   * Scroll top button
   */
  let scrollTop = document.querySelector('.scroll-top');

  function toggleScrollTop() {
    if (scrollTop) {
      window.scrollY > 100 ? scrollTop.classList.add('active') : scrollTop.classList.remove('active');
    }
  }
  scrollTop.addEventListener('click', (e) => {
    e.preventDefault();
    window.scrollTo({
      top: 0,
      behavior: 'smooth'
    });
  });

  onPageReady(toggleScrollTop);
  document.addEventListener('scroll', toggleScrollTop);

  function initPsbMemberImageFallbacks() {
    document.querySelectorAll('.psb-home-members .psb-member-card .psb-event-image').forEach((image) => {
      const card = image.closest('.psb-member-card');
      const showFallback = () => card?.classList.add('has-image-fallback');
      const checkImage = () => {
        if (image.naturalWidth <= 1) showFallback();
      };

      image.addEventListener('error', showFallback, { once: true });
      image.addEventListener('load', checkImage, { once: true });
      if (image.complete) checkImage();
    });
  }

  function initPsbCollectionCardReveal() {
    const cards = Array.from(document.querySelectorAll('[data-psb-card-reveal]'));
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

    if (!cards.length || reduceMotion.matches || !('IntersectionObserver' in window)) return;

    const observer = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (!entry.isIntersecting) return;
        entry.target.classList.add('is-collection-visible');
        observer.unobserve(entry.target);
      });
    }, { threshold: 0.12 });

    cards.forEach((card, index) => {
      card.style.setProperty('--psb-card-delay', `${(index % 3) * 90}ms`);
      observer.observe(card);
    });
  }

  function initPsbHeroScrollFill() {
    const title = document.querySelector('[data-psb-hero-scroll-fill]');
    const fill = title?.querySelector('[data-psb-hero-fill]');
    const hero = title?.closest('.psb-hero');
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

    if (!title || !fill || !hero) return;

    const heroDocumentTop = getDocumentTop(hero);
    let frame = 0;

    const updateColor = () => {
      frame = 0;
      if (reduceMotion.matches) {
        fill.style.removeProperty('clip-path');
        fill.style.removeProperty('-webkit-clip-path');
        return;
      }

      const scrollRange = Math.max(hero.offsetHeight * .75, window.innerHeight * .65, 1);
      const fillRange = scrollRange * .6;
      const fillProgress = Math.max(0, Math.min(1, (window.scrollY - heroDocumentTop) / fillRange));
      const clip = `inset(0 ${(1 - fillProgress) * 100}% 0 0)`;
      fill.style.setProperty('clip-path', clip);
      fill.style.setProperty('-webkit-clip-path', clip);
    };

    const scheduleUpdate = () => {
      if (frame) return;
      frame = window.requestAnimationFrame(updateColor);
    };

    window.addEventListener('scroll', scheduleUpdate, { passive: true });
    window.addEventListener('resize', scheduleUpdate, { passive: true });
    if (typeof reduceMotion.addEventListener === 'function') {
      reduceMotion.addEventListener('change', scheduleUpdate);
    }

    scheduleUpdate();
  }

  function initPsbHeroVisualParallax() {
    const hero = document.querySelector('.psb-homepage .psb-hero');
    const visual = hero?.querySelector('.psb-hero-visual');
    const image = visual?.querySelector('.psb-hero-logo img');
    const desktop = window.matchMedia('(min-width: 992px)');
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
    const supportsScrollTimeline = Boolean(window.CSS?.supports?.('animation-timeline: scroll(root block)'));

    if (!hero || !visual) return;

    const heroDocumentTop = getDocumentTop(hero);
    let pointerPosition = null;
    let frame = 0;

    const update = () => {
      frame = 0;
      if (reduceMotion.matches) {
        pointerPosition = null;
        visual.style.removeProperty('--psb-hero-scroll-x');
        visual.style.removeProperty('--psb-hero-scroll-offset');
        visual.style.removeProperty('--psb-hero-scroll-scale');
        visual.style.removeProperty('--psb-hero-pointer-x');
        image?.style.removeProperty('--psb-hero-image-rotation');
        image?.style.removeProperty('--psb-hero-image-offset');
        image?.style.removeProperty('--psb-hero-image-scale');
        return;
      }

      const progress = Math.max(0, Math.min(1,
        (window.scrollY - heroDocumentTop) / Math.max(window.innerHeight, 1)
      ));
      const pointerOffset = pointerPosition === null || !desktop.matches
        ? 0
        : Math.round((pointerPosition - .5) * Math.min(36, window.innerWidth * .03));

      if (!supportsScrollTimeline) {
        const offset = -Math.round(progress * Math.min(160, window.innerHeight * .16));
        const horizontalOffset = Math.round(progress * Math.min(32, window.innerWidth * .02));
        visual.style.setProperty('--psb-hero-scroll-x', `${horizontalOffset}px`);
        visual.style.setProperty('--psb-hero-scroll-offset', `${offset}px`);
        visual.style.setProperty('--psb-hero-scroll-scale', (1 + progress * .1).toFixed(3));
        image?.style.setProperty('--psb-hero-image-rotation', `${progress * 90}deg`);
        image?.style.setProperty('--psb-hero-image-offset', `${progress * 10}%`);
        image?.style.setProperty('--psb-hero-image-scale', (1 + progress * .12).toFixed(3));
      }

      visual.style.setProperty('--psb-hero-pointer-x', `${pointerOffset}px`);
    };

    const scheduleUpdate = () => {
      if (frame) return;
      frame = window.requestAnimationFrame(update);
    };

    hero.addEventListener('pointermove', (event) => {
      if (event.pointerType === 'touch' || !desktop.matches || reduceMotion.matches) return;
      const bounds = hero.getBoundingClientRect();
      pointerPosition = Math.max(0, Math.min(1, (event.clientX - bounds.left) / Math.max(bounds.width, 1)));
      scheduleUpdate();
    }, { passive: true });
    hero.addEventListener('pointerleave', () => {
      pointerPosition = null;
      scheduleUpdate();
    }, { passive: true });
    window.addEventListener('scroll', scheduleUpdate, { passive: true });
    window.addEventListener('resize', scheduleUpdate, { passive: true });
    if (typeof desktop.addEventListener === 'function') {
      desktop.addEventListener('change', scheduleUpdate);
    }
    if (typeof reduceMotion.addEventListener === 'function') {
      reduceMotion.addEventListener('change', scheduleUpdate);
    }

    scheduleUpdate();
  }

  function initPsbNoticesScrollStory() {
    const story = document.querySelector('[data-psb-notice-story]');
    const section = story?.closest('.psb-home-notices');
    const steps = story ? Array.from(story.querySelectorAll('[data-psb-notice-step]')) : [];
    const mark = story?.querySelector('[data-psb-notices-mark]');
    const markQuarters = mark ? Array.from(mark.querySelectorAll('[data-psb-mark-quarter]')) : [];
    const markWordmark = mark?.querySelector('[data-psb-mark-wordmark]');
    const desktop = window.matchMedia('(min-width: 1024px)');
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

    if (!story || !section || !steps.length) return;

    let activeIndex = -1;
    let frame = 0;

    const update = () => {
      frame = 0;

      const viewportCenter = window.innerHeight / 2;
      let nextIndex = 0;
      let nearestDistance = Infinity;

      steps.forEach((step, index) => {
        const bounds = step.getBoundingClientRect();
        const distance = Math.abs(bounds.top + bounds.height / 2 - viewportCenter);
        if (distance < nearestDistance) {
          nearestDistance = distance;
          nextIndex = index;
        }
      });
      steps.forEach((step, index) => step.classList.toggle('is-active', index === nextIndex));

      if (nextIndex !== activeIndex) {
        activeIndex = nextIndex;
        steps.forEach((step, index) => {
          if (index === activeIndex) {
            step.setAttribute('aria-current', 'step');
          } else {
            step.removeAttribute('aria-current');
          }
        });
      }

      if (!desktop.matches || reduceMotion.matches) {
        section.classList.remove('has-scroll-motion');
        if (mark) {
          mark.style.removeProperty('transform');
          markQuarters.forEach((quarter) => {
            quarter.style.removeProperty('opacity');
            quarter.style.removeProperty('transform');
          });
          markWordmark?.style.removeProperty('opacity');
        }
        return;
      }

      section.classList.add('has-scroll-motion');
      if (!mark) return;

      const storyTop = getDocumentTop(story);
      const scrollRange = Math.max(story.offsetHeight - window.innerHeight, 1);
      const progress = Math.max(0, Math.min(1, (window.scrollY - storyTop) / scrollRange));
      const angle = -18 + progress * 18;
      const scale = .925 + progress * .075;
      const reveal = (start, end) => {
        const value = Math.max(0, Math.min(1, (progress - start) / (end - start)));
        return value * value * (3 - 2 * value);
      };
      const quarterReveals = [1, reveal(.32, .39), reveal(.55, .7), reveal(.64, .82)];
      const offsets = [[0, 0], [42, 0], [0, 42], [-42, 0]];

      markQuarters.forEach((quarter, index) => {
        const quarterReveal = quarterReveals[index] ?? 0;
        const [offsetX, offsetY] = offsets[index] || [0, 0];
        quarter.style.opacity = (.14 + quarterReveal * .86).toFixed(3);
        quarter.style.transform = `translate3d(${(offsetX * (1 - quarterReveal)).toFixed(1)}px, ${(offsetY * (1 - quarterReveal)).toFixed(1)}px, 0)`;
      });

      if (markWordmark) {
        const wordReveal = reveal(.82, .9);
        markWordmark.style.opacity = (.14 + wordReveal * .86).toFixed(3);
      }

      mark.style.transform = `translate3d(0, 0, 0) rotate(${angle.toFixed(2)}deg) scale(${scale.toFixed(3)})`;
    };

    const scheduleUpdate = () => {
      if (frame) return;
      frame = window.requestAnimationFrame(update);
    };

    window.addEventListener('scroll', scheduleUpdate, { passive: true });
    window.addEventListener('resize', scheduleUpdate, { passive: true });
    if (typeof desktop.addEventListener === 'function') {
      desktop.addEventListener('change', scheduleUpdate);
    }
    if (typeof reduceMotion.addEventListener === 'function') {
      reduceMotion.addEventListener('change', scheduleUpdate);
    }

    scheduleUpdate();
  }

  function initPsbAudienceScrollStory() {
    const story = document.querySelector('[data-psb-audience-story]');
    const sectors = story ? Array.from(story.querySelectorAll('[data-psb-audience-sector]')) : [];
    const currentCount = story?.querySelector('[data-psb-audience-current]');
    const desktop = window.matchMedia('(min-width: 901px)');
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

    if (!story || !sectors.length || !currentCount) return;

    let activeIndex = -1;
    let frame = 0;

    const setActiveIndex = (index) => {
      if (index === activeIndex) return;
      activeIndex = index;
      currentCount.textContent = String(index + 1).padStart(2, '0');
      sectors.forEach((sector, sectorIndex) => {
        const isActive = sectorIndex === index;
        sector.classList.toggle('is-active', isActive);
        if (isActive) {
          sector.setAttribute('aria-current', 'true');
        } else {
          sector.removeAttribute('aria-current');
        }
      });
    };

    const clearSectorMotion = () => {
      sectors.forEach((sector) => {
        sector.style.removeProperty('transform');
        sector.style.removeProperty('opacity');
        sector.classList.remove('is-active');
        sector.removeAttribute('aria-current');
      });
      activeIndex = -1;
      currentCount.textContent = '01';
    };

    const update = () => {
      frame = 0;
      if (!story.classList.contains('is-scroll-story')) return;

      const storyTop = getDocumentTop(story);
      const scrollRange = Math.max(story.offsetHeight - window.innerHeight, 1);
      const progress = Math.max(0, Math.min(1, (window.scrollY - storyTop) / scrollRange));
      const position = progress * (sectors.length - 1);
      const radius = Math.max(112, Math.min(158, window.innerWidth * .115));

      setActiveIndex(Math.round(position));
      sectors.forEach((sector, index) => {
        const angle = (index - position) * (360 / (sectors.length * 2));
        const radians = angle * Math.PI / 180;
        const depth = Math.cos(radians);
        const y = Math.sin(radians) * radius;
        const z = depth * radius;
        const opacity = Math.pow(Math.max(0, depth), 1.25);

        sector.style.transform = `translate3d(0, calc(-50% + ${y}px), ${z}px) rotateX(${angle}deg)`;
        sector.style.opacity = String(opacity);
      });
    };

    const scheduleUpdate = () => {
      if (frame) return;
      frame = window.requestAnimationFrame(update);
    };

    const configure = () => {
      if (!desktop.matches || reduceMotion.matches) {
        story.classList.remove('is-scroll-story');
        story.style.removeProperty('height');
        clearSectorMotion();
        return;
      }

      story.classList.add('is-scroll-story');
      story.style.height = `${window.innerHeight + Math.max(sectors.length - 1, 1) * 220}px`;
      scheduleUpdate();
    };

    window.addEventListener('scroll', scheduleUpdate, { passive: true });
    window.addEventListener('resize', configure, { passive: true });
    if (typeof reduceMotion.addEventListener === 'function') {
      reduceMotion.addEventListener('change', configure);
    }

    configure();
  }

  function initPsbBangladeshParallax() {
    const frameElement = document.querySelector('[data-psb-bangladesh-frame]');
    const image = frameElement?.querySelector('[data-psb-bangladesh-image]');
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

    if (!frameElement || !image) return;

    let frame = 0;

    const update = () => {
      frame = 0;
      if (reduceMotion.matches) {
        image.style.removeProperty('--psb-bangladesh-shift');
        return;
      }

      const bounds = frameElement.getBoundingClientRect();
      const progress = Math.max(0, Math.min(1,
        (window.innerHeight - bounds.top) / Math.max(window.innerHeight + bounds.height, 1)
      ));
      const shift = (progress - .5) * 72;
      image.style.setProperty('--psb-bangladesh-shift', `${shift.toFixed(2)}px`);
    };

    const scheduleUpdate = () => {
      if (frame) return;
      frame = window.requestAnimationFrame(update);
    };

    window.addEventListener('scroll', scheduleUpdate, { passive: true });
    window.addEventListener('resize', scheduleUpdate, { passive: true });
    if (typeof reduceMotion.addEventListener === 'function') {
      reduceMotion.addEventListener('change', scheduleUpdate);
    }

    scheduleUpdate();
  }

  function initPsbContactFormMotion() {
    const form = document.querySelector('[data-psb-contact-form]');
    const fields = form ? Array.from(form.querySelectorAll('.psb-contact-field')) : [];
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

    if (!form || !fields.length || reduceMotion.matches || !('IntersectionObserver' in window)) return;

    fields.forEach((field, index) => {
      field.style.setProperty('--psb-contact-field-delay', `${index * 85}ms`);
    });

    const observer = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (!entry.isIntersecting) return;
        form.classList.add('is-contact-visible');
        observer.unobserve(entry.target);
      });
    }, { threshold: 0.12 });

    observer.observe(form);
  }

  function initPsbWhatWeDoScrollStory() {
    const story = document.querySelector('[data-psb-what-we-do-story]');
    const cards = story ? Array.from(story.querySelectorAll('[data-psb-what-we-do-card]')) : [];
    const desktop = window.matchMedia('(min-width: 1024px)');
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

    if (!story || !cards.length) return;

    let activeIndex = -1;
    let frame = 0;

    const setActiveCard = (index) => {
      if (index === activeIndex) return;
      activeIndex = index;
      cards.forEach((card, cardIndex) => {
        card.classList.toggle('is-active', cardIndex === index);
      });
    };

    const update = () => {
      frame = 0;
      if (!story.classList.contains('has-scroll-story')) return;

      const storyTop = getDocumentTop(story);
      const scrollRange = Math.max(story.offsetHeight - window.innerHeight, 1);
      const progress = Math.max(0, Math.min(1, (window.scrollY - storyTop) / scrollRange));
      const index = Math.min(cards.length - 1, Math.floor(progress * cards.length));
      setActiveCard(index);
    };

    const scheduleUpdate = () => {
      if (frame) return;
      frame = window.requestAnimationFrame(update);
    };

    const configure = () => {
      if (!desktop.matches || reduceMotion.matches) {
        story.classList.remove('has-scroll-story');
        story.style.removeProperty('height');
        cards.forEach((card) => card.classList.remove('is-active'));
        activeIndex = -1;
        return;
      }

      story.classList.add('has-scroll-story');
      story.style.height = `${window.innerHeight + cards.length * 110}px`;
      scheduleUpdate();
    };

    window.addEventListener('scroll', scheduleUpdate, { passive: true });
    window.addEventListener('resize', configure, { passive: true });
    if (typeof reduceMotion.addEventListener === 'function') {
      reduceMotion.addEventListener('change', configure);
    }

    configure();
  }

  function initPsbGalleryScrollStory() {
    const stage = document.querySelector('[data-psb-gallery-stage]');
    const galleryWindow = stage?.querySelector('[data-psb-gallery-window]');
    const track = stage?.querySelector('[data-psb-gallery-track]');
    const cards = track ? Array.from(track.querySelectorAll('[data-psb-gallery-card]')) : [];
    const visualCards = track ? Array.from(track.querySelectorAll('.psb-event-card, [data-psb-gallery-end-card]')) : [];
    const currentCount = stage?.querySelector('[data-psb-gallery-current]');
    const desktop = window.matchMedia('(min-width: 1024px)');
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

    if (!stage || !galleryWindow || !track || !cards.length) return;

    let scrollDistance = 0;
    let pageFrame = 0;
    let windowFrame = 0;
    let selectedIndex = -1;

    const updateCardFocus = () => {
      const bounds = galleryWindow.getBoundingClientRect();
      const center = bounds.left + bounds.width / 2;
      const cardDistances = cards.map((card, index) => {
        const rect = card.getBoundingClientRect();
        const cardCenter = rect.left + rect.width / 2;
        return { index, center: cardCenter, distance: Math.abs(cardCenter - center) };
      });
      const closest = cardDistances.reduce((best, item) => item.distance < best.distance ? item : best);

      cardDistances.forEach(({ index, center: cardCenter, distance }) => {
        const cardIndex = cards[index].querySelector('.psb-event-index');
        const focus = Math.max(0, 1 - distance / Math.max(bounds.width * .8, 1));
        const maxIndexOffset = bounds.width * .15;
        const indexOffset = reduceMotion.matches ? 0 : Math.max(
          -maxIndexOffset,
          Math.min(maxIndexOffset, (cardCenter - center) * .2)
        );
        cardIndex?.style.setProperty('--psb-gallery-index-opacity', (0.14 + focus * .88).toFixed(3));
        cardIndex?.style.setProperty('--psb-gallery-index-offset', `${indexOffset.toFixed(2)}px`);
      });

      if (currentCount && selectedIndex !== closest.index) {
        selectedIndex = closest.index;
        currentCount.textContent = String(selectedIndex + 1).padStart(2, '0');
      }

      const isPinned = stage.classList.contains('is-gallery-scroll-story');
      visualCards.forEach((card, index) => {
        const imageInner = card.querySelector('.psb-event-image-inner');

        if (reduceMotion.matches || !isPinned) {
          card.style.removeProperty('opacity');
          card.style.removeProperty('transform');
          imageInner?.style.removeProperty('--psb-gallery-media-offset');
          imageInner?.style.removeProperty('--psb-gallery-media-scale');
          return;
        }

        const rect = card.getBoundingClientRect();
        const relativePosition = (rect.left + rect.width / 2 - center) / Math.max(bounds.width, 1);
        const focus = Math.max(0, 1 - Math.abs(relativePosition) / .8);
        const direction = index % 2 === 0 ? -1 : 1;
        const scale = Math.min(1, .92 + focus * .073 + Math.max(0, focus - .9) * .07);
        const rotation = direction * (1 - focus) * 4;
        const verticalOffset = direction * (1 - focus) * 26.88;

        card.style.opacity = (0.4 + focus * .6).toFixed(3);
        card.style.transform = `translate3d(0, ${verticalOffset.toFixed(2)}px, 0) rotate(${rotation.toFixed(2)}deg) scale(${scale.toFixed(3)})`;

        if (!imageInner) return;

        const mediaScale = 1.027 + Math.pow(1 - focus, 1.5) * .123;
        const maxImageOffset = Math.min(bounds.width * .07, 64);
        const imageOffset = Math.max(-maxImageOffset, Math.min(maxImageOffset, -relativePosition * 80));
        imageInner.style.setProperty('--psb-gallery-media-offset', `${imageOffset.toFixed(2)}px`);
        imageInner.style.setProperty('--psb-gallery-media-scale', mediaScale.toFixed(3));
      });
    };

    const updateStory = () => {
      pageFrame = 0;
      if (!stage.classList.contains('is-gallery-scroll-story')) return;

      const stageTop = getDocumentTop(stage);
      const scrollRange = Math.max(stage.offsetHeight - window.innerHeight, 1);
      const progress = Math.max(0, Math.min(1, (window.scrollY - stageTop) / scrollRange));
      const offset = scrollDistance * progress;

      track.style.transform = `translate3d(${-offset}px, 0, 0)`;
      stage.style.setProperty('--psb-gallery-progress', String(progress));
      updateCardFocus();
    };

    const scheduleStoryUpdate = () => {
      if (pageFrame) return;
      pageFrame = window.requestAnimationFrame(updateStory);
    };

    const scheduleWindowUpdate = () => {
      if (windowFrame) return;
      windowFrame = window.requestAnimationFrame(() => {
        windowFrame = 0;
        updateCardFocus();
      });
    };

    const configure = () => {
      const canPin = desktop.matches && !reduceMotion.matches && cards.length > 1;
      const wasPinned = stage.classList.contains('is-gallery-scroll-story');

      if (!canPin) {
        stage.classList.remove('is-gallery-scroll-story');
        stage.style.removeProperty('height');
        stage.style.setProperty('--psb-gallery-progress', '0');
        track.style.removeProperty('transform');
        visualCards.forEach((card) => {
          card.style.removeProperty('transform');
          const imageInner = card.querySelector('.psb-event-image-inner');
          imageInner?.style.removeProperty('--psb-gallery-media-offset');
          imageInner?.style.removeProperty('--psb-gallery-media-scale');
        });
        scrollDistance = 0;
        selectedIndex = -1;
        updateCardFocus();
        return;
      }

      if (!wasPinned) galleryWindow.scrollLeft = 0;
      stage.classList.add('is-gallery-scroll-story');
      scrollDistance = Math.max(0, track.scrollWidth - galleryWindow.clientWidth);

      if (scrollDistance === 0) {
        stage.classList.remove('is-gallery-scroll-story');
        stage.style.removeProperty('height');
        track.style.removeProperty('transform');
        updateCardFocus();
        return;
      }

      stage.style.height = `${window.innerHeight + scrollDistance * 1.05}px`;
      scheduleStoryUpdate();
    };

    galleryWindow.addEventListener('scroll', scheduleWindowUpdate, { passive: true });
    window.addEventListener('scroll', scheduleStoryUpdate, { passive: true });
    window.addEventListener('resize', configure, { passive: true });
    if (typeof desktop.addEventListener === 'function') {
      desktop.addEventListener('change', configure);
    }
    if (typeof reduceMotion.addEventListener === 'function') {
      reduceMotion.addEventListener('change', configure);
    }

    configure();
  }

  function initPsbJoinScrollOrnament() {
    const section = document.querySelector('[data-psb-join-section]');
    const ornament = section?.querySelector('[data-psb-join-ornament]');
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

    if (!section || !ornament) return;

    let frame = 0;

    const updateRotation = () => {
      frame = 0;
      if (reduceMotion.matches) {
        ornament.style.setProperty('--psb-join-rotation', '0deg');
        return;
      }

      const sectionTop = getDocumentTop(section);
      const scrollStart = sectionTop - window.innerHeight;
      const scrollRange = Math.max(section.offsetHeight + window.innerHeight, 1);
      const progress = Math.max(0, Math.min(1, (window.scrollY - scrollStart) / scrollRange));
      const rotation = (progress - .5) * 120;

      ornament.style.setProperty('--psb-join-rotation', `${rotation}deg`);
    };

    const scheduleUpdate = () => {
      if (frame) return;
      frame = window.requestAnimationFrame(updateRotation);
    };

    window.addEventListener('scroll', scheduleUpdate, { passive: true });
    window.addEventListener('resize', scheduleUpdate, { passive: true });
    if (typeof reduceMotion.addEventListener === 'function') {
      reduceMotion.addEventListener('change', scheduleUpdate);
    }

    scheduleUpdate();
  }

  function initPsbFeaturedVideo() {
    const dialog = document.querySelector('[data-psb-video-dialog]');
    const player = dialog?.querySelector('[data-psb-video-player]');
    const closeButton = dialog?.querySelector('[data-psb-video-close]');
    const section = document.querySelector('[data-psb-film-carousel]');

    if (!dialog || !player || !closeButton || !section) return;

    const clearPlayer = () => {
      player.replaceChildren();
    };

    section.addEventListener('click', (event) => {
      const playLink = event.target.closest('[data-psb-video-play]');
      if (!playLink || !section.contains(playLink)) return;
      if (typeof dialog.showModal !== 'function') return;
      event.preventDefault();

      const title = playLink.dataset.videoTitle || 'PSB video';
      const source = playLink.dataset.embedUrl;
      let media;

      if (playLink.dataset.videoKind === 'file') {
        media = document.createElement('video');
        media.controls = true;
        media.autoplay = true;
        media.playsInline = true;
        media.src = source;
      } else {
        media = document.createElement('iframe');
        media.src = source;
        media.title = title;
        media.allow = 'autoplay; encrypted-media; picture-in-picture; fullscreen';
        media.allowFullscreen = true;
        media.referrerPolicy = 'strict-origin-when-cross-origin';
      }

      player.replaceChildren(media);
      dialog.showModal();
    });

    closeButton.addEventListener('click', () => dialog.close());
    dialog.addEventListener('click', (event) => {
      if (event.target === dialog) dialog.close();
    });
    dialog.addEventListener('close', clearPlayer);
  }

  function initPsbFeaturedFilmCarousel() {
    const section = document.querySelector('[data-psb-film-carousel]');
    if (!section) return;

    const slides = Array.from(section.querySelectorAll('[data-psb-film-video-slide]'));
    const copySlides = Array.from(section.querySelectorAll('[data-psb-film-copy-slide]'));
    const dates = Array.from(section.querySelectorAll('[data-psb-film-date]'));
    const currentCount = section.querySelector('[data-psb-film-current]');
    const previousButton = section.querySelector('[data-psb-film-previous]');
    const nextButton = section.querySelector('[data-psb-film-next]');
    const toggleButton = section.querySelector('[data-psb-film-toggle]');
    const glow = section.querySelector('[data-psb-film-glow]');
    const dialog = section.querySelector('[data-psb-video-dialog]');
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

    if (slides.length < 2) return;

    let activeIndex = Math.max(0, slides.findIndex((slide) => slide.hasAttribute('data-shown')));
    let timer = 0;
    let paused = false;
    let hovered = false;
    let focused = section.contains(document.activeElement);
    let inView = !('IntersectionObserver' in window);

    const stop = () => {
      if (!timer) return;
      window.clearTimeout(timer);
      timer = 0;
    };
    window.psbRegisterMainCleanup?.(stop);

    const canRotate = () => !paused && !hovered && !focused && inView &&
      !document.hidden && !reduceMotion.matches && !dialog?.open;

    const updateToggle = () => {
      if (!toggleButton) return;
      toggleButton.setAttribute(
        'aria-label',
        paused ? 'Resume automatic video rotation' : 'Pause automatic video rotation'
      );
      const icon = toggleButton.querySelector('i');
      icon?.classList.toggle('bi-play-fill', paused);
      icon?.classList.toggle('bi-pause-fill', !paused);
    };

    const schedule = () => {
      stop();
      if (!canRotate()) return;
      timer = window.setTimeout(() => {
        showSlide((activeIndex + 1) % slides.length);
        schedule();
      }, 7200);
    };

    const showSlide = (index) => {
      activeIndex = (index + slides.length) % slides.length;
      slides.forEach((slide, slideIndex) => {
        const active = slideIndex === activeIndex;
        slide.toggleAttribute('data-shown', active);
        slide.toggleAttribute('inert', !active);
        slide.setAttribute('aria-hidden', String(!active));
      });
      copySlides.forEach((slide, slideIndex) => {
        const active = slideIndex === activeIndex;
        slide.toggleAttribute('data-shown', active);
        slide.toggleAttribute('inert', !active);
        slide.setAttribute('aria-hidden', String(!active));
      });
      dates.forEach((date, dateIndex) => {
        const active = dateIndex === activeIndex;
        date.toggleAttribute('data-shown', active);
        date.setAttribute('aria-hidden', String(!active));
      });
      if (currentCount) currentCount.textContent = String(activeIndex + 1).padStart(2, '0');
      if (glow) {
        const poster = slides[activeIndex].dataset.poster;
        glow.style.backgroundImage = poster ? `url("${poster}")` : 'none';
      }
    };

    const resetRotation = () => {
      updateToggle();
      schedule();
    };

    previousButton?.addEventListener('click', () => {
      showSlide(activeIndex - 1);
      resetRotation();
    });
    nextButton?.addEventListener('click', () => {
      showSlide(activeIndex + 1);
      resetRotation();
    });
    toggleButton?.addEventListener('click', () => {
      paused = !paused;
      if (!paused && document.activeElement === toggleButton) focused = false;
      resetRotation();
    });

    section.addEventListener('pointerenter', () => {
      hovered = true;
      schedule();
    });
    section.addEventListener('pointerleave', () => {
      hovered = false;
      schedule();
    });
    section.addEventListener('focusin', () => {
      focused = true;
      schedule();
    });
    section.addEventListener('focusout', () => {
      window.setTimeout(() => {
        focused = section.contains(document.activeElement);
        schedule();
      }, 0);
    });
    document.addEventListener('visibilitychange', schedule);
    dialog?.addEventListener('close', schedule);

    if (typeof IntersectionObserver !== 'undefined') {
      const observer = new IntersectionObserver((entries) => {
        inView = entries.some((entry) => entry.isIntersecting);
        schedule();
      }, { threshold: 0.15 });
      observer.observe(section);
    }

    if (typeof reduceMotion.addEventListener === 'function') {
      reduceMotion.addEventListener('change', schedule);
    }

    updateToggle();
    schedule();
  }

  function initPsbFeaturedFilmMotion() {
    const section = document.querySelector('.psb-home-featured-film');
    const screen = section?.querySelector('[data-psb-film-screen]');
    const lights = section?.querySelector('[data-psb-film-lights]');
    const glow = section?.querySelector('.psb-film-glow');
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

    if (!section || !screen || !lights) return;

    let frame = 0;
    const clamp = (value) => Math.max(0, Math.min(1, value));

    const update = () => {
      frame = 0;
      if (reduceMotion.matches) {
        screen.style.removeProperty('transform');
        lights.style.removeProperty('opacity');
        glow?.style.removeProperty('opacity');
        return;
      }

      const bounds = section.getBoundingClientRect();
      const viewportHeight = Math.max(window.innerHeight, 1);
      const entry = clamp((viewportHeight * .95 - bounds.top) / (viewportHeight * .63));
      const exit = clamp(bounds.bottom / (viewportHeight * .5));
      const lightStrength = entry ** 3 * exit;

      screen.style.transform = `translate3d(0, ${(1 - entry) * 6}%, 0) scale(${(.88 + entry * .12).toFixed(4)})`;
      lights.style.opacity = String((.08 + lightStrength * .72).toFixed(3));
      if (glow) glow.style.opacity = String((.08 + lightStrength * .78).toFixed(3));
    };

    const scheduleUpdate = () => {
      if (frame) return;
      frame = window.requestAnimationFrame(update);
    };

    window.addEventListener('scroll', scheduleUpdate, { passive: true });
    window.addEventListener('resize', scheduleUpdate, { passive: true });
    if (typeof reduceMotion.addEventListener === 'function') {
      reduceMotion.addEventListener('change', scheduleUpdate);
    }

    scheduleUpdate();
  }

  function initPsbFilmStillCycle() {
    const groups = Array.from(document.querySelectorAll('[data-psb-film-stills]'));
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

    if (!groups.length) return;

    groups.forEach((group) => {
      const stills = Array.from(group.querySelectorAll('[data-psb-film-still]'));
      if (stills.length < 2) return;

      let activeIndex = Math.max(0, stills.findIndex((still) => still.hasAttribute('data-shown')));
      let timer = 0;

      const showStill = (index) => {
        activeIndex = index;
        stills.forEach((still, stillIndex) => {
          still.toggleAttribute('data-shown', stillIndex === activeIndex);
        });
      };

      const stop = () => {
        if (!timer) return;
        window.clearInterval(timer);
        timer = 0;
      };
      window.psbRegisterMainCleanup?.(stop);

      const start = () => {
        if (timer || reduceMotion.matches || document.hidden) return;
        timer = window.setInterval(() => {
          if (group.closest('[data-psb-film-video-slide]')?.hasAttribute('data-shown') === false) return;
          showStill((activeIndex + 1) % stills.length);
        }, 5600);
      };

      const syncMotionPreference = () => {
        if (reduceMotion.matches) {
          stop();
          showStill(0);
        } else {
          start();
        }
      };

      document.addEventListener('visibilitychange', () => {
        if (document.hidden) {
          stop();
        } else {
          start();
        }
      });

      if (typeof reduceMotion.addEventListener === 'function') {
        reduceMotion.addEventListener('change', syncMotionPreference);
      }

      syncMotionPreference();
    });
  }

  initPsbMemberImageFallbacks();
  initPsbCollectionCardReveal();
  initPsbHeroScrollFill();
  initPsbHeroVisualParallax();
  initPsbNoticesScrollStory();
  initPsbAudienceScrollStory();
  initPsbBangladeshParallax();
  initPsbContactFormMotion();
  initPsbWhatWeDoScrollStory();
  initPsbGalleryScrollStory();
  initPsbJoinScrollOrnament();
  initPsbFeaturedFilmMotion();
  initPsbFeaturedFilmCarousel();
  initPsbFilmStillCycle();
  initPsbFeaturedVideo();

  /**
   * Keep the leadership artwork and current message in sync with vertical scrolling.
   */
  function initPsbLeadershipStory() {
    const story = document.querySelector('[data-psb-leadership-story]');
    const items = story ? Array.from(story.querySelectorAll('[data-psb-leadership-item]')) : [];
    const currentCount = story?.querySelector('[data-psb-leadership-current]');
    const progress = story?.querySelector('[data-psb-leadership-progress]');
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

    if (!story || !items.length || reduceMotion.matches || !('IntersectionObserver' in window)) return;

    story.classList.add('has-leadership-motion');

    const setActiveItem = (index) => {
      story.dataset.activeIndex = String(index);
      if (currentCount) currentCount.textContent = String(index + 1).padStart(2, '0');
      if (progress) {
        progress.style.setProperty('--psb-leadership-progress', String((index + 1) / items.length));
      }

      items.forEach((item, itemIndex) => {
        item.classList.toggle('is-active', itemIndex === index);
      });
    };

    setActiveItem(0);

    let observer;
    const observeLeadershipItems = () => {
      observer?.disconnect();
      const topInset = Math.round(window.innerHeight * .34);
      const bottomInset = Math.round(window.innerHeight * .38);
      observer = new IntersectionObserver((entries) => {
        const activeEntry = entries
          .filter((entry) => entry.isIntersecting)
          .sort((first, second) => second.intersectionRatio - first.intersectionRatio)[0];

        if (activeEntry) setActiveItem(items.indexOf(activeEntry.target));
      }, {
        rootMargin: `-${topInset}px 0px -${bottomInset}px 0px`,
        threshold: [0.05, 0.2, 0.4, 0.6]
      });

      items.forEach((item) => observer.observe(item));
    };

    observeLeadershipItems();
    window.addEventListener('resize', observeLeadershipItems, { passive: true });
  }

  initPsbLeadershipStory();

  /**
   * Animation on scroll function and init
   */
  function aosInit() {
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (window.psbAosInitialized) {
      AOS.refreshHard();
      return;
    }

    AOS.init({
      disable: reduceMotion,
      duration: reduceMotion ? 0 : 400,
      easing: 'ease-out-cubic',
      offset: 48,
      once: true,
      mirror: false
    });
    window.psbAosInitialized = true;
  }
  onPageReady(aosInit);

  /**
   * Initiate glightbox
   */
  const glightbox = GLightbox({
    selector: '.glightbox'
  });
  window.psbRegisterMainCleanup?.(() => glightbox.destroy());

  /**
   * Initiate Pure Counter
   */
  new PureCounter();

  /**
   * Animate the skills items on reveal
   */
  let skillsAnimation = document.querySelectorAll('.skills-animation');
  skillsAnimation.forEach((item) => {
    new Waypoint({
      element: item,
      offset: '80%',
      handler: function(direction) {
        let progress = item.querySelectorAll('.progress .progress-bar');
        progress.forEach(el => {
          el.style.width = el.getAttribute('aria-valuenow') + '%';
        });
      }
    });
  });

  /**
   * Init isotope layout and filters
   */
  document.querySelectorAll('.isotope-layout').forEach(function(isotopeItem) {
    let layout = isotopeItem.getAttribute('data-layout') ?? 'masonry';
    let filter = isotopeItem.getAttribute('data-default-filter') ?? '*';
    let sort = isotopeItem.getAttribute('data-sort') ?? 'original-order';

    let initIsotope;
    imagesLoaded(isotopeItem.querySelector('.isotope-container'), function() {
      initIsotope = new Isotope(isotopeItem.querySelector('.isotope-container'), {
        itemSelector: '.isotope-item',
        layoutMode: layout,
        filter: filter,
        sortBy: sort
      });
    });

    isotopeItem.querySelectorAll('.isotope-filters li').forEach(function(filters) {
      filters.addEventListener('click', function() {
        isotopeItem.querySelector('.isotope-filters .filter-active').classList.remove('filter-active');
        this.classList.add('filter-active');
        initIsotope.arrange({
          filter: this.getAttribute('data-filter')
        });
        if (typeof aosInit === 'function') {
          aosInit();
        }
      }, false);
    });

  });

  /**
   * Init swiper sliders
   */
  function initSwiper() {
    document.querySelectorAll(".init-swiper").forEach(function(swiperElement) {
      let config = JSON.parse(
        swiperElement.querySelector(".swiper-config").innerHTML.trim()
      );

      if (swiperElement.classList.contains("swiper-tab")) {
        initSwiperWithCustomPagination(swiperElement, config);
      } else {
        new Swiper(swiperElement, config);
      }
    });
  }

  onPageReady(initSwiper);

  /*
   * Pricing Toggle
   */

  const pricingContainers = document.querySelectorAll('.pricing-toggle-container');

  pricingContainers.forEach(function(container) {
    const pricingSwitch = container.querySelector('.pricing-toggle input[type="checkbox"]');
    const monthlyText = container.querySelector('.monthly');
    const yearlyText = container.querySelector('.yearly');

    pricingSwitch.addEventListener('change', function() {
      const pricingItems = container.querySelectorAll('.pricing-item');

      if (this.checked) {
        monthlyText.classList.remove('active');
        yearlyText.classList.add('active');
        pricingItems.forEach(item => {
          item.classList.add('yearly-active');
        });
      } else {
        monthlyText.classList.add('active');
        yearlyText.classList.remove('active');
        pricingItems.forEach(item => {
          item.classList.remove('yearly-active');
        });
      }
    });
  });

  /**
   * Frequently Asked Questions Toggle
   */
  document.querySelectorAll('.faq-item h3, .faq-item .faq-toggle, .faq-item .faq-header').forEach((faqItem) => {
    faqItem.addEventListener('click', () => {
      faqItem.parentNode.classList.toggle('faq-active');
    });
  });

  /**
   * Correct scrolling position upon page load for URLs containing hash links.
   */
  onPageReady(function() {
    if (window.location.hash) {
      if (document.querySelector(window.location.hash)) {
        setTimeout(() => {
          let section = document.querySelector(window.location.hash);
          let scrollMarginTop = getComputedStyle(section).scrollMarginTop;
          window.scrollTo({
            top: section.offsetTop - parseInt(scrollMarginTop),
            behavior: 'smooth'
          });
        }, 100);
      }
    }
  });

  /**
   * Navmenu Scrollspy
   */
  let navmenulinks = document.querySelectorAll('.navmenu a');

  function navmenuScrollspy() {
    navmenulinks.forEach(navmenulink => {
      if (!navmenulink.hash) return;
      let section = document.getElementById(decodeURIComponent(navmenulink.hash.slice(1)));
      if (!section) return;
      let position = window.scrollY + 200;
      if (position >= section.offsetTop && position <= (section.offsetTop + section.offsetHeight)) {
        document.querySelectorAll('.navmenu a.active').forEach(link => link.classList.remove('active'));
        navmenulink.classList.add('active');
      } else {
        navmenulink.classList.remove('active');
      }
    })
  }
  onPageReady(navmenuScrollspy);
  document.addEventListener('scroll', navmenuScrollspy);

})();