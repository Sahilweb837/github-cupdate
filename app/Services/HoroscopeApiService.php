<?php

namespace App\Services;

use App\Data\SeoAstrology;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Throwable;

class HoroscopeApiService
{
    /**
     * Fetch today's horoscope for a sign using external astrology API (cached per sign+date)
     * with clean deterministic fallback so dated horoscopes always render fast.
     *
     * @return array{date: string, sign: string, prediction: string, source: string}
     */
    public static function forSignToday(string $signSlug): array
    {
        $cleanSign = strtolower(trim($signSlug));
        $todayKey = now('Asia/Kolkata')->format('Y-m-d');
        $todayHuman = now('Asia/Kolkata')->format('F j, Y');

        return Cache::remember("cupdate:horoscope_api:{$todayKey}:{$cleanSign}", 21600, function () use ($cleanSign, $todayHuman) {
            try {
                $response = Http::timeout(2)->acceptJson()->get('https://horoscope-app-api.vercel.app/api/v1/get-horoscope/daily', [
                    'sign' => ucfirst($cleanSign),
                    'day' => 'TODAY',
                ]);

                if ($response->successful()) {
                    $json = $response->json();
                    $text = trim((string) ($json['data']['horoscope_data'] ?? ''));
                    if ($text !== '') {
                        return [
                            'date' => $todayHuman,
                            'sign' => ucfirst($cleanSign),
                            'prediction' => $text,
                            'source' => 'live_api',
                        ];
                    }
                }
            } catch (Throwable) {
                // Fallback gracefully to CupDate astrological forecast
            }

            $all = SeoAstrology::dailyRashifal();
            $matched = collect($all)->firstWhere('slug', $cleanSign);

            return [
                'date' => $todayHuman,
                'sign' => ucfirst($cleanSign),
                'prediction' => $matched['love_forecast'] ?? 'Meaningful conversation over a calm daytime coffee brings clarity and warmth today.',
                'source' => 'cupdate_rashi',
            ];
        });
    }
}
