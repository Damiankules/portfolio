<?php
require __DIR__ . '/_data.php';
$purpose = ['ga' => 'atskiria lankytojus', 'ga_s' => 'išsaugo apsilankymo būseną', 'clck' => 'Clarity lankytojo ID ir nustatymai', 'clsk' => 'sujungia peržiūras į vieną apsilankymą', 'clid' => 'atpažįsta pirmą apsilankymą', 'muid' => 'atpažįsta naršyklę Microsoft svetainėse'];
$life = ['y2' => '2 metai', 'y1' => '1 metai', 'd1' => '1 diena'];
?>
<span class="lbl"><?= t('pv_updated') ?>: <?= e($pvUpdated) ?></span>
<h1>Privatumo politika</h1>
<p class="meta">Ši politika paaiškina, kokius asmens duomenis renka ši svetainė, kokiu tikslu, kiek laiko juos saugau ir kokias teises turite pagal Bendrąjį duomenų apsaugos reglamentą (BDAR).</p>

<h2>1. Kas tvarko jūsų duomenis</h2>
<p>Duomenų valdytojas: <?= e(implode(', ', $pvLegal)) ?>. Kontaktai: <?= $pvMail ?>, <?= $pvTel ?>.</p>

<h2>2. Kokius duomenis tvarkau ir kodėl</h2>
<?php
$heads = ['Duomenys', 'Tikslas', 'Teisinis pagrindas', 'Kiek laiko'];
$rows = [
    ['Vardas, verslo pavadinimas, el. paštas arba telefonas ir žinutė, kurią atsiuntėte per formą, el. paštu ar telefonu', 'Atsakyti jums, parengti pasiūlymą ir, jei susitarsime, įgyvendinti projektą', 'BDAR 6 str. 1 d. b p. (veiksmai jūsų prašymu prieš sudarant sutartį) ir 6 str. 1 d. f p. (teisėtas interesas atsakyti į užklausas)', 'Iki ' . ($pvMonths) . ' mėn. nuo paskutinio kontakto; jei sudarysime sutartį, tiek, kiek reikalauja apskaitos ir mokesčių teisės aktai'],
    ['Vienkryptė jūsų IP adreso maiša (hash), sukurta su slaptu raktu, o ne pats adresas', 'Leisti per formą siųsti vieną žinutę per minutę (apsauga nuo šlamšto)', 'BDAR 6 str. 1 d. f p. (saugumas)', '24 val.'],
    ['Techniniai duomenys serverio žurnaluose: IP adresas, data ir laikas, puslapio adresas, naršyklė', 'Svetainės veikimas ir saugumas (juos saugo prieglobos paslaugų teikėjas)', 'BDAR 6 str. 1 d. f p.', 'Pagal prieglobos teikėjo taisykles, paprastai kelias savaites'],
];
if ($pvTools) {
    $rows[] = ['Kaip naudojatės svetaine: aplankyti puslapiai, paspaudimai, įrenginys ir naršyklė, apytikslė vieta' . (isset($pvTools['clarity']) ? ', pelės judesiai ir slinkimas' : ''), 'Statistika, padedanti tobulinti svetainę', 'BDAR 6 str. 1 d. a p. (jūsų sutikimas)', 'Kol atšauksite sutikimą; paslaugų teikėjai statistiką saugo ne ilgiau kaip 14 mėn.'];
}
$codeFirst = false;
require __DIR__ . '/_table.php';
?>
<p>Duomenis pateikiate savanoriškai, tačiau be kontaktinių duomenų negalėsiu atsakyti. Automatizuotų sprendimų ir profiliavimo netaikau, duomenų neparduodu ir į naujienlaiškių sąrašus nieko neįtraukiu.</p>

<h2>3. Kam perduodu duomenis</h2>
<ul>
  <li>Prieglobos paslaugų teikėjui, kuris mano vardu saugo svetainę ir išsaugotas žinutes (duomenų tvarkytojas).</li>
<?php if ($pvGmail): ?>
  <li>Google Ireland Limited, teikiančiai mano el. pašto dėžutę (Gmail). Google gali tvarkyti duomenis JAV; toks perdavimas grindžiamas ES ir JAV duomenų privatumo sistema bei standartinėmis sutarčių sąlygomis.</li>
