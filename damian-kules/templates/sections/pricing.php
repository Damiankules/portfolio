<?php
// (05) Prices: three packages, monthly care and a note. Texts pk*, cr* in lang/*.php.
// The middle package is marked as the most chosen. "Ask about this package" fills in the contact form.
$tx = texts();
$packs = (array) ($tx['pk'] ?? []);
?>
  <section id="pricing" class="pricing"<?= empty($first) ? ' style="padding-top:0"' : '' ?>>
    <div class="wrap">
      <div class="sec-top"><span class="lbl" data-i="pk_l"><?= t('pk_l') ?></span><<?= empty($first) ? 'h2' : 'h1' ?> data-fx="words" data-i="pk_h"><?= t('pk_h') ?></<?= empty($first) ? 'h2' : 'h1' ?>></div>
      <div class="pk-grid">
<?php foreach ($packs as $i => [$name, $price, $for, $items]): $pop = $i === 1; ?>
        <article class="pk rv<?= $pop ? ' pk-pop' : '' ?>">
          <div class="pk-top"><h3><?= e($name) ?></h3><?php if ($pop): ?><span class="pk-badge" data-i="pk_pop"><?= t('pk_pop') ?></span><?php endif; ?></div>
          <b class="pk-v"><?= e($price) ?></b>
          <p class="pk-for"><?= e($for) ?></p>
          <ul class="pk-f"><?php foreach ((array) $items as $it) { echo '<li>' . e($it) . '</li>'; } ?></ul>
          <a class="pk-cta" href="#contact" data-pick="<?= e(str_replace('{p}', $name, (string) ($tx['pk_ask'] ?? ''))) ?>"><span data-i="pk_cta"><?= t('pk_cta') ?></span><span class="ar" aria-hidden="true"><svg viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M2 6h8M6.5 2.5L10 6l-3.5 3.5"/></svg></span></a>
        </article>
<?php endforeach; ?>
      </div>
      <div class="care rv">
        <div class="care-l"><span class="pk-badge" data-i="cr_l"><?= t('cr_l') ?></span><b class="pk-v" data-i="cr_v"><?= t('cr_v') ?></b><p data-i="cr_p"><?= t('cr_p') ?></p></div>
        <ul class="pk-f"><?php foreach ((array) ($tx['cr_f'] ?? []) as $it) { echo '<li>' . e($it) . '</li>'; } ?></ul>
      </div>
      <p class="pk-note" data-i="pk_note"><?= t('pk_note') ?></p>
    </div>
  </section>
