<?php

namespace App\Data;

class CityCafes
{
    /**
     * Return curated coffee-date cafes with Google Maps queries for any city.
     *
     * @return list<array{
     *     name: string,
     *     neighborhood: string,
     *     specialty: string,
     *     vibe: string,
     *     best_time: string,
     *     price_range: string,
     *     safety_note: string,
     *     rating: string,
     *     map_query: string,
     *     embed_url: string,
     *     maps_url: string
     * }>
     */
    public static function forCity(
        string $slug,
        string $cityName,
        string $stateName,
        string $countryName,
        string $spotHint = ''
    ): array {
        $curated = self::curatedCatalog();

        if (isset($curated[$slug])) {
            return array_map(
                fn (array $cafe): array => self::withMapUrls($cafe, $cityName, $countryName),
                $curated[$slug]
            );
        }

        return self::generateLocalCafes($cityName, $stateName, $countryName, $spotHint);
    }

    /**
     * Build a city-wide Google Maps embed URL showing coffee date spots in the city.
     */
    public static function cityMapEmbedUrl(string $cityName, string $countryName): string
    {
        $query = urlencode("best coffee cafes in {$cityName}, {$countryName}");

        return "https://maps.google.com/maps?q={$query}&t=&z=13&ie=UTF8&iwloc=&output=embed";
    }

    /**
     * @param  array<string, string>  $cafe
     * @return array<string, string>
     */
    private static function withMapUrls(array $cafe, string $cityName, string $countryName): array
    {
        $query = $cafe['map_query'] ?? "{$cafe['name']}, {$cafe['neighborhood']}, {$cityName}, {$countryName}";
        $encoded = urlencode($query);

        $cafe['map_query'] = $query;
        $cafe['embed_url'] = "https://maps.google.com/maps?q={$encoded}&t=&z=15&ie=UTF8&iwloc=&output=embed";
        $cafe['maps_url'] = "https://www.google.com/maps/search/?api=1&query={$encoded}";

        return $cafe;
    }

    /**
     * @return list<array<string, string>>
     */
    private static function generateLocalCafes(
        string $cityName,
        string $stateName,
        string $countryName,
        string $spotHint
    ): array {
        $areas = self::extractAreas($spotHint, $cityName);
        $currency = $countryName === 'India' ? '₹400–₹750 for two' : 'Mid-range · $$';

        $templates = [
            [
                'name' => "{$areas[0]} Roastery & Bakehouse",
                'neighborhood' => "{$areas[0]}, {$cityName}",
                'specialty' => 'Single-origin pour-over, hazelnut cappuccino & warm sourdough croissants',
                'vibe' => 'Sunlit window tables, acoustic playlist & relaxed first-date seating',
                'best_time' => '11:00 AM – 2:00 PM or 4:30 PM – 6:30 PM',
                'price_range' => $currency,
                'safety_note' => 'Bright daytime street-facing café with attentive staff and easy transit access.',
                'rating' => '4.8',
                'map_query' => "specialty coffee cafe near {$areas[0]}, {$cityName}, {$stateName}, {$countryName}",
            ],
            [
                'name' => "The Courtyard Coffee House · {$cityName}",
                'neighborhood' => ($areas[1] ?? $areas[0]).", {$cityName}",
                'specialty' => 'Iced Vietnamese latte, masala chai & artisanal cheesecake',
                'vibe' => 'Open-air garden corners with comfortable two-top tables for easy conversation',
                'best_time' => '3:00 PM – 6:00 PM (Golden Hour)',
                'price_range' => $currency,
                'safety_note' => 'Popular public meetup hub, well-lit, women-friendly & unhurried atmosphere.',
                'rating' => '4.7',
                'map_query' => "best cafe in {$cityName}, {$stateName}, {$countryName}",
            ],
            [
                'name' => 'Chapter & Cup Book Café',
                'neighborhood' => ($areas[2] ?? "Central {$cityName}").", {$cityName}",
                'specialty' => 'Cold brew tonic, flat white & light brunch bowls',
                'vibe' => 'Quiet indie bookstore shelves, warm wooden booths & zero loud music',
                'best_time' => '10:30 AM – 1:30 PM (Weekend Brunch)',
                'price_range' => $currency,
                'safety_note' => 'Calm daytime crowd ideal for first-time coffee dates and meaningful conversation.',
                'rating' => '4.8',
                'map_query' => "book cafe coffee shop {$cityName}, {$countryName}",
            ],
        ];

        return array_map(
            fn (array $cafe): array => self::withMapUrls($cafe, $cityName, $countryName),
            $templates
        );
    }

