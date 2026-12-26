@extends('layouts.app')

@section('title', \App\Models\SiteSetting::getValue('seo_default_title', 'CupDate | Best Free Online Dating Website & Coffee Dates'))
@section('description', \App\Models\SiteSetting::getValue('seo_default_description', 'CupDate is the best free online dating website for coffee dates, free online talk, CupTV live video calls, and verified café reviews across 200+ cities.'))

@push('head')
<script type="application/ld+json">
{
    "@@context": "https://schema.org",
    "@@type": "FAQPage",
    "mainEntity": [
        @foreach ($faqs as $idx => $faq)
        {
            "@@type": "Question",
            "name": "{{ addslashes($faq['q']) }}",
            "acceptedAnswer": {
                "@@type": "Answer",
                "text": "{{ addslashes($faq['a']) }}"
            }
        }{{ $loop->last ? '' : ',' }}
        @endforeach
    ]
}
</script>
@endpush

@section('content')
<section class="wine-hero" aria-label="CupDate Coffee Dating Hero">
    <div class="container wine-hero-grid">
        <div class="wine-hero-copy">
            <p class="wine-hero-meta">
                Free Forever Access ($0) · <strong data-live-visitors>{{ $liveStats['active_visitors'] }}</strong> online now
            </p>
            <h1 class="wine-hero-title">Meet someone worth a second cup.</h1>
            <p class="wine-hero-lede">{{ $subheadline }}</p>
            <div class="wine-hero-actions">
                <a href="{{ auth()->check() ? route('app.discover') : route('register') }}" class="btn-butter">
                    <span>{{ auth()->check() ? 'Open free app' : 'Create your profile' }}</span>
                </a>
                <a href="{{ route('live-video.index') }}" class="btn-wine-ghost">
                    <x-icon name="video" class="cup-icon-xs" />
                    <span>Start CupTV Live Video</span>
                </a>
                <a href="#how-coffee-works" class="btn-wine-ghost">
                    <span>Try the demo</span>
                </a>
            </div>
            <small class="wine-hero-note">100% free to join and chat. For verified adults aged 18 and over across 900+ Indian &amp; global cities.</small>
        </div>

        <div class="wine-hero-art">
            <svg viewBox="0 0 440 500" role="img" aria-label="Illustration of a couple smiling over two cups of coffee at a cafe table">
                <defs><clipPath id="cupHeroArch"><path d="M0 500V220C0 98 98 0 220 0s220 98 220 220v280Z"/></clipPath></defs>
                <g clip-path="url(#cupHeroArch)">
                    <rect width="440" height="500" fill="#ffc9d6"/><circle cx="220" cy="200" r="150" fill="#ffd977"/>
                    <rect x="278" y="232" width="38" height="80" rx="18" fill="#a9694c"/>
                    <path d="M190 500c4-135 42-210 110-210s108 80 112 210Z" fill="#1f5c56"/>
                    <g transform="rotate(-9 296 196)"><ellipse cx="296" cy="196" rx="50" ry="60" fill="#bd7c5c"/><path d="M245 194c-8-50 18-76 52-76 39 0 62 26 50 76-5-23-12-33-18-38-22 13-50 15-74 6-5 7-9 18-10 32Z" fill="#17060e"/><path d="M272 200q8-8 16 0M306 200q8-8 16 0M282 224q14 14 29 0" fill="none" stroke="#17060e" stroke-width="3.5" stroke-linecap="round"/></g>
                    <path d="M68 262C58 170 96 130 146 132c52 2 82 46 72 114-5 42 6 72 22 96H48c20-22 26-48 20-80Z" fill="#2b0a18"/>
                    <rect x="126" y="250" width="32" height="64" rx="16" fill="#e3a184"/>
                    <path d="M30 500c2-120 40-202 112-202s104 82 108 202Z" fill="#d92d55"/>
                    <g transform="rotate(9 142 212)"><ellipse cx="142" cy="212" rx="48" ry="57" fill="#f1b497"/><path d="M94 210c-2-46 20-68 50-68s48 18 48 54c-28-3-48-15-57-32-7 20-21 34-41 46Z" fill="#2b0a18"/><path d="M118 216q8-8 16 0M150 216q8-8 16 0M129 237q13 13 27 0" fill="none" stroke="#2b0a18" stroke-width="3.5" stroke-linecap="round"/></g>
                    <rect y="420" width="440" height="80" fill="#8a3b2e"/><rect y="414" width="440" height="12" fill="#b9573f"/>
                    <path d="M176 366C150 320 228 290 208 234s8-64 12-84M264 366c26-46-52-76-32-132s-8-64-12-84" fill="none" stroke="#fff" stroke-width="4" stroke-linecap="round"/>
                    <path d="M220 150c-19-14-44-28-44-46 0-23 35-27 44-5 9-22 44-18 44 5 0 18-25 32-44 46Z" fill="#d92d55"/>
                    <path d="M148 376h56v16c0 18-12 28-28 28s-28-10-28-28ZM236 376h56v16c0 18-12 28-28 28s-28-10-28-28Z" fill="#fff"/>
                    <path d="M149 384c-18 0-16 24 4 22M291 384c18 0 16 24-4 22" fill="none" stroke="#fff" stroke-width="7"/>
                    <ellipse cx="148" cy="410" rx="17" ry="11" fill="#f1b497"/><ellipse cx="292" cy="410" rx="17" ry="11" fill="#bd7c5c"/>
                </g>
            </svg>
            <div class="wine-hero-bubble">Coffee on Saturday?</div>
        </div>
    </div>
