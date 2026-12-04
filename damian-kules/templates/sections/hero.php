<?php
// First screen: a light page with soft daylight, one big headline and two small windows inside it that show my example
// sites, one after another. On the first visit my orange cursor takes two sites from the little stack beside
// "Start a project", drops them into the empty places in the headline and stops beside the button (about 4 s). Later
// visits, reduced motion and browsers without JavaScript open on the finished screen.
$tx = texts();
// examples shown in the two windows (the first one of each is the one my cursor brings in) and in the stack
$shots = [['salon', 'dental', 'arch', 'cafe'], ['auto', 'barber', 'restaurant', 'gym']];
$stack = ['salon', 'auto', 'restaurant', 'dental'];
$check = '<svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4.2 8.4l2.4 2.3 5.2-5.4"/></svg>';

// The headline comes from hx_h: " / " ends a line on wide screens, [1] and [2] are the windows, ~words~ are grey.
$hero_tile = static function (int $k, array $names): string {
    $out = '<span class="hx-tile" data-t="' . $k . '" aria-hidden="true"><span class="hx-shots">';
    foreach ($names as $i => $n) {
        $out .= '<img class="hx-img' . ($i === 0 ? ' on' : '') . '" src="' . e(img('demo-' . $n . '-480.webp')) . '" alt="" width="480" height="300" decoding="async"'
            . ($i === 0 ? '' : ' fetchpriority="low"') . '>';
    }
    return $out . '</span></span>';
};
$hero_head = static function (string $h, array $shots) use ($hero_tile): string {
    $n = 0;
    $grey = false;
    $lines = [];
    foreach (explode(' / ', $h) as $line) {
        $parts = [];
        foreach (preg_split('/\s+/u', trim($line)) as $w) {
            if (preg_match('/^\[([12])\]$/', $w, $m)) {
                $parts[] = $hero_tile((int) $m[1], $shots[(int) $m[1] - 1]);
                continue;
            }
            $open = str_starts_with($w, '~');
            $close = str_ends_with($w, '~');
            $w = trim($w, '~');
            if ($open) {
                $grey = true;
            }
            $parts[] = '<span class="hx-w' . ($grey ? ' g' : '') . '" style="--i:' . $n++ . '">' . e($w) . '</span>';
            if ($close) {
                $grey = false;
            }
        }
        $lines[] = '<span class="hx-l">' . implode(' ', $parts) . '</span>';
    }
    return implode(' ', $lines);
};
?>
  <section class="hero">
    <div class="hx-frame building">
      <div class="hx-in">
        <span class="hx-pill"><i aria-hidden="true"></i><span data-i="status"><?= t('status') ?></span></span>
        <h1 class="hx-h1" id="heroH1" data-l="<?= e(current_lang()) ?>"><?= $hero_head((string) ($tx['hx_h'] ?? ''), $shots) ?></h1>
        <p class="hx-p" data-i="hx_p"><?= t('hx_p') ?></p>
        <div class="hero-cta">
          <span class="hx-c1"><a class="btn" href="#contact"><span data-i="cta"><?= t('cta') ?></span><span class="ar" aria-hidden="true"><svg viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M3.5 8.5l5-5M4.5 3.5h4v4"/></svg></span></a><span class="hx-cur" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M3 2l18 8-8 2.6L10 21z" fill="#FF6B2D" stroke="#fff" stroke-width="1.3" stroke-linejoin="round"/></svg><span><?= e(explode(' ', (string) config('name'))[0]) ?></span></span></span>
          <a class="hx-ex" href="#work"><span class="hx-stack" aria-hidden="true"><?php foreach ($stack as $n): ?><img class="hx-th" src="<?= e(img('demo-' . $n . '-480.webp')) ?>" alt="" width="480" height="300" decoding="async"><?php endforeach ?></span><span data-i="hx_b2"><?= t('hx_b2') ?></span><span class="hx-ar" aria-hidden="true">→</span></a>
        </div>
        <ul class="hx-trust">
          <li><?= $check ?><span data-i="hx_t1"><?= t('hx_t1') ?></span></li>
          <li><?= $check ?><span data-i="hx_t2"><?= t('hx_t2') ?></span></li>
          <li><?= $check ?><span data-i="hx_t3"><?= t('hx_t3') ?></span></li>
        </ul>
        <span class="hx-drag" aria-hidden="true"><img alt=""></span>
      </div>
      <noscript><style>.hx-frame.building .hx-shots{opacity:1!important;transform:none!important}.hx-frame.building .hx-tile::before{opacity:0!important}.hx-frame.building .hx-cur{opacity:1!important}</style></noscript>
    </div>
  </section>
