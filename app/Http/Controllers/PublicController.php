<?php

namespace App\Http\Controllers;

use App\Data\CityCafes;
use App\Data\SeoAstrology;
use App\Data\SeoCities;
use App\Data\SeoGuides;
use App\Data\SeoUsaPages;
use App\Models\BlogPost;
use App\Models\City;
use App\Models\ContactMessage;
use App\Models\DatePlace;
use App\Models\InterestCategory;
use App\Models\Moment;
use App\Models\SiteSetting;
use App\Models\SupportTicket;
use App\Models\User;
use App\Services\HoroscopeApiService;
use App\Services\LiveStatsService;
use App\Services\SafetyModerationService;
use App\Services\SeoService;
use App\Support\LocaleHelper;
use App\Support\SqlSafe;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Throwable;

class PublicController extends Controller
{
    public function home(Request $request, LiveStatsService $liveStats): View|RedirectResponse
    {
        $rawUri = (string) ($request->server('REQUEST_URI') ?: $request->getRequestUri());
        if (str_starts_with($rawUri, '/index.php')) {
            if ($legacyCity = ($request->query('city') ?: $request->query('name'))) {
                $rawSlug = Str::slug((string) $legacyCity);
                $resolved = SeoCities::canonicalSlug($rawSlug);
                if ($resolved) {
                    return redirect()->route('seo.city', ['slug' => $resolved], 301);
                }

                return redirect()->route('cities', [], 301);
            }

            return redirect()->route('home', [], 301);
        }

        $filter = $request->query('filter', 'nearby');
        $cityFilter = $request->query('city');
        $interestFilter = $request->query('interest');

        $query = User::query()
            ->where('status', 'active')
            ->where('profile_visible', true)
            ->where('is_admin', false)
            ->where('email', 'not like', '%@cupdate.in')
            ->whereNotIn('role', User::ADMIN_ROLES);

        if ($cityFilter) {
            $query->where('city', $cityFilter);
        }

        if ($interestFilter) {
            $query->where('interests', 'like', '%'.SqlSafe::escapeLike((string) $interestFilter).'%');
        }

        match ($filter) {
            'new' => $query->latest('created_at'),
            'popular' => $query->orderByDesc('is_verified')->orderByDesc('is_online')->latest('last_active'),
            default => $query->orderByDesc('is_online')->orderByRaw("CASE WHEN state = 'Himachal Pradesh' THEN 0 ELSE 1 END")->latest('last_active'),
        };

        $featuredUsers = collect();
        $cities = collect();
        $interests = collect();
        $datePlaces = collect();
        $recentMoments = collect();

        try {
            if (Schema::hasTable('users')) {
                $featuredUsers = $query->take(6)->get();
            }
            if (Schema::hasTable('cities')) {
                $cities = City::where('is_active', true)->orderBy('sort_order')->get();
            }
            if (Schema::hasTable('interest_categories')) {
                $interests = InterestCategory::where('is_active', true)->orderBy('name')->get();
            }
            if (Schema::hasTable('date_places')) {
                $datePlaces = DatePlace::orderByDesc('rating')->take(4)->get();
            }
            if (Schema::hasTable('posts')) {
                $momentsQuery = Moment::with('user')->latest('created_at');
                if (Schema::hasColumn('posts', 'is_approved')) {
                    $momentsQuery->where('is_approved', true)->where('is_flagged', false);
                }
                $recentMoments = $momentsQuery->take(4)->get();
            }
        } catch (Throwable) {
            // Keep homepage resilient if DB tables are temporarily unavailable
        }

        $faqs = [
            ['q' => 'What is CupDate?', 'a' => 'CupDate is an adults-only social discovery platform with profile browsing, messaging, coffee meetup ideas, and optional browser video features. Local member availability varies.'],
            ['q' => 'Is CupDate free to use?', 'a' => 'Core profile discovery and messaging are currently free. Check the app for current feature availability.'],
            ['q' => 'How does CupTV Live Video work?', 'a' => 'Visit CupTV, allow camera and microphone access, choose a matching preference, and join the queue. A video match depends on another eligible member being available.'],
            ['q' => 'How can I find local profiles?', 'a' => 'Use the Discover filters to search by city or interest. A city guide does not guarantee active members in that area.'],
            ['q' => 'How can I report a safety concern?', 'a' => 'Use the available block and report controls or contact support. Reports are reviewed by the team; review times vary.'],
        ];

        return view('pages.home', [
            'featuredUsers' => $featuredUsers,
            'cities' => $cities,
            'interests' => $interests,
            'datePlaces' => $datePlaces,
            'recentMoments' => $recentMoments,
            'liveStats' => $liveStats->snapshot(),
            'seoCitiesPreview' => array_slice(array_values(SeoCities::all()), 0, 24),
            'totalSeoCities' => count(SeoCities::all()),
            'activeFilter' => $filter,
            'activeCity' => $cityFilter,
            'activeInterest' => $interestFilter,
            'faqs' => $faqs,
            'headline' => SiteSetting::getValue('homepage_headline', 'Meet Local People Over Coffee and Free Live Video.'),
            'subheadline' => SiteSetting::getValue('homepage_subheadline', 'Profile discovery, messaging, coffee meetup ideas, and optional browser video for adults 18 and older. Local member availability varies.'),
            'coffeeHeading' => SiteSetting::getValue('coffee_section_heading', 'Less Swiping. More Real Coffee Dates - 100% Free.'),
        ]);
    }