</section>

<section class="wine-split-section" id="how-coffee-works">
    <div class="container wine-split-grid">
        <div>
            <h2 class="section-title">From a like to a latte</h2>
            <ol class="wine-steps">
                <li><strong>Make your profile</strong>Add your city, coffee preference, and what you’re looking for in under a minute.</li>
                <li><strong>Connect over chat or CupTV</strong>Message freely or start a quick encrypted video hello with zero paywalls.</li>
                <li><strong>Plan the coffee</strong>Pick a bright daytime café from our Google Maps city guides and meet comfortably.</li>
            </ol>
        </div>
        <div class="wine-demo-phone" data-wine-demo>
            <div class="wine-demo-tabs" role="tablist" aria-label="Interactive CupDate Demo">
                <button type="button" role="tab" aria-selected="true" data-demo-tab="Discover">Discover</button>
                <button type="button" role="tab" aria-selected="false" data-demo-tab="Matches">Matches</button>
                <button type="button" role="tab" aria-selected="false" data-demo-tab="Chat">Chat</button>
            </div>
            <div class="wine-demo-view" data-demo-view></div>
        </div>
    </div>
</section>

<section class="wine-blush-safe">
    <div class="container">
        <h2 class="section-title">Your comfort comes first</h2>
        <div class="cards-grid-3 mt-20">
            <div><h3>Verified profiles</h3><p>Mandatory 18+ age check and active profile screening keep conversations genuine.</p></div>
            <div><h3>You control the chat</h3><p>Anti-nudity and anti-spam protection plus one-tap block and report tools.</p></div>
            <div><h3>Safer first dates</h3><p>Meet in busy daytime cafés listed with Google Maps and never share private financial details.</p></div>
        </div>
    </div>
</section>

<section class="section-cream wm-bento02-section" aria-label="Real-Time CupDate Activity Bento">
    <div class="container">
        <div class="section-heading">
            <span class="eyebrow-text">LIVE ON CUPDATE · REAL-TIME ACTIVITY</span>
            <h2 class="section-title">Real-Time Users, Safe Video &amp; Local Coffee Meetups</h2>
        </div>

        <div class="wm-bento02-grid">
            <article class="wm-bento-card wm-span-2 wm-bento-metrics">
                <div class="wm-metrics-head">
                    <div>
                        <span class="wm-label">Live Community Activity</span>
                        <div class="wm-big-metric">
                            <span data-live-visitors>{{ $liveStats['active_visitors'] }}</span>
                            <small>active visitors right now</small>
                        </div>
                    </div>
                    <div class="wm-live-pills">
                        <span><strong data-live-members>{{ $liveStats['online_members'] }}</strong> Members Online</span>
                        <span><strong data-live-video-active>{{ $liveStats['live_video_active'] }}</strong> In CupTV</span>
                    </div>
                </div>

                <div class="wm-bar-chart" aria-hidden="true">
                    @foreach ([38, 62, 48, 84, 58, 76, 44, 68, 54, 88, 60, 74] as $idx => $h)
                        <div class="wm-bar" style="--h: {{ $h }}%; --d: {{ $idx * 0.08 }}s;"></div>
                    @endforeach
                </div>

                <div class="wm-card-copy">
                    <h3>Real-Time Discovery &amp; Free Chat</h3>
                    <p>Live counts update directly from CupDate's session tracker with zero fake bots or paywalled matches.</p>
                </div>
            </article>

            <article class="wm-bento-card wm-bento-safety">
                <div class="wm-card-copy">
                    <h3>Safety &amp; Moderation</h3>
                    <p>Built for respectful, nudity-free daytime meetups and encrypted video calls.</p>
                </div>

                <div class="wm-status-panel">
                    <div class="wm-status-head">
                        <span>SAFETY GUARD</span>
                        <span class="wm-status-live"><i class="wm-dot"></i> Active</span>
                    </div>
                    @foreach (['Anti-Nudity Filter', 'Encrypted WebRTC', '18+ Age Verification'] as $check)
                        <div class="wm-status-row">
                            <div class="wm-status-meta">
                                <strong>{{ $check }}</strong>
                                <span>On</span>
                            </div>
                            <div class="wm-seg-bar" aria-hidden="true">
                                @for ($s = 0; $s < 10; $s++)
                                    <i style="--d: {{ $s * 0.06 }}s;"></i>
                                @endfor
                            </div>
                        </div>
                    @endforeach
                </div>
            </article>

            <article class="wm-bento-card wm-bento-photo">
                <img src="{{ asset('images/garden-terrace-couple.jpg') }}" alt="Couple walking with coffee and pastries across a sunlit garden restaurant terrace" loading="lazy" decoding="async" class="wm-card-photo">
                <div class="wm-photo-scrim"></div>
                <div class="wm-card-copy is-light">
                    <span class="wm-label-light">Daytime Restaurants &amp; Cafés</span>
                    <h3>Sunlit Meetup Spots</h3>
                    <p>Discover women-friendly coffeehouses, garden restaurants, and honest reviews.</p>
                    <a href="{{ route('cafes.index') }}" class="wm-inline-link">Browse Café Reviews →</a>
                </div>
            </article>

            <article class="wm-bento-card wm-span-2 wm-bento-cities">
                <div class="wm-city-clusters" aria-label="Featured India and USA Dating Cities">
                    <a href="{{ route('seo.city', 'dharamshala') }}" class="wm-city-chip">Dharamshala</a>
                    <a href="{{ route('seo.city', 'kangra') }}" class="wm-city-chip">Kangra</a>
                    <a href="{{ route('seo.himachal') }}" class="wm-city-chip">Himachal Pradesh</a>
                    <a href="{{ route('seo.city', 'new-delhi') }}" class="wm-city-chip">New Delhi</a>
                    <a href="{{ route('seo.city', 'kolkata') }}" class="wm-city-chip">West Bengal · Kolkata</a>
                    <a href="{{ route('seo.city', 'mumbai') }}" class="wm-city-chip">Mumbai</a>
                    <a href="{{ route('seo.city', 'bengaluru') }}" class="wm-city-chip">Bengaluru</a>
                    <a href="{{ url('/usa/new-york.html') }}" class="wm-city-chip is-usa">New York · USA</a>
                    <a href="{{ url('/usa/los-angeles.html') }}" class="wm-city-chip is-usa">Los Angeles · USA</a>
                    <a href="{{ url('/usa/austin.html') }}" class="wm-city-chip is-usa">Austin · USA</a>
                    <a href="{{ url('/usa/chicago.html') }}" class="wm-city-chip is-usa">Chicago · USA</a>
                    <a href="{{ url('/usa/friend-tv.html') }}" class="wm-city-chip is-usa">Friend TV · USA</a>
                </div>

                <div class="wm-card-copy">
                    <h3>India &amp; USA City Hubs + Online Free TV</h3>
                    <p>{{ $totalSeoCities }}+ Indian &amp; global cities plus 56 dedicated USA `.html` guides covering coffee dates, CupTV / Friend TV, and free dating alternatives.</p>
                </div>
            </article>
        </div>
    </div>
