  <section id="process"<?= empty($first) ? ' style="padding-top:0"' : '' ?>>
    <div class="wrap">
      <div class="sec-top"><span class="lbl" data-i="pr_l"><?= t('pr_l') ?></span><<?= empty($first) ? 'h2' : 'h1' ?> data-fx="words" data-i="pr_h"><?= t('pr_h') ?></<?= empty($first) ? 'h2' : 'h1' ?>></div>
      <ol class="steps" id="steps">
<?php foreach ((array) (texts()['steps'] ?? []) as $i => [$title, $text, $tags]): ?>
        <li class="step rv"><span class="n"><?= sprintf('%02d', $i + 1) ?></span><h3><?= e($title) ?></h3><p><?= e($text) ?></p><div class="tags"><?php foreach ($tags as $tag) { echo '<span>' . e($tag) . '</span>'; } ?></div></li>
<?php endforeach; ?>
      </ol>
    </div>
  </section>
