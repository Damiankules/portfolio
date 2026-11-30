<?php
require __DIR__ . '/_data.php';
$purpose = ['ga' => 'rozróżnia odwiedzających', 'ga_s' => 'zapamiętuje stan wizyty', 'clck' => 'identyfikator odwiedzającego i ustawienia Clarity', 'clsk' => 'łączy odsłony w jedną wizytę', 'clid' => 'rozpoznaje pierwszą wizytę', 'muid' => 'rozpoznaje przeglądarkę w serwisach Microsoft'];
$life = ['y2' => '2 lata', 'y1' => '1 rok', 'd1' => '1 dzień'];
?>
<span class="lbl"><?= t('pv_updated') ?>: <?= e($pvUpdated) ?></span>
<h1>Polityka prywatności</h1>
<p class="meta">Ta polityka wyjaśnia, jakie dane osobowe zbiera ta strona, w jakim celu, jak długo je przechowuję i jakie masz prawa na podstawie RODO (ogólnego rozporządzenia o ochronie danych).</p>

<h2>1. Kto jest administratorem danych</h2>
<p>Administratorem danych jest <?= e(implode(', ', $pvLegal)) ?>. Kontakt: <?= $pvMail ?>, <?= $pvTel ?>.</p>

<h2>2. Jakie dane przetwarzam i po co</h2>
<?php
$heads = ['Dane', 'Cel', 'Podstawa prawna', 'Jak długo'];
$rows = [
    ['Imię, nazwa firmy, e-mail lub telefon oraz treść wiadomości wysłanej przez formularz, e-mailem lub telefonicznie', 'Odpowiedź na wiadomość, przygotowanie oferty, a jeśli się umówimy, realizacja projektu', 'Art. 6 ust. 1 lit. b RODO (działania na Twoje żądanie przed zawarciem umowy) oraz art. 6 ust. 1 lit. f (prawnie uzasadniony interes: odpowiadanie na zapytania)', 'Do ' . ($pvMonths) . ' miesięcy od ostatniego kontaktu; jeśli podpiszemy umowę, przez okres wymagany przepisami rachunkowymi i podatkowymi'],
    ['Jednokierunkowy skrót (hash) Twojego adresu IP utworzony z tajnym kluczem, a nie sam adres', 'Ograniczenie formularza do jednej wiadomości na minutę (ochrona przed spamem)', 'Art. 6 ust. 1 lit. f RODO (bezpieczeństwo)', '24 godziny'],
    ['Dane techniczne w logach serwera: adres IP, data i godzina, adres podstrony, przeglądarka', 'Działanie i bezpieczeństwo strony (przechowuje je firma hostingowa)', 'Art. 6 ust. 1 lit. f RODO', 'Zgodnie z zasadami firmy hostingowej, zwykle kilka tygodni'],
];
if ($pvTools) {
    $rows[] = ['Sposób korzystania ze strony: odwiedzone podstrony, kliknięcia, urządzenie i przeglądarka, przybliżona lokalizacja' . (isset($pvTools['clarity']) ? ', ruchy myszy i przewijanie' : ''), 'Statystyki, które pomagają ulepszać stronę', 'Art. 6 ust. 1 lit. a RODO (Twoja zgoda)', 'Do wycofania zgody; dostawcy przechowują statystyki maksymalnie 14 miesięcy'];
}
$codeFirst = false;
require __DIR__ . '/_table.php';
?>
<p>Podanie danych jest dobrowolne, ale bez danych kontaktowych nie mogę odpowiedzieć. Nie podejmuję wobec Ciebie zautomatyzowanych decyzji, nie profiluję, nie sprzedaję danych i nie dopisuję nikogo do list mailingowych.</p>

<h2>3. Komu przekazuję dane</h2>
<ul>
  <li>Firmie hostingowej, która w moim imieniu przechowuje stronę i zapisane wiadomości (podmiot przetwarzający).</li>
<?php if ($pvGmail): ?>
  <li>Google Ireland Limited, które dostarcza moją skrzynkę e-mail (Gmail). Google może przetwarzać dane w USA; takie przekazanie opiera się na programie EU–US Data Privacy Framework i standardowych klauzulach umownych.</li>
