<?php

namespace App\Data;

class SeoAstrology
{
    /**
     * 12 Zodiac dating & communication profiles for Love & Astrology SEO pages.
     *
     * @return array<string, array{slug: string, name: string, element: string, dates: string, style: string, coffee: string, trait: string}>
     */
    public static function signs(): array
    {
        return [
            'aries' => ['slug' => 'aries', 'name' => 'Aries', 'element' => 'Fire', 'dates' => 'Mar 21 - Apr 19', 'style' => 'Direct, enthusiastic, and energized by spontaneous plans', 'coffee' => 'Double espresso or iced americano at an outdoor terrace', 'trait' => 'Bold conversation and clear intentions'],
            'taurus' => ['slug' => 'taurus', 'name' => 'Taurus', 'element' => 'Earth', 'dates' => 'Apr 20 - May 20', 'style' => 'Warm, steady, and drawn to calm sensory comfort', 'coffee' => 'Caramel latte with fresh bakery pastry in a garden cafe', 'trait' => 'Patience, loyalty, and grounded presence'],
            'gemini' => ['slug' => 'gemini', 'name' => 'Gemini', 'element' => 'Air', 'dates' => 'May 21 - Jun 20', 'style' => 'Curious, witty, and thrives on lively idea exchanges', 'coffee' => 'Cold brew flight or bookstore specialty cafe table', 'trait' => 'Playful banter and wide curiosity'],
            'cancer' => ['slug' => 'cancer', 'name' => 'Cancer', 'element' => 'Water', 'dates' => 'Jun 21 - Jul 22', 'style' => 'Thoughtful, empathetic, and values emotional safety', 'coffee' => 'Warm hazelnut cappuccino at a quiet corner table', 'trait' => 'Kindness, attentive listening, and sincerity'],
            'leo' => ['slug' => 'leo', 'name' => 'Leo', 'element' => 'Fire', 'dates' => 'Jul 23 - Aug 22', 'style' => 'Generous, expressive, and appreciates genuine warmth', 'coffee' => 'Signature mocha or sunlit rooftop brunch coffee', 'trait' => 'Confidence, loyalty, and celebratory energy'],
            'virgo' => ['slug' => 'virgo', 'name' => 'Virgo', 'element' => 'Earth', 'dates' => 'Aug 23 - Sep 22', 'style' => 'Observant, sincere, and notices small thoughtful details', 'coffee' => 'Single-origin pour-over in a clean minimalist cafe', 'trait' => 'Reliability, clarity, and meaningful care'],
            'libra' => ['slug' => 'libra', 'name' => 'Libra', 'element' => 'Air', 'dates' => 'Sep 23 - Oct 22', 'style' => 'Harmonious, charming, and loves balanced give-and-take', 'coffee' => 'Artisanal rose latte or gallery-district espresso bar', 'trait' => 'Diplomacy, aesthetic taste, and fairness'],
            'scorpio' => ['slug' => 'scorpio', 'name' => 'Scorpio', 'element' => 'Water', 'dates' => 'Oct 23 - Nov 21', 'style' => 'Deep, honest, and prefers substance over surface talk', 'coffee' => 'Dark roast flat white at a calm, unhurried cafe', 'trait' => 'Depth, honesty, and fierce devotion'],
            'sagittarius' => ['slug' => 'sagittarius', 'name' => 'Sagittarius', 'element' => 'Fire', 'dates' => 'Nov 22 - Dec 21', 'style' => 'Adventurous, optimistic, and loves travel stories', 'coffee' => 'Mountain-view drip coffee after a morning walk', 'trait' => 'Open-mindedness and humor'],
            'capricorn' => ['slug' => 'capricorn', 'name' => 'Capricorn', 'element' => 'Earth', 'dates' => 'Dec 22 - Jan 19', 'style' => 'Goal-focused, dependable, and respects people’s time', 'coffee' => 'Classic black Americano before or after work', 'trait' => 'Steadiness, ambition, and respect'],
            'aquarius' => ['slug' => 'aquarius', 'name' => 'Aquarius', 'element' => 'Air', 'dates' => 'Jan 20 - Feb 18', 'style' => 'Independent, original, and values friendship-first chemistry', 'coffee' => 'Matcha tonic or indie co-working cafe meetup', 'trait' => 'Original thought and authentic freedom'],
            'pisces' => ['slug' => 'pisces', 'name' => 'Pisces', 'element' => 'Water', 'dates' => 'Feb 19 - Mar 20', 'style' => 'Gentle, creative, and attuned to unspoken warmth', 'coffee' => 'Spiced vanilla latte by a rainy window seat', 'trait' => 'Imagination, empathy, and gentleness'],
        ];
    }

    /**
     * Build 156 zodiac guides (12 individual signs + 144 sign pairs) + Love Topics.
     *
     * @return array<string, array<string, mixed>>
     */
    public static function all(): array
    {
        static $cached = null;
        if ($cached !== null) {
            return $cached;
        }

        $signs = self::signs();
        $out = [];

        foreach ($signs as $slug => $sign) {
            $out[$slug] = [
                'slug' => $slug,
                'kind' => 'sign',
                'sign_a' => $sign,
                'sign_b' => null,
                'title' => "{$sign['name']} Dating, Love Compatibility & First Coffee Date Guide | CupDate",
                'h1' => "{$sign['name']} Love, Personality & Coffee Dating Guide",
                'description' => "Explore {$sign['name']} ({$sign['dates']}) dating traits, {$sign['element']} element compatibility, conversation tips, and best coffee date ideas on CupDate.",
                'intro' => "{$sign['name']} ({$sign['element']} sign, {$sign['dates']}) brings {$sign['trait']} to every conversation. {$sign['style']}.",
                'coffee_idea' => $sign['coffee'],
                'paragraphs' => [
                    "When connecting with a {$sign['name']} on CupDate, sincerity and clear pacing make all the difference. Their natural strength lies in {$sign['trait']}, making daytime coffee dates an ideal setting to explore shared values comfortably.",
                    "Start with a 5-minute CupTV video hello or a relaxed message about travel, books, or weekend routines, then suggest meeting at {$sign['coffee']}.",
                ],
                'faqs' => [
                    ['q' => "What is {$sign['name']}'s ideal first coffee date?", 'a' => "A comfortable public daytime spot featuring {$sign['coffee']} suits {$sign['name']} best."],
                    ['q' => "How does {$sign['name']} communicate in early dating?", 'a' => "{$sign['style']}, with particular appreciation for {$sign['trait']}."],
                    ['q' => 'Can I meet compatible signs near my city on CupDate?', 'a' => 'Yes. CupDate connects 18+ members across India and global cities for free 1-to-1 chat, live video, and daytime café meetups.'],
                ],
            ];
        }

        foreach ($signs as $slugA => $a) {
            foreach ($signs as $slugB => $b) {
                $pairSlug = "{$slugA}-and-{$slugB}";
                $harmony = self::elementHarmony($a['element'], $b['element']);

                $out[$pairSlug] = [
                    'slug' => $pairSlug,
                    'kind' => 'pair',
                    'sign_a' => $a,
                    'sign_b' => $b,
                    'title' => "{$a['name']} and {$b['name']} Love Compatibility & Dating Guide | CupDate",
                    'h1' => "{$a['name']} and {$b['name']} Compatibility Over Coffee",
                    'description' => "How do {$a['name']} ({$a['element']}) and {$b['name']} ({$b['element']}) connect in love, friendship, and communication? Read the CupDate astrology compatibility guide.",
                    'intro' => "{$a['name']} ({$a['element']}) and {$b['name']} ({$b['element']}) create {$harmony['headline']}. Together they balance {$a['trait']} with {$b['trait']}.",
                    'coffee_idea' => $a['coffee'],
                    'paragraphs' => [
                        $harmony['detail'],
                        "On a first date, {$a['name']} tends toward '{$a['style']}' while {$b['name']} leans into '{$b['style']}'. A neutral, sunlit neighborhood café gives both people breathing room to listen carefully and enjoy the moment.",
                    ],
                    'faqs' => [
                        ['q' => "Are {$a['name']} and {$b['name']} compatible for a long-term relationship?", 'a' => "{$harmony['detail']} Clear communication and shared respect matter far more than sun signs alone."],
                        ['q' => "What is a good icebreaker for {$a['name']} and {$b['name']}?", 'a' => "Play a quick round of CupDate Truth or Dare or talk about travel stories over {$b['coffee']}."],
                        ['q' => "Where can {$a['name']} and {$b['name']} meet safely?", 'a' => 'Start with free CupDate messaging and CupTV live video, then choose a women-friendly daytime café in your city.'],
                    ],
                ];
            }
        }

        $cached = $out;

        return $cached;
    }

