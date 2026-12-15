<?php
$tytul = 'Meldunki';
include 'polaczenie.php';
include 'funkcje.php';
include 'header.php';
?>

<div class="kolumny">
    <section class="karta">
        <h3>Do zameldowania</h3>
        <table>
            <tr><th>Pokój</th><th>Gość</th><th>Przyjazd</th><th>Nr dokumentu</th></tr>
            <!-- Przykładowy wiersz: zostanie zastąpiony danymi z bazy -->
            <tr>
                <td><b>101</b></td>
                <td>Katarzyna Pawlak</td>
                <td>01.12.2026</td>
                <td><form method="post" class="w-linii"><input type="text" name="dokument" class="krotkie"><input type="submit" name="zamelduj" value="Zamelduj" class="maly"></form></td>
            </tr>
        </table>
    </section>

    <section class="karta">
        <h3>Goście w hotelu</h3>
        <table>
            <tr><th>Pokój</th><th>Gość</th><th>Wyjazd</th><th>Do zapłaty</th><th></th></tr>
            <!-- Przykładowy wiersz: zostanie zastąpiony danymi z bazy -->
            <tr>
                <td><b>102</b></td>
                <td>Piotr Mazur</td>
                <td>04.12.2026</td>
                <td>600 zł</td>
                <td><form method="post"><input type="submit" name="wymelduj" value="Wymelduj" class="maly"></form></td>
            </tr>
        </table>
    </section>
</div>

<section class="karta">
    <h3>Historia meldunków</h3>
    <table>
        <tr><th>Gość</th><th>Pokój</th><th>Zameldowanie</th><th>Wymeldowanie</th><th>Kwota</th></tr>
        <!-- Przykładowy wiersz: zostanie zastąpiony danymi z bazy -->
        <tr>
            <td>Anna Nowak</td>
            <td>101</td>
            <td>01.11.2026 14:20</td>
            <td>04.11.2026 10:05</td>
            <td>600 zł</td>
        </tr>
    </table>
</section>

<?php include 'footer.php'; ?>
