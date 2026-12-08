@extends('layouts.app')

@section('title', 'Daily Rashifal & Love Horoscope Today (' . $todayLabel . ') | CupDate')
@section('description', 'Read today’s Daily Rashifal, Vedic Rashi love horoscope, lucky color, best zodiac coffee match, and interactive compatibility calculator free on CupDate.')
@section('canonical', \App\Services\SeoService::canonicalForPath('/daily-rashifal'))

@push('head')
<script type="application/ld+json">
{
    "@@context": "https://schema.org",
    "@@type": "BreadcrumbList",
    "itemListElement": [
        {"@@type": "ListItem", "position": 1, "name": "Home", "item": "{{ url('/') }}"},
        {"@@type": "ListItem", "position": 2, "name": "Love & Astrology", "item": "{{ route('astrology.index') }}"},
        {"@@type": "ListItem", "position": 3, "name": "Daily Rashifal", "item": "{{ \App\Services\SeoService::canonicalForPath('/daily-rashifal') }}"}
    ]
}
</script>
<script type="application/ld+json">
{
    "@@context": "https://schema.org",
    "@@type": "FAQPage",
    "mainEntity": [
        {
            "@@type": "Question",
            "name": "How often is the Daily Rashifal on CupDate updated?",
            "acceptedAnswer": {
                "@@type": "Answer",
                "text": "CupDate updates Today's Daily Rashifal and love horoscope every day for all 12 Vedic Rashi and Western Zodiac signs, including love score, lucky color, and best coffee-date match."
            }
        },
        {
            "@@type": "Question",
            "name": "Can I check my zodiac love compatibility before a coffee date?",
            "acceptedAnswer": {
                "@@type": "Answer",
                "text": "Yes. Use our free interactive Love & Rashi Compatibility Calculator on this page or browse 156+ zodiac pairing guides to explore communication style and first-date coffee ideas."
            }
        }
    ]
}
</script>
@endpush

@section('content')
<section class="page-hero">
    <div class="container">
        <nav class="cup-breadcrumbs" aria-label="Breadcrumb navigation">
            <a href="{{ route('home') }}">Home</a><span>/</span>
            <a href="{{ route('astrology.index') }}">Astrology</a><span>/</span>
            <span>Daily Rashifal</span>
        </nav>
        <span class="eyebrow-pill mt-12">DAILY RASHIFAL &amp; LOVE HOROSCOPE · {{ strtoupper($todayLabel) }}</span>
        <h1 class="page-title left mt-12">Today’s Daily Rashifal &amp; Love Compatibility</h1>
        <p class="page-subtitle left">Updated daily for all 12 Vedic Rashis &amp; Zodiac signs. Check today’s love forecast, lucky color, best coffee-date match, and interactive compatibility score - 100% free.</p>
        <div class="hero-actions mt-20">
            <a href="#rashi-compatibility" class="btn btn-pink">Check Love Compatibility</a>
            <a href="{{ route('astrology.index') }}" class="btn btn-coffee">All 156+ Zodiac Guides</a>
            <a href="{{ route('live-video.index') }}" class="btn btn-outline">Try CupTV Free Video</a>
        </div>
    </div>
</section>

<section class="section-white">
    <div class="container">
        <div class="section-heading">
            <span class="eyebrow-text">UPDATED FOR {{ strtoupper($todayLabel) }}</span>
            <h2 class="section-title">Aaj Ka Rashifal: All 12 Zodiac &amp; Rashi Signs</h2>
        </div>

        <div class="skeleton-grid-wrap mt-24" data-skeleton-container>
            <div class="skeleton-overlay" data-skeleton-loader aria-hidden="true">
                @for ($i = 0; $i < 3; $i++)
                    <div class="skeleton-card">
                        <div class="skeleton-box skeleton-line w-60"></div>
                        <div class="skeleton-box skeleton-line w-85"></div>
                        <div class="skeleton-box skeleton-line w-60"></div>
                    </div>
                @endfor
            </div>

            <div class="cards-grid-3" data-skeleton-content>
                @foreach ($rashifalList as $item)
                <article class="minimal-card rashi-daily-card">
                    <div class="city-cafe-card-head">
                        <div>
                            <h3 class="city-cafe-title">{{ $item['name'] }} · {{ $item['rashi'] }}</h3>
                            <p class="city-cafe-area">{{ $item['dates'] }} · {{ $item['element'] }} Element</p>
                        </div>
                        <span class="cafe-rating">{{ $item['love_score'] }}% Love</span>
                    </div>

                    <p class="mt-12">{{ $item['love_forecast'] }}</p>

                    <div class="city-cafe-meta mt-12">
                        <span class="tag-soft">Mood: {{ $item['mood'] }}</span>
                        <span class="tag-soft">Color: {{ $item['lucky_color'] }}</span>
                        <span class="tag-soft">Lucky #: {{ $item['lucky_number'] }}</span>
                    </div>

                    <p class="muted-small mt-8"><strong>Coffee Idea:</strong> {{ $item['coffee_tip'] }}</p>

                    <div class="city-cafe-actions mt-12">
                        <a href="{{ route('astrology.show', $item['pair_slug']) }}" class="btn btn-coffee btn-sm">
                            Best Match: {{ $item['best_match_name'] }} →
                        </a>
                        <a href="{{ route('astrology.show', $item['slug']) }}" class="btn btn-outline btn-sm">Full Profile</a>
                    </div>
                </article>
            @endforeach
            </div>
        </div>
    </div>
</section>

<section class="section-cream" id="rashi-compatibility">
    <div class="container narrow">
        <div class="minimal-card" data-rashi-calculator>
            <span class="eyebrow-text">INTERACTIVE LOVE CALCULATOR</span>
            <h2 class="card-title mt-8">Check Your Zodiac &amp; Rashi Coffee Date Compatibility</h2>
            <p class="muted-small mt-8">Select both signs to see your element harmony, love score, and jump directly to your detailed compatibility guide.</p>

            <div class="form-row-2 mt-16">
                <div class="form-group">
                    <label for="calcSignA">Your Sign / Rashi</label>
                    <select id="calcSignA" data-calc-sign-a>
                        @foreach ($signs as $s)
                            <option value="{{ $s['slug'] }}" data-element="{{ $s['element'] }}" data-name="{{ $s['name'] }}">{{ $s['name'] }} ({{ $rashiNames[$s['slug']] ?? $s['name'] }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label for="calcSignB">Partner’s Sign / Rashi</label>
                    <select id="calcSignB" data-calc-sign-b>
                        @foreach ($signs as $s)
                            <option value="{{ $s['slug'] }}" data-element="{{ $s['element'] }}" data-name="{{ $s['name'] }}" @selected($s['slug'] === 'libra')>{{ $s['name'] }} ({{ $rashiNames[$s['slug']] ?? $s['name'] }})</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="honest-story-card mt-16" style="margin-top:16px;">
                <strong id="calcResultTitle">Aries &amp; Libra - 92% Coffee Date Chemistry</strong>
                <p id="calcResultDesc" class="mt-8">Fire enthusiasm fuels Air ideas, turning simple coffee chats into memorable plans.</p>
                <div class="hero-actions mt-12">
                    <a id="calcGuideLink" href="{{ route('astrology.show', 'aries-and-libra') }}" class="btn btn-pink btn-sm">Read Full Pair Guide →</a>
                    <a href="{{ route('register') }}" class="btn btn-outline btn-sm">Meet Matches Free</a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
