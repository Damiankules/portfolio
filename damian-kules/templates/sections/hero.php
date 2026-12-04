<?php
// First screen: a calm light page that says what I do, for whom, and how to start. The orange cursor (me, at work)
// selects the headline, underlines who the sites are for and stops beside "Start a project". It plays on the first
// visit only (about 4 s); later visits, reduced motion and browsers without JavaScript open on the finished screen.
$tx = texts();
// the words between *asterisks* in the headline get the orange underline
$who = preg_replace('/\*(.+?)\*/u', '<span class="hx-mk">$1</span>', e((string) ($tx['hx_who'] ?? '')));
$check = '<svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4.2 8.4l2.4 2.3 5.2-5.4"/></svg>';
?>
  <section class="hero">
    <div class="hx-frame building">
      <div class="hx-in">
        <span class="hx-pill"><i aria-hidden="true"></i><span data-i="status"><?= t('status') ?></span></span>
        <h1 class="hx-h1" id="heroH1"><span><?= t('hx') ?></span> <span><?= $who ?></span></h1>
        <div class="hx-row">
          <p class="hx-p" data-i="hx_p"><?= t('hx_p') ?></p>
          <div class="hero-cta">
            <span class="hx-c1"><a class="btn" href="#contact"><span data-i="cta"><?= t('cta') ?></span><span class="ar" aria-hidden="true"><svg viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M3.5 8.5l5-5M4.5 3.5h4v4"/></svg></span></a><span class="hx-cur" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M3 2l18 8-8 2.6L10 21z" fill="#FF6B2D" stroke="#fff" stroke-width="1.3" stroke-linejoin="round"/></svg><span><?= e(explode(' ', (string) config('name'))[0]) ?></span></span></span>
            <a class="btn ghost" href="#work" data-i="hx_b2"><?= t('hx_b2') ?></a>
          </div>
        </div>
        <ul class="hx-trust">
          <li><?= $check ?><span data-i="hx_t1"><?= t('hx_t1') ?></span></li>
          <li><?= $check ?><span data-i="hx_t2"><?= t('hx_t2') ?></span></li>
          <li><?= $check ?><span data-i="hx_t3"><?= t('hx_t3') ?></span></li>
        </ul>
      </div>
      <div class="hx-sel" aria-hidden="true"><span class="hx-dim"></span></div>
      <noscript><style>.hx-frame.building .hx-mk::after{transform:none!important}.hx-frame.building .hx-cur{opacity:1!important}</style></noscript>
    </div>
  </section>
