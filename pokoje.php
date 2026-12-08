<?php
$tytul = 'Pokoje';
include 'polaczenie.php';
include 'funkcje.php';

include 'header.php';
?>

<div class="kolumny">
    <section class="karta">
        <h3>Lista pokoi</h3>
        <form method="get" class="filtr">
            <select name="status">
                <option value="">Wszystkie statusy</option>
                <option>wolny</option>
                <option>zajęty</option>
                <option>sprzątanie</option>
                <option>remont</option>
            </select>
            <input type="submit" value="Pokaż">
        </form>

        <table>
            <tr><th></th><th>Numer</th><th>Typ</th><th>Cena / noc</th><th>Osoby</th><th>Status</th><th></th></tr>
            <?php
            // Lista pokoi (z filtrem statusu)
            if (isset($_GET['status']) && $_GET['status'] != '') {
                $filtr = htmlspecialchars($_GET['status']);
                $wynik = $baza->query("SELECT * FROM pokoje WHERE status = '$filtr' ORDER BY numer");
            } else {
                $wynik = $baza->query("SELECT * FROM pokoje ORDER BY numer");
            }

            while ($pokoj = $wynik->fetchArray()) {
                $zdjecie = strtolower($pokoj['typ']) . '.jpg';

                echo '<tr>';
                echo '<td><img src="img/' . $zdjecie . '" alt="' . $pokoj['typ'] . '" class="miniatura"></td>';
                echo '<td><b>' . $pokoj['numer'] . '</b></td>';
                echo '<td>' . $pokoj['typ'] . '</td>';
                echo '<td>' . zl($pokoj['cena']) . '</td>';
                echo '<td>' . $pokoj['liczba_osob'] . '</td>';
                echo '<td><span class="status ' . $pokoj['status'] . '">' . $pokoj['status'] . '</span></td>';
                echo '<td></td>';
                echo '</tr>';
            }
            ?>
        </table>
    </section>

    <section class="karta waska">
        <h3>Dodaj pokój</h3>
        <form method="post">
            <label for="numer">Numer pokoju</label>
            <input type="text" id="numer" name="numer" placeholder="np. 305" required>
            <label for="typ">Typ</label>
            <select id="typ" name="typ">
                <option>Standard</option>
                <option>Double</option>
                <option>Deluxe</option>
                <option>Suite</option>
                <option>Apartament</option>
            </select>
            <label for="cena">Cena za noc (zł)</label>
            <input type="number" id="cena" name="cena" min="1" required>
            <label for="osoby">Liczba osób</label>
            <input type="number" id="osoby" name="osoby" min="1" max="6" value="2" required>
            <input type="submit" name="dodaj" value="Dodaj pokój">
        </form>
    </section>
</div>

<?php include 'footer.php'; ?>
