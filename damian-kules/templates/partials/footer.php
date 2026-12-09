<?php
$legal = array_filter([
    (string) config('legal.name', config('name')),
    (string) config('legal.business_id', ''),
    (string) config('legal.vat_id', ''),
]);
$fPage = $page === '404' ? 'home' : $page;
?>
<footer>
  <div class="wrap">
    <div class="foot">
      <div>© <?= date('Y') ?> <?= e(config('brand', config('name'))) ?> · <button type="button" id="motionBtn"><?= t('mot_on') ?></button></div>
      <div><span data-i="where"><?= t('where') ?></span> · <span id="clock"><?= e(date('H:i')) ?></span></div>
      <div><a href="mailto:<?= e(config('email')) ?>">E-mail</a> · <button type="button" id="toTop">↑ <span data-i="top"><?= t('top') ?></span></button></div>
    </div>
    <nav class="foot-nav" aria-label="<?= t('menu') ?>">
<?php foreach (SECTION_PAGES as $navPage => [$key]): ?>
      <a href="<?= e(page_url($navPage, $lang)) ?>" data-i="<?= e($key) ?>"<?= $navPage === $page ? ' aria-current="page"' : '' ?>><?= t($key) ?></a>
<?php endforeach; ?>
      <span class="foot-langs" role="group" aria-label="<?= t('lang_label') ?>">
<?php foreach (array_reverse(languages()) as $l): ?>
        <a href="<?= e(page_url($fPage, $l)) ?>" hreflang="<?= e($l) ?>" lang="<?= e($l) ?>"<?= $l === $lang ? ' aria-current="true"' : '' ?>><?= e(strtoupper($l)) ?></a>
<?php endforeach; ?>
      </span>
    </nav>
    <div class="foot-legal">
      <span><?= e(implode(' · ', $legal)) ?></span>
      <a href="<?= e(page_url('privacy', $lang)) ?>"><?= t('privacy') ?></a>
<?php if (analytics()): ?>
      <button type="button" id="cookieBtn" aria-controls="consent"><?= t('cookies') ?></button>
<?php endif; ?>
    </div>
    <div class="wordmark" aria-hidden="true"><i>.</i><?= e(str_replace(' ', '', upper((string) config('brand', config('name'))))) ?></div>
  </div>
</footer>
