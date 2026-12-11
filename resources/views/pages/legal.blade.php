@extends('layouts.app')

@section('title', $title . ' | CupDate')
@section('description', $page === 'content-policy' ? 'Read CupDate’s content and editorial standards, including community safety, café map accuracy, corrections, and advertising practices.' : 'Read CupDate (cupdate.in) ' . strtolower($title) . ' including data protection, advertising disclosures, safety standards, and member rights.')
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
                <p>CupDate (<strong>cupdate.in</strong>) collects information needed to run accounts and features. Registration details can include your name, email, date of birth, password hash, city, bio, and optional interests. Messages, reports, and uploaded content are stored when you use those features.</p>
                <p>For site analytics, we log page paths, device category, referrer host, approximate location, a hashed session identifier, and a masked IP address. Google Analytics and Google Tag Manager code may also process usage data under their own terms. We do not ask members for a street address or publish precise device coordinates in profiles.</p>
                <p>If you choose another site language, the visible public page text is sent to Microsoft Translator through our server so we can show a machine translation. Translation requests exclude member profiles, biographies, photos, and private messages. Translations may be cached for up to 30 days.</p>

                <h2>2. How We Use Your Information</h2>
                <ul>
                    <li>To operate your free CupDate profile, 1-to-1 messaging, CupTV live video, and Café Reviews.</li>
                    <li>To screen uploads, bios, and messages against spam, impersonation, and nudity via automated and human moderation.</li>
                    <li>To send essential account security, verification, or support responses when requested by you.</li>
                </ul>

                <h2>3. Cookies, Google AdSense &amp; Third-Party Advertising</h2>
                <p>CupDate uses essential session cookies to keep you signed in securely. Where Google ads are served on this site, Google and other advertising vendors may use cookies, web beacons, or similar technologies to serve and measure ads. The presence of ad code does not mean that every page currently displays ads.</p>
                <p>Third-party vendors, including Google, use cookies (such as the DoubleClick/Google advertising cookie) to serve ads based on a user's prior visits to CupDate or other websites on the internet. Google's use of advertising cookies enables it and its partners to serve ads to users based on their visit to this site and/or other sites.</p>
                <p>You may opt out of personalized advertising anytime by visiting <a href="https://www.google.com/settings/ads" target="_blank" rel="noopener noreferrer">Google Ads Settings</a> or <a href="https://www.aboutads.info/choices/" target="_blank" rel="noopener noreferrer">www.aboutads.info</a>. You can also disable cookies in your browser settings.</p>
                <p>For requests about your account or personal information, contact <a href="mailto:support@cupdate.in">support@cupdate.in</a>. Applicable privacy rights depend on where you live. We will review requests and respond as required by applicable law.</p>

                <h2>4. Data Retention, Deletion &amp; Your Rights</h2>
                <p>You can remove your profile from public discovery and close your account through Profile Settings, or contact <a href="mailto:support@cupdate.in">support@cupdate.in</a> for a data request. Account closure removes the profile from public access; some records may remain for safety, security, dispute, or legal reasons. We review privacy requests and respond as required by applicable law.</p>

            @elseif ($page === 'terms-and-conditions')
                <h2>1. Eligibility &amp; 18+ Requirement</h2>
                <p>By accessing or using CupDate (<strong>cupdate.in</strong>), you confirm that you are at least <strong>18 years of age</strong> and legally able to enter into these Terms. The service is not for minors. Accounts believed to belong to minors may be restricted or removed.</p>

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

            @elseif ($page === 'content-policy')
                <h2>1. Who CupDate Is For</h2>
                <p>CupDate is intended only for adults aged 18 and older. Content or accounts that indicate a person is under 18 are not allowed. Do not request, share, or publish a minor’s personal information or images.</p>

                <h2>2. Content We Do Not Allow</h2>
                <p>Do not post nudity or sexually explicit material, non-consensual imagery, harassment, hate, threats, impersonation, scams, spam, misleading links, illegal material, or private information about another person. Do not upload content you do not have permission to use.</p>

                <h2>3. Reviews, Local Guides &amp; Accuracy</h2>
                <p>Member café reviews should describe first-hand experiences and must not be bought, fabricated, or posted to manipulate a business’s reputation. Our editorial city guides may include map searches and recommendations; they are not a guarantee that a business is open, safe, accessible, or currently operating. Check details with the venue before visiting. CupDate does not claim a guide is a member review unless it is clearly labelled as one.</p>

                <h2>4. Dating, Astrology &amp; Generated Material</h2>
                <p>Dating and safety articles are general information, not a guarantee of a match or outcome. Daily Rashifal and compatibility readings are for entertainment and reflection; they are not factual predictions or professional advice. We aim to label generated guidance clearly and correct material errors when reported.</p>

                <h2>5. Editorial Standards &amp; Corrections</h2>
                <p>We aim to publish useful, clearly written content with accurate descriptions of CupDate features. We do not promise that every profile, review, or third-party listing has been independently verified. If you spot inaccurate information, copied material, or a policy violation, contact <a href="mailto:support@cupdate.in">support@cupdate.in</a> with the page link and details. We review reports and may edit or remove material.</p>

                <h2>6. Moderation</h2>
                <p>Use the in-product report and block controls or contact support to report a concern. Reports are reviewed by the team; response times vary. We may remove content, limit features, suspend accounts, or refer credible safety concerns to appropriate authorities. Moderation tools reduce risk but cannot prevent every harmful interaction.</p>

                <h2>7. Advertising</h2>
                <p>Where ads are displayed, they should be distinguishable from CupDate content and controls. Ads do not represent an editorial endorsement. Members must not be asked to click ads, and advertising must not be placed to resemble video, navigation, or report buttons. Use <a href="{{ route('contact') }}">Contact</a> to report an ad that appears deceptive or interferes with the site.</p>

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
