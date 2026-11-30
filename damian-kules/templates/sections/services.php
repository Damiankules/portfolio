<?php
// (02) Services: stacked cards. Texts n1…n4 are in lang/*.php; images in assets/img/.
$cards = [
    ['n1', '255,107,45', 'mock-cafe.webp'],
    ['n2', '31,164,99', 'mock-restaurant.webp'],
    ['n3', '216,170,80', 'mock-barber.webp'],
    ['n4', '124,92,255', 'mock-salon.webp'],
];
?>
  <section id="services">
    <div class="wrap">
      <div class="sec-top"><span class="lbl" data-i="sv_l"><?= t('sv_l') ?></span><h2 data-fx="words" data-i="sv_h"><?= t('sv_h') ?></h2></div>
      <div class="stack">
<?php foreach ($cards as $i => [$k, $tint, $image]): ?>
        <article class="scard" style="--i:<?= $i ?>;--tint:<?= $tint ?>">
          <div class="scard-l">
            <div class="scard-top"><span><?= sprintf('%02d / %02d', $i + 1, count($cards)) ?></span><span data-i="<?= $k ?>k"><?= t($k . 'k') ?></span></div>
            <h3 data-i="<?= $k ?>t"><?= t($k . 't') ?></h3>
            <p data-i="<?= $k ?>p"><?= t($k . 'p') ?></p>
            <ul><li data-i="<?= $k ?>a"><?= t($k . 'a') ?></li><li data-i="<?= $k ?>b"><?= t($k . 'b') ?></li><li data-i="<?= $k ?>c"><?= t($k . 'c') ?></li></ul>
          </div>
          <div class="scard-r"><img src="<?= e(img($image)) ?>" alt="<?= t('ex') ?>: <?= t($k . 't') ?>" width="900" height="588" loading="lazy" decoding="async"><span class="cap" data-i="ex"><?= t('ex') ?></span></div>
        </article>
<?php endforeach; ?>
      </div>
    </div>
  </section>
