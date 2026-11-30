<?php
// Two moving rows of words; main.js repeats them to fill the width.
$star = '<svg class="star" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" aria-hidden="true"><path d="M12 3v18M3 12h18M5.6 5.6l12.8 12.8M18.4 5.6L5.6 18.4"/></svg>';
?>
  <div class="marquee" aria-hidden="true">
<?php foreach (['mq1', 'mq2'] as $row): ?>
    <div class="mq-row"><div class="mq-in" id="<?= $row ?>"><?php for ($rep = 0; $rep < 2; $rep++) { foreach ((array) (texts()[$row] ?? []) as $word) { echo '<span>' . e($word) . '</span><i>' . $star . '</i>'; } } ?></div></div>
<?php endforeach; ?>
  </div>