</section>

<section class="section-white">
    <div class="container">
        <div class="section-heading">
            <span class="eyebrow-text">EDITORIAL PHOTOGRAPHY · GENUINE MEETUPS</span>
            <h2 class="section-title">Designed for Real-World Chemistry</h2>
        </div>
        <div class="cup-bento-grid">
            <article class="cup-bento-card col-7">
                <img src="{{ asset('images/hero-couple-walk.jpg') }}" alt="Couple enjoying an afternoon flower market walk together" loading="lazy" decoding="async">
                <div class="cup-bento-overlay">
                    <span class="cup-bento-tag">Public Daytime Dates</span>
                    <h3>Intentional Meetups Across India &amp; Worldwide</h3>
                    <p>Start with respectful conversation, move to a quick video hello, and meet comfortably in bright daytime venues.</p>
                </div>
            </article>
            <article class="cup-bento-card col-5">
                <img src="{{ asset('images/real-couple-shimla.jpg') }}" alt="Couple talking over hot cappuccinos at a sunlit cafe window" loading="lazy" decoding="async">
                <div class="cup-bento-overlay">
                    <span class="cup-bento-tag">Women-Friendly Cafes</span>
                    <h3>Curated Café Discovery</h3>
                    <p>Read honest community café notes before choosing your first coffee spot.</p>
                </div>
            </article>
            <article class="cup-bento-card col-6">
                <img src="{{ asset('images/real-couple-delhi.jpg') }}" alt="Couple sharing laughter over outdoor espresso and pastries" loading="lazy" decoding="async">
                <div class="cup-bento-overlay">
                    <span class="cup-bento-tag">Free Messaging &amp; Video</span>
                    <h3>Talk Face-to-Face Before You Meet</h3>
                    <p>Built-in encrypted 1-to-1 video calls and CupTV speed rooms at zero cost.</p>
                </div>
            </article>
            <article class="cup-bento-card col-6">
                <img src="{{ asset('images/couple-cafe-1.jpg') }}" alt="Young couple over coffee cups beside mountain trees" loading="lazy" decoding="async">
                <div class="cup-bento-overlay">
                    <span class="cup-bento-tag">Travel &amp; Truth or Dare</span>
                    <h3>Group Travel &amp; Icebreakers</h3>
                    <p>Explore Himachal, Spiti, Goa, or Jaipur travel groups and play clean Truth or Dare prompts.</p>
                </div>
            </article>
        </div>
    </div>
