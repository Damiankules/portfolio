<?php
declare(strict_types=1);

// Sends the contact-form e-mail: through SMTP when smtp.host is set (config.php / .env),
// otherwise with PHP mail(). Problems are written to storage/mail-errors.log (never passwords).

function mail_log(string $line): void
{
    if (($dir = storage_dir()) !== null) {
        @file_put_contents($dir . '/mail-errors.log', date('c') . ' ' . $line . "\n", FILE_APPEND | LOCK_EX);
    }
}

function mail_header_text(string $s): string
{
    $s = trim((string) preg_replace('/[\r\n\t]+/', ' ', $s));
    if (preg_match('/[^\x20-\x7E]/', $s) && function_exists('mb_encode_mimeheader')) {
        return mb_encode_mimeheader($s, 'UTF-8', 'B', "\r\n");
    }
    return $s;
}

/** Plain-text e-mail. $replyTo is used only when it is a valid address. */
function send_mail(string $to, string $subject, string $body, string $from, string $fromName, string $replyTo = ''): bool
{
    $headers = [
        'MIME-Version: 1.0',
        'Content-Type: text/plain; charset=UTF-8',
        'Content-Transfer-Encoding: 8bit',
        'From: ' . mail_header_text($fromName) . ' <' . $from . '>',
    ];
    if ($replyTo !== '' && filter_var($replyTo, FILTER_VALIDATE_EMAIL) !== false) {
        $headers[] = 'Reply-To: ' . $replyTo;
    }
    $subject = mail_header_text($subject);
    $body = str_replace(["\r\n", "\r"], "\n", $body);

    if ((string) config('smtp.host', '') !== '') {
        return smtp_send($to, $subject, $body, $from, $headers);
    }
    if (!function_exists('mail')) {
        mail_log('mail() is not available on this server');
        return false;
    }
    $h = implode("\r\n", $headers);
    $ok = @mail($to, $subject, $body, $h, '-f' . $from) || @mail($to, $subject, $body, $h);
    if (!$ok) {
        mail_log('mail() failed');
    }
    return $ok;
}

function smtp_send(string $to, string $subject, string $body, string $from, array $headers): bool
{
    $host = (string) config('smtp.host');
    $port = (int) config('smtp.port', 587);
    $secure = strtolower((string) config('smtp.secure', 'tls'));
    $ssl = ['verify_peer' => true, 'verify_peer_name' => true, 'peer_name' => $host, 'SNI_enabled' => true];
    if ((string) config('smtp.cafile', '') !== '') {
        $ssl['cafile'] = (string) config('smtp.cafile');
    }
    $remote = ($secure === 'ssl' ? 'ssl://' : 'tcp://') . $host . ':' . $port;
    $fp = @stream_socket_client($remote, $errno, $errstr, 15, STREAM_CLIENT_CONNECT, stream_context_create(['ssl' => $ssl]));
    if ($fp === false) {
        mail_log("SMTP connect to {$remote} failed: {$errstr}");
        return false;
    }
    stream_set_timeout($fp, 15);

    $read = function () use ($fp): array {
        $code = 0;
        $text = '';
        while (($line = fgets($fp, 2048)) !== false) {
            $text .= $line;
            $code = (int) substr($line, 0, 3);
            if (strlen($line) < 4 || $line[3] !== '-') {
                break;
            }
        }
        return [$code, trim($text)];
    };
    $step = function (string $command, array $ok, string $label) use ($fp, $read): bool {
        fwrite($fp, $command . "\r\n");
        [$code, $text] = $read();
        if (!in_array($code, $ok, true)) {
            mail_log("SMTP {$label} refused: {$code} " . substr($text, 0, 200));
            return false;
        }
        return true;
    };

    $ok = false;
    $helo = preg_replace('/[^A-Za-z0-9.\-]/', '', (string) ($_SERVER['SERVER_NAME'] ?? '')) ?: 'localhost';
    do {
        [$code, $text] = $read();
        if ($code !== 220) {
            mail_log('SMTP greeting: ' . $code . ' ' . substr($text, 0, 200));
            break;
        }
        if (!$step("EHLO {$helo}", [250], 'EHLO')) {
            break;
        }
        if ($secure === 'tls') {
            if (!$step('STARTTLS', [220], 'STARTTLS')) {
                break;
            }
            $method = STREAM_CRYPTO_METHOD_TLSv1_2_CLIENT | (defined('STREAM_CRYPTO_METHOD_TLSv1_3_CLIENT') ? STREAM_CRYPTO_METHOD_TLSv1_3_CLIENT : 0);
            if (!@stream_socket_enable_crypto($fp, true, $method)) {
                mail_log('SMTP TLS handshake failed (check SMTP_HOST and the certificate)');
                break;
            }
            if (!$step("EHLO {$helo}", [250], 'EHLO after STARTTLS')) {
                break;
            }
        }
        $user = (string) config('smtp.user', '');
        if ($user !== '' && !($step('AUTH LOGIN', [334], 'AUTH')
            && $step(base64_encode($user), [334], 'AUTH user')
            && $step(base64_encode((string) config('smtp.pass', '')), [235], 'AUTH password'))) {
            break;
        }
        if (!$step("MAIL FROM:<{$from}>", [250], 'MAIL FROM') || !$step("RCPT TO:<{$to}>", [250, 251], 'RCPT TO') || !$step('DATA', [354], 'DATA')) {
            break;
        }
        $domain = substr((string) strrchr($from, '@'), 1) ?: 'localhost';
        $head = array_merge([
            'Date: ' . date('r'),
            'Message-ID: <' . bin2hex(random_bytes(12)) . '@' . $domain . '>',
            'To: <' . $to . '>',
            'Subject: ' . $subject,
        ], $headers);
        $lines = array_map(fn(string $l): string => ($l !== '' && $l[0] === '.') ? '.' . $l : $l, explode("\n", $body));
        $ok = $step(implode("\r\n", $head) . "\r\n\r\n" . implode("\r\n", $lines) . "\r\n.", [250], 'message');
        $step('QUIT', [221], 'QUIT');
    } while (false);
    fclose($fp);
    return $ok;
}
