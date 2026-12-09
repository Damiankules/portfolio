<?php
// (02) Services: stacked cards. Texts n1…n4 are in lang/*.php; images in assets/img/.
$cards = [
    ['n1', '255,107,45', 'mock-cafe'],
    ['n2', '31,164,99', 'mock-restaurant'],
    ['n3', '216,170,80', 'mock-barber'],
    ['n4', '124,92,255', 'mock-salon'],
];
?>
  <section id="services">
    <div class="wrap">
      <div class="sec-top"><span class="lbl" data-i="sv_l"><?= t('sv_l') ?></span><<?= empty($first) ? 'h2' : 'h1' ?> data-fx="words" data-i="sv_h"><?= t('sv_h') ?></<?= empty($first) ? 'h2' : 'h1' ?>></div>
      <div class="stack">
<?php foreach ($cards as $i => [$k, $tint, $image]): ?>
        <article class="scard" style="--i:<?= $i ?>;--tint:<?= $tint ?>">
          <div class="scard-l">
            <span class="scard-num" aria-hidden="true"><?= sprintf('%02d', $i + 1) ?></span>
            <div class="scard-top"><span class="scard-n"><b><?= sprintf('%02d', $i + 1) ?></b> / <?= sprintf('%02d', count($cards)) ?></span><span class="scard-bars" aria-hidden="true"><?php for ($j = 0; $j < count($cards); $j++) echo $j === $i ? '<i class="on"></i>' : '<i></i>'; ?></span><span class="scard-k"><i aria-hidden="true"></i><span data-i="<?= $k ?>k"><?= t($k . 'k') ?></span></span></div>
            <h3 data-i="<?= $k ?>t"><?= t($k . 't') ?></h3>
            <p data-i="<?= $k ?>p"><?= t($k . 'p') ?></p>
            <ul><li data-i="<?= $k ?>a"><?= t($k . 'a') ?></li><li data-i="<?= $k ?>b"><?= t($k . 'b') ?></li><li data-i="<?= $k ?>c"><?= t($k . 'c') ?></li></ul>
            <a class="scard-cta" href="#contact"><span data-i="sv_cta"><?= t('sv_cta') ?></span><span class="ar" aria-hidden="true"><svg viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 6h8M6.5 2.5L10 6l-3.5 3.5"/></svg></span></a>
          </div>
          <div class="scard-r"><picture>
            <source type="image/avif" srcset="<?= e(img($image . '-600.avif')) ?> 600w, <?= e(img($image . '.avif')) ?> 900w" sizes="(max-width: 900px) 92vw, 520px">
            <img src="<?= e(img($image . '.webp')) ?>" srcset="<?= e(img($image . '-600.webp')) ?> 600w, <?= e(img($image . '.webp')) ?> 900w" sizes="(max-width: 900px) 92vw, 520px" alt="<?= t('ex') ?>: <?= t($k . 't') ?>" width="900" height="588" loading="lazy" decoding="async">
          </picture><span class="cap" data-i="ex"><?= t('ex') ?></span></div>
        </article>
<?php endforeach; ?>
      </div>
    </div>
  </section>
