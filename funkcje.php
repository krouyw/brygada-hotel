<?php
// Funkcje pomocnicze (Programista logiki)

// Liczba nocy między datą przyjazdu i wyjazdu
function liczba_nocy($data_od, $data_do) {
    $sekundy = strtotime($data_do) - strtotime($data_od);
    return round($sekundy / 86400);
}

// Data po polsku: 2026-11-23 -> 23.11.2026
function data_pl($data) {
    return date('d.m.Y', strtotime($data));
}

// Kwota w złotych: 1400 -> 1 400 zł
function zl($kwota) {
    return number_format($kwota, 0, ',', ' ') . ' zł';
}
