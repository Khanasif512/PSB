@extends('frontend.layouts.main')

@section('content')
    @php
        $contactTopics = [
            'General enquiry',
            'Membership',
            'Partnership & sponsorship',
            'Events',
            'Media & stories',
        ];
        $contactMapUrl = $settings?->map;

        if (is_string($contactMapUrl)) {
            $contactMapMarkup = str_replace('\\', '', $contactMapUrl);
            $urlStart = strpos($contactMapMarkup, 'https://');

            if ($urlStart === false) {
                $contactMapUrl = null;
            } else {
                $contactMapUrl = substr($contactMapMarkup, $urlStart);
                $contactMapUrl = substr($contactMapUrl, 0, strcspn($contactMapUrl, "\"' <>"));
                $contactMapUrl = html_entity_decode($contactMapUrl, ENT_QUOTES | ENT_HTML5);
            }
        }

        $contactMapScheme = is_string($contactMapUrl) ? parse_url($contactMapUrl, PHP_URL_SCHEME) : null;
        $contactMapHost = is_string($contactMapUrl) ? parse_url($contactMapUrl, PHP_URL_HOST) : null;
        if (
            $contactMapScheme !== 'https'
            || !in_array(strtolower((string) $contactMapHost), ['google.com', 'www.google.com', 'maps.google.com'], true)
        ) {
            $contactMapUrl = null;
        }
    @endphp

    <main class="psb-contact-page">
        @include('frontend.includes.message')

        <section class="psb-contact-hero" aria-labelledby="psb-contact-title">
            <div class="psb-contact-hero-inner">
                <nav class="psb-contact-breadcrumb" aria-label="Breadcrumb">
                    <a href="{{ route('front.home') }}">Home</a>
                    <span aria-hidden="true"></span>
                    <span aria-current="page">Contact</span>
                </nav>

                <div class="psb-contact-hero-grid">
                    <div class="psb-contact-hero-copy">
                        <p class="psb-contact-eyebrow"><span aria-hidden="true"></span>Write to the team</p>
                        <h1 id="psb-contact-title">Contact<span>.</span></h1>
                        <p class="psb-contact-hero-description">
                            Membership, partnerships, events or a story to share — the PSB team reads every message.
                        </p>
                        <a class="psb-contact-hero-link" href="#contact-message">
                            Say hello <i class="bi bi-arrow-down-right" aria-hidden="true"></i>
                        </a>
                    </div>

                    <div class="psb-contact-hero-art" aria-hidden="true">
                        <span class="psb-contact-orbit psb-contact-orbit-one"></span>
                        <span class="psb-contact-orbit psb-contact-orbit-two"></span>
                        <span class="psb-contact-diamond psb-contact-diamond-top"></span>
                        <span class="psb-contact-diamond psb-contact-diamond-left"></span>
                        <span class="psb-contact-diamond psb-contact-diamond-right"></span>
                        <span class="psb-contact-diamond psb-contact-diamond-bottom"></span>
                        <span class="psb-contact-hero-mark">
                            @if ($settings?->logo)
                                <img src="{{ asset('Backend/settingsimage/' . $settings->logo) }}" alt="">
                            @else
                                <span>PSB</span>
                            @endif
                        </span>
                        <span class="psb-contact-art-caption">Professionals Society of Bangladesh</span>
                    </div>
                </div>

                <div class="psb-contact-hero-foot">
                    <span>Professionals. Purpose. Progress.</span>
                    <span>Dhaka, Bangladesh <i class="bi bi-arrow-down-right" aria-hidden="true"></i></span>
                </div>
            </div>
        </section>

        <section class="psb-contact-section" id="contact-message" aria-labelledby="psb-contact-section-title">
            <div class="psb-contact-shell">
                <header class="psb-contact-section-heading">
                    <div>
                        <p class="psb-contact-eyebrow"><span aria-hidden="true"></span>Write to the team</p>
                        <h2 id="psb-contact-section-title">Say hello,<br><span>get a pass.</span></h2>
                    </div>
                    <p>
                        We’ll get your message to the right person and create your guest pass along the way.
                        Tell us what you have in mind.
                    </p>
                </header>

                <div class="psb-contact-layout">
                    <aside class="psb-contact-sidebar" aria-label="Contact details">
                        <div class="psb-contact-pass-wrap">
                            <button class="psb-contact-pass" type="button" data-contact-pass aria-pressed="false"
                                aria-label="Turn the PSB guest pass over">
                                <span class="psb-contact-pass-inner">
                                    <span class="psb-contact-pass-face psb-contact-pass-front">
                                        <span class="psb-pass-topline">
                                            @if ($settings?->logo)
                                                <img src="{{ asset('Backend/settingsimage/' . $settings->logo) }}" alt="">
                                            @else
                                                <span class="psb-pass-monogram">PSB</span>
                                            @endif
                                            <span>
                                                <strong>Professionals Society</strong>
                                                <small>of Bangladesh</small>
                                            </span>
                                            <span class="psb-pass-year">PSB · {{ date('Y') }}</span>
                                        </span>
                                        <span class="psb-pass-rule"></span>
                                        <span class="psb-pass-guest">
                                            <span>
                                                <small>Guest pass</small>
                                                <strong data-contact-pass-name>{{ old('name') ?: 'Your name' }}</strong>
                                            </span>
                                            <span class="psb-pass-stamp" aria-hidden="true"><i class="bi bi-arrow-up-right"></i></span>
                                        </span>
                                        <span class="psb-pass-bottomline">
                                            <span>One network. Every profession.</span>
                                            <span>Tap to turn</span>
                                        </span>
                                    </span>
                                    <span class="psb-contact-pass-face psb-contact-pass-back">
                                        <span class="psb-pass-back-mark" aria-hidden="true"></span>
                                        <strong>Room for every voice.</strong>
                                        <span>Connect · Exchange · Advance</span>
                                        <small>Professionals Society of Bangladesh</small>
                                    </span>
                                </span>
                            </button>
                            <p class="psb-contact-pass-hint">
                                <i class="bi bi-hand-index-thumb" aria-hidden="true"></i>
                                Tap to turn it over
                            </p>
                        </div>

                        <div class="psb-contact-details">
                            <h3>Reach the desk</h3>
                            @if ($settings?->email)
                                <a class="psb-contact-detail" href="mailto:{{ $settings->email }}">
                                    <span class="psb-contact-detail-icon"><i class="bi bi-envelope" aria-hidden="true"></i></span>
                                    <span><small>Email</small><strong>{{ $settings->email }}</strong></span>
                                </a>
                            @endif
                            @foreach ([$settings?->phone, $settings?->phone2, $settings?->phone3] as $phone)
                                @if ($phone)
                                    <a class="psb-contact-detail" href="tel:{{ preg_replace('/[^0-9+]/', '', $phone) }}">
                                        <span class="psb-contact-detail-icon"><i class="bi bi-telephone" aria-hidden="true"></i></span>
                                        <span><small>Phone</small><strong>{{ $phone }}</strong></span>
                                    </a>
                                @endif
                            @endforeach
                            @if ($settings?->address)
                                <div class="psb-contact-detail psb-contact-address">
                                    <span class="psb-contact-detail-icon"><i class="bi bi-geo-alt" aria-hidden="true"></i></span>
                                    <span><small>Visit</small><strong>{{ $settings->address }}</strong></span>
                                </div>
                            @endif
                        </div>

                        @if ($contactMapUrl)
                            <div class="psb-contact-map">
                                <iframe src="{{ $contactMapUrl }}" title="Map showing the PSB office location"
                                    loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
                                @if ($settings?->address)
                                    <a href="https://www.google.com/maps/search/?api=1&amp;query={{ urlencode($settings->address) }}"
                                        target="_blank" rel="noopener noreferrer">
                                        Open directions <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
                                    </a>
                                @endif
                            </div>
                        @endif
                    </aside>

                    <div class="psb-contact-desk" data-contact-desk>
                        <header class="psb-contact-desk-header">
                            <span class="psb-contact-desk-mark" aria-hidden="true"><i class="bi bi-chat-dots"></i></span>
                            <span>
                                <strong>PSB message desk</strong>
                                <small>Direct to the team</small>
                            </span>
                            <span class="psb-contact-online"><i aria-hidden="true"></i>Here to help</span>
                        </header>

                        <div class="psb-contact-conversation" data-contact-log role="log" aria-live="polite" aria-relevant="additions">
                            <p class="psb-contact-bubble psb-contact-bubble-team">
                                Hello! Welcome to the PSB desk. I’ll help get your message to the right person.
                                First, what’s your name?
                            </p>
                        </div>

                        <form class="psb-contact-form" data-contact-form action="{{ route('contact.store') }}" method="post">
                            @csrf

                            <div class="psb-contact-step" data-contact-step data-question="What’s your name?" data-answer="name">
                                <label for="contact-name">What should we call you?</label>
                                <input id="contact-name" name="name" type="text" autocomplete="name" maxlength="255"
                                    value="{{ old('name') }}" required @if ($errors->has('name')) aria-invalid="true" @endif>
                                @error('name')<span class="psb-contact-error">{{ $message }}</span>@enderror
                            </div>

                            <div class="psb-contact-step" data-contact-step data-question="Where can the team reply?" data-answer="email">
                                <label for="contact-email">What’s your email?</label>
                                <input id="contact-email" name="email" type="email" autocomplete="email" maxlength="255"
                                    value="{{ old('email') }}" required @if ($errors->has('email')) aria-invalid="true" @endif>
                                @error('email')<span class="psb-contact-error">{{ $message }}</span>@enderror
                            </div>

                            <div class="psb-contact-step" data-contact-step data-question="Would you like to add a phone number? It’s optional." data-answer="phone">
                                <label for="contact-phone">Add a phone number <span>(optional)</span></label>
                                <input id="contact-phone" name="phone" type="tel" autocomplete="tel" maxlength="255"
                                    value="{{ old('phone') }}">
                                @error('phone')<span class="psb-contact-error">{{ $message }}</span>@enderror
                            </div>

                            <div class="psb-contact-step" data-contact-step data-question="How can the PSB team help?" data-answer="message">
                                <label for="contact-message-text">How can we help?</label>
                                <textarea id="contact-message-text" name="message" rows="5" maxlength="5000" required
                                    @if ($errors->has('message')) aria-invalid="true" @endif>{{ old('message') }}</textarea>
                                <span class="psb-contact-field-note">Share as much detail as you like.</span>
                                @error('message')<span class="psb-contact-error">{{ $message }}</span>@enderror
                            </div>

                            <fieldset class="psb-contact-step psb-contact-topic-step" data-contact-step
                                data-question="What would you like to talk to the team about?" data-answer="subject">
                                <legend>What would you like to talk about?</legend>
                                <div class="psb-contact-topic-list">
                                    @foreach ($contactTopics as $topic)
                                        <label class="psb-contact-topic">
                                            <input type="radio" name="subject" value="{{ $topic }}"
                                                @checked(old('subject') === $topic) required>
                                            <span>{{ $topic }}</span>
                                        </label>
                                    @endforeach
                                </div>
                                @error('subject')<span class="psb-contact-error">{{ $message }}</span>@enderror
                            </fieldset>

                            <div class="psb-contact-form-actions">
                                <button class="psb-contact-back" type="button" data-contact-back hidden>
                                    <i class="bi bi-arrow-left" aria-hidden="true"></i> Back
                                </button>
                                <div class="psb-contact-action-spacer"></div>
                                <button class="psb-contact-skip" type="button" data-contact-skip hidden>Skip phone</button>
                                <button class="psb-contact-next" type="button" data-contact-next>
                                    Continue <i class="bi bi-arrow-right" aria-hidden="true"></i>
                                </button>
                                <button class="psb-contact-submit" type="submit" data-contact-submit>
                                    Send to the team <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
                                </button>
                            </div>
                            <p class="psb-contact-form-note">
                                By sending this message, you agree that the PSB team may contact you about your enquiry.
                            </p>
                        </form>
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection

