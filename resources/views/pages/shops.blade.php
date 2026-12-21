@extends('layouts.app')

@section('title', ($activeCity ? "{$activeCity} Restaurants, Hotels & Coffee Date Spots | " : '') . 'List Your Business Online & City Shops | CupDate')
@section('description', 'Discover verified couple-friendly restaurants, hotels, and cafés by city or list your business online free on CupDate (/shops).')

@section('content')
<section class="page-hero">
    <div class="container">
        <nav class="cup-breadcrumbs" aria-label="Breadcrumb navigation">
            <a href="{{ route('home') }}">Home</a><span>/</span>
            <a href="{{ route('cities') }}">Cities</a><span>/</span>
            <a href="{{ route('cafes.index') }}">Café Reviews</a><span>/</span>
            <span>Shops &amp; Local Venues</span>
        </nav>
        <span class="eyebrow-pill mt-12">LOCAL PARTNER DIRECTORY · RESTAURANTS, HOTELS &amp; CAFÉS</span>
        <h1 class="page-title left mt-12">
            {{ $activeCity ? "Restaurants, Hotels & Date Spots in {$activeCity}" : 'City Shops, Restaurants & Hotels for Real Coffee Dates' }}
        </h1>
        <p class="page-subtitle left">Browse couple-friendly venues by city, read member reviews, or add/update your venue via <strong>List Your Business Online</strong>.</p>
    </div>
</section>

<section class="section-white">
    <div class="container">
        @if (session('success'))
            <div class="alert-success mb-20">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert-error mb-20">{{ $errors->first() }}</div>
        @endif

        <form method="GET" action="{{ route('shops.index') }}" class="filter-bar mb-24">
            <input type="text" name="city" value="{{ $activeCity }}" placeholder="Filter by city (e.g. Shimla, Dharamshala, New Delhi, New York)..." aria-label="Filter by city">
            <select name="category" aria-label="Filter by category">
                <option value="">All Categories</option>
                @foreach ($categories as $cat)
                    <option value="{{ $cat }}" @selected($activeCategory === $cat)>{{ $cat }}</option>
                @endforeach
            </select>
            <input type="text" name="q" value="{{ $activeSearch }}" placeholder="Search restaurant or hotel..." aria-label="Search venues">
            <button type="submit" class="btn btn-pink btn-sm">Find Venues</button>
            <a href="#list-business" class="btn btn-outline btn-sm">List Your Business Online</a>
        </form>

        <div class="cards-grid-3">
            @forelse ($listings as $biz)
                <article class="minimal-card shop-card">
                    <div class="shop-card-top">
                        <span class="badge-chip">{{ $biz->category }}</span>
                        <span class="muted-small">★ {{ number_format($biz->rating_avg, 1) }} ({{ $biz->review_count }})</span>
                    </div>
                    <h2 class="card-title mt-8">{{ $biz->business_name }}</h2>
                    <p class="muted-small"><strong>{{ $biz->city }}</strong>, {{ $biz->state }} · {{ $biz->address }}</p>
                    <p class="mt-8">{{ $biz->description }}</p>
                    @if ($biz->date_perk)
                        <p class="shop-perk mt-8"><strong>CupDate Perk:</strong> {{ $biz->date_perk }}</p>
                    @endif
                    <div class="hero-actions mt-12">
                        @if ($biz->google_maps_url)
                            <a href="{{ $biz->google_maps_url }}" target="_blank" rel="noopener nofollow" class="btn btn-outline btn-xs">Google Maps</a>
                        @endif
                        @if ($biz->website_url)
                            <a href="{{ $biz->website_url }}" target="_blank" rel="noopener nofollow" class="btn btn-outline btn-xs">Website</a>
                        @endif
                    </div>

                    <details class="mt-12">
                        <summary class="text-link">Reviews ({{ $biz->review_count }}) &amp; Share Review</summary>
                        <div class="stack-sm mt-8">
                            @foreach ($biz->reviews as $rev)
                                <div class="shop-review-item">
                                    <strong>{{ $rev->reviewer_name }}</strong> · {{ $rev->rating }}/5
                                    <p class="muted-small">{{ $rev->review_text }}</p>
                                </div>
                            @endforeach
                            <form method="POST" action="{{ route('shops.reviews.store', $biz) }}" class="cupdate-form mt-8">
                                @csrf
                                <input type="text" name="reviewer_name" value="{{ auth()->user()?->firstName() ?? old('reviewer_name') }}" placeholder="Your name" required>
                                <select name="rating" required>
                                    <option value="5">5 - Excellent</option>
                                    <option value="4">4 - Very Good</option>
                                    <option value="3">3 - Good</option>
                                    <option value="2">2 - Fair</option>
                                    <option value="1">1 - Needs Work</option>
                                </select>
                                <textarea name="review_text" rows="2" placeholder="Share your experience..." required></textarea>
                                <button type="submit" class="btn btn-pink btn-xs">Post Review</button>
                            </form>
                        </div>
                    </details>
                </article>
            @empty
                <div class="minimal-card">
                    <h2 class="card-title">Be the first restaurant, hotel, or café listed{{ $activeCity ? " in {$activeCity}" : '' }}</h2>
                    <p class="muted-small mt-8">Restaurant and hotel owners can list their venue free below so local CupDate readers see it right inside city dating guides and blogs.</p>
                </div>
            @endforelse
        </div>

        @if (method_exists($listings, 'links'))
            <div class="mt-24">{{ $listings->links() }}</div>
        @endif
    </div>
</section>