    public static function findBySlug(string $slug): ?array
    {
        return self::all()[strtolower(trim($slug, '/ '))] ?? null;
    }

    /**
     * @return array{headline: string, detail: string}
     */
    private static function elementHarmony(string $elA, string $elB): array
    {
        if ($elA === $elB) {
            return [
                'headline' => 'instant intuitive understanding',
                'detail' => "Sharing the {$elA} element means natural rhythm around pace, humor, and weekend energy.",
            ];
        }

        $pair = [$elA, $elB];
        sort($pair);
        $key = implode('-', $pair);

        return match ($key) {
            'Air-Fire' => [
                'headline' => 'lively curiosity and spontaneous momentum',
                'detail' => 'Fire enthusiasm fuels Air ideas, turning simple coffee chats into memorable plans.',
            ],
            'Earth-Water' => [
                'headline' => 'calm steadiness and emotional warmth',
                'detail' => 'Water empathy softens Earth structure, building steady trust and quiet comfort.',
            ],
            'Earth-Fire' => [
                'headline' => 'ambitious drive balanced by practical grounding',
                'detail' => 'Fire inspires vision while Earth turns big ideas into reliable, real-world dates.',
            ],
            'Air-Water' => [
                'headline' => 'thoughtful conversation paired with emotional depth',
                'detail' => 'Combining reflection with intuition teaches both partners to listen and communicate clearly.',
            ],
            'Air-Earth' => [
                'headline' => 'fresh perspective meeting patient consistency',
                'detail' => 'Thoughtful planning helps Air creativity and Earth dependability build lasting friendship first.',
            ],
            default => [
                'headline' => 'passionate contrast and mutual discovery',
                'detail' => 'Dynamic emotional and expressive differences reward patience, warmth, and open dialogue.',
            ],
        };
    }

    /**
     * Vedic Hindi Rashi names mapped to Western Zodiac slugs.
     *
     * @return array<string, string>
     */
    public static function rashiNames(): array
    {
        return [
            'aries' => 'Mesh (मेष)',
            'taurus' => 'Vrishabh (वृषभ)',
            'gemini' => 'Mithun (मिथुन)',
            'cancer' => 'Kark (कर्क)',
            'leo' => 'Singh (सिंह)',
            'virgo' => 'Kanya (कन्या)',
            'libra' => 'Tula (तुला)',
            'scorpio' => 'Vrishchik (वृश्चिक)',
            'sagittarius' => 'Dhanu (धनु)',
            'capricorn' => 'Makar (मकर)',
            'aquarius' => 'Kumbh (कुंभ)',
            'pisces' => 'Meen (मीन)',
        ];
    }

    /**
     * Generate deterministic daily-updating Rashifal for all 12 signs.
     *
     * @return list<array<string, mixed>>
     */
    public static function dailyRashifal(?string $date = null, string $lang = 'en'): array
    {
        $dateKey = $date ?: now('Asia/Kolkata')->format('Y-m-d');
        $signs = self::signs();
        $rashiNames = self::rashiNames();
        $signList = array_values($signs);
        $pack = self::localizedForecastPack($lang);

        $loveForecasts = $pack['forecasts'];
        $moods = $pack['moods'];
        $colors = $pack['colors'];

        $out = [];
        foreach ($signList as $idx => $sign) {
            $seed = crc32($dateKey.':'.$sign['slug']);
            $loveIdx = $seed % count($loveForecasts);
            $moodIdx = ($seed >> 3) % count($moods);
            $colorIdx = ($seed >> 5) % count($colors);
            $luckyNumber = ($seed % 9) + 1;
            $loveScore = 79 + ($seed % 20); // 79% - 98%
            $matchIdx = ($idx + 2 + ($seed % 7)) % count($signList);
            if ($matchIdx === $idx) {
                $matchIdx = ($idx + 4) % count($signList);
            }
            $bestMatch = $signList[$matchIdx];

            $out[] = [
                'slug' => $sign['slug'],
                'name' => $sign['name'],
                'rashi' => $rashiNames[$sign['slug']] ?? $sign['name'],
                'element' => $sign['element'],
                'dates' => $sign['dates'],
                'love_forecast' => $loveForecasts[$loveIdx],
                'mood' => $moods[$moodIdx],
                'lucky_color' => $colors[$colorIdx],
                'lucky_number' => $luckyNumber,
                'love_score' => $loveScore,
                'best_match_name' => $bestMatch['name'],
                'best_match_slug' => $bestMatch['slug'],
                'pair_slug' => $sign['slug'].'-and-'.$bestMatch['slug'],
                'coffee_tip' => $pack['coffee_tips'][$idx % count($pack['coffee_tips'])],
            ];
        }

        return $out;
    }

