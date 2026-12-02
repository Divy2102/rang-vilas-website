<?php
/**
 * Rang Vilas — Shared Configuration, Environment Loader, and Editorial Content Data.
 *
 * Single source of truth anchored to Figma V2.6 ("RANG VILAS — Homepage / V2.6").
 */

declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE && !headers_sent()) {
    session_start();
}

/**
 * Load key=value pairs from a .env file into an associative array without overwriting OS env vars.
 *
 * @return array<string, string>
 */
function rv_load_env(string $envPath): array
{
    $vars = [];
    if (!is_file($envPath) || !is_readable($envPath)) {
        return $vars;
    }

    $lines = file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    if ($lines === false) {
        return $vars;
    }

    foreach ($lines as $line) {
        $trimmed = trim($line);
        if ($trimmed === '' || strpos($trimmed, '#') === 0 || strpos($trimmed, '=') === false) {
            continue;
        }
        [$key, $val] = explode('=', $trimmed, 2);
        $key = trim($key);
        $val = trim($val);
        $len = strlen($val);
        if ($len >= 2 && (($val[0] === '"' && $val[$len - 1] === '"') || ($val[0] === "'" && $val[$len - 1] === "'"))) {
            $val = substr($val, 1, -1);
        }
        if ($key !== '') {
            $vars[$key] = $val;
        }
    }

    return $vars;
}

$rvEnv = rv_load_env(__DIR__ . '/../.env');

/**
 * Read an environment variable safely with fallback default.
 */
function rv_env(string $key, string $default = ''): string
{
    global $rvEnv;
    $osVal = getenv($key);
    if ($osVal !== false && $osVal !== '') {
        return (string) $osVal;
    }
    return $rvEnv[$key] ?? $default;
}

/**
 * HTML-escape output safely.
 */
function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Return or generate a per-session CSRF token for stay enquiries.
 */
function rv_csrf_token(): string
{
    if (empty($_SESSION['rv_csrf_token'])) {
        $_SESSION['rv_csrf_token'] = bin2hex(random_bytes(32));
    }
    return (string) $_SESSION['rv_csrf_token'];
}

$siteMeta = [
    'brand' => 'Rang Vilas',
    'tagline' => 'BUNDI · RAJASTHAN',
    'summary' => '10 Rooms · Superior · Deluxe · Suites',
    'copyright' => '© 2026 Rang Vilas. Living heritage in the heart of Bundi.',
    'footerLine' => 'RANG VILAS  ·  BUNDI, RAJASTHAN',
    'wordmark' => 'assets/images/logo/rang-vilas-wordmark.png',
    'lotusLogo' => 'assets/images/logo/rang-vilas-lotus-arch.png',
];

$contacts = [
    'phones' => [
        '+91 98290 83479',
        '+91 95090 04012',
        '+91 95877 41111',
    ],
    'primaryPhone' => '+91 98290 83479',
    'primaryPhoneTel' => '+919829083479',
    'whatsappNumber' => rv_env('WHATSAPP_NUMBER', '919829083479'),
    'email' => rv_env('ENQUIRY_TO_EMAIL', 'reservation@rangvilas.com'),
    'websiteLabel' => 'www.rangvilas.com',
    'mapsUrl' => rv_env(
        'GOOGLE_MAPS_URL',
        'https://www.google.com/maps/search/?api=1&query=Rang+Vilas+Bundi+Rajasthan'
    ),
    'policyNote' => 'Or call us directly on +91 98290 83479. Enquiries are confirmed personally by our team — we do not process payments online.',
    'shortPolicyNote' => 'Enquiries are confirmed personally by our team — we do not process payments online.',
];

/**
 * Build a WhatsApp pre-filled chat URL.
 */
function rv_whatsapp_url(string $message = 'Hello Rang Vilas team, I would like to enquire about a stay in Bundi.'): string
{
    global $contacts;
    return 'https://wa.me/' . rawurlencode($contacts['whatsappNumber']) . '?text=' . rawurlencode($message);
}

/**
 * Exact V2.6 7-slide Desktop Hero Slider sequence (01 -> 07).
 * Order locked strictly to V2.6 final design.
 */
