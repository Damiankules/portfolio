# Lista kontrolna: 13 punktów

Status na 30.11.2026. ✅ zrobione · 🟡 przygotowane, czeka na Twój ruch · ⬜ do zrobienia przez Ciebie

| # | Punkt | Status | Co jest zrobione / co zostało |
| --- | --- | --- | --- |
| 1 | Pomysł | ✅ | Strona sprzedaje strony www dla kawiarni, restauracji, barberów i salonów beauty w LT, PL, LV i EE; cel: zapytanie przez formularz, e-mail lub telefon. Analizy konkurencji nie robiłem; wzorem wyglądu był kuriame.lt. |
| 2 | Technologie | ✅ | PHP 8.1+ bez frameworka i bez bazy danych; działa na zwykłym hostingu. |
| 3 | Architektura | ✅ | Adresy `/`, `/pl/`, `/lt/` + polityka prywatności w 3 językach; sekcje w `templates/`, teksty w `lang/`, ustawienia w `config.php` i `.env`. |
| 4 | UI/UX | ✅ | Własny system: jasne tło, Mona Sans + Instrument Serif, jeden pomarańczowy akcent, menu na telefonie, sprawdzone od 320 do 1440 px. |
| 5 | Programowanie | ✅ | Gotowe i przetestowane lokalnie (Chromium: iPhone 13 i komputer 1440 px). |
| 6 | Techniczne SEO | ✅ | sitemap.xml, robots.txt, canonical, title i description w każdym języku, hreflang, Open Graph z obrazkiem, JSON-LD, teksty ALT, semantyczny HTML, przekierowania 301, strona 404, llms.txt. |
| 7 | Bezpieczeństwo | 🟡 | Walidacja i ochrona formularza przed spamem, ochrona przed XSS (escapowanie + Content-Security-Policy), limit wiadomości, nagłówki bezpieczeństwa, sekrety w `.env` (zablokowanym), prywatne foldery zablokowane. SQL injection nie dotyczy (brak bazy). **Ty:** włącz SSL na hostingu i ustaw `SITE_URL` (wtedy działa przekierowanie na HTTPS i HSTS). |
| 8 | Część prawna | 🟡 | Polityka prywatności w 3 językach zgodna z tym, co strona naprawdę robi; okienko zgody (pojawia się tylko, gdy włączysz analitykę); automatyczne usuwanie wiadomości po 12 miesiącach; brak Google Fonts (RODO). **Ty:** wpisz numer działalności (`LEGAL_BUSINESS_ID`) i, jeśli chcesz, adres. Tekst nie był sprawdzany przez prawnika. |
| 9 | Optymalizacja | ✅ | WebP + AVIF, `srcset`, lazy loading, wymiary obrazków, czcionki z preload, cache w `.htaccess`. Lighthouse: wydajność 100 (telefon i komputer), SEO 100, dobre praktyki 100, dostępność 96–97. Jedyny zgłoszony błąd kontrastu to napis „Scroll to explore”, który dzięki efektowi odwracania kolorów jest w rzeczywistości ciemny (fałszywy alarm). Kontrast pozostałych elementów poprawiony do WCAG 2.2 AA. |
| 10 | Testowanie | ✅ | Telefon i komputer, 3 języki, menu, formularz (z JS i bez), limit wiadomości, pułapka na boty, SMTP (logowanie, STARTTLS, złe hasło, zły certyfikat), przekierowania, blokada prywatnych plików, okienko zgody, test dostępności axe, linki. Tylko w Chromium; Safari i Firefox sprawdź na swoich urządzeniach. |
| 11 | Wdrożenie | ⬜ | **Ty:** domena, DNS (rekord A lub serwery nazw hostingu), SSL, wgranie plików, `.env`, test formularza, kopie zapasowe w panelu hostingu (raz w miesiącu pobierz `storage/messages/`). Kroki w README. |
| 12 | Analityka | 🟡 | Gotowe do włączenia przez `.env`: GA4, GTM, Clarity (dopiero po zgodzie), zdarzenia konwersji, kody weryfikacyjne Search Console i Bing. **Ty:** załóż konta, wklej ID, dodaj `sitemap.xml` w Search Console i zaimportuj stronę do Bing Webmaster Tools. |
| 13 | Utrzymanie | ⬜ | **Ty:** monitoring dostępności (np. darmowy UptimeRobot co 5 min), raz w miesiącu Search Console (indeksacja, błędy, pozycje) i GA4 (konwersje). Zależności są tylko dwie: Lenis i czcionki, obie wgrane na serwer, więc nic nie zmieni się samo. |
