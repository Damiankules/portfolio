<?php
// On the home page the links scroll; on other pages they lead back to the home page.
$home = $page === 'home' ? '' : lang_url($lang);
?>
<header class="top">
  <div class="wrap">
    <a class="logo" href="<?= e($home) ?>#top"><i>.</i><?= e(upper((string) config('brand', config('name')))) ?></a>
<?php if ($page === 'home'): ?>
    <nav class="links" aria-label="Menu">
      <a href="#real" data-i="nav7"><?= t('nav7') ?></a>
      <a href="#work" data-i="nav5"><?= t('nav5') ?></a>
      <a href="#services" data-i="nav2"><?= t('nav2') ?></a>
      <a href="#process" data-i="nav3"><?= t('nav3') ?></a>
      <a href="#pricing" data-i="nav8"><?= t('nav8') ?></a>
      <a href="#about" data-i="nav4"><?= t('nav4') ?></a>
    </nav>
<?php endif; ?>
    <?php require APP_DIR . '/templates/partials/lang-switch.php'; ?>
    <a class="btn" href="<?= e($home) ?>#contact"><span data-i="cta"><?= t('cta') ?></span><span class="ar" aria-hidden="true"><svg viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M3.5 8.5l5-5M4.5 3.5h4v4"/></svg></span></a>
<?php if ($page === 'home'): ?>
    <button class="burger" type="button" id="burger" aria-expanded="false" aria-controls="menu" aria-label="<?= t('menu') ?>"><i></i><i></i><i></i></button>
<?php endif; ?>
  </div>
</header>