$heroSlides = [
    [
        'num' => '01',
        'slug' => 'bedroom',
        'image' => 'assets/images/hero/slide-01-bedroom.png',
        'alt' => 'Rang Vilas heritage suite with turquoise four-poster canopy bed and warm ochre walls',
        'headline' => "Rooms with a character\nof their own.",
        'layout' => 'top-left',
        'theme' => 'light-on-dark',
        'ruleColor' => 'rgba(251, 248, 241, 0.90)',
        'textColor' => '#F7F2E6',
        'dotActive' => '#F7F2E6',
        'dotIdle' => 'rgba(247, 242, 230, 0.40)',
        'controlScheme' => 'light',
        'imagePosition' => 'center center',
    ],
    [
        'num' => '02',
        'slug' => 'hospitality',
        'image' => 'assets/images/hero/slide-02-warm-hospitality.jpg',
        'alt' => 'Rajasthani host opening heritage Room 5 turquoise paneled door at Rang Vilas',
        'headline' => "Experience the warmth\nof Rang Vilas.",
        'layout' => 'top-left',
        'theme' => 'white-headline-dark-controls',
        'ruleColor' => 'rgba(251, 248, 241, 0.90)',
        'textColor' => '#FFFFFF',
        'dotActive' => '#C40034',
        'dotIdle' => 'rgba(48, 43, 40, 0.25)',
        'controlScheme' => 'dark',
        'imagePosition' => 'center 35%',
    ],
    [
        'num' => '03',
        'slug' => 'courtyard',
        'image' => 'assets/images/hero/slide-03-courtyard.jpg',
        'alt' => 'Open-air red patterned courtyard framed by stone columns at Rang Vilas Bundi',
        'headline' => "A courtyard rooted\nin tradition.",
        'layout' => 'top-left',
        'theme' => 'light-on-dark-leaf',
        'ruleColor' => '#507510',
        'textColor' => '#F7F2E6',
        'dotActive' => '#507510',
        'dotIdle' => 'rgba(247, 242, 230, 0.42)',
        'controlScheme' => 'light',
        'imagePosition' => 'center center',
    ],
    [
        'num' => '04',
        'slug' => 'open-door',
        'image' => 'assets/images/hero/slide-04-open-door.png',
        'alt' => 'Sunlit open teak doors overlooking checkered marble floor inside Rang Vilas',
        'headline' => "Thoughtful details,\ntimeless comfort.",
        'layout' => 'top-right',
        'theme' => 'light-on-dark',
        'ruleColor' => 'rgba(251, 248, 241, 0.90)',
        'textColor' => '#FFFFFF',
        'dotActive' => '#F7F2E6',
        'dotIdle' => 'rgba(247, 242, 230, 0.40)',
        'controlScheme' => 'light',
        'imagePosition' => 'center center',
    ],
    [
        'num' => '05',
        'slug' => 'door-arch',
        'image' => 'assets/images/hero/slide-05-heritage-door.png',
        'alt' => 'Hand-painted turquoise Room 6 door beneath a scalloped sandstone archway',
        'headline' => "A stay shaped\nby heritage.",
        'layout' => 'top-left',
        'theme' => 'light-on-dark',
        'ruleColor' => 'rgba(251, 248, 241, 0.90)',
        'textColor' => '#FFFFFF',
        'dotActive' => '#F7F2E6',
        'dotIdle' => 'rgba(247, 242, 230, 0.40)',
        'controlScheme' => 'light',
        'imagePosition' => 'center center',
    ],
    [
        'num' => '06',
        'slug' => 'three-arches',
        'image' => 'assets/images/hero/slide-06-three-arches.png',
        'alt' => 'Three carved sandstone cusped arches overlooking veranda railing at Rang Vilas',
        'headline' => "Discover the timeless\ncharm of Bundi.",
        'layout' => 'center-arch',
        'theme' => 'arch-center-dark-controls',
        'ruleColor' => 'rgba(247, 242, 230, 0.90)',
        'textColor' => '#F7F2E6',
        'dotActive' => '#C40034',
        'dotIdle' => 'rgba(48, 43, 40, 0.25)',
        'controlScheme' => 'dark',
        'imagePosition' => 'center center',
    ],
    [
        'num' => '07',
        'slug' => 'gypsy-arrival',
        'image' => 'assets/images/hero/slide-07-gypsy-arrival.jpg',
        'alt' => 'Rang Vilas heritage gateway facade in Bundi with classic olive safari gypsy',
        'headline' => "Living colours,\nquietly Bundi.",
        'layout' => 'top-left-narrow',
        'theme' => 'dark-on-ivory',
        'ruleColor' => '#302B28',
        'textColor' => '#302B28',
        'dotActive' => '#C40034',
        'dotIdle' => 'rgba(48, 43, 40, 0.25)',
        'controlScheme' => 'dark',
        'imagePosition' => 'center center',
    ],
];

