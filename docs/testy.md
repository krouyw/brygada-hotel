# Testy aplikacji Hotel Zacisze

Każdy test wykonujemy ręcznie w przeglądarce (XAMPP, http://localhost/hotel/).

Oznaczenia: ✅ działa, ❌ błąd (opis pod tabelą), ⏳ jeszcze nie sprawdzone.

## Pokoje

| Nr | Co robimy | Oczekiwany wynik | Wynik |
|---|---|---|---|
| P1 | Dodać pokój 305, typ Double, 280 zł, 2 osoby | Komunikat „Dodano pokój 305”, pokój jest na liście | ⏳ |
| P2 | Dodać drugi raz pokój 305 | Błąd „Pokój 305 już istnieje” | ⏳ |
| P3 | Dodać pokój o numerze 12 | Błąd „Numer pokoju musi mieć 3 cyfry” | ⏳ |
| P4 | Zmienić status pokoju 305 na „remont” | Komunikat „Zmieniono status pokoju”, nowy kolor statusu | ⏳ |
| P5 | Filtr „remont” nad listą pokoi | Widać tylko pokoje w remoncie | ⏳ |
| P6 | Usunąć pokój 305 | Komunikat „Usunięto pokój” | ⏳ |
| P7 | Usunąć pokój 102 (ma rezerwacje) | Błąd „Nie można usunąć pokoju…”, pokój zostaje | ⏳ |

## Goście

| Nr | Co robimy | Oczekiwany wynik | Wynik |
|---|---|---|---|
| G1 | Dodać gościa Jan Kowalski, telefon 600123123 | Komunikat „Dodano gościa”, gość na liście | ⏳ |
| G2 | Dodać gościa z nazwiskiem O'Brien (z apostrofem) | Gość dodany, nie ma błędu SQL | ⏳ |
| G3 | Dodać gościa z imieniem `<b>Test</b>` | Na liście widać tekst `<b>Test</b>`, a nie pogrubienie | ⏳ |
| G4 | Wpisać „Now” w wyszukiwarkę | Widać tylko gości pasujących do „Now” | ⏳ |
| G5 | Dodać gościa z telefonem „123” | Błąd „Telefon musi mieć co najmniej 9 cyfr” | ⏳ |
| G6 | Usunąć gościa, który ma rezerwacje | Błąd „Nie można usunąć gościa…” | ⏳ |

## Rezerwacje

| Nr | Co robimy | Oczekiwany wynik | Wynik |
|---|---|---|---|
| R1 | Wybrać pokój i daty | Pod formularzem: „Liczba nocy: X, koszt: Y zł” (JavaScript) | ⏳ |
| R2 | Wpisać 4 osoby do pokoju Standard | Komunikat „mieści maksymalnie 2 os.”, formularz się nie wysyła | ⏳ |
| R3 | Data wyjazdu wcześniejsza niż przyjazdu | Błąd, rezerwacja nie zostaje dodana | ⏳ |
| R4 | Rezerwacja pokoju 303 za 20 dni na 3 noce | Komunikat „Rezerwacja została dodana” | ⏳ |
| R5 | Ten sam pokój na nakładające się daty | Błąd „już zarezerwowany w wybranym terminie” | ⏳ |
| R6 | Rezerwacja od dnia wyjazdu poprzedniego gościa | Rezerwacja dodana (to nie jest konflikt) | ⏳ |
| R7 | Pokój 301 (remont) w formularzu | Pokoju 301 nie ma na liście | ⏳ |
| R8 | Anulować rezerwację o statusie „nowa” | Status zmienia się na „anulowana” | ⏳ |

## Meldunki

| Nr | Co robimy | Oczekiwany wynik | Wynik |
|---|---|---|---|
| M1 | Zameldować gościa z dokumentem „AB1” | Błąd „min. 5 znaków” | ⏳ |
| M2 | Zameldować gościa z poprawnym dokumentem | Gość w tabeli „Goście w hotelu”, pokój „zajęty” | ⏳ |
| M3 | Odświeżyć stronę (F5) po zameldowaniu i wysłać formularz ponownie | Błąd „już zameldowany”, gość nie jest meldowany drugi raz | ⏳ |
| M4 | Wymeldować gościa | „Do zapłaty: X zł” = noce × cena, pokój „sprzątanie” | ⏳ |
| M5 | Sprawdzić historię meldunków | Nowy wpis z datą zameldowania i wymeldowania | ⏳ |

## Raporty

| Nr | Co robimy | Oczekiwany wynik | Wynik |
|---|---|---|---|
| RA1 | Wybrać okres i kliknąć „Pokaż” | Przychód zgadza się z sumą kwot z historii meldunków | ⏳ |
| RA2 | Wpisać w adresie `raporty.php?od=abc` | Strona działa, pokazuje domyślny okres | ⏳ |
| RA3 | Data „od” późniejsza niż „do” | Komunikat o błędzie, pokazane ostatnie 30 dni | ⏳ |
| RA4 | Kliknąć „Drukuj” | Podgląd wydruku bez menu i przycisków | ⏳ |

## Ogólne

| Nr | Co robimy | Oczekiwany wynik | Wynik |
|---|---|---|---|
| O1 | Zwęzić okno przeglądarki poniżej 800 px | Kolumny układają się jedna pod drugą | ⏳ |
| O2 | Sprawdzić stronę w walidatorze https://validator.w3.org | Brak błędów HTML | ⏳ |
| O3 | Wykonać zapytania z `baza/kwerendy.txt` w DB Browser for SQLite | Wszystkie wykonują się bez błędów | ⏳ |
| O4 | Usunąć plik `baza/hotel.db` i otworzyć stronę | Baza tworzy się od nowa z danymi przykładowymi | ⏳ |
