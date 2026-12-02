<?php
// First screen: the name across the page with a slowly turning ring of photos (cafe, restaurant,
// barber, salon), then one line saying who the sites are for, and the two buttons.
$photos = ['photo-cafe', 'photo-restaurant', 'photo-barber', 'photo-salon'];
?>
  <section class="hero">
    <div class="wrap">
      <div class="hx-meta">
        <span data-i="hx_role"><?= t('hx_role') ?></span>
        <span data-i="hx_where"><?= t('hx_where') ?></span>
        <span class="hx-open"><i aria-hidden="true"></i><span data-i="status"><?= t('status') ?></span></span>
      </div>
      <div class="hx-stage" aria-hidden="true">
        <p class="hx-name"><?= e((string) config('name')) ?></p>
        <div class="hx-ring"><div class="hx-spin">
<?php for ($n = 0; $n < 8; $n++): ?>
          <img class="hx-p" src="<?= e(img($photos[$n % 4] . '.webp')) ?>" alt="" width="660" height="444" style="--i:<?= $n ?>" decoding="async"<?= $n < 2 ? ' fetchpriority="high"' : '' ?>>
<?php endfor; ?>
        </div></div>
      </div>
      <div class="hx-foot">
        <h1 class="hx-h1" id="heroH1"><span data-i="hx"><?= t('hx') ?></span> <em data-i="hx_who"><?= t('hx_who') ?></em></h1>
        <div class="hx-side">
          <p data-i="hx_p"><?= t('hx_p') ?></p>
          <div class="hero-cta">
            <a class="btn" href="#contact"><span data-i="cta"><?= t('cta') ?></span><span class="ar" aria-hidden="true">↗</span></a>
            <a class="btn ghost" href="#gallery" data-i="hx_b2"><?= t('hx_b2') ?></a>
          </div>
        </div>
      </div>
    </div>
  </section>
