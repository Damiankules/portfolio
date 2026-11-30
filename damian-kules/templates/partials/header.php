<?php
$home = $page === '404' ? lang_url($lang) : '';
?>
<header class="top">
  <div class="wrap">
    <a class="logo" href="<?= e($home) ?>#top"><i>.</i><?= e(upper((string) config('name'))) ?></a>
<?php if ($page !== '404'): ?>
    <nav class="links" aria-label="Menu">
      <a href="#demo" data-i="nav1"><?= t('nav1') ?></a>
      <a href="#services" data-i="nav2"><?= t('nav2') ?></a>
      <a href="#process" data-i="nav3"><?= t('nav3') ?></a>
      <a href="#about" data-i="nav4"><?= t('nav4') ?></a>
    </nav>
<?php endif; ?>
    <?php require APP_DIR . '/templates/partials/lang-switch.php'; ?>
    <a class="btn" href="<?= e($home) ?>#contact"><span data-i="cta"><?= t('cta') ?></span><span class="ar" aria-hidden="true">↗</span></a>
<?php if ($page !== '404'): ?>
    <button class="burger" type="button" id="burger" aria-expanded="false" aria-controls="menu" aria-label="<?= t('menu') ?>"><i></i><i></i><i></i></button>
<?php endif; ?>
  </div>
</header>
