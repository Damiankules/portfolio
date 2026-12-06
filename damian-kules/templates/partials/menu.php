<?php
// Full-screen menu opened by the three-line button in the header.
$items = [['#real', 'nav7'], ['#work', 'nav5'], ['#services', 'nav2'], ['#process', 'nav3'], ['#pricing', 'nav8'], ['#about', 'nav4'], ['#faq', 'nav9'], ['#contact', 'nav6']];
?>
<div class="menu" id="menu" inert>
  <div class="wrap">
    <ul class="m-list">
<?php foreach ($items as $i => [$href, $key]): ?>
      <li style="--d:<?= $i ?>"><a href="<?= e($href) ?>"><span class="n">(<?= sprintf('%02d', $i + 1) ?>)</span><span class="tw"><span class="t" data-i="<?= e($key) ?>"><?= t($key) ?></span></span><span class="ar" aria-hidden="true"><svg viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M2 6h8M6.5 2.5L10 6l-3.5 3.5"/></svg></span></a></li>
<?php endforeach; ?>
    </ul>
    <div class="m-foot">
      <div><span class="lbl">E-mail</span><a href="mailto:<?= e(config('email')) ?>"><?= e(config('email')) ?></a></div>
      <div><span class="lbl" data-i="phone"><?= t('phone') ?></span><a href="<?= e(tel_href((string) config('phone'))) ?>"><?= e(config('phone')) ?></a></div>
      <?php require APP_DIR . '/templates/partials/lang-switch.php'; ?>
    </div>
  </div>
</div>
