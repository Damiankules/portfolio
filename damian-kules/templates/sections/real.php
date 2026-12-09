<?php
// (01) Real work: live sites made for real businesses. Screenshots in assets/img/real-<name>*.webp
// (desktop 1280 and 640 wide, phone 420 wide). Each entry: [text key prefix, address, image name, number of feature lines].
$real = [['r1', 'https://uolos.lt', 'uolos', 4], ['r2', 'https://raudonessodyba.lt', 'sodyba', 4]];
$arrow = '<svg viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 9l6-6M4 3h5v5"/></svg>';
?>
  <section id="real">
    <div class="wrap">
      <div class="sec-top"><span class="lbl" data-i="rl_l"><?= t('rl_l') ?></span><<?= empty($first) ? 'h2' : 'h1' ?> data-fx="words" data-i="rl_h"><?= t('rl_h') ?></<?= empty($first) ? 'h2' : 'h1' ?>></div>
      <div class="wk-intro"><p data-i="rl_p"><?= t('rl_p') ?></p></div>
      <div class="rl-list">
<?php foreach ($real as [$k, $url, $im, $nf]): $host = (string) parse_url($url, PHP_URL_HOST); ?>
        <article class="rl rv">
          <a class="rl-shots" href="<?= e($url) ?>" target="_blank" rel="noopener" tabindex="-1" aria-hidden="true">
            <span class="rl-desk"><span class="wk-bar"><i></i><i></i><i></i><b><?= e($host) ?></b></span><img src="<?= e(img('real-' . $im . '-640.webp')) ?>" srcset="<?= e(img('real-' . $im . '-640.webp')) ?> 640w, <?= e(img('real-' . $im . '.webp')) ?> 1280w" sizes="(max-width: 900px) 92vw, 620px" alt="" width="1280" height="800" loading="lazy" decoding="async"></span>
            <span class="rl-phone"><img src="<?= e(img('real-' . $im . '-phone.webp')) ?>" alt="" width="420" height="715" loading="lazy" decoding="async"></span>
          </a>
          <div class="rl-txt">
            <span class="rl-tag"><i aria-hidden="true"></i><span data-i="rl_tag"><?= t('rl_tag') ?></span></span>
            <h3><?= e($host) ?></h3>
            <p class="rl-what" data-i="<?= $k ?>_t"><?= t($k . '_t') ?></p>
            <p data-i="<?= $k ?>_p"><?= t($k . '_p') ?></p>
            <ul class="rl-f">
<?php for ($i = 1; $i <= $nf; $i++): ?>
              <li data-i="<?= $k ?>_f<?= $i ?>"><?= t($k . '_f' . $i) ?></li>
<?php endfor; ?>
            </ul>
            <a class="go" href="<?= e($url) ?>" target="_blank" rel="noopener"><span data-i="rl_go"><?= t('rl_go') ?></span> <?= $arrow ?><span class="sr" data-i="rl_o"><?= t('rl_o') ?></span></a>
          </div>
        </article>
<?php endforeach; ?>
      </div>
    </div>
  </section>