</section>

<section class="section-cream">
    <div class="container">
        <div class="section-heading centered">
            <span class="eyebrow-text">HOW CUPDATE WORKS</span>
            <h2 class="section-title">Three Calm Steps to a Real Coffee Date</h2>
        </div>
        <div class="cup-steps-grid">
            <article class="cup-step-card is-maroon">
                <span class="cup-step-num">01 / PROFILE</span>
                <h3>Create Your 18+ Account Free</h3>
                <p>Protected with cryptographic password hashing, privacy controls, and city preferences. No subscriptions ever.</p>
            </article>
            <article class="cup-step-card is-grey">
                <span class="cup-step-num">02 / DISCOVERY</span>
                <h3>Chat, Check Compatibility &amp; Video</h3>
                <p>Send free messages, explore Love &amp; Zodiac guides, play Truth or Dare, or verify chemistry on CupTV live video.</p>
            </article>
            <article class="cup-step-card is-stone">
                <span class="cup-step-num">03 / MEETUP</span>
                <h3>Meet at Safe Daytime Cafés</h3>
                <p>Browse community-reviewed women-friendly coffee houses across {{ $totalSeoCities }}+ cities before scheduling a meetup.</p>
            </article>
        </div>

        <div class="cup-chemistry-box mt-24" data-chemistry-explorer>
            <div class="cup-chem-left">
                <span class="cup-chem-label">CUPDATE CHEMISTRY &amp; CONVERSATION DIAL</span>
                <h3 class="card-title">Preview Your Preferred Dating Pace</h3>
                <div>
                    <label for="chemPaceRange" class="cup-chem-label">Conversation Tempo: <strong id="chemPaceLabel">Thoughtful &amp; Warm</strong></label>
                    <input type="range" id="chemPaceRange" min="1" max="3" value="2" class="cup-chem-dial mt-8">
                </div>
                <div>
                    <label for="chemSettingRange" class="cup-chem-label">Ideal First Spot: <strong id="chemSettingLabel">Neighborhood Coffeehouse</strong></label>
                    <input type="range" id="chemSettingRange" min="1" max="3" value="2" class="cup-chem-dial mt-8">
                </div>
                <div class="hero-actions">
                    <a href="{{ route('astrology.index') }}" class="btn btn-outline btn-xs">Explore 156+ Zodiac Guides</a>
                    <a href="{{ route('games.truth-dare') }}" class="btn btn-blush btn-xs">Try Truth or Dare</a>
                </div>
            </div>
            <div class="cup-chem-right">
                <span class="cup-chem-label">SUGGESTED DATE FORMAT</span>
                <h3 class="cup-chem-result-title" id="chemResultTitle">Relaxed Afternoon Cappuccino &amp; Real Banter</h3>
                <p class="cup-chem-result-desc" id="chemResultDesc">Take a 5-minute CupTV video hello first, then meet during daylight at a comfortable neighborhood coffee shop for unhurried conversation.</p>
                <a href="{{ route('register') }}" class="btn btn-outline btn-sm" style="align-self:flex-start;">Start Free on CupDate</a>
            </div>
        </div>
    </div>
</section>

<section class="section-white">
    <div class="container">
        <div class="section-heading centered">
            <span class="eyebrow-text">BUILT FOR REAL CONNECTIONS</span>
            <h2 class="section-title">Everything free: live video, coffee dates &amp; moments</h2>
        </div>

        <div class="cards-grid-3">
            <article class="minimal-card">
                <div class="card-icon-soft"><x-icon name="video" class="cup-icon-md" /></div>
                <h3 class="card-title">1. CupTV Free Live Video</h3>
                <p class="card-desc">Free live video chat to meet verified members face-to-face across India and worldwide, with one-tap Next and instant report.</p>
                <a href="{{ route('live-video.index') }}" class="text-link mt-8">Open CupTV Live</a>
            </article>
            <article class="minimal-card">
                <div class="card-icon-soft"><x-icon name="heart" class="cup-icon-md" /></div>
                <h3 class="card-title">2. Shareable Coffee Moments</h3>
                <p class="card-desc">Women and members can share café stories &amp; photos safely to CupDate, WhatsApp, Instagram, X, and Facebook.</p>
                <a href="{{ route('moments.index') }}" class="text-link mt-8">Explore Moments →</a>
            </article>
            <article class="minimal-card">
                <div class="card-icon-soft"><x-icon name="shield" class="cup-icon-md" /></div>
                <h3 class="card-title">3. Clean, No-Nudity &amp; Anti-Spam</h3>
                <p class="card-desc">Automated text &amp; photo moderation blocks spam links and explicit content before it ever reaches your inbox.</p>
                <a href="{{ route('safety') }}" class="text-link mt-8">Safety Standards →</a>
            </article>
        </div>
    </div>
</section>

