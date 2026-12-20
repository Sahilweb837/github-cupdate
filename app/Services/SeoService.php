<?php

namespace App\Services;

use App\Data\CityCafes;
use App\Data\SeoAstrology;
use App\Data\SeoCities;
use App\Data\SeoGuides;
use App\Data\SeoUsaPages;
use App\Models\BlogPost;
use App\Models\Moment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Throwable;

class SeoService
{
    public static function baseUrl(): string
    {
        return rtrim((string) config('seo.canonical_url', 'https://cupdate.in'), '/');
    }

    public static function canonicalForPath(string $path = '/'): string
    {
        $clean = '/'.ltrim($path, '/');
        $clean = $clean === '/' ? '/' : rtrim($clean, '/');

        return self::baseUrl().($clean === '/' ? '' : $clean);
    }

    public static function canonicalForRequest(Request $request, ?string $override = null): string
    {
        if ($override) {
            return $override;
        }

        $path = $request->getPathInfo() ?: '/';
        $path = preg_replace('#^/(?:public/)?(?:index\.php)?#i', '', $path) ?: '/';
        $aliases = [
            '/index.html' => '/',
            '/home' => '/',
            '/home.php' => '/',
            '/about' => '/about-us',
            '/about.php' => '/about-us',
            '/contact.php' => '/contact',
            '/safety.php' => '/safety',
            '/blog.php' => '/blog',
            '/guides' => '/blog',
            '/guides.php' => '/blog',
            '/discover.php' => '/discover',
            '/cities.php' => '/cities',
            '/dates' => '/how-it-works',
            '/coffee-date-ideas' => '/coffee-date-ideas-in-himachal-pradesh',
            '/video' => '/live-video',
            '/video.php' => '/live-video',
            '/video-chat' => '/live-video',
            '/live-video.php' => '/live-video',
            '/cuptv' => '/live-video',
            '/moments.php' => '/moments',
            '/cafes.php' => '/cafes',
            '/truth-or-dare' => '/truth-and-dare',
            '/travel-groups.php' => '/travel-groups',
        ];
        $path = $aliases[$path] ?? $path;
        if (str_starts_with($path, '/dating-') && ! str_starts_with($path, '/dating-in-') && ! str_starts_with($path, '/dating-etiquette')) {
            $stripped = preg_replace('/^\/dating-/', '', $path);
            if ($stripped && ($citySlug = SeoCities::canonicalSlug($stripped))) {
                $path = '/dating-in/'.$citySlug;
            }
        }
        if (str_starts_with($path, '/dating-in/')) {
            $slug = substr($path, strlen('/dating-in/'));
            if ($citySlug = SeoCities::canonicalSlug($slug)) {
                $path = '/dating-in/'.$citySlug;
            }
        }

        // Only preserve pagination on clean directory/blog/discover pages without filter/tracking params
        $hasFilterOrTracking = $request->hasAny(['filter', 'sort', 'q', 'city', 'interest', 'tag', 'utm_source', 'utm_medium', 'utm_campaign', 'fbclid', 'gclid', 'ref']);
        $page = $hasFilterOrTracking ? 1 : (int) $request->query('page', 1);

        $base = self::canonicalForPath($path);

        return $page > 1 ? $base.'?page='.$page : $base;
    }

