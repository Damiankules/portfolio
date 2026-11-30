<?php
declare(strict_types=1);

require __DIR__ . '/inc/bootstrap.php';

enforce_canonical_origin();

$route = resolve_request();
if (isset($route['redirect'])) {
    header('Location: ' . $route['redirect'], true, $route['status']);
    exit;
}

$lang = current_lang($route['lang']);
$page = $route['page'];               // 'home', 'privacy' or '404'
http_response_code($route['status']);
send_page_headers();
prune_messages();

// Result of a contact form sent without JavaScript (contact.php sends the visitor back with ?form=...).
$formCode = is_string($_GET['form'] ?? null) ? $_GET['form'] : '';
$formKeys = ['ok' => 'f_ok', 'invalid' => 'f_invalid', 'wait' => 'f_wait', 'expired' => 'f_expired', 'error' => 'f_err'];
$formMessage = isset($formKeys[$formCode]) ? str_replace('{email}', (string) config('email'), (string) (texts()[$formKeys[$formCode]] ?? '')) : '';

require APP_DIR . '/templates/layout.php';
