-- Baza danych hotelu (SQLite)
-- Programista bazy danych

-- Pokoje
CREATE TABLE pokoje (
    id          INTEGER PRIMARY KEY AUTOINCREMENT,
    numer       TEXT    NOT NULL UNIQUE,
    typ         TEXT    NOT NULL,
    cena        INTEGER NOT NULL,
    liczba_osob INTEGER NOT NULL,
    status      TEXT    NOT NULL DEFAULT 'wolny'
);

-- Goście
CREATE TABLE goscie (
    id           INTEGER PRIMARY KEY AUTOINCREMENT,
    imie         TEXT NOT NULL,
    nazwisko     TEXT NOT NULL,
    telefon      TEXT NOT NULL,
    email        TEXT,
    nr_dokumentu TEXT
);

-- Rezerwacje (daty w formacie RRRR-MM-DD)
CREATE TABLE rezerwacje (
    id          INTEGER PRIMARY KEY AUTOINCREMENT,
    gosc_id     INTEGER NOT NULL REFERENCES goscie(id),
    pokoj_id    INTEGER NOT NULL REFERENCES pokoje(id),
    data_od     TEXT    NOT NULL,
    data_do     TEXT    NOT NULL,
    liczba_osob INTEGER NOT NULL,
    status      TEXT    NOT NULL DEFAULT 'nowa'
);

-- Meldunki (faktyczne zameldowanie i wymeldowanie)
CREATE TABLE meldunki (
    id                INTEGER PRIMARY KEY AUTOINCREMENT,
    rezerwacja_id     INTEGER NOT NULL REFERENCES rezerwacje(id),
    data_zameldowania TEXT    NOT NULL,
    data_wymeldowania TEXT,
    kwota             INTEGER
);

-- Dane przykładowe (daty liczone od dzisiaj)

INSERT INTO pokoje (numer, typ, cena, liczba_osob, status) VALUES
('101', 'Standard',   200, 2, 'wolny'),
('102', 'Standard',   200, 2, 'zajęty'),
('103', 'Double',     280, 2, 'wolny'),
('104', 'Double',     280, 2, 'zajęty'),
('201', 'Double',     280, 2, 'sprzątanie'),
('202', 'Deluxe',     380, 3, 'wolny'),
('203', 'Deluxe',     380, 3, 'zajęty'),
('204', 'Suite',      500, 3, 'wolny'),
('301', 'Suite',      500, 3, 'remont'),
('302', 'Apartament', 700, 4, 'wolny'),
('303', 'Standard',   200, 2, 'wolny'),
('304', 'Apartament', 700, 4, 'zajęty');

INSERT INTO goscie (imie, nazwisko, telefon, email, nr_dokumentu) VALUES
('Anna',      'Nowak',      '600111222', 'anna.nowak@example.com',    'ABC123456'),
('Piotr',     'Mazur',      '601222333', 'piotr.mazur@example.com',   'DEF234567'),
('Katarzyna', 'Pawlak',     '602333444', 'k.pawlak@example.com',      'GHI345678'),
('Tomasz',    'Sikora',     '603444555', 'tomasz.sikora@example.com', 'JKL456789'),
('Olena',     'Kowalenko',  '604555666', 'olena.k@example.com',       'FR1234567'),
('Michał',    'Duda',       '605666777', 'michal.duda@example.com',   'MNO567890'),
('Ewa',       'Zając',      '606777888', 'ewa.zajac@example.com',     'PRS678901'),
('Andrii',    'Bondarenko', '607888999', 'andrii.b@example.com',      'FT7654321'),
('Julia',     'Wróbel',     '608999000', 'julia.wrobel@example.com',  'TUW789012'),
('Marek',     'Kaczmarek',  '609000111', 'marek.k@example.com',       'XYZ890123');

INSERT INTO rezerwacje (gosc_id, pokoj_id, data_od, data_do, liczba_osob, status) VALUES
(1, 1,  date('now', 'localtime', '-30 days'), date('now', 'localtime', '-27 days'), 2, 'zakończona'),
(2, 3,  date('now', 'localtime', '-25 days'), date('now', 'localtime', '-20 days'), 2, 'zakończona'),
(3, 6,  date('now', 'localtime', '-20 days'), date('now', 'localtime', '-18 days'), 3, 'zakończona'),
(4, 10, date('now', 'localtime', '-15 days'), date('now', 'localtime', '-10 days'), 4, 'zakończona'),
(5, 8,  date('now', 'localtime', '-12 days'), date('now', 'localtime', '-9 days'),  2, 'zakończona'),
(1, 4,  date('now', 'localtime', '-8 days'),  date('now', 'localtime', '-5 days'),  2, 'zakończona'),
(6, 5,  date('now', 'localtime', '-3 days'),  date('now', 'localtime'),             2, 'zakończona'),
(7, 7,  date('now', 'localtime', '-45 days'), date('now', 'localtime', '-40 days'), 3, 'anulowana'),
(2, 2,  date('now', 'localtime', '-2 days'),  date('now', 'localtime', '+1 days'),  2, 'zameldowana'),
(8, 4,  date('now', 'localtime', '-1 days'),  date('now', 'localtime', '+2 days'),  1, 'zameldowana'),
(9, 7,  date('now', 'localtime', '-2 days'),  date('now', 'localtime'),             2, 'zameldowana'),
(10, 12, date('now', 'localtime', '-4 days'), date('now', 'localtime', '+3 days'),  4, 'zameldowana'),
(3, 1,  date('now', 'localtime'),             date('now', 'localtime', '+2 days'),  2, 'nowa'),
(6, 8,  date('now', 'localtime', '+1 days'),  date('now', 'localtime', '+4 days'),  2, 'nowa'),
(4, 6,  date('now', 'localtime', '+3 days'),  date('now', 'localtime', '+6 days'),  2, 'nowa'),
(5, 10, date('now', 'localtime', '+7 days'),  date('now', 'localtime', '+10 days'), 3, 'nowa');

INSERT INTO meldunki (rezerwacja_id, data_zameldowania, data_wymeldowania, kwota) VALUES
(1,  date('now', 'localtime', '-30 days') || ' 14:20', date('now', 'localtime', '-27 days') || ' 10:05', 600),
(2,  date('now', 'localtime', '-25 days') || ' 15:10', date('now', 'localtime', '-20 days') || ' 09:40', 1400),
(3,  date('now', 'localtime', '-20 days') || ' 16:45', date('now', 'localtime', '-18 days') || ' 11:00', 760),
(4,  date('now', 'localtime', '-15 days') || ' 14:00', date('now', 'localtime', '-10 days') || ' 10:30', 3500),
(5,  date('now', 'localtime', '-12 days') || ' 18:15', date('now', 'localtime', '-9 days')  || ' 09:50', 1500),
(6,  date('now', 'localtime', '-8 days')  || ' 13:30', date('now', 'localtime', '-5 days')  || ' 10:10', 840),
(7,  date('now', 'localtime', '-3 days')  || ' 15:00', date('now', 'localtime')             || ' 09:15', 840),
(9,  date('now', 'localtime', '-2 days')  || ' 14:40', NULL, NULL),
(10, date('now', 'localtime', '-1 days')  || ' 17:20', NULL, NULL),
(11, date('now', 'localtime', '-2 days')  || ' 16:00', NULL, NULL),
(12, date('now', 'localtime', '-4 days')  || ' 14:10', NULL, NULL);
