<?php
// Two rows of rounded chips that slowly move in opposite directions: the industries (light chips, each with its own
// colour) and what every site gets (dark chips). main.js repeats them to fill the width and keeps the icons when the
// language changes, so the icon order here must follow the order of mq1 / mq2 in lang/*.php.
$mqIcons = [
    'mq1' => [
        ['255,107,45', '<path d="M4 9h12v5a5 5 0 0 1-5 5H9a5 5 0 0 1-5-5z"/><path d="M16 10h1.5a2.5 2.5 0 0 1 0 5H16"/><path d="M8 3.5v2M12 3.5v2"/>'],
        ['31,164,99', '<path d="M7 3v8M5 3v5a2 2 0 0 0 4 0V3M7 11v10"/><path d="M17 21V3c-2 1-3 3.5-3 7h3"/>'],
        ['196,146,48', '<circle cx="6" cy="18" r="2.5"/><circle cx="6" cy="6" r="2.5"/><path d="M8 7.5L20 18M8 16.5L20 6"/>'],
        ['124,92,255', '<path d="M12 3l1.8 5.2L19 10l-5.2 1.8L12 17l-1.8-5.2L5 10l5.2-1.8z"/><path d="M18.5 15.5l.7 1.8 1.8.7-1.8.7-.7 1.8-.7-1.8-1.8-.7 1.8-.7z"/>'],
        ['101,163,13', '<path d="M6.5 6.5v11M17.5 6.5v11M3.5 9v6M20.5 9v6M6.5 12h11"/>'],
        ['46,91,232', '<path d="M12 5.5c-1.5-1.2-3-2-5-1.5C4.5 4.6 4 7 4.5 9.5c.4 2 1.3 3.5 1.8 6 .4 2.2 1 4.5 2.2 4.5 1.5 0 1.5-4.5 3.5-4.5s2 4.5 3.5 4.5c1.2 0 1.8-2.3 2.2-4.5.5-2.5 1.4-4 1.8-6 .5-2.5 0-4.9-2.5-5.5-2-.5-3.5.3-5 1.5z"/>'],
        ['230,80,25', '<path d="M15 4a5 5 0 0 0-4.6 6.9L4 17.3 6.7 20l6.4-6.4A5 5 0 0 0 20 9l-3 1-2-2 1-3a5 5 0 0 0-1-1z"/>'],
        ['88,86,82', '<path d="M4 20V9l8-5 8 5v11"/><path d="M9 20v-6h6v6M3 20h18"/>'],
    ],
    'mq2' => [
        ['', '<circle cx="11" cy="11" r="6"/><path d="M20 20l-4.5-4.5"/>'],
        ['', '<rect x="7" y="3" width="10" height="18" rx="2.5"/><path d="M11 18h2"/>'],
        ['', '<rect x="4" y="5" width="16" height="15" rx="2.5"/><path d="M4 10h16M8.5 3v4M15.5 3v4M9 14.5l2 2 4-4"/>'],
        ['', '<path d="M12 21s-6.5-5.6-6.5-11a6.5 6.5 0 0 1 13 0c0 5.4-6.5 11-6.5 11z"/><circle cx="12" cy="10" r="2.3"/>'],
        ['', '<path d="M13 3L5 13.5h6L10 21l8-10.5h-6z"/>'],
    ],
];
?>
  <div class="marquee" aria-hidden="true">
<?php foreach (['mq1', 'mq2'] as $row): ?>
    <div class="mq-row mq-<?= $row ?>"><div class="mq-in" id="<?= $row ?>"><?php
      for ($rep = 0; $rep < 2; $rep++) {
          foreach (array_values((array) (texts()[$row] ?? [])) as $wi => $word) {
              [$tint, $icon] = $mqIcons[$row][$wi] ?? ['', ''];
              echo '<span class="mq-c"', $tint !== '' ? ' style="--t:' . $tint . '"' : '', '><b><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">', $icon, '</svg></b>', e($word), '</span>';
          }
      }
    ?></div></div>
<?php endforeach; ?>
  </div>
