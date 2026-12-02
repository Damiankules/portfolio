<?php // Two moving rows of words with a dot between them; main.js repeats them to fill the width. ?>
  <div class="marquee" aria-hidden="true">
<?php foreach (['mq1', 'mq2'] as $row): ?>
    <div class="mq-row"><div class="mq-in" id="<?= $row ?>"><?php for ($rep = 0; $rep < 2; $rep++) { foreach ((array) (texts()[$row] ?? []) as $word) { echo '<span>' . e($word) . '</span><i></i>'; } } ?></div></div>
<?php endforeach; ?>
  </div>
