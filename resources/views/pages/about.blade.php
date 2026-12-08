@extends('layouts.app')

@section('title', 'About CupDate | Free Coffee Dating & Curated City Café Guides')
@section('description', 'Learn about CupDate (cupdate.in) — a 100% free coffee dating, CupTV live video, and curated city café guide platform connecting verified 18+ adults across 200+ cities.')

@section('content')
<section class="page-hero section-cream">
    <div class="container centered narrow">
        <span class="eyebrow-text">ABOUT CUPDATE (CUPDATE.IN)</span>
        <h1 class="page-title">Meet Someone. Share a Coffee. Create a Real Connection.</h1>
        <p class="page-subtitle">CupDate was built for thoughtful adults tired of paywalled, impersonal swiping apps. We combine 100% free messaging and CupTV live video with curated, women-friendly city café guides across 200+ Indian and global cities.</p>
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
            <p class="section-lead">From Himalayan cafés in Shimla and Dharamshala to specialty roasteries in New Delhi, Mumbai, Bengaluru, Chandigarh, and global hubs, CupDate helps verified 18+ members connect respectfully without subscription paywalls.</p>
            <ul class="clean-list mt-16">
                <li><x-icon name="check" class="cup-icon-xs" /> <strong>100% Free Forever:</strong> Messaging, CupTV live video, Coffee Moments, and Café Guides cost zero rupees.</li>
                <li><x-icon name="shield" class="cup-icon-xs" /> <strong>Active Safety Moderation:</strong> Automated anti-nudity/anti-spam screening plus human review and instant reporting.</li>
                <li><x-icon name="coffee" class="cup-icon-xs" /> <strong>Curated Local Café Maps:</strong> Neighborhood-verified daytime cafés with embedded Google Maps on every city guide.</li>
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
            <p class="muted-small mt-8">Instead of locking basic messaging behind expensive subscriptions, CupDate stays free for everyone through non-intrusive advertising and strict privacy standards.</p>
        </article>
        <article class="minimal-card">
            <h3 class="card-title">Women-Friendly First Dates</h3>
            <p class="muted-small mt-8">Every city page highlights bright, public daytime coffeehouses with community safety notes so first meetups feel comfortable and unhurried.</p>
        </article>
        <article class="minimal-card">
            <h3 class="card-title">Direct Support Desk</h3>
            <p class="muted-small mt-8">Need help with verification, café listings, or privacy? Reach our team anytime via our <a href="{{ route('contact') }}" class="text-link">Contact Page</a> or <a href="mailto:support@cupdate.in" class="text-link">support@cupdate.in</a>.</p>
        </article>
    </div>
</section>
@endsection
