@extends('frontend.layouts.main')

@section('content')
    <main class="psb-members-page">
        <section class="psb-members-hero" aria-labelledby="psb-members-title">
            <div class="psb-members-shell">
                <nav class="psb-members-breadcrumb" aria-label="Breadcrumb">
                    <a href="{{ route('front.home') }}">Home</a>
                    <span aria-hidden="true"></span>
                    <span aria-current="page">Members</span>
                </nav>

                <div class="psb-members-hero-grid">
                    <div class="psb-members-hero-copy">
                        <p class="psb-members-eyebrow"><span aria-hidden="true"></span>Professionals of Bangladesh</p>
                        <h1 id="psb-members-title">MEMBERS<span>.</span></h1>
                        <p>
                            Meet professionals from across Bangladesh’s economy — and find your place in a network
                            built around connection, shared knowledge and progress.
                        </p>
                        <a class="psb-members-hero-link" href="#psb-member-directory">
                            Meet the network <i class="bi bi-arrow-down-right" aria-hidden="true"></i>
                        </a>
                    </div>

                    <div class="psb-members-hero-art" aria-hidden="true">
                        <span class="psb-members-orbit psb-members-orbit-one"></span>
                        <span class="psb-members-orbit psb-members-orbit-two"></span>
                        <span class="psb-members-orbit psb-members-orbit-three"></span>
                        <span class="psb-members-node psb-members-node-top"></span>
                        <span class="psb-members-node psb-members-node-left"></span>
                        <span class="psb-members-node psb-members-node-right"></span>
                        <span class="psb-members-node psb-members-node-bottom"></span>
                        <span class="psb-members-hero-mark">
                            @if ($settings?->logo)
                                <img src="{{ asset('Backend/settingsimage/' . $settings->logo) }}" alt="">
                            @else
                                <span>PSB</span>
                            @endif
                        </span>
                        <span class="psb-members-hero-caption">One network · many perspectives</span>
                    </div>
                </div>

                <div class="psb-members-hero-foot">
                    <span>Professionals. Purpose. Progress.</span>
                    <span>Dhaka, Bangladesh <i class="bi bi-arrow-down-right" aria-hidden="true"></i></span>
                </div>
            </div>
        </section>

        <section class="psb-members-network" aria-labelledby="psb-members-network-title">
            <div class="psb-members-shell">
                <header class="psb-members-section-heading">
                    <div>
                        <p class="psb-members-eyebrow"><span aria-hidden="true"></span>Across the community</p>
                        <h2 id="psb-members-network-title">One network.<br><span>Every profession.</span></h2>
                    </div>
                    <p>
                        Different industries. Different experiences. One shared space to learn from each other
                        and move professional practice forward.
                    </p>
                </header>

                <div class="psb-members-stats" aria-label="PSB network statistics">
                    <div class="psb-members-stat">
                        <strong>{{ number_format($totalMembers) }}</strong>
                        <span>Member profiles</span>
                    </div>
                    <div class="psb-members-stat">
                        <strong>{{ number_format($organizationCount) }}</strong>
                        <span>Organizations</span>
                    </div>
                    <div class="psb-members-stat">
                        <strong>{{ number_format($areaCount) }}</strong>
                        <span>Areas represented</span>
                    </div>
                    <a class="psb-members-stat-link" href="#psb-member-directory">
                        Find your people <i class="bi bi-arrow-down-right" aria-hidden="true"></i>
                    </a>
                </div>
            </div>
        </section>

        <section class="psb-members-paths" aria-labelledby="psb-members-paths-title">
            <div class="psb-members-shell">
                <header class="psb-members-section-heading">
                    <div>
                        <p class="psb-members-eyebrow"><span aria-hidden="true"></span>Be part of PSB</p>
                        <h2 id="psb-members-paths-title">Two ways<br><span>to connect.</span></h2>
                    </div>
                    <p>Whether you are exploring the community or ready to join, there is a clear next step.</p>
                </header>

                <div class="psb-members-path-grid">
                    <article class="psb-members-path-card">
                        <span class="psb-members-path-number">01</span>
                        <span class="psb-members-path-icon" aria-hidden="true"><i class="bi bi-people"></i></span>
                        <h3>Meet the network</h3>
                        <p>Explore member profiles, discover shared interests and see the professionals already connected through PSB.</p>
                        <a href="#psb-member-directory">Browse members <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
                    </article>
                    <article class="psb-members-path-card psb-members-path-card-primary">
                        <span class="psb-members-path-number">02</span>
                        <span class="psb-members-path-icon" aria-hidden="true"><i class="bi bi-person-plus"></i></span>
                        <h3>Join the community</h3>
                        <p>Create your member profile and take part in a community committed to professional connection and progress.</p>
                        <a href="{{ route('member.register') }}">Register your interest <i class="bi bi-arrow-up-right" aria-hidden="true"></i></a>
                    </article>
                </div>
            </div>
        </section>

        <section class="psb-members-steps" aria-labelledby="psb-members-steps-title">
            <div class="psb-members-shell">
                <header class="psb-members-section-heading">
                    <div>
                        <p class="psb-members-eyebrow"><span aria-hidden="true"></span>Getting started</p>
                        <h2 id="psb-members-steps-title">Three steps<br><span>to connect.</span></h2>
                    </div>
                    <a class="psb-members-step-cta" href="{{ route('member.register') }}">
                        Start your membership <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
                    </a>
                </header>

                <ol class="psb-members-step-list">
                    <li>
                        <span>01</span>
                        <div>
                            <h3>Explore</h3>
                            <p>Get to know the people and perspectives already in the PSB network.</p>
                        </div>
                    </li>
                    <li>
                        <span>02</span>
                        <div>
                            <h3>Register</h3>
                            <p>Share your professional profile through the PSB member registration form.</p>
                        </div>
                    </li>
                    <li>
                        <span>03</span>
                        <div>
                            <h3>Take part</h3>
                            <p>Keep learning and building relationships through the PSB community and events.</p>
                        </div>
                    </li>
                </ol>
            </div>
        </section>

        <section class="psb-members-directory" id="psb-member-directory" aria-labelledby="psb-member-directory-title">
            <div class="psb-members-shell">
                <header class="psb-members-section-heading psb-members-directory-heading">
                    <div>
                        <p class="psb-members-eyebrow"><span aria-hidden="true"></span>Member directory</p>
                        <h2 id="psb-member-directory-title">People make<br><span>the network.</span></h2>
                    </div>
                    <p>Find a member by name, organization or role, then explore their profile.</p>
                </header>

                <form class="psb-members-filter" action="{{ route('member.show') }}" method="get" role="search">
                    <label class="psb-members-search-field" for="member-search">
                        <i class="bi bi-search" aria-hidden="true"></i>
                        <span class="visually-hidden">Search member profiles</span>
                        <input id="member-search" name="q" type="search" value="{{ $search }}"
                            placeholder="Search name, organization or role" maxlength="100">
                    </label>
                    <label class="psb-members-area-field" for="member-area">
                        <span class="visually-hidden">Filter by area</span>
                        <select id="member-area" name="area">
                            <option value="">All areas</option>
                            @foreach ($areas as $area)
                                <option value="{{ $area }}" @selected($selectedArea === $area)>{{ $area }}</option>
                            @endforeach
                        </select>
                    </label>
                    <button class="psb-members-filter-submit" type="submit">
                        Search <i class="bi bi-arrow-right" aria-hidden="true"></i>
                    </button>
                    @if ($search || $selectedArea)
                        <a class="psb-members-filter-clear" href="{{ route('member.show') }}">Clear filters</a>
                    @endif
                </form>

                <p class="psb-members-results-count" aria-live="polite">
                    Showing <strong>{{ number_format($members->total()) }}</strong>
                    {{ \Illuminate\Support\Str::plural('profile', $members->total()) }}
                    @if ($search || $selectedArea)
                        <span>of {{ number_format($totalMembers) }} members</span>
                    @else
                        <span>in the PSB network</span>
                    @endif
                </p>

                @if ($members->isNotEmpty())
                    <div class="psb-members-grid">
                        @foreach ($members as $member)
                            @php
                                $profileUrl = route('member.details', $member->id);
                                $memberCode = $member->member_code ?: 'PSB-' . sprintf('%06d', $member->id);
                                $imagePath = $member->image
                                    ? 'Frontend/assets/img/memberimage/' . $member->image
                                    : null;
                                $memberImage = $imagePath && is_file(public_path($imagePath))
                                    ? $imagePath
                                    : 'Frontend/assets/img/logo.webp';
                            @endphp
                            <article class="psb-member-card">
                                <a class="psb-member-card-image" href="{{ $profileUrl }}"
                                    aria-label="View {{ $member->name }}’s profile">
                                    <img src="{{ asset($memberImage) }}" alt="" loading="lazy" decoding="async">
                                    <span class="psb-member-card-image-arrow" aria-hidden="true">
                                        <i class="bi bi-arrow-up-right"></i>
                                    </span>
                                </a>
                                <div class="psb-member-card-content">
                                    <p class="psb-member-card-code">{{ $memberCode }}</p>
                                    <h3><a href="{{ $profileUrl }}">{{ $member->name }}</a></h3>
                                    @if ($member->position)
                                        <p class="psb-member-card-position">{{ $member->position }}</p>
                                    @endif
                                    @if ($member->organization)
                                        <p class="psb-member-card-organization">
                                            <i class="bi bi-building" aria-hidden="true"></i>{{ $member->organization }}
                                        </p>
                                    @endif
                                    @if ($member->area)
                                        <p class="psb-member-card-area">
                                            <i class="bi bi-geo-alt" aria-hidden="true"></i>{{ $member->area }}
                                        </p>
                                    @endif
                                    <a class="psb-member-card-link" href="{{ $profileUrl }}">
                                        View profile <i class="bi bi-arrow-right" aria-hidden="true"></i>
                                    </a>
                                </div>
                            </article>
                        @endforeach
                    </div>

                    @if ($members->hasPages())
                        <nav class="psb-members-pagination" aria-label="Member directory pages">
                            {{ $members->links('pagination::bootstrap-5') }}
                        </nav>
                    @endif
                @else
                    <div class="psb-members-empty">
                        <span class="psb-members-empty-icon" aria-hidden="true"><i class="bi bi-person-search"></i></span>
                        <h3>No member profiles found.</h3>
                        <p>Try a different search or area, or clear the filters to see the full network.</p>
                        <a class="psb-members-outline-link" href="{{ route('member.show') }}">View all members</a>
                    </div>
                @endif
            </div>
        </section>

        <section class="psb-members-join" aria-labelledby="psb-members-join-title">
            <div class="psb-members-shell psb-members-join-inner">
                <div>
                    <p class="psb-members-eyebrow"><span aria-hidden="true"></span>Membership</p>
                    <h2 id="psb-members-join-title">Join the<br><span>community.</span></h2>
                    <p>Bring your perspective to a network that grows stronger when professionals connect.</p>
                </div>
                <a class="psb-members-join-link" href="{{ route('member.register') }}">
                    Become a PSB member <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
                </a>
            </div>
        </section>
    </main>
@endsection
