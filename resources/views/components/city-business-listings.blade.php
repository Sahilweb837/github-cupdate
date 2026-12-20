@props(['cityName' => null, 'stateName' => null])

@php
    $localShops = collect();
    try {
        if (\Illuminate\Support\Facades\Schema::hasTable('business_listings')) {
            $q = \App\Models\BusinessListing::where('is_active', true);
            if ($cityName) {
                $safeCity = \App\Support\SqlSafe::escapeLike((string) $cityName);
                $safeState = $stateName ? \App\Support\SqlSafe::escapeLike((string) $stateName) : null;
                $q->where(function ($sub) use ($safeCity, $safeState) {
                    $sub->where('city', 'like', "%{$safeCity}%");
                    if ($safeState) {
                        $sub->orWhere('state', 'like', "%{$safeState}%");
                    }
                });
            }
            $localShops = $q->orderByDesc('rating_avg')->take(3)->get();
        }
    } catch (\Throwable) {
        $localShops = collect();
    }
@endphp

<section class="section-tint city-shops-band">
    <div class="container">
        <div class="city-cafe-card-head">
            <div>
                <span class="eyebrow-text">LOCAL RESTAURANTS, HOTELS &amp; CAFÉS</span>
                <h2 class="section-title">{{ $cityName ? "Recommended Restaurants & Hotels in {$cityName}" : 'Featured Restaurants, Hotels & Date Spots' }}</h2>
            </div>
            <a href="{{ route('shops.index', array_filter(['city' => $cityName])) }}#list-business" class="btn btn-pink btn-sm">List Your Business Online</a>
        </div>

        <div class="cards-grid-3 mt-16">
            @forelse ($localShops as $shop)
                <article class="minimal-card">
                    <div class="shop-card-top">
                        <span class="badge-chip">{{ $shop->category }}</span>
                        <span class="muted-small">★ {{ number_format($shop->rating_avg, 1) }}</span>
                    </div>
                    <h3 class="card-title mt-8">{{ $shop->business_name }}</h3>
                    <p class="muted-small">{{ $shop->city }} · {{ $shop->address }}</p>
                    <p class="mt-8">{{ \Illuminate\Support\Str::limit($shop->description, 130) }}</p>
                    @if ($shop->date_perk)
                        <p class="shop-perk mt-8"><strong>Perk:</strong> {{ $shop->date_perk }}</p>
                    @endif
                    <div class="hero-actions mt-12">
                        <a href="{{ route('shops.index', ['city' => $shop->city]) }}" class="btn btn-outline btn-xs">View &amp; Review</a>
                    </div>
                </article>
            @empty
                <article class="minimal-card">
                    <span class="badge-chip">Restaurant &amp; Hotel Partner</span>
                    <h3 class="card-title mt-8">Own a Restaurant, Hotel, or Café{{ $cityName ? " in {$cityName}" : '' }}?</h3>
                    <p class="muted-small mt-8">Add your venue free via List Your Business Online so couples and readers in {{ $cityName ?: 'your city' }} discover your tables, rooftop coffee, or stay deals.</p>
                    <a href="{{ route('shops.index', array_filter(['city' => $cityName])) }}#list-business" class="btn btn-outline btn-xs mt-12">List Your Business Online</a>
                </article>
            @endforelse
        </div>
    </div>
</section>
