@extends('layouts.app')

@section('title', 'About CupDate | Adult Dating, Social Discovery & Coffee Meetups')
@section('description', 'Learn about CupDate, an adults-only social discovery platform with profile browsing, messaging, optional browser video, and coffee meetup ideas.')

@section('content')
<section class="page-hero section-cream">
    <div class="container centered narrow">
        <span class="eyebrow-text">ABOUT CUPDATE (CUPDATE.IN)</span>
        <h1 class="page-title">Meet Someone. Share a Coffee. Create a Real Connection.</h1>
        <p class="page-subtitle">CupDate is an adults-only social discovery platform built around respectful conversations and low-pressure coffee meetups. Members can browse profiles, message, use browser video where available, and explore local coffee shop map searches.</p>
    </div>
</section>

<section class="section-white">
    <div class="container editorial-grid">
        <div>
            <img src="{{ asset('images/real-couple-shimla.jpg') }}" alt="Couple smiling over coffee at a sunlit cafe window on CupDate" loading="lazy" class="editorial-photo">
        </div>
        <div>
            <span class="eyebrow-text">OUR EDITORIAL &amp; COMMUNITY MISSION</span>
            <h2 class="section-title">Less Swiping. More Safe, Meaningful Coffee Dates.</h2>
            <p class="section-lead">CupDate is intended for people aged 18 and older. The platform includes profile discovery, messaging, member reports, and optional browser video. Local matches depend on the number of active members in each area.</p>
            <ul class="clean-list mt-16">
                <li><x-icon name="check" class="cup-icon-xs" /> <strong>Core features:</strong> Profile discovery and messaging are currently available without a paid subscription.</li>
                <li><x-icon name="shield" class="cup-icon-xs" /> <strong>Community safety:</strong> Community rules prohibit nudity, harassment, scams, and spam; members can report or block accounts.</li>
                <li><x-icon name="coffee" class="cup-icon-xs" /> <strong>Local coffee searches:</strong> City pages offer Google Maps searches and general meetup ideas. Check venue details directly before visiting.</li>
            </ul>
            <div class="tag-list mt-16">
                @foreach ($cities as $city)
                    <span class="tag-soft">{{ $city->name }}</span>
                @endforeach
            </div>
        </div>
    </div>
</section>

<section class="section-cream">
    <div class="container cards-grid-3">
        <article class="minimal-card">
            <h3 class="card-title">Transparent &amp; Ad-Supported</h3>
            <p class="muted-small mt-8">Core profile discovery and messaging are currently free. Ads may appear on some pages when the advertising service is enabled and serves an ad; advertising does not guarantee approval or availability.</p>
        </article>
        <article class="minimal-card">
            <h3 class="card-title">Women-Friendly First Dates</h3>
            <p class="muted-small mt-8">Our safety guidance recommends meeting in a public place, planning your own transport, and checking venue details before you go. Map searches are suggestions, not venue inspections.</p>
        </article>
        <article class="minimal-card">
            <h3 class="card-title">Direct Support Desk</h3>
            <p class="muted-small mt-8">Need help with verification, café listings, or privacy? Reach our team anytime via our <a href="{{ route('contact') }}" class="text-link">Contact Page</a> or <a href="mailto:support@cupdate.in" class="text-link">support@cupdate.in</a>.</p>
        </article>
    </div>
</section>

<section class="section-white">
    <div class="container narrow">
        <article class="minimal-card">
            <h2 class="card-title">How CupDate creates and corrects content</h2>
            <p class="muted-small mt-8">Product pages describe current platform features. City map searches are not member reviews. Daily Rashifal and compatibility readings are for entertainment, not factual predictions. We review reported errors and may update or remove content.</p>
            <a href="{{ route('content-policy') }}" class="text-link mt-8">Read our Content &amp; Editorial Policy</a>
        </article>
    </div>
</section>
@endsection
