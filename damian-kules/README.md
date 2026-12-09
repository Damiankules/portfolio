# Damian Kules: strona w PHP

Strona portfolio (EN / PL / LT) w czystym PHP, bez bazy danych i bez frameworka. Działa na zwykłym hostingu z PHP 8.1+ (Apache lub LiteSpeed, czyli większość hostingów w PL i LT).

- Każdy język ma własny adres: `/en`, `/pl`, `/lt` (sam `/` kieruje do języka przeglądarki), polityka prywatności: `/en/privacy`, `/pl/prywatnosc`, `/lt/privatumas`, a przykładowe strony np. `/lt/pavyzdziai/kavine`, `/pl/przyklady/kawiarnia`, `/en/examples/cafe` (stare `demo/cafe.html?l=lt` przekierowują).
- Każda pozycja menu to osobna podstrona z formularzem kontaktowym na dole: np. `/lt/kainos`, `/pl/cennik`, `/en/prices` (lista adresów: `PAGES` i `SECTION_PAGES` w `inc/bootstrap.php`, tytuły i opisy: `'pg'` w `lang/*.php`). Strona główna dalej pokazuje wszystko po kolei.
- Formularz kontaktowy wysyła e-mail (SMTP albo PHP `mail()`) i zapisuje kopię wiadomości.
- Czcionki, skrypty i zdjęcia są na Twoim serwerze. Bez zgody odwiedzającego strona nie łączy się z Google, Microsoftem ani z nikim innym.
- Status 13 punktów (od pomysłu do utrzymania strony) jest w pliku [LISTA-KONTROLNA.md](LISTA-KONTROLNA.md).

## Jak wrzucić na hosting