    public function liveStats(LiveStatsService $liveStats): JsonResponse
    {
        return response()->json($liveStats->snapshot());
    }

    public function cities(): View
    {
        return view('pages.cities', [
            'groups' => SeoCities::grouped(),
            'totalCities' => count(SeoCities::all()),
        ]);
    }

    public function astrology(): View
    {
        $all = SeoAstrology::all();

        return view('pages.astrology', [
            'signs' => SeoAstrology::signs(),
            'rashiNames' => SeoAstrology::rashiNames(),
            'dailyRashifal' => SeoAstrology::dailyRashifal(),
            'featuredPairs' => array_slice(array_filter($all, fn ($g) => $g['kind'] === 'pair'), 0, 24),
        ]);
    }

    public function dailyRashifal(?string $lang = null): View|RedirectResponse
    {
        $languages = SeoAstrology::supportedLanguages();
        $langCode = strtolower(trim((string) ($lang ?? 'en')));
        if ($lang !== null && $langCode === 'en') {
            return redirect()->route('daily-rashifal', [], 301);
        }
        abort_unless(isset($languages[$langCode]), 404);

        $canonicalPath = $langCode === 'en' ? '/daily-rashifal' : "/daily-rashifal/{$langCode}";

        $pack = SeoAstrology::localizedForecastPack($langCode);

        return view('pages.daily-rashifal', [
            'todayLabel' => now('Asia/Kolkata')->format('l, F j, Y'),
            'rashifalList' => SeoAstrology::dailyRashifal(null, $langCode),
            'signs' => SeoAstrology::signs(),
            'rashiNames' => SeoAstrology::rashiNames(),
            'languages' => $languages,
            'activeLang' => $languages[$langCode],
            'ui' => $pack['ui'],
            'canonicalUrl' => SeoService::canonicalForPath($canonicalPath),
        ]);
    }

    public function rashifalShow(string $slug): View
    {
        $cleanSlug = strtolower(trim($slug));
        $signs = SeoAstrology::signs();
        abort_unless(isset($signs[$cleanSlug]), 404);

        $allRashis = SeoAstrology::dailyRashifal();
        $rashi = collect($allRashis)->firstWhere('slug', $cleanSlug);
        abort_unless($rashi !== null, 404);

        $liveHoroscope = HoroscopeApiService::forSignToday($cleanSlug);

        return view('pages.rashifal-show', [
            'todayLabel' => now('Asia/Kolkata')->format('l, F j, Y'),
            'rashi' => $rashi,
            'liveHoroscope' => $liveHoroscope,
            'signMeta' => $signs[$cleanSlug],
            'allRashis' => $allRashis,
        ]);
    }

    public function horoscopeApi(string $sign): JsonResponse
    {
        $cleanSign = strtolower(trim($sign));
        $signs = SeoAstrology::signs();
        abort_unless(isset($signs[$cleanSign]), 404);

        return response()->json([
            'ok' => true,
            'horoscope' => HoroscopeApiService::forSignToday($cleanSign),
        ]);
    }

    public function usaLanding(string $slug): View
    {
        $page = SeoUsaPages::findBySlug($slug);
        abort_unless($page !== null, 404);

        $relatedUsa = collect(SeoUsaPages::all())
            ->reject(fn (array $item) => $item['slug'] === $page['slug'])
            ->take(14)
            ->values()
            ->all();

        return view('pages.usa-landing', [
            'page' => $page,
            'canonicalUrl' => SeoService::canonicalForPath('/usa/'.$page['slug'].'.html'),
            'alternatives' => SeoUsaPages::alternativesMatrix(),
            'relatedUsa' => $relatedUsa,
        ]);
    }

    public function setLocale(Request $request, string $lang): RedirectResponse
    {
        $clean = strtolower(trim($lang));
        $supported = array_keys(LocaleHelper::languages());
        abort_unless(in_array($clean, $supported, true), 404);

        $request->session()->put('cupdate_lang', $clean);

        return back()->withCookie(cookie('cupdate_lang', $clean, 60 * 24 * 365));
    }

    public function astrologyShow(string $slug): View
    {
        $guide = SeoAstrology::findBySlug($slug);
        abort_unless($guide !== null, 404);

        $relatedSigns = collect(SeoAstrology::all())
            ->reject(fn ($g) => $g['slug'] === $guide['slug'])
            ->filter(fn ($g) => str_contains($g['slug'], $guide['sign_a']['slug']))
            ->take(8)
            ->values()
            ->all();

        return view('pages.astrology-show', [
            'guide' => $guide,
            'relatedSigns' => $relatedSigns,
        ]);
    }

