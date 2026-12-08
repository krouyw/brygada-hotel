<?php
$tytul = 'Pokoje';
include 'polaczenie.php';
include 'funkcje.php';

// Dodawanie pokoju
if (isset($_POST['dodaj'])) {
    // htmlspecialchars zamienia znaki < > ' " na bezpieczne (chroni stronę i zapytanie SQL)
    $numer = htmlspecialchars(trim($_POST['numer']));
    $typ   = htmlspecialchars($_POST['typ']);
    $cena  = (int)$_POST['cena'];
    $osoby = (int)$_POST['osoby'];

    $ile = $baza->querySingle("SELECT COUNT(*) FROM pokoje WHERE numer = '$numer'");

    if (strlen($numer) != 3 || !ctype_digit($numer)) {
        $blad = 'Numer pokoju musi mieć 3 cyfry, np. 105.';
    } elseif ($ile > 0) {
        $blad = "Pokój $numer już istnieje.";
    } elseif ($cena <= 0) {
        $blad = 'Cena musi być większa od 0.';
    } elseif ($osoby < 1 || $osoby > 6) {
        $blad = 'Liczba osób musi być od 1 do 6.';
    } else {
        $baza->exec("INSERT INTO pokoje (numer, typ, cena, liczba_osob) VALUES ('$numer', '$typ', $cena, $osoby)");
        $komunikat = "Dodano pokój $numer.";
    }
}

// Zmiana statusu pokoju
if (isset($_POST['zmien'])) {
    $id     = (int)$_POST['id'];
    $status = htmlspecialchars($_POST['status']);
    $baza->exec("UPDATE pokoje SET status = '$status' WHERE id = $id");
    $komunikat = 'Zmieniono status pokoju.';
}

// Usuwanie pokoju (tylko gdy nie ma rezerwacji)
if (isset($_POST['usun'])) {
    $id  = (int)$_POST['id'];
    $ile = $baza->querySingle("SELECT COUNT(*) FROM rezerwacje WHERE pokoj_id = $id");

    if ($ile > 0) {
        $blad = 'Nie można usunąć pokoju, który ma rezerwacje. Ustaw status "remont".';
    } else {
        $baza->exec("DELETE FROM pokoje WHERE id = $id");
        $komunikat = 'Usunięto pokój.';
    }
}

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
                echo '<td>';
                echo '<form method="post" class="w-linii">';
                echo '<input type="hidden" name="id" value="' . $pokoj['id'] . '">';
                echo '<select name="status"><option>wolny</option><option>zajęty</option><option>sprzątanie</option><option>remont</option></select>';
                echo '<input type="submit" name="zmien" value="Zmień" class="maly">';
                echo '<input type="submit" name="usun" value="Usuń" class="maly usun" onclick="return confirm(\'Usunąć pokój?\')">';
                echo '</form>';
                echo '</td>';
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
