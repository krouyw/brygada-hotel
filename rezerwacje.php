<?php
$tytul = 'Rezerwacje';
include 'polaczenie.php';
include 'funkcje.php';

include 'header.php';
?>

<div class="kolumny">
    <section class="karta">
        <h3>Lista rezerwacji</h3>
        <form method="get" class="filtr">
            <select name="status">
                <option value="">Wszystkie</option>
                <option>nowa</option>
                <option>zameldowana</option>
                <option>zakończona</option>
                <option>anulowana</option>
            </select>
            <input type="submit" value="Pokaż">
        </form>
        <table>
            <tr><th>Nr</th><th>Gość</th><th>Pokój</th><th>Przyjazd</th><th>Wyjazd</th><th>Noce</th><th>Koszt</th><th>Status</th><th></th></tr>
            <?php
            // Lista rezerwacji (z filtrem statusu)
            $warunek = '';
            if (isset($_GET['status']) && $_GET['status'] != '') {
                $filtr = htmlspecialchars($_GET['status']);
                $warunek = "WHERE rezerwacje.status = '$filtr'";
            }

            $wynik = $baza->query("SELECT rezerwacje.*, goscie.imie, goscie.nazwisko, pokoje.numer, pokoje.typ, pokoje.cena
                FROM rezerwacje
                JOIN goscie ON goscie.id = rezerwacje.gosc_id
                JOIN pokoje ON pokoje.id = rezerwacje.pokoj_id
                $warunek
                ORDER BY rezerwacje.data_od DESC");

            while ($rez = $wynik->fetchArray()) {
                $noce = liczba_nocy($rez['data_od'], $rez['data_do']);

                echo '<tr>';
                echo '<td>' . $rez['id'] . '</td>';
                echo '<td>' . $rez['imie'] . ' ' . $rez['nazwisko'] . '</td>';
                echo '<td><b>' . $rez['numer'] . '</b> <small>' . $rez['typ'] . '</small></td>';
                echo '<td>' . data_pl($rez['data_od']) . '</td>';
                echo '<td>' . data_pl($rez['data_do']) . '</td>';
                echo '<td>' . $noce . '</td>';
                echo '<td>' . zl($noce * $rez['cena']) . '</td>';
                echo '<td><span class="status ' . $rez['status'] . '">' . $rez['status'] . '</span></td>';
                echo '<td></td>';
                echo '</tr>';
            }
            ?>
        </table>
    </section>

    <section class="karta waska">
        <h3>Nowa rezerwacja</h3>
        <form method="post" id="formularz">
            <label for="gosc">Gość</label>
            <select id="gosc" name="gosc_id" required>
                <option value="">-- wybierz --</option>
                <?php
                $wynik = $baza->query("SELECT id, imie, nazwisko FROM goscie ORDER BY nazwisko");
                while ($gosc = $wynik->fetchArray()) {
                    echo '<option value="' . $gosc['id'] . '">' . $gosc['nazwisko'] . ' ' . $gosc['imie'] . '</option>';
                }
                ?>
            </select>
            <small><a href="goscie.php">+ dodaj nowego gościa</a></small>

            <label for="pokoj">Pokój</label>
            <select id="pokoj" name="pokoj_id" required>
                <option value="">-- wybierz --</option>
                <?php
                // Pokoje w remoncie nie są pokazywane
                $wynik = $baza->query("SELECT * FROM pokoje WHERE status <> 'remont' ORDER BY numer");
                while ($pokoj = $wynik->fetchArray()) {
                    echo '<option value="' . $pokoj['id'] . '" data-cena="' . $pokoj['cena'] . '" data-osoby="' . $pokoj['liczba_osob'] . '">';
                    echo $pokoj['numer'] . ' - ' . $pokoj['typ'] . ', ' . $pokoj['cena'] . ' zł, do ' . $pokoj['liczba_osob'] . ' os.';
                    echo '</option>';
                }
                ?>
            </select>

            <label for="data_od">Data przyjazdu</label>
            <input type="date" id="data_od" name="data_od" value="<?php echo date('Y-m-d'); ?>" required>
            <label for="data_do">Data wyjazdu</label>
            <input type="date" id="data_do" name="data_do" value="<?php echo date('Y-m-d', strtotime('+1 day')); ?>" required>
            <label for="osoby">Liczba osób</label>
            <input type="number" id="osoby" name="osoby" min="1" max="6" value="1" required>

            <p id="podsumowanie" class="podsumowanie"></p>
            <input type="submit" name="rezerwuj" value="Zarezerwuj">
        </form>
    </section>
</div>

<?php include 'footer.php'; ?>