<?php else: ?>
  <li>Dostawcy mojej skrzynki e-mail.</li>
<?php endif; ?>
<?php if ($pvGoogle): ?>
  <li>Google Ireland Limited (<?= isset($pvTools['ga4']) ? 'Google Analytics' : '' ?><?= isset($pvTools['ga4'], $pvTools['gtm']) ? ' i ' : '' ?><?= isset($pvTools['gtm']) ? 'Google Tag Manager' : '' ?>), tylko za Twoją zgodą. Dane mogą być przekazywane do USA na podstawie EU–US Data Privacy Framework.</li>
<?php endif; ?>
<?php if (isset($pvTools['clarity'])): ?>
  <li>Microsoft Ireland Operations Limited (Microsoft Clarity), tylko za Twoją zgodą. Dane mogą być przekazywane do USA na podstawie EU–US Data Privacy Framework.</li>
<?php endif; ?>
  <li>Organom państwowym, tylko gdy wymaga tego prawo.</li>
</ul>

<h2>4. Twoje prawa</h2>
<p>Możesz zażądać dostępu do swoich danych, ich sprostowania lub usunięcia, ograniczenia przetwarzania oraz kopii w formacie nadającym się do przeniesienia, a także wnieść sprzeciw wobec przetwarzania opartego na prawnie uzasadnionym interesie. Zgodę możesz wycofać w każdej chwili<?= $pvTools ? ' przyciskiem „' . t('cookies') . '” na dole każdej strony' : '' ?>; nie wpływa to na przetwarzanie sprzed jej wycofania. Napisz na <?= $pvMail ?>, odpowiem w ciągu miesiąca.</p>
<p>Masz też prawo złożyć skargę do organu nadzorczego: w Polsce do Prezesa Urzędu Ochrony Danych Osobowych (uodo.gov.pl), na Litwie do Valstybinė duomenų apsaugos inspekcija (vdai.lrv.lt) albo do organu w kraju, w którym mieszkasz lub pracujesz.</p>

<h2>5. Cookies i dane zapisane w przeglądarce</h2>
<?php if (!$pvTools): ?>
<p>Ta strona nie używa plików cookies. Czcionki i skrypty są wczytywane z tej samej strony, więc Twoja przeglądarka nie łączy się z Google ani z żadną inną firmą.</p>
<?php else: ?>
<p>Bez Twojej zgody strona nie zapisuje cookies i nie łączy się z żadną zewnętrzną firmą: czcionki i skrypty są wczytywane z tej samej strony. Dopiero po kliknięciu „<?= t('c_accept') ?>” wczytują się te narzędzia:</p>
<?php
$heads = ['Nazwa', 'Dostawca', 'Cel', 'Ważność'];
$rows = array_map(fn($c) => [$c[0], $c[1], $purpose[$c[2]], $life[$c[3]]], $pvCookies);
$codeFirst = true;
require __DIR__ . '/_table.php';
?>
<?php if (isset($pvTools['gtm'])): ?>
<p>Google Tag Manager sam nie zapisuje cookies, ale wczytuje skonfigurowane w nim narzędzia.</p>
<?php endif; ?>
<p>Wybór możesz zmienić w każdej chwili przyciskiem „<?= t('cookies') ?>” na dole strony.</p>
<?php endif; ?>
<p>Strona zapisuje też w pamięci przeglądarki (localStorage; to nie są cookies i nie są do mnie wysyłane): <code>dk-motion</code>, tylko jeśli wyłączysz animacje<?= $pvTools ? ', oraz <code>dk-consent</code> z Twoim wyborem dotyczącym cookies, na 12 miesięcy' : '' ?>. Usuniesz <?= $pvTools ? 'je' : 'go' ?>, czyszcząc dane przeglądarki.</p>

<h2>6. Zmiany</h2>
<p>Jeśli ta polityka się zmieni, nowa wersja pojawi się na tej stronie z nową datą.</p>
