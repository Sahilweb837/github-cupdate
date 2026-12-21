<?php

namespace App\Support;

class LocaleHelper
{
    /**
     * @return array<string, array{code: string, name: string, native: string, flag: string}>
     */
    public static function languages(): array
    {
        return [
            'en' => ['code' => 'en', 'name' => 'English', 'native' => 'English', 'flag' => 'EN'],
            'hi' => ['code' => 'hi', 'name' => 'Hindi', 'native' => 'हिन्दी', 'flag' => 'HI'],
            'pa' => ['code' => 'pa', 'name' => 'Punjabi', 'native' => 'ਪੰਜਾਬੀ', 'flag' => 'PA'],
            'bn' => ['code' => 'bn', 'name' => 'Bengali', 'native' => 'বাংলা', 'flag' => 'BN'],
            'es' => ['code' => 'es', 'name' => 'Spanish', 'native' => 'Español', 'flag' => 'ES'],
            'fr' => ['code' => 'fr', 'name' => 'French', 'native' => 'Français', 'flag' => 'FR'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function ui(?string $locale = null): array
    {
        $loc = $locale ?: app()->getLocale();

        $bundles = [
            'en' => [
                'discover' => 'Discover',
                'live_video' => 'CupTV Live Video',
                'moments' => 'Moments',
                'cafes' => 'Cafes',
                'cities' => 'Cities',
                'login' => 'Login',
                'join' => 'Join Free',
                'lang_btn' => 'Language',
                'lang_title' => 'Choose Your Preferred Language',
                'lang_sub' => 'Read CupDate dating guides, dated horoscopes, and community pages in your language.',
            ],
            'hi' => [
                'discover' => 'खोजें',
                'live_video' => 'CupTV लाइव वीडियो',
                'moments' => 'मोमेंट्स',
                'cafes' => 'कैफ़े',
                'cities' => 'शहर',
                'login' => 'लॉगिन',
                'join' => 'मुफ़्त जुड़ें',
                'lang_btn' => 'भाषा (हिन्दी)',
                'lang_title' => 'अपनी पसंदीदा भाषा चुनें',
                'lang_sub' => 'CupDate डेटिंग गाइड, आज की तारीख का राशिफल और कम्युनिटी अपनी भाषा में देखें।',
            ],
            'pa' => [
                'discover' => 'ਖੋਜੋ',
                'live_video' => 'CupTV ਲਾਈਵ ਵੀਡੀਓ',
                'moments' => 'ਮੋਮੈਂਟਸ',
                'cafes' => 'ਕੈਫ਼ੇ',
                'cities' => 'ਸ਼ਹਿਰ',
                'login' => 'ਲੌਗਇਨ',
                'join' => 'ਮੁਫ਼ਤ ਜੁੜੋ',
                'lang_btn' => 'ਭਾਸ਼ਾ (ਪੰਜਾਬੀ)',
                'lang_title' => 'ਆਪਣੀ ਭਾਸ਼ਾ ਚੁਣੋ',
                'lang_sub' => 'CupDate ਡੇਟਿੰਗ ਗਾਈਡ ਅਤੇ ਅੱਜ ਦਾ ਰਾਸ਼ੀਫਲ ਆਪਣੀ ਭਾਸ਼ਾ ਵਿੱਚ ਦੇਖੋ।',
            ],
            'bn' => [
                'discover' => 'খুঁজুন',
                'live_video' => 'CupTV লাইভ ভিডিও',
                'moments' => 'মোমেন্টস',
                'cafes' => 'ক্যাফে',
                'cities' => 'শহর',
                'login' => 'লগইন',
                'join' => 'ফ্রি যোগ দিন',
                'lang_btn' => 'ভাষা (বাংলা)',
                'lang_title' => 'আপনার পছন্দের ভাষা নির্বাচন করুন',
                'lang_sub' => 'আপনার ভাষায় CupDate ডেটিং গাইড ও আজকের রাশিফল পড়ুন।',
            ],
            'es' => [
                'discover' => 'Descubrir',
                'live_video' => 'CupTV Video en Vivo',
                'moments' => 'Momentos',
                'cafes' => 'Cafés',
                'cities' => 'Ciudades',
                'login' => 'Entrar',
                'join' => 'Únete Gratis',
                'lang_btn' => 'Idioma',
                'lang_title' => 'Elige tu idioma preferido',
                'lang_sub' => 'Explora guías de citas de café, horóscopo con fecha de hoy y CupTV en tu idioma.',
            ],
            'fr' => [
                'discover' => 'Découvrir',
                'live_video' => 'CupTV Vidéo Live',
                'moments' => 'Moments',
                'cafes' => 'Cafés',
                'cities' => 'Villes',
                'login' => 'Connexion',
                'join' => 'Rejoindre Gratis',
                'lang_btn' => 'Langue',
                'lang_title' => 'Choisissez votre langue',
                'lang_sub' => 'Parcourez les guides café CupDate et votre horoscope daté dans votre langue.',
            ],
        ];

        return $bundles[$loc] ?? $bundles['en'];
    }
}
