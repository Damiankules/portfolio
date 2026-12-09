<?php
// Full-screen menu opened by the three-line button in the header, on every page. Each item is a page of its own
// (/lt/kainos, /pl/cennik …, see SECTION_PAGES in inc/bootstrap.php); the page being shown is marked.
// It scrolls on its own when the window is too short for it (style.css: .menu).
?>
<div class="menu" id="menu" inert>
  <div class="wrap">
    <ul class="m-list">
<?php $mi = 0; foreach (SECTION_PAGES as $mPage => [$key]): ?>
      <li style="--d:<?= $mi ?>"><a href="<?= e(page_url($mPage, $lang)) ?>"<?= $mPage === $page ? ' aria-current="page"' : '' ?>><span class="n">(<?= sprintf('%02d', ++$mi) ?>)</span><span class="tw"><span class="t" data-i="<?= e($key) ?>"><?= t($key) ?></span></span><span class="ar" aria-hidden="true"><svg viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M2 6h8M6.5 2.5L10 6l-3.5 3.5"/></svg></span></a></li>
<?php endforeach; ?>
    </ul>
    <div class="m-foot">
      <div><span class="lbl">E-mail</span><a href="mailto:<?= e(config('email')) ?>"><?= e(config('email')) ?></a></div>
      <div><span class="lbl" data-i="phone"><?= t('phone') ?></span><a href="<?= e(tel_href((string) config('phone'))) ?>"><?= e(config('phone')) ?></a></div>
      <?php require APP_DIR . '/templates/partials/lang-switch.php'; ?>
    </div>
  </div>
</div>
