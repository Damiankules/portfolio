<?php
// Facts the privacy policy is built from. Change $pvUpdated whenever you change the policy texts.
$pvUpdated = '2026-11-30';
$pvLegal = array_filter([
    (string) config('legal.name', config('name')),
    (string) config('legal.business_id', ''),
    (string) config('legal.vat_id', ''),
    (string) config('legal.address', ''),
]);
$pvEmail = (string) config('email');
$pvPhone = (string) config('phone');
$pvMonths = (int) config('keep_messages_months', 12);
$pvTools = analytics();
$pvGoogle = isset($pvTools['ga4']) || isset($pvTools['gtm']);
// Gmail is named when the shown address or the address that receives the form is a Gmail one.
$pvGmail = (bool) preg_match('/@(gmail|googlemail)\.com$/i', $pvEmail . ' ' . (string) config('mail.to', ''));
$pvMail = '<a href="mailto:' . e($pvEmail) . '">' . e($pvEmail) . '</a>';
$pvTel = '<a href="' . e(tel_href($pvPhone)) . '">' . e($pvPhone) . '</a>';
// Cookies set by the analytics tools: [name, provider, purpose key, lifetime key]
$pvCookies = [];
if (isset($pvTools['ga4'])) {
    $pvCookies[] = ['_ga', 'Google', 'ga', 'y2'];
    $pvCookies[] = ['_ga_' . substr($pvTools['ga4'], 2), 'Google', 'ga_s', 'y2'];
}
if (isset($pvTools['clarity'])) {
    $pvCookies[] = ['_clck', 'Microsoft', 'clck', 'y1'];
    $pvCookies[] = ['_clsk', 'Microsoft', 'clsk', 'd1'];
    $pvCookies[] = ['CLID', 'Microsoft (clarity.ms)', 'clid', 'y1'];
    $pvCookies[] = ['MUID', 'Microsoft (bing.com)', 'muid', 'y1'];
}