    /**
     * Localized daily Rashifal forecasts, moods, colors, and UI strings for all 12 languages.
     *
     * @return array{forecasts: list<string>, moods: list<string>, colors: list<string>, coffee_tips: list<string>, ui: array<string, string>}
     */
    public static function localizedForecastPack(string $lang = 'en'): array
    {
        $packs = [
            'en' => [
                'forecasts' => [
                    'Warm, effortless conversation flows naturally today. A daytime coffee chat or short CupTV video hello can spark genuine trust.',
                    'Honesty and calm listening bring you closer to someone special today. Keep plans relaxed and unhurried.',
                    'Playful curiosity opens new doors in love today. Share a favorite book, travel story, or café recommendation.',
                    'Emotional clarity is strong today - a sincere message or thoughtful compliment will be deeply appreciated.',
                    'Creative energy surrounds your connections today. Suggest a sunlit terrace café or afternoon walk.',
                    'Patience and genuine warmth stand out today. Someone who values depth over small talk is drawn to your sincerity.',
                ],
                'moods' => ['Grounded & Optimistic', 'Expressive & Warm', 'Curious & Social', 'Calm & Attentive', 'Confident & Generous', 'Thoughtful & Intuitive'],
                'colors' => ['Burgundy Rose', 'Espresso Cream', 'Saffron Gold', 'Sage Green', 'Ivory Pearl', 'Terracotta', 'Royal Indigo', 'Warm Amber'],
                'coffee_tips' => [
                    'Double espresso at a sunlit terrace café',
                    'Caramel latte with warm bakery pastry',
                    'Cold brew flight at a quiet bookshop café',
                    'Hazelnut cappuccino at a cozy corner table',
                    'Signature mocha during a daytime brunch',
                    'Single-origin pour-over in a calm minimalist café',
                ],
                'ui' => [
                    'alert_title' => 'Daily Mobile Rashifal Alert',
                    'alert_sub' => 'Pick your Rashi to get today’s love forecast directly in your mobile browser notifications.',
                    'alert_btn' => 'Enable Daily Mobile Alert',
                    'coffee_label' => 'Coffee Idea',
                    'profile_btn' => 'Full Profile',
                    'check_compat_btn' => 'Check Love Compatibility',
                    'all_guides_btn' => 'All 156+ Zodiac Guides',
                    'cuptv_btn' => 'Try CupTV Free Video',
                    'calc_title' => 'Check Your Zodiac & Rashi Coffee Date Compatibility',
                    'calc_sub' => 'Select both signs to see your element harmony, love score, and jump directly to your detailed compatibility guide.',
                    'calc_btn' => 'Read Full Pair Guide →',
                    'meet_btn' => 'Meet Matches Free',
                ],
            ],
            'hi' => [
                'forecasts' => [
                    'आज बातचीत सहज और मधुर रहेगी। दिन में एक कॉफी डेट या CupTV वीडियो कॉल से सच्चा विश्वास बन सकता है।',
                    'ईमानदारी और शांत स्वभाव आज आपको किसी खास के करीब लाएगा। अपनी मुलाक़ात को आरामदायक और सरल रखें।',
                    'आज की सकारात्मक जिज्ञासा प्रेम जीवन में नए अवसर लाएगी। अपनी पसंदीदा किताब या कैफे के बारे में बात साझा करें।',
                    'आज भावनात्मक स्पष्टता मजबूत है - एक सच्चा संदेश या प्यारी तारीफ सामने वाले का दिल जीत लेगी।',
                    'आज आपके रिश्तों में रचनात्मक ऊर्जा रहेगी। धूप वाले गार्डन कैफे या शाम की सैर का प्लान बनाएं।',
                    'धैर्य और अपनापन आज आपकी सबसे बड़ी ताकत है। जो लोग गहरी बातचीत पसंद करते हैं वे आपकी ओर आकर्षित होंगे।',
                ],
                'moods' => ['संतुलित और सकारात्मक', 'आत्मीय और उत्साही', 'जिज्ञासु और मिलनसार', 'शांत और संवेदनशील', 'आत्मविश्वासी और उदार', 'विचारशील और सहज'],
                'colors' => ['बरगंडी रोज़', 'एस्प्रेसो क्रीम', 'केसरिया गोल्ड', 'सेज ग्रीन', 'आइवरी पर्ल', 'टेराकोटा', 'रॉयल इंडिगो', 'वॉर्म एम्बर'],
                'coffee_tips' => [
                    'खुली छत वाले कैफे में डबल एस्प्रेसो',
                    'ताज़ी पेस्ट्री के साथ कैरामेल लाटे',
                    'बुकस्टोर कैफे में कोल्ड ब्रू कॉफी',
                    'शांत कोने की टेबल पर हेज़लनट कैपुचीनो',
                    'दिन के ब्रंच पर सिग्नेचर मोका',
                    'मिनिमलिस्ट कैफे में सिंगल-ओरिजिन पोर-ओवर',
                ],
                'ui' => [
                    'alert_title' => 'दैनिक मोबाइल राशिफल अलर्ट',
                    'alert_sub' => 'अपनी राशि चुनें और मोबाइल ब्राउज़र नोटिफिकेशन में रोज़ाना प्रेम राशिफल पाएं।',
                    'alert_btn' => 'दैनिक मोबाइल अलर्ट चालू करें',
                    'coffee_label' => 'कॉफी आइडिया',
                    'profile_btn' => 'पूरी प्रोफाइल',
                    'check_compat_btn' => 'लव कम्पैटिबिलिटी देखें',
                    'all_guides_btn' => 'सभी 156+ राशि गाइड',
                    'cuptv_btn' => 'CupTV फ्री वीडियो',
                    'calc_title' => 'अपनी राशि और कॉफी डेट कम्पैटिबिलिटी जांचें',
                    'calc_sub' => 'दोनों राशियां चुनें और देखें आपका लव स्कोर व एलिमेंट तालमेल।',
                    'calc_btn' => 'पूरी जोड़ी गाइड पढ़ें →',
                    'meet_btn' => 'फ्री मैच देखें',
                ],
            ],
            'pa' => [
                'forecasts' => [
                    'ਅੱਜ ਗੱਲਬਾਤ ਬੜੀ ਸਹਿਜ ਅਤੇ ਮਿੱਠੀ ਰਹੇਗੀ। ਦਿਨ ਵੇਲੇ ਕੌਫੀ ਡੇਟ ਜਾਂ CupTV ਵੀਡੀਓ ਕਾਲ ਨਾਲ ਭਰੋਸਾ ਵਧੇਗਾ।',
                    'ਈਮਾਨਦਾਰੀ ਅਤੇ ਸ਼ਾਂਤ ਸੁਭਾਅ ਅੱਜ ਤੁਹਾਨੂੰ ਕਿਸੇ ਖਾਸ ਦੇ ਨੇੜੇ ਲਿਆਵੇਗਾ।',
                    'ਅੱਜ ਦੀ ਸਕਾਰਾਤਮਕ ਸੋਚ ਪਿਆਰ ਵਿੱਚ ਨਵੇਂ ਮੌਕੇ ਲਿਆਵੇਗੀ। ਆਪਣੇ ਪਸੰਦੀਦਾ ਕੈਫੇ ਬਾਰੇ ਗੱਲ ਕਰੋ।',
                    'ਅੱਜ ਦਿਲ ਦੀ ਗੱਲ ਸਾਫ਼ ਕਹਿਣ ਦਾ ਵਧੀਆ ਦਿਨ ਹੈ - ਇੱਕ ਸੱਚਾ ਸੁਨੇਹਾ ਦਿਲ ਜਿੱਤ ਲਵੇਗਾ।',
                    'ਅੱਜ ਰਿਸ਼ਤਿਆਂ ਵਿੱਚ ਖੁਸ਼ੀ ਅਤੇ ਨਵੀਂ ਊਰਜਾ ਰਹੇਗੀ। ਖੁੱਲ੍ਹੇ ਕੈਫੇ ਵਿੱਚ ਮਿਲਣ ਦਾ ਪਲਾਨ ਬਣਾਓ।',
                    'ਸਬਰ ਅਤੇ ਨਿਮਰਤਾ ਅੱਜ ਤੁਹਾਡੀ ਸਭ ਤੋਂ ਵੱਡੀ ਤਾਕਤ ਹੈ।',
                ],
                'moods' => ['ਸੰਤੁਲਿਤ ਅਤੇ ਖੁਸ਼', 'ਮਿਲਣਸਾਰ', 'ਉਤਸ਼ਾਹੀ', 'ਸ਼ਾਂਤ', 'ਆਤਮਵਿਸ਼ਵਾਸੀ', 'ਸਮਝਦਾਰ'],
                'colors' => ['ਮੈਰੂਨ ਰੋਜ਼', 'ਕੌਫੀ ਕ੍ਰੀਮ', 'ਕੇਸਰੀ ਗੋਲਡ', 'ਹਰਾ', 'ਮੋਤੀ ਚਿੱਟਾ', 'ਟੈਰਾਕੋਟਾ', 'ਨੀਲਾ', 'ਅੰਬਰ'],
                'coffee_tips' => [
                    'ਖੁੱਲ੍ਹੇ ਕੈਫੇ ਵਿੱਚ ਡਬਲ ਐਸਪ੍ਰੈਸੋ',
                    'ਪੇਸਟਰੀ ਨਾਲ ਕੈਰਾਮਲ ਲਾਟੇ',
                    'ਕਿਤਾਬਾਂ ਵਾਲੇ ਕੈਫੇ ਵਿੱਚ ਕੋਲਡ ਬਰੂ',
                    'ਸ਼ਾਂਤ ਟੇਬਲ ਤੇ ਕੈਪੁਚੀਨੋ',
                    'ਬ੍ਰੰਚ ਸਮੇਂ ਸਿਗਨੇਚਰ ਮੋਕਾ',
                    'ਸਿੰਗਲ-ਓਰਿਜਨ ਪੋਰ-ਓਵਰ ਕੌਫੀ',
                ],
                'ui' => [
                    'alert_title' => 'ਰੋਜ਼ਾਨਾ ਮੋਬਾਈਲ ਰਾਸ਼ੀਫਲ ਅਲਰਟ',
                    'alert_sub' => 'ਆਪਣੀ ਰਾਸ਼ੀ ਚੁਣੋ ਅਤੇ ਮੋਬਾਈਲ ਨੋਟੀਫਿਕੇਸ਼ਨ ਰਾਹੀਂ ਰੋਜ਼ਾਨਾ ਰਾਸ਼ੀਫਲ ਪ੍ਰਾਪਤ ਕਰੋ।',
                    'alert_btn' => 'ਮੋਬਾਈਲ ਅਲਰਟ ਚਾਲੂ ਕਰੋ',
                    'coffee_label' => 'ਕੌਫੀ ਆਈਡੀਆ',
                    'profile_btn' => 'ਪੂਰੀ ਪ੍ਰੋਫਾਈਲ',
                    'check_compat_btn' => 'ਲਵ ਮੈਚ ਦੇਖੋ',
                    'all_guides_btn' => '156+ ਰਾਸ਼ੀ ਗਾਈਡ',
                    'cuptv_btn' => 'CupTV ਫ੍ਰੀ ਵੀਡੀਓ',
                    'calc_title' => 'ਆਪਣੀ ਰਾਸ਼ੀ ਅਤੇ ਕੌਫੀ ਡੇਟ ਮੈਚ ਚੈੱਕ ਕਰੋ',
                    'calc_sub' => 'ਦੋਵੇਂ ਰਾਸ਼ੀਆਂ ਚੁਣੋ ਅਤੇ ਪਿਆਰ ਦਾ ਸਕੋਰ ਦੇਖੋ।',
                    'calc_btn' => 'ਪੂਰੀ ਗਾਈਡ ਪੜ੍ਹੋ →',
                    'meet_btn' => 'ਫ੍ਰੀ ਮੈਚ ਦੇਖੋ',
                ],
            ],
            'mr' => [
                'forecasts' => [
                    'आज संवाद सहज आणि मधुर राहील. दिवसाची कॉफी डेट किंवा CupTV व्हिडिओ कॉल विश्वास वाढवेल.',
                    'प्रामाणिकपणा आणि शांत ऐकण्याची वृत्ती आज तुम्हाला खास व्यक्तीच्या जवळ आणेल.',
                    'आजची सकारात्मक उत्सुकता प्रेमात नवीन संधी देईल. आवडते पुस्तक किंवा कॅफे शेअर करा.',
                    'आज भावना स्पष्ट मांडण्याचा उत्तम दिवस आहे - मनापासून केलेली स्तुती आनंद देईल.',
                    'आज नात्यांमध्ये सर्जनशील ऊर्जा राहील. सूर्यप्रकाशातील कॅफेमध्ये भेट ठरवा.',
                    'संयम आणि आपुलकी ही आज तुमची सर्वात मोठी ताकद ठरेल.',
                ],
                'moods' => ['संतुलित आणि आनंदी', 'मनमोकळे', 'उत्सुक', 'शांत', 'आत्मविश्वासू', 'विचारशील'],
                'colors' => ['मरून रोझ', 'एस्प्रेसो क्रीम', 'सोनेरी', 'हिरवा', 'मोती पांढरा', 'टेराकोटा', 'निळा', 'अंबर'],
                'coffee_tips' => [
                    'ओपन टेरेस कॅफेमध्ये डबल एस्प्रेसो',
                    'पेस्ट्रीसोबत कॅरामेल लाटे',
                    'बुकस्टोअर कॅफेमध्ये कोल्ड ब्रू',
                    'शांत कोपऱ्यात हेझलनट कॅपुचीनो',
                    'ब्रंचसोबत सिग्नेचर मोका',
                    'सिंगल-ओरिजिन पोर-ओव्हर कॉफी',
                ],
                'ui' => [
                    'alert_title' => 'दैनिक मोबाईल राशीभविष्य अलर्ट',
                    'alert_sub' => 'तुमची रास निवडा आणि मोबाईल ब्राउझरमध्ये दररोज प्रेम राशीभविष्य मिळवा.',
                    'alert_btn' => 'मोबाईल अलर्ट सुरू करा',
                    'coffee_label' => 'कॉफी आयडिया',
                    'profile_btn' => 'संपूर्ण माहिती',
                    'check_compat_btn' => 'लव्ह मॅच तपासा',
                    'all_guides_btn' => 'सर्व 156+ राशी गाइड',
                    'cuptv_btn' => 'CupTV फ्री व्हिडिओ',
                    'calc_title' => 'तुमची रास आणि कॉफी डेट सुसंगतता तपासा',
                    'calc_sub' => 'दोन्ही राशी निवडा आणि प्रेम गुण पहा.',
                    'calc_btn' => 'संपूर्ण जोडी गाइड वाचा →',
                    'meet_btn' => 'फ्री मॅचेस पहा',
                ],
            ],
            'gu' => [
                'forecasts' => [
                    'આજે વાતચીત સરળ અને મધુર રહેશે. દિવસની કોફી ડેટ અથવા CupTV વિડિયો કોલથી વિશ્વાસ વધશે.',
                    'પ્રામાણિકતા અને શાંત સ્વભાવ આજે તમને કોઈ ખાસ વ્યક્તિની નજીક લાવશે.',
                    'આજની સકારાત્મક ઉત્સુકતા પ્રેમમાં નવી તકો લાવશે. તમારા મનપસંદ કેફે વિશે વાત કરો.',
                    'આજે દિલની વાત સ્પષ્ટ કહેવા માટે ઉત્તમ દિવસ છે.',
                    'આજે સંબંધોમાં નવી ઉર્જા રહેશે. સુંદર કેફેમાં મળવાનું આયોજન કરો.',
                    'ધીરજ અને ઉષ્મા આજે તમારી સૌથી મોટી તાકાત બનશે.',
                ],
                'moods' => ['સંતુલિત અને આનંદી', 'ઉત્સાહી', 'જિજ્ઞાસુ', 'શાંત', 'આત્મવિશ્વાસુ', 'વિચારશીલ'],
                'colors' => ['મરૂન રોઝ', 'કોફી ક્રીમ', 'ગોલ્ડ', 'ગ્રીન', 'પર્લ', 'ટેરાકોટા', 'ઇન્ડિગો', 'એમ્બર'],
                'coffee_tips' => [
                    'ટેરેસ કેફેમાં ડબલ એસ્પ્રેસો',
                    'પેસ્ટ્રી સાથે કેરામેલ લાટે',
                    'બુક કેફેમાં કોલ્ડ બ્રુ',
                    'શાંત ટેબલ પર કેપુચીનો',
                    'બ્રંચ સાથે સિગ્નેચર મોકા',
                    'પોર-ઓવર કોફી',
                ],
                'ui' => [
                    'alert_title' => 'દૈનિક મોબાઇલ રાશિફળ એલર્ટ',
                    'alert_sub' => 'તમારી રાશિ પસંદ કરો અને મોબાઇલ નોટિફિકેશનમાં રોજ રાશિફળ મેળવો.',
                    'alert_btn' => 'મોબાઇલ એલર્ટ ચાલુ કરો',
                    'coffee_label' => 'કોફી આઇડિયા',
                    'profile_btn' => 'સંપૂર્ણ પ્રોફાઇલ',
                    'check_compat_btn' => 'લવ મેચ તપાસો',
                    'all_guides_btn' => '156+ રાશિ ગાઇડ',
                    'cuptv_btn' => 'CupTV ફ્રી વિડિયો',
                    'calc_title' => 'તમારી રાશિ અને કોફી ડેટ મેચ તપાસો',
                    'calc_sub' => 'બંને રાશિ પસંદ કરો અને લવ સ્કોર જુઓ.',
                    'calc_btn' => 'સંપૂર્ણ ગાઇડ વાંચો →',
                    'meet_btn' => 'ફ્રી મેચ જુઓ',
                ],
            ],
            'ta' => [
                'forecasts' => [
                    'இன்று உரையாடல் இயல்பாகவும் இனிமையாகவும் இருக்கும். பகல் நேர காபி சந்திப்பு அல்லது CupTV வீடியோ அழைப்பு நம்பிக்கையை வளர்க்கும்.',
                    'நேர்மையும் அமைதியான அணுகுமுறையும் இன்று உங்களை நெருக்கமாக்கும்.',
                    'இன்றைய ஆர்வமும் மகிழ்ச்சியும் காதலில் புதிய வாய்ப்புகளைத் தரும்.',
                    'மனதில் உள்ளதைத் தெளிவாகப் பகிர இன்று சிறந்த நாள்.',
                    'உறவுகளில் புதிய உற்சாகம் பிறக்கும். அழகான காபி ஷாப்பில் சந்திக்க திட்டமிடுங்கள்.',
                    'பொறுமையும் அன்பும் இன்று உங்கள் பலமாக இருக்கும்.',
                ],
                'moods' => ['அமைதி & நம்பிக்கை', 'உற்சாகம்', 'ஆர்வம்', 'கனிவு', 'தன்னம்பிக்கை', 'சிந்தனை'],
                'colors' => ['மரூன் ரோஸ்', 'காபி கிரீம்', 'தங்கம்', 'பச்சை', 'முத்து வெள்ளை', 'டெரகோட்டா', 'நீலம்', 'ஆம்பர்'],
                'coffee_tips' => [
                    'திறந்தவெளி கஃபேயில் எஸ்பிரெசோ',
                    'கேரமல் லாட்டே & பேஸ்ட்ரி',
                    'புத்தக கஃபேயில் கோல்ட் ப்ரூ',
                    'அமைதியான கஃபேயில் கப்புச்சினோ',
                    'சிக்னேச்சர் மோக்கா',
                    'பில்டர் காபி / போர்-ஓவர்',
                ],
                'ui' => [
                    'alert_title' => 'தினசரி மொபைல் ராசிபலன் அலர்ட்',
                    'alert_sub' => 'உங்கள் ராசியைத் தேர்ந்தெடுத்து மொபைலில் தினசரி ராசிபலனைப் பெறுங்கள்.',
                    'alert_btn' => 'மொபைல் அலர்ட் இயக்கு',
                    'coffee_label' => 'காபி ஐடியா',
                    'profile_btn' => 'முழு விவரம்',
                    'check_compat_btn' => 'காதல் பொருத்தம் பார்',
                    'all_guides_btn' => '156+ ராசி வழிகாட்டி',
                    'cuptv_btn' => 'CupTV இலவச வீடியோ',
                    'calc_title' => 'உங்கள் ராசி மற்றும் காபி டேட் பொருத்தம் பார்க்கவும்',
                    'calc_sub' => 'இரு ராசிகளையும் தேர்ந்தெடுத்து பொருத்தத்தைக் காண்க.',
                    'calc_btn' => 'முழு வழிகாட்டி படிக்கவும் →',
                    'meet_btn' => 'இலவசமாக இணையுங்கள்',
                ],
            ],
            'te' => [
                'forecasts' => [
                    'ఈరోజు సంభాషణ సహజంగా, మధురంగా సాగుతుంది. పగటిపూట కాఫీ డేట్ లేదా CupTV వీడియో కాల్ నమ్మకాన్ని పెంచుతుంది.',
                    'నిజాయితీ మరియు ప్రశాంతత ఈరోజు మిమ్మల్ని ప్రత్యేక వ్యక్తికి దగ్గర చేస్తాయి.',
                    'ఈరోజు ఉత్సాహం ప్రేమ జీవితంలో కొత్త అవకాశాలను తెస్తుంది.',
                    'భావాలను స్పష్టంగా పంచుకోవడానికి ఇది మంచి రోజు.',
                    'సంబంధాలలో కొత్త శక్తి ఉంటుంది. మంచి కేఫ్‌లో కలవడానికి ప్లాన్ చేయండి.',
                    'ఓర్పు మరియు ఆప్యాయత ఈరోజు మీ బలాలుగా ఉంటాయి.',
                ],
                'moods' => ['ప్రశాంతం & సానుకూలం', 'ఉత్సాహం', 'ఆసక్తి', 'దయ', 'ఆత్మవిశ్వాసం', 'ఆలోచనాత్మకం'],
                'colors' => ['మెరూన్ రోజ్', 'కాఫీ క్రీమ్', 'గోల్డ్', 'ఆకుపచ్చ', 'పెర్ల్', 'టెర్రకోట', 'ఇండిగో', 'అంబర్'],
                'coffee_tips' => [
                    'టెర్రస్ కేఫ్‌లో డబుల్ ఎస్ప్రెస్సో',
                    'పేస్ట్రీతో కారామెల్ లాట్టే',
                    'బుక్ కేఫ్‌లో కోల్డ్ బ్రూ',
                    'ప్రశాంతమైన టేబుల్ వద్ద కప్పుచినో',
                    'సిగ్నేచర్ మోకా',
                    'సింగిల్-ఆరిజిన్ పోర్-ఓవర్',
                ],
                'ui' => [
                    'alert_title' => 'రోజువారీ మొబైల్ రాశి ఫలాల అలర్ట్',
                    'alert_sub' => 'మీ రాశిని ఎంచుకుని మొబైల్ నోటిఫికేషన్‌లలో రోజువారీ ఫలితాలు పొందండి.',
                    'alert_btn' => 'మొబైల్ అలర్ట్ ఆన్ చేయండి',
                    'coffee_label' => 'కాఫీ ఐడియా',
                    'profile_btn' => 'పూర్తి ప్రొఫైల్',
                    'check_compat_btn' => 'లవ్ మ్యాచ్ చూడండి',
                    'all_guides_btn' => '156+ రాశి గైడ్‌లు',
                    'cuptv_btn' => 'CupTV ఉచిత వీడియో',
                    'calc_title' => 'మీ రాశి & కాఫీ డేట్ అనుకూలతను చూడండి',
                    'calc_sub' => 'రెండు రాశులను ఎంచుకుని ప్రేమ స్కోర్ చూడండి.',
                    'calc_btn' => 'పూర్తి గైడ్ చదవండి →',
                    'meet_btn' => 'ఉచితంగా కలవండి',
                ],
            ],
            'bn' => [
                'forecasts' => [
                    'আজ কথাবার্তা সহজ ও মধুর হবে। দিনের কফি ডেট বা CupTV ভিডিও কল আস্থা বাড়াবে।',
                    'সততা ও শান্ত মনোভাব আজ আপনাকে প্রিয়জনের আরও কাছে আনবে।',
                    'আজকের কৌতূহল ভালোবাসায় নতুন সুযোগ এনে দেবে।',
                    'মনের কথা স্পষ্টভাবে বলার জন্য আজকের দিনটি দারুণ।',
                    'সম্পর্কে সৃজনশীল ও আনন্দময় শক্তি থাকবে। সুন্দর ক্যাফেতে দেখা করুন।',
                    'ধৈর্য ও আন্তরিকতাই আজ আপনার সবচেয়ে বড় শক্তি।',
                ],
                'moods' => ['শান্ত ও ইতিবাচক', 'আন্তরিক', 'উৎসাহী', 'মনোযোগী', 'আত্মবিশ্বাসী', 'চিন্তাশীল'],
                'colors' => ['মেরুন রোজ', 'এসপ্রেসো ক্রিম', 'সোনালী', 'সবুজ', 'মুক্তা সাদা', 'টেরাকোটা', 'নীল', 'অ্যাম্বার'],
                'coffee_tips' => [
                    'ছাদের ক্যাফেতে ডাবল এসপ্রেসো',
                    'পেস্ট্রির সাথে ক্যারামেল লাতে',
                    'বইয়ের ক্যাফেতে কোল্ড ব্রু',
                    'নিরিবিলি টেবিলে ক্যাপুচিনো',
                    'ব্রাঞ্চের সাথে সিগনেচার মোকা',
                    'সিঙ্গেল-অরিজিন পোর-ওভার',
                ],
                'ui' => [
                    'alert_title' => 'দৈনিক মোবাইল রাশিফল অ্যালার্ট',
                    'alert_sub' => 'আপনার রাশি বেছে নিন এবং মোবাইলে প্রতিদিন প্রেমের রাশিফল পান।',
                    'alert_btn' => 'মোবাইল অ্যালার্ট চালু করুন',
                    'coffee_label' => 'কফি আইডিয়া',
                    'profile_btn' => 'সম্পূর্ণ প্রোফাইল',
                    'check_compat_btn' => 'লাভ ম্যাচ দেখুন',
                    'all_guides_btn' => '১৫৬+ রাশি গাইড',
                    'cuptv_btn' => 'CupTV ফ্রি ভিডিও',
                    'calc_title' => 'আপনার রাশি ও কফি ডেট ম্যাচ যাচাই করুন',
                    'calc_sub' => 'দুটি রাশি নির্বাচন করে ভালোবাসার স্কোর দেখুন।',
                    'calc_btn' => 'সম্পূর্ণ গাইড পড়ুন →',
                    'meet_btn' => 'ফ্রি ম্যাচ দেখুন',
                ],
            ],
            'kn' => [
                'forecasts' => [
                    'ಇಂದು ಮಾತುಕತೆ ಸಹಜವಾಗಿ ಮತ್ತು ಮಧುರವಾಗಿ ಸಾಗುತ್ತದೆ. ಹಗಲಿನ ಕಾಫಿ ಡೇಟ್ ಅಥವಾ CupTV ವೀಡಿಯೊ ಕರೆ ನಂಬಿಕೆ ಹೆಚ್ಚಿಸುತ್ತದೆ.',
                    'ಪ್ರಾಮಾಣಿಕತೆ ಮತ್ತು ಶಾಂತ ಸ್ವಭಾವ ಇಂದು ನಿಮ್ಮನ್ನು ವಿಶೇಷ ವ್ಯಕ್ತಿಗೆ ಹತ್ತಿರ ತರುತ್ತದೆ.',
                    'ಇಂದಿನ ಸಕಾರಾತ್ಮಕ ಕುತೂಹಲ ಪ್ರೀತಿಯಲ್ಲಿ ಹೊಸ ಅವಕಾಶಗಳನ್ನು ತರುತ್ತದೆ.',
                    'ಮನಸ್ಸಿನ ಭಾವನೆಗಳನ್ನು ಸ್ಪಷ್ಟವಾಗಿ ಹಂಚಿಕೊಳ್ಳಲು ಇದು ಉತ್ತಮ ದಿನ.',
                    'ಸಂಬಂಧಗಳಲ್ಲಿ ಹೊಸ ಉತ್ಸಾಹ ಇರುತ್ತದೆ. ಸುಂದರ ಕೆಫೆಯಲ್ಲಿ ಭೇಟಿಯಾಗಿ.',
                    'ತಾಳ್ಮೆ ಮತ್ತು ಆತ್ಮೀಯತೆ ಇಂದು ನಿಮ್ಮ ಶಕ್ತಿಯಾಗಿರುತ್ತದೆ.',
                ],
                'moods' => ['ಸಮತೋಲನ & ಆಶಾವಾದ', 'ಉತ್ಸಾಹಿ', 'ಕುತೂಹಲಿ', 'ಶಾಂತ', 'ಆತ್ಮವಿಶ್ವಾಸ', 'ಚಿಂತನಶೀಲ'],
                'colors' => ['ಮರೂನ್ ರೋಸ್', 'ಕಾಫಿ ಕ್ರೀಮ್', 'ಚಿನ್ನ', 'ಹಸಿರು', 'ಮುತ್ತು', 'ಟೆರಾಕೋಟಾ', 'ನೀಲಿ', 'ಅಂಬರ್'],
                'coffee_tips' => [
                    'ಟೆರೇಸ್ ಕೆಫೆಯಲ್ಲಿ ಡಬಲ್ ಎಸ್ಪ್ರೆಸೊ',
                    'ಪೇಸ್ಟ್ರಿ ಜೊತೆ ಕ್ಯಾರಮೆಲ್ ಲಾಟೆ',
                    'ಬುಕ್ ಕೆಫೆಯಲ್ಲಿ ಕೋಲ್ಡ್ ಬ್ರೂ',
                    'ಶಾಂತ ಟೇಬಲ್‌ನಲ್ಲಿ ಕ್ಯಾಪುಚಿನೋ',
                    'ಸಿಗ್ನೇಚರ್ ಮೋಕಾ',
                    'ಫಿಲ್ಟರ್ ಕಾಫಿ / ಪೋರ್-ಓವರ್',
                ],
                'ui' => [
                    'alert_title' => 'ದೈನಂದಿನ ಮೊಬೈಲ್ ರಾಶಿ ಭವಿಷ್ಯ ಅಲರ್ಟ್',
                    'alert_sub' => 'ನಿಮ್ಮ ರಾಶಿಯನ್ನು ಆಯ್ಕೆ ಮಾಡಿ ಮತ್ತು ಮೊಬೈಲ್‌ನಲ್ಲಿ ಪ್ರತಿದಿನ ರಾಶಿ ಭವಿಷ್ಯ ಪಡೆಯಿರಿ.',
                    'alert_btn' => 'ಮೊಬೈಲ್ ಅಲರ್ಟ್ ಆನ್ ಮಾಡಿ',
                    'coffee_label' => 'ಕಾಫಿ ಐಡಿಯಾ',
                    'profile_btn' => 'ಪೂರ್ಣ ವಿವರ',
                    'check_compat_btn' => 'ಲವ್ ಮ್ಯಾಚ್ ನೋಡಿ',
                    'all_guides_btn' => '156+ ರಾಶಿ ಗೈಡ್‌ಗಳು',
                    'cuptv_btn' => 'CupTV ಉಚಿತ ವೀಡಿಯೊ',
                    'calc_title' => 'ನಿಮ್ಮ ರಾಶಿ ಮತ್ತು ಕಾಫಿ ಡೇಟ್ ಹೊಂದಾಣಿಕೆ ಪರೀಕ್ಷಿಸಿ',
                    'calc_sub' => 'ಎರಡೂ ರಾಶಿಗಳನ್ನು ಆಯ್ಕೆ ಮಾಡಿ ಪ್ರೀತಿಯ ಸ್ಕೋರ್ ನೋಡಿ.',
                    'calc_btn' => 'ಪೂರ್ಣ ಗೈಡ್ ಓದಿ →',
                    'meet_btn' => 'ಉಚಿತವಾಗಿ ಭೇಟಿಯಾಗಿ',
                ],
            ],
            'ml' => [
                'forecasts' => [
                    'ഇന്ന് സംസാരം ലളിതവും മധുരവുമായിരിക്കും. പകൽ സമയത്തെ കോഫി ഡേറ്റ് അല്ലെങ്കിൽ CupTV വീഡിയോ കോൾ വിശ്വാസം വളർത്തും.',
                    'സത്യസന്ധതയും ശാന്തതയും ഇന്ന് നിങ്ങളെ പ്രിയപ്പെട്ടവരോട് അടുപ്പിക്കും.',
                    'ഇന്നത്തെ പോസിറ്റീവ് മനോഭാവം പ്രണയത്തിൽ പുതിയ വഴികൾ തുറക്കും.',
                    'മനസ്സിലുള്ളത് വ്യക്തമായി പറയാൻ ഇന്ന് നല്ല ദിവസമാണ്.',
                    'ബന്ധങ്ങളിൽ പുതിയ ഊർജ്ജം ഉണ്ടാകും. നല്ലൊരു കഫേയിൽ കാണാൻ പ്ലാൻ ചെയ്യുക.',
                    'ക്ഷമയും സ്നേഹവും ഇന്ന് നിങ്ങളുടെ കരുത്തായിരിക്കും.',
                ],
                'moods' => ['ശാന്തം & ശുഭാപ്തി', 'ഊർജ്ജസ്വലം', 'കൗതുകം', 'ശ്രദ്ധാലു', 'ആത്മവിശ്വാസം', 'ചിന്താശീലം'],
                'colors' => ['മറൂൺ റോസ്', 'കോഫി ക്രീം', 'ഗോൾഡ്', 'പച്ച', 'പേൾ', 'ടെറാക്കോട്ട', 'നീല', 'ആംബർ'],
                'coffee_tips' => [
                    'ഓപ്പൺ കഫേയിൽ ഡബിൾ എസ്പ്രസ്സോ',
                    'പേസ്ട്രിയോടൊപ്പം കാരമൽ ലാറ്റെ',
                    'ബുക്ക് കഫേയിൽ കോൾഡ് ബ്രൂ',
                    'ശാന്തമായ ടേബിളിൽ കപ്പുച്ചിനോ',
                    'സിഗ്നേച്ചർ മോക്ക',
                    'പോർ-ഓവർ കോഫി',
                ],
                'ui' => [
                    'alert_title' => 'പ്രതിദിന മൊബൈൽ രാശിഫലം അലർട്ട്',
                    'alert_sub' => 'നിങ്ങളുടെ രാശി തിരഞ്ഞെടുത്ത് മൊബൈലിൽ ദിവസേന രാശിഫലം നേടുക.',
                    'alert_btn' => 'മൊബൈൽ അലർട്ട് ഓൺ ചെയ്യുക',
                    'coffee_label' => 'കോഫി ഐഡിയ',
                    'profile_btn' => 'പൂർണ്ണ വിവരം',
                    'check_compat_btn' => 'ലവ് മാച്ച് നോക്കുക',
                    'all_guides_btn' => '156+ രാശി ഗൈഡുകൾ',
                    'cuptv_btn' => 'CupTV സൗജന്യ വീഡിയോ',
                    'calc_title' => 'നിങ്ങളുടെ രാശിയും കോഫി ഡേറ്റ് പൊരുത്തവും പരിശോധിക്കുക',
                    'calc_sub' => 'രണ്ട് രാശികളും തിരഞ്ഞെടുത്ത് പ്രണയ സ്കോർ കാണുക.',
                    'calc_btn' => 'പൂർണ്ണ ഗൈഡ് വായിക്കുക →',
                    'meet_btn' => 'സൗജന്യമായി കാണുക',
                ],
            ],
            'es' => [
                'forecasts' => [
                    'Hoy la conversación fluye de forma cálida y natural. Un café de día o una videollamada en CupTV creará confianza real.',
                    'La sinceridad y saber escuchar te acercarán hoy a alguien especial. Mantén los planes relajados.',
                    'La curiosidad positiva abre nuevas puertas en el amor hoy. Comparte tu libro o cafetería favorita.',
                    'La claridad emocional es fuerte hoy; un mensaje sincero será muy bien recibido.',
                    'Una energía creativa rodea tus conexiones hoy. Propón una terraza soleada para tomar café.',
                    'La paciencia y la calidez genuina destacan hoy en tus conversaciones.',
                ],
                'moods' => ['Equilibrado y Optimista', 'Expresivo y Cálido', 'Curioso y Social', 'Tranquilo y Atento', 'Seguro y Generoso', 'Reflexivo e Intuitivo'],
                'colors' => ['Rosa Borgoña', 'Crema Espresso', 'Oro Azafrán', 'Verde Salvia', 'Perla Marfil', 'Terracota', 'Índigo Real', 'Ámbar Cálido'],
                'coffee_tips' => [
                    'Espresso doble en terraza soleada',
                    'Latte de caramelo con pastelería tibia',
                    'Cold brew en café-librería tranquilo',
                    'Capuchino de avellana en mesa acogedora',
                    'Moca especial en brunch de día',
                    'Café de filtro artesanal en local minimalista',
                ],
                'ui' => [
                    'alert_title' => 'Alerta Diaria de Horóscopo Móvil',
                    'alert_sub' => 'Elige tu signo para recibir tu pronóstico de amor en las notificaciones de tu móvil.',
                    'alert_btn' => 'Activar Alerta Móvil',
                    'coffee_label' => 'Idea de Café',
                    'profile_btn' => 'Perfil Completo',
                    'check_compat_btn' => 'Ver Compatibilidad',
                    'all_guides_btn' => '156+ Guías del Zodiaco',
                    'cuptv_btn' => 'Video Gratis CupTV',
                    'calc_title' => 'Calcula tu Compatibilidad de Amor y Café',
                    'calc_sub' => 'Elige ambos signos para ver su armonía y puntuación de amor.',
                    'calc_btn' => 'Leer Guía Completa →',
                    'meet_btn' => 'Conocer Gratis',
                ],
            ],
            'fr' => [
                'forecasts' => [
                    'Aujourd’hui, la conversation est fluide et chaleureuse. Un café en journée ou un appel vidéo CupTV renforcera la confiance.',
                    'La sincérité et l’écoute attentive vous rapprochent d’une personne spéciale aujourd’hui.',
                    'Votre curiosité positive ouvre de belles opportunités en amour. Partagez votre café préféré.',
                    'La clarté émotionnelle est au rendez-vous ; un message sincère sera très apprécié.',
                    'Une belle énergie créative entoure vos échanges. Proposez une terrasse ensoleillée.',
                    'La patience et la bienveillance sont vos plus grands atouts aujourd’hui.',
                ],
                'moods' => ['Posé & Optimiste', 'Chaleureux', 'Curieux & Sociable', 'Calme & Attentif', 'Confiant & Généreux', 'Intuitif'],
                'colors' => ['Bordeaux Rose', 'Crème Espresso', 'Or Safran', 'Vert Sauge', 'Ivoire', 'Terre Cuite', 'Indigo Royal', 'Ambre Doux'],
                'coffee_tips' => [
                    'Double expresso en terrasse ensoleillée',
                    'Latte caramel et viennoiserie chaude',
                    'Cold brew dans un café-librairie',
                    'Cappuccino noisette au calme',
                    'Moka signature pour le brunch',
                    'Café filtre de spécialité',
                ],
                'ui' => [
                    'alert_title' => 'Alerte Horoscope Mobile Quotidienne',
                    'alert_sub' => 'Choisissez votre signe pour recevoir votre horoscope amour sur votre mobile.',
                    'alert_btn' => 'Activer l’Alerte Mobile',
                    'coffee_label' => 'Idée Café',
                    'profile_btn' => 'Profil Complet',
                    'check_compat_btn' => 'Tester la Compatibilité',
                    'all_guides_btn' => '156+ Guides Astro',
                    'cuptv_btn' => 'Vidéo Gratuite CupTV',
                    'calc_title' => 'Calculez Votre Compatibilité Amour & Café',
                    'calc_sub' => 'Sélectionnez les deux signes pour découvrir votre score.',
                    'calc_btn' => 'Lire le Guide Complet →',
                    'meet_btn' => 'Rencontrer Gratuitement',
                ],
            ],
        ];

        return $packs[$lang] ?? $packs['en'];
    }

