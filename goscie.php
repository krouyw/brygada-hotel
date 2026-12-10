<?php
$tytul = 'Goście';
include 'polaczenie.php';
include 'funkcje.php';

include 'header.php';
?>

<div class="kolumny">
    <section class="karta">
        <h3>Lista gości</h3>
        <form method="get" class="filtr">
            <input type="text" name="szukaj" placeholder="Szukaj po imieniu lub nazwisku">
            <input type="submit" value="Szukaj">
        </form>
        <table>
            <tr><th>Imię i nazwisko</th><th>Telefon</th><th>E-mail</th><th>Dokument</th><th>Rezerwacje</th><th></th></tr>
            <?php
            // Lista gości z liczbą rezerwacji (i wyszukiwanie)
            $szukaj = '';
            if (isset($_GET['szukaj'])) {
                $szukaj = htmlspecialchars(trim($_GET['szukaj']));
            }

            $wynik = $baza->query("SELECT goscie.*, COUNT(rezerwacje.id) AS ile
                FROM goscie
                LEFT JOIN rezerwacje ON rezerwacje.gosc_id = goscie.id
                WHERE goscie.imie LIKE '%$szukaj%' OR goscie.nazwisko LIKE '%$szukaj%'
                GROUP BY goscie.id
                ORDER BY goscie.nazwisko");

            while ($gosc = $wynik->fetchArray()) {
                echo '<tr>';
                echo '<td><b>' . $gosc['imie'] . ' ' . $gosc['nazwisko'] . '</b></td>';
                echo '<td>' . $gosc['telefon'] . '</td>';
                echo '<td>' . $gosc['email'] . '</td>';
                echo '<td>' . $gosc['nr_dokumentu'] . '</td>';
                echo '<td>' . $gosc['ile'] . '</td>';
                echo '<td></td>';
                echo '</tr>';
            }
            ?>
        </table>
    </section>

    <section class="karta waska">
        <h3>Dodaj gościa</h3>
        <form method="post">
            <label for="imie">Imię</label>
            <input type="text" id="imie" name="imie" required>
            <label for="nazwisko">Nazwisko</label>
            <input type="text" id="nazwisko" name="nazwisko" required>
            <label for="telefon">Telefon</label>
            <input type="text" id="telefon" name="telefon" placeholder="600100200" required>
            <label for="email">E-mail</label>
            <input type="email" id="email" name="email">
            <label for="dokument">Nr dowodu / paszportu</label>
            <input type="text" id="dokument" name="dokument">
            <input type="submit" name="dodaj" value="Dodaj gościa">
        </form>
    </section>
</div>

<?php include 'footer.php'; ?>