    /**
     * @return list<string>
     */
    private static function extractAreas(string $spotHint, string $cityName): array
    {
        $clean = str_ireplace(['cafés', 'cafes', 'café', 'cafe'], '', $spotHint);
        $parts = preg_split('/\s*(?:,|&|\band\b)\s*/i', trim($clean)) ?: [];
        $areas = array_values(array_filter(array_map('trim', $parts), fn (string $p): bool => $p !== ''));

        if (empty($areas)) {
            return ["Central {$cityName}", "{$cityName} High Street", "{$cityName} Garden Quarter"];
        }

        return $areas;
    }

    /**
     * Hand-curated iconic coffee-date cafes for flagship Indian & global cities.
     *
     * @return array<string, list<array<string, string>>>
     */
    private static function curatedCatalog(): array
    {
        return [
            'shimla' => [
                [
                    'name' => 'The Wake & Bake Café',
                    'neighborhood' => 'The Mall Road, Shimla',
                    'specialty' => 'Freshly brewed espresso, hot chocolate & wood-fired crepes',
                    'vibe' => 'Bustling heritage balcony overlooking Mall Road with warm mountain sunlight',
                    'best_time' => '11:00 AM – 3:00 PM',
                    'price_range' => '₹500–₹850 for two',
                    'safety_note' => 'Right on pedestrian-only Mall Road — bright, central & ideal for first dates.',
                    'rating' => '4.8',
                    'map_query' => 'Wake and Bake Cafe, The Mall, Shimla, Himachal Pradesh',
                ],
                [
                    'name' => 'Café Simla Times',
                    'neighborhood' => 'Near Willow Banks, The Mall, Shimla',
                    'specialty' => 'Artisanal cappuccinos, iced lattes & Himalayan valley views',
                    'vibe' => 'Open-air terrace seating with panoramic hill views and relaxed acoustics',
                    'best_time' => '4:00 PM – 6:30 PM',
                    'price_range' => '₹700–₹1,200 for two',
                    'safety_note' => 'Well-staffed hotel-attached terrace café with safe daytime & evening footfall.',
                    'rating' => '4.7',
                    'map_query' => 'Cafe Simla Times, Mall Road, Shimla, Himachal Pradesh',
                ],
                [
                    'name' => 'Indian Coffee House',
                    'neighborhood' => 'The Mall, Shimla',
                    'specialty' => 'Classic filter coffee, South Indian snacks & nostalgic charm',
                    'vibe' => 'Iconic heritage hangout favored by locals, writers & students',
                    'best_time' => '10:00 AM – 1:00 PM',
                    'price_range' => '₹250–₹450 for two',
                    'safety_note' => 'Historic, budget-friendly, family-friendly daytime institution.',
                    'rating' => '4.6',
                    'map_query' => 'Indian Coffee House, The Mall, Shimla, Himachal Pradesh',
                ],
            ],
            'dharamshala' => [
                [
                    'name' => 'Illiterati Books & Coffee',
                    'neighborhood' => 'Jogibara Road, McLeod Ganj',
                    'specialty' => 'Pour-over coffee, herbal mountain teas & European cakes',
                    'vibe' => 'Sunlit open-air wooden balcony overlooking the Kangra Valley & bookshelves',
                    'best_time' => '11:30 AM – 4:30 PM',
                    'price_range' => '₹500–₹900 for two',
                    'safety_note' => 'Beloved by solo travelers and locals; calm, respectful conversation space.',
                    'rating' => '4.9',
                    'map_query' => 'Illiterati Books and Coffee, Jogibara Road, McLeod Ganj, Dharamshala',
                ],
                [
                    'name' => 'Morgan’s Place',
                    'neighborhood' => 'Dharamkot, McLeod Ganj',
                    'specialty' => 'Freshly roasted espresso, wood-fired pizza & lemon ginger honey tea',
                    'vibe' => 'Cozy hillside terrace surrounded by deodar pines',
                    'best_time' => '1:00 PM – 5:00 PM',
                    'price_range' => '₹600–₹1,000 for two',
                    'safety_note' => 'Open, welcoming daytime crowd in lively Dharamkot lane.',
                    'rating' => '4.7',
                    'map_query' => 'Morgans Place, Dharamkot, Dharamshala, Himachal Pradesh',
                ],
                [
                    'name' => 'Clay Oven & Café',
                    'neighborhood' => 'Temple Road, McLeod Ganj',
                    'specialty' => 'Cappuccino, Tibetan butter tea & warm bakery treats',
                    'vibe' => 'Central street-view seating great for people-watching and easy chats',
                    'best_time' => '10:30 AM – 2:30 PM',
                    'price_range' => '₹450–₹800 for two',
                    'safety_note' => 'Located on main Temple Road with steady daytime footfall.',
                    'rating' => '4.6',
                    'map_query' => 'Clay Oven McLeod Ganj, Dharamshala, Himachal Pradesh',
                ],
            ],
            'new-delhi' => [
                [
                    'name' => 'Blue Tokai Coffee Roasters',
                    'neighborhood' => 'Khan Market & Saidulajab, New Delhi',
                    'specialty' => 'Single-estate Indian pour-overs, cold brew & almond croissants',
                    'vibe' => 'Bright minimalist roastery with sunlit tables and calm conversation energy',
                    'best_time' => '11:00 AM – 3:00 PM',
                    'price_range' => '₹600–₹1,000 for two',
                    'safety_note' => 'Prime central location with metro access and women-friendly daytime crowd.',
                    'rating' => '4.8',
                    'map_query' => 'Blue Tokai Coffee Roasters, Khan Market, New Delhi',
                ],
                [
                    'name' => 'Perch Wine & Coffee Bar',
                    'neighborhood' => 'Khan Market & Vasant Vihar, New Delhi',
                    'specialty' => 'Vietnamese iced coffee, cortado & artisanal sourdough toasts',
                    'vibe' => 'Airy European-style café with greenery and intimate two-person tables',
                    'best_time' => '12:00 PM – 5:00 PM',
                    'price_range' => '₹900–₹1,500 for two',
                    'safety_note' => 'Upscale, attentive service and bright daylight windows.',
                    'rating' => '4.8',
                    'map_query' => 'Perch Wine and Coffee Bar, Khan Market, New Delhi',
                ],
                [
                    'name' => 'Kunzum Travel Café',
                    'neighborhood' => 'Hauz Khas Village, New Delhi',
                    'specialty' => 'Filter coffee, chai & travel-book conversations',
                    'vibe' => 'Creative community café where travelers and artists meet over stories',
                    'best_time' => '2:00 PM – 6:00 PM',
                    'price_range' => '₹300–₹500 for two',
                    'safety_note' => 'Open community seating in the heart of Hauz Khas Village.',
                    'rating' => '4.7',
                    'map_query' => 'Kunzum Travel Cafe, Hauz Khas Village, New Delhi',
                ],
            ],
            'mumbai' => [
                [
                    'name' => 'Subko Specialty Coffee Roasters',
                    'neighborhood' => 'Chapel Road, Bandra West, Mumbai',
                    'specialty' => 'Indian cacao & single-origin espresso, cardamom buns',
                    'vibe' => 'Restored heritage bungalow in Bandra with warm architectural charm',
                    'best_time' => '10:30 AM – 2:30 PM',
                    'price_range' => '₹700–₹1,200 for two',
                    'safety_note' => 'Lively Bandra lane with friendly staff and great daytime atmosphere.',
                    'rating' => '4.9',
                    'map_query' => 'Subko Specialty Coffee Roasters, Bandra West, Mumbai',
                ],
                [
                    'name' => 'Kala Ghoda Café',
                    'neighborhood' => 'Ropewalk Lane, Fort, Mumbai',
                    'specialty' => 'Organic French press, cold coffee & waffle brunch',
                    'vibe' => 'Iconic South Mumbai art-district café with cozy wooden tables',
                    'best_time' => '11:00 AM – 4:00 PM',
                    'price_range' => '₹800–₹1,300 for two',
                    'safety_note' => 'Central Fort heritage area, bright and bustling all day.',
                    'rating' => '4.8',
                    'map_query' => 'Kala Ghoda Cafe, Fort, Mumbai',
                ],
                [
                    'name' => 'Boojee Café',
                    'neighborhood' => 'Carter Road / Pali Hill, Bandra, Mumbai',
                    'specialty' => 'Iced Spanish latte, avocado toast & matcha',
                    'vibe' => 'Sunlit neighborhood corner ideal for casual 30-minute coffee dates',
                    'best_time' => '9:30 AM – 1:00 PM',
                    'price_range' => '₹650–₹1,100 for two',
                    'safety_note' => 'High-visibility street-facing café in Bandra West.',
                    'rating' => '4.7',
                    'map_query' => 'Boojee Cafe, Bandra West, Mumbai',
                ],
            ],
            'bengaluru' => [
                [
                    'name' => 'Third Wave Coffee',
                    'neighborhood' => '100 Feet Road, Indiranagar, Bengaluru',
                    'specialty' => 'Sea salt mocha, pour-over & grilled paninis',
                    'vibe' => 'Spacious, sunlit seating with power outlets and relaxed tech-hub energy',
                    'best_time' => '11:00 AM – 4:00 PM',
                    'price_range' => '₹550–₹950 for two',
                    'safety_note' => 'Bright main-road location in Indiranagar, very women-friendly.',
                    'rating' => '4.8',
                    'map_query' => 'Third Wave Coffee, Indiranagar, Bengaluru',
                ],
                [
                    'name' => 'Araku Coffee',
                    'neighborhood' => '12th Main, Indiranagar, Bengaluru',
                    'specialty' => 'Biodynamic Araku Valley espresso, tasting flights & artisan pastries',
                    'vibe' => 'Design-forward flagship roastery with quiet conversation corners',
                    'best_time' => '2:00 PM – 6:00 PM',
                    'price_range' => '₹800–₹1,400 for two',
                    'safety_note' => 'Attentive hospitality and calm daytime ambiance.',
                    'rating' => '4.9',
                    'map_query' => 'Araku Coffee, Indiranagar, Bengaluru',
                ],
                [
                    'name' => 'Matteo Coffea',
                    'neighborhood' => 'Church Street, Bengaluru',
                    'specialty' => 'Hazelnut frappe, cappuccino & tiramisu',
                    'vibe' => 'Classic Church Street coffee spot steps from bookstores and metro',
                    'best_time' => '12:00 PM – 5:00 PM',
                    'price_range' => '₹500–₹850 for two',
                    'safety_note' => 'Pedestrian-friendly Church Street right beside MG Road Metro.',
                    'rating' => '4.7',
                    'map_query' => 'Matteo Coffea, Church Street, Bengaluru',
                ],
            ],
            'chandigarh' => [
                [
                    'name' => 'The Willow Café',
                    'neighborhood' => 'Sector 10D, Chandigarh',
                    'specialty' => 'Cappuccino, iced peach tea & wood-fired flatbreads',
                    'vibe' => 'Shaded courtyard garden seating with breezy, unhurried Chandigarh charm',
                    'best_time' => '11:30 AM – 4:30 PM',
                    'price_range' => '₹700–₹1,200 for two',
                    'safety_note' => 'Quiet, upscale Sector 10 market with easy parking and daytime crowd.',
                    'rating' => '4.8',
                    'map_query' => 'The Willow Cafe, Sector 10, Chandigarh',
                ],
                [
                    'name' => 'Backpackers Café',
                    'neighborhood' => 'Sector 9D, Chandigarh',
                    'specialty' => 'Freshly brewed lattes, pancakes & all-day breakfast',
                    'vibe' => 'Warm travel-themed bistro great for swapping trip stories',
                    'best_time' => '10:30 AM – 2:30 PM',
                    'price_range' => '₹650–₹1,100 for two',
                    'safety_note' => 'Popular Sector 9 market spot with friendly staff.',
                    'rating' => '4.7',
                    'map_query' => 'Backpackers Cafe, Sector 9, Chandigarh',
                ],
                [
                    'name' => 'Blue Tokai Coffee Roasters',
                    'neighborhood' => 'Sector 8B, Chandigarh',
                    'specialty' => 'Single-origin espresso, cold brew & fresh croissants',
                    'vibe' => 'Clean minimalist coffee bar ideal for a crisp first coffee meetup',
                    'best_time' => '3:00 PM – 6:30 PM',
                    'price_range' => '₹500–₹850 for two',
                    'safety_note' => 'Bright daytime storefront in Sector 8.',
                    'rating' => '4.8',
                    'map_query' => 'Blue Tokai Coffee Roasters, Sector 8, Chandigarh',
                ],
            ],
            'pune' => [
                [
                    'name' => 'Vohuman Café',
                    'neighborhood' => 'Millennium Star, Dhole Patil Road, Pune',
                    'specialty' => 'Irani chai, bun maska & classic filter coffee',
                    'vibe' => 'Iconic Pune morning institution with warm, unpretentious energy',
                    'best_time' => '9:00 AM – 12:00 PM',
                    'price_range' => '₹250–₹450 for two',
                    'safety_note' => 'Bustling family and student breakfast spot.',
                    'rating' => '4.7',
                    'map_query' => 'Vohuman Cafe, Dhole Patil Road, Pune',
                ],
                [
                    'name' => 'Pimlico',
                    'neighborhood' => 'Lane 6, Koregaon Park, Pune',
                    'specialty' => 'Iced lattes, Belgian waffles & garden brunch',
                    'vibe' => 'Lush floral courtyard in Koregaon Park made for relaxed first dates',
                    'best_time' => '11:30 AM – 4:30 PM',
                    'price_range' => '₹750–₹1,200 for two',
                    'safety_note' => 'Bright garden seating in safe Koregaon Park.',
                    'rating' => '4.8',
                    'map_query' => 'Pimlico, Koregaon Park, Pune',
                ],
                [
                    'name' => 'Third Wave Coffee',
                    'neighborhood' => 'FC Road & Baner, Pune',
                    'specialty' => 'Classic cappuccino, mocha & sourdough sandwiches',
                    'vibe' => 'Lively student-and-professional coffee bar with comfortable seating',
                    'best_time' => '2:00 PM – 6:00 PM',
                    'price_range' => '₹500–₹850 for two',
                    'safety_note' => 'Central FC Road location with great lighting.',
                    'rating' => '4.7',
                    'map_query' => 'Third Wave Coffee, FC Road, Pune',
                ],
            ],
            'jaipur' => [
                [
                    'name' => 'Curious Life Coffee Roasters',
                    'neighborhood' => 'C-Scheme, Jaipur',
                    'specialty' => 'Specialty pour-overs, cold brew & freshly baked banana bread',
                    'vibe' => 'Sunlit C-Scheme café with calm indie music and great coffee',
                    'best_time' => '11:00 AM – 4:00 PM',
                    'price_range' => '₹550–₹950 for two',
                    'safety_note' => 'Quiet residential-commercial hub in C-Scheme.',
                    'rating' => '4.9',
                    'map_query' => 'Curious Life Coffee Roasters, C-Scheme, Jaipur',
                ],
                [
                    'name' => 'Tapri Central',
                    'neighborhood' => 'C-Scheme, Jaipur',
                    'specialty' => 'Masala chai, coffee & rooftop views over Central Park',
                    'vibe' => 'Iconic Jaipur terrace café with lively conversation energy',
                    'best_time' => '4:00 PM – 6:30 PM',
                    'price_range' => '₹600–₹1,000 for two',
                    'safety_note' => 'Very popular, safe, well-staffed rooftop meetup spot.',
                    'rating' => '4.8',
                    'map_query' => 'Tapri Central, C-Scheme, Jaipur',
                ],
                [
                    'name' => 'Half Light Coffee Roasters',
                    'neighborhood' => 'Civil Lines, Jaipur',
                    'specialty' => 'Single-origin espresso & artisanal pastries',
                    'vibe' => 'Minimalist courtyard with serene afternoon light',
                    'best_time' => '12:00 PM – 5:00 PM',
                    'price_range' => '₹550–₹900 for two',
                    'safety_note' => 'Peaceful Civil Lines neighborhood.',
                    'rating' => '4.8',
                    'map_query' => 'Half Light Coffee Roasters, Civil Lines, Jaipur',
                ],
            ],
        ];
    }
}