<section class="section-grey">
    <div class="container">
        <div class="discover-header-row">
            <div>
                <span class="eyebrow-text">REAL PROFILES · SEARCH &amp; EXPLORE</span>
                <h2 class="section-title">Search people, cities, games &amp; travel groups</h2>
            </div>
            <a href="{{ route('public.discover') }}" class="text-link">Browse all profiles →</a>
        </div>

        <form method="GET" action="{{ route('public.discover') }}" class="home-search-strip mt-12">
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Search people by name, city (Shimla, Delhi, Pune) or interest..." aria-label="Search people and cities">
            <button type="submit" class="btn btn-pink btn-sm">Search People</button>
            <a href="{{ route('games.truth-dare') }}" class="btn btn-coffee btn-sm">Play Truth &amp; Dare</a>
            <a href="{{ route('travel.groups') }}" class="btn btn-outline btn-sm">Travel Groups</a>
        </form>

        <div class="filter-bar" role="region" aria-label="Discover Filters">
            <a href="{{ route('home', ['filter' => 'nearby']) }}" rel="nofollow" class="filter-chip {{ $activeFilter === 'nearby' && !$activeCity ? 'is-active' : '' }}">Nearby</a>
            <a href="{{ route('home', ['filter' => 'new']) }}" rel="nofollow" class="filter-chip {{ $activeFilter === 'new' ? 'is-active' : '' }}">New Members</a>
            <a href="{{ route('home', ['filter' => 'popular']) }}" rel="nofollow" class="filter-chip {{ $activeFilter === 'popular' ? 'is-active' : '' }}">Popular</a>

            <form method="GET" action="{{ route('home') }}" class="filter-selects">
                <select name="interest" onchange="this.form.submit()" aria-label="Filter by Interest">
                    <option value="">All Interests</option>
                    @foreach ($interests as $interest)
                        @php $interestName = is_object($interest) ? $interest->name : (is_array($interest) ? ($interest['name'] ?? '') : (string) $interest); @endphp
                        <option value="{{ $interestName }}" @selected($activeInterest === $interestName)>{{ $interestName }}</option>
                    @endforeach
                </select>
                <select name="city" onchange="this.form.submit()" aria-label="Filter by City">
                    <option value="">All Cities</option>
                    @foreach ($cities as $city)
                        @php $cityName = is_object($city) ? $city->name : (is_array($city) ? ($city['name'] ?? '') : (string) $city); @endphp
                        <option value="{{ $cityName }}" @selected($activeCity === $cityName)>{{ $cityName }}</option>
                    @endforeach
                </select>
            </form>
        </div>

        <div class="mobile-quick-cities" aria-label="Popular City Guides">
            @foreach (['new-delhi' => 'Delhi', 'mumbai' => 'Mumbai', 'bengaluru' => 'Bengaluru', 'shimla' => 'Shimla', 'dharamshala' => 'Dharamshala', 'chandigarh' => 'Chandigarh', 'pune' => 'Pune', 'jaipur' => 'Jaipur'] as $cSlug => $cLabel)
                <a href="{{ route('seo.city', $cSlug) }}" class="filter-chip">{{ $cLabel }}</a>
            @endforeach
            <a href="{{ route('cities') }}" class="filter-chip is-active">Explore Cities →</a>
        </div>

        <div class="skeleton-grid-wrap mt-20" data-skeleton-container>
            <div class="skeleton-overlay" data-skeleton-loader aria-hidden="true">
                @for ($i = 0; $i < 3; $i++)
                    <div class="skeleton-card">
                        <div class="skeleton-box skeleton-img"></div>
                        <div class="skeleton-box skeleton-line w-60"></div>
                        <div class="skeleton-box skeleton-line w-85"></div>
                    </div>
                @endfor
            </div>

            <div class="profiles-grid" data-skeleton-content>
                @forelse ($featuredUsers as $person)
                <article class="profile-card-public js-profile-preview"
                         data-name="{{ $person->firstName() }}@if($person->ageNumber()), {{ $person->ageNumber() }}@endif"
                         data-city="{{ $person->city }}, {{ $person->state }}"
                         data-coffee="{{ $person->coffee_preference ?? 'Cappuccino' }}"
                         data-bio="{{ $person->bio ?? '' }}"
                         data-avatar="{{ $person->avatarUrl() ?? '' }}"
                         data-verified="{{ $person->is_verified ? 'Verified Member' : 'Member' }}">
                    <div class="profile-card-img-wrap">
                        <x-avatar :user="$person" :alt="$person->firstName() . ' in ' . $person->city" />
                        @if ($person->is_online)
                            <span class="online-pill"><span class="online-dot"></span> Online</span>
                        @endif
                        @if ($person->is_verified)
                            <span class="verified-pill"><x-icon name="check" class="cup-icon-xs" /> Verified</span>
                        @endif
                    </div>
                    <div class="profile-card-body">
                        <div class="profile-card-top">
                            <h3>{{ $person->firstName() }}@if($person->ageNumber()), {{ $person->ageNumber() }}@endif</h3>
                            <span class="city-tag"><x-icon name="map-pin" class="cup-icon-xs" /> {{ $person->city }}</span>
                        </div>
                        @if ($person->bio)
                            <p class="profile-card-bio">{{ Str::limit($person->bio, 90) }}</p>
                        @endif
                        <div class="tag-list">
                            @foreach (array_slice($person->interestsList(), 0, 3) as $tag)
                                <span class="tag-soft">{{ $tag }}</span>
                            @endforeach
                        </div>
                        <div class="profile-card-actions-row">
                            <button type="button" class="btn btn-outline btn-sm js-open-profile-modal">View Profile</button>
                            <a href="{{ auth()->check() ? route('app.discover', ['q' => $person->firstName()]) : route('register') }}" class="btn btn-pink btn-sm">
                                Join Free
                            </a>
                        </div>
                    </div>
                </article>
            @empty
                <div class="empty-state-card">
                    <h3>No matching profiles for this filter yet</h3>
                    <p>Try another city or interest, or create your free CupDate profile today.</p>
                    <a href="{{ route('register') }}" class="btn btn-pink btn-sm">Create Free Account</a>
                </div>
            @endforelse
            </div>
        </div>
    </div>