$roomDetailStrip = [
    [
        'image' => 'assets/images/rooms/detail-block-quilt.jpg',
        'alt' => 'Hand-block-printed floral quilt detail on bed',
    ],
    [
        'image' => 'assets/images/rooms/detail-heritage-bath.jpg',
        'alt' => 'Heritage bathroom vanity with painted turquoise mirror frame',
    ],
    [
        'image' => 'assets/images/rooms/detail-room5-door.jpg',
        'alt' => 'Host unlocking brass latch on Room 5 heritage door',
        'mobileCurve' => true,
    ],
    [
        'image' => 'assets/images/rooms/detail-wingback-corner.jpg',
        'alt' => 'Wingback armchair corner in Rang Vilas suite',
    ],
];

$roomTiers = [
    [
        'num' => '01',
        'name' => 'SUPERIOR',
        'queryValue' => 'Superior',
        'headline' => 'Comfort, coloured by the spirit of Bundi.',
        'description' => 'Warm tones, thoughtful details and heritage-inspired touches create an inviting space that feels personal, elegant and distinctly Rang Vilas.',
        'cta' => 'ENQUIRE ABOUT SUPERIOR',
        'homeImage' => 'assets/images/rooms/superior-lead.jpg',
        'homeImageAlt' => 'Superior Room with dark wood carved bed and block-printed quilt',
        'homeInset' => 'assets/images/rooms/superior-03.jpg',
        'homeInsetCaption' => 'Hand-block-printed florals and warm bedside lighting.',
        'mobileInset' => 'assets/images/rooms/detail-block-quilt.jpg',
        'stayViews' => [
            'assets/images/rooms/superior-02.jpg',
            'assets/images/rooms/superior-03.jpg',
        ],
        'bandBg' => 'soft',
        'reverseOnDesktop' => false,
    ],
    [
        'num' => '02',
        'name' => 'DELUXE',
        'queryValue' => 'Deluxe',
        'headline' => 'Refined comfort with the character of Bundi.',
        'description' => 'Thoughtfully designed interiors, warm details and a heritage-inspired setting come together to create a stay that feels elegant, personal and rooted in Rajasthan.',
        'cta' => 'ENQUIRE ABOUT DELUXE',
        'homeImage' => 'assets/images/rooms/deluxe-lead.jpg',
        'homeImageAlt' => 'Deluxe terracotta four-poster room with natural daylight',
        'homeInset' => 'assets/images/rooms/deluxe-textile.jpg',
        'homeInsetCaption' => 'Every detail considered, every stay made special.',
        'mobileInset' => 'assets/images/rooms/deluxe-textile.jpg',
        'stayViews' => [
            'assets/images/rooms/deluxe-02.jpg',
            'assets/images/rooms/deluxe-03.jpg',
        ],
        'bandBg' => 'ivory',
        'reverseOnDesktop' => true,
    ],
    [
        'num' => '03',
        'name' => 'SUITES',
        'queryValue' => 'Suite',
        'headline' => 'The most refined expression of Rang Vilas.',
        'description' => 'Generous spaces, graceful details and heritage-inspired interiors come together to create a stay with a distinctive sense of elegance and character.',
        'cta' => 'ENQUIRE ABOUT SUITES',
        'homeImage' => 'assets/images/rooms/suites-ochre-bed.jpg',
        'homeImageAlt' => 'Ochre and turquoise canopy suite with chandelier and armchairs',
        'homeInset' => 'assets/images/rooms/detail-wingback-corner.jpg',
        'homeInsetCaption' => 'A quiet retreat, thoughtfully appointed for unhurried moments.',
        'mobileLead' => 'assets/images/rooms/suites-lead.jpg',
        'mobileInset' => 'assets/images/rooms/detail-wingback-corner.jpg',
        'stayViews' => [
            'assets/images/rooms/suites-lead.jpg',
            'assets/images/rooms/detail-wingback-corner.jpg',
        ],
        'bandBg' => 'soft',
        'reverseOnDesktop' => false,
    ],
];