    /**
     * Supported languages for SEO-indexed Daily Rashifal pages.
     *
     * @return array<string, array{code: string, name: string, native: string, headline: string, sub: string, love_label: string, mood_label: string, color_label: string, number_label: string, match_label: string}>
     */
    public static function supportedLanguages(): array
    {
        return [
            'en' => [
                'code' => 'en',
                'name' => 'English',
                'native' => 'English',
                'headline' => 'Today’s Daily Rashifal & Love Compatibility',
                'sub' => 'Updated daily for all 12 Vedic Rashis & Zodiac signs with love score, lucky color, and best coffee-date match.',
                'love_label' => 'Love',
                'mood_label' => 'Mood',
                'color_label' => 'Color',
                'number_label' => 'Lucky #',
                'match_label' => 'Best Match',
            ],
            'hi' => [
                'code' => 'hi',
                'name' => 'Hindi',
                'native' => 'हिन्दी',
                'headline' => 'आज का राशिफल और लव कम्पैटिबिलिटी',
                'sub' => 'सभी 12 राशियों (मेष से मीन) के लिए प्रतिदिन अपडेट होने वाला प्रेम राशिफल, शुभ रंग, शुभ अंक और बेस्ट कॉफी डेट मैच।',
                'love_label' => 'लव स्कोर',
                'mood_label' => 'मूड',
                'color_label' => 'शुभ रंग',
                'number_label' => 'शुभ अंक',
                'match_label' => 'बेस्ट मैच',
            ],
            'pa' => [
                'code' => 'pa',
                'name' => 'Punjabi',
                'native' => 'ਪੰਜਾਬੀ',
                'headline' => 'ਅੱਜ ਦਾ ਰਾਸ਼ੀਫਲ ਅਤੇ ਲਵ ਮੈਚ',
                'sub' => 'ਸਾਰੀਆਂ 12 ਰਾਸ਼ੀਆਂ ਲਈ ਰੋਜ਼ਾਨਾ ਅੱਪਡੇਟ ਹੋਣ ਵਾਲਾ ਪਿਆਰ ਰਾਸ਼ੀਫਲ, ਸ਼ੁਭ ਰੰਗ, ਸ਼ੁਭ ਅੰਕ ਅਤੇ ਕੌਫੀ ਡੇਟ ਗਾਈਡ।',
                'love_label' => 'ਪਿਆਰ',
                'mood_label' => 'ਮੂਡ',
                'color_label' => 'ਸ਼ੁਭ ਰੰਗ',
                'number_label' => 'ਸ਼ੁਭ ਅੰਕ',
                'match_label' => 'ਬੈਸਟ ਮੈਚ',
            ],
            'mr' => [
                'code' => 'mr',
                'name' => 'Marathi',
                'native' => 'मराठी',
                'headline' => 'आजचे राशीभविष्य आणि लव्ह मॅच',
                'sub' => 'सर्व 12 राशींसाठी दररोज अपडेट होणारे प्रेम राशीभविष्य, शुभ रंग, शुभ अंक आणि कॉफी डेट मार्गदर्शन.',
                'love_label' => 'प्रेम',
                'mood_label' => 'मूड',
                'color_label' => 'शुभ रंग',
                'number_label' => 'शुभ अंक',
                'match_label' => 'बेस्ट मॅच',
            ],
            'gu' => [
                'code' => 'gu',
                'name' => 'Gujarati',
                'native' => 'ગુજરાતી',
                'headline' => 'આજનું રાશિફળ અને લવ મેચ',
                'sub' => 'તમામ 12 રાશિઓ માટે દરરોજ અપડેટ થતું પ્રેમ રાશિફળ, શુભ રંગ, શુભ અંક અને કોફી ડેટ ટિપ્સ.',
                'love_label' => 'પ્રેમ',
                'mood_label' => 'મૂડ',
                'color_label' => 'શુભ રંગ',
                'number_label' => 'શુભ અંક',
                'match_label' => 'બેસ્ટ મેચ',
            ],
            'ta' => [
                'code' => 'ta',
                'name' => 'Tamil',
                'native' => 'தமிழ்',
                'headline' => 'இன்றைய ராசிபலன் & காதல் பொருத்தம்',
                'sub' => '12 ராசிகளுக்கும் தினமும் புதுப்பிக்கப்படும் காதல் ராசிபலன், அதிர்ஷ்ட நிறம், எண் மற்றும் காபி டேட் வழிகாட்டி.',
                'love_label' => 'காதல்',
                'mood_label' => 'மனநிலை',
                'color_label' => 'நிறம்',
                'number_label' => 'அதிர்ஷ்ட எண்',
                'match_label' => 'சிறந்த ஜோடி',
            ],
            'te' => [
                'code' => 'te',
                'name' => 'Telugu',
                'native' => 'తెలుగు',
                'headline' => 'నేటి రాశి ఫలాలు & లవ్ మ్యాచ్',
                'sub' => 'అన్ని 12 రాశులకు ప్రతిరోజూ అప్‌డేట్ అయ్యే ప్రేమ రాశి ఫలాలు, శుభ రంగు, అదృష్ట సంఖ్య మరియు కాఫీ డేట్ చిట్కాలు.',
                'love_label' => 'లవ్',
                'mood_label' => 'మూడ్',
                'color_label' => 'రంగు',
                'number_label' => 'లక్కీ నంబర్',
                'match_label' => 'బెస్ట్ మ్యాచ్',
            ],
            'bn' => [
                'code' => 'bn',
                'name' => 'Bengali',
                'native' => 'বাংলা',
                'headline' => 'আজকের রাশিফল ও ভালোবাসার ম্যাচ',
                'sub' => '১২টি রাশির জন্য প্রতিদিন আপডেট হওয়া প্রেমের রাশিফল, শুভ রঙ, শুভ সংখ্যা এবং কফি ডেট গাইড।',
                'love_label' => 'ভালোবাসা',
                'mood_label' => 'মুড',
                'color_label' => 'শুভ রঙ',
                'number_label' => 'শুভ সংখ্যা',
                'match_label' => 'সেরা ম্যাচ',
            ],
            'kn' => [
                'code' => 'kn',
                'name' => 'Kannada',
                'native' => 'ಕನ್ನಡ',
                'headline' => 'ಇಂದಿನ ರಾಶಿ ಭವಿಷ್ಯ ಮತ್ತು ಲವ್ ಮ್ಯಾಚ್',
                'sub' => 'ಎಲ್ಲಾ 12 ರಾಶಿಗಳಿಗೆ ಪ್ರತಿದಿನ ನವೀಕರಿಸುವ ಪ್ರೀತಿಯ ರಾಶಿ ಭವಿಷ್ಯ, ಶುಭ ಬಣ್ಣ, ಅದೃಷ್ಟ ಸಂಖ್ಯೆ ಮತ್ತು ಕಾಫಿ ಡೇಟ್ ಸಲಹೆಗಳು.',
                'love_label' => 'ಪ್ರೀತಿ',
                'mood_label' => 'ಮನಸ್ಥಿತಿ',
                'color_label' => 'ಬಣ್ಣ',
                'number_label' => 'ಅದೃಷ್ಟ ಸಂಖ್ಯೆ',
                'match_label' => 'ಉತ್ತಮ ಜೋಡಿ',
            ],
            'ml' => [
                'code' => 'ml',
                'name' => 'Malayalam',
                'native' => 'മലയാളം',
                'headline' => 'ഇന്നത്തെ രാശിഫലവും പ്രണയ പൊരുത്തവും',
                'sub' => 'എല്ലാ 12 രാശികൾക്കും ദിവസവും പുതുക്കുന്ന പ്രണയ രാശിഫലം, ഭാഗ്യ നിറം, ഭാഗ്യ നമ്പർ, കോഫി ഡേറ്റ് ഗൈഡ്.',
                'love_label' => 'പ്രണയം',
                'mood_label' => 'മൂഡ്',
                'color_label' => 'നിറം',
                'number_label' => 'ഭാഗ്യ നമ്പർ',
                'match_label' => 'മികച്ച ജോഡി',
            ],
            'es' => [
                'code' => 'es',
                'name' => 'Spanish',
                'native' => 'Español',
                'headline' => 'Horóscopo Diario de Amor y Compatibilidad',
                'sub' => 'Actualizado todos los días para los 12 signos del zodiaco con puntuación de amor, color de la suerte y citas de café.',
                'love_label' => 'Amor',
                'mood_label' => 'Ánimo',
                'color_label' => 'Color',
                'number_label' => 'Número',
                'match_label' => 'Mejor Pareja',
            ],
            'fr' => [
                'code' => 'fr',
                'name' => 'French',
                'native' => 'Français',
                'headline' => 'Horoscope du Jour, Amour & Compatibilité',
                'sub' => 'Mis à jour chaque jour pour les 12 signes du zodiaque : score amoureux, couleur porte-bonheur et idées de rendez-vous café.',
                'love_label' => 'Amour',
                'mood_label' => 'Humeur',
                'color_label' => 'Couleur',
                'number_label' => 'Chiffre',
                'match_label' => 'Meilleur Match',
            ],
        ];
    }
}
