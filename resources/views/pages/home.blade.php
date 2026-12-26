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
            <p class="wine-hero-lede">Meet Someone. Share a Coffee. Create a Connection. {{ $subheadline }}</p>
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
            <small class="wine-hero-note">100% free to join and chat. For verified adults aged 18 and over across {{ $totalSeoCities }}+ cities.</small>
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
            <div><h3>Verified profiles</h3><p>Mandatory 18+ Age Check and active profile screening keep conversations genuine.</p></div>
            <div><h3>You control the chat</h3><p>Anti-nudity and anti-spam protection plus one-tap block and report tools.</p></div>
            <div><h3>Safer first dates</h3><p>Meet in busy daytime cafés listed with Google Maps and never share private financial details.</p></div>
        </div>
    </div>
</section>

<section class="section-cream">
    <div class="container">
        <h2 class="section-title">Everything on CupDate, free forever</h2>
        <p class="section-lead">Simple tools to spark real conversations before you meet over coffee.</p>

        <div class="cards-grid-3 mt-24">
            <article class="minimal-card">
                <img src="{{ asset('images/cuptv-video-scene.svg') }}" alt="CupTV free 1-to-1 live video chat illustration" loading="lazy" class="editorial-photo mb-12">
                <h3 class="card-title">CupTV Live Video</h3>
                <p class="muted-small mt-8">Encrypted 1-to-1 random video talk with region filters and zero coins.</p>
                <a href="{{ route('live-video.index') }}" class="btn btn-pink btn-sm mt-12">Open CupTV Video</a>
            </article>
            <article class="minimal-card">
                <img src="{{ asset('images/cafe-date-scene.svg') }}" alt="Coffee date table illustration for Truth or Dare and Cafes" loading="lazy" class="editorial-photo mb-12">
                <h3 class="card-title">Truth &amp; Dare + Travel</h3>
                <p class="muted-small mt-8">Break the ice with the 4-player wheel or join verified group coffee trips.</p>
                <div class="hero-actions mt-12">
                    <a href="{{ route('games.truth-dare') }}" class="btn btn-coffee btn-sm">Truth &amp; Dare</a>
                    <a href="{{ route('travel.groups') }}" class="btn btn-outline btn-sm">Travel</a>
                </div>
            </article>
            <article class="minimal-card">
                <img src="{{ asset('images/cupdate-scene.svg') }}" alt="Astrology compatibility and city coffee date guides illustration" loading="lazy" class="editorial-photo mb-12">
                <h3 class="card-title">Astrology &amp; 900+ Cities</h3>
                <p class="muted-small mt-8">Daily Rashifal updates, 156+ zodiac guides, and city café Google Maps.</p>
                <div class="hero-actions mt-12">
                    <a href="{{ route('astrology.index') }}" class="btn btn-coffee btn-sm">Astrology</a>
                    <a href="{{ route('cities') }}" class="btn btn-outline btn-sm">Cities</a>
                </div>
            </article>
        </div>
    </div>
</section>

<section class="section-white">
    <div class="container">
        <div class="discover-header-row">
            <div>
                <h2 class="section-title">Explore local coffee date guides</h2>
                <p class="section-lead">Browse curated daytime cafés with embedded Google Maps across India, the USA, Europe, and global hubs.</p>
            </div>
            <a href="{{ route('cities') }}" class="btn btn-outline btn-sm">Explore Cities</a>
        </div>

        <div class="skeleton-grid-wrap mt-24" data-skeleton-container>
            <div class="skeleton-overlay" data-skeleton-loader aria-hidden="true">
                @for ($i = 0; $i < 3; $i++)
                    <div class="skeleton-card">
                        <div class="skeleton-box skeleton-line w-60"></div>
                        <div class="skeleton-box skeleton-line w-85"></div>
                    </div>
                @endfor
            </div>
            <div class="cities-seo-grid" data-skeleton-content>
                @foreach (array_slice($seoCitiesPreview, 0, 12) as $cityGuide)
                    <a href="{{ route('seo.city', $cityGuide['slug']) }}" class="city-seo-card">
                        <strong>Dating in {{ $cityGuide['name'] }}</strong>
                        <span>{{ $cityGuide['spot'] }}</span>
                    </a>
                @endforeach
            </div>
        </div>

        <div class="hero-actions mt-24">
            <a href="{{ route('cafes.index') }}" class="btn btn-coffee btn-sm">Read Café Reviews</a>
            <a href="{{ route('daily-rashifal') }}" class="btn btn-outline btn-sm">Today’s Daily Rashifal</a>
            <a href="{{ route('games.truth-dare') }}" class="btn btn-outline btn-sm">Truth or Dare</a>
            <a href="{{ route('blog') }}" class="btn btn-outline btn-sm">Dating &amp; Safety Blog</a>
        </div>
    </div>
</section>

<section class="section-cream">
    <div class="container narrow">
        <h2 class="section-title">Questions people ask</h2>
        <div class="faq-list mt-16" data-faq-accordion>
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
@endsection