1. Wgraj **całą zawartość** tego folderu do katalogu strony, zwykle `public_html`, razem z ukrytymi plikami `.htaccess`. Możesz to zrobić przez FTP (np. FileZilla) albo przez menedżer plików w panelu hostingu.
2. Folder `storage/` musi mieć prawo zapisu (zwykle ma; jeśli nie, ustaw 755).
3. W panelu hostingu włącz darmowy certyfikat SSL (Let's Encrypt) dla domeny i dla `www`.
4. Skopiuj `.env.example` jako `.env` i uzupełnij:
   - `SITE_URL=https://vetro.lt`: od tej chwili `http://` i wariant z `www` (albo bez) przekierowują na ten adres (301), a przeglądarki dostają nagłówek HSTS. Ustaw dopiero wtedy, gdy `https://` już działa.
   - `MAIL_FROM` i dane SMTP z panelu hostingu (zakładka z kontami e-mail): `SMTP_HOST`, `SMTP_PORT` (587), `SMTP_SECURE` (`tls`), `SMTP_USER`, `SMTP_PASS`. Bez SMTP strona użyje `mail()`, ale wtedy maile częściej trafiają do spamu.
   - `LEGAL_BUSINESS_ID` (np. `Individualios veiklos pažyma Nr. …`), a jeśli dotyczy, `LEGAL_VAT_ID` i `LEGAL_ADDRESS`. Pokazują się w stopce i w polityce prywatności.
5. Wyślij sobie wiadomość z formularza. Jeśli nie przyjdzie, zajrzyj do `storage/mail-errors.log`.

Plik `.env` jest zablokowany dla odwiedzających i nie trafia do gita. Hasła wpisuj tylko tam, nigdy w `config.php`.

## Co gdzie jest

| Co zmienić | Plik |
| --- | --- |
| E-mail, telefon, języki, okres przechowywania wiadomości | `config.php` |
| Hasła, SMTP, adres strony, analityka, kody weryfikacyjne, dane firmy | `.env` (wzór: `.env.example`) |
| Teksty strony głównej | `lang/en.php`, `lang/pl.php`, `lang/lt.php` |
| Polityka prywatności | `templates/privacy/en.php`, `pl.php`, `lt.php` (datę zmienia się w `templates/privacy/_data.php`) |
| Przykładowe strony w demo | `assets/js/demo-data.js` |
| Wygląd | `assets/css/style.css` (kolory na górze w `:root`) |
| Animacje i działanie strony | `assets/js/main.js` |
| Zgoda na cookies i analityka | `assets/js/consent.js` |
| Zdjęcia, czcionki | `assets/img/`, `assets/fonts/` |
| Układ sekcji (HTML) | `templates/sections/*.php`, nagłówek i stopka w `templates/partials/` |
| Odbiór formularza, wysyłka maili | `contact.php`, `inc/mailer.php` |

W `lang/*.php` zmieniaj tylko tekst w cudzysłowach po prawej stronie `=>`. Apostrof w tekście poprzedź ukośnikiem: `\'`.

## Formularz kontaktowy

- Wiadomość idzie na adres `email` z `config.php`. Jeśli klient wpisał e-mail, możesz kliknąć „Odpowiedz”.
- Kopia trafia do `storage/messages/RRRR-MM.jsonl`. Kopie starsze niż `keep_messages_months` (12 miesięcy) usuwają się same. Tyle samo podaje polityka prywatności.
- Ochrona przed spamem: ukryte pole-pułapka, podpisany znacznik czasu i limit jednej wiadomości na minutę z jednego adresu (IP zapisuje się tylko jako skrót, na 24 godziny).
- Działa też bez JavaScriptu.

## Analityka i zgoda na cookies

Domyślnie strona nie ma żadnej analityki i nie używa cookies, więc nie pokazuje też okienka zgody.

Gdy w `.env` wpiszesz `GA4_ID` (Google Analytics 4), `GTM_ID` (Google Tag Manager) albo `CLARITY_ID` (Microsoft Clarity):

- na dole strony pojawia się okienko „Akceptuję / Odrzucam” (oba przyciski są tak samo widoczne, zgodnie z RODO),
- nic się nie wczytuje, dopóki odwiedzający nie kliknie „Akceptuję”,
- w stopce pojawia się „Ustawienia cookies”, które pozwalają zmienić decyzję (po odrzuceniu ciasteczka analityki są usuwane),
- polityka prywatności sama dopisuje te narzędzia i ich ciasteczka,
- zdarzenia konwersji są wysyłane automatycznie: `contact_form_sent` (w GA4 jako `generate_lead`), `contact_email_click`, `contact_phone_click`.

Kody weryfikacyjne Google Search Console i Bing Webmaster Tools wpisz do `GOOGLE_SITE_VERIFICATION` i `BING_SITE_VERIFICATION` (tylko wartość z `content="…"`).

## Adresy, SEO

- `/pl/` przekierowuje na `/pl`, `/privacy/` na `/en/privacy`, a `/pl/privacy` na `/pl/prywatnosc` (301); `/` → `/lt`, `/pl` albo `/en` według języka przeglądarki (302). Nieznane adresy pokazują stronę 404.
- Strona sama tworzy `sitemap.xml`, `robots.txt`, `llms.txt`, linki `canonical` i `hreflang`, Open Graph oraz dane strukturalne JSON-LD.
- Jeśli `/pl` daje 404, serwer nie czyta `.htaccess` (np. nginx). Wtedy ustaw `'pretty_urls' => false` w `config.php` albo dodaj konfigurację z sekcji „nginx”.

## Podgląd na własnym komputerze

W tym folderze uruchom (potrzebne PHP):

```
php -S localhost:8000 router.php
```

i otwórz http://localhost:8000. `router.php` służy tylko do podglądu i robi to, co `.htaccess` na serwerze.

## nginx

```
location ~ ^/(inc|lang|templates|storage)/ { deny all; }
location ~ /\.(?!well-known/) { deny all; }
location ~ ^/(config|router)\.php$ { deny all; }
location ~ \.md$ { deny all; }
location = /sitemap.xml { rewrite ^ /sitemap.php last; }
location = /robots.txt { rewrite ^ /robots.php last; }
location = /llms.txt { rewrite ^ /llms.php last; }
location / { try_files $uri $uri/ /index.php?$query_string; }
```

## Licencje

Czcionka Mona Sans: SIL Open Font License (`assets/fonts/LICENSE-*.txt`). Zdjęcia w przykładach: Unsplash.
