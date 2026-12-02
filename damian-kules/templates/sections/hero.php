<?php
// First screen: a deep blue frame with slowly moving light behind four frosted-glass tiles
// (cafe, restaurant, barber, salon - drawn icons, no photos). The last words of the headline
// follow the tile that is lit. Everything visual here is drawn by the page itself.
$icons = [
    // cup with steam
    '<path d="M4 9h12v4a5 5 0 0 1-5 5H9a5 5 0 0 1-5-5V9z"/><path d="M16 10h1.5a2.5 2.5 0 0 1 0 5H16"/><path d="M8 3.2c0 1 1 1.4 1 2.4S8 7 8 7"/><path d="M12 3.2c0 1 1 1.4 1 2.4s-1 1.4-1 1.4"/><path d="M3 21h15"/>',
    // fork and knife
    '<path d="M7 3v18"/><path d="M4.5 3v5a2.5 2.5 0 0 0 5 0V3"/><path d="M17 21V3c-2.2 1.4-3.2 4-3.2 7.2V13H17"/>',
    // scissors
    '<circle cx="6" cy="6.5" r="2.8"/><circle cx="6" cy="17.5" r="2.8"/><path d="M8.4 8 20 18.5"/><path d="M8.4 16 20 5.5"/>',
    // hand mirror with a sparkle
    '<circle cx="11" cy="9" r="6"/><path d="M11 15v6"/><path d="M8 21h6"/><path d="M8.6 6.6c.4-.9 1.1-1.5 2-1.8"/><path d="M19.5 2.5v3M18 4h3"/>',
];
?>
  <section class="hero">
    <div class="hx-frame">
      <canvas class="hx-cv" aria-hidden="true"></canvas>
      <div class="hx-tiles" aria-hidden="true">
<?php foreach ($icons as $n => $svg): ?>
        <div class="hx-t<?= $n === 0 ? ' on' : '' ?>" style="--n:<?= $n ?>">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"><?= $svg ?></svg>
          <span class="hx-tn">0<?= $n + 1 ?></span>
          <span class="hx-tl" data-k="<?= $n ?>"><?= e(texts()['hx_n'][$n]) ?></span>
        </div>
<?php endforeach; ?>
      </div>
      <div class="hx-in">
        <div class="hx-top">
          <span class="hx-pill"><i aria-hidden="true"></i><span data-i="status"><?= t('status') ?></span></span>
          <span class="hx-where" data-i="hx_where"><?= t('hx_where') ?></span>
        </div>
        <div class="hx-bot">
          <h1 class="hx-h1" id="heroH1"><span class="sr"><span data-i="hx"><?= t('hx') ?></span> <span data-i="hx_who"><?= t('hx_who') ?></span></span><span aria-hidden="true"><span data-i="hx"><?= t('hx') ?></span><br><span class="hx-rot" id="hxRot"><span class="on"><?= e(texts()['hx_w'][0]) ?></span></span></span></h1>
          <p data-i="hx_p"><?= t('hx_p') ?></p>
          <div class="hero-cta">
            <a class="btn" href="#contact"><span data-i="cta"><?= t('cta') ?></span><span class="ar" aria-hidden="true">↗</span></a>
            <a class="btn ghost" href="#gallery" data-i="hx_b2"><?= t('hx_b2') ?></a>
          </div>
        </div>
      </div>
    </div>
  </section>
