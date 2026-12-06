<?php
/** Whole page. Set by index.php: $lang, $page ('home', 'privacy' or '404'), $formMessage, $formCode. */
$tx = texts();
$locales = ['en' => 'en_GB', 'pl' => 'pl_PL', 'lt' => 'lt_LT'];
$ogImage = site_origin() . img('og.jpg');
$indexable = $page !== '404';
$url = $indexable ? page_url($page, $lang, [], true) : '';
$title = match ($page) {
    'privacy' => t('privacy') . ' · ' . e(config('brand', config('name'))),
    '404' => t('nf_t') . ' · ' . e(config('brand', config('name'))),
    default => t('meta_title'),
};
$description = $page === 'privacy' ? t('pv_desc') : t('meta_desc');
$verify = array_filter([
    'google-site-verification' => (string) config('verification.google', ''),
    'msvalidate.01' => (string) config('verification.bing', ''),
], fn($v) => $v !== '' && preg_match('/^[A-Za-z0-9_\-]{8,120}$/', $v));
$jsonLd = [
    '@context' => 'https://schema.org',
    '@type' => 'ProfessionalService',
    'name' => config('brand', config('name')),
    'founder' => ['@type' => 'Person', 'name' => config('name')],
    'description' => $tx['meta_desc'] ?? '',
    'url' => lang_url($lang, [], true),
    'image' => $ogImage,
    'email' => config('email'),
    'telephone' => preg_replace('/[^\d+]/', '', (string) config('phone')),
    'address' => ['@type' => 'PostalAddress', 'addressCountry' => 'LT'],
    'areaServed' => 'Worldwide',
    'knowsLanguage' => languages(),
];
$fonts = ['mona-sans-latin-800-normal.woff2', 'mona-sans-latin-400-normal.woff2'];
?>
<!doctype html>
<html lang="<?= e($lang) ?>">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title><?= $title ?></title>
<?php if (!$indexable): ?>
<meta name="robots" content="noindex">
<?php else: ?>
<meta name="description" content="<?= $description ?>">
<link rel="canonical" href="<?= e($url) ?>">
<?php foreach (languages() as $l): ?>
<link rel="alternate" hreflang="<?= e($l) ?>" href="<?= e(page_url($page, $l, [], true)) ?>">
<?php endforeach; ?>
<link rel="alternate" hreflang="x-default" href="<?= e(page_url($page, default_lang(), [], true)) ?>">
<meta property="og:type" content="website">
<meta property="og:site_name" content="<?= e(config('brand', config('name'))) ?>">
<meta property="og:title" content="<?= $title ?>">
<meta property="og:description" content="<?= $description ?>">
<meta property="og:url" content="<?= e($url) ?>">
<meta property="og:image" content="<?= e($ogImage) ?>">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:locale" content="<?= e($locales[$lang] ?? $lang) ?>">
<meta name="twitter:card" content="summary_large_image">
<?php endif; ?>
<?php foreach ($verify as $name => $value): ?>
<meta name="<?= e($name) ?>" content="<?= e($value) ?>">
<?php endforeach; ?>
<meta name="theme-color" content="#F4F3EF">
<link rel="icon" href="<?= e(base_path()) ?>favicon.svg" type="image/svg+xml">
<?php foreach ($fonts as $font): ?>
<link rel="preload" href="<?= e(base_path() . 'assets/fonts/' . $font) ?>" as="font" type="font/woff2" crossorigin>
<?php endforeach; ?>
<link rel="stylesheet" href="<?= e(asset('css/style.css')) ?>">
<?php if ($page === 'home'): ?>
<script type="application/ld+json"><?= json_for_script($jsonLd) ?></script>
<?php endif; ?>
</head>
<body class="page-<?= e($page) ?>">
<a class="skip" href="<?= $page === 'home' ? '#heroH1' : '#doc' ?>"><?= t('skip') ?></a>
<?php require APP_DIR . '/templates/partials/header.php'; ?>

