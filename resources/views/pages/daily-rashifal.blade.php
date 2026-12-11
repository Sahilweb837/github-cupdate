@extends('layouts.app')

@section('title', $activeLang['headline'] . ' (' . $todayLabel . ') | CupDate')
@section('description', $activeLang['sub'])
@section('canonical', $canonicalUrl)

@push('head')
@foreach ($languages as $code => $langMeta)
    <link rel="alternate" hreflang="{{ $code }}" href="{{ \App\Services\SeoService::canonicalForPath($code === 'en' ? '/daily-rashifal' : '/daily-rashifal/' . $code) }}">
@endforeach
<link rel="alternate" hreflang="x-default" href="{{ \App\Services\SeoService::canonicalForPath('/daily-rashifal') }}">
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
        <span class="eyebrow-pill mt-12">DAILY RASHIFAL &amp; LOVE HOROSCOPE · {{ strtoupper($todayLabel) }} · {{ strtoupper($activeLang['native']) }}</span>
        <h1 class="page-title left mt-12">{{ $activeLang['headline'] }}</h1>
        <p class="page-subtitle left">{{ $activeLang['sub'] }}</p>

        <div class="filter-bar mt-16" aria-label="Rashifal Languages">
            @foreach ($languages as $code => $langMeta)
                <a href="{{ $code === 'en' ? route('daily-rashifal') : route('daily-rashifal', ['lang' => $code]) }}"
                   class="filter-chip {{ $activeLang['code'] === $code ? 'is-active' : '' }}">
                    {{ $langMeta['native'] }}
                </a>
            @endforeach
        </div>

        <div class="honest-story-card mt-16" data-daily-rashi-notify>
            <div class="city-cafe-card-head">
                <div>
                    <strong>{{ $ui['alert_title'] }}</strong>
                    <p class="muted-small mt-4">{{ $ui['alert_sub'] }}</p>
                </div>
            </div>
            <div class="hero-actions mt-12">
                <select id="notifyRashiSelect" aria-label="Choose your Rashi for daily alerts" data-notify-rashi-select>
                    @foreach ($rashifalList as $rItem)
                        <option value="{{ $rItem['slug'] }}" data-forecast="{{ $rItem['name'] }} ({{ $rItem['rashi'] }}): {{ $rItem['love_forecast'] }} | {{ $activeLang['love_label'] }}: {{ $rItem['love_score'] }}%">{{ $rItem['name'] }} ({{ $rItem['rashi'] }})</option>
                    @endforeach
                </select>
                <button type="button" class="btn btn-pink btn-sm" data-notify-rashi-btn>{{ $ui['alert_btn'] }}</button>
            </div>
            <small class="location-status-text" data-notify-rashi-status aria-live="polite"></small>
        </div>

        <div class="hero-actions mt-20">
            <a href="#rashi-compatibility" class="btn btn-pink">{{ $ui['check_compat_btn'] }}</a>
            <a href="{{ route('astrology.index') }}" class="btn btn-coffee">{{ $ui['all_guides_btn'] }}</a>
            <a href="{{ route('live-video.index') }}" class="btn btn-outline">{{ $ui['cuptv_btn'] }}</a>
        </div>
    </div>
</section>

<section class="section-white">
    <div class="container">
        <div class="section-heading">
            <span class="eyebrow-text">UPDATED FOR {{ strtoupper($todayLabel) }}</span>
            <h2 class="section-title">Aaj Ka Rashifal: All 12 Zodiac &amp; Rashi Signs</h2>
            <label class="sr-only" for="rashiSearch">Search zodiac and Rashi signs</label>
            <input id="rashiSearch" type="search" class="rashi-search-input mt-12" placeholder="Search in English or Rashi name…" autocomplete="off">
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
                <article class="minimal-card rashi-daily-card" data-rashi-card data-search="{{ strtolower($item['name'].' '.$item['rashi'].' '.$item['slug'].' '.$item['element']) }}">
                    <div class="city-cafe-card-head">
                        <div class="rashi-title-wrap">
                            <span class="rashi-icon-badge"><x-rashi-icon :slug="$item['slug']" /></span>
                            <div>
                                <h3 class="city-cafe-title">{{ $item['name'] }} · {{ $item['rashi'] }}</h3>
                                <p class="city-cafe-area">{{ $item['dates'] }} · {{ $item['element'] }} Element</p>
                            </div>
                        </div>
                        <span class="cafe-rating">{{ $item['love_score'] }}% {{ $activeLang['love_label'] }}</span>
                    </div>

                    <p class="mt-12">{{ $item['love_forecast'] }}</p>

                    <div class="city-cafe-meta mt-12">
                        <span class="tag-soft">{{ $activeLang['mood_label'] }}: {{ $item['mood'] }}</span>
                        <span class="tag-soft">{{ $activeLang['color_label'] }}: {{ $item['lucky_color'] }}</span>
                        <span class="tag-soft">{{ $activeLang['number_label'] }}: {{ $item['lucky_number'] }}</span>
                    </div>

                    <p class="muted-small mt-8"><strong>{{ $ui['coffee_label'] }}:</strong> {{ $item['coffee_tip'] }}</p>

                    <div class="city-cafe-actions mt-12">
                        <a href="{{ route('rashifal.show', $item['slug']) }}" class="btn btn-pink btn-sm">
                            {{ $ui['profile_btn'] }} →
                        </a>
                        <a href="{{ route('astrology.show', $item['pair_slug']) }}" class="btn btn-coffee btn-sm">
                            {{ $activeLang['match_label'] }}: {{ $item['best_match_name'] }}
                        </a>
                    </div>
                </article>
            @endforeach
            </div>
        </div>
    </div>
</section>

@push('scripts')
<script>
    document.getElementById('rashiSearch')?.addEventListener('input', (event) => {
        const query = event.target.value.trim().toLocaleLowerCase();
        document.querySelectorAll('[data-rashi-card]').forEach((card) => {
            card.hidden = !card.dataset.search.includes(query);
        });
    });
</script>
@endpush

<section class="section-cream" id="rashi-compatibility">
    <div class="container narrow">
        <div class="minimal-card" data-rashi-calculator>
            <span class="eyebrow-text">INTERACTIVE LOVE CALCULATOR</span>
            <h2 class="card-title mt-8">{{ $ui['calc_title'] }}</h2>
            <p class="muted-small mt-8">{{ $ui['calc_sub'] }}</p>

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
                    <a id="calcGuideLink" href="{{ route('astrology.show', 'aries-and-libra') }}" class="btn btn-pink btn-sm">{{ $ui['calc_btn'] }}</a>
                    <a href="{{ route('register') }}" class="btn btn-outline btn-sm">{{ $ui['meet_btn'] }}</a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
