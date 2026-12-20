<?php

namespace App\Http\Controllers;

use App\Data\SeoCities;
use App\Models\BusinessListing;
use App\Models\BusinessReview;
use App\Services\SafetyModerationService;
use App\Support\SqlSafe;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ShopController extends Controller
{
    public const CATEGORIES = ['Restaurant', 'Hotel', 'Cafe', 'Rooftop & Lounge'];

    public function index(Request $request): View
    {
        $city = trim((string) $request->query('city', ''));
        $category = trim((string) $request->query('category', ''));
        $search = trim((string) $request->query('q', ''));

        $listings = collect();
        if (Schema::hasTable('business_listings')) {
            $query = BusinessListing::with(['reviews' => fn ($q) => $q->take(3)])
                ->where('is_active', true);

            if ($city !== '') {
                $safeCity = SqlSafe::escapeLike($city);
                $query->where(function ($q) use ($safeCity) {
                    $q->where('city', 'like', "%{$safeCity}%")
                        ->orWhere('state', 'like', "%{$safeCity}%");
                });
            }
            if ($category !== '' && in_array($category, self::CATEGORIES, true)) {
                $query->where('category', $category);
            }
            if ($search !== '') {
                $safeSearch = SqlSafe::escapeLike($search);
                $query->where(function ($q) use ($safeSearch) {
                    $q->where('business_name', 'like', "%{$safeSearch}%")
                        ->orWhere('city', 'like', "%{$safeSearch}%")
                        ->orWhere('address', 'like', "%{$safeSearch}%")
                        ->orWhere('description', 'like', "%{$safeSearch}%");
                });
            }

            $listings = $query->orderByDesc('is_verified')->orderByDesc('rating_avg')->latest()->paginate(18)->withQueryString();
        }

        return view('pages.shops', [
            'listings' => $listings,
            'categories' => self::CATEGORIES,
            'cityGroups' => SeoCities::selectableGrouped(),
            'activeCity' => $city,
            'activeCategory' => $category,
            'activeSearch' => $search,
        ]);
    }

    public function store(Request $request, SafetyModerationService $safety): RedirectResponse
    {
        $data = $request->validate([
            'business_name' => ['required', 'string', 'min:2', 'max:160'],
            'category' => ['required', 'in:Restaurant,Hotel,Cafe,Rooftop & Lounge'],
            'city' => ['required', 'string', 'min:2', 'max:100'],
            'address' => ['required', 'string', 'min:4', 'max:255'],
            'description' => ['required', 'string', 'min:12', 'max:1500'],
            'date_perk' => ['nullable', 'string', 'max:200'],
            'phone' => ['nullable', 'string', 'max:40'],
            'website_url' => ['nullable', 'url', 'max:255'],
            'google_maps_url' => ['nullable', 'url', 'max:500'],
            'owner_email' => ['required', 'email', 'max:180'],
        ]);

        $check = $safety->screenText($data['business_name'].' '.$data['description'].' '.($data['date_perk'] ?? ''));
        if (! $check['allowed']) {
            return back()->withInput()->withErrors(['description' => $check['reason']]);
        }

        $baseSlug = Str::slug($data['business_name'].'-'.$data['city']) ?: 'venue';
        $slug = $baseSlug.'-'.strtolower(Str::random(5));
        $manageToken = strtoupper(Str::random(12));
        $state = SeoCities::resolveStateByCityName($data['city']);
        $mapsUrl = ($data['google_maps_url'] ?? null) ?: ('https://www.google.com/maps/search/?api=1&query='.urlencode($data['business_name'].' '.$data['address'].' '.$data['city']));

        $listing = BusinessListing::create([
            'business_name' => trim($data['business_name']),
            'slug' => $slug,
            'category' => $data['category'],
            'city' => trim($data['city']),
            'state' => $state,
            'address' => trim($data['address']),
            'description' => trim($data['description']),
            'date_perk' => ! empty($data['date_perk']) ? trim($data['date_perk']) : null,
            'phone' => ! empty($data['phone']) ? trim($data['phone']) : null,
            'website_url' => $data['website_url'] ?? null,
            'google_maps_url' => $mapsUrl,
            'owner_email' => strtolower(trim($data['owner_email'])),
            'manage_token' => $manageToken,
            'is_verified' => true,
            'is_active' => true,
        ]);

        return redirect()
            ->route('shops.index', ['city' => $listing->city])
            ->with('success', "{$listing->business_name} is now live in {$listing->city}! Save your Manage Token ({$manageToken}) to update anytime via List Your Business Online.");
    }

    public function updateListing(Request $request, SafetyModerationService $safety): RedirectResponse
    {
        $data = $request->validate([
            'listing_id' => ['required', 'integer', 'exists:business_listings,id'],
            'owner_email' => ['required', 'email', 'max:180'],
            'manage_token' => ['nullable', 'string', 'max:64'],
            'category' => ['required', 'in:Restaurant,Hotel,Cafe,Rooftop & Lounge'],
            'city' => ['required', 'string', 'min:2', 'max:100'],
            'address' => ['required', 'string', 'min:4', 'max:255'],
            'description' => ['required', 'string', 'min:12', 'max:1500'],
            'date_perk' => ['nullable', 'string', 'max:200'],
            'phone' => ['nullable', 'string', 'max:40'],
            'website_url' => ['nullable', 'url', 'max:255'],
        ]);

        $listing = BusinessListing::findOrFail($data['listing_id']);
        $emailMatches = strtolower(trim($data['owner_email'])) === strtolower((string) $listing->owner_email);
        $tokenMatches = ! empty($data['manage_token']) && hash_equals((string) $listing->manage_token, strtoupper(trim((string) $data['manage_token'])));

        if (! $emailMatches && ! $tokenMatches) {
            return back()->withInput()->withErrors(['owner_email' => 'Owner email or manage token does not match this listing.']);
        }

        $check = $safety->screenText($data['description'].' '.($data['date_perk'] ?? ''));
        if (! $check['allowed']) {
            return back()->withInput()->withErrors(['description' => $check['reason']]);
        }

        $listing->update([
            'category' => $data['category'],
            'city' => trim($data['city']),
            'state' => SeoCities::resolveStateByCityName($data['city']),
            'address' => trim($data['address']),
            'description' => trim($data['description']),
            'date_perk' => ! empty($data['date_perk']) ? trim($data['date_perk']) : $listing->date_perk,
            'phone' => ! empty($data['phone']) ? trim($data['phone']) : $listing->phone,
            'website_url' => ($data['website_url'] ?? null) ?: $listing->website_url,
        ]);

        return redirect()
            ->route('shops.index', ['city' => $listing->city])
            ->with('success', "Updated listing details for {$listing->business_name} in {$listing->city}.");
    }

    public function storeReview(Request $request, BusinessListing $listing, SafetyModerationService $safety): RedirectResponse
    {
        $data = $request->validate([
            'reviewer_name' => ['required', 'string', 'min:2', 'max:120'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'review_text' => ['required', 'string', 'min:8', 'max:800'],
        ]);

        $check = $safety->screenText($data['review_text']);
        if (! $check['allowed']) {
            return back()->withInput()->withErrors(['review_text' => $check['reason']]);
        }

        BusinessReview::create([
            'business_listing_id' => $listing->id,
            'user_id' => $request->user()?->id,
            'reviewer_name' => trim($data['reviewer_name']),
            'rating' => (int) $data['rating'],
            'review_text' => trim($data['review_text']),
            'is_approved' => ! $check['flagged'],
        ]);

        $approved = $listing->reviews();
        $listing->update([
            'review_count' => $approved->count(),
            'rating_avg' => round((float) ($approved->avg('rating') ?: 4.8), 2),
        ]);

        return back()->with('success', "Thanks! Your review for {$listing->business_name} has been saved.");
    }
}
