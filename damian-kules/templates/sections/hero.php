<?php
// First screen: it opens as an empty design canvas; a cursor draws the page frame and places each
// part (the D.K. logo, the line, the headline, the buttons), then the canvas tools leave and smoke
// drifts up the side (drawn by the page in WebGL, no photo or video). Without JavaScript, or with
// reduced motion, the finished screen shows straight away.
$name = (string) config('name');
?>
  <section class="hero">
    <div class="hx-frame building">
      <canvas class="hx-cv" aria-hidden="true"></canvas>
      <i class="hx-zoom" aria-hidden="true"></i>
      <div class="hx-in">
        <p class="hx-logo" aria-hidden="true"><span>D</span><i>.</i><span>K</span><i>.</i></p>
        <div class="hx-cap">
          <span><?= e($name) ?> — <span data-i="hx_role"><?= t('hx_role') ?></span></span>
          <span data-i="hx_where"><?= t('hx_where') ?></span>
        </div>
        <div class="hx-bot">
          <div class="hx-txt">
            <h1 class="hx-h1" id="heroH1"><span data-i="hx"><?= t('hx') ?></span> <strong data-i="hx_who"><?= t('hx_who') ?></strong></h1>
            <p data-i="hx_p"><?= t('hx_p') ?></p>
            <div class="hero-cta">
              <a class="btn" href="#contact"><span data-i="cta"><?= t('cta') ?></span><span class="ar" aria-hidden="true"><svg viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M3.5 8.5l5-5M4.5 3.5h4v4"/></svg></span></a>
              <a class="btn ghost" href="#gallery" data-i="hx_b2"><?= t('hx_b2') ?></a>
            </div>
          </div>
          <span class="hx-pill"><i aria-hidden="true"></i><span data-i="status"><?= t('status') ?></span></span>
        </div>
      </div>
      <div class="hx-ui" aria-hidden="true">
        <div class="hx-grid"></div>
        <div class="hx-fbox"><span class="hx-flbl" data-i="hx_fr"><?= t('hx_fr') ?></span><span class="hx-dim"></span></div>
        <div class="hx-sel"><span class="hx-dim"></span></div>
        <div class="hx-tools">
          <i data-t="v"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"><path d="M5 3l14 7.5-6.2 1.7L10 18.5z"/></svg></i>
          <i data-t="f"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"><path d="M8 3v18M16 3v18M3 8h18M3 16h18"/></svg></i>
          <i data-t="r"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><rect x="4" y="6" width="16" height="12" rx="1.5"/></svg></i>
          <i data-t="t"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"><path d="M5 5h14M12 5v14"/></svg></i>
          <i data-t="p"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"><path d="M4 20l4.2-1L19 8.2 15.8 5 5 15.8z"/></svg></i>
        </div>
        <div class="hx-cur"><svg viewBox="0 0 24 24"><path d="M3 2l18 8-8 2.6L10 21z" fill="#FF6B2D" stroke="#fff" stroke-width="1.3" stroke-linejoin="round"/></svg><span><?= e(explode(' ', $name)[0]) ?></span></div>
      </div>
      <noscript><style>.hx-frame.building .hx-logo>*,.hx-frame.building .hx-cap,.hx-frame.building .hx-cap>span,.hx-frame.building .hx-txt p,.hx-frame.building .hero-cta .btn,.hx-frame.building .hx-pill{visibility:visible;opacity:1;transform:none}.hx-frame.building .hx-h1{clip-path:none}.hx-frame.building .hx-cap::before{transform:none}.hx-ui{display:none}header.top{opacity:1!important}</style></noscript>
    </div>
  </section>
