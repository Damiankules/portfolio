<?php
require __DIR__ . '/_data.php';
$purpose = ['ga' => 'tells visitors apart', 'ga_s' => 'keeps the state of a visit', 'clck' => 'Clarity visitor ID and settings', 'clsk' => 'joins page views into one visit', 'clid' => 'recognises the first visit', 'muid' => 'recognises the browser on Microsoft sites'];
$life = ['y2' => '2 years', 'y1' => '1 year', 'd1' => '1 day'];
?>
<span class="lbl"><?= t('pv_updated') ?>: <?= e($pvUpdated) ?></span>
<h1>Privacy policy</h1>
<p class="meta">This policy explains what personal data this website collects, why, how long I keep it and what your rights are under the General Data Protection Regulation (GDPR).</p>

<h2>1. Who is responsible for your data</h2>
<p>The controller is <?= e(implode(', ', $pvLegal)) ?>. Contact: <?= $pvMail ?>, <?= $pvTel ?>.</p>

<h2>2. What data I process and why</h2>
<?php
$heads = ['Data', 'Purpose', 'Legal basis', 'How long'];
$rows = [
    ['Your name, business name, e-mail or phone and the message you send through the form, by e-mail or by phone', 'Replying to you, preparing an offer and, if we agree, carrying out the project', 'Art. 6(1)(b) GDPR (steps at your request before a contract) and Art. 6(1)(f) (legitimate interest in answering enquiries)', 'Up to ' . ($pvMonths) . ' months after our last contact; if we sign a contract, as long as accounting and tax law requires'],
    ['A one-way hash of your IP address made with a secret key (not the address itself)', 'Allowing one message per minute through the form, to stop spam', 'Art. 6(1)(f) GDPR (security)', '24 hours'],
    ['Technical data in the server logs: IP address, date and time, page address, browser', 'Running and securing the website (kept by the hosting provider)', 'Art. 6(1)(f) GDPR', 'As set by the hosting provider, usually a few weeks'],
];
if ($pvTools) {
    $rows[] = ['How you use the website: pages visited, clicks, device and browser, approximate location' . (isset($pvTools['clarity']) ? ', mouse movements and scrolling' : ''), 'Statistics that help me improve the website', 'Art. 6(1)(a) GDPR (your consent)', 'Until you withdraw consent; the providers keep statistics for at most 14 months'];
}
$codeFirst = false;
require __DIR__ . '/_table.php';
?>
<p>Giving your data is voluntary, but without contact details I cannot reply. I do not make automated decisions about you or profile you, I do not sell data and I do not add anyone to mailing lists.</p>

<h2>3. Who receives the data</h2>
<ul>
  <li>The hosting provider that stores this website and the saved messages on my behalf (data processor).</li>
<?php if ($pvGmail): ?>
  <li>Google Ireland Limited, which provides my e-mail inbox (Gmail). Google may process data in the USA; such transfers rely on the EU–US Data Privacy Framework and standard contractual clauses.</li>
<?php else: ?>
  <li>The provider of my e-mail inbox.</li>
<?php endif; ?>
<?php if ($pvGoogle): ?>
  <li>Google Ireland Limited (<?= isset($pvTools['ga4']) ? 'Google Analytics' : '' ?><?= isset($pvTools['ga4'], $pvTools['gtm']) ? ' and ' : '' ?><?= isset($pvTools['gtm']) ? 'Google Tag Manager' : '' ?>), only with your consent. Data may be transferred to the USA under the EU–US Data Privacy Framework.</li>
<?php endif; ?>
<?php if (isset($pvTools['clarity'])): ?>
  <li>Microsoft Ireland Operations Limited (Microsoft Clarity), only with your consent. Data may be transferred to the USA under the EU–US Data Privacy Framework.</li>
<?php endif; ?>
  <li>Public authorities, only when the law requires it.</li>
</ul>

<h2>4. Your rights</h2>
<p>You can ask for access to your data, its correction or deletion, restriction of processing and a copy in a portable format, and you can object to processing based on legitimate interest. Where processing is based on consent, you can withdraw it at any time<?= $pvTools ? ' with “' . t('cookies') . '” at the bottom of every page' : '' ?>; this does not affect processing before the withdrawal. Write to <?= $pvMail ?> and I will reply within one month.</p>
<p>You may also complain to a data protection authority: in Lithuania the State Data Protection Inspectorate (Valstybinė duomenų apsaugos inspekcija, vdai.lrv.lt), in Poland the President of the Personal Data Protection Office (UODO, uodo.gov.pl), or the authority of the country where you live or work.</p>

<h2>5. Cookies and data kept in your browser</h2>
<?php if (!$pvTools): ?>
<p>This website does not use cookies. Fonts and scripts are served by this website itself, so your browser does not contact Google or any other company when you visit.</p>
<?php else: ?>
<p>Without your consent this website sets no cookies and contacts no other company: fonts and scripts are served by this website itself. Only after you press “<?= t('c_accept') ?>” are these tools loaded:</p>
<?php
$heads = ['Name', 'Provider', 'Purpose', 'Lifetime'];
$rows = array_map(fn($c) => [$c[0], $c[1], $purpose[$c[2]], $life[$c[3]]], $pvCookies);
$codeFirst = true;
require __DIR__ . '/_table.php';
?>
<?php if (isset($pvTools['gtm'])): ?>
<p>Google Tag Manager sets no cookies itself; it loads the tools configured in it.</p>
<?php endif; ?>
<p>You can change your choice at any time with “<?= t('cookies') ?>” at the bottom of the page.</p>
<?php endif; ?>
<p>The website also keeps <?= $pvTools ? 'two small settings' : 'one small setting' ?> in your browser’s local storage (not cookies, never sent to me): <code>dk-motion</code>, only if you switch the animations off<?= $pvTools ? ', and <code>dk-consent</code> with your cookie choice for 12 months' : '' ?>. Clearing your browser data removes <?= $pvTools ? 'them' : 'it' ?>.</p>

<h2>6. Changes</h2>
<p>If this policy changes, the new version will be published on this page with a new date.</p>