<?php if ($page === '404'): ?>
<main id="top">
  <section class="notfound">
    <div class="wrap" id="doc" tabindex="-1">
      <span class="lbl">404</span>
      <h1><?= t('nf_t') ?></h1>
      <p><?= t('nf_p') ?></p>
      <p style="margin-top:20px"><a class="btn" href="<?= e(lang_url($lang)) ?>"><span><?= t('nf_b') ?></span><span class="ar" aria-hidden="true"><svg viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M3.5 8.5l5-5M4.5 3.5h4v4"/></svg></span></a></p>
    </div>
  </section>
</main>
<?php elseif ($page === 'privacy'): ?>
<main id="top">
  <article class="doc">
    <div class="wrap" id="doc" tabindex="-1">
      <?php require APP_DIR . '/templates/privacy/' . (is_file(APP_DIR . '/templates/privacy/' . $lang . '.php') ? $lang : 'en') . '.php'; ?>
    </div>
  </article>
</main>
<?php else: ?>
<?php require APP_DIR . '/templates/partials/menu.php'; ?>

<main id="top">
<?php
// the first screen stays in place while the gallery slides up over it, so the two share one wrapper
echo '<div class="hg">';
foreach (['hero', 'gallery'] as $section) {
    require APP_DIR . '/templates/sections/' . $section . '.php';
}
echo "</div>\n";
foreach (['real', 'work', 'services', 'process', 'pricing', 'statement', 'about', 'faq', 'contact'] as $section) {
    require APP_DIR . '/templates/sections/' . $section . '.php';
}
?>
</main>
<?php endif; ?>

<?php require APP_DIR . '/templates/partials/footer.php'; ?>

<?php if (analytics()): ?>
<?php require APP_DIR . '/templates/partials/consent.php'; ?>
<?php endif; ?>
<?php if ($page === 'home'): ?>
<a class="wa-fab" href="<?= e(wa_href((string) config('phone'), (string) ($tx['wa_msg'] ?? ''))) ?>" target="_blank" rel="noopener" aria-label="<?= t('wa_a') ?>" title="<?= t('wa_a') ?>"><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M12 2.2a9.7 9.7 0 0 0-8.4 14.6L2.3 21.7l5-1.3A9.7 9.7 0 1 0 12 2.2zm0 17.7a8 8 0 0 1-4.1-1.1l-.3-.2-3 .8.8-2.9-.2-.3A8 8 0 1 1 12 19.9zm4.4-6c-.2-.1-1.4-.7-1.7-.8-.2-.1-.4-.1-.5.1l-.8 1c-.1.2-.3.2-.5.1a6.6 6.6 0 0 1-3.3-2.9c-.2-.4.2-.4.7-1.3.1-.2 0-.3 0-.4l-.8-1.8c-.2-.5-.4-.4-.5-.4h-.5a.9.9 0 0 0-.7.3 2.8 2.8 0 0 0-.9 2.1 4.9 4.9 0 0 0 1 2.6 11.3 11.3 0 0 0 4.3 3.8c1.6.7 2.3.8 3.1.6a2.6 2.6 0 0 0 1.7-1.2 2.1 2.1 0 0 0 .2-1.2c-.1-.1-.3-.2-.5-.3z"/></svg></a>
<div class="toast" id="toast" role="status" aria-live="polite"><i aria-hidden="true"><svg width="12" height="12" viewBox="0 0 12 12"><path d="M2 6.4l2.6 2.5L10 3.2" fill="none" stroke="#fff" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></i><span></span></div>
<div class="cring" id="cring" aria-hidden="true"></div>

<script type="application/json" id="dk-data"><?= json_for_script([
    'lang' => $lang,
    'img' => base_path() . 'assets/img/',
    'email' => config('email'),
    'tz' => config('timezone', 'Europe/Vilnius'),
    't' => $tx,
]) ?></script>
<script src="<?= e(asset('js/vendor/lenis.min.js')) ?>" defer></script>
<script src="<?= e(asset('js/main.js')) ?>" defer></script>
<?php endif; ?>
</body>
</html>