$bundiDestinations = [
    [
        'num' => '01',
        'title' => 'Taragarh Fort',
        'shortTitle' => "Taragarh\nFort",
        'shortTag' => 'Hilltop fort',
        'tagline' => 'The guardian of Bundi',
        'description' => 'A landmark rising above the old city, with sweeping views across Bundi and the surrounding hills.',
    ],
    [
        'num' => '02',
        'title' => 'Garh Palace & Chitrashala',
        'shortTitle' => "Garh Palace &\nChitrashala",
        'shortTag' => 'Palace and miniature art',
        'tagline' => 'Where art meets royalty',
        'description' => 'Discover courtyards, palace chambers and Bundi’s celebrated miniature painting tradition.',
    ],
    [
        'num' => '03',
        'title' => 'Raniji Ki Baori',
        'shortTitle' => "Raniji\nKi Baori",
        'shortTag' => 'Royal stepwell',
        'tagline' => "The Queen's Stepwell",
        'description' => 'Descend through carved stone, pillars and historic water architecture.',
    ],
    [
        'num' => '04',
        'title' => 'Dabhai Kund',
        'shortTitle' => "Dabhai\nKund",
        'shortTag' => 'Historic stepwell',
        'tagline' => 'Geometry in stone',
        'description' => 'An extraordinary stepped reservoir revealing Bundi’s architectural ingenuity.',
    ],
    [
        'num' => '05',
        'title' => 'Sukh Mahal & Jait Sagar',
        'shortTitle' => "Sukh Mahal &\nJait Sagar",
        'shortTag' => 'Lakeside retreat',
        'tagline' => 'A quieter Bundi',
        'description' => 'A peaceful royal retreat beside one of Bundi’s most atmospheric lakes.',
    ],
    [
        'num' => '06',
        'title' => '84-Pillared Cenotaph',
        'shortTitle' => "84-Pillared\nCenotaph",
        'shortTag' => 'Carved memorial',
        'tagline' => 'A monument of devotion',
        'description' => 'Explore Chaurasi Khambon Ki Chhatri and its distinctive carved architecture.',
    ],
    [
        'num' => '07',
        'title' => 'Nawal Sagar',
        'shortTitle' => "Nawal\nSagar",
        'shortTag' => 'Lake in old Bundi',
        'tagline' => 'At the heart of Bundi',
        'description' => 'Only approximately 100 metres from Rang Vilas.',
    ],
];

$aboutCraftCards = [
    [
        'image' => 'assets/images/story/door-06-archway.jpg',
        'alt' => 'Hand-painted turquoise Room 6 door inside scalloped stone archway',
        'caption' => 'Hand-painted turquoise doors framed inside scalloped stone archways.',
    ],
    [
        'image' => 'assets/images/story/sunlit-teak-doors.jpg',
        'alt' => 'Sunlight streaming through carved teakwood doors onto black and white marble floor',
        'caption' => 'Warm Rajasthan sunlight across carved wooden doors and thresholds.',
    ],
    [
        'image' => 'assets/images/story/forged-brass-hardware.jpg',
        'alt' => 'Close-up of forged brass latches and bevelled glass panes on wooden door',
        'caption' => 'Bevelled glass panels and hand-cast brass latches throughout the house.',
    ],
];

