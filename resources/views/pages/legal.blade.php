@extends('layouts.app')

@section('title', $title . ' | CupDate')
@section('description', 'Read CupDate (cupdate.in) ' . strtolower($title) . ' including data protection, Google AdSense cookie disclosures, user safety standards, and member rights.')
@if (!empty($canonicalUrl))
@section('canonical', $canonicalUrl)
@endif

@section('content')
<section class="page-hero section-cream">
    <div class="container narrow">
        <span class="eyebrow-text">CUPDATE TRUST &amp; POLICIES · LAST UPDATED 2026</span>
        <h1 class="page-title left">{{ $title }}</h1>
        <div class="legal-card mt-16">
            @if ($page === 'privacy-policy')
                <h2>1. Information We Collect</h2>
                <p>CupDate (<strong>cupdate.in</strong>) collects only the information necessary to provide a safe, free coffee-dating and social discovery experience. When you register, we store your display name, email address, securely hashed password, age confirmation (18+), city/region, bio, and optional interests.</p>
                <p>Your exact street coordinates are never collected or disclosed to other members. Visitor city analytics rely on privacy-preserving, hashed request metadata and are never sold to third-party data brokers.</p>

                <h2>2. How We Use Your Information</h2>
                <ul>
                    <li>To operate your free CupDate profile, 1-to-1 messaging, CupTV live video, and Café Reviews.</li>
                    <li>To screen uploads, bios, and messages against spam, impersonation, and nudity via automated and human moderation.</li>
                    <li>To send essential account security, verification, or support responses when requested by you.</li>
                </ul>

                <h2>3. Cookies, Google AdSense &amp; Third-Party Advertising</h2>
                <p>CupDate uses essential session cookies to keep you signed in securely. In addition, we partner with <strong>Google AdSense</strong> (`ca-pub-8277380491109901`) to keep CupDate 100% free forever without subscription paywalls.</p>
                <p>Third-party vendors, including Google, use cookies (such as the DoubleClick/Google advertising cookie) to serve ads based on a user's prior visits to CupDate or other websites on the internet. Google's use of advertising cookies enables it and its partners to serve ads to users based on their visit to this site and/or other sites.</p>
                <p>You may opt out of personalized advertising anytime by visiting <a href="https://www.google.com/settings/ads" target="_blank" rel="noopener noreferrer">Google Ads Settings</a> or <a href="https://www.aboutads.info/choices/" target="_blank" rel="noopener noreferrer">www.aboutads.info</a>. You can also disable cookies in your browser settings.</p>

                <h2>4. Data Retention, Deletion &amp; Your Rights</h2>
                <p>You control whether your profile appears in public discovery and can permanently delete your account and associated messages anytime from Profile Settings, or by emailing <a href="mailto:support@cupdate.in">support@cupdate.in</a>. We respond to all privacy and data-removal requests within 72 hours.</p>

            @elseif ($page === 'terms-and-conditions')
                <h2>1. Eligibility &amp; 18+ Requirement</h2>
                <p>By accessing or using CupDate (<strong>cupdate.in</strong>), you confirm that you are at least <strong>18 years of age</strong> and legally able to enter into these Terms. Accounts created by or for minors are strictly prohibited and immediately terminated.</p>

                <h2>2. Authentic Community Standards</h2>
                <p>Members must provide accurate, honest profile details. Adult or sexually explicit content, nudity, impersonation, harassment, hate speech, commercial solicitation, fake café reviews, spam, and automated scraping are strictly forbidden.</p>

                <h2>3. Free Access &amp; Moderation Rights</h2>
                <p>CupDate provides 100% free access to discovery, messaging, CupTV live video, café guides, and community features. To protect member safety, our moderation team reserves the right to screen, remove, or suspend any content or account that violates these Terms or our Community Guidelines.</p>

                <h2>4. Limitation of Liability</h2>
                <p>While CupDate actively moderates profiles and provides curated public café suggestions, members are responsible for their own offline interactions. Always meet in bright, public daytime cafés and follow our <a href="{{ route('safety-center') }}">Safety Center</a> guidance.</p>

            @elseif ($page === 'community-guidelines')
                <h2>1. Respect &amp; Consent First</h2>
                <p>CupDate exists for genuine friendships, thoughtful conversations, and safe daytime coffee meetups. Treat every member with dignity. Unsolicited explicit messages, pressure, or disrespectful behavior results in immediate account suspension.</p>

                <h2>2. Zero Nudity, Zero Spam, Zero Scams</h2>
                <p>Every photo, Coffee Moment, and message is screened against nudity, external scam links, financial solicitation, and spam. Never share banking details, OTPs, or private home addresses with someone you have just met online.</p>

                <h2>3. Honest Café Reviews</h2>
                <p>When reviewing cafés on CupDate, share authentic first-hand observations about seating, lighting, staff friendliness, coffee quality, and daytime safety so other members—especially women—can choose comfortable meetup spots.</p>

            @else
                <h2>1. Daytime Public Café Rule</h2>
                <p>For any first in-person meetup, always choose a well-lit, busy public café during daytime hours. Explore our curated city café guides with embedded Google Maps so you can check the neighborhood and transit options in advance.</p>

                <h2>2. Start with a 5-Minute CupTV Video Hello</h2>
                <p>Before sharing personal contact details or meeting in person, use CupDate's encrypted 1-to-1 chat or browser video call to verify comfort and chemistry.</p>

                <h2>3. Protect Your Privacy &amp; Report Immediately</h2>
                <p>Keep conversations inside CupDate until you feel completely comfortable. Tell a trusted friend where you are going, arrange your own transport, and use our one-click Block &amp; Report tools or email <a href="mailto:support@cupdate.in">support@cupdate.in</a> if anything feels off.</p>
            @endif
        </div>
    </div>
</section>
@endsection
