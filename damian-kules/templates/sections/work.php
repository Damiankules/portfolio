<?php
// (02) Live examples: the eight concept demo sites in demo/ (built by tools/build_demos.py in the repository),
// opened at their own address in the visitor's language, e.g. /lt/pavyzdziai/kavine (see DEMOS in inc/bootstrap.php).
// Each pair is [file in demo/, number of the industry name v0…v7 and of its feature line wk_f0…wk_f7].
$demos = [['cafe', 0], ['barber', 1], ['restaurant', 3], ['salon', 2], ['gym', 4], ['dental', 5], ['auto', 6], ['arch', 7]];
$arrow = '<svg viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 9l6-6M4 3h5v5"/></svg>';
?>
  <section id="work">
    <div class="wrap">
      <div class="sec-top"><span class="lbl" data-i="wk_l"><?= t('wk_l') ?></span><<?= empty($first) ? 'h2' : 'h1' ?> data-fx="words" data-i="wk_h"><?= t('wk_h') ?></<?= empty($first) ? 'h2' : 'h1' ?>></div>
      <div class="wk-intro">
        <p data-i="wk_p"><?= t('wk_p') ?></p>
        <p class="wk-note"><i aria-hidden="true"></i><span data-i="wk_n"><?= t('wk_n') ?></span></p>
      </div>
      <div class="wk-grid">
<?php foreach ($demos as [$k, $v]): ?>
        <a class="wk rv" href="<?= e(demo_url($k, $lang)) ?>" data-demo="<?= $k ?>" target="_blank" rel="noopener">
          <span class="wk-shot"><span class="wk-bar" aria-hidden="true"><i></i><i></i><i></i></span><img src="<?= e(img('demo-' . $k . '-480.webp')) ?>" srcset="<?= e(img('demo-' . $k . '-480.webp')) ?> 480w, <?= e(img('demo-' . $k . '.webp')) ?> 800w" sizes="(max-width: 1100px) 46vw, 300px" alt="" width="800" height="500" loading="lazy" decoding="async"></span>
          <span class="wk-t"><b data-i="v<?= $v ?>"><?= t('v' . $v) ?></b><span class="wk-go"><?= $arrow ?></span></span>
          <span class="wk-f" data-i="wk_f<?= $v ?>"><?= t('wk_f' . $v) ?></span>
          <span class="sr" data-i="wk_o"><?= t('wk_o') ?></span>
        </a>
<?php endforeach; ?>
      </div>
    </div>
  </section>
