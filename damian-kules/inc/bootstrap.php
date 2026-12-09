<?php
declare(strict_types=1);

// Shared setup for every PHP entry point: .env, settings, language and pages, URLs,
// escaping, form tokens, security headers.

define('APP_DIR', dirname(__DIR__));

/** A value from the server environment or from the .env file next to config.php. */
function env(string $key, string $default = ''): string
{
    static $vars = null;
    if ($vars === null) {
        $vars = [];
        $file = APP_DIR . '/.env';
        if (is_file($file) && is_readable($file)) {
            foreach ((array) file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
                $line = trim((string) $line);
                if ($line === '' || $line[0] === '#' || !str_contains($line, '=')) {
                    continue;
                }
                [$k, $v] = array_map('trim', explode('=', $line, 2));
                if (strlen($v) >= 2 && ($v[0] === '"' || $v[0] === "'") && $v[strlen($v) - 1] === $v[0]) {
                    $v = substr($v, 1, -1);
                }
                $vars[$k] = $v;
            }
        }
    }
    $real = getenv($key);
    if ($real !== false && $real !== '') {
        return $real;
    }
    return $vars[$key] ?? $default;
}

$GLOBALS['DK_CONFIG'] = require APP_DIR . '/config.php';
date_default_timezone_set((string) config('timezone', 'Europe/Vilnius'));

/** Reads a setting; nested keys use dots, e.g. config('mail.from'). */
function config(string $key, mixed $default = null): mixed
{
    $value = $GLOBALS['DK_CONFIG'];
    foreach (explode('.', $key) as $part) {
        if (!is_array($value) || !array_key_exists($part, $value)) {
            return $default;
        }
        $value = $value[$part];
    }
    return $value;
}