<section id="list-business" class="section-cream">
    <div class="container">
        <div class="auth-grid">
            <div class="auth-card">
                <span class="eyebrow-text">FOR OWNERS · FREE LISTING</span>
                <h2 class="card-title mt-8">List Your Business Online</h2>
                <p class="muted-small">Restaurants, hotels, and cafés appear automatically on matching city pages and local blogs when selected by city.</p>

                <form method="POST" action="{{ route('shops.store') }}" class="cupdate-form mt-16">
                    @csrf
                    <div class="form-row-2">
                        <div class="form-group">
                            <label for="bizName">Business Name</label>
                            <input id="bizName" name="business_name" type="text" value="{{ old('business_name') }}" required placeholder="e.g. Himalayan Oak Bistro & Stay">
                        </div>
                        <div class="form-group">
                            <label for="bizCategory">Category</label>
                            <select id="bizCategory" name="category" required>
                                @foreach ($categories as $cat)
                                    <option value="{{ $cat }}" @selected(old('category') === $cat)>{{ $cat }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="form-row-2">
                        <div class="form-group">
                            <label for="bizCity">City</label>
                            <input id="bizCity" name="city" list="shopCitiesDatalist" value="{{ old('city', $activeCity) }}" required placeholder="e.g. Dharamshala, Shimla, New Delhi, New York">
                            <datalist id="shopCitiesDatalist">
                                @foreach ($cityGroups as $group)
                                    @foreach ($group as $c)
                                        <option value="{{ $c['name'] }}">{{ $c['state'] }}</option>
                                    @endforeach
                                @endforeach
                            </datalist>
                        </div>
                        <div class="form-group">
                            <label for="bizEmail">Owner Email</label>
                            <input id="bizEmail" name="owner_email" type="email" value="{{ old('owner_email') }}" required placeholder="owner@restaurant.com">
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="bizAddress">Street / Neighborhood Address</label>
                        <input id="bizAddress" name="address" type="text" value="{{ old('address') }}" required placeholder="Mall Road, Near Sunset Point">
                    </div>
                    <div class="form-group">
                        <label for="bizDesc">About Your Restaurant / Hotel</label>
                        <textarea id="bizDesc" name="description" rows="3" required placeholder="Describe ambiance, daytime coffee seating, rooftop tables, or couple stay comfort...">{{ old('description') }}</textarea>
                    </div>
                    <div class="form-row-2">
                        <div class="form-group">
                            <label for="bizPerk">CupDate Meetup Perk (Optional)</label>
                            <input id="bizPerk" name="date_perk" type="text" value="{{ old('date_perk') }}" placeholder="10% off first coffee date">
                        </div>
                        <div class="form-group">
                            <label for="bizPhone">Phone (Optional)</label>
                            <input id="bizPhone" name="phone" type="text" value="{{ old('phone') }}" placeholder="+91 ...">
                        </div>
                    </div>
                    <div class="form-row-2">
                        <div class="form-group">
                            <label for="bizWeb">Website URL (Optional)</label>
                            <input id="bizWeb" name="website_url" type="url" value="{{ old('website_url') }}" placeholder="https://...">
                        </div>
                        <div class="form-group">
                            <label for="bizMaps">Google Maps URL (Optional)</label>
                            <input id="bizMaps" name="google_maps_url" type="url" value="{{ old('google_maps_url') }}" placeholder="https://maps.google.com/...">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-pink btn-full">Publish Business Listing Free</button>
                </form>
            </div>

            <div class="auth-card">
                <span class="eyebrow-text">UPDATE EXISTING LISTING</span>
                <h2 class="card-title mt-8">Update Your Business Online</h2>
                <p class="muted-small">Already listed? Select your venue and verify your Owner Email or Manage Token to update your city, address, perk, or description.</p>

                <form method="POST" action="{{ route('shops.update') }}" class="cupdate-form mt-16">
                    @csrf
                    <div class="form-group">
                        <label for="updListingId">Select Listed Venue</label>
                        <select id="updListingId" name="listing_id" required>
                            @forelse ($listings as $opt)
                                <option value="{{ $opt->id }}">{{ $opt->business_name }} ({{ $opt->city }})</option>
                            @empty
                                <option value="" disabled selected>Publish a venue first</option>
                            @endforelse
                        </select>
                    </div>
                    <div class="form-row-2">
                        <div class="form-group">
                            <label for="updEmail">Registered Owner Email</label>
                            <input id="updEmail" name="owner_email" type="email" required>
                        </div>
                        <div class="form-group">
                            <label for="updToken">Manage Token (Optional)</label>
                            <input id="updToken" name="manage_token" type="text" placeholder="e.g. A1B2C3D4">
                        </div>
                    </div>
                    <div class="form-row-2">
                        <div class="form-group">
                            <label for="updCat">Category</label>
                            <select id="updCat" name="category" required>
                                @foreach ($categories as $cat)
                                    <option value="{{ $cat }}">{{ $cat }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="updCity">City</label>
                            <input id="updCity" name="city" list="shopCitiesDatalist" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="updAddress">Updated Address</label>
                        <input id="updAddress" name="address" type="text" required>
                    </div>
                    <div class="form-group">
                        <label for="updDesc">Updated Description</label>
                        <textarea id="updDesc" name="description" rows="2" required></textarea>
                    </div>
                    <div class="form-group">
                        <label for="updPerk">Updated Perk (Optional)</label>
                        <input id="updPerk" name="date_perk" type="text">
                    </div>
                    <button type="submit" class="btn btn-coffee btn-full">Update Business Listing</button>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection
