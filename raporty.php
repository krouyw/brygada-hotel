<?php
$tytul = 'Raporty';
include 'polaczenie.php';
include 'funkcje.php';
include 'header.php';
?>

<section class="kafelki">
    <div class="kafelek"><span>Obłożenie teraz</span><b>-</b><small>zajęte pokoje</small></div>
    <div class="kafelek"><span>Przychód w okresie</span><b>-</b><small>wybrany okres</small></div>
    <div class="kafelek"><span>Zakończone pobyty</span><b>-</b><small>w wybranym okresie</small></div>
</section>

<section class="karta">
    <form method="get" class="filtr">
        <label for="od">Okres od</label>
        <input type="date" id="od" name="od">
        <label for="do">do</label>
        <input type="date" id="do" name="do">
        <input type="submit" value="Pokaż">
    </form>
</section>

<div class="kolumny rowne">
    <section class="karta">
        <h3>Przychód wg typu pokoju</h3>
        <table>
            <tr><th>Typ</th><th>Pobyty</th><th>Przychód</th></tr>
        </table>
    </section>

    <section class="karta">
        <h3>Stan pokoi</h3>
        <table>
            <tr><th>Status</th><th>Liczba</th></tr>
        </table>
    </section>

    <section class="karta">
        <h3>Rezerwacje wg statusu</h3>
        <table>
            <tr><th>Status</th><th>Liczba</th></tr>
        </table>
    </section>

    <section class="karta">
        <h3>Najczęstsi goście</h3>
        <table>
            <tr><th>Gość</th><th>Rezerwacje</th></tr>
        </table>
    </section>
</div>

<?php include 'footer.php'; ?>