    public function sitemapEntries(): array
    {
        $today = now()->toAtomString();

        $entries = [
            ['loc' => self::canonicalForPath('/'), 'lastmod' => $today, 'changefreq' => 'daily', 'priority' => '1.0', 'image' => self::baseUrl().'/images/cupdate-scene.svg', 'image_title' => 'CupDate Free Coffee & CupTV Live Video Dating Website'],
            ['loc' => self::canonicalForPath('/discover'), 'lastmod' => $today, 'changefreq' => 'daily', 'priority' => '0.9'],
            ['loc' => self::canonicalForPath('/live-video'), 'lastmod' => $today, 'changefreq' => 'daily', 'priority' => '0.95'],
            ['loc' => self::canonicalForPath('/moments'), 'lastmod' => $today, 'changefreq' => 'daily', 'priority' => '0.9'],
            ['loc' => self::canonicalForPath('/cafes'), 'lastmod' => $today, 'changefreq' => 'daily', 'priority' => '0.9'],
            ['loc' => self::canonicalForPath('/cities'), 'lastmod' => $today, 'changefreq' => 'weekly', 'priority' => '0.9'],
            ['loc' => self::canonicalForPath('/astrology'), 'lastmod' => $today, 'changefreq' => 'weekly', 'priority' => '0.9'],
            ['loc' => self::canonicalForPath('/daily-rashifal'), 'lastmod' => $today, 'changefreq' => 'daily', 'priority' => '0.9'],
            ['loc' => self::canonicalForPath('/truth-and-dare'), 'lastmod' => $today, 'changefreq' => 'weekly', 'priority' => '0.9'],
            ['loc' => self::canonicalForPath('/travel-groups'), 'lastmod' => $today, 'changefreq' => 'weekly', 'priority' => '0.9'],
            ['loc' => self::canonicalForPath('/icebreaker-questions'), 'lastmod' => $today, 'changefreq' => 'weekly', 'priority' => '0.85'],
            ['loc' => self::canonicalForPath('/weekend-meetups'), 'lastmod' => $today, 'changefreq' => 'weekly', 'priority' => '0.85'],
            ['loc' => self::canonicalForPath('/speed-dating'), 'lastmod' => $today, 'changefreq' => 'weekly', 'priority' => '0.85'],
            ['loc' => self::canonicalForPath('/couple-activities'), 'lastmod' => $today, 'changefreq' => 'weekly', 'priority' => '0.85'],
            ['loc' => self::canonicalForPath('/college-dating-india'), 'lastmod' => $today, 'changefreq' => 'weekly', 'priority' => '0.85'],
            ['loc' => self::canonicalForPath('/solo-travel-companions'), 'lastmod' => $today, 'changefreq' => 'weekly', 'priority' => '0.85'],
            ['loc' => self::canonicalForPath('/dating-etiquette-india'), 'lastmod' => $today, 'changefreq' => 'weekly', 'priority' => '0.85'],
            ['loc' => self::canonicalForPath('/free-live-video-chat'), 'lastmod' => $today, 'changefreq' => 'daily', 'priority' => '0.9'],
            ['loc' => self::canonicalForPath('/omegle-alternative'), 'lastmod' => $today, 'changefreq' => 'daily', 'priority' => '0.9'],
            ['loc' => self::canonicalForPath('/how-it-works'), 'lastmod' => $today, 'changefreq' => 'weekly', 'priority' => '0.8'],
            ['loc' => self::canonicalForPath('/safety'), 'lastmod' => $today, 'changefreq' => 'weekly', 'priority' => '0.8'],
            ['loc' => self::canonicalForPath('/about-us'), 'lastmod' => $today, 'changefreq' => 'monthly', 'priority' => '0.7'],
            ['loc' => self::canonicalForPath('/contact'), 'lastmod' => $today, 'changefreq' => 'monthly', 'priority' => '0.6'],
            ['loc' => self::canonicalForPath('/blog'), 'lastmod' => $today, 'changefreq' => 'daily', 'priority' => '0.85'],
            ['loc' => self::canonicalForPath('/rishta'), 'lastmod' => $today, 'changefreq' => 'weekly', 'priority' => '0.8'],
            ['loc' => self::canonicalForPath('/community/lgbtq'), 'lastmod' => $today, 'changefreq' => 'weekly', 'priority' => '0.8'],
            ['loc' => self::canonicalForPath('/dating-in-himachal-pradesh'), 'lastmod' => $today, 'changefreq' => 'weekly', 'priority' => '0.9'],
            ['loc' => self::canonicalForPath('/meet-singles-in-kangra'), 'lastmod' => $today, 'changefreq' => 'weekly', 'priority' => '0.9'],
            ['loc' => self::canonicalForPath('/meet-singles-in-dharamshala'), 'lastmod' => $today, 'changefreq' => 'weekly', 'priority' => '0.9'],
            ['loc' => self::canonicalForPath('/meet-singles-in-mandi'), 'lastmod' => $today, 'changefreq' => 'weekly', 'priority' => '0.9'],
            ['loc' => self::canonicalForPath('/coffee-date-ideas-in-himachal-pradesh'), 'lastmod' => $today, 'changefreq' => 'weekly', 'priority' => '0.9'],
            ['loc' => self::canonicalForPath('/privacy-policy'), 'lastmod' => $today, 'changefreq' => 'yearly', 'priority' => '0.4'],
            ['loc' => self::canonicalForPath('/terms-and-conditions'), 'lastmod' => $today, 'changefreq' => 'yearly', 'priority' => '0.4'],
            ['loc' => self::canonicalForPath('/community-guidelines'), 'lastmod' => $today, 'changefreq' => 'yearly', 'priority' => '0.4'],
            ['loc' => self::canonicalForPath('/content-policy'), 'lastmod' => $today, 'changefreq' => 'yearly', 'priority' => '0.5'],
            ['loc' => self::canonicalForPath('/safety-center'), 'lastmod' => $today, 'changefreq' => 'monthly', 'priority' => '0.5'],
        ];

        $seenLocs = array_flip(array_column($entries, 'loc'));

        $topLevelGuidePaths = [
            'rishta' => '/rishta',
            'community-lgbtq' => '/community/lgbtq',
            'icebreaker-questions' => '/icebreaker-questions',
            'weekend-meetups' => '/weekend-meetups',
            'speed-dating' => '/speed-dating',
            'couple-activities' => '/couple-activities',
            'college-dating-india' => '/college-dating-india',
            'solo-travel-companions' => '/solo-travel-companions',
            'dating-etiquette-india' => '/dating-etiquette-india',
        ];

        foreach (SeoGuides::all() as $guide) {
            $guidePath = $topLevelGuidePaths[$guide['slug']] ?? ('/blog/'.$guide['slug']);
            $loc = self::canonicalForPath($guidePath);
            if (! isset($seenLocs[$loc])) {
                $seenLocs[$loc] = true;
                $entries[] = [
                    'loc' => $loc,
                    'lastmod' => $today,
                    'changefreq' => 'weekly',
                    'priority' => '0.85',
                    'image' => self::baseUrl().'/images/cupdate-scene.svg',
                    'image_title' => $guide['h1'],
                ];
            }
        }

        $countryHubs = ['india', 'united-states', 'australia', 'united-kingdom', 'canada', 'new-zealand', 'europe', 'uae'];
        foreach (SeoCities::all() as $city) {
            $loc = self::canonicalForPath('/dating-in/'.$city['slug']);
            if (! isset($seenLocs[$loc])) {
                $seenLocs[$loc] = true;
                $entries[] = [
                    'loc' => $loc,
                    'lastmod' => $today,
                    'changefreq' => 'weekly',
                    'priority' => in_array($city['slug'], $countryHubs, true) ? '0.9' : '0.8',
                ];
            }
        }

        // Shops & Business Directory + 56 USA .html SEO pages
        $shopLoc = self::canonicalForPath('/shops');
        if (! isset($seenLocs[$shopLoc])) {
            $seenLocs[$shopLoc] = true;
            $entries[] = ['loc' => $shopLoc, 'lastmod' => $today, 'changefreq' => 'daily', 'priority' => '0.85'];
        }

        foreach (SeoUsaPages::all() as $usaPage) {
            $loc = self::canonicalForPath('/usa/'.$usaPage['slug'].'.html');
            if (! isset($seenLocs[$loc])) {
                $seenLocs[$loc] = true;
                $entries[] = [
                    'loc' => $loc,
                    'lastmod' => $today,
                    'changefreq' => 'weekly',
                    'priority' => $usaPage['kind'] === 'topic' ? '0.9' : '0.85',
                ];
            }
        }

        foreach (SeoAstrology::supportedLanguages() as $code => $langMeta) {
            if ($code === 'en') {
                continue;
            }
            $loc = self::canonicalForPath('/daily-rashifal/'.$code);
            if (! isset($seenLocs[$loc])) {
                $seenLocs[$loc] = true;
                $entries[] = [
                    'loc' => $loc,
                    'lastmod' => $today,
                    'changefreq' => 'daily',
                    'priority' => '0.85',
                ];
            }
        }

        foreach (SeoAstrology::signs() as $rashiSign) {
            $loc = self::canonicalForPath('/rashifal/'.$rashiSign['slug']);
            if (! isset($seenLocs[$loc])) {
                $seenLocs[$loc] = true;
                $entries[] = [
                    'loc' => $loc,
                    'lastmod' => $today,
                    'changefreq' => 'daily',
                    'priority' => '0.85',
                ];
            }
        }

        foreach (SeoAstrology::all() as $astro) {
            $loc = self::canonicalForPath('/astrology/'.$astro['slug']);
            if (! isset($seenLocs[$loc])) {
                $seenLocs[$loc] = true;
                $entries[] = [
                    'loc' => $loc,
                    'lastmod' => $today,
                    'changefreq' => 'weekly',
                    'priority' => '0.8',
                ];
            }
        }

        try {
            $posts = BlogPost::where('is_published', true)->latest('published_at')->get();
            foreach ($posts as $post) {
                $loc = self::canonicalForPath('/blog/'.$post->slug);
                if (! isset($seenLocs[$loc])) {
                    $seenLocs[$loc] = true;
                    $entries[] = [
                        'loc' => $loc,
                        'lastmod' => ($post->updated_at ?? $post->published_at ?? now())->toAtomString(),
                        'changefreq' => 'monthly',
                        'priority' => '0.75',
                        'image' => $post->cover_image ? self::baseUrl().'/'.ltrim($post->cover_image, '/') : null,
                        'image_title' => $post->title,
                    ];
                }
            }
        } catch (Throwable) {
            // Keep static SEO entries resilient if DB is unavailable during CLI generation
        }

        try {
            if (Schema::hasTable('posts')) {
                $moments = Moment::where('is_approved', true)->where('is_flagged', false)->latest('created_at')->take(50)->get();
                foreach ($moments as $moment) {
                    $entries[] = [
                        'loc' => self::canonicalForPath('/moments/'.$moment->id),
                        'lastmod' => ($moment->created_at ?? now())->toAtomString(),
                        'changefreq' => 'weekly',
                        'priority' => '0.6',
                        'image' => $moment->image_url ? self::baseUrl().'/'.ltrim($moment->image_url, '/') : null,
                        'image_title' => 'CupDate Moment'.($moment->city ? ' in '.$moment->city : ''),
                    ];
                }
            }
        } catch (Throwable) {
            // Ignore when DB is offline
        }

        return $entries;
    }

