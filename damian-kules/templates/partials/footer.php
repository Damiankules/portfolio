<?php
$legal = array_filter([
    (string) config('legal.name', config('name')),
    (string) config('legal.business_id', ''),
    (string) config('legal.vat_id', ''),
]);
?>
<footer>
  <div class="wrap">
    <div class="foot">
      <div>© <?= date('Y') ?> <?= e(config('brand', config('name'))) ?><?php if ($page === 'home'): ?> · <button type="button" id="motionBtn"><?= t('mot_on') ?></button><?php endif; ?></div>
      <div><span data-i="where"><?= t('where') ?></span> · <span id="clock"><?= e(date('H:i')) ?></span></div>
      <div><a href="mailto:<?= e(config('email')) ?>">E-mail</a><?php if ($page === 'home'): ?> · <button type="button" id="toTop">↑ <span data-i="top"><?= t('top') ?></span></button><?php endif; ?></div>
    </div>
    <nav class="foot-nav" aria-label="<?= t('menu') ?>">
<?php $fHome = $page === 'home' ? '' : lang_url($lang); ?>
<?php foreach ([['#real', 'nav7'], ['#work', 'nav5'], ['#services', 'nav2'], ['#process', 'nav3'], ['#pricing', 'nav8'], ['#about', 'nav4'], ['#faq', 'nav9'], ['#contact', 'nav6']] as [$href, $key]): ?>
      <a href="<?= e($fHome . $href) ?>" data-i="<?= e($key) ?>"><?= t($key) ?></a>
<?php endforeach; ?>
<?php $fPage = in_array($page, ['home', 'privacy'], true) ? $page : 'home'; ?>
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
<?php if ($page === 'home'): ?>
    <div class="wordmark" aria-hidden="true"><i>.</i><?= e(str_replace(' ', '', upper((string) config('brand', config('name'))))) ?></div>
<?php endif; ?>
  </div>
</footer>
