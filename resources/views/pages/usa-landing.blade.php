@extends('layouts.app')

@section('title', $page['title'])
@section('description', $page['description'])
@section('canonical', $canonicalUrl)

@push('head')
<script type="application/ld+json">
{
    "@@context": "https://schema.org",
    "@@type": "BreadcrumbList",
    "itemListElement": [
        {"@@type": "ListItem", "position": 1, "name": "Home", "item": "{{ url('/') }}"},
        {"@@type": "ListItem", "position": 2, "name": "USA Coffee Dating", "item": "{{ url('/usa/best-coffee-dating-website.html') }}"},
        {"@@type": "ListItem", "position": 3, "name": "CupTV Live Video", "item": "{{ route('live-video.index') }}"},
        {"@@type": "ListItem", "position": 4, "name": "All Dating Alternatives", "item": "{{ url('/usa/dating-websites-alternatives.html') }}"},
        {"@@type": "ListItem", "position": 5, "name": "{{ addslashes($page['city']) }}", "item": "{{ $canonicalUrl }}"}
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
            "name": "Is CupDate a 100% free coffee dating website in {{ addslashes($page['city']) }}?",
            "acceptedAnswer": {
                "@@type": "Answer",
                "text": "Yes. Messaging, discovering profiles, Friend TV / CupTV live video chat, and browsing local restaurant and cafe recommendations in {{ addslashes($page['city']) }} cost $0 with no subscriptions."
            }
        },
        {
            "@@type": "Question",
            "name": "How does CupTV compare to Omegle, OmeTV, and paid dating apps in the USA?",
            "acceptedAnswer": {
                "@@type": "Answer",
                "text": "CupTV offers free Double Full-Screen split live video, strict zero-nudity moderation, 1-tap screenshot abuse reporting, and zero coin packs or monthly paywalls."
            }
        },
        {
            "@@type": "Question",
            "name": "Can restaurants and hotels in {{ addslashes($page['city']) }} list themselves online?",
            "acceptedAnswer": {
                "@@type": "Answer",
                "text": "Yes. Local restaurants, hotels, and cafes can add or update their venue free through List Your Business Online on CupDate Shops."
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
            <a href="{{ url('/usa/best-coffee-dating-website.html') }}">USA Dating</a><span>/</span>
            <a href="{{ url('/usa/usa-and-online-free-tv.html') }}">USA Online Free TV</a><span>/</span>
            <a href="{{ url('/usa/friend-tv.html') }}">Friend TV</a><span>/</span>
            <span>{{ $page['city'] }}</span>
        </nav>

        <span class="eyebrow-pill mt-12">CUPDATE USA · {{ strtoupper($page['state']) }} · 100% FREE FOREVER ($0)</span>
        <h1 class="page-title left mt-12">{{ $page['h1'] }}</h1>
        <p class="page-subtitle left">{{ $page['intro'] }}</p>

        <div class="hero-actions mt-16">
            <a href="{{ route('register') }}" class="btn btn-pink">Join Free ($0)</a>
            <a href="{{ route('live-video.index') }}" class="btn btn-coffee">Start CupTV / Friend TV Live Video</a>
            <a href="{{ route('shops.index', ['city' => $page['city'] === 'United States' ? '' : $page['city']]) }}" class="btn btn-outline">Local Restaurants &amp; Cafés</a>
        </div>
    </div>
</section>

<section class="section-white">
    <div class="container">
        <div class="section-head">
            <span class="eyebrow-text">ALL DATING WEBSITES &amp; FREE ALTERNATIVES</span>
            <h2 class="section-title">Why Singles Choose CupDate Over Paid Dating Apps &amp; Unmoderated Cams</h2>
        </div>

        <div class="usa-matrix-wrap mt-16">
            <table class="usa-alt-table">
                <thead>
                    <tr>
                        <th>Platform</th>
                        <th>Typical Paywall / Limitation</th>
                        <th>CupDate &amp; CupTV Free Alternative</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($alternatives as $row)
                        <tr>
                            <td><strong>{{ $row['platform'] }}</strong></td>
                            <td>{{ $row['limit'] }}</td>
                            <td><strong>{{ $row['cupdate'] }}</strong></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</section>

<x-city-business-listings :cityName="$page['city'] === 'United States' ? null : $page['city']" :stateName="$page['state']" />

<section class="section-white">
    <div class="container">
        <div class="section-head">
            <span class="eyebrow-text">FREQUENTLY ASKED QUESTIONS</span>
            <h2 class="section-title">Questions About {{ $page['city'] }} Free Coffee Dating &amp; Online Free TV</h2>
        </div>
        <div class="faq-list mt-16">
            <details class="faq-item" open>
                <summary>Is CupDate really free in {{ $page['city'] }}?</summary>
                <p>Yes. Creating a profile, sending messages, using CupTV / Friend TV double full-screen live video, and reading restaurant &amp; café reviews cost $0.</p>
            </details>
            <details class="faq-item">
                <summary>How does CupTV stay nudity-free compared to Omegle or random chat sites?</summary>
                <p>CupTV enforces a strict 18+ zero-nudity policy. Anyone can click <em>Report + Screenshot</em> to capture the video frame directly for CupDate moderators and disconnect instantly.</p>
            </details>
            <details class="faq-item">
                <summary>Explore More USA &amp; Global Pages (.html)</summary>
                <p class="usa-link-cloud">
                    @foreach ($relatedUsa as $rel)
                        <a href="{{ url('/usa/' . $rel['slug'] . '.html') }}" class="filter-chip">{{ $rel['city'] === 'United States' ? $rel['state'] : $rel['city'] }}</a>
                    @endforeach
                </p>
            </details>
        </div>
    </div>
</section>
@endsection