@push('js')
    <script>
        (() => {
            const form = document.querySelector('[data-contact-form]');
            const pass = document.querySelector('[data-contact-pass]');
            const passName = document.querySelector('[data-contact-pass-name]');

            if (form) {
                const steps = Array.from(form.querySelectorAll('[data-contact-step]'));
                const log = document.querySelector('[data-contact-log]');
                const backButton = form.querySelector('[data-contact-back]');
                const nextButton = form.querySelector('[data-contact-next]');
                const skipButton = form.querySelector('[data-contact-skip]');
                const submitButton = form.querySelector('[data-contact-submit]');
                const nameInput = form.querySelector('[name="name"]');
                let currentStep = 0;

                const firstError = steps.findIndex(step => step.querySelector('[aria-invalid="true"], .psb-contact-error'));
                if (firstError >= 0) currentStep = firstError;

                const appendBubble = (message, type) => {
                    if (!log) return;
                    const bubble = document.createElement('p');
                    bubble.className = `psb-contact-bubble psb-contact-bubble-${type}`;
                    bubble.textContent = message;
                    log.appendChild(bubble);
                    log.scrollTop = log.scrollHeight;
                };

                const selectedAnswer = step => {
                    const checked = step.querySelector('input[type="radio"]:checked');
                    if (checked) return checked.value;
                    const field = step.querySelector('input:not([type="radio"]), textarea');
                    return field?.value.trim() || '';
                };

                const renderStep = (index, focusField) => {
                    currentStep = index;
                    steps.forEach((step, stepIndex) => {
                        step.classList.toggle('is-current', stepIndex === index);
                    });
                    backButton.hidden = index === 0;
                    nextButton.hidden = index === steps.length - 1;
                    submitButton.hidden = index !== steps.length - 1;
                    skipButton.hidden = steps[index].dataset.answer !== 'phone';

                    if (focusField) {
                        const field = steps[index].querySelector('input:not([type="radio"]), textarea, input[type="radio"]');
                        field?.focus({ preventScroll: true });
                    }
                };

                form.classList.add('is-conversation-ready');
                renderStep(currentStep, false);

                nextButton.addEventListener('click', () => {
                    const step = steps[currentStep];
                    const field = step.querySelector('input:not([type="radio"]), textarea');
                    const radios = Array.from(step.querySelectorAll('input[type="radio"]'));

                    if (field && !field.reportValidity()) return;
                    if (radios.length && !radios.some(radio => radio.checked)) {
                        radios[0].reportValidity();
                        return;
                    }

                    const answer = selectedAnswer(step);
                    appendBubble(answer || 'I’ll skip the phone number.', 'visitor');
                    renderStep(currentStep + 1, true);
                    appendBubble(steps[currentStep].dataset.question, 'team');
                });

                backButton.addEventListener('click', () => {
                    if (currentStep > 0) renderStep(currentStep - 1, true);
                });

                skipButton.addEventListener('click', () => {
                    appendBubble('I’ll skip the phone number.', 'visitor');
                    renderStep(currentStep + 1, true);
                    appendBubble(steps[currentStep].dataset.question, 'team');
                });

                nameInput?.addEventListener('input', () => {
                    if (passName) passName.textContent = nameInput.value.trim() || 'Your name';
                });

                if (nameInput && passName) {
                    passName.textContent = nameInput.value.trim() || 'Your name';
                }
            }

            if (pass) {
                pass.addEventListener('click', () => {
                    const isFlipped = pass.classList.toggle('is-flipped');
                    pass.setAttribute('aria-pressed', String(isFlipped));
                });

                const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
                pass.addEventListener('pointermove', event => {
                    if (reduceMotion.matches || event.pointerType === 'touch' || pass.classList.contains('is-flipped')) return;
                    const bounds = pass.getBoundingClientRect();
                    const x = (event.clientX - bounds.left) / bounds.width - .5;
                    const y = (event.clientY - bounds.top) / bounds.height - .5;
                    pass.style.setProperty('--pass-tilt-x', `${(-y * 7).toFixed(2)}deg`);
                    pass.style.setProperty('--pass-tilt-y', `${(x * 9).toFixed(2)}deg`);
                });
                pass.addEventListener('pointerleave', () => {
                    pass.style.removeProperty('--pass-tilt-x');
                    pass.style.removeProperty('--pass-tilt-y');
                });
            }
        })();
    </script>
@endpush
