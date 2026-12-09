<?php
// Top bar on every page. The links lead to the pages of the site (/lt/darbai …); the button jumps to the contact form
// on pages that have one (the home page and the section pages), elsewhere it opens the contact page.
$hasForm = $page === 'home' || isset(SECTION_PAGES[$page]);
?>
<header class="top">
  <div class="wrap">
    <a class="logo" href="<?= $page === 'home' ? '#top' : e(lang_url($lang)) ?>"><i>.</i><?= e(upper((string) config('brand', config('name')))) ?></a>
    <nav class="links" aria-label="Menu">
<?php foreach (['work', 'examples', 'services', 'process', 'pricing', 'about'] as $navPage): $key = SECTION_PAGES[$navPage][0]; ?>
      <a href="<?= e(page_url($navPage, $lang)) ?>" data-i="<?= $key ?>"<?= $navPage === $page ? ' aria-current="page"' : '' ?>><?= t($key) ?></a>
<?php endforeach; ?>
    </nav>
    <?php require APP_DIR . '/templates/partials/lang-switch.php'; ?>
    <a class="btn" href="<?= $hasForm ? '#contact' : e(page_url('contact', $lang)) ?>"><span data-i="cta"><?= t('cta') ?></span><span class="ar" aria-hidden="true"><svg viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M3.5 8.5l5-5M4.5 3.5h4v4"/></svg></span></a>
    <button class="burger" type="button" id="burger" aria-expanded="false" aria-controls="menu" aria-label="<?= t('menu') ?>"><i></i><i></i><i></i></button>
  </div>
</header>
