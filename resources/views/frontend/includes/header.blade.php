<header id="header" class="header site-header site-header-about site-header-home">
    <div class="site-header-bar">
        <a href="{{ route('front.home') }}" class="site-brand" aria-label="{{ $settings?->site_name }} home">
            @if ($settings?->logo)
                <img src="{{ asset('Backend/settingsimage/' . $settings->logo) }}" alt="" class="site-brand-logo" fetchpriority="high">
            @endif
            <span class="site-brand-copy">
                <span class="site-brand-name">{{ $settings?->site_name }}</span>
                <span class="site-brand-tagline">Collaboration for Excellence</span>
            </span>
        </a>

        <div class="site-header-actions">
            @guest('member')
                <a href="{{ route('member.register') }}" class="site-header-cta psb-cta-roll">
                    <span class="psb-cta-roll-label">
                        <span>Join the network</span>
                        <span aria-hidden="true">Join the network</span>
                    </span>
                    <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
                </a>
            @else
                <a href="{{ route('member.show') }}" class="site-header-cta psb-cta-roll">
                    <span class="psb-cta-roll-label">
                        <span>Member area</span>
                        <span aria-hidden="true">Member area</span>
                    </span>
                    <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
                </a>
            @endguest

            <button class="mobile-nav-toggle" type="button" aria-label="Open menu" aria-controls="navmenu" aria-expanded="false">
                <i class="bi bi-list" aria-hidden="true"></i>
            </button>
        </div>
    </div>

    <nav id="navmenu" class="navmenu" aria-label="Main navigation">
        <div class="navmenu-panel">
            <p class="navmenu-eyebrow">Explore</p>
            <ul>
                <li class="navmenu-secondary"><a href="{{ route('front.home') }}" class="{{ request()->routeIs('front.home') ? 'active' : '' }}">Home</a></li>
                <li class="navmenu-desktop"><a href="{{ route('about.details') }}" class="{{ request()->routeIs('about.details') ? 'active' : '' }}">About</a></li>
                <li class="navmenu-desktop"><a href="{{ route('event.view') }}" class="{{ request()->routeIs('event.view', 'event.details') ? 'active' : '' }}">Events</a></li>
                <li class="navmenu-desktop"><a href="{{ route('videos.view') }}" class="{{ request()->routeIs('videos.view') ? 'active' : '' }}">Videos</a></li>
                <li class="navmenu-desktop"><a href="{{ route('blog.view') }}" class="{{ request()->routeIs('blog.view') ? 'active' : '' }}">Blog</a></li>
                <li class="navmenu-desktop"><a href="{{ route('member.show') }}" class="{{ request()->routeIs('member.show', 'member.details', 'member.details.legacy') ? 'active' : '' }}">Members</a></li>
                <li class="navmenu-desktop"><a href="{{ route('gallery.galleryview') }}" class="{{ request()->routeIs('gallery.galleryview') ? 'active' : '' }}">Gallery</a></li>
                <li class="navmenu-desktop"><a href="{{ route('contact.page') }}" class="{{ request()->routeIs('contact.page') ? 'active' : '' }}">Contact</a></li>
                @guest('member')
                    <li class="navmenu-secondary"><a href="{{ route('member.loginform') }}">Member login</a></li>
                @endguest
                @auth('member')
                    <li class="navmenu-account navmenu-secondary">
                        <span class="navmenu-member-name">{{ Auth::guard('member')->user()->name }}</span>
                        <form method="POST" action="{{ route('member.logout') }}">
                            @csrf
                            <button type="submit">Log out</button>
                        </form>
                    </li>
                @endauth
            </ul>

            <div class="navmenu-footer">
                @if ($settings?->email)
                    <a href="mailto:{{ $settings->email }}">{{ $settings->email }}</a>
                @endif
                <div class="navmenu-social-links" aria-label="Social media">
                    @if ($settings?->facebook)<a href="{{ $settings->facebook }}" target="_blank" rel="noopener noreferrer" aria-label="Facebook"><i class="fab fa-facebook" aria-hidden="true"></i></a>@endif
                    @if ($settings?->instagram)<a href="{{ $settings->instagram }}" target="_blank" rel="noopener noreferrer" aria-label="Instagram"><i class="bi bi-instagram" aria-hidden="true"></i></a>@endif
                    @if ($settings?->linkedin)<a href="{{ $settings->linkedin }}" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn"><i class="bi bi-linkedin" aria-hidden="true"></i></a>@endif
                    @if ($settings?->twitter)<a href="{{ $settings->twitter }}" target="_blank" rel="noopener noreferrer" aria-label="X"><i class="fab fa-x-twitter" aria-hidden="true"></i></a>@endif
                </div>
            </div>
        </div>
    </nav>
</header>
