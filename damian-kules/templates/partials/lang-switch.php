<?php $switchPage = $page === '404' ? 'home' : $page; ?>
<div class="lang" role="group" aria-label="<?= t('lang_label') ?>">
<?php foreach (array_reverse(languages()) as $l): ?>
  <a href="<?= e(page_url($switchPage, $l)) ?>" hreflang="<?= e($l) ?>" lang="<?= e($l) ?>"<?= $l === $lang ? ' aria-current="true"' : '' ?>><?= e(strtoupper($l)) ?></a>
<?php endforeach; ?>
</div>
