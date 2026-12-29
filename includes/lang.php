<?php
declare(strict_types=1);

if (isset($_GET['lang']) && in_array($_GET['lang'], ['en', 'as', 'hi'], true)) {
    $_SESSION['lang'] = $_GET['lang'];
}

function current_lang(): string
{
    return (string)($_SESSION['lang'] ?? 'en');
}

function t(string $key): string
{
    static $dict = [
        'en' => [
            'home' => 'Home',
            'about' => 'About',
            'campaigns' => 'Campaigns',
            'events' => 'Events',
            'gallery' => 'Gallery',
            'news' => 'News',
            'transparency' => 'Transparency',
            'verify' => 'Verify',
            'join' => 'Join Us',
            'contact' => 'Contact',
            'donate' => 'Donate',
            'support_work' => 'Support Our Work',
            'become_volunteer' => 'Join as Volunteer',
            'lives_impacted' => 'Lives Impacted',
            'villages_reached' => 'Villages Reached',
            'active_programs' => 'Active Programs',
        ],
        'as' => [
            'home' => 'মুখ্য পৃষ্ঠা',
            'about' => 'আমাৰ বিষয়ে',
            'campaigns' => 'অভিযানসমূহ',
            'events' => 'অনুষ্ঠান',
            'gallery' => 'গেলেৰী',
            'news' => 'বাতৰি',
            'transparency' => 'স্বচ্ছতা',
            'verify' => 'পৰীক্ষা',
            'join' => 'যোগদান',
            'contact' => 'যোগাযোগ',
            'donate' => 'দান কৰক',
            'support_work' => 'আমাৰ কামত সহায় কৰক',
            'become_volunteer' => 'স্বেচ্ছাসেৱক হওক',
            'lives_impacted' => 'প্ৰভাৱিত জীৱন',
            'villages_reached' => 'গাঁৱত উপস্থিতি',
            'active_programs' => 'চলিত আঁচনি',
        ],
        'hi' => [
            'home' => 'होम',
            'about' => 'हमारे बारे में',
            'campaigns' => 'अभियान',
            'events' => 'कार्यक्रम',
            'gallery' => 'गैलरी',
            'news' => 'समाचार',
            'transparency' => 'पारदर्शिता',
            'verify' => 'सत्यापन',
            'join' => 'जुड़ें',
            'contact' => 'संपर्क',
            'donate' => 'दान करें',
            'support_work' => 'हमारे कार्य में सहयोग करें',
            'become_volunteer' => 'स्वयंसेवक बनें',
            'lives_impacted' => 'प्रभावित जीवन',
            'villages_reached' => 'गाँवों तक पहुँच',
            'active_programs' => 'सक्रिय कार्यक्रम',
        ],
    ];

    $lang = current_lang();
    return $dict[$lang][$key] ?? $dict['en'][$key] ?? $key;
}
