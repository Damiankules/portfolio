<?php
// Site settings. Values written as env('NAME', ...) can also be set in the .env file
// (copy .env.example to .env). Passwords belong only in .env, never in this file.
return [
    'brand' => 'Vetro',                    // studio name: logo, footer, page titles (the domain is vetro.lt)
    'name'  => 'Damian Kules',             // the person behind it: shown next to the brand
    'email' => 'info@vetro.lt',            // shown on the page (mailbox at Hostinger)
    'phone' => '+370 600 686 22',          // shown on the page exactly like this

    // Full address of the site without a slash at the end, e.g. 'https://vetro.lt'.
    // Set it once HTTPS works: every visit to http:// or to the other variant (www / no www)
    // is then sent to this address with a 301 redirect. Empty = no redirects.
    'site_url' => env('SITE_URL', ''),

    // Languages. The first one is the default and lives at the main address (/).
    'languages' => ['en', 'pl', 'lt'],

    // true: languages at /en, /pl and /lt, demos at /lt/pavyzdziai/kavine (needs .htaccess: Apache, LiteSpeed).
    // false: languages at ?lang=pl and ?lang=lt (works on any server).
    'pretty_urls' => true,

    // Only if links or images break because the site sits in a sub-folder, e.g. '/portfolio/'.
    'base_path' => '',

    // Time zone of the footer clock and of the dates in saved messages.
    'timezone' => 'Europe/Vilnius',

    // Who runs the site (shown in the footer and in the privacy policy). Fill in what applies, e.g.
    // 'business_id' => 'Individualios veiklos pažyma Nr. 1234567' or 'NIP 1234567890'.
    'legal' => [
        'name'        => 'Damian Kules',
        'business_id' => env('LEGAL_BUSINESS_ID', ''),
        'vat_id'      => env('LEGAL_VAT_ID', ''),
        'address'     => env('LEGAL_ADDRESS', ''),
    ],

    // Contact form.
    'mail' => [
        'enabled' => true,                                 // send every message by e-mail
        'from'    => env('MAIL_FROM', ''),                 // e.g. 'strona@vetro.lt'; empty = no-reply@<your domain>
        'subject' => 'Nowa wiadomość ze strony',           // subject of the e-mails you receive
        'to'      => env('MAIL_TO', 'damiankules7@gmail.com'), // where contact form messages are delivered
    ],
    // SMTP (better delivery than PHP mail()). Empty host = PHP mail(). Set these in .env.
    'smtp' => [
        'host'   => env('SMTP_HOST', ''),
        'port'   => (int) env('SMTP_PORT', '587'),
        'secure' => env('SMTP_SECURE', 'tls'),             // 'tls' (port 587), 'ssl' (port 465) or 'none'
        'user'   => env('SMTP_USER', ''),
        'pass'   => env('SMTP_PASS', ''),
        'cafile' => env('SMTP_CAFILE', ''),                // only for a server with its own certificate authority
    ],
    // Keep a copy of every message in storage/messages/ (a backup in case an e-mail does not arrive).
    'save_messages' => true,
    // Copies older than this are deleted automatically (the privacy policy states the same period).
    'keep_messages_months' => 12,
    // Seconds one visitor has to wait between two messages.
    'rate_limit_seconds' => 60,

    // Analytics. Empty = off. When any is set, visitors get a consent banner first and nothing
    // is loaded until they press "Accept" (GDPR). IDs look like G-XXXXXXX, GTM-XXXXXX, abcd1234ef.
    'analytics' => [
        'ga4'     => env('GA4_ID', ''),
        'gtm'     => env('GTM_ID', ''),
        'clarity' => env('CLARITY_ID', ''),
    ],
    // Site ownership codes for Google Search Console and Bing Webmaster Tools (the content="…" part only).
    'verification' => [
        'google' => env('GOOGLE_SITE_VERIFICATION', ''),
        'bing'   => env('BING_SITE_VERIFICATION', ''),
    ],
];