</section>

<section class="section-cream">
    <div class="container coffee-feature-grid">
        <div>
            <span class="eyebrow-text">FREE COFFEE DATING COMMUNITY</span>
            <h2 class="section-title">{{ $coffeeHeading }}</h2>
            <p class="section-lead">Meet over real coffee, connect on free CupTV live video, or share your coffee moments with friends - always 100% free.</p>
            <div class="hero-actions mt-16">
                <a href="{{ auth()->check() ? route('app.coffee-dates') : route('register') }}" class="btn btn-coffee">
                    Plan Free Coffee Date
                </a>
                <a href="{{ route('cafes.index') }}" class="btn btn-pink">
                    Read &amp; Write Café Reviews
                </a>
                <a href="{{ route('live-video.index') }}" class="btn btn-outline">
                    Try CupTV Now
                </a>
            </div>
        </div>
        <div class="cafe-places-stack">
            @foreach ($datePlaces as $place)
                @php
                    $placeName = is_object($place) ? $place->name : (is_array($place) ? ($place['name'] ?? '') : (string) $place);
                    $placeAddress = is_object($place) ? $place->address : (is_array($place) ? ($place['address'] ?? '') : '');
                    $placeRating = is_object($place) ? $place->rating : (is_array($place) ? ($place['rating'] ?? 4.8) : 4.8);
                @endphp
                <div class="cafe-spot-card">
                    <div class="cafe-spot-icon"><x-icon name="coffee" class="cup-icon-sm" /></div>
                    <div>
                        <div class="cafe-spot-name">{{ $placeName }}</div>
                        <div class="cafe-spot-address">{{ $placeAddress }}</div>
                    </div>
                    <span class="cafe-rating">{{ number_format((float) $placeRating, 1) }} / 5</span>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section class="section-white">
    <div class="container editorial-grid">
        <div class="editorial-media">
            <img src="{{ asset('images/cupdate-scene.svg') }}" alt="CupDate free coffee dates, CupTV live video, and verified cafe reviews" loading="lazy" decoding="async" class="scene-illustration">
        </div>
        <div class="editorial-copy">
            <span class="eyebrow-text">MOBILE-FIRST · CAFE REVIEWS · EXPLORE CITIES</span>
            <h2 class="section-title">Girls &amp; members share café reviews, moments, and free live video</h2>
            <p class="section-lead">Browse women-friendly café reviews before meeting, share your favorite coffee moments on social media, and explore dating guides across {{ $totalSeoCities }}+ Indian &amp; global cities.</p>
            <div class="explore-cities-banner">
                <div>
                    <strong>{{ $totalSeoCities }}+ Cities &amp; Countries Covered</strong>
                    <span>Clean, dedicated SEO guides without homepage clutter</span>
                </div>
                <a href="{{ route('cities') }}" class="btn btn-pink btn-sm">Explore Cities →</a>
            </div>
            <div class="hero-actions mt-16">
                <a href="{{ route('cafes.index') }}" class="btn btn-coffee btn-sm">Explore Café Reviews</a>
                <a href="{{ route('moments.index') }}" class="btn btn-outline btn-sm">Share Coffee Moments</a>
            </div>
        </div>
    </div>
</section>

<section class="section-blush">
    <div class="container">
        <div class="section-heading centered">
            <span class="eyebrow-text">SAFETY &amp; TRUST</span>
            <h2 class="section-title">No Nudity. No Spam. Always Safe.</h2>
        </div>

        <div class="safety-grid">
            <div class="safety-pill"><x-icon name="shield" class="cup-icon-sm" /> Anti-nudity image check</div>
            <div class="safety-pill"><x-icon name="lock" class="cup-icon-sm" /> Anti-spam message filter</div>
            <div class="safety-pill"><x-icon name="user" class="cup-icon-sm" /> Privacy settings</div>
            <div class="safety-pill"><x-icon name="heart" class="cup-icon-sm" /> Safe Moments sharing</div>
            <div class="safety-pill"><x-icon name="shield" class="cup-icon-sm" /> Instant report &amp; block</div>
            <div class="safety-pill"><x-icon name="sparkles" class="cup-icon-sm" /> Role-based human moderation</div>
        </div>
        <div class="centered mt-24">
            <a href="{{ route('safety') }}" class="btn btn-outline btn-sm">Read Full Safety Standards</a>
        </div>
    </div>
