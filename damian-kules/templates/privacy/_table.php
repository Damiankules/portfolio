<?php
// Table for the privacy policy. Set before including: $heads (column names), $rows (rows of plain text),
// $codeFirst (true = first column is a cookie name). On phones each row becomes a labelled block.
?>
<div class="tbl"><table class="stk">
  <thead><tr><?php foreach ($heads as $h): ?><th><?= e($h) ?></th><?php endforeach; ?></tr></thead>
  <tbody>
<?php foreach ($rows as $row): ?>
    <tr><?php foreach (array_values($row) as $i => $cell): ?><td data-l="<?= e($heads[$i] ?? '') ?>"><?= $i === 0 && !empty($codeFirst) ? '<code>' . e($cell) . '</code>' : e($cell) ?></td><?php endforeach; ?></tr>
<?php endforeach; ?>
  </tbody>
</table></div>
