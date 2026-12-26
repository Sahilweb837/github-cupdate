<?php

namespace Tests\Feature;

use App\Data\SeoAstrology;
use App\Data\SeoCities;
use App\Models\User;
use App\Services\SafetyModerationService;
use App\Support\SqlSafe;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class LiveAndSeoFeaturesTest extends TestCase
{
    use RefreshDatabase;

    public function test_over_200_indian_and_global_seo_cities_are_registered_and_render(): void
    {
        $cities = SeoCities::all();
        $this->assertGreaterThanOrEqual(800, count($cities));

        $this->get('/')->assertStatus(200)->assertSee('Free Forever Access')->assertSee('Explore Cities');
        $this->get('/cities')->assertStatus(200)->assertSee('Free Dating in New Delhi')->assertSee('Free Dating in McLeod Ganj');
        $this->get('/dating-in/shimla')->assertStatus(200)->assertSee('Shimla')->assertSee('Frequently Asked Questions');
        $this->get('/dating-in/mcleod-ganj')->assertStatus(200)->assertSee('McLeod Ganj');
        $this->get('/dating-in/bengaluru')->assertStatus(200)->assertSee('Bengaluru');
        $this->get('/dating-in/india')->assertStatus(200)->assertSee('India');
        $this->get('/astrology')->assertStatus(200)->assertSee('Zodiac Sign');
        $this->get('/astrology/aries-and-libra')->assertStatus(200)->assertSee('Aries and Libra');
        $this->get('/sitemap.xml')
            ->assertStatus(200)
            ->assertSee('/dating-in/mumbai')
            ->assertSee('/cafes')
            ->assertSee('/astrology/aries-and-libra');
    }

    public function test_cuptv_live_video_moments_and_real_live_stats_endpoints_work(): void
    {
        $this->get('/live-video')->assertStatus(200)->assertSee('CupTV')->assertSee('Start Live Match');
        $this->get('/moments')->assertStatus(200)->assertSee('Share Coffee Moments');
        $this->get('/cafes')->assertStatus(200)->assertSee('Women-Friendly Café Reviews');

        $stats = $this->getJson('/live-stats')->assertStatus(200)->json();
        $this->assertArrayHasKey('active_visitors', $stats);
        $this->assertArrayHasKey('online_members', $stats);
        $this->assertArrayHasKey('live_video_active', $stats);

        $join = $this->postJson('/live-video/join', [
            'target_gender' => 'everyone',
            'country' => 'India',
        ])->assertStatus(200)->json();

        $this->assertTrue($join['ok']);
        $this->assertNotEmpty($join['queue_id']);
    }

    public function test_cuptv_double_fullscreen_seo_and_screenshot_abuse_admin_workflow(): void
    {
        \Illuminate\Support\Facades\Storage::fake('local');

        $this->get('/live-video')
            ->assertStatus(200)
            ->assertSee('Double Fullscreen')
            ->assertSee('omeReportModal', false)
            ->assertSee('Nudity-Free');

        $this->get('/free-live-video-chat')->assertStatus(200)->assertSee('Double Full-Screen');
        $this->get('/omegle-alternative')->assertStatus(200)->assertSee('Omegle');
        $this->get('/ometv-alternative')->assertRedirect('/omegle-alternative');
        $this->get('/sitemap.xml')->assertStatus(200)->assertSee('/free-live-video-chat')->assertSee('/omegle-alternative');

        // 1x1 transparent PNG base64
        $samplePng = 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg==';

        $join = $this->postJson('/live-video/join', [
            'target_gender' => 'everyone',
            'country' => 'India',
        ])->assertStatus(200)->json();

        $reportRes = $this->postJson('/live-video/report', [
            'queue_id' => $join['queue_id'],
            'reason' => 'Nudity or Sexual Content',
            'details' => 'Explicit video stream reported by user',
            'screenshot' => $samplePng,
        ])->assertStatus(200)->json();

        $this->assertTrue($reportRes['ok']);
        $this->assertTrue($reportRes['screenshot_saved']);

        $report = \App\Models\LiveVideoReport::first();
        $this->assertNotNull($report);
        $this->assertSame('pending', $report->status);
        $this->assertNotNull($report->screenshot_path);
        \Illuminate\Support\Facades\Storage::disk('local')->assertExists($report->screenshot_path);

        $admin = User::create([
            'email' => 'mod-video@cupdate.in',
            'password_hash' => Hash::make('Secret123!'),
            'full_name' => 'CupDate Video Moderator',
            'dob' => '1995-05-10',
            'gender' => 'other',
            'preference' => 'everyone',
            'city' => 'Shimla',
            'state' => 'Himachal Pradesh',
            'is_admin' => true,
            'role' => 'moderator',
            'status' => 'active',
        ]);

        $this->actingAs($admin)
            ->get('/admin/moderation')
            ->assertStatus(200)
            ->assertSee('CupTV Live Video Screenshot Reports')
            ->assertSee('Nudity or Sexual Content');

        $this->actingAs($admin)
            ->get(route('admin.video-reports.screenshot', $report))
            ->assertStatus(200);

        $this->actingAs($admin)
            ->post(route('admin.video-reports.update', $report), [
                'status' => 'banned',
                'admin_notes' => 'Confirmed nudity violation from screenshot.',
            ])
            ->assertRedirect();

        $report->refresh();
        $this->assertSame('banned', $report->status);
        $this->assertSame('Confirmed nudity violation from screenshot.', $report->admin_notes);
        $this->assertSame($admin->id, $report->reviewed_by);
    }

    public function test_messages_cafe_reviews_and_safety_moderation_work_end_to_end(): void
    {
        $safety = app(SafetyModerationService::class);
        $this->assertFalse($safety->screenText('send nude pics now http://a.com http://b.com')['allowed']);
        $this->assertTrue($safety->screenText('Enjoying an iced latte at Mall Road in Shimla!')['allowed']);

        $sender = User::create([
            'email' => 'aarav@cupdate.in',
            'password_hash' => Hash::make('Secret123!'),
            'full_name' => 'Aarav Sharma',
            'dob' => '1999-05-10',
            'gender' => 'male',
            'preference' => 'everyone',
            'city' => 'Shimla',
            'state' => 'Himachal Pradesh',
            'status' => 'active',
        ]);

        $partner = User::create([
            'email' => 'meera@cupdate.in',
            'password_hash' => Hash::make('Secret123!'),
            'full_name' => 'Meera Thakur',
            'dob' => '2000-08-14',
            'gender' => 'female',
            'preference' => 'everyone',
            'city' => 'Dharamshala',
            'state' => 'Himachal Pradesh',
            'status' => 'active',
        ]);

        // Messaging UI opens, sends JSON message, and polls cleanly
        $this->actingAs($sender)
            ->get('/app/profile')
            ->assertStatus(200)
            ->assertDontSee('MySQL')
            ->assertSee('Edit Your CupDate Profile');

        $this->actingAs($sender)
            ->get('/app/messages?with='.$partner->id)
            ->assertStatus(200)
            ->assertSee('Meera')
            ->assertSee('data-skeleton-loader', false)
            ->assertSee('enterkeyhint="send"', false);

        $sendRes = $this->actingAs($sender)
            ->postJson('/app/messages/'.$partner->id, [
                'message' => 'Hi Meera, want to grab coffee in Dharamshala?',
            ])
            ->assertStatus(200)
            ->json();

        $this->assertTrue($sendRes['ok']);
        $this->assertSame('Hi Meera, want to grab coffee in Dharamshala?', $sendRes['message']['body']);

        $pollRes = $this->actingAs($partner)
            ->getJson('/app/messages/'.$sender->id.'/poll?after=0')
            ->assertStatus(200)
            ->json();

        $this->assertCount(1, $pollRes['messages']);

        // Café review submission & spam rejection
        $this->actingAs($partner)
            ->post('/cafes', [
                'cafe_name' => 'Illiterati Books & Cafe',
                'city' => 'Dharamshala',
                'rating' => 5,
                'safety_tag' => 'Women-Friendly & Safe',
                'review_text' => 'Bright sunlit balcony, kind staff, and peaceful vibe for a daytime coffee.',
            ])
            ->assertRedirect('/cafes');

        $this->get('/cafes')->assertStatus(200)->assertSee('Illiterati Books & Cafe');

        // Moments moderation
        $this->actingAs($partner)
            ->post('/moments', [
                'content' => 'Send nude pics on onlyfans right now',
            ])
            ->assertSessionHasErrors('content');

        $this->actingAs($partner)
            ->post('/moments', [
                'content' => 'Afternoon cappuccino overlooking Dharamshala hills!',
                'city' => 'Dharamshala',
                'mood' => 'Coffee Vibes',
            ])
            ->assertRedirect('/moments');

        $this->get('/moments')->assertStatus(200)->assertSee('Dharamshala hills!');
    }

    public function test_admin_dashboard_tracks_and_displays_real_visitor_locations(): void
    {
        $this->withHeaders([
            'CF-IPCountry' => 'IN',
            'X-Geo-City' => 'Dharamshala',
            'X-Geo-Region' => 'Himachal Pradesh',
            'User-Agent' => 'Mozilla/5.0 (iPhone; CPU iPhone OS 17_0 like Mac OS X) Mobile',
        ])->get('/')->assertStatus(200);

        $admin = User::create([
            'email' => 'admin-analytics@cupdate.in',
            'password_hash' => Hash::make('Secret123!'),
            'full_name' => 'CupDate Super Admin',
            'dob' => '1995-05-10',
            'gender' => 'other',
            'preference' => 'everyone',
            'city' => 'Shimla',
            'state' => 'Himachal Pradesh',
            'is_admin' => true,
            'role' => 'super_admin',
            'status' => 'active',
        ]);

        $this->actingAs($admin)
            ->get('/admin')
            ->assertStatus(200)
            ->assertSee('Where Visitors Come From')
            ->assertSee('Dharamshala')
            ->assertSee('Himachal Pradesh')
            ->assertSee('Mobile');
    }

    public function test_search_console_legacy_php_city_blog_and_ai_crawler_urls_succeed(): void
    {
        $okRoutes = [
            '/community/lgbtq',
            '/rishta',
            '/blog/dating-pune',
            '/blog/best-himachal-dating-website',
            '/blog/best-delhi-dating-website',
            '/blog/haryana-dating-guide',
            '/blog/women-dating-safety-guide-india',
            '/blog/how-to-impress-on-a-first-date',
            '/dating-in/patiala',
            '/dating-in/chandigarh',
            '/dating-in/manali',
        ];

        foreach ($okRoutes as $route) {
            $this->get($route)->assertStatus(200);
        }

        $redirects = [
            '/city/patiala' => '/dating-in/patiala',
            '/city/delhi-ncr' => '/dating-in/delhi-ncr',
            '/city/toronto' => '/dating-in/toronto',
            '/city/chandigarh' => '/dating-in/chandigarh',
            '/city/manali' => '/dating-in/manali',
            '/faq.php' => '/blog/faq',
            '/dates' => '/how-it-works',
            '/disclaimer.php' => '/blog/disclaimer',
            '/terms' => '/terms-and-conditions',
            '/privacy' => '/privacy-policy',
            '/coffee-date-ideas' => '/coffee-date-ideas-in-himachal-pradesh',
            '/community-guidelines.php' => '/community-guidelines',
            '/dating-navi-mumbai' => '/dating-in/navi-mumbai',
            '/dating-in-bathinda' => '/dating-in/bathinda',
            '/blog-how-to-report-suspicious-profile.php' => '/blog/how-to-report-suspicious-profile',
            '/blog-mbti-personality-dating-compatibility.php' => '/blog/mbti-personality-dating-compatibility',
            '/dating-karachi' => '/dating-in/karachi',
            '/tips-red-flags.php' => '/blog/tips-red-flags',
            '/dating-up' => '/dating-in/up',
            '/city.php?city=jamshedpur' => '/dating-in/jamshedpur',
            '/city.php?city=peshawar' => '/dating-in/peshawar',
        ];

        foreach ($redirects as $legacy => $target) {
            $this->get($legacy)->assertRedirect($target);
        }

        $this->get('/robots.txt')
            ->assertStatus(200)
            ->assertSee('ClaudeBot')
            ->assertSee('GPTBot')
            ->assertSee('PerplexityBot');

        $this->assertFileExists(public_path('llms.txt'));
    }

    public function test_security_headers_online_users_by_city_favicon_and_design_rules(): void
    {
        $this->assertFileExists(public_path('images/cupdate-logo.svg'));
        $this->assertFileExists(public_path('images/cupdate-logo.jpg'));

        $this->assertSame('abc\\%\\_def\\\\', SqlSafe::escapeLike('  abc%_def\\  '));

        User::create([
            'email' => 'kavita.shimla@example.com',
            'password_hash' => Hash::make('Secret123!'),
            'full_name' => 'Kavita Thakur',
            'dob' => '1999-03-15',
            'gender' => 'female',
            'preference' => 'everyone',
            'city' => 'Shimla',
            'state' => 'Himachal Pradesh',
            'country' => 'India',
            'is_online' => true,
            'last_active' => now(),
            'status' => 'active',
        ]);

        $admin = User::create([
            'email' => 'admin-security@cupdate.in',
            'password_hash' => Hash::make('Secret123!'),
            'full_name' => 'Security Admin',
            'dob' => '1994-01-10',
            'gender' => 'other',
            'preference' => 'everyone',
            'city' => 'Shimla',
            'state' => 'Himachal Pradesh',
            'is_admin' => true,
            'role' => 'super_admin',
            'status' => 'active',
        ]);

        foreach (['/', '/privacy-policy', '/terms-and-conditions', '/discover', '/live-video'] as $path) {
            $resp = $this->get($path);
            $resp->assertStatus(200)
                ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
                ->assertHeader('X-Content-Type-Options', 'nosniff')
                ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');

            if ($path === '/') {
                $resp->assertSee('Mandatory 18+ Age Check')
                    ->assertDontSee('hero-couple-walk.jpg')
                    ->assertDontSee('Kismet');
            }
            if ($path === '/discover') {
                $resp->assertSee('hero-couple-walk.jpg')
                    ->assertSee('real-couple-shimla.jpg')
                    ->assertSee('real-couple-delhi.jpg')
                    ->assertSee('couple-cafe-1.jpg');
            }

            $html = $resp->getContent();
            $this->assertStringNotContainsString("\u{2014}", $html);
            $this->assertStringNotContainsString('Made with AI', $html);
        }

        $this->actingAs($admin)
            ->get('/admin')
            ->assertStatus(200)
            ->assertSee('Online Users Right Now by City')
            ->assertSee('Shimla')
            ->assertSee('1 online');
    }

    public function test_google_auth_removed_hashed_visitor_logs_truth_dare_travel_groups_and_skeletons(): void
    {
        // Google auth removed from login UI; legacy /auth/google redirects cleanly to /login without 404
        $this->get('/login')
            ->assertStatus(200)
            ->assertDontSee('Continue with Google');
        $this->get('/auth/google')->assertRedirect('/login');

        // Legacy & alias redirects and canonicals prevent duplicate canonicals and 404s
        $this->get('/dating-in/patiala')
            ->assertStatus(200)
            ->assertSee('<link rel="canonical" href="https://cupdate.in/dating-in/patiala">', false);
        $this->get('/about.php')->assertRedirect('/about-us');
        $this->get('/meet-singles-in-jaipur')->assertRedirect('/dating-in/jaipur');
        $this->get('/truth-or-dare')->assertRedirect('/truth-and-dare');
        $this->get('/video-chat')->assertRedirect('/live-video');
        $this->get('/robots.txt')
            ->assertStatus(200)
            ->assertDontSee('Disallow: /*?filter=');

        // Plain IP is hashed before storing in visitor_logs
        $this->withHeaders(['REMOTE_ADDR' => '198.51.100.77'])
            ->get('/truth-and-dare')
            ->assertStatus(200)
            ->assertSee('data-truth-dare-app', false)
            ->assertSee('id="tdWheelSvg"', false)
            ->assertSee('id="tdCustomInput"', false)
            ->assertSee('Truth or Dare');

        $this->assertDatabaseMissing('visitor_logs', ['ip_address' => '198.51.100.77']);
        $this->assertDatabaseHas('visitor_logs', ['ip_address' => '198.51.100.xxx']);

        // New SEO ranking pages, user search, travel groups & skeleton loaders
        $seoRoutes = [
            '/truth-and-dare',
            '/travel-groups',
            '/travel-groups?q=Spiti',
            '/icebreaker-questions',
            '/weekend-meetups',
            '/speed-dating',
            '/couple-activities',
            '/college-dating-india',
            '/solo-travel-companions',
            '/dating-etiquette-india',
        ];
        foreach ($seoRoutes as $route) {
            $this->get($route)->assertStatus(200);
        }

        foreach (['/', '/discover', '/cafes', '/cities', '/moments', '/travel-groups'] as $pageWithSkeleton) {
            $this->get($pageWithSkeleton)
                ->assertStatus(200)
                ->assertSee('data-skeleton-loader', false);
        }

        $this->get('/sitemap.xml')
            ->assertStatus(200)
            ->assertSee('/truth-and-dare')
            ->assertSee('/travel-groups')
            ->assertSee('/speed-dating')
            ->assertSee('/icebreaker-questions');
    }

    public function test_search_console_drilldown_623_404_patterns_are_resolved(): void
    {
        $redirectExpectations = [
            '/hyderabad' => '/dating-in/hyderabad',
            '/haryana' => '/dating-in/gurugram',
            '/sanjauli' => '/dating-in/shimla',
            '/summer-hill-hpu' => '/dating-in/shimla',
            '/bhuntar' => '/dating-in/kullu',
            '/city.php?name=Kasol' => '/dating-in/kasol',
            '/city.php?name=New%20Shimla' => '/dating-in/shimla',
            '/city.php?city=rawalpindi' => '/dating-in/rawalpindi',
            '/dating-dating-delhi' => '/dating-in/new-delhi',
            '/dating/dating-kullu' => '/dating-in/kullu',
            '/dating-islamabad' => '/dating-in/islamabad',
            '/mcleodganj.php' => '/dating-in/mcleod-ganj',
            '/blog-online-rishta-india-guide' => '/rishta',
            '/blog-introvert-dating.php' => '/blog/how-to-impress-on-a-first-date',
            '/blog-online-dating-safety-tips.php' => '/blog/women-dating-safety-guide-india',
            '/blog/kullu.php' => '/dating-in/kullu',
            '/blog/sitemap.xml' => '/sitemap.xml',
            '/sitemap-post.xml' => '/sitemap.xml',
            '/scam-awareness.php' => '/safety',
            '/freevideocall.php' => '/live-video',
            '/online-dating-punjab-girls.php' => '/dating-in/chandigarh',
            '/india-rishta.php' => '/rishta',
            '/search_term_string' => '/discover',
            '/dating/dharamshala.php' => '/dating-in/dharamshala',
            '/dating/city.php?city=amritsar' => '/dating-in/amritsar',
            '/dating/sitemap.xml' => '/sitemap.xml',
            '/dating/how-it-works.php' => '/how-it-works',
            '/index.php/how-it-works' => '/how-it-works',
            '/index.php/city/jalandhar' => '/city/jalandhar',
            '/index.php/auth/google?popup=1' => '/login',
            '/public/index.php/register' => '/register',
            '/public/register' => '/register',
            '/public/index.php/login' => '/login',
        ];

        foreach ($redirectExpectations as $legacy => $target) {
            $this->get($legacy)->assertRedirect($target);
        }

        // Verify /public/index.php/register POST submission also registers cleanly
        $this->post('/public/index.php/register', [
            'full_name' => 'Karan Verma',
            'email' => 'karan.public.reg@example.com',
            'password' => 'Secret123!',
            'password_confirmation' => 'Secret123!',
            'dob' => '1998-07-20',
            'gender' => 'male',
            'preference' => 'everyone',
            'city' => 'Shimla',
        ])->assertRedirect('/app/profile');

        // Direct modern hubs for GSC cities work 200 OK
        foreach (['/up', '/dating-in/up', '/dating-in/miami', '/dating-in/paris', '/dating-in/tokyo', '/dating-in/lahore', '/dating-in/islamabad'] as $cityPath) {
            $this->get($cityPath)->assertStatus(200);
        }

        $this->get('/truth-and-dare')
            ->assertStatus(200)
            ->assertSee('4-Player Random Wheel')
            ->assertSee('tdCustomForm', false);

        // Retired profile & message URLs return 410 Gone
        $this->get('/user/rahul.kumar')->assertStatus(410);
        $this->get('/messages.php?receiver_id=60')->assertStatus(410);
        $this->get('/dating/profile.php?upgrade=1')->assertStatus(410);
    }

    public function test_adsense_canonical_city_cafes_google_maps_and_sitemap(): void
    {
        // Google AdSense script & ads.txt
        $this->assertFileExists(public_path('ads.txt'));
        $this->assertStringContainsString('pub-8277380491109901', (string) file_get_contents(public_path('ads.txt')));

        $this->get('/')
            ->assertStatus(200)
            ->assertSee('https://www.googletagmanager.com/gtm.js?id=GTM-KBH9GHLZ', false)
            ->assertSee('https://www.googletagmanager.com/gtag/js?id=G-L6T9PP7DW0', false)
            ->assertSee("gtag('config', 'G-L6T9PP7DW0');", false)
            ->assertSee('https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-8277380491109901', false)
            ->assertSee('<link rel="canonical" href="https://cupdate.in">', false);

        // Filtered / UTM URLs carry noindex + clean canonical without query params
        $this->get('/discover?city=Shimla&utm_source=google')
            ->assertStatus(200)
            ->assertSee('<meta name="robots" content="noindex, follow">', false)
            ->assertSee('<link rel="canonical" href="https://cupdate.in/discover">', false);

        // Curated city cafes + Google Maps embed + CafeOrCoffeeShop schema
        $this->get('/dating-in/shimla')
            ->assertStatus(200)
            ->assertSee('<link rel="canonical" href="https://cupdate.in/dating-in/shimla">', false)
            ->assertSee('The Wake & Bake Café')
            ->assertSee('https://maps.google.com/maps?q=', false)
            ->assertSee('id="cityCafeMapFrame"', false)
            ->assertSee('CafeOrCoffeeShop', false);

        // Generated city cafes + Google Maps embed for any other city
        $this->get('/dating-in/patiala')
            ->assertStatus(200)
            ->assertSee('<link rel="canonical" href="https://cupdate.in/dating-in/patiala">', false)
            ->assertSee('Find Coffee Shops in Patiala')
            ->assertSee('https://maps.google.com/maps?q=', false);

        // Sitemap XML has valid entries and no duplicate <loc>
        $sitemap = $this->get('/sitemap.xml');
        $sitemap->assertStatus(200);
        $xml = (string) $sitemap->getContent();
        $this->assertStringContainsString('<urlset', $xml);
        $this->assertStringContainsString('https://cupdate.in/dating-in/shimla', $xml);
        preg_match_all('/<loc>(.*?)<\/loc>/', $xml, $matches);
        $this->assertSame(count($matches[1]), count(array_unique($matches[1])));

        // AdSense-compliant Privacy Policy, Terms, Guidelines, Safety Center & About Us
        $this->get('/privacy-policy')
            ->assertStatus(200)
            ->assertSee('Google AdSense')
            ->assertSee('google.com/settings/ads');

        foreach (['/terms-and-conditions', '/community-guidelines', '/safety-center', '/about-us', '/contact'] as $trustRoute) {
            $this->get($trustRoute)->assertStatus(200);
        }

        // Register form has all cities, auto-detect location, couple showcase & geolocation permission
        $this->get('/register')
            ->assertStatus(200)
            ->assertHeader('Permissions-Policy', 'camera=(self), microphone=(self), geolocation=(self)')
            ->assertSee('data-detect-location', false)
            ->assertSee('data-city-select', false)
            ->assertSee('real-couple-shimla.jpg', false)
            ->assertSee('New Delhi')
            ->assertSee('Bengaluru')
            ->assertSee('Shimla');

        // Custom/arbitrary city is rejected; official city from SeoCities succeeds
        $this->post('/register', [
            'full_name' => 'Test User',
            'email' => 'customcity@example.com',
            'dob' => '1998-05-10',
            'city' => 'FakeCustomCity123',
            'gender' => 'female',
            'preference' => 'male',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ])->assertSessionHasErrors('city');

        // High-scale tables & sync command work cleanly
        $this->assertTrue(Schema::hasTable('user_presence'));
        $this->assertTrue(Schema::hasTable('city_member_stats'));
        $this->artisan('cupdate:sync-scale-stats')->assertExitCode(0);

        // Live admin analytics endpoint returns daily_series, top_locations & recent_visitors
        $adminUser = User::create([
            'full_name' => 'Live Admin',
            'email' => 'liveadmin@cupdate.in',
            'password_hash' => Hash::make('password123'),
            'dob' => '1992-01-01',
            'gender' => 'male',
            'preference' => 'everyone',
            'city' => 'Shimla',
            'state' => 'Himachal Pradesh',
            'role' => 'super_admin',
            'is_admin' => true,
            'status' => 'active',
            'profile_visible' => false,
        ]);

        $this->actingAs($adminUser)
            ->getJson('/admin/analytics/live')
            ->assertStatus(200)
            ->assertJsonStructure([
                'active_visitors',
                'today_visits',
                'daily_series',
                'top_locations',
                'recent_visitors',
            ]);

        // SEO Audit fixes: LocalBusiness/WebSite schema, hreflang, non-empty modal heading, CupTV FAQ & llms.txt
        $this->get('/')
            ->assertStatus(200)
            ->assertSee('LocalBusiness', false)
            ->assertSee('SearchAction', false)
            ->assertSee('hreflang="en"', false)
            ->assertDontSee('<h3 id="modalProfileName" class="mt-8"></h3>', false);

        $this->get('/live-video')
            ->assertStatus(200)
            ->assertSee('CupTV: Free Online Talk &amp; Live Video Call', false)
            ->assertSee('FAQPage', false);

        $this->assertStringContainsString('adults-only social discovery and coffee meetup platform', (string) file_get_contents(public_path('llms.txt')));

        // New USA, Europe, China & Australia city pages + global SEO blog guides
        foreach (['/dating-in/houston', '/dating-in/berlin', '/dating-in/shanghai', '/dating-in/beijing', '/dating-in/singapore', '/dating-in/gold-coast'] as $globalCity) {
            $this->get($globalCity)
                ->assertStatus(200)
                ->assertSee('https://maps.google.com/maps?q=', false);
        }

        foreach (['/blog/best-coffee-dating-website-usa-europe-global', '/blog/coffee-dating-vs-swipe-apps-tinder-bumble', '/blog/cuptv-free-online-talk-and-video-call-guide', '/blog/best-coffee-date-cities-china-east-asia', '/blog/daily-rashifal-love-horoscope-coffee-dating', '/blog/vedic-rashi-compatibility-modern-dating-india', '/blog/best-zodiac-matches-for-coffee-dates'] as $blogUrl) {
            $this->get($blogUrl)->assertStatus(200);
        }

        // Daily Rashifal & 301 legacy 404 consolidations
        $this->get('/daily-rashifal')
            ->assertStatus(200)
            ->assertSee('Aaj Ka Rashifal')
            ->assertSee('data-rashi-calculator', false);
        $this->get('/daily-horoscope')->assertRedirect('/daily-rashifal');
        $this->get('/rashifal')->assertRedirect('/daily-rashifal');
        $this->get('/astrology/daily')->assertRedirect('/daily-rashifal');
        $this->get('/daily-rashifal/en')->assertRedirect('/daily-rashifal');

        foreach (['hi', 'pa', 'mr', 'gu', 'ta', 'te', 'bn', 'kn', 'ml', 'es', 'fr'] as $langCode) {
            $this->get("/daily-rashifal/{$langCode}")
                ->assertStatus(200)
                ->assertSee("https://cupdate.in/daily-rashifal/{$langCode}", false)
                ->assertSee('data-daily-rashi-notify', false);
        }

        $this->get('/daily-rashifal/hi')
            ->assertStatus(200)
            ->assertSee('दैनिक मोबाइल राशिफल अलर्ट');

        // Dedicated individual /rashifal/{slug} pages with SVG icons & canonicals
        foreach (['aries', 'taurus', 'leo', 'libra', 'pisces'] as $rSlug) {
            $this->get("/rashifal/{$rSlug}")
                ->assertStatus(200)
                ->assertSee("https://cupdate.in/rashifal/{$rSlug}", false)
                ->assertSee('rashi-svg-icon', false);
        }

        // Daily Rashifal automatically updates across dates
        $dayOne = SeoAstrology::dailyRashifal('2026-12-08');
        $dayTwo = SeoAstrology::dailyRashifal('2026-12-09');
        $this->assertNotSame($dayOne, $dayTwo);
        $this->get('/old-removed-page.html')->assertRedirect('/');
        $this->get('/unknown-legacy.php')->assertRedirect('/');
        $this->get('/wp-content/uploads/test.jpg')->assertRedirect('/');
        $this->get('/tag/dating')->assertRedirect('/blog');
    }

    public function test_shops_business_model_usa_html_pages_adsense_and_multilang_work(): void
    {
        // AdSense meta on homepage without adding /shops to header/footer or language toggle popup
        $home = $this->get('/');
        $home->assertStatus(200)
            ->assertSee('ca-pub-8277380491109901', false)
            ->assertDontSee('cupdateLangModal', false)
            ->assertDontSee('Choose Your Preferred Language', false)
            ->assertDontSee(route('shops.index'), false);

        // Create a Restaurant listing in Dharamshala
        $this->post('/shops', [
            'business_name' => 'Kangra Valley Bistro & Hotel',
            'category' => 'Restaurant',
            'city' => 'Dharamshala',
            'address' => 'Jogibara Road, McLeod Ganj',
            'description' => 'Sunlit terrace cafe and boutique couple-friendly stay overlooking the Dhauladhar range.',
            'date_perk' => '15% off daytime coffee meetups',
            'owner_email' => 'owner@kangravalley.in',
        ])->assertRedirect();

        $listing = \App\Models\BusinessListing::where('city', 'Dharamshala')->first();
        $this->assertNotNull($listing);

        // Update existing listing via manage token / owner email
        $this->post('/shops/update', [
            'listing_id' => $listing->id,
            'owner_email' => 'owner@kangravalley.in',
            'manage_token' => $listing->manage_token,
            'category' => 'Hotel',
            'city' => 'Dharamshala',
            'address' => 'Upper Bhagsu Road, Dharamshala',
            'description' => 'Updated boutique hotel and sunlit rooftop restaurant for daytime coffee dates.',
            'date_perk' => '20% off first meetup coffee',
        ])->assertRedirect();

        $listing->refresh();
        $this->assertSame('Hotel', $listing->category);

        // Post a user review on the shop
        $this->post(route('shops.reviews.store', $listing), [
            'reviewer_name' => 'Ananya',
            'rating' => 5,
            'review_text' => 'Warm staff, peaceful mountain seating, and great espresso.',
        ])->assertRedirect();

        $this->assertSame(1, $listing->fresh()->review_count);

        // Dharamshala city page shows contextual listing + List Your Business Online
        $this->get('/dating-in/dharamshala')
            ->assertStatus(200)
            ->assertSee('Kangra Valley Bistro & Hotel')
            ->assertSee('List Your Business Online');

        // 50-60 USA .html SEO pages & Alternatives Matrix
        $usaPages = \App\Data\SeoUsaPages::all();
        $this->assertGreaterThanOrEqual(50, count($usaPages));
        $this->assertLessThanOrEqual(60, count($usaPages));

        foreach ([
            '/usa/best-coffee-dating-website.html',
            '/usa/usa-and-online-free-tv.html',
            '/usa/friend-tv.html',
            '/usa/dating-websites-alternatives.html',
            '/usa/new-york.html',
        ] as $usaUrl) {
            $this->get($usaUrl)->assertStatus(200)->assertSee('CupDate');
        }

        // Sitemap contains USA .html pages, /shops, and key Indian city SEO hubs
        $this->get('/sitemap.xml')
            ->assertStatus(200)
            ->assertSee('/usa/best-coffee-dating-website.html')
            ->assertSee('/usa/friend-tv.html')
            ->assertSee('/shops')
            ->assertSee('/dating-in/dharamshala')
            ->assertSee('/dating-in/kangra')
            ->assertSee('/dating-in/kolkata');

        // Language switcher + Dated Horoscope API
        $this->get('/locale/hi')->assertRedirect()->assertCookie('cupdate_lang', 'hi');
        $this->getJson('/api/horoscope/aries')
            ->assertStatus(200)
            ->assertJsonPath('ok', true)
            ->assertJsonStructure(['horoscope' => ['date', 'sign', 'prediction']]);
    }

    public function test_password_reset_email_template_and_message_send_poll_work(): void
    {
        $user = User::create([
            'email' => 'resetme@cupdate.in',
            'password_hash' => Hash::make('oldpass123'),
            'full_name' => 'Rohan Verma',
            'dob' => '1998-06-15',
            'gender' => 'male',
            'preference' => 'female',
            'city' => 'Shimla',
            'status' => 'active',
        ]);

        $this->get('/forgot-password')
            ->assertStatus(200)
            ->assertSee('forgotPasswordForm', false)
            ->assertSee('sendPasswordResetEmail', false);

        $res = $this->post('/forgot-password', ['email' => 'resetme@cupdate.in']);
        $res->assertRedirect();
        $resetLink = session('reset_link');
        $this->assertNotEmpty($resetLink);

        $parsedQuery = [];
        parse_str((string) parse_url($resetLink, PHP_URL_QUERY), $parsedQuery);
        $pathParts = explode('/', trim((string) parse_url($resetLink, PHP_URL_PATH), '/'));
        $token = end($pathParts);

        $this->get($resetLink)
            ->assertStatus(200)
            ->assertSee('resetPasswordForm', false);

        $this->post('/reset-password', [
            'token' => $token,
            'email' => $parsedQuery['email'] ?? 'resetme@cupdate.in',
            'password' => 'newpass123',
            'password_confirmation' => 'newpass123',
        ])->assertRedirect('/login');

        $user->refresh();
        $this->assertTrue(\Illuminate\Support\Facades\Hash::check('newpass123', (string) $user->password_hash));

        // Messaging send & poll JSON flow
        $partner = User::create([
            'email' => 'partner@cupdate.in',
            'password_hash' => Hash::make('partner123'),
            'full_name' => 'Ananya Kapoor',
            'dob' => '1999-09-20',
            'gender' => 'female',
            'preference' => 'male',
            'city' => 'Shimla',
            'status' => 'active',
        ]);

        $sendRes = $this->actingAs($user)->postJson(route('app.messages.send', $partner), [
            'message' => 'Hey! Coffee at 5 PM?',
        ]);
        $sendRes->assertStatus(200)
            ->assertJsonPath('ok', true)
            ->assertJsonPath('message.body', 'Hey! Coffee at 5 PM?');

        $pollRes = $this->actingAs($partner)->getJson(route('app.messages.poll', $user).'?after=0');
        $pollRes->assertStatus(200)
            ->assertJsonCount(1, 'messages')
            ->assertJsonPath('messages.0.body', 'Hey! Coffee at 5 PM?');
    }
}