</section>

<section class="section-white">
    <div class="container">
        <div class="legal-trust-panel">
            <div>
                <span class="eyebrow-text">GENUINE LEGAL DATING PLATFORM · 18+ ONLY</span>
                <h2 class="section-title">Why CupDate Is Built as a Safe, Transparent Indian &amp; Global Dating Platform</h2>
                <p class="section-lead">CupDate (cupdate.in) connects consenting adults aged 18+ for honest friendship, coffee dates, and serious relationships with published policies, active moderation, and zero hidden charges.</p>
                <div class="legal-links-row">
                    <a href="{{ route('privacy') }}" class="btn btn-outline btn-xs">Privacy Policy</a>
                    <a href="{{ route('terms') }}" class="btn btn-outline btn-xs">Terms &amp; Conditions</a>
                    <a href="{{ route('guidelines') }}" class="btn btn-outline btn-xs">Community Guidelines</a>
                    <a href="{{ route('safety-center') }}" class="btn btn-outline btn-xs">Safety Center</a>
                    <a href="{{ route('contact') }}" class="btn btn-blush btn-xs">Contact Support</a>
                </div>
            </div>
            <div class="legal-facts-list">
                <div class="legal-fact-item">
                    <strong>Mandatory 18+ Age Check</strong>
                    <span>Only adults 18 years or older can register, message, or join video rooms.</span>
                </div>
                <div class="legal-fact-item">
                    <strong>Hashed Credentials &amp; Private Locations</strong>
                    <span>Passwords use cryptographic hashing and exact street coordinates are never exposed.</span>
                </div>
                <div class="legal-fact-item">
                    <strong>Zero Paywalls &amp; Honest Community</strong>
                    <span>Free messaging, free CupTV video, real café reviews, and instant user report/block controls.</span>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section-cream">
    <div class="container">
        <div class="section-heading centered">
            <span class="eyebrow-text">EDITORIAL COFFEE DATING GUIDE</span>
            <h2 class="section-title">How to Plan a Safe, Memorable First Coffee Date</h2>
            <p class="section-lead">Thoughtful, unhurried daytime meetups lead to better conversations and genuine chemistry than late-night small talk.</p>
        </div>
        <div class="cards-grid-3 mt-24">
            <article class="minimal-card">
                <h3 class="card-title">1. Pick a Bright Daytime Café</h3>
                <p class="muted-small mt-8">Choose a well-lit public coffeehouse with comfortable seating and easy transit. Every CupDate city guide includes curated local cafés with embedded Google Maps so you can preview the neighborhood beforehand.</p>
            </article>
            <article class="minimal-card">
                <h3 class="card-title">2. Start with a 5-Minute Video Hello</h3>
                <p class="muted-small mt-8">Before sharing personal phone numbers, use CupDate's encrypted 1-to-1 chat or browser CupTV video call to confirm comfort, humor, and shared expectations.</p>
            </article>
            <article class="minimal-card">
                <h3 class="card-title">3. Bring Real Conversation Starters</h3>
                <p class="muted-small mt-8">Skip generic interview questions. Ask about favorite weekend travel routes, go-to coffee orders, or play two quick cards from our <a href="{{ route('games.truth-dare') }}" class="text-link">Truth or Dare</a> &amp; <a href="{{ route('seo.icebreakers') }}" class="text-link">Icebreaker</a> guides.</p>
            </article>
        </div>
        <div class="honest-story-card mt-24">
            <span class="eyebrow-text">SUNLIT GARDEN &amp; NATURE DATE INSPIRATION</span>
            <h2 class="card-title mt-8">Beyond Swipe-Only Apps Like Tinder: Real Coffee Dates &amp; Free Online Talk</h2>
            <p class="mt-8">Unlike paywalled swipe apps such as Tinder or Bumble that hide matches behind expensive subscriptions, <strong>CupDate (cupdate.in)</strong> is a 100% free online dating website built around real-world chemistry. Enjoy unlimited <strong>free online talk</strong>, instant <strong>CupTV online video calls</strong>, verified 18+ local profiles, and curated women-friendly café guides with embedded Google Maps across 200+ Indian and global cities.</p>
        </div>

        <div class="nature-gallery-grid mt-24" aria-label="Sunlit Garden &amp; Nature Coffee Date Photography">
            <figure class="nature-gallery-card">
                <img src="{{ asset('images/garden-terrace-couple.jpg') }}" alt="Couple walking with coffee and pastries at a sunlit garden restaurant terrace" loading="lazy" decoding="async">
                <figcaption>
                    <strong>Sunlit Garden Restaurants</strong>
                    <span>Outdoor linen tables, warm pastries, and relaxed daytime dining together</span>
                </figcaption>
            </figure>
            <figure class="nature-gallery-card">
                <img src="{{ asset('images/cafe-table-meetups.jpg') }}" alt="Friends and couples gathered around a sunlit wooden cafe table with espresso cups and plants" loading="lazy" decoding="async">
                <figcaption>
                    <strong>Group Coffee Meetups</strong>
                    <span>Real conversations around wooden café tables in Dharamshala, Delhi, Kolkata &amp; New York</span>
                </figcaption>
            </figure>
            <figure class="nature-gallery-card">
                <img src="{{ asset('images/hero-garden-couple.jpg') }}" alt="Couple strolling through a sunlit botanical garden cafe terrace with morning coffee" loading="lazy" decoding="async">
                <figcaption>
                    <strong>Botanical Garden Coffee Walks</strong>
                    <span>Quiet morning sunlight, green foliage, and unhurried nature walks</span>
                </figcaption>
            </figure>
        </div>

        <div class="cards-grid-3 mt-24">
            <article class="minimal-card">
                <h3 class="card-title">Best Dating Website in India</h3>
                <p class="muted-small mt-8">Dedicated guides for <a href="{{ route('seo.city', 'dharamshala') }}" class="text-link">Dharamshala</a>, <a href="{{ route('seo.city', 'kangra') }}" class="text-link">Kangra</a>, <a href="{{ route('seo.himachal') }}" class="text-link">Himachal Pradesh</a>, <a href="{{ route('seo.city', 'new-delhi') }}" class="text-link">Delhi</a>, and <a href="{{ route('seo.city', 'kolkata') }}" class="text-link">West Bengal (Kolkata)</a> plus hundreds more Indian cities.</p>
            </article>
            <article class="minimal-card">
                <h3 class="card-title">USA Coffee Dating &amp; Online Free TV</h3>
                <p class="muted-small mt-8">Explore 56 dedicated USA pages including <a href="{{ url('/usa/best-coffee-dating-website.html') }}" class="text-link">USA Best Coffee Dating Website</a>, <a href="{{ url('/usa/usa-and-online-free-tv.html') }}" class="text-link">USA and Online Free TV</a>, <a href="{{ url('/usa/friend-tv.html') }}" class="text-link">Friend TV</a>, and <a href="{{ url('/usa/dating-websites-alternatives.html') }}" class="text-link">All Dating Alternatives</a>.</p>
            </article>
            <article class="minimal-card">
                <h3 class="card-title">Dated Love Horoscope &amp; Local Venues</h3>
                <p class="muted-small mt-8">Read today's date-stamped couple forecast with optional phone alerts on <a href="{{ route('daily-rashifal') }}" class="text-link">Daily Rashifal</a>, or browse couple-friendly restaurants and hotels on <a href="{{ route('cafes.index') }}" class="text-link">Café Reviews</a>.</p>
            </article>
        </div>
    </div>
