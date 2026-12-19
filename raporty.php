<?php
$tytul = 'Raporty';
include 'polaczenie.php';
include 'funkcje.php';
include 'header.php';

// Okres raportu: domyślnie ostatnie 30 dni
$od = date('Y-m-d', strtotime('-30 days'));
$do = date('Y-m-d');

// Daty z formularza przyjmujemy tylko wtedy, gdy są poprawne (strtotime zwraca false dla złej daty)
if (!empty($_GET['od']) && strtotime($_GET['od']) != false) {
    $od = date('Y-m-d', strtotime($_GET['od']));
}
if (!empty($_GET['do']) && strtotime($_GET['do']) != false) {
    $do = date('Y-m-d', strtotime($_GET['do']));
}
if ($od > $do) {
    echo '<p class="komunikat blad">Data "od" jest późniejsza niż "do" — pokazuję ostatnie 30 dni.</p>';
    $od = date('Y-m-d', strtotime('-30 days'));
    $do = date('Y-m-d');
}
?>

<section class="kafelki">
    <?php
    // Obłożenie: ile pokoi jest zajętych (bez pokoi w remoncie)
    $wszystkie = $baza->querySingle("SELECT COUNT(*) FROM pokoje WHERE status <> 'remont'");
    $zajete    = $baza->querySingle("SELECT COUNT(*) FROM pokoje WHERE status = 'zajęty'");
    $oblozenie = 0;
    if ($wszystkie > 0) {
        $oblozenie = round($zajete / $wszystkie * 100);
    }

    // Przychód i liczba pobytów w wybranym okresie
    $przychod = $baza->querySingle("SELECT IFNULL(SUM(kwota), 0) FROM meldunki WHERE date(data_wymeldowania) BETWEEN '$od' AND '$do'");
    $pobyty   = $baza->querySingle("SELECT COUNT(*) FROM meldunki WHERE date(data_wymeldowania) BETWEEN '$od' AND '$do'");

    echo '<div class="kafelek"><span>Obłożenie teraz</span><b>' . $oblozenie . '%</b><small>' . $zajete . ' z ' . $wszystkie . ' pokoi</small></div>';
    echo '<div class="kafelek"><span>Przychód w okresie</span><b>' . zl($przychod) . '</b><small>' . data_pl($od) . ' - ' . data_pl($do) . '</small></div>';
    echo '<div class="kafelek"><span>Zakończone pobyty</span><b>' . $pobyty . '</b><small>w wybranym okresie</small></div>';
    ?>
</section>

<section class="karta">
    <form method="get" class="filtr">
        <label for="od">Okres od</label>
        <input type="date" id="od" name="od" value="<?php echo $od; ?>">
        <label for="do">do</label>
        <input type="date" id="do" name="do" value="<?php echo $do; ?>">
        <input type="submit" value="Pokaż">
        <button type="button" onclick="window.print()">Drukuj</button>
    </form>
</section>

<div class="kolumny rowne">
    <section class="karta">
        <h3>Przychód wg typu pokoju</h3>
        <table>
            <tr><th>Typ</th><th>Pobyty</th><th>Przychód</th></tr>
            <?php
            $wynik = $baza->query("SELECT pokoje.typ, COUNT(meldunki.id) AS pobyty, SUM(meldunki.kwota) AS przychod
                FROM meldunki
                JOIN rezerwacje ON rezerwacje.id = meldunki.rezerwacja_id
                JOIN pokoje ON pokoje.id = rezerwacje.pokoj_id
                WHERE meldunki.kwota IS NOT NULL
                GROUP BY pokoje.typ
                ORDER BY przychod DESC");

            while ($wiersz = $wynik->fetchArray()) {
                echo '<tr><td>' . $wiersz['typ'] . '</td><td>' . $wiersz['pobyty'] . '</td><td>' . zl($wiersz['przychod']) . '</td></tr>';
            }
            ?>
        </table>
    </section>

    <section class="karta">
        <h3>Stan pokoi</h3>
        <table>
            <tr><th>Status</th><th>Liczba</th></tr>
            <?php
            $wynik = $baza->query("SELECT status, COUNT(*) AS ile FROM pokoje GROUP BY status");
            while ($wiersz = $wynik->fetchArray()) {
                echo '<tr><td><span class="status ' . $wiersz['status'] . '">' . $wiersz['status'] . '</span></td><td>' . $wiersz['ile'] . '</td></tr>';
            }
            ?>
        </table>
    </section>

    <section class="karta">
        <h3>Rezerwacje wg statusu</h3>
        <table>
            <tr><th>Status</th><th>Liczba</th></tr>
            <?php
            $wynik = $baza->query("SELECT status, COUNT(*) AS ile FROM rezerwacje GROUP BY status");
            while ($wiersz = $wynik->fetchArray()) {
                echo '<tr><td><span class="status ' . $wiersz['status'] . '">' . $wiersz['status'] . '</span></td><td>' . $wiersz['ile'] . '</td></tr>';
            }
            ?>
        </table>
    </section>

    <section class="karta">
        <h3>Najczęstsi goście</h3>
        <table>
            <tr><th>Gość</th><th>Rezerwacje</th></tr>
            <?php
            $wynik = $baza->query("SELECT goscie.imie, goscie.nazwisko, COUNT(rezerwacje.id) AS ile
                FROM goscie
                JOIN rezerwacje ON rezerwacje.gosc_id = goscie.id
                WHERE rezerwacje.status <> 'anulowana'
                GROUP BY goscie.id
                ORDER BY ile DESC
                LIMIT 5");

            while ($wiersz = $wynik->fetchArray()) {
                echo '<tr><td>' . $wiersz['imie'] . ' ' . $wiersz['nazwisko'] . '</td><td>' . $wiersz['ile'] . '</td></tr>';
            }
            ?>
        </table>
    </section>
</div>

<?php include 'footer.php'; ?>
