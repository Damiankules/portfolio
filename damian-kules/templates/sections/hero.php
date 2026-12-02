<?php
// First screen: the D.K. logo across a black frame, smoke drifting up its side (drawn by the
// page in WebGL, no photo or video), then who the sites are for and the two buttons.
?>
  <section class="hero">
    <div class="hx-frame">
      <canvas class="hx-cv" aria-hidden="true"></canvas>
      <div class="hx-in">
        <p class="hx-logo" aria-hidden="true">D<i>.</i>K<i>.</i></p>
        <div class="hx-cap">
          <span><?= e((string) config('name')) ?> — <span data-i="hx_role"><?= t('hx_role') ?></span></span>
          <span data-i="hx_where"><?= t('hx_where') ?></span>
        </div>
        <div class="hx-bot">
          <div class="hx-txt">
            <h1 class="hx-h1" id="heroH1"><span data-i="hx"><?= t('hx') ?></span> <strong data-i="hx_who"><?= t('hx_who') ?></strong></h1>
            <p data-i="hx_p"><?= t('hx_p') ?></p>
            <div class="hero-cta">
              <a class="btn" href="#contact"><span data-i="cta"><?= t('cta') ?></span><span class="ar" aria-hidden="true">↗</span></a>
              <a class="btn ghost" href="#gallery" data-i="hx_b2"><?= t('hx_b2') ?></a>
            </div>
          </div>
          <span class="hx-pill"><i aria-hidden="true"></i><span data-i="status"><?= t('status') ?></span></span>
        </div>
      </div>
    </div>
  </section>
