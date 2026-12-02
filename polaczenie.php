<?php
// Połączenie z bazą danych SQLite (Programista bazy danych)
// Cała baza to jeden plik: baza/hotel.db
// Jeśli tego pliku jeszcze nie ma, tworzymy go z pliku baza/hotel.sql

$nowa_baza = !file_exists('baza/hotel.db');

$baza = new SQLite3('baza/hotel.db');

if ($nowa_baza) {
    $baza->exec(file_get_contents('baza/hotel.sql'));
}
