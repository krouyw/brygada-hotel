<?php
$tytul = 'Meldunki';
include 'polaczenie.php';
include 'funkcje.php';

// Zameldowanie gościa
if (isset($_POST['zamelduj'])) {
    $id       = (int)$_POST['id'];
    $dokument = htmlspecialchars(strtoupper(trim($_POST['dokument'])));

    $status   = $baza->querySingle("SELECT status FROM rezerwacje WHERE id = $id");

    if ($status != 'nowa') {
        $blad = 'Ten gość jest już zameldowany.';
    } elseif (strlen($dokument) < 5) {
        $blad = 'Podaj numer dokumentu gościa (min. 5 znaków).';
    } else {
        $gosc_id  = $baza->querySingle("SELECT gosc_id FROM rezerwacje WHERE id = $id");
        $pokoj_id = $baza->querySingle("SELECT pokoj_id FROM rezerwacje WHERE id = $id");

        $baza->exec("UPDATE goscie SET nr_dokumentu = '$dokument' WHERE id = $gosc_id");
        $baza->exec("INSERT INTO meldunki (rezerwacja_id, data_zameldowania) VALUES ($id, datetime('now', 'localtime'))");
        $baza->exec("UPDATE rezerwacje SET status = 'zameldowana' WHERE id = $id");
        $baza->exec("UPDATE pokoje SET status = 'zajęty' WHERE id = $pokoj_id");
        $komunikat = 'Gość został zameldowany.';
    }
}

// Wymeldowanie gościa: kwota = liczba nocy x cena pokoju
if (isset($_POST['wymelduj'])) {
    $id  = (int)$_POST['id'];
    $rez = $baza->querySingle("SELECT rezerwacje.*, pokoje.cena FROM rezerwacje
        JOIN pokoje ON pokoje.id = rezerwacje.pokoj_id
        WHERE rezerwacje.id = $id", true);

    if ($rez['status'] != 'zameldowana') {
        $blad = 'Ten gość jest już wymeldowany.';
    } else {
        $kwota    = liczba_nocy($rez['data_od'], $rez['data_do']) * $rez['cena'];
        $pokoj_id = $rez['pokoj_id'];

        $baza->exec("UPDATE meldunki SET data_wymeldowania = datetime('now', 'localtime'), kwota = $kwota WHERE rezerwacja_id = $id");
        $baza->exec("UPDATE rezerwacje SET status = 'zakończona' WHERE id = $id");
        $baza->exec("UPDATE pokoje SET status = 'sprzątanie' WHERE id = $pokoj_id");
        $komunikat = 'Gość wymeldowany. Do zapłaty: ' . zl($kwota) . '.';
    }
}

include 'header.php';

$dzis = date('Y-m-d');
?>

<div class="kolumny">
    <section class="karta">
        <h3>Do zameldowania</h3>
        <table>
            <tr><th>Pokój</th><th>Gość</th><th>Przyjazd</th><th>Nr dokumentu</th></tr>
            <?php
            // Rezerwacje z przyjazdem dziś lub wcześniej
            $wynik = $baza->query("SELECT rezerwacje.*, goscie.imie, goscie.nazwisko, goscie.nr_dokumentu, pokoje.numer
                FROM rezerwacje
                JOIN goscie ON goscie.id = rezerwacje.gosc_id
                JOIN pokoje ON pokoje.id = rezerwacje.pokoj_id
                WHERE rezerwacje.status = 'nowa' AND rezerwacje.data_od <= '$dzis'
                ORDER BY rezerwacje.data_od");

            while ($rez = $wynik->fetchArray()) {
                echo '<tr>';
                echo '<td><b>' . $rez['numer'] . '</b></td>';
                echo '<td>' . $rez['imie'] . ' ' . $rez['nazwisko'] . '</td>';
                echo '<td>' . data_pl($rez['data_od']) . '</td>';
                echo '<td>';
                echo '<form method="post" class="w-linii">';
                echo '<input type="hidden" name="id" value="' . $rez['id'] . '">';
                echo '<input type="text" name="dokument" value="' . $rez['nr_dokumentu'] . '" class="krotkie" required>';
                echo '<input type="submit" name="zamelduj" value="Zamelduj" class="maly">';
                echo '</form>';
                echo '</td>';
                echo '</tr>';
            }
            ?>
        </table>
    </section>

    <section class="karta">
        <h3>Goście w hotelu</h3>
        <table>
            <tr><th>Pokój</th><th>Gość</th><th>Wyjazd</th><th>Do zapłaty</th><th></th></tr>
            <?php
            // Goście, którzy teraz mieszkają w hotelu
            $wynik = $baza->query("SELECT rezerwacje.*, goscie.imie, goscie.nazwisko, pokoje.numer, pokoje.cena
                FROM rezerwacje
                JOIN goscie ON goscie.id = rezerwacje.gosc_id
                JOIN pokoje ON pokoje.id = rezerwacje.pokoj_id
                WHERE rezerwacje.status = 'zameldowana'
                ORDER BY rezerwacje.data_do");

            while ($rez = $wynik->fetchArray()) {
                $do_zaplaty = liczba_nocy($rez['data_od'], $rez['data_do']) * $rez['cena'];

                echo '<tr>';
                echo '<td><b>' . $rez['numer'] . '</b></td>';
                echo '<td>' . $rez['imie'] . ' ' . $rez['nazwisko'] . '</td>';
                echo '<td>' . data_pl($rez['data_do']) . '</td>';
                echo '<td>' . zl($do_zaplaty) . '</td>';
                echo '<td>';
                echo '<form method="post">';
                echo '<input type="hidden" name="id" value="' . $rez['id'] . '">';
                echo '<input type="submit" name="wymelduj" value="Wymelduj" class="maly">';
                echo '</form>';
                echo '</td>';
                echo '</tr>';
            }
            ?>
        </table>
    </section>
</div>

<section class="karta">
    <h3>Historia meldunków</h3>
    <table>
        <tr><th>Gość</th><th>Pokój</th><th>Zameldowanie</th><th>Wymeldowanie</th><th>Kwota</th></tr>
        <?php
        // Ostatnie 20 meldunków
        $wynik = $baza->query("SELECT meldunki.*, goscie.imie, goscie.nazwisko, pokoje.numer
            FROM meldunki
            JOIN rezerwacje ON rezerwacje.id = meldunki.rezerwacja_id
            JOIN goscie ON goscie.id = rezerwacje.gosc_id
            JOIN pokoje ON pokoje.id = rezerwacje.pokoj_id
            ORDER BY meldunki.data_zameldowania DESC
            LIMIT 20");

        while ($m = $wynik->fetchArray()) {
            echo '<tr>';
            echo '<td>' . $m['imie'] . ' ' . $m['nazwisko'] . '</td>';
            echo '<td>' . $m['numer'] . '</td>';
            echo '<td>' . date('d.m.Y H:i', strtotime($m['data_zameldowania'])) . '</td>';
            if ($m['data_wymeldowania'] == null) {
                echo '<td><span class="status zameldowana">w hotelu</span></td>';
                echo '<td>-</td>';
            } else {
                echo '<td>' . date('d.m.Y H:i', strtotime($m['data_wymeldowania'])) . '</td>';
                echo '<td>' . zl($m['kwota']) . '</td>';
            }
            echo '</tr>';
        }
        ?>
    </table>
</section>

<?php include 'footer.php'; ?>