    public function renderSitemapXml(): string
    {
        return view('pages.sitemap', ['entries' => $this->sitemapEntries()])->render();
    }

    public function renderRobotsTxt(): string
    {
        $sitemapUrl = self::canonicalForPath('/sitemap.xml');

        $aiBots = [
            'Googlebot',
            'Google-Extended',
            'Bingbot',
            'GPTBot',
            'OAI-SearchBot',
            'ChatGPT-User',
            'ClaudeBot',
            'Claude-Web',
            'anthropic-ai',
            'PerplexityBot',
            'Applebot',
            'Applebot-Extended',
            'CCBot',
        ];

        $lines = [
            '# CupDate (cupdate.in) - Search Engine & AI Discovery Robots Rules',
            'User-agent: *',
            'Allow: /',
            'Allow: /llms.txt',
            '',
            '# Private authenticated & API endpoints only',
            'Disallow: /admin',
            'Disallow: /admin/',
            'Disallow: /app',
            'Disallow: /app/',
            'Disallow: /live-stats',
            'Disallow: /live-video/poll',
            'Disallow: /live-video/signal',
            'Disallow: /live-video/leave',
            '',
            '# Crawl budget: filter/search variants carry noindex + canonical tags in HTML',
            '',
        ];

        foreach ($aiBots as $bot) {
            $lines[] = "User-agent: {$bot}";
            $lines[] = 'Allow: /';
            $lines[] = 'Disallow: /admin/';
            $lines[] = 'Disallow: /app/';
            $lines[] = '';
        }

        $lines[] = 'Sitemap: '.$sitemapUrl;
        $lines[] = '';

        return implode("\n", $lines);
    }

    public function writeStaticFiles(): void
    {
        file_put_contents(public_path('sitemap.xml'), $this->renderSitemapXml());
        file_put_contents(public_path('robots.txt'), $this->renderRobotsTxt());
    }
}
