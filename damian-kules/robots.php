<?php
declare(strict_types=1);

// robots.txt: everything may be indexed; points search engines to the sitemap.
require __DIR__ . '/inc/bootstrap.php';

header('Content-Type: text/plain; charset=UTF-8');
$sitemap = site_origin() . base_path() . (config('pretty_urls', true) ? 'sitemap.xml' : 'sitemap.php');
echo "User-agent: *\nAllow: /\nDisallow: /contact.php\n\nSitemap: {$sitemap}\n";