<?php else: ?>
  <li>Mano el. pašto paslaugų teikėjui.</li>
<?php endif; ?>
<?php if ($pvGoogle): ?>
  <li>Google Ireland Limited (<?= isset($pvTools['ga4']) ? 'Google Analytics' : '' ?><?= isset($pvTools['ga4'], $pvTools['gtm']) ? ' ir ' : '' ?><?= isset($pvTools['gtm']) ? 'Google Tag Manager' : '' ?>), tik gavus jūsų sutikimą. Duomenys gali būti perduodami į JAV pagal ES ir JAV duomenų privatumo sistemą.</li>
<?php endif; ?>
<?php if (isset($pvTools['clarity'])): ?>
  <li>Microsoft Ireland Operations Limited (Microsoft Clarity), tik gavus jūsų sutikimą. Duomenys gali būti perduodami į JAV pagal ES ir JAV duomenų privatumo sistemą.</li>
<?php endif; ?>
  <li>Valstybės institucijoms, tik kai to reikalauja įstatymai.</li>
</ul>

<h2>4. Jūsų teisės</h2>
<p>Galite prašyti susipažinti su savo duomenimis, juos ištaisyti ar ištrinti, apriboti jų tvarkymą ir gauti jų kopiją perkeliamu formatu, taip pat nesutikti, kad duomenys būtų tvarkomi remiantis teisėtu interesu. Sutikimą galite bet kada atšaukti<?= $pvTools ? ' mygtuku „' . t('cookies') . '“ kiekvieno puslapio apačioje' : '' ?>; tai neturi įtakos ankstesniam tvarkymui. Rašykite <?= $pvMail ?>, atsakysiu per mėnesį.</p>
<p>Taip pat turite teisę pateikti skundą Valstybinei duomenų apsaugos inspekcijai (vdai.lrv.lt), Lenkijoje Asmens duomenų apsaugos tarnybos pirmininkui (UODO, uodo.gov.pl) arba priežiūros institucijai šalyje, kurioje gyvenate ar dirbate.</p>

<h2>5. Slapukai ir naršyklėje saugomi duomenys</h2>
<?php if (!$pvTools): ?>
<p>Ši svetainė nenaudoja slapukų. Šriftai ir scenarijai įkeliami iš pačios svetainės, todėl jūsų naršyklė nesijungia prie „Google“ ar kitų bendrovių.</p>
<?php else: ?>
<p>Be jūsų sutikimo svetainė neįrašo slapukų ir nesijungia prie jokių kitų bendrovių: šriftai ir scenarijai įkeliami iš pačios svetainės. Tik paspaudus „<?= t('c_accept') ?>“ įkeliami šie įrankiai:</p>
<?php
$heads = ['Pavadinimas', 'Teikėjas', 'Paskirtis', 'Galiojimas'];
$rows = array_map(fn($c) => [$c[0], $c[1], $purpose[$c[2]], $life[$c[3]]], $pvCookies);
$codeFirst = true;
require __DIR__ . '/_table.php';
?>
<?php if (isset($pvTools['gtm'])): ?>
<p>Google Tag Manager pats slapukų neįrašo, bet įkelia jame sukonfigūruotus įrankius.</p>
<?php endif; ?>
<p>Pasirinkimą galite bet kada pakeisti mygtuku „<?= t('cookies') ?>“ puslapio apačioje.</p>
<?php endif; ?>
<p>Svetainė naršyklės atmintyje (localStorage; tai ne slapukai ir jie man nesiunčiami) taip pat saugo <code>dk-motion</code>, tik jei išjungiate animacijas<?= $pvTools ? ', ir <code>dk-consent</code> su jūsų slapukų pasirinkimu 12 mėn.' : '' ?>. <?= $pvTools ? 'Juos' : 'Jį' ?> ištrinsite išvalę naršyklės duomenis.</p>

<h2>6. Pakeitimai</h2>
<p>Pasikeitus šiai politikai, nauja versija bus paskelbta šiame puslapyje su nauja data.</p>