$galleryGroups = [
    [
        'num' => '01',
        'id' => 'architecture',
        'title' => 'Architecture & Exteriors',
        'bg' => 'ivory',
        'items' => [
            [
                'image' => 'assets/images/story/carved-entrance-arch.jpg',
                'alt' => 'Carved stone entrance arch and double teak doors',
                'mobileTitle' => '01 · Architecture — Carved Stone Entrance (3:4)',
                'ratio' => '3 / 4',
                'desktopBasis' => 'portrait',
            ],
            [
                'image' => 'assets/images/story/jharokha-sign.jpg',
                'alt' => 'Rang Vilas hanging sign and carved jharokha windows',
                'mobileTitle' => null,
                'ratio' => '3 / 4',
                'desktopBasis' => 'portrait',
            ],
            [
                'image' => 'assets/images/story/sunlit-teak-doors.jpg',
                'alt' => 'Sunlit open wooden doors and arched veranda threshold',
                'mobileTitle' => null,
                'ratio' => '4 / 3',
                'desktopBasis' => 'landscape',
            ],
        ],
    ],
    [
        'num' => '02',
        'id' => 'rooms',
        'title' => 'Rooms & Interiors',
        'bg' => 'soft',
        'items' => [
            [
                'image' => 'assets/images/rooms/suites-lead.jpg',
                'alt' => 'Turquoise four-poster bed in the Rang Vilas Suite',
                'mobileTitle' => '02 · Rooms — Turquoise Four-Poster Suite (4:3)',
                'ratio' => '4 / 3',
                'desktopBasis' => 'landscape-md',
            ],
            [
                'image' => 'assets/images/story/parlor-marble-floor.jpg',
                'alt' => 'Sitting room with black and white marble floor and vintage rug',
                'mobileTitle' => null,
                'ratio' => '3 / 4',
                'desktopBasis' => 'portrait-sm',
            ],
            [
                'image' => 'assets/images/rooms/deluxe-lead.jpg',
                'alt' => 'Deluxe room with dark four-poster bed and block-printed pillows',
                'mobileTitle' => null,
                'ratio' => '4 / 3',
                'desktopBasis' => 'landscape-md',
            ],
        ],
    ],
    [
        'num' => '03',
        'id' => 'courtyard',
        'filterLabel' => 'Courtyard & Spaces',
        'title' => 'Courtyard & Common Spaces',
        'bg' => 'ivory',
        'items' => [
            [
                'image' => 'assets/images/hero/slide-03-courtyard.jpg',
                'alt' => 'Open-air patterned red courtyard dining table at Rang Vilas',
                'mobileTitle' => '03 · Courtyard — Open-Air Tiled Courtyard (4:3)',
                'ratio' => '4 / 3',
                'desktopBasis' => 'landscape-lg',
            ],
            [
                'image' => 'assets/images/courtyard/evening-arches-glow.jpg',
                'alt' => 'Cusped stone veranda arches glowing warmly in the evening',
                'mobileTitle' => null,
                'ratio' => '4 / 3',
                'desktopBasis' => 'landscape-lg',
            ],
            [
                'image' => 'assets/images/courtyard/skyward-arches.jpg',
                'alt' => 'Looking skyward across blush courtyard walls and scalloped arches',
                'mobileTitle' => null,
                'ratio' => '3 / 4',
                'desktopBasis' => 'portrait-sm',
            ],
        ],
    ],
    [
        'num' => '04',
        'id' => 'details',
        'title' => 'Details & Design',
        'bg' => 'soft',
        'items' => [
            [
                'image' => 'assets/images/story/staircase-turquoise.jpg',
                'alt' => 'Hand-painted turquoise wooden staircase railings and ceramic risers',
                'mobileTitle' => '04 · Details — Hand-Painted Turquoise Staircase (4:3)',
                'ratio' => '4 / 3',
                'desktopBasis' => 'landscape-equal',
            ],
            [
                'image' => 'assets/images/story/door-06-archway.jpg',
                'alt' => 'Room 6 pastel sage-turquoise paneled door with stone archway',
                'mobileTitle' => null,
                'ratio' => '4 / 3',
                'desktopBasis' => 'landscape-equal',
            ],
            [
                'image' => 'assets/images/story/forged-brass-hardware.jpg',
                'alt' => 'Hand-forged brass door handles and bevelled glass inlay',
                'mobileTitle' => null,
                'ratio' => '4 / 3',
                'desktopBasis' => 'landscape-equal',
            ],
        ],
    ],
    [
        'num' => '05',
        'id' => 'experiences',
        'title' => 'Experiences & Bundi',
        'bg' => 'ivory',
        'items' => [
            [
                'image' => 'assets/images/experience/floral-brass-urlis.jpg',
                'alt' => 'Traditional rose-petal brass urli welcome at Rang Vilas',
                'mobileTitle' => '05 · Experiences — Traditional Brass Urli Welcome (3:4)',
                'ratio' => '3 / 4',
                'desktopBasis' => 'portrait-md',
            ],
            [
                'image' => 'assets/images/experience/candlelit-evening-terrace.jpg',
                'alt' => 'Evening candlelit lantern table overlooking Bundi',
                'mobileTitle' => null,
                'ratio' => '4 / 3',
                'desktopBasis' => 'landscape-xl',
            ],
            [
                'image' => 'assets/images/bundi/arch-overlooking-bundi.jpg',
                'alt' => 'Scalloped sandstone arch overlooking the Aravalli hills of Bundi',
                'mobileTitle' => null,
                'ratio' => '3 / 4',
                'desktopBasis' => 'portrait-md',
            ],
        ],
    ],
];
