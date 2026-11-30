<?php
declare(strict_types=1);

// Shared setup for every PHP entry point: settings, language, URLs, escaping, form tokens.

define('APP_DIR', dirname(__DIR__));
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

/* ---------- languages ---------- */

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

/** All texts of one language (lang/xx.php), loaded once. */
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
    $cfg = trim((string) config('base_path', ''), '/');
    if ((string) config('base_path', '') !== '') {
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

/** Scheme and host, e.g. https://damiankules.lt (from config site_url when set). */
function site_origin(): string
{
    $url = rtrim((string) config('site_url', ''), '/');
    if ($url !== '') {
        $p = parse_url($url);
        return ($p['scheme'] ?? 'https') . '://' . ($p['host'] ?? '') . (isset($p['port']) ? ':' . $p['port'] : '');
    }
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https')
        || (($_SERVER['SERVER_PORT'] ?? '') === '443');
    $host = preg_replace('/[^A-Za-z0-9.:\-\[\]]/', '', (string) ($_SERVER['HTTP_HOST'] ?? 'localhost'));
    return ($https ? 'https' : 'http') . '://' . $host;
}

/** Address of the home page in one language; $query adds parameters such as ['form' => 'ok']. */
function lang_url(string $lang, array $query = [], bool $absolute = false): string
{
    $path = base_path();
    if ($lang !== default_lang()) {
        if (config('pretty_urls', true)) {
            $path .= $lang . '/';
        } else {
            $query = ['lang' => $lang] + $query;
        }
    }
    $url = $path . ($query ? '?' . http_build_query($query) : '');
    return $absolute ? site_origin() . $url : $url;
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
 * Works out the language from the address. Returns ['lang' => 'pl', 'status' => 200]
 * or a redirect (['redirect' => '/pl/', 'status' => 301]) or a 404.
 */
function resolve_request(): array
{
    $langs = languages();
    $path = rawurldecode((string) (parse_url((string) ($_SERVER['REQUEST_URI'] ?? '/'), PHP_URL_PATH) ?: '/'));
    $base = base_path();
    $rest = str_starts_with($path . '/', $base) ? substr($path, strlen($base)) : ltrim($path, '/');
    $rest = $rest === false ? '' : trim($rest, '/');
    $query = $_GET;
    unset($query['lang']);
    $q = is_string($_GET['lang'] ?? null) ? $_GET['lang'] : '';

    if ($rest === '' || $rest === 'index.php') {
        if ($q !== '' && in_array($q, $langs, true)) {
            if (config('pretty_urls', true) || $q === default_lang()) {
                return ['redirect' => lang_url($q, $query), 'status' => 301];
            }
            return ['lang' => $q, 'status' => 200];
        }
        if ($rest === 'index.php') {
            return ['redirect' => lang_url(default_lang(), $query), 'status' => 301];
        }
        return ['lang' => default_lang(), 'status' => 200];
    }
    if (in_array($rest, $langs, true)) {
        if ($rest === default_lang() || !config('pretty_urls', true) || !str_ends_with($path, '/')) {
            return ['redirect' => lang_url($rest, $query), 'status' => 301];
        }
        return ['lang' => $rest, 'status' => 200];
    }
    return ['lang' => default_lang(), 'status' => 404];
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

/* ---------- output ---------- */

function send_page_headers(): void
{
    header('Content-Type: text/html; charset=UTF-8');
    header('Cache-Control: no-cache');
    header('X-Content-Type-Options: nosniff');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('X-Frame-Options: SAMEORIGIN');
    header('Permissions-Policy: camera=(), microphone=(), geolocation=()');
    header("Content-Security-Policy: default-src 'self'; script-src 'self' https://unpkg.com; "
        . "style-src 'self' 'unsafe-inline' https://fonts.googleapis.com; font-src 'self' https://fonts.gstatic.com; "
        . "img-src 'self' data:; connect-src 'self'; frame-ancestors 'self'; base-uri 'self'; form-action 'self'; object-src 'none'");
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