    public function cityLanding(string $slug): View|RedirectResponse
    {
        $canonicalSlug = SeoCities::canonicalSlug($slug);
        abort_unless($canonicalSlug !== null, 404);

        if (strtolower(trim($slug, '/ ')) !== $canonicalSlug) {
            return redirect()->route('seo.city', ['slug' => $canonicalSlug], 301);
        }

        $city = SeoCities::findBySlug($canonicalSlug);
        abort_unless($city !== null, 404);

        $cityName = $city['name'];
        $stateName = $city['state'];
        $countryName = $city['country'];

        $localMembers = collect();
        $datePlaces = collect();
        try {
            if (Schema::hasTable('users')) {
                $membersQuery = User::query()
                    ->where('status', 'active')
                    ->where('profile_visible', true)
                    ->where('is_admin', false)
                    ->where('email', 'not like', '%@cupdate.in');

                if ($countryName === 'India' && $canonicalSlug !== 'india') {
                    $membersQuery->where(function ($q) use ($cityName, $stateName) {
                        $q->where('city', $cityName)
                            ->orWhere('state', $stateName);
                    });
                } elseif ($canonicalSlug !== 'india' && ! in_array($canonicalSlug, ['united-states', 'australia', 'united-kingdom', 'canada', 'new-zealand', 'europe'], true)) {
                    $membersQuery->where('city', $cityName);
                } else {
                    $countryCode = match ($canonicalSlug) {
                        'united-states' => 'US',
                        'australia' => 'AU',
                        'united-kingdom' => 'GB',
                        'canada' => 'CA',
                        'new-zealand' => 'NZ',
                        default => null,
                    };
                    $countryCode
                        ? $membersQuery->where('country', $countryCode)
                        : $membersQuery->whereRaw('1 = 0');
                }
                $localMembers = $membersQuery
                    ->orderByDesc('is_online')
                    ->latest('last_active')
                    ->take(4)
                    ->get();
            }
            if (Schema::hasTable('date_places')) {
                $datePlaces = DatePlace::orderByDesc('rating')->take(4)->get();
            }
        } catch (Throwable) {
            // Keep city landing resilient
        }

        $allCities = SeoCities::all();
        $relatedCities = collect($allCities)
            ->reject(fn ($c) => $c['slug'] === $slug)
            ->sortByDesc(fn ($c) => $c['state'] === $stateName ? 2 : ($c['country'] === $countryName ? 1 : 0))
            ->take(12)
            ->values()
            ->all();

        $page = [
            'title' => "Meet People in {$cityName} | Coffee Dating & Social Discovery | CupDate",
            'h1' => "Meet People in {$cityName}",
            'description' => "Explore CupDate profile discovery, messaging, coffee meetup ideas, and browser video features for adults in {$cityName}, {$countryName}. Availability depends on active members and service access.",
            'city' => $city['slug'] === 'india' ? null : $cityName,
            'state' => $stateName,
            'country' => $countryName,
            'intro' => "{$city['vibe']} across {$city['spot']}. CupDate is an adults-only platform for profile discovery, messaging, and optional browser video conversations. Local profiles and calls depend on active members, device support, and service availability.",
            'highlights' => [
                "Browse profiles by city or interest in {$cityName}",
                'Use messaging and browser video when those features are available',
                'Block and report controls are available in the member app',
                'Community rules prohibit nudity, harassment, scams, and spam',
            ],
            'ideas' => [
                "Daytime coffee meetup around {$city['spot']}",
                "Start with a 5-minute CupTV Live Video hello in {$cityName}",
                'Share your favorite local café moment to spark real conversations',
            ],
            'city_culture' => "This page combines CupDate feature information with general coffee meetup ideas around {$city['spot']}. Venue suggestions and map results are not guarantees or member reviews; confirm current details directly with each business. CupDate is intended for adults aged 18 and older.",
            'city_faqs' => [
                ['q' => "What does CupDate cost in {$cityName}?", 'a' => 'Core profile discovery and messaging are currently free. Local profiles and video matches depend on active members and service availability.'],
                ['q' => "What are popular coffee date spots in {$cityName}?", 'a' => 'These are general area suggestions, not reports of where CupDate members meet. Confirm venue details before visiting.'],
                ['q' => "How does CupDate protect member safety and privacy in {$cityName}?", 'a' => 'CupDate is intended for adults 18 and older and provides block/report controls. Do not share your home address or private contact details with people you have just met.'],
                ['q' => "Can I video chat or check compatibility before meeting in {$cityName}?", 'a' => 'Browser video and compatibility features may be available; access depends on the service, device, and active members.'],
            ],
        ];

        if ($canonicalSlug === 'united-states') {
            $page['title'] = 'Coffee Dating & Social Discovery in the United States | CupDate';
            $page['h1'] = 'Meet People Across the United States';
            $page['description'] = 'Explore adult social discovery, messaging, coffee meetup ideas, and map searches for New York, Austin, Seattle, and other US cities on CupDate.';
            $page['intro'] = 'CupDate offers profile discovery and messaging for adults, with optional browser video where available. Explore local coffee shop searches around major US city hubs; member availability varies by location.';
            $page['city_culture'] = 'This US guide is a starting point for finding public coffee venues and learning about CupDate features. Map results are supplied by Google Maps and are not endorsements, member reviews, or confirmation that a business is open. Check current details with each venue.';
            $page['city_faqs'] = [
                ['q' => 'Can I use CupDate in the United States?', 'a' => 'You can create a profile and explore the service from the US. Local matches and video calls depend on active members, device support, and service availability.'],
                ['q' => 'How do I find coffee shops for a first meetup?', 'a' => 'Use the map searches on this page to open current Google Maps results, then confirm hours and accessibility directly with the venue.'],
                ['q' => 'Does CupDate charge for profile discovery?', 'a' => 'Core profile discovery and messaging are currently free. Feature availability can change; check the app for current details.'],
            ];
        } elseif ($canonicalSlug === 'australia') {
            $page['title'] = 'Coffee Dating & Social Discovery in Australia | CupDate';
            $page['h1'] = 'Meet People Across Australia';
            $page['description'] = 'Explore adult social discovery, messaging, coffee meetup ideas, and map searches for Sydney, Melbourne, Brisbane, and other Australian cities on CupDate.';
            $page['intro'] = 'CupDate offers profile discovery and messaging for adults, with optional browser video where available. Explore local coffee shop searches around Australian city hubs; member availability varies by location.';
            $page['city_culture'] = 'This Australia guide is a starting point for finding public coffee venues and learning about CupDate features. Map results are supplied by Google Maps and are not endorsements, member reviews, or confirmation that a business is open. Check current details with each venue.';
            $page['city_faqs'] = [
                ['q' => 'Can I use CupDate in Australia?', 'a' => 'You can create a profile and explore the service from Australia. Local matches and video calls depend on active members, device support, and service availability.'],
                ['q' => 'How do I find a local coffee shop?', 'a' => 'Use the map searches on this page to open current Google Maps results, then confirm hours and accessibility directly with the venue.'],
                ['q' => 'Does CupDate charge for profile discovery?', 'a' => 'Core profile discovery and messaging are currently free. Feature availability can change; check the app for current details.'],
            ];
        }

        $indexableCityPage = in_array($canonicalSlug, ['india', 'united-states', 'australia', 'united-kingdom', 'canada', 'new-zealand', 'europe', 'uae'], true)
            || CityCafes::hasCuratedListings($canonicalSlug);

        return view('pages.seo-landing', [
            'slug' => $canonicalSlug,
            'page' => $page,
            'indexableCityPage' => $indexableCityPage,
            'canonicalUrl' => SeoService::canonicalForPath('/dating-in/'.$canonicalSlug),
            'localMembers' => $localMembers,
            'datePlaces' => $datePlaces,
            'relatedCities' => $relatedCities,
            'cityCafes' => CityCafes::forCity($canonicalSlug, $cityName, $stateName, $countryName, $city['spot']),
        ]);
    }

