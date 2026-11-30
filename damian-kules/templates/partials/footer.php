<footer>
  <div class="wrap">
    <div class="foot">
      <div>© <?= date('Y') ?> <?= e(config('name')) ?><?php if ($page !== '404'): ?> · <button type="button" id="motionBtn"><?= t('mot_on') ?></button><?php endif; ?></div>
      <div><span data-i="where"><?= t('where') ?></span> · <span id="clock"><?= e(date('H:i')) ?></span></div>
      <div><a href="mailto:<?= e(config('email')) ?>">E-mail</a><?php if ($page !== '404'): ?> · <button type="button" id="toTop">↑ <span data-i="top"><?= t('top') ?></span></button><?php endif; ?></div>
    </div>
<?php if ($page !== '404'): ?>
    <div class="wordmark" aria-hidden="true"><i>.</i><?= e(str_replace(' ', '', upper((string) config('name')))) ?></div>
<?php endif; ?>
  </div>
</footer>
