<?php
/** Whole page: <head>, header, sections, footer. Set by index.php: $lang, $page ('home' or '404'), $formMessage, $formCode. */
$tx = texts();
$locales = ['en' => 'en_GB', 'pl' => 'pl_PL', 'lt' => 'lt_LT'];
$ogImage = site_origin() . img('og.jpg');
$url = lang_url($lang, [], true);
$jsonLd = [
    '@context' => 'https://schema.org',
    '@type' => 'ProfessionalService',
    'name' => config('name'),
    'description' => $tx['meta_desc'] ?? '',
    'url' => $url,
    'image' => $ogImage,
    'email' => config('email'),
    'telephone' => preg_replace('/[^\d+]/', '', (string) config('phone')),
    'address' => ['@type' => 'PostalAddress', 'addressCountry' => 'LT'],
    'areaServed' => ['Lithuania', 'Poland', 'Latvia', 'Estonia'],
    'knowsLanguage' => languages(),
];
?>
<!doctype html>
<html lang="<?= e($lang) ?>">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title><?= $page === '404' ? t('nf_t') . ' · ' . e(config('name')) : t('meta_title') ?></title>
<?php if ($page === '404'): ?>
<meta name="robots" content="noindex">
<?php else: ?>
<meta name="description" content="<?= t('meta_desc') ?>">
<link rel="canonical" href="<?= e($url) ?>">
<?php foreach (languages() as $l): ?>
<link rel="alternate" hreflang="<?= e($l) ?>" href="<?= e(lang_url($l, [], true)) ?>">
<?php endforeach; ?>
<link rel="alternate" hreflang="x-default" href="<?= e(lang_url(default_lang(), [], true)) ?>">
<meta property="og:type" content="website">
<meta property="og:site_name" content="<?= e(config('name')) ?>">
<meta property="og:title" content="<?= t('meta_title') ?>">
<meta property="og:description" content="<?= t('meta_desc') ?>">
<meta property="og:url" content="<?= e($url) ?>">
<meta property="og:image" content="<?= e($ogImage) ?>">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:locale" content="<?= e($locales[$lang] ?? $lang) ?>">
<meta name="twitter:card" content="summary_large_image">
<?php endif; ?>
<meta name="theme-color" content="#F4F3EF">
<link rel="icon" href="<?= e(base_path()) ?>favicon.svg" type="image/svg+xml">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Instrument+Serif&family=Mona+Sans:wght@400;500;600;700;800&display=swap">
<link rel="stylesheet" href="<?= e(asset('css/style.css')) ?>">
<?php if ($page !== '404'): ?>
<script type="application/ld+json"><?= json_for_script($jsonLd) ?></script>
<?php endif; ?>
</head>
<body>
<?php require APP_DIR . '/templates/partials/header.php'; ?>

<?php if ($page === '404'): ?>
<main id="top">
  <section class="notfound">
    <div class="wrap">
      <span class="lbl">404</span>
      <h1><?= t('nf_t') ?></h1>
      <p><?= t('nf_p') ?></p>
      <p style="margin-top:20px"><a class="btn" href="<?= e(lang_url($lang)) ?>"><span><?= t('nf_b') ?></span><span class="ar" aria-hidden="true">↗</span></a></p>
    </div>
  </section>
</main>
<?php else: ?>
<?php require APP_DIR . '/templates/partials/menu.php'; ?>

<main id="top">
<?php
foreach (['hero', 'demo', 'gallery', 'marquee', 'services', 'process', 'statement', 'about', 'contact'] as $section) {
    require APP_DIR . '/templates/sections/' . $section . '.php';
}
?>
</main>
<?php endif; ?>

<?php require APP_DIR . '/templates/partials/footer.php'; ?>

<?php if ($page !== '404'): ?>
<div class="toast" id="toast" role="status" aria-live="polite"><i aria-hidden="true"><svg width="12" height="12" viewBox="0 0 12 12"><path d="M2 6.4l2.6 2.5L10 3.2" fill="none" stroke="#fff" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></i><span></span></div>
<div class="insp-box" id="inspBox" aria-hidden="true"></div>
<div class="insp-tag" id="inspTag" aria-hidden="true"></div>
<div class="cring" id="cring" aria-hidden="true"></div>

<script type="application/json" id="dk-data"><?= json_for_script([
    'lang' => $lang,
    'img' => base_path() . 'assets/img/',
    'email' => config('email'),
    'tz' => config('timezone', 'Europe/Vilnius'),
    't' => $tx,
]) ?></script>
<script src="https://unpkg.com/lenis@1.1.13/dist/lenis.min.js" defer></script>
<script src="<?= e(asset('js/demo-data.js')) ?>" defer></script>
<script src="<?= e(asset('js/main.js')) ?>" defer></script>
<?php endif; ?>
</body>
</html>