    public function discover(Request $request): View
    {
        $query = User::query()
            ->where('status', 'active')
            ->where('profile_visible', true)
            ->where('is_admin', false)
            ->where('email', 'not like', '%@cupdate.in')
            ->whereNotIn('role', User::ADMIN_ROLES);

        if ($city = $request->query('city')) {
            $query->where('city', $city);
        }
        if ($interest = $request->query('interest')) {
            $query->where('interests', 'like', '%'.SqlSafe::escapeLike((string) $interest).'%');
        }
        if ($search = $request->query('q')) {
            $safe = SqlSafe::escapeLike((string) $search);
            $query->where(function ($q) use ($safe) {
                $q->where('full_name', 'like', "%{$safe}%")
                    ->orWhere('city', 'like', "%{$safe}%")
                    ->orWhere('bio', 'like', "%{$safe}%");
            });
        }

        $sort = $request->query('sort', 'nearby');
        match ($sort) {
            'new' => $query->latest('created_at'),
            'popular' => $query->orderByRaw("CASE WHEN avatar IS NOT NULL AND avatar != '' THEN 0 ELSE 1 END")->orderByDesc('is_verified')->orderByDesc('is_online'),
            'random' => $query->inRandomOrder(),
            default => $query->orderByRaw("CASE WHEN avatar IS NOT NULL AND avatar != '' THEN 0 ELSE 1 END")->orderByDesc('is_verified')->orderByDesc('is_online')->latest('last_active'),
        };

        $profiles = new LengthAwarePaginator([], 0, 12);
        $cities = collect();
        $interests = collect();

        try {
            if (Schema::hasTable('users')) {
                $profiles = $query->paginate(12)->withQueryString();
            }
            if (Schema::hasTable('cities')) {
                $cities = City::where('is_active', true)->orderBy('sort_order')->get();
            }
            if (Schema::hasTable('interest_categories')) {
                $interests = InterestCategory::where('is_active', true)->orderBy('name')->get();
            }
        } catch (Throwable) {
            // Keep discover resilient
        }

        return view('pages.discover', [
            'profiles' => $profiles,
            'cities' => $cities,
            'interests' => $interests,
        ]);
    }

    public function howItWorks(): View
    {
        $datePlaces = collect();
        try {
            if (Schema::hasTable('date_places')) {
                $datePlaces = DatePlace::orderByDesc('rating')->take(4)->get();
            }
        } catch (Throwable) {
            // fallback empty
        }

        return view('pages.how-it-works', [
            'datePlaces' => $datePlaces,
        ]);
    }

