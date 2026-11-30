<?php
// (01) Live demo: cursors type out an example website. The example sites are in assets/js/demo-data.js.
$variants = [0 => 'v0', 3 => 'v3', 1 => 'v1', 2 => 'v2'];
?>
  <section class="demo" id="demo">
    <div class="wrap">
      <div class="sec-top"><span class="lbl" data-i="demo_l"><?= t('demo_l') ?></span><h2 data-fx="words" data-i="demo_h"><?= t('demo_h') ?></h2></div>
      <div class="tile rv">
        <div class="tile-top"><span class="dots"><i></i><i></i><i></i></span><span id="frameName"><?= t('v0') ?> · 1440</span><span class="live" data-i="live"><?= t('live') ?></span></div>
        <div class="tile-body">
          <div class="stage-outer" id="stageOuter" role="img" aria-label="Animated cursors building an example website">
            <div class="stage" id="stage">
              <div class="frame" id="frame">
                <div class="el s-nav" data-k="nav"><span class="brand" data-f="brand"></span><span data-f="n1"></span><span data-f="n2"></span><span data-f="n3"></span><span class="nb" data-f="nb"></span><i class="h tl"></i><i class="h tr"></i><i class="h bl"></i><i class="h br"></i><span class="size">680 × 34</span></div>
                <div class="el s-h1" data-k="h1"><span data-f="h1"></span><i class="h tl"></i><i class="h tr"></i><i class="h bl"></i><i class="h br"></i><span class="size">H1 · 31px</span></div>
                <div class="el s-sub" data-k="sub"><span data-f="sub"></span><i class="h tl"></i><i class="h br"></i></div>
                <div class="el s-btn" data-k="btn"><span data-f="btn"></span><i class="h tl"></i><i class="h tr"></i><i class="h bl"></i><i class="h br"></i><span class="size">CTA</span></div>
                <div class="el s-rate" data-k="rate"><span>★★★★★</span><span data-f="rate"></span></div>
                <div class="el s-img" data-k="img"><svg id="art" viewBox="0 0 315 212" aria-hidden="true"></svg><i class="h tl"></i><i class="h tr"></i><i class="h bl"></i><i class="h br"></i><span class="size">315 × 212 · WebP</span></div>
                <div class="el s-card c1" data-k="c1"><b data-f="c1t"></b><span data-f="c1d"></span><i data-f="c1p"></i></div>
                <div class="el s-card c2" data-k="c2"><b data-f="c2t"></b><span data-f="c2d"></span><i data-f="c2p"></i></div>
                <div class="el s-card c3" data-k="c3"><b data-f="c3t"></b><span data-f="c3d"></span><i data-f="c3p"></i><i class="h tl"></i><i class="h br"></i><span class="size">3 × 213</span></div>
                <div class="el s-foot" data-k="foot"><span data-f="f1"></span><span data-f="f2"></span></div>
              </div>
            </div>
          </div>
        </div>
        <div class="variants" role="group" aria-label="Example">
<?php foreach ($variants as $v => $key): ?>
          <button type="button" data-v="<?= $v ?>" aria-pressed="<?= $v === 0 ? 'true' : 'false' ?>" data-i="<?= $key ?>"><?= t($key) ?></button>
<?php endforeach; ?>
        </div>
      </div>
      <div class="demo-note"><span data-i="demo_n1"><?= t('demo_n1') ?></span><span data-i="demo_n2"><?= t('demo_n2') ?></span></div>
    </div>
  </section>
