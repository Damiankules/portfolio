<?php
// (07) Questions and answers (texts 'faq' in lang/*.php), also given to Google as FAQPage data.
$faq = (array) (texts()['faq'] ?? []);
$faqData = ['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => array_map(
    static fn(array $q): array => ['@type' => 'Question', 'name' => $q[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $q[1]]],
    $faq
)];
?>
  <section id="faq" class="faq"<?= empty($first) ? ' style="padding-top:0"' : '' ?>>
    <div class="wrap">
      <div class="sec-top"><span class="lbl" data-i="fq_l"><?= t('fq_l') ?></span><<?= empty($first) ? 'h2' : 'h1' ?> data-fx="words" data-i="fq_h"><?= t('fq_h') ?></<?= empty($first) ? 'h2' : 'h1' ?>></div>
      <div class="fq-list">
<?php foreach ($faq as $i => [$q, $a]): ?>
        <details class="fq rv"<?= $i === 0 ? ' open' : '' ?>><summary><span><?= e($q) ?></span><i aria-hidden="true"></i></summary><p><?= e($a) ?></p></details>
<?php endforeach; ?>
      </div>
    </div>
  </section>
<?php if (!empty($first)): ?>
  <script type="application/ld+json"><?= json_for_script($faqData) ?></script>
<?php endif; ?>
