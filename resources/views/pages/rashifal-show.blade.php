@extends('layouts.app')

@section('title', $rashi['name'] . ' (' . $rashi['rashi'] . ') Today’s Rashifal & Love Horoscope (' . $todayLabel . ') | CupDate')
@section('description', 'Read today’s ' . $rashi['name'] . ' (' . $rashi['rashi'] . ') Daily Rashifal: love score ' . $rashi['love_score'] . '%, lucky color ' . $rashi['lucky_color'] . ', best coffee date match ' . $rashi['best_match_name'] . ', and full guide.')
@section('canonical', \App\Services\SeoService::canonicalForPath('/rashifal/' . $rashi['slug']))

@push('head')
<script type="application/ld+json">
{
    "@@context": "https://schema.org",
    "@@type": "BreadcrumbList",
    "itemListElement": [
        {"@@type": "ListItem", "position": 1, "name": "Home", "item": "{{ url('/') }}"},
        {"@@type": "ListItem", "position": 2, "name": "Daily Rashifal", "item": "{{ route('daily-rashifal') }}"},
        {"@@type": "ListItem", "position": 3, "name": "{{ addslashes($rashi['name']) }}", "item": "{{ \App\Services\SeoService::canonicalForPath('/rashifal/' . $rashi['slug']) }}"}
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
            "name": "What is {{ addslashes($rashi['name']) }} ({{ addslashes($rashi['rashi']) }}) lucky color and number today?",
            "acceptedAnswer": {
                "@@type": "Answer",
                "text": "Today's lucky color for {{ addslashes($rashi['name']) }} is {{ addslashes($rashi['lucky_color']) }} and lucky number is {{ $rashi['lucky_number'] }}, with a {{ $rashi['love_score'] }}% love compatibility energy."
            }
        },
        {
            "@@type": "Question",
            "name": "Who is the best coffee date match for {{ addslashes($rashi['name']) }} today?",
            "acceptedAnswer": {
                "@@type": "Answer",
                "text": "Today's top match for {{ addslashes($rashi['name']) }} is {{ addslashes($rashi['best_match_name']) }}. Try meeting at a bright daytime cafe for {{ addslashes($rashi['coffee_tip']) }}."
            }
        }
    ]
}
</script>
@endpush

@section('content')
<section class="page-hero">
    <div class="container narrow">
        <nav class="cup-breadcrumbs" aria-label="Breadcrumb navigation">
            <a href="{{ route('home') }}">Home</a><span>/</span>
            <a href="{{ route('astrology.index') }}">Astrology</a><span>/</span>
            <a href="{{ route('daily-rashifal') }}">Daily Rashifal</a><span>/</span>
            <span>{{ $rashi['name'] }}</span>
        </nav>

        <div class="rashi-detail-hero mt-16">
            <span class="rashi-icon-badge"><x-rashi-icon :slug="$rashi['slug']" /></span>
            <div>
                <span class="eyebrow-pill">{{ strtoupper($todayLabel) }} · {{ strtoupper($rashi['element']) }} ELEMENT</span>
                <h1 class="page-title left mt-8">{{ $rashi['name'] }} ({{ $rashi['rashi'] }}) Love &amp; Match Forecast for {{ $liveHoroscope['date'] ?? $todayLabel }}</h1>
            </div>
        </div>
        <p class="page-subtitle left mt-12">{{ $liveHoroscope['prediction'] ?? $rashi['love_forecast'] }}</p>

        <div class="hero-actions mt-20">
            <a href="{{ route('astrology.show', $rashi['pair_slug']) }}" class="btn btn-pink">Best Match Today: {{ $rashi['best_match_name'] }} →</a>
            <a href="{{ route('daily-rashifal') }}" class="btn btn-outline">All 12 Rashis</a>
            <a href="{{ route('live-video.index') }}" class="btn btn-coffee">Try CupTV Free Video</a>
        </div>
    </div>
</section>

<section class="section-white">
    <div class="container cards-grid-3">
        <article class="minimal-card">
            <span class="eyebrow-text">LOVE &amp; MOOD</span>
            <h2 class="card-title mt-8">{{ $rashi['love_score'] }}% Love Harmony</h2>
            <p class="muted-small mt-8"><strong>Today’s Mood:</strong> {{ $rashi['mood'] }}</p>
            <p class="muted-small mt-8"><strong>Dates:</strong> {{ $rashi['dates'] }}</p>
        </article>
        <article class="minimal-card">
            <span class="eyebrow-text">LUCKY SIGNALS</span>
            <h2 class="card-title mt-8">{{ $rashi['lucky_color'] }}</h2>
            <p class="muted-small mt-8"><strong>Lucky Number:</strong> {{ $rashi['lucky_number'] }}</p>
            <p class="muted-small mt-8"><strong>Communication Style:</strong> {{ $signMeta['style'] }}</p>
        </article>
        <article class="minimal-card">
            <span class="eyebrow-text">FIRST COFFEE DATE</span>
            <h2 class="card-title mt-8">Best Meetup Idea</h2>
            <p class="muted-small mt-8">{{ $rashi['coffee_tip'] }}</p>
            <p class="muted-small mt-8"><strong>Core Strength:</strong> {{ $signMeta['trait'] }}</p>
        </article>
    </div>
</section>

<section class="section-cream">
    <div class="container">
        <h2 class="section-title mb-16">Explore Other Rashi Horoscopes Today</h2>
        <div class="cities-seo-grid">
            @foreach ($allRashis as $other)
                @if ($other['slug'] !== $rashi['slug'])
                    <a href="{{ route('rashifal.show', $other['slug']) }}" class="city-seo-card">
                        <div class="rashi-title-wrap">
                            <span class="rashi-icon-badge"><x-rashi-icon :slug="$other['slug']" /></span>
                            <div>
                                <strong>{{ $other['name'] }} · {{ $other['rashi'] }}</strong>
                                <span>{{ $other['love_score'] }}% Love · {{ $other['lucky_color'] }}</span>
                            </div>
                        </div>
                    </a>
                @endif
            @endforeach
        </div>
    </div>
</section>
@endsection
