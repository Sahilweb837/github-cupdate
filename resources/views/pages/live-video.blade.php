@extends('layouts.app')

@section('title', 'CupTV | Free Live Video Chat, OmeTV & Omegle Alternative (Nudity-Free) | CupDate')
@section('description', 'Join CupTV on CupDate for 100% free, nudity-free live random video chat and double full-screen split video calls. Safe Omegle & OmeTV alternative with screenshot abuse reporting.')

@push('head')
<script type="application/ld+json">
{
    "@@context": "https://schema.org",
    "@@type": "BreadcrumbList",
    "itemListElement": [
        {"@@type": "ListItem", "position": 1, "name": "Home", "item": "{{ url('/') }}"},
        {"@@type": "ListItem", "position": 2, "name": "Discover", "item": "{{ route('public.discover') }}"},
        {"@@type": "ListItem", "position": 3, "name": "Truth & Dare", "item": "{{ route('games.truth-dare') }}"},
        {"@@type": "ListItem", "position": 4, "name": "Astrology", "item": "{{ route('astrology.index') }}"},
        {"@@type": "ListItem", "position": 5, "name": "CupTV Free Live Video Chat", "item": "{{ route('live-video.index') }}"}
    ]
}
</script>
<script type="application/ld+json">
{
    "@@context": "https://schema.org",
    "@@type": "WebApplication",
    "name": "CupTV Free Live Random Video Chat & OmeTV Alternative",
    "url": "{{ \App\Services\SeoService::canonicalForPath('/live-video') }}",
    "applicationCategory": "SocialNetworkingApplication",
    "operatingSystem": "Web, Android, iOS",
    "offers": {
        "@@type": "Offer",
        "price": "0",
        "priceCurrency": "INR"
    },
    "description": "Free 100% nudity-free live random video chat with double full-screen split view, encrypted WebRTC calling, and instant screenshot abuse reporting to moderators."
}
</script>
<script type="application/ld+json">
{
    "@@context": "https://schema.org",
    "@@type": "FAQPage",
    "mainEntity": [
        {
            "@@type": "Question",
            "name": "Is CupTV free live video chat a nudity-free OmeTV and Omegle alternative?",
            "acceptedAnswer": {
                "@@type": "Answer",
                "text": "Yes. CupTV is 100% free with zero paywalls and enforces a strict zero-nudity 18+ safety rule. Any inappropriate video or spam can be reported in one tap with an automatic screenshot sent to CupDate moderators."
            }
        },
        {
            "@@type": "Question",
            "name": "How does the Double Full-Screen split video view work?",
            "acceptedAnswer": {
                "@@type": "Answer",
                "text": "Tap Double Fullscreen on CupTV to expand both your camera and your match into a large 50/50 split full-screen stage on desktop and mobile while keeping Next Match, Mute, Cam, and Report controls accessible."
            }
        },
        {
            "@@type": "Question",
            "name": "What happens when I capture a screenshot and report abuse on live video?",
            "acceptedAnswer": {
                "@@type": "Answer",
                "text": "CupTV captures the active video frame, saves your report and screenshot securely for the CupDate admin moderation team, immediately disconnects the call, and matches you with someone new."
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
            <a href="{{ route('public.discover') }}">Discover</a><span>/</span>
            <a href="{{ route('games.truth-dare') }}">Truth &amp; Dare</a><span>/</span>
            <a href="{{ route('astrology.index') }}">Astrology</a><span>/</span>
            <span>CupTV Random Video</span>
        </nav>
        <div class="live-hero-head mt-12">
            <div>
                <span class="eyebrow-pill"><span class="online-dot"></span> CUPTV RANDOM VIDEO · 100% FREE ONLINE TALK</span>
                <h1 class="page-title left mt-12">CupTV: Free Online Talk &amp; Live Video Call</h1>
                <p class="page-subtitle left">Instant 1-to-1 encrypted WebRTC online video calls and free online talk across 200+ Indian cities &amp; global hubs. Zero subscriptions, one-tap Next, and strict zero-nudity safety.</p>
            </div>
            <div class="live-stats-card">
                <div class="live-stat-row">
                    <span>Active Visitors</span>
                    <strong data-live-visitors>{{ $stats['active_visitors'] }}</strong>
                </div>
                <div class="live-stat-row">
                    <span>Members Online</span>
                    <strong data-live-members>{{ $stats['online_members'] }}</strong>
                </div>
                <div class="live-stat-row">
                    <span>In Video Queue</span>
                    <strong id="liveQueueCount">{{ $stats['live_video_active'] }}</strong>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section-white">
    <div class="container">
        <div class="ometv-shell"
             id="ometvApp"
             data-join-url="{{ route('live-video.join') }}"
             data-poll-url="{{ route('live-video.poll') }}"
             data-signal-url="{{ route('live-video.signal') }}"
             data-chat-url="{{ route('live-video.chat') }}"
             data-leave-url="{{ route('live-video.leave') }}"
             data-report-url="{{ route('live-video.report') }}">

            <div class="ometv-stage-col" id="ometvVideosStage">
                <div class="ometv-videos-grid" id="ometvVideosGrid">
                    <div class="ometv-video-box is-remote">
                        <video id="omeRemoteVideo" autoplay playsinline></video>
                        <div id="omeRemoteOverlay" class="ometv-overlay">
                            <x-icon name="video" class="cup-icon-lg" />
                            <strong id="omePartnerLabel">Click "Start Live Match" to connect</strong>
                            <p id="omeStatusSub">100% Free · Nudity-Free · Encrypted WebRTC</p>
                        </div>
                        <span class="ometv-badge" id="omePartnerBadge" hidden>Connected</span>
                    </div>

                    <div class="ometv-video-box is-self">
                        <video id="omeLocalVideo" autoplay muted playsinline></video>
                        <div id="omeLocalOverlay" class="ometv-overlay">
                            <x-icon name="user" class="cup-icon-md" />
                            <span>Your Camera Preview</span>
                        </div>
                        <span class="ometv-badge">{{ $me ? $me->firstName() : 'You (Guest)' }}</span>
                    </div>
                </div>

                <div class="ometv-controls">
                    <select id="omeTargetGender" aria-label="Who to match with">
                        <option value="everyone">Match: Everyone</option>
                        <option value="female">Match: Women</option>
                        <option value="male">Match: Men</option>
                    </select>
                    <select id="omeCountry" aria-label="Region">
                        <option value="all">Region: All World</option>
                        <option value="India">India</option>
                        <option value="Himachal Pradesh">Himachal Pradesh</option>
                        <option value="Delhi NCR">Delhi NCR</option>
                        <option value="Mumbai">Mumbai</option>
                        <option value="Bengaluru">Bengaluru</option>
                        <option value="Chandigarh">Chandigarh</option>
                        <option value="United States">United States</option>
                        <option value="United Kingdom">United Kingdom</option>
                        <option value="Canada">Canada</option>
                        <option value="Dubai & UAE">Dubai &amp; UAE</option>
                    </select>
                    <button type="button" id="omeStartBtn" class="btn btn-pink btn-sm">Start Live Match</button>
                    <button type="button" id="omeNextBtn" class="btn btn-coffee btn-sm" disabled>Next Match</button>
                    <button type="button" id="omeFullscreenBtn" class="btn btn-outline btn-sm">Double Fullscreen</button>
                    <button type="button" id="omeSwapBtn" class="btn btn-outline btn-sm">Swap Views</button>
                    <button type="button" id="omeMuteBtn" class="btn btn-outline btn-sm" disabled>Mute</button>
                    <button type="button" id="omeCamBtn" class="btn btn-outline btn-sm" disabled>Cam Off</button>
                    <button type="button" id="omeStopBtn" class="btn btn-outline btn-sm" disabled>Stop</button>
                    <button type="button" id="omeReportBtn" class="btn btn-danger-outline btn-sm" disabled>Report + Screenshot</button>
                </div>

                <div class="safety-strip mt-12">
                    <x-icon name="shield" class="cup-icon-xs" />
                    <span><strong>Nudity-Free 18+ Policy:</strong> Zero tolerance for nudity, flashing, harassment, or spam. Tap <em>Report + Screenshot</em> anytime to capture the frame for CupDate admins and disconnect immediately.</span>
                </div>
            </div>

            <aside class="ometv-chat-col">
                <div class="ometv-chat-head">
                    <strong>Live Room Chat</strong>
                    <span class="muted-small">Filtered for spam &amp; safety</span>
                </div>
                <div id="omeChatFeed" class="ometv-chat-feed">
                    <div class="muted-small">Connect with a match to chat live alongside video.</div>
                </div>
                <form id="omeChatForm" class="ometv-chat-form">
                    <input type="text" id="omeChatInput" placeholder="Say hello respectfully..." maxlength="300" disabled>
                    <button type="submit" id="omeChatSend" class="btn btn-pink btn-sm" disabled>Send</button>
                </form>
                <div class="ometv-join-box mt-12">
                    <strong>Icebreaker Idea on Call?</strong>
                    <p class="muted-small">Open our 4-Player Wheel or draw a clean Truth or Dare question anytime.</p>
                    <a href="{{ route('games.truth-dare') }}" class="btn btn-outline btn-xs btn-full mt-8">Open Truth or Dare Wheel</a>
                </div>
                @guest
                    <div class="ometv-join-box mt-12">
                        <strong>Want to save matches &amp; schedule coffee dates?</strong>
                        <p class="muted-small">Join CupDate free forever in 20 seconds.</p>
                        <a href="{{ route('register') }}" class="btn btn-pink btn-xs btn-full mt-8">Join Now - 100% Free</a>
                    </div>
                @endguest
            </aside>
        </div>
    </div>
</section>

<div id="omeReportModal" class="video-report-modal" hidden role="dialog" aria-modal="true" aria-labelledby="omeReportTitle">
    <div class="video-report-card">
        <h2 id="omeReportTitle">Report Abuse &amp; Capture Screenshot</h2>
        <p class="muted-small">This captures the active video frame and sends it directly to CupDate moderators, then immediately disconnects you.</p>
        <div class="video-report-preview-wrap mt-12">
            <img id="omeReportPreviewImg" alt="Captured video report preview" hidden>
            <div id="omeReportNoFrame" class="muted-small">Active remote video frame will be attached if available.</div>
        </div>
        <form id="omeReportForm" class="stack-sm mt-12">
            <label for="omeReportReason">Reason</label>
            <select id="omeReportReason" required>
                <option value="Nudity or Sexual Content">Nudity or Sexual Content</option>
                <option value="Harassment or Hate Speech">Harassment or Hate Speech</option>
                <option value="Spam or Scam Link">Spam or Scam Link</option>
                <option value="Underage or Fake Cam">Underage or Fake Cam</option>
                <option value="Other Safety Violation">Other Safety Violation</option>
            </select>
            <label for="omeReportDetails">Additional Details (Optional)</label>
            <textarea id="omeReportDetails" rows="2" maxlength="1000" placeholder="Briefly describe what happened..."></textarea>
            <div class="video-report-actions">
                <button type="button" id="omeReportCancel" class="btn btn-outline btn-sm">Cancel</button>
                <button type="submit" id="omeReportSubmit" class="btn btn-pink btn-sm">Submit Report &amp; Next Match</button>
            </div>
        </form>
    </div>
</div>

<section class="section-tint">
    <div class="container">
        <div class="section-head">
            <span class="eyebrow-text">FREE OMEGLE &amp; OMETV ALTERNATIVE</span>
            <h2 class="section-title">Why CupTV Is Built for Safe, Nudity-Free Live Video Chat</h2>
        </div>
        <div class="features-grid">
            <article class="feature-card">
                <h3>Double Full-Screen Split View</h3>
                <p>Switch seamlessly into a full-viewport 50/50 split stage so both cameras stay crisp on desktop and mobile with instant Next Match and Swap Views controls.</p>
            </article>
            <article class="feature-card">
                <h3>1-Tap Screenshot Abuse Reporting</h3>
                <p>Unlike unmoderated random cams, CupTV captures a timestamped video frame on report, saves it to our admin moderation queue, and disconnects immediately.</p>
            </article>
            <article class="feature-card">
                <h3>100% Free Forever Worldwide</h3>
                <p>No coins, no tokens, and no paywall to filter by country or Indian city. Meet verified coffee-first members across Delhi, Shimla, Mumbai, Bengaluru, and worldwide.</p>
            </article>
        </div>

        <div class="faq-list mt-32">
            <details class="faq-item" open>
                <summary>Is CupTV free live video chat really nudity-free and moderated?</summary>
                <p>Yes. CupDate enforces a zero-tolerance anti-nudity and anti-spam rule for 18+ members. Every report submitted with a captured screenshot goes directly to CupDate moderators for account warning or permanent suspension.</p>
            </details>
            <details class="faq-item">
                <summary>Can I use Double Full-Screen mode on both mobile and desktop?</summary>
                <p>Yes. Clicking Double Fullscreen expands both your camera and your partner's video into a 50/50 split full screen (side-by-side on desktop, stacked on mobile) with quick-access Mute, Camera, Next, and Report buttons.</p>
            </details>
            <details class="faq-item">
                <summary>Explore related CupDate experiences</summary>
                <p>
                    <a href="{{ route('seo.free-video') }}">Free Live Video Chat Guide</a> ·
                    <a href="{{ route('seo.omegle-alt') }}">Omegle &amp; OmeTV Safe Alternative</a> ·
                    <a href="{{ route('games.truth-dare') }}">Truth or Dare 4-Player Wheel</a> ·
                    <a href="{{ route('cities') }}">1,000+ City Dating Hubs</a> ·
                    <a href="{{ route('safety') }}">Safety Center</a>
                </p>
            </details>
        </div>
    </div>
</section>
@endsection
