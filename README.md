# Hotel Zacisze — system obsługi hotelu

Projekt zespołowy, temat **11. Hotel**: pokoje, rezerwacje, meldunki, raporty.

Aplikacja internetowa dla recepcji hotelu: obsługa pokoi i gości, rezerwacje, zameldowanie i wymeldowanie, raporty.

## Zespół

| Rola | Osoba | Zadania |
|---|---|---|
| Programista UI | Dmytro | formularze, kontrolki, wygląd |
| Programista logiki | Ustin | operacje na danych, walidacja |
| Programista bazy danych | Siamion | baza SQLite, zapytania |
| Tester / dokumentalista | Ulian | testy, instrukcja użytkownika, prezentacja |

## Technologie

- HTML5, CSS, JavaScript
- PHP 8 (klasa `SQLite3`)
- baza danych **SQLite** (jeden plik `baza/hotel.db`)
- XAMPP (serwer Apache z PHP)

## Jak uruchomić

1. W XAMPP uruchomić **Apache** (MySQL nie jest potrzebny).
2. Skopiować projekt do folderu `htdocs/hotel` (albo sklonować tam repozytorium).
3. Otworzyć http://localhost/hotel/

Przy pierwszym uruchomieniu baza `baza/hotel.db` tworzy się sama z pliku `baza/hotel.sql`. Żeby wrócić do danych przykładowych, wystarczy usunąć plik `baza/hotel.db`.

## Postęp prac

| Moduł | Zakres | Stan |
|---|---|---|
| 1. Start | wygląd strony, baza danych, funkcje pomocnicze, plan testów | ✅ gotowe |
| 2. Pokoje | lista pokoi, dodawanie, zmiana statusu, usuwanie | ✅ gotowe |
| 3. Goście | lista gości, wyszukiwanie, dodawanie, usuwanie | ✅ gotowe |
| 4. Rezerwacje | nowa rezerwacja ze sprawdzeniem terminu, anulowanie | ✅ gotowe |
| 5. Meldunki | zameldowanie, wymeldowanie z wyliczeniem kwoty, historia | ✅ gotowe |
| 6. Raporty i dokumentacja | obłożenie, przychód, statystyki, instrukcja, prezentacja | 🔧 w trakcie |

## Dziennik prac

### Moduł 1: Start

- **UI:** szablon strony (nagłówek z menu, stopka), arkusz stylów `styl.css`, strona główna.
- **Baza:** 4 tabele w `baza/hotel.sql` z danymi przykładowymi, połączenie `polaczenie.php`, liczby na stronie głównej.
- **Logika:** funkcje pomocnicze `funkcje.php`, wyświetlanie komunikatów i błędów.
- **Testy:** plan testów `docs/testy.md`.

### Moduł 2: Pokoje

- **UI:** strona `pokoje.php` — formularz dodawania pokoju i tabela ze zdjęciami.
- **Baza:** lista pokoi z bazy, filtr statusu, pierwsze zapytania w `baza/kwerendy.txt`.
- **Logika:** dodawanie pokoju z walidacją, zmiana statusu, usuwanie (tylko bez rezerwacji).
- **Testy:** 7 testów, wszystkie ✅.

### Moduł 3: Goście

- **UI:** strona `goscie.php` — formularz, wyszukiwarka, tabela.
- **Baza:** lista gości z liczbą rezerwacji (LEFT JOIN, GROUP BY), wyszukiwanie (LIKE).
- **Logika:** dodawanie gościa z walidacją, zabezpieczenie tekstu (`htmlspecialchars`), usuwanie.
- **Testy:** 6 testów, wszystkie ✅.

### Moduł 4: Rezerwacje

- **UI:** strona `rezerwacje.php` — formularz rezerwacji i tabela.
- **Baza:** lista rezerwacji (JOIN trzech tabel), goście i pokoje w formularzu.
- **Logika:** sprawdzanie dat, liczby osób i wolnego terminu, anulowanie, podsumowanie kosztu w JavaScript (`walidacja.js`).
- **Testy:** 8 testów, wszystkie ✅.

### Moduł 5: Meldunki

- **UI:** strona `meldunki.php` — tabele „Do zameldowania”, „Goście w hotelu”, „Historia”.
- **Baza:** listy z bazy.
- **Logika:** zameldowanie z numerem dokumentu, wymeldowanie z wyliczeniem kwoty (noce × cena), zmiana statusu pokoju.
- **Testy:** 5 testów, wszystkie ✅.

## Dokumentacja

- [Testy](docs/testy.md) — plan i wyniki testów

## Struktura plików

```
index.php, pokoje.php, goscie.php,     strony aplikacji
rezerwacje.php, meldunki.php, raporty.php
header.php, footer.php                 wspólny nagłówek z menu i stopka
polaczenie.php                         połączenie z bazą SQLite
funkcje.php                            funkcje pomocnicze
styl.css                               wygląd strony
walidacja.js                           sprawdzanie formularza rezerwacji
img/                                   zdjęcia
baza/hotel.sql                         tabele i dane przykładowe
baza/kwerendy.txt                      przykładowe zapytania SQL
docs/                                  testy, instrukcja, prezentacja
```
