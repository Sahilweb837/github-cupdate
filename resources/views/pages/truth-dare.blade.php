@extends('layouts.app')

@section('title', 'Truth or Dare Online Game, 4-Player Random Wheel & Icebreakers | CupDate')
@section('description', 'Play free Truth or Dare online with friends or your coffee date. Add 4 players to the random spinner wheel, type custom messages, or draw curated prompts on CupDate.')

@push('head')
<script type="application/ld+json">
{
    "@@context": "https://schema.org",
    "@@type": "BreadcrumbList",
    "itemListElement": [
        {"@@type": "ListItem", "position": 1, "name": "Home", "item": "{{ url('/') }}"},
        {"@@type": "ListItem", "position": 2, "name": "Discover", "item": "{{ route('public.discover') }}"},
        {"@@type": "ListItem", "position": 3, "name": "CupTV Live Video", "item": "{{ route('live-video.index') }}"},
        {"@@type": "ListItem", "position": 4, "name": "Love & Astrology", "item": "{{ route('astrology.index') }}"},
        {"@@type": "ListItem", "position": 5, "name": "Truth or Dare Wheel", "item": "{{ route('games.truth-dare') }}"}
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
            "name": "How does the 4-player Truth or Dare spinner wheel work?",
            "acceptedAnswer": {
                "@@type": "Answer",
                "text": "Enter up to 4 or more player names, tap Spin Wheel to pick a random person, then draw a Truth, Dare, or type your own custom question to ask them."
            }
        },
        {
            "@@type": "Question",
            "name": "Can we play Truth or Dare online during a coffee date or CupTV call?",
            "acceptedAnswer": {
                "@@type": "Answer",
                "text": "Yes. Choose Truth, Dare, or Random Card across Coffee Date, Couples, Friends, or CupTV Video modes or type custom prompts."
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
            <a href="{{ route('live-video.index') }}">CupTV Video</a><span>/</span>
            <a href="{{ route('astrology.index') }}">Astrology</a><span>/</span>
            <a href="{{ route('travel.groups') }}">Travel Groups</a><span>/</span>
            <span>Truth or Dare Wheel</span>
        </nav>

        <span class="eyebrow-pill mt-12"><x-icon name="sparkles" class="cup-icon-xs" /> FREE 4-PLAYER WHEEL &amp; ICEBREAKERS</span>
        <h1 class="page-title left mt-12">Truth or Dare Random Wheel &amp; Custom Prompt Game</h1>
        <p class="page-subtitle left">Add your 4 friends' or couple names onto the wheel, spin to choose whose turn it is, then draw a curated Truth or Dare card or write your own custom message.</p>
    </div>
</section>

<section class="section-white">
    <div class="container" data-truth-dare-app data-auth="{{ auth()->check() ? '1' : '0' }}">
        @guest
            <div class="minimal-card mb-20" style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:14px;background:var(--blush-light);border-color:var(--border);">
                <div>
                    <strong style="color:var(--coffee-dark);">Log in to play Truth &amp; Dare online with friends</strong>
                    <p class="muted-small" style="margin-top:4px;">Sign in or create a free CupDate account to spin the 4-player wheel, draw cards, and send custom prompts to friends.</p>
                </div>
                <div style="display:flex;gap:10px;flex-wrap:wrap;">
                    <a href="{{ route('login') }}" class="btn btn-pink btn-sm">Log In to Play</a>
                    <a href="{{ route('register') }}" class="btn btn-outline btn-sm">Join Free</a>
                </div>
            </div>
        @endguest

        <div class="td-wheel-layout @guest is-locked @endguest">
            <div class="td-wheel-panel">
                <div class="panel-head-row">
                    <h2 class="card-title">1. Friend Group Wheel</h2>
                    <span class="muted-small" id="tdTurnIndicator">Ready to spin</span>
                </div>

                <div class="td-wheel-stage mt-12">
                    <div class="td-wheel-pointer" aria-hidden="true"></div>
                    <div class="td-wheel-rotator" id="tdWheelRotator">
                        <svg id="tdWheelSvg" viewBox="0 0 320 320" class="td-wheel-svg" role="img" aria-label="Interactive player random wheel"></svg>
                    </div>
                </div>

                <div class="td-players-inputs mt-16" id="tdPlayersInputs">
                    <div class="td-player-row"><input type="text" class="td-player-input" value="Aarav" placeholder="Friend 1" maxlength="20" aria-label="Player 1 name"></div>
                    <div class="td-player-row"><input type="text" class="td-player-input" value="Meera" placeholder="Friend 2" maxlength="20" aria-label="Player 2 name"></div>
                    <div class="td-player-row"><input type="text" class="td-player-input" value="Kabir" placeholder="Friend 3" maxlength="20" aria-label="Player 3 name"></div>
                    <div class="td-player-row"><input type="text" class="td-player-input" value="Diya" placeholder="Friend 4" maxlength="20" aria-label="Player 4 name"></div>
                </div>

                <div class="td-action-row mt-12">
                    @auth
                        <button type="button" class="btn btn-pink" id="tdSpinWheelBtn">Spin Wheel</button>
                        <button type="button" class="btn btn-outline btn-sm" id="tdAddPlayerBtn">+ Add Name</button>
                        <button type="button" class="btn btn-blush btn-sm" id="tdResetPlayersBtn">Reset 4 Names</button>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-pink">Log In to Spin Wheel</a>
                        <a href="{{ route('register') }}" class="btn btn-outline btn-sm">Create Free Account</a>
                    @endauth
                </div>
            </div>

            <div class="td-prompt-panel">
                <div class="filter-bar mb-16" role="group" aria-label="Select Truth or Dare Category">
                    <button type="button" class="filter-chip is-active" data-td-category="all">All Topics</button>
                    <button type="button" class="filter-chip" data-td-category="coffee">Coffee Date</button>
                    <button type="button" class="filter-chip" data-td-category="couple">Couples</button>
                    <button type="button" class="filter-chip" data-td-category="friends">Friends &amp; Travel</button>
                    <button type="button" class="filter-chip" data-td-category="video">CupTV Video</button>
                </div>

                <article class="td-prompt-card" id="tdPromptCard" aria-live="polite">
                    <span class="td-mode-badge" id="tdModeLabel">TRUTH OR DARE</span>
                    <div class="td-chosen-player" id="tdChosenPlayer">Spin the wheel to pick a player, or draw anytime</div>
                    <h2 class="td-prompt-text" id="tdPromptText">Tap Draw Truth, Draw Dare, or write a custom prompt below.</h2>
                    <p class="muted-small" id="tdCategoryHint">Respectful group &amp; coffee-date deck.</p>
                </article>

                <div class="td-action-row">
                    @auth
                        <button type="button" class="btn btn-pink" id="tdTruthBtn">Draw Truth</button>
                        <button type="button" class="btn btn-coffee" id="tdDareBtn">Draw Dare</button>
                        <button type="button" class="btn btn-outline" id="tdRandomBtn">Random Card</button>
                        <button type="button" class="btn btn-blush" id="tdCopyBtn">Copy Prompt</button>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-pink">Log In to Draw Cards</a>
                        <a href="{{ route('register') }}" class="btn btn-outline">Join Free</a>
                    @endauth
                </div>

                @auth
                <form id="tdCustomForm" class="td-custom-box mt-20">
                    <label for="tdCustomInput" class="card-title" style="font-size:1rem;">Write Your Own Custom Truth or Dare Message</label>
                    <p class="muted-small mt-8">Ask the chosen friend directly during your coffee meetup, road trip, or CupTV video call.</p>
                    <div class="td-custom-controls mt-12">
                        <select id="tdCustomType" aria-label="Custom prompt type">
                            <option value="TRUTH">Custom Truth</option>
                            <option value="DARE">Custom Dare</option>
                        </select>
                        <input type="text" id="tdCustomInput" placeholder="Type your custom question or challenge..." maxlength="220" required>
                        <button type="submit" class="btn btn-pink btn-sm">Ask Now</button>
                    </div>
                </form>
                @else
                <form id="tdCustomForm" action="{{ route('login') }}" method="GET" class="td-custom-box mt-20">
                    <label for="tdCustomInput" class="card-title" style="font-size:1rem;">Write Your Own Custom Truth or Dare Message</label>
                    <p class="muted-small mt-8">Log in to send custom Truth or Dare prompts to friends during your coffee meetup, road trip, or CupTV video call.</p>
                    <div class="td-custom-controls mt-12">
                        <select id="tdCustomType" aria-label="Custom prompt type" disabled>
                            <option value="TRUTH">Custom Truth</option>
                            <option value="DARE">Custom Dare</option>
                        </select>
                        <input type="text" id="tdCustomInput" placeholder="Log in to type a custom question or challenge..." maxlength="220" readonly>
                        <button type="submit" class="btn btn-pink btn-sm">Log In to Ask</button>
                    </div>
                </form>
                @endauth
            </div>
        </div>

        <div class="seo-columns-grid mt-24">
            <article class="minimal-card">
                <h3 class="card-title">Play on CupTV Live Video</h3>
                <p class="card-desc">Copy your spun prompt straight into CupTV Live Video or Messages to keep conversations lively.</p>
                <a href="{{ route('live-video.index') }}" class="text-link mt-8">Try CupTV Random Video</a>
            </article>
            <article class="minimal-card">
                <h3 class="card-title">Road-Trip &amp; Travel Groups</h3>
                <p class="card-desc">Spin all 4 travel buddies on one wheel during mountain road trips to Manali, Spiti, Rishikesh, or Goa.</p>
                <a href="{{ route('travel.groups') }}" class="text-link mt-8">Explore Travel Groups</a>
            </article>
            <article class="minimal-card">
                <h3 class="card-title">Love &amp; Zodiac Prompts</h3>
                <p class="card-desc">Pair your group game with CupDate's 156+ Zodiac &amp; Love compatibility guides.</p>
                <a href="{{ route('astrology.index') }}" class="text-link mt-8">Love &amp; Astrology Hub</a>
            </article>
        </div>
    </div>
</section>
@endsection
