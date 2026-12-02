<?php
// First screen: who the sites are for, in one line. The last word of the H1 and the site preview
// change together (main.js); the full list is in the H1 for search engines and screen readers.
$shots = [['mock-cafe', 'v0'], ['mock-restaurant', 'v3'], ['mock-barber', 'v1'], ['mock-salon', 'v2']];
$words = (array) (texts()['hx_w'] ?? []);
?>
  <section class="hero">
    <div class="wrap hero-grid">
      <div class="hero-copy">
        <div class="status"><i aria-hidden="true"></i><span data-i="status"><?= t('status') ?></span></div>
        <h1 id="heroH1"><span data-i="hx"><?= t('hx') ?></span> <span class="rot" id="heroRot" aria-hidden="true"><span class="on"><?= e((string) ($words[0] ?? '')) ?></span></span><span class="sr" data-i="hx_sr"><?= t('hx_sr') ?></span></h1>
        <p class="hero-lead" data-i="hx_p"><?= t('hx_p') ?></p>
        <div class="hero-cta">
          <a class="btn" href="#contact"><span data-i="cta"><?= t('cta') ?></span><span class="ar" aria-hidden="true">↗</span></a>
          <a class="btn ghost" href="#gallery" data-i="hx_b2"><?= t('hx_b2') ?></a>
        </div>
      </div>
      <div class="hero-shot" aria-hidden="true">
        <div class="hs-bar"><i></i><i></i><i></i><span id="hsTag"><?= t('ex') ?> · <?= t('v0') ?></span></div>
        <div class="hs-view">
<?php foreach ($shots as $n => [$image, $v]): ?>
          <picture>
            <source type="image/avif" srcset="<?= e(img($image . '-600.avif')) ?> 600w, <?= e(img($image . '.avif')) ?> 900w" sizes="(max-width: 900px) 92vw, 50vw">
            <img<?= $n === 0 ? ' class="on"' : '' ?> src="<?= e(img($image . '.webp')) ?>" srcset="<?= e(img($image . '-600.webp')) ?> 600w, <?= e(img($image . '.webp')) ?> 900w" sizes="(max-width: 900px) 92vw, 50vw" alt="" width="900" height="588" data-v="<?= $v ?>"<?= $n === 0 ? ' fetchpriority="high"' : ' loading="lazy"' ?> decoding="async">
          </picture>
<?php endforeach; ?>
        </div>
      </div>
    </div>
  </section>
