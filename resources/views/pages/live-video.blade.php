@extends('layouts.app')

@section('title', 'CupTV | Free Online Talk & Live Video Call Dating | CupDate')
@section('description', 'Use CupTV on CupDate for 100% free online talk and encrypted 1-to-1 online video calls with verified singles across 200+ cities - no paywalls.')

@push('head')
<script type="application/ld+json">
{
    "@@context": "https://schema.org",
    "@@type": "WebApplication",
    "name": "CupTV Free Online Talk & Live Video Call",
    "url": "{{ \App\Services\SeoService::canonicalForPath('/live-video') }}",
    "applicationCategory": "SocialNetworkingApplication",
    "operatingSystem": "Web, Android, iOS",
    "offers": {
        "@@type": "Offer",
        "price": "0",
        "priceCurrency": "INR"
    },
    "description": "Free 100% moderated live random video call and free online talk platform across 200+ Indian cities and worldwide with anti-nudity and anti-spam safety."
}
</script>
<script type="application/ld+json">
{
    "@@context": "https://schema.org",
    "@@type": "FAQPage",
    "mainEntity": [
        {
            "@@type": "Question",
            "name": "Is CupTV free online talk and video calling really 100% free?",
            "acceptedAnswer": {
                "@@type": "Answer",
                "text": "Yes. CupTV on CupDate provides 100% free online talk, live random video matching, and 1-to-1 encrypted browser video calls with zero coins, tokens, or paid subscriptions."
            }
        },
        {
            "@@type": "Question",
            "name": "How does CupTV online video call keep women and members safe?",
            "acceptedAnswer": {
                "@@type": "Answer",
                "text": "CupTV enforces strict zero-nudity and anti-spam rules, peer-to-peer WebRTC encryption, one-tap Next Match skipping, and instant Safety Report moderation."
            }
        },
        {
            "@@type": "Question",
            "name": "Can I choose a city or region for free online talk on CupTV?",
            "acceptedAnswer": {
                "@@type": "Answer",
                "text": "Yes. You can filter CupTV live video calls by India, Himachal Pradesh, Delhi NCR, Mumbai, Bengaluru, Chandigarh, or global regions before starting your match."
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

            <div class="ometv-stage-col">
                <div class="ometv-videos-grid">
                    <div class="ometv-video-box">
                        <video id="omeRemoteVideo" autoplay playsinline></video>
                        <div id="omeRemoteOverlay" class="ometv-overlay">
                            <x-icon name="video" class="cup-icon-lg" />
                            <strong id="omePartnerLabel">Click "Start Live Match" to connect</strong>
                            <p id="omeStatusSub">100% Free · Moderated &amp; Encrypted WebRTC</p>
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
                    <button type="button" id="omeNextBtn" class="btn btn-coffee btn-sm" disabled>Next Match →</button>
                    <button type="button" id="omeMuteBtn" class="btn btn-outline btn-sm" disabled>Mute</button>
                    <button type="button" id="omeCamBtn" class="btn btn-outline btn-sm" disabled>Cam Off</button>
                    <button type="button" id="omeStopBtn" class="btn btn-outline btn-sm" disabled>Stop</button>
                    <button type="button" id="omeReportBtn" class="btn btn-outline btn-sm" disabled>Report / Safety</button>
                </div>

                <div class="safety-strip mt-12">
                    <x-icon name="shield" class="cup-icon-xs" />
                    <span>Zero-nudity &amp; anti-spam rule strictly enforced. Inappropriate behavior triggers instant disconnect and report logging.</span>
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

<section class="section-cream">
    <div class="container">
        <div class="section-heading centered">
            <span class="eyebrow-text">WHY CUPTV LIVE VIDEO</span>
            <h2 class="section-title">Safe Free Online Talk &amp; Face-to-Face Chemistry Before Your Coffee Date</h2>
            <p class="section-lead">Meet real people instantly through encrypted browser video calls without downloading an app or paying for video coins.</p>
        </div>
        <div class="cards-grid-3 mt-24">
            <article class="minimal-card">
                <h3 class="card-title">Instant 1-to-1 Online Video Call</h3>
                <p class="muted-small mt-8">Start a live face-to-face conversation in one click using secure WebRTC directly in Chrome, Safari, or mobile browsers - zero app install required.</p>
            </article>
            <article class="minimal-card">
                <h3 class="card-title">Free Online Talk &amp; Live Room Chat</h3>
                <p class="muted-small mt-8">Prefer typing first or talking while on video? Every CupTV match includes real-time filtered text chat and Truth or Dare icebreakers.</p>
            </article>
            <article class="minimal-card">
                <h3 class="card-title">Verified Safety &amp; Instant Skip</h3>
                <p class="muted-small mt-8">Strict anti-nudity and anti-spam rules protect every session. Tap <strong>Next Match</strong> or <strong>Report / Safety</strong> anytime with zero friction.</p>
            </article>
        </div>
    </div>
</section>

<section class="section-white">
    <div class="container narrow">
        <div class="section-heading centered">
            <span class="eyebrow-text">CUPTV VIDEO FAQ</span>
            <h2 class="section-title">Frequently Asked Questions About CupTV Free Online Talk &amp; Video Calls</h2>
        </div>
        <div class="faq-list mt-16" data-faq-accordion>
            <div class="faq-item is-open">
                <button type="button" class="faq-question" aria-expanded="true">
                    <span>Is CupTV free online talk and video calling really 100% free?</span>
                    <span class="faq-chevron" aria-hidden="true">+</span>
                </button>
                <div class="faq-answer"><p>Yes. CupTV on CupDate provides 100% free online talk, live random video matching, and 1-to-1 encrypted browser video calls with zero coins, tokens, or paid subscriptions.</p></div>
            </div>
            <div class="faq-item">
                <button type="button" class="faq-question" aria-expanded="false">
                    <span>How does CupTV online video call keep women and members safe?</span>
                    <span class="faq-chevron" aria-hidden="true">+</span>
                </button>
                <div class="faq-answer"><p>CupTV enforces strict zero-nudity and anti-spam rules, peer-to-peer WebRTC encryption, one-tap Next Match skipping, and instant Safety Report moderation.</p></div>
            </div>
            <div class="faq-item">
                <button type="button" class="faq-question" aria-expanded="false">
                    <span>Can I choose a city or region for free online talk on CupTV?</span>
                    <span class="faq-chevron" aria-hidden="true">+</span>
                </button>
                <div class="faq-answer"><p>Yes. You can filter CupTV live video calls by India, Himachal Pradesh, Delhi NCR, Mumbai, Bengaluru, Chandigarh, or global regions before starting your match.</p></div>
            </div>
        </div>
    </div>
</section>
@endsection
