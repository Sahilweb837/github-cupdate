<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#6B162E">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @php
        $canonicalUrl = trim($__env->yieldContent('canonical')) ?: \App\Services\SeoService::canonicalForRequest(request());
        $robotsContent = trim($__env->yieldContent('robots')) ?: (request()->hasAny(['filter', 'sort', 'q', 'city', 'interest', 'tag', 'utm_source', 'utm_medium', 'utm_campaign', 'fbclid', 'gclid', 'ref']) ? 'noindex, follow' : 'index, follow, max-image-preview:large');
        $liveSnapshot = app(\App\Services\LiveStatsService::class)->snapshot();
    @endphp
    <title>@yield('title', \App\Models\SiteSetting::getValue('seo_default_title', 'CupDate | Best Free Online Dating Website & Coffee Dates'))</title>
    <meta name="description" content="@yield('description', \App\Models\SiteSetting::getValue('seo_default_description', 'CupDate is the best free online dating website for coffee dates, free online talk, CupTV live video calls, and verified café reviews across 200+ cities.'))">
    <meta name="robots" content="{{ $robotsContent }}">
    <link rel="canonical" href="{{ $canonicalUrl }}">
    <link rel="alternate" hreflang="en" href="{{ $canonicalUrl }}">
    <link rel="alternate" hreflang="x-default" href="{{ $canonicalUrl }}">
    <link rel="manifest" href="{{ asset('manifest.webmanifest') }}">
    <link rel="alternate" type="text/plain" title="LLMs.txt" href="{{ \App\Services\SeoService::canonicalForPath('/llms.txt') }}">
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/cupdate-logo.svg') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/cupdate-logo.jpg') }}">
    <meta property="og:site_name" content="CupDate">
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:title" content="@yield('title', 'CupDate | Free CupTV Video and Coffee Dating')">
    <meta property="og:description" content="@yield('description', 'Meet verified people across India and global cities, chat free, use CupTV live video, and read cafe reviews.')">
    <meta property="og:url" content="{{ $canonicalUrl }}">
    <meta property="og:image" content="@yield('og_image', asset('images/cupdate-scene.svg'))">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('title', 'CupDate')">
    <meta name="twitter:description" content="@yield('description', '100% Free Coffee & Live Video Dating Across India & Worldwide.')">
    <link rel="dns-prefetch" href="https://fonts.googleapis.com">
    <link rel="dns-prefetch" href="https://fonts.gstatic.com">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500;1,600&family=JetBrains+Mono:wght@500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet" media="print" onload="this.media='all'">
    <noscript><link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500;1,600&family=JetBrains+Mono:wght@500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet"></noscript>
    @stack('preload')
    <script type="application/ld+json">
    {
        "@@context": "https://schema.org",
        "@@graph": [
            {
                "@@type": "Organization",
                "name": "CupDate",
                "url": "https://cupdate.in",
                "logo": "{{ asset('images/cupdate-logo.svg') }}",
                "slogan": "Meet Someone. Share a Coffee. Create a Connection.",
                "contactPoint": {
                    "@@type": "ContactPoint",
                    "email": "support@cupdate.in",
                    "contactType": "customer support"
                }
            },
            {
                "@@type": "WebSite",
                "name": "CupDate",
                "url": "https://cupdate.in",
                "potentialAction": {
                    "@@type": "SearchAction",
                    "target": "https://cupdate.in/discover?q={search_term_string}",
                    "query-input": "required name=search_term_string"
                }
            },
            {
                "@@type": "LocalBusiness",
                "name": "CupDate Coffee Dating & Social Discovery",
                "url": "https://cupdate.in",
                "image": "{{ asset('images/cupdate-logo.svg') }}",
                "priceRange": "Free ($0)",
                "email": "support@cupdate.in",
                "address": {
                    "@@type": "PostalAddress",
                    "addressLocality": "Shimla",
                    "addressRegion": "Himachal Pradesh",
                    "addressCountry": "IN"
                },
                "areaServed": ["India", "United States", "United Kingdom", "Canada", "UAE"]
            }
        ]
    }
    </script>
    <script async src="https://www.googletagmanager.com/gtm.js?id=GTM-KBH9GHLZ"></script>
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-L6T9PP7DW0"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());
      gtag('config', 'G-L6T9PP7DW0');
    </script>
    <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-8277380491109901"
         crossorigin="anonymous"></script>
    @stack('head')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="cupdate-body" data-live-stats-url="{{ route('live-stats') }}" data-translate-url="{{ route('translate') }}" data-daily-rashifal-url="{{ route('daily-rashifal') }}">
    <div id="cupPageProgress" class="page-progress-bar" aria-hidden="true"></div>

    <div class="top-promo-bar">
        <div class="container top-promo-inner">
            <div class="top-promo-left">
                <span class="free-badge-pill">100% FREE FOREVER · NO PAID SUBSCRIPTION</span>
                <span class="top-promo-text">Free Chat, CupTV Live Video &amp; Coffee Dates across 100+ Indian Cities &amp; Global</span>
            </div>
            <div class="top-promo-right">
                <span class="live-visitor-pill" title="Real-time active visitors right now">
                    <span class="online-dot"></span>
                    <strong data-live-visitors>{{ $liveSnapshot['active_visitors'] }}</strong> live ·
                    <strong data-live-members>{{ $liveSnapshot['online_members'] }}</strong> online
                </span>
                @guest
                    <a href="{{ route('register') }}" class="top-join-btn">Join Free →</a>
                @endguest
            </div>
        </div>
    </div>

    <header class="site-header">
        <div class="container header-inner">
            <a href="{{ route('home') }}" class="brand-logo" aria-label="CupDate.in Home">
                <img src="{{ asset('images/cupdate-logo.svg') }}" alt="CupDate.in Logo" class="brand-logo-img" width="40" height="36">
                <span class="brand-text">CupDate<span>.in</span></span>
            </a>

            <nav class="site-nav" id="siteNav" aria-label="Primary Navigation">
                <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'is-active' : '' }}">Home</a>
                <a href="{{ route('public.discover') }}" class="nav-link {{ request()->routeIs('public.discover') ? 'is-active' : '' }}">Discover</a>
                <a href="{{ route('live-video.index') }}" class="nav-link {{ request()->routeIs('live-video.*') ? 'is-active' : '' }}">CupTV Video</a>
                <a href="{{ route('games.truth-dare') }}" class="nav-link {{ request()->routeIs('games.*') ? 'is-active' : '' }}">Truth &amp; Dare</a>
                <a href="{{ route('travel.groups') }}" class="nav-link {{ request()->routeIs('travel.*') ? 'is-active' : '' }}">Travel</a>
                <a href="{{ route('astrology.index') }}" class="nav-link {{ request()->routeIs('astrology.*', 'daily-rashifal') ? 'is-active' : '' }}">Astrology</a>
                <a href="{{ route('cities') }}" class="nav-link {{ request()->routeIs('cities', 'seo.city') ? 'is-active' : '' }}">Cities</a>
            </nav>

            <div class="header-actions">
                @php($siteLanguages = \App\Data\SeoAstrology::supportedLanguages())
                <label class="sr-only" for="siteLanguage">Website language</label>
                <select id="siteLanguage" class="site-language-select" aria-label="Website language">
                    @foreach ($siteLanguages as $languageCode => $language)
                        <option value="{{ $languageCode }}" @selected(request()->route('lang', 'en') === $languageCode)>{{ $language['native'] }}</option>
                    @endforeach
                </select>
                @auth
                    <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('app.discover') }}" class="btn btn-blush btn-sm">
                        {{ auth()->user()->isAdmin() ? 'Admin Panel' : 'Open App' }}
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="inline-form">
                        @csrf
                        <button type="submit" class="nav-link btn-reset">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="nav-link mobile-login-btn">Login</a>
                    <a href="{{ route('register') }}" class="btn btn-pink btn-sm desktop-only-btn">Join Free Forever</a>
                @endauth
                <button type="button" class="nav-toggle" id="navToggle" aria-label="Open menu" aria-expanded="false">
                    <span></span><span></span><span></span>
                </button>
            </div>
        </div>
    </header>

    @if (\App\Models\SiteSetting::getValue('ads_enabled') === '1' && ($adHtml = \App\Models\SiteSetting::getValue('ads_slot_html')))
        <div class="container ad-slot-wrap">{!! $adHtml !!}</div>
    @endif

    <main id="mainContent">
        @yield('content')
    </main>
    @stack('scripts')

    <footer class="site-footer">
        <div class="container footer-grid">
            <div class="footer-brand-col">
                <a href="{{ route('home') }}" class="brand-logo footer-logo">
                    <img src="{{ asset('images/cupdate-logo.svg') }}" alt="CupDate.in Logo" class="brand-logo-img" width="38" height="34">
                    <span class="brand-text">CupDate.in</span>
                </a>
                <p class="footer-tagline">Free Coffee Dating and CupTV Live Video Across 200+ Cities.</p>
                <p class="footer-sub">100% free messaging, CupTV live video chat, and community cafe reviews - zero paid paywalls, strict no-nudity &amp; anti-spam moderation.</p>
            </div>

            <div>
                <h3 class="footer-heading">Free Features</h3>
                <ul class="footer-list">
                    <li><a href="{{ route('live-video.index') }}">CupTV Free Live Video</a></li>
                    <li><a href="{{ route('moments.index') }}">Coffee Moments &amp; Social Share</a></li>
                    <li><a href="{{ route('cafes.index') }}">Women-Friendly Café Reviews</a></li>
                    <li><a href="{{ route('public.discover') }}">Discover Free Profiles</a></li>
                    <li><a href="{{ route('cities') }}">Explore 200+ Indian &amp; World Cities</a></li>
                </ul>
            </div>

            <div>
                <h3 class="footer-heading">Games, Love &amp; Travel</h3>
                <ul class="footer-list">
                    <li><a href="{{ route('games.truth-dare') }}">Truth or Dare Online</a></li>
                    <li><a href="{{ route('travel.groups') }}">Travel Groups &amp; Road Trips</a></li>
                    <li><a href="{{ route('astrology.index') }}">Love &amp; Zodiac Compatibility</a></li>
                    <li><a href="{{ route('daily-rashifal') }}">Today’s Daily Rashifal</a></li>
                    <li><a href="{{ route('seo.speed-dating') }}">Free Video Speed Dating</a></li>
                    <li><a href="{{ route('seo.icebreakers') }}">Coffee Icebreaker Questions</a></li>
                    <li><a href="{{ route('seo.meetups') }}">Weekend Coffee Meetups</a></li>
                    <li><a href="{{ route('seo.couple-activities') }}">Daytime Couple Activities</a></li>
                </ul>
            </div>

            <div>
                <h3 class="footer-heading">Top City Guides</h3>
                <ul class="footer-list">
                    <li><a href="{{ route('seo.city', 'india') }}">Free Dating in India</a></li>
                    <li><a href="{{ route('seo.himachal') }}">Dating in Himachal Pradesh</a></li>
                    <li><a href="{{ route('seo.city', 'new-delhi') }}">Dating in New Delhi</a></li>
                    <li><a href="{{ route('seo.city', 'mumbai') }}">Dating in Mumbai</a></li>
                    <li><a href="{{ route('seo.city', 'bengaluru') }}">Dating in Bengaluru</a></li>
                    <li><a href="{{ route('seo.college') }}">College &amp; Campus Meetups</a></li>
                    <li><a href="{{ route('seo.solo-travel') }}">Solo Travel Companions</a></li>
                </ul>
            </div>

            <div>
                <h3 class="footer-heading">Trust &amp; Legal</h3>
                <ul class="footer-list">
                    <li><a href="{{ route('about') }}">About Us</a></li>
                    <li><a href="{{ route('contact') }}">Contact &amp; Support</a></li>
                    <li><a href="{{ route('privacy') }}">Privacy Policy</a></li>
                    <li><a href="{{ route('terms') }}">Terms &amp; Conditions</a></li>
                    <li><a href="{{ route('content-policy') }}">Content &amp; Editorial Policy</a></li>
                    <li><a href="{{ route('safety-center') }}">Safety Center</a></li>
                </ul>
            </div>
        </div>

        <div class="container">
            <div class="footer-giant-brand" aria-hidden="true">CupDate</div>
        </div>

        <div class="container footer-bottom">
            <p>&copy; 2026 CupDate (cupdate.in). 100% Free Forever | 18+ Verified, Safe &amp; Moderated.</p>
            <div class="footer-socials" aria-label="Footer Quick Links">
                <a href="{{ route('astrology.index') }}">Astrology</a>
                <span>·</span>
                <a href="{{ route('cities') }}">1000+ City &amp; Love Guides</a>
                <span>·</span>
                <a href="{{ route('contact') }}">Support</a>
            </div>
        </div>
    </footer>

    <nav class="mobile-bottom-nav public-mobile-nav" aria-label="Mobile Quick Navigation">
        <a href="{{ route('home') }}" class="bottom-nav-item {{ request()->routeIs('home') ? 'is-active' : '' }}">
            <x-icon name="coffee" class="cup-icon-sm" />
            <span>Home</span>
        </a>
        <a href="{{ route('public.discover') }}" class="bottom-nav-item {{ request()->routeIs('public.discover') ? 'is-active' : '' }}">
            <x-icon name="compass" class="cup-icon-sm" />
            <span>Discover</span>
        </a>
        <a href="{{ route('live-video.index') }}" class="bottom-nav-item {{ request()->routeIs('live-video.*') ? 'is-active' : '' }}">
            <x-icon name="video" class="cup-icon-sm" />
            <span>CupTV</span>
        </a>
        <a href="{{ route('moments.index') }}" class="bottom-nav-item {{ request()->routeIs('moments.*') ? 'is-active' : '' }}">
            <x-icon name="heart" class="cup-icon-sm" />
            <span>Moments</span>
        </a>
        <a href="{{ auth()->check() ? (auth()->user()->isAdmin() ? route('admin.dashboard') : route('app.discover')) : route('register') }}" class="bottom-nav-item {{ request()->routeIs('register', 'login', 'app.*') ? 'is-active' : '' }}">
            <x-icon name="user" class="cup-icon-sm" />
            <span>{{ auth()->check() ? 'App' : 'Join Free' }}</span>
        </a>
    </nav>
    <span id="siteLanguageStatus" class="sr-only" role="status" aria-live="polite"></span>
    <script>
        (() => {
            const selector = document.getElementById('siteLanguage');
            const status = document.getElementById('siteLanguageStatus');
            if (!selector) return;

            const storageKey = 'cupdate-site-language';
            const supported = new Set(Array.from(selector.options, option => option.value));
            const dailyPath = /^\/daily-rashifal(?:\/|$)/.test(location.pathname);
            const saved = localStorage.getItem(storageKey);
            const dailyBasePath = location.pathname.replace(/\/$/, '') === '/daily-rashifal';
            if (dailyPath && dailyBasePath && supported.has(saved) && saved !== 'en') {
                location.replace(`${document.body.dataset.dailyRashifalUrl}/${saved}`);
                return;
            }
            const language = dailyPath ? selector.value : (supported.has(saved) ? saved : 'en');
            selector.value = language;
            document.documentElement.lang = language;
            if (dailyPath) localStorage.setItem(storageKey, language);

            const excluded = 'script,style,noscript,svg,canvas,iframe,input,textarea,select,option,[translate="no"],[data-no-translate],.profile-card-public,.moment-card,.chat-messages-scroll,.ome-chat-feed,[data-live-visitors],[data-live-members]';

            async function translatePage(target) {
                if (dailyPath) {
                    if (target === 'en') localStorage.removeItem(storageKey);
                    else localStorage.setItem(storageKey, target);
                    location.href = target === 'en' ? document.body.dataset.dailyRashifalUrl : `${document.body.dataset.dailyRashifalUrl}/${target}`;
                    return;
                }
                if (target === 'en') {
                    localStorage.removeItem(storageKey);
                    location.reload();
                    return;
                }

                localStorage.setItem(storageKey, target);
                selector.disabled = true;
                status.textContent = 'Translating page…';
                const walker = document.createTreeWalker(document.body, NodeFilter.SHOW_TEXT, {
                    acceptNode(node) {
                        const text = node.nodeValue?.trim();
                        return text && !node.parentElement.closest(excluded) ? NodeFilter.FILTER_ACCEPT : NodeFilter.FILTER_REJECT;
                    }
                });
                const nodes = [];
                while (walker.nextNode()) nodes.push(walker.currentNode);
                const originals = nodes.map(node => node.nodeValue);
                const csrf = document.querySelector('meta[name="csrf-token"]')?.content;
                try {
                    for (let start = 0; start < nodes.length;) {
                        const batch = [];
                        let length = 0;
                        while (start < nodes.length && batch.length < 75) {
                            const text = originals[start];
                            if (batch.length && length + text.length > 7600) break;
                            batch.push(text);
                            length += text.length;
                            start++;
                        }
                        const response = await fetch(document.body.dataset.translateUrl, {
                            method: 'POST', credentials: 'same-origin',
                            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
                            body: JSON.stringify({ language: target, segments: batch })
                        });
                        const data = await response.json();
                        if (!response.ok || !Array.isArray(data.translations) || data.translations.length !== batch.length) throw new Error(data.code || 'translation_failed');
                        const offset = start - batch.length;
                        data.translations.forEach((text, index) => { nodes[offset + index].nodeValue = text; });
                    }
                    status.textContent = 'Page translated.';
                } catch (error) {
                    localStorage.removeItem(storageKey);
                    status.textContent = error.message === 'translation_not_configured'
                        ? 'Translation is unavailable until the site administrator configures the translation service.'
                        : 'Translation could not be completed. The page will return to English.';
                    selector.value = 'en';
                    setTimeout(() => location.reload(), 1200);
                } finally {
                    selector.disabled = false;
                }
            }

            if (!dailyPath && language !== 'en') translatePage(language);
            selector.addEventListener('change', () => {
                if (dailyPath) {
                    translatePage(selector.value);
                    return;
                }
                localStorage.setItem(storageKey, selector.value);
                location.reload();
            });
        })();
    </script>
</body>
</html>
