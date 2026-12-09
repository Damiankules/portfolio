<?php
declare(strict_types=1);

// llms.txt (https://llmstxt.org): a short plain summary of the site for AI assistants and search tools.
require __DIR__ . '/inc/bootstrap.php';

current_lang('en');
$en = texts('en');
$names = ['en' => 'English', 'pl' => 'Polski', 'lt' => 'Lietuvių'];
header('Content-Type: text/plain; charset=UTF-8');

$out = '# ' . config('brand', config('name')) . ' (' . config('name') . ")\n\n";
$out .= '> ' . ($en['lead'] ?? '') . ' ' . ($en['ct_p'] ?? '') . "\n\n";
$out .= ($en['ab_p'] ?? '') . "\n\n";
$out .= "## Pages\n\n";
foreach (languages() as $l) {
    $out .= '- [Home page, ' . ($names[$l] ?? $l) . '](' . page_url('home', $l, [], true) . ')' . ($l === 'en' ? ': services, examples, process, prices, questions, contact form' : '') . "\n";
}
// each part of the home page also has its own page (English addresses; the same pages exist in Polish and Lithuanian)
foreach (array_keys(SECTION_PAGES) as $sp) {
    $out .= '- [' . ($en['pg'][$sp][0] ?? $sp) . '](' . page_url($sp, 'en', [], true) . ')' . "\n";
}
$out .= '- [Privacy policy](' . page_url('privacy', 'en', [], true) . ")\n\n";
$out .= "## Services\n\n";
foreach (['n1', 'n2', 'n3', 'n4'] as $k) {
    $out .= '- ' . ($en[$k . 't'] ?? '') . ': ' . ($en[$k . 'p'] ?? '') . ' (' . implode(', ', array_filter([$en[$k . 'a'] ?? '', $en[$k . 'b'] ?? '', $en[$k . 'c'] ?? ''])) . ")\n";
}
$out .= "\n## Process\n\n";
foreach ((array) ($en['steps'] ?? []) as $i => $step) {
    $out .= ($i + 1) . '. ' . $step[0] . ': ' . $step[1] . "\n";
}
$out .= "\n## Prices\n\n";
foreach ((array) ($en['pk'] ?? []) as $pack) {
    $out .= '- ' . $pack[0] . ', ' . $pack[1] . ': ' . $pack[2] . ' (' . implode(', ', (array) $pack[3]) . ")\n";
}
$out .= '- ' . ($en['cr_l'] ?? '') . ', ' . ($en['cr_v'] ?? '') . ': ' . implode(', ', (array) ($en['cr_f'] ?? [])) . "\n";
$out .= "\n" . ($en['pk_note'] ?? '') . "\n";
$out .= "\n## Contact\n\n- E-mail: " . config('email') . "\n- Phone: " . config('phone') . "\n- Languages: English, Polish, Lithuanian\n";
echo $out;
