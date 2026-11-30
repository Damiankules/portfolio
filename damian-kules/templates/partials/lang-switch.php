<div class="lang" role="group" aria-label="Language">
<?php foreach (array_reverse(languages()) as $l): ?>
  <a href="<?= e(lang_url($l)) ?>" hreflang="<?= e($l) ?>" lang="<?= e($l) ?>"<?= $l === $lang ? ' aria-current="true"' : '' ?>><?= e(strtoupper($l)) ?></a>
<?php endforeach; ?>
</div>