</section>

<section class="section-white">
    <div class="container narrow">
        <div class="section-heading centered">
            <span class="eyebrow-text">FAQ</span>
            <h2 class="section-title">Frequently Asked Questions</h2>
        </div>

        <div class="faq-list" data-faq-accordion>
            @foreach ($faqs as $idx => $faq)
                <div class="faq-item {{ $idx === 0 ? 'is-open' : '' }}">
                    <button type="button" class="faq-question" aria-expanded="{{ $idx === 0 ? 'true' : 'false' }}">
                        <span>{{ $faq['q'] }}</span>
                        <span class="faq-chevron" aria-hidden="true">+</span>
                    </button>
                    <div class="faq-answer"><p>{{ $faq['a'] }}</p></div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section class="wine-hot-cta">
    <div class="container">
        <h2>There’s a table for two.</h2>
        <a href="{{ auth()->check() ? route('app.discover') : route('register') }}" class="btn-butter">
            {{ auth()->check() ? 'Open free app' : 'Join free' }}
        </a>
    </div>
</section>

<div id="profilePreviewModal" class="cup-modal-backdrop" hidden>
    <div class="cup-modal-card" role="dialog" aria-modal="true" aria-labelledby="modalProfileName">
        <button type="button" class="cup-modal-close" id="closeProfileModal" aria-label="Close">×</button>
        <img id="modalProfileImg" src="" alt="" class="cup-modal-avatar">
        <span class="free-badge-pill mt-12" id="modalProfileBadge">Verified Member</span>
        <div id="modalProfileName" class="cup-modal-title mt-8" role="heading" aria-level="3"></div>
        <p class="muted-small" id="modalProfileCity"></p>
        <p id="modalProfileBio" class="mt-12"></p>
        <p class="muted-small mt-8">Favorite Coffee: <strong id="modalProfileCoffee"></strong></p>
        <div class="hero-actions mt-16">
            <a href="{{ auth()->check() ? route('app.discover') : route('register') }}" class="btn btn-pink btn-full">
                Join Free to Chat &amp; Video Call
            </a>
        </div>
    </div>
</div>
@endsection
