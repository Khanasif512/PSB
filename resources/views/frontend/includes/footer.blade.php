<footer id="footer" class="footer position-relative text-white footer-about">
    <div class="about-footer-inner">
        <div class="about-footer-main">
            <div class="about-footer-brand" data-about-reveal>
                <p class="about-footer-kicker">Professionals. Purpose. Progress.</p>
                <h2>Collaboration<br>for <span>excellence.</span></h2>
                <p class="about-footer-description">
                    A community for professionals across Bangladesh to connect, exchange ideas, and advance professional practice.
                </p>
            </div>

            <nav class="about-footer-links" aria-label="Footer navigation" data-about-reveal>
                <p class="about-footer-label">Explore</p>
                <a href="{{ route('front.home') }}">Home</a>
                <a href="{{ route('about.details') }}">About</a>
                <a href="{{ route('event.view') }}">Events</a>
                <a href="{{ route('videos.view') }}">Videos</a>
                <a href="{{ route('blog.view') }}">Blog</a>
                <a href="{{ route('member.show') }}">Members</a>
                <a href="{{ route('course.view') }}">Training</a>
                <a href="{{ route('contact.page') }}">Contact</a>
            </nav>

            <div class="about-footer-connect" data-about-reveal>
                <p class="about-footer-label">Connect</p>
                @if ($settings?->email)
                    <a href="mailto:{{ $settings->email }}"><i class="bi bi-envelope" aria-hidden="true"></i>{{ $settings->email }}</a>
                @endif
                @if ($settings?->phone)
                    <a href="tel:{{ preg_replace('/[^0-9+]/', '', $settings->phone) }}"><i class="bi bi-telephone" aria-hidden="true"></i>{{ $settings->phone }}</a>
                @endif
                @if ($settings?->phone2)
                    <a href="tel:{{ preg_replace('/[^0-9+]/', '', $settings->phone2) }}"><i class="bi bi-telephone" aria-hidden="true"></i>{{ $settings->phone2 }}</a>
                @endif
                @if ($settings?->phone3)
                    <a href="tel:{{ preg_replace('/[^0-9+]/', '', $settings->phone3) }}"><i class="bi bi-telephone" aria-hidden="true"></i>{{ $settings->phone3 }}</a>
                @endif
                @if ($settings?->linkedin)
                    <a href="{{ $settings->linkedin }}" target="_blank" rel="noopener noreferrer"><i class="bi bi-linkedin" aria-hidden="true"></i>LinkedIn</a>
                @endif
                <a class="about-footer-message" href="{{ route('contact.page') }}">Send a message <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
                @if ($settings?->address)
                    <p class="about-footer-address"><i class="bi bi-geo-alt" aria-hidden="true"></i><span>{{ $settings->address }}</span></p>
                    <a href="https://www.google.com/maps/search/?api=1&amp;query={{ urlencode($settings->address) }}" target="_blank" rel="noopener noreferrer"><i class="bi bi-arrow-up-right" aria-hidden="true"></i>View on map</a>
                @endif
                <div class="about-footer-socials" aria-label="Social media">
                    @if ($settings?->facebook)
                        <a href="{{ $settings->facebook }}" target="_blank" rel="noopener noreferrer" aria-label="Facebook"><i class="bi bi-facebook" aria-hidden="true"></i></a>
                    @endif
                    @if ($settings?->instagram)
                        <a href="{{ $settings->instagram }}" target="_blank" rel="noopener noreferrer" aria-label="Instagram"><i class="bi bi-instagram" aria-hidden="true"></i></a>
                    @endif
                    @if ($settings?->linkedin)
                        <a href="{{ $settings->linkedin }}" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn"><i class="bi bi-linkedin" aria-hidden="true"></i></a>
                    @endif
                    @if ($settings?->twitter)
                        <a href="{{ $settings->twitter }}" target="_blank" rel="noopener noreferrer" aria-label="X"><i class="bi bi-twitter-x" aria-hidden="true"></i></a>
                    @endif
                </div>
            </div>
        </div>

        <div class="about-footer-wordmark" aria-hidden="true">
            <span class="about-footer-letter-mask" data-footer-letter-trigger><span class="about-footer-letter">P</span></span>
            <span class="about-footer-letter-mask" data-footer-letter-trigger><span class="about-footer-letter">S</span></span>
            <span class="about-footer-letter-mask" data-footer-letter-trigger><span class="about-footer-letter">B</span></span>
        </div>

        <div class="about-footer-bottom">
            <p>All rights reserved © {{ date('Y') }} <span>{{ $settings?->site_name }}</span>.</p>
            <p class="about-footer-credit">Designed &amp; Developed by <a href="https://linktechbd.com/" target="_blank" rel="noopener noreferrer">Link-up Technology</a></p>
            <a class="about-footer-top" href="#" aria-label="Back to top">Back to top <i class="bi bi-arrow-up-right" aria-hidden="true"></i></a>
        </div>
    </div>
</footer>
