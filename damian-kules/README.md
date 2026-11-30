# Damian Kules: strona w PHP

Ta sama strona co wersja HTML (animacje, demo z kursorami, galeria „Scroll to explore”, menu, kopiowanie), ale:

- każdy język ma własny adres: `/` (EN), `/pl/`, `/lt/`, a tekst jest od razu w HTML-u, więc Google widzi wszystkie trzy wersje;
- formularz kontaktowy wysyła wiadomość na e-mail i zapisuje jej kopię;
- teksty, ustawienia i sekcje są w osobnych plikach;
- zdjęcia są zwykłymi plikami WebP, a nie wklejonym kodem.

Wymagania: hosting z **PHP 8.1 lub nowszym** (Apache albo LiteSpeed, jak na większości hostingów w PL i LT). Baza danych nie jest potrzebna.

## Jak wrzucić na hosting

1. Otwórz `config.php` i ustaw:
   - `site_url`: adres strony, np. `https://damiankules.lt` (bez `/` na końcu),
   - `mail.from`: adres w Twojej domenie, np. `strona@damiankules.lt` (z takiego adresu przychodzą wiadomości z formularza; adres z innej domeny często trafia do spamu).
2. Wgraj **całą zawartość** tego folderu (razem z ukrytym plikiem `.htaccess`) do katalogu strony na serwerze, zwykle `public_html`. Możesz to zrobić przez FTP (np. FileZilla) albo przez menedżer plików w panelu hostingu.
3. Folder `storage/` musi mieć prawo zapisu (zwykle ma; jeśli nie, ustaw uprawnienia 755).
4. Wejdź na stronę i wyślij sobie wiadomość z formularza. Jeśli e-mail nie przyjdzie w ciągu kilku minut, zajrzyj do spamu i przeczytaj „Gdy wiadomości nie dochodzą” niżej.

## Co gdzie jest

| Co zmienić | Plik |
| --- | --- |
| E-mail, telefon, adres strony, języki, wysyłka maili | `config.php` |
| Wszystkie teksty na stronie | `lang/en.php`, `lang/pl.php`, `lang/lt.php` |
| Przykładowe strony w demo (kawiarnia, barber, salon, restauracja) | `assets/js/demo-data.js` |
| Wygląd (kolory, czcionki, odstępy) | `assets/css/style.css` (kolory na górze, w `:root`) |
| Animacje i działanie strony | `assets/js/main.js` |
| Zdjęcia | `assets/img/` |
| Układ sekcji (HTML) | `templates/sections/*.php`, nagłówek i stopka w `templates/partials/` |
| Odbiór formularza | `contact.php` |

W plikach `lang/*.php` zmieniaj tylko tekst w cudzysłowach po prawej stronie strzałki `=>`. Jeśli w tekście jest apostrof `'`, poprzedź go ukośnikiem: `\'`.

## Formularz kontaktowy

- Każda wiadomość idzie na adres `email` z `config.php`. Jeśli klient wpisał e-mail, możesz po prostu kliknąć „Odpowiedz”.
- Kopia każdej wiadomości trafia do `storage/messages/RRRR-MM.jsonl` (jedna linia na wiadomość). Ten folder jest zablokowany dla odwiedzających.
- Ochrona przed spamem: ukryte pole-pułapka, podpisany znacznik czasu i limit jednej wiadomości na minutę z jednego adresu. Adres IP zapisuje się tylko jako skrót (hash), w pliku `storage/ratelimit.json`.
- Formularz działa też bez JavaScriptu (zwykłe wysłanie i powrót na stronę z komunikatem).

### Gdy wiadomości nie dochodzą

1. Ustaw `mail.from` na adres w swojej domenie i utwórz taką skrzynkę w panelu hostingu.
2. Sprawdź plik `storage/mail-errors.log`. Jeśli jest w nim wpis, serwer odmówił wysłania maila, ale wiadomość i tak jest zapisana w `storage/messages/`.
3. Niektóre hostingi wyłączają funkcję `mail()`. Wtedy napisz do pomocy technicznej hostingu, żeby ją włączyli, albo ustaw `'enabled' => false` i czytaj wiadomości z `storage/messages/`.

## Języki i adresy

- `/` to angielski (pierwszy język w `config.php`), `/pl/` to polski, a `/lt/` litewski.
- Jeśli `/pl/` pokazuje błąd 404, serwer nie czyta `.htaccess` (np. nginx). Ustaw wtedy `'pretty_urls' => false` w `config.php`: języki będą pod `?lang=pl` i `?lang=lt`.
- Strona sama tworzy `sitemap.xml`, `robots.txt`, linki `hreflang` i podgląd do udostępniania (`assets/img/og.jpg`). Po publikacji dodaj `https://twojadomena/sitemap.xml` w Google Search Console.

## Podgląd na własnym komputerze

Potrzebujesz zainstalowanego PHP. W tym folderze uruchom:

```
php -S localhost:8000 router.php
```

i otwórz http://localhost:8000. Plik `router.php` służy tylko do takiego podglądu i robi to, co `.htaccess` na serwerze. Na komputerze maile się nie wysyłają, ale wiadomości zapisują się w `storage/messages/`.

## nginx

Jeśli Twój serwer to nginx, dodaj do konfiguracji strony:

```
location ~ ^/(inc|lang|templates|storage)/ { deny all; }
location ~ ^/(config|router)\.php$ { deny all; }
location = /sitemap.xml { rewrite ^ /sitemap.php last; }
location = /robots.txt { rewrite ^ /robots.php last; }
location / { try_files $uri $uri/ /index.php?$query_string; }
```
