<?php
// Site settings. After uploading, this is usually the only file you need to change.
return [
    'name'  => 'Damian Kules',
    'email' => 'damiankules7@gmail.com',   // shown on the page; contact form messages are sent here
    'phone' => '+370 600 686 22',          // shown on the page exactly like this

    // Full address of the site without a slash at the end, e.g. 'https://damiankules.lt'.
    // Used for canonical links, the sitemap and link previews. Empty = taken from the request.
    'site_url' => '',

    // Languages. The first one is the default and lives at the main address (/).
    'languages' => ['en', 'pl', 'lt'],

    // true: languages at /pl/ and /lt/ (needs the .htaccess file, works on Apache and LiteSpeed).
    // false: languages at ?lang=pl and ?lang=lt (works on any server).
    'pretty_urls' => true,

    // Only if links or images break because the site sits in a sub-folder, e.g. '/portfolio/'.
    'base_path' => '',

    // Time zone of the footer clock and of the dates in saved messages.
    'timezone' => 'Europe/Vilnius',

    // Contact form.
    'mail' => [
        'enabled' => true,                       // send every message by e-mail (PHP mail())
        'from'    => '',                         // e.g. 'strona@damiankules.lt'; empty = no-reply@<your domain>
        'subject' => 'Nowa wiadomość ze strony', // subject of the e-mails you receive
    ],
    // Also keep every message in storage/messages/ (a backup in case an e-mail does not arrive).
    'save_messages' => true,
    // Seconds one visitor has to wait between two messages.
    'rate_limit_seconds' => 60,
];
