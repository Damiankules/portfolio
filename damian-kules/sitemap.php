<?php
declare(strict_types=1);

// sitemap.xml for search engines: one entry per language, each listing the others.
require __DIR__ . '/inc/bootstrap.php';

$changed = 0;
foreach (array_merge(glob(APP_DIR . '/lang/*.php') ?: [], glob(APP_DIR . '/templates/*/*.php') ?: [], glob(APP_DIR . '/templates/*.php') ?: [], [APP_DIR . '/config.php']) as $file) {
    $changed = max($changed, (int) filemtime($file));
}

header('Content-Type: application/xml; charset=UTF-8');
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">' . "\n";
foreach (array_merge(['home'], array_keys(PAGES)) as $page) {
    foreach (languages() as $lang) {
        echo "  <url>\n    <loc>" . e(page_url($page, $lang, [], true)) . "</loc>\n";
        echo '    <lastmod>' . date('Y-m-d', $changed ?: time()) . "</lastmod>\n";
        foreach (languages() as $alt) {
            echo '    <xhtml:link rel="alternate" hreflang="' . e($alt) . '" href="' . e(page_url($page, $alt, [], true)) . "\"/>\n";
        }
        echo '    <xhtml:link rel="alternate" hreflang="x-default" href="' . e(page_url($page, default_lang(), [], true)) . "\"/>\n";
        echo "  </url>\n";
    }
}
echo "</urlset>\n";