    public function safety(): View
    {
        return view('pages.safety');
    }

    public function about(): View
    {
        $cities = collect();
        try {
            if (Schema::hasTable('cities')) {
                $cities = City::where('is_active', true)->orderBy('sort_order')->take(6)->get();
            }
        } catch (Throwable) {
            // fallback empty
        }

        return view('pages.about', [
            'cities' => $cities,
        ]);
    }

    public function contact(): View
    {
        return view('pages.contact');
    }

    public function submitContact(Request $request, SafetyModerationService $safety): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255'],
            'subject' => ['required', 'string', 'max:180'],
            'category' => ['required', 'string', 'max:80'],
            'message' => ['required', 'string', 'min:10', 'max:3000'],
        ]);

        $check = $safety->screenText($validated['subject'].' '.$validated['message']);
        if (! $check['allowed']) {
            return back()->withInput()->withErrors(['message' => $check['reason']]);
        }

        ContactMessage::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'subject' => $validated['subject'],
            'category' => $validated['category'],
            'message' => $validated['message'],
            'status' => 'new',
            'ip_address' => 'h_'.substr(hash_hmac('sha256', (string) ($request->ip() ?? ''), (string) config('app.key')), 0, 16),
        ]);

        SupportTicket::create([
            'user_id' => $request->user()?->id,
            'name' => $validated['name'],
            'email' => $validated['email'],
            'subject' => $validated['subject'],
            'message' => $validated['message'],
            'status' => 'open',
        ]);

        return back()->with('success', 'Thank you for reaching out. Our CupDate support team will review your message shortly.');
    }

    public function truthDare(): View
    {
        return view('pages.truth-dare');
    }

    public function travelGroups(Request $request): View
    {
        $allTrips = collect([
            [
                'title' => 'Dharamshala & Bir Billing Cafe Hopping',
                'region' => 'Himachal & Spiti',
                'style' => 'Cafe & Workation',
                'duration' => '3 Days · Weekend',
                'city_match' => 'Dharamshala',
                'meetup_spot' => 'McLeod Ganj & Bir',
                'image' => 'images/cupdate-scene.svg',
                'summary' => 'Relaxed mountain coffee meetup, bookstore evenings in McLeod Ganj, and scenic sunset views around Bir.',
            ],
            [
                'title' => 'Manali, Old Manali & Kasol Valley Trip',
                'region' => 'Himachal & Spiti',
                'style' => 'Trekking & Hills',
                'duration' => '4 Days · Group',
                'city_match' => 'Manali',
                'meetup_spot' => 'Old Manali Cafes',
                'image' => 'images/cupdate-scene.svg',
                'summary' => 'Meet fellow remote workers and travelers for daytime riverside cafes, cedar forest walks, and group dinners.',
            ],
            [
                'title' => 'Shimla Heritage & Mall Road Walk',
                'region' => 'Himachal & Spiti',
                'style' => 'Cafe & Workation',
                'duration' => '2 Days · Weekend',
                'city_match' => 'Shimla',
                'meetup_spot' => 'The Ridge & Mall Road',
                'image' => 'images/cupdate-scene.svg',
                'summary' => 'Colonial architecture strolls, warm bakery mornings, and peaceful photography meetups in Shimla.',
            ],
            [
                'title' => 'Rishikesh Riverside & Mussoorie Drive',
                'region' => 'Uttarakhand',
                'style' => 'Weekend Road Trip',
                'duration' => '3 Days · Road Trip',
                'city_match' => 'Dehradun',
                'meetup_spot' => 'Tapovan & Landour',
                'image' => 'images/cupdate-scene.svg',
                'summary' => 'Early morning Ganges riverside coffee, scenic Landour bakehouse stop, and sunset viewpoints.',
            ],
            [
                'title' => 'Jaipur & Udaipur Heritage Cafe Route',
                'region' => 'Rajasthan Heritage',
                'style' => 'Heritage & Food',
                'duration' => '4 Days · Group',
                'city_match' => 'Jaipur',
                'meetup_spot' => 'C-Scheme & Lake Pichola',
                'image' => 'images/cupdate-scene.svg',
                'summary' => 'Courtyard roasteries, historic forts, and sunset terrace meetups across Rajasthan.',
            ],
            [
                'title' => 'North Goa, Assagao & Coorg Road Group',
                'region' => 'Coastal & South India',
                'style' => 'Weekend Road Trip',
                'duration' => '4 Days · Coastal',
                'city_match' => 'Bengaluru',
                'meetup_spot' => 'Assagao & Indiranagar',
                'image' => 'images/cupdate-scene.svg',
                'summary' => 'Coastal specialty coffee spots, sunlit heritage lanes in Fontainhas, and weekend road-trip crews.',
            ],
        ]);

        $search = trim((string) $request->query('q', ''));
        $region = (string) $request->query('region', '');
        $style = (string) $request->query('style', '');

        $trips = $allTrips->filter(function (array $trip) use ($search, $region, $style) {
            if ($region !== '' && $trip['region'] !== $region) {
                return false;
            }
            if ($style !== '' && $trip['style'] !== $style) {
                return false;
            }
            if ($search !== '') {
                $haystack = strtolower($trip['title'].' '.$trip['region'].' '.$trip['summary'].' '.$trip['meetup_spot']);
                if (! str_contains($haystack, strtolower($search))) {
                    return false;
                }
            }

            return true;
        })->values();

        return view('pages.travel-groups', [
            'trips' => $trips,
            'searchQuery' => $search,
            'activeRegion' => $region,
            'activeStyle' => $style,
        ]);
    }

    public function blog(): View
    {
        $posts = new LengthAwarePaginator([], 0, 12);
        try {
            if (Schema::hasTable('blog_posts')) {
                $posts = BlogPost::where('is_published', true)->latest('published_at')->paginate(12);
            }
        } catch (Throwable) {
            // Keep blog directory resilient
        }

        return view('pages.blog', [
            'posts' => $posts,
            'seoGuides' => SeoGuides::all(),
        ]);
    }

    public function blogShow(string $slug): View
    {
        if ($guide = SeoGuides::findBySlug($slug)) {
            return $this->guide($slug);
        }

        try {
            if (Schema::hasTable('blog_posts')) {
                $post = BlogPost::where('slug', $slug)->where('is_published', true)->first();
                if ($post) {
                    return view('pages.blog-show', ['post' => $post]);
                }
            }
        } catch (Throwable) {
            // fall through to 404
        }

        abort(404);
    }

    public function guide(string $slug): View
    {
        $guide = SeoGuides::findBySlug($slug);
        abort_unless($guide !== null, 404);

        $relatedGuides = collect(SeoGuides::all())
            ->reject(fn ($g) => $g['slug'] === $slug)
            ->take(4)
            ->values()
            ->all();

        $topLevelRoutes = [
            'rishta' => 'rishta',
            'community-lgbtq' => 'community/lgbtq',
            'icebreaker-questions' => 'icebreaker-questions',
            'weekend-meetups' => 'weekend-meetups',
            'speed-dating' => 'speed-dating',
            'couple-activities' => 'couple-activities',
            'college-dating-india' => 'college-dating-india',
            'solo-travel-companions' => 'solo-travel-companions',
            'dating-etiquette-india' => 'dating-etiquette-india',
        ];
        $canonicalUrl = SeoService::canonicalForPath(
            isset($topLevelRoutes[$slug]) ? '/'.$topLevelRoutes[$slug] : '/blog/'.$slug
        );

        return view('pages.guide-show', [
            'guide' => $guide,
            'relatedGuides' => $relatedGuides,
            'canonicalUrl' => $canonicalUrl,
        ]);
    }

    public function legacyCityQuery(Request $request): RedirectResponse
    {
        $city = trim((string) ($request->query('city') ?: $request->query('name', '')));
        if ($city !== '') {
            $slug = Str::slug($city);
            $resolved = SeoCities::canonicalSlug($slug);
            if ($resolved) {
                return redirect()->route('seo.city', ['slug' => $resolved], 301);
            }
        }

        return redirect()->route('cities', [], 301);
    }

    public function resolveLegacyBlog(string $slug): RedirectResponse
    {
        $clean = strtolower(preg_replace('/\.php$/i', '', trim($slug, '/ ')));
        if (str_starts_with($clean, 'blog-')) {
            $clean = substr($clean, 5);
        }

        if ($guide = SeoGuides::findBySlug($clean)) {
            return redirect()->route('blog.show', ['slug' => $guide['slug']], 301);
        }

        if ($citySlug = SeoCities::canonicalSlug($clean)) {
            return redirect()->route('seo.city', ['slug' => $citySlug], 301);
        }

        $target = match (true) {
            str_contains($clean, 'rishta') || str_contains($clean, 'marriage') => url('/rishta'),
            str_contains($clean, 'delhi') => route('blog.show', ['slug' => 'best-delhi-dating-website']),
            str_contains($clean, 'pune') => route('blog.show', ['slug' => 'dating-pune']),
            str_contains($clean, 'haryana') => route('blog.show', ['slug' => 'haryana-dating-guide']),
            str_contains($clean, 'himachal') || str_contains($clean, 'mussoorie') || str_contains($clean, 'date-spots') => route('blog.show', ['slug' => 'best-himachal-dating-website']),
            str_contains($clean, 'mbti') || str_contains($clean, 'astrology') => route('blog.show', ['slug' => 'mbti-personality-dating-compatibility']),
            str_contains($clean, 'fake') || str_contains($clean, 'report') || str_contains($clean, 'scam') => route('blog.show', ['slug' => 'how-to-report-suspicious-profile']),
            str_contains($clean, 'safety') || str_contains($clean, 'girls') => route('blog.show', ['slug' => 'women-dating-safety-guide-india']),
            str_contains($clean, 'coffee') || str_contains($clean, 'first-date') || str_contains($clean, 'successful') || str_contains($clean, 'introvert') => route('blog.show', ['slug' => 'how-to-impress-on-a-first-date']),
            str_contains($clean, 'video') => route('live-video.index'),
            str_contains($clean, 'profile') || str_contains($clean, 'myths') || str_contains($clean, 'apps') || str_contains($clean, 'traditional') || str_contains($clean, 'relationship') => url('/dating-etiquette-india'),
            str_contains($clean, 'girl-meet') => route('seo.city', ['slug' => 'chandigarh']),
            str_contains($clean, 'nearby') || str_contains($clean, 'match') || str_contains($clean, 'swipes') => route('public.discover'),
            default => route('blog'),
        };

        return redirect()->to($target, 301);
    }

    public function resolveBareLegacy(string $slug): RedirectResponse|Response
    {
        $clean = strtolower(preg_replace('/\.php$/i', '', trim($slug, '/ ')));
        if ($clean === '') {
            abort(404);
        }

        if (in_array($clean, ['profile', 'messages', 'user', 'users', 'matches', 'feed', 'reels', 'stories'], true)) {
            return response()->view('errors.410', [], 410);
        }

        if (str_starts_with($clean, 'dating-')) {
            $stripped = preg_replace('/^(?:dating-|in-)+/', '', $clean);
            if ($stripped && ($citySlug = SeoCities::canonicalSlug($stripped))) {
                return redirect()->route('seo.city', ['slug' => $citySlug], 301);
            }
        }

        if ($citySlug = SeoCities::canonicalSlug($clean)) {
            return redirect()->route('seo.city', ['slug' => $citySlug], 301);
        }

        $target = match ($clean) {
            'index', 'home' => route('home'),
            'scam-awareness', 'safety-meetup', 'safety-reporting', 'safety-online', 'safety' => route('safety'),
            'tips-profile', 'tips', 'ai-bio-generator', 'relationship-advice' => url('/dating-etiquette-india'),
            'freevideocall', 'video-chat', 'video', 'love-video-chat-india-free', 'free-video-chat-girls-india' => route('live-video.index'),
            'online-dating-punjab-girls', 'meet-girls-chandigarh', 'girl-meet' => route('seo.city', ['slug' => 'chandigarh']),
            'india-rishta', 'marriage' => url('/rishta'),
            'couples', 'love' => url('/couple-activities'),
            'cookie-policy', 'privacy' => route('privacy'),
            'terms' => route('terms'),
            'community-guidelines' => route('guidelines'),
            'about' => route('about'),
            'contact' => route('contact'),
            'blog' => route('blog'),
            'faq' => route('blog.show', ['slug' => 'faq']),
            'disclaimer' => route('blog.show', ['slug' => 'disclaimer']),
            'how-it-works' => route('how-it-works'),
            'coffee-date-ideas' => route('seo.coffee-ideas'),
            'login' => route('login'),
            'register', 'signup', 'join' => route('register'),
            'sitemap' => route('sitemap'),
            'guest-chat', 'match', 'meet', 'swipes', 'search', 'search_term_string', 'chat', 'social', 'nearby', 'discover' => route('public.discover'),
            'city' => route('cities'),
            default => null,
        };

        if ($target) {
            return redirect()->to($target, 301);
        }

        return redirect()->route('home', [], 301);
    }

    public function legal(string $page): View
    {
        $titles = [
            'privacy-policy' => 'Privacy Policy',
            'terms-and-conditions' => 'Terms & Conditions',
            'community-guidelines' => 'Community Guidelines',
            'content-policy' => 'Content & Editorial Policy',
            'safety-center' => 'Safety Center',
        ];

        abort_unless(isset($titles[$page]), 404);

        $canonicalUrl = SeoService::canonicalForPath('/'.$page);

        return view('pages.legal', [
            'page' => $page,
            'title' => $titles[$page],
            'canonicalUrl' => $canonicalUrl,
        ]);
    }

    public function seoLanding(string $slug): View
    {
        $pages = [
            'dating-in-himachal-pradesh' => [
                'title' => 'Dating in Himachal Pradesh | Genuine Connections & Coffee Dates | CupDate',
                'h1' => 'Dating in Himachal Pradesh Built on Real Conversations',
                'description' => 'Explore adult social discovery, messaging, and coffee meetup ideas for Himachal Pradesh, including Shimla, Dharamshala, Kangra, Mandi, Palampur, and Manali.',
                'city' => null,
                'intro' => 'From quiet mountain cafés in McLeod Ganj to riverside evenings in Mandi and heritage walks in Shimla, CupDate brings thoughtful people across Himachal Pradesh together without endless random swiping.',
                'highlights' => ['Browse profiles by city or interest where members are active', 'Message members and use browser video where available', 'Use block and report controls and follow public-meetup safety guidance'],
                'ideas' => ['Afternoon pour-over along Mall Road, Shimla', 'Bookshop coffee in McLeod Ganj, Dharamshala', 'Tea-garden bakery meetup in Palampur'],
            ],
            'meet-singles-in-kangra' => [
                'title' => 'Meet Singles in Kangra | Safe Friendship & Coffee Dates | CupDate',
                'h1' => 'Meet Genuine Singles in Kangra Valley',
                'description' => 'Explore social discovery and coffee meetup ideas for adults in Kangra, Baijnath, and Palampur.',
                'city' => 'Kangra',
                'intro' => 'Kangra blends peaceful valley mornings, Dhauladhar views, and close-knit communities. CupDate helps you meet people nearby who value sincerity, conversation, and unhurried coffee meetups.',
                'highlights' => ['Browse profiles by city or interest where members are active', 'Community rules prohibit impersonation and scams', 'Block, report, and profile visibility controls'],
                'ideas' => ['Sunset tea or espresso near Bir Billing landing site', 'Weekend café meetup overlooking Kangra Fort', 'Quiet bookstore conversation in nearby Palampur'],
            ],
            'meet-singles-in-dharamshala' => [
                'title' => 'Meet Singles in Dharamshala & McLeod Ganj | CupDate',
                'h1' => 'Meet Singles in Dharamshala Over Great Coffee',
                'description' => 'Explore social discovery and coffee meetup ideas for adults in Dharamshala and McLeod Ganj.',
                'city' => 'Dharamshala',
                'intro' => 'With its vibrant café culture, mountain trails, and creative community, Dharamshala is made for meaningful conversation. Meet locals and long-term residents who prefer real connection over superficial swiping.',
                'highlights' => ['Browse profiles by city or interest where members are active', 'Use browser video where the service and devices support it', 'Explore map searches and general meetup ideas'],
                'ideas' => ['Open-air balcony coffee at Illiterati Books & Cafe', 'Morning cappuccino in Naddi with Dhauladhar views', 'Midday bakery catch-up in Dharamshala town'],
            ],
            'meet-singles-in-mandi' => [
                'title' => 'Meet Singles in Mandi | Genuine Local Connections | CupDate',
                'h1' => 'Meet Genuine People in Mandi',
                'description' => 'Explore social discovery and coffee meetup ideas for adults in Mandi, Himachal Pradesh.',
                'city' => 'Mandi',
                'intro' => 'Known for its Beas riverside charm, historic temples, and growing campus community, Mandi has plenty of warm places for a relaxed first coffee. CupDate keeps discovery local, safe, and authentic.',
                'highlights' => ['Browse profiles by city or interest where members are active', 'Message members and use browser video where available', 'Use block and report controls and choose public meetup places'],
                'ideas' => ['Evening coffee along Mandi Riverfront Road', 'Quiet café meetup near Seri Manch', 'Weekend coffee & photography walk by the Beas'],
            ],
            'coffee-date-ideas-in-himachal-pradesh' => [
                'title' => 'Coffee Date Ideas in Himachal Pradesh | CupDate Guide',
                'h1' => 'Thoughtful Coffee Date Ideas Across Himachal Pradesh',
                'description' => 'Explore safe, memorable first coffee date ideas in Shimla, Dharamshala, Kangra, Mandi, and Palampur with CupDate.',
                'city' => null,
                'intro' => 'A good first date should feel comfortable, safe, and unhurried. Here is how CupDate members turn an online match into a warm, respectful coffee meetup in Himachal.',
                'highlights' => ['Pick sunlit public cafés with comfortable seating', 'Start with a quick 10-minute video call first', 'Share your meetup city and preferred time cleanly inside CupDate'],
                'ideas' => ['Illiterati Books & Cafe - Jogibara Rd, Dharamshala', 'The Wake & Bake Cafe - The Mall, Shimla', 'Mandi Riverfront Cafe - Riverfront Rd, Mandi', 'Bir Billing Paragliding Cafe - Baijnath, Kangra'],
            ],
        ];

        abort_unless(isset($pages[$slug]), 404);
        $pageData = $pages[$slug];
        $pageData['state'] = 'Himachal Pradesh';
        $pageData['country'] = 'India';

        $localMembers = collect();
        $datePlaces = collect();
        try {
            if (Schema::hasTable('users')) {
                $membersQuery = User::query()
                    ->where('status', 'active')
                    ->where('profile_visible', true)
                    ->where('is_admin', false)
                    ->where('email', 'not like', '%@cupdate.in');

                if ($pageData['city']) {
                    $membersQuery->where('city', $pageData['city']);
                } else {
                    $membersQuery->where('state', 'Himachal Pradesh');
                }
                $localMembers = $membersQuery->take(4)->get();
            }
            if (Schema::hasTable('date_places')) {
                $datePlaces = DatePlace::orderByDesc('rating')->take(4)->get();
            }
        } catch (Throwable) {
            // keep landing resilient
        }

        $mapCity = $pageData['city'] ?: 'Himachal Pradesh';

        return view('pages.seo-landing', [
            'slug' => $slug,
            'page' => $pageData,
            'indexableCityPage' => true,
            'canonicalUrl' => SeoService::canonicalForPath('/'.$slug),
            'localMembers' => $localMembers,
            'datePlaces' => $datePlaces,
            'cityCafes' => CityCafes::forCity($slug, $mapCity, 'Himachal Pradesh', 'India', $pageData['ideas'][0] ?? 'Mall Road & Local Cafés'),
        ]);
    }

    public function sitemap(SeoService $seo): Response
    {
        return response($seo->renderSitemapXml(), 200)
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    public function robots(SeoService $seo): Response
    {
        return response($seo->renderRobotsTxt(), 200)
            ->header('Content-Type', 'text/plain; charset=UTF-8');
    }
}
