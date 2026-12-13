<?php
$tytul = 'Rezerwacje';
include 'polaczenie.php';
include 'funkcje.php';

// Nowa rezerwacja
if (isset($_POST['rezerwuj'])) {
    $gosc_id  = (int)$_POST['gosc_id'];
    $pokoj_id = (int)$_POST['pokoj_id'];
    $data_od  = htmlspecialchars($_POST['data_od']);
    $data_do  = htmlspecialchars($_POST['data_do']);
    $osoby    = (int)$_POST['osoby'];

    // Ile osób mieści pokój i jaki ma status
    $max_osob = $baza->querySingle("SELECT liczba_osob FROM pokoje WHERE id = $pokoj_id");
    $status   = $baza->querySingle("SELECT status FROM pokoje WHERE id = $pokoj_id");

    // Czy pokój jest już zajęty w tym terminie (terminy nachodzą na siebie)
    $zajety = $baza->querySingle("SELECT COUNT(*) FROM rezerwacje
        WHERE pokoj_id = $pokoj_id AND status IN ('nowa', 'zameldowana')
        AND data_od < '$data_do' AND data_do > '$data_od'");

    if ($gosc_id == 0 || $pokoj_id == 0) {
        $blad = 'Wybierz gościa i pokój.';
    } elseif ($data_od < date('Y-m-d')) {
        $blad = 'Data przyjazdu nie może być w przeszłości.';
    } elseif ($data_do <= $data_od) {
        $blad = 'Data wyjazdu musi być późniejsza niż data przyjazdu.';
    } elseif ($osoby > $max_osob) {
        $blad = "Ten pokój mieści maksymalnie $max_osob os.";
    } elseif ($status == 'remont') {
        $blad = 'Ten pokój jest w remoncie.';
    } elseif ($zajety > 0) {
        $blad = 'Ten pokój jest już zarezerwowany w wybranym terminie.';
    } else {
        $baza->exec("INSERT INTO rezerwacje (gosc_id, pokoj_id, data_od, data_do, liczba_osob)
                     VALUES ($gosc_id, $pokoj_id, '$data_od', '$data_do', $osoby)");
        $komunikat = 'Rezerwacja została dodana.';
    }
}

// Anulowanie rezerwacji
if (isset($_POST['anuluj'])) {
    $id = (int)$_POST['id'];
    $baza->exec("UPDATE rezerwacje SET status = 'anulowana' WHERE id = $id AND status = 'nowa'");
    $komunikat = "Anulowano rezerwację nr $id.";
}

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
                echo '<td>';
                if ($rez['status'] == 'nowa') {
                    echo '<form method="post">';
                    echo '<input type="hidden" name="id" value="' . $rez['id'] . '">';
                    echo '<input type="submit" name="anuluj" value="Anuluj" class="maly usun" onclick="return confirm(\'Anulować rezerwację?\')">';
                    echo '</form>';
                }
                echo '</td>';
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

<script src="walidacja.js"></script>

<?php include 'footer.php'; ?>