function e(mixed $s): string
{
    return htmlspecialchars((string) $s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function upper(string $s): string
{
    return function_exists('mb_strtoupper') ? mb_strtoupper($s, 'UTF-8') : strtoupper($s);
}

/* ---------- languages and pages ---------- */

/** Pages besides the home page, with their address in each language. */
const PAGES = [
    'work'     => ['en' => 'work', 'pl' => 'realizacje', 'lt' => 'darbai'],
    'examples' => ['en' => 'examples', 'pl' => 'przyklady', 'lt' => 'pavyzdziai'],
    'services' => ['en' => 'services', 'pl' => 'uslugi', 'lt' => 'paslaugos'],
    'process'  => ['en' => 'process', 'pl' => 'proces', 'lt' => 'procesas'],
    'pricing'  => ['en' => 'prices', 'pl' => 'cennik', 'lt' => 'kainos'],
    'about'    => ['en' => 'about', 'pl' => 'o-mnie', 'lt' => 'apie'],
    'faq'      => ['en' => 'faq', 'pl' => 'pytania', 'lt' => 'duk'],
    'contact'  => ['en' => 'contact', 'pl' => 'kontakt', 'lt' => 'kontaktai'],
    'privacy'  => ['en' => 'privacy', 'pl' => 'prywatnosc', 'lt' => 'privatumas'],
];

/**
 * Pages that each show one part of the home page, in menu order: [menu text key, sections from templates/sections/].
 * Each one ends with the contact form (the contact page is only the form). Title and description: 'pg' in lang/*.php.
 */
const SECTION_PAGES = [
    'work'     => ['nav7', ['real']],
    'examples' => ['nav5', ['work']],
    'services' => ['nav2', ['services']],
    'process'  => ['nav3', ['process']],
    'pricing'  => ['nav8', ['pricing']],
    'about'    => ['nav4', ['about', 'statement']],
    'faq'      => ['nav9', ['faq']],
    'contact'  => ['nav6', []],
];

/** Concept demo sites (files in demo/), served at /<lang>/<DEMO_DIR>/<slug>, e.g. /lt/pavyzdziai/kavine. */
const DEMO_DIR = ['en' => 'examples', 'pl' => 'przyklady', 'lt' => 'pavyzdziai'];
const DEMOS = [
    'cafe'       => ['en' => 'cafe', 'pl' => 'kawiarnia', 'lt' => 'kavine'],
    'barber'     => ['en' => 'barber', 'pl' => 'barber', 'lt' => 'barberis'],
    'restaurant' => ['en' => 'restaurant', 'pl' => 'restauracja', 'lt' => 'restoranas'],
    'salon'      => ['en' => 'beauty-salon', 'pl' => 'salon-urody', 'lt' => 'grozio-salonas'],
    'gym'        => ['en' => 'gym', 'pl' => 'silownia', 'lt' => 'sporto-klubas'],
    'dental'     => ['en' => 'dental-clinic', 'pl' => 'stomatolog', 'lt' => 'odontologija'],
    'auto'       => ['en' => 'car-service', 'pl' => 'warsztat', 'lt' => 'autoservisas'],
    'arch'       => ['en' => 'architect', 'pl' => 'architekt', 'lt' => 'architektas'],
];

function languages(): array
{
    $langs = array_values(array_filter((array) config('languages', ['en']), function ($l) {
        return is_string($l) && preg_match('/^[a-z]{2}$/', $l) && is_file(APP_DIR . '/lang/' . $l . '.php');
    }));
    return $langs ?: ['en'];
}

function default_lang(): string
{
    return languages()[0];
}

function current_lang(?string $set = null): string
{
    static $lang = null;
    if ($set !== null) {
        $lang = in_array($set, languages(), true) ? $set : default_lang();
    }
    return $lang ?? default_lang();
}

/** All texts of one language (lang/xx.php), loaded once; missing keys fall back to English. */
function texts(?string $lang = null): array
{
    static $cache = [];
    $lang = $lang ?? current_lang();
    if (!isset($cache[$lang])) {
        $data = require APP_DIR . '/lang/' . $lang . '.php';
        $fallback = $lang === 'en' || !is_file(APP_DIR . '/lang/en.php') ? [] : require APP_DIR . '/lang/en.php';
        $cache[$lang] = array_replace((array) $fallback, (array) $data);
    }
    return $cache[$lang];
}

/** One text, escaped for HTML. */
function t(string $key): string
{
    $v = texts()[$key] ?? '';
    return is_string($v) ? e($v) : '';
}

/** One text that may contain simple markup such as <br> (only for texts from lang/*.php). */
function t_raw(string $key): string
{
    $v = texts()[$key] ?? '';
    return is_string($v) ? $v : '';
}

/* ---------- URLs ---------- */

/** URL path of the site folder, always with slashes at both ends ("/" or "/folder/"). */
function base_path(): string
{
    static $base = null;
    if ($base !== null) {
        return $base;
    }
    if ((string) config('base_path', '') !== '') {
        $cfg = trim((string) config('base_path'), '/');
        return $base = $cfg === '' ? '/' : '/' . $cfg . '/';
    }
    $root = realpath((string) ($_SERVER['DOCUMENT_ROOT'] ?? '')) ?: '';
    $dir = realpath(APP_DIR) ?: APP_DIR;
    $root = rtrim(str_replace('\\', '/', $root), '/');
    $dir = str_replace('\\', '/', $dir);
    if ($root !== '' && ($dir === $root || str_starts_with($dir, $root . '/'))) {
        $rel = trim(substr($dir, strlen($root)), '/');
        return $base = $rel === '' ? '/' : '/' . $rel . '/';
    }
    $d = rtrim(str_replace('\\', '/', dirname((string) ($_SERVER['SCRIPT_NAME'] ?? '/'))), '/');
    return $base = $d . '/';
}

function is_https(): bool
{
    return (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || strtolower((string) ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '')) === 'https'
        || (string) ($_SERVER['SERVER_PORT'] ?? '') === '443';
}

function request_host(): string
{
    return strtolower((string) preg_replace('/[^A-Za-z0-9.:\-\[\]]/', '', (string) ($_SERVER['HTTP_HOST'] ?? 'localhost')));
}

/** Scheme and host, e.g. https://vetro.lt (from config site_url when set). */
function site_origin(): string
{
    $url = rtrim((string) config('site_url', ''), '/');
    if ($url !== '') {
        $p = parse_url($url);
        return ($p['scheme'] ?? 'https') . '://' . ($p['host'] ?? '') . (isset($p['port']) ? ':' . $p['port'] : '');
    }
    return (is_https() ? 'https' : 'http') . '://' . request_host();
}

/** Address of a page ('home', 'privacy') in one language; $query adds parameters such as ['form' => 'ok']. */
function page_url(string $page, string $lang, array $query = [], bool $absolute = false): string
{
    $path = base_path();
    $slug = $page === 'home' ? '' : (PAGES[$page][$lang] ?? $page);
    if (config('pretty_urls', true)) {
        $path .= $lang . ($slug !== '' ? '/' . $slug : '');
    } else {
        $query = ($lang !== default_lang() ? ['lang' => $lang] : []) + ($slug !== '' ? ['page' => $page] : []) + $query;
    }
    $url = $path . ($query ? '?' . http_build_query($query) : '');
    return $absolute ? site_origin() . $url : $url;
}

function lang_url(string $lang, array $query = [], bool $absolute = false): string
{
    return page_url('home', $lang, $query, $absolute);
}

/** The x-default address for search engines: the bare domain for the home page (it sends each visitor to their language). */
function xdefault_url(string $page): string
{
    if ($page === 'home' && config('pretty_urls', true)) {
        return site_origin() . base_path();
    }
    return page_url($page, default_lang(), [], true);
}

/** Address of a concept demo site, e.g. /lt/pavyzdziai/kavine (or demo/cafe.html?l=lt without pretty URLs). */
function demo_url(string $demo, string $lang, bool $absolute = false): string
{
    $url = config('pretty_urls', true)
        ? base_path() . $lang . '/' . (DEMO_DIR[$lang] ?? DEMO_DIR['en']) . '/' . (DEMOS[$demo][$lang] ?? DEMOS[$demo]['en'] ?? $demo)
        : base_path() . 'demo/' . $demo . '.html?l=' . $lang;
    return $absolute ? site_origin() . $url : $url;
}

/** The visitor's language from the browser (Accept-Language), or the default one. */
function preferred_lang(): string
{
    $best = default_lang();
    $bestQ = 0.0;
    foreach (explode(',', (string) ($_SERVER['HTTP_ACCEPT_LANGUAGE'] ?? '')) as $part) {
        $bits = explode(';', trim($part));
        $code = strtolower(substr(trim($bits[0]), 0, 2));
        $q = 1.0;
        if (isset($bits[1]) && preg_match('/q\s*=\s*([\d.]+)/', $bits[1], $m)) {
            $q = (float) $m[1];
        }
        if ($q > $bestQ && in_array($code, languages(), true)) {
            $best = $code;
            $bestQ = $q;
        }
    }
    return $best;
}

/** A concept demo page: the static file from demo/ with its links made absolute and its language set. */
function render_demo(string $demo, string $lang): void
{
    $html = (string) @file_get_contents(APP_DIR . '/demo/' . $demo . '.html');
    $dir = base_path() . 'demo/';
    $home = lang_url($lang);
    $html = strtr($html, [
        '<html lang="en">' => '<html lang="' . e($lang) . '" data-l="' . e($lang) . '" data-home="' . e($home) . '">',
        'href="demo.css"' => 'href="' . $dir . 'demo.css?v=' . (int) @filemtime(APP_DIR . '/demo/demo.css') . '"',
        'src="demo.js"' => 'src="' . $dir . 'demo.js?v=' . (int) @filemtime(APP_DIR . '/demo/demo.js') . '"',
        'src="img/' => 'src="' . $dir . 'img/',
        'url(fonts/' => 'url(' . $dir . 'fonts/',
        'href="../favicon.svg"' => 'href="' . base_path() . 'favicon.svg"',
        'href="../#contact"' => 'href="' . e($home) . '#contact"',
        'href="../"' => 'href="' . e($home) . '"',
    ]);
    echo $html;
}

/** Address of a file in assets/, with its change time so browsers pick up new versions. */
function asset(string $path): string
{
    $file = APP_DIR . '/assets/' . $path;
    return base_path() . 'assets/' . $path . (is_file($file) ? '?v=' . filemtime($file) : '');
}

function img(string $file): string
{
    return base_path() . 'assets/img/' . $file;
}

/**
 * Works out language and page from the address. Returns ['lang', 'page', 'status' => 200],
 * a redirect (['redirect' => url, 'status' => 301]) or a 404 (['page' => '404']).
 */
function resolve_request(): array
{
    $langs = languages();
    $path = rawurldecode((string) (parse_url((string) ($_SERVER['REQUEST_URI'] ?? '/'), PHP_URL_PATH) ?: '/'));
    $base = base_path();
    $rest = str_starts_with($path . '/', $base) ? substr($path, strlen($base)) : ltrim($path, '/');
    $rest = trim((string) $rest, '/');
    $query = $_GET;
    unset($query['lang'], $query['page']);
    $notFound = ['lang' => default_lang(), 'page' => '404', 'status' => 404];

    if ($rest === 'index.php') {
        $rest = '';
    }

    // Old demo addresses (demo/cafe.html?l=lt, still in sent e-mails) → /lt/pavyzdziai/kavine.
    if (preg_match('#^demo/([a-z]+)\.html$#', $rest, $m)) {
        if (!isset(DEMOS[$m[1]])) {
            return $notFound;
        }
        $l = is_string($_GET['l'] ?? null) && in_array($_GET['l'], $langs, true) ? $_GET['l'] : preferred_lang();
        if (!config('pretty_urls', true)) {
            return ['lang' => $l, 'page' => 'demo', 'demo' => $m[1], 'status' => 200];
        }
        return ['redirect' => demo_url($m[1], $l), 'status' => 301];
    }
    // The demo folder itself (/demo) leads to the examples page in the visitor's language.
    if ($rest === 'demo') {
        return ['redirect' => page_url('examples', preferred_lang()), 'status' => 302, 'vary' => true];
    }
    $segs = $rest === '' ? [] : explode('/', $rest);
    $lang = default_lang();
    $langInPath = false;
    if ($segs && in_array($segs[0], $langs, true)) {
        $lang = array_shift($segs);
        $langInPath = true;
    }
    $slug = implode('/', $segs);

    // Concept demo sites: /lt/pavyzdziai/kavine (any language's folder or slug is sent to the right one).
    // The folder alone (/lt/pavyzdziai) is the examples page, found below with the other pages.
    if ($langInPath && count($segs) === 2 && in_array($segs[0], DEMO_DIR, true)) {
        foreach (DEMOS as $key => $slugs) {
            if (in_array($segs[1], $slugs, true) && is_file(APP_DIR . '/demo/' . $key . '.html')) {
                $want = demo_url($key, $lang);
                if ($path !== $want) {
                    return ['redirect' => $want, 'status' => 301];
                }
                return ['lang' => $lang, 'page' => 'demo', 'demo' => $key, 'status' => 200];
            }
        }
        return ['lang' => $lang, 'page' => '404', 'status' => 404];
    }

    $page = 'home';
    if ($slug !== '') {
        $page = null;
        foreach (PAGES as $name => $slugs) {
            if (in_array($slug, $slugs, true)) {
                $page = $name;
            }
        }
        if ($page === null) {
            return ['lang' => $lang, 'page' => '404', 'status' => 404];
        }
    }

    // Old style ?lang=pl&page=privacy addresses.
    $qLang = is_string($_GET['lang'] ?? null) && in_array($_GET['lang'], $langs, true) ? $_GET['lang'] : null;
    $qPage = is_string($_GET['page'] ?? null) && isset(PAGES[$_GET['page']]) ? $_GET['page'] : null;
    if (!$langInPath && $slug === '' && ($qLang !== null || $qPage !== null)) {
        $lang = $qLang ?? $lang;
        $page = $qPage ?? 'home';
        if (!config('pretty_urls', true)) {
            return ['lang' => $lang, 'page' => $page, 'status' => 200];
        }
        return ['redirect' => page_url($page, $lang, $query), 'status' => 301];
    }
    if (!config('pretty_urls', true) && ($langInPath || $slug !== '')) {
        return $notFound;
    }

    // The bare domain sends each visitor to their own language (/lt, /pl or /en).
    if (config('pretty_urls', true) && !$langInPath && $slug === '') {
        return ['redirect' => page_url('home', preferred_lang(), $query), 'status' => 302, 'vary' => true];
    }

    // One address per page: /pl/ → /pl, /lt/privatumas/ → /lt/privatumas, /pl/privacy → /pl/prywatnosc
    $canonical = page_url($page, $lang, $query);
    if ($path !== (string) parse_url($canonical, PHP_URL_PATH)) {
        return ['redirect' => $canonical, 'status' => 301];
    }
    return ['lang' => $lang, 'page' => $page, 'status' => 200];
}

/** When site_url is set: send http:// and the other host variant (www / no www) there with a 301. */
function enforce_canonical_origin(): void
{
    $site = rtrim((string) config('site_url', ''), '/');
    if ($site === '' || !in_array($_SERVER['REQUEST_METHOD'] ?? 'GET', ['GET', 'HEAD'], true)) {
        return;
    }
    $host = preg_replace('/:\d+$/', '', request_host());
    if (in_array($host, ['localhost', '127.0.0.1', '[::1]'], true)) {
        return;
    }
    $want = parse_url($site);
    $wantHost = strtolower((string) ($want['host'] ?? ''));
    $wantHttps = ($want['scheme'] ?? 'https') === 'https';
    if ($wantHost === '' || ($host === $wantHost && is_https() === $wantHttps)) {
        return;
    }
    header('Location: ' . site_origin() . (string) ($_SERVER['REQUEST_URI'] ?? '/'), true, 301);
    exit;
}

/* ---------- analytics ---------- */

/** Analytics IDs from config that look valid; empty array = no analytics, no consent banner. */
function analytics(): array
{
    $patterns = ['ga4' => '/^G-[A-Z0-9]{4,20}$/', 'gtm' => '/^GTM-[A-Z0-9]{4,12}$/', 'clarity' => '/^[a-z0-9]{6,20}$/i'];
    $out = [];
    foreach ($patterns as $key => $re) {
        $id = trim((string) config('analytics.' . $key, ''));
        if ($id !== '' && preg_match($re, $id)) {
            $out[$key] = $id;
        }
    }
    return $out;
}

/** Tool names for the consent text, e.g. "Google Analytics and Microsoft Clarity". */
function analytics_names(): string
{
    $names = array_values(array_intersect_key(
        ['ga4' => 'Google Analytics', 'gtm' => 'Google Tag Manager', 'clarity' => 'Microsoft Clarity'],
        analytics()
    ));
    if (count($names) < 2) {
        return $names[0] ?? '';
    }
    $last = array_pop($names);
    return implode(', ', $names) . ' ' . (texts()['and_'] ?? 'and') . ' ' . $last;
}

/* ---------- storage, form token ---------- */

/** storage/ (or a folder inside it), created when missing; null when the server does not allow writing. */
function storage_dir(string $sub = ''): ?string
{
    $dir = APP_DIR . '/storage' . ($sub !== '' ? '/' . $sub : '');
    if (!is_dir($dir) && !@mkdir($dir, 0750, true) && !is_dir($dir)) {
        return null;
    }
    return is_writable($dir) ? $dir : null;
}

/** Random key kept in storage/secret.key, created on first use. */
function app_secret(): string
{
    static $secret = null;
    if ($secret !== null) {
        return $secret;
    }
    $dir = storage_dir();
    $file = $dir !== null ? $dir . '/secret.key' : null;
    if ($file !== null && is_file($file)) {
        $secret = trim((string) file_get_contents($file));
    }
    if (!$secret && $file !== null) {
        $secret = bin2hex(random_bytes(32));
        @file_put_contents($file, $secret, LOCK_EX);
        @chmod($file, 0640);
    }
    return $secret ?: hash('sha256', APP_DIR . '|' . php_uname() . '|' . (string) @filemtime(__FILE__));
}

/** Signed timestamp put into the contact form, checked by contact.php. */
function form_token(): string
{
    $ts = (string) time();
    return $ts . '.' . hash_hmac('sha256', 'contact|' . $ts, app_secret());
}

/** 'ok', 'fast' (sent within 2 s of loading: a bot), 'expired' or 'bad'. */
function check_form_token(string $token): string
{
    if (!preg_match('/^(\d{9,11})\.([a-f0-9]{64})$/', $token, $m)) {
        return 'bad';
    }
    if (!hash_equals(hash_hmac('sha256', 'contact|' . $m[1], app_secret()), $m[2])) {
        return 'bad';
    }
    $age = time() - (int) $m[1];
    if ($age < 2) {
        return 'fast';
    }
    return $age > 3 * 86400 ? 'expired' : 'ok';
}

/** Deletes saved messages older than keep_messages_months (checked at most once a day). */
function prune_messages(bool $force = false): void
{
    $dir = storage_dir('messages');
    $months = (int) config('keep_messages_months', 12);
    if ($dir === null || $months <= 0) {
        return;
    }
    $stamp = $dir . '/.pruned';
    if (!$force && is_file($stamp) && time() - (int) filemtime($stamp) < 86400) {
        return;
    }
    @touch($stamp);
    $limit = (int) date('Y') * 12 + (int) date('n') - $months;
    foreach (glob($dir . '/*.jsonl') ?: [] as $file) {
        if (preg_match('/(\d{4})-(\d{2})\.jsonl$/', $file, $m) && (int) $m[1] * 12 + (int) $m[2] <= $limit) {
            @unlink($file);
        }
    }
}

/* ---------- output ---------- */

function content_security_policy(): string
{
    // 'inline-speculation-rules' lets the page's own list of links to load ahead (layout.php) run; nothing else inline
    $script = ["'self'", "'inline-speculation-rules'"];
    $connect = ["'self'"];
    $imgs = ["'self'", 'data:'];
    $a = analytics();
    if (isset($a['ga4']) || isset($a['gtm'])) {
        $script[] = 'https://www.googletagmanager.com';
        $connect = array_merge($connect, ['https://*.google-analytics.com', 'https://*.analytics.google.com', 'https://*.googletagmanager.com']);
        $imgs = array_merge($imgs, ['https://*.google-analytics.com', 'https://*.googletagmanager.com']);
    }
    if (isset($a['clarity'])) {
        $script = array_merge($script, ['https://www.clarity.ms', 'https://*.clarity.ms']);
        $connect = array_merge($connect, ['https://*.clarity.ms', 'https://c.bing.com']);
        $imgs = array_merge($imgs, ['https://*.clarity.ms', 'https://c.bing.com']);
    }
    return "default-src 'self'; script-src " . implode(' ', $script) . "; style-src 'self' 'unsafe-inline'; font-src 'self'; "
        . 'img-src ' . implode(' ', $imgs) . '; connect-src ' . implode(' ', $connect) . "; frame-ancestors 'self'; "
        . "base-uri 'self'; form-action 'self'; object-src 'none'";
}

function send_page_headers(): void
{
    header('Content-Type: text/html; charset=UTF-8');
    header('Cache-Control: no-cache');
    header('X-Content-Type-Options: nosniff');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('X-Frame-Options: SAMEORIGIN');
    header('Permissions-Policy: camera=(), microphone=(), geolocation=(), interest-cohort=()');
    header('Content-Security-Policy: ' . content_security_policy());
    if (is_https()) {
        header('Strict-Transport-Security: max-age=31536000');
    }
}

/** JSON that is safe inside a <script> block. */
function json_for_script(mixed $data): string
{
    return (string) json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP);
}

function tel_href(string $phone): string
{
    return 'tel:' . preg_replace('/[^\d+]/', '', $phone);
}

/** WhatsApp chat link for the phone number in config.php, with a first message already typed. */
function wa_href(string $phone, string $text = ''): string
{
    $url = 'https://wa.me/' . preg_replace('/\D/', '', $phone);
    return $text === '' ? $url : $url . '?text=' . rawurlencode($text);
}
