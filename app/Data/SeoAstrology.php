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
    public static function dailyRashifal(?string $date = null): array
    {
        $dateKey = $date ?: now()->format('Y-m-d');
        $signs = self::signs();
        $rashiNames = self::rashiNames();
        $signList = array_values($signs);

        $loveForecasts = [
            'Warm, effortless conversation flows naturally today. A daytime coffee chat or short CupTV video hello can spark genuine trust.',
            'Honesty and calm listening bring you closer to someone special today. Keep plans relaxed and unhurried.',
            'Playful curiosity opens new doors in love today. Share a favorite book, travel story, or café recommendation.',
            'Emotional clarity is strong today—a sincere message or thoughtful compliment will be deeply appreciated.',
            'Creative energy surrounds your connections today. Suggest a sunlit terrace café or afternoon walk.',
            'Patience and genuine warmth stand out today. Someone who values depth over small talk is drawn to your sincerity.',
        ];

        $moods = [
            'Grounded & Optimistic',
            'Expressive & Warm',
            'Curious & Social',
            'Calm & Attentive',
            'Confident & Generous',
            'Thoughtful & Intuitive',
        ];

        $colors = ['Burgundy Rose', 'Espresso Cream', 'Saffron Gold', 'Sage Green', 'Ivory Pearl', 'Terracotta', 'Royal Indigo', 'Warm Amber'];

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
                'coffee_tip' => $sign['coffee'],
            ];
        }

        return $out;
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
