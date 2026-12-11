<?php
$tytul = 'Goście';
include 'polaczenie.php';
include 'funkcje.php';

// Dodawanie gościa
if (isset($_POST['dodaj'])) {
    $imie     = htmlspecialchars(trim($_POST['imie']));
    $nazwisko = htmlspecialchars(trim($_POST['nazwisko']));
    $telefon  = htmlspecialchars(trim($_POST['telefon']));
    $email    = htmlspecialchars(trim($_POST['email']));
    $dokument = htmlspecialchars(strtoupper(trim($_POST['dokument'])));

    if (strlen($imie) < 2) {
        $blad = 'Podaj imię.';
    } elseif (strlen($nazwisko) < 2) {
        $blad = 'Podaj nazwisko.';
    } elseif (strlen($telefon) < 9) {
        $blad = 'Telefon musi mieć co najmniej 9 cyfr.';
    } else {
        $baza->exec("INSERT INTO goscie (imie, nazwisko, telefon, email, nr_dokumentu)
                     VALUES ('$imie', '$nazwisko', '$telefon', '$email', '$dokument')");
        $komunikat = "Dodano gościa: $imie $nazwisko.";
    }
}

// Usuwanie gościa (tylko gdy nie ma rezerwacji)
if (isset($_POST['usun'])) {
    $id  = (int)$_POST['id'];
    $ile = $baza->querySingle("SELECT COUNT(*) FROM rezerwacje WHERE gosc_id = $id");

    if ($ile > 0) {
        $blad = 'Nie można usunąć gościa, który ma rezerwacje.';
    } else {
        $baza->exec("DELETE FROM goscie WHERE id = $id");
        $komunikat = 'Usunięto gościa.';
    }
}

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
                echo '<td>';
                echo '<form method="post" class="w-linii">';
                echo '<input type="hidden" name="id" value="' . $gosc['id'] . '">';
                echo '<input type="submit" name="usun" value="Usuń" class="maly usun" onclick="return confirm(\'Usunąć gościa?\')">';
                echo '</form>';
                echo '</td>';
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
