<?php
// (05) About. The numbers: live client sites (templates/sections/real.php), the SEO score of uolos.lt in Google
// Lighthouse (recorded in that project's CLAUDE.md), the count of languages in config.php, one point of contact.
$stats = [['st1', 2], ['st2', 100], ['st3', count(languages())], ['st4', 1]];
?>
  <section id="about"<?= empty($first) ? ' style="padding-top:0"' : '' ?>>
    <div class="wrap">
      <div class="sec-top"><span class="lbl" data-i="ab_l"><?= t('ab_l') ?></span><<?= empty($first) ? 'h2' : 'h1' ?> data-fx="words" data-i="ab_h"><?= t('ab_h') ?></<?= empty($first) ? 'h2' : 'h1' ?>></div>
      <div class="about">
        <p class="big rv" data-i="ab_p"><?= t('ab_p') ?></p>
        <div class="stats">
<?php foreach ($stats as [$key, $n]): ?>
          <div class="stat rv"><b data-n="<?= (int) $n ?>"><?= (int) $n ?></b><span data-i="<?= $key ?>"><?= t($key) ?></span></div>
<?php endforeach; ?>
        </div>
      </div>
    </div>
  </section>
