<?php
declare(strict_types=1);

// Receives the contact form. Answers JSON to the page's script, or sends the visitor
// back to the page (?form=ok#contact) when the browser has no JavaScript.

require __DIR__ . '/inc/bootstrap.php';

$lang = current_lang(is_string($_POST['lang'] ?? null) ? $_POST['lang'] : default_lang());
$wantsJson = str_contains((string) ($_SERVER['HTTP_ACCEPT'] ?? ''), 'application/json');

function finish(string $code, int $status): never
{
    global $lang, $wantsJson;
    $keys = ['ok' => 'f_ok', 'invalid' => 'f_invalid', 'wait' => 'f_wait', 'expired' => 'f_expired', 'error' => 'f_err'];
    if ($wantsJson) {
        http_response_code($status);
        header('Content-Type: application/json; charset=UTF-8');
        header('Cache-Control: no-store');
        $msg = str_replace('{email}', (string) config('email'), (string) (texts()[$keys[$code]] ?? ''));
        echo json_encode(['ok' => $code === 'ok', 'code' => $code, 'message' => $msg], JSON_UNESCAPED_UNICODE);
        exit;
    }
    header('Location: ' . lang_url($lang, ['form' => $code]) . '#contact', true, 303);
    exit;
}

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    header('Location: ' . lang_url($lang) . '#contact', true, 303);
    exit;
}

/** Text from the form: trimmed, without control characters, cut to $max characters. */
function field(string $name, int $max): string
{
    $v = is_string($_POST[$name] ?? null) ? $_POST[$name] : '';
    $v = preg_replace('/[^\P{C}\n\t]/u', '', str_replace("\r\n", "\n", $v)) ?? '';
    $v = trim($v);
    return function_exists('mb_substr') ? mb_substr($v, 0, $max, 'UTF-8') : substr($v, 0, $max);
}

function text_length(string $s): int
{
    return function_exists('mb_strlen') ? mb_strlen($s, 'UTF-8') : strlen($s);
}

// 1. Bots: the hidden "website" field is filled in, or the form came back too fast. Pretend it worked.
$token = check_form_token(is_string($_POST['token'] ?? null) ? $_POST['token'] : '');
if (field('website', 200) !== '' || $token === 'fast') {
    finish('ok', 200);
}
if ($token === 'expired') {
    finish('expired', 400);
}
if ($token !== 'ok') {
    finish('error', 400);
}

// 2. Fields.
$name = preg_replace('/\s+/', ' ', field('name', 80)) ?? '';
$business = preg_replace('/\s+/', ' ', field('business', 120)) ?? '';
$contact = preg_replace('/\s+/', ' ', field('contact', 120)) ?? '';
$message = field('message', 3000);
$isEmail = filter_var($contact, FILTER_VALIDATE_EMAIL) !== false;
$isPhone = (bool) preg_match('/^\+?[\d\s().\-]{6,24}$/', $contact) && preg_match_all('/\d/', $contact) >= 6;
if (text_length($name) < 2 || (!$isEmail && !$isPhone) || text_length($message) < 5) {
    finish('invalid', 422);
}

// 3. One message per visitor per minute (the IP is stored only as a keyed hash).
function rate_limited(int $seconds): bool
{
    $dir = storage_dir();
    if ($dir === null || $seconds <= 0) {
        return false;
    }
    $fh = @fopen($dir . '/ratelimit.json', 'c+');
    if ($fh === false) {
        return false;
    }
    flock($fh, LOCK_EX);
    $data = json_decode((string) stream_get_contents($fh), true);
    $data = is_array($data) ? $data : [];
    $now = time();
    $data = array_filter($data, fn($t) => is_int($t) && $now - $t < 86400);
    $key = substr(hash_hmac('sha256', (string) ($_SERVER['REMOTE_ADDR'] ?? ''), app_secret()), 0, 32);
    $limited = isset($data[$key]) && $now - $data[$key] < $seconds;
    if (!$limited) {
        $data[$key] = $now;
        ftruncate($fh, 0);
        rewind($fh);
        fwrite($fh, (string) json_encode($data));
    }
    flock($fh, LOCK_UN);
    fclose($fh);
    return $limited;
}
if (rate_limited((int) config('rate_limit_seconds', 60))) {
    finish('wait', 429);
}

// 4. Keep a copy, then e-mail it.
$entry = [
    'date' => date('c'),
    'lang' => $lang,
    'name' => $name,
    'business' => $business,
    'contact' => $contact,
    'message' => $message,
];
$saved = false;
if (config('save_messages', true) && ($dir = storage_dir('messages')) !== null) {
    $saved = @file_put_contents(
        $dir . '/' . date('Y-m') . '.jsonl',
        json_encode($entry, JSON_UNESCAPED_UNICODE) . "\n",
        FILE_APPEND | LOCK_EX
    ) !== false;
}

function send_contact_mail(array $m, bool $replyToVisitor): bool
{
    if (!config('mail.enabled', true) || !function_exists('mail')) {
        return false;
    }
    $to = (string) config('email');
    $host = strtolower((string) preg_replace('/:\d+$/', '', (string) ($_SERVER['HTTP_HOST'] ?? 'localhost')));
    $host = preg_replace('/^www\./', '', preg_replace('/[^a-z0-9.\-]/', '', $host) ?? '') ?: 'localhost';
    $from = (string) config('mail.from', '');
    if (filter_var($from, FILTER_VALIDATE_EMAIL) === false) {
        $from = 'no-reply@' . $host;
    }
    $oneLine = fn(string $s): string => trim((string) preg_replace('/[\r\n\t]+/', ' ', $s));
    $encode = fn(string $s): string => function_exists('mb_encode_mimeheader') ? mb_encode_mimeheader($s, 'UTF-8', 'B', "\r\n") : $s;

    $subject = $oneLine((string) config('mail.subject', 'Nowa wiadomość ze strony') . ': ' . $m['name']);
    $body = "Imię: {$m['name']}\n"
        . 'Firma: ' . ($m['business'] !== '' ? $m['business'] : '-') . "\n"
        . "Kontakt: {$m['contact']}\n"
        . 'Język strony: ' . strtoupper($m['lang']) . "\n"
        . 'Data: ' . date('d.m.Y H:i', strtotime($m['date'])) . "\n\n"
        . "Wiadomość:\n{$m['message']}\n";
    $headers = [
        'MIME-Version: 1.0',
        'Content-Type: text/plain; charset=UTF-8',
        'Content-Transfer-Encoding: 8bit',
        'From: ' . $encode($oneLine((string) config('name') . ' · strona')) . ' <' . $from . '>',
    ];
    if ($replyToVisitor) {
        $headers[] = 'Reply-To: ' . $m['contact'];
    }
    $headerText = implode("\r\n", $headers);
    $ok = @mail($to, $encode($subject), $body, $headerText, '-f' . $from);
    return $ok ?: @mail($to, $encode($subject), $body, $headerText);
}

$mailed = send_contact_mail($entry, $isEmail);
if (!$mailed && ($dir = storage_dir()) !== null) {
    @file_put_contents($dir . '/mail-errors.log', date('c') . " mail() failed, message kept in storage/messages\n", FILE_APPEND | LOCK_EX);
}
finish($mailed || $saved ? 'ok' : 'error', $mailed || $saved ? 200 : 500);
